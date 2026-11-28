<?php
/**
 * Title: Pint taproom
 * Description: Taproom page of a craft brewery: opening hours, the events diary, three tours with what they include, how to book a place and picture cards of the taproom.
 * Categories: pumpmedya-sites
 * Keywords: brewery, taproom, tours, events, gallery
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_pint_tours = array();
foreach (
	array(
		array(
			__( 'Brewery tour and tasting', 'pumpmedya-sites' ),
			__( '£22 a head', 'pumpmedya-sites' ),
			__( '90 minutes', 'pumpmedya-sites' ),
			__( 'Saturdays at 12:00 and 15:00', 'pumpmedya-sites' ),
			array(
				__( 'A walk of the brewhouse, cold store and canning line', 'pumpmedya-sites' ),
				__( 'Four third-pint tastings, poured by whoever brewed them', 'pumpmedya-sites' ),
				__( 'A lined half-pint glass to take home', 'pumpmedya-sites' ),
				__( 'Ten per cent off anything you buy on the day', 'pumpmedya-sites' ),
			),
		),
		array(
			__( 'Tour, tasting and pizza', 'pumpmedya-sites' ),
			__( '£34 a head', 'pumpmedya-sites' ),
			__( '2 hours 30 minutes', 'pumpmedya-sites' ),
			__( 'Fridays at 18:00', 'pumpmedya-sites' ),
			array(
				__( 'Everything in the standard tour', 'pumpmedya-sites' ),
				__( 'A twelve inch pizza from the taproom oven', 'pumpmedya-sites' ),
				__( 'A pint of whatever you liked best on the tour', 'pumpmedya-sites' ),
				__( 'Your table held for an hour afterwards', 'pumpmedya-sites' ),
			),
		),
		array(
			__( 'Private hire of the tap', 'pumpmedya-sites' ),
			__( 'From £480', 'pumpmedya-sites' ),
			__( 'From three hours', 'pumpmedya-sites' ),
			__( 'Monday and Tuesday, or Sunday evening', 'pumpmedya-sites' ),
			array(
				__( 'Exclusive use of the taproom and the yard', 'pumpmedya-sites' ),
				__( 'Up to sixty standing, thirty four seated', 'pumpmedya-sites' ),
				__( 'Bar tab or pay as you go, your choice', 'pumpmedya-sites' ),
				__( 'Pizza oven fired, and a hop-picking table in September', 'pumpmedya-sites' ),
			),
		),
	) as $pumppress_sites_pint_tour
) {
	/* translators: 1: length of the tour, 2: when it runs. */
	$pumppress_sites_pint_when = sprintf( __( '%1$s · %2$s', 'pumpmedya-sites' ), $pumppress_sites_pint_tour[2], $pumppress_sites_pint_tour[3] );

	$pumppress_sites_pint_tours[] = pumppress_sites_pint_group(
		pumppress_sites_join(
			array(
				pumppress_sites_heading( $pumppress_sites_pint_tour[0], 3 ),
				pumppress_sites_pint_p( pumppress_sites_text( $pumppress_sites_pint_tour[1] ), array( 'px' => '34px', 'lh' => '1', 'display' => true ) ),
				pumppress_sites_pint_p(
					pumppress_sites_text( $pumppress_sites_pint_when ),
					array(
						'color'  => 'subtle',
						'px'     => '12px',
						'weight' => '700',
						'ls'     => '0.12em',
						'upper'  => true,
					)
				),
				pumppress_sites_pint_list( $pumppress_sites_pint_tour[4], 'pint-ticks', 'muted' ),
			)
		),
		array(
			'bg'     => 'surface',
			'border' => array( 'all' => array( '3px', 'solid', 'contrast' ) ),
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

/* translators: %s: phone number. */
$pumppress_sites_pint_call = sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_pint_phone() );

$pumppress_sites_pint_booking = pumppress_sites_pint_group(
	pumppress_sites_join(
		array(
			pumppress_sites_heading( __( 'Request these places', 'pumpmedya-sites' ), 3 ),
			pumppress_sites_pint_p( pumppress_sites_text( __( 'Everyone on a tour has to be 18 or over.', 'pumpmedya-sites' ) ), array( 'color' => 'muted', 'size' => 'small' ) ),
			pumppress_sites_buttons(
				array(
					pumppress_sites_pint_button( $pumppress_sites_pint_call, pumppress_sites_pint_phone_href() ),
					pumppress_sites_pint_button( __( 'Email the taproom', 'pumpmedya-sites' ), 'mailto:' . pumppress_sites_pint_email(), 'line' ),
				),
				'30'
			),
		)
	),
	array(
		'bg'     => 'surface',
		'border' => array( 'all' => array( '3px', 'solid', 'contrast' ) ),
		'pad'    => array(
			'top'    => '26px',
			'right'  => '24px',
			'bottom' => '26px',
			'left'   => '24px',
		),
		'gap'    => '14px',
	)
);

$pumppress_sites_pint_gallery = array();
foreach (
	array(
		array( __( 'Coalport Pale, poured properly', 'pumpmedya-sites' ), 'gallery-pour.svg' ),
		array( __( 'Friday night on the long table', 'pumpmedya-sites' ), 'gallery-table.svg' ),
		array( __( 'A tasting flight in the tap', 'pumpmedya-sites' ), 'gallery-flight.svg' ),
		array( __( 'The bar, half an hour before opening', 'pumpmedya-sites' ), 'gallery-bar.svg' ),
		array( __( 'Pizza and pints, Saturday lunch', 'pumpmedya-sites' ), 'gallery-pizza.svg' ),
		array( __( 'The bottle shop wall', 'pumpmedya-sites' ), 'gallery-bottles.svg' ),
	) as $pumppress_sites_pint_photo
) {
	$pumppress_sites_pint_gallery[] = pumppress_sites_pint_group(
		pumppress_sites_pint_image( $pumppress_sites_pint_photo[1], $pumppress_sites_pint_photo[0] ) . "\n\n"
		. pumppress_sites_pint_group(
			pumppress_sites_pint_p(
				pumppress_sites_text( $pumppress_sites_pint_photo[0] ),
				array(
					'color'  => 'base',
					'px'     => '12px',
					'weight' => '700',
					'ls'     => '0.12em',
					'upper'  => true,
				)
			),
			array(
				'bg'    => 'contrast',
				'color' => 'base',
				'pad'   => array(
					'top'    => '12px',
					'right'  => '14px',
					'bottom' => '12px',
					'left'   => '14px',
				),
			)
		),
		array(
			'class'  => 'pint-gal',
			'bg'     => 'contrast',
			'border' => array( 'all' => array( '3px', 'solid', 'contrast' ) ),
			'gap'    => '0',
		)
	);
}

$pumppress_sites_pint_blocks = array(
	pumppress_sites_pint_page_header(
		__( 'The taproom', 'pumpmedya-sites' ),
		pumppress_sites_pint_title_html( __( 'Ten steps from the tank', 'pumpmedya-sites' ), __( 'to your glass.', 'pumpmedya-sites' ) ),
		__( 'Sixteen lines, four of them cask, poured in the same building the beer was brewed in. Pizza on Friday and Saturday, dogs welcome, no table service and no bookings for fewer than eight.', 'pumpmedya-sites' )
	),

	// Hours and diary.
	pumppress_sites_pint_section(
		pumppress_sites_columns(
			pumppress_sites_pint_hours_card(
				__( 'Opening hours', 'pumpmedya-sites' ),
				pumppress_sites_text( __( 'The Tap, Coalport Road, Telford TF8 7HT', 'pumpmedya-sites' ) ) . '<br>' . pumppress_sites_text( __( 'Twelve minutes on foot from Coalport station car park. Two accessible spaces in the yard.', 'pumpmedya-sites' ) ) . '<br><a href="' . esc_url( pumppress_sites_pint_phone_href() ) . '">' . pumppress_sites_text( pumppress_sites_pint_phone() ) . '</a>'
			),
			pumppress_sites_join(
				array(
					pumppress_sites_eyebrow( __( 'What is on', 'pumpmedya-sites' ), 'accent-deep' ),
					pumppress_sites_heading( __( 'The diary for the next few weeks.', 'pumpmedya-sites' ) ),
					pumppress_sites_pint_group( pumppress_sites_pint_events_list( 5 ), array( 'margin' => 'var:preset|spacing|50' ) ),
				)
			),
			'30%'
		),
	),

	// Tours.
	pumppress_sites_pint_section(
		pumppress_sites_join(
			array(
				pumppress_sites_pint_head(
					__( 'Tours', 'pumpmedya-sites' ),
					__( 'Ninety minutes, and you can touch the tanks.', 'pumpmedya-sites' ),
					pumppress_sites_pint_note( array( __( 'Everyone on a tour has to be 18 or over.', 'pumpmedya-sites' ), __( 'Maximum sixteen people, so they do sell out.', 'pumpmedya-sites' ) ) )
				),
				pumppress_sites_grid( implode( "\n\n", $pumppress_sites_pint_tours ), 3, '18rem', '50', '20px' ),
				pumppress_sites_pint_group(
					pumppress_sites_pint_split(
						pumppress_sites_join(
							array(
								pumppress_sites_pint_intro(
									__( 'Book a place', 'pumpmedya-sites' ),
									__( 'Tell us when, and how many.', 'pumpmedya-sites' ),
									__( 'Priya confirms by email within a working day and takes payment on the day, in the tap. If you need to move it, give us 48 hours and it costs nothing.', 'pumpmedya-sites' )
								),
								pumppress_sites_paragraph( pumppress_sites_text( __( 'Private hire runs on Mondays, Tuesdays and Sunday evenings, when the tap is otherwise shut. Sixty standing, thirty four seated, and the pizza oven fired if you want it.', 'pumpmedya-sites' ) ), 'muted', 'medium' ),
							)
						),
						$pumppress_sites_pint_booking
					),
					array( 'margin' => 'var:preset|spacing|60' )
				),
			)
		),
		'surface'
	),

	// The place.
	pumppress_sites_pint_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'The place', 'pumpmedya-sites' ), 'accent-deep' ),
				pumppress_sites_heading( __( 'Brewhouse, bar, and the yard out the back.', 'pumpmedya-sites' ) ),
				pumppress_sites_grid( implode( "\n\n", $pumppress_sites_pint_gallery ), 3, '16rem', '50', '16px' ),
			)
		)
	),

	pumppress_sites_pint_band( __( 'Cannot get here? Have it sent instead.', 'pumpmedya-sites' ), __( 'Shop the range', 'pumpmedya-sites' ), pumppress_sites_pint_url( 'shop' ) ),
);

return pumppress_sites_join( $pumppress_sites_pint_blocks );
