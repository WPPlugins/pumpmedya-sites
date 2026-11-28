<?php
/**
 * Title: Northline Accounting home
 * Description: Front page of an online accountancy practice: hero with three monthly plans, plan comparison, switching steps, deadline list, client stories, questions and a switching band.
 * Categories: pumpmedya-sites
 * Keywords: accountant, accountancy, plans, pricing, tax, bookkeeping
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_ratio_pill = pumppress_sites_ratio_group(
	pumppress_sites_ratio_p(
		pumppress_sites_text(
			sprintf(
				/* translators: %s: year. */
				__( 'Taking on new clients for the %s year end', 'pumpmedya-sites' ),
				gmdate( 'Y' )
			)
		),
		array(
			'color'  => 'muted',
			'px'     => '13px',
			'weight' => '500',
			'class'  => 'ratio-pill-text',
		)
	),
	array(
		'class'  => 'ratio-pill',
		'bg'     => 'base',
		'border' => array( 'all' => array( '1px', 'solid', 'line' ) ),
		'radius' => '999px',
		'pad'    => array(
			'top'    => '7px',
			'right'  => '15px',
			'bottom' => '7px',
			'left'   => '11px',
		),
		'layout' => '{"type":"flex","flexWrap":"nowrap"}',
	)
);

$pumppress_sites_ratio_hero = pumppress_sites_join(
	array(
		$pumppress_sites_ratio_pill,
		pumppress_sites_ratio_h(
			pumppress_sites_ratio_em(
				/* translators: %s: emphasised words. */
				__( 'Your accounts, on a %s you can read up front.', 'pumpmedya-sites' ),
				__( 'monthly price', 'pumpmedya-sites' )
			),
			1
		),
		pumppress_sites_lead( __( 'We look after 340 founder-run businesses from Manchester. Pick a plan, sign the engagement letter, and we handle the switch from your old accountant. Questions are included, because charging for them is how people stop asking.', 'pumpmedya-sites' ) ),
		pumppress_sites_buttons(
			array(
				pumppress_sites_ratio_button( __( 'Start switching', 'pumpmedya-sites' ), pumppress_sites_ratio_url( 'contact' ) ),
				pumppress_sites_ratio_button( __( 'See everything we do', 'pumpmedya-sites' ), pumppress_sites_ratio_url( 'services' ), 'line' ),
			),
			'30'
		),
		pumppress_sites_ratio_plan_board(),
		pumppress_sites_ratio_proof_grid(),
	)
);

$pumppress_sites_ratio_blocks = array(
	pumppress_sites_ratio_section(
		$pumppress_sites_ratio_hero,
		array(
			'background' => 'surface',
			'top'        => 'clamp(40px, 5vw, 64px)',
			'bottom'     => 'clamp(36px, 4.5vw, 56px)',
			'line_end'   => true,
			'class'      => 'ratio-hero',
		)
	),

	pumppress_sites_ratio_section(
		pumppress_sites_join(
			array(
				pumppress_sites_ratio_intro( __( 'Compare the plans', 'pumpmedya-sites' ), __( 'The same table we would read out on a call.', 'pumpmedya-sites' ), __( 'If two plans would both work, we put you on the cheaper one and say why. Anything outside a plan is quoted before it starts.', 'pumpmedya-sites' ) ),
				pumppress_sites_ratio_compare_table(),
			)
		)
	),

	pumppress_sites_ratio_section(
		pumppress_sites_join(
			array(
				pumppress_sites_ratio_intro( __( 'Switching', 'pumpmedya-sites' ), __( 'Ten minutes of your time. The rest is ours.', 'pumpmedya-sites' ), __( 'Most people put off changing accountants because they dread the conversation. You do not have to have it. We write to your current firm and request the handover ourselves.', 'pumpmedya-sites' ) ),
				pumppress_sites_ratio_steps(),
				pumppress_sites_ratio_integration_chips(),
			)
		),
		array(
			'background' => 'surface',
			'line_top'   => true,
			'line_end'   => true,
		)
	),

	pumppress_sites_ratio_section(
		pumppress_sites_join(
			array(
				pumppress_sites_ratio_intro( __( 'Deadline tracker', 'pumpmedya-sites' ), __( 'What is next, and how long you have.', 'pumpmedya-sites' ), __( 'The dates that catch people out, counting down. Your own dates sit in your client portal, and we chase you before any of them get close.', 'pumpmedya-sites' ) ),
				pumppress_sites_ratio_deadline_list(),
			)
		),
		array( 'anchor' => 'deadlines' )
	),

	pumppress_sites_ratio_section(
		pumppress_sites_join(
			array(
				pumppress_sites_ratio_intro( __( 'Client stories', 'pumpmedya-sites' ), __( 'Real work, anonymised.', 'pumpmedya-sites' ), __( 'Clients agree to the numbers before we publish them. Names stay out unless they ask to be named.', 'pumpmedya-sites' ) ),
				'<!-- wp:group {"style":{"spacing":{"margin":{"top":"36px"}}},"layout":{"type":"default"}} -->' . "\n"
					. '<div class="wp-block-group" style="margin-top:36px">' . pumppress_sites_ratio_story_cards( 4 ) . "</div>\n<!-- /wp:group -->",
				pumppress_sites_buttons( array( pumppress_sites_ratio_button( __( 'Read all six stories', 'pumpmedya-sites' ), pumppress_sites_ratio_url( 'client-stories' ), 'line' ) ), '30' ),
			)
		),
		array(
			'background' => 'surface',
			'line_top'   => true,
			'line_end'   => true,
		)
	),

	pumppress_sites_ratio_section(
		pumppress_sites_join(
			array(
				pumppress_sites_ratio_eyebrow( __( 'Questions founders ask', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'Answered before you have to ask.', 'pumpmedya-sites' ) ),
				pumppress_sites_ratio_faq_list( 5 ),
				pumppress_sites_buttons( array( pumppress_sites_ratio_button( __( 'More about how we work', 'pumpmedya-sites' ), pumppress_sites_ratio_url( 'about' ), 'line' ) ), '30' ),
			)
		)
	),

	pumppress_sites_ratio_band(
		__( 'Switch before your next deadline.', 'pumpmedya-sites' ),
		__( 'Signed engagement letter to first filing in under a fortnight, in most cases.', 'pumpmedya-sites' ),
		array(
			pumppress_sites_ratio_button( __( 'Start switching', 'pumpmedya-sites' ), pumppress_sites_ratio_url( 'contact' ), 'char' ),
			pumppress_sites_ratio_button( pumppress_sites_ratio_phone(), pumppress_sites_ratio_phone_href(), 'ghost' ),
		)
	),
);

return pumppress_sites_join( $pumppress_sites_ratio_blocks );
