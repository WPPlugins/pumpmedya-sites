<?php
/**
 * Title: Tyne Fabrications projects
 * Description: Projects page of a structural steel fabricator: project cards with sector, tonnage and programme, then client reviews.
 * Categories: pumpmedya-sites
 * Keywords: steel fabrication, projects, portfolio, case studies
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_weld_blocks = array(
	pumppress_sites_weld_page_header(
		__( 'Projects', 'pumpmedya-sites' ),
		__( 'Frames we have stood up.', 'pumpmedya-sites' ),
		__( 'A sample from the last two years across Newcastle and the North East, 630 tonnes in total. Tonnage and programme are on every card because that is what gets asked on the first phone call.', 'pumpmedya-sites' )
	),

	pumppress_sites_section( pumppress_sites_weld_project_cards() ),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_weld_intro( __( 'Working with us', 'pumpmedya-sites' ), __( 'Site teams tell it straight.', 'pumpmedya-sites' ) ),
				pumppress_sites_weld_reviews(),
			)
		),
		'surface'
	),

	pumppress_sites_weld_band(
		__( 'Want your frame in here next?', 'pumpmedya-sites' ),
		__( 'Send the GA drawings and a section schedule. You will have a rate per tonne in three working days.', 'pumpmedya-sites' ),
		__( 'Send drawings', 'pumpmedya-sites' ),
		pumppress_sites_weld_url( 'contact' )
	),
);

echo pumppress_sites_join( $pumppress_sites_weld_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts in includes/sections.php.
