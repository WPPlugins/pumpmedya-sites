<?php
/**
 * Title: Northline about
 * Description: About page of a removals and courier firm: the rule the firm runs on, own vans and crews, figures and accreditations.
 * Categories: pumpmedya-sites
 * Keywords: removals, courier, about, fleet, crews
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_atlas_blocks = array(
	pumppress_sites_atlas_page_header(
		__( 'About', 'pumpmedya-sites' ),
		__( 'One van in 2012. Fourteen now, same rule.', 'pumpmedya-sites' ),
		__( 'The rule: the price on the quote is the price on the invoice, and the crew that loads is the crew that unloads. Everything else, the depot, the fleet, the tracking, grew around that.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_atlas_image( 'depot.svg', __( 'Northline vans at the Waltham Abbey depot', 'pumpmedya-sites' ), '4/3', '12px' ),
			pumppress_sites_join(
				array(
					pumppress_sites_heading( __( 'Own vans, own people.', 'pumpmedya-sites' ) ),
					pumppress_sites_lead( __( 'We do not subcontract. Every crew member is employed, DBS-checked and trained on our own kit. That is why the quote holds and why the reviews say the same thing over and over: they turned up, they were careful, it cost what they said.', 'pumpmedya-sites' ) ),
					pumppress_sites_atlas_stats(
						array(
							array( '14', __( 'vans, ULEZ compliant', 'pumpmedya-sites' ) ),
							array( '31', __( 'employed crew', 'pumpmedya-sites' ) ),
							array( '0.3%', __( 'damage claims, 2025', 'pumpmedya-sites' ) ),
						)
					),
					pumppress_sites_atlas_badges(),
				)
			),
			'50%',
			'center'
		),
		'',
		false,
		'',
		false
	),

	pumppress_sites_atlas_band( __( 'Talk to the booking desk.', 'pumpmedya-sites' ), __( 'Booking line 6:00 to 22:00, 7 days.', 'pumpmedya-sites' ), __( 'Get a quote', 'pumpmedya-sites' ), pumppress_sites_atlas_url( 'get-a-quote' ) ),
);

echo pumppress_sites_join( $pumppress_sites_atlas_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts in includes/sections.php.
