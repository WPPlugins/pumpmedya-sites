<?php
/**
 * Title: Lowther Vane work
 * Description: Front page of an architecture practice: full width hero, project index, a small studio statement, how we work and an enquiry band.
 * Categories: pumpmedya-sites
 * Keywords: architecture, interiors, studio, projects, portfolio
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_studio_hero_title = esc_html__( 'Buildings that are', 'pumpmedya-sites' ) . ' <em>' . esc_html__( 'quiet', 'pumpmedya-sites' ) . '</em> ' . esc_html__( 'about how much work they do.', 'pumpmedya-sites' );

$pumppress_sites_studio_blocks = array(
	pumppress_sites_studio_hero(
		__( 'Architecture and interiors, Bristol', 'pumpmedya-sites' ),
		$pumppress_sites_studio_hero_title,
		__( 'An independent studio of eight on Corn Street. Houses, workplaces, restaurants and galleries across the South West, from the first sketch to the last snag.', 'pumpmedya-sites' )
	),

	pumppress_sites_studio_image_full( 'hero.svg', __( 'Kingsdown House, the garden room at dusk', 'pumpmedya-sites' ), '16/8.5' ),

	pumppress_sites_studio_hero_caption(
		'<strong>' . pumppress_sites_text( __( 'Kingsdown House', 'pumpmedya-sites' ) ) . '</strong>' . pumppress_sites_text( __( ', Bristol, completed 2026', 'pumpmedya-sites' ) ),
		pumppress_sites_text( __( 'RIBA South West award', 'pumpmedya-sites' ) )
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_studio_intro( __( 'Project index', 'pumpmedya-sites' ), __( 'Selected work, 2022 to 2026.', 'pumpmedya-sites' ) ),
				'<!-- wp:spacer {"height":"40px"} -->' . "\n" . '<div style="height:40px" aria-hidden="true" class="wp-block-spacer"></div>' . "\n<!-- /wp:spacer -->",
				pumppress_sites_studio_index(),
				'<!-- wp:spacer {"height":"28px"} -->' . "\n" . '<div style="height:28px" aria-hidden="true" class="wp-block-spacer"></div>' . "\n<!-- /wp:spacer -->",
				pumppress_sites_studio_arrow( __( 'All projects', 'pumpmedya-sites' ), pumppress_sites_studio_url( 'projects' ) ),
			)
		)
	),

	pumppress_sites_section(
		pumppress_sites_studio_statement(
			pumppress_sites_heading( __( 'A small studio, on purpose.', 'pumpmedya-sites' ) ),
			pumppress_sites_join(
				array(
					pumppress_sites_lead( __( 'Two directors, one associate, and a team that stays the same from your first meeting to handover. We take on around twelve projects a year so that a director draws, not just signs off. Most of our work comes from people who have lived or worked in something we made.', 'pumpmedya-sites' ) ),
					pumppress_sites_studio_facts(),
				)
			),
			'40%'
		),
		'',
		true,
		'',
		false
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_join(
				array(
					pumppress_sites_studio_intro(
						__( 'How we work', 'pumpmedya-sites' ),
						__( 'Drawn by hand first, then in detail.', 'pumpmedya-sites' ),
						__( 'Every project starts with a model on the table and a walk around the site. We write fees down before we draw a line, and we explain them in plain English on the services page.', 'pumpmedya-sites' )
					),
					'<!-- wp:spacer {"height":"24px"} -->' . "\n" . '<div style="height:24px" aria-hidden="true" class="wp-block-spacer"></div>' . "\n<!-- /wp:spacer -->",
					pumppress_sites_studio_arrow( __( 'Services and fees', 'pumpmedya-sites' ), pumppress_sites_studio_url( 'services' ) ),
				)
			),
			pumppress_sites_studio_image( 'studio.svg', __( 'The studio on Corn Street', 'pumpmedya-sites' ), '4/5' ),
			'50%',
			'center'
		),
		'',
		true,
		'',
		false
	),

	pumppress_sites_studio_band(
		__( 'Enquire', 'pumpmedya-sites' ),
		__( 'Tell us about the site.', 'pumpmedya-sites' ),
		__( 'A postcode and a paragraph is enough to start. We reply within two working days and the first conversation is free.', 'pumpmedya-sites' ),
		__( 'Start an enquiry', 'pumpmedya-sites' ),
		pumppress_sites_studio_url( 'enquire' )
	),
);

return pumppress_sites_join( $pumppress_sites_studio_blocks );
