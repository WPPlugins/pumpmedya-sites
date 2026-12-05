<?php
/**
 * Northline (Atlas): content and Atlas specific sections used by the Atlas patterns.
 *
 * Generic pieces (sections, headings, buttons, grids, columns, images) come
 * from the shared library in includes/blocks.php; this file holds only the
 * Northline content and its colour choices. Everything returns block markup
 * in the form the block editor saves, so a page opened and saved in the
 * editor without changes keeps the same content. Text is translatable and
 * escaped here; the patterns print the result.
 *
 * Northline is a fictional business. Every van, crew, price, review and
 * address is invented for the demo.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

if ( function_exists( 'pumppress_sites_atlas_quote_card' ) ) {
	return;
}

/**
 * Phone number shown on the site.
 *
 * @return string
 */
function pumppress_sites_atlas_phone() {
	return '020 3411 9050';
}

/**
 * Phone link.
 *
 * @return string
 */
function pumppress_sites_atlas_phone_href() {
	return 'tel:+442034119050';
}

/**
 * WhatsApp link.
 *
 * @return string
 */
function pumppress_sites_atlas_whatsapp() {
	return 'https://wa.me/447700900789';
}

/**
 * Booking email address.
 *
 * @return string
 */
function pumppress_sites_atlas_email() {
	return 'bookings@northline.example';
}

/**
 * Booking line hours.
 *
 * @return string
 */
function pumppress_sites_atlas_hours() {
	return __( 'Booking line 6:00 to 22:00, 7 days', 'pumpmedya-sites' );
}

/**
 * Depot address.
 *
 * @return string
 */
function pumppress_sites_atlas_address() {
	return __( 'Depot 7, Lea Road Industrial Park, Waltham Abbey EN9 1AS', 'pumpmedya-sites' );
}

/**
 * URL of an imported Atlas page.
 *
 * @param string $page Page slug from site.json.
 * @return string
 */
function pumppress_sites_atlas_url( $page ) {
	return pumppress_sites_page_url( 'atlas', $page );
}

/**
 * Accreditation badges.
 *
 * @return string[]
 */
function pumppress_sites_atlas_badge_list() {
	return array(
		__( 'BAR member', 'pumpmedya-sites' ),
		__( 'Goods in transit £50k', 'pumpmedya-sites' ),
		__( 'DBS-checked crews', 'pumpmedya-sites' ),
		__( 'ULEZ compliant fleet', 'pumpmedya-sites' ),
	);
}

/**
 * Atlas button styles on top of the shared button.
 *
 * @param string $text  Label.
 * @param string $url   Link.
 * @param string $style red (default), navy or line (outline).
 * @return string
 */
function pumppress_sites_atlas_button( $text, $url, $style = 'red' ) {
	$styles = array(
		'red'  => array(),
		'navy' => array(
			'background' => 'navy',
			'color'      => 'base',
		),
		'line' => array( 'outline' => true ),
	);

	return pumppress_sites_button( $text, $url, isset( $styles[ $style ] ) ? $styles[ $style ] : array() );
}

/**
 * Image block for an Atlas image.
 *
 * @param string $file   File in images/.
 * @param string $alt    Alt text.
 * @param string $ratio  Aspect ratio.
 * @param string $radius Border radius or ''.
 * @return string
 */
function pumppress_sites_atlas_image( $file, $alt, $ratio = '4/3', $radius = '' ) {
	return pumppress_sites_image( 'atlas', $file, $alt, $ratio, $radius );
}

/**
 * Paragraph with the Atlas typography options.
 *
 * @param string $html Paragraph HTML, already escaped.
 * @param array  $o    Options: color (palette slug), font (font family slug), size (font size slug), px (font size), weight, spacing (letter spacing), line (line height), transform, align, class.
 * @return string
 */
function pumppress_sites_atlas_p( $html, array $o = array() ) {
	$o = wp_parse_args(
		$o,
		array(
			'color'     => '',
			'font'      => '',
			'size'      => '',
			'px'        => '',
			'weight'    => '',
			'spacing'   => '',
			'line'      => '',
			'transform' => '',
			'align'     => '',
			'class'     => '',
		)
	);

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
	if ( $o['spacing'] ) {
		$typo[]  = '"letterSpacing":"' . $o['spacing'] . '"';
		$style[] = 'letter-spacing:' . $o['spacing'];
	}
	if ( $o['line'] ) {
		$typo[]  = '"lineHeight":"' . $o['line'] . '"';
		$style[] = 'line-height:' . $o['line'];
	}
	if ( $o['transform'] ) {
		$typo[]  = '"textTransform":"' . $o['transform'] . '"';
		$style[] = 'text-transform:' . $o['transform'];
	}
	if ( $o['align'] ) {
		$typo[] = '"textAlign":"' . $o['align'] . '"';
	}

	$attrs = array();
	$class = array();
	if ( $o['class'] ) {
		$attrs[] = '"className":"' . $o['class'] . '"';
		$class[] = $o['class'];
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
	if ( $o['font'] ) {
		$attrs[] = '"fontFamily":"' . $o['font'] . '"';
		$class[] = 'has-' . $o['font'] . '-font-family';
	}
	if ( $o['size'] ) {
		$class[] = 'has-' . $o['size'] . '-font-size';
	}

	return '<!-- wp:paragraph' . ( $attrs ? ' {' . implode( ',', $attrs ) . '}' : '' ) . " -->\n"
		. '<p' . ( $class ? ' class="' . implode( ' ', $class ) . '"' : '' ) . ( $style ? ' style="' . implode( ';', $style ) . '"' : '' ) . '>' . $html . "</p>\n<!-- /wp:paragraph -->";
}

/**
 * Small uppercase label.
 *
 * @param string $text    Text.
 * @param string $color   Palette slug.
 * @param string $px      Font size.
 * @param string $spacing Letter spacing.
 * @return string
 */
function pumppress_sites_atlas_label( $text, $color = 'subtle', $px = '12px', $spacing = '0.1em' ) {
	return pumppress_sites_atlas_p(
		pumppress_sites_text( $text ),
		array(
			'color'     => $color,
			'px'        => $px,
			'weight'    => '700',
			'spacing'   => $spacing,
			'transform' => 'uppercase',
		)
	);
}

/**
 * Eyebrow above a heading: 13px uppercase, red on white, sky on navy.
 *
 * @param string $text  Text.
 * @param string $color Palette slug.
 * @return string
 */
function pumppress_sites_atlas_eyebrow( $text, $color = 'accent' ) {
	return pumppress_sites_atlas_label( $text, $color, '13px', '0.14em' );
}

/**
 * Heading with a palette colour and a pixel size.
 *
 * @param string $html  Heading HTML, already escaped.
 * @param int    $level Level.
 * @param string $px    Font size or ''.
 * @param string $color Palette slug or ''.
 * @return string
 */
function pumppress_sites_atlas_h( $html, $level = 3, $px = '', $color = '' ) {
	$level = (int) $level;
	$attrs = array();
	$class = array( 'wp-block-heading' );
	if ( 2 !== $level ) {
		$attrs[] = '"level":' . $level;
	}
	if ( $px ) {
		$attrs[] = '"style":{"typography":{"fontSize":"' . $px . '"}}';
	}
	if ( $color ) {
		$attrs[] = '"textColor":"' . $color . '"';
		$class[] = 'has-' . $color . '-color has-text-color';
	}

	return '<!-- wp:heading' . ( $attrs ? ' {' . implode( ',', $attrs ) . '}' : '' ) . " -->\n<h" . $level . ' class="' . implode( ' ', $class ) . '"' . ( $px ? ' style="font-size:' . $px . '"' : '' ) . '>' . $html . '</h' . $level . ">\n<!-- /wp:heading -->";
}

/**
 * Eyebrow, heading and lead.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   Heading.
 * @param string $lead    Lead or ''.
 * @return string
 */
function pumppress_sites_atlas_intro( $eyebrow, $title, $lead = '' ) {
	return pumppress_sites_join(
		array(
			pumppress_sites_atlas_eyebrow( $eyebrow ),
			pumppress_sites_heading( $title ),
			$lead ? pumppress_sites_lead( $lead ) : '',
		)
	);
}

/**
 * Navy page header for inner pages.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   H1.
 * @param string $lead    Lead.
 * @return string
 */
function pumppress_sites_atlas_page_header( $eyebrow, $title, $lead ) {
	$inner = pumppress_sites_join(
		array(
			pumppress_sites_atlas_eyebrow( $eyebrow, 'sky' ),
			pumppress_sites_heading( $title, 1 ),
			pumppress_sites_lead( $lead, 'on-navy' ),
		)
	);

	return '<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"navy","textColor":"base","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull has-base-color has-navy-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">'
		. "<!-- wp:group {\"align\":\"wide\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group alignwide\">" . $inner . "</div>\n<!-- /wp:group -->"
		. "</div>\n<!-- /wp:group -->";
}

/**
 * Red closing band with a navy button.
 *
 * @param string $title  Heading.
 * @param string $text   Line under the heading.
 * @param string $button Button label.
 * @param string $url    Button link.
 * @return string
 */
function pumppress_sites_atlas_band( $title, $text, $button, $url ) {
	$left = "<!-- wp:group {\"style\":{\"spacing\":{\"blockGap\":\"var:preset|spacing|20\"}},\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group\">"
		. pumppress_sites_join(
			array(
				pumppress_sites_heading( $title ),
				pumppress_sites_paragraph( pumppress_sites_text( $text ), '', '' ),
			)
		)
		. "</div>\n<!-- /wp:group -->";

	$inner = '<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->' . "\n"
		. '<div class="wp-block-group alignwide">' . $left . "\n\n"
		. pumppress_sites_buttons( array( pumppress_sites_atlas_button( $button, $url, 'navy' ) ), '0' )
		. "</div>\n<!-- /wp:group -->";

	return '<!-- wp:group {"align":"full","className":"atlas-band","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"accent","textColor":"base","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull atlas-band has-base-color has-accent-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">' . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Cover block with an Atlas image behind its content.
 *
 * @param string $file  File in images/.
 * @param string $alt   Alt text.
 * @param string $inner Inner blocks.
 * @param array  $args  Optional: class, dim (0-100), gradient (CSS).
 * @return string
 */
function pumppress_sites_atlas_cover( $file, $alt, $inner, array $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'class'    => '',
			'dim'      => 0,
			'gradient' => '',
		)
	);

	$url     = pumppress_sites_asset_url( 'atlas', 'images/' . $file );
	$attrs   = array( '"url":' . wp_json_encode( $url, JSON_UNESCAPED_SLASHES ) );
	$attrs[] = '"alt":' . wp_json_encode( $alt );
	if ( 100 !== (int) $args['dim'] ) {
		// 100 is the block default, the editor leaves it out.
		$attrs[] = '"dimRatio":' . (int) $args['dim'];
	}
	if ( $args['gradient'] ) {
		$attrs[] = '"customGradient":' . wp_json_encode( $args['gradient'], JSON_UNESCAPED_SLASHES );
	}
	if ( $args['class'] ) {
		$attrs[] = '"className":"' . $args['class'] . '"';
	}
	$attrs[] = '"layout":{"type":"constrained"}';

	$classes = array( 'wp-block-cover' );
	if ( $args['class'] ) {
		$classes[] = $args['class'];
	}

	// The editor writes no number for 50 and a multiple of ten for everything else.
	$dim_class = ( 50 === (int) $args['dim'] ? '' : 'has-background-dim-' . ( 10 * (int) round( (int) $args['dim'] / 10 ) ) . ' ' ) . 'has-background-dim';
	$image     = '<img class="wp-block-cover__image-background" alt="' . esc_attr( $alt ) . '" src="' . esc_url( $url ) . '" data-object-fit="cover"/>';

	if ( $args['gradient'] ) {
		// With a gradient the editor writes the image first, then the gradient layer.
		$layers = $image . '<span aria-hidden="true" class="wp-block-cover__background ' . $dim_class . ' wp-block-cover__gradient-background has-background-gradient" style="background:' . esc_attr( $args['gradient'] ) . '"></span>';
	} else {
		$layers = '<span aria-hidden="true" class="wp-block-cover__background ' . $dim_class . '"></span>' . $image;
	}

	return '<!-- wp:cover {' . implode( ',', $attrs ) . "} -->\n"
		. '<div class="' . implode( ' ', $classes ) . '">' . $layers
		. '<div class="wp-block-cover__inner-container">' . $inner . "</div></div>\n<!-- /wp:cover -->";
}

/**
 * The live fleet strip under the header.
 *
 * @return string
 */
function pumppress_sites_atlas_track() {
	$items = array(
		__( 'Van 07 · Barnet to Bristol · on schedule', 'pumpmedya-sites' ),
		__( 'Van 12 · same-day · Slough to Reading · delivered 11:42', 'pumpmedya-sites' ),
		__( 'Van 03 · office move · Shoreditch · loading', 'pumpmedya-sites' ),
		__( 'Van 09 · Lisbon groupage · Dover, customs cleared', 'pumpmedya-sites' ),
	);

	$out = array();
	foreach ( $items as $item ) {
		$out[] = pumppress_sites_atlas_p( pumppress_sites_text( $item ), array( 'px' => '14px', 'weight' => '700', 'line' => '1.2' ) );
	}

	return '<!-- wp:group {"align":"full","className":"atlas-track","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"13px","bottom":"13px"}}},"backgroundColor":"accent","textColor":"base","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull atlas-track has-base-color has-accent-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:13px;padding-bottom:13px">'
		. '<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"24px"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->' . "\n"
		. '<div class="wp-block-group alignwide">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->"
		. "</div>\n<!-- /wp:group -->";
}

/**
 * Accreditation badges in a row.
 *
 * @param string $margin Top margin spacing preset slug.
 * @return string
 */
function pumppress_sites_atlas_badges( $margin = '40' ) {
	$out = array();
	foreach ( pumppress_sites_atlas_badge_list() as $badge ) {
		$out[] = '<!-- wp:group {"style":{"border":{"color":"var:preset|color|navy","width":"2px","style":"solid","radius":"8px"},"spacing":{"padding":{"top":"9px","bottom":"9px","left":"14px","right":"14px"}}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group has-border-color" style="border-color:var(--wp--preset--color--navy);border-style:solid;border-width:2px;border-radius:8px;padding-top:9px;padding-right:14px;padding-bottom:9px;padding-left:14px">'
			. pumppress_sites_atlas_p(
				pumppress_sites_text( $badge ),
				array(
					'px'      => '13px',
					'weight'  => '700',
					'spacing' => '0.04em',
					'line'    => '1.3',
				)
			)
			. "</div>\n<!-- /wp:group -->";
	}

	return '<!-- wp:group {"style":{"spacing":{"blockGap":"10px","margin":{"top":"var:preset|spacing|' . $margin . '"}}},"layout":{"type":"flex","flexWrap":"wrap"}} -->' . "\n"
		. '<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--' . $margin . ')">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * The services.
 *
 * @return array<int, array<string, string>>
 */
function pumppress_sites_atlas_services() {
	return array(
		array(
			'slug'  => 'home-removals',
			'title' => __( 'Home removals', 'pumpmedya-sites' ),
			'blurb' => __( 'Two to four crew, packing on request, furniture dismantled and rebuilt. Fixed price after a video survey, no hourly creep.', 'pumpmedya-sites' ),
			'from'  => __( 'from £340', 'pumpmedya-sites' ),
			'eta'   => __( 'Booked from 48 hours', 'pumpmedya-sites' ),
			'quote' => __( 'Quote for home removals', 'pumpmedya-sites' ),
			'img'   => 'home-removals.svg',
		),
		array(
			'slug'  => 'office-moves',
			'title' => __( 'Office moves', 'pumpmedya-sites' ),
			'blurb' => __( 'Evening and weekend moves so the team logs in on Monday. IT crates, desk mapping, one project lead throughout.', 'pumpmedya-sites' ),
			'from'  => __( 'from £890', 'pumpmedya-sites' ),
			'eta'   => __( 'Booked from 5 days', 'pumpmedya-sites' ),
			'quote' => __( 'Quote for office moves', 'pumpmedya-sites' ),
			'img'   => 'office-moves.svg',
		),
		array(
			'slug'  => 'same-day',
			'title' => __( 'Same-day courier', 'pumpmedya-sites' ),
			'blurb' => __( 'Van and driver within 90 minutes inside the M25. Live tracking link, signed proof of delivery by photo.', 'pumpmedya-sites' ),
			'from'  => __( 'from £45', 'pumpmedya-sites' ),
			'eta'   => __( '90 minutes', 'pumpmedya-sites' ),
			'quote' => __( 'Quote for same-day courier', 'pumpmedya-sites' ),
			'img'   => 'same-day.svg',
		),
		array(
			'slug'  => 'man-and-van',
			'title' => __( 'Man and van', 'pumpmedya-sites' ),
			'blurb' => __( 'Single items, student moves, eBay collections. Hourly with a two-hour minimum, quoted before we set off.', 'pumpmedya-sites' ),
			'from'  => __( '£55 an hour', 'pumpmedya-sites' ),
			'eta'   => __( 'Same or next day', 'pumpmedya-sites' ),
			'quote' => __( 'Quote for man and van', 'pumpmedya-sites' ),
			'img'   => 'man-and-van.svg',
		),
		array(
			'slug'  => 'storage',
			'title' => __( 'Storage', 'pumpmedya-sites' ),
			'blurb' => __( 'Containerised storage at our Waltham Abbey depot. Collected by us, inventoried, insured, returned on a date you pick.', 'pumpmedya-sites' ),
			'from'  => __( '£22 a week', 'pumpmedya-sites' ),
			'eta'   => __( 'Any time', 'pumpmedya-sites' ),
			'quote' => __( 'Quote for storage', 'pumpmedya-sites' ),
			'img'   => 'storage.svg',
		),
		array(
			'slug'  => 'europe',
			'title' => __( 'UK to Europe', 'pumpmedya-sites' ),
			'blurb' => __( 'Weekly departures to France, Spain, Germany and the Netherlands. Customs paperwork handled since 2021.', 'pumpmedya-sites' ),
			'from'  => __( 'from £1,450', 'pumpmedya-sites' ),
			'eta'   => __( 'Weekly', 'pumpmedya-sites' ),
			'quote' => __( 'Quote for uk to europe', 'pumpmedya-sites' ),
			'img'   => 'europe.svg',
		),
	);
}

/**
 * Starting price and booking time, one under the other: red price, grey time.
 *
 * @param array<string, string> $service Service.
 * @return string
 */
function pumppress_sites_atlas_service_meta( array $service ) {
	$meta = array(
		'px'        => '13px',
		'weight'    => '700',
		'spacing'   => '0.06em',
		'transform' => 'uppercase',
	);

	return '<!-- wp:group {"style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"flex","orientation":"vertical"}} -->' . "\n"
		. '<div class="wp-block-group">'
		. pumppress_sites_atlas_p( pumppress_sites_text( $service['from'] ), array_merge( $meta, array( 'color' => 'accent' ) ) ) . "\n\n"
		. pumppress_sites_atlas_p( pumppress_sites_text( $service['eta'] ), array_merge( $meta, array( 'color' => 'subtle' ) ) )
		. "</div>\n<!-- /wp:group -->";
}

/**
 * Service cards for the home page: picture, title, text and the price line.
 *
 * @return string
 */
function pumppress_sites_atlas_service_cards() {
	$out = array();
	foreach ( pumppress_sites_atlas_services() as $service ) {
		$link = '<a href="' . esc_url( pumppress_sites_atlas_url( 'services' ) . '#' . $service['slug'] ) . '">' . pumppress_sites_text( $service['title'] ) . '</a>';

		$body = '<!-- wp:group {"className":"atlas-svc-body","style":{"spacing":{"padding":{"top":"18px","bottom":"20px","left":"20px","right":"20px"},"blockGap":"8px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group atlas-svc-body" style="padding-top:18px;padding-right:20px;padding-bottom:20px;padding-left:20px">'
			. pumppress_sites_join(
				array(
					pumppress_sites_atlas_h( $link, 3 ),
					pumppress_sites_paragraph( pumppress_sites_text( $service['blurb'] ), 'muted', 'small' ),
					pumppress_sites_atlas_service_meta( $service ),
				)
			)
			. "</div>\n<!-- /wp:group -->";

		$out[] = '<!-- wp:group {"className":"atlas-svc","style":{"border":{"color":"var:preset|color|line","width":"1px","style":"solid","radius":"12px"},"spacing":{"blockGap":"0"}},"backgroundColor":"surface","layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group atlas-svc has-border-color has-surface-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:solid;border-width:1px;border-radius:12px">'
			. pumppress_sites_atlas_image( $service['img'], $service['title'], '16/10' ) . "\n\n" . $body
			. "</div>\n<!-- /wp:group -->";
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '17rem', '50', '18px' );
}

/**
 * Service rows for the services page: picture, text with a quote button, price.
 *
 * @return string
 */
function pumppress_sites_atlas_service_rows() {
	$out = array();
	foreach ( pumppress_sites_atlas_services() as $service ) {
		$text = '<!-- wp:group {"style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group">'
			. pumppress_sites_join(
				array(
					pumppress_sites_atlas_h( pumppress_sites_text( $service['title'] ), 3 ),
					pumppress_sites_paragraph( pumppress_sites_text( $service['blurb'] ), 'muted', '' ),
					pumppress_sites_buttons( array( pumppress_sites_atlas_button( $service['quote'], pumppress_sites_atlas_url( 'get-a-quote' ), 'line' ) ), '30' ),
				)
			)
			. "</div>\n<!-- /wp:group -->";

		$meta = '<!-- wp:group {"className":"atlas-row-meta","style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group atlas-row-meta">'
			. pumppress_sites_atlas_p(
				pumppress_sites_text( $service['from'] ),
				array(
					'color'  => 'accent',
					'font'   => 'display',
					'px'     => '22px',
					'weight' => '700',
					'line'   => '1.2',
				)
			) . "\n\n"
			. pumppress_sites_atlas_label( $service['eta'], 'subtle', '13px', '0.06em' )
			. "</div>\n<!-- /wp:group -->";

		$out[] = '<!-- wp:group {"className":"atlas-row","style":{"border":{"bottom":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"26px","bottom":"26px"}}},"layout":{"type":"default"},"anchor":"' . $service['slug'] . '"} -->' . "\n"
			. '<div id="' . esc_attr( $service['slug'] ) . '" class="wp-block-group atlas-row" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-style:solid;border-bottom-width:1px;padding-top:26px;padding-bottom:26px">'
			. pumppress_sites_atlas_image( $service['img'], $service['title'], '16/10', '12px' ) . "\n\n" . $text . "\n\n" . $meta
			. "</div>\n<!-- /wp:group -->";
	}

	return '<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * Coverage zones: a navy rule on top, one row per zone.
 *
 * @return string
 */
function pumppress_sites_atlas_zones() {
	$zones = array(
		array( __( 'Inside the M25', 'pumpmedya-sites' ), __( '90 min courier · next-day removals', 'pumpmedya-sites' ), __( 'Standard rates', 'pumpmedya-sites' ) ),
		array( __( 'Herts, Essex, Kent, Surrey', 'pumpmedya-sites' ), __( 'Same-day courier · 48 h removals', 'pumpmedya-sites' ), __( '+ £0.85 a mile', 'pumpmedya-sites' ) ),
		array( __( 'Rest of England and Wales', 'pumpmedya-sites' ), __( 'Next-day courier · 5-day removals', 'pumpmedya-sites' ), __( 'Quoted per job', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $zones as $zone ) {
		$out[] = '<!-- wp:group {"className":"atlas-zone","style":{"border":{"bottom":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"16px","bottom":"16px"}}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group atlas-zone" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-style:solid;border-bottom-width:1px;padding-top:16px;padding-bottom:16px">'
			. pumppress_sites_atlas_p(
				pumppress_sites_text( $zone[0] ),
				array(
					'font'   => 'display',
					'px'     => '16px',
					'weight' => '700',
					'line'   => '1.3',
				)
			) . "\n\n"
			. pumppress_sites_atlas_p( pumppress_sites_text( $zone[1] ), array( 'color' => 'muted', 'size' => 'small' ) ) . "\n\n"
			. pumppress_sites_atlas_p(
				pumppress_sites_text( $zone[2] ),
				array(
					'color'  => 'accent',
					'size'   => 'small',
					'weight' => '700',
				)
			)
			. "</div>\n<!-- /wp:group -->";
	}

	return '<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|navy","style":"solid","width":"2px"}},"spacing":{"blockGap":"0","margin":{"top":"var:preset|spacing|40"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--navy);border-top-style:solid;border-top-width:2px;margin-top:var(--wp--preset--spacing--40)">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * Recent jobs.
 *
 * @return array<int, array{0: string, 1: string, 2: string, 3: string}> Title, service, fact, image file.
 */
function pumppress_sites_atlas_jobs() {
	return array(
		array( __( '4-bed house, Barnet to Bristol', 'pumpmedya-sites' ), __( 'Home removal', 'pumpmedya-sites' ), __( '2 vans, 3 crew, 1 day', 'pumpmedya-sites' ), 'home-removals.svg' ),
		array( __( '40-desk office, Shoreditch to Kings Cross', 'pumpmedya-sites' ), __( 'Office move', 'pumpmedya-sites' ), __( 'Friday 18:00 to Sunday 14:00', 'pumpmedya-sites' ), 'office-moves.svg' ),
		array( __( 'Server rack, Slough to Manchester', 'pumpmedya-sites' ), __( 'Same-day courier', 'pumpmedya-sites' ), __( 'Collected 9:10, delivered 13:45', 'pumpmedya-sites' ), 'same-day.svg' ),
		array( __( 'Piano, Hampstead, second floor', 'pumpmedya-sites' ), __( 'Specialist', 'pumpmedya-sites' ), __( 'Stair climber, 4 crew', 'pumpmedya-sites' ), 'piano.svg' ),
		array( __( 'Flat to Lisbon', 'pumpmedya-sites' ), __( 'Europe', 'pumpmedya-sites' ), __( 'Groupage, 9 days door to door', 'pumpmedya-sites' ), 'europe.svg' ),
		array( __( 'Six pallets, Enfield to Leeds', 'pumpmedya-sites' ), __( 'Courier', 'pumpmedya-sites' ), __( 'Luton van, tail lift', 'pumpmedya-sites' ), 'pallets.svg' ),
	);
}

/**
 * Job tiles: picture with the title and the facts on a navy fade.
 *
 * @param int $count Number of jobs from the top.
 * @return string
 */
function pumppress_sites_atlas_job_tiles( $count = 6 ) {
	$out = array();
	foreach ( array_slice( pumppress_sites_atlas_jobs(), 0, $count ) as $job ) {
		/* translators: 1: service, 2: facts of the job. */
		$fact = sprintf( __( '%1$s · %2$s', 'pumpmedya-sites' ), $job[1], $job[2] );

		$caption = '<!-- wp:group {"style":{"spacing":{"blockGap":"2px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group">'
			. pumppress_sites_atlas_p(
				pumppress_sites_text( $job[0] ),
				array(
					'color'  => 'base',
					'font'   => 'display',
					'px'     => '15px',
					'weight' => '700',
					'line'   => '1.3',
				)
			) . "\n\n"
			. pumppress_sites_atlas_p(
				pumppress_sites_text( $fact ),
				array(
					'color'  => 'sky',
					'px'     => '13px',
					'weight' => '700',
					'line'   => '1.4',
				)
			)
			. "</div>\n<!-- /wp:group -->";

		$out[] = pumppress_sites_atlas_cover(
			$job[3],
			$job[0],
			$caption,
			array(
				'class'    => 'atlas-job',
				'dim'      => 100,
				'gradient' => 'linear-gradient(180deg,rgba(11,37,69,0) 50%,rgba(11,37,69,0.9) 100%)',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '17rem', '50', '16px' );
}

/**
 * Reviews: navy cards with yellow stars.
 *
 * @return string
 */
function pumppress_sites_atlas_reviews() {
	$reviews = array(
		array( __( 'Quote by video call on Tuesday, moved on Saturday, not a scratch. The price on the quote was the price on the invoice.', 'pumpmedya-sites' ), __( 'Tom, Enfield to Cambridge', 'pumpmedya-sites' ) ),
		array( __( 'Forty desks over a weekend and nobody noticed on Monday except that the coffee machine was already plugged in.', 'pumpmedya-sites' ), __( 'Ops manager, Shoreditch agency', 'pumpmedya-sites' ) ),
		array( __( 'Van arrived in 40 minutes. I watched it on the tracking link the whole way to Reading.', 'pumpmedya-sites' ), __( 'Sara, same-day courier', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $reviews as $review ) {
		$out[] = '<!-- wp:group {"className":"atlas-review","style":{"border":{"radius":"12px"},"spacing":{"padding":{"top":"24px","bottom":"24px","left":"24px","right":"24px"},"blockGap":"12px"}},"backgroundColor":"navy","textColor":"base","layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group atlas-review has-base-color has-navy-background-color has-text-color has-background" style="border-radius:12px;padding-top:24px;padding-right:24px;padding-bottom:24px;padding-left:24px">'
			. pumppress_sites_atlas_p(
				'★★★★★',
				array(
					'color'   => 'star',
					'spacing' => '2px',
				)
			) . "\n\n"
			. pumppress_sites_atlas_p( pumppress_sites_text( $review[0] ), array( 'px' => '16px' ) ) . "\n\n"
			. pumppress_sites_atlas_p(
				pumppress_sites_text( $review[1] ),
				array(
					'color'  => 'sky',
					'px'     => '13px',
					'weight' => '700',
				)
			)
			. "</div>\n<!-- /wp:group -->";
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '17rem', '50', '18px' );
}

/**
 * One filled field of the estimate card: label and value.
 *
 * @param string $label Label.
 * @param string $value Value.
 * @return string
 */
function pumppress_sites_atlas_field( $label, $value ) {
	return '<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group">'
		. pumppress_sites_atlas_label( $label ) . "\n\n"
		. '<!-- wp:group {"style":{"border":{"color":"var:preset|color|line","width":"2px","style":"solid","radius":"8px"},"spacing":{"padding":{"top":"10px","bottom":"10px","left":"14px","right":"14px"}}},"backgroundColor":"surface","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group has-border-color has-surface-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:solid;border-width:2px;border-radius:8px;padding-top:10px;padding-right:14px;padding-bottom:10px;padding-left:14px">'
		. pumppress_sites_atlas_p( pumppress_sites_text( $value ), array( 'px' => '16px' ) )
		. "</div>\n<!-- /wp:group -->"
		. "</div>\n<!-- /wp:group -->";
}

/**
 * The estimate card in the hero: a worked example of the instant estimate,
 * from EN9 to N1 for a two-bed flat on a weekday, with the source's figure.
 *
 * @return string
 */
function pumppress_sites_atlas_quote_card() {
	$fields = array(
		pumppress_sites_atlas_field( __( 'From postcode', 'pumpmedya-sites' ), 'EN9' ),
		pumppress_sites_atlas_field( __( 'To postcode', 'pumpmedya-sites' ), 'N1' ),
		pumppress_sites_atlas_field( __( 'What is moving', 'pumpmedya-sites' ), __( '2-bed flat or house', 'pumpmedya-sites' ) ),
		pumppress_sites_atlas_field( __( 'When', 'pumpmedya-sites' ), __( 'Weekday', 'pumpmedya-sites' ) ),
	);

	$estimate = '<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|line","style":"dashed","width":"2px"}},"spacing":{"padding":{"top":"14px"},"margin":{"top":"var:preset|spacing|30"},"blockGap":"12px"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->' . "\n"
		. '<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--line);border-top-style:dashed;border-top-width:2px;margin-top:var(--wp--preset--spacing--30);padding-top:14px">'
		. pumppress_sites_atlas_p( pumppress_sites_text( __( 'EN9 to N1', 'pumpmedya-sites' ) ), array( 'color' => 'subtle', 'px' => '13px' ) ) . "\n\n"
		. pumppress_sites_atlas_p(
			pumppress_sites_text( __( '£480 to £580', 'pumpmedya-sites' ) ),
			array(
				'color'  => 'navy',
				'font'   => 'display',
				'px'     => '34px',
				'weight' => '700',
				'line'   => '1.1',
			)
		)
		. "</div>\n<!-- /wp:group -->";

	$inner = pumppress_sites_join(
		array(
			'<!-- wp:group {"style":{"spacing":{"blockGap":"4px"}},"layout":{"type":"default"}} -->' . "\n"
				. '<div class="wp-block-group">'
				. pumppress_sites_atlas_h( pumppress_sites_text( __( 'Instant estimate', 'pumpmedya-sites' ) ), 3, '22px' ) . "\n\n"
				. pumppress_sites_atlas_p( pumppress_sites_text( __( 'The fixed quote follows a two-minute video survey.', 'pumpmedya-sites' ) ), array( 'color' => 'subtle', 'px' => '14px' ) )
				. "</div>\n<!-- /wp:group -->",
			pumppress_sites_grid( implode( "\n\n", $fields ), 2, '11rem', '', '12px' ),
			$estimate,
			'<!-- wp:buttons -->' . "\n" . '<div class="wp-block-buttons"><!-- wp:button {"style":{"dimensions":{"width":"100%"}}} -->' . "\n"
				. '<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="' . esc_url( pumppress_sites_atlas_url( 'get-a-quote' ) ) . '">' . esc_html__( 'Get the fixed quote', 'pumpmedya-sites' ) . "</a></div>\n<!-- /wp:button --></div>\n<!-- /wp:buttons -->",
			pumppress_sites_atlas_p( pumppress_sites_text( __( 'Estimate only. No card, no call-back spam. Fixed quotes are valid for 30 days.', 'pumpmedya-sites' ) ), array( 'color' => 'subtle', 'px' => '12px' ) ),
		)
	);

	return '<!-- wp:group {"className":"atlas-quote","style":{"border":{"radius":"12px"},"spacing":{"padding":{"top":"24px","bottom":"26px","left":"26px","right":"26px"},"blockGap":"14px"}},"backgroundColor":"base","textColor":"contrast","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group atlas-quote has-contrast-color has-base-background-color has-text-color has-background" style="border-radius:12px;padding-top:24px;padding-right:26px;padding-bottom:26px;padding-left:26px">'
		. $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Figures in a row: a big navy number and a caption.
 *
 * @param array<int, array{0: string, 1: string}> $stats Number and caption pairs.
 * @return string
 */
function pumppress_sites_atlas_stats( array $stats ) {
	$out = array();
	foreach ( $stats as $stat ) {
		$out[] = '<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group">'
			. pumppress_sites_atlas_p(
				pumppress_sites_text( $stat[0] ),
				array(
					'color'  => 'navy',
					'font'   => 'display',
					'px'     => '40px',
					'weight' => '700',
					'line'   => '1',
				)
			) . "\n\n"
			. pumppress_sites_atlas_p( pumppress_sites_text( $stat[1] ), array( 'color' => 'muted', 'px' => '14px' ) )
			. "</div>\n<!-- /wp:group -->";
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '8rem', '50', '16px' );
}

/**
 * Booking desk details: label and value pairs.
 *
 * @return string
 */
function pumppress_sites_atlas_details() {
	$pairs = array(
		array( __( 'Phone', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_atlas_phone_href() ) . '">' . pumppress_sites_text( pumppress_sites_atlas_phone() ) . '</a>' ),
		array( __( 'WhatsApp', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_atlas_whatsapp() ) . '">' . pumppress_sites_text( __( 'Photos and quick questions', 'pumpmedya-sites' ) ) . '</a>' ),
		array( __( 'Email', 'pumpmedya-sites' ), '<a href="mailto:' . esc_attr( pumppress_sites_atlas_email() ) . '">' . pumppress_sites_text( pumppress_sites_atlas_email() ) . '</a>' ),
		array( __( 'Hours', 'pumpmedya-sites' ), pumppress_sites_text( pumppress_sites_atlas_hours() ) ),
		array( __( 'Depot', 'pumpmedya-sites' ), pumppress_sites_text( pumppress_sites_atlas_address() ) ),
	);

	$out = array();
	foreach ( $pairs as $pair ) {
		$out[] = '<!-- wp:group {"style":{"spacing":{"blockGap":"2px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group">'
			. pumppress_sites_atlas_label( $pair[0] ) . "\n\n"
			. pumppress_sites_paragraph( $pair[1], '', '' )
			. "</div>\n<!-- /wp:group -->";
	}

	return '<!-- wp:group {"className":"atlas-details","style":{"spacing":{"blockGap":"16px","margin":{"top":"var:preset|spacing|40"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group atlas-details" style="margin-top:var(--wp--preset--spacing--40)">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * Video survey card for the quote page: what to send and how.
 *
 * @return string
 */
function pumppress_sites_atlas_survey_card() {
	$services = array(
		__( 'Home removal', 'pumpmedya-sites' ),
		__( 'Office move', 'pumpmedya-sites' ),
		__( 'Same-day courier', 'pumpmedya-sites' ),
		__( 'Man and van', 'pumpmedya-sites' ),
		__( 'Storage', 'pumpmedya-sites' ),
		__( 'UK to Europe', 'pumpmedya-sites' ),
	);

	$li = array();
	foreach ( $services as $service ) {
		$li[] = "<!-- wp:list-item -->\n<li>" . pumppress_sites_text( $service ) . "</li>\n<!-- /wp:list-item -->";
	}

	/* translators: %s: phone number. */
	$call = sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_atlas_phone() );

	return '<!-- wp:group {"style":{"border":{"color":"var:preset|color|line","width":"1px","style":"solid","radius":"12px"},"spacing":{"padding":{"top":"28px","bottom":"28px","left":"28px","right":"28px"},"blockGap":"14px"}},"backgroundColor":"surface","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group has-border-color has-surface-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:solid;border-width:1px;border-radius:12px;padding-top:28px;padding-right:28px;padding-bottom:28px;padding-left:28px">'
		. pumppress_sites_join(
			array(
				pumppress_sites_atlas_h( pumppress_sites_text( __( 'Book a 2-minute video survey', 'pumpmedya-sites' ) ), 3, '22px' ),
				pumppress_sites_atlas_label( __( 'Service', 'pumpmedya-sites' ) ),
				'<!-- wp:list {"className":"atlas-ticks","textColor":"muted","fontSize":"small"} -->' . "\n"
					. '<ul class="wp-block-list atlas-ticks has-muted-color has-text-color has-small-font-size">' . implode( "\n\n", $li ) . "</ul>\n<!-- /wp:list -->",
				pumppress_sites_atlas_label( __( 'Anything awkward? Stairs, pianos, parking', 'pumpmedya-sites' ) ),
				pumppress_sites_buttons(
					array(
						pumppress_sites_atlas_button( $call, pumppress_sites_atlas_phone_href() ),
						pumppress_sites_atlas_button( __( 'WhatsApp', 'pumpmedya-sites' ), pumppress_sites_atlas_whatsapp(), 'line' ),
						pumppress_sites_atlas_button( __( 'Email', 'pumpmedya-sites' ), 'mailto:' . pumppress_sites_atlas_email(), 'line' ),
					),
					'30'
				),
				pumppress_sites_atlas_p( pumppress_sites_text( __( 'Fixed quote within 24 hours of the survey. No obligation.', 'pumpmedya-sites' ) ), array( 'color' => 'subtle', 'px' => '13px' ) ),
			)
		)
		. "</div>\n<!-- /wp:group -->";
}
