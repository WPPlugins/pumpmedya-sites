<?php
/**
 * Northline Accounting: translatable texts of the starter site.
 *
 * site.json holds the structure; this file returns the texts shown on the
 * import screen, the imported page titles and the pattern titles.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'        => __( 'Northline Accounting', 'pumpmedya-sites' ),
	'sector'      => __( 'Accountancy', 'pumpmedya-sites' ),
	'description' => __( 'An online accountancy practice for founders and ecommerce businesses: three monthly plans with the price up front, a plan comparison table, a switching guide, a deadline list, client stories with the number that changed and named accountants.', 'pumpmedya-sites' ),
	'pages'       => array(
		'home'           => __( 'Home', 'pumpmedya-sites' ),
		'about'          => __( 'About', 'pumpmedya-sites' ),
		'services'       => __( 'Services', 'pumpmedya-sites' ),
		'client-stories' => __( 'Client stories', 'pumpmedya-sites' ),
		'contact'        => __( 'Contact', 'pumpmedya-sites' ),
	),
	'patterns'    => array(
		'home'           => array(
			'title'       => __( 'Northline Accounting home', 'pumpmedya-sites' ),
			'description' => __( 'Front page of an online accountancy practice: hero with three monthly plans, plan comparison, switching steps, deadline list, client stories, questions and a switching band.', 'pumpmedya-sites' ),
		),
		'about'          => array(
			'title'       => __( 'Northline Accounting about', 'pumpmedya-sites' ),
			'description' => __( 'About page of an online accountancy practice: how the firm works, the four named accountants, the first fortnight, regulation and the deadline list.', 'pumpmedya-sites' ),
		),
		'services'       => array(
			'title'       => __( 'Northline Accounting services', 'pumpmedya-sites' ),
			'description' => __( 'Services page of an online accountancy practice: eight services with the price next to each, the three plans, a comparison table and the questions founders ask.', 'pumpmedya-sites' ),
		),
		'client-stories' => array(
			'title'       => __( 'Northline Accounting client stories', 'pumpmedya-sites' ),
			'description' => __( 'Client stories page of an online accountancy practice: six pieces of work with the number that changed, and the tools the firm works inside.', 'pumpmedya-sites' ),
		),
		'contact'        => array(
			'title'       => __( 'Northline Accounting contact', 'pumpmedya-sites' ),
			'description' => __( 'Contact page of an online accountancy practice: a call and email card, contact details, a map placeholder and the dates worth knowing.', 'pumpmedya-sites' ),
		),
		'header'         => array( 'title' => __( 'Northline Accounting header', 'pumpmedya-sites' ) ),
		'footer'         => array( 'title' => __( 'Northline Accounting footer', 'pumpmedya-sites' ) ),
	),
);
