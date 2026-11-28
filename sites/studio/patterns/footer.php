<?php
/**
 * Title: Lowther Vane footer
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

$pumppress_sites_studio_links = array(
	array( __( 'Work', 'pumpmedya-sites' ), pumppress_sites_studio_url( 'work' ) ),
	array( __( 'Studio', 'pumpmedya-sites' ), pumppress_sites_studio_url( 'studio' ) ),
	array( __( 'Services', 'pumpmedya-sites' ), pumppress_sites_studio_url( 'services' ) ),
	array( __( 'Projects', 'pumpmedya-sites' ), pumppress_sites_studio_url( 'projects' ) ),
	array( __( 'Enquire', 'pumpmedya-sites' ), pumppress_sites_studio_url( 'enquire' ) ),
);

$pumppress_sites_studio_link_blocks = array();
foreach ( $pumppress_sites_studio_links as $pumppress_sites_studio_link ) {
	$pumppress_sites_studio_link_blocks[] = "<!-- wp:paragraph -->\n<p><a href=\"" . esc_url( $pumppress_sites_studio_link[1] ) . '">' . esc_html( $pumppress_sites_studio_link[0] ) . "</a></p>\n<!-- /wp:paragraph -->";
}

?>
<!-- wp:group {"align":"full","style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"0"},"padding":{"top":"56px","bottom":"48px"}}},"backgroundColor":"surface","textColor":"muted","fontSize":"small","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-muted-color has-surface-background-color has-text-color has-background has-small-font-size" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;margin-top:0;padding-top:56px;padding-bottom:48px"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"32px","left":"32px"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"44%"} -->
<div class="wp-block-column" style="flex-basis:44%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"22px","fontWeight":"500"}},"textColor":"contrast","fontFamily":"display"} -->
<p class="has-contrast-color has-text-color has-display-font-family" style="font-size:22px;font-weight:500"><?php esc_html_e( 'Lowther Vane', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Architecture and interiors. ARB registered. RIBA Chartered Practice.', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Second floor, 14 Corn Street, Bristol BS1 1HQ', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"28%"} -->
<div class="wp-block-column" style="flex-basis:28%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"22px","fontWeight":"500"}},"textColor":"contrast","fontFamily":"display"} -->
<p class="has-contrast-color has-text-color has-display-font-family" style="font-size:22px;font-weight:500"><?php esc_html_e( 'Studio', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Monday to Friday, 9:00 to 18:00', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( pumppress_sites_studio_phone_href() ); ?>"><?php echo esc_html( pumppress_sites_studio_phone() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="mailto:<?php echo esc_attr( pumppress_sites_studio_email() ); ?>"><?php echo esc_html( pumppress_sites_studio_email() ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"28%"} -->
<div class="wp-block-column" style="flex-basis:28%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"22px","fontWeight":"500"}},"textColor":"contrast","fontFamily":"display"} -->
<p class="has-contrast-color has-text-color has-display-font-family" style="font-size:22px;font-weight:500"><?php esc_html_e( 'Index', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><?php echo wp_kses_post( implode( "\n\n", $pumppress_sites_studio_link_blocks ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"var:preset|spacing|50"},"padding":{"top":"16px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--50);padding-top:16px"><!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"subtle"} -->
<p class="has-subtle-color has-text-color" style="font-size:12px"><?php echo esc_html( sprintf( /* translators: %s: year. */ __( 'Fictional demo business for a PumpPress starter site. © %s Lowther Vane Ltd.', 'pumpmedya-sites' ), gmdate( 'Y' ) ) ); ?></p>
<!-- /wp:paragraph --><?php if ( pumppress_sites_credit_enabled() ) : // PHP drops the newline after the closing tag, hence the extra blank line. ?>


<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"subtle"} -->
<p class="has-subtle-color has-text-color" style="font-size:12px"><?php echo wp_kses_post( pumppress_sites_credit_link() ); ?></p>
<!-- /wp:paragraph --><?php endif; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
