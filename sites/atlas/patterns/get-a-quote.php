<?php
/**
 * Title: Northline get a quote
 * Description: Contact page of a removals and courier firm: video survey booking card and the booking desk details.
 * Categories: pumpmedya-sites
 * Keywords: removals, courier, quote, contact, video survey
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_atlas_blocks = array(
	pumppress_sites_atlas_page_header(
		__( 'Get a quote', 'pumpmedya-sites' ),
		__( 'Two minutes on video, a fixed price by tomorrow.', 'pumpmedya-sites' ),
		__( 'Send the form and we send a link for a quick video survey of what is moving. Same-day courier? Just call; the van is on its way while we talk.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_atlas_survey_card(),
			pumppress_sites_join(
				array(
					pumppress_sites_heading( __( 'Booking desk.', 'pumpmedya-sites' ) ),
					pumppress_sites_atlas_details(),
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

echo pumppress_sites_join( $pumppress_sites_atlas_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts in includes/sections.php.
