<?php
/**
 * Title: GreenLight contact
 * Description: Contact page of a driving school: booking card, contact details, a map placeholder and the areas and test centres covered.
 * Categories: pumpmedya-sites
 * Keywords: driving school, contact, booking, areas
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_wheels_blocks = array(
	pumppress_sites_wheels_page_header(
		__( 'Contact', 'pumpmedya-sites' ),
		__( 'Book a lesson, or just ask.', 'pumpmedya-sites' ),
		__( 'Ring us or message on WhatsApp. Someone answers seven days a week between 7:00 and 20:00, and it is never a call centre.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_wheels_request_card(),
			pumppress_sites_join(
				array(
					pumppress_sites_heading( __( 'Or reach us directly.', 'pumpmedya-sites' ) ),
					pumppress_sites_wheels_contact_list(),
					pumppress_sites_wheels_map(),
				)
			),
			'51%'
		),
		'',
		false,
		'',
		false
	),

	// Areas we cover.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_wheels_intro(
					__( 'Areas we cover', 'pumpmedya-sites' ),
					__( 'Pick-up anywhere in these postcodes.', 'pumpmedya-sites' ),
					__( 'NG1 to NG9, NG11, NG14 to NG16, plus Loughborough on course weeks. Outside that, ring us and we will tell you honestly whether an instructor can get to you.', 'pumpmedya-sites' )
				),
				'<!-- wp:group {"style":{"spacing":{"margin":{"top":"32px"}}},"layout":{"type":"default"}} -->' . "\n" . '<div class="wp-block-group" style="margin-top:32px">' . pumppress_sites_wheels_centre_cards() . "</div>\n<!-- /wp:group -->",
			)
		),
		'',
		true
	),
);

echo pumppress_sites_join( $pumppress_sites_wheels_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts in includes/sections.php.
