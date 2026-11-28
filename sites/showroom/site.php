<?php
/**
 * Showroom: translatable texts of the starter site.
 *
 * site.json holds the structure; this file returns the texts shown on the
 * import screen, the imported page titles and the pattern titles.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'        => __( 'Kirkstall Motor Company', 'pumpmedya-sites' ),
	'sector'      => __( 'Car dealership', 'pumpmedya-sites' ),
	'description' => __( 'An independent used car dealer: a stock list with the plate, mileage and monthly cost on every car, finance and part exchange, a workshop and a family team.', 'pumpmedya-sites' ),
	'pages'       => array(
		'home'                 => __( 'Home', 'pumpmedya-sites' ),
		'stock'                => __( 'Stock', 'pumpmedya-sites' ),
		'finance-and-services' => __( 'Finance and services', 'pumpmedya-sites' ),
		'about-us'             => __( 'About us', 'pumpmedya-sites' ),
		'contact'              => __( 'Contact', 'pumpmedya-sites' ),
	),
	'patterns'    => array(
		'home'                 => array(
			'title'       => __( 'Showroom home', 'pumpmedya-sites' ),
			'description' => __( 'Front page of an independent used car dealer: forecourt hero, featured cars with monthly cost, why buy here, reviews and a part exchange band.', 'pumpmedya-sites' ),
		),
		'stock'                => array(
			'title'       => __( 'Showroom stock', 'pumpmedya-sites' ),
			'description' => __( 'Stock page of an independent used car dealer: every car with plate, price, mileage, fuel, gearbox and monthly cost.', 'pumpmedya-sites' ),
		),
		'finance-and-services' => array(
			'title'       => __( 'Showroom finance and services', 'pumpmedya-sites' ),
			'description' => __( 'Services page of an independent used car dealer: finance, part exchange, warranty, delivery and workshop, a monthly cost table and a workshop band.', 'pumpmedya-sites' ),
		),
		'about-us'             => array(
			'title'       => __( 'Showroom about us', 'pumpmedya-sites' ),
			'description' => __( 'About page of an independent used car dealer: the family story, how the cars are bought, the workshop, the team and the accreditations.', 'pumpmedya-sites' ),
		),
		'contact'              => array(
			'title'       => __( 'Showroom contact', 'pumpmedya-sites' ),
			'description' => __( 'Contact page of an independent used car dealer: enquiry and part exchange card, opening hours, contact details and a map placeholder.', 'pumpmedya-sites' ),
		),
		'header'               => array( 'title' => __( 'Showroom header', 'pumpmedya-sites' ) ),
		'footer'               => array( 'title' => __( 'Showroom footer', 'pumpmedya-sites' ) ),
	),
);
