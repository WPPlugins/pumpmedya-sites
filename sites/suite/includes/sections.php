<?php
/**
 * The Aldwick: content and Suite specific sections used by the Suite patterns.
 *
 * Generic pieces (sections, headings, buttons, grids, columns, images) come
 * from the shared library in includes/blocks.php; this file holds only the
 * hotel's content and its colour choices. Everything returns block markup in
 * the form the block editor saves, so a page opened and saved in the editor
 * without changes keeps the same content. Text is translatable and escaped
 * here; the patterns print the result.
 *
 * The Aldwick is a fictional business. Every room, rate, person and number is
 * invented for the demo.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

if ( function_exists( 'pumppress_sites_suite_rooms' ) ) {
	return;
}

/**
 * Phone number shown on the site.
 *
 * @return string
 */
function pumppress_sites_suite_phone() {
	return '01273 040 918';
}

/**
 * Phone link.
 *
 * @return string
 */
function pumppress_sites_suite_phone_href() {
	return 'tel:+441273040918';
}

/**
 * Email address shown on the site.
 *
 * @return string
 */
function pumppress_sites_suite_email() {
	return 'stay@thealdwick.example';
}

/**
 * Postal address.
 *
 * @return string
 */
function pumppress_sites_suite_address() {
	return __( '14 to 16 Regency Square, Brighton BN1 2FG', 'pumpmedya-sites' );
}

/**
 * URL of an imported Suite page.
 *
 * @param string $page Page slug from site.json.
 * @return string
 */
function pumppress_sites_suite_url( $page ) {
	return pumppress_sites_page_url( 'suite', $page );
}

/**
 * Image block for a Suite image.
 *
 * @param string $file   File in images/.
 * @param string $alt    Alt text.
 * @param string $ratio  Aspect ratio.
 * @param string $radius Border radius or ''.
 * @return string
 */
function pumppress_sites_suite_image( $file, $alt, $ratio = '4/3', $radius = '' ) {
	return pumppress_sites_image( 'suite', $file, $alt, $ratio, $radius );
}

/**
 * Paragraph with palette colour, font and custom typography.
 *
 * @param string $text Text, or HTML when $args['html'] is true.
 * @param array  $args {
 *     Optional.
 *
 *     @type bool   $html    Text is already escaped HTML.
 *     @type string $color   Palette slug for the text.
 *     @type string $size    Font size preset slug.
 *     @type string $px      Custom font size.
 *     @type string $weight  Font weight.
 *     @type string $track   Letter spacing.
 *     @type string $lh      Line height.
 *     @type bool   $upper   Uppercase.
 *     @type bool   $display Display font family.
 *     @type string $align   Text alignment.
 * }
 * @return string
 */
function pumppress_sites_suite_p( $text, array $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'html'    => false,
			'color'   => '',
			'size'    => '',
			'px'      => '',
			'weight'  => '',
			'track'   => '',
			'lh'      => '',
			'upper'   => false,
			'display' => false,
			'align'   => '',
		)
	);

	$typo = array();
	$css  = array();
	if ( $args['px'] ) {
		$typo[] = '"fontSize":"' . $args['px'] . '"';
		$css[]  = 'font-size:' . $args['px'];
	}
	if ( $args['upper'] ) {
		$typo[] = '"textTransform":"uppercase"';
	}
	if ( $args['track'] ) {
		$typo[] = '"letterSpacing":"' . $args['track'] . '"';
	}
	if ( $args['weight'] ) {
		$typo[] = '"fontWeight":"' . $args['weight'] . '"';
		$css[]  = 'font-weight:' . $args['weight'];
	}
	if ( $args['track'] ) {
		$css[] = 'letter-spacing:' . $args['track'];
	}
	if ( $args['lh'] ) {
		$typo[] = '"lineHeight":"' . $args['lh'] . '"';
		$css[]  = 'line-height:' . $args['lh'];
	}
	if ( $args['upper'] ) {
		$css[] = 'text-transform:uppercase';
	}
	if ( $args['align'] ) {
		$typo[] = '"textAlign":"' . $args['align'] . '"';
	}

	$attrs = array();
	$class = array();
	if ( $args['align'] ) {
		$class[] = 'has-text-align-' . $args['align'];
	}
	if ( $typo ) {
		$attrs[] = '"style":{"typography":{' . implode( ',', $typo ) . '}}';
	}
	if ( $args['color'] ) {
		$attrs[] = '"textColor":"' . $args['color'] . '"';
	}
	if ( $args['size'] ) {
		$attrs[] = '"fontSize":"' . $args['size'] . '"';
	}
	if ( $args['display'] ) {
		$attrs[] = '"fontFamily":"display"';
	}
	if ( $args['color'] ) {
		$class[] = 'has-' . $args['color'] . '-color has-text-color';
	}
	if ( $args['display'] ) {
		$class[] = 'has-display-font-family';
	}
	if ( $args['size'] ) {
		$class[] = 'has-' . $args['size'] . '-font-size';
	}

	$body = $args['html'] ? $text : pumppress_sites_text( $text );
	$open = $attrs ? ' {' . implode( ',', $attrs ) . '}' : '';
	$cls  = $class ? ' class="' . implode( ' ', $class ) . '"' : '';
	$sty  = $css ? ' style="' . implode( ';', $css ) . '"' : '';

	return "<!-- wp:paragraph{$open} -->\n<p{$cls}{$sty}>" . $body . "</p>\n<!-- /wp:paragraph -->";
}

/**
 * Small uppercase label, 11px, wide tracked.
 *
 * @param string $text  Text.
 * @param string $color Palette slug.
 * @return string
 */
function pumppress_sites_suite_label( $text, $color = 'subtle' ) {
	return pumppress_sites_suite_p(
		$text,
		array(
			'color'  => $color,
			'px'     => '11px',
			'weight' => '600',
			'track'  => '0.2em',
			'upper'  => true,
		)
	);
}

/**
 * Heading with custom size and colour.
 *
 * @param string $html  Heading HTML, already escaped.
 * @param int    $level Level.
 * @param string $px    Custom font size or ''.
 * @param string $color Palette slug or ''.
 * @return string
 */
function pumppress_sites_suite_h( $html, $level = 3, $px = '', $color = '' ) {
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
	$open = $attrs ? ' {' . implode( ',', $attrs ) . '}' : '';
	$sty  = $px ? ' style="font-size:' . $px . '"' : '';

	return "<!-- wp:heading{$open} -->\n<h{$level} class=\"" . implode( ' ', $class ) . "\"{$sty}>" . $html . "</h{$level}>\n<!-- /wp:heading -->";
}

/**
 * Heading text with italic brass words, the way the hero headline ends.
 *
 * @param string $text     Text before the emphasis.
 * @param string $emphasis Emphasised words.
 * @return string HTML.
 */
function pumppress_sites_suite_em( $text, $emphasis ) {
	return pumppress_sites_text( $text ) . ' <mark style="background-color:transparent" class="has-inline-color has-accent-deep-color"><em>' . pumppress_sites_text( $emphasis ) . '</em></mark>';
}

/**
 * Eyebrow: uppercase label with the brass hairline in front (style.css).
 *
 * @param string $text Text.
 * @return string
 */
function pumppress_sites_suite_eyebrow( $text ) {
	return '<!-- wp:group {"className":"suite-eyebrow","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group suite-eyebrow">'
		. pumppress_sites_suite_p(
			$text,
			array(
				'color'  => 'muted',
				'px'     => '12px',
				'weight' => '600',
				'track'  => '0.2em',
				'upper'  => true,
			)
		)
		. "</div>\n<!-- /wp:group -->";
}

/**
 * A group of blocks with a vertical gap (default layout).
 *
 * @param string $inner   Inner blocks.
 * @param string $gap     Block gap.
 * @param string $class   Extra class or ''.
 * @param string $anchor  HTML anchor or ''.
 * @return string
 */
function pumppress_sites_suite_stack( $inner, $gap = '12px', $class = '', $anchor = '' ) {
	$attrs = ( $class ? '"className":"' . $class . '",' : '' ) . '"style":{"spacing":{"blockGap":"' . $gap . '"}},"layout":{"type":"default"}' . ( $anchor ? ',"anchor":"' . $anchor . '"' : '' );
	return '<!-- wp:group {' . $attrs . "} -->\n"
		. '<div class="wp-block-group' . ( $class ? ' ' . $class : '' ) . '"' . ( $anchor ? ' id="' . esc_attr( $anchor ) . '"' : '' ) . '>' . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Flex row: items on one line, spread apart, wrapping on narrow screens.
 *
 * @param string $inner Inner blocks.
 * @param string $gap   Block gap.
 * @param bool   $wrap  Allow wrapping.
 * @return string
 */
function pumppress_sites_suite_row( $inner, $gap = '16px', $wrap = true ) {
	return '<!-- wp:group {"style":{"spacing":{"blockGap":"' . $gap . '"}},"layout":{"type":"flex","flexWrap":"' . ( $wrap ? 'wrap' : 'nowrap' ) . '","justifyContent":"space-between","verticalAlignment":"bottom"}} -->' . "\n"
		. '<div class="wp-block-group">' . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Bordered card.
 *
 * @param string $inner Inner blocks.
 * @param string $pad   Padding in px (one value for all sides) or ''.
 * @param string $class Extra class or ''.
 * @param string $gap   Block gap.
 * @return string
 */
function pumppress_sites_suite_card( $inner, $pad = '26px', $class = '', $gap = '12px' ) {
	$spacing = ( $pad ? '"padding":{"top":"' . $pad . '","bottom":"' . $pad . '","left":"' . $pad . '","right":"' . $pad . '"},' : '' ) . '"blockGap":"' . $gap . '"';
	$padcss  = $pad ? ';padding-top:' . $pad . ';padding-right:' . $pad . ';padding-bottom:' . $pad . ';padding-left:' . $pad : '';

	return '<!-- wp:group {' . ( $class ? '"className":"' . $class . '",' : '' ) . '"style":{"border":{"color":"var:preset|color|line","width":"1px","style":"solid"},"spacing":{' . $spacing . '}},"backgroundColor":"paper","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group' . ( $class ? ' ' . $class : '' ) . ' has-border-color has-paper-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:solid;border-width:1px' . $padcss . '">'
		. $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Suite button styles on top of the shared button.
 *
 * @param string $text  Label.
 * @param string $url   Link.
 * @param string $style ink (default), line (outline), brass, ivory or ghost (light outline on the dark band).
 * @return string
 */
function pumppress_sites_suite_button( $text, $url, $style = 'ink' ) {
	$styles = array(
		'ink'   => array(),
		'line'  => array( 'outline' => true ),
		'brass' => array(
			'background' => 'accent',
			'color'      => 'contrast',
		),
		'ivory' => array(
			'background' => 'base',
			'color'      => 'contrast',
		),
		'ghost' => array(
			'color'   => 'base',
			'outline' => true,
			'border'  => '#f5f1ea73',
		),
	);

	return pumppress_sites_button( $text, $url, isset( $styles[ $style ] ) ? $styles[ $style ] : array() );
}

/**
 * Section heading: eyebrow in a narrow left column, heading and lead on the
 * right.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   Heading HTML, already escaped.
 * @param string $lead    Lead or ''.
 * @return string
 */
function pumppress_sites_suite_head( $eyebrow, $title, $lead = '' ) {
	$right = pumppress_sites_suite_stack(
		pumppress_sites_join(
			array(
				pumppress_sites_suite_h( $title, 2 ),
				$lead ? pumppress_sites_lead( $lead ) : '',
			)
		),
		'18px',
		'suite-head-body'
	);

	return pumppress_sites_columns( pumppress_sites_suite_eyebrow( $eyebrow ), $right, '18%' );
}

/**
 * Eyebrow, heading and lead stacked, for split sections.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   Heading.
 * @param string $lead    Lead or ''.
 * @return string
 */
function pumppress_sites_suite_intro( $eyebrow, $title, $lead = '' ) {
	return pumppress_sites_join(
		array(
			pumppress_sites_suite_eyebrow( $eyebrow ),
			pumppress_sites_suite_h( pumppress_sites_text( $title ), 2 ),
			$lead ? pumppress_sites_lead( $lead ) : '',
		)
	);
}

/**
 * Ivory page header for inner pages, with the brass rule under it.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   H1.
 * @param string $lead    Lead.
 * @return string
 */
function pumppress_sites_suite_page_header( $eyebrow, $title, $lead ) {
	$inner = pumppress_sites_join(
		array(
			pumppress_sites_suite_eyebrow( $eyebrow ),
			pumppress_sites_suite_h( pumppress_sites_text( $title ), 1, 'clamp(38px, 4.2vw, 60px)' ),
			pumppress_sites_lead( $lead ),
		)
	);

	return '<!-- wp:group {"align":"full","className":"suite-page","style":{"border":{"bottom":{"color":"var:preset|color|accent","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull suite-page has-surface-background-color has-background" style="border-bottom-color:var(--wp--preset--color--accent);border-bottom-style:solid;border-bottom-width:1px;margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">'
		. "<!-- wp:group {\"align\":\"wide\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group alignwide\">" . $inner . "</div>\n<!-- /wp:group -->"
		. "</div>\n<!-- /wp:group -->";
}

/**
 * Dark closing band with a heading, a line and two buttons.
 *
 * @param string $title  Heading.
 * @param string $text   Line under the heading.
 * @param string $label  First button label.
 * @param string $page   First button page slug.
 * @return string
 */
function pumppress_sites_suite_band( $title, $text, $label = '', $page = 'contact' ) {
	if ( '' === $label ) {
		$label = __( 'Book a room', 'pumpmedya-sites' );
	}

	$left = pumppress_sites_suite_stack(
		pumppress_sites_join(
			array(
				pumppress_sites_suite_h( pumppress_sites_text( $title ), 2 ),
				pumppress_sites_suite_p( $text, array( 'color' => 'on-deep' ) ),
			)
		),
		'12px',
		'suite-band-text'
	);

	$inner = '<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"28px"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->' . "\n"
		. '<div class="wp-block-group alignwide">' . $left . "\n\n"
		. pumppress_sites_buttons(
			array(
				pumppress_sites_suite_button( $label, pumppress_sites_suite_url( $page ), 'ivory' ),
				pumppress_sites_suite_button( pumppress_sites_suite_phone(), pumppress_sites_suite_phone_href(), 'ghost' ),
			),
			'0'
		)
		. "</div>\n<!-- /wp:group -->";

	return '<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"backgroundColor":"deep","textColor":"base","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull has-base-color has-deep-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">' . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Buttons row under a section.
 *
 * @param string $label Label.
 * @param string $url   Link.
 * @return string
 */
function pumppress_sites_suite_more( $label, $url ) {
	return pumppress_sites_buttons( array( pumppress_sites_suite_button( $label, $url, 'line' ) ), '50' );
}

/**
 * The rooms.
 *
 * @return array<int, array<string, mixed>>
 */
function pumppress_sites_suite_rooms() {
	return array(
		array(
			'slug'     => 'snug',
			'name'     => __( 'Snug Double', 'pumpmedya-sites' ),
			'category' => __( 'Second and third floor, rear', 'pumpmedya-sites' ),
			'from'     => 145,
			'sleeps'   => 2,
			'size'     => __( '16 m2', 'pumpmedya-sites' ),
			'bed'      => __( 'Double, 135 cm', 'pumpmedya-sites' ),
			'view'     => __( 'Rooftops and the Downs', 'pumpmedya-sites' ),
			'blurb'    => __( 'The smallest rooms in the house and the quietest, tucked at the back away from the seafront road. Everything the larger rooms have, in less floor.', 'pumpmedya-sites' ),
			'features' => array( __( 'Walk-in shower', 'pumpmedya-sites' ), __( 'Roberts radio', 'pumpmedya-sites' ), __( 'Blackout shutters', 'pumpmedya-sites' ), __( 'Tea tray restocked daily', 'pumpmedya-sites' ) ),
			'img'      => 'snug-double.svg',
		),
		array(
			'slug'     => 'regency',
			'name'     => __( 'Regency Double', 'pumpmedya-sites' ),
			'category' => __( 'First and second floor, side', 'pumpmedya-sites' ),
			'from'     => 185,
			'sleeps'   => 2,
			'size'     => __( '22 m2', 'pumpmedya-sites' ),
			'bed'      => __( 'King, 150 cm', 'pumpmedya-sites' ),
			'view'     => __( 'Regency Square gardens', 'pumpmedya-sites' ),
			'blurb'    => __( 'Original 1824 sash windows onto the square, restored shutters, and a marble bathroom put in during the 2016 refurbishment.', 'pumpmedya-sites' ),
			'features' => array( __( 'Bath and separate shower', 'pumpmedya-sites' ), __( 'Writing desk', 'pumpmedya-sites' ), __( 'Coffee machine', 'pumpmedya-sites' ), __( 'Two armchairs', 'pumpmedya-sites' ) ),
			'img'      => 'regency-double.svg',
		),
		array(
			'slug'     => 'sea-view',
			'name'     => __( 'Sea View King', 'pumpmedya-sites' ),
			'category' => __( 'First to third floor, front', 'pumpmedya-sites' ),
			'from'     => 225,
			'sleeps'   => 2,
			'size'     => __( '26 m2', 'pumpmedya-sites' ),
			'bed'      => __( 'Super king, 180 cm', 'pumpmedya-sites' ),
			'view'     => __( 'Straight out to the Channel', 'pumpmedya-sites' ),
			'blurb'    => __( 'Front of the house, window the full width of the room, nothing between you and the water but the promenade. Secondary glazing keeps the road out of it.', 'pumpmedya-sites' ),
			'features' => array( __( 'Freestanding bath', 'pumpmedya-sites' ), __( 'Window seat', 'pumpmedya-sites' ), __( 'Robes and slippers', 'pumpmedya-sites' ), __( 'Spa access included', 'pumpmedya-sites' ) ),
			'img'      => 'sea-view-king.svg',
		),
		array(
			'slug'     => 'balcony-suite',
			'name'     => __( 'Balcony Suite', 'pumpmedya-sites' ),
			'category' => __( 'First floor, front, two only', 'pumpmedya-sites' ),
			'from'     => 315,
			'sleeps'   => 3,
			'size'     => __( '38 m2', 'pumpmedya-sites' ),
			'bed'      => __( 'Super king plus a sofa bed', 'pumpmedya-sites' ),
			'view'     => __( 'Sea, from your own balcony', 'pumpmedya-sites' ),
			'blurb'    => __( 'The two best rooms in the building, on the first floor, with the wrought iron balcony and a separate sitting room. Two people fit comfortably and three fit fine.', 'pumpmedya-sites' ),
			'features' => array( __( 'Private balcony', 'pumpmedya-sites' ), __( 'Separate sitting room', 'pumpmedya-sites' ), __( 'Freestanding bath', 'pumpmedya-sites' ), __( 'Spa access included', 'pumpmedya-sites' ) ),
			'img'      => 'balcony-suite.svg',
		),
		array(
			'slug'     => 'attic',
			'name'     => __( 'The Attic', 'pumpmedya-sites' ),
			'category' => __( 'Fourth floor, one room only', 'pumpmedya-sites' ),
			'from'     => 265,
			'sleeps'   => 2,
			'size'     => __( '30 m2', 'pumpmedya-sites' ),
			'bed'      => __( 'King, 150 cm', 'pumpmedya-sites' ),
			'view'     => __( 'Sea through a dormer, sky through a roof light', 'pumpmedya-sites' ),
			'blurb'    => __( 'The old servants floor, opened up into one room under the beams. Stairs only above the third floor, and worth the climb.', 'pumpmedya-sites' ),
			'features' => array( __( 'Beamed ceiling', 'pumpmedya-sites' ), __( 'Roof light over the bed', 'pumpmedya-sites' ), __( 'Walk-in shower', 'pumpmedya-sites' ), __( 'Record player and a shelf of records', 'pumpmedya-sites' ) ),
			'img'      => 'the-attic.svg',
		),
		array(
			'slug'     => 'twin',
			'name'     => __( 'Regency Twin', 'pumpmedya-sites' ),
			'category' => __( 'Second floor, side', 'pumpmedya-sites' ),
			'from'     => 205,
			'sleeps'   => 4,
			'size'     => __( '32 m2', 'pumpmedya-sites' ),
			'bed'      => __( 'Two doubles', 'pumpmedya-sites' ),
			'view'     => __( 'Regency Square gardens', 'pumpmedya-sites' ),
			'blurb'    => __( 'Two full doubles in one room rather than a bunk in the corner, which is why families and two couples both book it.', 'pumpmedya-sites' ),
			'features' => array( __( 'Bath and shower', 'pumpmedya-sites' ), __( 'Cots free of charge', 'pumpmedya-sites' ), __( 'Interconnects with the Snug next door', 'pumpmedya-sites' ), __( 'Extra towels as standard', 'pumpmedya-sites' ) ),
			'img'      => 'regency-twin.svg',
		),
	);
}

/**
 * "from £145" style rate.
 *
 * @param int $from Nightly rate.
 * @return string
 */
function pumppress_sites_suite_from( $from ) {
	/* translators: %s: nightly rate in pounds. */
	return sprintf( __( 'from £%s', 'pumpmedya-sites' ), $from );
}

/**
 * "Sleeps 2" label.
 *
 * @param int $sleeps Guests.
 * @return string
 */
function pumppress_sites_suite_sleeps( $sleeps ) {
	/* translators: %s: number of guests. */
	return sprintf( __( 'Sleeps %s', 'pumpmedya-sites' ), $sleeps );
}

/**
 * Room cards for the home page: picture, name and rate, facts and blurb.
 *
 * @param int $count Number of rooms from the top.
 * @return string
 */
function pumppress_sites_suite_room_cards( $count = 4 ) {
	$out = array();
	foreach ( array_slice( pumppress_sites_suite_rooms(), 0, $count ) as $room ) {
		$top = '<!-- wp:group {"style":{"border":{"bottom":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"bottom":"10px"},"blockGap":"16px"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->' . "\n"
			. '<div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-style:solid;border-bottom-width:1px;padding-bottom:10px">'
			. pumppress_sites_suite_h( pumppress_sites_text( $room['name'] ), 3 ) . "\n\n"
			. pumppress_sites_suite_p(
				pumppress_sites_suite_from( $room['from'] ),
				array(
					'color'  => 'accent-deep',
					'px'     => '13px',
					'weight' => '600',
					'track'  => '0.14em',
					'upper'  => true,
				)
			)
			. "</div>\n<!-- /wp:group -->";

		$meta = '<!-- wp:group {"style":{"spacing":{"blockGap":"18px"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->' . "\n"
			. '<div class="wp-block-group">'
			. pumppress_sites_join(
				array(
					pumppress_sites_suite_p( $room['size'], array( 'color' => 'subtle', 'px' => '13px', 'track' => '0.06em' ) ),
					pumppress_sites_suite_p( pumppress_sites_suite_sleeps( $room['sleeps'] ), array( 'color' => 'subtle', 'px' => '13px', 'track' => '0.06em' ) ),
					pumppress_sites_suite_p( $room['view'], array( 'color' => 'subtle', 'px' => '13px', 'track' => '0.06em' ) ),
				)
			)
			. "</div>\n<!-- /wp:group -->";

		$out[] = pumppress_sites_suite_stack(
			pumppress_sites_join(
				array(
					pumppress_sites_suite_image( $room['img'], $room['name'], '3/2' ),
					$top,
					$meta,
					pumppress_sites_paragraph( pumppress_sites_text( $room['blurb'] ), 'muted', 'small' ),
				)
			),
			'14px'
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 2, '20rem', '50', 'var:preset|spacing|50' );
}

/**
 * Price list: name on the left (with an optional small note), price on the
 * right, hairline under every row.
 *
 * @param array<int, array{0: string, 1: string, 2: string}> $rows Name, note, price.
 * @return string
 */
function pumppress_sites_suite_list( array $rows ) {
	$out = array();
	foreach ( $rows as $row ) {
		$name  = pumppress_sites_text( $row[0] ) . ( $row[1] ? ' <mark style="background-color:transparent" class="has-inline-color has-subtle-color">' . pumppress_sites_text( $row[1] ) . '</mark>' : '' );
		$out[] = '<!-- wp:group {"style":{"border":{"bottom":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"11px","bottom":"11px"},"blockGap":"16px"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->' . "\n"
			. '<div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-style:solid;border-bottom-width:1px;padding-top:11px;padding-bottom:11px">'
			. pumppress_sites_suite_p( $name, array( 'html' => true, 'color' => 'muted', 'size' => 'small' ) ) . "\n\n"
			. pumppress_sites_suite_p( $row[2], array( 'size' => 'small', 'weight' => '600' ) )
			. "</div>\n<!-- /wp:group -->";
	}

	return '<!-- wp:group {"className":"suite-list","style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"blockGap":"0","margin":{"top":"20px"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group suite-list" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;margin-top:20px">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * Spa: introduction and treatments.
 *
 * @return array{intro: string, treatments: array<int, array{0: string, 1: string, 2: string}>}
 */
function pumppress_sites_suite_spa() {
	return array(
		'intro'      => __( 'Four treatment rooms, a hammam and a small hydro pool in the vaulted basement, open to residents from seven in the morning until nine at night. Non residents can book treatments Tuesday to Sunday.', 'pumpmedya-sites' ),
		'treatments' => array(
			array( __( 'Aldwick signature massage', 'pumpmedya-sites' ), __( '60 min', 'pumpmedya-sites' ), __( '£95', 'pumpmedya-sites' ) ),
			array( __( 'Deep tissue, back and shoulders', 'pumpmedya-sites' ), __( '30 min', 'pumpmedya-sites' ), __( '£55', 'pumpmedya-sites' ) ),
			array( __( 'Facial with marine clay', 'pumpmedya-sites' ), __( '50 min', 'pumpmedya-sites' ), __( '£85', 'pumpmedya-sites' ) ),
			array( __( 'Hammam and body scrub', 'pumpmedya-sites' ), __( '45 min', 'pumpmedya-sites' ), __( '£75', 'pumpmedya-sites' ) ),
			array( __( 'Two person treatment room', 'pumpmedya-sites' ), __( '60 min', 'pumpmedya-sites' ), __( '£180', 'pumpmedya-sites' ) ),
		),
	);
}

/**
 * Dining room: introduction, dishes and the note.
 *
 * @return array{intro: string, dishes: array<int, array{0: string, 1: string, 2: string}>, note: string}
 */
function pumppress_sites_suite_dining() {
	return array(
		'intro'  => __( 'Breakfast is cooked to order until half ten, which in a house this size means the kitchen knows your table. Dinner runs Wednesday to Sunday, thirty two covers, one menu that changes when the boats change it.', 'pumpmedya-sites' ),
		'dishes' => array(
			array( __( 'Dressed Selsey crab, brown bread, lemon', 'pumpmedya-sites' ), '', __( '£14', 'pumpmedya-sites' ) ),
			array( __( 'Sussex plaice on the bone, brown butter, capers', 'pumpmedya-sites' ), '', __( '£26', 'pumpmedya-sites' ) ),
			array( __( 'Rump of South Downs lamb, flageolet, wild garlic', 'pumpmedya-sites' ), '', __( '£29', 'pumpmedya-sites' ) ),
			array( __( 'Whole roast celeriac, hazelnut, sherry', 'pumpmedya-sites' ), '', __( '£21', 'pumpmedya-sites' ) ),
			array( __( 'Burnt Sussex cream, poached rhubarb', 'pumpmedya-sites' ), '', __( '£9', 'pumpmedya-sites' ) ),
		),
		'note'   => __( 'Breakfast is £18 a head if it is not included in your rate. Dinner opens to non residents from six.', 'pumpmedya-sites' ),
	);
}

/**
 * Spa or dining tile for the home page.
 *
 * @param string $img    Image file.
 * @param string $alt    Alt text.
 * @param string $title  Heading.
 * @param string $text   Introduction.
 * @param array  $rows   Price list rows.
 * @param string $label  Button label.
 * @param string $url    Button link.
 * @return string
 */
function pumppress_sites_suite_tile( $img, $alt, $title, $text, array $rows, $label, $url ) {
	$body = '<!-- wp:group {"style":{"spacing":{"padding":{"top":"26px","bottom":"28px","left":"26px","right":"26px"},"blockGap":"12px"}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group" style="padding-top:26px;padding-right:26px;padding-bottom:28px;padding-left:26px">'
		. pumppress_sites_join(
			array(
				pumppress_sites_suite_h( pumppress_sites_text( $title ), 3 ),
				pumppress_sites_paragraph( pumppress_sites_text( $text ), 'muted', 'small' ),
				pumppress_sites_suite_list( $rows ),
				pumppress_sites_buttons( array( pumppress_sites_suite_button( $label, $url, 'line' ) ), '40' ),
			)
		)
		. "</div>\n<!-- /wp:group -->";

	return pumppress_sites_suite_card( pumppress_sites_suite_image( $img, $alt, '16/10' ) . "\n\n" . $body, '', 'suite-tile', '0' );
}

/**
 * The offers.
 *
 * @return array<int, array{0: string, 1: string, 2: string, 3: string}> Title, price, body, terms.
 */
function pumppress_sites_suite_offers() {
	return array(
		array( __( 'Two nights by the sea', 'pumpmedya-sites' ), __( 'From £306 for two', 'pumpmedya-sites' ), __( 'Two nights Sunday to Thursday with breakfast both mornings, at fifteen per cent under the nightly rate.', 'pumpmedya-sites' ), __( 'Any room type. Not available on bank holidays or Pride weekend.', 'pumpmedya-sites' ) ),
		array( __( 'Stay and treat', 'pumpmedya-sites' ), __( 'From £265 for two', 'pumpmedya-sites' ), __( 'A night in a Regency Double, breakfast, and a fifty minute treatment each in the basement spa.', 'pumpmedya-sites' ), __( 'Treatments booked with the room, subject to therapist availability.', 'pumpmedya-sites' ) ),
		array( __( 'Out of season', 'pumpmedya-sites' ), __( 'From £119 a night', 'pumpmedya-sites' ), __( 'November to February in the Snug and Regency rooms, breakfast included, and a late checkout at one.', 'pumpmedya-sites' ), __( 'Excludes 23 December to 2 January. Two night minimum at weekends.', 'pumpmedya-sites' ) ),
	);
}

/**
 * Offer cards with the brass tab on top (style.css).
 *
 * @return string
 */
function pumppress_sites_suite_offer_cards() {
	$out = array();
	foreach ( pumppress_sites_suite_offers() as $offer ) {
		$terms = '<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"14px"},"margin":{"top":"16px"}}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;margin-top:16px;padding-top:14px">'
			. pumppress_sites_suite_p( $offer[3], array( 'color' => 'subtle', 'px' => '12px' ) )
			. "</div>\n<!-- /wp:group -->";

		$out[] = pumppress_sites_suite_card(
			pumppress_sites_join(
				array(
					pumppress_sites_suite_h( pumppress_sites_text( $offer[0] ), 3, '25px' ),
					pumppress_sites_suite_p(
						$offer[1],
						array(
							'color'  => 'accent-deep',
							'px'     => '13px',
							'weight' => '600',
							'track'  => '0.14em',
							'upper'  => true,
						)
					),
					pumppress_sites_paragraph( pumppress_sites_text( $offer[2] ), 'muted', 'small' ),
					$terms,
				)
			),
			'28px',
			'suite-offer',
			'10px'
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '16rem', '50', '20px' );
}

/**
 * Gallery photographs.
 *
 * @return array<int, array{0: string, 1: string, 2: string}> Caption, tag, image file.
 */
function pumppress_sites_suite_gallery() {
	$rooms  = __( 'Rooms', 'pumpmedya-sites' );
	$dining = __( 'Dining', 'pumpmedya-sites' );
	$spa    = __( 'Spa', 'pumpmedya-sites' );
	$house  = __( 'The house', 'pumpmedya-sites' );

	return array(
		array( __( 'A Sea View King on the second floor, morning light', 'pumpmedya-sites' ), $rooms, 'sea-view-room.svg' ),
		array( __( 'The sitting room of the first floor Balcony Suite', 'pumpmedya-sites' ), $rooms, 'balcony-suite.svg' ),
		array( __( 'The dining room, thirty two covers, Wednesday to Sunday', 'pumpmedya-sites' ), $dining, 'dining-room.svg' ),
		array( __( 'The bar off the hall, open to residents all day', 'pumpmedya-sites' ), $dining, 'bar.svg' ),
		array( __( 'A treatment room in the vaulted basement', 'pumpmedya-sites' ), $spa, 'spa.svg' ),
		array( __( 'The relaxation room, kept phone free', 'pumpmedya-sites' ), $spa, 'relaxation-room.svg' ),
		array( __( 'The front of the house from Regency Square', 'pumpmedya-sites' ), $house, 'the-house.svg' ),
		array( __( 'The Attic, under the original roof timbers', 'pumpmedya-sites' ), $rooms, 'the-attic.svg' ),
		array( __( 'Breakfast, cooked to order until half ten', 'pumpmedya-sites' ), $dining, 'breakfast.svg' ),
		array( __( 'A Snug Double at the quiet back of the house', 'pumpmedya-sites' ), $rooms, 'snug-double.svg' ),
		array( __( 'The hall and the staircase, restored in 2016', 'pumpmedya-sites' ), $house, 'the-hall.svg' ),
		array( __( 'The garden terrace, three floors below the square', 'pumpmedya-sites' ), $house, 'garden-terrace.svg' ),
	);
}

/**
 * Captioned photographs: picture, caption and tag under a hairline.
 *
 * @param int $count Number of photographs from the top.
 * @return string
 */
function pumppress_sites_suite_shots( $count = 12 ) {
	$out = array();
	foreach ( array_slice( pumppress_sites_suite_gallery(), 0, $count ) as $shot ) {
		$caption = '<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"10px"},"blockGap":"14px"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->' . "\n"
			. '<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;padding-top:10px">'
			. pumppress_sites_suite_p( $shot[0], array( 'color' => 'muted', 'px' => '13px' ) ) . "\n\n"
			. pumppress_sites_suite_p(
				$shot[1],
				array(
					'color' => 'subtle',
					'px'    => '11px',
					'track' => '0.16em',
					'upper' => true,
				)
			)
			. "</div>\n<!-- /wp:group -->";

		$out[] = pumppress_sites_suite_stack( pumppress_sites_suite_image( $shot[2], $shot[0] ) . "\n\n" . $caption, '12px', 'suite-shot' );
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '16rem', '50', '28px' );
}

/**
 * Reviews.
 *
 * @return string
 */
function pumppress_sites_suite_reviews() {
	$reviews = array(
		array( __( 'We opened the shutters at six and watched the sea for an hour before anyone else was up. Breakfast was cooked properly and nobody rushed us out of the room.', 'pumpmedya-sites' ), __( 'Hannah P. · Stayed in a Sea View King', 'pumpmedya-sites' ) ),
		array( __( 'Third year running. They remembered which side of the bed we each take, which sounds small and is not.', 'pumpmedya-sites' ), __( 'Ade and Marcus · Stayed in the Balcony Suite', 'pumpmedya-sites' ) ),
		array( __( 'Four flights of stairs and no lift, and they said so plainly when we booked. Worth every step for the roof light over the bed.', 'pumpmedya-sites' ), __( 'Fiona L. · Stayed in the Attic', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $reviews as $review ) {
		$out[] = '<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|accent","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"18px"},"blockGap":"16px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--accent);border-top-style:solid;border-top-width:1px;padding-top:18px">'
			. pumppress_sites_suite_p( $review[0], array( 'px' => '22px', 'lh' => '1.35', 'display' => true ) ) . "\n\n"
			. pumppress_sites_suite_p(
				$review[1],
				array(
					'color'  => 'subtle',
					'px'     => '12px',
					'weight' => '600',
					'track'  => '0.14em',
					'upper'  => true,
				)
			)
			. "</div>\n<!-- /wp:group -->";
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '16rem', '50', 'var:preset|spacing|50' );
}

/**
 * Accreditation badges.
 *
 * @return string
 */
function pumppress_sites_suite_badges() {
	$badges = array(
		__( 'AA four red stars', 'pumpmedya-sites' ),
		__( 'Visit England Gold', 'pumpmedya-sites' ),
		__( 'Green Tourism Silver', 'pumpmedya-sites' ),
		__( 'Sustainable Restaurant two stars', 'pumpmedya-sites' ),
	);

	$out = array();
	foreach ( $badges as $badge ) {
		$out[] = '<!-- wp:group {"style":{"border":{"color":"var:preset|color|line-strong","width":"1px","style":"solid"},"spacing":{"padding":{"top":"10px","bottom":"10px","left":"14px","right":"14px"}}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group has-border-color" style="border-color:var(--wp--preset--color--line-strong);border-style:solid;border-width:1px;padding-top:10px;padding-right:14px;padding-bottom:10px;padding-left:14px">'
			. pumppress_sites_suite_p(
				$badge,
				array(
					'color'  => 'muted',
					'px'     => '11px',
					'weight' => '600',
					'track'  => '0.16em',
					'lh'     => '1.4',
					'upper'  => true,
				)
			)
			. "</div>\n<!-- /wp:group -->";
	}

	return '<!-- wp:group {"style":{"spacing":{"blockGap":"10px","margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"flex","flexWrap":"wrap"}} -->' . "\n"
		. '<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--50)">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * Distances from the hotel: place on the left, detail on the right.
 *
 * @return string
 */
function pumppress_sites_suite_where() {
	$places = array(
		array( __( 'Brighton station', 'pumpmedya-sites' ), __( '12 minutes on foot, downhill', 'pumpmedya-sites' ) ),
		array( __( 'The Lanes', 'pumpmedya-sites' ), __( '9 minutes on foot, east along the front', 'pumpmedya-sites' ) ),
		array( __( 'The beach and promenade', 'pumpmedya-sites' ), __( '40 metres, straight across', 'pumpmedya-sites' ) ),
		array( __( 'Gatwick Airport', 'pumpmedya-sites' ), __( '30 minutes by train, direct', 'pumpmedya-sites' ) ),
		array( __( 'Regency Square car park', 'pumpmedya-sites' ), __( 'Under the gardens, £18 for 24 hours', 'pumpmedya-sites' ) ),
		array( __( 'London Victoria', 'pumpmedya-sites' ), __( '1 hour 2 minutes by train', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $places as $place ) {
		$out[] = '<!-- wp:group {"style":{"border":{"bottom":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"13px","bottom":"13px"},"blockGap":"20px"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->' . "\n"
			. '<div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-style:solid;border-bottom-width:1px;padding-top:13px;padding-bottom:13px">'
			. pumppress_sites_suite_p( $place[0], array( 'size' => 'small', 'weight' => '600' ) ) . "\n\n"
			. pumppress_sites_suite_p(
				$place[1],
				array(
					'color' => 'subtle',
					'px'    => '14px',
					'align' => 'right',
				)
			)
			. "</div>\n<!-- /wp:group -->";
	}

	return '<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"blockGap":"0","margin":{"top":"var:preset|spacing|40"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--40)">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * Map placeholder.
 *
 * @param string $margin Top margin spacing preset slug or ''.
 * @return string
 */
function pumppress_sites_suite_map( $margin = '' ) {
	$spacing = $margin ? '"spacing":{"margin":{"top":"var:preset|spacing|' . $margin . '"}},' : '';
	$css     = $margin ? ';margin-top:var(--wp--preset--spacing--' . $margin . ')' : '';

	return '<!-- wp:group {"style":{' . $spacing . '"dimensions":{"minHeight":"360px"},"border":{"width":"1px","style":"solid","color":"var:preset|color|line"}},"backgroundColor":"surface","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->' . "\n"
		. '<div class="wp-block-group has-border-color has-surface-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:solid;border-width:1px' . $css . ';min-height:360px">'
		. pumppress_sites_suite_p(
			__( 'Google Map embed goes here', 'pumpmedya-sites' ),
			array(
				'color'  => 'subtle',
				'px'     => '12px',
				'weight' => '600',
				'track'  => '0.18em',
				'upper'  => true,
			)
		)
		. "</div>\n<!-- /wp:group -->";
}

/**
 * Figures: big display numbers with a small line under each.
 *
 * @param array<int, array{0: string, 1: string}> $items Number and label.
 * @return string
 */
function pumppress_sites_suite_figures( array $items ) {
	$out = array();
	foreach ( $items as $item ) {
		$out[] = pumppress_sites_suite_stack(
			pumppress_sites_suite_p(
				$item[0],
				array(
					'px'      => '40px',
					'weight'  => '500',
					'lh'      => '1',
					'display' => true,
				)
			) . "\n\n" . pumppress_sites_suite_p( $item[1], array( 'color' => 'subtle', 'px' => '13px' ) ),
			'6px'
		);
	}

	return '<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"24px"},"margin":{"top":"30px"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;margin-top:30px;padding-top:24px">' . pumppress_sites_grid( implode( "\n\n", $out ), min( 3, count( $out ) ), '8rem', '', '20px' ) . "</div>\n<!-- /wp:group -->";
}

/**
 * House notes.
 *
 * @return string
 */
function pumppress_sites_suite_notes() {
	$notes = array(
		array( __( 'Check in', 'pumpmedya-sites' ), __( 'From 15:00, earlier if the room is ready, and we will take your bags either way.', 'pumpmedya-sites' ) ),
		array( __( 'Check out', 'pumpmedya-sites' ), __( 'By 11:00. A late checkout at 13:00 is £25 when we have the room free.', 'pumpmedya-sites' ) ),
		array( __( 'Parking', 'pumpmedya-sites' ), __( 'Regency Square underground car park sits under the gardens, forty metres from the door, £18 for 24 hours. We cannot hold spaces.', 'pumpmedya-sites' ) ),
		array( __( 'Dogs', 'pumpmedya-sites' ), __( 'Two rooms take dogs at £20 a night. They are welcome in the bar and the hall, not in the dining room or the spa.', 'pumpmedya-sites' ) ),
		array( __( 'Children', 'pumpmedya-sites' ), __( 'Any age in the Regency Twin and the Suites. Cots are free, an extra bed is £35, and the spa is over sixteens only.', 'pumpmedya-sites' ) ),
		array( __( 'Access', 'pumpmedya-sites' ), __( 'Lift to the third floor. One ground floor room has a level entrance from the side street and a wet room. The Attic is stairs only.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $notes as $note ) {
		$out[] = '<!-- wp:group {"style":{"border":{"bottom":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"22px","bottom":"20px"},"blockGap":"8px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-style:solid;border-bottom-width:1px;padding-top:22px;padding-bottom:20px">'
			. pumppress_sites_suite_label( $note[0], 'accent-deep' ) . "\n\n"
			. pumppress_sites_paragraph( pumppress_sites_text( $note[1] ), 'muted', 'small' )
			. "</div>\n<!-- /wp:group -->";
	}

	return '<!-- wp:group {"className":"suite-notes","style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group suite-notes" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--50)">' . pumppress_sites_grid( implode( "\n\n", $out ), 3, '16rem', '', 'var:preset|spacing|50' ) . "</div>\n<!-- /wp:group -->";
}

/**
 * The people.
 *
 * @return string
 */
function pumppress_sites_suite_team() {
	$team = array(
		array( __( 'Nadia Whitcombe', 'pumpmedya-sites' ), __( 'General manager', 'pumpmedya-sites' ), __( 'Ran a thirty room house in Rye for eight years before opening this one. Answers the phone when reception is busy.', 'pumpmedya-sites' ), 'team-nadia.svg' ),
		array( __( 'Tomas Reyes', 'pumpmedya-sites' ), __( 'Head chef', 'pumpmedya-sites' ), __( 'Buys off the Newhaven boats twice a week and writes the menu after, not before.', 'pumpmedya-sites' ), 'team-tomas.svg' ),
		array( __( 'Ruth Okonjo', 'pumpmedya-sites' ), __( 'Spa manager', 'pumpmedya-sites' ), __( 'Trained in Bath. Runs the four treatment rooms and the therapist rota, and will tell you honestly which treatment you want.', 'pumpmedya-sites' ), 'team-ruth.svg' ),
		array( __( 'Michael Barr', 'pumpmedya-sites' ), __( 'Owner', 'pumpmedya-sites' ), __( 'Bought the two houses in 2014 and spent two years putting them back together. Still works the Saturday breakfast service.', 'pumpmedya-sites' ), 'team-michael.svg' ),
	);

	$out = array();
	foreach ( $team as $person ) {
		$out[] = pumppress_sites_suite_stack(
			pumppress_sites_join(
				array(
					pumppress_sites_suite_image( $person[3], $person[0], '3/4' ),
					pumppress_sites_suite_h( pumppress_sites_text( $person[0] ), 3, '22px' ),
					pumppress_sites_suite_p(
						$person[1],
						array(
							'color'  => 'accent-deep',
							'px'     => '11px',
							'weight' => '600',
							'track'  => '0.18em',
							'upper'  => true,
						)
					),
					pumppress_sites_suite_p( $person[2], array( 'color' => 'muted', 'px' => '14px' ) ),
				)
			),
			'8px'
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 4, '13rem', '50', '28px' );
}

/**
 * Room rows for the rooms and rates page: picture and full details.
 *
 * @return string
 */
function pumppress_sites_suite_room_rows() {
	$out = array();
	foreach ( pumppress_sites_suite_rooms() as $index => $room ) {
		$spec = array();
		foreach (
			array(
				array( __( 'Size', 'pumpmedya-sites' ), $room['size'] ),
				array( __( 'Sleeps', 'pumpmedya-sites' ), (string) $room['sleeps'] ),
				array( __( 'Bed', 'pumpmedya-sites' ), $room['bed'] ),
				array( __( 'Outlook', 'pumpmedya-sites' ), $room['view'] ),
			) as $pair
		) {
			$spec[] = '<!-- wp:group {"style":{"border":{"bottom":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"9px","bottom":"9px"},"blockGap":"12px"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->' . "\n"
				. '<div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-style:solid;border-bottom-width:1px;padding-top:9px;padding-bottom:9px">'
				. pumppress_sites_suite_p( $pair[0], array( 'color' => 'subtle', 'px' => '14px', 'track' => '0.04em' ) ) . "\n\n"
				. pumppress_sites_suite_p(
					$pair[1],
					array(
						'px'     => '14px',
						'weight' => '600',
						'align'  => 'right',
					)
				)
				. "</div>\n<!-- /wp:group -->";
		}

		$chips = array();
		foreach ( $room['features'] as $feature ) {
			$chips[] = '<!-- wp:group {"style":{"border":{"color":"var:preset|color|line-strong","width":"1px","style":"solid"},"spacing":{"padding":{"top":"7px","bottom":"7px","left":"12px","right":"12px"}}},"layout":{"type":"default"}} -->' . "\n"
				. '<div class="wp-block-group has-border-color" style="border-color:var(--wp--preset--color--line-strong);border-style:solid;border-width:1px;padding-top:7px;padding-right:12px;padding-bottom:7px;padding-left:12px">'
				. pumppress_sites_suite_p(
					$feature,
					array(
						'color' => 'muted',
						'px'    => '12px',
						'track' => '0.08em',
						'lh'    => '1.4',
					)
				)
				. "</div>\n<!-- /wp:group -->";
		}

		/* translators: %s: nightly rate in pounds. */
		$price = sprintf( __( '£%s', 'pumpmedya-sites' ), $room['from'] ) . ' <mark style="background-color:transparent" class="has-inline-color has-subtle-color">' . esc_html__( 'a night, from', 'pumpmedya-sites' ) . '</mark>';

		$cta = '<!-- wp:group {"style":{"spacing":{"blockGap":"12px","margin":{"top":"22px"}}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->' . "\n"
			. '<div class="wp-block-group" style="margin-top:22px">'
			. pumppress_sites_suite_p(
				$price,
				array(
					'html'    => true,
					'px'      => '30px',
					'lh'      => '1.2',
					'display' => true,
				)
			) . "\n\n"
			. pumppress_sites_buttons( array( pumppress_sites_suite_button( __( 'Request this room', 'pumpmedya-sites' ), pumppress_sites_suite_url( 'contact' ) ) ), '0' )
			. "</div>\n<!-- /wp:group -->";

		$text = pumppress_sites_join(
			array(
				pumppress_sites_suite_label( $room['category'] ),
				pumppress_sites_suite_h( pumppress_sites_text( $room['name'] ), 3, 'clamp(28px, 3vw, 38px)' ),
				pumppress_sites_suite_p( $room['blurb'], array( 'color' => 'muted' ) ),
				'<!-- wp:group {"className":"suite-spec","style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"20px"}}},"layout":{"type":"default"}} -->' . "\n"
					. '<div class="wp-block-group suite-spec" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;margin-top:20px">' . pumppress_sites_grid( implode( "\n\n", $spec ), 2, '12rem', '', '24px' ) . "</div>\n<!-- /wp:group -->",
				'<!-- wp:group {"style":{"spacing":{"blockGap":"8px","margin":{"top":"18px"}}},"layout":{"type":"flex","flexWrap":"wrap"}} -->' . "\n"
					. '<div class="wp-block-group" style="margin-top:18px">' . implode( "\n\n", $chips ) . "</div>\n<!-- /wp:group -->",
				$cta,
			)
		);

		$image   = pumppress_sites_suite_image( $room['img'], $room['name'] );
		$columns = 1 === $index % 2
			? pumppress_sites_columns( $text, $image, '50%', 'center' )
			: pumppress_sites_columns( $image, $text, '50%', 'center' );

		$out[] = '<!-- wp:group {"style":{"border":{"bottom":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"default"},"anchor":"' . $room['slug'] . '"} -->' . "\n"
			. '<div class="wp-block-group" id="' . esc_attr( $room['slug'] ) . '" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-style:solid;border-bottom-width:1px;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">' . $columns . "</div>\n<!-- /wp:group -->";
	}

	return '<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * Questions, as details blocks; the first one is open.
 *
 * @return string
 */
function pumppress_sites_suite_faqs() {
	$faqs = array(
		array( __( 'Do you take a deposit?', 'pumpmedya-sites' ), __( 'One night is taken at booking and refunded in full if you cancel more than 48 hours before arrival. Inside 48 hours we keep the first night.', 'pumpmedya-sites' ) ),
		array( __( 'Is breakfast included?', 'pumpmedya-sites' ), __( 'On every direct booking, yes. Cooked to order, served in the dining room until 10:30, or brought to your room at no extra charge.', 'pumpmedya-sites' ) ),
		array( __( 'Can I use the spa if I am not staying?', 'pumpmedya-sites' ), __( 'Treatments yes, Tuesday to Sunday. The hydro pool and hammam are for residents only, which is how the basement stays quiet.', 'pumpmedya-sites' ) ),
		array( __( 'How far is the station?', 'pumpmedya-sites' ), __( 'Brighton station is a twelve minute walk downhill and twenty back up. A taxi takes four minutes and the rank is outside the station.', 'pumpmedya-sites' ) ),
		array( __( 'Is the seafront road noisy?', 'pumpmedya-sites' ), __( 'Front rooms have secondary glazing behind the sash windows. It is a city seafront, so there is traffic, but it is conversation level with the windows shut.', 'pumpmedya-sites' ) ),
		array( __( 'Do you take group bookings?', 'pumpmedya-sites' ), __( 'We will hold up to six rooms for one party. The whole house is available for exclusive use from November to March, from £2,400 a night.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $faqs as $index => $faq ) {
		$open  = 0 === $index;
		$out[] = '<!-- wp:details {' . ( $open ? '"showContent":true,' : '' ) . '"className":"suite-faq"} -->' . "\n"
			. '<details class="wp-block-details suite-faq"' . ( $open ? ' open' : '' ) . '><summary>' . pumppress_sites_text( $faq[0] ) . '</summary>'
			. pumppress_sites_suite_p( $faq[1], array( 'color' => 'muted' ) )
			. "</details>\n<!-- /wp:details -->";
	}

	return '<!-- wp:group {"className":"suite-faqs","style":{"spacing":{"blockGap":"0","margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group suite-faqs" style="margin-top:var(--wp--preset--spacing--50)">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * Contact lines: small label above each value.
 *
 * @return string
 */
function pumppress_sites_suite_lines() {
	$lines = array(
		array( __( 'Phone', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_suite_phone_href() ) . '">' . pumppress_sites_text( pumppress_sites_suite_phone() ) . '</a>' ),
		array( __( 'Email', 'pumpmedya-sites' ), '<a href="mailto:' . esc_attr( pumppress_sites_suite_email() ) . '">' . pumppress_sites_text( pumppress_sites_suite_email() ) . '</a>' ),
		array( __( 'Address', 'pumpmedya-sites' ), pumppress_sites_text( pumppress_sites_suite_address() ) ),
		array( __( 'Reception', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Reception staffed 07:00 to 23:00, night porter after that', 'pumpmedya-sites' ) ) ),
		array( __( 'Check in and out', 'pumpmedya-sites' ), pumppress_sites_text( __( 'From 15:00, out by 11:00', 'pumpmedya-sites' ) ) ),
	);

	$out = array();
	foreach ( $lines as $line ) {
		$out[] = '<!-- wp:group {"style":{"border":{"bottom":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"15px","bottom":"15px"},"blockGap":"5px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-style:solid;border-bottom-width:1px;padding-top:15px;padding-bottom:15px">'
			. pumppress_sites_suite_label( $line[0] ) . "\n\n"
			. pumppress_sites_suite_p( $line[1], array( 'html' => true ) )
			. "</div>\n<!-- /wp:group -->";
	}

	return '<!-- wp:group {"className":"suite-lines","style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"blockGap":"0","margin":{"top":"var:preset|spacing|40"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group suite-lines" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--40)">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * Room request card for the contact page, in place of the enquiry form.
 *
 * @return string
 */
function pumppress_sites_suite_request_card() {
	$fields = array(
		__( 'Name', 'pumpmedya-sites' ),
		__( 'Email', 'pumpmedya-sites' ),
		__( 'Arriving', 'pumpmedya-sites' ),
		__( 'Nights', 'pumpmedya-sites' ),
		__( 'Room', 'pumpmedya-sites' ),
		__( 'Anything we should know', 'pumpmedya-sites' ),
	);

	$rows = array();
	foreach ( $fields as $field ) {
		$rows[] = '<!-- wp:group {"style":{"border":{"bottom":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"10px","bottom":"10px"}}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-style:solid;border-bottom-width:1px;padding-top:10px;padding-bottom:10px">'
			. pumppress_sites_suite_label( $field )
			. "</div>\n<!-- /wp:group -->";
	}

	return pumppress_sites_suite_card(
		pumppress_sites_join(
			array(
				pumppress_sites_suite_h( esc_html__( 'Request the room', 'pumpmedya-sites' ), 3 ),
				'<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->' . "\n"
					. '<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px">' . implode( "\n\n", $rows ) . "</div>\n<!-- /wp:group -->",
				pumppress_sites_buttons(
					array(
						pumppress_sites_suite_button( pumppress_sites_suite_email(), 'mailto:' . pumppress_sites_suite_email() ),
						pumppress_sites_suite_button( pumppress_sites_suite_phone(), pumppress_sites_suite_phone_href(), 'line' ),
					),
					'30'
				),
				pumppress_sites_suite_p( __( 'We answer every enquiry the same day up to nine in the evening. Nothing is charged until you confirm.', 'pumpmedya-sites' ), array( 'color' => 'subtle', 'px' => '13px' ) ),
			)
		),
		'28px',
		'',
		'16px'
	);
}
