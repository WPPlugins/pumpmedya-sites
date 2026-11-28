<?php
/**
 * Title: Bramble Dental about
 * Description: About page of a dental practice: what the practice believes, its registrations and the team.
 * Categories: pumpmedya-sites
 * Keywords: dentist, about, team, values
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_practice_blocks = array(
	pumppress_sites_practice_page_header(
		__( 'About the practice', 'pumpmedya-sites' ),
		pumppress_sites_text( __( 'Small on purpose.', 'pumpmedya-sites' ) ),
		__( 'Two dentists, one hygienist, one surgery each. Opened by Dr Priya Nair in 2009 because she wanted a practice where patients are known by name and treatment plans are explained, not sold.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_practice_image( 'reception.svg', __( 'Reception at the practice', 'pumpmedya-sites' ), '4/3', '18px' ),
			pumppress_sites_join(
				array(
					pumppress_sites_heading( __( 'What we believe.', 'pumpmedya-sites' ) ),
					pumppress_sites_lead( __( 'Good dentistry is mostly prevention, honesty and time. We book longer appointments than most practices, show you the scan on the screen, and give you a written plan with a price before anything starts. If a treatment is not needed, we say so.', 'pumpmedya-sites' ) ),
					pumppress_sites_practice_ticks( pumppress_sites_practice_badges(), 'muted', '' ),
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
				pumppress_sites_eyebrow( __( 'The team', 'pumpmedya-sites' ), 'teal' ),
				pumppress_sites_heading( __( 'Four people, one standard.', 'pumpmedya-sites' ) ),
				pumppress_sites_practice_team_grid(),
			)
		),
		'',
		true
	),

	pumppress_sites_practice_band( __( 'Come and meet us.', 'pumpmedya-sites' ), __( 'A first visit is a conversation, an examination and a plan. Nothing else.', 'pumpmedya-sites' ) ),
);

return pumppress_sites_join( $pumppress_sites_practice_blocks );
