<?php
/**
 * Title: Calder Precision home
 * Description: Front page of a precision machining shop: hero with a capability title block, key figures, process cards, tolerance bands, a quotation request, the order route, recent parts and materials.
 * Categories: pumpmedya-sites
 * Keywords: machining, engineering, cnc, toolmaking, manufacturing
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_lathe_marks = array();
foreach (
	array(
		__( 'ISO 9001:2015', 'pumpmedya-sites' ),
		__( 'Fit For Nuclear', 'pumpmedya-sites' ),
		__( 'Quote in 24 hours', 'pumpmedya-sites' ),
	) as $pumppress_sites_lathe_mark
) {
	$pumppress_sites_lathe_marks[] = pumppress_sites_lathe_label( $pumppress_sites_lathe_mark, 'subtle', '12px', '0.1em' );
}

$pumppress_sites_lathe_hero_text = pumppress_sites_join(
	array(
		pumppress_sites_lathe_eyebrow( __( 'Huddersfield and West Yorkshire · Est. 1978', 'pumpmedya-sites' ) ),
		pumppress_sites_lathe_heading( pumppress_sites_text( __( 'Send the drawing today. Get the price and the date', 'pumpmedya-sites' ) ) . ' ' . pumppress_sites_lathe_em( __( 'tomorrow.', 'pumpmedya-sites' ) ), 1 ),
		pumppress_sites_lathe_group(
			pumppress_sites_lathe_p( pumppress_sites_text( __( '0.002 mm', 'pumpmedya-sites' ) ), array( 'color' => 'subtle', 'family' => 'mono', 'fs' => '11px', 'ls' => '0.12em', 'align' => 'center' ) ),
			array( 'class' => 'calder-dim' )
		),
		pumppress_sites_lathe_lead( __( 'Subcontract milling, turning, grinding, EDM and toolmaking from one shop floor in Huddersfield. One part or twenty thousand, held to two microns where the drawing says so.', 'pumpmedya-sites' ) ),
		pumppress_sites_buttons(
			array(
				pumppress_sites_lathe_button( __( 'Upload a drawing', 'pumpmedya-sites' ), '#rfq' ),
				pumppress_sites_lathe_button( __( 'See the capability list', 'pumpmedya-sites' ), pumppress_sites_lathe_url( 'capabilities' ), 'line' ),
			),
			'40'
		),
		pumppress_sites_lathe_group(
			implode( "\n\n", $pumppress_sites_lathe_marks ),
			array(
				'class'  => 'calder-marks',
				'mt'     => '26px',
				'gap'    => '18px',
				'layout' => '{"type":"flex","flexWrap":"wrap"}',
			)
		),
	)
);

$pumppress_sites_lathe_get_back = array(
	__( 'Price per batch', 'pumpmedya-sites' ),
	__( 'Process route', 'pumpmedya-sites' ),
	__( 'Lead time and dispatch date', 'pumpmedya-sites' ),
	__( 'Material and certificate cost', 'pumpmedya-sites' ),
	__( 'Tooling, where it applies', 'pumpmedya-sites' ),
	__( 'Design-for-manufacture notes', 'pumpmedya-sites' ),
);

/* translators: %s: phone number, as a link. */
$pumppress_sites_lathe_call_chloe = sprintf( esc_html__( 'Prefer to talk it through first? Call the shop on %s and ask for Chloe.', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_lathe_phone_href() ) . '">' . esc_html( pumppress_sites_lathe_phone() ) . '</a>' );

$pumppress_sites_lathe_blocks = array(
	// Hero: a drawing sheet, copy left, the title block right.
	pumppress_sites_lathe_group(
		pumppress_sites_columns( $pumppress_sites_lathe_hero_text, pumppress_sites_lathe_title_block(), '53%', 'center' ),
		array(
			'align'    => 'full',
			'gradient' => pumppress_sites_lathe_grid_bg( '#3c414814', '#ffffff' ),
			'mt'       => '0',
			'mb'       => '0',
			'pad'      => array( 'var:preset|spacing|60', '', 'var:preset|spacing|60' ),
			'layout'   => '{"type":"constrained"}',
		)
	),

	pumppress_sites_lathe_figures_strip(),

	// Sec. 01: capability.
	pumppress_sites_lathe_section(
		pumppress_sites_join(
			array(
				pumppress_sites_lathe_head(
					__( 'Sec. 01 / Capability', 'pumpmedya-sites' ),
					__( 'Six processes, one goods-in door.', 'pumpmedya-sites' ),
					__( 'Nothing leaves the building for machining, so nobody is waiting on a courier or a subcontractor\'s schedule. Rates below are indicative; every enquiry is priced against its own route.', 'pumpmedya-sites' )
				),
				pumppress_sites_lathe_group( pumppress_sites_lathe_capability_cards(), array( 'mt' => '38px' ) ),
			)
		)
	),

	// Sec. 02: tolerance.
	pumppress_sites_lathe_section(
		pumppress_sites_join(
			array(
				pumppress_sites_lathe_head(
					__( 'Sec. 02 / Tolerance', 'pumpmedya-sites' ),
					__( 'How tight is tight?', 'pumpmedya-sites' ),
					__( 'Buyers ask for microns without a feel for them.', 'pumpmedya-sites' )
				),
				pumppress_sites_lathe_group(
					pumppress_sites_lathe_split(
						pumppress_sites_lathe_tolerance_card(),
						pumppress_sites_join(
							array(
								pumppress_sites_lathe_heading( pumppress_sites_text( __( 'Measured in a room held at 20 degrees.', 'pumpmedya-sites' ) ), 3 ),
								pumppress_sites_lathe_lead( __( 'Parts come off the machine warm, so they rest before they are measured. The metrology room is temperature controlled and humidity logged, and every gauge in it is on a twelve month calibration cycle.', 'pumpmedya-sites' ) ),
								pumppress_sites_lathe_inspection_grid( '26px', '9rem' ),
							)
						)
					),
					array( 'mt' => '38px' )
				),
			)
		),
		'surface'
	),

	// Sec. 03: request a quotation.
	pumppress_sites_lathe_section(
		pumppress_sites_join(
			array(
				pumppress_sites_lathe_head(
					__( 'Sec. 03 / RFQ', 'pumpmedya-sites' ),
					__( 'Upload a drawing and we will price it by this time tomorrow.', 'pumpmedya-sites' ),
					__( 'STEP, IGES, Parasolid, DXF or a dimensioned PDF. Tell us the quantity, the material and the tightest tolerance on the part, and an estimator will come back with the price, the route and a date.', 'pumpmedya-sites' ),
					true
				),
				pumppress_sites_lathe_group(
					pumppress_sites_lathe_split(
						pumppress_sites_lathe_rfq_card(),
						pumppress_sites_join(
							array(
								pumppress_sites_lathe_heading( pumppress_sites_text( __( 'What you get back', 'pumpmedya-sites' ) ), 3 ),
								pumppress_sites_lathe_lead( __( 'A priced quotation with the process route written out line by line, so you can see where the hours sit and where a change to the drawing would save you money.', 'pumpmedya-sites' ), 'on-steel' ),
								pumppress_sites_lathe_tags( $pumppress_sites_lathe_get_back, true ),
								pumppress_sites_lathe_p( $pumppress_sites_lathe_call_chloe, array( 'color' => 'on-steel', 'size' => 'lead' ) ),
							)
						),
						'top'
					),
					array( 'mt' => '38px' )
				),
			)
		),
		'steel',
		'rfq'
	),

	// Sec. 04: route.
	pumppress_sites_lathe_section(
		pumppress_sites_join(
			array(
				pumppress_sites_lathe_head( __( 'Sec. 04 / Route', 'pumpmedya-sites' ), __( 'From your file to your goods-in bay.', 'pumpmedya-sites' ) ),
				pumppress_sites_lathe_steps(),
			)
		)
	),

	// Sec. 05: parts.
	pumppress_sites_lathe_section(
		pumppress_sites_join(
			array(
				pumppress_sites_lathe_head(
					__( 'Sec. 05 / Parts', 'pumpmedya-sites' ),
					__( 'Recent work off the floor.', 'pumpmedya-sites' ),
					__( 'Photographed as they left inspection. Materials and tolerances as machined, quantities as ordered.', 'pumpmedya-sites' )
				),
				pumppress_sites_lathe_group( pumppress_sites_lathe_part_cards( 3, false ), array( 'mt' => '38px' ) ),
				pumppress_sites_buttons( array( pumppress_sites_lathe_button( __( 'See all parts', 'pumpmedya-sites' ), pumppress_sites_lathe_url( 'parts' ), 'line', 'md' ) ), '40' ),
			)
		),
		'surface'
	),

	// Sec. 06: materials.
	pumppress_sites_lathe_section(
		pumppress_sites_join(
			array(
				pumppress_sites_lathe_head(
					__( 'Sec. 06 / Materials', 'pumpmedya-sites' ),
					__( 'What we cut, and who we cut it for.', 'pumpmedya-sites' ),
					__( 'Bar, plate and billet bought against your specification, with mill certificates collated into the delivery pack.', 'pumpmedya-sites' )
				),
				pumppress_sites_lathe_tags( pumppress_sites_lathe_materials() ),
				pumppress_sites_lathe_tags( pumppress_sites_lathe_sectors(), false, '14px' ),
			)
		)
	),

	pumppress_sites_lathe_band( __( 'Get a price on your part by tomorrow.', 'pumpmedya-sites' ), __( 'Quotations in 24 hours · Standard lead time 10 working days', 'pumpmedya-sites' ), __( 'Send a drawing', 'pumpmedya-sites' ) ),
);

echo pumppress_sites_join( $pumppress_sites_lathe_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts in includes/sections.php.
