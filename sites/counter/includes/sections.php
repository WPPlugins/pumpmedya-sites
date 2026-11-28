<?php
/**
 * Marmara Bakery: content and bakery specific sections used by the patterns.
 *
 * Generic pieces (sections, headings, buttons, grids, columns, images) come
 * from the shared library in includes/blocks.php; this file holds only the
 * Marmara Bakery content and its colour choices. Everything returns block
 * markup in the form the block editor saves, so a page opened and saved in
 * the editor without changes keeps the same content. Text is translatable
 * and escaped here; the patterns print the result.
 *
 * Marmara Bakery is a fictional business. Every person, price, address and
 * review is invented for the demo.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

if ( function_exists( 'pumppress_sites_counter_board' ) ) {
	return;
}

/**
 * Phone number shown on the site.
 *
 * @return string
 */
function pumppress_sites_counter_phone() {
	return '020 8363 7715';
}

/**
 * Phone link.
 *
 * @return string
 */
function pumppress_sites_counter_phone_href() {
	return 'tel:+442083637715';
}

/**
 * WhatsApp link used by the order buttons.
 *
 * @return string
 */
function pumppress_sites_counter_whatsapp() {
	return 'https://wa.me/447700900456';
}

/**
 * Email address.
 *
 * @return string
 */
function pumppress_sites_counter_email() {
	return 'hello@marmarabakery.example';
}

/**
 * Street address.
 *
 * @return string
 */
function pumppress_sites_counter_address() {
	return __( '218 Hertford Road, Enfield EN3 5BL', 'pumpmedya-sites' );
}

/**
 * URL of an imported Marmara Bakery page.
 *
 * @param string $page Page slug from site.json.
 * @return string
 */
function pumppress_sites_counter_url( $page ) {
	return pumppress_sites_page_url( 'counter', $page );
}

/**
 * Button styles on top of the shared button.
 *
 * @param string $text  Label.
 * @param string $url   Link.
 * @param string $style tomato (the default button), olive, butter or line (ink outline).
 * @return string
 */
function pumppress_sites_counter_button( $text, $url, $style = 'tomato' ) {
	$styles = array(
		'tomato' => array(),
		'olive'  => array(
			'background' => 'olive',
			'color'      => 'base',
		),
		'butter' => array(
			'background' => 'butter',
			'color'      => 'contrast',
		),
		'line'   => array( 'outline' => true ),
	);

	return pumppress_sites_button( $text, $url, isset( $styles[ $style ] ) ? $styles[ $style ] : array() );
}

/**
 * Image block for a Marmara Bakery image.
 *
 * @param string $file   File in images/.
 * @param string $alt    Alt text.
 * @param string $ratio  Aspect ratio.
 * @param string $radius Border radius or ''.
 * @return string
 */
function pumppress_sites_counter_image( $file, $alt, $ratio = '4/3', $radius = '' ) {
	return pumppress_sites_image( 'counter', $file, $alt, $ratio, $radius );
}

/**
 * Inline emphasis for headings: italic in the accent colour.
 *
 * @param string $text Text.
 * @return string Escaped inline HTML.
 */
function pumppress_sites_counter_em( $text ) {
	return '<mark style="background-color:transparent" class="has-inline-color has-accent-color"><em>' . pumppress_sites_text( $text ) . '</em></mark>';
}

/**
 * Olive page header for inner pages: butter eyebrow, H1 and lead.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   H1.
 * @param string $lead    Lead.
 * @return string
 */
function pumppress_sites_counter_page_header( $eyebrow, $title, $lead ) {
	$inner = pumppress_sites_join(
		array(
			pumppress_sites_eyebrow( $eyebrow, 'butter' ),
			pumppress_sites_heading( $title, 1 ),
			pumppress_sites_lead( $lead, 'on-olive' ),
		)
	);

	return '<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"olive","textColor":"base","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull has-base-color has-olive-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">'
		. "<!-- wp:group {\"align\":\"wide\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group alignwide\">" . $inner . "</div>\n<!-- /wp:group -->"
		. "</div>\n<!-- /wp:group -->";
}

/**
 * Tomato closing band with a button.
 *
 * @param string $title      Heading.
 * @param string $text       Line under the heading.
 * @param string $button     Button markup.
 * @return string
 */
function pumppress_sites_counter_band( $title, $text, $button ) {
	$left = "<!-- wp:group {\"style\":{\"spacing\":{\"blockGap\":\"var:preset|spacing|20\"}},\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group\">"
		. pumppress_sites_join(
			array(
				pumppress_sites_heading( $title ),
				pumppress_sites_paragraph( pumppress_sites_text( $text ), '', '' ),
			)
		)
		. "</div>\n<!-- /wp:group -->";

	$inner = '<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->' . "\n"
		. '<div class="wp-block-group alignwide">' . $left . "\n\n"
		. pumppress_sites_buttons( array( $button ), '0' )
		. "</div>\n<!-- /wp:group -->";

	return '<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"accent","textColor":"base","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull has-base-color has-accent-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">' . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Today's specials.
 *
 * @return array<int, array{0: string, 1: string, 2: string}> Day, dish, price.
 */
function pumppress_sites_counter_specials() {
	return array(
		array( __( 'Today', 'pumpmedya-sites' ), __( 'Spinach and feta gözleme', 'pumpmedya-sites' ), __( '£6.50', 'pumpmedya-sites' ) ),
		array( __( 'Weekend', 'pumpmedya-sites' ), __( 'Breakfast board for two', 'pumpmedya-sites' ), __( '£24', 'pumpmedya-sites' ) ),
		array( __( 'Pre-order', 'pumpmedya-sites' ), __( 'Baklava tray, 1 kg', 'pumpmedya-sites' ), __( '£28', 'pumpmedya-sites' ) ),
	);
}

/**
 * Today's board card: an olive card with the specials as a core table and a
 * pre-order button.
 *
 * @return string
 */
function pumppress_sites_counter_board() {
	$body = '';
	foreach ( pumppress_sites_counter_specials() as $row ) {
		$body .= '<tr><td>' . pumppress_sites_text( $row[0] ) . '</td><td>' . pumppress_sites_text( $row[1] ) . '</td><td class="has-text-align-right" data-align="right">' . pumppress_sites_text( $row[2] ) . '</td></tr>';
	}

	$inner = pumppress_sites_join(
		array(
			'<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px","textTransform":"uppercase","letterSpacing":"0.16em","fontWeight":"800"}},"textColor":"butter"} -->' . "\n"
				. '<p class="has-butter-color has-text-color" style="font-size:12px;font-weight:800;letter-spacing:0.16em;text-transform:uppercase">' . pumppress_sites_text( __( 'Today\'s board', 'pumpmedya-sites' ) ) . "</p>\n<!-- /wp:paragraph -->",
			'<!-- wp:heading {"style":{"typography":{"fontSize":"34px"}},"textColor":"base"} -->' . "\n"
				. '<h2 class="wp-block-heading has-base-color has-text-color" style="font-size:34px">' . esc_html__( 'What is good today.', 'pumpmedya-sites' ) . "</h2>\n<!-- /wp:heading -->",
			'<!-- wp:table {"hasFixedLayout":false,"className":"counter-board"} -->' . "\n"
				. '<figure class="wp-block-table counter-board"><table><tbody>' . $body . "</tbody></table></figure>\n<!-- /wp:table -->",
			'<!-- wp:buttons -->' . "\n" . '<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"butter","textColor":"contrast","style":{"dimensions":{"width":"100%"}}} -->' . "\n"
				. '<div class="wp-block-button"><a class="wp-block-button__link has-contrast-color has-butter-background-color has-text-color has-background wp-element-button" href="' . esc_url( pumppress_sites_counter_whatsapp() ) . '">' . esc_html__( 'Pre-order on WhatsApp', 'pumpmedya-sites' ) . "</a></div>\n<!-- /wp:button --></div>\n<!-- /wp:buttons -->",
		)
	);

	return '<!-- wp:group {"style":{"border":{"radius":"16px"},"spacing":{"padding":{"top":"28px","bottom":"28px","left":"30px","right":"30px"},"blockGap":"14px"},"shadow":"0 24px 60px -24px #3b4a2f99"},"backgroundColor":"olive","textColor":"base","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group has-base-color has-olive-background-color has-text-color has-background" style="border-radius:16px;padding-top:28px;padding-right:30px;padding-bottom:28px;padding-left:30px;box-shadow:0 24px 60px -24px #3b4a2f99">'
		. $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * The menu.
 *
 * @return array<int, array{group: string, items: array<int, array{0: string, 1: string, 2: string, 3: string}>}> Items are name, description, price, image file.
 */
function pumppress_sites_counter_menu() {
	return array(
		array(
			'group' => __( 'From the oven', 'pumpmedya-sites' ),
			'items' => array(
				array( __( 'Simit', 'pumpmedya-sites' ), __( 'Sesame ring, baked every hour', 'pumpmedya-sites' ), __( '£1.20', 'pumpmedya-sites' ), 'simit.svg' ),
				array( __( 'Pide, cheese and egg', 'pumpmedya-sites' ), __( 'Boat-shaped flatbread, to order', 'pumpmedya-sites' ), __( '£9.50', 'pumpmedya-sites' ), 'pide.svg' ),
				array( __( 'Lahmacun', 'pumpmedya-sites' ), __( 'Thin, spiced lamb, lemon and parsley', 'pumpmedya-sites' ), __( '£4.50', 'pumpmedya-sites' ), 'lahmacun.svg' ),
				array( __( 'Sourdough loaf', 'pumpmedya-sites' ), __( '36-hour ferment, 800 g', 'pumpmedya-sites' ), __( '£4.80', 'pumpmedya-sites' ), 'sourdough.svg' ),
			),
		),
		array(
			'group' => __( 'Sweet', 'pumpmedya-sites' ),
			'items' => array(
				array( __( 'Baklava, pistachio', 'pumpmedya-sites' ), __( 'Per piece or by the kilo', 'pumpmedya-sites' ), __( '£2.40', 'pumpmedya-sites' ), 'baklava.svg' ),
				array( __( 'Künefe', 'pumpmedya-sites' ), __( 'Served hot with clotted cream', 'pumpmedya-sites' ), __( '£7.90', 'pumpmedya-sites' ), 'kunefe.svg' ),
				array( __( 'Cinnamon bun', 'pumpmedya-sites' ), __( 'Saturday only, gone by eleven', 'pumpmedya-sites' ), __( '£3.20', 'pumpmedya-sites' ), 'cinnamon-bun.svg' ),
			),
		),
		array(
			'group' => __( 'Kitchen, all day', 'pumpmedya-sites' ),
			'items' => array(
				array( __( 'Menemen', 'pumpmedya-sites' ), __( 'Eggs, tomato, pepper, bread', 'pumpmedya-sites' ), __( '£8.90', 'pumpmedya-sites' ), 'menemen.svg' ),
				array( __( 'Lentil soup', 'pumpmedya-sites' ), __( 'With lemon and toasted bread', 'pumpmedya-sites' ), __( '£5.50', 'pumpmedya-sites' ), 'lentil-soup.svg' ),
				array( __( 'Turkish coffee', 'pumpmedya-sites' ), __( 'On the sand, with lokum', 'pumpmedya-sites' ), __( '£2.80', 'pumpmedya-sites' ), 'turkish-coffee.svg' ),
			),
		),
	);
}

/**
 * Menu groups: a dotted rule after the group title, a grid of picture cards.
 *
 * @param int $count Number of groups from the top.
 * @return string
 */
function pumppress_sites_counter_menu_groups( $count = 3 ) {
	$out = array();
	foreach ( array_slice( pumppress_sites_counter_menu(), 0, $count ) as $group ) {
		$cards = array();
		foreach ( $group['items'] as $item ) {
			$row = '<!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->' . "\n"
				. '<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontSize":"20px","lineHeight":"1.2"}},"fontFamily":"display"} -->' . "\n" . '<p class="has-display-font-family" style="font-size:20px;line-height:1.2">' . pumppress_sites_text( $item[0] ) . "</p>\n<!-- /wp:paragraph -->\n\n"
				. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"20px","lineHeight":"1.2"}},"textColor":"accent","fontFamily":"display"} -->' . "\n" . '<p class="has-accent-color has-text-color has-display-font-family" style="font-size:20px;line-height:1.2">' . pumppress_sites_text( $item[2] ) . "</p>\n<!-- /wp:paragraph -->"
				. "</div>\n<!-- /wp:group -->";

			$body = '<!-- wp:group {"style":{"spacing":{"padding":{"top":"14px","bottom":"16px","left":"16px","right":"16px"},"blockGap":"4px"}},"layout":{"type":"default"}} -->' . "\n"
				. '<div class="wp-block-group" style="padding-top:14px;padding-right:16px;padding-bottom:16px;padding-left:16px">'
				. pumppress_sites_join( array( $row, pumppress_sites_paragraph( pumppress_sites_text( $item[1] ), 'muted', 'small' ) ) )
				. "</div>\n<!-- /wp:group -->";

			$cards[] = '<!-- wp:group {"className":"counter-card","style":{"border":{"color":"var:preset|color|line","width":"1px","style":"solid","radius":"16px"},"spacing":{"blockGap":"0"}},"backgroundColor":"surface","layout":{"type":"default"}} -->' . "\n"
				. '<div class="wp-block-group counter-card has-border-color has-surface-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:solid;border-width:1px;border-radius:16px">'
				. pumppress_sites_counter_image( $item[3], $item[0], '1/1' ) . "\n\n" . $body
				. "</div>\n<!-- /wp:group -->";
		}

		$out[] = '<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--50)">'
			. pumppress_sites_join(
				array(
					"<!-- wp:heading {\"level\":3,\"className\":\"counter-menu-title\"} -->\n<h3 class=\"wp-block-heading counter-menu-title\">" . pumppress_sites_text( $group['group'] ) . "</h3>\n<!-- /wp:heading -->",
					// As many columns as cards (at most 4), so a short group leaves no empty cell.
					pumppress_sites_grid( implode( "\n\n", $cards ), min( 4, count( $cards ) ), '17rem', '30', '18px' ),
				)
			)
			. "</div>\n<!-- /wp:group -->";
	}

	return implode( "\n\n", $out );
}

/**
 * The gallery pictures of the site: image file and alt text.
 *
 * @return array<int, array{0: string, 1: string}>
 */
function pumppress_sites_counter_gallery() {
	return array(
		array( 'sourdough.svg', __( 'Sourdough loaf', 'pumpmedya-sites' ) ),
		array( 'baklava.svg', __( 'Baklava on a tray', 'pumpmedya-sites' ) ),
		array( 'pide.svg', __( 'Pide with cheese and egg', 'pumpmedya-sites' ) ),
		array( 'counter.svg', __( 'Fresh bread on the counter', 'pumpmedya-sites' ) ),
		array( 'shelves.svg', __( 'Shelves of fresh loaves', 'pumpmedya-sites' ) ),
		array( 'cafe-table.svg', __( 'Coffee and pastries on a cafe table', 'pumpmedya-sites' ) ),
	);
}

/**
 * Masonry wall of pictures: CSS columns, one core Image block per picture.
 *
 * @param array<int, array{0: string, 1: string}> $pictures Image file and alt text.
 * @return string
 */
function pumppress_sites_counter_masonry( array $pictures ) {
	$ratios = array( '4/5', '1/1', '4/3', '3/4', '1/1', '5/4' );
	$out    = array();
	foreach ( array_values( $pictures ) as $index => $picture ) {
		$out[] = pumppress_sites_counter_image( $picture[0], $picture[1], $ratios[ $index % count( $ratios ) ], '16px' );
	}

	return '<!-- wp:group {"className":"counter-masonry","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group counter-masonry" style="margin-top:var(--wp--preset--spacing--50)">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * Opening hours.
 *
 * @return array<int, array{0: string, 1: string}>
 */
function pumppress_sites_counter_hours() {
	return array(
		array( __( 'Mon to Sat', 'pumpmedya-sites' ), __( '7:00 to 20:00', 'pumpmedya-sites' ) ),
		array( __( 'Sunday', 'pumpmedya-sites' ), __( '8:00 to 17:00', 'pumpmedya-sites' ) ),
	);
}

/**
 * Opening hours card: a core table inside a white rounded card.
 *
 * @return string
 */
function pumppress_sites_counter_hours_card() {
	$body = '';
	foreach ( pumppress_sites_counter_hours() as $row ) {
		$body .= '<tr><td>' . pumppress_sites_text( $row[0] ) . '</td><td class="has-text-align-right" data-align="right">' . pumppress_sites_text( $row[1] ) . '</td></tr>';
	}

	return '<!-- wp:table {"hasFixedLayout":false,"className":"counter-hours"} -->' . "\n"
		. '<figure class="wp-block-table counter-hours"><table><tbody>' . $body . "</tbody></table></figure>\n<!-- /wp:table -->";
}

/**
 * Contact details list: small label above each value.
 *
 * @return string
 */
function pumppress_sites_counter_details() {
	$items = array(
		array( __( 'Address', 'pumpmedya-sites' ), pumppress_sites_text( pumppress_sites_counter_address() ) ),
		array( __( 'Phone', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_counter_phone_href() ) . '">' . pumppress_sites_text( pumppress_sites_counter_phone() ) . '</a>' ),
		array( __( 'WhatsApp', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_counter_whatsapp() ) . '">' . pumppress_sites_text( __( 'Pre-order and questions', 'pumpmedya-sites' ) ) . '</a>' ),
		array( __( 'Email', 'pumpmedya-sites' ), '<a href="mailto:' . esc_attr( pumppress_sites_counter_email() ) . '">' . pumppress_sites_text( pumppress_sites_counter_email() ) . '</a>' ),
	);

	$out = array();
	foreach ( $items as $item ) {
		$out[] = '<!-- wp:group {"style":{"spacing":{"blockGap":"2px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontSize":"12px","textTransform":"uppercase","letterSpacing":"0.12em","fontWeight":"800"}},"textColor":"subtle"} -->' . "\n"
			. '<p class="has-subtle-color has-text-color" style="font-size:12px;font-weight:800;letter-spacing:0.12em;text-transform:uppercase">' . pumppress_sites_text( $item[0] ) . "</p>\n<!-- /wp:paragraph -->\n\n"
			. pumppress_sites_paragraph( $item[1], '', '' )
			. "</div>\n<!-- /wp:group -->";
	}

	return '<!-- wp:group {"className":"counter-details","style":{"spacing":{"blockGap":"16px","margin":{"top":"var:preset|spacing|40"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group counter-details" style="margin-top:var(--wp--preset--spacing--40)">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * Map placeholder.
 *
 * @return string
 */
function pumppress_sites_counter_map() {
	return '<!-- wp:group {"style":{"dimensions":{"minHeight":"320px"},"border":{"width":"2px","style":"dashed","color":"var:preset|color|line","radius":"16px"}},"backgroundColor":"surface","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->' . "\n"
		. '<div class="wp-block-group has-border-color has-surface-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:dashed;border-width:2px;border-radius:16px;min-height:320px">'
		. '<!-- wp:paragraph {"style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.12em","fontWeight":"800"}},"textColor":"subtle","fontSize":"x-small"} -->' . "\n"
		. '<p class="has-subtle-color has-text-color has-x-small-font-size" style="font-weight:800;letter-spacing:0.12em;text-transform:uppercase">' . pumppress_sites_text( __( 'Map embed goes here', 'pumpmedya-sites' ) ) . "</p>\n<!-- /wp:paragraph -->"
		. "</div>\n<!-- /wp:group -->";
}
