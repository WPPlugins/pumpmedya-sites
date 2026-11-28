<?php
/**
 * Title: Pint contact
 * Description: Contact page of a craft brewery: a message card with call and email buttons, contact details, a map placeholder, taproom hours and the stockists.
 * Categories: pumpmedya-sites
 * Keywords: brewery, contact, hours, stockists
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

/* translators: %s: phone number. */
$pumppress_sites_pint_call = sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_pint_phone() );

$pumppress_sites_pint_message = pumppress_sites_pint_group(
	pumppress_sites_join(
		array(
			pumppress_sites_heading( __( 'What is it about', 'pumpmedya-sites' ), 3 ),
			pumppress_sites_pint_list(
				array(
					__( 'An online order', 'pumpmedya-sites' ),
					__( 'Stocking our beer', 'pumpmedya-sites' ),
					__( 'A tour or private hire', 'pumpmedya-sites' ),
					__( 'An event in the taproom', 'pumpmedya-sites' ),
					__( 'Something else', 'pumpmedya-sites' ),
				),
				'pint-ticks',
				'muted'
			),
			pumppress_sites_buttons(
				array(
					pumppress_sites_pint_button( $pumppress_sites_pint_call, pumppress_sites_pint_phone_href() ),
					pumppress_sites_pint_button( __( 'Email the taproom', 'pumpmedya-sites' ), 'mailto:' . pumppress_sites_pint_email(), 'line' ),
				),
				'30'
			),
			pumppress_sites_pint_p( pumppress_sites_text( __( 'Priya reads these between shifts. Expect a reply within 2 working days.', 'pumpmedya-sites' ) ), array( 'color' => 'subtle', 'px' => '13px' ) ),
		)
	),
	array(
		'bg'     => 'surface',
		'border' => array( 'all' => array( '3px', 'solid', 'contrast' ) ),
		'pad'    => array(
			'top'    => '26px',
			'right'  => '24px',
			'bottom' => '26px',
			'left'   => '24px',
		),
		'gap'    => '14px',
	)
);

$pumppress_sites_pint_details = array();
foreach (
	array(
		array( __( 'Phone', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_pint_phone_href() ) . '">' . pumppress_sites_text( pumppress_sites_pint_phone() ) . '</a><br>' . pumppress_sites_text( __( 'Wednesday to Sunday, taproom hours', 'pumpmedya-sites' ) ) ),
		array( __( 'Orders and taproom', 'pumpmedya-sites' ), '<a href="mailto:' . esc_attr( pumppress_sites_pint_email() ) . '">' . pumppress_sites_text( pumppress_sites_pint_email() ) . '</a>' ),
		array( __( 'Pubs, shops and restaurants', 'pumpmedya-sites' ), '<a href="mailto:' . esc_attr( pumppress_sites_pint_trade() ) . '">' . pumppress_sites_text( pumppress_sites_pint_trade() ) . '</a>' ),
		array( __( 'Taproom', 'pumpmedya-sites' ), pumppress_sites_text( __( 'The Tap, Coalport Road, Telford TF8 7HT', 'pumpmedya-sites' ) ) ),
		array( __( 'Brewery and deliveries in', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Unit 9, Halesfield 14, Telford TF7 4QR', 'pumpmedya-sites' ) ) . '<br>' . pumppress_sites_text( __( 'Deliveries accepted 08:00 to 15:00, weekdays', 'pumpmedya-sites' ) ) ),
		array( __( 'Instagram', 'pumpmedya-sites' ), pumppress_sites_text( __( '@ironbridgebrewing', 'pumpmedya-sites' ) ) ),
	) as $pumppress_sites_pint_detail
) {
	$pumppress_sites_pint_details[] = pumppress_sites_pint_group(
		pumppress_sites_pint_p(
			pumppress_sites_text( $pumppress_sites_pint_detail[0] ),
			array(
				'color'  => 'subtle',
				'px'     => '12px',
				'weight' => '700',
				'ls'     => '0.12em',
				'upper'  => true,
			)
		) . "\n\n"
		. pumppress_sites_paragraph( $pumppress_sites_pint_detail[1], '', '' ),
		array(
			'border' => array( 'left' => array( '5px', 'solid', 'accent' ) ),
			'pad'    => array( 'left' => '16px' ),
			'gap'    => '2px',
		)
	);
}

$pumppress_sites_pint_map = pumppress_sites_pint_group(
	pumppress_sites_pint_p(
		pumppress_sites_text( __( 'Google Map embed goes here', 'pumpmedya-sites' ) ),
		array(
			'color'  => 'subtle',
			'px'     => '12px',
			'weight' => '700',
			'ls'     => '0.14em',
			'upper'  => true,
		)
	),
	array(
		'class'  => 'pint-map',
		'bg'     => 'sand',
		'border' => array( 'all' => array( '3px', 'dashed', 'line' ) ),
		'layout' => '{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}',
	)
);

$pumppress_sites_pint_blocks = array(
	pumppress_sites_pint_page_header(
		__( 'Contact', 'pumpmedya-sites' ),
		pumppress_sites_pint_title_html( __( 'Talk to a human', 'pumpmedya-sites' ), __( 'who works here.', 'pumpmedya-sites' ) ),
		__( 'There are nine of us, so the person who answers is the person who can fix it. Orders and taproom questions go to Priya, trade enquiries go to Marcus, and anything about the beer itself ends up with Ruth.', 'pumpmedya-sites' )
	),

	// Message and details.
	pumppress_sites_pint_section(
		pumppress_sites_columns(
			$pumppress_sites_pint_message,
			pumppress_sites_join(
				array(
					pumppress_sites_heading( __( 'Where to find us.', 'pumpmedya-sites' ) ),
					pumppress_sites_pint_group( implode( "\n\n", $pumppress_sites_pint_details ), array( 'class' => 'pint-contact', 'margin' => 'var:preset|spacing|40', 'gap' => '16px' ) ),
					pumppress_sites_pint_group( $pumppress_sites_pint_map, array( 'margin' => 'var:preset|spacing|40' ) ),
				)
			),
			'50%'
		)
	),

	// Hours and stockists.
	pumppress_sites_pint_section(
		pumppress_sites_pint_split(
			pumppress_sites_join(
				array(
					pumppress_sites_eyebrow( __( 'Opening hours', 'pumpmedya-sites' ), 'accent-deep' ),
					pumppress_sites_heading( __( 'When the tap is actually open.', 'pumpmedya-sites' ) ),
					pumppress_sites_pint_group(
						pumppress_sites_pint_hours_card( __( 'The Tap, Coalport Road', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Kitchen stops an hour before close. Last orders fifteen minutes before.', 'pumpmedya-sites' ) ) ),
						array( 'margin' => 'var:preset|spacing|40' )
					),
				)
			),
			pumppress_sites_join(
				array(
					pumppress_sites_pint_intro(
						__( 'Stockists', 'pumpmedya-sites' ),
						__( 'Or buy it locally.', 'pumpmedya-sites' ),
						__( 'Nine shops, pubs and restaurants across Shropshire, Staffordshire and the Black Country keep our beer.', 'pumpmedya-sites' )
					),
					pumppress_sites_pint_group( pumppress_sites_pint_stockist_card( 1 ), array( 'margin' => 'var:preset|spacing|40' ) ),
				)
			)
		),
		'',
		true
	),

	pumppress_sites_pint_band( __( 'Want to stock Ironbridge in your pub?', 'pumpmedya-sites' ), __( 'See the range', 'pumpmedya-sites' ), pumppress_sites_pint_url( 'shop' ) ),
);

return pumppress_sites_join( $pumppress_sites_pint_blocks );
