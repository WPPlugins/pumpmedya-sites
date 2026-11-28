<?php
/**
 * Quill: translatable texts of the starter site.
 *
 * site.json holds the structure; this file returns the texts shown on the
 * import screen, the imported page titles and the pattern titles.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'        => __( 'Quill', 'pumpmedya-sites' ),
	'sector'      => __( 'Law firm', 'pumpmedya-sites' ),
	'description' => __( 'A high street solicitors firm with fixed fees in writing: six services each answering one question, a worked conveyancing quote, what happens next step by step, anonymised case notes and the people behind the files.', 'pumpmedya-sites' ),
	'pages'       => array(
		'home'       => __( 'Home', 'pumpmedya-sites' ),
		'about'      => __( 'About', 'pumpmedya-sites' ),
		'services'   => __( 'Services', 'pumpmedya-sites' ),
		'case-notes' => __( 'Case notes', 'pumpmedya-sites' ),
		'contact'    => __( 'Contact', 'pumpmedya-sites' ),
	),
	'patterns'    => array(
		'home'       => array(
			'title'       => __( 'Quill home', 'pumpmedya-sites' ),
			'description' => __( 'Front page of a high street law firm: one question with six answers, the promises, a fixed fee conveyancing quote, what happens next, the solicitors, client reviews and a call band.', 'pumpmedya-sites' ),
		),
		'about'      => array(
			'title'       => __( 'Quill about', 'pumpmedya-sites' ),
			'description' => __( 'About page of a high street law firm: how the firm prices its work, client care promises, the people, accreditations and how to complain.', 'pumpmedya-sites' ),
		),
		'services'   => array(
			'title'       => __( 'Quill services', 'pumpmedya-sites' ),
			'description' => __( 'Services and fees page of a high street law firm: six services with their fixed fees and steps, a conveyancing quote, questions and a call band.', 'pumpmedya-sites' ),
		),
		'case-notes' => array(
			'title'       => __( 'Quill case notes', 'pumpmedya-sites' ),
			'description' => __( 'Gallery page of a high street law firm: anonymised recent matters with the time taken and the fee charged, how to read them and what clients said.', 'pumpmedya-sites' ),
		),
		'contact'    => array(
			'title'       => __( 'Quill contact', 'pumpmedya-sites' ),
			'description' => __( 'Contact page of a high street law firm: call back request, office details, a map placeholder, questions and a call band.', 'pumpmedya-sites' ),
		),
		'header'     => array( 'title' => __( 'Quill header', 'pumpmedya-sites' ) ),
		'footer'     => array( 'title' => __( 'Quill footer', 'pumpmedya-sites' ) ),
	),
);
