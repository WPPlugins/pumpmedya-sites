<?php
/**
 * Title: Haven home
 * Description: Front page of a family owned care home: hero with the manager card, where to start with the regulator rating, six kinds of care, a day in the life, fees, steps, family reviews and a closing band.
 * Categories: pumpmedya-sites
 * Keywords: care home, residential care, dementia care, nursing, home care, fees
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_haven_manager = pumppress_sites_haven_group(
	pumppress_sites_haven_group(
		pumppress_sites_haven_p( pumppress_sites_text( __( 'RC', 'pumpmedya-sites' ) ), array( 'px' => '18px', 'lh' => '1', 'display' => true ) ),
		array(
			'class'  => 'haven-avatar',
			'bg'     => 'navy',
			'color'  => 'base',
			'radius' => '999px',
		)
	) . "\n\n" . pumppress_sites_haven_group(
		pumppress_sites_haven_p( pumppress_sites_text( __( 'Ruth Callaway, registered manager', 'pumpmedya-sites' ) ), array( 'color' => 'navy', 'size' => 'small', 'weight' => '700', 'lh' => '1.4' ) ) . "\n\n"
			. pumppress_sites_haven_p(
				pumppress_sites_text(
					/* translators: %s: phone number. */
					sprintf( __( 'Calls back the same working day on %s', 'pumpmedya-sites' ), pumppress_sites_haven_manager_phone() )
				),
				array( 'color' => 'subtle', 'size' => 'x-small', 'lh' => '1.45' )
			),
		array(
			'gap'    => '0',
			'layout' => '{"type":"flex","orientation":"vertical"}',
		)
	),
	array(
		'class'  => 'haven-hero-mgr',
		'bg'     => 'base',
		'border' => array( 'all' => array( '1px', 'solid', 'line' ) ),
		'radius' => '14px',
		'gap'    => '13px',
		'pad'    => array(
			'top'    => '14px',
			'right'  => '18px',
			'bottom' => '14px',
			'left'   => '14px',
		),
		'layout' => '{"type":"flex","flexWrap":"nowrap"}',
	)
);

$pumppress_sites_haven_hero_text = pumppress_sites_join(
	array(
		pumppress_sites_haven_eyebrow( __( 'Cheltenham and Gloucestershire · family owned since 1998', 'pumpmedya-sites' ) ),
		pumppress_sites_haven_h( pumppress_sites_text( __( 'A home where the fees, the staff and the front door are all', 'pumpmedya-sites' ) ) . ' <em>' . pumppress_sites_text( __( 'open.', 'pumpmedya-sites' ) ) . '</em>', 1, array( 'color' => 'navy' ) ),
		pumppress_sites_lead( __( 'Residential, dementia and nursing care on Prestbury Road, and a home care team across Cheltenham. You can look round any day between nine and eight, our weekly fees are published on this site, and you will speak to Ruth rather than a call centre.', 'pumpmedya-sites' ) ),
		pumppress_sites_buttons(
			array(
				pumppress_sites_haven_button( __( 'Arrange a visit', 'pumpmedya-sites' ), pumppress_sites_haven_url( 'contact' ), 'navy', true ),
				pumppress_sites_haven_button( __( 'Talk to our care manager', 'pumpmedya-sites' ), pumppress_sites_haven_manager_phone_href(), 'line', true ),
			)
		),
		pumppress_sites_haven_p( pumppress_sites_text( __( '46 rooms, all en suite. 9.6 out of 10 from 84 family reviews.', 'pumpmedya-sites' ) ), array( 'color' => 'subtle', 'size' => 'small' ) ),
	)
);

$pumppress_sites_haven_hero_art = pumppress_sites_join(
	array(
		pumppress_sites_haven_image( 'hero.svg', __( 'A resident\'s room at Willow Grove, looking over the gardens', 'pumpmedya-sites' ), '4/5', '220px 220px 16px 16px' ),
		$pumppress_sites_haven_manager,
	)
);

$pumppress_sites_haven_navy_intro = pumppress_sites_join(
	array(
		pumppress_sites_haven_eyebrow( __( 'How it works', 'pumpmedya-sites' ), 'accent' ),
		pumppress_sites_haven_h( pumppress_sites_text( __( 'From the first phone call to moving in.', 'pumpmedya-sites' ) ), 2, array( 'color' => 'base' ) ),
	)
);

$pumppress_sites_haven_blocks = array(
	// Hero: text beside an arched picture and the manager card, on cream.
	pumppress_sites_haven_group(
		pumppress_sites_columns( $pumppress_sites_haven_hero_text, $pumppress_sites_haven_hero_art, '51%' ),
		array(
			'align'  => 'full',
			'class'  => 'haven-hero',
			'bg'     => 'surface',
			'margin' => '0',
			'pad'    => array(
				'top'    => 'var:preset|spacing|60',
				'bottom' => 'var:preset|spacing|60',
			),
			'layout' => '{"type":"constrained"}',
		)
	),

	// Where to start, with the rating card.
	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_join(
				array(
					pumppress_sites_intro(
						__( 'Where to start', 'pumpmedya-sites' ),
						__( 'Two ways in, and neither one commits you to anything.', 'pumpmedya-sites' ),
						__( 'Most families ring us in the middle of something difficult: a fall, a discharge date, a diagnosis. You do not need a decision today. You need to see the place and hear a straight answer about money.', 'pumpmedya-sites' )
					),
					pumppress_sites_haven_ticks(
						array(
							__( 'Visit unannounced, stay for lunch, talk to whoever you like', 'pumpmedya-sites' ),
							__( 'A free assessment at home or on the ward, with a written care plan', 'pumpmedya-sites' ),
							__( 'Fees in writing before anything is signed, reviewed once a year', 'pumpmedya-sites' ),
							__( 'A four week trial on both sides, endable without notice', 'pumpmedya-sites' ),
						)
					),
					pumppress_sites_buttons(
						array(
							pumppress_sites_haven_button( __( 'Arrange a visit', 'pumpmedya-sites' ), pumppress_sites_haven_url( 'contact' ) ),
							pumppress_sites_haven_button( __( 'See our care and fees', 'pumpmedya-sites' ), pumppress_sites_haven_url( 'our-care' ), 'cream' ),
						)
					),
				)
			),
			pumppress_sites_haven_rating_card(),
			'50%'
		),
		'surface'
	),

	// Six kinds of care.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro(
					__( 'Our care', 'pumpmedya-sites' ),
					__( 'Six kinds of care, under one registration.', 'pumpmedya-sites' ),
					__( 'Because we are registered for nursing as well as residential and dementia care, most people who move in never have to move again when their needs change.', 'pumpmedya-sites' )
				),
				pumppress_sites_haven_care_cards(),
			)
		)
	),

	// A day at Willow Grove.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro(
					__( 'A day at Willow Grove', 'pumpmedya-sites' ),
					__( 'Nobody is woken, and nothing runs to a whistle.', 'pumpmedya-sites' ),
					__( 'This is a normal Wednesday, not an open day.', 'pumpmedya-sites' )
				),
				pumppress_sites_haven_day_cards(),
			)
		),
		'surface'
	),

	// Fees.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro(
					__( 'Fees', 'pumpmedya-sites' ),
					__( 'The number first, then everything behind it.', 'pumpmedya-sites' ),
					__( 'Care is expensive and vague pricing makes it worse. Pick the kind of care and you will see the weekly fee and what it covers, before you speak to anybody.', 'pumpmedya-sites' )
				),
				pumppress_sites_haven_fees(),
				pumppress_sites_buttons( array( pumppress_sites_haven_button( __( 'Read the funding guidance', 'pumpmedya-sites' ), pumppress_sites_haven_url( 'our-care' ), 'line' ) ), '40' ),
			)
		)
	),

	// How it works, on navy.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				$pumppress_sites_haven_navy_intro,
				pumppress_sites_haven_step_grid(),
			)
		),
		'navy'
	),

	// Family reviews.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_haven_eyebrow( __( 'Families', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( '9.6 out of 10 from 84 reviews.', 'pumpmedya-sites' ) ),
				pumppress_sites_haven_quotes(),
			)
		)
	),

	// Closing band.
	pumppress_sites_haven_band(
		__( 'Come and see it on a normal day.', 'pumpmedya-sites' ),
		__( 'No appointment, no tour script. Ring the bell between nine and eight and somebody will show you round.', 'pumpmedya-sites' ),
		array(
			pumppress_sites_haven_button( __( 'Arrange a visit', 'pumpmedya-sites' ), pumppress_sites_haven_url( 'contact' ), 'navy', true ),
			pumppress_sites_haven_button( pumppress_sites_haven_phone(), pumppress_sites_haven_phone_href(), 'line', true ),
		)
	),
);

return implode( "\n\n", $pumppress_sites_haven_blocks );
