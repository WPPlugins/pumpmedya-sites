<?php
/**
 * Title: Bramble Dental footer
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

$pumppress_sites_practice_link_blocks = array();
foreach ( array_slice( pumppress_sites_practice_treatments(), 0, 5 ) as $pumppress_sites_practice_treatment ) {
	$pumppress_sites_practice_link_blocks[] = "<!-- wp:paragraph -->\n<p><a href=\"" . esc_url( pumppress_sites_practice_url( 'treatments' ) . '#' . $pumppress_sites_practice_treatment['slug'] ) . '">' . esc_html( $pumppress_sites_practice_treatment['title'] ) . "</a></p>\n<!-- /wp:paragraph -->";
}

$pumppress_sites_practice_hour_blocks = array();
foreach ( pumppress_sites_practice_hours() as $pumppress_sites_practice_hour ) {
	$pumppress_sites_practice_hour_blocks[] = "<!-- wp:paragraph -->\n<p>" . esc_html( $pumppress_sites_practice_hour[0] . ': ' . $pumppress_sites_practice_hour[1] ) . "</p>\n<!-- /wp:paragraph -->";
}

?>
<!-- wp:group {"align":"full","style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"0"},"padding":{"top":"44px","bottom":"48px"}}},"backgroundColor":"base","textColor":"muted","fontSize":"small","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-muted-color has-base-background-color has-text-color has-background has-small-font-size" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;margin-top:0;padding-top:44px;padding-bottom:48px"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"32px","left":"32px"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}},"textColor":"contrast"} -->
<p class="has-contrast-color has-text-color" style="font-weight:700"><?php esc_html_e( 'Bramble Dental', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Family and cosmetic dentistry in Guildford since 2009. GDC registered · CQC rated Good · Denplan practice · Invisalign Gold provider.', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( '12 Quarry Street, Guildford GU1 3UY', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"30%"} -->
<div class="wp-block-column" style="flex-basis:30%"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}},"textColor":"contrast"} -->
<p class="has-contrast-color has-text-color" style="font-weight:700"><?php esc_html_e( 'Treatments', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><?php echo wp_kses_post( implode( "\n\n", $pumppress_sites_practice_link_blocks ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"30%"} -->
<div class="wp-block-column" style="flex-basis:30%"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}},"textColor":"contrast"} -->
<p class="has-contrast-color has-text-color" style="font-weight:700"><?php esc_html_e( 'Get in touch', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><a href="<?php echo esc_url( pumppress_sites_practice_phone_href() ); ?>"><?php echo esc_html( pumppress_sites_practice_phone() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="mailto:<?php echo esc_attr( pumppress_sites_practice_email() ); ?>"><?php echo esc_html( pumppress_sites_practice_email() ); ?></a></p>
<!-- /wp:paragraph -->

<?php echo wp_kses_post( implode( "\n\n", $pumppress_sites_practice_hour_blocks ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"var:preset|spacing|50"},"padding":{"top":"16px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--50);padding-top:16px"><!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"subtle"} -->
<p class="has-subtle-color has-text-color" style="font-size:12px"><?php echo esc_html( sprintf( /* translators: %s: year. */ __( 'Fictional demo practice for a PumpPress starter site. © %s Bramble Dental.', 'pumpmedya-sites' ), gmdate( 'Y' ) ) ); ?></p>
<!-- /wp:paragraph --><?php if ( pumppress_sites_credit_enabled() ) : // PHP drops the newline after the closing tag, hence the extra blank line. ?>


<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"subtle"} -->
<p class="has-subtle-color has-text-color" style="font-size:12px"><?php echo wp_kses_post( pumppress_sites_credit_link() ); ?></p>
<!-- /wp:paragraph --><?php endif; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
