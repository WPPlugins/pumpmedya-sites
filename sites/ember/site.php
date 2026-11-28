<?php
/**
 * The Copper Kettle (Ember): translatable texts of the starter site.
 *
 * site.json holds the structure; this file returns the texts shown on the
 * import screen, the imported page titles and the pattern titles.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'        => __( 'The Copper Kettle', 'pumpmedya-sites' ),
	'sector'      => __( 'Restaurant', 'pumpmedya-sites' ),
	'description' => __( 'A pub and charcoal grill: a chalkboard of evening specials, a printed price-list menu, Sunday roast sittings, a month of events, four rooms and a call bar on mobile.', 'pumpmedya-sites' ),
	'pages'       => array(
		'home'      => __( 'Home', 'pumpmedya-sites' ),
		'our-story' => __( 'Our story', 'pumpmedya-sites' ),
		'menu'      => __( 'Menu', 'pumpmedya-sites' ),
		'the-pub'   => __( 'The pub', 'pumpmedya-sites' ),
		'find-us'   => __( 'Find us', 'pumpmedya-sites' ),
	),
	'patterns'    => array(
		'home'      => array(
			'title'       => __( 'Ember home', 'pumpmedya-sites' ),
			'description' => __( 'Front page of a pub and grill: hero, the weekly chalkboard, the grill, the charcoal menu, Sunday roast sittings, events, reviews and three things that have not changed.', 'pumpmedya-sites' ),
		),
		'our-story' => array(
			'title'       => __( 'Ember our story', 'pumpmedya-sites' ),
			'description' => __( 'About page of a pub and grill: the story of the room, how the kitchen cooks, the people behind the bar and the pass.', 'pumpmedya-sites' ),
		),
		'menu'      => array(
			'title'       => __( 'Ember menu', 'pumpmedya-sites' ),
			'description' => __( 'Menu page of a pub and grill: the standing menu as price lists with diet tags, the Sunday carvery board and the drinks.', 'pumpmedya-sites' ),
		),
		'the-pub'   => array(
			'title'       => __( 'Ember the pub', 'pumpmedya-sites' ),
			'description' => __( 'Gallery page of a pub and grill: the four rooms, nine photograph cards and the busiest nights.', 'pumpmedya-sites' ),
		),
		'find-us'   => array(
			'title'       => __( 'Ember find us', 'pumpmedya-sites' ),
			'description' => __( 'Contact page of a pub and grill: booking, contact details, opening hours, a map placeholder and the questions people ring about.', 'pumpmedya-sites' ),
		),
		'header'    => array( 'title' => __( 'Ember header', 'pumpmedya-sites' ) ),
		'footer'    => array( 'title' => __( 'Ember footer', 'pumpmedya-sites' ) ),
	),
);
