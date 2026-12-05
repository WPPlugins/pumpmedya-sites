<?php
/**
 * Title: Kestrel Precision home
 * Description: Front page of a precision engineering subcontractor: dark hero with certificates, key figures, capability cards, sectors, five steps from RFQ to delivery, quality and a quote band.
 * Categories: pumpmedya-sites
 * Keywords: engineering, CNC machining, manufacturing, subcontractor, aerospace
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_anvil_hero_text = pumppress_sites_join(
	array(
		pumppress_sites_eyebrow( __( 'Birmingham, United Kingdom · since 1998', 'pumpmedya-sites' ) ),
		"<!-- wp:heading {\"level\":1} -->\n<h1 class=\"wp-block-heading\">" . esc_html__( 'Precision parts,', 'pumpmedya-sites' ) . ' ' . pumppress_sites_anvil_em( __( 'written', 'pumpmedya-sites' ) ) . ' ' . esc_html__( 'tolerances.', 'pumpmedya-sites' ) . "</h1>\n<!-- /wp:heading -->",
		pumppress_sites_lead( __( '5-axis CNC milling, mill-turn and sheet metal for aerospace, medical and motorsport. AS9100D, first article on every new part, quotes in 24 hours, weekly shipments to Europe.', 'pumpmedya-sites' ), 'on-gun' ),
		pumppress_sites_buttons(
			array(
				pumppress_sites_anvil_button( __( 'Request a quote', 'pumpmedya-sites' ), pumppress_sites_anvil_url( 'request-a-quote' ) ),
				pumppress_sites_anvil_button( __( 'Capabilities', 'pumpmedya-sites' ), pumppress_sites_anvil_url( 'capabilities' ), 'ghost' ),
			)
		),
		pumppress_sites_anvil_cert_chips( true ),
	)
);

$pumppress_sites_anvil_blocks = array(
	// Hero: deep gunmetal, text left, the machining cell right.
	'<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"backgroundColor":"gun-deep","textColor":"base","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull has-base-color has-gun-deep-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">'
		. pumppress_sites_columns( $pumppress_sites_anvil_hero_text, pumppress_sites_anvil_image( 'milling.svg', __( '5-axis machining cell', 'pumpmedya-sites' ), '4/3', '4px' ), '55%', 'center' )
		. "</div>\n<!-- /wp:group -->",

	// Key figures.
	pumppress_sites_anvil_spec_strip(),

	// Capabilities.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Capabilities', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'What we make, and to what.', 'pumpmedya-sites' ) ),
				pumppress_sites_anvil_capability_cards(),
			)
		)
	),

	// Sectors.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Sectors', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'Where the parts go.', 'pumpmedya-sites' ) ),
				pumppress_sites_anvil_sectors(),
			)
		),
		'',
		true
	),

	// From RFQ to delivery.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'From RFQ to delivery', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'Five steps, dates on each.', 'pumpmedya-sites' ) ),
				pumppress_sites_anvil_steps(),
			)
		),
		'surface'
	),

	// Quality.
	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_anvil_image( 'floor.svg', __( 'Machine shop floor', 'pumpmedya-sites' ), '4/3', '4px' ),
			pumppress_sites_join(
				array(
					pumppress_sites_eyebrow( __( 'Quality', 'pumpmedya-sites' ) ),
					"<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . esc_html__( 'Certified, and', 'pumpmedya-sites' ) . ' ' . pumppress_sites_anvil_em( __( 'measured.', 'pumpmedya-sites' ) ) . "</h2>\n<!-- /wp:heading -->",
					pumppress_sites_lead( __( 'AS9100D and ISO 9001 audited every year, a Zeiss CMM on the floor, and a first article report before any new part goes to batch. Material certs, inspection reports and CoCs ship in the box, not three emails later.', 'pumpmedya-sites' ) ),
					pumppress_sites_anvil_cert_chips(),
				)
			),
			'50%',
			'center'
		),
		'',
		false,
		'',
		false
	),

	pumppress_sites_anvil_band( __( 'Send the STEP file.', 'pumpmedya-sites' ), __( 'Priced within 24 hours on working days, with lead time and DFM notes.', 'pumpmedya-sites' ), __( 'Request a quote', 'pumpmedya-sites' ), pumppress_sites_anvil_url( 'request-a-quote' ) ),
);

echo pumppress_sites_join( $pumppress_sites_anvil_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts in includes/sections.php.
