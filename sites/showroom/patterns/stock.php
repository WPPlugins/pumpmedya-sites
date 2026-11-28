<?php
/**
 * Title: Showroom stock
 * Description: Stock page of an independent used car dealer: every car with plate, price, mileage, fuel, gearbox and monthly cost.
 * Categories: pumpmedya-sites
 * Keywords: car dealer, used cars, stock, price, finance
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_showroom_blocks = array(
	pumppress_sites_showroom_page_header(
		__( 'Stock', 'pumpmedya-sites' ),
		__( 'Every car on the forecourt.', 'pumpmedya-sites' ),
		__( 'Updated daily. Every car has passed our 140-point inspection and an independent history check, and comes with a three-month warranty and a fresh MOT if there is less than six months on the old one. Prices include VAT; no admin fees.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_showroom_car_grid( false ),
				pumppress_sites_showroom_p( pumppress_sites_text( __( 'Monthly figures are illustrative: 10% deposit over 48 months at 9.9% APR representative. Subject to status. Kirkstall Motor Company is a credit broker, not a lender.', 'pumpmedya-sites' ) ), array( 'color' => 'subtle', 'size' => 'x-small', 'class' => 'showroom-note' ) ),
			)
		)
	),
);

return pumppress_sites_join( $pumppress_sites_showroom_blocks );
