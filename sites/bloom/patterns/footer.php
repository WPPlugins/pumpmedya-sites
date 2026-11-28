<?php
/**
 * Title: Riverside Physio footer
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

$pumppress_sites_bloom_link_blocks = array();
foreach ( array_slice( pumppress_sites_bloom_treatments(), 0, 5 ) as $pumppress_sites_bloom_treatment ) {
	$pumppress_sites_bloom_link_blocks[] = "<!-- wp:paragraph -->\n<p><a href=\"" . esc_url( pumppress_sites_bloom_url( 'treatments' ) . '#' . $pumppress_sites_bloom_treatment['slug'] ) . '">' . esc_html( $pumppress_sites_bloom_treatment['title'] ) . "</a></p>\n<!-- /wp:paragraph -->";
}

$pumppress_sites_bloom_badges = array(
	__( 'HCPC registered', 'pumpmedya-sites' ),
	__( 'Chartered Society of Physiotherapy', 'pumpmedya-sites' ),
	__( 'Bupa, AXA and Aviva recognised', 'pumpmedya-sites' ),
	__( 'CQC registered', 'pumpmedya-sites' ),
);

$pumppress_sites_bloom_badge_blocks = array();
foreach ( $pumppress_sites_bloom_badges as $pumppress_sites_bloom_badge ) {
	$pumppress_sites_bloom_badge_blocks[] = '<!-- wp:group {"style":{"border":{"color":"#3d3a37","width":"1px","style":"solid","radius":"999px"},"spacing":{"padding":{"top":"5px","bottom":"5px","left":"12px","right":"12px"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group has-border-color" style="border-color:#3d3a37;border-style:solid;border-width:1px;border-radius:999px;padding-top:5px;padding-right:12px;padding-bottom:5px;padding-left:12px">'
		. pumppress_sites_bloom_p( $pumppress_sites_bloom_badge, array( 'px' => '12px', 'lh' => '1.5' ) )
		. "</div>\n<!-- /wp:group -->";
}

$pumppress_sites_bloom_hours = array(
	array( __( 'Mon to Thu', 'pumpmedya-sites' ), __( '7:30 to 20:00', 'pumpmedya-sites' ) ),
	array( __( 'Friday', 'pumpmedya-sites' ), __( '7:30 to 18:00', 'pumpmedya-sites' ) ),
	array( __( 'Saturday', 'pumpmedya-sites' ), __( '8:00 to 13:00', 'pumpmedya-sites' ) ),
	array( __( 'Sunday', 'pumpmedya-sites' ), __( 'Closed', 'pumpmedya-sites' ) ),
);

$pumppress_sites_bloom_hour_blocks = array();
foreach ( $pumppress_sites_bloom_hours as $pumppress_sites_bloom_hour ) {
	$pumppress_sites_bloom_hour_blocks[] = "<!-- wp:paragraph -->\n<p>" . esc_html( $pumppress_sites_bloom_hour[0] . ': ' . $pumppress_sites_bloom_hour[1] ) . "</p>\n<!-- /wp:paragraph -->";
}

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"46px","bottom":"40px"}}},"backgroundColor":"contrast","textColor":"on-ink","fontSize":"small","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-on-ink-color has-contrast-background-color has-text-color has-background has-small-font-size" style="margin-top:0;padding-top:46px;padding-bottom:40px"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"32px","left":"32px"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"42%"} -->
<div class="wp-block-column" style="flex-basis:42%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"16px","fontWeight":"800"}},"textColor":"paper","fontFamily":"display"} -->
<p class="has-paper-color has-text-color has-display-font-family" style="font-size:16px;font-weight:800"><?php esc_html_e( 'Riverside Physio', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Physiotherapy and sports injury clinic in Bath since 2012. Self-referral welcome, no GP letter needed.', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( '7 Kingsmead Square, Bath BA1 2AB', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"7px","margin":{"top":"16px"}}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group" style="margin-top:16px"><?php echo wp_kses_post( implode( "\n\n", $pumppress_sites_bloom_badge_blocks ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"29%"} -->
<div class="wp-block-column" style="flex-basis:29%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"16px","fontWeight":"800"}},"textColor":"paper","fontFamily":"display"} -->
<p class="has-paper-color has-text-color has-display-font-family" style="font-size:16px;font-weight:800"><?php esc_html_e( 'Treatments', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"7px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><?php echo wp_kses_post( implode( "\n\n", $pumppress_sites_bloom_link_blocks ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"29%"} -->
<div class="wp-block-column" style="flex-basis:29%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"16px","fontWeight":"800"}},"textColor":"paper","fontFamily":"display"} -->
<p class="has-paper-color has-text-color has-display-font-family" style="font-size:16px;font-weight:800"><?php esc_html_e( 'Clinic', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"7px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><a href="<?php echo esc_url( pumppress_sites_bloom_phone_href() ); ?>"><?php echo esc_html( pumppress_sites_bloom_phone() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="mailto:<?php echo esc_attr( pumppress_sites_bloom_email() ); ?>"><?php echo esc_html( pumppress_sites_bloom_email() ); ?></a></p>
<!-- /wp:paragraph -->

<?php echo wp_kses_post( implode( "\n\n", $pumppress_sites_bloom_hour_blocks ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","style":{"border":{"top":{"color":"#3d3a37","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"var:preset|spacing|50"},"padding":{"top":"16px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="border-top-color:#3d3a37;border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--50);padding-top:16px"><!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"on-ink"} -->
<p class="has-on-ink-color has-text-color" style="font-size:12px"><?php echo esc_html( sprintf( /* translators: %s: year. */ __( 'Fictional demo business for a PumpPress starter site. © %s Riverside Physio. Company number 00000000.', 'pumpmedya-sites' ), gmdate( 'Y' ) ) ); ?></p>
<!-- /wp:paragraph --><?php if ( pumppress_sites_credit_enabled() ) : // PHP drops the newline after the closing tag, hence the extra blank line. ?>


<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"on-ink"} -->
<p class="has-on-ink-color has-text-color" style="font-size:12px"><?php echo wp_kses_post( pumppress_sites_credit_link() ); ?></p>
<!-- /wp:paragraph --><?php endif; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bloom-callbar","style":{"spacing":{"blockGap":"0","margin":{"top":"0"}}},"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":null}} -->
<div class="wp-block-group bloom-callbar" style="margin-top:0"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","textAlign":"center"}},"backgroundColor":"accent","textColor":"paper","fontFamily":"display"} -->
<p class="has-text-align-center has-paper-color has-accent-background-color has-text-color has-background has-display-font-family" style="font-weight:700"><a href="<?php echo esc_url( pumppress_sites_bloom_phone_href() ); ?>"><?php echo esc_html( sprintf( /* translators: %s: phone number. */ __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_bloom_phone() ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","textAlign":"center"}},"backgroundColor":"contrast","textColor":"paper","fontFamily":"display"} -->
<p class="has-text-align-center has-paper-color has-contrast-background-color has-text-color has-background has-display-font-family" style="font-weight:700"><a href="<?php echo esc_url( pumppress_sites_bloom_url( 'contact' ) ); ?>"><?php esc_html_e( 'Book online', 'pumpmedya-sites' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
