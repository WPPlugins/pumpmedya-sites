<?php
/**
 * Hartley & Bell: translatable texts of the starter site.
 *
 * site.json holds the structure; this file returns the texts shown on the
 * import screen, the imported page titles and the pattern titles.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'        => __( 'Hartley & Bell', 'pumpmedya-sites' ),
	'sector'      => __( 'Estate agent', 'pumpmedya-sites' ),
	'description' => __( 'An independent estate and lettings agent: a hero with search shortcuts, recently sold homes, featured properties, a valuation card, published fees, the team and client reviews.', 'pumpmedya-sites' ),
	'pages'       => array(
		'home'       => __( 'Home', 'pumpmedya-sites' ),
		'about'      => __( 'About', 'pumpmedya-sites' ),
		'services'   => __( 'Services', 'pumpmedya-sites' ),
		'properties' => __( 'Properties', 'pumpmedya-sites' ),
		'contact'    => __( 'Contact', 'pumpmedya-sites' ),
	),
	'patterns'    => array(
		'home'       => array(
			'title'       => __( 'Hartley & Bell home', 'pumpmedya-sites' ),
			'description' => __( 'Front page of an estate agent: hero with search shortcuts, recently sold strip, featured properties, valuation card, four reasons, landlords, reviews and a booking band.', 'pumpmedya-sites' ),
		),
		'about'      => array(
			'title'       => __( 'Hartley & Bell about', 'pumpmedya-sites' ),
			'description' => __( 'About page of an estate agent: the story, memberships, key figures, the team and fees transparency.', 'pumpmedya-sites' ),
		),
		'services'   => array(
			'title'       => __( 'Hartley & Bell services', 'pumpmedya-sites' ),
			'description' => __( 'Services page of an estate agent: selling, letting and management cards, the published fee schedule and the mortgage referral.', 'pumpmedya-sites' ),
		),
		'properties' => array(
			'title'       => __( 'Hartley & Bell properties', 'pumpmedya-sites' ),
			'description' => __( 'Properties page of an estate agent: homes for sale and to let as cards, then a registration band.', 'pumpmedya-sites' ),
		),
		'contact'    => array(
			'title'       => __( 'Hartley & Bell contact', 'pumpmedya-sites' ),
			'description' => __( 'Contact page of an estate agent: valuation request, branch details, opening hours and a map placeholder.', 'pumpmedya-sites' ),
		),
		'header'     => array( 'title' => __( 'Hartley & Bell header', 'pumpmedya-sites' ) ),
		'footer'     => array( 'title' => __( 'Hartley & Bell footer', 'pumpmedya-sites' ) ),
	),
);
