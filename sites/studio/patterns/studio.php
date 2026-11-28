<?php
/**
 * Title: Lowther Vane studio
 * Description: Studio page of an architecture practice: what we believe, the people, the material library, awards and an enquiry band.
 * Categories: pumpmedya-sites
 * Keywords: architecture, studio, team, awards
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_studio_blocks = array(
	pumppress_sites_studio_page_header(
		__( 'Studio', 'pumpmedya-sites' ),
		__( 'Eight people, one room, second floor.', 'pumpmedya-sites' ),
		__( 'Lowther Vane was founded in 2011 by Eleanor Lowther and joined by Tom Vane in 2014. We are an RIBA Chartered Practice working from a former corn exchange office on Corn Street.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_studio_image( 'model.svg', __( 'Card models on the studio table', 'pumpmedya-sites' ), '4/5' ),
			pumppress_sites_join(
				array(
					pumppress_sites_heading( __( 'What we believe.', 'pumpmedya-sites' ) ),
					pumppress_sites_lead( __( 'Good buildings are mostly proportion, light and the honest use of a few materials. We would rather do less, well: one clear move, detailed properly, than a plan full of ideas. We reuse before we rebuild, and we design for the way a place will be lived in, not photographed.', 'pumpmedya-sites' ) ),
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
				pumppress_sites_studio_intro( __( 'People', 'pumpmedya-sites' ), __( 'Who you will work with.', 'pumpmedya-sites' ) ),
				pumppress_sites_studio_people(),
			)
		),
		'',
		true
	),

	pumppress_sites_studio_image_full( 'materials.svg', __( 'Timber, stone and lime samples in the material library', 'pumpmedya-sites' ), '2/1' ),

	pumppress_sites_studio_hero_caption(
		pumppress_sites_text( __( 'The material library, second floor. Everything we specify has a sample here first.', 'pumpmedya-sites' ) ),
		''
	),

	pumppress_sites_section(
		pumppress_sites_studio_statement(
			pumppress_sites_studio_intro( __( 'Recognition', 'pumpmedya-sites' ), __( 'Awards and shortlists.', 'pumpmedya-sites' ) ),
			pumppress_sites_studio_awards_table(),
			'40%'
		),
		'',
		false,
		'',
		false
	),

	pumppress_sites_studio_band(
		__( 'Work with us', 'pumpmedya-sites' ),
		__( 'Bring us a site, a building, or a problem.', 'pumpmedya-sites' ),
		__( 'We take on around twelve projects a year. If yours fits, you will hear from a director within two working days.', 'pumpmedya-sites' ),
		__( 'Start an enquiry', 'pumpmedya-sites' ),
		pumppress_sites_studio_url( 'enquire' )
	),
);

return pumppress_sites_join( $pumppress_sites_studio_blocks );
