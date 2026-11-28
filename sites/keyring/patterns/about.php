<?php
/**
 * Title: Hartley & Bell about
 * Description: About page of an estate agent: the story, memberships, key figures, the team and fees transparency.
 * Categories: pumpmedya-sites
 * Keywords: estate agent, about, team, fees
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_keyring_blocks = array(
	pumppress_sites_keyring_page_header(
		__( 'About us', 'pumpmedya-sites' ),
		__( 'Independent since 2011. Still one branch, on purpose.', 'pumpmedya-sites' ),
		__( 'Ruth Hartley and Daniel Bell opened on Wilmslow Road with a desk each and a promise: tell people the truth about their home, and publish the fees. Both still hold.', 'pumpmedya-sites' )
	),

	// Our story.
	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_join(
				array(
					pumppress_sites_keyring_intro(
						__( 'Our story', 'pumpmedya-sites' ),
						__( 'Built on repeat business.', 'pumpmedya-sites' ),
						__( 'Roughly six in ten of our instructions come from people we have sold for before, or their neighbours. We would rather grow that way than open a second office we cannot staff properly.', 'pumpmedya-sites' )
					),
					pumppress_sites_keyring_badges(),
				)
			),
			pumppress_sites_keyring_image( 'office.svg', __( 'Inside the branch', 'pumpmedya-sites' ), '4/3', '14px' ),
			'50%',
			'center'
		),
		'',
		false,
		'',
		false
	),

	// Key figures.
	pumppress_sites_section( pumppress_sites_keyring_stats(), '', true ),

	// The team.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_keyring_sechd( __( 'The team', 'pumpmedya-sites' ), __( 'Six people. You will meet most of them.', 'pumpmedya-sites' ) ),
				pumppress_sites_keyring_team_grid(),
			)
		),
		'surface'
	),

	// Fees transparency.
	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_join(
				array(
					pumppress_sites_keyring_intro(
						__( 'Fees transparency', 'pumpmedya-sites' ),
						__( 'Every fee, in writing, before you sign.', 'pumpmedya-sites' ),
						__( 'Our full fee schedule is on the services page and in the branch window. Sales are no sale, no fee. Landlord fees are a percentage of rent with no hidden renewal charge. Tenants pay nothing beyond rent and deposit, as the law requires.', 'pumpmedya-sites' )
					),
					pumppress_sites_buttons( array( pumppress_sites_keyring_button( __( 'See the fee schedule', 'pumpmedya-sites' ), pumppress_sites_keyring_url( 'services' ), 'plum' ) ), '40' ),
				)
			),
			pumppress_sites_keyring_tiles(
				array(
					array( '1', __( 'Valuation is free and honest', 'pumpmedya-sites' ), __( 'We would rather lose an instruction than overprice a home and watch it sit.', 'pumpmedya-sites' ) ),
					array( '2', __( 'Weekly written update', 'pumpmedya-sites' ), __( 'Viewings, feedback and portal statistics every Friday, whether the news is good or not.', 'pumpmedya-sites' ) ),
					array( '3', __( 'One named contact', 'pumpmedya-sites' ), __( 'From valuation to keys, the same person picks up the phone.', 'pumpmedya-sites' ) ),
				),
				1,
				'14rem'
			),
			'50%',
			'center'
		),
		'',
		false,
		'',
		false
	),

	pumppress_sites_keyring_band(
		__( 'Come and say hello.', 'pumpmedya-sites' ),
		/* translators: %s: street address. */
		sprintf( __( '%s. Open six days a week.', 'pumpmedya-sites' ), pumppress_sites_keyring_address() ),
		__( 'Find the branch', 'pumpmedya-sites' )
	),
);

return pumppress_sites_join( $pumppress_sites_keyring_blocks );
