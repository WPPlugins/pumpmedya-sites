<?php
/**
 * Title: Quill home
 * Description: Front page of a high street law firm: one question with six answers, the promises, a fixed fee conveyancing quote, what happens next, the solicitors, client reviews and a call band.
 * Categories: pumpmedya-sites
 * Keywords: law firm, solicitors, conveyancing, fixed fee, family law
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_quill_tiles = array();
foreach ( pumppress_sites_quill_services() as $pumppress_sites_quill_service ) {
	$pumppress_sites_quill_link = pumppress_sites_quill_url( 'services' ) . '#' . $pumppress_sites_quill_service['slug'];

	$pumppress_sites_quill_tiles[] = pumppress_sites_quill_group(
		pumppress_sites_join(
			array(
				pumppress_sites_quill_p( pumppress_sites_text( $pumppress_sites_quill_service['question'] ), array( 'color' => 'subtle', 'px' => '13px', 'ls' => '0.14em', 'upper' => true ) ),
				pumppress_sites_quill_h( '<a href="' . esc_url( $pumppress_sites_quill_link ) . '">' . pumppress_sites_text( $pumppress_sites_quill_service['title'] ) . '</a>', 2, array( 'px' => '24px' ) ),
				pumppress_sites_paragraph( pumppress_sites_text( $pumppress_sites_quill_service['blurb'] ) ),
				pumppress_sites_quill_p( '<a href="' . esc_url( $pumppress_sites_quill_link ) . '">' . pumppress_sites_text( $pumppress_sites_quill_service['from'] ) . ' →</a>', array( 'color' => 'accent', 'px' => '14px' ) ),
			)
		),
		array(
			'class' => 'quill-tile',
			'bg'    => 'surface',
			'pad'   => array(
				'top'    => '26px',
				'right'  => '26px',
				'bottom' => '24px',
				'left'   => '26px',
			),
			'gap'   => '8px',
		)
	);
}

$pumppress_sites_quill_tile_grid = '<!-- wp:group {"style":{"border":{"width":"1px","color":"var:preset|color|hair","style":"solid"},"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":"1px"}},"backgroundColor":"hair","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"18rem"}} -->' . "\n"
	. '<div class="wp-block-group has-border-color has-hair-background-color has-background" style="border-color:var(--wp--preset--color--hair);border-style:solid;border-width:1px;margin-top:var(--wp--preset--spacing--50)">' . implode( "\n\n", $pumppress_sites_quill_tiles ) . "</div>\n<!-- /wp:group -->";

$pumppress_sites_quill_promise_cards = array();
foreach ( pumppress_sites_quill_promises() as $pumppress_sites_quill_promise ) {
	$pumppress_sites_quill_promise_cards[] = pumppress_sites_quill_group(
		pumppress_sites_join(
			array(
				pumppress_sites_quill_p( pumppress_sites_text( $pumppress_sites_quill_promise[0] ), array( 'px' => '19px', 'display' => true ) ),
				pumppress_sites_paragraph( pumppress_sites_text( $pumppress_sites_quill_promise[1] ) ),
			)
		),
		array(
			'border' => array( 'top' => array( '1px', 'solid', 'hair' ) ),
			'pad'    => array( 'top' => '26px' ),
			'gap'    => '6px',
		)
	);
}

$pumppress_sites_quill_people = array();
foreach ( array_slice( pumppress_sites_quill_people(), 0, 3 ) as $pumppress_sites_quill_person ) {
	/* translators: 1: regulator number, 2: year of qualification. */
	$pumppress_sites_quill_people[] = pumppress_sites_quill_person( $pumppress_sites_quill_person, __( '%1$s · qualified %2$s', 'pumpmedya-sites' ) );
}

/* translators: 1: rating, 2: number of reviews. */
$pumppress_sites_quill_rating = sprintf( __( '%1$s out of 5 across %2$s Google reviews.', 'pumpmedya-sites' ), '4.8', '186' );

$pumppress_sites_quill_blocks = array(
	// Hero: one question, six answers. No photograph, on purpose.
	pumppress_sites_quill_group(
		pumppress_sites_quill_group(
			pumppress_sites_join(
				array(
					pumppress_sites_quill_p( pumppress_sites_text( __( 'Solicitors in Norwich since 1978 · SRA number 812440', 'pumpmedya-sites' ) ), array( 'color' => 'subtle', 'px' => '12px', 'ls' => '0.24em', 'upper' => true, 'center' => true ) ),
					pumppress_sites_quill_h( pumppress_sites_quill_title_html( __( 'What do you need', 'pumpmedya-sites' ), __( 'help with?', 'pumpmedya-sites' ) ), 1, array( 'center' => true ) ),
					pumppress_sites_quill_p( pumppress_sites_text( __( 'Six things people ring us about. Pick the one that sounds like your week and we will tell you what it costs, how long it takes and what happens first.', 'pumpmedya-sites' ) ), array( 'color' => 'muted', 'size' => 'lead', 'center' => true ) ),
					$pumppress_sites_quill_tile_grid,
				)
			),
			array(
				'align' => 'wide',
				'class' => 'quill-hero',
				'gap'   => '18px',
			)
		),
		array(
			'align'  => 'full',
			'margin' => '0',
			'pad'    => array(
				'top'    => 'var:preset|spacing|60',
				'bottom' => 'var:preset|spacing|60',
			),
			'layout' => '{"type":"constrained"}',
		)
	),

	// Promises.
	pumppress_sites_section( pumppress_sites_grid( implode( "\n\n", $pumppress_sites_quill_promise_cards ), 4, '13rem', '0', '28px' ), '', true ),

	// Fixed fee conveyancing.
	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_join(
				array(
					pumppress_sites_quill_intro(
						__( 'Fixed fee conveyancing', 'pumpmedya-sites' ),
						__( 'Price your move before you ring anyone.', 'pumpmedya-sites' ),
						__( 'Our conveyancing scale is published, so the quote on this page is the quote in the letter. Move the price, choose freehold or leasehold, and you will see our fee, the VAT, every search we pay for and the stamp duty.', 'pumpmedya-sites' )
					),
					pumppress_sites_quill_mini(
						array(
							array( __( 'No sale', 'pumpmedya-sites' ), __( 'No completion, no legal fee', 'pumpmedya-sites' ), __( 'If a purchase falls through you pay only for searches already ordered.', 'pumpmedya-sites' ) ),
							array( __( 'Every week', 'pumpmedya-sites' ), __( 'Thursday update', 'pumpmedya-sites' ), __( 'An email or a call every Thursday, even in the weeks when nothing has moved.', 'pumpmedya-sites' ) ),
							array( __( 'One person', 'pumpmedya-sites' ), __( 'A named conveyancer', 'pumpmedya-sites' ), __( 'Named on your quote with a direct dial. You will not be passed around a team.', 'pumpmedya-sites' ) ),
						)
					),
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

	// What happens next.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_quill_intro(
					__( 'What happens next', 'pumpmedya-sites' ),
					__( 'Every matter, step by step, before you commit.', 'pumpmedya-sites' ),
					__( 'Most people who ring a solicitor have never used one. Here is the whole road for each of our services, with the point at which money is due.', 'pumpmedya-sites' )
				),
				pumppress_sites_quill_next_steps(),
			)
		)
	),

	// Your solicitor.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_quill_eyebrow( __( 'Your solicitor', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'A person, not a case number.', 'pumpmedya-sites' ) ),
				pumppress_sites_grid( implode( "\n\n", $pumppress_sites_quill_people ), 3, '15rem', '50', '28px' ),
				pumppress_sites_buttons( array( pumppress_sites_quill_button( __( 'Meet the whole firm', 'pumpmedya-sites' ), pumppress_sites_quill_url( 'about' ), 'line' ) ), '50' ),
			)
		),
		'surface'
	),

	// Clients.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_quill_eyebrow( __( 'Clients', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( $pumppress_sites_quill_rating ),
				pumppress_sites_quill_quotes(),
				pumppress_sites_quill_accred_row( pumppress_sites_quill_accreditations() ),
			)
		)
	),

	pumppress_sites_quill_band(
		__( 'Tell us what has happened.', 'pumpmedya-sites' ),
		__( 'Call the office and you will speak to a person who can tell you within five minutes whether we can help and what it costs.', 'pumpmedya-sites' ),
		array(
			pumppress_sites_quill_button( pumppress_sites_quill_phone(), pumppress_sites_quill_phone_href(), 'paper' ),
			pumppress_sites_quill_button( __( 'Ask for a call back', 'pumpmedya-sites' ), pumppress_sites_quill_url( 'contact' ), 'ghost' ),
		)
	),
);

return pumppress_sites_join( $pumppress_sites_quill_blocks );
