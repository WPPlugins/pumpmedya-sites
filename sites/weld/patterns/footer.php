<?php
/**
 * Title: Tyne Fabrications footer
 * Inserter: no
 *
 * Written to the footer template part on import. The "PumpPress by Pumpmedya"
 * credit link is added only when the site owner opts in on the import
 * screen (or with --credit in WP-CLI). The call bar after the footer shows
 * on phones only.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_weld_links = array(
	array( __( 'Structural steelwork', 'pumpmedya-sites' ), 'structural' ),
	array( __( 'Architectural metalwork', 'pumpmedya-sites' ), 'architectural' ),
	array( __( 'Site welding and repairs', 'pumpmedya-sites' ), 'site-welding' ),
	array( __( 'Mezzanine floors', 'pumpmedya-sites' ), 'mezzanine' ),
	array( __( 'Delivery and erection', 'pumpmedya-sites' ), 'erection' ),
);

$pumppress_sites_weld_link_blocks = array();
foreach ( $pumppress_sites_weld_links as $pumppress_sites_weld_link ) {
	$pumppress_sites_weld_link_blocks[] = "<!-- wp:paragraph -->\n<p><a href=\"" . esc_url( pumppress_sites_weld_url( 'services' ) . '#' . $pumppress_sites_weld_link[1] ) . '">' . esc_html( $pumppress_sites_weld_link[0] ) . "</a></p>\n<!-- /wp:paragraph -->";
}

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"44px","bottom":"46px"}}},"backgroundColor":"black-deep","textColor":"on-black-soft","fontSize":"small","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-on-black-soft-color has-black-deep-background-color has-text-color has-background has-small-font-size" style="margin-top:0;padding-top:44px;padding-bottom:46px"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"30px","left":"30px"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"44%"} -->
<div class="wp-block-column" style="flex-basis:44%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"22px","textTransform":"uppercase","letterSpacing":"0.06em"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-size:22px;letter-spacing:0.06em;text-transform:uppercase"><?php esc_html_e( 'Tyne Fabrications', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Structural steel and metalwork across Newcastle and the North East. Fabricating to EN 1090-2 EXC3 since 1986. 40 tonnes a week through the shop, 2,800 m² under two 10 tonne cranes.', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( pumppress_sites_weld_address() ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"28%"} -->
<div class="wp-block-column" style="flex-basis:28%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"22px","textTransform":"uppercase","letterSpacing":"0.06em"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-size:22px;letter-spacing:0.06em;text-transform:uppercase"><?php esc_html_e( 'What we make', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><?php echo implode( "\n\n", $pumppress_sites_weld_link_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"28%"} -->
<div class="wp-block-column" style="flex-basis:28%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"22px","textTransform":"uppercase","letterSpacing":"0.06em"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-size:22px;letter-spacing:0.06em;text-transform:uppercase"><?php esc_html_e( 'Estimating', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><a href="<?php echo esc_url( pumppress_sites_weld_phone_href() ); ?>"><?php echo esc_html( pumppress_sites_weld_phone() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( 'mailto:' . pumppress_sites_weld_email() ); ?>"><?php echo esc_html( pumppress_sites_weld_email() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( pumppress_sites_weld_hours() ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( implode( ' · ', array_slice( pumppress_sites_weld_certs(), 0, 3 ) ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","style":{"border":{"top":{"color":"var:preset|color|dark-line","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"var:preset|spacing|50"},"padding":{"top":"16px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="border-top-color:var(--wp--preset--color--dark-line);border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--50);padding-top:16px"><!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"on-black-soft"} -->
<p class="has-on-black-soft-color has-text-color" style="font-size:12px"><?php echo esc_html( sprintf( /* translators: %s: year. */ __( 'Fictional demo business for a PumpPress starter site. © %s Tyne Fabrications. Company number 00000000.', 'pumpmedya-sites' ), gmdate( 'Y' ) ) ); ?></p>
<!-- /wp:paragraph --><?php if ( pumppress_sites_credit_enabled() ) : // PHP drops the newline after the closing tag, hence the extra blank line. ?>


<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"on-black-soft"} -->
<p class="has-on-black-soft-color has-text-color" style="font-size:12px"><?php echo pumppress_sites_credit_link(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by the helper. ?></p>
<!-- /wp:paragraph --><?php endif; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"weld-callbar","style":{"spacing":{"blockGap":"0","margin":{"top":"0"}}},"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":null}} -->
<div class="wp-block-group weld-callbar" style="margin-top:0"><!-- wp:paragraph {"style":{"typography":{"fontSize":"20px","letterSpacing":"0.09em","textTransform":"uppercase","textAlign":"center"}},"backgroundColor":"black","textColor":"base","fontFamily":"display"} -->
<p class="has-text-align-center has-base-color has-black-background-color has-text-color has-background has-display-font-family" style="font-size:20px;letter-spacing:0.09em;text-transform:uppercase"><a href="<?php echo esc_url( pumppress_sites_weld_phone_href() ); ?>"><?php esc_html_e( 'Call the shop', 'pumpmedya-sites' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"20px","letterSpacing":"0.09em","textTransform":"uppercase","textAlign":"center"}},"backgroundColor":"accent","textColor":"contrast","fontFamily":"display"} -->
<p class="has-text-align-center has-contrast-color has-accent-background-color has-text-color has-background has-display-font-family" style="font-size:20px;letter-spacing:0.09em;text-transform:uppercase"><a href="<?php echo esc_url( pumppress_sites_weld_url( 'contact' ) ); ?>"><?php esc_html_e( 'Send drawings', 'pumpmedya-sites' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
