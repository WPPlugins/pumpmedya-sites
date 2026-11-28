<?php
/**
 * Title: Showroom contact
 * Description: Contact page of an independent used car dealer: enquiry and part exchange card, opening hours, contact details and a map placeholder.
 * Categories: pumpmedya-sites
 * Keywords: car dealer, contact, part exchange, opening hours, map
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

/* translators: %s: phone number. */
$pumppress_sites_showroom_call = sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_showroom_phone() );

$pumppress_sites_showroom_pad = array(
	'top'    => '32px',
	'right'  => '32px',
	'bottom' => '32px',
	'left'   => '32px',
);

$pumppress_sites_showroom_card = pumppress_sites_showroom_group(
	pumppress_sites_join(
		array(
			pumppress_sites_showroom_p( pumppress_sites_text( __( 'One of the sales team will reply within 2 working hours during opening times.', 'pumpmedya-sites' ) ), array( 'color' => 'muted', 'size' => 'lead' ) ),
			pumppress_sites_buttons(
				array(
					pumppress_sites_showroom_button( __( 'Send enquiry', 'pumpmedya-sites' ), 'mailto:' . pumppress_sites_showroom_email(), 'brass', 'lg' ),
					pumppress_sites_showroom_button( $pumppress_sites_showroom_call, pumppress_sites_showroom_phone_href(), 'line', 'lg' ),
				),
				'30'
			),
			pumppress_sites_showroom_p( pumppress_sites_text( __( 'We will only use your details to answer this enquiry.', 'pumpmedya-sites' ) ), array( 'color' => 'subtle', 'size' => 'x-small' ) ),
		)
	),
	array(
		'gap'     => '16px',
		'border'  => 'all',
		'radius'  => '10px',
		'bg'      => 'surface',
		'padding' => $pumppress_sites_showroom_pad,
	)
);

$pumppress_sites_showroom_hours = array(
	array( __( 'Mon to Fri', 'pumpmedya-sites' ), __( '9:00 to 18:00', 'pumpmedya-sites' ) ),
	array( __( 'Saturday', 'pumpmedya-sites' ), __( '9:00 to 17:00', 'pumpmedya-sites' ) ),
	array( __( 'Sunday', 'pumpmedya-sites' ), __( '10:30 to 16:00', 'pumpmedya-sites' ) ),
);

$pumppress_sites_showroom_rows = '';
foreach ( $pumppress_sites_showroom_hours as $pumppress_sites_showroom_hour ) {
	$pumppress_sites_showroom_rows .= '<tr><td>' . pumppress_sites_text( $pumppress_sites_showroom_hour[0] ) . '</td><td class="has-text-align-right" data-align="right">' . pumppress_sites_text( $pumppress_sites_showroom_hour[1] ) . '</td></tr>';
}

$pumppress_sites_showroom_hours_card = pumppress_sites_showroom_group(
	'<!-- wp:table {"hasFixedLayout":false,"className":"showroom-hours"} -->' . "\n"
		. '<figure class="wp-block-table showroom-hours"><table><tbody>' . $pumppress_sites_showroom_rows . '</tbody></table></figure>'
		. "\n<!-- /wp:table -->",
	array(
		'border'  => 'all',
		'radius'  => '10px',
		'bg'      => 'surface',
		'padding' => array(
			'top'    => '14px',
			'right'  => '24px',
			'bottom' => '14px',
			'left'   => '24px',
		),
	)
);

$pumppress_sites_showroom_details = pumppress_sites_showroom_group(
	pumppress_sites_join(
		array(
			pumppress_sites_showroom_detail( __( 'Showroom', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Unit 4, Abbey Road Trading Estate, Kirkstall, Leeds LS5 3RP', 'pumpmedya-sites' ) ) ),
			pumppress_sites_showroom_detail( __( 'Phone', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_showroom_phone_href() ) . '">' . pumppress_sites_text( pumppress_sites_showroom_phone() ) . '</a>' ),
			pumppress_sites_showroom_detail( __( 'WhatsApp', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_showroom_whatsapp() ) . '" target="_blank" rel="noreferrer noopener">' . pumppress_sites_text( __( 'Send photos of your part exchange', 'pumpmedya-sites' ) ) . '</a>' ),
			pumppress_sites_showroom_detail( __( 'Email', 'pumpmedya-sites' ), '<a href="mailto:' . esc_attr( pumppress_sites_showroom_email() ) . '">' . pumppress_sites_text( pumppress_sites_showroom_email() ) . '</a>' ),
			pumppress_sites_showroom_detail( __( 'Getting here', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Two minutes from Kirkstall Abbey on the A65. Free customer parking on site; Kirkstall Forge station is a ten-minute walk.', 'pumpmedya-sites' ) ) ),
		)
	),
	array(
		'class'      => 'showroom-list',
		'gap'        => '16px',
		'margin_top' => '22px',
	)
);

$pumppress_sites_showroom_map = '<!-- wp:group {"style":{"dimensions":{"minHeight":"260px"},"border":{"width":"2px","style":"dashed","color":"var:preset|color|line","radius":"10px"},"spacing":{"margin":{"top":"22px"}}},"backgroundColor":"surface","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->' . "\n"
	. '<div class="wp-block-group has-border-color has-surface-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:dashed;border-width:2px;border-radius:10px;margin-top:22px;min-height:260px">'
	. '<!-- wp:paragraph {"style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.14em","fontWeight":"600"}},"textColor":"subtle","fontSize":"x-small"} -->' . "\n"
	. '<p class="has-subtle-color has-text-color has-x-small-font-size" style="font-weight:600;letter-spacing:0.14em;text-transform:uppercase">' . pumppress_sites_text( __( 'Google Map embed goes here', 'pumpmedya-sites' ) ) . "</p>\n<!-- /wp:paragraph -->"
	. "</div>\n<!-- /wp:group -->";

$pumppress_sites_showroom_blocks = array(
	pumppress_sites_showroom_page_header(
		__( 'Contact', 'pumpmedya-sites' ),
		__( 'Ask about a car, or price your own.', 'pumpmedya-sites' ),
		__( 'Enquire about anything in stock, book a viewing, or send your registration for a written part exchange offer. We reply within 2 working hours during opening times.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			$pumppress_sites_showroom_card,
			pumppress_sites_join( array( $pumppress_sites_showroom_hours_card, $pumppress_sites_showroom_details, $pumppress_sites_showroom_map ) ),
			'55%'
		),
		'',
		false,
		'',
		false
	),
);

return pumppress_sites_join( $pumppress_sites_showroom_blocks );
