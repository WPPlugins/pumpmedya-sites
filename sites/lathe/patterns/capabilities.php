<?php
/**
 * Title: Calder Precision capabilities
 * Description: Capabilities page of a precision machining shop: one row per process with envelope, tolerance, rate and lead time, the machine list, materials and questions.
 * Categories: pumpmedya-sites
 * Keywords: machining, capabilities, machines, materials, faq
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_lathe_machines = array(
	array( __( 'Hermle C 42 U', 'pumpmedya-sites' ), __( 'Milling', 'pumpmedya-sites' ), __( '5-axis, 1,050 x 850 x 700 mm, 32 pallets', 'pumpmedya-sites' ), '2', '2021' ),
	array( __( 'Haas UMC-750', 'pumpmedya-sites' ), __( 'Milling', 'pumpmedya-sites' ), __( '5-axis, 762 x 508 x 508 mm, 12,000 rpm', 'pumpmedya-sites' ), '2', '2019' ),
	array( __( 'Mazak Integrex i-200', 'pumpmedya-sites' ), __( 'Turning', 'pumpmedya-sites' ), __( 'Mill-turn, dia. 400 x 1,100 mm, sub-spindle', 'pumpmedya-sites' ), '1', '2022' ),
	array( __( 'Doosan Puma 2600SY', 'pumpmedya-sites' ), __( 'Turning', 'pumpmedya-sites' ), __( 'Y axis, bar feed to 65 mm', 'pumpmedya-sites' ), '2', '2018' ),
	array( __( 'Studer S33', 'pumpmedya-sites' ), __( 'Grinding', 'pumpmedya-sites' ), __( 'Cylindrical, dia. 250 x 900 mm, CNC dress', 'pumpmedya-sites' ), '1', '2020' ),
	array( __( 'Jones & Shipman 1400', 'pumpmedya-sites' ), __( 'Grinding', 'pumpmedya-sites' ), __( 'Surface, 600 x 300 mm table', 'pumpmedya-sites' ), '2', '2016' ),
	array( __( 'Sodick VL600Q', 'pumpmedya-sites' ), __( 'EDM', 'pumpmedya-sites' ), __( 'Wire, 4-axis, 600 x 400 x 300 mm submerged', 'pumpmedya-sites' ), '1', '2021' ),
	array( __( 'Mitsubishi EA12V', 'pumpmedya-sites' ), __( 'EDM', 'pumpmedya-sites' ), __( 'Sinker with C axis, 24-position changer', 'pumpmedya-sites' ), '1', '2017' ),
	array( __( 'Zeiss Contura G2', 'pumpmedya-sites' ), __( 'Inspection', 'pumpmedya-sites' ), __( 'CMM 900 x 700 x 600 mm, 1.8 + L/350 µm', 'pumpmedya-sites' ), '1', '2023' ),
	array( __( 'Mitutoyo SJ-410', 'pumpmedya-sites' ), __( 'Inspection', 'pumpmedya-sites' ), __( 'Surface roughness, Ra 0.02 to 100 µm', 'pumpmedya-sites' ), '1', '2020' ),
);

$pumppress_sites_lathe_rows = '';
foreach ( $pumppress_sites_lathe_machines as $pumppress_sites_lathe_machine ) {
	$pumppress_sites_lathe_rows .= '<tr><th scope="row"><strong>' . pumppress_sites_text( $pumppress_sites_lathe_machine[0] ) . '</strong><br><mark style="background-color:transparent" class="has-inline-color has-accent-deep-color">' . pumppress_sites_text( $pumppress_sites_lathe_machine[1] ) . '</mark></th><td>' . pumppress_sites_text( $pumppress_sites_lathe_machine[2] ) . '</td><td>' . pumppress_sites_text( $pumppress_sites_lathe_machine[3] ) . '</td><td>' . pumppress_sites_text( $pumppress_sites_lathe_machine[4] ) . '</td></tr>';
}

$pumppress_sites_lathe_table = '<!-- wp:table {"hasFixedLayout":false,"className":"calder-plant"} -->' . "\n"
	. '<figure class="wp-block-table calder-plant"><table><thead><tr><th scope="col">' . pumppress_sites_text( __( 'Machine', 'pumpmedya-sites' ) ) . '</th><th scope="col">' . pumppress_sites_text( __( 'Specification', 'pumpmedya-sites' ) ) . '</th><th scope="col">' . pumppress_sites_text( __( 'Qty', 'pumpmedya-sites' ) ) . '</th><th scope="col">' . pumppress_sites_text( __( 'Installed', 'pumpmedya-sites' ) ) . '</th></tr></thead>'
	. '<tbody>' . $pumppress_sites_lathe_rows . '</tbody></table></figure>'
	. "\n<!-- /wp:table -->";

$pumppress_sites_lathe_faqs = array(
	array( __( 'What is the minimum order?', 'pumpmedya-sites' ), __( 'One part. The toolroom exists for one-offs and prototypes, and the same programmer takes it through to production when the drawing settles.', 'pumpmedya-sites' ) ),
	array( __( 'How fast can you turn a job round?', 'pumpmedya-sites' ), __( 'Standard lead time is 10 working days from order. We keep one machining centre and one turning cell free for breakdown work, which usually means three days.', 'pumpmedya-sites' ) ),
	array( __( 'Do you hold stock for call-off?', 'pumpmedya-sites' ), __( 'Yes. We run scheduled call-off for eleven customers, machine to a rolling forecast and hold finished stock in our racking at no charge for up to twelve weeks.', 'pumpmedya-sites' ) ),
	array( __( 'Can you work to our quality system?', 'pumpmedya-sites' ), __( 'We are ISO 9001:2015 certified and work to customer-specific quality clauses, including source inspection and lot traceability back to the mill certificate.', 'pumpmedya-sites' ) ),
	array( __( 'What files do you need for a quote?', 'pumpmedya-sites' ), __( 'A 3D model plus a dimensioned drawing with tolerances, finishes and any critical characteristics marked. A PDF alone is fine for simple turned parts.', 'pumpmedya-sites' ) ),
	array( __( 'Do you handle finishing?', 'pumpmedya-sites' ), __( 'Anodising, black oxide, nitriding, heat treatment and passivation are managed through approved subcontractors on our own purchase orders, with certificates collated into one pack.', 'pumpmedya-sites' ) ),
);

$pumppress_sites_lathe_faq_blocks = array();
foreach ( $pumppress_sites_lathe_faqs as $pumppress_sites_lathe_faq ) {
	$pumppress_sites_lathe_faq_blocks[] = pumppress_sites_lathe_group(
		pumppress_sites_lathe_heading( pumppress_sites_text( $pumppress_sites_lathe_faq[0] ), 3, '17px' ) . "\n\n"
			. pumppress_sites_paragraph( pumppress_sites_text( $pumppress_sites_lathe_faq[1] ), 'muted', 'small' ),
		array(
			'sides' => array( 'top' => array( 'var:preset|color|line', '1px', 'solid' ) ),
			'pad'   => array( '16px' ),
			'gap'   => '8px',
		)
	);
}

$pumppress_sites_lathe_blocks = array(
	pumppress_sites_lathe_page_header(
		__( 'Capabilities', 'pumpmedya-sites' ),
		__( 'Envelope, tolerance, lead time. In that order.', 'pumpmedya-sites' ),
		__( 'The numbers below are what the machines hold in production, not what the brochure says they can reach. Hourly rates are indicative; jobs are priced per batch against the route the part actually needs.', 'pumpmedya-sites' )
	),

	pumppress_sites_lathe_section( pumppress_sites_lathe_capability_rows() ),

	pumppress_sites_lathe_section(
		pumppress_sites_join(
			array(
				pumppress_sites_lathe_head(
					__( 'Sec. 01 / Plant', 'pumpmedya-sites' ),
					__( 'The machine list, in full.', 'pumpmedya-sites' ),
					__( 'Every machine on this list is in the building and on a planned maintenance schedule, and nothing on it is subcontracted out.', 'pumpmedya-sites' )
				),
				pumppress_sites_lathe_group( $pumppress_sites_lathe_table, array( 'mt' => '34px' ) ),
			)
		),
		'surface'
	),

	pumppress_sites_lathe_section(
		pumppress_sites_join(
			array(
				pumppress_sites_lathe_head(
					__( 'Sec. 02 / Materials', 'pumpmedya-sites' ),
					__( 'Materials we run every week.', 'pumpmedya-sites' ),
					__( 'Anything else is a phone call to the stockholder rather than a problem. Finishing, heat treatment and plating are managed through approved subcontractors on our purchase orders.', 'pumpmedya-sites' )
				),
				pumppress_sites_lathe_tags( pumppress_sites_lathe_materials() ),
			)
		)
	),

	pumppress_sites_lathe_section(
		pumppress_sites_join(
			array(
				pumppress_sites_lathe_head( __( 'Sec. 03 / Questions', 'pumpmedya-sites' ), __( 'What buyers ask before the first order.', 'pumpmedya-sites' ) ),
				pumppress_sites_grid( implode( "\n\n", $pumppress_sites_lathe_faq_blocks ), 2, '20rem', '', '28px' ),
			)
		),
		'surface'
	),

	pumppress_sites_lathe_band( __( 'Not sure which process suits the part?', 'pumpmedya-sites' ), __( 'Send the model and let the estimator work it out.', 'pumpmedya-sites' ), __( 'Send a drawing', 'pumpmedya-sites' ) ),
);

echo pumppress_sites_join( $pumppress_sites_lathe_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts in includes/sections.php.
