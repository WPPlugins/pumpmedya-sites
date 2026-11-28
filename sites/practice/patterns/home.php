<?php
/**
 * Title: Bramble Dental home
 * Description: Front page of a dental practice: hero with a booking card, reassurance strip, treatments, the team, reviews, membership plans and a booking band.
 * Categories: pumpmedya-sites
 * Keywords: dentist, dental, clinic, treatments, booking
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_practice_proof = array();
foreach (
	array(
		array( '4.9', __( '386 Google reviews', 'pumpmedya-sites' ) ),
		array( __( 'Same day', 'pumpmedya-sites' ), __( 'emergency slots', 'pumpmedya-sites' ) ),
		array( '0%', __( 'finance available', 'pumpmedya-sites' ) ),
	) as $pumppress_sites_practice_fact
) {
	$pumppress_sites_practice_proof[] = '<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->' . "\n"
		. '<div class="wp-block-group">'
		. pumppress_sites_practice_p( pumppress_sites_text( $pumppress_sites_practice_fact[0] ), array( 'color' => 'teal', 'family' => 'display', 'fs' => '18px', 'weight' => '600' ) ) . "\n\n"
		. pumppress_sites_practice_p( pumppress_sites_text( $pumppress_sites_practice_fact[1] ), array( 'color' => 'muted', 'fs' => '14px' ) )
		. "</div>\n<!-- /wp:group -->";
}

/* translators: %s: phone number. */
$pumppress_sites_practice_call = sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_practice_phone() );

$pumppress_sites_practice_hero_text = '<!-- wp:group {"style":{"spacing":{"padding":{"bottom":"var:preset|spacing|70"}}},"layout":{"type":"default"}} -->' . "\n"
	. '<div class="wp-block-group" style="padding-bottom:var(--wp--preset--spacing--70)">'
	. pumppress_sites_join(
		array(
			pumppress_sites_eyebrow( __( 'Family and cosmetic dentistry · Guildford', 'pumpmedya-sites' ), 'teal' ),
			pumppress_sites_practice_heading(
				/* translators: %s: the emphasised words of the heading. */
				pumppress_sites_practice_title( __( 'Dentistry that is %s and never rushed.', 'pumpmedya-sites' ), __( 'calm, honest', 'pumpmedya-sites' ) ),
				1
			),
			pumppress_sites_lead( __( 'A small practice on Quarry Street where you see the same dentist every time, understand every price before you agree to it, and nobody sells you anything you do not need.', 'pumpmedya-sites' ) ),
			pumppress_sites_buttons(
				array(
					pumppress_sites_practice_button( __( 'Book an appointment', 'pumpmedya-sites' ), pumppress_sites_practice_url( 'contact' ) ),
					pumppress_sites_practice_button( $pumppress_sites_practice_call, pumppress_sites_practice_phone_href(), 'line' ),
				)
			),
			'<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":"20px"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->' . "\n"
				. '<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--50)">' . implode( "\n\n", $pumppress_sites_practice_proof ) . "</div>\n<!-- /wp:group -->",
		)
	)
	. "</div>\n<!-- /wp:group -->";

$pumppress_sites_practice_hero_photo = '<!-- wp:group {"className":"bramble-hero-photo","layout":{"type":"default"}} -->' . "\n"
	. '<div class="wp-block-group bramble-hero-photo">'
	. pumppress_sites_practice_image( 'hero.svg', __( 'Treatment room at the practice', 'pumpmedya-sites' ), '4/4.6', '18px 18px 0 0' ) . "\n\n"
	. pumppress_sites_practice_book_card()
	. "</div>\n<!-- /wp:group -->";

$pumppress_sites_practice_blocks = array(
	// Hero: sage ground, copy left, the room right with the booking card on the seam.
	'<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"0"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull has-surface-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:0">'
		. pumppress_sites_columns( $pumppress_sites_practice_hero_text, $pumppress_sites_practice_hero_photo, '52%' )
		. "</div>\n<!-- /wp:group -->",

	pumppress_sites_practice_calm(),

	// Treatments.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_practice_intro(
					__( 'Treatments', 'pumpmedya-sites' ),
					__( 'Find what you need.', 'pumpmedya-sites' ),
					__( 'Everyday care, cosmetic work and restorative dentistry, all under one roof. Starting prices shown; you get a written plan before anything begins.', 'pumpmedya-sites' )
				),
				pumppress_sites_practice_treatment_cards(),
			)
		)
	),

	// The team.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'The team', 'pumpmedya-sites' ), 'teal' ),
				/* translators: %s: highlighted end of the heading. */
				pumppress_sites_practice_heading( pumppress_sites_practice_title( __( 'People you will see %s', 'pumpmedya-sites' ), __( 'every visit.', 'pumpmedya-sites' ) ) ),
				pumppress_sites_practice_team_grid(),
			)
		),
		'',
		true
	),

	// Reviews.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Reviews', 'pumpmedya-sites' ), 'teal' ),
				/* translators: 1: rating, 2: number of patients. */
				pumppress_sites_heading( sprintf( __( '%1$s out of 5 from %2$s patients.', 'pumpmedya-sites' ), '4.9', '386' ) ),
				pumppress_sites_practice_reviews(),
			)
		),
		'surface'
	),

	// Membership plans.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_practice_intro(
					__( 'Membership plans', 'pumpmedya-sites' ),
					__( 'Spread the cost, skip the surprises.', 'pumpmedya-sites' ),
					__( 'Routine care for a monthly amount, with a discount on everything else. Cancel with one month\'s notice.', 'pumpmedya-sites' )
				),
				pumppress_sites_practice_plans(),
			)
		)
	),

	pumppress_sites_practice_band( __( 'New patients welcome.', 'pumpmedya-sites' ), __( 'First examination £85, or free for under-5s with a parent.', 'pumpmedya-sites' ) ),
);

return pumppress_sites_join( $pumppress_sites_practice_blocks );
