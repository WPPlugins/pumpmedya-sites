<?php
/**
 * Brightside Dental: translatable texts of the starter site.
 *
 * site.json holds the structure; this file returns the texts shown on the
 * import screen, the imported page titles and the pattern titles.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'        => __( 'Brightside Dental', 'pumpmedya-sites' ),
	'sector'      => __( 'Dental practice', 'pumpmedya-sites' ),
	'description' => __( 'A private dental practice with published prices: a booking bar under the hero, treatments with monthly finance figures, before and after cases, nervous patient promises, the clinicians and membership plans.', 'pumpmedya-sites' ),
	'pages'       => array(
		'home'          => __( 'Home', 'pumpmedya-sites' ),
		'about'         => __( 'About', 'pumpmedya-sites' ),
		'treatments'    => __( 'Treatments', 'pumpmedya-sites' ),
		'smile-gallery' => __( 'Smile gallery', 'pumpmedya-sites' ),
		'contact'       => __( 'Contact', 'pumpmedya-sites' ),
	),
	'patterns'    => array(
		'home'          => array(
			'title'       => __( 'Brightside Dental home', 'pumpmedya-sites' ),
			'description' => __( 'Front page of a private dental practice: hero with a booking bar, the first visit, treatments with prices and monthly figures, a smile case, nervous patient promises, clinicians and reviews.', 'pumpmedya-sites' ),
		),
		'about'         => array(
			'title'       => __( 'Brightside Dental about', 'pumpmedya-sites' ),
			'description' => __( 'About page of a private dental practice: the story, figures, the six clinicians you meet first, the nervous patient promises in full and standards and inspections.', 'pumpmedya-sites' ),
		),
		'treatments'    => array(
			'title'       => __( 'Brightside Dental treatments', 'pumpmedya-sites' ),
			'description' => __( 'Treatments page of a private dental practice: every treatment with its starting price and monthly figure, finance, membership plans and questions.', 'pumpmedya-sites' ),
		),
		'smile-gallery' => array(
			'title'       => __( 'Brightside Dental smile gallery', 'pumpmedya-sites' ),
			'description' => __( 'Gallery page of a private dental practice: a before and after case, what every case involved and six pictures of the practice.', 'pumpmedya-sites' ),
		),
		'contact'       => array(
			'title'       => __( 'Brightside Dental contact', 'pumpmedya-sites' ),
			'description' => __( 'Contact page of a private dental practice: what to book with call and email buttons, contact details, a map placeholder, opening hours and questions.', 'pumpmedya-sites' ),
		),
		'header'        => array( 'title' => __( 'Brightside Dental header', 'pumpmedya-sites' ) ),
		'footer'        => array( 'title' => __( 'Brightside Dental footer', 'pumpmedya-sites' ) ),
	),
);
