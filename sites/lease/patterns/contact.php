<?php
/**
 * Title: Lease contact
 * Description: Contact page of a letting agency: office details, a separate repairs line, what counts as an emergency and a note for landlords.
 * Categories: pumpmedya-sites
 * Keywords: letting agent, contact, repairs, emergency
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

/* translators: %s: phone number. */
$pumppress_sites_lease_call = sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_lease_phone() );
/* translators: %s: phone number. */
$pumppress_sites_lease_call_repairs = sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_lease_repairs_phone() );

$pumppress_sites_lease_general = pumppress_sites_lease_card(
	pumppress_sites_join(
		array(
			pumppress_sites_paragraph( pumppress_sites_text( __( 'We reply within one working day. Your details stay with us and are never sold on.', 'pumpmedya-sites' ) ), 'muted', 'small' ),
			pumppress_sites_lease_contact_buttons( $pumppress_sites_lease_call, pumppress_sites_lease_phone_href(), pumppress_sites_lease_email() ),
		)
	)
);

$pumppress_sites_lease_office = pumppress_sites_lease_card(
	pumppress_sites_join(
		array(
			pumppress_sites_paragraph( pumppress_sites_text( __( '18 Durnford Street, Stonehouse, Plymouth PL1 3QL', 'pumpmedya-sites' ) ), 'muted', 'small' ),
			pumppress_sites_lease_pairs(
				array(
					array( __( 'Monday to Friday', 'pumpmedya-sites' ), pumppress_sites_text( __( '9:00 to 17:30', 'pumpmedya-sites' ) ) ),
					array( __( 'Saturday', 'pumpmedya-sites' ), pumppress_sites_text( __( '9:30 to 13:00', 'pumpmedya-sites' ) ) ),
					array( __( 'Sunday', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Closed, repairs line answered', 'pumpmedya-sites' ) ) ),
				)
			),
		)
	),
	__( 'Durnford Street office', 'pumpmedya-sites' ),
	pumppress_sites_lease_image( 'office.svg', __( 'The office on Durnford Street, Stonehouse', 'pumpmedya-sites' ), '16/9', '16px 16px 0 0' )
);

$pumppress_sites_lease_lines = pumppress_sites_lease_card(
	pumppress_sites_lease_pairs(
		array(
			array( __( 'Office', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_lease_phone_href() ) . '">' . pumppress_sites_text( pumppress_sites_lease_phone() ) . '</a>' ),
			array( __( 'Repairs', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_lease_repairs_href() ) . '">' . pumppress_sites_text( pumppress_sites_lease_repairs_phone() ) . '</a>' ),
			array( __( 'Lettings', 'pumpmedya-sites' ), '<a href="mailto:' . esc_attr( pumppress_sites_lease_email() ) . '">' . pumppress_sites_text( __( 'Email us', 'pumpmedya-sites' ) ) . '</a>' ),
			array( __( 'Repairs inbox', 'pumpmedya-sites' ), '<a href="mailto:' . esc_attr( pumppress_sites_lease_repairs_email() ) . '">' . pumppress_sites_text( __( 'Email us', 'pumpmedya-sites' ) ) . '</a>' ),
		)
	),
	__( 'Direct lines', 'pumpmedya-sites' )
);

$pumppress_sites_lease_repair_form = pumppress_sites_lease_card(
	pumppress_sites_join(
		array(
			pumppress_sites_paragraph( pumppress_sites_text( __( 'For a gas smell, a flood or no heating in winter, call 01752 306 489 instead of writing. That line is answered every day of the year.', 'pumpmedya-sites' ) ), 'muted', 'small' ),
			pumppress_sites_paragraph( pumppress_sites_text( __( 'Triaged the same working day. Non-urgent jobs are booked within three working days.', 'pumpmedya-sites' ) ), 'muted', 'small' ),
			pumppress_sites_buttons(
				array(
					pumppress_sites_lease_button( $pumppress_sites_lease_call_repairs, pumppress_sites_lease_repairs_href(), 'sand' ),
					pumppress_sites_lease_button( __( 'Email us', 'pumpmedya-sites' ), 'mailto:' . pumppress_sites_lease_repairs_email(), 'line' ),
				),
				'20'
			),
		)
	)
);

$pumppress_sites_lease_emergency = pumppress_sites_lease_card(
	pumppress_sites_join(
		array(
			pumppress_sites_lease_ticks(
				array(
					__( 'A smell of gas, or a carbon monoxide alarm sounding', 'pumpmedya-sites' ),
					__( 'No heating or hot water between November and March', 'pumpmedya-sites' ),
					__( 'A leak you cannot stop, or water reaching electrics', 'pumpmedya-sites' ),
					__( 'No power to the whole property', 'pumpmedya-sites' ),
					__( 'A door or window that will not secure', 'pumpmedya-sites' ),
				),
				'lease-dots',
				'muted',
				'small'
			),
			pumppress_sites_paragraph( pumppress_sites_text( __( 'Call 01752 306 489 for any of these. For a gas smell, ring the National Gas Emergency Service on 0800 111 999 first, then call us.', 'pumpmedya-sites' ) ), 'muted', 'small' ),
		)
	),
	__( 'What counts as an emergency', 'pumpmedya-sites' )
);

$pumppress_sites_lease_landlords = pumppress_sites_lease_card(
	pumppress_sites_paragraph( pumppress_sites_text( __( 'Fully managed repairs are instructed up to the limit you set, normally £250, and the contractor invoice is attached to your monthly statement at cost. Above the limit we call you before anyone is booked.', 'pumpmedya-sites' ) ), 'muted', 'small' ),
	__( 'Landlords', 'pumpmedya-sites' )
);

$pumppress_sites_lease_blocks = array(
	pumppress_sites_lease_page_header(
		__( 'Contact', 'pumpmedya-sites' ),
		__( 'One office, one phone number, and a repairs line that is answered every day.', 'pumpmedya-sites' ),
		__( 'Call 01752 306 480 in office hours, or write and we will reply within one working day. Repairs have their own line and their own form below.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_join(
				array(
					pumppress_sites_lease_head( __( 'General enquiries', 'pumpmedya-sites' ), __( 'Valuations, viewings and fees.', 'pumpmedya-sites' ) ),
					pumppress_sites_lease_box( $pumppress_sites_lease_general, array( 'margin_top' => 'var:preset|spacing|50' ) ),
				)
			),
			pumppress_sites_lease_box(
				$pumppress_sites_lease_office . "\n\n" . $pumppress_sites_lease_lines . "\n\n" . pumppress_sites_lease_map(),
				array( 'gap' => '20px' )
			),
			'58%'
		),
		'',
		false,
		'',
		false
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_join(
				array(
					pumppress_sites_lease_head(
						__( 'Tenants', 'pumpmedya-sites' ),
						__( 'Report a repair.', 'pumpmedya-sites' ),
						__( 'Photographs help more than words. Every report is triaged the same working day and you are told what happens next before the day ends.', 'pumpmedya-sites' )
					),
					pumppress_sites_lease_box( $pumppress_sites_lease_repair_form, array( 'margin_top' => 'var:preset|spacing|50' ) ),
				)
			),
			pumppress_sites_lease_box(
				$pumppress_sites_lease_emergency . "\n\n" . $pumppress_sites_lease_landlords,
				array( 'gap' => '20px' )
			),
			'58%'
		),
		'surface',
		false,
		'repairs',
		false
	),
);

return pumppress_sites_join( $pumppress_sites_lease_blocks );
