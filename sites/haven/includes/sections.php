<?php
/**
 * Haven: content and Haven specific sections used by the Haven patterns.
 *
 * Generic pieces (sections, headings, buttons, grids, columns, images) come
 * from the shared library in includes/blocks.php; this file holds the Haven
 * content, its colour choices and the builders for blocks the shared library
 * does not cover. Everything returns block markup in the form the block
 * editor saves, so a page opened and saved in the editor without changes
 * keeps the same content. Text is translatable and escaped here; the
 * patterns print the result.
 *
 * Willow Grove Care is a fictional care provider. Every name, number, fee
 * and rating is invented for the demo; nothing refers to a real company,
 * home or regulator record.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

if ( function_exists( 'pumppress_sites_haven_services' ) ) {
	return;
}

/**
 * Phone number of the home.
 *
 * @return string
 */
function pumppress_sites_haven_phone() {
	return '01242 210 480';
}

/**
 * Phone link of the home.
 *
 * @return string
 */
function pumppress_sites_haven_phone_href() {
	return 'tel:+441242210480';
}

/**
 * Phone number of the registered manager.
 *
 * @return string
 */
function pumppress_sites_haven_manager_phone() {
	return '01242 210 486';
}

/**
 * Phone link of the registered manager.
 *
 * @return string
 */
function pumppress_sites_haven_manager_phone_href() {
	return 'tel:+441242210486';
}

/**
 * Email address shown on the site.
 *
 * @return string
 */
function pumppress_sites_haven_email() {
	return 'enquiries@willowgrovecare.example';
}

/**
 * URL of an imported Haven page.
 *
 * @param string $page Page slug from site.json.
 * @return string
 */
function pumppress_sites_haven_url( $page ) {
	return pumppress_sites_page_url( 'haven', $page );
}

/**
 * Converts a spacing value from block attribute form to CSS.
 *
 * @param string $value Value such as 14px or var:preset|spacing|50.
 * @return string
 */
function pumppress_sites_haven_css( $value ) {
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
 *     @type array  $border Sides (all, top, bottom, left) to array( width, style, colour slug ).
 *     @type string $radius Border radius.
 *     @type array  $pad    Padding top, right, bottom, left (only the keys given).
 *     @type string $margin Top margin.
 *     @type string $gap    Block gap.
 *     @type string $layout Layout JSON, default is the default layout.
 *     @type string $class  Extra class.
 *     @type string $anchor HTML anchor.
 * }
 * @return string
 */
function pumppress_sites_haven_group( $inner, array $o = array() ) {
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

	if ( $o['border'] || $o['radius'] ) {
		$border_attr = array();
		foreach ( $o['border'] as $side => $b ) {
			if ( 'all' === $side ) {
				$border_attr[] = '"color":"var:preset|color|' . $b[2] . '","width":"' . $b[0] . '","style":"' . $b[1] . '"';
				$css[]         = 'border-color:var(--wp--preset--color--' . $b[2] . ')';
				$css[]         = 'border-style:' . $b[1];
				$css[]         = 'border-width:' . $b[0];
				$has_border    = true;
			} else {
				$border_attr[] = '"' . $side . '":{"color":"var:preset|color|' . $b[2] . '","style":"' . $b[1] . '","width":"' . $b[0] . '"}';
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
	if ( $o['margin'] ) {
		$spacing[] = '"margin":{"top":"' . $o['margin'] . '"}';
		$css[]     = 'margin-top:' . pumppress_sites_haven_css( $o['margin'] );
	}
	if ( $o['pad'] ) {
		$parts = array();
		foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {
			if ( isset( $o['pad'][ $side ] ) ) {
				$parts[] = '"' . $side . '":"' . $o['pad'][ $side ] . '"';
				$css[]   = 'padding-' . $side . ':' . pumppress_sites_haven_css( $o['pad'][ $side ] );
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
 * Paragraph with Haven typography options.
 *
 * @param string $html Paragraph HTML, already escaped.
 * @param array  $o {
 *     Optional.
 *
 *     @type string $color     Palette slug.
 *     @type string $size      Font size preset slug.
 *     @type string $px        Custom font size.
 *     @type string $weight    Font weight.
 *     @type string $ls        Letter spacing.
 *     @type string $lh        Line height.
 *     @type bool   $upper     Uppercase.
 *     @type bool   $display   Display font family.
 *     @type string $class     Extra class.
 * }
 * @return string
 */
function pumppress_sites_haven_p( $html, array $o = array() ) {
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

	$attrs = array();
	$class = array();
	if ( $o['class'] ) {
		$attrs[] = '"className":"' . $o['class'] . '"';
	}
	if ( $typo ) {
		$attrs[] = '"style":{"typography":{' . implode( ',', $typo ) . '}}';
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
		array_unshift( $class, $o['class'] );
	}

	$attrs = $attrs ? ' {' . implode( ',', $attrs ) . '}' : '';
	$class = $class ? ' class="' . implode( ' ', $class ) . '"' : '';
	$style = $css ? ' style="' . implode( ';', $css ) . '"' : '';

	return "<!-- wp:paragraph{$attrs} -->\n<p{$class}{$style}>" . $html . "</p>\n<!-- /wp:paragraph -->";
}

/**
 * Heading with Haven options.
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
function pumppress_sites_haven_h( $html, $level = 2, array $o = array() ) {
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
function pumppress_sites_haven_eyebrow( $text, $color = 'accent-deep' ) {
	return pumppress_sites_haven_p(
		pumppress_sites_text( $text ),
		array(
			'color'  => $color,
			'size'   => 'x-small',
			'weight' => '700',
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
 * @param string $color   Eyebrow colour.
 * @return string
 */
function pumppress_sites_haven_intro( $eyebrow, $title, $lead = '', $color = 'accent-deep' ) {
	return pumppress_sites_join(
		array(
			pumppress_sites_haven_eyebrow( $eyebrow, $color ),
			pumppress_sites_heading( $title ),
			$lead ? pumppress_sites_lead( $lead ) : '',
		)
	);
}

/**
 * Button.
 *
 * @param string $text  Label.
 * @param string $url   Link.
 * @param string $style navy, gold, line (navy outline) or cream.
 * @param bool   $large Large size.
 * @return string
 */
function pumppress_sites_haven_button( $text, $url, $style = 'navy', $large = false ) {
	$styles = array(
		'navy'  => array(),
		'gold'  => array(
			'background' => 'accent',
			'color'      => 'on-gold',
		),
		'line'  => array( 'outline' => true ),
		'cream' => array(
			'background' => 'surface',
			'color'      => 'navy',
			'border'     => '#e2dbcb',
		),
	);
	$args   = isset( $styles[ $style ] ) ? $styles[ $style ] : array();

	if ( ! $large ) {
		return pumppress_sites_button( $text, $url, $args );
	}

	$args = wp_parse_args(
		$args,
		array(
			'background' => '',
			'color'      => '',
			'outline'    => false,
			'border'     => '',
		)
	);

	$attrs = array();
	$links = array( 'wp-block-button__link' );
	if ( $args['background'] ) {
		$attrs[] = '"backgroundColor":"' . $args['background'] . '"';
	}
	if ( $args['color'] ) {
		$attrs[] = '"textColor":"' . $args['color'] . '"';
		$links[] = 'has-' . $args['color'] . '-color';
	}
	if ( $args['background'] ) {
		$links[] = 'has-' . $args['background'] . '-background-color';
	}
	if ( $args['color'] ) {
		$links[] = 'has-text-color';
	}
	if ( $args['background'] ) {
		$links[] = 'has-background';
	}
	if ( $args['outline'] ) {
		$attrs[] = '"className":"is-style-outline"';
	}
	$css   = array();
	$sattr = array();
	if ( $args['border'] ) {
		$sattr[] = '"border":{"color":"' . $args['border'] . '"}';
		$links[] = 'has-border-color';
		$css[]   = 'border-color:' . esc_attr( $args['border'] );
	}
	$sattr[] = '"spacing":{"padding":{"top":"17px","bottom":"17px","left":"32px","right":"32px"}}';
	$sattr[] = '"typography":{"fontSize":"17px"}';
	$attrs[] = '"style":{' . implode( ',', $sattr ) . '}';
	$links[] = 'has-custom-font-size';
	$links[] = 'wp-element-button';
	$css[]   = 'padding-top:17px;padding-right:32px;padding-bottom:17px;padding-left:32px;font-size:17px';

	$outer = 'wp-block-button' . ( $args['outline'] ? ' is-style-outline' : '' );

	return '<!-- wp:button {' . implode( ',', $attrs ) . "} -->\n<div class=\"{$outer}\"><a class=\"" . implode( ' ', $links ) . '" href="' . esc_url( $url ) . '" style="' . implode( ';', $css ) . '">' . pumppress_sites_text( $text ) . "</a></div>\n<!-- /wp:button -->";
}

/**
 * Image block for a Haven image.
 *
 * @param string $file   File in images/.
 * @param string $alt    Alt text.
 * @param string $ratio  Aspect ratio.
 * @param string $radius Border radius or ''.
 * @return string
 */
function pumppress_sites_haven_image( $file, $alt, $ratio = '4/3', $radius = '' ) {
	return pumppress_sites_image( 'haven', $file, $alt, $ratio, $radius );
}

/**
 * List with a gold tick in front of every item.
 *
 * @param string[] $items Items.
 * @param string   $color Palette slug for the text or ''.
 * @return string
 */
function pumppress_sites_haven_ticks( array $items, $color = 'muted' ) {
	$attrs = array( '"className":"haven-ticks"' );
	$class = array( 'wp-block-list', 'haven-ticks' );
	if ( $color ) {
		$attrs[] = '"textColor":"' . $color . '"';
		$class[] = 'has-' . $color . '-color has-text-color';
	}

	$li = array();
	foreach ( $items as $item ) {
		$li[] = "<!-- wp:list-item -->\n<li>" . pumppress_sites_text( $item ) . "</li>\n<!-- /wp:list-item -->";
	}

	return '<!-- wp:list {' . implode( ',', $attrs ) . "} -->\n<ul class=\"" . implode( ' ', $class ) . '">' . implode( "\n\n", $li ) . "</ul>\n<!-- /wp:list -->";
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
function pumppress_sites_haven_details( $summary, $inner, $open = false, $class = '' ) {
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
 * Navy page header for inner pages.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   H1.
 * @param string $lead    Lead.
 * @return string
 */
function pumppress_sites_haven_page_header( $eyebrow, $title, $lead ) {
	return pumppress_sites_page_header( $eyebrow, $title, $lead, 'navy', 'base', 'on-navy' );
}

/**
 * Cream closing band with a heading, a line and buttons.
 *
 * @param string   $title   Heading.
 * @param string   $text    Line under the heading.
 * @param string[] $buttons Button markup.
 * @return string
 */
function pumppress_sites_haven_band( $title, $text, array $buttons ) {
	$left = pumppress_sites_haven_group(
		pumppress_sites_join(
			array(
				pumppress_sites_haven_h( pumppress_sites_text( $title ), 2, array( 'color' => 'navy' ) ),
				pumppress_sites_paragraph( pumppress_sites_text( $text ), 'muted', '' ),
			)
		),
		array(
			'class' => 'haven-band-text',
			'gap'   => 'var:preset|spacing|20',
		)
	);

	$inner = pumppress_sites_haven_group(
		$left . "\n\n" . pumppress_sites_buttons( $buttons, '0' ),
		array(
			'align'  => 'wide',
			'gap'    => 'var:preset|spacing|50',
			'layout' => '{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}',
		)
	);

	return pumppress_sites_haven_group(
		$inner,
		array(
			'align'  => 'full',
			'bg'     => 'surface-deep',
			'border' => array( 'top' => array( '1px', 'solid', 'line' ) ),
			'margin' => '0',
			'pad'    => array(
				'top'    => 'var:preset|spacing|60',
				'bottom' => 'var:preset|spacing|60',
			),
			'layout' => '{"type":"constrained"}',
		)
	);
}

/**
 * The six kinds of care.
 *
 * @return array<int, array<string, mixed>>
 */
function pumppress_sites_haven_services() {
	$home = __( 'In the home', 'pumpmedya-sites' );
	$own  = __( 'At your own home', 'pumpmedya-sites' );

	return array(
		array(
			'slug'     => 'residential',
			'title'    => __( 'Residential care', 'pumpmedya-sites' ),
			'kind'     => $home,
			'blurb'    => __( 'For people who no longer manage alone at home but do not need nursing. Help with washing, dressing and medication, three cooked meals a day, and company whenever it is wanted.', 'pumpmedya-sites' ),
			'from'     => __( '£1,180', 'pumpmedya-sites' ),
			'unit'     => __( 'per week, all rooms en suite', 'pumpmedya-sites' ),
			'includes' => array(
				__( 'Personal care day and night', 'pumpmedya-sites' ),
				__( 'All meals, snacks and drinks', 'pumpmedya-sites' ),
				__( 'Laundry and room cleaning', 'pumpmedya-sites' ),
				__( 'Activities and outings', 'pumpmedya-sites' ),
				__( 'GP visits arranged', 'pumpmedya-sites' ),
			),
			'ask'      => __( 'Ask about residential care', 'pumpmedya-sites' ),
			'img'      => 'room-premium.svg',
		),
		array(
			'slug'     => 'dementia',
			'title'    => __( 'Dementia care', 'pumpmedya-sites' ),
			'kind'     => $home,
			'blurb'    => __( 'Fourteen rooms in Bramble Wing, laid out so people can walk freely and still find their own door. Every carer has completed accredited dementia training and works from a life history written with the family.', 'pumpmedya-sites' ),
			'from'     => __( '£1,340', 'pumpmedya-sites' ),
			'unit'     => __( 'per week, Bramble Wing', 'pumpmedya-sites' ),
			'includes' => array(
				__( 'Named carer and life history plan', 'pumpmedya-sites' ),
				__( 'Secure garden with a walking loop', 'pumpmedya-sites' ),
				__( 'Memory boxes at every door', 'pumpmedya-sites' ),
				__( 'Meals served without a fixed sitting', 'pumpmedya-sites' ),
				__( 'Support group for family carers', 'pumpmedya-sites' ),
			),
			'ask'      => __( 'Ask about dementia care', 'pumpmedya-sites' ),
			'img'      => 'room-bramble.svg',
		),
		array(
			'slug'     => 'nursing',
			'title'    => __( 'Nursing care', 'pumpmedya-sites' ),
			'kind'     => $home,
			'blurb'    => __( 'A registered nurse on duty twenty four hours a day for people with complex health needs, wounds, PEG feeding or advanced conditions. Funded Nursing Care is applied where the NHS assessment allows.', 'pumpmedya-sites' ),
			'from'     => __( '£1,495', 'pumpmedya-sites' ),
			'unit'     => __( 'per week, before FNC', 'pumpmedya-sites' ),
			'includes' => array(
				__( 'Registered nurse on site at all times', 'pumpmedya-sites' ),
				__( 'Wound, catheter and stoma care', 'pumpmedya-sites' ),
				__( 'Weekly GP round', 'pumpmedya-sites' ),
				__( 'Physiotherapy on referral', 'pumpmedya-sites' ),
				__( 'End of life care with the community team', 'pumpmedya-sites' ),
			),
			'ask'      => __( 'Ask about nursing care', 'pumpmedya-sites' ),
			'img'      => 'room-suite.svg',
		),
		array(
			'slug'     => 'respite',
			'title'    => __( 'Respite and short stays', 'pumpmedya-sites' ),
			'kind'     => $home,
			'blurb'    => __( 'From four nights to six weeks in a furnished room with everything provided. Families use it for a holiday, after a hospital discharge, or to try the home before deciding about a permanent move.', 'pumpmedya-sites' ),
			'from'     => __( '£1,290', 'pumpmedya-sites' ),
			'unit'     => __( 'per week, four nights minimum', 'pumpmedya-sites' ),
			'includes' => array(
				__( 'A room the same week when we have space', 'pumpmedya-sites' ),
				__( 'The same care as a permanent resident', 'pumpmedya-sites' ),
				__( 'Discharge beds held for the hospital', 'pumpmedya-sites' ),
				__( 'No notice period', 'pumpmedya-sites' ),
				__( 'Trial stays offset against the first month if you stay', 'pumpmedya-sites' ),
			),
			'ask'      => __( 'Ask about respite and short stays', 'pumpmedya-sites' ),
			'img'      => 'respite.svg',
		),
		array(
			'slug'     => 'home-care',
			'title'    => __( 'Care in your own home', 'pumpmedya-sites' ),
			'kind'     => $own,
			'blurb'    => __( 'Visits from half an hour upward across Cheltenham, Bishops Cleeve and Charlton Kings. The same two or three carers each week, so nobody has to explain themselves twice.', 'pumpmedya-sites' ),
			'from'     => __( '£29.50', 'pumpmedya-sites' ),
			'unit'     => __( 'per half hour visit', 'pumpmedya-sites' ),
			'includes' => array(
				__( 'Regular carers, named in advance', 'pumpmedya-sites' ),
				__( 'Medication support and prompts', 'pumpmedya-sites' ),
				__( 'Meal preparation and shopping', 'pumpmedya-sites' ),
				__( 'Company and appointment escorts', 'pumpmedya-sites' ),
				__( 'A family app showing every visit', 'pumpmedya-sites' ),
			),
			'ask'      => __( 'Ask about care in your own home', 'pumpmedya-sites' ),
			'img'      => 'home-care.svg',
		),
		array(
			'slug'     => 'live-in',
			'title'    => __( 'Live-in care', 'pumpmedya-sites' ),
			'kind'     => $own,
			'blurb'    => __( 'One carer living in the house on a two weeks on, two weeks off rota, with a daily break covered by a local carer. For couples who want to stay together, and for anyone who would rather not move at all.', 'pumpmedya-sites' ),
			'from'     => __( '£1,150', 'pumpmedya-sites' ),
			'unit'     => __( 'per week, one person', 'pumpmedya-sites' ),
			'includes' => array(
				__( 'A full time carer with their own room', 'pumpmedya-sites' ),
				__( 'A two hour break every day, covered', 'pumpmedya-sites' ),
				__( 'Night support up to two wakings', 'pumpmedya-sites' ),
				__( 'Household tasks and cooking', 'pumpmedya-sites' ),
				__( 'Pets stay at home too', 'pumpmedya-sites' ),
			),
			'ask'      => __( 'Ask about live-in care', 'pumpmedya-sites' ),
			'img'      => 'live-in.svg',
		),
	);
}

/**
 * Regulator rating card.
 *
 * @return string
 */
function pumppress_sites_haven_rating_card() {
	$domains = array(
		array( __( 'Safe', 'pumpmedya-sites' ), __( 'Good', 'pumpmedya-sites' ), false ),
		array( __( 'Effective', 'pumpmedya-sites' ), __( 'Good', 'pumpmedya-sites' ), false ),
		array( __( 'Caring', 'pumpmedya-sites' ), __( 'Outstanding', 'pumpmedya-sites' ), true ),
		array( __( 'Responsive', 'pumpmedya-sites' ), __( 'Good', 'pumpmedya-sites' ), false ),
		array( __( 'Well-led', 'pumpmedya-sites' ), __( 'Good', 'pumpmedya-sites' ), false ),
	);

	$badge = pumppress_sites_haven_group(
		pumppress_sites_haven_p(
			pumppress_sites_text( __( 'Good', 'pumpmedya-sites' ) ),
			array(
				'px'      => '21px',
				'lh'      => '1.2',
				'display' => true,
			)
		),
		array(
			'bg'     => 'navy',
			'color'  => 'base',
			'radius' => '10px',
			'pad'    => array(
				'top'    => '10px',
				'right'  => '16px',
				'bottom' => '10px',
				'left'   => '16px',
			),
		)
	);

	$title = pumppress_sites_haven_group(
		pumppress_sites_join(
			array(
				pumppress_sites_haven_p(
					pumppress_sites_text( __( 'Care Quality Commission rating', 'pumpmedya-sites' ) ),
					array(
						'color'  => 'navy',
						'weight' => '700',
						'lh'     => '1.3',
					)
				),
				pumppress_sites_haven_p(
					pumppress_sites_text( __( 'Inspected 14 March 2026', 'pumpmedya-sites' ) ),
					array(
						'color' => 'subtle',
						'size'  => 'x-small',
						'lh'    => '1.3',
					)
				),
			)
		),
		array(
			'gap'    => '2px',
			'layout' => '{"type":"flex","orientation":"vertical"}',
		)
	);

	$head = pumppress_sites_haven_group(
		$badge . "\n\n" . $title,
		array(
			'gap'    => '14px',
			'layout' => '{"type":"flex","flexWrap":"nowrap"}',
		)
	);

	$rows = array();
	foreach ( $domains as $domain ) {
		$rows[] = pumppress_sites_haven_group(
			pumppress_sites_haven_p( pumppress_sites_text( $domain[0] ), array( 'color' => 'muted', 'size' => 'small' ) ) . "\n\n"
				. pumppress_sites_haven_p(
					pumppress_sites_text( $domain[1] ),
					array(
						'color'  => $domain[2] ? 'accent-deep' : 'navy',
						'size'   => 'small',
						'weight' => '700',
					)
				),
			array(
				'border' => array( 'bottom' => array( '1px', 'solid', 'line' ) ),
				'pad'    => array(
					'top'    => '9px',
					'bottom' => '9px',
				),
				'layout' => '{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}',
			)
		);
	}

	$list = pumppress_sites_haven_group(
		implode( "\n\n", $rows ),
		array(
			'border' => array( 'top' => array( '1px', 'solid', 'line' ) ),
			'margin' => '18px',
			'gap'    => '0',
		)
	);

	return pumppress_sites_haven_group(
		pumppress_sites_join(
			array(
				$head,
				$list,
				pumppress_sites_haven_p(
					pumppress_sites_text( __( 'Our full inspection report is on the wall by reception and we will post you a copy on request.', 'pumpmedya-sites' ) ),
					array(
						'color' => 'subtle',
						'size'  => 'x-small',
					)
				),
			)
		),
		array(
			'bg'     => 'base',
			'border' => array( 'all' => array( '1px', 'solid', 'line' ) ),
			'radius' => '14px',
			'gap'    => '14px',
			'pad'    => array(
				'top'    => '22px',
				'right'  => '24px',
				'bottom' => '20px',
				'left'   => '24px',
			),
		)
	);
}

/**
 * Four steps from the first call to moving in, or four promises.
 *
 * @return array<int, array{0: string, 1: string}>
 */
function pumppress_sites_haven_steps() {
	return array(
		array( __( 'Call or send the form', 'pumpmedya-sites' ), __( 'You speak to Ruth, our registered manager, not to a call centre. She will say honestly whether we are the right home, including when we are not.', 'pumpmedya-sites' ) ),
		array( __( 'Come and look round', 'pumpmedya-sites' ), __( 'Any day between nine and eight, with or without notice. Stay for lunch, talk to residents and families, and see the rooms that are genuinely free.', 'pumpmedya-sites' ) ),
		array( __( 'A free care assessment', 'pumpmedya-sites' ), __( 'We visit you at home or on the ward at no cost. You get a written care plan and a written fee, with nothing hidden underneath it.', 'pumpmedya-sites' ) ),
		array( __( 'Moving in', 'pumpmedya-sites' ), __( 'We help with the paperwork, the funding forms and the move itself. The first four weeks are a trial for both sides and either can end it without notice.', 'pumpmedya-sites' ) ),
	);
}

/**
 * Step columns with a gold rule above each.
 *
 * @return string
 */
function pumppress_sites_haven_step_grid() {
	$out = array();
	foreach ( pumppress_sites_haven_steps() as $index => $step ) {
		/* translators: %s: step number. */
		$label = sprintf( __( 'Step %s', 'pumpmedya-sites' ), (string) ( $index + 1 ) );

		$out[] = pumppress_sites_haven_group(
			pumppress_sites_join(
				array(
					pumppress_sites_haven_p(
						pumppress_sites_text( $label ),
						array(
							'color'   => 'accent',
							'px'      => '15px',
							'weight'  => '600',
							'ls'      => '0.14em',
							'display' => true,
						)
					),
					pumppress_sites_haven_h( pumppress_sites_text( $step[0] ), 3, array( 'color' => 'base', 'px' => '21px' ) ),
					pumppress_sites_haven_p( pumppress_sites_text( $step[1] ), array( 'color' => 'on-navy', 'px' => '15.5px' ) ),
				)
			),
			array(
				'border' => array( 'top' => array( '2px', 'solid', 'accent' ) ),
				'pad'    => array( 'top' => '20px' ),
				'gap'    => '8px',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 4, '14rem', '50', '26px' );
}

/**
 * Cards for the six kinds of care.
 *
 * @return string
 */
function pumppress_sites_haven_care_cards() {
	$out = array();
	foreach ( pumppress_sites_haven_services() as $service ) {
		$link = '<a href="' . esc_url( pumppress_sites_haven_url( 'our-care' ) . '#' . $service['slug'] ) . '">' . pumppress_sites_text( $service['title'] ) . '</a>';

		$fee = pumppress_sites_haven_group(
			pumppress_sites_haven_p(
				pumppress_sites_text( $service['from'] ),
				array(
					'color'   => 'navy',
					'px'      => '26px',
					'weight'  => '500',
					'lh'      => '1.2',
					'display' => true,
				)
			) . "\n\n" . pumppress_sites_haven_p( pumppress_sites_text( $service['unit'] ), array( 'color' => 'subtle', 'size' => 'x-small' ) ),
			array(
				'border' => array( 'top' => array( '1px', 'solid', 'line' ) ),
				'pad'    => array( 'top' => '14px' ),
				'gap'    => '8px',
				'layout' => '{"type":"flex","flexWrap":"nowrap","verticalAlignment":"bottom"}',
			)
		);

		$body = pumppress_sites_haven_group(
			pumppress_sites_join(
				array(
					pumppress_sites_haven_p(
						pumppress_sites_text( $service['kind'] ),
						array(
							'color'  => 'accent-deep',
							'px'     => '12px',
							'weight' => '700',
							'ls'     => '0.14em',
							'upper'  => true,
						)
					),
					pumppress_sites_haven_h( $link, 3, array( 'color' => 'navy' ) ),
					pumppress_sites_haven_p(
						pumppress_sites_text( $service['blurb'] ),
						array(
							'color' => 'muted',
							'px'    => '15.5px',
							'lh'    => '1.65',
							'class' => 'haven-grow',
						)
					),
					$fee,
				)
			),
			array(
				'class'  => 'haven-card-body',
				'pad'    => array(
					'top'    => '22px',
					'right'  => '24px',
					'bottom' => '26px',
					'left'   => '24px',
				),
				'gap'    => '10px',
				'layout' => '{"type":"flex","orientation":"vertical","justifyContent":"stretch"}',
			)
		);

		$out[] = pumppress_sites_haven_group(
			pumppress_sites_haven_image( $service['img'], $service['title'], '16/10' ) . "\n\n" . $body,
			array(
				'class'  => 'haven-card',
				'bg'     => 'base',
				'border' => array( 'all' => array( '1px', 'solid', 'line' ) ),
				'radius' => '14px',
				'gap'    => '0',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '18rem', '50', '22px' );
}

/**
 * A day in the life.
 *
 * @return array<int, array<string, string>>
 */
function pumppress_sites_haven_day() {
	return array(
		array(
			'time'  => __( '07:00', 'pumpmedya-sites' ),
			'title' => __( 'Getting up, at your own pace', 'pumpmedya-sites' ),
			'body'  => __( 'Nobody is woken. Carers look in from seven, and if you would rather stay in bed until ten, breakfast comes to you. Beryl in room 12 has been up at half six for sixty years and is not about to change.', 'pumpmedya-sites' ),
			'img'   => 'room-standard.svg',
		),
		array(
			'time'  => __( '08:30', 'pumpmedya-sites' ),
			'title' => __( 'Breakfast in the orangery', 'pumpmedya-sites' ),
			'body'  => __( 'Cooked or continental, served until half ten. The kitchen is on site and the chef writes the menu around what people actually eat rather than around a supplier list.', 'pumpmedya-sites' ),
			'img'   => 'breakfast.svg',
		),
		array(
			'time'  => __( '10:30', 'pumpmedya-sites' ),
			'title' => __( 'Something to do, or nothing at all', 'pumpmedya-sites' ),
			'body'  => __( 'Gardening club on Tuesdays, choir on Thursdays, chair exercise most mornings, a minibus trip every Wednesday. Sitting in the bay window with the paper counts too.', 'pumpmedya-sites' ),
			'img'   => 'garden.svg',
		),
		array(
			'time'  => __( '12:30', 'pumpmedya-sites' ),
			'title' => __( 'Lunch, two courses', 'pumpmedya-sites' ),
			'body'  => __( 'Two hot choices and a lighter option, in the dining room or in your room. Families are welcome to eat with us at £6.50 a head if the kitchen knows the day before.', 'pumpmedya-sites' ),
			'img'   => 'dining.svg',
		),
		array(
			'time'  => __( '14:30', 'pumpmedya-sites' ),
			'title' => __( 'Visitors, hairdresser, chiropodist', 'pumpmedya-sites' ),
			'body'  => __( 'Visiting is open from nine to eight with no appointment. The salon runs Monday and Friday, the chiropodist every third week, and the optician and dentist come to the home.', 'pumpmedya-sites' ),
			'img'   => 'orangery.svg',
		),
		array(
			'time'  => __( '17:30', 'pumpmedya-sites' ),
			'title' => __( 'Supper and the evening', 'pumpmedya-sites' ),
			'body'  => __( 'A lighter meal, then the film club, cards or the quiet lounge. Night staff come on at eight and a registered nurse is in the building all night.', 'pumpmedya-sites' ),
			'img'   => 'lounge.svg',
		),
	);
}

/**
 * The day as six picture cards.
 *
 * @return string
 */
function pumppress_sites_haven_day_cards() {
	$out = array();
	foreach ( pumppress_sites_haven_day() as $item ) {
		$out[] = pumppress_sites_haven_group(
			pumppress_sites_join(
				array(
					pumppress_sites_haven_image( $item['img'], $item['title'], '4/3', '14px' ),
					pumppress_sites_haven_p(
						pumppress_sites_text( $item['time'] ),
						array(
							'color'   => 'accent-deep',
							'px'      => '13px',
							'weight'  => '700',
							'ls'      => '0.14em',
							'display' => true,
						)
					),
					pumppress_sites_haven_h( pumppress_sites_text( $item['title'] ), 3, array( 'color' => 'navy' ) ),
					pumppress_sites_haven_p( pumppress_sites_text( $item['body'] ), array( 'color' => 'muted', 'px' => '16px' ) ),
				)
			),
			array( 'gap' => '10px' )
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '17rem', '50', '34px' );
}

/**
 * Fees by kind of care, one details block per kind.
 *
 * @return string
 */
function pumppress_sites_haven_fees() {
	$out = array();
	foreach ( pumppress_sites_haven_services() as $index => $service ) {
		$price = pumppress_sites_haven_group(
			pumppress_sites_join(
				array(
					pumppress_sites_haven_p(
						pumppress_sites_text( __( 'Fees from', 'pumpmedya-sites' ) ),
						array(
							'color'  => 'accent',
							'size'   => 'x-small',
							'weight' => '700',
							'ls'     => '0.14em',
							'upper'  => true,
						)
					),
					pumppress_sites_haven_p(
						pumppress_sites_text( $service['from'] ),
						array(
							'color'   => 'base',
							'px'      => '48px',
							'weight'  => '500',
							'lh'      => '1.1',
							'display' => true,
						)
					),
					pumppress_sites_haven_p( pumppress_sites_text( $service['unit'] ), array( 'color' => 'on-navy', 'px' => '14px', 'lh' => '1.5' ) ),
				)
			),
			array(
				'bg'     => 'navy',
				'color'  => 'base',
				'radius' => '14px',
				'gap'    => '6px',
				'pad'    => array(
					'top'    => '28px',
					'right'  => '26px',
					'bottom' => '28px',
					'left'   => '26px',
				),
			)
		);

		$text = pumppress_sites_join(
			array(
				pumppress_sites_lead( $service['blurb'] ),
				pumppress_sites_haven_ticks( $service['includes'] ),
			)
		);

		$out[] = pumppress_sites_haven_details(
			$service['title'],
			pumppress_sites_columns( $price, $text, '30%' ),
			0 === $index,
			'haven-fee'
		);
	}

	return pumppress_sites_haven_group(
		implode( "\n\n", $out ),
		array(
			'class'  => 'haven-fees',
			'border' => array( 'all' => array( '1px', 'solid', 'line' ) ),
			'radius' => '14px',
			'margin' => 'var:preset|spacing|50',
			'gap'    => '0',
		)
	) . "\n\n" . pumppress_sites_haven_p(
		pumppress_sites_text( __( 'Every fee is confirmed in writing after a free assessment. We review fees once a year in April and give twenty eight days notice of any change.', 'pumpmedya-sites' ) ),
		array(
			'color' => 'subtle',
			'px'    => '14px',
		)
	);
}

/**
 * Family reviews as quote cards.
 *
 * @return string
 */
function pumppress_sites_haven_quotes() {
	$reviews = array(
		array( __( 'Mum moved in after a fall and I dreaded it. Six months on she is in the choir and I visit as a daughter again instead of as a carer. They ring me before I have to ring them.', 'pumpmedya-sites' ), __( 'Catherine H., daughter of a resident, Charlton Kings', 'pumpmedya-sites' ) ),
		array( __( 'Dad has vascular dementia and had been asked to leave another home. Bramble Wing settled him in a fortnight. Nobody here has once told us he is difficult.', 'pumpmedya-sites' ), __( 'Peter and Ann W., son and daughter in law, Prestbury', 'pumpmedya-sites' ) ),
		array( __( 'Two carers, both named, morning and evening for eleven months. If one is off, they tell me the day before who is coming instead. That is the whole difference.', 'pumpmedya-sites' ), __( 'Marcus D., home care client, Bishops Cleeve', 'pumpmedya-sites' ) ),
		array( __( 'The fee they quoted in February is the fee we pay now, and the annual review letter set out the reasoning. No surprises is worth a great deal at this stage.', 'pumpmedya-sites' ), __( 'Susan L., daughter of a resident, Cheltenham', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $reviews as $review ) {
		$out[] = pumppress_sites_haven_group(
			pumppress_sites_haven_p( pumppress_sites_text( $review[0] ), array( 'color' => 'contrast', 'px' => '17.5px', 'lh' => '1.72' ) ) . "\n\n"
				. pumppress_sites_haven_p( pumppress_sites_text( $review[1] ), array( 'color' => 'subtle', 'px' => '14px' ) ),
			array(
				'class'  => 'haven-quote',
				'bg'     => 'base',
				'border' => array( 'all' => array( '1px', 'solid', 'line' ) ),
				'radius' => '14px',
				'gap'    => '16px',
				'pad'    => array(
					'top'    => '30px',
					'right'  => '32px',
					'bottom' => '30px',
					'left'   => '32px',
				),
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 2, '20rem', '50', '22px' );
}

/**
 * The team.
 *
 * @return string
 */
function pumppress_sites_haven_team() {
	$people = array(
		array( 'team-ruth.svg', __( 'Ruth Callaway', 'pumpmedya-sites' ), __( 'Registered manager', 'pumpmedya-sites' ), __( 'Registered with the CQC since 2016. Started as a night carer in Stroud in 1999 and has run Willow Grove for nine years.', 'pumpmedya-sites' ) ),
		array( 'team-michael.svg', __( 'Michael Ofori', 'pumpmedya-sites' ), __( 'Deputy manager and clinical lead', 'pumpmedya-sites' ), __( 'Registered nurse, NMC 84H1042. Leads the nursing team and writes every care plan with the family in the room.', 'pumpmedya-sites' ) ),
		array( 'team-ana.svg', __( 'Ana Petrescu', 'pumpmedya-sites' ), __( 'Head of dementia care', 'pumpmedya-sites' ), __( 'Admiral Nurse trained. Runs Bramble Wing and the Thursday support group for families living with dementia.', 'pumpmedya-sites' ) ),
		array( 'team-dev.svg', __( 'Dev Sharma', 'pumpmedya-sites' ), __( 'Head chef', 'pumpmedya-sites' ), __( 'Twenty two years in hotel kitchens before this. Cooks for forty six people and knows what each one dislikes.', 'pumpmedya-sites' ) ),
		array( 'team-helen.svg', __( 'Helen Brackley', 'pumpmedya-sites' ), __( 'Activities and wellbeing lead', 'pumpmedya-sites' ), __( 'Plans the week around what residents ask for. Responsible for the choir, the allotment beds and the Wednesday minibus.', 'pumpmedya-sites' ) ),
		array( 'team-joyce.svg', __( 'Joyce Adeyemi', 'pumpmedya-sites' ), __( 'Home care coordinator', 'pumpmedya-sites' ), __( 'Builds the visiting rotas so the same carers see the same people. Answers the out of hours phone every other week.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $people as $person ) {
		$out[] = pumppress_sites_haven_group(
			pumppress_sites_join(
				array(
					pumppress_sites_haven_image( $person[0], $person[1], '1/1', '140px 140px 14px 14px' ),
					pumppress_sites_haven_h( pumppress_sites_text( $person[1] ), 3, array( 'color' => 'navy', 'px' => '21px' ) ),
					pumppress_sites_haven_p(
						pumppress_sites_text( $person[2] ),
						array(
							'color'  => 'accent-deep',
							'px'     => '13px',
							'weight' => '700',
							'ls'     => '0.12em',
							'upper'  => true,
						)
					),
					pumppress_sites_haven_p( pumppress_sites_text( $person[3] ), array( 'color' => 'muted', 'px' => '15.5px' ) ),
				)
			),
			array( 'gap' => '10px' )
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '16rem', '50', '26px' );
}

/**
 * Four stats.
 *
 * @return string
 */
function pumppress_sites_haven_stats() {
	$stats = array(
		array( __( '46', 'pumpmedya-sites' ), __( 'rooms, all en suite', 'pumpmedya-sites' ) ),
		array( __( '19%', 'pumpmedya-sites' ), __( 'staff turnover last year', 'pumpmedya-sites' ) ),
		array( __( '2 acres', 'pumpmedya-sites' ), __( 'of grounds and walled garden', 'pumpmedya-sites' ) ),
		array( __( '28 yrs', 'pumpmedya-sites' ), __( 'under the same family', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $stats as $stat ) {
		$out[] = pumppress_sites_haven_group(
			pumppress_sites_haven_p(
				pumppress_sites_text( $stat[0] ),
				array(
					'color'   => 'navy',
					'px'      => '42px',
					'weight'  => '500',
					'lh'      => '1.1',
					'display' => true,
				)
			) . "\n\n" . pumppress_sites_haven_p( pumppress_sites_text( $stat[1] ), array( 'color' => 'muted', 'size' => 'small' ) ),
			array(
				'border' => array( 'top' => array( '1px', 'solid', 'line' ) ),
				'pad'    => array( 'top' => '16px' ),
				'gap'    => '0',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 4, '7rem', '40', '24px' );
}

/**
 * The six care types as rows: picture, text, fee and ticks.
 *
 * @return string
 */
function pumppress_sites_haven_care_rows() {
	$out = array();
	foreach ( pumppress_sites_haven_services() as $service ) {
		$fee = pumppress_sites_haven_group(
			pumppress_sites_haven_p(
				pumppress_sites_text( $service['from'] ),
				array(
					'color'   => 'navy',
					'px'      => '30px',
					'weight'  => '500',
					'lh'      => '1.2',
					'display' => true,
				)
			) . "\n\n" . pumppress_sites_haven_p( pumppress_sites_text( $service['unit'] ), array( 'color' => 'subtle', 'px' => '14px' ) ),
			array(
				'margin' => '14px',
				'gap'    => '10px',
				'layout' => '{"type":"flex","flexWrap":"nowrap","verticalAlignment":"bottom"}',
			)
		);

		$text = pumppress_sites_join(
			array(
				pumppress_sites_haven_p(
					pumppress_sites_text( $service['kind'] ),
					array(
						'color'  => 'accent-deep',
						'px'     => '12px',
						'weight' => '700',
						'ls'     => '0.14em',
						'upper'  => true,
					)
				),
				pumppress_sites_haven_h( pumppress_sites_text( $service['title'] ), 2, array( 'color' => 'navy' ) ),
				pumppress_sites_lead( $service['blurb'] ),
				$fee,
				pumppress_sites_haven_ticks( $service['includes'] ),
				pumppress_sites_buttons( array( pumppress_sites_haven_button( $service['ask'], pumppress_sites_haven_url( 'contact' ), 'line' ) ), '30' ),
			)
		);

		$out[] = pumppress_sites_haven_group(
			pumppress_sites_columns( pumppress_sites_haven_image( $service['img'], $service['title'], '4/3', '120px 120px 14px 14px' ), $text, '30%' ),
			array(
				'border' => array( 'bottom' => array( '1px', 'solid', 'line' ) ),
				'pad'    => array(
					'top'    => '40px',
					'bottom' => '40px',
				),
				'gap'    => '0',
				'anchor' => $service['slug'],
			)
		);
	}

	return pumppress_sites_haven_group( implode( "\n\n", $out ), array( 'gap' => '0' ) );
}

/**
 * What the weekly fee includes, and what is charged separately.
 *
 * @return string
 */
function pumppress_sites_haven_included() {
	$included = array(
		__( 'A furnished en suite room, or bring your own furniture', 'pumpmedya-sites' ),
		__( 'All personal care, day and night', 'pumpmedya-sites' ),
		__( 'Every meal, snack and drink, including special diets', 'pumpmedya-sites' ),
		__( 'Laundry, room cleaning and linen', 'pumpmedya-sites' ),
		__( 'Activities, minibus trips and the gardens', 'pumpmedya-sites' ),
		__( 'GP, district nurse and pharmacy liaison', 'pumpmedya-sites' ),
		__( 'Wifi, a television point and a telephone in every room', 'pumpmedya-sites' ),
	);

	$extras = array(
		array( __( 'Hairdressing', 'pumpmedya-sites' ), __( 'from £14', 'pumpmedya-sites' ) ),
		array( __( 'Chiropody', 'pumpmedya-sites' ), __( '£28 a visit', 'pumpmedya-sites' ) ),
		array( __( 'Newspapers and magazines', 'pumpmedya-sites' ), __( 'at cost', 'pumpmedya-sites' ) ),
		array( __( 'Toiletries of your own choice', 'pumpmedya-sites' ), __( 'at cost', 'pumpmedya-sites' ) ),
		array( __( 'Escorted trips outside the minibus programme', 'pumpmedya-sites' ), __( '£22 an hour', 'pumpmedya-sites' ) ),
	);

	$rows = array();
	foreach ( $extras as $extra ) {
		$rows[] = pumppress_sites_haven_group(
			pumppress_sites_haven_p( pumppress_sites_text( $extra[0] ), array() ) . "\n\n"
				. pumppress_sites_haven_p( pumppress_sites_text( $extra[1] ), array( 'color' => 'navy', 'weight' => '700' ) ),
			array(
				'border' => array( 'bottom' => array( '1px', 'solid', 'line' ) ),
				'pad'    => array(
					'top'    => '12px',
					'bottom' => '12px',
				),
				'gap'    => '16px',
				'layout' => '{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}',
			)
		);
	}

	$extras_list = pumppress_sites_haven_group(
		implode( "\n\n", $rows ),
		array(
			'class'  => 'haven-extras',
			'border' => array( 'top' => array( '1px', 'solid', 'line' ) ),
			'margin' => '18px',
			'gap'    => '0',
		)
	);

	return pumppress_sites_join(
		array(
			pumppress_sites_haven_eyebrow( __( 'Included in the weekly fee', 'pumpmedya-sites' ) ),
			pumppress_sites_heading( __( 'No separate bill for ordinary life.', 'pumpmedya-sites' ) ),
			pumppress_sites_haven_ticks( $included ),
			pumppress_sites_haven_h( pumppress_sites_text( __( 'What is charged separately', 'pumpmedya-sites' ) ), 3, array( 'color' => 'navy' ) ),
			$extras_list,
		)
	);
}

/**
 * Four ways to pay for care, on navy.
 *
 * @return string
 */
function pumppress_sites_haven_funding() {
	$funding = array(
		array( __( 'Paying for care yourself', 'pumpmedya-sites' ), __( 'If your savings and property come to more than £23,250, the council will usually ask you to fund your own care. We publish our weekly fees, review them once a year in April, and give twenty eight days notice of any change.', 'pumpmedya-sites' ) ),
		array( __( 'Local authority funding', 'pumpmedya-sites' ), __( 'Gloucestershire County Council assess both your finances and your needs. We hold a contract with the council and accept their rate for residential care. Where a family chooses a larger room, a third party contribution applies and we set it out in writing before anyone commits.', 'pumpmedya-sites' ) ),
		array( __( 'NHS Funded Nursing Care', 'pumpmedya-sites' ), __( 'If you need nursing care, the NHS pays a weekly contribution towards the nursing part of the fee, currently £235.88. It is taken off your invoice rather than added to it, and we complete the paperwork with you.', 'pumpmedya-sites' ) ),
		array( __( 'NHS Continuing Healthcare', 'pumpmedya-sites' ), __( 'Where health needs are the main reason for care, the NHS may fund the whole placement. We sit in on the assessment with you and help you appeal if you disagree with the decision.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $funding as $item ) {
		$out[] = pumppress_sites_haven_group(
			pumppress_sites_haven_h( pumppress_sites_text( $item[0] ), 3, array( 'color' => 'base' ) ) . "\n\n"
				. pumppress_sites_haven_p( pumppress_sites_text( $item[1] ), array( 'color' => 'on-navy', 'size' => 'medium' ) ),
			array(
				'border' => array( 'top' => array( '1px', 'solid', 'navy-line' ) ),
				'pad'    => array(
					'top'    => '24px',
					'bottom' => '24px',
				),
				'gap'    => '8px',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 2, '22rem', '50', '0 46px' );
}

/**
 * Questions families ask, as details blocks.
 *
 * @return string
 */
function pumppress_sites_haven_faqs() {
	$faqs = array(
		array( __( 'Can we visit without booking?', 'pumpmedya-sites' ), __( 'Yes. Come between nine and eight on any day, including weekends. If you arrive at lunchtime we will find you a seat and a plate.', 'pumpmedya-sites' ) ),
		array( __( 'What happens if needs change?', 'pumpmedya-sites' ), __( 'We reassess and tell you before the fee changes, in writing, with twenty eight days notice. Because we are registered for nursing as well as residential care, most people never have to move again.', 'pumpmedya-sites' ) ),
		array( __( 'Can my relative bring their own furniture?', 'pumpmedya-sites' ), __( 'Rooms come furnished, but most people bring a chair, pictures and a bedspread, and some bring the whole bedroom. Anything electrical is tested on arrival by our maintenance team.', 'pumpmedya-sites' ) ),
		array( __( 'Are pets allowed?', 'pumpmedya-sites' ), __( 'Small pets can move in with you if you can care for them with help, and visiting dogs are welcome everywhere except the dining room. We have two house cats already.', 'pumpmedya-sites' ) ),
		array( __( 'How do you handle end of life care?', 'pumpmedya-sites' ), __( 'We hold a Gold Standards Framework accreditation and work with the community palliative team, so people can stay here rather than move to hospital. Families can stay overnight and we do not charge for the room.', 'pumpmedya-sites' ) ),
		array( __( 'What is your staff turnover?', 'pumpmedya-sites' ), __( 'Nineteen per cent last year against a sector average near twenty eight. Eleven of our carers have been here more than five years and we use no agency staff on the day shift.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $faqs as $index => $faq ) {
		$out[] = pumppress_sites_haven_details( $faq[0], pumppress_sites_paragraph( pumppress_sites_text( $faq[1] ), 'muted', '' ), 0 === $index, 'haven-faq' );
	}

	return pumppress_sites_haven_group(
		implode( "\n\n", $out ),
		array(
			'margin' => '36px',
			'border' => array( 'top' => array( '1px', 'solid', 'line' ) ),
			'gap'    => '0',
		)
	);
}

/**
 * Nine rooms and spaces as picture cards with a caption.
 *
 * @return string
 */
function pumppress_sites_haven_spaces() {
	$spaces = array(
		array( 'room-standard.svg', __( 'A standard en suite room', 'pumpmedya-sites' ), __( '16 m², garden or courtyard side', 'pumpmedya-sites' ) ),
		array( 'room-premium.svg', __( 'A premium room in the west wing', 'pumpmedya-sites' ), __( '22 m², bay window over the grounds', 'pumpmedya-sites' ) ),
		array( 'room-suite.svg', __( 'A companion suite for couples', 'pumpmedya-sites' ), __( '31 m², sitting room and two beds', 'pumpmedya-sites' ) ),
		array( 'room-bramble.svg', __( 'A Bramble Wing room', 'pumpmedya-sites' ), __( '18 m², memory box at the door', 'pumpmedya-sites' ) ),
		array( 'orangery.svg', __( 'The orangery', 'pumpmedya-sites' ), __( 'Breakfast, visitors and the Thursday choir', 'pumpmedya-sites' ) ),
		array( 'dining.svg', __( 'The dining room', 'pumpmedya-sites' ), __( 'Two sittings, or a tray in your room', 'pumpmedya-sites' ) ),
		array( 'lounge.svg', __( 'The quiet lounge', 'pumpmedya-sites' ), __( 'Books, the piano and no television', 'pumpmedya-sites' ) ),
		array( 'garden.svg', __( 'The walled garden', 'pumpmedya-sites' ), __( 'Raised beds, a level loop and a greenhouse', 'pumpmedya-sites' ) ),
		array( 'grounds.svg', __( 'The grounds', 'pumpmedya-sites' ), __( 'Two acres backing onto the escarpment', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $spaces as $space ) {
		$out[] = pumppress_sites_haven_group(
			pumppress_sites_join(
				array(
					pumppress_sites_haven_image( $space[0], $space[1], '4/3', '14px' ),
					pumppress_sites_haven_group(
						pumppress_sites_haven_p(
							pumppress_sites_text( $space[1] ),
							array(
								'color'   => 'navy',
								'px'      => '19px',
								'weight'  => '500',
								'lh'      => '1.3',
								'display' => true,
							)
						) . "\n\n" . pumppress_sites_haven_p( pumppress_sites_text( $space[2] ), array( 'color' => 'subtle', 'px' => '14px' ) ),
						array( 'gap' => '0' )
					),
				)
			),
			array( 'gap' => '12px' )
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '16rem', '50', '20px' );
}

/**
 * Contact details: label and value pairs.
 *
 * @return string
 */
function pumppress_sites_haven_contact_list() {
	$rows = array(
		array( __( 'The home', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_haven_phone_href() ) . '">' . esc_html( pumppress_sites_haven_phone() ) . '</a>', true ),
		array( __( 'Ruth Callaway, registered manager', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_haven_manager_phone_href() ) . '">' . esc_html( pumppress_sites_haven_manager_phone() ) . '</a>', true ),
		array( __( 'Email', 'pumpmedya-sites' ), '<a href="mailto:' . esc_attr( pumppress_sites_haven_email() ) . '">' . esc_html( pumppress_sites_haven_email() ) . '</a>', true ),
		array( __( 'Address', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Willow Grove House, Prestbury Road, Cheltenham GL52 3AB', 'pumpmedya-sites' ) ), false ),
		array( __( 'Hours', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Enquiries Mon to Fri 8:30 to 18:00, Sat 9:00 to 15:00. Visitors welcome any day, 9:00 to 20:00.', 'pumpmedya-sites' ) ), false ),
		array( __( 'Parking', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Twelve spaces on the drive, two of them accessible, and free parking on Prestbury Road after 18:00.', 'pumpmedya-sites' ) ), false ),
	);

	$out = array();
	foreach ( $rows as $row ) {
		$value = $row[2]
			? pumppress_sites_haven_p( $row[1], array( 'color' => 'navy', 'weight' => '600' ) )
			: pumppress_sites_haven_p( $row[1], array() );

		$out[] = pumppress_sites_haven_group(
			pumppress_sites_haven_p(
				pumppress_sites_text( $row[0] ),
				array(
					'color'  => 'subtle',
					'size'   => 'x-small',
					'weight' => '700',
					'ls'     => '0.12em',
					'upper'  => true,
				)
			) . "\n\n" . $value,
			array(
				'border' => array( 'bottom' => array( '1px', 'solid', 'line' ) ),
				'pad'    => array(
					'top'    => '14px',
					'bottom' => '14px',
				),
				'gap'    => '3px',
			)
		);
	}

	return pumppress_sites_haven_group(
		implode( "\n\n", $out ),
		array(
			'class'  => 'haven-contact-list',
			'border' => array( 'top' => array( '1px', 'solid', 'line' ) ),
			'margin' => '26px',
			'gap'    => '0',
		)
	);
}

/**
 * Contact card: two ways in, each with a button. Stands in for the form.
 *
 * @return string
 */
function pumppress_sites_haven_contact_card() {
	$paths = array(
		array( __( 'Arrange a visit', 'pumpmedya-sites' ), __( 'Look round the home, any day between 9:00 and 20:00', 'pumpmedya-sites' ), pumppress_sites_haven_button( __( 'Arrange a visit', 'pumpmedya-sites' ), pumppress_sites_haven_phone_href(), 'navy', true ) ),
		array( __( 'Talk to our care manager', 'pumpmedya-sites' ), __( 'Ruth calls you back the same working day', 'pumpmedya-sites' ), pumppress_sites_haven_button( __( 'Ask Ruth to call me', 'pumpmedya-sites' ), 'mailto:' . pumppress_sites_haven_email(), 'line', true ) ),
	);

	$out = array();
	foreach ( $paths as $path ) {
		$out[] = pumppress_sites_haven_group(
			pumppress_sites_join(
				array(
					pumppress_sites_haven_p( pumppress_sites_text( $path[0] ), array( 'color' => 'navy', 'weight' => '700' ) ),
					pumppress_sites_haven_p( pumppress_sites_text( $path[1] ), array( 'color' => 'subtle', 'size' => 'small', 'lh' => '1.5' ) ),
					pumppress_sites_buttons( array( $path[2] ), '20' ),
				)
			),
			array(
				'bg'     => 'base',
				'border' => array( 'all' => array( '1px', 'solid', 'line' ) ),
				'radius' => '12px',
				'gap'    => '3px',
				'pad'    => array(
					'top'    => '18px',
					'right'  => '20px',
					'bottom' => '20px',
					'left'   => '20px',
				),
			)
		);
	}

	/* translators: %s: phone number. */
	$note = sprintf( __( 'We reply the same working day, and never pass your details to anyone else. If it is urgent, ring %s.', 'pumpmedya-sites' ), pumppress_sites_haven_phone() );

	return pumppress_sites_haven_group(
		pumppress_sites_join(
			array(
				pumppress_sites_haven_p( pumppress_sites_text( __( 'What would you like to do?', 'pumpmedya-sites' ) ), array( 'color' => 'muted', 'size' => 'small', 'weight' => '700' ) ),
				implode( "\n\n", $out ),
				pumppress_sites_haven_p( pumppress_sites_text( $note ), array( 'color' => 'subtle', 'px' => '13.5px', 'lh' => '1.6' ) ),
			)
		),
		array(
			'bg'     => 'surface',
			'border' => array( 'all' => array( '1px', 'solid', 'line' ) ),
			'radius' => '14px',
			'gap'    => '16px',
			'pad'    => array(
				'top'    => '28px',
				'right'  => '30px',
				'bottom' => '32px',
				'left'   => '30px',
			),
		)
	);
}

/**
 * Map placeholder.
 *
 * @return string
 */
function pumppress_sites_haven_map() {
	return '<!-- wp:group {"style":{"dimensions":{"minHeight":"260px"},"border":{"width":"1px","style":"dashed","color":"var:preset|color|line","radius":"14px"},"spacing":{"margin":{"top":"24px"}}},"backgroundColor":"surface","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->' . "\n"
		. '<div class="wp-block-group has-border-color has-surface-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:dashed;border-width:1px;border-radius:14px;min-height:260px;margin-top:24px">'
		. '<!-- wp:paragraph {"style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.1em"}},"textColor":"subtle","fontSize":"x-small"} -->' . "\n"
		. '<p class="has-subtle-color has-text-color has-x-small-font-size" style="letter-spacing:0.1em;text-transform:uppercase">' . pumppress_sites_text( __( 'Map embed goes here', 'pumpmedya-sites' ) ) . "</p>\n<!-- /wp:paragraph -->"
		. "</div>\n<!-- /wp:group -->";
}
