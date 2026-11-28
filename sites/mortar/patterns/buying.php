<?php
/**
 * Title: Ridgeway Homes buying
 * Description: Buying page of a house builder: every cost, help with the move, the journey to keys, the full specification and questions.
 * Categories: pumpmedya-sites
 * Keywords: house builder, buying, costs, reservation, specification, faq
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_mortar_costs = array(
	array( '01', __( 'Reservation fee', 'pumpmedya-sites' ), '£1,000', __( 'Refundable for 14 days', 'pumpmedya-sites' ), __( 'Takes the plot off sale for 42 days and fixes the price in writing. It comes off the purchase price at completion, and you get a written reservation form with the plot number, the price and the target completion month on it.', 'pumpmedya-sites' ) ),
	array( '02', __( 'Exchange deposit', 'pumpmedya-sites' ), '10%', __( 'Due at exchange', 'pumpmedya-sites' ), __( 'Exchange happens within 42 days of reservation. Your solicitor holds the deposit; we do not touch it until legal completion. If your lender is slow, we extend rather than release the plot, as long as you keep us informed.', 'pumpmedya-sites' ) ),
	array( '03', __( 'Estate management charge', 'pumpmedya-sites' ), '£186', __( 'A year, per home', 'pumpmedya-sites' ), __( 'Covers the two greens, the orchard, the private drives and the pumping station. Held by a residents company that every owner becomes a member of. The budget is published each January and the charge is capped to CPI for the first five years.', 'pumpmedya-sites' ) ),
	array( '04', __( 'Ground rent', 'pumpmedya-sites' ), __( 'None', 'pumpmedya-sites' ), __( 'All plots are freehold', 'pumpmedya-sites' ), __( 'Every one of the 68 homes is sold freehold. There is no ground rent, no leasehold, no deferred payment and no clause that lets us change either after you buy.', 'pumpmedya-sites' ) ),
	array( '05', __( 'Optional extras', 'pumpmedya-sites' ), __( 'From £0', 'pumpmedya-sites' ), __( 'Choices, not upgrades', 'pumpmedya-sites' ), __( 'Worktops, tiles, flooring, paint colours and the kitchen layout are choices inside the price. Extras are genuinely extra: a second car charger, a garden room base, wardrobes to bedrooms two and three. The price list carries every one of them.', 'pumpmedya-sites' ) ),
	array( '06', __( 'Two year cover', 'pumpmedya-sites' ), __( 'Included', 'pumpmedya-sites' ), __( 'Plus ten year Buildmark', 'pumpmedya-sites' ), __( 'Two years direct with our own team, then eight more under the NHBC Buildmark structural warranty. You report to a person, not a portal, on the number in your home file.', 'pumpmedya-sites' ) ),
);

$pumppress_sites_mortar_rows = array();
foreach ( $pumppress_sites_mortar_costs as $pumppress_sites_mortar_cost ) {
	$pumppress_sites_mortar_rows[] = pumppress_sites_mortar_box(
		pumppress_sites_join(
			array(
				pumppress_sites_mortar_p(
					pumppress_sites_text( $pumppress_sites_mortar_cost[0] ),
					array(
						'color'  => 'accent',
						'px'     => '22px',
						'font'   => 'display',
						'weight' => '500',
					)
				),
				pumppress_sites_mortar_box(
					pumppress_sites_mortar_h( pumppress_sites_text( $pumppress_sites_mortar_cost[1] ), 3, 'green' )
					. "\n\n"
					. pumppress_sites_mortar_p( pumppress_sites_text( $pumppress_sites_mortar_cost[4] ), array( 'color' => 'muted' ) ),
					array( 'gap' => '8px' )
				),
				pumppress_sites_mortar_box(
					pumppress_sites_mortar_p(
						pumppress_sites_text( $pumppress_sites_mortar_cost[2] ),
						array(
							'color'  => 'green',
							'px'     => '24px',
							'font'   => 'display',
							'weight' => '500',
							'align'  => 'right',
							'class'  => 'mortar-fig',
						)
					)
					. "\n\n"
					. pumppress_sites_mortar_p(
						pumppress_sites_text( $pumppress_sites_mortar_cost[3] ),
						array(
							'color'  => 'subtle',
							'px'     => '12px',
							'upper'  => '1',
							'ls'     => '0.12em',
							'align'  => 'right',
							'class'  => 'mortar-fig-unit',
						)
					),
					array(
						'class' => 'mortar-buy-fig',
						'gap'   => '2px',
					)
				),
			)
		),
		array(
			'class'  => 'mortar-buy-row',
			'border' => array(
				'side'  => 'top',
				'color' => 'line',
				'width' => '1px',
			),
			'pad'    => array(
				'top'    => '30px',
				'bottom' => '30px',
			),
		)
	);
}

$pumppress_sites_mortar_blocks = array(
	pumppress_sites_mortar_page_header(
		__( 'Buying', 'pumpmedya-sites' ),
		__( 'Every cost, on one page, before you reserve.', 'pumpmedya-sites' ),
		__( 'What you pay, when you pay it, what is included and what is genuinely extra at Wheatley Rise. If a figure is not on this page, ask us and we will add it.', 'pumpmedya-sites' )
	),

	// The numbers.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro( __( 'The numbers', 'pumpmedya-sites' ), __( 'Six figures that decide whether this works for you.', 'pumpmedya-sites' ) ),
				pumppress_sites_mortar_box(
					implode( "\n\n", $pumppress_sites_mortar_rows ),
					array(
						'class'      => 'mortar-buy',
						'margin_top' => 'var:preset|spacing|40',
						'gap'        => '0',
					)
				),
			)
		)
	),

	// Help with the move.
	pumppress_sites_mortar_green_section(
		pumppress_sites_join(
			array(
				pumppress_sites_mortar_dark_intro(
					__( 'Help with the move', 'pumpmedya-sites' ),
					__( 'Part exchange, assisted move, deposit and stamp duty.', 'pumpmedya-sites' ),
					__( 'Which schemes apply depends on the plot and the release. Sofia checks it against your plot before you reserve, not after.', 'pumpmedya-sites' )
				),
				pumppress_sites_mortar_box( pumppress_sites_mortar_incentives(), array( 'class' => 'mortar-incent' ) ),
			)
		)
	),

	// The journey.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro( __( 'The journey', 'pumpmedya-sites' ), __( 'Six steps from the first email to the keys.', 'pumpmedya-sites' ) ),
				pumppress_sites_mortar_steps(),
			)
		)
	),

	// Specification.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro( __( 'What you get', 'pumpmedya-sites' ), __( 'The full specification, group by group.', 'pumpmedya-sites' ) ),
				pumppress_sites_mortar_spec_sheet(),
			)
		),
		'surface'
	),

	// Questions.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro( __( 'Questions', 'pumpmedya-sites' ), __( 'The six we are asked every week.', 'pumpmedya-sites' ) ),
				pumppress_sites_mortar_faqs(),
			)
		)
	),

	pumppress_sites_mortar_register_band(
		__( 'Get the price list and plot plan.', 'pumpmedya-sites' ),
		__( 'Sent the same day, with the specification and the current release. Then one call, from Sofia, and nothing else unless you ask.', 'pumpmedya-sites' )
	),
);

return pumppress_sites_join( $pumppress_sites_mortar_blocks );
