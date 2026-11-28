<?php
/**
 * Title: Arden & Rowe home
 * Description: Front page of an accountancy firm: hero with a worked fee ledger, three promises, services and fees, partners, client quotes, insights and a switching band.
 * Categories: pumpmedya-sites
 * Keywords: accountant, accountancy, fees, tax, bookkeeping
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_ledger_proof = array();
foreach (
	array(
		array( '420', __( 'clients', 'pumpmedya-sites' ) ),
		array( pumppress_sites_ledger_years(), __( 'years in Manchester', 'pumpmedya-sites' ) ),
		array( '0', __( 'missed filing deadlines in 2025', 'pumpmedya-sites' ) ),
	) as $pumppress_sites_ledger_item
) {
	$pumppress_sites_ledger_proof[] = pumppress_sites_ledger_p(
		'<strong>' . pumppress_sites_text( $pumppress_sites_ledger_item[0] ) . '</strong> ' . pumppress_sites_text( $pumppress_sites_ledger_item[1] ),
		array(
			'color' => 'subtle',
			'class' => 'ledger-proof',
			'css'   => array( 'fontSize' => '14px' ),
		)
	);
}

$pumppress_sites_ledger_hero_text = pumppress_sites_join(
	array(
		pumppress_sites_ledger_eyebrow( __( 'Chartered accountants · Manchester', 'pumpmedya-sites' ) ),
		pumppress_sites_ledger_heading(
			pumppress_sites_ledger_em(
				/* translators: %s: emphasised words. */
				__( 'Accountants who publish %s and answer the phone.', 'pumpmedya-sites' ),
				__( 'their fees', 'pumpmedya-sites' )
			),
			1
		),
		pumppress_sites_lead( __( 'Fixed monthly fees for owner-managed businesses, a named accountant who knows your numbers, and every deadline tracked for you. No hourly billing, no surprises in March.', 'pumpmedya-sites' ) ),
		pumppress_sites_buttons(
			array(
				pumppress_sites_ledger_button( __( 'Book a free first meeting', 'pumpmedya-sites' ), pumppress_sites_ledger_url( 'contact' ) ),
				pumppress_sites_ledger_button( __( 'See services and fees', 'pumpmedya-sites' ), pumppress_sites_ledger_url( 'services-and-fees' ), 'line' ),
			),
			'50'
		),
		'<!-- wp:group {"style":{"spacing":{"blockGap":"22px","margin":{"top":"28px"}}},"layout":{"type":"flex","flexWrap":"wrap"}} -->' . "\n"
			. '<div class="wp-block-group" style="margin-top:28px">' . implode( "\n\n", $pumppress_sites_ledger_proof ) . "</div>\n<!-- /wp:group -->",
	)
);

$pumppress_sites_ledger_promises = array();
foreach (
	array(
		array( __( 'Fees in writing, in advance.', 'pumpmedya-sites' ), __( 'Every service has a published price. The engagement letter matches the website, and the invoice matches the letter.', 'pumpmedya-sites' ) ),
		array( __( 'A named accountant.', 'pumpmedya-sites' ), __( 'You are assigned to a person, not a team inbox. They know your year end, your software and your plans.', 'pumpmedya-sites' ) ),
		array( __( 'Deadlines are our job.', 'pumpmedya-sites' ), __( 'We hold the calendar. You hear from us six weeks before anything is due, with what we need from you.', 'pumpmedya-sites' ) ),
	) as $pumppress_sites_ledger_promise
) {
	$pumppress_sites_ledger_promises[] = '<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group">'
		. pumppress_sites_ledger_p(
			pumppress_sites_text( $pumppress_sites_ledger_promise[0] ),
			array(
				'family' => 'display',
				'css'    => array(
					'fontSize'   => '22px',
					'fontWeight' => '500',
					'lineHeight' => '1.2',
				),
			)
		) . "\n\n"
		. pumppress_sites_paragraph( pumppress_sites_text( $pumppress_sites_ledger_promise[1] ) )
		. "</div>\n<!-- /wp:group -->";
}

$pumppress_sites_ledger_posts = pumppress_sites_ledger_insights();

$pumppress_sites_ledger_side = array();
foreach ( array_slice( $pumppress_sites_ledger_posts, 1 ) as $pumppress_sites_ledger_post ) {
	$pumppress_sites_ledger_side[] = '<!-- wp:group {"style":{"border":{"bottom":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"18px","bottom":"18px"},"blockGap":"6px"}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-style:solid;border-bottom-width:1px;padding-top:18px;padding-bottom:18px">'
		. pumppress_sites_ledger_post( $pumppress_sites_ledger_post, '20px', false, pumppress_sites_ledger_url( 'insights' ) )
		. "</div>\n<!-- /wp:group -->";
}

$pumppress_sites_ledger_blocks = array(
	pumppress_sites_ledger_section(
		pumppress_sites_ledger_columns(
			array(
				$pumppress_sites_ledger_hero_text,
				pumppress_sites_ledger_fee_ledger(),
			),
			array( '55%', '45%' ),
			'var:preset|spacing|60',
			'center'
		),
		array(
			'background' => 'base',
			'line_end'   => true,
			'wrap'       => false,
		)
	),

	pumppress_sites_ledger_section(
		pumppress_sites_grid( implode( "\n\n", $pumppress_sites_ledger_promises ), 3, '16rem', '', '32px' ),
		array(
			'top'    => '40px',
			'bottom' => '40px',
		)
	),

	pumppress_sites_ledger_section(
		pumppress_sites_join(
			array(
				pumppress_sites_ledger_intro( __( 'Services and fees', 'pumpmedya-sites' ), __( 'What we do, and what it costs.', 'pumpmedya-sites' ) ),
				pumppress_sites_ledger_services_list( 4 ),
				pumppress_sites_buttons( array( pumppress_sites_ledger_button( __( 'All services and fees', 'pumpmedya-sites' ), pumppress_sites_ledger_url( 'services-and-fees' ), 'line' ) ), '40' ),
			)
		),
		array(
			'background' => 'base',
			'line_top'   => true,
		)
	),

	pumppress_sites_ledger_section(
		pumppress_sites_join(
			array(
				pumppress_sites_ledger_intro( __( 'Partners', 'pumpmedya-sites' ), __( 'Who you will be dealing with.', 'pumpmedya-sites' ) ),
				pumppress_sites_ledger_people(),
			)
		)
	),

	pumppress_sites_ledger_quotes(),

	pumppress_sites_ledger_section(
		pumppress_sites_join(
			array(
				pumppress_sites_ledger_intro( __( 'Insights', 'pumpmedya-sites' ), __( 'What we are telling clients this quarter.', 'pumpmedya-sites' ) ),
				'<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->' . "\n"
					. '<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--50)">'
					. pumppress_sites_ledger_columns(
						array(
							'<!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"default"}} -->' . "\n" . '<div class="wp-block-group">' . pumppress_sites_ledger_post( $pumppress_sites_ledger_posts[0], '26px', true, pumppress_sites_ledger_url( 'insights' ) ) . "</div>\n<!-- /wp:group -->",
							'<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->' . "\n"
								. '<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px">' . implode( "\n\n", $pumppress_sites_ledger_side ) . "</div>\n<!-- /wp:group -->",
						),
						array( '56%', '44%' ),
						'32px',
						'top',
						false
					)
					. "</div>\n<!-- /wp:group -->",
			)
		)
	),

	pumppress_sites_ledger_band( __( 'Thinking of switching?', 'pumpmedya-sites' ), __( 'We handle the handover with your current accountant. Most clients are moved within two weeks.', 'pumpmedya-sites' ) ),
);

return pumppress_sites_join( $pumppress_sites_ledger_blocks );
