<?php
/**
 * Ridgeway Homes: translatable texts of the starter site.
 *
 * site.json holds the structure; this file returns the texts shown on the
 * import screen, the imported page titles and the pattern titles.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'        => __( 'Ridgeway Homes', 'pumpmedya-sites' ),
	'sector'      => __( 'House builder', 'pumpmedya-sites' ),
	'description' => __( 'A family house builder with one development on sale: a plot availability table under the hero, house types with room sizes, a specification sheet, travel times, ways to buy and a six step journey from first visit to keys.', 'pumpmedya-sites' ),
	'pages'       => array(
		'home'      => __( 'Home', 'pumpmedya-sites' ),
		'about'     => __( 'About', 'pumpmedya-sites' ),
		'buying'    => __( 'Buying', 'pumpmedya-sites' ),
		'the-homes' => __( 'The homes', 'pumpmedya-sites' ),
		'contact'   => __( 'Contact', 'pumpmedya-sites' ),
	),
	'patterns'    => array(
		'home'      => array(
			'title'       => __( 'Ridgeway Homes home', 'pumpmedya-sites' ),
			'description' => __( 'Front page of a house builder: hero with the development facts, plot availability, house types, specification, location and travel times, ways to move, the journey to keys, past developments and reviews.', 'pumpmedya-sites' ),
		),
		'about'     => array(
			'title'       => __( 'Ridgeway Homes about', 'pumpmedya-sites' ),
			'description' => __( 'About page of a house builder: who we are, the numbers, how we work, the people, the history and recent schemes.', 'pumpmedya-sites' ),
		),
		'buying'    => array(
			'title'       => __( 'Ridgeway Homes buying', 'pumpmedya-sites' ),
			'description' => __( 'Buying page of a house builder: every cost, help with the move, the journey to keys, the full specification and questions.', 'pumpmedya-sites' ),
		),
		'the-homes' => array(
			'title'       => __( 'Ridgeway Homes the homes', 'pumpmedya-sites' ),
			'description' => __( 'House types page of a house builder: six types with room sizes and prices, plot availability and a picture grid of the site.', 'pumpmedya-sites' ),
		),
		'contact'   => array(
			'title'       => __( 'Ridgeway Homes contact', 'pumpmedya-sites' ),
			'description' => __( 'Contact page of a house builder: register interest, sales suite details, a map placeholder and questions.', 'pumpmedya-sites' ),
		),
		'header'    => array( 'title' => __( 'Ridgeway Homes header', 'pumpmedya-sites' ) ),
		'footer'    => array( 'title' => __( 'Ridgeway Homes footer', 'pumpmedya-sites' ) ),
	),
);
