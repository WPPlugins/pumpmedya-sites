<?php
/**
 * Title: The Aldwick the hotel
 * Description: About page of a boutique seafront hotel: the restoration, how the house is run, house notes, the people and the energy work.
 * Categories: pumpmedya-sites
 * Keywords: hotel, about, team, history, sustainability
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_suite_blocks = array(
	pumppress_sites_suite_page_header(
		__( 'The hotel', 'pumpmedya-sites' ),
		__( 'Built in 1824. Put back together in 2014.', 'pumpmedya-sites' ),
		__( 'Numbers 14 and 16 Regency Square were a pair of bedsit houses when Michael bought them. It took two years, one structural engineer and a long argument with the conservation officer to make them one hotel again.', 'pumpmedya-sites' )
	),

	// What we kept.
	pumppress_sites_section(
		pumppress_sites_suite_stack(
			pumppress_sites_columns(
				pumppress_sites_suite_image( 'the-house.svg', __( 'The front of the house on Regency Square', 'pumpmedya-sites' ), '4/5' ),
				pumppress_sites_join(
					array(
						pumppress_sites_suite_intro(
							__( 'What we kept', 'pumpmedya-sites' ),
							__( 'Everything original that could be saved, and nothing that could not.', 'pumpmedya-sites' ),
							__( 'The sash windows were repaired frame by frame rather than swapped for units, so the rooms still have the glass that has looked at that water for two hundred years. Behind them sits secondary glazing, which is the compromise that lets you sleep. The staircase, the plaster cornices and the basement vaults are original. The wiring, the plumbing, the lift and the insulation are not.', 'pumpmedya-sites' )
						),
						pumppress_sites_suite_figures(
							array(
								array( '18', __( 'rooms, no two the same', 'pumpmedya-sites' ) ),
								array( '21', __( 'people on the payroll, all on contracts', 'pumpmedya-sites' ) ),
								array( __( '62%', 'pumpmedya-sites' ), __( 'of bookings come direct', 'pumpmedya-sites' ) ),
							)
						),
					)
				),
				'47%',
				'center'
			),
			'0',
			'suite-split'
		)
	),

	// How we run it.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_suite_head(
					__( 'How we run it', 'pumpmedya-sites' ),
					esc_html__( 'An owner on the floor, and a rate card with nothing hidden in it.', 'pumpmedya-sites' ),
					__( 'No resort fee, no charge for the spa, no charge for the cot, no service charge added at the end. If it is going to cost you money it is written down before you book. Breakfast is cooked by the same kitchen that cooks dinner, and the tips go to the people who earned them, in full, on the payslip.', 'pumpmedya-sites' )
				),
				pumppress_sites_suite_notes(),
			)
		),
		'surface'
	),

	// The people.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_suite_head( __( 'The people', 'pumpmedya-sites' ), esc_html__( 'Four of the twenty one you are most likely to meet.', 'pumpmedya-sites' ) ),
				pumppress_sites_suite_team(),
				pumppress_sites_suite_badges(),
			)
		)
	),

	// The next bit.
	pumppress_sites_section(
		pumppress_sites_suite_stack(
			pumppress_sites_columns(
				pumppress_sites_suite_image( 'the-hall.svg', __( 'The hall and staircase, restored in 2016', 'pumpmedya-sites' ), '4/5' ),
				pumppress_sites_join(
					array(
						pumppress_sites_suite_intro(
							__( 'The next bit', 'pumpmedya-sites' ),
							__( 'What we are doing about the things a Georgian house is bad at.', 'pumpmedya-sites' ),
							__( 'Old buildings leak heat. Since 2023 the roof and the basement have been insulated, the boilers replaced with two air source heat pumps, and the lighting swapped throughout. Energy use per room night is down thirty one per cent on 2022 and we publish the figure every January whether it moves the right way or not.', 'pumpmedya-sites' )
						),
						pumppress_sites_lead( __( 'Laundry is done on site rather than trucked to an industrial plant. Bathroom products come in refillable ceramic, not miniatures. The kitchen buys fish from the Newhaven day boats and vegetables from two farms on the Downs, which is less about a story and more about the fact that it turns up fresher.', 'pumpmedya-sites' ) ),
						pumppress_sites_suite_more( __( 'See the house', 'pumpmedya-sites' ), pumppress_sites_suite_url( 'gallery' ) ),
					)
				),
				'47%',
				'center'
			),
			'0',
			'suite-split'
		),
		'',
		true
	),

	pumppress_sites_suite_band( __( 'Come and look at it in person.', 'pumpmedya-sites' ), __( 'Reception will show you a room if one is free, any afternoon, without an appointment.', 'pumpmedya-sites' ) ),
);

echo pumppress_sites_join( $pumppress_sites_suite_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts in includes/sections.php.
