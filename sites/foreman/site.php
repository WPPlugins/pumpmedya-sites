<?php
/**
 * Hartley & Sons: translatable texts of the starter site.
 *
 * site.json holds the structure; this file returns the texts shown on the
 * import screen, the imported page titles and the pattern titles.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'        => __( 'Hartley & Sons', 'pumpmedya-sites' ),
	'sector'      => __( 'Builders and trades', 'pumpmedya-sites' ),
	'description' => __( 'A family building firm: kitchens, bathrooms, extensions, electrical, plumbing and roofing with fixed written quotes, dated schedules, project photos, reviews and a call bar on mobile.', 'pumpmedya-sites' ),
	'pages'       => array(
		'home'     => __( 'Home', 'pumpmedya-sites' ),
		'about'    => __( 'About', 'pumpmedya-sites' ),
		'services' => __( 'Services', 'pumpmedya-sites' ),
		'our-work' => __( 'Our work', 'pumpmedya-sites' ),
		'contact'  => __( 'Contact', 'pumpmedya-sites' ),
	),
	'patterns'    => array(
		'home'     => array(
			'title'       => __( 'Foreman home', 'pumpmedya-sites' ),
			'description' => __( 'Front page of a building firm: photo hero with proof points, hazard tape, services, before and after, four steps, recent work, reviews and a quote band.', 'pumpmedya-sites' ),
		),
		'about'    => array(
			'title'       => __( 'Foreman about', 'pumpmedya-sites' ),
			'description' => __( 'About page of a building firm: the family story, the team, three numbers, the promise in four steps and the registrations.', 'pumpmedya-sites' ),
		),
		'services' => array(
			'title'       => __( 'Foreman services', 'pumpmedya-sites' ),
			'description' => __( 'Services page of a building firm: one row per trade with a photo, typical starting price and timescale, then a call band.', 'pumpmedya-sites' ),
		),
		'our-work' => array(
			'title'       => __( 'Foreman our work', 'pumpmedya-sites' ),
			'description' => __( 'Gallery page of a building firm: project photo cards with duration, a before and after pair and a call band.', 'pumpmedya-sites' ),
		),
		'contact'  => array(
			'title'       => __( 'Foreman contact', 'pumpmedya-sites' ),
			'description' => __( 'Contact page of a building firm: quote request details, phone, WhatsApp, email, hours, yard address and a map placeholder.', 'pumpmedya-sites' ),
		),
		'header'   => array( 'title' => __( 'Foreman header', 'pumpmedya-sites' ) ),
		'footer'   => array( 'title' => __( 'Foreman footer', 'pumpmedya-sites' ) ),
	),
);
