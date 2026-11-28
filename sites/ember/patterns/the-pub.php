<?php
/**
 * Title: Ember the pub
 * Description: Gallery page of a pub and grill: the four rooms, nine photograph cards and the busiest nights.
 * Categories: pumpmedya-sites
 * Keywords: pub, gallery, rooms, photos, events
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_ember_blocks = array(
	pumppress_sites_ember_page_header(
		__( 'The pub', 'pumpmedya-sites' ),
		__( 'Four rooms, one fire, 96 seats.', 'pumpmedya-sites' ),
		__( 'Pick the room when you book and we will do our best to hold it. The front bar stays unbooked all week, so there is always somewhere to walk into.', 'pumpmedya-sites' )
	),

	pumppress_sites_ember_section( pumppress_sites_ember_room_cards() ),

	pumppress_sites_ember_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Photographs', 'pumpmedya-sites' ), 'accent-deep' ),
				pumppress_sites_heading( __( 'Taken on ordinary nights, not by a stylist.', 'pumpmedya-sites' ) ),
				pumppress_sites_ember_gallery_tiles(),
			)
		),
		'',
		true
	),

	pumppress_sites_ember_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Coming up', 'pumpmedya-sites' ), 'accent' ),
				pumppress_sites_heading( __( 'The rooms are busiest on these nights.', 'pumpmedya-sites' ) ),
				pumppress_sites_ember_event_cards( 4, 4 ),
			)
		),
		'char'
	),

	pumppress_sites_ember_band(
		__( 'Want the snug to yourself?', 'pumpmedya-sites' ),
		__( 'Fourteen seats, one long table, bookable for parties of eight and over.', 'pumpmedya-sites' ),
		array( pumppress_sites_ember_button( __( 'Ask about the snug', 'pumpmedya-sites' ), pumppress_sites_ember_url( 'find-us' ), 'ink' ) )
	),
);

return pumppress_sites_join( $pumppress_sites_ember_blocks );
