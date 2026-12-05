<?php
/**
 * Title: Northline footer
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

$pumppress_sites_atlas_link_blocks = array();
foreach ( pumppress_sites_atlas_services() as $pumppress_sites_atlas_service ) {
	$pumppress_sites_atlas_link_blocks[] = "<!-- wp:paragraph -->\n<p><a href=\"" . esc_url( pumppress_sites_atlas_url( 'services' ) . '#' . $pumppress_sites_atlas_service['slug'] ) . '">' . esc_html( $pumppress_sites_atlas_service['title'] ) . "</a></p>\n<!-- /wp:paragraph -->";
}

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"44px","bottom":"48px"}}},"backgroundColor":"navy","textColor":"on-navy-soft","fontSize":"small","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-on-navy-soft-color has-navy-background-color has-text-color has-background has-small-font-size" style="margin-top:0;padding-top:44px;padding-bottom:48px"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"32px","left":"32px"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"41%"} -->
<div class="wp-block-column" style="flex-basis:41%"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-weight:700"><?php esc_html_e( 'Northline', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Removals and same-day courier across London, Herts and Essex. 14 vans, our own crews, fixed quotes since 2012.', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( pumppress_sites_atlas_address() ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"29.5%"} -->
<div class="wp-block-column" style="flex-basis:29.5%"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-weight:700"><?php esc_html_e( 'Services', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><?php echo implode( "\n\n", $pumppress_sites_atlas_link_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"29.5%"} -->
<div class="wp-block-column" style="flex-basis:29.5%"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-weight:700"><?php esc_html_e( 'Bookings', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><a href="<?php echo esc_url( pumppress_sites_atlas_phone_href() ); ?>"><?php echo esc_html( pumppress_sites_atlas_phone() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( pumppress_sites_atlas_whatsapp() ); ?>"><?php esc_html_e( 'WhatsApp', 'pumpmedya-sites' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="mailto:<?php echo esc_attr( pumppress_sites_atlas_email() ); ?>"><?php echo esc_html( pumppress_sites_atlas_email() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( pumppress_sites_atlas_hours() ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( implode( ' · ', pumppress_sites_atlas_badge_list() ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","style":{"border":{"top":{"color":"var:preset|color|navy-line","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"var:preset|spacing|50"},"padding":{"top":"16px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="border-top-color:var(--wp--preset--color--navy-line);border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--50);padding-top:16px"><!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"on-navy-soft"} -->
<p class="has-on-navy-soft-color has-text-color" style="font-size:12px"><?php echo esc_html( sprintf( /* translators: %s: year. */ __( 'Fictional demo business for a PumpPress starter site. © %s Northline Ltd.', 'pumpmedya-sites' ), gmdate( 'Y' ) ) ); ?></p>
<!-- /wp:paragraph --><?php if ( pumppress_sites_credit_enabled() ) : // PHP drops the newline after the closing tag, hence the extra blank line. ?>


<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"on-navy-soft"} -->
<p class="has-on-navy-soft-color has-text-color" style="font-size:12px"><?php echo pumppress_sites_credit_link(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by the helper. ?></p>
<!-- /wp:paragraph --><?php endif; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"atlas-callbar","style":{"spacing":{"blockGap":"0","margin":{"top":"0"}}},"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":null}} -->
<div class="wp-block-group atlas-callbar" style="margin-top:0"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","textAlign":"center"}},"backgroundColor":"accent","textColor":"base"} -->
<p class="has-text-align-center has-base-color has-accent-background-color has-text-color has-background" style="font-weight:700"><a href="<?php echo esc_url( pumppress_sites_atlas_phone_href() ); ?>"><?php esc_html_e( 'Call now', 'pumpmedya-sites' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","textAlign":"center"}},"backgroundColor":"whatsapp","textColor":"base"} -->
<p class="has-text-align-center has-base-color has-whatsapp-background-color has-text-color has-background" style="font-weight:700"><a href="<?php echo esc_url( pumppress_sites_atlas_whatsapp() ); ?>"><?php esc_html_e( 'WhatsApp', 'pumpmedya-sites' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
