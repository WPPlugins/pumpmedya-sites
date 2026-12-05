<?php
/**
 * Title: The Aldwick footer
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

$pumppress_sites_suite_links = array(
	array( __( 'Sea View King', 'pumpmedya-sites' ), pumppress_sites_suite_url( 'rooms-and-rates' ) . '#sea-view' ),
	array( __( 'Balcony Suite', 'pumpmedya-sites' ), pumppress_sites_suite_url( 'rooms-and-rates' ) . '#balcony-suite' ),
	array( __( 'The Attic', 'pumpmedya-sites' ), pumppress_sites_suite_url( 'rooms-and-rates' ) . '#attic' ),
	array( __( 'Offers', 'pumpmedya-sites' ), pumppress_sites_suite_url( 'rooms-and-rates' ) . '#offers' ),
	array( __( 'Gallery', 'pumpmedya-sites' ), pumppress_sites_suite_url( 'gallery' ) ),
);

$pumppress_sites_suite_link_blocks = array();
foreach ( $pumppress_sites_suite_links as $pumppress_sites_suite_link ) {
	$pumppress_sites_suite_link_blocks[] = "<!-- wp:paragraph -->\n<p><a href=\"" . esc_url( $pumppress_sites_suite_link[1] ) . '">' . esc_html( $pumppress_sites_suite_link[0] ) . "</a></p>\n<!-- /wp:paragraph -->";
}

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"48px","bottom":"46px"}}},"backgroundColor":"deep","textColor":"on-deep-soft","fontSize":"small","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-on-deep-soft-color has-deep-background-color has-text-color has-background has-small-font-size" style="margin-top:0;padding-top:48px;padding-bottom:46px"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"28px","left":"36px"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"26px","lineHeight":"1.2"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-size:26px;line-height:1.2"><?php esc_html_e( 'The Aldwick', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( '18 rooms, a basement spa and a thirty two cover dining room in two Regency houses on Brighton seafront, open since 2016.', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( pumppress_sites_suite_address() ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"27%"} -->
<div class="wp-block-column" style="flex-basis:27%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"11px","textTransform":"uppercase","letterSpacing":"0.2em","fontWeight":"600"}},"textColor":"base"} -->
<p class="has-base-color has-text-color" style="font-size:11px;font-weight:600;letter-spacing:0.2em;text-transform:uppercase"><?php esc_html_e( 'Stay', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><?php echo implode( "\n\n", $pumppress_sites_suite_link_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"33%"} -->
<div class="wp-block-column" style="flex-basis:33%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"11px","textTransform":"uppercase","letterSpacing":"0.2em","fontWeight":"600"}},"textColor":"base"} -->
<p class="has-base-color has-text-color" style="font-size:11px;font-weight:600;letter-spacing:0.2em;text-transform:uppercase"><?php esc_html_e( 'Reach us', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><a href="<?php echo esc_url( pumppress_sites_suite_phone_href() ); ?>"><?php echo esc_html( pumppress_sites_suite_phone() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="mailto:<?php echo esc_attr( pumppress_sites_suite_email() ); ?>"><?php echo esc_html( pumppress_sites_suite_email() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Reception staffed 07:00 to 23:00, night porter after that', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'AA four red stars / Visit England Gold / Green Tourism Silver / Sustainable Restaurant two stars', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","style":{"border":{"top":{"color":"#f5f1ea1f","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"var:preset|spacing|50"},"padding":{"top":"18px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="border-top-color:#f5f1ea1f;border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--50);padding-top:18px"><!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"on-deep-soft"} -->
<p class="has-on-deep-soft-color has-text-color" style="font-size:12px"><?php echo esc_html( sprintf( /* translators: %s: year. */ __( 'Fictional demo business for a PumpPress starter site. © %s The Aldwick.', 'pumpmedya-sites' ), gmdate( 'Y' ) ) ); ?></p>
<!-- /wp:paragraph --><?php if ( pumppress_sites_credit_enabled() ) : // PHP drops the newline after the closing tag, hence the extra blank line. ?>


<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"on-deep-soft"} -->
<p class="has-on-deep-soft-color has-text-color" style="font-size:12px"><?php echo pumppress_sites_credit_link(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by the helper. ?></p>
<!-- /wp:paragraph --><?php endif; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"suite-callbar","style":{"spacing":{"blockGap":"0","margin":{"top":"0"}}},"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":null}} -->
<div class="wp-block-group suite-callbar" style="margin-top:0"><!-- wp:paragraph {"style":{"typography":{"textAlign":"center","fontSize":"12px","textTransform":"uppercase","letterSpacing":"0.16em","fontWeight":"600"}},"backgroundColor":"deep","textColor":"base"} -->
<p class="has-text-align-center has-base-color has-deep-background-color has-text-color has-background" style="font-size:12px;font-weight:600;letter-spacing:0.16em;text-transform:uppercase"><a href="<?php echo esc_url( pumppress_sites_suite_phone_href() ); ?>"><?php esc_html_e( 'Call reception', 'pumpmedya-sites' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center","fontSize":"12px","textTransform":"uppercase","letterSpacing":"0.16em","fontWeight":"600"}},"backgroundColor":"accent","textColor":"contrast"} -->
<p class="has-text-align-center has-contrast-color has-accent-background-color has-text-color has-background" style="font-size:12px;font-weight:600;letter-spacing:0.16em;text-transform:uppercase"><a href="<?php echo esc_url( pumppress_sites_suite_url( 'contact' ) ); ?>"><?php esc_html_e( 'Book a room', 'pumpmedya-sites' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
