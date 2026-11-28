<?php
/**
 * Title: Little Oven Bakery home
 * Description: Front page of a cake maker: hero with the order by date card, bestsellers with sizes and prices, the cake builder guide, ordering steps, delivery fees, reviews and an order band.
 * Categories: pumpmedya-sites
 * Keywords: bakery, cakes, patisserie, wedding cake, cupcakes
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_crumb_hero_text = pumppress_sites_join(
	array(
		pumppress_sites_eyebrow( __( 'Bristol · North Street, BS3', 'pumpmedya-sites' ) ),
		"<!-- wp:heading {\"level\":1} -->\n<h1 class=\"wp-block-heading\">" . esc_html__( 'Pick the day. We will have the', 'pumpmedya-sites' ) . ' <mark style="background-color:transparent" class="has-inline-color has-accent-color">' . esc_html__( 'cake ready', 'pumpmedya-sites' ) . "</mark>.</h1>\n<!-- /wp:heading -->",
		pumppress_sites_lead( __( 'Celebration cakes, wedding tiers and patisserie baked to order in a small kitchen in Bedminster. Three days notice is usually all we need, and you see the design before you pay for it.', 'pumpmedya-sites' ) ),
		pumppress_sites_crumb_picker(),
		pumppress_sites_crumb_chips(
			array(
				/* translators: %s: value shown in bold. */
				array( __( '%s from 486 Google reviews', 'pumpmedya-sites' ), '4.9' ),
				/* translators: %s: value shown in bold. */
				array( __( 'Food hygiene rating %s', 'pumpmedya-sites' ), '5' ),
				/* translators: %s: value shown in bold. */
				array( __( 'Delivery within %s', 'pumpmedya-sites' ), __( '12 miles', 'pumpmedya-sites' ) ),
			),
			'30'
		),
	)
);

$pumppress_sites_crumb_blocks = array(
	// Hero: copy and the order card on the left, the picture stack on the right.
	'<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|60"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull has-surface-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60)">'
		. pumppress_sites_columns( $pumppress_sites_crumb_hero_text, pumppress_sites_crumb_hero_stack(), '52%' )
		. "</div>\n<!-- /wp:group -->",

	pumppress_sites_crumb_strip(),

	// The counter.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro(
					__( 'The counter', 'pumpmedya-sites' ),
					__( 'Six things people order most.', 'pumpmedya-sites' ),
					__( 'Every size has its own price and serving count. Every cake is made to order, so the flavours and colours are yours to choose.', 'pumpmedya-sites' )
				),
				pumppress_sites_crumb_product_grid( pumppress_sites_crumb_pick( array( 'signature-drip', 'chocolate-fudge', 'wedding-tiers', 'cupcake-box', 'brownie-slab', 'macaron-stack' ) ), 3 ),
				pumppress_sites_buttons( array( pumppress_sites_crumb_button( __( 'See the full list and prices', 'pumpmedya-sites' ), pumppress_sites_crumb_url( 'cakes-and-prices' ), 'line' ) ), '50' ),
			)
		)
	),

	pumppress_sites_crumb_scallop(),

	// Cake builder guide.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro(
					__( 'Build your cake', 'pumpmedya-sites' ),
					__( 'Try a shape and a flavour on for size.', 'pumpmedya-sites' ),
					__( 'Pick the tiers, the sponge, the finish and the message. Every choice has its price next to it, so you know roughly where you stand before you send anything over.', 'pumpmedya-sites' )
				),
				pumppress_sites_crumb_builder(),
			)
		),
		'surface'
	),

	pumppress_sites_crumb_scallop( true ),

	// Ordering steps.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Ordering', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'Four steps, no guesswork.', 'pumpmedya-sites' ) ),
				pumppress_sites_crumb_steps(),
			)
		)
	),

	// Collection and delivery.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro(
					__( 'Collection and delivery', 'pumpmedya-sites' ),
					__( 'Where we bring cake, and what it costs.', 'pumpmedya-sites' ),
					__( 'Collection from 42 North Street is always free. Everything else is a flat fee by area, added when we confirm the order.', 'pumpmedya-sites' )
				),
				'<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->' . "\n"
					. '<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--50)">' . pumppress_sites_crumb_delivery_table() . "</div>\n<!-- /wp:group -->",
				pumppress_sites_paragraph( pumppress_sites_text( __( 'Wedding cakes are delivered and set up by us on the day, anywhere within 25 miles of Bristol.', 'pumpmedya-sites' ) ), 'subtle', 'small' ),
			)
		),
		'',
		true
	),

	// Reviews.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Reviews', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( pumppress_sites_crumb_rating() ),
				pumppress_sites_crumb_reviews(),
			)
		),
		'surface'
	),

	pumppress_sites_crumb_band(
		__( 'Got a date in mind?', 'pumpmedya-sites' ),
		__( 'Tell us the day, the numbers and the colours. We will come back the same working day with a price and a sketch.', 'pumpmedya-sites' ),
		__( 'Order a cake', 'pumpmedya-sites' ),
		pumppress_sites_crumb_url( 'order-and-find-us' )
	),
);

return pumppress_sites_join( $pumppress_sites_crumb_blocks );
