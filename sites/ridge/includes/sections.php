<?php
/**
 * Ashworth Roofing (Ridge): content and Ridge specific sections used by the Ridge patterns.
 *
 * Generic pieces (sections, headings, buttons, grids, columns, images) come
 * from the shared library in includes/blocks.php; this file holds only the
 * Ridge content and its colour choices. Everything returns block markup in
 * the form the block editor saves, so a page opened and saved in the editor
 * without changes keeps the same content. Text is translatable and escaped
 * here; the patterns print the result.
 *
 * Ashworth Roofing is a fictional business. Every name, price, postcode and
 * registration number is invented for the demo.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

if ( function_exists( 'pumppress_sites_ridge_roof_picker' ) ) {
	return;
}

/**
 * Phone number shown on the site.
 *
 * @return string
 */
function pumppress_sites_ridge_phone() {
	return '0114 273 0918';
}

/**
 * Phone link.
 *
 * @return string
 */
function pumppress_sites_ridge_phone_href() {
	return 'tel:+441142730918';
}

/**
 * WhatsApp link.
 *
 * @return string
 */
function pumppress_sites_ridge_whatsapp() {
	return 'https://wa.me/447700900456';
}

/**
 * WhatsApp number shown on the site.
 *
 * @return string
 */
function pumppress_sites_ridge_whatsapp_number() {
	return '07700 900456';
}

/**
 * Yard email address.
 *
 * @return string
 */
function pumppress_sites_ridge_email() {
	return 'yard@ashworthroofing.example';
}

/**
 * Opening hours line.
 *
 * @return string
 */
function pumppress_sites_ridge_hours() {
	return __( 'Mon to Fri 7:00 to 17:30, Sat 8:00 to 12:00, storm call-outs 24 hours', 'pumpmedya-sites' );
}

/**
 * Years since the yard opened (1988).
 *
 * @return string
 */
function pumppress_sites_ridge_years() {
	return (string) ( (int) gmdate( 'Y' ) - 1988 );
}

/**
 * URL of an imported Ridge page.
 *
 * @param string $page Page slug from site.json.
 * @return string
 */
function pumppress_sites_ridge_url( $page ) {
	return pumppress_sites_page_url( 'ridge', $page );
}

/**
 * Trade registrations shown on the site.
 *
 * @return string[]
 */
function pumppress_sites_ridge_registrations() {
	return array(
		__( 'NFRC member 118420', 'pumpmedya-sites' ),
		__( 'CompetentRoofer registered', 'pumpmedya-sites' ),
		__( 'TrustMark 2264', 'pumpmedya-sites' ),
		__( 'CHAS accredited', 'pumpmedya-sites' ),
		__( 'CISRS trained scaffolders', 'pumpmedya-sites' ),
	);
}

/**
 * Ridge button styles on top of the shared button.
 *
 * @param string $text  Label.
 * @param string $url   Link.
 * @param string $style brick (theme default), slate, line (outline) or ghost (white outline on slate).
 * @return string
 */
function pumppress_sites_ridge_button( $text, $url, $style = 'brick' ) {
	$styles = array(
		'brick' => array(),
		'slate' => array(
			'background' => 'slate',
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
 * Image block for a Ridge image.
 *
 * @param string $file   File in images/.
 * @param string $alt    Alt text.
 * @param string $ratio  Aspect ratio.
 * @param string $radius Border radius or ''.
 * @return string
 */
function pumppress_sites_ridge_image( $file, $alt, $ratio = '4/3', $radius = '' ) {
	return pumppress_sites_image( 'ridge', $file, $alt, $ratio, $radius );
}

/**
 * Paragraph with the Ridge typography options.
 *
 * @param string $html Paragraph HTML, already escaped.
 * @param array  $o    Options: color (palette slug), font (font family slug), size (font size slug), px (font size), weight, spacing (letter spacing), line (line height), transform, align.
 * @return string
 */
function pumppress_sites_ridge_p( $html, array $o = array() ) {
	$o = wp_parse_args(
		$o,
		array(
			'color'     => '',
			'font'      => '',
			'size'      => '',
			'px'        => '',
			'weight'    => '',
			'spacing'   => '',
			'line'      => '',
			'transform' => '',
			'align'     => '',
		)
	);

	$typo  = array();
	$style = array();
	if ( $o['px'] ) {
		$typo[]  = '"fontSize":"' . $o['px'] . '"';
		$style[] = 'font-size:' . $o['px'];
	}
	if ( $o['weight'] ) {
		$typo[]  = '"fontWeight":"' . $o['weight'] . '"';
		$style[] = 'font-weight:' . $o['weight'];
	}
	if ( $o['spacing'] ) {
		$typo[]  = '"letterSpacing":"' . $o['spacing'] . '"';
		$style[] = 'letter-spacing:' . $o['spacing'];
	}
	if ( $o['line'] ) {
		$typo[]  = '"lineHeight":"' . $o['line'] . '"';
		$style[] = 'line-height:' . $o['line'];
	}
	if ( $o['transform'] ) {
		$typo[]  = '"textTransform":"' . $o['transform'] . '"';
		$style[] = 'text-transform:' . $o['transform'];
	}
	if ( $o['align'] ) {
		$typo[] = '"textAlign":"' . $o['align'] . '"';
	}

	$attrs = array();
	if ( $typo ) {
		$attrs[] = '"style":{"typography":{' . implode( ',', $typo ) . '}}';
	}
	$class = array();
	if ( $o['align'] ) {
		$class[] = 'has-text-align-' . $o['align'];
	}
	if ( $o['color'] ) {
		$attrs[] = '"textColor":"' . $o['color'] . '"';
		$class[] = 'has-' . $o['color'] . '-color has-text-color';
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
		. '<p' . ( $class ? ' class="' . implode( ' ', $class ) . '"' : '' ) . ( $style ? ' style="' . implode( ';', $style ) . '"' : '' ) . '>' . $html . "</p>\n<!-- /wp:paragraph -->";
}

/**
 * Small uppercase Oswald label.
 *
 * @param string $text    Text.
 * @param string $color   Palette slug.
 * @param string $px      Font size.
 * @param string $spacing Letter spacing.
 * @param string $weight  Font weight or ''.
 * @return string
 */
function pumppress_sites_ridge_label( $text, $color = 'subtle', $px = '12px', $spacing = '0.1em', $weight = '' ) {
	return pumppress_sites_ridge_p(
		pumppress_sites_text( $text ),
		array(
			'color'     => $color,
			'font'      => 'display',
			'px'        => $px,
			'weight'    => $weight,
			'spacing'   => $spacing,
			'transform' => 'uppercase',
		)
	);
}

/**
 * Heading with a palette colour and a pixel size.
 *
 * @param string $html  Heading HTML, already escaped.
 * @param int    $level Level.
 * @param string $px    Font size or ''.
 * @param string $color Palette slug or ''.
 * @return string
 */
function pumppress_sites_ridge_h( $html, $level = 3, $px = '', $color = '' ) {
	$attrs = array( '"level":' . (int) $level );
	$class = array( 'wp-block-heading' );
	if ( $px ) {
		$attrs[] = '"style":{"typography":{"fontSize":"' . $px . '"}}';
	}
	if ( $color ) {
		$attrs[] = '"textColor":"' . $color . '"';
		$class[] = 'has-' . $color . '-color has-text-color';
	}

	return '<!-- wp:heading {' . implode( ',', $attrs ) . "} -->\n<h" . (int) $level . ' class="' . implode( ' ', $class ) . '"' . ( $px ? ' style="font-size:' . $px . '"' : '' ) . '>' . $html . '</h' . (int) $level . ">\n<!-- /wp:heading -->";
}

/**
 * Section with a dark (slate) ground: the text is white.
 *
 * @param string $inner Inner blocks.
 * @return string
 */
function pumppress_sites_ridge_dark_section( $inner ) {
	return '<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"backgroundColor":"slate","textColor":"base","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull has-base-color has-slate-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">'
		. "<!-- wp:group {\"align\":\"wide\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group alignwide\">" . $inner . "</div>\n<!-- /wp:group -->"
		. "</div>\n<!-- /wp:group -->";
}

/**
 * Slate page header for inner pages, with the brick course under it.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   H1.
 * @param string $lead    Lead.
 * @return string
 */
function pumppress_sites_ridge_page_header( $eyebrow, $title, $lead ) {
	$inner = pumppress_sites_join(
		array(
			pumppress_sites_eyebrow( $eyebrow, 'blush' ),
			pumppress_sites_heading( $title, 1 ),
			pumppress_sites_lead( $lead, 'on-slate' ),
		)
	);

	return '<!-- wp:group {"className":"ridge-page-head","align":"full","style":{"border":{"bottom":{"color":"var:preset|color|accent","style":"solid","width":"6px"}},"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"slate","textColor":"base","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group ridge-page-head alignfull has-base-color has-slate-background-color has-text-color has-background" style="border-bottom-color:var(--wp--preset--color--accent);border-bottom-style:solid;border-bottom-width:6px;margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">'
		. "<!-- wp:group {\"align\":\"wide\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group alignwide\">" . $inner . "</div>\n<!-- /wp:group -->"
		. "</div>\n<!-- /wp:group -->";
}

/**
 * Brick coloured closing band with a call button.
 *
 * @param string $title  Heading.
 * @param string $text   Line under the heading.
 * @param bool   $whatsapp Show the WhatsApp button instead of the call button.
 * @return string
 */
function pumppress_sites_ridge_band( $title, $text, $whatsapp = false ) {
	if ( $whatsapp ) {
		/* translators: %s: WhatsApp number. */
		$label = sprintf( __( 'WhatsApp %s', 'pumpmedya-sites' ), pumppress_sites_ridge_whatsapp_number() );
		$url   = pumppress_sites_ridge_whatsapp();
	} else {
		/* translators: %s: phone number. */
		$label = sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_ridge_phone() );
		$url   = pumppress_sites_ridge_phone_href();
	}

	$left = "<!-- wp:group {\"style\":{\"spacing\":{\"blockGap\":\"var:preset|spacing|20\"}},\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group\">"
		. pumppress_sites_join(
			array(
				pumppress_sites_heading( $title ),
				pumppress_sites_paragraph( pumppress_sites_text( $text ), 'blush-soft', '' ),
			)
		)
		. "</div>\n<!-- /wp:group -->";

	$inner = '<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->' . "\n"
		. '<div class="wp-block-group alignwide">' . $left . "\n\n"
		. pumppress_sites_buttons( array( pumppress_sites_ridge_button( $label, $url, 'slate' ) ), '0' )
		. "</div>\n<!-- /wp:group -->";

	return '<!-- wp:group {"className":"ridge-band","align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"accent","textColor":"base","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group ridge-band alignfull has-base-color has-accent-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">' . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * The felt course: the thick slate rule with brick dashes under the hero.
 *
 * @return string
 */
function pumppress_sites_ridge_felt() {
	return '<!-- wp:group {"className":"ridge-felt","align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"slate","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group ridge-felt alignfull has-slate-background-color has-background" style="margin-top:0;margin-bottom:0"><!-- wp:spacer {"height":"12px"} -->' . "\n"
		. '<div style="height:12px" aria-hidden="true" class="wp-block-spacer"></div>' . "\n<!-- /wp:spacer --></div>\n<!-- /wp:group -->";
}

/**
 * Cover block with a Ridge image behind its content.
 *
 * @param string $file  File in images/.
 * @param string $alt   Alt text.
 * @param string $inner Inner blocks.
 * @param array  $args  Optional: class, min_height (px), overlay (palette slug), dim (0-100), gradient (CSS), position.
 * @return string
 */
function pumppress_sites_ridge_cover( $file, $alt, $inner, array $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'class'      => '',
			'min_height' => 0,
			'overlay'    => '',
			'dim'        => 0,
			'gradient'   => '',
			'position'   => '',
		)
	);

	$url     = pumppress_sites_asset_url( 'ridge', 'images/' . $file );
	$attrs   = array( '"url":' . wp_json_encode( $url, JSON_UNESCAPED_SLASHES ) );
	$attrs[] = '"alt":' . wp_json_encode( $alt );
	$attrs[] = '"dimRatio":' . (int) $args['dim'];
	if ( $args['overlay'] ) {
		$attrs[] = '"overlayColor":"' . $args['overlay'] . '"';
	}
	if ( $args['gradient'] ) {
		$attrs[] = '"customGradient":' . wp_json_encode( $args['gradient'], JSON_UNESCAPED_SLASHES );
	}
	if ( $args['min_height'] ) {
		$attrs[] = '"minHeight":' . (int) $args['min_height'];
	}
	if ( $args['position'] ) {
		$attrs[] = '"contentPosition":"' . $args['position'] . '"';
	}
	if ( $args['class'] ) {
		$attrs[] = '"className":"' . $args['class'] . '"';
	}
	$attrs[] = '"layout":{"type":"constrained"}';

	$classes = array( 'wp-block-cover' );
	if ( $args['position'] ) {
		$classes[] = 'has-custom-content-position is-position-' . str_replace( ' ', '-', $args['position'] );
	}
	if ( $args['class'] ) {
		$classes[] = $args['class'];
	}

	// The editor writes no number for 50 and a multiple of ten for everything else.
	$dim_class = ( 50 === (int) $args['dim'] ? '' : 'has-background-dim-' . ( 10 * (int) round( (int) $args['dim'] / 10 ) ) . ' ' ) . 'has-background-dim';
	$image     = '<img class="wp-block-cover__image-background" alt="' . esc_attr( $alt ) . '" src="' . esc_url( $url ) . '" data-object-fit="cover"/>';
	$overlay   = $args['overlay'] ? ' has-' . $args['overlay'] . '-background-color' : '';

	if ( $args['gradient'] ) {
		// With a gradient the editor writes the image first, then the gradient layer.
		$layers = $image . '<span aria-hidden="true" class="wp-block-cover__background' . $overlay . ' ' . $dim_class . ' wp-block-cover__gradient-background has-background-gradient" style="background:' . esc_attr( $args['gradient'] ) . '"></span>';
	} else {
		$layers = '<span aria-hidden="true" class="wp-block-cover__background' . $overlay . ' ' . $dim_class . '"></span>' . $image;
	}

	return '<!-- wp:cover {' . implode( ',', $attrs ) . "} -->\n"
		. '<div class="' . implode( ' ', $classes ) . '"' . ( $args['min_height'] ? ' style="min-height:' . (int) $args['min_height'] . 'px"' : '' ) . '>' . $layers
		. '<div class="wp-block-cover__inner-container">' . $inner . "</div></div>\n<!-- /wp:cover -->";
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
function pumppress_sites_ridge_details( $summary, $inner, $open = false, $class = '' ) {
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
 * List with a roof tile tick in front of every item.
 *
 * @param string[] $items Items.
 * @return string
 */
function pumppress_sites_ridge_ticks( array $items ) {
	$li = array();
	foreach ( $items as $item ) {
		$li[] = "<!-- wp:list-item -->\n<li>" . pumppress_sites_text( $item ) . "</li>\n<!-- /wp:list-item -->";
	}

	return '<!-- wp:list {"className":"ridge-ticks","textColor":"muted"} -->' . "\n"
		. '<ul class="wp-block-list ridge-ticks has-muted-color has-text-color">' . implode( "\n\n", $li ) . "</ul>\n<!-- /wp:list -->";
}

/**
 * The guarantee badge: a stamped disc.
 *
 * @return string
 */
function pumppress_sites_ridge_badge() {
	return '<!-- wp:group {"className":"ridge-badge","style":{"spacing":{"blockGap":"0"}},"backgroundColor":"accent","textColor":"base","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group ridge-badge has-base-color has-accent-background-color has-text-color has-background">'
		. pumppress_sites_join(
			array(
				pumppress_sites_ridge_p(
					pumppress_sites_text( '20' ),
					array(
						'font'   => 'display',
						'px'     => '52px',
						'weight' => '700',
						'line'   => '0.9',
						'align'  => 'center',
					)
				),
				pumppress_sites_ridge_p(
					pumppress_sites_text( __( 'year', 'pumpmedya-sites' ) ),
					array(
						'font'      => 'display',
						'px'        => '13px',
						'spacing'   => '0.2em',
						'transform' => 'uppercase',
						'align'     => 'center',
					)
				),
				pumppress_sites_ridge_p(
					pumppress_sites_text( __( 'Workmanship guarantee', 'pumpmedya-sites' ) ),
					array(
						'color'     => 'blush-soft',
						'px'        => '10px',
						'spacing'   => '0.1em',
						'line'      => '1.3',
						'transform' => 'uppercase',
						'align'     => 'center',
					)
				),
			)
		)
		. "</div>\n<!-- /wp:group -->";
}

/**
 * Roof coverings: the picker content.
 *
 * @return array<int, array<string, mixed>>
 */
function pumppress_sites_ridge_roof_types() {
	return array(
		array(
			'label'  => __( 'Slate', 'pumpmedya-sites' ),
			'strap'  => __( 'Natural Welsh and Spanish slate', 'pumpmedya-sites' ),
			'blurb'  => __( 'Stripped back to the rafters, new breathable membrane, treated battens, then hand-sorted slate laid to the original gauge. Terraces across Walkley and Crookes are almost all slate, so we keep three thicknesses in the yard.', 'pumpmedya-sites' ),
			'from'   => __( 'from £96', 'pumpmedya-sites' ),
			'unit'   => __( 'per square metre, supplied and fitted', 'pumpmedya-sites' ),
			'life'   => __( '80 to 100 years', 'pumpmedya-sites' ),
			'time'   => __( '5 to 9 days on a typical terrace', 'pumpmedya-sites' ),
			'img'    => 'slate.svg',
			'alt'    => __( 'Slate roofing work', 'pumpmedya-sites' ),
			'title'  => __( 'Slate roofs', 'pumpmedya-sites' ),
			'button' => __( 'Price my slate roof', 'pumpmedya-sites' ),
			'points' => array(
				__( 'Copper nails and stainless clips as standard', 'pumpmedya-sites' ),
				__( 'Sound salvaged slate re-dressed and reused', 'pumpmedya-sites' ),
				__( 'Dry verge and dry ridge instead of sand and cement', 'pumpmedya-sites' ),
			),
		),
		array(
			'label'  => __( 'Tile', 'pumpmedya-sites' ),
			'strap'  => __( 'Concrete and clay plain tiles, pantiles, interlocking', 'pumpmedya-sites' ),
			'blurb'  => __( 'The covering on most estate housing in Handsworth, Beighton and Chapeltown. We match the profile and the colour rather than the nearest thing on the merchant shelf, so the roof does not look patched from the pavement.', 'pumpmedya-sites' ),
			'from'   => __( 'from £68', 'pumpmedya-sites' ),
			'unit'   => __( 'per square metre, supplied and fitted', 'pumpmedya-sites' ),
			'life'   => __( '50 to 60 years', 'pumpmedya-sites' ),
			'time'   => __( '4 to 7 days on a semi', 'pumpmedya-sites' ),
			'img'    => 'tile.svg',
			'alt'    => __( 'Tile roofing work', 'pumpmedya-sites' ),
			'title'  => __( 'Tile roofs', 'pumpmedya-sites' ),
			'button' => __( 'Price my tile roof', 'pumpmedya-sites' ),
			'points' => array(
				__( 'Profiles matched from a sample off your own roof', 'pumpmedya-sites' ),
				__( 'Ventilated ridge to keep the loft dry', 'pumpmedya-sites' ),
				__( 'Old tiles taken away and recycled, no skip on your drive', 'pumpmedya-sites' ),
			),
		),
		array(
			'label'  => __( 'Flat', 'pumpmedya-sites' ),
			'strap'  => __( 'EPDM rubber, GRP fibreglass, warm-deck extensions', 'pumpmedya-sites' ),
			'blurb'  => __( 'Dormers, garages, single-storey extensions and the back additions on Victorian terraces. One-piece EPDM sheet where the shape allows, so there are no seams to fail, with insulation brought up to current building regulations.', 'pumpmedya-sites' ),
			'from'   => __( 'from £115', 'pumpmedya-sites' ),
			'unit'   => __( 'per square metre, including a new deck', 'pumpmedya-sites' ),
			'life'   => __( '25 to 35 years', 'pumpmedya-sites' ),
			'time'   => __( '2 to 4 days', 'pumpmedya-sites' ),
			'img'    => 'flat.svg',
			'alt'    => __( 'Flat roofing work', 'pumpmedya-sites' ),
			'title'  => __( 'Flat roofs', 'pumpmedya-sites' ),
			'button' => __( 'Price my flat roof', 'pumpmedya-sites' ),
			'points' => array(
				__( 'One-piece membrane on roofs up to 40 square metres', 'pumpmedya-sites' ),
				__( 'Warm-deck build-up with 120 mm insulation', 'pumpmedya-sites' ),
				__( 'Outlets and trims fitted in the same run as the sheet', 'pumpmedya-sites' ),
			),
		),
		array(
			'label'  => __( 'Lead', 'pumpmedya-sites' ),
			'strap'  => __( 'Flashings, valleys, chimney work, bay tops', 'pumpmedya-sites' ),
			'blurb'  => __( 'Where roofs leak, it is usually lead that has been patched with mastic by somebody in a hurry. We strip it out and re-dress code 4 and code 5 lead to the right lengths, with proper welts and clips.', 'pumpmedya-sites' ),
			'from'   => __( 'from £165', 'pumpmedya-sites' ),
			'unit'   => __( 'per linear metre', 'pumpmedya-sites' ),
			'life'   => __( '60 years and beyond', 'pumpmedya-sites' ),
			'time'   => __( '1 to 2 days', 'pumpmedya-sites' ),
			'img'    => 'lead.svg',
			'alt'    => __( 'Lead roofing work', 'pumpmedya-sites' ),
			'title'  => __( 'Lead roofs', 'pumpmedya-sites' ),
			'button' => __( 'Price my lead roof', 'pumpmedya-sites' ),
			'points' => array(
				__( 'Code 4 and code 5 milled lead, never flashband', 'pumpmedya-sites' ),
				__( 'Chimney re-pointed and re-flaunched in the same visit', 'pumpmedya-sites' ),
				__( 'Patination oil applied so it does not stain the brick', 'pumpmedya-sites' ),
			),
		),
	);
}

/**
 * The roof-type picker as an accordion: one row per covering.
 *
 * @return string
 */
function pumppress_sites_ridge_roof_picker() {
	$out = array();
	foreach ( pumppress_sites_ridge_roof_types() as $index => $roof ) {
		$body = pumppress_sites_join(
			array(
				pumppress_sites_ridge_label( $roof['strap'], 'accent', '13px', '0.18em', '600' ),
				pumppress_sites_ridge_h( pumppress_sites_text( $roof['title'] ), 3 ),
				pumppress_sites_paragraph( pumppress_sites_text( $roof['blurb'] ), 'muted', '' ),
				pumppress_sites_ridge_ticks( $roof['points'] ),
				pumppress_sites_ridge_figures(
					array(
						array( __( 'Price', 'pumpmedya-sites' ), $roof['from'], $roof['unit'] ),
						array( __( 'Expected life', 'pumpmedya-sites' ), $roof['life'], '' ),
						array( __( 'Time on site', 'pumpmedya-sites' ), $roof['time'], '' ),
					)
				),
				pumppress_sites_buttons( array( pumppress_sites_ridge_button( $roof['button'], pumppress_sites_ridge_url( 'contact' ) ) ), '30' ),
			)
		);

		$inner = pumppress_sites_columns( pumppress_sites_ridge_image( $roof['img'], $roof['alt'], '4/3' ), $body, '42%' );
		$out[] = pumppress_sites_ridge_details( $roof['label'], $inner, 0 === $index, 'ridge-roof' );
	}

	return '<!-- wp:group {"className":"ridge-picker","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":"0"}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group ridge-picker" style="margin-top:var(--wp--preset--spacing--50)">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * Figures under a covering: label, value and an optional note.
 *
 * @param array<int, array{0: string, 1: string, 2: string}> $items Label, value and note.
 * @return string
 */
function pumppress_sites_ridge_figures( array $items ) {
	$out = array();
	foreach ( $items as $item ) {
		$parts = array(
			pumppress_sites_ridge_label( $item[0], 'subtle', '12px', '0.1em' ),
			pumppress_sites_ridge_p(
				pumppress_sites_text( $item[1] ),
				array(
					'font'      => 'display',
					'px'        => '19px',
					'weight'    => '600',
					'line'      => '1.2',
					'transform' => 'uppercase',
				)
			),
		);
		if ( $item[2] ) {
			$parts[] = pumppress_sites_ridge_p(
				pumppress_sites_text( $item[2] ),
				array(
					'color' => 'subtle',
					'px'    => '12px',
					'line'  => '1.4',
				)
			);
		}
		$out[] = '<!-- wp:group {"style":{"spacing":{"blockGap":"4px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group">' . pumppress_sites_join( $parts ) . "</div>\n<!-- /wp:group -->";
	}

	return '<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|contrast","style":"solid","width":"3px"}},"spacing":{"padding":{"top":"16px"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--contrast);border-top-style:solid;border-top-width:3px;padding-top:16px">'
		. pumppress_sites_grid( implode( "\n\n", $out ), 3, '9rem', '', '14px' )
		. "</div>\n<!-- /wp:group -->";
}

/**
 * Services.
 *
 * @return array<int, array<string, string>>
 */
function pumppress_sites_ridge_services() {
	return array(
		array(
			'slug'  => 're-roofing',
			'title' => __( 'Full re-roofing', 'pumpmedya-sites' ),
			'blurb' => __( 'Strip, membrane, batten and re-cover in slate or tile, with new ridge, verge and flashings. Scaffold, waste and the building notice are in the price.', 'pumpmedya-sites' ),
			'from'  => __( 'from £5,400', 'pumpmedya-sites' ),
			'time'  => __( '5 to 9 days', 'pumpmedya-sites' ),
			'img'   => 'slate.svg',
		),
		array(
			'slug'  => 'repairs',
			'title' => __( 'Leaks and storm repairs', 'pumpmedya-sites' ),
			'blurb' => __( 'Slipped slates, cracked tiles, split flashings, blown ridges. We photograph the fault from the scaffold or the drone before we touch it, and again once it is fixed.', 'pumpmedya-sites' ),
			'from'  => __( 'from £180', 'pumpmedya-sites' ),
			'time'  => __( 'same week, 24 hours after a storm', 'pumpmedya-sites' ),
			'img'   => 'repair.svg',
		),
		array(
			'slug'  => 'flat-roofs',
			'title' => __( 'Flat roofs and dormers', 'pumpmedya-sites' ),
			'blurb' => __( 'EPDM rubber and GRP fibreglass over a new insulated deck. Garages, extensions and dormer cheeks, with the fall corrected so water actually leaves the roof.', 'pumpmedya-sites' ),
			'from'  => __( 'from £2,300', 'pumpmedya-sites' ),
			'time'  => __( '2 to 4 days', 'pumpmedya-sites' ),
			'img'   => 'flat.svg',
		),
		array(
			'slug'  => 'guttering',
			'title' => __( 'Guttering, fascias and soffits', 'pumpmedya-sites' ),
			'blurb' => __( 'Full UPVC or aluminium replacement, or a clear and re-fix where the run is sound. Downpipes taken into the gully properly rather than left to splash the wall.', 'pumpmedya-sites' ),
			'from'  => __( 'from £340', 'pumpmedya-sites' ),
			'time'  => __( '1 to 2 days', 'pumpmedya-sites' ),
			'img'   => 'gutter.svg',
		),
		array(
			'slug'  => 'chimneys',
			'title' => __( 'Chimney and lead work', 'pumpmedya-sites' ),
			'blurb' => __( 'Re-pointing, re-flaunching, new lead soakers and step flashings, removal and capping off. Every stack gets a photo report, because you will never see the top of it yourself.', 'pumpmedya-sites' ),
			'from'  => __( 'from £420', 'pumpmedya-sites' ),
			'time'  => __( '1 to 3 days', 'pumpmedya-sites' ),
			'img'   => 'chimney.svg',
		),
		array(
			'slug'  => 'scaffolding',
			'title' => __( 'Scaffolding', 'pumpmedya-sites' ),
			'blurb' => __( 'Our own towers and edge protection, put up by CISRS trained scaffolders. Erected the working day before we start and struck within two days of finishing.', 'pumpmedya-sites' ),
			'from'  => __( 'from £650', 'pumpmedya-sites' ),
			'time'  => __( 'up the day before', 'pumpmedya-sites' ),
			'img'   => 'scaffold.svg',
		),
	);
}

/**
 * Service cards for the home page: a ruled board, every card links to the services page.
 *
 * @return string
 */
function pumppress_sites_ridge_service_board() {
	$out = array();
	foreach ( pumppress_sites_ridge_services() as $service ) {
		$meta = '<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"2px"}},"spacing":{"margin":{"top":"6px"},"padding":{"top":"12px"},"blockGap":"12px"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->' . "\n"
			. '<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:2px;margin-top:6px;padding-top:12px">'
			. pumppress_sites_ridge_p(
				pumppress_sites_text( $service['from'] ),
				array(
					'color'     => 'accent',
					'font'      => 'display',
					'px'        => '16px',
					'weight'    => '600',
					'spacing'   => '0.08em',
					'line'      => '1.3',
					'transform' => 'uppercase',
				)
			) . "\n\n"
			. pumppress_sites_ridge_label( $service['time'], 'subtle', '12px', '0.08em' )
			. "</div>\n<!-- /wp:group -->";

		$out[] = '<!-- wp:group {"className":"ridge-card","style":{"spacing":{"padding":{"top":"26px","bottom":"24px","left":"24px","right":"24px"},"blockGap":"10px"}},"backgroundColor":"base","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->' . "\n"
			. '<div class="wp-block-group ridge-card has-base-background-color has-background" style="padding-top:26px;padding-right:24px;padding-bottom:24px;padding-left:24px">'
			. pumppress_sites_ridge_h( '<a href="' . esc_url( pumppress_sites_ridge_url( 'services' ) . '#' . $service['slug'] ) . '">' . pumppress_sites_text( $service['title'] ) . '</a>', 3, '23px' ) . "\n\n"
			. pumppress_sites_paragraph( pumppress_sites_text( $service['blurb'] ), 'muted', '' ) . "\n\n"
			. $meta
			. "</div>\n<!-- /wp:group -->";
	}

	return '<!-- wp:group {"className":"ridge-board","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"padding":{"top":"2px","bottom":"2px","left":"2px","right":"2px"},"blockGap":"2px"}},"backgroundColor":"contrast","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"17rem"}} -->' . "\n"
		. '<div class="wp-block-group ridge-board has-contrast-background-color has-background" style="margin-top:var(--wp--preset--spacing--50);padding-top:2px;padding-right:2px;padding-bottom:2px;padding-left:2px">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * Service rows for the services page: picture, text and the price on the right.
 *
 * @return string
 */
function pumppress_sites_ridge_service_rows() {
	$out = array();
	foreach ( pumppress_sites_ridge_services() as $service ) {
		$text = pumppress_sites_join(
			array(
				pumppress_sites_ridge_h( pumppress_sites_text( $service['title'] ), 3 ),
				pumppress_sites_paragraph( pumppress_sites_text( $service['blurb'] ), 'muted', '' ),
				pumppress_sites_buttons( array( pumppress_sites_ridge_button( __( 'Get a price for this', 'pumpmedya-sites' ), pumppress_sites_ridge_url( 'contact' ), 'line' ) ), '30' ),
			)
		);

		$meta = pumppress_sites_join(
			array(
				pumppress_sites_ridge_p(
					pumppress_sites_text( $service['from'] ),
					array(
						'color'     => 'accent',
						'font'      => 'display',
						'px'        => '24px',
						'weight'    => '600',
						'spacing'   => '0.08em',
						'line'      => '1.2',
						'transform' => 'uppercase',
						'align'     => 'right',
					)
				),
				pumppress_sites_ridge_p(
					pumppress_sites_text( $service['time'] ),
					array(
						'color'     => 'subtle',
						'font'      => 'display',
						'px'        => '13px',
						'spacing'   => '0.08em',
						'transform' => 'uppercase',
						'align'     => 'right',
					)
				),
			)
		);

		$out[] = '<!-- wp:group {"className":"ridge-row","style":{"border":{"bottom":{"color":"var:preset|color|line","style":"solid","width":"2px"}},"spacing":{"padding":{"top":"26px","bottom":"26px"}}},"layout":{"type":"default"},"anchor":"' . $service['slug'] . '"} -->' . "\n"
			. '<div class="wp-block-group ridge-row" id="' . $service['slug'] . '" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-style:solid;border-bottom-width:2px;padding-top:26px;padding-bottom:26px">'
			. pumppress_sites_ridge_columns(
				array(
					array( pumppress_sites_ridge_image( $service['img'], $service['title'], '4/3' ), '24%' ),
					array( $text, '54%' ),
					array( $meta, '22%' ),
				)
			)
			. "</div>\n<!-- /wp:group -->";
	}

	return '<!-- wp:group {"className":"ridge-rows","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group ridge-rows">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * Columns with any number of cells, centred vertically.
 *
 * @param array<int, array{0: string, 1: string}> $cells Inner blocks and width of every cell.
 * @return string
 */
function pumppress_sites_ridge_columns( array $cells ) {
	$out = array();
	foreach ( $cells as $cell ) {
		$out[] = '<!-- wp:column {"verticalAlignment":"center","width":"' . $cell[1] . '"} -->' . "\n"
			. '<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:' . $cell[1] . '">' . $cell[0] . "</div>\n<!-- /wp:column -->";
	}

	return '<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|50"}}}} -->' . "\n"
		. '<div class="wp-block-columns alignwide are-vertically-aligned-center">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:columns -->";
}

/**
 * Steps.
 *
 * @return array<int, array{0: string, 1: string}>
 */
function pumppress_sites_ridge_step_list() {
	return array(
		array( __( 'Send a photo', 'pumpmedya-sites' ), __( 'WhatsApp a picture of the roof from the pavement, or of the stain on the ceiling. Most of the time that is enough for us to price a repair the same day.', 'pumpmedya-sites' ) ),
		array( __( 'We get above it', 'pumpmedya-sites' ), __( 'For anything bigger than a repair we fly the drone or put a ladder up, and you get the photographs whether you use us or not.', 'pumpmedya-sites' ) ),
		array( __( 'One written price', 'pumpmedya-sites' ), __( 'Scaffold, waste, materials and VAT in a single figure. No day rates, and no telling you we found something else once we were up there.', 'pumpmedya-sites' ) ),
		array( __( 'Booked, done, signed off', 'pumpmedya-sites' ), __( 'A start date in writing, the crew on site by 7:30, and a 20-year guarantee registered in your name the day we strike the scaffold.', 'pumpmedya-sites' ) ),
	);
}

/**
 * The four steps on the dark ground, followed by the registrations.
 *
 * @return string
 */
function pumppress_sites_ridge_steps() {
	$out = array();
	foreach ( pumppress_sites_ridge_step_list() as $index => $step ) {
		/* translators: %s: step number with a leading zero. */
		$number = sprintf( __( 'Step %s', 'pumpmedya-sites' ), sprintf( '%02d', $index + 1 ) );

		$out[] = '<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|accent","style":"solid","width":"6px"}},"spacing":{"padding":{"top":"18px"},"blockGap":"6px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--accent);border-top-style:solid;border-top-width:6px;padding-top:18px">'
			. pumppress_sites_join(
				array(
					pumppress_sites_ridge_label( $number, 'on-slate-soft', '15px', '0.16em' ),
					pumppress_sites_ridge_h( pumppress_sites_text( $step[0] ), 3, '22px' ),
					pumppress_sites_paragraph( pumppress_sites_text( $step[1] ), 'on-slate', '' ),
				)
			)
			. "</div>\n<!-- /wp:group -->";
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 4, '13rem', '50', 'var:preset|spacing|40' ) . "\n\n" . pumppress_sites_ridge_trust( true );
}

/**
 * Registration badges.
 *
 * @param bool $dark On the dark ground (white outline).
 * @return string
 */
function pumppress_sites_ridge_trust( $dark = false ) {
	$out = array();
	foreach ( pumppress_sites_ridge_registrations() as $badge ) {
		$color = $dark ? '#ffffff73' : 'var:preset|color|slate';
		$css   = $dark ? '#ffffff73' : 'var(--wp--preset--color--slate)';
		$out[] = '<!-- wp:group {"style":{"border":{"color":"' . $color . '","width":"2px","style":"solid"},"spacing":{"padding":{"top":"10px","bottom":"10px","left":"14px","right":"14px"}}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group has-border-color" style="border-color:' . $css . ';border-style:solid;border-width:2px;padding-top:10px;padding-right:14px;padding-bottom:10px;padding-left:14px">'
			. pumppress_sites_ridge_p(
				pumppress_sites_text( $badge ),
				array(
					'font'      => 'display',
					'px'        => '12px',
					'weight'    => '600',
					'spacing'   => '0.08em',
					'line'      => '1.3',
					'transform' => 'uppercase',
				)
			)
			. "</div>\n<!-- /wp:group -->";
	}

	return '<!-- wp:group {"style":{"spacing":{"margin":{"top":"28px"},"blockGap":"10px"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->' . "\n"
		. '<div class="wp-block-group" style="margin-top:28px">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * Projects.
 *
 * @return array<int, array<string, string>>
 */
function pumppress_sites_ridge_projects() {
	return array(
		array( __( 'Victorian terrace re-roof, Walkley', 'pumpmedya-sites' ), __( 'Slate', 'pumpmedya-sites' ), __( '7 days', 'pumpmedya-sites' ), 'slate.svg' ),
		array( __( 'Storm-damaged ridge, Stocksbridge', 'pumpmedya-sites' ), __( 'Repair', 'pumpmedya-sites' ), __( '1 day', 'pumpmedya-sites' ), 'repair.svg' ),
		array( __( 'Semi re-covered in clay pantile, Beighton', 'pumpmedya-sites' ), __( 'Tile', 'pumpmedya-sites' ), __( '5 days', 'pumpmedya-sites' ), 'tile.svg' ),
		array( __( 'EPDM garage roof, Totley', 'pumpmedya-sites' ), __( 'Flat', 'pumpmedya-sites' ), __( '2 days', 'pumpmedya-sites' ), 'flat.svg' ),
		array( __( 'Stack rebuilt and re-leaded, Nether Edge', 'pumpmedya-sites' ), __( 'Lead', 'pumpmedya-sites' ), __( '3 days', 'pumpmedya-sites' ), 'chimney.svg' ),
		array( __( 'Aluminium gutter run, Dore', 'pumpmedya-sites' ), __( 'Guttering', 'pumpmedya-sites' ), __( '2 days', 'pumpmedya-sites' ), 'gutter.svg' ),
		array( __( 'Dormer re-covered, Hillsborough', 'pumpmedya-sites' ), __( 'Flat', 'pumpmedya-sites' ), __( '3 days', 'pumpmedya-sites' ), 'dormer.svg' ),
		array( __( 'Barn conversion roof, Bradfield', 'pumpmedya-sites' ), __( 'Slate', 'pumpmedya-sites' ), __( '12 days', 'pumpmedya-sites' ), 'barn.svg' ),
		array( __( 'Bungalow re-roof, Aughton', 'pumpmedya-sites' ), __( 'Tile', 'pumpmedya-sites' ), __( '4 days', 'pumpmedya-sites' ), 'bungalow.svg' ),
	);
}

/**
 * Project cards: picture with the covering tag on top and the title and days at the bottom.
 *
 * @param int $count Number of projects from the top.
 * @return string
 */
function pumppress_sites_ridge_project_cards( $count = 9 ) {
	$out = array();
	foreach ( array_slice( pumppress_sites_ridge_projects(), 0, $count ) as $project ) {
		$tag = '<!-- wp:group {"style":{"spacing":{"padding":{"top":"6px","bottom":"6px","left":"9px","right":"9px"}}},"backgroundColor":"accent","textColor":"base","layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group has-base-color has-accent-background-color has-text-color has-background" style="padding-top:6px;padding-right:9px;padding-bottom:6px;padding-left:9px">'
			. pumppress_sites_ridge_label( $project[1], '', '11px', '0.1em' )
			. "</div>\n<!-- /wp:group -->";

		$caption = '<!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->' . "\n"
			. '<div class="wp-block-group">'
			. pumppress_sites_ridge_p(
				pumppress_sites_text( $project[0] ),
				array(
					'color'     => 'base',
					'font'      => 'display',
					'px'        => '14px',
					'spacing'   => '0.06em',
					'line'      => '1.25',
					'transform' => 'uppercase',
				)
			) . "\n\n"
			. pumppress_sites_ridge_p(
				pumppress_sites_text( $project[2] ),
				array(
					'color'     => 'blush',
					'font'      => 'display',
					'px'        => '14px',
					'weight'    => '700',
					'spacing'   => '0.06em',
					'line'      => '1.25',
					'transform' => 'uppercase',
				)
			)
			. "</div>\n<!-- /wp:group -->";

		$out[] = pumppress_sites_ridge_cover(
			$project[3],
			$project[0],
			$tag . "\n\n" . $caption,
			array(
				'class'    => 'ridge-shot',
				'dim'      => 100,
				'gradient' => 'linear-gradient(180deg,rgba(26,28,32,0) 55%,rgba(26,28,32,0.9) 100%)',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '16rem', '50', '12px' );
}

/**
 * Customer reviews.
 *
 * @return array<int, array{0: string, 1: string}>
 */
function pumppress_sites_ridge_review_list() {
	return array(
		array( __( 'Two other firms wanted four hundred pounds just to look at it. Ashworth priced off the photo I sent on the Tuesday and fixed the valley on the Thursday.', 'pumpmedya-sites' ), __( 'Helen R., Crookes', 'pumpmedya-sites' ) ),
		array( __( 'The ridge came off in the February storms. They sheeted it that night and did the proper repair the following week, for the price they gave me on the phone.', 'pumpmedya-sites' ), __( 'Michael T., Chapeltown', 'pumpmedya-sites' ) ),
		array( __( 'Full re-roof in seven days, scaffold gone by the Monday. The drone photographs of the finished stack were a nice touch.', 'pumpmedya-sites' ), __( 'Priya S., Nether Edge', 'pumpmedya-sites' ) ),
	);
}

/**
 * One review card.
 *
 * @param array{0: string, 1: string} $review Text and name.
 * @return string
 */
function pumppress_sites_ridge_review_card( array $review ) {
	$top  = '"top":{"color":"var:preset|color|accent","style":"solid","width":"6px"}';
	$side = '{"color":"var:preset|color|line","style":"solid","width":"2px"}';

	return '<!-- wp:group {"style":{"border":{' . $top . ',"right":' . $side . ',"bottom":' . $side . ',"left":' . $side . '},"spacing":{"padding":{"top":"24px","bottom":"24px","left":"24px","right":"24px"},"blockGap":"12px"}},"backgroundColor":"base","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->' . "\n"
		. '<div class="wp-block-group has-base-background-color has-background" style="border-top-color:var(--wp--preset--color--accent);border-top-style:solid;border-top-width:6px;border-right-color:var(--wp--preset--color--line);border-right-style:solid;border-right-width:2px;border-bottom-color:var(--wp--preset--color--line);border-bottom-style:solid;border-bottom-width:2px;border-left-color:var(--wp--preset--color--line);border-left-style:solid;border-left-width:2px;padding-top:24px;padding-right:24px;padding-bottom:24px;padding-left:24px">'
		. pumppress_sites_ridge_p( '★★★★★', array( 'color' => 'accent', 'spacing' => '3px' ) ) . "\n\n"
		. pumppress_sites_paragraph( pumppress_sites_text( $review[0] ), '', 'medium' ) . "\n\n"
		. pumppress_sites_ridge_label( $review[1], 'subtle', '12px', '0.1em' )
		. "</div>\n<!-- /wp:group -->";
}

/**
 * The three reviews in a row.
 *
 * @return string
 */
function pumppress_sites_ridge_reviews() {
	$out = array();
	foreach ( pumppress_sites_ridge_review_list() as $review ) {
		$out[] = pumppress_sites_ridge_review_card( $review );
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '16rem', '50', '16px' );
}

/**
 * Frequently asked questions as an accordion.
 *
 * @return string
 */
function pumppress_sites_ridge_faqs() {
	$faqs = array(
		array( __( 'How quickly can you come out after a storm?', 'pumpmedya-sites' ), __( 'Within 24 hours across the S postcodes for anything letting water in. We sheet the roof and make it safe first, then price the permanent repair once the weather has passed.', 'pumpmedya-sites' ) ),
		array( __( 'Do I need scaffolding for a small repair?', 'pumpmedya-sites' ), __( 'Not always. A single slipped slate on a two-storey terrace can be done off a ladder and a roof ladder. Anything where we work along the roof needs an edge-protected scaffold, and we tell you which before we quote.', 'pumpmedya-sites' ) ),
		array( __( 'What does the 20-year guarantee cover?', 'pumpmedya-sites' ), __( 'Workmanship on full re-roofs and flat roofs, registered in your name and transferable once if you sell. Materials carry the manufacturer warranty on top of it. Repairs carry two years.', 'pumpmedya-sites' ) ),
		array( __( 'Do I need building control for a re-roof?', 'pumpmedya-sites' ), __( 'You do if more than a quarter of the roof area is being re-covered. We are CompetentRoofer registered, so we notify the council ourselves and the certificate reaches you within ten working days. There is no separate fee for it.', 'pumpmedya-sites' ) ),
		array( __( 'Will my insurer pay for storm damage?', 'pumpmedya-sites' ), __( 'Often, for sudden damage rather than wear. We write the report in the format loss adjusters ask for, with dated photographs and the wind speed on the day, and we deal with the adjuster directly if you want us to.', 'pumpmedya-sites' ) ),
		array( __( 'When do I pay?', 'pumpmedya-sites' ), __( 'Nothing up front on repairs. On a re-roof, materials on the first morning and the balance once you have walked the job with us. Bank transfer or card.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $faqs as $index => $faq ) {
		$out[] = pumppress_sites_ridge_details( $faq[0], pumppress_sites_paragraph( pumppress_sites_text( $faq[1] ), 'muted', '' ), 0 === $index, 'ridge-faq' );
	}

	return '<!-- wp:group {"className":"ridge-faqs","style":{"border":{"top":{"color":"var:preset|color|contrast","style":"solid","width":"3px"}},"spacing":{"blockGap":"0","margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group ridge-faqs" style="border-top-color:var(--wp--preset--color--contrast);border-top-style:solid;border-top-width:3px;margin-top:var(--wp--preset--spacing--50)">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * The photo-to-price card: what is happening to the roof, where it is, how to send the photo.
 *
 * @param bool $compact No shadow (the gallery page).
 * @return string
 */
function pumppress_sites_ridge_quote_card( $compact = false ) {
	$problems = array(
		__( 'Water coming through a ceiling', 'pumpmedya-sites' ),
		__( 'Slipped or missing slates', 'pumpmedya-sites' ),
		__( 'Storm damage, ridge or chimney', 'pumpmedya-sites' ),
		__( 'Gutters overflowing', 'pumpmedya-sites' ),
		__( 'Flat roof leaking', 'pumpmedya-sites' ),
		__( 'Quote for a full re-roof', 'pumpmedya-sites' ),
	);

	$chips = array();
	foreach ( $problems as $problem ) {
		$chips[] = '<!-- wp:group {"style":{"border":{"color":"var:preset|color|line","width":"2px","style":"solid"},"spacing":{"padding":{"top":"10px","bottom":"10px","left":"13px","right":"13px"}}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group has-border-color" style="border-color:var(--wp--preset--color--line);border-style:solid;border-width:2px;padding-top:10px;padding-right:13px;padding-bottom:10px;padding-left:13px">'
			. pumppress_sites_ridge_p(
				pumppress_sites_text( $problem ),
				array(
					'color'     => 'muted',
					'font'      => 'display',
					'px'        => '13px',
					'spacing'   => '0.07em',
					'line'      => '1.3',
					'transform' => 'uppercase',
				)
			)
			. "</div>\n<!-- /wp:group -->";
	}

	/* translators: %s: WhatsApp number. */
	$photo_note = sprintf( __( 'From the pavement is fine. Or WhatsApp it to %s.', 'pumpmedya-sites' ), pumppress_sites_ridge_whatsapp_number() );

	$inner = pumppress_sites_join(
		array(
			pumppress_sites_ridge_label( __( 'Send a photo, get a price today', 'pumpmedya-sites' ), 'accent', '15px', '0.12em', '600' ),
			pumppress_sites_ridge_label( __( 'What is happening to the roof?', 'pumpmedya-sites' ), 'contrast', '15px', '0.08em', '600' ),
			'<!-- wp:group {"style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->' . "\n"
				. '<div class="wp-block-group">' . implode( "\n\n", $chips ) . "</div>\n<!-- /wp:group -->",
			pumppress_sites_paragraph( pumppress_sites_text( __( 'We cover every S postcode plus Rotherham, Chesterfield and Barnsley.', 'pumpmedya-sites' ) ), 'subtle', 'small' ),
			pumppress_sites_paragraph( pumppress_sites_text( $photo_note ), 'subtle', 'small' ),
			pumppress_sites_buttons(
				array(
					pumppress_sites_ridge_button( __( 'Get my price', 'pumpmedya-sites' ), pumppress_sites_ridge_url( 'contact' ) ),
					pumppress_sites_ridge_button( __( 'WhatsApp instead', 'pumpmedya-sites' ), pumppress_sites_ridge_whatsapp(), 'line' ),
				),
				'0'
			),
			'<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"12px"}}},"layout":{"type":"default"}} -->' . "\n"
				. '<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;padding-top:12px">'
				. pumppress_sites_paragraph( pumppress_sites_text( __( 'Repairs priced the same working day. Re-roofs need a look, and we book that within two working days.', 'pumpmedya-sites' ) ), 'subtle', 'x-small' )
				. "</div>\n<!-- /wp:group -->",
		)
	);

	$class = $compact ? 'ridge-quote ridge-quote-compact' : 'ridge-quote';

	return '<!-- wp:group {"className":"' . $class . '","style":{"border":{"color":"var:preset|color|contrast","width":"3px","style":"solid"},"spacing":{"padding":{"top":"22px","bottom":"22px","left":"22px","right":"22px"},"blockGap":"14px"}},"backgroundColor":"base","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group ' . $class . ' has-border-color has-base-background-color has-background" style="border-color:var(--wp--preset--color--contrast);border-style:solid;border-width:3px;padding-top:22px;padding-right:22px;padding-bottom:22px;padding-left:22px">'
		. $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * A short fact block: a rule on the left, a small label and the text.
 *
 * @param array<int, array{0: string, 1: string}> $items Label and HTML text pairs.
 * @param string                                  $min   Minimum column width.
 * @return string
 */
function pumppress_sites_ridge_notes( array $items, $min = '15rem' ) {
	$out = array();
	foreach ( $items as $item ) {
		$out[] = '<!-- wp:group {"style":{"border":{"left":{"color":"var:preset|color|accent","style":"solid","width":"5px"}},"spacing":{"padding":{"left":"16px"},"blockGap":"2px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group" style="border-left-color:var(--wp--preset--color--accent);border-left-style:solid;border-left-width:5px;padding-left:16px">'
			. pumppress_sites_ridge_label( $item[0], 'subtle', '12px', '0.1em' ) . "\n\n"
			. pumppress_sites_paragraph( $item[1], '', '' )
			. "</div>\n<!-- /wp:group -->";
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 1, $min, '40', '16px' );
}

/**
 * Figures in a row: a big number and a caption.
 *
 * @param array<int, array{0: string, 1: string}> $stats Number and caption pairs.
 * @return string
 */
function pumppress_sites_ridge_stats( array $stats ) {
	$out = array();
	foreach ( $stats as $stat ) {
		$out[] = '<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group">'
			. pumppress_sites_ridge_p(
				pumppress_sites_text( $stat[0] ),
				array(
					'color'  => 'accent',
					'font'   => 'display',
					'px'     => '40px',
					'weight' => '700',
					'line'   => '1',
				)
			) . "\n\n"
			. pumppress_sites_ridge_p(
				pumppress_sites_text( $stat[1] ),
				array(
					'color' => 'muted',
					'px'    => '14px',
					'line'  => '1.4',
				)
			)
			. "</div>\n<!-- /wp:group -->";
	}

	return '<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|contrast","style":"solid","width":"3px"}},"spacing":{"margin":{"top":"26px"},"padding":{"top":"18px"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--contrast);border-top-style:solid;border-top-width:3px;margin-top:26px;padding-top:18px">'
		. pumppress_sites_grid( implode( "\n\n", $out ), 3, '9rem', '', '16px' )
		. "</div>\n<!-- /wp:group -->";
}
