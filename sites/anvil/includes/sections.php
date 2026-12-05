<?php
/**
 * Anvil (Kestrel Precision): content and site specific sections used by the
 * Anvil patterns.
 *
 * Generic pieces (sections, headings, buttons, grids, columns, images) come
 * from the shared library in includes/blocks.php; this file holds only the
 * Kestrel Precision content and its colour choices. Everything returns block
 * markup in the form the block editor saves, so a page opened and saved in
 * the editor without changes keeps the same content. Text is translatable and
 * escaped here; the patterns print the result.
 *
 * Kestrel Precision is a fictional business. Every machine, figure,
 * certificate, name and address is invented for the demo.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

if ( function_exists( 'pumppress_sites_anvil_capabilities' ) ) {
	return;
}

/**
 * Phone number shown on the site.
 *
 * @return string
 */
function pumppress_sites_anvil_phone() {
	return '0121 556 4410';
}

/**
 * Phone link.
 *
 * @return string
 */
function pumppress_sites_anvil_phone_href() {
	return 'tel:+441215564410';
}

/**
 * RFQ email address.
 *
 * @return string
 */
function pumppress_sites_anvil_email() {
	return 'rfq@kestrelprecision.example';
}

/**
 * Works address.
 *
 * @return string
 */
function pumppress_sites_anvil_address() {
	return __( 'Unit 9, Kingston Works, Tyburn Road, Birmingham B24 8HF', 'pumpmedya-sites' );
}

/**
 * Working hours.
 *
 * @return string
 */
function pumppress_sites_anvil_hours() {
	return __( 'Monday to Friday 7:00 to 17:00, two shifts', 'pumpmedya-sites' );
}

/**
 * URL of an imported Anvil page.
 *
 * @param string $page Page slug from site.json.
 * @return string
 */
function pumppress_sites_anvil_url( $page ) {
	return pumppress_sites_page_url( 'anvil', $page );
}

/**
 * Image block for an Anvil image.
 *
 * @param string $file   File in images/.
 * @param string $alt    Alt text.
 * @param string $ratio  Aspect ratio.
 * @param string $radius Border radius or ''.
 * @return string
 */
function pumppress_sites_anvil_image( $file, $alt, $ratio = '4/3', $radius = '' ) {
	return pumppress_sites_image( 'anvil', $file, $alt, $ratio, $radius );
}

/**
 * Spacing value for block JSON and for inline CSS: a preset number such as
 * "50" becomes the preset, anything else is used as is.
 *
 * @param string $value Preset number or CSS length.
 * @param bool   $css   True for the inline CSS form.
 * @return string
 */
function pumppress_sites_anvil_space( $value, $css = false ) {
	if ( preg_match( '/^\d+$/', (string) $value ) && '0' !== (string) $value ) {
		return $css ? 'var(--wp--preset--spacing--' . $value . ')' : 'var:preset|spacing|' . $value;
	}
	return (string) $value;
}

/**
 * Colour value for block JSON and for inline CSS: a palette slug or a hex.
 *
 * @param string $color Palette slug or hex colour.
 * @param bool   $css   True for the inline CSS form.
 * @return string
 */
function pumppress_sites_anvil_color( $color, $css = false ) {
	if ( 0 === strpos( $color, '#' ) ) {
		return $color;
	}
	return $css ? 'var(--wp--preset--color--' . $color . ')' : 'var:preset|color|' . $color;
}

/**
 * Group block.
 *
 * @param string $inner Inner blocks.
 * @param array  $a {
 *     Optional.
 *
 *     @type string $layout Layout JSON.
 *     @type string $align  full or wide.
 *     @type string $class  Extra class.
 *     @type string $anchor HTML anchor.
 *     @type string $bg     Background palette slug.
 *     @type string $text   Text palette slug.
 *     @type string $radius Border radius.
 *     @type array  $border All sides: color, width, style.
 *     @type array  $sides  Side => array( color, style, width ), in top, right, bottom, left order.
 *     @type array  $pad    top, right, bottom, left.
 *     @type string $mt     Top margin.
 *     @type string $mb     Bottom margin.
 *     @type string $gap    Block gap.
 *     @type string $minh   Minimum height.
 * }
 * @return string
 */
function pumppress_sites_anvil_group( $inner, array $a = array() ) {
	$a = array_merge(
		array(
			'layout' => '{"type":"default"}',
			'align'  => '',
			'class'  => '',
			'anchor' => '',
			'bg'     => '',
			'text'   => '',
			'radius' => '',
			'border' => array(),
			'sides'  => array(),
			'pad'    => array(),
			'mt'     => '',
			'mb'     => '',
			'gap'    => '',
			'minh'   => '',
		),
		$a
	);

	$json    = array();
	$classes = array( 'wp-block-group' );
	$css     = array();

	if ( $a['align'] ) {
		$json[]    = '"align":"' . $a['align'] . '"';
		$classes[] = 'align' . $a['align'];
	}

	$style = array();
	if ( $a['minh'] ) {
		$style[] = '"dimensions":{"minHeight":"' . $a['minh'] . '"}';
	}

	$border = array();
	if ( $a['radius'] ) {
		$border[] = '"radius":"' . $a['radius'] . '"';
	}
	if ( $a['border'] ) {
		$border[]  = '"color":"' . pumppress_sites_anvil_color( $a['border']['color'] ) . '"';
		$border[]  = '"width":"' . $a['border']['width'] . '"';
		$border[]  = '"style":"' . $a['border']['style'] . '"';
		$classes[] = 'has-border-color';
		$css[]     = 'border-color:' . pumppress_sites_anvil_color( $a['border']['color'], true );
		$css[]     = 'border-style:' . $a['border']['style'];
		$css[]     = 'border-width:' . $a['border']['width'];
	}
	foreach ( $a['sides'] as $side => $edge ) {
		$border[] = '"' . $side . '":{"color":"' . pumppress_sites_anvil_color( $edge[0] ) . '","style":"' . $edge[1] . '","width":"' . $edge[2] . '"}';
		$css[]    = 'border-' . $side . '-color:' . pumppress_sites_anvil_color( $edge[0], true );
		$css[]    = 'border-' . $side . '-style:' . $edge[1];
		$css[]    = 'border-' . $side . '-width:' . $edge[2];
	}
	if ( $a['radius'] ) {
		$css[] = 'border-radius:' . $a['radius'];
	}
	if ( $border ) {
		$style[] = '"border":{' . implode( ',', $border ) . '}';
	}

	$spacing = array();
	if ( '' !== $a['mt'] || '' !== $a['mb'] ) {
		$margin = array();
		if ( '' !== $a['mt'] ) {
			$margin[] = '"top":"' . pumppress_sites_anvil_space( $a['mt'] ) . '"';
			$css[]    = 'margin-top:' . pumppress_sites_anvil_space( $a['mt'], true );
		}
		if ( '' !== $a['mb'] ) {
			$margin[] = '"bottom":"' . pumppress_sites_anvil_space( $a['mb'] ) . '"';
			$css[]    = 'margin-bottom:' . pumppress_sites_anvil_space( $a['mb'], true );
		}
		$spacing[] = '"margin":{' . implode( ',', $margin ) . '}';
	}
	if ( $a['pad'] ) {
		$pad = array();
		foreach ( array( 'top', 'bottom', 'left', 'right' ) as $side ) {
			if ( isset( $a['pad'][ $side ] ) ) {
				$pad[] = '"' . $side . '":"' . pumppress_sites_anvil_space( $a['pad'][ $side ] ) . '"';
			}
		}
		$spacing[] = '"padding":{' . implode( ',', $pad ) . '}';
		foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {
			if ( isset( $a['pad'][ $side ] ) ) {
				$css[] = 'padding-' . $side . ':' . pumppress_sites_anvil_space( $a['pad'][ $side ], true );
			}
		}
	}
	if ( '' !== $a['gap'] ) {
		$spacing[] = '"blockGap":"' . pumppress_sites_anvil_space( $a['gap'] ) . '"';
	}
	if ( $spacing ) {
		$style[] = '"spacing":{' . implode( ',', $spacing ) . '}';
	}
	if ( $a['minh'] ) {
		$css[] = 'min-height:' . $a['minh'];
	}
	if ( $a['class'] ) {
		$json[] = '"className":"' . $a['class'] . '"';
	}
	if ( $style ) {
		$json[] = '"style":{' . implode( ',', $style ) . '}';
	}
	if ( $a['bg'] ) {
		$json[] = '"backgroundColor":"' . $a['bg'] . '"';
	}
	if ( $a['text'] ) {
		$json[]    = '"textColor":"' . $a['text'] . '"';
		$classes[] = 'has-' . $a['text'] . '-color';
	}
	if ( $a['bg'] ) {
		$classes[] = 'has-' . $a['bg'] . '-background-color';
	}
	if ( $a['text'] ) {
		$classes[] = 'has-text-color';
	}
	if ( $a['bg'] ) {
		$classes[] = 'has-background';
	}
	if ( $a['class'] ) {
		$classes[] = $a['class'];
	}
	$json[] = '"layout":' . $a['layout'];
	if ( $a['anchor'] ) {
		$json[] = '"anchor":"' . $a['anchor'] . '"';
	}

	return '<!-- wp:group {' . implode( ',', $json ) . '} -->' . "\n"
		. '<div class="' . implode( ' ', $classes ) . '"' . ( $a['anchor'] ? ' id="' . esc_attr( $a['anchor'] ) . '"' : '' ) . ( $css ? ' style="' . implode( ';', $css ) . '"' : '' ) . '>'
		. $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Paragraph with free typography.
 *
 * @param string $html Paragraph HTML, already escaped.
 * @param array  $a {
 *     Optional.
 *
 *     @type string $color  Palette slug.
 *     @type string $size   Font size slug.
 *     @type string $fs     Custom font size.
 *     @type string $weight Font weight.
 *     @type string $ls     Letter spacing.
 *     @type string $tt     Text transform.
 *     @type string $lh     Line height.
 *     @type string $family Font family slug.
 *     @type string $align  Text alignment.
 *     @type string $class  Extra class.
 * }
 * @return string
 */
function pumppress_sites_anvil_p( $html, array $a = array() ) {
	$a = array_merge(
		array(
			'color'  => '',
			'size'   => '',
			'fs'     => '',
			'weight' => '',
			'ls'     => '',
			'tt'     => '',
			'lh'     => '',
			'family' => '',
			'align'  => '',
			'class'  => '',
		),
		$a
	);

	$typo = array();
	$css  = array();
	if ( $a['fs'] ) {
		$typo[] = '"fontSize":"' . $a['fs'] . '"';
		$css[]  = 'font-size:' . $a['fs'];
	}
	if ( $a['tt'] ) {
		$typo[] = '"textTransform":"' . $a['tt'] . '"';
	}
	if ( $a['ls'] ) {
		$typo[] = '"letterSpacing":"' . $a['ls'] . '"';
	}
	if ( $a['weight'] ) {
		$typo[] = '"fontWeight":"' . $a['weight'] . '"';
		$css[]  = 'font-weight:' . $a['weight'];
	}
	if ( $a['lh'] ) {
		$typo[] = '"lineHeight":"' . $a['lh'] . '"';
	}
	if ( $a['align'] ) {
		$typo[] = '"textAlign":"' . $a['align'] . '"';
	}
	if ( $a['ls'] ) {
		$css[] = 'letter-spacing:' . $a['ls'];
	}
	if ( $a['lh'] ) {
		$css[] = 'line-height:' . $a['lh'];
	}
	if ( $a['tt'] ) {
		$css[] = 'text-transform:' . $a['tt'];
	}

	$json    = array();
	$classes = array();
	if ( $typo ) {
		$json[] = '"style":{"typography":{' . implode( ',', $typo ) . '}}';
	}
	if ( $a['align'] ) {
		$classes[] = 'has-text-align-' . $a['align'];
	}
	if ( $a['color'] ) {
		$json[]    = '"textColor":"' . $a['color'] . '"';
		$classes[] = 'has-' . $a['color'] . '-color has-text-color';
	}
	if ( $a['size'] ) {
		$json[] = '"fontSize":"' . $a['size'] . '"';
	}
	if ( $a['family'] ) {
		$json[]    = '"fontFamily":"' . $a['family'] . '"';
		$classes[] = 'has-' . $a['family'] . '-font-family';
	}
	if ( $a['size'] ) {
		$classes[] = 'has-' . $a['size'] . '-font-size';
	}
	if ( $a['class'] ) {
		$json[]    = '"className":"' . $a['class'] . '"';
		$classes[] = $a['class'];
	}

	return '<!-- wp:paragraph' . ( $json ? ' {' . implode( ',', $json ) . '}' : '' ) . " -->\n"
		. '<p' . ( $classes ? ' class="' . implode( ' ', $classes ) . '"' : '' ) . ( $css ? ' style="' . implode( ';', $css ) . '"' : '' ) . '>' . $html . "</p>\n<!-- /wp:paragraph -->";
}

/**
 * Heading with an optional custom size and palette colour.
 *
 * @param string $html  Heading HTML, already escaped.
 * @param int    $level Level.
 * @param string $fs    Custom font size or ''.
 * @param string $color Palette slug or ''.
 * @return string
 */
function pumppress_sites_anvil_h( $html, $level = 3, $fs = '', $color = '' ) {
	$json = array();
	if ( 2 !== (int) $level ) {
		$json[] = '"level":' . (int) $level;
	}
	if ( $fs ) {
		$json[] = '"style":{"typography":{"fontSize":"' . $fs . '"}}';
	}
	if ( $color ) {
		$json[] = '"textColor":"' . $color . '"';
	}
	$class = 'wp-block-heading' . ( $color ? ' has-' . $color . '-color has-text-color' : '' );

	return '<!-- wp:heading' . ( $json ? ' {' . implode( ',', $json ) . '}' : '' ) . " -->\n"
		. '<h' . (int) $level . ' class="' . $class . '"' . ( $fs ? ' style="font-size:' . $fs . '"' : '' ) . '>' . $html . '</h' . (int) $level . ">\n<!-- /wp:heading -->";
}

/**
 * Words shown in electric blue inside a heading.
 *
 * @param string $text Text.
 * @return string
 */
function pumppress_sites_anvil_em( $text ) {
	return '<mark style="background-color:transparent" class="has-inline-color has-accent-color">' . pumppress_sites_text( $text ) . '</mark>';
}

/**
 * Anvil button styles on top of the shared button.
 *
 * @param string $text  Label.
 * @param string $url   Link.
 * @param string $style blue, gun (deep gunmetal), line (ink outline) or ghost (white outline on gunmetal).
 * @return string
 */
function pumppress_sites_anvil_button( $text, $url, $style = 'blue' ) {
	$styles = array(
		'blue'  => array(),
		'gun'   => array(
			'background' => 'gun-deep',
			'color'      => 'base',
		),
		'line'  => array( 'outline' => true ),
		'ghost' => array(
			'color'   => 'base',
			'outline' => true,
			'border'  => '#ffffff',
		),
	);

	return pumppress_sites_button( $text, $url, isset( $styles[ $style ] ) ? $styles[ $style ] : array() );
}

/**
 * Deep gunmetal page header for inner pages.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   H1.
 * @param string $lead    Lead.
 * @return string
 */
function pumppress_sites_anvil_page_header( $eyebrow, $title, $lead ) {
	return pumppress_sites_page_header( $eyebrow, $title, $lead, 'gun-deep', 'base', 'on-gun' );
}

/**
 * Small uppercase label.
 *
 * @param string $text  Text.
 * @param string $color Palette slug.
 * @return string
 */
function pumppress_sites_anvil_label( $text, $color = 'subtle' ) {
	return pumppress_sites_anvil_p(
		pumppress_sites_text( $text ),
		array(
			'color'  => $color,
			'fs'     => '11px',
			'weight' => '700',
			'ls'     => '0.14em',
			'tt'     => 'uppercase',
		)
	);
}

/**
 * Electric blue closing band with a button.
 *
 * @param string $title  Heading.
 * @param string $text   Line under the heading.
 * @param string $button Button label.
 * @param string $url    Button link.
 * @return string
 */
function pumppress_sites_anvil_band( $title, $text, $button, $url ) {
	$left = pumppress_sites_anvil_group(
		pumppress_sites_join(
			array(
				pumppress_sites_heading( $title ),
				pumppress_sites_paragraph( pumppress_sites_text( $text ), '', '' ),
			)
		),
		array( 'gap' => '20' )
	);

	$inner = pumppress_sites_anvil_group(
		$left . "\n\n" . pumppress_sites_buttons( array( pumppress_sites_anvil_button( $button, $url, 'gun' ) ), '0' ),
		array(
			'align'  => 'wide',
			'gap'    => '50',
			'layout' => '{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}',
		)
	);

	return pumppress_sites_anvil_group(
		$inner,
		array(
			'align'  => 'full',
			'bg'     => 'accent',
			'text'   => 'base',
			'mt'     => '0',
			'mb'     => '0',
			'pad'    => array(
				'top'    => '60',
				'bottom' => '60',
			),
			'layout' => '{"type":"constrained"}',
		)
	);
}

/**
 * Certificates.
 *
 * @return string[]
 */
function pumppress_sites_anvil_certs() {
	return array(
		__( 'ISO 9001:2015', 'pumpmedya-sites' ),
		__( 'AS9100D', 'pumpmedya-sites' ),
		__( 'ISO 14001', 'pumpmedya-sites' ),
		__( 'JOSCAR registered', 'pumpmedya-sites' ),
		__( 'Made in Britain', 'pumpmedya-sites' ),
	);
}

/**
 * Certificate chips.
 *
 * @param bool $dark Outline chips for the dark hero.
 * @return string
 */
function pumppress_sites_anvil_cert_chips( $dark = false ) {
	$out = array();
	foreach ( pumppress_sites_anvil_certs() as $cert ) {
		$chip = array(
			'border' => array(
				'color' => $dark ? 'muted' : 'line',
				'width' => '1.5px',
				'style' => 'solid',
			),
			'radius' => '4px',
			'pad'    => array(
				'top'    => '9px',
				'bottom' => '9px',
				'left'   => '14px',
				'right'  => '14px',
			),
		);
		if ( ! $dark ) {
			$chip['bg'] = 'surface';
		}
		$out[] = pumppress_sites_anvil_group(
			pumppress_sites_anvil_p(
				pumppress_sites_text( $cert ),
				array(
					'color'  => $dark ? 'on-gun' : '',
					'fs'     => '12px',
					'weight' => '700',
					'ls'     => '0.08em',
					'tt'     => 'uppercase',
					'lh'     => '1.2',
				)
			),
			$chip
		);
	}

	return pumppress_sites_anvil_group(
		implode( "\n\n", $out ),
		array(
			'mt'     => '24px',
			'gap'    => '10px',
			'layout' => '{"type":"flex","flexWrap":"wrap"}',
		)
	);
}

/**
 * Key figures.
 *
 * @return array<int, array{0: string, 1: string}>
 */
function pumppress_sites_anvil_specs() {
	return array(
		array( __( '99.4%', 'pumpmedya-sites' ), __( 'on-time delivery, 2025', 'pumpmedya-sites' ) ),
		array( __( '±5 µm', 'pumpmedya-sites' ), __( 'held tolerance, milling', 'pumpmedya-sites' ) ),
		array( __( '24 h', 'pumpmedya-sites' ), __( 'RFQ turnaround', 'pumpmedya-sites' ) ),
		array( '42', __( 'staff, two shifts', 'pumpmedya-sites' ) ),
	);
}

/**
 * The spec strip: four key figures on gunmetal, full width.
 *
 * @return string
 */
function pumppress_sites_anvil_spec_strip() {
	$specs = pumppress_sites_anvil_specs();
	$out   = array();
	foreach ( $specs as $index => $spec ) {
		$cell = array(
			'class' => 'anvil-spec-cell',
			'pad'   => array(
				'top'    => '22px',
				'bottom' => '22px',
				'left'   => '20px',
				'right'  => '20px',
			),
			'gap'   => '4px',
		);
		if ( count( $specs ) - 1 !== $index ) {
			$cell['sides'] = array( 'right' => array( 'gun-line', 'solid', '1px' ) );
		}
		$out[] = pumppress_sites_anvil_group(
			pumppress_sites_join(
				array(
					pumppress_sites_anvil_p(
						pumppress_sites_text( $spec[0] ),
						array(
							'color'  => 'base',
							'family' => 'display',
							'fs'     => '34px',
							'ls'     => '0.02em',
							'lh'     => '1.2',
						)
					),
					pumppress_sites_anvil_p(
						pumppress_sites_text( $spec[1] ),
						array(
							'color'  => 'on-gun-soft',
							'fs'     => '12px',
							'weight' => '600',
							'ls'     => '0.12em',
							'tt'     => 'uppercase',
						)
					),
				)
			),
			$cell
		);
	}

	return pumppress_sites_anvil_group(
		implode( "\n\n", $out ),
		array(
			'align'  => 'full',
			'class'  => 'anvil-spec',
			'bg'     => 'gun',
			'text'   => 'base',
			'sides'  => array(
				'top'    => array( 'gun-line', 'solid', '1px' ),
				'bottom' => array( 'gun-line', 'solid', '1px' ),
			),
			'mt'     => '0',
			'mb'     => '0',
			'gap'    => '0',
			'layout' => '{"type":"grid","columnCount":4,"minimumColumnWidth":null}',
		)
	);
}

/**
 * Capabilities.
 *
 * @return array<int, array{slug: string, title: string, spec: string, blurb: string, img: string}>
 */
function pumppress_sites_anvil_capabilities() {
	return array(
		array(
			'slug'  => 'milling',
			'title' => __( '5-axis CNC milling', 'pumpmedya-sites' ),
			'spec'  => __( 'Up to 1,250 × 1,000 × 800 mm · ±0.005 mm', 'pumpmedya-sites' ),
			'blurb' => __( 'Simultaneous 5-axis on DMG Mori and Hermle cells, lights-out on pallets. Aluminium, titanium, stainless, Inconel, PEEK.', 'pumpmedya-sites' ),
			'img'   => 'milling.svg',
		),
		array(
			'slug'  => 'turning',
			'title' => __( 'CNC turning and mill-turn', 'pumpmedya-sites' ),
			'spec'  => __( 'Up to Ø 450 × 1,500 mm · bar feed to Ø 65', 'pumpmedya-sites' ),
			'blurb' => __( 'Multi-axis mill-turn with live tooling and sub-spindle; batches from 1 to 50,000 with in-process probing.', 'pumpmedya-sites' ),
			'img'   => 'turning.svg',
		),
		array(
			'slug'  => 'sheet',
			'title' => __( 'Sheet metal and fabrication', 'pumpmedya-sites' ),
			'spec'  => __( 'Fibre laser 6 kW · press brake 170 t · 3 m', 'pumpmedya-sites' ),
			'blurb' => __( 'Laser cutting, folding, welding (TIG, MIG, spot) and powder coating through approved partners. Assemblies delivered kitted.', 'pumpmedya-sites' ),
			'img'   => 'sheet-metal.svg',
		),
		array(
			'slug'  => 'inspection',
			'title' => __( 'Inspection and reporting', 'pumpmedya-sites' ),
			'spec'  => __( 'CMM 1,200 × 1,000 · FAIR to AS9102', 'pumpmedya-sites' ),
			'blurb' => __( 'Zeiss CMM, vision system, full first article inspection reports and material certs with every batch.', 'pumpmedya-sites' ),
			'img'   => 'inspection.svg',
		),
		array(
			'slug'  => 'assembly',
			'title' => __( 'Sub-assembly and finishing', 'pumpmedya-sites' ),
			'spec'  => __( 'Anodising, plating, heat treatment managed', 'pumpmedya-sites' ),
			'blurb' => __( 'We manage the finishing chain and deliver assembled, tested units under one PO and one certificate pack.', 'pumpmedya-sites' ),
			'img'   => 'assembly.svg',
		),
		array(
			'slug'  => 'prototyping',
			'title' => __( 'Prototyping and small batch', 'pumpmedya-sites' ),
			'spec'  => __( 'Quote in 24 h · parts in 5 working days', 'pumpmedya-sites' ),
			'blurb' => __( 'A dedicated cell for one-offs and pre-production. Send a STEP file, get a price tomorrow.', 'pumpmedya-sites' ),
			'img'   => 'prototyping.svg',
		),
	);
}

/**
 * Spec line in the monospace face.
 *
 * @param string $text Text.
 * @return string
 */
function pumppress_sites_anvil_spec_line( $text ) {
	return pumppress_sites_anvil_p(
		pumppress_sites_text( $text ),
		array(
			'color'  => 'accent',
			'family' => 'mono',
			'fs'     => '12px',
			'weight' => '600',
			'ls'     => '0.02em',
		)
	);
}

/**
 * Capability cards.
 *
 * @param bool $full Home version: title linked to the capabilities page and
 *                   the blurb shown. Capabilities page version: anchors, no blurb.
 * @return string
 */
function pumppress_sites_anvil_capability_cards( $full = true ) {
	$out = array();
	foreach ( pumppress_sites_anvil_capabilities() as $cap ) {
		$title = $full
			? '<a href="' . esc_url( pumppress_sites_anvil_url( 'capabilities' ) . '#' . $cap['slug'] ) . '">' . pumppress_sites_text( $cap['title'] ) . '</a>'
			: pumppress_sites_text( $cap['title'] );

		$body = pumppress_sites_anvil_group(
			pumppress_sites_join(
				array(
					pumppress_sites_anvil_h( $title, 3 ),
					pumppress_sites_anvil_spec_line( $cap['spec'] ),
					$full ? pumppress_sites_paragraph( pumppress_sites_text( $cap['blurb'] ) ) : '',
				)
			),
			array(
				'pad' => array(
					'top'    => '18px',
					'bottom' => '20px',
					'left'   => '20px',
					'right'  => '20px',
				),
				'gap' => '8px',
			)
		);

		$card = array(
			'class'  => 'anvil-card',
			'border' => array(
				'color' => 'line',
				'width' => '1.5px',
				'style' => 'solid',
			),
			'radius' => '4px',
			'bg'     => 'base',
			'gap'    => '0',
		);
		if ( ! $full ) {
			$card['anchor'] = $cap['slug'];
		}

		$out[] = pumppress_sites_anvil_group( pumppress_sites_anvil_image( $cap['img'], $cap['title'], '16/10' ) . "\n\n" . $body, $card );
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '17rem', '50', '16px' );
}

/**
 * Capabilities table: process, envelope and tolerance, notes and an RFQ link.
 *
 * @return string
 */
function pumppress_sites_anvil_capability_table() {
	$body = '';
	foreach ( pumppress_sites_anvil_capabilities() as $cap ) {
		$body .= '<tr><td><strong>' . pumppress_sites_text( $cap['title'] ) . '</strong></td><td>' . pumppress_sites_text( $cap['spec'] ) . '</td><td>' . pumppress_sites_text( $cap['blurb'] ) . '</td><td><a href="' . esc_url( pumppress_sites_anvil_url( 'request-a-quote' ) ) . '">' . esc_html__( 'RFQ', 'pumpmedya-sites' ) . '</a></td></tr>';
	}

	return '<!-- wp:table {"hasFixedLayout":false,"className":"anvil-table anvil-caps-table"} -->' . "\n"
		. '<figure class="wp-block-table anvil-table anvil-caps-table"><table><thead><tr><th scope="col">' . esc_html__( 'Process', 'pumpmedya-sites' ) . '</th><th scope="col">' . esc_html__( 'Envelope and tolerance', 'pumpmedya-sites' ) . '</th><th scope="col">' . esc_html__( 'Notes', 'pumpmedya-sites' ) . '</th><th scope="col"></th></tr></thead>'
		. '<tbody>' . $body . "</tbody></table></figure>\n<!-- /wp:table -->";
}

/**
 * Sectors served.
 *
 * @return string
 */
function pumppress_sites_anvil_sectors() {
	$sectors = array(
		__( 'Aerospace', 'pumpmedya-sites' ),
		__( 'Motorsport', 'pumpmedya-sites' ),
		__( 'Medical devices', 'pumpmedya-sites' ),
		__( 'Oil and gas', 'pumpmedya-sites' ),
		__( 'Rail', 'pumpmedya-sites' ),
		__( 'Defence', 'pumpmedya-sites' ),
	);

	$out = array();
	foreach ( $sectors as $sector ) {
		$out[] = pumppress_sites_anvil_group(
			pumppress_sites_anvil_p(
				pumppress_sites_text( $sector ),
				array(
					'family' => 'display',
					'fs'     => '20px',
					'ls'     => '0.04em',
					'tt'     => 'uppercase',
					'lh'     => '1.2',
					'align'  => 'center',
				)
			),
			array(
				'bg'     => 'gun',
				'text'   => 'base',
				'radius' => '4px',
				'pad'    => array(
					'top'    => '22px',
					'bottom' => '22px',
					'left'   => '16px',
					'right'  => '16px',
				),
				'layout' => '{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}',
			)
		);
	}

	return '<!-- wp:group {"className":"anvil-sectors","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":"12px"}},"layout":{"type":"grid","columnCount":6,"minimumColumnWidth":"9rem"}} -->' . "\n"
		. '<div class="wp-block-group anvil-sectors" style="margin-top:var(--wp--preset--spacing--50)">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * RFQ to delivery: five numbered steps under a heavy rule.
 *
 * @return string
 */
function pumppress_sites_anvil_steps() {
	$steps = array(
		array( __( 'RFQ', 'pumpmedya-sites' ), __( 'Send a STEP or drawing with quantity and material. Any format, any time.', 'pumpmedya-sites' ) ),
		array( __( 'Quote in 24 h', 'pumpmedya-sites' ), __( 'Priced per batch break, with lead time and any DFM notes we spotted.', 'pumpmedya-sites' ) ),
		array( __( 'First article', 'pumpmedya-sites' ), __( 'FAIR to AS9102 on new parts, signed off before the batch runs.', 'pumpmedya-sites' ) ),
		array( __( 'Production', 'pumpmedya-sites' ), __( 'In-process probing, SPC where you ask for it, weekly status by email.', 'pumpmedya-sites' ) ),
		array( __( 'Delivery', 'pumpmedya-sites' ), __( 'Kitted, labelled, with material certs and inspection reports in the box.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $steps as $index => $step ) {
		$cell = array(
			'class' => 'anvil-step',
			'pad'   => array(
				'top'   => '22px',
				'right' => '18px',
			),
			'gap'   => '8px',
		);
		if ( count( $steps ) - 1 !== $index ) {
			$cell['sides'] = array( 'right' => array( 'line', 'solid', '1px' ) );
		}
		$out[] = pumppress_sites_anvil_group(
			pumppress_sites_join(
				array(
					pumppress_sites_anvil_p(
						pumppress_sites_text( sprintf( '%02d', $index + 1 ) ),
						array(
							'color'  => 'accent',
							'family' => 'display',
							'fs'     => '40px',
							'lh'     => '1',
						)
					),
					pumppress_sites_anvil_h( pumppress_sites_text( $step[0] ), 3, '18px' ),
					pumppress_sites_anvil_p( pumppress_sites_text( $step[1] ), array( 'color' => 'muted', 'fs' => '14px' ) ),
				)
			),
			$cell
		);
	}

	$grid = '<!-- wp:group {"className":"anvil-steps","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"grid","columnCount":5,"minimumColumnWidth":"10rem"}} -->' . "\n"
		. '<div class="wp-block-group anvil-steps">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";

	return pumppress_sites_anvil_group(
		$grid,
		array(
			'sides' => array( 'top' => array( 'contrast', 'solid', '3px' ) ),
			'mt'    => '50',
		)
	);
}

/**
 * Machines on the floor.
 *
 * @return array<int, array{0: string, 1: string, 2: string, 3: string}> Name, type, quantity, image.
 */
function pumppress_sites_anvil_machines() {
	return array(
		array( __( 'DMG Mori DMU 125 P', 'pumpmedya-sites' ), __( '5-axis machining centre', 'pumpmedya-sites' ), '2', 'milling.svg' ),
		array( __( 'Hermle C 42 U', 'pumpmedya-sites' ), __( '5-axis, pallet pool', 'pumpmedya-sites' ), '3', 'turning.svg' ),
		array( __( 'Mazak Integrex i-300', 'pumpmedya-sites' ), __( 'Mill-turn', 'pumpmedya-sites' ), '2', 'inspection.svg' ),
		array( __( 'Trumpf TruLaser 3030', 'pumpmedya-sites' ), __( 'Fibre laser, 6 kW', 'pumpmedya-sites' ), '1', 'sheet-metal.svg' ),
		array( __( 'Zeiss Contura', 'pumpmedya-sites' ), __( 'CMM inspection', 'pumpmedya-sites' ), '1', 'assembly.svg' ),
		array( __( 'Amada HFE 170-3', 'pumpmedya-sites' ), __( 'Press brake, 170 t', 'pumpmedya-sites' ), '1', 'prototyping.svg' ),
	);
}

/**
 * Machine park cards.
 *
 * @return string
 */
function pumppress_sites_anvil_machine_cards() {
	$out = array();
	foreach ( pumppress_sites_anvil_machines() as $machine ) {
		$name = pumppress_sites_anvil_group(
			pumppress_sites_join(
				array(
					pumppress_sites_anvil_p(
						pumppress_sites_text( $machine[0] ),
						array(
							'family' => 'display',
							'fs'     => '18px',
							'ls'     => '0.03em',
							'tt'     => 'uppercase',
							'lh'     => '1.2',
						)
					),
					pumppress_sites_anvil_p( pumppress_sites_text( $machine[1] ), array( 'color' => 'subtle', 'fs' => '13px' ) ),
				)
			),
			array( 'gap' => '2px' )
		);

		$qty = pumppress_sites_anvil_p(
			/* translators: %s: number of machines. */
			pumppress_sites_text( sprintf( __( '× %s', 'pumpmedya-sites' ), $machine[2] ) ),
			array(
				'color'  => 'accent',
				'family' => 'mono',
				'fs'     => '13px',
				'weight' => '700',
			)
		);

		$foot = pumppress_sites_anvil_group(
			$name . "\n\n" . $qty,
			array(
				'pad'    => array(
					'top'    => '14px',
					'bottom' => '16px',
					'left'   => '16px',
					'right'  => '16px',
				),
				'gap'    => '10px',
				'layout' => '{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}',
			)
		);

		$out[] = pumppress_sites_anvil_group(
			pumppress_sites_anvil_image( $machine[3], $machine[0] ) . "\n\n" . $foot,
			array(
				'class'  => 'anvil-card',
				'border' => array(
					'color' => 'line',
					'width' => '1.5px',
					'style' => 'solid',
				),
				'radius' => '4px',
				'bg'     => 'base',
				'gap'    => '0',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '17rem', '50', '16px' );
}

/**
 * Machine park table.
 *
 * @return string
 */
function pumppress_sites_anvil_machine_table() {
	$body = '';
	foreach ( pumppress_sites_anvil_machines() as $machine ) {
		$body .= '<tr><td>' . pumppress_sites_text( $machine[0] ) . '</td><td>' . pumppress_sites_text( $machine[1] ) . '</td><td>' . pumppress_sites_text( $machine[2] ) . '</td></tr>';
	}

	return '<!-- wp:table {"hasFixedLayout":false,"className":"anvil-table anvil-park-table"} -->' . "\n"
		. '<figure class="wp-block-table anvil-table anvil-park-table"><table><thead><tr><th scope="col">' . esc_html__( 'Machine', 'pumpmedya-sites' ) . '</th><th scope="col">' . esc_html__( 'Type', 'pumpmedya-sites' ) . '</th><th scope="col">' . esc_html__( 'Qty', 'pumpmedya-sites' ) . '</th></tr></thead>'
		. '<tbody>' . $body . "</tbody></table></figure>\n<!-- /wp:table -->";
}

/**
 * Label and value pairs (contact details).
 *
 * @param array<int, array{0: string, 1: string}> $pairs Label and value HTML (already escaped).
 * @return string
 */
function pumppress_sites_anvil_list( array $pairs ) {
	$out = array();
	foreach ( $pairs as $pair ) {
		$out[] = pumppress_sites_anvil_group(
			pumppress_sites_anvil_label( $pair[0] ) . "\n\n" . pumppress_sites_paragraph( $pair[1], '', '' ),
			array( 'gap' => '2px' )
		);
	}

	return pumppress_sites_anvil_group(
		implode( "\n\n", $out ),
		array(
			'class' => 'anvil-list',
			'mt'    => '22px',
			'gap'   => '16px',
		)
	);
}

/**
 * RFQ card for the quote page: what to send, and a button that opens an
 * email to the RFQ address.
 *
 * @return string
 */
function pumppress_sites_anvil_rfq_card() {
	$fields = pumppress_sites_anvil_group(
		pumppress_sites_join(
			array(
				pumppress_sites_anvil_group(
					pumppress_sites_anvil_label( __( 'Material', 'pumpmedya-sites' ), 'muted' ) . "\n\n" . pumppress_sites_paragraph( pumppress_sites_text( __( 'Aluminium 6082, Aluminium 7075, Stainless 316, Titanium Ti-6Al-4V, Inconel 718, Mild steel, PEEK, Other', 'pumpmedya-sites' ) ), 'contrast', 'small' ),
					array( 'gap' => '6px' )
				),
				pumppress_sites_anvil_group(
					pumppress_sites_anvil_label( __( 'Quantity', 'pumpmedya-sites' ), 'muted' ) . "\n\n" . pumppress_sites_paragraph( pumppress_sites_text( __( 'e.g. 10 / 250 / 5,000', 'pumpmedya-sites' ) ), 'contrast', 'small' ),
					array( 'gap' => '6px' )
				),
				pumppress_sites_anvil_group(
					pumppress_sites_anvil_label( __( 'Notes', 'pumpmedya-sites' ), 'muted' ) . "\n\n" . pumppress_sites_paragraph( pumppress_sites_text( __( 'Tolerances, finish, delivery date, certification needed', 'pumpmedya-sites' ) ), 'contrast', 'small' ),
					array( 'gap' => '6px' )
				),
			)
		),
		array( 'gap' => '14px' )
	);

	$files = pumppress_sites_anvil_group(
		pumppress_sites_anvil_p( pumppress_sites_text( __( 'STEP, IGES, DXF or PDF', 'pumpmedya-sites' ) ), array( 'color' => 'contrast', 'fs' => '15px', 'weight' => '700', 'align' => 'center' ) )
			. "\n\n" . pumppress_sites_anvil_p( pumppress_sites_text( __( 'Up to 50 MB. NDA on request.', 'pumpmedya-sites' ) ), array( 'color' => 'subtle', 'fs' => '14px', 'align' => 'center' ) ),
		array(
			'border' => array(
				'color' => 'line',
				'width' => '2px',
				'style' => 'dashed',
			),
			'radius' => '4px',
			'bg'     => 'base',
			'pad'    => array(
				'top'    => '22px',
				'bottom' => '22px',
				'left'   => '22px',
				'right'  => '22px',
			),
			'gap'    => '4px',
		)
	);

	$send = '<!-- wp:buttons -->' . "\n" . '<div class="wp-block-buttons"><!-- wp:button {"style":{"dimensions":{"width":"100%"}}} -->' . "\n"
		. '<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="' . esc_url( 'mailto:' . pumppress_sites_anvil_email() ) . '">' . esc_html__( 'Send RFQ', 'pumpmedya-sites' ) . "</a></div>\n<!-- /wp:button --></div>\n<!-- /wp:buttons -->";

	return pumppress_sites_anvil_group(
		pumppress_sites_join(
			array(
				$fields,
				$files,
				$send,
				pumppress_sites_anvil_p( pumppress_sites_text( __( 'Quote within 24 hours on working days. Files are deleted after 90 days unless we win the work.', 'pumpmedya-sites' ) ), array( 'color' => 'subtle', 'fs' => '13px' ) ),
			)
		),
		array(
			'border' => array(
				'color' => 'line',
				'width' => '1.5px',
				'style' => 'solid',
			),
			'radius' => '4px',
			'bg'     => 'surface',
			'pad'    => array(
				'top'    => '28px',
				'bottom' => '28px',
				'left'   => '28px',
				'right'  => '28px',
			),
			'gap'    => '14px',
		)
	);
}
