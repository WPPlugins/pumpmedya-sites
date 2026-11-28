<?php
/**
 * Title: Quill contact
 * Description: Contact page of a high street law firm: call back request, office details, a map placeholder, questions and a call band.
 * Categories: pumpmedya-sites
 * Keywords: law firm, contact, call back, office, faq
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

/* translators: %s: phone number. */
$pumppress_sites_quill_call = sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_quill_phone() );

$pumppress_sites_quill_request = pumppress_sites_quill_group(
	pumppress_sites_join(
		array(
			pumppress_sites_quill_h( pumppress_sites_text( __( 'Ask us to call you back', 'pumpmedya-sites' ) ), 3 ),
			pumppress_sites_paragraph( pumppress_sites_text( __( 'Ring the office or send us an email with your name, a phone number and what has happened. Tell us the dates, the name of the other side if there is one, and any deadline you are working to.', 'pumpmedya-sites' ) ), 'muted', '' ),
			pumppress_sites_paragraph( pumppress_sites_text( __( 'We will run a conflict check before giving advice.', 'pumpmedya-sites' ) ), 'muted', '' ),
			pumppress_sites_buttons(
				array(
					pumppress_sites_quill_button( $pumppress_sites_quill_call, pumppress_sites_quill_phone_href() ),
					pumppress_sites_quill_button( __( 'Email us', 'pumpmedya-sites' ), 'mailto:' . pumppress_sites_quill_email(), 'line' ),
				),
				'30'
			),
			pumppress_sites_paragraph( pumppress_sites_text( __( 'We reply within one working day. Nothing you send us is privileged until we have confirmed we can act for you.', 'pumpmedya-sites' ) ), 'subtle', 'x-small' ),
		)
	),
	array(
		'bg'     => 'surface',
		'border' => array( 'all' => array( '1px', 'solid', 'hair' ) ),
		'pad'    => array(
			'top'    => '26px',
			'right'  => '26px',
			'bottom' => '26px',
			'left'   => '26px',
		),
		'gap'    => '16px',
	)
);

$pumppress_sites_quill_details = array();
foreach (
	array(
		array( __( 'Phone', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_quill_phone_href() ) . '">' . pumppress_sites_text( pumppress_sites_quill_phone() ) . '</a>' ),
		array( __( 'Email', 'pumpmedya-sites' ), '<a href="mailto:' . esc_attr( pumppress_sites_quill_email() ) . '">' . pumppress_sites_text( pumppress_sites_quill_email() ) . '</a>' ),
		array( __( 'Address', 'pumpmedya-sites' ), pumppress_sites_text( __( '14 Upper St Giles Street, Norwich NR2 1LT', 'pumpmedya-sites' ) ) ),
		array( __( 'Hours', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Mon to Fri 9:00 to 17:30. Evening and Saturday appointments by arrangement.', 'pumpmedya-sites' ) ) ),
		array( __( 'Parking', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Two visitor spaces on Cow Hill. St Giles multi-storey is a three minute walk.', 'pumpmedya-sites' ) ) ),
		array( __( 'Regulated by', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Solicitors Regulation Authority. SRA number 812440.', 'pumpmedya-sites' ) ) ),
	) as $pumppress_sites_quill_detail
) {
	$pumppress_sites_quill_details[] = pumppress_sites_quill_row(
		pumppress_sites_quill_p( pumppress_sites_text( $pumppress_sites_quill_detail[0] ), array( 'color' => 'subtle', 'px' => '12px', 'ls' => '0.14em', 'upper' => true ) ),
		pumppress_sites_quill_p( $pumppress_sites_quill_detail[1] ),
		'130px'
	);
}

$pumppress_sites_quill_map = pumppress_sites_quill_group(
	pumppress_sites_quill_p( pumppress_sites_text( __( 'Google Map embed goes here', 'pumpmedya-sites' ) ), array( 'color' => 'subtle', 'size' => 'x-small', 'ls' => '0.16em', 'upper' => true, 'center' => true ) ),
	array(
		'bg'     => 'parchment-dark',
		'class'  => 'quill-map',
		'border' => array( 'all' => array( '1px', 'dashed', 'hair' ) ),
		'margin' => '26px',
		'layout' => '{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}',
	)
);

$pumppress_sites_quill_blocks = array(
	pumppress_sites_quill_page_header(
		__( 'Contact', 'pumpmedya-sites' ),
		pumppress_sites_quill_title_html( __( 'Call, write, or', 'pumpmedya-sites' ), __( 'come in.', 'pumpmedya-sites' ) ),
		__( 'Reception answers the phone between 9:00 and 17:30. If the solicitor you need is with a client, you will get a time when they will ring you back, not a promise to pass it on.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			$pumppress_sites_quill_request,
			pumppress_sites_join(
				array(
					pumppress_sites_heading( __( 'The office.', 'pumpmedya-sites' ) ),
					pumppress_sites_lead( __( 'We are a two minute walk from the top of Pottergate, opposite the church. Ground floor meeting rooms with step free access, and a hearing loop at reception.', 'pumpmedya-sites' ) ),
					pumppress_sites_quill_group(
						implode( "\n\n", $pumppress_sites_quill_details ),
						array(
							'class'  => 'quill-details',
							'border' => array( 'top' => array( '1px', 'solid', 'hair' ) ),
							'margin' => '24px',
						)
					),
					$pumppress_sites_quill_map,
				)
			),
			'52%'
		),
		'',
		false,
		'',
		false
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_quill_eyebrow( __( 'Before you ring', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'Answers to the questions we hear most.', 'pumpmedya-sites' ) ),
				pumppress_sites_quill_faqs(),
			)
		),
		'surface'
	),

	pumppress_sites_quill_band(
		__( 'Working to a deadline?', 'pumpmedya-sites' ),
		__( 'Say so when you call. Tribunal claims, reservation expiries and court dates go to the front of the queue.', 'pumpmedya-sites' ),
		array( pumppress_sites_quill_button( pumppress_sites_quill_phone(), pumppress_sites_quill_phone_href(), 'paper' ) )
	),
);

return pumppress_sites_join( $pumppress_sites_quill_blocks );
