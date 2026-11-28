<?php
/**
 * Title: Northline Accounting client stories
 * Description: Client stories page of an online accountancy practice: six pieces of work with the number that changed, and the tools the firm works inside.
 * Categories: pumpmedya-sites
 * Keywords: accountant, case studies, client stories, results
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_ratio_blocks = array(
	pumppress_sites_ratio_page_header(
		__( 'Client stories', 'pumpmedya-sites' ),
		__( 'Six pieces of work, with the number that changed.', 'pumpmedya-sites' ),
		__( 'Every figure below was checked with the client before it went on the site. Names are left out unless someone asks to be named.', 'pumpmedya-sites' ),
		array(
			pumppress_sites_ratio_button( __( 'Start switching', 'pumpmedya-sites' ), pumppress_sites_ratio_url( 'contact' ) ),
			pumppress_sites_ratio_button( __( 'See the plans', 'pumpmedya-sites' ), pumppress_sites_ratio_url( 'services' ), 'ghost' ),
		)
	),

	pumppress_sites_ratio_section( pumppress_sites_ratio_story_cards( 6, true ) ),

	pumppress_sites_ratio_section(
		pumppress_sites_join(
			array(
				pumppress_sites_ratio_intro( __( 'Where the data comes from', 'pumpmedya-sites' ), __( 'We work inside the tools you already pay for.', 'pumpmedya-sites' ), __( 'No portal to learn and no monthly export to send us. We read what your systems already produce, and the licence sits inside your plan.', 'pumpmedya-sites' ) ),
				pumppress_sites_ratio_integration_chips(),
			)
		),
		array(
			'background' => 'surface',
			'line_top'   => true,
			'line_end'   => true,
		)
	),

	pumppress_sites_ratio_band(
		__( 'Your business, next on this page.', 'pumpmedya-sites' ),
		__( 'Tell us what is going wrong in the books. We will tell you what it takes to fix it and what it costs.', 'pumpmedya-sites' ),
		array(
			pumppress_sites_ratio_button( __( 'Talk to us', 'pumpmedya-sites' ), pumppress_sites_ratio_url( 'contact' ), 'char' ),
			pumppress_sites_ratio_button( pumppress_sites_ratio_email(), 'mailto:' . pumppress_sites_ratio_email(), 'ghost' ),
		)
	),
);

return pumppress_sites_join( $pumppress_sites_ratio_blocks );
