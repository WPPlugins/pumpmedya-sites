<?php
/**
 * Title: Kestrel Precision header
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
<!-- wp:group {"align":"full","className":"anvil-header","style":{"border":{"bottom":{"color":"var:preset|color|accent","style":"solid","width":"3px"}},"spacing":{"padding":{"top":"14px","bottom":"14px"}}},"backgroundColor":"gun","textColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull anvil-header has-base-color has-gun-background-color has-text-color has-background" style="border-bottom-color:var(--wp--preset--color--accent);border-bottom-style:solid;border-bottom-width:3px;padding-top:14px;padding-bottom:14px"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:site-logo {"width":30,"shouldSyncIcon":false} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"2px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:site-title {"level":0,"style":{"typography":{"fontSize":"26px","fontWeight":"400","letterSpacing":"0.04em","lineHeight":"1.1","textTransform":"uppercase"},"elements":{"link":{"color":{"text":"var:preset|color|base"}}}},"textColor":"base","fontFamily":"display"} /-->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"11px","textTransform":"uppercase","letterSpacing":"0.14em","fontWeight":"600","lineHeight":"1.3"}},"textColor":"on-gun-soft"} -->
<p class="has-on-gun-soft-color has-text-color" style="font-size:11px;font-weight:600;letter-spacing:0.14em;line-height:1.3;text-transform:uppercase"><?php esc_html_e( 'CNC machining and fabrication', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
<div class="wp-block-group"><!-- wp:navigation {"ref":{{navigation_ref}},"overlayBackgroundColor":"gun","overlayTextColor":"base","style":{"spacing":{"blockGap":"24px"}},"layout":{"type":"flex","justifyContent":"right"}} /-->

<!-- wp:buttons {"className":"anvil-header-quote"} -->
<div class="wp-block-buttons anvil-header-quote"><!-- wp:button {"style":{"spacing":{"padding":{"top":"11px","bottom":"11px","left":"16px","right":"16px"}},"typography":{"fontSize":"13px"}}} -->
<div class="wp-block-button"><a class="wp-block-button__link has-custom-font-size wp-element-button" href="<?php echo esc_url( pumppress_sites_anvil_url( 'request-a-quote' ) ); ?>" style="padding-top:11px;padding-right:16px;padding-bottom:11px;padding-left:16px;font-size:13px"><?php esc_html_e( 'Request a quote', 'pumpmedya-sites' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
