<?php
/**
 * Title: Kestrel Precision about
 * Description: About page of a precision engineering subcontractor: the story, key figures, how the shop runs and an invitation to visit.
 * Categories: pumpmedya-sites
 * Keywords: engineering, about, CNC machining, quality
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_anvil_blocks = array(
	pumppress_sites_anvil_page_header(
		__( 'About', 'pumpmedya-sites' ),
		__( 'A subcontractor that behaves like your own shop.', 'pumpmedya-sites' ),
		__( 'Started in 1998 with two manual mills and a contract for gearbox housings. Today: 42 people, twelve CNC cells, two shifts, and customers who have stayed for twenty years because the parts arrive when we said and measure what the drawing says.', 'pumpmedya-sites' )
	),

	pumppress_sites_anvil_spec_strip(),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_anvil_image( 'floor.svg', __( 'The shop floor', 'pumpmedya-sites' ), '4/3', '4px' ),
			pumppress_sites_join(
				array(
					pumppress_sites_heading( __( 'How we run.', 'pumpmedya-sites' ) ),
					pumppress_sites_lead( __( 'Every job has a named engineer from quote to delivery. Programs are proven offline, parts are probed in-process, and we tell you early when something on the drawing will not machine the way it is drawn. Exports go out weekly on our own pallets with the paperwork done.', 'pumpmedya-sites' ) ),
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

	pumppress_sites_anvil_band( __( 'Come and see the floor.', 'pumpmedya-sites' ), __( 'Customer audits welcome. Book a visit or a video walk-round.', 'pumpmedya-sites' ), __( 'Get in touch', 'pumpmedya-sites' ), pumppress_sites_anvil_url( 'request-a-quote' ) ),
);

echo pumppress_sites_join( $pumppress_sites_anvil_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts in includes/sections.php.
