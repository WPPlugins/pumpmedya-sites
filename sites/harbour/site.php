<?php
/**
 * Harbour: translatable texts of the starter site.
 *
 * site.json holds the structure; this file returns the texts shown on the
 * import screen, the imported page titles and the pattern titles.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'        => __( 'Harbour', 'pumpmedya-sites' ),
	'sector'      => __( 'Restaurant', 'pumpmedya-sites' ),
	'description' => __( 'A seafood restaurant and chip shop on the quay: a catch board with the boat next to every fish, a printed menu, seasonal opening hours and a takeaway hatch.', 'pumpmedya-sites' ),
	'pages'       => array(
		'home'      => __( 'Home', 'pumpmedya-sites' ),
		'about'     => __( 'About', 'pumpmedya-sites' ),
		'menu'      => __( 'Menu', 'pumpmedya-sites' ),
		'the-place' => __( 'The place', 'pumpmedya-sites' ),
		'find-us'   => __( 'Find us', 'pumpmedya-sites' ),
	),
	'patterns'    => array(
		'home'      => array(
			'title'       => __( 'Harbour home', 'pumpmedya-sites' ),
			'description' => __( 'Front page of a quayside seafood restaurant: hero with the catch board, picture strip, quay to plate steps, menu, takeaway, reviews, opening hours and the place.', 'pumpmedya-sites' ),
		),
		'about'     => array(
			'title'       => __( 'Harbour about', 'pumpmedya-sites' ),
			'description' => __( 'About page of a quayside seafood restaurant: the story, quay to plate steps, the team and how the fish is caught.', 'pumpmedya-sites' ),
		),
		'menu'      => array(
			'title'       => __( 'Harbour menu', 'pumpmedya-sites' ),
			'description' => __( 'Menu page of a quayside seafood restaurant: the full catch board, the printed menu, the takeaway hatch and drinks.', 'pumpmedya-sites' ),
		),
		'the-place' => array(
			'title'       => __( 'Harbour the place', 'pumpmedya-sites' ),
			'description' => __( 'Gallery page of a quayside seafood restaurant: picture cards of the rooms, the kitchen and the terrace, then the rooms and how to book them.', 'pumpmedya-sites' ),
		),
		'find-us'   => array(
			'title'       => __( 'Harbour find us', 'pumpmedya-sites' ),
			'description' => __( 'Contact page of a quayside seafood restaurant: booking, contact details, a map placeholder, seasonal opening hours, getting there and questions.', 'pumpmedya-sites' ),
		),
		'header'    => array( 'title' => __( 'Harbour header', 'pumpmedya-sites' ) ),
		'footer'    => array( 'title' => __( 'Harbour footer', 'pumpmedya-sites' ) ),
	),
);
