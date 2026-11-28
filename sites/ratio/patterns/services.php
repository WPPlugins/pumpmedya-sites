<?php
/**
 * Title: Northline Accounting services
 * Description: Services page of an online accountancy practice: eight services with the price next to each, the three plans, a comparison table and the questions founders ask.
 * Categories: pumpmedya-sites
 * Keywords: accountant, services, pricing, plans, faq
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_ratio_blocks = array(
	pumppress_sites_ratio_page_header(
		__( 'Services', 'pumpmedya-sites' ),
		__( 'Everything we do, with the price next to it.', 'pumpmedya-sites' ),
		__( 'Most of this sits inside a monthly plan. The few things that do not are quoted before any work starts, never after.', 'pumpmedya-sites' ),
		array(
			pumppress_sites_ratio_button( __( 'Start switching', 'pumpmedya-sites' ), pumppress_sites_ratio_url( 'contact' ) ),
			pumppress_sites_ratio_button( __( 'Jump to plans', 'pumpmedya-sites' ), '#plans', 'ghost' ),
		)
	),

	pumppress_sites_ratio_section( pumppress_sites_ratio_service_rows() ),

	pumppress_sites_ratio_section(
		pumppress_sites_join(
			array(
				pumppress_sites_ratio_intro( __( 'Plans', 'pumpmedya-sites' ), __( 'Three prices. Pick the one that fits.', 'pumpmedya-sites' ), __( 'Every plan includes your software licence, a named accountant and unlimited questions by email or a shared Slack channel.', 'pumpmedya-sites' ) ),
				pumppress_sites_ratio_plan_board(),
				pumppress_sites_ratio_compare_table(),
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
				pumppress_sites_ratio_eyebrow( __( 'Before you ask', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'The eight questions we answer every week.', 'pumpmedya-sites' ) ),
				pumppress_sites_ratio_faq_list(),
			)
		)
	),

	pumppress_sites_ratio_band(
		__( 'Not sure which plan you are?', 'pumpmedya-sites' ),
		__( 'Send your last set of accounts. We will tell you which plan fits and if a cheaper one would do.', 'pumpmedya-sites' ),
		array(
			pumppress_sites_ratio_button( __( 'Ask us', 'pumpmedya-sites' ), pumppress_sites_ratio_url( 'contact' ), 'char' ),
			pumppress_sites_ratio_button( pumppress_sites_ratio_email(), 'mailto:' . pumppress_sites_ratio_email(), 'ghost' ),
		)
	),
);

return pumppress_sites_join( $pumppress_sites_ratio_blocks );
