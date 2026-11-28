<?php
/**
 * Radley Heating (Spanner): translatable texts of the starter site.
 *
 * site.json holds the structure; this file returns the texts shown on the
 * import screen, the imported page titles and the pattern titles.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'        => __( 'Radley Heating', 'pumpmedya-sites' ),
	'sector'      => __( 'Plumbing and heating', 'pumpmedya-sites' ),
	'description' => __( 'An emergency plumber and heating engineer: the phone number and the arrival promise first, a fault picker with real prices, a published price list, a call-out log and the postcodes covered.', 'pumpmedya-sites' ),
	'pages'       => array(
		'home'      => __( 'Home', 'pumpmedya-sites' ),
		'about'     => __( 'About', 'pumpmedya-sites' ),
		'services'  => __( 'Services', 'pumpmedya-sites' ),
		'call-outs' => __( 'Call-outs', 'pumpmedya-sites' ),
		'contact'   => __( 'Contact', 'pumpmedya-sites' ),
	),
	'patterns'    => array(
		'home'      => array(
			'title'       => __( 'Radley Heating home', 'pumpmedya-sites' ),
			'description' => __( 'Front page of an emergency plumber and heating engineer: hero with the arrival board, fault picker, price list, services, how a call-out runs, recent call-outs and reviews.', 'pumpmedya-sites' ),
		),
		'about'     => array(
			'title'       => __( 'Radley Heating about', 'pumpmedya-sites' ),
			'description' => __( 'About page of an emergency plumber and heating engineer: employed engineers, the team, what you can hold the firm to and the workshop.', 'pumpmedya-sites' ),
		),
		'services'  => array(
			'title'       => __( 'Radley Heating services', 'pumpmedya-sites' ),
			'description' => __( 'Services page of an emergency plumber and heating engineer: six services with prices, the published price list, boiler makes and questions.', 'pumpmedya-sites' ),
		),
		'call-outs' => array(
			'title'       => __( 'Radley Heating call-outs', 'pumpmedya-sites' ),
			'description' => __( 'Gallery page of an emergency plumber and heating engineer: a log of real jobs with the time each took, the areas covered and reviews.', 'pumpmedya-sites' ),
		),
		'contact'   => array(
			'title'       => __( 'Radley Heating contact', 'pumpmedya-sites' ),
			'description' => __( 'Contact page of an emergency plumber and heating engineer: booking a visit, the 24 hour line, a map placeholder and the postcodes covered.', 'pumpmedya-sites' ),
		),
		'header'    => array( 'title' => __( 'Radley Heating header', 'pumpmedya-sites' ) ),
		'footer'    => array( 'title' => __( 'Radley Heating footer', 'pumpmedya-sites' ) ),
	),
);
