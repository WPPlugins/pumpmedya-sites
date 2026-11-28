<?php
/**
 * Hartley & Bell: content and site specific sections used by the patterns.
 *
 * Generic pieces (sections, headings, buttons, grids, columns, images) come
 * from the shared library in includes/blocks.php; this file holds only the
 * Hartley & Bell content and its colour choices. Everything returns block
 * markup in the form the block editor saves, so a page opened and saved in
 * the editor without changes keeps the same content. Text is translatable
 * and escaped here; the patterns print the result.
 *
 * Hartley & Bell is a fictional business. Every person, price and address is
 * invented for the demo.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

if ( function_exists( 'pumppress_sites_keyring_listings' ) ) {
	return;
}

/**
 * Phone number shown on the site.
 *
 * @return string
 */
function pumppress_sites_keyring_phone() {
	return '0161 445 8120';
}

/**
 * Phone link.
 *
 * @return string
 */
function pumppress_sites_keyring_phone_href() {
	return 'tel:+441614458120';
}

/**
 * Email address shown on the site.
 *
 * @return string
 */
function pumppress_sites_keyring_email() {
	return 'hello@hartleyandbell.example';
}

/**
 * Street address.
 *
 * @return string
 */
function pumppress_sites_keyring_address() {
	return __( '142 Wilmslow Road, Didsbury, Manchester M20 3BH', 'pumpmedya-sites' );
}

/**
 * URL of an imported Hartley & Bell page.
 *
 * @param string $page Page slug from site.json.
 * @return string
 */
function pumppress_sites_keyring_url( $page ) {
	return pumppress_sites_page_url( 'keyring', $page );
}

/**
 * Opening hours.
 *
 * @return array<int, array{0: string, 1: string}>
 */
function pumppress_sites_keyring_hours() {
	return array(
		array( __( 'Mon to Fri', 'pumpmedya-sites' ), __( '9:00 to 18:00', 'pumpmedya-sites' ) ),
		array( __( 'Saturday', 'pumpmedya-sites' ), __( '9:30 to 16:00', 'pumpmedya-sites' ) ),
		array( __( 'Sunday', 'pumpmedya-sites' ), __( 'Viewings by appointment', 'pumpmedya-sites' ) ),
	);
}

/**
 * Property listings.
 *
 * @return array<int, array<string, mixed>>
 */
function pumppress_sites_keyring_listings() {
	$semi     = __( 'semi', 'pumpmedya-sites' );
	$terrace  = __( 'terrace', 'pumpmedya-sites' );
	$flat     = __( 'flat', 'pumpmedya-sites' );
	$detached = __( 'detached', 'pumpmedya-sites' );
	$apart    = __( 'apartment', 'pumpmedya-sites' );
	$house    = __( 'house', 'pumpmedya-sites' );

	$street = array(
		'palatine'  => __( 'Palatine Road', 'pumpmedya-sites' ),
		'beech'     => __( 'Beech Road', 'pumpmedya-sites' ),
		'cutting'   => __( 'Cutting Room Square', 'pumpmedya-sites' ),
		'lapwing'   => __( 'Lapwing Lane', 'pumpmedya-sites' ),
		'marsland'  => __( 'Marsland Road', 'pumpmedya-sites' ),
		'burton'    => __( 'Burton Road', 'pumpmedya-sites' ),
		'blossom'   => __( 'Blossom Street', 'pumpmedya-sites' ),
		'wilbraham' => __( 'Wilbraham Road', 'pumpmedya-sites' ),
		'heaton'    => __( 'Heaton Moor Road', 'pumpmedya-sites' ),
		'oldhall'   => __( 'Old Hall Lane', 'pumpmedya-sites' ),
		'brooklands' => __( 'Brooklands Road', 'pumpmedya-sites' ),
		'tib'       => __( 'Tib Street', 'pumpmedya-sites' ),
		'barlow'    => __( 'Barlow Moor Road', 'pumpmedya-sites' ),
		'nell'      => __( 'Nell Lane', 'pumpmedya-sites' ),
	);
	$area   = array(
		'wd'  => __( 'West Didsbury', 'pumpmedya-sites' ),
		'ch'  => __( 'Chorlton', 'pumpmedya-sites' ),
		'an'  => __( 'Ancoats', 'pumpmedya-sites' ),
		'di'  => __( 'Didsbury', 'pumpmedya-sites' ),
		'sa'  => __( 'Sale', 'pumpmedya-sites' ),
		'hm'  => __( 'Heaton Moor', 'pumpmedya-sites' ),
		'wi'  => __( 'Withington', 'pumpmedya-sites' ),
		'nq'  => __( 'Northern Quarter', 'pumpmedya-sites' ),
	);
	$new    = __( 'New', 'pumpmedya-sites' );
	$sold   = __( 'Sold STC', 'pumpmedya-sites' );
	$let    = __( 'Let agreed', 'pumpmedya-sites' );

	return array(
		array( 'title' => $street['palatine'], 'area' => $area['wd'], 'postcode' => 'M20', 'price' => 685000, 'rent' => false, 'beds' => 4, 'baths' => 2, 'sqft' => 1840, 'type' => $semi, 'status' => $new, 'new' => true, 'featured' => true, 'img' => 'palatine-road.svg' ),
		array( 'title' => $street['beech'], 'area' => $area['ch'], 'postcode' => 'M21', 'price' => 425000, 'rent' => false, 'beds' => 3, 'baths' => 1, 'sqft' => 1210, 'type' => $terrace, 'status' => $sold, 'new' => false, 'featured' => true, 'img' => 'beech-road.svg' ),
		array( 'title' => $street['cutting'], 'area' => $area['an'], 'postcode' => 'M4', 'price' => 1450, 'rent' => true, 'beds' => 2, 'baths' => 2, 'sqft' => 780, 'type' => $apart, 'status' => $new, 'new' => true, 'featured' => true, 'img' => 'cutting-room-square.svg' ),
		array( 'title' => $street['lapwing'], 'area' => $area['di'], 'postcode' => 'M20', 'price' => 925000, 'rent' => false, 'beds' => 5, 'baths' => 3, 'sqft' => 2620, 'type' => $detached, 'status' => '', 'new' => false, 'featured' => true, 'img' => 'lapwing-lane.svg' ),
		array( 'title' => $street['marsland'], 'area' => $area['sa'], 'postcode' => 'M33', 'price' => 1250, 'rent' => true, 'beds' => 2, 'baths' => 1, 'sqft' => 820, 'type' => $flat, 'status' => $let, 'new' => false, 'featured' => false, 'img' => 'marsland-road.svg' ),
		array( 'title' => $street['burton'], 'area' => $area['wd'], 'postcode' => 'M20', 'price' => 1650, 'rent' => true, 'beds' => 3, 'baths' => 2, 'sqft' => 1100, 'type' => $house, 'status' => '', 'new' => false, 'featured' => false, 'img' => 'burton-road.svg' ),
		array( 'title' => $street['blossom'], 'area' => $area['an'], 'postcode' => 'M4', 'price' => 315000, 'rent' => false, 'beds' => 1, 'baths' => 1, 'sqft' => 560, 'type' => $apart, 'status' => '', 'new' => false, 'featured' => false, 'img' => 'blossom-street.svg' ),
		array( 'title' => $street['wilbraham'], 'area' => $area['ch'], 'postcode' => 'M21', 'price' => 540000, 'rent' => false, 'beds' => 4, 'baths' => 2, 'sqft' => 1690, 'type' => $semi, 'status' => '', 'new' => false, 'featured' => false, 'img' => 'wilbraham-road.svg' ),
		array( 'title' => $street['heaton'], 'area' => $area['hm'], 'postcode' => 'SK4', 'price' => 1395, 'rent' => true, 'beds' => 2, 'baths' => 1, 'sqft' => 760, 'type' => $flat, 'status' => '', 'new' => false, 'featured' => false, 'img' => 'heaton-moor-road.svg' ),
		array( 'title' => $street['oldhall'], 'area' => $area['wi'], 'postcode' => 'M14', 'price' => 365000, 'rent' => false, 'beds' => 3, 'baths' => 1, 'sqft' => 1080, 'type' => $terrace, 'status' => $sold, 'new' => false, 'featured' => false, 'img' => 'old-hall-lane.svg' ),
		array( 'title' => $street['brooklands'], 'area' => $area['sa'], 'postcode' => 'M33', 'price' => 775000, 'rent' => false, 'beds' => 5, 'baths' => 3, 'sqft' => 2380, 'type' => $detached, 'status' => '', 'new' => false, 'featured' => false, 'img' => 'brooklands-road.svg' ),
		array( 'title' => $street['tib'], 'area' => $area['nq'], 'postcode' => 'M4', 'price' => 1100, 'rent' => true, 'beds' => 1, 'baths' => 1, 'sqft' => 520, 'type' => $apart, 'status' => $let, 'new' => false, 'featured' => false, 'img' => 'tib-street.svg' ),
		array( 'title' => $street['barlow'], 'area' => $area['di'], 'postcode' => 'M20', 'price' => 2400, 'rent' => true, 'beds' => 4, 'baths' => 2, 'sqft' => 1580, 'type' => $semi, 'status' => '', 'new' => false, 'featured' => false, 'img' => 'barlow-moor-road.svg' ),
		array( 'title' => $street['nell'], 'area' => $area['ch'], 'postcode' => 'M21', 'price' => 289000, 'rent' => false, 'beds' => 2, 'baths' => 1, 'sqft' => 720, 'type' => $flat, 'status' => $new, 'new' => true, 'featured' => false, 'img' => 'nell-lane.svg' ),
	);
}

/**
 * Recently sold properties.
 *
 * @return array<int, array{0: string, 1: string, 2: int, 3: string}>
 */
function pumppress_sites_keyring_sold() {
	return array(
		array( __( 'Fog Lane, Didsbury', 'pumpmedya-sites' ), __( '3 bed semi', 'pumpmedya-sites' ), 512000, __( 'June 2026', 'pumpmedya-sites' ) ),
		array( __( 'Keppel Road, Chorlton', 'pumpmedya-sites' ), __( '4 bed terrace', 'pumpmedya-sites' ), 468000, __( 'June 2026', 'pumpmedya-sites' ) ),
		array( __( 'Radium Street, Ancoats', 'pumpmedya-sites' ), __( '2 bed apartment', 'pumpmedya-sites' ), 298000, __( 'May 2026', 'pumpmedya-sites' ) ),
		array( __( 'Northenden Road, Sale', 'pumpmedya-sites' ), __( '4 bed detached', 'pumpmedya-sites' ), 640000, __( 'May 2026', 'pumpmedya-sites' ) ),
		array( __( 'Mauldeth Road, Withington', 'pumpmedya-sites' ), __( '2 bed terrace', 'pumpmedya-sites' ), 276000, __( 'April 2026', 'pumpmedya-sites' ) ),
		array( __( 'Clyde Road, West Didsbury', 'pumpmedya-sites' ), __( '5 bed semi', 'pumpmedya-sites' ), 815000, __( 'April 2026', 'pumpmedya-sites' ) ),
	);
}

/**
 * The team.
 *
 * @return array<int, array<string, string>>
 */
function pumppress_sites_keyring_team() {
	return array(
		array(
			'name' => __( 'Ruth Hartley', 'pumpmedya-sites' ),
			'role' => __( 'Director, sales', 'pumpmedya-sites' ),
			'bio'  => __( 'Twenty years selling homes across south Manchester. Ruth still does every valuation herself.', 'pumpmedya-sites' ),
			'img'  => 'team-ruth.svg',
		),
		array(
			'name' => __( 'Daniel Bell', 'pumpmedya-sites' ),
			'role' => __( 'Director, lettings', 'pumpmedya-sites' ),
			'bio'  => __( 'Runs the lettings desk and a portfolio of 340 managed homes. Level 3 Propertymark qualified.', 'pumpmedya-sites' ),
			'img'  => 'team-daniel.svg',
		),
		array(
			'name' => __( 'Priya Shah', 'pumpmedya-sites' ),
			'role' => __( 'Senior sales negotiator', 'pumpmedya-sites' ),
			'bio'  => __( 'Chorlton born, knows every street between Beech Road and the Meadows.', 'pumpmedya-sites' ),
			'img'  => 'team-priya.svg',
		),
		array(
			'name' => __( 'Tom Okafor', 'pumpmedya-sites' ),
			'role' => __( 'Property manager', 'pumpmedya-sites' ),
			'bio'  => __( 'Your first call for repairs, inspections and deposit returns. Answers within one working day.', 'pumpmedya-sites' ),
			'img'  => 'team-tom.svg',
		),
		array(
			'name' => __( 'Ellie Marsh', 'pumpmedya-sites' ),
			'role' => __( 'Lettings negotiator', 'pumpmedya-sites' ),
			'bio'  => __( 'Viewings, referencing and move-in days, kept calm and on time.', 'pumpmedya-sites' ),
			'img'  => 'team-ellie.svg',
		),
		array(
			'name' => __( 'Sam Whitworth', 'pumpmedya-sites' ),
			'role' => __( 'Mortgage adviser (referral partner)', 'pumpmedya-sites' ),
			'bio'  => __( 'Independent, whole of market. First appointment is free and without obligation.', 'pumpmedya-sites' ),
			'img'  => 'team-sam.svg',
		),
	);
}

/**
 * Heading with HTML content.
 *
 * @param string $html  Heading HTML, already escaped.
 * @param int    $level Level.
 * @param string $style Extra font size in px or ''.
 * @return string
 */
function pumppress_sites_keyring_heading( $html, $level = 2, $style = '' ) {
	$level = (int) $level;
	$attrs = array();
	if ( 2 !== $level ) {
		$attrs[] = '"level":' . $level;
	}
	if ( $style ) {
		$attrs[] = '"style":{"typography":{"fontSize":"' . $style . '"}}';
	}
	$attrs = $attrs ? ' {' . implode( ',', $attrs ) . '}' : '';
	$css   = $style ? ' style="font-size:' . $style . '"' : '';
	return "<!-- wp:heading{$attrs} -->\n<h{$level} class=\"wp-block-heading\"{$css}>" . $html . "</h{$level}>\n<!-- /wp:heading -->";
}

/**
 * Heading text with highlighted words.
 *
 * @param string $template Text with %s where the highlighted words go.
 * @param string $words    Highlighted words.
 * @return string HTML for a heading.
 */
function pumppress_sites_keyring_title( $template, $words ) {
	$mark = '<mark style="background-color:transparent" class="has-inline-color has-accent-color">' . pumppress_sites_text( $words ) . '</mark>';
	return str_replace( '%s', $mark, pumppress_sites_text( $template ) );
}

/**
 * Paragraph with palette colour, font and custom typography.
 *
 * @param string $html Paragraph HTML, already escaped.
 * @param array  $a    Options: color, size (preset slug), family (preset slug), fs (font size), weight, ls, lh, tt, align, class.
 * @return string
 */
function pumppress_sites_keyring_p( $html, array $a = array() ) {
	$a = wp_parse_args(
		$a,
		array(
			'color'  => '',
			'size'   => '',
			'family' => '',
			'fs'     => '',
			'weight' => '',
			'ls'     => '',
			'lh'     => '',
			'tt'     => '',
			'align'  => '',
			'class'  => '',
		)
	);

	$typo  = array();
	$style = array();
	if ( $a['fs'] ) {
		$typo[]  = '"fontSize":"' . $a['fs'] . '"';
		$style[] = 'font-size:' . $a['fs'];
	}
	if ( $a['weight'] ) {
		$typo[]  = '"fontWeight":"' . $a['weight'] . '"';
		$style[] = 'font-weight:' . $a['weight'];
	}
	if ( $a['ls'] ) {
		$typo[]  = '"letterSpacing":"' . $a['ls'] . '"';
		$style[] = 'letter-spacing:' . $a['ls'];
	}
	if ( $a['lh'] ) {
		$typo[]  = '"lineHeight":"' . $a['lh'] . '"';
		$style[] = 'line-height:' . $a['lh'];
	}
	if ( $a['tt'] ) {
		$typo[]  = '"textTransform":"' . $a['tt'] . '"';
		$style[] = 'text-transform:' . $a['tt'];
	}

	$attrs = array();
	$class = array();
	if ( $a['align'] ) {
		$class[] = 'has-text-align-' . $a['align'];
	}
	if ( $a['class'] ) {
		$attrs[] = '"className":"' . $a['class'] . '"';
	}
	if ( $typo ) {
		$attrs[] = '"style":{"typography":{' . implode( ',', $typo ) . '}}';
	}
	if ( $a['color'] ) {
		$attrs[] = '"textColor":"' . $a['color'] . '"';
		$class[] = 'has-' . $a['color'] . '-color has-text-color';
	}
	if ( $a['size'] ) {
		$attrs[] = '"fontSize":"' . $a['size'] . '"';
	}
	if ( $a['family'] ) {
		$attrs[] = '"fontFamily":"' . $a['family'] . '"';
		$class[] = 'has-' . $a['family'] . '-font-family';
	}
	if ( $a['size'] ) {
		$class[] = 'has-' . $a['size'] . '-font-size';
	}
	if ( $a['class'] ) {
		$class[] = $a['class'];
	}

	$attrs = $attrs ? ' {' . implode( ',', $attrs ) . '}' : '';
	$class = $class ? ' class="' . implode( ' ', $class ) . '"' : '';
	$style = $style ? ' style="' . implode( ';', $style ) . '"' : '';
	return "<!-- wp:paragraph{$attrs} -->\n<p{$class}{$style}>" . $html . "</p>\n<!-- /wp:paragraph -->";
}

/**
 * Converts a spacing value to the CSS form the editor saves.
 *
 * @param string $value Preset reference (var:preset|spacing|50) or length.
 * @return string
 */
function pumppress_sites_keyring_css_value( $value ) {
	if ( 0 === strpos( $value, 'var:preset|' ) ) {
		return 'var(--wp--preset--' . str_replace( '|', '--', substr( $value, 11 ) ) . ')';
	}
	return $value;
}

/**
 * Group block with the options the site needs.
 *
 * @param string $inner Inner blocks.
 * @param array  $o     Options: class, border (palette slug), bw (border width), radius, bg, text, pad (array with t, b, l, r), mt (top margin), mb (bottom margin), gap, layout (JSON).
 * @return string
 */
function pumppress_sites_keyring_group( $inner, array $o = array() ) {
	$o = wp_parse_args(
		$o,
		array(
			'class'  => '',
			'border' => '',
			'bw'     => '1px',
			'radius' => '',
			'bg'     => '',
			'text'   => '',
			'pad'    => array(),
			'mt'     => '',
			'mb'     => '',
			'gap'    => '',
			'layout' => '{"type":"default"}',
		)
	);

	$attrs = array();
	if ( $o['class'] ) {
		$attrs[] = '"className":"' . $o['class'] . '"';
	}

	$style_attr = array();
	$css        = array();
	if ( $o['border'] ) {
		$style_attr[] = '"border":{"color":"var:preset|color|' . $o['border'] . '","width":"' . $o['bw'] . '","style":"solid"' . ( $o['radius'] ? ',"radius":"' . $o['radius'] . '"' : '' ) . '}';
		$css[]        = 'border-color:var(--wp--preset--color--' . $o['border'] . ')';
		$css[]        = 'border-style:solid';
		$css[]        = 'border-width:' . $o['bw'];
		if ( $o['radius'] ) {
			$css[] = 'border-radius:' . $o['radius'];
		}
	} elseif ( $o['radius'] ) {
		$style_attr[] = '"border":{"radius":"' . $o['radius'] . '"}';
		$css[]        = 'border-radius:' . $o['radius'];
	}

	$spacing = array();
	$margin  = array();
	if ( $o['mt'] ) {
		$margin[] = '"top":"' . $o['mt'] . '"';
		$css[]    = 'margin-top:' . pumppress_sites_keyring_css_value( $o['mt'] );
	}
	if ( $o['mb'] ) {
		$margin[] = '"bottom":"' . $o['mb'] . '"';
		$css[]    = 'margin-bottom:' . pumppress_sites_keyring_css_value( $o['mb'] );
	}
	if ( $margin ) {
		$spacing[] = '"margin":{' . implode( ',', $margin ) . '}';
	}
	if ( $o['pad'] ) {
		$pad_attr = array();
		foreach ( array( 't' => 'top', 'b' => 'bottom', 'l' => 'left', 'r' => 'right' ) as $key => $name ) {
			if ( isset( $o['pad'][ $key ] ) ) {
				$pad_attr[] = '"' . $name . '":"' . $o['pad'][ $key ] . '"';
			}
		}
		$spacing[] = '"padding":{' . implode( ',', $pad_attr ) . '}';
		foreach ( array( 't' => 'top', 'r' => 'right', 'b' => 'bottom', 'l' => 'left' ) as $key => $name ) {
			if ( isset( $o['pad'][ $key ] ) ) {
				$css[] = 'padding-' . $name . ':' . pumppress_sites_keyring_css_value( $o['pad'][ $key ] );
			}
		}
	}
	if ( '' !== $o['gap'] ) {
		$spacing[] = '"blockGap":"' . $o['gap'] . '"';
	}
	if ( $spacing ) {
		$style_attr[] = '"spacing":{' . implode( ',', $spacing ) . '}';
	}
	if ( $style_attr ) {
		$attrs[] = '"style":{' . implode( ',', $style_attr ) . '}';
	}
	if ( $o['bg'] ) {
		$attrs[] = '"backgroundColor":"' . $o['bg'] . '"';
	}
	if ( $o['text'] ) {
		$attrs[] = '"textColor":"' . $o['text'] . '"';
	}
	$attrs[] = '"layout":' . $o['layout'];

	$class = array( 'wp-block-group' );
	if ( $o['class'] ) {
		$class[] = $o['class'];
	}
	if ( $o['border'] ) {
		$class[] = 'has-border-color';
	}
	if ( $o['text'] ) {
		$class[] = 'has-' . $o['text'] . '-color';
	}
	if ( $o['bg'] ) {
		$class[] = 'has-' . $o['bg'] . '-background-color';
	}
	if ( $o['text'] ) {
		$class[] = 'has-text-color';
	}
	if ( $o['bg'] ) {
		$class[] = 'has-background';
	}

	return '<!-- wp:group {' . implode( ',', $attrs ) . "} -->\n"
		. '<div class="' . implode( ' ', $class ) . '"' . ( $css ? ' style="' . implode( ';', $css ) . '"' : '' ) . '>' . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Button in the site's styles.
 *
 * @param string $text  Label.
 * @param string $url   Link.
 * @param string $style brass (default), plum, white or line (outline).
 * @return string
 */
function pumppress_sites_keyring_button( $text, $url, $style = 'brass' ) {
	$styles = array(
		'brass' => array(),
		'plum'  => array(
			'background' => 'plum',
			'color'      => 'white',
		),
		'white' => array(
			'background' => 'white',
			'color'      => 'plum',
		),
		'line'  => array( 'outline' => true ),
	);

	return pumppress_sites_button( $text, $url, isset( $styles[ $style ] ) ? $styles[ $style ] : array() );
}

/**
 * Image block for a Hartley & Bell image.
 *
 * @param string $file   File in images/.
 * @param string $alt    Alt text.
 * @param string $ratio  Aspect ratio.
 * @param string $radius Border radius or ''.
 * @return string
 */
function pumppress_sites_keyring_image( $file, $alt, $ratio = '4/3', $radius = '' ) {
	return pumppress_sites_image( 'keyring', $file, $alt, $ratio, $radius );
}

/**
 * Brass eyebrow, heading and lead on a light ground.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   Heading.
 * @param string $lead    Lead or ''.
 * @return string
 */
function pumppress_sites_keyring_intro( $eyebrow, $title, $lead = '' ) {
	return pumppress_sites_join(
		array(
			pumppress_sites_eyebrow( $eyebrow, 'accent-deep' ),
			pumppress_sites_heading( $title ),
			$lead ? pumppress_sites_lead( $lead ) : '',
		)
	);
}

/**
 * Section heading with an optional element on the right.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   Heading.
 * @param string $right   Block markup for the right side or ''.
 * @return string
 */
function pumppress_sites_keyring_sechd( $eyebrow, $title, $right = '' ) {
	$left = pumppress_sites_keyring_group(
		pumppress_sites_join(
			array(
				$eyebrow ? pumppress_sites_eyebrow( $eyebrow, 'accent-deep' ) : '',
				pumppress_sites_heading( $title ),
			)
		),
		array( 'gap' => '0' )
	);

	return pumppress_sites_keyring_group(
		pumppress_sites_join( array( $left, $right ) ),
		array(
			'mb'     => 'var:preset|spacing|40',
			'layout' => '{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}',
		)
	);
}

/**
 * Plum page header for inner pages.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   H1.
 * @param string $lead    Lead.
 * @return string
 */
function pumppress_sites_keyring_page_header( $eyebrow, $title, $lead ) {
	$inner = pumppress_sites_join(
		array(
			pumppress_sites_eyebrow( $eyebrow, 'gold' ),
			pumppress_sites_heading( $title, 1 ),
			pumppress_sites_lead( $lead, 'lilac' ),
		)
	);

	return '<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"plum","textColor":"white","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull has-white-color has-plum-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">'
		. "<!-- wp:group {\"align\":\"wide\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group alignwide\">" . $inner . "</div>\n<!-- /wp:group -->"
		. "</div>\n<!-- /wp:group -->";
}

/**
 * Brass closing band with a button.
 *
 * @param string $title  Heading.
 * @param string $text   Line under the heading.
 * @param string $button Button label.
 * @return string
 */
function pumppress_sites_keyring_band( $title, $text, $button = '' ) {
	if ( '' === $button ) {
		$button = __( 'Book a valuation', 'pumpmedya-sites' );
	}

	$left = pumppress_sites_keyring_group(
		pumppress_sites_join(
			array(
				pumppress_sites_heading( $title ),
				pumppress_sites_paragraph( pumppress_sites_text( $text ), 'white', '' ),
			)
		),
		array( 'gap' => 'var:preset|spacing|20' )
	);

	$inner = '<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->' . "\n"
		. '<div class="wp-block-group alignwide">' . $left . "\n\n"
		. pumppress_sites_buttons( array( pumppress_sites_keyring_button( $button, pumppress_sites_keyring_url( 'contact' ), 'plum' ) ), '0' )
		. "</div>\n<!-- /wp:group -->";

	return '<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"accent","textColor":"white","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull has-white-color has-accent-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">' . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * List with optional bullets styling.
 *
 * @param string[] $items Items.
 * @param string   $color Palette slug for the text or ''.
 * @param string   $size  Font size slug or ''.
 * @param string   $class Extra class or ''.
 * @return string
 */
function pumppress_sites_keyring_list( array $items, $color = 'muted', $size = 'small', $class = '' ) {
	$attrs = array();
	$cls   = array( 'wp-block-list' );
	if ( $class ) {
		$attrs[] = '"className":"' . $class . '"';
	}
	if ( $color ) {
		$attrs[] = '"textColor":"' . $color . '"';
	}
	if ( $size ) {
		$attrs[] = '"fontSize":"' . $size . '"';
	}
	if ( $color ) {
		$cls[] = 'has-' . $color . '-color has-text-color';
	}
	if ( $size ) {
		$cls[] = 'has-' . $size . '-font-size';
	}
	if ( $class ) {
		$cls[] = $class;
	}

	$li = array();
	foreach ( $items as $item ) {
		$li[] = "<!-- wp:list-item -->\n<li>" . pumppress_sites_text( $item ) . "</li>\n<!-- /wp:list-item -->";
	}

	return '<!-- wp:list' . ( $attrs ? ' {' . implode( ',', $attrs ) . '}' : '' ) . " -->\n<ul class=\"" . implode( ' ', $cls ) . '">' . implode( "\n\n", $li ) . "</ul>\n<!-- /wp:list -->";
}

/**
 * Formats a price.
 *
 * @param int $price Amount in pounds.
 * @return string
 */
function pumppress_sites_keyring_money( $price ) {
	return '£' . number_format( $price );
}

/**
 * One property card.
 *
 * @param array $p Listing.
 * @return string
 */
function pumppress_sites_keyring_card( array $p ) {
	/* translators: 1: number of bedrooms, 2: property type, 3: street, 4: area. */
	$alt = sprintf( __( '%1$d bedroom %2$s on %3$s, %4$s', 'pumpmedya-sites' ), $p['beds'], $p['type'], $p['title'], $p['area'] );

	$media = array( pumppress_sites_keyring_image( $p['img'], $alt ) );
	if ( $p['status'] ) {
		$media[] = pumppress_sites_keyring_p( pumppress_sites_text( $p['status'] ), array( 'class' => 'keyring-ribbon ' . ( $p['new'] ? 'is-new' : 'is-done' ) ) );
	}
	$media[] = pumppress_sites_keyring_p( pumppress_sites_text( $p['rent'] ? __( 'To let', 'pumpmedya-sites' ) : __( 'For sale', 'pumpmedya-sites' ) ), array( 'class' => 'keyring-mode' ) );

	$price = array(
		pumppress_sites_keyring_p( pumppress_sites_text( pumppress_sites_keyring_money( $p['price'] ) ), array( 'color' => 'plum', 'family' => 'display', 'fs' => '24px', 'weight' => '700', 'lh' => '1.2' ) ),
	);
	if ( $p['rent'] ) {
		$price[] = pumppress_sites_keyring_p( pumppress_sites_text( __( 'pcm', 'pumpmedya-sites' ) ), array( 'color' => 'subtle', 'fs' => '14px', 'weight' => '600' ) );
	}

	/* translators: 1: street, 2: area. */
	$name = sprintf( __( '%1$s, %2$s', 'pumpmedya-sites' ), $p['title'], $p['area'] );
	/* translators: 1: number of bedrooms, 2: property type, 3: postcode district. */
	$line = sprintf( __( '%1$d bed %2$s, %3$s', 'pumpmedya-sites' ), $p['beds'], $p['type'], $p['postcode'] );

	$body = pumppress_sites_keyring_group(
		pumppress_sites_join(
			array(
				pumppress_sites_keyring_group( pumppress_sites_join( $price ), array( 'gap' => '6px', 'layout' => '{"type":"flex","flexWrap":"nowrap","verticalAlignment":"bottom"}' ) ),
				pumppress_sites_keyring_heading( pumppress_sites_text( $name ), 3, '18px' ),
				pumppress_sites_keyring_p( pumppress_sites_text( $line ), array( 'color' => 'muted', 'fs' => '14px' ) ),
				pumppress_sites_keyring_list(
					array(
						/* translators: %d: number of bedrooms. */
						sprintf( __( '%d bed', 'pumpmedya-sites' ), $p['beds'] ),
						/* translators: %d: number of bathrooms. */
						sprintf( __( '%d bath', 'pumpmedya-sites' ), $p['baths'] ),
						/* translators: %s: floor area in square feet. */
						sprintf( __( '%s sq ft', 'pumpmedya-sites' ), number_format( $p['sqft'] ) ),
					),
					'muted',
					'',
					'keyring-specs'
				),
			)
		),
		array(
			'pad' => array(
				't' => '16px',
				'b' => '18px',
				'l' => '18px',
				'r' => '18px',
			),
			'gap' => '4px',
		)
	);

	return pumppress_sites_keyring_group(
		pumppress_sites_keyring_group( pumppress_sites_join( $media ), array( 'class' => 'keyring-media' ) ) . "\n\n" . $body,
		array(
			'class'  => 'keyring-card',
			'border' => 'line',
			'radius' => '14px',
			'bg'     => 'white',
			'gap'    => '0',
		)
	);
}

/**
 * Hero search card: the buy and rent shortcuts.
 *
 * @return string
 */
function pumppress_sites_keyring_search_card() {
	return pumppress_sites_keyring_group(
		pumppress_sites_join(
			array(
				pumppress_sites_keyring_p( pumppress_sites_text( __( 'Area', 'pumpmedya-sites' ) ), array( 'color' => 'subtle', 'fs' => '12px', 'weight' => '600', 'ls' => '0.12em', 'tt' => 'uppercase' ) ),
				pumppress_sites_keyring_p( pumppress_sites_text( __( 'Anywhere in south Manchester', 'pumpmedya-sites' ) ), array( 'color' => 'contrast' ) ),
				pumppress_sites_buttons(
					array(
						pumppress_sites_keyring_button( __( 'Search for sale', 'pumpmedya-sites' ), pumppress_sites_keyring_url( 'properties' ), 'plum' ),
						pumppress_sites_keyring_button( __( 'Search to rent', 'pumpmedya-sites' ), pumppress_sites_keyring_url( 'properties' ), 'line' ),
					),
					'20'
				),
			)
		),
		array(
			'class'  => 'keyring-search',
			'radius' => '14px',
			'bg'     => 'white',
			'text'   => 'contrast',
			'pad'    => array(
				't' => '18px',
				'b' => '18px',
				'l' => '18px',
				'r' => '18px',
			),
			'mt'     => '30px',
			'gap'    => '2px',
		)
	);
}

/**
 * Hero of the home page.
 *
 * @return string
 */
function pumppress_sites_keyring_hero() {
	$proof = array();
	foreach (
		array(
			array( '4.9', __( '312 Google reviews', 'pumpmedya-sites' ) ),
			array( '118', __( 'homes sold in 12 months', 'pumpmedya-sites' ) ),
			array( '340', __( 'homes under management', 'pumpmedya-sites' ) ),
		) as $fact
	) {
		$proof[] = pumppress_sites_keyring_group(
			pumppress_sites_join(
				array(
					pumppress_sites_keyring_p( pumppress_sites_text( $fact[0] ), array( 'color' => 'gold', 'family' => 'display', 'fs' => '24px', 'weight' => '600' ) ),
					pumppress_sites_keyring_p( pumppress_sites_text( $fact[1] ), array( 'color' => 'lilac', 'fs' => '14px', 'weight' => '600' ) ),
				)
			),
			array(
				'gap'    => '6px',
				'layout' => '{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}',
			)
		);
	}

	$image = "<!-- wp:image {\"sizeSlug\":\"full\",\"linkDestination\":\"none\",\"className\":\"keyring-hero-img\"} -->\n"
		. '<figure class="wp-block-image size-full keyring-hero-img"><img src="' . esc_url( pumppress_sites_asset_url( 'keyring', 'images/hero.svg' ) ) . '" alt=""/></figure>' . "\n<!-- /wp:image -->";

	$inner = pumppress_sites_join(
		array(
			$image,
			pumppress_sites_eyebrow( __( 'Didsbury, Chorlton, Sale and the city', 'pumpmedya-sites' ), 'gold' ),
			pumppress_sites_keyring_heading(
				/* translators: %s: the highlighted word of the heading. */
				pumppress_sites_keyring_title( __( 'The south Manchester agent people %s to their neighbours.', 'pumpmedya-sites' ), __( 'recommend', 'pumpmedya-sites' ) ),
				1
			),
			pumppress_sites_lead( __( 'Sales, lettings and property management from a single independent branch on Wilmslow Road. Honest valuations, published fees, and a person who answers the phone.', 'pumpmedya-sites' ), 'lilac' ),
			pumppress_sites_keyring_search_card(),
			pumppress_sites_keyring_group(
				implode( "\n\n", $proof ),
				array(
					'mt'     => 'var:preset|spacing|50',
					'gap'    => '26px',
					'layout' => '{"type":"flex","flexWrap":"wrap"}',
				)
			),
		)
	);

	return '<!-- wp:group {"align":"full","className":"keyring-hero","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"backgroundColor":"plum","textColor":"white","layout":{"type":"constrained","contentSize":"860px"}} -->' . "\n"
		. '<div class="wp-block-group alignfull keyring-hero has-white-color has-plum-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">' . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Recently sold strip.
 *
 * @return string
 */
function pumppress_sites_keyring_sold_strip() {
	$out = array();
	foreach ( pumppress_sites_keyring_sold() as $s ) {
		/* translators: 1: property type, 2: month and year. */
		$line = sprintf( __( '%1$s · sold %2$s', 'pumpmedya-sites' ), $s[1], $s[3] );
		$out[] = pumppress_sites_keyring_group(
			pumppress_sites_join(
				array(
					pumppress_sites_keyring_p( pumppress_sites_text( pumppress_sites_keyring_money( $s[2] ) ), array( 'color' => 'plum', 'family' => 'display', 'fs' => '20px', 'weight' => '700', 'lh' => '1.3' ) ),
					pumppress_sites_keyring_p( pumppress_sites_text( $s[0] ), array( 'fs' => '14px', 'weight' => '600', 'lh' => '1.4' ) ),
					pumppress_sites_keyring_p( pumppress_sites_text( $line ), array( 'color' => 'subtle', 'fs' => '12px', 'lh' => '1.4' ) ),
				)
			),
			array(
				'class' => 'keyring-sold-item',
				'gap'   => '0',
			)
		);
	}

	$inner = "<!-- wp:group {\"align\":\"wide\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group alignwide\">"
		. pumppress_sites_grid( implode( "\n\n", $out ), 6, '12rem', '', '0px' )
		. "</div>\n<!-- /wp:group -->";

	return '<!-- wp:group {"align":"full","className":"keyring-sold","style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"},"bottom":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"white","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull keyring-sold has-white-background-color has-background" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;border-bottom-color:var(--wp--preset--color--line);border-bottom-style:solid;border-bottom-width:1px;margin-top:0;margin-bottom:0">' . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * A grid of property cards.
 *
 * @param array $listings Listings.
 * @param int   $columns  Columns.
 * @param string $min     Minimum column width.
 * @return string
 */
function pumppress_sites_keyring_cards( array $listings, $columns, $min ) {
	$out = array();
	foreach ( $listings as $p ) {
		$out[] = pumppress_sites_keyring_card( $p );
	}
	return pumppress_sites_grid( implode( "\n\n", $out ), $columns, $min, '', '22px' );
}

/**
 * Featured listings for the home page.
 *
 * @return array
 */
function pumppress_sites_keyring_featured() {
	return array_slice(
		array_filter(
			pumppress_sites_keyring_listings(),
			static function ( $p ) {
				return $p['featured'];
			}
		),
		0,
		4
	);
}

/**
 * Valuation section: copy on the left, the valuation card on the right.
 *
 * @return string
 */
function pumppress_sites_keyring_valuation() {
	$left = pumppress_sites_join(
		array(
			pumppress_sites_keyring_intro(
				__( 'Thinking of selling?', 'pumpmedya-sites' ),
				__( 'Start with a number you can trust.', 'pumpmedya-sites' ),
				__( 'Book a free visit. Ruth values every home personally and tells you what it will fetch, not what you want to hear.', 'pumpmedya-sites' )
			),
			pumppress_sites_buttons( array( pumppress_sites_keyring_button( __( 'Book a free valuation', 'pumpmedya-sites' ), pumppress_sites_keyring_url( 'contact' ), 'plum' ) ), '40' ),
		)
	);

	$right = pumppress_sites_keyring_group(
		pumppress_sites_join(
			array(
				pumppress_sites_keyring_heading( pumppress_sites_text( __( 'What is your home worth?', 'pumpmedya-sites' ) ), 2, '32px' ),
				pumppress_sites_keyring_p( pumppress_sites_text( __( 'For a figure you can act on, book a free visit from Ruth.', 'pumpmedya-sites' ) ), array( 'color' => 'lilac', 'size' => 'small' ) ),
				pumppress_sites_buttons( array( pumppress_sites_keyring_button( __( 'Book a free home visit', 'pumpmedya-sites' ), pumppress_sites_keyring_url( 'contact' ), 'white' ) ), '30' ),
			)
		),
		array(
			'class'  => 'keyring-val',
			'radius' => '14px',
			'bg'     => 'plum',
			'text'   => 'white',
			'pad'    => array(
				't' => '30px',
				'b' => '30px',
				'l' => '32px',
				'r' => '32px',
			),
			'gap'    => '8px',
		)
	);

	return pumppress_sites_columns( $left, $right, '50%', 'center' );
}

/**
 * Four reasons cards on a light ground.
 *
 * @param array<int, array{0: string, 1: string, 2: string}> $items Tile, title and text.
 * @param int                                                 $columns Columns.
 * @param string                                              $min     Minimum width.
 * @return string
 */
function pumppress_sites_keyring_tiles( array $items, $columns, $min ) {
	$out = array();
	foreach ( $items as $item ) {
		$out[] = pumppress_sites_keyring_group(
			pumppress_sites_join(
				array(
					pumppress_sites_keyring_p( pumppress_sites_text( $item[0] ), array( 'color' => 'accent-deep', 'family' => 'display', 'fs' => '18px', 'weight' => '700', 'class' => 'keyring-tile' ) ),
					pumppress_sites_keyring_heading( pumppress_sites_text( $item[1] ), 3, '19px' ),
					pumppress_sites_keyring_p( pumppress_sites_text( $item[2] ), array( 'color' => 'muted', 'fs' => '15px' ) ),
				)
			),
			array(
				'border' => 'line',
				'radius' => '14px',
				'bg'     => 'white',
				'pad'    => array(
					't' => '24px',
					'b' => '24px',
					'l' => '24px',
					'r' => '24px',
				),
				'gap'    => '8px',
			)
		);
	}
	return pumppress_sites_grid( implode( "\n\n", $out ), $columns, $min, '', '20px' );
}

/**
 * The four reasons on the home page.
 *
 * @return string
 */
function pumppress_sites_keyring_why() {
	return pumppress_sites_keyring_tiles(
		array(
			array( '01', __( 'Local, not a chain', 'pumpmedya-sites' ), __( 'One branch, one team, twelve years on Wilmslow Road. We know which side of Lapwing Lane gets the afternoon sun.', 'pumpmedya-sites' ) ),
			array( '02', __( 'Fees in plain sight', 'pumpmedya-sites' ), __( 'Every fee is published on this site in pounds and percentages. No surprises at completion.', 'pumpmedya-sites' ) ),
			array( '03', __( 'Sold in 23 days on average', 'pumpmedya-sites' ), __( 'Our median time from listing to Sold STC over the last twelve months, across 118 homes.', 'pumpmedya-sites' ) ),
			array( '04', __( 'Regulated and protected', 'pumpmedya-sites' ), __( 'Propertymark member, Client Money Protection in place, The Property Ombudsman for redress.', 'pumpmedya-sites' ) ),
		),
		4,
		'14rem'
	);
}

/**
 * Client reviews.
 *
 * @return string
 */
function pumppress_sites_keyring_reviews() {
	$reviews = array(
		array( __( 'Sold in eleven days, above asking. Ruth told us exactly what the house would fetch and she was right to the pound.', 'pumpmedya-sites' ), __( 'Hannah and Chris, Didsbury', 'pumpmedya-sites' ) ),
		array( __( 'Three flats fully managed for six years. One phone call, one person, and problems just get sorted.', 'pumpmedya-sites' ), __( 'Marcus, landlord in Sale', 'pumpmedya-sites' ) ),
		array( __( 'The first agent I have rented from where the deposit came back in full, in a week, with an itemised statement.', 'pumpmedya-sites' ), __( 'Aisha, tenant in Ancoats', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $reviews as $review ) {
		$out[] = pumppress_sites_keyring_group(
			pumppress_sites_join(
				array(
					pumppress_sites_keyring_p( pumppress_sites_text( $review[0] ), array( 'fs' => '18px', 'lh' => '1.5' ) ),
					pumppress_sites_keyring_p( pumppress_sites_text( $review[1] ), array( 'color' => 'subtle', 'family' => 'display', 'fs' => '13px', 'weight' => '600', 'ls' => '0.08em', 'tt' => 'uppercase' ) ),
				)
			),
			array(
				'class'  => 'keyring-review',
				'border' => 'line',
				'radius' => '14px',
				'bg'     => 'white',
				'pad'    => array(
					't' => '26px',
					'b' => '26px',
					'l' => '26px',
					'r' => '26px',
				),
				'gap'    => '14px',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '17rem', '', '20px' );
}

/**
 * Badges: memberships as outlined pills.
 *
 * @return string
 */
function pumppress_sites_keyring_badges() {
	$out = array();
	foreach ( array( __( 'Propertymark member', 'pumpmedya-sites' ), __( 'Client Money Protection', 'pumpmedya-sites' ), __( 'The Property Ombudsman', 'pumpmedya-sites' ), __( 'ICO registered', 'pumpmedya-sites' ) ) as $badge ) {
		$out[] = pumppress_sites_keyring_group(
			pumppress_sites_keyring_p( pumppress_sites_text( $badge ), array( 'color' => 'accent-deep', 'family' => 'display', 'fs' => '13px', 'weight' => '600', 'ls' => '0.06em' ) ),
			array(
				'border' => 'accent',
				'bw'     => '1.5px',
				'radius' => '999px',
				'bg'     => 'white',
				'pad'    => array(
					't' => '8px',
					'b' => '8px',
					'l' => '14px',
					'r' => '14px',
				),
			)
		);
	}

	return pumppress_sites_keyring_group(
		implode( "\n\n", $out ),
		array(
			'mt'     => 'var:preset|spacing|50',
			'gap'    => '14px',
			'layout' => '{"type":"flex","flexWrap":"wrap"}',
		)
	);
}

/**
 * Four figures with a brass rule on top.
 *
 * @return string
 */
function pumppress_sites_keyring_stats() {
	$stats = array(
		array( '118', __( 'homes sold, last 12 months', 'pumpmedya-sites' ) ),
		array( '23', __( 'median days to Sold STC', 'pumpmedya-sites' ) ),
		array( '98.4%', __( 'of asking price achieved', 'pumpmedya-sites' ) ),
		array( '340', __( 'homes under management', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $stats as $stat ) {
		$out[] = '<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|accent","style":"solid","width":"3px"}},"spacing":{"padding":{"top":"14px"},"blockGap":"4px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--accent);border-top-style:solid;border-top-width:3px;padding-top:14px">'
			. pumppress_sites_join(
				array(
					pumppress_sites_keyring_p( pumppress_sites_text( $stat[0] ), array( 'color' => 'plum', 'family' => 'display', 'fs' => '48px', 'weight' => '700', 'lh' => '1' ) ),
					pumppress_sites_keyring_p( pumppress_sites_text( $stat[1] ), array( 'color' => 'muted', 'fs' => '14px', 'weight' => '600' ) ),
				)
			)
			. "</div>\n<!-- /wp:group -->";
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 4, '11rem', '', '20px' );
}

/**
 * Team grid.
 *
 * @return string
 */
function pumppress_sites_keyring_team_grid() {
	$out = array();
	foreach ( pumppress_sites_keyring_team() as $person ) {
		$body = pumppress_sites_keyring_group(
			pumppress_sites_join(
				array(
					pumppress_sites_keyring_p( pumppress_sites_text( $person['name'] ), array( 'family' => 'display', 'fs' => '19px', 'weight' => '600', 'lh' => '1.2' ) ),
					pumppress_sites_keyring_p( pumppress_sites_text( $person['role'] ), array( 'color' => 'accent-deep', 'fs' => '13px', 'weight' => '600', 'ls' => '0.08em', 'tt' => 'uppercase' ) ),
					pumppress_sites_keyring_p( pumppress_sites_text( $person['bio'] ), array( 'color' => 'muted', 'fs' => '15px' ) ),
				)
			),
			array(
				'pad' => array(
					't' => '16px',
					'b' => '20px',
					'l' => '18px',
					'r' => '18px',
				),
				'gap' => '4px',
			)
		);

		$out[] = pumppress_sites_keyring_group(
			pumppress_sites_keyring_image( $person['img'], $person['name'], '1/1' ) . "\n\n" . $body,
			array(
				'class'  => 'keyring-card',
				'border' => 'line',
				'radius' => '14px',
				'bg'     => 'white',
				'gap'    => '0',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '16rem', '', '22px' );
}

/**
 * Fee tables, in the same form as the source: three columns.
 *
 * @param string                 $title Heading of the first column.
 * @param array<int, string[]>   $rows  Rows: name, fee, what is included.
 * @return string
 */
function pumppress_sites_keyring_fee_table( $title, array $rows ) {
	$head = '<thead><tr><th scope="col">' . pumppress_sites_text( $title ) . '</th><th scope="col">' . pumppress_sites_text( __( 'Fee', 'pumpmedya-sites' ) ) . '</th><th scope="col">' . pumppress_sites_text( __( 'What is included', 'pumpmedya-sites' ) ) . '</th></tr></thead>';
	$body = '';
	foreach ( $rows as $row ) {
		$body .= '<tr><td>' . pumppress_sites_text( $row[0] ) . '</td><td>' . pumppress_sites_text( $row[1] ) . '</td><td>' . pumppress_sites_text( $row[2] ) . '</td></tr>';
	}

	return '<!-- wp:table {"hasFixedLayout":false,"className":"keyring-fees"} -->' . "\n"
		. '<figure class="wp-block-table keyring-fees"><table>' . $head . '<tbody>' . $body . '</tbody></table></figure>' . "\n<!-- /wp:table -->";
}

/**
 * Note under a fee table.
 *
 * @param string $text Text.
 * @return string
 */
function pumppress_sites_keyring_note( $text ) {
	return pumppress_sites_keyring_p( pumppress_sites_text( $text ), array( 'color' => 'subtle', 'fs' => '14px' ) );
}

/**
 * The fee schedule section content.
 *
 * @return string
 */
function pumppress_sites_keyring_fees() {
	$selling = array(
		array( __( 'Sole agency fee', 'pumpmedya-sites' ), __( '1.0% + VAT', 'pumpmedya-sites' ), __( 'No sale, no fee. Includes photography, floorplan and Rightmove, Zoopla and OnTheMarket listing.', 'pumpmedya-sites' ) ),
		array( __( 'Premium marketing', 'pumpmedya-sites' ), __( '£495 + VAT', 'pumpmedya-sites' ), __( 'Optional. Twilight photography, video walkthrough and a featured listing.', 'pumpmedya-sites' ) ),
		array( __( 'EPC', 'pumpmedya-sites' ), __( '£85', 'pumpmedya-sites' ), __( 'Only if you do not already hold a valid certificate.', 'pumpmedya-sites' ) ),
	);
	$letting = array(
		array( __( 'Let only', 'pumpmedya-sites' ), __( '75% of first month', 'pumpmedya-sites' ), __( 'Marketing, viewings, referencing, tenancy agreement and deposit registration.', 'pumpmedya-sites' ) ),
		array( __( 'Rent collection', 'pumpmedya-sites' ), __( '8% + VAT of rent', 'pumpmedya-sites' ), __( 'Everything in let only, plus monthly rent collection and arrears chasing.', 'pumpmedya-sites' ) ),
		array( __( 'Fully managed', 'pumpmedya-sites' ), __( '12% + VAT of rent', 'pumpmedya-sites' ), __( 'Everything above, plus repairs, inspections, compliance and deposit return.', 'pumpmedya-sites' ) ),
	);
	$extras  = array(
		array( __( 'Inventory and check in', 'pumpmedya-sites' ), __( '£120', 'pumpmedya-sites' ), __( 'Photographic inventory, updated at each tenancy.', 'pumpmedya-sites' ) ),
		array( __( 'Gas safety certificate', 'pumpmedya-sites' ), __( '£75', 'pumpmedya-sites' ), __( 'Arranged with a Gas Safe engineer.', 'pumpmedya-sites' ) ),
		array( __( 'Tenancy renewal', 'pumpmedya-sites' ), __( '£90', 'pumpmedya-sites' ), __( 'Renegotiation and new agreement.', 'pumpmedya-sites' ) ),
	);

	$two = pumppress_sites_columns(
		pumppress_sites_join(
			array(
				pumppress_sites_keyring_fee_table( __( 'Selling', 'pumpmedya-sites' ), $selling ),
				pumppress_sites_keyring_note( __( 'Example: a £425,000 sale at 1.0% + VAT is £4,250 + VAT (£5,100 in total). Payable on completion only.', 'pumpmedya-sites' ) ),
			)
		),
		pumppress_sites_join(
			array(
				pumppress_sites_keyring_fee_table( __( 'Letting and management', 'pumpmedya-sites' ), $letting ),
				pumppress_sites_keyring_note( __( 'Example: £1,450 pcm fully managed at 12% + VAT is £174 + VAT per month (£208.80). Deducted from rent before transfer.', 'pumpmedya-sites' ) ),
			)
		),
		'50%'
	);

	return pumppress_sites_join(
		array(
			$two,
			pumppress_sites_keyring_group(
				pumppress_sites_join(
					array(
						pumppress_sites_keyring_fee_table( __( 'Landlord extras (optional)', 'pumpmedya-sites' ), $extras ),
						pumppress_sites_keyring_note( __( 'Tenant fees: none, other than rent, a holding deposit capped at one week and a tenancy deposit capped at five weeks, as set by the Tenant Fees Act 2019.', 'pumpmedya-sites' ) ),
					)
				),
				array( 'mt' => 'var:preset|spacing|40' )
			),
		)
	);
}

/**
 * The three services.
 *
 * @return string
 */
function pumppress_sites_keyring_services() {
	$services = array(
		array(
			'title' => __( 'Selling', 'pumpmedya-sites' ),
			'img'   => 'service-selling.svg',
			'text'  => __( 'From a free valuation to keys handed over, with a named negotiator and a written update every Friday.', 'pumpmedya-sites' ),
			'pts'   => array( __( 'Professional photography and floorplan', 'pumpmedya-sites' ), __( 'Rightmove, Zoopla and OnTheMarket', 'pumpmedya-sites' ), __( 'Accompanied viewings, seven days', 'pumpmedya-sites' ), __( 'Sales progression to completion', 'pumpmedya-sites' ) ),
		),
		array(
			'title' => __( 'Letting', 'pumpmedya-sites' ),
			'img'   => 'service-letting.svg',
			'text'  => __( 'Let only, rent collection or fully managed. Referenced tenants, compliant tenancies, deposits registered on day one.', 'pumpmedya-sites' ),
			'pts'   => array( __( 'Full referencing and Right to Rent checks', 'pumpmedya-sites' ), __( 'Deposit protection and inventory', 'pumpmedya-sites' ), __( 'Rent guarantee insurance available', 'pumpmedya-sites' ), __( 'Same-day rent transfer', 'pumpmedya-sites' ) ),
		),
		array(
			'title' => __( 'Property management', 'pumpmedya-sites' ),
			'img'   => 'service-management.svg',
			'text'  => __( 'One property manager for your portfolio. Repairs, inspections and compliance handled without a phone call from you.', 'pumpmedya-sites' ),
			'pts'   => array( __( 'Quarterly inspections with photos', 'pumpmedya-sites' ), __( 'Gas, electrical and EPC calendar', 'pumpmedya-sites' ), __( 'Vetted local contractors', 'pumpmedya-sites' ), __( 'Deposit return and dispute handling', 'pumpmedya-sites' ) ),
		),
	);

	$out = array();
	foreach ( $services as $s ) {
		/* translators: %s: service name in lower case. */
		$ask = sprintf( __( 'Ask about %s', 'pumpmedya-sites' ), mb_strtolower( $s['title'] ) );

		$body = pumppress_sites_keyring_group(
			pumppress_sites_join(
				array(
					pumppress_sites_heading( $s['title'], 3 ),
					pumppress_sites_keyring_p( pumppress_sites_text( $s['text'] ), array( 'color' => 'muted', 'fs' => '15px' ) ),
					pumppress_sites_keyring_list( $s['pts'], 'muted', '', 'keyring-bullets' ),
					pumppress_sites_buttons( array( pumppress_sites_keyring_button( $ask, pumppress_sites_keyring_url( 'contact' ), 'line' ) ), '20' ),
				)
			),
			array(
				'pad' => array(
					't' => '20px',
					'b' => '24px',
					'l' => '22px',
					'r' => '22px',
				),
				'gap' => '10px',
			)
		);

		$out[] = pumppress_sites_keyring_group(
			pumppress_sites_keyring_image( $s['img'], $s['title'], '16/10' ) . "\n\n" . $body,
			array(
				'class'  => 'keyring-card',
				'border' => 'line',
				'radius' => '14px',
				'bg'     => 'white',
				'gap'    => '0',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '17rem', '', '22px' );
}

/**
 * Contact details: label and value pairs.
 *
 * @return string
 */
function pumppress_sites_keyring_details() {
	$pairs = array(
		array( __( 'Address', 'pumpmedya-sites' ), pumppress_sites_text( pumppress_sites_keyring_address() ) ),
		array( __( 'Phone', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_keyring_phone_href() ) . '">' . pumppress_sites_text( pumppress_sites_keyring_phone() ) . '</a>' ),
		array( __( 'Email', 'pumpmedya-sites' ), '<a href="mailto:' . esc_attr( pumppress_sites_keyring_email() ) . '">' . pumppress_sites_text( pumppress_sites_keyring_email() ) . '</a>' ),
		array( __( 'Parking', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Two customer bays behind the branch, off Elm Grove. Didsbury Village tram stop is a four minute walk.', 'pumpmedya-sites' ) ) ),
	);

	$out = array();
	foreach ( $pairs as $pair ) {
		$out[] = pumppress_sites_keyring_group(
			pumppress_sites_keyring_p( pumppress_sites_text( $pair[0] ), array( 'color' => 'subtle', 'family' => 'display', 'fs' => '12px', 'weight' => '600', 'ls' => '0.12em', 'tt' => 'uppercase' ) ) . "\n\n"
			. pumppress_sites_paragraph( $pair[1], '', '' ),
			array( 'gap' => '2px' )
		);
	}

	return pumppress_sites_keyring_group(
		implode( "\n\n", $out ),
		array(
			'class' => 'keyring-details',
			'mt'    => 'var:preset|spacing|40',
			'gap'   => '14px',
		)
	);
}

/**
 * Opening hours table.
 *
 * @return string
 */
function pumppress_sites_keyring_hours_table() {
	$body = '';
	foreach ( pumppress_sites_keyring_hours() as $row ) {
		$body .= '<tr><td>' . pumppress_sites_text( $row[0] ) . '</td><td class="has-text-align-right" data-align="right">' . pumppress_sites_text( $row[1] ) . '</td></tr>';
	}

	return '<!-- wp:table {"className":"keyring-hours"} -->' . "\n"
		. '<figure class="wp-block-table keyring-hours"><table class="has-fixed-layout"><tbody>' . $body . "</tbody></table></figure>\n<!-- /wp:table -->";
}

/**
 * Valuation request card for the contact page: call and email instead of the form.
 *
 * @return string
 */
function pumppress_sites_keyring_request_card() {
	/* translators: %s: phone number. */
	$call = sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_keyring_phone() );

	return pumppress_sites_keyring_group(
		pumppress_sites_join(
			array(
				pumppress_sites_buttons(
					array(
						pumppress_sites_keyring_button( __( 'Request my free valuation', 'pumpmedya-sites' ), 'mailto:' . pumppress_sites_keyring_email(), 'brass' ),
						pumppress_sites_keyring_button( $call, pumppress_sites_keyring_phone_href(), 'line' ),
					),
					'0'
				),
				pumppress_sites_keyring_p( pumppress_sites_text( __( 'Free, no obligation. We never share your details with third parties.', 'pumpmedya-sites' ) ), array( 'color' => 'subtle', 'fs' => '13px' ) ),
			)
		),
		array(
			'border' => 'line',
			'radius' => '14px',
			'bg'     => 'white',
			'pad'    => array(
				't' => '28px',
				'b' => '28px',
				'l' => '28px',
				'r' => '28px',
			),
			'gap'    => '16px',
		)
	);
}

/**
 * The branch card on the contact page.
 *
 * @return string
 */
function pumppress_sites_keyring_branch_card() {
	$body = pumppress_sites_keyring_group(
		pumppress_sites_join(
			array(
				pumppress_sites_heading( __( 'Didsbury branch', 'pumpmedya-sites' ), 3 ),
				pumppress_sites_keyring_hours_table(),
				pumppress_sites_keyring_details(),
			)
		),
		array(
			'pad' => array(
				't' => '22px',
				'b' => '22px',
				'l' => '24px',
				'r' => '24px',
			),
			'gap' => '8px',
		)
	);

	return pumppress_sites_keyring_group(
		pumppress_sites_keyring_image( 'office.svg', __( 'The Didsbury branch', 'pumpmedya-sites' ), '16/9' ) . "\n\n" . $body,
		array(
			'class'  => 'keyring-card',
			'border' => 'line',
			'radius' => '14px',
			'bg'     => 'white',
			'gap'    => '0',
		)
	);
}

/**
 * Map placeholder.
 *
 * @return string
 */
function pumppress_sites_keyring_map() {
	return pumppress_sites_keyring_group(
		pumppress_sites_keyring_p( pumppress_sites_text( __( 'Google Map embed goes here', 'pumpmedya-sites' ) ), array( 'color' => 'subtle', 'size' => 'x-small', 'tt' => 'uppercase', 'ls' => '0.12em', 'weight' => '600' ) ),
		array(
			'class'  => 'keyring-map',
			'border' => 'line',
			'bw'     => '2px',
			'radius' => '14px',
			'bg'     => 'white',
			'mt'     => 'var:preset|spacing|50',
			'layout' => '{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}',
		)
	);
}
