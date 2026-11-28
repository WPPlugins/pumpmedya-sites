<?php
/**
 * Riverside Physio: translatable texts of the starter site.
 *
 * site.json holds the structure; this file returns the texts shown on the
 * import screen, the imported page titles and the pattern titles.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'        => __( 'Riverside Physio', 'pumpmedya-sites' ),
	'sector'      => __( 'Physiotherapy clinic', 'pumpmedya-sites' ),
	'description' => __( 'A physiotherapy and sports injury clinic: a booking card on the hero, a condition finder, the stages of recovery, open prices, the team, patient reviews and a tour of the clinic.', 'pumpmedya-sites' ),
	'pages'       => array(
		'home'       => __( 'Home', 'pumpmedya-sites' ),
		'about'      => __( 'About', 'pumpmedya-sites' ),
		'treatments' => __( 'Treatments', 'pumpmedya-sites' ),
		'the-clinic' => __( 'The clinic', 'pumpmedya-sites' ),
		'contact'    => __( 'Contact', 'pumpmedya-sites' ),
	),
	'patterns'    => array(
		'home'       => array(
			'title'       => __( 'Riverside Physio home', 'pumpmedya-sites' ),
			'description' => __( 'Front page of a physiotherapy clinic: hero with a booking card, condition finder, recovery stages, prices, the team, reviews and a closing call to book.', 'pumpmedya-sites' ),
		),
		'about'      => array(
			'title'       => __( 'Riverside Physio about', 'pumpmedya-sites' ),
			'description' => __( 'About page of a physiotherapy clinic: the story, the team with registration numbers, how recovery runs and common questions.', 'pumpmedya-sites' ),
		),
		'treatments' => array(
			'title'       => __( 'Riverside Physio treatments', 'pumpmedya-sites' ),
			'description' => __( 'Treatments page of a physiotherapy clinic: every treatment with its price, session blocks and the condition finder.', 'pumpmedya-sites' ),
		),
		'the-clinic' => array(
			'title'       => __( 'Riverside Physio the clinic', 'pumpmedya-sites' ),
			'description' => __( 'Gallery page of a physiotherapy clinic: picture cards of the rooms, what the first 45 minutes look like and patient reviews.', 'pumpmedya-sites' ),
		),
		'contact'    => array(
			'title'       => __( 'Riverside Physio contact', 'pumpmedya-sites' ),
			'description' => __( 'Contact page of a physiotherapy clinic: booking by phone or email, clinic details, a map placeholder and common questions.', 'pumpmedya-sites' ),
		),
		'header'     => array( 'title' => __( 'Riverside Physio header', 'pumpmedya-sites' ) ),
		'footer'     => array( 'title' => __( 'Riverside Physio footer', 'pumpmedya-sites' ) ),
	),
);
