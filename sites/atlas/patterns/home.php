<?php
/**
 * Title: Northline home
 * Description: Front page of a removals and courier firm: hero with an estimate card, services, coverage rings, recent jobs, reviews and a survey band.
 * Categories: pumpmedya-sites
 * Keywords: removals, courier, man and van, office move, storage
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_atlas_proof = array();
foreach (
	array(
		array( '4.9', __( '2140 reviews', 'pumpmedya-sites' ) ),
		array( '14', __( 'vans, own crews', 'pumpmedya-sites' ) ),
		array( __( '90 min', 'pumpmedya-sites' ), __( 'courier inside M25', 'pumpmedya-sites' ) ),
	) as $pumppress_sites_atlas_fact
) {
	$pumppress_sites_atlas_proof[] = pumppress_sites_atlas_p(
		'<strong>' . pumppress_sites_text( $pumppress_sites_atlas_fact[0] ) . '</strong>' . pumppress_sites_text( $pumppress_sites_atlas_fact[1] ),
		array(
			'color' => 'on-navy-soft',
			'px'    => '14px',
		)
	);
}

$pumppress_sites_atlas_hero_text = pumppress_sites_join(
	array(
		pumppress_sites_atlas_eyebrow( __( 'London, Herts and Essex · since 2012', 'pumpmedya-sites' ), 'sky' ),
		"<!-- wp:heading {\"level\":1} -->\n<h1 class=\"wp-block-heading\">" . esc_html__( 'Moved today.', 'pumpmedya-sites' ) . ' <mark style="background-color:transparent" class="has-inline-color has-sky-color">' . esc_html__( 'Tracked', 'pumpmedya-sites' ) . '</mark> ' . esc_html__( 'the whole way.', 'pumpmedya-sites' ) . "</h1>\n<!-- /wp:heading -->",
		pumppress_sites_lead( __( 'Fixed quotes after a two-minute video survey, our own crews in our own vans, and a tracking link so you can watch your things arrive. Removals, office moves and same-day courier, seven days a week.', 'pumpmedya-sites' ), 'on-navy' ),
		'<!-- wp:group {"className":"atlas-proof","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":"22px"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->' . "\n"
			. '<div class="wp-block-group atlas-proof" style="margin-top:var(--wp--preset--spacing--50)">' . implode( "\n\n", $pumppress_sites_atlas_proof ) . "</div>\n<!-- /wp:group -->",
	)
);

$pumppress_sites_atlas_blocks = array(
	// Hero: navy ground with route lines, text left, the estimate card right.
	'<!-- wp:group {"align":"full","className":"atlas-hero","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"backgroundColor":"navy","textColor":"base","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull atlas-hero has-base-color has-navy-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">'
		. pumppress_sites_columns( $pumppress_sites_atlas_hero_text, pumppress_sites_atlas_quote_card(), '53%', 'center' )
		. "</div>\n<!-- /wp:group -->",

	// Services.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_atlas_eyebrow( __( 'Services', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'From a parcel to a four-bed house.', 'pumpmedya-sites' ) ),
				pumppress_sites_atlas_service_cards(),
			)
		)
	),

	// Coverage: the rings and the three zones.
	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_atlas_image( 'coverage.svg', __( 'Coverage rings around the depot at EN9: inside the M25, the home counties, England and Wales', 'pumpmedya-sites' ), '1/1' ),
			pumppress_sites_join(
				array(
					pumppress_sites_atlas_eyebrow( __( 'Coverage', 'pumpmedya-sites' ) ),
					pumppress_sites_heading( __( 'Three rings, three promises.', 'pumpmedya-sites' ) ),
					pumppress_sites_atlas_zones(),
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

	// Recent jobs.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_atlas_eyebrow( __( 'Recent jobs', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'What went where last month.', 'pumpmedya-sites' ) ),
				pumppress_sites_atlas_job_tiles( 3 ),
				pumppress_sites_buttons( array( pumppress_sites_atlas_button( __( 'Fleet and more jobs', 'pumpmedya-sites' ), pumppress_sites_atlas_url( 'fleet-and-jobs' ), 'line' ) ), '40' ),
			)
		),
		'surface'
	),

	// Reviews.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_atlas_eyebrow( __( 'Reviews', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( '4.9 from 2,140 moves.', 'pumpmedya-sites' ) ),
				pumppress_sites_atlas_reviews(),
				pumppress_sites_atlas_badges(),
			)
		)
	),

	pumppress_sites_atlas_band( __( 'Book the survey, get the price.', 'pumpmedya-sites' ), __( 'Two minutes on a video call. Fixed quote within 24 hours.', 'pumpmedya-sites' ), __( 'Book a video survey', 'pumpmedya-sites' ), pumppress_sites_atlas_url( 'get-a-quote' ) ),
);

echo pumppress_sites_join( $pumppress_sites_atlas_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts in includes/sections.php.
