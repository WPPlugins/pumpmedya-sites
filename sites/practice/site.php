<?php
/**
 * Bramble Dental: translatable texts of the starter site.
 *
 * site.json holds the structure; this file returns the texts shown on the
 * import screen, the imported page titles and the pattern titles.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'        => __( 'Bramble Dental', 'pumpmedya-sites' ),
	'sector'      => __( 'Dental practice', 'pumpmedya-sites' ),
	'description' => __( 'A family and cosmetic dental practice: a booking card on the hero, treatments with starting prices, the team, patient reviews, membership plans and a smile gallery.', 'pumpmedya-sites' ),
	'pages'       => array(
		'home'          => __( 'Home', 'pumpmedya-sites' ),
		'about'         => __( 'About', 'pumpmedya-sites' ),
		'treatments'    => __( 'Treatments', 'pumpmedya-sites' ),
		'smile-gallery' => __( 'Smile gallery', 'pumpmedya-sites' ),
		'contact'       => __( 'Contact', 'pumpmedya-sites' ),
	),
	'patterns'    => array(
		'home'          => array(
			'title'       => __( 'Bramble Dental home', 'pumpmedya-sites' ),
			'description' => __( 'Front page of a dental practice: hero with a booking card, reassurance strip, treatments, the team, reviews, membership plans and a booking band.', 'pumpmedya-sites' ),
		),
		'about'         => array(
			'title'       => __( 'Bramble Dental about', 'pumpmedya-sites' ),
			'description' => __( 'About page of a dental practice: what the practice believes, its registrations and the team.', 'pumpmedya-sites' ),
		),
		'treatments'    => array(
			'title'       => __( 'Bramble Dental treatments', 'pumpmedya-sites' ),
			'description' => __( 'Treatments page of a dental practice: every treatment as a row with its starting price and how long it takes.', 'pumpmedya-sites' ),
		),
		'smile-gallery' => array(
			'title'       => __( 'Bramble Dental smile gallery', 'pumpmedya-sites' ),
			'description' => __( 'Gallery page of a dental practice: six picture cards of patient results and the practice, then a booking band.', 'pumpmedya-sites' ),
		),
		'contact'       => array(
			'title'       => __( 'Bramble Dental contact', 'pumpmedya-sites' ),
			'description' => __( 'Contact page of a dental practice: appointment request, contact details, opening hours and a map placeholder.', 'pumpmedya-sites' ),
		),
		'header'        => array( 'title' => __( 'Bramble Dental header', 'pumpmedya-sites' ) ),
		'footer'        => array( 'title' => __( 'Bramble Dental footer', 'pumpmedya-sites' ) ),
	),
);
