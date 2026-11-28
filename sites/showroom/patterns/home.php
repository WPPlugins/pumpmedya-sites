<?php
/**
 * Title: Showroom home
 * Description: Front page of an independent used car dealer: forecourt hero, featured cars with monthly cost, why buy here, reviews and a part exchange band.
 * Categories: pumpmedya-sites
 * Keywords: car dealer, used cars, stock, finance, part exchange
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_showroom_proof = array();
foreach (
	array(
		array( '4.9', __( '612 Google reviews', 'pumpmedya-sites' ) ),
		array( '140', __( 'point inspection', 'pumpmedya-sites' ) ),
		array( '3', __( 'month warranty as standard', 'pumpmedya-sites' ) ),
	) as $pumppress_sites_showroom_fact
) {
	$pumppress_sites_showroom_proof[] = pumppress_sites_showroom_group(
		pumppress_sites_join(
			array(
				pumppress_sites_showroom_p(
					pumppress_sites_text( $pumppress_sites_showroom_fact[0] ),
					array(
						'color' => 'accent',
						'font'  => 'display',
						'type'  => array(
							'fontSize'   => '28px',
							'fontWeight' => '800',
							'lineHeight' => '1',
						),
					)
				),
				pumppress_sites_showroom_p( pumppress_sites_text( $pumppress_sites_showroom_fact[1] ), array( 'color' => 'muted', 'type' => array( 'fontSize' => '14px', 'fontWeight' => '600' ) ) ),
			)
		),
		array(
			'layout' => '{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}',
			'gap'    => '8px',
		)
	);
}

$pumppress_sites_showroom_hero_text = pumppress_sites_join(
	array(
		pumppress_sites_eyebrow( __( 'Kirkstall, Leeds. Family run since 1998', 'pumpmedya-sites' ) ),
		pumppress_sites_showroom_h( pumppress_sites_text( __( 'Good cars.', 'pumpmedya-sites' ) ) . ' ' . pumppress_sites_showroom_em( __( 'Straight prices.', 'pumpmedya-sites' ) ), 1, array( 'class' => 'showroom-hero-title', 'size' => 'xxx-large' ) ),
		pumppress_sites_lead( __( 'Around 52 inspected, history checked used cars on one forecourt off Abbey Road. Finance from 9.9% APR, part exchange welcome, and the people you deal with own the place.', 'pumpmedya-sites' ), 'contrast' ),
		pumppress_sites_showroom_group(
			implode( "\n\n", $pumppress_sites_showroom_proof ),
			array(
				'layout'     => '{"type":"flex","flexWrap":"wrap"}',
				'gap'        => '28px',
				'margin_top' => '26px',
			)
		),
		pumppress_sites_buttons( array( pumppress_sites_showroom_button( __( 'Search 52 cars', 'pumpmedya-sites' ), pumppress_sites_showroom_url( 'stock' ), 'brass', 'lg' ) ), '50' ),
	)
);

$pumppress_sites_showroom_blocks = array(
	// Hero: forecourt picture, headline, proof and the search button.
	pumppress_sites_showroom_cover(
		'hero.svg',
		__( 'Cars on the forecourt at dusk', 'pumpmedya-sites' ),
		'<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->' . "\n" . '<div class="wp-block-group alignwide">' . $pumppress_sites_showroom_hero_text . "</div>\n<!-- /wp:group -->",
		'showroom-hero'
	),

	// Featured cars.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_showroom_group(
					pumppress_sites_join(
						array(
							pumppress_sites_showroom_group( pumppress_sites_join( array( pumppress_sites_eyebrow( __( 'In stock now', 'pumpmedya-sites' ) ), pumppress_sites_showroom_h( pumppress_sites_text( __( 'Featured this week.', 'pumpmedya-sites' ) ) ) ) ) ),
							pumppress_sites_buttons( array( pumppress_sites_showroom_button( __( 'All 52 cars', 'pumpmedya-sites' ), pumppress_sites_showroom_url( 'stock' ), 'line' ) ), '0' ),
						)
					),
					array( 'layout' => '{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}' )
				),
				pumppress_sites_showroom_car_grid( true ),
			)
		)
	),

	// Why Kirkstall.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_showroom_heading_block( __( 'Why Kirkstall', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Nearly thirty years of buying cars', 'pumpmedya-sites' ) ) . ' ' . pumppress_sites_showroom_em( __( 'properly.', 'pumpmedya-sites' ) ) ),
				pumppress_sites_showroom_why(),
			)
		),
		'surface'
	),

	// Reviews.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_showroom_heading_block( __( 'Reviews', 'pumpmedya-sites' ), pumppress_sites_text( __( 'What buyers say', 'pumpmedya-sites' ) ) . ' ' . pumppress_sites_showroom_em( __( 'afterwards.', 'pumpmedya-sites' ) ) ),
				pumppress_sites_showroom_reviews(),
			)
		)
	),

	pumppress_sites_showroom_band(
		__( 'Got a car to part exchange?', 'pumpmedya-sites' ),
		__( 'Send us the registration and mileage. Written offer within one working day, valid for seven, and we settle any finance directly.', 'pumpmedya-sites' ),
		pumppress_sites_showroom_button( __( 'Get a part exchange price', 'pumpmedya-sites' ), pumppress_sites_showroom_url( 'contact' ), 'dark', 'lg' )
	),
);

return pumppress_sites_join( $pumppress_sites_showroom_blocks );
