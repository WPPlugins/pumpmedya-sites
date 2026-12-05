<?php
/**
 * Belgrave Executive Cars: translatable texts of the starter site.
 *
 * site.json holds the structure; this file returns the texts shown on the
 * import screen, the imported page titles and the pattern titles.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'        => __( 'Belgrave Executive Cars', 'pumpmedya-sites' ),
	'sector'      => __( 'Chauffeur and airport transfers', 'pumpmedya-sites' ),
	'description' => __( 'An executive car and airport transfer company: fixed airport prices published by class of car, meet and greet before you land, a fleet of five classes, corporate accounts and a duty office that answers at any hour.', 'pumpmedya-sites' ),
	'pages'       => array(
		'home'     => __( 'Home', 'pumpmedya-sites' ),
		'journeys' => __( 'Journeys', 'pumpmedya-sites' ),
		'fleet'    => __( 'Fleet', 'pumpmedya-sites' ),
		'about'    => __( 'About', 'pumpmedya-sites' ),
		'contact'  => __( 'Contact', 'pumpmedya-sites' ),
	),
	'patterns'    => array(
		'home'     => array(
			'title'       => __( 'Belgrave Executive Cars home', 'pumpmedya-sites' ),
			'description' => __( 'Front page of a chauffeur and airport transfer company: hero with a fixed price card, airport price table, meet and greet steps, the fleet, corporate accounts, journeys, reviews and figures.', 'pumpmedya-sites' ),
		),
		'journeys' => array(
			'title'       => __( 'Belgrave Executive Cars journeys', 'pumpmedya-sites' ),
			'description' => __( 'Services page of a chauffeur company: six kinds of journey with prices, meet and greet steps, what an account changes and questions.', 'pumpmedya-sites' ),
		),
		'fleet'    => array(
			'title'       => __( 'Belgrave Executive Cars fleet', 'pumpmedya-sites' ),
			'description' => __( 'Fleet page of a chauffeur company: five classes of car with specifications and the full price list by class and airport.', 'pumpmedya-sites' ),
		),
		'about'    => array(
			'title'       => __( 'Belgrave Executive Cars about', 'pumpmedya-sites' ),
			'description' => __( 'About page of a chauffeur company: how the drivers are employed, driver vetting, the office team and licensing.', 'pumpmedya-sites' ),
		),
		'contact'  => array(
			'title'       => __( 'Belgrave Executive Cars contact', 'pumpmedya-sites' ),
			'description' => __( 'Contact page of a chauffeur company: a fixed price request card, contact details, a map placeholder and questions.', 'pumpmedya-sites' ),
		),
		'header'   => array( 'title' => __( 'Belgrave Executive Cars header', 'pumpmedya-sites' ) ),
		'footer'   => array( 'title' => __( 'Belgrave Executive Cars footer', 'pumpmedya-sites' ) ),
	),
);
