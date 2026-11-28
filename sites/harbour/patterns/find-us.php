<?php
/**
 * Title: Harbour find us
 * Description: Contact page of a quayside seafood restaurant: booking, contact details, a map placeholder, seasonal opening hours, getting there and questions.
 * Categories: pumpmedya-sites
 * Keywords: restaurant, contact, booking, opening hours, faq
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

/* translators: %s: phone number. */
$pumppress_sites_harbour_call = sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_harbour_phone() );

$pumppress_sites_harbour_booking = '<!-- wp:group {"style":{"border":{"radius":"12px"},"spacing":{"padding":{"top":"24px","bottom":"24px","left":"24px","right":"24px"},"blockGap":"14px"}},"backgroundColor":"surface","layout":{"type":"default"}} -->' . "\n"
	. '<div class="wp-block-group has-surface-background-color has-background" style="border-radius:12px;padding-top:24px;padding-right:24px;padding-bottom:24px;padding-left:24px">'
	. pumppress_sites_join(
		array(
			'<!-- wp:heading {"level":3,"textColor":"navy"} -->' . "\n" . '<h3 class="wp-block-heading has-navy-color has-text-color">' . pumppress_sites_text( __( 'Request a table', 'pumpmedya-sites' ) ) . "</h3>\n<!-- /wp:heading -->",
			pumppress_sites_paragraph( pumppress_sites_text( __( 'Ring the restaurant or send us an email with the date, the sitting and how many of you there are. Tell us about allergies, a window table, a birthday or a dog under the table.', 'pumpmedya-sites' ) ), 'muted', '' ),
			pumppress_sites_buttons(
				array(
					pumppress_sites_harbour_button( $pumppress_sites_harbour_call, pumppress_sites_harbour_phone_href() ),
					pumppress_sites_harbour_button( __( 'Email us', 'pumpmedya-sites' ), 'mailto:bookings@lobsterpotwhitby.example', 'line' ),
				),
				'30'
			),
			pumppress_sites_paragraph( pumppress_sites_text( __( 'We confirm by text within the hour while the kitchen is open. Your details stay with us.', 'pumpmedya-sites' ) ), 'subtle', 'x-small' ),
		)
	)
	. "</div>\n<!-- /wp:group -->";

$pumppress_sites_harbour_details = array();
foreach (
	array(
		array( __( 'Phone', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_harbour_phone_href() ) . '">' . pumppress_sites_text( pumppress_sites_harbour_phone() ) . '</a>' ),
		array( __( 'Email', 'pumpmedya-sites' ), '<a href="mailto:bookings@lobsterpotwhitby.example">bookings@lobsterpotwhitby.example</a>' ),
		array( __( 'Address', 'pumpmedya-sites' ), pumppress_sites_text( __( '12 Pier Road, Whitby, North Yorkshire YO21 3PU', 'pumpmedya-sites' ) ) ),
		array( __( 'Room', 'pumpmedya-sites' ), pumppress_sites_text( __( '74 covers, plus a takeaway hatch on the Pier Road side', 'pumpmedya-sites' ) ) ),
	) as $pumppress_sites_harbour_detail
) {
	$pumppress_sites_harbour_details[] = '<!-- wp:group {"style":{"spacing":{"blockGap":"2px"}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontSize":"12px","textTransform":"uppercase","letterSpacing":"0.1em","fontWeight":"800"}},"textColor":"subtle"} -->' . "\n"
		. '<p class="has-subtle-color has-text-color" style="font-size:12px;font-weight:800;letter-spacing:0.1em;text-transform:uppercase">' . pumppress_sites_text( $pumppress_sites_harbour_detail[0] ) . "</p>\n<!-- /wp:paragraph -->\n\n"
		. pumppress_sites_paragraph( $pumppress_sites_harbour_detail[1], '', '' )
		. "</div>\n<!-- /wp:group -->";
}

$pumppress_sites_harbour_map = '<!-- wp:group {"style":{"dimensions":{"minHeight":"260px"},"border":{"width":"2px","style":"dashed","color":"var:preset|color|line","radius":"12px"}},"backgroundColor":"surface","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->' . "\n"
	. '<div class="wp-block-group has-border-color has-surface-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:dashed;border-width:2px;border-radius:12px;min-height:260px">'
	. '<!-- wp:paragraph {"style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.1em"}},"textColor":"subtle","fontSize":"x-small"} -->' . "\n"
	. '<p class="has-subtle-color has-text-color has-x-small-font-size" style="letter-spacing:0.1em;text-transform:uppercase">' . pumppress_sites_text( __( 'Map embed goes here', 'pumpmedya-sites' ) ) . "</p>\n<!-- /wp:paragraph -->"
	. "</div>\n<!-- /wp:group -->";

$pumppress_sites_harbour_faqs = array(
	array( __( 'Do you take bookings?', 'pumpmedya-sites' ), __( 'Yes, for the dining room, up to eight people online and by phone for larger tables. The takeaway hatch is walk-up only, or pre-order for collection.', 'pumpmedya-sites' ) ),
	array( __( 'Can I turn up without booking?', 'pumpmedya-sites' ), __( 'Most weekdays, yes. On summer weekends the wait is 40 minutes or so from 12:30, and we take your mobile number rather than make you stand in the rain.', 'pumpmedya-sites' ) ),
	array( __( 'What if I do not eat fish?', 'pumpmedya-sites' ), __( 'There is a vegetarian option on every section and a vegan pie with chips and gravy. Tell us when you book and the kitchen will look after it.', 'pumpmedya-sites' ) ),
	array( __( 'Are the chips cooked in beef dripping?', 'pumpmedya-sites' ), __( 'They are, because that is how Whitby does it. We keep a separate fryer for vegetarian and vegan orders, so just ask.', 'pumpmedya-sites' ) ),
	array( __( 'Do you do gift vouchers?', 'pumpmedya-sites' ), __( 'Yes, in £25 and £50, valid for a year, and they work on the takeaway hatch as well as in the dining room.', 'pumpmedya-sites' ) ),
);

$pumppress_sites_harbour_faq_blocks = array();
foreach ( $pumppress_sites_harbour_faqs as $pumppress_sites_harbour_faq ) {
	$pumppress_sites_harbour_faq_blocks[] = '<!-- wp:group {"style":{"border":{"bottom":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"20px","bottom":"20px"},"blockGap":"8px"}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-style:solid;border-bottom-width:1px;padding-top:20px;padding-bottom:20px">'
		. '<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"19px"}}} -->' . "\n" . '<h3 class="wp-block-heading" style="font-size:19px">' . pumppress_sites_text( $pumppress_sites_harbour_faq[0] ) . "</h3>\n<!-- /wp:heading -->\n\n"
		. pumppress_sites_paragraph( pumppress_sites_text( $pumppress_sites_harbour_faq[1] ), 'muted', '' )
		. "</div>\n<!-- /wp:group -->";
}

$pumppress_sites_harbour_finding = array(
	array( __( 'Parking', 'pumpmedya-sites' ), __( 'Marina car park is 200 metres up Pier Road, £2.50 for two hours. The station car park takes longer stays. There is no parking on the pier itself.', 'pumpmedya-sites' ) ),
	array( __( 'On foot', 'pumpmedya-sites' ), __( 'Six minutes from the swing bridge along the west side. The 199 steps are on the other bank, so you can eat first and climb after.', 'pumpmedya-sites' ) ),
	array( __( 'Access', 'pumpmedya-sites' ), __( 'Level entrance from Pier Road, an accessible toilet on the ground floor, and four tables with room for a wheelchair. Tell us when you book and we will hold one.', 'pumpmedya-sites' ) ),
	array( __( 'Dogs', 'pumpmedya-sites' ), __( 'Dogs are welcome in the front room and on the terrace. There is a water bowl by the door and a jar of biscuits behind the till.', 'pumpmedya-sites' ) ),
);

$pumppress_sites_harbour_blocks = array(
	pumppress_sites_harbour_page_header(
		__( 'Find us', 'pumpmedya-sites' ),
		__( 'Book a table, or just turn up.', 'pumpmedya-sites' ),
		__( 'We hold a third of the room back for walk-ins every service. If you want a window table on a Saturday, book it.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			$pumppress_sites_harbour_booking,
			pumppress_sites_join(
				array(
					pumppress_sites_heading( __( 'The details.', 'pumpmedya-sites' ) ),
					'<!-- wp:group {"style":{"spacing":{"blockGap":"16px","margin":{"top":"var:preset|spacing|40"}}},"layout":{"type":"default"}} -->' . "\n"
						. '<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--40)">' . implode( "\n\n", $pumppress_sites_harbour_details ) . "</div>\n<!-- /wp:group -->",
					$pumppress_sites_harbour_map,
				)
			)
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
					pumppress_sites_intro(
						__( 'Opening hours', 'pumpmedya-sites' ),
						__( 'Summer hours and winter hours.', 'pumpmedya-sites' ),
						__( 'Last orders in the dining room are half an hour before we close. The hatch keeps going until the fish runs out.', 'pumpmedya-sites' )
					),
					pumppress_sites_harbour_notes( $pumppress_sites_harbour_finding ),
				)
			),
			pumppress_sites_harbour_season_hours()
		),
		'',
		true,
		'',
		false
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Questions', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'The ones we are asked at the door.', 'pumpmedya-sites' ) ),
				'<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"blockGap":"0","margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->' . "\n"
					. '<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--50)">' . implode( "\n\n", $pumppress_sites_harbour_faq_blocks ) . "</div>\n<!-- /wp:group -->",
			)
		),
		'surface'
	),

	pumppress_sites_harbour_band( __( 'Ring us, we answer the phone ourselves.', 'pumpmedya-sites' ), __( 'Someone in the kitchen picks it up between services.', 'pumpmedya-sites' ) ),
);

return pumppress_sites_join( $pumppress_sites_harbour_blocks );
