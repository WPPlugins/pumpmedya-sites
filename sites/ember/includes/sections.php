<?php
/**
 * Ember: content and Ember specific sections used by the Ember patterns.
 *
 * Generic pieces (headings, buttons, grids, columns, images) come from the
 * shared library in includes/blocks.php; this file holds only the Ember
 * content and its colour choices, plus a few small builders for the pieces the
 * shared library has no counterpart for (dark sections, price rows, cards).
 * Everything returns block markup in the form the block editor saves, so a
 * page opened and saved in the editor without changes keeps the same content.
 * Text is translatable and escaped here; the patterns print the result.
 *
 * The Copper Kettle is a fictional business. Every name, price and number is
 * invented for the demo.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

if ( function_exists( 'pumppress_sites_ember_group' ) ) {
	return;
}

/**
 * Phone number shown on the site.
 *
 * @return string
 */
function pumppress_sites_ember_phone() {
	return '01423 555 0148';
}

/**
 * Phone link.
 *
 * @return string
 */
function pumppress_sites_ember_phone_href() {
	return 'tel:+4414235550148';
}

/**
 * Booking email address.
 *
 * @return string
 */
function pumppress_sites_ember_email() {
	return 'bookings@copperkettleharrogate.example';
}

/**
 * URL of an imported Ember page.
 *
 * @param string $page Page slug from site.json.
 * @return string
 */
function pumppress_sites_ember_url( $page ) {
	return pumppress_sites_page_url( 'ember', $page );
}

/**
 * URL of an Ember image.
 *
 * @param string $file File name in images/.
 * @return string
 */
function pumppress_sites_ember_img( $file ) {
	return pumppress_sites_asset_url( 'ember', 'images/' . $file );
}

/**
 * Years as a pub on this corner (since 1871).
 *
 * @return string
 */
function pumppress_sites_ember_years() {
	return (string) ( (int) gmdate( 'Y' ) - 1871 );
}

/**
 * Kitchen hours line.
 *
 * @return string
 */
function pumppress_sites_ember_kitchen() {
	return __( 'Kitchen 12:00 to 21:30, Sunday 12:00 to 17:00', 'pumpmedya-sites' );
}

/**
 * Turns a var:preset reference into the CSS variable the editor writes.
 *
 * @param string $value Value.
 * @return string
 */
function pumppress_sites_ember_css( $value ) {
	return (string) preg_replace( '/^var:preset\|([a-z-]+)\|([a-z0-9-]+)$/', 'var(--wp--preset--$1--$2)', (string) $value );
}

/**
 * JSON for a block comment, the way the editor writes it.
 *
 * @param array $data Attributes.
 * @return string
 */
function pumppress_sites_ember_json( array $data ) {
	return wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
}

/**
 * Group block.
 *
 * @param string $inner Inner blocks.
 * @param array  $a {
 *     Optional.
 *
 *     @type string $align    wide or full.
 *     @type string $class    Extra class.
 *     @type string $bg       Background palette slug.
 *     @type string $text     Text palette slug.
 *     @type string $radius   Border radius.
 *     @type array  $border   Whole border: width, color, style.
 *     @type array  $sides    Side borders keyed top, right, bottom, left, each width, color, style.
 *     @type array  $pad      Padding keyed top, bottom, left, right.
 *     @type array  $margin   Margin keyed top, bottom.
 *     @type string $gap      Block gap.
 *     @type array  $layout   Layout attribute.
 *     @type string $gradient Background gradient.
 *     @type string $shadow   Box shadow.
 * }
 * @return string
 */
function pumppress_sites_ember_group( $inner, array $a = array() ) {
	$a = array_merge(
		array(
			'align'    => '',
			'class'    => '',
			'bg'       => '',
			'text'     => '',
			'radius'   => '',
			'border'   => array(),
			'sides'    => array(),
			'pad'      => array(),
			'margin'   => array(),
			'gap'      => '',
			'layout'   => array( 'type' => 'default' ),
			'gradient' => '',
			'shadow'   => '',
		),
		$a
	);

	$attrs   = array();
	$style   = array();
	$css     = array();
	$classes = array( 'wp-block-group' );

	if ( $a['align'] ) {
		$attrs['align'] = $a['align'];
		$classes[]      = 'align' . $a['align'];
	}
	if ( $a['class'] ) {
		$attrs['className'] = $a['class'];
		$classes[]          = $a['class'];
	}

	if ( $a['gradient'] ) {
		$style['color'] = array( 'gradient' => $a['gradient'] );
		$css[]          = 'background:' . $a['gradient'];
	}

	$border = array();
	if ( $a['border'] ) {
		if ( $a['radius'] ) {
			$border['radius'] = $a['radius'];
		}
		$border['width'] = $a['border']['width'];
		$border['color'] = $a['border']['color'];
		$border['style'] = $a['border']['style'];
		$css[]           = 'border-color:' . pumppress_sites_ember_css( $a['border']['color'] );
		$css[]           = 'border-style:' . $a['border']['style'];
		$css[]           = 'border-width:' . $a['border']['width'];
		if ( $a['radius'] ) {
			$css[] = 'border-radius:' . $a['radius'];
		}
	} elseif ( $a['sides'] ) {
		foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {
			if ( isset( $a['sides'][ $side ] ) ) {
				$border[ $side ] = array(
					'color' => $a['sides'][ $side ]['color'],
					'style' => $a['sides'][ $side ]['style'],
					'width' => $a['sides'][ $side ]['width'],
				);
				$css[]           = 'border-' . $side . '-color:' . pumppress_sites_ember_css( $a['sides'][ $side ]['color'] );
				$css[]           = 'border-' . $side . '-style:' . $a['sides'][ $side ]['style'];
				$css[]           = 'border-' . $side . '-width:' . $a['sides'][ $side ]['width'];
			}
		}
		if ( $a['radius'] ) {
			$border['radius'] = $a['radius'];
			$css[]            = 'border-radius:' . $a['radius'];
		}
	} elseif ( $a['radius'] ) {
		$border['radius'] = $a['radius'];
		$css[]            = 'border-radius:' . $a['radius'];
	}
	if ( $border ) {
		$style['border'] = $border;
	}

	$spacing = array();
	if ( $a['margin'] ) {
		$spacing['margin'] = $a['margin'];
		foreach ( array( 'top', 'bottom' ) as $side ) {
			if ( isset( $a['margin'][ $side ] ) ) {
				$css[] = 'margin-' . $side . ':' . pumppress_sites_ember_css( $a['margin'][ $side ] );
			}
		}
	}
	if ( $a['pad'] ) {
		$pad = array();
		foreach ( array( 'top', 'bottom', 'left', 'right' ) as $side ) {
			if ( isset( $a['pad'][ $side ] ) ) {
				$pad[ $side ] = $a['pad'][ $side ];
			}
		}
		$spacing['padding'] = $pad;
		foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {
			if ( isset( $pad[ $side ] ) ) {
				$css[] = 'padding-' . $side . ':' . pumppress_sites_ember_css( $pad[ $side ] );
			}
		}
	}
	if ( '' !== $a['gap'] ) {
		$spacing['blockGap'] = $a['gap'];
	}
	if ( $spacing ) {
		$style['spacing'] = $spacing;
	}
	if ( $a['shadow'] ) {
		$style['shadow'] = $a['shadow'];
		$css[]           = 'box-shadow:' . $a['shadow'];
	}
	if ( $style ) {
		$attrs['style'] = $style;
	}

	if ( $a['bg'] ) {
		$attrs['backgroundColor'] = $a['bg'];
	}
	if ( $a['text'] ) {
		$attrs['textColor'] = $a['text'];
	}
	$attrs['layout'] = $a['layout'];

	if ( $a['border'] ) {
		$classes[] = 'has-border-color';
	}
	if ( $a['text'] ) {
		$classes[] = 'has-' . $a['text'] . '-color';
	}
	if ( $a['bg'] ) {
		$classes[] = 'has-' . $a['bg'] . '-background-color';
	}
	if ( $a['text'] ) {
		$classes[] = 'has-text-color';
	}
	if ( $a['bg'] || $a['gradient'] ) {
		$classes[] = 'has-background';
	}

	return '<!-- wp:group ' . pumppress_sites_ember_json( $attrs ) . " -->\n"
		. '<div class="' . implode( ' ', $classes ) . '"' . ( $css ? ' style="' . esc_attr( implode( ';', $css ) ) . '"' : '' ) . '>'
		. $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Paragraph with a palette colour, font and custom typography.
 *
 * @param string $html Paragraph HTML, already escaped.
 * @param array  $a {
 *     Optional.
 *
 *     @type string $color  Palette slug.
 *     @type string $size   Font size slug.
 *     @type string $family Font family slug.
 *     @type string $px     Custom font size.
 *     @type string $weight Font weight.
 *     @type string $ls     Letter spacing.
 *     @type string $lh     Line height.
 *     @type string $tt     Text transform.
 * }
 * @return string
 */
function pumppress_sites_ember_p( $html, array $a = array() ) {
	$a = array_merge(
		array(
			'color'  => '',
			'size'   => '',
			'family' => '',
			'px'     => '',
			'weight' => '',
			'ls'     => '',
			'lh'     => '',
			'tt'     => '',
		),
		$a
	);

	$typo = array();
	$css  = array();
	foreach (
		array(
			'fontSize'      => array( 'px', 'font-size' ),
			'fontWeight'    => array( 'weight', 'font-weight' ),
			'letterSpacing' => array( 'ls', 'letter-spacing' ),
			'lineHeight'    => array( 'lh', 'line-height' ),
			'textTransform' => array( 'tt', 'text-transform' ),
		) as $prop => $map
	) {
		if ( '' !== $a[ $map[0] ] ) {
			$typo[ $prop ] = $a[ $map[0] ];
			$css[]         = $map[1] . ':' . $a[ $map[0] ];
		}
	}

	$attrs   = array();
	$classes = array();
	if ( $typo ) {
		$attrs['style'] = array( 'typography' => $typo );
	}
	if ( $a['color'] ) {
		$attrs['textColor'] = $a['color'];
		$classes[]          = 'has-' . $a['color'] . '-color';
		$classes[]          = 'has-text-color';
	}
	if ( $a['size'] ) {
		$attrs['fontSize'] = $a['size'];
	}
	if ( $a['family'] ) {
		$attrs['fontFamily'] = $a['family'];
		$classes[]           = 'has-' . $a['family'] . '-font-family';
	}
	if ( $a['size'] ) {
		$classes[] = 'has-' . $a['size'] . '-font-size';
	}

	return '<!-- wp:paragraph' . ( $attrs ? ' ' . pumppress_sites_ember_json( $attrs ) : '' ) . " -->\n"
		. '<p' . ( $classes ? ' class="' . implode( ' ', $classes ) . '"' : '' ) . ( $css ? ' style="' . implode( ';', $css ) . '"' : '' ) . '>' . $html . "</p>\n<!-- /wp:paragraph -->";
}

/**
 * Heading with an optional palette colour and custom size.
 *
 * @param string $text  Text, or HTML when $raw is true.
 * @param int    $level Level.
 * @param string $color Palette slug or ''.
 * @param string $px    Custom font size or ''.
 * @param bool   $raw   Text is already escaped HTML.
 * @return string
 */
function pumppress_sites_ember_h( $text, $level = 2, $color = '', $px = '', $raw = false ) {
	$level   = (int) $level;
	$attrs   = array();
	$classes = array( 'wp-block-heading' );
	if ( 2 !== $level ) {
		$attrs['level'] = $level;
	}
	if ( $px ) {
		$attrs['style'] = array( 'typography' => array( 'fontSize' => $px ) );
	}
	if ( $color ) {
		$attrs['textColor'] = $color;
		$classes[]          = 'has-' . $color . '-color';
		$classes[]          = 'has-text-color';
	}

	return '<!-- wp:heading' . ( $attrs ? ' ' . pumppress_sites_ember_json( $attrs ) : '' ) . " -->\n"
		. '<h' . $level . ' class="' . implode( ' ', $classes ) . '"' . ( $px ? ' style="font-size:' . $px . '"' : '' ) . '>' . ( $raw ? $text : pumppress_sites_text( $text ) ) . '</h' . $level . ">\n<!-- /wp:heading -->";
}

/**
 * Ember button styles on top of the shared button.
 *
 * @param string $text  Label.
 * @param string $url   Link.
 * @param string $style amber, ink, line (outline) or ghost (cream outline on dark).
 * @return string
 */
function pumppress_sites_ember_button( $text, $url, $style = 'amber' ) {
	$styles = array(
		'amber' => array(),
		'ink'   => array(
			'background' => 'char',
			'color'      => 'base',
		),
		'line'  => array( 'outline' => true ),
		'ghost' => array(
			'color'   => 'base',
			'outline' => true,
			'border'  => '#f4ecdf80',
		),
	);

	return pumppress_sites_button( $text, $url, isset( $styles[ $style ] ) ? $styles[ $style ] : array() );
}

/**
 * Full width section with a wide inner column; dark sections get cream text.
 *
 * @param string $inner      Inner blocks.
 * @param string $background Palette slug or ''. char gives a dark section.
 * @param bool   $tight      No top padding.
 * @param string $anchor     HTML anchor or ''.
 * @param bool   $wrap       Wrap the inner blocks in a wide group.
 * @return string
 */
function pumppress_sites_ember_section( $inner, $background = '', $tight = false, $anchor = '', $wrap = true ) {
	$top   = $tight ? '0' : 'var:preset|spacing|70';
	$top_s = $tight ? '0' : 'var(--wp--preset--spacing--70)';
	$dark  = 'char' === $background;

	$attrs = '{"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"' . $top . '","bottom":"var:preset|spacing|70"}}},'
		. ( $background ? '"backgroundColor":"' . $background . '",' : '' )
		. ( $dark ? '"textColor":"base",' : '' )
		. '"layout":{"type":"constrained"}' . ( $anchor ? ',"anchor":"' . $anchor . '"' : '' ) . '}';
	$class = 'wp-block-group alignfull' . ( $dark ? ' has-base-color' : '' ) . ( $background ? ' has-' . $background . '-background-color' : '' ) . ( $dark ? ' has-text-color' : '' ) . ( $background ? ' has-background' : '' );
	$id    = $anchor ? ' id="' . esc_attr( $anchor ) . '"' : '';

	if ( $wrap ) {
		$inner = "<!-- wp:group {\"align\":\"wide\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group alignwide\">" . $inner . "</div>\n<!-- /wp:group -->";
	}

	return "<!-- wp:group {$attrs} -->\n<div class=\"{$class}\"{$id} style=\"margin-top:0;margin-bottom:0;padding-top:{$top_s};padding-bottom:var(--wp--preset--spacing--70)\">" . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Eyebrow, heading and lead, for light or dark sections.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   Heading.
 * @param string $lead    Lead or ''.
 * @param bool   $dark    Dark section.
 * @return string
 */
function pumppress_sites_ember_intro( $eyebrow, $title, $lead = '', $dark = false ) {
	return pumppress_sites_join(
		array(
			pumppress_sites_eyebrow( $eyebrow, $dark ? 'accent' : 'accent-deep' ),
			pumppress_sites_heading( $title ),
			$lead ? pumppress_sites_lead( $lead, $dark ? 'on-char' : 'muted' ) : '',
		)
	);
}

/**
 * Charcoal page header for inner pages, with the amber rule under it.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   H1.
 * @param string $lead    Lead.
 * @return string
 */
function pumppress_sites_ember_page_header( $eyebrow, $title, $lead ) {
	$inner = pumppress_sites_join(
		array(
			pumppress_sites_eyebrow( $eyebrow, 'accent' ),
			pumppress_sites_heading( $title, 1 ),
			pumppress_sites_lead( $lead, 'on-char' ),
		)
	);

	return pumppress_sites_ember_group(
		pumppress_sites_ember_group( $inner, array( 'align' => 'wide' ) ),
		array(
			'align'  => 'full',
			'class'  => 'ember-page',
			'sides'  => array(
				'bottom' => array(
					'color' => 'var:preset|color|accent',
					'style' => 'solid',
					'width' => '4px',
				),
			),
			'margin' => array(
				'top'    => '0',
				'bottom' => '0',
			),
			'pad'    => array(
				'top'    => 'var:preset|spacing|60',
				'bottom' => 'var:preset|spacing|60',
			),
			'bg'     => 'char',
			'text'   => 'base',
			'layout' => array( 'type' => 'constrained' ),
		)
	);
}

/**
 * Image block for an Ember image.
 *
 * @param string $file   File in images/.
 * @param string $alt    Alt text.
 * @param string $ratio  Aspect ratio.
 * @param string $radius Border radius or ''.
 * @return string
 */
function pumppress_sites_ember_image( $file, $alt, $ratio = '4/3', $radius = '3px' ) {
	return pumppress_sites_image( 'ember', $file, $alt, $ratio, $radius );
}

/**
 * Amber closing band with buttons.
 *
 * @param string $title   Heading.
 * @param string $text    Line under the heading.
 * @param array  $buttons Button markup.
 * @return string
 */
function pumppress_sites_ember_band( $title, $text, array $buttons ) {
	$left = pumppress_sites_ember_group(
		pumppress_sites_join(
			array(
				pumppress_sites_heading( $title ),
				pumppress_sites_paragraph( pumppress_sites_text( $text ), '', '' ),
			)
		),
		array( 'gap' => 'var:preset|spacing|20' )
	);

	$inner = pumppress_sites_ember_group(
		$left . "\n\n" . pumppress_sites_buttons( $buttons, '0' ),
		array(
			'align'  => 'wide',
			'gap'    => 'var:preset|spacing|50',
			'layout'  => array(
				'type'           => 'flex',
				'flexWrap'       => 'wrap',
				'justifyContent' => 'space-between',
			),
		)
	);

	return pumppress_sites_ember_group(
		$inner,
		array(
			'align'  => 'full',
			'class'  => 'ember-band',
			'margin' => array(
				'top'    => '0',
				'bottom' => '0',
			),
			'pad'    => array(
				'top'    => 'var:preset|spacing|60',
				'bottom' => 'var:preset|spacing|60',
			),
			'bg'     => 'accent',
			'text'   => 'contrast',
			'layout' => array( 'type' => 'constrained' ),
		)
	);
}

/**
 * The Book a table plus phone buttons used by most bands.
 *
 * @return array<int, string>
 */
function pumppress_sites_ember_band_buttons() {
	return array(
		pumppress_sites_ember_button( __( 'Book a table', 'pumpmedya-sites' ), pumppress_sites_ember_url( 'find-us' ), 'ink' ),
		pumppress_sites_ember_button( pumppress_sites_ember_phone(), pumppress_sites_ember_phone_href(), 'line' ),
	);
}

/**
 * Three big numbers with labels.
 *
 * @param array<int, array{0: string, 1: string}> $facts Number and label pairs.
 * @param bool                                    $dark  Dark section.
 * @return string
 */
function pumppress_sites_ember_facts( array $facts, $dark = false ) {
	$out = array();
	foreach ( $facts as $fact ) {
		$out[] = pumppress_sites_ember_group(
			pumppress_sites_join(
				array(
					pumppress_sites_ember_p(
						pumppress_sites_text( $fact[0] ),
						array(
							'color'  => $dark ? 'accent' : 'brown',
							'family' => 'display',
							'px'     => '38px',
							'weight' => '700',
							'lh'     => '1',
						)
					),
					pumppress_sites_paragraph( pumppress_sites_text( $fact[1] ), $dark ? 'on-char' : 'muted', 'small' ),
				)
			),
			array( 'gap' => '6px' )
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '8rem', '50', '18px' );
}

/**
 * One price row: name with diet tags and description, leader dots, price. The
 * dots are drawn by style.css on the .ember-row group.
 *
 * @param string   $name  Dish.
 * @param string   $price Price text.
 * @param string   $desc  Description.
 * @param string[] $tags  Diet codes.
 * @param bool     $dark  Dark section.
 * @return string
 */
function pumppress_sites_ember_row( $name, $price, $desc, array $tags = array(), $dark = false ) {
	$head = array(
		pumppress_sites_ember_p(
			pumppress_sites_text( $name ),
			array(
				'color'  => $dark ? 'base' : '',
				'family' => 'display',
				'px'     => '19px',
				'weight' => '600',
				'lh'     => '1.2',
			)
		),
	);

	if ( $tags ) {
		$boxes = array();
		foreach ( $tags as $tag ) {
			$boxes[] = pumppress_sites_ember_group(
				pumppress_sites_ember_p(
					pumppress_sites_text( $tag ),
					array(
						'color'  => 'subtle',
						'px'     => '10px',
						'weight' => '700',
						'ls'     => '0.08em',
						'lh'     => '1.4',
					)
				),
				array(
					'radius' => '2px',
					'border' => array(
						'width' => '1px',
						'color' => 'var:preset|color|line',
						'style' => 'solid',
					),
					'pad'    => array(
						'top'    => '3px',
						'bottom' => '3px',
						'left'   => '5px',
						'right'  => '5px',
					),
					'bg'     => 'paper',
				)
			);
		}
		$head[] = pumppress_sites_ember_group(
			implode( "\n\n", $boxes ),
			array(
				'gap'    => '5px',
				'layout' => array(
					'type'     => 'flex',
					'flexWrap' => 'wrap',
				),
			)
		);
	}

	$dish = pumppress_sites_ember_group(
		pumppress_sites_ember_group(
			implode( "\n\n", $head ),
			array(
				'gap'    => '9px',
				'layout' => array(
					'type'              => 'flex',
					'flexWrap'          => 'wrap',
					'verticalAlignment' => 'center',
				),
			)
		) . "\n\n" . pumppress_sites_paragraph( pumppress_sites_text( $desc ), $dark ? 'on-char-soft' : 'muted', 'small' ),
		array( 'gap' => '2px' )
	);

	$amount = pumppress_sites_ember_p(
		pumppress_sites_text( $price ),
		array(
			'color'  => $dark ? 'accent' : 'brown',
			'family' => 'display',
			'px'     => '19px',
			'weight' => '600',
			'lh'     => '1.2',
		)
	);

	return pumppress_sites_ember_group(
		$dish . "\n\n" . $amount,
		array(
			'class' => 'ember-row',
			'gap'   => '0',
		)
	);
}

/**
 * A menu group: heading with its note, a rule on top, then the price rows.
 *
 * @param string $title Group name.
 * @param string $note  Note or ''.
 * @param string $rows  Row markup.
 * @param bool   $dark  Dark section.
 * @return string
 */
function pumppress_sites_ember_menu_group( $title, $note, $rows, $dark = false ) {
	$head = pumppress_sites_ember_group(
		pumppress_sites_join(
			array(
				pumppress_sites_heading( $title, 3 ),
				$note ? pumppress_sites_ember_p(
					pumppress_sites_text( $note ),
					array(
						'color'  => $dark ? 'on-char-soft' : 'subtle',
						'size'   => 'small',
						'ls'     => '0.06em',
						'tt'     => 'uppercase',
					)
				) : '',
			)
		),
		array(
			'gap'    => '20px',
			'layout' => array(
				'type'           => 'flex',
				'flexWrap'       => 'wrap',
				'justifyContent' => 'space-between',
				'verticalAlignment' => 'center',
			),
		)
	);

	return pumppress_sites_ember_group(
		pumppress_sites_join(
			array(
				$head,
				pumppress_sites_ember_group( $rows, array( 'gap' => '14px' ) ),
			)
		),
		array(
			'class'  => 'ember-menu-group',
			'sides'  => array(
				'top' => array(
					'color' => $dark ? 'var:preset|color|accent' : 'var:preset|color|char',
					'style' => 'solid',
					'width' => '2px',
				),
			),
			'margin' => array( 'top' => 'var:preset|spacing|60' ),
			'pad'    => array( 'top' => '22px' ),
			'gap'    => '22px',
		)
	);
}

/**
 * The standing menu.
 *
 * @return array<int, array{group: string, note: string, items: array<int, array{0: string, 1: string, 2: string, 3: string[]}>}>
 */
function pumppress_sites_ember_menu() {
	return array(
		array(
			'group' => __( 'To start and to share', 'pumpmedya-sites' ),
			'note'  => __( 'Served from noon, all week', 'pumpmedya-sites' ),
			'items' => array(
				array( __( 'Bread board', 'pumpmedya-sites' ), __( '£6.50', 'pumpmedya-sites' ), __( 'Warm sourdough, whipped butter, dripping, sea salt', 'pumpmedya-sites' ), array( 'V' ) ),
				array( __( 'Devilled kidneys on toast', 'pumpmedya-sites' ), __( '£9.00', 'pumpmedya-sites' ), __( 'Mustard, cayenne, parsley', 'pumpmedya-sites' ), array() ),
				array( __( 'Smoked mackerel pate', 'pumpmedya-sites' ), __( '£9.50', 'pumpmedya-sites' ), __( 'Pickled cucumber, rye toast', 'pumpmedya-sites' ), array( 'GF' ) ),
				array( __( 'Whipped Yorkshire fettle', 'pumpmedya-sites' ), __( '£8.50', 'pumpmedya-sites' ), __( 'Honey, toasted hazelnuts, sourdough', 'pumpmedya-sites' ), array( 'V', 'N' ) ),
				array( __( 'Scotch egg, black pudding', 'pumpmedya-sites' ), __( '£8.00', 'pumpmedya-sites' ), __( 'Runny yolk, brown sauce', 'pumpmedya-sites' ), array() ),
			),
		),
		array(
			'group' => __( 'From the charcoal grill', 'pumpmedya-sites' ),
			'note'  => __( 'Beef hung 35 days, butchered a mile away', 'pumpmedya-sites' ),
			'items' => array(
				array( __( 'Sirloin, 250 g', 'pumpmedya-sites' ), __( '£28.00', 'pumpmedya-sites' ), __( 'Dripping chips, roast tomato, watercress', 'pumpmedya-sites' ), array( 'GF' ) ),
				array( __( 'Ribeye, 300 g', 'pumpmedya-sites' ), __( '£33.00', 'pumpmedya-sites' ), __( 'Bone marrow butter, triple-cooked chips', 'pumpmedya-sites' ), array( 'GF' ) ),
				array( __( 'Cote de boeuf for two, 900 g', 'pumpmedya-sites' ), __( '£68.00', 'pumpmedya-sites' ), __( 'Carved at the table, two sides, one sauce', 'pumpmedya-sites' ), array( 'GF' ) ),
				array( __( 'Lamb chops, three', 'pumpmedya-sites' ), __( '£24.00', 'pumpmedya-sites' ), __( 'Anchovy butter, roast potatoes, mint', 'pumpmedya-sites' ), array( 'GF' ) ),
				array( __( 'Half chicken under a brick', 'pumpmedya-sites' ), __( '£19.50', 'pumpmedya-sites' ), __( 'Lemon, thyme, chicken-fat potatoes', 'pumpmedya-sites' ), array( 'GF' ) ),
				array( __( 'Charred hispi cabbage', 'pumpmedya-sites' ), __( '£13.50', 'pumpmedya-sites' ), __( 'Smoked almond crumb, sherry dressing', 'pumpmedya-sites' ), array( 'VE', 'N' ) ),
			),
		),
		array(
			'group' => __( 'Pub classics', 'pumpmedya-sites' ),
			'note'  => __( 'The ones people come back for', 'pumpmedya-sites' ),
			'items' => array(
				array( __( 'Steak and stout pie', 'pumpmedya-sites' ), __( '£16.50', 'pumpmedya-sites' ), __( 'Suet crust, mash or chips, gravy jug', 'pumpmedya-sites' ), array() ),
				array( __( 'Beer-battered haddock', 'pumpmedya-sites' ), __( '£18.00', 'pumpmedya-sites' ), __( 'Chips, crushed peas, tartare', 'pumpmedya-sites' ), array() ),
				array( __( 'Copper Kettle burger', 'pumpmedya-sites' ), __( '£17.00', 'pumpmedya-sites' ), __( 'Two patties, smoked cheddar, pickles, chips', 'pumpmedya-sites' ), array() ),
				array( __( 'Mushroom and ale suet pudding', 'pumpmedya-sites' ), __( '£16.00', 'pumpmedya-sites' ), __( 'Mash, buttered greens', 'pumpmedya-sites' ), array( 'V' ) ),
				array( __( 'Bangers and mash', 'pumpmedya-sites' ), __( '£15.00', 'pumpmedya-sites' ), __( 'Three Yorkshire pork sausages, onion gravy', 'pumpmedya-sites' ), array() ),
			),
		),
		array(
			'group' => __( 'Sides and puddings', 'pumpmedya-sites' ),
			'note'  => __( 'Sides 4.50 each, any three for 12.00', 'pumpmedya-sites' ),
			'items' => array(
				array( __( 'Triple-cooked chips', 'pumpmedya-sites' ), __( '£4.50', 'pumpmedya-sites' ), __( 'Beef dripping or vegetable oil, tell us which', 'pumpmedya-sites' ), array( 'VE', 'GF' ) ),
				array( __( 'Buttered greens, garlic', 'pumpmedya-sites' ), __( '£4.50', 'pumpmedya-sites' ), __( 'Whatever the market had that morning', 'pumpmedya-sites' ), array( 'V', 'GF' ) ),
				array( __( 'Sticky toffee pudding', 'pumpmedya-sites' ), __( '£8.50', 'pumpmedya-sites' ), __( 'Butterscotch, vanilla ice cream', 'pumpmedya-sites' ), array( 'V' ) ),
				array( __( 'Yorkshire rhubarb crumble', 'pumpmedya-sites' ), __( '£8.00', 'pumpmedya-sites' ), __( 'Custard or cream', 'pumpmedya-sites' ), array( 'V' ) ),
				array( __( 'Three Yorkshire cheeses', 'pumpmedya-sites' ), __( '£11.00', 'pumpmedya-sites' ), __( 'Oatcakes, quince, celery', 'pumpmedya-sites' ), array( 'V', 'N' ) ),
			),
		),
	);
}

/**
 * Menu groups as price lists.
 *
 * @param int[] $only Indexes of the groups to print, or empty for all.
 * @return string
 */
function pumppress_sites_ember_menu_list( array $only = array() ) {
	$out = array();
	foreach ( pumppress_sites_ember_menu() as $index => $group ) {
		if ( $only && ! in_array( $index, $only, true ) ) {
			continue;
		}
		$rows = array();
		foreach ( $group['items'] as $item ) {
			$rows[] = pumppress_sites_ember_row( $item[0], $item[1], $item[2], $item[3] );
		}
		$out[] = pumppress_sites_ember_menu_group( $group['group'], $group['note'], implode( "\n\n", $rows ) );
	}

	return implode( "\n\n", $out );
}

/**
 * Chalkboard: what the kitchen puts on each evening this week.
 *
 * @return array<int, array{day: string, headline: string, specials: array<int, array{0: string, 1: string, 2: string}>}>
 */
function pumppress_sites_ember_board() {
	return array(
		array(
			'day'      => __( 'Tuesday', 'pumpmedya-sites' ),
			'headline' => __( 'Pie and a pint night', 'pumpmedya-sites' ),
			'specials' => array(
				array( __( 'Steak and stout pie', 'pumpmedya-sites' ), __( 'Suet crust, buttered greens, gravy jug', 'pumpmedya-sites' ), __( '£16.50', 'pumpmedya-sites' ) ),
				array( __( 'Chicken, leek and ham hock pie', 'pumpmedya-sites' ), __( 'Mash or chips, mushy peas', 'pumpmedya-sites' ), __( '£15.50', 'pumpmedya-sites' ) ),
				array( __( 'Any pie and a pint of cask', 'pumpmedya-sites' ), __( 'Tuesday only, 17:00 to close', 'pumpmedya-sites' ), __( '£21.00', 'pumpmedya-sites' ) ),
			),
		),
		array(
			'day'      => __( 'Wednesday', 'pumpmedya-sites' ),
			'headline' => __( 'Off the charcoal', 'pumpmedya-sites' ),
			'specials' => array(
				array( __( 'Dry-aged sirloin, 250 g', 'pumpmedya-sites' ), __( '35 days hung, dripping chips, watercress', 'pumpmedya-sites' ), __( '£28.00', 'pumpmedya-sites' ) ),
				array( __( 'Lamb chops, three', 'pumpmedya-sites' ), __( 'Wharfedale lamb, anchovy butter, roast potatoes', 'pumpmedya-sites' ), __( '£24.00', 'pumpmedya-sites' ) ),
				array( __( 'Charred hispi cabbage', 'pumpmedya-sites' ), __( 'Smoked almond crumb, sherry dressing', 'pumpmedya-sites' ), __( '£13.50', 'pumpmedya-sites' ) ),
			),
		),
		array(
			'day'      => __( 'Thursday', 'pumpmedya-sites' ),
			'headline' => __( 'Steak club', 'pumpmedya-sites' ),
			'specials' => array(
				array( __( 'Ribeye for two, 600 g', 'pumpmedya-sites' ), __( 'Carved at the table, two sides, one sauce', 'pumpmedya-sites' ), __( '£54.00', 'pumpmedya-sites' ) ),
				array( __( 'Fillet, 200 g', 'pumpmedya-sites' ), __( 'Peppercorn or bearnaise, triple-cooked chips', 'pumpmedya-sites' ), __( '£34.00', 'pumpmedya-sites' ) ),
				array( __( 'Malbec, the Thursday pour', 'pumpmedya-sites' ), __( '175 ml, poured at the table', 'pumpmedya-sites' ), __( '£6.50', 'pumpmedya-sites' ) ),
			),
		),
		array(
			'day'      => __( 'Friday', 'pumpmedya-sites' ),
			'headline' => __( 'Fish off the Whitby boats', 'pumpmedya-sites' ),
			'specials' => array(
				array( __( 'Beer-battered haddock', 'pumpmedya-sites' ), __( 'Chips, crushed peas, tartare, lemon', 'pumpmedya-sites' ), __( '£18.00', 'pumpmedya-sites' ) ),
				array( __( 'Whole plaice on the bone', 'pumpmedya-sites' ), __( 'Brown butter, capers, new potatoes', 'pumpmedya-sites' ), __( '£22.00', 'pumpmedya-sites' ) ),
				array( __( 'Half pint of prawns', 'pumpmedya-sites' ), __( 'Bread and butter, Marie Rose', 'pumpmedya-sites' ), __( '£9.50', 'pumpmedya-sites' ) ),
			),
		),
		array(
			'day'      => __( 'Saturday', 'pumpmedya-sites' ),
			'headline' => __( 'Big grill, fire in the snug', 'pumpmedya-sites' ),
			'specials' => array(
				array( __( 'Cote de boeuf for two, 900 g', 'pumpmedya-sites' ), __( 'Bone marrow gravy, dripping chips', 'pumpmedya-sites' ), __( '£68.00', 'pumpmedya-sites' ) ),
				array( __( 'Pork chop, cider and mustard', 'pumpmedya-sites' ), __( 'Apple, sage, roast carrots', 'pumpmedya-sites' ), __( '£21.00', 'pumpmedya-sites' ) ),
				array( __( 'Mushroom and ale suet pudding', 'pumpmedya-sites' ), __( 'Vegetarian, mash, greens', 'pumpmedya-sites' ), __( '£16.00', 'pumpmedya-sites' ) ),
			),
		),
		array(
			'day'      => __( 'Sunday', 'pumpmedya-sites' ),
			'headline' => __( 'Roasts from twelve until they run out', 'pumpmedya-sites' ),
			'specials' => array(
				array( __( 'Yorkshire sirloin roast', 'pumpmedya-sites' ), __( 'Two Yorkshire puddings, duck-fat potatoes', 'pumpmedya-sites' ), __( '£21.50', 'pumpmedya-sites' ) ),
				array( __( 'Roast pork belly', 'pumpmedya-sites' ), __( 'Crackling, apple sauce, cider gravy', 'pumpmedya-sites' ), __( '£19.50', 'pumpmedya-sites' ) ),
				array( __( 'Squash and lentil wellington', 'pumpmedya-sites' ), __( 'Vegan, vegetable gravy', 'pumpmedya-sites' ), __( '£17.50', 'pumpmedya-sites' ) ),
			),
		),
	);
}

/**
 * The chalkboard: one Details block per evening, Tuesday open.
 *
 * @return string
 */
function pumppress_sites_ember_chalkboard() {
	$days = array();
	foreach ( pumppress_sites_ember_board() as $index => $day ) {
		$rows = array();
		foreach ( $day['specials'] as $special ) {
			$rows[] = pumppress_sites_ember_row( $special[0], $special[2], $special[1], array(), true );
		}
		$attrs  = ( 0 === $index ? '"showContent":true,' : '' ) . '"className":"ember-day"';
		$days[] = '<!-- wp:details {' . $attrs . "} -->\n"
			. '<details class="wp-block-details ember-day"' . ( 0 === $index ? ' open' : '' ) . '><summary>' . pumppress_sites_text( $day['day'] . ' · ' . $day['headline'] ) . '</summary>'
			. pumppress_sites_ember_group( implode( "\n\n", $rows ), array( 'gap' => '14px' ) )
			. "</details>\n<!-- /wp:details -->";
	}

	$stripe = pumppress_sites_ember_group(
		'<!-- wp:spacer {"height":"6px"} -->' . "\n" . '<div style="height:6px" aria-hidden="true" class="wp-block-spacer"></div>' . "\n<!-- /wp:spacer -->",
		array(
			'gradient' => 'repeating-linear-gradient(90deg,#e08a2e 0 26px,#5a3b22 26px 52px)',
			'margin'   => array(
				'top'    => '0',
				'bottom' => '0',
			),
		)
	);

	$body = pumppress_sites_ember_group(
		pumppress_sites_join(
			array(
				pumppress_sites_ember_p(
					pumppress_sites_text( __( 'Chalked up this week', 'pumpmedya-sites' ) ),
					array(
						'color' => 'on-char-soft',
						'px'    => '12px',
						'ls'    => '0.2em',
						'tt'    => 'uppercase',
					)
				),
				implode( "\n\n", $days ),
				pumppress_sites_ember_p(
					pumppress_sites_text( __( 'Specials run until the kitchen sells out. Every dish above is cooked to order on the charcoal.', 'pumpmedya-sites' ) ),
					array(
						'color' => 'on-char-soft',
						'size'  => 'small',
					)
				),
			)
		),
		array(
			'class' => 'ember-board-body',
			'pad'   => array(
				'top'    => '22px',
				'bottom' => '28px',
				'left'   => '28px',
				'right'  => '28px',
			),
			'gap'   => '14px',
		)
	);

	$board = pumppress_sites_ember_group(
		$stripe . "\n\n" . $body,
		array(
			'class'  => 'ember-board',
			'radius' => '3px',
			'border' => array(
				'width' => '1px',
				'color' => 'var:preset|color|char-line',
				'style' => 'solid',
			),
			'bg'     => 'char-deep',
			'text'   => 'base',
			'gap'    => '0',
			'shadow' => '0 26px 60px #1d1a1759',
		)
	);

	return pumppress_sites_ember_group(
		pumppress_sites_ember_group( $board, array( 'align' => 'wide' ) ),
		array(
			'align'  => 'full',
			'class'  => 'ember-boardwrap',
			'margin' => array(
				'top'    => '0',
				'bottom' => '0',
			),
			'layout' => array( 'type' => 'constrained' ),
		)
	);
}

/**
 * Sunday sittings.
 *
 * @return array<int, array{0: string, 1: string, 2: string}> Time, note, places left.
 */
function pumppress_sites_ember_sittings() {
	return array(
		array( '12:00', __( 'First carve, quietest room', 'pumpmedya-sites' ), __( '14 places left', 'pumpmedya-sites' ) ),
		array( '13:30', __( 'Fire lit in the snug', 'pumpmedya-sites' ), __( '8 places left', 'pumpmedya-sites' ) ),
		array( '15:00', __( 'Late roast, pudding included', 'pumpmedya-sites' ), __( '22 places left', 'pumpmedya-sites' ) ),
		array( '16:30', __( 'Last sitting, kitchen closes at 17:00', 'pumpmedya-sites' ), __( '6 places left', 'pumpmedya-sites' ) ),
	);
}

/**
 * The Sunday roast counter as static cards plus a charcoal panel.
 *
 * @return string
 */
function pumppress_sites_ember_roast_counter() {
	$cards = array();
	foreach ( pumppress_sites_ember_sittings() as $sitting ) {
		$cards[] = pumppress_sites_ember_group(
			pumppress_sites_join(
				array(
					pumppress_sites_ember_group(
							pumppress_sites_ember_p(
								pumppress_sites_text( $sitting[0] ),
								array(
									'family' => 'display',
									'px'     => '24px',
									'weight' => '700',
									'lh'     => '1.1',
								)
							) . "\n\n" . pumppress_sites_paragraph( pumppress_sites_text( $sitting[1] ), 'muted', 'small' ),
							array(
								'gap'    => '16px',
								'layout' => array(
									'type'              => 'flex',
									'flexWrap'          => 'wrap',
									'verticalAlignment' => 'center',
								),
							)
						),
					pumppress_sites_ember_p(
						pumppress_sites_text( $sitting[2] ),
						array(
							'color'  => 'brown',
							'px'     => '13px',
							'weight' => '700',
							'ls'     => '0.06em',
							'tt'     => 'uppercase',
						)
					),
				)
			),
			array(
				'class'  => 'ember-sitting',
				'radius' => '3px',
				'sides'  => array(
					'top'    => array(
						'color' => 'var:preset|color|line',
						'style' => 'solid',
						'width' => '1px',
					),
					'right'  => array(
						'color' => 'var:preset|color|line',
						'style' => 'solid',
						'width' => '1px',
					),
					'bottom' => array(
						'color' => 'var:preset|color|line',
						'style' => 'solid',
						'width' => '1px',
					),
					'left'   => array(
						'color' => 'var:preset|color|accent',
						'style' => 'solid',
						'width' => '4px',
					),
				),
				'pad'    => array(
					'top'    => '16px',
					'bottom' => '16px',
					'left'   => '18px',
					'right'  => '18px',
				),
				'bg'     => 'paper',
				'gap'    => '16px',
				'layout' => array(
					'type'              => 'flex',
					'flexWrap'          => 'wrap',
					'justifyContent'    => 'space-between',
					'verticalAlignment' => 'center',
				),
			)
		);
	}

	$panel = pumppress_sites_ember_group(
		pumppress_sites_join(
			array(
				pumppress_sites_ember_p(
					pumppress_sites_text( __( 'Roasts are £17.50 to £21.50. Half roasts for under twelves at £11.00. We hold your table for fifteen minutes.', 'pumpmedya-sites' ) ),
					array(
						'color' => 'on-char',
						'size'  => 'small',
					)
				),
				pumppress_sites_buttons(
					array(
						pumppress_sites_ember_button( __( 'Book a Sunday sitting', 'pumpmedya-sites' ), pumppress_sites_ember_url( 'find-us' ) ),
						pumppress_sites_ember_button( pumppress_sites_ember_phone(), pumppress_sites_ember_phone_href(), 'ghost' ),
					),
					'30'
				),
			)
		),
		array(
			'radius' => '3px',
			'pad'    => array(
				'top'    => '26px',
				'bottom' => '26px',
				'left'   => '26px',
				'right'  => '26px',
			),
			'bg'     => 'char',
			'text'   => 'base',
			'gap'    => '14px',
		)
	);

	return pumppress_sites_columns(
		pumppress_sites_ember_group( implode( "\n\n", $cards ), array( 'gap' => '10px' ) ),
		$panel,
		'56%'
	);
}

/**
 * Events this month.
 *
 * @return array<int, array{0: string, 1: string, 2: string, 3: string, 4: string, 5: string}> Date, day, title, time, body, price.
 */
function pumppress_sites_ember_events() {
	return array(
		array( '2', __( 'Tue', 'pumpmedya-sites' ), __( 'Quiz night', 'pumpmedya-sites' ), __( '20:00', 'pumpmedya-sites' ), __( 'Six rounds, teams of up to six, cash prize and a bar tab for second.', 'pumpmedya-sites' ), __( '2.00 a head', 'pumpmedya-sites' ) ),
		array( '4', __( 'Thu', 'pumpmedya-sites' ), __( 'Steak club', 'pumpmedya-sites' ), __( 'from 18:00', 'pumpmedya-sites' ), __( 'Ribeye for two, a side each and a glass of Malbec.', 'pumpmedya-sites' ), __( '54.00 for two', 'pumpmedya-sites' ) ),
		array( '5', __( 'Fri', 'pumpmedya-sites' ), __( 'Live music, the Stray Trio', 'pumpmedya-sites' ), __( '21:00', 'pumpmedya-sites' ), __( 'Jazz standards in the front bar. No ticket, come early for a seat.', 'pumpmedya-sites' ), __( 'Free', 'pumpmedya-sites' ) ),
		array( '7', __( 'Sun', 'pumpmedya-sites' ), __( 'Roast and records', 'pumpmedya-sites' ), __( '12:00', 'pumpmedya-sites' ), __( 'Vinyl on the counter, roasts until the board is empty.', 'pumpmedya-sites' ), __( 'Roasts from 17.50', 'pumpmedya-sites' ) ),
		array( '11', __( 'Thu', 'pumpmedya-sites' ), __( 'Brewery tap takeover', 'pumpmedya-sites' ), __( '18:00', 'pumpmedya-sites' ), __( 'Four guest casks from a Nidderdale brewery, the brewer on the bar.', 'pumpmedya-sites' ), __( 'Free entry', 'pumpmedya-sites' ) ),
		array( '14', __( 'Sun', 'pumpmedya-sites' ), __( 'Supper club, one long table', 'pumpmedya-sites' ), __( '18:30', 'pumpmedya-sites' ), __( 'Four courses, twenty seats, menu written that morning.', 'pumpmedya-sites' ), __( '38.00 a head', 'pumpmedya-sites' ) ),
	);
}

/**
 * Event cards on a charcoal section.
 *
 * @param int $count Number of events from the top.
 * @param int $cols  Grid columns.
 * @return string
 */
function pumppress_sites_ember_event_cards( $count, $cols ) {
	$out = array();
	foreach ( array_slice( pumppress_sites_ember_events(), 0, $count ) as $event ) {
		$when = pumppress_sites_ember_group(
			pumppress_sites_ember_p(
				pumppress_sites_text( $event[0] ),
				array(
					'color'  => 'accent',
					'family' => 'display',
					'px'     => '34px',
					'weight' => '700',
					'lh'     => '1',
				)
			) . "\n\n" . pumppress_sites_ember_p(
				pumppress_sites_text( $event[1] ),
				array(
					'color' => 'accent',
					'px'    => '12px',
					'ls'    => '0.18em',
					'tt'    => 'uppercase',
				)
			),
			array(
				'gap'    => '8px',
				'layout' => array(
					'type'              => 'flex',
					'flexWrap'          => 'nowrap',
					'verticalAlignment' => 'bottom',
				),
			)
		);

		$meta = pumppress_sites_ember_group(
			pumppress_sites_ember_p(
				pumppress_sites_text( $event[3] ),
				array(
					'color' => 'on-char-soft',
					'px'    => '13px',
					'ls'    => '0.06em',
					'tt'    => 'uppercase',
				)
			) . "\n\n" . pumppress_sites_ember_p(
				pumppress_sites_text( $event[5] ),
				array(
					'color'  => 'accent',
					'px'     => '13px',
					'weight' => '700',
					'ls'     => '0.06em',
					'tt'     => 'uppercase',
				)
			),
			array(
				'sides'  => array(
					'top' => array(
						'color' => 'var:preset|color|char-line',
						'style' => 'dotted',
						'width' => '1px',
					),
				),
				'margin' => array( 'top' => '6px' ),
				'pad'    => array( 'top' => '12px' ),
				'gap'    => '12px',
				'layout' => array(
					'type'           => 'flex',
					'flexWrap'       => 'wrap',
					'justifyContent' => 'space-between',
				),
			)
		);

		$out[] = pumppress_sites_ember_group(
			pumppress_sites_join(
				array(
					$when,
					pumppress_sites_ember_h( $event[2], 3, '', '21px' ),
					pumppress_sites_paragraph( pumppress_sites_text( $event[4] ), 'on-char-soft', 'small' ),
					$meta,
				)
			),
			array(
				'class'  => 'ember-event',
				'radius' => '3px',
				'border' => array(
					'width' => '1px',
					'color' => 'var:preset|color|char-line',
					'style' => 'solid',
				),
				'pad'    => array(
					'top'    => '22px',
					'bottom' => '22px',
					'left'   => '22px',
					'right'  => '22px',
				),
				'bg'     => 'char-card',
				'text'   => 'base',
				'gap'    => '8px',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), $cols, '15rem', '50', '16px' );
}

/**
 * Reviews with the star row.
 *
 * @return string
 */
function pumppress_sites_ember_reviews() {
	$reviews = array(
		array( __( 'We booked the 13:30 roast for eight and they held the snug for us. Beef pink, potatoes proper, gravy in a jug you could refill.', 'pumpmedya-sites' ), __( 'Helen R., Harrogate', 'pumpmedya-sites' ) ),
		array( __( 'Steak club on a Thursday has become the thing we do. Ribeye carved at the table and nobody rushes you out of your seat.', 'pumpmedya-sites' ), __( 'Tom A., Knaresborough', 'pumpmedya-sites' ) ),
		array( __( 'Rang at six on a Friday with no booking. They found us two at the bar, food out in twenty minutes, best haddock I have had this year.', 'pumpmedya-sites' ), __( 'Priya S., Ripon', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $reviews as $review ) {
		$out[] = pumppress_sites_ember_group(
			pumppress_sites_join(
				array(
					pumppress_sites_ember_p(
						'★★★★★',
						array(
							'color' => 'accent',
							'px'    => '15px',
							'ls'    => '3px',
						)
					),
					pumppress_sites_ember_p(
						pumppress_sites_text( $review[0] ),
						array(
							'family' => 'display',
							'px'     => '19px',
							'weight' => '500',
							'lh'     => '1.45',
						)
					),
					pumppress_sites_ember_p(
						pumppress_sites_text( $review[1] ),
						array(
							'color' => 'subtle',
							'px'    => '13px',
							'ls'    => '0.1em',
							'tt'    => 'uppercase',
						)
					),
				)
			),
			array(
				'sides' => array(
					'top' => array(
						'color' => 'var:preset|color|accent',
						'style' => 'solid',
						'width' => '2px',
					),
				),
				'pad'   => array( 'top' => '20px' ),
				'gap'   => '12px',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '16rem', '50', 'var:preset|spacing|50' );
}

/**
 * Badge row.
 *
 * @param string[] $badges Labels.
 * @param bool     $dark   Dark section.
 * @return string
 */
function pumppress_sites_ember_badges( array $badges, $dark = false ) {
	$out = array();
	foreach ( $badges as $badge ) {
		$out[] = pumppress_sites_ember_group(
			pumppress_sites_ember_p(
				pumppress_sites_text( $badge ),
				array(
					'color' => $dark ? 'on-char' : 'muted',
					'px'    => '13px',
					'ls'    => '0.04em',
					'lh'    => '1.4',
				)
			),
			array(
				'radius' => '999px',
				'border' => array(
					'width' => '1px',
					'color' => $dark ? 'var:preset|color|char-line' : 'var:preset|color|line',
					'style' => 'solid',
				),
				'pad'    => array(
					'top'    => '9px',
					'bottom' => '9px',
					'left'   => '14px',
					'right'  => '14px',
				),
				'bg'     => $dark ? '' : 'paper',
			)
		);
	}

	return pumppress_sites_ember_group(
		implode( "\n\n", $out ),
		array(
			'margin' => array( 'top' => 'var:preset|spacing|50' ),
			'gap'    => '10px',
			'layout' => array(
				'type'     => 'flex',
				'flexWrap' => 'wrap',
			),
		)
	);
}

/**
 * The venue badges.
 *
 * @return string[]
 */
function pumppress_sites_ember_badge_list() {
	return array(
		__( 'Cask Marque accredited', 'pumpmedya-sites' ),
		__( 'Food hygiene rating 5', 'pumpmedya-sites' ),
		__( 'Yorkshire beef, hung 35 days', 'pumpmedya-sites' ),
		__( 'Dog friendly in the snug', 'pumpmedya-sites' ),
	);
}

/**
 * The three things that have not changed.
 *
 * @return string
 */
function pumppress_sites_ember_story() {
	$story = array(
		array( __( 'The fire came first', 'pumpmedya-sites' ), __( 'The chimney in the snug has been drawing since 1871. We rebuilt the room around it in 2019 and left the bricks exactly where they were.', 'pumpmedya-sites' ) ),
		array( __( 'One farm, one butcher', 'pumpmedya-sites' ), __( 'Beef comes from a single herd in the Dales and hangs 35 days in our own fridge. We break the sides down here every Monday.', 'pumpmedya-sites' ) ),
		array( __( 'Charcoal, not gas', 'pumpmedya-sites' ), __( 'The grill burns British lumpwood and takes two hours to come up to temperature. That is why the kitchen opens at noon and not before.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $story as $item ) {
		$out[] = pumppress_sites_ember_group(
			pumppress_sites_join(
				array(
					pumppress_sites_heading( $item[0], 3 ),
					pumppress_sites_paragraph( pumppress_sites_text( $item[1] ), 'muted', 'small' ),
				)
			),
			array(
				'sides' => array(
					'left' => array(
						'color' => 'var:preset|color|accent',
						'style' => 'solid',
						'width' => '3px',
					),
				),
				'pad'   => array( 'left' => '18px' ),
				'gap'   => '10px',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '14rem', '50', 'var:preset|spacing|50' );
}

/**
 * Small caps line for roles, labels and details.
 *
 * @param string $text  Text.
 * @param string $color Palette slug.
 * @param string $px    Font size.
 * @param string $ls    Letter spacing.
 * @return string
 */
function pumppress_sites_ember_label( $text, $color = 'subtle', $px = '12px', $ls = '0.14em' ) {
	return pumppress_sites_ember_p(
		pumppress_sites_text( $text ),
		array(
			'color'  => $color,
			'px'     => $px,
			'weight' => '700',
			'ls'     => $ls,
			'tt'     => 'uppercase',
		)
	);
}

/**
 * Hero: full width cover with centred text, buttons and proof numbers.
 *
 * @return string
 */
function pumppress_sites_ember_hero() {
	$proof = array();
	foreach (
		array(
			array( '4.8', __( '1043 Google reviews', 'pumpmedya-sites' ) ),
			array( '35', __( 'days on the beef', 'pumpmedya-sites' ) ),
			array( '96', __( 'covers across four rooms', 'pumpmedya-sites' ) ),
		) as $fact
	) {
		$proof[] = pumppress_sites_ember_group(
			pumppress_sites_ember_p(
				pumppress_sites_text( $fact[0] ),
				array(
					'color'  => 'accent',
					'family' => 'display',
					'px'     => '21px',
					'weight' => '700',
					'lh'     => '1',
				)
			) . "\n\n" . pumppress_sites_ember_p(
				pumppress_sites_text( $fact[1] ),
				array(
					'color' => 'on-char-soft',
					'px'    => '13px',
					'ls'    => '0.12em',
					'tt'    => 'uppercase',
					'lh'    => '1',
				)
			),
			array(
				'gap'    => '8px',
				'layout' => array(
					'type'              => 'flex',
					'flexWrap'          => 'nowrap',
					'verticalAlignment' => 'bottom',
				),
			)
		);
	}

	$text = pumppress_sites_join(
		array(
			pumppress_sites_eyebrow( __( 'Cold Bath Road, Harrogate · since 1871', 'pumpmedya-sites' ), 'accent' ),
			'<!-- wp:heading {"level":1,"textColor":"base","fontSize":"xxx-large"} -->' . "\n"
				. '<h1 class="wp-block-heading has-base-color has-text-color has-xxx-large-font-size">' . esc_html__( 'A charcoal grill, four cask lines and', 'pumpmedya-sites' ) . ' <mark style="background-color:transparent" class="has-inline-color has-accent-color"><em>' . esc_html__( 'a table that is actually yours.', 'pumpmedya-sites' ) . "</em></mark></h1>\n<!-- /wp:heading -->",
			pumppress_sites_lead( __( 'We hold your table for a full evening, not ninety minutes. Beef is hung 35 days and cooked over British lumpwood. The fire in the snug is lit from the first cold week in October.', 'pumpmedya-sites' ), 'on-char' ),
			pumppress_sites_buttons(
				array(
					pumppress_sites_ember_button( __( 'Book a table', 'pumpmedya-sites' ), pumppress_sites_ember_url( 'find-us' ) ),
					pumppress_sites_ember_button( __( 'Read the menu', 'pumpmedya-sites' ), pumppress_sites_ember_url( 'menu' ), 'ghost' ),
				),
				'40'
			),
			pumppress_sites_ember_group(
				implode( "\n\n", $proof ),
				array(
					'margin' => array( 'top' => 'var:preset|spacing|50' ),
					'gap'    => '14px 34px',
					'layout' => array(
						'type'           => 'flex',
						'flexWrap'       => 'wrap',
						'justifyContent' => 'center',
					),
				)
			),
		)
	);

	$gradient = 'linear-gradient(180deg,rgba(29,26,23,0.78) 0%,rgba(29,26,23,0.62) 45%,rgba(29,26,23,0.94) 100%)';
	$image    = esc_url( pumppress_sites_ember_img( 'hero.svg' ) );

	return '<!-- wp:cover {"url":"' . $image . '","minHeight":88,"minHeightUnit":"vh","customGradient":"' . $gradient . '","align":"full","className":"ember-hero","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-cover alignfull ember-hero" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--80);min-height:88vh"><img class="wp-block-cover__image-background" alt="" src="' . $image . '" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient" style="background:' . $gradient . '"></span><div class="wp-block-cover__inner-container">'
		. "<!-- wp:group {\"align\":\"wide\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group alignwide\">" . $text . "</div>\n<!-- /wp:group -->"
		. "</div></div>\n<!-- /wp:cover -->";
}

/**
 * The four rooms.
 *
 * @return array<int, array{0: string, 1: string, 2: string, 3: string}> Name, seats, text, image file.
 */
function pumppress_sites_ember_rooms() {
	return array(
		array( __( 'The front bar', 'pumpmedya-sites' ), __( 'Standing room and 24 seats', 'pumpmedya-sites' ), __( 'Four cask lines, the fire, dogs welcome. Walk-ins only, we keep it unbooked on purpose.', 'pumpmedya-sites' ), 'front-bar.svg' ),
		array( __( 'The snug', 'pumpmedya-sites' ), __( 'Seats 14', 'pumpmedya-sites' ), __( 'Low ceiling, one long table and two booths. Bookable for parties of eight and over.', 'pumpmedya-sites' ), 'snug.svg' ),
		array( __( 'The dining room', 'pumpmedya-sites' ), __( 'Seats 48', 'pumpmedya-sites' ), __( 'Open to the grill pass, so you can watch the charcoal. Roasts are served in here.', 'pumpmedya-sites' ), 'dining-room.svg' ),
		array( __( 'The yard', 'pumpmedya-sites' ), __( 'Seats 30', 'pumpmedya-sites' ), __( 'Heated and covered, strung with lights. First come, April to October.', 'pumpmedya-sites' ), 'yard.svg' ),
	);
}

/**
 * Room cards.
 *
 * @return string
 */
function pumppress_sites_ember_room_cards() {
	$out = array();
	foreach ( pumppress_sites_ember_rooms() as $room ) {
		$out[] = pumppress_sites_ember_group(
			pumppress_sites_join(
				array(
					pumppress_sites_ember_image( $room[3], $room[0], '16/10', '3px 3px 0 0' ),
					pumppress_sites_ember_group(
						pumppress_sites_join(
							array(
								pumppress_sites_heading( $room[0], 3 ),
								pumppress_sites_ember_label( $room[1], 'brown', '12px', '0.16em' ),
								pumppress_sites_paragraph( pumppress_sites_text( $room[2] ), 'muted', 'small' ),
							)
						),
						array(
							'pad' => array(
								'top'    => '20px',
								'bottom' => '24px',
								'left'   => '22px',
								'right'  => '22px',
							),
							'gap' => '8px',
						)
					),
				)
			),
			array(
				'class'  => 'ember-room',
				'radius' => '3px',
				'border' => array(
					'width' => '1px',
					'color' => 'var:preset|color|line',
					'style' => 'solid',
				),
				'bg'     => 'paper',
				'gap'    => '0',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 2, '20rem', '50', 'var:preset|spacing|50' );
}

/**
 * Gallery photos.
 *
 * @return array<int, array{0: string, 1: string}> Caption, image file.
 */
function pumppress_sites_ember_gallery() {
	return array(
		array( __( 'The front bar on a Friday', 'pumpmedya-sites' ), 'front-bar.svg' ),
		array( __( 'Sirloin, straight off the charcoal', 'pumpmedya-sites' ), 'steak.svg' ),
		array( __( 'The snug, fire lit', 'pumpmedya-sites' ), 'snug.svg' ),
		array( __( 'Four cask lines, two of them guests', 'pumpmedya-sites' ), 'taps.svg' ),
		array( __( 'The dining room before service', 'pumpmedya-sites' ), 'dining-room.svg' ),
		array( __( 'Wednesday, off the grill', 'pumpmedya-sites' ), 'grill.svg' ),
		array( __( 'The yard in summer', 'pumpmedya-sites' ), 'yard.svg' ),
		array( __( 'Friday music in the front bar', 'pumpmedya-sites' ), 'music.svg' ),
		array( __( 'Bread baked here every morning', 'pumpmedya-sites' ), 'bread.svg' ),
	);
}

/**
 * Photo tiles.
 *
 * @return string
 */
function pumppress_sites_ember_gallery_tiles() {
	$out = array();
	foreach ( pumppress_sites_ember_gallery() as $photo ) {
		$out[] = pumppress_sites_ember_group(
			pumppress_sites_ember_image( $photo[1], $photo[0], '4/3', '3px 3px 0 0' ) . "\n\n" . pumppress_sites_paragraph( pumppress_sites_text( $photo[0] ), 'muted', 'small' ),
			array(
				'class'  => 'ember-tile',
				'radius' => '3px',
				'border' => array(
					'width' => '1px',
					'color' => 'var:preset|color|line',
					'style' => 'solid',
				),
				'bg'     => 'paper',
				'gap'    => '0',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '16rem', '50', '16px' );
}
