<?php
/**
 * Title: Foreman about
 * Description: About page of a building firm: the family story, the team, three numbers, the promise in four steps and the registrations.
 * Categories: pumpmedya-sites
 * Keywords: builder, about, team, guarantee
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_foreman_blocks = array(
	pumppress_sites_foreman_page_header(
		__( 'About us', 'pumpmedya-sites' ),
		__( 'Three generations on the tools.', 'pumpmedya-sites' ),
		__( 'Started by Ron Hartley in 1994 with a van and a bag of tools. Today his sons run a team of fourteen, all employed, all local, and Ron still checks the finished jobs.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_foreman_image( 'team.svg', __( 'The Hartley & Sons team on site', 'pumpmedya-sites' ), '4/3', '6px' ),
			pumppress_sites_join(
				array(
					pumppress_sites_heading( __( 'We build like it is our own house.', 'pumpmedya-sites' ) ),
					pumppress_sites_lead( __( 'Most of our work comes from people who have used us before, or their neighbours. That only happens if the job is right and the site is left tidy. We employ our own fitters, electricians and plumbers rather than subbing out, so the same faces turn up every morning.', 'pumpmedya-sites' ) ),
					pumppress_sites_foreman_stats(),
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

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_foreman_eyebrow( __( 'Our promise', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'What you can hold us to.', 'pumpmedya-sites' ) ),
				pumppress_sites_foreman_steps_grid(),
				pumppress_sites_foreman_trust( array( __( '£5m public liability', 'pumpmedya-sites' ) ) ),
			)
		),
		'',
		true
	),

	pumppress_sites_foreman_band( __( 'Talk to Ron or the lads.', 'pumpmedya-sites' ) ),
);

return pumppress_sites_join( $pumppress_sites_foreman_blocks );
