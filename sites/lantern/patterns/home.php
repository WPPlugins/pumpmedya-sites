<?php
/**
 * Title: Lantern home
 * Description: Front page of a country inn with rooms: full-bleed hero, room rates, three rooms, tonight's menu, walks from the door, guest reviews and a closing band.
 * Categories: pumpmedya-sites
 * Keywords: inn, hotel, rooms, restaurant, bed and breakfast
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_lantern_proof = array();
foreach (
	array(
		array( '4.9', __( '612 reviews', 'pumpmedya-sites' ) ),
		array( '9', __( 'rooms', 'pumpmedya-sites' ) ),
		array( '3', __( 'walks from the door', 'pumpmedya-sites' ) ),
	) as $pumppress_sites_lantern_fact
) {
	$pumppress_sites_lantern_proof[] = '<!-- wp:group {"style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"bottom"}} -->' . "\n"
		. '<div class="wp-block-group">'
		. pumppress_sites_lantern_p(
			pumppress_sites_text( $pumppress_sites_lantern_fact[0] ),
			array(
				'color' => 'accent-light',
				'font'  => 'display',
				'px'    => '26px',
				'line'  => '1',
			)
		) . "\n\n"
		. pumppress_sites_lantern_p(
			pumppress_sites_text( $pumppress_sites_lantern_fact[1] ),
			array(
				'color'     => 'muted',
				'px'        => '13px',
				'spacing'   => '0.08em',
				'line'      => '1.4',
				'transform' => 'uppercase',
			)
		)
		. "</div>\n<!-- /wp:group -->";
}

$pumppress_sites_lantern_hero = pumppress_sites_join(
	array(
		pumppress_sites_lantern_eyebrow( __( 'Grasmere, Lake District', 'pumpmedya-sites' ) ),
		"<!-- wp:heading {\"level\":1,\"className\":\"lantern-hero-title\"} -->\n<h1 class=\"wp-block-heading lantern-hero-title\">" . esc_html__( 'Nine rooms, a fire lit,', 'pumpmedya-sites' ) . ' <em>' . esc_html__( 'the lake', 'pumpmedya-sites' ) . '</em> ' . esc_html__( 'ten minutes on foot.', 'pumpmedya-sites' ) . "</h1>\n<!-- /wp:heading -->",
		pumppress_sites_lead( __( 'A 1847 coaching inn on the beck between Grasmere and Rydal Water. Set menu every evening, boots by the door, dogs by the fire.', 'pumpmedya-sites' ), 'contrast' ),
		'<!-- wp:group {"style":{"spacing":{"margin":{"top":"28px"},"blockGap":"28px"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->' . "\n"
			. '<div class="wp-block-group" style="margin-top:28px">' . implode( "\n\n", $pumppress_sites_lantern_proof ) . "</div>\n<!-- /wp:group -->",
	)
);

$pumppress_sites_lantern_blocks = array(
	// Hero: the valley at dusk, copy at the bottom left.
	pumppress_sites_lantern_cover(
		'valley-mist.svg',
		__( 'Evening mist over the valley', 'pumpmedya-sites' ),
		$pumppress_sites_lantern_hero,
		'linear-gradient(0deg,rgba(21,23,27,0.98) 0%,rgba(21,23,27,0.55) 40%,rgba(21,23,27,0.15) 70%,rgba(21,23,27,0.45) 100%)',
		82,
		'lantern-hero'
	),

	// Room rates, pulled up over the hero.
	'<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0">'
		. "<!-- wp:group {\"align\":\"wide\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group alignwide\">" . pumppress_sites_lantern_rates( true ) . "</div>\n<!-- /wp:group -->"
		. "</div>\n<!-- /wp:group -->",

	// The rooms.
	pumppress_sites_lantern_section(
		pumppress_sites_join(
			array(
				pumppress_sites_lantern_intro(
					__( 'The rooms', 'pumpmedya-sites' ),
					pumppress_sites_text( __( 'Beds you will talk about, baths with a view.', 'pumpmedya-sites' ) ),
					__( 'Every room is different because the house is old and we let it be. Three are on the lake side, two have their own doors for dogs, one is under the roof.', 'pumpmedya-sites' )
				),
				pumppress_sites_lantern_room_cards( 3 ),
				pumppress_sites_buttons( array( pumppress_sites_lantern_button( __( 'All nine rooms and packages', 'pumpmedya-sites' ), pumppress_sites_lantern_url( 'rooms' ), 'ghost' ) ), '50' ),
			)
		)
	),

	// The restaurant.
	pumppress_sites_lantern_section(
		pumppress_sites_columns(
			pumppress_sites_lantern_image( 'restaurant.svg', __( 'The restaurant at night', 'pumpmedya-sites' ), '4/5', '10px' ),
			pumppress_sites_join(
				array(
					pumppress_sites_lantern_intro(
						__( 'The restaurant', 'pumpmedya-sites' ),
						pumppress_sites_lantern_em( __( 'One menu a night,', 'pumpmedya-sites' ), __( 'written that morning.', 'pumpmedya-sites' ) ),
						__( 'Herdwick lamb from the fell you walked on, trout from Ullswater, damsons from the Lyth valley. Twenty-four covers, candles, and a kitchen you can hear.', 'pumpmedya-sites' )
					),
					'<!-- wp:group {"style":{"spacing":{"margin":{"top":"26px"}}},"layout":{"type":"default"}} -->' . "\n"
						. '<div class="wp-block-group" style="margin-top:26px">' . pumppress_sites_lantern_tonight() . "</div>\n<!-- /wp:group -->",
				)
			),
			'55%',
			'center'
		),
		false,
		true,
		false
	),

	// Walks from the door.
	pumppress_sites_lantern_section(
		pumppress_sites_join(
			array(
				pumppress_sites_lantern_intro(
					__( 'Walks from the door', 'pumpmedya-sites' ),
					pumppress_sites_text( __( 'No car needed. Boots, yes.', 'pumpmedya-sites' ) ),
					__( 'Three routes leave from the back gate. Printed notes at reception, a flask filled on request, and a drying room that actually dries.', 'pumpmedya-sites' ),
					true
				),
				pumppress_sites_lantern_walks(),
			)
		),
		true
	),

	// Guests.
	pumppress_sites_lantern_section(
		pumppress_sites_join(
			array(
				pumppress_sites_lantern_eyebrow( __( 'Guests', 'pumpmedya-sites' ) ),
				pumppress_sites_lantern_heading( pumppress_sites_lantern_em( __( 'What people write', 'pumpmedya-sites' ), __( 'in the book.', 'pumpmedya-sites' ) ) ),
				pumppress_sites_lantern_reviews(),
			)
		)
	),

	pumppress_sites_lantern_band(
		__( 'Stay a while.', 'pumpmedya-sites' ),
		__( 'Check in from 15:00, dinner at 18:30, the fire lit before you arrive.', 'pumpmedya-sites' ),
		__( 'Enquire about dates', 'pumpmedya-sites' ),
		pumppress_sites_lantern_url( 'book' )
	),
);

echo pumppress_sites_join( $pumppress_sites_lantern_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts in includes/sections.php.
