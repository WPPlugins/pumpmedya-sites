<?php
/**
 * Title: The Aldwick rooms and rates
 * Description: Rooms page of a boutique seafront hotel: every room type with its size, bed, outlook and rate, the offers, spa prices, house notes and questions.
 * Categories: pumpmedya-sites
 * Keywords: hotel, rooms, rates, offers, spa
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_suite_spa = pumppress_sites_suite_spa();

$pumppress_sites_suite_blocks = array(
	pumppress_sites_suite_page_header(
		__( 'Rooms and rates', 'pumpmedya-sites' ),
		__( 'Six room types across four floors.', 'pumpmedya-sites' ),
		__( 'Rates are per room per night and include a cooked breakfast, the spa, and free cancellation up to 48 hours before arrival. Prices rise at weekends and through July and August; the figure below is the lowest we publish.', 'pumpmedya-sites' )
	),

	// Every room.
	pumppress_sites_section( pumppress_sites_suite_room_rows() ),

	// Offers.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_suite_head(
					__( 'Offers', 'pumpmedya-sites' ),
					esc_html__( 'Direct only, and worth the two minutes.', 'pumpmedya-sites' ),
					__( 'Quote the offer name when you enquire and we apply it before you pay anything.', 'pumpmedya-sites' )
				),
				pumppress_sites_suite_offer_cards(),
			)
		),
		'surface',
		false,
		'offers'
	),

	// Spa prices.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_suite_head( __( 'In the spa', 'pumpmedya-sites' ), esc_html__( 'Treatment prices, in the open.', 'pumpmedya-sites' ), $pumppress_sites_suite_spa['intro'] ),
				pumppress_sites_suite_stack( pumppress_sites_suite_list( $pumppress_sites_suite_spa['treatments'] ), '0', '', '' ),
			)
		)
	),

	// House notes.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_suite_head( __( 'House notes', 'pumpmedya-sites' ), esc_html__( 'The things people ring up to ask.', 'pumpmedya-sites' ) ),
				pumppress_sites_suite_notes(),
			)
		),
		'',
		true
	),

	// Questions.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_suite_head( __( 'Questions', 'pumpmedya-sites' ), esc_html__( 'Before you book.', 'pumpmedya-sites' ) ),
				pumppress_sites_suite_faqs(),
			)
		),
		'',
		true
	),

	pumppress_sites_suite_band( __( 'Tell us the dates and we will hold the room.', 'pumpmedya-sites' ), __( 'Reception answers until eleven at night, and the enquiry form goes to the same place.', 'pumpmedya-sites' ) ),
);

echo pumppress_sites_join( $pumppress_sites_suite_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts in includes/sections.php.
