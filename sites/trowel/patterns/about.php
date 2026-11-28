<?php
/**
 * Title: Greenway about
 * Description: About page of a garden design and build company: how the crew works, the team, the four build stages and the accreditations.
 * Categories: pumpmedya-sites
 * Keywords: landscaping, about, team, story
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_trowel_pills   = pumppress_sites_trowel_registrations();
$pumppress_sites_trowel_pills[] = __( '£5m public liability', 'pumpmedya-sites' );
$pumppress_sites_trowel_pills[] = __( 'Waste carrier licence CBDU214877', 'pumpmedya-sites' );

$pumppress_sites_trowel_blocks = array(
	pumppress_sites_trowel_page_header(
		__( 'About us', 'pumpmedya-sites' ),
		__( 'Two designers, three crews, one yard in Milford.', 'pumpmedya-sites' ),
		__( 'Marcus started Greenway Landscapes in 2006 with a trailer and a rotavator. We now design in the studio on Monday and build on site the other four days, which keeps the drawings honest.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_trowel_image( 'lush.svg', __( 'A Greenway Landscapes garden, two summers after the planting went in', 'pumpmedya-sites' ), '4/3', '30px' ),
			pumppress_sites_join(
				array(
					pumppress_sites_eyebrow( __( 'How we work', 'pumpmedya-sites' ) ),
					pumppress_sites_heading( __( 'We build what we drew, because we drew what we can build.', 'pumpmedya-sites' ) ),
					pumppress_sites_lead( __( 'A lot of garden design is handed to whichever contractor comes back cheapest, and the detail quietly disappears. We do both halves, so the person who specified the falls on your patio is the person who has to stand in the rain and check them.', 'pumpmedya-sites' ) ),
					pumppress_sites_paragraph( pumppress_sites_text( __( 'Everything is employed labour. No day-rate crews we have never met, no subcontracted planting. The same foreman is on your garden from the dig to the handover.', 'pumpmedya-sites' ) ), 'muted', '' ),
					pumppress_sites_trowel_stats(),
				)
			),
			'48%',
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
				pumppress_sites_eyebrow( __( 'The people', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'Who turns up.', 'pumpmedya-sites' ) ),
				pumppress_sites_trowel_team(),
			)
		),
		'paper'
	),

	pumppress_sites_trowel_moss(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Our promise', 'pumpmedya-sites' ), 'sand' ),
				pumppress_sites_heading( __( 'What you can hold us to.', 'pumpmedya-sites' ) ),
				pumppress_sites_trowel_steps_list(),
				pumppress_sites_trowel_trust( $pumppress_sites_trowel_pills ),
			)
		)
	),

	pumppress_sites_trowel_band(
		__( 'Come and see the stock beds.', 'pumpmedya-sites' ),
		__( 'The yard is open on Saturday mornings if you want to look at paving and plants before you decide.', 'pumpmedya-sites' ),
		__( 'Get in touch', 'pumpmedya-sites' ),
		pumppress_sites_trowel_url( 'contact' )
	),
);

return pumppress_sites_join( $pumppress_sites_trowel_blocks );
