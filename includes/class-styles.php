<?php
/**
 * Fonts and stylesheet of the active starter site.
 *
 * styles.json may define settings.typography.fontFamilies. A family either
 * names a family of the shared font library ("fontLibrary": "lexend", with
 * an optional "fontWeights" list to load only some weights), whose faces
 * come from sites/_fonts/<family>/font.json, or lists its own font faces
 * whose src is relative to the site folder ("file:./fonts/name.woff2").
 * User global styles cannot hold such paths, so this class adds the active
 * site's font families to the theme data with plugin URLs instead. Families
 * with the same slug as a theme family (for example "display" or "body")
 * replace it, others are added. The theme files are never changed, and
 * deactivating the plugin brings the theme fonts back. The fonts apply only
 * while the theme the site was imported into is active.
 *
 * A site may also ship a style.css for what theme.json cannot express. It is
 * loaded on the front end (after the global styles) and in the editors, with
 * the same scoping as the fonts. It is not written to Global Styles, where
 * WordPress removes custom CSS saved without the unfiltered_html or edit_css
 * capability (for example an import from WP-CLI without --user, or a site
 * administrator on multisite).
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

namespace PumpPress_Sites;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Adds the active site's fonts through the wp_theme_json_data_theme filter
 * and enqueues its stylesheet.
 */
class Styles {

	/**
	 * Hooks the filter.
	 *
	 * @return void
	 */
	public static function init() {
		add_filter( 'wp_theme_json_data_theme', array( __CLASS__, 'filter_theme_json' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue_front' ), 20 );
		add_action( 'enqueue_block_assets', array( __CLASS__, 'enqueue_editor' ) );
	}

	/**
	 * Slug of the active site when its theme is the active theme, or ''.
	 *
	 * @return string
	 */
	private static function active_slug() {
		$slug = (string) get_option( Importer::OPTION_ACTIVE, '' );
		if ( '' === $slug || get_stylesheet() !== (string) get_option( Importer::OPTION_THEME, '' ) ) {
			return '';
		}
		return $slug;
	}

	/**
	 * Enqueues the active site's stylesheet on the front end.
	 *
	 * @return void
	 */
	public static function enqueue_front() {
		self::enqueue( wp_style_is( 'global-styles', 'registered' ) ? array( 'global-styles' ) : array() );
	}

	/**
	 * Enqueues the active site's stylesheet in the editors (block assets
	 * reach the editor canvas iframe).
	 *
	 * @return void
	 */
	public static function enqueue_editor() {
		if ( is_admin() ) {
			self::enqueue( array() );
		}
	}

	/**
	 * Enqueues the shared starter site rules and the active site's style.css
	 * when it has one.
	 *
	 * @param string[] $deps Style dependencies.
	 * @return void
	 */
	private static function enqueue( array $deps ) {
		$slug = self::active_slug();
		$site = '' === $slug ? null : Site_Registry::get( $slug );
		if ( null === $site ) {
			return;
		}

		// Rules every starter site shares (card grids without empty cells).
		wp_enqueue_style( 'pumpmedya-sites-shared', PUMPPRESS_SITES_URL . 'assets/sites.css', $deps, PUMPPRESS_SITES_VERSION );
		if ( empty( $site['stylesheet'] ) ) {
			return;
		}

		wp_enqueue_style( 'pumpmedya-sites-' . $slug, $site['url'] . $site['stylesheet'], array_merge( $deps, array( 'pumpmedya-sites-shared' ) ), PUMPPRESS_SITES_VERSION );
	}

	/**
	 * Adds the active site's font families to the theme data.
	 *
	 * @param \WP_Theme_JSON_Data $theme_json Theme data.
	 * @return \WP_Theme_JSON_Data
	 */
	public static function filter_theme_json( $theme_json ) {
		// Only for the theme the site was imported into.
		$slug = self::active_slug();
		if ( '' === $slug || ! is_object( $theme_json ) || ! method_exists( $theme_json, 'update_with' ) ) {
			return $theme_json;
		}

		$families = self::font_families( $slug );
		if ( empty( $families ) ) {
			return $theme_json;
		}

		$data     = $theme_json->get_data();
		$existing = isset( $data['settings']['typography']['fontFamilies'] ) && is_array( $data['settings']['typography']['fontFamilies'] )
			? $data['settings']['typography']['fontFamilies']
			: array();

		// Depending on the WordPress version the presets come keyed by origin.
		if ( isset( $existing['theme'] ) && is_array( $existing['theme'] ) ) {
			$existing = $existing['theme'];
		} elseif ( ! wp_is_numeric_array( $existing ) ) {
			$existing = array();
		}

		return $theme_json->update_with(
			array(
				'version'  => \WP_Theme_JSON::LATEST_SCHEMA,
				'settings' => array(
					'typography' => array(
						'fontFamilies' => self::merge_by_slug( $existing, $families ),
					),
				),
			)
		);
	}

	/**
	 * Font families of a site with font face sources turned into plugin URLs.
	 *
	 * @param string $slug Site slug.
	 * @return array
	 */
	public static function font_families( $slug ) {
		$styles = Site_Registry::styles( $slug );
		if ( empty( $styles['settings']['typography']['fontFamilies'] ) || ! is_array( $styles['settings']['typography']['fontFamilies'] ) ) {
			return array();
		}

		$families = array();
		foreach ( $styles['settings']['typography']['fontFamilies'] as $family ) {
			if ( ! is_array( $family ) || empty( $family['slug'] ) ) {
				continue;
			}

			if ( ! empty( $family['fontLibrary'] ) ) {
				$faces = self::library_faces( (string) $family['fontLibrary'], isset( $family['fontWeights'] ) ? (array) $family['fontWeights'] : array() );
			} elseif ( ! empty( $family['fontFace'] ) && is_array( $family['fontFace'] ) ) {
				$faces = array();
				foreach ( $family['fontFace'] as $face ) {
					$src = self::resolve_sources( isset( $face['src'] ) ? $face['src'] : array(), $slug );
					if ( ! empty( $src ) ) {
						$face['src'] = $src;
						$faces[]     = $face;
					}
				}
			} else {
				$faces = array();
			}

			unset( $family['fontLibrary'], $family['fontWeights'], $family['fontFace'] );
			if ( ! empty( $faces ) ) {
				$family['fontFace'] = $faces;
			}

			$families[] = $family;
		}

		return $families;
	}

	/**
	 * Font faces of a shared library family with plugin URLs.
	 *
	 * @param string   $family  Library folder name.
	 * @param string[] $weights Weights to keep (as written in font.json), all when empty.
	 * @return array
	 */
	private static function library_faces( $family, array $weights ) {
		$library = Site_Registry::font_library( $family );
		if ( null === $library ) {
			return array();
		}

		$weights = array_map( 'strval', $weights );
		$faces   = array();
		foreach ( $library['fontFace'] as $face ) {
			if ( ! is_array( $face ) ) {
				continue;
			}
			if ( ! empty( $weights ) && ( ! isset( $face['fontWeight'] ) || ! in_array( (string) $face['fontWeight'], $weights, true ) ) ) {
				continue;
			}
			$src = self::resolve_sources( isset( $face['src'] ) ? $face['src'] : array(), '', $library['url'] );
			if ( ! empty( $src ) ) {
				$face['src'] = $src;
				$faces[]     = $face;
			}
		}

		return $faces;
	}

	/**
	 * Turns relative font sources into plugin URLs. Remote URLs are dropped:
	 * starter sites ship their fonts, the plugin loads nothing from other servers.
	 *
	 * @param string|array $src      One source or a list.
	 * @param string       $slug     Site slug, for paths relative to the site folder.
	 * @param string       $base_url Folder URL for paths relative to a font library folder.
	 * @return string[]
	 */
	private static function resolve_sources( $src, $slug, $base_url = '' ) {
		$urls = array();
		foreach ( (array) $src as $path ) {
			if ( ! is_string( $path ) || preg_match( '#^[a-z][a-z0-9+.-]*://#i', $path ) || 0 === strpos( $path, '//' ) ) {
				continue;
			}
			if ( '' !== $base_url ) {
				$clean = Site_Registry::clean_relative_path( $path );
				$url   = '' === $clean ? '' : $base_url . $clean;
			} else {
				$url = Site_Registry::asset_url( $slug, $path );
			}
			if ( '' !== $url ) {
				$urls[] = $url;
			}
		}
		return $urls;
	}

	/**
	 * Merges two preset lists by slug; incoming entries win.
	 *
	 * @param array $base     Existing presets.
	 * @param array $incoming New presets.
	 * @return array
	 */
	private static function merge_by_slug( array $base, array $incoming ) {
		$by_slug = array();
		foreach ( $base as $item ) {
			if ( is_array( $item ) && isset( $item['slug'] ) ) {
				$by_slug[ $item['slug'] ] = $item;
			}
		}
		foreach ( $incoming as $item ) {
			$by_slug[ $item['slug'] ] = $item;
		}
		return array_values( $by_slug );
	}
}
