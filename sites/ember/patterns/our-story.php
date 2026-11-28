<?php
/**
 * Title: Ember our story
 * Description: About page of a pub and grill: the story of the room, how the kitchen cooks, the people behind the bar and the pass.
 * Categories: pumpmedya-sites
 * Keywords: pub, about, team, story
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_ember_team = array(
	array( 'team-marie.svg', __( 'Marie Aldridge', 'pumpmedya-sites' ), __( 'Landlady since 2016', 'pumpmedya-sites' ), __( 'Pulled her first pint here at nineteen. Runs the diary, the cellar and the Sunday order of service.', 'pumpmedya-sites' ) ),
	array( 'team-callum.svg', __( 'Callum Reeve', 'pumpmedya-sites' ), __( 'Head chef', 'pumpmedya-sites' ), __( 'Twelve years in Leeds kitchens. Writes the chalkboard on a Monday from whatever the market sends.', 'pumpmedya-sites' ) ),
	array( 'team-beth.svg', __( 'Beth Fairweather', 'pumpmedya-sites' ), __( 'Cellar and bar', 'pumpmedya-sites' ), __( 'Keeps four cask lines in condition and picks the guest ale. Assessed twice a year by Cask Marque.', 'pumpmedya-sites' ) ),
);

$pumppress_sites_ember_people = array();
foreach ( $pumppress_sites_ember_team as $pumppress_sites_ember_person ) {
	$pumppress_sites_ember_people[] = pumppress_sites_ember_group(
		pumppress_sites_join(
			array(
				pumppress_sites_ember_image( $pumppress_sites_ember_person[0], $pumppress_sites_ember_person[1], '1', '3px' ),
				pumppress_sites_heading( $pumppress_sites_ember_person[1], 3 ),
				pumppress_sites_ember_label( $pumppress_sites_ember_person[2], 'accent', '12px', '0.16em' ),
				pumppress_sites_paragraph( pumppress_sites_text( $pumppress_sites_ember_person[3] ), 'on-char-soft', 'small' ),
			)
		),
		array( 'gap' => 'var:preset|spacing|20' )
	);
}

$pumppress_sites_ember_badges = pumppress_sites_ember_badge_list();
array_push( $pumppress_sites_ember_badges, __( 'Living Wage employer', 'pumpmedya-sites' ) );

$pumppress_sites_ember_blocks = array(
	pumppress_sites_ember_page_header(
		__( 'Our story', 'pumpmedya-sites' ),
		/* translators: %s: year the pub opened. */
		sprintf( __( 'A pub since %s, a grill since 2019.', 'pumpmedya-sites' ), '1871' ),
		__( 'The Copper Kettle was a coaching stop, then a spit-and-sawdust local, then very briefly a wine bar. Marie took the lease in 2016, put the fire back in the snug and the charcoal grill where the wine racks were.', 'pumpmedya-sites' )
	),

	pumppress_sites_ember_section(
		pumppress_sites_columns(
			pumppress_sites_ember_image( 'snug.svg', __( 'The snug with the fire lit', 'pumpmedya-sites' ) ),
			pumppress_sites_join(
				array(
					pumppress_sites_heading( __( 'We kept the chimney and changed nearly everything else.', 'pumpmedya-sites' ) ),
					pumppress_sites_lead( __( 'The room around the fire was rebuilt in 2019 and the bricks stayed exactly where a bricklayer put them in 1871. The kitchen behind it is four years old, opens on to the dining room and runs a single charcoal grill with a two-hour warm-up.', 'pumpmedya-sites' ) ),
					pumppress_sites_ember_group(
						pumppress_sites_ember_facts(
							array(
								array( pumppress_sites_ember_years(), __( 'years as a pub on this corner', 'pumpmedya-sites' ) ),
								array( '96', __( 'covers across four rooms', 'pumpmedya-sites' ) ),
								array( '21', __( 'people on the payroll, all local', 'pumpmedya-sites' ) ),
							)
						),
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

	pumppress_sites_ember_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'How we cook', 'pumpmedya-sites' ), 'accent-deep' ),
				pumppress_sites_heading( __( 'Three things that have not changed.', 'pumpmedya-sites' ) ),
				pumppress_sites_ember_story(),
			)
		),
		'',
		true
	),

	pumppress_sites_ember_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Behind the bar and the pass', 'pumpmedya-sites' ), 'accent' ),
				pumppress_sites_heading( __( 'Ask for any of them by name.', 'pumpmedya-sites' ) ),
				pumppress_sites_grid( implode( "\n\n", $pumppress_sites_ember_people ), 3, '15rem', '50', 'var:preset|spacing|50' ),
				pumppress_sites_ember_badges( $pumppress_sites_ember_badges, true ),
			)
		),
		'char'
	),

	pumppress_sites_ember_band(
		__( 'Come and see the room before you book it.', 'pumpmedya-sites' ),
		__( 'Marie is usually on the floor from four, Tuesday to Saturday.', 'pumpmedya-sites' ),
		array(
			pumppress_sites_ember_button( __( 'Look round the pub', 'pumpmedya-sites' ), pumppress_sites_ember_url( 'the-pub' ), 'ink' ),
			pumppress_sites_ember_button( pumppress_sites_ember_phone(), pumppress_sites_ember_phone_href(), 'line' ),
		)
	),
);

return pumppress_sites_join( $pumppress_sites_ember_blocks );
