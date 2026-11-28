<?php
/**
 * Title: Lease footer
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

$pumppress_sites_lease_services = pumppress_sites_lease_url( 'services' );
$pumppress_sites_lease_contact  = pumppress_sites_lease_url( 'contact' );

$pumppress_sites_lease_columns = array(
	array(
		'width' => '20%',
		'title' => __( 'Landlords', 'pumpmedya-sites' ),
		'links' => array(
			array( __( 'Fees and what is included', 'pumpmedya-sites' ), $pumppress_sites_lease_services . '#fees' ),
			array( __( 'Compare the three services', 'pumpmedya-sites' ), $pumppress_sites_lease_services . '#compare' ),
			array( __( 'Compliance checklist', 'pumpmedya-sites' ), $pumppress_sites_lease_services . '#compliance' ),
			array( __( 'Book a rental valuation', 'pumpmedya-sites' ), $pumppress_sites_lease_contact ),
		),
	),
	array(
		'width' => '20%',
		'title' => __( 'Tenants', 'pumpmedya-sites' ),
		'links' => array(
			array( __( 'Homes to let', 'pumpmedya-sites' ), pumppress_sites_lease_url( 'to-let' ) ),
			array( __( 'What you will pay', 'pumpmedya-sites' ), $pumppress_sites_lease_services . '#tenants' ),
			array( __( 'How to apply', 'pumpmedya-sites' ), $pumppress_sites_lease_services . '#applying' ),
			array( __( 'Report a repair', 'pumpmedya-sites' ), $pumppress_sites_lease_contact . '#repairs' ),
		),
	),
);

$pumppress_sites_lease_column_blocks = array();
foreach ( $pumppress_sites_lease_columns as $pumppress_sites_lease_column ) {
	$pumppress_sites_lease_links = array();
	foreach ( $pumppress_sites_lease_column['links'] as $pumppress_sites_lease_link ) {
		$pumppress_sites_lease_links[] = "<!-- wp:paragraph -->\n<p><a href=\"" . esc_url( $pumppress_sites_lease_link[1] ) . '">' . esc_html( $pumppress_sites_lease_link[0] ) . "</a></p>\n<!-- /wp:paragraph -->";
	}
	$pumppress_sites_lease_column_blocks[] = '<!-- wp:column {"width":"' . $pumppress_sites_lease_column['width'] . '"} -->' . "\n"
		. '<div class="wp-block-column" style="flex-basis:' . $pumppress_sites_lease_column['width'] . '">'
		. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"17px","fontWeight":"600"}},"textColor":"base","fontFamily":"display"} -->' . "\n"
		. '<p class="has-base-color has-text-color has-display-font-family" style="font-size:17px;font-weight:600">' . esc_html( $pumppress_sites_lease_column['title'] ) . "</p>\n<!-- /wp:paragraph -->\n\n"
		. '<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","orientation":"vertical"}} -->' . "\n"
		. '<div class="wp-block-group">' . implode( "\n\n", $pumppress_sites_lease_links ) . "</div>\n<!-- /wp:group --></div>\n<!-- /wp:column -->";
}

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"46px","bottom":"46px"}}},"backgroundColor":"contrast","textColor":"on-ink-soft","fontSize":"small","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-on-ink-soft-color has-contrast-background-color has-text-color has-background has-small-font-size" style="margin-top:0;padding-top:46px;padding-bottom:46px"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"32px","left":"32px"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"36%"} -->
<div class="wp-block-column" style="flex-basis:36%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"17px","fontWeight":"600"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-size:17px;font-weight:600"><?php esc_html_e( 'Harbourside Lettings', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Independent lettings and property management across Plymouth and the South Hams. One office, 412 managed homes, fees published in full.', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"subtle"} -->
<p class="has-subtle-color has-text-color"><?php esc_html_e( '18 Durnford Street, Stonehouse, Plymouth PL1 3QL', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<?php echo wp_kses_post( implode( "\n\n", $pumppress_sites_lease_column_blocks ) ); ?>


<!-- wp:column {"width":"24%"} -->
<div class="wp-block-column" style="flex-basis:24%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"17px","fontWeight":"600"}},"textColor":"base","fontFamily":"display"} -->
<p class="has-base-color has-text-color has-display-font-family" style="font-size:17px;font-weight:600"><?php esc_html_e( 'Office', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><a href="<?php echo esc_url( pumppress_sites_lease_phone_href() ); ?>"><?php echo esc_html( pumppress_sites_lease_phone() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="mailto:<?php echo esc_attr( pumppress_sites_lease_email() ); ?>"><?php echo esc_html( pumppress_sites_lease_email() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( sprintf( /* translators: %s: repairs phone number. */ __( 'Repairs line %s', 'pumpmedya-sites' ), pumppress_sites_lease_repairs_phone() ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Monday to Friday 9:00 to 17:30', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<?php echo wp_kses_post( pumppress_sites_lease_chips( pumppress_sites_lease_memberships(), 'ink', '50', 'wide' ) ); ?>


<!-- wp:group {"align":"wide","style":{"border":{"top":{"color":"#ffffff24","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"var:preset|spacing|50"},"padding":{"top":"16px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="border-top-color:#ffffff24;border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--50);padding-top:16px"><!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"subtle"} -->
<p class="has-subtle-color has-text-color" style="font-size:12px"><?php echo esc_html( sprintf( /* translators: %s: year. */ __( 'Fictional demo business for a PumpPress starter site. © %s Harbourside Lettings. Company number 00000000.', 'pumpmedya-sites' ), gmdate( 'Y' ) ) ); ?></p>
<!-- /wp:paragraph --><?php if ( pumppress_sites_credit_enabled() ) : // PHP drops the newline after the closing tag, hence the extra blank line. ?>


<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"subtle"} -->
<p class="has-subtle-color has-text-color" style="font-size:12px"><?php echo wp_kses_post( pumppress_sites_credit_link() ); ?></p>
<!-- /wp:paragraph --><?php endif; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"lease-callbar","style":{"spacing":{"blockGap":"0","margin":{"top":"0"}}},"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":null}} -->
<div class="wp-block-group lease-callbar" style="margin-top:0"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"600","textAlign":"center"}},"backgroundColor":"accent","textColor":"base","fontFamily":"display"} -->
<p class="has-text-align-center has-base-color has-accent-background-color has-text-color has-background has-display-font-family" style="font-weight:600"><a href="<?php echo esc_url( pumppress_sites_lease_phone_href() ); ?>"><?php esc_html_e( 'Call the office', 'pumpmedya-sites' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600","textAlign":"center"}},"backgroundColor":"contrast","textColor":"base","fontFamily":"display"} -->
<p class="has-text-align-center has-base-color has-contrast-background-color has-text-color has-background has-display-font-family" style="font-weight:600"><a href="<?php echo esc_url( pumppress_sites_lease_url( 'contact' ) . '#repairs' ); ?>"><?php esc_html_e( 'Report a repair', 'pumpmedya-sites' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
