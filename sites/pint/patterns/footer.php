<?php
/**
 * Title: Pint footer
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

$pumppress_sites_pint_beer_links = array();
foreach ( array_slice( pumppress_sites_pint_beers(), 0, 4 ) as $pumppress_sites_pint_beer ) {
	$pumppress_sites_pint_beer_links[] = array( $pumppress_sites_pint_beer['name'], pumppress_sites_pint_url( 'shop' ) . '#' . $pumppress_sites_pint_beer['slug'] );
}
$pumppress_sites_pint_beer_links[] = array( __( 'Cases and subscriptions', 'pumpmedya-sites' ), pumppress_sites_pint_url( 'shop' ) );

$pumppress_sites_pint_link_blocks = array();
foreach ( $pumppress_sites_pint_beer_links as $pumppress_sites_pint_link ) {
	$pumppress_sites_pint_link_blocks[] = "<!-- wp:paragraph -->\n<p><a href=\"" . esc_url( $pumppress_sites_pint_link[1] ) . '">' . esc_html( $pumppress_sites_pint_link[0] ) . "</a></p>\n<!-- /wp:paragraph -->";
}

$pumppress_sites_pint_hour_blocks = array();
foreach ( pumppress_sites_pint_hours() as $pumppress_sites_pint_hour ) {
	/* translators: 1: day, 2: opening hours or Closed. */
	$pumppress_sites_pint_hour_blocks[] = "<!-- wp:paragraph -->\n<p>" . esc_html( sprintf( __( '%1$s: %2$s', 'pumpmedya-sites' ), $pumppress_sites_pint_hour[0], $pumppress_sites_pint_hour[1] ) ) . "</p>\n<!-- /wp:paragraph -->";
}

$pumppress_sites_pint_badge_blocks = array();
foreach ( array( __( 'SIBA member', 'pumpmedya-sites' ), __( 'Cask Marque accredited', 'pumpmedya-sites' ), __( 'AWRS XQAW00000123456', 'pumpmedya-sites' ), __( 'Small Producer Relief', 'pumpmedya-sites' ) ) as $pumppress_sites_pint_badge ) {
	$pumppress_sites_pint_badge_blocks[] = '<!-- wp:group {"style":{"border":{"color":"var:preset|color|dark-line","width":"2px","style":"solid"},"spacing":{"padding":{"top":"7px","bottom":"7px","left":"11px","right":"11px"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group has-border-color" style="border-color:var(--wp--preset--color--dark-line);border-style:solid;border-width:2px;padding-top:7px;padding-right:11px;padding-bottom:7px;padding-left:11px">'
		. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"11px","fontWeight":"700","letterSpacing":"0.1em","textTransform":"uppercase"}}} -->' . "\n" . '<p style="font-size:11px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase">' . esc_html( $pumppress_sites_pint_badge ) . "</p>\n<!-- /wp:paragraph -->"
		. "</div>\n<!-- /wp:group -->";
}

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"46px","bottom":"40px"}}},"backgroundColor":"contrast","textColor":"on-dark-soft","fontSize":"small","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-on-dark-soft-color has-contrast-background-color has-text-color has-background has-small-font-size" style="margin-top:0;padding-top:46px;padding-bottom:40px"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"32px","left":"32px"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"28%"} -->
<div class="wp-block-column" style="flex-basis:28%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"17px","letterSpacing":"0.04em","textTransform":"uppercase"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-size:17px;letter-spacing:0.04em;text-transform:uppercase"><?php esc_html_e( 'Ironbridge Brewing Co.', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Brewed in the gorge. A thirty barrel brewery and taproom in Telford, Shropshire, brewing 30 barrels a week since 2014.', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Unit 9, Halesfield 14, Telford TF7 4QR', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"23%"} -->
<div class="wp-block-column" style="flex-basis:23%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"17px","letterSpacing":"0.04em","textTransform":"uppercase"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-size:17px;letter-spacing:0.04em;text-transform:uppercase"><?php esc_html_e( 'The beer', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"7px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><?php echo wp_kses_post( implode( "\n\n", $pumppress_sites_pint_link_blocks ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"23%"} -->
<div class="wp-block-column" style="flex-basis:23%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"17px","letterSpacing":"0.04em","textTransform":"uppercase"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-size:17px;letter-spacing:0.04em;text-transform:uppercase"><?php esc_html_e( 'Taproom hours', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"7px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><?php echo wp_kses_post( implode( "\n\n", $pumppress_sites_pint_hour_blocks ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"26%"} -->
<div class="wp-block-column" style="flex-basis:26%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"17px","letterSpacing":"0.04em","textTransform":"uppercase"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-size:17px;letter-spacing:0.04em;text-transform:uppercase"><?php esc_html_e( 'Get in touch', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"7px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><a href="<?php echo esc_url( pumppress_sites_pint_phone_href() ); ?>"><?php echo esc_html( pumppress_sites_pint_phone() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="mailto:<?php echo esc_attr( pumppress_sites_pint_email() ); ?>"><?php echo esc_html( pumppress_sites_pint_email() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( __( 'Trade:', 'pumpmedya-sites' ) ); ?> <a href="mailto:<?php echo esc_attr( pumppress_sites_pint_trade() ); ?>"><?php echo esc_html( pumppress_sites_pint_trade() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Instagram @ironbridgebrewing', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","style":{"border":{"top":{"color":"var:preset|color|dark-line","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"var:preset|spacing|50"},"padding":{"top":"22px"},"blockGap":"10px"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group alignwide" style="border-top-color:var(--wp--preset--color--dark-line);border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--50);padding-top:22px"><?php echo wp_kses_post( implode( "\n\n", $pumppress_sites_pint_badge_blocks ) ); ?></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","style":{"border":{"top":{"color":"var:preset|color|dark-line","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"var:preset|spacing|50"},"padding":{"top":"16px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="border-top-color:var(--wp--preset--color--dark-line);border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--50);padding-top:16px"><!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"on-dark-faint"} -->
<p class="has-on-dark-faint-color has-text-color" style="font-size:12px"><?php esc_html_e( 'Please drink responsibly. We do not sell alcohol to anyone under 18 and we ask for ID on delivery.', 'pumpmedya-sites' ); ?><br><?php echo esc_html( sprintf( /* translators: %s: year. */ __( 'Fictional demo business for a PumpPress starter site. © %s Ironbridge Brewing Co. Company number 00000000.', 'pumpmedya-sites' ), gmdate( 'Y' ) ) ); ?></p>
<!-- /wp:paragraph --><?php if ( pumppress_sites_credit_enabled() ) : // PHP drops the newline after the closing tag, hence the extra blank line. ?>


<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"on-dark-faint"} -->
<p class="has-on-dark-faint-color has-text-color" style="font-size:12px"><?php echo wp_kses_post( pumppress_sites_credit_link() ); ?></p>
<!-- /wp:paragraph --><?php endif; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
