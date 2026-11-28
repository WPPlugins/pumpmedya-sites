<?php
/**
 * Title: Beacon case files
 * Description: Case files page of a managed IT firm: six jobs with the numbers from the closing report, client quotes and accreditations.
 * Categories: pumpmedya-sites
 * Keywords: case studies, results, reviews, accreditations
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_beacon_blocks = array(
	pumppress_sites_beacon_page_header(
		__( 'Case files', 'pumpmedya-sites' ),
		pumppress_sites_text( __( 'Six jobs, and what changed afterwards.', 'pumpmedya-sites' ) ),
		__( 'Client names are withheld at their request, but the figures are the ones in the closing report. Each of these started with the same two day audit we run for anyone thinking about switching.', 'pumpmedya-sites' )
	),

	pumppress_sites_beacon_section( pumppress_sites_beacon_case_cards( 6 ) ),

	pumppress_sites_beacon_section(
		pumppress_sites_join(
			array(
				pumppress_sites_beacon_intro( __( 'In their words', 'pumpmedya-sites' ), __( 'Three of the people who signed those reports.', 'pumpmedya-sites' ) ),
				pumppress_sites_beacon_review_cards(),
				pumppress_sites_beacon_accreditation_row( true ),
			)
		),
		'night',
		'cool'
	),

	pumppress_sites_beacon_band( __( 'Your estate, audited in two days.', 'pumpmedya-sites' ), __( 'Findings and a per-user price, whether you sign or not.', 'pumpmedya-sites' ) ),
);

return pumppress_sites_join( $pumppress_sites_beacon_blocks );
