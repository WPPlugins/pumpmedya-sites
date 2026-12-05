<?php
/**
 * Title: GreenLight lessons
 * Description: Lessons and prices page of a driving school: every lesson type with its price, block booking, intensive course dates, extras and questions.
 * Categories: pumpmedya-sites
 * Keywords: driving lessons, prices, intensive course, block booking, questions
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_wheels_extras = array(
	array( esc_html__( 'Use of our car for the test', 'pumpmedya-sites' ), __( '£62', 'pumpmedya-sites' ), __( 'Covers the DVSA fee plus the hour either side of the test', 'pumpmedya-sites' ) ),
	array( esc_html__( 'Mock test on your test route', 'pumpmedya-sites' ), __( '£76', 'pumpmedya-sites' ), __( 'Two hours, marked on a real DVSA sheet', 'pumpmedya-sites' ) ),
	array( esc_html__( 'Theory test tuition', 'pumpmedya-sites' ), __( '£30 per hour', 'pumpmedya-sites' ), __( 'Hazard perception on a laptop at the office, one to one', 'pumpmedya-sites' ) ),
	array( esc_html__( 'Pass Plus, six modules', 'pumpmedya-sites' ), __( '£185', 'pumpmedya-sites' ), __( 'Certificate issued by us and sent to the DVSA', 'pumpmedya-sites' ) ),
	array( esc_html__( 'Late cancellation, inside 48 hours', 'pumpmedya-sites' ), __( 'Half the lesson', 'pumpmedya-sites' ), __( 'Waived if you are unwell or the test moves', 'pumpmedya-sites' ) ),
);

$pumppress_sites_wheels_blocks = array(
	pumppress_sites_wheels_page_header(
		__( 'Lessons and prices', 'pumpmedya-sites' ),
		__( 'Every price we charge, on one page.', 'pumpmedya-sites' ),
		__( 'Manual £38 an hour, automatic £40. No booking fee, no fuel surcharge, no charge for picking you up anywhere in the NG postcodes. Blocks bring the hourly rate down to £33.', 'pumpmedya-sites' )
	),

	// Every lesson.
	pumppress_sites_section( pumppress_sites_wheels_lesson_rows() ),

	// Block booking.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_wheels_intro(
					__( 'Block booking', 'pumpmedya-sites' ),
					__( 'The more hours you buy, the less each one costs.', 'pumpmedya-sites' ),
					__( 'Blocks never expire and they are transferable to a family member. If you pass with hours left over we refund them at the block rate, not the hourly one.', 'pumpmedya-sites' )
				),
				pumppress_sites_wheels_block_card(),
			)
		),
		'',
		true
	),

	// Intensive courses.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_wheels_intro(
					__( 'Intensive courses', 'pumpmedya-sites' ),
					__( 'Course dates for the next two months.', 'pumpmedya-sites' ),
					__( 'Course prices include the DVSA practical test fee, the use of our car on the day and one theory test attempt. You need your theory pass before the course starts.', 'pumpmedya-sites' )
				),
				'<!-- wp:group {"style":{"spacing":{"margin":{"top":"36px"}}},"layout":{"type":"default"}} -->' . "\n" . '<div class="wp-block-group" style="margin-top:36px">' . pumppress_sites_wheels_dates() . "</div>\n<!-- /wp:group -->",
			)
		),
		'surface'
	),

	// Extras.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_wheels_eyebrow( __( 'What else costs money', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'The extras, so nothing lands on you late.', 'pumpmedya-sites' ) ),
				pumppress_sites_wheels_table_panel(
					'wheels-extras',
					array( __( 'Item', 'pumpmedya-sites' ), __( 'Price', 'pumpmedya-sites' ), __( 'Notes', 'pumpmedya-sites' ) ),
					$pumppress_sites_wheels_extras,
					__( 'Prices held until 31 March 2027. Anything not listed here, we do not charge for.', 'pumpmedya-sites' )
				),
			)
		)
	),

	// Questions.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_wheels_eyebrow( __( 'Questions', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'The ones we get asked every week.', 'pumpmedya-sites' ) ),
				pumppress_sites_wheels_faqs(),
			)
		),
		'',
		true
	),

	pumppress_sites_wheels_cta(
		__( 'Not sure which one you need?', 'pumpmedya-sites' ),
		__( 'Book two hours as an assessment drive. Your instructor will tell you what the rest looks like.', 'pumpmedya-sites' ),
		__( 'Book an assessment drive', 'pumpmedya-sites' )
	),
);

echo pumppress_sites_join( $pumppress_sites_wheels_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts in includes/sections.php.
