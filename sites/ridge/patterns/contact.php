<?php
/**
 * Title: Ashworth Roofing contact
 * Description: Contact page of a roofing contractor: what to send with a request, the phone, WhatsApp, email and yard address, a map placeholder and common questions.
 * Categories: pumpmedya-sites
 * Keywords: roofing, contact, quote, map, questions
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_ridge_form = '<!-- wp:group {"className":"ridge-form","style":{"border":{"color":"var:preset|color|contrast","width":"3px","style":"solid"},"spacing":{"padding":{"top":"26px","bottom":"26px","left":"26px","right":"26px"},"blockGap":"14px"}},"backgroundColor":"surface","layout":{"type":"default"}} -->' . "\n"
	. '<div class="wp-block-group ridge-form has-border-color has-surface-background-color has-background" style="border-color:var(--wp--preset--color--contrast);border-style:solid;border-width:3px;padding-top:26px;padding-right:26px;padding-bottom:26px;padding-left:26px">'
	. pumppress_sites_join(
		array(
			pumppress_sites_ridge_notes(
				array(
					array( __( 'Name', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Your name', 'pumpmedya-sites' ) ) ),
					array( __( 'Phone', 'pumpmedya-sites' ), pumppress_sites_text( __( '07...', 'pumpmedya-sites' ) ) ),
					array( __( 'Postcode', 'pumpmedya-sites' ), pumppress_sites_text( __( 'S6 3...', 'pumpmedya-sites' ) ) ),
					array( __( 'What do you need?', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Leak or repair, full re-roof, flat roof or dormer, guttering, fascias, soffits, chimney or lead work, storm damage, insurance job', 'pumpmedya-sites' ) ) ),
					array( __( 'Tell us what you can see', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Where the water is coming in, how long it has been going on, whether the roof has been worked on before', 'pumpmedya-sites' ) ) ),
					array( __( 'Photo of the roof', 'pumpmedya-sites' ), pumppress_sites_text( __( 'From the pavement is fine.', 'pumpmedya-sites' ) ) ),
				),
				'14rem'
			),
			pumppress_sites_buttons(
				array(
					pumppress_sites_ridge_button( __( 'Send it to the yard', 'pumpmedya-sites' ), 'mailto:' . pumppress_sites_ridge_email() ),
					pumppress_sites_ridge_button( __( 'WhatsApp a photo', 'pumpmedya-sites' ), pumppress_sites_ridge_whatsapp(), 'line' ),
				),
				'30'
			),
			pumppress_sites_paragraph( pumppress_sites_text( __( 'We answer every message the same working day. Your details go nowhere else.', 'pumpmedya-sites' ) ), 'subtle', 'x-small' ),
		)
	)
	. "</div>\n<!-- /wp:group -->";

$pumppress_sites_ridge_details = pumppress_sites_ridge_notes(
	array(
		array( __( 'Phone', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_ridge_phone_href() ) . '">' . pumppress_sites_text( pumppress_sites_ridge_phone() ) . '</a>' ),
		/* translators: %s: WhatsApp number. */
		array( __( 'WhatsApp', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_ridge_whatsapp() ) . '">' . pumppress_sites_text( sprintf( __( '%s, send a photo', 'pumpmedya-sites' ), pumppress_sites_ridge_whatsapp_number() ) ) . '</a>' ),
		array( __( 'Email', 'pumpmedya-sites' ), '<a href="mailto:' . esc_attr( pumppress_sites_ridge_email() ) . '">' . pumppress_sites_text( pumppress_sites_ridge_email() ) . '</a>' ),
		array( __( 'Hours', 'pumpmedya-sites' ), pumppress_sites_text( pumppress_sites_ridge_hours() ) ),
		array( __( 'Yard', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Unit 6, Parkwood Yard, Sheffield S3 8GG', 'pumpmedya-sites' ) ) ),
		array( __( 'Area', 'pumpmedya-sites' ), pumppress_sites_text( __( 'All S postcodes, plus Rotherham, Chesterfield, Barnsley and Dronfield', 'pumpmedya-sites' ) ) ),
	),
	'14rem'
);

$pumppress_sites_ridge_map = '<!-- wp:group {"style":{"dimensions":{"minHeight":"260px"},"border":{"width":"2px","style":"dashed","color":"var:preset|color|line"},"spacing":{"margin":{"top":"var:preset|spacing|40"}}},"backgroundColor":"surface","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->' . "\n"
	. '<div class="wp-block-group has-border-color has-surface-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:dashed;border-width:2px;margin-top:var(--wp--preset--spacing--40);min-height:260px">'
	. pumppress_sites_ridge_label( __( 'Google Map embed goes here', 'pumpmedya-sites' ), 'subtle', '13px', '0.12em' )
	. "</div>\n<!-- /wp:group -->";

$pumppress_sites_ridge_blocks = array(
	pumppress_sites_ridge_page_header(
		__( 'Contact', 'pumpmedya-sites' ),
		__( 'Get a price for your roof.', 'pumpmedya-sites' ),
		__( 'Call the yard, WhatsApp a photo, or fill the form in. Repairs are priced the same working day. Anything bigger gets a visit within two working days, and the quote two days after that.', 'pumpmedya-sites' )
	),

	// Form card and contact details.
	pumppress_sites_section(
		pumppress_sites_columns(
			$pumppress_sites_ridge_form,
			pumppress_sites_join(
				array(
					pumppress_sites_heading( __( 'Or ring the yard.', 'pumpmedya-sites' ) ),
					pumppress_sites_lead( __( 'Claire or Ken answers between 7:00 and 17:30. Out of hours, the storm line is diverted to whoever is on call.', 'pumpmedya-sites' ) ),
					$pumppress_sites_ridge_details,
					$pumppress_sites_ridge_map,
				)
			),
			'52%'
		),
		'',
		false,
		'',
		false
	),

	// Questions.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Before you call', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'Answers to the usual questions.', 'pumpmedya-sites' ) ),
				pumppress_sites_ridge_faqs(),
			)
		),
		'surface'
	),

	pumppress_sites_ridge_band( __( 'Roof letting water in right now?', 'pumpmedya-sites' ), __( 'We sheet and make safe within 24 hours across the S postcodes.', 'pumpmedya-sites' ) ),
);

return pumppress_sites_join( $pumppress_sites_ridge_blocks );
