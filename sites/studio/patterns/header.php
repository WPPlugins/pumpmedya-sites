<?php
/**
 * Title: Lowther Vane header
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
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:site-logo {"width":38,"shouldSyncIcon":false} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"3px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:site-title {"level":0,"style":{"typography":{"fontSize":"26px","fontWeight":"500","letterSpacing":"0.02em","lineHeight":"1.1"},"elements":{"link":{"color":{"text":"var:preset|color|contrast"}}}},"textColor":"contrast","fontFamily":"display"} /-->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"10px","textTransform":"uppercase","letterSpacing":"0.18em","lineHeight":"1.3"}},"textColor":"subtle"} -->
<p class="has-subtle-color has-text-color" style="font-size:10px;letter-spacing:0.18em;line-height:1.3;text-transform:uppercase"><?php esc_html_e( 'Architecture and interiors, Bristol', 'pumpmedya-sites' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:navigation {"ref":{{navigation_ref}},"overlayBackgroundColor":"base","overlayTextColor":"contrast","style":{"spacing":{"blockGap":"32px"}},"layout":{"type":"flex","justifyContent":"right"}} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
