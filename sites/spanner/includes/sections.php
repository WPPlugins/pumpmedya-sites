<?php
/**
 * Radley Heating (Spanner): content and Spanner specific sections used by the Spanner patterns.
 *
 * Generic pieces (sections, headings, buttons, grids, columns, images) come
 * from the shared library in includes/blocks.php; this file holds only the
 * Spanner content and its colour choices. Everything returns block markup in
 * the form the block editor saves, so a page opened and saved in the editor
 * without changes keeps the same content. Text is translatable and escaped
 * here; the patterns print the result.
 *
 * Radley Heating is a fictional business. Every name, price, postcode and
 * registration number is invented for the demo.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

if ( function_exists( 'pumppress_sites_spanner_dispatch' ) ) {
	return;
}

/**
 * Phone number shown on the site.
 *
 * @return string
 */
function pumppress_sites_spanner_phone() {
	return '020 8127 4460';
}

/**
 * Phone link.
 *
 * @return string
 */
function pumppress_sites_spanner_phone_href() {
	return 'tel:+442081274460';
}

/**
 * WhatsApp link.
 *
 * @return string
 */
function pumppress_sites_spanner_whatsapp() {
	return 'https://wa.me/447700900456';
}

/**
 * Email address.
 *
 * @return string
 */
function pumppress_sites_spanner_email() {
	return 'control@radleyheating.example';
}

/**
 * Gas Safe number (invented).
 *
 * @return string
 */
function pumppress_sites_spanner_gas_safe() {
	return '214877';
}

/**
 * URL of an imported Spanner page.
 *
 * @param string $page Page slug from site.json.
 * @return string
 */
function pumppress_sites_spanner_url( $page ) {
	return pumppress_sites_page_url( 'spanner', $page );
}

/**
 * Years trading (since 2006).
 *
 * @return string
 */
function pumppress_sites_spanner_years() {
	return (string) ( (int) gmdate( 'Y' ) - 2006 );
}

/**
 * Spanner button styles on top of the shared button.
 *
 * @param string $text  Label.
 * @param string $url   Link.
 * @param string $style yellow (theme default), navy, line (navy outline) or ghost (white outline on navy).
 * @return string
 */
function pumppress_sites_spanner_button( $text, $url, $style = 'yellow' ) {
	$styles = array(
		'yellow' => array(),
		'navy'   => array(
			'background' => 'navy',
			'color'      => 'base',
		),
		'line'   => array( 'outline' => true ),
		'ghost'  => array(
			'color'   => 'base',
			'outline' => true,
			'border'  => '#ffffff99',
		),
	);

	return pumppress_sites_button( $text, $url, isset( $styles[ $style ] ) ? $styles[ $style ] : array() );
}

/**
 * Image block for a Spanner image.
 *
 * @param string $file   File in images/.
 * @param string $alt    Alt text.
 * @param string $ratio  Aspect ratio.
 * @param string $radius Border radius or ''.
 * @return string
 */
function pumppress_sites_spanner_image( $file, $alt, $ratio = '4/3', $radius = '' ) {
	return pumppress_sites_image( 'spanner', $file, $alt, $ratio, $radius );
}

/**
 * Eyebrow, heading and lead for light sections (the eyebrow is dark yellow).
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   Heading.
 * @param string $lead    Lead or ''.
 * @return string
 */
function pumppress_sites_spanner_intro( $eyebrow, $title, $lead = '' ) {
	return pumppress_sites_join(
		array(
			pumppress_sites_eyebrow( $eyebrow, 'accent-deep' ),
			pumppress_sites_heading( $title ),
			$lead ? pumppress_sites_lead( $lead ) : '',
		)
	);
}

/**
 * Navy page header for inner pages with the yellow rule underneath.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   H1.
 * @param string $lead    Lead.
 * @return string
 */
function pumppress_sites_spanner_page_header( $eyebrow, $title, $lead ) {
	$inner = pumppress_sites_join(
		array(
			pumppress_sites_eyebrow( $eyebrow ),
			pumppress_sites_heading( $title, 1 ),
			pumppress_sites_lead( $lead, 'on-navy' ),
		)
	);

	return '<!-- wp:group {"className":"spanner-page-head","align":"full","style":{"border":{"bottom":{"color":"var:preset|color|accent","style":"solid","width":"4px"}},"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"navy","textColor":"base","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group spanner-page-head alignfull has-base-color has-navy-background-color has-text-color has-background" style="border-bottom-color:var(--wp--preset--color--accent);border-bottom-style:solid;border-bottom-width:4px;margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">'
		. "<!-- wp:group {\"align\":\"wide\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group alignwide\">" . $inner . "</div>\n<!-- /wp:group -->"
		. "</div>\n<!-- /wp:group -->";
}

/**
 * Yellow closing band with a call button.
 *
 * @param string $title Heading.
 * @param string $text  Line under the heading.
 * @return string
 */
function pumppress_sites_spanner_band( $title, $text ) {
	/* translators: %s: phone number. */
	$call = sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_spanner_phone() );

	$left = "<!-- wp:group {\"style\":{\"spacing\":{\"blockGap\":\"var:preset|spacing|20\"}},\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group\">"
		. pumppress_sites_join(
			array(
				pumppress_sites_heading( $title ),
				'<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}}} -->' . "\n" . '<p style="font-weight:600">' . pumppress_sites_text( $text ) . "</p>\n<!-- /wp:paragraph -->",
			)
		)
		. "</div>\n<!-- /wp:group -->";

	$inner = '<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->' . "\n"
		. '<div class="wp-block-group alignwide">' . $left . "\n\n"
		. pumppress_sites_buttons( array( pumppress_sites_spanner_button( $call, pumppress_sites_spanner_phone_href(), 'navy' ) ), '0' )
		. "</div>\n<!-- /wp:group -->";

	return '<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"accent","textColor":"navy","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull has-navy-color has-accent-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">' . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Cover block with a Spanner image behind its content.
 *
 * @param string $file  File in images/.
 * @param string $alt   Alt text.
 * @param string $inner Inner blocks.
 * @param array  $args  Optional: class, min_height (px), overlay (palette slug), dim (0-100), gradient (CSS), position, align (full or '').
 * @return string
 */
function pumppress_sites_spanner_cover( $file, $alt, $inner, array $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'class'      => '',
			'min_height' => 0,
			'overlay'    => '',
			'dim'        => 0,
			'gradient'   => '',
			'position'   => '',
			'align'      => '',
		)
	);

	$url   = pumppress_sites_asset_url( 'spanner', 'images/' . $file );
	$attrs = array( '"url":' . wp_json_encode( $url, JSON_UNESCAPED_SLASHES ) );
	$attrs[] = '"alt":' . wp_json_encode( $alt );
	$attrs[] = '"dimRatio":' . (int) $args['dim'];
	if ( $args['overlay'] ) {
		$attrs[] = '"overlayColor":"' . $args['overlay'] . '"';
	}
	if ( $args['gradient'] ) {
		$attrs[] = '"customGradient":' . wp_json_encode( $args['gradient'], JSON_UNESCAPED_SLASHES );
	}
	if ( $args['min_height'] ) {
		$attrs[] = '"minHeight":' . (int) $args['min_height'];
	}
	if ( $args['position'] ) {
		$attrs[] = '"contentPosition":"' . $args['position'] . '"';
	}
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
	if ( $args['position'] ) {
		$classes[] = 'has-custom-content-position is-position-' . str_replace( ' ', '-', $args['position'] );
	}
	if ( $args['class'] ) {
		$classes[] = $args['class'];
	}

	// The editor writes no number for 50 and a multiple of ten for everything else.
	$dim_class = ( 50 === (int) $args['dim'] ? '' : 'has-background-dim-' . ( 10 * (int) round( (int) $args['dim'] / 10 ) ) . ' ' ) . 'has-background-dim';
	$image     = '<img class="wp-block-cover__image-background" alt="' . esc_attr( $alt ) . '" src="' . esc_url( $url ) . '" data-object-fit="cover"/>';
	$overlay   = $args['overlay'] ? ' has-' . $args['overlay'] . '-background-color' : '';

	if ( $args['gradient'] ) {
		// With a gradient the editor writes the image first, then the gradient layer.
		$layers = $image . '<span aria-hidden="true" class="wp-block-cover__background' . $overlay . ' ' . $dim_class . ' wp-block-cover__gradient-background has-background-gradient" style="background:' . esc_attr( $args['gradient'] ) . '"></span>';
	} else {
		$layers = '<span aria-hidden="true" class="wp-block-cover__background' . $overlay . ' ' . $dim_class . '"></span>' . $image;
	}

	return '<!-- wp:cover {' . implode( ',', $attrs ) . "} -->\n"
		. '<div class="' . implode( ' ', $classes ) . '"' . ( $args['min_height'] ? ' style="min-height:' . (int) $args['min_height'] . 'px"' : '' ) . '>' . $layers
		. '<div class="wp-block-cover__inner-container">' . $inner . "</div></div>\n<!-- /wp:cover -->";
}

/**
 * A details block (accordion row).
 *
 * @param string $summary Summary text.
 * @param string $inner   Inner blocks.
 * @param bool   $open    Open by default.
 * @param string $class   Extra class or ''.
 * @return string
 */
function pumppress_sites_spanner_details( $summary, $inner, $open = false, $class = '' ) {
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
 * Small label and value pairs with a yellow rule on top.
 *
 * @param array<int, array{0: string, 1: string}> $items Label and value pairs.
 * @param string                                  $min   Minimum column width.
 * @return string
 */
function pumppress_sites_spanner_facts( array $items, $min = '12rem' ) {
	$out = array();
	foreach ( $items as $item ) {
		$out[] = '<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|accent","style":"solid","width":"3px"}},"spacing":{"padding":{"top":"10px"},"blockGap":"4px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--accent);border-top-style:solid;border-top-width:3px;padding-top:10px">'
			. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px","textTransform":"uppercase","letterSpacing":"0.12em","fontWeight":"700"}},"textColor":"subtle"} -->' . "\n"
			. '<p class="has-subtle-color has-text-color" style="font-size:12px;font-weight:700;letter-spacing:0.12em;text-transform:uppercase">' . pumppress_sites_text( $item[0] ) . "</p>\n<!-- /wp:paragraph -->\n\n"
			. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"18px","fontWeight":"700"}}} -->' . "\n"
			. '<p style="font-size:18px;font-weight:700">' . pumppress_sites_text( $item[1] ) . "</p>\n<!-- /wp:paragraph -->"
			. "</div>\n<!-- /wp:group -->";
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 2, $min, '40', '14px' );
}

/**
 * Short notes with a yellow rule on the left.
 *
 * @param array<int, array{0: string, 1: string}> $items Title and text pairs.
 * @param string                                  $min   Minimum column width.
 * @return string
 */
function pumppress_sites_spanner_notes( array $items, $min = '15rem' ) {
	$out = array();
	foreach ( $items as $item ) {
		$out[] = '<!-- wp:group {"style":{"border":{"left":{"color":"var:preset|color|accent","style":"solid","width":"4px"}},"spacing":{"padding":{"left":"16px"},"blockGap":"3px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group" style="border-left-color:var(--wp--preset--color--accent);border-left-style:solid;border-left-width:4px;padding-left:16px">'
			. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px","textTransform":"uppercase","letterSpacing":"0.12em","fontWeight":"700"}},"textColor":"subtle"} -->' . "\n"
			. '<p class="has-subtle-color has-text-color" style="font-size:12px;font-weight:700;letter-spacing:0.12em;text-transform:uppercase">' . pumppress_sites_text( $item[0] ) . "</p>\n<!-- /wp:paragraph -->\n\n"
			. pumppress_sites_paragraph( $item[1], '', '' )
			. "</div>\n<!-- /wp:group -->";
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 1, $min, '40', '16px' );
}

/**
 * Areas covered by the 90 minute promise.
 *
 * @return array<int, array<string, mixed>>
 */
function pumppress_sites_spanner_areas() {
	return array(
		array(
			'name'     => __( 'Croydon', 'pumpmedya-sites' ),
			'codes'    => 'CR0, CR2',
			'mins'     => 25,
			'engineer' => __( 'Dan', 'pumpmedya-sites' ),
		),
		array(
			'name'     => __( 'Sutton', 'pumpmedya-sites' ),
			'codes'    => 'SM1, SM2',
			'mins'     => 40,
			'engineer' => __( 'Priya', 'pumpmedya-sites' ),
		),
		array(
			'name'     => __( 'Bromley', 'pumpmedya-sites' ),
			'codes'    => 'BR1, BR2',
			'mins'     => 55,
			'engineer' => __( 'Marek', 'pumpmedya-sites' ),
		),
		array(
			'name'     => __( 'Streatham', 'pumpmedya-sites' ),
			'codes'    => 'SW16',
			'mins'     => 35,
			'engineer' => __( 'Callum', 'pumpmedya-sites' ),
		),
		array(
			'name'     => __( 'Wallington', 'pumpmedya-sites' ),
			'codes'    => 'SM6',
			'mins'     => 45,
			'engineer' => __( 'Priya', 'pumpmedya-sites' ),
		),
		array(
			'name'     => __( 'Beckenham', 'pumpmedya-sites' ),
			'codes'    => 'BR3',
			'mins'     => 60,
			'engineer' => __( 'Marek', 'pumpmedya-sites' ),
		),
	);
}

/**
 * The dispatch board: a static version of the hero panel with the arrival
 * promise, the covered areas and the engineer on each patch.
 *
 * @return string
 */
function pumppress_sites_spanner_dispatch() {
	$chips = array();
	foreach ( pumppress_sites_spanner_areas() as $area ) {
		/* translators: 1: engineer first name, 2: minutes. */
		$eta = sprintf( __( '%1$s, %2$d min', 'pumpmedya-sites' ), $area['engineer'], $area['mins'] );

		$chips[] = '<!-- wp:group {"className":"spanner-chip","style":{"border":{"color":"var:preset|color|line","width":"1px","style":"solid","radius":"3px"},"spacing":{"padding":{"top":"10px","bottom":"10px","left":"12px","right":"12px"},"blockGap":"0"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group spanner-chip has-border-color" style="border-color:var(--wp--preset--color--line);border-style:solid;border-width:1px;border-radius:3px;padding-top:10px;padding-right:12px;padding-bottom:10px;padding-left:12px">'
			. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"15px","fontWeight":"700","lineHeight":"1.4"}}} -->' . "\n" . '<p style="font-size:15px;font-weight:700;line-height:1.4">' . pumppress_sites_text( $area['name'] ) . "</p>\n<!-- /wp:paragraph -->\n\n"
			. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px","letterSpacing":"0.04em","lineHeight":"1.5"}},"textColor":"subtle"} -->' . "\n" . '<p class="has-subtle-color has-text-color" style="font-size:12px;letter-spacing:0.04em;line-height:1.5">' . pumppress_sites_text( $area['codes'] ) . "</p>\n<!-- /wp:paragraph -->\n\n"
			. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px","fontWeight":"600","lineHeight":"1.5"}},"textColor":"ok"} -->' . "\n" . '<p class="has-ok-color has-text-color" style="font-size:12px;font-weight:600;line-height:1.5">' . pumppress_sites_text( $eta ) . "</p>\n<!-- /wp:paragraph -->"
			. "</div>\n<!-- /wp:group -->";
	}

	$top = '<!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->' . "\n"
		. '<div class="wp-block-group"><!-- wp:group {"className":"spanner-dot spanner-dot-live","layout":{"type":"default"}} -->' . "\n" . '<div class="wp-block-group spanner-dot spanner-dot-live"></div>' . "\n<!-- /wp:group -->\n\n"
		. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"13px","fontWeight":"700","letterSpacing":"0.06em","textTransform":"uppercase"}},"textColor":"muted"} -->' . "\n"
		. '<p class="has-muted-color has-text-color" style="font-size:13px;font-weight:700;letter-spacing:0.06em;text-transform:uppercase">' . pumppress_sites_text( __( 'Control room open', 'pumpmedya-sites' ) ) . "</p>\n<!-- /wp:paragraph --></div>\n<!-- /wp:group -->";

	$eta_box = '<!-- wp:group {"style":{"border":{"radius":"4px"},"spacing":{"padding":{"top":"16px","bottom":"16px","left":"18px","right":"18px"},"blockGap":"4px"}},"backgroundColor":"navy","textColor":"base","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group has-base-color has-navy-background-color has-text-color has-background" style="border-radius:4px;padding-top:16px;padding-right:18px;padding-bottom:16px;padding-left:18px">'
		. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"13px","letterSpacing":"0.06em","textTransform":"uppercase","lineHeight":"1.45"}},"textColor":"on-navy-soft"} -->' . "\n"
		. '<p class="has-on-navy-soft-color has-text-color" style="font-size:13px;letter-spacing:0.06em;line-height:1.45;text-transform:uppercase">' . pumppress_sites_text( __( 'Call now, an engineer is with you by', 'pumpmedya-sites' ) ) . "</p>\n<!-- /wp:paragraph -->\n\n"
		. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"clamp(2rem, 3.2vw, 2.875rem)","lineHeight":"1.05"}},"textColor":"accent","fontFamily":"display"} -->' . "\n"
		. '<p class="has-accent-color has-text-color has-display-font-family" style="font-size:clamp(2rem, 3.2vw, 2.875rem);line-height:1.05">' . pumppress_sites_text( __( 'within 90 minutes', 'pumpmedya-sites' ) ) . "</p>\n<!-- /wp:paragraph -->\n\n"
		. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"13px","lineHeight":"1.45"}},"textColor":"on-navy"} -->' . "\n"
		. '<p class="has-on-navy-color has-text-color" style="font-size:13px;line-height:1.45">' . pumppress_sites_text( __( 'Daytime rate, £89 call-out. You are told the figure before we set off.', 'pumpmedya-sites' ) ) . "</p>\n<!-- /wp:paragraph -->"
		. "</div>\n<!-- /wp:group -->";

	/* translators: %s: phone number. */
	$call = sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_spanner_phone() );

	$inner = pumppress_sites_join(
		array(
			$top,
			$eta_box,
			pumppress_sites_grid( implode( "\n\n", $chips ), 2, '9rem', '', '8px' ),
			'<!-- wp:buttons -->' . "\n" . '<div class="wp-block-buttons"><!-- wp:button {"style":{"dimensions":{"width":"100%"},"spacing":{"padding":{"top":"19px","bottom":"19px"}}},"fontSize":"large"} -->' . "\n"
				. '<div class="wp-block-button"><a class="wp-block-button__link has-large-font-size has-custom-font-size wp-element-button" href="' . esc_url( pumppress_sites_spanner_phone_href() ) . '" style="padding-top:19px;padding-bottom:19px">' . pumppress_sites_text( $call ) . "</a></div>\n<!-- /wp:button --></div>\n<!-- /wp:buttons -->",
			pumppress_sites_paragraph( pumppress_sites_text( __( 'Demo data. On a live site this board reads your booking diary.', 'pumpmedya-sites' ) ), 'subtle', 'x-small' ),
		)
	);

	return '<!-- wp:group {"className":"spanner-dispatch","style":{"border":{"top":{"color":"var:preset|color|accent","style":"solid","width":"6px"},"radius":"6px"},"spacing":{"padding":{"top":"22px","bottom":"22px","left":"22px","right":"22px"},"blockGap":"16px"},"shadow":"0 24px 60px #00000059"},"backgroundColor":"base","textColor":"contrast","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group spanner-dispatch has-contrast-color has-base-background-color has-text-color has-background" style="border-top-color:var(--wp--preset--color--accent);border-top-style:solid;border-top-width:6px;border-radius:6px;padding-top:22px;padding-right:22px;padding-bottom:22px;padding-left:22px;box-shadow:0 24px 60px #00000059">'
		. $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Strip of covered postcodes under the hero.
 *
 * @return string
 */
function pumppress_sites_spanner_codes_strip() {
	$out = array();
	foreach ( pumppress_sites_spanner_areas() as $area ) {
		$out[] = '<!-- wp:paragraph {"style":{"typography":{"fontSize":"14px","fontWeight":"600","letterSpacing":"0.14em","textTransform":"uppercase"}},"textColor":"on-navy-soft"} -->' . "\n"
			. '<p class="has-on-navy-soft-color has-text-color" style="font-size:14px;font-weight:600;letter-spacing:0.14em;text-transform:uppercase"><mark style="background-color:transparent" class="has-inline-color has-accent-color">' . pumppress_sites_text( $area['codes'] ) . '</mark> ' . pumppress_sites_text( $area['name'] ) . "</p>\n<!-- /wp:paragraph -->";
	}

	return '<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"16px","bottom":"16px"}}},"backgroundColor":"navy","textColor":"base","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull has-base-color has-navy-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:16px;padding-bottom:16px"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"12px 34px"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->' . "\n"
		. '<div class="wp-block-group alignwide">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group --></div>\n<!-- /wp:group -->";
}

/**
 * The fault picker: one row per symptom, open to see the likely cause, the
 * time on site and the price.
 *
 * @return string
 */
function pumppress_sites_spanner_faults() {
	$faults = array(
		array(
			__( 'No heating', 'pumpmedya-sites' ),
			__( 'Usually a seized diverter valve, a failed pump or a thermostat that has lost its pairing.', 'pumpmedya-sites' ),
			__( 'Diagnostic and repair on the same visit in about 8 out of 10 cases.', 'pumpmedya-sites' ),
			__( '60 to 90 minutes on site', 'pumpmedya-sites' ),
			__( '£89 call-out, parts from £110', 'pumpmedya-sites' ),
		),
		array(
			__( 'No hot water but heating works', 'pumpmedya-sites' ),
			__( 'On a combi that points at the plate heat exchanger or the diverter. On a cylinder it is usually the immersion or the motorised valve.', 'pumpmedya-sites' ),
			__( 'We carry exchangers and valves for the common boilers on the van.', 'pumpmedya-sites' ),
			__( '60 to 120 minutes on site', 'pumpmedya-sites' ),
			__( '£89 call-out, parts from £140', 'pumpmedya-sites' ),
		),
		array(
			__( 'Water leaking now', 'pumpmedya-sites' ),
			__( 'Burst pipe, failed compression joint, or a cylinder or radiator valve that has given up.', 'pumpmedya-sites' ),
			__( 'We isolate first, make safe, then price the permanent repair before doing it.', 'pumpmedya-sites' ),
			__( 'Engineer on the way, 90 minutes or the call-out is free', 'pumpmedya-sites' ),
			__( '£89 call-out, first hour included', 'pumpmedya-sites' ),
		),
		array(
			__( 'Pressure keeps dropping', 'pumpmedya-sites' ),
			__( 'A tired expansion vessel, a weeping pressure relief valve, or a leak under a floor.', 'pumpmedya-sites' ),
			__( 'Vessel recharge on the visit, or a thermal survey if we suspect a buried leak.', 'pumpmedya-sites' ),
			__( '45 to 90 minutes on site', 'pumpmedya-sites' ),
			__( '£89 call-out, vessel replacement from £185', 'pumpmedya-sites' ),
		),
		array(
			__( 'Boiler showing an error code', 'pumpmedya-sites' ),
			__( 'Ignition lockout, fan fault and low flow are the three we see most on Worcester, Vaillant and Ideal.', 'pumpmedya-sites' ),
			__( 'Tell us the code on the phone and we bring the part with us.', 'pumpmedya-sites' ),
			__( '45 to 90 minutes on site', 'pumpmedya-sites' ),
			__( '£89 call-out, parts from £95', 'pumpmedya-sites' ),
		),
		array(
			__( 'Radiators cold at the bottom', 'pumpmedya-sites' ),
			__( 'Sludge in the system. Bleeding will not shift it and the boiler is working harder than it should.', 'pumpmedya-sites' ),
			__( 'Power flush with a magnetic filter fitted and the system dosed.', 'pumpmedya-sites' ),
			__( 'Half a day', 'pumpmedya-sites' ),
			__( 'from £445 for up to 10 radiators', 'pumpmedya-sites' ),
		),
	);

	$out = array();
	foreach ( $faults as $index => $fault ) {
		$inner = pumppress_sites_join(
			array(
				pumppress_sites_paragraph( pumppress_sites_text( $fault[1] ), 'contrast', 'medium' ),
				pumppress_sites_paragraph( pumppress_sites_text( $fault[2] ), 'muted', 'medium' ),
				pumppress_sites_spanner_facts(
					array(
						array( __( 'Time on site', 'pumpmedya-sites' ), $fault[3] ),
						array( __( 'What it costs', 'pumpmedya-sites' ), $fault[4] ),
					),
					'14rem'
				),
				pumppress_sites_buttons( array( pumppress_sites_spanner_button( __( 'Call about this now', 'pumpmedya-sites' ), pumppress_sites_spanner_phone_href(), 'navy' ) ), '40' ),
			)
		);
		$out[] = pumppress_sites_spanner_details( $fault[0], $inner, 0 === $index, 'spanner-fault' );
	}

	return '<!-- wp:group {"className":"spanner-faults","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":"0"}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group spanner-faults" style="margin-top:var(--wp--preset--spacing--50)">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * Fixed call-out prices as a table.
 *
 * @param string $caption Text under the table.
 * @return string
 */
function pumppress_sites_spanner_price_table( $caption ) {
	$rows = array(
		array( __( 'Standard call-out, first hour', 'pumpmedya-sites' ), __( '£89', 'pumpmedya-sites' ), __( '£129', 'pumpmedya-sites' ), __( 'Parts extra, quoted before we fit them', 'pumpmedya-sites' ) ),
		array( __( 'Each additional half hour', 'pumpmedya-sites' ), __( '£38', 'pumpmedya-sites' ), __( '£54', 'pumpmedya-sites' ), __( 'Charged in half hours, never rounded up to the hour', 'pumpmedya-sites' ) ),
		array( __( 'Boiler fault diagnostic', 'pumpmedya-sites' ), __( '£89', 'pumpmedya-sites' ), __( '£129', 'pumpmedya-sites' ), __( 'Refunded in full if we carry out the repair the same visit', 'pumpmedya-sites' ) ),
		array( __( 'Annual boiler service', 'pumpmedya-sites' ), __( '£79', 'pumpmedya-sites' ), __( 'n/a', 'pumpmedya-sites' ), __( 'Includes gas safety check and a written report', 'pumpmedya-sites' ) ),
		array( __( 'Landlord gas safety record (CP12)', 'pumpmedya-sites' ), __( '£69', 'pumpmedya-sites' ), __( 'n/a', 'pumpmedya-sites' ), __( '£109 with a service, up to three appliances', 'pumpmedya-sites' ) ),
		array( __( 'Power flush, up to 10 radiators', 'pumpmedya-sites' ), __( '£445', 'pumpmedya-sites' ), __( 'n/a', 'pumpmedya-sites' ), __( 'Magnetic filter fitted and inhibitor dosed', 'pumpmedya-sites' ) ),
		array( __( 'Combi boiler swap, like for like', 'pumpmedya-sites' ), __( 'from £1,890', 'pumpmedya-sites' ), __( 'n/a', 'pumpmedya-sites' ), __( 'Fitted in a day, 10-year manufacturer warranty', 'pumpmedya-sites' ) ),
	);

	$body = '';
	foreach ( $rows as $row ) {
		$body .= '<tr><td>' . pumppress_sites_text( $row[0] ) . '</td><td>' . pumppress_sites_text( $row[1] ) . '</td><td>' . pumppress_sites_text( $row[2] ) . '</td><td>' . pumppress_sites_text( $row[3] ) . '</td></tr>';
	}

	return '<!-- wp:table {"className":"spanner-prices"} -->' . "\n"
		. '<figure class="wp-block-table spanner-prices"><table><thead><tr><th>' . pumppress_sites_text( __( 'Job', 'pumpmedya-sites' ) ) . '</th><th>' . pumppress_sites_text( __( 'Weekday 07:00 to 18:00', 'pumpmedya-sites' ) ) . '</th><th>' . pumppress_sites_text( __( 'Evening, night and Sunday', 'pumpmedya-sites' ) ) . '</th><th>' . pumppress_sites_text( __( 'What is included', 'pumpmedya-sites' ) ) . '</th></tr></thead>'
		. '<tbody>' . $body . '</tbody></table>'
		. '<figcaption class="wp-element-caption">' . pumppress_sites_text( $caption ) . '</figcaption></figure>'
		. "\n<!-- /wp:table -->";
}

/**
 * Services.
 *
 * @return array<int, array<string, string>>
 */
function pumppress_sites_spanner_services() {
	return array(
		array(
			'slug'  => 'emergency',
			'title' => __( '24-hour emergency call-outs', 'pumpmedya-sites' ),
			'blurb' => __( 'Leaks, no heat, no hot water, gas smells. One number, answered by an engineer rather than a call centre, every hour of the year.', 'pumpmedya-sites' ),
			'from'  => __( 'from £89', 'pumpmedya-sites' ),
			'speed' => __( '90 minute promise', 'pumpmedya-sites' ),
			'img'   => 'emergency.svg',
		),
		array(
			'slug'  => 'boiler-repair',
			'title' => __( 'Boiler repair and servicing', 'pumpmedya-sites' ),
			'blurb' => __( 'Diagnostic, repair and annual service on Worcester Bosch, Vaillant, Ideal, Baxi and Glow-worm. Common parts carried on every van.', 'pumpmedya-sites' ),
			'from'  => __( 'from £79', 'pumpmedya-sites' ),
			'speed' => __( 'same day', 'pumpmedya-sites' ),
			'img'   => 'boiler-repair.svg',
		),
		array(
			'slug'  => 'boiler-installation',
			'title' => __( 'Boiler installation', 'pumpmedya-sites' ),
			'blurb' => __( 'Like for like swaps fitted in a day, system conversions in two. Fixed price after a survey, 10-year manufacturer warranty registered for you.', 'pumpmedya-sites' ),
			'from'  => __( 'from £1,890', 'pumpmedya-sites' ),
			'speed' => __( '1 to 2 days', 'pumpmedya-sites' ),
			'img'   => 'boiler-installation.svg',
		),
		array(
			'slug'  => 'plumbing',
			'title' => __( 'General plumbing', 'pumpmedya-sites' ),
			'blurb' => __( 'Taps, toilets, stopcocks, outside taps, burst pipes and pipework moves. Small jobs are welcome and priced by the half hour.', 'pumpmedya-sites' ),
			'from'  => __( 'from £89', 'pumpmedya-sites' ),
			'speed' => __( 'same or next day', 'pumpmedya-sites' ),
			'img'   => 'plumbing.svg',
		),
		array(
			'slug'  => 'bathrooms',
			'title' => __( 'Bathrooms and wet rooms', 'pumpmedya-sites' ),
			'blurb' => __( 'First fix to final seal, including tanking, thermostatic showers and level access. One team, one dated schedule.', 'pumpmedya-sites' ),
			'from'  => __( 'from £4,400', 'pumpmedya-sites' ),
			'speed' => __( '6 to 9 days', 'pumpmedya-sites' ),
			'img'   => 'bathrooms.svg',
		),
		array(
			'slug'  => 'landlords',
			'title' => __( 'Landlord certificates', 'pumpmedya-sites' ),
			'blurb' => __( 'CP12 gas safety records, EICR arranged, annual service reminders and direct access to tenants so you are not the middle man.', 'pumpmedya-sites' ),
			'from'  => __( 'from £69', 'pumpmedya-sites' ),
			'speed' => __( 'booked within 48 hours', 'pumpmedya-sites' ),
			'img'   => 'landlords.svg',
		),
	);
}

/**
 * Service cards: picture, title, short text, price and speed.
 *
 * @return string
 */
function pumppress_sites_spanner_service_cards() {
	$out = array();
	foreach ( pumppress_sites_spanner_services() as $service ) {
		$meta = '<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"12px"},"blockGap":"12px"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->' . "\n"
			. '<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;padding-top:12px">'
			. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"20px","lineHeight":"1.2"}},"textColor":"navy","fontFamily":"display"} -->' . "\n"
			. '<p class="has-navy-color has-text-color has-display-font-family" style="font-size:20px;line-height:1.2">' . pumppress_sites_text( $service['from'] ) . "</p>\n<!-- /wp:paragraph -->\n\n"
			. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"13px","letterSpacing":"0.06em","textTransform":"uppercase"}},"textColor":"subtle"} -->' . "\n"
			. '<p class="has-subtle-color has-text-color" style="font-size:13px;letter-spacing:0.06em;text-transform:uppercase">' . pumppress_sites_text( $service['speed'] ) . "</p>\n<!-- /wp:paragraph -->"
			. "</div>\n<!-- /wp:group -->";

		$body = '<!-- wp:group {"style":{"spacing":{"padding":{"top":"20px","bottom":"22px","left":"22px","right":"22px"},"blockGap":"10px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group" style="padding-top:20px;padding-right:22px;padding-bottom:22px;padding-left:22px">'
			. '<!-- wp:heading {"level":3} -->' . "\n" . '<h3 class="wp-block-heading"><a href="' . esc_url( pumppress_sites_spanner_url( 'services' ) . '#' . $service['slug'] ) . '">' . pumppress_sites_text( $service['title'] ) . "</a></h3>\n<!-- /wp:heading -->\n\n"
			. pumppress_sites_paragraph( pumppress_sites_text( $service['blurb'] ) ) . "\n\n"
			. $meta
			. "</div>\n<!-- /wp:group -->";

		$out[] = '<!-- wp:group {"className":"spanner-card","style":{"border":{"color":"var:preset|color|line","width":"1px","style":"solid","radius":"4px"},"spacing":{"blockGap":"0"}},"backgroundColor":"base","layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group spanner-card has-border-color has-base-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:solid;border-width:1px;border-radius:4px">'
			. pumppress_sites_spanner_image( $service['img'], $service['title'], '16/10' ) . "\n\n" . $body
			. "</div>\n<!-- /wp:group -->";
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '18rem', '50', '20px' );
}

/**
 * Boiler makes the vans carry parts for.
 *
 * @return string
 */
function pumppress_sites_spanner_brands() {
	$out = array();
	foreach ( array( 'Worcester Bosch', 'Vaillant', 'Ideal', 'Baxi', 'Glow-worm', 'Viessmann', 'Alpha', 'Potterton' ) as $brand ) {
		$out[] = '<!-- wp:group {"style":{"border":{"color":"var:preset|color|line","width":"2px","style":"solid","radius":"100px"},"spacing":{"padding":{"top":"8px","bottom":"8px","left":"18px","right":"18px"}}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group has-border-color" style="border-color:var(--wp--preset--color--line);border-style:solid;border-width:2px;border-radius:100px;padding-top:8px;padding-right:18px;padding-bottom:8px;padding-left:18px">'
			. '<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}},"textColor":"muted","fontSize":"small"} -->' . "\n" . '<p class="has-muted-color has-text-color has-small-font-size" style="font-weight:700">' . pumppress_sites_text( $brand ) . "</p>\n<!-- /wp:paragraph -->"
			. "</div>\n<!-- /wp:group -->";
	}

	return '<!-- wp:group {"style":{"spacing":{"blockGap":"10px","margin":{"top":"var:preset|spacing|40"}}},"layout":{"type":"flex","flexWrap":"wrap"}} -->' . "\n"
		. '<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--40)">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * The four steps of a call-out.
 *
 * @return string
 */
function pumppress_sites_spanner_steps() {
	$steps = array(
		array( __( 'You call, an engineer answers', 'pumpmedya-sites' ), __( 'Not a call centre. Tell us the symptom or the error code and we will tell you if it is something you can safely reset yourself.', 'pumpmedya-sites' ) ),
		array( __( 'We give you an arrival window', 'pumpmedya-sites' ), __( 'A 90 minute window for emergencies, a two hour window for booked work. If we are running late you get a text before the window closes.', 'pumpmedya-sites' ) ),
		array( __( 'Price agreed before any work', 'pumpmedya-sites' ), __( 'The call-out is fixed. Parts are quoted and shown to you on the van before they go in.', 'pumpmedya-sites' ) ),
		array( __( 'Signed off and left tidy', 'pumpmedya-sites' ), __( 'Photos of the work, the parts you paid for handed over, and the certificate emailed the same day.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $steps as $index => $step ) {
		$number = '<!-- wp:group {"className":"spanner-step-number","style":{"border":{"radius":"999px"}},"backgroundColor":"accent","textColor":"navy","layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group spanner-step-number has-navy-color has-accent-background-color has-text-color has-background" style="border-radius:999px">'
			. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"18px","lineHeight":"1"}},"fontFamily":"display"} -->' . "\n" . '<p class="has-display-font-family" style="font-size:18px;line-height:1">' . pumppress_sites_text( (string) ( $index + 1 ) ) . "</p>\n<!-- /wp:paragraph -->"
			. "</div>\n<!-- /wp:group -->";

		$out[] = '<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|navy","style":"solid","width":"4px"}},"spacing":{"padding":{"top":"var:preset|spacing|30"},"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"left"}} -->' . "\n"
			. '<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--navy);border-top-style:solid;border-top-width:4px;padding-top:var(--wp--preset--spacing--30)">'
			. pumppress_sites_join(
				array(
					$number,
					pumppress_sites_heading( $step[0], 3 ),
					pumppress_sites_paragraph( pumppress_sites_text( $step[1] ) ),
				)
			)
			. "</div>\n<!-- /wp:group -->";
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 4, '14rem', '50', 'var:preset|spacing|40' );
}

/**
 * Recent call-outs.
 *
 * @return array<int, array<string, string>>
 */
function pumppress_sites_spanner_jobs() {
	return array(
		array(
			'title' => __( 'Burst feed pipe under a kitchen floor', 'pumpmedya-sites' ),
			'where' => __( 'South Croydon CR2', 'pumpmedya-sites' ),
			'tag'   => __( 'Emergency', 'pumpmedya-sites' ),
			'time'  => __( 'On site in 41 minutes', 'pumpmedya-sites' ),
			'img'   => 'emergency.svg',
		),
		array(
			'title' => __( 'Combi swap, Worcester 4000 25kW', 'pumpmedya-sites' ),
			'where' => __( 'Sutton SM1', 'pumpmedya-sites' ),
			'tag'   => __( 'Installation', 'pumpmedya-sites' ),
			'time'  => __( 'Fitted in one day', 'pumpmedya-sites' ),
			'img'   => 'boiler-installation.svg',
		),
		array(
			'title' => __( 'No hot water, plate heat exchanger replaced', 'pumpmedya-sites' ),
			'where' => __( 'Streatham SW16', 'pumpmedya-sites' ),
			'tag'   => __( 'Repair', 'pumpmedya-sites' ),
			'time'  => __( 'Fixed in 70 minutes', 'pumpmedya-sites' ),
			'img'   => 'boiler-repair.svg',
		),
		array(
			'title' => __( 'Power flush, 11 radiators and a filter', 'pumpmedya-sites' ),
			'where' => __( 'Beckenham BR3', 'pumpmedya-sites' ),
			'tag'   => __( 'Heating', 'pumpmedya-sites' ),
			'time'  => __( 'Half a day', 'pumpmedya-sites' ),
			'img'   => 'power-flush.svg',
		),
		array(
			'title' => __( 'Wet room, level access and thermostatic shower', 'pumpmedya-sites' ),
			'where' => __( 'Wallington SM6', 'pumpmedya-sites' ),
			'tag'   => __( 'Bathroom', 'pumpmedya-sites' ),
			'time'  => __( '8 days', 'pumpmedya-sites' ),
			'img'   => 'bathrooms.svg',
		),
		array(
			'title' => __( 'Cylinder and unvented controls replaced', 'pumpmedya-sites' ),
			'where' => __( 'Bromley BR1', 'pumpmedya-sites' ),
			'tag'   => __( 'Hot water', 'pumpmedya-sites' ),
			'time'  => __( 'Same day', 'pumpmedya-sites' ),
			'img'   => 'cylinder.svg',
		),
		array(
			'title' => __( 'Frozen condensate, seven flats in one block', 'pumpmedya-sites' ),
			'where' => __( 'Croydon CR0', 'pumpmedya-sites' ),
			'tag'   => __( 'Emergency', 'pumpmedya-sites' ),
			'time'  => __( 'All seven the same morning', 'pumpmedya-sites' ),
			'img'   => 'condensate.svg',
		),
		array(
			'title' => __( 'Landlord CP12 round, portfolio of nine', 'pumpmedya-sites' ),
			'where' => __( 'Purley CR8', 'pumpmedya-sites' ),
			'tag'   => __( 'Landlord', 'pumpmedya-sites' ),
			'time'  => __( 'Booked and cleared in 48 hours', 'pumpmedya-sites' ),
			'img'   => 'cp12.svg',
		),
	);
}

/**
 * Call-out cards: a picture with the tag on top and the job at the bottom.
 *
 * @param int $count Number of jobs from the top.
 * @return string
 */
function pumppress_sites_spanner_job_cards( $count = 8 ) {
	$out = array();
	foreach ( array_slice( pumppress_sites_spanner_jobs(), 0, $count ) as $job ) {
		$tag = '<!-- wp:group {"style":{"border":{"radius":"2px"},"spacing":{"padding":{"top":"6px","bottom":"6px","left":"10px","right":"10px"}}},"backgroundColor":"accent","textColor":"navy","layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group has-navy-color has-accent-background-color has-text-color has-background" style="border-radius:2px;padding-top:6px;padding-right:10px;padding-bottom:6px;padding-left:10px">'
			. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px","textTransform":"uppercase","letterSpacing":"0.08em","fontWeight":"700","lineHeight":"1.3"}}} -->' . "\n"
			. '<p style="font-size:12px;font-weight:700;letter-spacing:0.08em;line-height:1.3;text-transform:uppercase">' . pumppress_sites_text( $job['tag'] ) . "</p>\n<!-- /wp:paragraph -->"
			. "</div>\n<!-- /wp:group -->";

		$caption = '<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group"><!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"18px","lineHeight":"1.15"}},"textColor":"base"} -->' . "\n"
			. '<h3 class="wp-block-heading has-base-color has-text-color" style="font-size:18px;line-height:1.15">' . pumppress_sites_text( $job['title'] ) . "</h3>\n<!-- /wp:heading -->\n\n"
			. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"13px","lineHeight":"1.4"}},"textColor":"on-navy-soft"} -->' . "\n"
			. '<p class="has-on-navy-soft-color has-text-color" style="font-size:13px;line-height:1.4">' . pumppress_sites_text( $job['where'] ) . "</p>\n<!-- /wp:paragraph -->\n\n"
			. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"13px","fontWeight":"700","lineHeight":"1.4"}},"textColor":"accent"} -->' . "\n"
			. '<p class="has-accent-color has-text-color" style="font-size:13px;font-weight:700;line-height:1.4">' . pumppress_sites_text( $job['time'] ) . "</p>\n<!-- /wp:paragraph --></div>\n<!-- /wp:group -->";

		$out[] = pumppress_sites_spanner_cover(
			$job['img'],
			$job['title'],
			$tag . "\n\n" . $caption,
			array(
				'class'    => 'spanner-job',
				'dim'      => 100,
				'gradient' => 'linear-gradient(180deg,rgba(13,27,61,0) 0%,rgba(13,27,61,0.92) 100%)',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 4, '14rem', '50', '16px' );
}

/**
 * Customer reviews.
 *
 * @return string
 */
function pumppress_sites_spanner_reviews() {
	$reviews = array(
		array( __( 'Rang at ten past six on a Sunday with water coming through the ceiling. Dan was here at seven, had it isolated by quarter past and came back Monday to do it properly.', 'pumpmedya-sites' ), __( 'Helen R., Sanderstead', 'pumpmedya-sites' ) ),
		array( __( 'Quoted £89 on the phone, charged £89. The old firm used to add a bit on for the evening without telling me first.', 'pumpmedya-sites' ), __( 'Tunde A., Norbury', 'pumpmedya-sites' ) ),
		array( __( 'Boiler swap done in a day, warranty registered for me, and they took the old one away. The engineer even labelled the isolation valves.', 'pumpmedya-sites' ), __( 'Marcus D., Sutton', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $reviews as $review ) {
		$out[] = '<!-- wp:group {"style":{"border":{"radius":"4px"},"spacing":{"padding":{"top":"26px","bottom":"26px","left":"26px","right":"26px"},"blockGap":"14px"}},"backgroundColor":"surface","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->' . "\n"
			. '<div class="wp-block-group has-surface-background-color has-background" style="border-radius:4px;padding-top:26px;padding-right:26px;padding-bottom:26px;padding-left:26px">'
			. '<!-- wp:paragraph {"style":{"typography":{"letterSpacing":"3px"}},"textColor":"accent-deep"} -->' . "\n" . '<p class="has-accent-deep-color has-text-color" style="letter-spacing:3px">★★★★★</p>' . "\n<!-- /wp:paragraph -->\n\n"
			. pumppress_sites_paragraph( pumppress_sites_text( $review[0] ), '', '' ) . "\n\n"
			. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"13px","textTransform":"uppercase","letterSpacing":"0.06em","fontWeight":"700"}},"textColor":"subtle"} -->' . "\n" . '<p class="has-subtle-color has-text-color" style="font-size:13px;font-weight:700;letter-spacing:0.06em;text-transform:uppercase">' . pumppress_sites_text( $review[1] ) . "</p>\n<!-- /wp:paragraph -->"
			. "</div>\n<!-- /wp:group -->";
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '16rem', '50', '20px' );
}

/**
 * Registration badges.
 *
 * @param bool $liability Add the public liability badge (about page).
 * @return string
 */
function pumppress_sites_spanner_trust( $liability = false ) {
	$badges = array(
		/* translators: %s: Gas Safe registration number. */
		sprintf( __( 'Gas Safe %s', 'pumpmedya-sites' ), pumppress_sites_spanner_gas_safe() ),
		__( 'OFTEC C105 and C126', 'pumpmedya-sites' ),
		__( 'WaterSafe approved', 'pumpmedya-sites' ),
		__( 'CIPHE member', 'pumpmedya-sites' ),
		__( 'Which? Trusted Trader', 'pumpmedya-sites' ),
	);
	if ( $liability ) {
		$badges[] = __( '£5m public liability', 'pumpmedya-sites' );
	}

	$out = array();
	foreach ( $badges as $badge ) {
		$out[] = '<!-- wp:group {"style":{"border":{"radius":"3px"},"spacing":{"padding":{"top":"10px","bottom":"10px","left":"16px","right":"16px"}}},"backgroundColor":"navy","textColor":"base","layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group has-base-color has-navy-background-color has-text-color has-background" style="border-radius:3px;padding-top:10px;padding-right:16px;padding-bottom:10px;padding-left:16px">'
			. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"13px","fontWeight":"700","letterSpacing":"0.06em","textTransform":"uppercase","lineHeight":"1.3"}}} -->' . "\n" . '<p style="font-size:13px;font-weight:700;letter-spacing:0.06em;line-height:1.3;text-transform:uppercase">' . pumppress_sites_text( $badge ) . "</p>\n<!-- /wp:paragraph -->"
			. "</div>\n<!-- /wp:group -->";
	}

	return '<!-- wp:group {"style":{"spacing":{"blockGap":"10px","margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"flex","flexWrap":"wrap"}} -->' . "\n"
		. '<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--50)">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * Frequently asked questions as an accordion.
 *
 * @return string
 */
function pumppress_sites_spanner_faqs() {
	$faqs = array(
		array( __( 'What does the 90 minute promise actually mean?', 'pumpmedya-sites' ), __( 'For an emergency inside our covered postcodes, an engineer is at your door within 90 minutes of you calling, or we waive the call-out charge. You still pay for parts and any time past the first hour.', 'pumpmedya-sites' ) ),
		array( __( 'Do you charge more at night?', 'pumpmedya-sites' ), __( 'Between 18:00 and 07:00 and on Sundays the call-out is £129 rather than £89. You are told the figure on the phone before we set off, and it never changes afterwards.', 'pumpmedya-sites' ) ),
		array( __( 'Will you work on my boiler if you did not fit it?', 'pumpmedya-sites' ), __( 'Yes. We service and repair every domestic gas boiler sold in the UK in the last twenty years, and we carry the common parts for Worcester, Vaillant, Ideal, Baxi and Glow-worm.', 'pumpmedya-sites' ) ),
		array( __( 'Can you replace a boiler in a flat with a shared flue?', 'pumpmedya-sites' ), __( 'Usually yes, but a shared or concealed flue needs an inspection hatch or a camera survey first. We will tell you which on the survey visit and what it adds.', 'pumpmedya-sites' ) ),
		array(
			__( 'Are you registered?', 'pumpmedya-sites' ),
			/* translators: %s: Gas Safe registration number. */
			sprintf( __( 'Gas Safe %s, OFTEC for oil, WaterSafe for water regulations work, and every engineer carries their card. Ask to see it at the door.', 'pumpmedya-sites' ), pumppress_sites_spanner_gas_safe() ),
		),
		array( __( 'Do you take on landlord portfolios?', 'pumpmedya-sites' ), __( 'Yes. We hold a reminder diary for your CP12 renewals, contact the tenants directly to arrange access, and email you the certificate the same day.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $faqs as $index => $faq ) {
		$out[] = pumppress_sites_spanner_details( $faq[0], pumppress_sites_paragraph( pumppress_sites_text( $faq[1] ), 'muted', '' ), 0 === $index, 'spanner-faq' );
	}

	return '<!-- wp:group {"className":"spanner-faqs","style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"blockGap":"0","margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group spanner-faqs" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--50)">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * The team: initials cards, name, role and a line about each engineer.
 *
 * @return string
 */
function pumppress_sites_spanner_team() {
	$team = array(
		array( __( 'Dan Radley', 'pumpmedya-sites' ), __( 'Founder and lead engineer', 'pumpmedya-sites' ), __( 'Gas Safe since 2001. Covers CR and SM on the emergency rota.', 'pumpmedya-sites' ), 'team-dan.svg' ),
		array( __( 'Priya Chandra', 'pumpmedya-sites' ), __( 'Heating engineer', 'pumpmedya-sites' ), __( 'Unvented cylinders and system conversions. OFTEC registered for oil.', 'pumpmedya-sites' ), 'team-priya.svg' ),
		array( __( 'Marek Zielinski', 'pumpmedya-sites' ), __( 'Emergency engineer', 'pumpmedya-sites' ), __( 'Nights and weekends across BR and SE. Nine years on the tools.', 'pumpmedya-sites' ), 'team-marek.svg' ),
		array( __( 'Callum Frost', 'pumpmedya-sites' ), __( 'Plumber', 'pumpmedya-sites' ), __( 'Bathrooms, wet rooms and the small jobs everyone else keeps postponing.', 'pumpmedya-sites' ), 'team-callum.svg' ),
	);

	$out = array();
	foreach ( $team as $member ) {
		$out[] = '<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group">'
			. pumppress_sites_join(
				array(
					pumppress_sites_spanner_image( $member[3], $member[0], '1/1', '4px' ),
					'<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"19px"},"spacing":{"margin":{"top":"var:preset|spacing|20"}}}} -->' . "\n" . '<h3 class="wp-block-heading" style="margin-top:var(--wp--preset--spacing--20);font-size:19px">' . pumppress_sites_text( $member[0] ) . "</h3>\n<!-- /wp:heading -->",
					'<!-- wp:paragraph {"style":{"typography":{"fontSize":"13px","fontWeight":"700","letterSpacing":"0.06em","textTransform":"uppercase"}},"textColor":"accent-deep"} -->' . "\n" . '<p class="has-accent-deep-color has-text-color" style="font-size:13px;font-weight:700;letter-spacing:0.06em;text-transform:uppercase">' . pumppress_sites_text( $member[1] ) . "</p>\n<!-- /wp:paragraph -->",
					pumppress_sites_paragraph( pumppress_sites_text( $member[2] ) ),
				)
			)
			. "</div>\n<!-- /wp:group -->";
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 4, '14rem', '50', 'var:preset|spacing|40' );
}

/**
 * Three figures in a row.
 *
 * @param array<int, array{0: string, 1: string}> $stats Number and caption pairs.
 * @return string
 */
function pumppress_sites_spanner_stats( array $stats ) {
	$out = array();
	foreach ( $stats as $stat ) {
		$out[] = '<!-- wp:group {"style":{"border":{"left":{"color":"var:preset|color|accent","style":"solid","width":"4px"}},"spacing":{"padding":{"left":"14px"},"blockGap":"6px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group" style="border-left-color:var(--wp--preset--color--accent);border-left-style:solid;border-left-width:4px;padding-left:14px">'
			. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"38px","lineHeight":"1"}},"textColor":"navy","fontFamily":"display"} -->' . "\n" . '<p class="has-navy-color has-text-color has-display-font-family" style="font-size:38px;line-height:1">' . pumppress_sites_text( $stat[0] ) . "</p>\n<!-- /wp:paragraph -->\n\n"
			. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"14px","lineHeight":"1.45"}},"textColor":"muted"} -->' . "\n" . '<p class="has-muted-color has-text-color" style="font-size:14px;line-height:1.45">' . pumppress_sites_text( $stat[1] ) . "</p>\n<!-- /wp:paragraph -->"
			. "</div>\n<!-- /wp:group -->";
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '9rem', '50', '18px' );
}

/**
 * Coverage cards: one per area with the engineer and the typical response.
 *
 * @return string
 */
function pumppress_sites_spanner_area_cards() {
	$out = array();
	foreach ( pumppress_sites_spanner_areas() as $area ) {
		/* translators: 1: postcodes, 2: engineer first name, 3: minutes. */
		$text = sprintf( __( '%1$s. Covered by %2$s, who is typically %3$d minutes away when on shift.', 'pumpmedya-sites' ), $area['codes'], $area['engineer'], $area['mins'] );
		/* translators: %d: minutes. */
		$mins = sprintf( __( '%d min', 'pumpmedya-sites' ), $area['mins'] );

		$meta = '<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"12px"},"blockGap":"12px"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->' . "\n"
			. '<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;padding-top:12px">'
			. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"20px","lineHeight":"1.2"}},"textColor":"navy","fontFamily":"display"} -->' . "\n"
			. '<p class="has-navy-color has-text-color has-display-font-family" style="font-size:20px;line-height:1.2">' . pumppress_sites_text( $mins ) . "</p>\n<!-- /wp:paragraph -->\n\n"
			. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"13px","letterSpacing":"0.06em","textTransform":"uppercase"}},"textColor":"subtle"} -->' . "\n"
			. '<p class="has-subtle-color has-text-color" style="font-size:13px;letter-spacing:0.06em;text-transform:uppercase">' . pumppress_sites_text( __( 'typical response', 'pumpmedya-sites' ) ) . "</p>\n<!-- /wp:paragraph -->"
			. "</div>\n<!-- /wp:group -->";

		$out[] = '<!-- wp:group {"className":"spanner-card","style":{"border":{"color":"var:preset|color|line","width":"1px","style":"solid","radius":"4px"},"spacing":{"padding":{"top":"20px","bottom":"22px","left":"22px","right":"22px"},"blockGap":"10px"}},"backgroundColor":"base","layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group spanner-card has-border-color has-base-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:solid;border-width:1px;border-radius:4px;padding-top:20px;padding-right:22px;padding-bottom:22px;padding-left:22px">'
			. pumppress_sites_join(
				array(
					pumppress_sites_heading( $area['name'], 3 ),
					pumppress_sites_paragraph( pumppress_sites_text( $text ) ),
					$meta,
				)
			)
			. "</div>\n<!-- /wp:group -->";
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '18rem', '50', '20px' );
}
