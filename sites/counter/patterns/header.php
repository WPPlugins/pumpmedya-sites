<?php
/**
 * Title: Marmara Bakery header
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
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"8px","bottom":"8px"}}},"backgroundColor":"olive","textColor":"base","fontSize":"small","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-color has-olive-background-color has-text-color has-background has-small-font-size" style="margin-top:0;margin-bottom:0;padding-top:8px;padding-bottom:8px"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"counter-open-text","style":{"typography":{"fontWeight":"700"}}} -->
<p class="counter-open-text" style="font-weight:700"><?php esc_html_e( 'Open now until 20:00 · fresh simit out at 8, 11, 2 and 5', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}}} -->
<p style="font-weight:700"><a href="<?php echo esc_url( pumppress_sites_counter_whatsapp() ); ?>"><?php esc_html_e( 'Pre-order on WhatsApp', 'pumpmedya-sites' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"border":{"bottom":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-style:solid;border-bottom-width:1px;margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:site-logo {"width":38,"shouldSyncIcon":false} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"0px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:site-title {"level":0,"style":{"typography":{"fontSize":"28px","fontWeight":"400","letterSpacing":"0","lineHeight":"1.1"},"elements":{"link":{"color":{"text":"var:preset|color|contrast"}}}},"textColor":"contrast","fontFamily":"display"} /-->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"11px","textTransform":"uppercase","letterSpacing":"0.14em","fontWeight":"800","lineHeight":"1.3"}},"textColor":"subtle"} -->
<p class="has-subtle-color has-text-color" style="font-size:11px;font-weight:800;letter-spacing:0.14em;line-height:1.3;text-transform:uppercase"><?php esc_html_e( 'Bakery and kitchen · Enfield', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
<div class="wp-block-group"><!-- wp:navigation {"ref":{{navigation_ref}},"overlayBackgroundColor":"base","overlayTextColor":"contrast","style":{"spacing":{"blockGap":"26px"}},"layout":{"type":"flex","justifyContent":"right"}} /-->

<!-- wp:buttons {"className":"counter-header-order"} -->
<div class="wp-block-buttons counter-header-order"><!-- wp:button {"style":{"spacing":{"padding":{"top":"11px","bottom":"11px","left":"18px","right":"18px"}},"typography":{"fontSize":"15px"}}} -->
<div class="wp-block-button"><a class="wp-block-button__link has-custom-font-size wp-element-button" href="<?php echo esc_url( pumppress_sites_counter_whatsapp() ); ?>" style="padding-top:11px;padding-right:18px;padding-bottom:11px;padding-left:18px;font-size:15px"><?php esc_html_e( 'Order', 'pumpmedya-sites' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
