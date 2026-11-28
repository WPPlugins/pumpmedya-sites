<?php
/**
 * Ashworth Roofing (Ridge): translatable texts of the starter site.
 *
 * site.json holds the structure; this file returns the texts shown on the
 * import screen, the imported page titles and the pattern titles.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'        => __( 'Ashworth Roofing', 'pumpmedya-sites' ),
	'sector'      => __( 'Roofing and scaffolding', 'pumpmedya-sites' ),
	'description' => __( 'A family roofing and scaffolding contractor: send a photo and get a price today, a picker for slate, tile, flat and lead with real prices, six services, a drone photographed gallery and a 20 year guarantee.', 'pumpmedya-sites' ),
	'pages'       => array(
		'home'     => __( 'Home', 'pumpmedya-sites' ),
		'about'    => __( 'About', 'pumpmedya-sites' ),
		'services' => __( 'Services', 'pumpmedya-sites' ),
		'our-work' => __( 'Our work', 'pumpmedya-sites' ),
		'contact'  => __( 'Contact', 'pumpmedya-sites' ),
	),
	'patterns'    => array(
		'home'     => array(
			'title'       => __( 'Ashworth Roofing home', 'pumpmedya-sites' ),
			'description' => __( 'Front page of a roofing contractor: hero with the guarantee badge, the photo to price card, a covering picker, services, how it works, recent work and reviews.', 'pumpmedya-sites' ),
		),
		'about'    => array(
			'title'       => __( 'Ashworth Roofing about', 'pumpmedya-sites' ),
			'description' => __( 'About page of a roofing contractor: the family and the crew, the 20 year guarantee, what you can hold the firm to and the registrations.', 'pumpmedya-sites' ),
		),
		'services' => array(
			'title'       => __( 'Ashworth Roofing services', 'pumpmedya-sites' ),
			'description' => __( 'Services page of a roofing contractor: six services with starting prices, the covering picker and the questions asked every week.', 'pumpmedya-sites' ),
		),
		'our-work' => array(
			'title'       => __( 'Ashworth Roofing our work', 'pumpmedya-sites' ),
			'description' => __( 'Gallery page of a roofing contractor: nine recent jobs with the covering and the days on site, then the photo to price card.', 'pumpmedya-sites' ),
		),
		'contact'  => array(
			'title'       => __( 'Ashworth Roofing contact', 'pumpmedya-sites' ),
			'description' => __( 'Contact page of a roofing contractor: what to send with a request, the phone, WhatsApp, email and yard address, a map placeholder and common questions.', 'pumpmedya-sites' ),
		),
		'header'   => array( 'title' => __( 'Ashworth Roofing header', 'pumpmedya-sites' ) ),
		'footer'   => array( 'title' => __( 'Ashworth Roofing footer', 'pumpmedya-sites' ) ),
	),
);
