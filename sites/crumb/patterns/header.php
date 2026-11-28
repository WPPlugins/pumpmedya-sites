<?php
/**
 * Title: Little Oven Bakery header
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
<!-- wp:group {"align":"full","style":{"border":{"bottom":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-style:solid;border-bottom-width:1px;padding-top:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--20)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:site-logo {"width":38,"shouldSyncIcon":false} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"2px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:site-title {"level":0,"style":{"typography":{"fontSize":"23px","fontWeight":"700","lineHeight":"1.1"},"elements":{"link":{"color":{"text":"var:preset|color|cocoa"}}}},"textColor":"cocoa","fontFamily":"display"} /-->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"11px","textTransform":"uppercase","letterSpacing":"0.16em","fontWeight":"600","lineHeight":"1.3"}},"textColor":"subtle"} -->
<p class="has-subtle-color has-text-color" style="font-size:11px;font-weight:600;letter-spacing:0.16em;line-height:1.3;text-transform:uppercase"><?php esc_html_e( 'Bristol · est 2016', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
<div class="wp-block-group"><!-- wp:navigation {"ref":{{navigation_ref}},"overlayBackgroundColor":"base","overlayTextColor":"contrast","style":{"spacing":{"blockGap":"22px"}},"layout":{"type":"flex","justifyContent":"right"}} /-->

<!-- wp:buttons {"className":"crumb-header-order"} -->
<div class="wp-block-buttons crumb-header-order"><!-- wp:button {"style":{"spacing":{"padding":{"top":"12px","bottom":"12px","left":"20px","right":"20px"}},"typography":{"fontSize":"16px"}}} -->
<div class="wp-block-button"><a class="wp-block-button__link has-custom-font-size wp-element-button" href="<?php echo esc_url( pumppress_sites_crumb_url( 'order-and-find-us' ) ); ?>" style="padding-top:12px;padding-right:20px;padding-bottom:12px;padding-left:20px;font-size:16px"><?php esc_html_e( 'Order a cake', 'pumpmedya-sites' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
