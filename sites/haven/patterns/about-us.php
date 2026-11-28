<?php
/**
 * Title: Haven about us
 * Description: About page of a family owned care home: the story, the regulator rating, the team, four promises and the grounds.
 * Categories: pumpmedya-sites
 * Keywords: care home, about, team, regulation, CQC
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_haven_blocks = array(
	pumppress_sites_haven_page_header(
		__( 'About us', 'pumpmedya-sites' ),
		__( 'One house, one family, since 1998.', 'pumpmedya-sites' ),
		__( 'Willow Grove House was a Victorian rectory before the Callaway family bought it in 1998 and spent two years turning it into a care home. It is still owned by the same family, still 46 rooms, and still has no plans to become a chain.', 'pumpmedya-sites' )
	),

	// Our thinking, with the stats.
	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_haven_image( 'house.svg', __( 'Willow Grove House from the drive', 'pumpmedya-sites' ), '4/3', '220px 16px 16px 16px' ),
			pumppress_sites_join(
				array(
					pumppress_sites_intro(
						__( 'Our thinking', 'pumpmedya-sites' ),
						__( 'Small enough that the manager knows every name.', 'pumpmedya-sites' ),
						__( 'Forty six rooms is deliberate. It is large enough to keep a registered nurse on every shift and a chef in the kitchen, and small enough that Ruth knows what each resident takes in their tea. We have turned down two offers to buy the home.', 'pumpmedya-sites' )
					),
					pumppress_sites_paragraph( pumppress_sites_text( __( 'We do not use agency staff on the day shift, because a familiar face matters more in dementia care than almost anything else we could buy. That costs us money and we think it is the right place to spend it.', 'pumpmedya-sites' ) ), 'muted', '' ),
					pumppress_sites_haven_stats(),
				)
			),
			'50%'
		)
	),

	// Regulation, with the rating card.
	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_join(
				array(
					pumppress_sites_intro(
						__( 'Regulation', 'pumpmedya-sites' ),
						__( 'Inspected, rated and published.', 'pumpmedya-sites' ),
						__( 'The Care Quality Commission inspects us and publishes the result. We print the full report and keep it by reception, and we will post you a copy before you visit if you would rather read it first.', 'pumpmedya-sites' )
					),
					pumppress_sites_paragraph( pumppress_sites_text( __( 'We also hold a contract with Gloucestershire County Council, a Gold Standards Framework accreditation for end of life care, and membership of the Homecare Association for the visiting service.', 'pumpmedya-sites' ) ), 'muted', '' ),
				)
			),
			pumppress_sites_haven_rating_card(),
			'50%'
		),
		'surface'
	),

	// The team.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro(
					__( 'The team', 'pumpmedya-sites' ),
					__( 'The people you will actually meet.', 'pumpmedya-sites' ),
					__( 'Sixty two staff work here, most of them living within five miles. These six run the home day to day.', 'pumpmedya-sites' )
				),
				pumppress_sites_haven_team(),
			)
		)
	),

	// Four promises, on navy.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_haven_eyebrow( __( 'What you can hold us to', 'pumpmedya-sites' ), 'accent' ),
				pumppress_sites_haven_h( pumppress_sites_text( __( 'Four promises, in writing.', 'pumpmedya-sites' ) ), 2, array( 'color' => 'base' ) ),
				pumppress_sites_haven_step_grid(),
			)
		),
		'navy'
	),

	// The grounds.
	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_join(
				array(
					pumppress_sites_intro(
						__( 'The grounds', 'pumpmedya-sites' ),
						__( 'Two acres, a level loop and raised beds.', 'pumpmedya-sites' ),
						__( 'The walled garden is laid out so that a wheelchair, a frame and a determined walker all get round it without meeting a step. The gardening club plants it in March and eats most of it in August.', 'pumpmedya-sites' )
					),
					pumppress_sites_buttons( array( pumppress_sites_haven_button( __( 'Look round the home', 'pumpmedya-sites' ), pumppress_sites_haven_url( 'the-home' ), 'line' ) ), '40' ),
				)
			),
			pumppress_sites_haven_image( 'garden.svg', __( 'The walled garden in late summer', 'pumpmedya-sites' ), '4/3', '220px 16px 16px 16px' ),
			'50%'
		)
	),

	pumppress_sites_haven_band(
		__( 'Meet Ruth before you decide anything.', 'pumpmedya-sites' ),
		__( 'She will tell you honestly whether this is the right home, including when the answer is no.', 'pumpmedya-sites' ),
		array(
			pumppress_sites_haven_button( __( 'Arrange a visit', 'pumpmedya-sites' ), pumppress_sites_haven_url( 'contact' ), 'navy', true ),
			pumppress_sites_haven_button( pumppress_sites_haven_manager_phone(), pumppress_sites_haven_manager_phone_href(), 'line', true ),
		)
	),
);

return pumppress_sites_join( $pumppress_sites_haven_blocks );
