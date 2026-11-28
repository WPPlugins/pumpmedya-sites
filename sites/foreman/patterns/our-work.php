<?php
/**
 * Title: Foreman our work
 * Description: Gallery page of a building firm: project photo cards with duration, a before and after pair and a call band.
 * Categories: pumpmedya-sites
 * Keywords: builder, gallery, projects, before and after
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_foreman_blocks = array(
	pumppress_sites_foreman_page_header(
		__( 'Our work', 'pumpmedya-sites' ),
		__( 'Photos, not promises.', 'pumpmedya-sites' ),
		__( 'Every job is photographed before, during and after. Here are some from the last year across Enfield and North London.', 'pumpmedya-sites' )
	),

	pumppress_sites_section( pumppress_sites_foreman_project_cards() ),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_foreman_eyebrow( __( 'Before and after', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'Same kitchen, one week apart.', 'pumpmedya-sites' ) ),
				pumppress_sites_foreman_before_after(),
			)
		),
		'',
		true
	),

	pumppress_sites_foreman_band( __( 'Want yours in here next?', 'pumpmedya-sites' ) ),
);

return pumppress_sites_join( $pumppress_sites_foreman_blocks );
