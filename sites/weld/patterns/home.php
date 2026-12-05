<?php
/**
 * Title: Tyne Fabrications home
 * Description: Front page of a structural steel fabricator: black hero with a drawings card, shop figures, service cards with rates, recent projects, the steps of a job, safety and approvals, reviews and an enquiry band.
 * Categories: pumpmedya-sites
 * Keywords: steel fabrication, structural steel, welding, metalwork, fabricator
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

/* translators: %s: phone number. */
$pumppress_sites_weld_call = sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_weld_phone() );

$pumppress_sites_weld_hero_text = pumppress_sites_join(
	array(
		pumppress_sites_weld_eyebrow( __( 'Newcastle and the North East · EN 1090-2 EXC3', 'pumpmedya-sites' ) ),
		"<!-- wp:heading {\"level\":1,\"className\":\"weld-hero-title\"} -->\n<h1 class=\"wp-block-heading weld-hero-title\">" . esc_html__( 'Steel that fits', 'pumpmedya-sites' ) . ' ' . pumppress_sites_weld_em( __( 'first time.', 'pumpmedya-sites' ) ) . "</h1>\n<!-- /wp:heading -->",
		pumppress_sites_weld_p( pumppress_sites_text( __( 'Structural frames, architectural metalwork and site welding from a shop that runs 40 tonnes a week. Send us a set of drawings and you get a tonnage take-off and a rate inside three working days.', 'pumpmedya-sites' ) ), array( 'color' => 'on-black', 'fs' => '17px', 'class' => 'weld-hero-lead' ) ),
		pumppress_sites_buttons(
			array(
				pumppress_sites_weld_button( __( 'Send drawings', 'pumpmedya-sites' ), pumppress_sites_weld_url( 'contact' ) ),
				pumppress_sites_weld_button( $pumppress_sites_weld_call, pumppress_sites_weld_phone_href(), 'ghost' ),
			)
		),
		pumppress_sites_weld_hero_badges(),
	)
);

$pumppress_sites_weld_numbers = pumppress_sites_weld_stats();
$pumppress_sites_weld_numbers[] = array( pumppress_sites_weld_years(), __( 'years fabricating on the Tyne', 'pumpmedya-sites' ) );

$pumppress_sites_weld_blocks = array(
	// Hero: black, copy left, the drawings card right.
	pumppress_sites_weld_group(
		pumppress_sites_columns( $pumppress_sites_weld_hero_text, pumppress_sites_weld_drawing_card(), '57%', 'center' ),
		array(
			'align'  => 'full',
			'class'  => 'weld-hero',
			'bg'     => 'black-deep',
			'text'   => 'base',
			'mt'     => '0',
			'mb'     => '0',
			'pad'    => array(
				'top'    => '60',
				'bottom' => '60',
			),
			'layout' => '{"type":"constrained"}',
		)
	),

	// Weld seam, used once.
	'<!-- wp:group {"align":"full","style":{"color":{"gradient":"repeating-linear-gradient(90deg,#ff5a1f 0 26px,#141414 26px 40px)"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group alignfull has-background" style="background:repeating-linear-gradient(90deg,#ff5a1f 0 26px,#141414 26px 40px);margin-top:0;margin-bottom:0"><!-- wp:spacer {"height":"12px"} -->' . "\n"
		. '<div style="height:12px" aria-hidden="true" class="wp-block-spacer"></div>' . "\n<!-- /wp:spacer --></div>\n<!-- /wp:group -->",

	// Shop figures.
	pumppress_sites_weld_black( pumppress_sites_weld_figures( $pumppress_sites_weld_numbers, 'weld-figures' ), '0' ),

	// What we fabricate.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_weld_intro(
					__( 'What we fabricate', 'pumpmedya-sites' ),
					__( 'One bay, one weld procedure, one certificate.', 'pumpmedya-sites' ),
					__( 'Rates below are typical starting points for the North East. Every enquiry gets its own take-off with paint, galvanising and erection priced on separate lines.', 'pumpmedya-sites' )
				),
				pumppress_sites_weld_service_cards(),
			)
		)
	),

	// Recent frames.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_weld_intro(
					__( 'Recent frames', 'pumpmedya-sites' ),
					__( 'Tonnage and programme, on every job.', 'pumpmedya-sites' ),
					__( 'The two numbers a buyer asks for first are on the card, not buried in a case study.', 'pumpmedya-sites' )
				),
				pumppress_sites_weld_project_cards(),
				pumppress_sites_buttons( array( pumppress_sites_weld_button( __( 'See all projects', 'pumpmedya-sites' ), pumppress_sites_weld_url( 'projects' ), 'line' ) ), '40' ),
			)
		),
		'surface'
	),

	// How a job runs.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_weld_intro( __( 'How a job runs', 'pumpmedya-sites' ), __( 'Drawings on Monday, price by Thursday.', 'pumpmedya-sites' ) ),
				pumppress_sites_weld_steps(),
			)
		)
	),

	// Safety and approvals.
	pumppress_sites_weld_safety_band(
		__( 'Safety and approvals', 'pumpmedya-sites' ),
		__( 'Nobody has been hurt here in five years.', 'pumpmedya-sites' ),
		__( 'Our welders are coded to ISO 9606-1 and our factory production control is certified for EN 1090-2 EXC3, so the declaration of performance is issued with the steel rather than chased afterwards.', 'pumpmedya-sites' )
	),

	// Reviews.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_weld_intro( __( 'What clients say', 'pumpmedya-sites' ), __( 'Contractors keep our number.', 'pumpmedya-sites' ) ),
				pumppress_sites_weld_reviews(),
			)
		),
		'surface'
	),

	pumppress_sites_weld_band(
		__( 'Send the drawings today.', 'pumpmedya-sites' ),
		/* translators: %s: shop hours. */
		sprintf( __( 'Estimating is open %s. Small repairs are priced the same day.', 'pumpmedya-sites' ), pumppress_sites_weld_hours() ),
		__( 'Start an enquiry', 'pumpmedya-sites' ),
		pumppress_sites_weld_url( 'contact' )
	),
);

echo pumppress_sites_join( $pumppress_sites_weld_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts in includes/sections.php.
