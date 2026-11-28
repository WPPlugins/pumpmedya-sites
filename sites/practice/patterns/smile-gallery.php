<?php
/**
 * Title: Bramble Dental smile gallery
 * Description: Gallery page of a dental practice: six picture cards of patient results and the practice, then a booking band.
 * Categories: pumpmedya-sites
 * Keywords: dentist, gallery, smiles, results
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_practice_blocks = array(
	pumppress_sites_practice_page_header(
		__( 'Smile gallery', 'pumpmedya-sites' ),
		/* translators: %s: the emphasised words of the heading. */
		pumppress_sites_practice_title( __( 'Real results, %s', 'pumpmedya-sites' ), __( 'real patients.', 'pumpmedya-sites' ) ),
		__( 'Shared with permission. Every case had a written plan and a fixed price before we started.', 'pumpmedya-sites' )
	),

	pumppress_sites_section( pumppress_sites_practice_smile_cards() ),

	pumppress_sites_practice_band( __( 'Want to see what is possible for you?', 'pumpmedya-sites' ), __( 'Invisalign and cosmetic consultations are free, with a 3D preview.', 'pumpmedya-sites' ), __( 'Book a free consultation', 'pumpmedya-sites' ) ),
);

return pumppress_sites_join( $pumppress_sites_practice_blocks );
