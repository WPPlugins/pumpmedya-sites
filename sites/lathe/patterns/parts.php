<?php
/**
 * Title: Calder Precision parts
 * Description: Parts page of a precision machining shop: nine part cards with sector, material, tolerance and batch, the shop floor and tolerance bands.
 * Categories: pumpmedya-sites
 * Keywords: machining, parts, gallery, portfolio, tolerance
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_lathe_blocks = array(
	pumppress_sites_lathe_page_header(
		__( 'Parts', 'pumpmedya-sites' ),
		__( 'Nine parts, nine different reasons they were hard.', 'pumpmedya-sites' ),
		__( 'Photographed as they left inspection. Customer names are withheld under our supply agreements, but the material, the tolerance and the batch size are as machined.', 'pumpmedya-sites' )
	),

	pumppress_sites_lathe_section( pumppress_sites_lathe_part_cards() ),

	pumppress_sites_lathe_section(
		pumppress_sites_lathe_split(
			pumppress_sites_lathe_image( 'milling.svg', __( 'The machine shop floor during the day shift', 'pumpmedya-sites' ) ),
			pumppress_sites_join(
				array(
					pumppress_sites_lathe_eyebrow( __( 'On the floor', 'pumpmedya-sites' ) ),
					pumppress_sites_lathe_heading( pumppress_sites_text( __( 'Two shifts, then the lights go off and the pallets keep going.', 'pumpmedya-sites' ) ) ),
					pumppress_sites_lathe_lead( __( 'The pallet pool runs unattended from 22:00, which is where the price on a repeat batch comes down. Setters load the next day\'s work before they leave, and the first-off is waiting on the inspection bench in the morning.', 'pumpmedya-sites' ) ),
					pumppress_sites_buttons( array( pumppress_sites_lathe_button( __( 'See the machine list', 'pumpmedya-sites' ), pumppress_sites_lathe_url( 'capabilities' ), 'line', 'md' ) ) ),
				)
			)
		),
		'surface'
	),

	pumppress_sites_lathe_section(
		pumppress_sites_join(
			array(
				pumppress_sites_lathe_head( __( 'Sec. 01 / Tolerance', 'pumpmedya-sites' ), __( 'Check your drawing against the shop.', 'pumpmedya-sites' ) ),
				pumppress_sites_lathe_group( pumppress_sites_lathe_tolerance_card(), array( 'class' => 'calder-narrow', 'mt' => '34px' ) ),
			)
		)
	),

	pumppress_sites_lathe_band( __( 'Send us the part that nobody else will quote.', 'pumpmedya-sites' ), __( 'Quotations in 24 hours · Standard lead time 10 working days', 'pumpmedya-sites' ), __( 'Send a drawing', 'pumpmedya-sites' ) ),
);

echo pumppress_sites_join( $pumppress_sites_lathe_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts in includes/sections.php.
