<?php
/**
 * Title: Ember home
 * Description: Front page of a pub and grill: hero, the weekly chalkboard, the grill, the charcoal menu, Sunday roast sittings, events, reviews and three things that have not changed.
 * Categories: pumpmedya-sites
 * Keywords: pub, restaurant, grill, menu, roast
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

/* translators: 1: rating, 2: number of reviews. */
$pumppress_sites_ember_rating = sprintf( __( '%1$s out of 5 across %2$s reviews.', 'pumpmedya-sites' ), '4.8', '1043' );

$pumppress_sites_ember_blocks = array(
	pumppress_sites_ember_hero(),

	pumppress_sites_ember_chalkboard(),

	// The grill.
	pumppress_sites_ember_section(
		pumppress_sites_columns(
			pumppress_sites_ember_image( 'grill.svg', __( 'Steak cooking over charcoal on the pass', 'pumpmedya-sites' ) ),
			pumppress_sites_join(
				array(
					pumppress_sites_eyebrow( __( 'The grill', 'pumpmedya-sites' ), 'accent-deep' ),
					pumppress_sites_heading( __( 'Two hours to light. That is why we open at noon.', 'pumpmedya-sites' ) ),
					pumppress_sites_lead( __( 'The grill burns lumpwood, not gas, and it takes until midday to settle. Everything that goes over it was butchered a mile from here: sirloin, ribeye, lamb chops from Wharfedale, a half chicken pressed under a brick.', 'pumpmedya-sites' ) ),
					pumppress_sites_ember_group(
						pumppress_sites_ember_facts(
							array(
								array( '35', __( 'days hung, in our own fridge', 'pumpmedya-sites' ) ),
								array( '1', __( 'farm, one herd, one butcher', 'pumpmedya-sites' ) ),
								array( '4', __( 'cask lines, two of them guests', 'pumpmedya-sites' ) ),
							)
						) . "\n\n" . pumppress_sites_buttons( array( pumppress_sites_ember_button( __( 'How the kitchen works', 'pumpmedya-sites' ), pumppress_sites_ember_url( 'our-story' ), 'line' ) ), '50' ),
						array( 'gap' => '0' )
					),
				)
			),
			'50%',
			'center'
		),
		'',
		false,
		'',
		false
	),

	// Off the menu.
	pumppress_sites_ember_section(
		pumppress_sites_join(
			array(
				pumppress_sites_ember_intro(
					__( 'Off the menu', 'pumpmedya-sites' ),
					__( 'Six things that come off the charcoal.', 'pumpmedya-sites' ),
					__( 'Prices below are what you pay at the table. The full menu, the puddings and everything behind the bar are on the menu page.', 'pumpmedya-sites' )
				),
				pumppress_sites_ember_menu_list( array( 1 ) ),
				pumppress_sites_buttons( array( pumppress_sites_ember_button( __( 'See the full menu', 'pumpmedya-sites' ), pumppress_sites_ember_url( 'menu' ), 'ink' ) ), '50' ),
			)
		),
		'',
		true
	),

	// Sunday roast.
	pumppress_sites_ember_section(
		pumppress_sites_join(
			array(
				pumppress_sites_ember_intro(
					__( 'Sunday roast', 'pumpmedya-sites' ),
					__( 'Four sittings. When the board is empty, that is the day done.', 'pumpmedya-sites' ),
					__( 'We roast 40 kilos of Yorkshire sirloin and six pork bellies every Sunday. When the board is empty, that is the day done.', 'pumpmedya-sites' )
				),
				pumppress_sites_ember_group( pumppress_sites_ember_roast_counter(), array( 'margin' => array( 'top' => 'var:preset|spacing|50' ) ) ),
			)
		)
	),

	// Events.
	pumppress_sites_ember_section(
		pumppress_sites_join(
			array(
				pumppress_sites_ember_intro(
					__( 'What is on this month', 'pumpmedya-sites' ),
					__( 'Quiz on a Tuesday, music on a Friday.', 'pumpmedya-sites' ),
					__( 'Nothing here needs a ticket unless it says so.', 'pumpmedya-sites' ),
					true
				),
				pumppress_sites_ember_event_cards( 6, 3 ),
			)
		),
		'char'
	),

	// Reviews.
	pumppress_sites_ember_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Why people come back', 'pumpmedya-sites' ), 'accent-deep' ),
				pumppress_sites_heading( $pumppress_sites_ember_rating ),
				pumppress_sites_ember_reviews(),
				pumppress_sites_ember_badges( pumppress_sites_ember_badge_list() ),
			)
		)
	),

	// The short version.
	pumppress_sites_ember_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'The short version', 'pumpmedya-sites' ), 'accent-deep' ),
				pumppress_sites_heading( __( 'Three things that have not changed.', 'pumpmedya-sites' ) ),
				pumppress_sites_ember_story(),
			)
		),
		'',
		true
	),

	pumppress_sites_ember_band( __( 'Book a table, or walk in and take the fire.', 'pumpmedya-sites' ), __( 'Kitchen 12:00 to 21:30, Sunday 12:00 to 17:00. Closed Mondays.', 'pumpmedya-sites' ), pumppress_sites_ember_band_buttons() ),
);

return pumppress_sites_join( $pumppress_sites_ember_blocks );
