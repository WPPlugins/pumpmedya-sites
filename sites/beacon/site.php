<?php
/**
 * Beacon: translatable texts of the starter site.
 *
 * site.json holds the structure; this file returns the texts shown on the
 * import screen, the imported page titles and the pattern titles.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'        => __( 'Beacon IT Services', 'pumpmedya-sites' ),
	'sector'      => __( 'IT services', 'pumpmedya-sites' ),
	'description' => __( 'Managed IT support and cyber security for growing businesses: a live status board, published response times, per-user plans priced in the open, six services and case files with the numbers attached.', 'pumpmedya-sites' ),
	'pages'       => array(
		'home'       => __( 'Home', 'pumpmedya-sites' ),
		'about'      => __( 'About', 'pumpmedya-sites' ),
		'services'   => __( 'Services', 'pumpmedya-sites' ),
		'case-files' => __( 'Case files', 'pumpmedya-sites' ),
		'contact'    => __( 'Contact', 'pumpmedya-sites' ),
	),
	'patterns'    => array(
		'home'       => array(
			'title'       => __( 'Beacon home', 'pumpmedya-sites' ),
			'description' => __( 'Front page of a managed IT firm: hero with the status board, what we watch, services, response times, per-user plans, switching steps, case files and reviews.', 'pumpmedya-sites' ),
		),
		'about'      => array(
			'title'       => __( 'Beacon about', 'pumpmedya-sites' ),
			'description' => __( 'About page of a managed IT firm: the story, how the team runs, three things it will not do, the team and accreditations.', 'pumpmedya-sites' ),
		),
		'services'   => array(
			'title'       => __( 'Beacon services', 'pumpmedya-sites' ),
			'description' => __( 'Services page of a managed IT firm: six services, per-user plans, the response time table, what is monitored and questions.', 'pumpmedya-sites' ),
		),
		'case-files' => array(
			'title'       => __( 'Beacon case files', 'pumpmedya-sites' ),
			'description' => __( 'Case files page of a managed IT firm: six jobs with the numbers from the closing report, client quotes and accreditations.', 'pumpmedya-sites' ),
		),
		'contact'    => array(
			'title'       => __( 'Beacon contact', 'pumpmedya-sites' ),
			'description' => __( 'Contact page of a managed IT firm: helpdesk and enquiry details, a booking card, a map placeholder, response times and what happens next.', 'pumpmedya-sites' ),
		),
		'header'     => array( 'title' => __( 'Beacon header', 'pumpmedya-sites' ) ),
		'footer'     => array( 'title' => __( 'Beacon footer', 'pumpmedya-sites' ) ),
	),
);
