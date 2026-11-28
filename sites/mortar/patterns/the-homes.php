<?php
/**
 * Title: Ridgeway Homes the homes
 * Description: House types page of a house builder: six types with room sizes and prices, plot availability and a picture grid of the site.
 * Categories: pumpmedya-sites
 * Keywords: house builder, house types, plans, plots, gallery
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_mortar_plans = array();
foreach ( pumppress_sites_mortar_house_types() as $pumppress_sites_mortar_index => $pumppress_sites_mortar_type ) {
	/* translators: %s: house type name. */
	$pumppress_sites_mortar_ask = sprintf( __( 'Ask about %s', 'pumpmedya-sites' ), $pumppress_sites_mortar_type['name'] );

	$pumppress_sites_mortar_image = pumppress_sites_mortar_image( $pumppress_sites_mortar_type['slug'] . '.svg', $pumppress_sites_mortar_type['alt'], '4/3', '3px' );

	$pumppress_sites_mortar_text = pumppress_sites_join(
		array(
			pumppress_sites_mortar_p(
				pumppress_sites_text( $pumppress_sites_mortar_type['style'] ),
				array(
					'color'  => 'accent',
					'px'     => '12px',
					'upper'  => '1',
					'ls'     => '0.14em',
					'weight' => '700',
				)
			),
			pumppress_sites_mortar_h( pumppress_sites_text( $pumppress_sites_mortar_type['name'] ), 3, 'green', '30px' ),
			pumppress_sites_mortar_p( pumppress_sites_text( $pumppress_sites_mortar_type['blurb'] ), array( 'color' => 'muted' ) ),
			pumppress_sites_mortar_list( $pumppress_sites_mortar_type['rooms'], 'mortar-dash', 'muted', 'small' ),
			pumppress_sites_mortar_box(
				pumppress_sites_join(
					array(
						pumppress_sites_mortar_figure( pumppress_sites_mortar_money( $pumppress_sites_mortar_type['from'] ), __( 'From', 'pumpmedya-sites' ), '22px' ),
						pumppress_sites_mortar_figure( number_format( $pumppress_sites_mortar_type['sqft'] ), __( 'Sq ft', 'pumpmedya-sites' ), '22px' ),
						pumppress_sites_mortar_figure( (string) $pumppress_sites_mortar_type['beds'], __( 'Bedrooms', 'pumpmedya-sites' ), '22px' ),
						pumppress_sites_mortar_figure( (string) $pumppress_sites_mortar_type['baths'], __( 'Bath and en suite', 'pumpmedya-sites' ), '22px' ),
					)
				),
				array(
					'border'     => array(
						'side'  => 'top',
						'color' => 'line',
						'width' => '1px',
					),
					'pad'        => array( 'top' => '18px' ),
					'gap'        => '24px',
					'layout'     => pumppress_sites_mortar_flex(),
				)
			),
			pumppress_sites_mortar_buttons( array( pumppress_sites_mortar_button( $pumppress_sites_mortar_ask, pumppress_sites_mortar_url( 'contact' ), 'line' ) ), '40' ),
		)
	);

	$pumppress_sites_mortar_text = pumppress_sites_mortar_box( $pumppress_sites_mortar_text, array( 'gap' => '14px' ) );

	$pumppress_sites_mortar_columns = 0 === $pumppress_sites_mortar_index % 2
		? pumppress_sites_columns( $pumppress_sites_mortar_image, $pumppress_sites_mortar_text, '45%', 'center' )
		: pumppress_sites_columns( $pumppress_sites_mortar_text, $pumppress_sites_mortar_image, '55%', 'center' );

	$pumppress_sites_mortar_plans[] = pumppress_sites_mortar_box(
		$pumppress_sites_mortar_columns,
		array(
			'class'  => 'mortar-plan',
			'border' => array(
				'side'  => 'top',
				'color' => 'line',
				'width' => '1px',
			),
			'pad'    => array(
				'top'    => '44px',
				'bottom' => '44px',
			),
			'anchor' => $pumppress_sites_mortar_type['slug'],
		)
	);
}

$pumppress_sites_mortar_gallery = array();
foreach (
	array(
		array( 'hero.svg', __( 'The first phase from the London Road', 'pumpmedya-sites' ) ),
		array( 'setting-out.svg', __( 'Setting out plots 14 to 19 from the working drawings', 'pumpmedya-sites' ) ),
		array( 'nursery-beds.svg', __( 'Propagation beds from the nursery that stood here', 'pumpmedya-sites' ) ),
		array( 'wildflower.svg', __( 'The wildflower margin along the orchard wall', 'pumpmedya-sites' ) ),
		array( 'aerial.svg', __( 'The fields behind the Bledlow plots', 'pumpmedya-sites' ) ),
		array( 'interior.svg', __( 'A finished interior at Millers Yard, Chinnor', 'pumpmedya-sites' ) ),
	) as $pumppress_sites_mortar_photo
) {
	$pumppress_sites_mortar_gallery[] = pumppress_sites_mortar_box(
		pumppress_sites_mortar_image( $pumppress_sites_mortar_photo[0], $pumppress_sites_mortar_photo[1], '3/2', '3px' )
		. "\n\n"
		. pumppress_sites_mortar_p( pumppress_sites_text( $pumppress_sites_mortar_photo[1] ), array( 'class' => 'mortar-gal-cap' ) ),
		array(
			'class' => 'mortar-gal',
			'gap'   => '0',
		)
	);
}

/* translators: %s: phone number. */
$pumppress_sites_mortar_call = sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_mortar_phone() );

$pumppress_sites_mortar_blocks = array(
	pumppress_sites_mortar_page_header(
		__( 'House types', 'pumpmedya-sites' ),
		__( 'Six types, from a two bedroom terrace to a five bedroom detached.', 'pumpmedya-sites' ),
		__( 'Room sizes are taken from the working drawings and are accurate to the nearest 100mm. Photographs are of the same types finished at Millers Yard and Kidlington.', 'pumpmedya-sites' )
	),

	// The six types.
	pumppress_sites_section( implode( "\n\n", $pumppress_sites_mortar_plans ) ),

	// Availability.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_mortar_section_head( __( 'Availability', 'pumpmedya-sites' ), __( 'Which type is on which plot.', 'pumpmedya-sites' ), $pumppress_sites_mortar_call, pumppress_sites_mortar_phone_href() ),
				pumppress_sites_mortar_plot_table(),
			)
		),
		'surface'
	),

	// On site and finished.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro( __( 'On site and finished', 'pumpmedya-sites' ), __( 'Wheatley Rise as it stands, and the detail behind it.', 'pumpmedya-sites' ) ),
				pumppress_sites_grid( implode( "\n\n", $pumppress_sites_mortar_gallery ), 3, '16rem', '50', '16px' ),
			)
		)
	),

	pumppress_sites_mortar_band(
		__( 'See a finished one.', 'pumpmedya-sites' ),
		__( 'The show home is The Shotover on plot 11, open Thursday to Monday. We can also arrange a visit to a lived in Ridgeway home at Chinnor.', 'pumpmedya-sites' ),
		array( pumppress_sites_mortar_button( __( 'Book a visit', 'pumpmedya-sites' ), pumppress_sites_mortar_url( 'contact' ), 'stone' ) )
	),
);

return pumppress_sites_join( $pumppress_sites_mortar_blocks );
