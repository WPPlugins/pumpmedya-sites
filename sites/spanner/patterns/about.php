<?php
/**
 * Title: Radley Heating about
 * Description: About page of an emergency plumber and heating engineer: employed engineers, the team, what you can hold the firm to and the workshop.
 * Categories: pumpmedya-sites
 * Keywords: plumber, about, team, engineers, gas safe
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_spanner_blocks = array(
	pumppress_sites_spanner_page_header(
		__( 'About us', 'pumpmedya-sites' ),
		__( 'Six vans, eleven engineers, one phone number.', 'pumpmedya-sites' ),
		__( 'Dan Radley started the firm in 2006 with one van and a rota he covered himself. The rota is now shared by eleven employed engineers, and it is still an engineer who answers the phone at two in the morning.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_spanner_image( 'van.svg', __( 'Radley Heating engineers loading a van', 'pumpmedya-sites' ), '4/3', '4px' ),
			pumppress_sites_join(
				array(
					pumppress_sites_heading( __( 'We employ our engineers. That is the whole difference.', 'pumpmedya-sites' ) ),
					pumppress_sites_lead( __( 'Subcontracted emergency work is a lottery: the firm you rang takes the booking, sells it on, and whoever turns up has no reason to see you again. Every Radley engineer is on our payroll, on our rota and on the same fixed prices, so the person at your door has to face you next winter as well.', 'pumpmedya-sites' ) ),
					pumppress_sites_spanner_stats(
						array(
							array( '11', __( 'employed engineers, no subcontractors', 'pumpmedya-sites' ) ),
							array( '94%', __( 'of emergency calls reached inside 90 minutes last year', 'pumpmedya-sites' ) ),
							array( '2,140', __( 'call-outs completed in the last twelve months', 'pumpmedya-sites' ) ),
						)
					),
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
				pumppress_sites_spanner_intro(
					__( 'The team', 'pumpmedya-sites' ),
					__( 'The people who turn up.', 'pumpmedya-sites' ),
					__( 'Every engineer carries a Gas Safe card with their photo and their own licence number. Ask to see it at the door; we would rather you did.', 'pumpmedya-sites' )
				),
				pumppress_sites_spanner_team(),
			)
		),
		'',
		true
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Our promise', 'pumpmedya-sites' ), 'accent-deep' ),
				pumppress_sites_heading( __( 'What you can hold us to.', 'pumpmedya-sites' ) ),
				pumppress_sites_spanner_steps(),
				pumppress_sites_spanner_trust( true ),
			)
		),
		'surface'
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_join(
				array(
					pumppress_sites_spanner_intro(
						__( 'The workshop', 'pumpmedya-sites' ),
						__( 'Parts on the shelf, not on order.', 'pumpmedya-sites' ),
						__( 'We hold pumps, diverter valves, plate heat exchangers, expansion vessels, fans and PCBs for the boilers that fill South London lofts and airing cupboards. The van is loaded for the week and topped up from the unit in Croydon every morning, which is why so many faults are fixed on the first visit rather than the third.', 'pumpmedya-sites' )
					),
					pumppress_sites_buttons( array( pumppress_sites_spanner_button( __( 'What we work on', 'pumpmedya-sites' ), pumppress_sites_spanner_url( 'services' ), 'line' ) ), '40' ),
				)
			),
			pumppress_sites_spanner_image( 'workshop.svg', __( 'Heating parts held in stock at the Croydon unit', 'pumpmedya-sites' ), '4/3', '4px' ),
			'50%',
			'center'
		),
		'',
		false,
		'',
		false
	),

	pumppress_sites_spanner_band(
		__( 'Talk to an engineer, not a script.', 'pumpmedya-sites' ),
		__( 'Engineers on call 24 hours, every day of the year.', 'pumpmedya-sites' )
	),
);

return pumppress_sites_join( $pumppress_sites_spanner_blocks );
