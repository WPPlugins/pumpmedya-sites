<?php
/**
 * Title: Harvest footer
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

$pumppress_sites_harvest_hour_blocks = array();
foreach ( pumppress_sites_harvest_hours() as $pumppress_sites_harvest_row ) {
	/* translators: 1: day, 2: opening hours. */
	$pumppress_sites_harvest_hour_blocks[] = "<!-- wp:paragraph -->\n<p>" . esc_html( sprintf( __( '%1$s: %2$s', 'pumpmedya-sites' ), $pumppress_sites_harvest_row[0], $pumppress_sites_harvest_row[1] ) ) . "</p>\n<!-- /wp:paragraph -->";
}
$pumppress_sites_harvest_hour_blocks[] = "<!-- wp:paragraph -->\n<p>" . esc_html( pumppress_sites_harvest_cafe() ) . "</p>\n<!-- /wp:paragraph -->";

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"44px","bottom":"48px"}}},"backgroundColor":"green-deep","textColor":"on-green-soft","fontSize":"small","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-on-green-soft-color has-green-deep-background-color has-text-color has-background has-small-font-size" style="margin-top:0;padding-top:44px;padding-bottom:48px"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"32px","left":"32px"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"41%"} -->
<div class="wp-block-column" style="flex-basis:41%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"20px","fontWeight":"600"}},"textColor":"white","fontFamily":"display"} -->
<p class="has-white-color has-text-color has-display-font-family" style="font-size:20px;font-weight:600"><?php esc_html_e( 'Coombe Hollow Farm', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( '140 acres of organic veg above the Teign since 1987. Boxes on Tuesdays, shop and cafe six days.', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( pumppress_sites_harvest_address() ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"29.5%"} -->
<div class="wp-block-column" style="flex-basis:29.5%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"20px","fontWeight":"600"}},"textColor":"white","fontFamily":"display"} -->
<p class="has-white-color has-text-color has-display-font-family" style="font-size:20px;font-weight:600"><?php esc_html_e( 'Farm shop hours', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><?php echo wp_kses_post( implode( "\n\n", $pumppress_sites_harvest_hour_blocks ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"29.5%"} -->
<div class="wp-block-column" style="flex-basis:29.5%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"20px","fontWeight":"600"}},"textColor":"white","fontFamily":"display"} -->
<p class="has-white-color has-text-color has-display-font-family" style="font-size:20px;font-weight:600"><?php esc_html_e( 'Say hello', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><a href="<?php echo esc_url( pumppress_sites_harvest_phone_href() ); ?>"><?php echo esc_html( pumppress_sites_harvest_phone() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="mailto:<?php echo esc_attr( pumppress_sites_harvest_email() ); ?>"><?php echo esc_html( pumppress_sites_harvest_email() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Instagram @coombehollowfarm', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","style":{"border":{"top":{"color":"#ffffff26","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"var:preset|spacing|50"},"padding":{"top":"16px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="border-top-color:#ffffff26;border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--50);padding-top:16px"><!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"on-green-faint"} -->
<p class="has-on-green-faint-color has-text-color" style="font-size:12px"><?php echo esc_html( sprintf( /* translators: %s: year. */ __( 'Fictional demo business for a PumpPress starter site. © %s Coombe Hollow Farm. Certified organic (fictional certificate number DV-0417).', 'pumpmedya-sites' ), gmdate( 'Y' ) ) ); ?></p>
<!-- /wp:paragraph --><?php if ( pumppress_sites_credit_enabled() ) : // PHP drops the newline after the closing tag, hence the extra blank line. ?>


<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"on-green-faint"} -->
<p class="has-on-green-faint-color has-text-color" style="font-size:12px"><?php echo wp_kses_post( pumppress_sites_credit_link() ); ?></p>
<!-- /wp:paragraph --><?php endif; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
