<?php
/**
 * Title: Riverside Physio treatments
 * Description: Treatments page of a physiotherapy clinic: every treatment with its price, session blocks and the condition finder.
 * Categories: pumpmedya-sites
 * Keywords: physiotherapy, treatments, prices, services
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_bloom_blocks = array(
	pumppress_sites_bloom_page_header(
		__( 'Treatments', 'pumpmedya-sites' ),
		__( 'What we do, and what it costs.', 'pumpmedya-sites' ),
		__( 'Every price on this page is the price you pay. Assessment includes treatment on the day, so nobody pays £68 to be told to come back on Thursday.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_bloom_price_rows( 0, true ),
				pumppress_sites_bloom_p( __( 'Insurance: we are recognised by Bupa, AXA Health and Aviva and invoice them directly. Cancellations inside 24 hours are charged at half the session fee, waived if you are unwell.', 'pumpmedya-sites' ), array( 'color' => 'muted', 'size' => 'small' ) ),
			)
		)
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro(
					__( 'Blocks', 'pumpmedya-sites' ),
					__( 'Cheaper if you already know you need a few.', 'pumpmedya-sites' ),
					__( 'Blocks are optional and refundable on the unused sessions. Most people start with a single assessment and decide afterwards.', 'pumpmedya-sites' )
				),
				pumppress_sites_bloom_plans(),
			)
		),
		'paper'
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Not sure which one', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'Start from the part that hurts.', 'pumpmedya-sites' ) ),
				pumppress_sites_bloom_finder(),
			)
		)
	),

	pumppress_sites_bloom_band(
		__( 'Still not sure what you need?', 'pumpmedya-sites' ),
		__( 'Call the clinic and describe it. If we are not the right people, we will tell you who is.', 'pumpmedya-sites' ),
		array(
			pumppress_sites_bloom_button( sprintf( /* translators: %s: phone number. */ __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_bloom_phone() ), pumppress_sites_bloom_phone_href(), 'white' ),
			pumppress_sites_bloom_button( __( 'Send a message', 'pumpmedya-sites' ), pumppress_sites_bloom_url( 'contact' ), 'ghost' ),
		)
	),
);

return pumppress_sites_join( $pumppress_sites_bloom_blocks );
