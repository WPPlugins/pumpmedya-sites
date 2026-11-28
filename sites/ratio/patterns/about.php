<?php
/**
 * Title: Northline Accounting about
 * Description: About page of an online accountancy practice: how the firm works, the four named accountants, the first fortnight, regulation and the deadline list.
 * Categories: pumpmedya-sites
 * Keywords: accountant, team, about, regulation
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_ratio_blocks = array(
	pumppress_sites_ratio_page_header(
		__( 'About', 'pumpmedya-sites' ),
		__( 'Built for people who did not want another hourly bill.', 'pumpmedya-sites' ),
		__( 'Priya Raval started Northline Accounting in 2016 after eight years in corporate tax, on the simple view that a founder should be able to ask a question without watching a clock start.', 'pumpmedya-sites' )
	),

	pumppress_sites_ratio_section(
		pumppress_sites_ratio_columns(
			array(
				pumppress_sites_image( 'ratio', 'office.svg', __( 'The Northline Accounting office in Manchester', 'pumpmedya-sites' ), '4/3', '14px' ),
				pumppress_sites_join(
					array(
						pumppress_sites_ratio_intro( __( 'How we work', 'pumpmedya-sites' ), __( 'One price, one named accountant, no clock.', 'pumpmedya-sites' ), __( 'We do not run timesheets. Your fee is agreed before we start and it does not move because you emailed twice in a week. That changes what people tell us, and finding out about a problem in March instead of the following January is worth more than any billable hour.', 'pumpmedya-sites' ) ),
						pumppress_sites_ratio_proof_grid( true ),
					)
				),
			),
			array( '50%', '50%' ),
			'clamp(28px, 5vw, 64px)',
			'center',
			false
		)
	),

	pumppress_sites_ratio_section(
		pumppress_sites_join(
			array(
				pumppress_sites_ratio_intro( __( 'The team', 'pumpmedya-sites' ), __( 'Four people. You will know which one is yours.', 'pumpmedya-sites' ), __( 'Your accountant is named on the engagement letter and answers your messages. Everything filed is reviewed by a second qualified pair of eyes before it goes.', 'pumpmedya-sites' ) ),
				pumppress_sites_ratio_people(),
			)
		),
		array(
			'background' => 'surface',
			'line_top'   => true,
			'line_end'   => true,
		)
	),

	pumppress_sites_ratio_section(
		pumppress_sites_join(
			array(
				pumppress_sites_ratio_eyebrow( __( 'Joining us', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'What the first fortnight looks like.', 'pumpmedya-sites' ) ),
				pumppress_sites_ratio_steps(),
			)
		)
	),

	pumppress_sites_ratio_section(
		pumppress_sites_join(
			array(
				pumppress_sites_ratio_intro( __( 'Regulation', 'pumpmedya-sites' ), __( 'Who we answer to.', 'pumpmedya-sites' ), __( 'ICAEW firm 0C412887. AML supervised by ICAEW. ICO ZA774120. Xero Platinum partner. Client money is not held. Professional indemnity cover of £2m sits behind every engagement, and the certificate is on the shared drive from day one.', 'pumpmedya-sites' ) ),
				pumppress_sites_ratio_deadline_list(),
			)
		),
		array(
			'background' => 'surface',
			'line_top'   => true,
			'line_end'   => true,
			'anchor'     => 'deadlines',
		)
	),

	pumppress_sites_ratio_band(
		__( 'Come and look at the numbers with us.', 'pumpmedya-sites' ),
		__( 'Twenty minutes, no slides, and an honest answer on whether we are the right size for you.', 'pumpmedya-sites' ),
		array(
			pumppress_sites_ratio_button( __( 'Book twenty minutes', 'pumpmedya-sites' ), pumppress_sites_ratio_url( 'contact' ), 'char' ),
			pumppress_sites_ratio_button( pumppress_sites_ratio_phone(), pumppress_sites_ratio_phone_href(), 'ghost' ),
		)
	),
);

return pumppress_sites_join( $pumppress_sites_ratio_blocks );
