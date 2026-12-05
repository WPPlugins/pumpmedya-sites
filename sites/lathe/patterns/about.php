<?php
/**
 * Title: Calder Precision about
 * Description: About page of a precision machining shop: the shop, key figures, quality and inspection data, metrology and the people.
 * Categories: pumpmedya-sites
 * Keywords: machining, about, team, quality, metrology
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_lathe_team = array(
	array( __( 'Ian Whitfield', 'pumpmedya-sites' ), __( 'Managing director', 'pumpmedya-sites' ), __( 'Time served toolmaker, joined the company in 1991.', 'pumpmedya-sites' ) ),
	array( __( 'Priya Nandra', 'pumpmedya-sites' ), __( 'Head of quality', 'pumpmedya-sites' ), __( 'Runs the metrology room and the ISO 9001 system.', 'pumpmedya-sites' ) ),
	array( __( 'Mark Ellison', 'pumpmedya-sites' ), __( 'Programming manager', 'pumpmedya-sites' ), __( 'Twenty years of 5-axis toolpaths and fixture design.', 'pumpmedya-sites' ) ),
	array( __( 'Chloe Barraclough', 'pumpmedya-sites' ), __( 'Estimator', 'pumpmedya-sites' ), __( 'Prices every enquiry that lands before lunch by the end of the day.', 'pumpmedya-sites' ) ),
);

$pumppress_sites_lathe_people = array();
foreach ( $pumppress_sites_lathe_team as $pumppress_sites_lathe_person ) {
	$pumppress_sites_lathe_people[] = pumppress_sites_lathe_group(
		pumppress_sites_join(
			array(
				pumppress_sites_lathe_p( pumppress_sites_text( $pumppress_sites_lathe_person[0] ), array( 'family' => 'display', 'fs' => '17px', 'weight' => '600' ) ),
				pumppress_sites_lathe_label( $pumppress_sites_lathe_person[1], 'accent-deep' ),
				pumppress_sites_lathe_p( pumppress_sites_text( $pumppress_sites_lathe_person[2] ), array( 'color' => 'muted', 'fs' => '14px' ) ),
			)
		),
		array(
			'pad' => array( '22px', '20px', '22px', '20px' ),
			'gap' => '7px',
			'bg'  => 'base',
		)
	);
}

$pumppress_sites_lathe_blocks = array(
	pumppress_sites_lathe_page_header(
		__( 'About', 'pumpmedya-sites' ),
		__( 'A toolroom that learned to run production.', 'pumpmedya-sites' ),
		__( 'Calder started in 1978 as a two-man toolroom making press tools for the textile machinery works along the Colne Valley. The tools are still made here. So is everything the tools taught us to hold.', 'pumpmedya-sites' )
	),

	pumppress_sites_lathe_section(
		pumppress_sites_lathe_split(
			pumppress_sites_lathe_image( 'toolmaking.svg', __( 'A toolmaker fitting a press tool on the bench', 'pumpmedya-sites' ) ),
			pumppress_sites_join(
				array(
					pumppress_sites_lathe_eyebrow( __( 'The shop', 'pumpmedya-sites' ) ),
					pumppress_sites_lathe_heading( pumppress_sites_text( __( 'Thirty-one people, two shifts, one building.', 'pumpmedya-sites' ) ) ),
					pumppress_sites_lathe_lead( __( 'Estimating, programming, machining, grinding, EDM and inspection all sit within thirty metres of each other. When a first-off is out by five microns, the programmer walks to the machine rather than sending an email.', 'pumpmedya-sites' ) ),
					pumppress_sites_lathe_lead( __( 'Nine of the team have been here more than fifteen years. Four came through our own apprenticeship, and we take two apprentices a year through Kirklees College.', 'pumpmedya-sites' ) ),
					pumppress_sites_lathe_tags( array_merge( pumppress_sites_lathe_accreditations(), array( __( 'Employer liability £10m', 'pumpmedya-sites' ) ) ) ),
				)
			)
		)
	),

	pumppress_sites_lathe_figures_strip(),

	pumppress_sites_lathe_section(
		pumppress_sites_join(
			array(
				pumppress_sites_lathe_head(
					__( 'Sec. 01 / Quality', 'pumpmedya-sites' ),
					__( 'Certified, and audited by people who buy from us.', 'pumpmedya-sites' ),
					__( 'ISO 9001:2015 since 1998 and ISO 14001:2015 since 2016, both surveilled annually. Seven customers audit us on their own schedule and we hold their approvals on file. Fit For Nuclear was granted in 2022.', 'pumpmedya-sites' )
				),
				pumppress_sites_lathe_inspection_grid(),
			)
		)
	),

	pumppress_sites_lathe_section(
		pumppress_sites_lathe_split(
			pumppress_sites_join(
				array(
					pumppress_sites_lathe_eyebrow( __( 'Metrology', 'pumpmedya-sites' ) ),
					pumppress_sites_lathe_heading( pumppress_sites_text( __( 'Nothing ships that has not been measured.', 'pumpmedya-sites' ) ) ),
					pumppress_sites_lathe_lead( __( 'Every batch gets a first-off inspection before the run and a final report after it. Critical characteristics are measured on the CMM to a ballooned drawing, and the numbers go out with the parts as a PDF and a CSV your quality system can read.', 'pumpmedya-sites' ) ),
					pumppress_sites_lathe_lead( __( 'Material is traceable back to the mill certificate by lot, and we keep the records for eleven years.', 'pumpmedya-sites' ) ),
					pumppress_sites_buttons( array( pumppress_sites_lathe_button( __( 'Inspection capability', 'pumpmedya-sites' ), pumppress_sites_lathe_url( 'capabilities' ) . '#inspection', 'line', 'md' ) ) ),
				)
			),
			pumppress_sites_lathe_image( 'inspection.svg', __( 'A part being measured on the coordinate measuring machine', 'pumpmedya-sites' ) )
		),
		'surface'
	),

	pumppress_sites_lathe_section(
		pumppress_sites_join(
			array(
				pumppress_sites_lathe_head(
					__( 'Sec. 02 / People', 'pumpmedya-sites' ),
					__( 'Who you will deal with.', 'pumpmedya-sites' ),
					__( 'Small enough that you get the same four names on every job.', 'pumpmedya-sites' )
				),
				pumppress_sites_lathe_hairline_grid( $pumppress_sites_lathe_people, 4, '13rem' ),
			)
		)
	),

	pumppress_sites_lathe_band( __( 'Come and walk the floor.', 'pumpmedya-sites' ), __( 'Supplier audits and shop visits welcome, most weeks at a day\'s notice.', 'pumpmedya-sites' ), __( 'Arrange a visit', 'pumpmedya-sites' ) ),
);

echo pumppress_sites_join( $pumppress_sites_lathe_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts in includes/sections.php.
