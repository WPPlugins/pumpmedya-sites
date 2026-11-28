<?php
/**
 * Little Oven Bakery: content and site specific sections used by its patterns.
 *
 * Generic pieces (sections, headings, buttons, grids, columns, images) come
 * from the shared library in includes/blocks.php; this file holds only the
 * Little Oven Bakery content and its colour choices. Everything returns block
 * markup in the form the block editor saves, so a page opened and saved in
 * the editor without changes keeps the same content. Text is translatable and
 * escaped here; the patterns print the result.
 *
 * Little Oven Bakery is a fictional business. Every name, price, review and
 * address is invented for the demo.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

if ( function_exists( 'pumppress_sites_crumb_products' ) ) {
	return;
}

/**
 * Phone number shown on the site.
 *
 * @return string
 */
function pumppress_sites_crumb_phone() {
	return '0117 555 0184';
}

/**
 * Phone link.
 *
 * @return string
 */
function pumppress_sites_crumb_phone_href() {
	return 'tel:+441175550184';
}

/**
 * WhatsApp link.
 *
 * @return string
 */
function pumppress_sites_crumb_whatsapp() {
	return 'https://wa.me/447700900744';
}

/**
 * Email address.
 *
 * @return string
 */
function pumppress_sites_crumb_email() {
	return 'orders@littleovenbakery.example';
}

/**
 * Shop address.
 *
 * @return string
 */
function pumppress_sites_crumb_address() {
	return __( '42 North Street, Bedminster, Bristol BS3 1HW', 'pumpmedya-sites' );
}

/**
 * Opening hours.
 *
 * @return array<int, array{0: string, 1: string}>
 */
function pumppress_sites_crumb_hours() {
	return array(
		array( __( 'Tue to Fri', 'pumpmedya-sites' ), __( '8:30 to 17:00', 'pumpmedya-sites' ) ),
		array( __( 'Saturday', 'pumpmedya-sites' ), __( '8:30 to 16:00', 'pumpmedya-sites' ) ),
		array( __( 'Sun and Mon', 'pumpmedya-sites' ), __( 'Closed, kitchen only', 'pumpmedya-sites' ) ),
	);
}

/**
 * URL of an imported Little Oven Bakery page.
 *
 * @param string $page Page slug from site.json.
 * @return string
 */
function pumppress_sites_crumb_url( $page ) {
	return pumppress_sites_page_url( 'crumb', $page );
}

/**
 * Button styles on top of the shared button.
 *
 * @param string $text  Label.
 * @param string $url   Link.
 * @param string $style pink, cocoa or line (cocoa outline).
 * @return string
 */
function pumppress_sites_crumb_button( $text, $url, $style = 'pink' ) {
	$styles = array(
		'pink'  => array(),
		'cocoa' => array(
			'background' => 'cocoa',
			'color'      => 'white',
		),
		'line'  => array( 'outline' => true ),
	);

	return pumppress_sites_button( $text, $url, isset( $styles[ $style ] ) ? $styles[ $style ] : array() );
}

/**
 * Sugar coloured page header for inner pages.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   H1.
 * @param string $lead    Lead.
 * @return string
 */
function pumppress_sites_crumb_page_header( $eyebrow, $title, $lead ) {
	return pumppress_sites_page_header( $eyebrow, $title, $lead, 'surface', 'cocoa', 'muted' );
}

/**
 * Image block for a Little Oven Bakery image.
 *
 * @param string $file   File in images/.
 * @param string $alt    Alt text.
 * @param string $ratio  Aspect ratio.
 * @param string $radius Border radius or ''.
 * @return string
 */
function pumppress_sites_crumb_image( $file, $alt, $ratio = '4/3', $radius = '24px' ) {
	return pumppress_sites_image( 'crumb', $file, $alt, $ratio, $radius );
}

/**
 * Group block in the form the editor saves it.
 *
 * @param string $inner Inner blocks.
 * @param array  $o     {
 *     Optional.
 *
 *     @type string       $class   Extra class.
 *     @type string       $bg      Background palette slug.
 *     @type string       $color   Text palette slug.
 *     @type string       $border  Border colour slug ('' for none).
 *     @type string       $width   Border width.
 *     @type string       $radius  Border radius.
 *     @type string|array $padding One value, or array( top, right, bottom, left ).
 *     @type string       $gap     Block gap.
 *     @type string       $margin  Top margin spacing preset slug.
 *     @type string       $layout  Layout JSON.
 *     @type string       $anchor  HTML anchor.
 * }
 * @return string
 */
function pumppress_sites_crumb_group( $inner, array $o = array() ) {
	$o = wp_parse_args(
		$o,
		array(
			'class'   => '',
			'bg'      => '',
			'color'   => '',
			'border'  => '',
			'width'   => '1px',
			'radius'  => '',
			'padding' => '',
			'gap'     => '',
			'margin'  => '',
			'layout'  => '{"type":"default"}',
			'anchor'  => '',
		)
	);

	$style_attr = array();
	$style_css  = array();
	$border     = array();
	if ( $o['border'] ) {
		$border[]    = '"color":"var:preset|color|' . $o['border'] . '","width":"' . $o['width'] . '","style":"solid"';
		$style_css[] = 'border-color:var(--wp--preset--color--' . $o['border'] . ');border-style:solid;border-width:' . $o['width'];
	}
	if ( $o['radius'] ) {
		$border[]    = '"radius":"' . $o['radius'] . '"';
		$style_css[] = 'border-radius:' . $o['radius'];
	}
	if ( $border ) {
		$style_attr[] = '"border":{' . implode( ',', $border ) . '}';
	}

	$spacing = array();
	if ( $o['margin'] ) {
		$spacing[]   = '"margin":{"top":"var:preset|spacing|' . $o['margin'] . '"}';
		$style_css[] = 'margin-top:var(--wp--preset--spacing--' . $o['margin'] . ')';
	}
	if ( $o['padding'] ) {
		$p = is_array( $o['padding'] ) ? $o['padding'] : array( $o['padding'], $o['padding'], $o['padding'], $o['padding'] );
		if ( $p[0] === $p[2] && $p[1] === $p[3] && $p[0] === $p[1] ) {
			$spacing[] = '"padding":{"top":"' . $p[0] . '","bottom":"' . $p[2] . '","left":"' . $p[3] . '","right":"' . $p[1] . '"}';
		} else {
			$spacing[] = '"padding":{"top":"' . $p[0] . '","bottom":"' . $p[2] . '","left":"' . $p[3] . '","right":"' . $p[1] . '"}';
		}
		$style_css[] = 'padding-top:' . $p[0] . ';padding-right:' . $p[1] . ';padding-bottom:' . $p[2] . ';padding-left:' . $p[3];
	}
	if ( '' !== $o['gap'] ) {
		$spacing[] = '"blockGap":"' . $o['gap'] . '"';
	}
	if ( $spacing ) {
		$style_attr[] = '"spacing":{' . implode( ',', $spacing ) . '}';
	}

	$attrs = array();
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

	$class = array( 'wp-block-group' );
	if ( $o['class'] ) {
		$class[] = $o['class'];
	}
	if ( $o['border'] ) {
		$class[] = 'has-border-color';
	}
	if ( $o['color'] ) {
		$class[] = 'has-' . $o['color'] . '-color';
	}
	if ( $o['bg'] ) {
		$class[] = 'has-' . $o['bg'] . '-background-color';
	}
	if ( $o['color'] ) {
		$class[] = 'has-text-color';
	}
	if ( $o['bg'] ) {
		$class[] = 'has-background';
	}

	return '<!-- wp:group {' . implode( ',', $attrs ) . '} -->' . "\n"
		. '<div class="' . implode( ' ', $class ) . '"' . ( $o['anchor'] ? ' id="' . esc_attr( $o['anchor'] ) . '"' : '' ) . ( $style_css ? ' style="' . implode( ';', $style_css ) . '"' : '' ) . '>'
		. $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Paragraph with palette colour, font and custom typography.
 *
 * @param string $text Plain text (escaped here) unless $html is true.
 * @param array  $o    {
 *     Optional.
 *
 *     @type string $color  Palette slug.
 *     @type string $size   Font size slug.
 *     @type string $px     Custom font size, e.g. 13px.
 *     @type string $font   Font family slug.
 *     @type string $weight Font weight.
 *     @type string $spacing Letter spacing.
 *     @type string $line   Line height.
 *     @type bool   $upper  Uppercase.
 *     @type bool   $center Centered.
 *     @type bool   $html   Text is already escaped HTML.
 * }
 * @return string
 */
function pumppress_sites_crumb_p( $text, array $o = array() ) {
	$o = wp_parse_args(
		$o,
		array(
			'color'   => '',
			'size'    => '',
			'px'      => '',
			'font'    => '',
			'weight'  => '',
			'spacing' => '',
			'line'    => '',
			'upper'   => false,
			'center'  => false,
			'html'    => false,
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
	if ( $o['spacing'] ) {
		$typo[] = '"letterSpacing":"' . $o['spacing'] . '"';
		$css[]  = 'letter-spacing:' . $o['spacing'];
	}
	if ( $o['line'] ) {
		$typo[] = '"lineHeight":"' . $o['line'] . '"';
		$css[]  = 'line-height:' . $o['line'];
	}
	if ( $o['upper'] ) {
		$typo[] = '"textTransform":"uppercase"';
		$css[]  = 'text-transform:uppercase';
	}
	if ( $o['center'] ) {
		$typo[] = '"textAlign":"center"';
	}

	$attrs = array();
	if ( $typo ) {
		$attrs[] = '"style":{"typography":{' . implode( ',', $typo ) . '}}';
	}
	$class = array();
	if ( $o['center'] ) {
		$class[] = 'has-text-align-center';
	}
	if ( $o['color'] ) {
		$attrs[] = '"textColor":"' . $o['color'] . '"';
		$class[] = 'has-' . $o['color'] . '-color';
		$class[] = 'has-text-color';
	}
	if ( $o['size'] ) {
		$attrs[] = '"fontSize":"' . $o['size'] . '"';
	}
	if ( $o['font'] ) {
		$attrs[] = '"fontFamily":"' . $o['font'] . '"';
		$class[] = 'has-' . $o['font'] . '-font-family';
	}
	if ( $o['size'] ) {
		$class[] = 'has-' . $o['size'] . '-font-size';
	}

	return '<!-- wp:paragraph' . ( $attrs ? ' {' . implode( ',', $attrs ) . '}' : '' ) . " -->\n"
		. '<p' . ( $class ? ' class="' . implode( ' ', $class ) . '"' : '' ) . ( $css ? ' style="' . implode( ';', $css ) . '"' : '' ) . '>'
		. ( $o['html'] ? $text : pumppress_sites_text( $text ) ) . "</p>\n<!-- /wp:paragraph -->";
}

/**
 * Heading with a custom size and colour.
 *
 * @param string $text  Text.
 * @param int    $level Level.
 * @param string $px    Font size or ''.
 * @param string $color Palette slug or ''.
 * @return string
 */
function pumppress_sites_crumb_heading( $text, $level = 3, $px = '', $color = '' ) {
	$attrs = array( '"level":' . (int) $level );
	$class = 'wp-block-heading';
	if ( $px ) {
		$attrs[] = '"style":{"typography":{"fontSize":"' . $px . '"}}';
	}
	if ( $color ) {
		$attrs[] = '"textColor":"' . $color . '"';
		$class  .= ' has-' . $color . '-color has-text-color';
	}
	$attrs = 2 === (int) $level && ! $px && ! $color ? '' : ' {' . implode( ',', $attrs ) . '}';

	return "<!-- wp:heading{$attrs} -->\n<h{$level} class=\"{$class}\"" . ( $px ? ' style="font-size:' . $px . '"' : '' ) . '>' . pumppress_sites_text( $text ) . "</h{$level}>\n<!-- /wp:heading -->";
}

/**
 * Closing band: heading, a line and a cocoa button.
 *
 * @param string $title  Heading.
 * @param string $text   Line under the heading.
 * @param string $button Button label.
 * @param string $url    Button link.
 * @return string
 */
function pumppress_sites_crumb_band( $title, $text, $button, $url ) {
	$left = pumppress_sites_crumb_group(
		pumppress_sites_join(
			array(
				pumppress_sites_heading( $title ),
				pumppress_sites_paragraph( pumppress_sites_text( $text ), 'muted', '' ),
			)
		),
		array( 'gap' => 'var:preset|spacing|20' )
	);

	$inner = '<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->' . "\n"
		. '<div class="wp-block-group alignwide">' . $left . "\n\n"
		. pumppress_sites_buttons( array( pumppress_sites_crumb_button( $button, $url, 'cocoa' ) ), '0' )
		. "</div>\n<!-- /wp:group -->";

	return '<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"blush","textColor":"cocoa","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull has-cocoa-color has-blush-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">' . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Scalloped divider like the edge of a cake board.
 *
 * @param bool $on_sugar The next section is sugar coloured (scallops in cream on sugar).
 * @return string
 */
function pumppress_sites_crumb_scallop( $on_sugar = false ) {
	$class = $on_sugar ? 'crumb-scallop crumb-on-sugar' : 'crumb-scallop';

	return '<!-- wp:group {"className":"' . $class . '","align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group alignfull ' . $class . '" style="margin-top:0;margin-bottom:0"></div>' . "\n<!-- /wp:group -->";
}

/**
 * Small rounded white labels, each with one bold part.
 *
 * @param array<int, array{0: string, 1: string}> $items Format with one %s, bold text.
 * @param string                                  $margin Top margin spacing preset slug.
 * @return string
 */
function pumppress_sites_crumb_chips( array $items, $margin = '40' ) {
	$out = array();
	foreach ( $items as $item ) {
		$html  = sprintf( pumppress_sites_text( $item[0] ), '<strong>' . pumppress_sites_text( $item[1] ) . '</strong>' );
		$out[] = pumppress_sites_crumb_group(
			pumppress_sites_crumb_p(
				$html,
				array(
					'color'  => 'muted',
					'size'   => 'small',
					'weight' => '600',
					'html'   => true,
				)
			),
			array(
				'class'   => 'crumb-chip',
				'bg'      => 'white',
				'border'  => 'line',
				'radius'  => '999px',
				'padding' => array( '8px', '14px', '8px', '14px' ),
			)
		);
	}

	return pumppress_sites_crumb_group(
		implode( "\n\n", $out ),
		array(
			'margin' => $margin,
			'gap'    => '8px',
			'layout' => '{"type":"flex","flexWrap":"wrap"}',
		)
	);
}

/**
 * Every cake and treat.
 *
 * @return array<int, array<string, mixed>>
 */
function pumppress_sites_crumb_products() {
	return array(
		array(
			'slug'  => 'signature-drip',
			'name'  => __( 'Signature drip cake', 'pumpmedya-sites' ),
			'group' => 'celebration',
			'blurb' => __( 'Four layers of vanilla sponge, Swiss meringue buttercream, a white chocolate drip and whatever colour you like on the sides.', 'pumpmedya-sites' ),
			'img'   => 'drip-cake.svg',
			'badge' => __( 'Most ordered', 'pumpmedya-sites' ),
			'diet'  => '',
			'sizes' => array(
				array( __( '6 inch', 'pumpmedya-sites' ), __( 'Serves 10 to 12', 'pumpmedya-sites' ), __( '£58', 'pumpmedya-sites' ) ),
				array( __( '8 inch', 'pumpmedya-sites' ), __( 'Serves 20 to 24', 'pumpmedya-sites' ), __( '£84', 'pumpmedya-sites' ) ),
				array( __( '10 inch', 'pumpmedya-sites' ), __( 'Serves 34 to 40', 'pumpmedya-sites' ), __( '£126', 'pumpmedya-sites' ) ),
			),
		),
		array(
			'slug'  => 'chocolate-fudge',
			'name'  => __( 'Chocolate fudge cake', 'pumpmedya-sites' ),
			'group' => 'celebration',
			'blurb' => __( 'Dark Belgian sponge, salted fudge frosting, a proper ganache drip. The one people come back for after a birthday party.', 'pumpmedya-sites' ),
			'img'   => 'fudge-cake.svg',
			'badge' => '',
			'diet'  => '',
			'sizes' => array(
				array( __( '6 inch', 'pumpmedya-sites' ), __( 'Serves 10 to 12', 'pumpmedya-sites' ), __( '£54', 'pumpmedya-sites' ) ),
				array( __( '8 inch', 'pumpmedya-sites' ), __( 'Serves 20 to 24', 'pumpmedya-sites' ), __( '£78', 'pumpmedya-sites' ) ),
				array( __( '10 inch', 'pumpmedya-sites' ), __( 'Serves 34 to 40', 'pumpmedya-sites' ), __( '£118', 'pumpmedya-sites' ) ),
			),
		),
		array(
			'slug'  => 'rainbow-layer',
			'name'  => __( 'Rainbow layer cake', 'pumpmedya-sites' ),
			'group' => 'celebration',
			'blurb' => __( 'Six coloured sponges, vanilla buttercream, sprinkles pressed on by hand. Cut it in front of the room and let them see it.', 'pumpmedya-sites' ),
			'img'   => 'rainbow-cake.svg',
			'badge' => '',
			'diet'  => '',
			'sizes' => array(
				array( __( '6 inch', 'pumpmedya-sites' ), __( 'Serves 10 to 12', 'pumpmedya-sites' ), __( '£62', 'pumpmedya-sites' ) ),
				array( __( '8 inch', 'pumpmedya-sites' ), __( 'Serves 20 to 24', 'pumpmedya-sites' ), __( '£92', 'pumpmedya-sites' ) ),
			),
		),
		array(
			'slug'  => 'wedding-tiers',
			'name'  => __( 'Tiered wedding cake', 'pumpmedya-sites' ),
			'group' => 'weddings',
			'blurb' => __( 'Two, three or four tiers, semi naked or fully iced, seasonal fruit and foliage. Includes a tasting box and a consultation.', 'pumpmedya-sites' ),
			'img'   => 'wedding-cake.svg',
			'badge' => __( 'Tasting box included', 'pumpmedya-sites' ),
			'diet'  => '',
			'sizes' => array(
				array( __( 'Two tiers', 'pumpmedya-sites' ), __( 'Serves 40 to 60', 'pumpmedya-sites' ), __( '£320', 'pumpmedya-sites' ) ),
				array( __( 'Three tiers', 'pumpmedya-sites' ), __( 'Serves 80 to 110', 'pumpmedya-sites' ), __( '£470', 'pumpmedya-sites' ) ),
				array( __( 'Four tiers', 'pumpmedya-sites' ), __( 'Serves 130 to 160', 'pumpmedya-sites' ), __( '£640', 'pumpmedya-sites' ) ),
			),
		),
		array(
			'slug'  => 'cupcake-box',
			'name'  => __( 'Cupcake box', 'pumpmedya-sites' ),
			'group' => 'boxes',
			'blurb' => __( 'Vanilla, chocolate, lemon or salted caramel, iced to your colours. Boxed flat so nothing slides on the drive over.', 'pumpmedya-sites' ),
			'img'   => 'cupcake-box.svg',
			'badge' => '',
			'diet'  => '',
			'sizes' => array(
				array( __( 'Box of 6', 'pumpmedya-sites' ), __( 'Serves 6', 'pumpmedya-sites' ), __( '£19', 'pumpmedya-sites' ) ),
				array( __( 'Box of 12', 'pumpmedya-sites' ), __( 'Serves 12', 'pumpmedya-sites' ), __( '£34', 'pumpmedya-sites' ) ),
				array( __( 'Box of 24', 'pumpmedya-sites' ), __( 'Serves 24', 'pumpmedya-sites' ), __( '£64', 'pumpmedya-sites' ) ),
			),
		),
		array(
			'slug'  => 'brownie-slab',
			'name'  => __( 'Brownie slab', 'pumpmedya-sites' ),
			'group' => 'boxes',
			'blurb' => __( 'Fudge centre, crackled top, cut into squares or sent whole so you can cut them your own size at the office.', 'pumpmedya-sites' ),
			'img'   => 'brownies.svg',
			'badge' => '',
			'diet'  => __( 'Vegan', 'pumpmedya-sites' ),
			'sizes' => array(
				array( __( 'Box of 9', 'pumpmedya-sites' ), __( 'Serves 9', 'pumpmedya-sites' ), __( '£22', 'pumpmedya-sites' ) ),
				array( __( 'Box of 16', 'pumpmedya-sites' ), __( 'Serves 16', 'pumpmedya-sites' ), __( '£36', 'pumpmedya-sites' ) ),
			),
		),
		array(
			'slug'  => 'macaron-stack',
			'name'  => __( 'Macaron stack', 'pumpmedya-sites' ),
			'group' => 'boxes',
			'blurb' => __( 'Six flavours on rotation, matched to your colours for a wedding or a launch. Piped the morning of collection.', 'pumpmedya-sites' ),
			'img'   => 'macarons.svg',
			'badge' => '',
			'diet'  => __( 'Gluten free recipe', 'pumpmedya-sites' ),
			'sizes' => array(
				array( __( 'Box of 12', 'pumpmedya-sites' ), __( 'Serves 12', 'pumpmedya-sites' ), __( '£26', 'pumpmedya-sites' ) ),
				array( __( 'Box of 24', 'pumpmedya-sites' ), __( 'Serves 24', 'pumpmedya-sites' ), __( '£48', 'pumpmedya-sites' ) ),
			),
		),
		array(
			'slug'  => 'lemon-meringue',
			'name'  => __( 'Lemon meringue tart', 'pumpmedya-sites' ),
			'group' => 'patisserie',
			'blurb' => __( 'Amalfi lemon curd, torched Italian meringue, a shortcrust base we blind bake every Wednesday and Friday.', 'pumpmedya-sites' ),
			'img'   => 'lemon-tart.svg',
			'badge' => '',
			'diet'  => '',
			'sizes' => array(
				array( __( '7 inch', 'pumpmedya-sites' ), __( 'Serves 8', 'pumpmedya-sites' ), __( '£26', 'pumpmedya-sites' ) ),
				array( __( '9 inch', 'pumpmedya-sites' ), __( 'Serves 12', 'pumpmedya-sites' ), __( '£36', 'pumpmedya-sites' ) ),
			),
		),
		array(
			'slug'  => 'baked-cheesecake',
			'name'  => __( 'Baked vanilla cheesecake', 'pumpmedya-sites' ),
			'group' => 'patisserie',
			'blurb' => __( 'Slow baked, cooled overnight, finished with cherry or blueberry compote. Travels better than it looks like it should.', 'pumpmedya-sites' ),
			'img'   => 'cheesecake.svg',
			'badge' => '',
			'diet'  => '',
			'sizes' => array(
				array( __( '8 inch', 'pumpmedya-sites' ), __( 'Serves 10', 'pumpmedya-sites' ), __( '£32', 'pumpmedya-sites' ) ),
				array( __( '10 inch', 'pumpmedya-sites' ), __( 'Serves 16', 'pumpmedya-sites' ), __( '£44', 'pumpmedya-sites' ) ),
			),
		),
		array(
			'slug'  => 'coffee-layer',
			'name'  => __( 'Coffee and hazelnut layer', 'pumpmedya-sites' ),
			'group' => 'patisserie',
			'blurb' => __( 'Espresso soak, hazelnut praline, mascarpone cream. Sold whole or by the slice at the counter until it goes.', 'pumpmedya-sites' ),
			'img'   => 'coffee-cake.svg',
			'badge' => '',
			'diet'  => '',
			'sizes' => array(
				array( __( 'Whole cake', 'pumpmedya-sites' ), __( 'Serves 12', 'pumpmedya-sites' ), __( '£38', 'pumpmedya-sites' ) ),
				array( __( 'Slice', 'pumpmedya-sites' ), __( 'Serves 1', 'pumpmedya-sites' ), __( '£4.20', 'pumpmedya-sites' ) ),
			),
		),
		array(
			'slug'  => 'cookie-tin',
			'name'  => __( 'Cookie tin', 'pumpmedya-sites' ),
			'group' => 'boxes',
			'blurb' => __( 'Brown butter chocolate chip, sea salt on top, packed into a tin that keeps them soft for four days.', 'pumpmedya-sites' ),
			'img'   => 'cookie-tin.svg',
			'badge' => '',
			'diet'  => '',
			'sizes' => array(
				array( __( 'Tin of 8', 'pumpmedya-sites' ), __( 'Serves 8', 'pumpmedya-sites' ), __( '£18', 'pumpmedya-sites' ) ),
				array( __( 'Tin of 16', 'pumpmedya-sites' ), __( 'Serves 16', 'pumpmedya-sites' ), __( '£32', 'pumpmedya-sites' ) ),
			),
		),
		array(
			'slug'  => 'dessert-pots',
			'name'  => __( 'Dessert pots', 'pumpmedya-sites' ),
			'group' => 'patisserie',
			'blurb' => __( 'Vanilla panna cotta with strawberries, in glass jars you bring back for 50p off the next order.', 'pumpmedya-sites' ),
			'img'   => 'dessert-pots.svg',
			'badge' => '',
			'diet'  => __( 'Gluten free recipe', 'pumpmedya-sites' ),
			'sizes' => array(
				array( __( 'Set of 4', 'pumpmedya-sites' ), __( 'Serves 4', 'pumpmedya-sites' ), __( '£16', 'pumpmedya-sites' ) ),
				array( __( 'Set of 8', 'pumpmedya-sites' ), __( 'Serves 8', 'pumpmedya-sites' ), __( '£30', 'pumpmedya-sites' ) ),
			),
		),
	);
}

/**
 * Products of one group, or the given slugs.
 *
 * @param string|string[] $which Group key or list of product slugs.
 * @return array<int, array<string, mixed>>
 */
function pumppress_sites_crumb_pick( $which ) {
	$out = array();
	foreach ( pumppress_sites_crumb_products() as $product ) {
		if ( is_array( $which ) ? in_array( $product['slug'], $which, true ) : $which === $product['group'] ) {
			$out[] = $product;
		}
	}

	return $out;
}

/**
 * Text body of a product: badge, name, description, sizes with prices and diet note.
 *
 * @param array<string, mixed> $p       Product.
 * @param string               $padding Group padding.
 * @return string
 */
function pumppress_sites_crumb_product_body( array $p, $padding = '20px' ) {
	$parts = array();
	if ( $p['badge'] ) {
		$parts[] = pumppress_sites_crumb_group(
			pumppress_sites_pill( $p['badge'], 'pink', 'cocoa' ),
			array( 'layout' => '{"type":"flex","flexWrap":"nowrap"}' )
		);
	}
	$parts[] = pumppress_sites_heading( $p['name'], 3 );
	$parts[] = pumppress_sites_paragraph( pumppress_sites_text( $p['blurb'] ), 'muted', 'small' );

	$rows = array();
	foreach ( $p['sizes'] as $size ) {
		$rows[] = '<!-- wp:group {"className":"crumb-size","style":{"border":{"bottom":{"color":"var:preset|color|line","style":"dotted","width":"1px"}},"spacing":{"padding":{"top":"9px","bottom":"9px"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->' . "\n"
			. '<div class="wp-block-group crumb-size" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-style:dotted;border-bottom-width:1px;padding-top:9px;padding-bottom:9px">'
			. pumppress_sites_crumb_p( '<strong>' . pumppress_sites_text( $size[0] ) . '</strong><br>' . pumppress_sites_text( $size[1] ), array( 'color' => 'subtle', 'size' => 'x-small', 'line' => '1.35', 'html' => true ) ) . "\n\n"
			. pumppress_sites_crumb_p( $size[2], array( 'color' => 'cocoa', 'font' => 'display', 'weight' => '700', 'px' => '22px', 'line' => '1.1' ) )
			. "</div>\n<!-- /wp:group -->";
	}
	$parts[] = pumppress_sites_crumb_group( implode( "\n\n", $rows ), array( 'gap' => '0' ) );

	if ( $p['diet'] ) {
		$parts[] = pumppress_sites_crumb_p( $p['diet'], array( 'color' => 'accent', 'size' => 'x-small', 'weight' => '700' ) );
	}

	return pumppress_sites_crumb_group( implode( "\n\n", $parts ), array( 'padding' => $padding, 'gap' => '12px' ) );
}

/**
 * One product card: picture on top, details below.
 *
 * @param array<string, mixed> $p Product.
 * @return string
 */
function pumppress_sites_crumb_product_card( array $p ) {
	return pumppress_sites_crumb_group(
		pumppress_sites_crumb_image( $p['img'], $p['name'], '4/3', '24px 24px 0 0' ) . "\n\n" . pumppress_sites_crumb_product_body( $p, '20px' ),
		array(
			'bg'     => 'white',
			'border' => 'line',
			'radius' => '24px',
			'gap'    => '0',
			'anchor' => $p['slug'],
		)
	);
}

/**
 * Product cards in a grid.
 *
 * @param array<int, array<string, mixed>> $products Products.
 * @param int                              $columns  Columns at desktop width.
 * @return string
 */
function pumppress_sites_crumb_product_grid( array $products, $columns = 3 ) {
	$cards = array();
	foreach ( $products as $product ) {
		$cards[] = pumppress_sites_crumb_product_card( $product );
	}

	return pumppress_sites_grid( implode( "\n\n", $cards ), min( $columns, count( $cards ) ), '16rem', '50', '22px' );
}

/**
 * A single product as a wide card: picture left, details right.
 *
 * @param array<string, mixed> $p Product.
 * @return string
 */
function pumppress_sites_crumb_product_wide( array $p ) {
	$columns = '<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"0","left":"0"}}}} -->' . "\n"
		. '<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"50%"} -->' . "\n"
		. '<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%">' . pumppress_sites_crumb_image( $p['img'], $p['name'], '4/3', '24px 0 0 24px' ) . "</div>\n<!-- /wp:column -->\n\n"
		. '<!-- wp:column {"verticalAlignment":"center","width":"50%"} -->' . "\n"
		. '<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%">' . pumppress_sites_crumb_product_body( $p, '32px' ) . "</div>\n<!-- /wp:column --></div>\n<!-- /wp:columns -->";

	return pumppress_sites_crumb_group(
		$columns,
		array(
			'bg'     => 'white',
			'border' => 'line',
			'radius' => '24px',
			'gap'    => '0',
			'margin' => '50',
			'anchor' => $p['slug'],
		)
	);
}

/**
 * White card with a heading and a line, shared by several sections.
 *
 * @param string $inner Inner blocks.
 * @param string $bg    Background slug.
 * @param string $pad   Padding.
 * @param string $gap   Block gap.
 * @return string
 */
function pumppress_sites_crumb_card( $inner, $bg = 'white', $pad = '24px', $gap = '12px' ) {
	return pumppress_sites_crumb_group(
		$inner,
		array(
			'bg'      => $bg,
			'border'  => 'white' === $bg ? 'line' : '',
			'radius'  => '24px',
			'padding' => $pad,
			'gap'     => $gap,
		)
	);
}

/**
 * Small rounded outlined labels, one per option.
 *
 * @param string[] $labels Labels.
 * @return string
 */
function pumppress_sites_crumb_options( array $labels ) {
	$out = array();
	foreach ( $labels as $label ) {
		$out[] = pumppress_sites_crumb_group(
			pumppress_sites_crumb_p( $label, array( 'color' => 'muted', 'size' => 'small', 'weight' => '600' ) ),
			array(
				'bg'      => 'white',
				'border'  => 'line',
				'width'   => '2px',
				'radius'  => '999px',
				'padding' => array( '6px', '14px', '6px', '14px' ),
			)
		);
	}

	return pumppress_sites_crumb_group( implode( "\n\n", $out ), array( 'gap' => '8px', 'layout' => '{"type":"flex","flexWrap":"wrap"}' ) );
}

/**
 * The order by date card in the hero.
 *
 * @return string
 */
function pumppress_sites_crumb_picker() {
	$label = array(
		'color'   => 'muted',
		'size'    => 'small',
		'weight'  => '700',
	);

	$occasions = array(
		__( 'Birthday', 'pumpmedya-sites' ),
		__( 'Wedding', 'pumpmedya-sites' ),
		__( 'Christening', 'pumpmedya-sites' ),
		__( 'Anniversary', 'pumpmedya-sites' ),
		__( 'Office or event', 'pumpmedya-sites' ),
		__( 'No occasion, just cake', 'pumpmedya-sites' ),
	);

	$outcome = pumppress_sites_crumb_group(
		pumppress_sites_crumb_p( __( 'We need 3 days. Wedding dates take 8 weeks, so send this over and we will talk it through. A £20 deposit holds it.', 'pumpmedya-sites' ), array( 'color' => 'muted', 'size' => 'small', 'line' => '1.5' ) ),
		array(
			'bg'      => 'surface',
			'radius'  => '14px',
			'padding' => array( '14px', '16px', '14px', '16px' ),
		)
	);

	$inner = pumppress_sites_join(
		array(
			pumppress_sites_crumb_p( __( 'Order for a date', 'pumpmedya-sites' ), array( 'color' => 'cocoa', 'font' => 'display', 'weight' => '600', 'px' => '18px' ) ),
			pumppress_sites_crumb_p( __( 'Occasion', 'pumpmedya-sites' ), $label ),
			pumppress_sites_crumb_options( $occasions ),
			pumppress_sites_crumb_p( __( 'Collect or deliver', 'pumpmedya-sites' ), $label ),
			pumppress_sites_crumb_options( array( __( 'Collect', 'pumpmedya-sites' ), __( 'Deliver', 'pumpmedya-sites' ) ) ),
			$outcome,
			pumppress_sites_buttons( array( pumppress_sites_crumb_button( __( 'Start this order', 'pumpmedya-sites' ), pumppress_sites_crumb_url( 'order-and-find-us' ), 'cocoa' ) ), '20' ),
			pumppress_sites_crumb_p( __( 'Nothing is charged here. We confirm the design and the price before you pay a penny.', 'pumpmedya-sites' ), array( 'color' => 'subtle', 'size' => 'x-small' ) ),
		)
	);

	return pumppress_sites_crumb_group(
		$inner,
		array(
			'bg'      => 'white',
			'border'  => 'line',
			'radius'  => '24px',
			'padding' => '20px',
			'gap'     => '10px',
			'margin'  => '40',
		)
	);
}

/**
 * The hero picture stack: one tall picture, two small ones and a price sticker.
 *
 * @return string
 */
function pumppress_sites_crumb_hero_stack() {
	$small = static function ( $class, $file, $alt ) {
		return pumppress_sites_crumb_group( pumppress_sites_crumb_image( $file, $alt, '1/1', '24px' ), array( 'class' => $class ) );
	};

	$sticker = pumppress_sites_crumb_group(
		pumppress_sites_crumb_p( __( 'from £58', 'pumpmedya-sites' ), array( 'color' => 'cocoa', 'font' => 'display', 'weight' => '700', 'px' => '24px', 'line' => '1.15' ) ) . "\n\n"
		. pumppress_sites_crumb_p( __( 'Serves 10 to 12', 'pumpmedya-sites' ), array( 'color' => 'cocoa', 'weight' => '700', 'px' => '13px', 'spacing' => '0.06em', 'upper' => true, 'line' => '1.15' ) ),
		array(
			'class'   => 'crumb-sticker',
			'bg'      => 'pink',
			'radius'  => '999px',
			'padding' => array( '16px', '20px', '16px', '20px' ),
			'gap'     => '0',
		)
	);

	return pumppress_sites_crumb_group(
		pumppress_sites_crumb_image( 'drip-cake.svg', __( 'A pink striped drip cake topped with macarons', 'pumpmedya-sites' ), '4/5', '24px' ) . "\n\n"
		. $small( 'crumb-stack-b', 'wedding-cake.svg', __( 'A three tier wedding cake with summer berries', 'pumpmedya-sites' ) ) . "\n\n"
		. $small( 'crumb-stack-c', 'cupcakes.svg', __( 'Strawberry cupcakes on a pink board', 'pumpmedya-sites' ) ) . "\n\n"
		. $sticker,
		array( 'class' => 'crumb-stack' )
	);
}

/**
 * Dark strip of promises under the hero.
 *
 * @return string
 */
function pumppress_sites_crumb_strip() {
	$out = array();
	foreach (
		array(
			__( 'Baked fresh the morning you collect', 'pumpmedya-sites' ),
			__( 'Vegan and nut free orders welcome', 'pumpmedya-sites' ),
			__( '£20 deposit holds your date', 'pumpmedya-sites' ),
			__( 'Wedding tastings on Thursdays', 'pumpmedya-sites' ),
		) as $text
	) {
		$out[] = pumppress_sites_crumb_p( $text, array( 'color' => 'on-cocoa', 'font' => 'display', 'weight' => '600', 'px' => '16px' ) );
	}

	$inner = '<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":{"top":"10px","left":"28px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"center"}} -->' . "\n"
		. '<div class="wp-block-group alignwide">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";

	return '<!-- wp:group {"className":"crumb-strip","align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"16px","bottom":"16px"}}},"backgroundColor":"cocoa","textColor":"white","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull crumb-strip has-white-color has-cocoa-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:16px;padding-bottom:16px">' . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * The four ordering steps.
 *
 * @return string
 */
function pumppress_sites_crumb_steps() {
	$steps = array(
		array( __( 'Pick a date', 'pumpmedya-sites' ), __( 'Order at least 3 days ahead for a celebration cake, 8 weeks for a wedding. Saturday slots go first.', 'pumpmedya-sites' ) ),
		array( __( 'Tell us the details', 'pumpmedya-sites' ), __( 'Sizes, flavours, colours, the message on top. Send a photo if you have one in mind and we will say honestly what we can match.', 'pumpmedya-sites' ) ),
		array( __( 'Pay a deposit', 'pumpmedya-sites' ), __( '£20 holds a celebration cake, 25 per cent holds a wedding date. The balance is due two days before collection.', 'pumpmedya-sites' ) ),
		array( __( 'Collect or we deliver', 'pumpmedya-sites' ), __( 'Collect from North Street in a box with a non-slip mat, or we deliver within 12 miles for a flat fee by area.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $steps as $index => $step ) {
		$number = pumppress_sites_crumb_group(
			pumppress_sites_crumb_p( (string) ( $index + 1 ), array( 'font' => 'display', 'weight' => '700', 'px' => '20px', 'line' => '1', 'center' => true ) ),
			array(
				'class'  => 'crumb-num',
				'bg'     => 'pink',
				'color'  => 'cocoa',
				'radius' => '999px',
			)
		);

		$out[] = pumppress_sites_crumb_card(
			pumppress_sites_join(
				array(
					$number,
					pumppress_sites_crumb_heading( $step[0], 3, '21px' ),
					pumppress_sites_paragraph( pumppress_sites_text( $step[1] ), 'muted', 'small' ),
				)
			),
			'white',
			'26px',
			'10px'
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 4, '14rem', '50', '20px' );
}

/**
 * Cake builder guide: the options and what each adds to the price.
 *
 * @return string
 */
function pumppress_sites_crumb_builder() {
	$groups = array(
		array(
			__( 'Size', 'pumpmedya-sites' ),
			array(
				array( __( 'One tier', 'pumpmedya-sites' ), __( 'Serves 20 to 24', 'pumpmedya-sites' ), __( '£84', 'pumpmedya-sites' ) ),
				array( __( 'Two tiers', 'pumpmedya-sites' ), __( 'Serves 40 to 60', 'pumpmedya-sites' ), __( '£320', 'pumpmedya-sites' ) ),
				array( __( 'Three tiers', 'pumpmedya-sites' ), __( 'Serves 80 to 110', 'pumpmedya-sites' ), __( '£470', 'pumpmedya-sites' ) ),
			),
		),
		array(
			__( 'Sponge and filling', 'pumpmedya-sites' ),
			array(
				array( __( 'Vanilla and raspberry', 'pumpmedya-sites' ), '', '' ),
				array( __( 'Belgian chocolate fudge', 'pumpmedya-sites' ), '', __( '+£6', 'pumpmedya-sites' ) ),
				array( __( 'Lemon and elderflower', 'pumpmedya-sites' ), '', __( '+£6', 'pumpmedya-sites' ) ),
				array( __( 'Salted caramel biscuit', 'pumpmedya-sites' ), '', __( '+£10', 'pumpmedya-sites' ) ),
				array( __( 'Red velvet', 'pumpmedya-sites' ), '', __( '+£10', 'pumpmedya-sites' ) ),
			),
		),
		array(
			__( 'Finish', 'pumpmedya-sites' ),
			array(
				array( __( 'Smooth buttercream', 'pumpmedya-sites' ), '', '' ),
				array( __( 'Semi naked', 'pumpmedya-sites' ), '', '' ),
				array( __( 'Chocolate drip', 'pumpmedya-sites' ), '', __( '+£12', 'pumpmedya-sites' ) ),
				array( __( 'Fondant with hand piping', 'pumpmedya-sites' ), '', __( '+£28', 'pumpmedya-sites' ) ),
			),
		),
		array(
			__( 'Finishing touches', 'pumpmedya-sites' ),
			array(
				array( __( 'Fresh seasonal flowers', 'pumpmedya-sites' ), '', __( '+£14', 'pumpmedya-sites' ) ),
				array( __( 'Hand cut acrylic topper', 'pumpmedya-sites' ), '', __( '+£12', 'pumpmedya-sites' ) ),
				array( __( 'Edible gold leaf', 'pumpmedya-sites' ), '', __( '+£18', 'pumpmedya-sites' ) ),
				array( __( 'Sparkler candles, set of four', 'pumpmedya-sites' ), '', __( '+£5', 'pumpmedya-sites' ) ),
			),
		),
	);

	$cards = array();
	foreach ( $groups as $group ) {
		$rows = array();
		foreach ( $group[1] as $option ) {
			$left  = $option[1]
				? pumppress_sites_crumb_p( '<strong>' . pumppress_sites_text( $option[0] ) . '</strong><br>' . pumppress_sites_text( $option[1] ), array( 'color' => 'subtle', 'size' => 'x-small', 'line' => '1.35', 'html' => true ) )
				: pumppress_sites_crumb_p( $option[0], array( 'color' => 'cocoa', 'size' => 'small', 'weight' => '600' ) );
			$right = $option[2]
				? pumppress_sites_crumb_p( $option[2], array( 'color' => 'cocoa', 'font' => 'display', 'weight' => '700', 'px' => '18px', 'line' => '1.1' ) )
				: '';

			$rows[] = '<!-- wp:group {"className":"crumb-size","style":{"border":{"bottom":{"color":"var:preset|color|line","style":"dotted","width":"1px"}},"spacing":{"padding":{"top":"9px","bottom":"9px"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->' . "\n"
				. '<div class="wp-block-group crumb-size" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-style:dotted;border-bottom-width:1px;padding-top:9px;padding-bottom:9px">'
				. $left . ( $right ? "\n\n" . $right : '' )
				. "</div>\n<!-- /wp:group -->";
		}

		$cards[] = pumppress_sites_crumb_card(
			pumppress_sites_crumb_p( $group[0], array( 'color' => 'cocoa', 'font' => 'display', 'weight' => '600', 'px' => '18px' ) ) . "\n\n"
			. pumppress_sites_crumb_group( implode( "\n\n", $rows ), array( 'gap' => '0' ) ),
			'white',
			'26px',
			'10px'
		);
	}

	$summary = pumppress_sites_crumb_group(
		pumppress_sites_crumb_group(
			pumppress_sites_join(
				array(
					pumppress_sites_crumb_heading( __( 'Your cake', 'pumpmedya-sites' ), 3, '', 'white' ),
					pumppress_sites_crumb_p( __( 'A guide price. We confirm it after we have seen your colours and your guest numbers.', 'pumpmedya-sites' ), array( 'color' => 'on-cocoa-soft', 'size' => 'small' ) ),
					pumppress_sites_crumb_p( __( 'Up to 30 characters for the message on the cake. Piped by hand, so keep it short and it will look better.', 'pumpmedya-sites' ), array( 'color' => 'on-cocoa-soft', 'size' => 'small' ) ),
				)
			),
			array( 'gap' => '8px' )
		) . "\n\n"
		. pumppress_sites_buttons( array( pumppress_sites_crumb_button( __( 'Send this to the kitchen', 'pumpmedya-sites' ), pumppress_sites_crumb_url( 'order-and-find-us' ) ) ), '0' ),
		array(
			'bg'      => 'cocoa',
			'color'   => 'white',
			'radius'  => '24px',
			'padding' => '26px',
			'gap'     => '20px',
			'margin'  => '50',
			'layout'  => '{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}',
		)
	);

	return pumppress_sites_grid( implode( "\n\n", $cards ), 2, '20rem', '50', '22px' ) . "\n\n" . $summary;
}

/**
 * A table block in the Little Oven Bakery style.
 *
 * @param string[]   $head Column headings.
 * @param string[][] $rows Rows of cell text.
 * @return string
 */
function pumppress_sites_crumb_table( array $head, array $rows ) {
	$thead = '';
	foreach ( $head as $label ) {
		$thead .= '<th scope="col">' . pumppress_sites_text( $label ) . '</th>';
	}
	$body = '';
	foreach ( $rows as $row ) {
		$body .= '<tr>';
		foreach ( $row as $cell ) {
			$body .= '<td>' . pumppress_sites_text( $cell ) . '</td>';
		}
		$body .= '</tr>';
	}

	return '<!-- wp:table {"hasFixedLayout":false,"className":"crumb-table"} -->' . "\n"
		. '<figure class="wp-block-table crumb-table"><table><thead><tr>' . $thead . '</tr></thead><tbody>' . $body . '</tbody></table></figure>' . "\n<!-- /wp:table -->";
}

/**
 * Delivery fees by area.
 *
 * @return string
 */
function pumppress_sites_crumb_delivery_table() {
	return pumppress_sites_crumb_table(
		array( __( 'Area', 'pumpmedya-sites' ), __( 'Postcodes', 'pumpmedya-sites' ), __( 'Fee', 'pumpmedya-sites' ), __( 'Slots', 'pumpmedya-sites' ) ),
		array(
			array( __( 'Bedminster, Southville, Ashton', 'pumpmedya-sites' ), __( 'BS3', 'pumpmedya-sites' ), __( 'Free', 'pumpmedya-sites' ), __( 'Within one mile of the shop', 'pumpmedya-sites' ) ),
			array( __( 'Central Bristol, Clifton, Redland', 'pumpmedya-sites' ), __( 'BS1, BS2, BS6, BS8', 'pumpmedya-sites' ), __( '£6', 'pumpmedya-sites' ), __( 'Morning slots, 9:00 to 12:00', 'pumpmedya-sites' ) ),
			array( __( 'Bishopston, Fishponds, Brislington', 'pumpmedya-sites' ), __( 'BS4, BS5, BS7', 'pumpmedya-sites' ), __( '£9', 'pumpmedya-sites' ), __( 'Afternoon slots, 13:00 to 17:00', 'pumpmedya-sites' ) ),
			array( __( 'Portishead, Nailsea, Keynsham', 'pumpmedya-sites' ), __( 'BS20, BS48, BS31', 'pumpmedya-sites' ), __( '£14', 'pumpmedya-sites' ), __( 'Saturdays only, wedding cakes any day', 'pumpmedya-sites' ) ),
		)
	);
}

/**
 * Allergen table.
 *
 * @return string
 */
function pumppress_sites_crumb_allergen_table() {
	$yes   = __( 'Yes', 'pumpmedya-sites' );
	$no    = __( 'No', 'pumpmedya-sites' );
	$maybe = __( 'May contain', 'pumpmedya-sites' );

	return pumppress_sites_crumb_table(
		array( __( 'Item', 'pumpmedya-sites' ), __( 'Gluten', 'pumpmedya-sites' ), __( 'Dairy', 'pumpmedya-sites' ), __( 'Egg', 'pumpmedya-sites' ), __( 'Nuts', 'pumpmedya-sites' ), __( 'Soya', 'pumpmedya-sites' ) ),
		array(
			array( __( 'Vanilla and raspberry sponge', 'pumpmedya-sites' ), $yes, $yes, $yes, $maybe, $yes ),
			array( __( 'Belgian chocolate fudge sponge', 'pumpmedya-sites' ), $yes, $yes, $yes, $maybe, $yes ),
			array( __( 'Lemon and elderflower sponge', 'pumpmedya-sites' ), $yes, $yes, $yes, $maybe, $no ),
			array( __( 'Vegan brownie slab', 'pumpmedya-sites' ), $yes, $no, $no, $maybe, $yes ),
			array( __( 'Macarons', 'pumpmedya-sites' ), $no, $yes, $yes, __( 'Yes, almond', 'pumpmedya-sites' ), $no ),
			array( __( 'Panna cotta dessert pots', 'pumpmedya-sites' ), $no, $yes, $no, $no, $no ),
		)
	);
}

/**
 * Questions as details blocks.
 *
 * @return string
 */
function pumppress_sites_crumb_faqs() {
	$faqs = array(
		array( __( 'How far ahead should I order?', 'pumpmedya-sites' ), __( 'Three days for a celebration cake and eight weeks for a wedding. We keep a few short notice slots for each Saturday, so it is worth asking even on the Thursday.', 'pumpmedya-sites' ) ),
		array( __( 'Can you match a photo I have seen?', 'pumpmedya-sites' ), __( 'Usually. Send it over and we will tell you what we can match exactly, what we would change so it survives a car journey, and what it would cost.', 'pumpmedya-sites' ) ),
		array( __( 'Do you make nut free or vegan cakes?', 'pumpmedya-sites' ), __( 'Yes. Vegan sponge and vegan brownies are on the list all year. Nut free orders are made first thing on a cleaned down bench, and the allergen sheet comes in the box.', 'pumpmedya-sites' ) ),
		array( __( 'What if my numbers change?', 'pumpmedya-sites' ), __( 'Tell us up to four days before and we will resize the cake and adjust the balance. After that the sponge is already baked.', 'pumpmedya-sites' ) ),
		array( __( 'Do you deliver?', 'pumpmedya-sites' ), __( 'Within 12 miles of BS3, for a flat fee by area. Wedding cakes are set up on site by us, never left in a box for somebody else to assemble.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $faqs as $faq ) {
		$out[] = "<!-- wp:details {\"className\":\"crumb-faq\"} -->\n<details class=\"wp-block-details crumb-faq\"><summary>" . pumppress_sites_text( $faq[0] ) . '</summary>'
			. pumppress_sites_paragraph( pumppress_sites_text( $faq[1] ), '', '' )
			. "</details>\n<!-- /wp:details -->";
	}

	return pumppress_sites_crumb_group( implode( "\n\n", $out ), array( 'gap' => '12px', 'margin' => '50' ) );
}

/**
 * Reviews grid.
 *
 * @return string
 */
function pumppress_sites_crumb_reviews() {
	$reviews = array(
		array( __( 'Ordered on the Tuesday, collected on the Saturday, and the colour matched the invitations exactly. My mum asked for the number before we had even cut it.', 'pumpmedya-sites' ), __( 'Hannah P., Southville', 'pumpmedya-sites' ) ),
		array( __( 'Three tiers for 90 guests. They talked us out of a design that would not have travelled, and the one they suggested was better anyway.', 'pumpmedya-sites' ), __( 'Owen R., Clifton', 'pumpmedya-sites' ) ),
		array( __( 'A nut free birthday cake for my daughter, made in a cleaned down kitchen with the allergen sheet in the box. That mattered more than the cake, and the cake was lovely.', 'pumpmedya-sites' ), __( 'Priya S., Bedminster', 'pumpmedya-sites' ) ),
	);

	$cards = array();
	foreach ( $reviews as $review ) {
		$cards[] = pumppress_sites_crumb_card(
			pumppress_sites_crumb_p( '★★★★★', array( 'color' => 'accent', 'px' => '18px', 'spacing' => '3px' ) ) . "\n\n"
			. pumppress_sites_paragraph( pumppress_sites_text( $review[0] ), 'muted', '' ) . "\n\n"
			. pumppress_sites_crumb_p( $review[1], array( 'color' => 'cocoa', 'size' => 'small', 'weight' => '700' ) ),
			'white',
			'26px',
			'14px'
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $cards ), 3, '16rem', '50', '20px' );
}

/**
 * Reviews heading text.
 *
 * @return string
 */
function pumppress_sites_crumb_rating() {
	/* translators: 1: rating, 2: number of reviews. */
	return sprintf( __( '%1$s out of 5 from %2$s reviews.', 'pumpmedya-sites' ), '4.9', '486' );
}

/**
 * Numbers about the kitchen.
 *
 * @return string
 */
function pumppress_sites_crumb_stats() {
	$stats = array(
		array( __( '3 days', 'pumpmedya-sites' ), __( 'Notice for a celebration cake', 'pumpmedya-sites' ) ),
		array( __( '5', 'pumpmedya-sites' ), __( 'Food hygiene rating since 2016', 'pumpmedya-sites' ) ),
		array( __( '12 miles', 'pumpmedya-sites' ), __( 'Delivery radius from BS3', 'pumpmedya-sites' ) ),
		array( __( '486', 'pumpmedya-sites' ), __( 'Google reviews at 4.9', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $stats as $stat ) {
		$out[] = pumppress_sites_crumb_group(
			pumppress_sites_crumb_p( $stat[0], array( 'color' => 'cocoa', 'font' => 'display', 'weight' => '700', 'px' => '34px', 'line' => '1.1' ) ) . "\n\n"
			. pumppress_sites_crumb_p( $stat[1], array( 'color' => 'muted', 'px' => '14px' ) ),
			array(
				'bg'      => 'surface',
				'radius'  => '24px',
				'padding' => '24px',
				'gap'     => '4px',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 4, '12rem', '50', '18px' );
}

/**
 * The three people.
 *
 * @return string
 */
function pumppress_sites_crumb_team() {
	$team = array(
		array( __( 'Ruth Callaway', 'pumpmedya-sites' ), __( 'Founder and head baker', 'pumpmedya-sites' ), __( 'Trained in a hotel pastry section, opened the North Street shop in 2016 with two ovens and a second hand mixer.', 'pumpmedya-sites' ), __( 'RC', 'pumpmedya-sites' ) ),
		array( __( 'Marco Idowu', 'pumpmedya-sites' ), __( 'Cake decorator', 'pumpmedya-sites' ), __( 'Does the piping, the sugar flowers and every wedding set up. Ten years on tiered cakes, none of them dropped.', 'pumpmedya-sites' ), __( 'MI', 'pumpmedya-sites' ) ),
		array( __( 'Sam Whittle', 'pumpmedya-sites' ), __( 'Kitchen and orders', 'pumpmedya-sites' ), __( 'Answers the phone, runs the allergen checks and packs your box so it arrives the shape it left in.', 'pumpmedya-sites' ), __( 'SW', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $team as $person ) {
		$initials = pumppress_sites_crumb_group(
			pumppress_sites_crumb_p( $person[3], array( 'font' => 'display', 'weight' => '700', 'px' => '20px', 'line' => '1', 'center' => true ) ),
			array(
				'class'  => 'crumb-num crumb-initials',
				'bg'     => 'pink',
				'color'  => 'cocoa',
				'radius' => '999px',
			)
		);

		$out[] = pumppress_sites_crumb_card(
			pumppress_sites_join(
				array(
					$initials,
					pumppress_sites_crumb_heading( $person[0], 3, '21px' ),
					pumppress_sites_crumb_p( $person[1], array( 'color' => 'accent', 'px' => '14px', 'weight' => '600' ) ),
					pumppress_sites_paragraph( pumppress_sites_text( $person[2] ), 'muted', 'small' ),
				)
			),
			'white',
			'24px',
			'8px'
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '16rem', '50', '20px' );
}

/**
 * Tick list.
 *
 * @param string[] $items Items.
 * @return string
 */
function pumppress_sites_crumb_checks( array $items ) {
	$out = array();
	foreach ( $items as $item ) {
		$out[] = pumppress_sites_crumb_group(
			pumppress_sites_crumb_p( '✓', array( 'color' => 'accent', 'weight' => '700' ) ) . "\n\n" . pumppress_sites_paragraph( pumppress_sites_text( $item ), 'muted', '' ),
			array(
				'gap'    => '10px',
				'layout' => '{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}',
			)
		);
	}

	return pumppress_sites_crumb_group( implode( "\n\n", $out ), array( 'gap' => '10px', 'margin' => '40' ) );
}

/**
 * Finished cakes.
 *
 * @return array<int, array{0: string, 1: string, 2: string}> Title, occasion, image file.
 */
function pumppress_sites_crumb_shots() {
	return array(
		array( __( 'Pink stripe drip, 30th birthday', 'pumpmedya-sites' ), __( 'Birthday', 'pumpmedya-sites' ), 'drip-cake.svg' ),
		array( __( 'Three tiers with summer berries, Ashton Court', 'pumpmedya-sites' ), __( 'Wedding', 'pumpmedya-sites' ), 'wedding-cake.svg' ),
		array( __( 'Confetti sponge and cone topper, 7th birthday', 'pumpmedya-sites' ), __( 'Birthday', 'pumpmedya-sites' ), 'confetti-cake.svg' ),
		array( __( 'Chocolate fudge with ganache drip, retirement', 'pumpmedya-sites' ), __( 'Party', 'pumpmedya-sites' ), 'fudge-cake.svg' ),
		array( __( 'Strawberry cupcakes for a baby shower', 'pumpmedya-sites' ), __( 'Party', 'pumpmedya-sites' ), 'cupcakes.svg' ),
		array( __( 'Rainbow layers, school leavers party', 'pumpmedya-sites' ), __( 'Birthday', 'pumpmedya-sites' ), 'rainbow-cake.svg' ),
		array( __( 'Blush macaron tower for a wedding breakfast', 'pumpmedya-sites' ), __( 'Wedding', 'pumpmedya-sites' ), 'macarons.svg' ),
		array( __( 'Two hundred cupcakes for a Harbourside launch', 'pumpmedya-sites' ), __( 'Corporate', 'pumpmedya-sites' ), 'cupcake-tray.svg' ),
		array( __( 'Mint chocolate cupcakes, office birthday round', 'pumpmedya-sites' ), __( 'Corporate', 'pumpmedya-sites' ), 'mint-cupcakes.svg' ),
		array( __( 'Lemon meringue tarts for a christening lunch', 'pumpmedya-sites' ), __( 'Christening', 'pumpmedya-sites' ), 'lemon-tart.svg' ),
		array( __( 'Cookie tins as wedding favours', 'pumpmedya-sites' ), __( 'Wedding', 'pumpmedya-sites' ), 'cookie-tin.svg' ),
		array( __( 'Lemon cupcakes for a charity bake sale', 'pumpmedya-sites' ), __( 'Corporate', 'pumpmedya-sites' ), 'lemon-cupcakes.svg' ),
	);
}

/**
 * Gallery wall: picture, caption and occasion label.
 *
 * @return string
 */
function pumppress_sites_crumb_wall() {
	$out = array();
	foreach ( pumppress_sites_crumb_shots() as $shot ) {
		$caption = pumppress_sites_crumb_group(
			pumppress_sites_crumb_p( $shot[0], array( 'color' => 'cocoa', 'size' => 'small', 'weight' => '600', 'line' => '1.35' ) ) . "\n\n" . pumppress_sites_pill( $shot[1], 'pink', 'cocoa' ),
			array(
				'padding' => array( '14px', '16px', '16px', '16px' ),
				'gap'     => '12px',
				'layout'  => '{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}',
			)
		);

		$out[] = pumppress_sites_crumb_group(
			pumppress_sites_crumb_image( $shot[2], $shot[0], '4/5', '24px 24px 0 0' ) . "\n\n" . $caption,
			array(
				'bg'     => 'white',
				'border' => 'line',
				'radius' => '24px',
				'gap'    => '0',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '16rem', '0', '18px' );
}

/**
 * Shop facts for the order page.
 *
 * @return string
 */
function pumppress_sites_crumb_facts() {
	$phone = '<a href="' . esc_url( pumppress_sites_crumb_phone_href() ) . '">' . pumppress_sites_text( pumppress_sites_crumb_phone() ) . '</a>';
	$email = '<a href="mailto:' . esc_attr( pumppress_sites_crumb_email() ) . '">' . pumppress_sites_text( pumppress_sites_crumb_email() ) . '</a>';
	$wa    = '<a href="' . esc_url( pumppress_sites_crumb_whatsapp() ) . '" target="_blank" rel="noreferrer noopener">' . pumppress_sites_text( __( 'Send a photo of the cake you like', 'pumpmedya-sites' ) ) . '</a>';

	$hours = array();
	foreach ( pumppress_sites_crumb_hours() as $hour ) {
		$hours[] = pumppress_sites_crumb_p( $hour[0] . ', ' . $hour[1], array( 'color' => '' ) );
	}

	$facts = array(
		array( __( 'Shop', 'pumpmedya-sites' ), pumppress_sites_crumb_p( pumppress_sites_crumb_address() ) ),
		array( __( 'Phone', 'pumpmedya-sites' ), pumppress_sites_crumb_p( $phone, array( 'html' => true ) ) ),
		array( __( 'Email', 'pumpmedya-sites' ), pumppress_sites_crumb_p( $email, array( 'html' => true ) ) ),
		array( __( 'WhatsApp', 'pumpmedya-sites' ), pumppress_sites_crumb_p( $wa, array( 'html' => true ) ) ),
		array( __( 'Opening hours', 'pumpmedya-sites' ), pumppress_sites_crumb_group( implode( "\n\n", $hours ), array( 'gap' => '0' ) ) ),
		array( __( 'Parking', 'pumpmedya-sites' ), pumppress_sites_crumb_p( __( 'Free for 30 minutes on North Street, or the Dalby Avenue car park two minutes away.', 'pumpmedya-sites' ) ) ),
	);

	$out = array();
	foreach ( $facts as $fact ) {
		$out[] = pumppress_sites_crumb_group(
			pumppress_sites_crumb_p( $fact[0], array( 'color' => 'subtle', 'px' => '13px', 'weight' => '700', 'spacing' => '0.08em', 'upper' => true ) ) . "\n\n" . $fact[1],
			array(
				'bg'      => 'surface',
				'radius'  => '14px',
				'padding' => array( '16px', '18px', '16px', '18px' ),
				'gap'     => '4px',
			)
		);
	}

	return pumppress_sites_crumb_group( implode( "\n\n", $out ), array( 'gap' => '16px', 'margin' => '40' ) );
}

/**
 * Map placeholder.
 *
 * @return string
 */
function pumppress_sites_crumb_map() {
	return '<!-- wp:group {"style":{"dimensions":{"minHeight":"300px"},"border":{"width":"2px","style":"dashed","color":"var:preset|color|line","radius":"24px"},"spacing":{"margin":{"top":"var:preset|spacing|40"}}},"backgroundColor":"blush","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->' . "\n"
		. '<div class="wp-block-group has-border-color has-blush-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:dashed;border-width:2px;border-radius:24px;margin-top:var(--wp--preset--spacing--40);min-height:300px">'
		. pumppress_sites_crumb_p( __( 'Google Map embed goes here', 'pumpmedya-sites' ), array( 'color' => 'subtle', 'size' => 'small', 'font' => 'display', 'spacing' => '0.08em', 'upper' => true ) )
		. "</div>\n<!-- /wp:group -->";
}

/**
 * Order card replacing the order form: call, email, WhatsApp.
 *
 * @return string
 */
function pumppress_sites_crumb_order_card() {
	/* translators: %s: phone number. */
	$call = sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_crumb_phone() );

	return pumppress_sites_crumb_card(
		pumppress_sites_join(
			array(
				pumppress_sites_crumb_heading( __( 'Order a cake', 'pumpmedya-sites' ), 3 ),
				pumppress_sites_paragraph( pumppress_sites_text( __( 'Ring the shop, send an email or send a photo on WhatsApp. Tell us the date you need it, the occasion, how many people, colours, flavours and any allergies we must know about.', 'pumpmedya-sites' ) ), 'muted', '' ),
				pumppress_sites_buttons(
					array(
						pumppress_sites_crumb_button( $call, pumppress_sites_crumb_phone_href(), 'cocoa' ),
						pumppress_sites_crumb_button( __( 'Email us', 'pumpmedya-sites' ), 'mailto:' . pumppress_sites_crumb_email() ),
						pumppress_sites_crumb_button( __( 'WhatsApp us a photo', 'pumpmedya-sites' ), pumppress_sites_crumb_whatsapp(), 'line' ),
					),
					'30'
				),
				pumppress_sites_paragraph( pumppress_sites_text( __( 'We reply the same working day, usually within a couple of hours. Your details stay with us.', 'pumpmedya-sites' ) ), 'subtle', 'x-small' ),
			)
		),
		'white',
		'26px',
		'14px'
	);
}

/**
 * One group of the price list: heading and its cards.
 *
 * @param int      $index Position in the list (odd ones are sugar coloured).
 * @param string[] $group Key, name and heading.
 * @param string   $cards Card markup.
 * @return string
 */
function pumppress_sites_crumb_section_for( $index, array $group, $cards ) {
	return pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( $group[1] ),
				pumppress_sites_heading( $group[2] ),
				$cards,
			)
		),
		1 === $index % 2 ? 'surface' : ''
	);
}
