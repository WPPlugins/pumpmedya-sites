<?php
/**
 * Title: Showroom finance and services
 * Description: Services page of an independent used car dealer: finance, part exchange, warranty, delivery and workshop, a monthly cost table and a workshop band.
 * Categories: pumpmedya-sites
 * Keywords: car dealer, finance, part exchange, warranty, delivery, mot
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_showroom_services = array(
	array( 'service-finance.svg', __( 'Finance', 'pumpmedya-sites' ), __( 'Hire purchase and PCP from 9.9% APR representative. Soft search first, so your credit file is untouched until you say yes. Terms from 12 to 60 months.', 'pumpmedya-sites' ), __( 'Ask about finance', 'pumpmedya-sites' ) ),
	array( 'service-part-exchange.svg', __( 'Part exchange', 'pumpmedya-sites' ), __( 'Send us your registration and mileage and we will come back with a written offer within one working day. We settle outstanding finance directly.', 'pumpmedya-sites' ), __( 'Ask about part exchange', 'pumpmedya-sites' ) ),
	array( 'service-warranty.svg', __( 'Warranty', 'pumpmedya-sites' ), __( 'Every car leaves with a three-month comprehensive warranty as standard. Extend to 12, 24 or 36 months, claims handled here in Leeds.', 'pumpmedya-sites' ), __( 'Ask about warranty', 'pumpmedya-sites' ) ),
	array( 'service-delivery.svg', __( 'Delivery', 'pumpmedya-sites' ), __( 'Free delivery within 30 miles of Leeds. Nationwide from £1.20 per mile on a covered transporter, with a video walkround before it leaves.', 'pumpmedya-sites' ), __( 'Ask about delivery', 'pumpmedya-sites' ) ),
	array( 'service-mot.svg', __( 'MOT and servicing', 'pumpmedya-sites' ), __( 'Our workshop is open to the public. MOT £45, interim service from £119, using manufacturer-specification parts and oils.', 'pumpmedya-sites' ), __( 'Ask about MOT and servicing', 'pumpmedya-sites' ) ),
);

$pumppress_sites_showroom_cards = array();
foreach ( $pumppress_sites_showroom_services as $pumppress_sites_showroom_index => $pumppress_sites_showroom_service ) {
	$pumppress_sites_showroom_flip = 1 === $pumppress_sites_showroom_index % 2;

	$pumppress_sites_showroom_picture = '<!-- wp:column {"width":"40%"} -->' . "\n" . '<div class="wp-block-column" style="flex-basis:40%">'
		. pumppress_sites_showroom_image( $pumppress_sites_showroom_service[0], '', '4/3' )
		. "</div>\n<!-- /wp:column -->";

	$pumppress_sites_showroom_text = '<!-- wp:column {"width":"60%"} -->' . "\n" . '<div class="wp-block-column" style="flex-basis:60%">'
		. pumppress_sites_showroom_group(
			pumppress_sites_join(
				array(
					pumppress_sites_eyebrow( '0' . ( $pumppress_sites_showroom_index + 1 ) ),
					pumppress_sites_showroom_h( pumppress_sites_text( $pumppress_sites_showroom_service[1] ), 2, array( 'size' => 'title' ) ),
					pumppress_sites_paragraph( pumppress_sites_text( $pumppress_sites_showroom_service[2] ), 'muted', '' ),
					pumppress_sites_buttons( array( pumppress_sites_showroom_button( $pumppress_sites_showroom_service[3], pumppress_sites_showroom_url( 'contact' ), 'line' ) ), '30' ),
				)
			),
			array(
				'class' => 'showroom-service-text',
				'gap'   => '12px',
			)
		)
		. "</div>\n<!-- /wp:column -->";

	$pumppress_sites_showroom_cards[] = pumppress_sites_showroom_group(
		'<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"0","left":"0"}}}} -->' . "\n" . '<div class="wp-block-columns">'
			. ( $pumppress_sites_showroom_flip ? $pumppress_sites_showroom_text . "\n\n" . $pumppress_sites_showroom_picture : $pumppress_sites_showroom_picture . "\n\n" . $pumppress_sites_showroom_text )
			. "</div>\n<!-- /wp:columns -->",
		array(
			'class'  => 'showroom-service',
			'gap'    => '0',
			'border' => 'all',
			'radius' => '10px',
			'bg'     => 'surface',
		)
	);
}

$pumppress_sites_showroom_rows = '';
foreach ( array( 10000, 15000, 20000, 25000 ) as $pumppress_sites_showroom_price ) {
	$pumppress_sites_showroom_rows .= '<tr><td>' . pumppress_sites_text( pumppress_sites_showroom_gbp( $pumppress_sites_showroom_price ) ) . '</td><td>' . pumppress_sites_text( pumppress_sites_showroom_gbp( $pumppress_sites_showroom_price * 0.1 ) ) . '</td><td>' . pumppress_sites_text( __( '48 months', 'pumpmedya-sites' ) ) . '</td><td class="has-text-align-right" data-align="right">' . pumppress_sites_text( pumppress_sites_showroom_gbp( pumppress_sites_showroom_monthly( $pumppress_sites_showroom_price ) ) ) . '</td></tr>';
}

$pumppress_sites_showroom_table = '<!-- wp:table {"hasFixedLayout":false,"className":"showroom-fin-table"} -->' . "\n"
	. '<figure class="wp-block-table showroom-fin-table"><table><thead><tr><th scope="col">' . pumppress_sites_text( __( 'Cash price', 'pumpmedya-sites' ) ) . '</th><th scope="col">' . pumppress_sites_text( __( 'Deposit', 'pumpmedya-sites' ) ) . '</th><th scope="col">' . pumppress_sites_text( __( 'Term', 'pumpmedya-sites' ) ) . '</th><th class="has-text-align-right" data-align="right" scope="col">' . pumppress_sites_text( __( 'Per month', 'pumpmedya-sites' ) ) . '</th></tr></thead>'
	. '<tbody>' . $pumppress_sites_showroom_rows . '</tbody></table></figure>'
	. "\n<!-- /wp:table -->";

/* translators: %s: phone number. */
$pumppress_sites_showroom_call = sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_showroom_phone() );

$pumppress_sites_showroom_blocks = array(
	pumppress_sites_showroom_page_header(
		__( 'Finance and services', 'pumpmedya-sites' ),
		__( 'Everything after the handshake.', 'pumpmedya-sites' ),
		__( 'Finance, part exchange, warranty, delivery, and a workshop that looks after the car for as long as you own it. All under one roof in Kirkstall.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_showroom_group( implode( "\n\n", $pumppress_sites_showroom_cards ), array( 'gap' => '24px' ) )
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_showroom_heading_block(
					__( 'Finance example', 'pumpmedya-sites' ),
					pumppress_sites_text( __( 'What a car costs', 'pumpmedya-sites' ) ) . ' ' . pumppress_sites_showroom_em( __( 'per month.', 'pumpmedya-sites' ) ),
					__( 'Hire purchase, 10% deposit, 48 monthly payments, 9.9% APR representative. Use it as a guide; the exact figure depends on your deposit, term and circumstances.', 'pumpmedya-sites' )
				),
				$pumppress_sites_showroom_table,
				pumppress_sites_showroom_p( pumppress_sites_text( __( 'Kirkstall Motor Company is a credit broker, not a lender, and is authorised and regulated by the Financial Conduct Authority (fictional demo). Finance subject to status, over 18s only.', 'pumpmedya-sites' ) ), array( 'color' => 'subtle', 'size' => 'x-small', 'class' => 'showroom-note' ) ),
			)
		),
		'surface'
	),

	pumppress_sites_showroom_band(
		__( 'Book the workshop.', 'pumpmedya-sites' ),
		__( 'MOT £45, interim service from £119. Courtesy car by arrangement, coffee while you wait otherwise.', 'pumpmedya-sites' ),
		pumppress_sites_showroom_button( $pumppress_sites_showroom_call, pumppress_sites_showroom_phone_href(), 'dark', 'lg' )
	),
);

return pumppress_sites_join( $pumppress_sites_showroom_blocks );
