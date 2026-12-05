<?php
/**
 * Title: Belgrave Executive Cars contact
 * Description: Contact page of a chauffeur company: a fixed price request card, contact details, a map placeholder and questions.
 * Categories: pumpmedya-sites
 * Keywords: chauffeur, contact, booking, fixed price, faq
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_chauffeur_request = pumppress_sites_chauffeur_group(
	pumppress_sites_join(
		array(
			pumppress_sites_heading( __( 'Request a fixed price', 'pumpmedya-sites' ), 3 ),
			pumppress_sites_chauffeur_group(
				pumppress_sites_chauffeur_label( __( 'Route and anything else', 'pumpmedya-sites' ), 'subtle', '10px', '0.2em' ) . "\n\n"
				. pumppress_sites_paragraph( pumppress_sites_text( __( 'Pick-up address, flight number, luggage, child seats', 'pumpmedya-sites' ) ), 'muted', '' ),
				array( 'gap' => '6px' )
			),
			pumppress_sites_buttons(
				array(
					pumppress_sites_chauffeur_button( pumppress_sites_chauffeur_call_label(), pumppress_sites_chauffeur_phone_href(), 'champ', true ),
					pumppress_sites_chauffeur_button( __( 'WhatsApp us', 'pumpmedya-sites' ), pumppress_sites_chauffeur_whatsapp(), 'line', true ),
				),
				'30'
			),
			pumppress_sites_chauffeur_p(
				esc_html__( 'We reply within 15 minutes between 06:00 and midnight, and within the hour overnight.', 'pumpmedya-sites' ),
				array(
					'color' => 'subtle',
					'type'  => array( 'fontSize' => '12px' ),
				)
			),
		)
	),
	array(
		'background' => 'surface',
		'border'     => array(
			'color' => 'var:preset|color|line',
			'style' => 'solid',
			'width' => '1px',
		),
		'padding'    => array(
			'top'    => '28px',
			'right'  => '28px',
			'bottom' => '28px',
			'left'   => '28px',
		),
		'gap'        => '18px',
	)
);

$pumppress_sites_chauffeur_details = array();
foreach (
	array(
		array( __( 'Duty office', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_chauffeur_phone_href() ) . '">' . pumppress_sites_text( pumppress_sites_chauffeur_phone() ) . '</a>' ),
		array( __( 'WhatsApp', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_chauffeur_whatsapp() ) . '">' . pumppress_sites_text( __( 'Message the office', 'pumpmedya-sites' ) ) . '</a>' ),
		array( __( 'Email', 'pumpmedya-sites' ), '<a href="mailto:bookings@belgraveexec.example">bookings@belgraveexec.example</a>' ),
		array( __( 'Hours', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Duty office staffed 24 hours, every day of the year', 'pumpmedya-sites' ) ) ),
		array( __( 'Address', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Suite 12, Bath Road Business Centre, Longford, West Drayton UB7 0EB', 'pumpmedya-sites' ) ) ),
		array( __( 'Accounts', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Six journeys a month opens an account. No joining fee.', 'pumpmedya-sites' ) ) ),
	) as $pumppress_sites_chauffeur_detail
) {
	$pumppress_sites_chauffeur_details[] = pumppress_sites_chauffeur_group(
		pumppress_sites_chauffeur_label( $pumppress_sites_chauffeur_detail[0], 'subtle', '11px', '0.2em' ) . "\n\n"
		. pumppress_sites_chauffeur_p( $pumppress_sites_chauffeur_detail[1], array( 'class' => 'chauffeur-detail-value' ) ),
		array(
			'class'   => 'chauffeur-detail',
			'border'  => array( 'bottom' => pumppress_sites_chauffeur_rule() ),
			'padding' => array(
				'top'    => '16px',
				'bottom' => '16px',
			),
			'gap'     => '18px',
			'layout'  => array(
				'type'     => 'flex',
				'flexWrap' => 'nowrap',
			),
		)
	);
}

$pumppress_sites_chauffeur_map = pumppress_sites_chauffeur_group(
	pumppress_sites_chauffeur_label( __( 'Google Map embed goes here', 'pumpmedya-sites' ), 'subtle', '11px', '0.22em' ),
	array(
		'background' => 'surface',
		'border'     => array(
			'color' => 'var:preset|color|line',
			'style' => 'solid',
			'width' => '1px',
		),
		'min_height' => '260px',
		'margin'     => array( 'top' => '26px' ),
		'layout'     => array(
			'type'              => 'flex',
			'orientation'       => 'vertical',
			'justifyContent'    => 'center',
			'verticalAlignment' => 'center',
		),
	)
);

$pumppress_sites_chauffeur_blocks = array(
	pumppress_sites_chauffeur_page_header(
		__( 'Contact', 'pumpmedya-sites' ),
		__( 'Tell us the route. We will send a fixed price.', 'pumpmedya-sites' ),
		__( 'Call the duty office at any hour, or send us the route and we will come back with a written price. For same day work the phone is quicker.', 'pumpmedya-sites' )
	),

	pumppress_sites_chauffeur_section(
		pumppress_sites_columns(
			$pumppress_sites_chauffeur_request,
			pumppress_sites_join(
				array(
					pumppress_sites_heading( __( 'Or reach us directly.', 'pumpmedya-sites' ) ),
					pumppress_sites_chauffeur_group(
						implode( "\n\n", $pumppress_sites_chauffeur_details ),
						array(
							'border' => array( 'top' => pumppress_sites_chauffeur_rule() ),
							'margin' => array( 'top' => '26px' ),
							'gap'    => '0',
						)
					),
					$pumppress_sites_chauffeur_map,
				)
			),
			'52%'
		),
		false,
		false,
		'',
		false
	),

	pumppress_sites_chauffeur_section(
		pumppress_sites_join(
			array(
				pumppress_sites_chauffeur_intro( __( 'Before you book', 'pumpmedya-sites' ), __( 'Questions we are asked most.', 'pumpmedya-sites' ) ),
				pumppress_sites_chauffeur_faq_list(),
			)
		),
		false,
		true
	),

	pumppress_sites_chauffeur_band(
		__( 'The duty office is awake.', 'pumpmedya-sites' ),
		array( __( 'WhatsApp us', 'pumpmedya-sites' ), pumppress_sites_chauffeur_whatsapp() )
	),
);

echo pumppress_sites_join( $pumppress_sites_chauffeur_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts in includes/sections.php.
