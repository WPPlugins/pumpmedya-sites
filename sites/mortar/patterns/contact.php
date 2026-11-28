<?php
/**
 * Title: Ridgeway Homes contact
 * Description: Contact page of a house builder: register interest, sales suite details, a map placeholder and questions.
 * Categories: pumpmedya-sites
 * Keywords: house builder, contact, sales suite, register interest, faq
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

/* translators: %s: phone number. */
$pumppress_sites_mortar_call = sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_mortar_phone() );

$pumppress_sites_mortar_register = pumppress_sites_mortar_box(
	pumppress_sites_join(
		array(
			pumppress_sites_mortar_h( pumppress_sites_text( __( 'Register your interest at Wheatley Rise', 'pumpmedya-sites' ) ), 3, 'green', '22px' ),
			pumppress_sites_mortar_p( pumppress_sites_text( __( 'We send the price list and plot plan the same day, then call once. No newsletters and we never pass your details to a third party.', 'pumpmedya-sites' ) ), array( 'color' => 'muted' ) ),
			pumppress_sites_mortar_buttons(
				array(
					pumppress_sites_mortar_button( $pumppress_sites_mortar_call, pumppress_sites_mortar_phone_href() ),
					pumppress_sites_mortar_button( __( 'Email us', 'pumpmedya-sites' ), 'mailto:' . pumppress_sites_mortar_email(), 'line' ),
				),
				'30'
			),
		)
	),
	array(
		'border' => array(
			'color'  => 'line',
			'width'  => '1px',
			'radius' => '3px',
		),
		'bg'     => 'surface',
		'pad'    => array(
			'top'    => '28px',
			'right'  => '28px',
			'bottom' => '28px',
			'left'   => '28px',
		),
		'gap'    => '14px',
	)
);

$pumppress_sites_mortar_details = pumppress_sites_mortar_notes(
	array(
		array( __( 'Sales suite', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_mortar_phone_href() ) . '">' . pumppress_sites_text( pumppress_sites_mortar_phone() ) . '</a>' ),
		array( __( 'Email', 'pumpmedya-sites' ), '<a href="mailto:' . esc_attr( pumppress_sites_mortar_email() ) . '">' . pumppress_sites_text( pumppress_sites_mortar_email() ) . '</a>' ),
		array( __( 'Where we are', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Sales suite, Wheatley Rise, London Road, Wheatley, Oxford OX33 1YB', 'pumpmedya-sites' ) ) ),
		array( __( 'Opening hours', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Thu to Mon, 10:00 to 17:00', 'pumpmedya-sites' ) ) . '<br>' . pumppress_sites_text( __( 'Tue and Wed, By appointment', 'pumpmedya-sites' ) ) . '<br>' . pumppress_sites_text( __( 'Bank holidays, 10:00 to 16:00', 'pumpmedya-sites' ) ) ),
		array( __( 'Head office', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Ridgeway House, 14 Park End Street, Oxford OX1 1HH', 'pumpmedya-sites' ) ) ),
		array( __( 'Registrations', 'pumpmedya-sites' ), pumppress_sites_text( __( 'NHBC registered builder 3041127 · Consumer Code for Home Builders · HBF five star builder 2026 · Federation of Master Builders', 'pumpmedya-sites' ) ) ),
	)
);

$pumppress_sites_mortar_map = '<!-- wp:group {"style":{"dimensions":{"minHeight":"260px"},"border":{"width":"1px","style":"dashed","color":"var:preset|color|line","radius":"3px"}},"backgroundColor":"surface","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->' . "\n"
	. '<div class="wp-block-group has-border-color has-surface-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:dashed;border-width:1px;border-radius:3px;min-height:260px">'
	. '<!-- wp:paragraph {"style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.16em"}},"textColor":"subtle","fontSize":"x-small"} -->' . "\n"
	. '<p class="has-subtle-color has-text-color has-x-small-font-size" style="letter-spacing:0.16em;text-transform:uppercase">' . pumppress_sites_text( __( 'Google Map embed goes here', 'pumpmedya-sites' ) ) . "</p>\n<!-- /wp:paragraph -->"
	. "</div>\n<!-- /wp:group -->";

$pumppress_sites_mortar_blocks = array(
	pumppress_sites_mortar_page_header(
		__( 'Contact', 'pumpmedya-sites' ),
		__( 'Register your interest, or just turn up.', 'pumpmedya-sites' ),
		__( 'The sales suite at Wheatley Rise is open Thursday to Monday and no appointment is needed. Register and we send the price list, the plot plan and the specification the same day.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			$pumppress_sites_mortar_register,
			pumppress_sites_join(
				array(
					pumppress_sites_heading( __( 'Talk to Sofia.', 'pumpmedya-sites' ) ),
					pumppress_sites_lead( __( 'She holds the plot list, handles reservations and part exchange, and answers the sales suite phone herself.', 'pumpmedya-sites' ) ),
					pumppress_sites_mortar_box(
						$pumppress_sites_mortar_details,
						array(
							'margin_top' => 'var:preset|spacing|50',
							'gap'        => '20px',
						)
					),
					pumppress_sites_mortar_box( $pumppress_sites_mortar_map, array( 'margin_top' => 'var:preset|spacing|50' ) ),
				)
			),
			'53%'
		),
		'',
		false,
		'',
		false
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro( __( 'Before you call', 'pumpmedya-sites' ), __( 'These come up every week.', 'pumpmedya-sites' ) ),
				pumppress_sites_mortar_faqs(),
			)
		),
		'surface'
	),
);

return pumppress_sites_join( $pumppress_sites_mortar_blocks );
