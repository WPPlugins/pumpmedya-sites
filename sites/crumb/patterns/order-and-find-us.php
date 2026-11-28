<?php
/**
 * Title: Little Oven Bakery order and find us
 * Description: Order page of a cake maker: how to order, shop details, a map placeholder, delivery fees and what happens next.
 * Categories: pumpmedya-sites
 * Keywords: bakery, order, contact, delivery, opening hours
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_crumb_blocks = array(
	pumppress_sites_crumb_page_header(
		__( 'Order and find us', 'pumpmedya-sites' ),
		__( 'Tell us the date and we will do the rest.', 'pumpmedya-sites' ),
		__( 'Ring the shop, send an email or send a photo on WhatsApp. We answer the same working day, and nothing is charged until you have seen the design and the price.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_crumb_order_card(),
			pumppress_sites_join(
				array(
					pumppress_sites_heading( __( 'Or come and knock on the door.', 'pumpmedya-sites' ) ),
					pumppress_sites_crumb_facts(),
					pumppress_sites_crumb_map(),
				)
			),
			'52%'
		),
		'',
		false,
		'',
		false
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Delivery', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'Fees by area, added when we confirm.', 'pumpmedya-sites' ) ),
				'<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->' . "\n"
					. '<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--50)">' . pumppress_sites_crumb_delivery_table() . "</div>\n<!-- /wp:group -->",
				pumppress_sites_paragraph( pumppress_sites_text( __( 'Outside these postcodes? Ask anyway. We go further for wedding cakes and for orders over £150.', 'pumpmedya-sites' ) ), 'subtle', 'small' ),
			)
		),
		'',
		true
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'What happens next', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'From your message to the box in your hands.', 'pumpmedya-sites' ) ),
				pumppress_sites_crumb_steps(),
			)
		),
		'surface'
	),
);

return pumppress_sites_join( $pumppress_sites_crumb_blocks );
