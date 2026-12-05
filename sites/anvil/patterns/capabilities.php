<?php
/**
 * Title: Kestrel Precision capabilities
 * Description: Capabilities page of a precision engineering subcontractor: a table of processes with envelope, tolerance and notes, then a card for each process.
 * Categories: pumpmedya-sites
 * Keywords: engineering, capabilities, CNC milling, turning, sheet metal
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_anvil_blocks = array(
	pumppress_sites_anvil_page_header(
		__( 'Capabilities', 'pumpmedya-sites' ),
		__( 'Envelope, tolerance, material.', 'pumpmedya-sites' ),
		__( 'The numbers a buyer needs before the phone call. If your part is outside these, tell us anyway; the partner network usually covers it under our PO.', 'pumpmedya-sites' )
	),

	pumppress_sites_section( pumppress_sites_anvil_capability_table() ),

	pumppress_sites_section( pumppress_sites_anvil_capability_cards( false ), '', true ),
);

echo pumppress_sites_join( $pumppress_sites_anvil_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts in includes/sections.php.
