<?php
/**
 * Title: Northline services
 * Description: Services page of a removals and courier firm: six service rows with starting prices and booking times, then coverage and mileage.
 * Categories: pumpmedya-sites
 * Keywords: removals, courier, services, prices, coverage
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_atlas_blocks = array(
	pumppress_sites_atlas_page_header(
		__( 'Services', 'pumpmedya-sites' ),
		__( 'Six services, one booking desk.', 'pumpmedya-sites' ),
		__( 'Starting prices below; every removal gets a fixed quote after a video survey, every courier job is priced before the van leaves.', 'pumpmedya-sites' )
	),

	pumppress_sites_section( pumppress_sites_atlas_service_rows() ),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_atlas_eyebrow( __( 'Coverage and mileage', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'Where we go, and what changes.', 'pumpmedya-sites' ) ),
				pumppress_sites_atlas_zones(),
			)
		),
		'',
		true
	),
);

echo pumppress_sites_join( $pumppress_sites_atlas_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts in includes/sections.php.
