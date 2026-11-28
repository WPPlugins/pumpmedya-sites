<?php
/**
 * Title: Little Oven Bakery footer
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

$pumppress_sites_crumb_links = array(
	array( __( 'Celebration cakes', 'pumpmedya-sites' ), pumppress_sites_crumb_url( 'cakes-and-prices' ) . '#signature-drip' ),
	array( __( 'Wedding cakes', 'pumpmedya-sites' ), pumppress_sites_crumb_url( 'cakes-and-prices' ) . '#wedding-tiers' ),
	array( __( 'Cupcakes and boxes', 'pumpmedya-sites' ), pumppress_sites_crumb_url( 'cakes-and-prices' ) . '#cupcake-box' ),
	array( __( 'Allergen table', 'pumpmedya-sites' ), pumppress_sites_crumb_url( 'cakes-and-prices' ) . '#allergens' ),
	array( __( 'Gallery', 'pumpmedya-sites' ), pumppress_sites_crumb_url( 'gallery' ) ),
);

$pumppress_sites_crumb_link_blocks = array();
foreach ( $pumppress_sites_crumb_links as $pumppress_sites_crumb_link ) {
	$pumppress_sites_crumb_link_blocks[] = "<!-- wp:paragraph -->\n<p><a href=\"" . esc_url( $pumppress_sites_crumb_link[1] ) . '">' . esc_html( $pumppress_sites_crumb_link[0] ) . "</a></p>\n<!-- /wp:paragraph -->";
}

$pumppress_sites_crumb_order_blocks = array(
	"<!-- wp:paragraph -->\n<p><a href=\"" . esc_url( pumppress_sites_crumb_phone_href() ) . '">' . esc_html( pumppress_sites_crumb_phone() ) . "</a></p>\n<!-- /wp:paragraph -->",
	"<!-- wp:paragraph -->\n<p><a href=\"mailto:" . esc_attr( pumppress_sites_crumb_email() ) . '">' . esc_html( pumppress_sites_crumb_email() ) . "</a></p>\n<!-- /wp:paragraph -->",
	"<!-- wp:paragraph -->\n<p><a href=\"" . esc_url( pumppress_sites_crumb_whatsapp() ) . '" target="_blank" rel="noreferrer noopener">' . esc_html__( 'WhatsApp us a photo', 'pumpmedya-sites' ) . "</a></p>\n<!-- /wp:paragraph -->",
);
foreach ( pumppress_sites_crumb_hours() as $pumppress_sites_crumb_hour ) {
	$pumppress_sites_crumb_order_blocks[] = "<!-- wp:paragraph -->\n<p>" . esc_html( $pumppress_sites_crumb_hour[0] . ', ' . $pumppress_sites_crumb_hour[1] ) . "</p>\n<!-- /wp:paragraph -->";
}
$pumppress_sites_crumb_order_blocks[] = "<!-- wp:paragraph -->\n<p>" . esc_html__( '@littleovenbristol', 'pumpmedya-sites' ) . "</p>\n<!-- /wp:paragraph -->";

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"46px","bottom":"40px"}}},"backgroundColor":"cocoa-deep","textColor":"on-cocoa-soft","fontSize":"small","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-on-cocoa-soft-color has-cocoa-deep-background-color has-text-color has-background has-small-font-size" style="margin-top:0;padding-top:46px;padding-bottom:40px"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"34px","left":"34px"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"46%"} -->
<div class="wp-block-column" style="flex-basis:46%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"19px","fontWeight":"700"}},"textColor":"white","fontFamily":"display"} -->
<p class="has-white-color has-text-color has-display-font-family" style="font-size:19px;font-weight:700"><?php esc_html_e( 'Little Oven Bakery', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Celebration cakes and patisserie in Bristol. Baked to order on North Street since 2016, collected warm or delivered across Bristol and North Somerset.', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( pumppress_sites_crumb_address() ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"27%"} -->
<div class="wp-block-column" style="flex-basis:27%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"19px","fontWeight":"700"}},"textColor":"white","fontFamily":"display"} -->
<p class="has-white-color has-text-color has-display-font-family" style="font-size:19px;font-weight:700"><?php esc_html_e( 'Cakes', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"7px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><?php echo wp_kses_post( implode( "\n\n", $pumppress_sites_crumb_link_blocks ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"27%"} -->
<div class="wp-block-column" style="flex-basis:27%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"19px","fontWeight":"700"}},"textColor":"white","fontFamily":"display"} -->
<p class="has-white-color has-text-color has-display-font-family" style="font-size:19px;font-weight:700"><?php esc_html_e( 'Order', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"7px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><?php echo wp_kses_post( implode( "\n\n", $pumppress_sites_crumb_order_blocks ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","style":{"border":{"top":{"color":"#ffffff24","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"var:preset|spacing|50"},"padding":{"top":"16px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="border-top-color:#ffffff24;border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--50);padding-top:16px"><!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"on-cocoa-faint"} -->
<p class="has-on-cocoa-faint-color has-text-color" style="font-size:12px"><?php echo esc_html( sprintf( /* translators: %s: year. */ __( 'Fictional demo business for a PumpPress starter site. © %s Little Oven Bakery. Company number 00000000.', 'pumpmedya-sites' ), gmdate( 'Y' ) ) ); ?></p>
<!-- /wp:paragraph --><?php if ( pumppress_sites_credit_enabled() ) : // PHP drops the newline after the closing tag, hence the extra blank line. ?>


<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"on-cocoa-faint"} -->
<p class="has-on-cocoa-faint-color has-text-color" style="font-size:12px"><?php echo wp_kses_post( pumppress_sites_credit_link() ); ?></p>
<!-- /wp:paragraph --><?php endif; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"crumb-callbar","style":{"spacing":{"blockGap":"0","margin":{"top":"0"}}},"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":null}} -->
<div class="wp-block-group crumb-callbar" style="margin-top:0"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"600","textAlign":"center"}},"backgroundColor":"pink","textColor":"cocoa","fontFamily":"display"} -->
<p class="has-text-align-center has-cocoa-color has-pink-background-color has-text-color has-background has-display-font-family" style="font-weight:600"><a href="<?php echo esc_url( pumppress_sites_crumb_url( 'order-and-find-us' ) ); ?>"><?php esc_html_e( 'Order a cake', 'pumpmedya-sites' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600","textAlign":"center"}},"backgroundColor":"cocoa","textColor":"white","fontFamily":"display"} -->
<p class="has-text-align-center has-white-color has-cocoa-background-color has-text-color has-background has-display-font-family" style="font-weight:600"><a href="<?php echo esc_url( pumppress_sites_crumb_phone_href() ); ?>"><?php esc_html_e( 'Call the shop', 'pumpmedya-sites' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
