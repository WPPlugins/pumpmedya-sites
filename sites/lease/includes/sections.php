<?php
/**
 * Lease: content and Lease specific sections used by the Lease patterns.
 *
 * Generic pieces (sections, headings, buttons, grids, columns, images) come
 * from the shared library in includes/blocks.php; this file holds only the
 * Lease content and its colour choices. Everything returns block markup in
 * the form the block editor saves, so a page opened and saved in the editor
 * without changes keeps the same content. Text is translatable and escaped
 * here; the patterns print the result.
 *
 * Lease is a fictional business. Every person, home, price and number is
 * invented for the demo.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

if ( function_exists( 'pumppress_sites_lease_box' ) ) {
	return;
}

/**
 * Office phone number.
 *
 * @return string
 */
function pumppress_sites_lease_phone() {
	return '01752 306 480';
}

/**
 * Office phone link.
 *
 * @return string
 */
function pumppress_sites_lease_phone_href() {
	return 'tel:+441752306480';
}

/**
 * Repairs line.
 *
 * @return string
 */
function pumppress_sites_lease_repairs_phone() {
	return '01752 306 489';
}

/**
 * Repairs line link.
 *
 * @return string
 */
function pumppress_sites_lease_repairs_href() {
	return 'tel:+441752306489';
}

/**
 * Lettings email address.
 *
 * @return string
 */
function pumppress_sites_lease_email() {
	return 'lettings@harboursidelettings.example';
}

/**
 * Repairs email address.
 *
 * @return string
 */
function pumppress_sites_lease_repairs_email() {
	return 'repairs@harboursidelettings.example';
}

/**
 * URL of an imported Lease page.
 *
 * @param string $page Page slug from site.json.
 * @return string
 */
function pumppress_sites_lease_url( $page ) {
	return pumppress_sites_page_url( 'lease', $page );
}

/**
 * Preset or custom value as CSS: var:preset|spacing|50 becomes the custom property.
 *
 * @param string $value Value.
 * @return string
 */
function pumppress_sites_lease_css( $value ) {
	if ( 0 === strpos( $value, 'var:preset|' ) ) {
		return 'var(--wp--preset--' . str_replace( '|', '--', substr( $value, 11 ) ) . ')';
	}
	return $value;
}

/**
 * Group block in the form the editor saves it.
 *
 * @param string $inner Inner blocks.
 * @param array  $args {
 *     Optional.
 *
 *     @type string $align      full or ''.
 *     @type string $class      Extra class.
 *     @type string $anchor     HTML anchor.
 *     @type string $bg         Background palette slug.
 *     @type string $color      Text palette slug.
 *     @type array  $border     All sides: color (slug), width, style.
 *     @type array  $sides      Single sides: side => array( color, width, style ).
 *     @type string $radius     Border radius.
 *     @type array  $padding    top, right, bottom, left.
 *     @type string $margin_top Top margin.
 *     @type string $gap        Block gap.
 *     @type string $layout     Layout JSON.
 * }
 * @return string
 */
function pumppress_sites_lease_box( $inner, array $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'align'      => '',
			'class'      => '',
			'anchor'     => '',
			'bg'         => '',
			'color'      => '',
			'border'     => array(),
			'sides'      => array(),
			'radius'     => '',
			'padding'    => array(),
			'margin_top' => '',
			'gap'        => '',
			'layout'     => '{"type":"default"}',
		)
	);

	$attrs   = array();
	$classes = array( 'wp-block-group' );
	$style   = array();
	$json    = array();

	if ( $args['align'] ) {
		$attrs[]   = '"align":"' . $args['align'] . '"';
		$classes[] = 'align' . $args['align'];
	}
	if ( $args['class'] ) {
		$attrs[]   = '"className":"' . $args['class'] . '"';
		$classes[] = $args['class'];
	}
	if ( $args['anchor'] ) {
		$attrs[] = '"anchor":"' . $args['anchor'] . '"';
	}

	// Border.
	$border_json = array();
	if ( $args['border'] ) {
		$b = $args['border'];
		if ( ! empty( $args['radius'] ) ) {
			$border_json[] = '"radius":"' . $args['radius'] . '"';
		}
		$border_json[] = '"width":"' . $b['width'] . '"';
		$border_json[] = '"color":"var:preset|color|' . $b['color'] . '"';
		$border_json[] = '"style":"' . $b['style'] . '"';
		$classes[]     = 'has-border-color';
		$style[]       = 'border-color:' . pumppress_sites_lease_css( 'var:preset|color|' . $b['color'] );
		$style[]       = 'border-style:' . $b['style'];
		$style[]       = 'border-width:' . $b['width'];
		$style[]       = 'border-radius:' . ( $args['radius'] ? $args['radius'] : '0' );
		if ( ! $args['radius'] ) {
			array_pop( $style );
		}
	} elseif ( $args['sides'] ) {
		foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {
			if ( isset( $args['sides'][ $side ] ) ) {
				$s             = $args['sides'][ $side ];
				$border_json[] = '"' . $side . '":{"color":"var:preset|color|' . $s['color'] . '","style":"' . $s['style'] . '","width":"' . $s['width'] . '"}';
				$style[]       = 'border-' . $side . '-color:' . pumppress_sites_lease_css( 'var:preset|color|' . $s['color'] );
				$style[]       = 'border-' . $side . '-style:' . $s['style'];
				$style[]       = 'border-' . $side . '-width:' . $s['width'];
			}
		}
	} elseif ( $args['radius'] ) {
		$border_json[] = '"radius":"' . $args['radius'] . '"';
		$style[]       = 'border-radius:' . $args['radius'];
	}
	if ( $border_json ) {
		$json[] = '"border":{' . implode( ',', $border_json ) . '}';
	}

	// Spacing.
	$spacing = array();
	if ( $args['margin_top'] ) {
		$spacing[] = '"margin":{"top":"' . $args['margin_top'] . '"}';
		$style[]   = 'margin-top:' . pumppress_sites_lease_css( $args['margin_top'] );
	}
	if ( $args['padding'] ) {
		$pad_json = array();
		foreach ( array( 'top', 'bottom', 'left', 'right' ) as $side ) {
			if ( isset( $args['padding'][ $side ] ) ) {
				$pad_json[] = '"' . $side . '":"' . $args['padding'][ $side ] . '"';
			}
		}
		$spacing[] = '"padding":{' . implode( ',', $pad_json ) . '}';
		foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {
			if ( isset( $args['padding'][ $side ] ) ) {
				$style[] = 'padding-' . $side . ':' . pumppress_sites_lease_css( $args['padding'][ $side ] );
			}
		}
	}
	if ( '' !== $args['gap'] ) {
		$spacing[] = '"blockGap":"' . $args['gap'] . '"';
	}
	if ( $spacing ) {
		$json[] = '"spacing":{' . implode( ',', $spacing ) . '}';
	}
	if ( $json ) {
		$attrs[] = '"style":{' . implode( ',', $json ) . '}';
	}

	if ( $args['bg'] ) {
		$attrs[] = '"backgroundColor":"' . $args['bg'] . '"';
	}
	if ( $args['color'] ) {
		$attrs[] = '"textColor":"' . $args['color'] . '"';
		// has-border-color stays first, then the text colour.
		$classes[] = 'has-' . $args['color'] . '-color';
	}
	if ( $args['bg'] ) {
		$classes[] = 'has-' . $args['bg'] . '-background-color';
	}
	if ( $args['color'] ) {
		$classes[] = 'has-text-color';
	}
	if ( $args['bg'] ) {
		$classes[] = 'has-background';
	}
	$attrs[] = '"layout":' . $args['layout'];

	$id = $args['anchor'] ? ' id="' . esc_attr( $args['anchor'] ) . '"' : '';
	$st = $style ? ' style="' . implode( ';', $style ) . '"' : '';

	return '<!-- wp:group {' . implode( ',', $attrs ) . "} -->\n<div class=\"" . implode( ' ', $classes ) . '"' . $id . $st . '>' . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Text block (paragraph or heading) in the form the editor saves it.
 *
 * @param string $html Inner HTML, already escaped.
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
 *     @type string $tt     Text transform.
 *     @type string $class  Extra class.
 *     @type int    $level  Heading level, 0 for a paragraph.
 * }
 * @return string
 */
function pumppress_sites_lease_text( $html, array $o = array() ) {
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
			'tt'     => '',
			'class'  => '',
			'level'  => 0,
		)
	);

	$attrs = array();
	if ( $o['level'] && 2 !== (int) $o['level'] ) {
		$attrs[] = '"level":' . (int) $o['level'];
	}
	if ( $o['class'] ) {
		$attrs[] = '"className":"' . $o['class'] . '"';
	}

	$typo  = array();
	$style = array();
	if ( $o['px'] ) {
		$typo[]  = '"fontSize":"' . $o['px'] . '"';
		$style[] = 'font-size:' . $o['px'];
	}
	if ( $o['weight'] ) {
		$typo[]  = '"fontWeight":"' . $o['weight'] . '"';
		$style[] = 'font-weight:' . $o['weight'];
	}
	if ( $o['ls'] ) {
		$typo[]  = '"letterSpacing":"' . $o['ls'] . '"';
		$style[] = 'letter-spacing:' . $o['ls'];
	}
	if ( $o['lh'] ) {
		$typo[]  = '"lineHeight":"' . $o['lh'] . '"';
		$style[] = 'line-height:' . $o['lh'];
	}
	if ( $o['tt'] ) {
		$typo[]  = '"textTransform":"' . $o['tt'] . '"';
		$style[] = 'text-transform:' . $o['tt'];
	}
	if ( $typo ) {
		$attrs[] = '"style":{"typography":{' . implode( ',', $typo ) . '}}';
	}

	$classes = array();
	if ( $o['level'] ) {
		$classes[] = 'wp-block-heading';
	}
	if ( $o['class'] ) {
		$classes[] = $o['class'];
	}
	if ( $o['color'] ) {
		$attrs[]   = '"textColor":"' . $o['color'] . '"';
		$classes[] = 'has-' . $o['color'] . '-color has-text-color';
	}
	if ( $o['size'] ) {
		$attrs[]   = '"fontSize":"' . $o['size'] . '"';
		$classes[] = 'has-' . $o['size'] . '-font-size';
	}
	if ( $o['font'] ) {
		$attrs[]   = '"fontFamily":"' . $o['font'] . '"';
		$classes[] = 'has-' . $o['font'] . '-font-family';
	}

	$tag   = $o['level'] ? 'h' . (int) $o['level'] : 'p';
	$name  = $o['level'] ? 'heading' : 'paragraph';
	$attrs = $attrs ? ' {' . implode( ',', $attrs ) . '}' : '';
	$class = $classes ? ' class="' . implode( ' ', $classes ) . '"' : '';
	$st    = $style ? ' style="' . implode( ';', $style ) . '"' : '';

	return "<!-- wp:{$name}{$attrs} -->\n<{$tag}{$class}{$st}>" . $html . "</{$tag}>\n<!-- /wp:{$name} -->";
}

/**
 * Wide inner group of a full width section.
 *
 * @param string $inner Inner blocks.
 * @return string
 */
function pumppress_sites_lease_wide( $inner ) {
	return "<!-- wp:group {\"align\":\"wide\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group alignwide\">" . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Lease button styles on top of the shared button.
 *
 * @param string $text  Label.
 * @param string $url   Link.
 * @param string $style teal, ink, sand, line (outline) or white.
 * @return string
 */
function pumppress_sites_lease_button( $text, $url, $style = 'teal' ) {
	$styles = array(
		'teal'  => array(),
		'ink'   => array(
			'background' => 'contrast',
			'color'      => 'base',
		),
		'sand'  => array(
			'background' => 'sand',
			'color'      => 'contrast',
		),
		'line'  => array( 'outline' => true ),
		'white' => array(
			'background' => 'base',
			'color'      => 'accent-deep',
		),
	);

	return pumppress_sites_button( $text, $url, isset( $styles[ $style ] ) ? $styles[ $style ] : array() );
}

/**
 * Image block for a Lease image.
 *
 * @param string $file   File in images/.
 * @param string $alt    Alt text.
 * @param string $ratio  Aspect ratio.
 * @param string $radius Border radius or ''.
 * @return string
 */
function pumppress_sites_lease_image( $file, $alt, $ratio = '4/3', $radius = '' ) {
	return pumppress_sites_image( 'lease', $file, $alt, $ratio, $radius );
}

/**
 * Ink page header for inner pages.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   H1.
 * @param string $lead    Lead.
 * @return string
 */
function pumppress_sites_lease_page_header( $eyebrow, $title, $lead ) {
	$inner = pumppress_sites_join(
		array(
			pumppress_sites_eyebrow( $eyebrow, 'sand' ),
			pumppress_sites_lease_text( pumppress_sites_text( $title ), array( 'level' => 1 ) ),
			pumppress_sites_lead( $lead, 'on-ink' ),
		)
	);

	return pumppress_sites_lease_box(
		pumppress_sites_lease_wide( $inner ),
		array(
			'align'   => 'full',
			'class'   => 'lease-page',
			'bg'      => 'contrast',
			'color'   => 'base',
			'padding' => array(
				'top'    => 'var:preset|spacing|60',
				'bottom' => 'var:preset|spacing|60',
			),
			'layout'  => '{"type":"constrained"}',
		)
	);
}

/**
 * Teal closing band with a white button.
 *
 * @param string $title  Heading.
 * @param string $text   Line under the heading.
 * @param string $button Button label.
 * @param string $url    Button link.
 * @return string
 */
function pumppress_sites_lease_band( $title, $text, $button, $url ) {
	$left = pumppress_sites_lease_box(
		pumppress_sites_join(
			array(
				pumppress_sites_heading( $title ),
				pumppress_sites_paragraph( pumppress_sites_text( $text ), 'on-teal', '' ),
			)
		),
		array( 'gap' => 'var:preset|spacing|20' )
	);

	$inner = pumppress_sites_lease_box(
		$left . "\n\n" . pumppress_sites_buttons( array( pumppress_sites_lease_button( $button, $url, 'white' ) ), '0' ),
		array(
			'align'  => 'wide',
			'gap'    => 'var:preset|spacing|50',
			'layout' => '{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}',
		)
	);

	return pumppress_sites_lease_box(
		$inner,
		array(
			'align'   => 'full',
			'bg'      => 'accent',
			'color'   => 'base',
			'padding' => array(
				'top'    => 'var:preset|spacing|60',
				'bottom' => 'var:preset|spacing|60',
			),
			'layout'  => '{"type":"constrained"}',
		)
	);
}

/**
 * Section heading row: eyebrow, title and lead on the left, one extra block on the right.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   Heading.
 * @param string $lead    Lead or ''.
 * @param string $right   Block markup for the right side or ''.
 * @param string $anchor  Anchor or ''.
 * @param string $margin  Top margin, spacing preset or ''.
 * @return string
 */
function pumppress_sites_lease_head( $eyebrow, $title, $lead = '', $right = '', $anchor = '', $margin = '' ) {
	$intro = pumppress_sites_intro( $eyebrow, $title, $lead );
	$args  = array(
		'anchor'     => $anchor,
		'margin_top' => $margin,
	);

	if ( ! $right ) {
		return pumppress_sites_lease_box( $intro, $args );
	}

	$args['gap']    = 'var:preset|spacing|40';
	$args['layout'] = '{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}';

	return pumppress_sites_lease_box( pumppress_sites_lease_box( $intro ) . "\n\n" . $right, $args );
}

/**
 * Right side of a section heading: one outline button.
 *
 * @param string $text Label.
 * @param string $url  Link.
 * @return string
 */
function pumppress_sites_lease_head_button( $text, $url ) {
	return pumppress_sites_buttons( array( pumppress_sites_lease_button( $text, $url, 'line' ) ), '0' );
}

/**
 * List with a tick in front of every item.
 *
 * @param string[] $items Items.
 * @param string   $class Extra class.
 * @param string   $color Palette slug for the text or ''.
 * @param string   $size  Font size slug or ''.
 * @return string
 */
function pumppress_sites_lease_ticks( array $items, $class = 'lease-ticks', $color = 'muted', $size = '' ) {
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
 * A details block (accordion row).
 *
 * @param string $summary Summary text.
 * @param string $inner   Inner blocks.
 * @param bool   $open    Open by default.
 * @param string $class   Extra class or ''.
 * @param string $name    Group name: only one details block of a group is open at a time.
 * @return string
 */
function pumppress_sites_lease_details( $summary, $inner, $open = false, $class = '', $name = '' ) {
	$attrs = array();
	if ( $name ) {
		$attrs[] = '"name":"' . $name . '"';
	}
	if ( $open ) {
		$attrs[] = '"showContent":true';
	}
	if ( $class ) {
		$attrs[] = '"className":"' . $class . '"';
	}
	$attrs = $attrs ? ' {' . implode( ',', $attrs ) . '}' : '';

	return "<!-- wp:details{$attrs} -->\n<details class=\"wp-block-details" . ( $class ? ' ' . $class : '' ) . '"' . ( $name ? ' name="' . esc_attr( $name ) . '"' : '' ) . ( $open ? ' open' : '' ) . '><summary>' . pumppress_sites_text( $summary ) . '</summary>' . $inner . "</details>\n<!-- /wp:details -->";
}

/**
 * Rounded pills in a row: areas or memberships.
 *
 * @param string[] $labels Texts.
 * @param string   $style  plain (white, grey border), teal (teal text) or ink (sand text on dark).
 * @param string   $margin Top margin spacing preset.
 * @param string   $align  wide or ''.
 * @return string
 */
function pumppress_sites_lease_chips( array $labels, $style = 'plain', $margin = '50', $align = '' ) {
	$out = array();
	foreach ( $labels as $label ) {
		if ( 'ink' === $style ) {
			$out[] = pumppress_sites_lease_box(
				pumppress_sites_lease_text( pumppress_sites_text( $label ), array( 'color' => 'sand', 'px' => '12px', 'weight' => '700' ) ),
				array(
					'border'  => array(
						'color' => 'sand-deep',
						'width' => '1px',
						'style' => 'solid',
					),
					'radius'  => '999px',
					'padding' => array(
						'top'    => '6px',
						'bottom' => '6px',
						'left'   => '12px',
						'right'  => '12px',
					),
				)
			);
			continue;
		}
		$teal   = 'teal' === $style;
		$out[]  = pumppress_sites_lease_box(
			pumppress_sites_lease_text(
				pumppress_sites_text( $label ),
				$teal ? array( 'color' => 'accent-deep', 'px' => '13px', 'weight' => '700' ) : array( 'px' => '14px', 'weight' => '600' )
			),
			array(
				'bg'      => 'base',
				'border'  => array(
					'color' => 'line-strong',
					'width' => '1.5px',
					'style' => 'solid',
				),
				'radius'  => '999px',
				'padding' => array(
					'top'    => $teal ? '8px' : '7px',
					'bottom' => $teal ? '8px' : '7px',
					'left'   => $teal ? '14px' : '13px',
					'right'  => $teal ? '14px' : '13px',
				),
			)
		);
	}

	return pumppress_sites_lease_box(
		implode( "\n\n", $out ),
		array(
			'align'      => $align,
			'align'      => $align,
			'class'      => 'lease-chips',
			'margin_top' => 'var:preset|spacing|' . $margin,
			'gap'        => '8px',
			'layout'     => '{"type":"flex","flexWrap":"wrap"}',
		)
	);
}

/**
 * Memberships shown as pills.
 *
 * @return string[]
 */
function pumppress_sites_lease_memberships() {
	return array(
		__( 'Propertymark ARLA', 'pumpmedya-sites' ),
		__( 'Client Money Protection C0128004', 'pumpmedya-sites' ),
		__( 'The Property Ombudsman D09112', 'pumpmedya-sites' ),
		__( 'Deposits held with the DPS', 'pumpmedya-sites' ),
	);
}

/**
 * Areas covered.
 *
 * @return string[]
 */
function pumppress_sites_lease_areas() {
	return array(
		__( 'Stonehouse', 'pumpmedya-sites' ),
		__( 'The Hoe', 'pumpmedya-sites' ),
		__( 'Mutley', 'pumpmedya-sites' ),
		__( 'Peverell', 'pumpmedya-sites' ),
		__( 'Mannamead', 'pumpmedya-sites' ),
		__( 'Plymstock', 'pumpmedya-sites' ),
		__( 'Devonport', 'pumpmedya-sites' ),
		__( 'Royal William Yard', 'pumpmedya-sites' ),
		__( 'Crownhill', 'pumpmedya-sites' ),
		__( 'Mount Gould', 'pumpmedya-sites' ),
	);
}

/**
 * Stats strip under the hero.
 *
 * @return string
 */
function pumppress_sites_lease_stats() {
	$stats = array(
		array( '412', __( 'homes under management', 'pumpmedya-sites' ) ),
		array( __( '16 days', 'pumpmedya-sites' ), __( 'average time to let', 'pumpmedya-sites' ) ),
		array( '98.4%', __( 'rent collected on schedule', 'pumpmedya-sites' ) ),
		array( __( '17 years', 'pumpmedya-sites' ), __( 'letting in Plymouth', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $stats as $stat ) {
		$out[] = pumppress_sites_lease_box(
			pumppress_sites_join(
				array(
					pumppress_sites_lease_text( pumppress_sites_text( $stat[0] ), array( 'px' => 'clamp(24px, 2.6vw, 34px)', 'font' => 'display', 'weight' => '600', 'lh' => '1.1' ) ),
					pumppress_sites_lease_text( pumppress_sites_text( $stat[1] ), array( 'color' => 'on-teal', 'px' => '13px' ) ),
				)
			),
			array( 'gap' => '2px' )
		);
	}

	return pumppress_sites_lease_box(
		pumppress_sites_lease_wide( pumppress_sites_grid( implode( "\n\n", $out ), 4, '8rem', '', '18px' ) ),
		array(
			'align'   => 'full',
			'class'   => 'lease-stats',
			'bg'      => 'accent',
			'color'   => 'base',
			'padding' => array(
				'top'    => '26px',
				'bottom' => '26px',
			),
			'layout'  => '{"type":"constrained"}',
		)
	);
}

/**
 * The fee levels.
 *
 * @return array<int, array<string, mixed>>
 */
function pumppress_sites_lease_tiers() {
	return array(
		array(
			'id'       => 'let-only',
			'name'     => __( 'Let only', 'pumpmedya-sites' ),
			'headline' => __( 'We find the tenant, you run the tenancy.', 'pumpmedya-sites' ),
			'price'    => __( '£480', 'pumpmedya-sites' ),
			'unit'     => __( 'one off, inc VAT', 'pumpmedya-sites' ),
			'setup'    => __( 'No monthly fee', 'pumpmedya-sites' ),
			'best'     => __( 'For landlords who live nearby and enjoy the day to day.', 'pumpmedya-sites' ),
			'featured' => false,
			'includes' => array(
				__( 'Rental valuation and marketing photographs', 'pumpmedya-sites' ),
				__( 'Listed on the major portals and on our own site', 'pumpmedya-sites' ),
				__( 'Accompanied viewings seven days a week', 'pumpmedya-sites' ),
				__( 'Referencing, Right to Rent checks and affordability', 'pumpmedya-sites' ),
				__( 'Tenancy agreement drawn up and signed', 'pumpmedya-sites' ),
				__( 'Deposit registered with the DPS in your name', 'pumpmedya-sites' ),
			),
		),
		array(
			'id'       => 'rent-collection',
			'name'     => __( 'Rent collection', 'pumpmedya-sites' ),
			'headline' => __( 'We find the tenant and chase the rent.', 'pumpmedya-sites' ),
			'price'    => __( '8%', 'pumpmedya-sites' ),
			'unit'     => __( 'of rent collected, inc VAT', 'pumpmedya-sites' ),
			'setup'    => __( 'Set-up fee £240 inc VAT', 'pumpmedya-sites' ),
			'best'     => __( 'For landlords who handle repairs but want the money side covered.', 'pumpmedya-sites' ),
			'featured' => false,
			'includes' => array(
				__( 'Everything in Let only', 'pumpmedya-sites' ),
				__( 'Rent collected and paid to you within two working days', 'pumpmedya-sites' ),
				__( 'Arrears chased from day one with a written trail', 'pumpmedya-sites' ),
				__( 'Monthly statement and a year-end summary for your tax return', 'pumpmedya-sites' ),
				__( 'Annual rent review with local evidence', 'pumpmedya-sites' ),
				__( 'Rent guarantee available for £22 a month', 'pumpmedya-sites' ),
			),
		),
		array(
			'id'       => 'fully-managed',
			'name'     => __( 'Fully managed', 'pumpmedya-sites' ),
			'headline' => __( 'We run the tenancy from first viewing to final deposit.', 'pumpmedya-sites' ),
			'price'    => __( '12%', 'pumpmedya-sites' ),
			'unit'     => __( 'of rent collected, inc VAT', 'pumpmedya-sites' ),
			'setup'    => __( 'Set-up fee £240 inc VAT', 'pumpmedya-sites' ),
			'best'     => __( 'For landlords out of the area, or holding more than one property.', 'pumpmedya-sites' ),
			'featured' => true,
			'includes' => array(
				__( 'Everything in Rent collection', 'pumpmedya-sites' ),
				__( 'Named property manager, and a direct line for your tenant', 'pumpmedya-sites' ),
				__( 'Repairs triaged, quoted and instructed up to your agreed limit', 'pumpmedya-sites' ),
				__( 'Gas, electrical and alarm certificates booked before they expire', 'pumpmedya-sites' ),
				__( 'Inspections at three months, then every six, with photographs', 'pumpmedya-sites' ),
				__( 'Check-out, deposit negotiation and dispute handling', 'pumpmedya-sites' ),
			),
		),
	);
}

/**
 * Fee level cards.
 *
 * @param bool $full Services page version: every line, a valuation button and anchors.
 * @return string
 */
function pumppress_sites_lease_tier_cards( $full = false ) {
	$out = array();
	foreach ( pumppress_sites_lease_tiers() as $tier ) {
		$items = $full ? $tier['includes'] : array_slice( $tier['includes'], 0, 4 );

		$price = pumppress_sites_lease_box(
			pumppress_sites_join(
				array(
					pumppress_sites_lease_text( pumppress_sites_text( $tier['price'] ), array( 'px' => '38px', 'font' => 'display', 'weight' => '600', 'ls' => '-0.03em', 'lh' => '1' ) ),
					pumppress_sites_lease_text( pumppress_sites_text( $tier['unit'] ), array( 'color' => 'subtle', 'px' => '13px' ) ),
				)
			),
			array(
				'sides'   => array(
					'bottom' => array(
						'color' => 'line',
						'width' => '1px',
						'style' => 'solid',
					),
				),
				'padding' => array( 'bottom' => '12px' ),
				'gap'     => '8px',
				'layout'  => '{"type":"flex","flexWrap":"wrap","verticalAlignment":"bottom"}',
			)
		);

		$parts = array();
		if ( $tier['featured'] ) {
			$parts[] = pumppress_sites_lease_box( pumppress_sites_pill( __( 'Most chosen', 'pumpmedya-sites' ), 'accent', 'base' ), array( 'layout' => '{"type":"flex","flexWrap":"nowrap"}' ) );
		}
		$parts[] = pumppress_sites_lease_text( pumppress_sites_text( $tier['name'] ), array( 'level' => 3, 'color' => 'accent-deep', 'px' => '20px' ) );
		$parts[] = $price;
		$parts[] = pumppress_sites_lease_text( pumppress_sites_text( $tier['setup'] ), array( 'color' => 'subtle', 'px' => '13px', 'weight' => '700', 'ls' => '0.04em', 'tt' => 'uppercase' ) );
		$parts[] = pumppress_sites_lease_text( pumppress_sites_text( $tier['headline'] ), array( 'px' => '17px', 'font' => 'display', 'weight' => '600' ) );
		$parts[] = pumppress_sites_paragraph( pumppress_sites_text( $tier['best'] ), 'muted', 'small' );
		$parts[] = pumppress_sites_lease_ticks( $items, 'lease-ticks', 'muted', 'small' );
		$parts[] = pumppress_sites_buttons(
			array(
				$full
					? pumppress_sites_lease_button( __( 'Book a valuation', 'pumpmedya-sites' ), pumppress_sites_lease_url( 'contact' ), $tier['featured'] ? 'teal' : 'line' )
					: pumppress_sites_lease_button( __( 'What is included', 'pumpmedya-sites' ), pumppress_sites_lease_url( 'services' ) . '#' . $tier['id'], $tier['featured'] ? 'teal' : 'line' ),
			),
			'30'
		);

		$out[] = pumppress_sites_lease_box(
			implode( "\n\n", $parts ),
			array(
				'class'   => $tier['featured'] ? 'lease-tier lease-tier-featured' : 'lease-tier',
				'anchor'  => $full ? $tier['id'] : '',
				'bg'      => 'base',
				'border'  => array(
					'color' => $tier['featured'] ? 'accent' : 'line',
					'width' => '1px',
					'style' => 'solid',
				),
				'radius'  => '16px',
				'padding' => array(
					'top'    => '28px',
					'right'  => '26px',
					'bottom' => '30px',
					'left'   => '26px',
				),
				'gap'     => '12px',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '17rem', '50', '22px' );
}

/**
 * The comparison table of the three fee levels.
 *
 * @return string
 */
function pumppress_sites_lease_compare_table() {
	$yes  = __( 'Yes', 'pumpmedya-sites' );
	$no   = __( 'No', 'pumpmedya-sites' );
	$rows = array(
		array( __( 'Valuation, photographs and floor plan', 'pumpmedya-sites' ), $yes, $yes, $yes ),
		array( __( 'Portal advertising and accompanied viewings', 'pumpmedya-sites' ), $yes, $yes, $yes ),
		array( __( 'Referencing and Right to Rent checks', 'pumpmedya-sites' ), $yes, $yes, $yes ),
		array( __( 'Tenancy agreement and deposit registration', 'pumpmedya-sites' ), $yes, $yes, $yes ),
		array( __( 'Rent collected and arrears chased', 'pumpmedya-sites' ), $no, $yes, $yes ),
		array( __( 'Monthly statements and year-end summary', 'pumpmedya-sites' ), $no, $yes, $yes ),
		array( __( 'Named property manager', 'pumpmedya-sites' ), $no, $no, $yes ),
		array( __( 'Repairs instructed and invoices checked', 'pumpmedya-sites' ), $no, $no, $yes ),
		array( __( 'Certificates booked before expiry', 'pumpmedya-sites' ), $no, $no, $yes ),
		array( __( 'Inspections with photographs', 'pumpmedya-sites' ), $no, $no, $yes ),
		array( __( 'Check-out and deposit dispute handling', 'pumpmedya-sites' ), $no, __( 'Optional, £180', 'pumpmedya-sites' ), $yes ),
		array( __( 'Rent guarantee', 'pumpmedya-sites' ), __( 'Not available', 'pumpmedya-sites' ), __( '£22 a month', 'pumpmedya-sites' ), __( '£22 a month', 'pumpmedya-sites' ) ),
	);

	$head = '<tr><th scope="col">' . pumppress_sites_text( __( 'Included', 'pumpmedya-sites' ) ) . '</th>';
	foreach ( pumppress_sites_lease_tiers() as $tier ) {
		$head .= '<th class="has-text-align-center" data-align="center" scope="col">' . pumppress_sites_text( $tier['name'] ) . '</th>';
	}
	$head .= '</tr>';

	$body = '';
	foreach ( $rows as $row ) {
		$body .= '<tr><th scope="row">' . pumppress_sites_text( $row[0] ) . '</th>';
		for ( $i = 1; $i <= 3; $i++ ) {
			$body .= '<td class="has-text-align-center" data-align="center">' . pumppress_sites_text( $row[ $i ] ) . '</td>';
		}
		$body .= '</tr>';
	}

	return '<!-- wp:table {"hasFixedLayout":false,"className":"lease-compare"} -->' . "\n"
		. '<figure class="wp-block-table lease-compare"><table><thead>' . $head . '</thead><tbody>' . $body . '</tbody></table></figure>'
		. "\n<!-- /wp:table -->";
}

/**
 * Small grey note under a table or a list.
 *
 * @param string $text Text.
 * @return string
 */
function pumppress_sites_lease_note( $text ) {
	return pumppress_sites_lease_text( pumppress_sites_text( $text ), array( 'color' => 'subtle', 'size' => 'small', 'class' => 'lease-note' ) );
}

/**
 * Numbered steps in white cards.
 *
 * @param array<int, array{0: string, 1: string, 2: string}> $steps Number, title and text.
 * @return string
 */
function pumppress_sites_lease_steps( array $steps ) {
	$out = array();
	foreach ( $steps as $step ) {
		$out[] = pumppress_sites_lease_box(
			pumppress_sites_join(
				array(
					pumppress_sites_lease_text( pumppress_sites_text( $step[0] ), array( 'class' => 'lease-num', 'color' => 'contrast', 'font' => 'display', 'weight' => '600', 'px' => '16px' ) ),
					pumppress_sites_lease_text( pumppress_sites_text( $step[1] ), array( 'level' => 3, 'px' => '18px' ) ),
					pumppress_sites_paragraph( pumppress_sites_text( $step[2] ), 'muted', 'small' ),
				)
			),
			array(
				'bg'      => 'base',
				'border'  => array(
					'color' => 'line',
					'width' => '1px',
					'style' => 'solid',
				),
				'radius'  => '16px',
				'padding' => array(
					'top'    => '24px',
					'right'  => '22px',
					'bottom' => '26px',
					'left'   => '22px',
				),
				'gap'     => '8px',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 4, '13rem', '50', '20px' );
}

/**
 * The steps a landlord goes through.
 *
 * @return string
 */
function pumppress_sites_lease_landlord_steps() {
	return pumppress_sites_lease_steps(
		array(
			array( '01', __( 'Rental valuation', 'pumpmedya-sites' ), __( 'We visit, photograph, and give you a rent figure with three comparable lets from the last 60 days.', 'pumpmedya-sites' ) ),
			array( '02', __( 'Compliance check', 'pumpmedya-sites' ), __( 'We tell you what is missing before we advertise, and book whatever you ask us to book.', 'pumpmedya-sites' ) ),
			array( '03', __( 'Marketing and viewings', 'pumpmedya-sites' ), __( 'Live on the portals within 48 hours. Accompanied viewings, feedback the same evening.', 'pumpmedya-sites' ) ),
			array( '04', __( 'Move-in and beyond', 'pumpmedya-sites' ), __( 'Referencing, agreement, deposit, inventory. Then rent on time and repairs handled.', 'pumpmedya-sites' ) ),
		)
	);
}

/**
 * The steps a tenant goes through.
 *
 * @return string
 */
function pumppress_sites_lease_tenant_steps() {
	return pumppress_sites_lease_steps(
		array(
			array( '01', __( 'Book a viewing', 'pumpmedya-sites' ), __( 'Pick a slot online or call the office. We view seven days a week, including two evenings.', 'pumpmedya-sites' ) ),
			array( '02', __( 'Offer and holding deposit', 'pumpmedya-sites' ), __( 'Tell us your move-in date and any conditions. One week of rent takes the home off the market.', 'pumpmedya-sites' ) ),
			array( '03', __( 'Referencing', 'pumpmedya-sites' ), __( 'Employment, affordability, previous landlord and Right to Rent. Most references clear in three working days.', 'pumpmedya-sites' ) ),
			array( '04', __( 'Sign and move in', 'pumpmedya-sites' ), __( 'Agreement signed online, deposit protected, meters read, keys handed over at the property.', 'pumpmedya-sites' ) ),
		)
	);
}

/**
 * The tenant cost table.
 *
 * @return string
 */
function pumppress_sites_lease_tenant_fees() {
	$rows = array(
		array( __( 'Holding deposit', 'pumpmedya-sites' ), __( 'One week of rent', 'pumpmedya-sites' ), __( 'Takes the home off the market. Credited against your first month unless you withdraw or fail a Right to Rent check.', 'pumpmedya-sites' ) ),
		array( __( 'Security deposit', 'pumpmedya-sites' ), __( 'Five weeks of rent', 'pumpmedya-sites' ), __( 'Protected with the DPS within 30 days. Six weeks where the annual rent is £50,000 or more.', 'pumpmedya-sites' ) ),
		array( __( 'Application, referencing, inventory', 'pumpmedya-sites' ), __( '£0', 'pumpmedya-sites' ), __( 'Banned under the Tenant Fees Act 2019, and we would not charge for them anyway.', 'pumpmedya-sites' ) ),
		array( __( 'Late rent', 'pumpmedya-sites' ), __( '3% above base rate', 'pumpmedya-sites' ), __( 'Charged on rent more than 14 days late, on the amount outstanding, for the days it is late.', 'pumpmedya-sites' ) ),
		array( __( 'Lost key or security device', 'pumpmedya-sites' ), __( 'At cost', 'pumpmedya-sites' ), __( 'The invoice from the locksmith or the fob supplier, with a copy sent to you.', 'pumpmedya-sites' ) ),
		array( __( 'Change of tenant or early surrender', 'pumpmedya-sites' ), __( '£50 inc VAT', 'pumpmedya-sites' ), __( 'Only where you ask to vary the agreement. Early surrender is capped at the landlord loss.', 'pumpmedya-sites' ) ),
	);

	$body = '';
	foreach ( $rows as $row ) {
		$body .= '<tr><td>' . pumppress_sites_text( $row[0] ) . '</td><td>' . pumppress_sites_text( $row[1] ) . '</td><td>' . pumppress_sites_text( $row[2] ) . '</td></tr>';
	}

	return '<!-- wp:table {"hasFixedLayout":false,"className":"lease-fees"} -->' . "\n"
		. '<figure class="wp-block-table lease-fees"><table><thead><tr><th>' . pumppress_sites_text( __( 'Charge', 'pumpmedya-sites' ) ) . '</th><th>' . pumppress_sites_text( __( 'Amount', 'pumpmedya-sites' ) ) . '</th><th>' . pumppress_sites_text( __( 'When and why', 'pumpmedya-sites' ) ) . '</th></tr></thead>'
		. '<tbody>' . $body . '</tbody></table></figure>'
		. "\n<!-- /wp:table -->";
}

/**
 * Repair promises in four columns with a sand rule on top.
 *
 * @return string
 */
function pumppress_sites_lease_flow() {
	$items = array(
		array( __( '24/7', 'pumpmedya-sites' ), __( 'Reported any hour', 'pumpmedya-sites' ), __( 'Tenants report a repair from their phone with photographs. It reaches the property manager and the on-call log at the same moment.', 'pumpmedya-sites' ) ),
		array( __( 'Same day', 'pumpmedya-sites' ), __( 'Triaged the same working day', 'pumpmedya-sites' ), __( 'We decide whether it is an emergency, a repair or fair wear and tear, and tell the tenant what happens next.', 'pumpmedya-sites' ) ),
		array( __( '4 hours', 'pumpmedya-sites' ), __( 'Contractor booked', 'pumpmedya-sites' ), __( 'Emergencies attended within four hours. Everything else booked within three working days, from 24 approved local trades.', 'pumpmedya-sites' ) ),
		array( __( 'Itemised', 'pumpmedya-sites' ), __( 'You see the invoice', 'pumpmedya-sites' ), __( 'Every job is quoted against your agreed limit, and the contractor invoice is attached to your monthly statement.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $items as $item ) {
		$out[] = pumppress_sites_lease_box(
			pumppress_sites_join(
				array(
					pumppress_sites_lease_text( pumppress_sites_text( $item[0] ), array( 'color' => 'accent-deep', 'px' => '13px', 'font' => 'display', 'weight' => '600', 'ls' => '0.12em', 'tt' => 'uppercase' ) ),
					pumppress_sites_lease_text( pumppress_sites_text( $item[1] ), array( 'level' => 3, 'px' => '19px' ) ),
					pumppress_sites_paragraph( pumppress_sites_text( $item[2] ), 'muted', 'small' ),
				)
			),
			array(
				'sides'   => array(
					'top' => array(
						'color' => 'sand',
						'width' => '3px',
						'style' => 'solid',
					),
				),
				'padding' => array( 'top' => '18px' ),
				'gap'     => '8px',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 4, '13rem', '50', '20px' );
}

/**
 * The compliance checklist: eight duties, each with its renewal interval.
 *
 * @return string
 */
function pumppress_sites_lease_compliance() {
	$items = array(
		array( __( 'EPC rated E or above', 'pumpmedya-sites' ), __( 'Every 10 years', 'pumpmedya-sites' ), __( 'Valid for ten years. A home rated F or G cannot be let without an exemption on the register.', 'pumpmedya-sites' ) ),
		array( __( 'Gas safety record', 'pumpmedya-sites' ), __( 'Every 12 months', 'pumpmedya-sites' ), __( 'Every gas appliance and flue checked by a Gas Safe engineer, copy given to the tenant within 28 days.', 'pumpmedya-sites' ) ),
		array( __( 'Electrical installation condition report', 'pumpmedya-sites' ), __( 'Every 5 years', 'pumpmedya-sites' ), __( 'A satisfactory EICR, with any C1 or C2 faults put right within 28 days.', 'pumpmedya-sites' ) ),
		array( __( 'Smoke and carbon monoxide alarms', 'pumpmedya-sites' ), __( 'Tested each tenancy', 'pumpmedya-sites' ), __( 'A smoke alarm on every storey, a CO alarm in every room with a fixed combustion appliance, all tested on move-in day.', 'pumpmedya-sites' ) ),
		array( __( 'Deposit protected within 30 days', 'pumpmedya-sites' ), __( 'Each tenancy', 'pumpmedya-sites' ), __( 'Held with the DPS and prescribed information served, or you lose the right to serve a section 21 notice.', 'pumpmedya-sites' ) ),
		array( __( 'Right to Rent checks', 'pumpmedya-sites' ), __( 'Each tenancy', 'pumpmedya-sites' ), __( 'Identity and status checked for every adult occupier before the tenancy starts, with follow-up dates diarised.', 'pumpmedya-sites' ) ),
		array( __( 'How to Rent guide served', 'pumpmedya-sites' ), __( 'Each tenancy and renewal', 'pumpmedya-sites' ), __( 'The current edition, sent in the format the tenant agreed to, and evidenced.', 'pumpmedya-sites' ) ),
		array( __( 'Legionella risk assessment', 'pumpmedya-sites' ), __( 'Reviewed every 2 years', 'pumpmedya-sites' ), __( 'A written assessment of the water system, reviewed when the system or the tenancy changes.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $items as $item ) {
		$out[] = pumppress_sites_lease_box(
			pumppress_sites_join(
				array(
					pumppress_sites_lease_text( pumppress_sites_text( $item[0] ), array( 'px' => '16px', 'font' => 'display', 'weight' => '600' ) ),
					pumppress_sites_lease_box( pumppress_sites_pill( $item[1], 'base', 'accent-deep' ), array( 'layout' => '{"type":"flex","flexWrap":"nowrap"}' ) ),
					pumppress_sites_paragraph( pumppress_sites_text( $item[2] ), 'muted', 'small' ),
				)
			),
			array(
				'bg'      => 'surface',
				'border'  => array(
					'color' => 'line',
					'width' => '1px',
					'style' => 'solid',
				),
				'radius'  => '10px',
				'padding' => array(
					'top'    => '15px',
					'right'  => '16px',
					'bottom' => '15px',
					'left'   => '16px',
				),
				'gap'     => '6px',
			)
		);
	}

	$head = pumppress_sites_lease_box(
		pumppress_sites_intro( __( 'Before you advertise', 'pumpmedya-sites' ), __( 'Eight things a Plymouth landlord must hold.', 'pumpmedya-sites' ) ),
		array( 'gap' => '0' )
	);

	$verdict = pumppress_sites_lease_box(
		pumppress_sites_lease_text( pumppress_sites_text( __( 'On fully managed we book these for you and diarise the renewals.', 'pumpmedya-sites' ) ), array( 'size' => 'small' ) ),
		array(
			'bg'         => 'contrast',
			'color'      => 'on-ink',
			'radius'     => '10px',
			'padding'    => array(
				'top'    => '16px',
				'right'  => '18px',
				'bottom' => '16px',
				'left'   => '18px',
			),
			'margin_top' => '20px',
		)
	);

	return pumppress_sites_lease_box(
		$head . "\n\n" . pumppress_sites_grid( implode( "\n\n", $out ), 2, '20rem', '50', '12px' ) . "\n\n" . $verdict,
		array(
			'class'   => 'lease-check',
			'bg'      => 'base',
			'border'  => array(
				'color' => 'line',
				'width' => '1px',
				'style' => 'solid',
			),
			'radius'  => '16px',
			'padding' => array(
				'top'    => '30px',
				'right'  => '30px',
				'bottom' => '30px',
				'left'   => '30px',
			),
		)
	);
}

/**
 * The homes to let.
 *
 * @return array<int, array<string, mixed>>
 */
function pumppress_sites_lease_homes() {
	$new    = __( 'New', 'pumpmedya-sites' );
	$agreed = __( 'Let agreed', 'pumpmedya-sites' );
	$fur    = __( 'Furnished', 'pumpmedya-sites' );
	$unf    = __( 'Unfurnished', 'pumpmedya-sites' );
	$part   = __( 'Part furnished', 'pumpmedya-sites' );

	return array(
		array(
			'street'     => __( 'Durnford Street', 'pumpmedya-sites' ),
			'area'       => __( 'Stonehouse', 'pumpmedya-sites' ),
			'postcode'   => 'PL1',
			'type'       => __( 'Apartment', 'pumpmedya-sites' ),
			'rent'       => '1,150',
			'beds'       => '2',
			'baths'      => '1',
			'furnished'  => $fur,
			'available'  => __( '12 September', 'pumpmedya-sites' ),
			'epc'        => 'C',
			'status'     => $new,
			'featured'   => true,
			'highlights' => array( __( 'Georgian terrace', 'pumpmedya-sites' ), __( 'Residents parking permit', 'pumpmedya-sites' ), __( 'Two minutes from Royal William Yard', 'pumpmedya-sites' ) ),
			'img'        => 'home-terrace.svg',
		),
		array(
			'street'     => __( 'Hoe Road', 'pumpmedya-sites' ),
			'area'       => __( 'The Hoe', 'pumpmedya-sites' ),
			'postcode'   => 'PL1',
			'type'       => __( 'Flat', 'pumpmedya-sites' ),
			'rent'       => '1,395',
			'beds'       => '2',
			'baths'      => '2',
			'furnished'  => $part,
			'available'  => __( '1 October', 'pumpmedya-sites' ),
			'epc'        => 'B',
			'status'     => $new,
			'featured'   => true,
			'highlights' => array( __( 'Sound views from the lounge', 'pumpmedya-sites' ), __( 'Lift access', 'pumpmedya-sites' ), __( 'Allocated parking space', 'pumpmedya-sites' ) ),
			'img'        => 'home-flat.svg',
		),
		array(
			'street'     => __( 'Alexandra Road', 'pumpmedya-sites' ),
			'area'       => __( 'Mutley', 'pumpmedya-sites' ),
			'postcode'   => 'PL4',
			'type'       => __( 'Terrace', 'pumpmedya-sites' ),
			'rent'       => '1,250',
			'beds'       => '3',
			'baths'      => '1',
			'furnished'  => $unf,
			'available'  => __( '26 September', 'pumpmedya-sites' ),
			'epc'        => 'D',
			'status'     => '',
			'featured'   => true,
			'highlights' => array( __( 'Walk to the university', 'pumpmedya-sites' ), __( 'Enclosed rear courtyard', 'pumpmedya-sites' ), __( 'Gas central heating, new boiler', 'pumpmedya-sites' ) ),
			'img'        => 'home-terrace.svg',
		),
		array(
			'street'     => __( 'Weston Park Road', 'pumpmedya-sites' ),
			'area'       => __( 'Peverell', 'pumpmedya-sites' ),
			'postcode'   => 'PL3',
			'type'       => __( 'House', 'pumpmedya-sites' ),
			'rent'       => '1,450',
			'beds'       => '3',
			'baths'      => '2',
			'furnished'  => $unf,
			'available'  => __( '14 September', 'pumpmedya-sites' ),
			'epc'        => 'C',
			'status'     => '',
			'featured'   => true,
			'highlights' => array( __( 'Off-street parking for two', 'pumpmedya-sites' ), __( 'South-facing garden', 'pumpmedya-sites' ), __( 'Two primary schools within half a mile', 'pumpmedya-sites' ) ),
			'img'        => 'home-house.svg',
		),
		array(
			'street'     => __( 'Radford Park Road', 'pumpmedya-sites' ),
			'area'       => __( 'Plymstock', 'pumpmedya-sites' ),
			'postcode'   => 'PL9',
			'type'       => __( 'Bungalow', 'pumpmedya-sites' ),
			'rent'       => '1,195',
			'beds'       => '2',
			'baths'      => '1',
			'furnished'  => $unf,
			'available'  => __( '3 October', 'pumpmedya-sites' ),
			'epc'        => 'C',
			'status'     => '',
			'featured'   => false,
			'highlights' => array( __( 'Level access throughout', 'pumpmedya-sites' ), __( 'Garage and driveway', 'pumpmedya-sites' ), __( 'Bus to the city in 18 minutes', 'pumpmedya-sites' ) ),
			'img'        => 'home-bungalow.svg',
		),
		array(
			'street'     => __( 'Mannamead Road', 'pumpmedya-sites' ),
			'area'       => __( 'Mannamead', 'pumpmedya-sites' ),
			'postcode'   => 'PL3',
			'type'       => __( 'House', 'pumpmedya-sites' ),
			'rent'       => '1,750',
			'beds'       => '4',
			'baths'      => '2',
			'furnished'  => $unf,
			'available'  => __( '20 October', 'pumpmedya-sites' ),
			'epc'        => 'D',
			'status'     => '',
			'featured'   => false,
			'highlights' => array( __( 'Victorian villa with original features', 'pumpmedya-sites' ), __( 'Study and utility room', 'pumpmedya-sites' ), __( 'Long rear garden', 'pumpmedya-sites' ) ),
			'img'        => 'home-villa.svg',
		),
		array(
			'street'     => __( 'Clarence Place', 'pumpmedya-sites' ),
			'area'       => __( 'Devonport', 'pumpmedya-sites' ),
			'postcode'   => 'PL1',
			'type'       => __( 'Flat', 'pumpmedya-sites' ),
			'rent'       => '850',
			'beds'       => '1',
			'baths'      => '1',
			'furnished'  => $fur,
			'available'  => __( 'Now', 'pumpmedya-sites' ),
			'epc'        => 'C',
			'status'     => $agreed,
			'featured'   => false,
			'highlights' => array( __( 'Ground floor', 'pumpmedya-sites' ), __( 'Smart meter fitted', 'pumpmedya-sites' ), __( 'Ten minutes to the dockyard gate', 'pumpmedya-sites' ) ),
			'img'        => 'home-flat.svg',
		),
		array(
			'street'     => __( 'Royal William Yard', 'pumpmedya-sites' ),
			'area'       => __( 'Royal William Yard', 'pumpmedya-sites' ),
			'postcode'   => 'PL1',
			'type'       => __( 'Apartment', 'pumpmedya-sites' ),
			'rent'       => '1,650',
			'beds'       => '2',
			'baths'      => '2',
			'furnished'  => $fur,
			'available'  => __( '8 November', 'pumpmedya-sites' ),
			'epc'        => 'B',
			'status'     => '',
			'featured'   => false,
			'highlights' => array( __( 'Waterside development', 'pumpmedya-sites' ), __( 'Concierge and secure entry', 'pumpmedya-sites' ), __( 'Restaurants on the doorstep', 'pumpmedya-sites' ) ),
			'img'        => 'home-waterside.svg',
		),
		array(
			'street'     => __( 'Tavistock Road', 'pumpmedya-sites' ),
			'area'       => __( 'Crownhill', 'pumpmedya-sites' ),
			'postcode'   => 'PL6',
			'type'       => __( 'Flat', 'pumpmedya-sites' ),
			'rent'       => '1,050',
			'beds'       => '2',
			'baths'      => '1',
			'furnished'  => $unf,
			'available'  => __( '30 September', 'pumpmedya-sites' ),
			'epc'        => 'C',
			'status'     => '',
			'featured'   => false,
			'highlights' => array( __( 'Allocated parking', 'pumpmedya-sites' ), __( 'Communal gardens', 'pumpmedya-sites' ), __( 'Derriford hospital in nine minutes', 'pumpmedya-sites' ) ),
			'img'        => 'home-flat.svg',
		),
		array(
			'street'     => __( 'Lipson Road', 'pumpmedya-sites' ),
			'area'       => __( 'Mount Gould', 'pumpmedya-sites' ),
			'postcode'   => 'PL4',
			'type'       => __( 'Terrace', 'pumpmedya-sites' ),
			'rent'       => '1,325',
			'beds'       => '3',
			'baths'      => '1',
			'furnished'  => $part,
			'available'  => __( '17 October', 'pumpmedya-sites' ),
			'epc'        => 'D',
			'status'     => '',
			'featured'   => false,
			'highlights' => array( __( 'Bay-fronted living room', 'pumpmedya-sites' ), __( 'Cellar storage', 'pumpmedya-sites' ), __( 'Freedom Fields park at the end of the road', 'pumpmedya-sites' ) ),
			'img'        => 'home-terrace.svg',
		),
		array(
			'street'     => __( 'Beaumont Road', 'pumpmedya-sites' ),
			'area'       => __( 'Mutley', 'pumpmedya-sites' ),
			'postcode'   => 'PL4',
			'type'       => __( 'Apartment', 'pumpmedya-sites' ),
			'rent'       => '995',
			'beds'       => '1',
			'baths'      => '1',
			'furnished'  => $fur,
			'available'  => __( 'Now', 'pumpmedya-sites' ),
			'epc'        => 'B',
			'status'     => $new,
			'featured'   => false,
			'highlights' => array( __( 'Converted chapel', 'pumpmedya-sites' ), __( 'High ceilings and tall windows', 'pumpmedya-sites' ), __( 'Permit parking zone, no allocated space', 'pumpmedya-sites' ) ),
			'img'        => 'home-villa.svg',
		),
		array(
			'street'     => __( 'Fort Austin Avenue', 'pumpmedya-sites' ),
			'area'       => __( 'Crownhill', 'pumpmedya-sites' ),
			'postcode'   => 'PL6',
			'type'       => __( 'House', 'pumpmedya-sites' ),
			'rent'       => '1,550',
			'beds'       => '4',
			'baths'      => '2',
			'furnished'  => $unf,
			'available'  => __( '5 November', 'pumpmedya-sites' ),
			'epc'        => 'C',
			'status'     => $agreed,
			'featured'   => false,
			'highlights' => array( __( 'Garage and driveway', 'pumpmedya-sites' ), __( 'Two reception rooms', 'pumpmedya-sites' ), __( 'Corner plot with side access', 'pumpmedya-sites' ) ),
			'img'        => 'home-house.svg',
		),
	);
}

/**
 * One home card.
 *
 * @param array<string, mixed> $home Home.
 * @return string
 */
function pumppress_sites_lease_home_card( array $home ) {
	$tags = array();
	if ( $home['status'] ) {
		$new    = __( 'New', 'pumpmedya-sites' ) === $home['status'];
		$tags[] = pumppress_sites_pill( $home['status'], $new ? 'accent' : 'contrast', 'base' );
	}
	/* translators: %s: EPC rating letter. */
	$tags[] = pumppress_sites_pill( sprintf( __( 'EPC %s', 'pumpmedya-sites' ), $home['epc'] ), 'surface', 'contrast' );

	$title = pumppress_sites_lease_box(
		pumppress_sites_join(
			array(
				pumppress_sites_lease_text( pumppress_sites_text( $home['street'] ), array( 'level' => 3, 'px' => '21px' ) ),
				pumppress_sites_lease_text( pumppress_sites_text( $home['area'] . ', ' . $home['postcode'] . ' · ' . $home['type'] ), array( 'color' => 'subtle', 'px' => '14px' ) ),
			)
		),
		array( 'gap' => '3px' )
	);

	$rent = pumppress_sites_lease_text(
		pumppress_sites_text( '£' . $home['rent'] ) . ' <mark style="background-color:transparent" class="has-inline-color has-subtle-color">' . pumppress_sites_text( __( 'pcm', 'pumpmedya-sites' ) ) . '</mark>',
		array( 'class' => 'lease-rent', 'color' => 'accent-deep', 'px' => '24px', 'font' => 'display', 'weight' => '600', 'ls' => '-0.02em' )
	);

	$specs = array();
	foreach (
		array(
			array( __( 'Beds', 'pumpmedya-sites' ), $home['beds'] ),
			array( __( 'Baths', 'pumpmedya-sites' ), $home['baths'] ),
			array( __( 'Furnishing', 'pumpmedya-sites' ), $home['furnished'] ),
			array( __( 'Available', 'pumpmedya-sites' ), $home['available'] ),
		) as $spec
	) {
		$specs[] = pumppress_sites_lease_box(
			pumppress_sites_join(
				array(
					pumppress_sites_lease_text( pumppress_sites_text( $spec[0] ), array( 'color' => 'subtle', 'px' => '11px', 'weight' => '700', 'ls' => '0.1em', 'tt' => 'uppercase' ) ),
					pumppress_sites_lease_text( pumppress_sites_text( $spec[1] ), array( 'px' => '15px', 'font' => 'display', 'weight' => '600' ) ),
				)
			),
			array( 'gap' => '0' )
		);
	}

	$specs_box = pumppress_sites_lease_box(
		pumppress_sites_grid( implode( "\n\n", $specs ), 2, '6rem', '', '10px' ),
		array(
			'sides'   => array(
				'top'    => array(
					'color' => 'line',
					'width' => '1px',
					'style' => 'solid',
				),
				'bottom' => array(
					'color' => 'line',
					'width' => '1px',
					'style' => 'solid',
				),
			),
			'padding' => array(
				'top'    => '14px',
				'bottom' => '14px',
			),
		)
	);

	$body = pumppress_sites_join(
		array(
			pumppress_sites_lease_box( implode( "\n\n", $tags ), array( 'gap' => '8px', 'layout' => '{"type":"flex","flexWrap":"wrap"}' ) ),
			pumppress_sites_lease_box( $title . "\n\n" . $rent, array( 'gap' => '14px', 'layout' => '{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}' ) ),
			$specs_box,
			pumppress_sites_lease_ticks( $home['highlights'], 'lease-dots', 'muted', 'small' ),
			pumppress_sites_buttons( array( pumppress_sites_lease_button( __( 'Book a viewing', 'pumpmedya-sites' ), pumppress_sites_lease_url( 'contact' ), 'line' ) ), '0' ),
		)
	);

	return pumppress_sites_lease_box(
		pumppress_sites_lease_image( $home['img'], $home['street'] . ', ' . $home['area'], '3/2', '16px 16px 0 0' ) . "\n\n"
		. pumppress_sites_lease_box(
			$body,
			array(
				'padding' => array(
					'top'    => '18px',
					'right'  => '20px',
					'bottom' => '22px',
					'left'   => '20px',
				),
				'gap'     => '14px',
			)
		),
		array(
			'class'  => 'lease-home',
			'bg'     => 'base',
			'border' => array(
				'color' => 'line',
				'width' => '1px',
				'style' => 'solid',
			),
			'radius' => '16px',
			'gap'    => '0',
		)
	);
}

/**
 * Home cards in a grid.
 *
 * @param bool $featured_only Only the featured homes (home page).
 * @return string
 */
function pumppress_sites_lease_home_cards( $featured_only = false ) {
	$out = array();
	foreach ( pumppress_sites_lease_homes() as $home ) {
		if ( $featured_only ) {
			if ( ! $home['featured'] || count( $out ) >= 3 ) {
				continue;
			}
		} elseif ( __( 'Let agreed', 'pumpmedya-sites' ) === $home['status'] ) {
			// The live page hides homes that are let agreed until the visitor asks for them.
			continue;
		}
		$out[] = pumppress_sites_lease_home_card( $home );
	}

	// Columns that fill every row: 3 featured homes in 3, the 10 homes to let in 5.
	$count   = count( $out );
	$columns = 0 === $count % 3 ? 3 : ( 0 === $count % 4 ? 4 : ( 0 === $count % 5 ? 5 : 2 ) );
	return pumppress_sites_grid( implode( "\n\n", $out ), $columns, 5 === $columns ? '13rem' : '18rem', '50', '24px' );
}

/**
 * The audience card of the hero: landlord rent guide and tenant home search as two panels.
 *
 * @return string
 */
function pumppress_sites_lease_audience() {
	$landlord = pumppress_sites_join(
		array(
			pumppress_sites_lease_text( pumppress_sites_text( __( 'What will it let for?', 'pumpmedya-sites' ) ), array( 'level' => 2, 'px' => '26px' ) ),
			pumppress_sites_paragraph( pumppress_sites_text( __( 'A guide range from lets agreed in your postcode over the last 60 days. Nadia confirms it in person.', 'pumpmedya-sites' ) ), 'muted', 'small' ),
			pumppress_sites_buttons( array( pumppress_sites_lease_button( __( 'Book a valuation', 'pumpmedya-sites' ), pumppress_sites_lease_url( 'contact' ), 'ink' ) ), '30' ),
		)
	);

	$tenant = pumppress_sites_join(
		array(
			pumppress_sites_lease_text( pumppress_sites_text( __( 'Find your next home.', 'pumpmedya-sites' ) ), array( 'level' => 2, 'px' => '26px' ) ),
			pumppress_sites_paragraph( pumppress_sites_text( __( 'Every home on this site is available today. Nothing is listed to bait a phone call.', 'pumpmedya-sites' ) ), 'muted', 'small' ),
			pumppress_sites_buttons( array( pumppress_sites_lease_button( __( 'See 8 homes', 'pumpmedya-sites' ), pumppress_sites_lease_url( 'to-let' ) ) ), '30' ),
			pumppress_sites_lease_text( pumppress_sites_text( __( 'Viewings seven days a week, including Tuesday and Thursday evenings.', 'pumpmedya-sites' ) ), array( 'color' => 'subtle', 'px' => '13px' ) ),
		)
	);

	return pumppress_sites_lease_box(
		pumppress_sites_lease_details( __( 'I am a landlord', 'pumpmedya-sites' ), $landlord, true, 'lease-tab', 'lease-audience' ) . "\n\n"
		. pumppress_sites_lease_details( __( 'I am renting', 'pumpmedya-sites' ), $tenant, false, 'lease-tab', 'lease-audience' ),
		array(
			'class'  => 'lease-switch',
			'bg'     => 'base',
			'border' => array(
				'color' => 'line',
				'width' => '1px',
				'style' => 'solid',
			),
			'radius' => '16px',
			'gap'    => '0',
		)
	);
}

/**
 * Hero of the home page.
 *
 * @return string
 */
function pumppress_sites_lease_hero() {
	$cta = pumppress_sites_buttons(
		array(
			pumppress_sites_lease_button( __( 'Landlord fees', 'pumpmedya-sites' ), pumppress_sites_lease_url( 'services' ) . '#fees' ),
			pumppress_sites_lease_button( __( 'Homes to let', 'pumpmedya-sites' ), pumppress_sites_lease_url( 'to-let' ), 'line' ),
		),
		'40'
	);

	$trust = array();
	foreach ( array( __( '4.8 from 268 reviews', 'pumpmedya-sites' ), __( '412 managed homes', 'pumpmedya-sites' ), __( 'Client Money Protection', 'pumpmedya-sites' ) ) as $label ) {
		$trust[] = pumppress_sites_lease_box(
			pumppress_sites_lease_text( pumppress_sites_text( $label ), array( 'color' => 'accent-deep', 'px' => '12px', 'weight' => '700', 'ls' => '0.04em' ) ),
			array(
				'bg'      => 'tint',
				'border'  => array(
					'color' => 'line',
					'width' => '1px',
					'style' => 'solid',
				),
				'radius'  => '999px',
				'padding' => array(
					'top'    => '6px',
					'right'  => '12px',
					'bottom' => '6px',
					'left'   => '12px',
				),
			)
		);
	}

	$h1 = pumppress_sites_lease_text(
		pumppress_sites_text( __( 'Rent that arrives on time, and a home that gets', 'pumpmedya-sites' ) ) . ' <em>' . pumppress_sites_text( __( 'looked after', 'pumpmedya-sites' ) ) . '</em>.',
		array( 'level' => 1 )
	);

	$left = pumppress_sites_join(
		array(
			pumppress_sites_eyebrow( __( 'Plymouth PL1 to PL9 · Propertymark ARLA', 'pumpmedya-sites' ), 'accent-deep' ),
			$h1,
			pumppress_sites_lead( __( 'Harbourside has let and managed homes from one office on Durnford Street since 2009. Landlords get published fees and a named manager. Tenants get repairs answered by a person, not a portal.', 'pumpmedya-sites' ) ),
			$cta,
			pumppress_sites_lease_box( implode( "\n\n", $trust ), array( 'margin_top' => 'var:preset|spacing|40', 'gap' => '10px', 'layout' => '{"type":"flex","flexWrap":"wrap"}' ) ),
		)
	);

	$right = pumppress_sites_lease_box(
		pumppress_sites_lease_image( 'hero.svg', __( 'A managed home on a tree-lined Plymouth street', 'pumpmedya-sites' ), '5/2', '16px' ) . "\n\n" . pumppress_sites_lease_audience(),
		array( 'gap' => '16px' )
	);

	return pumppress_sites_lease_box(
		pumppress_sites_columns( $left, $right, '52%' ),
		array(
			'align'   => 'full',
			'class'   => 'lease-hero',
			'padding' => array(
				'top'    => '44px',
				'bottom' => '64px',
			),
			'layout'  => '{"type":"constrained"}',
		)
	);
}

/**
 * The two audiences: owners and people looking for a home.
 *
 * @return string
 */
function pumppress_sites_lease_audiences() {
	$cards = array(
		array(
			'bg'     => 'sand-soft',
			'border' => 'sand',
			'title'  => __( 'If you own the property', 'pumpmedya-sites' ),
			'text'   => __( 'Three levels of service, all priced on this site, all cancellable on one month of notice.', 'pumpmedya-sites' ),
			'items'  => array(
				__( 'Rent paid to you within two working days of clearing', 'pumpmedya-sites' ),
				__( 'Certificates booked before they expire, not after', 'pumpmedya-sites' ),
				__( 'Repairs quoted against a limit you set, invoices at cost', 'pumpmedya-sites' ),
				__( 'Inspections with photographs at three months, then every six', 'pumpmedya-sites' ),
			),
			'button' => pumppress_sites_lease_button( __( 'See the three fee levels', 'pumpmedya-sites' ), pumppress_sites_lease_url( 'services' ) . '#fees' ),
		),
		array(
			'bg'     => 'surface',
			'border' => 'line',
			'title'  => __( 'If you are looking for a home', 'pumpmedya-sites' ),
			'text'   => __( 'Everything we advertise is available. Nothing is listed to collect enquiries for a property that has gone.', 'pumpmedya-sites' ),
			'items'  => array(
				__( 'No application, referencing or inventory fees, ever', 'pumpmedya-sites' ),
				__( 'Viewings seven days a week, two evenings included', 'pumpmedya-sites' ),
				__( 'Deposit protected with the DPS inside 30 days', 'pumpmedya-sites' ),
				__( 'Repairs logged from your phone and triaged the same day', 'pumpmedya-sites' ),
			),
			'button' => pumppress_sites_lease_button( __( 'Browse homes to let', 'pumpmedya-sites' ), pumppress_sites_lease_url( 'to-let' ), 'ink' ),
		),
	);

	$out = array();
	foreach ( $cards as $card ) {
		$out[] = pumppress_sites_lease_box(
			pumppress_sites_join(
				array(
					pumppress_sites_lease_text( pumppress_sites_text( $card['title'] ), array( 'level' => 3 ) ),
					pumppress_sites_paragraph( pumppress_sites_text( $card['text'] ), 'muted', '' ),
					pumppress_sites_lease_ticks( $card['items'], 'lease-ticks lease-ticks-teal', 'muted', 'small' ),
					pumppress_sites_buttons( array( $card['button'] ), '30' ),
				)
			),
			array(
				'class'   => 'lease-aud',
				'bg'      => $card['bg'],
				'border'  => array(
					'color' => $card['border'],
					'width' => '1px',
					'style' => 'solid',
				),
				'radius'  => '16px',
				'padding' => array(
					'top'    => '30px',
					'right'  => '30px',
					'bottom' => '32px',
					'left'   => '30px',
				),
				'gap'     => '14px',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 2, '20rem', '50', '24px' );
}

/**
 * Reviews.
 *
 * @return string
 */
function pumppress_sites_lease_reviews() {
	$reviews = array(
		array( __( 'Christine H.', 'pumpmedya-sites' ), __( 'Landlord, four properties in PL4', 'pumpmedya-sites' ), __( 'I moved three flats across from a corporate agent in 2021 and added a fourth last year. Statements arrive on the second working day and I have never had to ask twice about a certificate.', 'pumpmedya-sites' ) ),
		array( __( 'Marek D.', 'pumpmedya-sites' ), __( 'Tenant, Stonehouse', 'pumpmedya-sites' ), __( 'The boiler failed on a Sunday in February. I sent photographs at eight in the morning and an engineer was in the flat before two. That is the whole review.', 'pumpmedya-sites' ) ),
		array( __( 'Rob and Ali T.', 'pumpmedya-sites' ), __( 'Landlords, Peverell', 'pumpmedya-sites' ), __( 'We live in Bristol now, so fully managed was the only sensible option. Sasha has met our tenants more often than we have, and the house comes back inspected with pictures.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $reviews as $review ) {
		$out[] = pumppress_sites_lease_box(
			pumppress_sites_join(
				array(
					pumppress_sites_paragraph( pumppress_sites_text( $review[2] ), 'contrast', '' ),
					pumppress_sites_lease_box(
						pumppress_sites_join(
							array(
								pumppress_sites_lease_text( pumppress_sites_text( $review[0] ), array( 'px' => '13px', 'font' => 'display', 'weight' => '600' ) ),
								pumppress_sites_lease_text( pumppress_sites_text( $review[1] ), array( 'color' => 'subtle', 'px' => '13px' ) ),
							)
						),
						array( 'margin_top' => '16px', 'gap' => '0' )
					),
				)
			),
			array(
				'class'   => 'lease-review',
				'bg'      => 'base',
				'border'  => array(
					'color' => 'line',
					'width' => '1px',
					'style' => 'solid',
				),
				'radius'  => '16px',
				'padding' => array(
					'top'    => '26px',
					'right'  => '26px',
					'bottom' => '26px',
					'left'   => '26px',
				),
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '18rem', '50', '22px' );
}

/**
 * Questions people ask every week.
 *
 * @return string
 */
function pumppress_sites_lease_faqs() {
	$faqs = array(
		array( __( 'How quickly can you let my property?', 'pumpmedya-sites' ), __( 'Our average across the last twelve months is 16 days from photographs to signed agreement. A well-priced two bed in PL1 or PL4 usually goes faster than that. If we are still marketing after 21 days we come back to you with evidence and a revised figure, not excuses.', 'pumpmedya-sites' ) ),
		array( __( 'What happens if the tenant stops paying?', 'pumpmedya-sites' ), __( 'On rent collection and fully managed we contact the tenant the day a payment is missed and write to them on day five. You hear from us before you notice the gap. Rent guarantee costs £22 a month and covers up to £2,500 of rent a month plus legal costs.', 'pumpmedya-sites' ) ),
		array( __( 'Can I use my own contractors?', 'pumpmedya-sites' ), __( 'Yes. Give us the names and we will use them for anything that is not an out-of-hours emergency, provided they hold public liability cover and, for gas work, a Gas Safe registration we can verify.', 'pumpmedya-sites' ) ),
		array( __( 'Do you take a commission on repairs?', 'pumpmedya-sites' ), __( 'No. Contractor invoices are passed to you at cost and attached to your statement. We agree a spending limit with you, normally £250, and ring you above it.', 'pumpmedya-sites' ) ),
		array( __( 'How much deposit can you ask a tenant for?', 'pumpmedya-sites' ), __( 'Five weeks of rent where the annual rent is below £50,000, six weeks above it. It is protected with the DPS within 30 days and the prescribed information is served the same week.', 'pumpmedya-sites' ) ),
		array( __( 'I am a tenant and something has broken. What do I do?', 'pumpmedya-sites' ), __( 'Report it through the repairs form on the contact page, or call 01752 306 489. If there is a gas smell, a flood, or no heating in winter, call rather than write and it is treated as an emergency.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $faqs as $faq ) {
		$out[] = pumppress_sites_lease_details( $faq[0], pumppress_sites_paragraph( pumppress_sites_text( $faq[1] ), 'muted', 'small' ), false, 'lease-faq' );
	}

	return pumppress_sites_lease_box( implode( "\n\n", $out ), array( 'margin_top' => 'var:preset|spacing|50', 'gap' => '12px' ) );
}

/**
 * The team cards.
 *
 * @return string
 */
function pumppress_sites_lease_team() {
	$team = array(
		array( 'team-nadia.svg', __( 'Nadia Okoro', 'pumpmedya-sites' ), __( 'Director', 'pumpmedya-sites' ), __( 'Opened the Durnford Street office in 2009 and still takes the harder valuations herself. Propertymark Level 4.', 'pumpmedya-sites' ) ),
		array( 'team-gareth.svg', __( 'Gareth Pyle', 'pumpmedya-sites' ), __( 'Lettings manager', 'pumpmedya-sites' ), __( 'Runs viewings, offers and referencing. Fifteen years letting across PL1 to PL9, and he knows which streets flood.', 'pumpmedya-sites' ) ),
		array( 'team-sasha.svg', __( 'Sasha Trelawny', 'pumpmedya-sites' ), __( 'Head of property management', 'pumpmedya-sites' ), __( 'Your named manager on fully managed. Holds the compliance calendar for all 412 homes.', 'pumpmedya-sites' ) ),
		array( 'team-owen.svg', __( 'Owen Prideaux', 'pumpmedya-sites' ), __( 'Maintenance coordinator', 'pumpmedya-sites' ), __( 'Triages every repair, books the trades, and checks the invoice before it reaches your statement.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $team as $person ) {
		$text = pumppress_sites_lease_box(
			pumppress_sites_join(
				array(
					pumppress_sites_lease_text( pumppress_sites_text( $person[1] ), array( 'px' => '18px', 'font' => 'display', 'weight' => '600' ) ),
					pumppress_sites_lease_text( pumppress_sites_text( $person[2] ), array( 'color' => 'accent-deep', 'px' => '12px', 'weight' => '700', 'ls' => '0.08em', 'tt' => 'uppercase' ) ),
					pumppress_sites_paragraph( pumppress_sites_text( $person[3] ), 'muted', '' ),
				)
			),
			array(
				'padding' => array(
					'top'    => '16px',
					'right'  => '18px',
					'bottom' => '20px',
					'left'   => '18px',
				),
				'gap'     => '6px',
			)
		);

		$out[] = pumppress_sites_lease_box(
			pumppress_sites_lease_image( $person[0], $person[1], '1', '16px 16px 0 0' ) . "\n\n" . $text,
			array(
				'class'  => 'lease-person',
				'bg'     => 'base',
				'border' => array(
					'color' => 'line',
					'width' => '1px',
					'style' => 'solid',
				),
				'radius' => '16px',
				'gap'    => '0',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 4, '13rem', '50', '22px' );
}

/**
 * A white card with a title and its blocks, used on the contact page.
 *
 * @param string $inner Blocks under the title.
 * @param string $title Title or ''.
 * @param string $image Image block or ''.
 * @return string
 */
function pumppress_sites_lease_card( $inner, $title = '', $image = '' ) {
	$body = pumppress_sites_lease_box(
		( $title ? pumppress_sites_lease_text( pumppress_sites_text( $title ), array( 'px' => '18px', 'font' => 'display', 'weight' => '600' ) ) . "\n\n" : '' ) . $inner,
		array(
			'padding' => array(
				'top'    => '22px',
				'right'  => '24px',
				'bottom' => '24px',
				'left'   => '24px',
			),
			'gap'     => '10px',
		)
	);

	return pumppress_sites_lease_box(
		( $image ? $image . "\n\n" : '' ) . $body,
		array(
			'class'  => 'lease-card',
			'bg'     => 'base',
			'border' => array(
				'color' => 'line',
				'width' => '1px',
				'style' => 'solid',
			),
			'radius' => '16px',
			'gap'    => '0',
		)
	);
}

/**
 * Two column table of label and value pairs (hours, direct lines).
 *
 * @param array<int, array{0: string, 1: string}> $rows Label and value HTML pairs, the value already escaped.
 * @return string
 */
function pumppress_sites_lease_pairs( array $rows ) {
	$body = '';
	foreach ( $rows as $row ) {
		$body .= '<tr><td>' . pumppress_sites_text( $row[0] ) . '</td><td class="has-text-align-right" data-align="right">' . $row[1] . '</td></tr>';
	}

	return '<!-- wp:table {"hasFixedLayout":false,"className":"lease-pairs"} -->' . "\n"
		. '<figure class="wp-block-table lease-pairs"><table><tbody>' . $body . '</tbody></table></figure>'
		. "\n<!-- /wp:table -->";
}

/**
 * Call and email buttons of a contact card.
 *
 * @param string $call_label Call button label.
 * @param string $call_href  Call link.
 * @param string $mail_href  Email link.
 * @return string
 */
function pumppress_sites_lease_contact_buttons( $call_label, $call_href, $mail_href ) {
	return pumppress_sites_buttons(
		array(
			pumppress_sites_lease_button( $call_label, $call_href ),
			pumppress_sites_lease_button( __( 'Email us', 'pumpmedya-sites' ), 'mailto:' . $mail_href, 'line' ),
		),
		'20'
	);
}

/**
 * Map placeholder.
 *
 * @return string
 */
function pumppress_sites_lease_map() {
	return '<!-- wp:group {"style":{"dimensions":{"minHeight":"220px"},"border":{"width":"2px","style":"dashed","color":"var:preset|color|line-strong","radius":"16px"}},"backgroundColor":"surface","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->' . "\n"
		. '<div class="wp-block-group has-border-color has-surface-background-color has-background" style="border-color:var(--wp--preset--color--line-strong);border-style:dashed;border-width:2px;border-radius:16px;min-height:220px">'
		. '<!-- wp:paragraph {"style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.14em","fontWeight":"700"}},"textColor":"subtle","fontSize":"x-small"} -->' . "\n"
		. '<p class="has-subtle-color has-text-color has-x-small-font-size" style="font-weight:700;letter-spacing:0.14em;text-transform:uppercase">' . pumppress_sites_text( __( 'Map of Durnford Street, Stonehouse PL1', 'pumpmedya-sites' ) ) . "</p>\n<!-- /wp:paragraph -->"
		. "</div>\n<!-- /wp:group -->";
}
