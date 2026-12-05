<?php
/**
 * Title: GreenLight footer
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

$pumppress_sites_wheels_links = array(
	array( __( 'Manual lessons', 'pumpmedya-sites' ), pumppress_sites_wheels_url( 'lessons' ) . '#manual' ),
	array( __( 'Automatic lessons', 'pumpmedya-sites' ), pumppress_sites_wheels_url( 'lessons' ) . '#automatic' ),
	array( __( 'Intensive courses', 'pumpmedya-sites' ), pumppress_sites_wheels_url( 'lessons' ) . '#intensive' ),
	array( __( 'Refresher lessons', 'pumpmedya-sites' ), pumppress_sites_wheels_url( 'lessons' ) . '#refresher' ),
	array( __( 'Pass Plus', 'pumpmedya-sites' ), pumppress_sites_wheels_url( 'lessons' ) . '#pass-plus' ),
);

$pumppress_sites_wheels_link_blocks = array();
foreach ( $pumppress_sites_wheels_links as $pumppress_sites_wheels_link ) {
	$pumppress_sites_wheels_link_blocks[] = "<!-- wp:paragraph -->\n<p><a href=\"" . esc_url( $pumppress_sites_wheels_link[1] ) . '">' . esc_html( $pumppress_sites_wheels_link[0] ) . "</a></p>\n<!-- /wp:paragraph -->";
}

?>
<!-- wp:group {"align":"full","style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"0"},"padding":{"top":"44px","bottom":"40px"}}},"backgroundColor":"cloud","textColor":"muted","fontSize":"small","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-muted-color has-cloud-background-color has-text-color has-background has-small-font-size" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;margin-top:0;padding-top:44px;padding-bottom:40px"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"32px","left":"32px"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"44%"} -->
<div class="wp-block-column" style="flex-basis:44%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"17px","fontWeight":"700"}},"textColor":"contrast","fontFamily":"display"} -->
<p class="has-contrast-color has-text-color has-display-font-family" style="font-size:17px;font-weight:700"><?php esc_html_e( 'GreenLight Driving School', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Manual and automatic lessons across Nottingham and Nottinghamshire since 2009. Employed instructors, dual-control cars, one price list for everybody.', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Suite 3, Castle Wharf House, Canal Street, Nottingham NG1 7EH', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<?php echo pumppress_sites_wheels_badges(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts in includes/sections.php. ?></div>
<!-- /wp:column -->

<!-- wp:column {"width":"28%"} -->
<div class="wp-block-column" style="flex-basis:28%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"17px","fontWeight":"700"}},"textColor":"contrast","fontFamily":"display"} -->
<p class="has-contrast-color has-text-color has-display-font-family" style="font-size:17px;font-weight:700"><?php esc_html_e( 'Lessons', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"7px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><?php echo implode( "\n\n", $pumppress_sites_wheels_link_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"28%"} -->
<div class="wp-block-column" style="flex-basis:28%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"17px","fontWeight":"700"}},"textColor":"contrast","fontFamily":"display"} -->
<p class="has-contrast-color has-text-color has-display-font-family" style="font-size:17px;font-weight:700"><?php esc_html_e( 'Get in touch', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"7px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><a href="<?php echo esc_url( pumppress_sites_wheels_phone_href() ); ?>"><?php echo esc_html( pumppress_sites_wheels_phone() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( pumppress_sites_wheels_whatsapp() ); ?>"><?php esc_html_e( 'Message on WhatsApp', 'pumpmedya-sites' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="mailto:<?php echo esc_attr( pumppress_sites_wheels_email() ); ?>"><?php echo esc_html( pumppress_sites_wheels_email() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Mon to Fri 7:00 to 20:00, Sat 8:00 to 17:00', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"var:preset|spacing|50"},"padding":{"top":"18px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--50);padding-top:18px"><!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"subtle"} -->
<p class="has-subtle-color has-text-color" style="font-size:12px"><?php echo esc_html( sprintf( /* translators: %s: year. */ __( 'Fictional demo business for a PumpPress starter site. © %s GreenLight Driving School. Company number 00000000.', 'pumpmedya-sites' ), gmdate( 'Y' ) ) ); ?></p>
<!-- /wp:paragraph --><?php if ( pumppress_sites_credit_enabled() ) : // PHP drops the newline after the closing tag, hence the extra blank line. ?>


<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"subtle"} -->
<p class="has-subtle-color has-text-color" style="font-size:12px"><?php echo pumppress_sites_credit_link(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by the helper. ?></p>
<!-- /wp:paragraph --><?php endif; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"wheels-callbar","style":{"spacing":{"blockGap":"0","margin":{"top":"0"}}},"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":null}} -->
<div class="wp-block-group wheels-callbar" style="margin-top:0"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"600","textAlign":"center"}},"backgroundColor":"accent","textColor":"base","fontFamily":"display"} -->
<p class="has-text-align-center has-base-color has-accent-background-color has-text-color has-background has-display-font-family" style="font-weight:600"><a href="<?php echo esc_url( pumppress_sites_wheels_phone_href() ); ?>"><?php echo esc_html( pumppress_sites_wheels_call_label() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600","textAlign":"center"}},"backgroundColor":"sun","textColor":"contrast","fontFamily":"display"} -->
<p class="has-text-align-center has-contrast-color has-sun-background-color has-text-color has-background has-display-font-family" style="font-weight:600"><a href="<?php echo esc_url( pumppress_sites_wheels_url( 'contact' ) ); ?>"><?php esc_html_e( 'Book a lesson', 'pumpmedya-sites' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
