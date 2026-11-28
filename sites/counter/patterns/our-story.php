<?php
/**
 * Title: Marmara Bakery our story
 * Description: About page of a bakery: the story, how the bread is baked, a gallery and a closing band.
 * Categories: pumpmedya-sites
 * Keywords: bakery, about, story, family
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_counter_blocks = array(
	pumppress_sites_counter_page_header(
		__( 'Our story', 'pumpmedya-sites' ),
		__( 'A simit recipe from Bursa and a shop on Hertford Road.', 'pumpmedya-sites' ),
		__( 'Kemal learned in his father\'s bakery. Ayşe ran the numbers. In 2015 they took the lease on a former launderette, put in one deck oven, and sold out by ten on the first morning.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_counter_image( 'bakers.svg', __( 'Kemal shaping dough', 'pumpmedya-sites' ), '4/3', '16px' ),
			pumppress_sites_join(
				array(
					pumppress_sites_heading( __( 'How we bake.', 'pumpmedya-sites' ) ),
					pumppress_sites_lead( __( 'Flour from a mill in Kent, sesame from Bursa, a sourdough that has been alive since the day we opened. Nothing arrives frozen; the ovens go on at four, the doors open at seven, and whatever is left at closing goes to the food bank on Ordnance Road.', 'pumpmedya-sites' ) ),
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
		pumppress_sites_counter_masonry( pumppress_sites_counter_gallery() ),
		'',
		true
	),

	pumppress_sites_counter_band(
		__( 'Come and taste it.', 'pumpmedya-sites' ),
		__( 'Open 7 days. Coffee is on us on your first visit; just say you read this.', 'pumpmedya-sites' ),
		pumppress_sites_counter_button( __( 'Find us', 'pumpmedya-sites' ), pumppress_sites_counter_url( 'find-us' ), 'butter' )
	),
);

return pumppress_sites_join( $pumppress_sites_counter_blocks );
