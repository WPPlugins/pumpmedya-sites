<?php
/**
 * Title: Northline fleet and jobs
 * Description: Gallery page of a removals and courier firm: picture tiles of recent jobs with the service and the facts of each move.
 * Categories: pumpmedya-sites
 * Keywords: removals, courier, gallery, fleet, jobs
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_atlas_blocks = array(
	pumppress_sites_atlas_page_header(
		__( 'Fleet and jobs', 'pumpmedya-sites' ),
		__( '14 vans, and the jobs they did.', 'pumpmedya-sites' ),
		__( 'Lutons with tail lifts, long-wheelbase vans for couriers, a 7.5 tonne for the big ones. Photos from real jobs, names removed.', 'pumpmedya-sites' )
	),

	pumppress_sites_section( pumppress_sites_atlas_job_tiles( 6 ) ),
);

echo pumppress_sites_join( $pumppress_sites_atlas_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts in includes/sections.php.
