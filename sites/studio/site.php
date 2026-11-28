<?php
/**
 * Lowther Vane: translatable texts of the starter site.
 *
 * site.json holds the structure; this file returns the texts shown on the
 * import screen, the imported page titles and the pattern titles.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'        => __( 'Lowther Vane', 'pumpmedya-sites' ),
	'sector'      => __( 'Architecture and interiors', 'pumpmedya-sites' ),
	'description' => __( 'An architecture and interiors practice: a tabular project index beside a large image, a full width hero, studio people and awards, services with stages and fees, a project gallery and an enquiry page.', 'pumpmedya-sites' ),
	'pages'       => array(
		'work'     => __( 'Work', 'pumpmedya-sites' ),
		'studio'   => __( 'Studio', 'pumpmedya-sites' ),
		'services' => __( 'Services', 'pumpmedya-sites' ),
		'projects' => __( 'Projects', 'pumpmedya-sites' ),
		'enquire'  => __( 'Enquire', 'pumpmedya-sites' ),
	),
	'patterns'    => array(
		'work'     => array(
			'title'       => __( 'Lowther Vane work', 'pumpmedya-sites' ),
			'description' => __( 'Front page of an architecture practice: full width hero, project index, a small studio statement, how we work and an enquiry band.', 'pumpmedya-sites' ),
		),
		'studio'   => array(
			'title'       => __( 'Lowther Vane studio', 'pumpmedya-sites' ),
			'description' => __( 'Studio page of an architecture practice: what we believe, the people, the material library, awards and an enquiry band.', 'pumpmedya-sites' ),
		),
		'services' => array(
			'title'       => __( 'Lowther Vane services', 'pumpmedya-sites' ),
			'description' => __( 'Services page of an architecture practice: four services, the stages of a project, fees by construction cost and a fee proposal band.', 'pumpmedya-sites' ),
		),
		'projects' => array(
			'title'       => __( 'Lowther Vane projects', 'pumpmedya-sites' ),
			'description' => __( 'Project gallery of an architecture practice: eight completed projects with type, location, year and a short description.', 'pumpmedya-sites' ),
		),
		'enquire'  => array(
			'title'       => __( 'Lowther Vane enquire', 'pumpmedya-sites' ),
			'description' => __( 'Enquiry page of an architecture practice: studio details, getting there and a card with call and email buttons.', 'pumpmedya-sites' ),
		),
		'header'   => array( 'title' => __( 'Lowther Vane header', 'pumpmedya-sites' ) ),
		'footer'   => array( 'title' => __( 'Lowther Vane footer', 'pumpmedya-sites' ) ),
	),
);
