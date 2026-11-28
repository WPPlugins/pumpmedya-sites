<?php
/**
 * Title: Haven contact
 * Description: Contact page of a care home: arrange a visit or ask the manager to call, contact details, a map placeholder and the regulator rating.
 * Categories: pumpmedya-sites
 * Keywords: care home, contact, visit, phone, map
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_haven_blocks = array(
	pumppress_sites_haven_page_header(
		__( 'Contact', 'pumpmedya-sites' ),
		__( 'Arrange a visit, or ask Ruth to call you.', 'pumpmedya-sites' ),
		__( 'Whichever you choose, nothing is committed and nobody will chase you. We reply the same working day, and if it is urgent the home answers the phone twenty four hours a day.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_haven_contact_card(),
			pumppress_sites_join(
				array(
					pumppress_sites_heading( __( 'Or speak to somebody now.', 'pumpmedya-sites' ) ),
					pumppress_sites_lead( __( 'The office is staffed on weekdays, and outside those hours the phone goes through to the nurse on duty rather than to an answering service.', 'pumpmedya-sites' ) ),
					pumppress_sites_haven_contact_list(),
					pumppress_sites_haven_map(),
					'<!-- wp:spacer {"height":"26px"} -->' . "\n" . '<div style="height:26px" aria-hidden="true" class="wp-block-spacer"></div>' . "\n<!-- /wp:spacer -->",
					pumppress_sites_haven_rating_card(),
				)
			),
			'52%'
		)
	),
);

return pumppress_sites_join( $pumppress_sites_haven_blocks );
