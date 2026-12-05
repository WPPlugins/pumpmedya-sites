<?php
/**
 * Title: GreenLight instructors
 * Description: Instructors and cars page of a driving school: instructor cards with their cars and areas, the cars, and the local test centres.
 * Categories: pumpmedya-sites
 * Keywords: driving instructors, learner cars, test centres
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_wheels_blocks = array(
	pumppress_sites_wheels_page_header(
		__( 'Instructors and cars', 'pumpmedya-sites' ),
		__( 'The people in the passenger seat.', 'pumpmedya-sites' ),
		__( 'Five of our 14 instructors are below, with the area they cover and the car you would be learning in. Ask for one by name and we will fit you around their diary rather than the other way round.', 'pumpmedya-sites' )
	),

	// Instructors.
	pumppress_sites_section( pumppress_sites_wheels_people( 5, true ) ),

	// The cars.
	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_wheels_image( 'fleet.svg', __( 'A GreenLight dual-control learner car', 'pumpmedya-sites' ), '4/3', '18px' ),
			pumppress_sites_join(
				array(
					pumppress_sites_wheels_intro(
						__( 'The cars', 'pumpmedya-sites' ),
						__( 'Small, light, and replaced every three years.', 'pumpmedya-sites' ),
						__( 'Corsas, Fiestas, Yarises, Golfs and a MINI. All fitted with dual controls, all on business insurance that covers you from your first lesson, all valeted on a Sunday.', 'pumpmedya-sites' )
					),
					pumppress_sites_wheels_ticks(
						array(
							__( 'Reversing camera switched off until you can do it without one', 'pumpmedya-sites' ),
							__( 'Air conditioning that works, which matters more than you think in August', 'pumpmedya-sites' ),
							__( 'Automatic learners get the Yaris or a second Corsa, never a swap mid-course', 'pumpmedya-sites' ),
						)
					),
				)
			),
			'50%',
			'center'
		),
		'',
		true,
		'',
		false
	),

	// Test centres.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_wheels_intro(
					__( 'Test centres', 'pumpmedya-sites' ),
					__( 'Where we put learners in, and what to expect.', 'pumpmedya-sites' ),
					__( 'Waiting times move week to week. We check all four when you are close to ready and take the earliest date that suits your instructor.', 'pumpmedya-sites' )
				),
				pumppress_sites_wheels_centres_table(),
			)
		),
		'surface'
	),

	pumppress_sites_wheels_cta(
		__( 'Pick your instructor, then pick a slot.', 'pumpmedya-sites' ),
		__( 'Tell us who you would like and which evenings work. We will confirm within two hours.', 'pumpmedya-sites' ),
		__( 'Request an instructor', 'pumpmedya-sites' )
	),
);

echo pumppress_sites_join( $pumppress_sites_wheels_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts in includes/sections.php.
