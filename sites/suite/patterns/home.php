<?php
/**
 * Title: The Aldwick home
 * Description: Front page of a boutique seafront hotel: hero with a room photograph, availability note, the house, room cards, spa and dining, offers, gallery, reviews and getting here.
 * Categories: pumpmedya-sites
 * Keywords: hotel, boutique hotel, spa, rooms, seafront
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_suite_proof = array();
foreach (
	array(
		array( '9.2', __( 'from 486 guest reviews', 'pumpmedya-sites' ) ),
		array( __( '£145', 'pumpmedya-sites' ), __( 'lowest nightly rate, direct', 'pumpmedya-sites' ) ),
		array( __( '40 m', 'pumpmedya-sites' ), __( 'to the promenade', 'pumpmedya-sites' ) ),
	) as $pumppress_sites_suite_fact
) {
	$pumppress_sites_suite_proof[] = pumppress_sites_suite_stack(
		pumppress_sites_suite_p(
			$pumppress_sites_suite_fact[0],
			array(
				'px'      => '30px',
				'weight'  => '500',
				'lh'      => '1',
				'display' => true,
			)
		) . "\n\n" . pumppress_sites_suite_p(
			$pumppress_sites_suite_fact[1],
			array(
				'color'  => 'subtle',
				'px'     => '12px',
				'weight' => '600',
				'track'  => '0.14em',
				'upper'  => true,
			)
		),
		'4px'
	);
}

$pumppress_sites_suite_hero_text = pumppress_sites_join(
	array(
		pumppress_sites_suite_eyebrow( __( 'Brighton seafront · 18 rooms · open since 2016', 'pumpmedya-sites' ) ),
		pumppress_sites_suite_h( pumppress_sites_suite_em( __( 'Two Regency houses, eighteen rooms, and the sea', 'pumpmedya-sites' ), __( 'forty metres away.', 'pumpmedya-sites' ) ), 1, 'clamp(38px, 3.8vw, 54px)' ),
		pumppress_sites_lead( __( 'The Aldwick is owned and run by the people you meet at breakfast. Book direct and the rate includes a cooked breakfast, the spa, and a room held for you until 48 hours before you arrive.', 'pumpmedya-sites' ) ),
		pumppress_sites_buttons(
			array(
				pumppress_sites_suite_button( __( 'Check availability', 'pumpmedya-sites' ), '#availability' ),
				pumppress_sites_suite_button( __( 'See the rooms', 'pumpmedya-sites' ), pumppress_sites_suite_url( 'rooms-and-rates' ), 'line' ),
			),
			'40'
		),
		'<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"22px"},"margin":{"top":"30px"},"blockGap":"34px"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->' . "\n"
			. '<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;margin-top:30px;padding-top:22px">' . implode( "\n\n", $pumppress_sites_suite_proof ) . "</div>\n<!-- /wp:group -->",
	)
);

$pumppress_sites_suite_hero_art = pumppress_sites_suite_stack(
	pumppress_sites_suite_image( 'sea-view-room.svg', __( 'A sea facing room at The Aldwick with the shutters open', 'pumpmedya-sites' ), '4/5' )
	. "\n\n" . pumppress_sites_suite_p( __( 'A Sea View King on the second floor, before the first coffee.', 'pumpmedya-sites' ), array( 'color' => 'subtle', 'px' => '12px', 'track' => '0.06em' ) ),
	'14px',
	'suite-hero-art'
);

$pumppress_sites_suite_spa    = pumppress_sites_suite_spa();
$pumppress_sites_suite_dining = pumppress_sites_suite_dining();

$pumppress_sites_suite_blocks = array(
	// Hero: text left, a sea facing room right.
	'<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull has-base-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">'
		. pumppress_sites_columns( $pumppress_sites_suite_hero_text, $pumppress_sites_suite_hero_art, '53%' )
		. "</div>\n<!-- /wp:group -->",

	// Availability: rates note and the way to ask.
	'<!-- wp:group {"align":"full","style":{"border":{"top":{"color":"var:preset|color|accent","style":"solid","width":"1px"},"bottom":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"24px","bottom":"24px"}}},"backgroundColor":"surface","layout":{"type":"constrained"},"anchor":"availability"} -->' . "\n"
		. '<div class="wp-block-group alignfull has-surface-background-color has-background" id="availability" style="border-top-color:var(--wp--preset--color--accent);border-top-style:solid;border-top-width:1px;border-bottom-color:var(--wp--preset--color--line);border-bottom-style:solid;border-bottom-width:1px;margin-top:0;margin-bottom:0;padding-top:24px;padding-bottom:24px">'
		. '<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"18px"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->' . "\n"
		. '<div class="wp-block-group alignwide">'
		. pumppress_sites_suite_p( __( 'Direct rates include breakfast and are the lowest we publish anywhere. Free cancellation up to 48 hours before arrival.', 'pumpmedya-sites' ), array( 'color' => 'subtle', 'size' => 'small' ) ) . "\n\n"
		. pumppress_sites_buttons( array( pumppress_sites_suite_button( __( 'Check availability', 'pumpmedya-sites' ), pumppress_sites_suite_url( 'contact' ), 'brass' ) ), '0' )
		. "</div>\n<!-- /wp:group --></div>\n<!-- /wp:group -->",

	// The house.
	pumppress_sites_section(
		pumppress_sites_suite_head(
			__( 'The house', 'pumpmedya-sites' ),
			esc_html__( 'Small enough that the kitchen knows your table.', 'pumpmedya-sites' ),
			__( 'Michael bought numbers 14 and 16 in 2014 and spent two years putting them back together: the 1824 sash windows repaired rather than replaced, the staircase stripped, the basement vaults dug out for the spa. Eighteen rooms is what fits without the place feeling like a corridor, so eighteen is what we kept.', 'pumpmedya-sites' )
		)
	),

	// Rooms.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_suite_head(
					__( 'Rooms', 'pumpmedya-sites' ),
					esc_html__( 'Four categories, no two rooms the same.', 'pumpmedya-sites' ),
					__( 'Rates below are the lowest we publish and include breakfast. Every room is on the site with its own floor, size and outlook, so nothing is a surprise when the door opens.', 'pumpmedya-sites' )
				),
				pumppress_sites_suite_room_cards( 4 ),
				pumppress_sites_suite_more( __( 'All six room types and rates', 'pumpmedya-sites' ), pumppress_sites_suite_url( 'rooms-and-rates' ) ),
			)
		),
		'',
		true
	),

	// Spa and dining.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_suite_head( __( 'Spa and dining', 'pumpmedya-sites' ), esc_html__( 'Two reasons to stay in for the evening.', 'pumpmedya-sites' ) ),
				pumppress_sites_grid(
					pumppress_sites_suite_tile( 'spa.svg', __( 'A treatment room in the basement spa', 'pumpmedya-sites' ), __( 'The spa', 'pumpmedya-sites' ), $pumppress_sites_suite_spa['intro'], array_slice( $pumppress_sites_suite_spa['treatments'], 0, 4 ), __( 'Look inside the spa', 'pumpmedya-sites' ), pumppress_sites_suite_url( 'gallery' ) . '#spa' )
					. "\n\n"
					. pumppress_sites_suite_tile( 'dining-room.svg', __( 'The dining room laid for service', 'pumpmedya-sites' ), __( 'The dining room', 'pumpmedya-sites' ), $pumppress_sites_suite_dining['intro'], array_slice( $pumppress_sites_suite_dining['dishes'], 0, 4 ), __( 'See the dining room', 'pumpmedya-sites' ), pumppress_sites_suite_url( 'gallery' ) . '#dining' ),
					2,
					'20rem',
					'50',
					'var:preset|spacing|50'
				),
			)
		),
		'surface'
	),

	// Offers.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_suite_head(
					__( 'Offers', 'pumpmedya-sites' ),
					esc_html__( 'Three ways to pay less for the same room.', 'pumpmedya-sites' ),
					__( 'All three are direct only. We do not run them on the booking sites, because the commission is the reason the discount exists.', 'pumpmedya-sites' )
				),
				pumppress_sites_suite_offer_cards(),
			)
		)
	),

	// The place.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_suite_head( __( 'The place', 'pumpmedya-sites' ), esc_html__( 'Photographs taken this year, not in 2016.', 'pumpmedya-sites' ) ),
				pumppress_sites_suite_shots( 6 ),
				pumppress_sites_suite_more( __( 'The full gallery', 'pumpmedya-sites' ), pumppress_sites_suite_url( 'gallery' ) ),
			)
		),
		'',
		true
	),

	// Guests.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_suite_head( __( 'Guests', 'pumpmedya-sites' ), esc_html__( '9.2 out of 10, 486 reviews.', 'pumpmedya-sites' ) ),
				pumppress_sites_suite_reviews(),
				pumppress_sites_suite_badges(),
			)
		),
		'paper'
	),

	// Getting here.
	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_join(
				array(
					pumppress_sites_suite_intro(
						__( 'Getting here', 'pumpmedya-sites' ),
						pumppress_sites_suite_address(),
						__( 'On the west side of Regency Square, facing the water. The car park is under the gardens in front of the house, and the station is twelve minutes downhill.', 'pumpmedya-sites' )
					),
					pumppress_sites_suite_where(),
				)
			),
			pumppress_sites_suite_map(),
			'50%'
		),
		'',
		false,
		'',
		false
	),

	pumppress_sites_suite_band( __( 'Weekends fill first, and the Attic fills before them.', 'pumpmedya-sites' ), __( 'Direct rates include breakfast and the spa, and nothing is charged until you confirm.', 'pumpmedya-sites' ) ),
);

echo pumppress_sites_join( $pumppress_sites_suite_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts in includes/sections.php.
