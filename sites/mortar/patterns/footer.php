<?php
/**
 * Title: Ridgeway Homes footer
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

$pumppress_sites_mortar_links = array(
	array( __( 'Plot availability', 'pumpmedya-sites' ), pumppress_sites_mortar_url( 'home' ) . '#availability' ),
	array( __( 'House types and plans', 'pumpmedya-sites' ), pumppress_sites_mortar_url( 'the-homes' ) ),
	array( __( 'Specification', 'pumpmedya-sites' ), pumppress_sites_mortar_url( 'home' ) . '#specification' ),
	array( __( 'Location and travel', 'pumpmedya-sites' ), pumppress_sites_mortar_url( 'home' ) . '#location' ),
	array( __( 'Ways to buy', 'pumpmedya-sites' ), pumppress_sites_mortar_url( 'buying' ) ),
);

$pumppress_sites_mortar_link_blocks = array();
foreach ( $pumppress_sites_mortar_links as $pumppress_sites_mortar_link ) {
	$pumppress_sites_mortar_link_blocks[] = "<!-- wp:paragraph -->\n<p><a href=\"" . esc_url( $pumppress_sites_mortar_link[1] ) . '">' . esc_html( $pumppress_sites_mortar_link[0] ) . "</a></p>\n<!-- /wp:paragraph -->";
}

$pumppress_sites_mortar_hours = array(
	__( 'Thu to Mon, 10:00 to 17:00', 'pumpmedya-sites' ),
	__( 'Tue and Wed, By appointment', 'pumpmedya-sites' ),
	__( 'Bank holidays, 10:00 to 16:00', 'pumpmedya-sites' ),
);

$pumppress_sites_mortar_hour_blocks = array();
foreach ( $pumppress_sites_mortar_hours as $pumppress_sites_mortar_hour ) {
	$pumppress_sites_mortar_hour_blocks[] = "<!-- wp:paragraph -->\n<p>" . esc_html( $pumppress_sites_mortar_hour ) . "</p>\n<!-- /wp:paragraph -->";
}

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"48px","bottom":"44px"}}},"backgroundColor":"contrast","textColor":"footer-text","fontSize":"small","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-footer-text-color has-contrast-background-color has-text-color has-background has-small-font-size" style="margin-top:0;padding-top:48px;padding-bottom:44px"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"32px","left":"40px"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"44%"} -->
<div class="wp-block-column" style="flex-basis:44%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"19px","fontWeight":"500"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-size:19px;font-weight:500"><?php esc_html_e( 'Ridgeway Homes', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Wheatley Rise, Wheatley, Oxfordshire. 68 freehold houses, 9 plots available today.', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Sales suite, Wheatley Rise, London Road, Wheatley, Oxford OX33 1YB', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"28%"} -->
<div class="wp-block-column" style="flex-basis:28%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"19px","fontWeight":"500"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-size:19px;font-weight:500"><?php esc_html_e( 'The development', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><?php echo wp_kses_post( implode( "\n\n", $pumppress_sites_mortar_link_blocks ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"28%"} -->
<div class="wp-block-column" style="flex-basis:28%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"19px","fontWeight":"500"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-size:19px;font-weight:500"><?php esc_html_e( 'Sales suite', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><a href="<?php echo esc_url( pumppress_sites_mortar_phone_href() ); ?>"><?php echo esc_html( pumppress_sites_mortar_phone() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="mailto:<?php echo esc_attr( pumppress_sites_mortar_email() ); ?>"><?php echo esc_html( pumppress_sites_mortar_email() ); ?></a></p>
<!-- /wp:paragraph -->

<?php echo wp_kses_post( implode( "\n\n", $pumppress_sites_mortar_hour_blocks ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","style":{"border":{"top":{"color":"#ffffff24","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"var:preset|spacing|50"},"padding":{"top":"18px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide" style="border-top-color:#ffffff24;border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--50);padding-top:18px"><!-- wp:paragraph {"style":{"typography":{"fontSize":"12px","letterSpacing":"0.06em"}},"textColor":"footer-soft"} -->
<p class="has-footer-soft-color has-text-color" style="font-size:12px;letter-spacing:0.06em"><?php esc_html_e( 'NHBC registered builder 3041127 · Consumer Code for Home Builders · HBF five star builder 2026 · Federation of Master Builders', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"top":"14px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="margin-top:14px"><!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"footer-soft"} -->
<p class="has-footer-soft-color has-text-color" style="font-size:12px"><?php echo esc_html( sprintf( /* translators: %s: year. */ __( 'Fictional demo business for a PumpPress starter site. © %s Ridgeway Homes. Company number 00000000.', 'pumpmedya-sites' ), gmdate( 'Y' ) ) ); ?></p>
<!-- /wp:paragraph --><?php if ( pumppress_sites_credit_enabled() ) : // PHP drops the newline after the closing tag, hence the extra blank line. ?>


<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"footer-soft"} -->
<p class="has-footer-soft-color has-text-color" style="font-size:12px"><?php echo wp_kses_post( pumppress_sites_credit_link() ); ?></p>
<!-- /wp:paragraph --><?php endif; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mortar-callbar","style":{"spacing":{"blockGap":"0","margin":{"top":"0"}}},"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":null}} -->
<div class="wp-block-group mortar-callbar" style="margin-top:0"><!-- wp:paragraph {"style":{"typography":{"fontSize":"12px","fontWeight":"700","letterSpacing":"0.12em","textTransform":"uppercase","textAlign":"center"}},"backgroundColor":"green","textColor":"base"} -->
<p class="has-text-align-center has-base-color has-green-background-color has-text-color has-background" style="font-size:12px;font-weight:700;letter-spacing:0.12em;text-transform:uppercase"><a href="<?php echo esc_url( pumppress_sites_mortar_phone_href() ); ?>"><?php esc_html_e( 'Call the sales suite', 'pumpmedya-sites' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px","fontWeight":"700","letterSpacing":"0.12em","textTransform":"uppercase","textAlign":"center"}},"backgroundColor":"stone","textColor":"contrast"} -->
<p class="has-text-align-center has-contrast-color has-stone-background-color has-text-color has-background" style="font-size:12px;font-weight:700;letter-spacing:0.12em;text-transform:uppercase"><a href="<?php echo esc_url( pumppress_sites_mortar_url( 'contact' ) ); ?>"><?php esc_html_e( 'Register interest', 'pumpmedya-sites' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
