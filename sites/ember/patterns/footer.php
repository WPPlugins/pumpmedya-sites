<?php
/**
 * Title: Ember footer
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

$pumppress_sites_ember_links = array(
	array( __( 'The full menu', 'pumpmedya-sites' ), pumppress_sites_ember_url( 'menu' ) ),
	array( __( 'From the charcoal grill', 'pumpmedya-sites' ), pumppress_sites_ember_url( 'menu' ) . '#menu' ),
	array( __( 'Sunday roasts', 'pumpmedya-sites' ), pumppress_sites_ember_url( 'menu' ) . '#roast' ),
	array( __( 'Behind the bar', 'pumpmedya-sites' ), pumppress_sites_ember_url( 'menu' ) . '#drinks' ),
	array( __( 'The rooms', 'pumpmedya-sites' ), pumppress_sites_ember_url( 'the-pub' ) ),
);

$pumppress_sites_ember_link_blocks = array();
foreach ( $pumppress_sites_ember_links as $pumppress_sites_ember_link ) {
	$pumppress_sites_ember_link_blocks[] = "<!-- wp:paragraph -->\n<p><a href=\"" . esc_url( $pumppress_sites_ember_link[1] ) . '">' . esc_html( $pumppress_sites_ember_link[0] ) . "</a></p>\n<!-- /wp:paragraph -->";
}

$pumppress_sites_ember_hours = array(
	array( __( 'Monday', 'pumpmedya-sites' ), __( 'Closed', 'pumpmedya-sites' ) ),
	array( __( 'Tue to Thu', 'pumpmedya-sites' ), __( '16:00 to 23:00', 'pumpmedya-sites' ) ),
	array( __( 'Friday', 'pumpmedya-sites' ), __( '12:00 to midnight', 'pumpmedya-sites' ) ),
	array( __( 'Saturday', 'pumpmedya-sites' ), __( '11:00 to midnight', 'pumpmedya-sites' ) ),
	array( __( 'Sunday', 'pumpmedya-sites' ), __( '12:00 to 22:00', 'pumpmedya-sites' ) ),
);

$pumppress_sites_ember_hour_blocks = array();
foreach ( $pumppress_sites_ember_hours as $pumppress_sites_ember_hour ) {
	$pumppress_sites_ember_hour_blocks[] = "<!-- wp:paragraph -->\n<p>" . esc_html( $pumppress_sites_ember_hour[0] . ', ' . $pumppress_sites_ember_hour[1] ) . "</p>\n<!-- /wp:paragraph -->";
}

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"44px","bottom":"48px"}}},"backgroundColor":"char-deep","textColor":"on-char-soft","fontSize":"small","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-on-char-soft-color has-char-deep-background-color has-text-color has-background has-small-font-size" style="margin-top:0;padding-top:44px;padding-bottom:48px"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"32px","left":"32px"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"44%"} -->
<div class="wp-block-column" style="flex-basis:44%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"18px","fontWeight":"700"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-size:18px;font-weight:700"><?php esc_html_e( 'The Copper Kettle', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Pub and grill on Cold Bath Road since 1871. Charcoal grill, four cask lines and a fire that is lit from October.', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( '14 Cold Bath Road, Harrogate HG2 0NA', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( pumppress_sites_ember_kitchen() ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"28%"} -->
<div class="wp-block-column" style="flex-basis:28%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"18px","fontWeight":"700"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-size:18px;font-weight:700"><?php esc_html_e( 'Eat and drink', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><?php echo wp_kses_post( implode( "\n\n", $pumppress_sites_ember_link_blocks ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"28%"} -->
<div class="wp-block-column" style="flex-basis:28%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"18px","fontWeight":"700"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-size:18px;font-weight:700"><?php esc_html_e( 'Find us', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><a href="<?php echo esc_url( pumppress_sites_ember_phone_href() ); ?>"><?php echo esc_html( pumppress_sites_ember_phone() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="mailto:<?php echo esc_attr( pumppress_sites_ember_email() ); ?>"><?php echo esc_html( pumppress_sites_ember_email() ); ?></a></p>
<!-- /wp:paragraph -->

<?php echo wp_kses_post( implode( "\n\n", $pumppress_sites_ember_hour_blocks ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","style":{"border":{"top":{"color":"#ffffff24","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"var:preset|spacing|50"},"padding":{"top":"16px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="border-top-color:#ffffff24;border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--50);padding-top:16px"><!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"on-char-soft"} -->
<p class="has-on-char-soft-color has-text-color" style="font-size:12px"><?php echo esc_html( sprintf( /* translators: %s: year. */ __( 'Fictional demo business for a PumpPress starter site. © %s The Copper Kettle. Company number 00000000.', 'pumpmedya-sites' ), gmdate( 'Y' ) ) ); ?></p>
<!-- /wp:paragraph --><?php if ( pumppress_sites_credit_enabled() ) : // PHP drops the newline after the closing tag, hence the extra blank line. ?>


<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"on-char-soft"} -->
<p class="has-on-char-soft-color has-text-color" style="font-size:12px"><?php echo wp_kses_post( pumppress_sites_credit_link() ); ?></p>
<!-- /wp:paragraph --><?php endif; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ember-callbar","style":{"spacing":{"blockGap":"0","margin":{"top":"0"}}},"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":null}} -->
<div class="wp-block-group ember-callbar" style="margin-top:0"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","letterSpacing":"0.06em","textTransform":"uppercase","textAlign":"center"}},"backgroundColor":"char","textColor":"base","fontFamily":"display"} -->
<p class="has-text-align-center has-base-color has-char-background-color has-text-color has-background has-display-font-family" style="font-weight:700;letter-spacing:0.06em;text-transform:uppercase"><a href="<?php echo esc_url( pumppress_sites_ember_phone_href() ); ?>"><?php esc_html_e( 'Call the bar', 'pumpmedya-sites' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","letterSpacing":"0.06em","textTransform":"uppercase","textAlign":"center"}},"backgroundColor":"accent","textColor":"contrast","fontFamily":"display"} -->
<p class="has-text-align-center has-contrast-color has-accent-background-color has-text-color has-background has-display-font-family" style="font-weight:700;letter-spacing:0.06em;text-transform:uppercase"><a href="<?php echo esc_url( pumppress_sites_ember_url( 'find-us' ) ); ?>"><?php esc_html_e( 'Book a table', 'pumpmedya-sites' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
