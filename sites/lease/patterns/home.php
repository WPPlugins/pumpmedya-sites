<?php
/**
 * Title: Lease home
 * Description: Front page of a letting agency: hero with a landlord and tenant card, stats, two audiences, three fee levels, homes to let, repairs, compliance checklist, reviews and a valuation call to action.
 * Categories: pumpmedya-sites
 * Keywords: letting agent, property management, landlord, tenant, home
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_lease_blocks = array(
	pumppress_sites_lease_hero(),

	pumppress_sites_lease_stats(),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro( __( 'Two audiences, one office', 'pumpmedya-sites' ), __( 'Most agents pick a side. We publish both.', 'pumpmedya-sites' ) ),
				pumppress_sites_lease_audiences(),
			)
		)
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_lease_head(
					__( 'Landlord fees', 'pumpmedya-sites' ),
					__( 'Pick how much you want to do.', 'pumpmedya-sites' ),
					__( 'No tie-in beyond one month of notice, no renewal commission, no mark-up on contractor invoices.', 'pumpmedya-sites' ),
					pumppress_sites_lease_head_button( __( 'Compare line by line', 'pumpmedya-sites' ), pumppress_sites_lease_url( 'services' ) . '#compare' )
				),
				pumppress_sites_lease_tier_cards( false ),
			)
		),
		'surface'
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_lease_head(
					__( 'Available now', 'pumpmedya-sites' ),
					__( 'New to the market this week.', 'pumpmedya-sites' ),
					'',
					pumppress_sites_lease_head_button( __( 'All homes to let', 'pumpmedya-sites' ), pumppress_sites_lease_url( 'to-let' ) )
				),
				pumppress_sites_lease_home_cards( true ),
			)
		)
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_lease_head(
					__( 'Repairs', 'pumpmedya-sites' ),
					__( 'What happens when the boiler goes.', 'pumpmedya-sites' ),
					__( 'The part of managing a home that everyone complains about, written down so you can hold us to it.', 'pumpmedya-sites' )
				),
				pumppress_sites_lease_flow(),
			)
		),
		'sand-soft'
	),

	pumppress_sites_section( pumppress_sites_lease_compliance() ),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_lease_image( 'street.svg', __( 'Terraced homes on a Plymouth street', 'pumpmedya-sites' ), '4/3', '16px' ),
			pumppress_sites_join(
				array(
					pumppress_sites_intro(
						__( 'Local, and only local', 'pumpmedya-sites' ),
						__( 'We let in Plymouth. That is the whole territory.', 'pumpmedya-sites' ),
						__( 'One office, ten areas, and a team that walks to most of its viewings. We turn down instructions outside the city because we cannot get to a leak in Exeter inside four hours, and pretending otherwise would show up in your inspection reports.', 'pumpmedya-sites' )
					),
					pumppress_sites_buttons( array( pumppress_sites_lease_button( __( 'Meet the team', 'pumpmedya-sites' ), pumppress_sites_lease_url( 'about' ), 'line' ) ), '40' ),
				)
			),
			'50%',
			'center'
		),
		'',
		true,
		'',
		false
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_lease_head(
					__( 'Reviews', 'pumpmedya-sites' ),
					__( 'From both sides of the tenancy.', 'pumpmedya-sites' ),
					'',
					pumppress_sites_lease_text( pumppress_sites_text( __( '4.8 out of 5 from 268 reviews', 'pumpmedya-sites' ) ), array( 'color' => 'muted', 'size' => 'small', 'font' => 'display', 'weight' => '600' ) )
				),
				pumppress_sites_lease_reviews(),
			)
		),
		'surface'
	),

	pumppress_sites_lease_band(
		__( 'Book a rental valuation.', 'pumpmedya-sites' ),
		__( 'Free, no obligation, and you keep the comparable evidence whatever you decide.', 'pumpmedya-sites' ),
		__( 'Arrange a visit', 'pumpmedya-sites' ),
		pumppress_sites_lease_url( 'contact' )
	),
);

return pumppress_sites_join( $pumppress_sites_lease_blocks );
