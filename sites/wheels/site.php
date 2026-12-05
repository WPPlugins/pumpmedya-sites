<?php
/**
 * GreenLight (Wheels): translatable texts of the starter site.
 *
 * site.json holds the structure; this file returns the texts shown on the
 * import screen, the imported page titles and the pattern titles.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'        => __( 'GreenLight', 'pumpmedya-sites' ),
	'sector'      => __( 'Driving school', 'pumpmedya-sites' ),
	'description' => __( 'A driving school with employed instructors: a booking card on the hero, pass-rate counters, lesson prices, block booking discounts, intensive course dates, named instructors with their cars and the local test centres.', 'pumpmedya-sites' ),
	'pages'       => array(
		'home'        => __( 'Home', 'pumpmedya-sites' ),
		'about'       => __( 'About', 'pumpmedya-sites' ),
		'lessons'     => __( 'Lessons', 'pumpmedya-sites' ),
		'instructors' => __( 'Instructors', 'pumpmedya-sites' ),
		'contact'     => __( 'Contact', 'pumpmedya-sites' ),
	),
	'patterns'    => array(
		'home'        => array(
			'title'       => __( 'GreenLight home', 'pumpmedya-sites' ),
			'description' => __( 'Front page of a driving school: hero with a booking card, pass-rate counters, how it works, lessons, block booking, intensive course dates, instructors, reviews and a booking band.', 'pumpmedya-sites' ),
		),
		'about'       => array(
			'title'       => __( 'GreenLight about', 'pumpmedya-sites' ),
			'description' => __( 'About page of a driving school: the story, why employed instructors matter, the promise and the learners it teaches most.', 'pumpmedya-sites' ),
		),
		'lessons'     => array(
			'title'       => __( 'GreenLight lessons', 'pumpmedya-sites' ),
			'description' => __( 'Lessons and prices page of a driving school: every lesson type with its price, block booking, intensive course dates, extras and questions.', 'pumpmedya-sites' ),
		),
		'instructors' => array(
			'title'       => __( 'GreenLight instructors', 'pumpmedya-sites' ),
			'description' => __( 'Instructors and cars page of a driving school: instructor cards with their cars and areas, the cars, and the local test centres.', 'pumpmedya-sites' ),
		),
		'contact'     => array(
			'title'       => __( 'GreenLight contact', 'pumpmedya-sites' ),
			'description' => __( 'Contact page of a driving school: booking card, contact details, a map placeholder and the areas and test centres covered.', 'pumpmedya-sites' ),
		),
		'header'      => array( 'title' => __( 'GreenLight header', 'pumpmedya-sites' ) ),
		'footer'      => array( 'title' => __( 'GreenLight footer', 'pumpmedya-sites' ) ),
	),
);
