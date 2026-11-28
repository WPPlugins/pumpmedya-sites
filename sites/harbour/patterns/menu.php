<?php
/**
 * Title: Harbour menu
 * Description: Menu page of a quayside seafood restaurant: the full catch board, the printed menu, the takeaway hatch and drinks.
 * Categories: pumpmedya-sites
 * Keywords: restaurant, menu, prices, catch board, takeaway
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_harbour_blocks = array(
	pumppress_sites_harbour_page_header(
		__( 'Menu', 'pumpmedya-sites' ),
		__( 'Today first, then the rest.', 'pumpmedya-sites' ),
		__( 'The catch board is written each morning after the buying. Everything below it is on all week, unless the sea says otherwise.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_join(
				array(
					pumppress_sites_intro(
						__( 'Catch board', 'pumpmedya-sites' ),
						__( 'Every fish, with the boat it came off.', 'pumpmedya-sites' ),
						__( 'Each line is one landing. The skipper, the gear and how the kitchen cooks it are all on the card, because a fish caught in a pot off Sandsend is not the same dinner as one trawled from the North Sea.', 'pumpmedya-sites' )
					),
					pumppress_sites_paragraph( pumppress_sites_text( __( 'Allergens: our fryers use beef dripping and share a kitchen with gluten, milk, mustard and crustaceans. Ask any of us for the folder and we will read it with you.', 'pumpmedya-sites' ) ) ),
				)
			),
			pumppress_sites_harbour_catch_board()
		),
		'',
		false,
		'',
		false
	),

	pumppress_sites_section( pumppress_sites_harbour_menu_groups(), '', true ),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_join(
				array(
					pumppress_sites_intro(
						__( 'Takeaway hatch', 'pumpmedya-sites' ),
						__( 'Pre-order, then walk up.', 'pumpmedya-sites' ),
						__( 'Hatch prices are below dining room prices because you are carrying it yourself. Pay on collection, cash or card. Wrapped in paper, salt and vinegar on request.', 'pumpmedya-sites' )
					),
					pumppress_sites_harbour_notes(
						array(
							array( __( 'Where', 'pumpmedya-sites' ), __( 'The green hatch on the Pier Road side of the building, next to the ice machine.', 'pumpmedya-sites' ) ),
							/* translators: %s: phone number. */
							array( __( 'Large orders', 'pumpmedya-sites' ), sprintf( __( 'Ten portions or more, please call %s the day before so the fryers keep up.', 'pumpmedya-sites' ), pumppress_sites_harbour_phone() ) ),
						)
					),
				)
			),
			pumppress_sites_harbour_takeaway_card()
		),
		'surface',
		false,
		'takeaway',
		false
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro(
					__( 'Drinks', 'pumpmedya-sites' ),
					__( 'Short list, sensible prices.', 'pumpmedya-sites' ),
					__( 'Two Yorkshire cask ales, a lager, a cider from Ampleforth, six wines by the glass chosen to sit next to fish, and a proper pot of tea. Bottled Whitby lemonade for the drivers.', 'pumpmedya-sites' )
				),
				pumppress_sites_buttons( array( pumppress_sites_harbour_button( __( 'Book a table', 'pumpmedya-sites' ), pumppress_sites_harbour_url( 'find-us' ), 'navy' ) ), '50' ),
			)
		)
	),

	pumppress_sites_harbour_band( __( 'Ask what came in this morning.', 'pumpmedya-sites' ), __( 'The board is written by eleven, every day we are open.', 'pumpmedya-sites' ) ),
);

return pumppress_sites_join( $pumppress_sites_harbour_blocks );
