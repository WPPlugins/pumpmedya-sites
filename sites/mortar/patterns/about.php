<?php
/**
 * Title: Ridgeway Homes about
 * Description: About page of a house builder: who we are, the numbers, how we work, the people, the history and recent schemes.
 * Categories: pumpmedya-sites
 * Keywords: house builder, about, team, history
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_mortar_stats = array();
foreach (
	array(
		array( '1,240', __( 'Homes completed since 1986', 'pumpmedya-sites' ) ),
		array( '94%', __( 'Completed in the month first quoted, last three schemes', 'pumpmedya-sites' ) ),
		array( '4.8', __( 'Average buyer rating across 96 reviews', 'pumpmedya-sites' ) ),
		array( '11', __( 'Average snags at handover in 2026', 'pumpmedya-sites' ) ),
	) as $pumppress_sites_mortar_stat
) {
	$pumppress_sites_mortar_stats[] = pumppress_sites_mortar_box(
		pumppress_sites_mortar_p(
			pumppress_sites_text( $pumppress_sites_mortar_stat[0] ),
			array(
				'color'  => 'stone',
				'px'     => '50px',
				'font'   => 'display',
				'weight' => '500',
				'lh'     => '1',
			)
		)
		. "\n\n"
		. pumppress_sites_mortar_p( pumppress_sites_text( $pumppress_sites_mortar_stat[1] ), array( 'color' => 'on-green', 'px' => '13px' ) ),
		array( 'gap' => '8px' )
	);
}

$pumppress_sites_mortar_values = array();
foreach (
	array(
		array( __( 'We build where we live', 'pumpmedya-sites' ), __( 'Every site is inside a forty minute drive of the Oxford office. If a decision needs making on a Friday afternoon, somebody who can make it is already on the site.', 'pumpmedya-sites' ) ),
		array( __( 'Two hundred homes a decade, not a year', 'pumpmedya-sites' ), __( 'We take between four and six schemes at a time and finish them. That is why our trades stay with us, and why the last plot is built like the show home.', 'pumpmedya-sites' ) ),
		array( __( 'The price on the list is the price', 'pumpmedya-sites' ), __( 'No haggling behind other buyers and no quiet increases between release and reservation. If we discount a plot, it is discounted for everyone still looking at it.', 'pumpmedya-sites' ) ),
		array( __( 'Fabric before gadgets', 'pumpmedya-sites' ), __( 'We spend the budget on air tightness, insulation and glazing before we spend it on smart switches. It is the part you cannot upgrade later.', 'pumpmedya-sites' ) ),
	) as $pumppress_sites_mortar_value
) {
	$pumppress_sites_mortar_values[] = pumppress_sites_mortar_box(
		pumppress_sites_mortar_h( pumppress_sites_text( $pumppress_sites_mortar_value[0] ), 3, 'green', '21px' )
		. "\n\n"
		. pumppress_sites_mortar_p( pumppress_sites_text( $pumppress_sites_mortar_value[1] ), array( 'color' => 'muted', 'size' => 'small' ) ),
		array( 'gap' => '8px' )
	);
}

$pumppress_sites_mortar_people = array();
foreach (
	array(
		array( 'team-ellen.svg', __( 'Ellen Ridgeway', 'pumpmedya-sites' ), __( 'Managing director', 'pumpmedya-sites' ), __( 'Third generation. Runs land buying and signs off every layout before it goes to planning.', 'pumpmedya-sites' ) ),
		array( 'team-marcus.svg', __( 'Marcus Deane', 'pumpmedya-sites' ), __( 'Construction director', 'pumpmedya-sites' ), __( 'Twenty six years on site, eleven of them with us. Holds the build programme and the trade standards.', 'pumpmedya-sites' ) ),
		array( 'team-sofia.svg', __( 'Sofia Marchetti', 'pumpmedya-sites' ), __( 'Head of sales', 'pumpmedya-sites' ), __( 'Handles reservations, part exchange and the plot list. She is the one who answers the sales suite phone.', 'pumpmedya-sites' ) ),
		array( 'team-ben.svg', __( 'Ben Okafor', 'pumpmedya-sites' ), __( 'Site manager, Wheatley Rise', 'pumpmedya-sites' ), __( 'Pride in the Job award 2025. Your contact from reservation to the two year visit.', 'pumpmedya-sites' ) ),
	) as $pumppress_sites_mortar_person
) {
	$pumppress_sites_mortar_people[] = pumppress_sites_mortar_box(
		pumppress_sites_join(
			array(
				pumppress_sites_mortar_image( $pumppress_sites_mortar_person[0], $pumppress_sites_mortar_person[1], '3/4', '3px' ),
				pumppress_sites_mortar_box(
					pumppress_sites_join(
						array(
							pumppress_sites_mortar_p(
								pumppress_sites_text( $pumppress_sites_mortar_person[1] ),
								array(
									'color'  => 'green',
									'px'     => '20px',
									'font'   => 'display',
									'weight' => '500',
									'lh'     => '1.2',
								)
							),
							pumppress_sites_mortar_p(
								pumppress_sites_text( $pumppress_sites_mortar_person[2] ),
								array(
									'color' => 'accent',
									'px'    => '12px',
									'upper' => '1',
									'ls'    => '0.12em',
								)
							),
							pumppress_sites_mortar_p( pumppress_sites_text( $pumppress_sites_mortar_person[3] ), array( 'color' => 'muted', 'px' => '14px' ) ),
						)
					),
					array(
						'pad' => array( 'top' => '14px' ),
						'gap' => '6px',
					)
				),
			)
		),
		array( 'gap' => '0' )
	);
}

$pumppress_sites_mortar_time = array();
foreach (
	array(
		array( '1986', __( 'Alan Ridgeway builds four houses on a paddock in Cumnor and sells them off plan.', 'pumpmedya-sites' ) ),
		array( '1998', __( 'First conservation area scheme, at Watlington. Stone detailing becomes a house standard.', 'pumpmedya-sites' ) ),
		array( '2011', __( 'Ellen Ridgeway takes over land buying. The company settles on schemes of 25 to 90 homes.', 'pumpmedya-sites' ) ),
		array( '2019', __( 'Gas leaves the specification. Every home since has been heated by an air source pump.', 'pumpmedya-sites' ) ),
		array( '2023', __( 'A five star housebuilder rating for the first time, held every year since.', 'pumpmedya-sites' ) ),
		array( '2026', __( 'Wheatley Rise released. Home number 1,240 completes at Chinnor in the same month.', 'pumpmedya-sites' ) ),
	) as $pumppress_sites_mortar_event
) {
	$pumppress_sites_mortar_time[] = pumppress_sites_mortar_box(
		pumppress_sites_mortar_p(
			pumppress_sites_text( $pumppress_sites_mortar_event[0] ),
			array(
				'color'  => 'accent',
				'px'     => '22px',
				'font'   => 'display',
				'weight' => '500',
			)
		)
		. "\n\n"
		. pumppress_sites_mortar_p( pumppress_sites_text( $pumppress_sites_mortar_event[1] ), array( 'color' => 'muted' ) ),
		array(
			'class'  => 'mortar-time-row',
			'border' => array(
				'side'  => 'top',
				'color' => 'line',
				'width' => '1px',
			),
			'pad'    => array(
				'top'    => '18px',
				'bottom' => '18px',
			),
			'gap'    => '24px',
			'layout' => pumppress_sites_mortar_flex( '', false, 'top' ),
		)
	);
}

$pumppress_sites_mortar_blocks = array(
	pumppress_sites_mortar_page_header(
		__( 'About us', 'pumpmedya-sites' ),
		__( 'Forty years of building in one county.', 'pumpmedya-sites' ),
		__( '1,240 homes since 1986, all of them within forty minutes of the Oxford office. Three generations, four site teams and the same trades year after year.', 'pumpmedya-sites' )
	),

	// Who we are.
	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_join(
				array(
					pumppress_sites_intro(
						__( 'Who we are', 'pumpmedya-sites' ),
						__( 'A family builder that stayed small on purpose.', 'pumpmedya-sites' ),
						__( 'Alan Ridgeway built four houses on a paddock in Cumnor in 1986 and sold them before the roofs went on. His granddaughter Ellen runs the company now, and the shape of it has barely changed: four to six schemes at a time, between twenty five and ninety homes each, all of them close enough to visit twice in a day.', 'pumpmedya-sites' )
					),
					pumppress_sites_lead( __( 'That size is a decision, not a limit. It is why our bricklayers and joiners have been with us for years rather than months, why a plot bought in the last release is built to the same standard as the show home, and why the person who signs off your snag list also signed off the layout.', 'pumpmedya-sites' ) ),
					pumppress_sites_mortar_buttons( array( pumppress_sites_mortar_button( __( 'See what we build', 'pumpmedya-sites' ), pumppress_sites_mortar_url( 'the-homes' ), 'line' ) ), '50' ),
				)
			),
			pumppress_sites_mortar_image( 'site-team.svg', __( 'Ridgeway groundworkers on the first phase at Wheatley Rise', 'pumpmedya-sites' ), '4/3', '3px' ),
			'50%',
			'center'
		)
	),

	// Numbers.
	pumppress_sites_mortar_green_section( pumppress_sites_grid( implode( "\n\n", $pumppress_sites_mortar_stats ), 4, '10rem', '', 'var:preset|spacing|50' ) ),

	// How we work.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro( __( 'How we work', 'pumpmedya-sites' ), __( 'Four things we will not trade away.', 'pumpmedya-sites' ) ),
				pumppress_sites_grid( implode( "\n\n", $pumppress_sites_mortar_values ), 2, '18rem', '50', 'var:preset|spacing|60' ),
			)
		)
	),

	// The people.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro( __( 'The people', 'pumpmedya-sites' ), __( 'You will meet all four of them.', 'pumpmedya-sites' ) ),
				pumppress_sites_grid( implode( "\n\n", $pumppress_sites_mortar_people ), 4, '13rem', '50', 'var:preset|spacing|50' ),
			)
		),
		'surface'
	),

	// History.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro( __( 'History', 'pumpmedya-sites' ), __( 'From a paddock in Cumnor to Wheatley Rise.', 'pumpmedya-sites' ) ),
				pumppress_sites_mortar_box(
					implode( "\n\n", $pumppress_sites_mortar_time ),
					array(
						'class'      => 'mortar-time',
						'margin_top' => 'var:preset|spacing|50',
						'gap'        => '0',
					)
				),
			)
		)
	),

	// Recent schemes.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro( __( 'Recent schemes', 'pumpmedya-sites' ), __( 'Where our last 190 homes went.', 'pumpmedya-sites' ) ),
				pumppress_sites_mortar_past(),
			)
		),
		'surface'
	),

	pumppress_sites_mortar_band(
		__( 'Ask us anything about the build.', 'pumpmedya-sites' ),
		__( 'Ellen and Marcus answer specification and programme questions directly, usually the same day.', 'pumpmedya-sites' ),
		array( pumppress_sites_mortar_button( __( 'Get in touch', 'pumpmedya-sites' ), pumppress_sites_mortar_url( 'contact' ), 'stone' ) )
	),
);

return pumppress_sites_join( $pumppress_sites_mortar_blocks );
