<?php
/**
 * Title: Brightside Dental home
 * Description: Front page of a private dental practice: hero with a booking bar, the first visit, treatments with prices and monthly figures, a smile case, nervous patient promises, clinicians and reviews.
 * Categories: pumpmedya-sites
 * Keywords: dentist, dental, home, treatments, prices
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_molar_blocks = array(
	pumppress_sites_molar_hero(),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_join(
				array(
					pumppress_sites_molar_eyebrow( __( 'Start here', 'pumpmedya-sites' ) ),
					pumppress_sites_heading( __( 'Forty minutes, £45, and nothing drilled.', 'pumpmedya-sites' ) ),
					pumppress_sites_lead( __( 'The first appointment is an examination, not treatment. X-rays if you need them, gum measurements, photographs and an oral cancer screening. You leave with a written plan and go home to think about it.', 'pumpmedya-sites' ) ),
					pumppress_sites_molar_steps_grid(),
				)
			),
			pumppress_sites_molar_offer_card(),
			'58%',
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
				pumppress_sites_molar_intro(
					__( 'Treatments and prices', 'pumpmedya-sites' ),
					__( 'Every treatment, with the monthly figure straight away.', 'pumpmedya-sites' ),
					__( 'Prices are starting points for a straightforward case. Treatments over £500 can be spread over 12 months at 0% or 24 months at 9.9% APR representative.', 'pumpmedya-sites' )
				),
				pumppress_sites_molar_finder(),
			)
		),
		'surface-soft'
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_molar_intro(
					__( 'Smile gallery', 'pumpmedya-sites' ),
					__( 'Our own patients, our own photographs.', 'pumpmedya-sites' ),
					__( 'Same camera, same lighting, no retouching. Each case shows what was done, how long it took and what the patient paid.', 'pumpmedya-sites' )
				),
				pumppress_sites_molar_smile_case( 0 ),
				pumppress_sites_molar_buttons( array( pumppress_sites_molar_button( __( 'See the full gallery', 'pumpmedya-sites' ), pumppress_sites_molar_url( 'smile-gallery' ), 'line' ) ), '50' ),
			)
		)
	),

	pumppress_sites_molar_ink_section(
		pumppress_sites_join(
			array(
				pumppress_sites_molar_intro(
					__( 'Nervous patients', 'pumpmedya-sites' ),
					__( 'Six things we promise if the dentist frightens you.', 'pumpmedya-sites' ),
					__( 'About one in four of our new patients has avoided a dentist for more than five years. Nobody here is going to make you feel bad about it.', 'pumpmedya-sites' ),
					'on-ink'
				),
				pumppress_sites_molar_promise_tiles(),
			)
		)
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_molar_intro(
					__( 'The clinicians', 'pumpmedya-sites' ),
					__( 'Every name, every GDC number.', 'pumpmedya-sites' ),
					__( 'You are booked with a named clinician and you see the same one each visit unless you ask otherwise.', 'pumpmedya-sites' )
				),
				pumppress_sites_molar_team_grid( 3 ),
				pumppress_sites_molar_buttons( array( pumppress_sites_molar_button( __( 'Meet the whole team', 'pumpmedya-sites' ), pumppress_sites_molar_url( 'about' ), 'line' ) ), '50' ),
			)
		)
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_molar_intro(
					__( 'Reviews', 'pumpmedya-sites' ),
					__( '4.9 out of 5 from 512 reviews.', 'pumpmedya-sites' )
				),
				pumppress_sites_molar_review_cards(),
			)
		),
		'surface-soft'
	),

	pumppress_sites_molar_band_book(
		__( 'Book the £45 examination.', 'pumpmedya-sites' ),
		/* translators: %s: emergency phone number. */
		sprintf( __( 'Evenings until 19:00 and Saturday mornings. In pain today? Call %s before 10:00.', 'pumpmedya-sites' ), pumppress_sites_molar_emergency() ),
		__( 'Book online', 'pumpmedya-sites' )
	),
);

return pumppress_sites_join( $pumppress_sites_molar_blocks );
