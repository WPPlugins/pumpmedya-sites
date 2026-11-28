<?php
/**
 * Quill: content and Quill specific sections used by the Quill patterns.
 *
 * Generic pieces (sections, headings, buttons, grids, columns, images) come
 * from the shared library in includes/blocks.php; this file holds only the
 * Quill content and its colour choices. Everything returns block markup in
 * the form the block editor saves, so a page opened and saved in the editor
 * without changes keeps the same content. Text is translatable and escaped
 * here; the patterns print the result.
 *
 * Marsh & Bell is a fictional firm. Every name, fee, regulator number and
 * client matter is invented for the demo, and no figure is legal or tax advice.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

if ( function_exists( 'pumppress_sites_quill_services' ) ) {
	return;
}

/**
 * Phone number shown on the site.
 *
 * @return string
 */
function pumppress_sites_quill_phone() {
	return '01603 764 210';
}

/**
 * Phone link.
 *
 * @return string
 */
function pumppress_sites_quill_phone_href() {
	return 'tel:+441603764210';
}

/**
 * Email address shown on the site.
 *
 * @return string
 */
function pumppress_sites_quill_email() {
	return 'hello@marshandbell.example';
}

/**
 * URL of an imported Quill page.
 *
 * @param string $page Page slug from site.json.
 * @return string
 */
function pumppress_sites_quill_url( $page ) {
	return pumppress_sites_page_url( 'quill', $page );
}

/**
 * Years since the firm opened (1978).
 *
 * @return string
 */
function pumppress_sites_quill_years() {
	return (string) ( (int) gmdate( 'Y' ) - 1978 );
}

/**
 * Converts a spacing value from block attribute form to CSS.
 *
 * @param string $value Value such as 14px or var:preset|spacing|50.
 * @return string
 */
function pumppress_sites_quill_css( $value ) {
	if ( 0 === strpos( $value, 'var:preset|' ) ) {
		return 'var(--wp--preset--' . str_replace( '|', '--', substr( $value, 11 ) ) . ')';
	}
	return $value;
}

/**
 * Group block.
 *
 * @param string $inner Inner blocks.
 * @param array  $o {
 *     Optional.
 *
 *     @type string $align  full or wide.
 *     @type string $bg     Palette slug.
 *     @type string $color  Palette slug for the text.
 *     @type array  $border Sides (all, top, bottom, left) to array( width, style, colour slug ).
 *     @type array  $pad    Padding top, right, bottom, left (only the keys given).
 *     @type string $margin Top margin.
 *     @type string $gap    Block gap.
 *     @type string $layout Layout JSON, default is the default layout.
 *     @type string $class  Extra class.
 *     @type string $anchor HTML anchor.
 * }
 * @return string
 */
function pumppress_sites_quill_group( $inner, array $o = array() ) {
	$o = wp_parse_args(
		$o,
		array(
			'align'  => '',
			'bg'     => '',
			'color'  => '',
			'border' => array(),
			'pad'    => array(),
			'margin' => '',
			'gap'    => '',
			'layout' => '{"type":"default"}',
			'class'  => '',
			'anchor' => '',
		)
	);

	$style_attr = array();
	$css        = array();
	$has_border = false;

	if ( $o['border'] ) {
		$border_attr = array();
		foreach ( $o['border'] as $side => $b ) {
			$value = '{"color":"var:preset|color|' . $b[2] . '","style":"' . $b[1] . '","width":"' . $b[0] . '"}';
			if ( 'all' === $side ) {
				$border_attr[] = '"width":"' . $b[0] . '","color":"var:preset|color|' . $b[2] . '","style":"' . $b[1] . '"';
				$css[]         = 'border-color:var(--wp--preset--color--' . $b[2] . ')';
				$css[]         = 'border-style:' . $b[1];
				$css[]         = 'border-width:' . $b[0];
				$has_border    = true;
			} else {
				$border_attr[] = '"' . $side . '":' . $value;
				$css[]         = 'border-' . $side . '-color:var(--wp--preset--color--' . $b[2] . ')';
				$css[]         = 'border-' . $side . '-style:' . $b[1];
				$css[]         = 'border-' . $side . '-width:' . $b[0];
			}
		}
		$style_attr[] = '"border":{' . implode( ',', $border_attr ) . '}';
	}

	$spacing = array();
	if ( $o['margin'] ) {
		$spacing[] = '"margin":{"top":"' . $o['margin'] . '"}';
		$css[]     = 'margin-top:' . pumppress_sites_quill_css( $o['margin'] );
	}
	if ( $o['pad'] ) {
		$parts = array();
		foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {
			if ( isset( $o['pad'][ $side ] ) ) {
				$parts[] = '"' . $side . '":"' . $o['pad'][ $side ] . '"';
				$css[]   = 'padding-' . $side . ':' . pumppress_sites_quill_css( $o['pad'][ $side ] );
			}
		}
		$spacing[] = '"padding":{' . implode( ',', $parts ) . '}';
	}
	if ( '' !== $o['gap'] ) {
		$spacing[] = '"blockGap":"' . $o['gap'] . '"';
	}
	if ( $spacing ) {
		$style_attr[] = '"spacing":{' . implode( ',', $spacing ) . '}';
	}

	$attrs = array();
	if ( $o['align'] ) {
		$attrs[] = '"align":"' . $o['align'] . '"';
	}
	if ( $o['class'] ) {
		$attrs[] = '"className":"' . $o['class'] . '"';
	}
	if ( $style_attr ) {
		$attrs[] = '"style":{' . implode( ',', $style_attr ) . '}';
	}
	if ( $o['bg'] ) {
		$attrs[] = '"backgroundColor":"' . $o['bg'] . '"';
	}
	if ( $o['color'] ) {
		$attrs[] = '"textColor":"' . $o['color'] . '"';
	}
	$attrs[] = '"layout":' . $o['layout'];
	if ( $o['anchor'] ) {
		$attrs[] = '"anchor":"' . $o['anchor'] . '"';
	}

	$classes = array( 'wp-block-group' );
	if ( $o['align'] ) {
		$classes[] = 'align' . $o['align'];
	}
	if ( $o['class'] ) {
		$classes[] = $o['class'];
	}
	if ( $has_border ) {
		$classes[] = 'has-border-color';
	}
	if ( $o['color'] ) {
		$classes[] = 'has-' . $o['color'] . '-color';
	}
	if ( $o['bg'] ) {
		$classes[] = 'has-' . $o['bg'] . '-background-color';
	}
	if ( $o['color'] ) {
		$classes[] = 'has-text-color';
	}
	if ( $o['bg'] ) {
		$classes[] = 'has-background';
	}

	$id    = $o['anchor'] ? ' id="' . esc_attr( $o['anchor'] ) . '"' : '';
	$style = $css ? ' style="' . implode( ';', $css ) . '"' : '';

	return '<!-- wp:group {' . implode( ',', $attrs ) . "} -->\n<div" . $id . ' class="' . implode( ' ', $classes ) . '"' . $style . '>' . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Paragraph with Quill typography options.
 *
 * @param string $html Paragraph HTML, already escaped.
 * @param array  $o {
 *     Optional.
 *
 *     @type string $color   Palette slug.
 *     @type string $size    Font size preset slug.
 *     @type string $px      Custom font size.
 *     @type string $weight  Font weight.
 *     @type string $ls      Letter spacing.
 *     @type string $lh      Line height.
 *     @type bool   $upper   Uppercase.
 *     @type bool   $display Display font family.
 *     @type bool   $center  Centered text.
 * }
 * @return string
 */
function pumppress_sites_quill_p( $html, array $o = array() ) {
	$o = wp_parse_args(
		$o,
		array(
			'color'   => '',
			'size'    => '',
			'px'      => '',
			'weight'  => '',
			'ls'      => '',
			'lh'      => '',
			'upper'   => false,
			'display' => false,
			'center'  => false,
		)
	);

	$typo = array();
	$css  = array();
	if ( $o['px'] ) {
		$typo[] = '"fontSize":"' . $o['px'] . '"';
		$css[]  = 'font-size:' . $o['px'];
	}
	if ( $o['weight'] ) {
		$typo[] = '"fontWeight":"' . $o['weight'] . '"';
		$css[]  = 'font-weight:' . $o['weight'];
	}
	if ( $o['ls'] ) {
		$typo[] = '"letterSpacing":"' . $o['ls'] . '"';
		$css[]  = 'letter-spacing:' . $o['ls'];
	}
	if ( $o['lh'] ) {
		$typo[] = '"lineHeight":"' . $o['lh'] . '"';
		$css[]  = 'line-height:' . $o['lh'];
	}
	if ( $o['upper'] ) {
		$typo[] = '"textTransform":"uppercase"';
		$css[]  = 'text-transform:uppercase';
	}
	if ( $o['center'] ) {
		$typo[] = '"textAlign":"center"';
	}

	$attrs = array();
	$class = array();
	if ( $typo ) {
		$attrs[] = '"style":{"typography":{' . implode( ',', $typo ) . '}}';
	}
	if ( $o['center'] ) {
		$class[] = 'has-text-align-center';
	}
	if ( $o['color'] ) {
		$attrs[] = '"textColor":"' . $o['color'] . '"';
		$class[] = 'has-' . $o['color'] . '-color has-text-color';
	}
	if ( $o['size'] ) {
		$attrs[] = '"fontSize":"' . $o['size'] . '"';
	}
	if ( $o['display'] ) {
		$attrs[] = '"fontFamily":"display"';
		$class[] = 'has-display-font-family';
	}
	if ( $o['size'] ) {
		$class[] = 'has-' . $o['size'] . '-font-size';
	}

	$attrs = $attrs ? ' {' . implode( ',', $attrs ) . '}' : '';
	$class = $class ? ' class="' . implode( ' ', $class ) . '"' : '';
	$style = $css ? ' style="' . implode( ';', $css ) . '"' : '';

	return "<!-- wp:paragraph{$attrs} -->\n<p{$class}{$style}>" . $html . "</p>\n<!-- /wp:paragraph -->";
}

/**
 * Heading with Quill options.
 *
 * @param string $html  Heading HTML, already escaped.
 * @param int    $level Level.
 * @param array  $o {
 *     Optional.
 *
 *     @type string $color  Palette slug.
 *     @type string $px     Custom font size.
 *     @type bool   $center Centered text.
 * }
 * @return string
 */
function pumppress_sites_quill_h( $html, $level = 2, array $o = array() ) {
	$o     = wp_parse_args(
		$o,
		array(
			'color'  => '',
			'px'     => '',
			'center' => false,
		)
	);
	$level = (int) $level;

	$attrs = array();
	$class = array( 'wp-block-heading' );
	$css   = array();
	if ( 2 !== $level ) {
		$attrs[] = '"level":' . $level;
	}
	$typo = array();
	if ( $o['px'] ) {
		$typo[] = '"fontSize":"' . $o['px'] . '"';
		$css[]  = 'font-size:' . $o['px'];
	}
	if ( $o['center'] ) {
		$typo[]  = '"textAlign":"center"';
		$class[] = 'has-text-align-center';
	}
	if ( $typo ) {
		$attrs[] = '"style":{"typography":{' . implode( ',', $typo ) . '}}';
	}
	if ( $o['color'] ) {
		$attrs[] = '"textColor":"' . $o['color'] . '"';
		$class[] = 'has-' . $o['color'] . '-color has-text-color';
	}

	$attrs = $attrs ? ' {' . implode( ',', $attrs ) . '}' : '';
	$style = $css ? ' style="' . implode( ';', $css ) . '"' : '';

	return "<!-- wp:heading{$attrs} -->\n<h{$level} class=\"" . implode( ' ', $class ) . "\"{$style}>" . $html . "</h{$level}>\n<!-- /wp:heading -->";
}

/**
 * Heading HTML with a burgundy italic part, as in the Quill page titles.
 *
 * @param string $plain Plain start.
 * @param string $em    Italic burgundy end.
 * @return string
 */
function pumppress_sites_quill_title_html( $plain, $em ) {
	return pumppress_sites_text( $plain ) . ' <mark style="background-color:transparent" class="has-inline-color has-accent-color"><em>' . pumppress_sites_text( $em ) . '</em></mark>';
}

/**
 * Small uppercase label above a heading.
 *
 * @param string $text   Text.
 * @param bool   $center Centered.
 * @return string
 */
function pumppress_sites_quill_eyebrow( $text, $center = false ) {
	return pumppress_sites_quill_p(
		pumppress_sites_text( $text ),
		array(
			'color'  => 'accent',
			'size'   => 'x-small',
			'ls'     => '0.2em',
			'upper'  => true,
			'center' => $center,
		)
	);
}

/**
 * Eyebrow, heading and lead.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   Heading.
 * @param string $lead    Lead or ''.
 * @return string
 */
function pumppress_sites_quill_intro( $eyebrow, $title, $lead = '' ) {
	return pumppress_sites_join(
		array(
			pumppress_sites_quill_eyebrow( $eyebrow ),
			pumppress_sites_heading( $title ),
			$lead ? pumppress_sites_lead( $lead ) : '',
		)
	);
}

/**
 * Quill button styles on top of the shared button.
 *
 * @param string $text  Label.
 * @param string $url   Link.
 * @param string $style wine, line (outline), paper (on a wine band) or ghost (outline on a wine band).
 * @return string
 */
function pumppress_sites_quill_button( $text, $url, $style = 'wine' ) {
	$styles = array(
		'wine'  => array(),
		'line'  => array( 'outline' => true ),
		'paper' => array(
			'background' => 'base',
			'color'      => 'accent',
		),
		'ghost' => array(
			'color'   => 'white',
			'outline' => true,
			'border'  => '#ffffff80',
		),
	);

	return pumppress_sites_button( $text, $url, isset( $styles[ $style ] ) ? $styles[ $style ] : array() );
}

/**
 * Image block for a Quill image.
 *
 * @param string $file  File in images/.
 * @param string $alt   Alt text.
 * @param string $ratio Aspect ratio.
 * @return string
 */
function pumppress_sites_quill_image( $file, $alt, $ratio = '4/3' ) {
	return pumppress_sites_image( 'quill', $file, $alt, $ratio );
}

/**
 * Parchment page header for inner pages: eyebrow, H1 with an italic end, lead.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   H1 HTML.
 * @param string $lead    Lead.
 * @return string
 */
function pumppress_sites_quill_page_header( $eyebrow, $title, $lead ) {
	$inner = pumppress_sites_join(
		array(
			pumppress_sites_quill_eyebrow( $eyebrow ),
			pumppress_sites_quill_h( $title, 1 ),
			pumppress_sites_lead( $lead ),
		)
	);

	return pumppress_sites_quill_group(
		pumppress_sites_quill_group( $inner, array( 'align' => 'wide' ) ),
		array(
			'align'  => 'full',
			'bg'     => 'parchment-dark',
			'color'  => 'contrast',
			'border' => array( 'bottom' => array( '1px', 'solid', 'hair' ) ),
			'margin' => '0',
			'pad'    => array(
				'top'    => 'var:preset|spacing|60',
				'bottom' => 'var:preset|spacing|60',
			),
			'layout' => '{"type":"constrained"}',
		)
	);
}

/**
 * Wine closing band with a heading, a line and buttons.
 *
 * @param string   $title   Heading.
 * @param string   $text    Line under the heading.
 * @param string[] $buttons Button markup.
 * @return string
 */
function pumppress_sites_quill_band( $title, $text, array $buttons ) {
	$left = pumppress_sites_quill_group(
		pumppress_sites_join(
			array(
				pumppress_sites_heading( $title ),
				pumppress_sites_paragraph( pumppress_sites_text( $text ), 'on-accent-soft', '' ),
			)
		),
		array( 'gap' => 'var:preset|spacing|20' )
	);

	$inner = pumppress_sites_quill_group(
		$left . "\n\n" . pumppress_sites_buttons( $buttons, '0' ),
		array(
			'align'  => 'wide',
			'gap'    => 'var:preset|spacing|50',
			'layout' => '{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}',
		)
	);

	return pumppress_sites_quill_group(
		$inner,
		array(
			'align'  => 'full',
			'bg'     => 'accent',
			'color'  => 'white',
			'margin' => '0',
			'pad'    => array(
				'top'    => 'var:preset|spacing|60',
				'bottom' => 'var:preset|spacing|60',
			),
			'layout' => '{"type":"constrained"}',
		)
	);
}

/**
 * The six services.
 *
 * @return array<int, array<string, mixed>>
 */
function pumppress_sites_quill_services() {
	return array(
		array(
			'slug'     => 'conveyancing',
			'title'    => __( 'Buying or selling a home', 'pumpmedya-sites' ),
			'question' => __( 'I am moving house', 'pumpmedya-sites' ),
			'blurb'    => __( 'Fixed fee residential conveyancing, quoted in full before you instruct us. Freehold, leasehold, new build, shared ownership and transfers of equity.', 'pumpmedya-sites' ),
			'from'     => __( 'from £795', 'pumpmedya-sites' ),
			'basis'    => __( 'fixed fee plus VAT and disbursements', 'pumpmedya-sites' ),
			'points'   => array(
				__( 'Your file is handled by one conveyancer, named on your quote', 'pumpmedya-sites' ),
				__( 'Weekly update every Thursday, by email or phone, your choice', 'pumpmedya-sites' ),
				__( 'No completion, no legal fee on a purchase that falls through', 'pumpmedya-sites' ),
			),
			'steps'    => array(
				array( __( 'Day 1', 'pumpmedya-sites' ), __( 'Quote and file opened', 'pumpmedya-sites' ), __( 'You get a written quote with every disbursement listed. Once you accept, we open the file the same day and send your ID checks.', 'pumpmedya-sites' ) ),
				array( __( 'Week 1 to 3', 'pumpmedya-sites' ), __( 'Contract pack and searches', 'pumpmedya-sites' ), __( 'Searches ordered within 48 hours of your payment on account. On a sale, the contract pack goes out within five working days.', 'pumpmedya-sites' ) ),
				array( __( 'Week 3 to 8', 'pumpmedya-sites' ), __( 'Enquiries and report', 'pumpmedya-sites' ), __( 'We raise enquiries, chase the other side twice a week, and send you a plain English report on title before anything is signed.', 'pumpmedya-sites' ) ),
				array( __( 'Exchange', 'pumpmedya-sites' ), __( 'Dates agreed in writing', 'pumpmedya-sites' ), __( 'Completion date agreed by the whole chain before contracts are exchanged. Deposit sent, no date moves after this point.', 'pumpmedya-sites' ) ),
				array( __( 'Completion', 'pumpmedya-sites' ), __( 'Keys and registration', 'pumpmedya-sites' ), __( 'Funds sent first thing, keys released by lunchtime in most cases. Stamp duty filed within 14 days, Land Registry application within four weeks.', 'pumpmedya-sites' ) ),
			),
		),
		array(
			'slug'     => 'family',
			'title'    => __( 'Divorce and finances', 'pumpmedya-sites' ),
			'question' => __( 'My relationship has ended', 'pumpmedya-sites' ),
			'blurb'    => __( 'Divorce, separation, financial settlements and consent orders. Resolution members, so we work to settle rather than to escalate.', 'pumpmedya-sites' ),
			'from'     => __( 'from £1,200', 'pumpmedya-sites' ),
			'basis'    => __( 'fixed fee for an uncontested divorce, or £245 per hour plus VAT', 'pumpmedya-sites' ),
			'points'   => array(
				__( 'First meeting is 45 minutes for £75, offset against your fee if you instruct us', 'pumpmedya-sites' ),
				__( 'Mediation first wherever it is safe and sensible', 'pumpmedya-sites' ),
				__( 'Court fee of £612 and any expert costs are quoted separately', 'pumpmedya-sites' ),
			),
			'steps'    => array(
				array( __( 'Meeting 1', 'pumpmedya-sites' ), __( 'Where you stand', 'pumpmedya-sites' ), __( 'We take the facts, explain the options and give you a written estimate of cost and timescale before you commit to anything.', 'pumpmedya-sites' ) ),
				array( __( 'Weeks 1 to 4', 'pumpmedya-sites' ), __( 'Application and disclosure', 'pumpmedya-sites' ), __( 'The divorce application is filed online. In parallel we exchange financial disclosure on Form E so the money conversation starts on real numbers.', 'pumpmedya-sites' ) ),
				array( __( 'Months 2 to 5', 'pumpmedya-sites' ), __( 'Negotiation or mediation', 'pumpmedya-sites' ), __( 'Most of our cases settle here. You approve every offer before it leaves this office, and you see the other side\'s reply the day it arrives.', 'pumpmedya-sites' ) ),
				array( __( 'Month 6', 'pumpmedya-sites' ), __( 'Consent order', 'pumpmedya-sites' ), __( 'A judge approves the financial agreement so it is binding and the claims are closed. Conditional order to final order takes a further six weeks and a day.', 'pumpmedya-sites' ) ),
			),
		),
		array(
			'slug'     => 'children',
			'title'    => __( 'Arrangements for children', 'pumpmedya-sites' ),
			'question' => __( 'We disagree about the children', 'pumpmedya-sites' ),
			'blurb'    => __( 'Child arrangements, schooling and relocation disputes. We keep the temperature down and the child at the centre of the file.', 'pumpmedya-sites' ),
			'from'     => __( 'from £850', 'pumpmedya-sites' ),
			'basis'    => __( 'fixed fee for a mediated agreement, or £245 per hour plus VAT', 'pumpmedya-sites' ),
			'points'   => array(
				__( 'MIAM appointment arranged within ten days', 'pumpmedya-sites' ),
				__( 'A written parenting plan you can both actually follow', 'pumpmedya-sites' ),
				__( 'Urgent applications the same week where a child is at risk', 'pumpmedya-sites' ),
			),
			'steps'    => array(
				array( __( 'Week 1', 'pumpmedya-sites' ), __( 'Advice and safeguarding', 'pumpmedya-sites' ), __( 'We check first whether mediation is safe and appropriate. If it is not, we say so and go straight to an application.', 'pumpmedya-sites' ) ),
				array( __( 'Weeks 2 to 6', 'pumpmedya-sites' ), __( 'Mediation or negotiation', 'pumpmedya-sites' ), __( 'Sessions with an accredited mediator, with us advising you between sessions so you are never negotiating blind.', 'pumpmedya-sites' ) ),
				array( __( 'If needed', 'pumpmedya-sites' ), __( 'Court application', 'pumpmedya-sites' ), __( 'C100 application, then a first hearing usually six to eight weeks later. Cafcass speak to both parents before that hearing.', 'pumpmedya-sites' ) ),
				array( __( 'Outcome', 'pumpmedya-sites' ), __( 'Order or agreement', 'pumpmedya-sites' ), __( 'Either a child arrangements order or a signed parenting plan, plus a review date so small problems do not become new cases.', 'pumpmedya-sites' ) ),
			),
		),
		array(
			'slug'     => 'wills',
			'title'    => __( 'Wills, probate and power of attorney', 'pumpmedya-sites' ),
			'question' => __( 'I need to plan ahead, or deal with an estate', 'pumpmedya-sites' ),
			'blurb'    => __( 'Wills, lasting powers of attorney, trusts and full estate administration. Home visits across Norfolk at no extra charge.', 'pumpmedya-sites' ),
			'from'     => __( 'from £180', 'pumpmedya-sites' ),
			'basis'    => __( 'single will £180, mirror wills £280, LPA £400 for a pair, all plus VAT', 'pumpmedya-sites' ),
			'points'   => array(
				__( 'Estate administration quoted as a fixed fee, not a percentage of the estate', 'pumpmedya-sites' ),
				__( 'Home and care home visits within 20 miles of Norwich are free', 'pumpmedya-sites' ),
				__( 'Wills stored in our strongroom at no charge, with a copy for you', 'pumpmedya-sites' ),
			),
			'steps'    => array(
				array( __( 'Meeting 1', 'pumpmedya-sites' ), __( 'What you own and who it goes to', 'pumpmedya-sites' ), __( 'One hour, at our office or your kitchen table. We ask about property, pensions, business interests and anyone who might make a claim.', 'pumpmedya-sites' ) ),
				array( __( 'Within 10 days', 'pumpmedya-sites' ), __( 'Draft to you', 'pumpmedya-sites' ), __( 'A draft in plain English with a note explaining each clause. Two rounds of changes are included in the fee.', 'pumpmedya-sites' ) ),
				array( __( 'Signing', 'pumpmedya-sites' ), __( 'Witnessed properly', 'pumpmedya-sites' ), __( 'Signed at the office with two independent witnesses, or at your home. This is where most home made wills fail.', 'pumpmedya-sites' ) ),
				array( __( 'Probate', 'pumpmedya-sites' ), __( 'Estate administration', 'pumpmedya-sites' ), __( 'For an estate we obtain the grant, deal with HMRC, collect the assets and account to the beneficiaries. Typical timescale is six to nine months.', 'pumpmedya-sites' ) ),
			),
		),
		array(
			'slug'     => 'employment',
			'title'    => __( 'Employment problems', 'pumpmedya-sites' ),
			'question' => __( 'Something has gone wrong at work', 'pumpmedya-sites' ),
			'blurb'    => __( 'Settlement agreements, unfair dismissal, discrimination and grievances. We act for employees and for small employers, never for both in the same matter.', 'pumpmedya-sites' ),
			'from'     => __( 'from £350', 'pumpmedya-sites' ),
			'basis'    => __( 'settlement agreement advice, usually paid by your employer', 'pumpmedya-sites' ),
			'points'   => array(
				__( 'Settlement agreement reviewed and signed off within two working days', 'pumpmedya-sites' ),
				__( 'Tribunal deadline is three months less one day, so call early', 'pumpmedya-sites' ),
				__( 'Fixed fee for the ACAS early conciliation stage', 'pumpmedya-sites' ),
			),
			'steps'    => array(
				array( __( 'Day 1', 'pumpmedya-sites' ), __( 'Read the paperwork', 'pumpmedya-sites' ), __( 'Send us the agreement, contract and any correspondence. We tell you the same day whether the offer is fair and what is missing.', 'pumpmedya-sites' ) ),
				array( __( 'Days 2 to 3', 'pumpmedya-sites' ), __( 'Advice and signature', 'pumpmedya-sites' ), __( 'A short call, then we sign the adviser certificate. Most employers pay our fee directly, so it costs you nothing.', 'pumpmedya-sites' ) ),
				array( __( 'If you dispute it', 'pumpmedya-sites' ), __( 'ACAS early conciliation', 'pumpmedya-sites' ), __( 'A compulsory step before any tribunal claim. It lasts up to six weeks and settles a good share of cases without a hearing.', 'pumpmedya-sites' ) ),
				array( __( 'Tribunal', 'pumpmedya-sites' ), __( 'Claim and hearing', 'pumpmedya-sites' ), __( 'ET1 filed inside the deadline, then a preliminary hearing. We give you a written costs estimate for each stage before it starts.', 'pumpmedya-sites' ) ),
			),
		),
		array(
			'slug'     => 'disputes',
			'title'    => __( 'Disputes and debts', 'pumpmedya-sites' ),
			'question' => __( 'I am in a dispute with someone', 'pumpmedya-sites' ),
			'blurb'    => __( 'Contract disputes, unpaid invoices, boundaries, landlord and tenant, professional negligence. We start with the letter that settles it.', 'pumpmedya-sites' ),
			'from'     => __( 'from £150', 'pumpmedya-sites' ),
			'basis'    => __( 'fixed fee first review, then £245 per hour plus VAT', 'pumpmedya-sites' ),
			'points'   => array(
				__( 'A one hour review with a written view on merits and cost before you spend a penny more', 'pumpmedya-sites' ),
				__( 'Letters before action drafted to the Practice Direction so they carry weight', 'pumpmedya-sites' ),
				__( 'We will tell you when a claim is not worth bringing', 'pumpmedya-sites' ),
			),
			'steps'    => array(
				array( __( 'Week 1', 'pumpmedya-sites' ), __( 'Merits review', 'pumpmedya-sites' ), __( 'You send the file, we give you a written view: what you can prove, what it is likely to be worth, and what it will cost to find out.', 'pumpmedya-sites' ) ),
				array( __( 'Week 2', 'pumpmedya-sites' ), __( 'Letter before action', 'pumpmedya-sites' ), __( 'A compliant letter with a deadline. Around half of our debt and contract matters are paid or settled at this stage.', 'pumpmedya-sites' ) ),
				array( __( 'Weeks 4 to 12', 'pumpmedya-sites' ), __( 'Negotiation or mediation', 'pumpmedya-sites' ), __( 'Without prejudice offers, then mediation if the sums justify it. Courts expect you to have tried, and they penalise parties who refuse.', 'pumpmedya-sites' ) ),
				array( __( 'Claim', 'pumpmedya-sites' ), __( 'Issue and directions', 'pumpmedya-sites' ), __( 'If it has to be issued, we set a budget with you first. Small claims under £10,000 rarely justify solicitors on both sides and we will say so.', 'pumpmedya-sites' ) ),
			),
		),
	);
}

/**
 * The four client care promises.
 *
 * @return array<int, array{0: string, 1: string}>
 */
function pumppress_sites_quill_promises() {
	return array(
		array( __( 'A price before the work', 'pumpmedya-sites' ), __( 'Every matter starts with a written quote or an hourly estimate with a cap. If the job changes, we tell you before the cost does.', 'pumpmedya-sites' ) ),
		array( __( 'A named solicitor', 'pumpmedya-sites' ), __( 'You get a person, a direct dial and an email address. Not a case reference and a general enquiries inbox.', 'pumpmedya-sites' ) ),
		array( __( 'Plain English, in writing', 'pumpmedya-sites' ), __( 'Advice you can act on without a dictionary, confirmed in a letter you can read twice and show to your family.', 'pumpmedya-sites' ) ),
		array( __( 'A reply within one working day', 'pumpmedya-sites' ), __( 'Every call and email is answered within one working day, even if the answer is that we need longer to look at it.', 'pumpmedya-sites' ) ),
	);
}

/**
 * The people of the firm.
 *
 * @return array<int, array{0: string, 1: string, 2: string, 3: string, 4: int, 5: string}>
 */
function pumppress_sites_quill_people() {
	return array(
		array( 'team-rebecca.svg', __( 'Rebecca Marsh', 'pumpmedya-sites' ), __( 'Managing partner, property', 'pumpmedya-sites' ), __( 'SRA 214887', 'pumpmedya-sites' ), 2004, __( 'Runs the conveyancing department and still handles her own files. Rebecca introduced the Thursday update after too many clients told her the worst part of moving was the silence.', 'pumpmedya-sites' ) ),
		array( 'team-idris.svg', __( 'Idris Bell', 'pumpmedya-sites' ), __( 'Partner, family law', 'pumpmedya-sites' ), __( 'SRA 309154', 'pumpmedya-sites' ), 1999, __( 'Resolution member and accredited mediator. Idris has appeared in the Norwich family court for twenty five years and settles far more cases than he argues.', 'pumpmedya-sites' ) ),
		array( 'team-hannah.svg', __( 'Hannah Whitlock', 'pumpmedya-sites' ), __( 'Solicitor, wills and probate', 'pumpmedya-sites' ), __( 'SRA 641220', 'pumpmedya-sites' ), 2013, __( 'Does most of her first meetings at kitchen tables across Norfolk. Hannah writes the plain English clause notes that go out with every draft will.', 'pumpmedya-sites' ) ),
		array( 'team-tom.svg', __( 'Tom Ashgar', 'pumpmedya-sites' ), __( 'Associate, employment and disputes', 'pumpmedya-sites' ), __( 'SRA 728903', 'pumpmedya-sites' ), 2016, __( 'Acts for employees on settlement agreements and for small employers on getting the process right the first time. Turns most agreements around in two days.', 'pumpmedya-sites' ) ),
		array( 'team-priya.svg', __( 'Priya Raval', 'pumpmedya-sites' ), __( 'Licensed conveyancer', 'pumpmedya-sites' ), __( 'CLC 41882', 'pumpmedya-sites' ), 2018, __( 'Handles new build and shared ownership purchases, where the developer deadline is the whole game. Priya has never missed a reservation expiry.', 'pumpmedya-sites' ) ),
		array( 'team-george.svg', __( 'George Utting', 'pumpmedya-sites' ), __( 'Practice manager', 'pumpmedya-sites' ), __( 'Not a solicitor', 'pumpmedya-sites' ), 2011, __( 'Runs the office, the client account and the complaints file. If a matter goes quiet, George is the one who notices.', 'pumpmedya-sites' ) ),
	);
}

/**
 * The accreditations.
 *
 * @return string[]
 */
function pumppress_sites_quill_accreditations() {
	return array(
		__( 'Law Society Conveyancing Quality Scheme', 'pumpmedya-sites' ),
		__( 'Lexcel accredited', 'pumpmedya-sites' ),
		__( 'Resolution member', 'pumpmedya-sites' ),
		__( 'Legal Aid for family mediation', 'pumpmedya-sites' ),
	);
}

/**
 * Row of boxed labels.
 *
 * @param string[] $labels Labels.
 * @return string
 */
function pumppress_sites_quill_accred_row( array $labels ) {
	$boxes = array();
	foreach ( $labels as $label ) {
		$boxes[] = pumppress_sites_quill_group(
			pumppress_sites_quill_p( pumppress_sites_text( $label ), array( 'color' => 'muted', 'px' => '13px', 'ls' => '0.06em' ) ),
			array(
				'bg'     => 'surface',
				'border' => array( 'all' => array( '1px', 'solid', 'hair' ) ),
				'pad'    => array(
					'top'    => '9px',
					'right'  => '14px',
					'bottom' => '9px',
					'left'   => '14px',
				),
			)
		);
	}

	return pumppress_sites_quill_group(
		implode( "\n\n", $boxes ),
		array(
			'margin' => 'var:preset|spacing|50',
			'gap'    => '10px',
			'layout' => '{"type":"flex","flexWrap":"wrap"}',
		)
	);
}

/**
 * Client reviews.
 *
 * @return array<int, array{0: string, 1: string, 2: string}>
 */
function pumppress_sites_quill_reviews() {
	return array(
		array( __( 'The Thursday update meant I never had to chase anyone. Our chain had five parties in it and Marsh & Bell were the only firm anybody could get hold of.', 'pumpmedya-sites' ), __( 'A. Rowntree', 'pumpmedya-sites' ), __( 'Sale and purchase, Eaton', 'pumpmedya-sites' ) ),
		array( __( 'Idris told me at the first meeting what the likely outcome was and what it would cost. Both turned out to be right, which I did not expect.', 'pumpmedya-sites' ), __( 'M. Fenn', 'pumpmedya-sites' ), __( 'Divorce and consent order', 'pumpmedya-sites' ) ),
		array( __( 'A fixed fee rather than a slice of my mother\'s estate. Hannah explained every letter from HMRC before I had to ask.', 'pumpmedya-sites' ), __( 'J. Alderton', 'pumpmedya-sites' ), __( 'Probate, Wymondham', 'pumpmedya-sites' ) ),
	);
}

/**
 * Pull quotes: three reviews with a hairline on the left.
 *
 * @return string
 */
function pumppress_sites_quill_quotes() {
	$out = array();
	foreach ( pumppress_sites_quill_reviews() as $review ) {
		$out[] = pumppress_sites_quill_group(
			pumppress_sites_join(
				array(
					pumppress_sites_quill_p( '“', array( 'color' => 'gold', 'px' => '56px', 'lh' => '0.6', 'display' => true ) ),
					pumppress_sites_quill_p( pumppress_sites_text( $review[0] ), array( 'px' => '20px', 'lh' => '1.45', 'display' => true ) ),
					pumppress_sites_quill_p( pumppress_sites_text( $review[1] . ' · ' . $review[2] ), array( 'color' => 'subtle', 'px' => '13px', 'ls' => '0.12em', 'upper' => true ) ),
				)
			),
			array(
				'border' => array( 'left' => array( '1px', 'solid', 'hair' ) ),
				'pad'    => array( 'left' => '24px' ),
				'gap'    => '12px',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '16rem', '50', '28px' );
}

/**
 * Details block (accordion item).
 *
 * @param string $summary Summary text.
 * @param string $inner   Inner blocks.
 * @param bool   $open    Open by default.
 * @param string $class   Extra class.
 * @return string
 */
function pumppress_sites_quill_details( $summary, $inner, $open = false, $class = '' ) {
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
 * Steps of one service as a row of columns with a rule above each.
 *
 * @param array $steps Steps: when, title, body.
 * @return string
 */
function pumppress_sites_quill_timeline( array $steps ) {
	$out = array();
	foreach ( $steps as $step ) {
		$out[] = pumppress_sites_quill_group(
			pumppress_sites_join(
				array(
					pumppress_sites_quill_p( pumppress_sites_text( $step[0] ), array( 'color' => 'gold', 'px' => '12px', 'ls' => '0.16em', 'upper' => true ) ),
					pumppress_sites_quill_h( pumppress_sites_text( $step[1] ), 3, array( 'px' => '20px' ) ),
					pumppress_sites_paragraph( pumppress_sites_text( $step[2] ) ),
				)
			),
			array(
				'border' => array( 'top' => array( '1px', 'solid', 'hair' ) ),
				'pad'    => array( 'top' => '22px' ),
				'gap'    => '8px',
			)
		);
	}

	// One column per step (at most 5): a four-step service leaves no empty cell.
	return pumppress_sites_grid( implode( "\n\n", $out ), min( 5, count( $out ) ), '12rem', '40', 'var:preset|spacing|40' );
}

/**
 * What happens next: one accordion item per service, the first one open.
 *
 * @return string
 */
function pumppress_sites_quill_next_steps() {
	$out = array();
	foreach ( pumppress_sites_quill_services() as $index => $service ) {
		$out[] = pumppress_sites_quill_details( $service['title'], pumppress_sites_quill_timeline( $service['steps'] ), 0 === $index, 'quill-next' );
	}

	return pumppress_sites_quill_group(
		implode( "\n\n", $out ),
		array(
			'margin' => 'var:preset|spacing|50',
			'gap'    => '0',
		)
	);
}

/**
 * Row with a narrow label column and a wide value column, ruled underneath.
 *
 * @param string $label_html Label block markup.
 * @param string $value_html Value block markup.
 * @param string $width      Label column width.
 * @return string
 */
function pumppress_sites_quill_row( $label_html, $value_html, $width = '120px' ) {
	$columns = '<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"2px","left":"16px"}}}} -->' . "\n"
		. '<div class="wp-block-columns"><!-- wp:column {"width":"' . $width . '"} -->' . "\n"
		. '<div class="wp-block-column" style="flex-basis:' . $width . '">' . $label_html . "</div>\n<!-- /wp:column -->\n\n"
		. "<!-- wp:column -->\n"
		. '<div class="wp-block-column">' . $value_html . "</div>\n<!-- /wp:column --></div>\n<!-- /wp:columns -->";

	return pumppress_sites_quill_group(
		$columns,
		array(
			'border' => array( 'bottom' => array( '1px', 'solid', 'line' ) ),
			'pad'    => array(
				'top'    => '12px',
				'bottom' => '12px',
			),
		)
	);
}

/**
 * A short list of ruled rows: a gold label and a bold line with a sentence.
 *
 * @param array $items Items: label, bold line, sentence.
 * @return string
 */
function pumppress_sites_quill_mini( array $items ) {
	$out = array();
	foreach ( $items as $item ) {
		$out[] = pumppress_sites_quill_row(
			pumppress_sites_quill_p( pumppress_sites_text( $item[0] ), array( 'color' => 'gold', 'px' => '12px', 'ls' => '0.14em', 'upper' => true ) ),
			pumppress_sites_quill_group(
				pumppress_sites_quill_p( pumppress_sites_text( $item[1] ), array( 'weight' => '600', 'size' => 'small' ) )
				. "\n\n" . pumppress_sites_paragraph( pumppress_sites_text( $item[2] ) ),
				array( 'gap' => '2px' )
			)
		);
	}

	return pumppress_sites_quill_group(
		implode( "\n\n", $out ),
		array(
			'border' => array( 'top' => array( '1px', 'solid', 'line' ) ),
			'margin' => '20px',
		)
	);
}

/**
 * Core table in the Quill style.
 *
 * @param array      $rows  Rows: label, value, optional true for a bold total row.
 * @param array|null $head  Header labels or null.
 * @return string
 */
function pumppress_sites_quill_table( array $rows, $head = null ) {
	$thead = '';
	if ( $head ) {
		$thead = '<thead><tr><th scope="col">' . pumppress_sites_text( $head[0] ) . '</th><th class="has-text-align-right" data-align="right" scope="col">' . pumppress_sites_text( $head[1] ) . '</th></tr></thead>';
	}

	$body = '';
	foreach ( $rows as $row ) {
		$total = ! empty( $row[2] );
		$label = pumppress_sites_text( $row[0] );
		$value = pumppress_sites_text( $row[1] );
		if ( $total ) {
			$label = '<strong>' . $label . '</strong>';
			$value = '<strong>' . $value . '</strong>';
		}
		$body .= '<tr><th scope="row">' . $label . '</th><td class="has-text-align-right" data-align="right">' . $value . '</td></tr>';
	}

	return '<!-- wp:table {"hasFixedLayout":false,"className":"quill-table"} -->' . "\n"
		. '<figure class="wp-block-table quill-table"><table>' . $thead . '<tbody>' . $body . '</tbody></table></figure>' . "\n<!-- /wp:table -->";
}

/**
 * The fixed fee conveyancing quote. The live Next.js site works the figures
 * out in the browser; here it is a worked example (buying a freehold home for
 * £325,000, not a first time buyer) next to the published fee scale.
 *
 * @return string
 */
function pumppress_sites_quill_fee_card() {
	$head = pumppress_sites_quill_group(
		pumppress_sites_join(
			array(
				pumppress_sites_quill_p( pumppress_sites_text( __( 'Fixed fee quote', 'pumpmedya-sites' ) ), array( 'color' => 'on-accent-soft', 'px' => '12px', 'ls' => '0.2em', 'upper' => true ) ),
				pumppress_sites_quill_p( pumppress_sites_text( __( '£7,804', 'pumpmedya-sites' ) ), array( 'px' => '52px', 'lh' => '1.1', 'display' => true ) ),
				pumppress_sites_quill_p( pumppress_sites_text( __( 'including stamp duty and everything we pay on your behalf', 'pumpmedya-sites' ) ), array( 'color' => 'on-accent-soft', 'px' => '13px' ) ),
			)
		),
		array(
			'bg'    => 'accent',
			'color' => 'white',
			'pad'   => array(
				'top'    => '22px',
				'right'  => '26px',
				'bottom' => '22px',
				'left'   => '26px',
			),
			'gap'   => '4px',
		)
	);

	$example = pumppress_sites_quill_table(
		array(
			array( __( 'Legal fee', 'pumpmedya-sites' ), __( '£895', 'pumpmedya-sites' ) ),
			array( __( 'VAT at 20%', 'pumpmedya-sites' ), __( '£179', 'pumpmedya-sites' ) ),
			array( __( 'Identity checks, two people', 'pumpmedya-sites' ), __( '£24', 'pumpmedya-sites' ) ),
			array( __( 'Bank transfer fee', 'pumpmedya-sites' ), __( '£36', 'pumpmedya-sites' ) ),
			array( __( 'Local, water and environmental searches', 'pumpmedya-sites' ), __( '£320', 'pumpmedya-sites' ) ),
			array( __( 'Land Registry fee', 'pumpmedya-sites' ), __( '£100', 'pumpmedya-sites' ) ),
			array( __( 'Stamp duty land tax', 'pumpmedya-sites' ), __( '£6,250', 'pumpmedya-sites' ) ),
			array( __( 'Total to complete', 'pumpmedya-sites' ), __( '£7,804', 'pumpmedya-sites' ), true ),
		)
	);

	$scale = pumppress_sites_quill_table(
		array(
			array( __( 'Up to £200,000', 'pumpmedya-sites' ), __( '£795', 'pumpmedya-sites' ) ),
			array( __( 'Up to £350,000', 'pumpmedya-sites' ), __( '£895', 'pumpmedya-sites' ) ),
			array( __( 'Up to £500,000', 'pumpmedya-sites' ), __( '£1,050', 'pumpmedya-sites' ) ),
			array( __( 'Up to £750,000', 'pumpmedya-sites' ), __( '£1,295', 'pumpmedya-sites' ) ),
			array( __( 'Up to £1,000,000', 'pumpmedya-sites' ), __( '£1,550', 'pumpmedya-sites' ) ),
			array( __( 'Over £1,000,000', 'pumpmedya-sites' ), __( '£1,950', 'pumpmedya-sites' ) ),
		),
		array( __( 'Property price', 'pumpmedya-sites' ), __( 'Legal fee', 'pumpmedya-sites' ) )
	);

	$label = array(
		'color' => 'subtle',
		'px'    => '12px',
		'ls'    => '0.16em',
		'upper' => true,
	);

	$body = pumppress_sites_quill_group(
		pumppress_sites_join(
			array(
				pumppress_sites_quill_p( pumppress_sites_text( __( 'Example: buying a freehold home for £325,000, not a first time buyer', 'pumpmedya-sites' ) ), $label ),
				$example,
				pumppress_sites_quill_p( pumppress_sites_text( __( 'Our published fee scale', 'pumpmedya-sites' ) ), $label ),
				$scale,
				pumppress_sites_quill_p( pumppress_sites_text( __( 'Leasehold adds £300 and a new build adds £250 to the legal fee. Selling and buying together is priced at 1.75 times the fee.', 'pumpmedya-sites' ) ), array( 'color' => 'muted', 'size' => 'small' ) ),
				pumppress_sites_quill_p( pumppress_sites_text( __( 'Worked out from our published scale. Stamp duty is the England and Northern Ireland residential rate and assumes this is not an additional property. Your written quote confirms every figure before you instruct us.', 'pumpmedya-sites' ) ), array( 'color' => 'subtle', 'px' => '13px', 'lh' => '1.55' ) ),
			)
		),
		array(
			'pad' => array(
				'top'    => '24px',
				'right'  => '26px',
				'bottom' => '26px',
				'left'   => '26px',
			),
			'gap' => '18px',
		)
	);

	return pumppress_sites_quill_group(
		$head . "\n\n" . $body,
		array(
			'bg'     => 'surface',
			'border' => array( 'all' => array( '1px', 'solid', 'hair' ) ),
			'gap'    => '0',
		)
	);
}

/**
 * The frequently asked questions as an accordion, the first one open.
 *
 * @return string
 */
function pumppress_sites_quill_faqs() {
	$faqs = array(
		array( __( 'Do you charge for the first conversation?', 'pumpmedya-sites' ), __( 'Not for a general enquiry. We will tell you on the phone whether we can help, roughly what it costs and how long it takes. Family matters have a fixed £75 first meeting of 45 minutes, offset against your fee if you go ahead.', 'pumpmedya-sites' ) ),
		array( __( 'What does "plus VAT and disbursements" mean?', 'pumpmedya-sites' ), __( 'Our fee is what we charge for the work. VAT is 20 per cent on top. Disbursements are the payments we make for you, such as searches, court fees and Land Registry fees. Every one is listed on your quote with the amount.', 'pumpmedya-sites' ) ),
		array( __( 'How quickly can you act?', 'pumpmedya-sites' ), __( 'We open new files the same working day. Conveyancing quotes go out within two hours in office time. Employment settlement agreements are usually signed off within two working days.', 'pumpmedya-sites' ) ),
		array( __( 'Can you visit me at home?', 'pumpmedya-sites' ), __( 'Yes, for wills, powers of attorney and probate. Home and care home visits within 20 miles of Norwich are included in the fee. Further afield we charge 45p per mile.', 'pumpmedya-sites' ) ),
		array( __( 'Is legal aid available?', 'pumpmedya-sites' ), __( 'Legal aid for most family cases ended in 2013. It is still available for family mediation, and for cases involving domestic abuse or child protection where you meet the evidence and means tests. We will check for you before you pay us anything.', 'pumpmedya-sites' ) ),
		array( __( 'What if I am unhappy with the service?', 'pumpmedya-sites' ), __( 'Tell George Utting, our practice manager, in writing. We respond within eight weeks. If you are still unhappy you can take the complaint to the Legal Ombudsman, and our client care letter tells you exactly how.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $faqs as $index => $faq ) {
		$out[] = pumppress_sites_quill_details( $faq[0], pumppress_sites_paragraph( pumppress_sites_text( $faq[1] ), 'muted', '' ), 0 === $index, 'quill-faq' );
	}

	return pumppress_sites_quill_group(
		implode( "\n\n", $out ),
		array(
			'margin' => 'var:preset|spacing|50',
			'gap'    => '0',
		)
	);
}

/**
 * A person card: initials card, name, role, regulator line and bio.
 *
 * @param array  $person    Person from pumppress_sites_quill_people().
 * @param string $since_fmt sprintf format for the regulator line.
 * @return string
 */
function pumppress_sites_quill_person( array $person, $since_fmt ) {
	return pumppress_sites_quill_group(
		pumppress_sites_join(
			array(
				pumppress_sites_quill_image( $person[0], $person[1], '4/5' ),
				pumppress_sites_quill_h( pumppress_sites_text( $person[1] ), 3 ),
				pumppress_sites_quill_p( pumppress_sites_text( $person[2] ), array( 'color' => 'accent', 'size' => 'small' ) ),
				pumppress_sites_quill_p( pumppress_sites_text( sprintf( $since_fmt, $person[3], $person[4] ) ), array( 'color' => 'subtle', 'px' => '12px', 'ls' => '0.14em', 'upper' => true ) ),
				pumppress_sites_paragraph( pumppress_sites_text( $person[5] ) ),
			)
		),
		array( 'gap' => 'var:preset|spacing|20' )
	);
}

/**
 * Framed picture with a caption.
 *
 * @param string $file    Image file.
 * @param string $alt     Alt text.
 * @param string $caption Caption.
 * @return string
 */
function pumppress_sites_quill_figure( $file, $alt, $caption ) {
	return pumppress_sites_quill_group(
		pumppress_sites_join(
			array(
				pumppress_sites_quill_image( $file, $alt, '4/3' ),
				pumppress_sites_quill_p( pumppress_sites_text( $caption ), array( 'color' => 'subtle', 'px' => '13px' ) ),
			)
		),
		array(
			'bg'     => 'surface',
			'border' => array( 'all' => array( '1px', 'solid', 'hair' ) ),
			'pad'    => array(
				'top'    => '12px',
				'right'  => '12px',
				'bottom' => '12px',
				'left'   => '12px',
			),
			'gap'    => '12px',
		)
	);
}
