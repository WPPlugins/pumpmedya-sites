<?php
/**
 * Title: Calder Precision footer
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

$pumppress_sites_lathe_links = array();
foreach ( pumppress_sites_lathe_capabilities() as $pumppress_sites_lathe_cap ) {
	$pumppress_sites_lathe_label = 'toolmaking' === $pumppress_sites_lathe_cap['slug'] ? __( 'Toolmaking and fixtures', 'pumpmedya-sites' ) : $pumppress_sites_lathe_cap['title'];
	$pumppress_sites_lathe_links[] = "<!-- wp:paragraph -->\n<p><a href=\"" . esc_url( pumppress_sites_lathe_url( 'capabilities' ) . '#' . $pumppress_sites_lathe_cap['slug'] ) . '">' . esc_html( $pumppress_sites_lathe_label ) . "</a></p>\n<!-- /wp:paragraph -->";
}

$pumppress_sites_lathe_contact = array(
	'<a href="' . esc_url( pumppress_sites_lathe_phone_href() ) . '">' . esc_html( pumppress_sites_lathe_phone() ) . '</a>',
	'<a href="' . esc_url( 'mailto:' . pumppress_sites_lathe_email() ) . '">' . esc_html( pumppress_sites_lathe_email() ) . '</a>',
	esc_html__( 'Mon to Thu 07:00 to 17:30, Fri 07:00 to 13:00. Two shifts, lights-out overnight.', 'pumpmedya-sites' ),
	esc_html( implode( ' · ', pumppress_sites_lathe_accreditations() ) ),
);

$pumppress_sites_lathe_contact_blocks = array();
foreach ( $pumppress_sites_lathe_contact as $pumppress_sites_lathe_line ) {
	$pumppress_sites_lathe_contact_blocks[] = "<!-- wp:paragraph -->\n<p>" . $pumppress_sites_lathe_line . "</p>\n<!-- /wp:paragraph -->";
}

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"44px","bottom":"40px"}}},"backgroundColor":"steel-deep","textColor":"on-steel-soft","fontSize":"small","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-on-steel-soft-color has-steel-deep-background-color has-text-color has-background has-small-font-size" style="margin-top:0;padding-top:44px;padding-bottom:40px"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"26px","left":"36px"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"16px","fontWeight":"600"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-size:16px;font-weight:600"><?php esc_html_e( 'Calder Precision Engineering Ltd', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Subcontract machining and toolmaking for Huddersfield and West Yorkshire. Milling, turning, grinding, EDM and toolmaking under one roof since 1978.', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"fontFamily":"mono"} -->
<p class="has-mono-font-family" style="font-size:12px"><?php esc_html_e( 'Unit 9, Colne Valley Works, Milnsbridge, Huddersfield HD3 4LN', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"27%"} -->
<div class="wp-block-column" style="flex-basis:27%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"16px","fontWeight":"600"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-size:16px;font-weight:600"><?php esc_html_e( 'Capabilities', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"7px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><?php echo implode( "\n\n", $pumppress_sites_lathe_links ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"33%"} -->
<div class="wp-block-column" style="flex-basis:33%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"16px","fontWeight":"600"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-size:16px;font-weight:600"><?php esc_html_e( 'Contact', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"7px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><?php echo implode( "\n\n", $pumppress_sites_lathe_contact_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","style":{"border":{"top":{"color":"#ffffff24","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"var:preset|spacing|50"},"padding":{"top":"18px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="border-top-color:#ffffff24;border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--50);padding-top:18px"><!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"subtle"} -->
<p class="has-subtle-color has-text-color" style="font-size:12px"><?php echo esc_html( sprintf( /* translators: %s: year. */ __( 'Fictional demo business for a PumpPress starter site. © %s Calder Precision. Company number 00000000.', 'pumpmedya-sites' ), gmdate( 'Y' ) ) ); ?></p>
<!-- /wp:paragraph --><?php if ( pumppress_sites_credit_enabled() ) : // PHP drops the newline after the closing tag, hence the extra blank line. ?>


<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"subtle"} -->
<p class="has-subtle-color has-text-color" style="font-size:12px"><?php echo pumppress_sites_credit_link(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by the helper. ?></p>
<!-- /wp:paragraph --><?php endif; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
