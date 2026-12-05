<?php
/**
 * Belgrave Executive Cars: content and chauffeur specific sections used by
 * the chauffeur patterns.
 *
 * Generic pieces (sections, headings, buttons, grids, columns, images) come
 * from the shared library in includes/blocks.php; this file holds only the
 * Belgrave content and its colour choices. Everything returns block markup in
 * the form the block editor saves, so a page opened and saved in the editor
 * without changes keeps the same content. Text is translatable and escaped
 * here; the patterns print the result.
 *
 * Belgrave Executive Cars is a fictional business. Every name, price, licence
 * number and registration is invented for the demo.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

if ( function_exists( 'pumppress_sites_chauffeur_group' ) ) {
	return;
}

/**
 * Phone number shown on the site.
 *
 * @return string
 */
function pumppress_sites_chauffeur_phone() {
	return '020 7946 0318';
}

/**
 * Phone link.
 *
 * @return string
 */
function pumppress_sites_chauffeur_phone_href() {
	return 'tel:+442079460318';
}

/**
 * WhatsApp link of the duty office.
 *
 * @return string
 */
function pumppress_sites_chauffeur_whatsapp() {
	return 'https://wa.me/447700900418';
}

/**
 * Booking email address.
 *
 * @return string
 */
function pumppress_sites_chauffeur_email() {
	return 'bookings@belgraveexec.example';
}

/**
 * URL of an imported Belgrave page.
 *
 * @param string $page Page slug from site.json.
 * @return string
 */
function pumppress_sites_chauffeur_url( $page ) {
	return pumppress_sites_page_url( 'chauffeur', $page );
}

/**
 * Image block for a Belgrave image.
 *
 * @param string $file   File in images/.
 * @param string $alt    Alt text.
 * @param string $ratio  Aspect ratio.
 * @param string $radius Border radius or ''.
 * @return string
 */
function pumppress_sites_chauffeur_image( $file, $alt, $ratio = '4/3', $radius = '' ) {
	return pumppress_sites_image( 'chauffeur', $file, $alt, $ratio, $radius );
}

/**
 * Pounds, the way the price list prints them.
 *
 * @param int $amount Whole pounds.
 * @return string
 */
function pumppress_sites_chauffeur_gbp( $amount ) {
	return '£' . number_format( (int) $amount );
}

/**
 * Converts a preset reference ("var:preset|color|line") to its CSS custom
 * property, the way the editor writes it into inline styles.
 *
 * @param string $value Value.
 * @return string
 */
function pumppress_sites_chauffeur_css_value( $value ) {
	if ( 0 === strpos( $value, 'var:preset|' ) ) {
		$parts = explode( '|', substr( $value, 11 ) );
		return 'var(--wp--preset--' . $parts[0] . '--' . $parts[1] . ')';
	}
	return $value;
}

/**
 * Block comment attributes as the editor writes them.
 *
 * @param array $attrs Attributes.
 * @return string
 */
function pumppress_sites_chauffeur_attrs( array $attrs ) {
	return $attrs ? ' ' . wp_json_encode( $attrs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) : '';
}

/**
 * Typography styles in the order the editor writes them.
 *
 * @param array $type Typography attributes (fontSize, fontStyle, fontWeight, letterSpacing, lineHeight, textTransform).
 * @return string[]
 */
function pumppress_sites_chauffeur_type_css( array $type ) {
	$map = array(
		'fontSize'      => 'font-size',
		'fontStyle'     => 'font-style',
		'fontWeight'    => 'font-weight',
		'letterSpacing' => 'letter-spacing',
		'lineHeight'    => 'line-height',
		'textTransform' => 'text-transform',
	);
	$css = array();
	foreach ( $map as $key => $property ) {
		if ( isset( $type[ $key ] ) ) {
			$css[] = $property . ':' . $type[ $key ];
		}
	}
	return $css;
}

/**
 * Paragraph.
 *
 * @param string $html Paragraph HTML, already escaped.
 * @param array  $args {
 *     Optional.
 *
 *     @type string $class  Extra class.
 *     @type string $color  Palette slug for the text.
 *     @type string $size   Font size preset slug.
 *     @type string $family Font family preset slug.
 *     @type array  $type   Custom typography (see pumppress_sites_chauffeur_type_css()).
 *     @type string $align  Text alignment.
 * }
 * @return string
 */
function pumppress_sites_chauffeur_p( $html, array $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'class'  => '',
			'color'  => '',
			'size'   => '',
			'family' => '',
			'type'   => array(),
			'align'  => '',
		)
	);

	$attrs = array();
	$class = array();
	$type  = $args['type'];
	if ( $args['class'] ) {
		$attrs['className'] = $args['class'];
		$class[]            = $args['class'];
	}
	if ( $args['align'] ) {
		$type['textAlign'] = $args['align'];
		$class[]           = 'has-text-align-' . $args['align'];
	}
	if ( $type ) {
		$attrs['style'] = array( 'typography' => $type );
	}
	if ( $args['color'] ) {
		$attrs['textColor'] = $args['color'];
		$class[]            = 'has-' . $args['color'] . '-color has-text-color';
	}
	if ( $args['size'] ) {
		$attrs['fontSize'] = $args['size'];
	}
	if ( $args['family'] ) {
		$attrs['fontFamily'] = $args['family'];
		$class[]             = 'has-' . $args['family'] . '-font-family';
	}
	if ( $args['size'] ) {
		$class[] = 'has-' . $args['size'] . '-font-size';
	}

	$css   = pumppress_sites_chauffeur_type_css( $type );
	$class = $class ? ' class="' . implode( ' ', $class ) . '"' : '';
	$style = $css ? ' style="' . implode( ';', $css ) . '"' : '';

	return '<!-- wp:paragraph' . pumppress_sites_chauffeur_attrs( $attrs ) . " -->\n<p{$class}{$style}>" . $html . "</p>\n<!-- /wp:paragraph -->";
}

/**
 * Group.
 *
 * @param string $inner Inner blocks.
 * @param array  $args {
 *     Optional.
 *
 *     @type string $class      Extra class.
 *     @type string $align      full or wide.
 *     @type string $color      Palette slug for the text.
 *     @type string $background Palette slug for the background.
 *     @type array  $border     Border: color, style, width, radius for all sides, or top/right/bottom/left arrays of color, style, width.
 *     @type array  $margin     Margin: top, bottom.
 *     @type array  $padding    Padding: top, right, bottom, left.
 *     @type string $gap        Block gap.
 *     @type string $min_height Minimum height.
 *     @type array  $layout     Layout attribute.
 *     @type string $anchor     HTML anchor.
 * }
 * @return string
 */
function pumppress_sites_chauffeur_group( $inner, array $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'class'      => '',
			'align'      => '',
			'color'      => '',
			'background' => '',
			'border'     => array(),
			'margin'     => array(),
			'padding'    => array(),
			'gap'        => '',
			'min_height' => '',
			'layout'     => array( 'type' => 'default' ),
			'anchor'     => '',
		)
	);

	$attrs = array();
	$class = array( 'wp-block-group' );
	$css   = array();
	$style = array();

	if ( $args['class'] ) {
		$attrs['className'] = $args['class'];
		$class[]            = $args['class'];
	}
	if ( $args['align'] ) {
		$attrs['align'] = $args['align'];
		$class[]        = 'align' . $args['align'];
	}

	$border = $args['border'];
	if ( $border ) {
		$style['border'] = $border;
		if ( isset( $border['color'] ) ) {
			$class[] = 'has-border-color';
			$css[]   = 'border-color:' . pumppress_sites_chauffeur_css_value( $border['color'] );
		}
		if ( isset( $border['style'] ) ) {
			$css[] = 'border-style:' . $border['style'];
		}
		if ( isset( $border['width'] ) ) {
			$css[] = 'border-width:' . $border['width'];
		}
		foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {
			if ( isset( $border[ $side ] ) ) {
				$css[] = 'border-' . $side . '-color:' . pumppress_sites_chauffeur_css_value( $border[ $side ]['color'] );
				$css[] = 'border-' . $side . '-style:' . $border[ $side ]['style'];
				$css[] = 'border-' . $side . '-width:' . $border[ $side ]['width'];
			}
		}
		if ( isset( $border['radius'] ) ) {
			$css[] = 'border-radius:' . $border['radius'];
		}
	}

	if ( $args['min_height'] ) {
		$style['dimensions'] = array( 'minHeight' => $args['min_height'] );
		$css[]               = 'min-height:' . $args['min_height'];
	}

	$spacing = array();
	if ( $args['margin'] ) {
		$spacing['margin'] = $args['margin'];
		foreach ( array( 'top', 'bottom' ) as $side ) {
			if ( isset( $args['margin'][ $side ] ) ) {
				$css[] = 'margin-' . $side . ':' . pumppress_sites_chauffeur_css_value( $args['margin'][ $side ] );
			}
		}
	}
	if ( $args['padding'] ) {
		$spacing['padding'] = $args['padding'];
		foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {
			if ( isset( $args['padding'][ $side ] ) ) {
				$css[] = 'padding-' . $side . ':' . pumppress_sites_chauffeur_css_value( $args['padding'][ $side ] );
			}
		}
	}
	if ( '' !== $args['gap'] ) {
		$spacing['blockGap'] = $args['gap'];
	}
	if ( $spacing ) {
		$style['spacing'] = $spacing;
	}
	if ( $style ) {
		$attrs['style'] = $style;
	}

	if ( $args['background'] ) {
		$attrs['backgroundColor'] = $args['background'];
	}
	if ( $args['color'] ) {
		$attrs['textColor'] = $args['color'];
		$class[]            = 'has-' . $args['color'] . '-color';
	}
	if ( $args['background'] ) {
		$class[] = 'has-' . $args['background'] . '-background-color';
	}
	if ( $args['color'] ) {
		$class[] = 'has-text-color';
	}
	if ( $args['background'] ) {
		$class[] = 'has-background';
	}

	$attrs['layout'] = $args['layout'];
	if ( $args['anchor'] ) {
		$attrs['anchor'] = $args['anchor'];
	}

	$id  = $args['anchor'] ? ' id="' . esc_attr( $args['anchor'] ) . '"' : '';
	$css = $css ? ' style="' . implode( ';', $css ) . '"' : '';

	return '<!-- wp:group' . pumppress_sites_chauffeur_attrs( $attrs ) . " -->\n<div{$id} class=\"" . implode( ' ', $class ) . "\"{$css}>" . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * One hairline side of a border, for pumppress_sites_chauffeur_group().
 *
 * @param string $color Palette slug.
 * @return array
 */
function pumppress_sites_chauffeur_rule( $color = 'line' ) {
	return array(
		'color' => 'var:preset|color|' . $color,
		'style' => 'solid',
		'width' => '1px',
	);
}

/**
 * Heading with an optional class and size.
 *
 * @param string $text  Text.
 * @param int    $level Level.
 * @param string $class Extra class or ''.
 * @param string $size  Custom font size or ''.
 * @return string
 */
function pumppress_sites_chauffeur_heading( $text, $level = 2, $class = '', $size = '' ) {
	$level = (int) $level;
	$attrs = array();
	if ( 2 !== $level ) {
		$attrs['level'] = $level;
	}
	if ( $class ) {
		$attrs['className'] = $class;
	}
	if ( $size ) {
		$attrs['style'] = array( 'typography' => array( 'fontSize' => $size ) );
	}
	$css = $size ? ' style="font-size:' . $size . '"' : '';

	return '<!-- wp:heading' . pumppress_sites_chauffeur_attrs( $attrs ) . " -->\n<h{$level} class=\"wp-block-heading" . ( $class ? ' ' . $class : '' ) . "\"{$css}>" . pumppress_sites_text( $text ) . "</h{$level}>\n<!-- /wp:heading -->";
}

/**
 * Small uppercase label, champagne by default.
 *
 * @param string $text    Text.
 * @param string $color   Palette slug.
 * @param string $size    Font size.
 * @param string $spacing Letter spacing.
 * @return string
 */
function pumppress_sites_chauffeur_label( $text, $color = 'accent', $size = '11px', $spacing = '0.26em' ) {
	return pumppress_sites_chauffeur_p(
		pumppress_sites_text( $text ),
		array(
			'color' => $color,
			'type'  => array(
				'fontSize'      => $size,
				'textTransform' => 'uppercase',
				'letterSpacing' => $spacing,
				'fontWeight'    => '400',
			),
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
function pumppress_sites_chauffeur_intro( $eyebrow, $title, $lead = '' ) {
	return pumppress_sites_join(
		array(
			pumppress_sites_chauffeur_label( $eyebrow ),
			pumppress_sites_heading( $title ),
			$lead ? pumppress_sites_lead( $lead ) : '',
		)
	);
}

/**
 * Belgrave button.
 *
 * @param string $text  Label.
 * @param string $url   Link.
 * @param string $style champ (filled) or line (hairline outline).
 * @param bool   $large Larger padding and type.
 * @return string
 */
function pumppress_sites_chauffeur_button( $text, $url, $style = 'champ', $large = false ) {
	$outline = 'line' === $style;
	if ( ! $large ) {
		return pumppress_sites_button( $text, $url, array( 'outline' => $outline ) );
	}

	$attrs = $outline ? '{"className":"is-style-outline","style":' : '{"style":';
	return '<!-- wp:button ' . $attrs . '{"spacing":{"padding":{"top":"18px","bottom":"18px","left":"32px","right":"32px"}},"typography":{"fontSize":"13px"}}} -->' . "\n"
		. '<div class="wp-block-button' . ( $outline ? ' is-style-outline' : '' ) . '"><a class="wp-block-button__link has-custom-font-size wp-element-button" href="' . esc_url( $url ) . '" style="padding-top:18px;padding-right:32px;padding-bottom:18px;padding-left:32px;font-size:13px">' . pumppress_sites_text( $text ) . "</a></div>\n<!-- /wp:button -->";
}

/**
 * "Call 020 7946 0318".
 *
 * @return string
 */
function pumppress_sites_chauffeur_call_label() {
	/* translators: %s: phone number. */
	return sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_chauffeur_phone() );
}

/**
 * Full width section with a wide inner column. Panels get a faint ground and
 * hairlines top and bottom.
 *
 * @param string $inner  Inner blocks.
 * @param bool   $panel  Panel ground.
 * @param bool   $tight  No top padding.
 * @param string $anchor HTML anchor or ''.
 * @param bool   $wrap   Wrap the inner blocks in a wide group.
 * @return string
 */
function pumppress_sites_chauffeur_section( $inner, $panel = false, $tight = false, $anchor = '', $wrap = true ) {
	if ( $wrap ) {
		$inner = pumppress_sites_chauffeur_group( $inner, array( 'align' => 'wide' ) );
	}

	return pumppress_sites_chauffeur_group(
		$inner,
		array(
			'align'      => 'full',
			'background' => $panel ? 'surface' : '',
			'border'     => $panel ? array(
				'top'    => pumppress_sites_chauffeur_rule(),
				'bottom' => pumppress_sites_chauffeur_rule(),
			) : array(),
			'margin'     => array(
				'top'    => '0',
				'bottom' => '0',
			),
			'padding'    => array(
				'top'    => $tight ? '0' : 'var:preset|spacing|70',
				'bottom' => 'var:preset|spacing|70',
			),
			'layout'     => array( 'type' => 'constrained' ),
			'anchor'     => $anchor,
		)
	);
}

/**
 * Section head with a hairline under it: eyebrow and heading on the left,
 * a lead or a button on the right.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   Heading.
 * @param string $right   Right hand blocks.
 * @return string
 */
function pumppress_sites_chauffeur_head( $eyebrow, $title, $right ) {
	$left = pumppress_sites_chauffeur_group(
		pumppress_sites_join(
			array(
				pumppress_sites_chauffeur_label( $eyebrow ),
				pumppress_sites_heading( $title ),
			)
		)
	);

	return pumppress_sites_chauffeur_group(
		$left . "\n\n" . $right,
		array(
			'class'   => 'chauffeur-head',
			'border'  => array( 'bottom' => pumppress_sites_chauffeur_rule() ),
			'padding' => array( 'bottom' => '26px' ),
			'gap'     => '30px',
			'layout'  => array(
				'type'              => 'flex',
				'flexWrap'          => 'wrap',
				'justifyContent'    => 'space-between',
				'verticalAlignment' => 'bottom',
			),
		)
	);
}

/**
 * Lead paragraph for the right hand side of a section head.
 *
 * @param string $text Text.
 * @return string
 */
function pumppress_sites_chauffeur_head_lead( $text ) {
	return pumppress_sites_chauffeur_p(
		pumppress_sites_text( $text ),
		array(
			'class' => 'chauffeur-head-lead',
			'color' => 'muted',
			'size'  => 'lead',
		)
	);
}

/**
 * Inner page header: eyebrow, H1 and lead on the deep black band.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   H1.
 * @param string $lead    Lead.
 * @return string
 */
function pumppress_sites_chauffeur_page_header( $eyebrow, $title, $lead ) {
	$inner = pumppress_sites_join(
		array(
			pumppress_sites_chauffeur_label( $eyebrow ),
			pumppress_sites_chauffeur_heading( $title, 1, 'chauffeur-page-title' ),
			pumppress_sites_lead( $lead ),
		)
	);

	return pumppress_sites_chauffeur_group(
		pumppress_sites_chauffeur_group( $inner, array( 'align' => 'wide' ) ),
		array(
			'align'      => 'full',
			'background' => 'deep',
			'border'     => array( 'bottom' => pumppress_sites_chauffeur_rule() ),
			'margin'     => array(
				'top'    => '0',
				'bottom' => '0',
			),
			'padding'    => array(
				'top'    => 'var:preset|spacing|60',
				'bottom' => 'var:preset|spacing|60',
			),
			'layout'     => array( 'type' => 'constrained' ),
		)
	);
}

/**
 * Closing band: a champagne hairline, the heading and two buttons.
 *
 * @param string $title  Heading.
 * @param string $second Second button: array of label and URL.
 * @return string
 */
function pumppress_sites_chauffeur_band( $title, array $second ) {
	$inner = pumppress_sites_chauffeur_group(
		pumppress_sites_chauffeur_heading( $title, 2, 'chauffeur-band-title' ) . "\n\n"
		. pumppress_sites_buttons(
			array(
				pumppress_sites_chauffeur_button( pumppress_sites_chauffeur_call_label(), pumppress_sites_chauffeur_phone_href(), 'champ', true ),
				pumppress_sites_chauffeur_button( $second[0], $second[1], 'line', true ),
			),
			'0'
		),
		array(
			'align'  => 'wide',
			'gap'    => '28px',
			'layout' => array(
				'type'           => 'flex',
				'flexWrap'       => 'wrap',
				'justifyContent' => 'space-between',
			),
		)
	);

	return pumppress_sites_chauffeur_group(
		$inner,
		array(
			'align'      => 'full',
			'background' => 'surface',
			'border'     => array( 'top' => pumppress_sites_chauffeur_rule( 'accent' ) ),
			'margin'     => array(
				'top'    => '0',
				'bottom' => '0',
			),
			'padding'    => array(
				'top'    => 'var:preset|spacing|60',
				'bottom' => 'var:preset|spacing|60',
			),
			'layout'     => array( 'type' => 'constrained' ),
		)
	);
}

/**
 * Checklist with outlined diamonds.
 *
 * @param string[] $items Items.
 * @return string
 */
function pumppress_sites_chauffeur_checklist( array $items ) {
	$li = array();
	foreach ( $items as $item ) {
		$li[] = "<!-- wp:list-item -->\n<li>" . pumppress_sites_text( $item ) . "</li>\n<!-- /wp:list-item -->";
	}

	return '<!-- wp:list {"className":"chauffeur-check","textColor":"muted"} -->' . "\n"
		. '<ul class="wp-block-list chauffeur-check has-muted-color has-text-color">' . implode( "\n\n", $li ) . "</ul>\n<!-- /wp:list -->";
}

/**
 * Accordion row: a core Details block.
 *
 * @param string $summary Summary text.
 * @param string $inner   Inner blocks.
 * @param bool   $open    Open by default.
 * @return string
 */
function pumppress_sites_chauffeur_details( $summary, $inner, $open = false ) {
	$attrs = $open ? ' {"showContent":true,"className":"chauffeur-faq"}' : ' {"className":"chauffeur-faq"}';

	return "<!-- wp:details{$attrs} -->\n<details class=\"wp-block-details chauffeur-faq\"" . ( $open ? ' open' : '' ) . '><summary>' . pumppress_sites_text( $summary ) . '</summary>' . $inner . "</details>\n<!-- /wp:details -->";
}

/**
 * Cover block with an image from images/.
 *
 * @param string $file  File in images/.
 * @param string $alt   Alt text, '' for a decorative image.
 * @param string $inner Inner blocks.
 * @param array  $args  Optional: class, overlay (palette slug), dim (0-100), align (full or '').
 * @return string
 */
function pumppress_sites_chauffeur_cover( $file, $alt, $inner, array $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'class'   => '',
			'overlay' => 'deep',
			'dim'     => 70,
			'align'   => 'full',
		)
	);

	$url   = pumppress_sites_asset_url( 'chauffeur', 'images/' . $file );
	$attrs = array( '"url":' . wp_json_encode( $url, JSON_UNESCAPED_SLASHES ) );
	if ( '' !== $alt ) {
		$attrs[] = '"alt":' . wp_json_encode( $alt );
	}
	$attrs[] = '"dimRatio":' . (int) $args['dim'];
	$attrs[] = '"overlayColor":"' . $args['overlay'] . '"';
	$attrs[] = '"isUserOverlayColor":true';
	if ( $args['align'] ) {
		$attrs[] = '"align":"' . $args['align'] . '"';
	}
	if ( $args['class'] ) {
		$attrs[] = '"className":"' . $args['class'] . '"';
	}
	$attrs[] = '"layout":{"type":"constrained"}';

	$classes = array( 'wp-block-cover' );
	if ( $args['align'] ) {
		$classes[] = 'align' . $args['align'];
	}
	if ( $args['class'] ) {
		$classes[] = $args['class'];
	}

	$dim_class = ( 50 === (int) $args['dim'] ? '' : 'has-background-dim-' . ( 10 * (int) round( (int) $args['dim'] / 10 ) ) . ' ' ) . 'has-background-dim';
	$image     = '<img class="wp-block-cover__image-background" alt="' . pumppress_sites_alt( $alt ) . '" src="' . esc_url( $url ) . '" data-object-fit="cover"/>';

	return '<!-- wp:cover {' . implode( ',', $attrs ) . "} -->\n"
		. '<div class="' . implode( ' ', $classes ) . '"><span aria-hidden="true" class="wp-block-cover__background has-' . $args['overlay'] . '-background-color ' . $dim_class . '"></span>' . $image
		. '<div class="wp-block-cover__inner-container">' . $inner . "</div></div>\n<!-- /wp:cover -->";
}

/* ---------- Content ---------- */

/**
 * Licences and registrations.
 *
 * @return string[]
 */
function pumppress_sites_chauffeur_registrations() {
	return array(
		__( 'TfL private hire operator 09018234', 'pumpmedya-sites' ),
		__( 'Enhanced DBS on every driver', 'pumpmedya-sites' ),
		__( 'ICO registration ZA748210', 'pumpmedya-sites' ),
		__( 'GBP 5m public liability', 'pumpmedya-sites' ),
	);
}

/**
 * Airports.
 *
 * @return array<string, array{0: string, 1: string}> Label and note, keyed by airport.
 */
function pumppress_sites_chauffeur_airports() {
	return array(
		'lhr' => array( __( 'Heathrow (LHR)', 'pumpmedya-sites' ), __( 'All five terminals. Short stay parking included.', 'pumpmedya-sites' ) ),
		'lgw' => array( __( 'Gatwick (LGW)', 'pumpmedya-sites' ), __( 'North and South terminals, via the M23.', 'pumpmedya-sites' ) ),
		'lcy' => array( __( 'London City (LCY)', 'pumpmedya-sites' ), __( 'Kerbside pick-up or arrivals hall, your choice.', 'pumpmedya-sites' ) ),
		'stn' => array( __( 'Stansted (STN)', 'pumpmedya-sites' ), __( 'Mid stay parking included, no drop-off charge to you.', 'pumpmedya-sites' ) ),
		'ltn' => array( __( 'Luton (LTN)', 'pumpmedya-sites' ), __( 'Terminal pick-up, no shuttle bus at either end.', 'pumpmedya-sites' ) ),
	);
}

/**
 * Airport names without the code, for the column heads of the full price list.
 *
 * @return array<string, string>
 */
function pumppress_sites_chauffeur_airport_names() {
	return array(
		'lhr' => __( 'Heathrow', 'pumpmedya-sites' ),
		'lgw' => __( 'Gatwick', 'pumpmedya-sites' ),
		'lcy' => __( 'London City', 'pumpmedya-sites' ),
		'stn' => __( 'Stansted', 'pumpmedya-sites' ),
		'ltn' => __( 'Luton', 'pumpmedya-sites' ),
	);
}

/**
 * The fleet.
 *
 * @return array<string, array<string, mixed>> Keyed by class.
 */
function pumppress_sites_chauffeur_fleet() {
	return array(
		'executive' => array(
			'name'   => __( 'Executive', 'pumpmedya-sites' ),
			'model'  => __( 'Long-wheelbase executive saloon', 'pumpmedya-sites' ),
			'seats'  => 3,
			'cases'  => 2,
			'hourly' => 55,
			'mult'   => 1,
			'blurb'  => __( 'The everyday car. Quiet, unremarkable from the outside, and the one most of our account clients travel in twice a week.', 'pumpmedya-sites' ),
			'kit'    => array( __( 'Two large cases or three cabin bags', 'pumpmedya-sites' ), __( 'Bottled water and phone charging', 'pumpmedya-sites' ), __( 'Rear climate control', 'pumpmedya-sites' ), __( 'Every car under three years old', 'pumpmedya-sites' ) ),
			'img'    => 'fleet-executive.svg',
		),
		'first'     => array(
			'name'   => __( 'First', 'pumpmedya-sites' ),
			'model'  => __( 'Flagship limousine', 'pumpmedya-sites' ),
			'seats'  => 3,
			'cases'  => 2,
			'hourly' => 75,
			'mult'   => 1.35,
			'blurb'  => __( 'Long wheelbase, reclining rear seats and a partition of quiet between you and the road. Booked for boards, principals and long motorway legs.', 'pumpmedya-sites' ),
			'kit'    => array( __( 'Reclining rear seats with footrests', 'pumpmedya-sites' ), __( 'Rear tables and reading lights', 'pumpmedya-sites' ), __( 'Acoustic glass throughout', 'pumpmedya-sites' ), __( 'Daily newspapers on request', 'pumpmedya-sites' ) ),
			'img'    => 'fleet-first.svg',
		),
		'people'    => array(
			'name'   => __( 'People carrier', 'pumpmedya-sites' ),
			'model'  => __( 'Eight-seat executive people carrier', 'pumpmedya-sites' ),
			'seats'  => 7,
			'cases'  => 7,
			'hourly' => 70,
			'mult'   => 1.25,
			'blurb'  => __( 'Seven seats facing forward, a full height boot and a sliding door that opens onto the kerb. Families, crews and airport runs with real luggage.', 'pumpmedya-sites' ),
			'kit'    => array( __( 'Seven seats, seven large cases', 'pumpmedya-sites' ), __( 'Individual armrests and USB-C', 'pumpmedya-sites' ), __( 'Child seats fitted at no charge', 'pumpmedya-sites' ), __( 'Step-in height suits reduced mobility', 'pumpmedya-sites' ) ),
			'img'    => 'fleet-people.svg',
		),
		'suv'       => array(
			'name'   => __( 'Luxury SUV', 'pumpmedya-sites' ),
			'model'  => __( 'Full-size luxury SUV', 'pumpmedya-sites' ),
			'seats'  => 4,
			'cases'  => 3,
			'hourly' => 95,
			'mult'   => 1.55,
			'blurb'  => __( 'Four passengers, a commanding ride and the presence some journeys ask for. Booked for hotel arrivals and winter travel out of London.', 'pumpmedya-sites' ),
			'kit'    => array( __( 'Four passengers in full comfort', 'pumpmedya-sites' ), __( 'Heated and cooled rear seats', 'pumpmedya-sites' ), __( 'All-wheel drive for winter roads', 'pumpmedya-sites' ), __( 'Privacy glass from the B-pillar back', 'pumpmedya-sites' ) ),
			'img'    => 'fleet-suv.svg',
		),
		'electric'  => array(
			'name'   => __( 'Electric', 'pumpmedya-sites' ),
			'model'  => __( 'Full-size electric saloon', 'pumpmedya-sites' ),
			'seats'  => 3,
			'cases'  => 2,
			'hourly' => 80,
			'mult'   => 1.15,
			'blurb'  => __( 'Zero tailpipe emissions for clients who report on business travel. We log the mileage and send the figures with your monthly invoice.', 'pumpmedya-sites' ),
			'kit'    => array( __( 'Zero tailpipe emissions', 'pumpmedya-sites' ), __( 'Emissions report with each invoice', 'pumpmedya-sites' ), __( 'ULEZ and congestion charge included', 'pumpmedya-sites' ), __( 'Range covers any London to Gatwick day', 'pumpmedya-sites' ) ),
			'img'    => 'fleet-electric.svg',
		),
	);
}

/**
 * Fixed transfer price from the Mayfair, Belgravia and Knightsbridge zone:
 * the executive saloon price times the class multiplier, rounded to the
 * nearest five pounds.
 *
 * @param string $airport Airport key.
 * @param string $class   Class key.
 * @return int
 */
function pumppress_sites_chauffeur_price( $airport, $class ) {
	$base  = array(
		'lhr' => 95,
		'lgw' => 135,
		'lcy' => 75,
		'stn' => 145,
		'ltn' => 135,
	);
	$fleet = pumppress_sites_chauffeur_fleet();
	if ( ! isset( $base[ $airport ], $fleet[ $class ] ) ) {
		return 0;
	}
	return (int) ( round( $base[ $airport ] * $fleet[ $class ]['mult'] / 5 ) * 5 );
}

/**
 * Journeys.
 *
 * @return array<int, array<string, string>>
 */
function pumppress_sites_chauffeur_journeys() {
	return array(
		array(
			'slug'   => 'airport',
			'title'  => __( 'Airport transfers', 'pumpmedya-sites' ),
			'from'   => __( 'from £70', 'pumpmedya-sites' ),
			'unit'   => __( 'fixed, one way', 'pumpmedya-sites' ),
			'blurb'  => __( 'Heathrow, Gatwick, City, Stansted and Luton on a price agreed before you travel. We watch the flight, so a three hour delay costs you nothing.', 'pumpmedya-sites' ),
			'detail' => __( 'Your driver is allocated the evening before and texts you their name and registration two hours ahead. On arrival we track the aircraft, move the pick-up time and meet you in the arrivals hall with a name board. Parking, tolls and waiting sit inside the price you were quoted.', 'pumpmedya-sites' ),
			'img'    => 'road.svg',
		),
		array(
			'slug'   => 'hourly',
			'title'  => __( 'Hourly hire and roadshows', 'pumpmedya-sites' ),
			'from'   => __( 'from £55', 'pumpmedya-sites' ),
			'unit'   => __( 'per hour', 'pumpmedya-sites' ),
			'blurb'  => __( 'A car and driver held for the day. Six meetings across the City, a site visit in Reading, then Paddington at seven. One price, one driver.', 'pumpmedya-sites' ),
			'detail' => __( 'Minimum three hours inside the M25 and four hours outside it. The driver holds your bags, reparks between stops and works to the running order you send the day before. Changes on the day are normal and do not change the rate.', 'pumpmedya-sites' ),
			'img'    => 'hourly.svg',
		),
		array(
			'slug'   => 'corporate',
			'title'  => __( 'Corporate accounts', 'pumpmedya-sites' ),
			'from'   => __( '30 day', 'pumpmedya-sites' ),
			'unit'   => __( 'invoice terms', 'pumpmedya-sites' ),
			'blurb'  => __( 'One consolidated invoice a month, split by cost centre, with a named account manager and a duty phone that a person answers at three in the morning.', 'pumpmedya-sites' ),
			'detail' => __( 'We open accounts for firms booking six journeys a month or more. Bookers get their own logins, travellers get nothing to expense, and finance gets a single file that reconciles against your cost codes. No joining fee and no minimum spend.', 'pumpmedya-sites' ),
			'img'    => 'interior.svg',
		),
		array(
			'slug'   => 'events',
			'title'  => __( 'Events and race days', 'pumpmedya-sites' ),
			'from'   => __( 'from £480', 'pumpmedya-sites' ),
			'unit'   => __( 'per car, per day', 'pumpmedya-sites' ),
			'blurb'  => __( 'Summer race meetings, the tennis fortnight, opera in the hills. The driver stays with the car all day and brings you home whenever the evening ends.', 'pumpmedya-sites' ),
			'detail' => __( 'Priced as a day rate covering standing time, parking and up to 120 miles. We hold a shared arrival plan for parties travelling in several cars so everyone reaches the gate together.', 'pumpmedya-sites' ),
			'img'    => 'events.svg',
		),
		array(
			'slug'   => 'weddings',
			'title'  => __( 'Weddings', 'pumpmedya-sites' ),
			'from'   => __( 'from £395', 'pumpmedya-sites' ),
			'unit'   => __( 'three hours', 'pumpmedya-sites' ),
			'blurb'  => __( 'Two cars, ribboned or plain, a rehearsal of the route the week before and a driver who has done this two hundred times and will not be flustered.', 'pumpmedya-sites' ),
			'detail' => __( 'We visit the church or venue in advance, agree where the cars will stand and build in the wait between ceremony and reception. Guest shuttles run alongside in the people carrier at the hourly rate.', 'pumpmedya-sites' ),
			'img'    => 'weddings.svg',
		),
		array(
			'slug'   => 'long-distance',
			'title'  => __( 'Long distance', 'pumpmedya-sites' ),
			'from'   => __( '£2.20', 'pumpmedya-sites' ),
			'unit'   => __( 'per mile, door to door', 'pumpmedya-sites' ),
			'blurb'  => __( 'London to Manchester, Edinburgh, or a factory in the Midlands and back the same day. Costed by the mile, with the return leg at half rate.', 'pumpmedya-sites' ),
			'detail' => __( 'Journeys over 150 miles are quoted door to door with driver hours built in under working time rules. Overnight stays for the driver are charged at cost and shown on the quote before you accept it.', 'pumpmedya-sites' ),
			'img'    => 'garage.svg',
		),
	);
}

/**
 * Questions.
 *
 * @return array<int, array{0: string, 1: string}>
 */
function pumppress_sites_chauffeur_faqs() {
	return array(
		array( __( 'What happens if my flight is delayed?', 'pumpmedya-sites' ), __( 'Nothing you need to do. We track the aircraft by flight number and move the pick-up to match. A delay does not change the price you were quoted.', 'pumpmedya-sites' ) ),
		array( __( 'Is airport parking included?', 'pumpmedya-sites' ), __( 'Yes. Short stay at Heathrow, London City and Gatwick, mid stay at Stansted and Luton. It sits inside the fixed price and is never added afterwards.', 'pumpmedya-sites' ) ),
		array( __( 'Can I book a child seat?', 'pumpmedya-sites' ), __( 'Yes, at no charge. Tell us the age and weight when you book and the driver fits it before setting off. We carry group 0+, group 1 and booster seats.', 'pumpmedya-sites' ) ),
		array( __( 'How far ahead should I book?', 'pumpmedya-sites' ), __( 'For airport work, 12 hours if you can. We take same day journeys through the duty office whenever a car is free, which most weekdays it is.', 'pumpmedya-sites' ) ),
		array( __( 'What is the cancellation policy?', 'pumpmedya-sites' ), __( 'Free up to four hours before an airport pick-up and 24 hours before a full day booking. Inside that we charge half the fare.', 'pumpmedya-sites' ) ),
		array( __( 'Do you cover the congestion charge and ULEZ?', 'pumpmedya-sites' ), __( 'Both sit inside every quoted price, along with tolls such as the Dartford Crossing.', 'pumpmedya-sites' ) ),
	);
}

/**
 * Track record figures.
 *
 * @return array<int, array{0: string, 1: string}>
 */
function pumppress_sites_chauffeur_stats() {
	return array(
		array( __( '99.2%', 'pumpmedya-sites' ), __( 'of last year airport pick-ups made on time', 'pumpmedya-sites' ) ),
		array( '26', __( 'employed drivers, no subcontracting', 'pumpmedya-sites' ) ),
		array( __( '60 min', 'pumpmedya-sites' ), __( 'free waiting after an international landing', 'pumpmedya-sites' ) ),
		array( __( '24/7', 'pumpmedya-sites' ), __( 'duty office answered by a person', 'pumpmedya-sites' ) ),
	);
}

/* ---------- Sections ---------- */

/**
 * Inline champagne figure inside a label, e.g. the "26" in "26 employed drivers".
 *
 * @param string $figure Figure.
 * @param string $text   Text after it.
 * @return string Escaped HTML.
 */
function pumppress_sites_chauffeur_figure( $figure, $text ) {
	return '<mark style="background-color:transparent" class="has-inline-color has-accent-color">' . pumppress_sites_text( $figure ) . '</mark> ' . pumppress_sites_text( $text );
}

/**
 * Hero price card: the fixed Mayfair to Heathrow price for the executive
 * class, laid out like the booking panel.
 *
 * @return string
 */
function pumppress_sites_chauffeur_price_card() {
	$fleet    = pumppress_sites_chauffeur_fleet();
	$airports = pumppress_sites_chauffeur_airports();
	$fields   = array(
		array( __( 'Pick-up area', 'pumpmedya-sites' ), __( 'Mayfair, Belgravia, Knightsbridge (W1, SW1, SW3)', 'pumpmedya-sites' ) ),
		array( __( 'Destination airport', 'pumpmedya-sites' ), $airports['lhr'][0] ),
		/* translators: 1: class of car, 2: model. */
		array( __( 'Class of car', 'pumpmedya-sites' ), sprintf( __( '%1$s, %2$s', 'pumpmedya-sites' ), $fleet['executive']['name'], $fleet['executive']['model'] ) ),
	);

	$rows = array();
	foreach ( $fields as $field ) {
		$rows[] = pumppress_sites_chauffeur_group(
			pumppress_sites_chauffeur_label( $field[0], 'subtle', '10px', '0.2em' ) . "\n\n"
			. pumppress_sites_chauffeur_group(
				pumppress_sites_chauffeur_p( pumppress_sites_text( $field[1] ), array( 'type' => array( 'fontSize' => '15px' ) ) ),
				array(
					'background' => 'surface',
					'border'     => array(
						'color' => 'var:preset|color|line',
						'style' => 'solid',
						'width' => '1px',
					),
					'padding'    => array(
						'top'    => '11px',
						'right'  => '12px',
						'bottom' => '11px',
						'left'   => '12px',
					),
				)
			),
			array( 'gap' => '6px' )
		);
	}

	/* translators: %s: class of car. */
	$one_way = sprintf( __( '%s, one way', 'pumpmedya-sites' ), $fleet['executive']['name'] );

	$out = pumppress_sites_chauffeur_group(
		pumppress_sites_join(
			array(
				pumppress_sites_chauffeur_group(
					pumppress_sites_chauffeur_label( $one_way, 'subtle', '11px', '0.2em' ) . "\n\n"
					. pumppress_sites_chauffeur_p(
						pumppress_sites_text( pumppress_sites_chauffeur_gbp( pumppress_sites_chauffeur_price( 'lhr', 'executive' ) ) ),
						array(
							'color'  => 'accent',
							'family' => 'display',
							'type'   => array(
								'fontSize'   => '44px',
								'fontWeight' => '400',
								'lineHeight' => '1',
							),
						)
					),
					array(
						'gap'    => '14px',
						'layout' => array(
							'type'              => 'flex',
							'flexWrap'          => 'wrap',
							'verticalAlignment' => 'bottom',
						),
					)
				),
				pumppress_sites_chauffeur_p(
					pumppress_sites_text( $airports['lhr'][1] . ' ' . __( 'Waiting time, parking, tolls and the congestion charge are inside this price.', 'pumpmedya-sites' ) ),
					array(
						'color' => 'subtle',
						'type'  => array(
							'fontSize'   => '12px',
							'lineHeight' => '1.5',
						),
					)
				),
			)
		),
		array(
			'border'  => array( 'top' => pumppress_sites_chauffeur_rule( 'accent' ) ),
			'padding' => array( 'top' => '18px' ),
			'gap'     => '12px',
		)
	);

	$inner = pumppress_sites_join(
		array(
			pumppress_sites_chauffeur_group(
				pumppress_sites_chauffeur_label( __( 'Fixed price in one step', 'pumpmedya-sites' ), 'accent', '11px', '0.22em' ),
				array(
					'border'  => array( 'bottom' => pumppress_sites_chauffeur_rule() ),
					'padding' => array( 'bottom' => '16px' ),
				)
			),
			pumppress_sites_chauffeur_group( implode( "\n\n", $rows ), array( 'gap' => '14px' ) ),
			$out,
			'<!-- wp:buttons -->' . "\n" . '<div class="wp-block-buttons"><!-- wp:button {"style":{"dimensions":{"width":"100%"}}} -->' . "\n"
				. '<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="' . esc_url( pumppress_sites_chauffeur_url( 'contact' ) ) . '">' . esc_html__( 'Book this transfer', 'pumpmedya-sites' ) . "</a></div>\n<!-- /wp:button --></div>\n<!-- /wp:buttons -->",
			pumppress_sites_chauffeur_p(
				esc_html__( 'No card details now. We confirm by email within 15 minutes, day or night.', 'pumpmedya-sites' ),
				array(
					'color' => 'subtle',
					'align' => 'center',
					'type'  => array(
						'fontSize'      => '11px',
						'letterSpacing' => '0.04em',
					),
				)
			),
		)
	);

	return pumppress_sites_chauffeur_group(
		$inner,
		array(
			'class'      => 'chauffeur-book',
			'background' => 'deep',
			'border'     => array(
				'color' => 'var:preset|color|line',
				'style' => 'solid',
				'width' => '1px',
			),
			'padding'    => array(
				'top'    => '26px',
				'right'  => '26px',
				'bottom' => '24px',
				'left'   => '26px',
			),
			'gap'        => '18px',
		)
	);
}

/**
 * Price table: rows of airports (one class set) or classes (every airport).
 *
 * @param bool $full Full price list: classes down the side, every airport across.
 * @return string
 */
function pumppress_sites_chauffeur_price_table( $full = false ) {
	$fleet    = pumppress_sites_chauffeur_fleet();
	$airports = pumppress_sites_chauffeur_airports();
	$right    = '<th class="has-text-align-right" data-align="right" scope="col">';

	if ( $full ) {
		$head = '<th scope="col">' . esc_html__( 'Class', 'pumpmedya-sites' ) . '</th>';
		foreach ( pumppress_sites_chauffeur_airport_names() as $name ) {
			$head .= $right . pumppress_sites_text( $name ) . '</th>';
		}
		$body = '';
		foreach ( $fleet as $class => $car ) {
			$body .= '<tr><td>' . pumppress_sites_text( $car['name'] ) . '<br>' . pumppress_sites_text( $car['model'] ) . '</td>';
			foreach ( array_keys( $airports ) as $airport ) {
				$body .= '<td class="has-text-align-right" data-align="right">' . pumppress_sites_text( pumppress_sites_chauffeur_gbp( pumppress_sites_chauffeur_price( $airport, $class ) ) ) . '</td>';
			}
			$body .= '</tr>';
		}
	} else {
		$classes = array( 'executive', 'first', 'people' );
		$head    = '<th scope="col">' . esc_html__( 'Airport', 'pumpmedya-sites' ) . '</th>';
		foreach ( $classes as $class ) {
			$head .= $right . pumppress_sites_text( $fleet[ $class ]['name'] ) . '</th>';
		}
		$body = '';
		foreach ( $airports as $airport => $info ) {
			$body .= '<tr><td>' . pumppress_sites_text( $info[0] ) . '<br>' . pumppress_sites_text( $info[1] ) . '</td>';
			foreach ( $classes as $class ) {
				$body .= '<td class="has-text-align-right" data-align="right">' . pumppress_sites_text( pumppress_sites_chauffeur_gbp( pumppress_sites_chauffeur_price( $airport, $class ) ) ) . '</td>';
			}
			$body .= '</tr>';
		}
	}

	return '<!-- wp:table {"hasFixedLayout":false,"className":"chauffeur-prices"} -->' . "\n"
		. '<figure class="wp-block-table chauffeur-prices"><table><thead><tr>' . $head . '</tr></thead><tbody>' . $body . "</tbody></table></figure>\n<!-- /wp:table -->";
}

/**
 * Small print under a price table.
 *
 * @param string $text Text.
 * @return string
 */
function pumppress_sites_chauffeur_note( $text ) {
	return pumppress_sites_chauffeur_p(
		pumppress_sites_text( $text ),
		array(
			'color' => 'subtle',
			'type'  => array( 'fontSize' => '13px' ),
		)
	);
}

/**
 * Four numbered steps separated by hairlines.
 *
 * @param array<int, array{0: string, 1: string}> $steps Title and text pairs.
 * @return string
 */
function pumppress_sites_chauffeur_steps( array $steps ) {
	$numbers = array(
		__( 'One', 'pumpmedya-sites' ),
		__( 'Two', 'pumpmedya-sites' ),
		__( 'Three', 'pumpmedya-sites' ),
		__( 'Four', 'pumpmedya-sites' ),
	);

	$out = array();
	foreach ( $steps as $index => $step ) {
		$first = 0 === $index;
		$out[] = pumppress_sites_chauffeur_group(
			pumppress_sites_join(
				array(
					pumppress_sites_chauffeur_p(
						pumppress_sites_text( $numbers[ $index ] ),
						array(
							'color'  => 'accent',
							'family' => 'display',
							'type'   => array(
								'fontSize'   => '30px',
								'fontStyle'  => 'italic',
								'lineHeight' => '1',
							),
						)
					),
					pumppress_sites_chauffeur_heading( $step[0], 3, '', '21px' ),
					pumppress_sites_paragraph( pumppress_sites_text( $step[1] ), 'muted', 'small' ),
				)
			),
			array(
				'class'   => 'chauffeur-step',
				'border'  => $first ? array() : array( 'left' => pumppress_sites_chauffeur_rule() ),
				'padding' => array(
					'right' => '26px',
					'left'  => $first ? '0' : '26px',
				),
				'gap'     => '12px',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 4, '13rem', '60', '0px' );
}

/**
 * Meet and greet steps.
 *
 * @return string
 */
function pumppress_sites_chauffeur_meet_steps() {
	return pumppress_sites_chauffeur_steps(
		array(
			array( __( 'We take the flight number', 'pumpmedya-sites' ), __( 'Not the landing time. A flight number lets us track the aircraft from the gate it left, so the car moves when the plane does.', 'pumpmedya-sites' ) ),
			array( __( 'The driver texts before you board', 'pumpmedya-sites' ), __( 'Name, mobile number, vehicle and registration, sent two hours before departure so you know who to look for.', 'pumpmedya-sites' ) ),
			array( __( 'Name board in arrivals', 'pumpmedya-sites' ), __( 'Your driver parks, walks into the terminal and waits at the barrier with a board. No kerbside phone calls, no hunting through a car park.', 'pumpmedya-sites' ) ),
			array( __( 'Waiting time already paid for', 'pumpmedya-sites' ), __( '60 minutes free after an international landing, 30 after a domestic one. Parking sits in the fixed price rather than on the invoice.', 'pumpmedya-sites' ) ),
		)
	);
}

/**
 * Figures in a hairline grid.
 *
 * @param array<int, array{0: string, 1: string}> $stats   Figure and label pairs.
 * @param int                                     $columns Maximum columns.
 * @param string                                  $min     Minimum column width.
 * @param string                                  $margin  Top margin spacing preset slug or ''.
 * @return string
 */
function pumppress_sites_chauffeur_stat_grid( array $stats, $columns = 4, $min = '12rem', $margin = '60' ) {
	$cells = array();
	foreach ( $stats as $stat ) {
		$cells[] = pumppress_sites_chauffeur_group(
			pumppress_sites_chauffeur_p(
				pumppress_sites_text( $stat[0] ),
				array(
					'color'  => 'accent',
					'family' => 'display',
					'type'   => array(
						'fontSize'   => '42px',
						'fontWeight' => '400',
						'lineHeight' => '1',
					),
				)
			) . "\n\n"
			. pumppress_sites_chauffeur_p(
				pumppress_sites_text( $stat[1] ),
				array(
					'color' => 'muted',
					'type'  => array( 'fontSize' => '13px' ),
				)
			),
			array(
				'background' => 'base',
				'padding'    => array(
					'top'    => '30px',
					'right'  => '24px',
					'bottom' => '30px',
					'left'   => '24px',
				),
				'gap'        => '10px',
			)
		);
	}

	// The hairlines between the figures are the 1px grid gap showing the
	// wrapper's line coloured ground.
	return pumppress_sites_chauffeur_group(
		pumppress_sites_grid( implode( "\n\n", $cells ), $columns, $min, '', '1px' ),
		array(
			'class'      => 'chauffeur-stats',
			'background' => 'line',
			'border'     => array(
				'color' => 'var:preset|color|line',
				'style' => 'solid',
				'width' => '1px',
			),
			'margin'     => $margin ? array( 'top' => 'var:preset|spacing|' . $margin ) : array(),
		)
	);
}

/**
 * One fleet row: picture, model, class, blurb, optional kit list and the
 * specification line.
 *
 * @param string $class Class key.
 * @param bool   $full  Fleet page version: H2, kit list, anchor.
 * @return string
 */
function pumppress_sites_chauffeur_fleet_row( $class, $full = false ) {
	$fleet = pumppress_sites_chauffeur_fleet();
	$car   = $fleet[ $class ];

	/* translators: %s: class of car. */
	$class_label = sprintf( __( '%s class', 'pumpmedya-sites' ), $car['name'] );

	$name = pumppress_sites_chauffeur_group(
		( $full ? pumppress_sites_chauffeur_heading( $car['model'], 2, '', '36px' ) : pumppress_sites_heading( $car['model'], 3 ) ) . "\n\n"
		. pumppress_sites_chauffeur_label( $class_label, 'accent', '11px', '0.2em' ),
		array(
			'gap'    => '14px',
			'layout' => array(
				'type'              => 'flex',
				'flexWrap'          => 'wrap',
				'verticalAlignment' => 'bottom',
			),
		)
	);

	$spec = array(
		array( (string) $car['seats'], __( 'passengers', 'pumpmedya-sites' ) ),
		array( (string) $car['cases'], __( 'large cases', 'pumpmedya-sites' ) ),
		array( pumppress_sites_chauffeur_gbp( $car['hourly'] ), __( 'per hour', 'pumpmedya-sites' ) ),
		array( pumppress_sites_chauffeur_gbp( pumppress_sites_chauffeur_price( 'lhr', $class ) ), $full ? __( 'Mayfair to Heathrow', 'pumpmedya-sites' ) : __( 'to Heathrow', 'pumpmedya-sites' ) ),
	);
	$spec_items = array();
	foreach ( $spec as $item ) {
		$spec_items[] = pumppress_sites_chauffeur_p(
			pumppress_sites_chauffeur_figure( $item[0], $item[1] ),
			array(
				'color' => 'subtle',
				'type'  => array(
					'fontSize'      => '12px',
					'textTransform' => 'uppercase',
					'letterSpacing' => '0.16em',
				),
			)
		);
	}

	$text = pumppress_sites_join(
		array(
			$name,
			pumppress_sites_paragraph( pumppress_sites_text( $car['blurb'] ), 'muted', '' ),
			$full ? '<!-- wp:list {"className":"chauffeur-kit","textColor":"muted","fontSize":"small"} -->' . "\n"
				. '<ul class="wp-block-list chauffeur-kit has-muted-color has-text-color has-small-font-size">' . implode(
					"\n\n",
					array_map(
						function ( $item ) {
							return "<!-- wp:list-item -->\n<li>" . pumppress_sites_text( $item ) . "</li>\n<!-- /wp:list-item -->";
						},
						$car['kit']
					)
				) . "</ul>\n<!-- /wp:list -->" : '',
			pumppress_sites_chauffeur_group(
				implode( "\n\n", $spec_items ),
				array(
					'border'  => array( 'top' => pumppress_sites_chauffeur_rule() ),
					'padding' => array( 'top' => '18px' ),
					'gap'     => '28px',
					'layout'  => array(
						'type'     => 'flex',
						'flexWrap' => 'wrap',
					),
				)
			),
		)
	);

	/* translators: 1: class of car, 2: model. */
	$alt = sprintf( __( '%1$s class, %2$s', 'pumpmedya-sites' ), $car['name'], $car['model'] );

	return pumppress_sites_chauffeur_group(
		pumppress_sites_columns( pumppress_sites_chauffeur_image( $car['img'], $alt, '16/10' ), $text, '34%', 'center' ),
		array(
			'border'  => array( 'bottom' => pumppress_sites_chauffeur_rule() ),
			'padding' => array(
				'top'    => '40px',
				'bottom' => '40px',
			),
			'anchor'  => $full ? $class : '',
		)
	);
}

/**
 * Journey cards for the home page.
 *
 * @param int $count Number of journeys from the top.
 * @return string
 */
function pumppress_sites_chauffeur_journey_cards( $count = 3 ) {
	$out = array();
	foreach ( array_slice( pumppress_sites_chauffeur_journeys(), 0, $count ) as $journey ) {
		$link  = pumppress_sites_chauffeur_url( 'journeys' ) . '#' . $journey['slug'];
		$price = pumppress_sites_chauffeur_group(
			pumppress_sites_chauffeur_p(
				pumppress_sites_text( $journey['from'] ),
				array(
					'color'  => 'accent',
					'family' => 'display',
					'type'   => array(
						'fontSize'   => '24px',
						'fontWeight' => '400',
						'lineHeight' => '1.2',
					),
				)
			) . "\n\n" . pumppress_sites_chauffeur_label( $journey['unit'], 'subtle', '11px', '0.16em' ),
			array(
				'border'  => array( 'top' => pumppress_sites_chauffeur_rule() ),
				'padding' => array( 'top' => '14px' ),
				'gap'     => '10px',
				'layout'  => array(
					'type'              => 'flex',
					'flexWrap'          => 'wrap',
					'verticalAlignment' => 'bottom',
				),
			)
		);

		$body = pumppress_sites_chauffeur_group(
			pumppress_sites_join(
				array(
					"<!-- wp:heading {\"level\":3} -->\n<h3 class=\"wp-block-heading\"><a href=\"" . esc_url( $link ) . '">' . pumppress_sites_text( $journey['title'] ) . "</a></h3>\n<!-- /wp:heading -->",
					pumppress_sites_paragraph( pumppress_sites_text( $journey['blurb'] ), 'muted', 'small' ),
					$price,
				)
			),
			array(
				'class'   => 'chauffeur-card-body',
				'padding' => array(
					'top'    => '22px',
					'right'  => '24px',
					'bottom' => '26px',
					'left'   => '24px',
				),
				'gap'     => '10px',
			)
		);

		$out[] = pumppress_sites_chauffeur_group(
			pumppress_sites_chauffeur_image( $journey['img'], $journey['title'], '3/2' ) . "\n\n" . $body,
			array(
				'class'  => 'chauffeur-card',
				'border' => array(
					'color' => 'var:preset|color|line',
					'style' => 'solid',
					'width' => '1px',
				),
				'gap'    => '0',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '16rem', '60', '26px' );
}

/**
 * Client reviews separated by hairlines.
 *
 * @return string
 */
function pumppress_sites_chauffeur_reviews() {
	$reviews = array(
		array( __( 'Four partners, four terminals, one Friday evening. Every car was there, every driver had the name board, and the invoice arrived split by matter number.', 'pumpmedya-sites' ), __( 'Helena R., Head of EA team, City law firm', 'pumpmedya-sites' ) ),
		array( __( 'The flight lost three hours over Shannon. Nobody rang me, nobody charged me, and the car was at the barrier when I walked out.', 'pumpmedya-sites' ), __( 'David A., Private client, SW1', 'pumpmedya-sites' ) ),
		array( __( 'They came to the venue a week early to work out where nine cars would stand. On the day it took eleven minutes to clear the drive.', 'pumpmedya-sites' ), __( 'Priya N., Events manager, hospitality group', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $reviews as $index => $review ) {
		$first = 0 === $index;
		$out[] = pumppress_sites_chauffeur_group(
			pumppress_sites_join(
				array(
					pumppress_sites_chauffeur_p(
						'★★★★★',
						array(
							'color' => 'accent',
							'type'  => array(
								'fontSize'      => '12px',
								'letterSpacing' => '5px',
							),
						)
					),
					pumppress_sites_chauffeur_p(
						pumppress_sites_text( $review[0] ),
						array(
							'family' => 'display',
							'type'   => array(
								'fontSize'   => '21px',
								'fontWeight' => '400',
								'lineHeight' => '1.4',
							),
						)
					),
					pumppress_sites_chauffeur_label( $review[1], 'subtle', '11px', '0.18em' ),
				)
			),
			array(
				'class'   => 'chauffeur-review',
				'border'  => $first ? array() : array( 'left' => pumppress_sites_chauffeur_rule() ),
				'padding' => array(
					'right' => '30px',
					'left'  => $first ? '0' : '30px',
				),
				'gap'     => '16px',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '16rem', '60', '0px' );
}

/**
 * Questions as an accordion of Details blocks, the first one open.
 *
 * @return string
 */
function pumppress_sites_chauffeur_faq_list() {
	$out = array();
	foreach ( pumppress_sites_chauffeur_faqs() as $index => $faq ) {
		$out[] = pumppress_sites_chauffeur_details( $faq[0], pumppress_sites_paragraph( pumppress_sites_text( $faq[1] ), 'muted', '' ), 0 === $index );
	}

	return pumppress_sites_chauffeur_group(
		implode( "\n\n", $out ),
		array(
			'border' => array( 'top' => pumppress_sites_chauffeur_rule() ),
			'margin' => array( 'top' => 'var:preset|spacing|50' ),
			'gap'    => '0',
		)
	);
}
