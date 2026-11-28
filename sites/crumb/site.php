<?php
/**
 * Little Oven Bakery: translatable texts of the starter site.
 *
 * site.json holds the structure; this file returns the texts shown on the
 * import screen, the imported page titles and the pattern titles.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'        => __( 'Little Oven Bakery', 'pumpmedya-sites' ),
	'sector'      => __( 'Bakery', 'pumpmedya-sites' ),
	'description' => __( 'A celebration cake maker and patisserie: prices with serving sizes, a build-your-cake guide, collection and delivery fees, an allergen table, a gallery of finished cakes and an order page.', 'pumpmedya-sites' ),
	'pages'       => array(
		'home'              => __( 'Home', 'pumpmedya-sites' ),
		'our-kitchen'       => __( 'Our kitchen', 'pumpmedya-sites' ),
		'cakes-and-prices'  => __( 'Cakes and prices', 'pumpmedya-sites' ),
		'gallery'           => __( 'Gallery', 'pumpmedya-sites' ),
		'order-and-find-us' => __( 'Order and find us', 'pumpmedya-sites' ),
	),
	'patterns'    => array(
		'home'              => array(
			'title'       => __( 'Little Oven Bakery home', 'pumpmedya-sites' ),
			'description' => __( 'Front page of a cake maker: hero with the order by date card, bestsellers with sizes and prices, the cake builder guide, ordering steps, delivery fees, reviews and an order band.', 'pumpmedya-sites' ),
		),
		'our-kitchen'       => array(
			'title'       => __( 'Little Oven Bakery our kitchen', 'pumpmedya-sites' ),
			'description' => __( 'About page of a cake maker: the kitchen, numbers, the team and how allergies are handled.', 'pumpmedya-sites' ),
		),
		'cakes-and-prices'  => array(
			'title'       => __( 'Little Oven Bakery cakes and prices', 'pumpmedya-sites' ),
			'description' => __( 'Price list of a cake maker: every cake by group with sizes and prices, the cake builder guide, an allergen table and questions.', 'pumpmedya-sites' ),
		),
		'gallery'           => array(
			'title'       => __( 'Little Oven Bakery gallery', 'pumpmedya-sites' ),
			'description' => __( 'Gallery page of a cake maker: finished cakes with their occasion, then reviews.', 'pumpmedya-sites' ),
		),
		'order-and-find-us' => array(
			'title'       => __( 'Little Oven Bakery order and find us', 'pumpmedya-sites' ),
			'description' => __( 'Order page of a cake maker: how to order, shop details, a map placeholder, delivery fees and what happens next.', 'pumpmedya-sites' ),
		),
		'header'            => array( 'title' => __( 'Little Oven Bakery header', 'pumpmedya-sites' ) ),
		'footer'            => array( 'title' => __( 'Little Oven Bakery footer', 'pumpmedya-sites' ) ),
	),
);
