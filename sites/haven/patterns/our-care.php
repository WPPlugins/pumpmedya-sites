<?php
/**
 * Title: Haven our care
 * Description: Care and fees page of a care home: fees by kind of care, each kind in detail, what the weekly fee includes, four ways to pay for care and common questions.
 * Categories: pumpmedya-sites
 * Keywords: care home, fees, funding, residential care, FAQ
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_haven_blocks = array(
	pumppress_sites_haven_page_header(
		__( 'Our care and fees', 'pumpmedya-sites' ),
		__( 'What we provide, and what it costs.', 'pumpmedya-sites' ),
		__( 'Weekly fees are published below and confirmed in writing after a free assessment. We review them once a year in April and give twenty eight days notice of any change. Nothing is added later.', 'pumpmedya-sites' )
	),

	// Fees at a glance.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_haven_eyebrow( __( 'Fees at a glance', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'Pick the kind of care.', 'pumpmedya-sites' ) ),
				pumppress_sites_haven_fees(),
			)
		)
	),

	// Each kind of care.
	pumppress_sites_section( pumppress_sites_haven_care_rows(), '', true ),

	// Included and extras.
	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_haven_included(),
			pumppress_sites_haven_image( 'garden.svg', __( 'Residents and staff in the walled garden', 'pumpmedya-sites' ), '4/3', '220px 16px 16px 16px' ),
			'50%'
		),
		'surface'
	),

	// Paying for care, on navy.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_haven_eyebrow( __( 'Paying for care', 'pumpmedya-sites' ), 'accent' ),
				pumppress_sites_haven_h( pumppress_sites_text( __( 'Four routes, explained without the jargon.', 'pumpmedya-sites' ) ), 2, array( 'color' => 'base' ) ),
				pumppress_sites_lead( __( 'Most families arrive knowing none of this, and there is no reason they should. We will sit down and work through which one applies to you, at no cost and with no obligation.', 'pumpmedya-sites' ), 'on-navy' ),
				pumppress_sites_haven_funding(),
			)
		),
		'navy'
	),

	// Questions families ask.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_haven_eyebrow( __( 'Questions families ask', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'The ones that come up on every first visit.', 'pumpmedya-sites' ) ),
				pumppress_sites_haven_faqs(),
			)
		)
	),

	pumppress_sites_haven_band(
		__( 'Not sure which kind of care is right?', 'pumpmedya-sites' ),
		__( 'The assessment is free and it is genuinely an assessment, not a sales visit.', 'pumpmedya-sites' ),
		array(
			pumppress_sites_haven_button( __( 'Ask for an assessment', 'pumpmedya-sites' ), pumppress_sites_haven_url( 'contact' ), 'navy', true ),
			pumppress_sites_haven_button( pumppress_sites_haven_phone(), pumppress_sites_haven_phone_href(), 'line', true ),
		)
	),
);

return pumppress_sites_join( $pumppress_sites_haven_blocks );
