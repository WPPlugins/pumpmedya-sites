<?php
/**
 * Title: Bramble Dental contact
 * Description: Contact page of a dental practice: appointment request, contact details, opening hours and a map placeholder.
 * Categories: pumpmedya-sites
 * Keywords: dentist, contact, booking, opening hours
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_practice_map = '<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}},"dimensions":{"minHeight":"260px"},"border":{"width":"1.5px","style":"dashed","color":"var:preset|color|sage-deep","radius":"18px"}},"backgroundColor":"surface","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->' . "\n"
	. '<div class="wp-block-group has-border-color has-surface-background-color has-background" style="border-color:var(--wp--preset--color--sage-deep);border-style:dashed;border-width:1.5px;border-radius:18px;margin-top:var(--wp--preset--spacing--50);min-height:260px">'
	. '<!-- wp:paragraph {"style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.1em"}},"textColor":"subtle","fontSize":"x-small"} -->' . "\n"
	. '<p class="has-subtle-color has-text-color has-x-small-font-size" style="letter-spacing:0.1em;text-transform:uppercase">' . pumppress_sites_text( __( 'Google Map embed goes here', 'pumpmedya-sites' ) ) . "</p>\n<!-- /wp:paragraph -->"
	. "</div>\n<!-- /wp:group -->";

$pumppress_sites_practice_blocks = array(
	pumppress_sites_practice_page_header(
		__( 'Contact', 'pumpmedya-sites' ),
		pumppress_sites_text( __( 'Book an appointment.', 'pumpmedya-sites' ) ),
		__( 'Send the form and we call back within one working day, or phone us. In pain? Call before 10:00 and we will see you today.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_practice_request_card(),
			pumppress_sites_join(
				array(
					pumppress_sites_heading( __( 'Find us.', 'pumpmedya-sites' ) ),
					pumppress_sites_practice_details(),
					pumppress_sites_practice_hours_table(),
					$pumppress_sites_practice_map,
				)
			),
			'50%'
		),
		'',
		false,
		'',
		false
	),
);

return pumppress_sites_join( $pumppress_sites_practice_blocks );
