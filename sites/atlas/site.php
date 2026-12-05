<?php
/**
 * Northline (Atlas): translatable texts of the starter site.
 *
 * site.json holds the structure; this file returns the texts shown on the
 * import screen, the imported page titles and the pattern titles.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'        => __( 'Northline', 'pumpmedya-sites' ),
	'sector'      => __( 'Removals and courier', 'pumpmedya-sites' ),
	'description' => __( 'A removals and same-day courier firm: an estimate card in the hero, six services with starting prices, three coverage rings, recent jobs, fixed quotes after a video survey and a booking desk.', 'pumpmedya-sites' ),
	'pages'       => array(
		'home'           => __( 'Home', 'pumpmedya-sites' ),
		'about'          => __( 'About', 'pumpmedya-sites' ),
		'services'       => __( 'Services', 'pumpmedya-sites' ),
		'fleet-and-jobs' => __( 'Fleet and jobs', 'pumpmedya-sites' ),
		'get-a-quote'    => __( 'Get a quote', 'pumpmedya-sites' ),
	),
	'patterns'    => array(
		'home'           => array(
			'title'       => __( 'Northline home', 'pumpmedya-sites' ),
			'description' => __( 'Front page of a removals and courier firm: hero with an estimate card, services, coverage rings, recent jobs, reviews and a survey band.', 'pumpmedya-sites' ),
		),
		'about'          => array(
			'title'       => __( 'Northline about', 'pumpmedya-sites' ),
			'description' => __( 'About page of a removals and courier firm: the rule the firm runs on, own vans and crews, figures and accreditations.', 'pumpmedya-sites' ),
		),
		'services'       => array(
			'title'       => __( 'Northline services', 'pumpmedya-sites' ),
			'description' => __( 'Services page of a removals and courier firm: six service rows with starting prices and booking times, then coverage and mileage.', 'pumpmedya-sites' ),
		),
		'fleet-and-jobs' => array(
			'title'       => __( 'Northline fleet and jobs', 'pumpmedya-sites' ),
			'description' => __( 'Gallery page of a removals and courier firm: picture tiles of recent jobs with the service and the facts of each move.', 'pumpmedya-sites' ),
		),
		'get-a-quote'    => array(
			'title'       => __( 'Northline get a quote', 'pumpmedya-sites' ),
			'description' => __( 'Contact page of a removals and courier firm: video survey booking card and the booking desk details.', 'pumpmedya-sites' ),
		),
		'header'         => array( 'title' => __( 'Northline header', 'pumpmedya-sites' ) ),
		'footer'         => array( 'title' => __( 'Northline footer', 'pumpmedya-sites' ) ),
	),
);
