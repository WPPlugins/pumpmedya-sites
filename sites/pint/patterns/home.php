<?php
/**
 * Title: Pint home
 * Description: Front page of a craft brewery: a can-label hero, the six core beers, how it is made, cases and a subscription, the taproom hours and events, stockists, reviews and a closing band.
 * Categories: pumpmedya-sites
 * Keywords: brewery, taproom, beer, cans, shop
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_pint_label_top = array();
foreach ( array( __( 'Est. 2014', 'pumpmedya-sites' ), __( 'Telford, Shropshire', 'pumpmedya-sites' ), __( '440 ml', 'pumpmedya-sites' ) ) as $pumppress_sites_pint_tag ) {
	$pumppress_sites_pint_label_top[] = pumppress_sites_pint_p(
		pumppress_sites_text( $pumppress_sites_pint_tag ),
		array(
			'color'  => 'subtle',
			'px'     => '11px',
			'weight' => '700',
			'ls'     => '0.2em',
			'upper'  => true,
		)
	);
}

$pumppress_sites_pint_facts = array();
foreach (
	array(
		array( '4.8', __( 'from 341 reviews', 'pumpmedya-sites' ) ),
		array( '6', __( 'core beers', 'pumpmedya-sites' ) ),
		array( __( '24 h', 'pumpmedya-sites' ), __( 'from order to doorstep', 'pumpmedya-sites' ) ),
	) as $pumppress_sites_pint_fact
) {
	$pumppress_sites_pint_facts[] = pumppress_sites_pint_group(
		pumppress_sites_pint_p( pumppress_sites_text( $pumppress_sites_pint_fact[0] ), array( 'px' => '22px', 'display' => true ) ) . "\n\n"
		. pumppress_sites_pint_p(
			pumppress_sites_text( $pumppress_sites_pint_fact[1] ),
			array(
				'color'  => 'subtle',
				'px'     => '12px',
				'weight' => '700',
				'ls'     => '0.12em',
				'upper'  => true,
			)
		),
		array(
			'gap'    => '6px',
			'layout' => '{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}',
		)
	);
}

$pumppress_sites_pint_label = pumppress_sites_pint_group(
	pumppress_sites_join(
		array(
			pumppress_sites_pint_group(
				implode( "\n\n", $pumppress_sites_pint_label_top ),
				array(
					'border' => array( 'bottom' => array( '3px', 'solid', 'contrast' ) ),
					'pad'    => array( 'bottom' => '12px' ),
					'gap'    => '12px',
					'layout' => '{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}',
				)
			),
			pumppress_sites_pint_h( pumppress_sites_pint_title_html( __( 'Six beers.', 'pumpmedya-sites' ), __( 'One gorge.', 'pumpmedya-sites' ), 'accent-deep' ), 1, array( 'size' => 'hero' ) ),
			pumppress_sites_pint_p( pumppress_sites_text( __( 'We brew 30 barrels a week half a mile from the iron bridge, can it ourselves on a Thursday, and put it on a van on a Friday. Nothing sits in a warehouse waiting for you.', 'pumpmedya-sites' ) ), array( 'color' => 'muted', 'px' => '18px' ) ),
			pumppress_sites_pint_buttons(
				array(
					pumppress_sites_pint_button( __( 'Shop the range', 'pumpmedya-sites' ), pumppress_sites_pint_url( 'shop' ) ),
					pumppress_sites_pint_button( __( 'Visit the taproom', 'pumpmedya-sites' ), pumppress_sites_pint_url( 'taproom' ), 'line' ),
				),
				'30',
				'pint-lg'
			),
			pumppress_sites_pint_group(
				implode( "\n\n", $pumppress_sites_pint_facts ),
				array(
					'border' => array( 'top' => array( '3px', 'solid', 'contrast' ) ),
					'pad'    => array( 'top' => '16px' ),
					'gap'    => '8px 26px',
					'layout' => '{"type":"flex","flexWrap":"wrap"}',
				)
			),
		)
	),
	array(
		'class'  => 'pint-label',
		'bg'     => 'base',
		'color'  => 'contrast',
		'border' => array( 'all' => array( '4px', 'solid', 'accent' ) ),
		'pad'    => array(
			'top'    => '34px',
			'right'  => '32px',
			'bottom' => '30px',
			'left'   => '32px',
		),
		'gap'    => '20px',
	)
);

$pumppress_sites_pint_photo = pumppress_sites_pint_group(
	pumppress_sites_pint_image( 'hero.svg', __( 'The taps in the Ironbridge taproom', 'pumpmedya-sites' ), '4/5' ) . "\n\n"
	. pumppress_sites_pint_p(
		pumppress_sites_text( __( 'The tap, Coalport Road. Sixteen lines, four of them cask.', 'pumpmedya-sites' ) ),
		array(
			'color'  => 'base',
			'px'     => '12px',
			'weight' => '700',
			'ls'     => '0.12em',
			'upper'  => true,
		)
	),
	array(
		'class'  => 'pint-photo',
		'border' => array( 'all' => array( '4px', 'solid', 'accent' ) ),
		'gap'    => '0',
	)
);

$pumppress_sites_pint_ticker = array();
foreach (
	array(
		__( 'Six beers, one gorge', 'pumpmedya-sites' ),
		__( 'Canned on site, never pasteurised', 'pumpmedya-sites' ),
		__( 'Free delivery over £50', 'pumpmedya-sites' ),
		__( 'Taproom open Wednesday to Sunday', 'pumpmedya-sites' ),
		__( 'Tours every weekend', 'pumpmedya-sites' ),
		__( 'SIBA member since 2015', 'pumpmedya-sites' ),
	) as $pumppress_sites_pint_item
) {
	$pumppress_sites_pint_ticker[] = pumppress_sites_pint_p( pumppress_sites_text( $pumppress_sites_pint_item ), array( 'px' => '17px', 'ls' => '0.06em', 'upper' => true, 'display' => true ) );
}

$pumppress_sites_pint_blocks = array(
	// Hero: a label pasted on a black wall, the taps next to it.
	pumppress_sites_pint_group(
		pumppress_sites_columns( $pumppress_sites_pint_label, $pumppress_sites_pint_photo, '52%', 'center' ),
		array(
			'align'  => 'full',
			'class'  => 'pint-hero',
			'bg'     => 'contrast',
			'color'  => 'base',
			'margin' => array( '0', '0' ),
			'pad'    => array(
				'top'    => 'var:preset|spacing|60',
				'bottom' => 'var:preset|spacing|60',
			),
			'layout' => '{"type":"constrained"}',
		)
	),

	// Gold strip.
	pumppress_sites_pint_group(
		implode( "\n\n", $pumppress_sites_pint_ticker ),
		array(
			'align'  => 'full',
			'class'  => 'pint-strip',
			'bg'     => 'accent',
			'color'  => 'contrast',
			'border' => array(
				'top'    => array( '3px', 'solid', 'contrast' ),
				'bottom' => array( '3px', 'solid', 'contrast' ),
			),
			'margin' => array( '0', '0' ),
			'pad'    => array(
				'top'    => '12px',
				'bottom' => '12px',
			),
			'gap'    => '12px 22px',
			'layout' => '{"type":"flex","flexWrap":"wrap","justifyContent":"center"}',
		)
	),

	// The core range.
	pumppress_sites_pint_section(
		pumppress_sites_join(
			array(
				pumppress_sites_pint_head(
					__( 'The core range', 'pumpmedya-sites' ),
					__( 'What is always in the cold store.', 'pumpmedya-sites' ),
					pumppress_sites_pint_note( array( __( '440 ml cans, £3.20 to £4.10 each.', 'pumpmedya-sites' ), __( 'Every can is date stamped on the base.', 'pumpmedya-sites' ) ) )
				),
				pumppress_sites_pint_range(),
			)
		)
	),

	// How it is made.
	pumppress_sites_pint_section(
		pumppress_sites_join(
			array(
				pumppress_sites_pint_intro(
					__( 'How it is made', 'pumpmedya-sites' ),
					__( 'Four steps, and no clever machinery.', 'pumpmedya-sites' ),
					__( 'One brewhouse, one yeast strain, one canning line in the corner. Small enough that the person who wrote the recipe is the person who packs it.', 'pumpmedya-sites' ),
					true
				),
				pumppress_sites_pint_steps(),
			)
		),
		'contrast'
	),

	// Cases and subscriptions.
	pumppress_sites_pint_section(
		pumppress_sites_join(
			array(
				pumppress_sites_pint_head(
					__( 'Cases and subscriptions', 'pumpmedya-sites' ),
					__( 'Buy it by the box.', 'pumpmedya-sites' ),
					pumppress_sites_pint_note( array( __( 'Free delivery over £50, or £4.95 under.', 'pumpmedya-sites' ), __( 'DPD next day, with a one hour delivery window.', 'pumpmedya-sites' ) ) )
				),
				pumppress_sites_pint_packs(),
				pumppress_sites_pint_group(
					pumppress_sites_pint_split(
						pumppress_sites_join(
							array(
								pumppress_sites_pint_intro(
									__( 'Or pick your own', 'pumpmedya-sites' ),
									__( 'Subscribe and save 10 per cent.', 'pumpmedya-sites' ),
									__( 'Choose the mix, choose the size, and it turns up every four weeks until you tell it to stop. Most people start with twelve and move to twenty four by the spring.', 'pumpmedya-sites' )
								),
								pumppress_sites_pint_list( pumppress_sites_pint_perks() ),
							)
						),
						pumppress_sites_pint_builder()
					),
					array( 'margin' => 'var:preset|spacing|60' )
				),
			)
		),
		'surface'
	),

	// The taproom.
	pumppress_sites_pint_section(
		pumppress_sites_join(
			array(
				pumppress_sites_pint_head(
					__( 'The taproom', 'pumpmedya-sites' ),
					__( 'Come and drink it where it was made.', 'pumpmedya-sites' ),
					pumppress_sites_buttons( array( pumppress_sites_pint_button( __( 'Tours, events and hours', 'pumpmedya-sites' ), pumppress_sites_pint_url( 'taproom' ), 'line' ) ), '0' )
				),
				pumppress_sites_pint_group(
					pumppress_sites_columns(
						pumppress_sites_pint_hours_card(
							__( 'Opening hours', 'pumpmedya-sites' ),
							pumppress_sites_text( __( 'The Tap, Coalport Road, Telford TF8 7HT', 'pumpmedya-sites' ) ) . '<br>' . pumppress_sites_text( __( 'Twelve minutes on foot from Coalport station car park.', 'pumpmedya-sites' ) )
						),
						pumppress_sites_pint_events_list( 4 ),
						'30%'
					),
					array( 'margin' => 'var:preset|spacing|50' )
				),
			)
		)
	),

	// Stockists.
	pumppress_sites_pint_section( pumppress_sites_pint_stockist_card( 3 ), '', true ),

	// Reviews.
	pumppress_sites_pint_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'What people say', 'pumpmedya-sites' ), 'accent-deep' ),
				pumppress_sites_heading( __( '4.8 out of 5, across 341 reviews.', 'pumpmedya-sites' ) ),
				pumppress_sites_pint_reviews(),
				pumppress_sites_pint_badges(),
			)
		)
	),

	pumppress_sites_pint_band( __( 'Order by 11:00, drink it tomorrow.', 'pumpmedya-sites' ), __( 'Shop the range', 'pumpmedya-sites' ), pumppress_sites_pint_url( 'shop' ) ),
);

return pumppress_sites_join( $pumppress_sites_pint_blocks );
