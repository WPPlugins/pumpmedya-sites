<?php
/**
 * Title: Greenway footer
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

$pumppress_sites_trowel_links = array();
foreach ( pumppress_sites_trowel_services() as $pumppress_sites_trowel_service ) {
	$pumppress_sites_trowel_links[] = "<!-- wp:paragraph -->\n<p><a href=\"" . esc_url( pumppress_sites_trowel_url( 'services' ) . '#' . $pumppress_sites_trowel_service['slug'] ) . '">' . esc_html( $pumppress_sites_trowel_service['title'] ) . "</a></p>\n<!-- /wp:paragraph -->";
}

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"46px","bottom":"52px"}}},"backgroundColor":"contrast","textColor":"on-ink","fontSize":"small","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-on-ink-color has-contrast-background-color has-text-color has-background has-small-font-size" style="margin-top:0;padding-top:46px;padding-bottom:52px"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"36px","left":"36px"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"19px","fontWeight":"600"}},"textColor":"paper","fontFamily":"display"} -->
<p class="has-paper-color has-text-color has-display-font-family" style="font-size:19px;font-weight:600"><?php esc_html_e( 'Greenway Landscapes', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Garden design and build across Guildford and Surrey. Designing and building gardens with our own crew since 2006.', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'The Yard, Moushill Lane, Milford, Godalming GU8 5BH', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"28%"} -->
<div class="wp-block-column" style="flex-basis:28%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"19px","fontWeight":"600"}},"textColor":"paper","fontFamily":"display"} -->
<p class="has-paper-color has-text-color has-display-font-family" style="font-size:19px;font-weight:600"><?php esc_html_e( 'What we do', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"7px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><?php echo wp_kses_post( implode( "\n\n", $pumppress_sites_trowel_links ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"32%"} -->
<div class="wp-block-column" style="flex-basis:32%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"19px","fontWeight":"600"}},"textColor":"paper","fontFamily":"display"} -->
<p class="has-paper-color has-text-color has-display-font-family" style="font-size:19px;font-weight:600"><?php esc_html_e( 'Get in touch', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"7px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><a href="<?php echo esc_url( pumppress_sites_trowel_phone_href() ); ?>"><?php echo esc_html( pumppress_sites_trowel_phone() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="mailto:<?php echo esc_attr( pumppress_sites_trowel_email() ); ?>"><?php echo esc_html( pumppress_sites_trowel_email() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Mon to Fri 7:30 to 17:30, Sat 8:00 to 12:30', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'We build within 25 miles of Guildford', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( implode( ' · ', pumppress_sites_trowel_registrations() ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","style":{"border":{"top":{"color":"#33413a","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"var:preset|spacing|50"},"padding":{"top":"18px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="border-top-color:#33413a;border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--50);padding-top:18px"><!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"ink-faint"} -->
<p class="has-ink-faint-color has-text-color" style="font-size:12px"><?php echo esc_html( sprintf( /* translators: %s: year. */ __( 'Fictional demo business for a PumpPress starter site. © %s Greenway Landscapes. Company number 00000000.', 'pumpmedya-sites' ), gmdate( 'Y' ) ) ); ?></p>
<!-- /wp:paragraph --><?php if ( pumppress_sites_credit_enabled() ) : // PHP drops the newline after the closing tag, hence the extra blank line. ?>


<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"ink-faint"} -->
<p class="has-ink-faint-color has-text-color" style="font-size:12px"><?php echo wp_kses_post( pumppress_sites_credit_link() ); ?></p>
<!-- /wp:paragraph --><?php endif; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"trowel-callbar","style":{"spacing":{"blockGap":"0","margin":{"top":"0"}}},"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":null}} -->
<div class="wp-block-group trowel-callbar" style="margin-top:0"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"800","textAlign":"center"}},"backgroundColor":"moss","textColor":"paper"} -->
<p class="has-text-align-center has-paper-color has-moss-background-color has-text-color has-background" style="font-weight:800"><a href="<?php echo esc_url( pumppress_sites_trowel_phone_href() ); ?>"><?php esc_html_e( 'Call the yard', 'pumpmedya-sites' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"800","textAlign":"center"}},"backgroundColor":"accent","textColor":"paper"} -->
<p class="has-text-align-center has-paper-color has-accent-background-color has-text-color has-background" style="font-weight:800"><a href="<?php echo esc_url( pumppress_sites_trowel_whatsapp() ); ?>"><?php esc_html_e( 'WhatsApp a photo', 'pumpmedya-sites' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
