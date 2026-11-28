<?php
/**
 * Greenway Landscapes: content and site specific sections used by the patterns.
 *
 * Generic pieces (sections, headings, buttons, grids, columns, images) come
 * from the shared library in includes/blocks.php; this file holds only the
 * Greenway content and its colour choices. Everything returns block markup in
 * the form the block editor saves, so a page opened and saved in the editor
 * without changes keeps the same content. Text is translatable and escaped
 * here; the patterns print the result.
 *
 * Greenway Landscapes is a fictional business. Every name, price, review and
 * registration is invented for the demo.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

if ( function_exists( 'pumppress_sites_trowel_estimator' ) ) {
	return;
}

/**
 * Phone number shown on the site.
 *
 * @return string
 */
function pumppress_sites_trowel_phone() {
	return '01483 559 204';
}

/**
 * Phone link.
 *
 * @return string
 */
function pumppress_sites_trowel_phone_href() {
	return 'tel:+441483559204';
}

/**
 * WhatsApp link.
 *
 * @return string
 */
function pumppress_sites_trowel_whatsapp() {
	return 'https://wa.me/447700900461';
}

/**
 * Email address.
 *
 * @return string
 */
function pumppress_sites_trowel_email() {
	return 'hello@greenwaylandscapes.example';
}

/**
 * URL of an imported Greenway page.
 *
 * @param string $page Page slug from site.json.
 * @return string
 */
function pumppress_sites_trowel_url( $page ) {
	return pumppress_sites_page_url( 'trowel', $page );
}

/**
 * Accreditations.
 *
 * @return string[]
 */
function pumppress_sites_trowel_registrations() {
	return array(
		__( 'APL registered', 'pumpmedya-sites' ),
		__( 'RHS Gold exhibitor 2023', 'pumpmedya-sites' ),
		__( 'Marshalls approved installer', 'pumpmedya-sites' ),
		__( 'Checkatrade 9.7', 'pumpmedya-sites' ),
	);
}

/**
 * Greenway button styles on top of the shared button.
 *
 * @param string $text  Label.
 * @param string $url   Link.
 * @param string $style moss, terra, line (outline) or cream.
 * @return string
 */
function pumppress_sites_trowel_button( $text, $url, $style = 'moss' ) {
	$styles = array(
		'moss'  => array(),
		'terra' => array(
			'background' => 'accent',
			'color'      => 'paper',
		),
		'line'  => array( 'outline' => true ),
		'cream' => array(
			'background' => 'base',
			'color'      => 'moss',
		),
	);

	return pumppress_sites_button( $text, $url, isset( $styles[ $style ] ) ? $styles[ $style ] : array() );
}

/**
 * Buttons row, optionally with the larger hero size.
 *
 * @param string[] $buttons Button markup.
 * @param string   $margin  Top margin spacing preset slug.
 * @param bool     $large   Larger buttons.
 * @return string
 */
function pumppress_sites_trowel_buttons( array $buttons, $margin = '40', $large = false ) {
	$class = $large ? ' trowel-lg' : '';
	$attrs = $large ? '"className":"trowel-lg",' : '';

	return '<!-- wp:buttons {' . $attrs . '"style":{"spacing":{"margin":{"top":"var:preset|spacing|' . $margin . '"}}}} -->' . "\n"
		. '<div class="wp-block-buttons' . $class . '" style="margin-top:var(--wp--preset--spacing--' . $margin . ')">' . implode( "\n\n", $buttons ) . "</div>\n<!-- /wp:buttons -->";
}

/**
 * Emphasised words inside a heading: italic and terracotta.
 *
 * @param string $text Words.
 * @return string HTML.
 */
function pumppress_sites_trowel_em( $text ) {
	return '<mark style="background-color:transparent" class="has-inline-color has-accent-color"><em>' . pumppress_sites_text( $text ) . '</em></mark>';
}

/**
 * Heading with HTML content.
 *
 * @param string $html  Heading HTML, already escaped.
 * @param int    $level Level.
 * @param string $size  Font size preset slug or ''.
 * @param string $px    Custom font size or ''.
 * @return string
 */
function pumppress_sites_trowel_heading( $html, $level = 2, $size = '', $px = '' ) {
	$level = (int) $level;
	$attrs = array();
	$class = array( 'wp-block-heading' );
	if ( 2 !== $level ) {
		$attrs[] = '"level":' . $level;
	}
	if ( $px ) {
		$attrs[] = '"style":{"typography":{"fontSize":"' . $px . '"}}';
	}
	if ( $size ) {
		$attrs[] = '"fontSize":"' . $size . '"';
		$class[] = 'has-' . $size . '-font-size';
	}
	$attrs = $attrs ? ' {' . implode( ',', $attrs ) . '}' : '';
	$css   = $px ? ' style="font-size:' . $px . '"' : '';
	return "<!-- wp:heading{$attrs} -->\n<h{$level} class=\"" . implode( ' ', $class ) . "\"{$css}>" . $html . "</h{$level}>\n<!-- /wp:heading -->";
}

/**
 * Paragraph with palette colour, font and custom typography.
 *
 * @param string $html Paragraph HTML, already escaped.
 * @param array  $a    Options: color, size (preset slug), family (preset slug), fs (font size), weight, ls, lh, tt, align, class.
 * @return string
 */
function pumppress_sites_trowel_p( $html, array $a = array() ) {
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
	if ( $a['class'] ) {
		$attrs[] = '"className":"' . $a['class'] . '"';
		$class[] = $a['class'];
	}
	if ( $a['align'] ) {
		$class[] = 'has-text-align-' . $a['align'];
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

	$attrs = $attrs ? ' {' . implode( ',', $attrs ) . '}' : '';
	$class = $class ? ' class="' . implode( ' ', $class ) . '"' : '';
	$style = $style ? ' style="' . implode( ';', $style ) . '"' : '';
	return "<!-- wp:paragraph{$attrs} -->\n<p{$class}{$style}>" . $html . "</p>\n<!-- /wp:paragraph -->";
}

/**
 * Image block for a Greenway image.
 *
 * @param string $file   File in images/.
 * @param string $alt    Alt text.
 * @param string $ratio  Aspect ratio.
 * @param string $radius Border radius or ''.
 * @return string
 */
function pumppress_sites_trowel_image( $file, $alt, $ratio = '4/3', $radius = '' ) {
	return pumppress_sites_image( 'trowel', $file, $alt, $ratio, $radius );
}

/**
 * Moss green block: a full width group with light text.
 *
 * @param string $inner   Inner blocks.
 * @param string $padding Vertical padding spacing preset slug.
 * @return string
 */
function pumppress_sites_trowel_moss( $inner, $padding = '70' ) {
	return '<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|' . $padding . '","bottom":"var:preset|spacing|' . $padding . '"}}},"backgroundColor":"moss","textColor":"mist","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull has-mist-color has-moss-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--' . $padding . ');padding-bottom:var(--wp--preset--spacing--' . $padding . ')">'
		. "<!-- wp:group {\"align\":\"wide\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group alignwide\">" . $inner . "</div>\n<!-- /wp:group -->"
		. "</div>\n<!-- /wp:group -->";
}

/**
 * Moss green page header for inner pages.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   H1.
 * @param string $lead    Lead.
 * @return string
 */
function pumppress_sites_trowel_page_header( $eyebrow, $title, $lead ) {
	return pumppress_sites_trowel_moss(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( $eyebrow, 'sand' ),
				pumppress_sites_heading( $title, 1 ),
				pumppress_sites_lead( $lead, 'on-moss' ),
			)
		),
		'60'
	);
}

/**
 * Terracotta closing band with a button.
 *
 * @param string $title  Heading.
 * @param string $text   Line under the heading.
 * @param string $button Button label.
 * @param string $url    Button link.
 * @return string
 */
function pumppress_sites_trowel_band( $title, $text, $button, $url ) {
	$left = "<!-- wp:group {\"style\":{\"spacing\":{\"blockGap\":\"var:preset|spacing|20\"}},\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group\">"
		. pumppress_sites_join(
			array(
				pumppress_sites_heading( $title ),
				pumppress_sites_paragraph( pumppress_sites_text( $text ), 'blush', '' ),
			)
		)
		. "</div>\n<!-- /wp:group -->";

	$inner = '<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->' . "\n"
		. '<div class="wp-block-group alignwide">' . $left . "\n\n"
		. pumppress_sites_trowel_buttons( array( pumppress_sites_trowel_button( $button, $url, 'cream' ) ), '0', true )
		. "</div>\n<!-- /wp:group -->";

	return '<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"accent","textColor":"paper","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull has-paper-color has-accent-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">' . $inner . "</div>\n<!-- /wp:group -->";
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
function pumppress_sites_trowel_details( $summary, $inner, $open = false, $class = '' ) {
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
 * List without bullets, optionally with a leaf in front of every item.
 *
 * @param string[] $items Items.
 * @param string   $class Extra class.
 * @param string   $color Palette slug for the text or ''.
 * @param string   $size  Font size slug or ''.
 * @return string
 */
function pumppress_sites_trowel_list( array $items, $class = 'trowel-leaf', $color = 'muted', $size = '' ) {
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
 * A white card with a thin border and rounded corners.
 *
 * @param string $inner Inner blocks.
 * @param string $class Extra class.
 * @return string
 */
function pumppress_sites_trowel_card( $inner, $class = 'trowel-card' ) {
	return '<!-- wp:group {"className":"' . $class . '","style":{"border":{"color":"var:preset|color|line","width":"1px","style":"solid","radius":"30px"},"spacing":{"blockGap":"0"}},"backgroundColor":"paper","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group ' . $class . ' has-border-color has-paper-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:solid;border-width:1px;border-radius:30px">' . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Padded body of a card.
 *
 * @param string $inner Inner blocks.
 * @param string $gap   Block gap.
 * @return string
 */
function pumppress_sites_trowel_card_body( $inner, $gap = '10px' ) {
	return '<!-- wp:group {"style":{"spacing":{"padding":{"top":"24px","bottom":"26px","left":"26px","right":"26px"},"blockGap":"' . $gap . '"}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group" style="padding-top:24px;padding-right:26px;padding-bottom:26px;padding-left:26px">' . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Small rounded chip.
 *
 * @param string $text Text.
 * @return string
 */
function pumppress_sites_trowel_chip( $text ) {
	return '<!-- wp:group {"style":{"border":{"radius":"999px"},"spacing":{"padding":{"top":"6px","bottom":"6px","left":"12px","right":"12px"}}},"backgroundColor":"base","textColor":"muted","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group has-muted-color has-base-background-color has-text-color has-background" style="border-radius:999px;padding-top:6px;padding-right:12px;padding-bottom:6px;padding-left:12px">'
		. pumppress_sites_trowel_p( pumppress_sites_text( $text ), array( 'fs' => '12px', 'weight' => '700', 'lh' => '1.5' ) )
		. "</div>\n<!-- /wp:group -->";
}

/**
 * Rounded pills for accreditations.
 *
 * @param string[] $items Labels.
 * @return string
 */
function pumppress_sites_trowel_trust( array $items ) {
	$pills = array();
	foreach ( $items as $item ) {
		$pills[] = '<!-- wp:paragraph {"className":"trowel-pill"} -->' . "\n" . '<p class="trowel-pill">' . pumppress_sites_text( $item ) . "</p>\n<!-- /wp:paragraph -->";
	}

	return '<!-- wp:group {"className":"trowel-trust","style":{"spacing":{"margin":{"top":"30px"},"blockGap":"10px"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->' . "\n"
		. '<div class="wp-block-group trowel-trust" style="margin-top:30px">' . implode( "\n\n", $pills ) . "</div>\n<!-- /wp:group -->";
}

/**
 * Four build services.
 *
 * @return array<int, array<string, string>>
 */
function pumppress_sites_trowel_services() {
	return array(
		array(
			'slug'  => 'design',
			'title' => __( 'Garden design', 'pumpmedya-sites' ),
			'ask'   => __( 'Ask about garden design', 'pumpmedya-sites' ),
			'blurb' => __( 'A measured survey, a soil test and a planted drawing you can build from, in stages if the budget wants it that way.', 'pumpmedya-sites' ),
			'from'  => __( 'from £1,450', 'pumpmedya-sites' ),
			'lead'  => __( '4 to 6 weeks', 'pumpmedya-sites' ),
			'img'   => 'soil.svg',
		),
		array(
			'slug'  => 'build',
			'title' => __( 'Full garden build', 'pumpmedya-sites' ),
			'ask'   => __( 'Ask about full garden build', 'pumpmedya-sites' ),
			'blurb' => __( 'Levels, drainage, hard landscaping, planting and turf by our own crew. One start date, one finish date, one invoice schedule.', 'pumpmedya-sites' ),
			'from'  => __( 'from £24,000', 'pumpmedya-sites' ),
			'lead'  => __( '3 to 8 weeks on site', 'pumpmedya-sites' ),
			'img'   => 'lawn.svg',
		),
		array(
			'slug'  => 'patios',
			'title' => __( 'Patios and paths', 'pumpmedya-sites' ),
			'ask'   => __( 'Ask about patios and paths', 'pumpmedya-sites' ),
			'blurb' => __( 'Sandstone, porcelain and clay pavers laid on a full mortar bed with proper falls, so puddles do not sit outside your back door.', 'pumpmedya-sites' ),
			'from'  => __( 'from £160 per m²', 'pumpmedya-sites' ),
			'lead'  => __( '5 to 12 days', 'pumpmedya-sites' ),
			'img'   => 'path.svg',
		),
		array(
			'slug'  => 'driveways',
			'title' => __( 'Driveways', 'pumpmedya-sites' ),
			'ask'   => __( 'Ask about driveways', 'pumpmedya-sites' ),
			'blurb' => __( 'Block paving, resin bound and gravel, all with a SuDS compliant build-up and a linear drain where the fall runs back to the house.', 'pumpmedya-sites' ),
			'from'  => __( 'from £145 per m²', 'pumpmedya-sites' ),
			'lead'  => __( '6 to 14 days', 'pumpmedya-sites' ),
			'img'   => 'path.svg',
		),
		array(
			'slug'  => 'fencing',
			'title' => __( 'Fencing and screens', 'pumpmedya-sites' ),
			'ask'   => __( 'Ask about fencing and screens', 'pumpmedya-sites' ),
			'blurb' => __( 'Close board, slatted and woven panels on concrete spurs or posts set in postcrete, plus gates made to the opening we measured.', 'pumpmedya-sites' ),
			'from'  => __( 'from £95 per metre', 'pumpmedya-sites' ),
			'lead'  => __( '2 to 5 days', 'pumpmedya-sites' ),
			'img'   => 'lush.svg',
		),
		array(
			'slug'  => 'maintenance',
			'title' => __( 'Garden maintenance', 'pumpmedya-sites' ),
			'ask'   => __( 'Ask about garden maintenance', 'pumpmedya-sites' ),
			'blurb' => __( 'Fortnightly or monthly visits from March to November, with hedge cutting, borders, lawn care and a written plan for the year.', 'pumpmedya-sites' ),
			'from'  => __( 'from £78 a visit', 'pumpmedya-sites' ),
			'lead'  => __( 'starts within 3 weeks', 'pumpmedya-sites' ),
			'img'   => 'trays.svg',
		),
	);
}

/**
 * Finished gardens.
 *
 * @return array<int, array<string, string>>
 */
function pumppress_sites_trowel_projects() {
	return array(
		array(
			'title' => __( 'Sloping garden terraced in sandstone', 'pumpmedya-sites' ),
			'place' => __( 'Shalford', 'pumpmedya-sites' ),
			'tag'   => __( 'Full build', 'pumpmedya-sites' ),
			'size'  => __( '210 m²', 'pumpmedya-sites' ),
			'weeks' => __( '7 weeks', 'pumpmedya-sites' ),
			'img'   => 'lawn.svg',
		),
		array(
			'title' => __( 'Family lawn, borders and play corner', 'pumpmedya-sites' ),
			'place' => __( 'Godalming', 'pumpmedya-sites' ),
			'tag'   => __( 'Planting', 'pumpmedya-sites' ),
			'size'  => __( '160 m²', 'pumpmedya-sites' ),
			'weeks' => __( '3 weeks', 'pumpmedya-sites' ),
			'img'   => 'lush.svg',
		),
		array(
			'title' => __( 'Porcelain patio and outdoor kitchen', 'pumpmedya-sites' ),
			'place' => __( 'Ripley', 'pumpmedya-sites' ),
			'tag'   => __( 'Patio', 'pumpmedya-sites' ),
			'size'  => __( '48 m²', 'pumpmedya-sites' ),
			'weeks' => __( '12 days', 'pumpmedya-sites' ),
			'img'   => 'path.svg',
		),
		array(
			'title' => __( 'Resin bound driveway with new drainage', 'pumpmedya-sites' ),
			'place' => __( 'Farnham', 'pumpmedya-sites' ),
			'tag'   => __( 'Driveway', 'pumpmedya-sites' ),
			'size'  => __( '95 m²', 'pumpmedya-sites' ),
			'weeks' => __( '9 days', 'pumpmedya-sites' ),
			'img'   => 'soil.svg',
		),
		array(
			'title' => __( 'Orchard corner and wildflower strip', 'pumpmedya-sites' ),
			'place' => __( 'Bramley', 'pumpmedya-sites' ),
			'tag'   => __( 'Planting', 'pumpmedya-sites' ),
			'size'  => __( '340 m²', 'pumpmedya-sites' ),
			'weeks' => __( '2 weeks', 'pumpmedya-sites' ),
			'img'   => 'trays.svg',
		),
		array(
			'title' => __( 'Slatted screen and raised beds', 'pumpmedya-sites' ),
			'place' => __( 'Cranleigh', 'pumpmedya-sites' ),
			'tag'   => __( 'Fencing', 'pumpmedya-sites' ),
			'size'  => __( '32 metres', 'pumpmedya-sites' ),
			'weeks' => __( '4 days', 'pumpmedya-sites' ),
			'img'   => 'lush.svg',
		),
		array(
			'title' => __( 'Courtyard rebuilt in clay pavers', 'pumpmedya-sites' ),
			'place' => __( 'Guildford', 'pumpmedya-sites' ),
			'tag'   => __( 'Patio', 'pumpmedya-sites' ),
			'size'  => __( '38 m²', 'pumpmedya-sites' ),
			'weeks' => __( '8 days', 'pumpmedya-sites' ),
			'img'   => 'path.svg',
		),
		array(
			'title' => __( 'Kitchen garden with beds and paths', 'pumpmedya-sites' ),
			'place' => __( 'Wonersh', 'pumpmedya-sites' ),
			'tag'   => __( 'Full build', 'pumpmedya-sites' ),
			'size'  => __( '180 m²', 'pumpmedya-sites' ),
			'weeks' => __( '5 weeks', 'pumpmedya-sites' ),
			'img'   => 'lush.svg',
		),
	);
}

/**
 * The four seasons.
 *
 * @return array<int, array<string, mixed>>
 */
function pumppress_sites_trowel_seasons() {
	return array(
		array(
			'label'   => __( 'Spring', 'pumpmedya-sites' ),
			'months'  => __( 'March to May', 'pumpmedya-sites' ),
			'line'    => __( 'Turf, planting and the first cut of the year.', 'pumpmedya-sites' ),
			'jobs'    => array(
				__( 'New lawns from turf or seed', 'pumpmedya-sites' ),
				__( 'Border planting while the soil is warm and wet', 'pumpmedya-sites' ),
				__( 'Hedge feeding and mulching', 'pumpmedya-sites' ),
				__( 'Patio cleaning and re-pointing', 'pumpmedya-sites' ),
			),
			'button'  => __( 'Book spring work', 'pumpmedya-sites' ),
			'alt'     => __( 'Spring work in the garden', 'pumpmedya-sites' ),
			'img'     => 'trays.svg',
		),
		array(
			'label'   => __( 'Summer', 'pumpmedya-sites' ),
			'months'  => __( 'June to August', 'pumpmedya-sites' ),
			'line'    => __( 'Building weather. Patios, driveways and screens.', 'pumpmedya-sites' ),
			'jobs'    => array(
				__( 'Patios and paths in porcelain or sandstone', 'pumpmedya-sites' ),
				__( 'Driveways, while the ground is dry enough to dig', 'pumpmedya-sites' ),
				__( 'Fencing and slatted screens', 'pumpmedya-sites' ),
				__( 'Irrigation for new borders', 'pumpmedya-sites' ),
			),
			'button'  => __( 'Book summer work', 'pumpmedya-sites' ),
			'alt'     => __( 'Summer work in the garden', 'pumpmedya-sites' ),
			'img'     => 'path.svg',
		),
		array(
			'label'   => __( 'Autumn', 'pumpmedya-sites' ),
			'months'  => __( 'September to November', 'pumpmedya-sites' ),
			'line'    => __( 'The best planting window of the year.', 'pumpmedya-sites' ),
			'jobs'    => array(
				__( 'Bare root hedging and trees', 'pumpmedya-sites' ),
				__( 'Bulb planting for next spring', 'pumpmedya-sites' ),
				__( 'Lawn scarifying, aerating and top dressing', 'pumpmedya-sites' ),
				__( 'Drainage put right before the wet months', 'pumpmedya-sites' ),
			),
			'button'  => __( 'Book autumn work', 'pumpmedya-sites' ),
			'alt'     => __( 'Autumn work in the garden', 'pumpmedya-sites' ),
			'img'     => 'lush.svg',
		),
		array(
			'label'   => __( 'Winter', 'pumpmedya-sites' ),
			'months'  => __( 'December to February', 'pumpmedya-sites' ),
			'line'    => __( 'Design, hard landscaping and structural pruning.', 'pumpmedya-sites' ),
			'jobs'    => array(
				__( 'Surveys and design drawings for spring builds', 'pumpmedya-sites' ),
				__( 'Walls, steps and foundations', 'pumpmedya-sites' ),
				__( 'Fruit tree and wisteria pruning', 'pumpmedya-sites' ),
				__( 'Hedge reshaping outside nesting season', 'pumpmedya-sites' ),
			),
			'button'  => __( 'Book winter work', 'pumpmedya-sites' ),
			'alt'     => __( 'Winter work in the garden', 'pumpmedya-sites' ),
			'img'     => 'soil.svg',
		),
	);
}

/**
 * The four build stages.
 *
 * @return array<int, array<string, string>>
 */
function pumppress_sites_trowel_steps() {
	return array(
		array( __( 'We walk the garden', 'pumpmedya-sites' ), __( 'One visit, about an hour, no charge. We look at levels, drainage, soil and what the light does through the day.', 'pumpmedya-sites' ) ),
		array( __( 'Drawing and costed plan', 'pumpmedya-sites' ), __( 'A planted layout with a build cost against each area, so you can drop or delay a section without losing the design.', 'pumpmedya-sites' ) ),
		array( __( 'Dated build programme', 'pumpmedya-sites' ), __( 'Start date, finish date, and which crew is on site each week. Deliveries land the day before they are needed.', 'pumpmedya-sites' ) ),
		array( __( 'Handover and a year of care', 'pumpmedya-sites' ), __( 'A planting plan with names and spacings, a watering schedule, and a free visit at twelve months to check it in.', 'pumpmedya-sites' ) ),
	);
}

/**
 * Sample planting list.
 *
 * @return array<int, string[]>
 */
function pumppress_sites_trowel_plants() {
	return array(
		array( __( 'Hydrangea quercifolia', 'pumpmedya-sites' ), __( 'Oak leaf hydrangea', 'pumpmedya-sites' ), __( 'Shrub, shaded border', 'pumpmedya-sites' ), __( 'Part shade', 'pumpmedya-sites' ), __( '1.8 m', 'pumpmedya-sites' ), __( 'Jul to Sep', 'pumpmedya-sites' ) ),
		array( __( 'Verbena bonariensis', 'pumpmedya-sites' ), __( 'Purple top', 'pumpmedya-sites' ), __( 'Perennial, gravel and prairie', 'pumpmedya-sites' ), __( 'Full sun', 'pumpmedya-sites' ), __( '1.5 m', 'pumpmedya-sites' ), __( 'Jun to Oct', 'pumpmedya-sites' ) ),
		array( __( 'Amelanchier lamarckii', 'pumpmedya-sites' ), __( 'Snowy mespilus', 'pumpmedya-sites' ), __( 'Small tree, focal point', 'pumpmedya-sites' ), __( 'Sun or part shade', 'pumpmedya-sites' ), __( '6 m', 'pumpmedya-sites' ), __( 'Apr blossom', 'pumpmedya-sites' ) ),
		array( __( 'Hakonechloa macra', 'pumpmedya-sites' ), __( 'Japanese forest grass', 'pumpmedya-sites' ), __( 'Grass, shaded edge', 'pumpmedya-sites' ), __( 'Part shade', 'pumpmedya-sites' ), __( '0.4 m', 'pumpmedya-sites' ), __( 'Aug to Oct', 'pumpmedya-sites' ) ),
		array( __( 'Salvia nemorosa Caradonna', 'pumpmedya-sites' ), __( 'Balkan clary', 'pumpmedya-sites' ), __( 'Perennial, sunny border', 'pumpmedya-sites' ), __( 'Full sun', 'pumpmedya-sites' ), __( '0.6 m', 'pumpmedya-sites' ), __( 'Jun to Sep', 'pumpmedya-sites' ) ),
		array( __( 'Carpinus betulus', 'pumpmedya-sites' ), __( 'Hornbeam', 'pumpmedya-sites' ), __( 'Hedge, bare root in winter', 'pumpmedya-sites' ), __( 'Any', 'pumpmedya-sites' ), __( '2 to 4 m', 'pumpmedya-sites' ), __( 'Foliage all year', 'pumpmedya-sites' ) ),
		array( __( 'Geranium Rozanne', 'pumpmedya-sites' ), __( 'Cranesbill', 'pumpmedya-sites' ), __( 'Ground cover under roses', 'pumpmedya-sites' ), __( 'Sun or part shade', 'pumpmedya-sites' ), __( '0.5 m', 'pumpmedya-sites' ), __( 'Jun to Oct', 'pumpmedya-sites' ) ),
		array( __( 'Pittosporum tenuifolium', 'pumpmedya-sites' ), __( 'Kohuhu', 'pumpmedya-sites' ), __( 'Evergreen structure and screening', 'pumpmedya-sites' ), __( 'Sheltered sun', 'pumpmedya-sites' ), __( '3 m', 'pumpmedya-sites' ), __( 'Evergreen', 'pumpmedya-sites' ) ),
	);
}

/**
 * Questions and answers.
 *
 * @return array<int, string[]>
 */
function pumppress_sites_trowel_faqs() {
	return array(
		array( __( 'Do you charge for the first visit?', 'pumpmedya-sites' ), __( 'No. We walk the garden, take rough measurements and talk about budget. If you want a drawing after that, design starts at £1,450 for a typical Surrey back garden.', 'pumpmedya-sites' ) ),
		array( __( 'How far do you travel?', 'pumpmedya-sites' ), __( 'We build within 25 miles of Guildford. Maintenance rounds run in Guildford, Godalming, Farnham and Cranleigh only, so the crew is not sat in traffic on your hourly rate.', 'pumpmedya-sites' ) ),
		array( __( 'Can the work be done in stages?', 'pumpmedya-sites' ), __( 'Yes, and it often should be. The drawing is costed area by area, so you can build the hard landscaping this year and the planting next without redesigning anything.', 'pumpmedya-sites' ) ),
		array( __( 'What happens about the mess?', 'pumpmedya-sites' ), __( 'Skips and grab lorries are in the quote, boards go down on the route through the house, and the site is swept every evening. We tell your neighbours before the first delivery.', 'pumpmedya-sites' ) ),
		array( __( 'Is the work guaranteed?', 'pumpmedya-sites' ), __( 'Five years on hard landscaping, two years on fencing and structures, and one year on planting we installed and you watered to the schedule.', 'pumpmedya-sites' ) ),
	);
}

/**
 * Question and answer rows.
 *
 * @return string
 */
function pumppress_sites_trowel_faq_list() {
	$rows = array();
	foreach ( pumppress_sites_trowel_faqs() as $faq ) {
		$rows[] = pumppress_sites_trowel_details( $faq[0], pumppress_sites_paragraph( pumppress_sites_text( $faq[1] ), 'muted', '' ), false, 'trowel-faq' );
	}

	return '<!-- wp:group {"style":{"spacing":{"margin":{"top":"34px"},"blockGap":"0"}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group" style="margin-top:34px">' . implode( "\n\n", $rows ) . "</div>\n<!-- /wp:group -->";
}

/**
 * Before and after, as two pictures side by side in one frame.
 *
 * @param string $caption Caption under the frame.
 * @return string
 */
function pumppress_sites_trowel_before_after( $caption ) {
	$items = array(
		array( 'soil.svg', __( 'The levelled plot in March, before planting', 'pumpmedya-sites' ), __( 'March', 'pumpmedya-sites' ) ),
		array( 'lawn.svg', __( 'The finished lawn in May', 'pumpmedya-sites' ), __( 'May', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $items as $item ) {
		$out[] = '<!-- wp:group {"className":"trowel-ba-item","layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group trowel-ba-item">'
			. pumppress_sites_trowel_image( $item[0], $item[1], '2/3' ) . "\n\n"
			. '<!-- wp:paragraph {"className":"trowel-chip"} -->' . "\n" . '<p class="trowel-chip">' . pumppress_sites_text( $item[2] ) . "</p>\n<!-- /wp:paragraph -->"
			. "</div>\n<!-- /wp:group -->";
	}

	$frame = '<!-- wp:group {"className":"trowel-ba","style":{"border":{"radius":"30px"},"spacing":{"blockGap":"0"}},"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":null}} -->' . "\n"
		. '<div class="wp-block-group trowel-ba" style="border-radius:30px">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";

	return pumppress_sites_join(
		array(
			$frame,
			pumppress_sites_trowel_p( pumppress_sites_text( $caption ), array( 'color' => 'subtle', 'fs' => '14px' ) ),
		)
	);
}

/**
 * The seasonal calendar: one details block per season.
 *
 * @return string
 */
function pumppress_sites_trowel_season_calendar() {
	$rows = array();
	foreach ( pumppress_sites_trowel_seasons() as $index => $season ) {
		$left = pumppress_sites_join(
			array(
				pumppress_sites_heading( $season['line'], 3 ),
				pumppress_sites_trowel_list( $season['jobs'] ),
				pumppress_sites_buttons( array( pumppress_sites_trowel_button( $season['button'], pumppress_sites_trowel_url( 'contact' ), 'terra' ) ), '40' ),
			)
		);

		$inner = pumppress_sites_columns( $left, pumppress_sites_trowel_image( $season['img'], $season['alt'], '4/3', '20px' ), '55%', 'center' );

		/* translators: 1: season, 2: months, for example "Spring, March to May". */
		$summary = sprintf( __( '%1$s, %2$s', 'pumpmedya-sites' ), $season['label'], $season['months'] );
		$rows[]  = pumppress_sites_trowel_details( $summary, $inner, 0 === $index, 'trowel-season' );
	}

	return '<!-- wp:group {"className":"trowel-seasons","style":{"border":{"color":"var:preset|color|line","width":"1px","style":"solid","radius":"30px"},"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":"0"}},"backgroundColor":"paper","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group trowel-seasons has-border-color has-paper-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:solid;border-width:1px;border-radius:30px;margin-top:var(--wp--preset--spacing--50)">' . implode( "\n\n", $rows ) . "</div>\n<!-- /wp:group -->";
}

/**
 * Service cards for the home page.
 *
 * @return string
 */
function pumppress_sites_trowel_service_cards() {
	$out = array();
	foreach ( pumppress_sites_trowel_services() as $s ) {
		$link = '<a href="' . esc_url( pumppress_sites_trowel_url( 'services' ) . '#' . $s['slug'] ) . '">' . pumppress_sites_text( $s['title'] ) . '</a>';

		$meta = '<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|line","style":"dashed","width":"1px"}},"spacing":{"margin":{"top":"6px"},"padding":{"top":"14px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->' . "\n"
			. '<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--line);border-top-style:dashed;border-top-width:1px;margin-top:6px;padding-top:14px">'
			. pumppress_sites_join(
				array(
					pumppress_sites_trowel_p( pumppress_sites_text( $s['from'] ), array( 'color' => 'accent', 'fs' => '16px', 'weight' => '700' ) ),
					pumppress_sites_trowel_p( pumppress_sites_text( $s['lead'] ), array( 'color' => 'subtle', 'fs' => '13px' ) ),
				)
			)
			. "</div>\n<!-- /wp:group -->";

		$out[] = pumppress_sites_trowel_card(
			pumppress_sites_trowel_image( $s['img'], $s['title'], '5/3' ) . "\n\n"
			. pumppress_sites_trowel_card_body(
				pumppress_sites_join(
					array(
						pumppress_sites_trowel_heading( $link, 3 ),
						pumppress_sites_paragraph( pumppress_sites_text( $s['blurb'] ), 'muted', 'small' ),
						$meta,
					)
				)
			),
			'trowel-card trowel-svc'
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '17rem', '50', '22px' );
}

/**
 * Service rows for the services page.
 *
 * @return string
 */
function pumppress_sites_trowel_service_rows() {
	$out = array();
	foreach ( pumppress_sites_trowel_services() as $s ) {
		$text = '<!-- wp:group {"style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group">'
			. pumppress_sites_join(
				array(
					pumppress_sites_heading( $s['title'], 3 ),
					pumppress_sites_paragraph( pumppress_sites_text( $s['blurb'] ), 'muted', '' ),
					pumppress_sites_trowel_buttons( array( pumppress_sites_trowel_button( $s['ask'], pumppress_sites_trowel_url( 'contact' ), 'line' ) ), '30' ),
				)
			)
			. "</div>\n<!-- /wp:group -->";

		$meta = '<!-- wp:group {"className":"trowel-row-meta","style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group trowel-row-meta">'
			. pumppress_sites_join(
				array(
					pumppress_sites_trowel_p( pumppress_sites_text( $s['from'] ), array( 'color' => 'accent', 'family' => 'display', 'fs' => '26px', 'weight' => '600' ) ),
					pumppress_sites_trowel_p( pumppress_sites_text( $s['lead'] ), array( 'color' => 'subtle', 'fs' => '13px' ) ),
				)
			)
			. "</div>\n<!-- /wp:group -->";

		$out[] = '<!-- wp:group {"className":"trowel-row","style":{"border":{"color":"var:preset|color|line","width":"1px","style":"solid","radius":"30px"},"spacing":{"padding":{"top":"22px","bottom":"22px","left":"22px","right":"22px"}}},"backgroundColor":"paper","layout":{"type":"default"},"anchor":"' . $s['slug'] . '"} -->' . "\n"
			. '<div id="' . esc_attr( $s['slug'] ) . '" class="wp-block-group trowel-row has-border-color has-paper-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:solid;border-width:1px;border-radius:30px;padding-top:22px;padding-right:22px;padding-bottom:22px;padding-left:22px">'
			. pumppress_sites_trowel_image( $s['img'], $s['title'], '4/3', '20px' ) . "\n\n" . $text . "\n\n" . $meta
			. "</div>\n<!-- /wp:group -->";
	}

	return '<!-- wp:group {"style":{"spacing":{"blockGap":"22px"}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * Project cards.
 *
 * @param int $count   Number of cards, 0 for all.
 * @param int $columns Maximum columns.
 * @return string
 */
function pumppress_sites_trowel_project_cards( $count = 0, $columns = 3 ) {
	$projects = pumppress_sites_trowel_projects();
	if ( $count > 0 ) {
		$projects = array_slice( $projects, 0, $count );
	}

	$out = array();
	foreach ( $projects as $p ) {
		$chips = '<!-- wp:group {"style":{"spacing":{"margin":{"top":"4px"},"blockGap":"8px"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->' . "\n"
			. '<div class="wp-block-group" style="margin-top:4px">' . implode( "\n\n", array( pumppress_sites_trowel_chip( $p['place'] ), pumppress_sites_trowel_chip( $p['size'] ), pumppress_sites_trowel_chip( $p['weeks'] ) ) ) . "</div>\n<!-- /wp:group -->";

		$out[] = pumppress_sites_trowel_card(
			pumppress_sites_trowel_image( $p['img'], $p['title'], '4/3' ) . "\n\n"
			. '<!-- wp:group {"style":{"spacing":{"padding":{"top":"20px","bottom":"22px","left":"22px","right":"22px"},"blockGap":"8px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group" style="padding-top:20px;padding-right:22px;padding-bottom:22px;padding-left:22px">'
			. pumppress_sites_join(
				array(
					pumppress_sites_trowel_p( pumppress_sites_text( $p['tag'] ), array( 'color' => 'accent', 'fs' => '11px', 'weight' => '800', 'ls' => '0.12em', 'tt' => 'uppercase' ) ),
					pumppress_sites_trowel_heading( pumppress_sites_text( $p['title'] ), 3, '', '21px' ),
					$chips,
				)
			)
			. "</div>\n<!-- /wp:group -->"
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), $columns, 4 === $columns ? '14rem' : '17rem', '50', '22px' );
}

/**
 * Four build stages on a moss line, to sit inside a moss block.
 *
 * @return string
 */
function pumppress_sites_trowel_steps_list() {
	$out = array();
	foreach ( pumppress_sites_trowel_steps() as $index => $step ) {
		/* translators: %d: stage number. */
		$label = sprintf( __( 'Stage %d', 'pumpmedya-sites' ), $index + 1 );

		$out[] = '<!-- wp:group {"className":"trowel-step","style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group trowel-step">'
			. pumppress_sites_join(
				array(
					pumppress_sites_trowel_p( pumppress_sites_text( $label ), array( 'color' => 'sand', 'fs' => '12px', 'weight' => '800', 'ls' => '0.16em', 'tt' => 'uppercase' ) ),
					pumppress_sites_heading( $step[0], 3 ),
					pumppress_sites_paragraph( pumppress_sites_text( $step[1] ), 'on-moss', '' ),
				)
			)
			. "</div>\n<!-- /wp:group -->";
	}

	return '<!-- wp:group {"className":"trowel-steps","style":{"spacing":{"margin":{"top":"40px"},"blockGap":"0"}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group trowel-steps" style="margin-top:40px">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * Reviews and the accreditation pills.
 *
 * @return string
 */
function pumppress_sites_trowel_reviews() {
	$reviews = array(
		array( __( 'The slope was unusable for eleven years. Seven weeks later we have three terraces and a lawn the children actually play on. The programme they gave us in March is the programme that happened.', 'pumpmedya-sites' ), __( 'Helen R., Shalford', 'pumpmedya-sites' ) ),
		array( __( 'They found the reason the drive flooded before they quoted for it, which nobody else had bothered to do. The price held from quote to invoice.', 'pumpmedya-sites' ), __( 'Adrian P., Farnham', 'pumpmedya-sites' ) ),
		array( __( 'The planting plan came with names, spacings and a watering schedule. A year on, everything they put in is still alive.', 'pumpmedya-sites' ), __( 'Nisha B., Godalming', 'pumpmedya-sites' ) ),
	);

	$cards = array();
	foreach ( $reviews as $review ) {
		$cards[] = '<!-- wp:group {"style":{"border":{"radius":"30px"},"spacing":{"padding":{"top":"28px","bottom":"26px","left":"28px","right":"28px"},"blockGap":"14px"}},"backgroundColor":"surface","layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group has-surface-background-color has-background" style="border-radius:30px;padding-top:28px;padding-right:28px;padding-bottom:26px;padding-left:28px">'
			. pumppress_sites_join(
				array(
					'<!-- wp:paragraph {"style":{"typography":{"fontSize":"16px","letterSpacing":"3px"}},"textColor":"accent"} -->' . "\n" . '<p class="has-accent-color has-text-color" style="font-size:16px;letter-spacing:3px">★★★★★</p>' . "\n<!-- /wp:paragraph -->",
					pumppress_sites_trowel_p( pumppress_sites_text( $review[0] ), array( 'family' => 'display', 'fs' => '19px', 'lh' => '1.35' ) ),
					pumppress_sites_trowel_p( pumppress_sites_text( $review[1] ), array( 'color' => 'subtle', 'fs' => '13px', 'weight' => '700' ) ),
				)
			)
			. "</div>\n<!-- /wp:group -->";
	}

	$pills   = pumppress_sites_trowel_registrations();
	$pills[] = __( '£5m public liability', 'pumpmedya-sites' );

	return pumppress_sites_join(
		array(
			pumppress_sites_grid( implode( "\n\n", $cards ), 3, '18rem', '50', '22px' ),
			pumppress_sites_trowel_trust( $pills ),
		)
	);
}

/**
 * The rough cost card, shown with its starting values.
 *
 * @return string
 */
function pumppress_sites_trowel_estimator() {
	$fields = array(
		array( __( 'Main finish', 'pumpmedya-sites' ), __( 'Sandstone patio', 'pumpmedya-sites' ) ),
		array( __( 'Access to the garden', 'pumpmedya-sites' ), __( 'Side gate, machine can get in', 'pumpmedya-sites' ) ),
	);

	$field = static function ( $label, $value ) {
		return '<!-- wp:group {"style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group">'
			. pumppress_sites_trowel_p( pumppress_sites_text( $label ), array( 'color' => 'muted', 'fs' => '14px', 'weight' => '700' ) ) . "\n\n"
			. '<!-- wp:group {"className":"trowel-field","style":{"border":{"color":"var:preset|color|line","width":"2px","style":"solid","radius":"14px"},"spacing":{"padding":{"top":"12px","bottom":"12px","left":"14px","right":"14px"}}},"backgroundColor":"base","layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group trowel-field has-border-color has-base-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:solid;border-width:2px;border-radius:14px;padding-top:12px;padding-right:14px;padding-bottom:12px;padding-left:14px">'
			. pumppress_sites_trowel_p( pumppress_sites_text( $value ), array( 'fs' => '16px' ) )
			. "</div>\n<!-- /wp:group --></div>\n<!-- /wp:group -->";
	};

	$grid = '<!-- wp:group {"style":{"spacing":{"margin":{"top":"22px"},"blockGap":"18px"}},"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":"13rem"}} -->' . "\n"
		. '<div class="wp-block-group" style="margin-top:22px">' . $field( $fields[0][0], $fields[0][1] ) . "\n\n" . $field( $fields[1][0], $fields[1][1] ) . "</div>\n<!-- /wp:group -->";

	$out = '<!-- wp:group {"style":{"border":{"radius":"20px"},"spacing":{"margin":{"top":"26px"},"padding":{"top":"22px","bottom":"22px","left":"24px","right":"24px"},"blockGap":"4px"}},"backgroundColor":"moss","textColor":"paper","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group has-paper-color has-moss-background-color has-text-color has-background" style="border-radius:20px;margin-top:26px;padding-top:22px;padding-right:24px;padding-bottom:22px;padding-left:24px">'
		. pumppress_sites_join(
			array(
				pumppress_sites_trowel_p( pumppress_sites_text( __( 'Indicative range', 'pumpmedya-sites' ) ), array( 'color' => 'on-moss-soft', 'fs' => '12px', 'weight' => '800', 'ls' => '0.14em', 'tt' => 'uppercase' ) ),
				pumppress_sites_trowel_p( pumppress_sites_text( __( '£15,500 to £20,000', 'pumpmedya-sites' ) ), array( 'family' => 'display', 'fs' => '42px', 'weight' => '600', 'lh' => '1.1' ) ),
				pumppress_sites_trowel_p( pumppress_sites_text( __( 'Full mortar bed, falls and pointing. Includes site set-up, waste and VAT. A fixed quote follows the site visit.', 'pumpmedya-sites' ) ), array( 'color' => 'on-moss', 'fs' => '13px' ) ),
			)
		)
		. "</div>\n<!-- /wp:group -->";

	return '<!-- wp:group {"className":"trowel-est","style":{"border":{"color":"var:preset|color|line","width":"1px","style":"solid","radius":"30px"},"spacing":{"padding":{"top":"30px","bottom":"32px","left":"32px","right":"32px"},"blockGap":"0"}},"backgroundColor":"paper","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group trowel-est has-border-color has-paper-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:solid;border-width:1px;border-radius:30px;padding-top:30px;padding-right:32px;padding-bottom:32px;padding-left:32px">'
		. pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Rough cost, in ten seconds', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'Area, finish, access.', 'pumpmedya-sites' ), 3 ),
				'<!-- wp:group {"style":{"spacing":{"margin":{"top":"22px"},"blockGap":"8px"}},"layout":{"type":"default"}} -->' . "\n"
					. '<div class="wp-block-group" style="margin-top:22px">'
					. pumppress_sites_trowel_p( pumppress_sites_text( __( 'Garden area to be worked on', 'pumpmedya-sites' ) ), array( 'color' => 'muted', 'fs' => '14px', 'weight' => '700' ) ) . "\n\n"
					. '<!-- wp:group {"className":"trowel-field","style":{"border":{"color":"var:preset|color|line","width":"2px","style":"solid","radius":"14px"},"spacing":{"padding":{"top":"12px","bottom":"12px","left":"14px","right":"14px"}}},"backgroundColor":"base","layout":{"type":"default"}} -->' . "\n"
					. '<div class="wp-block-group trowel-field has-border-color has-base-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:solid;border-width:2px;border-radius:14px;padding-top:12px;padding-right:14px;padding-bottom:12px;padding-left:14px">'
					. pumppress_sites_trowel_p( pumppress_sites_text( __( '90 m²', 'pumpmedya-sites' ) ), array( 'fs' => '16px', 'weight' => '700' ) )
					. "</div>\n<!-- /wp:group --></div>\n<!-- /wp:group -->",
				$grid,
				$out,
			)
		)
		. "</div>\n<!-- /wp:group -->";
}

/**
 * Plant table.
 *
 * @return string
 */
function pumppress_sites_trowel_plant_table() {
	$heads = array(
		__( 'Botanical name', 'pumpmedya-sites' ),
		__( 'Common name', 'pumpmedya-sites' ),
		__( 'Where we use it', 'pumpmedya-sites' ),
		__( 'Aspect', 'pumpmedya-sites' ),
		__( 'Height at 10 years', 'pumpmedya-sites' ),
		__( 'Interest', 'pumpmedya-sites' ),
	);

	$head = '';
	foreach ( $heads as $title ) {
		$head .= '<th scope="col">' . pumppress_sites_text( $title ) . '</th>';
	}

	$body = '';
	foreach ( pumppress_sites_trowel_plants() as $plant ) {
		$body .= '<tr>';
		foreach ( $plant as $cell ) {
			$body .= '<td>' . pumppress_sites_text( $cell ) . '</td>';
		}
		$body .= '</tr>';
	}

	return '<!-- wp:table {"hasFixedLayout":false,"className":"trowel-plants"} -->' . "\n"
		. '<figure class="wp-block-table trowel-plants"><table><thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></figure>' . "\n<!-- /wp:table -->";
}

/**
 * Team cards.
 *
 * @return string
 */
function pumppress_sites_trowel_team() {
	$team = array(
		array( 'team-marcus.svg', __( 'Marcus Enfield', 'pumpmedya-sites' ), __( 'Founder, runs the design studio and every first visit', 'pumpmedya-sites' ) ),
		array( 'team-rebecca.svg', __( 'Rebecca Hale', 'pumpmedya-sites' ), __( 'Planting design and the twelve month care plans', 'pumpmedya-sites' ) ),
		array( 'team-tom.svg', __( 'Tom Whitcombe', 'pumpmedya-sites' ), __( 'Site foreman, hard landscaping and levels', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $team as $person ) {
		$out[] = '<!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group">'
			. pumppress_sites_join(
				array(
					pumppress_sites_trowel_image( $person[0], $person[1], '1', '30px' ),
					pumppress_sites_trowel_heading( pumppress_sites_text( $person[1] ), 3, '', '21px' ),
					pumppress_sites_paragraph( pumppress_sites_text( $person[2] ), 'muted', '' ),
				)
			)
			. "</div>\n<!-- /wp:group -->";
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '15rem', '50', '22px' );
}

/**
 * About page statistics.
 *
 * @return string
 */
function pumppress_sites_trowel_stats() {
	$stats = array(
		array( '18', __( 'employed designers, landscapers and gardeners', 'pumpmedya-sites' ) ),
		array( '71%', __( 'of builds come from referrals and repeat clients', 'pumpmedya-sites' ) ),
		array( '12 mo', __( 'free aftercare visit on every garden we plant', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $stats as $stat ) {
		$out[] = '<!-- wp:group {"style":{"spacing":{"blockGap":"4px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group">'
			. pumppress_sites_trowel_p( pumppress_sites_text( $stat[0] ), array( 'color' => 'moss', 'family' => 'display', 'fs' => '40px', 'weight' => '600', 'lh' => '1' ) ) . "\n\n"
			. pumppress_sites_trowel_p( pumppress_sites_text( $stat[1] ), array( 'color' => 'muted', 'fs' => '14px' ) )
			. "</div>\n<!-- /wp:group -->";
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '9rem', '50', '18px' );
}

/**
 * Hero proof figures.
 *
 * @return string
 */
function pumppress_sites_trowel_proof() {
	$facts = array(
		array( '4.9', __( 'from 168 Google reviews', 'pumpmedya-sites' ) ),
		array( '340', __( 'gardens built across Surrey', 'pumpmedya-sites' ) ),
		array( '5 yr', __( 'guarantee on hard landscaping', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $facts as $fact ) {
		$out[] = '<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group">'
			. pumppress_sites_trowel_p( pumppress_sites_text( $fact[0] ), array( 'color' => 'moss', 'family' => 'display', 'fs' => '30px', 'weight' => '600', 'lh' => '1.1' ) ) . "\n\n"
			. pumppress_sites_trowel_p( pumppress_sites_text( $fact[1] ), array( 'color' => 'subtle', 'fs' => '13px' ) )
			. "</div>\n<!-- /wp:group -->";
	}

	return '<!-- wp:group {"className":"trowel-proof","style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"34px"},"padding":{"top":"24px"},"blockGap":"26px"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->' . "\n"
		. '<div class="wp-block-group trowel-proof" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;margin-top:34px;padding-top:24px">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * Contact details: label and value boxes.
 *
 * @return string
 */
function pumppress_sites_trowel_contact_list() {
	$pairs = array(
		array( __( 'Phone', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_trowel_phone_href() ) . '">' . pumppress_sites_text( pumppress_sites_trowel_phone() ) . '</a>' ),
		array( __( 'WhatsApp', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_trowel_whatsapp() ) . '">' . pumppress_sites_text( __( 'Send us photos of the garden', 'pumpmedya-sites' ) ) . '</a>' ),
		array( __( 'Email', 'pumpmedya-sites' ), '<a href="mailto:' . esc_attr( pumppress_sites_trowel_email() ) . '">' . pumppress_sites_text( pumppress_sites_trowel_email() ) . '</a>' ),
		array( __( 'Yard and stock beds', 'pumpmedya-sites' ), pumppress_sites_text( __( 'The Yard, Moushill Lane, Milford, Godalming GU8 5BH', 'pumpmedya-sites' ) ) ),
		array( __( 'Hours', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Mon to Fri 7:30 to 17:30, Sat 8:00 to 12:30', 'pumpmedya-sites' ) ) ),
		array( __( 'Where we work', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Builds within 25 miles of Guildford. Maintenance rounds in Guildford, Godalming, Farnham and Cranleigh.', 'pumpmedya-sites' ) ) ),
	);

	$out = array();
	foreach ( $pairs as $pair ) {
		$out[] = '<!-- wp:group {"style":{"border":{"color":"var:preset|color|line","width":"1px","style":"solid","radius":"20px"},"spacing":{"padding":{"top":"16px","bottom":"16px","left":"20px","right":"20px"},"blockGap":"4px"}},"backgroundColor":"paper","layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group has-border-color has-paper-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:solid;border-width:1px;border-radius:20px;padding-top:16px;padding-right:20px;padding-bottom:16px;padding-left:20px">'
			. pumppress_sites_trowel_p( pumppress_sites_text( $pair[0] ), array( 'color' => 'accent', 'fs' => '12px', 'weight' => '800', 'ls' => '0.12em', 'tt' => 'uppercase' ) ) . "\n\n"
			. pumppress_sites_paragraph( $pair[1], '', '' )
			. "</div>\n<!-- /wp:group -->";
	}

	return '<!-- wp:group {"className":"trowel-contact-list","style":{"spacing":{"margin":{"top":"26px"},"blockGap":"16px"}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group trowel-contact-list" style="margin-top:26px">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * The booking card of the contact page.
 *
 * @return string
 */
function pumppress_sites_trowel_booking_card() {
	/* translators: %s: phone number. */
	$call = sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_trowel_phone() );

	return '<!-- wp:group {"style":{"border":{"color":"var:preset|color|line","width":"1px","style":"solid","radius":"30px"},"spacing":{"padding":{"top":"30px","bottom":"30px","left":"30px","right":"30px"},"blockGap":"16px"}},"backgroundColor":"paper","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group has-border-color has-paper-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:solid;border-width:1px;border-radius:30px;padding-top:30px;padding-right:30px;padding-bottom:30px;padding-left:30px">'
		. pumppress_sites_join(
			array(
				pumppress_sites_heading( __( 'Book a garden visit', 'pumpmedya-sites' ), 3 ),
				pumppress_sites_paragraph( pumppress_sites_text( __( 'What are you planning?', 'pumpmedya-sites' ) ), 'muted', '' ),
				pumppress_sites_trowel_list(
					array(
						__( 'Garden design', 'pumpmedya-sites' ),
						__( 'Full garden build', 'pumpmedya-sites' ),
						__( 'Patio or path', 'pumpmedya-sites' ),
						__( 'Driveway', 'pumpmedya-sites' ),
						__( 'Fencing or screens', 'pumpmedya-sites' ),
						__( 'Garden maintenance', 'pumpmedya-sites' ),
						__( 'Something else', 'pumpmedya-sites' ),
					),
					'trowel-leaf',
					'muted',
					'small'
				),
				pumppress_sites_trowel_buttons(
					array(
						pumppress_sites_trowel_button( $call, pumppress_sites_trowel_phone_href(), 'terra' ),
						pumppress_sites_trowel_button( __( 'Email us', 'pumpmedya-sites' ), 'mailto:' . pumppress_sites_trowel_email(), 'line' ),
					),
					'30'
				),
				pumppress_sites_paragraph( pumppress_sites_text( __( 'We reply within one working day and book the visit within a fortnight. No spam, no sharing your details.', 'pumpmedya-sites' ) ), 'subtle', 'x-small' ),
			)
		)
		. "</div>\n<!-- /wp:group -->";
}

/**
 * Map placeholder.
 *
 * @return string
 */
function pumppress_sites_trowel_map() {
	return '<!-- wp:group {"style":{"dimensions":{"minHeight":"260px"},"border":{"width":"2px","style":"dashed","color":"var:preset|color|line","radius":"30px"}},"backgroundColor":"surface","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->' . "\n"
		. '<div class="wp-block-group has-border-color has-surface-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:dashed;border-width:2px;border-radius:30px;min-height:260px">'
		. '<!-- wp:paragraph {"style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.1em"}},"textColor":"subtle","fontSize":"x-small"} -->' . "\n"
		. '<p class="has-subtle-color has-text-color has-x-small-font-size" style="letter-spacing:0.1em;text-transform:uppercase">' . pumppress_sites_text( __( 'Google Map embed goes here', 'pumpmedya-sites' ) ) . "</p>\n<!-- /wp:paragraph -->"
		. "</div>\n<!-- /wp:group -->";
}
