<?php
/**
 * Title: Bramble Dental treatments
 * Description: Treatments page of a dental practice: every treatment as a row with its starting price and how long it takes.
 * Categories: pumpmedya-sites
 * Keywords: dentist, treatments, prices, invisalign, implants
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_practice_blocks = array(
	pumppress_sites_practice_page_header(
		__( 'Treatments and prices', 'pumpmedya-sites' ),
		/* translators: %s: the emphasised words of the heading. */
		pumppress_sites_practice_title( __( 'Every price, %s', 'pumpmedya-sites' ), __( 'in writing.', 'pumpmedya-sites' ) ),
		__( 'Starting prices below; your written plan will show the exact figure before you decide. 0% finance over 12 months on treatment above £500.', 'pumpmedya-sites' )
	),

	pumppress_sites_section( pumppress_sites_practice_treatment_rows() ),

	pumppress_sites_practice_band( __( 'Not sure what you need?', 'pumpmedya-sites' ), __( 'Book an examination; we will tell you honestly, with prices.', 'pumpmedya-sites' ) ),
);

return pumppress_sites_join( $pumppress_sites_practice_blocks );
