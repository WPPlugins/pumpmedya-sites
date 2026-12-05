<?php
/**
 * Title: Belgrave Executive Cars fleet
 * Description: Fleet page of a chauffeur company: five classes of car with specifications and the full price list by class and airport.
 * Categories: pumpmedya-sites
 * Keywords: chauffeur, fleet, executive car, price list
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_chauffeur_rows = array();
foreach ( array_keys( pumppress_sites_chauffeur_fleet() ) as $pumppress_sites_chauffeur_class ) {
	$pumppress_sites_chauffeur_rows[] = pumppress_sites_chauffeur_fleet_row( $pumppress_sites_chauffeur_class, true );
}

$pumppress_sites_chauffeur_blocks = array(
	pumppress_sites_chauffeur_page_header(
		__( 'The fleet', 'pumpmedya-sites' ),
		__( 'Five classes, 26 drivers, nothing older than three years.', 'pumpmedya-sites' ),
		__( 'Every car is owned by us and valeted between journeys. Hourly rates are for a car and driver held for you, with a minimum of three hours inside the M25 and four outside it.', 'pumpmedya-sites' )
	),

	pumppress_sites_chauffeur_section( implode( "\n\n", $pumppress_sites_chauffeur_rows ) ),

	pumppress_sites_chauffeur_section(
		pumppress_sites_join(
			array(
				pumppress_sites_chauffeur_head(
					__( 'Every class, every airport', 'pumpmedya-sites' ),
					__( 'The whole price list.', 'pumpmedya-sites' ),
					pumppress_sites_chauffeur_head_lead( __( 'One way from the Mayfair, Belgravia and Knightsbridge zone. Prices exclude VAT.', 'pumpmedya-sites' ) )
				),
				pumppress_sites_chauffeur_price_table( true ),
				pumppress_sites_chauffeur_note( __( 'Child seats, meet and greet, waiting time and parking are included in every figure above.', 'pumpmedya-sites' ) ),
			)
		),
		true
	),

	pumppress_sites_chauffeur_band(
		__( 'Not sure which class you need?', 'pumpmedya-sites' ),
		array( __( 'Send us the details', 'pumpmedya-sites' ), pumppress_sites_chauffeur_url( 'contact' ) )
	),
);

echo pumppress_sites_join( $pumppress_sites_chauffeur_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts in includes/sections.php.
