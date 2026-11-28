<?php
/**
 * Title: Showroom about us
 * Description: About page of an independent used car dealer: the family story, how the cars are bought, the workshop, the team and the accreditations.
 * Categories: pumpmedya-sites
 * Keywords: car dealer, about, team, workshop, accreditations
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_showroom_numbers = pumppress_sites_showroom_group(
	pumppress_sites_join(
		array(
			pumppress_sites_showroom_figure( pumppress_sites_showroom_years(), __( 'years trading', 'pumpmedya-sites' ) ),
			pumppress_sites_showroom_figure( '9,400', __( 'cars sold', 'pumpmedya-sites' ) ),
			pumppress_sites_showroom_figure( '4.9', __( 'Google rating', 'pumpmedya-sites' ) ),
		)
	),
	array(
		'layout'     => '{"type":"flex","flexWrap":"wrap"}',
		'gap'        => '40px',
		'margin_top' => '28px',
	)
);

$pumppress_sites_showroom_team = array(
	array( 'team-ga.svg', __( 'Graham Ashworth', 'pumpmedya-sites' ), __( 'Founder', 'pumpmedya-sites' ) ),
	array( 'team-ca.svg', __( 'Claire Ashworth', 'pumpmedya-sites' ), __( 'Sales director', 'pumpmedya-sites' ) ),
	array( 'team-ja.svg', __( 'Josh Ashworth', 'pumpmedya-sites' ), __( 'Workshop manager', 'pumpmedya-sites' ) ),
	array( 'team-ao.svg', __( 'Amara Okafor', 'pumpmedya-sites' ), __( 'Finance and aftercare', 'pumpmedya-sites' ) ),
);

$pumppress_sites_showroom_people = array();
foreach ( $pumppress_sites_showroom_team as $pumppress_sites_showroom_person ) {
	$pumppress_sites_showroom_people[] = pumppress_sites_showroom_group(
		pumppress_sites_join(
			array(
				pumppress_sites_showroom_image( $pumppress_sites_showroom_person[0], $pumppress_sites_showroom_person[1], '1', '10px' ),
				pumppress_sites_showroom_h( pumppress_sites_text( $pumppress_sites_showroom_person[1] ), 3, array( 'type' => array( 'fontSize' => '22px' ) ) ),
				pumppress_sites_showroom_p( pumppress_sites_text( $pumppress_sites_showroom_person[2] ), array( 'color' => 'subtle', 'type' => array( 'fontSize' => '13px' ) ) ),
			)
		),
		array( 'gap' => '10px' )
	);
}

$pumppress_sites_showroom_accreditations = array(
	array( __( 'Fair Deal Motor Pledge', 'pumpmedya-sites' ), __( 'Signed up to a published code: honest descriptions, no hidden fees, disputes handled independently.', 'pumpmedya-sites' ) ),
	array( __( 'FCA authorised', 'pumpmedya-sites' ), __( 'Authorised and regulated by the Financial Conduct Authority for consumer credit broking. Firm reference on request.', 'pumpmedya-sites' ) ),
	array( __( 'DVSA approved test centre', 'pumpmedya-sites' ), __( 'Our on-site MOT bay is a DVSA authorised examination centre, class 4 and 7.', 'pumpmedya-sites' ) ),
	array( __( 'History checked', 'pumpmedya-sites' ), __( 'Every vehicle has an independent provenance check for finance, theft, write-off and mileage.', 'pumpmedya-sites' ) ),
);

$pumppress_sites_showroom_cards = array();
foreach ( $pumppress_sites_showroom_accreditations as $pumppress_sites_showroom_item ) {
	$pumppress_sites_showroom_cards[] = pumppress_sites_showroom_group(
		pumppress_sites_join(
			array(
				pumppress_sites_showroom_p( '✓', array( 'class' => 'showroom-tick' ) ),
				pumppress_sites_showroom_group(
					pumppress_sites_join(
						array(
							pumppress_sites_showroom_h( pumppress_sites_text( $pumppress_sites_showroom_item[0] ), 3, array( 'type' => array( 'fontSize' => '22px' ) ) ),
							pumppress_sites_paragraph( pumppress_sites_text( $pumppress_sites_showroom_item[1] ), 'muted', '' ),
						)
					),
					array( 'gap' => '6px' )
				),
			)
		),
		array(
			'layout'  => '{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}',
			'gap'     => '16px',
			'border'  => 'all',
			'radius'  => '10px',
			'bg'      => 'surface',
			'padding' => array(
				'top'    => '24px',
				'right'  => '24px',
				'bottom' => '24px',
				'left'   => '24px',
			),
		)
	);
}

$pumppress_sites_showroom_blocks = array(
	pumppress_sites_showroom_page_header(
		__( 'About us', 'pumpmedya-sites' ),
		__( 'Three generations on one forecourt.', 'pumpmedya-sites' ),
		__( 'Graham Ashworth sold his first car from a rented yard on Kirkstall Road in 1998. Today his daughter runs sales, his grandson runs the workshop, and the yard has become a covered showroom with around 52 cars.', 'pumpmedya-sites' ),
		$pumppress_sites_showroom_numbers
	),

	// How we buy.
	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_showroom_image( 'forecourt.svg', __( 'The Kirkstall Motor Company forecourt', 'pumpmedya-sites' ), '4/3', '10px' ),
			pumppress_sites_showroom_heading_block(
				__( 'How we buy', 'pumpmedya-sites' ),
				pumppress_sites_text( __( 'We turn down more cars', 'pumpmedya-sites' ) ) . ' ' . pumppress_sites_showroom_em( __( 'than we buy.', 'pumpmedya-sites' ) ),
				__( 'Most of our stock comes from part exchanges and private sellers within 20 miles of Leeds. Every car is history checked before we make an offer, then inspected in our own workshop before it goes on sale. If it is not a car we would put a family member in, it goes to auction, not on the forecourt.', 'pumpmedya-sites' )
			),
			'50%',
			'center'
		),
		'',
		false,
		'',
		false
	),

	// The workshop.
	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_showroom_heading_block(
				__( 'The workshop', 'pumpmedya-sites' ),
				pumppress_sites_text( __( 'Our own bay, our own', 'pumpmedya-sites' ) ) . ' ' . pumppress_sites_showroom_em( __( 'standards.', 'pumpmedya-sites' ) ),
				__( 'Two ramps, a DVSA approved MOT bay and three technicians. It is where every car is prepared, and it is open to the public for servicing and MOTs after you have bought, so the people who checked the car are the ones who keep it running.', 'pumpmedya-sites' )
			),
			pumppress_sites_showroom_image( 'workshop.svg', __( 'The workshop at Kirkstall Motor Company', 'pumpmedya-sites' ), '4/3', '10px' ),
			'50%',
			'center'
		),
		'',
		true,
		'',
		false
	),

	// The team.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'The team', 'pumpmedya-sites' ) ),
				pumppress_sites_showroom_h( pumppress_sites_text( __( 'Who you will meet.', 'pumpmedya-sites' ) ) ),
				pumppress_sites_grid( implode( "\n\n", $pumppress_sites_showroom_people ), 4, '12rem', '50', '18px' ),
			)
		),
		'surface'
	),

	// Accreditations.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_showroom_heading_block( __( 'Accreditations', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Our promise,', 'pumpmedya-sites' ) ) . ' ' . pumppress_sites_showroom_em( __( 'in writing.', 'pumpmedya-sites' ) ) ),
				pumppress_sites_grid( implode( "\n\n", $pumppress_sites_showroom_cards ), 2, '20rem', '50', '18px' ),
			)
		)
	),

	pumppress_sites_showroom_band(
		__( 'Come and kick the tyres.', 'pumpmedya-sites' ),
		__( 'Open seven days. No appointment needed, though a call ahead means the car is warmed up and out front.', 'pumpmedya-sites' ),
		pumppress_sites_showroom_button( __( 'Find us', 'pumpmedya-sites' ), pumppress_sites_showroom_url( 'contact' ), 'dark', 'lg' )
	),
);

return pumppress_sites_join( $pumppress_sites_showroom_blocks );
