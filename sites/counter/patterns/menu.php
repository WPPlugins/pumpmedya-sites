<?php
/**
 * Title: Marmara Bakery menu
 * Description: Menu page of a bakery and kitchen: every group with a picture, price and description, then a pre-order band.
 * Categories: pumpmedya-sites
 * Keywords: bakery, menu, prices, pre-order
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_counter_blocks = array(
	pumppress_sites_counter_page_header(
		__( 'Menu', 'pumpmedya-sites' ),
		__( 'Everything on the counter.', 'pumpmedya-sites' ),
		__( 'Prices include VAT. Allergens listed on the board in the shop; ask us about anything. Big orders by WhatsApp a day ahead.', 'pumpmedya-sites' )
	),

	pumppress_sites_section( pumppress_sites_counter_menu_groups( 3 ) ),

	pumppress_sites_counter_band(
		__( 'Order a tray for tomorrow.', 'pumpmedya-sites' ),
		__( 'Baklava, börek, breakfast boards. Message us today, collect tomorrow.', 'pumpmedya-sites' ),
		pumppress_sites_counter_button( __( 'Pre-order on WhatsApp', 'pumpmedya-sites' ), pumppress_sites_counter_whatsapp(), 'butter' )
	),
);

return pumppress_sites_join( $pumppress_sites_counter_blocks );
