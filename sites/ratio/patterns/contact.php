<?php
/**
 * Title: Northline Accounting contact
 * Description: Contact page of an online accountancy practice: a call and email card, contact details, a map placeholder and the dates worth knowing.
 * Categories: pumpmedya-sites
 * Keywords: accountant, contact, phone, email, map
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_ratio_card = pumppress_sites_ratio_group(
	pumppress_sites_ratio_h( pumppress_sites_text( __( 'Start switching', 'pumpmedya-sites' ) ), 3 ) . "\n\n"
	. pumppress_sites_ratio_p( pumppress_sites_text( __( 'One reply from a named accountant, inside one working day. No sales sequence, no shared data.', 'pumpmedya-sites' ) ), array( 'color' => 'muted' ) ) . "\n\n"
	. pumppress_sites_buttons(
		array(
			pumppress_sites_ratio_button( __( 'Send and start switching', 'pumpmedya-sites' ), 'mailto:' . pumppress_sites_ratio_email() ),
			pumppress_sites_ratio_button( pumppress_sites_ratio_phone(), pumppress_sites_ratio_phone_href(), 'line' ),
		),
		'30'
	),
	array(
		'class'  => 'ratio-contact-card',
		'bg'     => 'base',
		'border' => array( 'all' => array( '1px', 'solid', 'line' ) ),
		'radius' => '14px',
		'pad'    => array(
			'top'    => '28px',
			'right'  => '28px',
			'bottom' => '28px',
			'left'   => '28px',
		),
		'gap'    => '14px',
	)
);

$pumppress_sites_ratio_rows = array();
foreach (
	array(
		array( __( 'Phone', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_ratio_phone_href() ) . '">' . pumppress_sites_text( pumppress_sites_ratio_phone() ) . '</a>' ),
		array( __( 'Email', 'pumpmedya-sites' ), '<a href="mailto:' . esc_attr( pumppress_sites_ratio_email() ) . '">' . pumppress_sites_text( pumppress_sites_ratio_email() ) . '</a>' ),
		array( __( 'Office', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Floor 3, Ducie House, 37 Ducie Street, Manchester M1 2JW', 'pumpmedya-sites' ) ) ),
		array( __( 'Hours', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Mon to Fri 09:00 to 17:30. Messages answered inside one working day.', 'pumpmedya-sites' ) ) ),
		array( __( 'Regulation', 'pumpmedya-sites' ), pumppress_sites_text( implode( '. ', pumppress_sites_ratio_registrations() ) ) ),
	) as $pumppress_sites_ratio_row
) {
	$pumppress_sites_ratio_rows[] = pumppress_sites_ratio_group(
		pumppress_sites_ratio_p( pumppress_sites_text( $pumppress_sites_ratio_row[0] ), array( 'color' => 'subtle', 'px' => '12px', 'weight' => '600', 'ls' => '0.12em', 'upper' => true ) ) . "\n\n"
		. pumppress_sites_ratio_p( $pumppress_sites_ratio_row[1], array( 'class' => 'ratio-contact-value' ) ),
		array(
			'border' => array( 'bottom' => array( '1px', 'solid', 'line' ) ),
			'pad'    => array(
				'top'    => '18px',
				'right'  => '22px',
				'bottom' => '18px',
				'left'   => '22px',
			),
			'gap'    => '5px',
		)
	);
}

$pumppress_sites_ratio_list = pumppress_sites_ratio_group(
	implode( "\n\n", $pumppress_sites_ratio_rows ),
	array(
		'class'  => 'ratio-contact-list',
		'bg'     => 'base',
		'border' => array( 'all' => array( '1px', 'solid', 'line' ) ),
		'radius' => '14px',
		'gap'    => '0',
	)
);

$pumppress_sites_ratio_map = '<!-- wp:group {"style":{"dimensions":{"minHeight":"260px"},"border":{"width":"1.5px","style":"dashed","color":"var:preset|color|line-strong","radius":"14px"},"spacing":{"margin":{"top":"18px"}}},"backgroundColor":"surface","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->' . "\n"
	. '<div class="wp-block-group has-border-color has-surface-background-color has-background" style="border-color:var(--wp--preset--color--line-strong);border-style:dashed;border-width:1.5px;border-radius:14px;margin-top:18px;min-height:260px">'
	. pumppress_sites_ratio_p( pumppress_sites_text( __( 'Google Map embed goes here', 'pumpmedya-sites' ) ), array( 'color' => 'subtle', 'size' => 'x-small', 'ls' => '0.12em', 'upper' => true ) )
	. "</div>\n<!-- /wp:group -->";

$pumppress_sites_ratio_blocks = array(
	pumppress_sites_ratio_page_header(
		__( 'Contact', 'pumpmedya-sites' ),
		__( 'Tell us where the books are, not where they should be.', 'pumpmedya-sites' ),
		__( 'Overdue filings and a year of unreconciled transactions are a normal first week here. Send the form and a named accountant replies inside one working day.', 'pumpmedya-sites' )
	),

	pumppress_sites_ratio_section(
		pumppress_sites_ratio_columns(
			array(
				$pumppress_sites_ratio_card,
				$pumppress_sites_ratio_list . "\n\n" . $pumppress_sites_ratio_map,
			),
			array( '57.5%', '42.5%' ),
			'clamp(28px, 5vw, 56px)',
			'top',
			false
		)
	),

	pumppress_sites_ratio_section(
		pumppress_sites_join(
			array(
				pumppress_sites_ratio_intro( __( 'Before you go', 'pumpmedya-sites' ), __( 'These are the dates worth knowing.', 'pumpmedya-sites' ), __( 'If one of them is close and you have no accountant, say so in the form and we will move you to the front of the queue.', 'pumpmedya-sites' ) ),
				pumppress_sites_ratio_deadline_list(),
			)
		),
		array(
			'background' => 'surface',
			'line_top'   => true,
			'line_end'   => true,
			'anchor'     => 'deadlines',
		)
	),
);

return pumppress_sites_join( $pumppress_sites_ratio_blocks );
