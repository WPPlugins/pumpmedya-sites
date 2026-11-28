<?php
/**
 * Title: Brightside Dental contact
 * Description: Contact page of a private dental practice: what to book with call and email buttons, contact details, a map placeholder, opening hours and questions.
 * Categories: pumpmedya-sites
 * Keywords: dentist, contact, booking, opening hours, faq
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

/* translators: %s: phone number. */
$pumppress_sites_molar_call = sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_molar_phone() );

$pumppress_sites_molar_blocks = array(
	pumppress_sites_molar_page_header(
		__( 'Book an appointment', 'pumpmedya-sites' ),
		__( 'New patients welcome, £45 for the first examination.', 'pumpmedya-sites' ),
		/* translators: %s: emergency phone number. */
		sprintf( __( 'Send the request and reception replies within one working day with two or three times to choose from. If you are in pain, phone %s instead and ask for a same-day slot.', 'pumpmedya-sites' ), pumppress_sites_molar_emergency() )
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_molar_request_card(),
			pumppress_sites_join(
				array(
					pumppress_sites_heading( __( 'Find us on Otley Road.', 'pumpmedya-sites' ) ),
					pumppress_sites_lead( __( 'Opposite the Arndale Centre, two doors up from the post office. The number 1 and 6 buses stop outside.', 'pumpmedya-sites' ) ),
					pumppress_sites_molar_contact_list(),
					pumppress_sites_molar_map(),
				)
			),
			'50%'
		),
		'',
		false,
		'',
		false
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_molar_intro(
					__( 'Opening hours', 'pumpmedya-sites' ),
					__( 'Open until 19:00 on weeknights.', 'pumpmedya-sites' )
				),
				pumppress_sites_molar_hours_tiles(),
				pumppress_sites_lead( __( 'Emergency slots are held back every morning and on Saturday. Outside opening hours the emergency line gives you the on-call dentist for the practice.', 'pumpmedya-sites' ) ),
			)
		),
		'surface-soft'
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_molar_intro(
					__( 'Before you book', 'pumpmedya-sites' ),
					__( 'Questions we get asked at the desk.', 'pumpmedya-sites' )
				),
				pumppress_sites_molar_faq_list(),
			)
		),
		'',
		true
	),

	pumppress_sites_molar_band(
		__( 'Would you rather just ring us?', 'pumpmedya-sites' ),
		__( 'Reception is on the phone from 8:00 on weekdays and 9:00 on Saturday.', 'pumpmedya-sites' ),
		pumppress_sites_molar_buttons(
			array(
				pumppress_sites_molar_button( $pumppress_sites_molar_call, pumppress_sites_molar_phone_href(), 'ink', 'lg' ),
				pumppress_sites_molar_button( __( 'See prices first', 'pumpmedya-sites' ), pumppress_sites_molar_url( 'treatments' ), 'ghost', 'lg' ),
			),
			''
		)
	),
);

return pumppress_sites_join( $pumppress_sites_molar_blocks );
