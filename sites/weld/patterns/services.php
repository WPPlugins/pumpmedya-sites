<?php
/**
 * Title: Tyne Fabrications services
 * Description: Services page of a structural steel fabricator: numbered service rows with rates and lead times, the steps of a job, common questions and a drawings card.
 * Categories: pumpmedya-sites
 * Keywords: steel fabrication, services, structural steel, mezzanine, welding
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

/* translators: %s: phone number. */
$pumppress_sites_weld_call = sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_weld_phone() );

$pumppress_sites_weld_email_note = pumppress_sites_weld_p(
	/* translators: %s: email link. */
	sprintf( pumppress_sites_text( __( 'Prefer email? Send a set to %s and we will confirm receipt the same day.', 'pumpmedya-sites' ) ), '<a href="' . esc_url( 'mailto:' . pumppress_sites_weld_email() ) . '">' . pumppress_sites_text( pumppress_sites_weld_email() ) . '</a>' ),
	array(
		'color' => 'subtle',
		'fs'    => '13px',
		'class' => 'weld-email-note',
	)
);

$pumppress_sites_weld_blocks = array(
	pumppress_sites_weld_page_header(
		__( 'Services', 'pumpmedya-sites' ),
		__( 'From a bracket to a two hundred tonne frame.', 'pumpmedya-sites' ),
		__( 'Rates below are typical starting points. Paint, galvanising and erection are always priced on separate lines so you can see what you are buying and take any of it out.', 'pumpmedya-sites' )
	),

	pumppress_sites_section( pumppress_sites_weld_service_rows() ),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_weld_intro( __( 'How a job runs', 'pumpmedya-sites' ), __( 'Five stages, and you sign off two of them.', 'pumpmedya-sites' ) ),
				pumppress_sites_weld_steps(),
			)
		),
		'surface'
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_join(
				array(
					pumppress_sites_weld_eyebrow( __( 'Common questions', 'pumpmedya-sites' ) ),
					pumppress_sites_heading( __( 'What estimating gets asked most.', 'pumpmedya-sites' ) ),
					pumppress_sites_weld_faqs(),
				)
			),
			pumppress_sites_weld_drawing_card( true ) . "\n\n" . $pumppress_sites_weld_email_note,
			'50%'
		),
		'',
		false,
		'',
		false
	),

	pumppress_sites_weld_band(
		__( 'Not sure which one you need?', 'pumpmedya-sites' ),
		__( 'Ring the shop and describe it. If it is not something we make, we will point you at somebody who does.', 'pumpmedya-sites' ),
		$pumppress_sites_weld_call,
		pumppress_sites_weld_phone_href()
	),
);

echo pumppress_sites_join( $pumppress_sites_weld_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts in includes/sections.php.
