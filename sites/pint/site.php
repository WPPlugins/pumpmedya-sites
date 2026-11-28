<?php
/**
 * Pint: translatable texts of the starter site.
 *
 * site.json holds the structure; this file returns the texts shown on the
 * import screen, the imported page titles and the pattern titles.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'        => __( 'Pint', 'pumpmedya-sites' ),
	'sector'      => __( 'Brewery and taproom', 'pumpmedya-sites' ),
	'description' => __( 'A craft brewery and taproom with a shop: six core beers on can-label cards, ready-made and mixed cases with a subscription, the brew steps, tours and events, opening hours, stockists and the people behind the beer.', 'pumpmedya-sites' ),
	'pages'       => array(
		'home'    => __( 'Home', 'pumpmedya-sites' ),
		'about'   => __( 'About', 'pumpmedya-sites' ),
		'shop'    => __( 'Shop', 'pumpmedya-sites' ),
		'taproom' => __( 'Taproom', 'pumpmedya-sites' ),
		'contact' => __( 'Contact', 'pumpmedya-sites' ),
	),
	'patterns'    => array(
		'home'    => array(
			'title'       => __( 'Pint home', 'pumpmedya-sites' ),
			'description' => __( 'Front page of a craft brewery: a can-label hero, the six core beers, how it is made, cases and a subscription, the taproom hours and events, stockists, reviews and a closing band.', 'pumpmedya-sites' ),
		),
		'about'   => array(
			'title'       => __( 'Pint about', 'pumpmedya-sites' ),
			'description' => __( 'About page of a craft brewery: the story, the kit, the four brew steps, the team and the questions people email about.', 'pumpmedya-sites' ),
		),
		'shop'    => array(
			'title'       => __( 'Pint shop', 'pumpmedya-sites' ),
			'description' => __( 'Shop page of a craft brewery: ready-made cases, a mixed case and subscription, the six beers in full with a comparison table, limited releases, delivery and stockists.', 'pumpmedya-sites' ),
		),
		'taproom' => array(
			'title'       => __( 'Pint taproom', 'pumpmedya-sites' ),
			'description' => __( 'Taproom page of a craft brewery: opening hours, the events diary, three tours with what they include, how to book a place and picture cards of the taproom.', 'pumpmedya-sites' ),
		),
		'contact' => array(
			'title'       => __( 'Pint contact', 'pumpmedya-sites' ),
			'description' => __( 'Contact page of a craft brewery: a message card with call and email buttons, contact details, a map placeholder, taproom hours and the stockists.', 'pumpmedya-sites' ),
		),
		'header'  => array( 'title' => __( 'Pint header', 'pumpmedya-sites' ) ),
		'footer'  => array( 'title' => __( 'Pint footer', 'pumpmedya-sites' ) ),
	),
);
