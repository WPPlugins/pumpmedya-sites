<?php
/**
 * Title: Riverside Physio home
 * Description: Front page of a physiotherapy clinic: hero with a booking card, condition finder, recovery stages, prices, the team, reviews and a closing call to book.
 * Categories: pumpmedya-sites
 * Keywords: physiotherapy, clinic, health, booking, prices
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

/* translators: %s: phone number. */
$pumppress_sites_bloom_call = sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_bloom_phone() );

$pumppress_sites_bloom_hero_text = pumppress_sites_join(
	array(
		pumppress_sites_eyebrow( __( 'Bath · since 2012', 'pumpmedya-sites' ) ),
		"<!-- wp:heading {\"level\":1} -->\n<h1 class=\"wp-block-heading\">" . esc_html__( 'Pain has a plan.', 'pumpmedya-sites' ) . ' <mark style="background-color:transparent" class="has-inline-color has-accent-color">' . esc_html__( 'You should have one too.', 'pumpmedya-sites' ) . "</mark></h1>\n<!-- /wp:heading -->",
		pumppress_sites_lead( __( 'Riverside Physio assesses you properly, tells you how long it will take, and loads you back to the thing you stopped doing. Assessments most weeks within three days, prices on the page, no GP referral needed.', 'pumpmedya-sites' ) ),
		pumppress_sites_buttons(
			array(
				pumppress_sites_bloom_button( __( 'Book an assessment', 'pumpmedya-sites' ), pumppress_sites_bloom_url( 'contact' ), 'coral' ),
				pumppress_sites_bloom_button( $pumppress_sites_bloom_call, pumppress_sites_bloom_phone_href(), 'line' ),
			),
			'30'
		),
		'<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":"10px"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->' . "\n"
			. '<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--50)">'
			. pumppress_sites_join(
				array(
					pumppress_sites_bloom_proof_pill( '<strong>' . pumppress_sites_text( __( '4.9', 'pumpmedya-sites' ) ) . '</strong> ' . pumppress_sites_text( __( 'from 271 Google reviews', 'pumpmedya-sites' ) ) ),
					pumppress_sites_bloom_proof_pill( '<strong>' . pumppress_sites_text( __( 'HCPC', 'pumpmedya-sites' ) ) . '</strong> ' . pumppress_sites_text( __( 'registered physiotherapists', 'pumpmedya-sites' ) ) ),
					pumppress_sites_bloom_proof_pill( pumppress_sites_text( __( 'Bupa, AXA and Aviva recognised', 'pumpmedya-sites' ) ) ),
				)
			)
			. "</div>\n<!-- /wp:group -->",
	)
);

$pumppress_sites_bloom_hero_photo = '<!-- wp:group {"className":"bloom-hero-photo","layout":{"type":"default"}} -->' . "\n"
	. '<div class="wp-block-group bloom-hero-photo">'
	. pumppress_sites_bloom_image( 'hero.svg', __( 'A physiotherapist assessing a patient at Riverside Physio', 'pumpmedya-sites' ), '1', '260px 260px 20px 20px' ) . "\n\n"
	. pumppress_sites_bloom_book_card()
	. "</div>\n<!-- /wp:group -->";

$pumppress_sites_bloom_blocks = array(
	// Hero: text left, arched photograph with the booking card right.
	'<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--70)">'
		. pumppress_sites_columns( $pumppress_sites_bloom_hero_text, $pumppress_sites_bloom_hero_photo, '54%', 'center' )
		. "</div>\n<!-- /wp:group -->",

	// Condition finder.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro(
					__( 'Where does it hurt?', 'pumpmedya-sites' ),
					__( 'Pick the part that is stopping you.', 'pumpmedya-sites' ),
					__( 'Four areas cover most of what walks through the door. Each one tells you what your first visit involves and roughly how many sessions it takes, before you book anything.', 'pumpmedya-sites' )
				),
				pumppress_sites_bloom_finder(),
			)
		),
		'paper'
	),

	// How recovery runs.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro(
					__( 'How recovery runs', 'pumpmedya-sites' ),
					__( 'Four stages, and we tell you which one you are in.', 'pumpmedya-sites' ),
					__( 'Hands-on treatment settles pain. Loading keeps it away. Plenty of courses stop after the first part, which is why the problem comes back in the spring.', 'pumpmedya-sites' )
				),
				pumppress_sites_bloom_timeline(),
			)
		)
	),

	// Prices.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro(
					__( 'Prices', 'pumpmedya-sites' ),
					__( 'Everything we charge, on one page.', 'pumpmedya-sites' ),
					__( 'No consultation fee on top, no assessment you have to pay for twice. Blocks are cheaper if you already know you need a few sessions.', 'pumpmedya-sites' )
				),
				pumppress_sites_bloom_plans(),
				pumppress_sites_buttons( array( pumppress_sites_bloom_button( __( 'See every treatment and price', 'pumpmedya-sites' ), pumppress_sites_bloom_url( 'treatments' ), 'line' ) ), '50' ),
			)
		),
		'paper'
	),

	// Who you will see.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro(
					__( 'Who you will see', 'pumpmedya-sites' ),
					__( 'Four physiotherapists, each with a specialism.', 'pumpmedya-sites' ),
					__( 'You are booked with the person who treats your problem most often, and you stay with them through the course.', 'pumpmedya-sites' )
				),
				pumppress_sites_bloom_team_cards( false ),
			)
		)
	),

	// Patients.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Patients', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( '4.9 out of 5 across 271 Google reviews.', 'pumpmedya-sites' ) ),
				pumppress_sites_bloom_review_cards(),
				pumppress_sites_bloom_stats(),
			)
		),
		'paper'
	),

	// Also in the diary.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Also in the diary', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'Beyond the treatment couch.', 'pumpmedya-sites' ) ),
				pumppress_sites_bloom_price_rows( 4 ),
			)
		)
	),

	pumppress_sites_bloom_band_book( __( 'Get assessed this week.', 'pumpmedya-sites' ), __( 'Tell us what hurts and when you are free. We call back within one working day with a slot and a name.', 'pumpmedya-sites' ) ),
);

return pumppress_sites_join( $pumppress_sites_bloom_blocks );
