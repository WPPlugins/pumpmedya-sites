<?php
/**
 * Calder Precision: content and site specific sections used by the Calder
 * Precision (lathe) patterns.
 *
 * Generic pieces (sections, buttons, grids, images) come from the shared
 * library in includes/blocks.php; this file holds only the Calder Precision
 * content and its colour choices. Everything returns block markup in the form
 * the block editor saves, so a page opened and saved in the editor without
 * changes keeps the same content. Text is translatable and escaped here; the
 * patterns print the result.
 *
 * Calder Precision is a fictional business. Every machine, certificate,
 * price, figure and name is invented for the demo.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

if ( function_exists( 'pumppress_sites_lathe_group' ) ) {
	return;
}

/**
 * Phone number shown on the site.
 *
 * @return string
 */
function pumppress_sites_lathe_phone() {
	return '01484 512 700';
}

/**
 * Phone link.
 *
 * @return string
 */
function pumppress_sites_lathe_phone_href() {
	return 'tel:+441484512700';
}

/**
 * Quotation email address.
 *
 * @return string
 */
function pumppress_sites_lathe_email() {
	return 'rfq@calderprecision.example';
}

/**
 * URL of an imported Calder Precision page.
 *
 * @param string $page Page slug from site.json.
 * @return string
 */
function pumppress_sites_lathe_url( $page ) {
	return pumppress_sites_page_url( 'lathe', $page );
}

/**
 * Image block for a Calder Precision image.
 *
 * @param string $file  File in images/.
 * @param string $alt   Alt text.
 * @param string $ratio Aspect ratio.
 * @return string
 */
function pumppress_sites_lathe_image( $file, $alt, $ratio = '4/3' ) {
	return pumppress_sites_image( 'lathe', $file, $alt, $ratio );
}

/**
 * CSS value of a style value: a preset reference becomes its custom property.
 *
 * @param string $value Value such as var:preset|color|line or #ffffff59.
 * @return string
 */
function pumppress_sites_lathe_css( $value ) {
	if ( 0 === strpos( $value, 'var:preset|' ) ) {
		$parts = explode( '|', substr( $value, 11 ) );
		return 'var(--wp--preset--' . $parts[0] . '--' . $parts[1] . ')';
	}
	return $value;
}

/**
 * Group block with the attributes this site uses, serialized the way the
 * editor saves them.
 *
 * @param string $inner Inner blocks.
 * @param array  $a     {
 *     Optional.
 *
 *     @type string $align    full, wide or ''.
 *     @type string $class    Extra class name.
 *     @type array  $border   color, width, style, radius for all sides.
 *     @type array  $sides    Side borders: top/right/bottom/left => array( color, width, style ).
 *     @type string $gradient Custom background (CSS background value).
 *     @type string $min      Minimum height.
 *     @type string $mt       Top margin.
 *     @type string $mb       Bottom margin.
 *     @type array  $pad      Padding: array( top, right, bottom, left ), '' to skip one.
 *     @type string $gap      Block gap.
 *     @type string $bg       Palette slug for the background.
 *     @type string $text     Palette slug for the text.
 *     @type string $size     Font size slug.
 *     @type string $layout   Layout JSON.
 *     @type string $anchor   HTML anchor.
 * }
 * @return string
 */
function pumppress_sites_lathe_group( $inner, array $a = array() ) {
	$a = wp_parse_args(
		$a,
		array(
			'align'    => '',
			'class'    => '',
			'border'   => array(),
			'sides'    => array(),
			'gradient' => '',
			'min'      => '',
			'mt'       => '',
			'mb'       => '',
			'pad'      => array(),
			'gap'      => '',
			'bg'       => '',
			'text'     => '',
			'size'     => '',
			'layout'   => '{"type":"default"}',
			'anchor'   => '',
		)
	);

	$style_json = array();
	$css        = array();

	$border_json = array();
	if ( $a['border'] ) {
		foreach ( array( 'color', 'width', 'style', 'radius' ) as $key ) {
			if ( isset( $a['border'][ $key ] ) ) {
				$border_json[] = '"' . $key . '":"' . $a['border'][ $key ] . '"';
			}
		}
		foreach ( array( 'color', 'style', 'width', 'radius' ) as $key ) {
			if ( isset( $a['border'][ $key ] ) ) {
				$css[] = 'border-' . $key . ':' . pumppress_sites_lathe_css( $a['border'][ $key ] );
			}
		}
	}
	foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {
		if ( isset( $a['sides'][ $side ] ) ) {
			list( $color, $width, $line ) = $a['sides'][ $side ];
			$border_json[] = '"' . $side . '":{"color":"' . $color . '","style":"' . $line . '","width":"' . $width . '"}';
			$css[]         = 'border-' . $side . '-color:' . pumppress_sites_lathe_css( $color ) . ';border-' . $side . '-style:' . $line . ';border-' . $side . '-width:' . $width;
		}
	}
	if ( $border_json ) {
		$style_json[] = '"border":{' . implode( ',', $border_json ) . '}';
	}

	if ( $a['gradient'] ) {
		$style_json[] = '"color":{"gradient":"' . $a['gradient'] . '"}';
		$css[]        = 'background:' . $a['gradient'];
	}

	if ( $a['min'] ) {
		$style_json[] = '"dimensions":{"minHeight":"' . $a['min'] . '"}';
		$css[]        = 'min-height:' . $a['min'];
	}

	$spacing = array();
	$margin  = array();
	if ( '' !== $a['mt'] ) {
		$margin[] = '"top":"' . $a['mt'] . '"';
		$css[]    = 'margin-top:' . pumppress_sites_lathe_css( $a['mt'] );
	}
	if ( '' !== $a['mb'] ) {
		$margin[] = '"bottom":"' . $a['mb'] . '"';
		$css[]    = 'margin-bottom:' . pumppress_sites_lathe_css( $a['mb'] );
	}
	if ( $margin ) {
		$spacing[] = '"margin":{' . implode( ',', $margin ) . '}';
	}
	if ( $a['pad'] ) {
		$keys    = array( 'top', 'right', 'bottom', 'left' );
		$pad     = array();
		$pad_css = array();
		foreach ( array( 0, 2, 3, 1 ) as $index ) {
			if ( isset( $a['pad'][ $index ] ) && '' !== $a['pad'][ $index ] ) {
				$pad[] = '"' . $keys[ $index ] . '":"' . $a['pad'][ $index ] . '"';
			}
		}
		foreach ( array( 0, 1, 2, 3 ) as $index ) {
			if ( isset( $a['pad'][ $index ] ) && '' !== $a['pad'][ $index ] ) {
				$pad_css[] = 'padding-' . $keys[ $index ] . ':' . pumppress_sites_lathe_css( $a['pad'][ $index ] );
			}
		}
		$spacing[] = '"padding":{' . implode( ',', $pad ) . '}';
		$css       = array_merge( $css, $pad_css );
	}
	if ( '' !== $a['gap'] ) {
		$spacing[] = '"blockGap":"' . $a['gap'] . '"';
	}
	if ( $spacing ) {
		$style_json[] = '"spacing":{' . implode( ',', $spacing ) . '}';
	}

	$json = array();
	if ( $a['align'] ) {
		$json[] = '"align":"' . $a['align'] . '"';
	}
	if ( $a['class'] ) {
		$json[] = '"className":"' . $a['class'] . '"';
	}
	if ( $style_json ) {
		$json[] = '"style":{' . implode( ',', $style_json ) . '}';
	}
	if ( $a['bg'] ) {
		$json[] = '"backgroundColor":"' . $a['bg'] . '"';
	}
	if ( $a['text'] ) {
		$json[] = '"textColor":"' . $a['text'] . '"';
	}
	if ( $a['size'] ) {
		$json[] = '"fontSize":"' . $a['size'] . '"';
	}
	$json[] = '"layout":' . $a['layout'];
	if ( $a['anchor'] ) {
		$json[] = '"anchor":"' . $a['anchor'] . '"';
	}

	$class = array( 'wp-block-group' );
	if ( $a['align'] ) {
		$class[] = 'align' . $a['align'];
	}
	if ( $a['class'] ) {
		$class[] = $a['class'];
	}
	if ( isset( $a['border']['color'] ) ) {
		$class[] = 'has-border-color';
	}
	if ( $a['text'] ) {
		$class[] = 'has-' . $a['text'] . '-color';
	}
	if ( $a['bg'] ) {
		$class[] = 'has-' . $a['bg'] . '-background-color';
	}
	if ( $a['text'] ) {
		$class[] = 'has-text-color';
	}
	if ( $a['bg'] || $a['gradient'] ) {
		$class[] = 'has-background';
	}
	if ( $a['size'] ) {
		$class[] = 'has-' . $a['size'] . '-font-size';
	}

	$id    = $a['anchor'] ? ' id="' . esc_attr( $a['anchor'] ) . '"' : '';
	$style = $css ? ' style="' . implode( ';', $css ) . '"' : '';

	return '<!-- wp:group {' . implode( ',', $json ) . "} -->\n<div class=\"" . implode( ' ', $class ) . "\"{$id}{$style}>" . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Paragraph with palette colour, font and custom typography.
 *
 * @param string $html Paragraph HTML, already escaped.
 * @param array  $a    Options: color, size (preset slug), family (preset slug), fs (font size), weight, ls, lh, tt, align.
 * @return string
 */
function pumppress_sites_lathe_p( $html, array $a = array() ) {
	$a = wp_parse_args(
		$a,
		array(
			'color'  => '',
			'size'   => '',
			'family' => '',
			'fs'     => '',
			'weight' => '',
			'ls'     => '',
			'lh'     => '',
			'tt'     => '',
			'align'  => '',
		)
	);

	$typo  = array();
	$style = array();
	if ( $a['fs'] ) {
		$typo[]  = '"fontSize":"' . $a['fs'] . '"';
		$style[] = 'font-size:' . $a['fs'];
	}
	if ( $a['weight'] ) {
		$typo[]  = '"fontWeight":"' . $a['weight'] . '"';
		$style[] = 'font-weight:' . $a['weight'];
	}
	if ( $a['ls'] ) {
		$typo[]  = '"letterSpacing":"' . $a['ls'] . '"';
		$style[] = 'letter-spacing:' . $a['ls'];
	}
	if ( $a['lh'] ) {
		$typo[]  = '"lineHeight":"' . $a['lh'] . '"';
		$style[] = 'line-height:' . $a['lh'];
	}
	if ( $a['tt'] ) {
		$typo[]  = '"textTransform":"' . $a['tt'] . '"';
		$style[] = 'text-transform:' . $a['tt'];
	}

	$attrs = array();
	$class = array();
	if ( $a['align'] ) {
		$class[] = 'has-text-align-' . $a['align'];
	}
	if ( $typo ) {
		$attrs[] = '"style":{"typography":{' . implode( ',', $typo ) . '}}';
	}
	if ( $a['color'] ) {
		$attrs[] = '"textColor":"' . $a['color'] . '"';
		$class[] = 'has-' . $a['color'] . '-color has-text-color';
	}
	if ( $a['size'] ) {
		$attrs[] = '"fontSize":"' . $a['size'] . '"';
	}
	if ( $a['family'] ) {
		$attrs[] = '"fontFamily":"' . $a['family'] . '"';
		$class[] = 'has-' . $a['family'] . '-font-family';
	}
	if ( $a['size'] ) {
		$class[] = 'has-' . $a['size'] . '-font-size';
	}

	$attrs = $attrs ? ' {' . implode( ',', $attrs ) . '}' : '';
	$class = $class ? ' class="' . implode( ' ', $class ) . '"' : '';
	$style = $style ? ' style="' . implode( ';', $style ) . '"' : '';
	return "<!-- wp:paragraph{$attrs} -->\n<p{$class}{$style}>" . $html . "</p>\n<!-- /wp:paragraph -->";
}

/**
 * Small uppercase mono label.
 *
 * @param string $text  Text.
 * @param string $color Palette slug.
 * @param string $fs    Font size.
 * @param string $ls    Letter spacing.
 * @return string
 */
function pumppress_sites_lathe_label( $text, $color = 'subtle', $fs = '11px', $ls = '0.12em' ) {
	return pumppress_sites_lathe_p(
		pumppress_sites_text( $text ),
		array(
			'color'  => $color,
			'family' => 'mono',
			'fs'     => $fs,
			'ls'     => $ls,
			'tt'     => 'uppercase',
		)
	);
}

/**
 * Mono cyan eyebrow.
 *
 * @param string $text Text.
 * @return string
 */
function pumppress_sites_lathe_eyebrow( $text ) {
	return pumppress_sites_lathe_label( $text, 'accent', '12px', '0.18em' );
}

/**
 * Heading with HTML content, optional palette colour and font size.
 *
 * @param string $html  Heading HTML, already escaped.
 * @param int    $level Level.
 * @param string $fs    Font size or ''.
 * @param string $color Palette slug or ''.
 * @return string
 */
function pumppress_sites_lathe_heading( $html, $level = 2, $fs = '', $color = '' ) {
	$level = (int) $level;
	$attrs = array();
	$class = array( 'wp-block-heading' );
	if ( 2 !== $level ) {
		$attrs[] = '"level":' . $level;
	}
	if ( $fs ) {
		$attrs[] = '"style":{"typography":{"fontSize":"' . $fs . '"}}';
	}
	if ( $color ) {
		$attrs[] = '"textColor":"' . $color . '"';
		$class[] = 'has-' . $color . '-color has-text-color';
	}
	$attrs = $attrs ? ' {' . implode( ',', $attrs ) . '}' : '';
	$css   = $fs ? ' style="font-size:' . $fs . '"' : '';
	return "<!-- wp:heading{$attrs} -->\n<h{$level} class=\"" . implode( ' ', $class ) . "\"{$css}>" . $html . "</h{$level}>\n<!-- /wp:heading -->";
}

/**
 * Lead paragraph.
 *
 * @param string $text  Text.
 * @param string $color Palette slug.
 * @return string
 */
function pumppress_sites_lathe_lead( $text, $color = 'muted' ) {
	return pumppress_sites_lead( $text, $color );
}

/**
 * Cyan words inside a heading.
 *
 * @param string $text Words.
 * @return string HTML.
 */
function pumppress_sites_lathe_em( $text ) {
	return '<mark style="background-color:transparent" class="has-inline-color has-accent-color">' . pumppress_sites_text( $text ) . '</mark>';
}

/**
 * Calder Precision buttons.
 *
 * @param string $text  Label.
 * @param string $url   Link.
 * @param string $style cyan, line (outline), ghost (white outline on dark).
 * @param string $size  lg (theme size), md or sm.
 * @return string
 */
function pumppress_sites_lathe_button( $text, $url, $style = 'cyan', $size = 'lg' ) {
	if ( 'lg' === $size ) {
		$styles = array(
			'cyan'  => array(),
			'line'  => array( 'outline' => true ),
			'ghost' => array(
				'color'   => 'base',
				'outline' => true,
				'border'  => '#ffffff80',
			),
		);
		return pumppress_sites_button( $text, $url, isset( $styles[ $style ] ) ? $styles[ $style ] : array() );
	}

	$sizes   = array(
		'md' => array( '14px', '22px', '15px' ),
		'sm' => array( '10px', '16px', '14px' ),
	);
	$s       = isset( $sizes[ $size ] ) ? $sizes[ $size ] : $sizes['md'];
	$outline = 'line' === $style;

	return '<!-- wp:button {' . ( $outline ? '"className":"is-style-outline",' : '' ) . '"style":{"spacing":{"padding":{"top":"' . $s[0] . '","bottom":"' . $s[0] . '","left":"' . $s[1] . '","right":"' . $s[1] . '"}},"typography":{"fontSize":"' . $s[2] . '"}}} -->' . "\n"
		. '<div class="wp-block-button' . ( $outline ? ' is-style-outline' : '' ) . '"><a class="wp-block-button__link has-custom-font-size wp-element-button" href="' . esc_url( $url ) . '" style="padding-top:' . $s[0] . ';padding-right:' . $s[1] . ';padding-bottom:' . $s[0] . ';padding-left:' . $s[1] . ';font-size:' . $s[2] . '">' . pumppress_sites_text( $text ) . "</a></div>\n<!-- /wp:button -->";
}

/**
 * Section head: a rule, a mono tag on the left and the heading on the right.
 *
 * @param string $tag   Tag, for example "Sec. 01 / Capability".
 * @param string $title Heading.
 * @param string $lead  Lead or ''.
 * @param bool   $dark  On the steel ground.
 * @return string
 */
function pumppress_sites_lathe_head( $tag, $title, $lead = '', $dark = false ) {
	$text = pumppress_sites_join(
		array(
			pumppress_sites_lathe_heading( pumppress_sites_text( $title ) ),
			$lead ? pumppress_sites_lathe_lead( $lead, $dark ? 'on-steel' : 'muted' ) : '',
		)
	);

	$columns = '<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"10px","left":"28px"}}}} -->' . "\n"
		. '<div class="wp-block-columns"><!-- wp:column {"width":"132px"} -->' . "\n"
		. '<div class="wp-block-column" style="flex-basis:132px">' . pumppress_sites_lathe_label( $tag, $dark ? 'on-steel-soft' : 'subtle', '12px', '0.14em' ) . "</div>\n<!-- /wp:column -->\n\n"
		. "<!-- wp:column -->\n<div class=\"wp-block-column\">" . pumppress_sites_lathe_group( $text, array( 'gap' => '16px' ) ) . "</div>\n<!-- /wp:column --></div>\n<!-- /wp:columns -->";

	return pumppress_sites_lathe_group(
		$columns,
		array(
			'sides' => array( 'top' => array( $dark ? '#ffffff59' : 'var:preset|color|contrast', '2px', 'solid' ) ),
			'pad'   => array( '18px' ),
		)
	);
}

/**
 * Plain section with an optional colour and anchor.
 *
 * @param string $inner  Inner blocks.
 * @param string $bg     surface, steel or ''.
 * @param string $anchor HTML anchor or ''.
 * @return string
 */
function pumppress_sites_lathe_section( $inner, $bg = '', $anchor = '' ) {
	$inner = pumppress_sites_lathe_group( $inner, array( 'align' => 'wide' ) );
	$a     = array(
		'align'  => 'full',
		'mt'     => '0',
		'mb'     => '0',
		'pad'    => array( 'var:preset|spacing|70', '', 'var:preset|spacing|70' ),
		'layout' => '{"type":"constrained"}',
		'anchor' => $anchor,
	);
	if ( 'surface' === $bg ) {
		$a['sides'] = array(
			'top'    => array( 'var:preset|color|line', '1px', 'solid' ),
			'bottom' => array( 'var:preset|color|line', '1px', 'solid' ),
		);
		$a['bg']    = 'surface';
	} elseif ( 'steel' === $bg ) {
		$a['bg']   = 'steel';
		$a['text'] = 'base';
	}
	return pumppress_sites_lathe_group( $inner, $a );
}

/**
 * The faint 20 px drawing grid as a CSS background.
 *
 * @param string $line   Grid line colour.
 * @param string $ground Ground colour.
 * @return string
 */
function pumppress_sites_lathe_grid_bg( $line, $ground ) {
	return 'linear-gradient(' . $line . ' 1px,transparent 1px) 0 0/20px 20px,linear-gradient(90deg,' . $line . ' 1px,transparent 1px) 0 0/20px 20px,' . $ground;
}

/**
 * Steel page header with the drawing grid, for inner pages.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   H1.
 * @param string $lead    Lead.
 * @return string
 */
function pumppress_sites_lathe_page_header( $eyebrow, $title, $lead ) {
	$inner = pumppress_sites_join(
		array(
			pumppress_sites_lathe_eyebrow( $eyebrow ),
			pumppress_sites_lathe_heading( pumppress_sites_text( $title ), 1 ),
			pumppress_sites_lathe_lead( $lead, 'on-steel' ),
		)
	);

	return pumppress_sites_lathe_group(
		pumppress_sites_lathe_group( $inner, array( 'align' => 'wide' ) ),
		array(
			'align'    => 'full',
			'gradient' => pumppress_sites_lathe_grid_bg( '#ffffff12', '#3c4148' ),
			'mt'       => '0',
			'mb'       => '0',
			'pad'      => array( 'var:preset|spacing|60', '', 'var:preset|spacing|60' ),
			'text'     => 'base',
			'layout'   => '{"type":"constrained"}',
		)
	);
}

/**
 * Ink closing band with a cyan button and the phone number.
 *
 * @param string $title  Heading.
 * @param string $text   Mono line under the heading.
 * @param string $button Button label.
 * @return string
 */
function pumppress_sites_lathe_band( $title, $text, $button ) {
	$left = pumppress_sites_lathe_group(
		pumppress_sites_join(
			array(
				pumppress_sites_lathe_heading( pumppress_sites_text( $title ) ),
				pumppress_sites_lathe_p(
					pumppress_sites_text( $text ),
					array(
						'color'  => 'on-steel-soft',
						'family' => 'mono',
						'fs'     => '13px',
						'ls'     => '0.06em',
					)
				),
			)
		),
		array(
			'class' => 'calder-band-text',
			'gap'   => '10px',
		)
	);

	$inner = pumppress_sites_lathe_group(
		$left . "\n\n" . pumppress_sites_buttons(
			array(
				pumppress_sites_lathe_button( $button, pumppress_sites_lathe_url( 'contact' ) ),
				pumppress_sites_lathe_button( pumppress_sites_lathe_phone(), pumppress_sites_lathe_phone_href(), 'ghost' ),
			),
			'0'
		),
		array(
			'align'  => 'wide',
			'gap'    => 'var:preset|spacing|50',
			'layout' => '{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}',
		)
	);

	return pumppress_sites_lathe_group(
		$inner,
		array(
			'align'  => 'full',
			'mt'     => '0',
			'mb'     => '0',
			'pad'    => array( 'var:preset|spacing|60', '', 'var:preset|spacing|60' ),
			'bg'     => 'contrast',
			'text'   => 'base',
			'layout' => '{"type":"constrained"}',
		)
	);
}

/**
 * Accreditations.
 *
 * @return string[]
 */
function pumppress_sites_lathe_accreditations() {
	return array(
		__( 'ISO 9001:2015', 'pumpmedya-sites' ),
		__( 'ISO 14001:2015', 'pumpmedya-sites' ),
		__( 'Fit For Nuclear', 'pumpmedya-sites' ),
		__( 'UKAS traceable inspection', 'pumpmedya-sites' ),
	);
}

/**
 * Materials we cut.
 *
 * @return string[]
 */
function pumppress_sites_lathe_materials() {
	return array(
		__( 'Aluminium 6082 and 7075', 'pumpmedya-sites' ),
		__( 'Stainless 303, 316L, 17-4 PH', 'pumpmedya-sites' ),
		__( 'Inconel 625 and 718', 'pumpmedya-sites' ),
		__( 'Titanium Gr. 2 and Gr. 5', 'pumpmedya-sites' ),
		__( 'EN24T and EN8 steel', 'pumpmedya-sites' ),
		__( 'Tool steel to 62 HRC', 'pumpmedya-sites' ),
		__( 'Carbide K20', 'pumpmedya-sites' ),
		__( 'PEEK, Acetal, Nylon 66', 'pumpmedya-sites' ),
	);
}

/**
 * Sectors we cut for.
 *
 * @return string[]
 */
function pumppress_sites_lathe_sectors() {
	return array(
		__( 'Aerospace subassemblies', 'pumpmedya-sites' ),
		__( 'Rail and rolling stock', 'pumpmedya-sites' ),
		__( 'Medical devices', 'pumpmedya-sites' ),
		__( 'Motorsport', 'pumpmedya-sites' ),
		__( 'Textile machinery', 'pumpmedya-sites' ),
		__( 'Energy and process plant', 'pumpmedya-sites' ),
	);
}

/**
 * Row of outlined mono tags.
 *
 * @param string[] $items Tags.
 * @param bool     $dark  On the steel ground.
 * @param string   $mt    Top margin.
 * @return string
 */
function pumppress_sites_lathe_tags( array $items, $dark = false, $mt = '26px' ) {
	$out = array();
	foreach ( $items as $item ) {
		$out[] = pumppress_sites_lathe_group(
			pumppress_sites_lathe_p(
				pumppress_sites_text( $item ),
				array(
					'color'  => $dark ? 'line' : 'muted',
					'family' => 'mono',
					'fs'     => '12px',
					'ls'     => '0.06em',
					'lh'     => '1.5',
				)
			),
			array(
				'border' => array(
					'color' => $dark ? '#ffffff4d' : 'var:preset|color|line-strong',
					'width' => '1px',
					'style' => 'solid',
				),
				'pad'    => array( '8px', '14px', '8px', '14px' ),
			)
		);
	}

	return pumppress_sites_lathe_group(
		implode( "\n\n", $out ),
		array(
			'mt'     => $mt,
			'gap'    => '8px',
			'layout' => '{"type":"flex","flexWrap":"wrap"}',
		)
	);
}

/**
 * Grid of cells separated by hairlines (1 px gap on a line coloured ground).
 *
 * @param string[] $cells   Cell blocks (each a group with its own ground).
 * @param int      $columns Maximum columns.
 * @param string   $min     Minimum column width.
 * @param string   $mt      Top margin or ''.
 * @param string   $class   Extra class or ''.
 * @return string
 */
function pumppress_sites_lathe_hairline_grid( array $cells, $columns, $min, $mt = '34px', $class = '' ) {
	return pumppress_sites_lathe_group(
		pumppress_sites_grid( implode( "\n\n", $cells ), $columns, $min, '', '1px' ),
		array(
			'class'  => $class,
			'border' => array(
				'color' => 'var:preset|color|line',
				'width' => '1px',
				'style' => 'solid',
			),
			'mt'     => $mt,
			'bg'     => 'line',
		)
	);
}

/**
 * Key figures.
 *
 * @return array<int, array{0: string, 1: string, 2: string}> Number, unit, label.
 */
function pumppress_sites_lathe_figures() {
	return array(
		array( __( '± 0.002', 'pumpmedya-sites' ), __( 'mm', 'pumpmedya-sites' ), __( 'tightest tolerance held on the grinders', 'pumpmedya-sites' ) ),
		array( '24', __( 'h', 'pumpmedya-sites' ), __( 'from drawing to a priced quotation', 'pumpmedya-sites' ) ),
		array( '98.7', '%', __( 'on-time delivery across 2025', 'pumpmedya-sites' ) ),
		array( '31', '', __( 'people, two shifts plus lights-out', 'pumpmedya-sites' ) ),
	);
}

/**
 * Full width figures strip.
 *
 * @return string
 */
function pumppress_sites_lathe_figures_strip() {
	$cells = array();
	foreach ( pumppress_sites_lathe_figures() as $figure ) {
		$number  = pumppress_sites_text( $figure[0] ) . ( $figure[1] ? '<mark style="background-color:transparent" class="has-inline-color has-accent-color">' . pumppress_sites_text( $figure[1] ) . '</mark>' : '' );
		$cells[] = pumppress_sites_lathe_group(
			pumppress_sites_join(
				array(
					pumppress_sites_lathe_p(
						$number,
						array(
							'color'  => 'contrast',
							'family' => 'mono',
							'fs'     => '34px',
							'weight' => '600',
							'ls'     => '-0.02em',
							'lh'     => '1',
						)
					),
					pumppress_sites_lathe_p( pumppress_sites_text( $figure[2] ), array( 'color' => 'muted', 'fs' => '14px' ) ),
				)
			),
			array(
				'pad' => array( '24px', '22px', '24px', '22px' ),
				'gap' => '9px',
				'bg'  => 'surface',
			)
		);
	}

	return pumppress_sites_lathe_group(
		pumppress_sites_grid( implode( "\n\n", $cells ), 4, '13rem', '', '1px' ),
		array(
			'align' => 'full',
			'class' => 'calder-figs',
			'sides' => array(
				'top'    => array( 'var:preset|color|line', '1px', 'solid' ),
				'bottom' => array( 'var:preset|color|line', '1px', 'solid' ),
			),
			'mt'    => '0',
			'mb'    => '0',
			'bg'    => 'line',
		)
	);
}

/**
 * The capability title block on the hero: one details block per process.
 *
 * @return string
 */
function pumppress_sites_lathe_title_block() {
	$axes      = __( 'Axes', 'pumpmedya-sites' );
	$envelope  = __( 'Envelope', 'pumpmedya-sites' );
	$tolerance = __( 'Tolerance', 'pumpmedya-sites' );
	$materials = __( 'Materials', 'pumpmedya-sites' );

	$tabs = array(
		array(
			__( 'Milling', 'pumpmedya-sites' ),
			array(
				array( $axes, __( '5-axis simultaneous, 3 + 2', 'pumpmedya-sites' ) ),
				array( $envelope, __( '1,050 x 850 x 700 mm', 'pumpmedya-sites' ) ),
				array( $tolerance, __( '± 0.008 mm', 'pumpmedya-sites' ) ),
				array( $materials, __( 'Alu, stainless, Inconel, PEEK', 'pumpmedya-sites' ) ),
			),
		),
		array(
			__( 'Turning', 'pumpmedya-sites' ),
			array(
				array( $axes, __( 'Mill-turn, sub-spindle, Y axis', 'pumpmedya-sites' ) ),
				array( $envelope, __( 'Dia. 400 x 1,100 mm, bar to 65 mm', 'pumpmedya-sites' ) ),
				array( $tolerance, __( '± 0.010 mm', 'pumpmedya-sites' ) ),
				array( $materials, __( 'Free cutting steel, brass, titanium', 'pumpmedya-sites' ) ),
			),
		),
		array(
			__( 'Grinding', 'pumpmedya-sites' ),
			array(
				array( $axes, __( 'Cylindrical and surface, CNC dress', 'pumpmedya-sites' ) ),
				array( $envelope, __( 'Dia. 250 x 900 mm between centres', 'pumpmedya-sites' ) ),
				array( $tolerance, __( '± 0.002 mm', 'pumpmedya-sites' ) ),
				array( $materials, __( 'Hardened tool steel to 62 HRC', 'pumpmedya-sites' ) ),
			),
		),
		array(
			__( 'EDM', 'pumpmedya-sites' ),
			array(
				array( $axes, __( 'Wire 4-axis, sinker with C axis', 'pumpmedya-sites' ) ),
				array( $envelope, __( '600 x 400 x 300 mm submerged', 'pumpmedya-sites' ) ),
				array( $tolerance, __( '± 0.003 mm', 'pumpmedya-sites' ) ),
				array( $materials, __( 'Carbide, tool steel, copper electrodes', 'pumpmedya-sites' ) ),
			),
		),
	);

	$bar_text = array(
		'color'  => '',
		'family' => 'mono',
		'fs'     => '11px',
		'ls'     => '0.12em',
		'tt'     => 'uppercase',
	);

	$head = pumppress_sites_lathe_group(
		pumppress_sites_lathe_p( pumppress_sites_text( __( 'Sheet 1 of 1 · Capability', 'pumpmedya-sites' ) ), $bar_text ) . "\n\n"
			. pumppress_sites_lathe_p( pumppress_sites_text( __( 'Scale 1:1', 'pumpmedya-sites' ) ), $bar_text ),
		array(
			'pad'    => array( '9px', '14px', '9px', '14px' ),
			'bg'     => 'contrast',
			'text'   => 'base',
			'layout' => '{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}',
		)
	);

	$details = array();
	foreach ( $tabs as $index => $tab ) {
		$rows = array();
		foreach ( $tab[1] as $row ) {
			$rows[] = pumppress_sites_lathe_group(
				pumppress_sites_lathe_label( $row[0] ) . "\n\n"
					. pumppress_sites_lathe_p(
						pumppress_sites_text( $row[1] ),
						array(
							'color'  => 'contrast',
							'family' => 'mono',
							'fs'     => '15px',
						)
					),
				array(
					'sides'  => array( 'bottom' => array( 'var:preset|color|line', '1px', 'solid' ) ),
					'pad'    => array( '13px', '16px', '13px', '16px' ),
					'gap'    => '14px',
					'layout' => '{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}',
				)
			);
		}
		$inner = pumppress_sites_lathe_group( implode( "\n\n", $rows ), array( 'gap' => '0' ) );

		$attrs     = ( 0 === $index ? '"showContent":true,' : '' ) . '"className":"calder-tab"';
		$details[] = "<!-- wp:details {{$attrs}} -->\n<details class=\"wp-block-details calder-tab\"" . ( 0 === $index ? ' open' : '' ) . '><summary>' . pumppress_sites_text( $tab[0] ) . '</summary>' . $inner . "</details>\n<!-- /wp:details -->";
	}

	$foot_text = array(
		'color'  => 'subtle',
		'family' => 'mono',
		'fs'     => '11px',
		'ls'     => '0.12em',
		'tt'     => 'uppercase',
	);

	$foot = pumppress_sites_lathe_group(
		pumppress_sites_lathe_p( pumppress_sites_text( __( 'Quote in 24 hours', 'pumpmedya-sites' ) ), $foot_text ) . "\n\n"
			. pumppress_sites_lathe_p( pumppress_sites_text( __( 'Lead time 10 working days', 'pumpmedya-sites' ) ), $foot_text ),
		array(
			'pad'    => array( '9px', '14px', '9px', '14px' ),
			'bg'     => 'surface',
			'layout' => '{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}',
		)
	);

	return pumppress_sites_lathe_group(
		$head . "\n\n" . implode( "\n\n", $details ) . "\n\n" . $foot,
		array(
			'class'  => 'calder-tb',
			'border' => array(
				'color' => 'var:preset|color|contrast',
				'width' => '2px',
				'style' => 'solid',
			),
			'gap'    => '0',
			'bg'     => 'base',
		)
	);
}

/**
 * Six capabilities.
 *
 * @return array<int, array<string, string>>
 */
function pumppress_sites_lathe_capabilities() {
	return array(
		array(
			'slug'  => 'milling',
			'title' => __( '5-axis milling', 'pumpmedya-sites' ),
			'spec'  => __( '1,050 x 850 x 700 mm', 'pumpmedya-sites' ),
			'tol'   => __( '± 0.008 mm', 'pumpmedya-sites' ),
			'from'  => __( 'from £72 per hour', 'pumpmedya-sites' ),
			'lead'  => __( '10 working days', 'pumpmedya-sites' ),
			'blurb' => __( 'Simultaneous 5-axis on two machining centres with a 32-station pallet pool. One setting for most housings and manifolds, so the datums never move.', 'pumpmedya-sites' ),
			'quote' => __( 'Quote a 5-axis milling job', 'pumpmedya-sites' ),
			'img'   => 'milling.svg',
		),
		array(
			'slug'  => 'turning',
			'title' => __( 'Mill-turn and bar work', 'pumpmedya-sites' ),
			'spec'  => __( 'Dia. 400 x 1,100 mm', 'pumpmedya-sites' ),
			'tol'   => __( '± 0.010 mm', 'pumpmedya-sites' ),
			'from'  => __( 'from £64 per hour', 'pumpmedya-sites' ),
			'lead'  => __( '8 working days', 'pumpmedya-sites' ),
			'blurb' => __( 'Live tooling and a sub-spindle, so shafts and spigots come off the machine finished on both ends. Bar feed for batches to 20,000 off.', 'pumpmedya-sites' ),
			'quote' => __( 'Quote a mill-turn and bar work job', 'pumpmedya-sites' ),
			'img'   => 'turning.svg',
		),
		array(
			'slug'  => 'grinding',
			'title' => __( 'Precision grinding', 'pumpmedya-sites' ),
			'spec'  => __( 'Dia. 250 x 900 mm', 'pumpmedya-sites' ),
			'tol'   => __( '± 0.002 mm', 'pumpmedya-sites' ),
			'from'  => __( 'from £78 per hour', 'pumpmedya-sites' ),
			'lead'  => __( '6 working days', 'pumpmedya-sites' ),
			'blurb' => __( 'Cylindrical, surface and jig grinding on hardened parts. Where a drawing calls for two microns and a 0.2 Ra finish, this is the department that holds it.', 'pumpmedya-sites' ),
			'quote' => __( 'Quote a precision grinding job', 'pumpmedya-sites' ),
			'img'   => 'grinding.svg',
		),
		array(
			'slug'  => 'edm',
			'title' => __( 'Wire and sinker EDM', 'pumpmedya-sites' ),
			'spec'  => __( '600 x 400 x 300 mm', 'pumpmedya-sites' ),
			'tol'   => __( '± 0.003 mm', 'pumpmedya-sites' ),
			'from'  => __( 'from £69 per hour', 'pumpmedya-sites' ),
			'lead'  => __( '7 working days', 'pumpmedya-sites' ),
			'blurb' => __( 'Square corners, thin webs and carbide details that no cutter will reach. We wire our own electrodes in the toolroom next door.', 'pumpmedya-sites' ),
			'quote' => __( 'Quote a wire and sinker edm job', 'pumpmedya-sites' ),
			'img'   => 'edm.svg',
		),
		array(
			'slug'  => 'toolmaking',
			'title' => __( 'Toolmaking, jigs and fixtures', 'pumpmedya-sites' ),
			'spec'  => __( 'Press tools to 900 mm', 'pumpmedya-sites' ),
			'tol'   => __( 'Fitted by hand', 'pumpmedya-sites' ),
			'from'  => __( 'from £2,400 per tool', 'pumpmedya-sites' ),
			'lead'  => __( '4 to 8 weeks', 'pumpmedya-sites' ),
			'blurb' => __( 'Press tools, mould inserts, welding jigs and inspection fixtures. Forty-seven years of toolroom notes sit behind every one of them.', 'pumpmedya-sites' ),
			'quote' => __( 'Quote a toolmaking, jigs and fixtures job', 'pumpmedya-sites' ),
			'img'   => 'toolmaking.svg',
		),
		array(
			'slug'  => 'inspection',
			'title' => __( 'Inspection and metrology', 'pumpmedya-sites' ),
			'spec'  => __( 'CMM 900 x 700 x 600 mm', 'pumpmedya-sites' ),
			'tol'   => __( '1.8 + L/350 µm', 'pumpmedya-sites' ),
			'from'  => __( 'from £58 per hour', 'pumpmedya-sites' ),
			'lead'  => __( 'with every batch', 'pumpmedya-sites' ),
			'blurb' => __( 'A temperature controlled room at 20 degrees, a CMM, a shadowgraph and a surface tester. Reports come as PDF and CSV, not a scribbled note.', 'pumpmedya-sites' ),
			'quote' => __( 'Quote a inspection and metrology job', 'pumpmedya-sites' ),
			'img'   => 'inspection.svg',
		),
	);
}

/**
 * Envelope and tolerance cells.
 *
 * @param string $spec Envelope.
 * @param string $tol  Tolerance.
 * @return string
 */
function pumppress_sites_lathe_spec( $spec, $tol ) {
	$cells = array();
	foreach ( array( array( __( 'Envelope', 'pumpmedya-sites' ), $spec ), array( __( 'Tolerance', 'pumpmedya-sites' ), $tol ) ) as $pair ) {
		$cells[] = pumppress_sites_lathe_group(
			pumppress_sites_lathe_label( $pair[0], 'subtle', '10px' ) . "\n\n"
				. pumppress_sites_lathe_p(
					pumppress_sites_text( $pair[1] ),
					array(
						'family' => 'mono',
						'fs'     => '12px',
						'weight' => '600',
						'lh'     => '1.5',
					)
				),
			array(
				'pad' => array( '8px', '10px', '8px', '10px' ),
				'gap' => '3px',
				'bg'  => 'base',
			)
		);
	}

	return pumppress_sites_lathe_group(
		pumppress_sites_grid( implode( "\n\n", $cells ), 2, '7rem', '', '1px' ),
		array(
			'class'  => 'calder-spec',
			'border' => array(
				'color' => 'var:preset|color|line',
				'width' => '1px',
				'style' => 'solid',
			),
			'bg'     => 'line',
		)
	);
}

/**
 * Capability cards for the home page.
 *
 * @return string
 */
function pumppress_sites_lathe_capability_cards() {
	$out = array();
	foreach ( pumppress_sites_lathe_capabilities() as $cap ) {
		$foot = pumppress_sites_lathe_group(
			pumppress_sites_lathe_p(
				pumppress_sites_text( $cap['from'] ),
				array(
					'color'  => 'accent-deep',
					'family' => 'mono',
					'fs'     => '14px',
					'weight' => '600',
				)
			) . "\n\n"
			. pumppress_sites_lathe_p(
				pumppress_sites_text( $cap['lead'] ),
				array(
					'color'  => 'subtle',
					'family' => 'mono',
					'fs'     => '12px',
					'ls'     => '0.06em',
				)
			),
			array(
				'sides'  => array( 'top' => array( 'var:preset|color|line', '1px', 'solid' ) ),
				'pad'    => array( '12px' ),
				'layout' => '{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}',
			)
		);

		$body = pumppress_sites_lathe_group(
			pumppress_sites_join(
				array(
					pumppress_sites_lathe_heading( '<a href="' . esc_url( pumppress_sites_lathe_url( 'capabilities' ) . '#' . $cap['slug'] ) . '">' . pumppress_sites_text( $cap['title'] ) . '</a>', 3 ),
					pumppress_sites_lathe_spec( $cap['spec'], $cap['tol'] ),
					pumppress_sites_paragraph( pumppress_sites_text( $cap['blurb'] ), 'muted', 'small' ),
					$foot,
				)
			),
			array(
				'class' => 'calder-card-body',
				'pad'   => array( '20px', '20px', '22px', '20px' ),
				'gap'   => '10px',
			)
		);

		$out[] = pumppress_sites_lathe_group(
			pumppress_sites_lathe_image( $cap['img'], $cap['title'], '16/10' ) . "\n\n" . $body,
			array(
				'class'  => 'calder-card',
				'border' => array(
					'color' => 'var:preset|color|line',
					'width' => '1px',
					'style' => 'solid',
				),
				'gap'    => '0',
				'bg'     => 'base',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '17rem', '', '20px' );
}

/**
 * Capability rows for the capabilities page.
 *
 * @return string
 */
function pumppress_sites_lathe_capability_rows() {
	$out = array();
	foreach ( pumppress_sites_lathe_capabilities() as $cap ) {
		$middle = pumppress_sites_join(
			array(
				pumppress_sites_lathe_heading( pumppress_sites_text( $cap['title'] ), 3 ),
				pumppress_sites_paragraph( pumppress_sites_text( $cap['blurb'] ), 'muted', '' ),
				pumppress_sites_lathe_spec( $cap['spec'], $cap['tol'] ),
				pumppress_sites_buttons( array( pumppress_sites_lathe_button( $cap['quote'], pumppress_sites_lathe_url( 'contact' ), 'line', 'sm' ) ), '30' ),
			)
		);

		$meta = pumppress_sites_lathe_group(
			pumppress_sites_join(
				array(
					pumppress_sites_lathe_p(
						pumppress_sites_text( $cap['from'] ),
						array(
							'color'  => 'accent-deep',
							'family' => 'mono',
							'fs'     => '18px',
							'weight' => '600',
							'lh'     => '1.4',
						)
					),
					pumppress_sites_lathe_p(
						pumppress_sites_text( $cap['lead'] ),
						array(
							'color'  => 'contrast',
							'family' => 'mono',
							'fs'     => '14px',
						)
					),
					pumppress_sites_lathe_p(
						pumppress_sites_text( __( 'Typical lead time from order', 'pumpmedya-sites' ) ),
						array(
							'color'  => 'subtle',
							'family' => 'mono',
							'fs'     => '12px',
						)
					),
				)
			),
			array(
				'class' => 'calder-row-meta',
				'sides' => array( 'left' => array( 'var:preset|color|line', '1px', 'solid' ) ),
				'pad'   => array( '', '', '', '20px' ),
				'gap'   => '8px',
			)
		);

		$columns = '<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"18px","left":"32px"}}}} -->' . "\n"
			. '<div class="wp-block-columns"><!-- wp:column {"width":"27%"} -->' . "\n"
			. '<div class="wp-block-column" style="flex-basis:27%">' . pumppress_sites_lathe_image( $cap['img'], $cap['title'], '16/10' ) . "</div>\n<!-- /wp:column -->\n\n"
			. '<!-- wp:column {"width":"55%"} -->' . "\n"
			. '<div class="wp-block-column" style="flex-basis:55%">' . $middle . "</div>\n<!-- /wp:column -->\n\n"
			. '<!-- wp:column {"width":"18%"} -->' . "\n"
			. '<div class="wp-block-column" style="flex-basis:18%">' . $meta . "</div>\n<!-- /wp:column --></div>\n<!-- /wp:columns -->";

		$out[] = pumppress_sites_lathe_group(
			$columns,
			array(
				'class'  => 'calder-row',
				'sides'  => array( 'bottom' => array( 'var:preset|color|line', '1px', 'solid' ) ),
				'pad'    => array( '30px', '', '30px' ),
				'anchor' => $cap['slug'],
			)
		);
	}

	return pumppress_sites_lathe_group( implode( "\n\n", $out ), array( 'gap' => '0' ) );
}

/**
 * Inspection data.
 *
 * @return array<int, array{0: string, 1: string}>
 */
function pumppress_sites_lathe_inspection() {
	return array(
		array( __( 'CMM volumetric accuracy', 'pumpmedya-sites' ), __( '1.8 + L/350 µm', 'pumpmedya-sites' ) ),
		array( __( 'Metrology room', 'pumpmedya-sites' ), __( '20 °C ± 1, humidity logged', 'pumpmedya-sites' ) ),
		array( __( 'Surface finish', 'pumpmedya-sites' ), __( 'Ra 0.02 to 100 µm', 'pumpmedya-sites' ) ),
		array( __( 'Reporting', 'pumpmedya-sites' ), __( 'PDF, CSV, ballooned drawing', 'pumpmedya-sites' ) ),
		array( __( 'First article', 'pumpmedya-sites' ), __( 'AS9102 style, on request', 'pumpmedya-sites' ) ),
		array( __( 'Gauge calibration', 'pumpmedya-sites' ), __( 'UKAS traceable, 12 month cycle', 'pumpmedya-sites' ) ),
	);
}

/**
 * Inspection data as a hairline grid.
 *
 * @param string $mt  Top margin.
 * @param string $min Minimum column width.
 * @return string
 */
function pumppress_sites_lathe_inspection_grid( $mt = '34px', $min = '14rem' ) {
	$cells = array();
	foreach ( pumppress_sites_lathe_inspection() as $pair ) {
		$cells[] = pumppress_sites_lathe_group(
			pumppress_sites_lathe_label( $pair[0] ) . "\n\n"
				. pumppress_sites_lathe_p(
					pumppress_sites_text( $pair[1] ),
					array(
						'family' => 'mono',
						'fs'     => '16px',
						'lh'     => '1.5',
					)
				),
			array(
				'pad' => array( '18px', '20px', '18px', '20px' ),
				'gap' => '6px',
				'bg'  => 'base',
			)
		);
	}

	return pumppress_sites_lathe_hairline_grid( $cells, 3, $min, $mt );
}

/**
 * Tolerance bands: what a tolerance compares with and which department
 * runs it.
 *
 * @return string
 */
function pumppress_sites_lathe_tolerance_card() {
	$refs = array(
		array( __( '2 µm', 'pumpmedya-sites' ), __( 'What we hold on the grinders', 'pumpmedya-sites' ) ),
		array( __( '8 µm', 'pumpmedya-sites' ), __( 'Typical 5-axis milled feature', 'pumpmedya-sites' ) ),
		array( __( '70 µm', 'pumpmedya-sites' ), __( 'A human hair', 'pumpmedya-sites' ) ),
		array( __( '100 µm', 'pumpmedya-sites' ), __( 'A sheet of copier paper', 'pumpmedya-sites' ) ),
	);

	$ref_cells = array();
	foreach ( $refs as $ref ) {
		$ref_cells[] = pumppress_sites_lathe_group(
			pumppress_sites_lathe_p(
				pumppress_sites_text( $ref[0] ),
				array(
					'color'  => 'contrast',
					'family' => 'mono',
					'fs'     => '15px',
					'weight' => '600',
				)
			) . "\n\n"
			. pumppress_sites_lathe_p( pumppress_sites_text( $ref[1] ), array( 'color' => 'muted', 'fs' => '13px', 'lh' => '1.4' ) ),
			array(
				'sides' => array( 'top' => array( 'var:preset|color|accent', '2px', 'solid' ) ),
				'pad'   => array( '10px' ),
				'gap'   => '3px',
			)
		);
	}

	$bands = array(
		array( __( '± 0.002 mm', 'pumpmedya-sites' ), __( 'Ground and inspected in the metrology room.', 'pumpmedya-sites' ) ),
		array( __( '± 0.008 mm', 'pumpmedya-sites' ), __( 'Milled in one setting, probed on the machine.', 'pumpmedya-sites' ) ),
		array( __( '± 0.025 mm', 'pumpmedya-sites' ), __( 'Standard machining, first-off measured.', 'pumpmedya-sites' ) ),
		array( __( '± 0.100 mm', 'pumpmedya-sites' ), __( 'Comfortable. We would quote this as a straight run.', 'pumpmedya-sites' ) ),
	);

	$band_rows = array();
	foreach ( $bands as $band ) {
		$band_rows[] = pumppress_sites_lathe_group(
			pumppress_sites_lathe_p(
				pumppress_sites_text( $band[0] ),
				array(
					'color'  => 'contrast',
					'family' => 'mono',
					'fs'     => '15px',
					'weight' => '600',
				)
			) . "\n\n"
			. pumppress_sites_paragraph( pumppress_sites_text( $band[1] ), 'muted', '' ),
			array(
				'class' => 'calder-band-row',
				'sides' => array( 'left' => array( 'var:preset|color|accent', '3px', 'solid' ) ),
				'pad'   => array( '', '', '', '14px' ),
				'gap'   => '2px',
			)
		);
	}

	return pumppress_sites_lathe_group(
		pumppress_sites_grid( implode( "\n\n", $ref_cells ), 4, '7rem', '', '12px' ) . "\n\n"
			. pumppress_sites_lathe_group( implode( "\n\n", $band_rows ), array( 'gap' => '16px' ) ),
		array(
			'border' => array(
				'color' => 'var:preset|color|line',
				'width' => '1px',
				'style' => 'solid',
			),
			'pad'    => array( '24px', '24px', '24px', '24px' ),
			'gap'    => '24px',
			'bg'     => 'base',
		)
	);
}

/**
 * The quotation request card (replaces the drawing upload form).
 *
 * @return string
 */
function pumppress_sites_lathe_rfq_card() {
	$email = pumppress_sites_lathe_email();

	$zone = pumppress_sites_lathe_group(
		pumppress_sites_lathe_p(
			'<a href="' . esc_url( 'mailto:' . $email ) . '">' . pumppress_sites_text( $email ) . '</a>',
			array(
				'color'  => 'contrast',
				'fs'     => '17px',
				'weight' => '600',
				'align'  => 'center',
			)
		) . "\n\n"
		. pumppress_sites_lathe_p(
			pumppress_sites_text( __( 'STEP, IGES, Parasolid, DXF or PDF. Up to 6 files.', 'pumpmedya-sites' ) ),
			array(
				'color'  => 'subtle',
				'family' => 'mono',
				'fs'     => '12px',
				'align'  => 'center',
			)
		),
		array(
			'border' => array(
				'color' => 'var:preset|color|line-strong',
				'width' => '2px',
				'style' => 'dashed',
			),
			'pad'    => array( '26px', '20px', '26px', '20px' ),
			'gap'    => '8px',
			'bg'     => 'surface',
		)
	);

	return pumppress_sites_lathe_group(
		pumppress_sites_join(
			array(
				$zone,
				pumppress_sites_buttons(
					array(
						pumppress_sites_lathe_button( __( 'Request a quotation', 'pumpmedya-sites' ), 'mailto:' . $email ),
						pumppress_sites_lathe_button( pumppress_sites_lathe_phone(), pumppress_sites_lathe_phone_href(), 'line' ),
					),
					'0'
				),
				pumppress_sites_lathe_p( pumppress_sites_text( __( 'Priced within 24 hours on working days. Drawings are treated as confidential and are never shared outside the estimating team.', 'pumpmedya-sites' ) ), array( 'color' => 'muted', 'fs' => '13px' ) ),
			)
		),
		array(
			'border' => array(
				'color' => 'var:preset|color|contrast',
				'width' => '2px',
				'style' => 'solid',
			),
			'pad'    => array( '22px', '22px', '22px', '22px' ),
			'gap'    => '16px',
			'bg'     => 'base',
			'text'   => 'contrast',
		)
	);
}

/**
 * Route steps.
 *
 * @return string
 */
function pumppress_sites_lathe_steps() {
	$steps = array(
		array( __( 'Send the drawing', 'pumpmedya-sites' ), __( 'STEP, IGES, Parasolid or a PDF with dimensions. One part or a full assembly bill of materials.', 'pumpmedya-sites' ) ),
		array( __( 'Quotation in 24 hours', 'pumpmedya-sites' ), __( 'Priced per batch with the process route written out, so you can see where the hours go.', 'pumpmedya-sites' ) ),
		array( __( 'Programming and proving', 'pumpmedya-sites' ), __( 'Toolpaths simulated against the machine model. First-off is measured before the batch runs.', 'pumpmedya-sites' ) ),
		array( __( 'Machining and inspection', 'pumpmedya-sites' ), __( 'In-process probing on the machine, then final inspection in the metrology room at 20 degrees.', 'pumpmedya-sites' ) ),
		array( __( 'Certified and delivered', 'pumpmedya-sites' ), __( 'Dimensional report, material certificate and delivery note. Free issue back to your line or ours.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $steps as $index => $step ) {
		$out[] = pumppress_sites_lathe_group(
			pumppress_sites_join(
				array(
					pumppress_sites_lathe_label( sprintf( '%02d', $index + 1 ), 'accent-deep', '12px', '0.14em' ),
					pumppress_sites_lathe_heading( pumppress_sites_text( $step[0] ), 3, '18px' ),
					pumppress_sites_lathe_p( pumppress_sites_text( $step[1] ), array( 'color' => 'muted', 'fs' => '14px' ) ),
				)
			),
			array(
				'sides' => array( 'right' => array( 'var:preset|color|line', '1px', 'solid' ) ),
				'pad'   => array( '20px', '20px', '4px' ),
				'gap'   => '8px',
			)
		);
	}

	return pumppress_sites_lathe_group(
		pumppress_sites_grid( implode( "\n\n", $out ), 5, '11rem', '', '0px' ),
		array(
			'class' => 'calder-steps',
			'sides' => array( 'top' => array( 'var:preset|color|contrast', '2px', 'solid' ) ),
			'mt'    => '38px',
		)
	);
}

/**
 * Parts off the floor.
 *
 * @return array<int, array<string, string>>
 */
function pumppress_sites_lathe_parts() {
	return array(
		array( 'title' => __( 'Hydraulic manifold', 'pumpmedya-sites' ), 'sector' => __( 'Energy', 'pumpmedya-sites' ), 'material' => __( 'EN 1.4404 stainless', 'pumpmedya-sites' ), 'tol' => __( '± 0.010 mm', 'pumpmedya-sites' ), 'batch' => __( '120 off', 'pumpmedya-sites' ), 'img' => 'part-manifold.svg' ),
		array( 'title' => __( 'Turbine bearing housing', 'pumpmedya-sites' ), 'sector' => __( 'Aerospace', 'pumpmedya-sites' ), 'material' => __( 'Inconel 718', 'pumpmedya-sites' ), 'tol' => __( '± 0.008 mm', 'pumpmedya-sites' ), 'batch' => __( '24 off', 'pumpmedya-sites' ), 'img' => 'part-housing.svg' ),
		array( 'title' => __( 'Ground spindle shaft', 'pumpmedya-sites' ), 'sector' => __( 'Textile machinery', 'pumpmedya-sites' ), 'material' => __( 'EN24T, 58 HRC', 'pumpmedya-sites' ), 'tol' => __( '± 0.002 mm', 'pumpmedya-sites' ), 'batch' => __( '400 off', 'pumpmedya-sites' ), 'img' => 'part-shaft.svg' ),
		array( 'title' => __( 'Wire-cut punch set', 'pumpmedya-sites' ), 'sector' => __( 'Toolroom', 'pumpmedya-sites' ), 'material' => __( 'Carbide K20', 'pumpmedya-sites' ), 'tol' => __( '± 0.003 mm', 'pumpmedya-sites' ), 'batch' => __( '8 off', 'pumpmedya-sites' ), 'img' => 'part-punch.svg' ),
		array( 'title' => __( 'Surgical instrument jaw', 'pumpmedya-sites' ), 'sector' => __( 'Medical devices', 'pumpmedya-sites' ), 'material' => __( 'Titanium Gr. 5', 'pumpmedya-sites' ), 'tol' => __( '± 0.005 mm', 'pumpmedya-sites' ), 'batch' => __( '600 off', 'pumpmedya-sites' ), 'img' => 'part-jaw.svg' ),
		array( 'title' => __( 'Brake caliper prototype', 'pumpmedya-sites' ), 'sector' => __( 'Motorsport', 'pumpmedya-sites' ), 'material' => __( '7075-T6 aluminium', 'pumpmedya-sites' ), 'tol' => __( '± 0.015 mm', 'pumpmedya-sites' ), 'batch' => __( '4 off', 'pumpmedya-sites' ), 'img' => 'part-caliper.svg' ),
		array( 'title' => __( 'Rail coupling pin', 'pumpmedya-sites' ), 'sector' => __( 'Rail', 'pumpmedya-sites' ), 'material' => __( 'EN 1.7225, nitrided', 'pumpmedya-sites' ), 'tol' => __( '± 0.012 mm', 'pumpmedya-sites' ), 'batch' => __( '1,800 off', 'pumpmedya-sites' ), 'img' => 'part-pin.svg' ),
		array( 'title' => __( 'Weld fixture, chassis', 'pumpmedya-sites' ), 'sector' => __( 'Motorsport', 'pumpmedya-sites' ), 'material' => __( 'Tool steel and alu plate', 'pumpmedya-sites' ), 'tol' => __( 'Fitted by hand', 'pumpmedya-sites' ), 'batch' => __( '1 off', 'pumpmedya-sites' ), 'img' => 'part-fixture.svg' ),
		array( 'title' => __( 'Vacuum chamber flange', 'pumpmedya-sites' ), 'sector' => __( 'Energy', 'pumpmedya-sites' ), 'material' => __( '316L stainless', 'pumpmedya-sites' ), 'tol' => __( '± 0.006 mm', 'pumpmedya-sites' ), 'batch' => __( '60 off', 'pumpmedya-sites' ), 'img' => 'part-flange.svg' ),
	);
}

/**
 * Part cards.
 *
 * @param int  $count       Number of parts from the top.
 * @param bool $with_sector Show the sector row.
 * @return string
 */
function pumppress_sites_lathe_part_cards( $count = 9, $with_sector = true ) {
	$out = array();
	foreach ( array_slice( pumppress_sites_lathe_parts(), 0, $count ) as $part ) {
		$meta = array();
		if ( $with_sector ) {
			$meta[] = array( __( 'Sector', 'pumpmedya-sites' ), $part['sector'] );
		}
		$meta[] = array( __( 'Material', 'pumpmedya-sites' ), $part['material'] );
		$meta[] = array( __( 'Tolerance', 'pumpmedya-sites' ), $part['tol'] );
		$meta[] = array( __( 'Batch', 'pumpmedya-sites' ), $part['batch'] );

		$rows = array();
		foreach ( $meta as $pair ) {
			$rows[] = pumppress_sites_lathe_group(
				pumppress_sites_lathe_label( $pair[0], 'subtle', '10px', '0.1em' ) . "\n\n"
					. pumppress_sites_lathe_p(
						pumppress_sites_text( $pair[1] ),
						array(
							'color'  => 'muted',
							'family' => 'mono',
							'fs'     => '12px',
							'align'  => 'right',
						)
					),
				array(
					'sides'  => array( 'bottom' => array( 'var:preset|color|line-strong', '1px', 'dotted' ) ),
					'pad'    => array( '', '', '4px' ),
					'gap'    => '12px',
					'layout' => '{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}',
				)
			);
		}

		$caption = pumppress_sites_lathe_group(
			pumppress_sites_lathe_heading( pumppress_sites_text( $part['title'] ), 3, '18px' ) . "\n\n"
				. pumppress_sites_lathe_group( implode( "\n\n", $rows ), array( 'gap' => '5px' ) ),
			array(
				'pad' => array( '16px', '18px', '18px', '18px' ),
				'gap' => '12px',
			)
		);

		$out[] = pumppress_sites_lathe_group(
			pumppress_sites_lathe_image( $part['img'], $part['title'] ) . "\n\n" . $caption,
			array(
				'border' => array(
					'color' => 'var:preset|color|line',
					'width' => '1px',
					'style' => 'solid',
				),
				'gap'    => '0',
				'bg'     => 'base',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '17rem', '', '20px' );
}

/**
 * Contact details: label and value rows.
 *
 * @return string
 */
function pumppress_sites_lathe_contact_list() {
	$email = pumppress_sites_lathe_email();
	$pairs = array(
		array( __( 'Phone', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_lathe_phone_href() ) . '">' . pumppress_sites_text( pumppress_sites_lathe_phone() ) . '</a>' ),
		array( __( 'Email', 'pumpmedya-sites' ), '<a href="' . esc_url( 'mailto:' . $email ) . '">' . pumppress_sites_text( $email ) . '</a>' ),
		array( __( 'Works', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Unit 9, Colne Valley Works, Milnsbridge, Huddersfield HD3 4LN', 'pumpmedya-sites' ) ) ),
		array( __( 'Hours', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Mon to Thu 07:00 to 17:30, Fri 07:00 to 13:00. Two shifts, lights-out overnight.', 'pumpmedya-sites' ) ) ),
		array( __( 'Deliveries', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Goods-in at the rear of the unit, 07:30 to 16:00. Forklift on site, no booking needed under a pallet.', 'pumpmedya-sites' ) ) ),
		array( __( 'Accreditation', 'pumpmedya-sites' ), pumppress_sites_text( implode( ', ', pumppress_sites_lathe_accreditations() ) ) ),
	);

	$out = array();
	foreach ( $pairs as $pair ) {
		$out[] = pumppress_sites_lathe_group(
			pumppress_sites_lathe_label( $pair[0] ) . "\n\n" . pumppress_sites_paragraph( $pair[1], '', '' ),
			array(
				'sides'  => array( 'bottom' => array( 'var:preset|color|line', '1px', 'solid' ) ),
				'pad'    => array( '14px', '', '14px' ),
				'gap'    => '16px',
				'layout' => '{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}',
			)
		);
	}

	return pumppress_sites_lathe_group(
		implode( "\n\n", $out ),
		array(
			'class' => 'calder-contact-list',
			'sides' => array( 'top' => array( 'var:preset|color|line', '1px', 'solid' ) ),
			'mt'    => '26px',
			'gap'   => '0',
		)
	);
}

/**
 * Map placeholder.
 *
 * @return string
 */
function pumppress_sites_lathe_map() {
	return pumppress_sites_lathe_group(
		pumppress_sites_lathe_label( __( 'Google Map embed goes here', 'pumpmedya-sites' ), 'subtle', '12px', '0.14em' ),
		array(
			'border' => array(
				'color' => 'var:preset|color|line-strong',
				'width' => '1px',
				'style' => 'dashed',
			),
			'min'    => '300px',
			'mt'     => '26px',
			'bg'     => 'surface',
			'layout' => '{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}',
		)
	);
}

/**
 * Split: two columns, stacked on small screens, vertically centred.
 *
 * @param string $left  Left blocks.
 * @param string $right Right blocks.
 * @param string $align center or top.
 * @return string
 */
function pumppress_sites_lathe_split( $left, $right, $align = 'center' ) {
	return pumppress_sites_columns( $left, $right, '50%', $align );
}
