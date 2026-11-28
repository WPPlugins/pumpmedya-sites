<?php
/**
 * Greenway Landscapes: translatable texts of the starter site.
 *
 * site.json holds the structure; this file returns the texts shown on the
 * import screen, the imported page titles and the pattern titles.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'        => __( 'Greenway Landscapes', 'pumpmedya-sites' ),
	'sector'      => __( 'Landscaping and gardens', 'pumpmedya-sites' ),
	'description' => __( 'A garden design and build company: a before and after on the hero, a calendar of seasonal work, services with starting prices, a rough cost card, a four stage build programme, a gallery of finished gardens and a planting list.', 'pumpmedya-sites' ),
	'pages'       => array(
		'home'     => __( 'Home', 'pumpmedya-sites' ),
		'about'    => __( 'About', 'pumpmedya-sites' ),
		'services' => __( 'Services', 'pumpmedya-sites' ),
		'gardens'  => __( 'Gardens', 'pumpmedya-sites' ),
		'contact'  => __( 'Contact', 'pumpmedya-sites' ),
	),
	'patterns'    => array(
		'home'     => array(
			'title'       => __( 'Greenway home', 'pumpmedya-sites' ),
			'description' => __( 'Front page of a garden design and build company: hero with a before and after, seasonal work, services, a rough cost card, build stages, recent gardens, reviews and a booking band.', 'pumpmedya-sites' ),
		),
		'about'    => array(
			'title'       => __( 'Greenway about', 'pumpmedya-sites' ),
			'description' => __( 'About page of a garden design and build company: how the crew works, the team, the four build stages and the accreditations.', 'pumpmedya-sites' ),
		),
		'services' => array(
			'title'       => __( 'Greenway services', 'pumpmedya-sites' ),
			'description' => __( 'Services page of a garden design and build company: six services with starting prices, a rough cost card, a planting list and questions.', 'pumpmedya-sites' ),
		),
		'gardens'  => array(
			'title'       => __( 'Greenway gardens', 'pumpmedya-sites' ),
			'description' => __( 'Gallery page of a garden design and build company: eight finished gardens with size and time on site, then one slope in detail with a before and after.', 'pumpmedya-sites' ),
		),
		'contact'  => array(
			'title'       => __( 'Greenway contact', 'pumpmedya-sites' ),
			'description' => __( 'Contact page of a garden design and build company: a booking card, contact details, a map placeholder and questions.', 'pumpmedya-sites' ),
		),
		'header'   => array( 'title' => __( 'Greenway header', 'pumpmedya-sites' ) ),
		'footer'   => array( 'title' => __( 'Greenway footer', 'pumpmedya-sites' ) ),
	),
);
