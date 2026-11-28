<?php
/**
 * Harbour: content and Harbour specific sections used by the Harbour patterns.
 *
 * Generic pieces (sections, headings, buttons, grids, columns, images) come
 * from the shared library in includes/blocks.php; this file holds only the
 * Harbour content and its colour choices. Everything returns block markup in
 * the form the block editor saves, so a page opened and saved in the editor
 * without changes keeps the same content. Text is translatable and escaped
 * here; the patterns print the result.
 *
 * Harbour is a fictional business. Every boat, skipper, price and name is
 * invented for the demo.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

if ( function_exists( 'pumppress_sites_harbour_catch_board' ) ) {
	return;
}

/**
 * Phone number shown on the site.
 *
 * @return string
 */
function pumppress_sites_harbour_phone() {
	return '01947 601 884';
}

/**
 * Phone link.
 *
 * @return string
 */
function pumppress_sites_harbour_phone_href() {
	return 'tel:+441947601884';
}

/**
 * URL of an imported Harbour page.
 *
 * @param string $page Page slug from site.json.
 * @return string
 */
function pumppress_sites_harbour_url( $page ) {
	return pumppress_sites_page_url( 'harbour', $page );
}

/**
 * URL of a Harbour image.
 *
 * @param string $file File name in images/.
 * @return string
 */
function pumppress_sites_harbour_img( $file ) {
	return pumppress_sites_asset_url( 'harbour', 'images/' . $file );
}

/**
 * Years on Pier Road (open since 1978).
 *
 * @return string
 */
function pumppress_sites_harbour_years() {
	return (string) ( (int) gmdate( 'Y' ) - 1978 );
}

/**
 * Harbour button styles on top of the shared button.
 *
 * @param string $text  Label.
 * @param string $url   Link.
 * @param string $style rope, navy, line (navy outline) or ghost (white outline on navy).
 * @return string
 */
function pumppress_sites_harbour_button( $text, $url, $style = 'rope' ) {
	$styles = array(
		'rope'  => array(),
		'navy'  => array(
			'background' => 'navy',
			'color'      => 'base',
		),
		'line'  => array( 'outline' => true ),
		'ghost' => array(
			'color'   => 'base',
			'outline' => true,
			'border'  => '#ffffff8c',
		),
	);

	return pumppress_sites_button( $text, $url, isset( $styles[ $style ] ) ? $styles[ $style ] : array() );
}

/**
 * Navy page header for inner pages.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   H1.
 * @param string $lead    Lead.
 * @return string
 */
function pumppress_sites_harbour_page_header( $eyebrow, $title, $lead ) {
	return pumppress_sites_page_header( $eyebrow, $title, $lead, 'navy', 'base', 'on-navy' );
}

/**
 * Image block for a Harbour image.
 *
 * @param string $file   File in images/.
 * @param string $alt    Alt text.
 * @param string $ratio  Aspect ratio.
 * @param string $radius Border radius or ''.
 * @return string
 */
function pumppress_sites_harbour_image( $file, $alt, $ratio = '4/3', $radius = '' ) {
	return pumppress_sites_image( 'harbour', $file, $alt, $ratio, $radius );
}

/**
 * Rope coloured closing band with a call button.
 *
 * @param string $title Heading.
 * @param string $text  Line under the heading.
 * @return string
 */
function pumppress_sites_harbour_band( $title, $text ) {
	/* translators: %s: phone number. */
	$call = sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_harbour_phone() );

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
		. pumppress_sites_buttons( array( pumppress_sites_harbour_button( $call, pumppress_sites_harbour_phone_href(), 'navy' ) ), '0' )
		. "</div>\n<!-- /wp:group -->";

	return '<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"accent","textColor":"contrast","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull has-contrast-color has-accent-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">' . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Today's catch.
 *
 * @return array<int, array<string, string>>
 */
function pumppress_sites_harbour_catch() {
	return array(
		array(
			'fish'    => __( 'Whitby cod', 'pumpmedya-sites' ),
			'boat'    => __( 'Emma Jane WY 118', 'pumpmedya-sites' ),
			'skipper' => __( 'Skipper Dan Cowley', 'pumpmedya-sites' ),
			'gear'    => __( 'Day boat, seine net', 'pumpmedya-sites' ),
			'cook'    => __( 'In beer batter, or grilled with parsley butter', 'pumpmedya-sites' ),
			'price'   => __( '£16.50', 'pumpmedya-sites' ),
			'status'  => 'on',
		),
		array(
			'fish'    => __( 'Haddock', 'pumpmedya-sites' ),
			'boat'    => __( 'Northern Light WY 42', 'pumpmedya-sites' ),
			'skipper' => __( 'Skipper Ray Pearson', 'pumpmedya-sites' ),
			'gear'    => __( 'Day boat, longline', 'pumpmedya-sites' ),
			'cook'    => __( 'Battered with chips and mushy peas', 'pumpmedya-sites' ),
			'price'   => __( '£15.90', 'pumpmedya-sites' ),
			'status'  => 'on',
		),
		array(
			'fish'    => __( 'Lobster, native', 'pumpmedya-sites' ),
			'boat'    => __( 'Kittiwake WY 7', 'pumpmedya-sites' ),
			'skipper' => __( 'Skipper Ben Hodgson', 'pumpmedya-sites' ),
			'gear'    => __( 'Pots, hauled at first light', 'pumpmedya-sites' ),
			'cook'    => __( 'Half, grilled with garlic and lemon', 'pumpmedya-sites' ),
			'price'   => __( '£26.00', 'pumpmedya-sites' ),
			'status'  => 'low',
		),
		array(
			'fish'    => __( 'Brown crab', 'pumpmedya-sites' ),
			'boat'    => __( 'Kittiwake WY 7', 'pumpmedya-sites' ),
			'skipper' => __( 'Skipper Ben Hodgson', 'pumpmedya-sites' ),
			'gear'    => __( 'Pots off Sandsend', 'pumpmedya-sites' ),
			'cook'    => __( 'Dressed cold, brown bread and butter', 'pumpmedya-sites' ),
			'price'   => __( '£14.50', 'pumpmedya-sites' ),
			'status'  => 'on',
		),
		array(
			'fish'    => __( 'Monkfish tail', 'pumpmedya-sites' ),
			'boat'    => __( 'Saltwind WY 65', 'pumpmedya-sites' ),
			'skipper' => __( 'Skipper Alan Ward', 'pumpmedya-sites' ),
			'gear'    => __( 'Trawl, 12 miles out', 'pumpmedya-sites' ),
			'cook'    => __( 'Roasted on the bone with brown shrimp', 'pumpmedya-sites' ),
			'price'   => __( '£23.00', 'pumpmedya-sites' ),
			'status'  => 'on',
		),
		array(
			'fish'    => __( 'Turbot', 'pumpmedya-sites' ),
			'boat'    => __( 'Emma Jane WY 118', 'pumpmedya-sites' ),
			'skipper' => __( 'Skipper Dan Cowley', 'pumpmedya-sites' ),
			'gear'    => __( 'Day boat, seine net', 'pumpmedya-sites' ),
			'cook'    => __( 'Whole on the grill for two, market weight', 'pumpmedya-sites' ),
			'price'   => __( 'Sold out', 'pumpmedya-sites' ),
			'status'  => 'off',
		),
	);
}

/**
 * The catch board: a core table with one row per landing. The fish is the
 * row header, the price and its status ("Few left", "Sold out") sit in the
 * second column as text. Sold out rows stay on the board.
 *
 * @param bool $compact Home page version: five rows, details on the first row only.
 * @return string
 */
function pumppress_sites_harbour_catch_board( $compact = false ) {
	$rows = pumppress_sites_harbour_catch();
	$rows = $compact ? array_slice( $rows, 0, 5 ) : $rows;
	$body = '';

	foreach ( $rows as $index => $row ) {
		$off  = 'off' === $row['status'];
		$open = ! $compact || 0 === $index;

		$fish = '<strong>' . pumppress_sites_text( $row['fish'] ) . '</strong>';
		if ( $off ) {
			$fish = '<s>' . $fish . '</s>';
		}
		$fish .= '<br>' . pumppress_sites_text( $row['boat'] );

		if ( $open ) {
			$fish .= '<br>' . pumppress_sites_text( $row['skipper'] . '. ' . $row['gear'] . '.' );
			$fish .= '<br><strong>' . pumppress_sites_text( __( 'In the kitchen:', 'pumpmedya-sites' ) ) . '</strong> ' . pumppress_sites_text( $row['cook'] );
			if ( 'low' === $row['status'] ) {
				$fish .= '<br><mark style="background-color:transparent" class="has-inline-color has-accent-deep-color">' . pumppress_sites_text( __( 'Two left as of this morning.', 'pumpmedya-sites' ) ) . '</mark>';
			}
			if ( $off ) {
				$fish .= '<br><mark style="background-color:transparent" class="has-inline-color has-accent-deep-color">' . pumppress_sites_text( __( 'Gone. Back on the board when the next tide lands one.', 'pumpmedya-sites' ) ) . '</mark>';
			}
		}

		$price = $off ? '<s>' . pumppress_sites_text( $row['price'] ) . '</s>' : pumppress_sites_text( $row['price'] );
		if ( 'low' === $row['status'] ) {
			$price .= ' <mark style="background-color:#f28c28" class="has-inline-color has-contrast-color">' . pumppress_sites_text( __( 'Few left', 'pumpmedya-sites' ) ) . '</mark>';
		}

		$body .= '<tr><th scope="row">' . $fish . '</th><td class="has-text-align-right" data-align="right">' . $price . '</td></tr>';
	}

	$head = '<!-- wp:group {"style":{"border":{"radius":{"topLeft":"12px","topRight":"12px"}},"spacing":{"padding":{"top":"14px","bottom":"14px","left":"20px","right":"20px"}}},"backgroundColor":"navy-deep","textColor":"base","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->' . "\n"
		. '<div class="wp-block-group has-base-color has-navy-deep-background-color has-text-color has-background" style="border-top-left-radius:12px;border-top-right-radius:12px;padding-top:14px;padding-right:20px;padding-bottom:14px;padding-left:20px">'
		. '<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}},"fontFamily":"display"} -->' . "\n" . '<p class="has-display-font-family" style="font-weight:700">' . esc_html__( 'Today on the board', 'pumpmedya-sites' ) . "</p>\n<!-- /wp:paragraph -->\n\n"
		. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px","textTransform":"uppercase","letterSpacing":"0.12em","fontWeight":"800"}},"textColor":"accent"} -->' . "\n" . '<p class="has-accent-color has-text-color" style="font-size:12px;font-weight:800;letter-spacing:0.12em;text-transform:uppercase">' . esc_html__( 'Landed on the morning tide, 06:40', 'pumpmedya-sites' ) . "</p>\n<!-- /wp:paragraph -->"
		. "</div>\n<!-- /wp:group -->";

	$table = '<!-- wp:table {"hasFixedLayout":false,"className":"harbour-catch"} -->' . "\n"
		. '<figure class="wp-block-table harbour-catch"><table><thead><tr><th scope="col">' . pumppress_sites_text( __( 'Fish, boat and kitchen', 'pumpmedya-sites' ) ) . '</th><th class="has-text-align-right" data-align="right" scope="col">' . pumppress_sites_text( __( 'Price', 'pumpmedya-sites' ) ) . '</th></tr></thead>'
		. '<tbody>' . $body . '</tbody></table>'
		. '<figcaption class="wp-element-caption">' . pumppress_sites_text( __( 'Prices are for the plate, chips included on the fryer dishes. Market fish is weighed in front of you.', 'pumpmedya-sites' ) ) . '</figcaption></figure>'
		. "\n<!-- /wp:table -->";

	return '<!-- wp:group {"style":{"border":{"radius":"12px","width":"1px","color":"var:preset|color|line","style":"solid"},"spacing":{"blockGap":"0"},"shadow":"0 22px 44px #06182c47"},"backgroundColor":"base","textColor":"contrast","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group has-border-color has-contrast-color has-base-background-color has-text-color has-background" style="border-color:var(--wp--preset--color--line);border-style:solid;border-width:1px;border-radius:12px;box-shadow:0 22px 44px #06182c47">'
		. $head . "\n\n" . $table
		. "</div>\n<!-- /wp:group -->";
}

/**
 * Quay to plate steps.
 *
 * @return string
 */
function pumppress_sites_harbour_chain() {
	$steps = array(
		array( __( 'The boats land', 'pumpmedya-sites' ), __( 'Five day boats work out of Whitby and sell to us on the quay. Nothing travels further than the width of the harbour.', 'pumpmedya-sites' ) ),
		array( __( 'Filleted at eight', 'pumpmedya-sites' ), __( 'Sam fillets in the back kitchen with the door open, so you can watch it happen on your way past.', 'pumpmedya-sites' ) ),
		array( __( 'On the board by eleven', 'pumpmedya-sites' ), __( 'Whatever came in goes on the catch board with the boat and the skipper next to it. When it is gone, it is gone.', 'pumpmedya-sites' ) ),
		array( __( 'Cooked to order', 'pumpmedya-sites' ), __( 'Batter is mixed in small buckets through service. Nothing sits under a lamp waiting for you.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $steps as $index => $step ) {
		$number = '<!-- wp:group {"style":{"border":{"radius":"999px"},"spacing":{"padding":{"top":"2px","bottom":"2px","left":"9px","right":"9px"}}},"backgroundColor":"navy","textColor":"base","layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group has-base-color has-navy-background-color has-text-color has-background" style="border-radius:999px;padding-top:2px;padding-right:9px;padding-bottom:2px;padding-left:9px">'
			. '<!-- wp:paragraph {"style":{"typography":{"fontWeight":"800","lineHeight":"1.6"}},"fontSize":"x-small"} -->' . "\n" . '<p class="has-x-small-font-size" style="font-weight:800;line-height:1.6">' . pumppress_sites_text( (string) ( $index + 1 ) ) . "</p>\n<!-- /wp:paragraph -->"
			. "</div>\n<!-- /wp:group -->";

		$out[] = '<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|accent","style":"dashed","width":"3px"}},"spacing":{"padding":{"top":"var:preset|spacing|30"},"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"left"}} -->' . "\n"
			. '<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--accent);border-top-style:dashed;border-top-width:3px;padding-top:var(--wp--preset--spacing--30)">'
			. pumppress_sites_join(
				array(
					$number,
					pumppress_sites_heading( $step[0], 3 ),
					pumppress_sites_paragraph( pumppress_sites_text( $step[1] ) ),
				)
			)
			. "</div>\n<!-- /wp:group -->";
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 4, '14rem', '50', 'var:preset|spacing|40' );
}

/**
 * The menu.
 *
 * @return array<int, array{group: string, note: string, items: array<int, array{0: string, 1: string, 2: string, 3: string[]}>}>
 */
function pumppress_sites_harbour_menu() {
	$landed  = __( 'Landed today', 'pumpmedya-sites' );
	$board   = __( 'Catch board', 'pumpmedya-sites' );
	$veggie  = __( 'Vegetarian', 'pumpmedya-sites' );

	return array(
		array(
			'group' => __( 'From the fryer', 'pumpmedya-sites' ),
			'note'  => __( 'Fried in beef dripping. Ask for vegetable oil and we will cook it in a separate fryer.', 'pumpmedya-sites' ),
			'items' => array(
				array( __( 'Cod and chips', 'pumpmedya-sites' ), __( '£16.50', 'pumpmedya-sites' ), __( 'Whole fillet in our own batter, chips, mushy peas or curry sauce.', 'pumpmedya-sites' ), array( $landed ) ),
				array( __( 'Haddock and chips', 'pumpmedya-sites' ), __( '£15.90', 'pumpmedya-sites' ), __( 'The lighter one. Regulars order it small, then finish the large.', 'pumpmedya-sites' ), array( $landed ) ),
				array( __( 'Small cod and chips', 'pumpmedya-sites' ), __( '£12.50', 'pumpmedya-sites' ), __( 'Half fillet, same batter, plenty on the plate.', 'pumpmedya-sites' ), array() ),
				array( __( 'Scampi, whole tail', 'pumpmedya-sites' ), __( '£15.00', 'pumpmedya-sites' ), __( 'Langoustine tails, breaded here, tartare sauce.', 'pumpmedya-sites' ), array() ),
				array( __( 'Chips and gravy', 'pumpmedya-sites' ), __( '£4.60', 'pumpmedya-sites' ), __( 'Chip shop gravy, not the posh sort.', 'pumpmedya-sites' ), array( $veggie ) ),
				array( __( 'Fishcake, Whitby style', 'pumpmedya-sites' ), __( '£3.20', 'pumpmedya-sites' ), __( 'Potato, cod, batter. One is a snack, two is lunch.', 'pumpmedya-sites' ), array() ),
			),
		),
		array(
			'group' => __( 'From the grill and the pots', 'pumpmedya-sites' ),
			'note'  => __( 'What is on the catch board changes with the tide, so this list moves.', 'pumpmedya-sites' ),
			'items' => array(
				array( __( 'Half native lobster', 'pumpmedya-sites' ), __( '£26.00', 'pumpmedya-sites' ), __( 'Grilled with garlic butter, chips and a lemon.', 'pumpmedya-sites' ), array( $board ) ),
				array( __( 'Whole native lobster', 'pumpmedya-sites' ), __( '£44.00', 'pumpmedya-sites' ), __( 'For one hungry person or two polite ones.', 'pumpmedya-sites' ), array( $board ) ),
				array( __( 'Dressed brown crab', 'pumpmedya-sites' ), __( '£14.50', 'pumpmedya-sites' ), __( 'Cold, picked this morning, brown bread and butter.', 'pumpmedya-sites' ), array( __( 'Gluten free option', 'pumpmedya-sites' ) ) ),
				array( __( 'Monkfish on the bone', 'pumpmedya-sites' ), __( '£23.00', 'pumpmedya-sites' ), __( 'Roasted with brown shrimp butter and samphire.', 'pumpmedya-sites' ), array( __( 'Gluten free', 'pumpmedya-sites' ) ) ),
				array( __( 'Grilled turbot for two', 'pumpmedya-sites' ), __( 'Market price', 'pumpmedya-sites' ), __( 'Whole fish, carved at the table, one hour notice please.', 'pumpmedya-sites' ), array() ),
				array( __( 'Fruits de mer, cold', 'pumpmedya-sites' ), __( '£38.00', 'pumpmedya-sites' ), __( 'Lobster, crab, prawns, whelks, mussels. To share.', 'pumpmedya-sites' ), array( __( 'To share', 'pumpmedya-sites' ) ) ),
			),
		),
		array(
			'group' => __( 'To start', 'pumpmedya-sites' ),
			'note'  => '',
			'items' => array(
				array( __( 'Whitby crab on toast', 'pumpmedya-sites' ), __( '£9.50', 'pumpmedya-sites' ), __( 'White meat, brown butter, sourdough from Baxtergate.', 'pumpmedya-sites' ), array() ),
				array( __( 'Mussels, a pint', 'pumpmedya-sites' ), __( '£10.00', 'pumpmedya-sites' ), __( 'Cider, leek and cream, bread for the bottom of the pot.', 'pumpmedya-sites' ), array() ),
				array( __( 'Potted brown shrimp', 'pumpmedya-sites' ), __( '£8.50', 'pumpmedya-sites' ), __( 'Mace butter, toast, lemon.', 'pumpmedya-sites' ), array() ),
				array( __( 'Fish soup', 'pumpmedya-sites' ), __( '£8.00', 'pumpmedya-sites' ), __( 'Whatever did not make the board, rouille and croutons.', 'pumpmedya-sites' ), array() ),
			),
		),
		array(
			'group' => __( 'Puddings and little ones', 'pumpmedya-sites' ),
			'note'  => __( 'Under tens eat for £7.50 with a drink, any day before 18:00.', 'pumpmedya-sites' ),
			'items' => array(
				array( __( 'Sticky toffee pudding', 'pumpmedya-sites' ), __( '£7.50', 'pumpmedya-sites' ), __( 'Botham lemon buns are for the morning, this is for after chips.', 'pumpmedya-sites' ), array( $veggie ) ),
				array( __( 'Rhubarb crumble', 'pumpmedya-sites' ), __( '£7.00', 'pumpmedya-sites' ), __( 'Yorkshire forced rhubarb while it lasts, custard.', 'pumpmedya-sites' ), array( $veggie ) ),
				array( __( 'Ice cream, three scoops', 'pumpmedya-sites' ), __( '£5.50', 'pumpmedya-sites' ), __( 'Vanilla, salted caramel, or the flavour on the board.', 'pumpmedya-sites' ), array( $veggie ) ),
				array( __( 'Little ones fish and chips', 'pumpmedya-sites' ), __( '£7.50', 'pumpmedya-sites' ), __( 'Small fillet, chips, peas and a drink.', 'pumpmedya-sites' ), array( __( 'Under 10s', 'pumpmedya-sites' ) ) ),
			),
		),
	);
}

/**
 * Menu groups: printed menu with a navy rule, two columns of dishes.
 *
 * @param int $count Number of groups from the top.
 * @return string
 */
function pumppress_sites_harbour_menu_groups( $count = 4 ) {
	$out = array();
	foreach ( array_slice( pumppress_sites_harbour_menu(), 0, $count ) as $group ) {
		$items = array();
		foreach ( $group['items'] as $item ) {
			$parts = array(
				'<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->' . "\n"
				. '<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}},"fontFamily":"display"} -->' . "\n" . '<p class="has-display-font-family" style="font-weight:700">' . pumppress_sites_text( $item[0] ) . "</p>\n<!-- /wp:paragraph -->\n\n"
				. '<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}},"textColor":"navy","fontFamily":"display"} -->' . "\n" . '<p class="has-navy-color has-text-color has-display-font-family" style="font-weight:700">' . pumppress_sites_text( $item[1] ) . "</p>\n<!-- /wp:paragraph -->"
				. "</div>\n<!-- /wp:group -->",
				pumppress_sites_paragraph( pumppress_sites_text( $item[2] ) ),
			);
			if ( $item[3] ) {
				$tags = array();
				foreach ( $item[3] as $tag ) {
					$tags[] = pumppress_sites_pill( $tag, 'surface', 'navy' );
				}
				$parts[] = '<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->' . "\n" . '<div class="wp-block-group">' . implode( "\n\n", $tags ) . "</div>\n<!-- /wp:group -->";
			}
			$items[] = '<!-- wp:group {"style":{"border":{"bottom":{"color":"var:preset|color|line","style":"dotted","width":"1px"}},"spacing":{"padding":{"top":"14px","bottom":"14px"},"blockGap":"6px"}},"layout":{"type":"default"}} -->' . "\n"
				. '<div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-style:dotted;border-bottom-width:1px;padding-top:14px;padding-bottom:14px">' . implode( "\n\n", $parts ) . "</div>\n<!-- /wp:group -->";
		}

		$head = '<!-- wp:group {"style":{"border":{"bottom":{"color":"var:preset|color|navy","style":"solid","width":"3px"}},"spacing":{"padding":{"bottom":"10px"}}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--navy);border-bottom-style:solid;border-bottom-width:3px;padding-bottom:10px">'
			. '<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"26px"}},"textColor":"navy"} -->' . "\n" . '<h3 class="wp-block-heading has-navy-color has-text-color" style="font-size:26px">' . pumppress_sites_text( $group['group'] ) . "</h3>\n<!-- /wp:heading -->"
			. "</div>\n<!-- /wp:group -->";

		$out[] = '<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--60)">'
			. pumppress_sites_join(
				array(
					$head,
					$group['note'] ? pumppress_sites_paragraph( pumppress_sites_text( $group['note'] ), 'subtle', 'small' ) : '',
					pumppress_sites_grid( implode( "\n\n", $items ), 2, '20rem', '', 'var:preset|spacing|40' ),
				)
			)
			. "</div>\n<!-- /wp:group -->";
	}

	return implode( "\n\n", $out );
}

/**
 * Short notes with a rope coloured rule on the left.
 *
 * @param array<int, array{0: string, 1: string}> $items Title and text pairs.
 * @return string
 */
function pumppress_sites_harbour_notes( array $items ) {
	$out = array();
	foreach ( $items as $item ) {
		$out[] = '<!-- wp:group {"style":{"border":{"left":{"color":"var:preset|color|accent","style":"solid","width":"3px"}},"spacing":{"padding":{"left":"16px"},"blockGap":"4px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group" style="border-left-color:var(--wp--preset--color--accent);border-left-style:solid;border-left-width:3px;padding-left:16px">'
			. '<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}},"textColor":"navy","fontFamily":"display"} -->' . "\n" . '<p class="has-navy-color has-text-color has-display-font-family" style="font-weight:700">' . pumppress_sites_text( $item[0] ) . "</p>\n<!-- /wp:paragraph -->\n\n"
			. pumppress_sites_paragraph( pumppress_sites_text( $item[1] ) )
			. "</div>\n<!-- /wp:group -->";
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 2, '15rem', '50', 'var:preset|spacing|40' );
}

/**
 * Takeaway hatch card: prices and collection times.
 *
 * @return string
 */
function pumppress_sites_harbour_takeaway_card() {
	$items = array(
		array( __( 'Cod and chips', 'pumpmedya-sites' ), __( '£11.50', 'pumpmedya-sites' ) ),
		array( __( 'Haddock and chips', 'pumpmedya-sites' ), __( '£10.90', 'pumpmedya-sites' ) ),
		array( __( 'Chips, large', 'pumpmedya-sites' ), __( '£4.20', 'pumpmedya-sites' ) ),
		array( __( 'Fishcake', 'pumpmedya-sites' ), __( '£3.20', 'pumpmedya-sites' ) ),
		array( __( 'Mushy peas', 'pumpmedya-sites' ), __( '£2.40', 'pumpmedya-sites' ) ),
		array( __( 'Dressed crab, to take home', 'pumpmedya-sites' ), __( '£12.00', 'pumpmedya-sites' ) ),
	);

	$rows = array();
	foreach ( $items as $item ) {
		$rows[] = '<!-- wp:group {"style":{"border":{"bottom":{"color":"var:preset|color|line","style":"dotted","width":"1px"}},"spacing":{"padding":{"top":"9px","bottom":"9px"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->' . "\n"
			. '<div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-style:dotted;border-bottom-width:1px;padding-top:9px;padding-bottom:9px">'
			. '<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}}} -->' . "\n" . '<p style="font-weight:700">' . pumppress_sites_text( $item[0] ) . "</p>\n<!-- /wp:paragraph -->\n\n"
			. pumppress_sites_paragraph( pumppress_sites_text( $item[1] ), 'subtle', 'small' )
			. "</div>\n<!-- /wp:group -->";
	}

	$list = '<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group">' . implode( "\n\n", $rows ) . "</div>\n<!-- /wp:group -->";

	$times = '<!-- wp:group {"style":{"border":{"radius":"8px"},"spacing":{"padding":{"top":"14px","bottom":"14px","left":"16px","right":"16px"},"blockGap":"4px"}},"backgroundColor":"surface","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group has-surface-background-color has-background" style="border-radius:8px;padding-top:14px;padding-right:16px;padding-bottom:14px;padding-left:16px">'
		. '<!-- wp:paragraph {"style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.1em","fontWeight":"800"}},"textColor":"subtle","fontSize":"x-small"} -->' . "\n" . '<p class="has-subtle-color has-text-color has-x-small-font-size" style="font-weight:800;letter-spacing:0.1em;text-transform:uppercase">' . esc_html__( 'Collection time', 'pumpmedya-sites' ) . "</p>\n<!-- /wp:paragraph -->\n\n"
		. '<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}},"textColor":"navy","fontFamily":"display"} -->' . "\n" . '<p class="has-navy-color has-text-color has-display-font-family" style="font-weight:700">' . esc_html__( '12:15 · 12:45 · 13:15 · 17:30 · 18:00 · 18:30 · 19:00 · 19:30', 'pumpmedya-sites' ) . "</p>\n<!-- /wp:paragraph -->"
		. "</div>\n<!-- /wp:group -->";

	/* translators: %s: phone number. */
	$call = sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_harbour_phone() );

	$inner = pumppress_sites_join(
		array(
			'<!-- wp:group {"style":{"spacing":{"blockGap":"4px"}},"layout":{"type":"default"}} -->' . "\n" . '<div class="wp-block-group">'
				. '<!-- wp:heading {"level":3,"textColor":"navy"} -->' . "\n" . '<h3 class="wp-block-heading has-navy-color has-text-color">' . esc_html__( 'Pre-order for the hatch', 'pumpmedya-sites' ) . "</h3>\n<!-- /wp:heading -->\n\n"
				. pumppress_sites_paragraph( esc_html__( 'Order now, walk past the queue, pay when you collect.', 'pumpmedya-sites' ) )
				. "</div>\n<!-- /wp:group -->",
			$list,
			$times,
			'<!-- wp:buttons -->' . "\n" . '<div class="wp-block-buttons"><!-- wp:button {"style":{"dimensions":{"width":"100%"}}} -->' . "\n"
				. '<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="' . esc_url( pumppress_sites_harbour_phone_href() ) . '">' . pumppress_sites_text( $call ) . "</a></div>\n<!-- /wp:button --></div>\n<!-- /wp:buttons -->",
			pumppress_sites_paragraph( esc_html__( 'No card needed. If you are more than fifteen minutes late we put it back in the warmer and text you.', 'pumpmedya-sites' ), 'subtle', 'x-small' ),
		)
	);

	return '<!-- wp:group {"style":{"border":{"color":"var:preset|color|navy","width":"2px","style":"solid","radius":"12px"},"spacing":{"padding":{"top":"22px","bottom":"22px","left":"22px","right":"22px"},"blockGap":"14px"}},"backgroundColor":"base","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group has-border-color has-base-background-color has-background" style="border-color:var(--wp--preset--color--navy);border-style:solid;border-width:2px;border-radius:12px;padding-top:22px;padding-right:22px;padding-bottom:22px;padding-left:22px">'
		. $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Opening hours for both seasons.
 *
 * @return string
 */
function pumppress_sites_harbour_season_hours() {
	$closed  = __( 'Closed', 'pumpmedya-sites' );
	$seasons = array(
		array(
			'label' => __( 'Easter to October', 'pumpmedya-sites' ),
			'note'  => __( 'Kitchen and takeaway hatch both open. Queues on the pier are quickest before 12:00 and after 19:00.', 'pumpmedya-sites' ),
			'rows'  => array(
				array( __( 'Monday to Thursday', 'pumpmedya-sites' ), __( '11:30 to 20:30', 'pumpmedya-sites' ), __( '11:30 to 21:00', 'pumpmedya-sites' ) ),
				array( __( 'Friday and Saturday', 'pumpmedya-sites' ), __( '11:30 to 21:30', 'pumpmedya-sites' ), __( '11:30 to 22:00', 'pumpmedya-sites' ) ),
				array( __( 'Sunday', 'pumpmedya-sites' ), __( '11:30 to 20:00', 'pumpmedya-sites' ), __( '11:30 to 20:00', 'pumpmedya-sites' ) ),
				array( __( 'Bank holidays', 'pumpmedya-sites' ), __( '11:30 to 21:30', 'pumpmedya-sites' ), __( '11:30 to 22:00', 'pumpmedya-sites' ) ),
			),
		),
		array(
			'label' => __( 'November to Easter', 'pumpmedya-sites' ),
			'note'  => __( 'We close on Mondays and Tuesdays through the winter, and for two weeks in January while the boats are laid up.', 'pumpmedya-sites' ),
			'rows'  => array(
				array( __( 'Monday and Tuesday', 'pumpmedya-sites' ), $closed, $closed ),
				array( __( 'Wednesday and Thursday', 'pumpmedya-sites' ), __( '12:00 to 19:30', 'pumpmedya-sites' ), __( '12:00 to 20:00', 'pumpmedya-sites' ) ),
				array( __( 'Friday and Saturday', 'pumpmedya-sites' ), __( '12:00 to 20:30', 'pumpmedya-sites' ), __( '12:00 to 21:00', 'pumpmedya-sites' ) ),
				array( __( 'Sunday', 'pumpmedya-sites' ), __( '12:00 to 18:00', 'pumpmedya-sites' ), __( '12:00 to 18:00', 'pumpmedya-sites' ) ),
			),
		),
	);

	$out = array();
	foreach ( $seasons as $index => $season ) {
		$body = '';
		foreach ( $season['rows'] as $row ) {
			$body .= '<tr><td>' . pumppress_sites_text( $row[0] ) . '</td><td>' . pumppress_sites_text( $row[1] ) . '</td><td>' . pumppress_sites_text( $row[2] ) . '</td></tr>';
		}

		$radius       = 0 === $index ? '"border":{"radius":{"topLeft":"12px","topRight":"12px"}},' : '';
		$radius_style = 0 === $index ? 'border-top-left-radius:12px;border-top-right-radius:12px;' : '';
		$out[]        = '<!-- wp:paragraph {"style":{' . $radius . '"spacing":{"padding":{"top":"14px","bottom":"11px","left":"18px","right":"18px"}},"typography":{"fontWeight":"800"}},"backgroundColor":"surface","textColor":"navy","fontSize":"small"} -->' . "\n"
			. '<p class="has-navy-color has-surface-background-color has-text-color has-background has-small-font-size" style="' . $radius_style . 'padding-top:14px;padding-right:18px;padding-bottom:11px;padding-left:18px;font-weight:800">' . pumppress_sites_text( $season['label'] ) . "</p>\n<!-- /wp:paragraph -->\n\n"
			. "<!-- wp:table -->\n" . '<figure class="wp-block-table"><table class="has-fixed-layout"><thead><tr><th>' . esc_html__( 'Day', 'pumpmedya-sites' ) . '</th><th>' . esc_html__( 'Dining room', 'pumpmedya-sites' ) . '</th><th>' . esc_html__( 'Takeaway hatch', 'pumpmedya-sites' ) . '</th></tr></thead><tbody>' . $body . "</tbody></table></figure>\n<!-- /wp:table -->\n\n"
			. '<!-- wp:paragraph {"style":{"spacing":{"padding":{"top":"14px","bottom":"14px","left":"18px","right":"18px"}}},"backgroundColor":"surface","textColor":"muted","fontSize":"small"} -->' . "\n"
			. '<p class="has-muted-color has-surface-background-color has-text-color has-background has-small-font-size" style="padding-top:14px;padding-right:18px;padding-bottom:14px;padding-left:18px">' . pumppress_sites_text( $season['note'] ) . "</p>\n<!-- /wp:paragraph -->";
	}

	return '<!-- wp:group {"style":{"border":{"color":"var:preset|color|line","width":"1px","style":"solid","radius":"12px"},"spacing":{"blockGap":"0"}},"backgroundColor":"base","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group has-border-color has-base-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:solid;border-width:1px;border-radius:12px">'
		. implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * Awards row.
 *
 * @return string
 */
function pumppress_sites_harbour_awards() {
	$awards = array(
		__( 'Food hygiene rating 5', 'pumpmedya-sites' ),
		__( 'MSC chain of custody', 'pumpmedya-sites' ),
		__( 'Fish and chip quality accredited', 'pumpmedya-sites' ),
		__( 'Whitby lobster hatchery supporter', 'pumpmedya-sites' ),
	);

	$out = array();
	foreach ( $awards as $award ) {
		$out[] = '<!-- wp:group {"style":{"border":{"color":"var:preset|color|navy","width":"1px","style":"solid","radius":"999px"},"spacing":{"padding":{"top":"6px","bottom":"6px","left":"14px","right":"14px"}}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group has-border-color" style="border-color:var(--wp--preset--color--navy);border-style:solid;border-width:1px;border-radius:999px;padding-top:6px;padding-right:14px;padding-bottom:6px;padding-left:14px">'
			. '<!-- wp:paragraph {"style":{"typography":{"fontWeight":"800"}},"textColor":"navy","fontSize":"x-small"} -->' . "\n" . '<p class="has-navy-color has-text-color has-x-small-font-size" style="font-weight:800">' . pumppress_sites_text( $award ) . "</p>\n<!-- /wp:paragraph -->"
			. "</div>\n<!-- /wp:group -->";
	}

	return '<!-- wp:group {"style":{"spacing":{"blockGap":"10px","margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"flex","flexWrap":"wrap"}} -->' . "\n"
		. '<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--50)">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * Photos of the place.
 *
 * @return array<int, array{0: string, 1: string, 2: string}> Title, tag, image file.
 */
function pumppress_sites_harbour_gallery() {
	return array(
		array( __( 'The front room, looking at the harbour', 'pumpmedya-sites' ), __( 'Dining room', 'pumpmedya-sites' ), 'dining-room.svg' ),
		array( __( 'Batter going into the pan', 'pumpmedya-sites' ), __( 'Kitchen', 'pumpmedya-sites' ), 'kitchen.svg' ),
		array( __( 'Half lobster, garlic butter, chips', 'pumpmedya-sites' ), __( 'The grill', 'pumpmedya-sites' ), 'grill-plate.svg' ),
		array( __( 'The takeaway hatch on Pier Road', 'pumpmedya-sites' ), __( 'Takeaway', 'pumpmedya-sites' ), 'hatch.svg' ),
		array( __( 'Tables laid for a Saturday service', 'pumpmedya-sites' ), __( 'Dining room', 'pumpmedya-sites' ), 'tables.svg' ),
		array( __( 'Dressed crab and brown bread', 'pumpmedya-sites' ), __( 'Cold table', 'pumpmedya-sites' ), 'crab.svg' ),
		array( __( 'Coffee and a pudding after chips', 'pumpmedya-sites' ), __( 'Puddings', 'pumpmedya-sites' ), 'pudding.svg' ),
		array( __( 'The terrace, three tables and a view', 'pumpmedya-sites' ), __( 'Outside', 'pumpmedya-sites' ), 'terrace.svg' ),
		array( __( 'Sunday full house', 'pumpmedya-sites' ), __( 'Dining room', 'pumpmedya-sites' ), 'full-house.svg' ),
	);
}

/**
 * Postcard style photo cards.
 *
 * @param int $count Number of photos from the top.
 * @return string
 */
function pumppress_sites_harbour_place_cards( $count = 9 ) {
	$out = array();
	foreach ( array_slice( pumppress_sites_harbour_gallery(), 0, $count ) as $photo ) {
		$caption = '<!-- wp:group {"style":{"spacing":{"padding":{"top":"12px","bottom":"6px","left":"6px","right":"6px"},"blockGap":"12px"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->' . "\n"
			. '<div class="wp-block-group" style="padding-top:12px;padding-right:6px;padding-bottom:6px;padding-left:6px">'
			. '<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","lineHeight":"1.35"}},"fontSize":"small","fontFamily":"display"} -->' . "\n" . '<p class="has-display-font-family has-small-font-size" style="font-weight:700;line-height:1.35">' . pumppress_sites_text( $photo[0] ) . "</p>\n<!-- /wp:paragraph -->\n\n"
			. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px","textTransform":"uppercase","letterSpacing":"0.1em","fontWeight":"800"}},"textColor":"subtle"} -->' . "\n" . '<p class="has-subtle-color has-text-color" style="font-size:12px;font-weight:800;letter-spacing:0.1em;text-transform:uppercase">' . pumppress_sites_text( $photo[1] ) . "</p>\n<!-- /wp:paragraph -->"
			. "</div>\n<!-- /wp:group -->";

		$out[] = '<!-- wp:group {"style":{"border":{"color":"var:preset|color|line","width":"1px","style":"solid","radius":"12px"},"spacing":{"padding":{"top":"10px","bottom":"10px","left":"10px","right":"10px"},"blockGap":"0"}},"backgroundColor":"base","layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group has-border-color has-base-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:solid;border-width:1px;border-radius:12px;padding-top:10px;padding-right:10px;padding-bottom:10px;padding-left:10px">'
			. pumppress_sites_harbour_image( $photo[2], $photo[0], '4/3', '6px' ) . "\n\n" . $caption
			. "</div>\n<!-- /wp:group -->";
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '16rem', '50', '18px' );
}

