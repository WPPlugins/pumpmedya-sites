<?php
/**
 * Title: Fenwick Autos home
 * Description: Front page of an MOT centre and garage: hero with a booking card, the price board, services, brands, how a booking goes, recent jobs, reviews and a call band.
 * Categories: pumpmedya-sites
 * Keywords: garage, mot, servicing, repairs, price board
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

/* translators: %s: phone number. */
$pumppress_sites_pitstop_call = sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_pitstop_phone() );

$pumppress_sites_pitstop_proof = array();
foreach (
	array(
		array( '4.8', __( '431 Google reviews', 'pumpmedya-sites' ) ),
		array( __( '£54.85', 'pumpmedya-sites' ), __( 'Class 4 MOT', 'pumpmedya-sites' ) ),
		array( '0', __( 'booking fees', 'pumpmedya-sites' ) ),
	) as $pumppress_sites_pitstop_fact
) {
	$pumppress_sites_pitstop_proof[] = pumppress_sites_pitstop_group(
		pumppress_sites_pitstop_p( pumppress_sites_text( $pumppress_sites_pitstop_fact[0] ), array( 'color' => 'accent', 'fs' => '24px', 'weight' => '800', 'lh' => '1.2', 'display' => true ) ) . "\n\n"
		. pumppress_sites_pitstop_p( pumppress_sites_text( $pumppress_sites_pitstop_fact[1] ), array( 'color' => 'muted', 'fs' => '13px', 'tt' => 'uppercase', 'ls' => '0.08em', 'display' => true ) ),
		array(
			'gap'    => '7px',
			'layout' => '{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}',
		)
	);
}

$pumppress_sites_pitstop_hero_text = pumppress_sites_join(
	array(
		pumppress_sites_eyebrow( __( 'Derby, Spondon and Chaddesden · independent since 2006', 'pumpmedya-sites' ) ),
		"<!-- wp:heading {\"level\":1} -->\n<h1 class=\"wp-block-heading\">" . pumppress_sites_text( __( 'MOT booked today.', 'pumpmedya-sites' ) ) . ' <mark style="background-color:transparent" class="has-inline-color has-accent-color">' . pumppress_sites_text( __( 'Priced before', 'pumpmedya-sites' ) ) . '</mark> ' . pumppress_sites_text( __( 'anyone lifts a spanner.', 'pumpmedya-sites' ) ) . "</h1>\n<!-- /wp:heading -->",
		pumppress_sites_lead( __( 'A five-bay garage on Alfreton Road with our own DVSA testing station. You get the price on the board, a phone call before any repair, and the car back when we said.', 'pumpmedya-sites' ) ),
		pumppress_sites_buttons(
			array(
				pumppress_sites_pitstop_button( $pumppress_sites_pitstop_call, pumppress_sites_pitstop_phone_href(), 'dark' ),
				pumppress_sites_pitstop_button( __( 'See the price board', 'pumpmedya-sites' ), pumppress_sites_pitstop_url( 'prices' ), 'line' ),
			),
			'30'
		),
		pumppress_sites_pitstop_group(
			implode( "\n\n", $pumppress_sites_pitstop_proof ),
			array(
				'mt'     => '40',
				'gap'    => '26px',
				'layout' => '{"type":"flex","flexWrap":"wrap"}',
			)
		),
		pumppress_sites_pitstop_chips(),
	)
);

$pumppress_sites_pitstop_blocks = array(
	// Hero: the pitch on the left, the booking card on the right.
	pumppress_sites_pitstop_group(
		pumppress_sites_columns( $pumppress_sites_pitstop_hero_text, pumppress_sites_pitstop_booker(), '52%' ),
		array(
			'align'  => 'full',
			'class'  => 'pitstop-hero',
			'bg'     => 'surface',
			'sides'  => array( 'bottom' => array( 'line', 'solid', '1px' ) ),
			'mt'     => '0',
			'mb'     => '0',
			'pad'    => array(
				'top'    => '50',
				'bottom' => '60',
			),
			'layout' => '{"type":"constrained"}',
		)
	),

	// Chequered rule, used once.
	pumppress_sites_pitstop_flag(),

	// The price board.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro(
					__( 'The board', 'pumpmedya-sites' ),
					__( 'Our prices, the way they are on the wall.', 'pumpmedya-sites' ),
					__( 'These are the whole-job prices, parts and labour, not a headline rate with extras bolted on afterwards. Anything outside this list gets a written quote before we start.', 'pumpmedya-sites' )
				),
				pumppress_sites_pitstop_board(),
			)
		)
	),

	// What we do.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'What we do', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'Everything short of a rebuild.', 'pumpmedya-sites' ) ),
				pumppress_sites_pitstop_service_cards(),
				pumppress_sites_pitstop_group(
					pumppress_sites_join(
						array(
							pumppress_sites_eyebrow( __( 'Makes we work on every week', 'pumpmedya-sites' ) ),
							pumppress_sites_pitstop_tags( pumppress_sites_pitstop_brands() ),
							pumppress_sites_pitstop_p( pumppress_sites_text( __( 'Servicing here keeps a manufacturer warranty intact. We use the right specification oils and filters and stamp the digital record.', 'pumpmedya-sites' ) ), array( 'color' => 'subtle', 'fs' => '14px' ) ),
						)
					),
					array(
						'mt'  => '40px',
						'gap' => '14px',
					)
				),
			)
		),
		'surface'
	),

	// How a booking goes.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'How a booking goes', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'Four steps, no surprises on the invoice.', 'pumpmedya-sites' ) ),
				pumppress_sites_pitstop_steps(),
			)
		)
	),

	// Recent jobs.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Off the ramp last week', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'Real jobs, real invoices.', 'pumpmedya-sites' ) ),
				pumppress_sites_pitstop_job_cards( 3 ),
				pumppress_sites_buttons( array( pumppress_sites_pitstop_button( __( 'See the workshop', 'pumpmedya-sites' ), pumppress_sites_pitstop_url( 'the-workshop' ), 'line' ) ), '50' ),
			)
		),
		'surface'
	),

	// Reviews.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Reviews', 'pumpmedya-sites' ) ),
				/* translators: 1: rating, 2: number of drivers. */
				pumppress_sites_heading( sprintf( __( '%1$s out of 5 from %2$s drivers.', 'pumpmedya-sites' ), '4.8', '431' ) ),
				pumppress_sites_pitstop_reviews(),
			)
		)
	),

	pumppress_sites_pitstop_band( __( 'Certificate running out?', 'pumpmedya-sites' ), __( 'Book up to a month early and keep your expiry date.', 'pumpmedya-sites' ), $pumppress_sites_pitstop_call, pumppress_sites_pitstop_phone_href() ),
);

return pumppress_sites_join( $pumppress_sites_pitstop_blocks );
