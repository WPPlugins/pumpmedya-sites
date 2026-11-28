<?php
/**
 * Title: Hartley & Bell contact
 * Description: Contact page of an estate agent: valuation request, branch details, opening hours and a map placeholder.
 * Categories: pumpmedya-sites
 * Keywords: estate agent, contact, valuation, opening hours
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_keyring_blocks = array(
	pumppress_sites_keyring_page_header(
		__( 'Contact', 'pumpmedya-sites' ),
		__( 'Book a free valuation, or just ask.', 'pumpmedya-sites' ),
		__( 'Email or phone and Ruth or Daniel will call within one working day. The branch answers the phone from 9:00.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_join(
				array(
					pumppress_sites_eyebrow( __( 'Valuation request', 'pumpmedya-sites' ), 'accent-deep' ),
					pumppress_sites_heading( __( 'Tell us about the property.', 'pumpmedya-sites' ) ),
					pumppress_sites_keyring_request_card(),
				)
			),
			pumppress_sites_join(
				array(
					pumppress_sites_keyring_branch_card(),
					pumppress_sites_keyring_map(),
				)
			),
			'60%'
		),
		'',
		false,
		'',
		false
	),
);

return pumppress_sites_join( $pumppress_sites_keyring_blocks );
