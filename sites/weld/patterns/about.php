<?php
/**
 * Title: Tyne Fabrications about
 * Description: About page of a structural steel fabricator: the shop, shop figures, the people, the plant list, the safety board, apprenticeships and an invitation to visit.
 * Categories: pumpmedya-sites
 * Keywords: steel fabrication, about, team, plant list, safety
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

/* translators: %s: phone number. */
$pumppress_sites_weld_call = sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_weld_phone() );

$pumppress_sites_weld_blocks = array(
	pumppress_sites_weld_page_header(
		__( 'About the shop', 'pumpmedya-sites' ),
		__( 'Forty years on the same stretch of river.', 'pumpmedya-sites' ),
		__( 'Tyne Fabrications has fabricated steel at Walker Riverside since 1986. Sixty-one people, 2,800 m² under two 10 tonne cranes, and a plate that goes out of the door with a certificate attached to it.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_weld_image( 'mezzanine.svg', __( 'The fabrication bay at Walker Riverside', 'pumpmedya-sites' ) ),
			pumppress_sites_join(
				array(
					pumppress_sites_heading( __( 'We would rather price it properly than win it cheap.', 'pumpmedya-sites' ) ),
					pumppress_sites_lead( __( 'Most of our work comes from four or five main contractors who have used us for a decade. That relationship only holds if the take-off is honest, the approval drawings are right and the wagon turns up in the sequence the erection gang asked for. So that is what we manage, week by week, on a board everyone can see.', 'pumpmedya-sites' ) ),
					pumppress_sites_weld_stat_row(),
				)
			),
			'50%',
			'center'
		),
		'',
		false,
		'',
		false
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_weld_intro( __( 'Who runs it', 'pumpmedya-sites' ), __( 'The four people you will deal with.', 'pumpmedya-sites' ) ),
				pumppress_sites_weld_team(),
			)
		),
		'surface'
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_weld_intro(
					__( 'Plant list', 'pumpmedya-sites' ),
					__( 'What is on the floor.', 'pumpmedya-sites' ),
					__( 'If a job needs something we do not have, we say so and tell you who does. Capacity below is the shop as it stands today.', 'pumpmedya-sites' )
				),
				pumppress_sites_weld_plant_table(),
			)
		)
	),

	pumppress_sites_weld_safety_band(
		__( 'Safety', 'pumpmedya-sites' ),
		__( 'The board by the door.', 'pumpmedya-sites' ),
		__( 'These four numbers are painted on a board at the entrance to the bay and updated every Monday morning. They are the first thing anyone sees on the way in.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_join(
				array(
					pumppress_sites_weld_intro(
						__( 'Apprenticeships', 'pumpmedya-sites' ),
						__( 'Six apprentices on the books.', 'pumpmedya-sites' ),
						__( 'We take two plating and welding apprentices a year through the local college and keep them. Half our supervisors started that way, including the managing director. It is why our coding renewals pass first time and why the shop runs quietly.', 'pumpmedya-sites' )
					),
					pumppress_sites_buttons( array( pumppress_sites_weld_button( __( 'Talk to us about a job', 'pumpmedya-sites' ), pumppress_sites_weld_url( 'contact' ), 'line' ) ), '40' ),
				)
			),
			pumppress_sites_weld_image( 'crew.svg', __( 'Fabricators on the shop floor', 'pumpmedya-sites' ) ),
			'50%',
			'center'
		),
		'surface',
		false,
		'',
		false
	),

	pumppress_sites_weld_band(
		__( 'Come and see the bay.', 'pumpmedya-sites' ),
		__( 'Contractors and engineers are welcome to walk the shop before they place an order. Ring ahead so we can get you a helmet.', 'pumpmedya-sites' ),
		$pumppress_sites_weld_call,
		pumppress_sites_weld_phone_href()
	),
);

echo pumppress_sites_join( $pumppress_sites_weld_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts in includes/sections.php.
