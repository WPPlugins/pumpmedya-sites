<?php
/**
 * Title: Fenwick Autos footer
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

$pumppress_sites_pitstop_links = array(
	array( __( 'MOT testing', 'pumpmedya-sites' ), pumppress_sites_pitstop_url( 'prices' ) . '#mot' ),
	array( __( 'Servicing', 'pumpmedya-sites' ), pumppress_sites_pitstop_url( 'prices' ) . '#servicing' ),
	array( __( 'Repairs and diagnostics', 'pumpmedya-sites' ), pumppress_sites_pitstop_url( 'prices' ) . '#repairs' ),
	array( __( 'Brakes and suspension', 'pumpmedya-sites' ), pumppress_sites_pitstop_url( 'prices' ) . '#brakes' ),
	array( __( 'Tyres and air conditioning', 'pumpmedya-sites' ), pumppress_sites_pitstop_url( 'prices' ) . '#tyres' ),
);

$pumppress_sites_pitstop_link_blocks = array();
foreach ( $pumppress_sites_pitstop_links as $pumppress_sites_pitstop_link ) {
	$pumppress_sites_pitstop_link_blocks[] = "<!-- wp:paragraph -->\n<p><a href=\"" . esc_url( $pumppress_sites_pitstop_link[1] ) . '">' . pumppress_sites_text( $pumppress_sites_pitstop_link[0] ) . "</a></p>\n<!-- /wp:paragraph -->";
}

$pumppress_sites_pitstop_find_blocks = array(
	"<!-- wp:paragraph -->\n<p><a href=\"" . esc_url( pumppress_sites_pitstop_phone_href() ) . '">' . pumppress_sites_text( pumppress_sites_pitstop_phone() ) . "</a></p>\n<!-- /wp:paragraph -->",
	"<!-- wp:paragraph -->\n<p><a href=\"mailto:" . esc_attr( pumppress_sites_pitstop_email() ) . '">' . pumppress_sites_text( pumppress_sites_pitstop_email() ) . "</a></p>\n<!-- /wp:paragraph -->",
);
foreach ( pumppress_sites_pitstop_hours() as $pumppress_sites_pitstop_row ) {
	$pumppress_sites_pitstop_find_blocks[] = "<!-- wp:paragraph -->\n<p>" . pumppress_sites_text( $pumppress_sites_pitstop_row[0] . ': ' . $pumppress_sites_pitstop_row[1] ) . "</p>\n<!-- /wp:paragraph -->";
}

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"40px","bottom":"46px"}}},"backgroundColor":"contrast","textColor":"on-dark-soft","fontSize":"small","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-on-dark-soft-color has-contrast-background-color has-text-color has-background has-small-font-size" style="margin-top:0;padding-top:40px;padding-bottom:46px"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"32px","left":"32px"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"43%"} -->
<div class="wp-block-column" style="flex-basis:43%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"17px","textTransform":"uppercase","letterSpacing":"0.08em","fontWeight":"700"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-size:17px;font-weight:700;letter-spacing:0.08em;text-transform:uppercase"><?php echo wp_kses_post( pumppress_sites_text( __( 'Fenwick Autos', 'pumpmedya-sites' ) ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo wp_kses_post( pumppress_sites_text( __( 'MOT and servicing in Derby, Spondon and Chaddesden. Independent since 2006, DVSA approved MOT centre VTS 41892. Prices on the board, work agreed on the phone.', 'pumpmedya-sites' ) ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo wp_kses_post( pumppress_sites_text( pumppress_sites_pitstop_address() ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"28%"} -->
<div class="wp-block-column" style="flex-basis:28%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"17px","textTransform":"uppercase","letterSpacing":"0.08em","fontWeight":"700"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-size:17px;font-weight:700;letter-spacing:0.08em;text-transform:uppercase"><?php echo wp_kses_post( pumppress_sites_text( __( 'Prices', 'pumpmedya-sites' ) ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><?php echo wp_kses_post( implode( "\n\n", $pumppress_sites_pitstop_link_blocks ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"29%"} -->
<div class="wp-block-column" style="flex-basis:29%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"17px","textTransform":"uppercase","letterSpacing":"0.08em","fontWeight":"700"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-size:17px;font-weight:700;letter-spacing:0.08em;text-transform:uppercase"><?php echo wp_kses_post( pumppress_sites_text( __( 'Find us', 'pumpmedya-sites' ) ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><?php echo wp_kses_post( implode( "\n\n", $pumppress_sites_pitstop_find_blocks ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","style":{"border":{"top":{"color":"#ffffff24","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"var:preset|spacing|50"},"padding":{"top":"16px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="border-top-color:#ffffff24;border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--50);padding-top:16px"><!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"on-dark-soft"} -->
<p class="has-on-dark-soft-color has-text-color" style="font-size:12px"><?php echo esc_html( sprintf( /* translators: %s: year. */ __( 'Fictional demo business for a PumpPress starter site. © %s Fenwick Autos. Company number 00000000.', 'pumpmedya-sites' ), gmdate( 'Y' ) ) ); ?></p>
<!-- /wp:paragraph --><?php if ( pumppress_sites_credit_enabled() ) : // PHP drops the newline after the closing tag, hence the extra blank line. ?>


<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"on-dark-soft"} -->
<p class="has-on-dark-soft-color has-text-color" style="font-size:12px"><?php echo wp_kses_post( pumppress_sites_credit_link() ); ?></p>
<!-- /wp:paragraph --><?php endif; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"pitstop-callbar","style":{"spacing":{"blockGap":"0","margin":{"top":"0"}}},"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":null}} -->
<div class="wp-block-group pitstop-callbar" style="margin-top:0"><!-- wp:paragraph {"style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.07em","fontWeight":"700","textAlign":"center"}},"backgroundColor":"accent","textColor":"base","fontFamily":"display"} -->
<p class="has-text-align-center has-base-color has-accent-background-color has-text-color has-background has-display-font-family" style="font-weight:700;letter-spacing:0.07em;text-transform:uppercase"><a href="<?php echo esc_url( pumppress_sites_pitstop_phone_href() ); ?>"><?php echo wp_kses_post( pumppress_sites_text( __( 'Call the desk', 'pumpmedya-sites' ) ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.07em","fontWeight":"700","textAlign":"center"}},"backgroundColor":"whatsapp","textColor":"whatsapp-ink","fontFamily":"display"} -->
<p class="has-text-align-center has-whatsapp-ink-color has-whatsapp-background-color has-text-color has-background has-display-font-family" style="font-weight:700;letter-spacing:0.07em;text-transform:uppercase"><a href="<?php echo esc_url( pumppress_sites_pitstop_whatsapp() ); ?>"><?php echo wp_kses_post( pumppress_sites_text( __( 'WhatsApp', 'pumpmedya-sites' ) ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
