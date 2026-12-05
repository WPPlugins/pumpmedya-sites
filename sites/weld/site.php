<?php
/**
 * Weld (Tyne Fabrications): translatable texts of the starter site.
 *
 * site.json holds the structure; this file returns the texts shown on the
 * import screen, the imported page titles and the pattern titles.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'        => __( 'Tyne Fabrications', 'pumpmedya-sites' ),
	'sector'      => __( 'Steel fabrication', 'pumpmedya-sites' ),
	'description' => __( 'A structural steel fabricator: a drawings card on the hero, shop figures, services with starting rates and lead times, projects with tonnage and programme, the steps of a job, a safety board and approvals.', 'pumpmedya-sites' ),
	'pages'       => array(
		'home'     => __( 'Home', 'pumpmedya-sites' ),
		'about'    => __( 'About', 'pumpmedya-sites' ),
		'services' => __( 'Services', 'pumpmedya-sites' ),
		'projects' => __( 'Projects', 'pumpmedya-sites' ),
		'contact'  => __( 'Contact', 'pumpmedya-sites' ),
	),
	'patterns'    => array(
		'home'     => array(
			'title'       => __( 'Tyne Fabrications home', 'pumpmedya-sites' ),
			'description' => __( 'Front page of a structural steel fabricator: black hero with a drawings card, shop figures, service cards with rates, recent projects, the steps of a job, safety and approvals, reviews and an enquiry band.', 'pumpmedya-sites' ),
		),
		'about'    => array(
			'title'       => __( 'Tyne Fabrications about', 'pumpmedya-sites' ),
			'description' => __( 'About page of a structural steel fabricator: the shop, shop figures, the people, the plant list, the safety board, apprenticeships and an invitation to visit.', 'pumpmedya-sites' ),
		),
		'services' => array(
			'title'       => __( 'Tyne Fabrications services', 'pumpmedya-sites' ),
			'description' => __( 'Services page of a structural steel fabricator: numbered service rows with rates and lead times, the steps of a job, common questions and a drawings card.', 'pumpmedya-sites' ),
		),
		'projects' => array(
			'title'       => __( 'Tyne Fabrications projects', 'pumpmedya-sites' ),
			'description' => __( 'Projects page of a structural steel fabricator: project cards with sector, tonnage and programme, then client reviews.', 'pumpmedya-sites' ),
		),
		'contact'  => array(
			'title'       => __( 'Tyne Fabrications contact', 'pumpmedya-sites' ),
			'description' => __( 'Contact page of a structural steel fabricator: a drawings card, contact details, a map placeholder and a general enquiry card.', 'pumpmedya-sites' ),
		),
		'header'   => array( 'title' => __( 'Tyne Fabrications header', 'pumpmedya-sites' ) ),
		'footer'   => array( 'title' => __( 'Tyne Fabrications footer', 'pumpmedya-sites' ) ),
	),
);
