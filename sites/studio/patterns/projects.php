<?php
/**
 * Title: Lowther Vane projects
 * Description: Project gallery of an architecture practice: eight completed projects with type, location, year and a short description.
 * Categories: pumpmedya-sites
 * Keywords: architecture, projects, gallery, portfolio
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_studio_blocks = array(
	pumppress_sites_studio_page_header(
		__( 'Projects', 'pumpmedya-sites' ),
		__( 'Completed work, 2022 to now.', 'pumpmedya-sites' ),
		__( 'Every project here was photographed after at least six months of use, with the owners\' furniture and the marks of living in.', 'pumpmedya-sites' )
	),

	pumppress_sites_section( pumppress_sites_studio_project_cards(), '', true ),
);

return pumppress_sites_join( $pumppress_sites_studio_blocks );
