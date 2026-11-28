<?php
/**
 * Haven: translatable texts of the starter site.
 *
 * site.json holds the structure; this file returns the texts shown on the
 * import screen, the imported page titles and the pattern titles.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'        => __( 'Haven', 'pumpmedya-sites' ),
	'sector'      => __( 'Care home', 'pumpmedya-sites' ),
	'description' => __( 'A family owned care home with published weekly fees: a regulator rating card, six kinds of care from residential to live-in, a day in the life, four routes to paying for care, the people who run the home and a call or visit in two clicks.', 'pumpmedya-sites' ),
	'pages'       => array(
		'home'     => __( 'Home', 'pumpmedya-sites' ),
		'about-us' => __( 'About us', 'pumpmedya-sites' ),
		'our-care' => __( 'Our care', 'pumpmedya-sites' ),
		'the-home' => __( 'The home', 'pumpmedya-sites' ),
		'contact'  => __( 'Contact', 'pumpmedya-sites' ),
	),
	'patterns'    => array(
		'home'     => array(
			'title'       => __( 'Haven home', 'pumpmedya-sites' ),
			'description' => __( 'Front page of a family owned care home: hero with the manager card, where to start with the regulator rating, six kinds of care, a day in the life, fees, steps, family reviews and a closing band.', 'pumpmedya-sites' ),
		),
		'about-us' => array(
			'title'       => __( 'Haven about us', 'pumpmedya-sites' ),
			'description' => __( 'About page of a family owned care home: the story, the regulator rating, the team, four promises and the grounds.', 'pumpmedya-sites' ),
		),
		'our-care' => array(
			'title'       => __( 'Haven our care', 'pumpmedya-sites' ),
			'description' => __( 'Care and fees page of a care home: fees by kind of care, each kind in detail, what the weekly fee includes, four ways to pay for care and common questions.', 'pumpmedya-sites' ),
		),
		'the-home' => array(
			'title'       => __( 'Haven the home', 'pumpmedya-sites' ),
			'description' => __( 'Gallery page of a care home: the house and its wings, nine rooms and spaces with captions and a day at the home.', 'pumpmedya-sites' ),
		),
		'contact'  => array(
			'title'       => __( 'Haven contact', 'pumpmedya-sites' ),
			'description' => __( 'Contact page of a care home: arrange a visit or ask the manager to call, contact details, a map placeholder and the regulator rating.', 'pumpmedya-sites' ),
		),
		'header'   => array( 'title' => __( 'Haven header', 'pumpmedya-sites' ) ),
		'footer'   => array( 'title' => __( 'Haven footer', 'pumpmedya-sites' ) ),
	),
);
