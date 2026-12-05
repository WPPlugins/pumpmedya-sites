<?php
/**
 * Title: Lantern footer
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

$pumppress_sites_lantern_house = array(
	__( 'Check in from 15:00', 'pumpmedya-sites' ),
	__( 'Check out by 10:30', 'pumpmedya-sites' ),
	__( 'Dinner 18:30 to 21:00', 'pumpmedya-sites' ),
	__( 'Breakfast 7:30 to 10:00', 'pumpmedya-sites' ),
);

$pumppress_sites_lantern_house_blocks = array();
foreach ( $pumppress_sites_lantern_house as $pumppress_sites_lantern_line ) {
	$pumppress_sites_lantern_house_blocks[] = "<!-- wp:paragraph -->\n<p>" . esc_html( $pumppress_sites_lantern_line ) . "</p>\n<!-- /wp:paragraph -->";
}

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"48px","bottom":"52px"}}},"backgroundColor":"night","textColor":"muted","fontSize":"small","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-muted-color has-night-background-color has-text-color has-background has-small-font-size" style="margin-top:0;padding-top:48px;padding-bottom:52px"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"32px","left":"32px"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"44%"} -->
<div class="wp-block-column" style="flex-basis:44%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"22px","lineHeight":"1.2"}},"textColor":"contrast","fontFamily":"display"} -->
<p class="has-contrast-color has-text-color has-display-font-family" style="font-size:22px;line-height:1.2"><?php esc_html_e( 'The Lantern at Rydal Beck', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Nine rooms and a restaurant in a 1847 coaching inn between Grasmere and Rydal Water. Dogs welcome, boots welcome.', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Rydal Beck Lane, Grasmere, Ambleside LA22 9SN', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"28%"} -->
<div class="wp-block-column" style="flex-basis:28%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"22px","lineHeight":"1.2"}},"textColor":"contrast","fontFamily":"display"} -->
<p class="has-contrast-color has-text-color has-display-font-family" style="font-size:22px;line-height:1.2"><?php esc_html_e( 'The house', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><?php echo implode( "\n\n", $pumppress_sites_lantern_house_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"28%"} -->
<div class="wp-block-column" style="flex-basis:28%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"22px","lineHeight":"1.2"}},"textColor":"contrast","fontFamily":"display"} -->
<p class="has-contrast-color has-text-color has-display-font-family" style="font-size:22px;line-height:1.2"><?php esc_html_e( 'Get in touch', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><a href="<?php echo esc_url( pumppress_sites_lantern_phone_href() ); ?>"><?php echo esc_html( pumppress_sites_lantern_phone() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="mailto:<?php echo esc_attr( pumppress_sites_lantern_email() ); ?>"><?php echo esc_html( pumppress_sites_lantern_email() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Instagram @lanternrydal', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"var:preset|spacing|50"},"padding":{"top":"16px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--50);padding-top:16px"><!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"subtle"} -->
<p class="has-subtle-color has-text-color" style="font-size:12px"><?php echo esc_html( sprintf( /* translators: %s: year. */ __( 'Fictional demo business for a PumpPress starter site. © %s The Lantern at Rydal Beck.', 'pumpmedya-sites' ), gmdate( 'Y' ) ) ); ?></p>
<!-- /wp:paragraph --><?php if ( pumppress_sites_credit_enabled() ) : // PHP drops the newline after the closing tag, hence the extra blank line. ?>


<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"subtle"} -->
<p class="has-subtle-color has-text-color" style="font-size:12px"><?php echo pumppress_sites_credit_link(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by the helper. ?></p>
<!-- /wp:paragraph --><?php endif; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
