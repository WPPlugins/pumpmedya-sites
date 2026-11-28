<?php
/**
 * Title: Arden & Rowe insights
 * Description: Insights page of an accountancy firm: short notes on tax, compliance and growth, each with a date and a topic.
 * Categories: pumpmedya-sites
 * Keywords: accountant, insights, blog, tax notes
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_ledger_cards = array();
foreach ( pumppress_sites_ledger_insights() as $pumppress_sites_ledger_post ) {
	$pumppress_sites_ledger_cards[] = '<!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group">'
		. pumppress_sites_ledger_post( $pumppress_sites_ledger_post )
		. "\n\n" . pumppress_sites_buttons( array( pumppress_sites_ledger_button( __( 'Read the note', 'pumpmedya-sites' ), '#', 'line' ) ), '20' )
		. "</div>\n<!-- /wp:group -->";
}

$pumppress_sites_ledger_blocks = array(
	pumppress_sites_ledger_page_header(
		__( 'Insights', 'pumpmedya-sites' ),
		pumppress_sites_ledger_em(
			/* translators: %s: emphasised words. */
			__( 'Short notes, %s', 'pumpmedya-sites' ),
			__( 'real numbers.', 'pumpmedya-sites' )
		),
		__( 'What we are telling clients this quarter, without the jargon. One page each, updated when the rules change.', 'pumpmedya-sites' )
	),

	pumppress_sites_ledger_section( pumppress_sites_grid( implode( "\n\n", $pumppress_sites_ledger_cards ), 2, '24rem', '', '32px' ) ),
);

return pumppress_sites_join( $pumppress_sites_ledger_blocks );
