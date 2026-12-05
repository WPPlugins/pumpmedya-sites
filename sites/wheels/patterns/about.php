<?php
/**
 * Title: GreenLight about
 * Description: About page of a driving school: the story, why employed instructors matter, the promise and the learners it teaches most.
 * Categories: pumpmedya-sites
 * Keywords: driving school, about, instructors, promise
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_wheels_blocks = array(
	pumppress_sites_wheels_page_header(
		__( 'About us', 'pumpmedya-sites' ),
		__( 'A driving school that pays its instructors properly.', 'pumpmedya-sites' ),
		__( 'GreenLight started in 2009 with one car and one instructor working out of a flat in Sneinton. Fourteen instructors later, the thing that has not changed is that every one of them is employed here.', 'pumpmedya-sites' )
	),

	// Why that matters.
	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_wheels_image( 'office.svg', __( 'The GreenLight office and training room in Nottingham', 'pumpmedya-sites' ), '4/3', '18px' ),
			pumppress_sites_join(
				array(
					pumppress_sites_heading( __( 'Why that matters to you.', 'pumpmedya-sites' ) ),
					pumppress_sites_lead( __( 'Most schools are franchises. The instructor pays a weekly fee for the badge and the leads, so a cancelled lesson costs them money and a slow learner costs them more. That pressure ends up in the car with you.', 'pumpmedya-sites' ) ),
					pumppress_sites_paragraph( esc_html__( 'Our instructors are salaried, with a bonus tied to first-time passes rather than hours sold. Nobody here has a reason to stretch your course out, and nobody has a reason to put you in for a test before you are ready.', 'pumpmedya-sites' ), 'muted', '' ),
					pumppress_sites_wheels_stats(
						array(
							array( '14', __( 'employed instructors, all Grade A', 'pumpmedya-sites' ) ),
							array( '38', __( 'average hours to test, against a national 45', 'pumpmedya-sites' ) ),
							array( '78%', __( 'first-time pass rate last year', 'pumpmedya-sites' ) ),
						)
					),
				)
			),
			'50%',
			'center'
		),
		'',
		false,
		'',
		false
	),

	// Our promise.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_wheels_eyebrow( __( 'Our promise', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'What you can hold us to.', 'pumpmedya-sites' ) ),
				pumppress_sites_wheels_steps(),
				pumppress_sites_wheels_badges(
					array(
						__( '£5m public liability', 'pumpmedya-sites' ),
						__( 'Cars replaced every three years', 'pumpmedya-sites' ),
					)
				),
			)
		),
		'',
		true
	),

	// Learners we teach a lot of.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_wheels_eyebrow( __( 'Learners we teach a lot of', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'Nervous, returning, or short of time.', 'pumpmedya-sites' ) ),
				'<!-- wp:group {"style":{"spacing":{"margin":{"top":"32px"}}},"layout":{"type":"default"}} -->' . "\n" . '<div class="wp-block-group" style="margin-top:32px">'
					. pumppress_sites_wheels_text_cards(
						array(
							array( __( 'Anxious first-timers', 'pumpmedya-sites' ), __( 'We start on the quiet estates off Colwick Loop Road at 07:00 on a Sunday and stay there until the pedals stop being a puzzle. No motorway talk, no test talk, not until you raise it.', 'pumpmedya-sites' ) ),
							array( __( 'Drivers coming back to it', 'pumpmedya-sites' ), __( 'Licence in the drawer since 2004, or a licence from another country. Two-hour assessment drive first, then an honest number of hours rather than a package sold on the phone.', 'pumpmedya-sites' ) ),
							array( __( 'People with a deadline', 'pumpmedya-sites' ), __( 'A job starting, a move, a university term. Intensive courses run every fortnight with the test slot held, and we will tell you if two weeks is not realistic for you.', 'pumpmedya-sites' ) ),
						)
					)
					. "</div>\n<!-- /wp:group -->",
			)
		),
		'surface'
	),

	pumppress_sites_wheels_cta(
		__( 'Come and meet your instructor first.', 'pumpmedya-sites' ),
		__( 'No obligation. Ten minutes on the phone or a coffee at the office on Canal Street.', 'pumpmedya-sites' ),
		__( 'Get in touch', 'pumpmedya-sites' )
	),
);

echo pumppress_sites_join( $pumppress_sites_wheels_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts in includes/sections.php.
