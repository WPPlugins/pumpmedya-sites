<?php
/**
 * Title: Lantern gallery
 * Description: Gallery page of a country inn: picture cards of the rooms, the food and the views.
 * Categories: pumpmedya-sites
 * Keywords: inn, hotel, gallery, photos, rooms
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_lantern_blocks = array(
	pumppress_sites_lantern_page_header(
		'rydal-water.svg',
		__( 'Rydal Water at dusk', 'pumpmedya-sites' ),
		__( 'Gallery', 'pumpmedya-sites' ),
		__( 'Rooms, plates and the view from the gate.', 'pumpmedya-sites' ),
		__( 'Photographs from around the house and the valley, most of them taken in the hour before dinner.', 'pumpmedya-sites' )
	),

	pumppress_sites_lantern_section( pumppress_sites_lantern_gallery_cards() ),
);

echo pumppress_sites_join( $pumppress_sites_lantern_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts in includes/sections.php.
