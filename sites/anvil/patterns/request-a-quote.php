<?php
/**
 * Title: Kestrel Precision request a quote
 * Description: Quote request page of a precision engineering subcontractor: what to send with an RFQ, then contact details, hours, address and shipping.
 * Categories: pumpmedya-sites
 * Keywords: engineering, RFQ, quote, contact
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_anvil_contact = pumppress_sites_anvil_list(
	array(
		array( __( 'RFQ email', 'pumpmedya-sites' ), '<a href="' . esc_url( 'mailto:' . pumppress_sites_anvil_email() ) . '">' . pumppress_sites_text( pumppress_sites_anvil_email() ) . '</a>' ),
		array( __( 'Phone', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_anvil_phone_href() ) . '">' . pumppress_sites_text( pumppress_sites_anvil_phone() ) . '</a>' ),
		array( __( 'Hours', 'pumpmedya-sites' ), pumppress_sites_text( pumppress_sites_anvil_hours() ) ),
		array( __( 'Works', 'pumpmedya-sites' ), pumppress_sites_text( pumppress_sites_anvil_address() ) ),
		array( __( 'Shipping', 'pumpmedya-sites' ), pumppress_sites_text( __( 'UK next day; EU and USA weekly consolidated, DAP or EXW.', 'pumpmedya-sites' ) ) ),
	)
);

$pumppress_sites_anvil_blocks = array(
	pumppress_sites_anvil_page_header(
		__( 'Request a quote', 'pumpmedya-sites' ),
		__( 'Send the file, get the price.', 'pumpmedya-sites' ),
		__( 'STEP, IGES, DXF or a PDF drawing with quantity and material. Priced within 24 hours on working days. NDA on request.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_anvil_rfq_card(),
			pumppress_sites_join(
				array(
					pumppress_sites_heading( __( 'Or talk to an engineer.', 'pumpmedya-sites' ) ),
					$pumppress_sites_anvil_contact,
				)
			),
			'55%'
		),
		'',
		false,
		'',
		false
	),
);

echo pumppress_sites_join( $pumppress_sites_anvil_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts in includes/sections.php.
