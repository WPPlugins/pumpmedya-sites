<?php
/**
 * Title: Arden & Rowe about
 * Description: About page of an accountancy firm: why it was founded, how it works, credentials and the partners.
 * Categories: pumpmedya-sites
 * Keywords: accountant, about, partners, team
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_ledger_badges = array();
foreach ( pumppress_sites_ledger_badges() as $pumppress_sites_ledger_badge ) {
	$pumppress_sites_ledger_badges[] = pumppress_sites_paragraph( '· ' . pumppress_sites_text( $pumppress_sites_ledger_badge ), 'muted', 'small' );
}

$pumppress_sites_ledger_blocks = array(
	pumppress_sites_ledger_page_header(
		__( 'About the firm', 'pumpmedya-sites' ),
		pumppress_sites_ledger_em(
			/* translators: %s: emphasised word. */
			__( 'Founded on one %s', 'pumpmedya-sites' ),
			__( 'irritation.', 'pumpmedya-sites' )
		),
		__( 'Claire Arden and Daniel Rowe left larger firms in 2011 because they were tired of watching owners pay for time rather than answers. So the firm publishes its fees, assigns a named accountant, and never bills for a phone call.', 'pumpmedya-sites' )
	),

	pumppress_sites_ledger_section(
		pumppress_sites_ledger_columns(
			array(
				pumppress_sites_image( 'ledger', 'office.svg', __( 'The office on Peter Street', 'pumpmedya-sites' ), '4/3' ),
				pumppress_sites_join(
					array(
						pumppress_sites_heading( __( 'How we work.', 'pumpmedya-sites' ) ),
						pumppress_sites_lead( __( 'Every client has a compliance calendar we own, a quarterly review with real figures, and a partner who can be reached the same day. We use Xero throughout, so your numbers are live rather than a year old.', 'pumpmedya-sites' ) ),
						'<!-- wp:group {"style":{"spacing":{"blockGap":"8px","margin":{"top":"20px"}}},"layout":{"type":"default"}} -->' . "\n"
							. '<div class="wp-block-group" style="margin-top:20px">' . implode( "\n\n", $pumppress_sites_ledger_badges ) . "</div>\n<!-- /wp:group -->",
					)
				),
			),
			array( '50%', '50%' ),
			'32px',
			'center'
		),
		array( 'wrap' => false )
	),

	pumppress_sites_ledger_section(
		pumppress_sites_join(
			array(
				pumppress_sites_ledger_intro( __( 'People', 'pumpmedya-sites' ), __( 'The partners and the person who keeps them honest.', 'pumpmedya-sites' ) ),
				pumppress_sites_ledger_people(),
			)
		),
		array( 'top' => '0' )
	),

	pumppress_sites_ledger_band( __( 'Meet a partner, not a salesperson.', 'pumpmedya-sites' ), __( 'First meeting free, at our office or on a call.', 'pumpmedya-sites' ) ),
);

return pumppress_sites_join( $pumppress_sites_ledger_blocks );
