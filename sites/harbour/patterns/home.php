<?php
/**
 * Title: Harbour home
 * Description: Front page of a quayside seafood restaurant: hero with the catch board, picture strip, quay to plate steps, menu, takeaway, reviews, opening hours and the place.
 * Categories: pumpmedya-sites
 * Keywords: restaurant, seafood, fish and chips, menu, catch board
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_harbour_reviews = array(
	array( __( 'They tell you which boat your cod came off. The batter is thin and loud and the chips are proper. We booked the window table and watched the tide go out.', 'pumpmedya-sites' ), __( 'Helen R., York', 'pumpmedya-sites' ) ),
	array( __( 'Local prices for locals in the winter and no fuss about it. The crab is picked that morning and you can taste the difference.', 'pumpmedya-sites' ), __( 'Tom B., Whitby', 'pumpmedya-sites' ) ),
	array( __( 'Pre-ordered chips for six on the way over, walked straight to the hatch and they were bagged and waiting. Ate them on the pier.', 'pumpmedya-sites' ), __( 'Priya S., Leeds', 'pumpmedya-sites' ) ),
);

$pumppress_sites_harbour_review_cards = array();
foreach ( $pumppress_sites_harbour_reviews as $pumppress_sites_harbour_review ) {
	$pumppress_sites_harbour_review_cards[] = '<!-- wp:group {"style":{"border":{"color":"var:preset|color|line","width":"1px","style":"solid","radius":"12px"},"spacing":{"padding":{"top":"24px","bottom":"24px","left":"24px","right":"24px"},"blockGap":"12px"}},"backgroundColor":"base","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->' . "\n"
		. '<div class="wp-block-group has-border-color has-base-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:solid;border-width:1px;border-radius:12px;padding-top:24px;padding-right:24px;padding-bottom:24px;padding-left:24px">'
		. '<!-- wp:paragraph {"style":{"typography":{"letterSpacing":"3px"}},"textColor":"accent"} -->' . "\n" . '<p class="has-accent-color has-text-color" style="letter-spacing:3px">★★★★★</p>' . "\n<!-- /wp:paragraph -->\n\n"
		. pumppress_sites_paragraph( pumppress_sites_text( $pumppress_sites_harbour_review[0] ), '', '' ) . "\n\n"
		. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px","textTransform":"uppercase","letterSpacing":"0.06em","fontWeight":"700"}},"textColor":"subtle"} -->' . "\n" . '<p class="has-subtle-color has-text-color" style="font-size:12px;font-weight:700;letter-spacing:0.06em;text-transform:uppercase">' . pumppress_sites_text( $pumppress_sites_harbour_review[1] ) . "</p>\n<!-- /wp:paragraph -->"
		. "</div>\n<!-- /wp:group -->";
}

/* translators: 1: rating, 2: number of reviews. */
$pumppress_sites_harbour_rating = sprintf( __( '%1$s out of 5 from %2$s reviews.', 'pumpmedya-sites' ), '4.8', '1342' );

$pumppress_sites_harbour_proof = array();
foreach (
	array(
		array( '4.8', __( '1342 reviews', 'pumpmedya-sites' ) ),
		array( '5', __( 'food hygiene rating', 'pumpmedya-sites' ) ),
		array( pumppress_sites_harbour_years(), __( 'years on Pier Road', 'pumpmedya-sites' ) ),
	) as $pumppress_sites_harbour_fact
) {
	$pumppress_sites_harbour_proof[] = '<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","orientation":"vertical"}} -->' . "\n"
		. '<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","lineHeight":"1.2"}},"textColor":"base","fontSize":"large","fontFamily":"display"} -->' . "\n"
		. '<p class="has-base-color has-text-color has-display-font-family has-large-font-size" style="font-weight:700;line-height:1.2">' . pumppress_sites_text( $pumppress_sites_harbour_fact[0] ) . "</p>\n<!-- /wp:paragraph -->\n\n"
		. '<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}},"textColor":"on-navy-soft","fontSize":"small"} -->' . "\n"
		. '<p class="has-on-navy-soft-color has-text-color has-small-font-size" style="font-weight:700">' . pumppress_sites_text( $pumppress_sites_harbour_fact[1] ) . "</p>\n<!-- /wp:paragraph --></div>\n<!-- /wp:group -->";
}

$pumppress_sites_harbour_strip = array(
	array( 'kitchen.svg', __( 'The kitchen mid service', 'pumpmedya-sites' ) ),
	array( 'grill-plate.svg', __( 'A plate from the grill', 'pumpmedya-sites' ) ),
	array( 'hatch.svg', __( 'The takeaway hatch', 'pumpmedya-sites' ) ),
	array( 'crab.svg', __( 'The cold table', 'pumpmedya-sites' ) ),
);
$pumppress_sites_harbour_strip_images = array();
foreach ( $pumppress_sites_harbour_strip as $pumppress_sites_harbour_photo ) {
	$pumppress_sites_harbour_strip_images[] = pumppress_sites_harbour_image( $pumppress_sites_harbour_photo[0], $pumppress_sites_harbour_photo[1] );
}

$pumppress_sites_harbour_hero_text = pumppress_sites_join(
	array(
		pumppress_sites_eyebrow( __( 'Pier Road, Whitby · since 1978', 'pumpmedya-sites' ) ),
		"<!-- wp:heading {\"level\":1} -->\n<h1 class=\"wp-block-heading\">" . esc_html__( 'The boat is on the menu,', 'pumpmedya-sites' ) . ' <mark style="background-color:transparent" class="has-inline-color has-accent-color">' . esc_html__( 'next to the fish.', 'pumpmedya-sites' ) . "</mark></h1>\n<!-- /wp:heading -->",
		pumppress_sites_lead( __( 'We buy off five day boats on this harbour, fillet it in the back kitchen and put it on the board with the skipper\'s name. When a fish is gone, it comes off the board rather than out of a freezer.', 'pumpmedya-sites' ), 'on-navy' ),
		pumppress_sites_buttons(
			array(
				pumppress_sites_harbour_button( __( 'Book a table', 'pumpmedya-sites' ), pumppress_sites_harbour_phone_href() ),
				pumppress_sites_harbour_button( __( 'See the menu', 'pumpmedya-sites' ), pumppress_sites_harbour_url( 'menu' ), 'ghost' ),
			)
		),
		'<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->' . "\n"
			. '<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--50)">' . implode( "\n\n", $pumppress_sites_harbour_proof ) . "</div>\n<!-- /wp:group -->",
	)
);

$pumppress_sites_harbour_blocks = array(
	// Hero: navy ground, text left, the catch board right.
	'<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|60"}}},"backgroundColor":"navy","textColor":"base","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull has-base-color has-navy-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60)">'
		. pumppress_sites_columns( $pumppress_sites_harbour_hero_text, pumppress_sites_harbour_catch_board( true ), '52%' )
		. "</div>\n<!-- /wp:group -->",

	// Stripe motif, used once.
	'<!-- wp:group {"align":"full","style":{"color":{"gradient":"repeating-linear-gradient(115deg,#f28c28 0 16px,#0f3057 16px 32px)"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group alignfull has-background" style="background:repeating-linear-gradient(115deg,#f28c28 0 16px,#0f3057 16px 32px);margin-top:0;margin-bottom:0"><!-- wp:spacer {"height":"12px"} -->' . "\n"
		. '<div style="height:12px" aria-hidden="true" class="wp-block-spacer"></div>' . "\n<!-- /wp:spacer --></div>\n<!-- /wp:group -->",

	// Photo strip.
	'<!-- wp:gallery {"columns":4,"linkTo":"none","sizeSlug":"full","align":"full","style":{"spacing":{"blockGap":{"top":"0","left":"0"},"margin":{"top":"0","bottom":"0"}}}} -->' . "\n"
		. '<figure class="wp-block-gallery alignfull has-nested-images columns-4 is-cropped" style="margin-top:0;margin-bottom:0">' . implode( "\n\n", $pumppress_sites_harbour_strip_images ) . "</figure>\n<!-- /wp:gallery -->",

	// Quay to plate.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro(
					__( 'Quay to plate', 'pumpmedya-sites' ),
					__( 'Four hours, and about ninety metres.', 'pumpmedya-sites' ),
					__( 'Whitby lands enough for a town of restaurants. We only need enough for 74 covers and a hatch, so we can be fussy about which boat it comes off.', 'pumpmedya-sites' )
				),
				pumppress_sites_harbour_chain(),
			)
		)
	),

	// The menu.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro(
					__( 'The menu', 'pumpmedya-sites' ),
					__( 'Fried, grilled, or picked cold.', 'pumpmedya-sites' ),
					__( 'Chips come with everything from the fryer. The grill list follows the board, so ask what came in this morning.', 'pumpmedya-sites' )
				),
				pumppress_sites_harbour_menu_groups( 2 ),
				pumppress_sites_buttons( array( pumppress_sites_harbour_button( __( 'Full menu and allergens', 'pumpmedya-sites' ), pumppress_sites_harbour_url( 'menu' ), 'line' ) ), '50' ),
			)
		),
		'surface'
	),

	// Takeaway.
	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_join(
				array(
					pumppress_sites_intro(
						__( 'Takeaway', 'pumpmedya-sites' ),
						__( 'Skip the queue on the pier.', 'pumpmedya-sites' ),
						__( 'The hatch on Pier Road serves the same fish as the dining room, wrapped for the harbour wall. Pick your order and a collection time and it is bagged when you get there.', 'pumpmedya-sites' )
					),
					pumppress_sites_harbour_notes(
						array(
							array( __( 'Busiest', 'pumpmedya-sites' ), __( '12:30 to 13:30 and 18:00 to 19:00 in summer. Pre-orders jump that queue.', 'pumpmedya-sites' ) ),
							array( __( 'Gulls', 'pumpmedya-sites' ), __( 'Eat under the awning, not on the wall. They are quick and they have no manners.', 'pumpmedya-sites' ) ),
						)
					),
				)
			),
			pumppress_sites_harbour_takeaway_card()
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
				pumppress_sites_eyebrow( __( 'Reviews', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( $pumppress_sites_harbour_rating ),
				pumppress_sites_grid( implode( "\n\n", $pumppress_sites_harbour_review_cards ), 3, '16rem', '50', '18px' ),
				pumppress_sites_harbour_awards(),
			)
		),
		'surface'
	),

	// Opening hours.
	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_join(
				array(
					pumppress_sites_intro(
						__( 'Opening hours', 'pumpmedya-sites' ),
						__( 'The hours move with the season.', 'pumpmedya-sites' ),
						__( 'Whitby empties in November and fills again at Easter, so we change the rota rather than keep an empty room warm. The board below is always the current one.', 'pumpmedya-sites' )
					),
					pumppress_sites_buttons( array( pumppress_sites_harbour_button( __( 'Find us and park', 'pumpmedya-sites' ), pumppress_sites_harbour_url( 'find-us' ), 'navy' ) ), '50' ),
				)
			),
			pumppress_sites_harbour_season_hours()
		),
		'',
		false,
		'',
		false
	),

	// The place.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'The place', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'Two rooms, a hatch and a terrace.', 'pumpmedya-sites' ) ),
				pumppress_sites_harbour_place_cards( 3 ),
				pumppress_sites_buttons( array( pumppress_sites_harbour_button( __( 'More of the place', 'pumpmedya-sites' ), pumppress_sites_harbour_url( 'the-place' ), 'line' ) ), '50' ),
			)
		),
		'',
		true
	),

	pumppress_sites_harbour_band( __( 'Window tables go first at weekends.', 'pumpmedya-sites' ), __( 'Book by phone or email and we confirm by text.', 'pumpmedya-sites' ) ),
);

return pumppress_sites_join( $pumppress_sites_harbour_blocks );
