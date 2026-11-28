<?php
/**
 * Title: Greenway home
 * Description: Front page of a garden design and build company: hero with a before and after, seasonal work, services, a rough cost card, build stages, recent gardens, reviews and a booking band.
 * Categories: pumpmedya-sites
 * Keywords: landscaping, garden design, patios, driveways, fencing
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_trowel_hero_text = pumppress_sites_join(
	array(
		pumppress_sites_eyebrow( __( 'Guildford and Surrey · since 2006', 'pumpmedya-sites' ) ),
		pumppress_sites_trowel_heading(
			/* translators: %s: one emphasised word. */
			str_replace( '%s', pumppress_sites_trowel_em( __( 'February', 'pumpmedya-sites' ) ), pumppress_sites_text( __( 'A garden that works in %s as well as June.', 'pumpmedya-sites' ) ) ),
			1,
			'xxx-large'
		),
		pumppress_sites_lead( __( 'We design and build gardens with our own crew, on a dated programme, with a cost against every area of the drawing. Levels and drainage first, planting that earns its place second.', 'pumpmedya-sites' ) ),
		pumppress_sites_trowel_buttons(
			array(
				pumppress_sites_trowel_button( __( 'Book a garden visit', 'pumpmedya-sites' ), pumppress_sites_trowel_url( 'contact' ) ),
				pumppress_sites_trowel_button( pumppress_sites_trowel_phone(), pumppress_sites_trowel_phone_href(), 'line' ),
			),
			'40',
			true
		),
		pumppress_sites_trowel_proof(),
	)
);

$pumppress_sites_trowel_blocks = array(
	// Hero: words on cream at the left, the before and after at the right.
	'<!-- wp:group {"align":"full","className":"trowel-hero","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull trowel-hero" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">'
		. pumppress_sites_columns(
			$pumppress_sites_trowel_hero_text,
			pumppress_sites_trowel_before_after( __( 'Shalford: the levelled plot in March, the finished lawn in May.', 'pumpmedya-sites' ) ),
			'52%',
			'center'
		)
		. "</div>\n<!-- /wp:group -->",

	// What we do this month.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro(
					__( 'What we do this month', 'pumpmedya-sites' ),
					__( 'Gardens run on a calendar. So do we.', 'pumpmedya-sites' ),
					__( 'Some work only makes sense in a certain window. Bare root hedging goes in when it is dormant, driveways go in when the ground is dry. Pick a season to see what we are booking.', 'pumpmedya-sites' )
				),
				pumppress_sites_trowel_season_calendar(),
			)
		),
		'paper'
	),

	// Services.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro(
					__( 'Services', 'pumpmedya-sites' ),
					__( 'Design, build and keep it alive.', 'pumpmedya-sites' ),
					__( 'Starting prices below are what a typical Surrey garden costs. Every job gets a fixed quote after we have walked it.', 'pumpmedya-sites' )
				),
				pumppress_sites_trowel_service_cards(),
			)
		)
	),

	// Rough cost.
	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_join(
				array(
					pumppress_sites_intro(
						__( 'Before you ring anyone', 'pumpmedya-sites' ),
						__( 'What does a garden like ours cost?', 'pumpmedya-sites' ),
						__( 'The honest answer is that it depends on the ground, but you should not have to book three appointments to find the rough shape of the number. Area, finish and access give you a range.', 'pumpmedya-sites' )
					),
					pumppress_sites_trowel_p( pumppress_sites_text( __( 'The range covers site set-up, muck away, materials, labour and VAT. It does not cover retaining walls over 900mm, garden buildings or lighting, which we price separately once we have seen the levels.', 'pumpmedya-sites' ) ), array( 'color' => 'subtle', 'fs' => '15px' ) ),
				)
			),
			pumppress_sites_trowel_estimator(),
			'48%',
			'center'
		),
		'paper',
		false,
		'',
		false
	),

	// How a build runs.
	pumppress_sites_trowel_moss(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'How a build runs', 'pumpmedya-sites' ), 'sand' ),
				pumppress_sites_heading( __( 'Four stages, in writing, from the first visit.', 'pumpmedya-sites' ) ),
				pumppress_sites_trowel_steps_list(),
			)
		)
	),

	// Recent gardens.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Recent gardens', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'Plot size, finish and how long it took.', 'pumpmedya-sites' ) ),
				pumppress_sites_trowel_project_cards( 3 ),
				pumppress_sites_buttons( array( pumppress_sites_trowel_button( __( 'See all our gardens', 'pumpmedya-sites' ), pumppress_sites_trowel_url( 'gardens' ), 'line' ) ), '50' ),
			)
		)
	),

	// Reviews.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'What people say', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( '4.9 out of 5, 168 reviews.', 'pumpmedya-sites' ) ),
				pumppress_sites_trowel_reviews(),
			)
		),
		'paper'
	),

	pumppress_sites_trowel_band(
		__( 'Book a visit while the diary is still open.', 'pumpmedya-sites' ),
		__( 'We are quoting builds for the next season and taking maintenance rounds in Guildford and Surrey.', 'pumpmedya-sites' ),
		__( 'Arrange a garden visit', 'pumpmedya-sites' ),
		pumppress_sites_trowel_url( 'contact' )
	),
);

return pumppress_sites_join( $pumppress_sites_trowel_blocks );
