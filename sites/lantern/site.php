<?php
/**
 * Lantern: translatable texts of the starter site.
 *
 * site.json holds the structure; this file returns the texts shown on the
 * import screen, the imported page titles and the pattern titles.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'        => __( 'Lantern', 'pumpmedya-sites' ),
	'sector'      => __( 'Inn and hotel', 'pumpmedya-sites' ),
	'description' => __( 'A nine-room coaching inn with a restaurant in the Lake District: rooms with rates, tonight\'s set menu, walks from the door, guest reviews and an enquiry page.', 'pumpmedya-sites' ),
	'pages'       => array(
		'home'      => __( 'Home', 'pumpmedya-sites' ),
		'the-house' => __( 'The house', 'pumpmedya-sites' ),
		'rooms'     => __( 'Rooms', 'pumpmedya-sites' ),
		'gallery'   => __( 'Gallery', 'pumpmedya-sites' ),
		'book'      => __( 'Book', 'pumpmedya-sites' ),
	),
	'patterns'    => array(
		'home'      => array(
			'title'       => __( 'Lantern home', 'pumpmedya-sites' ),
			'description' => __( 'Front page of a country inn with rooms: full-bleed hero, room rates, three rooms, tonight\'s menu, walks from the door, guest reviews and a closing band.', 'pumpmedya-sites' ),
		),
		'the-house' => array(
			'title'       => __( 'Lantern the house', 'pumpmedya-sites' ),
			'description' => __( 'About page of a country inn: the building, the hosts and the valley with a row of facts.', 'pumpmedya-sites' ),
		),
		'rooms'     => array(
			'title'       => __( 'Lantern rooms', 'pumpmedya-sites' ),
			'description' => __( 'Rooms page of a country inn: room rates, all nine rooms, two packages and the small print.', 'pumpmedya-sites' ),
		),
		'gallery'   => array(
			'title'       => __( 'Lantern gallery', 'pumpmedya-sites' ),
			'description' => __( 'Gallery page of a country inn: picture cards of the rooms, the food and the views.', 'pumpmedya-sites' ),
		),
		'book'      => array(
			'title'       => __( 'Lantern book', 'pumpmedya-sites' ),
			'description' => __( 'Booking page of a country inn: an enquiry card with call and email buttons, the address, directions, travel without a car, parking and a map placeholder.', 'pumpmedya-sites' ),
		),
		'header'    => array( 'title' => __( 'Lantern header', 'pumpmedya-sites' ) ),
		'footer'    => array( 'title' => __( 'Lantern footer', 'pumpmedya-sites' ) ),
	),
);
