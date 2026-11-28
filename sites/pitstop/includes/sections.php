<?php
/**
 * Fenwick Autos: content and site specific sections used by the Fenwick Autos patterns.
 *
 * Generic pieces (sections, headings, buttons, grids, columns, images) come
 * from the shared library in includes/blocks.php; this file holds only the
 * Fenwick Autos content and its colour choices. Everything returns block
 * markup in the form the block editor saves, so a page opened and saved in
 * the editor without changes keeps the same content. Text is translatable and
 * escaped here; the patterns print the result.
 *
 * Fenwick Autos is a fictional business. Every name, price, registration and
 * invoice is invented for the demo.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

if ( function_exists( 'pumppress_sites_pitstop_board' ) ) {
	return;
}

/**
 * Phone number shown on the site.
 *
 * @return string
 */
function pumppress_sites_pitstop_phone() {
	return '01332 496 118';
}

/**
 * Phone link.
 *
 * @return string
 */
function pumppress_sites_pitstop_phone_href() {
	return 'tel:+441332496118';
}

/**
 * Chat link.
 *
 * @return string
 */
function pumppress_sites_pitstop_whatsapp() {
	return 'https://wa.me/447700900414';
}

/**
 * Booking email address.
 *
 * @return string
 */
function pumppress_sites_pitstop_email() {
	return 'bookings@fenwickautos.example';
}

/**
 * Garage address.
 *
 * @return string
 */
function pumppress_sites_pitstop_address() {
	return __( 'Unit 7, Alfreton Road Trade Park, Derby DE21 4AB', 'pumpmedya-sites' );
}

/**
 * DVSA test station line.
 *
 * @return string
 */
function pumppress_sites_pitstop_vts_line() {
	return __( 'DVSA approved MOT centre VTS 41892', 'pumpmedya-sites' );
}

/**
 * Opening hours.
 *
 * @return array<int, array{0: string, 1: string}>
 */
function pumppress_sites_pitstop_hours() {
	return array(
		array( __( 'Mon to Fri', 'pumpmedya-sites' ), __( '8:00 to 18:00', 'pumpmedya-sites' ) ),
		array( __( 'Saturday', 'pumpmedya-sites' ), __( '8:00 to 13:00', 'pumpmedya-sites' ) ),
		array( __( 'Sunday', 'pumpmedya-sites' ), __( 'Closed', 'pumpmedya-sites' ) ),
	);
}

/**
 * URL of an imported Fenwick Autos page.
 *
 * @param string $page Page slug from site.json.
 * @return string
 */
function pumppress_sites_pitstop_url( $page ) {
	return pumppress_sites_page_url( 'pitstop', $page );
}

/**
 * Image block for a Fenwick Autos image.
 *
 * @param string $file   File in images/.
 * @param string $alt    Alt text.
 * @param string $ratio  Aspect ratio.
 * @param string $radius Border radius or ''.
 * @return string
 */
function pumppress_sites_pitstop_image( $file, $alt, $ratio = '4/3', $radius = '' ) {
	return pumppress_sites_image( 'pitstop', $file, $alt, $ratio, $radius );
}

/**
 * Spacing value for block JSON and for inline CSS: a preset number such as
 * "50" becomes the preset, anything else is used as is.
 *
 * @param string $value Preset number or CSS length.
 * @param bool   $css   True for the inline CSS form.
 * @return string
 */
function pumppress_sites_pitstop_space( $value, $css = false ) {
	if ( preg_match( '/^\d+$/', (string) $value ) && '0' !== (string) $value ) {
		return $css ? 'var(--wp--preset--spacing--' . $value . ')' : 'var:preset|spacing|' . $value;
	}
	return (string) $value;
}

/**
 * Colour value for block JSON and for inline CSS: a palette slug or a hex.
 *
 * @param string $color Palette slug or hex colour.
 * @param bool   $css   True for the inline CSS form.
 * @return string
 */
function pumppress_sites_pitstop_color( $color, $css = false ) {
	if ( 0 === strpos( $color, '#' ) ) {
		return $color;
	}
	return $css ? 'var(--wp--preset--color--' . $color . ')' : 'var:preset|color|' . $color;
}

/**
 * Group block.
 *
 * @param string $inner Inner blocks.
 * @param array  $a {
 *     Optional.
 *
 *     @type string   $layout Layout JSON.
 *     @type string   $align  full or wide.
 *     @type string   $class  Extra class.
 *     @type string   $anchor HTML anchor.
 *     @type string   $bg     Background palette slug.
 *     @type string   $text   Text palette slug.
 *     @type string   $size   Font size slug.
 *     @type string   $radius Border radius, or an array of corner => radius.
 *     @type array    $border All sides: color, width, style.
 *     @type array    $sides  Side => array( color, style, width ).
 *     @type array    $pad    top, right, bottom, left.
 *     @type string   $mt     Top margin.
 *     @type string   $mb     Bottom margin.
 *     @type string   $gap    Block gap.
 *     @type string   $minh   Minimum height.
 *     @type string   $shadow Box shadow.
 * }
 * @return string
 */
function pumppress_sites_pitstop_group( $inner, array $a = array() ) {
	$a = array_merge(
		array(
			'layout' => '{"type":"default"}',
			'align'  => '',
			'class'  => '',
			'anchor' => '',
			'bg'     => '',
			'text'   => '',
			'size'   => '',
			'radius' => '',
			'border' => array(),
			'sides'  => array(),
			'pad'    => array(),
			'mt'     => '',
			'mb'     => '',
			'gap'    => '',
			'minh'   => '',
			'shadow' => '',
		),
		$a
	);

	$json    = array();
	$classes = array( 'wp-block-group' );
	$css     = array();

	if ( $a['align'] ) {
		$json[]    = '"align":"' . $a['align'] . '"';
		$classes[] = 'align' . $a['align'];
	}

	$style = array();
	if ( $a['minh'] ) {
		$style[] = '"dimensions":{"minHeight":"' . $a['minh'] . '"}';
	}

	$border = array();
	if ( $a['radius'] ) {
		if ( is_array( $a['radius'] ) ) {
			$corners = array();
			foreach ( $a['radius'] as $corner => $value ) {
				$corners[] = '"' . $corner . '":"' . $value . '"';
			}
			$border[] = '"radius":{' . implode( ',', $corners ) . '}';
		} else {
			$border[] = '"radius":"' . $a['radius'] . '"';
		}
	}
	if ( $a['border'] ) {
		$border[]  = '"color":"' . pumppress_sites_pitstop_color( $a['border']['color'] ) . '"';
		$border[]  = '"width":"' . $a['border']['width'] . '"';
		$border[]  = '"style":"' . $a['border']['style'] . '"';
		$classes[] = 'has-border-color';
		$css[]     = 'border-color:' . pumppress_sites_pitstop_color( $a['border']['color'], true );
		$css[]     = 'border-style:' . $a['border']['style'];
		$css[]     = 'border-width:' . $a['border']['width'];
	}
	foreach ( $a['sides'] as $side => $edge ) {
		$border[] = '"' . $side . '":{"color":"' . pumppress_sites_pitstop_color( $edge[0] ) . '","style":"' . $edge[1] . '","width":"' . $edge[2] . '"}';
		$css[]    = 'border-' . $side . '-color:' . pumppress_sites_pitstop_color( $edge[0], true );
		$css[]    = 'border-' . $side . '-style:' . $edge[1];
		$css[]    = 'border-' . $side . '-width:' . $edge[2];
	}
	if ( $a['radius'] ) {
		if ( is_array( $a['radius'] ) ) {
			$names = array(
				'topLeft'     => 'border-top-left-radius',
				'topRight'    => 'border-top-right-radius',
				'bottomRight' => 'border-bottom-right-radius',
				'bottomLeft'  => 'border-bottom-left-radius',
			);
			foreach ( $a['radius'] as $corner => $value ) {
				$css[] = $names[ $corner ] . ':' . $value;
			}
		} else {
			$css[] = 'border-radius:' . $a['radius'];
		}
	}
	if ( $border ) {
		$style[] = '"border":{' . implode( ',', $border ) . '}';
	}

	$spacing = array();
	if ( '' !== $a['mt'] || '' !== $a['mb'] ) {
		$margin = array();
		if ( '' !== $a['mt'] ) {
			$margin[] = '"top":"' . pumppress_sites_pitstop_space( $a['mt'] ) . '"';
			$css[]    = 'margin-top:' . pumppress_sites_pitstop_space( $a['mt'], true );
		}
		if ( '' !== $a['mb'] ) {
			$margin[] = '"bottom":"' . pumppress_sites_pitstop_space( $a['mb'] ) . '"';
			$css[]    = 'margin-bottom:' . pumppress_sites_pitstop_space( $a['mb'], true );
		}
		$spacing[] = '"margin":{' . implode( ',', $margin ) . '}';
	}
	if ( $a['pad'] ) {
		$pad = array();
		foreach ( array( 'top', 'bottom', 'left', 'right' ) as $side ) {
			if ( isset( $a['pad'][ $side ] ) ) {
				$pad[] = '"' . $side . '":"' . pumppress_sites_pitstop_space( $a['pad'][ $side ] ) . '"';
			}
		}
		$spacing[] = '"padding":{' . implode( ',', $pad ) . '}';
		foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {
			if ( isset( $a['pad'][ $side ] ) ) {
				$css[] = 'padding-' . $side . ':' . pumppress_sites_pitstop_space( $a['pad'][ $side ], true );
			}
		}
	}
	if ( '' !== $a['gap'] ) {
		$spacing[] = '"blockGap":"' . pumppress_sites_pitstop_space( $a['gap'] ) . '"';
	}
	if ( $spacing ) {
		$style[] = '"spacing":{' . implode( ',', $spacing ) . '}';
	}
	if ( $a['minh'] ) {
		$css[] = 'min-height:' . $a['minh'];
	}
	if ( $a['shadow'] ) {
		$style[] = '"shadow":"' . $a['shadow'] . '"';
		$css[]   = 'box-shadow:' . $a['shadow'];
	}
	if ( $a['class'] ) {
		$json[]    = '"className":"' . $a['class'] . '"';
	}
	if ( $style ) {
		$json[] = '"style":{' . implode( ',', $style ) . '}';
	}
	if ( $a['bg'] ) {
		$json[] = '"backgroundColor":"' . $a['bg'] . '"';
	}
	if ( $a['text'] ) {
		$json[]    = '"textColor":"' . $a['text'] . '"';
		$classes[] = 'has-' . $a['text'] . '-color';
	}
	if ( $a['bg'] ) {
		$classes[] = 'has-' . $a['bg'] . '-background-color';
	}
	if ( $a['text'] ) {
		$classes[] = 'has-text-color';
	}
	if ( $a['bg'] ) {
		$classes[] = 'has-background';
	}
	if ( $a['size'] ) {
		$json[]    = '"fontSize":"' . $a['size'] . '"';
		$classes[] = 'has-' . $a['size'] . '-font-size';
	}
	if ( $a['class'] ) {
		$classes[] = $a['class'];
	}
	$json[] = '"layout":' . $a['layout'];
	if ( $a['anchor'] ) {
		$json[] = '"anchor":"' . $a['anchor'] . '"';
	}

	return '<!-- wp:group {' . implode( ',', $json ) . '} -->' . "\n"
		. '<div class="' . implode( ' ', $classes ) . '"' . ( $a['anchor'] ? ' id="' . esc_attr( $a['anchor'] ) . '"' : '' ) . ( $css ? ' style="' . implode( ';', $css ) . '"' : '' ) . '>'
		. $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Paragraph with free typography.
 *
 * @param string $html Paragraph HTML, already escaped.
 * @param array  $a {
 *     Optional.
 *
 *     @type string $color   Palette slug.
 *     @type string $size    Font size slug.
 *     @type string $fs      Custom font size.
 *     @type string $weight  Font weight.
 *     @type string $ls      Letter spacing.
 *     @type string $tt      Text transform.
 *     @type string $lh      Line height.
 *     @type bool   $display Use the display font.
 *     @type string $align   Text alignment.
 *     @type string $class   Extra class.
 * }
 * @return string
 */
function pumppress_sites_pitstop_p( $html, array $a = array() ) {
	$a = array_merge(
		array(
			'color'   => '',
			'size'    => '',
			'fs'      => '',
			'weight'  => '',
			'ls'      => '',
			'tt'      => '',
			'lh'      => '',
			'display' => false,
			'align'   => '',
			'class'   => '',
		),
		$a
	);

	$typo = array();
	$css  = array();
	if ( $a['fs'] ) {
		$typo[] = '"fontSize":"' . $a['fs'] . '"';
		$css[]  = 'font-size:' . $a['fs'];
	}
	if ( $a['tt'] ) {
		$typo[] = '"textTransform":"' . $a['tt'] . '"';
	}
	if ( $a['ls'] ) {
		$typo[] = '"letterSpacing":"' . $a['ls'] . '"';
	}
	if ( $a['weight'] ) {
		$typo[] = '"fontWeight":"' . $a['weight'] . '"';
		$css[]  = 'font-weight:' . $a['weight'];
	}
	if ( $a['lh'] ) {
		$typo[] = '"lineHeight":"' . $a['lh'] . '"';
	}
	if ( $a['align'] ) {
		$typo[] = '"textAlign":"' . $a['align'] . '"';
	}
	if ( $a['ls'] ) {
		$css[] = 'letter-spacing:' . $a['ls'];
	}
	if ( $a['lh'] ) {
		$css[] = 'line-height:' . $a['lh'];
	}
	if ( $a['tt'] ) {
		$css[] = 'text-transform:' . $a['tt'];
	}

	$json    = array();
	$classes = array();
	if ( $typo ) {
		$json[] = '"style":{"typography":{' . implode( ',', $typo ) . '}}';
	}
	if ( $a['align'] ) {
		$classes[] = 'has-text-align-' . $a['align'];
	}
	if ( $a['color'] ) {
		$json[]    = '"textColor":"' . $a['color'] . '"';
		$classes[] = 'has-' . $a['color'] . '-color has-text-color';
	}
	if ( $a['size'] ) {
		$json[] = '"fontSize":"' . $a['size'] . '"';
	}
	if ( $a['display'] ) {
		$json[]    = '"fontFamily":"display"';
		$classes[] = 'has-display-font-family';
	}
	if ( $a['size'] ) {
		$classes[] = 'has-' . $a['size'] . '-font-size';
	}
	if ( $a['class'] ) {
		$json[]    = '"className":"' . $a['class'] . '"';
		$classes[] = $a['class'];
	}

	return '<!-- wp:paragraph' . ( $json ? ' {' . implode( ',', $json ) . '}' : '' ) . " -->\n"
		. '<p' . ( $classes ? ' class="' . implode( ' ', $classes ) . '"' : '' ) . ( $css ? ' style="' . implode( ';', $css ) . '"' : '' ) . '>' . $html . "</p>\n<!-- /wp:paragraph -->";
}

/**
 * Heading with a custom size and a palette colour.
 *
 * @param string $html  Heading HTML, already escaped.
 * @param int    $level Level.
 * @param array  $a {
 *     Optional.
 *
 *     @type string $fs    Custom font size.
 *     @type string $color Palette slug.
 * }
 * @return string
 */
function pumppress_sites_pitstop_h( $html, $level = 3, array $a = array() ) {
	$a    = array_merge(
		array(
			'fs'    => '',
			'color' => '',
		),
		$a
	);
	$json = array();
	if ( 2 !== (int) $level ) {
		$json[] = '"level":' . (int) $level;
	}
	if ( $a['fs'] ) {
		$json[] = '"style":{"typography":{"fontSize":"' . $a['fs'] . '"}}';
	}
	if ( $a['color'] ) {
		$json[] = '"textColor":"' . $a['color'] . '"';
	}
	$class = 'wp-block-heading' . ( $a['color'] ? ' has-' . $a['color'] . '-color has-text-color' : '' );

	return '<!-- wp:heading' . ( $json ? ' {' . implode( ',', $json ) . '}' : '' ) . " -->\n"
		. '<h' . (int) $level . ' class="' . $class . '"' . ( $a['fs'] ? ' style="font-size:' . $a['fs'] . '"' : '' ) . '>' . $html . '</h' . (int) $level . ">\n<!-- /wp:heading -->";
}

/**
 * Fenwick Autos button styles on top of the shared button.
 *
 * @param string $text  Label.
 * @param string $url   Link.
 * @param string $style red, dark, line (grey outline) or ghost (white outline).
 * @return string
 */
function pumppress_sites_pitstop_button( $text, $url, $style = 'red' ) {
	$styles = array(
		'red'   => array(),
		'dark'  => array(
			'background' => 'contrast',
			'color'      => 'base',
		),
		'line'  => array( 'outline' => true ),
		'ghost' => array(
			'color'   => 'base',
			'outline' => true,
			'border'  => '#ffffff80',
		),
	);

	return pumppress_sites_button( $text, $url, isset( $styles[ $style ] ) ? $styles[ $style ] : array() );
}

/**
 * Dark page header for inner pages.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   H1.
 * @param string $lead    Lead.
 * @return string
 */
function pumppress_sites_pitstop_page_header( $eyebrow, $title, $lead ) {
	return pumppress_sites_page_header( $eyebrow, $title, $lead, 'contrast', 'base', 'on-dark' );
}

/**
 * Red closing band with a button.
 *
 * @param string $title  Heading.
 * @param string $text   Line under the heading.
 * @param string $button Button label.
 * @param string $url    Button link.
 * @return string
 */
function pumppress_sites_pitstop_band( $title, $text, $button, $url ) {
	$left = pumppress_sites_pitstop_group(
		pumppress_sites_join(
			array(
				pumppress_sites_heading( $title ),
				pumppress_sites_paragraph( $text, '', '' ),
			)
		),
		array( 'gap' => '20' )
	);

	$inner = pumppress_sites_pitstop_group(
		$left . "\n\n" . pumppress_sites_buttons( array( pumppress_sites_pitstop_button( $button, $url, 'ghost' ) ), '0' ),
		array(
			'align'  => 'wide',
			'gap'    => '50',
			'layout' => '{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}',
		)
	);

	return pumppress_sites_pitstop_group(
		$inner,
		array(
			'align'  => 'full',
			'class'  => 'pitstop-band',
			'bg'     => 'accent',
			'text'   => 'base',
			'mt'     => '0',
			'mb'     => '0',
			'pad'    => array(
				'top'    => '60',
				'bottom' => '60',
			),
			'layout' => '{"type":"constrained"}',
		)
	);
}

/**
 * Chequered rule, used once on the home page.
 *
 * @return string
 */
function pumppress_sites_pitstop_flag() {
	return '<!-- wp:group {"align":"full","className":"pitstop-flag","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group alignfull pitstop-flag" style="margin-top:0;margin-bottom:0"><!-- wp:spacer {"height":"16px"} -->' . "\n"
		. '<div style="height:16px" aria-hidden="true" class="wp-block-spacer"></div>' . "\n<!-- /wp:spacer --></div>\n<!-- /wp:group -->";
}

/**
 * Small uppercase label in the display font.
 *
 * @param string $text  Text.
 * @param string $color Palette slug.
 * @return string
 */
function pumppress_sites_pitstop_label( $text, $color = 'subtle' ) {
	return pumppress_sites_pitstop_p(
		pumppress_sites_text( $text ),
		array(
			'color'   => $color,
			'fs'      => '12px',
			'tt'      => 'uppercase',
			'ls'      => '0.1em',
			'weight'  => '700',
			'display' => true,
		)
	);
}

/**
 * Job types of the booking card.
 *
 * @return string[]
 */
function pumppress_sites_pitstop_job_types() {
	return array(
		__( 'MOT test (Class 4)', 'pumpmedya-sites' ),
		__( 'MOT plus full service', 'pumpmedya-sites' ),
		__( 'Interim service', 'pumpmedya-sites' ),
		__( 'Full service', 'pumpmedya-sites' ),
		__( 'Brakes check', 'pumpmedya-sites' ),
		__( 'Diagnostics', 'pumpmedya-sites' ),
		__( 'Air conditioning regas', 'pumpmedya-sites' ),
		__( 'Something else', 'pumpmedya-sites' ),
	);
}

/**
 * Next free slots of the booking card.
 *
 * @return array<int, array{0: string, 1: string, 2: int}> Day and date, time, bays left.
 */
function pumppress_sites_pitstop_slots() {
	return array(
		array( __( 'Tue 2 Sep', 'pumpmedya-sites' ), '08:15', 2 ),
		array( __( 'Tue 2 Sep', 'pumpmedya-sites' ), '11:40', 1 ),
		array( __( 'Wed 3 Sep', 'pumpmedya-sites' ), '09:30', 3 ),
		array( __( 'Wed 3 Sep', 'pumpmedya-sites' ), '14:10', 2 ),
		array( __( 'Thu 4 Sep', 'pumpmedya-sites' ), '08:00', 4 ),
		array( __( 'Sat 6 Sep', 'pumpmedya-sites' ), '09:45', 1 ),
	);
}

/**
 * The booking card: a registration plate, the job and the next free slots.
 *
 * @param bool $compact Contact page version: two slot columns, the button calls.
 * @return string
 */
function pumppress_sites_pitstop_booker( $compact = false ) {
	$head = pumppress_sites_pitstop_group(
		pumppress_sites_pitstop_p(
			pumppress_sites_text( __( 'Book your MOT', 'pumpmedya-sites' ) ),
			array(
				'fs'      => '19px',
				'tt'      => 'uppercase',
				'ls'      => '0.08em',
				'weight'  => '800',
				'display' => true,
			)
		) . "\n\n"
		. pumppress_sites_pitstop_p(
			pumppress_sites_text( __( 'VTS 41892', 'pumpmedya-sites' ) ),
			array(
				'color'   => 'on-dark-soft',
				'fs'      => '12px',
				'tt'      => 'uppercase',
				'ls'      => '0.08em',
				'display' => true,
			)
		),
		array(
			'bg'     => 'contrast',
			'text'   => 'base',
			'pad'    => array(
				'top'    => '13px',
				'bottom' => '13px',
				'left'   => '18px',
				'right'  => '18px',
			),
			'layout' => '{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}',
		)
	);

	$plate = pumppress_sites_pitstop_group(
		pumppress_sites_pitstop_group(
			pumppress_sites_pitstop_p(
				pumppress_sites_text( __( 'GB', 'pumpmedya-sites' ) ),
				array(
					'fs'      => '15px',
					'ls'      => '0.06em',
					'weight'  => '800',
					'display' => true,
				)
			),
			array(
				'bg'   => 'plate-blue',
				'text' => 'base',
				'pad'  => array(
					'top'    => '12px',
					'bottom' => '12px',
					'left'   => '10px',
					'right'  => '10px',
				),
			)
		) . "\n\n"
		. pumppress_sites_pitstop_p(
			pumppress_sites_text( __( 'AB12 CDE', 'pumpmedya-sites' ) ),
			array(
				'color'   => 'contrast',
				'fs'      => '30px',
				'tt'      => 'uppercase',
				'ls'      => '0.08em',
				'weight'  => '800',
				'lh'      => '1.2',
				'display' => true,
			)
		),
		array(
			'class'  => 'pitstop-plate',
			'bg'     => 'plate',
			'radius' => '6px',
			'border' => array(
				'color' => 'contrast',
				'width' => '3px',
				'style' => 'solid',
			),
			'gap'    => '0',
			'layout' => '{"type":"flex","flexWrap":"nowrap","verticalAlignment":"stretch"}',
		)
	);

	$jobs = array();
	foreach ( pumppress_sites_pitstop_job_types() as $index => $job ) {
		$jobs[] = pumppress_sites_pitstop_group(
			pumppress_sites_pitstop_p( pumppress_sites_text( $job ), array( 'fs' => '13px', 'weight' => '600', 'color' => 'muted' ) ),
			array(
				'radius' => '4px',
				'border' => array(
					'color' => 0 === $index ? 'accent' : 'line',
					'width' => '2px',
					'style' => 'solid',
				),
				'pad'    => array(
					'top'    => '6px',
					'bottom' => '6px',
					'left'   => '10px',
					'right'  => '10px',
				),
			)
		);
	}
	$jobs = pumppress_sites_pitstop_group( implode( "\n\n", $jobs ), array( 'gap' => '6px', 'layout' => '{"type":"flex","flexWrap":"wrap"}' ) );

	$slots = array();
	foreach ( pumppress_sites_pitstop_slots() as $index => $slot ) {
		$on      = 0 === $index;
		$slots[] = pumppress_sites_pitstop_group(
			pumppress_sites_pitstop_p( pumppress_sites_text( $slot[0] ), array( 'fs' => '13px', 'tt' => 'uppercase', 'ls' => '0.06em', 'weight' => '700', 'display' => true ) ) . "\n\n"
			. pumppress_sites_pitstop_p( pumppress_sites_text( $slot[1] ), array( 'color' => $on ? 'accent' : '', 'fs' => '21px', 'weight' => '800', 'lh' => '1', 'display' => true ) ) . "\n\n"
			/* translators: %d: number of free bays. */
			. pumppress_sites_pitstop_p( pumppress_sites_text( sprintf( _n( '%d bay left', '%d bays left', $slot[2], 'pumpmedya-sites' ), $slot[2] ) ), array( 'color' => 'subtle', 'fs' => '11px' ) ),
			array(
				'bg'     => $on ? 'base' : 'surface',
				'radius' => '4px',
				'border' => array(
					'color' => $on ? 'accent' : 'surface',
					'width' => '2px',
					'style' => 'solid',
				),
				'pad'    => array(
					'top'    => '9px',
					'bottom' => '9px',
					'left'   => '8px',
					'right'  => '8px',
				),
				'gap'    => '1px',
			)
		);
	}
	$slots = pumppress_sites_grid( implode( "\n\n", $slots ), $compact ? 2 : 3, '7rem', '', '8px' );

	$action = $compact ? pumppress_sites_pitstop_phone_href() : pumppress_sites_pitstop_url( 'contact' );

	$body = pumppress_sites_pitstop_group(
		pumppress_sites_join(
			array(
				pumppress_sites_pitstop_label( __( 'Registration', 'pumpmedya-sites' ) ),
				$plate,
				pumppress_sites_pitstop_label( __( 'What does it need?', 'pumpmedya-sites' ) ),
				$jobs,
				pumppress_sites_pitstop_label( __( 'Next free slots', 'pumpmedya-sites' ) ),
				$slots,
				'<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"4px"}}}} -->' . "\n"
					. '<div class="wp-block-buttons" style="margin-top:4px"><!-- wp:button {"style":{"dimensions":{"width":"100%"}}} -->' . "\n"
					. '<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="' . esc_url( $action ) . '">' . pumppress_sites_text( __( 'Hold this slot', 'pumpmedya-sites' ) ) . "</a></div>\n<!-- /wp:button --></div>\n<!-- /wp:buttons -->",
				pumppress_sites_pitstop_p( pumppress_sites_text( __( 'No deposit, no booking fee. Cancel or move it with one phone call.', 'pumpmedya-sites' ) ), array( 'color' => 'subtle', 'fs' => '12px', 'lh' => '1.45' ) ),
			)
		),
		array(
			'pad' => array(
				'top'    => '18px',
				'bottom' => '18px',
				'left'   => '18px',
				'right'  => '18px',
			),
			'gap' => '10px',
		)
	);

	return pumppress_sites_pitstop_group(
		$head . "\n\n" . $body,
		array(
			'class'  => 'pitstop-booker',
			'bg'     => 'base',
			'radius' => '4px',
			'border' => array(
				'color' => 'contrast',
				'width' => '2px',
				'style' => 'solid',
			),
			'gap'    => '0',
			'shadow' => '0 18px 40px #0000001a',
		)
	);
}

/**
 * Promise chips under the hero.
 *
 * @return string
 */
function pumppress_sites_pitstop_chips() {
	$chips = array(
		__( 'Free retest within 10 working days', 'pumpmedya-sites' ),
		__( 'Courtesy car, no charge', 'pumpmedya-sites' ),
		__( 'While-you-wait MOT bay', 'pumpmedya-sites' ),
		__( 'Collection and return within 5 miles', 'pumpmedya-sites' ),
		__( 'No work starts without a phone call', 'pumpmedya-sites' ),
	);

	$li = array();
	foreach ( $chips as $chip ) {
		$li[] = "<!-- wp:list-item -->\n<li>" . pumppress_sites_text( $chip ) . "</li>\n<!-- /wp:list-item -->";
	}

	return '<!-- wp:list {"className":"pitstop-chips"} -->' . "\n"
		. '<ul class="wp-block-list pitstop-chips">' . implode( "\n\n", $li ) . "</ul>\n<!-- /wp:list -->";
}

/**
 * The price board.
 *
 * @return array<int, array{0: string, 1: string, 2: string}>
 */
function pumppress_sites_pitstop_price_board() {
	return array(
		array( __( 'MOT test, Class 4', 'pumpmedya-sites' ), __( '£54.85', 'pumpmedya-sites' ), __( 'The DVSA maximum fee. We never add a booking charge.', 'pumpmedya-sites' ) ),
		array( __( 'MOT plus full service', 'pumpmedya-sites' ), __( '£225', 'pumpmedya-sites' ), __( 'Booked together, one visit, saves £19 on the two separately.', 'pumpmedya-sites' ) ),
		array( __( 'Interim service', 'pumpmedya-sites' ), __( '£119', 'pumpmedya-sites' ), __( 'Oil, filter and a 32-point check. Every six months or 6,000 miles.', 'pumpmedya-sites' ) ),
		array( __( 'Full service', 'pumpmedya-sites' ), __( '£189', 'pumpmedya-sites' ), __( 'Oil, four filters, plugs where due, 62-point check.', 'pumpmedya-sites' ) ),
		array( __( 'Diagnostic investigation', 'pumpmedya-sites' ), __( '£45', 'pumpmedya-sites' ), __( 'Refunded against the repair if you go ahead with us.', 'pumpmedya-sites' ) ),
		array( __( 'Air conditioning regas', 'pumpmedya-sites' ), __( '£69', 'pumpmedya-sites' ), __( 'R134a systems. R1234yf £119, we have the kit for both.', 'pumpmedya-sites' ) ),
	);
}

/**
 * The price board, the sign above the desk: a dark panel, one row per job.
 *
 * @param string $margin Top margin spacing preset slug or ''.
 * @return string
 */
function pumppress_sites_pitstop_board( $margin = '50' ) {
	$rows = pumppress_sites_pitstop_price_rows();

	return pumppress_sites_pitstop_group(
		implode( "\n\n", $rows ),
		array(
			'class'  => 'pitstop-board',
			'bg'     => 'contrast',
			'text'   => 'base',
			'radius' => '4px',
			'mt'     => $margin ? $margin : '',
			'gap'    => '0',
		)
	);
}

/**
 * Rows of the price board.
 *
 * @return string[]
 */
function pumppress_sites_pitstop_price_rows() {
	$items = pumppress_sites_pitstop_price_board();
	$last  = count( $items ) - 1;
	$rows  = array();

	foreach ( $items as $index => $item ) {
		$left = pumppress_sites_pitstop_group(
			pumppress_sites_pitstop_h( pumppress_sites_text( $item[0] ), 3, array( 'fs' => '24px' ) ) . "\n\n"
			. pumppress_sites_pitstop_p( pumppress_sites_text( $item[2] ), array( 'color' => 'on-dark-soft', 'fs' => '14px' ) ),
			array( 'gap' => '4px' )
		);

		$rows[] = pumppress_sites_pitstop_group(
			$left . "\n\n"
			. pumppress_sites_pitstop_p( pumppress_sites_text( $item[1] ), array( 'color' => 'accent', 'fs' => '34px', 'weight' => '800', 'lh' => '1', 'display' => true ) ),
			array(
				'class'  => 'pitstop-board-row',
				'sides'  => $index < $last ? array( 'bottom' => array( '#2e2e2e', 'solid', '1px' ) ) : array(),
				'pad'    => array(
					'top'    => '18px',
					'bottom' => '18px',
					'left'   => '22px',
					'right'  => '22px',
				),
				'gap'    => '24px',
				'layout' => '{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}',
			)
		);
	}

	return $rows;
}

/**
 * The services.
 *
 * @return array<int, array<string, string>>
 */
function pumppress_sites_pitstop_services() {
	return array(
		array(
			'slug'  => 'mot',
			'title' => __( 'MOT testing', 'pumpmedya-sites' ),
			'book'  => __( 'Book MOT testing', 'pumpmedya-sites' ),
			'from'  => __( 'from £54.85', 'pumpmedya-sites' ),
			'time'  => __( '45 to 60 minutes', 'pumpmedya-sites' ),
			'blurb' => __( 'Class 4 and Class 7 testing in our own bay, so your car never leaves the site. You are welcome to watch from the viewing window. Failure items are photographed and priced before anyone picks up a spanner.', 'pumpmedya-sites' ),
			'img'   => 'service-mot.svg',
		),
		array(
			'slug'  => 'servicing',
			'title' => __( 'Servicing', 'pumpmedya-sites' ),
			'book'  => __( 'Book servicing', 'pumpmedya-sites' ),
			'from'  => __( 'from £119', 'pumpmedya-sites' ),
			'time'  => __( 'half a day', 'pumpmedya-sites' ),
			'blurb' => __( 'Interim, full and major schedules using manufacturer-specification oils and filters. Your digital service record is stamped, so the warranty on a newer car stays intact.', 'pumpmedya-sites' ),
			'img'   => 'service-servicing.svg',
		),
		array(
			'slug'  => 'repairs',
			'title' => __( 'Repairs and diagnostics', 'pumpmedya-sites' ),
			'book'  => __( 'Book repairs and diagnostics', 'pumpmedya-sites' ),
			'from'  => __( 'from £45', 'pumpmedya-sites' ),
			'time'  => __( 'same day on most jobs', 'pumpmedya-sites' ),
			'blurb' => __( 'Warning lights, misfires, noises and leaks. We plug in, road test, then tell you what it is in plain English, with the part price and the labour listed separately.', 'pumpmedya-sites' ),
			'img'   => 'service-repairs.svg',
		),
		array(
			'slug'  => 'brakes',
			'title' => __( 'Brakes and suspension', 'pumpmedya-sites' ),
			'book'  => __( 'Book brakes and suspension', 'pumpmedya-sites' ),
			'from'  => __( 'from £120', 'pumpmedya-sites' ),
			'time'  => __( '2 to 3 hours', 'pumpmedya-sites' ),
			'blurb' => __( 'Pads, discs, calipers, shock absorbers and springs. Pattern or genuine parts, your choice, quoted side by side before we order anything.', 'pumpmedya-sites' ),
			'img'   => 'service-brakes.svg',
		),
		array(
			'slug'  => 'clutch',
			'title' => __( 'Clutches and cambelts', 'pumpmedya-sites' ),
			'book'  => __( 'Book clutches and cambelts', 'pumpmedya-sites' ),
			'from'  => __( 'from £420', 'pumpmedya-sites' ),
			'time'  => __( '1 day', 'pumpmedya-sites' ),
			'blurb' => __( 'Timing belt, water pump and tensioner done as one job, because splitting them costs you the labour twice. Two-year guarantee on parts and labour.', 'pumpmedya-sites' ),
			'img'   => 'service-clutch.svg',
		),
		array(
			'slug'  => 'tyres',
			'title' => __( 'Tyres and air conditioning', 'pumpmedya-sites' ),
			'book'  => __( 'Book tyres and air conditioning', 'pumpmedya-sites' ),
			'from'  => __( 'from £62', 'pumpmedya-sites' ),
			'time'  => __( 'while you wait', 'pumpmedya-sites' ),
			'blurb' => __( 'Budget to premium tyres ordered by 10:00 and fitted the same afternoon. Four-wheel alignment on a laser rig, air conditioning regas for both gas types.', 'pumpmedya-sites' ),
			'img'   => 'service-tyres.svg',
		),
	);
}

/**
 * Service cards for the home page: a picture strip on the left, text on the right.
 *
 * @return string
 */
function pumppress_sites_pitstop_service_cards() {
	$out = array();
	foreach ( pumppress_sites_pitstop_services() as $service ) {
		$body = pumppress_sites_pitstop_group(
			pumppress_sites_join(
				array(
					pumppress_sites_pitstop_h( '<a href="' . esc_url( pumppress_sites_pitstop_url( 'prices' ) . '#' . $service['slug'] ) . '">' . pumppress_sites_text( $service['title'] ) . '</a>', 3 ),
					pumppress_sites_paragraph( pumppress_sites_text( $service['blurb'] ), 'muted', 'small' ),
					pumppress_sites_pitstop_group(
						pumppress_sites_pitstop_p( pumppress_sites_text( $service['from'] ), array( 'color' => 'accent', 'fs' => '13px', 'tt' => 'uppercase', 'ls' => '0.08em', 'weight' => '700', 'display' => true ) ) . "\n\n"
						. pumppress_sites_pitstop_p( pumppress_sites_text( $service['time'] ), array( 'color' => 'subtle', 'fs' => '13px', 'tt' => 'uppercase', 'ls' => '0.08em', 'display' => true ) ),
						array( 'gap' => '12px', 'layout' => '{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}' )
					),
				)
			),
			array(
				'class' => 'pitstop-card-body',
				'pad'   => array(
					'top'    => '18px',
					'bottom' => '18px',
					'left'   => '20px',
					'right'  => '20px',
				),
				'gap'   => '8px',
			)
		);

		$out[] = pumppress_sites_pitstop_group(
			pumppress_sites_pitstop_image( $service['img'], $service['title'], '1/1' ) . "\n\n" . $body,
			array(
				'class'  => 'pitstop-card',
				'bg'     => 'base',
				'radius' => '4px',
				'border' => array(
					'color' => 'line',
					'width' => '1px',
					'style' => 'solid',
				),
				'gap'    => '0',
				'layout' => '{"type":"flex","flexWrap":"nowrap"}',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 2, '24rem', '50', '16px' );
}

/**
 * Outlined chips: makes we work on, registrations.
 *
 * @param string[] $items Labels.
 * @return string
 */
function pumppress_sites_pitstop_tags( array $items ) {
	$out = array();
	foreach ( $items as $item ) {
		$out[] = pumppress_sites_pitstop_group(
			pumppress_sites_pitstop_p( pumppress_sites_text( $item ), array( 'color' => 'muted', 'fs' => '14px', 'tt' => 'uppercase', 'ls' => '0.08em', 'weight' => '700', 'display' => true ) ),
			array(
				'radius' => '4px',
				'border' => array(
					'color' => 'line',
					'width' => '2px',
					'style' => 'solid',
				),
				'pad'    => array(
					'top'    => '10px',
					'bottom' => '10px',
					'left'   => '16px',
					'right'  => '16px',
				),
			)
		);
	}

	return pumppress_sites_pitstop_group( implode( "\n\n", $out ), array( 'gap' => '10px', 'layout' => '{"type":"flex","flexWrap":"wrap"}' ) );
}

/**
 * The makes the garage works on.
 *
 * @return string[]
 */
function pumppress_sites_pitstop_brands() {
	return array( 'Ford', 'Vauxhall', 'Volkswagen', 'BMW', 'Toyota', 'Nissan', 'Audi', 'Kia', 'Skoda', 'Hyundai', 'Peugeot', 'MINI' );
}

/**
 * The four steps of a booking.
 *
 * @return string
 */
function pumppress_sites_pitstop_steps() {
	$steps = array(
		array( __( 'Book in 30 seconds', 'pumpmedya-sites' ), __( 'Put your registration in, pick a slot, done. We text you the morning before as a reminder.', 'pumpmedya-sites' ) ),
		array( __( 'Drop the keys', 'pumpmedya-sites' ), __( 'Park on site, hand the keys over and take the courtesy car if you need it. Or wait in the office with the kettle on.', 'pumpmedya-sites' ) ),
		array( __( 'We call before we start', 'pumpmedya-sites' ), __( 'If the test finds something, you get a photo, a price and a phone call. Nothing happens until you say yes.', 'pumpmedya-sites' ) ),
		array( __( 'Pay what you were quoted', 'pumpmedya-sites' ), __( 'The invoice matches the call. Old parts kept for you to see, and the retest is free within ten working days.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $steps as $index => $step ) {
		/* translators: %s: step number with a leading zero. */
		$number = sprintf( __( 'Step %s', 'pumpmedya-sites' ), '0' . ( $index + 1 ) );

		$out[] = pumppress_sites_pitstop_group(
			pumppress_sites_join(
				array(
					pumppress_sites_pitstop_p( pumppress_sites_text( $number ), array( 'color' => 'accent', 'fs' => '15px', 'tt' => 'uppercase', 'ls' => '0.14em', 'weight' => '800', 'display' => true ) ),
					pumppress_sites_heading( $step[0], 3 ),
					pumppress_sites_paragraph( pumppress_sites_text( $step[1] ), 'muted', 'small' ),
				)
			),
			array(
				'sides' => array( 'top' => array( 'accent', 'solid', '4px' ) ),
				'pad'   => array( 'top' => '16px' ),
				'gap'   => '6px',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 4, '14rem', '50', '20px' );
}

/**
 * The jobs of the workshop page.
 *
 * @return array<int, array<string, string>>
 */
function pumppress_sites_pitstop_jobs() {
	return array(
		array(
			'title'  => __( 'Ford Fiesta 1.0 EcoBoost', 'pumpmedya-sites' ),
			'tag'    => __( 'MOT and retest', 'pumpmedya-sites' ),
			'detail' => __( 'Rear brake pipe corroded. Made up, fitted and retested the same afternoon.', 'pumpmedya-sites' ),
			'price'  => __( '£148', 'pumpmedya-sites' ),
			'img'    => 'job-fiesta.svg',
		),
		array(
			'title'  => __( 'Volkswagen Golf 1.5 TSI', 'pumpmedya-sites' ),
			'tag'    => __( 'Full service', 'pumpmedya-sites' ),
			'detail' => __( 'Oil, four filters, plugs and brake fluid. Digital service record stamped.', 'pumpmedya-sites' ),
			'price'  => __( '£212', 'pumpmedya-sites' ),
			'img'    => 'job-golf.svg',
		),
		array(
			'title'  => __( 'Vauxhall Corsa 1.2 Turbo', 'pumpmedya-sites' ),
			'tag'    => __( 'Diagnostics', 'pumpmedya-sites' ),
			'detail' => __( 'Engine light on. Faulty ignition coil found on a road test and replaced.', 'pumpmedya-sites' ),
			'price'  => __( '£128', 'pumpmedya-sites' ),
			'img'    => 'job-corsa.svg',
		),
		array(
			'title'  => __( 'BMW 320d M Sport', 'pumpmedya-sites' ),
			'tag'    => __( 'Brakes', 'pumpmedya-sites' ),
			'detail' => __( 'Front discs and pads, rear pads, calipers cleaned and reset.', 'pumpmedya-sites' ),
			'price'  => __( '£396', 'pumpmedya-sites' ),
			'img'    => 'job-bmw.svg',
		),
		array(
			'title'  => __( 'Toyota Yaris Hybrid', 'pumpmedya-sites' ),
			'tag'    => __( 'MOT and interim service', 'pumpmedya-sites' ),
			'detail' => __( 'Passed with two advisories, both photographed and explained.', 'pumpmedya-sites' ),
			'price'  => __( '£174', 'pumpmedya-sites' ),
			'img'    => 'job-yaris.svg',
		),
		array(
			'title'  => __( 'Nissan Qashqai 1.3', 'pumpmedya-sites' ),
			'tag'    => __( 'Cambelt and water pump', 'pumpmedya-sites' ),
			'detail' => __( 'Belt, tensioner and pump as one job, two-year guarantee.', 'pumpmedya-sites' ),
			'price'  => __( '£585', 'pumpmedya-sites' ),
			'img'    => 'job-qashqai.svg',
		),
		array(
			'title'  => __( 'Skoda Octavia Estate 2.0 TDI', 'pumpmedya-sites' ),
			'tag'    => __( 'Clutch', 'pumpmedya-sites' ),
			'detail' => __( 'Dual mass flywheel and clutch kit, gearbox out and back in a day.', 'pumpmedya-sites' ),
			'price'  => __( '£1,040', 'pumpmedya-sites' ),
			'img'    => 'job-octavia.svg',
		),
		array(
			'title'  => __( 'MINI Hatch Cooper', 'pumpmedya-sites' ),
			'tag'    => __( 'Air conditioning', 'pumpmedya-sites' ),
			'detail' => __( 'Regas, leak test and a cabin filter while the car was on the ramp.', 'pumpmedya-sites' ),
			'price'  => __( '£82', 'pumpmedya-sites' ),
			'img'    => 'job-mini.svg',
		),
		array(
			'title'  => __( 'Kia Sportage 1.6 T-GDi', 'pumpmedya-sites' ),
			'tag'    => __( 'Tyres and alignment', 'pumpmedya-sites' ),
			'detail' => __( 'Two premium fronts and a four-wheel alignment printout handed over.', 'pumpmedya-sites' ),
			'price'  => __( '£268', 'pumpmedya-sites' ),
			'img'    => 'job-sportage.svg',
		),
	);
}

/**
 * Job cards: a picture with the job tag on it, the invoice below.
 *
 * @param int $count Number of jobs from the top.
 * @return string
 */
function pumppress_sites_pitstop_job_cards( $count = 9 ) {
	$out = array();
	foreach ( array_slice( pumppress_sites_pitstop_jobs(), 0, $count ) as $job ) {
		$tag = pumppress_sites_pitstop_group(
			pumppress_sites_pitstop_p( pumppress_sites_text( $job['tag'] ), array( 'fs' => '12px', 'tt' => 'uppercase', 'ls' => '0.08em', 'weight' => '700', 'lh' => '1.5', 'display' => true ) ),
			array(
				'class'  => 'pitstop-job-tag',
				'bg'     => 'accent',
				'text'   => 'base',
				'radius' => '3px',
				'pad'    => array(
					'top'    => '6px',
					'bottom' => '6px',
					'left'   => '10px',
					'right'  => '10px',
				),
			)
		);

		$figure = pumppress_sites_pitstop_group(
			pumppress_sites_pitstop_image( $job['img'], $job['title'], '4/3' ) . "\n\n" . $tag,
			array( 'class' => 'pitstop-job-figure', 'gap' => '0' )
		);

		$body = pumppress_sites_pitstop_group(
			pumppress_sites_join(
				array(
					pumppress_sites_heading( $job['title'], 3 ),
					pumppress_sites_pitstop_p( pumppress_sites_text( $job['detail'] ), array( 'color' => 'muted', 'fs' => '14px' ) ),
					pumppress_sites_pitstop_p( pumppress_sites_text( $job['price'] ), array( 'color' => 'contrast', 'fs' => '22px', 'weight' => '800', 'display' => true ) ),
				)
			),
			array(
				'pad' => array(
					'top'    => '16px',
					'bottom' => '18px',
					'left'   => '18px',
					'right'  => '18px',
				),
				'gap' => '6px',
			)
		);

		$out[] = pumppress_sites_pitstop_group(
			$figure . "\n\n" . $body,
			array(
				'class'  => 'pitstop-job',
				'bg'     => 'base',
				'radius' => '4px',
				'border' => array(
					'color' => 'line',
					'width' => '1px',
					'style' => 'solid',
				),
				'gap'    => '0',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '16rem', '50', '16px' );
}

/**
 * Review cards.
 *
 * @return string
 */
function pumppress_sites_pitstop_reviews() {
	$reviews = array(
		array( __( 'Rang me from the ramp, sent a photo of the split boot and gave me the price before doing a thing. Came in under the quote.', 'pumpmedya-sites' ), __( 'Dan H., Spondon', 'pumpmedya-sites' ) ),
		array( __( 'MOT while I waited, coffee, out in fifty minutes. I booked the service on the way out because they did not try to sell me one.', 'pumpmedya-sites' ), __( 'Priya S., Chaddesden', 'pumpmedya-sites' ) ),
		array( __( 'The dealer wanted £940 for the cambelt. Same parts here for £585 with a two-year guarantee. Third car I have brought them.', 'pumpmedya-sites' ), __( 'Martin R., Derby city centre', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $reviews as $review ) {
		$out[] = pumppress_sites_pitstop_group(
			pumppress_sites_pitstop_p( '★★★★★', array( 'color' => 'accent', 'fs' => '16px', 'ls' => '2px' ) ) . "\n\n"
			. pumppress_sites_pitstop_p( pumppress_sites_text( $review[0] ), array( 'fs' => '16px' ) ) . "\n\n"
			. pumppress_sites_pitstop_p( pumppress_sites_text( $review[1] ), array( 'color' => 'subtle', 'fs' => '12px', 'tt' => 'uppercase', 'ls' => '0.1em', 'display' => true ) ),
			array(
				'class'  => 'pitstop-review',
				'bg'     => 'base',
				'radius' => '4px',
				'border' => array(
					'color' => 'line',
					'width' => '1px',
					'style' => 'solid',
				),
				'pad'    => array(
					'top'    => '22px',
					'bottom' => '22px',
					'left'   => '22px',
					'right'  => '22px',
				),
				'gap'    => '12px',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '16rem', '50', '16px' );
}

/**
 * Figures: a big red number and what it counts.
 *
 * @param array<int, array{0: string, 1: string}> $items Number and label pairs.
 * @return string
 */
function pumppress_sites_pitstop_stats( array $items ) {
	$out = array();
	foreach ( $items as $item ) {
		$out[] = pumppress_sites_pitstop_group(
			pumppress_sites_pitstop_p( pumppress_sites_text( $item[0] ), array( 'color' => 'accent', 'fs' => '40px', 'weight' => '800', 'lh' => '1', 'display' => true ) ) . "\n\n"
			. pumppress_sites_pitstop_p( pumppress_sites_text( $item[1] ), array( 'color' => 'muted', 'fs' => '14px' ) ),
			array( 'gap' => '4px' )
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '9rem', '40', '16px' );
}

/**
 * The team: initials cards, name, role and a line about each person.
 *
 * @return string
 */
function pumppress_sites_pitstop_team() {
	$team = array(
		array( __( 'Paul Fenwick', 'pumpmedya-sites' ), __( 'Owner and MOT tester', 'pumpmedya-sites' ), __( 'On the tools since 1998', 'pumpmedya-sites' ), 'team-paul.svg' ),
		array( __( 'Josh Whitmore', 'pumpmedya-sites' ), __( 'Workshop manager', 'pumpmedya-sites' ), __( 'IMI Level 3, hybrid qualified', 'pumpmedya-sites' ), 'team-josh.svg' ),
		array( __( 'Amira Bello', 'pumpmedya-sites' ), __( 'Diagnostic technician', 'pumpmedya-sites' ), __( 'Ten years on electrical faults', 'pumpmedya-sites' ), 'team-amira.svg' ),
		array( __( 'Ellie Marsh', 'pumpmedya-sites' ), __( 'Service desk', 'pumpmedya-sites' ), __( 'The voice on the phone', 'pumpmedya-sites' ), 'team-ellie.svg' ),
	);

	$out = array();
	foreach ( $team as $member ) {
		$out[] = pumppress_sites_pitstop_group(
			pumppress_sites_join(
				array(
					pumppress_sites_pitstop_image( $member[3], $member[0], '1/1', '4px' ),
					pumppress_sites_pitstop_h( pumppress_sites_text( $member[0] ), 3, array( 'fs' => '19px' ) ),
					pumppress_sites_pitstop_p( pumppress_sites_text( $member[1] ), array( 'color' => 'accent', 'fs' => '14px', 'weight' => '600' ) ),
					pumppress_sites_pitstop_p( pumppress_sites_text( $member[2] ), array( 'color' => 'subtle', 'fs' => '13px' ) ),
				)
			),
			array( 'gap' => '4px' )
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 4, '12rem', '50', '16px' );
}

/**
 * A details block (accordion row).
 *
 * @param string $summary Summary text.
 * @param string $inner   Inner blocks.
 * @return string
 */
function pumppress_sites_pitstop_details( $summary, $inner ) {
	return "<!-- wp:details {\"className\":\"pitstop-faq\"} -->\n<details class=\"wp-block-details pitstop-faq\"><summary>" . pumppress_sites_text( $summary ) . '</summary>' . $inner . "</details>\n<!-- /wp:details -->";
}

/**
 * Questions and answers.
 *
 * @return string
 */
function pumppress_sites_pitstop_faqs() {
	$faqs = array(
		array( __( 'How early can I book an MOT?', 'pumpmedya-sites' ), __( 'You can test up to one month minus a day before the current certificate runs out and keep the same expiry date. We text a reminder four weeks ahead if you ask us to.', 'pumpmedya-sites' ) ),
		array( __( 'What happens if it fails?', 'pumpmedya-sites' ), __( 'We photograph every failure item, price the repair and ring you. If you would rather take it elsewhere, that is fine. The retest is free within ten working days either way.', 'pumpmedya-sites' ) ),
		array( __( 'Do I have to use a main dealer to keep my warranty?', 'pumpmedya-sites' ), __( 'No. We can service a car under manufacturer warranty as long as we use the right specification parts and oils and stamp the record, which is exactly what we do.', 'pumpmedya-sites' ) ),
		array( __( 'Can I wait while the work is done?', 'pumpmedya-sites' ), __( 'For an MOT or a tyre change, yes. The waiting room has a viewing window into the bay. For anything longer, take the courtesy car or let us collect and return within five miles.', 'pumpmedya-sites' ) ),
		array( __( 'Do you test vans and campervans?', 'pumpmedya-sites' ), __( 'Class 7 up to 3,500kg, so most transit-sized vans and small campers. Ring first with the weight if you are not sure which class you need.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $faqs as $faq ) {
		$out[] = pumppress_sites_pitstop_details( $faq[0], pumppress_sites_paragraph( pumppress_sites_text( $faq[1] ), 'muted', '' ) );
	}

	return pumppress_sites_pitstop_group(
		implode( "\n\n", $out ),
		array(
			'class' => 'pitstop-faqs',
			'sides' => array( 'top' => array( 'line', 'solid', '1px' ) ),
			'mt'    => '50',
			'gap'   => '0',
		)
	);
}

/**
 * Service rows of the prices page: picture, text and the price on the right.
 *
 * @return string
 */
function pumppress_sites_pitstop_service_rows() {
	$out = array();
	foreach ( pumppress_sites_pitstop_services() as $service ) {
		$text = pumppress_sites_join(
			array(
				pumppress_sites_heading( $service['title'], 3 ),
				pumppress_sites_paragraph( pumppress_sites_text( $service['blurb'] ), 'muted', '' ),
				pumppress_sites_buttons( array( pumppress_sites_pitstop_button( $service['book'], pumppress_sites_pitstop_url( 'contact' ), 'line' ) ), '30' ),
			)
		);

		$meta = pumppress_sites_join(
			array(
				pumppress_sites_pitstop_p( pumppress_sites_text( $service['from'] ), array( 'color' => 'accent', 'fs' => '24px', 'tt' => 'uppercase', 'ls' => '0.08em', 'weight' => '700', 'display' => true, 'align' => 'right' ) ),
				pumppress_sites_pitstop_p( pumppress_sites_text( $service['time'] ), array( 'color' => 'subtle', 'fs' => '14px', 'tt' => 'uppercase', 'ls' => '0.08em', 'display' => true, 'align' => 'right' ) ),
			)
		);

		$columns = '<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"26px","left":"26px"}}}} -->' . "\n"
			. '<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"24%"} -->' . "\n"
			. '<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:24%">' . pumppress_sites_pitstop_image( $service['img'], $service['title'], '4/3', '4px' ) . "</div>\n<!-- /wp:column -->\n\n"
			. '<!-- wp:column {"verticalAlignment":"center","width":"56%"} -->' . "\n"
			. '<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:56%">' . $text . "</div>\n<!-- /wp:column -->\n\n"
			. '<!-- wp:column {"verticalAlignment":"center","width":"20%"} -->' . "\n"
			. '<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:20%">' . $meta . "</div>\n<!-- /wp:column --></div>\n<!-- /wp:columns -->";

		$out[] = pumppress_sites_pitstop_group(
			$columns,
			array(
				'class'  => 'pitstop-row',
				'anchor' => $service['slug'],
				'sides'  => array( 'bottom' => array( 'line', 'solid', '1px' ) ),
				'pad'    => array(
					'top'    => '24px',
					'bottom' => '24px',
				),
			)
		);
	}

	return pumppress_sites_pitstop_group( implode( "\n\n", $out ), array( 'mt' => '30', 'gap' => '0' ) );
}

/**
 * Label and value pairs with a red rule on the left.
 *
 * @param array<int, array{0: string, 1: string}> $items Label and value HTML pairs, the value already escaped.
 * @return string
 */
function pumppress_sites_pitstop_facts( array $items ) {
	$out = array();
	foreach ( $items as $item ) {
		$out[] = pumppress_sites_pitstop_group(
			pumppress_sites_pitstop_label( $item[0] ) . "\n\n" . pumppress_sites_paragraph( $item[1], '', '' ),
			array(
				'sides' => array( 'left' => array( 'accent', 'solid', '4px' ) ),
				'pad'   => array( 'left' => '16px' ),
				'gap'   => '2px',
			)
		);
	}

	return pumppress_sites_pitstop_group( implode( "\n\n", $out ), array( 'mt' => '40', 'gap' => '16px' ) );
}

/**
 * Opening hours rows with a dotted rule under each.
 *
 * @return string
 */
function pumppress_sites_pitstop_hours_rows() {
	$out = array();
	foreach ( pumppress_sites_pitstop_hours() as $row ) {
		$out[] = pumppress_sites_pitstop_group(
			pumppress_sites_pitstop_p( pumppress_sites_text( $row[0] ), array( 'fs' => '15px' ) ) . "\n\n" . pumppress_sites_pitstop_p( pumppress_sites_text( $row[1] ), array( 'fs' => '15px' ) ),
			array(
				'sides'  => array( 'bottom' => array( 'line', 'dotted', '1px' ) ),
				'pad'    => array(
					'top'    => '4px',
					'bottom' => '4px',
				),
				'layout' => '{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}',
			)
		);
	}

	return pumppress_sites_pitstop_group( implode( "\n\n", $out ), array( 'class' => 'pitstop-hours', 'gap' => '4px' ) );
}
