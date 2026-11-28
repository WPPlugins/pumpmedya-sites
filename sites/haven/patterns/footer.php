<?php
/**
 * Title: Haven footer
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

$pumppress_sites_haven_link_blocks = array();
foreach ( pumppress_sites_haven_services() as $pumppress_sites_haven_service ) {
	$pumppress_sites_haven_link_blocks[] = "<!-- wp:paragraph -->\n<p><a href=\"" . esc_url( pumppress_sites_haven_url( 'our-care' ) . '#' . $pumppress_sites_haven_service['slug'] ) . '">' . esc_html( $pumppress_sites_haven_service['title'] ) . "</a></p>\n<!-- /wp:paragraph -->";
}

$pumppress_sites_haven_registrations = array(
	__( 'CQC rated Good, March 2026', 'pumpmedya-sites' ),
	__( 'CQC provider ID 1-101234567', 'pumpmedya-sites' ),
	__( 'Gloucestershire County Council approved provider', 'pumpmedya-sites' ),
	__( 'Homecare Association member', 'pumpmedya-sites' ),
);

$pumppress_sites_haven_registration_blocks = array();
foreach ( $pumppress_sites_haven_registrations as $pumppress_sites_haven_registration ) {
	$pumppress_sites_haven_registration_blocks[] = "<!-- wp:paragraph -->\n<p>" . esc_html( $pumppress_sites_haven_registration ) . "</p>\n<!-- /wp:paragraph -->";
}

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"52px","bottom":"44px"}}},"backgroundColor":"navy","textColor":"on-navy-soft","fontSize":"small","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-on-navy-soft-color has-navy-background-color has-text-color has-background has-small-font-size" style="margin-top:0;padding-top:52px;padding-bottom:44px"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"38px","left":"38px"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"42%"} -->
<div class="wp-block-column" style="flex-basis:42%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"19px","fontWeight":"500"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-size:19px;font-weight:500"><?php esc_html_e( 'Willow Grove Care', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Residential, nursing and care at home across Cheltenham and Gloucestershire. A 46 bed home on Prestbury Road, family owned since 1998, with a home care team covering the town.', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Willow Grove House, Prestbury Road, Cheltenham GL52 3AB', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"28%"} -->
<div class="wp-block-column" style="flex-basis:28%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"19px","fontWeight":"500"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-size:19px;font-weight:500"><?php esc_html_e( 'Our care', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"7px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><?php echo wp_kses_post( implode( "\n\n", $pumppress_sites_haven_link_blocks ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"30%"} -->
<div class="wp-block-column" style="flex-basis:30%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"19px","fontWeight":"500"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-size:19px;font-weight:500"><?php esc_html_e( 'Talk to us', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"7px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><a href="<?php echo esc_url( pumppress_sites_haven_phone_href() ); ?>"><?php echo esc_html( pumppress_sites_haven_phone() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="mailto:<?php echo esc_attr( pumppress_sites_haven_email() ); ?>"><?php echo esc_html( pumppress_sites_haven_email() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Enquiries Mon to Fri 8:30 to 18:00, Sat 9:00 to 15:00. Visitors welcome any day, 9:00 to 20:00.', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"19px","fontWeight":"500"},"spacing":{"margin":{"top":"20px"}}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="margin-top:20px;font-size:19px;font-weight:500"><?php esc_html_e( 'Regulated care', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"7px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><?php echo wp_kses_post( implode( "\n\n", $pumppress_sites_haven_registration_blocks ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","style":{"border":{"top":{"color":"#ffffff29","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"var:preset|spacing|50"},"padding":{"top":"18px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="border-top-color:#ffffff29;border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--50);padding-top:18px"><!-- wp:paragraph {"style":{"typography":{"fontSize":"13px"}},"textColor":"on-navy-faint"} -->
<p class="has-on-navy-faint-color has-text-color" style="font-size:13px"><?php echo esc_html( sprintf( /* translators: %s: year. */ __( 'Fictional demo business for a PumpPress starter site. © %s Willow Grove Care. Company number 00000000.', 'pumpmedya-sites' ), gmdate( 'Y' ) ) ); ?></p>
<!-- /wp:paragraph --><?php if ( pumppress_sites_credit_enabled() ) : // PHP drops the newline after the closing tag, hence the extra blank line. ?>


<!-- wp:paragraph {"style":{"typography":{"fontSize":"13px"}},"textColor":"on-navy-faint"} -->
<p class="has-on-navy-faint-color has-text-color" style="font-size:13px"><?php echo wp_kses_post( pumppress_sites_credit_link() ); ?></p>
<!-- /wp:paragraph --><?php endif; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"haven-callbar","style":{"spacing":{"blockGap":"0","margin":{"top":"0"}}},"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":null}} -->
<div class="wp-block-group haven-callbar" style="margin-top:0"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","textAlign":"center"}},"backgroundColor":"navy","textColor":"base"} -->
<p class="has-text-align-center has-base-color has-navy-background-color has-text-color has-background" style="font-weight:700"><a href="<?php echo esc_url( pumppress_sites_haven_phone_href() ); ?>"><?php esc_html_e( 'Call the home', 'pumpmedya-sites' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","textAlign":"center"}},"backgroundColor":"accent","textColor":"on-gold"} -->
<p class="has-text-align-center has-on-gold-color has-accent-background-color has-text-color has-background" style="font-weight:700"><a href="<?php echo esc_url( pumppress_sites_haven_url( 'contact' ) ); ?>"><?php esc_html_e( 'Arrange a visit', 'pumpmedya-sites' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
