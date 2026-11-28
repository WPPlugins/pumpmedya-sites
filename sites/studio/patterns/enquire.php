<?php
/**
 * Title: Lowther Vane enquire
 * Description: Enquiry page of an architecture practice: studio details, getting there and a card with call and email buttons.
 * Categories: pumpmedya-sites
 * Keywords: architecture, contact, enquiry
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_studio_details = array();
foreach (
	array(
		array( __( 'Studio', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Second floor, 14 Corn Street, Bristol BS1 1HQ', 'pumpmedya-sites' ) ) ),
		array( __( 'Hours', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Monday to Friday, 9:00 to 18:00', 'pumpmedya-sites' ) ) ),
		array( __( 'Telephone', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_studio_phone_href() ) . '">' . pumppress_sites_text( pumppress_sites_studio_phone() ) . '</a>' ),
		array( __( 'Email', 'pumpmedya-sites' ), '<a href="mailto:' . esc_attr( pumppress_sites_studio_email() ) . '">' . pumppress_sites_text( pumppress_sites_studio_email() ) . '</a>' ),
		array( __( 'Getting here', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Four minutes on foot from Bristol Temple Meads via Baldwin Street. The door is between the bank and the cafe; ring for the second floor.', 'pumpmedya-sites' ) ) ),
	) as $pumppress_sites_studio_detail
) {
	$pumppress_sites_studio_details[] = '<!-- wp:group {"className":"studio-detail","style":{"spacing":{"blockGap":"4px"}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group studio-detail">'
		. pumppress_sites_studio_eyebrow( $pumppress_sites_studio_detail[0] ) . "\n\n"
		. pumppress_sites_paragraph( $pumppress_sites_studio_detail[1], '', 'small' )
		. "</div>\n<!-- /wp:group -->";
}

$pumppress_sites_studio_left = '<!-- wp:group {"style":{"spacing":{"blockGap":"22px"}},"layout":{"type":"default"}} -->' . "\n"
	. '<div class="wp-block-group">' . implode( "\n\n", $pumppress_sites_studio_details ) . "\n\n"
	. pumppress_sites_studio_image( 'studio.svg', __( 'The studio, second floor, Corn Street', 'pumpmedya-sites' ), '4/3' )
	. "</div>\n<!-- /wp:group -->";

/* translators: %s: phone number. */
$pumppress_sites_studio_call = sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_studio_phone() );

$pumppress_sites_studio_card = '<!-- wp:group {"style":{"border":{"color":"var:preset|color|contrast","width":"1px","style":"solid"},"spacing":{"padding":{"top":"36px","bottom":"36px","left":"36px","right":"36px"},"blockGap":"14px"}},"layout":{"type":"default"}} -->' . "\n"
	. '<div class="wp-block-group has-border-color" style="border-color:var(--wp--preset--color--contrast);border-style:solid;border-width:1px;padding-top:36px;padding-right:36px;padding-bottom:36px;padding-left:36px">'
	. pumppress_sites_join(
		array(
			pumppress_sites_heading( __( 'Tell us about the project', 'pumpmedya-sites' ), 3 ),
			pumppress_sites_paragraph( pumppress_sites_text( __( 'What it is, where it is, and when you hope to start.', 'pumpmedya-sites' ) ), 'muted', '' ),
			pumppress_sites_buttons(
				array(
					pumppress_sites_studio_button( __( 'Send enquiry', 'pumpmedya-sites' ), 'mailto:' . pumppress_sites_studio_email() ),
					pumppress_sites_studio_button( $pumppress_sites_studio_call, pumppress_sites_studio_phone_href(), 'line' ),
				),
				'30'
			),
			pumppress_sites_paragraph( pumppress_sites_text( __( 'We reply within two working days.', 'pumpmedya-sites' ) ), 'subtle', 'x-small' ),
		)
	)
	. "</div>\n<!-- /wp:group -->";

$pumppress_sites_studio_blocks = array(
	pumppress_sites_studio_page_header(
		__( 'Enquire', 'pumpmedya-sites' ),
		__( 'Start with a postcode and a paragraph.', 'pumpmedya-sites' ),
		__( 'Tell us what the building is, where it is, and roughly what you hope to spend. A director reads every enquiry and replies within two working days.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_columns( $pumppress_sites_studio_left, $pumppress_sites_studio_card, '40%' ),
		'',
		false,
		'',
		false
	),
);

return pumppress_sites_join( $pumppress_sites_studio_blocks );
