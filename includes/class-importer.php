<?php
/**
 * Starter site importer.
 *
 * Copies a site's images to uploads and writes its pages, front page,
 * navigation menu, header and footer template parts and global styles.
 * Running it again never duplicates anything:
 *
 * - Everything it writes is marked with post meta (_pumppress_site and, for
 *   pages, _pumppress_page) and stores an md5 of the saved content in
 *   _pumppress_hash.
 * - On a new import, an item whose content still matches its hash is
 *   updated. An item whose content changed since the last import was edited
 *   by the site owner and is skipped and reported, never overwritten.
 * - Header or footer template parts the owner made without this plugin are
 *   skipped too, and so is a front page the owner chose.
 *
 * A dry run (plan()) goes through the same steps without writing anything
 * and returns the same report, for the confirmation screen and
 * `wp pumpmedya-sites import <slug> --dry-run`.
 *
 * Content is saved with the normal kses filters of the current user: the
 * starter site markup is written so that it passes wp_kses_post() unchanged.
 *
 * Tokens replaced in header and footer pattern output:
 *   {{navigation_ref}}  ID of the site's wp_navigation post, for
 *                       <!-- wp:navigation {"ref":{{navigation_ref}}} /-->.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

namespace PumpPress_Sites;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Imports a starter site into the current WordPress site.
 */
class Importer {

	const META_SITE = '_pumppress_site';
	const META_PAGE = '_pumppress_page';
	const META_HASH = '_pumppress_hash';

	const OPTION_ACTIVE = 'pumppress_active_site';
	const OPTION_STATE  = 'pumppress_sites_state';
	const OPTION_THEME  = 'pumppress_active_site_theme';

	const THEME = 'pumppress';

	const REASON_TRASHED     = 'trashed';
	const REASON_EDITED      = 'edited';
	const REASON_CUSTOMIZED  = 'customized';
	const REASON_FRONT_OWNER = 'front_owner';
	const REASON_LOGO_OWNER  = 'logo_owner';

	/**
	 * Preset lists in settings. A plain list in user global styles would be
	 * stored in the "custom" origin and show up as a second palette next to
	 * the theme's. Wrapped as {"theme": [...]} it replaces the theme presets,
	 * the same way the Site Editor saves an edit of a theme preset.
	 */
	const PRESET_PATHS = array(
		array( 'color', 'palette' ),
		array( 'color', 'gradients' ),
		array( 'color', 'duotone' ),
		array( 'typography', 'fontSizes' ),
		array( 'spacing', 'spacingSizes' ),
		array( 'shadow', 'presets' ),
		array( 'dimensions', 'aspectRatios' ),
	);

	const TOKEN_NAVIGATION = '{{navigation_ref}}';

	/**
	 * Whether the import being rendered adds the theme credit link.
	 *
	 * @var bool
	 */
	private static $credit = false;

	/**
	 * Whether the import being rendered adds the theme credit link to the
	 * footer. False outside an import.
	 *
	 * @return bool
	 */
	public static function credit_enabled() {
		return self::$credit;
	}

	/**
	 * Whether the active theme is the one starter sites are made for.
	 *
	 * Starter sites write template parts, palette slugs and font roles of
	 * the PumpPress theme; another theme would get its own parts replaced
	 * and its colors renamed.
	 *
	 * @return bool
	 */
	public static function theme_supported() {
		return self::THEME === get_template();
	}

	/**
	 * Lists what an import would do, without writing anything.
	 *
	 * @param string $slug Site slug.
	 * @param array  $args Same as import(); dry_run is forced on.
	 * @return array Same shape as import().
	 */
	public static function plan( $slug, array $args = array() ) {
		$args['dry_run'] = true;
		return self::import( $slug, $args );
	}

	/**
	 * Imports a site.
	 *
	 * Result items are short identifiers: "assets", "page:<slug>",
	 * "front_page", "navigation", "template_part:header",
	 * "template_part:footer", "global_styles". `reasons` maps each skipped
	 * item to trashed, edited, customized or front_owner. `details` holds
	 * extra facts for the confirmation screen (current front page, menu
	 * links, kept image files, credit choice).
	 *
	 * @param string $slug Site slug.
	 * @param array  $args {
	 *     Optional.
	 *
	 *     @type bool $dry_run Only report what would happen. Default false.
	 *     @type bool $credit  Add the "PumpPress by Pumpmedya" credit link to the footer. Default false.
	 *     @type bool $force   Import even when the PumpPress theme is not active. Default false.
	 *     @type bool $photos  Download the site's photographs from pumpmedya.com. Default false.
	 * }
	 * @return array{created: string[], updated: string[], skipped: string[], errors: string[], reasons: array<string, string>, details: array, dry_run: bool, refused: string}
	 */
	public static function import( $slug, array $args = array() ) {
		$args = wp_parse_args(
			$args,
			array(
				'dry_run' => false,
				'credit'  => false,
				'force'   => false,
				'photos'  => false,
			)
		);
		$dry  = (bool) $args['dry_run'];

		$result = array(
			'created' => array(),
			'updated' => array(),
			'skipped' => array(),
			'errors'  => array(),
			'reasons' => array(),
			'details' => array( 'credit' => (bool) $args['credit'] ),
			'dry_run' => $dry,
			'refused' => '',
		);

		$site = Site_Registry::get( $slug );
		if ( null === $site ) {
			/* translators: %s: site slug. */
			$result['errors'][] = sprintf( __( 'Unknown site "%s".', 'pumpmedya-sites' ), $slug );
			$result['refused']  = 'unknown';
			return $result;
		}

		if ( ! $args['force'] && ! self::theme_supported() ) {
			$result['errors'][] = __( 'Starter sites can only be imported while the PumpPress theme is active. Activate PumpPress first.', 'pumpmedya-sites' );
			$result['refused']  = 'theme';
			return $result;
		}

		// Images go to uploads first; a folder WordPress cannot write to would
		// leave a half import (pages pointing at images in the plugin folder).
		if ( ! empty( Assets::files( $site ) ) && ! Assets::writable() ) {
			$result['errors'][] = sprintf(
				/* translators: %s: uploads folder path. */
				__( 'The uploads folder (%s) is not writable, so the starter site images cannot be copied. Nothing was imported. Ask your host to make the folder writable, then try again.', 'pumpmedya-sites' ),
				Assets::dir( $site['slug'] )
			);
			$result['refused'] = 'uploads';
			return $result;
		}

		self::$credit = (bool) $args['credit'];

		try {
			Assets::import( $site, $result, $dry );
			if ( $args['photos'] ) {
				Photos::import( $site, $result, $dry );
			}
			self::import_site_logo( $site, $result, $dry );
			$pages = self::import_pages( $site, $result, $dry );
			self::import_front_page( $site, $pages, $result, $dry );
			$navigation_id = self::import_navigation( $site, $pages, $result, $dry );
			self::import_template_part( $site, 'header', $navigation_id, $result, $dry );
			self::import_template_part( $site, 'footer', $navigation_id, $result, $dry );
			self::import_global_styles( $site, $result, $dry );
			if ( ! $dry ) {
				update_option( self::OPTION_ACTIVE, $site['slug'] );
				update_option( self::OPTION_THEME, get_stylesheet() );
			}
		} finally {
			self::$credit = false;
			if ( ! $dry ) {
				self::clean_style_caches();
			}
		}

		if ( ! $dry ) {
			/**
			 * Fires after a starter site was imported.
			 *
			 * @param string $slug   Site slug.
			 * @param array  $result Import result.
			 */
			do_action( 'pumppress_sites_imported', $site['slug'], $result );
		}

		return $result;
	}

	/**
	 * URL of an imported page, or a permalink guess when it is not imported yet.
	 *
	 * @param string $site_slug Site slug.
	 * @param string $page_slug Page slug from site.json.
	 * @return string
	 */
	public static function page_url( $site_slug, $page_slug ) {
		$page = self::find_page( $site_slug, $page_slug );
		if ( $page instanceof \WP_Post && 'trash' !== $page->post_status ) {
			return (string) get_permalink( $page );
		}

		return home_url( user_trailingslashit( sanitize_title( $page_slug ), 'page' ) );
	}

	/**
	 * Finds the page imported for a site page slug.
	 *
	 * @param string $site_slug Site slug.
	 * @param string $page_slug Page slug from site.json.
	 * @return \WP_Post|null
	 */
	public static function find_page( $site_slug, $page_slug ) {
		$posts = get_posts(
			array(
				'post_type'      => 'page',
				'post_status'    => self::all_statuses(),
				'posts_per_page' => 1,
				'orderby'        => 'ID',
				'order'          => 'ASC',
				'no_found_rows'  => true,
				'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
					'relation' => 'AND',
					array(
						'key'   => self::META_SITE,
						'value' => $site_slug,
					),
					array(
						'key'   => self::META_PAGE,
						'value' => $page_slug,
					),
				),
			)
		);

		return $posts ? $posts[0] : null;
	}

	/**
	 * Creates or updates the pages of a site.
	 *
	 * Missing pages are created first, so page links in patterns
	 * (pumppress_sites_page_url) resolve to real permalinks when the content
	 * is rendered in the second pass.
	 *
	 * @param array $site   Site.
	 * @param array $result Import result, passed by reference.
	 * @param bool  $dry    Dry run.
	 * @return array<string, \WP_Post|null> Page posts keyed by page slug; null for pages a dry run would create.
	 */
	private static function import_pages( array $site, array &$result, $dry ) {
		$posts   = array();
		$created = array();

		foreach ( $site['pages'] as $page ) {
			$post = self::find_page( $site['slug'], $page['slug'] );

			if ( null === $post && $dry ) {
				$posts[ $page['slug'] ]   = null;
				$created[ $page['slug'] ] = true;
				continue;
			}

			if ( null === $post ) {
				$id = wp_insert_post(
					array(
						'post_type'    => 'page',
						'post_status'  => 'publish',
						'post_title'   => $page['title'],
						'post_name'    => $page['slug'],
						'post_content' => '',
					),
					true
				);

				if ( is_wp_error( $id ) ) {
					$result['errors'][] = 'page:' . $page['slug'] . ' ' . $id->get_error_message();
					continue;
				}

				update_post_meta( $id, self::META_SITE, $site['slug'] );
				update_post_meta( $id, self::META_PAGE, $page['slug'] );
				self::store_hash( $id );
				$post                     = get_post( $id );
				$created[ $page['slug'] ] = true;
			}

			$posts[ $page['slug'] ] = $post;
		}

		foreach ( $site['pages'] as $page ) {
			if ( ! array_key_exists( $page['slug'], $posts ) ) {
				continue;
			}

			$post  = $posts[ $page['slug'] ];
			$label = 'page:' . $page['slug'];

			if ( null !== $post && ! self::is_unchanged( $post ) ) {
				self::skip( $result, $label, 'trash' === $post->post_status ? self::REASON_TRASHED : self::REASON_EDITED );
				continue;
			}

			$content = Site_Registry::render_pattern( $site['slug'], $page['pattern'] );
			if ( '' === $content ) {
				$result['errors'][] = $label . ' ' . __( 'pattern is missing or empty.', 'pumpmedya-sites' );
				continue;
			}

			if ( ! $dry ) {
				$saved = wp_update_post(
					array(
						'ID'           => $post->ID,
						'post_content' => wp_slash( $content ),
					),
					true
				);

				if ( is_wp_error( $saved ) ) {
					$result['errors'][] = $label . ' ' . $saved->get_error_message();
					continue;
				}

				self::store_hash( $post->ID );
				self::set_page_template( $post->ID, $page['template'] );
				$posts[ $page['slug'] ] = get_post( $post->ID );
			}

			$result[ isset( $created[ $page['slug'] ] ) ? 'created' : 'updated' ][] = $label;
		}

		return $posts;
	}

	/**
	 * Sets the site's front page, unless the owner chose one.
	 *
	 * The front page is set when page_on_front is empty (or points at a page
	 * that no longer exists) or already is a page imported by this plugin.
	 * A page the owner set is kept and the item is skipped. The page is set
	 * only after its content was written, so a failed render never leaves an
	 * empty front page.
	 *
	 * @param array $site   Site.
	 * @param array $posts  Page posts from import_pages().
	 * @param array $result Import result, passed by reference.
	 * @param bool  $dry    Dry run.
	 * @return void
	 */
	private static function import_front_page( array $site, array $posts, array &$result, $dry ) {
		$front_slug = '';
		foreach ( $site['pages'] as $page ) {
			if ( $page['front'] ) {
				$front_slug = $page['slug'];
				break;
			}
		}
		if ( '' === $front_slug || ! array_key_exists( $front_slug, $posts ) ) {
			return;
		}

		$label   = 'front_page';
		$post    = $posts[ $front_slug ];
		$current = get_post( (int) get_option( 'page_on_front' ) );
		if ( ! $current instanceof \WP_Post || 'page' !== $current->post_type || 'trash' === $current->post_status ) {
			$current = null;
		}
		$shows_page = 'page' === get_option( 'show_on_front' );

		$result['details'][ $label ] = array(
			'page_title'    => $site['pages'][ $front_slug ]['title'],
			'current_id'    => $current ? (int) $current->ID : 0,
			'current_title' => $current ? get_the_title( $current ) : '',
			'shows_posts'   => ! $shows_page || null === $current,
			'current_ours'  => $current && '' !== (string) get_post_meta( $current->ID, self::META_SITE, true ),
			'same_page'     => $current && $post && (int) $current->ID === (int) $post->ID,
		);

		if ( null !== $post && 'trash' === $post->post_status ) {
			self::skip( $result, $label, self::REASON_TRASHED );
			return;
		}

		if ( $current && ! $result['details'][ $label ]['current_ours'] ) {
			self::skip( $result, $label, self::REASON_FRONT_OWNER );
			return;
		}

		if ( ! $dry ) {
			if ( null === $post || '' === trim( (string) get_post_field( 'post_content', $post->ID, 'raw' ) ) ) {
				$result['errors'][] = $label . ' ' . __( 'not set: the front page has no content.', 'pumpmedya-sites' );
				return;
			}
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', (int) $post->ID );
		}

		$result[ $current && $shows_page ? 'updated' : 'created' ][] = $label;
	}

	/**
	 * Creates or updates the site's navigation menu.
	 *
	 * @param array $site   Site.
	 * @param array $posts  Page posts from import_pages().
	 * @param array $result Import result, passed by reference.
	 * @param bool  $dry    Dry run.
	 * @return int Navigation post ID, or 0 when the site has no menu (or a dry run would create it).
	 */
	private static function import_navigation( array $site, array $posts, array &$result, $dry ) {
		if ( empty( $site['menu'] ) ) {
			return 0;
		}

		$links = array();
		$count = 0;
		foreach ( $site['menu'] as $page_slug ) {
			$page = isset( $posts[ $page_slug ] ) ? $posts[ $page_slug ] : self::find_page( $site['slug'], $page_slug );
			if ( null === $page ) {
				// A dry run creates this page.
				$count += ( $dry && array_key_exists( $page_slug, $posts ) ) ? 1 : 0;
				continue;
			}
			if ( 'trash' === $page->post_status ) {
				continue;
			}
			++$count;
			$links[] = serialize_block(
				array(
					'blockName'    => 'core/navigation-link',
					'attrs'        => array(
						'label' => $page->post_title,
						'type'  => 'page',
						'id'    => $page->ID,
						'url'   => get_permalink( $page ),
						'kind'  => 'post-type',
					),
					'innerBlocks'  => array(),
					'innerHTML'    => '',
					'innerContent' => array(),
				)
			);
		}

		/* translators: %s: starter site name. */
		$title = sprintf( __( '%s menu', 'pumpmedya-sites' ), $site['name'] );

		$result['details']['navigation'] = array(
			'title' => $title,
			'links' => $count,
		);

		$existing = get_posts(
			array(
				'post_type'      => 'wp_navigation',
				'post_status'    => self::all_statuses(),
				'posts_per_page' => 1,
				'orderby'        => 'ID',
				'order'          => 'ASC',
				'no_found_rows'  => true,
				'meta_key'       => self::META_SITE, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'meta_value'     => $site['slug'], // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			)
		);

		return self::write_post(
			$existing ? $existing[0] : null,
			array(
				'post_type'   => 'wp_navigation',
				'post_status' => 'publish',
				'post_title'  => $title,
			),
			implode( "\n", $links ),
			$site['slug'],
			'navigation',
			$result,
			$dry
		);
	}

	/**
	 * Creates or updates the header or footer template part of the active theme.
	 *
	 * @param array  $site          Site.
	 * @param string $area          "header" or "footer".
	 * @param int    $navigation_id Navigation post ID for the {{navigation_ref}} token.
	 * @param array  $result        Import result, passed by reference.
	 * @param bool   $dry           Dry run.
	 * @return void
	 */
	private static function import_template_part( array $site, $area, $navigation_id, array &$result, $dry ) {
		$pattern = $site[ $area . '_pattern' ];
		if ( '' === $pattern ) {
			return;
		}

		$label   = 'template_part:' . $area;
		$content = self::replace_tokens( Site_Registry::render_pattern( $site['slug'], $pattern ), $navigation_id );
		if ( '' === $content ) {
			$result['errors'][] = $label . ' ' . __( 'pattern is missing or empty.', 'pumpmedya-sites' );
			return;
		}

		$theme    = get_stylesheet();
		$existing = get_posts(
			array(
				'post_type'      => 'wp_template_part',
				'post_status'    => self::all_statuses(),
				'name'           => $area,
				'posts_per_page' => 1,
				'orderby'        => 'ID',
				'order'          => 'ASC',
				'no_found_rows'  => true,
				'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
					array(
						'taxonomy' => 'wp_theme',
						'field'    => 'name',
						'terms'    => $theme,
					),
				),
			)
		);
		$existing = $existing ? $existing[0] : null;

		// A part the owner customized without this plugin is theirs.
		if ( null !== $existing && '' === (string) get_post_meta( $existing->ID, self::META_SITE, true ) ) {
			self::skip( $result, $label, self::REASON_CUSTOMIZED );
			return;
		}

		$id = self::write_post(
			$existing,
			array(
				'post_type'   => 'wp_template_part',
				'post_status' => 'publish',
				'post_name'   => $area,
				'post_title'  => 'header' === $area ? __( 'Header', 'pumpmedya-sites' ) : __( 'Footer', 'pumpmedya-sites' ),
			),
			$content,
			$site['slug'],
			$label,
			$result,
			$dry
		);

		if ( ! $dry && $id && null === $existing ) {
			wp_set_object_terms( $id, $theme, 'wp_theme' );
			wp_set_object_terms( $id, $area, 'wp_template_part_area' );
		}
	}

	/**
	 * Merges the site's styles.json into the active theme's user global styles.
	 *
	 * Font families are not written here: their font faces point at plugin
	 * files and are added to the theme data by Styles instead. The global
	 * styles content from before the first import is kept in an option so a
	 * later import of another site starts from it instead of stacking.
	 *
	 * @param array $site   Site.
	 * @param array $result Import result, passed by reference.
	 * @param bool  $dry    Dry run.
	 * @return void
	 */
	private static function import_global_styles( array $site, array &$result, $dry ) {
		$fragment = self::user_styles_fragment( Site_Registry::styles( $site['slug'] ) );
		if ( empty( $fragment ) ) {
			return;
		}

		$post = \WP_Theme_JSON_Resolver::get_user_data_from_wp_global_styles( wp_get_theme(), ! $dry );
		if ( empty( $post['ID'] ) ) {
			if ( $dry ) {
				$result['created'][] = 'global_styles';
			} else {
				$result['errors'][] = 'global_styles ' . __( 'could not be created.', 'pumpmedya-sites' );
			}
			return;
		}

		$theme = get_stylesheet();

		// Core creates this post with tax_input, which is dropped when there is
		// no current user (WP-CLI without --user, WordPress Playground). Without
		// the wp_theme term the post belongs to no theme and the styles are lost.
		if ( ! $dry && ! has_term( $theme, 'wp_theme', (int) $post['ID'] ) ) {
			wp_set_object_terms( (int) $post['ID'], $theme, 'wp_theme' );
		}

		$state  = get_option( self::OPTION_STATE, array() );
		$state  = is_array( $state ) ? $state : array();
		$record = isset( $state['global_styles'][ $theme ] ) ? $state['global_styles'][ $theme ] : null;

		if ( is_array( $record ) && (int) $record['post_id'] === (int) $post['ID'] ) {
			// Content equal to the empty default ("Reset styles" in the Site
			// Editor) counts as unchanged, so the site styles can be applied again.
			if ( ! hash_equals( (string) $record['hash'], md5( $post['post_content'] ) ) && ! self::is_empty_user_styles( $post['post_content'] ) ) {
				self::skip( $result, 'global_styles', self::REASON_EDITED );
				return;
			}
			$base  = (array) $record['base'];
			$label = 'updated';
		} else {
			$base  = json_decode( $post['post_content'], true );
			$base  = is_array( $base ) ? $base : array();
			$label = 'created';
		}

		if ( $dry ) {
			$result[ $label ][] = 'global_styles';
			return;
		}

		$merged                                = self::merge( $base, $fragment );
		$merged['version']                     = \WP_Theme_JSON::LATEST_SCHEMA;
		$merged['isGlobalStylesUserThemeJSON'] = true;

		$saved = wp_update_post(
			array(
				'ID'           => $post['ID'],
				'post_content' => wp_slash( wp_json_encode( $merged ) ),
			),
			true
		);

		if ( is_wp_error( $saved ) ) {
			$result['errors'][] = 'global_styles ' . $saved->get_error_message();
			return;
		}

		$state['global_styles'][ $theme ] = array(
			'post_id' => (int) $post['ID'],
			'site'    => $site['slug'],
			'base'    => $base,
			'hash'    => md5( (string) get_post_field( 'post_content', $post['ID'], 'raw' ) ),
		);
		update_option( self::OPTION_STATE, $state, false );

		$result[ $label ][] = 'global_styles';
	}

	/**
	 * Sets the site's logo as the WordPress site logo, so the Site Logo block
	 * in the header shows it and the owner replaces it in one place.
	 *
	 * The logo file is the copy in uploads (Assets::import runs first). It
	 * becomes one media library attachment, marked with _pumppress_site and
	 * remembered in the state option, so a second import reuses it. A logo the
	 * owner set (any other attachment) is never replaced. The site title is
	 * left alone: it is the owner's, and the header shows it with the Site
	 * Title block.
	 *
	 * @param array $site   Site.
	 * @param array $result Import result, passed by reference.
	 * @param bool  $dry    Dry run.
	 * @return void
	 */
	private static function import_site_logo( array $site, array &$result, $dry ) {
		if ( empty( $site['logo'] ) ) {
			return;
		}

		$state   = get_option( self::OPTION_STATE, array() );
		$state   = is_array( $state ) ? $state : array();
		$ours    = isset( $state['logo'][ $site['slug'] ] ) ? (int) $state['logo'][ $site['slug'] ] : 0;
		$ours    = ( $ours && 'attachment' === get_post_type( $ours ) ) ? $ours : 0;
		$current = (int) get_option( 'site_logo' );
		if ( ! $current ) {
			$current = (int) get_theme_mod( 'custom_logo' );
		}
		if ( $current && 'attachment' !== get_post_type( $current ) ) {
			$current = 0;
		}

		// A logo set by an earlier import of another starter site is ours too:
		// switching sites switches the logo. Only the owner's logo is kept.
		$plugin_logos = isset( $state['logo'] ) && is_array( $state['logo'] ) ? array_map( 'intval', $state['logo'] ) : array();
		if ( $current && $current !== $ours && ! in_array( $current, $plugin_logos, true ) ) {
			self::skip( $result, 'site_logo', self::REASON_LOGO_OWNER );
			return;
		}

		$label = $ours ? 'updated' : 'created';
		if ( $dry ) {
			$result[ $label ][] = 'site_logo';
			return;
		}

		if ( ! $ours ) {
			$file = Assets::dir( $site['slug'] ) . $site['logo'];
			if ( ! is_file( $file ) ) {
				$result['errors'][] = 'site_logo ' . __( 'could not be created: the logo file is missing from the uploads folder.', 'pumpmedya-sites' );
				return;
			}
			$type = wp_check_filetype( $file );
			$ours = wp_insert_attachment(
				array(
					/* translators: %s: starter site name. */
					'post_title'     => sprintf( __( '%s logo', 'pumpmedya-sites' ), $site['name'] ),
					'post_mime_type' => (string) $type['type'],
					'post_status'    => 'inherit',
				),
				$file,
				0,
				true
			);
			if ( is_wp_error( $ours ) || ! $ours ) {
				$result['errors'][] = 'site_logo ' . ( is_wp_error( $ours ) ? $ours->get_error_message() : __( 'could not be created.', 'pumpmedya-sites' ) );
				return;
			}
			if ( ! function_exists( 'wp_generate_attachment_metadata' ) ) {
				require_once ABSPATH . 'wp-admin/includes/image.php';
			}
			$meta = wp_generate_attachment_metadata( $ours, $file );
			if ( empty( $meta ) ) {
				// No image editor (some hosts, WordPress Playground): record the size ourselves.
				$size = wp_getimagesize( $file );
				$meta = array(
					'width'  => $size ? (int) $size[0] : 0,
					'height' => $size ? (int) $size[1] : 0,
					'file'   => _wp_relative_upload_path( $file ),
				);
			}
			wp_update_attachment_metadata( $ours, $meta );
			update_post_meta( $ours, self::META_SITE, $site['slug'] );

			$state['logo'][ $site['slug'] ] = (int) $ours;
			update_option( self::OPTION_STATE, $state, false );
		}

		update_option( 'site_logo', (int) $ours );
		set_theme_mod( 'custom_logo', (int) $ours );
		$result[ $label ][] = 'site_logo';
	}

	/**
	 * Creates or updates a plugin owned post following the hash rule.
	 *
	 * @param \WP_Post|null $existing Existing post, or null to create one.
	 * @param array         $postarr  Post fields used when creating.
	 * @param string        $content  New content.
	 * @param string        $site     Site slug for the marker meta.
	 * @param string        $label    Result label.
	 * @param array         $result   Import result, passed by reference.
	 * @param bool          $dry      Dry run: classify only.
	 * @return int Post ID (the existing one when skipped), 0 on error or when a dry run would create it.
	 */
	private static function write_post( $existing, array $postarr, $content, $site, $label, array &$result, $dry ) {
		if ( null !== $existing && ! self::is_unchanged( $existing ) ) {
			self::skip( $result, $label, 'trash' === $existing->post_status ? self::REASON_TRASHED : self::REASON_EDITED );
			return (int) $existing->ID;
		}

		if ( $dry ) {
			$result[ null !== $existing ? 'updated' : 'created' ][] = $label;
			return null !== $existing ? (int) $existing->ID : 0;
		}

		if ( null !== $existing ) {
			$id = wp_update_post(
				array(
					'ID'           => $existing->ID,
					'post_content' => wp_slash( $content ),
				),
				true
			);
		} else {
			$postarr['post_content'] = $content;
			$id                      = wp_insert_post( wp_slash( $postarr ), true );
		}

		if ( is_wp_error( $id ) ) {
			$result['errors'][] = $label . ' ' . $id->get_error_message();
			return 0;
		}

		update_post_meta( $id, self::META_SITE, $site );
		self::store_hash( $id );

		$result[ null !== $existing ? 'updated' : 'created' ][] = $label;

		return (int) $id;
	}

	/**
	 * Records a skipped item with its reason.
	 *
	 * @param array  $result Import result, passed by reference.
	 * @param string $label  Result item.
	 * @param string $reason One of the REASON_* constants.
	 * @return void
	 */
	private static function skip( array &$result, $label, $reason ) {
		$result['skipped'][]         = $label;
		$result['reasons'][ $label ] = $reason;
	}

	/**
	 * Short, translated text for a skip reason.
	 *
	 * @param string $reason Reason code.
	 * @return string
	 */
	public static function reason_text( $reason ) {
		switch ( $reason ) {
			case self::REASON_TRASHED:
				return __( 'in trash', 'pumpmedya-sites' );
			case self::REASON_CUSTOMIZED:
				return __( 'customized in Site Editor', 'pumpmedya-sites' );
			case self::REASON_FRONT_OWNER:
				return __( 'front page set by owner', 'pumpmedya-sites' );
			case self::REASON_LOGO_OWNER:
				return __( 'logo set by owner', 'pumpmedya-sites' );
			default:
				return __( 'edited after import', 'pumpmedya-sites' );
		}
	}

	/**
	 * Whether user global styles content holds nothing but the defaults.
	 *
	 * @param string $content wp_global_styles post content.
	 * @return bool
	 */
	private static function is_empty_user_styles( $content ) {
		$data = json_decode( (string) $content, true );
		if ( ! is_array( $data ) ) {
			return false;
		}
		unset( $data['version'], $data['isGlobalStylesUserThemeJSON'] );
		return array() === self::strip_empty( $data );
	}

	/**
	 * Removes empty arrays recursively.
	 *
	 * @param array $data Data.
	 * @return array
	 */
	private static function strip_empty( array $data ) {
		foreach ( $data as $key => $value ) {
			if ( is_array( $value ) ) {
				$value = self::strip_empty( $value );
				if ( array() === $value ) {
					unset( $data[ $key ] );
					continue;
				}
				$data[ $key ] = $value;
			}
		}
		return $data;
	}

	/**
	 * Whether a plugin owned post still holds the content the plugin wrote.
	 *
	 * @param \WP_Post $post Post.
	 * @return bool
	 */
	private static function is_unchanged( \WP_Post $post ) {
		if ( 'trash' === $post->post_status ) {
			return false;
		}

		$stored = (string) get_post_meta( $post->ID, self::META_HASH, true );
		return '' !== $stored && hash_equals( $stored, self::content_hash( $post->post_content ) );
	}

	/**
	 * Fingerprint of saved block markup.
	 *
	 * kses (users without unfiltered_html, WP-CLI without --user) writes
	 * void tags as <img ... />, the block editor as <img .../>. Both count as
	 * the same content, so opening and saving a page in the editor never
	 * turns it into an "edited" page.
	 *
	 * @param string $content Post content.
	 * @return string
	 */
	private static function content_hash( $content ) {
		return md5( (string) preg_replace( '#\s+/>#', '/>', (string) $content ) );
	}

	/**
	 * Stores the hash of the content as it was saved in the database.
	 *
	 * @param int $post_id Post ID.
	 * @return void
	 */
	private static function store_hash( $post_id ) {
		clean_post_cache( $post_id );
		update_post_meta( $post_id, self::META_HASH, self::content_hash( (string) get_post_field( 'post_content', $post_id, 'raw' ) ) );
	}

	/**
	 * Assigns a block template to a page when the active theme has it.
	 *
	 * @param int    $post_id  Page ID.
	 * @param string $template Template slug.
	 * @return void
	 */
	private static function set_page_template( $post_id, $template ) {
		if ( '' === $template || 'default' === $template ) {
			return;
		}

		if ( function_exists( 'get_block_template' ) && null !== get_block_template( get_stylesheet() . '//' . $template ) ) {
			update_post_meta( $post_id, '_wp_page_template', $template );
		}
	}

	/**
	 * Replaces the header and footer tokens.
	 *
	 * @param string $markup        Pattern output.
	 * @param int    $navigation_id Navigation post ID, 0 when there is none.
	 * @return string
	 */
	private static function replace_tokens( $markup, $navigation_id ) {
		if ( $navigation_id > 0 ) {
			return str_replace( self::TOKEN_NAVIGATION, (string) $navigation_id, $markup );
		}

		// No menu: drop the ref attribute so the block falls back to its default.
		$markup = preg_replace( '/"ref":\{\{navigation_ref\}\},/', '', $markup );
		return (string) preg_replace( '/,?"ref":\{\{navigation_ref\}\}/', '', $markup );
	}

	/**
	 * The part of styles.json that goes into user global styles.
	 *
	 * @param array $styles Decoded styles.json.
	 * @return array
	 */
	private static function user_styles_fragment( array $styles ) {
		$fragment = array();

		foreach ( array( 'settings', 'styles' ) as $key ) {
			if ( ! empty( $styles[ $key ] ) && is_array( $styles[ $key ] ) ) {
				$fragment[ $key ] = $styles[ $key ];
			}
		}

		if ( isset( $fragment['settings']['typography']['fontFamilies'] ) ) {
			unset( $fragment['settings']['typography']['fontFamilies'] );
			if ( empty( $fragment['settings']['typography'] ) ) {
				unset( $fragment['settings']['typography'] );
			}
			if ( empty( $fragment['settings'] ) ) {
				unset( $fragment['settings'] );
			}
		}

		foreach ( self::PRESET_PATHS as $path ) {
			list( $group, $key ) = $path;
			if ( isset( $fragment['settings'][ $group ][ $key ] ) && is_array( $fragment['settings'][ $group ][ $key ] ) && wp_is_numeric_array( $fragment['settings'][ $group ][ $key ] ) ) {
				$fragment['settings'][ $group ][ $key ] = array( 'theme' => $fragment['settings'][ $group ][ $key ] );
			}
		}

		return $fragment;
	}

	/**
	 * Deep merge: objects merge key by key, lists are replaced.
	 *
	 * @param array $base     Base data.
	 * @param array $incoming Data that wins.
	 * @return array
	 */
	public static function merge( array $base, array $incoming ) {
		foreach ( $incoming as $key => $value ) {
			if ( is_array( $value ) && ! wp_is_numeric_array( $value ) && isset( $base[ $key ] ) && is_array( $base[ $key ] ) && ! wp_is_numeric_array( $base[ $key ] ) ) {
				$base[ $key ] = self::merge( $base[ $key ], $value );
			} else {
				$base[ $key ] = $value;
			}
		}

		return $base;
	}

	/**
	 * Every post status, including trash, so marked posts are always found.
	 *
	 * @return string[]
	 */
	private static function all_statuses() {
		return array_values( array_diff( array_keys( get_post_stati() ), array( 'auto-draft', 'inherit' ) ) );
	}

	/**
	 * Clears the theme.json caches so new styles show at once.
	 *
	 * @return void
	 */
	private static function clean_style_caches() {
		if ( class_exists( 'WP_Theme_JSON_Resolver' ) ) {
			\WP_Theme_JSON_Resolver::clean_cached_data();
		}
		if ( function_exists( 'wp_clean_theme_json_cache' ) ) {
			wp_clean_theme_json_cache();
		}
	}
}
