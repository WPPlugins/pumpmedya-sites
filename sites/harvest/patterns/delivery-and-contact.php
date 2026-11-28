<?php
/**
 * Title: Harvest delivery and contact
 * Description: Contact page of a farm shop: delivery postcodes, address, hours, phone, email and safe places.
 * Categories: pumpmedya-sites
 * Keywords: contact, delivery, postcode, hours
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_harvest_blocks = array(
	pumppress_sites_harvest_page_header(
		__( 'Delivery and contact', 'pumpmedya-sites' ),
		__( 'Tuesday rounds across EX, TQ and PL.', 'pumpmedya-sites' ),
		__( 'Two vans leave the farm at six. Exeter and the estuary first, then Torbay, then the Plymouth round. Check your postcode, or just ask.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_join(
				array(
					pumppress_sites_harvest_delivery_card(),
					pumppress_sites_harvest_contact_list(),
				)
			),
			pumppress_sites_harvest_enquiry_card(),
			'50%'
		),
		'',
		false,
		'',
		false
	),
);

return pumppress_sites_join( $pumppress_sites_harvest_blocks );
