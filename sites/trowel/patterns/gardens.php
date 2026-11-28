<?php
/**
 * Title: Greenway gardens
 * Description: Gallery page of a garden design and build company: eight finished gardens with size and time on site, then one slope in detail with a before and after.
 * Categories: pumpmedya-sites
 * Keywords: landscaping, gallery, projects, before and after
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_trowel_blocks = array(
	pumppress_sites_trowel_page_header(
		__( 'Gardens', 'pumpmedya-sites' ),
		__( 'Every one of these is somebody in Surrey.', 'pumpmedya-sites' ),
		__( 'Plot size, what we built and how long the crew was on site. Photographs are taken at handover, then again the following summer once the planting has filled in.', 'pumpmedya-sites' )
	),

	pumppress_sites_section( pumppress_sites_trowel_project_cards( 0, 4 ) ),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_join(
				array(
					pumppress_sites_intro(
						__( 'Shalford, spring', 'pumpmedya-sites' ),
						__( 'The one everybody asks about.', 'pumpmedya-sites' ),
						__( 'A 1.9 metre fall across 210 m², wet at the bottom all winter, unusable at the top. We cut three terraces, put a land drain under the lowest one and took the sandstone right up to the house.', 'pumpmedya-sites' )
					),
					pumppress_sites_trowel_list(
						array(
							__( '210 m² of garden, 62 m² of it paved', 'pumpmedya-sites' ),
							__( 'Seven weeks on site, two crews', 'pumpmedya-sites' ),
							__( '340 plants in nine species, all still in at year two', 'pumpmedya-sites' ),
						),
						'trowel-plain',
						'muted'
					),
					pumppress_sites_buttons( array( pumppress_sites_trowel_button( __( 'Talk about a slope like this', 'pumpmedya-sites' ), pumppress_sites_trowel_url( 'contact' ) ) ), '50' ),
				)
			),
			pumppress_sites_trowel_before_after( __( 'The levelled plot in March, the finished lawn in May.', 'pumpmedya-sites' ) ),
			'48%',
			'center'
		),
		'paper',
		false,
		'',
		false
	),

	pumppress_sites_trowel_band(
		__( 'Want yours photographed next spring?', 'pumpmedya-sites' ),
		__( 'We are booking builds across Guildford and Surrey now.', 'pumpmedya-sites' ),
		__( 'Book a garden visit', 'pumpmedya-sites' ),
		pumppress_sites_trowel_url( 'contact' )
	),
);

return pumppress_sites_join( $pumppress_sites_trowel_blocks );
