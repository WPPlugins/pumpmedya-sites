<?php
/**
 * Title: Harvest the farm
 * Description: About page of a farm shop: the story, the soil and organic certification, the family and a picture row.
 * Categories: pumpmedya-sites
 * Keywords: farm, about, organic, family
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_harvest_blocks = array(
	pumppress_sites_harvest_page_header(
		__( 'The farm', 'pumpmedya-sites' ),
		__( '140 acres, two generations, one rotation.', 'pumpmedya-sites' ),
		__( 'Martin\'s parents bought Coombe Hollow in 1987 as a dairy that was losing money. They put the cows out to a neighbour, fenced off the best south-facing field, and grew leeks. Everything since has grown from that field.', 'pumpmedya-sites' )
	),

	// The soil.
	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_harvest_image( 'south-field.svg', __( 'The south field in early summer', 'pumpmedya-sites' ), '4/3', '22px 22px 22px 6px' ),
			pumppress_sites_join(
				array(
					pumppress_sites_intro(
						__( 'The soil', 'pumpmedya-sites' ),
						__( 'Eight-year rotation. Nothing synthetic, ever.', 'pumpmedya-sites' ),
						__( 'We run eight fields in rotation: two years of clover ley to build the soil, then roots, brassicas, legumes, alliums, squash and salads before the clover comes round again. Muck comes from the dairy next door, compost from our own heaps. It is slower and it is why the carrots taste of something.', 'pumpmedya-sites' )
					),
					'<!-- wp:spacer {"height":"24px"} -->' . "\n" . '<div style="height:24px" aria-hidden="true" class="wp-block-spacer"></div>' . "\n<!-- /wp:spacer -->",
					pumppress_sites_harvest_cert(),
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

	// The family.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'The family', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'Who you will meet at the gate.', 'pumpmedya-sites' ) ),
				pumppress_sites_harvest_family(),
			)
		),
		'surface'
	),

	// A picture row.
	pumppress_sites_section( pumppress_sites_harvest_gallery_cards( array( 0, 1, 2 ), 3, '' ) ),

	pumppress_sites_harvest_band( __( 'Walk the fields with us.', 'pumpmedya-sites' ), __( 'Open farm mornings on the first Saturday of the month, 10:00, free, wellies advised.', 'pumpmedya-sites' ), __( 'Ask about a visit', 'pumpmedya-sites' ), 'delivery-and-contact' ),
);

return pumppress_sites_join( $pumppress_sites_harvest_blocks );
