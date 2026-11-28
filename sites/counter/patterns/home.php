<?php
/**
 * Title: Marmara Bakery home
 * Description: Front page of a bakery and kitchen: hero with the arch photo, today's board, pre-order, menu groups, the story, reviews, a gallery strip and an opening band.
 * Categories: pumpmedya-sites
 * Keywords: bakery, cafe, menu, pre-order, simit, baklava
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_counter_reviews = array(
	array( __( 'The simit is the reason I take the long way to work.', 'pumpmedya-sites' ), __( 'Hannah', 'pumpmedya-sites' ) ),
	array( __( 'Baklava like my mother\'s. I do not say that lightly.', 'pumpmedya-sites' ), __( 'Mehmet', 'pumpmedya-sites' ) ),
	array( __( 'Sunday breakfast with the kids, every week for two years.', 'pumpmedya-sites' ), __( 'Priya', 'pumpmedya-sites' ) ),
);

$pumppress_sites_counter_review_cards = array();
foreach ( $pumppress_sites_counter_reviews as $pumppress_sites_counter_review ) {
	/* translators: %s: reviewer first name. */
	$pumppress_sites_counter_by = sprintf( __( '%s, Google review', 'pumpmedya-sites' ), $pumppress_sites_counter_review[1] );

	$pumppress_sites_counter_review_cards[] = '<!-- wp:group {"style":{"border":{"radius":"16px"},"spacing":{"padding":{"top":"26px","bottom":"26px","left":"26px","right":"26px"},"blockGap":"14px"}},"backgroundColor":"butter","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group has-butter-background-color has-background" style="border-radius:16px;padding-top:26px;padding-right:26px;padding-bottom:26px;padding-left:26px">'
		. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"22px","lineHeight":"1.35"}},"fontFamily":"display"} -->' . "\n" . '<p class="has-display-font-family" style="font-size:22px;line-height:1.35">' . pumppress_sites_text( $pumppress_sites_counter_review[0] ) . "</p>\n<!-- /wp:paragraph -->\n\n"
		. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"13px","textTransform":"uppercase","letterSpacing":"0.1em","fontWeight":"800"}},"textColor":"muted"} -->' . "\n" . '<p class="has-muted-color has-text-color" style="font-size:13px;font-weight:800;letter-spacing:0.1em;text-transform:uppercase">' . pumppress_sites_text( $pumppress_sites_counter_by ) . "</p>\n<!-- /wp:paragraph -->"
		. "</div>\n<!-- /wp:group -->";
}

$pumppress_sites_counter_proof = array();
foreach (
	array(
		array( '4.8', __( '1240 reviews', 'pumpmedya-sites' ) ),
		array( '7', __( 'days a week', 'pumpmedya-sites' ) ),
		array( '5', __( 'food hygiene rating', 'pumpmedya-sites' ) ),
	) as $pumppress_sites_counter_fact
) {
	$pumppress_sites_counter_proof[] = '<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}},"textColor":"muted","fontSize":"small"} -->' . "\n"
		. '<p class="has-muted-color has-text-color has-small-font-size" style="font-weight:700"><strong>' . pumppress_sites_text( $pumppress_sites_counter_fact[0] ) . '</strong> ' . pumppress_sites_text( $pumppress_sites_counter_fact[1] ) . "</p>\n<!-- /wp:paragraph -->";
}

$pumppress_sites_counter_hero_text = pumppress_sites_join(
	array(
		pumppress_sites_eyebrow( __( 'Baked here, every morning', 'pumpmedya-sites' ) ),
		"<!-- wp:heading {\"level\":1} -->\n<h1 class=\"wp-block-heading\">" . esc_html__( 'Warm simit at eight.', 'pumpmedya-sites' ) . ' ' . pumppress_sites_counter_em( __( 'Baklava', 'pumpmedya-sites' ) ) . ' ' . esc_html__( 'by the kilo.', 'pumpmedya-sites' ) . "</h1>\n<!-- /wp:heading -->",
		pumppress_sites_lead( __( 'A Turkish bakery and kitchen on Hertford Road: bread from a 36-hour sourdough, pide to order, breakfast all day, and a counter of sweets that empties by the afternoon.', 'pumpmedya-sites' ) ),
		'<!-- wp:group {"className":"counter-proof","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":"20px"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->' . "\n"
			. '<div class="wp-block-group counter-proof" style="margin-top:var(--wp--preset--spacing--50)">' . implode( "\n\n", $pumppress_sites_counter_proof ) . "</div>\n<!-- /wp:group -->",
		pumppress_sites_buttons( array( pumppress_sites_counter_button( __( 'See the menu', 'pumpmedya-sites' ), pumppress_sites_counter_url( 'menu' ), 'olive' ) ), '40' ),
	)
);

$pumppress_sites_counter_hero_photo = "<!-- wp:image {\"aspectRatio\":\"4/4.4\",\"scale\":\"cover\",\"sizeSlug\":\"full\",\"linkDestination\":\"none\",\"className\":\"counter-hero-photo\",\"style\":{\"border\":{\"radius\":{\"topLeft\":\"200px\",\"topRight\":\"200px\",\"bottomLeft\":\"16px\",\"bottomRight\":\"16px\"}}}} -->\n"
	. '<figure class="wp-block-image size-full has-custom-border counter-hero-photo"><img src="' . esc_url( pumppress_sites_asset_url( 'counter', 'images/counter.svg' ) ) . '" alt="' . pumppress_sites_alt( __( 'Fresh bread on the counter', 'pumpmedya-sites' ) ) . '" style="border-top-left-radius:200px;border-top-right-radius:200px;border-bottom-left-radius:16px;border-bottom-right-radius:16px;aspect-ratio:4/4.4;object-fit:cover"/></figure>' . "\n<!-- /wp:image -->";

$pumppress_sites_counter_blocks = array(
	// Hero: text left, arch photo right.
	'<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">'
		. pumppress_sites_columns( $pumppress_sites_counter_hero_text, $pumppress_sites_counter_hero_photo, '53%', 'center' )
		. "</div>\n<!-- /wp:group -->",

	// Today's board and pre-order.
	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_counter_board(),
			pumppress_sites_join(
				array(
					pumppress_sites_intro(
						__( 'Pre-order', 'pumpmedya-sites' ),
						__( 'Trays, boards and big orders.', 'pumpmedya-sites' ),
						__( 'Baklava trays, breakfast boards and office platters: message us on WhatsApp the day before and it is boxed and waiting. Payment on collection.', 'pumpmedya-sites' )
					),
					pumppress_sites_buttons( array( pumppress_sites_counter_button( __( 'Message on WhatsApp', 'pumpmedya-sites' ), pumppress_sites_counter_whatsapp() ) ), '40' ),
				)
			),
			'50%',
			'center'
		),
		'',
		true,
		'',
		false
	),

	// The menu.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'The menu', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'What is on the counter.', 'pumpmedya-sites' ) ),
				pumppress_sites_counter_menu_groups( 2 ),
				pumppress_sites_buttons( array( pumppress_sites_counter_button( __( 'Full menu', 'pumpmedya-sites' ), pumppress_sites_counter_url( 'menu' ), 'line' ) ), '50' ),
			)
		)
	),

	// Our story.
	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_counter_image( 'bakers.svg', __( 'The bakers at work', 'pumpmedya-sites' ), '4/3', '16px' ),
			pumppress_sites_join(
				array(
					pumppress_sites_intro(
						__( 'Our story', 'pumpmedya-sites' ),
						__( 'Two ovens, one family, since 2015.', 'pumpmedya-sites' ),
						__( 'Ayşe and Kemal opened with a single deck oven and a simit recipe from Kemal\'s father in Bursa. Ten years on there are two ovens, six bakers, and a queue on Saturdays that we are quietly proud of.', 'pumpmedya-sites' )
					),
					pumppress_sites_buttons( array( pumppress_sites_counter_button( __( 'Read the story', 'pumpmedya-sites' ), pumppress_sites_counter_url( 'our-story' ), 'line' ) ), '40' ),
				)
			),
			'50%',
			'center'
		),
		'',
		true,
		'',
		false
	),

	// Reviews.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Regulars', 'pumpmedya-sites' ) ),
				"<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . esc_html__( 'What people say', 'pumpmedya-sites' ) . ' ' . pumppress_sites_counter_em( __( 'with their mouths full.', 'pumpmedya-sites' ) ) . "</h2>\n<!-- /wp:heading -->",
				pumppress_sites_grid( implode( "\n\n", $pumppress_sites_counter_review_cards ), 3, '16rem', '50', '18px' ),
			)
		)
	),

	// Gallery strip.
	pumppress_sites_section(
		pumppress_sites_counter_masonry( array_slice( pumppress_sites_counter_gallery(), 0, 3 ) ),
		'',
		true
	),

	pumppress_sites_counter_band(
		__( 'Hungry now?', 'pumpmedya-sites' ),
		pumppress_sites_counter_address() . '. ' . __( 'Open until 20:00 tonight.', 'pumpmedya-sites' ),
		pumppress_sites_counter_button( __( 'Find us', 'pumpmedya-sites' ), pumppress_sites_counter_url( 'find-us' ), 'butter' )
	),
);

return pumppress_sites_join( $pumppress_sites_counter_blocks );
