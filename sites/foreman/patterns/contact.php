<?php
/**
 * Title: Foreman contact
 * Description: Contact page of a building firm: quote request details, phone, WhatsApp, email, hours, yard address and a map placeholder.
 * Categories: pumpmedya-sites
 * Keywords: builder, contact, quote, phone, whatsapp
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_foreman_quote = '<!-- wp:group {"style":{"border":{"radius":"6px"},"spacing":{"padding":{"top":"28px","bottom":"28px","left":"28px","right":"28px"},"blockGap":"14px"}},"backgroundColor":"surface","layout":{"type":"default"}} -->' . "\n"
	. '<div class="wp-block-group has-surface-background-color has-background" style="border-radius:6px;padding-top:28px;padding-right:28px;padding-bottom:28px;padding-left:28px">'
	. pumppress_sites_join(
		array(
			pumppress_sites_heading( __( 'Request a quote', 'pumpmedya-sites' ), 3 ),
			pumppress_sites_paragraph( pumppress_sites_text( __( 'Call or message us with your name, phone number, postcode and what you need. Rough size, timing, anything we should know.', 'pumpmedya-sites' ) ), 'muted', '' ),
			pumppress_sites_buttons(
				array(
					pumppress_sites_foreman_button( pumppress_sites_foreman_call_label(), pumppress_sites_foreman_phone_href() ),
					pumppress_sites_foreman_button( __( 'Email us', 'pumpmedya-sites' ), 'mailto:' . pumppress_sites_foreman_email(), 'line' ),
				),
				'30'
			),
			pumppress_sites_paragraph( pumppress_sites_text( __( 'We reply within one working day. No spam, no sharing your details.', 'pumpmedya-sites' ) ), 'subtle', 'x-small' ),
		)
	)
	. "</div>\n<!-- /wp:group -->";

$pumppress_sites_foreman_map = '<!-- wp:group {"style":{"dimensions":{"minHeight":"260px"},"border":{"width":"2px","style":"dashed","color":"var:preset|color|line","radius":"6px"},"spacing":{"margin":{"top":"24px"}}},"backgroundColor":"surface","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->' . "\n"
	. '<div class="wp-block-group has-border-color has-surface-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:dashed;border-width:2px;border-radius:6px;margin-top:24px;min-height:260px">'
	. '<!-- wp:paragraph {"style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.1em"}},"textColor":"subtle","fontSize":"x-small","fontFamily":"display"} -->' . "\n"
	. '<p class="has-subtle-color has-text-color has-display-font-family has-x-small-font-size" style="letter-spacing:0.1em;text-transform:uppercase">' . pumppress_sites_text( __( 'Google Map embed goes here', 'pumpmedya-sites' ) ) . "</p>\n<!-- /wp:paragraph -->"
	. "</div>\n<!-- /wp:group -->";

$pumppress_sites_foreman_blocks = array(
	pumppress_sites_foreman_page_header(
		__( 'Contact', 'pumpmedya-sites' ),
		__( 'Get a quote.', 'pumpmedya-sites' ),
		__( 'Call, WhatsApp or send the form. We book a visit within two working days and send a written quote within two more.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			$pumppress_sites_foreman_quote,
			pumppress_sites_join(
				array(
					pumppress_sites_heading( __( 'Or just call.', 'pumpmedya-sites' ) ),
					pumppress_sites_foreman_contact_list(),
					$pumppress_sites_foreman_map,
				)
			),
			'50%'
		),
		'',
		false,
		'',
		false
	),
);

return pumppress_sites_join( $pumppress_sites_foreman_blocks );
