<?php
/**
 * Title: Lantern the house
 * Description: About page of a country inn: the building, the hosts and the valley with a row of facts.
 * Categories: pumpmedya-sites
 * Keywords: inn, hotel, about, history, hosts
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_lantern_blocks = array(
	pumppress_sites_lantern_page_header(
		'inn.svg',
		__( 'The front of the inn at dusk', 'pumpmedya-sites' ),
		__( 'The house', 'pumpmedya-sites' ),
		__( 'A coaching inn since 1847. A lantern in the window since the first night.', 'pumpmedya-sites' ),
		__( 'The Lantern took its name from the lamp kept lit for the Keswick coach. The coach stopped in 1901. The lamp did not.', 'pumpmedya-sites' )
	),

	// The building.
	pumppress_sites_lantern_section(
		pumppress_sites_lantern_split(
			'inn.svg',
			__( 'Slate walls and the old carriage arch', 'pumpmedya-sites' ),
			pumppress_sites_join(
				array(
					pumppress_sites_lantern_intro(
						__( 'The building', 'pumpmedya-sites' ),
						pumppress_sites_text( __( 'Slate, oak and a very old floor.', 'pumpmedya-sites' ) ),
						__( 'Three storeys of Lakeland slate around a courtyard where the horses once stood. We restored it over two winters: the beams stayed, the plumbing did not. Nine rooms, a sitting room with a wood burner, a bar with one long table, and a restaurant of twenty-four covers.', 'pumpmedya-sites' )
					),
					pumppress_sites_lead( __( 'There is a drying room, a boot store, a bike lock-up and a cupboard of maps that guests keep adding to.', 'pumpmedya-sites' ) ),
				)
			)
		),
		false,
		false,
		false
	),

	// The hosts.
	pumppress_sites_lantern_section(
		pumppress_sites_lantern_split(
			'hosts.svg',
			__( 'The hosts in the kitchen', 'pumpmedya-sites' ),
			pumppress_sites_join(
				array(
					pumppress_sites_lantern_intro(
						__( 'The hosts', 'pumpmedya-sites' ),
						pumppress_sites_text( __( 'Eleanor and Sam.', 'pumpmedya-sites' ) ),
						__( 'Eleanor cooked in Edinburgh for twelve years and came home to the valley. Sam grew up two farms along and knows which paths flood. Between them they run the house with a team of nine, most of whom walk to work.', 'pumpmedya-sites' )
					),
					pumppress_sites_lead( __( 'They live in the cottage across the courtyard, which means somebody is always in.', 'pumpmedya-sites' ) ),
				)
			),
			true
		),
		false,
		true,
		false
	),

	// The valley.
	pumppress_sites_lantern_section(
		pumppress_sites_lantern_split(
			'rydal-water.svg',
			__( 'Rydal Water in the evening', 'pumpmedya-sites' ),
			pumppress_sites_join(
				array(
					pumppress_sites_lantern_intro(
						__( 'The valley', 'pumpmedya-sites' ),
						pumppress_sites_text( __( 'Between two lakes and under three fells.', 'pumpmedya-sites' ) ),
						__( 'Grasmere village is a ten-minute walk one way, Rydal Water the other. Ambleside is fifteen minutes by the 555 bus, which stops at the end of the lane. Ullswater, Keswick and Coniston are all within forty minutes when you do want the car.', 'pumpmedya-sites' ),
						true
					),
					pumppress_sites_lantern_facts(
						array(
							array( '10', __( 'minutes to the lake', 'pumpmedya-sites' ) ),
							array( '3', __( 'fells from the gate', 'pumpmedya-sites' ) ),
							array( '555', __( 'bus at the lane end', 'pumpmedya-sites' ) ),
							array( '24', __( 'covers at dinner', 'pumpmedya-sites' ) ),
						),
						true
					),
				)
			)
		),
		true,
		false,
		false
	),

	pumppress_sites_lantern_band(
		__( 'Come and see it.', 'pumpmedya-sites' ),
		__( 'Rooms from £145 with breakfast. Dogs from nothing at all.', 'pumpmedya-sites' ),
		__( 'See the rooms', 'pumpmedya-sites' ),
		pumppress_sites_lantern_url( 'rooms' )
	),
);

echo pumppress_sites_join( $pumppress_sites_lantern_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts in includes/sections.php.
