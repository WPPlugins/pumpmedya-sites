<?php
/**
 * Title: Beacon services
 * Description: Services page of a managed IT firm: six services, per-user plans, the response time table, what is monitored and questions.
 * Categories: pumpmedya-sites
 * Keywords: services, pricing, plans, sla, faq
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_beacon_blocks = array(
	pumppress_sites_beacon_page_header(
		__( 'Services and pricing', 'pumpmedya-sites' ),
		pumppress_sites_text( __( 'Six services, three plans, one bill.', 'pumpmedya-sites' ) ),
		__( 'Support, infrastructure, security, cloud, backup and projects. Most clients take the whole lot on a per-user plan; a few take one piece alongside an in-house IT person. Both work.', 'pumpmedya-sites' )
	),

	pumppress_sites_beacon_section( pumppress_sites_beacon_service_rows() ),

	// Plans.
	pumppress_sites_beacon_section(
		pumppress_sites_join(
			array(
				pumppress_sites_beacon_intro(
					__( 'Plans', 'pumpmedya-sites' ),
					__( 'Per user, per month, priced in the open.', 'pumpmedya-sites' ),
					__( 'Nothing has to be quoted before you know roughly what this costs.', 'pumpmedya-sites' )
				),
				pumppress_sites_beacon_plan_cards(),
			)
		),
		'surface'
	),

	// Service level.
	pumppress_sites_beacon_section(
		pumppress_sites_join(
			array(
				pumppress_sites_beacon_eyebrow( __( 'Service level', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'What you can hold us to.', 'pumpmedya-sites' ) ),
				pumppress_sites_beacon_sla_table(),
			)
		),
		'night',
		'cool'
	),

	// Monitoring.
	pumppress_sites_beacon_section(
		pumppress_sites_join(
			array(
				pumppress_sites_beacon_eyebrow( __( 'Included in every plan', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'Monitoring, whichever plan you pick.', 'pumpmedya-sites' ) ),
				pumppress_sites_beacon_monitor_grid(),
			)
		)
	),

	// Questions.
	pumppress_sites_beacon_section(
		pumppress_sites_join(
			array(
				pumppress_sites_beacon_eyebrow( __( 'Questions', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'The six we get asked on every first call.', 'pumpmedya-sites' ) ),
				pumppress_sites_beacon_faqs(),
			)
		),
		'surface'
	),

	pumppress_sites_beacon_band( __( 'Not sure which plan fits?', 'pumpmedya-sites' ), sprintf( /* translators: %s: office phone number. */ __( 'Tell us how many people you have and what keeps breaking. Call %s or send an email.', 'pumpmedya-sites' ), pumppress_sites_beacon_phone() ) ),
);

return pumppress_sites_join( $pumppress_sites_beacon_blocks );
