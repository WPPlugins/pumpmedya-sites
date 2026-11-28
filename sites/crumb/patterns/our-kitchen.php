<?php
/**
 * Title: Little Oven Bakery our kitchen
 * Description: About page of a cake maker: the kitchen, numbers, the team and how allergies are handled.
 * Categories: pumpmedya-sites
 * Keywords: bakery, about, team, allergens, kitchen
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_crumb_hours = pumppress_sites_crumb_hours();

$pumppress_sites_crumb_blocks = array(
	pumppress_sites_crumb_page_header(
		__( 'Our kitchen', 'pumpmedya-sites' ),
		__( 'Two ovens, three bakers, one shop on North Street.', 'pumpmedya-sites' ),
		__( 'Ruth opened Little Oven Bakery in 2016 after eight years in hotel pastry sections. The shop still bakes everything on site, in batches small enough that one person can watch them.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_crumb_image( 'kitchen.svg', __( 'The bakery kitchen bench first thing in the morning', 'pumpmedya-sites' ), '4/3', '24px' ),
			pumppress_sites_join(
				array(
					pumppress_sites_heading( __( 'Made the morning you collect it.', 'pumpmedya-sites' ) ),
					pumppress_sites_lead( __( 'Sponges go in at half five, buttercream is whipped at eight, and decorating runs until the last collection. Nothing is frozen and nothing is bought in, which is why the list is shorter than a supermarket counter and why the dates matter.', 'pumpmedya-sites' ) ),
					pumppress_sites_paragraph( pumppress_sites_text( __( 'We turn work away when the day is full rather than rush a cake through. If we cannot do your date we will say so straight away and point you at somebody who can.', 'pumpmedya-sites' ) ), 'muted', '' ),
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

	pumppress_sites_section( pumppress_sites_crumb_stats(), '', true ),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'The team', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'Three people, and you will meet all of them.', 'pumpmedya-sites' ) ),
				pumppress_sites_crumb_team(),
			)
		),
		'surface'
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_join(
				array(
					pumppress_sites_heading( __( 'Allergies are handled properly, not hopefully.', 'pumpmedya-sites' ) ),
					pumppress_sites_lead( __( 'Nut free orders are baked first thing on a cleaned down bench with separate tins and piping bags. Every order leaves with a printed allergen sheet, and the full table is on the cakes page.', 'pumpmedya-sites' ) ),
					pumppress_sites_crumb_checks(
						array(
							__( 'Food hygiene rating 5', 'pumpmedya-sites' ),
							__( 'Registered with Bristol City Council', 'pumpmedya-sites' ),
							__( 'Level 3 allergen trained', 'pumpmedya-sites' ),
							__( 'Allergen sheet in every box, kept on file for two years', 'pumpmedya-sites' ),
						)
					),
					pumppress_sites_buttons( array( pumppress_sites_crumb_button( __( 'Read the allergen table', 'pumpmedya-sites' ), pumppress_sites_crumb_url( 'cakes-and-prices' ) . '#allergens', 'line' ) ), '40' ),
				)
			),
			pumppress_sites_crumb_image( 'counter.svg', __( "The bakery counter with the day's bakes on trays", 'pumpmedya-sites' ), '4/3', '24px' ),
			'50%',
			'center'
		),
		'',
		false,
		'',
		false
	),

	pumppress_sites_crumb_band(
		__( 'Come and try something.', 'pumpmedya-sites' ),
		sprintf(
			/* translators: 1: weekday range, 2: opening times. */
			__( 'The counter is open %1$s, %2$s and Saturday mornings. Wedding tastings are booked in for Thursdays.', 'pumpmedya-sites' ),
			$pumppress_sites_crumb_hours[0][0],
			$pumppress_sites_crumb_hours[0][1]
		),
		__( 'Find us and order', 'pumpmedya-sites' ),
		pumppress_sites_crumb_url( 'order-and-find-us' )
	),
);

return pumppress_sites_join( $pumppress_sites_crumb_blocks );
