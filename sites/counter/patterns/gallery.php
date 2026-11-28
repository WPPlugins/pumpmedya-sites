<?php
/**
 * Title: Marmara Bakery gallery
 * Description: Gallery page of a bakery: a masonry wall of pictures from the ovens and the counter.
 * Categories: pumpmedya-sites
 * Keywords: bakery, gallery, photos
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

// The wall shows the gallery pictures first, then one picture per menu item, as on the demo site.
$pumppress_sites_counter_wall = pumppress_sites_counter_gallery();
foreach ( pumppress_sites_counter_menu() as $pumppress_sites_counter_group ) {
	foreach ( $pumppress_sites_counter_group['items'] as $pumppress_sites_counter_item ) {
		$pumppress_sites_counter_wall[] = array( $pumppress_sites_counter_item[3], $pumppress_sites_counter_item[0] );
	}
}

$pumppress_sites_counter_blocks = array(
	pumppress_sites_counter_page_header(
		__( 'Gallery', 'pumpmedya-sites' ),
		__( 'From the ovens, this week.', 'pumpmedya-sites' ),
		__( 'Photos from the bake and the counter. Follow @marmarabakery for what is out today.', 'pumpmedya-sites' )
	),

	pumppress_sites_section( pumppress_sites_counter_masonry( $pumppress_sites_counter_wall ) ),
);

return pumppress_sites_join( $pumppress_sites_counter_blocks );
