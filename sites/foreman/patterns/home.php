<?php
/**
 * Title: Foreman home
 * Description: Front page of a building firm: photo hero with proof points, hazard tape, services, before and after, four steps, recent work, reviews and a quote band.
 * Categories: pumpmedya-sites
 * Keywords: builder, construction, trades, kitchens, extensions
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

/* translators: 1: rating, 2: number of reviews. */
$pumppress_sites_foreman_rating = sprintf( __( '%1$s out of 5, %2$s reviews on Google.', 'pumpmedya-sites' ), '4.9', '212' );

$pumppress_sites_foreman_blocks = array(
	pumppress_sites_foreman_hero(),

	pumppress_sites_foreman_tape(),

	// What we do.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_foreman_intro(
					__( 'What we do', 'pumpmedya-sites' ),
					__( 'One team for the whole job.', 'pumpmedya-sites' ),
					__( 'Our own fitters, electricians and plumbers, so nobody is waiting on somebody else. Prices below are typical starting points; every job gets its own written quote.', 'pumpmedya-sites' )
				),
				pumppress_sites_foreman_service_cards(),
			)
		)
	),

	// Before and after.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_foreman_eyebrow( __( 'Before and after', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'Same kitchen. A Tuesday to a Friday.', 'pumpmedya-sites' ) ),
				pumppress_sites_foreman_before_after(),
			)
		),
		'',
		true
	),

	// How it works.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_foreman_eyebrow( __( 'How it works', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'No surprises. Four steps, in writing.', 'pumpmedya-sites' ) ),
				pumppress_sites_foreman_steps_grid(),
			)
		),
		'surface'
	),

	// Recent work.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_foreman_eyebrow( __( 'Recent work', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'Jobs from the last few months.', 'pumpmedya-sites' ) ),
				pumppress_sites_foreman_project_cards( 3 ),
				pumppress_sites_buttons( array( pumppress_sites_foreman_button( __( 'See all our work', 'pumpmedya-sites' ), pumppress_sites_foreman_url( 'our-work' ), 'line' ) ), '40' ),
			)
		)
	),

	// Reviews.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_foreman_eyebrow( __( 'Reviews', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( $pumppress_sites_foreman_rating ),
				pumppress_sites_foreman_review_cards(),
				pumppress_sites_foreman_trust(),
			)
		),
		'',
		true
	),

	pumppress_sites_foreman_band( __( 'Get a fixed quote this week.', 'pumpmedya-sites' ) ),
);

return pumppress_sites_join( $pumppress_sites_foreman_blocks );
