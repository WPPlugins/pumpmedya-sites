<?php
/**
 * Plugin Name:       Pumpmedya Sites
 * Plugin URI:        https://pumpmedya.com/pumppress
 * Description:       Ready-made starter sites for the PumpPress theme. Import a site to create its pages, menu, header, footer and styles with core blocks.
 * Version:           1.1.0
 * Requires at least: 6.6
 * Requires PHP:      7.4
 * Author:            Pumpmedya
 * Author URI:        https://pumpmedya.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       pumpmedya-sites
 *
 * @package PumpPress_Sites
 */

/*
Pumpmedya Sites, (C) 2026 Pumpmedya.

This program is free software; you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation; either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.
*/

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PUMPPRESS_SITES_VERSION', '1.1.0' );
define( 'PUMPPRESS_SITES_FILE', __FILE__ );
define( 'PUMPPRESS_SITES_DIR', plugin_dir_path( __FILE__ ) );
define( 'PUMPPRESS_SITES_URL', plugin_dir_url( __FILE__ ) );

require_once PUMPPRESS_SITES_DIR . 'includes/class-site-registry.php';
require_once PUMPPRESS_SITES_DIR . 'includes/blocks.php';
require_once PUMPPRESS_SITES_DIR . 'includes/class-assets.php';
require_once PUMPPRESS_SITES_DIR . 'includes/class-photos.php';
require_once PUMPPRESS_SITES_DIR . 'includes/class-importer.php';
require_once PUMPPRESS_SITES_DIR . 'includes/class-styles.php';
require_once PUMPPRESS_SITES_DIR . 'includes/class-patterns.php';
require_once PUMPPRESS_SITES_DIR . 'includes/class-admin-page.php';

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require_once PUMPPRESS_SITES_DIR . 'includes/class-cli-command.php';
	WP_CLI::add_command( 'pumpmedya-sites', 'PumpPress_Sites\\CLI_Command' );
}

/**
 * Returns the public URL of an image of a starter site.
 *
 * Points at the copy in wp-content/uploads/pumpmedya-sites/<site>/ that the
 * import makes, so imported content keeps working without the plugin; before
 * the first import it points at the file in the plugin. For use in site
 * patterns, for example:
 * pumppress_sites_asset_url( 'harbour', 'images/hero.svg' ).
 *
 * @param string $site_slug     Site slug (folder name under sites/).
 * @param string $relative_path Path relative to the site folder.
 * @return string URL, or an empty string when the path is not valid.
 */
function pumppress_sites_asset_url( $site_slug, $relative_path ) {
	return PumpPress_Sites\Assets::url( $site_slug, $relative_path );
}

/**
 * Returns the URL of a page imported from a starter site.
 *
 * Falls back to a pretty permalink guess when the page has not been
 * imported yet (for example when the pattern is shown in the inserter).
 * For use in site patterns, for example:
 * pumppress_sites_page_url( 'harbour', 'contact' ).
 *
 * @param string $site_slug Site slug.
 * @param string $page_slug Page slug as written in site.json.
 * @return string URL.
 */
function pumppress_sites_page_url( $site_slug, $page_slug ) {
	return PumpPress_Sites\Importer::page_url( $site_slug, $page_slug );
}

PumpPress_Sites\Styles::init();
PumpPress_Sites\Patterns::init();
PumpPress_Sites\Admin_Page::init();
