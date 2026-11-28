<?php
/**
 * Title: Lowther Vane services
 * Description: Services page of an architecture practice: four services, the stages of a project, fees by construction cost and a fee proposal band.
 * Categories: pumpmedya-sites
 * Keywords: architecture, services, fees, stages, RIBA
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_studio_blocks = array(
	pumppress_sites_studio_page_header(
		__( 'Services', 'pumpmedya-sites' ),
		__( 'What we do, in what order, and what it costs.', 'pumpmedya-sites' ),
		__( 'Architecture and interiors under one roof, run to the RIBA Plan of Work. Fees are written down before the first drawing and explained below without small print.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_studio_intro( __( 'Services', 'pumpmedya-sites' ), __( 'Four things we are good at.', 'pumpmedya-sites' ) ),
				pumppress_sites_studio_services_list(),
			)
		)
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_studio_intro(
					__( 'Stages of a project', 'pumpmedya-sites' ),
					__( 'From the first walk to a year after handover.', 'pumpmedya-sites' ),
					__( 'We follow the RIBA Plan of Work so that you, the builder and the planners are all reading from the same sheet. You can stop at the end of any stage.', 'pumpmedya-sites' )
				),
				pumppress_sites_studio_stages_list(),
			)
		),
		'',
		true
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_studio_intro(
					__( 'How we charge', 'pumpmedya-sites' ),
					__( 'A percentage of the construction cost, agreed up front.', 'pumpmedya-sites' ),
					__( 'The feasibility stage is a fixed fee. From concept design onwards we charge a percentage of the construction cost, fixed at the start against an agreed budget, so the fee does not rise if the build does. All figures exclude VAT.', 'pumpmedya-sites' )
				),
				'<!-- wp:spacer {"height":"32px"} -->' . "\n" . '<div style="height:32px" aria-hidden="true" class="wp-block-spacer"></div>' . "\n<!-- /wp:spacer -->",
				pumppress_sites_studio_fees_table(),
				pumppress_sites_studio_fee_notes(),
			)
		),
		'',
		true
	),

	pumppress_sites_studio_band(
		__( 'Fee proposal', 'pumpmedya-sites' ),
		__( 'Want a number for your project?', 'pumpmedya-sites' ),
		__( 'Send the address and a budget band and we will come back with a written fee proposal, usually within a week of the first meeting.', 'pumpmedya-sites' ),
		__( 'Request a proposal', 'pumpmedya-sites' ),
		pumppress_sites_studio_url( 'enquire' )
	),
);

return pumppress_sites_join( $pumppress_sites_studio_blocks );
