<?php
/**
 * Title: Beacon header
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

$pumppress_sites_beacon_pad = static function ( $top, $bottom ) {
	return array(
		'top'    => $top,
		'bottom' => $bottom,
	);
};

// Status rail: live dot and the response promise on the left, the helpdesk number on the right.
$pumppress_sites_beacon_rail_left = pumppress_sites_beacon_flex(
	array(
		pumppress_sites_beacon_mono(
			esc_html__( 'All systems normal', 'pumpmedya-sites' ),
			'accent',
			'12px',
			array(
				'spacing' => '0.04em',
				'o'       => array( 'class' => 'beacon-live' ),
			)
		),
		pumppress_sites_beacon_mono(
			esc_html__( 'P1 response 15 min · 24/7 on-call', 'pumpmedya-sites' ),
			'#7e8896',
			'12px',
			array(
				'spacing' => '0.04em',
				'o'       => array( 'class' => 'beacon-hdr-sla' ),
			)
		),
	),
	array( 'style' => array( 'spacing' => array( 'blockGap' => '20px' ) ) )
);

$pumppress_sites_beacon_rail_phone = pumppress_sites_beacon_mono(
	'<a href="' . esc_url( pumppress_sites_beacon_helpdesk_href() ) . '">' . esc_html(
		sprintf(
			/* translators: %s: helpdesk phone number. */
			__( 'Helpdesk %s', 'pumpmedya-sites' ),
			pumppress_sites_beacon_helpdesk()
		)
	) . '</a>',
	'#cfd6de',
	'12px',
	array( 'spacing' => '0.04em' )
);

$pumppress_sites_beacon_rail = pumppress_sites_beacon_group(
	pumppress_sites_beacon_flex(
		array( $pumppress_sites_beacon_rail_left, $pumppress_sites_beacon_rail_phone ),
		array(
			'align'  => 'wide',
			'valign' => 'center',
			'style'  => array(
				'spacing' => array(
					'blockGap' => '20px',
					'padding'  => $pumppress_sites_beacon_pad( '8px', '8px' ),
				),
			),
		),
		'nowrap',
		'space-between'
	),
	array(
		'align'  => 'full',
		'class'  => 'beacon-rail',
		'bg'     => 'night-deep',
		'style'  => array(
			'spacing' => array(
				'margin' => array(
					'top'    => '0',
					'bottom' => '0',
				),
			),
		),
		'layout' => array( 'type' => 'constrained' ),
	)
);

$pumppress_sites_beacon_brand = pumppress_sites_beacon_flex(
	array(
		'<!-- wp:site-logo {"width":32,"shouldSyncIcon":false} /-->',
		pumppress_sites_beacon_flex(
			array(
				'<!-- wp:site-title {"level":0,"style":{"typography":{"fontSize":"19px","fontWeight":"700","letterSpacing":"-0.02em","lineHeight":"1.1"},"elements":{"link":{"color":{"text":"var:preset|color|base"}}}},"textColor":"base","fontFamily":"display"} /-->',
				pumppress_sites_beacon_mono(
					esc_html__( 'Reading', 'pumpmedya-sites' ),
					'night-muted',
					'10px',
					array(
						'spacing'   => '0.18em',
						'transform' => 'uppercase',
						'line'      => '1.3',
					)
				),
			),
			array( 'style' => array( 'spacing' => array( 'blockGap' => '2px' ) ) ),
			'column'
		),
	),
	array( 'style' => array( 'spacing' => array( 'blockGap' => '11px' ) ) )
);

$pumppress_sites_beacon_nav = pumppress_sites_beacon_flex(
	array(
		'<!-- wp:navigation {"ref":{{navigation_ref}},"overlayBackgroundColor":"night","overlayTextColor":"base","style":{"spacing":{"blockGap":"26px"}},"layout":{"type":"flex","justifyContent":"right"}} /-->',
		'<!-- wp:buttons {"className":"beacon-header-book"} -->' . "\n" . '<div class="wp-block-buttons beacon-header-book">'
			. pumppress_sites_beacon_button( __( 'Book a discovery call', 'pumpmedya-sites' ), pumppress_sites_beacon_url( 'contact' ) )
			. "</div>\n<!-- /wp:buttons -->",
	),
	array( 'style' => array( 'spacing' => array( 'blockGap' => 'var:preset|spacing|50' ) ) ),
	'nowrap',
	'right'
);

$pumppress_sites_beacon_main = pumppress_sites_beacon_group(
	pumppress_sites_beacon_flex(
		array( $pumppress_sites_beacon_brand, $pumppress_sites_beacon_nav ),
		array(
			'align'  => 'wide',
			'valign' => 'center',
			'style'  => array(
				'spacing' => array(
					'blockGap' => 'var:preset|spacing|40',
					'padding'  => $pumppress_sites_beacon_pad( '14px', '14px' ),
				),
			),
		),
		'nowrap',
		'space-between'
	),
	array(
		'align'  => 'full',
		'bg'     => 'night',
		'color'  => 'base',
		'style'  => array(
			'border'  => array(
				'bottom' => array(
					'color' => '#20242b',
					'style' => 'solid',
					'width' => '1px',
				),
			),
			'spacing' => array(
				'margin' => array(
					'top'    => '0',
					'bottom' => '0',
				),
			),
		),
		'layout' => array( 'type' => 'constrained' ),
	)
);

return $pumppress_sites_beacon_rail . "\n\n" . $pumppress_sites_beacon_main;
