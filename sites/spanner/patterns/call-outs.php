<?php
/**
 * Title: Radley Heating call-outs
 * Description: Gallery page of an emergency plumber and heating engineer: a log of real jobs with the time each took, the areas covered and reviews.
 * Categories: pumpmedya-sites
 * Keywords: plumber, gallery, jobs, call-outs, reviews
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

/* translators: 1: rating, 2: number of reviews. */
$pumppress_sites_spanner_rating = sprintf( __( '%1$s out of 5, %2$s reviews.', 'pumpmedya-sites' ), '4.9', '486' );

$pumppress_sites_spanner_blocks = array(
	pumppress_sites_spanner_page_header(
		__( 'Call-out log', 'pumpmedya-sites' ),
		__( 'Real jobs, real clocks.', 'pumpmedya-sites' ),
		__( 'A trade site full of stock photos tells you nothing. These are jobs from the last few weeks across Croydon and South London, with the time it took from the phone ringing to the work being signed off.', 'pumpmedya-sites' )
	),

	pumppress_sites_section( pumppress_sites_spanner_job_cards( 8 ) ),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_spanner_intro(
					__( 'Where we go', 'pumpmedya-sites' ),
					__( 'The patches, and who covers them.', 'pumpmedya-sites' ),
					__( 'Outside these postcodes we will still come out for booked work, but the 90 minute promise only applies to the areas below.', 'pumpmedya-sites' )
				),
				pumppress_sites_spanner_area_cards(),
			)
		),
		'surface'
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'What people said afterwards', 'pumpmedya-sites' ), 'accent-deep' ),
				pumppress_sites_heading( $pumppress_sites_spanner_rating ),
				pumppress_sites_spanner_reviews(),
				pumppress_sites_buttons( array( pumppress_sites_spanner_button( __( 'Book an engineer', 'pumpmedya-sites' ), pumppress_sites_spanner_url( 'contact' ), 'line' ) ), '50' ),
			)
		)
	),

	pumppress_sites_spanner_band(
		__( 'Yours could be on this page next week.', 'pumpmedya-sites' ),
		__( 'An engineer at your door within 90 minutes, or the call-out is free.', 'pumpmedya-sites' )
	),
);

return pumppress_sites_join( $pumppress_sites_spanner_blocks );
