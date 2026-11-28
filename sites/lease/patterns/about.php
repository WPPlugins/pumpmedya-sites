<?php
/**
 * Title: Lease about
 * Description: About page of a letting agency: the story, four working rules, the team and the areas it covers.
 * Categories: pumpmedya-sites
 * Keywords: letting agent, about, team, story
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_lease_values = pumppress_sites_lease_steps(
	array(
		array( '01', __( 'Fees on the website', 'pumpmedya-sites' ), __( 'Every landlord fee and every permitted tenant charge is published in pounds and percentages. If it is not on this site, we do not charge it.', 'pumpmedya-sites' ) ),
		array( '02', __( 'One office, one team', 'pumpmedya-sites' ), __( 'No regional call centre and no franchise. The person who values your property is in the same room as the person who manages it.', 'pumpmedya-sites' ) ),
		array( '03', __( 'Contractor invoices at cost', 'pumpmedya-sites' ), __( 'We hold no stake in any trade we instruct and take no commission on repairs. The invoice you see is the invoice we paid.', 'pumpmedya-sites' ) ),
		array( '04', __( 'We say no to instructions', 'pumpmedya-sites' ), __( 'If a property is not compliant and the owner will not put it right, we walk away. That is easier to say when we are not chasing a listings target.', 'pumpmedya-sites' ) ),
	)
);

$pumppress_sites_lease_blocks = array(
	pumppress_sites_lease_page_header(
		__( 'About Harbourside', 'pumpmedya-sites' ),
		__( 'Seventeen years of letting the same ten square miles.', 'pumpmedya-sites' ),
		__( 'Nadia Okoro opened the Durnford Street office in 2009 with four properties and a laptop. There are 412 now, and the office is still on Durnford Street.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_lease_image( 'office.svg', __( 'The Harbourside Lettings office on Durnford Street', 'pumpmedya-sites' ), '4/3', '16px' ),
			pumppress_sites_join(
				array(
					pumppress_sites_intro(
						__( 'The idea', 'pumpmedya-sites' ),
						__( 'Built after a bad experience as a landlord.', 'pumpmedya-sites' ),
						__( 'Nadia let her first flat through a national chain, spent a year chasing statements, and lost a deposit dispute because nobody had served the prescribed information. Harbourside started as the agency she wanted to hire: fees written down, certificates diarised, and a phone that a person answers.', 'pumpmedya-sites' )
					),
					pumppress_sites_paragraph( pumppress_sites_text( __( 'The model has not changed. We do not sell homes, we do not run a mortgage desk, and we do not open a second branch. Lettings and management, in Plymouth, done thoroughly enough that most of our new landlords arrive on a recommendation from an old one.', 'pumpmedya-sites' ) ), 'muted', '' ),
					pumppress_sites_lease_chips( pumppress_sites_lease_memberships(), 'teal', '40' ),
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

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_lease_head( __( 'How we work', 'pumpmedya-sites' ), __( 'Four rules that are older than the website.', 'pumpmedya-sites' ) ),
				$pumppress_sites_lease_values,
			)
		),
		'surface'
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_lease_head(
					__( 'The team', 'pumpmedya-sites' ),
					__( 'Four people, and you will meet all of them.', 'pumpmedya-sites' ),
					__( 'Fully managed landlords are given a named manager on day one. Tenants get the same names on their move-in pack.', 'pumpmedya-sites' )
				),
				pumppress_sites_lease_team(),
			)
		)
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_join(
				array(
					pumppress_sites_intro(
						__( 'Where we work', 'pumpmedya-sites' ),
						__( 'Ten areas, and a four-hour promise we can actually keep.', 'pumpmedya-sites' ),
						__( 'Everything we manage is inside a twenty-minute drive of the office. That is what makes an emergency attended within four hours a promise rather than a marketing line.', 'pumpmedya-sites' )
					),
					pumppress_sites_lease_chips( pumppress_sites_lease_areas(), 'plain', '40' ),
					pumppress_sites_buttons( array( pumppress_sites_lease_button( __( 'Ask about your street', 'pumpmedya-sites' ), pumppress_sites_lease_url( 'contact' ) ) ), '40' ),
				)
			),
			pumppress_sites_lease_image( 'durnford.svg', __( 'Durnford Street, Stonehouse', 'pumpmedya-sites' ), '4/3', '16px' ),
			'50%',
			'center'
		),
		'sand-soft',
		false,
		'',
		false
	),

	pumppress_sites_lease_band(
		__( 'Thinking of moving agent?', 'pumpmedya-sites' ),
		__( 'We handle the transfer, the deposit re-registration and the tenant letters. It takes about a fortnight.', 'pumpmedya-sites' ),
		__( 'Talk to Nadia', 'pumpmedya-sites' ),
		pumppress_sites_lease_url( 'contact' )
	),
);

return pumppress_sites_join( $pumppress_sites_lease_blocks );
