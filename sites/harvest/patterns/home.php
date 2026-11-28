<?php
/**
 * Title: Harvest home
 * Description: Front page of a farm shop and veg box delivery: hero with this week's box, in-season chart, how it works, farm shop hours, reviews, a picture row and an order band.
 * Categories: pumpmedya-sites
 * Keywords: farm shop, veg box, organic, delivery, cafe
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_harvest_proof = array();
foreach (
	array(
		array( '4.9', __( '612 reviews', 'pumpmedya-sites' ) ),
		array( '3', __( 'box sizes', 'pumpmedya-sites' ) ),
		array( __( 'Tue', 'pumpmedya-sites' ), __( 'delivery day', 'pumpmedya-sites' ) ),
	) as $pumppress_sites_harvest_fact
) {
	$pumppress_sites_harvest_proof[] = '<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","orientation":"vertical"}} -->' . "\n"
		. '<div class="wp-block-group">'
		. pumppress_sites_harvest_p( pumppress_sites_text( $pumppress_sites_harvest_fact[0] ), array( 'color' => 'sun', 'size' => 'large', 'display' => true, 'weight' => '600', 'lh' => '1.2' ) ) . "\n\n"
		. pumppress_sites_harvest_p( pumppress_sites_text( $pumppress_sites_harvest_fact[1] ), array( 'color' => 'on-green', 'px' => '14px', 'weight' => '700' ) )
		. "</div>\n<!-- /wp:group -->";
}

$pumppress_sites_harvest_hero_text = pumppress_sites_join(
	array(
		pumppress_sites_eyebrow( __( 'Organic, picked Monday, with you Tuesday', 'pumpmedya-sites' ), 'sun' ),
		"<!-- wp:heading {\"level\":1} -->\n<h1 class=\"wp-block-heading\">" . esc_html__( 'A box of what the field', 'pumpmedya-sites' ) . ' ' . pumppress_sites_harvest_mark( __( 'actually grew', 'pumpmedya-sites' ), 'sun' ) . ' ' . esc_html__( 'this week.', 'pumpmedya-sites' ) . "</h1>\n<!-- /wp:heading -->",
		pumppress_sites_lead( __( '140 acres above the Teign valley, Coombe Hollow Farm has grown organic veg since 1987. Weekly boxes to Exeter, Torbay and Plymouth, a farm shop with a proper cafe, and a rotation that has never seen a bag of synthetic anything.', 'pumpmedya-sites' ), 'on-green' ),
		'<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":"22px"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->' . "\n"
			. '<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--50)">' . implode( "\n\n", $pumppress_sites_harvest_proof ) . "</div>\n<!-- /wp:group -->",
		pumppress_sites_buttons( array( pumppress_sites_harvest_button( __( 'Do you deliver to me?', 'pumpmedya-sites' ), pumppress_sites_harvest_url( 'delivery-and-contact' ), 'light', true ) ), '50' ),
	)
);

$pumppress_sites_harvest_hours_text = pumppress_sites_join(
	array(
		pumppress_sites_intro(
			__( 'Farm shop and cafe', 'pumpmedya-sites' ),
			__( 'Come up the lane.', 'pumpmedya-sites' ),
			__( 'The shop sells what the boxes hold, plus Devon cheeses, dairy milk from next door, dry goods by the scoop and Saturday sourdough. The cafe cooks lunch from the same crates.', 'pumpmedya-sites' )
		),
		'<!-- wp:spacer {"height":"24px"} -->' . "\n" . '<div style="height:24px" aria-hidden="true" class="wp-block-spacer"></div>' . "\n<!-- /wp:spacer -->",
		pumppress_sites_harvest_hours_card(),
	)
);

$pumppress_sites_harvest_blocks = array(
	// Hero: green ground, text left, this week's box right.
	'<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"green","textColor":"white","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull has-white-color has-green-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">'
		. pumppress_sites_columns( $pumppress_sites_harvest_hero_text, pumppress_sites_harvest_box_panel(), '55%', 'center' )
		. "</div>\n<!-- /wp:group -->",

	// What is in season.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro(
					__( 'What is in season', 'pumpmedya-sites' ),
					__( 'The box follows the field, not a catalogue.', 'pumpmedya-sites' ),
					__( 'September is the fat month: beans and sweetcorn on their way out, squash and apples coming in. The outlined column is now.', 'pumpmedya-sites' )
				),
				'<!-- wp:spacer {"height":"28px"} -->' . "\n" . '<div style="height:28px" aria-hidden="true" class="wp-block-spacer"></div>' . "\n<!-- /wp:spacer -->",
				pumppress_sites_harvest_season_strip(),
			)
		)
	),

	// How it works.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'How it works', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'Three steps, no small print.', 'pumpmedya-sites' ) ),
				pumppress_sites_harvest_steps(),
				pumppress_sites_buttons( array( pumppress_sites_harvest_button( __( 'Choose a box', 'pumpmedya-sites' ), pumppress_sites_harvest_url( 'boxes-and-shop' ), 'beet', true ) ), '50' ),
			)
		),
		'surface'
	),

	// Farm shop and cafe.
	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_harvest_image( 'farm-shop-barn.svg', __( 'The farm shop barn on a Saturday morning', 'pumpmedya-sites' ), '4/3', '22px 22px 22px 6px' ),
			$pumppress_sites_harvest_hours_text,
			'50%',
			'center'
		),
		'',
		false,
		'',
		false
	),

	// Reviews.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Box customers', 'pumpmedya-sites' ) ),
				'<!-- wp:heading -->' . "\n" . '<h2 class="wp-block-heading">' . esc_html__( 'What people say', 'pumpmedya-sites' ) . ' ' . pumppress_sites_harvest_mark( __( 'on a Tuesday.', 'pumpmedya-sites' ), 'accent' ) . "</h2>\n<!-- /wp:heading -->",
				pumppress_sites_harvest_reviews(),
			)
		),
		'surface'
	),

	// A year on the farm.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_harvest_gallery_cards( array( 2, 3, 4 ), 3, '' ),
				pumppress_sites_buttons( array( pumppress_sites_harvest_button( __( 'A year on the farm', 'pumpmedya-sites' ), pumppress_sites_harvest_url( 'gallery' ), 'line' ) ), '50' ),
			)
		)
	),

	pumppress_sites_harvest_band( __( 'Order by Sunday midnight.', 'pumpmedya-sites' ), __( 'This week\'s box is packed Monday and on the van Tuesday.', 'pumpmedya-sites' ), __( 'Get a box', 'pumpmedya-sites' ), 'boxes-and-shop' ),
);

return pumppress_sites_join( $pumppress_sites_harvest_blocks );
