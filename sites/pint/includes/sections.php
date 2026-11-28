<?php
/**
 * Pint: content and Pint specific sections used by the Pint patterns.
 *
 * Generic pieces (sections, headings, buttons, grids, columns, images) come
 * from the shared library in includes/blocks.php; this file holds only the
 * Pint content and its colour choices. Everything returns block markup in the
 * form the block editor saves, so a page opened and saved in the editor
 * without changes keeps the same content. Text is translatable and escaped
 * here; the patterns print the result.
 *
 * Pint is a fictional business. Every beer, person, price and name is
 * invented for the demo.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

if ( function_exists( 'pumppress_sites_pint_group' ) ) {
	return;
}

/**
 * Phone number shown on the site.
 *
 * @return string
 */
function pumppress_sites_pint_phone() {
	return '01952 470 118';
}

/**
 * Phone link.
 *
 * @return string
 */
function pumppress_sites_pint_phone_href() {
	return 'tel:+441952470118';
}

/**
 * Taproom email address.
 *
 * @return string
 */
function pumppress_sites_pint_email() {
	return 'taproom@ironbridgebrewing.example';
}

/**
 * Trade email address.
 *
 * @return string
 */
function pumppress_sites_pint_trade() {
	return 'trade@ironbridgebrewing.example';
}

/**
 * URL of an imported Pint page.
 *
 * @param string $page Page slug from site.json.
 * @return string
 */
function pumppress_sites_pint_url( $page ) {
	return pumppress_sites_page_url( 'pint', $page );
}

/**
 * Years brewing (since 2014).
 *
 * @return string
 */
function pumppress_sites_pint_years() {
	return (string) ( (int) gmdate( 'Y' ) - 2014 );
}

/**
 * Converts a spacing value from block attribute form to CSS.
 *
 * @param string $value Value such as 14px or var:preset|spacing|50.
 * @return string
 */
function pumppress_sites_pint_css( $value ) {
	if ( 0 === strpos( $value, 'var:preset|' ) ) {
		return 'var(--wp--preset--' . str_replace( '|', '--', substr( $value, 11 ) ) . ')';
	}
	return $value;
}

/**
 * Group block.
 *
 * @param string $inner Inner blocks.
 * @param array  $o {
 *     Optional.
 *
 *     @type string $align  full or wide.
 *     @type string $bg     Palette slug.
 *     @type string $color  Palette slug for the text.
 *     @type string $size   Font size preset slug.
 *     @type array  $border Sides (all, top, bottom, left) to array( width, style, colour slug ).
 *     @type string $radius Border radius.
 *     @type array  $pad    Padding top, right, bottom, left (only the keys given).
 *     @type mixed  $margin Top margin, or array( top, bottom ).
 *     @type string $gap    Block gap.
 *     @type string $layout Layout JSON, default is the default layout.
 *     @type string $class  Extra class.
 *     @type string $anchor HTML anchor.
 * }
 * @return string
 */
function pumppress_sites_pint_group( $inner, array $o = array() ) {
	$o = wp_parse_args(
		$o,
		array(
			'align'  => '',
			'bg'     => '',
			'color'  => '',
			'size'   => '',
			'border' => array(),
			'radius' => '',
			'pad'    => array(),
			'margin' => '',
			'gap'    => '',
			'layout' => '{"type":"default"}',
			'class'  => '',
			'anchor' => '',
		)
	);

	$style_attr = array();
	$css        = array();
	$has_border = false;

	if ( $o['border'] || $o['radius'] ) {
		$border_attr = array();
		foreach ( array( 'all', 'top', 'right', 'bottom', 'left' ) as $side ) {
			if ( empty( $o['border'][ $side ] ) ) {
				continue;
			}
			$b     = $o['border'][ $side ];
			$value = '{"color":"var:preset|color|' . $b[2] . '","style":"' . $b[1] . '","width":"' . $b[0] . '"}';
			if ( 'all' === $side ) {
				$border_attr[] = '"width":"' . $b[0] . '","color":"var:preset|color|' . $b[2] . '","style":"' . $b[1] . '"';
				$css[]         = 'border-color:var(--wp--preset--color--' . $b[2] . ')';
				$css[]         = 'border-style:' . $b[1];
				$css[]         = 'border-width:' . $b[0];
				$has_border    = true;
			} else {
				$border_attr[] = '"' . $side . '":' . $value;
				$css[]         = 'border-' . $side . '-color:var(--wp--preset--color--' . $b[2] . ')';
				$css[]         = 'border-' . $side . '-style:' . $b[1];
				$css[]         = 'border-' . $side . '-width:' . $b[0];
			}
		}
		if ( $o['radius'] ) {
			$border_attr[] = '"radius":"' . $o['radius'] . '"';
			$css[]         = 'border-radius:' . $o['radius'];
		}
		$style_attr[] = '"border":{' . implode( ',', $border_attr ) . '}';
	}

	$spacing = array();
	if ( '' !== $o['margin'] ) {
		$margin = (array) $o['margin'];
		$parts  = array( '"top":"' . $margin[0] . '"' );
		$css[]  = 'margin-top:' . pumppress_sites_pint_css( $margin[0] );
		if ( isset( $margin[1] ) ) {
			$parts[] = '"bottom":"' . $margin[1] . '"';
			$css[]   = 'margin-bottom:' . pumppress_sites_pint_css( $margin[1] );
		}
		$spacing[] = '"margin":{' . implode( ',', $parts ) . '}';
	}
	if ( $o['pad'] ) {
		$parts = array();
		foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {
			if ( isset( $o['pad'][ $side ] ) ) {
				$parts[] = '"' . $side . '":"' . $o['pad'][ $side ] . '"';
				$css[]   = 'padding-' . $side . ':' . pumppress_sites_pint_css( $o['pad'][ $side ] );
			}
		}
		$spacing[] = '"padding":{' . implode( ',', $parts ) . '}';
	}
	if ( '' !== $o['gap'] ) {
		$spacing[] = '"blockGap":"' . $o['gap'] . '"';
	}
	if ( $spacing ) {
		$style_attr[] = '"spacing":{' . implode( ',', $spacing ) . '}';
	}

	$attrs = array();
	if ( $o['align'] ) {
		$attrs[] = '"align":"' . $o['align'] . '"';
	}
	if ( $o['class'] ) {
		$attrs[] = '"className":"' . $o['class'] . '"';
	}
	if ( $style_attr ) {
		$attrs[] = '"style":{' . implode( ',', $style_attr ) . '}';
	}
	if ( $o['bg'] ) {
		$attrs[] = '"backgroundColor":"' . $o['bg'] . '"';
	}
	if ( $o['color'] ) {
		$attrs[] = '"textColor":"' . $o['color'] . '"';
	}
	if ( $o['size'] ) {
		$attrs[] = '"fontSize":"' . $o['size'] . '"';
	}
	$attrs[] = '"layout":' . $o['layout'];
	if ( $o['anchor'] ) {
		$attrs[] = '"anchor":"' . $o['anchor'] . '"';
	}

	$classes = array( 'wp-block-group' );
	if ( $o['align'] ) {
		$classes[] = 'align' . $o['align'];
	}
	if ( $o['class'] ) {
		$classes[] = $o['class'];
	}
	if ( $has_border ) {
		$classes[] = 'has-border-color';
	}
	if ( $o['color'] ) {
		$classes[] = 'has-' . $o['color'] . '-color';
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
	if ( $o['size'] ) {
		$classes[] = 'has-' . $o['size'] . '-font-size';
	}

	$id    = $o['anchor'] ? ' id="' . esc_attr( $o['anchor'] ) . '"' : '';
	$style = $css ? ' style="' . implode( ';', $css ) . '"' : '';

	return '<!-- wp:group {' . implode( ',', $attrs ) . "} -->\n<div class=\"" . implode( ' ', $classes ) . '"' . $id . $style . '>' . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Paragraph with Pint typography options.
 *
 * @param string $html Paragraph HTML, already escaped.
 * @param array  $o {
 *     Optional.
 *
 *     @type string $color   Palette slug.
 *     @type string $size    Font size preset slug.
 *     @type string $px      Custom font size.
 *     @type string $weight  Font weight.
 *     @type string $ls      Letter spacing.
 *     @type string $lh      Line height.
 *     @type bool   $upper   Uppercase.
 *     @type bool   $display Display font family.
 *     @type bool   $center  Centered text.
 * }
 * @return string
 */
function pumppress_sites_pint_p( $html, array $o = array() ) {
	$o = wp_parse_args(
		$o,
		array(
			'color'   => '',
			'size'    => '',
			'px'      => '',
			'weight'  => '',
			'ls'      => '',
			'lh'      => '',
			'upper'   => false,
			'display' => false,
			'center'  => false,
		)
	);

	$typo = array();
	$css  = array();
	if ( $o['px'] ) {
		$typo[] = '"fontSize":"' . $o['px'] . '"';
		$css[]  = 'font-size:' . $o['px'];
	}
	if ( $o['weight'] ) {
		$typo[] = '"fontWeight":"' . $o['weight'] . '"';
		$css[]  = 'font-weight:' . $o['weight'];
	}
	if ( $o['ls'] ) {
		$typo[] = '"letterSpacing":"' . $o['ls'] . '"';
		$css[]  = 'letter-spacing:' . $o['ls'];
	}
	if ( $o['lh'] ) {
		$typo[] = '"lineHeight":"' . $o['lh'] . '"';
		$css[]  = 'line-height:' . $o['lh'];
	}
	if ( $o['upper'] ) {
		$typo[] = '"textTransform":"uppercase"';
		$css[]  = 'text-transform:uppercase';
	}
	if ( $o['center'] ) {
		$typo[] = '"textAlign":"center"';
	}

	$attrs = array();
	$class = array();
	if ( $typo ) {
		$attrs[] = '"style":{"typography":{' . implode( ',', $typo ) . '}}';
	}
	if ( $o['center'] ) {
		$class[] = 'has-text-align-center';
	}
	if ( $o['color'] ) {
		$attrs[] = '"textColor":"' . $o['color'] . '"';
		$class[] = 'has-' . $o['color'] . '-color has-text-color';
	}
	if ( $o['size'] ) {
		$attrs[] = '"fontSize":"' . $o['size'] . '"';
	}
	if ( $o['display'] ) {
		$attrs[] = '"fontFamily":"display"';
		$class[] = 'has-display-font-family';
	}
	if ( $o['size'] ) {
		$class[] = 'has-' . $o['size'] . '-font-size';
	}

	$attrs = $attrs ? ' {' . implode( ',', $attrs ) . '}' : '';
	$class = $class ? ' class="' . implode( ' ', $class ) . '"' : '';
	$style = $css ? ' style="' . implode( ';', $css ) . '"' : '';

	return "<!-- wp:paragraph{$attrs} -->\n<p{$class}{$style}>" . $html . "</p>\n<!-- /wp:paragraph -->";
}

/**
 * Heading with Pint options.
 *
 * @param string $html  Heading HTML, already escaped.
 * @param int    $level Level.
 * @param array  $o {
 *     Optional.
 *
 *     @type string $color Palette slug.
 *     @type string $size  Font size preset slug.
 *     @type string $px    Custom font size.
 * }
 * @return string
 */
function pumppress_sites_pint_h( $html, $level = 2, array $o = array() ) {
	$o     = wp_parse_args(
		$o,
		array(
			'color' => '',
			'size'  => '',
			'px'    => '',
		)
	);
	$level = (int) $level;

	$attrs = array();
	$class = array( 'wp-block-heading' );
	$css   = array();
	if ( 2 !== $level ) {
		$attrs[] = '"level":' . $level;
	}
	if ( $o['px'] ) {
		$attrs[] = '"style":{"typography":{"fontSize":"' . $o['px'] . '"}}';
		$css[]   = 'font-size:' . $o['px'];
	}
	if ( $o['color'] ) {
		$attrs[] = '"textColor":"' . $o['color'] . '"';
		$class[] = 'has-' . $o['color'] . '-color has-text-color';
	}
	if ( $o['size'] ) {
		$attrs[] = '"fontSize":"' . $o['size'] . '"';
		$class[] = 'has-' . $o['size'] . '-font-size';
	}

	$attrs = $attrs ? ' {' . implode( ',', $attrs ) . '}' : '';
	$style = $css ? ' style="' . implode( ';', $css ) . '"' : '';

	return "<!-- wp:heading{$attrs} -->\n<h{$level} class=\"" . implode( ' ', $class ) . "\"{$style}>" . $html . "</h{$level}>\n<!-- /wp:heading -->";
}

/**
 * Heading HTML with a coloured second line, as in the Pint page titles.
 *
 * @param string $plain First line.
 * @param string $mark  Second line, in gold.
 * @param string $color Palette slug of the second line.
 * @return string
 */
function pumppress_sites_pint_title_html( $plain, $mark, $color = 'accent' ) {
	return pumppress_sites_text( $plain ) . '<br><mark style="background-color:transparent" class="has-inline-color has-' . $color . '-color">' . pumppress_sites_text( $mark ) . '</mark>';
}

/**
 * Details block (accordion item).
 *
 * @param string $summary Summary text.
 * @param string $inner   Inner blocks.
 * @param string $class   Extra class.
 * @return string
 */
function pumppress_sites_pint_details( $summary, $inner, $class = '' ) {
	$attrs = $class ? ' {"className":"' . $class . '"}' : '';

	return "<!-- wp:details{$attrs} -->\n<details class=\"wp-block-details" . ( $class ? ' ' . $class : '' ) . '"><summary>' . pumppress_sites_text( $summary ) . '</summary>' . $inner . "</details>\n<!-- /wp:details -->";
}

/**
 * List with a gold square in front of every item.
 *
 * @param string[] $items Items.
 * @param string   $class List class: pint-perks or pint-ticks.
 * @param string   $color Palette slug for the text or ''.
 * @return string
 */
function pumppress_sites_pint_list( array $items, $class = 'pint-perks', $color = '' ) {
	$li = array();
	foreach ( $items as $item ) {
		$li[] = "<!-- wp:list-item -->\n<li>" . pumppress_sites_text( $item ) . "</li>\n<!-- /wp:list-item -->";
	}

	$attrs = '{"className":"' . $class . '"' . ( $color ? ',"textColor":"' . $color . '"' : '' ) . '}';
	$cls   = 'wp-block-list ' . $class . ( $color ? ' has-' . $color . '-color has-text-color' : '' );

	return '<!-- wp:list ' . $attrs . " -->\n<ul class=\"" . $cls . '">' . implode( "\n\n", $li ) . "</ul>\n<!-- /wp:list -->";
}

/**
 * Pint button styles on top of the shared button.
 *
 * @param string $text  Label.
 * @param string $url   Link.
 * @param string $style gold, black, line (black outline) or line-gold (cream text, gold outline).
 * @return string
 */
function pumppress_sites_pint_button( $text, $url, $style = 'gold' ) {
	$styles = array(
		'gold'      => array(),
		'black'     => array(
			'background' => 'contrast',
			'color'      => 'base',
		),
		'line'      => array( 'outline' => true ),
		'line-gold' => array(
			'color'   => 'base',
			'outline' => true,
			'border'  => '#d4a017',
		),
	);

	return pumppress_sites_button( $text, $url, isset( $styles[ $style ] ) ? $styles[ $style ] : array() );
}

/**
 * Buttons row with an optional class.
 *
 * @param string[] $buttons Button markup.
 * @param string   $margin  Top margin spacing preset slug.
 * @param string   $class   Extra class or ''.
 * @return string
 */
function pumppress_sites_pint_buttons( array $buttons, $margin = '40', $class = '' ) {
	$attrs = ( $class ? '"className":"' . $class . '",' : '' ) . '"style":{"spacing":{"margin":{"top":"var:preset|spacing|' . $margin . '"}}}';

	return '<!-- wp:buttons {' . $attrs . '} -->' . "\n"
		. '<div class="wp-block-buttons' . ( $class ? ' ' . $class : '' ) . '" style="margin-top:var(--wp--preset--spacing--' . $margin . ')">' . implode( "\n\n", $buttons ) . "</div>\n<!-- /wp:buttons -->";
}

/**
 * Image block for a Pint image.
 *
 * @param string $file  File in images/.
 * @param string $alt   Alt text.
 * @param string $ratio Aspect ratio.
 * @return string
 */
function pumppress_sites_pint_image( $file, $alt, $ratio = '4/3' ) {
	return pumppress_sites_image( 'pint', $file, $alt, $ratio );
}

/**
 * Full width section with a wide inner column; contrast is the black one.
 *
 * @param string $inner  Inner blocks.
 * @param string $bg     Palette slug or ''.
 * @param bool   $tight  No top padding (follows a section of the same colour).
 * @param string $anchor HTML anchor or ''.
 * @return string
 */
function pumppress_sites_pint_section( $inner, $bg = '', $tight = false, $anchor = '' ) {
	return pumppress_sites_pint_group(
		pumppress_sites_pint_group( $inner, array( 'align' => 'wide' ) ),
		array(
			'align'  => 'full',
			'bg'     => $bg,
			'color'  => 'contrast' === $bg ? 'base' : '',
			'margin' => array( '0', '0' ),
			'pad'    => array(
				'top'    => $tight ? '0' : 'var:preset|spacing|70',
				'bottom' => 'var:preset|spacing|70',
			),
			'layout' => '{"type":"constrained"}',
			'anchor' => $anchor,
		)
	);
}

/**
 * Eyebrow, heading and lead, light or on the black ground.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   Heading.
 * @param string $lead    Lead or ''.
 * @param bool   $dark    On black.
 * @return string
 */
function pumppress_sites_pint_intro( $eyebrow, $title, $lead = '', $dark = false ) {
	return pumppress_sites_join(
		array(
			pumppress_sites_eyebrow( $eyebrow, $dark ? 'accent' : 'accent-deep' ),
			pumppress_sites_heading( $title ),
			$lead ? pumppress_sites_lead( $lead, $dark ? 'on-dark' : 'muted' ) : '',
		)
	);
}

/**
 * Section head: eyebrow and heading on the left, a note or a button on the right.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   Heading.
 * @param string $right   Right hand block markup or ''.
 * @return string
 */
function pumppress_sites_pint_head( $eyebrow, $title, $right = '' ) {
	return pumppress_sites_pint_group(
		pumppress_sites_join(
			array(
				pumppress_sites_pint_group(
					pumppress_sites_join(
						array(
							pumppress_sites_eyebrow( $eyebrow, 'accent-deep' ),
							pumppress_sites_heading( $title ),
						)
					)
				),
				$right,
			)
		),
		array(
			'class'  => 'pint-head',
			'gap'    => '24px',
			'layout' => '{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}',
		)
	);
}

/**
 * Small right hand note of a section head.
 *
 * @param string[] $lines Lines, joined by line breaks.
 * @return string
 */
function pumppress_sites_pint_note( array $lines ) {
	$html = array();
	foreach ( $lines as $line ) {
		$html[] = pumppress_sites_text( $line );
	}

	return pumppress_sites_paragraph( implode( '<br>', $html ), 'subtle', 'small' );
}

/**
 * Black page header for inner pages: eyebrow, title with a gold second line, lead.
 *
 * @param string $eyebrow    Eyebrow.
 * @param string $title_html H1 HTML.
 * @param string $lead       Lead.
 * @return string
 */
function pumppress_sites_pint_page_header( $eyebrow, $title_html, $lead ) {
	$inner = pumppress_sites_join(
		array(
			pumppress_sites_eyebrow( $eyebrow, 'accent-deep' ),
			pumppress_sites_pint_h( $title_html, 1 ),
			pumppress_sites_lead( $lead, 'on-dark' ),
		)
	);

	return pumppress_sites_pint_group(
		pumppress_sites_pint_group( $inner, array( 'align' => 'wide' ) ),
		array(
			'align'  => 'full',
			'bg'     => 'contrast',
			'color'  => 'base',
			'border' => array( 'bottom' => array( '3px', 'solid', 'accent' ) ),
			'margin' => array( '0', '0' ),
			'pad'    => array(
				'top'    => 'var:preset|spacing|60',
				'bottom' => 'var:preset|spacing|60',
			),
			'layout' => '{"type":"constrained"}',
		)
	);
}

/**
 * Gold closing band with a heading and a black button.
 *
 * @param string $title  Heading.
 * @param string $label  Button label.
 * @param string $url    Button link.
 * @return string
 */
function pumppress_sites_pint_band( $title, $label, $url ) {
	$inner = pumppress_sites_pint_group(
		pumppress_sites_join(
			array(
				pumppress_sites_pint_h( pumppress_sites_text( $title ), 2, array( 'size' => 'band' ) ),
				pumppress_sites_pint_buttons( array( pumppress_sites_pint_button( $label, $url, 'black' ) ), '0', 'pint-lg' ),
			)
		),
		array(
			'align'  => 'wide',
			'gap'    => 'var:preset|spacing|50',
			'layout' => '{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}',
		)
	);

	return pumppress_sites_pint_group(
		$inner,
		array(
			'align'  => 'full',
			'class'  => 'pint-band',
			'bg'     => 'accent',
			'color'  => 'contrast',
			'border' => array(
				'top'    => array( '3px', 'solid', 'contrast' ),
				'bottom' => array( '3px', 'solid', 'contrast' ),
			),
			'margin' => array( '0', '0' ),
			'pad'    => array(
				'top'    => 'var:preset|spacing|60',
				'bottom' => 'var:preset|spacing|60',
			),
			'layout' => '{"type":"constrained"}',
		)
	);
}

/**
 * The six core beers.
 *
 * @return array<int, array<string, mixed>>
 */
function pumppress_sites_pint_beers() {
	return array(
		array(
			'slug'  => 'coalport-pale',
			'name'  => __( 'Coalport Pale', 'pumpmedya-sites' ),
			'style' => __( 'Pale ale', 'pumpmedya-sites' ),
			'abv'   => '4.2%',
			'ibu'   => '30',
			'malt'  => __( 'Maris Otter, wheat', 'pumpmedya-sites' ),
			'hops'  => __( 'Citra, Amarillo', 'pumpmedya-sites' ),
			'notes' => __( 'Grapefruit and pine over a soft malt base, finishing dry. The one we sell most of, by a distance.', 'pumpmedya-sites' ),
			'food'  => __( 'Fish and chips, or a cheese toastie', 'pumpmedya-sites' ),
			'can'   => 'can-pale',
			'ink'   => 'contrast',
			'price' => __( '£3.20', 'pumpmedya-sites' ),
			'vegan' => true,
		),
		array(
			'slug'  => 'wrekin-bitter',
			'name'  => __( 'Wrekin Bitter', 'pumpmedya-sites' ),
			'style' => __( 'Best bitter', 'pumpmedya-sites' ),
			'abv'   => '3.8%',
			'ibu'   => '26',
			'malt'  => __( 'Maris Otter, crystal', 'pumpmedya-sites' ),
			'hops'  => __( 'Fuggles, East Kent Goldings', 'pumpmedya-sites' ),
			'notes' => __( 'Toast and orange marmalade, a gentle bitterness and a short finish. Brewed to the recipe we opened with.', 'pumpmedya-sites' ),
			'food'  => __( 'Sunday roast, or a pork pie', 'pumpmedya-sites' ),
			'can'   => 'can-bitter',
			'ink'   => 'surface',
			'price' => __( '£3.20', 'pumpmedya-sites' ),
			'vegan' => true,
		),
		array(
			'slug'  => 'severn-gorge-ipa',
			'name'  => __( 'Severn Gorge IPA', 'pumpmedya-sites' ),
			'style' => __( 'Modern IPA', 'pumpmedya-sites' ),
			'abv'   => '5.6%',
			'ibu'   => '45',
			'malt'  => __( 'Pale malt, oats', 'pumpmedya-sites' ),
			'hops'  => __( 'Mosaic, Nelson Sauvin', 'pumpmedya-sites' ),
			'notes' => __( 'Mango and gooseberry up front, a firm bitter edge behind it. Double dry hopped in tank for four days.', 'pumpmedya-sites' ),
			'food'  => __( 'Anything with chilli in it', 'pumpmedya-sites' ),
			'can'   => 'can-ipa',
			'ink'   => 'surface',
			'price' => __( '£4.10', 'pumpmedya-sites' ),
			'vegan' => true,
		),
		array(
			'slug'  => 'ironmaster-stout',
			'name'  => __( 'Ironmaster Stout', 'pumpmedya-sites' ),
			'style' => __( 'Export stout', 'pumpmedya-sites' ),
			'abv'   => '5.9%',
			'ibu'   => '40',
			'malt'  => __( 'Roasted barley, chocolate malt', 'pumpmedya-sites' ),
			'hops'  => __( 'Challenger', 'pumpmedya-sites' ),
			'notes' => __( 'Cocoa nib and cold brew coffee from a roaster two miles up the road. Thick head, long dry finish.', 'pumpmedya-sites' ),
			'food'  => __( 'Oysters, or a chocolate pudding', 'pumpmedya-sites' ),
			'can'   => 'can-stout',
			'ink'   => 'base',
			'price' => __( '£4.10', 'pumpmedya-sites' ),
			'vegan' => false,
		),
		array(
			'slug'  => 'blists-hill-lager',
			'name'  => __( 'Blists Hill Lager', 'pumpmedya-sites' ),
			'style' => __( 'Helles lager', 'pumpmedya-sites' ),
			'abv'   => '4.4%',
			'ibu'   => '20',
			'malt'  => __( 'Pilsner malt', 'pumpmedya-sites' ),
			'hops'  => __( 'Hallertau Mittelfruh', 'pumpmedya-sites' ),
			'notes' => __( 'Lagered for eight weeks because there is no shortcut. Bread crust, lemon zest, clean enough to drink two.', 'pumpmedya-sites' ),
			'food'  => __( 'Schnitzel, or salted almonds', 'pumpmedya-sites' ),
			'can'   => 'can-lager',
			'ink'   => 'surface',
			'price' => __( '£3.60', 'pumpmedya-sites' ),
			'vegan' => true,
		),
		array(
			'slug'  => 'bedlam-red-rye',
			'name'  => __( 'Bedlam Red Rye', 'pumpmedya-sites' ),
			'style' => __( 'Red rye ale', 'pumpmedya-sites' ),
			'abv'   => '5.0%',
			'ibu'   => '35',
			'malt'  => __( 'Rye, caramalt', 'pumpmedya-sites' ),
			'hops'  => __( 'Chinook', 'pumpmedya-sites' ),
			'notes' => __( 'Peppery rye and red berry, darker than it looks in the glass. Our autumn beer that stayed on all year.', 'pumpmedya-sites' ),
			'food'  => __( 'Smoked brisket, or aged cheddar', 'pumpmedya-sites' ),
			'can'   => 'can-rye',
			'ink'   => 'surface',
			'price' => __( '£3.80', 'pumpmedya-sites' ),
			'vegan' => true,
		),
	);
}

/**
 * Pour picture with the label strip in the beer's print colour.
 *
 * @param array  $beer Beer from pumppress_sites_pint_beers().
 * @param string $size sm (home) or md (shop).
 * @return string
 */
function pumppress_sites_pint_can( array $beer, $size = 'sm' ) {
	$small = 'sm' === $size;

	$parts = array(
		pumppress_sites_pint_p(
			pumppress_sites_text( $beer['name'] ),
			array(
				'px'      => $small ? '11px' : '14px',
				'lh'      => '0.92',
				'upper'   => true,
				'display' => true,
				'center'  => true,
			)
		),
	);
	if ( ! $small ) {
		$parts[] = pumppress_sites_pint_p(
			pumppress_sites_text( $beer['style'] ),
			array(
				'px'     => '8px',
				'weight' => '700',
				'ls'     => '0.12em',
				'upper'  => true,
				'center' => true,
			)
		);
	}
	$parts[] = pumppress_sites_pint_p(
		pumppress_sites_text( $beer['abv'] ),
		array(
			'px'      => $small ? '12px' : '14px',
			'display' => true,
			'center'  => true,
		)
	);

	$strip = pumppress_sites_pint_group(
		pumppress_sites_join( $parts ),
		array(
			'bg'     => $beer['can'],
			'color'  => $beer['ink'],
			'border' => array( 'top' => array( '3px', 'solid', 'contrast' ) ),
			'pad'    => array(
				'top'    => '8px',
				'right'  => '6px',
				'bottom' => '9px',
				'left'   => '6px',
			),
			'gap'    => '2px',
			'layout' => '{"type":"flex","orientation":"vertical","justifyContent":"center"}',
		)
	);

	/* translators: %s: beer name. */
	$alt = sprintf( __( '%s, poured', 'pumpmedya-sites' ), $beer['name'] );

	return pumppress_sites_pint_group(
		pumppress_sites_pint_image( 'pour-' . $beer['slug'] . '.svg', $alt, '5/7' ) . "\n\n" . $strip,
		array(
			'class'  => 'pint-can pint-can-' . $size,
			'bg'     => 'contrast',
			'border' => array( 'all' => array( '3px', 'solid', 'contrast' ) ),
			'gap'    => '0',
		)
	);
}

/**
 * The beer cards: can on the left, text on the right.
 *
 * @param bool $full Shop version with malt, hops, food and the 440 ml price line.
 * @return string
 */
function pumppress_sites_pint_range( $full = false ) {
	$out = array();
	foreach ( pumppress_sites_pint_beers() as $beer ) {
		if ( $full ) {
			/* translators: 1: style, 2: ABV, 3: IBU, 4: Vegan or contains lactose. */
			$meta  = sprintf( __( '%1$s · %2$s · %3$s IBU · %4$s', 'pumpmedya-sites' ), $beer['style'], $beer['abv'], $beer['ibu'], $beer['vegan'] ? __( 'Vegan', 'pumpmedya-sites' ) : __( 'Contains lactose', 'pumpmedya-sites' ) );
			$title = pumppress_sites_text( $beer['name'] );
			$unit  = __( 'a 440 ml can', 'pumpmedya-sites' );
		} else {
			/* translators: 1: style, 2: ABV, 3: IBU. */
			$meta  = sprintf( __( '%1$s · %2$s · %3$s IBU', 'pumpmedya-sites' ), $beer['style'], $beer['abv'], $beer['ibu'] );
			$title = '<a href="' . esc_url( pumppress_sites_pint_url( 'shop' ) . '#' . $beer['slug'] ) . '">' . pumppress_sites_text( $beer['name'] ) . '</a>';
			$unit  = __( 'a can', 'pumpmedya-sites' );
		}

		$text = array(
			pumppress_sites_pint_h( $title, 3, array( 'px' => '22px' ) ),
			pumppress_sites_pint_p(
				pumppress_sites_text( $meta ),
				array(
					'color' => 'subtle',
					'px'    => '11px',
					'weight' => '700',
					'ls'    => '0.14em',
					'upper' => true,
				)
			),
			pumppress_sites_paragraph( pumppress_sites_text( $beer['notes'] ) ),
		);
		if ( $full ) {
			/* translators: 1: malt, 2: hops. */
			$text[] = pumppress_sites_pint_p( pumppress_sites_text( sprintf( __( 'Malt: %1$s. Hops: %2$s.', 'pumpmedya-sites' ), $beer['malt'], $beer['hops'] ) ), array( 'color' => 'subtle', 'px' => '14px' ) );
			/* translators: %s: food pairing. */
			$text[] = pumppress_sites_pint_p( pumppress_sites_text( sprintf( __( 'Drink it with: %s.', 'pumpmedya-sites' ), $beer['food'] ) ), array( 'color' => 'subtle', 'px' => '14px' ) );
		}
		$text[] = pumppress_sites_pint_group(
			pumppress_sites_join(
				array(
					pumppress_sites_pint_p( pumppress_sites_text( $beer['price'] ), array( 'px' => '24px', 'display' => true ) ),
					pumppress_sites_pint_p(
						pumppress_sites_text( $unit ),
						array(
							'color'  => 'subtle',
							'px'     => '12px',
							'weight' => '700',
							'ls'     => '0.12em',
							'upper'  => true,
						)
					),
				)
			),
			array(
				'gap'    => '8px',
				'layout' => '{"type":"flex","flexWrap":"nowrap","verticalAlignment":"bottom"}',
			)
		);

		$out[] = pumppress_sites_pint_group(
			pumppress_sites_pint_can( $beer, $full ? 'md' : 'sm' ) . "\n\n"
			. pumppress_sites_pint_group( pumppress_sites_join( $text ), array( 'class' => 'pint-text', 'gap' => '10px' ) ),
			array(
				'class'  => 'pint-beer',
				'bg'     => 'surface',
				'border' => array( 'all' => array( '3px', 'solid', 'contrast' ) ),
				'pad'    => array(
					'top'    => '22px',
					'right'  => '22px',
					'bottom' => '22px',
					'left'   => '22px',
				),
				'gap'    => '20px',
				'layout' => '{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}',
				'anchor' => $full ? $beer['slug'] : '',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '20rem', '50', '20px' );
}

/**
 * The four brew steps on the black ground.
 *
 * @return string
 */
function pumppress_sites_pint_steps() {
	$steps = array(
		array( __( 'Mash', 'pumpmedya-sites' ), __( 'Shropshire-grown Maris Otter, milled on site the morning we brew. Sixty six degrees for an hour, and no adjuncts we cannot spell.', 'pumpmedya-sites' ) ),
		array( __( 'Boil', 'pumpmedya-sites' ), __( 'Ninety minutes in a direct-fired copper. Bittering hops at the start, aroma hops in the whirlpool once it drops to eighty degrees.', 'pumpmedya-sites' ) ),
		array( __( 'Ferment', 'pumpmedya-sites' ), __( 'Our own house yeast, pitched warm and crashed cold. Five days for the lighter beers, fourteen for the stout, however long it takes.', 'pumpmedya-sites' ) ),
		array( __( 'Pack', 'pumpmedya-sites' ), __( 'Canned on a small in-line seamer at under two parts per million of oxygen, then date stamped on the base. Nothing leaves here pasteurised.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $steps as $index => $step ) {
		/* translators: %s: step number, such as 01. */
		$label = sprintf( __( 'Step %s', 'pumpmedya-sites' ), str_pad( (string) ( $index + 1 ), 2, '0', STR_PAD_LEFT ) );

		$out[] = pumppress_sites_pint_group(
			pumppress_sites_join(
				array(
					pumppress_sites_pint_p(
						pumppress_sites_text( $label ),
						array(
							'color'   => 'accent',
							'px'      => '15px',
							'ls'      => '0.2em',
							'upper'   => true,
							'display' => true,
						)
					),
					pumppress_sites_heading( $step[0], 3 ),
					pumppress_sites_pint_p( pumppress_sites_text( $step[1] ), array( 'color' => 'on-dark', 'size' => 'small' ) ),
				)
			),
			array(
				'border' => array( 'top' => array( '5px', 'solid', 'accent' ) ),
				'pad'    => array( 'top' => '18px' ),
				'gap'    => '10px',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 4, '14rem', '50', '20px' );
}

/**
 * The three ready-made cases.
 *
 * @return string
 */
function pumppress_sites_pint_packs() {
	$packs = array(
		array( __( 'Core Twelve', 'pumpmedya-sites' ), '£34', 12, '£2.83', __( 'Two of each core beer. The easiest way to find your favourite before you commit to a bigger case.', 'pumpmedya-sites' ), false ),
		array( __( 'Mixed Twenty-Four', 'pumpmedya-sites' ), '£62', 24, '£2.58', __( 'Four of each. That works out at £2.58 a can, which is less than the taproom charges for a half.', 'pumpmedya-sites' ), true ),
		array( __( 'Dark Six', 'pumpmedya-sites' ), '£21', 6, '£3.50', __( 'Three Ironmaster Stout, three Bedlam Red Rye. For the months when the heating goes on.', 'pumpmedya-sites' ), false ),
	);

	$out = array();
	foreach ( $packs as $pack ) {
		$best = $pack[5];

		/* translators: 1: number of cans, 2: price per can. */
		$per = sprintf( __( '%1$s cans, %2$s each', 'pumpmedya-sites' ), $pack[2], $pack[3] );
		/* translators: %s: case name in lower case. */
		$add = sprintf( __( 'Add %s', 'pumpmedya-sites' ), strtolower( $pack[0] ) );

		$parts = array();
		if ( $best ) {
			$parts[] = pumppress_sites_pint_group(
				pumppress_sites_pint_p(
					pumppress_sites_text( __( 'Best value', 'pumpmedya-sites' ) ),
					array(
						'px'     => '11px',
						'weight' => '700',
						'ls'     => '0.12em',
						'upper'  => true,
					)
				),
				array(
					'class'  => 'pint-flag',
					'bg'     => 'accent',
					'color'  => 'contrast',
					'border' => array( 'all' => array( '3px', 'solid', 'contrast' ) ),
					'pad'    => array(
						'top'    => '7px',
						'right'  => '12px',
						'bottom' => '7px',
						'left'   => '12px',
					),
				)
			);
		}
		$parts[] = pumppress_sites_heading( $pack[0], 3 );
		$parts[] = pumppress_sites_pint_group(
			pumppress_sites_join(
				array(
					pumppress_sites_pint_p( pumppress_sites_text( $pack[1] ), array( 'px' => '46px', 'lh' => '1', 'display' => true ) ),
					pumppress_sites_pint_p(
						pumppress_sites_text( $per ),
						array(
							'color'  => $best ? 'on-dark-soft' : 'subtle',
							'px'     => '12px',
							'weight' => '700',
							'ls'     => '0.12em',
							'upper'  => true,
						)
					),
				)
			),
			array( 'gap' => '8px' )
		);
		$parts[] = pumppress_sites_pint_p( pumppress_sites_text( $pack[4] ), array( 'size' => 'small' ) );
		$parts[] = pumppress_sites_buttons( array( pumppress_sites_pint_button( $add, pumppress_sites_pint_url( 'contact' ), $best ? 'line-gold' : 'line' ) ), '20' );

		$out[] = pumppress_sites_pint_group(
			pumppress_sites_join( $parts ),
			array(
				'class'  => $best ? 'pint-pack pint-pack-best' : 'pint-pack',
				'bg'     => $best ? 'contrast' : 'surface',
				'color'  => $best ? 'base' : '',
				'border' => array( 'all' => array( '3px', 'solid', 'contrast' ) ),
				'pad'    => array(
					'top'    => '26px',
					'right'  => '24px',
					'bottom' => '24px',
					'left'   => '24px',
				),
				'gap'    => '12px',
				'layout' => '{"type":"flex","orientation":"vertical","justifyContent":"stretch"}',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '18rem', '50', '20px' );
}

/**
 * Subscription perks.
 *
 * @return string[]
 */
function pumppress_sites_pint_perks() {
	return array(
		__( 'Ten per cent off every case, for as long as you stay', 'pumpmedya-sites' ),
		__( 'Free delivery, whatever the order is worth', 'pumpmedya-sites' ),
		__( 'First refusal on limited releases before they go public', 'pumpmedya-sites' ),
		__( 'Skip, pause or cancel from the email. No phone call, no notice period.', 'pumpmedya-sites' ),
	);
}

/**
 * The mixed case card: the six beers with their price and the subscription.
 *
 * @return string
 */
function pumppress_sites_pint_builder() {
	$rows = array();
	foreach ( pumppress_sites_pint_beers() as $beer ) {
		/* translators: 1: style, 2: ABV, 3: price. */
		$line = sprintf( __( '%1$s · %2$s · %3$s a can', 'pumpmedya-sites' ), $beer['style'], $beer['abv'], $beer['price'] );

		$rows[] = pumppress_sites_pint_group(
			pumppress_sites_pint_group(
				'',
				array(
					'class'  => 'pint-swatch',
					'bg'     => $beer['can'],
					'border' => array( 'all' => array( '2px', 'solid', 'contrast' ) ),
				)
			) . "\n\n"
			. pumppress_sites_pint_group(
				pumppress_sites_join(
					array(
						pumppress_sites_pint_p( pumppress_sites_text( $beer['name'] ), array( 'weight' => '700' ) ),
						pumppress_sites_pint_p( pumppress_sites_text( $line ), array( 'color' => 'subtle', 'px' => '13px' ) ),
					)
				),
				array( 'gap' => '0' )
			),
			array(
				'border' => array( 'bottom' => array( '1px', 'solid', 'line' ) ),
				'pad'    => array(
					'top'    => '14px',
					'bottom' => '14px',
				),
				'gap'    => '14px',
				'layout' => '{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}',
			)
		);
	}

	$head = pumppress_sites_pint_group(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Build a mixed case', 'pumpmedya-sites' ), 'accent-deep' ),
				pumppress_sites_heading( __( 'Any mix you like. Twelve or twenty four.', 'pumpmedya-sites' ), 3 ),
			)
		),
		array(
			'border' => array( 'bottom' => array( '3px', 'solid', 'contrast' ) ),
			'pad'    => array( 'bottom' => '18px' ),
			'gap'    => '8px',
		)
	);

	$save = pumppress_sites_pint_group(
		pumppress_sites_join(
			array(
				pumppress_sites_pint_p( pumppress_sites_text( __( 'Subscribe and save 10 per cent', 'pumpmedya-sites' ) ), array( 'weight' => '700' ) ),
				pumppress_sites_pint_p( pumppress_sites_text( __( 'Delivered every four weeks, free postage, skip or cancel from the email.', 'pumpmedya-sites' ) ), array( 'color' => 'muted', 'px' => '14px' ) ),
			)
		),
		array(
			'bg'     => 'base',
			'border' => array( 'all' => array( '3px', 'solid', 'contrast' ) ),
			'pad'    => array(
				'top'    => '16px',
				'right'  => '16px',
				'bottom' => '16px',
				'left'   => '16px',
			),
			'gap'    => '2px',
			'margin' => '20px',
		)
	);

	return pumppress_sites_pint_group(
		pumppress_sites_join(
			array(
				$head,
				pumppress_sites_pint_group( implode( "\n\n", $rows ), array( 'gap' => '0' ) ),
				$save,
				pumppress_sites_pint_buttons( array( pumppress_sites_pint_button( __( 'Add the case to the basket', 'pumpmedya-sites' ), pumppress_sites_pint_url( 'contact' ) ) ), '40', 'pint-lg pint-wide' ),
			)
		),
		array(
			'class'  => 'pint-builder',
			'bg'     => 'surface',
			'border' => array( 'all' => array( '3px', 'solid', 'contrast' ) ),
			'pad'    => array(
				'top'    => '26px',
				'right'  => '24px',
				'bottom' => '24px',
				'left'   => '24px',
			),
			'gap'    => '6px',
		)
	);
}

/**
 * Opening hours rows.
 *
 * @return array<int, array{0: string, 1: string, 2: bool}> Day, hours, closed.
 */
function pumppress_sites_pint_hours() {
	$closed = __( 'Closed', 'pumpmedya-sites' );

	return array(
		array( __( 'Monday', 'pumpmedya-sites' ), $closed, true ),
		array( __( 'Tuesday', 'pumpmedya-sites' ), $closed, true ),
		array( __( 'Wednesday', 'pumpmedya-sites' ), __( '16:00 to 22:00', 'pumpmedya-sites' ), false ),
		array( __( 'Thursday', 'pumpmedya-sites' ), __( '16:00 to 23:00', 'pumpmedya-sites' ), false ),
		array( __( 'Friday', 'pumpmedya-sites' ), __( '12:00 to 23:30', 'pumpmedya-sites' ), false ),
		array( __( 'Saturday', 'pumpmedya-sites' ), __( '12:00 to 23:30', 'pumpmedya-sites' ), false ),
		array( __( 'Sunday', 'pumpmedya-sites' ), __( '12:00 to 20:00', 'pumpmedya-sites' ), false ),
	);
}

/**
 * Opening hours card.
 *
 * @param string $title     Card title.
 * @param string $note_html Note under the hours, escaped HTML.
 * @return string
 */
function pumppress_sites_pint_hours_card( $title, $note_html ) {
	$rows  = array();
	$hours = pumppress_sites_pint_hours();
	foreach ( $hours as $index => $row ) {
		$color  = $row[2] ? 'subtle' : '';
		$rows[] = pumppress_sites_pint_group(
			pumppress_sites_pint_p( pumppress_sites_text( $row[0] ), array( 'color' => $color, 'size' => 'small' ) ) . "\n\n"
			. pumppress_sites_pint_p( pumppress_sites_text( $row[1] ), array( 'color' => $color, 'size' => 'small', 'weight' => '700' ) ),
			array(
				'border' => $index < count( $hours ) - 1 ? array( 'bottom' => array( '1px', 'solid', 'line' ) ) : array(),
				'pad'    => array(
					'top'    => '9px',
					'bottom' => '9px',
				),
				'gap'    => '12px',
				'layout' => '{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}',
			)
		);
	}

	$head = pumppress_sites_pint_group(
		pumppress_sites_pint_h( pumppress_sites_text( $title ), 3, array( 'px' => '18px' ) ),
		array(
			'bg'     => 'contrast',
			'color'  => 'base',
			'pad'    => array(
				'top'    => '14px',
				'right'  => '18px',
				'bottom' => '14px',
				'left'   => '18px',
			),
		)
	);

	return pumppress_sites_pint_group(
		pumppress_sites_join(
			array(
				$head,
				pumppress_sites_pint_group(
					implode( "\n\n", $rows ),
					array(
						'pad'    => array(
							'top'    => '8px',
							'right'  => '18px',
							'bottom' => '16px',
							'left'   => '18px',
						),
						'gap'    => '0',
					)
				),
				pumppress_sites_pint_group(
					pumppress_sites_pint_p( $note_html, array( 'color' => 'muted', 'px' => '14px' ) ),
					array(
						'pad' => array(
							'right'  => '18px',
							'bottom' => '18px',
							'left'   => '18px',
						),
					)
				),
			)
		),
		array(
			'class'  => 'pint-hours',
			'bg'     => 'surface',
			'border' => array( 'all' => array( '3px', 'solid', 'contrast' ) ),
			'gap'    => '0',
		)
	);
}

/**
 * Events of the taproom diary.
 *
 * @return array<int, array<string, string>>
 */
function pumppress_sites_pint_events() {
	return array(
		array(
			'date'   => __( 'Fri 12 Sep', 'pumpmedya-sites' ),
			'name'   => __( 'Tank takeover: fresh IPA', 'pumpmedya-sites' ),
			'detail' => __( 'Severn Gorge IPA served straight from the tank, four days after dry hopping. When the tank is empty, that is that.', 'pumpmedya-sites' ),
			'price'  => __( 'Free entry', 'pumpmedya-sites' ),
		),
		array(
			'date'   => __( 'Sat 20 Sep', 'pumpmedya-sites' ),
			'name'   => __( 'Meet the brewer', 'pumpmedya-sites' ),
			'detail' => __( 'Ruth walks through six beers and answers anything, including the batches that went wrong. Six thirds included.', 'pumpmedya-sites' ),
			'price'  => __( '£15', 'pumpmedya-sites' ),
		),
		array(
			'date'   => __( 'Thu 2 Oct', 'pumpmedya-sites' ),
			'name'   => __( 'Quiz night', 'pumpmedya-sites' ),
			'detail' => __( 'Teams of up to six, 19:30 start, no phones on the table. Winners take a mixed twelve home.', 'pumpmedya-sites' ),
			'price'  => __( '£2 a head', 'pumpmedya-sites' ),
		),
		array(
			'date'   => __( 'Sat 11 Oct', 'pumpmedya-sites' ),
			'name'   => __( 'Green hop harvest day', 'pumpmedya-sites' ),
			'detail' => __( 'Beer brewed with Herefordshire hops picked that morning. Pizza, a brass band, and the yard open until late.', 'pumpmedya-sites' ),
			'price'  => __( 'Free entry', 'pumpmedya-sites' ),
		),
		array(
			'date'   => __( 'Fri 24 Oct', 'pumpmedya-sites' ),
			'name'   => __( 'Vinyl and cask', 'pumpmedya-sites' ),
			'detail' => __( 'Records from 19:00, three casks on the stillage, and nothing on keg until they are gone.', 'pumpmedya-sites' ),
			'price'  => __( 'Free entry', 'pumpmedya-sites' ),
		),
	);
}

/**
 * The events list.
 *
 * @param int $count Number of events from the top.
 * @return string
 */
function pumppress_sites_pint_events_list( $count = 5 ) {
	$out = array();
	foreach ( array_slice( pumppress_sites_pint_events(), 0, $count ) as $event ) {
		$out[] = pumppress_sites_pint_group(
			pumppress_sites_pint_p( pumppress_sites_text( $event['date'] ), array( 'px' => '20px', 'upper' => true, 'display' => true ) ) . "\n\n"
			. pumppress_sites_pint_group(
				pumppress_sites_pint_h( pumppress_sites_text( $event['name'] ), 4 ) . "\n\n"
				. pumppress_sites_pint_p( pumppress_sites_text( $event['detail'] ), array( 'color' => 'muted', 'size' => 'small' ) ),
				array( 'gap' => '6px' )
			) . "\n\n"
			. pumppress_sites_pint_group(
				pumppress_sites_pint_p(
					pumppress_sites_text( $event['price'] ),
					array(
						'px'     => '12px',
						'weight' => '700',
						'ls'     => '0.12em',
						'upper'  => true,
					)
				),
				array(
					'class'  => 'pint-cost',
					'border' => array( 'all' => array( '3px', 'solid', 'contrast' ) ),
					'pad'    => array(
						'top'    => '6px',
						'right'  => '10px',
						'bottom' => '6px',
						'left'   => '10px',
					),
				)
			),
			array(
				'class'  => 'pint-event',
				'border' => array( 'bottom' => array( '1px', 'solid', 'line' ) ),
				'pad'    => array(
					'top'    => '20px',
					'bottom' => '20px',
				),
				'gap'    => '0',
			)
		);
	}

	return pumppress_sites_pint_group(
		implode( "\n\n", $out ),
		array(
			'border' => array( 'top' => array( '3px', 'solid', 'contrast' ) ),
			'gap'    => '0',
		)
	);
}

/**
 * Stockists.
 *
 * @return array<int, array{0: string, 1: string, 2: string}> Name, town, kind.
 */
function pumppress_sites_pint_stockists() {
	return array(
		array( __( 'Gorge Wines and Spirits', 'pumpmedya-sites' ), __( 'Ironbridge', 'pumpmedya-sites' ), __( 'Bottle shop', 'pumpmedya-sites' ) ),
		array( __( 'The Feathers', 'pumpmedya-sites' ), __( 'Madeley', 'pumpmedya-sites' ), __( 'Pub, cask and keg', 'pumpmedya-sites' ) ),
		array( __( 'Halesfield Farm Shop', 'pumpmedya-sites' ), __( 'Telford', 'pumpmedya-sites' ), __( 'Farm shop', 'pumpmedya-sites' ) ),
		array( __( 'Shrewsbury Beer Exchange', 'pumpmedya-sites' ), __( 'Shrewsbury', 'pumpmedya-sites' ), __( 'Bottle shop', 'pumpmedya-sites' ) ),
		array( __( 'The Loggerheads', 'pumpmedya-sites' ), __( 'Shrewsbury', 'pumpmedya-sites' ), __( 'Pub, cask', 'pumpmedya-sites' ) ),
		array( __( 'Chapel Ash Provisions', 'pumpmedya-sites' ), __( 'Wolverhampton', 'pumpmedya-sites' ), __( 'Deli and bottle shop', 'pumpmedya-sites' ) ),
		array( __( 'Black Country Taps', 'pumpmedya-sites' ), __( 'Dudley', 'pumpmedya-sites' ), __( 'Taproom, keg', 'pumpmedya-sites' ) ),
		array( __( 'Potteries Bottle Co.', 'pumpmedya-sites' ), __( 'Stoke-on-Trent', 'pumpmedya-sites' ), __( 'Bottle shop', 'pumpmedya-sites' ) ),
		array( __( 'Severnside Kitchen', 'pumpmedya-sites' ), __( 'Worcester', 'pumpmedya-sites' ), __( 'Restaurant, keg', 'pumpmedya-sites' ) ),
	);
}

/**
 * The stockist card on the black ground: all nine places.
 *
 * @param int $columns Columns of the list: 3 full width, 1 in a half column.
 * @return string
 */
function pumppress_sites_pint_stockist_card( $columns = 3 ) {
	$out = array();
	foreach ( pumppress_sites_pint_stockists() as $stockist ) {
		/* translators: 1: town, 2: kind of place. */
		$where = sprintf( __( '%1$s · %2$s', 'pumpmedya-sites' ), $stockist[1], $stockist[2] );

		$out[] = pumppress_sites_pint_group(
			pumppress_sites_pint_p( pumppress_sites_text( $stockist[0] ), array( 'size' => 'small', 'weight' => '700' ) ) . "\n\n"
			. pumppress_sites_pint_p( pumppress_sites_text( $where ), array( 'color' => 'on-dark-soft', 'size' => 'small' ) ),
			array(
				'border' => array( 'bottom' => array( '1px', 'solid', 'dark-line' ) ),
				'pad'    => array( 'bottom' => '10px' ),
				'gap'    => '14px',
				'layout' => '{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}',
			)
		);
	}

	return pumppress_sites_pint_group(
		pumppress_sites_join(
			array(
				pumppress_sites_heading( __( 'Where can I buy it near me?', 'pumpmedya-sites' ), 3 ),
				pumppress_sites_grid( implode( "\n\n", $out ), $columns, '16rem', '40', '14px' ),
			)
		),
		array(
			'class'  => 'pint-find',
			'bg'     => 'contrast',
			'color'  => 'base',
			'border' => array( 'all' => array( '3px', 'solid', 'accent' ) ),
			'pad'    => array(
				'top'    => '26px',
				'right'  => '24px',
				'bottom' => '26px',
				'left'   => '24px',
			),
			'gap'    => '0',
		)
	);
}

/**
 * Review cards, rating line and the badges.
 *
 * @return string
 */
function pumppress_sites_pint_reviews() {
	$reviews = array(
		array( __( 'The mixed twenty four turned up next day and every can was dated inside a fortnight. That beats what the big online shops manage.', 'pumpmedya-sites' ), __( 'Alan H.', 'pumpmedya-sites' ), __( 'Shrewsbury', 'pumpmedya-sites' ) ),
		array( __( 'Booked the tour for my dad. Ruth spent twenty minutes answering his questions about water chemistry and never once looked bored.', 'pumpmedya-sites' ), __( 'Cerys D.', 'pumpmedya-sites' ), __( 'Ironbridge', 'pumpmedya-sites' ) ),
		array( __( 'On the subscription since March. It arrives, I drink it, I forget about it until the next one turns up. Exactly what I wanted.', 'pumpmedya-sites' ), __( 'Tom B.', 'pumpmedya-sites' ), __( 'Wolverhampton', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $reviews as $review ) {
		/* translators: 1: reviewer name, 2: town. */
		$by = sprintf( __( '%1$s, %2$s', 'pumpmedya-sites' ), $review[1], $review[2] );

		$out[] = pumppress_sites_pint_group(
			pumppress_sites_join(
				array(
					pumppress_sites_pint_p( '★★★★★', array( 'color' => 'accent-deep' ) ),
					pumppress_sites_pint_p( pumppress_sites_text( $review[0] ), array( 'size' => 'small' ) ),
					pumppress_sites_pint_p(
						pumppress_sites_text( $by ),
						array(
							'color'  => 'subtle',
							'px'     => '12px',
							'weight' => '700',
							'ls'     => '0.12em',
							'upper'  => true,
						)
					),
				)
			),
			array(
				'bg'     => 'surface',
				'border' => array( 'all' => array( '3px', 'solid', 'contrast' ) ),
				'pad'    => array(
					'top'    => '24px',
					'right'  => '24px',
					'bottom' => '24px',
					'left'   => '24px',
				),
				'gap'    => '12px',
				'layout' => '{"type":"flex","orientation":"vertical","justifyContent":"stretch"}',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '16rem', '50', '20px' );
}

/**
 * The accreditation badges.
 *
 * @return string
 */
function pumppress_sites_pint_badges() {
	$badges = array(
		__( 'SIBA member', 'pumpmedya-sites' ),
		__( 'Cask Marque accredited', 'pumpmedya-sites' ),
		__( 'AWRS XQAW00000123456', 'pumpmedya-sites' ),
		__( 'Small Producer Relief', 'pumpmedya-sites' ),
	);

	$out = array();
	foreach ( $badges as $badge ) {
		$out[] = pumppress_sites_pint_group(
			pumppress_sites_pint_p(
				pumppress_sites_text( $badge ),
				array(
					'px'     => '12px',
					'weight' => '700',
					'ls'     => '0.1em',
					'upper'  => true,
				)
			),
			array(
				'border' => array( 'all' => array( '3px', 'solid', 'contrast' ) ),
				'pad'    => array(
					'top'    => '9px',
					'right'  => '13px',
					'bottom' => '9px',
					'left'   => '13px',
				),
			)
		);
	}

	return pumppress_sites_pint_group(
		implode( "\n\n", $out ),
		array(
			'margin' => 'var:preset|spacing|50',
			'gap'    => '10px',
			'layout' => '{"type":"flex","flexWrap":"wrap"}',
		)
	);
}

/**
 * Two column split: text on one side, a block on the other.
 *
 * @param string $left  Left blocks.
 * @param string $right Right blocks.
 * @return string
 */
function pumppress_sites_pint_split( $left, $right ) {
	return pumppress_sites_columns( $left, $right, '50%', 'center' );
}
