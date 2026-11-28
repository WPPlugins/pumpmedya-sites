<?php
/**
 * Title: Lease services
 * Description: Services page of a letting agency: landlord fee levels with a comparison table, tenant costs, how to apply, repairs promises, a compliance checklist and questions.
 * Categories: pumpmedya-sites
 * Keywords: letting agent, fees, landlord, tenant, faq
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_lease_panel_args = array(
	'class'   => 'lease-panel',
	'padding' => array( 'top' => '24px' ),
);

$pumppress_sites_lease_landlords = pumppress_sites_lease_box(
	pumppress_sites_join(
		array(
			pumppress_sites_lease_head(
				__( 'Landlord fees', 'pumpmedya-sites' ),
				__( 'Three levels, all priced here.', 'pumpmedya-sites' ),
				__( 'One month of notice on every level. No renewal commission, no exit fee, no mark-up on contractor invoices.', 'pumpmedya-sites' ),
				'',
				'fees'
			),
			pumppress_sites_lease_tier_cards( true ),
			pumppress_sites_lease_head( __( 'Line by line', 'pumpmedya-sites' ), __( 'What each level actually covers.', 'pumpmedya-sites' ), '', '', 'compare', 'var:preset|spacing|60' ),
			pumppress_sites_lease_box( pumppress_sites_lease_compare_table(), array( 'margin_top' => 'var:preset|spacing|50' ) ),
			pumppress_sites_lease_note( __( 'Percentages are of rent collected and include VAT. Rent guarantee covers up to £2,500 of rent a month plus legal costs, subject to the tenant passing full referencing.', 'pumpmedya-sites' ) ),
			pumppress_sites_lease_head( __( 'Getting started', 'pumpmedya-sites' ), __( 'From first call to first rent, in about three weeks.', 'pumpmedya-sites' ), '', '', '', 'var:preset|spacing|60' ),
			pumppress_sites_lease_landlord_steps(),
		)
	),
	$pumppress_sites_lease_panel_args
);

$pumppress_sites_lease_tenants = pumppress_sites_lease_box(
	pumppress_sites_join(
		array(
			pumppress_sites_lease_head(
				__( 'Tenant costs', 'pumpmedya-sites' ),
				__( 'The whole list of what you can be charged.', 'pumpmedya-sites' ),
				__( 'The Tenant Fees Act 2019 bans almost everything an agent used to charge. This is the complete permitted list, and we charge nothing outside it.', 'pumpmedya-sites' ),
				'',
				'tenants'
			),
			pumppress_sites_lease_box( pumppress_sites_lease_tenant_fees(), array( 'margin_top' => 'var:preset|spacing|50' ) ),
			pumppress_sites_lease_note( __( 'Deposits are protected with the Deposit Protection Service within 30 days and the prescribed information is served the same week. Redress through The Property Ombudsman, membership D09112.', 'pumpmedya-sites' ) ),
			pumppress_sites_lease_head( __( 'How to apply', 'pumpmedya-sites' ), __( 'Four steps, and most people clear them in a week.', 'pumpmedya-sites' ), '', '', 'applying', 'var:preset|spacing|60' ),
			pumppress_sites_lease_tenant_steps(),
			pumppress_sites_lease_head( __( 'Once you are in', 'pumpmedya-sites' ), __( 'Repairs, and what we promise about them.', 'pumpmedya-sites' ), '', '', '', 'var:preset|spacing|60' ),
			pumppress_sites_lease_flow(),
			pumppress_sites_buttons( array( pumppress_sites_lease_button( __( 'See what is available', 'pumpmedya-sites' ), pumppress_sites_lease_url( 'to-let' ) ) ), '40' ),
		)
	),
	$pumppress_sites_lease_panel_args
);

$pumppress_sites_lease_blocks = array(
	pumppress_sites_lease_page_header(
		__( 'Services and fees', 'pumpmedya-sites' ),
		__( 'Everything we charge, on one page.', 'pumpmedya-sites' ),
		__( 'Landlord fees first, tenant costs second. Both are the full list, and neither has a footnote hiding a percentage.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_lease_details( __( 'For landlords', 'pumpmedya-sites' ), $pumppress_sites_lease_landlords, true, 'lease-tabpanel' ),
				pumppress_sites_lease_details( __( 'For tenants', 'pumpmedya-sites' ), $pumppress_sites_lease_tenants, true, 'lease-tabpanel' ),
			)
		)
	),

	pumppress_sites_section( pumppress_sites_lease_compliance(), 'surface', false, 'compliance' ),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_lease_head( __( 'Questions', 'pumpmedya-sites' ), __( 'The ones we are asked every week.', 'pumpmedya-sites' ) ),
				pumppress_sites_lease_faqs(),
			)
		)
	),

	pumppress_sites_lease_band(
		__( 'Still weighing it up?', 'pumpmedya-sites' ),
		__( 'Send us the address and we will tell you the rent, the level of service we would suggest, and why.', 'pumpmedya-sites' ),
		__( 'Ask a question', 'pumpmedya-sites' ),
		pumppress_sites_lease_url( 'contact' )
	),
);

return pumppress_sites_join( $pumppress_sites_lease_blocks );
