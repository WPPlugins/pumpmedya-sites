<?php
/**
 * Title: Haven the home
 * Description: Gallery page of a care home: the house and its wings, nine rooms and spaces with captions and a day at the home.
 * Categories: pumpmedya-sites
 * Keywords: care home, gallery, rooms, garden, photos
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_haven_blocks = array(
	pumppress_sites_haven_page_header(
		__( 'The home', 'pumpmedya-sites' ),
		__( 'Rooms and spaces, photographed as they are.', 'pumpmedya-sites' ),
		__( 'Nothing here is staged for the camera. If a room looks lived in, that is because somebody lives in it. Come and see the ones that are free rather than the ones in the pictures.', 'pumpmedya-sites' )
	),

	// The house.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro(
					__( 'Willow Grove House', 'pumpmedya-sites' ),
					__( 'A Victorian rectory with a modern wing behind it.', 'pumpmedya-sites' ),
					__( 'The old house holds the lounges, the dining room and eighteen rooms. Bramble Wing, built in 2014, holds dementia care and the nursing rooms, all on one level with direct access to the secure garden.', 'pumpmedya-sites' )
				),
				'<!-- wp:spacer {"height":"34px"} -->' . "\n" . '<div style="height:34px" aria-hidden="true" class="wp-block-spacer"></div>' . "\n<!-- /wp:spacer -->",
				pumppress_sites_haven_image( 'house.svg', __( 'Willow Grove House from the drive', 'pumpmedya-sites' ), '16/9', '14px' ),
			)
		)
	),

	// Rooms and spaces.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_haven_eyebrow( __( 'Rooms and spaces', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'Nine of the places you would see on a visit.', 'pumpmedya-sites' ) ),
				pumppress_sites_haven_spaces(),
			)
		),
		'',
		true
	),

	// A day at Willow Grove.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_haven_eyebrow( __( 'A day at Willow Grove', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'What happens between breakfast and the film club.', 'pumpmedya-sites' ) ),
				pumppress_sites_haven_day_cards(),
			)
		),
		'surface'
	),

	pumppress_sites_haven_band(
		__( 'Photographs only go so far.', 'pumpmedya-sites' ),
		__( 'Visiting is open every day from nine to eight. You do not need to ring first, though it helps the kitchen if you plan to stay for lunch.', 'pumpmedya-sites' ),
		array(
			pumppress_sites_haven_button( __( 'Arrange a visit', 'pumpmedya-sites' ), pumppress_sites_haven_url( 'contact' ), 'navy', true ),
			pumppress_sites_haven_button( pumppress_sites_haven_phone(), pumppress_sites_haven_phone_href(), 'line', true ),
		)
	),
);

return pumppress_sites_join( $pumppress_sites_haven_blocks );
