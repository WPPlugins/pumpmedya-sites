<?php
/**
 * Weld (Tyne Fabrications): content and site specific sections used by the
 * Weld patterns.
 *
 * Generic pieces (sections, headings, buttons, grids, columns, images) come
 * from the shared library in includes/blocks.php; this file holds only the
 * Tyne Fabrications content and its colour choices. Everything returns block
 * markup in the form the block editor saves, so a page opened and saved in
 * the editor without changes keeps the same content. Text is translatable and
 * escaped here; the patterns print the result.
 *
 * Tyne Fabrications is a fictional business. Every name, number,
 * certificate, client and project is invented for the demo.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

if ( function_exists( 'pumppress_sites_weld_services' ) ) {
	return;
}

/**
 * Phone number shown on the site.
 *
 * @return string
 */
function pumppress_sites_weld_phone() {
	return '0191 253 4780';
}

/**
 * Phone link.
 *
 * @return string
 */
function pumppress_sites_weld_phone_href() {
	return 'tel:+441912534780';
}

/**
 * Drawings email address.
 *
 * @return string
 */
function pumppress_sites_weld_email() {
	return 'drawings@tynefabrications.example';
}

/**
 * Works address.
 *
 * @return string
 */
function pumppress_sites_weld_address() {
	return __( 'Bay 3, Walker Riverside Industrial Park, Newcastle upon Tyne NE6 3PF', 'pumpmedya-sites' );
}

/**
 * Shop hours.
 *
 * @return string
 */
function pumppress_sites_weld_hours() {
	return __( 'Mon to Thu 06:30 to 17:00, Fri 06:30 to 13:30', 'pumpmedya-sites' );
}

/**
 * Years fabricating (since 1986).
 *
 * @return string
 */
function pumppress_sites_weld_years() {
	return (string) ( (int) gmdate( 'Y' ) - 1986 );
}

/**
 * URL of an imported Weld page.
 *
 * @param string $page Page slug from site.json.
 * @return string
 */
function pumppress_sites_weld_url( $page ) {
	return pumppress_sites_page_url( 'weld', $page );
}

/**
 * Image block for a Weld image.
 *
 * @param string $file   File in images/.
 * @param string $alt    Alt text.
 * @param string $ratio  Aspect ratio.
 * @param string $radius Border radius or ''.
 * @return string
 */
function pumppress_sites_weld_image( $file, $alt, $ratio = '4/3', $radius = '' ) {
	return pumppress_sites_image( 'weld', $file, $alt, $ratio, $radius );
}


/**
 * Spacing value for block JSON and for inline CSS: a preset number such as
 * "50" becomes the preset, anything else is used as is.
 *
 * @param string $value Preset number or CSS length.
 * @param bool   $css   True for the inline CSS form.
 * @return string
 */
function pumppress_sites_weld_space( $value, $css = false ) {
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
function pumppress_sites_weld_color( $color, $css = false ) {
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
function pumppress_sites_weld_group( $inner, array $a = array() ) {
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
		$border[]  = '"color":"' . pumppress_sites_weld_color( $a['border']['color'] ) . '"';
		$border[]  = '"width":"' . $a['border']['width'] . '"';
		$border[]  = '"style":"' . $a['border']['style'] . '"';
		$classes[] = 'has-border-color';
		$css[]     = 'border-color:' . pumppress_sites_weld_color( $a['border']['color'], true );
		$css[]     = 'border-style:' . $a['border']['style'];
		$css[]     = 'border-width:' . $a['border']['width'];
	}
	foreach ( $a['sides'] as $side => $edge ) {
		$border[] = '"' . $side . '":{"color":"' . pumppress_sites_weld_color( $edge[0] ) . '","style":"' . $edge[1] . '","width":"' . $edge[2] . '"}';
		$css[]    = 'border-' . $side . '-color:' . pumppress_sites_weld_color( $edge[0], true );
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
			$margin[] = '"top":"' . pumppress_sites_weld_space( $a['mt'] ) . '"';
			$css[]    = 'margin-top:' . pumppress_sites_weld_space( $a['mt'], true );
		}
		if ( '' !== $a['mb'] ) {
			$margin[] = '"bottom":"' . pumppress_sites_weld_space( $a['mb'] ) . '"';
			$css[]    = 'margin-bottom:' . pumppress_sites_weld_space( $a['mb'], true );
		}
		$spacing[] = '"margin":{' . implode( ',', $margin ) . '}';
	}
	if ( $a['pad'] ) {
		$pad = array();
		foreach ( array( 'top', 'bottom', 'left', 'right' ) as $side ) {
			if ( isset( $a['pad'][ $side ] ) ) {
				$pad[] = '"' . $side . '":"' . pumppress_sites_weld_space( $a['pad'][ $side ] ) . '"';
			}
		}
		$spacing[] = '"padding":{' . implode( ',', $pad ) . '}';
		foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {
			if ( isset( $a['pad'][ $side ] ) ) {
				$css[] = 'padding-' . $side . ':' . pumppress_sites_weld_space( $a['pad'][ $side ], true );
			}
		}
	}
	if ( '' !== $a['gap'] ) {
		$spacing[] = '"blockGap":"' . pumppress_sites_weld_space( $a['gap'] ) . '"';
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
function pumppress_sites_weld_p( $html, array $a = array() ) {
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
function pumppress_sites_weld_h( $html, $level = 3, $fs = '', $color = '' ) {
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
 * Words shown in safety orange inside a heading.
 *
 * @param string $text Text.
 * @return string
 */
function pumppress_sites_weld_em( $text ) {
	return '<mark style="background-color:transparent" class="has-inline-color has-accent-color">' . pumppress_sites_text( $text ) . '</mark>';
}

/**
 * Condensed orange eyebrow above a heading.
 *
 * @param string $text Text.
 * @return string
 */
function pumppress_sites_weld_eyebrow( $text ) {
	return pumppress_sites_weld_p(
		pumppress_sites_text( $text ),
		array(
			'color'  => 'accent',
			'family' => 'display',
			'fs'     => '17px',
			'ls'     => '0.2em',
			'tt'     => 'uppercase',
			'lh'     => '1.2',
		)
	);
}

/**
 * Eyebrow, heading and lead.
 *
 * @param string $eyebrow    Eyebrow.
 * @param string $title      Heading.
 * @param string $lead       Lead or ''.
 * @param string $lead_color Palette slug for the lead.
 * @return string
 */
function pumppress_sites_weld_intro( $eyebrow, $title, $lead = '', $lead_color = 'muted' ) {
	return pumppress_sites_join(
		array(
			pumppress_sites_weld_eyebrow( $eyebrow ),
			pumppress_sites_heading( $title ),
			$lead ? pumppress_sites_lead( $lead, $lead_color ) : '',
		)
	);
}

/**
 * Weld button styles on top of the shared button.
 *
 * @param string $text  Label.
 * @param string $url   Link.
 * @param string $style orange, black, line (ink outline) or ghost (white outline on black).
 * @return string
 */
function pumppress_sites_weld_button( $text, $url, $style = 'orange' ) {
	$styles = array(
		'orange' => array(),
		'black'  => array(
			'background' => 'black',
			'color'      => 'base',
		),
		'line'   => array( 'outline' => true ),
		'ghost'  => array(
			'color'   => 'base',
			'outline' => true,
			'border'  => '#ffffff80',
		),
	);

	return pumppress_sites_button( $text, $url, isset( $styles[ $style ] ) ? $styles[ $style ] : array() );
}

/**
 * Black page header for inner pages with an orange rule under it.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   H1.
 * @param string $lead    Lead.
 * @return string
 */
function pumppress_sites_weld_page_header( $eyebrow, $title, $lead ) {
	$inner = pumppress_sites_weld_group(
		pumppress_sites_join(
			array(
				pumppress_sites_weld_eyebrow( $eyebrow ),
				pumppress_sites_heading( $title, 1 ),
				pumppress_sites_lead( $lead, 'on-black' ),
			)
		),
		array( 'align' => 'wide' )
	);

	return pumppress_sites_weld_group(
		$inner,
		array(
			'align'  => 'full',
			'bg'     => 'black',
			'text'   => 'base',
			'sides'  => array( 'bottom' => array( 'accent', 'solid', '3px' ) ),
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
 * Small uppercase label.
 *
 * @param string $text  Text.
 * @param string $color Palette slug.
 * @param string $fs    Font size.
 * @return string
 */
function pumppress_sites_weld_label( $text, $color = 'subtle', $fs = '11px' ) {
	return pumppress_sites_weld_p(
		pumppress_sites_text( $text ),
		array(
			'color'  => $color,
			'fs'     => $fs,
			'weight' => '700',
			'ls'     => '0.14em',
			'tt'     => 'uppercase',
		)
	);
}

/**
 * Safety orange closing band with a black button.
 *
 * @param string $title  Heading.
 * @param string $text   Line under the heading.
 * @param string $button Button label.
 * @param string $url    Button link.
 * @return string
 */
function pumppress_sites_weld_band( $title, $text, $button, $url ) {
	$left = pumppress_sites_weld_group(
		pumppress_sites_join(
			array(
				pumppress_sites_weld_h( pumppress_sites_text( $title ), 2, 'clamp(2rem, 4vw, 3.375rem)' ),
				pumppress_sites_paragraph( pumppress_sites_text( $text ), '', 'small' ),
			)
		),
		array(
			'class' => 'weld-band-text',
			'gap'   => '20',
		)
	);

	$inner = pumppress_sites_weld_group(
		$left . "\n\n" . pumppress_sites_buttons( array( pumppress_sites_weld_button( $button, $url, 'black' ) ), '0' ),
		array(
			'align'  => 'wide',
			'gap'    => '50',
			'layout' => '{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}',
		)
	);

	return pumppress_sites_weld_group(
		$inner,
		array(
			'align'  => 'full',
			'bg'     => 'accent',
			'text'   => 'contrast',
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
 * Black band section (safety, numbers).
 *
 * @param string $inner Inner blocks.
 * @param string $pad   Top and bottom padding preset.
 * @return string
 */
function pumppress_sites_weld_black( $inner, $pad = '70' ) {
	return pumppress_sites_weld_group(
		pumppress_sites_weld_group( $inner, array( 'align' => 'wide' ) ),
		array(
			'align'  => 'full',
			'bg'     => 'black',
			'text'   => 'base',
			'mt'     => '0',
			'mb'     => '0',
			'pad'    => array(
				'top'    => $pad,
				'bottom' => $pad,
			),
			'layout' => '{"type":"constrained"}',
		)
	);
}

/**
 * Certificates and approvals.
 *
 * @return string[]
 */
function pumppress_sites_weld_certs() {
	return array(
		__( 'UKCA and CE marked to EN 1090-2', 'pumpmedya-sites' ),
		__( 'Execution class EXC3', 'pumpmedya-sites' ),
		__( 'ISO 9001:2015', 'pumpmedya-sites' ),
		__( 'Welding quality ISO 3834-2', 'pumpmedya-sites' ),
		__( 'CHAS and SSIP', 'pumpmedya-sites' ),
		__( 'Steel Construction Certification', 'pumpmedya-sites' ),
	);
}

/**
 * Hero badges: the first four certificates, small outlined labels.
 *
 * @return string
 */
function pumppress_sites_weld_hero_badges() {
	$out = array();
	foreach ( array_slice( pumppress_sites_weld_certs(), 0, 4 ) as $cert ) {
		$out[] = pumppress_sites_weld_group(
			pumppress_sites_weld_p(
				pumppress_sites_text( $cert ),
				array(
					'color'  => 'on-black-soft',
					'fs'     => '11px',
					'weight' => '500',
					'ls'     => '0.13em',
					'tt'     => 'uppercase',
					'lh'     => '1.3',
				)
			),
			array(
				'border' => array(
					'color' => 'ash',
					'width' => '1px',
					'style' => 'solid',
				),
				'pad'    => array(
					'top'    => '7px',
					'bottom' => '7px',
					'left'   => '11px',
					'right'  => '11px',
				),
			)
		);
	}

	return pumppress_sites_weld_group(
		implode( "\n\n", $out ),
		array(
			'mt'     => '26px',
			'gap'    => '8px',
			'layout' => '{"type":"flex","flexWrap":"wrap"}',
		)
	);
}

/**
 * Certificate plates on the black safety band.
 *
 * @return string
 */
function pumppress_sites_weld_cert_plates() {
	$out = array();
	foreach ( pumppress_sites_weld_certs() as $cert ) {
		$out[] = pumppress_sites_weld_group(
			pumppress_sites_weld_p(
				pumppress_sites_text( $cert ),
				array(
					'color'  => 'on-black',
					'family' => 'display',
					'fs'     => '18px',
					'ls'     => '0.07em',
					'tt'     => 'uppercase',
					'lh'     => '1.2',
				)
			),
			array(
				'border' => array(
					'color' => 'ash',
					'width' => '2px',
					'style' => 'solid',
				),
				'pad'    => array(
					'top'    => '9px',
					'bottom' => '9px',
					'left'   => '14px',
					'right'  => '14px',
				),
			)
		);
	}

	return pumppress_sites_weld_group(
		implode( "\n\n", $out ),
		array(
			'mt'     => '28px',
			'gap'    => '10px',
			'layout' => '{"type":"flex","flexWrap":"wrap"}',
		)
	);
}

/**
 * Figures on black: a grid of cells split by thin lines.
 *
 * @param array<int, array{0: string, 1: string}> $items  Figure and label.
 * @param string                                   $class Extra class.
 * @param string                                   $mt    Top margin.
 * @return string
 */
function pumppress_sites_weld_figures( array $items, $class, $mt = '' ) {
	$out = array();
	foreach ( $items as $item ) {
		$out[] = pumppress_sites_weld_group(
			pumppress_sites_join(
				array(
					pumppress_sites_weld_p(
						pumppress_sites_text( $item[0] ),
						array(
							'color'  => 'accent',
							'family' => 'display',
							'fs'     => '48px',
							'lh'     => '1',
						)
					),
					pumppress_sites_weld_p( pumppress_sites_text( $item[1] ), array( 'color' => 'on-black-soft', 'fs' => '13px' ) ),
				)
			),
			array(
				'bg'  => 'black',
				'pad' => array(
					'top'    => '24px',
					'bottom' => '24px',
					'left'   => '20px',
					'right'  => '20px',
				),
				'gap' => '8px',
			)
		);
	}

	$args = array(
		'class'  => $class,
		'bg'     => 'dark-line',
		'gap'    => '1px',
		'layout' => '{"type":"grid","columnCount":' . count( $items ) . ',"minimumColumnWidth":null}',
	);
	if ( $mt ) {
		$args['mt'] = $mt;
	}

	return pumppress_sites_weld_group( implode( "\n\n", $out ), $args );
}

/**
 * Safety figures.
 *
 * @return array<int, array{0: string, 1: string}>
 */
function pumppress_sites_weld_safety() {
	return array(
		array( '0.00', __( 'Accident frequency rate, rolling 12 months', 'pumpmedya-sites' ) ),
		array( __( '1,940', 'pumpmedya-sites' ), __( 'Days since a lost-time incident', 'pumpmedya-sites' ) ),
		array( __( '100%', 'pumpmedya-sites' ), __( 'Operatives CSCS or CPCS carded', 'pumpmedya-sites' ) ),
		array( '4', __( 'Weekly toolbox talks across shop and site', 'pumpmedya-sites' ) ),
	);
}

/**
 * Shop figures.
 *
 * @return array<int, array{0: string, 1: string}>
 */
function pumppress_sites_weld_stats() {
	return array(
		array( __( '40 t', 'pumpmedya-sites' ), __( 'shop capacity every week', 'pumpmedya-sites' ) ),
		array( '61', __( 'people on the books', 'pumpmedya-sites' ) ),
		array( __( '3 days', 'pumpmedya-sites' ), __( 'average time to return a price', 'pumpmedya-sites' ) ),
	);
}

/**
 * Safety band: intro, the four figures and the certificate plates.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   Heading.
 * @param string $lead    Lead.
 * @return string
 */
function pumppress_sites_weld_safety_band( $eyebrow, $title, $lead ) {
	return pumppress_sites_weld_black(
		pumppress_sites_join(
			array(
				pumppress_sites_weld_intro( $eyebrow, $title, $lead, 'on-black' ),
				pumppress_sites_weld_figures( pumppress_sites_weld_safety(), 'weld-figures', '34px' ),
				pumppress_sites_weld_cert_plates(),
			)
		),
		'60'
	);
}

/**
 * Services.
 *
 * @return array<int, array{slug: string, title: string, blurb: string, from: string, lead: string, detail: string, img: string}>
 */
function pumppress_sites_weld_services() {
	return array(
		array(
			'slug'   => 'structural',
			'title'  => __( 'Structural steelwork', 'pumpmedya-sites' ),
			'blurb'  => __( 'Portal frames, beams and columns, bracing and connections, fabricated to EXC3 and delivered to site in erection sequence.', 'pumpmedya-sites' ),
			'from'   => __( 'from £1,480 per tonne', 'pumpmedya-sites' ),
			'lead'   => __( '4 to 7 weeks', 'pumpmedya-sites' ),
			'detail' => __( 'Universal beams and columns up to 914 x 419, hollow sections, plate girders to 12 m. Connection design by our own engineer or to your consultant\'s details. Every mark piece is bar-coded and photographed before it leaves the bay.', 'pumpmedya-sites' ),
			'img'    => 'structural.svg',
		),
		array(
			'slug'   => 'architectural',
			'title'  => __( 'Architectural metalwork', 'pumpmedya-sites' ),
			'blurb'  => __( 'Feature staircases, balustrades, canopies and screens where the weld is on show and has to be ground back to nothing.', 'pumpmedya-sites' ),
			'from'   => __( 'from £3,200 per stair flight', 'pumpmedya-sites' ),
			'lead'   => __( '5 to 8 weeks', 'pumpmedya-sites' ),
			'detail' => __( 'Mild steel, stainless and aluminium. Dressed welds, blast and powder coat to any RAL, or hot dip galvanise then paint. We build to the architect\'s setting-out and survey the opening before we cut a single length.', 'pumpmedya-sites' ),
			'img'    => 'architectural.svg',
		),
		array(
			'slug'   => 'site-welding',
			'title'  => __( 'Site welding and repairs', 'pumpmedya-sites' ),
			'blurb'  => __( 'Coded welders with their own transport, generators and edge protection, for the jobs that cannot come back to the shop.', 'pumpmedya-sites' ),
			'from'   => __( 'from £520 per day', 'pumpmedya-sites' ),
			'lead'   => __( 'within 48 hours', 'pumpmedya-sites' ),
			'detail' => __( 'MMA, MIG and TIG to ISO 9606-1. Column strengthening, cracked gantry rails, plant repairs, crane rail alignment. Method statement and risk assessment issued before the van leaves.', 'pumpmedya-sites' ),
			'img'    => 'site-welding.svg',
		),
		array(
			'slug'   => 'mezzanine',
			'title'  => __( 'Mezzanine floors', 'pumpmedya-sites' ),
			'blurb'  => __( 'Warehouse and retail mezzanines with stairs, handrail, edge protection and deck, designed to the loading you give us.', 'pumpmedya-sites' ),
			'from'   => __( 'from £145 per m²', 'pumpmedya-sites' ),
			'lead'   => __( '3 to 5 weeks', 'pumpmedya-sites' ),
			'detail' => __( 'Loadings from 3.5 to 10 kN/m². Column layouts set out around your racking and MHE. Building regulations pack, fire protection detail and a signed EN 1090 declaration of performance with every floor.', 'pumpmedya-sites' ),
			'img'    => 'mezzanine.svg',
		),
		array(
			'slug'   => 'secondary',
			'title'  => __( 'Secondary steel and plant support', 'pumpmedya-sites' ),
			'blurb'  => __( 'Access platforms, walkways, ladders, plant frames and roof steels. Small tonnage, quick turnaround.', 'pumpmedya-sites' ),
			'from'   => __( 'from £980', 'pumpmedya-sites' ),
			'lead'   => __( '2 to 3 weeks', 'pumpmedya-sites' ),
			'detail' => __( 'The short-notice work that keeps a factory running. Galvanised open mesh flooring, kick plates, GRP treads, handrail to BS 4592. We hold stock of the common sections so a Monday drawing can be a Friday delivery.', 'pumpmedya-sites' ),
			'img'    => 'secondary.svg',
		),
		array(
			'slug'   => 'erection',
			'title'  => __( 'Delivery and erection', 'pumpmedya-sites' ),
			'blurb'  => __( 'Our own erection gangs and appointed lifting plant, so the frame that leaves the shop is the frame we stand up.', 'pumpmedya-sites' ),
			'from'   => __( 'from £340 per tonne', 'pumpmedya-sites' ),
			'lead'   => __( 'booked with the frame', 'pumpmedya-sites' ),
			'detail' => __( 'CPCS slinger banksmen, appointed person for the lift plan, mobile crane hire arranged and priced with the steel. Handover pack with as-built survey, torque records and the EN 1090 certificate.', 'pumpmedya-sites' ),
			'img'    => 'erection.svg',
		),
	);
}

/**
 * Price and lead time line in the condensed face.
 *
 * @param string $from Starting price.
 * @param string $lead Lead time.
 * @param string $fs   Font size.
 * @return array{0: string, 1: string} Price and lead time paragraphs.
 */
function pumppress_sites_weld_meta( $from, $lead, $fs = '19px' ) {
	return array(
		pumppress_sites_weld_p(
			pumppress_sites_text( $from ),
			array(
				'color'  => 'accent',
				'family' => 'display',
				'fs'     => $fs,
				'ls'     => '0.06em',
				'lh'     => '1.2',
			)
		),
		pumppress_sites_weld_p(
			pumppress_sites_text( $lead ),
			array(
				'color'  => 'subtle',
				'family' => 'display',
				'fs'     => $fs,
				'ls'     => '0.06em',
				'lh'     => '1.2',
			)
		),
	);
}

/**
 * Service cards for the home page: square plates with rivets.
 *
 * @return string
 */
function pumppress_sites_weld_service_cards() {
	$out = array();
	foreach ( pumppress_sites_weld_services() as $service ) {
		$meta = pumppress_sites_weld_meta( $service['from'], $service['lead'] );
		$body = pumppress_sites_weld_group(
			pumppress_sites_join(
				array(
					pumppress_sites_weld_h( '<a href="' . esc_url( pumppress_sites_weld_url( 'services' ) . '#' . $service['slug'] ) . '">' . pumppress_sites_text( $service['title'] ) . '</a>', 3 ),
					pumppress_sites_paragraph( pumppress_sites_text( $service['blurb'] ) ),
					pumppress_sites_weld_group(
						$meta[0] . "\n\n" . $meta[1],
						array(
							'class'  => 'weld-card-meta',
							'sides'  => array( 'top' => array( 'line', 'solid', '1px' ) ),
							'pad'    => array( 'top' => '12px' ),
							'gap'    => '10px',
							'layout' => '{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}',
						)
					),
				)
			),
			array(
				'class' => 'weld-card-body',
				'pad'   => array(
					'top'    => '20px',
					'bottom' => '24px',
					'left'   => '22px',
					'right'  => '22px',
				),
				'gap'   => '10px',
			)
		);

		$out[] = pumppress_sites_weld_group(
			pumppress_sites_weld_image( $service['img'], $service['title'] ) . "\n\n" . $body,
			array(
				'class'  => 'weld-card weld-rivets',
				'border' => array(
					'color' => 'line',
					'width' => '1px',
					'style' => 'solid',
				),
				'bg'     => 'base',
				'gap'    => '0',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '17rem', '50', '16px' );
}

/**
 * Two column service row: Columns block with a number, the text and a picture.
 *
 * @return string
 */
function pumppress_sites_weld_service_rows() {
	$out = array();
	foreach ( pumppress_sites_weld_services() as $index => $service ) {
		/* translators: %s: lead time, for example "4 to 7 weeks". */
		$meta = pumppress_sites_weld_meta( $service['from'], sprintf( __( 'Lead time %s', 'pumpmedya-sites' ), $service['lead'] ), '20px' );

		$text = pumppress_sites_join(
			array(
				pumppress_sites_weld_h( pumppress_sites_text( $service['title'] ), 3 ),
				pumppress_sites_paragraph( pumppress_sites_text( $service['blurb'] ) ),
				pumppress_sites_paragraph( pumppress_sites_text( $service['detail'] ), 'subtle', 'small' ),
				pumppress_sites_weld_group(
					$meta[0] . "\n\n" . $meta[1],
					array(
						'gap'    => '18px',
						'layout' => '{"type":"flex","flexWrap":"wrap"}',
					)
				),
				pumppress_sites_buttons( array( pumppress_sites_weld_button( __( 'Price this work', 'pumpmedya-sites' ), pumppress_sites_weld_url( 'contact' ), 'line' ) ), '30' ),
			)
		);

		$number = pumppress_sites_weld_p(
			pumppress_sites_text( sprintf( '%02d', $index + 1 ) ),
			array(
				'color'  => 'surface-2',
				'family' => 'display',
				'fs'     => '54px',
				'lh'     => '0.8',
			)
		);

		$columns = '<!-- wp:columns {"className":"weld-row","style":{"spacing":{"blockGap":{"top":"20px","left":"28px"}}}} -->' . "\n"
			. '<div class="wp-block-columns weld-row"><!-- wp:column {"width":"76px"} -->' . "\n"
			. '<div class="wp-block-column" style="flex-basis:76px">' . $number . "</div>\n<!-- /wp:column -->\n\n"
			. "<!-- wp:column -->\n<div class=\"wp-block-column\">" . $text . "</div>\n<!-- /wp:column -->\n\n"
			. '<!-- wp:column {"width":"300px"} -->' . "\n"
			. '<div class="wp-block-column" style="flex-basis:300px">' . pumppress_sites_weld_image( $service['img'], $service['title'], '5/3' ) . "</div>\n<!-- /wp:column --></div>\n<!-- /wp:columns -->";

		$out[] = pumppress_sites_weld_group(
			$columns,
			array(
				'anchor' => $service['slug'],
				'sides'  => array( 'bottom' => array( 'line', 'solid', '1px' ) ),
				'pad'    => array(
					'top'    => '30px',
					'bottom' => '30px',
				),
			)
		);
	}

	return pumppress_sites_weld_group(
		implode( "\n\n", $out ),
		array(
			'sides' => array( 'top' => array( 'black', 'solid', '3px' ) ),
			'mt'    => '50',
			'gap'   => '0',
		)
	);
}

/**
 * Projects.
 *
 * @return array<int, array{title: string, client: string, sector: string, tonnage: string, programme: string, note: string, img: string}>
 */
function pumppress_sites_weld_projects() {
	return array(
		array(
			'title'     => __( 'Distribution shed, Team Valley', 'pumpmedya-sites' ),
			'client'    => __( 'Main contractor, design and build', 'pumpmedya-sites' ),
			'sector'    => __( 'Industrial', 'pumpmedya-sites' ),
			'tonnage'   => __( '312 tonnes', 'pumpmedya-sites' ),
			'programme' => __( '9 weeks shop, 3 weeks erect', 'pumpmedya-sites' ),
			'note'      => __( 'Portal frame on a live site with a 6 m crane oversail restriction. Erected in four phases around the existing yard.', 'pumpmedya-sites' ),
			'img'       => 'structural.svg',
		),
		array(
			'title'     => __( 'Riverside office fit-out stair', 'pumpmedya-sites' ),
			'client'    => __( 'Architect-led refurbishment', 'pumpmedya-sites' ),
			'sector'    => __( 'Commercial', 'pumpmedya-sites' ),
			'tonnage'   => __( '11 tonnes', 'pumpmedya-sites' ),
			'programme' => __( '6 weeks', 'pumpmedya-sites' ),
			'note'      => __( 'Three-storey feature stair in dressed mild steel, welds ground flush, oak treads by others. Site survey to 2 mm.', 'pumpmedya-sites' ),
			'img'       => 'architectural.svg',
		),
		array(
			'title'     => __( 'Science block frame, Gateshead', 'pumpmedya-sites' ),
			'client'    => __( 'Local authority framework', 'pumpmedya-sites' ),
			'sector'    => __( 'Education', 'pumpmedya-sites' ),
			'tonnage'   => __( '184 tonnes', 'pumpmedya-sites' ),
			'programme' => __( '7 weeks shop, 2 weeks erect', 'pumpmedya-sites' ),
			'note'      => __( 'Two-storey braced frame with long-span cellular beams over the hall. Delivered in term-time, night deliveries only.', 'pumpmedya-sites' ),
			'img'       => 'science-block.svg',
		),
		array(
			'title'     => __( 'Quayside footbridge deck', 'pumpmedya-sites' ),
			'client'    => __( 'Civils contractor', 'pumpmedya-sites' ),
			'sector'    => __( 'Infrastructure', 'pumpmedya-sites' ),
			'tonnage'   => __( '46 tonnes', 'pumpmedya-sites' ),
			'programme' => __( '11 weeks', 'pumpmedya-sites' ),
			'note'      => __( 'Fabricated plate girders with a weathering steel parapet. Full NDT on the butt welds, third-party inspected.', 'pumpmedya-sites' ),
			'img'       => 'footbridge.svg',
		),
		array(
			'title'     => __( 'Cold store mezzanine, Cramlington', 'pumpmedya-sites' ),
			'client'    => __( 'Food manufacturer', 'pumpmedya-sites' ),
			'sector'    => __( 'Industrial', 'pumpmedya-sites' ),
			'tonnage'   => __( '68 tonnes', 'pumpmedya-sites' ),
			'programme' => __( '5 weeks', 'pumpmedya-sites' ),
			'note'      => __( '1,400 m² mezzanine at 7.5 kN/m² over a working chill line. Installed across four weekend shutdowns.', 'pumpmedya-sites' ),
			'img'       => 'mezzanine.svg',
		),
		array(
			'title'     => __( 'Gantry rail strengthening, Wallsend', 'pumpmedya-sites' ),
			'client'    => __( 'Marine engineering works', 'pumpmedya-sites' ),
			'sector'    => __( 'Industrial', 'pumpmedya-sites' ),
			'tonnage'   => __( '9 tonnes', 'pumpmedya-sites' ),
			'programme' => __( '3 weeks on site', 'pumpmedya-sites' ),
			'note'      => __( 'Cracked crane rail brackets cut out and replaced by coded welders working nights, crane back in service each morning.', 'pumpmedya-sites' ),
			'img'       => 'site-welding.svg',
		),
	);
}

/**
 * Project cards: picture with the sector tag, then tonnage and programme.
 *
 * @return string
 */
function pumppress_sites_weld_project_cards() {
	$out = array();
	foreach ( pumppress_sites_weld_projects() as $project ) {
		$picture = pumppress_sites_weld_group(
			pumppress_sites_weld_image( $project['img'], $project['title'], '1' ) . "\n\n"
				. pumppress_sites_weld_p(
					pumppress_sites_text( $project['sector'] ),
					array(
						'color'  => 'contrast',
						'fs'     => '11px',
						'weight' => '700',
						'ls'     => '0.12em',
						'tt'     => 'uppercase',
						'class'  => 'weld-proj-tag',
					)
				),
			array( 'class' => 'weld-proj-img' )
		);

		$facts = array();
		foreach ( array( array( __( 'Tonnage', 'pumpmedya-sites' ), $project['tonnage'] ), array( __( 'Programme', 'pumpmedya-sites' ), $project['programme'] ) ) as $fact ) {
			$facts[] = pumppress_sites_weld_group(
				pumppress_sites_weld_label( $fact[0], 'subtle', '10px' ) . "\n\n"
					. pumppress_sites_weld_p(
						pumppress_sites_text( $fact[1] ),
						array(
							'color'  => 'black',
							'family' => 'display',
							'fs'     => '22px',
							'ls'     => '0.04em',
							'lh'     => '1.3',
						)
					),
				array( 'gap' => '2px' )
			);
		}

		$body = pumppress_sites_weld_group(
			pumppress_sites_join(
				array(
					pumppress_sites_weld_h( pumppress_sites_text( $project['title'] ), 3 ),
					pumppress_sites_weld_label( $project['client'], 'subtle', '12px' ),
					pumppress_sites_weld_p( pumppress_sites_text( $project['note'] ), array( 'color' => 'muted', 'fs' => '14px' ) ),
					pumppress_sites_weld_group(
						implode( "\n\n", $facts ),
						array(
							'sides'  => array( 'top' => array( 'line', 'solid', '1px' ) ),
							'pad'    => array( 'top' => '12px' ),
							'mt'     => '6px',
							'gap'    => '26px',
							'layout' => '{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}',
						)
					),
				)
			),
			array(
				'class' => 'weld-proj-body',
				'pad'   => array(
					'top'    => '20px',
					'bottom' => '20px',
					'left'   => '22px',
					'right'  => '22px',
				),
				'gap'   => '8px',
			)
		);

		$out[] = pumppress_sites_weld_group(
			$picture . "\n\n" . $body,
			array(
				'class'  => 'weld-proj',
				'border' => array(
					'color' => 'line',
					'width' => '1px',
					'style' => 'solid',
				),
				'bg'     => 'base',
				'gap'    => '0',
				'layout' => '{"type":"flex","flexWrap":"nowrap","verticalAlignment":"stretch"}',
			)
		);
	}

	return '<!-- wp:group {"className":"weld-projects","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":"18px"}},"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":"30rem"}} -->' . "\n"
		. '<div class="wp-block-group weld-projects" style="margin-top:var(--wp--preset--spacing--50)">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * Steps from drawings to delivery.
 *
 * @return string
 */
function pumppress_sites_weld_steps() {
	$steps = array(
		array( __( 'Send the drawings', 'pumpmedya-sites' ), __( 'GA drawings, a sketch or a photograph. DWG, DXF, PDF, IFC or a phone picture of a bracket. We will tell you within a day if we have enough to price.', 'pumpmedya-sites' ) ),
		array( __( 'Priced in three days', 'pumpmedya-sites' ), __( 'A tonnage take-off, a rate per tonne and a separate line for paint, galvanising and erection. Nothing hidden inside a lump sum.', 'pumpmedya-sites' ) ),
		array( __( 'Fabrication drawings for approval', 'pumpmedya-sites' ), __( 'Our detailer models the frame and issues mark drawings. Nothing is cut until you or your engineer sign them off.', 'pumpmedya-sites' ) ),
		array( __( 'Cut, weld, inspect, paint', 'pumpmedya-sites' ), __( 'Bar-coded through the shop. Welds inspected against the WPS, dimensional check recorded, then blast and paint or galvanising.', 'pumpmedya-sites' ) ),
		array( __( 'Delivered in erection sequence', 'pumpmedya-sites' ), __( 'Loaded in the order your gang needs it, or stood up by ours. Handover pack with the EN 1090 declaration on the day we finish.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $steps as $index => $step ) {
		$out[] = pumppress_sites_weld_group(
			pumppress_sites_weld_p(
				pumppress_sites_text( sprintf( '%02d', $index + 1 ) ),
				array(
					'color'  => 'accent',
					'family' => 'display',
					'fs'     => '42px',
					'lh'     => '0.85',
					'class'  => 'weld-step-n',
				)
			) . "\n\n"
				. pumppress_sites_weld_group(
					pumppress_sites_weld_h( pumppress_sites_text( $step[0] ), 3 ) . "\n\n" . pumppress_sites_paragraph( pumppress_sites_text( $step[1] ) ),
					array( 'gap' => '6px' )
				),
			array(
				'class'  => 'weld-step',
				'sides'  => array( 'bottom' => array( 'line', 'solid', '1px' ) ),
				'pad'    => array(
					'top'    => '22px',
					'bottom' => '22px',
				),
				'gap'    => '24px',
				'layout' => '{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}',
			)
		);
	}

	return pumppress_sites_weld_group(
		implode( "\n\n", $out ),
		array(
			'sides' => array( 'top' => array( 'black', 'solid', '3px' ) ),
			'mt'    => '50',
			'gap'   => '0',
		)
	);
}

/**
 * Client reviews.
 *
 * @return string
 */
function pumppress_sites_weld_reviews() {
	$reviews = array(
		array( __( 'They price properly, they tell you early when a drawing does not work, and the steel turns up in the order we asked for. That is most of my job done.', 'pumpmedya-sites' ), __( 'Project manager, Regional main contractor, Sunderland', 'pumpmedya-sites' ) ),
		array( __( 'Their detailer picks up connection queries before we do. The approval drawings come back clean, which saves us a fortnight on a typical frame.', 'pumpmedya-sites' ), __( 'Structural engineer, Consultancy, Newcastle', 'pumpmedya-sites' ) ),
		array( __( 'Cracked gantry brackets on the Friday, coded welders on site Sunday night, crane running Monday morning. No fuss.', 'pumpmedya-sites' ), __( 'Maintenance manager, Manufacturing site, North Tyneside', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $reviews as $review ) {
		$out[] = pumppress_sites_weld_group(
			pumppress_sites_join(
				array(
					pumppress_sites_weld_p(
						'“',
						array(
							'color'  => 'accent',
							'family' => 'display',
							'fs'     => '34px',
							'lh'     => '0.6',
						)
					),
					pumppress_sites_paragraph( pumppress_sites_text( $review[0] ), '', '' ),
					pumppress_sites_weld_label( $review[1], 'subtle', '12px' ),
				)
			),
			array(
				'class'  => 'weld-rivets',
				'border' => array(
					'color' => 'line',
					'width' => '1px',
					'style' => 'solid',
				),
				'bg'     => 'base',
				'pad'    => array(
					'top'    => '24px',
					'bottom' => '24px',
					'left'   => '24px',
					'right'  => '24px',
				),
				'gap'    => '12px',
				'layout' => '{"type":"flex","orientation":"vertical","justifyContent":"stretch"}',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '16rem', '50', '16px' );
}

/**
 * Drawings card: what to send and where, with a button that opens an email
 * to estimating.
 *
 * @param bool $compact Thinner border, for the services page.
 * @return string
 */
function pumppress_sites_weld_drawing_card( $compact = false ) {
	$drop = pumppress_sites_weld_group(
		pumppress_sites_weld_p(
			pumppress_sites_text( __( 'DWG, DXF, PDF or a photo', 'pumpmedya-sites' ) ),
			array(
				'color'  => 'contrast',
				'family' => 'display',
				'fs'     => '20px',
				'ls'     => '0.07em',
				'tt'     => 'uppercase',
				'lh'     => '1.2',
				'align'  => 'center',
			)
		) . "\n\n"
			. pumppress_sites_weld_p( '<a href="' . esc_url( 'mailto:' . pumppress_sites_weld_email() ) . '">' . pumppress_sites_text( pumppress_sites_weld_email() ) . '</a>', array( 'color' => 'muted', 'fs' => '13px', 'align' => 'center' ) ),
		array(
			'border' => array(
				'color' => 'line',
				'width' => '2px',
				'style' => 'dashed',
			),
			'bg'     => 'surface',
			'pad'    => array(
				'top'    => '20px',
				'bottom' => '20px',
				'left'   => '16px',
				'right'  => '16px',
			),
			'gap'    => '6px',
		)
	);

	$send = '<!-- wp:buttons -->' . "\n" . '<div class="wp-block-buttons"><!-- wp:button {"style":{"dimensions":{"width":"100%"}}} -->' . "\n"
		. '<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="' . esc_url( 'mailto:' . pumppress_sites_weld_email() ) . '">' . esc_html__( 'Get a price in three days', 'pumpmedya-sites' ) . "</a></div>\n<!-- /wp:button --></div>\n<!-- /wp:buttons -->";

	return pumppress_sites_weld_group(
		pumppress_sites_join(
			array(
				pumppress_sites_weld_p(
					pumppress_sites_text( __( 'Send drawings, get a price', 'pumpmedya-sites' ) ),
					array(
						'family' => 'display',
						'fs'     => '26px',
						'ls'     => '0.06em',
						'tt'     => 'uppercase',
						'lh'     => '1',
					)
				),
				$drop,
				$send,
			)
		),
		array(
			'border' => array(
				'color' => 'accent',
				'width' => $compact ? '2px' : '3px',
				'style' => 'solid',
			),
			'bg'     => 'base',
			'text'   => 'contrast',
			'pad'    => array(
				'top'    => '22px',
				'bottom' => '22px',
				'left'   => '22px',
				'right'  => '22px',
			),
			'gap'    => '14px',
		)
	);
}

/**
 * Plant list table.
 *
 * @return string
 */
function pumppress_sites_weld_plant_table() {
	$plant = array(
		array( __( 'CNC plasma and oxy cutting table', 'pumpmedya-sites' ), __( '3,000 x 12,000 mm bed, plate to 100 mm', 'pumpmedya-sites' ) ),
		array( __( 'CNC beam drill line', 'pumpmedya-sites' ), __( 'Sections to 1,100 mm deep, three-spindle', 'pumpmedya-sites' ) ),
		array( __( 'Band saw, mitre capable', 'pumpmedya-sites' ), __( 'Cuts to 600 mm at 45 degrees', 'pumpmedya-sites' ) ),
		array( __( 'Press brake', 'pumpmedya-sites' ), __( '250 tonne, 4 m bed', 'pumpmedya-sites' ) ),
		array( __( 'Section rolls and plate rolls', 'pumpmedya-sites' ), __( 'Up to 254 UB and 20 mm plate', 'pumpmedya-sites' ) ),
		array( __( 'Overhead cranes', 'pumpmedya-sites' ), __( 'Two 10 tonne cranes over 2,800 m²', 'pumpmedya-sites' ) ),
		array( __( 'MIG, MMA and TIG sets', 'pumpmedya-sites' ), __( '18 bays, all welders coded to ISO 9606-1', 'pumpmedya-sites' ) ),
		array( __( 'Blast and paint bay', 'pumpmedya-sites' ), __( 'SA 2.5 blast, 14 m long spray booth', 'pumpmedya-sites' ) ),
	);

	$body = '';
	foreach ( $plant as $row ) {
		$body .= '<tr><td>' . pumppress_sites_text( $row[0] ) . '</td><td>' . pumppress_sites_text( $row[1] ) . '</td></tr>';
	}

	return '<!-- wp:table {"hasFixedLayout":false,"className":"weld-plant"} -->' . "\n"
		. '<figure class="wp-block-table weld-plant"><table><thead><tr><th scope="col">' . esc_html__( 'Machine', 'pumpmedya-sites' ) . '</th><th scope="col">' . esc_html__( 'Capacity', 'pumpmedya-sites' ) . '</th></tr></thead>'
		. '<tbody>' . $body . "</tbody></table></figure>\n<!-- /wp:table -->";
}

/**
 * Team: four people with an orange rule above each.
 *
 * @return string
 */
function pumppress_sites_weld_team() {
	$team = array(
		array( __( 'Alan Ridley', 'pumpmedya-sites' ), __( 'Managing director', 'pumpmedya-sites' ), __( 'Started as an apprentice plater in 1989 and bought the business in 2011.', 'pumpmedya-sites' ) ),
		array( __( 'Nadia Osei', 'pumpmedya-sites' ), __( 'Contracts manager', 'pumpmedya-sites' ), __( 'Runs the programme board and the weekly call with every main contractor.', 'pumpmedya-sites' ) ),
		array( __( 'Rob Cairns', 'pumpmedya-sites' ), __( 'Chief detailer', 'pumpmedya-sites' ), __( 'Models every frame in Tekla and issues the mark drawings for approval.', 'pumpmedya-sites' ) ),
		array( __( 'Steph Hollis', 'pumpmedya-sites' ), __( 'Welding coordinator', 'pumpmedya-sites' ), __( 'Responsible welding coordinator under ISO 3834-2. Signs off every WPS.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $team as $person ) {
		$out[] = pumppress_sites_weld_group(
			pumppress_sites_join(
				array(
					pumppress_sites_weld_p(
						pumppress_sites_text( $person[0] ),
						array(
							'family' => 'display',
							'fs'     => '24px',
							'ls'     => '0.04em',
							'tt'     => 'uppercase',
							'lh'     => '1.1',
						)
					),
					pumppress_sites_weld_label( $person[1], 'subtle', '12px' ),
					pumppress_sites_weld_p( pumppress_sites_text( $person[2] ), array( 'color' => 'muted', 'fs' => '14px' ) ),
				)
			),
			array(
				'sides' => array( 'top' => array( 'accent', 'solid', '3px' ) ),
				'pad'   => array( 'top' => '16px' ),
				'gap'   => '6px',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 4, '13rem', '50', '16px' );
}

/**
 * Shop figures in orange on white.
 *
 * @return string
 */
function pumppress_sites_weld_stat_row() {
	$out = array();
	foreach ( pumppress_sites_weld_stats() as $stat ) {
		$out[] = pumppress_sites_weld_group(
			pumppress_sites_weld_p(
				pumppress_sites_text( $stat[0] ),
				array(
					'color'  => 'accent',
					'family' => 'display',
					'fs'     => '44px',
					'lh'     => '1',
				)
			) . "\n\n" . pumppress_sites_weld_p( pumppress_sites_text( $stat[1] ), array( 'color' => 'muted', 'fs' => '13px' ) ),
			array( 'gap' => '6px' )
		);
	}

	return '<!-- wp:group {"className":"weld-stats","style":{"spacing":{"margin":{"top":"28px"},"blockGap":"16px"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":null}} -->' . "\n"
		. '<div class="wp-block-group weld-stats" style="margin-top:28px">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * Questions estimating gets asked.
 *
 * @return string
 */
function pumppress_sites_weld_faqs() {
	$faqs = array(
		array( __( 'What do you need to give me a price?', 'pumpmedya-sites' ), __( 'A general arrangement drawing and a section schedule is ideal. A marked-up sketch with dimensions is usually enough for secondary steel. If it is a repair, a photograph and the plate thickness will do.', 'pumpmedya-sites' ) ),
		array( __( 'Do you do the connection design?', 'pumpmedya-sites' ), __( 'Yes, either to your engineer\'s loads or as a full design under our own PI cover. We issue calculations with the approval drawings.', 'pumpmedya-sites' ) ),
		array( __( 'Are you CE and UKCA marked?', 'pumpmedya-sites' ), __( 'We fabricate to EN 1090-2 execution class EXC3 with factory production control certified by a notified body. A declaration of performance is issued with every job.', 'pumpmedya-sites' ) ),
		array( __( 'Can you paint and galvanise?', 'pumpmedya-sites' ), __( 'We blast and paint in house to a specified system, and we run galvanising through a partner plant in the North East on a two-day turnaround.', 'pumpmedya-sites' ) ),
		array( __( 'How far do you travel?', 'pumpmedya-sites' ), __( 'Shop work goes anywhere in the UK. Site welding and erection gangs work from Berwick to Teesside as standard, and further for framework clients.', 'pumpmedya-sites' ) ),
		array( __( 'Do you take small jobs?', 'pumpmedya-sites' ), __( 'Yes. A single lintel or a set of ladder brackets is welcome. We keep stock of the common sections so short-notice work does not wait on a mill order.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $faqs as $faq ) {
		$out[] = "<!-- wp:details {\"className\":\"weld-faq\"} -->\n<details class=\"wp-block-details weld-faq\"><summary>" . pumppress_sites_text( $faq[0] ) . '</summary>'
			. pumppress_sites_paragraph( pumppress_sites_text( $faq[1] ) )
			. "</details>\n<!-- /wp:details -->";
	}

	return pumppress_sites_weld_group(
		implode( "\n\n", $out ),
		array(
			'sides' => array( 'top' => array( 'black', 'solid', '3px' ) ),
			'mt'    => '34px',
			'gap'   => '0',
		)
	);
}

/**
 * Enquiry card for the contact page: what to tell estimating, and a button
 * that opens an email.
 *
 * @return string
 */
function pumppress_sites_weld_enquiry_card() {
	$fields = array();
	foreach (
		array(
			array( __( 'What is the enquiry?', 'pumpmedya-sites' ), __( 'Structural steelwork, Architectural metalwork, Site welding or repair, Mezzanine floor, Secondary steel, Something else', 'pumpmedya-sites' ) ),
			array( __( 'Details', 'pumpmedya-sites' ), __( 'Site, rough tonnage, programme dates, anything on the drawings we should know', 'pumpmedya-sites' ) ),
		) as $field
	) {
		$fields[] = pumppress_sites_weld_group(
			pumppress_sites_weld_label( $field[0], 'muted' ) . "\n\n" . pumppress_sites_paragraph( pumppress_sites_text( $field[1] ), 'contrast', 'small' ),
			array( 'gap' => '5px' )
		);
	}

	$send = '<!-- wp:buttons -->' . "\n" . '<div class="wp-block-buttons"><!-- wp:button {"style":{"dimensions":{"width":"100%"}}} -->' . "\n"
		. '<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="' . esc_url( 'mailto:' . pumppress_sites_weld_email() ) . '">' . esc_html__( 'Send the enquiry', 'pumpmedya-sites' ) . "</a></div>\n<!-- /wp:button --></div>\n<!-- /wp:buttons -->";

	return pumppress_sites_weld_group(
		pumppress_sites_join(
			array(
				implode( "\n\n", $fields ),
				$send,
				pumppress_sites_weld_p( pumppress_sites_text( __( 'Estimating replies within one working day. Drawings can follow by email once we have said hello.', 'pumpmedya-sites' ) ), array( 'color' => 'subtle', 'fs' => '12px' ) ),
			)
		),
		array(
			'border' => array(
				'color' => 'line',
				'width' => '1px',
				'style' => 'solid',
			),
			'bg'     => 'base',
			'pad'    => array(
				'top'    => '26px',
				'bottom' => '26px',
				'left'   => '26px',
				'right'  => '26px',
			),
			'gap'    => '14px',
		)
	);
}

/**
 * Contact details with an orange rule on the left of each.
 *
 * @return string
 */
function pumppress_sites_weld_contact_list() {
	$pairs = array(
		array( __( 'Estimating', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_weld_phone_href() ) . '">' . pumppress_sites_text( pumppress_sites_weld_phone() ) . '</a>' ),
		array( __( 'Drawings by email', 'pumpmedya-sites' ), '<a href="' . esc_url( 'mailto:' . pumppress_sites_weld_email() ) . '">' . pumppress_sites_text( pumppress_sites_weld_email() ) . '</a>' ),
		array( __( 'Shop hours', 'pumpmedya-sites' ), pumppress_sites_text( pumppress_sites_weld_hours() ) ),
		array( __( 'Works', 'pumpmedya-sites' ), pumppress_sites_text( pumppress_sites_weld_address() ) ),
		array( __( 'Deliveries', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Wagons enter from the Walker Riverside east gate. Please book a slot with the office the day before.', 'pumpmedya-sites' ) ) ),
		array( __( 'Approvals', 'pumpmedya-sites' ), pumppress_sites_text( implode( ' · ', pumppress_sites_weld_certs() ) ) ),
	);

	$out = array();
	foreach ( $pairs as $pair ) {
		$out[] = pumppress_sites_weld_group(
			pumppress_sites_weld_label( $pair[0] ) . "\n\n" . pumppress_sites_paragraph( $pair[1], '', '' ),
			array(
				'sides' => array( 'left' => array( 'accent', 'solid', '4px' ) ),
				'pad'   => array( 'left' => '15px' ),
				'gap'   => '2px',
			)
		);
	}

	return pumppress_sites_weld_group(
		implode( "\n\n", $out ),
		array(
			'class' => 'weld-contact-list',
			'mt'    => '26px',
			'gap'   => '16px',
		)
	);
}
