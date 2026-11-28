<?php
/**
 * Title: Radley Heating services
 * Description: Services page of an emergency plumber and heating engineer: six services with prices, the published price list, boiler makes and questions.
 * Categories: pumpmedya-sites
 * Keywords: plumber, services, boiler, prices, faq
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_spanner_rows = array();
foreach ( pumppress_sites_spanner_services() as $pumppress_sites_spanner_service ) {
	/* translators: %s: service name in lower case. */
	$pumppress_sites_spanner_book = sprintf( __( 'Book %s', 'pumpmedya-sites' ), function_exists( 'mb_strtolower' ) ? mb_strtolower( $pumppress_sites_spanner_service['title'] ) : strtolower( $pumppress_sites_spanner_service['title'] ) );

	$pumppress_sites_spanner_meta = '<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group"><!-- wp:paragraph {"align":"right","style":{"typography":{"fontSize":"26px","lineHeight":"1.2"}},"textColor":"navy","fontFamily":"display"} -->' . "\n"
		. '<p class="has-text-align-right has-navy-color has-text-color has-display-font-family" style="font-size:26px;line-height:1.2">' . pumppress_sites_text( $pumppress_sites_spanner_service['from'] ) . "</p>\n<!-- /wp:paragraph -->\n\n"
		. '<!-- wp:paragraph {"align":"right","style":{"typography":{"fontSize":"13px","fontWeight":"700","letterSpacing":"0.06em","textTransform":"uppercase"}},"textColor":"subtle"} -->' . "\n"
		. '<p class="has-text-align-right has-subtle-color has-text-color" style="font-size:13px;font-weight:700;letter-spacing:0.06em;text-transform:uppercase">' . pumppress_sites_text( $pumppress_sites_spanner_service['speed'] ) . "</p>\n<!-- /wp:paragraph --></div>\n<!-- /wp:group -->";

	$pumppress_sites_spanner_text = pumppress_sites_join(
		array(
			pumppress_sites_heading( $pumppress_sites_spanner_service['title'], 3 ),
			pumppress_sites_paragraph( pumppress_sites_text( $pumppress_sites_spanner_service['blurb'] ), 'muted', 'medium' ),
			pumppress_sites_buttons( array( pumppress_sites_spanner_button( $pumppress_sites_spanner_book, pumppress_sites_spanner_url( 'contact' ), 'line' ) ), '30' ),
		)
	);

	$pumppress_sites_spanner_rows[] = '<!-- wp:group {"className":"spanner-row","style":{"border":{"bottom":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"30px","bottom":"30px"}}},"layout":{"type":"default"},"anchor":"' . $pumppress_sites_spanner_service['slug'] . '"} -->' . "\n"
		. '<div class="wp-block-group spanner-row" id="' . esc_attr( $pumppress_sites_spanner_service['slug'] ) . '" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-style:solid;border-bottom-width:1px;padding-top:30px;padding-bottom:30px">'
		. '<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"30px","left":"30px"}}}} -->' . "\n"
		. '<div class="wp-block-columns"><!-- wp:column {"width":"26%"} -->' . "\n"
		. '<div class="wp-block-column" style="flex-basis:26%">' . pumppress_sites_spanner_image( $pumppress_sites_spanner_service['img'], $pumppress_sites_spanner_service['title'], '4/3', '4px' ) . "</div>\n<!-- /wp:column -->\n\n"
		. '<!-- wp:column {"width":"52%"} -->' . "\n"
		. '<div class="wp-block-column" style="flex-basis:52%">' . $pumppress_sites_spanner_text . "</div>\n<!-- /wp:column -->\n\n"
		. '<!-- wp:column {"width":"22%"} -->' . "\n"
		. '<div class="wp-block-column" style="flex-basis:22%">' . $pumppress_sites_spanner_meta . "</div>\n<!-- /wp:column --></div>\n<!-- /wp:columns -->"
		. "</div>\n<!-- /wp:group -->";
}

$pumppress_sites_spanner_blocks = array(
	pumppress_sites_spanner_page_header(
		__( 'Services', 'pumpmedya-sites' ),
		__( 'From a dripping stopcock to a boiler on the floor by teatime.', 'pumpmedya-sites' ),
		__( 'Prices below are the ones you will be charged, not a starting point that grows on the doorstep. Parts are quoted and shown to you before they go in.', 'pumpmedya-sites' )
	),

	pumppress_sites_section( implode( "\n\n", $pumppress_sites_spanner_rows ) ),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_spanner_intro(
					__( 'Price list', 'pumpmedya-sites' ),
					__( 'Call-out and labour, published.', 'pumpmedya-sites' ),
					__( 'Evening rate runs 18:00 to 07:00 and all day Sunday. Bank holidays are charged at the evening rate.', 'pumpmedya-sites' )
				),
				'<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->' . "\n"
					. '<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--50)">' . pumppress_sites_spanner_price_table( __( 'An engineer at your door within 90 minutes, or the call-out is free.', 'pumpmedya-sites' ) ) . "</div>\n<!-- /wp:group -->",
			)
		),
		'surface'
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_spanner_intro(
					__( 'Makes and models', 'pumpmedya-sites' ),
					__( 'We hold parts for these on the van.', 'pumpmedya-sites' ),
					__( 'We service and repair every domestic gas boiler sold in the UK in the last twenty years. For these makes the common failure parts are already with the engineer, so the fault is usually cleared on the first visit.', 'pumpmedya-sites' )
				),
				pumppress_sites_spanner_brands(),
			)
		)
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Questions', 'pumpmedya-sites' ), 'accent-deep' ),
				pumppress_sites_heading( __( 'The things people ask before they ring.', 'pumpmedya-sites' ) ),
				pumppress_sites_spanner_faqs(),
			)
		),
		'',
		true
	),

	pumppress_sites_spanner_band(
		__( 'Not sure which one you need?', 'pumpmedya-sites' ),
		__( 'Describe the symptom on the phone and we will tell you straight, including when the answer is that you do not need us yet.', 'pumpmedya-sites' )
	),
);

return pumppress_sites_join( $pumppress_sites_spanner_blocks );
