<?php
/**
 * Title: Beacon home
 * Description: Front page of a managed IT firm: hero with the status board, what we watch, services, response times, per-user plans, switching steps, case files and reviews.
 * Categories: pumpmedya-sites
 * Keywords: it support, managed services, cyber security, helpdesk, microsoft 365
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_beacon_blocks = array(
	// Hero: near black ground with grid paper, text left, the status board right.
	pumppress_sites_beacon_group(
		pumppress_sites_columns( pumppress_sites_beacon_hero_text(), pumppress_sites_beacon_board(), '52%', 'center' ),
		array(
			'align'  => 'full',
			'class'  => 'beacon-hero',
			'bg'     => 'night',
			'color'  => 'base',
			'style'  => array(
				'spacing' => array(
					'margin'  => array(
						'top'    => '0',
						'bottom' => '0',
					),
					'padding' => array(
						'top'    => 'var:preset|spacing|60',
						'bottom' => 'var:preset|spacing|60',
					),
				),
			),
			'layout' => array( 'type' => 'constrained' ),
		)
	),

	pumppress_sites_beacon_ticker(),

	// What we watch.
	pumppress_sites_beacon_section(
		pumppress_sites_join(
			array(
				pumppress_sites_beacon_intro(
					__( 'What we watch', 'pumpmedya-sites' ),
					__( 'Eight things break most often. We check all of them.', 'pumpmedya-sites' ),
					__( 'Monitoring is not a dashboard nobody opens. Each check below raises a ticket on our board before it reaches yours, and each one appears in the report you get on the first working day of the month.', 'pumpmedya-sites' )
				),
				pumppress_sites_beacon_monitor_grid(),
			)
		)
	),

	// Services.
	pumppress_sites_beacon_section(
		pumppress_sites_join(
			array(
				pumppress_sites_beacon_intro(
					__( 'Services', 'pumpmedya-sites' ),
					__( 'One provider for the helpdesk, the kit and the security.', 'pumpmedya-sites' )
				),
				pumppress_sites_beacon_service_cards(),
			)
		),
		'surface'
	),

	// Response times.
	pumppress_sites_beacon_section(
		pumppress_sites_join(
			array(
				pumppress_sites_beacon_intro(
					__( 'Response times', 'pumpmedya-sites' ),
					__( 'The clock starts when you report it, not when we get to it.', 'pumpmedya-sites' ),
					__( 'These four lines are in every contract we sign. We publish how we did against them in the monthly report, including the months we missed.', 'pumpmedya-sites' ),
					true
				),
				pumppress_sites_beacon_sla_table(),
				pumppress_sites_beacon_accreditation_row( true ),
			)
		),
		'night',
		'cool'
	),

	// Pricing.
	pumppress_sites_beacon_section(
		pumppress_sites_join(
			array(
				pumppress_sites_beacon_intro(
					__( 'Pricing', 'pumpmedya-sites' ),
					__( 'Per user, per month.', 'pumpmedya-sites' ),
					__( 'No tiers that unlock the phone number, no charge for a question.', 'pumpmedya-sites' )
				),
				pumppress_sites_beacon_plan_cards(),
			)
		)
	),

	// Switching.
	pumppress_sites_beacon_section(
		pumppress_sites_join(
			array(
				pumppress_sites_beacon_intro(
					__( 'Switching', 'pumpmedya-sites' ),
					__( 'Fourteen days, and your current provider stays live throughout.', 'pumpmedya-sites' )
				),
				pumppress_sites_beacon_step_grid(),
			)
		),
		'surface'
	),

	// Case files.
	pumppress_sites_beacon_section(
		pumppress_sites_join(
			array(
				pumppress_sites_beacon_intro(
					__( 'Case files', 'pumpmedya-sites' ),
					__( 'Work from the last two years, with the numbers attached.', 'pumpmedya-sites' )
				),
				pumppress_sites_beacon_case_cards( 3 ),
				pumppress_sites_buttons( array( pumppress_sites_beacon_button( __( 'Read all six case files', 'pumpmedya-sites' ), pumppress_sites_beacon_url( 'case-files' ), 'line' ) ), '50' ),
			)
		)
	),

	// Reviews.
	pumppress_sites_beacon_section(
		pumppress_sites_join(
			array(
				pumppress_sites_beacon_intro(
					__( 'What clients say', 'pumpmedya-sites' ),
					__( 'Finance directors, not technology magazines.', 'pumpmedya-sites' )
				),
				pumppress_sites_beacon_review_cards(),
			)
		),
		'night',
		'cool'
	),

	pumppress_sites_beacon_band( __( 'Find out what is failing quietly.', 'pumpmedya-sites' ), __( 'A 30 minute call, then a two day audit with findings you keep either way.', 'pumpmedya-sites' ) ),
);

return pumppress_sites_join( $pumppress_sites_beacon_blocks );
