<?php
/**
 * Title: Showroom footer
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

$pumppress_sites_showroom_hours = array(
	array( __( 'Mon to Fri', 'pumpmedya-sites' ), __( '9:00 to 18:00', 'pumpmedya-sites' ) ),
	array( __( 'Saturday', 'pumpmedya-sites' ), __( '9:00 to 17:00', 'pumpmedya-sites' ) ),
	array( __( 'Sunday', 'pumpmedya-sites' ), __( '10:30 to 16:00', 'pumpmedya-sites' ) ),
);

$pumppress_sites_showroom_hour_blocks = array();
foreach ( $pumppress_sites_showroom_hours as $pumppress_sites_showroom_hour ) {
	$pumppress_sites_showroom_hour_blocks[] = "<!-- wp:paragraph -->\n<p>" . esc_html( $pumppress_sites_showroom_hour[0] . ': ' . $pumppress_sites_showroom_hour[1] ) . "</p>\n<!-- /wp:paragraph -->";
}

$pumppress_sites_showroom_label = '<!-- wp:paragraph {"style":{"typography":{"fontSize":"22px","fontWeight":"800","textTransform":"uppercase","lineHeight":"1.1"}},"textColor":"contrast","fontFamily":"display"} -->' . "\n"
	. '<p class="has-contrast-color has-text-color has-display-font-family" style="font-size:22px;font-weight:800;line-height:1.1;text-transform:uppercase">%s</p>' . "\n<!-- /wp:paragraph -->";

?>
<!-- wp:group {"align":"full","style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"0"},"padding":{"top":"48px","bottom":"52px"}}},"backgroundColor":"deep","textColor":"muted","fontSize":"small","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-muted-color has-deep-background-color has-text-color has-background has-small-font-size" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;margin-top:0;padding-top:48px;padding-bottom:52px"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"32px","left":"32px"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"43%"} -->
<div class="wp-block-column" style="flex-basis:43%"><?php echo wp_kses_post( sprintf( $pumppress_sites_showroom_label, esc_html__( 'Kirkstall Motor Company', 'pumpmedya-sites' ) ) ); ?>

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Independent used car dealer in Kirkstall, Leeds, family run since 1998. Around 52 cars in stock, all inspected and history checked.', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Unit 4, Abbey Road Trading Estate, Kirkstall, Leeds LS5 3RP', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"28.5%"} -->
<div class="wp-block-column" style="flex-basis:28.5%"><?php echo wp_kses_post( sprintf( $pumppress_sites_showroom_label, esc_html__( 'Opening hours', 'pumpmedya-sites' ) ) ); ?>

<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><?php echo wp_kses_post( implode( "\n\n", $pumppress_sites_showroom_hour_blocks ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"28.5%"} -->
<div class="wp-block-column" style="flex-basis:28.5%"><?php echo wp_kses_post( sprintf( $pumppress_sites_showroom_label, esc_html__( 'Talk to us', 'pumpmedya-sites' ) ) ); ?>

<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><a href="<?php echo esc_url( pumppress_sites_showroom_phone_href() ); ?>"><?php echo esc_html( pumppress_sites_showroom_phone() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( pumppress_sites_showroom_whatsapp() ); ?>" target="_blank" rel="noreferrer noopener"><?php esc_html_e( 'WhatsApp', 'pumpmedya-sites' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="mailto:<?php echo esc_attr( pumppress_sites_showroom_email() ); ?>"><?php echo esc_html( pumppress_sites_showroom_email() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( pumppress_sites_showroom_url( 'stock' ) ); ?>"><?php esc_html_e( 'View all stock', 'pumpmedya-sites' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"var:preset|spacing|50"},"padding":{"top":"16px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--50);padding-top:16px"><!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"subtle"} -->
<p class="has-subtle-color has-text-color" style="font-size:12px"><?php echo esc_html( sprintf( /* translators: %s: year. */ __( 'Fictional demo business for a PumpPress starter site. © %s Kirkstall Motor Company. Finance figures are illustrative: 10%% deposit, 48 months, 9.9%% APR representative. Authorised and regulated by the FCA (fictional).', 'pumpmedya-sites' ), gmdate( 'Y' ) ) ); ?></p>
<!-- /wp:paragraph --><?php if ( pumppress_sites_credit_enabled() ) : // PHP drops the newline after the closing tag, hence the extra blank line. ?>


<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"subtle"} -->
<p class="has-subtle-color has-text-color" style="font-size:12px"><?php echo wp_kses_post( pumppress_sites_credit_link() ); ?></p>
<!-- /wp:paragraph --><?php endif; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
