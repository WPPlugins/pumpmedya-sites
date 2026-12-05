<?php
/**
 * Title: GreenLight home
 * Description: Front page of a driving school: hero with a booking card, pass-rate counters, how it works, lessons, block booking, intensive course dates, instructors, reviews and a booking band.
 * Categories: pumpmedya-sites
 * Keywords: driving school, driving lessons, instructor, learner, booking
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_wheels_hero_text = pumppress_sites_join(
	array(
		pumppress_sites_wheels_eyebrow( __( 'Nottingham and Nottinghamshire · since 2009', 'pumpmedya-sites' ) ),
		"<!-- wp:heading {\"level\":1} -->\n<h1 class=\"wp-block-heading\">" . esc_html__( 'Pass first time, in a car you feel', 'pumpmedya-sites' ) . ' <mark style="background-color:transparent" class="has-inline-color has-contrast-color">' . esc_html__( 'calm', 'pumpmedya-sites' ) . '</mark> ' . esc_html__( 'in.', 'pumpmedya-sites' ) . "</h1>\n<!-- /wp:heading -->",
		pumppress_sites_lead( __( 'Manual and automatic lessons from £38 an hour, with the same instructor every week and a written plan from lesson one. 78% of our learners passed first time last year.', 'pumpmedya-sites' ) ),
		pumppress_sites_wheels_ticks(
			array(
				__( 'The same instructor every lesson, not whoever is free', 'pumpmedya-sites' ),
				__( 'Door to door pick-up anywhere in the NG postcodes', 'pumpmedya-sites' ),
				__( 'A written plan after lesson one, so you know what is left', 'pumpmedya-sites' ),
			)
		),
		pumppress_sites_buttons(
			array(
				pumppress_sites_wheels_button( __( 'See lesson prices', 'pumpmedya-sites' ), pumppress_sites_wheels_url( 'lessons' ), 'teal', true ),
				pumppress_sites_wheels_button( pumppress_sites_wheels_call_label(), pumppress_sites_wheels_phone_href(), 'line', true ),
			)
		),
		pumppress_sites_wheels_chips(
			array(
				__( '4.9 out of 5, 386 Google reviews', 'pumpmedya-sites' ),
				__( 'Manual and automatic', 'pumpmedya-sites' ),
				__( 'Evenings and Saturdays', 'pumpmedya-sites' ),
			),
			'base',
			'muted',
			'24px'
		),
	)
);

$pumppress_sites_wheels_blocks = array(
	// Hero: copy left, booking card right.
	'<!-- wp:group {"className":"wheels-hero","align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group wheels-hero alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">'
		. pumppress_sites_columns( $pumppress_sites_wheels_hero_text, pumppress_sites_wheels_book_card(), '62%', 'center' )
		. "</div>\n<!-- /wp:group -->",

	pumppress_sites_wheels_counters(),

	// How it works.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_wheels_intro(
					__( 'How it works', 'pumpmedya-sites' ),
					__( 'Four steps, and you know where you are at every one.', 'pumpmedya-sites' ),
					__( 'Learners give up when nobody tells them how far along they are. Our instructors record every lesson against the DVSA syllabus, so the answer is always in front of you.', 'pumpmedya-sites' )
				),
				pumppress_sites_wheels_steps(),
			)
		)
	),

	// Lessons.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_wheels_intro(
					__( 'Lessons', 'pumpmedya-sites' ),
					__( 'Whatever stage you are at.', 'pumpmedya-sites' ),
					__( 'One price list for everybody, published here. No booking fee, no charge for pick-up, no surprise on the invoice.', 'pumpmedya-sites' )
				),
				'<!-- wp:group {"style":{"spacing":{"margin":{"top":"36px"}}},"layout":{"type":"default"}} -->' . "\n" . '<div class="wp-block-group" style="margin-top:36px">' . pumppress_sites_wheels_lesson_cards() . "</div>\n<!-- /wp:group -->",
			)
		),
		'',
		true
	),

	// Block booking.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_wheels_intro(
					__( 'Block booking', 'pumpmedya-sites' ),
					__( 'Buy hours in a block, pay less per hour.', 'pumpmedya-sites' ),
					__( 'Blocks never expire, and if you pass with hours left we refund them at the block rate.', 'pumpmedya-sites' )
				),
				pumppress_sites_wheels_block_card(),
			)
		),
		'surface'
	),

	// Intensive courses.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_wheels_intro(
					__( 'Intensive courses', 'pumpmedya-sites' ),
					__( 'Next course dates, with the test slot held.', 'pumpmedya-sites' ),
					__( 'We hold test slots at Colwick and Watnall for course learners, so your date is confirmed before your first drive. Course prices include the DVSA test fee and the use of our car.', 'pumpmedya-sites' )
				),
				'<!-- wp:group {"style":{"spacing":{"margin":{"top":"36px"}}},"layout":{"type":"default"}} -->' . "\n" . '<div class="wp-block-group" style="margin-top:36px">' . pumppress_sites_wheels_dates() . "</div>\n<!-- /wp:group -->",
				pumppress_sites_buttons( array( pumppress_sites_wheels_button( __( 'Ask about a course place', 'pumpmedya-sites' ), pumppress_sites_wheels_url( 'contact' ) ) ), '50' ),
			)
		)
	),

	// Your instructor.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_wheels_intro(
					__( 'Your instructor', 'pumpmedya-sites' ),
					__( 'Employed, named, and yours for the whole course.', 'pumpmedya-sites' ),
					__( 'Nobody here is a franchisee chasing their own diary. Our instructors are on the payroll, which is why you keep the same one from lesson one to test day.', 'pumpmedya-sites' )
				),
				'<!-- wp:group {"style":{"spacing":{"margin":{"top":"40px"}}},"layout":{"type":"default"}} -->' . "\n" . '<div class="wp-block-group" style="margin-top:40px">' . pumppress_sites_wheels_people( 3, false ) . "</div>\n<!-- /wp:group -->",
				/* translators: %s: number of instructors. */
				pumppress_sites_buttons( array( pumppress_sites_wheels_button( sprintf( __( 'Meet all %s instructors', 'pumpmedya-sites' ), '14' ), pumppress_sites_wheels_url( 'instructors' ), 'line' ) ), '50' ),
			)
		),
		'',
		true
	),

	// Reviews.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_wheels_eyebrow( __( 'Reviews', 'pumpmedya-sites' ) ),
				/* translators: 1: rating, 2: number of reviews. */
				pumppress_sites_heading( sprintf( __( '%1$s out of 5 from %2$s reviews.', 'pumpmedya-sites' ), '4.9', '386' ) ),
				'<!-- wp:group {"style":{"spacing":{"margin":{"top":"36px"}}},"layout":{"type":"default"}} -->' . "\n" . '<div class="wp-block-group" style="margin-top:36px">' . pumppress_sites_wheels_reviews() . "</div>\n<!-- /wp:group -->",
				pumppress_sites_wheels_badges(),
			)
		),
		'surface'
	),

	pumppress_sites_wheels_cta(
		__( 'Your first lesson could be this week.', 'pumpmedya-sites' ),
		__( 'Tell us your postcode and whether you want manual or automatic. We will ring back within two hours.', 'pumpmedya-sites' ),
		__( 'Book a lesson', 'pumpmedya-sites' )
	),
);

echo pumppress_sites_join( $pumppress_sites_wheels_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts in includes/sections.php.
