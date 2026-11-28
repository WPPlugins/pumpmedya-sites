<?php
/**
 * Title: Foreman services
 * Description: Services page of a building firm: one row per trade with a photo, typical starting price and timescale, then a call band.
 * Categories: pumpmedya-sites
 * Keywords: builder, services, prices, kitchens, bathrooms
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_foreman_blocks = array(
	pumppress_sites_foreman_page_header(
		__( 'Services', 'pumpmedya-sites' ),
		__( 'From a leaking tap to a new floor on the house.', 'pumpmedya-sites' ),
		__( 'Typical starting prices below. Every job gets a fixed written quote after a visit; the price you sign is the price you pay unless you change the job.', 'pumpmedya-sites' )
	),

	pumppress_sites_section( pumppress_sites_foreman_service_rows() ),

	pumppress_sites_foreman_band( __( 'Not sure which one you need?', 'pumpmedya-sites' ) ),
);

return pumppress_sites_join( $pumppress_sites_foreman_blocks );
