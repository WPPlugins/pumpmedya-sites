<?php
/**
 * Title: Tyne Fabrications contact
 * Description: Contact page of a structural steel fabricator: a drawings card, contact details, a map placeholder and a general enquiry card.
 * Categories: pumpmedya-sites
 * Keywords: steel fabrication, contact, drawings, quote
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_weld_map = pumppress_sites_weld_group(
	pumppress_sites_weld_p(
		pumppress_sites_text( __( 'Google Map embed goes here', 'pumpmedya-sites' ) ),
		array(
			'color'  => 'subtle',
			'family' => 'display',
			'fs'     => '20px',
			'ls'     => '0.1em',
			'tt'     => 'uppercase',
		)
	),
	array(
		'border' => array(
			'color' => 'line',
			'width' => '2px',
			'style' => 'dashed',
		),
		'bg'     => 'surface',
		'mt'     => '24px',
		'minh'   => '260px',
		'layout' => '{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}',
	)
);

$pumppress_sites_weld_blocks = array(
	pumppress_sites_weld_page_header(
		__( 'Contact', 'pumpmedya-sites' ),
		__( 'Send drawings, get a price.', 'pumpmedya-sites' ),
		__( 'Email a set, or ring the shop and describe the job. Estimating replies within one working day and returns a priced take-off in three.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_weld_drawing_card(),
			pumppress_sites_join(
				array(
					pumppress_sites_heading( __( 'Or talk to a person.', 'pumpmedya-sites' ) ),
					pumppress_sites_weld_contact_list(),
					$pumppress_sites_weld_map,
				)
			),
			'50%'
		),
		'',
		false,
		'',
		false
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_join(
				array(
					pumppress_sites_weld_intro(
						__( 'General enquiries', 'pumpmedya-sites' ),
						__( 'Not ready to send drawings?', 'pumpmedya-sites' ),
						__( 'Tell us roughly what the job is and when it needs to be on site. We will come back with what we would need in order to price it, and whether the programme is realistic.', 'pumpmedya-sites' )
					),
					pumppress_sites_lead( __( 'If it is a breakdown, ring instead. Site welding crews are usually mobilised within 48 hours and sooner for existing customers.', 'pumpmedya-sites' ) ),
				)
			),
			pumppress_sites_weld_enquiry_card(),
			'50%'
		),
		'surface',
		false,
		'',
		false
	),
);

echo pumppress_sites_join( $pumppress_sites_weld_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts in includes/sections.php.
