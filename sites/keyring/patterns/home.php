<?php
/**
 * Title: Hartley & Bell home
 * Description: Front page of an estate agent: hero with search shortcuts, recently sold strip, featured properties, valuation card, four reasons, landlords, reviews and a booking band.
 * Categories: pumpmedya-sites
 * Keywords: estate agent, lettings, property, valuation
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_keyring_blocks = array(
	pumppress_sites_keyring_hero(),

	pumppress_sites_keyring_sold_strip(),

	// Featured properties.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_keyring_sechd(
					__( 'Featured', 'pumpmedya-sites' ),
					__( 'New to the market this week.', 'pumpmedya-sites' ),
					pumppress_sites_buttons( array( pumppress_sites_keyring_button( __( 'All properties', 'pumpmedya-sites' ), pumppress_sites_keyring_url( 'properties' ), 'line' ) ), '0' )
				),
				pumppress_sites_keyring_cards( pumppress_sites_keyring_featured(), 4, '14rem' ),
			)
		)
	),

	// Valuation.
	pumppress_sites_section( pumppress_sites_keyring_valuation(), 'surface', false, '', false ),

	// Why Hartley & Bell.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_keyring_sechd( __( 'Why Hartley & Bell', 'pumpmedya-sites' ), __( 'Four reasons sellers and landlords stay.', 'pumpmedya-sites' ) ),
				pumppress_sites_keyring_why(),
			)
		)
	),

	// Landlords.
	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_keyring_image( 'branch.svg', __( 'The Hartley and Bell branch on Wilmslow Road', 'pumpmedya-sites' ), '4/3', '14px' ),
			pumppress_sites_join(
				array(
					pumppress_sites_keyring_intro(
						__( 'Landlords', 'pumpmedya-sites' ),
						__( 'Fully managed, properly managed.', 'pumpmedya-sites' ),
						__( '340 homes, one property manager who knows each of them, and a compliance calendar that never lets a gas certificate lapse. Rent paid on the same day every month.', 'pumpmedya-sites' )
					),
					pumppress_sites_buttons( array( pumppress_sites_keyring_button( __( 'Lettings and management fees', 'pumpmedya-sites' ), pumppress_sites_keyring_url( 'services' ), 'line' ) ), '40' ),
				)
			),
			'50%',
			'center'
		),
		'',
		true,
		'',
		false
	),

	// Reviews.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_keyring_sechd(
					__( 'Reviews', 'pumpmedya-sites' ),
					__( 'What clients say.', 'pumpmedya-sites' ),
					/* translators: 1: rating, 2: number of reviews. */
					pumppress_sites_keyring_p( pumppress_sites_text( sprintf( __( '%1$s out of 5 from %2$s reviews', 'pumpmedya-sites' ), '4.9', '312' ) ), array( 'color' => 'muted', 'family' => 'display', 'fs' => '14px', 'weight' => '600' ) )
				),
				pumppress_sites_keyring_reviews(),
			)
		),
		'surface'
	),

	pumppress_sites_keyring_band( __( 'Ready when you are.', 'pumpmedya-sites' ), __( 'Free valuation, no obligation, within one working day.', 'pumpmedya-sites' ) ),
);

return pumppress_sites_join( $pumppress_sites_keyring_blocks );
