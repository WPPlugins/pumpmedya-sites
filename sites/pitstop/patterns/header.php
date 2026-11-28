<?php
/**
 * Title: Fenwick Autos header
 * Inserter: no
 *
 * Written to the header template part on import. A thin information strip sits
 * over the bar with the logo, the menu and the booking button. {{navigation_ref}} is
 * replaced with the ID of the site's navigation menu. The logo and the
 * business name are the Site Logo and Site Title blocks: the import sets the
 * starter logo as the site logo, the owner changes both in one place.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_pitstop_strip = pumppress_sites_pitstop_group(
	pumppress_sites_pitstop_group(
		pumppress_sites_pitstop_group(
			pumppress_sites_pitstop_p( pumppress_sites_text( pumppress_sites_pitstop_vts_line() ) ) . "

"
			. pumppress_sites_pitstop_p( pumppress_sites_text( __( 'Open today 8:00 to 18:00', 'pumpmedya-sites' ) ), array( 'class' => 'pitstop-strip-hours' ) ),
			array(
				'gap'    => '22px',
				'layout' => '{"type":"flex","flexWrap":"nowrap"}',
			)
		) . "

"
		. pumppress_sites_pitstop_p(
			'<a href="' . esc_url( pumppress_sites_pitstop_phone_href() ) . '">' . pumppress_sites_text( pumppress_sites_pitstop_phone() ) . '</a>',
			array(
				'color'  => 'base',
				'ls'     => '0.08em',
				'weight' => '700',
				'display' => true,
			)
		),
		array(
			'align'  => 'wide',
			'layout' => '{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}',
		)
	),
	array(
		'align'  => 'full',
		'class'  => 'pitstop-strip',
		'bg'     => 'contrast',
		'text'   => 'on-dark',
		'size'   => 'x-small',
		'mt'     => '0',
		'mb'     => '0',
		'pad'    => array(
			'top'    => '8px',
			'bottom' => '8px',
		),
		'layout' => '{"type":"constrained"}',
	)
);

echo wp_kses_post( $pumppress_sites_pitstop_strip ) . "

";

?>
<!-- wp:group {"align":"full","style":{"border":{"bottom":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"0"},"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-style:solid;border-bottom-width:1px;margin-top:0;padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:site-logo {"width":38,"shouldSyncIcon":false} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"2px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:site-title {"level":0,"style":{"typography":{"fontSize":"26px","fontWeight":"800","letterSpacing":"0.02em","lineHeight":"1","textTransform":"uppercase"},"elements":{"link":{"color":{"text":"var:preset|color|contrast"}}}},"textColor":"contrast","fontFamily":"display"} /-->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"11px","textTransform":"uppercase","letterSpacing":"0.14em","fontWeight":"600","lineHeight":"1.3"}},"textColor":"subtle"} -->
<p class="has-subtle-color has-text-color" style="font-size:11px;font-weight:600;letter-spacing:0.14em;line-height:1.3;text-transform:uppercase"><?php echo wp_kses_post( pumppress_sites_text( __( 'MOT and servicing · Derby', 'pumpmedya-sites' ) ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
<div class="wp-block-group"><!-- wp:navigation {"ref":{{navigation_ref}},"overlayBackgroundColor":"base","overlayTextColor":"contrast","style":{"spacing":{"blockGap":"26px"}},"layout":{"type":"flex","justifyContent":"right"}} /-->

<!-- wp:buttons {"className":"pitstop-header-book"} -->
<div class="wp-block-buttons pitstop-header-book"><!-- wp:button {"style":{"spacing":{"padding":{"top":"12px","bottom":"12px","left":"18px","right":"18px"}},"typography":{"fontSize":"15px"}}} -->
<div class="wp-block-button"><a class="wp-block-button__link has-custom-font-size wp-element-button" href="<?php echo esc_url( pumppress_sites_pitstop_url( 'contact' ) ); ?>" style="padding-top:12px;padding-right:18px;padding-bottom:12px;padding-left:18px;font-size:15px"><?php echo wp_kses_post( pumppress_sites_text( __( 'Book your MOT', 'pumpmedya-sites' ) ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
