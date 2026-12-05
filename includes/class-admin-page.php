<?php
/**
 * Appearance > Pumpmedya Sites screen.
 *
 * Lists the starter sites as cards. Import is two steps, both for users with
 * manage_options only:
 *
 * 1. The card's Import button opens a confirmation screen
 *    (themes.php?page=pumpmedya-sites&confirm=<slug>, nonce
 *    pumppress_plan_<slug>) with a dry run of the import: what will be
 *    created, updated and kept, the front page, header, footer, styles and
 *    menu changes, and an opt-in checkbox for the theme credit link.
 * 2. Its form posts to admin-post.php (action pumppress_sites_import, nonce
 *    pumppress_import_<slug>), which runs the import and shows the report.
 *
 * Imports need the PumpPress theme; with another theme the Import buttons
 * are disabled and the screen links to the theme activation.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

namespace PumpPress_Sites;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Admin screen and import handler.
 */
class Admin_Page {

	const SLUG       = 'pumpmedya-sites';
	const ACTION     = 'pumppress_sites_import';
	const CAPABILITY = 'manage_options';

	/**
	 * Screen hook suffix.
	 *
	 * @var string
	 */
	private static $hook = '';

	/**
	 * Hooks the screen and the handler.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'add_page' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
		add_action( 'admin_post_' . self::ACTION, array( __CLASS__, 'handle_import' ) );
	}

	/**
	 * Nonce action of the import (second step) for a site.
	 *
	 * @param string $slug Site slug.
	 * @return string
	 */
	public static function nonce_action( $slug ) {
		return 'pumppress_import_' . $slug;
	}

	/**
	 * Nonce action of the confirmation screen (first step) for a site.
	 *
	 * @param string $slug Site slug.
	 * @return string
	 */
	public static function plan_nonce_action( $slug ) {
		return 'pumppress_plan_' . $slug;
	}

	/**
	 * Adds the screen under Appearance.
	 *
	 * @return void
	 */
	public static function add_page() {
		self::$hook = (string) add_theme_page(
			__( 'Pumpmedya Sites', 'pumpmedya-sites' ),
			__( 'Pumpmedya Sites', 'pumpmedya-sites' ),
			self::CAPABILITY,
			self::SLUG,
			array( __CLASS__, 'render' )
		);
	}

	/**
	 * Loads the screen styles.
	 *
	 * @param string $hook_suffix Current screen hook.
	 * @return void
	 */
	public static function enqueue( $hook_suffix ) {
		if ( '' === self::$hook || $hook_suffix !== self::$hook ) {
			return;
		}

		wp_enqueue_style( 'pumpmedya-sites-admin', PUMPPRESS_SITES_URL . 'assets/admin.css', array(), PUMPPRESS_SITES_VERSION );
	}

	/**
	 * Handles the confirmed import (second step).
	 *
	 * @return void
	 */
	public static function handle_import() {
		if ( ! current_user_can( self::CAPABILITY ) ) {
			wp_die(
				esc_html__( 'Sorry, you are not allowed to import sites.', 'pumpmedya-sites' ),
				esc_html__( 'Not allowed', 'pumpmedya-sites' ),
				array( 'response' => 403 )
			);
		}

		$slug = isset( $_POST['site'] ) ? sanitize_key( wp_unslash( $_POST['site'] ) ) : '';
		check_admin_referer( self::nonce_action( $slug ) );

		if ( null === Site_Registry::get( $slug ) ) {
			wp_die(
				esc_html__( 'This starter site does not exist.', 'pumpmedya-sites' ),
				esc_html__( 'Unknown site', 'pumpmedya-sites' ),
				array(
					'response'  => 404,
					'back_link' => true,
				)
			);
		}

		// The importer refuses on its own when the theme is not PumpPress.
		$result = Importer::import(
			$slug,
			array(
				'credit' => ! empty( $_POST['credit'] ),
				'photos' => ! empty( $_POST['photos'] ),
			)
		);
		set_transient( self::result_key(), array_merge( array( 'site' => $slug ), $result ), 5 * MINUTE_IN_SECONDS );

		wp_safe_redirect(
			add_query_arg(
				array(
					'page'     => self::SLUG,
					'imported' => $slug,
				),
				admin_url( 'themes.php' )
			)
		);
		exit;
	}

	/**
	 * Renders the screen: the site list, or the confirmation step.
	 *
	 * @return void
	 */
	public static function render() {
		if ( ! current_user_can( self::CAPABILITY ) ) {
			return;
		}

		// The nonce of the confirmation step is checked in render_confirm().
		$confirm = isset( $_GET['confirm'] ) ? sanitize_key( wp_unslash( $_GET['confirm'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( '' !== $confirm ) {
			self::render_confirm( $confirm );
			return;
		}

		$sites  = Site_Registry::all();
		$active = (string) get_option( Importer::OPTION_ACTIVE, '' );
		?>
		<div class="wrap pumpmedya-sites">
			<h1><?php esc_html_e( 'Pumpmedya Sites', 'pumpmedya-sites' ); ?></h1>
			<p class="pumpmedya-sites__intro">
				<?php esc_html_e( 'Pick a starter site and import it. Before anything is written you see what the import will create, update and keep. Import creates the pages, sets the front page if you have not chosen one, builds the menu, writes the header and footer and applies the colors and fonts. Everything is made of core blocks, so you can edit it afterwards in the editor.', 'pumpmedya-sites' ); ?>
			</p>
			<p class="pumpmedya-sites__intro">
				<?php esc_html_e( 'Importing again updates what the plugin created. Anything you changed yourself since the last import is left alone and listed as skipped.', 'pumpmedya-sites' ); ?>
			</p>

			<?php self::render_theme_notice(); ?>
			<?php self::render_result(); ?>

			<?php if ( empty( $sites ) ) : ?>
				<p><?php esc_html_e( 'No starter sites are available.', 'pumpmedya-sites' ); ?></p>
			<?php else : ?>
				<ul class="pumpmedya-sites__grid">
					<?php foreach ( $sites as $site ) : ?>
						<?php self::render_card( $site, $site['slug'] === $active ); ?>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Renders one site card.
	 *
	 * @param array $site      Site.
	 * @param bool  $is_active Whether this site was imported last.
	 * @return void
	 */
	private static function render_card( array $site, $is_active ) {
		$preview = '';
		foreach ( array( 'screenshot.webp', 'screenshot.jpg', 'screenshot.png', 'screenshot.svg' ) as $file ) {
			if ( is_readable( $site['dir'] . $file ) ) {
				$preview = $site['url'] . $file;
				break;
			}
		}
		$heading_id = 'pumppress-site-' . $site['slug'];
		$label      = $is_active ? __( 'Import again', 'pumpmedya-sites' ) : __( 'Import', 'pumpmedya-sites' );
		/* translators: %s: starter site name. */
		$aria = sprintf( __( 'Import %s', 'pumpmedya-sites' ), $site['name'] );
		?>
		<li class="pumpmedya-sites__card<?php echo $is_active ? ' is-active' : ''; ?>" aria-labelledby="<?php echo esc_attr( $heading_id ); ?>">
			<div class="pumpmedya-sites__preview">
				<?php if ( '' !== $preview ) : ?>
					<img src="<?php echo esc_url( $preview ); ?>" alt="" loading="lazy" />
				<?php else : ?>
					<span class="pumpmedya-sites__monogram" aria-hidden="true"><?php echo esc_html( self::initial( $site['name'] ) ); ?></span>
				<?php endif; ?>
			</div>
			<div class="pumpmedya-sites__body">
				<?php if ( '' !== $site['sector'] ) : ?>
					<p class="pumpmedya-sites__sector"><?php echo esc_html( $site['sector'] ); ?></p>
				<?php endif; ?>
				<h2 id="<?php echo esc_attr( $heading_id ); ?>" class="pumpmedya-sites__name">
					<?php echo esc_html( $site['name'] ); ?>
					<?php if ( $is_active ) : ?>
						<span class="pumpmedya-sites__badge"><?php esc_html_e( 'Imported', 'pumpmedya-sites' ); ?></span>
					<?php endif; ?>
				</h2>
				<?php if ( '' !== $site['description'] ) : ?>
					<p class="pumpmedya-sites__description"><?php echo esc_html( $site['description'] ); ?></p>
				<?php endif; ?>
				<p class="pumpmedya-sites__meta">
					<?php
					echo esc_html(
						sprintf(
							/* translators: %d: number of pages. */
							_n( '%d page', '%d pages', count( $site['pages'] ), 'pumpmedya-sites' ),
							count( $site['pages'] )
						)
					);
					?>
				</p>
				<?php if ( Importer::theme_supported() ) : ?>
					<form method="get" action="<?php echo esc_url( admin_url( 'themes.php' ) ); ?>">
						<input type="hidden" name="page" value="<?php echo esc_attr( self::SLUG ); ?>" />
						<input type="hidden" name="confirm" value="<?php echo esc_attr( $site['slug'] ); ?>" />
						<?php wp_nonce_field( self::plan_nonce_action( $site['slug'] ), '_wpnonce', false ); ?>
						<?php submit_button( $label, $is_active ? 'secondary' : 'primary', '', false, array( 'aria-label' => $aria ) ); ?>
					</form>
				<?php else : ?>
					<?php submit_button( $label, 'secondary', '', false, array( 'disabled' => 'disabled', 'aria-describedby' => 'pumpmedya-sites-theme-notice' ) ); ?>
				<?php endif; ?>
			</div>
		</li>
		<?php
	}

	/**
	 * Renders the confirmation step: a dry run of the import.
	 *
	 * @param string $slug Site slug.
	 * @return void
	 */
	private static function render_confirm( $slug ) {
		$back  = add_query_arg( 'page', self::SLUG, admin_url( 'themes.php' ) );
		$nonce = isset( $_GET['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ) : '';
		$site  = Site_Registry::get( $slug );
		?>
		<div class="wrap pumpmedya-sites">
		<?php
		if ( ! wp_verify_nonce( $nonce, self::plan_nonce_action( $slug ) ) || null === $site ) {
			?>
			<h1><?php esc_html_e( 'Pumpmedya Sites', 'pumpmedya-sites' ); ?></h1>
			<div class="notice notice-error inline"><p><?php esc_html_e( 'This link has expired. Go back to the list and click Import again.', 'pumpmedya-sites' ); ?></p></div>
			<p><a href="<?php echo esc_url( $back ); ?>"><?php esc_html_e( 'Back to Pumpmedya Sites', 'pumpmedya-sites' ); ?></a></p>
			</div>
			<?php
			return;
		}

		/* translators: %s: starter site name. */
		$title = sprintf( __( 'Import %s', 'pumpmedya-sites' ), $site['name'] );
		?>
			<h1><?php echo esc_html( $title ); ?></h1>
		<?php
		if ( ! Importer::theme_supported() ) {
			self::render_theme_notice();
			?>
			<p><a href="<?php echo esc_url( $back ); ?>"><?php esc_html_e( 'Back to Pumpmedya Sites', 'pumpmedya-sites' ); ?></a></p>
			</div>
			<?php
			return;
		}

		$plan = Importer::plan( $slug );
		if ( 'uploads' === $plan['refused'] ) {
			?>
			<div class="notice notice-error inline"><p><?php echo esc_html( implode( ' ', $plan['errors'] ) ); ?></p></div>
			<p><a href="<?php echo esc_url( $back ); ?>"><?php esc_html_e( 'Back to Pumpmedya Sites', 'pumpmedya-sites' ); ?></a></p>
			</div>
			<?php
			return;
		}
		?>
			<p class="pumpmedya-sites__intro"><?php esc_html_e( 'Nothing has been changed yet. This is what the import will do on your site:', 'pumpmedya-sites' ); ?></p>

			<ul class="pumpmedya-sites__changes">
				<?php foreach ( self::plan_notes( $plan, $site ) as $note ) : ?>
					<li><?php echo esc_html( $note ); ?></li>
				<?php endforeach; ?>
			</ul>

			<?php
			$groups = array(
				'created' => __( 'Will be created', 'pumpmedya-sites' ),
				'updated' => __( 'Will be updated', 'pumpmedya-sites' ),
				'skipped' => __( 'Will be kept as you left it', 'pumpmedya-sites' ),
			);
			?>
			<div class="pumpmedya-sites__plan">
				<?php foreach ( $groups as $group => $heading ) : ?>
					<?php
					if ( empty( $plan[ $group ] ) ) {
						continue;
					}
					?>
					<div class="pumpmedya-sites__plan-group">
						<h2><?php echo esc_html( $heading ); ?></h2>
						<ul class="pumpmedya-sites__list">
							<?php foreach ( $plan[ $group ] as $item ) : ?>
								<li>
								<?php
								if ( 'skipped' === $group ) {
									echo esc_html(
										sprintf(
											/* translators: 1: item name, 2: reason it is kept. */
											__( '%1$s (%2$s)', 'pumpmedya-sites' ),
											self::describe( (string) $item, $site ),
											Importer::reason_text( isset( $plan['reasons'][ $item ] ) ? (string) $plan['reasons'][ $item ] : '' )
										)
									);
								} else {
									echo esc_html( self::describe( (string) $item, $site ) );
								}
								?>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endforeach; ?>
			</div>

			<?php if ( ! empty( $plan['errors'] ) ) : ?>
				<div class="notice notice-error inline">
					<p><?php esc_html_e( 'Some parts of this site cannot be imported:', 'pumpmedya-sites' ); ?></p>
					<ul class="pumpmedya-sites__list">
						<?php foreach ( $plan['errors'] as $error ) : ?>
							<li><?php echo esc_html( (string) $error ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="pumpmedya-sites__confirm">
				<input type="hidden" name="action" value="<?php echo esc_attr( self::ACTION ); ?>" />
				<input type="hidden" name="site" value="<?php echo esc_attr( $site['slug'] ); ?>" />
				<?php wp_nonce_field( self::nonce_action( $site['slug'] ) ); ?>
				<?php $photo_bytes = Photos::total_bytes( $site ); ?>
				<?php if ( $photo_bytes > 0 ) : ?>
					<p>
						<label for="pumpmedya-sites-photos">
							<input type="checkbox" name="photos" id="pumpmedya-sites-photos" value="1" />
							<?php
							echo esc_html(
								sprintf(
									/* translators: %s: download size, for example 3 MB. */
									__( 'Use photographs instead of illustrations (downloads %s from pumpmedya.com)', 'pumpmedya-sites' ),
									size_format( $photo_bytes, 1 )
								)
							);
							?>
						</label>
					</p>
					<p class="description"><?php esc_html_e( 'The photos are saved in your uploads folder. Your site sends no other data; pumpmedya.com sees your server address like any web request.', 'pumpmedya-sites' ); ?></p>
				<?php endif; ?>
				<p>
					<label for="pumpmedya-sites-credit">
						<input type="checkbox" name="credit" id="pumpmedya-sites-credit" value="1" />
						<?php esc_html_e( 'Add a small "PumpPress by Pumpmedya" credit link to the footer', 'pumpmedya-sites' ); ?>
					</label>
				</p>
				<p class="pumpmedya-sites__actions">
					<?php submit_button( $title, 'primary', 'submit', false ); ?>
					<a class="button button-link" href="<?php echo esc_url( $back ); ?>"><?php esc_html_e( 'Cancel', 'pumpmedya-sites' ); ?></a>
				</p>
			</form>
		</div>
		<?php
	}

	/**
	 * Plain sentences about the visible changes of a planned import.
	 *
	 * @param array $plan Result of Importer::plan().
	 * @param array $site Site.
	 * @return string[]
	 */
	private static function plan_notes( array $plan, array $site ) {
		$notes   = array();
		$changes = array_merge( $plan['created'], $plan['updated'] );
		$details = $plan['details'];

		if ( isset( $details['front_page'] ) ) {
			$front = $details['front_page'];
			if ( in_array( 'front_page', $plan['skipped'], true ) ) {
				$notes[] = isset( $plan['reasons']['front_page'] ) && Importer::REASON_TRASHED === $plan['reasons']['front_page']
					/* translators: %s: page title. */
					? sprintf( __( 'Front page: kept. The "%s" page of this site is in the trash.', 'pumpmedya-sites' ), $front['page_title'] )
					/* translators: 1: current front page title, 2: page title of the starter site. */
					: sprintf( __( 'Front page: your current front page "%1$s" is kept. You can show "%2$s" instead in Settings > Reading.', 'pumpmedya-sites' ), $front['current_title'], $front['page_title'] );
			} elseif ( ! empty( $front['same_page'] ) && ! $front['shows_posts'] ) {
				/* translators: %s: page title. */
				$notes[] = sprintf( __( 'Front page: stays "%s".', 'pumpmedya-sites' ), $front['page_title'] );
			} elseif ( $front['current_id'] && ! $front['shows_posts'] ) {
				/* translators: 1: current front page title, 2: page title of the starter site. */
				$notes[] = sprintf( __( 'Front page: your current front page "%1$s" (from an earlier starter site import) will be replaced by "%2$s".', 'pumpmedya-sites' ), $front['current_title'], $front['page_title'] );
			} else {
				/* translators: %s: page title. */
				$notes[] = sprintf( __( 'Front page: your front page shows your latest posts now. It will show the page "%s".', 'pumpmedya-sites' ), $front['page_title'] );
			}
		}

		foreach ( array( 'header', 'footer' ) as $area ) {
			$item = 'template_part:' . $area;
			if ( in_array( $item, $changes, true ) ) {
				$notes[] = 'header' === $area
					/* translators: %s: starter site name. */
					? sprintf( __( 'Header: the header of your theme is replaced by the %s header.', 'pumpmedya-sites' ), $site['name'] )
					/* translators: %s: starter site name. */
					: sprintf( __( 'Footer: the footer of your theme is replaced by the %s footer.', 'pumpmedya-sites' ), $site['name'] );
			} elseif ( in_array( $item, $plan['skipped'], true ) ) {
				$notes[] = 'header' === $area
					? __( 'Header: your own header is kept.', 'pumpmedya-sites' )
					: __( 'Footer: your own footer is kept.', 'pumpmedya-sites' );
			}
		}

		if ( in_array( 'global_styles', $changes, true ) ) {
			/* translators: %s: starter site name. */
			$notes[] = sprintf( __( 'Styles: the %s colors, type sizes and element styles are merged into your global styles, and its fonts are used while the site is active.', 'pumpmedya-sites' ), $site['name'] );
		} elseif ( in_array( 'global_styles', $plan['skipped'], true ) ) {
			$notes[] = __( 'Styles: you changed your global styles after the last import, so they are kept.', 'pumpmedya-sites' );
		}

		if ( isset( $details['navigation'] ) && in_array( 'navigation', $changes, true ) ) {
			$notes[] = sprintf(
				/* translators: 1: menu name, 2: number of links. */
				_n( 'Menu: "%1$s" with %2$d link, shown in the header.', 'Menu: "%1$s" with %2$d links, shown in the header.', (int) $details['navigation']['links'], 'pumpmedya-sites' ),
				$details['navigation']['title'],
				(int) $details['navigation']['links']
			);
		} elseif ( in_array( 'navigation', $plan['skipped'], true ) ) {
			$notes[] = __( 'Menu: you edited the menu after the last import, so it is kept.', 'pumpmedya-sites' );
		}

		if ( isset( $details['assets'] ) ) {
			$notes[] = sprintf(
				/* translators: 1: number of images, 2: folder. */
				_n( 'Images: %1$d image is copied to %2$s, so it stays on your site even if you remove this plugin.', 'Images: %1$d images are copied to %2$s, so they stay on your site even if you remove this plugin.', (int) $details['assets']['files'], 'pumpmedya-sites' ),
				(int) $details['assets']['files'],
				'wp-content/uploads/pumpmedya-sites/' . $site['slug'] . '/'
			);
			if ( ! empty( $details['assets']['kept'] ) ) {
				/* translators: %s: comma separated file names. */
				$notes[] = sprintf( __( 'Images you replaced are kept: %s.', 'pumpmedya-sites' ), implode( ', ', $details['assets']['kept'] ) );
			}
		}

		return $notes;
	}

	/**
	 * Explains that imports need the PumpPress theme, with an activation link.
	 *
	 * @return void
	 */
	private static function render_theme_notice() {
		if ( Importer::theme_supported() ) {
			return;
		}

		$link = '';
		if ( current_user_can( 'switch_themes' ) ) {
			$theme = wp_get_theme( Importer::THEME );
			$link  = $theme->exists()
				? wp_nonce_url( add_query_arg( array( 'action' => 'activate', 'stylesheet' => Importer::THEME ), admin_url( 'themes.php' ) ), 'switch-theme_' . Importer::THEME )
				: admin_url( 'themes.php' );
		}
		?>
		<div class="notice notice-warning inline" id="pumpmedya-sites-theme-notice">
			<p>
				<?php
				echo esc_html(
					sprintf(
						/* translators: %s: name of the active theme. */
						__( 'Starter sites can only be imported into the PumpPress theme. Your active theme is %s: an import would replace its header, footer, colors and fonts.', 'pumpmedya-sites' ),
						wp_get_theme()->get( 'Name' )
					)
				);
				?>
				<?php if ( '' !== $link ) : ?>
					<a href="<?php echo esc_url( $link ); ?>"><?php esc_html_e( 'Activate PumpPress', 'pumpmedya-sites' ); ?></a>
				<?php endif; ?>
			</p>
		</div>
		<?php
	}

	/**
	 * Shows the result of the last import of the current user, once.
	 *
	 * @return void
	 */
	private static function render_result() {
		$result = get_transient( self::result_key() );
		if ( ! is_array( $result ) ) {
			return;
		}
		delete_transient( self::result_key() );

		$site    = Site_Registry::get( isset( $result['site'] ) ? (string) $result['site'] : '' );
		$name    = $site ? $site['name'] : ( isset( $result['site'] ) ? (string) $result['site'] : '' );
		$created = isset( $result['created'] ) ? (array) $result['created'] : array();
		$updated = isset( $result['updated'] ) ? (array) $result['updated'] : array();
		$skipped = isset( $result['skipped'] ) ? (array) $result['skipped'] : array();
		$errors  = isset( $result['errors'] ) ? (array) $result['errors'] : array();
		$reasons = isset( $result['reasons'] ) ? (array) $result['reasons'] : array();
		$class   = empty( $errors ) ? ( empty( $skipped ) ? 'notice-success' : 'notice-warning' ) : 'notice-error';
		?>
		<div class="notice <?php echo esc_attr( $class ); ?> is-dismissible">
			<p>
				<strong>
				<?php
				if ( ! empty( $result['refused'] ) ) {
					/* translators: %s: site name. */
					echo esc_html( sprintf( __( '%s was not imported.', 'pumpmedya-sites' ), $name ) );
				} else {
					echo esc_html(
						sprintf(
							/* translators: 1: site name, 2: created count, 3: updated count, 4: skipped count. */
							__( '%1$s imported: %2$d created, %3$d updated, %4$d skipped.', 'pumpmedya-sites' ),
							$name,
							count( $created ),
							count( $updated ),
							count( $skipped )
						)
					);
				}
				?>
				</strong>
				<?php if ( empty( $errors ) && empty( $skipped ) ) : ?>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'View site', 'pumpmedya-sites' ); ?></a>
				<?php endif; ?>
			</p>
			<?php if ( ! empty( $skipped ) ) : ?>
				<p><?php esc_html_e( 'Skipped, your version is kept:', 'pumpmedya-sites' ); ?></p>
				<ul class="pumpmedya-sites__list">
					<?php foreach ( $skipped as $item ) : ?>
						<li>
						<?php
						echo esc_html(
							sprintf(
								/* translators: 1: item name, 2: reason it was skipped. */
								__( '%1$s (%2$s)', 'pumpmedya-sites' ),
								self::describe( (string) $item, $site ),
								Importer::reason_text( isset( $reasons[ $item ] ) ? (string) $reasons[ $item ] : '' )
							)
						);
						?>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<?php if ( ! empty( $errors ) ) : ?>
				<ul class="pumpmedya-sites__list">
					<?php foreach ( $errors as $error ) : ?>
						<li><?php echo esc_html( (string) $error ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Human readable name for a result item.
	 *
	 * @param string     $item Result item, for example "page:about".
	 * @param array|null $site Site, for page titles.
	 * @return string
	 */
	private static function describe( $item, $site ) {
		if ( 0 === strpos( $item, 'page:' ) ) {
			$slug  = substr( $item, 5 );
			$title = ( $site && isset( $site['pages'][ $slug ] ) ) ? $site['pages'][ $slug ]['title'] : $slug;
			/* translators: %s: page title. */
			return sprintf( __( 'Page: %s', 'pumpmedya-sites' ), $title );
		}

		$labels = array(
			'assets'               => __( 'Images in the uploads folder', 'pumpmedya-sites' ),
			'photos'               => __( 'Photographs in the uploads folder', 'pumpmedya-sites' ),
			'front_page'           => __( 'Front page setting', 'pumpmedya-sites' ),
			'navigation'           => __( 'Navigation menu', 'pumpmedya-sites' ),
			'template_part:header' => __( 'Header', 'pumpmedya-sites' ),
			'template_part:footer' => __( 'Footer', 'pumpmedya-sites' ),
			'global_styles'        => __( 'Styles (colors and typography)', 'pumpmedya-sites' ),
		);

		return isset( $labels[ $item ] ) ? $labels[ $item ] : $item;
	}

	/**
	 * First letter of a site name for the card without a screenshot.
	 *
	 * @param string $name Site name.
	 * @return string
	 */
	private static function initial( $name ) {
		return function_exists( 'mb_substr' ) ? mb_substr( $name, 0, 1 ) : substr( $name, 0, 1 );
	}

	/**
	 * Transient key for the current user's last result.
	 *
	 * @return string
	 */
	private static function result_key() {
		return 'pumppress_sites_result_' . get_current_user_id();
	}
}
