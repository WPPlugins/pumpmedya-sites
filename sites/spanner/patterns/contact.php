<?php
/**
 * Title: Radley Heating contact
 * Description: Contact page of an emergency plumber and heating engineer: booking a visit, the 24 hour line, a map placeholder and the postcodes covered.
 * Categories: pumpmedya-sites
 * Keywords: plumber, contact, booking, emergency, map
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

/* translators: %s: phone number. */
$pumppress_sites_spanner_urgent = sprintf( __( 'Water coming in right now? Do not use the form. Call %s.', 'pumpmedya-sites' ), pumppress_sites_spanner_phone() );

$pumppress_sites_spanner_codes = array();
foreach ( pumppress_sites_spanner_areas() as $pumppress_sites_spanner_area ) {
	$pumppress_sites_spanner_codes[] = $pumppress_sites_spanner_area['codes'];
}
/* translators: %s: list of postcode districts. */
$pumppress_sites_spanner_coverage = sprintf( __( 'The 90 minute promise applies to these postcodes: %s. Ring the line if you are just outside and we will tell you honestly whether we can get to you tonight.', 'pumpmedya-sites' ), implode( ', ', $pumppress_sites_spanner_codes ) );

$pumppress_sites_spanner_booking = '<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|accent","style":"solid","width":"5px"},"radius":"4px"},"spacing":{"padding":{"top":"26px","bottom":"26px","left":"26px","right":"26px"},"blockGap":"14px"}},"backgroundColor":"surface","layout":{"type":"default"}} -->' . "\n"
	. '<div class="wp-block-group has-surface-background-color has-background" style="border-top-color:var(--wp--preset--color--accent);border-top-style:solid;border-top-width:5px;border-radius:4px;padding-top:26px;padding-right:26px;padding-bottom:26px;padding-left:26px">'
	. pumppress_sites_join(
		array(
			'<!-- wp:group {"style":{"border":{"radius":"3px"},"spacing":{"padding":{"top":"14px","bottom":"14px","left":"16px","right":"16px"}}},"backgroundColor":"navy","textColor":"base","layout":{"type":"default"}} -->' . "\n"
				. '<div class="wp-block-group has-base-color has-navy-background-color has-text-color has-background" style="border-radius:3px;padding-top:14px;padding-right:16px;padding-bottom:14px;padding-left:16px">'
				. '<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"fontSize":"small"} -->' . "\n" . '<p class="has-small-font-size" style="font-weight:600">' . pumppress_sites_text( $pumppress_sites_spanner_urgent ) . "</p>\n<!-- /wp:paragraph -->"
				. "</div>\n<!-- /wp:group -->",
			pumppress_sites_heading( __( 'Book an engineer', 'pumpmedya-sites' ), 3 ),
			pumppress_sites_paragraph( pumppress_sites_text( __( 'Ring, message or email us with these details and we will do the rest.', 'pumpmedya-sites' ) ), 'muted', '' ),
			pumppress_sites_spanner_notes(
				array(
					array( __( 'Name', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Your name', 'pumpmedya-sites' ) ) ),
					array( __( 'Phone', 'pumpmedya-sites' ), pumppress_sites_text( __( 'The number to reach you on', 'pumpmedya-sites' ) ) ),
					array( __( 'Postcode', 'pumpmedya-sites' ), pumppress_sites_text( __( 'CR0 ...', 'pumpmedya-sites' ) ) ),
					array( __( 'When do you need us?', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Today, tomorrow, this week or booking ahead', 'pumpmedya-sites' ) ) ),
					array( __( 'What is wrong?', 'pumpmedya-sites' ), pumppress_sites_text( __( 'No heating, no hot water, water leaking now, pressure keeps dropping, boiler error code, radiators cold at the bottom, boiler service or CP12, new boiler quote, bathroom or wet room, or something else', 'pumpmedya-sites' ) ) ),
					array( __( 'Anything else we should know?', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Boiler make, error code, where the water is coming from', 'pumpmedya-sites' ) ) ),
				),
				'14rem'
			),
			pumppress_sites_buttons(
				array(
					pumppress_sites_spanner_button( __( 'Book an engineer', 'pumpmedya-sites' ), 'mailto:' . pumppress_sites_spanner_email() ),
					pumppress_sites_spanner_button( __( 'WhatsApp', 'pumpmedya-sites' ), pumppress_sites_spanner_whatsapp(), 'line' ),
				),
				'30'
			),
			pumppress_sites_paragraph( pumppress_sites_text( __( 'We reply within the hour during office time. Your details go to our engineers and nobody else.', 'pumpmedya-sites' ) ), 'subtle', 'x-small' ),
		)
	)
	. "</div>\n<!-- /wp:group -->";

$pumppress_sites_spanner_details = pumppress_sites_spanner_notes(
	array(
		array( __( '24 hour line', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_spanner_phone_href() ) . '">' . pumppress_sites_text( pumppress_sites_spanner_phone() ) . '</a>' ),
		array( __( 'WhatsApp', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_spanner_whatsapp() ) . '">' . pumppress_sites_text( __( 'Send a photo of the boiler or the leak', 'pumpmedya-sites' ) ) . '</a>' ),
		array( __( 'Email', 'pumpmedya-sites' ), '<a href="mailto:' . esc_attr( pumppress_sites_spanner_email() ) . '">' . pumppress_sites_text( pumppress_sites_spanner_email() ) . '</a>' ),
		array( __( 'Office hours', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Office Mon to Fri 7:00 to 19:00, Sat 8:00 to 14:00', 'pumpmedya-sites' ) ) ),
		array( __( 'Out of hours', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Engineers on call 24 hours, every day of the year', 'pumpmedya-sites' ) ) ),
		array( __( 'Unit', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Unit 7, Purley Way Business Centre, Croydon CR0 4XL', 'pumpmedya-sites' ) ) ),
		array(
			__( 'Registration', 'pumpmedya-sites' ),
			/* translators: %s: Gas Safe registration number. */
			pumppress_sites_text( sprintf( __( 'Gas Safe %s, Radley Heating Ltd, company number 00000000', 'pumpmedya-sites' ), pumppress_sites_spanner_gas_safe() ) ),
		),
	),
	'14rem'
);

$pumppress_sites_spanner_map = '<!-- wp:group {"style":{"dimensions":{"minHeight":"260px"},"border":{"width":"2px","style":"dashed","color":"var:preset|color|line","radius":"4px"},"spacing":{"margin":{"top":"var:preset|spacing|40"}}},"backgroundColor":"surface","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->' . "\n"
	. '<div class="wp-block-group has-border-color has-surface-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:dashed;border-width:2px;border-radius:4px;margin-top:var(--wp--preset--spacing--40);min-height:260px">'
	. '<!-- wp:paragraph {"style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.12em","fontWeight":"700"}},"textColor":"subtle","fontSize":"x-small"} -->' . "\n"
	. '<p class="has-subtle-color has-text-color has-x-small-font-size" style="font-weight:700;letter-spacing:0.12em;text-transform:uppercase">' . pumppress_sites_text( __( 'Google Map embed goes here', 'pumpmedya-sites' ) ) . "</p>\n<!-- /wp:paragraph -->"
	. "</div>\n<!-- /wp:group -->";

$pumppress_sites_spanner_blocks = array(
	pumppress_sites_spanner_page_header(
		__( 'Contact', 'pumpmedya-sites' ),
		__( 'Ring us for anything urgent. Use the form for everything else.', 'pumpmedya-sites' ),
		__( 'The 24 hour line goes to the engineer on call, not a message service. Forms are picked up within the hour during office time and first thing the next morning otherwise.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			$pumppress_sites_spanner_booking,
			pumppress_sites_join(
				array(
					pumppress_sites_heading( __( 'Or just call.', 'pumpmedya-sites' ) ),
					$pumppress_sites_spanner_details,
					$pumppress_sites_spanner_map,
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
				pumppress_sites_spanner_intro(
					__( 'Coverage', 'pumpmedya-sites' ),
					__( 'Who is on your patch right now.', 'pumpmedya-sites' ),
					$pumppress_sites_spanner_coverage
				),
				'<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"480px","justifyContent":"left"}} -->' . "\n"
					. '<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--50)">' . pumppress_sites_spanner_dispatch() . "</div>\n<!-- /wp:group -->",
			)
		),
		'surface'
	),

	pumppress_sites_spanner_band(
		__( 'Water coming in now?', 'pumpmedya-sites' ),
		__( 'Turn the stopcock off, then ring. We will talk you through making it safe while the engineer is on the way.', 'pumpmedya-sites' )
	),
);

return pumppress_sites_join( $pumppress_sites_spanner_blocks );
