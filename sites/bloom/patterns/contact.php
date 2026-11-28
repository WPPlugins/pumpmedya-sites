<?php
/**
 * Title: Riverside Physio contact
 * Description: Contact page of a physiotherapy clinic: booking by phone or email, clinic details, a map placeholder and common questions.
 * Categories: pumpmedya-sites
 * Keywords: physiotherapy, contact, booking, opening hours, faq
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

/* translators: %s: phone number. */
$pumppress_sites_bloom_call = sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_bloom_phone() );

$pumppress_sites_bloom_request = pumppress_sites_bloom_card(
	pumppress_sites_join(
		array(
			pumppress_sites_bloom_h( __( 'Request an assessment', 'pumpmedya-sites' ), 3 ),
			pumppress_sites_bloom_p( __( 'We reply within one working day. Your details stay with the clinic and are never shared.', 'pumpmedya-sites' ), array( 'color' => 'muted' ) ),
			pumppress_sites_buttons(
				array(
					pumppress_sites_bloom_button( $pumppress_sites_bloom_call, pumppress_sites_bloom_phone_href(), 'coral' ),
					pumppress_sites_bloom_button( __( 'Email us', 'pumpmedya-sites' ), 'mailto:' . pumppress_sites_bloom_email(), 'line' ),
				),
				'30'
			),
		)
	),
	array( 'pad' => '26 26 26 26', 'gap' => '14px' )
);

$pumppress_sites_bloom_hours = array(
	array( __( 'Mon to Thu', 'pumpmedya-sites' ), __( '7:30 to 20:00', 'pumpmedya-sites' ) ),
	array( __( 'Friday', 'pumpmedya-sites' ), __( '7:30 to 18:00', 'pumpmedya-sites' ) ),
	array( __( 'Saturday', 'pumpmedya-sites' ), __( '8:00 to 13:00', 'pumpmedya-sites' ) ),
	array( __( 'Sunday', 'pumpmedya-sites' ), __( 'Closed', 'pumpmedya-sites' ) ),
);
$pumppress_sites_bloom_hour_lines = array();
foreach ( $pumppress_sites_bloom_hours as $pumppress_sites_bloom_hour ) {
	$pumppress_sites_bloom_hour_lines[] = pumppress_sites_text( $pumppress_sites_bloom_hour[0] . ': ' . $pumppress_sites_bloom_hour[1] );
}

$pumppress_sites_bloom_info = pumppress_sites_bloom_info(
	array(
		array( __( 'Phone', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_bloom_phone_href() ) . '">' . pumppress_sites_text( pumppress_sites_bloom_phone() ) . '</a>' ),
		array( __( 'Email', 'pumpmedya-sites' ), '<a href="mailto:' . esc_attr( pumppress_sites_bloom_email() ) . '">' . pumppress_sites_text( pumppress_sites_bloom_email() ) . '</a>' ),
		array( __( 'Clinic', 'pumpmedya-sites' ), pumppress_sites_text( __( '7 Kingsmead Square, Bath BA1 2AB', 'pumpmedya-sites' ) ) ),
		array( __( 'Parking', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Charlotte Street car park is a four minute walk. Two accessible bays on Kingsmead Street.', 'pumpmedya-sites' ) ) ),
		array( __( 'Opening hours', 'pumpmedya-sites' ), implode( '<br>', $pumppress_sites_bloom_hour_lines ) ),
		array( __( 'Insurance', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Bupa, AXA Health and Aviva, invoiced directly', 'pumpmedya-sites' ) ) ),
	)
);

$pumppress_sites_bloom_map = '<!-- wp:group {"style":{"dimensions":{"minHeight":"260px"},"border":{"width":"1px","style":"dashed","color":"var:preset|color|line","radius":"20px"},"spacing":{"margin":{"top":"var:preset|spacing|40"}}},"backgroundColor":"surface","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->' . "\n"
	. '<div class="wp-block-group has-border-color has-surface-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:dashed;border-width:1px;border-radius:20px;margin-top:var(--wp--preset--spacing--40);min-height:260px">'
	. pumppress_sites_bloom_p( __( 'Google Map embed goes here', 'pumpmedya-sites' ), array( 'color' => 'subtle', 'size' => 'x-small', 'upper' => true, 'track' => '0.1em' ) )
	. "</div>\n<!-- /wp:group -->";

$pumppress_sites_bloom_blocks = array(
	pumppress_sites_bloom_page_header(
		__( 'Contact', 'pumpmedya-sites' ),
		__( 'Book an assessment.', 'pumpmedya-sites' ),
		__( 'Call or email the clinic. We reply within one working day with a slot, a price and the name of the physiotherapist you will see.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			$pumppress_sites_bloom_request,
			pumppress_sites_join(
				array(
					pumppress_sites_heading( __( 'Or reach us directly.', 'pumpmedya-sites' ) ),
					$pumppress_sites_bloom_info,
					$pumppress_sites_bloom_map,
				)
			),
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
				pumppress_sites_eyebrow( __( 'Before you book', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'Answers to the usual questions.', 'pumpmedya-sites' ) ),
				pumppress_sites_bloom_faqs(),
			)
		),
		'',
		true
	),
);

return pumppress_sites_join( $pumppress_sites_bloom_blocks );
