<?php
/**
 * Title: Quill case notes
 * Description: Gallery page of a high street law firm: anonymised recent matters with the time taken and the fee charged, how to read them and what clients said.
 * Categories: pumpmedya-sites
 * Keywords: law firm, case notes, matters, reviews
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_quill_matters = array(
	array( 'case-terrace.svg', __( 'Conveyancing', 'pumpmedya-sites' ), __( 'Grade II listed terrace, Norwich NR2', 'pumpmedya-sites' ), __( 'Listed building consent missing for a 2016 rear extension. Indemnity policy agreed and the sale completed on the original date.', 'pumpmedya-sites' ), __( '9 weeks', 'pumpmedya-sites' ), __( '£1,150 plus VAT', 'pumpmedya-sites' ) ),
	array( 'case-family.svg', __( 'Family', 'pumpmedya-sites' ), __( 'Financial settlement after a 19 year marriage', 'pumpmedya-sites' ), __( 'Pension sharing order over two schemes, agreed at the second mediation session. No contested hearing.', 'pumpmedya-sites' ), __( '7 months', 'pumpmedya-sites' ), __( '£4,800 plus VAT', 'pumpmedya-sites' ) ),
	array( 'case-probate.svg', __( 'Probate', 'pumpmedya-sites' ), __( 'Estate administration, four beneficiaries', 'pumpmedya-sites' ), __( 'Property, three bank accounts and a small share portfolio. Fixed fee agreed at the outset instead of a percentage of the estate.', 'pumpmedya-sites' ), __( '8 months', 'pumpmedya-sites' ), __( '£3,600 plus VAT', 'pumpmedya-sites' ) ),
	array( 'case-employment.svg', __( 'Employment', 'pumpmedya-sites' ), __( 'Settlement agreement, hospitality manager', 'pumpmedya-sites' ), __( 'Reference wording and a two month notice payment renegotiated before signature. Employer paid our fee in full.', 'pumpmedya-sites' ), __( '3 days', 'pumpmedya-sites' ), __( '£350, paid by employer', 'pumpmedya-sites' ) ),
	array( 'case-newbuild.svg', __( 'Conveyancing', 'pumpmedya-sites' ), __( 'New build purchase, shared ownership, NR7', 'pumpmedya-sites' ), __( 'Reservation expiry in 28 days. Searches expedited, lease report delivered in nine working days, exchange met the developer deadline.', 'pumpmedya-sites' ), __( '4 weeks', 'pumpmedya-sites' ), __( '£995 plus VAT', 'pumpmedya-sites' ) ),
	array( 'case-boundary.svg', __( 'Disputes', 'pumpmedya-sites' ), __( 'Boundary dispute between neighbours, Norfolk', 'pumpmedya-sites' ), __( 'Land Registry plans and a 1974 conveyance settled the line. Resolved by agreement and a fence, with no claim issued.', 'pumpmedya-sites' ), __( '11 weeks', 'pumpmedya-sites' ), __( '£2,200 plus VAT', 'pumpmedya-sites' ) ),
);

$pumppress_sites_quill_cards = array();
foreach ( $pumppress_sites_quill_matters as $pumppress_sites_quill_matter ) {
	$pumppress_sites_quill_meta = pumppress_sites_quill_group(
		pumppress_sites_quill_p( pumppress_sites_text( __( 'Time taken', 'pumpmedya-sites' ) ) . ' <strong>' . pumppress_sites_text( $pumppress_sites_quill_matter[4] ) . '</strong>', array( 'color' => 'subtle', 'px' => '13px' ) )
		. "\n\n" . pumppress_sites_quill_p( pumppress_sites_text( __( 'Fee', 'pumpmedya-sites' ) ) . ' <strong>' . pumppress_sites_text( $pumppress_sites_quill_matter[5] ) . '</strong>', array( 'color' => 'subtle', 'px' => '13px' ) ),
		array(
			'border' => array( 'top' => array( '1px', 'solid', 'line' ) ),
			'pad'    => array( 'top' => '12px' ),
			'gap'    => '12px',
			'layout' => '{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}',
		)
	);

	$pumppress_sites_quill_body = pumppress_sites_quill_group(
		pumppress_sites_join(
			array(
				pumppress_sites_quill_p( pumppress_sites_text( $pumppress_sites_quill_matter[1] ), array( 'color' => 'accent', 'px' => '12px', 'ls' => '0.16em', 'upper' => true ) ),
				pumppress_sites_quill_h( pumppress_sites_text( $pumppress_sites_quill_matter[2] ), 3, array( 'px' => '20px' ) ),
				pumppress_sites_paragraph( pumppress_sites_text( $pumppress_sites_quill_matter[3] ) ),
				$pumppress_sites_quill_meta,
			)
		),
		array(
			'class' => 'quill-matter-body',
			'pad'   => array(
				'top'    => '20px',
				'right'  => '22px',
				'bottom' => '22px',
				'left'   => '22px',
			),
			'gap'   => '8px',
		)
	);

	$pumppress_sites_quill_cards[] = pumppress_sites_quill_group(
		pumppress_sites_quill_image( $pumppress_sites_quill_matter[0], $pumppress_sites_quill_matter[2], '3/2' ) . "\n\n" . $pumppress_sites_quill_body,
		array(
			'class'  => 'quill-matter',
			'bg'     => 'surface',
			'border' => array( 'all' => array( '1px', 'solid', 'hair' ) ),
			'gap'    => '0',
		)
	);
}

$pumppress_sites_quill_blocks = array(
	pumppress_sites_quill_page_header(
		__( 'Case notes', 'pumpmedya-sites' ),
		pumppress_sites_quill_title_html( __( 'Recent matters, with the', 'pumpmedya-sites' ), __( 'fee we actually charged.', 'pumpmedya-sites' ) ),
		__( 'Anonymised at the client\'s request and with any identifying detail removed, as professional rules require. What is left is the useful part: what the problem was, how long it took and what it cost.', 'pumpmedya-sites' )
	),

	pumppress_sites_section( pumppress_sites_grid( implode( "\n\n", $pumppress_sites_quill_cards ), 3, '18rem', '', '24px' ) ),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_quill_figure( 'office.svg', __( 'The office on Upper St Giles Street, Norwich', 'pumpmedya-sites' ), __( '14 Upper St Giles Street, Norwich NR2 1LT. Two visitor spaces on Cow Hill. St Giles multi-storey is a three minute walk.', 'pumpmedya-sites' ) ),
			pumppress_sites_join(
				array(
					pumppress_sites_quill_eyebrow( __( 'How to read these', 'pumpmedya-sites' ) ),
					pumppress_sites_heading( __( 'Every one of these started with a phone call about something that felt worse than it was.', 'pumpmedya-sites' ) ),
					pumppress_sites_lead( __( 'Timescales are the real ones from our file, not best cases. Fees are what the client paid, excluding VAT and the searches, court fees and Land Registry fees we pay on their behalf. Your matter will not be identical, which is why we quote yours before we start it rather than pointing at somebody else\'s.', 'pumpmedya-sites' ) ),
					pumppress_sites_buttons( array( pumppress_sites_quill_button( __( 'See services and fees', 'pumpmedya-sites' ), pumppress_sites_quill_url( 'services' ), 'line' ) ), '50' ),
				)
			),
			'50%'
		),
		'surface',
		false,
		'',
		false
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_quill_eyebrow( __( 'In their words', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'What clients said afterwards.', 'pumpmedya-sites' ) ),
				pumppress_sites_quill_quotes(),
			)
		)
	),

	pumppress_sites_quill_band(
		__( 'Yours will have its own complication.', 'pumpmedya-sites' ),
		__( 'Tell us what it is. We will tell you whether it changes the price before you instruct us, not after.', 'pumpmedya-sites' ),
		array( pumppress_sites_quill_button( __( 'Ask for a quote', 'pumpmedya-sites' ), pumppress_sites_quill_url( 'contact' ), 'paper' ) )
	),
);

return pumppress_sites_join( $pumppress_sites_quill_blocks );
