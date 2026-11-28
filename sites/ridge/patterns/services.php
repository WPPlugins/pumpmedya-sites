<?php
/**
 * Title: Ashworth Roofing services
 * Description: Services page of a roofing contractor: six services with starting prices, the covering picker and the questions asked every week.
 * Categories: pumpmedya-sites
 * Keywords: roofing, services, prices, flat roofs, guttering
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_ridge_blocks = array(
	pumppress_sites_ridge_page_header(
		__( 'Services', 'pumpmedya-sites' ),
		__( 'From one slipped slate to the whole roof.', 'pumpmedya-sites' ),
		__( 'Starting prices are below and they include the scaffold, the skip and the VAT. Send a photo and we will tell you which of these you actually need, even when the answer is a repair rather than a re-roof.', 'pumpmedya-sites' )
	),

	// Six services.
	pumppress_sites_section( pumppress_sites_ridge_service_rows() ),

	// Coverings.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro(
					__( 'Coverings', 'pumpmedya-sites' ),
					__( 'What goes on top, and what it costs.', 'pumpmedya-sites' ),
					__( 'Prices per square metre, fitted, including strip-out and disposal of the old covering.', 'pumpmedya-sites' )
				),
				pumppress_sites_ridge_roof_picker(),
			)
		),
		'surface'
	),

	// Questions.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Questions', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'The six we get asked every week.', 'pumpmedya-sites' ) ),
				pumppress_sites_ridge_faqs(),
			)
		)
	),

	pumppress_sites_ridge_band( __( 'Not sure which one your roof needs?', 'pumpmedya-sites' ), __( 'Send a photo and we will tell you straight, including when the answer is leave it another winter.', 'pumpmedya-sites' ), true ),
);

return pumppress_sites_join( $pumppress_sites_ridge_blocks );
