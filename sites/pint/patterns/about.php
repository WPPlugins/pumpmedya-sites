<?php
/**
 * Title: Pint about
 * Description: About page of a craft brewery: the story, the kit, the four brew steps, the team and the questions people email about.
 * Categories: pumpmedya-sites
 * Keywords: brewery, about, team, faq
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_pint_stats = array();
foreach (
	array(
		array( pumppress_sites_pint_years(), __( 'years brewing', 'pumpmedya-sites' ) ),
		array( '9', __( 'people, all salaried', 'pumpmedya-sites' ) ),
		array( __( '60 mi', 'pumpmedya-sites' ), __( 'furthest cask account', 'pumpmedya-sites' ) ),
	) as $pumppress_sites_pint_stat
) {
	$pumppress_sites_pint_stats[] = pumppress_sites_pint_group(
		pumppress_sites_pint_p( pumppress_sites_text( $pumppress_sites_pint_stat[0] ), array( 'color' => 'accent-deep', 'px' => '42px', 'lh' => '1', 'display' => true ) ) . "\n\n"
		. pumppress_sites_pint_p(
			pumppress_sites_text( $pumppress_sites_pint_stat[1] ),
			array(
				'color'  => 'subtle',
				'px'     => '13px',
				'weight' => '700',
				'ls'     => '0.1em',
				'upper'  => true,
			)
		),
		array( 'gap' => '4px' )
	);
}

$pumppress_sites_pint_team = array();
foreach (
	array(
		array( __( 'Ruth Enderby', 'pumpmedya-sites' ), __( 'Head brewer and co-founder', 'pumpmedya-sites' ), __( 'Twelve years brewing, four of them in Bamberg. Writes every recipe and still shovels out the mash tun on a Tuesday morning.', 'pumpmedya-sites' ) ),
		array( __( 'Marcus Oyelaran', 'pumpmedya-sites' ), __( 'Co-founder, sales and the van', 'pumpmedya-sites' ), __( 'Sells to every account inside sixty miles and delivers most of them himself. Knows which cellar has the awkward stairs.', 'pumpmedya-sites' ) ),
		array( __( 'Priya Sandhu', 'pumpmedya-sites' ), __( 'Taproom manager', 'pumpmedya-sites' ), __( 'Runs the tap, the events diary and the tours. Will tell you honestly if the beer you asked for is not drinking well tonight.', 'pumpmedya-sites' ) ),
	) as $pumppress_sites_pint_person
) {
	$pumppress_sites_pint_team[] = pumppress_sites_pint_group(
		pumppress_sites_join(
			array(
				pumppress_sites_pint_h( pumppress_sites_text( $pumppress_sites_pint_person[0] ), 3, array( 'px' => '22px' ) ),
				pumppress_sites_pint_p(
					pumppress_sites_text( $pumppress_sites_pint_person[1] ),
					array(
						'color'  => 'accent-deep',
						'px'     => '12px',
						'weight' => '700',
						'ls'     => '0.12em',
						'upper'  => true,
					)
				),
				pumppress_sites_pint_p( pumppress_sites_text( $pumppress_sites_pint_person[2] ), array( 'color' => 'muted', 'size' => 'small' ) ),
			)
		),
		array(
			'border' => array( 'top' => array( '5px', 'solid', 'contrast' ) ),
			'pad'    => array( 'top' => '18px' ),
			'gap'    => '10px',
		)
	);
}

$pumppress_sites_pint_faqs = array(
	array( __( 'How long do the cans keep?', 'pumpmedya-sites' ), __( 'The pale ales and the IPA are at their best within four months of the date on the base. The stout and the red rye will happily go a year. We only ship cans that were filled in the last six weeks.', 'pumpmedya-sites' ) ),
	array( __( 'Do you deliver outside the UK?', 'pumpmedya-sites' ), __( 'Not at the moment. Excise and courier rules for beer make it more trouble than it is worth for a brewery our size. Mainland UK and Northern Ireland only.', 'pumpmedya-sites' ) ),
	array( __( 'Can I collect instead of paying delivery?', 'pumpmedya-sites' ), __( 'Yes. Order online, choose collection at the checkout, and it will be behind the taproom bar within two hours during opening hours, or on the next opening day if you order while we are shut.', 'pumpmedya-sites' ) ),
	array( __( 'Are the beers vegan?', 'pumpmedya-sites' ), __( 'All of them except Ironmaster Stout, which uses lactose. Everything else is fined with a vegan-friendly clarifier and labelled as such on the can.', 'pumpmedya-sites' ) ),
	array( __( 'Do you supply pubs and restaurants?', 'pumpmedya-sites' ), __( 'We do. Nine gallon casks and thirty litre kegs, delivered on our own van inside sixty miles of Telford. Email the trade address and Marcus will send the current list and prices.', 'pumpmedya-sites' ) ),
);

$pumppress_sites_pint_faq_blocks = array();
foreach ( $pumppress_sites_pint_faqs as $pumppress_sites_pint_faq ) {
	$pumppress_sites_pint_faq_blocks[] = pumppress_sites_pint_details(
		$pumppress_sites_pint_faq[0],
		pumppress_sites_paragraph( pumppress_sites_text( $pumppress_sites_pint_faq[1] ), 'muted', '' ),
		'pint-faq'
	);
}

$pumppress_sites_pint_blocks = array(
	pumppress_sites_pint_page_header(
		__( 'About the brewery', 'pumpmedya-sites' ),
		pumppress_sites_pint_title_html( __( 'Two people, one shed,', 'pumpmedya-sites' ), __( 'and a very long hose.', 'pumpmedya-sites' ) ),
		__( 'Ruth and Marcus started Ironbridge Brewing Co. in 2014 in a unit that flooded twice in the first winter. Eleven years later there are nine of us, a proper cold store, and the same house yeast we pitched into the first brew.', 'pumpmedya-sites' )
	),

	// The story.
	pumppress_sites_pint_section(
		pumppress_sites_pint_split(
			pumppress_sites_pint_image( 'story.svg', __( 'A pint of Coalport Pale on the taproom bar', 'pumpmedya-sites' ) ),
			pumppress_sites_join(
				array(
					pumppress_sites_pint_intro(
						__( 'Why we do it this way', 'pumpmedya-sites' ),
						__( 'Fresh beer beats clever beer.', 'pumpmedya-sites' ),
						__( 'We could brew twice as much and sell it twice as far. Instead we brew 30 barrels a week, sell most of it inside sixty miles, and can the rest to order so it reaches you weeks old rather than months old.', 'pumpmedya-sites' )
					),
					pumppress_sites_paragraph( pumppress_sites_text( __( 'That is the whole strategy. It rules out supermarkets, which is fine, and it means the beer you drink in Shrewsbury tastes like the beer we drink standing next to the tank.', 'pumpmedya-sites' ) ), 'muted', 'medium' ),
					pumppress_sites_grid( implode( "\n\n", $pumppress_sites_pint_stats ), 3, '8rem', '40', '16px' ),
				)
			)
		)
	),

	// The kit.
	pumppress_sites_pint_section(
		pumppress_sites_pint_split(
			pumppress_sites_join(
				array(
					pumppress_sites_pint_intro(
						__( 'The kit', 'pumpmedya-sites' ),
						__( 'Thirty barrels, and every valve within reach.', 'pumpmedya-sites' ),
						__( 'A direct-fired thirty barrel brewhouse, six fermenters, two conditioning tanks and a small in-line canning seamer. Nothing is automated, which is slower and, on the days it matters, better.', 'pumpmedya-sites' )
					),
					pumppress_sites_pint_list(
						array(
							__( 'Water treated from scratch for each beer, not filtered and hoped for', 'pumpmedya-sites' ),
							__( 'Our own house yeast, repitched up to eight generations then retired', 'pumpmedya-sites' ),
							__( 'Dissolved oxygen tested on every canning run and written on the batch sheet', 'pumpmedya-sites' ),
							__( 'Spent grain goes to a farm at Sutton Maddock, five miles away', 'pumpmedya-sites' ),
						),
						'pint-perks',
						'muted'
					),
				)
			),
			pumppress_sites_pint_image( 'brewhouse.svg', __( 'Tasting glasses lined up in the brewhouse', 'pumpmedya-sites' ) )
		),
		'',
		true
	),

	// Brew day.
	pumppress_sites_pint_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Brew day', 'pumpmedya-sites' ), 'accent' ),
				pumppress_sites_heading( __( 'What happens between barley and can.', 'pumpmedya-sites' ) ),
				pumppress_sites_pint_steps(),
			)
		),
		'contrast'
	),

	// The team.
	pumppress_sites_pint_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Who you will meet', 'pumpmedya-sites' ), 'accent-deep' ),
				pumppress_sites_heading( __( 'Nine of us. These three you will talk to.', 'pumpmedya-sites' ) ),
				pumppress_sites_grid( implode( "\n\n", $pumppress_sites_pint_team ), 3, '15rem', '50', '20px' ),
				pumppress_sites_pint_badges(),
			)
		)
	),

	// Questions.
	pumppress_sites_pint_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Questions', 'pumpmedya-sites' ), 'accent-deep' ),
				pumppress_sites_heading( __( 'The things people email us about.', 'pumpmedya-sites' ) ),
				pumppress_sites_pint_group(
					implode( "\n\n", $pumppress_sites_pint_faq_blocks ),
					array(
						'border' => array( 'top' => array( '3px', 'solid', 'contrast' ) ),
						'margin' => 'var:preset|spacing|50',
						'gap'    => '0',
					)
				),
			)
		),
		'surface'
	),

	pumppress_sites_pint_band( __( 'Come and see it on a Saturday.', 'pumpmedya-sites' ), __( 'Book a tour', 'pumpmedya-sites' ), pumppress_sites_pint_url( 'taproom' ) ),
);

return pumppress_sites_join( $pumppress_sites_pint_blocks );
