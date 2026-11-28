<?php
/**
 * Title: Quill footer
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

$pumppress_sites_quill_link_blocks = array();
foreach ( pumppress_sites_quill_services() as $pumppress_sites_quill_service ) {
	$pumppress_sites_quill_link_blocks[] = "<!-- wp:paragraph -->\n<p><a href=\"" . esc_url( pumppress_sites_quill_url( 'services' ) . '#' . $pumppress_sites_quill_service['slug'] ) . '">' . esc_html( $pumppress_sites_quill_service['title'] ) . "</a></p>\n<!-- /wp:paragraph -->";
}

$pumppress_sites_quill_heading_attrs = '{"style":{"typography":{"fontSize":"20px","fontWeight":"400"}},"textColor":"base","fontFamily":"display"}';
$pumppress_sites_quill_heading_class = 'has-base-color has-text-color has-display-font-family';

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"46px","bottom":"40px"}}},"backgroundColor":"contrast","textColor":"on-ink","fontSize":"small","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-on-ink-color has-contrast-background-color has-text-color has-background has-small-font-size" style="margin-top:0;padding-top:46px;padding-bottom:40px"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"36px","left":"36px"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"42%"} -->
<div class="wp-block-column" style="flex-basis:42%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"20px","fontWeight":"400"}},"textColor":"base","fontFamily":"display"} -->
<p class="<?php echo esc_attr( $pumppress_sites_quill_heading_class ); ?>" style="font-size:20px;font-weight:400"><?php esc_html_e( 'Marsh & Bell Solicitors', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'A high street firm in Norwich and Norfolk since 1978. Fixed fees where the work can be fixed, an honest estimate where it cannot.', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( '14 Upper St Giles Street, Norwich NR2 1LT', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Authorised and regulated by the Solicitors Regulation Authority. SRA number 812440.', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"29%"} -->
<div class="wp-block-column" style="flex-basis:29%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"20px","fontWeight":"400"}},"textColor":"base","fontFamily":"display"} -->
<p class="<?php echo esc_attr( $pumppress_sites_quill_heading_class ); ?>" style="font-size:20px;font-weight:400"><?php esc_html_e( 'Services', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"7px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><?php echo wp_kses_post( implode( "\n\n", $pumppress_sites_quill_link_blocks ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"29%"} -->
<div class="wp-block-column" style="flex-basis:29%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"20px","fontWeight":"400"}},"textColor":"base","fontFamily":"display"} -->
<p class="<?php echo esc_attr( $pumppress_sites_quill_heading_class ); ?>" style="font-size:20px;font-weight:400"><?php esc_html_e( 'Office', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"7px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><a href="<?php echo esc_url( pumppress_sites_quill_phone_href() ); ?>"><?php echo esc_html( pumppress_sites_quill_phone() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="mailto:<?php echo esc_attr( pumppress_sites_quill_email() ); ?>"><?php echo esc_html( pumppress_sites_quill_email() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Mon to Fri 9:00 to 17:30. Evening and Saturday appointments by arrangement.', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Law Society Conveyancing Quality Scheme · Lexcel accredited · Resolution member · Legal Aid for family mediation', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","style":{"border":{"top":{"color":"#ffffff24","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"var:preset|spacing|50"},"padding":{"top":"18px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="border-top-color:#ffffff24;border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--50);padding-top:18px"><!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"on-ink-soft"} -->
<p class="has-on-ink-soft-color has-text-color" style="font-size:12px"><?php echo esc_html( sprintf( /* translators: %s: year. */ __( 'Fictional demo business for a PumpPress starter site. © %s Marsh & Bell. Company number 00000000.', 'pumpmedya-sites' ), gmdate( 'Y' ) ) ); ?></p>
<!-- /wp:paragraph --><?php if ( pumppress_sites_credit_enabled() ) : // PHP drops the newline after the closing tag, hence the extra blank line. ?>


<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"on-ink-soft"} -->
<p class="has-on-ink-soft-color has-text-color" style="font-size:12px"><?php echo wp_kses_post( pumppress_sites_credit_link() ); ?></p>
<!-- /wp:paragraph --><?php endif; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"quill-callbar","style":{"spacing":{"blockGap":"0","margin":{"top":"0"}}},"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":null}} -->
<div class="wp-block-group quill-callbar" style="margin-top:0"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"600","textAlign":"center"}},"backgroundColor":"accent","textColor":"white"} -->
<p class="has-text-align-center has-white-color has-accent-background-color has-text-color has-background" style="font-weight:600"><a href="<?php echo esc_url( pumppress_sites_quill_phone_href() ); ?>"><?php esc_html_e( 'Call the office', 'pumpmedya-sites' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600","textAlign":"center"}},"backgroundColor":"contrast","textColor":"base"} -->
<p class="has-text-align-center has-base-color has-contrast-background-color has-text-color has-background" style="font-weight:600"><a href="<?php echo esc_url( pumppress_sites_quill_url( 'contact' ) ); ?>"><?php esc_html_e( 'Ask for a call back', 'pumpmedya-sites' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
