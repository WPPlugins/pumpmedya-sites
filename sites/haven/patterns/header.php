<?php
/**
 * Title: Haven header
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
<!-- wp:group {"align":"full","style":{"border":{"bottom":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"22px","bottom":"22px"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-style:solid;border-bottom-width:1px;padding-top:22px;padding-bottom:22px"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":"13px"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:site-logo {"width":32,"shouldSyncIcon":false} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"2px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:site-title {"level":0,"style":{"typography":{"fontSize":"25px","fontWeight":"500","lineHeight":"1.14"},"elements":{"link":{"color":{"text":"var:preset|color|navy"}}}},"textColor":"navy","fontFamily":"display"} /-->

<!-- wp:paragraph {"className":"haven-tagline","style":{"typography":{"fontSize":"11px","textTransform":"uppercase","letterSpacing":"0.13em","fontWeight":"600","lineHeight":"1.3"}},"textColor":"subtle"} -->
<p class="haven-tagline has-subtle-color has-text-color" style="font-size:11px;font-weight:600;letter-spacing:0.13em;line-height:1.3;text-transform:uppercase"><?php esc_html_e( 'Cheltenham and Gloucestershire · since 1998', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
<div class="wp-block-group"><!-- wp:navigation {"ref":{{navigation_ref}},"overlayBackgroundColor":"surface","overlayTextColor":"contrast","style":{"spacing":{"blockGap":"26px"}},"layout":{"type":"flex","justifyContent":"right"}} /-->

<!-- wp:paragraph {"className":"haven-header-phone","style":{"typography":{"fontWeight":"700"}},"textColor":"navy"} -->
<p class="haven-header-phone has-navy-color has-text-color" style="font-weight:700"><a href="<?php echo esc_url( pumppress_sites_haven_phone_href() ); ?>"><?php echo esc_html( pumppress_sites_haven_phone() ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"haven-header-book"} -->
<div class="wp-block-buttons haven-header-book"><!-- wp:button {"backgroundColor":"accent","textColor":"on-gold","style":{"spacing":{"padding":{"top":"11px","bottom":"11px","left":"20px","right":"20px"}},"typography":{"fontSize":"15px"}}} -->
<div class="wp-block-button"><a class="wp-block-button__link has-on-gold-color has-accent-background-color has-text-color has-background has-custom-font-size wp-element-button" href="<?php echo esc_url( pumppress_sites_haven_url( 'contact' ) ); ?>" style="padding-top:11px;padding-right:20px;padding-bottom:11px;padding-left:20px;font-size:15px"><?php esc_html_e( 'Arrange a visit', 'pumpmedya-sites' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
