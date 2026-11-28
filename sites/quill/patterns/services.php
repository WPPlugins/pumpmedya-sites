<?php
/**
 * Title: Quill services
 * Description: Services and fees page of a high street law firm: six services with their fixed fees and steps, a conveyancing quote, questions and a call band.
 * Categories: pumpmedya-sites
 * Keywords: law firm, services, fees, conveyancing, wills, probate
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_quill_rows = array();
foreach ( pumppress_sites_quill_services() as $pumppress_sites_quill_service ) {
	$pumppress_sites_quill_points = array();
	foreach ( $pumppress_sites_quill_service['points'] as $pumppress_sites_quill_point ) {
		$pumppress_sites_quill_points[] = "<!-- wp:list-item -->\n<li>" . pumppress_sites_text( $pumppress_sites_quill_point ) . "</li>\n<!-- /wp:list-item -->";
	}

	$pumppress_sites_quill_steps = array();
	foreach ( $pumppress_sites_quill_service['steps'] as $pumppress_sites_quill_step ) {
		$pumppress_sites_quill_steps[] = $pumppress_sites_quill_step;
	}

	$pumppress_sites_quill_left = pumppress_sites_join(
		array(
			pumppress_sites_quill_p( pumppress_sites_text( $pumppress_sites_quill_service['question'] ), array( 'color' => 'subtle', 'px' => '13px', 'ls' => '0.14em', 'upper' => true ) ),
			pumppress_sites_quill_h( pumppress_sites_text( $pumppress_sites_quill_service['title'] ), 2, array( 'px' => 'clamp(1.625rem, 2.5vw, 2.25rem)' ) ),
			pumppress_sites_paragraph( pumppress_sites_text( $pumppress_sites_quill_service['blurb'] ), 'muted', 'medium' ),
			'<!-- wp:list {"className":"quill-points","textColor":"muted","fontSize":"small"} -->' . "\n"
				. '<ul class="wp-block-list quill-points has-muted-color has-text-color has-small-font-size">' . implode( "\n\n", $pumppress_sites_quill_points ) . "</ul>\n<!-- /wp:list -->",
			pumppress_sites_quill_mini(
				$pumppress_sites_quill_steps
			),
		)
	);

	$pumppress_sites_quill_fee = pumppress_sites_quill_group(
		pumppress_sites_join(
			array(
				pumppress_sites_quill_p( pumppress_sites_text( $pumppress_sites_quill_service['from'] ), array( 'color' => 'accent', 'px' => '34px', 'lh' => '1.1', 'display' => true ) ),
				pumppress_sites_paragraph( pumppress_sites_text( $pumppress_sites_quill_service['basis'] ), 'muted', 'small' ),
				pumppress_sites_buttons( array( pumppress_sites_quill_button( __( 'Ask about this', 'pumpmedya-sites' ), pumppress_sites_quill_url( 'contact' ) ) ), '20' ),
			)
		),
		array(
			'bg'     => 'surface',
			'border' => array( 'all' => array( '1px', 'solid', 'hair' ) ),
			'pad'    => array(
				'top'    => '20px',
				'right'  => '22px',
				'bottom' => '20px',
				'left'   => '22px',
			),
			'gap'    => '6px',
		)
	);

	$pumppress_sites_quill_rows[] = pumppress_sites_quill_group(
		pumppress_sites_columns( $pumppress_sites_quill_left, $pumppress_sites_quill_fee, '72%' ),
		array(
			'class'  => 'quill-svc',
			'border' => array( 'top' => array( '1px', 'solid', 'hair' ) ),
			'pad'    => array(
				'top'    => '34px',
				'bottom' => '34px',
			),
			'anchor' => $pumppress_sites_quill_service['slug'],
		)
	);
}

$pumppress_sites_quill_blocks = array(
	pumppress_sites_quill_page_header(
		__( 'Services and fees', 'pumpmedya-sites' ),
		pumppress_sites_quill_title_html( __( 'What we do, what it costs,', 'pumpmedya-sites' ), __( 'and when you pay.', 'pumpmedya-sites' ) ),
		__( 'Every figure below is a real starting price, not a teaser. VAT at 20 per cent and any payments we make on your behalf are shown separately, and both appear in full on your written quote.', 'pumpmedya-sites' )
	),

	pumppress_sites_section( implode( "\n\n", $pumppress_sites_quill_rows ) ),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_join(
				array(
					pumppress_sites_quill_intro(
						__( 'Conveyancing calculator', 'pumpmedya-sites' ),
						__( 'Your move, priced to the pound.', 'pumpmedya-sites' ),
						__( 'Set the price and the tenure and you will see our fixed fee, the VAT, the searches, the Land Registry fee and the stamp duty you will owe. Nothing here is an estimate we later revise upwards.', 'pumpmedya-sites' )
					),
					pumppress_sites_lead( __( 'Selling as well as buying? Choose that and the fee covers both files, which is cheaper than instructing two firms and far easier to chase.', 'pumpmedya-sites' ) ),
				)
			),
			pumppress_sites_quill_fee_card(),
			'48%'
		),
		'surface',
		false,
		'',
		false
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_quill_eyebrow( __( 'Questions', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'The things people ask before they instruct us.', 'pumpmedya-sites' ) ),
				pumppress_sites_quill_faqs(),
			)
		)
	),

	pumppress_sites_quill_band(
		__( 'Not sure which of these you need?', 'pumpmedya-sites' ),
		__( 'Describe it in your own words. Sorting out which area of law it falls into is our job, not yours.', 'pumpmedya-sites' ),
		array( pumppress_sites_quill_button( pumppress_sites_quill_phone(), pumppress_sites_quill_phone_href(), 'paper' ) )
	),
);

return pumppress_sites_join( $pumppress_sites_quill_blocks );
