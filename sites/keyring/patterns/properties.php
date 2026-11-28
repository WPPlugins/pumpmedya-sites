<?php
/**
 * Title: Hartley & Bell properties
 * Description: Properties page of an estate agent: homes for sale and to let as cards, then a registration band.
 * Categories: pumpmedya-sites
 * Keywords: estate agent, properties, for sale, to let
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_keyring_sale = array();
$pumppress_sites_keyring_let  = array();
foreach ( pumppress_sites_keyring_listings() as $pumppress_sites_keyring_listing ) {
	if ( $pumppress_sites_keyring_listing['rent'] ) {
		$pumppress_sites_keyring_let[] = $pumppress_sites_keyring_listing;
	} else {
		$pumppress_sites_keyring_sale[] = $pumppress_sites_keyring_listing;
	}
}

$pumppress_sites_keyring_blocks = array(
	pumppress_sites_keyring_page_header(
		__( 'Properties', 'pumpmedya-sites' ),
		/* translators: 1: number of homes for sale, 2: number of homes to let. */
		sprintf( __( '%1$d for sale, %2$d to let, all within twenty minutes of the branch.', 'pumpmedya-sites' ), count( $pumppress_sites_keyring_sale ), count( $pumppress_sites_keyring_let ) ),
		__( 'Every home listed here has been valued and photographed by our own team. Register and we will call you before it reaches the portals.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_keyring_sechd( '', __( 'For sale', 'pumpmedya-sites' ) ),
				pumppress_sites_keyring_cards( $pumppress_sites_keyring_sale, 4, '14rem' ),
			)
		)
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_keyring_sechd( '', __( 'To let', 'pumpmedya-sites' ) ),
				pumppress_sites_keyring_cards( $pumppress_sites_keyring_let, 3, '17rem' ),
			)
		),
		'surface'
	),

	pumppress_sites_keyring_band( __( 'Not seeing the one?', 'pumpmedya-sites' ), __( 'Register your search and hear about homes before they go online.', 'pumpmedya-sites' ), __( 'Register with us', 'pumpmedya-sites' ) ),
);

return pumppress_sites_join( $pumppress_sites_keyring_blocks );
