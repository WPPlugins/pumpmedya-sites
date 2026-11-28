<?php
/**
 * Arden & Rowe: content and site specific sections used by the Arden & Rowe patterns.
 *
 * Generic pieces (headings, buttons, grids, images) come from the shared
 * library in includes/blocks.php; this file holds only the Arden & Rowe
 * content, its colour choices and the few builders the shared library does
 * not have. Everything returns block markup in the form the block editor
 * saves, so a page opened and saved in the editor without changes keeps the
 * same content. Text is translatable and escaped here; the patterns print the
 * result.
 *
 * Arden & Rowe is a fictional business. Every name, fee and figure is
 * invented for the demo.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

if ( function_exists( 'pumppress_sites_ledger_fee_ledger' ) ) {
	return;
}

/**
 * Phone number shown on the site.
 *
 * @return string
 */
function pumppress_sites_ledger_phone() {
	return '0161 850 2277';
}

/**
 * Phone link.
 *
 * @return string
 */
function pumppress_sites_ledger_phone_href() {
	return 'tel:+441618502277';
}

/**
 * Email address shown on the site.
 *
 * @return string
 */
function pumppress_sites_ledger_email() {
	return 'enquiries@ardenrowe.example';
}

/**
 * URL of an imported Arden & Rowe page.
 *
 * @param string $page Page slug from site.json.
 * @return string
 */
function pumppress_sites_ledger_url( $page ) {
	return pumppress_sites_page_url( 'ledger', $page );
}

/**
 * Years in business (founded 2011).
 *
 * @return string
 */
function pumppress_sites_ledger_years() {
	return (string) ( (int) gmdate( 'Y' ) - 2011 );
}

/**
 * Credentials listed on the about page.
 *
 * @return string[]
 */
function pumppress_sites_ledger_badges() {
	return array(
		__( 'ICAEW chartered', 'pumpmedya-sites' ),
		__( 'Xero Platinum partner', 'pumpmedya-sites' ),
		__( 'ACCA practising certificate', 'pumpmedya-sites' ),
		__( 'Professional indemnity £2m', 'pumpmedya-sites' ),
	);
}

/**
 * Turns a CSS length or a spacing preset reference into the CSS value the
 * editor writes into the style attribute.
 *
 * @param string $value Value, for example 'var:preset|spacing|70' or '26px'.
 * @return string
 */
function pumppress_sites_ledger_css( $value ) {
	if ( 0 === strpos( $value, 'var:preset|' ) ) {
		return 'var(--wp--preset--' . str_replace( '|', '--', substr( $value, 11 ) ) . ')';
	}
	return $value;
}

/**
 * Sentence with one emphasised phrase, for headings.
 *
 * @param string $format Translated sentence with one %s.
 * @param string $em     Translated phrase to put in italics.
 * @return string Escaped HTML.
 */
function pumppress_sites_ledger_em( $format, $em ) {
	return sprintf( pumppress_sites_text( $format ), '<em>' . pumppress_sites_text( $em ) . '</em>' );
}

/**
 * Paragraph with typography choices.
 *
 * @param string $html HTML, already escaped.
 * @param array  $args {
 *     Optional.
 *
 *     @type string $color  Palette slug.
 *     @type string $family Font family slug.
 *     @type string $size   Font size slug.
 *     @type array  $css    Typography declarations: fontSize, fontStyle, fontWeight, letterSpacing, lineHeight, textTransform.
 *     @type string $align  left, center or right.
 *     @type string $class  Extra class name.
 * }
 * @return string
 */
function pumppress_sites_ledger_p( $html, array $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'color'  => '',
			'family' => '',
			'size'   => '',
			'css'    => array(),
			'align'  => '',
			'class'  => '',
		)
	);

	$names = array(
		'fontSize'      => 'font-size',
		'fontStyle'     => 'font-style',
		'fontWeight'    => 'font-weight',
		'letterSpacing' => 'letter-spacing',
		'lineHeight'    => 'line-height',
		'textTransform' => 'text-transform',
	);

	$attrs   = array();
	$classes = array();
	$styles  = array();

	if ( $args['align'] ) {
		$attrs[]   = '"align":"' . $args['align'] . '"';
		$classes[] = 'has-text-align-' . $args['align'];
	}
	if ( $args['class'] ) {
		$attrs[] = '"className":"' . $args['class'] . '"';
	}
	$typography = array();
	foreach ( $names as $key => $css_name ) {
		if ( isset( $args['css'][ $key ] ) ) {
			$typography[] = '"' . $key . '":"' . $args['css'][ $key ] . '"';
			$styles[]     = $css_name . ':' . $args['css'][ $key ];
		}
	}
	if ( $typography ) {
		$attrs[] = '"style":{"typography":{' . implode( ',', $typography ) . '}}';
	}
	if ( $args['color'] ) {
		$attrs[]   = '"textColor":"' . $args['color'] . '"';
		$classes[] = 'has-' . $args['color'] . '-color has-text-color';
	}
	if ( $args['size'] ) {
		$attrs[] = '"fontSize":"' . $args['size'] . '"';
	}
	if ( $args['family'] ) {
		$attrs[]   = '"fontFamily":"' . $args['family'] . '"';
		$classes[] = 'has-' . $args['family'] . '-font-family';
	}
	if ( $args['size'] ) {
		$classes[] = 'has-' . $args['size'] . '-font-size';
	}
	if ( $args['class'] ) {
		$classes[] = $args['class'];
	}

	return '<!-- wp:paragraph' . ( $attrs ? ' {' . implode( ',', $attrs ) . '}' : '' ) . " -->\n"
		. '<p' . ( $classes ? ' class="' . implode( ' ', $classes ) . '"' : '' ) . ( $styles ? ' style="' . implode( ';', $styles ) . '"' : '' ) . '>' . $html . "</p>\n<!-- /wp:paragraph -->";
}

/**
 * Heading with HTML content and an optional pixel size.
 *
 * @param string $html  Heading HTML, already escaped.
 * @param int    $level Level.
 * @param string $size  Font size such as '21px' or ''.
 * @return string
 */
function pumppress_sites_ledger_heading( $html, $level = 2, $size = '' ) {
	$level = (int) $level;
	$attrs = array();
	if ( 2 !== $level ) {
		$attrs[] = '"level":' . $level;
	}
	if ( $size ) {
		$attrs[] = '"style":{"typography":{"fontSize":"' . $size . '"}}';
	}
	return '<!-- wp:heading' . ( $attrs ? ' {' . implode( ',', $attrs ) . '}' : '' ) . " -->\n"
		. "<h{$level} class=\"wp-block-heading\"" . ( $size ? ' style="font-size:' . $size . '"' : '' ) . '>' . $html . "</h{$level}>\n<!-- /wp:heading -->";
}

/**
 * Small monospaced uppercase label above a heading.
 *
 * @param string $text Text.
 * @return string
 */
function pumppress_sites_ledger_eyebrow( $text ) {
	return pumppress_sites_ledger_p(
		pumppress_sites_text( $text ),
		array(
			'color'  => 'accent-deep',
			'family' => 'mono',
			'size'   => 'x-small',
			'css'    => array(
				'letterSpacing' => '0.14em',
				'textTransform' => 'uppercase',
			),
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
function pumppress_sites_ledger_intro( $eyebrow, $title, $lead = '' ) {
	return pumppress_sites_join(
		array(
			pumppress_sites_ledger_eyebrow( $eyebrow ),
			pumppress_sites_heading( $title ),
			$lead ? pumppress_sites_lead( $lead ) : '',
		)
	);
}

/**
 * Button in an Arden & Rowe style on top of the shared button.
 *
 * @param string $text  Label.
 * @param string $url   Link.
 * @param string $style navy, brass or line (ink outline).
 * @return string
 */
function pumppress_sites_ledger_button( $text, $url, $style = 'navy' ) {
	$styles = array(
		'navy'  => array(),
		'brass' => array(
			'background' => 'accent',
			'color'      => 'base',
		),
		'line'  => array( 'outline' => true ),
	);

	return pumppress_sites_button( $text, $url, isset( $styles[ $style ] ) ? $styles[ $style ] : array() );
}

/**
 * Full width section with a wide inner column, custom padding and rules.
 *
 * @param string $inner Inner blocks.
 * @param array  $args {
 *     Optional.
 *
 *     @type string $background Palette slug or ''.
 *     @type string $top        Top padding, a spacing preset reference or a CSS length.
 *     @type string $bottom     Bottom padding.
 *     @type bool   $line_top   One pixel rule along the top edge.
 *     @type bool   $line_end   One pixel rule along the bottom edge.
 *     @type bool   $wrap       Wrap the inner blocks in a wide group.
 * }
 * @return string
 */
function pumppress_sites_ledger_section( $inner, array $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'background' => '',
			'top'        => 'var:preset|spacing|70',
			'bottom'     => 'var:preset|spacing|70',
			'line_top'   => false,
			'line_end'   => false,
			'wrap'       => true,
		)
	);

	$border = array();
	$rules  = array();
	foreach ( array(
		'top'    => $args['line_top'],
		'bottom' => $args['line_end'],
	) as $side => $on ) {
		if ( $on ) {
			$border[] = '"' . $side . '":{"color":"var:preset|color|line","style":"solid","width":"1px"}';
			$rules[]  = 'border-' . $side . '-color:var(--wp--preset--color--line);border-' . $side . '-style:solid;border-' . $side . '-width:1px';
		}
	}

	$style = ( $rules ? implode( ';', $rules ) . ';' : '' ) . 'margin-top:0;margin-bottom:0;padding-top:' . pumppress_sites_ledger_css( $args['top'] ) . ';padding-bottom:' . pumppress_sites_ledger_css( $args['bottom'] );
	$attrs = '{"align":"full","style":{' . ( $border ? '"border":{' . implode( ',', $border ) . '},' : '' ) . '"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"' . $args['top'] . '","bottom":"' . $args['bottom'] . '"}}},' . ( $args['background'] ? '"backgroundColor":"' . $args['background'] . '",' : '' ) . '"layout":{"type":"constrained"}}';
	$class = 'wp-block-group alignfull' . ( $args['background'] ? ' has-' . $args['background'] . '-background-color has-background' : '' );

	if ( $args['wrap'] ) {
		$inner = "<!-- wp:group {\"align\":\"wide\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group alignwide\">" . $inner . "</div>\n<!-- /wp:group -->";
	}

	return "<!-- wp:group {$attrs} -->\n<div class=\"{$class}\" style=\"{$style}\">" . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * White page header for inner pages: eyebrow, H1 and lead.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   H1 HTML, already escaped.
 * @param string $lead    Lead.
 * @return string
 */
function pumppress_sites_ledger_page_header( $eyebrow, $title, $lead ) {
	return pumppress_sites_ledger_section(
		pumppress_sites_join(
			array(
				pumppress_sites_ledger_eyebrow( $eyebrow ),
				pumppress_sites_ledger_heading( $title, 1 ),
				pumppress_sites_lead( $lead ),
			)
		),
		array(
			'background' => 'base',
			'top'        => 'clamp(44px, 6vw, 80px)',
			'bottom'     => 'clamp(44px, 6vw, 80px)',
			'line_end'   => true,
		)
	);
}

/**
 * Columns with any number of columns, stacked on small screens.
 *
 * @param string[] $columns Column blocks.
 * @param string[] $widths  Column widths such as '56%'.
 * @param string   $gap     Gap, a spacing preset reference or a CSS length.
 * @param string   $align   Vertical alignment: top or center.
 * @param bool     $wide    Wide alignment.
 * @return string
 */
function pumppress_sites_ledger_columns( array $columns, array $widths, $gap = 'var:preset|spacing|60', $align = 'top', $wide = true ) {
	$valign    = 'center' === $align ? '"verticalAlignment":"center",' : '';
	$class     = 'center' === $align ? ' are-vertically-aligned-center' : '';
	$col_class = 'center' === $align ? ' is-vertically-aligned-center' : '';

	$out = array();
	foreach ( $columns as $index => $column ) {
		$out[] = '<!-- wp:column {' . $valign . '"width":"' . $widths[ $index ] . '"} -->' . "\n"
			. '<div class="wp-block-column' . $col_class . '" style="flex-basis:' . $widths[ $index ] . '">' . $column . "</div>\n<!-- /wp:column -->";
	}

	return '<!-- wp:columns {' . $valign . ( $wide ? '"align":"wide",' : '' ) . '"style":{"spacing":{"blockGap":{"top":"' . $gap . '","left":"' . $gap . '"}}}} -->' . "\n"
		. '<div class="wp-block-columns' . ( $wide ? ' alignwide' : '' ) . $class . '">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:columns -->";
}

/**
 * Closing band with a call to action.
 *
 * @param string $title Heading.
 * @param string $text  Line under the heading.
 * @return string
 */
function pumppress_sites_ledger_band( $title, $text ) {
	$left = "<!-- wp:group {\"style\":{\"spacing\":{\"blockGap\":\"6px\"}},\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group\">"
		. pumppress_sites_join(
			array(
				pumppress_sites_heading( $title ),
				pumppress_sites_paragraph( pumppress_sites_text( $text ), 'muted', '' ),
			)
		)
		. "</div>\n<!-- /wp:group -->";

	$inner = '<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->' . "\n"
		. '<div class="wp-block-group alignwide">' . $left . "\n\n"
		. pumppress_sites_buttons( array( pumppress_sites_ledger_button( __( 'Book a free first meeting', 'pumpmedya-sites' ), pumppress_sites_ledger_url( 'contact' ), 'brass' ) ), '0' )
		. "</div>\n<!-- /wp:group -->";

	return pumppress_sites_ledger_section(
		$inner,
		array(
			'background' => 'base',
			'top'        => 'clamp(40px, 6vw, 72px)',
			'bottom'     => 'clamp(40px, 6vw, 72px)',
			'line_top'   => true,
			'line_end'   => true,
			'wrap'       => false,
		)
	);
}

/**
 * Services with the fee for each.
 *
 * @return array<int, array<string, mixed>>
 */
function pumppress_sites_ledger_services() {
	return array(
		array(
			'slug'     => 'limited-company',
			'title'    => __( 'Limited company accounts and tax', 'pumpmedya-sites' ),
			'who'      => __( 'Owner-managed companies, £100k to £5m turnover', 'pumpmedya-sites' ),
			'blurb'    => __( 'Year-end accounts, corporation tax, confirmation statement and a quarterly review meeting. Filing dates tracked for you; nothing lands the week before.', 'pumpmedya-sites' ),
			'fee'      => __( '£165', 'pumpmedya-sites' ),
			'per'      => __( 'a month', 'pumpmedya-sites' ),
			'includes' => array(
				__( 'Statutory accounts and CT600', 'pumpmedya-sites' ),
				__( 'Confirmation statement', 'pumpmedya-sites' ),
				__( 'Quarterly management figures', 'pumpmedya-sites' ),
				__( 'Unlimited email and phone questions', 'pumpmedya-sites' ),
			),
		),
		array(
			'slug'     => 'self-assessment',
			'title'    => __( 'Self assessment', 'pumpmedya-sites' ),
			'who'      => __( 'Directors, landlords, sole traders', 'pumpmedya-sites' ),
			'blurb'    => __( 'Your return prepared, checked and filed with a plain summary of what you owe and why. Landlord and capital gains schedules included.', 'pumpmedya-sites' ),
			'fee'      => __( '£275', 'pumpmedya-sites' ),
			'per'      => __( 'a year', 'pumpmedya-sites' ),
			'includes' => array(
				__( 'Full return and schedules', 'pumpmedya-sites' ),
				__( 'Payment on account planning', 'pumpmedya-sites' ),
				__( 'HMRC correspondence handled', 'pumpmedya-sites' ),
			),
		),
		array(
			'slug'     => 'vat-bookkeeping',
			'title'    => __( 'VAT and bookkeeping', 'pumpmedya-sites' ),
			'who'      => __( 'Businesses that want the books done, not just checked', 'pumpmedya-sites' ),
			'blurb'    => __( 'Monthly bookkeeping in Xero, VAT returns filed under Making Tax Digital, bank reconciled to the penny.', 'pumpmedya-sites' ),
			'fee'      => __( '£120', 'pumpmedya-sites' ),
			'per'      => __( 'a month', 'pumpmedya-sites' ),
			'includes' => array(
				__( 'Xero bookkeeping', 'pumpmedya-sites' ),
				__( 'Quarterly VAT returns', 'pumpmedya-sites' ),
				__( 'Receipt capture app', 'pumpmedya-sites' ),
				__( 'Monthly P&L by email', 'pumpmedya-sites' ),
			),
		),
		array(
			'slug'     => 'payroll',
			'title'    => __( 'Payroll and pensions', 'pumpmedya-sites' ),
			'who'      => __( 'From one employee to a hundred', 'pumpmedya-sites' ),
			'blurb'    => __( 'Payslips, RTI submissions, auto-enrolment and P11Ds. Same-day changes for starters and leavers.', 'pumpmedya-sites' ),
			'fee'      => __( '£6', 'pumpmedya-sites' ),
			'per'      => __( 'per payslip', 'pumpmedya-sites' ),
			'includes' => array(
				__( 'Monthly or weekly runs', 'pumpmedya-sites' ),
				__( 'Pension submissions', 'pumpmedya-sites' ),
				__( 'P60s and P11Ds', 'pumpmedya-sites' ),
				__( 'HMRC PAYE payments schedule', 'pumpmedya-sites' ),
			),
		),
		array(
			'slug'     => 'advisory',
			'title'    => __( 'Planning and advisory', 'pumpmedya-sites' ),
			'who'      => __( 'Businesses at a decision point', 'pumpmedya-sites' ),
			'blurb'    => __( 'Salary and dividend planning, R&D claims, business valuations, buying or selling. Priced per project, agreed in writing first.', 'pumpmedya-sites' ),
			'fee'      => __( 'Quoted', 'pumpmedya-sites' ),
			'per'      => __( 'per project', 'pumpmedya-sites' ),
			'includes' => array(
				__( 'Written scope and fixed fee', 'pumpmedya-sites' ),
				__( 'Partner-led', 'pumpmedya-sites' ),
				__( 'Board-ready report', 'pumpmedya-sites' ),
			),
		),
		array(
			'slug'     => 'start-up',
			'title'    => __( 'Company formation and start-ups', 'pumpmedya-sites' ),
			'who'      => __( 'First-time founders', 'pumpmedya-sites' ),
			'blurb'    => __( 'Incorporation, registered office, PAYE and VAT registration, bank introductions and a first-year plan. One fee, one week.', 'pumpmedya-sites' ),
			'fee'      => __( '£450', 'pumpmedya-sites' ),
			'per'      => __( 'one-off', 'pumpmedya-sites' ),
			'includes' => array(
				__( 'Companies House incorporation', 'pumpmedya-sites' ),
				__( 'HMRC registrations', 'pumpmedya-sites' ),
				__( 'Xero set-up and training call', 'pumpmedya-sites' ),
				__( 'First-year compliance calendar', 'pumpmedya-sites' ),
			),
		),
	);
}

/**
 * Fee column of a service row: price and the unit under it.
 *
 * @param string $fee Price.
 * @param string $per Unit.
 * @return string
 */
function pumppress_sites_ledger_fee( $fee, $per ) {
	return pumppress_sites_join(
		array(
			pumppress_sites_ledger_p(
				pumppress_sites_text( $fee ),
				array(
					'color'  => 'navy',
					'family' => 'display',
					'align'  => 'right',
					'class'  => 'ledger-fee',
					'css'    => array(
						'fontSize'   => '30px',
						'fontWeight' => '500',
						'lineHeight' => '1.1',
					),
				)
			),
			pumppress_sites_ledger_p(
				pumppress_sites_text( $per ),
				array(
					'color'  => 'subtle',
					'family' => 'mono',
					'align'  => 'right',
					'class'  => 'ledger-fee',
					'css'    => array(
						'fontSize'      => '12px',
						'letterSpacing' => '0.08em',
						'textTransform' => 'uppercase',
					),
				)
			),
		)
	);
}

/**
 * Editorial list of services: a rule, then one row per service.
 *
 * @param int  $count  Number of services from the top.
 * @param bool $detail Show what is included and give each row an anchor.
 * @return string
 */
function pumppress_sites_ledger_services_list( $count = 6, $detail = false ) {
	$rows = array();
	foreach ( array_slice( pumppress_sites_ledger_services(), 0, $count ) as $service ) {
		$title = pumppress_sites_text( $service['title'] );
		if ( ! $detail ) {
			$title = '<a href="' . esc_url( pumppress_sites_ledger_url( 'services-and-fees' ) . '#' . $service['slug'] ) . '">' . $title . '</a>';
		}

		$first = pumppress_sites_join(
			array(
				pumppress_sites_ledger_heading( $title, 3 ),
				pumppress_sites_ledger_p(
					pumppress_sites_text( $service['who'] ),
					array(
						'color' => 'subtle',
						'css'   => array( 'fontSize' => '13px' ),
					)
				),
			)
		);

		$second = array( pumppress_sites_ledger_p( pumppress_sites_text( $service['blurb'] ), array( 'color' => 'muted', 'css' => array( 'fontSize' => '16px' ) ) ) );
		if ( $detail ) {
			$items = array();
			foreach ( $service['includes'] as $include ) {
				$items[] = pumppress_sites_ledger_p(
					pumppress_sites_text( $include ),
					array(
						'color' => 'muted',
						'css'   => array( 'fontSize' => '14px' ),
						'class' => 'ledger-include',
					)
				);
			}
			$second[] = '<!-- wp:group {"style":{"spacing":{"blockGap":"4px","margin":{"top":"12px"}}},"layout":{"type":"default"}} -->' . "\n"
				. '<div class="wp-block-group" style="margin-top:12px">' . implode( "\n\n", $items ) . "</div>\n<!-- /wp:group -->";
		}

		$columns = pumppress_sites_ledger_columns(
			array(
				'<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"default"}} -->' . "\n" . '<div class="wp-block-group">' . $first . "</div>\n<!-- /wp:group -->",
				pumppress_sites_join( $second ),
				pumppress_sites_ledger_fee( $service['fee'], $service['per'] ),
			),
			array( '35%', '52%', '13%' ),
			'28px',
			'top',
			false
		);

		$anchor = $detail ? ',"anchor":"' . $service['slug'] . '"' : '';
		$id     = $detail ? ' id="' . esc_attr( $service['slug'] ) . '"' : '';

		$rows[] = '<!-- wp:group {"style":{"border":{"bottom":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"26px","bottom":"26px"}}},"layout":{"type":"default"}' . $anchor . '} -->' . "\n"
			. '<div class="wp-block-group"' . $id . ' style="border-bottom-color:var(--wp--preset--color--line);border-bottom-style:solid;border-bottom-width:1px;padding-top:26px;padding-bottom:26px">' . $columns . "</div>\n<!-- /wp:group -->";
	}

	$margin = $detail ? '' : ',"margin":{"top":"var:preset|spacing|50"}';
	$css    = $detail ? '' : ';margin-top:var(--wp--preset--spacing--50)';

	return '<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|contrast","style":"solid","width":"2px"}},"spacing":{"blockGap":"0"' . $margin . '}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--contrast);border-top-style:solid;border-top-width:2px' . $css . '">' . implode( "\n\n", $rows ) . "</div>\n<!-- /wp:group -->";
}

/**
 * The fee ledger: a worked example of what a typical client pays. The
 * signature of the site, pricing as a document rather than a pitch.
 *
 * @return string
 */
function pumppress_sites_ledger_fee_ledger() {
	$lines = array(
		array( __( 'Accounts and corporation tax', 'pumpmedya-sites' ), __( 'Statutory accounts, CT600, confirmation statement', 'pumpmedya-sites' ), __( '£1,980', 'pumpmedya-sites' ) ),
		array( __( 'VAT and bookkeeping', 'pumpmedya-sites' ), __( 'Xero, quarterly MTD returns, monthly P&L', 'pumpmedya-sites' ), __( '£1,440', 'pumpmedya-sites' ) ),
		array( __( 'Payroll, 4 staff', 'pumpmedya-sites' ), __( 'Monthly, RTI, pension submissions', 'pumpmedya-sites' ), __( '£288', 'pumpmedya-sites' ) ),
		array( __( 'Director self assessment, 2 directors', 'pumpmedya-sites' ), '', __( '£550', 'pumpmedya-sites' ) ),
		array( __( 'Quarterly review meetings, unlimited questions', 'pumpmedya-sites' ), '', __( 'included', 'pumpmedya-sites' ) ),
	);

	$body = '';
	foreach ( $lines as $line ) {
		$name = pumppress_sites_text( $line[0] );
		if ( '' !== $line[1] ) {
			$name .= '<br><mark style="background-color:transparent" class="has-inline-color has-subtle-color">' . pumppress_sites_text( $line[1] ) . '</mark>';
		}
		$body .= '<tr><td>' . $name . '</td><td class="has-text-align-right" data-align="right">' . pumppress_sites_text( $line[2] ) . '</td></tr>';
	}

	$head = '<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->' . "\n"
		. '<div class="wp-block-group">'
		. pumppress_sites_join(
			array(
				pumppress_sites_ledger_p(
					pumppress_sites_text( __( 'Worked example', 'pumpmedya-sites' ) ),
					array(
						'color'  => 'accent-deep',
						'family' => 'mono',
						'css'    => array(
							'fontSize'      => '11px',
							'letterSpacing' => '0.14em',
							'textTransform' => 'uppercase',
						),
					)
				),
				pumppress_sites_ledger_p(
					pumppress_sites_text( __( 'Ltd company, £480k turnover', 'pumpmedya-sites' ) ),
					array(
						'color'  => 'accent-deep',
						'family' => 'mono',
						'css'    => array(
							'fontSize'      => '11px',
							'letterSpacing' => '0.14em',
							'textTransform' => 'uppercase',
						),
					)
				),
			)
		)
		. "</div>\n<!-- /wp:group -->";

	$table = '<!-- wp:table {"hasFixedLayout":false,"className":"ledger-fees"} -->' . "\n"
		. '<figure class="wp-block-table ledger-fees"><table><tbody>' . $body . '</tbody></table></figure>'
		. "\n<!-- /wp:table -->";

	$total = '<!-- wp:group {"style":{"spacing":{"margin":{"top":"14px"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->' . "\n"
		. '<div class="wp-block-group" style="margin-top:14px">'
		. pumppress_sites_join(
			array(
				pumppress_sites_ledger_p(
					pumppress_sites_text( __( 'Total for the year', 'pumpmedya-sites' ) ),
					array(
						'family' => 'mono',
						'css'    => array(
							'fontSize'   => '14px',
							'fontWeight' => '700',
						),
					)
				),
				pumppress_sites_ledger_p(
					pumppress_sites_text( __( '£4,258', 'pumpmedya-sites' ) ),
					array(
						'family' => 'display',
						'css'    => array(
							'fontSize'   => '30px',
							'fontWeight' => '500',
							'lineHeight' => '1.1',
						),
					)
				),
			)
		)
		. "</div>\n<!-- /wp:group -->";

	return '<!-- wp:group {"className":"ledger-card","style":{"border":{"top":{"color":"var:preset|color|accent","style":"solid","width":"3px"},"right":{"color":"var:preset|color|line","style":"solid","width":"1px"},"bottom":{"color":"var:preset|color|line","style":"solid","width":"1px"},"left":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"26px","bottom":"22px","left":"28px","right":"28px"},"blockGap":"12px"}},"backgroundColor":"surface","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group ledger-card has-surface-background-color has-background" style="border-top-color:var(--wp--preset--color--accent);border-top-style:solid;border-top-width:3px;border-right-color:var(--wp--preset--color--line);border-right-style:solid;border-right-width:1px;border-bottom-color:var(--wp--preset--color--line);border-bottom-style:solid;border-bottom-width:1px;border-left-color:var(--wp--preset--color--line);border-left-style:solid;border-left-width:1px;padding-top:26px;padding-right:28px;padding-bottom:22px;padding-left:28px">'
		. pumppress_sites_join(
			array(
				$head,
				$table,
				$total,
				pumppress_sites_ledger_p(
					pumppress_sites_text( __( 'Excluding VAT. Billed monthly by direct debit, £354.83. No hourly charges for questions, ever.', 'pumpmedya-sites' ) ),
					array(
						'color' => 'subtle',
						'css'   => array( 'fontSize' => '12px' ),
					)
				),
			)
		)
		. "</div>\n<!-- /wp:group -->";
}

/**
 * Partners.
 *
 * @return array<int, array<string, string>>
 */
function pumppress_sites_ledger_partners() {
	return array(
		array(
			'img'  => 'team-claire.svg',
			'name' => __( 'Claire Arden FCA', 'pumpmedya-sites' ),
			'role' => __( 'Partner, corporate tax', 'pumpmedya-sites' ),
			'bio'  => __( 'Trained at a Big Four firm, left to work with owners who want a named accountant, not a helpdesk.', 'pumpmedya-sites' ),
		),
		array(
			'img'  => 'team-daniel.svg',
			'name' => __( 'Daniel Rowe ACA', 'pumpmedya-sites' ),
			'role' => __( 'Partner, advisory', 'pumpmedya-sites' ),
			'bio'  => __( 'Former finance director of a Manchester manufacturer. Reads a balance sheet like a story.', 'pumpmedya-sites' ),
		),
		array(
			'img'  => 'team-leyla.svg',
			'name' => __( 'Leyla Osman ACCA', 'pumpmedya-sites' ),
			'role' => __( 'Senior manager', 'pumpmedya-sites' ),
			'bio'  => __( 'Runs the compliance team and the deadline calendar nothing escapes.', 'pumpmedya-sites' ),
		),
	);
}

/**
 * Partner cards in a three column grid.
 *
 * @return string
 */
function pumppress_sites_ledger_people() {
	$cards = array();
	foreach ( pumppress_sites_ledger_partners() as $person ) {
		$cards[] = '<!-- wp:group {"style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group">'
			. pumppress_sites_join(
				array(
					pumppress_sites_image( 'ledger', $person['img'], $person['name'], '4/5' ),
					pumppress_sites_ledger_heading( pumppress_sites_text( $person['name'] ), 3, '21px' ),
					pumppress_sites_ledger_p(
						pumppress_sites_text( $person['role'] ),
						array(
							'color'  => 'accent-deep',
							'family' => 'mono',
							'css'    => array(
								'fontSize'      => '12px',
								'letterSpacing' => '0.1em',
								'textTransform' => 'uppercase',
							),
						)
					),
					pumppress_sites_paragraph( pumppress_sites_text( $person['bio'] ) ),
				)
			)
			. "</div>\n<!-- /wp:group -->";
	}

	return pumppress_sites_grid( implode( "\n\n", $cards ), 3, '15rem', '50', '24px' );
}

/**
 * Short notes shown on the home and insights pages.
 *
 * @return array<int, array<string, string>>
 */
function pumppress_sites_ledger_insights() {
	return array(
		array(
			'img'   => 'post-tax.svg',
			'date'  => __( 'March 2026', 'pumpmedya-sites' ),
			'tag'   => __( 'Tax', 'pumpmedya-sites' ),
			'title' => __( 'Salary or dividends in 2026/27: the numbers, not the folklore', 'pumpmedya-sites' ),
			'blurb' => __( 'The optimum mix moved again this April. We ran the figures for a £60k, £90k and £150k owner.', 'pumpmedya-sites' ),
		),
		array(
			'img'   => 'post-compliance.svg',
			'date'  => __( 'February 2026', 'pumpmedya-sites' ),
			'tag'   => __( 'Compliance', 'pumpmedya-sites' ),
			'title' => __( 'Making Tax Digital for income tax: who is caught from April', 'pumpmedya-sites' ),
			'blurb' => __( 'Landlords and sole traders over £50k now file quarterly. What changes, and what we do for you.', 'pumpmedya-sites' ),
		),
		array(
			'img'   => 'post-growth.svg',
			'date'  => __( 'January 2026', 'pumpmedya-sites' ),
			'tag'   => __( 'Growth', 'pumpmedya-sites' ),
			'title' => __( 'Three things a lender looks at before your turnover', 'pumpmedya-sites' ),
			'blurb' => __( 'Debtor days, director loan balance, and whether the management accounts exist at all.', 'pumpmedya-sites' ),
		),
		array(
			'img'   => 'post-rd.svg',
			'date'  => __( 'December 2025', 'pumpmedya-sites' ),
			'tag'   => __( 'R&D', 'pumpmedya-sites' ),
			'title' => __( 'R&D tax relief after the merger of the schemes', 'pumpmedya-sites' ),
			'blurb' => __( 'Smaller claims, tighter evidence. Worth it for some, not for the many who were told otherwise.', 'pumpmedya-sites' ),
		),
	);
}

/**
 * Date line above a note: the topic, then the month.
 *
 * @param array $post Note.
 * @return string
 */
function pumppress_sites_ledger_meta( array $post ) {
	return pumppress_sites_ledger_p(
		'<mark style="background-color:transparent" class="has-inline-color has-accent-deep-color">' . pumppress_sites_text( $post['tag'] ) . '</mark> ' . pumppress_sites_text( $post['date'] ),
		array(
			'color'  => 'subtle',
			'family' => 'mono',
			'class'  => 'ledger-meta',
			'css'    => array(
				'fontSize'      => '12px',
				'letterSpacing' => '0.1em',
				'textTransform' => 'uppercase',
			),
		)
	);
}

/**
 * Note card: picture, topic and date, linked title and blurb.
 *
 * @param array  $post  Note.
 * @param string $title Title size such as '26px'.
 * @param bool   $image Show the picture.
 * @param string $link  Page the title links to, or '' for no link.
 * @return string
 */
function pumppress_sites_ledger_post( array $post, $title = '26px', $image = true, $link = '' ) {
	$heading = pumppress_sites_text( $post['title'] );
	if ( $link ) {
		$heading = '<a href="' . esc_url( $link ) . '">' . $heading . '</a>';
	}

	return pumppress_sites_join(
		array(
			$image ? pumppress_sites_image( 'ledger', $post['img'], '', '16/9' ) : '',
			pumppress_sites_ledger_meta( $post ),
			pumppress_sites_ledger_heading( $heading, 3, $title ),
			pumppress_sites_ledger_p( pumppress_sites_text( $post['blurb'] ), array( 'color' => 'muted', 'css' => array( 'fontSize' => '16px' ) ) ),
		)
	);
}

/**
 * Client quotes on navy.
 *
 * @return string
 */
function pumppress_sites_ledger_quotes() {
	$quotes = array(
		array( __( 'We had three accountants in eight years. Arden & Rowe are the first to call us before a deadline rather than after.', 'pumpmedya-sites' ), __( 'Owner, engineering firm, Trafford', 'pumpmedya-sites' ) ),
		array( __( 'The fee is on the website. It was the same fee on the invoice. I cannot tell you how rare that is.', 'pumpmedya-sites' ), __( 'Founder, e-commerce brand', 'pumpmedya-sites' ) ),
		array( __( 'Self assessment used to be a March panic. Now it is an email in June and a summary I actually understand.', 'pumpmedya-sites' ), __( 'Landlord, four properties', 'pumpmedya-sites' ) ),
	);

	$cards = array();
	foreach ( $quotes as $quote ) {
		$cards[] = '<!-- wp:group {"style":{"border":{"left":{"color":"var:preset|color|accent","style":"solid","width":"2px"}},"spacing":{"padding":{"left":"20px"},"blockGap":"12px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group" style="border-left-color:var(--wp--preset--color--accent);border-left-style:solid;border-left-width:2px;padding-left:20px">'
			. pumppress_sites_join(
				array(
					pumppress_sites_ledger_p(
						pumppress_sites_text( $quote[0] ),
						array(
							'color'  => 'base',
							'family' => 'display',
							'css'    => array(
								'fontSize'   => '21px',
								'lineHeight' => '1.4',
							),
						)
					),
					pumppress_sites_ledger_p(
						pumppress_sites_text( $quote[1] ),
						array(
							'color'  => 'on-navy-soft',
							'family' => 'mono',
							'css'    => array(
								'fontSize'      => '12px',
								'letterSpacing' => '0.08em',
								'textTransform' => 'uppercase',
							),
						)
					),
				)
			)
			. "</div>\n<!-- /wp:group -->";
	}

	return pumppress_sites_ledger_section(
		pumppress_sites_grid( implode( "\n\n", $cards ), 3, '16rem', '', '32px' ),
		array(
			'background' => 'navy',
			'top'        => 'clamp(48px, 7vw, 88px)',
			'bottom'     => 'clamp(48px, 7vw, 88px)',
		)
	);
}

/**
 * Label and value pair for the contact details.
 *
 * @param string $label Label.
 * @param string $html  Value HTML, already escaped.
 * @return string
 */
function pumppress_sites_ledger_detail( $label, $html ) {
	return '<!-- wp:group {"style":{"spacing":{"blockGap":"2px"}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group">'
		. pumppress_sites_ledger_p(
			pumppress_sites_text( $label ),
			array(
				'color'  => 'subtle',
				'family' => 'mono',
				'css'    => array(
					'fontSize'      => '11px',
					'letterSpacing' => '0.12em',
					'textTransform' => 'uppercase',
				),
			)
		) . "\n\n"
		. pumppress_sites_paragraph( $html, '', '' )
		. "</div>\n<!-- /wp:group -->";
}
