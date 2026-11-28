<?php
/**
 * Shared block markup library for starter site patterns.
 *
 * Every function returns core block markup in the exact form the block
 * editor saves it (attribute order, class order, inline style order), so a
 * page opened and saved in the editor without changes keeps the same content
 * and re-imports keep updating it. Starter sites build their patterns from
 * these pieces and keep only their own content and colour choices in
 * sites/<slug>/includes/.
 *
 * Text arguments are escaped here unless the parameter says "HTML". Colour
 * arguments are palette slugs.
 *
 * Keep this file free of site specific colours and content: it is shared by
 * every starter site. After changing a function, check the block validation
 * and editor re-serialization of every site that uses it.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

if ( function_exists( 'pumppress_sites_text' ) ) {
	return;
}

/**
 * Escapes text for an HTML text node the way the block editor saves it:
 * <, > and & are encoded, quotes stay as they are.
 *
 * @param string $text Text.
 * @return string
 */
function pumppress_sites_text( $text ) {
	return str_replace( array( '&#039;', '&quot;' ), array( "'", '"' ), esc_html( $text ) );
}

/**
 * Joins sibling blocks the way the editor does.
 *
 * @param string[] $blocks Block markup.
 * @return string
 */
function pumppress_sites_join( array $blocks ) {
	return implode( "\n\n", array_filter( $blocks ) );
}

/**
 * Full width section with a wide inner column.
 *
 * @param string $inner      Inner blocks.
 * @param string $background Palette slug or ''.
 * @param bool   $tight      No top padding (follows a section of the same colour).
 * @param string $anchor     HTML anchor or ''.
 * @param bool   $wrap       Wrap the inner blocks in a wide group.
 * @return string
 */
function pumppress_sites_section( $inner, $background = '', $tight = false, $anchor = '', $wrap = true ) {
	$top   = $tight ? '0' : 'var:preset|spacing|70';
	$top_s = $tight ? '0' : 'var(--wp--preset--spacing--70)';
	$attrs = '{"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"' . $top . '","bottom":"var:preset|spacing|70"}}},' . ( $background ? '"backgroundColor":"' . $background . '",' : '' ) . '"layout":{"type":"constrained"}' . ( $anchor ? ',"anchor":"' . $anchor . '"' : '' ) . '}';
	$class = 'wp-block-group alignfull' . ( $background ? ' has-' . $background . '-background-color has-background' : '' );
	$id    = $anchor ? ' id="' . esc_attr( $anchor ) . '"' : '';

	if ( $wrap ) {
		$inner = "<!-- wp:group {\"align\":\"wide\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group alignwide\">" . $inner . "</div>\n<!-- /wp:group -->";
	}

	return "<!-- wp:group {$attrs} -->\n<div class=\"{$class}\"{$id} style=\"margin-top:0;margin-bottom:0;padding-top:{$top_s};padding-bottom:var(--wp--preset--spacing--70)\">" . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Small uppercase label above a heading.
 *
 * @param string $text  Text.
 * @param string $color Palette slug.
 * @return string
 */
function pumppress_sites_eyebrow( $text, $color = 'accent' ) {
	return '<!-- wp:paragraph {"style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.18em","fontWeight":"800"}},"textColor":"' . $color . '","fontSize":"x-small"} -->' . "\n"
		. '<p class="has-' . $color . '-color has-text-color has-x-small-font-size" style="font-weight:800;letter-spacing:0.18em;text-transform:uppercase">' . pumppress_sites_text( $text ) . "</p>\n<!-- /wp:paragraph -->";
}

/**
 * Heading.
 *
 * @param string $text  Text.
 * @param int    $level Level.
 * @return string
 */
function pumppress_sites_heading( $text, $level = 2 ) {
	$level = (int) $level;
	$attrs = 2 === $level ? '' : ' {"level":' . $level . '}';
	return "<!-- wp:heading{$attrs} -->\n<h{$level} class=\"wp-block-heading\">" . pumppress_sites_text( $text ) . "</h{$level}>\n<!-- /wp:heading -->";
}

/**
 * Lead paragraph.
 *
 * @param string $text  Text.
 * @param string $color Palette slug.
 * @return string
 */
function pumppress_sites_lead( $text, $color = 'muted' ) {
	return '<!-- wp:paragraph {"textColor":"' . $color . '","fontSize":"lead"} -->' . "\n"
		. '<p class="has-' . $color . '-color has-text-color has-lead-font-size">' . pumppress_sites_text( $text ) . "</p>\n<!-- /wp:paragraph -->";
}

/**
 * Paragraph with a palette colour and font size.
 *
 * @param string $html  Paragraph HTML, already escaped.
 * @param string $color Palette slug or ''.
 * @param string $size  Font size slug or ''.
 * @return string
 */
function pumppress_sites_paragraph( $html, $color = 'muted', $size = 'small' ) {
	$attrs = array();
	$class = array();
	if ( $color ) {
		$attrs[] = '"textColor":"' . $color . '"';
		$class[] = 'has-' . $color . '-color has-text-color';
	}
	if ( $size ) {
		$attrs[] = '"fontSize":"' . $size . '"';
		$class[] = 'has-' . $size . '-font-size';
	}
	$attrs = $attrs ? ' {' . implode( ',', $attrs ) . '}' : '';
	$class = $class ? ' class="' . implode( ' ', $class ) . '"' : '';
	return "<!-- wp:paragraph{$attrs} -->\n<p{$class}>" . $html . "</p>\n<!-- /wp:paragraph -->";
}

/**
 * Eyebrow, heading and lead.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   Heading.
 * @param string $lead    Lead or ''.
 * @return string
 */
function pumppress_sites_intro( $eyebrow, $title, $lead = '' ) {
	return pumppress_sites_join(
		array(
			pumppress_sites_eyebrow( $eyebrow ),
			pumppress_sites_heading( $title ),
			$lead ? pumppress_sites_lead( $lead ) : '',
		)
	);
}

/**
 * One button.
 *
 * Without arguments the button uses the theme.json button element style.
 *
 * @param string $text Label.
 * @param string $url  Link.
 * @param array  $args {
 *     Optional.
 *
 *     @type string $background Palette slug for the background.
 *     @type string $color      Palette slug for the text.
 *     @type bool   $outline    Use the core outline style.
 *     @type string $border     Custom border colour (hex).
 * }
 * @return string
 */
function pumppress_sites_button( $text, $url, array $args = array() ) {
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
	$style = '';
	if ( $args['border'] ) {
		$attrs[] = '"style":{"border":{"color":"' . $args['border'] . '"}}';
		$links[] = 'has-border-color';
		$style   = ' style="border-color:' . esc_attr( $args['border'] ) . '"';
	}
	$links[] = 'wp-element-button';

	$attrs = $attrs ? ' {' . implode( ',', $attrs ) . '}' : '';
	$outer = 'wp-block-button' . ( $args['outline'] ? ' is-style-outline' : '' );

	return "<!-- wp:button{$attrs} -->\n<div class=\"{$outer}\"><a class=\"" . implode( ' ', $links ) . '" href="' . esc_url( $url ) . "\"{$style}>" . pumppress_sites_text( $text ) . "</a></div>\n<!-- /wp:button -->";
}

/**
 * Buttons row.
 *
 * @param string[] $buttons Button markup.
 * @param string   $margin  Top margin spacing preset slug.
 * @return string
 */
function pumppress_sites_buttons( array $buttons, $margin = '40' ) {
	return '<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|' . $margin . '"}}}} -->' . "\n"
		. '<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--' . $margin . ')">' . implode( "\n\n", $buttons ) . "</div>\n<!-- /wp:buttons -->";
}

/**
 * Group with a CSS grid layout.
 *
 * @param string $inner   Inner blocks.
 * @param int    $columns Maximum columns.
 * @param string $min     Minimum column width.
 * @param string $margin  Top margin spacing preset slug or ''.
 * @param string $gap     Gap value or ''. One value: grid layouts with a minimum column width cannot take a row and column pair.
 * @return string
 */
function pumppress_sites_grid( $inner, $columns, $min, $margin = '50', $gap = '' ) {
	$spacing = array();
	if ( $margin ) {
		$spacing[] = '"margin":{"top":"var:preset|spacing|' . $margin . '"}';
	}
	if ( $gap ) {
		$spacing[] = '"blockGap":"' . $gap . '"';
	}
	// pp-grid pp-cols-N: assets/sites.css keeps N columns on wide screens and
	// two columns (a lone last card spans the row) on tablets, so no screen
	// width leaves an empty cell. Without the plugin the core grid still works.
	$class = 'pp-grid pp-cols-' . (int) $columns;
	$attrs = '"className":"' . $class . '",' . ( $spacing ? '"style":{"spacing":{' . implode( ',', $spacing ) . '}},' : '' ) . '"layout":{"type":"grid","columnCount":' . (int) $columns . ',"minimumColumnWidth":"' . $min . '"}';
	$style = $margin ? ' style="margin-top:var(--wp--preset--spacing--' . $margin . ')"' : '';
	return "<!-- wp:group {{$attrs}} -->\n<div class=\"wp-block-group {$class}\"{$style}>" . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Coloured page header for inner pages: eyebrow, H1 and lead.
 *
 * @param string $eyebrow    Eyebrow.
 * @param string $title      H1.
 * @param string $lead       Lead.
 * @param string $background Palette slug for the band.
 * @param string $color      Palette slug for the text.
 * @param string $lead_color Palette slug for the lead.
 * @return string
 */
function pumppress_sites_page_header( $eyebrow, $title, $lead, $background = 'contrast', $color = 'base', $lead_color = 'base' ) {
	$inner = pumppress_sites_join(
		array(
			pumppress_sites_eyebrow( $eyebrow ),
			pumppress_sites_heading( $title, 1 ),
			pumppress_sites_lead( $lead, $lead_color ),
		)
	);

	return '<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"' . $background . '","textColor":"' . $color . '","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull has-' . $color . '-color has-' . $background . '-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">'
		. "<!-- wp:group {\"align\":\"wide\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group alignwide\">" . $inner . "</div>\n<!-- /wp:group -->"
		. "</div>\n<!-- /wp:group -->";
}

/**
 * Small rounded label.
 *
 * @param string $text       Text.
 * @param string $background Palette slug.
 * @param string $color      Palette slug.
 * @return string
 */
function pumppress_sites_pill( $text, $background = 'accent', $color = 'contrast' ) {
	return '<!-- wp:group {"style":{"border":{"radius":"999px"},"spacing":{"padding":{"top":"3px","bottom":"3px","left":"9px","right":"9px"}}},"backgroundColor":"' . $background . '","textColor":"' . $color . '","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group has-' . $color . '-color has-' . $background . '-background-color has-text-color has-background" style="border-radius:999px;padding-top:3px;padding-right:9px;padding-bottom:3px;padding-left:9px">'
		. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"11px","textTransform":"uppercase","letterSpacing":"0.08em","fontWeight":"800","lineHeight":"1.5"}}} -->' . "\n"
		. '<p style="font-size:11px;font-weight:800;letter-spacing:0.08em;line-height:1.5;text-transform:uppercase">' . pumppress_sites_text( $text ) . "</p>\n<!-- /wp:paragraph -->"
		. "</div>\n<!-- /wp:group -->";
}

/**
 * Image block for a file in a starter site's images folder.
 *
 * @param string $site   Site slug.
 * @param string $file   File in images/.
 * @param string $alt    Alt text.
 * @param string $ratio  Aspect ratio.
 * @param string $radius Border radius or ''.
 * @return string
 */
function pumppress_sites_image( $site, $file, $alt, $ratio = '4/3', $radius = '' ) {
	$attrs = '{"aspectRatio":"' . $ratio . '","scale":"cover","sizeSlug":"full","linkDestination":"none"' . ( $radius ? ',"style":{"border":{"radius":"' . $radius . '"}}' : '' ) . '}';
	$class = 'wp-block-image size-full' . ( $radius ? ' has-custom-border' : '' );
	$style = ( $radius ? 'border-radius:' . $radius . ';' : '' ) . 'aspect-ratio:' . $ratio . ';object-fit:cover';
	return "<!-- wp:image {$attrs} -->\n<figure class=\"{$class}\"><img src=\"" . esc_url( pumppress_sites_asset_url( $site, 'images/' . $file ) ) . '" alt="' . pumppress_sites_alt( $alt ) . "\" style=\"{$style}\"/></figure>\n<!-- /wp:image -->";
}

/**
 * Alt text escaped the way the block editor saves it: esc_attr turns an
 * apostrophe into &#039;, the editor writes a plain ', so a page saved in the
 * editor without changes would no longer match the imported markup.
 *
 * @param string $alt Alt text.
 * @return string
 */
function pumppress_sites_alt( $alt ) {
	return str_replace( '&#039;', "'", esc_attr( $alt ) );
}

/**
 * Two columns, stacked on small screens.
 *
 * @param string $left       Left column blocks.
 * @param string $right      Right column blocks.
 * @param string $left_width Left column width.
 * @param string $align      Vertical alignment: top or center.
 * @return string
 */
function pumppress_sites_columns( $left, $right, $left_width = '56%', $align = 'top' ) {
	$right_width = ( 100 - (int) $left_width ) . '%';
	$valign      = 'center' === $align ? '"verticalAlignment":"center",' : '';
	$class       = 'center' === $align ? ' are-vertically-aligned-center' : '';
	$col_attr    = 'center' === $align ? '"verticalAlignment":"center",' : '';
	$col_class   = 'center' === $align ? ' is-vertically-aligned-center' : '';

	return '<!-- wp:columns {' . $valign . '"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->' . "\n"
		. '<div class="wp-block-columns alignwide' . $class . '"><!-- wp:column {' . $col_attr . '"width":"' . $left_width . '"} -->' . "\n"
		. '<div class="wp-block-column' . $col_class . '" style="flex-basis:' . $left_width . '">' . $left . "</div>\n<!-- /wp:column -->\n\n"
		. '<!-- wp:column {' . $col_attr . '"width":"' . $right_width . '"} -->' . "\n"
		. '<div class="wp-block-column' . $col_class . '" style="flex-basis:' . $right_width . '">' . $right . "</div>\n<!-- /wp:column --></div>\n<!-- /wp:columns -->";
}

/**
 * Whether the import that renders the pattern adds the theme credit link.
 *
 * The site owner opts in on the import screen (or with --credit in WP-CLI).
 * Footer patterns print the credit only when this returns true.
 *
 * @return bool
 */
function pumppress_sites_credit_enabled() {
	return PumpPress_Sites\Importer::credit_enabled();
}

/**
 * The theme credit link, for footer patterns. Print it only when
 * pumppress_sites_credit_enabled() is true.
 *
 * @return string Escaped link HTML.
 */
function pumppress_sites_credit_link() {
	return '<a href="https://pumpmedya.com/pumppress" rel="nofollow">' . esc_html__( 'PumpPress by Pumpmedya', 'pumpmedya-sites' ) . '</a>';
}
