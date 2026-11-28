<?php
/**
 * Title: Pint shop
 * Description: Shop page of a craft brewery: ready-made cases, a mixed case and subscription, the six beers in full with a comparison table, limited releases, delivery and stockists.
 * Categories: pumpmedya-sites
 * Keywords: brewery, shop, cases, subscription, delivery
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_pint_rows = '';
foreach ( pumppress_sites_pint_beers() as $pumppress_sites_pint_beer ) {
	$pumppress_sites_pint_rows .= '<tr><th scope="row"><mark style="background-color:transparent" class="has-inline-color has-' . $pumppress_sites_pint_beer['can'] . '-color">■</mark> ' . pumppress_sites_text( $pumppress_sites_pint_beer['name'] ) . '</th>'
		. '<td>' . pumppress_sites_text( $pumppress_sites_pint_beer['style'] ) . '</td>'
		. '<td>' . pumppress_sites_text( $pumppress_sites_pint_beer['abv'] ) . '</td>'
		. '<td>' . pumppress_sites_text( $pumppress_sites_pint_beer['ibu'] ) . '</td>'
		. '<td>' . pumppress_sites_text( $pumppress_sites_pint_beer['hops'] ) . '</td>'
		. '<td>' . pumppress_sites_text( $pumppress_sites_pint_beer['price'] ) . '</td></tr>';
}

$pumppress_sites_pint_spec = '<!-- wp:table {"hasFixedLayout":false,"className":"pint-spec"} -->' . "\n"
	. '<figure class="wp-block-table pint-spec"><table><thead><tr>'
	. '<th scope="col">' . pumppress_sites_text( __( 'Beer', 'pumpmedya-sites' ) ) . '</th>'
	. '<th scope="col">' . pumppress_sites_text( __( 'Style', 'pumpmedya-sites' ) ) . '</th>'
	. '<th scope="col">' . pumppress_sites_text( __( 'ABV', 'pumpmedya-sites' ) ) . '</th>'
	. '<th scope="col">' . pumppress_sites_text( __( 'IBU', 'pumpmedya-sites' ) ) . '</th>'
	. '<th scope="col">' . pumppress_sites_text( __( 'Hops', 'pumpmedya-sites' ) ) . '</th>'
	. '<th scope="col">' . pumppress_sites_text( __( 'Per can', 'pumpmedya-sites' ) ) . '</th>'
	. '</tr></thead><tbody>' . $pumppress_sites_pint_rows . '</tbody></table>'
	. '<figcaption class="wp-element-caption">' . pumppress_sites_text( __( 'Everything on one line, for the people who want it that way.', 'pumpmedya-sites' ) ) . '</figcaption></figure>'
	. "\n<!-- /wp:table -->";

$pumppress_sites_pint_specials = array();
foreach (
	array(
		array( __( 'Gorge Bridge Barley Wine', 'pumpmedya-sites' ), __( 'Barley wine, 9.2%', 'pumpmedya-sites' ), __( 'Aged nine months in Shropshire cider casks. Four hundred and eighty bottles, each one numbered. Taproom and online only.', 'pumpmedya-sites' ), __( '£12.50 a 375 ml bottle', 'pumpmedya-sites' ) ),
		array( __( 'Winter Porter', 'pumpmedya-sites' ), __( 'Porter, 5.4%', 'pumpmedya-sites' ), __( 'On cask from the first week of November until it runs out. Never kegged, never canned, never repeated exactly.', 'pumpmedya-sites' ), __( '£4.60 a pint in the tap', 'pumpmedya-sites' ) ),
	) as $pumppress_sites_pint_special
) {
	$pumppress_sites_pint_specials[] = pumppress_sites_pint_group(
		pumppress_sites_join(
			array(
				pumppress_sites_heading( $pumppress_sites_pint_special[0], 3 ),
				pumppress_sites_pint_p(
					pumppress_sites_text( $pumppress_sites_pint_special[1] ),
					array(
						'color'  => 'subtle',
						'px'     => '12px',
						'weight' => '700',
						'ls'     => '0.12em',
						'upper'  => true,
					)
				),
				pumppress_sites_pint_p( pumppress_sites_text( $pumppress_sites_pint_special[2] ), array( 'color' => 'muted', 'size' => 'small' ) ),
				pumppress_sites_pint_p( pumppress_sites_text( $pumppress_sites_pint_special[3] ), array( 'weight' => '700' ) ),
			)
		),
		array(
			'bg'     => 'sand',
			'border' => array( 'all' => array( '3px', 'dashed', 'accent-deep' ) ),
			'pad'    => array(
				'top'    => '24px',
				'right'  => '24px',
				'bottom' => '24px',
				'left'   => '24px',
			),
			'gap'    => '10px',
		)
	);
}

$pumppress_sites_pint_delivery = array(
	__( 'DPD next day, with a one hour delivery window. Orders placed by 11:00 on Monday or Wednesday go out the same day.', 'pumpmedya-sites' ),
	__( 'Free over £50, otherwise £4.95. Subscriptions never pay postage.', 'pumpmedya-sites' ),
	__( 'Someone over 18 has to sign for the box. We cannot leave beer with a neighbour or in a safe place.', 'pumpmedya-sites' ),
	__( 'Collection from the taproom is free and ready within two opening hours.', 'pumpmedya-sites' ),
);

$pumppress_sites_pint_blocks = array(
	pumppress_sites_pint_page_header(
		__( 'Shop', 'pumpmedya-sites' ),
		pumppress_sites_pint_title_html( __( 'Beer, by the case,', 'pumpmedya-sites' ), __( 'from the tank it was brewed in.', 'pumpmedya-sites' ) ),
		__( 'Ready-made cases, a mixed case you build yourself, or a subscription that saves you 10 per cent. Free delivery over £50. Orders placed by 11:00 on Monday or Wednesday go out the same day.', 'pumpmedya-sites' )
	),

	// Ready-made cases.
	pumppress_sites_pint_section(
		pumppress_sites_join(
			array(
				pumppress_sites_pint_head(
					__( 'Ready-made cases', 'pumpmedya-sites' ),
					__( 'Three boxes that cover most people.', 'pumpmedya-sites' ),
					pumppress_sites_pint_note( array( __( 'All cases are 440 ml cans.', 'pumpmedya-sites' ), __( 'Cans in every box were filled in the last six weeks.', 'pumpmedya-sites' ) ) )
				),
				pumppress_sites_pint_packs(),
				pumppress_sites_pint_p( pumppress_sites_text( __( 'Prices from £3.50 to £2.58 a can depending on the box.', 'pumpmedya-sites' ) ), array( 'color' => 'subtle', 'px' => '13px' ) ),
			)
		),
		'surface'
	),

	// Build your own.
	pumppress_sites_pint_section(
		pumppress_sites_pint_split(
			pumppress_sites_join(
				array(
					pumppress_sites_pint_intro(
						__( 'Build your own', 'pumpmedya-sites' ),
						__( 'Any mix. Twelve or twenty four.', 'pumpmedya-sites' ),
						__( 'The subscription repeats every four weeks with 10 per cent off and no postage.', 'pumpmedya-sites' )
					),
					pumppress_sites_pint_list( pumppress_sites_pint_perks() ),
				)
			),
			pumppress_sites_pint_builder()
		)
	),

	// The range in full.
	pumppress_sites_pint_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'The range in full', 'pumpmedya-sites' ), 'accent-deep' ),
				pumppress_sites_heading( __( 'Six core beers, brewed all year.', 'pumpmedya-sites' ) ),
				pumppress_sites_pint_range( true ),
				pumppress_sites_pint_group( $pumppress_sites_pint_spec, array( 'margin' => 'var:preset|spacing|50' ) ),
			)
		),
		'surface'
	),

	// Limited releases.
	pumppress_sites_pint_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Limited releases', 'pumpmedya-sites' ), 'accent-deep' ),
				pumppress_sites_heading( __( 'Brewed once, and then gone.', 'pumpmedya-sites' ) ),
				pumppress_sites_grid( implode( "\n\n", $pumppress_sites_pint_specials ), 2, '20rem', '50', '20px' ),
			)
		)
	),

	// Delivery and stockists.
	pumppress_sites_pint_section(
		pumppress_sites_pint_split(
			pumppress_sites_join(
				array(
					pumppress_sites_eyebrow( __( 'Delivery', 'pumpmedya-sites' ), 'accent-deep' ),
					pumppress_sites_heading( __( 'How the box gets to you.', 'pumpmedya-sites' ) ),
					pumppress_sites_pint_list( $pumppress_sites_pint_delivery ),
				)
			),
			pumppress_sites_pint_stockist_card( 1 )
		),
		'',
		true
	),

	pumppress_sites_pint_band( __( 'Not sure where to start? Take the Core Twelve.', 'pumpmedya-sites' ), __( 'Ask us anything', 'pumpmedya-sites' ), pumppress_sites_pint_url( 'contact' ) ),
);

return pumppress_sites_join( $pumppress_sites_pint_blocks );
