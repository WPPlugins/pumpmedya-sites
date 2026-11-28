<?php
/**
 * Title: Ashworth Roofing footer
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

$pumppress_sites_ridge_link_blocks = array();
foreach ( pumppress_sites_ridge_services() as $pumppress_sites_ridge_service ) {
	$pumppress_sites_ridge_label         = 'guttering' === $pumppress_sites_ridge_service['slug'] ? __( 'Guttering and fascias', 'pumpmedya-sites' ) : $pumppress_sites_ridge_service['title'];
	$pumppress_sites_ridge_link_blocks[] = "<!-- wp:paragraph -->\n<p><a href=\"" . esc_url( pumppress_sites_ridge_url( 'services' ) . '#' . $pumppress_sites_ridge_service['slug'] ) . '">' . esc_html( $pumppress_sites_ridge_label ) . "</a></p>\n<!-- /wp:paragraph -->";
}

/* translators: %s: WhatsApp number. */
$pumppress_sites_ridge_whatsapp_label = sprintf( __( 'WhatsApp %s', 'pumpmedya-sites' ), pumppress_sites_ridge_whatsapp_number() );

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"44px","bottom":"46px"}}},"backgroundColor":"slate-deep","textColor":"on-slate-soft","fontSize":"small","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-on-slate-soft-color has-slate-deep-background-color has-text-color has-background has-small-font-size" style="margin-top:0;padding-top:44px;padding-bottom:46px"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"32px","left":"32px"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"18px","letterSpacing":"0.1em","textTransform":"uppercase"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-size:18px;letter-spacing:0.1em;text-transform:uppercase"><?php esc_html_e( 'Ashworth Roofing', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Roofing and scaffolding across Sheffield and South Yorkshire. Slate, tile, flat and lead, plus our own scaffold. Family run since 1988.', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Unit 6, Parkwood Yard, Sheffield S3 8GG', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"27%"} -->
<div class="wp-block-column" style="flex-basis:27%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"18px","letterSpacing":"0.1em","textTransform":"uppercase"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-size:18px;letter-spacing:0.1em;text-transform:uppercase"><?php esc_html_e( 'What we do', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"7px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><?php echo wp_kses_post( implode( "\n\n", $pumppress_sites_ridge_link_blocks ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"33%"} -->
<div class="wp-block-column" style="flex-basis:33%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"18px","letterSpacing":"0.1em","textTransform":"uppercase"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-size:18px;letter-spacing:0.1em;text-transform:uppercase"><?php esc_html_e( 'Get in touch', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"7px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><a href="<?php echo esc_url( pumppress_sites_ridge_phone_href() ); ?>"><?php echo esc_html( pumppress_sites_ridge_phone() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( pumppress_sites_ridge_whatsapp() ); ?>"><?php echo esc_html( $pumppress_sites_ridge_whatsapp_label ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="mailto:<?php echo esc_attr( pumppress_sites_ridge_email() ); ?>"><?php echo esc_html( pumppress_sites_ridge_email() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( pumppress_sites_ridge_hours() ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( implode( ' · ', pumppress_sites_ridge_registrations() ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","style":{"border":{"top":{"color":"#ffffff24","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"var:preset|spacing|50"},"padding":{"top":"16px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="border-top-color:#ffffff24;border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--50);padding-top:16px"><!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"on-slate-soft"} -->
<p class="has-on-slate-soft-color has-text-color" style="font-size:12px"><?php echo esc_html( sprintf( /* translators: %s: year. */ __( 'Fictional demo business for a PumpPress starter site. © %s Ashworth Roofing. Company number 00000000.', 'pumpmedya-sites' ), gmdate( 'Y' ) ) ); ?></p>
<!-- /wp:paragraph --><?php if ( pumppress_sites_credit_enabled() ) : // PHP drops the newline after the closing tag, hence the extra blank line. ?>


<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"on-slate-soft"} -->
<p class="has-on-slate-soft-color has-text-color" style="font-size:12px"><?php echo wp_kses_post( pumppress_sites_credit_link() ); ?></p>
<!-- /wp:paragraph --><?php endif; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ridge-callbar","style":{"spacing":{"blockGap":"0","margin":{"top":"0"}}},"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":null}} -->
<div class="wp-block-group ridge-callbar" style="margin-top:0"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"600","letterSpacing":"0.1em","textTransform":"uppercase","textAlign":"center"}},"backgroundColor":"accent","textColor":"base","fontFamily":"display"} -->
<p class="has-text-align-center has-base-color has-accent-background-color has-text-color has-background has-display-font-family" style="font-weight:600;letter-spacing:0.1em;text-transform:uppercase"><a href="<?php echo esc_url( pumppress_sites_ridge_phone_href() ); ?>"><?php esc_html_e( 'Call the yard', 'pumpmedya-sites' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600","letterSpacing":"0.1em","textTransform":"uppercase","textAlign":"center"}},"backgroundColor":"whatsapp","textColor":"base","fontFamily":"display"} -->
<p class="has-text-align-center has-base-color has-whatsapp-background-color has-text-color has-background has-display-font-family" style="font-weight:600;letter-spacing:0.1em;text-transform:uppercase"><a href="<?php echo esc_url( pumppress_sites_ridge_whatsapp() ); ?>"><?php esc_html_e( 'Send a photo', 'pumpmedya-sites' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
