<?php
/**
 * Title: Ember menu
 * Description: Menu page of a pub and grill: the standing menu as price lists with diet tags, the Sunday carvery board and the drinks.
 * Categories: pumpmedya-sites
 * Keywords: pub, menu, prices, roast, drinks
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_ember_key = array();
foreach (
	array(
		array( 'V', __( 'Vegetarian', 'pumpmedya-sites' ) ),
		array( 'VE', __( 'Vegan', 'pumpmedya-sites' ) ),
		array( 'GF', __( 'Gluten free on request', 'pumpmedya-sites' ) ),
		array( 'N', __( 'Contains nuts', 'pumpmedya-sites' ) ),
	) as $pumppress_sites_ember_code
) {
	$pumppress_sites_ember_key[] = pumppress_sites_ember_group(
		pumppress_sites_ember_group(
			pumppress_sites_ember_p(
				pumppress_sites_text( $pumppress_sites_ember_code[0] ),
				array(
					'color'  => 'subtle',
					'px'     => '11px',
					'weight' => '700',
					'ls'     => '0.08em',
					'lh'     => '1.4',
				)
			),
			array(
				'radius' => '2px',
				'border' => array(
					'width' => '1px',
					'color' => 'var:preset|color|line',
					'style' => 'solid',
				),
				'pad'    => array(
					'top'    => '3px',
					'bottom' => '3px',
					'left'   => '5px',
					'right'  => '5px',
				),
				'bg'     => 'paper',
			)
		) . "\n\n" . pumppress_sites_paragraph( pumppress_sites_text( $pumppress_sites_ember_code[1] ), 'muted', 'small' ),
		array(
			'gap'    => '7px',
			'layout' => array(
				'type'              => 'flex',
				'flexWrap'          => 'nowrap',
				'verticalAlignment' => 'center',
			),
		)
	);
}

// Sunday carvery board: the Sunday specials of the chalkboard plus the half roast.
$pumppress_sites_ember_board = pumppress_sites_ember_board();
$pumppress_sites_ember_roast = $pumppress_sites_ember_board[ count( $pumppress_sites_ember_board ) - 1 ];
$pumppress_sites_ember_rows  = array();
foreach ( $pumppress_sites_ember_roast['specials'] as $pumppress_sites_ember_special ) {
	$pumppress_sites_ember_rows[] = pumppress_sites_ember_row( $pumppress_sites_ember_special[0], $pumppress_sites_ember_special[2], $pumppress_sites_ember_special[1], array(), true );
}
$pumppress_sites_ember_rows[] = pumppress_sites_ember_row( __( 'Half roast, under twelves', 'pumpmedya-sites' ), __( '£11.00', 'pumpmedya-sites' ), __( 'Same plate, smaller, one Yorkshire pudding', 'pumpmedya-sites' ), array(), true );

$pumppress_sites_ember_drinks = array(
	array( __( 'Cask ale, four lines', 'pumpmedya-sites' ), __( 'from £4.90', 'pumpmedya-sites' ), __( 'Two Yorkshire regulars, two guests, changed weekly', 'pumpmedya-sites' ) ),
	array( __( 'Keg and lager, six taps', 'pumpmedya-sites' ), __( 'from £5.60', 'pumpmedya-sites' ), __( 'One tap always a Harrogate brewery', 'pumpmedya-sites' ) ),
	array( __( 'Wine by the glass', 'pumpmedya-sites' ), __( 'from £6.20', 'pumpmedya-sites' ), __( 'Twelve by the 175 ml, all of them by the bottle too', 'pumpmedya-sites' ) ),
	array( __( 'The whisky shelf', 'pumpmedya-sites' ), __( 'from £4.80', 'pumpmedya-sites' ), __( 'Fifty-two bottles, mostly Scotch, some Yorkshire rye', 'pumpmedya-sites' ) ),
);

$pumppress_sites_ember_drink_rows = array();
foreach ( $pumppress_sites_ember_drinks as $pumppress_sites_ember_drink ) {
	$pumppress_sites_ember_drink_rows[] = pumppress_sites_ember_row( $pumppress_sites_ember_drink[0], $pumppress_sites_ember_drink[1], $pumppress_sites_ember_drink[2] );
}

$pumppress_sites_ember_blocks = array(
	pumppress_sites_ember_page_header(
		__( 'The menu', 'pumpmedya-sites' ),
		__( 'Written on a Monday, cooked the same week.', 'pumpmedya-sites' ),
		__( 'This is the standing menu. The chalkboard changes with whatever the market and the boats send, so ask what is on the board when you sit down. Kitchen 12:00 to 21:30, Sunday 12:00 to 17:00.', 'pumpmedya-sites' )
	),

	pumppress_sites_ember_section(
		pumppress_sites_join(
			array(
				pumppress_sites_ember_menu_list(),
				pumppress_sites_ember_group(
					implode( "\n\n", $pumppress_sites_ember_key ),
					array(
						'margin' => array( 'top' => 'var:preset|spacing|50' ),
						'gap'    => '10px 22px',
						'layout' => array(
							'type'     => 'flex',
							'flexWrap' => 'wrap',
						),
					)
				),
				pumppress_sites_ember_p(
					pumppress_sites_text( __( 'Tell the person taking your order about any allergy and the kitchen will talk you through the dish. We handle nuts, gluten and dairy in one kitchen, so we cannot promise no trace.', 'pumpmedya-sites' ) ),
					array(
						'color' => 'subtle',
						'px'    => '13px',
					)
				),
			)
		),
		'',
		false,
		'menu'
	),

	pumppress_sites_ember_section(
		pumppress_sites_join(
			array(
				pumppress_sites_ember_intro(
					__( 'Sundays', 'pumpmedya-sites' ),
					__( 'Roasts from twelve until they run out.', 'pumpmedya-sites' ),
					__( 'We roast 40 kilos of Yorkshire sirloin and six pork bellies every Sunday. When the board is empty, that is the day done. Every roast comes with duck-fat potatoes, roasted roots, greens and a jug of gravy. Yorkshire puddings keep coming until you say stop.', 'pumpmedya-sites' ),
					true
				),
				pumppress_sites_ember_menu_group( __( 'On the carvery board', 'pumpmedya-sites' ), __( 'Twelve until the board is empty', 'pumpmedya-sites' ), implode( "\n\n", $pumppress_sites_ember_rows ), true ),
				pumppress_sites_buttons( array( pumppress_sites_ember_button( __( 'Book a Sunday sitting', 'pumpmedya-sites' ), pumppress_sites_ember_url( 'find-us' ) ) ), '50' ),
			)
		),
		'char',
		false,
		'roast'
	),

	pumppress_sites_ember_section(
		pumppress_sites_join(
			array(
				pumppress_sites_ember_intro(
					__( 'Behind the bar', 'pumpmedya-sites' ),
					__( 'Four cask lines, kept properly.', 'pumpmedya-sites' ),
					__( 'Beth pulls a sample through every line before service and the cellar is assessed twice a year. If a pint is not right, say so at the bar and we will change it without a conversation about it.', 'pumpmedya-sites' )
				),
				pumppress_sites_ember_menu_group( __( 'Drinks', 'pumpmedya-sites' ), __( 'Prices per pint or 175 ml glass', 'pumpmedya-sites' ), implode( "\n\n", $pumppress_sites_ember_drink_rows ) ),
			)
		),
		'',
		false,
		'drinks'
	),

	pumppress_sites_ember_band(
		__( 'Tables of eight and over go in the snug.', 'pumpmedya-sites' ),
		__( 'Tell us the numbers and Marie will hold the room.', 'pumpmedya-sites' ),
		pumppress_sites_ember_band_buttons()
	),
);

return pumppress_sites_join( $pumppress_sites_ember_blocks );
