<?php
/**
 * Title: Radley Heating footer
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

$pumppress_sites_spanner_links = array(
	array( __( '24-hour emergency call-outs', 'pumpmedya-sites' ), pumppress_sites_spanner_url( 'services' ) . '#emergency' ),
	array( __( 'Boiler repair and servicing', 'pumpmedya-sites' ), pumppress_sites_spanner_url( 'services' ) . '#boiler-repair' ),
	array( __( 'Boiler installation', 'pumpmedya-sites' ), pumppress_sites_spanner_url( 'services' ) . '#boiler-installation' ),
	array( __( 'General plumbing', 'pumpmedya-sites' ), pumppress_sites_spanner_url( 'services' ) . '#plumbing' ),
	array( __( 'Landlord certificates', 'pumpmedya-sites' ), pumppress_sites_spanner_url( 'services' ) . '#landlords' ),
);

$pumppress_sites_spanner_link_blocks = array();
foreach ( $pumppress_sites_spanner_links as $pumppress_sites_spanner_link ) {
	$pumppress_sites_spanner_link_blocks[] = "<!-- wp:paragraph -->\n<p><a href=\"" . esc_url( $pumppress_sites_spanner_link[1] ) . '">' . esc_html( $pumppress_sites_spanner_link[0] ) . "</a></p>\n<!-- /wp:paragraph -->";
}

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"44px","bottom":"52px"}}},"backgroundColor":"navy","textColor":"on-navy-soft","fontSize":"small","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-on-navy-soft-color has-navy-background-color has-text-color has-background has-small-font-size" style="margin-top:0;padding-top:44px;padding-bottom:52px"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"34px","left":"34px"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"43%"} -->
<div class="wp-block-column" style="flex-basis:43%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"17px"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-size:17px"><?php esc_html_e( 'Radley Heating Ltd', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Plumbers and heating engineers across Croydon and South London. Trading since 2006. Engineers on call 24 hours, every day of the year.', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Unit 7, Purley Way Business Centre, Croydon CR0 4XL', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"spanner-gas-safe","style":{"border":{"color":"var:preset|color|accent","width":"2px","style":"solid","radius":"3px"},"spacing":{"padding":{"top":"8px","bottom":"8px","left":"12px","right":"12px"}}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group spanner-gas-safe has-border-color" style="border-color:var(--wp--preset--color--accent);border-style:solid;border-width:2px;border-radius:3px;padding-top:8px;padding-right:12px;padding-bottom:8px;padding-left:12px"><!-- wp:paragraph {"style":{"typography":{"fontSize":"13px","fontWeight":"700","letterSpacing":"0.06em","textTransform":"uppercase","lineHeight":"1.3"}},"textColor":"accent"} -->
<p class="has-accent-color has-text-color" style="font-size:13px;font-weight:700;letter-spacing:0.06em;line-height:1.3;text-transform:uppercase"><?php echo esc_html( sprintf( /* translators: %s: Gas Safe registration number. */ __( 'Gas Safe registered %s', 'pumpmedya-sites' ), pumppress_sites_spanner_gas_safe() ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"28.5%"} -->
<div class="wp-block-column" style="flex-basis:28.5%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"17px"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-size:17px"><?php esc_html_e( 'What we do', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"7px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><?php echo wp_kses_post( implode( "\n\n", $pumppress_sites_spanner_link_blocks ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"28.5%"} -->
<div class="wp-block-column" style="flex-basis:28.5%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"17px"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-size:17px"><?php esc_html_e( 'Get us out', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"7px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><a href="<?php echo esc_url( pumppress_sites_spanner_phone_href() ); ?>"><?php echo esc_html( pumppress_sites_spanner_phone() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="mailto:<?php echo esc_attr( pumppress_sites_spanner_email() ); ?>"><?php echo esc_html( pumppress_sites_spanner_email() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Office Mon to Fri 7:00 to 19:00, Sat 8:00 to 14:00', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Engineers on call 24 hours, every day of the year', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","style":{"border":{"top":{"color":"#ffffff24","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"var:preset|spacing|50"},"padding":{"top":"16px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="border-top-color:#ffffff24;border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--50);padding-top:16px"><!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"on-navy-soft"} -->
<p class="has-on-navy-soft-color has-text-color" style="font-size:12px"><?php echo esc_html( sprintf( /* translators: %s: year. */ __( 'Fictional demo business for a PumpPress starter site. © %s Radley Heating. Company number 00000000.', 'pumpmedya-sites' ), gmdate( 'Y' ) ) ); ?></p>
<!-- /wp:paragraph --><?php if ( pumppress_sites_credit_enabled() ) : // PHP drops the newline after the closing tag, hence the extra blank line. ?>


<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"on-navy-soft"} -->
<p class="has-on-navy-soft-color has-text-color" style="font-size:12px"><?php echo wp_kses_post( pumppress_sites_credit_link() ); ?></p>
<!-- /wp:paragraph --><?php endif; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"spanner-callbar","style":{"spacing":{"blockGap":"0","margin":{"top":"0"}}},"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":null}} -->
<div class="wp-block-group spanner-callbar" style="margin-top:0"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","textAlign":"center"}},"backgroundColor":"accent","textColor":"navy"} -->
<p class="has-text-align-center has-navy-color has-accent-background-color has-text-color has-background" style="font-weight:700"><a href="<?php echo esc_url( pumppress_sites_spanner_phone_href() ); ?>"><?php esc_html_e( 'Call 24 hr line', 'pumpmedya-sites' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","textAlign":"center"}},"backgroundColor":"whatsapp","textColor":"whatsapp-ink"} -->
<p class="has-text-align-center has-whatsapp-ink-color has-whatsapp-background-color has-text-color has-background" style="font-weight:700"><a href="<?php echo esc_url( pumppress_sites_spanner_whatsapp() ); ?>"><?php esc_html_e( 'WhatsApp', 'pumpmedya-sites' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
