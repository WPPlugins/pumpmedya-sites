<?php
/**
 * Title: Belgrave Executive Cars footer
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

$pumppress_sites_chauffeur_journey_links = array(
	array( __( 'Airport transfers', 'pumpmedya-sites' ), pumppress_sites_chauffeur_url( 'journeys' ) . '#airport' ),
	array( __( 'Hourly hire and roadshows', 'pumpmedya-sites' ), pumppress_sites_chauffeur_url( 'journeys' ) . '#hourly' ),
	array( __( 'Corporate accounts', 'pumpmedya-sites' ), pumppress_sites_chauffeur_url( 'journeys' ) . '#corporate' ),
	array( __( 'Events and race days', 'pumpmedya-sites' ), pumppress_sites_chauffeur_url( 'journeys' ) . '#events' ),
	array( __( 'Weddings', 'pumpmedya-sites' ), pumppress_sites_chauffeur_url( 'journeys' ) . '#weddings' ),
);

$pumppress_sites_chauffeur_link_blocks = array();
foreach ( $pumppress_sites_chauffeur_journey_links as $pumppress_sites_chauffeur_link ) {
	$pumppress_sites_chauffeur_link_blocks[] = "<!-- wp:paragraph -->\n<p><a href=\"" . esc_url( $pumppress_sites_chauffeur_link[1] ) . '">' . esc_html( $pumppress_sites_chauffeur_link[0] ) . "</a></p>\n<!-- /wp:paragraph -->";
}

$pumppress_sites_chauffeur_tags = array();
foreach ( pumppress_sites_chauffeur_registrations() as $pumppress_sites_chauffeur_registration ) {
	$pumppress_sites_chauffeur_tags[] = '<!-- wp:group {"style":{"border":{"color":"var:preset|color|line","style":"solid","width":"1px"},"spacing":{"padding":{"top":"8px","right":"14px","bottom":"8px","left":"14px"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group has-border-color" style="border-color:var(--wp--preset--color--line);border-style:solid;border-width:1px;padding-top:8px;padding-right:14px;padding-bottom:8px;padding-left:14px"><!-- wp:paragraph {"style":{"typography":{"fontSize":"11px","textTransform":"uppercase","letterSpacing":"0.16em","lineHeight":"1.4"}},"textColor":"subtle"} -->' . "\n"
		. '<p class="has-subtle-color has-text-color" style="font-size:11px;letter-spacing:0.16em;line-height:1.4;text-transform:uppercase">' . pumppress_sites_text( $pumppress_sites_chauffeur_registration ) . "</p>\n<!-- /wp:paragraph --></div>\n<!-- /wp:group -->";
}

?>
<!-- wp:group {"align":"full","style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"0"},"padding":{"top":"52px","bottom":"44px"}}},"backgroundColor":"deep","textColor":"subtle","fontSize":"small","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-subtle-color has-deep-background-color has-text-color has-background has-small-font-size" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;margin-top:0;padding-top:52px;padding-bottom:44px"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"30px","left":"40px"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"44%"} -->
<div class="wp-block-column" style="flex-basis:44%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"20px","fontWeight":"400"}},"textColor":"contrast","fontFamily":"display"} -->
<p class="has-contrast-color has-text-color has-display-font-family" style="font-size:20px;font-weight:400"><?php esc_html_e( 'Belgrave Executive Cars', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Executive cars and airport transfers across Heathrow and central London since 2006. Employed drivers, fixed prices, a duty office that answers.', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Suite 12, Bath Road Business Centre, Longford, West Drayton UB7 0EB', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"28%"} -->
<div class="wp-block-column" style="flex-basis:28%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"20px","fontWeight":"400"}},"textColor":"contrast","fontFamily":"display"} -->
<p class="has-contrast-color has-text-color has-display-font-family" style="font-size:20px;font-weight:400"><?php esc_html_e( 'Journeys', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><?php echo implode( "\n\n", $pumppress_sites_chauffeur_link_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"28%"} -->
<div class="wp-block-column" style="flex-basis:28%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"20px","fontWeight":"400"}},"textColor":"contrast","fontFamily":"display"} -->
<p class="has-contrast-color has-text-color has-display-font-family" style="font-size:20px;font-weight:400"><?php esc_html_e( 'Booking', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><a href="<?php echo esc_url( pumppress_sites_chauffeur_phone_href() ); ?>"><?php echo esc_html( pumppress_sites_chauffeur_phone() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="mailto:bookings@belgraveexec.example">bookings@belgraveexec.example</a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Duty office staffed 24 hours, every day of the year', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( pumppress_sites_chauffeur_url( 'fleet' ) ); ?>"><?php esc_html_e( 'The fleet', 'pumpmedya-sites' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"40px"},"padding":{"top":"24px"},"blockGap":"10px"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group alignwide" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;margin-top:40px;padding-top:24px"><?php echo implode( "\n\n", $pumppress_sites_chauffeur_tags ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"top":"30px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="margin-top:30px"><!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"subtle"} -->
<p class="has-subtle-color has-text-color" style="font-size:12px"><?php echo esc_html( sprintf( /* translators: %s: year. */ __( 'Fictional demo business for a PumpPress starter site. © %s Belgrave Executive Cars. Company number 00000000.', 'pumpmedya-sites' ), gmdate( 'Y' ) ) ); ?></p>
<!-- /wp:paragraph --><?php if ( pumppress_sites_credit_enabled() ) : // PHP drops the newline after the closing tag, hence the extra blank line. ?>


<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px"}},"textColor":"subtle"} -->
<p class="has-subtle-color has-text-color" style="font-size:12px"><?php echo pumppress_sites_credit_link(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by the helper. ?></p>
<!-- /wp:paragraph --><?php endif; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"chauffeur-callbar","style":{"spacing":{"blockGap":"0","margin":{"top":"0"}}},"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":null}} -->
<div class="wp-block-group chauffeur-callbar" style="margin-top:0"><!-- wp:paragraph {"style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.18em","textAlign":"center"}},"backgroundColor":"accent","textColor":"on-accent","fontSize":"x-small"} -->
<p class="has-text-align-center has-on-accent-color has-accent-background-color has-text-color has-background has-x-small-font-size" style="letter-spacing:0.18em;text-transform:uppercase"><a href="<?php echo esc_url( pumppress_sites_chauffeur_phone_href() ); ?>"><?php esc_html_e( 'Call the duty office', 'pumpmedya-sites' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.18em","textAlign":"center"}},"backgroundColor":"deep","textColor":"contrast","fontSize":"x-small"} -->
<p class="has-text-align-center has-contrast-color has-deep-background-color has-text-color has-background has-x-small-font-size" style="letter-spacing:0.18em;text-transform:uppercase"><a href="<?php echo esc_url( pumppress_sites_chauffeur_whatsapp() ); ?>"><?php esc_html_e( 'WhatsApp', 'pumpmedya-sites' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
