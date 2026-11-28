<?php
/**
 * Title: Radley Heating header
 * Inserter: no
 *
 * Written to the header template part on import. {{navigation_ref}} is
 * replaced with the ID of the site's navigation menu. The logo and the
 * business name are the Site Logo and Site Title blocks: the import sets the
 * starter logo as the site logo, the owner changes both in one place.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"6px","bottom":"6px"}}},"backgroundColor":"accent","textColor":"navy","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-navy-color has-accent-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:6px;padding-bottom:6px"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":"22px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"spanner-dot","layout":{"type":"default"}} -->
<div class="wp-block-group spanner-dot"></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"13px","fontWeight":"700","letterSpacing":"0.04em","lineHeight":"1.5"}}} -->
<p style="font-size:13px;font-weight:700;letter-spacing:0.04em;line-height:1.5"><?php esc_html_e( 'Engineers on call, 24 hours', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"13px","fontWeight":"700","letterSpacing":"0.04em","lineHeight":"1.5"}}} -->
<p style="font-size:13px;font-weight:700;letter-spacing:0.04em;line-height:1.5"><?php echo esc_html( sprintf( /* translators: %s: Gas Safe registration number. */ __( 'Gas Safe %s', 'pumpmedya-sites' ), pumppress_sites_spanner_gas_safe() ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"spanner-util-area","style":{"typography":{"fontSize":"13px","fontWeight":"700","letterSpacing":"0.04em","lineHeight":"1.5"}}} -->
<p class="spanner-util-area" style="font-size:13px;font-weight:700;letter-spacing:0.04em;line-height:1.5"><?php esc_html_e( 'Croydon and South London', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"border":{"bottom":{"color":"var:preset|color|accent","style":"solid","width":"3px"}},"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"}}},"backgroundColor":"navy","textColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-color has-navy-background-color has-text-color has-background" style="border-bottom-color:var(--wp--preset--color--accent);border-bottom-style:solid;border-bottom-width:3px;margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:site-logo {"width":34,"shouldSyncIcon":false} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"3px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:site-title {"level":0,"style":{"typography":{"fontSize":"25px","fontWeight":"400","letterSpacing":"-0.01em","lineHeight":"1.1"},"elements":{"link":{"color":{"text":"var:preset|color|base"}}}},"textColor":"base","fontFamily":"display"} /-->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"11px","textTransform":"uppercase","letterSpacing":"0.14em","fontWeight":"600","lineHeight":"1.3"}},"textColor":"on-navy-soft"} -->
<p class="has-on-navy-soft-color has-text-color" style="font-size:11px;font-weight:600;letter-spacing:0.14em;line-height:1.3;text-transform:uppercase"><?php esc_html_e( 'Plumbers and heating engineers', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
<div class="wp-block-group"><!-- wp:navigation {"ref":{{navigation_ref}},"overlayBackgroundColor":"navy","overlayTextColor":"base","style":{"spacing":{"blockGap":"26px"}},"layout":{"type":"flex","justifyContent":"right"}} /-->

<!-- wp:buttons {"className":"spanner-header-call"} -->
<div class="wp-block-buttons spanner-header-call"><!-- wp:button {"style":{"spacing":{"padding":{"top":"13px","bottom":"13px","left":"20px","right":"20px"}}}} -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( pumppress_sites_spanner_phone_href() ); ?>" style="padding-top:13px;padding-right:20px;padding-bottom:13px;padding-left:20px"><?php echo esc_html( pumppress_sites_spanner_phone() ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
