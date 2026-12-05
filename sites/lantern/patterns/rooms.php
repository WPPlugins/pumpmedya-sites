<?php
/**
 * Title: Lantern rooms
 * Description: Rooms page of a country inn: room rates, all nine rooms, two packages and the small print.
 * Categories: pumpmedya-sites
 * Keywords: inn, hotel, rooms, rates, packages
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_lantern_packages = array(
	array( __( 'Two nights, dinner both evenings', 'pumpmedya-sites' ), __( 'from £395 for two', 'pumpmedya-sites' ), __( 'Any classic double, the set menu on both nights, breakfast, and a packed lunch for a day on the fells. Sunday to Thursday arrivals.', 'pumpmedya-sites' ) ),
	array( __( 'The dog friendly stay', 'pumpmedya-sites' ), __( 'from £180 a night', 'pumpmedya-sites' ), __( 'Nab Scar or Rydal Water with their own doors to the garden. Bed, bowls and a towel for muddy paws included, a sausage at breakfast optional. Dogs welcome in the bar.', 'pumpmedya-sites' ) ),
);

$pumppress_sites_lantern_package_cards = array();
foreach ( $pumppress_sites_lantern_packages as $pumppress_sites_lantern_package ) {
	$pumppress_sites_lantern_package_cards[] = '<!-- wp:group {"style":{"border":{"radius":"10px"},"spacing":{"padding":{"top":"32px","bottom":"32px","left":"32px","right":"32px"},"blockGap":"10px"}},"backgroundColor":"lake-deep","textColor":"contrast","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group has-contrast-color has-lake-deep-background-color has-text-color has-background" style="border-radius:10px;padding-top:32px;padding-right:32px;padding-bottom:32px;padding-left:32px">'
		. pumppress_sites_join(
			array(
				pumppress_sites_lantern_heading( pumppress_sites_text( $pumppress_sites_lantern_package[0] ), 3 ),
				pumppress_sites_lantern_p(
					pumppress_sites_text( $pumppress_sites_lantern_package[1] ),
					array(
						'color' => 'accent-light',
						'font'  => 'display',
						'px'    => '22px',
					)
				),
				pumppress_sites_paragraph( pumppress_sites_text( $pumppress_sites_lantern_package[2] ), 'on-lake', 'small' ),
				pumppress_sites_buttons( array( pumppress_sites_lantern_button( __( 'Enquire', 'pumpmedya-sites' ), pumppress_sites_lantern_url( 'book' ), 'ghost' ) ), '20' ),
			)
		)
		. "</div>\n<!-- /wp:group -->";
}

$pumppress_sites_lantern_blocks = array(
	pumppress_sites_lantern_page_header(
		'room-fairfield.svg',
		__( 'Copper bath at the window', 'pumpmedya-sites' ),
		__( 'Rooms', 'pumpmedya-sites' ),
		__( 'Nine rooms. No two the same.', 'pumpmedya-sites' ),
		__( 'All rates are for the room with breakfast, for two guests unless a room sleeps more. Check in from 15:00, check out by 10:30.', 'pumpmedya-sites' )
	),

	// Rates and all nine rooms.
	pumppress_sites_lantern_section(
		pumppress_sites_join(
			array(
				pumppress_sites_lantern_rates(),
				pumppress_sites_lantern_room_cards(),
			)
		)
	),

	// Packages.
	pumppress_sites_lantern_section(
		pumppress_sites_join(
			array(
				pumppress_sites_lantern_eyebrow( __( 'Packages', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'Two ways to make it easy.', 'pumpmedya-sites' ) ),
				pumppress_sites_grid( implode( "\n\n", $pumppress_sites_lantern_package_cards ), 2, '20rem', '50', '20px' ),
			)
		),
		false,
		true
	),

	// Good to know.
	pumppress_sites_lantern_section(
		pumppress_sites_join(
			array(
				pumppress_sites_lantern_eyebrow( __( 'Good to know', 'pumpmedya-sites' ), 'accent-deep' ),
				pumppress_sites_heading( __( 'The small print, without the small print.', 'pumpmedya-sites' ) ),
				pumppress_sites_lantern_facts(
					array(
						array( '7:30', __( 'breakfast starts, until 10:00', 'pumpmedya-sites' ) ),
						array( '2', __( 'dog friendly rooms, £15 a night', 'pumpmedya-sites' ) ),
						array( '48h', __( 'free cancellation before arrival', 'pumpmedya-sites' ) ),
						array( '12+', __( 'children welcome in the family room', 'pumpmedya-sites' ) ),
					),
					true
				),
			)
		),
		true
	),
);

echo pumppress_sites_join( $pumppress_sites_lantern_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts in includes/sections.php.
