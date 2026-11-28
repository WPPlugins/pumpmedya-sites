<?php
/**
 * Title: Hartley & Bell services
 * Description: Services page of an estate agent: selling, letting and management cards, the published fee schedule and the mortgage referral.
 * Categories: pumpmedya-sites
 * Keywords: estate agent, services, fees, lettings, management
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_keyring_blocks = array(
	pumppress_sites_keyring_page_header(
		__( 'Services and fees', 'pumpmedya-sites' ),
		__( 'Three services. One fee schedule. Nothing hidden.', 'pumpmedya-sites' ),
		__( 'Whether you are selling a Chorlton terrace or letting a portfolio in Sale, the fee you see here is the fee you pay.', 'pumpmedya-sites' )
	),

	pumppress_sites_section( pumppress_sites_keyring_services() ),

	// Fee schedule.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_keyring_sechd( __( 'Fee schedule', 'pumpmedya-sites' ), __( 'Published fees, in pounds and percentages.', 'pumpmedya-sites' ) ),
				pumppress_sites_keyring_fees(),
			)
		),
		'surface'
	),

	// Mortgage referral.
	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_join(
				array(
					pumppress_sites_keyring_intro(
						__( 'Mortgage referral', 'pumpmedya-sites' ),
						__( 'An independent adviser, one door down.', 'pumpmedya-sites' ),
						__( 'We refer buyers and landlords to Sam Whitworth, an independent whole-of-market adviser. The first appointment is free. We receive a referral fee of £150 on completed cases, which we disclose here and at the point of referral.', 'pumpmedya-sites' )
					),
					pumppress_sites_buttons( array( pumppress_sites_keyring_button( __( 'Request an introduction', 'pumpmedya-sites' ), pumppress_sites_keyring_url( 'contact' ), 'plum' ) ), '40' ),
				)
			),
			pumppress_sites_keyring_tiles(
				array(
					array( '£', __( 'Valuations', 'pumpmedya-sites' ), __( 'Free market appraisal for sale or let. Formal written valuations for probate or matrimonial purposes from £240 + VAT.', 'pumpmedya-sites' ) ),
					array( 'EPC', __( 'Energy certificates', 'pumpmedya-sites' ), __( 'Arranged within 48 hours through an accredited assessor, £85 including VAT.', 'pumpmedya-sites' ) ),
				),
				1,
				'14rem'
			),
			'50%',
			'center'
		),
		'',
		false,
		'',
		false
	),

	pumppress_sites_keyring_band( __( 'Want a figure for your home?', 'pumpmedya-sites' ), __( 'Free valuation visit, usually within two working days.', 'pumpmedya-sites' ) ),
);

return pumppress_sites_join( $pumppress_sites_keyring_blocks );
