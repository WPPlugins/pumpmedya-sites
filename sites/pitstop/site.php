<?php
/**
 * Fenwick Autos: translatable texts of the starter site.
 *
 * site.json holds the structure; this file returns the texts shown on the
 * import screen, the imported page titles and the pattern titles.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'        => __( 'Fenwick Autos', 'pumpmedya-sites' ),
	'sector'      => __( 'Car garage', 'pumpmedya-sites' ),
	'description' => __( 'An MOT centre and independent garage: a booking card with a registration plate and the next free slots, a price board that reads like the sign above the desk, repairs by the job and a workshop page of real invoices.', 'pumpmedya-sites' ),
	'pages'       => array(
		'home'         => __( 'Home', 'pumpmedya-sites' ),
		'prices'       => __( 'Prices', 'pumpmedya-sites' ),
		'the-workshop' => __( 'The workshop', 'pumpmedya-sites' ),
		'about'        => __( 'About', 'pumpmedya-sites' ),
		'contact'      => __( 'Contact', 'pumpmedya-sites' ),
	),
	'patterns'    => array(
		'home'         => array(
			'title'       => __( 'Fenwick Autos home', 'pumpmedya-sites' ),
			'description' => __( 'Front page of an MOT centre and garage: hero with a booking card, the price board, services, brands, how a booking goes, recent jobs, reviews and a call band.', 'pumpmedya-sites' ),
		),
		'prices'       => array(
			'title'       => __( 'Fenwick Autos prices', 'pumpmedya-sites' ),
			'description' => __( 'Prices page of an MOT centre and garage: the full price board, what each job covers, Class 7 testing for vans and a call band.', 'pumpmedya-sites' ),
		),
		'the-workshop' => array(
			'title'       => __( 'Fenwick Autos the workshop', 'pumpmedya-sites' ),
			'description' => __( 'Gallery page of an MOT centre and garage: nine jobs off the ramp with their prices, the MOT lane with its viewing window and a booking band.', 'pumpmedya-sites' ),
		),
		'about'        => array(
			'title'       => __( 'Fenwick Autos about', 'pumpmedya-sites' ),
			'description' => __( 'About page of an MOT centre and garage: the story, the numbers, the team, the four promises, questions and answers, and a booking band.', 'pumpmedya-sites' ),
		),
		'contact'      => array(
			'title'       => __( 'Fenwick Autos contact', 'pumpmedya-sites' ),
			'description' => __( 'Contact page of an MOT centre and garage: the booking card, contact details, opening hours, a map placeholder and a request card.', 'pumpmedya-sites' ),
		),
		'header'       => array( 'title' => __( 'Fenwick Autos header', 'pumpmedya-sites' ) ),
		'footer'       => array( 'title' => __( 'Fenwick Autos footer', 'pumpmedya-sites' ) ),
	),
);
