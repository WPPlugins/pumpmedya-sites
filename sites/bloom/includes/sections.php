<?php
/**
 * Riverside Physio: content and site specific sections used by the patterns.
 *
 * Generic pieces (sections, headings, buttons, grids, columns, images) come
 * from the shared library in includes/blocks.php; this file holds only the
 * Riverside Physio content and its colour choices. Everything returns block
 * markup in the form the block editor saves, so a page opened and saved in
 * the editor without changes keeps the same content. Text is translatable and
 * escaped here; the patterns print the result.
 *
 * Riverside Physio is a fictional business. Every clinician, registration
 * number, price, review and statistic is invented for the demo.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

if ( function_exists( 'pumppress_sites_bloom_conditions' ) ) {
	return;
}

/**
 * Phone number shown on the site.
 *
 * @return string
 */
function pumppress_sites_bloom_phone() {
	return '01225 480 190';
}

/**
 * Phone link.
 *
 * @return string
 */
function pumppress_sites_bloom_phone_href() {
	return 'tel:+441225480190';
}

/**
 * Clinic email address.
 *
 * @return string
 */
function pumppress_sites_bloom_email() {
	return 'hello@riversidephysio.example';
}

/**
 * URL of an imported Riverside Physio page.
 *
 * @param string $page Page slug from site.json.
 * @return string
 */
function pumppress_sites_bloom_url( $page ) {
	return pumppress_sites_page_url( 'bloom', $page );
}

/**
 * Image block for a Riverside Physio image.
 *
 * @param string $file   File in images/.
 * @param string $alt    Alt text.
 * @param string $ratio  Aspect ratio.
 * @param string $radius Border radius or ''.
 * @return string
 */
function pumppress_sites_bloom_image( $file, $alt, $ratio = '4/3', $radius = '' ) {
	return pumppress_sites_image( 'bloom', $file, $alt, $ratio, $radius );
}

/**
 * Paragraph with the typography options this site uses, in the form the
 * editor saves it.
 *
 * @param string $text Text (escaped here) or, with 'html', HTML.
 * @param array  $args {
 *     Optional.
 *
 *     @type bool   $html    The text is already escaped HTML.
 *     @type string $color   Palette slug.
 *     @type string $bg      Palette slug for the background.
 *     @type string $size    Font size slug.
 *     @type string $px      Custom font size, e.g. '14px'.
 *     @type string $weight  Font weight.
 *     @type string $track   Letter spacing.
 *     @type string $lh      Line height.
 *     @type bool   $upper   Uppercase.
 *     @type bool   $display Display font.
 *     @type string $align   Text alignment.
 * }
 * @return string
 */
function pumppress_sites_bloom_p( $text, array $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'html'    => false,
			'color'   => '',
			'bg'      => '',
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
	if ( $args['bg'] ) {
		$attrs[] = '"backgroundColor":"' . $args['bg'] . '"';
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
		$class[] = 'has-' . $args['color'] . '-color';
	}
	if ( $args['bg'] ) {
		$class[] = 'has-' . $args['bg'] . '-background-color';
	}
	if ( $args['color'] || $args['bg'] ) {
		$class[] = 'has-text-color';
	}
	if ( $args['bg'] ) {
		$class[] = 'has-background';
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
 * Heading with an optional custom size and colour.
 *
 * @param string $text  Text.
 * @param int    $level Level.
 * @param string $px    Custom font size or ''.
 * @param string $color Palette slug or ''.
 * @return string
 */
function pumppress_sites_bloom_h( $text, $level = 3, $px = '', $color = '' ) {
	$attrs = array();
	$class = array( 'wp-block-heading' );
	if ( 2 !== (int) $level ) {
		$attrs[] = '"level":' . (int) $level;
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

	return "<!-- wp:heading{$open} -->\n<h" . (int) $level . ' class="' . implode( ' ', $class ) . '"' . $sty . '>' . pumppress_sites_text( $text ) . '</h' . (int) $level . ">\n<!-- /wp:heading -->";
}

/**
 * Riverside Physio button styles on top of the shared button.
 *
 * @param string $text  Label.
 * @param string $url   Link.
 * @param string $style coral, sage, line (outline), white (white on a colour), ghost (white outline on a colour).
 * @return string
 */
function pumppress_sites_bloom_button( $text, $url, $style = 'coral' ) {
	$styles = array(
		'coral' => array(
			'background' => 'accent',
			'color'      => 'paper',
		),
		'sage'  => array(
			'background' => 'sage-deep',
			'color'      => 'paper',
		),
		'line'  => array( 'outline' => true ),
		'white' => array(
			'background' => 'paper',
			'color'      => 'contrast',
		),
		'ghost' => array(
			'color'   => 'paper',
			'outline' => true,
			'border'  => '#ffffff80',
		),
	);

	return pumppress_sites_button( $text, $url, isset( $styles[ $style ] ) ? $styles[ $style ] : array() );
}

/**
 * Page header for inner pages: white band with ink text.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   H1.
 * @param string $lead    Lead.
 * @return string
 */
function pumppress_sites_bloom_page_header( $eyebrow, $title, $lead ) {
	return pumppress_sites_page_header( $eyebrow, $title, $lead, 'paper', 'contrast', 'muted' );
}

/**
 * Card: bordered, rounded group.
 *
 * @param string $inner Inner blocks.
 * @param array  $args {
 *     Optional.
 *
 *     @type string $bg    Palette slug for the background.
 *     @type string $color Palette slug for the text or ''.
 *     @type string $line  Palette slug for the border.
 *     @type string $pad   Padding as 'top bottom left right' in px, or '' for none.
 *     @type string $gap   Block gap.
 *     @type string $class Extra class or ''.
 * }
 * @return string
 */
function pumppress_sites_bloom_card( $inner, array $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'bg'    => 'paper',
			'color' => '',
			'line'  => 'line',
			'pad'   => '26 28 24 24',
			'gap'   => '12px',
			'class' => '',
		)
	);

	$spacing = '';
	$padcss  = '';
	if ( $args['pad'] ) {
		$p       = array_map( 'intval', explode( ' ', $args['pad'] ) );
		$spacing = '"padding":{"top":"' . $p[0] . 'px","bottom":"' . $p[1] . 'px","left":"' . $p[2] . 'px","right":"' . $p[3] . 'px"},';
		$padcss  = ';padding-top:' . $p[0] . 'px;padding-right:' . $p[3] . 'px;padding-bottom:' . $p[1] . 'px;padding-left:' . $p[2] . 'px';
	}

	$attrs = ( $args['class'] ? '"className":"' . $args['class'] . '",' : '' )
		. '"style":{"border":{"color":"var:preset|color|' . $args['line'] . '","width":"1px","style":"solid","radius":"20px"},"spacing":{' . $spacing . '"blockGap":"' . $args['gap'] . '"}},'
		. '"backgroundColor":"' . $args['bg'] . '",' . ( $args['color'] ? '"textColor":"' . $args['color'] . '",' : '' ) . '"layout":{"type":"default"}';

	$class = 'wp-block-group' . ( $args['class'] ? ' ' . $args['class'] : '' ) . ' has-border-color' . ( $args['color'] ? ' has-' . $args['color'] . '-color' : '' ) . ' has-' . $args['bg'] . '-background-color' . ( $args['color'] ? ' has-text-color' : '' ) . ' has-background';

	return '<!-- wp:group {' . $attrs . "} -->\n"
		. '<div class="' . $class . '" style="border-color:var(--wp--preset--color--' . $args['line'] . ');border-style:solid;border-width:1px;border-radius:20px' . $padcss . '">'
		. $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * A group of blocks with a vertical gap (default layout).
 *
 * @param string $inner Inner blocks.
 * @param string $gap   Block gap.
 * @return string
 */
function pumppress_sites_bloom_stack( $inner, $gap = '6px' ) {
	return '<!-- wp:group {"style":{"spacing":{"blockGap":"' . $gap . '"}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group">' . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Sage closing band.
 *
 * @param string   $title   Heading.
 * @param string   $text    Line under the heading.
 * @param string[] $buttons Button markup.
 * @return string
 */
function pumppress_sites_bloom_band( $title, $text, array $buttons ) {
	$left = "<!-- wp:group {\"style\":{\"spacing\":{\"blockGap\":\"var:preset|spacing|20\"}},\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group\">"
		. pumppress_sites_join(
			array(
				pumppress_sites_heading( $title ),
				pumppress_sites_bloom_p( $text, array( 'color' => 'on-sage' ) ),
			)
		)
		. "</div>\n<!-- /wp:group -->";

	$inner = '<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->' . "\n"
		. '<div class="wp-block-group alignwide">' . $left . "\n\n"
		. pumppress_sites_buttons( $buttons, '0' )
		. "</div>\n<!-- /wp:group -->";

	return '<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"sage","textColor":"paper","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull has-paper-color has-sage-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">' . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Band with the usual pair: book an assessment and call.
 *
 * @param string $title Heading.
 * @param string $text  Line under the heading.
 * @return string
 */
function pumppress_sites_bloom_band_book( $title, $text ) {
	/* translators: %s: phone number. */
	$call = sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_bloom_phone() );

	return pumppress_sites_bloom_band(
		$title,
		$text,
		array(
			pumppress_sites_bloom_button( __( 'Book an assessment', 'pumpmedya-sites' ), pumppress_sites_bloom_url( 'contact' ), 'white' ),
			pumppress_sites_bloom_button( $call, pumppress_sites_bloom_phone_href(), 'ghost' ),
		)
	);
}

/**
 * The three statistics.
 *
 * @return string
 */
function pumppress_sites_bloom_stats() {
	$stats = array(
		array( __( '3 days', 'pumpmedya-sites' ), __( 'average wait for a first assessment', 'pumpmedya-sites' ) ),
		array( __( '92%', 'pumpmedya-sites' ), __( 'of patients finish inside their planned course', 'pumpmedya-sites' ) ),
		array( __( '4', 'pumpmedya-sites' ), __( 'physiotherapists, all HCPC registered', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $stats as $stat ) {
		$out[] = pumppress_sites_bloom_stack(
			pumppress_sites_join(
				array(
					pumppress_sites_bloom_p(
						$stat[0],
						array(
							'px'      => '44px',
							'weight'  => '800',
							'lh'      => '1',
							'color'   => 'accent',
							'display' => true,
						)
					),
					pumppress_sites_bloom_p( $stat[1], array( 'color' => 'muted', 'size' => 'small' ) ),
				)
			),
			'8px'
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '10rem', '40', '24px' );
}

/**
 * Condition finder content: four body areas.
 *
 * @return array<int, array<string, mixed>>
 */
function pumppress_sites_bloom_conditions() {
	return array(
		array(
			'label'   => __( 'Back and neck', 'pumpmedya-sites' ),
			'heading' => __( 'Back pain, neck pain and sciatica', 'pumpmedya-sites' ),
			'blurb'   => __( 'Most back pain settles faster with the right movement than with rest. We work out what your back does not like yet, then rebuild the load it can take.', 'pumpmedya-sites' ),
			'signs'   => array(
				__( 'Pain that eases when you move and stiffens when you sit', 'pumpmedya-sites' ),
				__( 'Pain down one leg past the knee', 'pumpmedya-sites' ),
				__( 'Waking with a locked neck', 'pumpmedya-sites' ),
				__( 'Desk pain that arrives every afternoon', 'pumpmedya-sites' ),
			),
			'first'   => __( 'Forty five minutes: history, movement screen, hands-on treatment, and three exercises you leave with.', 'pumpmedya-sites' ),
			'course'  => __( 'Typical course: 3 to 5 sessions over 6 weeks', 'pumpmedya-sites' ),
			'img'     => 'cond-back.svg',
		),
		array(
			'label'   => __( 'Knee and hip', 'pumpmedya-sites' ),
			'heading' => __( 'Knee, hip and post-operative rehab', 'pumpmedya-sites' ),
			'blurb'   => __( 'Cartilage, tendon and joint replacement work all need loading in the right order. We measure strength on both sides, so progress is a number rather than a feeling.', 'pumpmedya-sites' ),
			'signs'   => array(
				__( 'Knee pain on stairs or downhill', 'pumpmedya-sites' ),
				__( 'Hip pain lying on that side at night', 'pumpmedya-sites' ),
				__( 'Swelling the day after sport', 'pumpmedya-sites' ),
				__( 'Six weeks past surgery and unsure what is safe', 'pumpmedya-sites' ),
			),
			'first'   => __( 'Forty five minutes: strength and range testing on both legs, and a written plan for the first four weeks.', 'pumpmedya-sites' ),
			'course'  => __( 'Typical course: 6 to 12 sessions across 3 months', 'pumpmedya-sites' ),
			'img'     => 'cond-knee.svg',
		),
		array(
			'label'   => __( 'Shoulder', 'pumpmedya-sites' ),
			'heading' => __( 'Shoulder pain and frozen shoulder', 'pumpmedya-sites' ),
			'blurb'   => __( 'Shoulders are slow, so the plan matters more than the treatment. We tell you at the first session roughly how long yours will take and what each stage looks like.', 'pumpmedya-sites' ),
			'signs'   => array(
				__( 'Cannot lift the arm overhead without hitching', 'pumpmedya-sites' ),
				__( 'Pain reaching behind your back', 'pumpmedya-sites' ),
				__( 'Night pain on that shoulder', 'pumpmedya-sites' ),
				__( 'A rotator cuff tear on a scan and no plan yet', 'pumpmedya-sites' ),
			),
			'first'   => __( 'Forty five minutes: shoulder testing, hands-on work, and a home programme set to the kit you own.', 'pumpmedya-sites' ),
			'course'  => __( 'Typical course: 6 to 10 sessions across 4 months', 'pumpmedya-sites' ),
			'img'     => 'cond-shoulder.svg',
		),
		array(
			'label'   => __( 'Running', 'pumpmedya-sites' ),
			'heading' => __( 'Running injuries and gait analysis', 'pumpmedya-sites' ),
			'blurb'   => __( 'Achilles pain, shin pain and runner’s knee are load problems more often than technique problems. We film you on the treadmill and read the training week that caused it.', 'pumpmedya-sites' ),
			'signs'   => array(
				__( 'Achilles sore for the first mile, then fine', 'pumpmedya-sites' ),
				__( 'Shin pain that arrived with a mileage jump', 'pumpmedya-sites' ),
				__( 'Knee pain on long runs only', 'pumpmedya-sites' ),
				__( 'A marathon in twelve weeks and something is grumbling', 'pumpmedya-sites' ),
			),
			'first'   => __( 'Seventy five minutes: treadmill filming, calf and hip strength testing, and a training plan you can run to.', 'pumpmedya-sites' ),
			'course'  => __( 'Typical course: 3 to 6 sessions plus a review at 8 weeks', 'pumpmedya-sites' ),
			'img'     => 'cond-running.svg',
		),
	);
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
function pumppress_sites_bloom_details( $summary, $inner, $open = false, $class = '' ) {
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
 * List with a tick in front of every item.
 *
 * @param string[] $items Items.
 * @return string
 */
function pumppress_sites_bloom_ticks( array $items ) {
	$li = array();
	foreach ( $items as $item ) {
		$li[] = "<!-- wp:list-item -->\n<li>" . pumppress_sites_text( $item ) . "</li>\n<!-- /wp:list-item -->";
	}

	return '<!-- wp:list {"className":"bloom-ticks","textColor":"muted"} -->' . "\n"
		. '<ul class="wp-block-list bloom-ticks has-muted-color has-text-color">' . implode( "\n\n", $li ) . "</ul>\n<!-- /wp:list -->";
}

/**
 * Condition finder: the four body areas as details blocks, the first open.
 * Each one tells what the first visit involves and roughly how many sessions
 * it takes.
 *
 * @return string
 */
function pumppress_sites_bloom_finder() {
	$out = array();
	foreach ( pumppress_sites_bloom_conditions() as $index => $c ) {
		$foot = '<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"20px"},"margin":{"top":"var:preset|spacing|40"},"blockGap":"4px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--40);padding-top:20px">'
			. pumppress_sites_join(
				array(
					pumppress_sites_bloom_p( __( 'Your first visit', 'pumpmedya-sites' ), array( 'weight' => '800', 'display' => true ) ),
					pumppress_sites_bloom_p( $c['first'], array( 'color' => 'muted', 'size' => 'small' ) ),
					pumppress_sites_bloom_p( $c['course'], array( 'color' => 'accent-deep', 'size' => 'small', 'weight' => '600' ) ),
					pumppress_sites_buttons( array( pumppress_sites_bloom_button( __( 'Book for this', 'pumpmedya-sites' ), pumppress_sites_bloom_url( 'contact' ), 'sage' ) ), '30' ),
				)
			)
			. "</div>\n<!-- /wp:group -->";

		$text = pumppress_sites_join(
			array(
				pumppress_sites_heading( $c['heading'], 3 ),
				pumppress_sites_bloom_p( $c['blurb'], array( 'color' => 'muted' ) ),
				pumppress_sites_bloom_p(
					__( 'Sound familiar?', 'pumpmedya-sites' ),
					array(
						'px'      => '14px',
						'upper'   => true,
						'track'   => '0.12em',
						'weight'  => '700',
						'color'   => 'subtle',
						'display' => true,
					)
				),
				pumppress_sites_bloom_ticks( $c['signs'] ),
				$foot,
			)
		);

		$inner = '<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)">'
			. pumppress_sites_columns( pumppress_sites_bloom_image( $c['img'], $c['heading'], '4/3', '12px' ), $text, '40%' )
			. "</div>\n<!-- /wp:group -->";

		$out[] = pumppress_sites_bloom_details( $c['label'], $inner, 0 === $index, 'bloom-cond' );
	}

	return '<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":"12px"}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--50)">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * The four stages of recovery, as steps along a line.
 *
 * @param array<int, array{0: string, 1: string, 2: string}> $steps When, title and text.
 * @return string
 */
function pumppress_sites_bloom_steps( array $steps ) {
	$out = array();
	foreach ( $steps as $step ) {
		$out[] = '<!-- wp:group {"className":"bloom-step","style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"30px"},"blockGap":"6px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group bloom-step" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;padding-top:30px">'
			. pumppress_sites_join(
				array(
					pumppress_sites_bloom_p(
						$step[0],
						array(
							'px'      => '13px',
							'upper'   => true,
							'track'   => '0.12em',
							'weight'  => '700',
							'color'   => 'sage-deep',
							'display' => true,
						)
					),
					pumppress_sites_bloom_h( $step[1], 3, '21px' ),
					pumppress_sites_bloom_p( $step[2], array( 'color' => 'muted', 'size' => 'small' ) ),
				)
			)
			. "</div>\n<!-- /wp:group -->";
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 4, '14rem', '50', '22px' );
}

/**
 * Recovery stages on the home and about pages.
 *
 * @return string
 */
function pumppress_sites_bloom_timeline() {
	return pumppress_sites_bloom_steps(
		array(
			array( __( 'Day one', 'pumpmedya-sites' ), __( 'Assess and explain', 'pumpmedya-sites' ), __( 'We test, we tell you what we think is going on in plain words, and we treat in the same session. You leave with two or three exercises, not twelve.', 'pumpmedya-sites' ) ),
			array( __( 'Week one to two', 'pumpmedya-sites' ), __( 'Settle the pain', 'pumpmedya-sites' ), __( 'Hands-on work, load management and short daily exercise. The aim is sleeping better and moving without guarding.', 'pumpmedya-sites' ) ),
			array( __( 'Week three to six', 'pumpmedya-sites' ), __( 'Load and strengthen', 'pumpmedya-sites' ), __( 'The part most plans skip. We add weight, speed or distance every week and re-test the numbers so progress is visible.', 'pumpmedya-sites' ) ),
			array( __( 'Week six onwards', 'pumpmedya-sites' ), __( 'Return and keep it', 'pumpmedya-sites' ), __( 'Back to your sport, your job or your garden, with a maintenance plan and an open door if it flares.', 'pumpmedya-sites' ) ),
		)
	);
}

/**
 * Treatments with prices.
 *
 * @return array<int, array<string, string>>
 */
function pumppress_sites_bloom_treatments() {
	return array(
		array(
			'slug'  => 'assessment',
			'title' => __( 'Initial assessment and treatment', 'pumpmedya-sites' ),
			'blurb' => __( 'The full picture in one visit: history, movement testing, hands-on treatment, and a written plan before you leave. No referral needed.', 'pumpmedya-sites' ),
			'price' => __( '£68', 'pumpmedya-sites' ),
			'time'  => __( '45 minutes', 'pumpmedya-sites' ),
		),
		array(
			'slug'  => 'follow-up',
			'title' => __( 'Follow-up physiotherapy', 'pumpmedya-sites' ),
			'blurb' => __( 'Progress the plan, load the tissue further, change what is not working. Most people need three to six of these.', 'pumpmedya-sites' ),
			'price' => __( '£52', 'pumpmedya-sites' ),
			'time'  => __( '30 minutes', 'pumpmedya-sites' ),
		),
		array(
			'slug'  => 'sports',
			'title' => __( 'Sports injury rehabilitation', 'pumpmedya-sites' ),
			'blurb' => __( 'Return-to-play testing against your own numbers rather than a chart. We speak to your coach if that helps.', 'pumpmedya-sites' ),
			'price' => __( '£58', 'pumpmedya-sites' ),
			'time'  => __( '40 minutes', 'pumpmedya-sites' ),
		),
		array(
			'slug'  => 'post-op',
			'title' => __( 'Post-operative rehabilitation', 'pumpmedya-sites' ),
			'blurb' => __( 'ACL, rotator cuff, hip and knee replacement. We follow your surgeon’s protocol and send a progress note at each milestone.', 'pumpmedya-sites' ),
			'price' => __( '£58', 'pumpmedya-sites' ),
			'time'  => __( '40 minutes', 'pumpmedya-sites' ),
		),
		array(
			'slug'  => 'shockwave',
			'title' => __( 'Shockwave therapy', 'pumpmedya-sites' ),
			'blurb' => __( 'For stubborn Achilles, plantar and tennis elbow pain that has not moved in three months. Booked as a course, never one at a time.', 'pumpmedya-sites' ),
			'price' => __( '£85 per session', 'pumpmedya-sites' ),
			'time'  => __( 'course of 3 to 5', 'pumpmedya-sites' ),
		),
		array(
			'slug'  => 'needling',
			'title' => __( 'Acupuncture and dry needling', 'pumpmedya-sites' ),
			'blurb' => __( 'Used alongside exercise for muscle pain and tension headaches, never on its own. Optional at any point.', 'pumpmedya-sites' ),
			'price' => __( '£52', 'pumpmedya-sites' ),
			'time'  => __( '30 minutes', 'pumpmedya-sites' ),
		),
		array(
			'slug'  => 'gait',
			'title' => __( 'Running gait analysis', 'pumpmedya-sites' ),
			'blurb' => __( 'High-speed treadmill filming, strength testing and a written training plan. You get the video and the report the same day.', 'pumpmedya-sites' ),
			'price' => __( '£120', 'pumpmedya-sites' ),
			'time'  => __( '75 minutes', 'pumpmedya-sites' ),
		),
		array(
			'slug'  => 'pilates',
			'title' => __( 'Clinical Pilates, small group', 'pumpmedya-sites' ),
			'blurb' => __( 'Six people at most, led by a physiotherapist, in our studio. One assessment first, then join any class.', 'pumpmedya-sites' ),
			'price' => __( '£18 per class', 'pumpmedya-sites' ),
			'time'  => __( '50 minutes', 'pumpmedya-sites' ),
		),
	);
}

/**
 * Price list: one row per treatment, the price on the right.
 *
 * @param int  $offset Number of treatments to skip from the top.
 * @param bool $anchor Give every row an anchor (its slug).
 * @return string
 */
function pumppress_sites_bloom_price_rows( $offset = 0, $anchor = false ) {
	$out = array();
	foreach ( array_slice( pumppress_sites_bloom_treatments(), $offset ) as $t ) {
		$left = '<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group">'
			. pumppress_sites_join(
				array(
					pumppress_sites_bloom_h( $t['title'], 3 ),
					pumppress_sites_bloom_p( $t['blurb'], array( 'color' => 'muted', 'size' => 'small' ) ),
				)
			)
			. "</div>\n<!-- /wp:group -->";

		$right = '<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"right"}} -->' . "\n"
			. '<div class="wp-block-group">'
			. pumppress_sites_join(
				array(
					pumppress_sites_bloom_p(
						$t['price'],
						array(
							'px'      => '24px',
							'weight'  => '800',
							'lh'      => '1.2',
							'color'   => 'accent',
							'display' => true,
						)
					),
					pumppress_sites_bloom_p( $t['time'], array( 'color' => 'subtle', 'px' => '13px' ) ),
				)
			)
			. "</div>\n<!-- /wp:group -->";

		$out[] = '<!-- wp:group {"className":"bloom-price","style":{"border":{"bottom":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"22px","bottom":"22px"},"blockGap":"32px"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"top"}' . ( $anchor ? ',"anchor":"' . $t['slug'] . '"' : '' ) . '} -->' . "\n"
			. '<div class="wp-block-group bloom-price"' . ( $anchor ? ' id="' . esc_attr( $t['slug'] ) . '"' : '' ) . ' style="border-bottom-color:var(--wp--preset--color--line);border-bottom-style:solid;border-bottom-width:1px;padding-top:22px;padding-bottom:22px">'
			. $left . "\n\n" . $right
			. "</div>\n<!-- /wp:group -->";
	}

	return '<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"blockGap":"0","margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--50)">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * Session blocks: three plans, the middle one featured.
 *
 * @return string
 */
function pumppress_sites_bloom_plans() {
	$plans = array(
		array(
			'name'     => __( 'Single session', 'pumpmedya-sites' ),
			'price'    => __( '£68', 'pumpmedya-sites' ),
			'note'     => __( 'Assessment first, then pay as you go at £52.', 'pumpmedya-sites' ),
			'points'   => array( __( 'No commitment', 'pumpmedya-sites' ), __( 'Written plan after the first visit', 'pumpmedya-sites' ), __( 'Insurance receipts on request', 'pumpmedya-sites' ) ),
			'featured' => false,
		),
		array(
			'name'     => __( 'Recovery block', 'pumpmedya-sites' ),
			'price'    => __( '£230', 'pumpmedya-sites' ),
			'note'     => __( 'Assessment plus four follow-ups, saving £26.', 'pumpmedya-sites' ),
			'points'   => array( __( 'Valid for four months', 'pumpmedya-sites' ), __( 'Strength numbers at session one and five', 'pumpmedya-sites' ), __( 'Suits most injuries', 'pumpmedya-sites' ) ),
			'featured' => true,
		),
		array(
			'name'     => __( 'Runner’s package', 'pumpmedya-sites' ),
			'price'    => __( '£340', 'pumpmedya-sites' ),
			'note'     => __( 'Gait analysis plus four follow-ups and a review.', 'pumpmedya-sites' ),
			'points'   => array( __( 'Treadmill video and written report', 'pumpmedya-sites' ), __( 'Training plan week by week', 'pumpmedya-sites' ), __( 'Review eight weeks before your race', 'pumpmedya-sites' ) ),
			'featured' => false,
		),
	);

	$out = array();
	foreach ( $plans as $plan ) {
		$on    = $plan['featured'];
		$color = $on ? 'on-ink-soft' : 'muted';
		$li    = array();
		foreach ( $plan['points'] as $point ) {
			$li[] = "<!-- wp:list-item -->\n<li>" . pumppress_sites_text( $point ) . "</li>\n<!-- /wp:list-item -->";
		}

		$head = $on
			? '<!-- wp:heading {"level":3,"textColor":"paper"} -->' . "\n" . '<h3 class="wp-block-heading has-paper-color has-text-color">' . pumppress_sites_text( $plan['name'] ) . "</h3>\n<!-- /wp:heading -->"
			: pumppress_sites_bloom_h( $plan['name'], 3 );

		$out[] = pumppress_sites_bloom_card(
			pumppress_sites_join(
				array(
					$head,
					pumppress_sites_bloom_p(
						$plan['price'],
						array(
							'px'      => '40px',
							'weight'  => '800',
							'lh'      => '1.1',
							'color'   => 'accent',
							'display' => true,
						)
					),
					pumppress_sites_bloom_p( $plan['note'], array( 'color' => $color ) ),
					'<!-- wp:list {"className":"bloom-dots","textColor":"' . $color . '","fontSize":"small"} -->' . "\n"
						. '<ul class="wp-block-list bloom-dots has-' . $color . '-color has-text-color has-small-font-size">' . implode( "\n\n", $li ) . "</ul>\n<!-- /wp:list -->",
					pumppress_sites_buttons( array( pumppress_sites_bloom_button( __( 'Book this', 'pumpmedya-sites' ), pumppress_sites_bloom_url( 'contact' ), $on ? 'coral' : 'line' ) ), '30' ),
				)
			),
			array(
				'bg'    => $on ? 'contrast' : 'paper',
				'color' => $on ? 'paper' : '',
				'line'  => $on ? 'contrast' : 'line',
				'pad'   => '26 28 24 24',
				'gap'   => '10px',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '16rem', '50', '18px' );
}

/**
 * The team.
 *
 * @return array<int, array<string, mixed>>
 */
function pumppress_sites_bloom_team() {
	return array(
		array(
			'img'  => 'team-ellie.svg',
			'name' => __( 'Ellie Marchant', 'pumpmedya-sites' ),
			'role' => __( 'Clinical director, musculoskeletal physiotherapist', 'pumpmedya-sites' ),
			'reg'  => __( 'HCPC PH074512', 'pumpmedya-sites' ),
			'spec' => array( __( 'Back and neck', 'pumpmedya-sites' ), __( 'Shoulder', 'pumpmedya-sites' ), __( 'Post-operative', 'pumpmedya-sites' ) ),
			'bio'  => __( 'BSc Physiotherapy Cardiff, MSc Advanced Musculoskeletal Practice. Fourteen years in practice, seven of them in an NHS orthopaedic team.', 'pumpmedya-sites' ),
		),
		array(
			'img'  => 'team-sam.svg',
			'name' => __( 'Sam Okonjo', 'pumpmedya-sites' ),
			'role' => __( 'Sports physiotherapist', 'pumpmedya-sites' ),
			'reg'  => __( 'HCPC PH089341', 'pumpmedya-sites' ),
			'spec' => array( __( 'Running', 'pumpmedya-sites' ), __( 'Knee and hip', 'pumpmedya-sites' ), __( 'Return to sport', 'pumpmedya-sites' ) ),
			'bio'  => __( 'BSc Sport Rehabilitation Bath. Six seasons pitchside with a National League rugby squad. Runs the gait clinic on Wednesdays.', 'pumpmedya-sites' ),
		),
		array(
			'img'  => 'team-priya.svg',
			'name' => __( 'Priya Raman', 'pumpmedya-sites' ),
			'role' => __( 'Physiotherapist, clinical Pilates lead', 'pumpmedya-sites' ),
			'reg'  => __( 'HCPC PH061208', 'pumpmedya-sites' ),
			'spec' => array( __( 'Back and neck', 'pumpmedya-sites' ), __( 'Pilates', 'pumpmedya-sites' ), __( 'Pregnancy and postnatal', 'pumpmedya-sites' ) ),
			'bio'  => __( 'BSc Physiotherapy Southampton, APPI clinical Pilates. The one nervous first-timers ask for a second time.', 'pumpmedya-sites' ),
		),
		array(
			'img'  => 'team-dan.svg',
			'name' => __( 'Dan Whitcombe', 'pumpmedya-sites' ),
			'role' => __( 'Physiotherapist, shockwave and needling', 'pumpmedya-sites' ),
			'reg'  => __( 'HCPC PH098776', 'pumpmedya-sites' ),
			'spec' => array( __( 'Achilles and foot', 'pumpmedya-sites' ), __( 'Tendon pain', 'pumpmedya-sites' ), __( 'Shoulder', 'pumpmedya-sites' ) ),
			'bio'  => __( 'BSc Physiotherapy Brighton, AACP member. Nine years spent on tendon pain that other people had given up on.', 'pumpmedya-sites' ),
		),
	);
}

/**
 * Team cards.
 *
 * @param bool $bio Show the short biography.
 * @return string
 */
function pumppress_sites_bloom_team_cards( $bio = false ) {
	$out = array();
	foreach ( pumppress_sites_bloom_team() as $m ) {
		$chips = array();
		foreach ( $m['spec'] as $spec ) {
			$chips[] = '<!-- wp:group {"style":{"border":{"radius":"999px"},"spacing":{"padding":{"top":"5px","bottom":"5px","left":"10px","right":"10px"}}},"backgroundColor":"surface","layout":{"type":"default"}} -->' . "\n"
				. '<div class="wp-block-group has-surface-background-color has-background" style="border-radius:999px;padding-top:5px;padding-right:10px;padding-bottom:5px;padding-left:10px">'
				. pumppress_sites_bloom_p( $spec, array( 'px' => '12px', 'color' => 'muted', 'lh' => '1.5' ) )
				. "</div>\n<!-- /wp:group -->";
		}

		$body = array(
			pumppress_sites_bloom_h( $m['name'], 3 ),
			pumppress_sites_bloom_p( $m['role'], array( 'color' => 'muted', 'px' => '14px', 'lh' => '1.5' ) ),
			pumppress_sites_bloom_p( $m['reg'], array( 'color' => 'subtle', 'px' => '12px', 'track' => '0.06em' ) ),
		);
		if ( $bio ) {
			$body[] = pumppress_sites_bloom_p( $m['bio'], array( 'color' => 'muted', 'px' => '14px', 'lh' => '1.6' ) );
		}
		$body[] = '<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->' . "\n"
			. '<div class="wp-block-group">' . implode( "\n\n", $chips ) . "</div>\n<!-- /wp:group -->";

		$out[] = '<!-- wp:group {"className":"bloom-card","style":{"border":{"color":"var:preset|color|line","width":"1px","style":"solid","radius":"20px"},"spacing":{"blockGap":"0"}},"backgroundColor":"paper","layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group bloom-card has-border-color has-paper-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:solid;border-width:1px;border-radius:20px">'
			. pumppress_sites_bloom_image( $m['img'], $m['name'], '1' ) . "\n\n"
			. '<!-- wp:group {"style":{"spacing":{"padding":{"top":"18px","bottom":"22px","left":"20px","right":"20px"},"blockGap":"4px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group" style="padding-top:18px;padding-right:20px;padding-bottom:22px;padding-left:20px">' . implode( "\n\n", $body ) . "</div>\n<!-- /wp:group -->"
			. "</div>\n<!-- /wp:group -->";
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 4, '14rem', '50', '18px' );
}

/**
 * Patient reviews.
 *
 * @return string
 */
function pumppress_sites_bloom_review_cards() {
	$reviews = array(
		array( __( 'Six months of shoulder pain and nobody had told me how long it would take. Ellie gave me a timeline at the first visit and it went almost exactly to it.', 'pumpmedya-sites' ), __( 'Rachel D., Bathwick', 'pumpmedya-sites' ) ),
		array( __( 'Went in with Achilles pain twelve weeks before Bath Half. Sam filmed me, cut my mileage for a fortnight, then rebuilt it. Finished in 1:38.', 'pumpmedya-sites' ), __( 'Marcus T., Combe Down', 'pumpmedya-sites' ) ),
		array( __( 'Nine weeks after my knee replacement and I am doing the stairs properly. They kept my surgeon updated without me having to chase anyone.', 'pumpmedya-sites' ), __( 'Joan P., Weston', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $reviews as $review ) {
		$out[] = pumppress_sites_bloom_card(
			pumppress_sites_join(
				array(
					pumppress_sites_bloom_p( '★★★★★', array( 'color' => 'accent', 'track' => '3px', 'px' => '16px' ) ),
					pumppress_sites_bloom_p( $review[0] ),
					pumppress_sites_bloom_p( $review[1], array( 'color' => 'subtle', 'px' => '13px' ) ),
				)
			),
			array( 'pad' => '26 26 26 26' )
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '16rem', '50', '18px' );
}

/**
 * Frequently asked questions, as details blocks.
 *
 * @return string
 */
function pumppress_sites_bloom_faqs() {
	$faqs = array(
		array( __( 'Do I need a referral from my GP?', 'pumpmedya-sites' ), __( 'No. Physiotherapy is a self-referral profession, so you can book directly. If you are claiming on private medical insurance, your insurer may still ask for a GP referral, so check your policy before the first visit.', 'pumpmedya-sites' ) ),
		array( __( 'How soon can I be seen?', 'pumpmedya-sites' ), __( 'We hold slots each morning and evening for new patients. The average wait for a first assessment is three days, and there is usually something the same week.', 'pumpmedya-sites' ) ),
		array( __( 'Will it hurt?', 'pumpmedya-sites' ), __( 'The assessment can reproduce your pain briefly, because we need to find it. Treatment should not leave you worse than you arrived. If something is too much, say so and we change it.', 'pumpmedya-sites' ) ),
		array( __( 'What should I wear?', 'pumpmedya-sites' ), __( 'Something you can move in, and shorts if the problem is in your leg. There is a changing room if you are coming straight from work.', 'pumpmedya-sites' ) ),
		array( __( 'Do you take insurance?', 'pumpmedya-sites' ), __( 'We are recognised by Bupa, AXA Health and Aviva. Bring your policy number and authorisation code to the first visit and we invoice the insurer directly.', 'pumpmedya-sites' ) ),
		array( __( 'How many sessions will I need?', 'pumpmedya-sites' ), __( 'Most people need between three and six. We give you our estimate at the end of the first assessment, and we say so if we do not think physiotherapy is the right answer for you.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $faqs as $faq ) {
		$out[] = pumppress_sites_bloom_details( $faq[0], pumppress_sites_bloom_p( $faq[1], array( 'color' => 'muted' ) ), false, 'bloom-faq' );
	}

	return '<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":"0"}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--50)">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * Hero booking card: same-week slots and a booking button.
 *
 * @return string
 */
function pumppress_sites_bloom_book_card() {
	$slots = array(
		__( 'Tue 8:00', 'pumpmedya-sites' ),
		__( 'Wed 13:30', 'pumpmedya-sites' ),
		__( 'Thu 18:15', 'pumpmedya-sites' ),
		__( 'Sat 9:00', 'pumpmedya-sites' ),
	);

	$cells = array();
	foreach ( $slots as $index => $slot ) {
		$on = 0 === $index;
		$cells[] = '<!-- wp:group {"style":{"border":{"color":"var:preset|color|' . ( $on ? 'sage' : 'line' ) . '","width":"1px","style":"solid","radius":"10px"},"spacing":{"padding":{"top":"10px","bottom":"10px","left":"6px","right":"6px"}}},"backgroundColor":"' . ( $on ? 'sage' : 'paper' ) . '","layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group has-border-color has-' . ( $on ? 'sage' : 'paper' ) . '-background-color has-background" style="border-color:var(--wp--preset--color--' . ( $on ? 'sage' : 'line' ) . ');border-style:solid;border-width:1px;border-radius:10px;padding-top:10px;padding-right:6px;padding-bottom:10px;padding-left:6px">'
			. pumppress_sites_bloom_p(
				$slot,
				array(
					'px'     => '14px',
					'align'  => 'center',
					'weight' => $on ? '600' : '',
					'color'  => $on ? 'paper' : '',
					'lh'     => '1.4',
				)
			)
			. "</div>\n<!-- /wp:group -->";
	}

	$price = '<mark style="background-color:transparent" class="has-inline-color has-accent-color"><strong>' . pumppress_sites_text( __( '£68', 'pumpmedya-sites' ) ) . '</strong></mark> ' . pumppress_sites_text( __( 'for 45 minutes, including treatment on the day.', 'pumpmedya-sites' ) );

	/* translators: %s: phone number. */
	$call = sprintf( __( 'Or call %s. No referral needed.', 'pumpmedya-sites' ), pumppress_sites_bloom_phone() );

	$inner = pumppress_sites_join(
		array(
			pumppress_sites_bloom_p( __( 'Book an assessment', 'pumpmedya-sites' ), array( 'weight' => '800', 'display' => true ) ),
			pumppress_sites_bloom_p( $price, array( 'html' => true, 'color' => 'muted', 'px' => '14px' ) ),
			pumppress_sites_bloom_p( __( 'This week at Kingsmead Square', 'pumpmedya-sites' ), array( 'px' => '12px', 'upper' => true, 'track' => '0.12em', 'color' => 'subtle' ) ),
			pumppress_sites_grid( implode( "\n\n", $cells ), 2, '6rem', '', '8px' ),
			pumppress_sites_buttons( array( pumppress_sites_bloom_button( __( 'Take Tue 8:00', 'pumpmedya-sites' ), pumppress_sites_bloom_url( 'contact' ), 'coral' ) ), '20' ),
			pumppress_sites_bloom_p( $call, array( 'px' => '12px', 'color' => 'subtle', 'align' => 'center' ) ),
		)
	);

	return '<!-- wp:group {"className":"bloom-book","style":{"border":{"color":"var:preset|color|line","width":"1px","style":"solid","radius":"20px"},"spacing":{"padding":{"top":"20px","bottom":"20px","left":"20px","right":"20px"},"blockGap":"10px"}},"backgroundColor":"paper","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group bloom-book has-border-color has-paper-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:solid;border-width:1px;border-radius:20px;padding-top:20px;padding-right:20px;padding-bottom:20px;padding-left:20px">'
		. $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Small pill with a border and white ground (hero proof points).
 *
 * @param string $html Paragraph HTML.
 * @return string
 */
function pumppress_sites_bloom_proof_pill( $html ) {
	return '<!-- wp:group {"style":{"border":{"color":"var:preset|color|line","width":"1px","style":"solid","radius":"999px"},"spacing":{"padding":{"top":"8px","bottom":"8px","left":"15px","right":"15px"}}},"backgroundColor":"paper","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group has-border-color has-paper-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:solid;border-width:1px;border-radius:999px;padding-top:8px;padding-right:15px;padding-bottom:8px;padding-left:15px">'
		. pumppress_sites_bloom_p( $html, array( 'html' => true, 'color' => 'muted', 'px' => '14px', 'lh' => '1.5' ) )
		. "</div>\n<!-- /wp:group -->";
}

/**
 * Facilities: picture cards with the caption on the picture.
 *
 * @return string
 */
function pumppress_sites_bloom_facility_cards() {
	$items = array(
		array( 'gym.svg', __( 'Rehabilitation gym', 'pumpmedya-sites' ), __( 'Sled, racks and dumbbells to 40kg', 'pumpmedya-sites' ) ),
		array( 'rooms.svg', __( 'Treatment rooms', 'pumpmedya-sites' ), __( 'Three private rooms, ground floor and step free', 'pumpmedya-sites' ) ),
		array( 'gait.svg', __( 'Gait laboratory', 'pumpmedya-sites' ), __( 'Treadmill filming at 240 frames per second', 'pumpmedya-sites' ) ),
		array( 'pilates.svg', __( 'Pilates studio', 'pumpmedya-sites' ), __( 'Groups of six, reformer and mat classes', 'pumpmedya-sites' ) ),
		array( 'strength.svg', __( 'Strength testing bay', 'pumpmedya-sites' ), __( 'Both sides measured at every review', 'pumpmedya-sites' ) ),
		array( 'reception.svg', __( 'Reception and waiting room', 'pumpmedya-sites' ), __( 'Tea, water, and a diary that runs to time', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $items as $item ) {
		$out[] = "<!-- wp:image {\"aspectRatio\":\"4/3\",\"scale\":\"cover\",\"sizeSlug\":\"full\",\"linkDestination\":\"none\",\"className\":\"bloom-tile\",\"style\":{\"border\":{\"radius\":\"20px\"}}} -->\n"
			. '<figure class="wp-block-image size-full has-custom-border bloom-tile"><img src="' . esc_url( pumppress_sites_asset_url( 'bloom', 'images/' . $item[0] ) ) . '" alt="' . pumppress_sites_alt( $item[1] ) . '" style="border-radius:20px;aspect-ratio:4/3;object-fit:cover"/><figcaption class="wp-element-caption"><strong>' . pumppress_sites_text( $item[1] ) . '</strong><br>' . pumppress_sites_text( $item[2] ) . "</figcaption></figure>\n<!-- /wp:image -->";
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '16rem', '50', '16px' );
}

/**
 * Contact details: label and value pairs with a sage rule on the left.
 *
 * @param array<int, array{0: string, 1: string}> $items Label and HTML value pairs.
 * @return string
 */
function pumppress_sites_bloom_info( array $items ) {
	$out = array();
	foreach ( $items as $item ) {
		$out[] = '<!-- wp:group {"style":{"border":{"left":{"color":"var:preset|color|sage","style":"solid","width":"3px"}},"spacing":{"padding":{"left":"16px"},"blockGap":"2px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group" style="border-left-color:var(--wp--preset--color--sage);border-left-style:solid;border-left-width:3px;padding-left:16px">'
			. pumppress_sites_bloom_p(
				$item[0],
				array(
					'px'     => '13px',
					'upper'  => true,
					'track'  => '0.12em',
					'weight' => '700',
					'color'  => 'subtle',
				)
			) . "\n\n"
			. pumppress_sites_bloom_p( $item[1], array( 'html' => true ) )
			. "</div>\n<!-- /wp:group -->";
	}

	return '<!-- wp:group {"style":{"spacing":{"blockGap":"16px","margin":{"top":"var:preset|spacing|40"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--40)">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}
