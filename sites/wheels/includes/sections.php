<?php
/**
 * GreenLight (Wheels): content and site specific sections used by the
 * GreenLight patterns.
 *
 * Generic pieces (sections, headings, buttons, grids, columns, images) come
 * from the shared library in includes/blocks.php; this file holds only the
 * GreenLight content and its colour choices. Everything returns block markup
 * in the form the block editor saves, so a page opened and saved in the
 * editor without changes keeps the same content. Text is translatable and
 * escaped here; the patterns print the result.
 *
 * GreenLight is a fictional business. Every name, price, number and
 * registration is invented for the demo.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

if ( function_exists( 'pumppress_sites_wheels_phone' ) ) {
	return;
}

/**
 * Phone number shown on the site.
 *
 * @return string
 */
function pumppress_sites_wheels_phone() {
	return '0115 496 0184';
}

/**
 * Phone link.
 *
 * @return string
 */
function pumppress_sites_wheels_phone_href() {
	return 'tel:+441154960184';
}

/**
 * WhatsApp link.
 *
 * @return string
 */
function pumppress_sites_wheels_whatsapp() {
	return 'https://wa.me/447700900412';
}

/**
 * Email address.
 *
 * @return string
 */
function pumppress_sites_wheels_email() {
	return 'hello@greenlightdriving.example';
}

/**
 * URL of an imported GreenLight page.
 *
 * @param string $page Page slug from site.json.
 * @return string
 */
function pumppress_sites_wheels_url( $page ) {
	return pumppress_sites_page_url( 'wheels', $page );
}

/**
 * Years of teaching (since 2009).
 *
 * @return string
 */
function pumppress_sites_wheels_years() {
	return (string) ( (int) gmdate( 'Y' ) - 2009 );
}

/**
 * "Call 0115 496 0184".
 *
 * @return string
 */
function pumppress_sites_wheels_call_label() {
	/* translators: %s: phone number. */
	return sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_wheels_phone() );
}

/**
 * Image block for a GreenLight image.
 *
 * @param string $file   File in images/.
 * @param string $alt    Alt text.
 * @param string $ratio  Aspect ratio.
 * @param string $radius Border radius or ''.
 * @return string
 */
function pumppress_sites_wheels_image( $file, $alt, $ratio = '4/3', $radius = '' ) {
	return pumppress_sites_image( 'wheels', $file, $alt, $ratio, $radius );
}

/**
 * Paragraph with palette colour, font and custom typography.
 *
 * @param string $html Paragraph HTML, already escaped.
 * @param array  $a    Options: color, size (preset slug), family (preset slug), fs (font size), weight, ls, lh, tt, align, class.
 * @return string
 */
function pumppress_sites_wheels_p( $html, array $a = array() ) {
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
	}
	if ( $a['align'] ) {
		$class[] = 'has-text-align-' . $a['align'];
	}
	if ( $a['class'] ) {
		$class[] = $a['class'];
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
 * Heading with HTML content.
 *
 * @param string $html  Heading HTML, already escaped.
 * @param int    $level Level.
 * @param string $size  Custom font size or ''.
 * @return string
 */
function pumppress_sites_wheels_heading( $html, $level = 2, $size = '' ) {
	$level = (int) $level;
	$attrs = array();
	if ( 2 !== $level ) {
		$attrs[] = '"level":' . $level;
	}
	if ( $size ) {
		$attrs[] = '"style":{"typography":{"fontSize":"' . $size . '"}}';
	}
	$attrs = $attrs ? ' {' . implode( ',', $attrs ) . '}' : '';
	$css   = $size ? ' style="font-size:' . $size . '"' : '';
	return "<!-- wp:heading{$attrs} -->\n<h{$level} class=\"wp-block-heading\"{$css}>" . $html . "</h{$level}>\n<!-- /wp:heading -->";
}

/**
 * Teal uppercase label above a heading.
 *
 * @param string $text  Text.
 * @param string $color Palette slug.
 * @return string
 */
function pumppress_sites_wheels_eyebrow( $text, $color = 'accent' ) {
	return '<!-- wp:paragraph {"style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.14em","fontWeight":"600"}},"textColor":"' . $color . '","fontSize":"x-small"} -->' . "\n"
		. '<p class="has-' . $color . '-color has-text-color has-x-small-font-size" style="font-weight:600;letter-spacing:0.14em;text-transform:uppercase">' . pumppress_sites_text( $text ) . "</p>\n<!-- /wp:paragraph -->";
}

/**
 * Eyebrow, heading and lead.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   Heading.
 * @param string $lead    Lead or ''.
 * @return string
 */
function pumppress_sites_wheels_intro( $eyebrow, $title, $lead = '' ) {
	return pumppress_sites_join(
		array(
			pumppress_sites_wheels_eyebrow( $eyebrow ),
			pumppress_sites_heading( $title ),
			$lead ? pumppress_sites_lead( $lead ) : '',
		)
	);
}

/**
 * GreenLight button: pill shaped.
 *
 * @param string $text  Label.
 * @param string $url   Link.
 * @param string $style teal (theme default), sun, line (outline) or white.
 * @param bool   $large Bigger padding.
 * @return string
 */
function pumppress_sites_wheels_button( $text, $url, $style = 'teal', $large = false ) {
	$colors = array(
		'teal'  => array( '', '' ),
		'sun'   => array( 'sun', 'contrast' ),
		'white' => array( 'base', 'contrast' ),
		'line'  => array( '', '' ),
	);
	list( $background, $color ) = isset( $colors[ $style ] ) ? $colors[ $style ] : $colors['teal'];
	$outline                     = 'line' === $style;

	$attrs = array();
	$links = array( 'wp-block-button__link' );
	if ( $background ) {
		$attrs[] = '"backgroundColor":"' . $background . '"';
	}
	if ( $color ) {
		$attrs[] = '"textColor":"' . $color . '"';
		$links[] = 'has-' . $color . '-color';
	}
	if ( $background ) {
		$links[] = 'has-' . $background . '-background-color';
	}
	if ( $color ) {
		$links[] = 'has-text-color';
	}
	if ( $background ) {
		$links[] = 'has-background';
	}
	if ( $outline ) {
		$attrs[] = '"className":"is-style-outline"';
	}
	$css = '';
	if ( $large ) {
		$attrs[] = '"style":{"spacing":{"padding":{"top":"17px","bottom":"17px","left":"30px","right":"30px"}}}';
		$css     = ' style="padding-top:17px;padding-right:30px;padding-bottom:17px;padding-left:30px"';
	}
	$links[] = 'wp-element-button';

	$attrs = $attrs ? ' {' . implode( ',', $attrs ) . '}' : '';
	$outer = 'wp-block-button' . ( $outline ? ' is-style-outline' : '' );

	return "<!-- wp:button{$attrs} -->\n<div class=\"{$outer}\"><a class=\"" . implode( ' ', $links ) . '" href="' . esc_url( $url ) . "\"{$css}>" . pumppress_sites_text( $text ) . "</a></div>\n<!-- /wp:button -->";
}

/**
 * Mist page header for inner pages.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   H1.
 * @param string $lead    Lead.
 * @return string
 */
function pumppress_sites_wheels_page_header( $eyebrow, $title, $lead ) {
	$inner = pumppress_sites_join(
		array(
			pumppress_sites_wheels_eyebrow( $eyebrow ),
			pumppress_sites_heading( $title, 1 ),
			pumppress_sites_lead( $lead ),
		)
	);

	return '<!-- wp:group {"className":"wheels-page-head","align":"full","style":{"border":{"bottom":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group wheels-page-head alignfull has-surface-background-color has-background" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-style:solid;border-bottom-width:1px;margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">'
		. "<!-- wp:group {\"align\":\"wide\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group alignwide\">" . $inner . "</div>\n<!-- /wp:group -->"
		. "</div>\n<!-- /wp:group -->";
}

/**
 * Ink closing band: heading, line and two buttons.
 *
 * @param string $title  Heading.
 * @param string $text   Line under the heading.
 * @param string $button Label of the yellow button (goes to the contact page).
 * @return string
 */
function pumppress_sites_wheels_cta( $title, $text, $button ) {
	$left = "<!-- wp:group {\"style\":{\"spacing\":{\"blockGap\":\"10px\"}},\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group\">"
		. pumppress_sites_join(
			array(
				pumppress_sites_heading( $title ),
				pumppress_sites_paragraph( pumppress_sites_text( $text ), 'on-ink', '' ),
			)
		)
		. "</div>\n<!-- /wp:group -->";

	$inner = '<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"26px"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->' . "\n"
		. '<div class="wp-block-group alignwide">' . $left . "\n\n"
		. pumppress_sites_buttons(
			array(
				pumppress_sites_wheels_button( $button, pumppress_sites_wheels_url( 'contact' ), 'sun', true ),
				pumppress_sites_wheels_button( pumppress_sites_wheels_call_label(), pumppress_sites_wheels_phone_href(), 'white', true ),
			),
			'0'
		)
		. "</div>\n<!-- /wp:group -->";

	return '<!-- wp:group {"className":"wheels-cta","align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"contrast","textColor":"base","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group wheels-cta alignfull has-base-color has-contrast-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">' . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * List with a yellow tick in front of every item.
 *
 * @param string[] $items Items.
 * @return string
 */
function pumppress_sites_wheels_ticks( array $items ) {
	$li = array();
	foreach ( $items as $item ) {
		$li[] = "<!-- wp:list-item -->\n<li>" . pumppress_sites_text( $item ) . "</li>\n<!-- /wp:list-item -->";
	}

	return '<!-- wp:list {"className":"wheels-ticks","textColor":"muted"} -->' . "\n"
		. '<ul class="wp-block-list wheels-ticks has-muted-color has-text-color">' . implode( "\n\n", $li ) . "</ul>\n<!-- /wp:list -->";
}

/**
 * Row of rounded labels.
 *
 * @param string[] $items      Labels.
 * @param string   $background Palette slug for the labels or ''.
 * @param string   $color      Palette slug for the text or ''.
 * @param string   $margin     Top margin.
 * @return string
 */
function pumppress_sites_wheels_chips( array $items, $background = '', $color = '', $margin = '16px' ) {
	$out = array();
	foreach ( $items as $item ) {
		$attrs = '{"style":{"border":{"color":"var:preset|color|line","width":"1px","style":"solid","radius":"999px"},"spacing":{"padding":{"top":"6px","bottom":"6px","left":"13px","right":"13px"}}},' . ( $background ? '"backgroundColor":"' . $background . '",' : '' ) . '"layout":{"type":"default"}}';
		$class = 'wp-block-group has-border-color' . ( $background ? ' has-' . $background . '-background-color has-background' : '' );
		$out[] = "<!-- wp:group {$attrs} -->\n"
			. '<div class="' . $class . '" style="border-color:var(--wp--preset--color--line);border-style:solid;border-width:1px;border-radius:999px;padding-top:6px;padding-right:13px;padding-bottom:6px;padding-left:13px">'
			. pumppress_sites_wheels_p(
				pumppress_sites_text( $item ),
				array(
					'color'  => $color,
					'fs'     => '13px',
					'weight' => '500',
					'lh'     => '1.5',
				)
			)
			. "</div>\n<!-- /wp:group -->";
	}

	return '<!-- wp:group {"style":{"spacing":{"blockGap":"8px","margin":{"top":"' . $margin . '"}}},"layout":{"type":"flex","flexWrap":"wrap"}} -->' . "\n"
		. '<div class="wp-block-group" style="margin-top:' . $margin . '">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * The accreditation badges.
 *
 * @param string[] $extra More badges after the standard four.
 * @return string
 */
function pumppress_sites_wheels_badges( array $extra = array() ) {
	$badges = array(
		__( 'DVSA approved instructors', 'pumpmedya-sites' ),
		__( 'Grade A ADIs', 'pumpmedya-sites' ),
		__( 'Enhanced DBS checked', 'pumpmedya-sites' ),
		__( 'Dual-control cars, fully insured', 'pumpmedya-sites' ),
	);

	return pumppress_sites_wheels_chips( array_merge( $badges, $extra ) );
}

/**
 * Small uppercase label and a value under it.
 *
 * @param string $label Label.
 * @param string $html  Value HTML, already escaped.
 * @param array  $value Paragraph options for the value.
 * @return string
 */
function pumppress_sites_wheels_fact( $label, $html, array $value = array() ) {
	return '<!-- wp:group {"style":{"spacing":{"blockGap":"3px"}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group">'
		. pumppress_sites_wheels_p(
			pumppress_sites_text( $label ),
			array(
				'color'  => 'subtle',
				'fs'     => '12px',
				'weight' => '600',
				'ls'     => '0.08em',
				'tt'     => 'uppercase',
			)
		) . "\n\n"
		. pumppress_sites_wheels_p( $html, $value )
		. "</div>\n<!-- /wp:group -->";
}

/**
 * White card with a line border.
 *
 * @param string $inner   Inner blocks.
 * @param string $class   Extra class.
 * @param string $padding Padding on every side, or '0'.
 * @param string $gap     Block gap.
 * @param string $bg      Palette slug for the background.
 * @return string
 */
function pumppress_sites_wheels_card( $inner, $class = 'wheels-card', $padding = '0', $gap = '0', $bg = 'base' ) {
	$pad_attr  = '0' === $padding ? '' : '"padding":{"top":"' . $padding . '","bottom":"' . $padding . '","left":"' . $padding . '","right":"' . $padding . '"},';
	$pad_style = '0' === $padding ? '' : ';padding-top:' . $padding . ';padding-right:' . $padding . ';padding-bottom:' . $padding . ';padding-left:' . $padding;

	return '<!-- wp:group {"className":"' . $class . '","style":{"border":{"color":"var:preset|color|line","width":"1px","style":"solid","radius":"18px"},"spacing":{' . $pad_attr . '"blockGap":"' . $gap . '"}},"backgroundColor":"' . $bg . '","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group ' . $class . ' has-border-color has-' . $bg . '-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:solid;border-width:1px;border-radius:18px' . $pad_style . '">'
		. $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Hero booking card: the prices, a booking button and a call button.
 *
 * @return string
 */
function pumppress_sites_wheels_book_card() {
	$top = '<!-- wp:group {"style":{"spacing":{"padding":{"top":"18px","bottom":"18px","left":"22px","right":"22px"},"blockGap":"4px"}},"backgroundColor":"accent","textColor":"base","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group has-base-color has-accent-background-color has-text-color has-background" style="padding-top:18px;padding-right:22px;padding-bottom:18px;padding-left:22px">'
		. pumppress_sites_wheels_p(
			esc_html__( 'Book your first lesson', 'pumpmedya-sites' ),
			array(
				'color'  => 'on-teal',
				'fs'     => '12px',
				'weight' => '600',
				'ls'     => '0.14em',
				'tt'     => 'uppercase',
			)
		) . "\n\n"
		. pumppress_sites_wheels_p( '<strong>' . esc_html__( '£38', 'pumpmedya-sites' ) . '</strong> ' . esc_html__( 'per hour, manual', 'pumpmedya-sites' ), array( 'class' => 'wheels-book-price' ) )
		. "</div>\n<!-- /wp:group -->";

	$cells = array();
	foreach (
		array(
			array( __( 'Manual', 'pumpmedya-sites' ), __( '£38 per hour', 'pumpmedya-sites' ) ),
			array( __( 'Automatic', 'pumpmedya-sites' ), __( '£40 per hour', 'pumpmedya-sites' ) ),
		) as $cell
	) {
		$cells[] = '<!-- wp:group {"style":{"border":{"color":"var:preset|color|line","width":"1px","style":"solid","radius":"12px"},"spacing":{"padding":{"top":"11px","bottom":"11px","left":"8px","right":"8px"},"blockGap":"2px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group has-border-color" style="border-color:var(--wp--preset--color--line);border-style:solid;border-width:1px;border-radius:12px;padding-top:11px;padding-right:8px;padding-bottom:11px;padding-left:8px">'
			. pumppress_sites_wheels_p(
				pumppress_sites_text( $cell[0] ),
				array(
					'color'  => 'teal-deep',
					'fs'     => '15px',
					'weight' => '600',
					'align'  => 'center',
				)
			) . "\n\n"
			. pumppress_sites_wheels_p(
				pumppress_sites_text( $cell[1] ),
				array(
					'color' => 'muted',
					'fs'    => '13px',
					'align' => 'center',
				)
			)
			. "</div>\n<!-- /wp:group -->";
	}

	$body = '<!-- wp:group {"style":{"spacing":{"padding":{"top":"20px","bottom":"24px","left":"22px","right":"22px"},"blockGap":"13px"}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group" style="padding-top:20px;padding-right:22px;padding-bottom:24px;padding-left:22px">'
		. pumppress_sites_join(
			array(
				pumppress_sites_wheels_p(
					esc_html__( 'Gearbox', 'pumpmedya-sites' ),
					array(
						'color'  => 'muted',
						'fs'     => '13px',
						'weight' => '600',
					)
				),
				pumppress_sites_grid( implode( "\n\n", $cells ), 2, '6rem', '', '8px' ),
				'<!-- wp:buttons {"style":{"spacing":{"blockGap":"10px","margin":{"top":"6px"}}}} -->' . "\n"
					. '<div class="wp-block-buttons" style="margin-top:6px">'
					. '<!-- wp:button {"backgroundColor":"sun","textColor":"contrast","width":100,"style":{"spacing":{"padding":{"top":"17px","bottom":"17px","left":"30px","right":"30px"}}}} -->' . "\n"
					. '<div class="wp-block-button has-custom-width wp-block-button__width-100"><a class="wp-block-button__link has-contrast-color has-sun-background-color has-text-color has-background wp-element-button" href="' . esc_url( pumppress_sites_wheels_url( 'contact' ) ) . '" style="padding-top:17px;padding-right:30px;padding-bottom:17px;padding-left:30px">' . esc_html__( 'Book my first lesson', 'pumpmedya-sites' ) . "</a></div>\n<!-- /wp:button -->\n\n"
					. '<!-- wp:button {"width":100,"className":"is-style-outline"} -->' . "\n"
					. '<div class="wp-block-button has-custom-width wp-block-button__width-100 is-style-outline"><a class="wp-block-button__link wp-element-button" href="' . esc_url( pumppress_sites_wheels_phone_href() ) . '">' . pumppress_sites_text( pumppress_sites_wheels_call_label() ) . "</a></div>\n<!-- /wp:button -->"
					. "</div>\n<!-- /wp:buttons -->",
				pumppress_sites_wheels_p(
					esc_html__( 'We ring back within two hours, seven days a week. No deposit until you have spoken to your instructor.', 'pumpmedya-sites' ),
					array(
						'color' => 'subtle',
						'fs'    => '13px',
						'lh'    => '1.5',
					)
				),
			)
		)
		. "</div>\n<!-- /wp:group -->";

	return '<!-- wp:group {"className":"wheels-book","style":{"border":{"color":"var:preset|color|line","width":"1px","style":"solid","radius":"18px"},"spacing":{"blockGap":"0"},"shadow":"0 22px 50px #1f29331f"},"backgroundColor":"base","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group wheels-book has-border-color has-base-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:solid;border-width:1px;border-radius:18px;box-shadow:0 22px 50px #1f29331f">'
		. $top . "\n\n" . $body
		. "</div>\n<!-- /wp:group -->";
}

/**
 * Pass-rate counters on the teal band.
 *
 * @return string
 */
function pumppress_sites_wheels_counters() {
	$counters = array(
		array( '78%', __( 'first-time pass rate in the last 12 months. The national average is 48%.', 'pumpmedya-sites' ) ),
		array( '386', __( 'Google reviews, averaging 4.9 out of 5.', 'pumpmedya-sites' ) ),
		array( '14', __( 'employed instructors, every one of them a Grade A ADI.', 'pumpmedya-sites' ) ),
		/* translators: %s: number of years. */
		array( sprintf( __( '%syrs', 'pumpmedya-sites' ), pumppress_sites_wheels_years() ), __( 'teaching learners across Nottinghamshire since 2009.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $counters as $counter ) {
		$out[] = '<!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group">'
			. pumppress_sites_wheels_p(
				pumppress_sites_text( $counter[0] ),
				array(
					'color'  => 'sun',
					'size'   => 'xx-large',
					'family' => 'display',
					'weight' => '700',
					'ls'     => '-0.03em',
					'lh'     => '1',
				)
			) . "\n\n"
			. pumppress_sites_wheels_p( pumppress_sites_text( $counter[1] ), array( 'color' => 'on-teal', 'size' => 'small' ) )
			. "</div>\n<!-- /wp:group -->";
	}

	return '<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"accent","textColor":"base","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull has-base-color has-accent-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">'
		. "<!-- wp:group {\"align\":\"wide\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group alignwide\">" . pumppress_sites_grid( implode( "\n\n", $out ), 4, '12rem', '', '28px' ) . "</div>\n<!-- /wp:group -->"
		. "</div>\n<!-- /wp:group -->";
}

/**
 * The four steps, a numbered lane.
 *
 * @return string
 */
function pumppress_sites_wheels_steps() {
	$steps = array(
		array( __( 'Book your first lesson', 'pumpmedya-sites' ), __( 'Two hours, at your door. Tell us your postcode and whether you want manual or automatic and we match you to an instructor who covers your area.', 'pumpmedya-sites' ) ),
		array( __( 'Assessment drive', 'pumpmedya-sites' ), __( 'Lesson one is a proper drive, not a car park. You leave with a written plan and an honest estimate of the hours you need.', 'pumpmedya-sites' ) ),
		array( __( 'Same instructor, same slot', 'pumpmedya-sites' ), __( 'You keep the weekly slot you book. Your progress record updates after every lesson, and you can see it on your phone.', 'pumpmedya-sites' ) ),
		array( __( 'Mock test, then the real one', 'pumpmedya-sites' ), __( 'We book a full mock on your test route two weeks out. You use our car on the day, and the test fee is included in course prices.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $steps as $index => $step ) {
		$number = '<!-- wp:group {"className":"wheels-step-n","style":{"border":{"radius":"999px"}},"backgroundColor":"surface","textColor":"teal-deep","layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group wheels-step-n has-teal-deep-color has-surface-background-color has-text-color has-background" style="border-radius:999px">'
			. pumppress_sites_wheels_p(
				pumppress_sites_text( (string) ( $index + 1 ) ),
				array(
					'family' => 'display',
					'fs'     => '22px',
					'weight' => '700',
				)
			)
			. "</div>\n<!-- /wp:group -->";

		$text = '<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group">'
			. pumppress_sites_heading( $step[0], 3 ) . "\n\n"
			. pumppress_sites_paragraph( pumppress_sites_text( $step[1] ), 'muted', '' )
			. "</div>\n<!-- /wp:group -->";

		$out[] = '<!-- wp:group {"className":"wheels-step","style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"24px","bottom":"24px"},"blockGap":"44px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->' . "\n"
			. '<div class="wp-block-group wheels-step" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;padding-top:24px;padding-bottom:24px">'
			. $number . "\n\n" . $text
			. "</div>\n<!-- /wp:group -->";
	}

	return '<!-- wp:group {"className":"wheels-steps","style":{"spacing":{"blockGap":"0","margin":{"top":"36px"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group wheels-steps" style="margin-top:36px">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * Lessons.
 *
 * @return array<int, array<string, string>>
 */
function pumppress_sites_wheels_lessons() {
	return array(
		array(
			'slug'   => 'manual',
			'title'  => __( 'Manual lessons', 'pumpmedya-sites' ),
			'blurb'  => __( 'The standard licence. Two-hour lessons work best for most learners, and we pick you up from home, work or college.', 'pumpmedya-sites' ),
			'from'   => __( '£38 per hour', 'pumpmedya-sites' ),
			'detail' => __( 'Two-hour lesson £76', 'pumpmedya-sites' ),
			'book'   => __( 'Book manual lessons', 'pumpmedya-sites' ),
			'img'    => 'manual.svg',
		),
		array(
			'slug'   => 'automatic',
			'title'  => __( 'Automatic lessons', 'pumpmedya-sites' ),
			'blurb'  => __( 'No clutch, no stalling, no hill starts to worry about. Most automatic learners test in fewer hours than manual learners.', 'pumpmedya-sites' ),
			'from'   => __( '£40 per hour', 'pumpmedya-sites' ),
			'detail' => __( 'Two-hour lesson £80', 'pumpmedya-sites' ),
			'book'   => __( 'Book automatic lessons', 'pumpmedya-sites' ),
			'img'    => 'automatic.svg',
		),
		array(
			'slug'   => 'intensive',
			'title'  => __( 'Intensive courses', 'pumpmedya-sites' ),
			'blurb'  => __( 'Licence in two to three weeks. We hold test slots back for course learners, so your date is booked before you start.', 'pumpmedya-sites' ),
			'from'   => __( '£1,090', 'pumpmedya-sites' ),
			'detail' => __( '30 hours over two weeks, test included', 'pumpmedya-sites' ),
			'book'   => __( 'Book intensive courses', 'pumpmedya-sites' ),
			'img'    => 'intensive.svg',
		),
		array(
			'slug'   => 'refresher',
			'title'  => __( 'Refresher lessons', 'pumpmedya-sites' ),
			'blurb'  => __( 'Passed years ago and lost your nerve, or new to UK roads. No minimum block, book two hours and see how you feel.', 'pumpmedya-sites' ),
			'from'   => __( '£38 per hour', 'pumpmedya-sites' ),
			'detail' => __( 'Assessment drive first', 'pumpmedya-sites' ),
			'book'   => __( 'Book refresher lessons', 'pumpmedya-sites' ),
			'img'    => 'refresher.svg',
		),
		array(
			'slug'   => 'motorway',
			'title'  => __( 'Motorway lessons', 'pumpmedya-sites' ),
			'blurb'  => __( 'Legal since 2018 for learners, and worth doing. The M1 at Junction 25 in a dual-control car beats your first solo run.', 'pumpmedya-sites' ),
			'from'   => __( '£42 per hour', 'pumpmedya-sites' ),
			'detail' => __( 'Two hours minimum', 'pumpmedya-sites' ),
			'book'   => __( 'Book motorway lessons', 'pumpmedya-sites' ),
			'img'    => 'motorway.svg',
		),
		array(
			'slug'   => 'pass-plus',
			'title'  => __( 'Pass Plus', 'pumpmedya-sites' ),
			'blurb'  => __( 'Six modules after you pass: town, rural, night, dual carriageway, motorway and all weathers. Some insurers cut the premium.', 'pumpmedya-sites' ),
			'from'   => __( '£185', 'pumpmedya-sites' ),
			'detail' => __( 'Six hours, one or two days', 'pumpmedya-sites' ),
			'book'   => __( 'Book pass plus', 'pumpmedya-sites' ),
			'img'    => 'pass-plus.svg',
		),
	);
}

/**
 * Lesson cards for the home page.
 *
 * @return string
 */
function pumppress_sites_wheels_lesson_cards() {
	$out = array();
	foreach ( pumppress_sites_wheels_lessons() as $lesson ) {
		$meta = '<!-- wp:group {"className":"wheels-card-meta","style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"10px"},"blockGap":"12px"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->' . "\n"
			. '<div class="wp-block-group wheels-card-meta" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;padding-top:10px">'
			. pumppress_sites_wheels_p(
				pumppress_sites_text( $lesson['from'] ),
				array(
					'color'  => 'teal-deep',
					'family' => 'display',
					'fs'     => '18px',
					'weight' => '700',
				)
			) . "\n\n"
			. pumppress_sites_wheels_p(
				pumppress_sites_text( $lesson['detail'] ),
				array(
					'color' => 'subtle',
					'fs'    => '13px',
					'align' => 'right',
				)
			)
			. "</div>\n<!-- /wp:group -->";

		$body = '<!-- wp:group {"className":"wheels-card-body","style":{"spacing":{"padding":{"top":"18px","bottom":"22px","left":"20px","right":"20px"},"blockGap":"9px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group wheels-card-body" style="padding-top:18px;padding-right:20px;padding-bottom:22px;padding-left:20px">'
			. pumppress_sites_join(
				array(
					pumppress_sites_wheels_heading( '<a href="' . esc_url( pumppress_sites_wheels_url( 'lessons' ) . '#' . $lesson['slug'] ) . '">' . pumppress_sites_text( $lesson['title'] ) . '</a>', 3 ),
					pumppress_sites_paragraph( pumppress_sites_text( $lesson['blurb'] ), 'muted', 'small' ),
					$meta,
				)
			)
			. "</div>\n<!-- /wp:group -->";

		$out[] = pumppress_sites_wheels_card( pumppress_sites_wheels_image( $lesson['img'], $lesson['title'], '16/10' ) . "\n\n" . $body, 'wheels-card wheels-card-link' );
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '17rem', '', '20px' );
}

/**
 * Lesson rows for the lessons page: picture, text and price.
 *
 * @return string
 */
function pumppress_sites_wheels_lesson_rows() {
	$out = array();
	foreach ( pumppress_sites_wheels_lessons() as $lesson ) {
		$middle = pumppress_sites_join(
			array(
				pumppress_sites_heading( $lesson['title'], 3 ),
				pumppress_sites_paragraph( pumppress_sites_text( $lesson['blurb'] ), 'muted', '' ),
				pumppress_sites_buttons( array( pumppress_sites_wheels_button( $lesson['book'], pumppress_sites_wheels_url( 'contact' ), 'line' ) ), '30' ),
			)
		);

		$meta = '<!-- wp:group {"className":"wheels-row-meta","style":{"spacing":{"blockGap":"4px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group wheels-row-meta">'
			. pumppress_sites_wheels_p(
				pumppress_sites_text( $lesson['from'] ),
				array(
					'color'  => 'teal-deep',
					'family' => 'display',
					'fs'     => '24px',
					'weight' => '700',
					'align'  => 'right',
				)
			) . "\n\n"
			. pumppress_sites_wheels_p(
				pumppress_sites_text( $lesson['detail'] ),
				array(
					'color' => 'subtle',
					'fs'    => '14px',
					'align' => 'right',
				)
			)
			. "</div>\n<!-- /wp:group -->";

		$columns = '<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"18px","left":"26px"}}}} -->' . "\n"
			. '<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"280px"} -->' . "\n"
			. '<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:280px">' . pumppress_sites_wheels_image( $lesson['img'], $lesson['title'], '4/3', '12px' ) . "</div>\n<!-- /wp:column -->\n\n"
			. '<!-- wp:column {"verticalAlignment":"center"} -->' . "\n"
			. '<div class="wp-block-column is-vertically-aligned-center">' . $middle . "</div>\n<!-- /wp:column -->\n\n"
			. '<!-- wp:column {"verticalAlignment":"center","width":"200px"} -->' . "\n"
			. '<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:200px">' . $meta . "</div>\n<!-- /wp:column --></div>\n<!-- /wp:columns -->";

		$out[] = '<!-- wp:group {"className":"wheels-row","style":{"border":{"color":"var:preset|color|line","width":"1px","style":"solid","radius":"18px"},"spacing":{"padding":{"top":"18px","bottom":"18px","left":"18px","right":"18px"}}},"layout":{"type":"default"},"anchor":"' . $lesson['slug'] . '"} -->' . "\n"
			. '<div class="wp-block-group wheels-row has-border-color" id="' . esc_attr( $lesson['slug'] ) . '" style="border-color:var(--wp--preset--color--line);border-style:solid;border-width:1px;border-radius:18px;padding-top:18px;padding-right:18px;padding-bottom:18px;padding-left:18px">'
			. $columns . "</div>\n<!-- /wp:group -->";
	}

	return '<!-- wp:group {"style":{"spacing":{"blockGap":"18px"}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * Block booking: the 20 hour block, then the price table for every block.
 *
 * @return string
 */
function pumppress_sites_wheels_block_card() {
	$blocks = array(
		array( __( '10 hours', 'pumpmedya-sites' ), __( '£360', 'pumpmedya-sites' ), __( '£36.00', 'pumpmedya-sites' ), __( '£20', 'pumpmedya-sites' ) ),
		array( __( '20 hours', 'pumpmedya-sites' ), __( '£700', 'pumpmedya-sites' ), __( '£35.00', 'pumpmedya-sites' ), __( '£60', 'pumpmedya-sites' ) ),
		array( __( '30 hours', 'pumpmedya-sites' ), __( '£1,020', 'pumpmedya-sites' ), __( '£34.00', 'pumpmedya-sites' ), __( '£120', 'pumpmedya-sites' ) ),
		array( __( '40 hours', 'pumpmedya-sites' ), __( '£1,320', 'pumpmedya-sites' ), __( '£33.00', 'pumpmedya-sites' ), __( '£200', 'pumpmedya-sites' ) ),
	);

	$left = pumppress_sites_join(
		array(
			'<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->' . "\n"
				. '<div class="wp-block-group">' . pumppress_sites_pill( $blocks[1][0], 'sun', 'contrast' ) . "\n\n" . pumppress_sites_pill( __( 'Most popular', 'pumpmedya-sites' ), 'surface', 'teal-deep' ) . "</div>\n<!-- /wp:group -->",
			pumppress_sites_wheels_p(
				pumppress_sites_text( $blocks[1][1] ),
				array(
					'size'   => 'xx-large',
					'family' => 'display',
					'weight' => '700',
					'ls'     => '-0.03em',
					'lh'     => '1',
					'class'  => 'wheels-block-total',
				)
			),
			pumppress_sites_wheels_p( esc_html__( 'Paid in one go, or split into two payments with nothing added.', 'pumpmedya-sites' ), array( 'color' => 'subtle', 'fs' => '13px' ) ),
		)
	);

	$facts = array();
	foreach (
		array(
			array( __( 'Per hour', 'pumpmedya-sites' ), $blocks[1][2] ),
			array( __( 'You save', 'pumpmedya-sites' ), $blocks[1][3] ),
			array( __( 'Typical span', 'pumpmedya-sites' ), __( '5 to 10 weeks', 'pumpmedya-sites' ) ),
		) as $fact
	) {
		$facts[] = '<!-- wp:group {"style":{"border":{"radius":"12px"},"spacing":{"padding":{"top":"14px","bottom":"14px","left":"16px","right":"16px"}}},"backgroundColor":"cloud","layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group has-cloud-background-color has-background" style="border-radius:12px;padding-top:14px;padding-right:16px;padding-bottom:14px;padding-left:16px">'
			. pumppress_sites_wheels_fact(
				$fact[0],
				pumppress_sites_text( $fact[1] ),
				array(
					'family' => 'display',
					'fs'     => '22px',
					'weight' => '700',
				)
			)
			. "</div>\n<!-- /wp:group -->";
	}

	$top = '<!-- wp:group {"style":{"spacing":{"padding":{"top":"28px","bottom":"28px","left":"26px","right":"26px"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group" style="padding-top:28px;padding-right:26px;padding-bottom:28px;padding-left:26px">'
		. pumppress_sites_columns( $left, pumppress_sites_grid( implode( "\n\n", $facts ), 3, '9rem', '', '14px' ), '45%', 'center' )
		. "</div>\n<!-- /wp:group -->";

	$body = '';
	foreach ( $blocks as $block ) {
		$body .= '<tr><th scope="row">' . pumppress_sites_text( $block[0] ) . '</th><td>' . pumppress_sites_text( $block[1] ) . '</td><td>' . pumppress_sites_text( $block[2] ) . '</td><td>' . pumppress_sites_text( $block[3] ) . '</td></tr>';
	}

	$table = '<!-- wp:table {"hasFixedLayout":false,"className":"wheels-table wheels-blocks"} -->' . "\n"
		. '<figure class="wp-block-table wheels-table wheels-blocks"><table><thead><tr><th scope="col">' . esc_html__( 'Block', 'pumpmedya-sites' ) . '</th><th scope="col">' . esc_html__( 'Price', 'pumpmedya-sites' ) . '</th><th scope="col">' . esc_html__( 'Per hour', 'pumpmedya-sites' ) . '</th><th scope="col">' . esc_html__( 'Saving', 'pumpmedya-sites' ) . '</th></tr></thead>'
		. '<tbody>' . $body . '</tbody></table>'
		. '<figcaption class="wp-element-caption">' . esc_html__( 'Every block is against the manual rate of £38 per hour. Automatic blocks are £2 per hour more.', 'pumpmedya-sites' ) . '</figcaption></figure>'
		. "\n<!-- /wp:table -->";

	return '<!-- wp:group {"className":"wheels-panel","style":{"border":{"color":"var:preset|color|line","width":"1px","style":"solid","radius":"18px"},"spacing":{"blockGap":"0","margin":{"top":"36px"}}},"backgroundColor":"base","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group wheels-panel has-border-color has-base-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:solid;border-width:1px;border-radius:18px;margin-top:36px">'
		. $top . "\n\n" . $table
		. "</div>\n<!-- /wp:group -->";
}

/**
 * A plain table in a white panel.
 *
 * @param string     $class   Table class.
 * @param string[]   $head    Column headings.
 * @param string[][] $rows    Rows: first cell is the row header (HTML), the rest text.
 * @param string     $caption Caption.
 * @return string
 */
function pumppress_sites_wheels_table_panel( $class, array $head, array $rows, $caption ) {
	$thead = '';
	foreach ( $head as $cell ) {
		$thead .= '<th scope="col">' . pumppress_sites_text( $cell ) . '</th>';
	}
	$body = '';
	foreach ( $rows as $row ) {
		$body .= '<tr><th scope="row">' . array_shift( $row ) . '</th>';
		foreach ( $row as $cell ) {
			$body .= '<td>' . pumppress_sites_text( $cell ) . '</td>';
		}
		$body .= '</tr>';
	}

	$table = '<!-- wp:table {"hasFixedLayout":false,"className":"wheels-table ' . $class . '"} -->' . "\n"
		. '<figure class="wp-block-table wheels-table ' . $class . '"><table><thead><tr>' . $thead . '</tr></thead><tbody>' . $body . '</tbody></table>'
		. '<figcaption class="wp-element-caption">' . pumppress_sites_text( $caption ) . '</figcaption></figure>'
		. "\n<!-- /wp:table -->";

	return '<!-- wp:group {"className":"wheels-panel","style":{"border":{"color":"var:preset|color|line","width":"1px","style":"solid","radius":"18px"},"spacing":{"blockGap":"0","margin":{"top":"36px"}}},"backgroundColor":"base","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group wheels-panel has-border-color has-base-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:solid;border-width:1px;border-radius:18px;margin-top:36px">'
		. $table . "</div>\n<!-- /wp:group -->";
}

/**
 * Intensive course date cards.
 *
 * @return string
 */
function pumppress_sites_wheels_dates() {
	$dates = array(
		array( __( 'Monday 15 September', 'pumpmedya-sites' ), __( '30 hours over two weeks', 'pumpmedya-sites' ), __( '£1,090', 'pumpmedya-sites' ), 2 ),
		array( __( 'Monday 29 September', 'pumpmedya-sites' ), __( '20 hours over ten days', 'pumpmedya-sites' ), __( '£740', 'pumpmedya-sites' ), 4 ),
		array( __( 'Monday 13 October', 'pumpmedya-sites' ), __( '40 hours over three weeks', 'pumpmedya-sites' ), __( '£1,420', 'pumpmedya-sites' ), 3 ),
		array( __( 'Monday 27 October', 'pumpmedya-sites' ), __( '30 hours over two weeks', 'pumpmedya-sites' ), __( '£1,090', 'pumpmedya-sites' ), 5 ),
	);

	$out = array();
	foreach ( $dates as $date ) {
		/* translators: %d: number of places left on the course. */
		$seats = sprintf( _n( '%d place left', '%d places left', $date[3], 'pumpmedya-sites' ), $date[3] );
		$inner = pumppress_sites_join(
			array(
				pumppress_sites_wheels_p(
					pumppress_sites_text( $date[0] ),
					array(
						'family' => 'display',
						'fs'     => '18px',
						'weight' => '700',
						'lh'     => '1.3',
					)
				),
				pumppress_sites_wheels_p( pumppress_sites_text( $date[1] ), array( 'color' => 'subtle', 'fs' => '13px' ) ),
				pumppress_sites_wheels_p(
					pumppress_sites_text( $date[2] ),
					array(
						'color'  => 'teal-deep',
						'family' => 'display',
						'fs'     => '26px',
						'weight' => '700',
						'lh'     => '1.3',
					)
				),
				'<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"}} -->' . "\n" . '<div class="wp-block-group">' . pumppress_sites_pill( $seats, $date[3] <= 2 ? 'sun-pale' : 'sun', 'contrast' ) . "</div>\n<!-- /wp:group -->",
			)
		);
		$out[] = pumppress_sites_wheels_card( $inner, 'wheels-date', '20px', '8px' );
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 4, '13rem', '', '16px' );
}

/**
 * Instructors.
 *
 * @return array<int, array<string, string>>
 */
function pumppress_sites_wheels_instructors() {
	return array(
		array(
			'name'  => __( 'Marcus Hale', 'pumpmedya-sites' ),
			'adi'   => __( 'ADI 481203', 'pumpmedya-sites' ),
			'car'   => __( 'Vauxhall Corsa, manual', 'pumpmedya-sites' ),
			'patch' => __( 'City centre, Sneinton, Bakersfield', 'pumpmedya-sites' ),
			'since' => '2011',
			'rate'  => '81%',
			'note'  => __( 'Teaches the whole test route network around Colwick in his sleep. Patient with stallers.', 'pumpmedya-sites' ),
			'face'  => 'team-marcus.svg',
			'img'   => 'manual.svg',
		),
		array(
			'name'  => __( 'Priya Nair', 'pumpmedya-sites' ),
			'adi'   => __( 'ADI 512884', 'pumpmedya-sites' ),
			'car'   => __( 'Toyota Yaris, automatic', 'pumpmedya-sites' ),
			'patch' => __( 'Beeston, Chilwell, Wollaton', 'pumpmedya-sites' ),
			'since' => '2014',
			'rate'  => '84%',
			'note'  => __( 'Our automatic lead. Half her pupils come to her after a bad experience elsewhere.', 'pumpmedya-sites' ),
			'face'  => 'team-priya.svg',
			'img'   => 'automatic.svg',
		),
		array(
			'name'  => __( 'Danny Okoro', 'pumpmedya-sites' ),
			'adi'   => __( 'ADI 469017', 'pumpmedya-sites' ),
			'car'   => __( 'Ford Fiesta, manual', 'pumpmedya-sites' ),
			'patch' => __( 'Arnold, Mapperley, Gedling', 'pumpmedya-sites' ),
			'since' => '2016',
			'rate'  => '76%',
			'note'  => __( 'Runs most of the intensive courses. Calm on a bad day, which is the whole job.', 'pumpmedya-sites' ),
			'face'  => 'team-danny.svg',
			'img'   => 'refresher.svg',
		),
		array(
			'name'  => __( 'Sofia Brennan', 'pumpmedya-sites' ),
			'adi'   => __( 'ADI 533476', 'pumpmedya-sites' ),
			'car'   => __( 'Volkswagen Golf, manual', 'pumpmedya-sites' ),
			'patch' => __( 'West Bridgford, Clifton, Ruddington', 'pumpmedya-sites' ),
			'since' => '2018',
			'rate'  => '79%',
			'note'  => __( 'Nervous-driver specialist, and the one to ask for if motorways worry you.', 'pumpmedya-sites' ),
			'face'  => 'team-sofia.svg',
			'img'   => 'intensive.svg',
		),
		array(
			'name'  => __( 'Rachel Duffy', 'pumpmedya-sites' ),
			'adi'   => __( 'ADI 504991', 'pumpmedya-sites' ),
			'car'   => __( 'MINI Hatch, manual', 'pumpmedya-sites' ),
			'patch' => __( 'Hucknall, Bulwell, Basford', 'pumpmedya-sites' ),
			'since' => '2013',
			'rate'  => '80%',
			'note'  => __( 'Teaches evenings and Saturdays, so shift workers and students can actually get a slot.', 'pumpmedya-sites' ),
			'face'  => 'team-rachel.svg',
			'img'   => 'pass-plus.svg',
		),
	);
}

/**
 * Instructor cards: the car, the instructor's initials over its corner.
 *
 * @param int  $count  Number of instructors from the top.
 * @param bool $covers Show the area each instructor covers.
 * @return string
 */
function pumppress_sites_wheels_people( $count = 5, $covers = true ) {
	$out = array();
	foreach ( array_slice( pumppress_sites_wheels_instructors(), 0, $count ) as $person ) {
		/* translators: 1: instructor name, 2: car. */
		$car_alt = sprintf( __( '%1$s teaches in a %2$s', 'pumpmedya-sites' ), $person['name'], $person['car'] );
		/* translators: 1: ADI number, 2: year. */
		$role = sprintf( __( '%1$s · teaching since %2$s', 'pumpmedya-sites' ), $person['adi'], $person['since'] );

		$facts = array(
			pumppress_sites_wheels_fact( __( 'Car', 'pumpmedya-sites' ), pumppress_sites_text( $person['car'] ), array( 'fs' => '15px', 'weight' => '600' ) ),
			pumppress_sites_wheels_fact( __( 'First-time passes', 'pumpmedya-sites' ), pumppress_sites_text( $person['rate'] ), array( 'fs' => '15px', 'weight' => '600' ) ),
		);
		if ( $covers ) {
			$facts[] = pumppress_sites_wheels_fact( __( 'Covers', 'pumpmedya-sites' ), pumppress_sites_text( $person['patch'] ), array( 'fs' => '14px', 'weight' => '500' ) );
		}

		$face = '<!-- wp:group {"className":"wheels-face","layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group wheels-face">' . pumppress_sites_wheels_image( $person['face'], '', '1', '50%' ) . "</div>\n<!-- /wp:group -->";

		$body = '<!-- wp:group {"className":"wheels-person-body","style":{"spacing":{"padding":{"bottom":"22px","left":"20px","right":"20px"},"blockGap":"10px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group wheels-person-body" style="padding-right:20px;padding-bottom:22px;padding-left:20px">'
			. pumppress_sites_join(
				array(
					$face,
					'<!-- wp:group {"style":{"spacing":{"blockGap":"2px"}},"layout":{"type":"default"}} -->' . "\n"
						. '<div class="wp-block-group">' . pumppress_sites_heading( $person['name'], 3 ) . "\n\n"
						. pumppress_sites_wheels_p( pumppress_sites_text( $role ), array( 'color' => 'subtle', 'fs' => '14px' ) )
						. "</div>\n<!-- /wp:group -->",
					pumppress_sites_paragraph( pumppress_sites_text( $person['note'] ), 'muted', 'small' ),
					pumppress_sites_grid( implode( "\n\n", $facts ), count( $facts ), '6rem', '30', '10px' ),
				)
			)
			. "</div>\n<!-- /wp:group -->";

		$out[] = pumppress_sites_wheels_card( pumppress_sites_wheels_image( $person['img'], $car_alt, '16/10' ) . "\n\n" . $body, 'wheels-card wheels-person' );
	}

	// Rows of three; a shorter last row gets its own grid so no cell stays empty.
	$rows = array();
	foreach ( array_chunk( $out, 3 ) as $index => $chunk ) {
		$rows[] = pumppress_sites_grid( implode( "\n\n", $chunk ), count( $chunk ), '17rem', $index ? '40' : '', '22px' );
	}
	return implode( "\n\n", $rows );
}

/**
 * Review cards.
 *
 * @return string
 */
function pumppress_sites_wheels_reviews() {
	$reviews = array(
		array( __( 'Passed first time with three minors after failing twice with another school. Priya explained the same things in a way that finally stuck.', 'pumpmedya-sites' ), __( 'Aisha R., Beeston', 'pumpmedya-sites' ) ),
		array( __( 'Did the two-week intensive around a new job. Test was booked before I started, which is the only reason it worked.', 'pumpmedya-sites' ), __( 'Tom C., Arnold', 'pumpmedya-sites' ) ),
		array( __( 'I am 47 and had not driven since 2004. Sofia never once made me feel daft about it. Back on the road in eleven hours.', 'pumpmedya-sites' ), __( 'Grace W., West Bridgford', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $reviews as $review ) {
		$out[] = '<!-- wp:group {"style":{"border":{"radius":"18px"},"spacing":{"padding":{"top":"24px","bottom":"24px","left":"24px","right":"24px"},"blockGap":"12px"}},"backgroundColor":"surface","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->' . "\n"
			. '<div class="wp-block-group has-surface-background-color has-background" style="border-radius:18px;padding-top:24px;padding-right:24px;padding-bottom:24px;padding-left:24px">'
			. '<!-- wp:paragraph {"style":{"typography":{"letterSpacing":"3px"}},"textColor":"sun-deep"} -->' . "\n" . '<p class="has-sun-deep-color has-text-color" style="letter-spacing:3px">★★★★★</p>' . "\n<!-- /wp:paragraph -->\n\n"
			. pumppress_sites_wheels_p( pumppress_sites_text( $review[0] ), array( 'fs' => '16px', 'class' => 'wheels-review-text' ) ) . "\n\n"
			. pumppress_sites_wheels_p(
				pumppress_sites_text( $review[1] ),
				array(
					'color'  => 'subtle',
					'fs'     => '13px',
					'weight' => '600',
				)
			)
			. "</div>\n<!-- /wp:group -->";
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '17rem', '', '20px' );
}

/**
 * Test centres.
 *
 * @return array<int, array<int, string>> Name, postcode, wait, centre pass rate, note.
 */
function pumppress_sites_wheels_centres() {
	return array(
		array( __( 'Nottingham (Colwick)', 'pumpmedya-sites' ), 'NG4 2JT', __( '9 weeks', 'pumpmedya-sites' ), '52%', __( 'Our main centre. Roundabouts on the A612 catch people out, so we drill them.', 'pumpmedya-sites' ) ),
		array( __( 'Chilwell', 'pumpmedya-sites' ), 'NG9 6DQ', __( '11 weeks', 'pumpmedya-sites' ), '57%', __( 'Quieter routes, tight residential turns. Good first choice for automatic learners.', 'pumpmedya-sites' ) ),
		array( __( 'Watnall', 'pumpmedya-sites' ), 'NG16 1HR', __( '7 weeks', 'pumpmedya-sites' ), '55%', __( 'Rural sections and a fast A611. Shortest waiting list of the three most weeks.', 'pumpmedya-sites' ) ),
		array( __( 'Loughborough', 'pumpmedya-sites' ), 'LE11 5QR', __( '6 weeks', 'pumpmedya-sites' ), '58%', __( 'Worth the drive when Colwick is booked out. We take you there and back on the day.', 'pumpmedya-sites' ) ),
	);
}

/**
 * Test centre table for the instructors page.
 *
 * @return string
 */
function pumppress_sites_wheels_centres_table() {
	$rows = array();
	foreach ( pumppress_sites_wheels_centres() as $centre ) {
		$rows[] = array( '<strong>' . pumppress_sites_text( $centre[0] ) . '</strong><br>' . pumppress_sites_text( $centre[4] ), $centre[1], $centre[2], $centre[3] );
	}

	return pumppress_sites_wheels_table_panel(
		'wheels-centres',
		array( __( 'Centre', 'pumpmedya-sites' ), __( 'Postcode', 'pumpmedya-sites' ), __( 'Typical wait', 'pumpmedya-sites' ), __( 'Centre pass rate', 'pumpmedya-sites' ) ),
		$rows,
		__( 'Pass rates are the published DVSA figures for the centre, not ours. Waits are what we saw last month.', 'pumpmedya-sites' )
	);
}

/**
 * Test centre cards for the contact page.
 *
 * @return string
 */
function pumppress_sites_wheels_centre_cards() {
	$out = array();
	foreach ( pumppress_sites_wheels_centres() as $centre ) {
		/* translators: %s: waiting time, for example "9 weeks". */
		$wait = sprintf( __( '%s wait', 'pumpmedya-sites' ), $centre[2] );
		/* translators: %s: pass rate, for example "52%". */
		$rate = sprintf( __( '%s centre pass rate', 'pumpmedya-sites' ), $centre[3] );

		$meta = '<!-- wp:group {"className":"wheels-card-meta","style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"10px"},"blockGap":"12px"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->' . "\n"
			. '<div class="wp-block-group wheels-card-meta" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;padding-top:10px">'
			. pumppress_sites_wheels_p(
				pumppress_sites_text( $wait ),
				array(
					'color'  => 'teal-deep',
					'family' => 'display',
					'fs'     => '18px',
					'weight' => '700',
				)
			) . "\n\n"
			. pumppress_sites_wheels_p(
				pumppress_sites_text( $rate ),
				array(
					'color' => 'subtle',
					'fs'    => '13px',
					'align' => 'right',
				)
			)
			. "</div>\n<!-- /wp:group -->";

		$body = '<!-- wp:group {"className":"wheels-card-body","style":{"spacing":{"padding":{"top":"18px","bottom":"22px","left":"20px","right":"20px"},"blockGap":"9px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group wheels-card-body" style="padding-top:18px;padding-right:20px;padding-bottom:22px;padding-left:20px">'
			. pumppress_sites_join(
				array(
					pumppress_sites_heading( $centre[0], 3 ),
					pumppress_sites_paragraph( pumppress_sites_text( $centre[4] ), 'muted', 'small' ),
					$meta,
				)
			)
			. "</div>\n<!-- /wp:group -->";

		$out[] = pumppress_sites_wheels_card( $body );
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 4, '13rem', '', '20px' );
}

/**
 * Text cards (about page).
 *
 * @param array<int, array{0: string, 1: string}> $items Title and text pairs.
 * @return string
 */
function pumppress_sites_wheels_text_cards( array $items ) {
	$out = array();
	foreach ( $items as $item ) {
		$body = '<!-- wp:group {"className":"wheels-card-body","style":{"spacing":{"padding":{"top":"18px","bottom":"22px","left":"20px","right":"20px"},"blockGap":"9px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group wheels-card-body" style="padding-top:18px;padding-right:20px;padding-bottom:22px;padding-left:20px">'
			. pumppress_sites_heading( $item[0], 3 ) . "\n\n"
			. pumppress_sites_paragraph( pumppress_sites_text( $item[1] ), 'muted', 'small' )
			. "</div>\n<!-- /wp:group -->";
		$out[] = pumppress_sites_wheels_card( $body );
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '17rem', '', '20px' );
}

/**
 * Stats: big teal figure and a line.
 *
 * @param array<int, array{0: string, 1: string}> $stats Figure and text pairs.
 * @return string
 */
function pumppress_sites_wheels_stats( array $stats ) {
	$out = array();
	foreach ( $stats as $stat ) {
		$out[] = '<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group">'
			. pumppress_sites_wheels_p(
				pumppress_sites_text( $stat[0] ),
				array(
					'color'  => 'teal-deep',
					'family' => 'display',
					'fs'     => '34px',
					'weight' => '700',
					'lh'     => '1',
				)
			) . "\n\n"
			. pumppress_sites_wheels_p( pumppress_sites_text( $stat[1] ), array( 'color' => 'muted', 'fs' => '14px' ) )
			. "</div>\n<!-- /wp:group -->";
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '8rem', '40', '18px' );
}

/**
 * Questions, as details blocks. The first one is open.
 *
 * @return string
 */
function pumppress_sites_wheels_faqs() {
	$faqs = array(
		array( __( 'How many hours will I need?', 'pumpmedya-sites' ), __( 'The DVSA average is 45 hours with an instructor plus around 20 hours of private practice. Our learners average 38 hours, and your instructor gives you a number after the assessment drive rather than a guess now.', 'pumpmedya-sites' ) ),
		array( __( 'Do you use your own car for the test?', 'pumpmedya-sites' ), __( 'Yes. The test fee is included in intensive course prices, and £62 as an add-on otherwise, which covers the DVSA fee and the hour either side of the test.', 'pumpmedya-sites' ) ),
		array( __( 'Can I pay in instalments?', 'pumpmedya-sites' ), __( 'Block bookings can be split across two payments, the first before lesson one and the second at the halfway point. There is no interest and no credit check.', 'pumpmedya-sites' ) ),
		array( __( 'What if I need to cancel a lesson?', 'pumpmedya-sites' ), __( 'Give us 48 hours and we move it for free. Inside 48 hours we charge half the lesson, unless you are ill, in which case we do not.', 'pumpmedya-sites' ) ),
		array( __( 'Do you teach drivers who already hold a foreign licence?', 'pumpmedya-sites' ), __( 'Often. Start with a two-hour assessment drive and we will tell you honestly whether you need six hours or twenty before a UK test.', 'pumpmedya-sites' ) ),
		array( __( 'Is there anything for anxious drivers?', 'pumpmedya-sites' ), __( 'Yes. Ask for a low-traffic start: we begin on the industrial estates off Colwick Loop Road at 07:00 on a Sunday, and build from there.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $faqs as $index => $faq ) {
		$open  = 0 === $index;
		$attrs = $open ? ' {"showContent":true,"className":"wheels-faq"}' : ' {"className":"wheels-faq"}';
		$out[] = "<!-- wp:details{$attrs} -->\n<details class=\"wp-block-details wheels-faq\"" . ( $open ? ' open' : '' ) . '><summary>' . pumppress_sites_text( $faq[0] ) . '</summary>'
			. pumppress_sites_paragraph( pumppress_sites_text( $faq[1] ), 'muted', '' )
			. "</details>\n<!-- /wp:details -->";
	}

	return '<!-- wp:group {"className":"wheels-faqs","style":{"spacing":{"blockGap":"0","margin":{"top":"32px"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group wheels-faqs" style="margin-top:32px">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * Contact details with a yellow rule on the left.
 *
 * @return string
 */
function pumppress_sites_wheels_contact_list() {
	$pairs = array(
		array( __( 'Phone', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_wheels_phone_href() ) . '">' . pumppress_sites_text( pumppress_sites_wheels_phone() ) . '</a>' ),
		array( __( 'WhatsApp', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_wheels_whatsapp() ) . '">' . esc_html__( 'Message the office', 'pumpmedya-sites' ) . '</a>' ),
		array( __( 'Email', 'pumpmedya-sites' ), '<a href="mailto:' . esc_attr( pumppress_sites_wheels_email() ) . '">' . pumppress_sites_text( pumppress_sites_wheels_email() ) . '</a>' ),
		array( __( 'Office hours', 'pumpmedya-sites' ), esc_html__( 'Mon to Fri 7:00 to 20:00, Sat 8:00 to 17:00', 'pumpmedya-sites' ) ),
		array( __( 'Office', 'pumpmedya-sites' ), esc_html__( 'Suite 3, Castle Wharf House, Canal Street, Nottingham NG1 7EH', 'pumpmedya-sites' ) ),
		array( __( 'Lessons run', 'pumpmedya-sites' ), esc_html__( '07:00 to 21:00, seven days, including bank holidays', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $pairs as $pair ) {
		$out[] = '<!-- wp:group {"style":{"border":{"left":{"color":"var:preset|color|sun","style":"solid","width":"3px"}},"spacing":{"padding":{"left":"16px"},"blockGap":"2px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group" style="border-left-color:var(--wp--preset--color--sun);border-left-style:solid;border-left-width:3px;padding-left:16px">'
			. pumppress_sites_wheels_p(
				pumppress_sites_text( $pair[0] ),
				array(
					'color'  => 'subtle',
					'fs'     => '12px',
					'weight' => '700',
					'ls'     => '0.1em',
					'tt'     => 'uppercase',
				)
			) . "\n\n"
			. pumppress_sites_paragraph( $pair[1], '', '' )
			. "</div>\n<!-- /wp:group -->";
	}

	return '<!-- wp:group {"className":"wheels-list","style":{"spacing":{"blockGap":"16px","margin":{"top":"24px"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group wheels-list" style="margin-top:24px">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * Booking card for the contact page: what to tell us, then call or message.
 *
 * @return string
 */
function pumppress_sites_wheels_request_card() {
	$label = array(
		'color'  => 'muted',
		'fs'     => '13px',
		'weight' => '600',
	);

	$list = static function ( array $items ) {
		$li = array();
		foreach ( $items as $item ) {
			$li[] = "<!-- wp:list-item -->\n<li>" . pumppress_sites_text( $item ) . "</li>\n<!-- /wp:list-item -->";
		}
		return '<!-- wp:list {"className":"wheels-ticks wheels-ticks-small","textColor":"muted","fontSize":"small"} -->' . "\n"
			. '<ul class="wp-block-list wheels-ticks wheels-ticks-small has-muted-color has-text-color has-small-font-size">' . implode( "\n\n", $li ) . "</ul>\n<!-- /wp:list -->";
	};

	$inner = pumppress_sites_join(
		array(
			pumppress_sites_wheels_p( esc_html__( 'What are you after?', 'pumpmedya-sites' ), $label ),
			$list(
				array(
					__( 'Manual lessons', 'pumpmedya-sites' ),
					__( 'Automatic lessons', 'pumpmedya-sites' ),
					__( 'Intensive course', 'pumpmedya-sites' ),
					__( 'Refresher lessons', 'pumpmedya-sites' ),
					__( 'Motorway lessons', 'pumpmedya-sites' ),
					__( 'Pass Plus', 'pumpmedya-sites' ),
				)
			),
			pumppress_sites_wheels_p( esc_html__( 'Licence status', 'pumpmedya-sites' ), $label ),
			$list(
				array(
					__( 'Provisional, no lessons yet', 'pumpmedya-sites' ),
					__( 'Part way through with another school', 'pumpmedya-sites' ),
					__( 'Theory passed, test not booked', 'pumpmedya-sites' ),
					__( 'Test booked already', 'pumpmedya-sites' ),
					__( 'Full licence, want a refresher', 'pumpmedya-sites' ),
				)
			),
			pumppress_sites_wheels_p( esc_html__( 'Anything we should know?', 'pumpmedya-sites' ), $label ),
			pumppress_sites_paragraph( esc_html__( 'Days that suit you, nerves, a test date, anything', 'pumpmedya-sites' ), 'muted', 'small' ),
			pumppress_sites_buttons(
				array(
					pumppress_sites_wheels_button( pumppress_sites_wheels_call_label(), pumppress_sites_wheels_phone_href(), 'teal', true ),
					pumppress_sites_wheels_button( __( 'Message on WhatsApp', 'pumpmedya-sites' ), pumppress_sites_wheels_whatsapp(), 'line', true ),
				),
				'30'
			),
			pumppress_sites_wheels_p( esc_html__( 'We reply the same day, every day. Your details go nowhere else.', 'pumpmedya-sites' ), array( 'color' => 'subtle', 'fs' => '13px' ) ),
		)
	);

	return pumppress_sites_wheels_card( $inner, 'wheels-request', '24px', '13px', 'cloud' );
}

/**
 * Map placeholder.
 *
 * @return string
 */
function pumppress_sites_wheels_map() {
	return '<!-- wp:group {"style":{"spacing":{"margin":{"top":"24px"}},"dimensions":{"minHeight":"300px"},"border":{"width":"2px","style":"dashed","color":"var:preset|color|line","radius":"18px"}},"backgroundColor":"surface","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->' . "\n"
		. '<div class="wp-block-group has-border-color has-surface-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:dashed;border-width:2px;border-radius:18px;margin-top:24px;min-height:300px">'
		. pumppress_sites_wheels_p(
			esc_html__( 'Google Map embed goes here', 'pumpmedya-sites' ),
			array(
				'color' => 'subtle',
				'fs'    => '14px',
				'ls'    => '0.08em',
				'tt'    => 'uppercase',
			)
		)
		. "</div>\n<!-- /wp:group -->";
}
