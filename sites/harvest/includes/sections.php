<?php
/**
 * Harvest: content and Harvest specific sections used by the Harvest patterns.
 *
 * Generic pieces (sections, headings, buttons, grids, columns, images) come
 * from the shared library in includes/blocks.php; this file holds only the
 * Harvest content and its colour choices. Everything returns block markup in
 * the form the block editor saves it, so a page opened and saved in the editor
 * without changes keeps the same content. Text is translatable and escaped
 * here; the patterns print the result.
 *
 * Harvest is a fictional business. Every person, price, address and number is
 * invented for the demo.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

if ( function_exists( 'pumppress_sites_harvest_box_panel' ) ) {
	return;
}

/**
 * Phone number shown on the site.
 *
 * @return string
 */
function pumppress_sites_harvest_phone() {
	return '01392 555 0142';
}

/**
 * Phone link.
 *
 * @return string
 */
function pumppress_sites_harvest_phone_href() {
	return 'tel:+4413925550142';
}

/**
 * Email address shown on the site.
 *
 * @return string
 */
function pumppress_sites_harvest_email() {
	return 'hello@coombehollow.example';
}

/**
 * URL of an imported Harvest page.
 *
 * @param string $page Page slug from site.json.
 * @return string
 */
function pumppress_sites_harvest_url( $page ) {
	return pumppress_sites_page_url( 'harvest', $page );
}

/**
 * Opening hours of the farm shop.
 *
 * @return array<int, array{0: string, 1: string}>
 */
function pumppress_sites_harvest_hours() {
	return array(
		array( __( 'Tue to Sat', 'pumpmedya-sites' ), __( '9:00 to 17:30', 'pumpmedya-sites' ) ),
		array( __( 'Sunday', 'pumpmedya-sites' ), __( '10:00 to 16:00', 'pumpmedya-sites' ) ),
		array( __( 'Monday', 'pumpmedya-sites' ), __( 'Closed, we are packing boxes', 'pumpmedya-sites' ) ),
	);
}

/**
 * Cafe hours line.
 *
 * @return string
 */
function pumppress_sites_harvest_cafe() {
	return __( 'Cafe kitchen 9:30 to 15:00, Tue to Sun', 'pumpmedya-sites' );
}

/**
 * Postal address.
 *
 * @return string
 */
function pumppress_sites_harvest_address() {
	return __( 'Coombe Hollow Farm, Higher Ashcott, Exeter EX6 7QZ', 'pumpmedya-sites' );
}

/**
 * Harvest button styles on top of the shared button.
 *
 * @param string $text  Label.
 * @param string $url   Link.
 * @param string $style beet, green, sun, line (ink outline) or light (white outline on green).
 * @param bool   $large Larger padding and text, as the source's large buttons.
 * @return string
 */
function pumppress_sites_harvest_button( $text, $url, $style = 'beet', $large = false ) {
	$styles = array(
		'beet'  => array(),
		'green' => array(
			'background' => 'green',
			'color'      => 'white',
		),
		'sun'   => array(
			'background' => 'sun',
			'color'      => 'contrast',
		),
		'line'  => array( 'outline' => true ),
		'light' => array(
			'color'   => 'white',
			'outline' => true,
			'border'  => '#ffffff',
		),
	);
	$args   = isset( $styles[ $style ] ) ? $styles[ $style ] : array();

	if ( ! $large ) {
		return pumppress_sites_button( $text, $url, $args );
	}

	// Large button: the shared button with custom padding and font size.
	$args = wp_parse_args(
		$args,
		array(
			'background' => '',
			'color'      => '',
			'outline'    => false,
			'border'     => '',
		)
	);

	$attrs = array();
	$links = array( 'wp-block-button__link' );
	if ( $args['background'] ) {
		$attrs[] = '"backgroundColor":"' . $args['background'] . '"';
	}
	if ( $args['color'] ) {
		$attrs[] = '"textColor":"' . $args['color'] . '"';
		$links[] = 'has-' . $args['color'] . '-color';
	}
	if ( $args['background'] ) {
		$links[] = 'has-' . $args['background'] . '-background-color';
	}
	if ( $args['color'] ) {
		$links[] = 'has-text-color';
	}
	if ( $args['background'] ) {
		$links[] = 'has-background';
	}
	if ( $args['outline'] ) {
		$attrs[] = '"className":"is-style-outline"';
	}
	$inline = array();
	$border = '';
	if ( $args['border'] ) {
		$border   = '"border":{"color":"' . $args['border'] . '"},';
		$links[]  = 'has-border-color';
		$inline[] = 'border-color:' . $args['border'];
	}
	$attrs[]  = '"style":{' . $border . '"spacing":{"padding":{"top":"18px","bottom":"18px","left":"28px","right":"28px"}},"typography":{"fontSize":"18px"}}';
	$links[]  = 'has-custom-font-size';
	$links[]  = 'wp-element-button';
	$inline[] = 'padding-top:18px;padding-right:28px;padding-bottom:18px;padding-left:28px;font-size:18px';
	$outer    = 'wp-block-button' . ( $args['outline'] ? ' is-style-outline' : '' );

	return '<!-- wp:button {' . implode( ',', $attrs ) . "} -->
<div class=\"{$outer}\"><a class=\"" . implode( ' ', $links ) . '" href="' . esc_url( $url ) . '" style="' . implode( ';', $inline ) . '">' . pumppress_sites_text( $text ) . "</a></div>
<!-- /wp:button -->";
}

/**
 * Paragraph with optional colour, size, display font and typography.
 *
 * @param string $html Paragraph HTML, already escaped.
 * @param array  $o    Options: color, size (slug), px (custom size), display, weight, upper, ls, lh, center.
 * @return string
 */
function pumppress_sites_harvest_p( $html, array $o = array() ) {
	$o = wp_parse_args(
		$o,
		array(
			'color'   => '',
			'size'    => '',
			'px'      => '',
			'display' => false,
			'weight'  => '',
			'upper'   => false,
			'ls'      => '',
			'lh'      => '',
			'center'  => false,
		)
	);

	$typo  = array();
	$style = array();
	if ( $o['px'] ) {
		$typo[]  = '"fontSize":"' . $o['px'] . '"';
		$style[] = 'font-size:' . $o['px'];
	}
	if ( $o['upper'] ) {
		$typo[] = '"textTransform":"uppercase"';
	}
	if ( $o['ls'] ) {
		$typo[]  = '"letterSpacing":"' . $o['ls'] . '"';
		$style[] = 'letter-spacing:' . $o['ls'];
	}
	if ( $o['weight'] ) {
		$typo[]  = '"fontWeight":"' . $o['weight'] . '"';
		$style[] = 'font-weight:' . $o['weight'];
	}
	if ( $o['lh'] ) {
		$typo[]  = '"lineHeight":"' . $o['lh'] . '"';
		$style[] = 'line-height:' . $o['lh'];
	}
	if ( $o['upper'] ) {
		$style[] = 'text-transform:uppercase';
	}
	sort( $style );

	$attrs = array();
	$class = array();
	if ( $typo ) {
		$attrs[] = '"style":{"typography":{' . implode( ',', $typo ) . '}}';
	}
	if ( $o['center'] ) {
		$class[] = 'has-text-align-center';
		$attrs[] = '"align":"center"';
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

	return '<!-- wp:paragraph' . ( $attrs ? ' {' . implode( ',', $attrs ) . '}' : '' ) . " -->\n"
		. '<p' . ( $class ? ' class="' . implode( ' ', $class ) . '"' : '' ) . ( $style ? ' style="' . implode( ';', $style ) . '"' : '' ) . '>' . $html . "</p>\n<!-- /wp:paragraph -->";
}

/**
 * Heading with HTML content.
 *
 * @param string $html  Heading HTML, already escaped.
 * @param int    $level Level.
 * @param string $color Palette slug or ''.
 * @return string
 */
function pumppress_sites_harvest_h( $html, $level = 3, $color = '' ) {
	$attrs = array();
	if ( 2 !== (int) $level ) {
		$attrs[] = '"level":' . (int) $level;
	}
	if ( $color ) {
		$attrs[] = '"textColor":"' . $color . '"';
	}

	return '<!-- wp:heading' . ( $attrs ? ' {' . implode( ',', $attrs ) . '}' : '' ) . " -->\n"
		. '<h' . (int) $level . ' class="wp-block-heading' . ( $color ? ' has-' . $color . '-color has-text-color' : '' ) . '">' . $html . '</h' . (int) $level . ">\n<!-- /wp:heading -->";
}

/**
 * Text coloured with a palette colour, for use inside a heading or paragraph.
 *
 * @param string $text  Text.
 * @param string $color Palette slug.
 * @return string
 */
function pumppress_sites_harvest_mark( $text, $color ) {
	return '<mark style="background-color:transparent" class="has-inline-color has-' . $color . '-color">' . pumppress_sites_text( $text ) . '</mark>';
}

/**
 * Group card: rounded box with padding and an optional border.
 *
 * @param string $inner Inner blocks.
 * @param array  $o     Options: bg, color, border (bool), radius, pad (string or array(vertical, horizontal)), gap, shadow, layout.
 * @return string
 */
function pumppress_sites_harvest_card( $inner, array $o = array() ) {
	$o = wp_parse_args(
		$o,
		array(
			'bg'     => 'white',
			'color'  => '',
			'border' => true,
			'radius' => '22px',
			'pad'    => '26px',
			'gap'    => '12px',
			'shadow' => '',
			'layout' => '{"type":"default"}',
		)
	);

	$pad = is_array( $o['pad'] ) ? $o['pad'] : array( $o['pad'], $o['pad'] );

	$border_attr  = $o['border']
		? '"border":{"color":"var:preset|color|line","width":"1px","style":"solid","radius":"' . $o['radius'] . '"}'
		: '"border":{"radius":"' . $o['radius'] . '"}';
	$border_style = ( $o['border'] ? 'border-color:var(--wp--preset--color--line);border-style:solid;border-width:1px;' : '' ) . 'border-radius:' . $o['radius'];
	$shadow_attr  = $o['shadow'] ? ',"shadow":"' . $o['shadow'] . '"' : '';
	$shadow_style = $o['shadow'] ? ';box-shadow:' . $o['shadow'] : '';

	$attrs = '{"style":{' . $border_attr . ',"spacing":{"padding":{"top":"' . $pad[0] . '","bottom":"' . $pad[0] . '","left":"' . $pad[1] . '","right":"' . $pad[1] . '"},"blockGap":"' . $o['gap'] . '"}' . $shadow_attr . '},"backgroundColor":"' . $o['bg'] . '"' . ( $o['color'] ? ',"textColor":"' . $o['color'] . '"' : '' ) . ',"layout":' . $o['layout'] . '}';
	$class = 'wp-block-group' . ( $o['border'] ? ' has-border-color' : '' ) . ( $o['color'] ? ' has-' . $o['color'] . '-color' : '' ) . ' has-' . $o['bg'] . '-background-color' . ( $o['color'] ? ' has-text-color' : '' ) . ' has-background';

	return "<!-- wp:group {$attrs} -->\n<div class=\"{$class}\" style=\"{$border_style}{$shadow_style};padding-top:{$pad[0]};padding-right:{$pad[1]};padding-bottom:{$pad[0]};padding-left:{$pad[1]}\">" . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Green page header for inner pages: sun eyebrow, white H1 and lead.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   H1.
 * @param string $lead    Lead.
 * @return string
 */
function pumppress_sites_harvest_page_header( $eyebrow, $title, $lead ) {
	$inner = pumppress_sites_join(
		array(
			pumppress_sites_eyebrow( $eyebrow, 'sun' ),
			pumppress_sites_heading( $title, 1 ),
			pumppress_sites_lead( $lead, 'on-green' ),
		)
	);

	return '<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"green","textColor":"white","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull has-white-color has-green-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">'
		. "<!-- wp:group {\"align\":\"wide\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group alignwide\">" . $inner . "</div>\n<!-- /wp:group -->"
		. "</div>\n<!-- /wp:group -->";
}

/**
 * Image block for a Harvest image.
 *
 * @param string $file   File in images/.
 * @param string $alt    Alt text.
 * @param string $ratio  Aspect ratio.
 * @param string $radius Border radius or ''.
 * @return string
 */
function pumppress_sites_harvest_image( $file, $alt, $ratio = '4/3', $radius = '' ) {
	return pumppress_sites_image( 'harvest', $file, $alt, $ratio, $radius );
}

/**
 * Beetroot closing band: heading, a line and one button.
 *
 * @param string $title  Heading.
 * @param string $text   Line under the heading.
 * @param string $button Button label.
 * @param string $page   Page slug the button links to.
 * @return string
 */
function pumppress_sites_harvest_band( $title, $text, $button, $page ) {
	$left = "<!-- wp:group {\"style\":{\"spacing\":{\"blockGap\":\"var:preset|spacing|20\"}},\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group\">"
		. pumppress_sites_join(
			array(
				pumppress_sites_heading( $title ),
				pumppress_sites_paragraph( pumppress_sites_text( $text ), 'blush', '' ),
			)
		)
		. "</div>\n<!-- /wp:group -->";

	$inner = '<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->' . "\n"
		. '<div class="wp-block-group alignwide">' . $left . "\n\n"
		. pumppress_sites_buttons( array( pumppress_sites_harvest_button( $button, pumppress_sites_harvest_url( $page ), 'sun', true ) ), '0' )
		. "</div>\n<!-- /wp:group -->";

	return '<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"accent","textColor":"white","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull has-white-color has-accent-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">' . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * List with a leaf in front of every item.
 *
 * @param string[] $items Items.
 * @param string   $size  Font size slug or ''.
 * @return string
 */
function pumppress_sites_harvest_leaves( array $items, $size = 'small' ) {
	$li = array();
	foreach ( $items as $item ) {
		$li[] = "<!-- wp:list-item -->\n<li>" . pumppress_sites_text( $item ) . "</li>\n<!-- /wp:list-item -->";
	}

	return '<!-- wp:list {"className":"harvest-leaves"' . ( $size ? ',"fontSize":"' . $size . '"' : '' ) . "} -->\n"
		. '<ul class="wp-block-list harvest-leaves' . ( $size ? ' has-' . $size . '-font-size' : '' ) . '">' . implode( "\n\n", $li ) . "</ul>\n<!-- /wp:list -->";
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
function pumppress_sites_harvest_details( $summary, $inner, $open = false, $class = '' ) {
	$attrs = array();
	if ( $open ) {
		$attrs[] = '"showContent":true';
	}
	if ( $class ) {
		$attrs[] = '"className":"' . $class . '"';
	}
	$attrs = $attrs ? ' {' . implode( ',', $attrs ) . '}' : '';

	return "<!-- wp:details{$attrs} -->\n<details class=\"wp-block-details" . ( $class ? ' ' . $class : '' ) . '"' . ( $open ? ' open' : '' ) . '><summary>' . $summary . '</summary>' . $inner . "</details>\n<!-- /wp:details -->";
}

/**
 * The three veg boxes.
 *
 * @return array<int, array<string, mixed>>
 */
function pumppress_sites_harvest_boxes() {
	return array(
		array(
			'name'    => __( 'Small box', 'pumpmedya-sites' ),
			'price'   => __( '£14.50', 'pumpmedya-sites' ),
			'feeds'   => __( 'For 1 to 2 people', 'pumpmedya-sites' ),
			'popular' => false,
			'items'   => array(
				__( 'Rainbow chard, 300 g', 'pumpmedya-sites' ),
				__( 'New potatoes, 1 kg', 'pumpmedya-sites' ),
				__( 'Runner beans, 400 g', 'pumpmedya-sites' ),
				__( 'Beetroot, bunch', 'pumpmedya-sites' ),
				__( 'Cucumber', 'pumpmedya-sites' ),
				__( 'Mixed salad bag', 'pumpmedya-sites' ),
				__( 'Sweetcorn, 2 cobs', 'pumpmedya-sites' ),
			),
		),
		array(
			'name'    => __( 'Medium box', 'pumpmedya-sites' ),
			'price'   => __( '£21', 'pumpmedya-sites' ),
			'feeds'   => __( 'For 2 to 4 people', 'pumpmedya-sites' ),
			'popular' => true,
			'items'   => array(
				__( 'Everything in the small box', 'pumpmedya-sites' ),
				__( 'Courgettes, 600 g', 'pumpmedya-sites' ),
				__( 'Tomatoes, 500 g', 'pumpmedya-sites' ),
				__( 'Red onions, 700 g', 'pumpmedya-sites' ),
				__( 'Kale, bunch', 'pumpmedya-sites' ),
				__( 'Fennel', 'pumpmedya-sites' ),
				__( 'Dessert apples, 800 g', 'pumpmedya-sites' ),
			),
		),
		array(
			'name'    => __( 'Large box', 'pumpmedya-sites' ),
			'price'   => __( '£29.50', 'pumpmedya-sites' ),
			'feeds'   => __( 'For 4 to 6 people', 'pumpmedya-sites' ),
			'popular' => false,
			'items'   => array(
				__( 'Everything in the medium box', 'pumpmedya-sites' ),
				__( 'Squash, 1 whole', 'pumpmedya-sites' ),
				__( 'Leeks, 700 g', 'pumpmedya-sites' ),
				__( 'Broccoli, 2 heads', 'pumpmedya-sites' ),
				__( 'Plums, 500 g', 'pumpmedya-sites' ),
				__( 'Herb bunch, coriander', 'pumpmedya-sites' ),
				__( 'Free-range eggs, half dozen', 'pumpmedya-sites' ),
			),
		),
	);
}

/**
 * Label above the box heading: the box size feeds line.
 *
 * @param array $box Box.
 * @param bool  $short Use the short "most popular" wording of the boxes page.
 * @return string
 */
function pumppress_sites_harvest_feeds( array $box, $short = false ) {
	if ( ! $box['popular'] ) {
		return $box['feeds'];
	}

	/* translators: %s: who the box feeds, for example "For 2 to 4 people". */
	return sprintf( $short ? __( '%s, most popular', 'pumpmedya-sites' ) : __( '%s, our most popular', 'pumpmedya-sites' ), $box['feeds'] );
}

/**
 * This week's box panel: the three sizes as details, the medium box open.
 *
 * @return string
 */
function pumppress_sites_harvest_box_panel() {
	$tabs = array();
	foreach ( pumppress_sites_harvest_boxes() as $index => $box ) {
		/* translators: 1: box name, for example "Medium box". 2: price. */
		$summary = sprintf( __( '%1$s, %2$s', 'pumpmedya-sites' ), $box['name'], $box['price'] );
		/* translators: 1: box name in lower case, for example "medium box". 2: price. */
		$order = sprintf( __( 'Order the %1$s, %2$s', 'pumpmedya-sites' ), strtolower( $box['name'] ), $box['price'] );

		$tabs[] = pumppress_sites_harvest_details(
			pumppress_sites_text( $summary ),
			pumppress_sites_join(
				array(
					pumppress_sites_harvest_p( pumppress_sites_text( pumppress_sites_harvest_feeds( $box ) ), array( 'color' => 'subtle', 'size' => 'small', 'weight' => '700' ) ),
					pumppress_sites_harvest_leaves( $box['items'], '' ),
					pumppress_sites_buttons( array( pumppress_sites_harvest_button( $order, pumppress_sites_harvest_url( 'boxes-and-shop' ) ) ), '30' ),
				)
			),
			1 === $index,
			'harvest-tab'
		);
	}

	$head = '<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->' . "\n"
		. '<div class="wp-block-group">'
		. pumppress_sites_harvest_p( pumppress_sites_text( __( 'This week\'s box', 'pumpmedya-sites' ) ), array( 'color' => 'green-mid', 'px' => '12px', 'upper' => true, 'ls' => '0.14em', 'weight' => '700' ) ) . "\n\n"
		. pumppress_sites_harvest_p( pumppress_sites_text( __( 'Week of 1 September', 'pumpmedya-sites' ) ), array( 'color' => 'green-mid', 'px' => '12px', 'upper' => true, 'ls' => '0.14em', 'weight' => '700' ) )
		. "</div>\n<!-- /wp:group -->";

	return pumppress_sites_harvest_card(
		$head . "\n\n" . implode( "\n\n", $tabs ),
		array(
			'bg'     => 'base',
			'color'  => 'contrast',
			'border' => false,
			'pad'    => array( '26px', '28px' ),
			'gap'    => '12px',
			'shadow' => '0 30px 60px -28px #00000080',
		)
	);
}

/**
 * What is in season, month by month: a table with the supply months filled.
 *
 * @return string
 */
function pumppress_sites_harvest_season_strip() {
	$months = array( 'J', 'F', 'M', 'A', 'M', 'J', 'J', 'A', 'S', 'O', 'N', 'D' );
	$season = array(
		array( __( 'Salad and leaves', 'pumpmedya-sites' ), array( 4, 5, 6, 7, 8, 9 ) ),
		array( __( 'Tomatoes and courgettes', 'pumpmedya-sites' ), array( 6, 7, 8, 9 ) ),
		array( __( 'Beans and sweetcorn', 'pumpmedya-sites' ), array( 6, 7, 8 ) ),
		array( __( 'Apples and plums', 'pumpmedya-sites' ), array( 7, 8, 9, 10 ) ),
		array( __( 'Squash and roots', 'pumpmedya-sites' ), array( 8, 9, 10, 11, 0, 1 ) ),
		array( __( 'Brassicas and leeks', 'pumpmedya-sites' ), array( 9, 10, 11, 0, 1, 2 ) ),
	);

	$head = '<th scope="col">' . pumppress_sites_text( __( 'In season', 'pumpmedya-sites' ) ) . '</th>';
	foreach ( $months as $month ) {
		$head .= '<th scope="col">' . pumppress_sites_text( $month ) . '</th>';
	}

	$body = '';
	foreach ( $season as $row ) {
		$body .= '<tr><td>' . pumppress_sites_text( $row[0] ) . '</td>';
		foreach ( array_keys( $months ) as $index ) {
			$body .= in_array( $index, $row[1], true )
				? '<td>' . pumppress_sites_harvest_mark( __( 'In season', 'pumpmedya-sites' ), 'green-mid' ) . '</td>'
				: '<td></td>';
		}
		$body .= '</tr>';
	}

	$table = '<!-- wp:table {"className":"harvest-season"} -->' . "\n"
		. '<figure class="wp-block-table harvest-season"><table class="has-fixed-layout"><thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></figure>' . "\n<!-- /wp:table -->";

	$key = '<!-- wp:group {"style":{"spacing":{"blockGap":"16px","margin":{"top":"10px"}}},"layout":{"type":"flex","flexWrap":"wrap"}} -->' . "\n"
		. '<div class="wp-block-group" style="margin-top:10px">'
		. '<!-- wp:paragraph {"className":"harvest-key-on","style":{"typography":{"fontSize":"13px"}},"textColor":"subtle"} -->' . "\n" . '<p class="harvest-key-on has-subtle-color has-text-color" style="font-size:13px">' . pumppress_sites_text( __( 'Good local supply', 'pumpmedya-sites' ) ) . "</p>\n<!-- /wp:paragraph -->\n\n"
		. '<!-- wp:paragraph {"className":"harvest-key-now","style":{"typography":{"fontSize":"13px"}},"textColor":"subtle"} -->' . "\n" . '<p class="harvest-key-now has-subtle-color has-text-color" style="font-size:13px">' . pumppress_sites_text( __( 'This month', 'pumpmedya-sites' ) ) . "</p>\n<!-- /wp:paragraph -->"
		. "</div>\n<!-- /wp:group -->";

	return pumppress_sites_harvest_card( $table, array( 'pad' => array( '18px', '20px' ), 'gap' => '0' ) ) . "\n\n" . $key;
}

/**
 * Ring with a number inside, as the source's hand-drawn number rings.
 *
 * @param string $text Text inside the ring.
 * @return string
 */
function pumppress_sites_harvest_ring( $text ) {
	return '<!-- wp:group {"className":"harvest-ring","style":{"border":{"color":"var:preset|color|green-mid","width":"2px","style":"solid","radius":"999px"}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group harvest-ring has-border-color" style="border-color:var(--wp--preset--color--green-mid);border-style:solid;border-width:2px;border-radius:999px">'
		. ( '' === $text ? '' : pumppress_sites_harvest_p( pumppress_sites_text( $text ), array( 'color' => 'accent', 'px' => '22px', 'display' => true, 'center' => true, 'lh' => '1' ) ) )
		. "</div>\n<!-- /wp:group -->";
}

/**
 * How it works: three steps.
 *
 * @return string
 */
function pumppress_sites_harvest_steps() {
	$steps = array(
		array( '01', __( 'Pick a box size', 'pumpmedya-sites' ), __( 'Small, medium or large. Weekly or fortnightly. Swap up to two items you would rather not have.', 'pumpmedya-sites' ) ),
		array( '02', __( 'We pick on Monday', 'pumpmedya-sites' ), __( 'Everything is cut, dug or gathered on Monday morning, packed in returnable crates and chilled overnight.', 'pumpmedya-sites' ) ),
		array( '03', __( 'Delivered Tuesday', 'pumpmedya-sites' ), __( 'Our two vans cover Exeter, Torbay and Plymouth rounds. Leave a safe place and we leave the box there.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $steps as $step ) {
		$out[] = pumppress_sites_harvest_card(
			pumppress_sites_join(
				array(
					pumppress_sites_harvest_ring( $step[0] ),
					pumppress_sites_heading( $step[1], 3 ),
					pumppress_sites_harvest_p( pumppress_sites_text( $step[2] ), array( 'color' => 'muted', 'size' => 'small' ) ),
				)
			),
			array( 'pad' => array( '28px', '26px' ), 'gap' => '8px' )
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '16rem', '50', '20px' );
}

/**
 * Hours card on green: the opening hours table, cafe and address.
 *
 * @return string
 */
function pumppress_sites_harvest_hours_card() {
	$body = '';
	foreach ( pumppress_sites_harvest_hours() as $row ) {
		$body .= '<tr><td>' . pumppress_sites_text( $row[0] ) . '</td><td class="has-text-align-right" data-align="right">' . pumppress_sites_text( $row[1] ) . '</td></tr>';
	}

	$table = '<!-- wp:table {"hasFixedLayout":false,"className":"harvest-hours"} -->' . "\n"
		. '<figure class="wp-block-table harvest-hours"><table><tbody>' . $body . '</tbody></table></figure>' . "\n<!-- /wp:table -->";

	/* translators: 1: cafe hours, for example "Cafe kitchen 9:30 to 15:00, Tue to Sun". 2: postal address. */
	$note = sprintf( __( '%1$s. %2$s.', 'pumpmedya-sites' ), pumppress_sites_harvest_cafe(), pumppress_sites_harvest_address() );

	return pumppress_sites_harvest_card(
		pumppress_sites_join(
			array(
				pumppress_sites_harvest_h( esc_html__( 'Farm shop hours', 'pumpmedya-sites' ), 3, 'sun' ),
				$table,
				pumppress_sites_harvest_p( pumppress_sites_text( $note ), array( 'color' => 'on-green', 'px' => '14px' ) ),
			)
		),
		array(
			'bg'     => 'green',
			'color'  => 'white',
			'border' => false,
			'pad'    => array( '26px', '28px' ),
			'gap'    => '8px',
		)
	);
}

/**
 * Customer reviews.
 *
 * @return string
 */
function pumppress_sites_harvest_reviews() {
	$reviews = array(
		array( __( 'The medium box has changed how we cook. We eat what the week gives us and waste almost nothing.', 'pumpmedya-sites' ), __( 'Ruth, Topsham', 'pumpmedya-sites' ) ),
		array( __( 'Delivered before I am up on a Tuesday, crate swapped, note in the box about what to do with the fennel.', 'pumpmedya-sites' ), __( 'Dan, Newton Abbot', 'pumpmedya-sites' ) ),
		array( __( 'The cafe soup alone is worth the drive. Kids feed the hens while we eat.', 'pumpmedya-sites' ), __( 'Amara, Exeter', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $reviews as $review ) {
		/* translators: %s: reviewer name and town. */
		$by = sprintf( __( '%s, Google review', 'pumpmedya-sites' ), $review[1] );

		$out[] = pumppress_sites_harvest_card(
			pumppress_sites_join(
				array(
					pumppress_sites_harvest_p( pumppress_sites_text( $review[0] ), array( 'px' => '21px', 'display' => true, 'weight' => '500', 'lh' => '1.35' ) ),
					pumppress_sites_harvest_p( pumppress_sites_text( $by ), array( 'color' => 'accent', 'px' => '13px', 'upper' => true, 'ls' => '0.08em', 'weight' => '700' ) ),
				)
			),
			array( 'pad' => '26px', 'gap' => '14px' )
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '16rem', '50', '18px' );
}

/**
 * The year on the farm: one entry per photo.
 *
 * @return array<int, array{0: string, 1: string, 2: string, 3: string}> Season, caption, image file, alt text.
 */
function pumppress_sites_harvest_gallery() {
	return array(
		array( 'spring', __( 'first salad rows under fleece', 'pumpmedya-sites' ), 'spring-salad.svg', __( 'Spring: first salad rows under fleece', 'pumpmedya-sites' ) ),
		array( 'spring', __( 'the polytunnels wake up', 'pumpmedya-sites' ), 'spring-tunnels.svg', __( 'Spring: the polytunnels wake up', 'pumpmedya-sites' ) ),
		array( 'summer', __( 'courgette flowers at six in the morning', 'pumpmedya-sites' ), 'summer-courgettes.svg', __( 'Summer: courgette flowers at six in the morning', 'pumpmedya-sites' ) ),
		array( 'summer', __( 'tomatoes ripening in tunnel two', 'pumpmedya-sites' ), 'summer-tomatoes.svg', __( 'Summer: tomatoes ripening in tunnel two', 'pumpmedya-sites' ) ),
		array( 'summer', __( 'boxes packed for the Tuesday round', 'pumpmedya-sites' ), 'summer-boxes.svg', __( 'Summer: boxes packed for the Tuesday round', 'pumpmedya-sites' ) ),
		array( 'autumn', __( 'squash curing in the barn', 'pumpmedya-sites' ), 'autumn-squash.svg', __( 'Autumn: squash curing in the barn', 'pumpmedya-sites' ) ),
		array( 'autumn', __( 'apples from the top orchard', 'pumpmedya-sites' ), 'autumn-apples.svg', __( 'Autumn: apples from the top orchard', 'pumpmedya-sites' ) ),
		array( 'autumn', __( 'the shop counter on a Saturday', 'pumpmedya-sites' ), 'autumn-shop-counter.svg', __( 'Autumn: the shop counter on a Saturday', 'pumpmedya-sites' ) ),
		array( 'winter', __( 'leeks and kale hold the field', 'pumpmedya-sites' ), 'winter-leeks-kale.svg', __( 'Winter: leeks and kale hold the field', 'pumpmedya-sites' ) ),
		array( 'winter', __( 'the hedges get their turn', 'pumpmedya-sites' ), 'winter-hedges.svg', __( 'Winter: the hedges get their turn', 'pumpmedya-sites' ) ),
	);
}

/**
 * Season names.
 *
 * @return array<string, string>
 */
function pumppress_sites_harvest_seasons() {
	return array(
		'spring' => __( 'Spring', 'pumpmedya-sites' ),
		'summer' => __( 'Summer', 'pumpmedya-sites' ),
		'autumn' => __( 'Autumn', 'pumpmedya-sites' ),
		'winter' => __( 'Winter', 'pumpmedya-sites' ),
	);
}

/**
 * Picture cards of the year on the farm.
 *
 * @param int[] $indexes Positions in pumppress_sites_harvest_gallery().
 * @param int   $columns Maximum columns.
 * @param string $margin Top margin spacing preset slug.
 * @return string
 */
function pumppress_sites_harvest_gallery_cards( array $indexes, $columns = 3, $margin = '50' ) {
	$gallery = pumppress_sites_harvest_gallery();
	$seasons = pumppress_sites_harvest_seasons();

	$out = array();
	foreach ( $indexes as $index ) {
		$photo = $gallery[ $index ];
		/* translators: %s: season name, for example "Summer". */
		$label   = sprintf( __( '%s.', 'pumpmedya-sites' ), $seasons[ $photo[0] ] );
		$caption = '<strong>' . pumppress_sites_harvest_mark( $label, 'accent' ) . '</strong> ' . pumppress_sites_text( $photo[1] );

		$out[] = '<!-- wp:group {"style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group">'
			. pumppress_sites_harvest_image( $photo[2], $photo[3], '4/3', '14px' ) . "\n\n"
			. pumppress_sites_harvest_p( $caption, array( 'color' => 'muted', 'size' => 'small' ) )
			. "</div>\n<!-- /wp:group -->";
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), min( $columns, count( $out ) ), '16rem', $margin, '16px' );
}

/**
 * The box cards of the boxes and shop page.
 *
 * @return string
 */
function pumppress_sites_harvest_box_cards() {
	$out = array();
	foreach ( pumppress_sites_harvest_boxes() as $box ) {
		/* translators: %s: box name, for example "Small box". */
		$title = pumppress_sites_text( sprintf( __( '%s,', 'pumpmedya-sites' ), $box['name'] ) ) . ' ' . pumppress_sites_harvest_mark( $box['price'], 'accent' );
		/* translators: %s: box name in lower case, for example "small box". */
		$order = sprintf( __( 'Order the %s', 'pumpmedya-sites' ), strtolower( $box['name'] ) );

		$out[] = pumppress_sites_harvest_card(
			pumppress_sites_join(
				array(
					pumppress_sites_eyebrow( pumppress_sites_harvest_feeds( $box, true ) ),
					pumppress_sites_harvest_h( $title, 3 ),
					pumppress_sites_harvest_leaves( $box['items'], 'small' ),
					pumppress_sites_buttons( array( pumppress_sites_harvest_button( $order, pumppress_sites_harvest_url( 'delivery-and-contact' ) ) ), '30' ),
				)
			),
			array( 'pad' => array( '28px', '26px' ), 'gap' => '8px' )
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '16rem', '50', '20px' );
}

/**
 * Weekly, fortnightly and one-off options.
 *
 * @return string
 */
function pumppress_sites_harvest_subs() {
	$subs = array(
		array( __( 'Weekly', 'pumpmedya-sites' ), __( 'The regular. Box every Tuesday, pause whenever.', 'pumpmedya-sites' ), __( 'Save 8% against one-off', 'pumpmedya-sites' ) ),
		array( __( 'Fortnightly', 'pumpmedya-sites' ), __( 'Every other Tuesday. Good for smaller households.', 'pumpmedya-sites' ), __( 'Save 5% against one-off', 'pumpmedya-sites' ) ),
		array( __( 'One-off', 'pumpmedya-sites' ), __( 'Try a box first. No account, no commitment.', 'pumpmedya-sites' ), __( 'Full price', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $subs as $sub ) {
		$pill = '<!-- wp:group {"style":{"border":{"radius":"999px"},"spacing":{"padding":{"top":"5px","bottom":"5px","left":"10px","right":"10px"}}},"backgroundColor":"green","textColor":"white","layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group has-white-color has-green-background-color has-text-color has-background" style="border-radius:999px;padding-top:5px;padding-right:10px;padding-bottom:5px;padding-left:10px">'
			. pumppress_sites_harvest_p( pumppress_sites_text( $sub[2] ), array( 'px' => '12px', 'weight' => '700', 'lh' => '1.5' ) )
			. "</div>\n<!-- /wp:group -->";

		$out[] = pumppress_sites_harvest_card(
			pumppress_sites_join(
				array(
					pumppress_sites_harvest_p( pumppress_sites_text( $sub[0] ), array( 'px' => '24px', 'display' => true, 'weight' => '600', 'lh' => '1.2' ) ),
					pumppress_sites_harvest_p( pumppress_sites_text( $sub[1] ), array( 'color' => 'muted', 'size' => 'small' ) ),
					'<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"left"}} -->' . "\n" . '<div class="wp-block-group">' . $pill . "</div>\n<!-- /wp:group -->",
				)
			),
			array(
				'bg'     => 'surface',
				'border' => false,
				'pad'    => array( '22px', '24px' ),
				'gap'    => '6px',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '14rem', '40', '18px' );
}

/**
 * The four ways to eat from the farm.
 *
 * @return string
 */
function pumppress_sites_harvest_services() {
	$services = array(
		array( __( 'Veg boxes', 'pumpmedya-sites' ), __( 'From £14.50 a week', 'pumpmedya-sites' ), __( 'Three sizes, weekly or fortnightly, pause any week before Sunday midnight. Add eggs, bread from Ide bakery, and a fruit bag.', 'pumpmedya-sites' ), 'service-boxes.svg' ),
		array( __( 'The farm shop', 'pumpmedya-sites' ), __( 'Open six days', 'pumpmedya-sites' ), __( 'Our own veg and eggs, Devon cheeses, milk from the neighbouring dairy, dry goods by the scoop, and Saturday sourdough.', 'pumpmedya-sites' ), 'service-shop.svg' ),
		array( __( 'The cafe', 'pumpmedya-sites' ), __( 'Lunch from £8.50', 'pumpmedya-sites' ), __( 'Soup, tarts and a hot plate that changes with what came in from the field that morning. Dogs and muddy boots welcome.', 'pumpmedya-sites' ), 'service-cafe.svg' ),
		array( __( 'Wholesale to kitchens', 'pumpmedya-sites' ), __( 'Trade prices on request', 'pumpmedya-sites' ), __( 'Weekly lists for restaurants and cafes within 30 miles. Order by Sunday evening, delivered Tuesday and Friday with a proper invoice.', 'pumpmedya-sites' ), 'service-wholesale.svg' ),
	);

	$out = array();
	foreach ( $services as $service ) {
		$title = '<!-- wp:group {"style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->' . "\n"
			. '<div class="wp-block-group">'
			. pumppress_sites_heading( $service[0], 3 ) . "\n\n"
			. pumppress_sites_harvest_p( pumppress_sites_text( $service[1] ), array( 'color' => 'accent', 'px' => '13px', 'upper' => true, 'ls' => '0.06em', 'weight' => '700' ) )
			. "</div>\n<!-- /wp:group -->";

		$body = '<!-- wp:group {"style":{"spacing":{"padding":{"top":"22px","bottom":"26px","left":"24px","right":"24px"},"blockGap":"8px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group" style="padding-top:22px;padding-right:24px;padding-bottom:26px;padding-left:24px">'
			. $title . "\n\n"
			. pumppress_sites_harvest_p( pumppress_sites_text( $service[2] ), array( 'color' => 'muted', 'size' => 'small' ) )
			. "</div>\n<!-- /wp:group -->";

		$out[] = pumppress_sites_harvest_card(
			pumppress_sites_harvest_image( $service[3], $service[0], '16/9', '21px 21px 0 0' ) . "\n\n" . $body,
			array( 'pad' => '0', 'gap' => '0' )
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 2, '18rem', '50', '22px' );
}

/**
 * The family.
 *
 * @return string
 */
function pumppress_sites_harvest_family() {
	$family = array(
		array( __( 'Jo and Martin Pengelly', 'pumpmedya-sites' ), __( 'Second generation, run the field and the rotation', 'pumpmedya-sites' ), 'team-jo-martin.svg' ),
		array( __( 'Ellie Pengelly', 'pumpmedya-sites' ), __( 'Boxes, deliveries and the website you are reading', 'pumpmedya-sites' ), 'team-ellie.svg' ),
		array( __( 'Sam Trewin', 'pumpmedya-sites' ), __( 'Cafe kitchen, and the sourdough on Saturdays', 'pumpmedya-sites' ), 'team-sam.svg' ),
	);

	$out = array();
	foreach ( $family as $person ) {
		$out[] = '<!-- wp:group {"style":{"spacing":{"blockGap":"4px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group">'
			. pumppress_sites_harvest_image( $person[2], $person[0], '1/1', '50% 50% 50% 8px' ) . "\n\n"
			. pumppress_sites_harvest_p( pumppress_sites_text( $person[0] ), array( 'px' => '21px', 'display' => true, 'weight' => '600' ) ) . "\n\n"
			. pumppress_sites_harvest_p( pumppress_sites_text( $person[1] ), array( 'color' => 'muted', 'size' => 'small' ) )
			. "</div>\n<!-- /wp:group -->";
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '14rem', '50', '20px' );
}

/**
 * Organic certification note.
 *
 * @return string
 */
function pumppress_sites_harvest_cert() {
	$text = pumppress_sites_join(
		array(
			pumppress_sites_harvest_p( pumppress_sites_text( __( 'Certified organic since 1994', 'pumpmedya-sites' ) ), array( 'px' => '20px', 'display' => true, 'weight' => '600' ) ),
			pumppress_sites_harvest_p( pumppress_sites_text( __( 'Inspected every year under fictional certificate DV-0417. The certificate hangs by the shop till, and you are welcome to read the last inspection report over a coffee.', 'pumpmedya-sites' ) ), array( 'color' => 'muted', 'size' => 'small' ) ),
		)
	);

	return pumppress_sites_harvest_card(
		'<!-- wp:group {"style":{"spacing":{"blockGap":"20px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->' . "\n"
			. '<div class="wp-block-group">' . pumppress_sites_harvest_ring( '' )
			. '<!-- wp:group {"style":{"spacing":{"blockGap":"4px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group">' . $text . "</div>\n<!-- /wp:group --></div>\n<!-- /wp:group -->",
		array( 'pad' => array( '24px', '26px' ), 'gap' => '12px' )
	);
}

/**
 * Contact details list.
 *
 * @return string
 */
function pumppress_sites_harvest_contact_list() {
	$hours = array();
	foreach ( pumppress_sites_harvest_hours() as $row ) {
		/* translators: 1: day, 2: opening hours. */
		$hours[] = sprintf( __( '%1$s: %2$s', 'pumpmedya-sites' ), $row[0], $row[1] );
	}
	/* translators: 1: opening hours of the shop, 2: cafe hours. */
	$hours_line = sprintf( __( '%1$s. %2$s.', 'pumpmedya-sites' ), implode( '. ', $hours ), pumppress_sites_harvest_cafe() );

	$rows = array(
		array( __( 'Farm shop and cafe', 'pumpmedya-sites' ), pumppress_sites_text( pumppress_sites_harvest_address() ) ),
		array( __( 'Hours', 'pumpmedya-sites' ), pumppress_sites_text( $hours_line ) ),
		array( __( 'Phone', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_harvest_phone_href() ) . '">' . pumppress_sites_text( pumppress_sites_harvest_phone() ) . '</a>' ),
		array( __( 'Email', 'pumpmedya-sites' ), '<a href="mailto:' . esc_attr( pumppress_sites_harvest_email() ) . '">' . pumppress_sites_text( pumppress_sites_harvest_email() ) . '</a>' ),
		array( __( 'Safe places', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Porch, shed, behind the bin: tell us once and the driver remembers. Crates are swapped each week.', 'pumpmedya-sites' ) ) ),
	);

	$out = array();
	foreach ( $rows as $row ) {
		$out[] = '<!-- wp:group {"style":{"spacing":{"blockGap":"2px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group">'
			. pumppress_sites_harvest_p( pumppress_sites_text( $row[0] ), array( 'color' => 'subtle', 'px' => '12px', 'upper' => true, 'ls' => '0.12em', 'weight' => '700' ) ) . "\n\n"
			. pumppress_sites_harvest_p( $row[1], array() )
			. "</div>\n<!-- /wp:group -->";
	}

	return '<!-- wp:group {"style":{"spacing":{"blockGap":"16px","margin":{"top":"22px"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group harvest-list" style="margin-top:22px">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * Delivery postcode card: the two answers of the postcode check.
 *
 * @return string
 */
function pumppress_sites_harvest_delivery_card() {
	$yes = pumppress_sites_harvest_card(
		pumppress_sites_harvest_p( pumppress_sites_text( __( 'Good news: we deliver to you on Tuesdays. Order by Sunday midnight for this week\'s box.', 'pumpmedya-sites' ) ), array( 'color' => 'green-deep', 'size' => 'small' ) ),
		array( 'bg' => 'mint', 'border' => false, 'radius' => '14px', 'pad' => array( '12px', '14px' ), 'gap' => '0' )
	);
	$no  = pumppress_sites_harvest_card(
		pumppress_sites_harvest_p( pumppress_sites_text( __( 'Not yet, sorry. We only run EX, TQ and PL rounds for now. Leave your postcode in the form and we will tell you when a round opens.', 'pumpmedya-sites' ) ), array( 'color' => 'accent-deep', 'size' => 'small' ) ),
		array( 'bg' => 'blush', 'border' => false, 'radius' => '14px', 'pad' => array( '12px', '14px' ), 'gap' => '0' )
	);

	return pumppress_sites_harvest_card(
		pumppress_sites_join(
			array(
				pumppress_sites_harvest_h( esc_html__( 'Do you deliver to me?', 'pumpmedya-sites' ), 3 ),
				$yes,
				$no,
			)
		),
		array( 'pad' => array( '24px', '26px' ), 'gap' => '14px' )
	);
}

/**
 * Enquiry card: the source's form becomes call and email buttons.
 *
 * @return string
 */
function pumppress_sites_harvest_enquiry_card() {
	/* translators: %s: phone number. */
	$call = sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_harvest_phone() );

	return pumppress_sites_harvest_card(
		pumppress_sites_join(
			array(
				pumppress_sites_harvest_h( esc_html__( 'Send enquiry', 'pumpmedya-sites' ), 3 ),
				pumppress_sites_harvest_p( pumppress_sites_text( __( 'Ellie reads these every morning after the round. Expect a reply within 2 working days.', 'pumpmedya-sites' ) ), array( 'color' => 'muted', 'size' => 'small' ) ),
				pumppress_sites_buttons(
					array(
						pumppress_sites_harvest_button( $call, pumppress_sites_harvest_phone_href() ),
						pumppress_sites_harvest_button( pumppress_sites_harvest_email(), 'mailto:' . pumppress_sites_harvest_email(), 'line' ),
					),
					'30'
				),
			)
		),
		array( 'pad' => array( '26px', '28px' ), 'gap' => '12px' )
	);
}
