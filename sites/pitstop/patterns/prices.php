<?php
/**
 * Title: Fenwick Autos prices
 * Description: Prices page of an MOT centre and garage: the full price board, what each job covers, Class 7 testing for vans and a call band.
 * Categories: pumpmedya-sites
 * Keywords: garage, prices, mot, servicing, class 7
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

/* translators: %s: phone number. */
$pumppress_sites_pitstop_call = sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_pitstop_phone() );

$pumppress_sites_pitstop_blocks = array(
	pumppress_sites_pitstop_page_header(
		__( 'Prices', 'pumpmedya-sites' ),
		__( 'The board, in full.', 'pumpmedya-sites' ),
		__( 'Parts and labour together, VAT included, no booking fee and no charge for the courtesy car. Anything not listed gets a written quote after we have looked at the car.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_pitstop_board( '' ),
				pumppress_sites_pitstop_chips(),
			)
		)
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Job by job', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'What each one covers.', 'pumpmedya-sites' ) ),
				pumppress_sites_pitstop_service_rows(),
			)
		),
		'',
		true
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro(
					__( 'Class 7', 'pumpmedya-sites' ),
					__( 'Vans and small campers, up to 3,500kg.', 'pumpmedya-sites' ),
					__( 'Class 7 test £58.60, van servicing from £139. Ring with the plated weight if you are not sure which class your vehicle needs and we will check it for you.', 'pumpmedya-sites' )
				),
				pumppress_sites_buttons( array( pumppress_sites_pitstop_button( $pumppress_sites_pitstop_call, pumppress_sites_pitstop_phone_href() ) ), '40' ),
			)
		),
		'surface'
	),

	pumppress_sites_pitstop_band( __( 'Not sure what it needs?', 'pumpmedya-sites' ), __( 'Describe the noise. We have heard it before.', 'pumpmedya-sites' ), __( 'Ask the desk', 'pumpmedya-sites' ), pumppress_sites_pitstop_url( 'contact' ) ),
);

return pumppress_sites_join( $pumppress_sites_pitstop_blocks );
