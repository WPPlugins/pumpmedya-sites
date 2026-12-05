<?php
/**
 * Title: Tyne Fabrications header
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
<!-- wp:group {"align":"full","className":"weld-header","style":{"border":{"bottom":{"color":"var:preset|color|accent","style":"solid","width":"3px"}},"spacing":{"padding":{"top":"14px","bottom":"14px"}}},"backgroundColor":"black","textColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull weld-header has-base-color has-black-background-color has-text-color has-background" style="border-bottom-color:var(--wp--preset--color--accent);border-bottom-style:solid;border-bottom-width:3px;padding-top:14px;padding-bottom:14px"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:site-logo {"width":32,"shouldSyncIcon":false} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"3px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:site-title {"level":0,"style":{"typography":{"fontSize":"27px","fontWeight":"400","letterSpacing":"0.05em","lineHeight":"1","textTransform":"uppercase"},"elements":{"link":{"color":{"text":"var:preset|color|base"}}}},"textColor":"base","fontFamily":"display"} /-->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"10px","textTransform":"uppercase","letterSpacing":"0.16em","fontWeight":"500","lineHeight":"1.2"}},"textColor":"on-black-soft"} -->
<p class="has-on-black-soft-color has-text-color" style="font-size:10px;font-weight:500;letter-spacing:0.16em;line-height:1.2;text-transform:uppercase"><?php esc_html_e( 'EN 1090-2 EXC3 · est 1986', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
<div class="wp-block-group"><!-- wp:navigation {"ref":{{navigation_ref}},"overlayBackgroundColor":"black-deep","overlayTextColor":"base","style":{"spacing":{"blockGap":"26px"}},"layout":{"type":"flex","justifyContent":"right"}} /-->

<!-- wp:buttons {"className":"weld-header-send"} -->
<div class="wp-block-buttons weld-header-send"><!-- wp:button {"style":{"spacing":{"padding":{"top":"11px","bottom":"11px","left":"18px","right":"18px"}},"typography":{"fontSize":"18px"}}} -->
<div class="wp-block-button"><a class="wp-block-button__link has-custom-font-size wp-element-button" href="<?php echo esc_url( pumppress_sites_weld_url( 'contact' ) ); ?>" style="padding-top:11px;padding-right:18px;padding-bottom:11px;padding-left:18px;font-size:18px"><?php esc_html_e( 'Send drawings', 'pumpmedya-sites' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
