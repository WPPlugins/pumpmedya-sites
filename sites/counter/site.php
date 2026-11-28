<?php
/**
 * Marmara Bakery: translatable texts of the starter site.
 *
 * site.json holds the structure; this file returns the texts shown on the
 * import screen, the imported page titles and the pattern titles.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'        => __( 'Marmara Bakery', 'pumpmedya-sites' ),
	'sector'      => __( 'Bakery and cafe', 'pumpmedya-sites' ),
	'description' => __( 'A Turkish bakery and kitchen: a board of today\'s specials, a menu with prices and pictures, a gallery from the ovens, opening hours and a WhatsApp pre-order button.', 'pumpmedya-sites' ),
	'pages'       => array(
		'home'      => __( 'Home', 'pumpmedya-sites' ),
		'our-story' => __( 'Our story', 'pumpmedya-sites' ),
		'menu'      => __( 'Menu', 'pumpmedya-sites' ),
		'gallery'   => __( 'Gallery', 'pumpmedya-sites' ),
		'find-us'   => __( 'Find us', 'pumpmedya-sites' ),
	),
	'patterns'    => array(
		'home'      => array(
			'title'       => __( 'Marmara Bakery home', 'pumpmedya-sites' ),
			'description' => __( 'Front page of a bakery and kitchen: hero with the arch photo, today\'s board, pre-order, menu groups, the story, reviews, a gallery strip and an opening band.', 'pumpmedya-sites' ),
		),
		'our-story' => array(
			'title'       => __( 'Marmara Bakery our story', 'pumpmedya-sites' ),
			'description' => __( 'About page of a bakery: the story, how the bread is baked, a gallery and a closing band.', 'pumpmedya-sites' ),
		),
		'menu'      => array(
			'title'       => __( 'Marmara Bakery menu', 'pumpmedya-sites' ),
			'description' => __( 'Menu page of a bakery and kitchen: every group with a picture, price and description, then a pre-order band.', 'pumpmedya-sites' ),
		),
		'gallery'   => array(
			'title'       => __( 'Marmara Bakery gallery', 'pumpmedya-sites' ),
			'description' => __( 'Gallery page of a bakery: a masonry wall of pictures from the ovens and the counter.', 'pumpmedya-sites' ),
		),
		'find-us'   => array(
			'title'       => __( 'Marmara Bakery find us', 'pumpmedya-sites' ),
			'description' => __( 'Contact page of a bakery: opening hours, address, phone, WhatsApp and email, and a map placeholder.', 'pumpmedya-sites' ),
		),
		'header'    => array( 'title' => __( 'Marmara Bakery header', 'pumpmedya-sites' ) ),
		'footer'    => array( 'title' => __( 'Marmara Bakery footer', 'pumpmedya-sites' ) ),
	),
);
