<?php
/**
 * Hartley & Sons: content and site specific sections used by the Foreman patterns.
 *
 * Generic pieces (sections, headings, buttons, grids, columns, images) come
 * from the shared library in includes/blocks.php; this file holds only the
 * Foreman content and its colour choices. Everything returns block markup in
 * the form the block editor saves, so a page opened and saved in the editor
 * without changes keeps the same content. Text is translatable and escaped
 * here; the patterns print the result.
 *
 * Hartley & Sons is a fictional business. Every name, price and review is
 * invented for the demo.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

if ( function_exists( 'pumppress_sites_foreman_hero' ) ) {
	return;
}

/**
 * Phone number shown on the site.
 *
 * @return string
 */
function pumppress_sites_foreman_phone() {
	return '020 8364 0192';
}

/**
 * Phone link.
 *
 * @return string
 */
function pumppress_sites_foreman_phone_href() {
	return 'tel:+442083640192';
}

/**
 * WhatsApp link.
 *
 * @return string
 */
function pumppress_sites_foreman_whatsapp() {
	return 'https://wa.me/447700900123';
}

/**
 * Office email address.
 *
 * @return string
 */
function pumppress_sites_foreman_email() {
	return 'office@hartleyandsons.example';
}

/**
 * URL of an imported Foreman page.
 *
 * @param string $page Page slug from site.json.
 * @return string
 */
function pumppress_sites_foreman_url( $page ) {
	return pumppress_sites_page_url( 'foreman', $page );
}

/**
 * URL of a Foreman image.
 *
 * @param string $file File name in images/.
 * @return string
 */
function pumppress_sites_foreman_img( $file ) {
	return pumppress_sites_asset_url( 'foreman', 'images/' . $file );
}

/**
 * Years trading (since 1994).
 *
 * @return string
 */
function pumppress_sites_foreman_years() {
	return (string) ( (int) gmdate( 'Y' ) - 1994 );
}

/**
 * Registrations shown as trust badges.
 *
 * @return string[]
 */
function pumppress_sites_foreman_registrations() {
	return array(
		__( 'Gas Safe 512004', 'pumpmedya-sites' ),
		__( 'NICEIC approved', 'pumpmedya-sites' ),
		__( 'TrustMark', 'pumpmedya-sites' ),
		__( 'Checkatrade 9.8', 'pumpmedya-sites' ),
	);
}

/**
 * Foreman button styles on top of the shared button.
 *
 * @param string $text  Label.
 * @param string $url   Link.
 * @param string $style orange, ink (charcoal), line (charcoal outline) or ghost (white outline on dark).
 * @return string
 */
function pumppress_sites_foreman_button( $text, $url, $style = 'orange' ) {
	$styles = array(
		'orange' => array(),
		'ink'    => array(
			'background' => 'contrast',
			'color'      => 'base',
		),
		'line'   => array( 'outline' => true ),
		'ghost'  => array(
			'color'   => 'base',
			'outline' => true,
			'border'  => '#ffffff',
		),
	);

	return pumppress_sites_button( $text, $url, isset( $styles[ $style ] ) ? $styles[ $style ] : array() );
}

/**
 * "Call 020 ..." label.
 *
 * @return string
 */
function pumppress_sites_foreman_call_label() {
	/* translators: %s: phone number. */
	return sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_foreman_phone() );
}

/**
 * Eyebrow in the display font.
 *
 * @param string $text  Text.
 * @param string $color Palette slug.
 * @return string
 */
function pumppress_sites_foreman_eyebrow( $text, $color = 'accent-deep' ) {
	return '<!-- wp:paragraph {"style":{"typography":{"fontSize":"14px","textTransform":"uppercase","letterSpacing":"0.12em","fontWeight":"700"}},"textColor":"' . $color . '","fontFamily":"display"} -->' . "\n"
		. '<p class="has-' . $color . '-color has-text-color has-display-font-family" style="font-size:14px;font-weight:700;letter-spacing:0.12em;text-transform:uppercase">' . pumppress_sites_text( $text ) . "</p>\n<!-- /wp:paragraph -->";
}

/**
 * Eyebrow, heading and lead.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   Heading.
 * @param string $lead    Lead or ''.
 * @return string
 */
function pumppress_sites_foreman_intro( $eyebrow, $title, $lead = '' ) {
	return pumppress_sites_join(
		array(
			pumppress_sites_foreman_eyebrow( $eyebrow ),
			pumppress_sites_heading( $title ),
			$lead ? pumppress_sites_lead( $lead ) : '',
		)
	);
}

/**
 * Charcoal page header for inner pages.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   H1.
 * @param string $lead    Lead.
 * @return string
 */
function pumppress_sites_foreman_page_header( $eyebrow, $title, $lead ) {
	$inner = pumppress_sites_join(
		array(
			pumppress_sites_foreman_eyebrow( $eyebrow, 'accent' ),
			pumppress_sites_heading( $title, 1 ),
			pumppress_sites_lead( $lead, 'on-dark' ),
		)
	);

	return '<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"contrast","textColor":"base","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull has-base-color has-contrast-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">'
		. "<!-- wp:group {\"align\":\"wide\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group alignwide\">" . $inner . "</div>\n<!-- /wp:group -->"
		. "</div>\n<!-- /wp:group -->";
}

/**
 * Image block for a Foreman image.
 *
 * @param string $file   File in images/.
 * @param string $alt    Alt text.
 * @param string $ratio  Aspect ratio.
 * @param string $radius Border radius or ''.
 * @return string
 */
function pumppress_sites_foreman_image( $file, $alt, $ratio = '4/3', $radius = '' ) {
	return pumppress_sites_image( 'foreman', $file, $alt, $ratio, $radius );
}

/**
 * Orange closing band with a call button.
 *
 * @param string $title Heading.
 * @return string
 */
function pumppress_sites_foreman_band( $title ) {
	$heading = "<!-- wp:heading {\"style\":{\"typography\":{\"fontSize\":\"clamp(2rem, 4.5vw, 3.5rem)\"}}} -->\n<h2 class=\"wp-block-heading\" style=\"font-size:clamp(2rem, 4.5vw, 3.5rem)\">" . pumppress_sites_text( $title ) . "</h2>\n<!-- /wp:heading -->";

	$inner = '<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->' . "\n"
		. '<div class="wp-block-group alignwide">' . $heading . "\n\n"
		. pumppress_sites_buttons( array( pumppress_sites_foreman_button( pumppress_sites_foreman_call_label(), pumppress_sites_foreman_phone_href(), 'ink' ) ), '0' )
		. "</div>\n<!-- /wp:group -->";

	return '<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"accent","textColor":"base","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull has-base-color has-accent-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">' . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Hazard tape stripe, used once under the hero.
 *
 * @return string
 */
function pumppress_sites_foreman_tape() {
	return '<!-- wp:group {"align":"full","style":{"color":{"gradient":"repeating-linear-gradient(135deg,#ffd400 0 22px,#1c1f24 22px 44px)"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group alignfull has-background" style="background:repeating-linear-gradient(135deg,#ffd400 0 22px,#1c1f24 22px 44px);margin-top:0;margin-bottom:0"><!-- wp:spacer {"height":"14px"} -->' . "\n"
		. '<div style="height:14px" aria-hidden="true" class="wp-block-spacer"></div>' . "\n<!-- /wp:spacer --></div>\n<!-- /wp:group -->";
}

/**
 * The services.
 *
 * @return array<int, array<string, string>>
 */
function pumppress_sites_foreman_services() {
	return array(
		array(
			'slug'  => 'kitchens',
			'title' => __( 'Kitchen fitting', 'pumpmedya-sites' ),
			'blurb' => __( 'Supply and fit, or fit only. Units, worktops, plumbing, electrics and tiling by one team, one schedule.', 'pumpmedya-sites' ),
			'from'  => __( 'from £4,800', 'pumpmedya-sites' ),
			'days'  => __( '5 to 8 days', 'pumpmedya-sites' ),
			'img'   => 'svc-kitchens.svg',
		),
		array(
			'slug'  => 'bathrooms',
			'title' => __( 'Bathrooms and wet rooms', 'pumpmedya-sites' ),
			'blurb' => __( 'Full strip-out to finished room. Tanking, underfloor heating, walk-in showers, level access.', 'pumpmedya-sites' ),
			'from'  => __( 'from £5,900', 'pumpmedya-sites' ),
			'days'  => __( '6 to 9 days', 'pumpmedya-sites' ),
			'img'   => 'svc-bathrooms.svg',
		),
		array(
			'slug'  => 'extensions',
			'title' => __( 'Extensions and lofts', 'pumpmedya-sites' ),
			'blurb' => __( 'Rear and side extensions, loft conversions, structural openings. Drawings, building control and the build.', 'pumpmedya-sites' ),
			'from'  => __( 'from £38,000', 'pumpmedya-sites' ),
			'days'  => __( '8 to 14 weeks', 'pumpmedya-sites' ),
			'img'   => 'svc-extensions.svg',
		),
		array(
			'slug'  => 'electrical',
			'title' => __( 'Electrical', 'pumpmedya-sites' ),
			'blurb' => __( 'Rewires, consumer units, EV chargers, EICR certificates. NICEIC approved, certificates issued same day.', 'pumpmedya-sites' ),
			'from'  => __( 'from £180', 'pumpmedya-sites' ),
			'days'  => __( 'same week', 'pumpmedya-sites' ),
			'img'   => 'svc-electrical.svg',
		),
		array(
			'slug'  => 'plumbing',
			'title' => __( 'Plumbing and heating', 'pumpmedya-sites' ),
			'blurb' => __( 'Boiler swaps, radiators, leaks, tanks. Gas Safe registered. Emergency call-out within 2 hours in EN postcodes.', 'pumpmedya-sites' ),
			'from'  => __( 'from £95', 'pumpmedya-sites' ),
			'days'  => __( 'same day', 'pumpmedya-sites' ),
			'img'   => 'svc-plumbing.svg',
		),
		array(
			'slug'  => 'roofing',
			'title' => __( 'Roofing and guttering', 'pumpmedya-sites' ),
			'blurb' => __( 'Flat roofs, tile repairs, fascias, soffits and gutters. Photos before and after every job.', 'pumpmedya-sites' ),
			'from'  => __( 'from £240', 'pumpmedya-sites' ),
			'days'  => __( '1 to 3 days', 'pumpmedya-sites' ),
			'img'   => 'svc-roofing.svg',
		),
	);
}

/**
 * A small uppercase line in the display font.
 *
 * @param string $text   Text.
 * @param string $color  Palette slug.
 * @param string $size   Font size.
 * @param string $weight Font weight.
 * @param string $align  Text alignment, '' or 'right'.
 * @return string
 */
function pumppress_sites_foreman_label( $text, $color = 'subtle', $size = '13px', $weight = '700', $align = '' ) {
	$right = 'right' === $align;
	return '<!-- wp:paragraph {"style":{"typography":{"fontSize":"' . $size . '","textTransform":"uppercase","letterSpacing":"0.08em","fontWeight":"' . $weight . '"' . ( $right ? ',"textAlign":"right"' : '' ) . '}},"textColor":"' . $color . '","fontFamily":"display"} -->' . "\n"
		. '<p class="' . ( $right ? 'has-text-align-right ' : '' ) . 'has-' . $color . '-color has-text-color has-display-font-family" style="font-size:' . $size . ';font-weight:' . $weight . ';letter-spacing:0.08em;text-transform:uppercase">' . pumppress_sites_text( $text ) . "</p>\n<!-- /wp:paragraph -->";
}

/**
 * Service cards for the home page.
 *
 * @return string
 */
function pumppress_sites_foreman_service_cards() {
	$out = array();
	foreach ( pumppress_sites_foreman_services() as $service ) {
		$link = pumppress_sites_foreman_url( 'services' ) . '#' . $service['slug'];

		$meta = '<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->' . "\n"
			. '<div class="wp-block-group">'
			. pumppress_sites_foreman_label( $service['from'], 'accent-deep', '13px', '800' ) . "\n\n"
			. pumppress_sites_foreman_label( $service['days'] )
			. "</div>\n<!-- /wp:group -->";

		$body = '<!-- wp:group {"style":{"spacing":{"padding":{"top":"20px","bottom":"24px","left":"22px","right":"22px"},"blockGap":"10px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group" style="padding-top:20px;padding-right:22px;padding-bottom:24px;padding-left:22px">'
			. "<!-- wp:heading {\"level\":3} -->\n<h3 class=\"wp-block-heading\"><a href=\"" . esc_url( $link ) . '">' . pumppress_sites_text( $service['title'] ) . "</a></h3>\n<!-- /wp:heading -->\n\n"
			. pumppress_sites_paragraph( pumppress_sites_text( $service['blurb'] ) ) . "\n\n"
			. $meta
			. "</div>\n<!-- /wp:group -->";

		$out[] = '<!-- wp:group {"className":"foreman-card","style":{"border":{"radius":"6px"},"spacing":{"blockGap":"0"}},"backgroundColor":"surface","layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group foreman-card has-surface-background-color has-background" style="border-radius:6px">'
			. pumppress_sites_foreman_image( $service['img'], $service['title'], '4/3', '6px 6px 0 0' ) . "\n\n" . $body
			. "</div>\n<!-- /wp:group -->";
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '19rem', '50', '18px' );
}

/**
 * Service rows for the services page: photo, text and price per trade.
 *
 * @return string
 */
function pumppress_sites_foreman_service_rows() {
	$out = array();
	foreach ( pumppress_sites_foreman_services() as $service ) {
		$lower = function_exists( 'mb_strtolower' ) ? mb_strtolower( $service['title'] ) : strtolower( $service['title'] );
		/* translators: %s: service name in lower case. */
		$quote = sprintf( __( 'Get a quote for %s', 'pumpmedya-sites' ), $lower );

		$text = pumppress_sites_join(
			array(
				pumppress_sites_heading( $service['title'], 3 ),
				pumppress_sites_paragraph( pumppress_sites_text( $service['blurb'] ), 'muted', '' ),
				pumppress_sites_buttons( array( pumppress_sites_foreman_button( $quote, pumppress_sites_foreman_url( 'contact' ), 'line' ) ), '30' ),
			)
		);

		$meta = pumppress_sites_join(
			array(
				pumppress_sites_foreman_label( $service['from'], 'accent', '22px', '800', 'right' ),
				pumppress_sites_foreman_label( $service['days'], 'subtle', '14px', '700', 'right' ),
			)
		);

		$columns = '<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"28px","left":"28px"}}}} -->' . "\n"
			. '<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"26%"} -->' . "\n"
			. '<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:26%">' . pumppress_sites_foreman_image( $service['img'], $service['title'], '4/3', '6px' ) . "</div>\n<!-- /wp:column -->\n\n"
			. '<!-- wp:column {"verticalAlignment":"center","width":"54%"} -->' . "\n"
			. '<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:54%">' . $text . "</div>\n<!-- /wp:column -->\n\n"
			. '<!-- wp:column {"verticalAlignment":"center","width":"20%"} -->' . "\n"
			. '<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:20%">' . $meta . "</div>\n<!-- /wp:column --></div>\n<!-- /wp:columns -->";

		$out[] = '<!-- wp:group {"style":{"border":{"bottom":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"26px","bottom":"26px"}}},"layout":{"type":"default"},"anchor":"' . $service['slug'] . '"} -->' . "\n"
			. '<div class="wp-block-group" id="' . esc_attr( $service['slug'] ) . '" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-style:solid;border-bottom-width:1px;padding-top:26px;padding-bottom:26px">' . $columns . "</div>\n<!-- /wp:group -->";
	}

	return implode( "\n\n", $out );
}

/**
 * The projects.
 *
 * @return array<int, array<string, string>>
 */
function pumppress_sites_foreman_projects() {
	return array(
		array(
			'title' => __( 'Rear extension, Winchmore Hill', 'pumpmedya-sites' ),
			'weeks' => __( '11 weeks', 'pumpmedya-sites' ),
			'img'   => 'work-extension.svg',
		),
		array(
			'title' => __( 'Shaker kitchen, Palmers Green', 'pumpmedya-sites' ),
			'weeks' => __( '7 days', 'pumpmedya-sites' ),
			'img'   => 'work-kitchen.svg',
		),
		array(
			'title' => __( 'Wet room, Enfield Town', 'pumpmedya-sites' ),
			'weeks' => __( '8 days', 'pumpmedya-sites' ),
			'img'   => 'work-wetroom.svg',
		),
		array(
			'title' => __( 'Loft bedroom and en-suite, Southgate', 'pumpmedya-sites' ),
			'weeks' => __( '9 weeks', 'pumpmedya-sites' ),
			'img'   => 'work-loft.svg',
		),
		array(
			'title' => __( 'Full rewire, Edmonton', 'pumpmedya-sites' ),
			'weeks' => __( '4 days', 'pumpmedya-sites' ),
			'img'   => 'work-rewire.svg',
		),
		array(
			'title' => __( 'New roof, Bush Hill Park', 'pumpmedya-sites' ),
			'weeks' => __( '6 days', 'pumpmedya-sites' ),
			'img'   => 'work-roof.svg',
		),
	);
}

/**
 * Project photo cards: photo with the job and how long it took underneath.
 *
 * @param int $count Number of projects from the top.
 * @return string
 */
function pumppress_sites_foreman_project_cards( $count = 6 ) {
	$out = array();
	foreach ( array_slice( pumppress_sites_foreman_projects(), 0, $count ) as $project ) {
		$caption = '<!-- wp:group {"style":{"spacing":{"padding":{"top":"14px","bottom":"14px","left":"16px","right":"16px"},"blockGap":"12px"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->' . "\n"
			. '<div class="wp-block-group" style="padding-top:14px;padding-right:16px;padding-bottom:14px;padding-left:16px">'
			. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"14px","textTransform":"uppercase","letterSpacing":"0.06em"}},"textColor":"base","fontFamily":"display"} -->' . "\n"
			. '<p class="has-base-color has-text-color has-display-font-family" style="font-size:14px;letter-spacing:0.06em;text-transform:uppercase">' . pumppress_sites_text( $project['title'] ) . "</p>\n<!-- /wp:paragraph -->\n\n"
			. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"14px","textTransform":"uppercase","letterSpacing":"0.06em","fontWeight":"700"}},"textColor":"hi","fontFamily":"display"} -->' . "\n"
			. '<p class="has-hi-color has-text-color has-display-font-family" style="font-size:14px;font-weight:700;letter-spacing:0.06em;text-transform:uppercase">' . pumppress_sites_text( $project['weeks'] ) . "</p>\n<!-- /wp:paragraph -->"
			. "</div>\n<!-- /wp:group -->";

		$out[] = '<!-- wp:group {"className":"foreman-card","style":{"border":{"radius":"6px"},"spacing":{"blockGap":"0"}},"backgroundColor":"contrast","layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group foreman-card has-contrast-background-color has-background" style="border-radius:6px">'
			. pumppress_sites_foreman_image( $project['img'], $project['title'], '4/3', '6px 6px 0 0' ) . "\n\n" . $caption
			. "</div>\n<!-- /wp:group -->";
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '19rem', '50', '14px' );
}

/**
 * The reviews.
 *
 * @return array<int, array{0: string, 1: string}> Text, name and place.
 */
function pumppress_sites_foreman_reviews() {
	return array(
		array( __( 'They turned up when they said, every day, and left the place clean. The extension came in on the quote.', 'pumpmedya-sites' ), __( 'Sarah M., Winchmore Hill', 'pumpmedya-sites' ) ),
		array( __( 'Wet room done in eight days. Photos every evening so we knew exactly where things were.', 'pumpmedya-sites' ), __( 'Deniz K., Enfield Town', 'pumpmedya-sites' ) ),
		array( __( 'Third job with Hartley. Same lads, same standard. That is why we keep calling.', 'pumpmedya-sites' ), __( 'James O., Southgate', 'pumpmedya-sites' ) ),
	);
}

/**
 * Charcoal review cards.
 *
 * @return string
 */
function pumppress_sites_foreman_review_cards() {
	$out = array();
	foreach ( pumppress_sites_foreman_reviews() as $review ) {
		$out[] = '<!-- wp:group {"style":{"border":{"radius":"6px"},"spacing":{"padding":{"top":"26px","bottom":"26px","left":"26px","right":"26px"},"blockGap":"14px"}},"backgroundColor":"contrast","textColor":"base","layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group has-base-color has-contrast-background-color has-text-color has-background" style="border-radius:6px;padding-top:26px;padding-right:26px;padding-bottom:26px;padding-left:26px">'
			. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"18px","letterSpacing":"2px"}},"textColor":"hi"} -->' . "\n" . '<p class="has-hi-color has-text-color" style="font-size:18px;letter-spacing:2px">★★★★★</p>' . "\n<!-- /wp:paragraph -->\n\n"
			. '<!-- wp:paragraph {"textColor":"base"} -->' . "\n" . '<p class="has-base-color has-text-color">' . pumppress_sites_text( $review[0] ) . "</p>\n<!-- /wp:paragraph -->\n\n"
			. pumppress_sites_foreman_label( $review[1], 'on-dark-soft', '12px', '400' ) . "\n"
			. "</div>\n<!-- /wp:group -->";
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '17rem', '50', '18px' );
}

/**
 * Registration badges: outlined chips.
 *
 * @param string[] $extra Extra badge labels.
 * @return string
 */
function pumppress_sites_foreman_trust( array $extra = array() ) {
	$out = array();
	foreach ( array_merge( pumppress_sites_foreman_registrations(), $extra ) as $label ) {
		$out[] = '<!-- wp:group {"style":{"border":{"color":"var:preset|color|contrast","width":"2px","style":"solid","radius":"4px"},"spacing":{"padding":{"top":"10px","bottom":"10px","left":"14px","right":"14px"}}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group has-border-color" style="border-color:var(--wp--preset--color--contrast);border-style:solid;border-width:2px;border-radius:4px;padding-top:10px;padding-right:14px;padding-bottom:10px;padding-left:14px">'
			. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"13px","textTransform":"uppercase","letterSpacing":"0.08em","fontWeight":"700","lineHeight":"1.55"}},"fontFamily":"display"} -->' . "\n"
			. '<p class="has-display-font-family" style="font-size:13px;font-weight:700;letter-spacing:0.08em;line-height:1.55;text-transform:uppercase">' . pumppress_sites_text( $label ) . "</p>\n<!-- /wp:paragraph -->"
			. "</div>\n<!-- /wp:group -->";
	}

	return '<!-- wp:group {"style":{"spacing":{"blockGap":"12px","margin":{"top":"28px"}}},"layout":{"type":"flex","flexWrap":"wrap"}} -->' . "\n"
		. '<div class="wp-block-group" style="margin-top:28px">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * The four steps.
 *
 * @return array<int, array{0: string, 1: string}>
 */
function pumppress_sites_foreman_steps() {
	return array(
		array( __( 'Call or message', 'pumpmedya-sites' ), __( 'Tell us what you need. We book a visit within two working days, usually sooner.', 'pumpmedya-sites' ) ),
		array( __( 'Fixed written quote', 'pumpmedya-sites' ), __( 'Itemised, valid for 30 days. The price you sign is the price you pay unless you change the job.', 'pumpmedya-sites' ) ),
		array( __( 'Dated schedule', 'pumpmedya-sites' ), __( 'Start date, finish date, who is on site each day. Photos every evening in your WhatsApp.', 'pumpmedya-sites' ) ),
		array( __( 'Walk-through and guarantee', 'pumpmedya-sites' ), __( 'We walk the job with you before the final invoice. 10-year guarantee on structural work, 2 years on everything else.', 'pumpmedya-sites' ) ),
	);
}

/**
 * Numbered steps under a charcoal rule.
 *
 * @return string
 */
function pumppress_sites_foreman_steps_grid() {
	$steps = pumppress_sites_foreman_steps();
	$last  = count( $steps ) - 1;
	$out   = array();
	foreach ( $steps as $index => $step ) {
		$number = '<!-- wp:paragraph {"style":{"typography":{"fontSize":"48px","fontWeight":"800","lineHeight":"1"}},"textColor":"accent","fontFamily":"display"} -->' . "\n"
			. '<p class="has-accent-color has-text-color has-display-font-family" style="font-size:48px;font-weight:800;line-height:1">' . pumppress_sites_text( sprintf( '%02d', $index + 1 ) ) . "</p>\n<!-- /wp:paragraph -->";

		$border_attr  = '"border":{"top":{"color":"var:preset|color|contrast","style":"solid","width":"3px"}';
		$border_style = 'border-top-color:var(--wp--preset--color--contrast);border-top-style:solid;border-top-width:3px;';
		$class        = 'wp-block-group';
		$padding      = '"padding":{"top":"24px","right":"22px"}';
		$pad_style    = 'padding-top:24px;padding-right:22px';
		if ( $index < $last ) {
			$border_attr  .= ',"right":{"color":"var:preset|color|line","style":"solid","width":"1px"}';
			$border_style .= 'border-right-color:var(--wp--preset--color--line);border-right-style:solid;border-right-width:1px;';
		}
		$border_attr .= '}';

		$out[] = '<!-- wp:group {"className":"foreman-step","style":{' . $border_attr . ',"spacing":{' . $padding . ',"blockGap":"10px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="' . $class . ' foreman-step" style="' . $border_style . $pad_style . '">'
			. pumppress_sites_join(
				array(
					$number,
					pumppress_sites_heading( $step[0], 3 ),
					pumppress_sites_paragraph( pumppress_sites_text( $step[1] ) ),
				)
			)
			. "</div>\n<!-- /wp:group -->";
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 4, '14rem', '50', '0px' );
}

/**
 * Three numbers on the about page.
 *
 * @return string
 */
function pumppress_sites_foreman_stats() {
	$out = array();
	foreach (
		array(
			array( '14', __( 'employed tradespeople', 'pumpmedya-sites' ) ),
			array( '68%', __( 'of jobs from repeat customers and referrals', 'pumpmedya-sites' ) ),
			array( __( '10 yr', 'pumpmedya-sites' ), __( 'structural guarantee, insurance backed', 'pumpmedya-sites' ) ),
		) as $stat
	) {
		$out[] = '<!-- wp:group {"style":{"spacing":{"blockGap":"4px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontSize":"44px","fontWeight":"800","lineHeight":"1"}},"textColor":"accent","fontFamily":"display"} -->' . "\n"
			. '<p class="has-accent-color has-text-color has-display-font-family" style="font-size:44px;font-weight:800;line-height:1">' . pumppress_sites_text( $stat[0] ) . "</p>\n<!-- /wp:paragraph -->\n\n"
			. pumppress_sites_paragraph( pumppress_sites_text( $stat[1] ), 'muted', '' ) . "</div>\n<!-- /wp:group -->";
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '9rem', '40', '16px' );
}

/**
 * Before and after: two photos side by side with a label each.
 *
 * @return string
 */
function pumppress_sites_foreman_before_after() {
	$side = function ( $label, $file, $alt ) {
		return pumppress_sites_join(
			array(
				pumppress_sites_pill( $label, 'contrast', 'base' ),
				pumppress_sites_foreman_image( $file, $alt, '16/10', '6px' ),
			)
		);
	};

	return '<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"18px","left":"18px"},"margin":{"top":"var:preset|spacing|50"}}}} -->' . "\n"
		. '<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--50)"><!-- wp:column -->' . "\n"
		. '<div class="wp-block-column">' . $side( __( 'Before', 'pumpmedya-sites' ), 'before.svg', __( 'Before the work', 'pumpmedya-sites' ) ) . "</div>\n<!-- /wp:column -->\n\n"
		. '<!-- wp:column -->' . "\n"
		. '<div class="wp-block-column">' . $side( __( 'After', 'pumpmedya-sites' ), 'after.svg', __( 'After the work', 'pumpmedya-sites' ) ) . "</div>\n<!-- /wp:column --></div>\n<!-- /wp:columns -->";
}

/**
 * Contact details list with an orange rule on the left of each item.
 *
 * @return string
 */
function pumppress_sites_foreman_contact_list() {
	$items = array(
		array( __( 'Phone', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_foreman_phone_href() ) . '">' . pumppress_sites_text( pumppress_sites_foreman_phone() ) . '</a>' ),
		array( __( 'WhatsApp', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_foreman_whatsapp() ) . '">' . pumppress_sites_text( __( 'Message us on WhatsApp', 'pumpmedya-sites' ) ) . '</a>' ),
		array( __( 'Email', 'pumpmedya-sites' ), '<a href="mailto:' . esc_attr( pumppress_sites_foreman_email() ) . '">' . pumppress_sites_text( pumppress_sites_foreman_email() ) . '</a>' ),
		array( __( 'Hours', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Mon to Fri 7:30 to 18:00, Sat 8:00 to 13:00', 'pumpmedya-sites' ) ) ),
		array( __( 'Yard', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Unit 4, Brimsdown Industrial Estate, Enfield EN3 7PX', 'pumpmedya-sites' ) ) ),
	);

	$out = array();
	foreach ( $items as $item ) {
		$out[] = '<!-- wp:group {"style":{"border":{"left":{"color":"var:preset|color|accent","style":"solid","width":"4px"}},"spacing":{"padding":{"left":"16px"},"blockGap":"2px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group" style="border-left-color:var(--wp--preset--color--accent);border-left-style:solid;border-left-width:4px;padding-left:16px">'
			. pumppress_sites_foreman_label( $item[0] ) . "\n\n"
			. pumppress_sites_paragraph( $item[1], '', '' )
			. "</div>\n<!-- /wp:group -->";
	}

	return '<!-- wp:group {"style":{"spacing":{"blockGap":"18px","margin":{"top":"28px"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group" style="margin-top:28px">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * Photo hero: full width cover with the text at the bottom left and the
 * proof points under the buttons.
 *
 * @return string
 */
function pumppress_sites_foreman_hero() {
	$proof = array();
	foreach (
		array(
			array( '4.9', __( '212 Google reviews', 'pumpmedya-sites' ) ),
			array( pumppress_sites_foreman_years(), __( 'years trading', 'pumpmedya-sites' ) ),
			array( __( '10 yr', 'pumpmedya-sites' ), __( 'structural guarantee', 'pumpmedya-sites' ) ),
		) as $fact
	) {
		$proof[] = '<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"bottom"}} -->' . "\n"
			. '<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontSize":"22px","fontWeight":"700","lineHeight":"1"}},"textColor":"hi","fontFamily":"display"} -->' . "\n"
			. '<p class="has-hi-color has-text-color has-display-font-family" style="font-size:22px;font-weight:700;line-height:1">' . pumppress_sites_text( $fact[0] ) . "</p>\n<!-- /wp:paragraph -->\n\n"
			. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"14px","textTransform":"uppercase","letterSpacing":"0.08em","lineHeight":"1"}},"textColor":"on-dark","fontFamily":"display"} -->' . "\n"
			. '<p class="has-on-dark-color has-text-color has-display-font-family" style="font-size:14px;letter-spacing:0.08em;line-height:1;text-transform:uppercase">' . pumppress_sites_text( $fact[1] ) . "</p>\n<!-- /wp:paragraph --></div>\n<!-- /wp:group -->";
	}

	$text = pumppress_sites_join(
		array(
			pumppress_sites_foreman_eyebrow( __( 'Enfield and North London · since 1994', 'pumpmedya-sites' ), 'hi' ),
			"<!-- wp:heading {\"level\":1,\"textColor\":\"base\",\"fontSize\":\"xxx-large\"} -->\n<h1 class=\"wp-block-heading has-base-color has-text-color has-xxx-large-font-size\">" . esc_html__( 'Kitchens, bathrooms and extensions', 'pumpmedya-sites' ) . ' <mark style="background-color:transparent" class="has-inline-color has-hi-color">' . esc_html__( 'done properly.', 'pumpmedya-sites' ) . "</mark></h1>\n<!-- /wp:heading -->",
			pumppress_sites_lead( __( 'Fixed written quotes. A dated schedule you can hold us to. Photos in your WhatsApp every evening. That is how we have kept the same customers for thirty years.', 'pumpmedya-sites' ), 'on-dark' ),
			pumppress_sites_buttons(
				array(
					pumppress_sites_foreman_button( pumppress_sites_foreman_call_label(), pumppress_sites_foreman_phone_href() ),
					pumppress_sites_foreman_button( __( 'Request a quote', 'pumpmedya-sites' ), pumppress_sites_foreman_url( 'contact' ), 'ghost' ),
				),
				'30'
			),
			'<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":"22px"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->' . "\n"
				. '<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--50)">' . implode( "\n\n", $proof ) . "</div>\n<!-- /wp:group -->",
		)
	);

	$gradient = 'linear-gradient(180deg,rgba(28,31,36,0.15) 0%,rgba(28,31,36,0.55) 55%,rgba(28,31,36,0.92) 100%)';
	$image    = esc_url( pumppress_sites_foreman_img( 'hero.svg' ) );

	return '<!-- wp:cover {"url":"' . $image . '","minHeight":86,"minHeightUnit":"vh","customGradient":"' . $gradient . '","contentPosition":"bottom left","align":"full","className":"foreman-hero","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-cover alignfull has-custom-content-position is-position-bottom-left foreman-hero" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);min-height:86vh"><img class="wp-block-cover__image-background" alt="" src="' . $image . '" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient" style="background:' . $gradient . '"></span><div class="wp-block-cover__inner-container">'
		. "<!-- wp:group {\"align\":\"wide\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group alignwide\">" . $text . "</div>\n<!-- /wp:group -->"
		. "</div></div>\n<!-- /wp:cover -->";
}
