<?php
/**
 * Showroom: content and Showroom specific sections used by the Showroom patterns.
 *
 * Generic pieces (sections, eyebrows, buttons rows, grids, columns, images)
 * come from the shared library in includes/blocks.php; this file holds only
 * the Showroom content and its colour choices. Everything returns block
 * markup in the form the block editor saves it, so a page opened and saved
 * in the editor without changes keeps the same content. Text is translatable
 * and escaped here; the patterns print the result.
 *
 * Showroom is a fictional business. Every car, plate, price, person and
 * review is invented for the demo.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

if ( function_exists( 'pumppress_sites_showroom_car_card' ) ) {
	return;
}

/**
 * Phone number shown on the site.
 *
 * @return string
 */
function pumppress_sites_showroom_phone() {
	return '0113 496 0274';
}

/**
 * Phone link.
 *
 * @return string
 */
function pumppress_sites_showroom_phone_href() {
	return 'tel:+441134960274';
}

/**
 * Sales email address.
 *
 * @return string
 */
function pumppress_sites_showroom_email() {
	return 'sales@kirkstallmotors.example';
}

/**
 * WhatsApp link.
 *
 * @return string
 */
function pumppress_sites_showroom_whatsapp() {
	return 'https://wa.me/447700900321';
}

/**
 * URL of an imported Showroom page.
 *
 * @param string $page Page slug from site.json.
 * @return string
 */
function pumppress_sites_showroom_url( $page ) {
	return pumppress_sites_page_url( 'showroom', $page );
}

/**
 * Image block for a Showroom image.
 *
 * @param string $file   File in images/.
 * @param string $alt    Alt text.
 * @param string $ratio  Aspect ratio.
 * @param string $radius Border radius or ''.
 * @return string
 */
function pumppress_sites_showroom_image( $file, $alt, $ratio = '4/3', $radius = '' ) {
	return pumppress_sites_image( 'showroom', $file, $alt, $ratio, $radius );
}

/**
 * Years trading (first car sold in 1998).
 *
 * @return string
 */
function pumppress_sites_showroom_years() {
	return (string) ( (int) gmdate( 'Y' ) - 1998 );
}

/**
 * Pounds, with thousands separators.
 *
 * @param int|float $amount Amount.
 * @return string
 */
function pumppress_sites_showroom_gbp( $amount ) {
	return '£' . number_format( (float) $amount, 0, '.', ',' );
}

/**
 * Monthly cost illustration: 10% deposit, 48 months, 9.9% APR representative.
 *
 * @param int $price Cash price.
 * @return int
 */
function pumppress_sites_showroom_monthly( $price ) {
	$principal = $price * 0.9;
	$rate      = 9.9 / 100 / 12;
	return (int) round( ( $principal * $rate ) / ( 1 - pow( 1 + $rate, -48 ) ) );
}

/**
 * Inline accent coloured text for the second half of a heading.
 *
 * @param string $text Text.
 * @return string HTML.
 */
function pumppress_sites_showroom_em( $text ) {
	return '<mark style="background-color:transparent" class="has-inline-color has-accent-color">' . pumppress_sites_text( $text ) . '</mark>';
}

/**
 * CSS declarations for the typography settings the Showroom builders use, in
 * the order the editor writes them.
 *
 * @param array $type fontSize, fontWeight, letterSpacing, lineHeight, textTransform.
 * @return array{0: string, 1: string} JSON for the style attribute and the CSS string.
 */
function pumppress_sites_showroom_typography( array $type ) {
	$map  = array(
		'fontSize'      => 'font-size',
		'fontWeight'    => 'font-weight',
		'letterSpacing' => 'letter-spacing',
		'lineHeight'    => 'line-height',
		'textTransform' => 'text-transform',
	);
	$json = array();
	$css  = array();
	foreach ( $map as $key => $property ) {
		if ( isset( $type[ $key ] ) ) {
			$json[] = '"' . $key . '":"' . $type[ $key ] . '"';
			$css[]  = $property . ':' . $type[ $key ];
		}
	}
	return array( $json ? '"typography":{' . implode( ',', $json ) . '}' : '', implode( ';', $css ) );
}

/**
 * Paragraph with optional class, colour, font and typography.
 *
 * @param string $html  Paragraph HTML, already escaped.
 * @param array  $args  Optional: class, color (palette slug), font (palette slug), size (font size slug), type (typography array).
 * @return string
 */
function pumppress_sites_showroom_p( $html, array $args = array() ) {
	$args  = wp_parse_args(
		$args,
		array(
			'class' => '',
			'color' => '',
			'font'  => '',
			'size'  => '',
			'type'  => array(),
		)
	);
	$attrs = array();
	$class = array();
	if ( $args['class'] ) {
		$attrs[] = '"className":"' . $args['class'] . '"';
		$class[] = $args['class'];
	}
	list( $type_json, $type_css ) = pumppress_sites_showroom_typography( $args['type'] );
	if ( $type_json ) {
		$attrs[] = '"style":{' . $type_json . '}';
	}
	if ( $args['color'] ) {
		$attrs[] = '"textColor":"' . $args['color'] . '"';
		$class[] = 'has-' . $args['color'] . '-color has-text-color';
	}
	if ( $args['size'] ) {
		$attrs[] = '"fontSize":"' . $args['size'] . '"';
	}
	if ( $args['font'] ) {
		$attrs[] = '"fontFamily":"' . $args['font'] . '"';
		$class[] = 'has-' . $args['font'] . '-font-family';
	}
	if ( $args['size'] ) {
		$class[] = 'has-' . $args['size'] . '-font-size';
	}
	$attrs = $attrs ? ' {' . implode( ',', $attrs ) . '}' : '';
	$class = $class ? ' class="' . implode( ' ', $class ) . '"' : '';
	$style = $type_css ? ' style="' . $type_css . '"' : '';
	return "<!-- wp:paragraph{$attrs} -->\n<p{$class}{$style}>" . $html . "</p>\n<!-- /wp:paragraph -->";
}

/**
 * Heading with optional class, size and typography.
 *
 * @param string $html  Heading HTML, already escaped.
 * @param int    $level Level.
 * @param array  $args  Optional: class, color (palette slug), size (font size slug), type (typography array).
 * @return string
 */
function pumppress_sites_showroom_h( $html, $level = 2, array $args = array() ) {
	$args  = wp_parse_args(
		$args,
		array(
			'class' => '',
			'color' => '',
			'size'  => '',
			'type'  => array(),
		)
	);
	$level = (int) $level;
	$attrs = array();
	$class = array( 'wp-block-heading' );
	if ( 2 !== $level ) {
		$attrs[] = '"level":' . $level;
	}
	if ( $args['class'] ) {
		$attrs[] = '"className":"' . $args['class'] . '"';
		$class[] = $args['class'];
	}
	list( $type_json, $type_css ) = pumppress_sites_showroom_typography( $args['type'] );
	if ( $type_json ) {
		$attrs[] = '"style":{' . $type_json . '}';
	}
	if ( $args['color'] ) {
		$attrs[] = '"textColor":"' . $args['color'] . '"';
		$class[] = 'has-' . $args['color'] . '-color has-text-color';
	}
	if ( $args['size'] ) {
		$attrs[] = '"fontSize":"' . $args['size'] . '"';
		$class[] = 'has-' . $args['size'] . '-font-size';
	}
	$attrs = $attrs ? ' {' . implode( ',', $attrs ) . '}' : '';
	$style = $type_css ? ' style="' . $type_css . '"' : '';
	return "<!-- wp:heading{$attrs} -->\n<h{$level} class=\"" . implode( ' ', $class ) . "\"{$style}>" . $html . "</h{$level}>\n<!-- /wp:heading -->";
}

/**
 * Group with optional class, border, padding, margin, background and layout.
 *
 * @param string $inner Inner blocks.
 * @param array  $args  Optional: class, layout (JSON), gap, padding (top/right/bottom/left), margin_top, border ('all' or 'top' or 'bottom'), border_color (palette slug), border_width, radius, bg, color, align.
 * @return string
 */
function pumppress_sites_showroom_group( $inner, array $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'class'        => '',
			'layout'       => '{"type":"default"}',
			'gap'          => '',
			'padding'      => array(),
			'margin_top'   => '',
			'border'       => '',
			'border_color' => 'line',
			'border_width' => '1px',
			'radius'       => '',
			'bg'           => '',
			'color'        => '',
			'align'        => '',
		)
	);

	$attrs = array();
	$class = array( 'wp-block-group' );
	$css   = array();
	$style = array();

	if ( $args['align'] ) {
		$attrs[] = '"align":"' . $args['align'] . '"';
		$class[] = 'align' . $args['align'];
	}
	if ( $args['class'] ) {
		$attrs[] = '"className":"' . $args['class'] . '"';
		$class[] = $args['class'];
	}

	$border_json = array();
	if ( 'all' === $args['border'] ) {
		if ( $args['radius'] ) {
			$border_json[] = '"radius":"' . $args['radius'] . '"';
		}
		$border_json[] = '"width":"' . $args['border_width'] . '"';
		$border_json[] = '"color":"var:preset|color|' . $args['border_color'] . '"';
		$border_json[] = '"style":"solid"';
		$class[]       = 'has-border-color';
		$css[]         = 'border-color:var(--wp--preset--color--' . $args['border_color'] . ')';
		$css[]         = 'border-style:solid';
		$css[]         = 'border-width:' . $args['border_width'];
		if ( $args['radius'] ) {
			$css[] = 'border-radius:' . $args['radius'];
		}
	} elseif ( $args['border'] ) {
		$side          = $args['border'];
		$border_json[] = '"' . $side . '":{"color":"var:preset|color|' . $args['border_color'] . '","style":"solid","width":"' . $args['border_width'] . '"}';
		$css[]         = 'border-' . $side . '-color:var(--wp--preset--color--' . $args['border_color'] . ')';
		$css[]         = 'border-' . $side . '-style:solid';
		$css[]         = 'border-' . $side . '-width:' . $args['border_width'];
	} elseif ( $args['radius'] ) {
		$border_json[] = '"radius":"' . $args['radius'] . '"';
		$css[]         = 'border-radius:' . $args['radius'];
	}
	if ( $border_json ) {
		$style[] = '"border":{' . implode( ',', $border_json ) . '}';
	}

	$spacing = array();
	if ( $args['margin_top'] ) {
		$spacing[] = '"margin":{"top":"' . $args['margin_top'] . '"}';
		$css[]     = 'margin-top:' . pumppress_sites_showroom_css_value( $args['margin_top'] );
	}
	if ( $args['padding'] ) {
		$pad   = $args['padding'];
		$parts = array();
		foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {
			if ( isset( $pad[ $side ] ) ) {
				$parts[] = '"' . $side . '":"' . $pad[ $side ] . '"';
				$css[]   = 'padding-' . $side . ':' . pumppress_sites_showroom_css_value( $pad[ $side ] );
			}
		}
		$spacing[] = '"padding":{' . implode( ',', $parts ) . '}';
	}
	if ( '' !== $args['gap'] ) {
		$spacing[] = '"blockGap":"' . $args['gap'] . '"';
	}
	if ( $spacing ) {
		$style[] = '"spacing":{' . implode( ',', $spacing ) . '}';
	}
	if ( $style ) {
		$attrs[] = '"style":{' . implode( ',', $style ) . '}';
	}
	if ( $args['bg'] ) {
		$attrs[] = '"backgroundColor":"' . $args['bg'] . '"';
	}
	if ( $args['color'] ) {
		$attrs[] = '"textColor":"' . $args['color'] . '"';
		$class[] = 'has-' . $args['color'] . '-color';
	}
	if ( $args['bg'] ) {
		$class[] = 'has-' . $args['bg'] . '-background-color';
	}
	if ( $args['color'] ) {
		$class[] = 'has-text-color';
	}
	if ( $args['bg'] ) {
		$class[] = 'has-background';
	}
	$attrs[] = '"layout":' . $args['layout'];

	return '<!-- wp:group {' . implode( ',', $attrs ) . "} -->\n<div class=\"" . implode( ' ', $class ) . '"' . ( $css ? ' style="' . implode( ';', $css ) . '"' : '' ) . '>' . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Turns a preset reference (var:preset|spacing|50) into its CSS form.
 *
 * @param string $value Value.
 * @return string
 */
function pumppress_sites_showroom_css_value( $value ) {
	if ( 0 === strpos( $value, 'var:preset|' ) ) {
		return 'var(--wp--preset--' . str_replace( '|', '--', substr( $value, 11 ) ) . ')';
	}
	return $value;
}

/**
 * Showroom button on top of the theme button.
 *
 * @param string $text  Label.
 * @param string $url   Link.
 * @param string $style brass (default), line (outline) or dark (charcoal on brass bands).
 * @param string $size  '' , lg or sm.
 * @return string
 */
function pumppress_sites_showroom_button( $text, $url, $style = 'brass', $size = '' ) {
	$attrs = array();
	$outer = array( 'wp-block-button' );
	$links = array( 'wp-block-button__link' );
	$extra = $size ? 'showroom-btn-' . $size : '';

	if ( 'line' === $style ) {
		$attrs[] = '"className":"is-style-outline' . ( $extra ? ' ' . $extra : '' ) . '"';
		$outer[] = 'is-style-outline';
	} elseif ( $extra ) {
		$attrs[] = '"className":"' . $extra . '"';
	}
	if ( $extra ) {
		$outer[] = $extra;
	}
	if ( 'dark' === $style ) {
		$attrs   = array_merge( array( '"backgroundColor":"base"', '"textColor":"contrast"' ), $attrs );
		$links[] = 'has-contrast-color';
		$links[] = 'has-base-background-color';
		$links[] = 'has-text-color';
		$links[] = 'has-background';
	}
	$links[] = 'wp-element-button';
	$attrs   = $attrs ? ' {' . implode( ',', $attrs ) . '}' : '';

	return "<!-- wp:button{$attrs} -->\n<div class=\"" . implode( ' ', $outer ) . '"><a class="' . implode( ' ', $links ) . '" href="' . esc_url( $url ) . '">' . pumppress_sites_text( $text ) . "</a></div>\n<!-- /wp:button -->";
}

/**
 * Section heading block: eyebrow and heading, optionally with a lead.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $html    Heading HTML, already escaped.
 * @param string $lead    Lead or ''.
 * @return string
 */
function pumppress_sites_showroom_heading_block( $eyebrow, $html, $lead = '' ) {
	return pumppress_sites_join(
		array(
			pumppress_sites_eyebrow( $eyebrow ),
			pumppress_sites_showroom_h( $html ),
			$lead ? pumppress_sites_lead( $lead ) : '',
		)
	);
}

/**
 * Inner page header: eyebrow, H1, lead and optional extra blocks.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   H1.
 * @param string $lead    Lead.
 * @param string $extra   Extra blocks under the lead.
 * @return string
 */
function pumppress_sites_showroom_page_header( $eyebrow, $title, $lead, $extra = '' ) {
	$inner = pumppress_sites_join(
		array(
			pumppress_sites_eyebrow( $eyebrow ),
			pumppress_sites_showroom_h( pumppress_sites_text( $title ), 1, array( 'class' => 'showroom-page-title' ) ),
			pumppress_sites_lead( $lead ),
			$extra,
		)
	);

	return '<!-- wp:group {"align":"full","style":{"border":{"bottom":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull has-surface-background-color has-background" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-style:solid;border-bottom-width:1px;margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">'
		. "<!-- wp:group {\"align\":\"wide\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group alignwide\">" . $inner . "</div>\n<!-- /wp:group -->"
		. "</div>\n<!-- /wp:group -->";
}

/**
 * Brass closing band with a heading, a line and one button.
 *
 * @param string $title  Heading.
 * @param string $text   Line under the heading.
 * @param string $button Button markup.
 * @return string
 */
function pumppress_sites_showroom_band( $title, $text, $button ) {
	$left = '<!-- wp:group {"style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"default"}} -->' . "\n<div class=\"wp-block-group\">"
		. pumppress_sites_join(
			array(
				pumppress_sites_showroom_h( pumppress_sites_text( $title ), 2, array( 'size' => 'x-large' ) ),
				pumppress_sites_showroom_p( pumppress_sites_text( $text ), array( 'class' => 'showroom-band-text', 'type' => array( 'fontWeight' => '500' ) ) ),
			)
		)
		. "</div>\n<!-- /wp:group -->";

	$inner = '<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->' . "\n"
		. '<div class="wp-block-group alignwide">' . $left . "\n\n"
		. pumppress_sites_buttons( array( $button ), '0' )
		. "</div>\n<!-- /wp:group -->";

	return '<!-- wp:group {"align":"full","className":"showroom-band","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"accent","textColor":"on-accent","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull showroom-band has-on-accent-color has-accent-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">' . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Cover block with an image from images/.
 *
 * @param string $file  File in images/.
 * @param string $alt   Alt text.
 * @param string $inner Inner blocks.
 * @param string $class Extra class.
 * @return string
 */
function pumppress_sites_showroom_cover( $file, $alt, $inner, $class ) {
	$url   = pumppress_sites_asset_url( 'showroom', 'images/' . $file );
	$attrs = '"url":' . wp_json_encode( $url, JSON_UNESCAPED_SLASHES ) . ',"alt":' . wp_json_encode( $alt ) . ',"dimRatio":50,"overlayColor":"base","isUserOverlayColor":true,"align":"full","className":"' . $class . '","layout":{"type":"constrained"}';

	return '<!-- wp:cover {' . $attrs . "} -->\n"
		. '<div class="wp-block-cover alignfull ' . $class . '"><span aria-hidden="true" class="wp-block-cover__background has-base-background-color has-background-dim"></span>'
		. '<img class="wp-block-cover__image-background" alt="' . pumppress_sites_alt( $alt ) . '" src="' . esc_url( $url ) . '" data-object-fit="cover"/>'
		. '<div class="wp-block-cover__inner-container">' . $inner . "</div></div>\n<!-- /wp:cover -->";
}

/**
 * The stock.
 *
 * @return array<int, array<string, mixed>>
 */
function pumppress_sites_showroom_cars() {
	$petrol    = __( 'Petrol', 'pumpmedya-sites' );
	$diesel    = __( 'Diesel', 'pumpmedya-sites' );
	$hybrid    = __( 'Hybrid', 'pumpmedya-sites' );
	$electric  = __( 'Electric', 'pumpmedya-sites' );
	$manual    = __( 'Manual', 'pumpmedya-sites' );
	$automatic = __( 'Automatic', 'pumpmedya-sites' );

	return array(
		array( __( 'Volkswagen', 'pumpmedya-sites' ), __( 'Golf', 'pumpmedya-sites' ), __( '1.5 TSI Life 5dr', 'pumpmedya-sites' ), 2021, 17495, 28400, $petrol, $manual, 'YK21 HFD', __( 'Dolphin Grey', 'pumpmedya-sites' ), 'car-vw-golf.svg', true ),
		array( __( 'BMW', 'pumpmedya-sites' ), __( '3 Series', 'pumpmedya-sites' ), __( '320d M Sport 4dr', 'pumpmedya-sites' ), 2020, 22990, 41200, $diesel, $automatic, 'LB70 XRT', __( 'Portimao Blue', 'pumpmedya-sites' ), 'car-bmw-3-series.svg', true ),
		array( __( 'Ford', 'pumpmedya-sites' ), __( 'Fiesta', 'pumpmedya-sites' ), __( '1.0 EcoBoost ST-Line 5dr', 'pumpmedya-sites' ), 2019, 11250, 36900, $petrol, $manual, 'YS19 KLM', __( 'Frozen White', 'pumpmedya-sites' ), 'car-ford-fiesta.svg', true ),
		array( __( 'Tesla', 'pumpmedya-sites' ), __( 'Model 3', 'pumpmedya-sites' ), __( 'Long Range AWD', 'pumpmedya-sites' ), 2021, 26750, 33100, $electric, $automatic, 'YA71 EVP', __( 'Pearl White', 'pumpmedya-sites' ), 'car-tesla-model-3.svg', true ),
		array( __( 'Toyota', 'pumpmedya-sites' ), __( 'Yaris', 'pumpmedya-sites' ), __( '1.5 Hybrid Design 5dr', 'pumpmedya-sites' ), 2022, 16495, 18700, $hybrid, $automatic, 'YG22 TPH', __( 'Scarlet Flare', 'pumpmedya-sites' ), 'car-toyota-yaris.svg', false ),
		array( __( 'Audi', 'pumpmedya-sites' ), __( 'A4 Avant', 'pumpmedya-sites' ), __( '2.0 TDI S line', 'pumpmedya-sites' ), 2019, 19750, 52300, $diesel, $automatic, 'BD69 AUD', __( 'Mythos Black', 'pumpmedya-sites' ), 'car-audi-a4-avant.svg', false ),
		array( __( 'Mercedes-Benz', 'pumpmedya-sites' ), __( 'A-Class', 'pumpmedya-sites' ), __( 'A200 AMG Line 5dr', 'pumpmedya-sites' ), 2020, 20495, 30800, $petrol, $automatic, 'LK20 MBZ', __( 'Iridium Silver', 'pumpmedya-sites' ), 'car-mercedes-a-class.svg', false ),
		array( __( 'Vauxhall', 'pumpmedya-sites' ), __( 'Corsa', 'pumpmedya-sites' ), __( '1.2 Turbo SRi 5dr', 'pumpmedya-sites' ), 2021, 12495, 22100, $petrol, $manual, 'YT21 VXC', __( 'Voltaic Blue', 'pumpmedya-sites' ), 'car-vauxhall-corsa.svg', false ),
		array( __( 'Nissan', 'pumpmedya-sites' ), __( 'Qashqai', 'pumpmedya-sites' ), __( '1.3 DiG-T N-Connecta', 'pumpmedya-sites' ), 2020, 16995, 39400, $petrol, $manual, 'YN70 QSH', __( 'Gun Metallic', 'pumpmedya-sites' ), 'car-nissan-qashqai.svg', false ),
		array( __( 'Kia', 'pumpmedya-sites' ), __( 'Sportage', 'pumpmedya-sites' ), __( '1.6 T-GDi GT-Line', 'pumpmedya-sites' ), 2022, 24495, 15900, $hybrid, $automatic, 'YK72 KSP', __( 'Penta Metal', 'pumpmedya-sites' ), 'car-kia-sportage.svg', false ),
		array( __( 'MINI', 'pumpmedya-sites' ), __( 'Hatch', 'pumpmedya-sites' ), __( '1.5 Cooper Classic 3dr', 'pumpmedya-sites' ), 2019, 13250, 34600, $petrol, $manual, 'YM19 CPR', __( 'Chili Red', 'pumpmedya-sites' ), 'car-mini-hatch.svg', false ),
		array( __( 'Skoda', 'pumpmedya-sites' ), __( 'Octavia Estate', 'pumpmedya-sites' ), __( '2.0 TDI SE L', 'pumpmedya-sites' ), 2021, 18995, 44700, $diesel, $automatic, 'YB21 SKO', __( 'Race Blue', 'pumpmedya-sites' ), 'car-skoda-octavia.svg', false ),
		array( __( 'Hyundai', 'pumpmedya-sites' ), __( 'Kona Electric', 'pumpmedya-sites' ), __( '64kWh Premium', 'pumpmedya-sites' ), 2021, 19495, 27300, $electric, $automatic, 'YH21 KNA', __( 'Dive in Jeju', 'pumpmedya-sites' ), 'car-hyundai-kona.svg', false ),
		array( __( 'Land Rover', 'pumpmedya-sites' ), __( 'Discovery Sport', 'pumpmedya-sites' ), __( '2.0 TD4 HSE', 'pumpmedya-sites' ), 2018, 21495, 58900, $diesel, $automatic, 'YD18 LRD', __( 'Fuji White', 'pumpmedya-sites' ), 'car-land-rover-discovery.svg', false ),
		array( __( 'Honda', 'pumpmedya-sites' ), __( 'Civic', 'pumpmedya-sites' ), __( '1.0 VTEC Turbo SR 5dr', 'pumpmedya-sites' ), 2020, 15750, 31200, $petrol, $manual, 'YC20 HND', __( 'Sonic Grey', 'pumpmedya-sites' ), 'car-honda-civic.svg', false ),
		array( __( 'Peugeot', 'pumpmedya-sites' ), __( '3008', 'pumpmedya-sites' ), __( '1.5 BlueHDi Allure', 'pumpmedya-sites' ), 2019, 14995, 47600, $diesel, $manual, 'YP19 PGT', __( 'Nera Black', 'pumpmedya-sites' ), 'car-peugeot-3008.svg', false ),
	);
}

/**
 * One car card: picture with the plate, make and model, price, a four cell
 * spec strip and the monthly cost with an enquiry button.
 *
 * @param array $car Entry of pumppress_sites_showroom_cars().
 * @return string
 */
function pumppress_sites_showroom_car_card( array $car ) {
	list( $make, $model, $trim, $year, $price, $mileage, $fuel, $gearbox, $plate, $colour, $file ) = $car;

	/* translators: 1: year, 2: make, 3: model, 4: colour. */
	$alt = sprintf( __( '%1$s %2$s %3$s in %4$s', 'pumpmedya-sites' ), $year, $make, $model, $colour );

	$photo = pumppress_sites_showroom_group(
		pumppress_sites_join(
			array(
				pumppress_sites_showroom_image( $file, $alt, '4/2.7' ),
				pumppress_sites_showroom_p( pumppress_sites_text( $plate ), array( 'class' => 'showroom-plate' ) ),
			)
		),
		array( 'class' => 'showroom-photo' )
	);

	$title = pumppress_sites_showroom_group(
		pumppress_sites_join(
			array(
				pumppress_sites_showroom_h( pumppress_sites_text( $make . ' ' . $model ), 3, array( 'class' => 'showroom-car-title' ) ),
				pumppress_sites_showroom_p( pumppress_sites_text( $trim ), array( 'class' => 'showroom-trim', 'color' => 'muted', 'type' => array( 'fontSize' => '13px', 'fontWeight' => '500' ) ) ),
			)
		),
		array( 'gap' => '6px' )
	);

	$head = pumppress_sites_showroom_group(
		pumppress_sites_join(
			array(
				$title,
				pumppress_sites_showroom_p(
					pumppress_sites_text( pumppress_sites_showroom_gbp( $price ) ),
					array(
						'class' => 'showroom-price',
						'color' => 'accent',
						'font'  => 'display',
						'type'  => array(
							'fontSize'   => '28px',
							'fontWeight' => '800',
							'lineHeight' => '1',
						),
					)
				),
			)
		),
		array( 'layout' => '{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}' )
	);

	/* translators: %s: mileage. */
	$miles = sprintf( __( '%s mi', 'pumpmedya-sites' ), number_format( $mileage, 0, '.', ',' ) );
	$cells = array();
	foreach ( array( (string) $year, $miles, $fuel, $gearbox ) as $cell ) {
		$cells[] = "<!-- wp:list-item -->\n<li>" . pumppress_sites_text( $cell ) . "</li>\n<!-- /wp:list-item -->";
	}
	$spec = '<!-- wp:list {"className":"showroom-spec"} -->' . "\n" . '<ul class="wp-block-list showroom-spec">' . implode( "\n\n", $cells ) . "</ul>\n<!-- /wp:list -->";

	/* translators: %s: monthly payment, for example £267/mo. */
	$monthly = sprintf( __( '%s/mo', 'pumpmedya-sites' ), pumppress_sites_showroom_gbp( pumppress_sites_showroom_monthly( $price ) ) );
	/* translators: %s: APR percentage. */
	$apr = sprintf( __( '%s%% APR rep.', 'pumpmedya-sites' ), '9.9' );

	$finance = pumppress_sites_showroom_group(
		pumppress_sites_join(
			array(
				pumppress_sites_showroom_p( pumppress_sites_text( __( 'from', 'pumpmedya-sites' ) ) . ' <strong>' . pumppress_sites_text( $monthly ) . '</strong>', array( 'class' => 'showroom-fin', 'color' => 'muted', 'type' => array( 'fontSize' => '13px', 'lineHeight' => '1.4' ) ) ),
				pumppress_sites_showroom_p( pumppress_sites_text( $apr ), array( 'color' => 'subtle', 'type' => array( 'fontSize' => '11px', 'lineHeight' => '1.4' ) ) ),
			)
		),
		array( 'gap' => '0' )
	);

	$foot = pumppress_sites_showroom_group(
		pumppress_sites_join(
			array(
				$finance,
				pumppress_sites_buttons( array( pumppress_sites_showroom_button( __( 'Enquire', 'pumpmedya-sites' ), pumppress_sites_showroom_url( 'contact' ), 'line', 'sm' ) ), '0' ),
			)
		),
		array( 'layout' => '{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}' )
	);

	$body = pumppress_sites_showroom_group(
		pumppress_sites_join( array( $head, $spec, $foot ) ),
		array(
			'gap'     => '14px',
			'padding' => array(
				'top'    => '18px',
				'right'  => '18px',
				'bottom' => '16px',
				'left'   => '18px',
			),
		)
	);

	return pumppress_sites_showroom_group(
		pumppress_sites_join( array( $photo, $body ) ),
		array(
			'class'  => 'showroom-car',
			'gap'    => '0',
			'border' => 'all',
			'radius' => '10px',
			'bg'     => 'surface',
		)
	);
}

/**
 * Grid of car cards.
 *
 * @param bool $featured_only Only the featured cars.
 * @return string
 */
function pumppress_sites_showroom_car_grid( $featured_only = false ) {
	$cards = array();
	foreach ( pumppress_sites_showroom_cars() as $car ) {
		if ( $featured_only && ! $car[11] ) {
			continue;
		}
		$cards[] = pumppress_sites_showroom_car_card( $car );
	}
	return pumppress_sites_grid( implode( "\n\n", $cards ), min( 4, count( $cards ) ), '16rem', '50', '20px' );
}

/**
 * Four reasons to buy here.
 *
 * @return string
 */
function pumppress_sites_showroom_why() {
	$items = array(
		array( __( 'Every car inspected', 'pumpmedya-sites' ), __( '140-point pre-sale check by our own workshop, with the report in the glovebox.', 'pumpmedya-sites' ) ),
		array( __( 'Finance from 9.9% APR', 'pumpmedya-sites' ), __( 'Hire purchase and PCP through a panel of UK lenders. Decision usually within the hour.', 'pumpmedya-sites' ) ),
		array( __( 'Part exchange welcome', 'pumpmedya-sites' ), __( 'Bring the car, or send the reg. Fair offer in writing, valid for seven days.', 'pumpmedya-sites' ) ),
		array( __( 'Family run since 1998', 'pumpmedya-sites' ), __( 'Three generations on the forecourt. You will deal with the people whose name is on the sign.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $items as $item ) {
		$out[] = pumppress_sites_showroom_group(
			pumppress_sites_join(
				array(
					pumppress_sites_showroom_h( pumppress_sites_text( $item[0] ), 3, array( 'type' => array( 'fontSize' => '24px' ) ) ),
					pumppress_sites_paragraph( pumppress_sites_text( $item[1] ) ),
				)
			),
			array(
				'border'       => 'top',
				'border_color' => 'accent',
				'border_width' => '3px',
				'gap'          => '8px',
				'padding'      => array( 'top' => '18px' ),
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 4, '14rem', '50', 'var:preset|spacing|40' );
}

/**
 * Review cards.
 *
 * @return string
 */
function pumppress_sites_showroom_reviews() {
	$items = array(
		array( __( 'No pressure, no games. Test drove the Golf on a Saturday, picked it up the Wednesday after with a fresh MOT and a full tank.', 'pumpmedya-sites' ), __( 'Danielle R.', 'pumpmedya-sites' ) ),
		array( __( 'They gave me more for my Focus than two main dealers. The finance was sorted in the time it took to drink a coffee.', 'pumpmedya-sites' ), __( 'Tom W.', 'pumpmedya-sites' ) ),
		array( __( 'Bought the Qashqai unseen from Sheffield. Delivered to my door, exactly as described. Third car from this family.', 'pumpmedya-sites' ), __( 'Sunita P.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $items as $item ) {
		/* translators: %s: reviewer name. */
		$by = sprintf( __( '%s, Google review', 'pumpmedya-sites' ), $item[1] );

		$out[] = pumppress_sites_showroom_group(
			pumppress_sites_join(
				array(
					pumppress_sites_showroom_p( '★★★★★', array( 'color' => 'accent', 'type' => array( 'fontSize' => '14px', 'letterSpacing' => '0.1em' ) ) ),
					pumppress_sites_showroom_p( pumppress_sites_text( $item[0] ), array( 'type' => array( 'fontSize' => '17px', 'lineHeight' => '1.5' ) ) ),
					pumppress_sites_showroom_p( pumppress_sites_text( $by ), array( 'color' => 'subtle', 'type' => array( 'fontSize' => '12px', 'fontWeight' => '700', 'letterSpacing' => '0.12em', 'textTransform' => 'uppercase' ) ) ),
				)
			),
			array(
				'gap'     => '12px',
				'border'  => 'all',
				'radius'  => '10px',
				'bg'      => 'surface',
				'padding' => array(
					'top'    => '26px',
					'right'  => '26px',
					'bottom' => '26px',
					'left'   => '26px',
				),
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '16rem', '50', '18px' );
}

/**
 * Big figure with a label under it.
 *
 * @param string $number Figure.
 * @param string $label  Label.
 * @return string
 */
function pumppress_sites_showroom_figure( $number, $label ) {
	return pumppress_sites_showroom_group(
		pumppress_sites_join(
			array(
				pumppress_sites_showroom_p( pumppress_sites_text( $number ), array( 'color' => 'accent', 'font' => 'display', 'type' => array( 'fontSize' => '48px', 'fontWeight' => '800', 'lineHeight' => '1' ) ) ),
				pumppress_sites_showroom_p( pumppress_sites_text( $label ), array( 'color' => 'subtle', 'type' => array( 'fontSize' => '13px', 'fontWeight' => '600', 'letterSpacing' => '0.12em', 'textTransform' => 'uppercase' ) ) ),
			)
		),
		array(
			'layout' => '{"type":"flex","orientation":"vertical"}',
			'gap'    => '6px',
		)
	);
}

/**
 * Label and value pair of the contact list.
 *
 * @param string $label Label.
 * @param string $html  Value HTML, already escaped.
 * @return string
 */
function pumppress_sites_showroom_detail( $label, $html ) {
	return pumppress_sites_showroom_group(
		pumppress_sites_join(
			array(
				pumppress_sites_showroom_p( pumppress_sites_text( $label ), array( 'color' => 'subtle', 'type' => array( 'fontSize' => '11px', 'fontWeight' => '600', 'letterSpacing' => '0.14em', 'textTransform' => 'uppercase' ) ) ),
				pumppress_sites_paragraph( $html, '', '' ),
			)
		),
		array(
			'class' => 'showroom-detail',
			'gap'   => '2px',
		)
	);
}
