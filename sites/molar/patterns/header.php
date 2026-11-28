<?php
/**
 * Title: Brightside Dental header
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
<!-- wp:group {"align":"full","style":{"border":{"bottom":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-style:solid;border-bottom-width:1px;padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":"11px"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:site-logo {"width":34,"shouldSyncIcon":false} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"0px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:site-title {"level":0,"style":{"typography":{"fontSize":"21px","fontWeight":"800","letterSpacing":"-0.03em","lineHeight":"1.2"},"elements":{"link":{"color":{"text":"var:preset|color|contrast"}}}},"textColor":"contrast","fontFamily":"display"} /-->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"11px","textTransform":"uppercase","letterSpacing":"0.12em","fontWeight":"500","lineHeight":"1.3"}},"textColor":"subtle"} -->
<p class="has-subtle-color has-text-color" style="font-size:11px;font-weight:500;letter-spacing:0.12em;line-height:1.3;text-transform:uppercase"><?php esc_html_e( 'Headingley, Leeds', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
<div class="wp-block-group"><!-- wp:navigation {"ref":{{navigation_ref}},"overlayBackgroundColor":"base","overlayTextColor":"contrast","style":{"spacing":{"blockGap":"24px"}},"layout":{"type":"flex","justifyContent":"right"}} /-->

<!-- wp:paragraph {"className":"molar-header-tel","style":{"typography":{"fontWeight":"700"}},"fontSize":"small"} -->
<p class="molar-header-tel has-small-font-size" style="font-weight:700"><a href="<?php echo esc_url( pumppress_sites_molar_phone_href() ); ?>"><?php echo esc_html( pumppress_sites_molar_phone() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"molar-header-book"} -->
<div class="wp-block-buttons molar-header-book"><!-- wp:button {"style":{"spacing":{"padding":{"top":"11px","bottom":"11px","left":"20px","right":"20px"}},"typography":{"fontSize":"15px"}}} -->
<div class="wp-block-button"><a class="wp-block-button__link has-custom-font-size wp-element-button" href="<?php echo esc_url( pumppress_sites_molar_url( 'contact' ) ); ?>" style="padding-top:11px;padding-right:20px;padding-bottom:11px;padding-left:20px;font-size:15px"><?php esc_html_e( 'Book online', 'pumpmedya-sites' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
