<?php
/**
 * Title: Ashworth Roofing header
 * Inserter: no
 *
 * Written to the header template part on import. {{navigation_ref}} is
 * replaced with the ID of the site's navigation menu. The logo and the
 * business name are the Site Logo and Site Title blocks: the import sets the
 * starter logo as the site logo, the owner changes both in one place. The
 * brick storm notice sits above the header.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

?>
<!-- wp:group {"className":"ridge-storm","align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"8px","bottom":"8px"}}},"backgroundColor":"accent","textColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group ridge-storm alignfull has-base-color has-accent-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:8px;padding-bottom:8px"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"ridge-flag","layout":{"type":"default"}} -->
<div class="wp-block-group ridge-flag"></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"13px","letterSpacing":"0.1em","lineHeight":"1.4","textTransform":"uppercase"}},"fontFamily":"display"} -->
<p class="has-display-font-family" style="font-size:13px;letter-spacing:0.1em;line-height:1.4;text-transform:uppercase"><?php esc_html_e( 'Storm call-outs: roofs across the S postcodes sheeted and made safe within 24 hours.', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"13px","letterSpacing":"0.1em","lineHeight":"1.4","textTransform":"uppercase"}},"fontFamily":"display"} -->
<p class="has-display-font-family" style="font-size:13px;letter-spacing:0.1em;line-height:1.4;text-transform:uppercase"><a href="<?php echo esc_url( pumppress_sites_ridge_phone_href() ); ?>"><?php echo esc_html( sprintf( /* translators: %s: phone number. */ __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_ridge_phone() ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"border":{"bottom":{"color":"var:preset|color|slate","style":"solid","width":"6px"}},"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="border-bottom-color:var(--wp--preset--color--slate);border-bottom-style:solid;border-bottom-width:6px;margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:site-logo {"width":36,"shouldSyncIcon":false} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"3px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:site-title {"level":0,"style":{"typography":{"fontSize":"25px","fontWeight":"700","letterSpacing":"0.02em","lineHeight":"1","textTransform":"uppercase"},"elements":{"link":{"color":{"text":"var:preset|color|contrast"}}}},"textColor":"contrast","fontFamily":"display"} /-->

<!-- wp:paragraph {"className":"ridge-tagline","style":{"typography":{"fontSize":"11px","fontWeight":"600","letterSpacing":"0.13em","lineHeight":"1.3","textTransform":"uppercase"}},"textColor":"subtle"} -->
<p class="ridge-tagline has-subtle-color has-text-color" style="font-size:11px;font-weight:600;letter-spacing:0.13em;line-height:1.3;text-transform:uppercase"><?php esc_html_e( 'Roofing and scaffolding · Sheffield and South Yorkshire', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
<div class="wp-block-group"><!-- wp:navigation {"ref":{{navigation_ref}},"overlayBackgroundColor":"base","overlayTextColor":"contrast","style":{"spacing":{"blockGap":"26px"}},"layout":{"type":"flex","justifyContent":"right"}} /-->

<!-- wp:buttons {"className":"ridge-header-call"} -->
<div class="wp-block-buttons ridge-header-call"><!-- wp:button {"style":{"spacing":{"padding":{"top":"12px","bottom":"12px","left":"18px","right":"18px"}}}} -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( pumppress_sites_ridge_phone_href() ); ?>" style="padding-top:12px;padding-right:18px;padding-bottom:12px;padding-left:18px"><?php echo esc_html( pumppress_sites_ridge_phone() ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
