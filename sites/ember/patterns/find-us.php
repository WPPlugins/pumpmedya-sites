<?php
/**
 * Title: Ember find us
 * Description: Contact page of a pub and grill: booking, contact details, opening hours, a map placeholder and the questions people ring about.
 * Categories: pumpmedya-sites
 * Keywords: pub, contact, booking, opening hours, faq
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

/* translators: %s: phone number. */
$pumppress_sites_ember_call = sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_ember_phone() );

$pumppress_sites_ember_booking = pumppress_sites_ember_group(
	pumppress_sites_join(
		array(
			pumppress_sites_heading( __( 'Request the table', 'pumpmedya-sites' ), 3 ),
			pumppress_sites_paragraph( pumppress_sites_text( __( 'Tell us the date, the time, how many of you and where you would sit: the dining room, the snug, the front bar or the yard. Allergies, a birthday, a pushchair, a dog.', 'pumpmedya-sites' ) ), 'muted', '' ),
			pumppress_sites_buttons(
				array(
					pumppress_sites_ember_button( $pumppress_sites_ember_call, pumppress_sites_ember_phone_href() ),
					pumppress_sites_ember_button( __( 'Email us', 'pumpmedya-sites' ), 'mailto:' . pumppress_sites_ember_email(), 'line' ),
				),
				'30'
			),
			pumppress_sites_paragraph( pumppress_sites_text( __( 'We confirm by text within the hour while the bar is open. Tables of eight and over go in the snug.', 'pumpmedya-sites' ) ), 'subtle', 'x-small' ),
		)
	),
	array(
		'radius' => '3px',
		'border' => array(
			'width' => '1px',
			'color' => 'var:preset|color|line',
			'style' => 'solid',
		),
		'pad'    => array(
			'top'    => '26px',
			'bottom' => '26px',
			'left'   => '26px',
			'right'  => '26px',
		),
		'bg'     => 'paper',
		'gap'    => '14px',
	)
);

$pumppress_sites_ember_details = array();
foreach (
	array(
		array( __( 'Phone', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_ember_phone_href() ) . '">' . pumppress_sites_text( pumppress_sites_ember_phone() ) . '</a>' ),
		array( __( 'WhatsApp', 'pumpmedya-sites' ), '<a href="https://wa.me/447700900318" target="_blank" rel="noreferrer noopener">' . pumppress_sites_text( __( 'Message the bar', 'pumpmedya-sites' ) ) . '</a>' ),
		array( __( 'Email', 'pumpmedya-sites' ), '<a href="mailto:' . esc_attr( pumppress_sites_ember_email() ) . '">' . pumppress_sites_text( pumppress_sites_ember_email() ) . '</a>' ),
		array( __( 'Address', 'pumpmedya-sites' ), pumppress_sites_text( __( '14 Cold Bath Road, Harrogate HG2 0NA', 'pumpmedya-sites' ) ) ),
		array( __( 'Kitchen', 'pumpmedya-sites' ), pumppress_sites_text( pumppress_sites_ember_kitchen() ) ),
		array( __( 'Parking', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Two hours free on Cold Bath Road after 18:00. Multi-storey on Victoria Avenue, a seven-minute walk.', 'pumpmedya-sites' ) ) ),
	) as $pumppress_sites_ember_detail
) {
	$pumppress_sites_ember_details[] = pumppress_sites_ember_group(
		pumppress_sites_ember_label( $pumppress_sites_ember_detail[0] ) . "\n\n" . pumppress_sites_paragraph( $pumppress_sites_ember_detail[1], '', '' ),
		array(
			'sides' => array(
				'left' => array(
					'color' => 'var:preset|color|accent',
					'style' => 'solid',
					'width' => '3px',
				),
			),
			'pad'   => array( 'left' => '16px' ),
			'gap'   => '3px',
		)
	);
}

$pumppress_sites_ember_hour_rows = array();
foreach (
	array(
		array( __( 'Monday', 'pumpmedya-sites' ), __( 'Closed', 'pumpmedya-sites' ) ),
		array( __( 'Tue to Thu', 'pumpmedya-sites' ), __( '16:00 to 23:00', 'pumpmedya-sites' ) ),
		array( __( 'Friday', 'pumpmedya-sites' ), __( '12:00 to midnight', 'pumpmedya-sites' ) ),
		array( __( 'Saturday', 'pumpmedya-sites' ), __( '11:00 to midnight', 'pumpmedya-sites' ) ),
		array( __( 'Sunday', 'pumpmedya-sites' ), __( '12:00 to 22:00', 'pumpmedya-sites' ) ),
	) as $pumppress_sites_ember_hour
) {
	$pumppress_sites_ember_hour_rows[] = pumppress_sites_ember_group(
		pumppress_sites_ember_p( pumppress_sites_text( $pumppress_sites_ember_hour[0] ), array( 'weight' => '700' ) ) . "\n\n" . pumppress_sites_paragraph( pumppress_sites_text( $pumppress_sites_ember_hour[1] ), '', '' ),
		array(
			'sides'  => array(
				'bottom' => array(
					'color' => 'var:preset|color|line',
					'style' => 'solid',
					'width' => '1px',
				),
			),
			'pad'    => array(
				'top'    => '12px',
				'bottom' => '12px',
			),
			'gap'    => '16px',
			'layout' => array(
				'type'           => 'flex',
				'flexWrap'       => 'nowrap',
				'justifyContent' => 'space-between',
			),
		)
	);
}

$pumppress_sites_ember_map = '<!-- wp:group {"style":{"dimensions":{"minHeight":"260px"},"border":{"width":"1px","style":"dashed","color":"var:preset|color|line","radius":"3px"},"spacing":{"margin":{"top":"var:preset|spacing|50"}}},"backgroundColor":"surface","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->' . "\n"
	. '<div class="wp-block-group has-border-color has-surface-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:dashed;border-width:1px;border-radius:3px;margin-top:var(--wp--preset--spacing--50);min-height:260px">'
	. '<!-- wp:paragraph {"style":{"typography":{"letterSpacing":"0.16em","textTransform":"uppercase"}},"textColor":"subtle","fontSize":"x-small"} -->' . "\n"
	. '<p class="has-subtle-color has-text-color has-x-small-font-size" style="letter-spacing:0.16em;text-transform:uppercase">' . pumppress_sites_text( __( 'Google Map embed goes here', 'pumpmedya-sites' ) ) . "</p>\n<!-- /wp:paragraph -->"
	. "</div>\n<!-- /wp:group -->";

$pumppress_sites_ember_faqs = array(
	array( __( 'Do you take walk-ins?', 'pumpmedya-sites' ), __( 'Always. The front bar is kept unbooked and we hold four dining-room tables back for people who simply turn up.', 'pumpmedya-sites' ) ),
	array( __( 'Can we bring the dog?', 'pumpmedya-sites' ), __( 'Yes, in the front bar, the snug and the yard. Water bowls by the fire and a biscuit jar on the counter.', 'pumpmedya-sites' ) ),
	array( __( 'Is there parking?', 'pumpmedya-sites' ), __( 'Two hours free on Cold Bath Road after 18:00, and the multi-storey on Victoria Avenue is a seven-minute walk.', 'pumpmedya-sites' ) ),
	array( __( 'Do you cater for children?', 'pumpmedya-sites' ), __( 'Small plates from the main menu at half price for under twelves, and half roasts on a Sunday at 11.00.', 'pumpmedya-sites' ) ),
	array( __( 'Can we book the whole pub?', 'pumpmedya-sites' ), __( 'The snug takes 14 and the dining room 48. For the whole place, email Marie and she will talk you through a Monday or a Sunday evening.', 'pumpmedya-sites' ) ),
);

$pumppress_sites_ember_faq_blocks = array();
foreach ( $pumppress_sites_ember_faqs as $pumppress_sites_ember_faq ) {
	$pumppress_sites_ember_faq_blocks[] = pumppress_sites_ember_group(
		pumppress_sites_heading( $pumppress_sites_ember_faq[0], 3 ) . "\n\n" . pumppress_sites_paragraph( pumppress_sites_text( $pumppress_sites_ember_faq[1] ), 'muted', '' ),
		array(
			'sides' => array(
				'bottom' => array(
					'color' => 'var:preset|color|line',
					'style' => 'solid',
					'width' => '1px',
				),
			),
			'pad'   => array(
				'top'    => '22px',
				'bottom' => '22px',
			),
			'gap'   => '8px',
		)
	);
}

$pumppress_sites_ember_blocks = array(
	pumppress_sites_ember_page_header(
		__( 'Find us', 'pumpmedya-sites' ),
		__( 'Book a table, or just turn up.', 'pumpmedya-sites' ),
		__( 'Email or ring and we will confirm by text within the hour while the bar is open. If it is for tonight, ring, and somebody will pick up behind the pumps.', 'pumpmedya-sites' )
	),

	pumppress_sites_ember_section(
		pumppress_sites_columns(
			$pumppress_sites_ember_booking,
			pumppress_sites_join(
				array(
					pumppress_sites_heading( __( 'Cold Bath Road, seven minutes from the Stray.', 'pumpmedya-sites' ) ),
					pumppress_sites_ember_group(
						implode( "\n\n", $pumppress_sites_ember_details ),
						array(
							'class'  => 'ember-details',
							'margin' => array( 'top' => 'var:preset|spacing|40' ),
							'gap'    => '16px',
						)
					),
					pumppress_sites_ember_group(
						implode( "\n\n", $pumppress_sites_ember_hour_rows ),
						array(
							'sides'  => array(
								'top' => array(
									'color' => 'var:preset|color|line',
									'style' => 'solid',
									'width' => '1px',
								),
							),
							'margin' => array( 'top' => 'var:preset|spacing|40' ),
							'gap'    => '0',
						)
					),
					$pumppress_sites_ember_map,
				)
			),
			'52%'
		),
		'',
		false,
		'',
		false
	),

	pumppress_sites_ember_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Before you ask', 'pumpmedya-sites' ), 'accent-deep' ),
				pumppress_sites_heading( __( 'The five things people ring about.', 'pumpmedya-sites' ) ),
				pumppress_sites_ember_group(
					implode( "\n\n", $pumppress_sites_ember_faq_blocks ),
					array(
						'sides'  => array(
							'top' => array(
								'color' => 'var:preset|color|line',
								'style' => 'solid',
								'width' => '1px',
							),
						),
						'margin' => array( 'top' => 'var:preset|spacing|50' ),
						'gap'    => '0',
					)
				),
			)
		),
		'',
		true
	),

	pumppress_sites_ember_band(
		__( 'Closed Mondays. Open every other day.', 'pumpmedya-sites' ),
		__( 'Walk-ins take the front bar and four tables we keep back in the dining room.', 'pumpmedya-sites' ),
		array( pumppress_sites_ember_button( $pumppress_sites_ember_call, pumppress_sites_ember_phone_href(), 'ink' ) )
	),
);

return pumppress_sites_join( $pumppress_sites_ember_blocks );
