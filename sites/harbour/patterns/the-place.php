<?php
/**
 * Title: Harbour the place
 * Description: Gallery page of a quayside seafood restaurant: picture cards of the rooms, the kitchen and the terrace, then the rooms and how to book them.
 * Categories: pumpmedya-sites
 * Keywords: restaurant, gallery, photos, rooms
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_harbour_blocks = array(
	pumppress_sites_harbour_page_header(
		__( 'The place', 'pumpmedya-sites' ),
		__( 'Sketched on the quay, photographs to follow.', 'pumpmedya-sites' ),
		__( 'Two rooms above the hatch, 74 covers, and a terrace with three tables that go to whoever books first on a clear evening.', 'pumpmedya-sites' )
	),

	pumppress_sites_section( pumppress_sites_harbour_place_cards() ),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_harbour_image( 'terrace.svg', __( 'Looking down the harbour from the terrace', 'pumpmedya-sites' ), '4/3', '4px 40px 4px 40px' ),
			pumppress_sites_join(
				array(
					pumppress_sites_intro(
						__( 'The rooms', 'pumpmedya-sites' ),
						__( 'Front room for the view, back room for a party.', 'pumpmedya-sites' ),
						__( 'The front room has six window tables looking at the fish quay and the abbey behind it. The back room seats twenty around one table and is the one people take for birthdays and wakes, with no hire charge if everybody eats.', 'pumpmedya-sites' )
					),
					pumppress_sites_harbour_notes(
						array(
							array( __( 'Window tables', 'pumpmedya-sites' ), __( 'Ask when you book. We hold them for two-hour sittings at weekends.', 'pumpmedya-sites' ) ),
							array( __( 'Back room', 'pumpmedya-sites' ), __( 'Twelve to twenty people, set menu from £29 a head, deposit of £5 a head.', 'pumpmedya-sites' ) ),
							array( __( 'Terrace', 'pumpmedya-sites' ), __( 'Three tables, blankets in the box by the door, first come at lunchtime.', 'pumpmedya-sites' ) ),
							array( __( 'Dogs', 'pumpmedya-sites' ), __( 'Welcome in the front room and outside, water bowl by the door.', 'pumpmedya-sites' ) ),
						)
					),
					pumppress_sites_buttons( array( pumppress_sites_harbour_button( __( 'Book a table', 'pumpmedya-sites' ), pumppress_sites_harbour_url( 'find-us' ), 'navy' ) ), '50' ),
				)
			),
			'50%',
			'center'
		),
		'',
		true,
		'',
		false
	),

	pumppress_sites_harbour_band( __( 'Come at golden hour and sit outside.', 'pumpmedya-sites' ), __( 'The terrace faces west up the harbour.', 'pumpmedya-sites' ) ),
);

return pumppress_sites_join( $pumppress_sites_harbour_blocks );
