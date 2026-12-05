<?php
/**
 * Lantern: content and Lantern specific sections used by the Lantern patterns.
 *
 * Generic pieces (headings, buttons, grids, columns, images) come from the
 * shared library in includes/blocks.php; this file holds only the Lantern
 * content and its colour choices. Everything returns block markup in the
 * form the block editor saves, so a page opened and saved in the editor
 * without changes keeps the same content. Text is translatable and escaped
 * here; the patterns print the result.
 *
 * Lantern is a fictional business. Every room, rate, host and review is
 * invented for the demo.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

if ( function_exists( 'pumppress_sites_lantern_room_cards' ) ) {
	return;
}

/**
 * Phone number shown on the site.
 *
 * @return string
 */
function pumppress_sites_lantern_phone() {
	return '015394 22110';
}

/**
 * Phone link.
 *
 * @return string
 */
function pumppress_sites_lantern_phone_href() {
	return 'tel:+441539422110';
}

/**
 * Email address shown on the site.
 *
 * @return string
 */
function pumppress_sites_lantern_email() {
	return 'stay@lanternrydal.example';
}

/**
 * URL of an imported Lantern page.
 *
 * @param string $page Page slug from site.json.
 * @return string
 */
function pumppress_sites_lantern_url( $page ) {
	return pumppress_sites_page_url( 'lantern', $page );
}

/**
 * URL of a Lantern image.
 *
 * @param string $file File name in images/.
 * @return string
 */
function pumppress_sites_lantern_img( $file ) {
	return pumppress_sites_asset_url( 'lantern', 'images/' . $file );
}

/**
 * Image block for a Lantern image.
 *
 * @param string $file   File in images/.
 * @param string $alt    Alt text.
 * @param string $ratio  Aspect ratio.
 * @param string $radius Border radius or ''.
 * @return string
 */
function pumppress_sites_lantern_image( $file, $alt, $ratio = '4/3', $radius = '' ) {
	return pumppress_sites_image( 'lantern', $file, $alt, $ratio, $radius );
}

/**
 * Paragraph with the Lantern typography options.
 *
 * @param string $html Paragraph HTML, already escaped.
 * @param array  $o    Options: color (palette slug), font (font family slug), size (font size slug), px (font size), weight, spacing (letter spacing), line (line height), transform, align.
 * @return string
 */
function pumppress_sites_lantern_p( $html, array $o = array() ) {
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
	if ( $typo ) {
		$attrs[] = '"style":{"typography":{' . implode( ',', $typo ) . '}}';
	}
	$class = array();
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
 * Small uppercase label above a heading.
 *
 * @param string $text  Text.
 * @param string $color Palette slug.
 * @return string
 */
function pumppress_sites_lantern_eyebrow( $text, $color = 'accent' ) {
	return pumppress_sites_lantern_p(
		pumppress_sites_text( $text ),
		array(
			'color'     => $color,
			'size'      => 'x-small',
			'weight'    => '600',
			'spacing'   => '0.22em',
			'transform' => 'uppercase',
		)
	);
}

/**
 * Small uppercase label inside cards (room kind, course, detail titles).
 *
 * @param string $text    Text.
 * @param string $color   Palette slug.
 * @param string $spacing Letter spacing.
 * @return string
 */
function pumppress_sites_lantern_label( $text, $color = 'lake', $spacing = '0.2em' ) {
	return pumppress_sites_lantern_p(
		pumppress_sites_text( $text ),
		array(
			'color'     => $color,
			'px'        => '11px',
			'weight'    => '600',
			'spacing'   => $spacing,
			'transform' => 'uppercase',
		)
	);
}

/**
 * Heading that may hold an italic phrase.
 *
 * @param string $html  Heading HTML, already escaped (an <em> phrase is shown in candle glow by style.css).
 * @param int    $level Level.
 * @return string
 */
function pumppress_sites_lantern_heading( $html, $level = 2 ) {
	$level = (int) $level;
	$attrs = 2 === $level ? '' : ' {"level":' . $level . '}';
	return "<!-- wp:heading{$attrs} -->\n<h{$level} class=\"wp-block-heading\">" . $html . "</h{$level}>\n<!-- /wp:heading -->";
}

/**
 * Heading text with an italic phrase at the end.
 *
 * @param string $plain  Text before the phrase.
 * @param string $italic Italic phrase.
 * @return string Escaped HTML.
 */
function pumppress_sites_lantern_em( $plain, $italic ) {
	return pumppress_sites_text( $plain ) . ' <em>' . pumppress_sites_text( $italic ) . '</em>';
}

/**
 * Eyebrow, heading and lead.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   Heading HTML, already escaped.
 * @param string $lead    Lead or ''.
 * @param bool   $paper   On the light paper ground.
 * @return string
 */
function pumppress_sites_lantern_intro( $eyebrow, $title, $lead = '', $paper = false ) {
	return pumppress_sites_join(
		array(
			pumppress_sites_lantern_eyebrow( $eyebrow, $paper ? 'accent-deep' : 'accent' ),
			pumppress_sites_lantern_heading( $title ),
			$lead ? pumppress_sites_lead( $lead, $paper ? 'ink-soft' : 'muted' ) : '',
		)
	);
}

/**
 * Lantern button styles on top of the shared button.
 *
 * @param string $text  Label.
 * @param string $url   Link.
 * @param string $style amber, large (bigger amber), ghost (light outline) or paper (dark outline on the paper ground).
 * @return string
 */
function pumppress_sites_lantern_button( $text, $url, $style = 'amber' ) {
	if ( 'large' === $style ) {
		return "<!-- wp:button {\"style\":{\"spacing\":{\"padding\":{\"top\":\"18px\",\"bottom\":\"18px\",\"left\":\"30px\",\"right\":\"30px\"}},\"typography\":{\"fontSize\":\"16px\"}}} -->\n"
			. '<div class="wp-block-button"><a class="wp-block-button__link has-custom-font-size wp-element-button" href="' . esc_url( $url ) . '" style="padding-top:18px;padding-right:30px;padding-bottom:18px;padding-left:30px;font-size:16px">' . pumppress_sites_text( $text ) . "</a></div>\n<!-- /wp:button -->";
	}

	$styles = array(
		'amber' => array(),
		'ghost' => array( 'outline' => true ),
		'paper' => array(
			'color'   => 'base',
			'outline' => true,
			'border'  => '#00000059',
		),
	);

	return pumppress_sites_button( $text, $url, isset( $styles[ $style ] ) ? $styles[ $style ] : array() );
}

/**
 * Full width section with a wide inner column.
 *
 * @param string $inner Inner blocks.
 * @param bool   $paper Light paper ground with slate text.
 * @param bool   $tight No top padding (follows a section of the same colour).
 * @param bool   $wrap  Wrap the inner blocks in a wide group.
 * @return string
 */
function pumppress_sites_lantern_section( $inner, $paper = false, $tight = false, $wrap = true ) {
	if ( ! $paper ) {
		return pumppress_sites_section( $inner, '', $tight, '', $wrap );
	}

	if ( $wrap ) {
		$inner = "<!-- wp:group {\"align\":\"wide\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group alignwide\">" . $inner . "</div>\n<!-- /wp:group -->";
	}

	return '<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"backgroundColor":"contrast","textColor":"base","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull has-base-color has-contrast-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">' . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Full width cover block with a Lantern image behind a dark gradient.
 *
 * @param string $file     File in images/.
 * @param string $alt      Alt text.
 * @param string $inner    Inner blocks (wrapped in a wide group).
 * @param string $gradient CSS gradient over the image.
 * @param int    $min_vh   Minimum height in vh, or 0.
 * @param string $class    Extra class.
 * @return string
 */
function pumppress_sites_lantern_cover( $file, $alt, $inner, $gradient, $min_vh = 0, $class = '' ) {
	$url   = pumppress_sites_lantern_img( $file );
	$attrs = '{"url":' . wp_json_encode( $url, JSON_UNESCAPED_SLASHES ) . ',"alt":' . wp_json_encode( $alt, JSON_UNESCAPED_UNICODE ) . ( $min_vh ? ',"minHeight":' . (int) $min_vh . ',"minHeightUnit":"vh"' : '' ) . ',"customGradient":"' . $gradient . '"' . ( $min_vh ? ',"contentPosition":"bottom left"' : '' ) . ',"align":"full","className":"' . $class . '","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}}';
	$cls   = 'wp-block-cover alignfull' . ( $min_vh ? ' has-custom-content-position is-position-bottom-left' : '' ) . ' ' . $class;
	$style = 'margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--60)' . ( $min_vh ? ';min-height:' . (int) $min_vh . 'vh' : '' );

	return "<!-- wp:cover {$attrs} -->\n"
		. '<div class="' . $cls . '" style="' . $style . '"><img class="wp-block-cover__image-background" alt="' . pumppress_sites_alt( $alt ) . '" src="' . esc_url( $url ) . '" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient" style="background:' . $gradient . '"></span><div class="wp-block-cover__inner-container">'
		. "<!-- wp:group {\"align\":\"wide\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group alignwide\">" . $inner . "</div>\n<!-- /wp:group -->"
		. "</div></div>\n<!-- /wp:cover -->";
}

/**
 * Inner page header: photo behind a dark vignette, eyebrow, H1 and lead.
 *
 * @param string $file    File in images/.
 * @param string $alt     Alt text.
 * @param string $eyebrow Eyebrow.
 * @param string $title   H1.
 * @param string $lead    Lead.
 * @return string
 */
function pumppress_sites_lantern_page_header( $file, $alt, $eyebrow, $title, $lead ) {
	$inner = pumppress_sites_join(
		array(
			pumppress_sites_lantern_eyebrow( $eyebrow ),
			pumppress_sites_lantern_heading( pumppress_sites_text( $title ), 1 ),
			pumppress_sites_lead( $lead, 'contrast' ),
		)
	);

	return pumppress_sites_lantern_cover( $file, $alt, $inner, 'radial-gradient(90% 100% at 30% 50%,rgba(21,23,27,0.3) 0%,rgba(21,23,27,0.92) 100%)', 0, 'lantern-page-head' );
}

/**
 * Amber closing band with one large button.
 *
 * @param string $title  Heading.
 * @param string $text   Line under the heading.
 * @param string $button Button label.
 * @param string $url    Button link.
 * @return string
 */
function pumppress_sites_lantern_band( $title, $text, $button, $url ) {
	$left = "<!-- wp:group {\"style\":{\"spacing\":{\"blockGap\":\"var:preset|spacing|20\"}},\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group\">"
		. pumppress_sites_join(
			array(
				pumppress_sites_heading( $title ),
				pumppress_sites_paragraph( pumppress_sites_text( $text ), 'muted', '' ),
			)
		)
		. "</div>\n<!-- /wp:group -->";

	$inner = '<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->' . "\n"
		. '<div class="wp-block-group alignwide">' . $left . "\n\n"
		. pumppress_sites_buttons( array( pumppress_sites_lantern_button( $button, $url, 'large' ) ), '0' )
		. "</div>\n<!-- /wp:group -->";

	return '<!-- wp:group {"align":"full","style":{"color":{"gradient":"linear-gradient(135deg,#3a2a10 0%,#1f1708 100%)"},"border":{"top":{"color":"#e5a23c4d","style":"solid","width":"1px"},"bottom":{"color":"#e5a23c4d","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"textColor":"contrast","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull has-contrast-color has-text-color has-background" style="border-top-color:#e5a23c4d;border-top-style:solid;border-top-width:1px;border-bottom-color:#e5a23c4d;border-bottom-style:solid;border-bottom-width:1px;background:linear-gradient(135deg,#3a2a10 0%,#1f1708 100%);margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">' . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Card group: raised slate, hairline border, rounded corners.
 *
 * @param string $inner   Inner blocks.
 * @param string $padding Padding on all sides, or '' for none.
 * @param string $gap     Block gap.
 * @param string $class   Extra class or ''.
 * @return string
 */
function pumppress_sites_lantern_card( $inner, $padding = '28px', $gap = '12px', $class = '' ) {
	$attrs = ( $class ? '"className":"' . $class . '",' : '' ) . '"style":{"border":{"color":"var:preset|color|line","width":"1px","style":"solid","radius":"10px"},"spacing":{' . ( $padding ? '"padding":{"top":"' . $padding . '","bottom":"' . $padding . '","left":"' . $padding . '","right":"' . $padding . '"},' : '' ) . '"blockGap":"' . $gap . '"}},"backgroundColor":"surface","layout":{"type":"default"}';
	$style = 'border-color:var(--wp--preset--color--line);border-style:solid;border-width:1px;border-radius:10px' . ( $padding ? ';padding-top:' . $padding . ';padding-right:' . $padding . ';padding-bottom:' . $padding . ';padding-left:' . $padding : '' );

	return '<!-- wp:group {' . $attrs . "} -->\n"
		. '<div class="wp-block-group' . ( $class ? ' ' . $class : '' ) . ' has-border-color has-surface-background-color has-background" style="' . $style . '">' . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Plain list with amber dots.
 *
 * @param string[] $items Items.
 * @return string
 */
function pumppress_sites_lantern_dots( array $items ) {
	$li = array();
	foreach ( $items as $item ) {
		$li[] = "<!-- wp:list-item -->\n<li>" . pumppress_sites_text( $item ) . "</li>\n<!-- /wp:list-item -->";
	}

	return '<!-- wp:list {"className":"lantern-dots","textColor":"muted","fontSize":"small"} -->' . "\n"
		. '<ul class="wp-block-list lantern-dots has-muted-color has-text-color has-small-font-size">' . implode( "\n\n", $li ) . "</ul>\n<!-- /wp:list -->";
}

/**
 * The nine rooms.
 *
 * @return array<int, array<string, mixed>>
 */
function pumppress_sites_lantern_rooms() {
	$cosy    = __( 'Cosy double', 'pumpmedya-sites' );
	$classic = __( 'Classic double', 'pumpmedya-sites' );
	$feature = __( 'Feature room', 'pumpmedya-sites' );
	$lake    = __( 'Lake', 'pumpmedya-sites' );
	$garden  = __( 'Garden', 'pumpmedya-sites' );
	$dogs    = __( 'Dog friendly', 'pumpmedya-sites' );

	return array(
		array( __( 'Loughrigg', 'pumpmedya-sites' ), $cosy, '145', '2', '18 m²', $garden, 'room-loughrigg.svg', array( __( 'King bed', 'pumpmedya-sites' ), __( 'Rain shower', 'pumpmedya-sites' ), __( 'Fell view from the bath', 'pumpmedya-sites' ) ) ),
		array( __( 'Silver How', 'pumpmedya-sites' ), $cosy, '145', '2', '17 m²', __( 'Courtyard', 'pumpmedya-sites' ), 'room-silver-how.svg', array( __( 'Queen bed', 'pumpmedya-sites' ), __( 'Walk-in shower', 'pumpmedya-sites' ), __( 'Quiet corner room', 'pumpmedya-sites' ) ) ),
		array( __( 'Helm Crag', 'pumpmedya-sites' ), $classic, '165', '2', '22 m²', __( 'Beck', 'pumpmedya-sites' ), 'room-helm-crag.svg', array( __( 'Super king bed', 'pumpmedya-sites' ), __( 'Roll-top bath', 'pumpmedya-sites' ), __( 'Window seat over the beck', 'pumpmedya-sites' ) ) ),
		array( __( 'Nab Scar', 'pumpmedya-sites' ), $classic, '165', '2', '21 m²', __( 'Fell', 'pumpmedya-sites' ), 'room-nab-scar.svg', array( __( 'Super king bed', 'pumpmedya-sites' ), $dogs, __( 'Ground floor, own door', 'pumpmedya-sites' ) ) ),
		array( __( 'Fairfield', 'pumpmedya-sites' ), $feature, '215', '2', '28 m²', $lake, 'room-fairfield.svg', array( __( 'Four-poster', 'pumpmedya-sites' ), __( 'Wood burner', 'pumpmedya-sites' ), __( 'Copper bath at the window', 'pumpmedya-sites' ) ) ),
		array( __( 'Heron Pike', 'pumpmedya-sites' ), $feature, '205', '3', '27 m²', $lake, 'room-heron-pike.svg', array( __( 'Super king plus day bed', 'pumpmedya-sites' ), __( 'Balcony', 'pumpmedya-sites' ), __( 'Sunset side', 'pumpmedya-sites' ) ) ),
		array( __( 'Rydal Water', 'pumpmedya-sites' ), __( 'Suite', 'pumpmedya-sites' ), '265', '4', '38 m²', $lake, 'room-rydal-water.svg', array( __( 'Separate sitting room', 'pumpmedya-sites' ), __( 'Two bathrooms', 'pumpmedya-sites' ), $dogs ) ),
		array( __( 'Grisedale', 'pumpmedya-sites' ), __( 'Family room', 'pumpmedya-sites' ), '195', '4', '30 m²', $garden, 'room-grisedale.svg', array( __( 'King plus twin', 'pumpmedya-sites' ), __( 'Bath and shower', 'pumpmedya-sites' ), __( 'Ground floor', 'pumpmedya-sites' ) ) ),
		array( __( 'The Loft', 'pumpmedya-sites' ), __( 'Attic hideaway', 'pumpmedya-sites' ), '175', '2', '24 m²', __( 'Rooftops', 'pumpmedya-sites' ), 'room-loft.svg', array( __( 'Beams and skylights', 'pumpmedya-sites' ), __( 'Freestanding bath', 'pumpmedya-sites' ), __( 'Top of the house', 'pumpmedya-sites' ) ) ),
	);
}

/**
 * Room cards: picture, kind, name with the rate, facts and features.
 *
 * @param int $count Number of rooms from the top.
 * @return string
 */
function pumppress_sites_lantern_room_cards( $count = 9 ) {
	$out = array();
	foreach ( array_slice( pumppress_sites_lantern_rooms(), 0, $count ) as $room ) {
		/* translators: %s: room name. */
		$alt = sprintf( __( '%s room', 'pumpmedya-sites' ), $room[0] );

		/* translators: %s: nightly rate in pounds. */
		$rate = '<mark style="background-color:transparent" class="has-inline-color has-subtle-color">' . esc_html__( 'from', 'pumpmedya-sites' ) . '</mark> ' . pumppress_sites_text( sprintf( __( '£%s', 'pumpmedya-sites' ), $room[2] ) );

		$name = '<!-- wp:group {"style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->' . "\n"
			. '<div class="wp-block-group">' . pumppress_sites_lantern_heading( pumppress_sites_text( $room[0] ), 3 ) . "\n\n"
			. pumppress_sites_lantern_p(
				$rate,
				array(
					'color'  => 'accent-light',
					'px'     => '15px',
					'weight' => '500',
				)
			)
			. "</div>\n<!-- /wp:group -->";

		$meta = array();
		foreach (
			array(
				/* translators: %s: number of guests. */
				sprintf( __( 'Sleeps %s', 'pumpmedya-sites' ), $room[3] ),
				$room[4],
				/* translators: %s: what the window looks out on. */
				sprintf( __( '%s view', 'pumpmedya-sites' ), $room[5] ),
			) as $fact
		) {
			$meta[] = pumppress_sites_lantern_p(
				pumppress_sites_text( $fact ),
				array(
					'color' => 'subtle',
					'px'    => '13px',
				)
			);
		}

		$body = '<!-- wp:group {"style":{"spacing":{"padding":{"top":"20px","bottom":"22px","left":"22px","right":"22px"},"blockGap":"8px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group" style="padding-top:20px;padding-right:22px;padding-bottom:22px;padding-left:22px">'
			. pumppress_sites_join(
				array(
					pumppress_sites_lantern_label( $room[1] ),
					$name,
					'<!-- wp:group {"style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->' . "\n" . '<div class="wp-block-group">' . implode( "\n\n", $meta ) . "</div>\n<!-- /wp:group -->",
					pumppress_sites_lantern_dots( $room[7] ),
				)
			)
			. "</div>\n<!-- /wp:group -->";

		$out[] = pumppress_sites_lantern_card( pumppress_sites_lantern_image( $room[6], $alt ) . "\n\n" . $body, '', '0', 'lantern-room' );
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '17rem', '50', '20px' );
}

/**
 * Room rates card: the demo rates and an enquiry button.
 *
 * @param bool $overlap Pull the card up over the hero (home page).
 * @return string
 */
function pumppress_sites_lantern_rates( $overlap = false ) {
	$rates = array(
		array( __( 'Sunday to Thursday', 'pumpmedya-sites' ), __( '£165', 'pumpmedya-sites' ) ),
		array( __( 'Friday and Saturday', 'pumpmedya-sites' ), __( '£215', 'pumpmedya-sites' ) ),
		array( __( 'Per extra guest', 'pumpmedya-sites' ), __( '£35', 'pumpmedya-sites' ) ),
	);

	$items = array();
	foreach ( $rates as $rate ) {
		$items[] = '<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group">' . pumppress_sites_lantern_label( $rate[0], 'subtle', '0.18em' ) . "\n\n"
			. pumppress_sites_lantern_p(
				pumppress_sites_text( $rate[1] ),
				array(
					'color' => 'accent-light',
					'font'  => 'display',
					'px'    => '32px',
					'line'  => '1',
				)
			)
			. "</div>\n<!-- /wp:group -->";
	}

	$row = '<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->' . "\n"
		. '<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"bottom"}} -->' . "\n"
		. '<div class="wp-block-group">' . implode( "\n\n", $items ) . "</div>\n<!-- /wp:group -->\n\n"
		. pumppress_sites_buttons( array( pumppress_sites_lantern_button( __( 'Enquire', 'pumpmedya-sites' ), pumppress_sites_lantern_url( 'book' ), 'large' ) ), '0' )
		. "</div>\n<!-- /wp:group -->";

	$note = pumppress_sites_lantern_p(
		esc_html__( 'Demo pricing: £165 Sunday to Thursday, £215 Friday and Saturday, £35 per extra guest. Breakfast included. Not a live booking engine.', 'pumpmedya-sites' ),
		array(
			'color' => 'subtle',
			'px'    => '12px',
		)
	);

	return '<!-- wp:group {"className":"lantern-rates' . ( $overlap ? ' lantern-rates-overlap' : '' ) . '","style":{"border":{"color":"var:preset|color|line","width":"1px","style":"solid","radius":"10px"},"spacing":{"padding":{"top":"20px","bottom":"16px","left":"22px","right":"22px"},"blockGap":"14px"},"shadow":"0 30px 80px -30px #000000cc"},"backgroundColor":"surface","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group lantern-rates' . ( $overlap ? ' lantern-rates-overlap' : '' ) . ' has-border-color has-surface-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:solid;border-width:1px;border-radius:10px;padding-top:20px;padding-right:22px;padding-bottom:16px;padding-left:22px;box-shadow:0 30px 80px -30px #000000cc">'
		. $row . "\n\n" . $note
		. "</div>\n<!-- /wp:group -->";
}

/**
 * Tonight's set menu card.
 *
 * @return string
 */
function pumppress_sites_lantern_tonight() {
	$head = '<!-- wp:group {"style":{"border":{"bottom":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"bottom":"14px"},"blockGap":"12px"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->' . "\n"
		. '<div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-style:solid;border-bottom-width:1px;padding-bottom:14px">'
		. pumppress_sites_lantern_p(
			esc_html__( 'Tonight in the restaurant', 'pumpmedya-sites' ),
			array(
				'color' => 'contrast',
				'font'  => 'display',
				'px'    => '26px',
				'line'  => '1.2',
			)
		) . "\n\n"
		. pumppress_sites_lantern_p(
			esc_html__( '£58 for three courses', 'pumpmedya-sites' ),
			array(
				'color' => 'accent-light',
				'size'  => 'medium',
			)
		)
		. "</div>\n<!-- /wp:group -->";

	$courses = array(
		array( __( 'Starter', 'pumpmedya-sites' ), __( 'Cured Ullswater trout, pickled cucumber, brown butter', 'pumpmedya-sites' ) ),
		array( __( 'Main', 'pumpmedya-sites' ), __( 'Herdwick lamb, braised shoulder and loin, ewe curd, wild garlic', 'pumpmedya-sites' ) ),
		array( __( 'Pudding', 'pumpmedya-sites' ), __( 'Damson soufflé, Grasmere gingerbread ice cream', 'pumpmedya-sites' ) ),
	);

	$list = array();
	foreach ( $courses as $course ) {
		$list[] = '<!-- wp:group {"style":{"spacing":{"blockGap":"2px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group">' . pumppress_sites_lantern_label( $course[0], 'accent' ) . "\n\n"
			. pumppress_sites_lantern_p(
				pumppress_sites_text( $course[1] ),
				array(
					'color' => 'contrast',
					'font'  => 'display',
					'px'    => '21px',
					'line'  => '1.3',
				)
			)
			. "</div>\n<!-- /wp:group -->";
	}

	$inner = pumppress_sites_join(
		array(
			$head,
			'<!-- wp:group {"style":{"spacing":{"blockGap":"14px","margin":{"top":"18px"}}},"layout":{"type":"default"}} -->' . "\n" . '<div class="wp-block-group" style="margin-top:18px">' . implode( "\n\n", $list ) . "</div>\n<!-- /wp:group -->",
			pumppress_sites_lantern_p(
				esc_html__( 'A vegetarian menu runs alongside every night; tell us when you book.', 'pumpmedya-sites' ),
				array(
					'color' => 'muted',
					'px'    => '14px',
				)
			),
			pumppress_sites_lantern_p(
				esc_html__( 'Served 18:30 to 21:00. Residents have a table held; non-residents please book.', 'pumpmedya-sites' ),
				array(
					'color' => 'subtle',
					'px'    => '13px',
				)
			),
			pumppress_sites_buttons( array( pumppress_sites_lantern_button( __( 'Book a table', 'pumpmedya-sites' ), pumppress_sites_lantern_url( 'book' ), 'ghost' ) ), '30' ),
		)
	);

	return '<!-- wp:group {"style":{"color":{"gradient":"linear-gradient(160deg,#262a31 0%,#1d2026 100%)"},"border":{"color":"#e5a23c4d","width":"1px","style":"solid","radius":"10px"},"spacing":{"padding":{"top":"30px","bottom":"30px","left":"32px","right":"32px"},"blockGap":"10px"},"shadow":"0 0 60px -20px #e5a23c59"},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group has-border-color has-background" style="border-color:#e5a23c4d;border-style:solid;border-width:1px;border-radius:10px;background:linear-gradient(160deg,#262a31 0%,#1d2026 100%);padding-top:30px;padding-right:32px;padding-bottom:30px;padding-left:32px;box-shadow:0 0 60px -20px #e5a23c59">'
		. $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Walks from the door, on the paper ground.
 *
 * @return string
 */
function pumppress_sites_lantern_walks() {
	$walks = array(
		array( __( 'Rydal Water and Loughrigg Terrace', 'pumpmedya-sites' ), __( '1 h 45', 'pumpmedya-sites' ), __( 'Easy', 'pumpmedya-sites' ), __( 'Out of the back gate, along the beck and round the lake. Coffin route on the way home.', 'pumpmedya-sites' ) ),
		array( __( 'Helm Crag, the Lion and the Lamb', 'pumpmedya-sites' ), __( '2 h 30', 'pumpmedya-sites' ), __( 'Moderate', 'pumpmedya-sites' ), __( 'A short, steep classic straight from the village. The summit rocks are optional.', 'pumpmedya-sites' ) ),
		array( __( 'Fairfield Horseshoe', 'pumpmedya-sites' ), __( '6 h', 'pumpmedya-sites' ), __( 'Hard', 'pumpmedya-sites' ), __( 'Eight tops in a ring above the valley. We will pack lunch and have a bath run for your return.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $walks as $walk ) {
		$out[] = '<!-- wp:group {"className":"lantern-walk","style":{"border":{"right":{"color":"#0000001f","style":"solid","width":"1px"},"bottom":{"color":"#0000001f","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"28px","bottom":"30px","left":"24px","right":"24px"},"blockGap":"10px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group lantern-walk" style="border-right-color:#0000001f;border-right-style:solid;border-right-width:1px;border-bottom-color:#0000001f;border-bottom-style:solid;border-bottom-width:1px;padding-top:28px;padding-right:24px;padding-bottom:30px;padding-left:24px">'
			. pumppress_sites_join(
				array(
					pumppress_sites_lantern_label( $walk[2], 'lake-deep', '0.18em' ),
					'<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"26px"}}} -->' . "\n" . '<h3 class="wp-block-heading" style="font-size:26px">' . pumppress_sites_text( $walk[0] ) . "</h3>\n<!-- /wp:heading -->",
					pumppress_sites_lantern_p(
						pumppress_sites_text( $walk[1] ),
						array(
							'color' => 'accent-deep',
							'font'  => 'display',
							'px'    => '20px',
						)
					),
					pumppress_sites_paragraph( pumppress_sites_text( $walk[3] ), 'ink-soft', 'small' ),
				)
			)
			. "</div>\n<!-- /wp:group -->";
	}

	return '<!-- wp:group {"className":"lantern-walks","style":{"border":{"top":{"color":"#0000001f","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->' . "
"
		. '<div class="wp-block-group lantern-walks" style="border-top-color:#0000001f;border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--50)">' . pumppress_sites_grid( implode( "

", $out ), 3, '16rem', '', '0' ) . "</div>
<!-- /wp:group -->";
}

/**
 * Guest reviews as quote cards.
 *
 * @return string
 */
function pumppress_sites_lantern_reviews() {
	$reviews = array(
		array( __( 'Candles on every table, a fire that was lit before we asked, and a bath with a view of the fell. We booked the same room for February before we left.', 'pumpmedya-sites' ), __( 'Hannah, Leeds', 'pumpmedya-sites' ) ),
		array( __( 'The dog was greeted before we were, which is exactly right. Breakfast was the best of the trip and the walk notes were spot on.', 'pumpmedya-sites' ), __( 'Tom and Bea, Bristol', 'pumpmedya-sites' ) ),
		array( __( 'Nine rooms means you feel like a guest, not a number. The set menu changed every night we stayed.', 'pumpmedya-sites' ), __( 'Priya, Edinburgh', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $reviews as $review ) {
		$out[] = pumppress_sites_lantern_card(
			pumppress_sites_join(
				array(
					pumppress_sites_lantern_p(
						'“',
						array(
							'color' => 'accent',
							'font'  => 'display',
							'px'    => '60px',
							'line'  => '0.6',
						)
					),
					pumppress_sites_lantern_p(
						pumppress_sites_text( $review[0] ),
						array(
							'font' => 'display',
							'px'   => '22px',
							'line' => '1.4',
						)
					),
					pumppress_sites_lantern_p(
						pumppress_sites_text( $review[1] ),
						array(
							'color'     => 'subtle',
							'px'        => '12px',
							'spacing'   => '0.14em',
							'transform' => 'uppercase',
						)
					),
				)
			),
			'28px',
			'16px'
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '16rem', '50', '20px' );
}

/**
 * Facts strip: a big number over an uppercase line.
 *
 * @param array<int, array{0: string, 1: string}> $facts Number and line pairs.
 * @param bool                                     $paper On the light paper ground.
 * @return string
 */
function pumppress_sites_lantern_facts( array $facts, $paper = false ) {
	$out = array();
	foreach ( $facts as $fact ) {
		$out[] = '<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|accent","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"14px"},"blockGap":"8px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--accent);border-top-style:solid;border-top-width:1px;padding-top:14px">'
			. pumppress_sites_lantern_p(
				pumppress_sites_text( $fact[0] ),
				array(
					'color' => $paper ? 'accent-deep' : 'accent-light',
					'font'  => 'display',
					'px'    => '40px',
					'line'  => '1',
				)
			) . "\n\n"
			. pumppress_sites_lantern_p(
				pumppress_sites_text( $fact[1] ),
				array(
					'color'     => $paper ? 'ink-soft' : 'subtle',
					'px'        => '13px',
					'spacing'   => '0.1em',
					'transform' => 'uppercase',
				)
			)
			. "</div>\n<!-- /wp:group -->";
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 4, '9rem', '50', '20px' );
}

/**
 * Photo and text side by side.
 *
 * @param string $file  Image file.
 * @param string $alt   Alt text.
 * @param string $text  Text blocks.
 * @param bool   $flip  Photo on the right.
 * @return string
 */
function pumppress_sites_lantern_split( $file, $alt, $text, $flip = false ) {
	$image = pumppress_sites_lantern_image( $file, $alt, '4/3', '10px' );
	return $flip ? pumppress_sites_columns( $text, $image, '50%', 'center' ) : pumppress_sites_columns( $image, $text, '50%', 'center' );
}

/**
 * The gallery.
 *
 * @return array<int, array{0: string, 1: string, 2: string}> Category, caption, image file.
 */
function pumppress_sites_lantern_gallery() {
	$rooms = __( 'Rooms', 'pumpmedya-sites' );
	$views = __( 'Views', 'pumpmedya-sites' );
	$food  = __( 'Food', 'pumpmedya-sites' );

	return array(
		array( $rooms, __( 'Copper bath at the window', 'pumpmedya-sites' ), 'room-fairfield.svg' ),
		array( $views, __( 'Rydal Water at dusk', 'pumpmedya-sites' ), 'rydal-water.svg' ),
		array( $food, __( 'The restaurant at night', 'pumpmedya-sites' ), 'restaurant.svg' ),
		array( $rooms, __( 'Loughrigg room', 'pumpmedya-sites' ), 'room-loughrigg.svg' ),
		array( $food, __( 'Plating the lamb', 'pumpmedya-sites' ), 'plating.svg' ),
		array( $views, __( 'Mist over the valley', 'pumpmedya-sites' ), 'valley-mist.svg' ),
		array( $rooms, __( 'Rydal Water suite', 'pumpmedya-sites' ), 'room-rydal-water.svg' ),
		array( $food, __( 'Breakfast', 'pumpmedya-sites' ), 'breakfast.svg' ),
		array( $views, __( 'Walking above Grasmere', 'pumpmedya-sites' ), 'walking.svg' ),
		array( $rooms, __( 'The Loft', 'pumpmedya-sites' ), 'room-loft.svg' ),
		array( $food, __( 'The bar', 'pumpmedya-sites' ), 'bar.svg' ),
		array( $views, __( 'Ullswater in the evening', 'pumpmedya-sites' ), 'ullswater.svg' ),
	);
}

/**
 * Gallery cards: the picture with its category and caption over a dark fade.
 *
 * @return string
 */
function pumppress_sites_lantern_gallery_cards() {
	$gradient = 'linear-gradient(0deg,rgba(21,23,27,0.85) 0%,rgba(21,23,27,0) 45%)';
	$out      = array();
	foreach ( pumppress_sites_lantern_gallery() as $photo ) {
		$url   = pumppress_sites_lantern_img( $photo[2] );
		$inner = pumppress_sites_lantern_label( $photo[0], 'accent-light' ) . "\n\n"
			. pumppress_sites_lantern_p(
				pumppress_sites_text( $photo[1] ),
				array(
					'color' => 'contrast',
					'px'    => '13px',
				)
			);

		$out[] = '<!-- wp:cover {"url":' . wp_json_encode( $url, JSON_UNESCAPED_SLASHES ) . ',"alt":' . wp_json_encode( $photo[1], JSON_UNESCAPED_UNICODE ) . ',"minHeight":290,"customGradient":"' . $gradient . '","contentPosition":"bottom left","className":"lantern-photo","style":{"spacing":{"padding":{"top":"16px","bottom":"14px","left":"16px","right":"16px"}}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-cover has-custom-content-position is-position-bottom-left lantern-photo" style="padding-top:16px;padding-right:16px;padding-bottom:14px;padding-left:16px;min-height:290px"><img class="wp-block-cover__image-background" alt="' . pumppress_sites_alt( $photo[1] ) . '" src="' . esc_url( $url ) . '" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient" style="background:' . $gradient . '"></span><div class="wp-block-cover__inner-container">'
			. "<!-- wp:group {\"style\":{\"spacing\":{\"blockGap\":\"2px\"}},\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group\">" . $inner . "</div>\n<!-- /wp:group -->"
			. "</div></div>\n<!-- /wp:cover -->";
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '16rem', '', '14px' );
}
