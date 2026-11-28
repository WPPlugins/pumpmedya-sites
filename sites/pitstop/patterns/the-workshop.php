<?php
/**
 * Title: Fenwick Autos the workshop
 * Description: Gallery page of an MOT centre and garage: nine jobs off the ramp with their prices, the MOT lane with its viewing window and a booking band.
 * Categories: pumpmedya-sites
 * Keywords: garage, gallery, workshop, jobs, mot lane
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_pitstop_blocks = array(
	pumppress_sites_pitstop_page_header(
		__( 'The workshop', 'pumpmedya-sites' ),
		__( 'Nine jobs off the ramp this month.', 'pumpmedya-sites' ),
		__( 'Every one photographed, every price the price the customer paid. Advisory items are photographed too, so you can decide what waits until next year.', 'pumpmedya-sites' )
	),

	pumppress_sites_section( pumppress_sites_pitstop_job_cards( 9 ) ),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_join(
				array(
					pumppress_sites_intro(
						__( 'The MOT lane', 'pumpmedya-sites' ),
						__( 'Watch your own test through the window.', 'pumpmedya-sites' ),
						__( 'The testing bay sits next to the waiting room behind a full-height window. Most drivers stay for the forty-five minutes with a coffee, which is also the fastest way to hear what the tester found and why.', 'pumpmedya-sites' )
					),
					pumppress_sites_pitstop_stats(
						array(
							array( '45', __( 'minutes for a Class 4 test', 'pumpmedya-sites' ) ),
							array( '10', __( 'working days of free retest', 'pumpmedya-sites' ) ),
							array( '2', __( 'courtesy cars on the fleet', 'pumpmedya-sites' ) ),
						)
					),
				)
			),
			pumppress_sites_pitstop_image( 'mot-bay.svg', __( 'A car up on the ramp in the MOT bay', 'pumpmedya-sites' ), '4/3', '4px' ),
			'50%',
			'center'
		),
		'surface',
		false,
		'',
		false
	),

	pumppress_sites_pitstop_band(
		__( 'Yours next.', 'pumpmedya-sites' ),
		__( 'Slots most days, Saturday mornings included.', 'pumpmedya-sites' ),
		/* translators: %s: business name. */
		sprintf( __( 'Book with %s', 'pumpmedya-sites' ), __( 'Fenwick Autos', 'pumpmedya-sites' ) ),
		pumppress_sites_pitstop_url( 'contact' )
	),
);

return pumppress_sites_join( $pumppress_sites_pitstop_blocks );
