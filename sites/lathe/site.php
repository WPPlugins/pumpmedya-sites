<?php
/**
 * Calder Precision: translatable texts of the starter site.
 *
 * site.json holds the structure; this file returns the texts shown on the
 * import screen, the imported page titles and the pattern titles.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'        => __( 'Calder Precision', 'pumpmedya-sites' ),
	'sector'      => __( 'Precision machining', 'pumpmedya-sites' ),
	'description' => __( 'A subcontract machining and toolmaking shop: a capability title block on the hero, process cards with envelopes and tolerances, a quotation request, the machine list and recent parts.', 'pumpmedya-sites' ),
	'pages'       => array(
		'home'         => __( 'Home', 'pumpmedya-sites' ),
		'about'        => __( 'About', 'pumpmedya-sites' ),
		'capabilities' => __( 'Capabilities', 'pumpmedya-sites' ),
		'parts'        => __( 'Parts', 'pumpmedya-sites' ),
		'contact'      => __( 'Contact', 'pumpmedya-sites' ),
	),
	'patterns'    => array(
		'home'         => array(
			'title'       => __( 'Calder Precision home', 'pumpmedya-sites' ),
			'description' => __( 'Front page of a precision machining shop: hero with a capability title block, key figures, process cards, tolerance bands, a quotation request, the order route, recent parts and materials.', 'pumpmedya-sites' ),
		),
		'about'        => array(
			'title'       => __( 'Calder Precision about', 'pumpmedya-sites' ),
			'description' => __( 'About page of a precision machining shop: the shop, key figures, quality and inspection data, metrology and the people.', 'pumpmedya-sites' ),
		),
		'capabilities' => array(
			'title'       => __( 'Calder Precision capabilities', 'pumpmedya-sites' ),
			'description' => __( 'Capabilities page of a precision machining shop: one row per process with envelope, tolerance, rate and lead time, the machine list, materials and questions.', 'pumpmedya-sites' ),
		),
		'parts'        => array(
			'title'       => __( 'Calder Precision parts', 'pumpmedya-sites' ),
			'description' => __( 'Parts page of a precision machining shop: nine part cards with sector, material, tolerance and batch, the shop floor and tolerance bands.', 'pumpmedya-sites' ),
		),
		'contact'      => array(
			'title'       => __( 'Calder Precision contact', 'pumpmedya-sites' ),
			'description' => __( 'Contact page of a precision machining shop: quotation request, contact details, a map placeholder and a general message card.', 'pumpmedya-sites' ),
		),
		'header'       => array( 'title' => __( 'Calder Precision header', 'pumpmedya-sites' ) ),
		'footer'       => array( 'title' => __( 'Calder Precision footer', 'pumpmedya-sites' ) ),
	),
);
