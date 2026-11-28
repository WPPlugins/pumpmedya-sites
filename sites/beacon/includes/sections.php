<?php
/**
 * Beacon: content and Beacon specific sections used by the Beacon patterns.
 *
 * Generic pieces (sections, grids, columns, images) come from the shared
 * library in includes/blocks.php; this file holds only the Beacon content, its
 * colour choices and the small block builders the Beacon design needs on top
 * of the shared ones (mono labels, dark sections, plan cards). Everything
 * returns block markup in the form the block editor saves, so a page opened
 * and saved in the editor without changes keeps the same content. Text is
 * translatable and escaped here; the patterns print the result.
 *
 * Beacon is a fictional business. Every name, figure, price and certificate
 * is invented for the demo.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

if ( function_exists( 'pumppress_sites_beacon_plans' ) ) {
	return;
}

/**
 * Helpdesk number shown on the site.
 *
 * @return string
 */
function pumppress_sites_beacon_helpdesk() {
	return '0118 402 7151';
}

/**
 * Helpdesk link.
 *
 * @return string
 */
function pumppress_sites_beacon_helpdesk_href() {
	return 'tel:+441184027151';
}

/**
 * Office number shown on the site.
 *
 * @return string
 */
function pumppress_sites_beacon_phone() {
	return '0118 402 7150';
}

/**
 * Office phone link.
 *
 * @return string
 */
function pumppress_sites_beacon_phone_href() {
	return 'tel:+441184027150';
}

/**
 * Helpdesk email address.
 *
 * @return string
 */
function pumppress_sites_beacon_email() {
	return 'helpdesk@beaconitservices.example';
}

/**
 * New enquiries email address.
 *
 * @return string
 */
function pumppress_sites_beacon_sales() {
	return 'hello@beaconitservices.example';
}

/**
 * URL of an imported Beacon page.
 *
 * @param string $page Page slug from site.json.
 * @return string
 */
function pumppress_sites_beacon_url( $page ) {
	return pumppress_sites_page_url( 'beacon', $page );
}

/**
 * Turns a style preset reference into a CSS variable.
 *
 * @param string $value Value, for example var:preset|spacing|30.
 * @return string
 */
function pumppress_sites_beacon_var( $value ) {
	$value = (string) $value;
	if ( 0 === strpos( $value, 'var:preset|' ) ) {
		return 'var(--wp--preset--' . str_replace( '|', '--', substr( $value, 11 ) ) . ')';
	}
	return $value;
}

/**
 * Renders a block style object as the inline style the editor saves.
 *
 * Supports the keys the Beacon builders use: color, border (flat or by side,
 * with a radius), spacing (margin and padding), dimensions and typography.
 *
 * @param array $style Block style attribute.
 * @return string
 */
function pumppress_sites_beacon_css( array $style ) {
	$css = array();

	if ( isset( $style['color'] ) ) {
		if ( isset( $style['color']['gradient'] ) ) {
			$css[] = 'background:' . $style['color']['gradient'];
		}
		if ( isset( $style['color']['text'] ) ) {
			$css[] = 'color:' . $style['color']['text'];
		}
		if ( isset( $style['color']['background'] ) ) {
			$css[] = 'background-color:' . $style['color']['background'];
		}
	}

	if ( isset( $style['border'] ) ) {
		$border = $style['border'];
		foreach ( array( 'color', 'style', 'width' ) as $key ) {
			if ( isset( $border[ $key ] ) ) {
				$css[] = 'border-' . $key . ':' . pumppress_sites_beacon_var( $border[ $key ] );
			}
		}
		foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {
			if ( isset( $border[ $side ] ) ) {
				foreach ( array( 'color', 'style', 'width' ) as $key ) {
					if ( isset( $border[ $side ][ $key ] ) ) {
						$css[] = 'border-' . $side . '-' . $key . ':' . pumppress_sites_beacon_var( $border[ $side ][ $key ] );
					}
				}
			}
		}
		if ( isset( $border['radius'] ) ) {
			$css[] = 'border-radius:' . $border['radius'];
		}
	}

	if ( isset( $style['dimensions']['minHeight'] ) ) {
		$css[] = 'min-height:' . $style['dimensions']['minHeight'];
	}

	if ( isset( $style['spacing'] ) ) {
		foreach ( array( 'margin', 'padding' ) as $kind ) {
			if ( isset( $style['spacing'][ $kind ] ) ) {
				foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {
					if ( isset( $style['spacing'][ $kind ][ $side ] ) ) {
						$css[] = $kind . '-' . $side . ':' . pumppress_sites_beacon_var( $style['spacing'][ $kind ][ $side ] );
					}
				}
			}
		}
	}

	if ( isset( $style['typography'] ) ) {
		$map = array(
			'fontSize'       => 'font-size',
			'fontStyle'      => 'font-style',
			'fontWeight'     => 'font-weight',
			'letterSpacing'  => 'letter-spacing',
			'lineHeight'     => 'line-height',
			'textDecoration' => 'text-decoration',
			'textTransform'  => 'text-transform',
		);
		foreach ( $map as $key => $property ) {
			if ( isset( $style['typography'][ $key ] ) ) {
				$css[] = $property . ':' . $style['typography'][ $key ];
			}
		}
	}

	return implode( ';', $css );
}

/**
 * Builds one core block (group, paragraph or heading) the way the editor saves it.
 *
 * @param string $name  Block name without the core/ prefix.
 * @param string $inner Inner HTML (paragraph, heading) or inner blocks (group).
 * @param array  $o {
 *     Optional.
 *
 *     @type string $class  Custom class name.
 *     @type string $align  wide or full (group).
 *     @type string $bg     Background palette slug.
 *     @type string $color  Text palette slug.
 *     @type string $font   Font family slug.
 *     @type string $size   Font size slug.
 *     @type array  $style  Block style attribute.
 *     @type array  $layout Group layout.
 *     @type string $anchor HTML anchor.
 *     @type int    $level  Heading level.
 * }
 * @return string
 */
function pumppress_sites_beacon_block( $name, $inner, array $o = array() ) {
	$o = array_merge(
		array(
			'class'  => '',
			'align'  => '',
			'bg'     => '',
			'color'  => '',
			'font'   => '',
			'size'   => '',
			'style'  => array(),
			'layout' => null,
			'anchor' => '',
			'level'  => 2,
		),
		$o
	);

	$style = $o['style'];
	$attrs = array();
	if ( 'heading' === $name && 2 !== (int) $o['level'] ) {
		$attrs['level'] = (int) $o['level'];
	}
	if ( $o['align'] ) {
		$attrs['align'] = $o['align'];
	}
	if ( $o['class'] ) {
		$attrs['className'] = $o['class'];
	}
	if ( $style ) {
		$attrs['style'] = $style;
	}
	if ( $o['bg'] ) {
		$attrs['backgroundColor'] = $o['bg'];
	}
	if ( $o['color'] ) {
		$attrs['textColor'] = $o['color'];
	}
	if ( $o['size'] ) {
		$attrs['fontSize'] = $o['size'];
	}
	if ( $o['font'] ) {
		$attrs['fontFamily'] = $o['font'];
	}
	if ( $o['layout'] ) {
		$attrs['layout'] = $o['layout'];
	}
	if ( $o['anchor'] ) {
		$attrs['anchor'] = $o['anchor'];
	}

	$classes = array();
	if ( 'group' === $name ) {
		$classes[] = 'wp-block-group';
	}
	if ( 'heading' === $name ) {
		$classes[] = 'wp-block-heading';
	}
	if ( $o['align'] ) {
		$classes[] = 'align' . $o['align'];
	}
	if ( isset( $style['typography']['textAlign'] ) ) {
		$classes[] = 'has-text-align-' . $style['typography']['textAlign'];
	}
	if ( isset( $style['border']['color'] ) ) {
		$classes[] = 'has-border-color';
	}
	if ( $o['color'] ) {
		$classes[] = 'has-' . $o['color'] . '-color';
	}
	if ( $o['bg'] ) {
		$classes[] = 'has-' . $o['bg'] . '-background-color';
	}
	if ( $o['color'] || isset( $style['color']['text'] ) ) {
		$classes[] = 'has-text-color';
	}
	if ( $o['bg'] || isset( $style['color']['gradient'] ) || isset( $style['color']['background'] ) ) {
		$classes[] = 'has-background';
	}
	if ( $o['font'] ) {
		$classes[] = 'has-' . $o['font'] . '-font-family';
	}
	if ( $o['size'] ) {
		$classes[] = 'has-' . $o['size'] . '-font-size';
	}
	if ( $o['class'] ) {
		$classes[] = $o['class'];
	}

	$css  = pumppress_sites_beacon_css( $style );
	$html = ( $classes ? ' class="' . implode( ' ', $classes ) . '"' : '' )
		. ( $o['anchor'] ? ' id="' . esc_attr( $o['anchor'] ) . '"' : '' )
		. ( $css ? ' style="' . $css . '"' : '' );
	$tag  = 'group' === $name ? 'div' : ( 'heading' === $name ? 'h' . (int) $o['level'] : 'p' );

	return "<!-- wp:{$name}" . ( $attrs ? ' ' . serialize_block_attributes( $attrs ) : '' ) . " -->\n<{$tag}{$html}>" . $inner . "</{$tag}>\n<!-- /wp:{$name} -->";
}

/**
 * Group.
 *
 * @param string|string[] $inner Inner blocks.
 * @param array           $o     See pumppress_sites_beacon_block().
 * @return string
 */
function pumppress_sites_beacon_group( $inner, array $o = array() ) {
	if ( is_array( $inner ) ) {
		$inner = implode( "\n\n", array_filter( $inner ) );
	}
	if ( ! isset( $o['layout'] ) ) {
		$o['layout'] = array( 'type' => 'default' );
	}
	return pumppress_sites_beacon_block( 'group', $inner, $o );
}

/**
 * Flex group.
 *
 * @param string|string[] $inner   Inner blocks.
 * @param array           $o       See pumppress_sites_beacon_block().
 * @param string          $kind    row, wrap, column or stretch (vertical, children fill the width).
 * @param string          $justify Justify content or ''.
 * @return string
 */
function pumppress_sites_beacon_flex( $inner, array $o = array(), $kind = 'row', $justify = '' ) {
	$layout = array( 'type' => 'flex' );
	if ( 'column' === $kind || 'stretch' === $kind ) {
		$layout['orientation'] = 'vertical';
	} else {
		$layout['flexWrap'] = 'wrap' === $kind ? 'wrap' : 'nowrap';
	}
	if ( 'stretch' === $kind ) {
		$layout['justifyContent'] = 'stretch';
	} elseif ( $justify ) {
		$layout['justifyContent'] = $justify;
	}
	if ( isset( $o['valign'] ) ) {
		$layout['verticalAlignment'] = $o['valign'];
		unset( $o['valign'] );
	}
	$o['layout'] = $layout;
	return pumppress_sites_beacon_group( $inner, $o );
}

/**
 * Paragraph.
 *
 * @param string $html HTML, already escaped.
 * @param array  $o    See pumppress_sites_beacon_block().
 * @return string
 */
function pumppress_sites_beacon_p( $html, array $o = array() ) {
	return pumppress_sites_beacon_block( 'paragraph', $html, $o );
}

/**
 * Heading.
 *
 * @param string $html  HTML, already escaped.
 * @param int    $level Level.
 * @param array  $o     See pumppress_sites_beacon_block().
 * @return string
 */
function pumppress_sites_beacon_h( $html, $level = 2, array $o = array() ) {
	$o['level'] = $level;
	return pumppress_sites_beacon_block( 'heading', $html, $o );
}

/**
 * A mono typeset label (IBM Plex Mono is reserved for labels and figures).
 *
 * @param string $html    HTML, already escaped.
 * @param string $color   Palette slug, or a hex colour.
 * @param string $size    Font size, for example 12px.
 * @param array  $extra {
 *     Optional.
 *
 *     @type string $weight    Font weight.
 *     @type string $spacing   Letter spacing.
 *     @type string $transform Text transform.
 *     @type string $line      Line height.
 *     @type array  $o         Extra block options.
 * }
 * @return string
 */
function pumppress_sites_beacon_mono( $html, $color, $size, array $extra = array() ) {
	$typo = array( 'fontSize' => $size );
	if ( isset( $extra['weight'] ) ) {
		$typo['fontWeight'] = $extra['weight'];
	}
	if ( isset( $extra['spacing'] ) ) {
		$typo['letterSpacing'] = $extra['spacing'];
	}
	if ( isset( $extra['line'] ) ) {
		$typo['lineHeight'] = $extra['line'];
	}
	if ( isset( $extra['transform'] ) ) {
		$typo['textTransform'] = $extra['transform'];
	}

	$o = isset( $extra['o'] ) ? $extra['o'] : array();
	$o = array_merge( array( 'font' => 'mono' ), $o );
	if ( 0 === strpos( $color, '#' ) ) {
		$o['style'] = array_merge( array( 'color' => array( 'text' => $color ) ), isset( $o['style'] ) ? $o['style'] : array() );
	} elseif ( $color ) {
		$o['color'] = $color;
	}
	$o['style'] = array_merge( isset( $o['style'] ) ? $o['style'] : array(), array( 'typography' => $typo ) );

	return pumppress_sites_beacon_p( $html, $o );
}

/**
 * Coloured word inside a heading.
 *
 * @param string $text  Text.
 * @param string $color Palette slug.
 * @return string
 */
function pumppress_sites_beacon_mark( $text, $color = 'accent' ) {
	return '<mark style="background-color:transparent" class="has-inline-color has-' . $color . '-color">' . pumppress_sites_text( $text ) . '</mark>';
}

/**
 * Small mono label above a heading.
 *
 * @param string $text Text.
 * @return string
 */
function pumppress_sites_beacon_eyebrow( $text ) {
	return pumppress_sites_beacon_mono(
		pumppress_sites_text( $text ),
		'accent-deep',
		'12px',
		array(
			'spacing'   => '0.14em',
			'transform' => 'uppercase',
		)
	);
}

/**
 * Eyebrow, heading and lead.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   Heading.
 * @param string $lead    Lead or ''.
 * @param bool   $dark    On a dark section.
 * @return string
 */
function pumppress_sites_beacon_intro( $eyebrow, $title, $lead = '', $dark = false ) {
	return pumppress_sites_join(
		array(
			pumppress_sites_beacon_eyebrow( $eyebrow ),
			pumppress_sites_heading( $title ),
			$lead ? pumppress_sites_lead( $lead, $dark ? 'on-night-soft' : 'muted' ) : '',
		)
	);
}

/**
 * Full width section. Dark sections carry the text colour, so headings and
 * paragraphs without a colour of their own inherit it.
 *
 * @param string $inner      Inner blocks.
 * @param string $background Palette slug or ''.
 * @param string $color      Text palette slug or ''.
 * @param string $anchor     HTML anchor or ''.
 * @return string
 */
function pumppress_sites_beacon_section( $inner, $background = '', $color = '', $anchor = '' ) {
	$wide = pumppress_sites_beacon_group( $inner, array( 'align' => 'wide' ) );
	return pumppress_sites_beacon_group(
		$wide,
		array(
			'align'  => 'full',
			'bg'     => $background,
			'color'  => $color,
			'anchor' => $anchor,
			'style'  => array(
				'spacing' => array(
					'margin'  => array(
						'top'    => '0',
						'bottom' => '0',
					),
					'padding' => array(
						'top'    => 'var:preset|spacing|70',
						'bottom' => 'var:preset|spacing|70',
					),
				),
			),
			'layout' => array( 'type' => 'constrained' ),
		)
	);
}

/**
 * Beacon button: green (default), near black, outline, or outline on dark.
 *
 * @param string $text  Label.
 * @param string $url   Link.
 * @param string $style signal (green), night (near black), line (outline) or ghost (outline on dark).
 * @param bool   $large Larger padding and text.
 * @return string
 */
function pumppress_sites_beacon_button( $text, $url, $style = 'signal', $large = false ) {
	$styles = array(
		'signal' => array(),
		'night'  => array(
			'bg'    => 'night',
			'color' => 'base',
		),
		'line'   => array(
			'outline' => true,
			'color'   => 'contrast',
			'border'  => '#dfe3e8',
		),
		'ghost'  => array(
			'outline' => true,
			'color'   => 'base',
			'border'  => '#3b424d',
		),
	);
	$s      = array_merge(
		array(
			'bg'      => '',
			'color'   => '',
			'outline' => false,
			'border'  => '',
		),
		isset( $styles[ $style ] ) ? $styles[ $style ] : array()
	);

	$attrs   = array();
	$classes = array( 'wp-block-button__link' );
	$css     = array();
	$custom  = array();

	if ( $s['outline'] ) {
		$attrs['className'] = 'is-style-outline';
	}
	if ( $s['bg'] ) {
		$attrs['backgroundColor'] = $s['bg'];
	}
	if ( $s['color'] ) {
		$attrs['textColor'] = $s['color'];
		$classes[]          = 'has-' . $s['color'] . '-color';
	}
	if ( $s['bg'] ) {
		$classes[] = 'has-' . $s['bg'] . '-background-color';
	}
	if ( $s['color'] ) {
		$classes[] = 'has-text-color';
	}
	if ( $s['bg'] ) {
		$classes[] = 'has-background';
	}
	if ( $s['border'] ) {
		$custom['border'] = array( 'color' => $s['border'] );
		$classes[]        = 'has-border-color';
		$css[]            = 'border-color:' . $s['border'];
	}
	if ( $large ) {
		$custom['spacing']    = array(
			'padding' => array(
				'top'    => '17px',
				'bottom' => '17px',
				'left'   => '26px',
				'right'  => '26px',
			),
		);
		$custom['typography'] = array( 'fontSize' => '16px' );
		$classes[]            = 'has-custom-font-size';
		$css[]                = 'padding-top:17px;padding-right:26px;padding-bottom:17px;padding-left:26px;font-size:16px';
	}
	if ( $custom ) {
		$attrs['style'] = $custom;
	}
	$classes[] = 'wp-element-button';

	return '<!-- wp:button' . ( $attrs ? ' ' . serialize_block_attributes( $attrs ) : '' ) . " -->
"
		. '<div class="wp-block-button' . ( $s['outline'] ? ' is-style-outline' : '' ) . '"><a class="' . implode( ' ', $classes ) . '" href="' . esc_url( $url ) . '"' . ( $css ? ' style="' . implode( ';', $css ) . '"' : '' ) . '>' . pumppress_sites_text( $text ) . "</a></div>
<!-- /wp:button -->";
}

/**
 * Closing band: near black, green rule on top, heading and line left, button right.
 *
 * @param string $title Heading.
 * @param string $text  Line under the heading.
 * @return string
 */
function pumppress_sites_beacon_band( $title, $text ) {
	$left = pumppress_sites_beacon_group(
		array(
			pumppress_sites_beacon_h(
				pumppress_sites_text( $title ),
				2,
				array( 'style' => array( 'typography' => array( 'fontSize' => 'clamp(1.625rem, 1.2rem + 1.6vw, 2.5rem)' ) ) )
			),
			pumppress_sites_paragraph( pumppress_sites_text( $text ), 'on-night-soft', '' ),
		),
		array( 'style' => array( 'spacing' => array( 'blockGap' => 'var:preset|spacing|20' ) ) )
	);

	$inner = pumppress_sites_beacon_flex(
		array(
			$left,
			pumppress_sites_buttons( array( pumppress_sites_beacon_button( __( 'Book a discovery call', 'pumpmedya-sites' ), pumppress_sites_beacon_url( 'contact' ), 'signal', true ) ), '0' ),
		),
		array(
			'align' => 'wide',
			'style' => array( 'spacing' => array( 'blockGap' => 'var:preset|spacing|50' ) ),
		),
		'wrap',
		'space-between'
	);

	return pumppress_sites_beacon_group(
		$inner,
		array(
			'align'  => 'full',
			'bg'     => 'night',
			'color'  => 'base',
			'style'  => array(
				'border'  => array(
					'top' => array(
						'color' => 'var:preset|color|accent',
						'style' => 'solid',
						'width' => '2px',
					),
				),
				'spacing' => array(
					'margin'  => array(
						'top'    => '0',
						'bottom' => '0',
					),
					'padding' => array(
						'top'    => 'var:preset|spacing|60',
						'bottom' => 'var:preset|spacing|60',
					),
				),
			),
			'layout' => array( 'type' => 'constrained' ),
		)
	);
}

/**
 * Dark header of an inner page (grid paper look from style.css).
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   H1 HTML, already escaped.
 * @param string $lead    Lead.
 * @return string
 */
function pumppress_sites_beacon_page_header( $eyebrow, $title, $lead ) {
	$inner = pumppress_sites_join(
		array(
			pumppress_sites_beacon_eyebrow( $eyebrow ),
			pumppress_sites_beacon_h( $title, 1 ),
			pumppress_sites_lead( $lead, 'on-night' ),
		)
	);

	return pumppress_sites_beacon_group(
		pumppress_sites_beacon_group( $inner, array( 'align' => 'wide' ) ),
		array(
			'align'  => 'full',
			'class'  => 'beacon-page',
			'bg'     => 'night',
			'color'  => 'base',
			'style'  => array(
				'spacing' => array(
					'margin'  => array(
						'top'    => '0',
						'bottom' => '0',
					),
					'padding' => array(
						'top'    => 'var:preset|spacing|60',
						'bottom' => 'var:preset|spacing|60',
					),
				),
			),
			'layout' => array( 'type' => 'constrained' ),
		)
	);
}

/**
 * Image block for a Beacon image.
 *
 * @param string $file   File in images/.
 * @param string $alt    Alt text.
 * @param string $ratio  Aspect ratio.
 * @param string $radius Border radius or ''.
 * @return string
 */
function pumppress_sites_beacon_image( $file, $alt, $ratio = '4/3', $radius = '' ) {
	return pumppress_sites_image( 'beacon', $file, $alt, $ratio, $radius );
}

/**
 * The accreditations.
 *
 * @return string[]
 */
function pumppress_sites_beacon_accreditations() {
	return array(
		__( 'Cyber Essentials Plus', 'pumpmedya-sites' ),
		__( 'ISO 27001 certified', 'pumpmedya-sites' ),
		__( 'Microsoft Solutions Partner', 'pumpmedya-sites' ),
		__( 'Sophos Silver Partner', 'pumpmedya-sites' ),
	);
}

/**
 * Accreditation row.
 *
 * @param bool $dark On a dark section.
 * @return string
 */
function pumppress_sites_beacon_accreditation_row( $dark = false ) {
	$out = array();
	foreach ( pumppress_sites_beacon_accreditations() as $label ) {
		$out[] = pumppress_sites_beacon_group(
			pumppress_sites_beacon_mono(
				pumppress_sites_text( $label ),
				$dark ? 'on-night-soft' : 'muted',
				'12px',
				array(
					'spacing'   => '0.06em',
					'transform' => 'uppercase',
				)
			),
			array(
				'style' => array(
					'border'  => array(
						'color'  => $dark ? '#2a2f38' : 'var:preset|color|line',
						'style'  => 'solid',
						'width'  => '1px',
						'radius' => '4px',
					),
					'spacing' => array(
						'padding' => array(
							'top'    => '10px',
							'bottom' => '10px',
							'left'   => '14px',
							'right'  => '14px',
						),
					),
				),
			)
		);
	}

	return pumppress_sites_beacon_flex(
		$out,
		array(
			'style' => array(
				'spacing' => array(
					'blockGap' => '10px',
					'margin'   => array( 'top' => 'var:preset|spacing|50' ),
				),
			),
		),
		'wrap'
	);
}

/**
 * Status board rows.
 *
 * @return array<int, array{0: string, 1: string, 2: string}> Label, state, note.
 */
function pumppress_sites_beacon_status_items() {
	return array(
		array( __( 'Helpdesk', 'pumpmedya-sites' ), 'ok', __( 'Answering in 34s', 'pumpmedya-sites' ) ),
		array( __( 'Microsoft 365', 'pumpmedya-sites' ), 'ok', __( 'No advisories', 'pumpmedya-sites' ) ),
		array( __( 'Backups', 'pumpmedya-sites' ), 'ok', __( '38 of 38 verified', 'pumpmedya-sites' ) ),
		array( __( 'Endpoint protection', 'pumpmedya-sites' ), 'ok', __( '1,142 agents reporting', 'pumpmedya-sites' ) ),
		array( __( 'Patch rollout', 'pumpmedya-sites' ), 'work', __( 'August ring 2 in progress', 'pumpmedya-sites' ) ),
		array( __( 'Network monitoring', 'pumpmedya-sites' ), 'ok', __( '0 open alerts', 'pumpmedya-sites' ) ),
	);
}

/**
 * The operations board shown beside the hero text.
 *
 * @return string
 */
function pumppress_sites_beacon_board() {
	$line = array(
		'color'  => '#262b33',
		'style'  => 'solid',
		'width'  => '1px',
		'radius' => '10px',
	);

	$head = pumppress_sites_beacon_group(
		pumppress_sites_beacon_mono( pumppress_sites_text( __( 'status.beacon', 'pumpmedya-sites' ) ), '#7e8896', '12px', array( 'spacing' => '0.06em' ) ),
		array(
			'bg'    => 'night-deep',
			'style' => array(
				'border'  => array(
					'bottom' => array(
						'color' => '#262b33',
						'style' => 'solid',
						'width' => '1px',
					),
				),
				'spacing' => array(
					'padding' => array(
						'top'    => '12px',
						'bottom' => '12px',
						'left'   => '16px',
						'right'  => '16px',
					),
				),
			),
		)
	);

	$rows = array();
	foreach ( pumppress_sites_beacon_status_items() as $item ) {
		$dot    = pumppress_sites_beacon_p(
			'●',
			'work' === $item[1]
				? array(
					'style' => array(
						'color'      => array( 'text' => '#f5b93b' ),
						'typography' => array(
							'fontSize'   => '10px',
							'lineHeight' => '1',
						),
					),
				)
				: array(
					'color' => 'accent',
					'style' => array(
						'typography' => array(
							'fontSize'   => '10px',
							'lineHeight' => '1',
						),
					),
				)
		);
		$label  = pumppress_sites_beacon_p(
			pumppress_sites_text( $item[0] ),
			array(
				'color' => 'cool',
				'size'  => 'small',
				'style' => array( 'typography' => array( 'fontWeight' => '500' ) ),
			)
		);
		$note   = pumppress_sites_beacon_mono( pumppress_sites_text( $item[2] ), '#7e8896', '12px', array( 'spacing' => '0.03em' ) );
		$rows[] = pumppress_sites_beacon_flex(
			array(
				pumppress_sites_beacon_flex( array( $dot, $label ), array( 'style' => array( 'spacing' => array( 'blockGap' => '12px' ) ), 'valign' => 'center' ) ),
				$note,
			),
			array(
				'class'  => 'beacon-board-row',
				'valign' => 'center',
				'style'  => array(
					'border'  => array(
						'bottom' => array(
							'color' => '#1e222a',
							'style' => 'solid',
							'width' => '1px',
						),
					),
					'spacing' => array(
						'blockGap' => '8px 12px',
						'padding'  => array(
							'top'    => '14px',
							'bottom' => '14px',
							'left'   => '16px',
							'right'  => '16px',
						),
					),
				),
			),
			'wrap',
			'space-between'
		);
	}

	$foot = pumppress_sites_beacon_group(
		pumppress_sites_beacon_mono( pumppress_sites_text( __( '1,142 devices watched', 'pumpmedya-sites' ) ), '#6f7883', '12px' ),
		array(
			'bg'    => 'night-deep',
			'style' => array(
				'border'  => array(
					'top' => array(
						'color' => '#262b33',
						'style' => 'solid',
						'width' => '1px',
					),
				),
				'spacing' => array(
					'padding' => array(
						'top'    => '12px',
						'bottom' => '12px',
						'left'   => '16px',
						'right'  => '16px',
					),
				),
			),
		)
	);

	return pumppress_sites_beacon_group(
		array(
			$head,
			pumppress_sites_beacon_group( $rows, array( 'style' => array( 'spacing' => array( 'blockGap' => '0' ) ) ) ),
			$foot,
		),
		array(
			'class' => 'beacon-board',
			'bg'    => 'panel',
			'style' => array(
				'border'  => $line,
				'spacing' => array( 'blockGap' => '0' ),
			),
		)
	);
}

/**
 * The hero text column.
 *
 * @return string
 */
function pumppress_sites_beacon_hero_text() {
	$proof = array();
	foreach (
		array(
			array( __( '15 min', 'pumpmedya-sites' ), __( 'P1 response, 24/7', 'pumpmedya-sites' ) ),
			array( __( '82%', 'pumpmedya-sites' ), __( 'fixed on first contact', 'pumpmedya-sites' ) ),
			array( __( '38', 'pumpmedya-sites' ), __( 'businesses supported', 'pumpmedya-sites' ) ),
		) as $fact
	) {
		$proof[] = pumppress_sites_beacon_group(
			array(
				pumppress_sites_beacon_mono(
					pumppress_sites_text( $fact[0] ),
					'base',
					'24px',
					array(
						'weight' => '600',
						'line'   => '1.1',
					)
				),
				pumppress_sites_beacon_p( pumppress_sites_text( $fact[1] ), array( 'color' => 'night-muted', 'style' => array( 'typography' => array( 'fontSize' => '13px' ) ) ) ),
			),
			array(
				'style' => array(
					'border'  => array(
						'left' => array(
							'color' => 'var:preset|color|accent',
							'style' => 'solid',
							'width' => '2px',
						),
					),
					'spacing' => array(
						'blockGap' => '0',
						'padding'  => array( 'left' => '12px' ),
					),
				),
			)
		);
	}

	return pumppress_sites_join(
		array(
			pumppress_sites_beacon_eyebrow( __( 'Reading, Newbury and the Thames Valley · since 2012', 'pumpmedya-sites' ) ),
			pumppress_sites_beacon_h( pumppress_sites_text( __( 'IT support that tells you what it is doing,', 'pumpmedya-sites' ) ) . ' ' . pumppress_sites_beacon_mark( __( 'before you ask.', 'pumpmedya-sites' ) ), 1 ),
			pumppress_sites_lead( __( 'Every device we look after reports in. Every backup gets tested. Every ticket has a response time written into your contract. You get the same board we watch, and a named engineer who answers the phone.', 'pumpmedya-sites' ), 'on-night' ),
			pumppress_sites_buttons(
				array(
					pumppress_sites_beacon_button( __( 'Book a discovery call', 'pumpmedya-sites' ), pumppress_sites_beacon_url( 'contact' ), 'signal', true ),
					pumppress_sites_beacon_button( __( 'See what is included', 'pumpmedya-sites' ), pumppress_sites_beacon_url( 'services' ), 'ghost', true ),
				),
				'50'
			),
			pumppress_sites_beacon_flex(
				$proof,
				array(
					'style' => array(
						'spacing' => array(
							'blockGap' => '26px',
							'margin'   => array( 'top' => 'var:preset|spacing|50' ),
						),
					),
				),
				'wrap'
			),
		)
	);
}

/**
 * The mono ticker under the hero.
 *
 * @return string
 */
function pumppress_sites_beacon_ticker() {
	$items = array(
		array( __( '1,142', 'pumpmedya-sites' ), __( 'devices monitored', 'pumpmedya-sites' ) ),
		array( __( '38 of 38', 'pumpmedya-sites' ), __( 'backups verified last night', 'pumpmedya-sites' ) ),
		array( __( '34s', 'pumpmedya-sites' ), __( 'average call answer', 'pumpmedya-sites' ) ),
		array( __( '4.8/5', 'pumpmedya-sites' ), __( 'ticket satisfaction', 'pumpmedya-sites' ) ),
		array( __( '0', 'pumpmedya-sites' ), __( 'clients lost to ransomware', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $items as $item ) {
		$out[] = pumppress_sites_beacon_mono(
			pumppress_sites_beacon_mark( $item[0] ) . ' ' . pumppress_sites_text( $item[1] ),
			'#79828e',
			'12px',
			array(
				'spacing'   => '0.08em',
				'transform' => 'uppercase',
			)
		);
	}

	$inner = pumppress_sites_beacon_flex(
		$out,
		array(
			'align' => 'wide',
			'style' => array(
				'spacing' => array(
					'blockGap' => '10px 34px',
					'padding'  => array(
						'top'    => '14px',
						'bottom' => '14px',
					),
				),
			),
		),
		'wrap'
	);

	return pumppress_sites_beacon_group(
		$inner,
		array(
			'align'  => 'full',
			'bg'     => 'night-deep',
			'style'  => array(
				'border'  => array(
					'top' => array(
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
}

/**
 * What we monitor.
 *
 * @return array<int, array{0: string, 1: string}> Label, detail.
 */
function pumppress_sites_beacon_monitored() {
	return array(
		array( __( 'Servers and hosts', 'pumpmedya-sites' ), __( 'CPU, memory, disk and service health, checked every 60 seconds', 'pumpmedya-sites' ) ),
		array( __( 'Backups', 'pumpmedya-sites' ), __( 'Nightly job result, plus a test restore every month that we record', 'pumpmedya-sites' ) ),
		array( __( 'Microsoft 365', 'pumpmedya-sites' ), __( 'Sign-in risk, mailbox rules, licence drift and tenant advisories', 'pumpmedya-sites' ) ),
		array( __( 'Endpoints', 'pumpmedya-sites' ), __( 'Antivirus state, disk encryption, patch level and hardware age', 'pumpmedya-sites' ) ),
		array( __( 'Firewalls and switches', 'pumpmedya-sites' ), __( 'WAN health, VPN tunnels, firmware age and config backup', 'pumpmedya-sites' ) ),
		array( __( 'Web and mail flow', 'pumpmedya-sites' ), __( 'Certificate expiry, DNS records, SPF, DKIM and DMARC', 'pumpmedya-sites' ) ),
		array( __( 'Identity', 'pumpmedya-sites' ), __( 'MFA coverage, admin accounts, dormant users, password spray attempts', 'pumpmedya-sites' ) ),
		array( __( 'Licences and spend', 'pumpmedya-sites' ), __( 'Unused seats and renewals flagged 60 days before they bill', 'pumpmedya-sites' ) ),
	);
}

/**
 * The monitoring grid: hairline cells in one bordered frame.
 *
 * @return string
 */
function pumppress_sites_beacon_monitor_grid() {
	$cells = array();
	foreach ( pumppress_sites_beacon_monitored() as $item ) {
		$cells[] = pumppress_sites_beacon_group(
			array(
				pumppress_sites_beacon_p(
					pumppress_sites_text( $item[0] ),
					array(
						'font'  => 'display',
						'style' => array(
							'typography' => array(
								'fontSize'   => '16px',
								'fontWeight' => '600',
							),
						),
					)
				),
				pumppress_sites_beacon_p( pumppress_sites_text( $item[1] ), array( 'color' => 'muted', 'style' => array( 'typography' => array( 'fontSize' => '14px', 'lineHeight' => '1.5' ) ) ) ),
			),
			array(
				'class' => 'beacon-mon-item',
				'bg'    => 'base',
				'style' => array(
					'spacing' => array(
						'blockGap' => '8px',
						'padding'  => array(
							'top'    => '22px',
							'bottom' => '24px',
							'left'   => '20px',
							'right'  => '20px',
						),
					),
				),
			)
		);
	}

	return pumppress_sites_beacon_group(
		pumppress_sites_grid( implode( "\n\n", $cells ), 4, '14rem', '', '1px' ),
		array(
			'class' => 'beacon-mon-wrap',
			'bg'    => 'line',
			'style' => array(
				'border'  => array(
					'color'  => 'var:preset|color|line',
					'style'  => 'solid',
					'width'  => '1px',
					'radius' => '6px',
				),
				'spacing' => array( 'margin' => array( 'top' => 'var:preset|spacing|50' ) ),
			),
		)
	);
}

/**
 * The six services.
 *
 * @return array<int, array<string, string>>
 */
function pumppress_sites_beacon_services() {
	return array(
		array(
			'slug'  => 'helpdesk',
			'title' => __( 'Helpdesk and user support', 'pumpmedya-sites' ),
			'blurb' => __( 'One number, one portal, engineers in Reading who already know your setup. No tiers to climb before a person picks up.', 'pumpmedya-sites' ),
			'from'  => __( 'Included in every plan', 'pumpmedya-sites' ),
			'img'   => 'svc-helpdesk.svg',
		),
		array(
			'slug'  => 'managed',
			'title' => __( 'Managed infrastructure', 'pumpmedya-sites' ),
			'blurb' => __( 'Servers, firewalls, switches and Wi-Fi monitored around the clock, patched in rings, written up in a register you keep.', 'pumpmedya-sites' ),
			'from'  => __( 'from £45 per user per month', 'pumpmedya-sites' ),
			'img'   => 'svc-managed.svg',
		),
		array(
			'slug'  => 'security',
			'title' => __( 'Cyber security', 'pumpmedya-sites' ),
			'blurb' => __( 'Managed detection and response, phishing simulation, MFA on every account, and the evidence pack your insurer keeps asking for.', 'pumpmedya-sites' ),
			'from'  => __( 'from £62 per user per month', 'pumpmedya-sites' ),
			'img'   => 'svc-security.svg',
		),
		array(
			'slug'  => 'cloud',
			'title' => __( 'Microsoft 365 and cloud', 'pumpmedya-sites' ),
			'blurb' => __( 'Tenant hardening, SharePoint people can find things in, Intune device policy, and licence spend reviewed every quarter.', 'pumpmedya-sites' ),
			'from'  => __( 'from £29 per user per month', 'pumpmedya-sites' ),
			'img'   => 'svc-cloud.svg',
		),
		array(
			'slug'  => 'backup',
			'title' => __( 'Backup and continuity', 'pumpmedya-sites' ),
			'blurb' => __( 'Nightly backup of servers, endpoints and Microsoft 365, a test restore every month, and a recovery time written into the contract.', 'pumpmedya-sites' ),
			'from'  => __( 'from £6 per device per month', 'pumpmedya-sites' ),
			'img'   => 'svc-backup.svg',
		),
		array(
			'slug'  => 'projects',
			'title' => __( 'Projects and office moves', 'pumpmedya-sites' ),
			'blurb' => __( 'Moves, server retirement, Wi-Fi surveys, new-site cabling. Fixed price, out of hours, with the rollback plan written first.', 'pumpmedya-sites' ),
			'from'  => __( 'quoted per project', 'pumpmedya-sites' ),
			'img'   => 'svc-projects.svg',
		),
	);
}

/**
 * The "from" tag under a service.
 *
 * @param string $text Text.
 * @return string
 */
function pumppress_sites_beacon_from( $text ) {
	return pumppress_sites_beacon_mono(
		pumppress_sites_text( $text ),
		'accent-deep',
		'12px',
		array(
			'spacing'   => '0.05em',
			'transform' => 'uppercase',
		)
	);
}

/**
 * Service cards for the home page.
 *
 * @return string
 */
function pumppress_sites_beacon_service_cards() {
	$out = array();
	foreach ( pumppress_sites_beacon_services() as $service ) {
		$body  = pumppress_sites_beacon_flex(
			array(
				'<!-- wp:heading {"level":3} -->' . "\n" . '<h3 class="wp-block-heading"><a href="' . esc_url( pumppress_sites_beacon_url( 'services' ) . '#' . $service['slug'] ) . '">' . pumppress_sites_text( $service['title'] ) . "</a></h3>\n<!-- /wp:heading -->",
				pumppress_sites_paragraph( pumppress_sites_text( $service['blurb'] ) ),
				pumppress_sites_beacon_from( $service['from'] ),
			),
			array(
				'class' => 'beacon-card-body',
				'style' => array(
					'spacing' => array(
						'blockGap' => '10px',
						'padding'  => array(
							'top'    => '20px',
							'bottom' => '20px',
							'left'   => '20px',
							'right'  => '20px',
						),
					),
				),
			),
			'stretch'
		);
		$out[] = pumppress_sites_beacon_card( pumppress_sites_beacon_image( $service['img'], $service['title'], '16/10' ) . "\n\n" . $body );
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '16rem', '50', '20px' );
}

/**
 * Card frame used by service and case cards.
 *
 * @param string $inner Inner blocks.
 * @return string
 */
function pumppress_sites_beacon_card( $inner ) {
	return pumppress_sites_beacon_flex(
		$inner,
		array(
			'class' => 'beacon-card',
			'bg'    => 'base',
			'style' => array(
				'border'  => array(
					'color'  => 'var:preset|color|line',
					'style'  => 'solid',
					'width'  => '1px',
					'radius' => '6px',
				),
				'spacing' => array( 'blockGap' => '0' ),
			),
		),
		'stretch'
	);
}

/**
 * Response time levels.
 *
 * @return array<int, array{0: string, 1: string, 2: string, 3: string, 4: string}> Code, covers, response, target, cover.
 */
function pumppress_sites_beacon_slas() {
	return array(
		array( __( 'P1', 'pumpmedya-sites' ), __( 'Site down, or a live security incident', 'pumpmedya-sites' ), __( '15 min', 'pumpmedya-sites' ), __( '4 hours', 'pumpmedya-sites' ), __( '24/7', 'pumpmedya-sites' ) ),
		array( __( 'P2', 'pumpmedya-sites' ), __( 'A team blocked with no workaround', 'pumpmedya-sites' ), __( '1 hour', 'pumpmedya-sites' ), __( '8 hours', 'pumpmedya-sites' ), __( 'Working hours', 'pumpmedya-sites' ) ),
		array( __( 'P3', 'pumpmedya-sites' ), __( 'One person blocked, workaround exists', 'pumpmedya-sites' ), __( '4 hours', 'pumpmedya-sites' ), __( '2 days', 'pumpmedya-sites' ), __( 'Working hours', 'pumpmedya-sites' ) ),
		array( __( 'P4', 'pumpmedya-sites' ), __( 'Requests, changes, starters and leavers', 'pumpmedya-sites' ), __( 'Next day', 'pumpmedya-sites' ), __( '5 days', 'pumpmedya-sites' ), __( 'Working hours', 'pumpmedya-sites' ) ),
	);
}

/**
 * The response time table (a core table, styled in style.css).
 *
 * @return string
 */
function pumppress_sites_beacon_sla_table() {
	$body = '';
	foreach ( pumppress_sites_beacon_slas() as $row ) {
		$body .= '<tr><td><strong>' . pumppress_sites_text( $row[0] ) . '</strong></td><td>' . pumppress_sites_text( $row[1] ) . '</td><td>' . pumppress_sites_text( $row[2] ) . '</td><td>' . pumppress_sites_text( $row[3] ) . '</td><td>' . pumppress_sites_text( $row[4] ) . '</td></tr>';
	}

	$table = '<!-- wp:table {"hasFixedLayout":false,"className":"beacon-sla"} -->' . "\n"
		. '<figure class="wp-block-table beacon-sla"><table><thead><tr><th>' . esc_html__( 'Priority', 'pumpmedya-sites' ) . '</th><th>' . esc_html__( 'What it covers', 'pumpmedya-sites' ) . '</th><th>' . esc_html__( 'Response', 'pumpmedya-sites' ) . '</th><th>' . esc_html__( 'Fix target', 'pumpmedya-sites' ) . '</th><th>' . esc_html__( 'Cover', 'pumpmedya-sites' ) . '</th></tr></thead>'
		. '<tbody>' . $body . '</tbody></table></figure>'
		. "\n<!-- /wp:table -->";

	return pumppress_sites_beacon_group( $table, array( 'style' => array( 'spacing' => array( 'margin' => array( 'top' => 'var:preset|spacing|50' ) ) ) ) );
}

/**
 * The three plans.
 *
 * @return array<int, array<string, mixed>>
 */
function pumppress_sites_beacon_plans() {
	return array(
		array(
			'name'     => __( 'Essentials', 'pumpmedya-sites' ),
			'price'    => '£29',
			'total'    => __( '£725 a month for 25 people', 'pumpmedya-sites' ),
			'line'     => __( 'Helpdesk and patching for teams that mostly need answers quickly.', 'pumpmedya-sites' ),
			'best'     => __( 'Built for 10 to 20 people', 'pumpmedya-sites' ),
			'includes' => array(
				__( 'Unlimited helpdesk, 07:00 to 19:00', 'pumpmedya-sites' ),
				__( 'Windows and macOS patching', 'pumpmedya-sites' ),
				__( 'Antivirus and web filtering', 'pumpmedya-sites' ),
				__( 'Microsoft 365 administration', 'pumpmedya-sites' ),
				__( 'Monthly device health report', 'pumpmedya-sites' ),
			),
			'featured' => false,
			'cta'      => __( 'Talk about Essentials', 'pumpmedya-sites' ),
		),
		array(
			'name'     => __( 'Managed', 'pumpmedya-sites' ),
			'price'    => '£45',
			'total'    => __( '£1,125 a month for 25 people', 'pumpmedya-sites' ),
			'line'     => __( 'Everything monitored, backed up and documented, with a named engineer.', 'pumpmedya-sites' ),
			'best'     => __( 'Built for 15 to 80 people', 'pumpmedya-sites' ),
			'includes' => array(
				__( 'Everything in Essentials', 'pumpmedya-sites' ),
				__( 'Server and network monitoring 24/7', 'pumpmedya-sites' ),
				__( 'Backup with a monthly test restore', 'pumpmedya-sites' ),
				__( 'Named engineer and quarterly review', 'pumpmedya-sites' ),
				__( 'On-site visits included', 'pumpmedya-sites' ),
				__( 'Asset and licence register you own', 'pumpmedya-sites' ),
			),
			'featured' => true,
			'cta'      => __( 'Talk about Managed', 'pumpmedya-sites' ),
		),
		array(
			'name'     => __( 'Secure', 'pumpmedya-sites' ),
			'price'    => '£62',
			'total'    => __( '£1,550 a month for 25 people', 'pumpmedya-sites' ),
			'line'     => __( 'Managed, plus the security evidence an insurer or a tender asks for.', 'pumpmedya-sites' ),
			'best'     => __( 'Built for regulated and tendering firms', 'pumpmedya-sites' ),
			'includes' => array(
				__( 'Everything in Managed', 'pumpmedya-sites' ),
				__( 'Managed detection and response', 'pumpmedya-sites' ),
				__( 'Cyber Essentials Plus support', 'pumpmedya-sites' ),
				__( 'Phishing simulation and staff training', 'pumpmedya-sites' ),
				__( 'Quarterly vulnerability scan', 'pumpmedya-sites' ),
				__( 'Incident response plan we rehearse', 'pumpmedya-sites' ),
			),
			'featured' => false,
			'cta'      => __( 'Talk about Secure', 'pumpmedya-sites' ),
		),
	);
}

/**
 * Plan cards with the note under them.
 *
 * @return string
 */
function pumppress_sites_beacon_plan_cards() {
	$out = array();
	foreach ( pumppress_sites_beacon_plans() as $plan ) {
		$featured = $plan['featured'];

		$li = array();
		foreach ( $plan['includes'] as $item ) {
			$li[] = "<!-- wp:list-item -->\n<li>" . pumppress_sites_text( $item ) . "</li>\n<!-- /wp:list-item -->";
		}
		$list_color = $featured ? 'on-night' : 'muted';

		$price = pumppress_sites_beacon_flex(
			array(
				pumppress_sites_beacon_mono(
					pumppress_sites_text( $plan['price'] ),
					$featured ? 'base' : '',
					'42px',
					array(
						'weight' => '600',
						'line'   => '1',
					)
				),
				pumppress_sites_beacon_p( pumppress_sites_text( __( 'per user, per month', 'pumpmedya-sites' ) ), array( 'color' => 'subtle', 'style' => array( 'typography' => array( 'fontSize' => '13px' ) ) ) ),
			),
			array(
				'style'  => array( 'spacing' => array( 'blockGap' => '8px' ) ),
				'valign' => 'bottom',
			)
		);

		$total_style = array(
			'border'     => array(
				'color'  => $featured ? '#2a2f38' : 'var:preset|color|line',
				'style'  => 'solid',
				'width'  => '1px',
				'radius' => '4px',
			),
			'spacing'    => array(
				'padding' => array(
					'top'    => '10px',
					'bottom' => '10px',
					'left'   => '12px',
					'right'  => '12px',
				),
			),
			'typography' => array( 'fontSize' => '13px' ),
		);
		if ( $featured ) {
			$total_style['color'] = array(
				'text'       => '#22c55e',
				'background' => '#1a1e25',
			);
		}
		$total = pumppress_sites_beacon_p(
			pumppress_sites_text( $plan['total'] ),
			array_merge(
				array(
					'font'  => 'mono',
					'style' => $total_style,
				),
				$featured ? array() : array( 'bg' => 'surface' )
			)
		);

		$button = pumppress_sites_beacon_plan_button( $plan['cta'], $featured );

		$inner = pumppress_sites_join(
			array(
				$featured ? pumppress_sites_beacon_plan_flag() : '',
				pumppress_sites_beacon_h(
					pumppress_sites_text( $plan['name'] ),
					3,
					$featured ? array( 'color' => 'base' ) : array()
				),
				pumppress_sites_beacon_p(
					pumppress_sites_text( $plan['line'] ),
					array(
						'class' => 'beacon-plan-line',
						'color' => $list_color,
						'size'  => 'small',
					)
				),
				$price,
				$total,
				'<!-- wp:list {"className":"beacon-ticks","textColor":"' . $list_color . '","fontSize":"small"} -->' . "\n"
					. '<ul class="wp-block-list beacon-ticks has-' . $list_color . '-color has-text-color has-small-font-size">' . implode( "\n\n", $li ) . "</ul>\n<!-- /wp:list -->",
				pumppress_sites_beacon_mono(
					pumppress_sites_text( $plan['best'] ),
					'subtle',
					'11px',
					array(
						'spacing'   => '0.1em',
						'transform' => 'uppercase',
					)
				),
				$button,
			)
		);

		$o = array(
			'class' => 'beacon-plan' . ( $featured ? ' beacon-plan-featured' : '' ),
			'bg'    => $featured ? 'night' : 'base',
			'style' => array(
				'border'  => array(
					'color'  => $featured ? 'var:preset|color|night' : 'var:preset|color|line',
					'style'  => 'solid',
					'width'  => '1px',
					'radius' => '6px',
				),
				'spacing' => array(
					'blockGap' => '12px',
					'padding'  => array(
						'top'    => '26px',
						'bottom' => '28px',
						'left'   => '24px',
						'right'  => '24px',
					),
				),
			),
		);
		if ( $featured ) {
			$o['color'] = 'cool';
		}
		$out[] = pumppress_sites_beacon_flex( $inner, $o, 'stretch' );
	}

	$note = pumppress_sites_beacon_p( pumppress_sites_text( __( 'Prices exclude VAT. Onboarding is quoted once, from £1,200 for a ten-person office. Hardware and third-party licences are billed at cost.', 'pumpmedya-sites' ) ), array( 'color' => 'subtle', 'style' => array( 'spacing' => array( 'margin' => array( 'top' => '18px' ) ), 'typography' => array( 'fontSize' => '13px' ) ) ) );

	return pumppress_sites_join(
		array(
			pumppress_sites_grid( implode( "\n\n", $out ), 3, '18rem', '50', '20px' ),
			$note,
		)
	);
}

/**
 * The "Most chosen" flag on the featured plan.
 *
 * @return string
 */
function pumppress_sites_beacon_plan_flag() {
	return pumppress_sites_beacon_mono(
		pumppress_sites_text( __( 'Most chosen', 'pumpmedya-sites' ) ),
		'on-accent',
		'11px',
		array(
			'spacing'   => '0.1em',
			'transform' => 'uppercase',
			'o'         => array(
				'class' => 'beacon-plan-flag',
				'bg'    => 'accent',
				'style' => array(
					'border'  => array( 'radius' => '4px' ),
					'spacing' => array(
						'padding' => array(
							'top'    => '5px',
							'bottom' => '5px',
							'left'   => '10px',
							'right'  => '10px',
						),
					),
				),
			),
		)
	);
}

/**
 * Full width button of a plan card.
 *
 * @param string $label    Label.
 * @param bool   $featured Green filled button instead of an outline.
 * @return string
 */
function pumppress_sites_beacon_plan_button( $label, $featured ) {
	$url = pumppress_sites_beacon_url( 'contact' );
	if ( $featured ) {
		return "<!-- wp:buttons -->\n<div class=\"wp-block-buttons\"><!-- wp:button {\"width\":100} -->\n<div class=\"wp-block-button has-custom-width wp-block-button__width-100\"><a class=\"wp-block-button__link wp-element-button\" href=\"" . esc_url( $url ) . '">' . pumppress_sites_text( $label ) . "</a></div>\n<!-- /wp:button --></div>\n<!-- /wp:buttons -->";
	}

	return "<!-- wp:buttons -->\n<div class=\"wp-block-buttons\"><!-- wp:button {\"textColor\":\"contrast\",\"width\":100,\"className\":\"is-style-outline\",\"style\":{\"border\":{\"color\":\"#dfe3e8\"}}} -->\n<div class=\"wp-block-button has-custom-width wp-block-button__width-100 is-style-outline\"><a class=\"wp-block-button__link has-contrast-color has-text-color has-border-color wp-element-button\" href=\"" . esc_url( $url ) . '" style="border-color:#dfe3e8">' . pumppress_sites_text( $label ) . "</a></div>\n<!-- /wp:button --></div>\n<!-- /wp:buttons -->";
}

/**
 * The four switching steps.
 *
 * @return array<int, array{0: string, 1: string}>
 */
function pumppress_sites_beacon_steps() {
	return array(
		array( __( 'Discovery call, 30 minutes', 'pumpmedya-sites' ), __( 'What breaks, what it costs you, and who looks after it now. We say plainly whether we are a fit.', 'pumpmedya-sites' ) ),
		array( __( 'Audit and written proposal', 'pumpmedya-sites' ), __( 'Two days on site and in your tenant. You get the findings and a per-user price whether you sign or not.', 'pumpmedya-sites' ) ),
		array( __( 'Onboarding in 14 days', 'pumpmedya-sites' ), __( 'Agents deployed, documentation written, backups proven, admin accounts secured. Your current provider stays live throughout.', 'pumpmedya-sites' ) ),
		array( __( 'Run and review', 'pumpmedya-sites' ), __( 'A named engineer, a monthly report, and a quarterly review with a plan and a budget for the next twelve months.', 'pumpmedya-sites' ) ),
	);
}

/**
 * Step columns.
 *
 * @return string
 */
function pumppress_sites_beacon_step_grid() {
	$out = array();
	foreach ( pumppress_sites_beacon_steps() as $index => $step ) {
		$out[] = pumppress_sites_beacon_group(
			array(
				pumppress_sites_beacon_mono(
					pumppress_sites_text( sprintf( /* translators: %s: step number, for example 01. */ __( 'STEP %s', 'pumpmedya-sites' ), str_pad( (string) ( $index + 1 ), 2, '0', STR_PAD_LEFT ) ) ),
					'accent-deep',
					'12px',
					array( 'spacing' => '0.12em' )
				),
				pumppress_sites_heading( $step[0], 3 ),
				pumppress_sites_paragraph( pumppress_sites_text( $step[1] ) ),
			),
			array(
				'style' => array(
					'border'  => array(
						'top' => array(
							'color' => 'var:preset|color|night',
							'style' => 'solid',
							'width' => '2px',
						),
					),
					'spacing' => array(
						'blockGap' => '8px',
						'padding'  => array( 'top' => '18px' ),
					),
				),
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 4, '14rem', '50', '20px' );
}

/**
 * The six case files.
 *
 * @return array<int, array<string, string>>
 */
function pumppress_sites_beacon_cases() {
	return array(
		array(
			'title'  => __( 'Insurance broker, 64 staff', 'pumpmedya-sites' ),
			'tag'    => __( 'Migration', 'pumpmedya-sites' ),
			'metric' => __( '0 hours lost', 'pumpmedya-sites' ),
			'body'   => __( 'Two offices moved off an ageing on-premise server to Microsoft 365 across three weekends, with mailboxes cut over overnight.', 'pumpmedya-sites' ),
			'img'    => 'case-migration.svg',
		),
		array(
			'title'  => __( 'Precision engineering, 41 staff', 'pumpmedya-sites' ),
			'tag'    => __( 'Security', 'pumpmedya-sites' ),
			'metric' => __( 'Cyber Essentials Plus passed', 'pumpmedya-sites' ),
			'body'   => __( 'MFA on every account, encrypted laptops and a documented starters and leavers process. Certified nine weeks after we started.', 'pumpmedya-sites' ),
			'img'    => 'case-security.svg',
		),
		array(
			'title'  => __( 'Care provider, 120 staff', 'pumpmedya-sites' ),
			'tag'    => __( 'Continuity', 'pumpmedya-sites' ),
			'metric' => __( '3 hour recovery', 'pumpmedya-sites' ),
			'body'   => __( 'A ransomware attempt stopped at the endpoint on a Sunday night. Two affected machines rebuilt from image before Monday.', 'pumpmedya-sites' ),
			'img'    => 'case-continuity.svg',
		),
		array(
			'title'  => __( 'Architects, 28 staff', 'pumpmedya-sites' ),
			'tag'    => __( 'Network', 'pumpmedya-sites' ),
			'metric' => __( '4x faster file open', 'pumpmedya-sites' ),
			'body'   => __( 'A Wi-Fi survey, new switching and a cached file service, so large drawings stopped taking four minutes to open in the studio.', 'pumpmedya-sites' ),
			'img'    => 'case-network.svg',
		),
		array(
			'title'  => __( 'Recruitment agency, 19 staff', 'pumpmedya-sites' ),
			'tag'    => __( 'Helpdesk', 'pumpmedya-sites' ),
			'metric' => __( '34s average answer', 'pumpmedya-sites' ),
			'body'   => __( 'Moved off a one-man provider who answered when he could. Now there is ticket history, an asset register and a number that gets picked up.', 'pumpmedya-sites' ),
			'img'    => 'case-helpdesk.svg',
		),
		array(
			'title'  => __( 'Logistics firm, 88 staff', 'pumpmedya-sites' ),
			'tag'    => __( 'Projects', 'pumpmedya-sites' ),
			'metric' => __( '2 sites, 1 weekend', 'pumpmedya-sites' ),
			'body'   => __( 'A depot relocation with cabling, firewall, CCTV integration and 88 desks live before the first shift on Monday morning.', 'pumpmedya-sites' ),
			'img'    => 'case-projects.svg',
		),
	);
}

/**
 * Case file cards.
 *
 * @param int $count Number of cases from the top.
 * @return string
 */
function pumppress_sites_beacon_case_cards( $count = 6 ) {
	$out = array();
	foreach ( array_slice( pumppress_sites_beacon_cases(), 0, $count ) as $case ) {
		$body  = pumppress_sites_beacon_flex(
			array(
				pumppress_sites_beacon_mono(
					pumppress_sites_text( $case['tag'] ),
					'subtle',
					'11px',
					array(
						'spacing'   => '0.12em',
						'transform' => 'uppercase',
					)
				),
				pumppress_sites_heading( $case['title'], 3 ),
				pumppress_sites_paragraph( pumppress_sites_text( $case['body'] ) ),
				pumppress_sites_beacon_mono(
					pumppress_sites_text( $case['metric'] ),
					'accent-deep',
					'14px',
					array(
						'o' => array(
							'style' => array(
								'border'  => array(
									'top' => array(
										'color' => 'var:preset|color|line',
										'style' => 'solid',
										'width' => '1px',
									),
								),
								'spacing' => array( 'padding' => array( 'top' => '12px' ) ),
							),
						),
					)
				),
			),
			array(
				'class' => 'beacon-card-body',
				'style' => array(
					'spacing' => array(
						'blockGap' => '10px',
						'padding'  => array(
							'top'    => '20px',
							'bottom' => '20px',
							'left'   => '20px',
							'right'  => '20px',
						),
					),
				),
			),
			'stretch'
		);
		$out[] = pumppress_sites_beacon_card( pumppress_sites_beacon_image( $case['img'], $case['title'], '3/2' ) . "\n\n" . $body );
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '16rem', '50', '20px' );
}

/**
 * The three client quotes.
 *
 * @return string
 */
function pumppress_sites_beacon_review_cards() {
	$reviews = array(
		array( __( 'In the first month they found four backups that had been failing quietly for a year. That alone paid for the contract.', 'pumpmedya-sites' ), __( 'Helen Marsh · Finance Director, insurance broker', 'pumpmedya-sites' ) ),
		array( __( 'We call one number and get someone who knows our kit. Nobody reads a script at us any more.', 'pumpmedya-sites' ), __( 'Dan Whitworth · Operations Manager, engineering firm', 'pumpmedya-sites' ) ),
		array( __( 'They talked us out of a server we did not need and put the money into the network instead. That is unusual.', 'pumpmedya-sites' ), __( 'Priya Nair · Managing Director, architects', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $reviews as $review ) {
		$out[] = pumppress_sites_beacon_group(
			array(
				pumppress_sites_beacon_p( pumppress_sites_text( $review[0] ), array( 'style' => array( 'typography' => array( 'lineHeight' => '1.55' ) ) ) ),
				pumppress_sites_beacon_mono( pumppress_sites_text( $review[1] ), 'night-muted', '12px', array( 'spacing' => '0.04em' ) ),
			),
			array(
				'style' => array(
					'border'  => array(
						'left' => array(
							'color' => 'var:preset|color|accent',
							'style' => 'solid',
							'width' => '2px',
						),
					),
					'spacing' => array(
						'blockGap' => '12px',
						'padding'  => array(
							'top'    => '4px',
							'bottom' => '4px',
							'left'   => '20px',
						),
					),
				),
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '16rem', '50', '20px' );
}

/**
 * The team.
 *
 * @return array<int, array<string, string>>
 */
function pumppress_sites_beacon_team() {
	return array(
		array(
			'name' => __( 'Adam Rowe', 'pumpmedya-sites' ),
			'role' => __( 'Managing Director', 'pumpmedya-sites' ),
			'bio'  => __( 'Ran service desks for two larger providers before starting Beacon in 2012. Still takes P1 calls at weekends.', 'pumpmedya-sites' ),
			'img'  => 'team-adam.svg',
		),
		array(
			'name' => __( 'Nadia Osman', 'pumpmedya-sites' ),
			'role' => __( 'Head of Security', 'pumpmedya-sites' ),
			'bio'  => __( 'Leads Cyber Essentials Plus work and incident response. Runs the phishing simulations nobody enjoys.', 'pumpmedya-sites' ),
			'img'  => 'team-nadia.svg',
		),
		array(
			'name' => __( 'Tom Beattie', 'pumpmedya-sites' ),
			'role' => __( 'Service Desk Manager', 'pumpmedya-sites' ),
			'bio'  => __( 'Owns the answer time and the first-time-fix rate, and publishes both to clients every month whatever they say.', 'pumpmedya-sites' ),
			'img'  => 'team-tom.svg',
		),
		array(
			'name' => __( 'Ruth Kelleher', 'pumpmedya-sites' ),
			'role' => __( 'Projects Lead', 'pumpmedya-sites' ),
			'bio'  => __( 'Office moves, migrations and out-of-hours cutovers. Writes the rollback plan before the change plan.', 'pumpmedya-sites' ),
			'img'  => 'team-ruth.svg',
		),
	);
}

/**
 * Team cards.
 *
 * @return string
 */
function pumppress_sites_beacon_team_cards() {
	$out = array();
	foreach ( pumppress_sites_beacon_team() as $person ) {
		$out[] = pumppress_sites_beacon_group(
			array(
				pumppress_sites_beacon_image( $person['img'], $person['name'], '1/1', '6px' ),
				pumppress_sites_heading( $person['name'], 3 ),
				pumppress_sites_beacon_mono( pumppress_sites_text( $person['role'] ), 'accent-deep', '12px', array( 'spacing' => '0.06em' ) ),
				pumppress_sites_beacon_p( pumppress_sites_text( $person['bio'] ), array( 'color' => 'muted', 'style' => array( 'typography' => array( 'fontSize' => '14px' ) ) ) ),
			),
			array( 'style' => array( 'spacing' => array( 'blockGap' => '8px' ) ) )
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 4, '12rem', '50', '20px' );
}

/**
 * The four about page figures.
 *
 * @return string
 */
function pumppress_sites_beacon_stats() {
	$out = array();
	foreach (
		array(
			array( __( '38', 'pumpmedya-sites' ), __( 'businesses supported', 'pumpmedya-sites' ) ),
			array( __( '1,142', 'pumpmedya-sites' ), __( 'devices monitored', 'pumpmedya-sites' ) ),
			array( __( '82%', 'pumpmedya-sites' ), __( 'fixed on first contact', 'pumpmedya-sites' ) ),
			array( __( '4.8/5', 'pumpmedya-sites' ), __( 'ticket satisfaction', 'pumpmedya-sites' ) ),
		) as $stat
	) {
		$out[] = pumppress_sites_beacon_group(
			array(
				pumppress_sites_beacon_mono(
					pumppress_sites_text( $stat[0] ),
					'',
					'34px',
					array(
						'weight' => '600',
						'line'   => '1',
					)
				),
				pumppress_sites_beacon_p( pumppress_sites_text( $stat[1] ), array( 'color' => 'muted', 'style' => array( 'typography' => array( 'fontSize' => '13px' ) ) ) ),
			),
			array(
				'style' => array(
					'border'  => array(
						'top' => array(
							'color' => 'var:preset|color|accent',
							'style' => 'solid',
							'width' => '2px',
						),
					),
					'spacing' => array(
						'blockGap' => '6px',
						'padding'  => array( 'top' => '14px' ),
					),
				),
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 4, '7rem', '50', '20px' );
}

/**
 * A details block (accordion row).
 *
 * @param string $summary Summary text.
 * @param string $inner   Inner blocks.
 * @return string
 */
function pumppress_sites_beacon_details( $summary, $inner ) {
	return "<!-- wp:details {\"className\":\"beacon-faq-item\"} -->\n<details class=\"wp-block-details beacon-faq-item\"><summary>" . pumppress_sites_text( $summary ) . '</summary>' . $inner . "</details>\n<!-- /wp:details -->";
}

/**
 * The six questions.
 *
 * @return string
 */
function pumppress_sites_beacon_faqs() {
	$faqs = array(
		array( __( 'Do we have to move everything at once?', 'pumpmedya-sites' ), __( 'No. Onboarding runs for fourteen days and your current provider stays live throughout. We take one system at a time and prove each one before moving to the next.', 'pumpmedya-sites' ) ),
		array( __( 'How long is the contract?', 'pumpmedya-sites' ), __( 'Twelve months, then rolling with thirty days notice. If you leave, your documentation, passwords and asset register go with you in a format you can read without us.', 'pumpmedya-sites' ) ),
		array( __( 'Is there a minimum size?', 'pumpmedya-sites' ), __( 'Ten users. Below that a managed plan costs more than it saves you, and we will say so on the first call.', 'pumpmedya-sites' ) ),
		array( __( 'What counts as unlimited support?', 'pumpmedya-sites' ), __( 'Anything broken, plus changes, starters and leavers. Projects, hardware and third-party licences are quoted separately so the monthly price stays honest.', 'pumpmedya-sites' ) ),
		array( __( 'Who owns the tools and the data?', 'pumpmedya-sites' ), __( 'You do. Licences sit in your tenant, backups sit in your storage, and the documentation lives in a workspace you have admin on from day one.', 'pumpmedya-sites' ) ),
		array( __( 'Can you work alongside our in-house IT person?', 'pumpmedya-sites' ), __( 'Often the best arrangement. They keep the applications and the relationships, we take monitoring, security and the out-of-hours cover.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $faqs as $faq ) {
		$out[] = pumppress_sites_beacon_details( $faq[0], pumppress_sites_paragraph( pumppress_sites_text( $faq[1] ), 'muted', '' ) );
	}

	return pumppress_sites_beacon_group(
		$out,
		array(
			'class' => 'beacon-faq',
			'style' => array( 'spacing' => array( 'margin' => array( 'top' => 'var:preset|spacing|50' ) ) ),
		)
	);
}

/**
 * Service rows of the services page: picture left, text right.
 *
 * @return string
 */
function pumppress_sites_beacon_service_rows() {
	$out = array();
	foreach ( pumppress_sites_beacon_services() as $service ) {
		$left  = pumppress_sites_beacon_image( $service['img'], $service['title'], '16/10', '6px' );
		$right = pumppress_sites_join(
			array(
				pumppress_sites_beacon_h( pumppress_sites_text( $service['title'] ), 2, array( 'style' => array( 'typography' => array( 'fontSize' => '30px' ) ) ) ),
				pumppress_sites_paragraph( pumppress_sites_text( $service['blurb'] ), 'muted', '' ),
				pumppress_sites_beacon_from( $service['from'] ),
			)
		);

		$columns = '<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"32px","left":"32px"}}}} -->' . "\n"
			. '<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"30%"} -->' . "\n"
			. '<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:30%">' . $left . "</div>\n<!-- /wp:column -->\n\n"
			. '<!-- wp:column {"verticalAlignment":"center","width":"70%"} -->' . "\n"
			. '<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:70%">' . $right . "</div>\n<!-- /wp:column --></div>\n<!-- /wp:columns -->";

		$out[] = pumppress_sites_beacon_group(
			$columns,
			array(
				'class'  => 'beacon-row',
				'anchor' => $service['slug'],
				'style'  => array(
					'border'  => array(
						'bottom' => array(
							'color' => 'var:preset|color|line',
							'style' => 'solid',
							'width' => '1px',
						),
					),
					'spacing' => array(
						'padding' => array(
							'top'    => '30px',
							'bottom' => '30px',
						),
					),
				),
			)
		);
	}

	return pumppress_sites_beacon_group( $out, array( 'style' => array( 'spacing' => array( 'blockGap' => '0' ) ) ) );
}

/**
 * Contact details with a green rule on the left.
 *
 * @return string
 */
function pumppress_sites_beacon_contact_list() {
	$rows = array(
		array( __( 'Helpdesk', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_beacon_helpdesk_href() ) . '">' . esc_html( pumppress_sites_beacon_helpdesk() ) . '</a>' ),
		array( __( 'Office', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_beacon_phone_href() ) . '">' . esc_html( pumppress_sites_beacon_phone() ) . '</a>' ),
		array( __( 'Email', 'pumpmedya-sites' ), '<a href="mailto:' . esc_attr( pumppress_sites_beacon_email() ) . '">' . esc_html( pumppress_sites_beacon_email() ) . '</a>' ),
		array( __( 'New enquiries', 'pumpmedya-sites' ), '<a href="mailto:' . esc_attr( pumppress_sites_beacon_sales() ) . '">' . esc_html( pumppress_sites_beacon_sales() ) . '</a>' ),
		array( __( 'Hours', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Helpdesk 07:00 to 19:00 weekdays. On-call engineer 24/7 for P1 incidents.', 'pumpmedya-sites' ) ) ),
		array( __( 'Office', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Suite 3, Thames Tower, Station Road, Reading RG1 1LX', 'pumpmedya-sites' ) ) ),
	);

	$out = array();
	foreach ( $rows as $row ) {
		$out[] = pumppress_sites_beacon_group(
			array(
				pumppress_sites_beacon_mono(
					pumppress_sites_text( $row[0] ),
					'subtle',
					'11px',
					array(
						'spacing'   => '0.12em',
						'transform' => 'uppercase',
					)
				),
				pumppress_sites_beacon_p( $row[1], array( 'color' => 'contrast', 'size' => 'medium' ) ),
			),
			array(
				'class' => 'beacon-contact-item',
				'style' => array(
					'border'  => array(
						'left' => array(
							'color' => 'var:preset|color|accent',
							'style' => 'solid',
							'width' => '2px',
						),
					),
					'spacing' => array(
						'blockGap' => '3px',
						'padding'  => array( 'left' => '16px' ),
					),
				),
			)
		);
	}

	return pumppress_sites_beacon_group( $out, array( 'style' => array( 'spacing' => array( 'blockGap' => '16px', 'margin' => array( 'top' => 'var:preset|spacing|50' ) ) ) ) );
}

/**
 * The booking card that stands in for the contact form.
 *
 * @return string
 */
function pumppress_sites_beacon_booking_card() {
	$inner = pumppress_sites_join(
		array(
			pumppress_sites_paragraph(
				pumppress_sites_text(
					sprintf(
						/* translators: %s: helpdesk phone number. */
						__( 'We reply within one working day. If something is down now, call %s instead.', 'pumpmedya-sites' ),
						pumppress_sites_beacon_helpdesk()
					)
				),
				'muted',
				''
			),
			pumppress_sites_buttons(
				array(
					pumppress_sites_beacon_button( __( 'Book a discovery call', 'pumpmedya-sites' ), 'mailto:' . pumppress_sites_beacon_sales(), 'signal', true ),
					pumppress_sites_beacon_button( __( 'Call the helpdesk', 'pumpmedya-sites' ), pumppress_sites_beacon_helpdesk_href(), 'line', true ),
				),
				'30'
			),
		)
	);

	return pumppress_sites_beacon_group(
		$inner,
		array(
			'bg'    => 'surface',
			'style' => array(
				'border'  => array(
					'color'  => 'var:preset|color|line',
					'style'  => 'solid',
					'width'  => '1px',
					'radius' => '6px',
				),
				'spacing' => array(
					'blockGap' => '14px',
					'padding'  => array(
						'top'    => '26px',
						'bottom' => '26px',
						'left'   => '26px',
						'right'  => '26px',
					),
				),
			),
		)
	);
}

/**
 * Map placeholder.
 *
 * @return string
 */
function pumppress_sites_beacon_map() {
	return '<!-- wp:group {"style":{"dimensions":{"minHeight":"260px"},"border":{"width":"1px","style":"dashed","color":"var:preset|color|line","radius":"6px"},"spacing":{"margin":{"top":"24px"}}},"backgroundColor":"surface","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->' . "\n"
		. '<div class="wp-block-group has-border-color has-surface-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:dashed;border-width:1px;border-radius:6px;margin-top:24px;min-height:260px">'
		. pumppress_sites_beacon_mono(
			pumppress_sites_text( __( 'Google Map embed goes here', 'pumpmedya-sites' ) ),
			'subtle',
			'12px',
			array(
				'spacing'   => '0.12em',
				'transform' => 'uppercase',
			)
		)
		. "</div>\n<!-- /wp:group -->";
}
