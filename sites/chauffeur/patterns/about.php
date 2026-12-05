<?php
/**
 * Title: Belgrave Executive Cars about
 * Description: About page of a chauffeur company: how the drivers are employed, driver vetting, the office team and licensing.
 * Categories: pumpmedya-sites
 * Keywords: chauffeur, about, drivers, vetting, team, licensing
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_chauffeur_team = array(
	array( 'team-marcus.svg', __( 'Marcus Feldman', 'pumpmedya-sites' ), __( 'Founder and operations director', 'pumpmedya-sites' ), __( 'Driving in London since 1998', 'pumpmedya-sites' ) ),
	array( 'team-angela.svg', __( 'Angela Boateng', 'pumpmedya-sites' ), __( 'Head of client accounts', 'pumpmedya-sites' ), __( 'Joined 2011', 'pumpmedya-sites' ) ),
	array( 'team-tom.svg', __( 'Tom Whelan', 'pumpmedya-sites' ), __( 'Duty office manager, nights', 'pumpmedya-sites' ), __( 'Joined 2014', 'pumpmedya-sites' ) ),
);

$pumppress_sites_chauffeur_people = array();
foreach ( $pumppress_sites_chauffeur_team as $pumppress_sites_chauffeur_person ) {
	$pumppress_sites_chauffeur_caption = pumppress_sites_chauffeur_group(
		pumppress_sites_join(
			array(
				pumppress_sites_chauffeur_p(
					pumppress_sites_text( $pumppress_sites_chauffeur_person[1] ),
					array(
						'color'  => 'contrast',
						'family' => 'display',
						'type'   => array(
							'fontSize'   => '22px',
							'fontWeight' => '400',
							'lineHeight' => '1.2',
						),
					)
				),
				pumppress_sites_chauffeur_label( $pumppress_sites_chauffeur_person[2], 'accent', '12px', '0.16em' ),
				pumppress_sites_chauffeur_p(
					pumppress_sites_text( $pumppress_sites_chauffeur_person[3] ),
					array(
						'color' => 'subtle',
						'type'  => array( 'fontSize' => '13px' ),
					)
				),
			)
		),
		array(
			'border'  => array( 'top' => pumppress_sites_chauffeur_rule() ),
			'padding' => array( 'top' => '16px' ),
			'gap'     => '6px',
		)
	);

	$pumppress_sites_chauffeur_people[] = pumppress_sites_chauffeur_group(
		pumppress_sites_chauffeur_image( $pumppress_sites_chauffeur_person[0], $pumppress_sites_chauffeur_person[1], '4/5' ) . "\n\n" . $pumppress_sites_chauffeur_caption,
		array( 'gap' => '16px' )
	);
}

$pumppress_sites_chauffeur_papers   = pumppress_sites_chauffeur_registrations();
$pumppress_sites_chauffeur_papers[] = __( 'Employers liability and hire and reward cover on every vehicle', 'pumpmedya-sites' );
$pumppress_sites_chauffeur_papers[] = __( 'Annual DVSA inspection on the seven seat fleet', 'pumpmedya-sites' );

$pumppress_sites_chauffeur_blocks = array(
	pumppress_sites_chauffeur_page_header(
		__( 'About', 'pumpmedya-sites' ),
		__( 'One office, 26 drivers, no subcontracting.', 'pumpmedya-sites' ),
		__( 'Marcus Feldman drove in London for eight years before starting Belgrave Executive Cars in 2006 with two cars and a mobile phone. The rule then is the rule now: if we cannot cover a job with our own driver, we say so rather than pass it on.', 'pumpmedya-sites' )
	),

	pumppress_sites_chauffeur_section(
		pumppress_sites_columns(
			pumppress_sites_chauffeur_image( 'garage.svg', __( 'Cars being prepared before the morning runs', 'pumpmedya-sites' ) ),
			pumppress_sites_join(
				array(
					pumppress_sites_chauffeur_intro(
						__( 'How we work', 'pumpmedya-sites' ),
						__( 'Employed, not gig.', 'pumpmedya-sites' ),
						__( 'Every driver is on our payroll, holds a TfL private hire licence and works a rota we publish a fortnight ahead. That is why the same three or four faces turn up for an account client rather than whoever happened to accept the job.', 'pumpmedya-sites' )
					),
					pumppress_sites_paragraph( pumppress_sites_text( __( 'Cars are valeted between every journey and go back to the workshop at 20,000 miles rather than when something goes wrong. Nothing in the fleet is older than three years, and every vehicle carries a spare charging cable, umbrellas and a first aid kit.', 'pumpmedya-sites' ) ), 'muted', '' ),
					pumppress_sites_chauffeur_stat_grid( pumppress_sites_chauffeur_stats(), 4, '7rem', '50' ),
				)
			),
			'50%',
			'center'
		),
		false,
		false,
		'',
		false
	),

	pumppress_sites_chauffeur_section(
		pumppress_sites_join(
			array(
				pumppress_sites_chauffeur_intro(
					__( 'Driver vetting', 'pumpmedya-sites' ),
					__( 'Four checks before anyone carries a client.', 'pumpmedya-sites' ),
					__( 'A private hire licence is the floor, not the standard. This is what we add on top, and we re-run it rather than filing it once.', 'pumpmedya-sites' )
				),
				pumppress_sites_chauffeur_steps(
					array(
						array( __( 'Enhanced DBS, renewed yearly', 'pumpmedya-sites' ), __( 'Every driver holds a current enhanced disclosure. We re-run it annually rather than waiting for licence renewal.', 'pumpmedya-sites' ) ),
						array( __( 'Five years of history checked', 'pumpmedya-sites' ), __( 'References taken and verified for the previous five years of employment, with any gap explained in writing.', 'pumpmedya-sites' ) ),
						array( __( 'Advanced driving assessment', 'pumpmedya-sites' ), __( 'A four hour on-road assessment before a driver carries a client, then a reassessment every two years.', 'pumpmedya-sites' ) ),
						array( __( 'Confidentiality agreement', 'pumpmedya-sites' ), __( 'Signed by every driver and everyone in the duty office. What is said in the car stays in the car.', 'pumpmedya-sites' ) ),
					)
				),
			)
		),
		true
	),

	pumppress_sites_chauffeur_section(
		pumppress_sites_join(
			array(
				pumppress_sites_chauffeur_intro(
					__( 'The office', 'pumpmedya-sites' ),
					__( 'Who answers the phone.', 'pumpmedya-sites' ),
					__( 'Three of the people you will deal with. The duty office is staffed through the night, so the number on this page is the number at four in the morning as well.', 'pumpmedya-sites' )
				),
				pumppress_sites_grid( implode( "\n\n", $pumppress_sites_chauffeur_people ), 3, '15rem', '60', '30px' ),
			)
		)
	),

	pumppress_sites_chauffeur_section(
		pumppress_sites_columns(
			pumppress_sites_join(
				array(
					pumppress_sites_chauffeur_intro(
						__( 'Licensing and insurance', 'pumpmedya-sites' ),
						__( 'The paperwork, in one place.', 'pumpmedya-sites' ),
						__( 'We are happy to send certificates before an account opens. Procurement teams usually ask for all four of these, so we keep them current and dated.', 'pumpmedya-sites' )
					),
					pumppress_sites_chauffeur_checklist( $pumppress_sites_chauffeur_papers ),
					pumppress_sites_buttons( array( pumppress_sites_chauffeur_button( __( 'Ask for the certificates', 'pumpmedya-sites' ), pumppress_sites_chauffeur_url( 'contact' ), 'line' ) ), '50' ),
				)
			),
			pumppress_sites_chauffeur_image( 'road.svg', __( 'A motorway leg out of London at dusk', 'pumpmedya-sites' ) ),
			'50%',
			'center'
		),
		false,
		true,
		'',
		false
	),

	pumppress_sites_chauffeur_band(
		__( 'Talk to the duty office, whatever the hour.', 'pumpmedya-sites' ),
		array( __( 'See the fleet', 'pumpmedya-sites' ), pumppress_sites_chauffeur_url( 'fleet' ) )
	),
);

echo pumppress_sites_join( $pumppress_sites_chauffeur_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts in includes/sections.php.
