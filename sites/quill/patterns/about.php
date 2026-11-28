<?php
/**
 * Title: Quill about
 * Description: About page of a high street law firm: how the firm prices its work, client care promises, the people, accreditations and how to complain.
 * Categories: pumpmedya-sites
 * Keywords: law firm, about, team, solicitors
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_quill_numbers = array();
foreach (
	array(
		array( pumppress_sites_quill_years(), __( 'years advising Norfolk families and businesses', 'pumpmedya-sites' ) ),
		array( '72%', __( 'of new clients come from a recommendation', 'pumpmedya-sites' ) ),
		array( __( '1 day', 'pumpmedya-sites' ), __( 'maximum reply time on any call or email', 'pumpmedya-sites' ) ),
	) as $pumppress_sites_quill_number
) {
	$pumppress_sites_quill_numbers[] = pumppress_sites_quill_group(
		pumppress_sites_quill_p( pumppress_sites_text( $pumppress_sites_quill_number[0] ), array( 'color' => 'accent', 'px' => '40px', 'lh' => '1', 'display' => true ) )
		. "\n\n" . pumppress_sites_paragraph( pumppress_sites_text( $pumppress_sites_quill_number[1] ) ),
		array( 'gap' => '6px' )
	);
}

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
foreach ( pumppress_sites_quill_people() as $pumppress_sites_quill_person ) {
	/* translators: 1: regulator number, 2: year the person joined the firm. */
	$pumppress_sites_quill_people[] = pumppress_sites_quill_person( $pumppress_sites_quill_person, __( '%1$s · with the firm since %2$s', 'pumpmedya-sites' ) );
}

$pumppress_sites_quill_accreditations   = pumppress_sites_quill_accreditations();
$pumppress_sites_quill_accreditations[] = __( 'Professional indemnity cover of £3m', 'pumpmedya-sites' );

$pumppress_sites_quill_blocks = array(
	pumppress_sites_quill_page_header(
		__( 'About', 'pumpmedya-sites' ),
		pumppress_sites_quill_title_html( __( 'A high street firm that', 'pumpmedya-sites' ), __( 'stayed', 'pumpmedya-sites' ) ) . pumppress_sites_text( ' ' . __( 'on the high street.', 'pumpmedya-sites' ) ),
		__( 'Marsh & Bell has advised people in Norwich and Norfolk since 1978. Fourteen of us work from one building on Upper St Giles Street, and the partners still carry their own files.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_join(
				array(
					pumppress_sites_heading( __( 'We price the work, not the hour, wherever we honestly can.', 'pumpmedya-sites' ) ),
					pumppress_sites_lead( __( 'Hourly billing rewards slow work and punishes clients for asking questions. So conveyancing, wills, powers of attorney, uncontested divorces and settlement agreements are all fixed fees, agreed before we start. Where a matter genuinely cannot be priced up front, such as a contested financial remedy, you get an estimate for each stage and we come back to you before we pass it.', 'pumpmedya-sites' ) ),
					pumppress_sites_lead( __( 'The rest of how we work follows from that. If the fee is fixed, we have every reason to answer your call today rather than bill you for reading the file twice.', 'pumpmedya-sites' ) ),
					pumppress_sites_quill_group(
						pumppress_sites_grid( implode( "\n\n", $pumppress_sites_quill_numbers ), 3, '8rem', '', '20px' ),
						array(
							'border' => array( 'top' => array( '1px', 'solid', 'hair' ) ),
							'margin' => '30px',
							'pad'    => array( 'top' => '24px' ),
						)
					),
				)
			),
			pumppress_sites_quill_figure( 'meeting-room.svg', __( 'A meeting room at the Norwich office', 'pumpmedya-sites' ), __( 'Our meeting room on Upper St Giles Street. Two visitor spaces on Cow Hill. St Giles multi-storey is a three minute walk.', 'pumpmedya-sites' ) ),
			'52%'
		),
		'',
		false,
		'',
		false
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_quill_eyebrow( __( 'Client care', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'Four things you can hold us to.', 'pumpmedya-sites' ) ),
				pumppress_sites_grid( implode( "\n\n", $pumppress_sites_quill_promise_cards ), 4, '13rem', '50', '28px' ),
			)
		),
		'surface'
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_quill_intro(
					__( 'The firm', 'pumpmedya-sites' ),
					__( 'Who you will be dealing with.', 'pumpmedya-sites' ),
					__( 'Every solicitor here is on the roll and regulated by the Solicitors Regulation Authority. Their numbers are below so you can check them.', 'pumpmedya-sites' )
				),
				pumppress_sites_grid( implode( "\n\n", $pumppress_sites_quill_people ), 3, '15rem', '50', '28px' ),
				pumppress_sites_quill_accred_row( $pumppress_sites_quill_accreditations ),
			)
		)
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_quill_eyebrow( __( 'Complaints', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'If we get it wrong.', 'pumpmedya-sites' ) ),
				pumppress_sites_lead( __( 'Tell George Utting, our practice manager, in writing. He acknowledges within three working days and gives you a full answer within eight weeks. If you are still not satisfied, the Legal Ombudsman will look at it, normally within six months of our final response. Your client care letter carries their address and the time limits in full.', 'pumpmedya-sites' ) ),
			)
		),
		'surface'
	),

	pumppress_sites_quill_band(
		__( 'Come in for a first conversation.', 'pumpmedya-sites' ),
		__( 'Fifteen minutes on the phone is usually enough for us to tell you whether you need a solicitor at all.', 'pumpmedya-sites' ),
		array( pumppress_sites_quill_button( __( 'Book a first conversation', 'pumpmedya-sites' ), pumppress_sites_quill_url( 'contact' ), 'paper' ) )
	),
);

return pumppress_sites_join( $pumppress_sites_quill_blocks );
