<?php
/**
 * Title: Riverside Physio about
 * Description: About page of a physiotherapy clinic: the story, the team with registration numbers, how recovery runs and common questions.
 * Categories: pumpmedya-sites
 * Keywords: physiotherapy, about, team, faq
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_bloom_blocks = array(
	pumppress_sites_bloom_page_header(
		__( 'About us', 'pumpmedya-sites' ),
		__( 'A clinic built around the second half of recovery.', 'pumpmedya-sites' ),
		__( 'Ellie Marchant opened Riverside Physio in 2012 after seven years in an NHS orthopaedic team, where the pattern was always the same: people got their pain settled and then were sent home before anyone rebuilt the strength they had lost.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_bloom_image( 'clinic.svg', __( 'The rehabilitation gym at Riverside Physio', 'pumpmedya-sites' ), '3/4', '220px 220px 20px 20px' ),
			pumppress_sites_join(
				array(
					pumppress_sites_heading( __( 'Hands-on when it helps. Loading because it lasts.', 'pumpmedya-sites' ) ),
					pumppress_sites_lead( __( 'Every treatment room here opens onto a rehabilitation gym, because the exercise half of the job is not homework we hand you at the door. You do the first set with us, with weight, and we write down the number so the next session has something to beat.', 'pumpmedya-sites' ) ),
					pumppress_sites_lead( __( 'We are a small team on purpose. You see the same physiotherapist through your course, you get their direct email, and if we think physiotherapy is the wrong answer for your problem we say so and point you at the right one.', 'pumpmedya-sites' ) ),
					pumppress_sites_bloom_stats(),
				)
			),
			'42%',
			'center'
		),
		'',
		false,
		'',
		false
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro(
					__( 'The team', 'pumpmedya-sites' ),
					__( 'Four physiotherapists, all HCPC registered.', 'pumpmedya-sites' ),
					__( 'Registration numbers are printed here so you can check any of us on the HCPC register before you book.', 'pumpmedya-sites' )
				),
				pumppress_sites_bloom_team_cards( true ),
			)
		),
		'paper'
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'How we work', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'The same four stages for everyone.', 'pumpmedya-sites' ) ),
				pumppress_sites_bloom_timeline(),
			)
		)
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Questions', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'The things people ask before booking.', 'pumpmedya-sites' ) ),
				pumppress_sites_bloom_faqs(),
			)
		),
		'paper'
	),

	pumppress_sites_bloom_band_book( __( 'Come and be assessed properly.', 'pumpmedya-sites' ), __( 'Forty five minutes, 7 Kingsmead Square, and a plan you can read.', 'pumpmedya-sites' ) ),
);

return pumppress_sites_join( $pumppress_sites_bloom_blocks );
