<?php
/**
 * Title: Marmara Bakery find us
 * Description: Contact page of a bakery: opening hours, address, phone, WhatsApp and email, and a map placeholder.
 * Categories: pumpmedya-sites
 * Keywords: bakery, contact, opening hours, address, map
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_counter_blocks = array(
	pumppress_sites_counter_page_header(
		__( 'Find us', 'pumpmedya-sites' ),
		__( 'Hertford Road, by the bus stop.', 'pumpmedya-sites' ),
		__( 'Two minutes from Brimsdown station. Free parking after 18:30 on Hertford Road; pay and display before.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_join(
				array(
					pumppress_sites_counter_hours_card(),
					pumppress_sites_counter_details(),
				)
			),
			pumppress_sites_counter_map(),
			'50%'
		),
		'',
		false,
		'',
		false
	),
);

return pumppress_sites_join( $pumppress_sites_counter_blocks );
