<?php
/**
 * Title: Fenwick Autos contact
 * Description: Contact page of an MOT centre and garage: the booking card, contact details, opening hours, a map placeholder and a request card.
 * Categories: pumpmedya-sites
 * Keywords: garage, contact, booking, opening hours
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

/* translators: %s: phone number. */
$pumppress_sites_pitstop_call = sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_pitstop_phone() );

$pumppress_sites_pitstop_facts = pumppress_sites_pitstop_facts(
	array(
		array( __( 'Phone', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_pitstop_phone_href() ) . '">' . pumppress_sites_text( pumppress_sites_pitstop_phone() ) . '</a>' ),
		array( __( 'WhatsApp', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_pitstop_whatsapp() ) . '">' . pumppress_sites_text( __( 'Send a photo of the fault', 'pumpmedya-sites' ) ) . '</a>' ),
		array( __( 'Email', 'pumpmedya-sites' ), '<a href="mailto:' . esc_attr( pumppress_sites_pitstop_email() ) . '">' . pumppress_sites_text( pumppress_sites_pitstop_email() ) . '</a>' ),
		array( __( 'Garage', 'pumpmedya-sites' ), pumppress_sites_text( pumppress_sites_pitstop_address() ) ),
	)
);

$pumppress_sites_pitstop_hours = pumppress_sites_pitstop_group(
	pumppress_sites_pitstop_group(
		pumppress_sites_pitstop_label( __( 'Opening hours', 'pumpmedya-sites' ) ) . "\n\n" . pumppress_sites_pitstop_hours_rows(),
		array(
			'sides' => array( 'left' => array( 'accent', 'solid', '4px' ) ),
			'pad'   => array( 'left' => '16px' ),
			'gap'   => '2px',
		)
	),
	array( 'mt' => '16px' )
);

$pumppress_sites_pitstop_map = pumppress_sites_pitstop_group(
	pumppress_sites_pitstop_p( pumppress_sites_text( __( 'Google Map embed goes here', 'pumpmedya-sites' ) ), array( 'color' => 'subtle', 'tt' => 'uppercase', 'ls' => '0.1em', 'display' => true ) ),
	array(
		'bg'     => 'surface',
		'radius' => '4px',
		'border' => array(
			'color' => 'line',
			'width' => '2px',
			'style' => 'dashed',
		),
		'mt'     => '22px',
		'minh'   => '260px',
		'layout' => '{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}',
	)
);

$pumppress_sites_pitstop_request = pumppress_sites_pitstop_group(
	pumppress_sites_join(
		array(
			pumppress_sites_buttons(
				array(
					pumppress_sites_pitstop_button( __( 'Ask for a time', 'pumpmedya-sites' ), 'mailto:' . pumppress_sites_pitstop_email() ),
					pumppress_sites_pitstop_button( $pumppress_sites_pitstop_call, pumppress_sites_pitstop_phone_href(), 'line' ),
				),
				'30'
			),
			pumppress_sites_pitstop_p( pumppress_sites_text( __( 'We answer the phone between 8:00 and 18:00 and reply to messages the same working day.', 'pumpmedya-sites' ) ), array( 'color' => 'subtle', 'fs' => '12px', 'lh' => '1.45' ) ),
		)
	),
	array(
		'class'  => 'pitstop-form',
		'bg'     => 'surface',
		'radius' => '4px',
		'pad'    => array(
			'top'    => '26px',
			'bottom' => '26px',
			'left'   => '26px',
			'right'  => '26px',
		),
		'mt'     => '24px',
		'gap'    => '14px',
	)
);

$pumppress_sites_pitstop_blocks = array(
	pumppress_sites_pitstop_page_header(
		__( 'Contact', 'pumpmedya-sites' ),
		__( 'Book it in.', 'pumpmedya-sites' ),
		__( 'Hold a slot in the diary, send the form, or ring the desk and speak to Ellie. Whichever you pick, nothing is charged until the car is back with you.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_join(
				array(
					pumppress_sites_pitstop_booker( true ),
					$pumppress_sites_pitstop_facts,
					$pumppress_sites_pitstop_hours,
					$pumppress_sites_pitstop_map,
				)
			),
			pumppress_sites_join(
				array(
					pumppress_sites_heading( __( 'Or tell us what it is doing.', 'pumpmedya-sites' ) ),
					pumppress_sites_lead( __( 'The more you can describe the noise, the light or the smell, the closer the price on the phone will be to the price on the invoice.', 'pumpmedya-sites' ) ),
					$pumppress_sites_pitstop_request,
				)
			),
			'50%'
		),
		'',
		false,
		'',
		false
	),
);

return pumppress_sites_join( $pumppress_sites_pitstop_blocks );
