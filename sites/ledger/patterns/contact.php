<?php
/**
 * Title: Arden & Rowe contact
 * Description: Contact page of an accountancy firm: a free first meeting request, phone, email, office and hours, and a map placeholder.
 * Categories: pumpmedya-sites
 * Keywords: accountant, contact, first meeting, office
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

/* translators: %s: phone number. */
$pumppress_sites_ledger_call = sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_ledger_phone() );

$pumppress_sites_ledger_request = '<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|accent","style":"solid","width":"3px"},"right":{"color":"var:preset|color|line","style":"solid","width":"1px"},"bottom":{"color":"var:preset|color|line","style":"solid","width":"1px"},"left":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"28px","bottom":"28px","left":"28px","right":"28px"},"blockGap":"14px"}},"backgroundColor":"base","layout":{"type":"default"}} -->' . "\n"
	. '<div class="wp-block-group has-base-background-color has-background" style="border-top-color:var(--wp--preset--color--accent);border-top-style:solid;border-top-width:3px;border-right-color:var(--wp--preset--color--line);border-right-style:solid;border-right-width:1px;border-bottom-color:var(--wp--preset--color--line);border-bottom-style:solid;border-bottom-width:1px;border-left-color:var(--wp--preset--color--line);border-left-style:solid;border-left-width:1px;padding-top:28px;padding-right:28px;padding-bottom:28px;padding-left:28px">'
	. pumppress_sites_join(
		array(
			pumppress_sites_ledger_heading( pumppress_sites_text( __( 'Request a free first meeting', 'pumpmedya-sites' ) ), 3 ),
			pumppress_sites_ledger_p(
				pumppress_sites_text( __( 'What would you like to talk about?', 'pumpmedya-sites' ) ),
				array(
					'color'  => 'muted',
					'family' => 'mono',
					'css'    => array(
						'fontSize'      => '12px',
						'letterSpacing' => '0.1em',
						'textTransform' => 'uppercase',
					),
				)
			),
			pumppress_sites_paragraph( pumppress_sites_text( __( 'Switching accountant · Starting a company · Self assessment · VAT and bookkeeping · Payroll · Planning or advisory', 'pumpmedya-sites' ) ), 'contrast', 'medium' ),
			pumppress_sites_ledger_p(
				pumppress_sites_text( __( 'Anything we should know first?', 'pumpmedya-sites' ) ),
				array(
					'color'  => 'muted',
					'family' => 'mono',
					'css'    => array(
						'fontSize'      => '12px',
						'letterSpacing' => '0.1em',
						'textTransform' => 'uppercase',
					),
				)
			),
			pumppress_sites_paragraph( pumppress_sites_text( __( 'Turnover, year end, current software, deadlines', 'pumpmedya-sites' ) ), 'contrast', 'medium' ),
			pumppress_sites_buttons(
				array(
					pumppress_sites_ledger_button( __( 'Email a partner', 'pumpmedya-sites' ), 'mailto:' . pumppress_sites_ledger_email() ),
					pumppress_sites_ledger_button( $pumppress_sites_ledger_call, pumppress_sites_ledger_phone_href(), 'line' ),
				),
				'30'
			),
			pumppress_sites_paragraph( pumppress_sites_text( __( 'A partner replies within one working day. The first meeting is free and carries no obligation.', 'pumpmedya-sites' ) ), 'subtle', 'x-small' ),
		)
	)
	. "</div>\n<!-- /wp:group -->";

$pumppress_sites_ledger_details = array(
	pumppress_sites_ledger_detail( __( 'Phone', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_ledger_phone_href() ) . '">' . pumppress_sites_text( pumppress_sites_ledger_phone() ) . '</a>' ),
	pumppress_sites_ledger_detail( __( 'Email', 'pumpmedya-sites' ), '<a href="mailto:' . esc_attr( pumppress_sites_ledger_email() ) . '">' . pumppress_sites_text( pumppress_sites_ledger_email() ) . '</a>' ),
	pumppress_sites_ledger_detail( __( 'Office', 'pumpmedya-sites' ), pumppress_sites_text( __( '3rd Floor, 44 Peter Street, Manchester M2 5GP', 'pumpmedya-sites' ) ) ),
	pumppress_sites_ledger_detail( __( 'Hours', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Monday to Friday, 8:30 to 17:30', 'pumpmedya-sites' ) ) ),
);

$pumppress_sites_ledger_map = '<!-- wp:group {"style":{"dimensions":{"minHeight":"280px"},"border":{"width":"1px","style":"dashed","color":"var:preset|color|line"},"spacing":{"margin":{"top":"24px"}}},"backgroundColor":"base","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->' . "\n"
	. '<div class="wp-block-group has-border-color has-base-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:dashed;border-width:1px;margin-top:24px;min-height:280px">'
	. pumppress_sites_ledger_p(
		pumppress_sites_text( __( 'Google Map embed goes here', 'pumpmedya-sites' ) ),
		array(
			'color'  => 'subtle',
			'family' => 'mono',
			'css'    => array(
				'fontSize'      => '12px',
				'letterSpacing' => '0.1em',
				'textTransform' => 'uppercase',
			),
		)
	)
	. "</div>\n<!-- /wp:group -->";

$pumppress_sites_ledger_blocks = array(
	pumppress_sites_ledger_page_header(
		__( 'Contact', 'pumpmedya-sites' ),
		pumppress_sites_ledger_em(
			/* translators: %s: emphasised words. */
			__( 'A free first meeting, %s', 'pumpmedya-sites' ),
			__( 'no obligation.', 'pumpmedya-sites' )
		),
		__( 'Tell us about the business and what is bothering you. A partner comes back within one working day with a time and, usually, a fee.', 'pumpmedya-sites' )
	),

	pumppress_sites_ledger_section(
		pumppress_sites_ledger_columns(
			array(
				$pumppress_sites_ledger_request,
				pumppress_sites_join(
					array(
						pumppress_sites_heading( __( 'Or call the office.', 'pumpmedya-sites' ) ),
						'<!-- wp:group {"className":"ledger-details","style":{"spacing":{"blockGap":"16px","margin":{"top":"24px"}}},"layout":{"type":"default"}} -->' . "\n"
							. '<div class="wp-block-group ledger-details" style="margin-top:24px">' . implode( "\n\n", $pumppress_sites_ledger_details ) . "</div>\n<!-- /wp:group -->",
						$pumppress_sites_ledger_map,
					)
				),
			),
			array( '50%', '50%' ),
			'var:preset|spacing|60'
		),
		array( 'wrap' => false )
	),
);

return pumppress_sites_join( $pumppress_sites_ledger_blocks );
