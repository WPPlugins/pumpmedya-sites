<?php
/**
 * Lease: translatable texts of the starter site.
 *
 * site.json holds the structure; this file returns the texts shown on the
 * import screen, the imported page titles and the pattern titles.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'        => __( 'Lease', 'pumpmedya-sites' ),
	'sector'      => __( 'Letting agent', 'pumpmedya-sites' ),
	'description' => __( 'An independent letting and property management agency: published landlord fees, a tenant cost table, a compliance checklist, homes to let and a repairs promise.', 'pumpmedya-sites' ),
	'pages'       => array(
		'home'     => __( 'Home', 'pumpmedya-sites' ),
		'about'    => __( 'About', 'pumpmedya-sites' ),
		'services' => __( 'Services', 'pumpmedya-sites' ),
		'to-let'   => __( 'To let', 'pumpmedya-sites' ),
		'contact'  => __( 'Contact', 'pumpmedya-sites' ),
	),
	'patterns'    => array(
		'home'     => array(
			'title'       => __( 'Lease home', 'pumpmedya-sites' ),
			'description' => __( 'Front page of a letting agency: hero with a landlord and tenant card, stats, two audiences, three fee levels, homes to let, repairs, compliance checklist, reviews and a valuation call to action.', 'pumpmedya-sites' ),
		),
		'about'    => array(
			'title'       => __( 'Lease about', 'pumpmedya-sites' ),
			'description' => __( 'About page of a letting agency: the story, four working rules, the team and the areas it covers.', 'pumpmedya-sites' ),
		),
		'services' => array(
			'title'       => __( 'Lease services', 'pumpmedya-sites' ),
			'description' => __( 'Services page of a letting agency: landlord fee levels with a comparison table, tenant costs, how to apply, repairs promises, a compliance checklist and questions.', 'pumpmedya-sites' ),
		),
		'to-let'   => array(
			'title'       => __( 'Lease to let', 'pumpmedya-sites' ),
			'description' => __( 'Homes to let page of a letting agency: property cards with rent, specification and highlights, how to apply and the areas covered.', 'pumpmedya-sites' ),
		),
		'contact'  => array(
			'title'       => __( 'Lease contact', 'pumpmedya-sites' ),
			'description' => __( 'Contact page of a letting agency: office details, a separate repairs line, what counts as an emergency and a note for landlords.', 'pumpmedya-sites' ),
		),
		'header'   => array( 'title' => __( 'Lease header', 'pumpmedya-sites' ) ),
		'footer'   => array( 'title' => __( 'Lease footer', 'pumpmedya-sites' ) ),
	),
);
