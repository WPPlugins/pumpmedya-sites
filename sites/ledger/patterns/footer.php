<?php
/**
 * Title: Arden & Rowe footer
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

$pumppress_sites_ledger_link_blocks = array();
foreach ( pumppress_sites_ledger_services() as $pumppress_sites_ledger_service ) {
	$pumppress_sites_ledger_link_blocks[] = "<!-- wp:paragraph -->\n<p><a href=\"" . esc_url( pumppress_sites_ledger_url( 'services-and-fees' ) . '#' . $pumppress_sites_ledger_service['slug'] ) . '">' . esc_html( $pumppress_sites_ledger_service['title'] ) . "</a></p>\n<!-- /wp:paragraph -->";
}

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"44px","bottom":"48px"}}},"textColor":"muted","fontSize":"small","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-muted-color has-text-color has-small-font-size" style="margin-top:0;padding-top:44px;padding-bottom:48px"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"32px","left":"32px"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"41%"} -->
<div class="wp-block-column" style="flex-basis:41%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"18px","fontWeight":"500"}},"textColor":"contrast","fontFamily":"display"} -->
<p class="has-contrast-color has-text-color has-display-font-family" style="font-size:18px;font-weight:500"><?php esc_html_e( 'Arden & Rowe', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Chartered accountants, Manchester. Fixed fees published on this site, a named accountant for every client, and deadlines tracked for you since 2011.', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( '3rd Floor, 44 Peter Street, Manchester M2 5GP', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"29.5%"} -->
<div class="wp-block-column" style="flex-basis:29.5%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"18px","fontWeight":"500"}},"textColor":"contrast","fontFamily":"display"} -->
<p class="has-contrast-color has-text-color has-display-font-family" style="font-size:18px;font-weight:500"><?php esc_html_e( 'Services', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><?php echo wp_kses_post( implode( "\n\n", $pumppress_sites_ledger_link_blocks ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"29.5%"} -->
<div class="wp-block-column" style="flex-basis:29.5%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"18px","fontWeight":"500"}},"textColor":"contrast","fontFamily":"display"} -->
<p class="has-contrast-color has-text-color has-display-font-family" style="font-size:18px;font-weight:500"><?php esc_html_e( 'Contact', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><a href="<?php echo esc_url( pumppress_sites_ledger_phone_href() ); ?>"><?php echo esc_html( pumppress_sites_ledger_phone() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="mailto:<?php echo esc_attr( pumppress_sites_ledger_email() ); ?>"><?php echo esc_html( pumppress_sites_ledger_email() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Monday to Friday, 8:30 to 17:30', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( implode( ' · ', pumppress_sites_ledger_badges() ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"var:preset|spacing|50"},"padding":{"top":"16px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--50);padding-top:16px"><!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"subtle","fontFamily":"mono"} -->
<p class="has-subtle-color has-text-color has-mono-font-family" style="font-size:12px"><?php echo esc_html( sprintf( /* translators: %s: year. */ __( 'Fictional demo firm for a PumpPress starter site. © %s Arden & Rowe LLP. Registered in England, OC000000.', 'pumpmedya-sites' ), gmdate( 'Y' ) ) ); ?></p>
<!-- /wp:paragraph --><?php if ( pumppress_sites_credit_enabled() ) : // PHP drops the newline after the closing tag, hence the extra blank line. ?>


<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"subtle","fontFamily":"mono"} -->
<p class="has-subtle-color has-text-color has-mono-font-family" style="font-size:12px"><?php echo wp_kses_post( pumppress_sites_credit_link() ); ?></p>
<!-- /wp:paragraph --><?php endif; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
