<?php
/**
 * Title: Little Oven Bakery gallery
 * Description: Gallery page of a cake maker: finished cakes with their occasion, then reviews.
 * Categories: pumpmedya-sites
 * Keywords: bakery, gallery, cakes, reviews
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

/* translators: %s: Instagram handle. */
$pumppress_sites_crumb_note = sprintf( __( 'Seen something on Instagram instead? Send it to %s or WhatsApp it over and we will tell you honestly what we can match.', 'pumpmedya-sites' ), __( '@littleovenbristol', 'pumpmedya-sites' ) );

$pumppress_sites_crumb_blocks = array(
	pumppress_sites_crumb_page_header(
		__( 'Gallery', 'pumpmedya-sites' ),
		__( 'Cakes that left the shop, photographed before they did.', 'pumpmedya-sites' ),
		__( 'Every one of these was made to order in Bedminster. Send us the one you like and we will price it for your numbers.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_crumb_wall(),
				pumppress_sites_paragraph( pumppress_sites_text( $pumppress_sites_crumb_note ), 'subtle', 'small' ),
			)
		)
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'What people said after', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'The bit that matters is how it tasted.', 'pumpmedya-sites' ) ),
				pumppress_sites_crumb_reviews(),
			)
		),
		'surface'
	),

	pumppress_sites_crumb_band(
		__( 'Want yours in here next?', 'pumpmedya-sites' ),
		__( 'Three days is usually enough for a celebration cake. Weddings want 8 weeks and a tasting.', 'pumpmedya-sites' ),
		__( 'Start an order', 'pumpmedya-sites' ),
		pumppress_sites_crumb_url( 'order-and-find-us' )
	),
);

return pumppress_sites_join( $pumppress_sites_crumb_blocks );
