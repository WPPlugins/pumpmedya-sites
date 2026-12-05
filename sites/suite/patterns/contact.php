<?php
/**
 * Title: The Aldwick contact
 * Description: Contact page of a boutique seafront hotel: room request, reception details, distances, a map placeholder and questions.
 * Categories: pumpmedya-sites
 * Keywords: hotel, contact, booking, reception, directions
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_suite_blocks = array(
	pumppress_sites_suite_page_header(
		__( 'Contact and booking', 'pumpmedya-sites' ),
		__( 'Tell us the dates and we will hold the room.', 'pumpmedya-sites' ),
		__( 'Direct bookings get the lowest rate we publish, breakfast, the spa, and free cancellation up to 48 hours before arrival. Nothing is charged until you confirm by email.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_suite_request_card(),
			pumppress_sites_join(
				array(
					pumppress_sites_suite_eyebrow( __( 'Or reach us directly', 'pumpmedya-sites' ) ),
					pumppress_sites_suite_h( esc_html__( 'Reception, not a call centre.', 'pumpmedya-sites' ), 2 ),
					pumppress_sites_suite_lines(),
					pumppress_sites_suite_where(),
					pumppress_sites_suite_map( '40' ),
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
				pumppress_sites_suite_head( __( 'Questions', 'pumpmedya-sites' ), esc_html__( 'Answered before you have to ask.', 'pumpmedya-sites' ) ),
				pumppress_sites_suite_faqs(),
			)
		),
		'surface'
	),
);

echo pumppress_sites_join( $pumppress_sites_suite_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts in includes/sections.php.
