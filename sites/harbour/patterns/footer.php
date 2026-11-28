<?php
/**
 * Title: Harbour footer
 * Inserter: no
 *
 * Written to the footer template part on import. The "PumpPress by Pumpmedya"
 * credit link is added only when the site owner opts in on the import
 * screen (or with --credit in WP-CLI).
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_harbour_links = array(
	array( __( 'Menu', 'pumpmedya-sites' ), pumppress_sites_harbour_url( 'menu' ) ),
	array( __( 'Takeaway pre-order', 'pumpmedya-sites' ), pumppress_sites_harbour_url( 'menu' ) . '#takeaway' ),
	array( __( 'The place', 'pumpmedya-sites' ), pumppress_sites_harbour_url( 'the-place' ) ),
	array( __( 'Our boats', 'pumpmedya-sites' ), pumppress_sites_harbour_url( 'about' ) ),
	array( __( 'Opening hours', 'pumpmedya-sites' ), pumppress_sites_harbour_url( 'find-us' ) ),
);

$pumppress_sites_harbour_link_blocks = array();
foreach ( $pumppress_sites_harbour_links as $pumppress_sites_harbour_link ) {
	$pumppress_sites_harbour_link_blocks[] = "<!-- wp:paragraph -->\n<p><a href=\"" . esc_url( $pumppress_sites_harbour_link[1] ) . '">' . esc_html( $pumppress_sites_harbour_link[0] ) . "</a></p>\n<!-- /wp:paragraph -->";
}

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"44px","bottom":"48px"}}},"backgroundColor":"navy","textColor":"on-navy-soft","fontSize":"small","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-on-navy-soft-color has-navy-background-color has-text-color has-background has-small-font-size" style="margin-top:0;padding-top:44px;padding-bottom:48px"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"32px","left":"32px"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"44%"} -->
<div class="wp-block-column" style="flex-basis:44%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"17px","fontWeight":"700"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-size:17px;font-weight:700"><?php esc_html_e( 'The Lobster Pot', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Seafood and chips on the quay. 74 covers on the quay at Whitby, a takeaway hatch on the pier side, and a catch board that changes with the tide.', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( '12 Pier Road, Whitby, North Yorkshire YO21 3PU', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"28%"} -->
<div class="wp-block-column" style="flex-basis:28%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"17px","fontWeight":"700"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-size:17px;font-weight:700"><?php esc_html_e( 'Eat with us', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><?php echo wp_kses_post( implode( "\n\n", $pumppress_sites_harbour_link_blocks ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"28%"} -->
<div class="wp-block-column" style="flex-basis:28%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"17px","fontWeight":"700"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-size:17px;font-weight:700"><?php esc_html_e( 'Find us', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><a href="<?php echo esc_url( pumppress_sites_harbour_phone_href() ); ?>"><?php echo esc_html( pumppress_sites_harbour_phone() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="mailto:bookings@lobsterpotwhitby.example">bookings@lobsterpotwhitby.example</a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Serving since 1978', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Food hygiene rating 5 · MSC chain of custody', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","style":{"border":{"top":{"color":"#ffffff24","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"var:preset|spacing|50"},"padding":{"top":"16px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="border-top-color:#ffffff24;border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--50);padding-top:16px"><!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"on-navy-soft"} -->
<p class="has-on-navy-soft-color has-text-color" style="font-size:12px"><?php echo esc_html( sprintf( /* translators: %s: year. */ __( 'Fictional demo business for a PumpPress starter site. © %s The Lobster Pot.', 'pumpmedya-sites' ), gmdate( 'Y' ) ) ); ?></p>
<!-- /wp:paragraph --><?php if ( pumppress_sites_credit_enabled() ) : // PHP drops the newline after the closing tag, hence the extra blank line. ?>


<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"on-navy-soft"} -->
<p class="has-on-navy-soft-color has-text-color" style="font-size:12px"><?php echo wp_kses_post( pumppress_sites_credit_link() ); ?></p>
<!-- /wp:paragraph --><?php endif; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"harbour-callbar","style":{"spacing":{"blockGap":"0","margin":{"top":"0"}}},"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":null}} -->
<div class="wp-block-group harbour-callbar" style="margin-top:0"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","textAlign":"center"}},"backgroundColor":"accent","textColor":"contrast","fontFamily":"display"} -->
<p class="has-text-align-center has-contrast-color has-accent-background-color has-text-color has-background has-display-font-family" style="font-weight:700"><a href="<?php echo esc_url( pumppress_sites_harbour_phone_href() ); ?>"><?php esc_html_e( 'Book a table', 'pumpmedya-sites' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","textAlign":"center"}},"backgroundColor":"navy","textColor":"base","fontFamily":"display"} -->
<p class="has-text-align-center has-base-color has-navy-background-color has-text-color has-background has-display-font-family" style="font-weight:700"><a href="<?php echo esc_url( pumppress_sites_harbour_url( 'menu' ) ); ?>"><?php esc_html_e( 'See the menu', 'pumpmedya-sites' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
