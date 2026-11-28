<?php
/**
 * Title: Foreman footer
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

$pumppress_sites_foreman_links = array(
	array( __( 'Kitchens', 'pumpmedya-sites' ), pumppress_sites_foreman_url( 'services' ) . '#kitchens' ),
	array( __( 'Bathrooms', 'pumpmedya-sites' ), pumppress_sites_foreman_url( 'services' ) . '#bathrooms' ),
	array( __( 'Extensions and lofts', 'pumpmedya-sites' ), pumppress_sites_foreman_url( 'services' ) . '#extensions' ),
	array( __( 'Electrical', 'pumpmedya-sites' ), pumppress_sites_foreman_url( 'services' ) . '#electrical' ),
	array( __( 'Plumbing and heating', 'pumpmedya-sites' ), pumppress_sites_foreman_url( 'services' ) . '#plumbing' ),
);

$pumppress_sites_foreman_link_blocks = array();
foreach ( $pumppress_sites_foreman_links as $pumppress_sites_foreman_link ) {
	$pumppress_sites_foreman_link_blocks[] = "<!-- wp:paragraph -->\n<p><a href=\"" . esc_url( $pumppress_sites_foreman_link[1] ) . '">' . esc_html( $pumppress_sites_foreman_link[0] ) . "</a></p>\n<!-- /wp:paragraph -->";
}

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"40px","bottom":"48px"}}},"backgroundColor":"contrast","textColor":"on-dark-soft","fontSize":"small","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-on-dark-soft-color has-contrast-background-color has-text-color has-background has-small-font-size" style="margin-top:0;padding-top:40px;padding-bottom:48px"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"32px","left":"32px"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"41%"} -->
<div class="wp-block-column" style="flex-basis:41%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"17px","fontWeight":"700","textTransform":"uppercase","letterSpacing":"0.08em"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-size:17px;font-weight:700;letter-spacing:0.08em;text-transform:uppercase"><?php esc_html_e( 'Hartley & Sons', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Building services, Enfield and North London. Family run since 1994. Fixed quotes, dated schedules, a tidy site every evening.', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Unit 4, Brimsdown Industrial Estate, Enfield EN3 7PX', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"29.5%"} -->
<div class="wp-block-column" style="flex-basis:29.5%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"17px","fontWeight":"700","textTransform":"uppercase","letterSpacing":"0.08em"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-size:17px;font-weight:700;letter-spacing:0.08em;text-transform:uppercase"><?php esc_html_e( 'Services', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><?php echo wp_kses_post( implode( "\n\n", $pumppress_sites_foreman_link_blocks ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"29.5%"} -->
<div class="wp-block-column" style="flex-basis:29.5%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"17px","fontWeight":"700","textTransform":"uppercase","letterSpacing":"0.08em"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-size:17px;font-weight:700;letter-spacing:0.08em;text-transform:uppercase"><?php esc_html_e( 'Get in touch', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><a href="<?php echo esc_url( pumppress_sites_foreman_phone_href() ); ?>"><?php echo esc_html( pumppress_sites_foreman_phone() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="mailto:<?php echo esc_attr( pumppress_sites_foreman_email() ); ?>"><?php echo esc_html( pumppress_sites_foreman_email() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Mon to Fri 7:30 to 18:00, Sat 8:00 to 13:00', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( implode( ' · ', pumppress_sites_foreman_registrations() ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","style":{"border":{"top":{"color":"#2a2f37","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"var:preset|spacing|50"},"padding":{"top":"16px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="border-top-color:#2a2f37;border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--50);padding-top:16px"><!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"subtle"} -->
<p class="has-subtle-color has-text-color" style="font-size:12px"><?php echo esc_html( sprintf( /* translators: %s: year. */ __( 'Fictional demo business for a PumpPress starter site. © %s Hartley & Sons. Company number 00000000.', 'pumpmedya-sites' ), gmdate( 'Y' ) ) ); ?></p>
<!-- /wp:paragraph --><?php if ( pumppress_sites_credit_enabled() ) : // PHP drops the newline after the closing tag, hence the extra blank line. ?>


<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"subtle"} -->
<p class="has-subtle-color has-text-color" style="font-size:12px"><?php echo wp_kses_post( pumppress_sites_credit_link() ); ?></p>
<!-- /wp:paragraph --><?php endif; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"foreman-callbar","style":{"spacing":{"blockGap":"0","margin":{"top":"0"}}},"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":null}} -->
<div class="wp-block-group foreman-callbar" style="margin-top:0"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","textAlign":"center","textTransform":"uppercase","letterSpacing":"0.06em"}},"backgroundColor":"accent","textColor":"base","fontFamily":"display"} -->
<p class="has-text-align-center has-base-color has-accent-background-color has-text-color has-background has-display-font-family" style="font-weight:700;letter-spacing:0.06em;text-transform:uppercase"><a href="<?php echo esc_url( pumppress_sites_foreman_phone_href() ); ?>"><?php esc_html_e( 'Call now', 'pumpmedya-sites' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","textAlign":"center","textTransform":"uppercase","letterSpacing":"0.06em"},"color":{"background":"#25d366"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-text-align-center has-base-color has-text-color has-background has-display-font-family" style="background-color:#25d366;font-weight:700;letter-spacing:0.06em;text-transform:uppercase"><a href="<?php echo esc_url( pumppress_sites_foreman_whatsapp() ); ?>"><?php esc_html_e( 'WhatsApp', 'pumpmedya-sites' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
