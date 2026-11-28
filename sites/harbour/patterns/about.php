<?php
/**
 * Title: Harbour about
 * Description: About page of a quayside seafood restaurant: the story, quay to plate steps, the team and how the fish is caught.
 * Categories: pumpmedya-sites
 * Keywords: restaurant, about, team, story
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_harbour_stats = array();
foreach (
	array(
		array( '5', __( 'day boats we buy from by name', 'pumpmedya-sites' ) ),
		array( pumppress_sites_harbour_years(), __( 'years on Pier Road', 'pumpmedya-sites' ) ),
		array( '74', __( 'covers, two rooms and a terrace', 'pumpmedya-sites' ) ),
	) as $pumppress_sites_harbour_stat
) {
	$pumppress_sites_harbour_stats[] = '<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontSize":"38px","fontWeight":"700","letterSpacing":"-0.02em","lineHeight":"1"}},"textColor":"navy","fontFamily":"display"} -->' . "\n"
		. '<p class="has-navy-color has-text-color has-display-font-family" style="font-size:38px;font-weight:700;letter-spacing:-0.02em;line-height:1">' . pumppress_sites_text( $pumppress_sites_harbour_stat[0] ) . "</p>\n<!-- /wp:paragraph -->\n\n"
		. pumppress_sites_paragraph( pumppress_sites_text( $pumppress_sites_harbour_stat[1] ), 'muted', 'small' )
		. "</div>\n<!-- /wp:group -->";
}

$pumppress_sites_harbour_team = array(
	array( 'team-kath.svg', __( 'Kath Wetherill', 'pumpmedya-sites' ), __( 'Owner, second generation', 'pumpmedya-sites' ), __( 'Took the pot over from her dad in 2004. Does the buying on the quay at seven every morning.', 'pumpmedya-sites' ) ),
	array( 'team-sam.svg', __( 'Sam Airey', 'pumpmedya-sites' ), __( 'Head chef', 'pumpmedya-sites' ), __( 'Fifteen years in Scarborough kitchens. Writes the grill menu after he has seen what the boats brought.', 'pumpmedya-sites' ) ),
	array( 'team-marek.svg', __( 'Marek Nowak', 'pumpmedya-sites' ), __( 'Fryer', 'pumpmedya-sites' ), __( 'Runs the takeaway hatch. Reckons the queue tells him the weather better than the forecast does.', 'pumpmedya-sites' ) ),
);

$pumppress_sites_harbour_people = array();
foreach ( $pumppress_sites_harbour_team as $pumppress_sites_harbour_person ) {
	$pumppress_sites_harbour_people[] = '<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group">'
		. pumppress_sites_join(
			array(
				pumppress_sites_harbour_image( $pumppress_sites_harbour_person[0], $pumppress_sites_harbour_person[1], '1', '4px 40px 4px 40px' ),
				pumppress_sites_heading( $pumppress_sites_harbour_person[1], 3 ),
				'<!-- wp:paragraph {"style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.08em","fontWeight":"800"}},"textColor":"accent-deep","fontSize":"x-small"} -->' . "\n"
					. '<p class="has-accent-deep-color has-text-color has-x-small-font-size" style="font-weight:800;letter-spacing:0.08em;text-transform:uppercase">' . pumppress_sites_text( $pumppress_sites_harbour_person[2] ) . "</p>\n<!-- /wp:paragraph -->",
				pumppress_sites_paragraph( pumppress_sites_text( $pumppress_sites_harbour_person[3] ) ),
			)
		)
		. "</div>\n<!-- /wp:group -->";
}

$pumppress_sites_harbour_blocks = array(
	pumppress_sites_harbour_page_header(
		__( 'About', 'pumpmedya-sites' ),
		__( 'A chip shop that grew a dining room.', 'pumpmedya-sites' ),
		__( 'Ray Wetherill opened a hatch on Pier Road in 1978 with one fryer and a slate. His daughter Kath runs both rooms now, and still buys off the same families of boats.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_harbour_image( 'dining-room.svg', __( 'The front dining room', 'pumpmedya-sites' ), '4/3', '4px 40px 4px 40px' ),
			pumppress_sites_join(
				array(
					pumppress_sites_heading( __( 'We buy small, and we buy first.', 'pumpmedya-sites' ) ),
					pumppress_sites_lead( __( 'Kath is on the quay at seven, before the vans come down from the cities. Buying for 74 covers means we can take one box of the good stuff rather than a pallet of the ordinary. It also means the board is short and honest: six or seven fish, and no promises about the eighth.', 'pumpmedya-sites' ) ),
					pumppress_sites_grid( implode( "\n\n", $pumppress_sites_harbour_stats ), 3, '8rem', '50', '18px' ),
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

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro( __( 'How it works', 'pumpmedya-sites' ), __( 'From the tide to the table.', 'pumpmedya-sites' ) ),
				pumppress_sites_harbour_chain(),
			)
		),
		'surface'
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro(
					__( 'The people', 'pumpmedya-sites' ),
					__( 'Three of us you will meet.', 'pumpmedya-sites' ),
					__( 'There are fourteen on the rota through the summer, mostly Whitby and Sleights people who come back season after season.', 'pumpmedya-sites' )
				),
				pumppress_sites_grid( implode( "\n\n", $pumppress_sites_harbour_people ), 3, '15rem', '50', '20px' ),
			)
		)
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_join(
				array(
					pumppress_sites_intro(
						__( 'Fishing this coast', 'pumpmedya-sites' ),
						__( 'Small boats, and enough left for next year.', 'pumpmedya-sites' ),
						__( 'We take no undersized lobster and no berried hens, and we pay into the lobster hatchery on the harbour that puts juveniles back. The white fish we buy is landed under quota by boats that go out and come back the same day. Nothing here is flown in.', 'pumpmedya-sites' )
					),
					pumppress_sites_harbour_awards(),
					pumppress_sites_buttons( array( pumppress_sites_harbour_button( __( 'See what is on today', 'pumpmedya-sites' ), pumppress_sites_harbour_url( 'menu' ), 'navy' ) ), '50' ),
				)
			),
			pumppress_sites_harbour_image( 'quay.svg', __( 'The terrace looking down the harbour', 'pumpmedya-sites' ), '4/3', '4px 40px 4px 40px' ),
			'50%',
			'center'
		),
		'',
		true,
		'',
		false
	),

	pumppress_sites_harbour_band( __( 'Come and see which boat it came off.', 'pumpmedya-sites' ), __( 'Tables from 11:30, the hatch from the same time.', 'pumpmedya-sites' ) ),
);

return pumppress_sites_join( $pumppress_sites_harbour_blocks );
