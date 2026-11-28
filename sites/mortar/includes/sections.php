<?php
/**
 * Ridgeway Homes: content and site specific sections used by the patterns.
 *
 * Generic pieces (sections, headings, buttons, grids, columns, images) come
 * from the shared library in includes/blocks.php; this file holds only the
 * Ridgeway Homes content and its colour choices. Everything returns block
 * markup in the form the block editor saves, so a page opened and saved in
 * the editor without changes keeps the same content. Text is translatable and
 * escaped here; the patterns print the result.
 *
 * Ridgeway Homes is a fictional business. The development, the plots, the
 * prices, the people and the registration numbers are all invented for the
 * demo.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

if ( function_exists( 'pumppress_sites_mortar_box' ) ) {
	return;
}

/**
 * Phone number shown on the site.
 *
 * @return string
 */
function pumppress_sites_mortar_phone() {
	return '01865 610 240';
}

/**
 * Phone link.
 *
 * @return string
 */
function pumppress_sites_mortar_phone_href() {
	return 'tel:+441865610240';
}

/**
 * Sales email address.
 *
 * @return string
 */
function pumppress_sites_mortar_email() {
	return 'sales@ridgewayhomes.example';
}

/**
 * URL of an imported Ridgeway Homes page.
 *
 * @param string $page Page slug from site.json.
 * @return string
 */
function pumppress_sites_mortar_url( $page ) {
	return pumppress_sites_page_url( 'mortar', $page );
}

/**
 * Price in pounds, written the way the source writes it.
 *
 * @param int $amount Amount.
 * @return string
 */
function pumppress_sites_mortar_money( $amount ) {
	return '£' . number_format( (int) $amount );
}

/**
 * Preset or custom value as a block comment value and as a CSS value.
 *
 * @param string $value Slug type and slug, or a plain value.
 * @param string $type  color or spacing.
 * @return array{0: string, 1: string}
 */
function pumppress_sites_mortar_value( $value, $type ) {
	if ( preg_match( '/^[a-z][a-z0-9-]*$/', $value ) && 'color' === $type ) {
		return array( 'var:preset|color|' . $value, 'var(--wp--preset--color--' . $value . ')' );
	}
	if ( 0 === strpos( $value, 'var:preset|' ) ) {
		return array( $value, 'var(--wp--preset--' . str_replace( '|', '--', substr( $value, 11 ) ) . ')' );
	}
	return array( $value, $value );
}

/**
 * Group block with the options the Ridgeway Homes sections need.
 *
 * @param string $inner Inner blocks.
 * @param array  $o {
 *     Optional.
 *
 *     @type string $class      Extra class.
 *     @type string $bg         Palette slug.
 *     @type string $color      Palette slug for the text.
 *     @type array  $border     side (top, bottom, left or ''), color (slug or hex), width, style, radius.
 *     @type array  $pad        top, right, bottom, left (px or preset).
 *     @type string $margin_top Top margin.
 *     @type string $gap        Block gap.
 *     @type array  $layout     Layout attributes (default: type default).
 *     @type string $anchor     HTML anchor.
 * }
 * @return string
 */
function pumppress_sites_mortar_box( $inner, array $o = array() ) {
	$o = wp_parse_args(
		$o,
		array(
			'class'      => '',
			'bg'         => '',
			'color'      => '',
			'border'     => array(),
			'pad'        => array(),
			'margin_top' => '',
			'gap'        => '',
			'layout'     => array( 'type' => 'default' ),
			'anchor'     => '',
		)
	);

	$attrs   = array();
	$style   = array();
	$css     = array();
	$classes = array( 'wp-block-group' );

	if ( $o['class'] ) {
		$attrs['className'] = $o['class'];
		$classes[]          = $o['class'];
	}

	$b = $o['border'];
	if ( $b ) {
		$side  = isset( $b['side'] ) ? $b['side'] : '';
		$bstyle = isset( $b['style'] ) ? $b['style'] : 'solid';
		if ( isset( $b['color'] ) ) {
			$color = pumppress_sites_mortar_value( $b['color'], 'color' );
		}
		if ( $side ) {
			$style['border'][ $side ] = array(
				'color' => $color[0],
				'style' => $bstyle,
				'width' => $b['width'],
			);
			$css[]                    = 'border-' . $side . '-color:' . $color[1] . ';border-' . $side . '-style:' . $bstyle . ';border-' . $side . '-width:' . $b['width'];
		} else {
			if ( isset( $b['radius'] ) ) {
				$style['border']['radius'] = $b['radius'];
			}
			if ( isset( $b['width'] ) ) {
				$style['border']['width'] = $b['width'];
				$style['border']['color'] = $color[0];
				$style['border']['style'] = $bstyle;
				$classes[]                = 'has-border-color';
				$css[]                    = 'border-color:' . $color[1] . ';border-style:' . $bstyle . ';border-width:' . $b['width'];
			}
			if ( isset( $b['radius'] ) ) {
				$css[] = 'border-radius:' . $b['radius'];
			}
		}
	}

	if ( $o['margin_top'] ) {
		$m                          = pumppress_sites_mortar_value( $o['margin_top'], 'spacing' );
		$style['spacing']['margin'] = array( 'top' => $m[0] );
		$css[]                      = 'margin-top:' . $m[1];
	}

	if ( $o['pad'] ) {
		foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {
			if ( isset( $o['pad'][ $side ] ) ) {
				$p                                   = pumppress_sites_mortar_value( $o['pad'][ $side ], 'spacing' );
				$style['spacing']['padding'][ $side ] = $p[0];
			}
		}
		foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {
			if ( isset( $o['pad'][ $side ] ) ) {
				$p     = pumppress_sites_mortar_value( $o['pad'][ $side ], 'spacing' );
				$css[] = 'padding-' . $side . ':' . $p[1];
			}
		}
	}

	if ( '' !== $o['gap'] ) {
		$g                           = pumppress_sites_mortar_value( $o['gap'], 'spacing' );
		$style['spacing']['blockGap'] = $g[0];
	}

	if ( $style ) {
		$attrs['style'] = $style;
	}
	if ( $o['bg'] ) {
		$attrs['backgroundColor'] = $o['bg'];
	}
	if ( $o['color'] ) {
		$attrs['textColor'] = $o['color'];
		$classes[]          = 'has-' . $o['color'] . '-color';
	}
	if ( $o['bg'] ) {
		$classes[] = 'has-' . $o['bg'] . '-background-color';
	}
	if ( $o['color'] ) {
		$classes[] = 'has-text-color';
	}
	if ( $o['bg'] ) {
		$classes[] = 'has-background';
	}
	$attrs['layout'] = $o['layout'];
	if ( $o['anchor'] ) {
		$attrs['anchor'] = $o['anchor'];
	}

	$json = wp_json_encode( $attrs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );

	return "<!-- wp:group {$json} -->\n<div class=\"" . implode( ' ', $classes ) . '"'
		. ( $o['anchor'] ? ' id="' . esc_attr( $o['anchor'] ) . '"' : '' )
		. ( $css ? ' style="' . implode( ';', $css ) . '"' : '' )
		. '>' . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Flex layout attributes.
 *
 * @param string $justify    Justify content or ''.
 * @param bool   $wrap       Wrap.
 * @param string $vertical   Vertical alignment or ''.
 * @param string $orientation Orientation or ''.
 * @return array
 */
function pumppress_sites_mortar_flex( $justify = '', $wrap = true, $vertical = '', $orientation = '' ) {
	$layout = array( 'type' => 'flex' );
	if ( $orientation ) {
		$layout['orientation'] = $orientation;
	}
	if ( ! $orientation ) {
		$layout['flexWrap'] = $wrap ? 'wrap' : 'nowrap';
	}
	if ( $justify ) {
		$layout['justifyContent'] = $justify;
	}
	if ( $vertical ) {
		$layout['verticalAlignment'] = $vertical;
	}
	return $layout;
}

/**
 * Paragraph with custom typography.
 *
 * @param string $html Paragraph HTML, already escaped.
 * @param array  $o {
 *     Optional.
 *
 *     @type string $color  Palette slug.
 *     @type string $size   Font size slug.
 *     @type string $px     Custom font size.
 *     @type string $font   Font family slug.
 *     @type string $weight Font weight.
 *     @type string $ls     Letter spacing.
 *     @type string $lh     Line height.
 *     @type string $upper  Uppercase when not empty.
 *     @type string $align  Text alignment.
 * }
 * @return string
 */
function pumppress_sites_mortar_p( $html, array $o = array() ) {
	$o = wp_parse_args(
		$o,
		array(
			'color'  => '',
			'size'   => '',
			'px'     => '',
			'font'   => '',
			'weight' => '',
			'ls'     => '',
			'lh'     => '',
			'upper'  => '',
			'align'  => '',
			'class'  => '',
		)
	);

	$attrs   = array();
	$typo    = array();
	$css     = array();
	$classes = array();
	if ( $o['class'] ) {
		$attrs['className'] = $o['class'];
		$classes[]          = $o['class'];
	}
	if ( $o['align'] ) {
		$typo['textAlign'] = $o['align'];
		$classes[]         = 'has-text-align-' . $o['align'];
	}
	if ( $o['px'] ) {
		$typo['fontSize'] = $o['px'];
		$css[]            = 'font-size:' . $o['px'];
	}
	if ( $o['upper'] ) {
		$typo['textTransform'] = 'uppercase';
	}
	if ( $o['ls'] ) {
		$typo['letterSpacing'] = $o['ls'];
	}
	if ( $o['weight'] ) {
		$typo['fontWeight'] = $o['weight'];
		$css[]              = 'font-weight:' . $o['weight'];
	}
	if ( $o['ls'] ) {
		$css[] = 'letter-spacing:' . $o['ls'];
	}
	if ( $o['lh'] ) {
		$typo['lineHeight'] = $o['lh'];
		$css[]              = 'line-height:' . $o['lh'];
	}
	if ( $o['upper'] ) {
		$css[] = 'text-transform:uppercase';
	}

	if ( $typo ) {
		$attrs['style'] = array( 'typography' => $typo );
	}
	if ( $o['color'] ) {
		$attrs['textColor'] = $o['color'];
		$classes[]          = 'has-' . $o['color'] . '-color has-text-color';
	}
	if ( $o['size'] ) {
		$attrs['fontSize'] = $o['size'];
	}
	if ( $o['font'] ) {
		$attrs['fontFamily'] = $o['font'];
		$classes[]           = 'has-' . $o['font'] . '-font-family';
	}
	if ( $o['size'] ) {
		$classes[] = 'has-' . $o['size'] . '-font-size';
	}

	$json = $attrs ? ' ' . wp_json_encode( $attrs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) : '';

	return "<!-- wp:paragraph{$json} -->\n<p" . ( $classes ? ' class="' . implode( ' ', $classes ) . '"' : '' ) . ( $css ? ' style="' . implode( ';', $css ) . '"' : '' ) . '>' . $html . "</p>\n<!-- /wp:paragraph -->";
}

/**
 * Heading with an optional colour and custom size.
 *
 * @param string $html  Heading HTML, already escaped.
 * @param int    $level Level.
 * @param string $color Palette slug or ''.
 * @param string $px    Custom font size or ''.
 * @return string
 */
function pumppress_sites_mortar_h( $html, $level = 2, $color = '', $px = '' ) {
	$attrs   = array();
	$classes = array( 'wp-block-heading' );
	if ( 2 !== (int) $level ) {
		$attrs['level'] = (int) $level;
	}
	if ( $px ) {
		$attrs['style'] = array( 'typography' => array( 'fontSize' => $px ) );
	}
	if ( $color ) {
		$attrs['textColor'] = $color;
		$classes[]          = 'has-' . $color . '-color has-text-color';
	}
	$json = $attrs ? ' ' . wp_json_encode( $attrs, JSON_UNESCAPED_SLASHES ) : '';

	return "<!-- wp:heading{$json} -->\n<h{$level} class=\"" . implode( ' ', $classes ) . '"' . ( $px ? ' style="font-size:' . $px . '"' : '' ) . '>' . $html . "</h{$level}>\n<!-- /wp:heading -->";
}

/**
 * Emphasised words inside a heading: italic and green.
 *
 * @param string $text Words.
 * @return string HTML.
 */
function pumppress_sites_mortar_em( $text ) {
	return '<mark style="background-color:transparent" class="has-inline-color has-green-color"><em>' . pumppress_sites_text( $text ) . '</em></mark>';
}

/**
 * Ridgeway Homes button styles on top of the shared button.
 *
 * @param string $text  Label.
 * @param string $url   Link.
 * @param string $style green, line (green outline), stone (stone fill) or light (white outline on green).
 * @return string
 */
function pumppress_sites_mortar_button( $text, $url, $style = 'green' ) {
	$styles = array(
		'green' => array(),
		'line'  => array( 'outline' => true ),
		'stone' => array(
			'background' => 'stone',
			'color'      => 'contrast',
		),
		'light' => array(
			'color'   => 'base',
			'outline' => true,
			'border'  => '#ffffff8c',
		),
	);

	return pumppress_sites_button( $text, $url, isset( $styles[ $style ] ) ? $styles[ $style ] : array() );
}

/**
 * Buttons row, optionally with the larger size.
 *
 * @param string[] $buttons Button markup.
 * @param string   $margin  Top margin spacing preset slug.
 * @param bool     $large   Larger buttons.
 * @return string
 */
function pumppress_sites_mortar_buttons( array $buttons, $margin = '40', $large = false ) {
	$class = $large ? ' mortar-lg' : '';
	$attrs = $large ? '"className":"mortar-lg",' : '';

	return '<!-- wp:buttons {' . $attrs . '"style":{"spacing":{"margin":{"top":"var:preset|spacing|' . $margin . '"}}}} -->' . "\n"
		. '<div class="wp-block-buttons' . $class . '" style="margin-top:var(--wp--preset--spacing--' . $margin . ')">' . implode( "\n\n", $buttons ) . "</div>\n<!-- /wp:buttons -->";
}

/**
 * Image block for a Ridgeway Homes image.
 *
 * @param string $file   File in images/.
 * @param string $alt    Alt text.
 * @param string $ratio  Aspect ratio.
 * @param string $radius Border radius or ''.
 * @return string
 */
function pumppress_sites_mortar_image( $file, $alt, $ratio = '4/3', $radius = '3px' ) {
	return pumppress_sites_image( 'mortar', $file, $alt, $ratio, $radius );
}

/**
 * Eyebrow, heading and lead on a green band.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   Heading.
 * @param string $lead    Lead or ''.
 * @return string
 */
function pumppress_sites_mortar_dark_intro( $eyebrow, $title, $lead = '' ) {
	return pumppress_sites_join(
		array(
			pumppress_sites_eyebrow( $eyebrow, 'stone' ),
			pumppress_sites_heading( $title ),
			$lead ? pumppress_sites_lead( $lead, 'on-green' ) : '',
		)
	);
}

/**
 * Full width green band with a wide inner column.
 *
 * @param string $inner  Inner blocks.
 * @param string $anchor HTML anchor or ''.
 * @return string
 */
function pumppress_sites_mortar_green_section( $inner, $anchor = '' ) {
	$attrs = '{"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"backgroundColor":"green","textColor":"base","layout":{"type":"constrained"}' . ( $anchor ? ',"anchor":"' . $anchor . '"' : '' ) . '}';
	$id    = $anchor ? ' id="' . esc_attr( $anchor ) . '"' : '';

	return "<!-- wp:group {$attrs} -->\n<div class=\"wp-block-group alignfull has-base-color has-green-background-color has-text-color has-background\"{$id} style=\"margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)\">"
		. "<!-- wp:group {\"align\":\"wide\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group alignwide\">" . $inner . "</div>\n<!-- /wp:group -->"
		. "</div>\n<!-- /wp:group -->";
}

/**
 * Green header band for inner pages.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   H1.
 * @param string $lead    Lead.
 * @return string
 */
function pumppress_sites_mortar_page_header( $eyebrow, $title, $lead ) {
	$inner = pumppress_sites_join(
		array(
			pumppress_sites_eyebrow( $eyebrow, 'stone' ),
			pumppress_sites_heading( $title, 1 ),
			pumppress_sites_lead( $lead, 'on-green' ),
		)
	);

	return '<!-- wp:group {"align":"full","className":"mortar-page","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"green","textColor":"base","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull mortar-page has-base-color has-green-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">'
		. "<!-- wp:group {\"align\":\"wide\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group alignwide\">" . $inner . "</div>\n<!-- /wp:group -->"
		. "</div>\n<!-- /wp:group -->";
}

/**
 * Closing green band with a heading, a line and buttons.
 *
 * @param string   $title   Heading.
 * @param string   $text    Line under the heading.
 * @param string[] $buttons Button markup.
 * @return string
 */
function pumppress_sites_mortar_band( $title, $text, array $buttons ) {
	$left = pumppress_sites_mortar_box(
		pumppress_sites_join(
			array(
				pumppress_sites_heading( $title ),
				pumppress_sites_mortar_p( pumppress_sites_text( $text ), array( 'color' => 'on-green' ) ),
			)
		),
		array(
			'class' => 'mortar-band-text',
			'gap'   => 'var:preset|spacing|20',
		)
	);

	$inner = pumppress_sites_mortar_box(
		$left . "\n\n" . pumppress_sites_mortar_buttons( $buttons, '0', true ),
		array(
			'layout' => pumppress_sites_mortar_flex( 'space-between' ),
			'gap'    => 'var:preset|spacing|50',
			'anchor' => '',
		)
	);
	$inner = preg_replace( '/<!-- wp:group {/', '<!-- wp:group {"align":"wide",', $inner, 1 );
	$inner = preg_replace( '/<div class="wp-block-group/', '<div class="wp-block-group alignwide', $inner, 1 );

	return '<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"green","textColor":"base","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull has-base-color has-green-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">' . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Closing band with the two buttons the home, buying and about pages share.
 *
 * @param string $title Heading.
 * @param string $text  Line.
 * @return string
 */
function pumppress_sites_mortar_register_band( $title, $text ) {
	/* translators: %s: phone number. */
	$call = sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_mortar_phone() );

	return pumppress_sites_mortar_band(
		$title,
		$text,
		array(
			pumppress_sites_mortar_button( __( 'Register your interest', 'pumpmedya-sites' ), pumppress_sites_mortar_url( 'contact' ), 'stone' ),
			pumppress_sites_mortar_button( $call, pumppress_sites_mortar_phone_href(), 'light' ),
		)
	);
}

/**
 * Section heading with a button on the right.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   Heading.
 * @param string $label   Button label.
 * @param string $url     Button link.
 * @return string
 */
function pumppress_sites_mortar_section_head( $eyebrow, $title, $label, $url ) {
	$left = pumppress_sites_mortar_box( pumppress_sites_join( array( pumppress_sites_eyebrow( $eyebrow ), pumppress_sites_heading( $title ) ) ) );

	return pumppress_sites_mortar_box(
		$left . "\n\n" . pumppress_sites_mortar_buttons( array( pumppress_sites_mortar_button( $label, $url, 'line' ) ), '0' ),
		array(
			'layout' => pumppress_sites_mortar_flex( 'space-between', true, 'bottom' ),
			'gap'    => 'var:preset|spacing|50',
		)
	);
}

/**
 * A details block (accordion row).
 *
 * @param string $summary Summary text.
 * @param string $inner   Inner blocks.
 * @param bool   $open    Open by default.
 * @param string $class   Extra class or ''.
 * @return string
 */
function pumppress_sites_mortar_details( $summary, $inner, $open = false, $class = '' ) {
	$attrs = array();
	if ( $open ) {
		$attrs[] = '"showContent":true';
	}
	if ( $class ) {
		$attrs[] = '"className":"' . $class . '"';
	}
	$attrs = $attrs ? ' {' . implode( ',', $attrs ) . '}' : '';

	return "<!-- wp:details{$attrs} -->\n<details class=\"wp-block-details" . ( $class ? ' ' . $class : '' ) . '"' . ( $open ? ' open' : '' ) . '><summary>' . pumppress_sites_text( $summary ) . '</summary>' . $inner . "</details>\n<!-- /wp:details -->";
}

/**
 * List with a class.
 *
 * @param string[] $items Items.
 * @param string   $class Extra class.
 * @param string   $color Palette slug for the text or ''.
 * @param string   $size  Font size slug or ''.
 * @return string
 */
function pumppress_sites_mortar_list( array $items, $class = 'mortar-dash', $color = 'muted', $size = '' ) {
	$attrs = array( '"className":"' . $class . '"' );
	$cls   = array( 'wp-block-list', $class );
	if ( $color ) {
		$attrs[] = '"textColor":"' . $color . '"';
		$cls[]   = 'has-' . $color . '-color has-text-color';
	}
	if ( $size ) {
		$attrs[] = '"fontSize":"' . $size . '"';
		$cls[]   = 'has-' . $size . '-font-size';
	}

	$li = array();
	foreach ( $items as $item ) {
		$li[] = "<!-- wp:list-item -->\n<li>" . pumppress_sites_text( $item ) . "</li>\n<!-- /wp:list-item -->";
	}

	return '<!-- wp:list {' . implode( ',', $attrs ) . "} -->\n<ul class=\"" . implode( ' ', $cls ) . '">' . implode( "\n\n", $li ) . "</ul>\n<!-- /wp:list -->";
}

/**
 * Value in the display font above a small uppercase label.
 *
 * @param string $value Value.
 * @param string $label Label.
 * @param string $px    Value size.
 * @param string $color Palette slug for the value.
 * @return string
 */
function pumppress_sites_mortar_figure( $value, $label, $px = '20px', $color = 'green', $upper = true ) {
	return pumppress_sites_mortar_box(
		pumppress_sites_join(
			array(
				pumppress_sites_mortar_p(
					pumppress_sites_text( $value ),
					array(
						'color' => $color,
						'px'    => $px,
						'font'  => 'display',
						'weight' => '500',
						'lh'    => '1.1',
					)
				),
				pumppress_sites_mortar_p(
					pumppress_sites_text( $label ),
					$upper ? array(
						'color' => 'subtle',
						'px'    => '11px',
						'upper' => '1',
						'ls'    => '0.14em',
						'lh'    => '1.4',
					) : array(
						'color' => 'muted',
						'px'    => '14px',
					)
				),
			)
		),
		array( 'gap' => '4px' )
	);
}

/**
 * Plots.
 *
 * @return array<int, array{0: string, 1: string, 2: int, 3: int, 4: string, 5: int, 6: string}> Plot, type, beds, sq ft, aspect, price, status key.
 */
function pumppress_sites_mortar_plots() {
	$chiltern = __( 'The Chiltern', 'pumpmedya-sites' );
	$otmoor   = __( 'The Otmoor', 'pumpmedya-sites' );
	$thame    = __( 'The Thame', 'pumpmedya-sites' );
	$shotover = __( 'The Shotover', 'pumpmedya-sites' );
	$wychwood = __( 'The Wychwood', 'pumpmedya-sites' );
	$bledlow  = __( 'The Bledlow', 'pumpmedya-sites' );

	return array(
		array( '1', $chiltern, 3, 1010, __( 'South west garden', 'pumpmedya-sites' ), 429000, 'available' ),
		array( '2', $chiltern, 3, 1010, __( 'South garden', 'pumpmedya-sites' ), 425000, 'reserved' ),
		array( '3', $otmoor, 2, 720, __( 'East garden, parking court', 'pumpmedya-sites' ), 335000, 'available' ),
		array( '4', $otmoor, 2, 720, __( 'East garden, end of terrace', 'pumpmedya-sites' ), 339000, 'sold' ),
		array( '7', $thame, 3, 1180, __( 'West garden, green frontage', 'pumpmedya-sites' ), 489000, 'available' ),
		array( '8', $thame, 3, 1180, __( 'West garden, corner plot', 'pumpmedya-sites' ), 495000, 'reserved' ),
		array( '11', $shotover, 4, 1485, __( 'South garden, double garage', 'pumpmedya-sites' ), 629000, 'available' ),
		array( '12', $shotover, 4, 1485, __( 'South east garden', 'pumpmedya-sites' ), 625000, 'sold' ),
		array( '14', $wychwood, 4, 1760, __( 'Orchard boundary, cart shed', 'pumpmedya-sites' ), 749000, 'available' ),
		array( '15', $wychwood, 4, 1760, __( 'Orchard boundary', 'pumpmedya-sites' ), 745000, 'reserved' ),
		array( '18', $bledlow, 5, 2240, __( 'Backing open fields', 'pumpmedya-sites' ), 895000, 'available' ),
		array( '19', $bledlow, 5, 2240, __( 'Backing open fields, wider plot', 'pumpmedya-sites' ), 910000, 'soon' ),
		array( '22', $chiltern, 3, 1010, __( 'North west garden, on the green', 'pumpmedya-sites' ), 435000, 'available' ),
		array( '23', $thame, 3, 1180, __( 'Second release, spring 2027', 'pumpmedya-sites' ), 499000, 'soon' ),
	);
}

/**
 * The plot availability table: a core table, one row per plot. The status
 * is a coloured label inside the last cell; sold plots are greyed out.
 *
 * @return string
 */
function pumppress_sites_mortar_plot_table() {
	$status_labels = array(
		'available' => array( __( 'Available', 'pumpmedya-sites' ), '#1f3d2e', 'base' ),
		'reserved'  => array( __( 'Reserved', 'pumpmedya-sites' ), '#b5aa93', 'contrast' ),
		'sold'      => array( __( 'Sold', 'pumpmedya-sites' ), '#e7e0d2', 'subtle' ),
		'soon'      => array( __( 'Coming soon', 'pumpmedya-sites' ), 'transparent', 'muted' ),
	);

	$body = '';
	foreach ( pumppress_sites_mortar_plots() as $plot ) {
		$gone = 'sold' === $plot[6];
		$cell = function ( $text ) use ( $gone ) {
			$text = pumppress_sites_text( $text );
			return $gone ? '<mark style="background-color:transparent" class="has-inline-color has-subtle-color">' . $text . '</mark>' : $text;
		};

		$price = 'soon' === $plot[6] ? __( 'On application', 'pumpmedya-sites' ) : pumppress_sites_mortar_money( $plot[5] );
		/* translators: %s: floor area in square feet. */
		$size   = sprintf( __( '%s sq ft', 'pumpmedya-sites' ), number_format( $plot[3] ) );
		$status = $status_labels[ $plot[6] ];

		$body .= '<tr><th scope="row">' . $cell( $plot[0] ) . '</th><td>' . $cell( $plot[1] ) . '</td><td>' . $cell( (string) $plot[2] ) . '</td><td>' . $cell( $size ) . '</td><td>' . $cell( $plot[4] ) . '</td><td>' . $cell( $price ) . '</td>'
			. '<td><mark style="background-color:' . $status[1] . '" class="has-inline-color has-' . $status[2] . '-color">' . pumppress_sites_text( $status[0] ) . '</mark></td></tr>';
	}

	$head = '';
	foreach ( array( __( 'Plot', 'pumpmedya-sites' ), __( 'House type', 'pumpmedya-sites' ), __( 'Beds', 'pumpmedya-sites' ), __( 'Size', 'pumpmedya-sites' ), __( 'Aspect', 'pumpmedya-sites' ), __( 'Price', 'pumpmedya-sites' ), __( 'Status', 'pumpmedya-sites' ) ) as $label ) {
		$head .= '<th scope="col">' . pumppress_sites_text( $label ) . '</th>';
	}

	return '<!-- wp:table {"hasFixedLayout":false,"className":"mortar-plots"} -->' . "\n"
		. '<figure class="wp-block-table mortar-plots"><table><thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table>'
		. '<figcaption class="wp-element-caption">' . pumppress_sites_text( __( 'Prices correct at 12 August. Plots move quickly; reserving takes the plot off sale for 42 days.', 'pumpmedya-sites' ) ) . '</figcaption></figure>'
		. "\n<!-- /wp:table -->";
}

/**
 * House types.
 *
 * @return array<int, array<string, mixed>>
 */
function pumppress_sites_mortar_house_types() {
	return array(
		array(
			'slug'  => 'otmoor',
			'name'  => __( 'The Otmoor', 'pumpmedya-sites' ),
			'beds'  => 2,
			'baths' => 1,
			'sqft'  => 720,
			'from'  => 335000,
			'style' => __( 'Two bedroom terrace', 'pumpmedya-sites' ),
			'alt'   => __( 'The Otmoor, a two bedroom terrace', 'pumpmedya-sites' ),
			'blurb' => __( 'Two rooms downstairs rather than one long knock through, so the kitchen can be shut off. Two allocated spaces in the parking court and a shed on a paved base.', 'pumpmedya-sites' ),
			'rooms' => array(
				__( 'Kitchen and dining 4.1m x 3.2m', 'pumpmedya-sites' ),
				__( 'Sitting room 4.1m x 3.6m', 'pumpmedya-sites' ),
				__( 'Bedroom one 3.6m x 3.2m', 'pumpmedya-sites' ),
				__( 'Bedroom two 3.1m x 2.4m', 'pumpmedya-sites' ),
			),
		),
		array(
			'slug'  => 'chiltern',
			'name'  => __( 'The Chiltern', 'pumpmedya-sites' ),
			'beds'  => 3,
			'baths' => 2,
			'sqft'  => 1010,
			'from'  => 425000,
			'style' => __( 'Three bedroom semi detached', 'pumpmedya-sites' ),
			'alt'   => __( 'The Chiltern, a three bedroom semi detached', 'pumpmedya-sites' ),
			'blurb' => __( 'The type most families take. Kitchen across the back with doors to the garden, a study nook under the stairs and an en suite to bedroom one.', 'pumpmedya-sites' ),
			'rooms' => array(
				__( 'Kitchen and family 6.2m x 3.4m', 'pumpmedya-sites' ),
				__( 'Sitting room 4.8m x 3.4m', 'pumpmedya-sites' ),
				__( 'Bedroom one 4.0m x 3.3m', 'pumpmedya-sites' ),
				__( 'Bedroom two 3.5m x 3.0m', 'pumpmedya-sites' ),
				__( 'Bedroom three 3.0m x 2.3m', 'pumpmedya-sites' ),
			),
		),
		array(
			'slug'  => 'thame',
			'name'  => __( 'The Thame', 'pumpmedya-sites' ),
			'beds'  => 3,
			'baths' => 2,
			'sqft'  => 1180,
			'from'  => 489000,
			'style' => __( 'Three bedroom detached', 'pumpmedya-sites' ),
			'alt'   => __( 'The Thame, a three bedroom detached', 'pumpmedya-sites' ),
			'blurb' => __( 'Detached on a narrow plot, with a single garage set back and a side door into a boot room. The stairs turn away from the front door so the hall stays useful.', 'pumpmedya-sites' ),
			'rooms' => array(
				__( 'Kitchen and dining 6.6m x 3.5m', 'pumpmedya-sites' ),
				__( 'Sitting room 5.0m x 3.6m', 'pumpmedya-sites' ),
				__( 'Boot room 2.4m x 1.8m', 'pumpmedya-sites' ),
				__( 'Bedroom one 4.2m x 3.4m', 'pumpmedya-sites' ),
				__( 'Bedroom two 3.6m x 3.1m', 'pumpmedya-sites' ),
			),
		),
		array(
			'slug'  => 'shotover',
			'name'  => __( 'The Shotover', 'pumpmedya-sites' ),
			'beds'  => 4,
			'baths' => 3,
			'sqft'  => 1485,
			'from'  => 625000,
			'style' => __( 'Four bedroom detached', 'pumpmedya-sites' ),
			'alt'   => __( 'The Shotover, a four bedroom detached', 'pumpmedya-sites' ),
			'blurb' => __( 'Two rooms deep with a double garage. A utility off the kitchen takes the noise, and the fourth bedroom is a proper double rather than a box room.', 'pumpmedya-sites' ),
			'rooms' => array(
				__( 'Kitchen and family 7.4m x 3.8m', 'pumpmedya-sites' ),
				__( 'Sitting room 5.4m x 3.9m', 'pumpmedya-sites' ),
				__( 'Study 3.0m x 2.6m', 'pumpmedya-sites' ),
				__( 'Bedroom one 4.6m x 3.8m with dressing area', 'pumpmedya-sites' ),
				__( 'Bedroom two 4.0m x 3.4m', 'pumpmedya-sites' ),
			),
		),
		array(
			'slug'  => 'wychwood',
			'name'  => __( 'The Wychwood', 'pumpmedya-sites' ),
			'beds'  => 4,
			'baths' => 3,
			'sqft'  => 1760,
			'from'  => 745000,
			'style' => __( 'Four bedroom detached with cart shed', 'pumpmedya-sites' ),
			'alt'   => __( 'The Wychwood, a four bedroom detached with cart shed', 'pumpmedya-sites' ),
			'blurb' => __( 'Stone fronted, on the orchard boundary. An open cart shed replaces the garage, and the kitchen looks down the long garden rather than at the neighbour.', 'pumpmedya-sites' ),
			'rooms' => array(
				__( 'Kitchen, dining and garden room 9.1m x 4.0m', 'pumpmedya-sites' ),
				__( 'Sitting room 6.0m x 4.0m', 'pumpmedya-sites' ),
				__( 'Snug 3.6m x 3.2m', 'pumpmedya-sites' ),
				__( 'Bedroom one 4.8m x 4.0m', 'pumpmedya-sites' ),
				__( 'Bedroom two 4.2m x 3.6m', 'pumpmedya-sites' ),
			),
		),
		array(
			'slug'  => 'bledlow',
			'name'  => __( 'The Bledlow', 'pumpmedya-sites' ),
			'beds'  => 5,
			'baths' => 4,
			'sqft'  => 2240,
			'from'  => 895000,
			'style' => __( 'Five bedroom detached', 'pumpmedya-sites' ),
			'alt'   => __( 'The Bledlow, a five bedroom detached', 'pumpmedya-sites' ),
			'blurb' => __( 'Six plots only, all backing the fields. Three reception rooms, a plant room for the heat pump and cylinder, and a first floor landing wide enough to sit in.', 'pumpmedya-sites' ),
			'rooms' => array(
				__( 'Kitchen and family 9.6m x 4.4m', 'pumpmedya-sites' ),
				__( 'Sitting room 6.4m x 4.2m', 'pumpmedya-sites' ),
				__( 'Dining room 4.4m x 3.6m', 'pumpmedya-sites' ),
				__( 'Bedroom one 5.2m x 4.4m', 'pumpmedya-sites' ),
				__( 'Bedroom two 4.6m x 3.8m', 'pumpmedya-sites' ),
			),
		),
	);
}

/**
 * House type cards for the home page.
 *
 * @param int $count Number of types from the top.
 * @return string
 */
function pumppress_sites_mortar_type_cards( $count = 3 ) {
	$out = array();
	foreach ( array_slice( pumppress_sites_mortar_house_types(), 0, $count ) as $type ) {
		/* translators: %s: number of bathrooms. */
		$meta = sprintf( __( '%1$s sq ft · %2$s bath', 'pumpmedya-sites' ), number_format( $type['sqft'] ), $type['baths'] );

		$foot = pumppress_sites_mortar_box(
			pumppress_sites_mortar_p(
				pumppress_sites_text( pumppress_sites_mortar_money( $type['from'] ) ),
				array(
					'color'  => 'green',
					'px'     => '24px',
					'font'   => 'display',
					'weight' => '500',
				)
			)
			. "\n\n" . pumppress_sites_mortar_p( pumppress_sites_text( $meta ), array( 'color' => 'subtle', 'px' => '13px' ) ),
			array(
				'class'  => 'mortar-card-foot',
				'border' => array(
					'side'  => 'top',
					'color' => 'line',
					'width' => '1px',
				),
				'pad'    => array( 'top' => '14px' ),
				'layout' => pumppress_sites_mortar_flex( 'space-between', false, 'bottom' ),
			)
		);

		$body = pumppress_sites_mortar_box(
			pumppress_sites_join(
				array(
					pumppress_sites_mortar_p(
						pumppress_sites_text( $type['style'] ),
						array(
							'color'  => 'accent',
							'px'     => '12px',
							'upper'  => '1',
							'ls'     => '0.14em',
							'weight' => '700',
						)
					),
					pumppress_sites_mortar_h( '<a href="' . esc_url( pumppress_sites_mortar_url( 'the-homes' ) . '#' . $type['slug'] ) . '">' . pumppress_sites_text( $type['name'] ) . '</a>', 3, 'green' ),
					pumppress_sites_mortar_p( pumppress_sites_text( $type['blurb'] ), array( 'color' => 'muted', 'size' => 'small' ) ),
					$foot,
				)
			),
			array(
				'pad' => array(
					'top'    => '22px',
					'right'  => '24px',
					'bottom' => '26px',
					'left'   => '24px',
				),
				'gap' => '10px',
			)
		);

		$out[] = pumppress_sites_mortar_box(
			pumppress_sites_mortar_image( $type['slug'] . '.svg', $type['alt'], '5/4', '' ) . "\n\n" . $body,
			array(
				'class'  => 'mortar-card',
				'border' => array(
					'color'  => 'line',
					'width'  => '1px',
					'radius' => '3px',
				),
				'bg'     => 'base',
				'gap'    => '0',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), min( 3, count( $out ) ), '16rem', '50', 'var:preset|spacing|50' );
}

/**
 * The specification sheet: one details block per group, the first open.
 *
 * @return string
 */
function pumppress_sites_mortar_spec_sheet() {
	$groups = array(
		array(
			__( 'Kitchen', 'pumpmedya-sites' ),
			array(
				__( 'Hand painted shaker units with soft close doors and drawers', 'pumpmedya-sites' ),
				__( '20mm quartz worktops and upstands, four colours to choose from', 'pumpmedya-sites' ),
				__( 'Induction hob, single oven and integrated dishwasher', 'pumpmedya-sites' ),
				__( 'Integrated fridge freezer and recirculating extractor', 'pumpmedya-sites' ),
				__( 'Under unit LED lighting on its own switch', 'pumpmedya-sites' ),
			),
		),
		array(
			__( 'Bathrooms', 'pumpmedya-sites' ),
			array(
				__( 'White sanitaryware with brushed chrome brassware', 'pumpmedya-sites' ),
				__( 'Full height porcelain tiling to shower enclosures, half height elsewhere', 'pumpmedya-sites' ),
				__( 'Thermostatic shower with 200mm fixed head to the en suite', 'pumpmedya-sites' ),
				__( 'Heated towel rail in every bathroom and en suite', 'pumpmedya-sites' ),
				__( 'Shaver socket and demist mirror to the bedroom one en suite', 'pumpmedya-sites' ),
			),
		),
		array(
			__( 'Interior finish', 'pumpmedya-sites' ),
			array(
				__( 'Oak veneered internal doors with brushed steel ironmongery', 'pumpmedya-sites' ),
				__( 'Walls in a warm off white, woodwork in satinwood', 'pumpmedya-sites' ),
				__( 'Engineered oak flooring to the hall, kitchen and dining areas', 'pumpmedya-sites' ),
				__( '100mm skirting and moulded architrave throughout', 'pumpmedya-sites' ),
				__( 'Fitted wardrobe with hanging rail and shelf to bedroom one', 'pumpmedya-sites' ),
			),
		),
		array(
			__( 'Heating and energy', 'pumpmedya-sites' ),
			array(
				__( 'Air source heat pump with a 210 litre cylinder, no gas connection', 'pumpmedya-sites' ),
				__( 'Underfloor heating to the ground floor, radiators above', 'pumpmedya-sites' ),
				__( 'Triple glazed windows, u value 0.9, in grey aluminium clad timber', 'pumpmedya-sites' ),
				__( 'Air tightness tested at 3.0 or better on every plot', 'pumpmedya-sites' ),
				__( 'EPC A predicted, with the tested certificate issued at handover', 'pumpmedya-sites' ),
				__( '7kW car charger to every plot and solar panels to the rear roof slope', 'pumpmedya-sites' ),
			),
		),
		array(
			__( 'Outside', 'pumpmedya-sites' ),
			array(
				__( 'Turf to the rear garden, planted beds and hedging to the front', 'pumpmedya-sites' ),
				__( 'Close boarded fencing to boundaries, 1.8m to rear gardens', 'pumpmedya-sites' ),
				__( 'Sandstone patio, sized to the plot', 'pumpmedya-sites' ),
				__( 'Outside tap and two double sockets under cover', 'pumpmedya-sites' ),
				__( 'Bin and cycle store built in stone to match the house', 'pumpmedya-sites' ),
			),
		),
		array(
			__( 'Warranty and aftercare', 'pumpmedya-sites' ),
			array(
				__( 'NHBC Buildmark ten year warranty', 'pumpmedya-sites' ),
				__( 'Two year Ridgeway defects cover, run by our own team', 'pumpmedya-sites' ),
				__( 'Home demonstration before the day you move in', 'pumpmedya-sites' ),
				__( 'Seven day and eight week courtesy visits from your site manager', 'pumpmedya-sites' ),
				__( 'Digital home file with every manual, certificate and paint code', 'pumpmedya-sites' ),
			),
		),
	);

	$rows = array();
	foreach ( $groups as $index => $group ) {
		$rows[] = pumppress_sites_mortar_details( $group[0], pumppress_sites_mortar_list( $group[1], 'mortar-dash', 'muted' ), 0 === $index, 'mortar-spec-row' );
	}

	return pumppress_sites_mortar_box(
		implode( "\n\n", $rows ),
		array(
			'class'  => 'mortar-spec',
			'border' => array(
				'color'  => 'line',
				'width'  => '1px',
				'radius' => '3px',
			),
			'bg'     => 'base',
			'gap'    => '0',
		)
	);
}

/**
 * Travel times as a core table: the destination with its note, then the
 * time by car and the time by train or on foot.
 *
 * @return string
 */
function pumppress_sites_mortar_travel_table() {
	$rows = array(
		array( __( 'Wheatley village centre', 'pumpmedya-sites' ), __( '3 min', 'pumpmedya-sites' ), __( '9 min walk', 'pumpmedya-sites' ), __( 'Shop, butcher, two pubs and the surgery', 'pumpmedya-sites' ) ),
		array( __( 'M40 junction 8', 'pumpmedya-sites' ), __( '5 min', 'pumpmedya-sites' ), __( 'No rail link', 'pumpmedya-sites' ), __( 'London 55 min, Birmingham 70 min by road', 'pumpmedya-sites' ) ),
		array( __( 'Oxford city centre', 'pumpmedya-sites' ), __( '22 min', 'pumpmedya-sites' ), __( '35 min by bus', 'pumpmedya-sites' ), __( 'Thornhill park and ride, 8 min by car', 'pumpmedya-sites' ) ),
		array( __( 'Haddenham and Thame Parkway', 'pumpmedya-sites' ), __( '14 min', 'pumpmedya-sites' ), __( '38 min to Marylebone', 'pumpmedya-sites' ), __( 'Two fast trains an hour at peak', 'pumpmedya-sites' ) ),
		array( __( 'Oxford Parkway', 'pumpmedya-sites' ), __( '26 min', 'pumpmedya-sites' ), __( '55 min to Marylebone', 'pumpmedya-sites' ), __( 'Direct service, parking on site', 'pumpmedya-sites' ) ),
		array( __( 'Bicester Village', 'pumpmedya-sites' ), __( '28 min', 'pumpmedya-sites' ), __( 'No rail link', 'pumpmedya-sites' ), __( 'Outlet shopping and the Chiltern line', 'pumpmedya-sites' ) ),
	);

	$body = '';
	foreach ( $rows as $row ) {
		$body .= '<tr><th scope="row"><strong>' . pumppress_sites_text( $row[0] ) . '</strong><br>' . pumppress_sites_text( $row[3] ) . '</th><td>' . pumppress_sites_text( $row[1] ) . '</td><td>' . pumppress_sites_text( $row[2] ) . '</td></tr>';
	}

	return '<!-- wp:table {"hasFixedLayout":false,"className":"mortar-travel"} -->' . "\n"
		. '<figure class="wp-block-table mortar-travel"><table><thead><tr><th scope="col">' . pumppress_sites_text( __( 'Destination', 'pumpmedya-sites' ) ) . '</th><th scope="col">' . pumppress_sites_text( __( 'By car', 'pumpmedya-sites' ) ) . '</th><th scope="col">' . pumppress_sites_text( __( 'By train or foot', 'pumpmedya-sites' ) ) . '</th></tr></thead>'
		. '<tbody>' . $body . '</tbody></table>'
		/* translators: %s: postcode. */
		. '<figcaption class="wp-element-caption">' . pumppress_sites_text( sprintf( __( 'Times are typical off peak journeys from the sales suite postcode %s.', 'pumpmedya-sites' ), 'OX33 1YB' ) ) . '</figcaption></figure>'
		. "\n<!-- /wp:table -->";
}

/**
 * Incentives on a green band, four cells.
 *
 * @return string
 */
function pumppress_sites_mortar_incentives() {
	$items = array(
		array( __( 'Part exchange', 'pumpmedya-sites' ), __( 'Up to 100% of the agreed value', 'pumpmedya-sites' ), __( 'We buy your current home at a value agreed from two independent valuations, so there is no chain and no estate agent fee. Available on plots over £480,000.', 'pumpmedya-sites' ) ),
		array( __( 'Assisted move', 'pumpmedya-sites' ), __( 'We pay the agent fee', 'pumpmedya-sites' ), __( 'You stay in your home while we instruct and pay a local agent to sell it. You keep the sale price and we cover the commission up to £4,500.', 'pumpmedya-sites' ) ),
		array( __( 'Deposit contribution', 'pumpmedya-sites' ), __( 'Up to £15,000', 'pumpmedya-sites' ), __( 'Five per cent of the purchase price towards your deposit on selected plots reserved before 31 October, or taken as flooring, blinds and turf instead.', 'pumpmedya-sites' ) ),
		array( __( 'Stamp duty paid', 'pumpmedya-sites' ), __( 'On plots 3, 7 and 22', 'pumpmedya-sites' ), __( 'We settle the stamp duty land tax on the three plots released this month. That is worth £11,450 on plot 7 at the standard residential rate.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $items as $item ) {
		$out[] = pumppress_sites_mortar_box(
			pumppress_sites_join(
				array(
					pumppress_sites_mortar_h( pumppress_sites_text( $item[0] ), 3, '', '21px' ),
					pumppress_sites_mortar_p(
						pumppress_sites_text( $item[1] ),
						array(
							'color'  => 'stone',
							'px'     => '26px',
							'font'   => 'display',
							'weight' => '500',
							'lh'     => '1.2',
						)
					),
					pumppress_sites_mortar_p( pumppress_sites_text( $item[2] ), array( 'color' => 'on-green-soft', 'size' => 'small' ) ),
				)
			),
			array(
				'bg'     => 'green',
				'pad'    => array(
					'top'    => '30px',
					'right'  => '26px',
					'bottom' => '32px',
					'left'   => '26px',
				),
				'gap'    => '10px',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 4, '14rem', '50', '1px' );
}

/**
 * Six steps from first visit to keys.
 *
 * @return string
 */
function pumppress_sites_mortar_steps() {
	$steps = array(
		array( __( 'Register your interest', 'pumpmedya-sites' ), __( 'You get the price list, the plot plan and the specification by email the same day, then a call when a plot in your bracket is released.', 'pumpmedya-sites' ) ),
		array( __( 'Visit the sales suite', 'pumpmedya-sites' ), __( 'Thursday to Monday, no appointment needed. We walk the site in boots, show you the show home and mark your plot on the layout.', 'pumpmedya-sites' ) ),
		array( __( 'Reserve for £1,000', 'pumpmedya-sites' ), __( 'The plot comes off sale for 42 days and the price is fixed in writing. The fee comes off your purchase price and is refundable for 14 days.', 'pumpmedya-sites' ) ),
		array( __( 'Choose your finishes', 'pumpmedya-sites' ), __( 'Worktops, tiles, flooring and paint, chosen with our interiors manager while the plot is at first fix. Nothing is charged as an extra unless you ask for it.', 'pumpmedya-sites' ) ),
		array( __( 'Home demonstration', 'pumpmedya-sites' ), __( 'Two weeks before legal completion you spend an hour in the finished house learning where everything is and how the heat pump runs.', 'pumpmedya-sites' ) ),
		array( __( 'Keys and two year cover', 'pumpmedya-sites' ), __( 'You complete on a date agreed ten weeks in advance. Your site manager visits at seven days and eight weeks, and stays your contact for two years.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $steps as $index => $step ) {
		$out[] = pumppress_sites_mortar_box(
			pumppress_sites_join(
				array(
					pumppress_sites_mortar_p(
						pumppress_sites_text( str_pad( (string) ( $index + 1 ), 2, '0', STR_PAD_LEFT ) ),
						array(
							'color' => 'accent',
							'px'    => '15px',
							'font'  => 'display',
							'weight' => '500',
							'ls'    => '0.2em',
						)
					),
					pumppress_sites_mortar_h( pumppress_sites_text( $step[0] ), 3, 'green', '21px' ),
					pumppress_sites_mortar_p( pumppress_sites_text( $step[1] ), array( 'color' => 'muted', 'size' => 'small' ) ),
				)
			),
			array(
				'border' => array(
					'side'  => 'top',
					'color' => 'line',
					'width' => '1px',
				),
				'pad'    => array( 'top' => '26px' ),
				'gap'    => '8px',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '14rem', '50', 'var:preset|spacing|50' );
}

/**
 * Past developments.
 *
 * @return string
 */
function pumppress_sites_mortar_past() {
	$items = array(
		array( 'millers-yard.svg', __( 'Millers Yard', 'pumpmedya-sites' ), __( 'Chinnor', 'pumpmedya-sites' ), '2024', 42, __( 'Sold out in nine months. Two courtyards on a former haulage yard.', 'pumpmedya-sites' ) ),
		array( 'the-nurseries.svg', __( 'The Nurseries', 'pumpmedya-sites' ), __( 'Kidlington', 'pumpmedya-sites' ), '2022', 86, __( 'Our first all electric scheme. EPC A across every plot.', 'pumpmedya-sites' ) ),
		array( 'bakers-furlong.svg', __( 'Bakers Furlong', 'pumpmedya-sites' ), __( 'Faringdon', 'pumpmedya-sites' ), '2021', 34, __( 'Stone from the Burford quarry, matched to the terrace opposite.', 'pumpmedya-sites' ) ),
		array( 'old-dairy-court.svg', __( 'Old Dairy Court', 'pumpmedya-sites' ), __( 'Watlington', 'pumpmedya-sites' ), '2019', 28, __( 'A dairy conversion with new houses behind, in a conservation area.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $items as $item ) {
		/* translators: 1: place, 2: year, 3: number of homes. */
		$meta  = sprintf( __( '%1$s · %2$s · %3$s homes', 'pumpmedya-sites' ), $item[2], $item[3], $item[4] );
		/* translators: 1: development name, 2: place. */
		$alt   = sprintf( __( '%1$s, %2$s', 'pumpmedya-sites' ), $item[1], $item[2] );
		$out[] = pumppress_sites_mortar_box(
			pumppress_sites_join(
				array(
					pumppress_sites_mortar_image( $item[0], $alt, '4/3', '3px' ),
					pumppress_sites_mortar_box(
						pumppress_sites_join(
							array(
								pumppress_sites_mortar_p(
									pumppress_sites_text( $item[1] ),
									array(
										'color'  => 'green',
										'px'     => '20px',
										'font'   => 'display',
										'weight' => '500',
										'lh'     => '1.2',
									)
								),
								pumppress_sites_mortar_p(
									pumppress_sites_text( $meta ),
									array(
										'color'  => 'accent',
										'px'     => '12px',
										'upper'  => '1',
										'ls'     => '0.12em',
									)
								),
								pumppress_sites_mortar_p( pumppress_sites_text( $item[5] ), array( 'color' => 'muted', 'px' => '14px' ) ),
							)
						),
						array(
							'pad' => array( 'top' => '14px' ),
							'gap' => '6px',
						)
					),
				)
			),
			array( 'gap' => '0' )
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 4, '13rem', '50', '20px' );
}

/**
 * Questions as details blocks, the first open.
 *
 * @return string
 */
function pumppress_sites_mortar_faqs() {
	$faqs = array(
		array( __( 'Can I reserve a plot before the show home opens?', 'pumpmedya-sites' ), __( 'Yes. Nine plots at Wheatley Rise are released off plan and four are already reserved that way. You see the layout, the plot plan, the specification and the finished house type at Chinnor before you decide.', 'pumpmedya-sites' ) ),
		array( __( 'What does the £1,000 reservation fee do?', 'pumpmedya-sites' ), __( 'It takes the plot off sale for 42 days, fixes the price in writing and starts the legal work. It comes off the purchase price at completion and is fully refundable in the first 14 days.', 'pumpmedya-sites' ) ),
		array( __( 'How accurate is the completion date?', 'pumpmedya-sites' ), __( 'We give a calendar month at reservation and a fixed date ten weeks out. Across our last three schemes, 94% of completions happened in the month first quoted.', 'pumpmedya-sites' ) ),
		array( __( 'Are the homes freehold?', 'pumpmedya-sites' ), __( 'Yes, all 68 are freehold. There is an estate management charge of £186 a year for the greens, the orchard and the private drives, held by a residents company you become a member of.', 'pumpmedya-sites' ) ),
		array( __( 'Can I change the specification?', 'pumpmedya-sites' ), __( 'Until first fix, yes. Worktops, tiles, flooring, paint colours and the kitchen layout are all choices. Structural changes are not, because they have been through building control.', 'pumpmedya-sites' ) ),
		array( __( 'What happens if something goes wrong after I move in?', 'pumpmedya-sites' ), __( 'You have two years of cover direct with our own team and ten years of Buildmark warranty behind it. Report it by email or on the number in your home file and we come out; we do not route you through a call centre.', 'pumpmedya-sites' ) ),
	);

	$rows = array();
	foreach ( $faqs as $index => $faq ) {
		$rows[] = pumppress_sites_mortar_details( $faq[0], pumppress_sites_mortar_p( pumppress_sites_text( $faq[1] ), array( 'color' => 'muted' ) ), 0 === $index, 'mortar-faq' );
	}

	return pumppress_sites_mortar_box(
		implode( "\n\n", $rows ),
		array(
			'class'      => 'mortar-faqs',
			'border'     => array(
				'side'  => 'top',
				'color' => 'line',
				'width' => '1px',
			),
			'margin_top' => 'var:preset|spacing|50',
			'gap'        => '0',
		)
	);
}

/**
 * Notes with a stone coloured rule on the left.
 *
 * @param array<int, array{0: string, 1: string}> $items Label and HTML pairs.
 * @param bool                                   $label_first Label above the text.
 * @return string
 */
function pumppress_sites_mortar_notes( array $items, $label_first = true ) {
	$out = array();
	foreach ( $items as $item ) {
		$label = pumppress_sites_mortar_p(
			pumppress_sites_text( $item[0] ),
			$label_first ? array(
				'color'  => 'subtle',
				'px'     => '11px',
				'upper'  => '1',
				'ls'     => '0.14em',
				'weight' => '700',
			) : array( 'weight' => '700' )
		);
		$out[] = pumppress_sites_mortar_box(
			$label . "\n\n" . pumppress_sites_mortar_p( $item[1], array( 'color' => $label_first ? '' : 'subtle', 'size' => $label_first ? '' : 'small' ) ),
			array(
				'border' => array(
					'side'  => 'left',
					'color' => 'stone',
					'width' => '2px',
				),
				'pad'    => array( 'left' => '18px' ),
				'gap'    => '3px',
			)
		);
	}

	return implode( "\n\n", $out );
}
