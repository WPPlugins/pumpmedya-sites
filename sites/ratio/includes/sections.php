<?php
/**
 * Northline Accounting: content and site specific sections used by the Northline patterns.
 *
 * Generic pieces (headings, buttons, grids, images) come from the shared
 * library in includes/blocks.php; this file holds only the Northline content,
 * its colour choices and the few builders the shared library does not have.
 * Everything returns block markup in the form the block editor saves, so a
 * page opened and saved in the editor without changes keeps the same
 * content. Text is translatable and escaped here; the patterns print the
 * result.
 *
 * Northline Accounting is a fictional business. Every name, fee, figure and
 * registration is invented for the demo.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

if ( function_exists( 'pumppress_sites_ratio_plans' ) ) {
	return;
}

/**
 * Phone number shown on the site.
 *
 * @return string
 */
function pumppress_sites_ratio_phone() {
	return '0161 464 0177';
}

/**
 * Phone link.
 *
 * @return string
 */
function pumppress_sites_ratio_phone_href() {
	return 'tel:+441614640177';
}

/**
 * Email address shown on the site.
 *
 * @return string
 */
function pumppress_sites_ratio_email() {
	return 'hello@northlineaccounting.example';
}

/**
 * URL of an imported Northline page.
 *
 * @param string $page Page slug from site.json.
 * @return string
 */
function pumppress_sites_ratio_url( $page ) {
	return pumppress_sites_page_url( 'ratio', $page );
}

/**
 * Registrations listed in the footer, on the about page and on the contact page.
 *
 * @return string[]
 */
function pumppress_sites_ratio_registrations() {
	return array(
		__( 'ICAEW firm 0C412887', 'pumpmedya-sites' ),
		__( 'AML supervised by ICAEW', 'pumpmedya-sites' ),
		__( 'ICO ZA774120', 'pumpmedya-sites' ),
		__( 'Xero Platinum partner', 'pumpmedya-sites' ),
	);
}

/**
 * Converts a spacing value from block attribute form to CSS.
 *
 * @param string $value Value such as 14px or var:preset|spacing|50.
 * @return string
 */
function pumppress_sites_ratio_css( $value ) {
	if ( 0 === strpos( $value, 'var:preset|' ) ) {
		return 'var(--wp--preset--' . str_replace( '|', '--', substr( $value, 11 ) ) . ')';
	}
	return $value;
}

/**
 * Sentence with one emphasised phrase, for headings.
 *
 * @param string $format Translated sentence with one %s.
 * @param string $em     Translated phrase to emphasise.
 * @return string Escaped HTML.
 */
function pumppress_sites_ratio_em( $format, $em ) {
	return sprintf( pumppress_sites_text( $format ), '<em>' . pumppress_sites_text( $em ) . '</em>' );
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
 *     @type array  $border Sides (all, top, bottom) to array( width, style, colour slug ).
 *     @type string $radius Border radius, with an all-sides border.
 *     @type array  $pad    Padding top, right, bottom, left (only the keys given).
 *     @type string $margin Top margin.
 *     @type string $gap    Block gap.
 *     @type string $layout Layout JSON, default is the default layout.
 *     @type string $class  Extra class.
 *     @type string $anchor HTML anchor.
 * }
 * @return string
 */
function pumppress_sites_ratio_group( $inner, array $o = array() ) {
	$o = wp_parse_args(
		$o,
		array(
			'align'  => '',
			'bg'     => '',
			'color'  => '',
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

	if ( $o['border'] ) {
		$border_attr = array();
		foreach ( $o['border'] as $side => $b ) {
			$value = '{"color":"var:preset|color|' . $b[2] . '","style":"' . $b[1] . '","width":"' . $b[0] . '"}';
			if ( 'all' === $side ) {
				$border_attr[] = '"width":"' . $b[0] . '","color":"var:preset|color|' . $b[2] . '","style":"' . $b[1] . '"' . ( $o['radius'] ? ',"radius":"' . $o['radius'] . '"' : '' );
				$css[]         = 'border-color:var(--wp--preset--color--' . $b[2] . ')';
				$css[]         = 'border-style:' . $b[1];
				$css[]         = 'border-width:' . $b[0];
				if ( $o['radius'] ) {
					$css[] = 'border-radius:' . $o['radius'];
				}
				$has_border = true;
			} else {
				$border_attr[] = '"' . $side . '":' . $value;
				$css[]         = 'border-' . $side . '-color:var(--wp--preset--color--' . $b[2] . ')';
				$css[]         = 'border-' . $side . '-style:' . $b[1];
				$css[]         = 'border-' . $side . '-width:' . $b[0];
			}
		}
		$style_attr[] = '"border":{' . implode( ',', $border_attr ) . '}';
	} elseif ( $o['radius'] ) {
		$style_attr[] = '"border":{"radius":"' . $o['radius'] . '"}';
		$css[]        = 'border-radius:' . $o['radius'];
	}

	$spacing = array();
	if ( $o['margin'] ) {
		$spacing[] = '"margin":{"top":"' . $o['margin'] . '"}';
		$css[]     = 'margin-top:' . pumppress_sites_ratio_css( $o['margin'] );
	}
	if ( $o['pad'] ) {
		$parts = array();
		foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {
			if ( isset( $o['pad'][ $side ] ) ) {
				$parts[] = '"' . $side . '":"' . $o['pad'][ $side ] . '"';
				$css[]   = 'padding-' . $side . ':' . pumppress_sites_ratio_css( $o['pad'][ $side ] );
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

	$id    = $o['anchor'] ? ' id="' . esc_attr( $o['anchor'] ) . '"' : '';
	$style = $css ? ' style="' . implode( ';', $css ) . '"' : '';

	return '<!-- wp:group {' . implode( ',', $attrs ) . "} -->\n<div" . $id . ' class="' . implode( ' ', $classes ) . '"' . $style . '>' . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Paragraph with Northline typography options.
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
 *     @type string $align   center or right.
 *     @type string $class   Extra class.
 * }
 * @return string
 */
function pumppress_sites_ratio_p( $html, array $o = array() ) {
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
			'align'   => '',
			'class'   => '',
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
	if ( $o['align'] ) {
		$typo[] = '"textAlign":"' . $o['align'] . '"';
	}

	$attrs = array();
	$class = array();
	if ( $o['class'] ) {
		$attrs[] = '"className":"' . $o['class'] . '"';
	}
	if ( $typo ) {
		$attrs[] = '"style":{"typography":{' . implode( ',', $typo ) . '}}';
	}
	if ( $o['align'] ) {
		$class[] = 'has-text-align-' . $o['align'];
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
	if ( $o['class'] ) {
		$class[] = $o['class'];
	}

	$attrs = $attrs ? ' {' . implode( ',', $attrs ) . '}' : '';
	$class = $class ? ' class="' . implode( ' ', $class ) . '"' : '';
	$style = $css ? ' style="' . implode( ';', $css ) . '"' : '';

	return "<!-- wp:paragraph{$attrs} -->\n<p{$class}{$style}>" . $html . "</p>\n<!-- /wp:paragraph -->";
}

/**
 * Heading with Northline options.
 *
 * @param string $html  Heading HTML, already escaped.
 * @param int    $level Level.
 * @param array  $o {
 *     Optional.
 *
 *     @type string $color Palette slug.
 *     @type string $px    Custom font size.
 * }
 * @return string
 */
function pumppress_sites_ratio_h( $html, $level = 2, array $o = array() ) {
	$o     = wp_parse_args(
		$o,
		array(
			'color' => '',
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

	$attrs = $attrs ? ' {' . implode( ',', $attrs ) . '}' : '';
	$style = $css ? ' style="' . implode( ';', $css ) . '"' : '';

	return "<!-- wp:heading{$attrs} -->\n<h{$level} class=\"" . implode( ' ', $class ) . "\"{$style}>" . $html . "</h{$level}>\n<!-- /wp:heading -->";
}

/**
 * Small uppercase label above a heading.
 *
 * @param string $text  Text.
 * @param string $color Palette slug.
 * @return string
 */
function pumppress_sites_ratio_eyebrow( $text, $color = 'accent' ) {
	return pumppress_sites_ratio_p(
		pumppress_sites_text( $text ),
		array(
			'color'  => $color,
			'size'   => 'x-small',
			'weight' => '600',
			'ls'     => '0.16em',
			'upper'  => true,
		)
	);
}

/**
 * Eyebrow, heading and lead.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   Heading.
 * @param string $lead    Lead or ''.
 * @return string
 */
function pumppress_sites_ratio_intro( $eyebrow, $title, $lead = '' ) {
	return pumppress_sites_join(
		array(
			pumppress_sites_ratio_eyebrow( $eyebrow ),
			pumppress_sites_heading( $title ),
			$lead ? pumppress_sites_lead( $lead ) : '',
		)
	);
}

/**
 * Northline button styles on top of the shared button.
 *
 * @param string $text  Label.
 * @param string $url   Link.
 * @param string $style blue, line (outline), char (charcoal) or ghost (outline on a dark or blue band).
 * @param bool   $full  Full width of the container.
 * @return string
 */
function pumppress_sites_ratio_button( $text, $url, $style = 'blue', $full = false ) {
	$styles = array(
		'blue'  => array(),
		'line'  => array( 'outline' => true ),
		'char'  => array(
			'background' => 'contrast',
			'color'      => 'base',
		),
		'ghost' => array(
			'color'   => 'base',
			'outline' => true,
			'border'  => '#ffffff66',
		),
	);

	$markup = pumppress_sites_button( $text, $url, isset( $styles[ $style ] ) ? $styles[ $style ] : array() );

	if ( $full ) {
		// Core saves the width attribute after the colours and before the class name and style.
		if ( false !== strpos( $markup, '<!-- wp:button {' ) ) {
			$markup = preg_replace( '/^<!-- wp:button \{("backgroundColor":"[a-z-]+",)?("textColor":"[a-z-]+",)?/', '<!-- wp:button {$1$2"width":100,', $markup, 1 );
			$markup = str_replace( '"width":100,}', '"width":100}', $markup );
		} else {
			$markup = str_replace( '<!-- wp:button -->', '<!-- wp:button {"width":100} -->', $markup );
		}
		$markup = str_replace( '<div class="wp-block-button', '<div class="wp-block-button has-custom-width wp-block-button__width-100', $markup );
	}

	return $markup;
}

/**
 * Full width section with a wide inner column.
 *
 * @param string $inner Inner blocks.
 * @param array  $args {
 *     Optional.
 *
 *     @type string $background Palette slug.
 *     @type string $color      Palette slug for the text.
 *     @type string $top        Top padding.
 *     @type string $bottom     Bottom padding.
 *     @type bool   $line_top   Hairline above.
 *     @type bool   $line_end   Hairline below.
 *     @type bool   $wrap       Wrap the inner blocks in a wide group.
 *     @type string $anchor     HTML anchor.
 *     @type string $class      Extra class.
 * }
 * @return string
 */
function pumppress_sites_ratio_section( $inner, array $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'background' => '',
			'color'      => '',
			'top'        => 'clamp(56px, 8vw, 108px)',
			'bottom'     => 'clamp(56px, 8vw, 108px)',
			'line_top'   => false,
			'line_end'   => false,
			'wrap'       => true,
			'anchor'     => '',
			'class'      => '',
		)
	);

	$border = array();
	$rules  = array();
	foreach ( array(
		'top'    => $args['line_top'],
		'bottom' => $args['line_end'],
	) as $side => $on ) {
		if ( $on ) {
			$border[] = '"' . $side . '":{"color":"var:preset|color|line","style":"solid","width":"1px"}';
			$rules[]  = 'border-' . $side . '-color:var(--wp--preset--color--line);border-' . $side . '-style:solid;border-' . $side . '-width:1px';
		}
	}

	$style = ( $rules ? implode( ';', $rules ) . ';' : '' ) . 'margin-top:0;margin-bottom:0;padding-top:' . pumppress_sites_ratio_css( $args['top'] ) . ';padding-bottom:' . pumppress_sites_ratio_css( $args['bottom'] );
	$attrs = '{"align":"full",' . ( $args['class'] ? '"className":"' . $args['class'] . '",' : '' ) . '"style":{' . ( $border ? '"border":{' . implode( ',', $border ) . '},' : '' ) . '"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"' . $args['top'] . '","bottom":"' . $args['bottom'] . '"}}},' . ( $args['background'] ? '"backgroundColor":"' . $args['background'] . '",' : '' ) . ( $args['color'] ? '"textColor":"' . $args['color'] . '",' : '' ) . '"layout":{"type":"constrained"}' . ( $args['anchor'] ? ',"anchor":"' . $args['anchor'] . '"' : '' ) . '}';
	$class = 'wp-block-group alignfull' . ( $args['class'] ? ' ' . $args['class'] : '' ) . ( $args['color'] ? ' has-' . $args['color'] . '-color' : '' ) . ( $args['background'] ? ' has-' . $args['background'] . '-background-color' : '' ) . ( $args['color'] ? ' has-text-color' : '' ) . ( $args['background'] ? ' has-background' : '' );
	$id    = $args['anchor'] ? ' id="' . esc_attr( $args['anchor'] ) . '"' : '';

	if ( $args['wrap'] ) {
		$inner = "<!-- wp:group {\"align\":\"wide\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group alignwide\">" . $inner . "</div>\n<!-- /wp:group -->";
	}

	return "<!-- wp:group {$attrs} -->\n<div{$id} class=\"{$class}\" style=\"{$style}\">" . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Two or more columns, stacked on small screens.
 *
 * @param string[] $columns Column blocks.
 * @param string[] $widths  Column widths.
 * @param string   $gap     Gap.
 * @param string   $align   Vertical alignment: top or center.
 * @param bool     $wide    Wide alignment.
 * @param string   $class   Extra class on the columns block.
 * @return string
 */
function pumppress_sites_ratio_columns( array $columns, array $widths, $gap = 'var:preset|spacing|60', $align = 'top', $wide = true, $class = '' ) {
	$valign    = 'center' === $align ? '"verticalAlignment":"center",' : '';
	$vclass    = 'center' === $align ? ' are-vertically-aligned-center' : '';
	$col_class = 'center' === $align ? ' is-vertically-aligned-center' : '';

	$out = array();
	foreach ( $columns as $index => $column ) {
		$out[] = '<!-- wp:column {' . $valign . '"width":"' . $widths[ $index ] . '"} -->' . "\n"
			. '<div class="wp-block-column' . $col_class . '" style="flex-basis:' . $widths[ $index ] . '">' . $column . "</div>\n<!-- /wp:column -->";
	}

	return '<!-- wp:columns {' . $valign . ( $wide ? '"align":"wide",' : '' ) . ( $class ? '"className":"' . $class . '",' : '' ) . '"style":{"spacing":{"blockGap":{"top":"' . $gap . '","left":"' . $gap . '"}}}} -->' . "\n"
		. '<div class="wp-block-columns' . ( $wide ? ' alignwide' : '' ) . $vclass . ( $class ? ' ' . $class : '' ) . '">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:columns -->";
}

/**
 * Charcoal page header for inner pages: eyebrow, H1, lead and optional buttons.
 *
 * @param string   $eyebrow Eyebrow.
 * @param string   $title   H1 text.
 * @param string   $lead    Lead.
 * @param string[] $buttons Button markup.
 * @return string
 */
function pumppress_sites_ratio_page_header( $eyebrow, $title, $lead, array $buttons = array() ) {
	return pumppress_sites_ratio_section(
		pumppress_sites_join(
			array(
				pumppress_sites_ratio_eyebrow( $eyebrow, 'sky' ),
				pumppress_sites_ratio_h( pumppress_sites_text( $title ), 1 ),
				pumppress_sites_lead( $lead, 'on-dark' ),
				$buttons ? pumppress_sites_buttons( $buttons, '40' ) : '',
			)
		),
		array(
			'background' => 'contrast',
			'color'      => 'base',
			'top'        => 'clamp(48px, 7vw, 92px)',
			'bottom'     => 'clamp(44px, 6vw, 80px)',
			'class'      => 'ratio-page',
		)
	);
}

/**
 * Blue call to action band.
 *
 * @param string   $title   Heading.
 * @param string   $text    Text.
 * @param string[] $buttons Button markup.
 * @return string
 */
function pumppress_sites_ratio_band( $title, $text, array $buttons ) {
	$left = pumppress_sites_ratio_group(
		pumppress_sites_join(
			array(
				pumppress_sites_ratio_h( pumppress_sites_text( $title ), 2 ),
				pumppress_sites_ratio_p( pumppress_sites_text( $text ), array( 'color' => 'on-accent' ) ),
			)
		),
		array( 'gap' => '12px' )
	);

	$right = '<!-- wp:buttons -->' . "\n" . '<div class="wp-block-buttons">' . implode( "\n\n", $buttons ) . "</div>\n<!-- /wp:buttons -->";

	$inner = pumppress_sites_ratio_group(
		$left . "\n\n" . $right,
		array(
			'align'  => 'wide',
			'gap'    => 'var:preset|spacing|50',
			'layout' => '{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}',
		)
	);

	return pumppress_sites_ratio_section(
		$inner,
		array(
			'background' => 'accent',
			'color'      => 'base',
			'top'        => 'clamp(44px, 6vw, 76px)',
			'bottom'     => 'clamp(44px, 6vw, 76px)',
			'wrap'       => false,
			'class'      => 'ratio-band',
		)
	);
}

/**
 * Plans.
 *
 * @return array[]
 */
function pumppress_sites_ratio_plans() {
	return array(
		array(
			'key'      => 'sole-trader',
			'name'     => __( 'Sole trader', 'pumpmedya-sites' ),
			'who'      => __( 'Freelancers, contractors and side businesses under £90k turnover.', 'pumpmedya-sites' ),
			'monthly'  => '45',
			'annual'   => '38',
			'vat_note' => __( 'plus VAT, no tie-in', 'pumpmedya-sites' ),
			'featured' => false,
			'features' => array(
				__( 'Self assessment return filed and checked', 'pumpmedya-sites' ),
				__( 'Bookkeeping reviewed every month', 'pumpmedya-sites' ),
				__( 'Xero or FreeAgent licence included', 'pumpmedya-sites' ),
				__( 'Quarterly tax set-aside figure', 'pumpmedya-sites' ),
				__( 'Unlimited email and Slack questions', 'pumpmedya-sites' ),
			),
		),
		array(
			'key'      => 'limited',
			'name'     => __( 'Limited', 'pumpmedya-sites' ),
			'who'      => __( 'One or two director companies with staff or contractors on payroll.', 'pumpmedya-sites' ),
			'monthly'  => '115',
			'annual'   => '96',
			'vat_note' => __( 'plus VAT, no tie-in', 'pumpmedya-sites' ),
			'featured' => true,
			'features' => array(
				__( 'Year end accounts and CT600', 'pumpmedya-sites' ),
				__( 'Confirmation statement and Companies House filings', 'pumpmedya-sites' ),
				__( 'VAT returns under Making Tax Digital', 'pumpmedya-sites' ),
				__( 'Payroll for up to five people, RTI filed', 'pumpmedya-sites' ),
				__( 'Two director self assessment returns', 'pumpmedya-sites' ),
				__( 'Salary and dividend plan every March', 'pumpmedya-sites' ),
			),
		),
		array(
			'key'      => 'scaling',
			'name'     => __( 'Scaling', 'pumpmedya-sites' ),
			'who'      => __( 'Funded and revenue-scaling businesses from £1m turnover.', 'pumpmedya-sites' ),
			'monthly'  => '265',
			'annual'   => '221',
			'vat_note' => __( 'plus VAT, three month notice', 'pumpmedya-sites' ),
			'featured' => false,
			'features' => array(
				__( 'Everything in Limited', 'pumpmedya-sites' ),
				__( 'Management accounts by the 10th working day', 'pumpmedya-sites' ),
				__( 'Rolling 13 week cash forecast', 'pumpmedya-sites' ),
				__( 'R&D and EIS or SEIS advance assurance support', 'pumpmedya-sites' ),
				__( 'Payroll to 25 people plus pension assessment', 'pumpmedya-sites' ),
				__( 'A named accountant on a monthly call', 'pumpmedya-sites' ),
			),
		),
	);
}

/**
 * Plan comparison rows: label and one value per plan.
 *
 * @return array[]
 */
function pumppress_sites_ratio_plan_compare() {
	return array(
		array( __( 'Year end accounts', 'pumpmedya-sites' ), __( 'Sole trader accounts', 'pumpmedya-sites' ), __( 'Full statutory accounts', 'pumpmedya-sites' ), __( 'Full statutory accounts', 'pumpmedya-sites' ) ),
		array( __( 'Tax returns filed', 'pumpmedya-sites' ), __( '1 self assessment', 'pumpmedya-sites' ), __( 'CT600 plus 2 returns', 'pumpmedya-sites' ), __( 'CT600 plus 4 returns', 'pumpmedya-sites' ) ),
		array( __( 'VAT returns', 'pumpmedya-sites' ), __( 'Add £25 per month', 'pumpmedya-sites' ), __( 'Included, quarterly', 'pumpmedya-sites' ), __( 'Included, monthly or quarterly', 'pumpmedya-sites' ) ),
		array( __( 'Payroll', 'pumpmedya-sites' ), __( 'Not included', 'pumpmedya-sites' ), __( 'Up to 5 people', 'pumpmedya-sites' ), __( 'Up to 25 people', 'pumpmedya-sites' ) ),
		array( __( 'Management accounts', 'pumpmedya-sites' ), __( 'Not included', 'pumpmedya-sites' ), __( 'On request, £180', 'pumpmedya-sites' ), __( 'Monthly, included', 'pumpmedya-sites' ) ),
		array( __( 'Response time', 'pumpmedya-sites' ), __( '1 working day', 'pumpmedya-sites' ), __( '1 working day', 'pumpmedya-sites' ), __( 'Same working day', 'pumpmedya-sites' ) ),
	);
}

/**
 * Services.
 *
 * @return array[]
 */
function pumppress_sites_ratio_services() {
	return array(
		array(
			'slug'       => 'company-accounts',
			'title'      => __( 'Company accounts and corporation tax', 'pumpmedya-sites' ),
			'blurb'      => __( 'Statutory accounts filed at Companies House and the CT600 at HMRC, with the tax figure explained before anything is signed.', 'pumpmedya-sites' ),
			'from'       => __( 'from £115 per month', 'pumpmedya-sites' ),
			'turnaround' => __( '15 working days from records', 'pumpmedya-sites' ),
		),
		array(
			'slug'       => 'self-assessment',
			'title'      => __( 'Self assessment', 'pumpmedya-sites' ),
			'blurb'      => __( 'Directors, sole traders, landlords and anyone with dividends or crypto disposals. We file, you approve, nothing is guessed.', 'pumpmedya-sites' ),
			'from'       => __( 'from £340 per return', 'pumpmedya-sites' ),
			'turnaround' => __( '10 working days', 'pumpmedya-sites' ),
		),
		array(
			'slug'       => 'vat',
			'title'      => __( 'VAT and Making Tax Digital', 'pumpmedya-sites' ),
			'blurb'      => __( 'Registration, scheme choice, and returns filed through MTD compatible software. Flat rate checked against standard every year.', 'pumpmedya-sites' ),
			'from'       => __( 'from £25 per month', 'pumpmedya-sites' ),
			'turnaround' => __( 'filed 5 days before the deadline', 'pumpmedya-sites' ),
		),
		array(
			'slug'       => 'payroll',
			'title'      => __( 'Payroll and pensions', 'pumpmedya-sites' ),
			'blurb'      => __( 'RTI submissions, payslips, starters and leavers, auto-enrolment assessment and the pension upload.', 'pumpmedya-sites' ),
			'from'       => __( 'from £6 per payslip', 'pumpmedya-sites' ),
			'turnaround' => __( 'run on your chosen date', 'pumpmedya-sites' ),
		),
		array(
			'slug'       => 'bookkeeping',
			'title'      => __( 'Bookkeeping and Xero clean-up', 'pumpmedya-sites' ),
			'blurb'      => __( 'Bank feeds reconciled, receipts chased through Dext, and a suspense account that ends the month at zero.', 'pumpmedya-sites' ),
			'from'       => __( 'from £95 per month', 'pumpmedya-sites' ),
			'turnaround' => __( 'reviewed monthly', 'pumpmedya-sites' ),
		),
		array(
			'slug'       => 'rd-and-funding',
			'title'      => __( 'R&D claims and funding support', 'pumpmedya-sites' ),
			'blurb'      => __( 'Additional information forms, technical narratives written with your engineers, and the numbers a lender or investor asks for.', 'pumpmedya-sites' ),
			'from'       => __( '12% of the benefit', 'pumpmedya-sites' ),
			'turnaround' => __( '4 to 6 weeks', 'pumpmedya-sites' ),
		),
		array(
			'slug'       => 'management-accounts',
			'title'      => __( 'Management accounts and forecasting', 'pumpmedya-sites' ),
			'blurb'      => __( 'A monthly pack you can read in ten minutes: revenue, gross margin, runway and the three numbers that moved.', 'pumpmedya-sites' ),
			'from'       => __( 'from £180 per month', 'pumpmedya-sites' ),
			'turnaround' => __( 'by the 10th working day', 'pumpmedya-sites' ),
		),
		array(
			'slug'       => 'company-formation',
			'title'      => __( 'Company formation and registrations', 'pumpmedya-sites' ),
			'blurb'      => __( 'Incorporation, PAYE and VAT registration, share structure, and the director paperwork done properly the first time.', 'pumpmedya-sites' ),
			'from'       => __( '£150 one off', 'pumpmedya-sites' ),
			'turnaround' => __( '48 hours', 'pumpmedya-sites' ),
		),
	);
}

/**
 * Tools the firm works inside.
 *
 * @return string[][]
 */
function pumppress_sites_ratio_integrations() {
	return array(
		array( __( 'Xero', 'pumpmedya-sites' ), __( 'Platinum partner', 'pumpmedya-sites' ) ),
		array( __( 'QuickBooks', 'pumpmedya-sites' ), __( 'Advanced ProAdvisor', 'pumpmedya-sites' ) ),
		array( __( 'FreeAgent', 'pumpmedya-sites' ), __( 'Practice partner', 'pumpmedya-sites' ) ),
		array( __( 'Stripe', 'pumpmedya-sites' ), __( 'Fees and payouts reconciled', 'pumpmedya-sites' ) ),
		array( __( 'Shopify', 'pumpmedya-sites' ), __( 'Daily payout matching', 'pumpmedya-sites' ) ),
		array( __( 'Dext', 'pumpmedya-sites' ), __( 'Receipt capture included', 'pumpmedya-sites' ) ),
		array( __( 'Slack', 'pumpmedya-sites' ), __( 'Shared channel per client', 'pumpmedya-sites' ) ),
		array( __( 'GoCardless', 'pumpmedya-sites' ), __( 'Direct debit collection', 'pumpmedya-sites' ) ),
	);
}

/**
 * Steps of switching accountant.
 *
 * @return string[][]
 */
function pumppress_sites_ratio_switch_steps() {
	return array(
		array( __( 'Pick a plan', 'pumpmedya-sites' ), __( 'Choose Sole trader, Limited or Scaling. No sales call first unless you want one.', 'pumpmedya-sites' ), __( '2 min', 'pumpmedya-sites' ) ),
		array( __( 'Sign the letter of engagement', 'pumpmedya-sites' ), __( 'It arrives by email. Read it, sign it on your phone. It says what we do, what it costs and how either side ends it.', 'pumpmedya-sites' ), __( '3 min', 'pumpmedya-sites' ) ),
		array( __( 'Give us read access', 'pumpmedya-sites' ), __( 'Invite us to Xero or QuickBooks and authorise us at HMRC. We send the exact clicks, in order.', 'pumpmedya-sites' ), __( '4 min', 'pumpmedya-sites' ) ),
		array( __( 'We write to your old accountant', 'pumpmedya-sites' ), __( 'Professional clearance and the handover request go out the same day. You do not need to have that conversation.', 'pumpmedya-sites' ), __( '1 min', 'pumpmedya-sites' ) ),
	);
}

/**
 * Dates that catch people out: name, who, day, short month, full date.
 *
 * @return string[][]
 */
function pumppress_sites_ratio_deadlines() {
	return array(
		array( __( 'Corporation tax payment, 31 December year end', 'pumpmedya-sites' ), __( 'Companies with a December year end', 'pumpmedya-sites' ), __( '1', 'pumpmedya-sites' ), __( 'Oct', 'pumpmedya-sites' ), __( '1 October 2026', 'pumpmedya-sites' ) ),
		array( __( 'Paper self assessment return', 'pumpmedya-sites' ), __( 'Anyone still filing on paper', 'pumpmedya-sites' ), __( '31', 'pumpmedya-sites' ), __( 'Oct', 'pumpmedya-sites' ), __( '31 October 2026', 'pumpmedya-sites' ) ),
		array( __( 'VAT return, quarter to 30 September', 'pumpmedya-sites' ), __( 'Quarterly VAT registered businesses', 'pumpmedya-sites' ), __( '7', 'pumpmedya-sites' ), __( 'Nov', 'pumpmedya-sites' ), __( '7 November 2026', 'pumpmedya-sites' ) ),
		array( __( 'Online self assessment and balancing payment', 'pumpmedya-sites' ), __( 'Directors, sole traders, landlords', 'pumpmedya-sites' ), __( '31', 'pumpmedya-sites' ), __( 'Jan', 'pumpmedya-sites' ), __( '31 January 2027', 'pumpmedya-sites' ) ),
		array( __( 'P11D and Class 1A benefits', 'pumpmedya-sites' ), __( 'Employers with benefits in kind', 'pumpmedya-sites' ), __( '6', 'pumpmedya-sites' ), __( 'Jul', 'pumpmedya-sites' ), __( '6 July 2027', 'pumpmedya-sites' ) ),
	);
}

/**
 * Client stories.
 *
 * @return array[]
 */
function pumppress_sites_ratio_stories() {
	return array(
		array(
			'slug'         => 'subscription-brand',
			'img'          => 'story-subscription.svg',
			'name'         => __( 'A subscription clothing brand', 'pumpmedya-sites' ),
			'sector'       => __( 'Ecommerce, Shopify and Stripe', 'pumpmedya-sites' ),
			'headline'     => __( 'Two years of unreconciled Stripe payouts closed in six weeks', 'pumpmedya-sites' ),
			'metric'       => __( '£14,200', 'pumpmedya-sites' ),
			'metric_label' => __( 'VAT recovered on fees', 'pumpmedya-sites' ),
			'body'         => __( 'They had been treating gross Stripe deposits as revenue since launch. We rebuilt the ledger, matched payouts to settlements and filed the corrections before HMRC asked.', 'pumpmedya-sites' ),
		),
		array(
			'slug'         => 'design-studio',
			'img'          => 'story-studio.svg',
			'name'         => __( 'A ten person design studio', 'pumpmedya-sites' ),
			'sector'       => __( 'Agency, Xero and Slack', 'pumpmedya-sites' ),
			'headline'     => __( 'Payroll moved off a spreadsheet and onto a date the team trusts', 'pumpmedya-sites' ),
			'metric'       => __( '0', 'pumpmedya-sites' ),
			'metric_label' => __( 'late RTI submissions since', 'pumpmedya-sites' ),
			'body'         => __( 'Salaries had been run by hand on the 28th, sometimes the 30th. We set a fixed run date, automated auto-enrolment and gave the founder a Slack channel instead of an inbox.', 'pumpmedya-sites' ),
		),
		array(
			'slug'         => 'seed-saas',
			'img'          => 'story-saas.svg',
			'name'         => __( 'A seed stage SaaS company', 'pumpmedya-sites' ),
			'sector'       => __( 'Software, R&D and EIS', 'pumpmedya-sites' ),
			'headline'     => __( 'First R&D claim written with the engineers, not around them', 'pumpmedya-sites' ),
			'metric'       => __( '£61,400', 'pumpmedya-sites' ),
			'metric_label' => __( 'credit received in 41 days', 'pumpmedya-sites' ),
			'body'         => __( 'We sat with two developers for an afternoon, wrote the technical narrative from what they actually built, and filed the additional information form the same week.', 'pumpmedya-sites' ),
		),
		array(
			'slug'         => 'contractor',
			'img'          => 'story-contractor.svg',
			'name'         => __( 'A day rate contractor', 'pumpmedya-sites' ),
			'sector'       => __( 'Limited company, IR35', 'pumpmedya-sites' ),
			'headline'     => __( 'Salary and dividend mix rebuilt after an inside IR35 year', 'pumpmedya-sites' ),
			'metric'       => __( '£3,800', 'pumpmedya-sites' ),
			'metric_label' => __( 'tax saved in year one', 'pumpmedya-sites' ),
			'body'         => __( 'The old arrangement had not been reviewed since incorporation. We modelled three mixes, showed the take-home for each and filed on the one they picked.', 'pumpmedya-sites' ),
		),
		array(
			'slug'         => 'restaurant-group',
			'img'          => 'story-restaurants.svg',
			'name'         => __( 'A three site restaurant group', 'pumpmedya-sites' ),
			'sector'       => __( 'Hospitality, multi-entity', 'pumpmedya-sites' ),
			'headline'     => __( 'One consolidated pack instead of three sets of guesswork', 'pumpmedya-sites' ),
			'metric'       => __( '10th', 'pumpmedya-sites' ),
			'metric_label' => __( 'working day, every month', 'pumpmedya-sites' ),
			'body'         => __( 'Each site had its own bookkeeper and its own opinion. We standardised the chart of accounts and now produce a single pack with site level gross margin.', 'pumpmedya-sites' ),
		),
		array(
			'slug'         => 'landlord',
			'img'          => 'story-landlord.svg',
			'name'         => __( 'A six property landlord', 'pumpmedya-sites' ),
			'sector'       => __( 'Property, self assessment', 'pumpmedya-sites' ),
			'headline'     => __( 'Section 24 modelled properly before the incorporation question', 'pumpmedya-sites' ),
			'metric'       => __( '6', 'pumpmedya-sites' ),
			'metric_label' => __( 'properties reviewed in one sitting', 'pumpmedya-sites' ),
			'body'         => __( 'Incorporating was not the answer for four of the six. We showed the stamp duty and capital gains cost against the interest relief, in one table.', 'pumpmedya-sites' ),
		),
	);
}

/**
 * Team.
 *
 * @return array[]
 */
function pumppress_sites_ratio_team() {
	return array(
		array(
			'img'  => 'team-priya.svg',
			'name' => __( 'Priya Raval FCA', 'pumpmedya-sites' ),
			'role' => __( 'Founder and principal', 'pumpmedya-sites' ),
			'reg'  => __( 'ICAEW 8841027', 'pumpmedya-sites' ),
			'bio'  => __( 'Eight years in corporate tax at a top ten firm, then four watching founders get billed by the hour for asking a question. Started Northline to price the answer instead.', 'pumpmedya-sites' ),
		),
		array(
			'img'  => 'team-callum.svg',
			'name' => __( 'Callum Byrne ACCA', 'pumpmedya-sites' ),
			'role' => __( 'Client accountant, limited companies', 'pumpmedya-sites' ),
			'reg'  => __( 'ACCA 3391204', 'pumpmedya-sites' ),
			'bio'  => __( 'Runs the year end pipeline. Reviews every set of accounts that leaves the building and explains the tax figure in plain English before you sign.', 'pumpmedya-sites' ),
		),
		array(
			'img'  => 'team-rosa.svg',
			'name' => __( 'Rosa Nkemelu ACA', 'pumpmedya-sites' ),
			'role' => __( 'Client accountant, scaling', 'pumpmedya-sites' ),
			'reg'  => __( 'ICAEW 9012773', 'pumpmedya-sites' ),
			'bio'  => __( 'Former finance lead at a Manchester marketplace. Builds the management pack and the cash forecast, and says so when the runway is shorter than the plan.', 'pumpmedya-sites' ),
		),
		array(
			'img'  => 'team-tom.svg',
			'name' => __( 'Tom Brackley', 'pumpmedya-sites' ),
			'role' => __( 'Payroll and bookkeeping manager', 'pumpmedya-sites' ),
			'reg'  => __( 'CIPP member', 'pumpmedya-sites' ),
			'bio'  => __( 'Runs 90 payrolls a month without a late submission. Chases the receipts you forgot so the VAT return is right the first time.', 'pumpmedya-sites' ),
		),
	);
}

/**
 * Questions founders ask.
 *
 * @return string[][]
 */
function pumppress_sites_ratio_faqs() {
	return array(
		array( __( 'Do I have to speak to a salesperson first?', 'pumpmedya-sites' ), __( 'No. Pick a plan, sign the engagement letter and we start. If you would rather talk it through, book twenty minutes and we will tell you honestly if a cheaper plan fits.', 'pumpmedya-sites' ) ),
		array( __( 'What happens if I outgrow my plan?', 'pumpmedya-sites' ), __( 'We move you up at the start of the next month and tell you why. We also move people down. Three clients dropped from Scaling to Limited last year because they no longer needed the monthly pack.', 'pumpmedya-sites' ) ),
		array( __( 'Is there a tie-in?', 'pumpmedya-sites' ), __( 'Sole trader and Limited are rolling monthly, cancel any time. Scaling has three months notice because we hold the forecasting work. Your records are yours and we hand them over in full.', 'pumpmedya-sites' ) ),
		array( __( 'Who actually does my work?', 'pumpmedya-sites' ), __( 'A named accountant, listed on your engagement letter, with a second reviewer on anything filed. You will not be routed through a general helpdesk.', 'pumpmedya-sites' ) ),
		array( __( 'Can you take over mid year?', 'pumpmedya-sites' ), __( 'Yes, and most clients do. We request professional clearance and the handover file from your current accountant. You do not need to give them a reason.', 'pumpmedya-sites' ) ),
		array( __( 'Do you handle late or messy filings?', 'pumpmedya-sites' ), __( 'Often. Overdue accounts, unfiled returns and a Xero file nobody has touched for a year are normal first weeks. We quote a one off catch-up fee before we start it.', 'pumpmedya-sites' ) ),
		array( __( 'What software do I need?', 'pumpmedya-sites' ), __( 'Xero, QuickBooks or FreeAgent. The licence is inside your monthly fee on every plan. If you are on spreadsheets we migrate you in the first month at no extra cost.', 'pumpmedya-sites' ) ),
		array( __( 'How do you charge for advice?', 'pumpmedya-sites' ), __( 'We do not. Questions by email or Slack are inside the plan. Only defined pieces of work, such as an R&D claim or a share reorganisation, are quoted separately and always agreed up front.', 'pumpmedya-sites' ) ),
	);
}

/**
 * Proof figures: figure and label.
 *
 * @return string[][]
 */
function pumppress_sites_ratio_proof() {
	return array(
		array( __( '340', 'pumpmedya-sites' ), __( 'businesses on a monthly plan', 'pumpmedya-sites' ) ),
		array( __( '99.6%', 'pumpmedya-sites' ), __( 'of filings made before the deadline', 'pumpmedya-sites' ) ),
		array( __( '1 day', 'pumpmedya-sites' ), __( 'average first reply, measured', 'pumpmedya-sites' ) ),
		array( __( '£0', 'pumpmedya-sites' ), __( 'charged for asking a question', 'pumpmedya-sites' ) ),
	);
}

/**
 * Proof figures as cards.
 *
 * @param bool $boxed Cards with a border (about page) instead of a ruled row (hero).
 * @return string
 */
function pumppress_sites_ratio_proof_grid( $boxed = false ) {
	$out = array();
	foreach ( pumppress_sites_ratio_proof() as $item ) {
		$figure = pumppress_sites_ratio_p(
			pumppress_sites_text( $item[0] ),
			array(
				'display' => true,
				'weight'  => '700',
				'ls'      => '-0.03em',
				'lh'      => '1',
				'px'      => $boxed ? '32px' : 'clamp(26px, 3vw, 36px)',
				'color'   => $boxed ? 'accent' : '',
				'class'   => 'ratio-num',
			)
		);
		$label  = pumppress_sites_ratio_p(
			pumppress_sites_text( $item[1] ),
			array(
				'px'    => '14px',
				'color' => $boxed ? 'muted' : 'subtle',
			)
		);

		if ( $boxed ) {
			$out[] = pumppress_sites_ratio_group(
				$figure . "\n\n" . $label,
				array(
					'bg'     => 'base',
					'border' => array( 'all' => array( '1px', 'solid', 'line' ) ),
					'radius' => '8px',
					'pad'    => array(
						'top'    => '18px',
						'right'  => '20px',
						'bottom' => '18px',
						'left'   => '20px',
					),
					'gap'    => '8px',
				)
			);
		} else {
			$out[] = pumppress_sites_ratio_group( $figure . "\n\n" . $label, array( 'gap' => '8px' ) );
		}
	}

	if ( $boxed ) {
		return pumppress_sites_grid( implode( "\n\n", $out ), 2, '10rem', '40', '16px' );
	}

	return pumppress_sites_ratio_group(
		pumppress_sites_grid( implode( "\n\n", $out ), 4, '10rem', '', '20px' ),
		array(
			'border' => array( 'top' => array( '1px', 'solid', 'line-strong' ) ),
			'margin' => '36px',
			'pad'    => array( 'top' => '26px' ),
		)
	);
}

/**
 * List with a tick in front of every item.
 *
 * @param string[] $items Items.
 * @return string
 */
function pumppress_sites_ratio_ticks( array $items ) {
	$li = array();
	foreach ( $items as $item ) {
		$li[] = "<!-- wp:list-item -->\n<li>" . pumppress_sites_text( $item ) . "</li>\n<!-- /wp:list-item -->";
	}

	return '<!-- wp:list {"className":"ratio-ticks","textColor":"muted","fontSize":"small"} -->' . "\n"
		. '<ul class="wp-block-list ratio-ticks has-muted-color has-text-color has-small-font-size">' . implode( "\n\n", $li ) . "</ul>\n<!-- /wp:list -->";
}

/**
 * The three plan cards.
 *
 * @param string $anchor HTML anchor of the group.
 * @return string
 */
function pumppress_sites_ratio_plan_board( $anchor = 'plans' ) {
	$cards = array();
	foreach ( pumppress_sites_ratio_plans() as $plan ) {
		$flag = '';
		if ( $plan['featured'] ) {
			$flag = pumppress_sites_ratio_p( pumppress_sites_text( __( 'Most switch to this', 'pumpmedya-sites' ) ), array( 'class' => 'ratio-plan-flag' ) ) . "\n\n";
		}

		$price = pumppress_sites_ratio_group(
			pumppress_sites_ratio_p(
				pumppress_sites_text( '£' . $plan['monthly'] ),
				array(
					'display' => true,
					'weight'  => '700',
					'ls'      => '-0.04em',
					'lh'      => '0.9',
					'px'      => '46px',
					'class'   => 'ratio-num',
				)
			)
			. "\n\n"
			. pumppress_sites_ratio_p(
				pumppress_sites_text( __( 'per month', 'pumpmedya-sites' ) ) . '<br>' . pumppress_sites_text( $plan['vat_note'] ),
				array(
					'color' => 'subtle',
					'px'    => '12px',
					'lh'    => '1.4',
				)
			),
			array(
				'border' => array(
					'top'    => array( '1px', 'solid', 'line' ),
					'bottom' => array( '1px', 'solid', 'line' ),
				),
				'pad'    => array(
					'top'    => '14px',
					'bottom' => '16px',
				),
				'gap'    => '10px',
				'layout' => '{"type":"flex","flexWrap":"nowrap","verticalAlignment":"bottom"}',
			)
		);

		/* translators: %s: monthly price when twelve months are paid up front. */
		$annual = sprintf( __( '£%s per month billed yearly', 'pumpmedya-sites' ), $plan['annual'] );

		$cards[] = pumppress_sites_ratio_group(
			$flag
			. pumppress_sites_ratio_h( pumppress_sites_text( $plan['name'] ), 3 ) . "\n\n"
			. pumppress_sites_ratio_p( pumppress_sites_text( $plan['who'] ), array( 'color' => 'subtle', 'px' => '14px', 'class' => 'ratio-who' ) ) . "\n\n"
			. $price . "\n\n"
			. pumppress_sites_ratio_p( pumppress_sites_text( $annual ), array( 'color' => 'accent-deep', 'px' => '13px', 'weight' => '600', 'class' => 'ratio-num' ) ) . "\n\n"
			. pumppress_sites_ratio_ticks( $plan['features'] ) . "\n\n"
			. '<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->' . "\n"
			. '<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--30)">'
			/* translators: %s: plan name. */
			. pumppress_sites_ratio_button( sprintf( __( 'Start with %s', 'pumpmedya-sites' ), $plan['name'] ), pumppress_sites_ratio_url( 'contact' ) . '?plan=' . $plan['key'], $plan['featured'] ? 'blue' : 'line', true )
			. "</div>\n<!-- /wp:buttons -->",
			array(
				'class'  => 'ratio-plan' . ( $plan['featured'] ? ' ratio-plan-featured' : '' ),
				'bg'     => 'base',
				'border' => array( 'all' => array( $plan['featured'] ? '1.5px' : '1px', 'solid', $plan['featured'] ? 'accent' : 'line' ) ),
				'radius' => '14px',
				'pad'    => array(
					'top'    => '26px',
					'right'  => '24px',
					'bottom' => '24px',
					'left'   => '24px',
				),
				'gap'    => '14px',
			)
		);
	}

	return pumppress_sites_ratio_group(
		pumppress_sites_grid( implode( "\n\n", $cards ), 3, '17rem', '', '18px' )
		. "\n\n"
		. pumppress_sites_ratio_p( pumppress_sites_text( __( 'All plans include your accounting software licence, unlimited questions and a named accountant. Prices exclude VAT. Nothing is charged until the engagement letter is signed.', 'pumpmedya-sites' ) ), array( 'color' => 'subtle', 'px' => '13px', 'class' => 'ratio-plans-note' ) ),
		array(
			'margin' => '40px',
			'gap'    => '20px',
			'anchor' => $anchor,
		)
	);
}

/**
 * Plan comparison table.
 *
 * @return string
 */
function pumppress_sites_ratio_compare_table() {
	$head = '<th scope="col">' . pumppress_sites_text( __( 'What you get', 'pumpmedya-sites' ) ) . '</th>';
	foreach ( pumppress_sites_ratio_plans() as $plan ) {
		$head .= '<th scope="col">' . pumppress_sites_text( $plan['name'] ) . '</th>';
	}

	$body = '';
	foreach ( pumppress_sites_ratio_plan_compare() as $row ) {
		$body .= '<tr><th scope="row">' . pumppress_sites_text( $row[0] ) . '</th><td>' . pumppress_sites_text( $row[1] ) . '</td><td>' . pumppress_sites_text( $row[2] ) . '</td><td>' . pumppress_sites_text( $row[3] ) . '</td></tr>';
	}

	$table = '<!-- wp:table {"hasFixedLayout":false,"className":"ratio-compare"} -->' . "\n"
		. '<figure class="wp-block-table ratio-compare"><table><thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></figure>'
		. "\n<!-- /wp:table -->";

	return pumppress_sites_ratio_group(
		$table,
		array(
			'class'  => 'ratio-compare-card',
			'bg'     => 'base',
			'border' => array( 'all' => array( '1px', 'solid', 'line' ) ),
			'radius' => '14px',
			'margin' => '32px',
		)
	);
}

/**
 * Switching steps.
 *
 * @return string
 */
function pumppress_sites_ratio_steps() {
	$out = array();
	foreach ( pumppress_sites_ratio_switch_steps() as $index => $step ) {
		$out[] = pumppress_sites_ratio_group(
			'<!-- wp:paragraph {"className":"ratio-badge ratio-num","style":{"typography":{"fontSize":"14px","fontWeight":"700"}},"backgroundColor":"contrast","textColor":"base","fontFamily":"display"} -->' . "\n"
			. '<p class="has-base-color has-contrast-background-color has-text-color has-background has-display-font-family ratio-badge ratio-num" style="font-size:14px;font-weight:700">' . (int) ( $index + 1 ) . "</p>\n<!-- /wp:paragraph -->\n\n"
			. pumppress_sites_ratio_h( pumppress_sites_text( $step[0] ), 3 ) . "\n\n"
			. pumppress_sites_ratio_p( pumppress_sites_text( $step[1] ), array( 'color' => 'muted', 'size' => 'small' ) ) . "\n\n"
			. pumppress_sites_ratio_p( pumppress_sites_text( $step[2] ), array( 'color' => 'accent', 'px' => '12px', 'weight' => '600', 'ls' => '0.08em', 'upper' => true, 'class' => 'ratio-num' ) ),
			array(
				'border' => array( 'top' => array( '2px', 'solid', 'contrast' ) ),
				'pad'    => array( 'top' => '22px' ),
				'gap'    => '12px',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 4, '13rem', '50', '28px' );
}

/**
 * Integration chips.
 *
 * @return string
 */
function pumppress_sites_ratio_integration_chips() {
	$out = array();
	foreach ( pumppress_sites_ratio_integrations() as $item ) {
		$out[] = pumppress_sites_ratio_group(
			pumppress_sites_ratio_p( pumppress_sites_text( $item[0] ), array( 'px' => '14px', 'weight' => '600' ) ) . "\n\n"
			. pumppress_sites_ratio_p( pumppress_sites_text( $item[1] ), array( 'color' => 'subtle', 'px' => '12px' ) ),
			array(
				'bg'     => 'base',
				'border' => array( 'all' => array( '1px', 'solid', 'line' ) ),
				'radius' => '999px',
				'pad'    => array(
					'top'    => '10px',
					'right'  => '16px',
					'bottom' => '10px',
					'left'   => '16px',
				),
				'gap'    => '8px',
				'layout' => '{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}',
				'class'  => 'ratio-chip',
			)
		);
	}

	return pumppress_sites_ratio_group(
		implode( "\n\n", $out ),
		array(
			'margin' => '32px',
			'gap'    => '10px',
			'layout' => '{"type":"flex","flexWrap":"wrap"}',
		)
	);
}

/**
 * Deadline list.
 *
 * @return string
 */
function pumppress_sites_ratio_deadline_list() {
	$out = array();
	foreach ( pumppress_sites_ratio_deadlines() as $item ) {
		$date = pumppress_sites_ratio_group(
			pumppress_sites_ratio_p(
				pumppress_sites_text( $item[2] ),
				array(
					'display' => true,
					'weight'  => '700',
					'lh'      => '1',
					'px'      => '34px',
					'color'   => 'accent',
					'align'   => 'center',
					'class'   => 'ratio-num',
				)
			)
			. "\n\n"
			. pumppress_sites_ratio_p(
				pumppress_sites_text( $item[3] ),
				array(
					'color' => 'subtle',
					'px'    => '11px',
					'ls'    => '0.1em',
					'upper' => true,
					'align' => 'center',
				)
			),
			array(
				'class'  => 'ratio-dl-date',
				'bg'     => 'tint',
				'radius' => '8px',
				'pad'    => array(
					'top'    => '14px',
					'right'  => '10px',
					'bottom' => '14px',
					'left'   => '10px',
				),
				'gap'    => '5px',
			)
		);

		/* translators: %s: due date. */
		$due = sprintf( __( 'Due %s', 'pumpmedya-sites' ), $item[4] );

		$body = pumppress_sites_ratio_group(
			pumppress_sites_ratio_h( pumppress_sites_text( $item[0] ), 3 ) . "\n\n"
			. pumppress_sites_ratio_p( pumppress_sites_text( $item[1] ), array( 'color' => 'subtle', 'px' => '14px' ) ) . "\n\n"
			. pumppress_sites_ratio_p( pumppress_sites_text( $due ), array( 'color' => 'muted', 'px' => '14px', 'weight' => '600', 'class' => 'ratio-num' ) ),
			array( 'gap' => '6px' )
		);

		$out[] = pumppress_sites_ratio_group(
			$date . "\n\n" . $body,
			array(
				'class'  => 'ratio-dl',
				'bg'     => 'base',
				'border' => array( 'all' => array( '1px', 'solid', 'line' ) ),
				'radius' => '14px',
				'pad'    => array(
					'top'    => '20px',
					'right'  => '22px',
					'bottom' => '20px',
					'left'   => '22px',
				),
				'gap'    => '20px',
				'layout' => '{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}',
			)
		);
	}

	return pumppress_sites_ratio_group(
		implode( "\n\n", $out ),
		array(
			'margin' => '36px',
			'gap'    => '16px',
		)
	);
}

/**
 * Client story cards.
 *
 * @param int  $count  Number of stories.
 * @param bool $detail Show the client name in front of the sector and an anchor on every card.
 * @return string
 */
function pumppress_sites_ratio_story_cards( $count = 6, $detail = false ) {
	$out = array();
	foreach ( array_slice( pumppress_sites_ratio_stories(), 0, $count ) as $story ) {
		$tag = $detail ? $story['name'] . ', ' . $story['sector'] : $story['sector'];

		$body = pumppress_sites_ratio_group(
			pumppress_sites_ratio_p( pumppress_sites_text( $tag ), array( 'color' => 'subtle', 'px' => '12px', 'weight' => '600', 'ls' => '0.1em', 'upper' => true ) ) . "\n\n"
			. pumppress_sites_ratio_h( pumppress_sites_text( $story['headline'] ), 3 ) . "\n\n"
			. pumppress_sites_ratio_p( pumppress_sites_text( $story['body'] ), array( 'color' => 'muted', 'size' => 'small' ) ) . "\n\n"
			. pumppress_sites_ratio_group(
				pumppress_sites_ratio_p( pumppress_sites_text( $story['metric'] ), array( 'display' => true, 'weight' => '700', 'ls' => '-0.03em', 'px' => '30px', 'lh' => '1.1', 'color' => 'accent', 'class' => 'ratio-num' ) ) . "\n\n"
				. pumppress_sites_ratio_p( pumppress_sites_text( $story['metric_label'] ), array( 'color' => 'subtle', 'px' => '13px' ) ),
				array(
					'class'  => 'ratio-metric',
					'border' => array( 'top' => array( '1px', 'solid', 'line' ) ),
					'pad'    => array( 'top' => '16px' ),
					'gap'    => '10px',
					'layout' => '{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}',
				)
			),
			array(
				'class' => 'ratio-story-body',
				'pad'   => array(
					'top'    => '24px',
					'right'  => '24px',
					'bottom' => '26px',
					'left'   => '24px',
				),
				'gap'   => '12px',
			)
		);

		$out[] = pumppress_sites_ratio_group(
			pumppress_sites_image( 'ratio', $story['img'], '', '16/9' ) . "\n\n" . $body,
			array(
				'class'  => 'ratio-story',
				'bg'     => 'base',
				'border' => array( 'all' => array( '1px', 'solid', 'line' ) ),
				'radius' => '14px',
				'gap'    => '0',
				'anchor' => $detail ? $story['slug'] : '',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 2, '20rem', '', '18px' );
}

/**
 * Details block (accordion item).
 *
 * @param string $summary Summary text.
 * @param string $inner   Inner blocks.
 * @param bool   $open    Open by default.
 * @param string $class   Extra class.
 * @return string
 */
function pumppress_sites_ratio_details( $summary, $inner, $open = false, $class = '' ) {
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
 * Questions as Details blocks, the first one open.
 *
 * @param int $limit Number of questions or 0 for all.
 * @return string
 */
function pumppress_sites_ratio_faq_list( $limit = 0 ) {
	$items = pumppress_sites_ratio_faqs();
	if ( $limit > 0 ) {
		$items = array_slice( $items, 0, $limit );
	}

	$out = array();
	foreach ( $items as $index => $item ) {
		$out[] = pumppress_sites_ratio_details(
			$item[0],
			pumppress_sites_ratio_p( pumppress_sites_text( $item[1] ), array( 'color' => 'muted' ) ),
			0 === $index,
			'ratio-faq'
		);
	}

	return pumppress_sites_ratio_group(
		implode( "\n\n", $out ),
		array(
			'class'  => 'ratio-faqs',
			'margin' => '32px',
			'border' => array( 'top' => array( '1px', 'solid', 'line' ) ),
			'gap'    => '0',
		)
	);
}

/**
 * Team cards.
 *
 * @return string
 */
function pumppress_sites_ratio_people() {
	$cards = array();
	foreach ( pumppress_sites_ratio_team() as $person ) {
		$cards[] = pumppress_sites_ratio_group(
			pumppress_sites_image( 'ratio', $person['img'], $person['name'], '1/1' ) . "\n\n"
			. pumppress_sites_ratio_group(
				pumppress_sites_ratio_h( pumppress_sites_text( $person['name'] ), 3, array( 'px' => '18px' ) ) . "\n\n"
				. pumppress_sites_ratio_p( pumppress_sites_text( $person['role'] ), array( 'color' => 'accent', 'px' => '13px', 'weight' => '600' ) ) . "\n\n"
				. pumppress_sites_ratio_p( pumppress_sites_text( $person['reg'] ), array( 'color' => 'subtle', 'px' => '12px', 'class' => 'ratio-num' ) ) . "\n\n"
				. pumppress_sites_ratio_p( pumppress_sites_text( $person['bio'] ), array( 'color' => 'muted', 'px' => '14px' ) ),
				array(
					'pad' => array(
						'top'    => '18px',
						'right'  => '20px',
						'bottom' => '22px',
						'left'   => '20px',
					),
					'gap' => '6px',
				)
			),
			array(
				'class'  => 'ratio-person',
				'bg'     => 'base',
				'border' => array( 'all' => array( '1px', 'solid', 'line' ) ),
				'radius' => '14px',
				'gap'    => '0',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $cards ), 4, '14rem', '40', '18px' );
}

/**
 * Service rows: number, title, text and the price with its turnaround.
 *
 * @return string
 */
function pumppress_sites_ratio_service_rows() {
	$rows = array();
	foreach ( pumppress_sites_ratio_services() as $index => $service ) {
		$columns = pumppress_sites_ratio_columns(
			array(
				pumppress_sites_ratio_p(
					pumppress_sites_text( str_pad( (string) ( $index + 1 ), 2, '0', STR_PAD_LEFT ) ),
					array(
						'display' => true,
						'weight'  => '700',
						'ls'      => '0.04em',
						'px'      => '13px',
						'color'   => 'subtle',
						'class'   => 'ratio-num',
					)
				),
				pumppress_sites_ratio_h( pumppress_sites_text( $service['title'] ), 3 ),
				pumppress_sites_ratio_p( pumppress_sites_text( $service['blurb'] ), array( 'color' => 'muted', 'px' => '16px' ) ),
				pumppress_sites_ratio_p(
					pumppress_sites_text( $service['from'] ),
					array(
						'display' => true,
						'weight'  => '700',
						'ls'      => '-0.02em',
						'px'      => '19px',
						'lh'      => '1.2',
						'color'   => 'accent',
						'align'   => 'right',
						'class'   => 'ratio-meta ratio-num',
					)
				)
				. "\n\n"
				. pumppress_sites_ratio_p(
					pumppress_sites_text( $service['turnaround'] ),
					array(
						'color' => 'subtle',
						'px'    => '12px',
						'ls'    => '0.08em',
						'upper' => true,
						'align' => 'right',
						'class' => 'ratio-meta',
					)
				),
			),
			array( '5%', '28%', '42%', '25%' ),
			'24px',
			'top',
			false
		);

		$rows[] = pumppress_sites_ratio_group(
			$columns,
			array(
				'border' => array( 'bottom' => array( '1px', 'solid', 'line' ) ),
				'pad'    => array(
					'top'    => '26px',
					'bottom' => '26px',
				),
				'anchor' => $service['slug'],
			)
		);
	}

	return pumppress_sites_ratio_group(
		implode( "\n\n", $rows ),
		array(
			'border' => array( 'top' => array( '2px', 'solid', 'contrast' ) ),
			'margin' => '36px',
			'gap'    => '0',
		)
	);
}

/**
 * Footer link paragraph.
 *
 * @param string $label Label.
 * @param string $url   Link.
 * @return string
 */
function pumppress_sites_ratio_footer_link( $label, $url ) {
	return "<!-- wp:paragraph -->\n<p><a href=\"" . esc_url( $url ) . '">' . pumppress_sites_text( $label ) . "</a></p>\n<!-- /wp:paragraph -->";
}

/**
 * Footer column: a heading and links.
 *
 * @param string   $title Heading.
 * @param string[] $links Link blocks, already built.
 * @return string
 */
function pumppress_sites_ratio_footer_list( $title, array $links ) {
	return pumppress_sites_ratio_p( pumppress_sites_text( $title ), array( 'color' => 'base', 'display' => true, 'px' => '15px', 'weight' => '700', 'ls' => '-0.01em' ) ) . "\n\n"
		. '<!-- wp:group {"style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"flex","orientation":"vertical"}} -->' . "\n"
		. '<div class="wp-block-group">' . implode( "\n\n", $links ) . "</div>\n<!-- /wp:group -->";
}
