<?php
/**
 * Title: Riverside Physio the clinic
 * Description: Gallery page of a physiotherapy clinic: picture cards of the rooms, what the first 45 minutes look like and patient reviews.
 * Categories: pumpmedya-sites
 * Keywords: physiotherapy, gallery, clinic, facilities
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_bloom_blocks = array(
	pumppress_sites_bloom_page_header(
		__( 'The clinic', 'pumpmedya-sites' ),
		__( 'Ground floor, step free, and a gym behind every room.', 'pumpmedya-sites' ),
		__( '7 Kingsmead Square, Bath BA1 2AB. Charlotte Street car park is a four minute walk. Two accessible bays on Kingsmead Street.', 'pumpmedya-sites' )
	),

	pumppress_sites_section( pumppress_sites_bloom_facility_cards() ),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Your first visit', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'What the 45 minutes actually look like.', 'pumpmedya-sites' ) ),
				pumppress_sites_bloom_steps(
					array(
						array( __( 'Minutes 0 to 10', 'pumpmedya-sites' ), __( 'The story', 'pumpmedya-sites' ), __( 'What happened, what makes it worse, what you have already tried, and what you want to get back to. Bring any scan reports.', 'pumpmedya-sites' ) ),
						array( __( 'Minutes 10 to 25', 'pumpmedya-sites' ), __( 'Testing', 'pumpmedya-sites' ), __( 'Movement, strength on both sides, and the specific tests for your joint. We write the numbers down so session five has something to compare against.', 'pumpmedya-sites' ) ),
						array( __( 'Minutes 25 to 40', 'pumpmedya-sites' ), __( 'Treatment', 'pumpmedya-sites' ), __( 'Hands-on work, needling if you want it, then the first loaded exercise done here with us so you know it is safe.', 'pumpmedya-sites' ) ),
						array( __( 'Minutes 40 to 45', 'pumpmedya-sites' ), __( 'The plan', 'pumpmedya-sites' ), __( 'How long we think it will take, how many sessions, and the two or three exercises for this week, emailed before you reach the car park.', 'pumpmedya-sites' ) ),
					)
				),
			)
		),
		'',
		true
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Patients', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'What people say afterwards.', 'pumpmedya-sites' ) ),
				pumppress_sites_bloom_review_cards(),
			)
		),
		'paper'
	),

	pumppress_sites_bloom_band_book( __( 'Have a look around in person.', 'pumpmedya-sites' ), __( 'Assessments run from 7:30, so you can be seen and at your desk by nine.', 'pumpmedya-sites' ) ),
);

return pumppress_sites_join( $pumppress_sites_bloom_blocks );
