<?php
/**
 * Bramble Dental: content and site specific sections used by the patterns.
 *
 * Generic pieces (sections, headings, buttons, grids, columns, images) come
 * from the shared library in includes/blocks.php; this file holds only the
 * Bramble Dental content and its colour choices. Everything returns block
 * markup in the form the block editor saves, so a page opened and saved in
 * the editor without changes keeps the same content. Text is translatable
 * and escaped here; the patterns print the result.
 *
 * Bramble Dental is a fictional business. Every dentist, price and name is
 * invented for the demo.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

if ( function_exists( 'pumppress_sites_practice_treatments' ) ) {
	return;
}

/**
 * Phone number shown on the site.
 *
 * @return string
 */
function pumppress_sites_practice_phone() {
	return '01483 210 640';
}

/**
 * Phone link.
 *
 * @return string
 */
function pumppress_sites_practice_phone_href() {
	return 'tel:+441483210640';
}

/**
 * Email address shown on the site.
 *
 * @return string
 */
function pumppress_sites_practice_email() {
	return 'hello@brambledental.example';
}

/**
 * URL of an imported Bramble Dental page.
 *
 * @param string $page Page slug from site.json.
 * @return string
 */
function pumppress_sites_practice_url( $page ) {
	return pumppress_sites_page_url( 'practice', $page );
}

/**
 * Opening hours.
 *
 * @return array<int, array{0: string, 1: string}>
 */
function pumppress_sites_practice_hours() {
	return array(
		array( __( 'Mon to Thu', 'pumpmedya-sites' ), __( '8:00 to 18:30', 'pumpmedya-sites' ) ),
		array( __( 'Friday', 'pumpmedya-sites' ), __( '8:00 to 16:00', 'pumpmedya-sites' ) ),
		array( __( 'Saturday', 'pumpmedya-sites' ), __( '9:00 to 13:00', 'pumpmedya-sites' ) ),
	);
}

/**
 * Registrations and badges.
 *
 * @return string[]
 */
function pumppress_sites_practice_badges() {
	return array(
		__( 'GDC registered', 'pumpmedya-sites' ),
		__( 'CQC rated Good', 'pumpmedya-sites' ),
		__( 'Denplan practice', 'pumpmedya-sites' ),
		__( 'Invisalign Gold provider', 'pumpmedya-sites' ),
	);
}

/**
 * Treatments.
 *
 * @return array<int, array<string, string>>
 */
function pumppress_sites_practice_treatments() {
	return array(
		array(
			'slug'  => 'checkup',
			'group' => __( 'Everyday', 'pumpmedya-sites' ),
			'title' => __( 'Examination and hygiene', 'pumpmedya-sites' ),
			'blurb' => __( 'A thorough check, digital X-rays when needed, and a hygienist clean in the same visit. Plain advice, no upselling.', 'pumpmedya-sites' ),
			'price' => __( 'from £85', 'pumpmedya-sites' ),
			'time'  => __( '45 min', 'pumpmedya-sites' ),
			'img'   => 'checkup.svg',
		),
		array(
			'slug'  => 'whitening',
			'group' => __( 'Cosmetic', 'pumpmedya-sites' ),
			'title' => __( 'Teeth whitening', 'pumpmedya-sites' ),
			'blurb' => __( 'Custom trays and a dentist-supervised home kit. Two to three shades lighter in two weeks, sensitivity managed.', 'pumpmedya-sites' ),
			'price' => __( '£295', 'pumpmedya-sites' ),
			'time'  => __( '2 visits', 'pumpmedya-sites' ),
			'img'   => 'whitening.svg',
		),
		array(
			'slug'  => 'invisalign',
			'group' => __( 'Cosmetic', 'pumpmedya-sites' ),
			'title' => __( 'Invisalign clear aligners', 'pumpmedya-sites' ),
			'blurb' => __( 'Free consultation with a 3D scan and a preview of your result. Most cases finish in 6 to 12 months.', 'pumpmedya-sites' ),
			'price' => __( 'from £2,400', 'pumpmedya-sites' ),
			'time'  => __( '6 to 12 months', 'pumpmedya-sites' ),
			'img'   => 'invisalign.svg',
		),
		array(
			'slug'  => 'implants',
			'group' => __( 'Restorative', 'pumpmedya-sites' ),
			'title' => __( 'Dental implants', 'pumpmedya-sites' ),
			'blurb' => __( 'Single teeth to full arches, placed and restored in-house by our implant surgeon. Lifetime guarantee on the implant.', 'pumpmedya-sites' ),
			'price' => __( 'from £2,100', 'pumpmedya-sites' ),
			'time'  => __( '3 to 6 months', 'pumpmedya-sites' ),
			'img'   => 'implants.svg',
		),
		array(
			'slug'  => 'children',
			'group' => __( 'Everyday', 'pumpmedya-sites' ),
			'title' => __( 'Children and families', 'pumpmedya-sites' ),
			'blurb' => __( 'Free check-ups for under-5s with a parent, fissure sealants, and a first visit that is about looking, not drilling.', 'pumpmedya-sites' ),
			'price' => __( 'from £0', 'pumpmedya-sites' ),
			'time'  => __( '20 min', 'pumpmedya-sites' ),
			'img'   => 'children.svg',
		),
		array(
			'slug'  => 'emergency',
			'group' => __( 'Everyday', 'pumpmedya-sites' ),
			'title' => __( 'Emergency appointments', 'pumpmedya-sites' ),
			'blurb' => __( 'Same-day slots held every morning for pain, breaks and lost fillings. Call before 10:00 and you will be seen today.', 'pumpmedya-sites' ),
			'price' => __( 'from £120', 'pumpmedya-sites' ),
			'time'  => __( 'same day', 'pumpmedya-sites' ),
			'img'   => 'emergency.svg',
		),
	);
}

/**
 * The team.
 *
 * @return array<int, array<string, string>>
 */
function pumppress_sites_practice_team() {
	return array(
		array(
			'name' => __( 'Dr Priya Nair', 'pumpmedya-sites' ),
			'role' => __( 'Principal dentist, implant surgeon', 'pumpmedya-sites' ),
			'bio'  => __( 'GDC 112340. BDS King\'s College London, MSc Implantology. 18 years in practice.', 'pumpmedya-sites' ),
			'img'  => 'team-priya.svg',
		),
		array(
			'name' => __( 'Dr Tom Ellery', 'pumpmedya-sites' ),
			'role' => __( 'Dentist, Invisalign lead', 'pumpmedya-sites' ),
			'bio'  => __( 'GDC 250981. BDS Bristol. Invisalign Gold provider, 400+ cases.', 'pumpmedya-sites' ),
			'img'  => 'team-tom.svg',
		),
		array(
			'name' => __( 'Hannah Cole', 'pumpmedya-sites' ),
			'role' => __( 'Hygienist', 'pumpmedya-sites' ),
			'bio'  => __( 'Dip DH. Gentle by reputation; the one nervous patients ask for.', 'pumpmedya-sites' ),
			'img'  => 'team-hannah.svg',
		),
		array(
			'name' => __( 'Maria Santos', 'pumpmedya-sites' ),
			'role' => __( 'Practice manager', 'pumpmedya-sites' ),
			'bio'  => __( 'Runs the diary, the plans and the coffee. Twelve years at Bramble.', 'pumpmedya-sites' ),
			'img'  => 'team-maria.svg',
		),
	);
}

/**
 * Smile gallery entries.
 *
 * @return array<int, array{0: string, 1: string}> Title and image file.
 */
function pumppress_sites_practice_smiles() {
	return array(
		array( __( 'Invisalign, 9 months', 'pumpmedya-sites' ), 'smile-invisalign.svg' ),
		array( __( 'Whitening and bonding', 'pumpmedya-sites' ), 'smile-whitening.svg' ),
		array( __( 'Two implants, upper left', 'pumpmedya-sites' ), 'smile-implants.svg' ),
		array( __( 'Composite veneers', 'pumpmedya-sites' ), 'smile-veneers.svg' ),
		array( __( 'The practice, first floor', 'pumpmedya-sites' ), 'reception.svg' ),
		array( __( 'Treatment room 2', 'pumpmedya-sites' ), 'hero.svg' ),
	);
}

/**
 * Emphasised words inside a heading: italic and teal.
 *
 * @param string $text Words.
 * @return string HTML.
 */
function pumppress_sites_practice_em( $text ) {
	return '<mark style="background-color:transparent" class="has-inline-color has-teal-color"><em>' . pumppress_sites_text( $text ) . '</em></mark>';
}

/**
 * Heading text with emphasised words.
 *
 * @param string $template Text with %s where the emphasised words go.
 * @param string $emphasis Emphasised words.
 * @return string HTML for a heading.
 */
function pumppress_sites_practice_title( $template, $emphasis ) {
	return str_replace( '%s', pumppress_sites_practice_em( $emphasis ), pumppress_sites_text( $template ) );
}

/**
 * Heading with HTML content.
 *
 * @param string $html  Heading HTML, already escaped.
 * @param int    $level Level.
 * @param string $style Extra font size in px or ''.
 * @return string
 */
function pumppress_sites_practice_heading( $html, $level = 2, $style = '' ) {
	$level = (int) $level;
	$attrs = array();
	if ( 2 !== $level ) {
		$attrs[] = '"level":' . $level;
	}
	if ( $style ) {
		$attrs[] = '"style":{"typography":{"fontSize":"' . $style . '"}}';
	}
	$attrs = $attrs ? ' {' . implode( ',', $attrs ) . '}' : '';
	$css   = $style ? ' style="font-size:' . $style . '"' : '';
	return "<!-- wp:heading{$attrs} -->\n<h{$level} class=\"wp-block-heading\"{$css}>" . $html . "</h{$level}>\n<!-- /wp:heading -->";
}

/**
 * Paragraph with palette colour, font and custom typography.
 *
 * @param string $html Paragraph HTML, already escaped.
 * @param array  $a    Options: color, size (preset slug), family (preset slug), fs (font size), weight, ls, lh, tt, align.
 * @return string
 */
function pumppress_sites_practice_p( $html, array $a = array() ) {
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
 * Practice button styles on top of the shared button.
 *
 * @param string $text  Label.
 * @param string $url   Link.
 * @param string $style sand (default), teal, or line (outline).
 * @return string
 */
function pumppress_sites_practice_button( $text, $url, $style = 'sand' ) {
	$styles = array(
		'sand' => array(),
		'teal' => array(
			'background' => 'teal',
			'color'      => 'base',
		),
		'line' => array( 'outline' => true ),
	);

	return pumppress_sites_button( $text, $url, isset( $styles[ $style ] ) ? $styles[ $style ] : array() );
}

/**
 * Sage page header for inner pages.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   H1 HTML, already escaped.
 * @param string $lead    Lead.
 * @return string
 */
function pumppress_sites_practice_page_header( $eyebrow, $title, $lead ) {
	$inner = pumppress_sites_join(
		array(
			pumppress_sites_eyebrow( $eyebrow, 'teal' ),
			pumppress_sites_practice_heading( $title, 1 ),
			pumppress_sites_lead( $lead ),
		)
	);

	return '<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull has-surface-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">'
		. "<!-- wp:group {\"align\":\"wide\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group alignwide\">" . $inner . "</div>\n<!-- /wp:group -->"
		. "</div>\n<!-- /wp:group -->";
}

/**
 * Teal eyebrow, heading and lead.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   Heading.
 * @param string $lead    Lead or ''.
 * @return string
 */
function pumppress_sites_practice_intro( $eyebrow, $title, $lead = '' ) {
	return pumppress_sites_join(
		array(
			pumppress_sites_eyebrow( $eyebrow, 'teal' ),
			pumppress_sites_heading( $title ),
			$lead ? pumppress_sites_lead( $lead ) : '',
		)
	);
}

/**
 * Image block for a Bramble Dental image.
 *
 * @param string $file   File in images/.
 * @param string $alt    Alt text.
 * @param string $ratio  Aspect ratio.
 * @param string $radius Border radius or ''.
 * @return string
 */
function pumppress_sites_practice_image( $file, $alt, $ratio = '4/3', $radius = '' ) {
	return pumppress_sites_image( 'practice', $file, $alt, $ratio, $radius );
}

/**
 * Teal closing band with a booking button.
 *
 * @param string $title  Heading.
 * @param string $text   Line under the heading.
 * @param string $button Button label.
 * @return string
 */
function pumppress_sites_practice_band( $title, $text, $button = '' ) {
	if ( '' === $button ) {
		$button = __( 'Book an appointment', 'pumpmedya-sites' );
	}

	$left = "<!-- wp:group {\"style\":{\"spacing\":{\"blockGap\":\"var:preset|spacing|20\"}},\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group\">"
		. pumppress_sites_join(
			array(
				pumppress_sites_heading( $title ),
				pumppress_sites_paragraph( pumppress_sites_text( $text ), 'sage-deep', '' ),
			)
		)
		. "</div>\n<!-- /wp:group -->";

	$inner = '<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->' . "\n"
		. '<div class="wp-block-group alignwide">' . $left . "\n\n"
		. pumppress_sites_buttons( array( pumppress_sites_practice_button( $button, pumppress_sites_practice_url( 'contact' ) ) ), '0' )
		. "</div>\n<!-- /wp:group -->";

	return '<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"teal","textColor":"base","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull has-base-color has-teal-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">' . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * List with a tick in front of every item.
 *
 * @param string[] $items Items.
 * @param string   $color Palette slug for the text or ''.
 * @param string   $size  Font size slug or ''.
 * @return string
 */
function pumppress_sites_practice_ticks( array $items, $color = 'muted', $size = '' ) {
	$attrs = array( '"className":"bramble-ticks"' );
	$class = array( 'wp-block-list', 'bramble-ticks' );
	if ( $color ) {
		$attrs[] = '"textColor":"' . $color . '"';
		$class[] = 'has-' . $color . '-color has-text-color';
	}
	if ( $size ) {
		$attrs[] = '"fontSize":"' . $size . '"';
		$class[] = 'has-' . $size . '-font-size';
	}

	$li = array();
	foreach ( $items as $item ) {
		$li[] = "<!-- wp:list-item -->\n<li>" . pumppress_sites_text( $item ) . "</li>\n<!-- /wp:list-item -->";
	}

	return '<!-- wp:list {' . implode( ',', $attrs ) . "} -->\n<ul class=\"" . implode( ' ', $class ) . '">' . implode( "\n\n", $li ) . "</ul>\n<!-- /wp:list -->";
}

/**
 * Reassurance strip under the hero.
 *
 * @return string
 */
function pumppress_sites_practice_calm() {
	$items = array(
		array( __( 'Nervous patients', 'pumpmedya-sites' ), __( 'Longer first visits, sedation available, and a hygienist people ask for by name.', 'pumpmedya-sites' ) ),
		array( __( 'Prices on the wall', 'pumpmedya-sites' ), __( 'Every treatment has a printed price. The plan you sign is the price you pay.', 'pumpmedya-sites' ) ),
		array( __( 'Same dentist, every time', 'pumpmedya-sites' ), __( 'You are booked with your dentist, not whoever is free.', 'pumpmedya-sites' ) ),
		array( __( 'In-house implants', 'pumpmedya-sites' ), __( 'Placed and restored here by our own surgeon. No referrals, no waiting lists.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $items as $item ) {
		$out[] = '<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group">'
			. pumppress_sites_join(
				array(
					pumppress_sites_practice_p( pumppress_sites_text( $item[0] ), array( 'color' => 'base', 'family' => 'display', 'fs' => '22px', 'weight' => '500' ) ),
					pumppress_sites_practice_p( pumppress_sites_text( $item[1] ), array( 'color' => 'sage-deep', 'fs' => '14px' ) ),
				)
			)
			. "</div>\n<!-- /wp:group -->";
	}

	$inner = "<!-- wp:group {\"align\":\"wide\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group alignwide\">"
		. pumppress_sites_grid( implode( "\n\n", $out ), 4, '14rem', '', '24px' )
		. "</div>\n<!-- /wp:group -->";

	return '<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"40px","bottom":"40px"}}},"backgroundColor":"teal","textColor":"base","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull has-base-color has-teal-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:40px;padding-bottom:40px">' . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Treatment cards for the home page.
 *
 * @return string
 */
function pumppress_sites_practice_treatment_cards() {
	$out = array();
	foreach ( pumppress_sites_practice_treatments() as $t ) {
		$link = '<a href="' . esc_url( pumppress_sites_practice_url( 'treatments' ) . '#' . $t['slug'] ) . '">' . pumppress_sites_text( $t['title'] ) . '</a>';

		$meta = '<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->' . "\n"
			. '<div class="wp-block-group">'
			. pumppress_sites_join(
				array(
					pumppress_sites_practice_p( pumppress_sites_text( $t['price'] ), array( 'color' => 'teal', 'fs' => '13px', 'weight' => '600', 'ls' => '0.04em', 'tt' => 'uppercase' ) ),
					pumppress_sites_practice_p( pumppress_sites_text( $t['time'] ), array( 'color' => 'subtle', 'fs' => '13px', 'weight' => '600', 'ls' => '0.04em', 'tt' => 'uppercase' ) ),
				)
			)
			. "</div>\n<!-- /wp:group -->";

		$body = '<!-- wp:group {"style":{"spacing":{"padding":{"top":"20px","bottom":"22px","left":"22px","right":"22px"},"blockGap":"8px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group" style="padding-top:20px;padding-right:22px;padding-bottom:22px;padding-left:22px">'
			. pumppress_sites_join(
				array(
					pumppress_sites_practice_heading( $link, 3 ),
					pumppress_sites_paragraph( pumppress_sites_text( $t['blurb'] ), 'muted', 'small' ),
					$meta,
				)
			)
			. "</div>\n<!-- /wp:group -->";

		$out[] = '<!-- wp:group {"className":"bramble-card","style":{"border":{"color":"var:preset|color|line","width":"1.5px","style":"solid","radius":"18px"},"spacing":{"blockGap":"0"}},"backgroundColor":"base","layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group bramble-card has-border-color has-base-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:solid;border-width:1.5px;border-radius:18px">'
			. pumppress_sites_practice_image( $t['img'], $t['title'] ) . "\n\n" . $body
			. "</div>\n<!-- /wp:group -->";
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '17rem', '50', '20px' );
}

/**
 * Team grid.
 *
 * @return string
 */
function pumppress_sites_practice_team_grid() {
	$out = array();
	foreach ( pumppress_sites_practice_team() as $person ) {
		$out[] = '<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group">'
			. pumppress_sites_join(
				array(
					pumppress_sites_practice_image( $person['img'], $person['name'], '4/5', '18px' ),
					pumppress_sites_practice_heading( pumppress_sites_text( $person['name'] ), 3, '20px' ),
					pumppress_sites_practice_p( pumppress_sites_text( $person['role'] ), array( 'color' => 'teal', 'fs' => '14px', 'weight' => '600' ) ),
					pumppress_sites_paragraph( pumppress_sites_text( $person['bio'] ), 'muted', 'small' ),
				)
			)
			. "</div>\n<!-- /wp:group -->";
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 4, '14rem', '50', 'var:preset|spacing|40' );
}

/**
 * Patient reviews.
 *
 * @return string
 */
function pumppress_sites_practice_reviews() {
	$reviews = array(
		array( __( 'I have avoided dentists for a decade. Hannah talked me through every step and I actually went back for the second appointment.', 'pumpmedya-sites' ), __( 'Ellie R.', 'pumpmedya-sites' ) ),
		array( __( 'Implant done in-house, no referral, no waiting. Dr Nair explained the plan with the scan on screen so I understood what I was paying for.', 'pumpmedya-sites' ), __( 'Mark D.', 'pumpmedya-sites' ) ),
		array( __( 'Both kids now ask when the next visit is. That never happened at our old practice.', 'pumpmedya-sites' ), __( 'Aisha K.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $reviews as $review ) {
		/* translators: %s: reviewer name. */
		$by = sprintf( __( '%s, Google review', 'pumpmedya-sites' ), $review[1] );

		$out[] = '<!-- wp:group {"style":{"border":{"radius":"18px"},"spacing":{"padding":{"top":"26px","bottom":"26px","left":"26px","right":"26px"},"blockGap":"14px"}},"backgroundColor":"base","layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group has-base-background-color has-background" style="border-radius:18px;padding-top:26px;padding-right:26px;padding-bottom:26px;padding-left:26px">'
			. pumppress_sites_join(
				array(
					pumppress_sites_practice_p( '★★★★★', array( 'color' => 'accent-deep', 'ls' => '2px' ) ),
					pumppress_sites_practice_p( pumppress_sites_text( $review[0] ), array( 'family' => 'display', 'fs' => '19px', 'lh' => '1.4' ) ),
					pumppress_sites_practice_p( pumppress_sites_text( $by ), array( 'color' => 'subtle', 'fs' => '13px', 'weight' => '600' ) ),
				)
			)
			. "</div>\n<!-- /wp:group -->";
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '17rem', '50', 'var:preset|spacing|40' );
}

/**
 * Membership plans.
 *
 * @return string
 */
function pumppress_sites_practice_plans() {
	$plans = array(
		array(
			'name'  => __( 'Essentials', 'pumpmedya-sites' ),
			'price' => __( '£14.50', 'pumpmedya-sites' ),
			'per'   => __( 'a month', 'pumpmedya-sites' ),
			'items' => array( __( '2 examinations a year', 'pumpmedya-sites' ), __( '2 hygiene visits a year', 'pumpmedya-sites' ), __( '10% off all treatment', 'pumpmedya-sites' ), __( 'Worldwide dental injury cover', 'pumpmedya-sites' ) ),
		),
		array(
			'name'  => __( 'Complete', 'pumpmedya-sites' ),
			'price' => __( '£24.00', 'pumpmedya-sites' ),
			'per'   => __( 'a month', 'pumpmedya-sites' ),
			'items' => array( __( 'Everything in Essentials', 'pumpmedya-sites' ), __( 'Digital X-rays included', 'pumpmedya-sites' ), __( '20% off all treatment', 'pumpmedya-sites' ), __( 'Free emergency appointments', 'pumpmedya-sites' ) ),
		),
	);

	$out = array();
	foreach ( $plans as $index => $plan ) {
		$high = 1 === $index;

		$price = '<!-- wp:group {"style":{"spacing":{"blockGap":"6px","margin":{"top":"8px","bottom":"4px"}}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"bottom"}} -->' . "\n"
			. '<div class="wp-block-group" style="margin-top:8px;margin-bottom:4px">'
			. pumppress_sites_join(
				array(
					pumppress_sites_practice_p( pumppress_sites_text( $plan['price'] ), array( 'family' => 'display', 'fs' => '40px', 'lh' => '1.1' ) ),
					pumppress_sites_practice_p( pumppress_sites_text( $plan['per'] ), array( 'color' => 'subtle', 'fs' => '14px' ) ),
				)
			)
			. "</div>\n<!-- /wp:group -->";

		$inner = pumppress_sites_join(
			array(
				pumppress_sites_practice_heading( pumppress_sites_text( $plan['name'] ), 3, '22px' ),
				$price,
				pumppress_sites_practice_ticks( $plan['items'], 'muted', 'small' ),
			)
		);

		if ( $high ) {
			$out[] = '<!-- wp:group {"style":{"border":{"color":"var:preset|color|teal","width":"1.5px","style":"solid","radius":"18px"},"spacing":{"padding":{"top":"26px","bottom":"26px","left":"26px","right":"26px"},"blockGap":"14px"}},"backgroundColor":"surface","layout":{"type":"default"}} -->' . "\n"
				. '<div class="wp-block-group has-border-color has-surface-background-color has-background" style="border-color:var(--wp--preset--color--teal);border-style:solid;border-width:1.5px;border-radius:18px;padding-top:26px;padding-right:26px;padding-bottom:26px;padding-left:26px">' . $inner . "</div>\n<!-- /wp:group -->";
		} else {
			$out[] = '<!-- wp:group {"style":{"border":{"color":"var:preset|color|line","width":"1.5px","style":"solid","radius":"18px"},"spacing":{"padding":{"top":"26px","bottom":"26px","left":"26px","right":"26px"},"blockGap":"14px"}},"layout":{"type":"default"}} -->' . "\n"
				. '<div class="wp-block-group has-border-color" style="border-color:var(--wp--preset--color--line);border-style:solid;border-width:1.5px;border-radius:18px;padding-top:26px;padding-right:26px;padding-bottom:26px;padding-left:26px">' . $inner . "</div>\n<!-- /wp:group -->";
		}
	}

	return '<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"820px","justifyContent":"left"}} -->' . "\n"
		. '<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--50)">' . pumppress_sites_grid( implode( "\n\n", $out ), 2, '16rem', '', 'var:preset|spacing|40' ) . "</div>\n<!-- /wp:group -->";
}

/**
 * Treatment rows for the treatments page.
 *
 * @return string
 */
function pumppress_sites_practice_treatment_rows() {
	$out = array();
	foreach ( pumppress_sites_practice_treatments() as $t ) {
		/* translators: %s: treatment name in lower case. */
		$book = sprintf( __( 'Book %s', 'pumpmedya-sites' ), mb_strtolower( $t['title'] ) );

		$middle = pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( $t['group'], 'teal' ),
				pumppress_sites_heading( $t['title'], 3 ),
				pumppress_sites_paragraph( pumppress_sites_text( $t['blurb'] ), 'muted', '' ),
				pumppress_sites_buttons( array( pumppress_sites_practice_button( $book, pumppress_sites_practice_url( 'contact' ), 'line' ) ), '30' ),
			)
		);

		$meta = '<!-- wp:group {"className":"bramble-meta","style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group bramble-meta">'
			. pumppress_sites_join(
				array(
					pumppress_sites_practice_p( pumppress_sites_text( $t['price'] ), array( 'color' => 'teal', 'family' => 'display', 'fs' => '24px', 'weight' => '500', 'lh' => '1.2', 'align' => 'right' ) ),
					pumppress_sites_practice_p( pumppress_sites_text( $t['time'] ), array( 'color' => 'subtle', 'fs' => '13px', 'weight' => '600', 'ls' => '0.04em', 'tt' => 'uppercase', 'align' => 'right' ) ),
				)
			)
			. "</div>\n<!-- /wp:group -->";

		$columns = '<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|50"}}}} -->' . "\n"
			. '<div class="wp-block-columns are-vertically-aligned-center">'
			. '<!-- wp:column {"verticalAlignment":"center","width":"24%"} -->' . "\n" . '<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:24%">' . pumppress_sites_practice_image( $t['img'], $t['title'], '4/3', '18px' ) . "</div>\n<!-- /wp:column -->\n\n"
			. '<!-- wp:column {"verticalAlignment":"center","width":"56%"} -->' . "\n" . '<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:56%">' . $middle . "</div>\n<!-- /wp:column -->\n\n"
			. '<!-- wp:column {"verticalAlignment":"center","width":"20%"} -->' . "\n" . '<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:20%">' . $meta . "</div>\n<!-- /wp:column -->"
			. "</div>\n<!-- /wp:columns -->";

		$out[] = '<!-- wp:group {"style":{"border":{"bottom":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"26px","bottom":"26px"}}},"layout":{"type":"default"},"anchor":"' . $t['slug'] . '"} -->' . "\n"
			. '<div class="wp-block-group" id="' . esc_attr( $t['slug'] ) . '" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-style:solid;border-bottom-width:1px;padding-top:26px;padding-bottom:26px">' . $columns . "</div>\n<!-- /wp:group -->";
	}

	return implode( "\n\n", $out );
}

/**
 * Smile gallery: picture cards with the caption on the picture.
 *
 * @return string
 */
function pumppress_sites_practice_smile_cards() {
	$out = array();
	foreach ( pumppress_sites_practice_smiles() as $smile ) {
		$out[] = "<!-- wp:image {\"aspectRatio\":\"4/3\",\"scale\":\"cover\",\"sizeSlug\":\"full\",\"linkDestination\":\"none\",\"className\":\"bramble-gal\",\"style\":{\"border\":{\"radius\":\"18px\"}}} -->\n"
			. '<figure class="wp-block-image size-full has-custom-border bramble-gal"><img src="' . esc_url( pumppress_sites_asset_url( 'practice', 'images/' . $smile[1] ) ) . '" alt="' . esc_attr( $smile[0] ) . '" style="border-radius:18px;aspect-ratio:4/3;object-fit:cover"/><figcaption class="wp-element-caption">' . pumppress_sites_text( $smile[0] ) . "</figcaption></figure>\n<!-- /wp:image -->";
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '16rem', '50', '16px' );
}

/**
 * Contact details: label and value pairs.
 *
 * @return string
 */
function pumppress_sites_practice_details() {
	$pairs = array(
		array( __( 'Phone', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_practice_phone_href() ) . '">' . pumppress_sites_text( pumppress_sites_practice_phone() ) . '</a>' ),
		array( __( 'Email', 'pumpmedya-sites' ), '<a href="mailto:' . esc_attr( pumppress_sites_practice_email() ) . '">' . pumppress_sites_text( pumppress_sites_practice_email() ) . '</a>' ),
		array( __( 'Address', 'pumpmedya-sites' ), pumppress_sites_text( __( '12 Quarry Street, Guildford GU1 3UY. Two minutes from the High Street, parking on Sydenham Road.', 'pumpmedya-sites' ) ) ),
	);

	$out = array();
	foreach ( $pairs as $pair ) {
		$out[] = '<!-- wp:group {"style":{"spacing":{"blockGap":"2px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group">'
			. pumppress_sites_practice_p( pumppress_sites_text( $pair[0] ), array( 'color' => 'subtle', 'fs' => '12px', 'weight' => '600', 'ls' => '0.08em', 'tt' => 'uppercase' ) ) . "\n\n"
			. pumppress_sites_paragraph( $pair[1], '', '' )
			. "</div>\n<!-- /wp:group -->";
	}

	return '<!-- wp:group {"className":"bramble-details","style":{"spacing":{"blockGap":"14px","margin":{"top":"var:preset|spacing|40"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group bramble-details" style="margin-top:var(--wp--preset--spacing--40)">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * Opening hours table.
 *
 * @return string
 */
function pumppress_sites_practice_hours_table() {
	$body = '';
	foreach ( pumppress_sites_practice_hours() as $row ) {
		$body .= '<tr><td>' . pumppress_sites_text( $row[0] ) . '</td><td class="has-text-align-right" data-align="right">' . pumppress_sites_text( $row[1] ) . '</td></tr>';
	}

	return '<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--50)"><!-- wp:table {"className":"bramble-hours"} -->' . "\n"
		. '<figure class="wp-block-table bramble-hours"><table class="has-fixed-layout"><tbody>' . $body . "</tbody></table></figure>\n<!-- /wp:table --></div>\n<!-- /wp:group -->";
}

/**
 * Appointment request card for the contact page.
 *
 * @return string
 */
function pumppress_sites_practice_request_card() {
	/* translators: %s: phone number. */
	$call = sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_practice_phone() );

	return '<!-- wp:group {"style":{"border":{"radius":"18px"},"spacing":{"padding":{"top":"28px","bottom":"28px","left":"28px","right":"28px"},"blockGap":"14px"}},"backgroundColor":"surface","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group has-surface-background-color has-background" style="border-radius:18px;padding-top:28px;padding-right:28px;padding-bottom:28px;padding-left:28px">'
		. pumppress_sites_join(
			array(
				pumppress_sites_practice_heading( pumppress_sites_text( __( 'Request an appointment', 'pumpmedya-sites' ) ), 3 ),
				pumppress_sites_paragraph( pumppress_sites_text( __( 'Phone or email us and tell us what it is about:', 'pumpmedya-sites' ) ), 'muted', '' ),
				pumppress_sites_practice_ticks(
					array(
						__( 'New patient examination', 'pumpmedya-sites' ),
						__( 'Hygiene appointment', 'pumpmedya-sites' ),
						__( 'Invisalign consultation (free)', 'pumpmedya-sites' ),
						__( 'Implant consultation', 'pumpmedya-sites' ),
						__( 'Whitening', 'pumpmedya-sites' ),
						__( 'Emergency: pain or break', 'pumpmedya-sites' ),
						__( 'Something else', 'pumpmedya-sites' ),
					),
					'muted',
					'small'
				),
				pumppress_sites_paragraph( pumppress_sites_text( __( 'Add your preferred days and times, for example weekday mornings, not Fridays.', 'pumpmedya-sites' ) ), 'muted', 'small' ),
				pumppress_sites_buttons(
					array(
						pumppress_sites_practice_button( $call, pumppress_sites_practice_phone_href(), 'teal' ),
						pumppress_sites_practice_button( __( 'Email us', 'pumpmedya-sites' ), 'mailto:' . pumppress_sites_practice_email(), 'line' ),
					),
					'30'
				),
				pumppress_sites_paragraph( pumppress_sites_text( __( 'We call back within one working day to confirm. Emergencies: phone before 10:00.', 'pumpmedya-sites' ) ), 'subtle', 'x-small' ),
			)
		)
		. "</div>\n<!-- /wp:group -->";
}

/**
 * The booking card on the hero seam.
 *
 * @return string
 */
function pumppress_sites_practice_book_card() {
	$slots    = array(
		__( 'Tomorrow 9:20', 'pumpmedya-sites' ),
		__( 'Tomorrow 14:40', 'pumpmedya-sites' ),
		__( 'Thu 11:00', 'pumpmedya-sites' ),
	);
	$selected = 1;

	$cells = array();
	foreach ( $slots as $index => $slot ) {
		$on    = $selected === $index;
		$text  = pumppress_sites_practice_p( pumppress_sites_text( $slot ), array( 'fs' => '13px', 'weight' => '600', 'align' => 'center' ) );
		$cells[] = $on
			? '<!-- wp:group {"style":{"border":{"radius":"10px","width":"1.5px","style":"solid","color":"var:preset|color|teal"},"spacing":{"padding":{"top":"8px","bottom":"8px"}}},"backgroundColor":"teal","textColor":"base","layout":{"type":"default"}} -->' . "\n"
				. '<div class="wp-block-group has-border-color has-base-color has-teal-background-color has-text-color has-background" style="border-color:var(--wp--preset--color--teal);border-style:solid;border-width:1.5px;border-radius:10px;padding-top:8px;padding-bottom:8px">' . $text . "</div>\n<!-- /wp:group -->"
			: '<!-- wp:group {"style":{"border":{"radius":"10px","width":"1.5px","style":"solid","color":"var:preset|color|line"},"spacing":{"padding":{"top":"8px","bottom":"8px"}}},"layout":{"type":"default"}} -->' . "\n"
				. '<div class="wp-block-group has-border-color" style="border-color:var(--wp--preset--color--line);border-style:solid;border-width:1.5px;border-radius:10px;padding-top:8px;padding-bottom:8px">' . $text . "</div>\n<!-- /wp:group -->";
	}

	/* translators: %s: appointment slot, for example "Tomorrow 14:40". */
	$book = sprintf( __( 'Book %s', 'pumpmedya-sites' ), $slots[ $selected ] );

	$grid = '<!-- wp:group {"className":"bramble-slots","style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":null}} -->' . "\n"
		. '<div class="wp-block-group bramble-slots">' . implode( "\n\n", $cells ) . "</div>\n<!-- /wp:group -->";

	return '<!-- wp:group {"className":"bramble-book","style":{"border":{"radius":"18px"},"spacing":{"padding":{"top":"22px","bottom":"22px","left":"24px","right":"24px"},"blockGap":"6px"}},"backgroundColor":"base","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group bramble-book has-base-background-color has-background" style="border-radius:18px;padding-top:22px;padding-right:24px;padding-bottom:22px;padding-left:24px">'
		. pumppress_sites_join(
			array(
				pumppress_sites_practice_p( pumppress_sites_text( __( 'Next available', 'pumpmedya-sites' ) ), array( 'family' => 'display', 'fs' => '22px', 'weight' => '500', 'lh' => '1.2' ) ),
				pumppress_sites_paragraph( pumppress_sites_text( __( 'New patient examination, 45 minutes, £85.', 'pumpmedya-sites' ) ), 'muted', 'small' ),
				$grid,
				'<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->' . "\n"
					. '<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--30)">' . pumppress_sites_practice_button( $book, pumppress_sites_practice_url( 'contact' ), 'teal' ) . "</div>\n<!-- /wp:buttons -->",
			)
		)
		. "</div>\n<!-- /wp:group -->";
}
