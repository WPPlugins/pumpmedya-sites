<?php
/**
 * Title: Beacon about
 * Description: About page of a managed IT firm: the story, how the team runs, three things it will not do, the team and accreditations.
 * Categories: pumpmedya-sites
 * Keywords: about, team, managed services, accreditations
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_beacon_run = pumppress_sites_join(
	array(
		pumppress_sites_beacon_eyebrow( __( 'How we run', 'pumpmedya-sites' ) ),
		pumppress_sites_heading( __( 'Small enough to know your kit. Big enough to cover the weekend.', 'pumpmedya-sites' ) ),
		pumppress_sites_lead( __( 'Fourteen people in one office by Reading station. No offshore first line, no ticket bouncing between queues. Every client has a named engineer who has been on site, plus a second engineer who knows the same estate, so holiday and illness change nothing.', 'pumpmedya-sites' ) ),
		pumppress_sites_beacon_stats(),
	)
);

$pumppress_sites_beacon_promises = array(
	array( __( 'No hardware markup we hide.', 'pumpmedya-sites' ), __( 'Kit is billed at supplier cost with the invoice attached.', 'pumpmedya-sites' ) ),
	array( __( 'No lock-in tooling.', 'pumpmedya-sites' ), __( 'Licences sit in your tenant and the documentation is yours from day one.', 'pumpmedya-sites' ) ),
	array( __( 'No selling on an incident.', 'pumpmedya-sites' ), __( 'We fix it first, then talk about what would stop it happening again.', 'pumpmedya-sites' ) ),
);
$pumppress_sites_beacon_items = array();
foreach ( $pumppress_sites_beacon_promises as $pumppress_sites_beacon_promise ) {
	$pumppress_sites_beacon_items[] = "<!-- wp:list-item -->\n<li><strong>" . pumppress_sites_text( $pumppress_sites_beacon_promise[0] ) . '</strong> ' . pumppress_sites_text( $pumppress_sites_beacon_promise[1] ) . "</li>\n<!-- /wp:list-item -->";
}

$pumppress_sites_beacon_wont = pumppress_sites_join(
	array(
		pumppress_sites_beacon_eyebrow( __( 'What we will not do', 'pumpmedya-sites' ) ),
		pumppress_sites_heading( __( 'Three things we say no to, in writing.', 'pumpmedya-sites' ) ),
		pumppress_sites_lead( __( 'We sell the work, not the fear. If a purchase does not shorten an outage or close a real risk, we will tell you to keep the money.', 'pumpmedya-sites' ), 'on-night-soft' ),
		'<!-- wp:list {"className":"beacon-plain","style":{"spacing":{"margin":{"top":"24px"}}}} -->' . "\n"
			. '<ul class="wp-block-list beacon-plain" style="margin-top:24px">' . implode( "\n\n", $pumppress_sites_beacon_items ) . "</ul>\n<!-- /wp:list -->",
	)
);

$pumppress_sites_beacon_blocks = array(
	pumppress_sites_beacon_page_header(
		__( 'About Beacon', 'pumpmedya-sites' ),
		pumppress_sites_text( __( 'Started because a backup', 'pumpmedya-sites' ) ) . ' ' . pumppress_sites_beacon_mark( __( 'had not run since March.', 'pumpmedya-sites' ) ),
		__( 'Adam Rowe found it on a client site in 2012, at a firm paying a monthly fee to somebody who had never checked. Beacon exists to make that impossible: every check is recorded, every result is published, and the report goes out whether the month went well or badly.', 'pumpmedya-sites' )
	),

	// How we run: the office picture and the figures.
	pumppress_sites_beacon_section(
		pumppress_sites_columns( pumppress_sites_beacon_image( 'office.svg', __( 'The Beacon office in Reading', 'pumpmedya-sites' ), '4/3', '6px' ), $pumppress_sites_beacon_run, '50%', 'center' )
	),

	// What we will not do.
	pumppress_sites_beacon_section(
		pumppress_sites_columns( $pumppress_sites_beacon_wont, pumppress_sites_beacon_image( 'ops.svg', __( 'Server room maintained by the team', 'pumpmedya-sites' ), '4/3', '6px' ), '50%', 'center' ),
		'night',
		'cool'
	),

	// The team.
	pumppress_sites_beacon_section(
		pumppress_sites_join(
			array(
				pumppress_sites_beacon_intro( __( 'The team', 'pumpmedya-sites' ), __( 'The people whose names are on your account.', 'pumpmedya-sites' ) ),
				pumppress_sites_beacon_team_cards(),
				pumppress_sites_beacon_accreditation_row(),
			)
		)
	),

	pumppress_sites_beacon_band( __( 'Come and see the board.', 'pumpmedya-sites' ), __( 'Half an hour in the office at Thames Tower, or on a call if that is easier.', 'pumpmedya-sites' ) ),
);

return pumppress_sites_join( $pumppress_sites_beacon_blocks );
