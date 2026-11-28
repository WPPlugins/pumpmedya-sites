<?php
/**
 * Title: Ridgeway Homes home
 * Description: Front page of a house builder: hero with the development facts, plot availability, house types, specification, location and travel times, ways to move, the journey to keys, past developments and reviews.
 * Categories: pumpmedya-sites
 * Keywords: house builder, new homes, plots, availability, specification
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

/* translators: %s: number of plots. */
$pumppress_sites_mortar_tag = sprintf( __( 'Now selling · %s plots left', 'pumpmedya-sites' ), '9' );

$pumppress_sites_mortar_hero_text = pumppress_sites_join(
	array(
		pumppress_sites_pill( $pumppress_sites_mortar_tag, 'green', 'base' ),
		pumppress_sites_eyebrow( __( 'Wheatley, Oxfordshire', 'pumpmedya-sites' ) ),
		pumppress_sites_mortar_h( pumppress_sites_text( __( 'Sixty eight houses at Wheatley Rise,', 'pumpmedya-sites' ) ) . ' ' . pumppress_sites_mortar_em( __( 'built to be lived in.', 'pumpmedya-sites' ) ), 1 ),
		pumppress_sites_lead( __( 'Freehold homes from £335,000 around two greens and a walled orchard, heated by air source pumps and tested to an air tightness of 3.0. Built in Oxfordshire since 1986.', 'pumpmedya-sites' ) ),
		pumppress_sites_mortar_buttons(
			array(
				pumppress_sites_mortar_button( __( 'Register your interest', 'pumpmedya-sites' ), pumppress_sites_mortar_url( 'contact' ) ),
				pumppress_sites_mortar_button( __( 'See the house types', 'pumpmedya-sites' ), pumppress_sites_mortar_url( 'the-homes' ), 'line' ),
			),
			'40',
			true
		),
		pumppress_sites_mortar_box(
			pumppress_sites_join(
				array(
					pumppress_sites_mortar_figure( '£335,000', __( 'Two bedroom, from', 'pumpmedya-sites' ), '26px', 'green', false ),
					pumppress_sites_mortar_figure( '£895,000', __( 'Five bedroom, from', 'pumpmedya-sites' ), '26px', 'green', false ),
					pumppress_sites_mortar_figure( '4.8', __( '96 buyer reviews', 'pumpmedya-sites' ), '26px', 'green', false ),
				)
			),
			array(
				'border'     => array(
					'side'  => 'top',
					'color' => 'line',
					'width' => '1px',
				),
				'margin_top' => 'var:preset|spacing|50',
				'pad'        => array( 'top' => '18px' ),
				'gap'        => '28px',
				'layout'     => pumppress_sites_mortar_flex(),
			)
		),
	)
);

$pumppress_sites_mortar_facts = array();
foreach (
	array(
		array( '68', __( 'Homes', 'pumpmedya-sites' ) ),
		array( __( 'Freehold', 'pumpmedya-sites' ), __( 'Tenure', 'pumpmedya-sites' ) ),
		array( 'EPC A', __( 'Predicted', 'pumpmedya-sites' ) ),
		array( __( 'Mar 2027', 'pumpmedya-sites' ), __( 'First keys', 'pumpmedya-sites' ) ),
	) as $pumppress_sites_mortar_fact
) {
	$pumppress_sites_mortar_facts[] = pumppress_sites_mortar_box(
		pumppress_sites_mortar_figure( $pumppress_sites_mortar_fact[0], $pumppress_sites_mortar_fact[1] ),
		array(
			'bg'  => 'base',
			'pad' => array(
				'top'    => '14px',
				'right'  => '16px',
				'bottom' => '14px',
				'left'   => '16px',
			),
		)
	);
}

$pumppress_sites_mortar_hero_figure = pumppress_sites_mortar_box(
	pumppress_sites_mortar_image( 'hero.svg', __( 'A completed home on the first phase at Wheatley Rise', 'pumpmedya-sites' ), '3/2', '3px' )
	. "\n\n"
	. pumppress_sites_mortar_box(
		pumppress_sites_grid( implode( "\n\n", $pumppress_sites_mortar_facts ), 4, '8rem', '', '1px' ),
		array(
			'class'      => 'mortar-facts',
			'bg'         => 'line',
			'margin_top' => '0',
			'gap'        => '0',
		)
	),
	array( 'gap' => '0' )
);

$pumppress_sites_mortar_schools = array();
foreach (
	array(
		array( __( 'Wheatley Primary School', 'pumpmedya-sites' ), __( 'Ofsted Good · 0.6 miles', 'pumpmedya-sites' ) ),
		array( __( 'Wheatley Park School', 'pumpmedya-sites' ), __( 'Ofsted Good · 0.9 miles', 'pumpmedya-sites' ) ),
		array( __( 'Oxford independent schools', 'pumpmedya-sites' ), __( 'Independent · 20 min by car', 'pumpmedya-sites' ) ),
	) as $pumppress_sites_mortar_school
) {
	$pumppress_sites_mortar_schools[] = pumppress_sites_mortar_box(
		pumppress_sites_mortar_p( pumppress_sites_text( $pumppress_sites_mortar_school[0] ), array( 'px' => '16px', 'weight' => '700' ) )
		. "\n\n"
		. pumppress_sites_mortar_p( pumppress_sites_text( $pumppress_sites_mortar_school[1] ), array( 'color' => 'subtle', 'px' => '13px' ) ),
		array(
			'border' => array(
				'side'  => 'left',
				'color' => 'stone',
				'width' => '2px',
			),
			'pad'    => array( 'left' => '18px' ),
			'gap'    => '2px',
		)
	);
}

$pumppress_sites_mortar_reviews = array();
foreach (
	array(
		array( __( 'The site manager gave us his mobile number on the day we reserved and answered it every time. Our snag list was eleven items and all of them were done in the first fortnight.', 'pumpmedya-sites' ), __( 'Claire and Tom H., Millers Yard, Chinnor', 'pumpmedya-sites' ) ),
		array( __( 'We came from a Victorian terrace and expected the heating bills to be a shock. The first winter came to £61 a month on the heat pump tariff.', 'pumpmedya-sites' ), __( 'Raymond A., The Nurseries, Kidlington', 'pumpmedya-sites' ) ),
		array( __( 'They let us change the kitchen layout at first fix and charged us the difference in materials, nothing more. That told us everything.', 'pumpmedya-sites' ), __( 'Priya S., Bakers Furlong, Faringdon', 'pumpmedya-sites' ) ),
	) as $pumppress_sites_mortar_review
) {
	$pumppress_sites_mortar_reviews[] = pumppress_sites_mortar_box(
		pumppress_sites_join(
			array(
				pumppress_sites_mortar_p( '★★★★★', array( 'color' => 'accent', 'px' => '15px', 'ls' => '3px' ) ),
				pumppress_sites_mortar_p(
					pumppress_sites_text( $pumppress_sites_mortar_review[0] ),
					array(
						'font'   => 'display',
						'px'     => '19px',
						'weight' => '500',
						'lh'     => '1.5',
					)
				),
				pumppress_sites_mortar_p( pumppress_sites_text( $pumppress_sites_mortar_review[1] ), array( 'color' => 'subtle', 'px' => '13px' ) ),
			)
		),
		array(
			'border' => array( 'radius' => '3px' ),
			'bg'     => 'surface',
			'pad'    => array(
				'top'    => '28px',
				'right'  => '28px',
				'bottom' => '26px',
				'left'   => '28px',
			),
			'gap'    => '14px',
		)
	);
}

/* translators: 1: rating, 2: number of reviews. */
$pumppress_sites_mortar_rating = sprintf( __( '%1$s out of 5 across %2$s reviews.', 'pumpmedya-sites' ), '4.8', '96' );

$pumppress_sites_mortar_blocks = array(
	// Hero: cream field, the copy on the left, the photograph and the facts on the right.
	'<!-- wp:group {"align":"full","style":{"border":{"bottom":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull has-surface-background-color has-background" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-style:solid;border-bottom-width:1px;margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">'
		. pumppress_sites_columns( $pumppress_sites_mortar_hero_text, $pumppress_sites_mortar_hero_figure, '52%' )
		. "</div>\n<!-- /wp:group -->",

	// Availability.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_mortar_section_head( __( 'Availability', 'pumpmedya-sites' ), __( 'Nine plots available today.', 'pumpmedya-sites' ), __( 'Ask about a plot', 'pumpmedya-sites' ), pumppress_sites_mortar_url( 'contact' ) ),
				pumppress_sites_mortar_plot_table(),
			)
		),
		'',
		false,
		'availability'
	),

	// House types.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_mortar_section_head( __( 'The homes', 'pumpmedya-sites' ), __( 'Six house types, all detached or semi except the terrace.', 'pumpmedya-sites' ), __( 'Plans and room sizes', 'pumpmedya-sites' ), pumppress_sites_mortar_url( 'the-homes' ) ),
				pumppress_sites_mortar_type_cards( 3 ),
			)
		),
		'surface'
	),

	// Specification.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro(
					__( 'Specification', 'pumpmedya-sites' ),
					__( 'What is included, written down before you reserve.', 'pumpmedya-sites' ),
					__( 'The list below is the contract specification, not a mood board. Anything you want changed is chosen with our interiors manager while the plot is at first fix.', 'pumpmedya-sites' )
				),
				pumppress_sites_mortar_spec_sheet(),
			)
		),
		'',
		false,
		'specification'
	),

	// Location and travel.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_columns(
					pumppress_sites_mortar_box(
						pumppress_sites_mortar_image( 'aerial.svg', __( 'Farmland on the southern edge of Wheatley at sunset', 'pumpmedya-sites' ), '4/3', '3px' )
						. "\n\n"
						. pumppress_sites_mortar_p( pumppress_sites_text( __( 'Wheatley Rise · OX33 1YB', 'pumpmedya-sites' ) ), array( 'class' => 'mortar-pin' ) ),
						array(
							'class' => 'mortar-loc-map',
							'gap'   => '0',
						)
					),
					pumppress_sites_join(
						array(
							pumppress_sites_eyebrow( __( 'Getting about', 'pumpmedya-sites' ) ),
							pumppress_sites_heading( __( 'Twenty two minutes from Oxford, thirty eight from Marylebone.', 'pumpmedya-sites' ) ),
							pumppress_sites_mortar_travel_table(),
						)
					),
					'50%'
				),
				pumppress_sites_grid( implode( "\n\n", $pumppress_sites_mortar_schools ), 3, '14rem', '50', 'var:preset|spacing|50' ),
			)
		),
		'surface',
		false,
		'location'
	),

	// Ways to make the move easier.
	pumppress_sites_mortar_green_section(
		pumppress_sites_join(
			array(
				pumppress_sites_mortar_dark_intro(
					__( 'Ways to make the move easier', 'pumpmedya-sites' ),
					__( 'Four schemes running at Wheatley Rise.', 'pumpmedya-sites' ),
					__( 'All four are on the price list in writing. Ask Sofia which of them your plot qualifies for before you reserve.', 'pumpmedya-sites' )
				),
				pumppress_sites_mortar_box( pumppress_sites_mortar_incentives(), array( 'class' => 'mortar-incent' ) ),
			)
		)
	),

	// Journey.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro( __( 'From first visit to keys', 'pumpmedya-sites' ), __( 'Six steps, and you know the date at every one.', 'pumpmedya-sites' ) ),
				pumppress_sites_mortar_steps(),
			)
		)
	),

	// Past developments.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_mortar_section_head( __( 'Finished and lived in', 'pumpmedya-sites' ), __( 'Four developments before this one.', 'pumpmedya-sites' ), __( 'Our forty years', 'pumpmedya-sites' ), pumppress_sites_mortar_url( 'about' ) ),
				pumppress_sites_mortar_past(),
			)
		),
		'surface'
	),

	// Reviews.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Buyers', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( $pumppress_sites_mortar_rating ),
				pumppress_sites_grid( implode( "\n\n", $pumppress_sites_mortar_reviews ), 3, '16rem', '50', 'var:preset|spacing|50' ),
			)
		)
	),

	pumppress_sites_mortar_register_band(
		__( 'Come and walk the site.', 'pumpmedya-sites' ),
		__( 'The sales suite is open Thursday to Monday, 10:00 to 17:00, on the London Road at OX33 1YB. No appointment, and boots are provided.', 'pumpmedya-sites' )
	),
);

return pumppress_sites_join( $pumppress_sites_mortar_blocks );
