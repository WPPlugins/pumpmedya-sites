<?php
/**
 * Title: Brightside Dental treatments
 * Description: Treatments page of a private dental practice: every treatment with its starting price and monthly figure, finance, membership plans and questions.
 * Categories: pumpmedya-sites
 * Keywords: dentist, treatments, prices, finance, membership
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_molar_blocks = array(
	pumppress_sites_molar_page_header(
		__( 'Treatments and prices', 'pumpmedya-sites' ),
		__( 'Every price we charge, on one page.', 'pumpmedya-sites' ),
		__( 'Starting prices for a straightforward case. Your written plan may differ, and if it does we tell you why before you agree to anything. Nothing is added at the desk afterwards.', 'pumpmedya-sites' )
	),

	pumppress_sites_section( pumppress_sites_molar_finder() ),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_join(
				array(
					pumppress_sites_molar_eyebrow( __( 'Paying for treatment', 'pumpmedya-sites' ) ),
					pumppress_sites_heading( __( 'Spread it, or pay on the day.', 'pumpmedya-sites' ) ),
					pumppress_sites_lead( __( 'Anything over £500 can go on finance. Twelve months at 0% or twenty-four months at 9.9% APR representative, arranged at reception in about ten minutes. Subject to status. You can settle early at any point and pay no fee for doing so.', 'pumpmedya-sites' ) ),
					pumppress_sites_lead( __( 'We take card, bank transfer and cash. We do not take deposits for examinations, and we do not charge for a consultation about implants or Invisalign.', 'pumpmedya-sites' ) ),
				)
			),
			pumppress_sites_molar_offer_card(),
			'55%',
			'center'
		),
		'surface-soft',
		false,
		'',
		false
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_molar_intro(
					__( 'Membership', 'pumpmedya-sites' ),
					__( 'Or pay monthly and stop counting.', 'pumpmedya-sites' ),
					__( 'Membership covers your routine care and takes a slice off everything else. Cancel with one month\'s notice, no exit fee.', 'pumpmedya-sites' )
				),
				pumppress_sites_molar_plan_cards(),
			)
		)
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_molar_intro(
					__( 'Questions', 'pumpmedya-sites' ),
					__( 'The six we are asked most.', 'pumpmedya-sites' )
				),
				pumppress_sites_molar_faq_list(),
				/* translators: %s: phone number. */
				pumppress_sites_lead( sprintf( __( 'Not answered here? Ring %s and ask Helen. She has heard it before.', 'pumpmedya-sites' ), pumppress_sites_molar_phone() ) ),
			)
		),
		'',
		true
	),

	pumppress_sites_molar_band_book(
		__( 'Get a written plan for £45.', 'pumpmedya-sites' ),
		__( 'Forty minutes with a dentist, X-rays, screening and prices in writing. No treatment on the first visit.', 'pumpmedya-sites' ),
		__( 'Book an examination', 'pumpmedya-sites' )
	),
);

return pumppress_sites_join( $pumppress_sites_molar_blocks );
