<?php
/**
 * Title: Lease to let
 * Description: Homes to let page of a letting agency: property cards with rent, specification and highlights, how to apply and the areas covered.
 * Categories: pumpmedya-sites
 * Keywords: letting agent, homes to let, rent, properties
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_lease_blocks = array(
	pumppress_sites_lease_page_header(
		__( 'Homes to let', 'pumpmedya-sites' ),
		__( '10 homes available across ten Plymouth areas.', 'pumpmedya-sites' ),
		__( 'From £850 a month. Every listing here is genuinely available, and the availability date is the date you can move in, not the date the last tenant leaves.', 'pumpmedya-sites' )
	),

	pumppress_sites_section( pumppress_sites_lease_home_cards( false ) ),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_lease_head(
					__( 'Before you view', 'pumpmedya-sites' ),
					__( 'What we will ask you, and what you can ask us.', 'pumpmedya-sites' ),
					__( 'Referencing checks employment, affordability at 30 times the monthly rent as annual income, a previous landlord where there is one, and Right to Rent.', 'pumpmedya-sites' )
				),
				pumppress_sites_lease_tenant_steps(),
				pumppress_sites_lease_note( __( 'Guarantors are accepted where affordability is short, and we take pets on most properties. Ask before you offer rather than after.', 'pumpmedya-sites' ) ),
			)
		),
		'surface'
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_lease_head(
					__( 'Where we let', 'pumpmedya-sites' ),
					__( 'Ten areas, all within twenty minutes of the office.', 'pumpmedya-sites' ),
					'',
					pumppress_sites_lease_head_button( __( 'Register for alerts', 'pumpmedya-sites' ), pumppress_sites_lease_url( 'contact' ) )
				),
				pumppress_sites_lease_chips( pumppress_sites_lease_areas(), 'plain', '50' ),
			)
		),
		'sand-soft'
	),

	pumppress_sites_lease_band(
		__( 'Nothing right today?', 'pumpmedya-sites' ),
		__( 'Tell us the area, the rent and the move-in date. You will hear about matches the morning they go live.', 'pumpmedya-sites' ),
		__( 'Register for alerts', 'pumpmedya-sites' ),
		pumppress_sites_lease_url( 'contact' )
	),
);

return pumppress_sites_join( $pumppress_sites_lease_blocks );
