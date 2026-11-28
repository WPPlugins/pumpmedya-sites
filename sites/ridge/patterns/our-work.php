<?php
/**
 * Title: Ashworth Roofing our work
 * Description: Gallery page of a roofing contractor: nine recent jobs with the covering and the days on site, then the photo to price card.
 * Categories: pumpmedya-sites
 * Keywords: roofing, gallery, projects, drone
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_ridge_reviews = pumppress_sites_ridge_review_list();

$pumppress_sites_ridge_next = pumppress_sites_join(
	array(
		pumppress_sites_intro(
			__( 'Yours next', 'pumpmedya-sites' ),
			__( 'Send us the roof and we will send you the price.', 'pumpmedya-sites' ),
			__( 'A photo from the pavement is enough to start. If we need to get above it, the drone survey costs you nothing and the photographs are yours either way.', 'pumpmedya-sites' )
		),
		'<!-- wp:group {"style":{"spacing":{"margin":{"top":"28px"}}},"layout":{"type":"default"}} -->' . "\n" . '<div class="wp-block-group" style="margin-top:28px">' . pumppress_sites_ridge_review_card( $pumppress_sites_ridge_reviews[2] ) . "</div>\n<!-- /wp:group -->",
	)
);

$pumppress_sites_ridge_blocks = array(
	pumppress_sites_ridge_page_header(
		__( 'Our work', 'pumpmedya-sites' ),
		__( 'The bit you can never see for yourself.', 'pumpmedya-sites' ),
		__( 'Every job is flown with the drone before we start and again once the scaffold is down, so you get the same view of your roof that we do. These are from the last twelve months across Sheffield and South Yorkshire.', 'pumpmedya-sites' )
	),

	// All nine jobs.
	pumppress_sites_section( pumppress_sites_ridge_project_cards( 9 ) ),

	// Yours next.
	pumppress_sites_section(
		pumppress_sites_columns( $pumppress_sites_ridge_next, pumppress_sites_ridge_quote_card( true ), '48%' ),
		'surface',
		false,
		'',
		false
	),

	pumppress_sites_ridge_band( __( 'Want your roof in here next spring?', 'pumpmedya-sites' ), pumppress_sites_ridge_hours() ),
);

return pumppress_sites_join( $pumppress_sites_ridge_blocks );
