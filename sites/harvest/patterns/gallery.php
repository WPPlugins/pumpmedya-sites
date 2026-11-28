<?php
/**
 * Title: Harvest gallery
 * Description: Gallery page of a farm shop: a year on the farm, season by season.
 * Categories: pumpmedya-sites
 * Keywords: gallery, photos, seasons, farm
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_harvest_blocks = array(
	pumppress_sites_harvest_page_header(
		__( 'Gallery', 'pumpmedya-sites' ),
		__( 'A year on the farm, season by season.', 'pumpmedya-sites' ),
		__( 'Photos from the field, the tunnels, the barn and the shop. Follow @coombehollowfarm for what came in this morning.', 'pumpmedya-sites' )
	),
);

// One section per season, alternating the ground colour.
$pumppress_sites_harvest_gallery = pumppress_sites_harvest_gallery();
foreach ( array_keys( pumppress_sites_harvest_seasons() ) as $pumppress_sites_harvest_i => $pumppress_sites_harvest_key ) {
	$pumppress_sites_harvest_indexes = array();
	foreach ( $pumppress_sites_harvest_gallery as $pumppress_sites_harvest_n => $pumppress_sites_harvest_photo ) {
		if ( $pumppress_sites_harvest_key === $pumppress_sites_harvest_photo[0] ) {
			$pumppress_sites_harvest_indexes[] = $pumppress_sites_harvest_n;
		}
	}

	$pumppress_sites_harvest_names    = pumppress_sites_harvest_seasons();
	$pumppress_sites_harvest_blocks[] = pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( $pumppress_sites_harvest_names[ $pumppress_sites_harvest_key ] ),
				pumppress_sites_harvest_gallery_cards( $pumppress_sites_harvest_indexes, 3, '30' ),
			)
		),
		$pumppress_sites_harvest_i % 2 ? 'surface' : ''
	);
}

return pumppress_sites_join( $pumppress_sites_harvest_blocks );
