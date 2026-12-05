<?php
/**
 * Title: Kestrel Precision machine park
 * Description: Machine park page of a precision engineering subcontractor: picture cards of the machines with quantities, then the same list as a table.
 * Categories: pumpmedya-sites
 * Keywords: engineering, machines, machine park, CNC
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_anvil_blocks = array(
	pumppress_sites_anvil_page_header(
		__( 'Machine park', 'pumpmedya-sites' ),
		__( 'Twelve cells, one floor.', 'pumpmedya-sites' ),
		__( 'Updated when a machine lands. Ask for the full list with control types and fixturing if you are planning a long run.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_anvil_machine_cards(),
				pumppress_sites_anvil_machine_table(),
			)
		)
	),
);

echo pumppress_sites_join( $pumppress_sites_anvil_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts in includes/sections.php.
