<?php
/**
 * Arden & Rowe: translatable texts of the starter site.
 *
 * site.json holds the structure; this file returns the texts shown on the
 * import screen, the imported page titles and the pattern titles.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'        => __( 'Arden & Rowe', 'pumpmedya-sites' ),
	'sector'      => __( 'Accountancy', 'pumpmedya-sites' ),
	'description' => __( 'A chartered accountancy firm that publishes its fees: a worked fee ledger, a full schedule of services with a price on every line, named partners and short notes with real numbers.', 'pumpmedya-sites' ),
	'pages'       => array(
		'home'              => __( 'Home', 'pumpmedya-sites' ),
		'about'             => __( 'About', 'pumpmedya-sites' ),
		'services-and-fees' => __( 'Services and fees', 'pumpmedya-sites' ),
		'insights'          => __( 'Insights', 'pumpmedya-sites' ),
		'contact'           => __( 'Contact', 'pumpmedya-sites' ),
	),
	'patterns'    => array(
		'home'              => array(
			'title'       => __( 'Arden & Rowe home', 'pumpmedya-sites' ),
			'description' => __( 'Front page of an accountancy firm: hero with a worked fee ledger, three promises, services and fees, partners, client quotes, insights and a switching band.', 'pumpmedya-sites' ),
		),
		'about'             => array(
			'title'       => __( 'Arden & Rowe about', 'pumpmedya-sites' ),
			'description' => __( 'About page of an accountancy firm: why it was founded, how it works, credentials and the partners.', 'pumpmedya-sites' ),
		),
		'services-and-fees' => array(
			'title'       => __( 'Arden & Rowe services and fees', 'pumpmedya-sites' ),
			'description' => __( 'Services page of an accountancy firm: the full fee schedule with what each service includes, then a worked example of a typical annual fee.', 'pumpmedya-sites' ),
		),
		'insights'          => array(
			'title'       => __( 'Arden & Rowe insights', 'pumpmedya-sites' ),
			'description' => __( 'Insights page of an accountancy firm: short notes on tax, compliance and growth, each with a date and a topic.', 'pumpmedya-sites' ),
		),
		'contact'           => array(
			'title'       => __( 'Arden & Rowe contact', 'pumpmedya-sites' ),
			'description' => __( 'Contact page of an accountancy firm: a free first meeting request, phone, email, office and hours, and a map placeholder.', 'pumpmedya-sites' ),
		),
		'header'            => array( 'title' => __( 'Arden & Rowe header', 'pumpmedya-sites' ) ),
		'footer'            => array( 'title' => __( 'Arden & Rowe footer', 'pumpmedya-sites' ) ),
	),
);
