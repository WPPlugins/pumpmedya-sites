<?php
/**
 * Harvest: translatable texts of the starter site.
 *
 * site.json holds the structure; this file returns the texts shown on the
 * import screen, the imported page titles and the pattern titles.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'        => __( 'Harvest', 'pumpmedya-sites' ),
	'sector'      => __( 'Farm shop', 'pumpmedya-sites' ),
	'description' => __( 'A farm shop and organic veg box delivery: this week\'s box contents with prices, an in-season chart by month, a shop and cafe, wholesale for kitchens and a Tuesday delivery round.', 'pumpmedya-sites' ),
	'pages'       => array(
		'home'                 => __( 'Home', 'pumpmedya-sites' ),
		'the-farm'             => __( 'The farm', 'pumpmedya-sites' ),
		'boxes-and-shop'       => __( 'Boxes and shop', 'pumpmedya-sites' ),
		'gallery'              => __( 'Gallery', 'pumpmedya-sites' ),
		'delivery-and-contact' => __( 'Delivery and contact', 'pumpmedya-sites' ),
	),
	'patterns'    => array(
		'home'                 => array(
			'title'       => __( 'Harvest home', 'pumpmedya-sites' ),
			'description' => __( 'Front page of a farm shop and veg box delivery: hero with this week\'s box, in-season chart, how it works, farm shop hours, reviews, a picture row and an order band.', 'pumpmedya-sites' ),
		),
		'the-farm'             => array(
			'title'       => __( 'Harvest the farm', 'pumpmedya-sites' ),
			'description' => __( 'About page of a farm shop: the story, the soil and organic certification, the family and a picture row.', 'pumpmedya-sites' ),
		),
		'boxes-and-shop'       => array(
			'title'       => __( 'Harvest boxes and shop', 'pumpmedya-sites' ),
			'description' => __( 'Services page of a farm shop: veg box sizes with contents and prices, subscription options, the shop, the cafe and wholesale for kitchens.', 'pumpmedya-sites' ),
		),
		'gallery'              => array(
			'title'       => __( 'Harvest gallery', 'pumpmedya-sites' ),
			'description' => __( 'Gallery page of a farm shop: a year on the farm, season by season.', 'pumpmedya-sites' ),
		),
		'delivery-and-contact' => array(
			'title'       => __( 'Harvest delivery and contact', 'pumpmedya-sites' ),
			'description' => __( 'Contact page of a farm shop: delivery postcodes, address, hours, phone, email and safe places.', 'pumpmedya-sites' ),
		),
		'header'               => array( 'title' => __( 'Harvest header', 'pumpmedya-sites' ) ),
		'footer'               => array( 'title' => __( 'Harvest footer', 'pumpmedya-sites' ) ),
	),
);
