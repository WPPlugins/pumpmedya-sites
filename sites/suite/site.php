<?php
/**
 * The Aldwick: translatable texts of the starter site.
 *
 * site.json holds the structure; this file returns the texts shown on the
 * import screen, the imported page titles and the pattern titles.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name'        => __( 'The Aldwick', 'pumpmedya-sites' ),
	'sector'      => __( 'Boutique hotel and spa', 'pumpmedya-sites' ),
	'description' => __( 'A boutique seafront hotel and spa: room types with their floor, size and outlook, direct-only offers, a basement spa, a dining room and the house notes guests ring up to ask about.', 'pumpmedya-sites' ),
	'pages'       => array(
		'home'            => __( 'Home', 'pumpmedya-sites' ),
		'the-hotel'       => __( 'The hotel', 'pumpmedya-sites' ),
		'rooms-and-rates' => __( 'Rooms and rates', 'pumpmedya-sites' ),
		'gallery'         => __( 'Gallery', 'pumpmedya-sites' ),
		'contact'         => __( 'Contact', 'pumpmedya-sites' ),
	),
	'patterns'    => array(
		'home'            => array(
			'title'       => __( 'The Aldwick home', 'pumpmedya-sites' ),
			'description' => __( 'Front page of a boutique seafront hotel: hero with a room photograph, availability note, the house, room cards, spa and dining, offers, gallery, reviews and getting here.', 'pumpmedya-sites' ),
		),
		'the-hotel'       => array(
			'title'       => __( 'The Aldwick the hotel', 'pumpmedya-sites' ),
			'description' => __( 'About page of a boutique seafront hotel: the restoration, how the house is run, house notes, the people and the energy work.', 'pumpmedya-sites' ),
		),
		'rooms-and-rates' => array(
			'title'       => __( 'The Aldwick rooms and rates', 'pumpmedya-sites' ),
			'description' => __( 'Rooms page of a boutique seafront hotel: every room type with its size, bed, outlook and rate, the offers, spa prices, house notes and questions.', 'pumpmedya-sites' ),
		),
		'gallery'         => array(
			'title'       => __( 'The Aldwick gallery', 'pumpmedya-sites' ),
			'description' => __( 'Gallery page of a boutique seafront hotel: captioned pictures of the rooms, spa, dining room and house, then the spa and the dining room in detail.', 'pumpmedya-sites' ),
		),
		'contact'         => array(
			'title'       => __( 'The Aldwick contact', 'pumpmedya-sites' ),
			'description' => __( 'Contact page of a boutique seafront hotel: room request, reception details, distances, a map placeholder and questions.', 'pumpmedya-sites' ),
		),
		'header'          => array( 'title' => __( 'The Aldwick header', 'pumpmedya-sites' ) ),
		'footer'          => array( 'title' => __( 'The Aldwick footer', 'pumpmedya-sites' ) ),
	),
);
