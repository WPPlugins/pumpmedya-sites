<?php
/**
 * Title: Brightside Dental footer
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

$pumppress_sites_molar_link_blocks = array();
foreach ( array_slice( pumppress_sites_molar_treatments(), 0, 6 ) as $pumppress_sites_molar_treatment ) {
	$pumppress_sites_molar_link_blocks[] = "<!-- wp:paragraph -->\n<p><a href=\"" . esc_url( pumppress_sites_molar_url( 'treatments' ) . '#' . $pumppress_sites_molar_treatment['slug'] ) . '">' . esc_html( $pumppress_sites_molar_treatment['title'] ) . "</a></p>\n<!-- /wp:paragraph -->";
}

$pumppress_sites_molar_hour_blocks = array();
foreach ( pumppress_sites_molar_hours() as $pumppress_sites_molar_hour ) {
	$pumppress_sites_molar_hour_blocks[] = "<!-- wp:paragraph -->\n<p>" . esc_html( $pumppress_sites_molar_hour[0] . ': ' . $pumppress_sites_molar_hour[1] ) . "</p>\n<!-- /wp:paragraph -->";
}

$pumppress_sites_molar_head = static function ( $text ) {
	return '<!-- wp:paragraph {"style":{"typography":{"fontSize":"15px","fontWeight":"700"}},"textColor":"base"} -->' . "\n"
		. '<p class="has-base-color has-text-color" style="font-size:15px;font-weight:700">' . esc_html( $text ) . "</p>\n<!-- /wp:paragraph -->";
};

?>
<!-- wp:group {"align":"full","className":"molar-footer","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"48px","bottom":"44px"}}},"backgroundColor":"contrast","textColor":"on-ink-soft","fontSize":"small","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull molar-footer has-on-ink-soft-color has-contrast-background-color has-text-color has-background has-small-font-size" style="margin-top:0;padding-top:48px;padding-bottom:44px"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"32px","left":"32px"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"42%"} -->
<div class="wp-block-column" style="flex-basis:42%"><?php echo wp_kses_post( $pumppress_sites_molar_head( __( 'Brightside Dental', 'pumpmedya-sites' ) ) ); ?>


<!-- wp:paragraph -->
<p><?php esc_html_e( 'Dentistry, orthodontics and implants in Leeds since 2012. Private practice, published prices, finance on treatments over £500.', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( pumppress_sites_molar_address() ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( implode( ' · ', pumppress_sites_molar_badges() ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"29%"} -->
<div class="wp-block-column" style="flex-basis:29%"><?php echo wp_kses_post( $pumppress_sites_molar_head( __( 'Treatments', 'pumpmedya-sites' ) ) ); ?>


<!-- wp:group {"style":{"spacing":{"blockGap":"7px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><?php echo wp_kses_post( implode( "\n\n", $pumppress_sites_molar_link_blocks ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"29%"} -->
<div class="wp-block-column" style="flex-basis:29%"><?php echo wp_kses_post( $pumppress_sites_molar_head( __( 'Appointments', 'pumpmedya-sites' ) ) ); ?>


<!-- wp:group {"style":{"spacing":{"blockGap":"7px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><a href="<?php echo esc_url( pumppress_sites_molar_phone_href() ); ?>"><?php echo esc_html( pumppress_sites_molar_phone() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Emergencies:', 'pumpmedya-sites' ); ?> <a href="<?php echo esc_url( pumppress_sites_molar_emergency_href() ); ?>"><?php echo esc_html( pumppress_sites_molar_emergency() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="mailto:<?php echo esc_attr( pumppress_sites_molar_email() ); ?>"><?php echo esc_html( pumppress_sites_molar_email() ); ?></a></p>
<!-- /wp:paragraph -->

<?php echo wp_kses_post( implode( "\n\n", $pumppress_sites_molar_hour_blocks ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","style":{"border":{"top":{"color":"#ffffff1f","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"var:preset|spacing|50"},"padding":{"top":"16px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="border-top-color:#ffffff1f;border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--50);padding-top:16px"><!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"on-ink-faint"} -->
<p class="has-on-ink-faint-color has-text-color" style="font-size:12px"><?php echo esc_html( sprintf( /* translators: %s: year. */ __( 'Fictional demo business for a PumpPress starter site. © %s Brightside Dental.', 'pumpmedya-sites' ), gmdate( 'Y' ) ) ); ?></p>
<!-- /wp:paragraph --><?php if ( pumppress_sites_credit_enabled() ) : // PHP drops the newline after the closing tag, hence the extra blank line. ?>


<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"on-ink-faint"} -->
<p class="has-on-ink-faint-color has-text-color" style="font-size:12px"><?php echo wp_kses_post( pumppress_sites_credit_link() ); ?></p>
<!-- /wp:paragraph --><?php endif; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"molar-callbar","style":{"spacing":{"blockGap":"0","margin":{"top":"0"}}},"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":null}} -->
<div class="wp-block-group molar-callbar" style="margin-top:0"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","textAlign":"center"}},"backgroundColor":"contrast","textColor":"base","fontFamily":"display"} -->
<p class="has-text-align-center has-base-color has-contrast-background-color has-text-color has-background has-display-font-family" style="font-weight:700"><a href="<?php echo esc_url( pumppress_sites_molar_phone_href() ); ?>"><?php echo esc_html( sprintf( /* translators: %s: phone number. */ __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_molar_phone() ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","textAlign":"center"}},"backgroundColor":"accent","textColor":"base","fontFamily":"display"} -->
<p class="has-text-align-center has-base-color has-accent-background-color has-text-color has-background has-display-font-family" style="font-weight:700"><a href="<?php echo esc_url( pumppress_sites_molar_url( 'contact' ) ); ?>"><?php esc_html_e( 'Book online', 'pumpmedya-sites' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
