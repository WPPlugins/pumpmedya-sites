<?php
/**
 * Title: Belgrave Executive Cars journeys
 * Description: Services page of a chauffeur company: six kinds of journey with prices, meet and greet steps, what an account changes and questions.
 * Categories: pumpmedya-sites
 * Keywords: chauffeur, airport transfer, hourly hire, corporate account, weddings, faq
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_chauffeur_rows = array();
foreach ( pumppress_sites_chauffeur_journeys() as $pumppress_sites_chauffeur_index => $pumppress_sites_chauffeur_journey ) {
	$pumppress_sites_chauffeur_text = pumppress_sites_join(
		array(
			pumppress_sites_chauffeur_group(
				pumppress_sites_chauffeur_heading( $pumppress_sites_chauffeur_journey['title'], 2, '', '38px' ) . "\n\n"
				. pumppress_sites_chauffeur_label( $pumppress_sites_chauffeur_journey['from'] . ' ' . $pumppress_sites_chauffeur_journey['unit'], 'accent', '11px', '0.2em' ),
				array(
					'gap'    => '14px',
					'layout' => array(
						'type'              => 'flex',
						'flexWrap'          => 'wrap',
						'verticalAlignment' => 'bottom',
					),
				)
			),
			pumppress_sites_lead( $pumppress_sites_chauffeur_journey['blurb'] ),
			pumppress_sites_paragraph( pumppress_sites_text( $pumppress_sites_chauffeur_journey['detail'] ), 'muted', '' ),
			pumppress_sites_buttons( array( pumppress_sites_chauffeur_button( __( 'Price this journey', 'pumpmedya-sites' ), pumppress_sites_chauffeur_url( 'contact' ), 'line' ) ), '40' ),
		)
	);

	// The picture comes first so it stays on top on small screens; every
	// second row shows it on the right on wide screens (style.css).
	$pumppress_sites_chauffeur_rows[] = pumppress_sites_chauffeur_group(
		pumppress_sites_columns(
			pumppress_sites_chauffeur_image( $pumppress_sites_chauffeur_journey['img'], $pumppress_sites_chauffeur_journey['title'], '3/2' ),
			$pumppress_sites_chauffeur_text,
			'50%',
			'center'
		),
		array(
			'class'   => 1 === $pumppress_sites_chauffeur_index % 2 ? 'chauffeur-jrow chauffeur-jrow-rev' : 'chauffeur-jrow',
			'border'  => array( 'bottom' => pumppress_sites_chauffeur_rule() ),
			'padding' => array(
				'top'    => '46px',
				'bottom' => '46px',
			),
			'anchor'  => $pumppress_sites_chauffeur_journey['slug'],
		)
	);
}

$pumppress_sites_chauffeur_blocks = array(
	pumppress_sites_chauffeur_page_header(
		__( 'Journeys', 'pumpmedya-sites' ),
		__( 'Six things we are booked for, and what each one includes.', 'pumpmedya-sites' ),
		__( 'Every price below is agreed in writing before you travel. Waiting time, parking, tolls, the congestion charge and ULEZ are inside it. Nothing appears on the invoice that was not on the confirmation.', 'pumpmedya-sites' )
	),

	pumppress_sites_chauffeur_section( implode( "\n\n", $pumppress_sites_chauffeur_rows ) ),

	pumppress_sites_chauffeur_section(
		pumppress_sites_join(
			array(
				pumppress_sites_chauffeur_intro( __( 'On every airport booking', 'pumpmedya-sites' ), __( 'Meet and greet, as standard.', 'pumpmedya-sites' ) ),
				pumppress_sites_chauffeur_meet_steps(),
			)
		),
		true
	),

	pumppress_sites_chauffeur_section(
		pumppress_sites_columns(
			pumppress_sites_join(
				array(
					pumppress_sites_chauffeur_intro(
						__( 'Accounts', 'pumpmedya-sites' ),
						__( 'What an account changes.', 'pumpmedya-sites' ),
						__( 'Booking stays the same. Paying, reporting and chasing all get simpler, which is usually why finance asks us to open one.', 'pumpmedya-sites' )
					),
					pumppress_sites_chauffeur_checklist(
						array(
							__( 'One consolidated invoice each month, 30 day terms', 'pumpmedya-sites' ),
							__( 'Journeys tagged to cost centres, matters or projects', 'pumpmedya-sites' ),
							__( 'Named account manager and a 24 hour duty phone', 'pumpmedya-sites' ),
							__( 'Booker logins with approval limits you set', 'pumpmedya-sites' ),
							__( 'A finance export that reconciles against your cost codes', 'pumpmedya-sites' ),
							__( 'Carbon figures per journey for the electric fleet', 'pumpmedya-sites' ),
						)
					),
					pumppress_sites_buttons( array( pumppress_sites_chauffeur_button( __( 'Open an account', 'pumpmedya-sites' ), pumppress_sites_chauffeur_url( 'contact' ) ) ), '50' ),
				)
			),
			pumppress_sites_chauffeur_stat_grid(
				array(
					array( '6', __( 'journeys a month opens an account', 'pumpmedya-sites' ) ),
					array( __( '£0', 'pumpmedya-sites' ), __( 'joining fee and no minimum spend', 'pumpmedya-sites' ) ),
					array( __( '30 day', 'pumpmedya-sites' ), __( 'invoice terms from the statement date', 'pumpmedya-sites' ) ),
					array( __( '15 min', 'pumpmedya-sites' ), __( 'average time to confirm a booking', 'pumpmedya-sites' ) ),
				),
				2,
				'10rem',
				''
			),
			'50%',
			'center'
		),
		false,
		false,
		'',
		false
	),

	pumppress_sites_chauffeur_section(
		pumppress_sites_join(
			array(
				pumppress_sites_chauffeur_intro( __( 'Questions', 'pumpmedya-sites' ), __( 'The six we are asked most.', 'pumpmedya-sites' ) ),
				pumppress_sites_chauffeur_faq_list(),
			)
		),
		false,
		true
	),

	pumppress_sites_chauffeur_band(
		__( 'Send us the route. You will have a price the same hour.', 'pumpmedya-sites' ),
		array( __( 'Request a fixed price', 'pumpmedya-sites' ), pumppress_sites_chauffeur_url( 'contact' ) )
	),
);

echo pumppress_sites_join( $pumppress_sites_chauffeur_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts in includes/sections.php.
