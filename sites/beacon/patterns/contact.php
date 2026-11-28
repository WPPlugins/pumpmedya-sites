<?php
/**
 * Title: Beacon contact
 * Description: Contact page of a managed IT firm: helpdesk and enquiry details, a booking card, a map placeholder, response times and what happens next.
 * Categories: pumpmedya-sites
 * Keywords: contact, helpdesk, support, discovery call
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_beacon_where = pumppress_sites_join(
	array(
		pumppress_sites_heading( __( 'Where to find us.', 'pumpmedya-sites' ) ),
		pumppress_sites_beacon_contact_list(),
		pumppress_sites_beacon_map(),
	)
);

$pumppress_sites_beacon_blocks = array(
	pumppress_sites_beacon_page_header(
		__( 'Contact', 'pumpmedya-sites' ),
		pumppress_sites_text( __( 'Existing client? Call the helpdesk.', 'pumpmedya-sites' ) ),
		sprintf(
			/* translators: %s: helpdesk phone number. */
			__( '%s reaches an engineer, not a queue, and P1 incidents get an on-call engineer at any hour. Everyone else, the card below books a 30 minute discovery call.', 'pumpmedya-sites' ),
			pumppress_sites_beacon_helpdesk()
		)
	),

	pumppress_sites_beacon_section( pumppress_sites_columns( pumppress_sites_beacon_booking_card(), $pumppress_sites_beacon_where, '52%' ) ),

	// If something is down.
	pumppress_sites_beacon_section(
		pumppress_sites_join(
			array(
				pumppress_sites_beacon_intro(
					__( 'If something is down', 'pumpmedya-sites' ),
					__( 'Report it by phone, and the clock starts.', 'pumpmedya-sites' ),
					__( 'Tickets raised by email are triaged the same way, but a P1 always goes by phone so it reaches the on-call engineer directly.', 'pumpmedya-sites' ),
					true
				),
				pumppress_sites_beacon_sla_table(),
			)
		),
		'night',
		'cool'
	),

	// What happens next.
	pumppress_sites_beacon_section(
		pumppress_sites_join(
			array(
				pumppress_sites_beacon_intro( __( 'What happens next', 'pumpmedya-sites' ), __( 'From the first call to the first month.', 'pumpmedya-sites' ) ),
				pumppress_sites_beacon_step_grid(),
			)
		),
		'surface'
	),
);

return pumppress_sites_join( $pumppress_sites_beacon_blocks );
