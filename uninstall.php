<?php
/**
 * Uninstall: removes the plugin's options and transients only.
 *
 * Pages, menus, template parts, global styles and the images copied to
 * wp-content/uploads/pumpmedya-sites/ belong to the site owner (imported
 * content references them) and are kept.
 *
 * On multisite every site of the network is cleaned, since a network
 * activated plugin may have imported into any of them.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * Removes the plugin's options and transients from the current site.
 *
 * @return void
 */
function pumppress_sites_uninstall_site() {
	delete_option( 'pumppress_active_site' );
	delete_option( 'pumppress_active_site_theme' );
	delete_option( 'pumppress_sites_state' );
	delete_transient( 'pumppress_sites_registry' );

	// Import reports are stored per user, and only users who can import have one.
	$user_ids = get_users(
		array(
			'capability' => 'manage_options',
			'fields'     => 'ID',
		)
	);
	foreach ( $user_ids as $user_id ) {
		delete_transient( 'pumppress_sites_result_' . $user_id );
	}
}

if ( is_multisite() ) {
	$pumppress_sites_blog_ids = get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	);
	foreach ( $pumppress_sites_blog_ids as $pumppress_sites_blog_id ) {
		switch_to_blog( (int) $pumppress_sites_blog_id );
		pumppress_sites_uninstall_site();
		restore_current_blog();
	}
} else {
	pumppress_sites_uninstall_site();
}
