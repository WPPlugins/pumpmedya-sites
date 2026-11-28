<?php
/**
 * Title: Little Oven Bakery cakes and prices
 * Description: Price list of a cake maker: every cake by group with sizes and prices, the cake builder guide, an allergen table and questions.
 * Categories: pumpmedya-sites
 * Keywords: bakery, cakes, prices, allergens, faq
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

/* translators: %s: phone number. */
$pumppress_sites_crumb_allergen_note = sprintf( __( 'Tell us about any allergy when you order and the printed sheet for your exact cake comes in the box. Ring %s if you would rather talk it through.', 'pumpmedya-sites' ), pumppress_sites_crumb_phone() );

// Page header with the three promises as labels.
$pumppress_sites_crumb_header = '<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"surface","textColor":"cocoa","layout":{"type":"constrained"}} -->' . "\n"
	. '<div class="wp-block-group alignfull has-cocoa-color has-surface-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">'
	. "<!-- wp:group {\"align\":\"wide\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group alignwide\">"
	. pumppress_sites_join(
		array(
			pumppress_sites_eyebrow( __( 'Cakes and prices', 'pumpmedya-sites' ) ),
			pumppress_sites_heading( __( 'Everything we bake, with the prices next to it.', 'pumpmedya-sites' ), 1 ),
			pumppress_sites_lead( __( 'Prices are for the cake as described. Colours, flavours and a message are included; hand piped fondant, fresh flowers and gold leaf are extras you can add in the builder below.', 'pumpmedya-sites' ), 'muted' ),
			pumppress_sites_crumb_chips(
				array(
					/* translators: %s: value shown in bold. */
					array( __( '%s notice on celebration cakes', 'pumpmedya-sites' ), __( '3 days', 'pumpmedya-sites' ) ),
					/* translators: %s: value shown in bold. */
					array( __( '%s on wedding cakes', 'pumpmedya-sites' ), __( '8 weeks', 'pumpmedya-sites' ) ),
					/* translators: %s: value shown in bold. */
					array( __( '%s deposit holds a date', 'pumpmedya-sites' ), __( '£20', 'pumpmedya-sites' ) ),
				),
				'30'
			),
		)
	)
	. "</div>\n<!-- /wp:group --></div>\n<!-- /wp:group -->";

$pumppress_sites_crumb_groups = array(
	array(
		'celebration',
		__( 'Celebration cakes', 'pumpmedya-sites' ),
		__( 'The ones with candles in them.', 'pumpmedya-sites' ),
	),
	array(
		'weddings',
		__( 'Weddings', 'pumpmedya-sites' ),
		__( 'Tiers, tastings and a set-up on the day.', 'pumpmedya-sites' ),
	),
	array(
		'boxes',
		__( 'Boxes and treats', 'pumpmedya-sites' ),
		__( 'For an office, a party bag or a Tuesday.', 'pumpmedya-sites' ),
	),
	array(
		'patisserie',
		__( 'Patisserie counter', 'pumpmedya-sites' ),
		__( 'What sits under the glass.', 'pumpmedya-sites' ),
	),
);

$pumppress_sites_crumb_group_sections = array();
foreach ( $pumppress_sites_crumb_groups as $pumppress_sites_crumb_index => $pumppress_sites_crumb_group ) {
	$pumppress_sites_crumb_products = pumppress_sites_crumb_pick( $pumppress_sites_crumb_group[0] );
	$pumppress_sites_crumb_cards    = 1 === count( $pumppress_sites_crumb_products )
		? pumppress_sites_crumb_product_wide( $pumppress_sites_crumb_products[0] )
		: pumppress_sites_crumb_product_grid( $pumppress_sites_crumb_products, 'boxes' === $pumppress_sites_crumb_group[0] || 'patisserie' === $pumppress_sites_crumb_group[0] ? 4 : 3 );

	$pumppress_sites_crumb_group_sections[] = pumppress_sites_crumb_section_for( $pumppress_sites_crumb_index, $pumppress_sites_crumb_group, $pumppress_sites_crumb_cards );
}

$pumppress_sites_crumb_blocks = array_merge(
	array( $pumppress_sites_crumb_header ),
	$pumppress_sites_crumb_group_sections,
	array(
		pumppress_sites_crumb_scallop(),

		pumppress_sites_section(
			pumppress_sites_join(
				array(
					pumppress_sites_intro(
						__( 'Cake builder', 'pumpmedya-sites' ),
						__( 'Put your cake together and see the price.', 'pumpmedya-sites' ),
						__( 'This is the same price list we use on the phone. Add up your choices and we will confirm the final price once we have seen your colours and your guest numbers.', 'pumpmedya-sites' )
					),
					pumppress_sites_crumb_builder(),
				)
			),
			'surface'
		),

		pumppress_sites_section(
			pumppress_sites_join(
				array(
					pumppress_sites_intro(
						__( 'Allergens', 'pumpmedya-sites' ),
						__( 'What is in the sponge.', 'pumpmedya-sites' ),
						__( 'Our kitchen handles wheat, dairy, egg, soya and nuts every day. Nut free orders are baked first thing on a cleaned down bench, but we cannot call anything nut free by law without that conversation first.', 'pumpmedya-sites' )
					),
					'<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->' . "\n"
						. '<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--50)">' . pumppress_sites_crumb_allergen_table() . "</div>\n<!-- /wp:group -->",
					pumppress_sites_paragraph( pumppress_sites_text( $pumppress_sites_crumb_allergen_note ), 'subtle', 'small' ),
				)
			),
			'',
			false,
			'allergens'
		),

		pumppress_sites_section(
			pumppress_sites_join(
				array(
					pumppress_sites_eyebrow( __( 'Questions', 'pumpmedya-sites' ) ),
					pumppress_sites_heading( __( 'The ones we are asked every week.', 'pumpmedya-sites' ) ),
					pumppress_sites_crumb_faqs(),
				)
			),
			'',
			true
		),

		pumppress_sites_crumb_band(
			__( 'Ready when you are.', 'pumpmedya-sites' ),
			__( 'Send the date, the numbers and anything you have seen and liked. We reply the same working day.', 'pumpmedya-sites' ),
			__( 'Order a cake', 'pumpmedya-sites' ),
			pumppress_sites_crumb_url( 'order-and-find-us' )
		),
	)
);

return pumppress_sites_join( $pumppress_sites_crumb_blocks );
