<?php
/**
 * Title: Calder Precision contact
 * Description: Contact page of a precision machining shop: quotation request, contact details, a map placeholder and a general message card.
 * Categories: pumpmedya-sites
 * Keywords: machining, contact, quotation, rfq, map
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_lathe_topics = array(
	__( 'A new enquiry', 'pumpmedya-sites' ),
	__( 'An existing order', 'pumpmedya-sites' ),
	__( 'Toolmaking or fixtures', 'pumpmedya-sites' ),
	__( 'Inspection and reporting', 'pumpmedya-sites' ),
	__( 'Supplier approval or audit', 'pumpmedya-sites' ),
	__( 'Something else', 'pumpmedya-sites' ),
);

$pumppress_sites_lathe_message = pumppress_sites_lathe_group(
	pumppress_sites_join(
		array(
			pumppress_sites_lathe_label( __( 'What is it about?', 'pumpmedya-sites' ), 'muted' ),
			pumppress_sites_lathe_tags( $pumppress_sites_lathe_topics, false, '0' ),
			pumppress_sites_buttons(
				array(
					pumppress_sites_lathe_button( __( 'Send message', 'pumpmedya-sites' ), 'mailto:' . pumppress_sites_lathe_email() ),
					pumppress_sites_lathe_button( pumppress_sites_lathe_phone(), pumppress_sites_lathe_phone_href(), 'line' ),
				),
				'30'
			),
			pumppress_sites_lathe_p( pumppress_sites_text( __( 'We answer every message the same working day.', 'pumpmedya-sites' ) ), array( 'color' => 'subtle', 'fs' => '13px' ) ),
		)
	),
	array(
		'class'  => 'calder-narrow',
		'border' => array(
			'color' => 'var:preset|color|line',
			'width' => '1px',
			'style' => 'solid',
		),
		'mt'     => '34px',
		'pad'    => array( '24px', '24px', '24px', '24px' ),
		'gap'    => '14px',
		'bg'     => 'surface',
	)
);

$pumppress_sites_lathe_blocks = array(
	pumppress_sites_lathe_page_header(
		__( 'Contact', 'pumpmedya-sites' ),
		__( 'Send a drawing, or just ring the shop.', 'pumpmedya-sites' ),
		__( 'Enquiries that land before 15:00 are usually priced the same day. Everything else goes out within 24 hours on working days.', 'pumpmedya-sites' )
	),

	pumppress_sites_lathe_section(
		pumppress_sites_lathe_split(
			pumppress_sites_join(
				array(
					pumppress_sites_lathe_head( __( 'Form 01 / RFQ', 'pumpmedya-sites' ), __( 'Request a quotation.', 'pumpmedya-sites' ) ),
					pumppress_sites_lathe_group( pumppress_sites_lathe_rfq_card(), array( 'mt' => '26px' ) ),
				)
			),
			pumppress_sites_join(
				array(
					pumppress_sites_lathe_head( __( 'Sec. 01 / Details', 'pumpmedya-sites' ), __( 'Where to find us.', 'pumpmedya-sites' ) ),
					pumppress_sites_lathe_contact_list(),
					pumppress_sites_lathe_map(),
				)
			),
			'top'
		)
	),

	pumppress_sites_lathe_section(
		pumppress_sites_join(
			array(
				pumppress_sites_lathe_head(
					__( 'Form 02 / General', 'pumpmedya-sites' ),
					__( 'Not a drawing? Send a message.', 'pumpmedya-sites' ),
					__( 'Existing orders, supplier approval packs, audit dates or anything else. We answer the same working day.', 'pumpmedya-sites' )
				),
				$pumppress_sites_lathe_message,
			)
		),
		'surface'
	),
);

echo pumppress_sites_join( $pumppress_sites_lathe_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts in includes/sections.php.
