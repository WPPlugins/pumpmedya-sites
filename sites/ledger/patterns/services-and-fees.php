<?php
/**
 * Title: Arden & Rowe services and fees
 * Description: Services page of an accountancy firm: the full fee schedule with what each service includes, then a worked example of a typical annual fee.
 * Categories: pumpmedya-sites
 * Keywords: accountant, services, fees, pricing, schedule
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_ledger_blocks = array(
	pumppress_sites_ledger_page_header(
		__( 'Services and fees', 'pumpmedya-sites' ),
		pumppress_sites_ledger_em(
			/* translators: %s: emphasised words. */
			__( 'The fee schedule, %s', 'pumpmedya-sites' ),
			__( 'in full.', 'pumpmedya-sites' )
		),
		__( 'All fees exclude VAT and are fixed for twelve months in your engagement letter. Monthly fees are collected by direct debit. Nothing on this page is "from"; the number is the number.', 'pumpmedya-sites' )
	),

	pumppress_sites_ledger_section( pumppress_sites_ledger_services_list( 6, true ) ),

	pumppress_sites_ledger_section(
		pumppress_sites_ledger_columns(
			array(
				pumppress_sites_join(
					array(
						pumppress_sites_ledger_intro(
							__( 'Worked example', 'pumpmedya-sites' ),
							__( 'What a typical client pays.', 'pumpmedya-sites' ),
							__( 'A limited company with £480k turnover, four employees and two directors. Your figure will differ; the method will not.', 'pumpmedya-sites' )
						),
						pumppress_sites_buttons( array( pumppress_sites_ledger_button( __( 'Get your own figure', 'pumpmedya-sites' ), pumppress_sites_ledger_url( 'contact' ) ) ), '40' ),
					)
				),
				pumppress_sites_ledger_fee_ledger(),
			),
			array( '50%', '50%' ),
			'32px'
		),
		array(
			'top'  => '0',
			'wrap' => false,
		)
	),
);

return pumppress_sites_join( $pumppress_sites_ledger_blocks );
