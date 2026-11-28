<?php
/**
 * Title: Greenway contact
 * Description: Contact page of a garden design and build company: a booking card, contact details, a map placeholder and questions.
 * Categories: pumpmedya-sites
 * Keywords: landscaping, contact, booking, faq
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_trowel_blocks = array(
	pumppress_sites_trowel_page_header(
		__( 'Contact', 'pumpmedya-sites' ),
		__( 'Book a garden visit.', 'pumpmedya-sites' ),
		__( 'An hour in the garden, no charge and no sales pitch. We measure roughly, check the soil and the drainage, and tell you what a build like yours costs before we leave.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_trowel_booking_card(),
			pumppress_sites_join(
				array(
					pumppress_sites_heading( __( 'Or reach us directly.', 'pumpmedya-sites' ) ),
					pumppress_sites_paragraph( pumppress_sites_text( __( 'Photographs help more than descriptions. Send one from the back door and one from the far end of the garden.', 'pumpmedya-sites' ) ), 'muted', '' ),
					pumppress_sites_trowel_contact_list(),
					pumppress_sites_trowel_map(),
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
				pumppress_sites_eyebrow( __( 'Before you call', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'Answers that save you a phone call.', 'pumpmedya-sites' ) ),
				pumppress_sites_trowel_faq_list(),
			)
		),
		'paper'
	),
);

return pumppress_sites_join( $pumppress_sites_trowel_blocks );
