<?php
/**
 * Title: Harvest boxes and shop
 * Description: Services page of a farm shop: veg box sizes with contents and prices, subscription options, the shop, the cafe and wholesale for kitchens.
 * Categories: pumpmedya-sites
 * Keywords: veg box, shop, cafe, wholesale, subscription
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_harvest_blocks = array(
	pumppress_sites_harvest_page_header(
		__( 'Boxes and shop', 'pumpmedya-sites' ),
		__( 'Veg boxes, the shop, the cafe, and the kitchens we supply.', 'pumpmedya-sites' ),
		__( 'Everything starts with what is ready in the field on Monday morning. The box gets first pick, the shop and cafe get the rest, and restaurant orders go out on the same vans.', 'pumpmedya-sites' )
	),

	// This week's boxes and the subscription options.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro(
					__( 'Week of 1 September', 'pumpmedya-sites' ),
					__( 'Three sizes. Here is what is in them.', 'pumpmedya-sites' ),
					__( 'Contents change every week and are published here on Sunday morning. Swap up to two items when you order. Prices include delivery.', 'pumpmedya-sites' )
				),
				pumppress_sites_harvest_box_cards(),
				'<!-- wp:spacer {"height":"44px"} -->' . "\n" . '<div style="height:44px" aria-hidden="true" class="wp-block-spacer"></div>' . "\n<!-- /wp:spacer -->",
				pumppress_sites_heading( __( 'Weekly, fortnightly or one-off', 'pumpmedya-sites' ), 3 ),
				pumppress_sites_harvest_subs(),
				'<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"20px"}}},"textColor":"muted"} -->' . "\n" . '<p class="has-muted-color has-text-color" style="margin-top:20px">' . esc_html__( 'Extras on any box: half a dozen eggs £2.40, a fruit bag £5, Ide bakery sourdough £4.20. Pause, skip or cancel before Sunday midnight, no questions.', 'pumpmedya-sites' ) . "</p>\n<!-- /wp:paragraph -->",
			)
		)
	),

	// Everything we do.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Everything we do', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'Four ways to eat from the farm.', 'pumpmedya-sites' ) ),
				pumppress_sites_harvest_services(),
			)
		),
		'surface'
	),

	pumppress_sites_harvest_band( __( 'Run a kitchen?', 'pumpmedya-sites' ), __( 'Send us your weekly list and we will price it against what is in the field.', 'pumpmedya-sites' ), __( 'Ask about wholesale', 'pumpmedya-sites' ), 'delivery-and-contact' ),
);

return pumppress_sites_join( $pumppress_sites_harvest_blocks );
