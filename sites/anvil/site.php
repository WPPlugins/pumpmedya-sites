<?php
/**
 * Anvil (Kestrel Precision): translatable texts of the starter site.
 *
 * site.json holds the structure; this file returns the texts shown on the
 * import screen, the imported page titles and the pattern titles.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'        => __( 'Kestrel Precision', 'pumpmedya-sites' ),
	'sector'      => __( 'Precision engineering', 'pumpmedya-sites' ),
	'description' => __( 'A CNC machining and fabrication subcontractor: key figures on a dark spec strip, capabilities with envelope and tolerance, the sectors served, five steps from RFQ to delivery, a machine park and a quote request page.', 'pumpmedya-sites' ),
	'pages'       => array(
		'home'            => __( 'Home', 'pumpmedya-sites' ),
		'about'           => __( 'About', 'pumpmedya-sites' ),
		'capabilities'    => __( 'Capabilities', 'pumpmedya-sites' ),
		'machine-park'    => __( 'Machine park', 'pumpmedya-sites' ),
		'request-a-quote' => __( 'Request a quote', 'pumpmedya-sites' ),
	),
	'patterns'    => array(
		'home'            => array(
			'title'       => __( 'Kestrel Precision home', 'pumpmedya-sites' ),
			'description' => __( 'Front page of a precision engineering subcontractor: dark hero with certificates, key figures, capability cards, sectors, five steps from RFQ to delivery, quality and a quote band.', 'pumpmedya-sites' ),
		),
		'about'           => array(
			'title'       => __( 'Kestrel Precision about', 'pumpmedya-sites' ),
			'description' => __( 'About page of a precision engineering subcontractor: the story, key figures, how the shop runs and an invitation to visit.', 'pumpmedya-sites' ),
		),
		'capabilities'    => array(
			'title'       => __( 'Kestrel Precision capabilities', 'pumpmedya-sites' ),
			'description' => __( 'Capabilities page of a precision engineering subcontractor: a table of processes with envelope, tolerance and notes, then a card for each process.', 'pumpmedya-sites' ),
		),
		'machine-park'    => array(
			'title'       => __( 'Kestrel Precision machine park', 'pumpmedya-sites' ),
			'description' => __( 'Machine park page of a precision engineering subcontractor: picture cards of the machines with quantities, then the same list as a table.', 'pumpmedya-sites' ),
		),
		'request-a-quote' => array(
			'title'       => __( 'Kestrel Precision request a quote', 'pumpmedya-sites' ),
			'description' => __( 'Quote request page of a precision engineering subcontractor: what to send with an RFQ, then contact details, hours, address and shipping.', 'pumpmedya-sites' ),
		),
		'header'          => array( 'title' => __( 'Kestrel Precision header', 'pumpmedya-sites' ) ),
		'footer'          => array( 'title' => __( 'Kestrel Precision footer', 'pumpmedya-sites' ) ),
	),
);
