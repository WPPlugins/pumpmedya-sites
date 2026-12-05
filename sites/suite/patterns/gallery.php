<?php
/**
 * Title: The Aldwick gallery
 * Description: Gallery page of a boutique seafront hotel: captioned pictures of the rooms, spa, dining room and house, then the spa and the dining room in detail.
 * Categories: pumpmedya-sites
 * Keywords: hotel, gallery, spa, dining room, rooms
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_suite_spa    = pumppress_sites_suite_spa();
$pumppress_sites_suite_dining = pumppress_sites_suite_dining();

$pumppress_sites_suite_blocks = array(
	pumppress_sites_suite_page_header(
		__( 'Gallery', 'pumpmedya-sites' ),
		__( 'The house, the spa and the dining room, captioned.', 'pumpmedya-sites' ),
		__( 'Every picture says which room it is and which floor it is on. Nothing here is a stock shot of somebody else\'s hotel, and nothing has been widened with a lens we do not own.', 'pumpmedya-sites' )
	),

	// All the photographs.
	pumppress_sites_section( pumppress_sites_suite_shots( 12 ) ),

	// The spa.
	pumppress_sites_section(
		pumppress_sites_suite_stack(
			pumppress_sites_columns(
				pumppress_sites_suite_image( 'spa.svg', __( 'A treatment room in the basement spa', 'pumpmedya-sites' ) ),
				pumppress_sites_join(
					array(
						pumppress_sites_suite_intro(
							__( 'The spa', 'pumpmedya-sites' ),
							__( 'Four rooms, a hammam and a hydro pool, under the pavement.', 'pumpmedya-sites' ),
							$pumppress_sites_suite_spa['intro']
						),
						pumppress_sites_suite_list( $pumppress_sites_suite_spa['treatments'] ),
						pumppress_sites_suite_more( __( 'Book a treatment', 'pumpmedya-sites' ), pumppress_sites_suite_url( 'contact' ) ),
					)
				),
				'47%',
				'center'
			),
			'0',
			'suite-split'
		),
		'surface',
		false,
		'spa'
	),

	// The dining room.
	pumppress_sites_section(
		pumppress_sites_suite_stack(
			pumppress_sites_columns(
				pumppress_sites_suite_image( 'dining-room.svg', __( 'The dining room laid for evening service', 'pumpmedya-sites' ) ),
				pumppress_sites_join(
					array(
						pumppress_sites_suite_intro(
							__( 'The dining room', 'pumpmedya-sites' ),
							__( 'Thirty two covers, Wednesday to Sunday.', 'pumpmedya-sites' ),
							$pumppress_sites_suite_dining['intro']
						),
						pumppress_sites_suite_list( $pumppress_sites_suite_dining['dishes'] ),
						pumppress_sites_suite_p( $pumppress_sites_suite_dining['note'], array( 'color' => 'subtle', 'px' => '14px' ) ),
						pumppress_sites_suite_more( __( 'Book a table', 'pumpmedya-sites' ), pumppress_sites_suite_url( 'contact' ) ),
					)
				),
				'47%',
				'center'
			),
			'0',
			'suite-split'
		),
		'',
		false,
		'dining'
	),

	pumppress_sites_suite_band( __( 'Pick the room you liked the look of.', 'pumpmedya-sites' ), __( 'Every photograph is captioned with the room it belongs to, so you can ask for that one by name.', 'pumpmedya-sites' ), __( 'Rooms and rates', 'pumpmedya-sites' ), 'rooms-and-rates' ),
);

echo pumppress_sites_join( $pumppress_sites_suite_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts in includes/sections.php.
