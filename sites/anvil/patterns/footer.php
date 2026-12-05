<?php
/**
 * Title: Kestrel Precision footer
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

$pumppress_sites_anvil_link_blocks = array();
foreach ( pumppress_sites_anvil_capabilities() as $pumppress_sites_anvil_cap ) {
	$pumppress_sites_anvil_link_blocks[] = "<!-- wp:paragraph -->\n<p><a href=\"" . esc_url( pumppress_sites_anvil_url( 'capabilities' ) . '#' . $pumppress_sites_anvil_cap['slug'] ) . '">' . esc_html( $pumppress_sites_anvil_cap['title'] ) . "</a></p>\n<!-- /wp:paragraph -->";
}

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"44px","bottom":"48px"}}},"backgroundColor":"gun-deep","textColor":"on-gun-soft","fontSize":"small","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-on-gun-soft-color has-gun-deep-background-color has-text-color has-background has-small-font-size" style="margin-top:0;padding-top:44px;padding-bottom:48px"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"32px","left":"32px"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"42%"} -->
<div class="wp-block-column" style="flex-basis:42%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"18px","textTransform":"uppercase","letterSpacing":"0.06em"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-size:18px;letter-spacing:0.06em;text-transform:uppercase"><?php esc_html_e( 'Kestrel Precision', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'CNC machining and fabrication, Birmingham. 42 staff, two shifts, since 1998. ISO 9001:2015 · AS9100D · ISO 14001.', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( pumppress_sites_anvil_address() ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"29%"} -->
<div class="wp-block-column" style="flex-basis:29%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"18px","textTransform":"uppercase","letterSpacing":"0.06em"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-size:18px;letter-spacing:0.06em;text-transform:uppercase"><?php esc_html_e( 'Capabilities', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><?php echo implode( "\n\n", $pumppress_sites_anvil_link_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"29%"} -->
<div class="wp-block-column" style="flex-basis:29%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"18px","textTransform":"uppercase","letterSpacing":"0.06em"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-size:18px;letter-spacing:0.06em;text-transform:uppercase"><?php esc_html_e( 'RFQ', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><a href="<?php echo esc_url( 'mailto:' . pumppress_sites_anvil_email() ); ?>"><?php echo esc_html( pumppress_sites_anvil_email() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( pumppress_sites_anvil_phone_href() ); ?>"><?php echo esc_html( pumppress_sites_anvil_phone() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( pumppress_sites_anvil_hours() ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Ships UK, EU, USA weekly', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","style":{"border":{"top":{"color":"var:preset|color|gun-line","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"var:preset|spacing|50"},"padding":{"top":"16px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="border-top-color:var(--wp--preset--color--gun-line);border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--50);padding-top:16px"><!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"on-gun-soft"} -->
<p class="has-on-gun-soft-color has-text-color" style="font-size:12px"><?php echo esc_html( sprintf( /* translators: %s: year. */ __( 'Fictional demo business for a PumpPress starter site. © %s Kestrel Precision Ltd.', 'pumpmedya-sites' ), gmdate( 'Y' ) ) ); ?></p>
<!-- /wp:paragraph --><?php if ( pumppress_sites_credit_enabled() ) : // PHP drops the newline after the closing tag, hence the extra blank line. ?>


<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"on-gun-soft"} -->
<p class="has-on-gun-soft-color has-text-color" style="font-size:12px"><?php echo pumppress_sites_credit_link(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by the helper. ?></p>
<!-- /wp:paragraph --><?php endif; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
