<?php
/**
 * Title: Belgrave Executive Cars home
 * Description: Front page of a chauffeur and airport transfer company: hero with a fixed price card, airport price table, meet and greet steps, the fleet, corporate accounts, journeys, reviews and figures.
 * Categories: pumpmedya-sites
 * Keywords: chauffeur, airport transfer, executive car, fixed price, fleet
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

/* translators: 1: rating, 2: number of reviews. */
$pumppress_sites_chauffeur_rating = sprintf( __( '%1$s out of 5 across %2$s reviews.', 'pumpmedya-sites' ), '4.9', '384' );

$pumppress_sites_chauffeur_proof = array();
foreach (
	array(
		array( '4.9', __( '384 reviews', 'pumpmedya-sites' ) ),
		array( '26', __( 'employed drivers', 'pumpmedya-sites' ) ),
		array( __( '24/7', 'pumpmedya-sites' ), __( 'duty office', 'pumpmedya-sites' ) ),
	) as $pumppress_sites_chauffeur_fact
) {
	$pumppress_sites_chauffeur_proof[] = pumppress_sites_chauffeur_p(
		pumppress_sites_chauffeur_figure( $pumppress_sites_chauffeur_fact[0], $pumppress_sites_chauffeur_fact[1] ),
		array(
			'color' => 'subtle',
			'type'  => array(
				'fontSize'      => '11px',
				'textTransform' => 'uppercase',
				'letterSpacing' => '0.2em',
			),
		)
	);
}

$pumppress_sites_chauffeur_hero_text = pumppress_sites_join(
	array(
		pumppress_sites_chauffeur_label( __( 'Heathrow and central London · since 2006', 'pumpmedya-sites' ) ),
		"<!-- wp:heading {\"level\":1,\"className\":\"chauffeur-hero-title\"} -->\n<h1 class=\"wp-block-heading chauffeur-hero-title\">" . esc_html__( 'The car is already there.', 'pumpmedya-sites' ) . '<br><mark style="background-color:transparent" class="has-inline-color has-accent-color"><em>' . esc_html__( 'That is the whole service.', 'pumpmedya-sites' ) . "</em></mark></h1>\n<!-- /wp:heading -->",
		pumppress_sites_lead( __( 'Fixed prices agreed before you travel, employed drivers who have been with us for years, and a duty office that watches your flight so nobody has to ring anybody.', 'pumpmedya-sites' ) ),
		pumppress_sites_buttons(
			array(
				pumppress_sites_chauffeur_button( pumppress_sites_chauffeur_call_label(), pumppress_sites_chauffeur_phone_href(), 'champ', true ),
				pumppress_sites_chauffeur_button( __( 'See the journeys', 'pumpmedya-sites' ), pumppress_sites_chauffeur_url( 'journeys' ), 'line', true ),
			),
			'50'
		),
		pumppress_sites_chauffeur_group(
			implode( "\n\n", $pumppress_sites_chauffeur_proof ),
			array(
				'border'  => array( 'top' => pumppress_sites_chauffeur_rule() ),
				'margin'  => array( 'top' => 'var:preset|spacing|50' ),
				'padding' => array( 'top' => '22px' ),
				'gap'     => '26px',
				'layout'  => array(
					'type'     => 'flex',
					'flexWrap' => 'wrap',
				),
			)
		),
	)
);

$pumppress_sites_chauffeur_fleet_rows = array();
foreach ( array( 'executive', 'first', 'people' ) as $pumppress_sites_chauffeur_class ) {
	$pumppress_sites_chauffeur_fleet_rows[] = pumppress_sites_chauffeur_fleet_row( $pumppress_sites_chauffeur_class );
}

$pumppress_sites_chauffeur_blocks = array(
	// Hero: dark street photo, text left, the fixed price card right.
	pumppress_sites_chauffeur_cover(
		'hero.svg',
		'',
		pumppress_sites_columns( $pumppress_sites_chauffeur_hero_text, pumppress_sites_chauffeur_price_card(), '52%', 'center' ),
		array( 'class' => 'chauffeur-hero' )
	),

	// Fixed airport prices.
	pumppress_sites_chauffeur_section(
		pumppress_sites_join(
			array(
				pumppress_sites_chauffeur_head(
					__( 'Fixed airport prices', 'pumpmedya-sites' ),
					__( 'Published, not quoted on the day.', 'pumpmedya-sites' ),
					pumppress_sites_chauffeur_head_lead( __( 'One way from Mayfair, Belgravia and Knightsbridge. Waiting time, parking, tolls and the congestion charge are already in.', 'pumpmedya-sites' ) )
				),
				pumppress_sites_chauffeur_price_table(),
				pumppress_sites_chauffeur_note( __( 'Return journeys booked together take 10 per cent off the second leg. Prices exclude VAT.', 'pumpmedya-sites' ) ),
			)
		)
	),

	// Meet and greet.
	pumppress_sites_chauffeur_section(
		pumppress_sites_join(
			array(
				pumppress_sites_chauffeur_intro(
					__( 'Meet and greet', 'pumpmedya-sites' ),
					__( 'Four things happen before you land.', 'pumpmedya-sites' ),
					__( 'Most of what goes wrong with an airport car goes wrong before anyone gets in it. This is the sequence we run on every arrival, at three in the morning as much as at nine.', 'pumpmedya-sites' )
				),
				pumppress_sites_chauffeur_meet_steps(),
			)
		),
		true
	),

	// The fleet.
	pumppress_sites_chauffeur_section(
		pumppress_sites_join(
			array(
				pumppress_sites_chauffeur_head(
					__( 'The fleet', 'pumpmedya-sites' ),
					__( 'Five classes. All of them ours.', 'pumpmedya-sites' ),
					pumppress_sites_buttons( array( pumppress_sites_chauffeur_button( __( 'Full specifications', 'pumpmedya-sites' ), pumppress_sites_chauffeur_url( 'fleet' ), 'line' ) ), '0' )
				),
				implode( "\n\n", $pumppress_sites_chauffeur_fleet_rows ),
			)
		)
	),

	// Corporate accounts.
	pumppress_sites_chauffeur_section(
		pumppress_sites_columns(
			pumppress_sites_chauffeur_image( 'interior.svg', __( 'Rear cabin of an executive saloon', 'pumpmedya-sites' ) ),
			pumppress_sites_join(
				array(
					pumppress_sites_chauffeur_intro(
						__( 'Corporate accounts', 'pumpmedya-sites' ),
						__( 'Nothing for the traveller to expense.', 'pumpmedya-sites' ),
						__( 'We open accounts for firms booking six journeys a month or more. Bookers get logins with the approval limits you set, and finance gets one invoice a month split the way your cost codes are.', 'pumpmedya-sites' )
					),
					pumppress_sites_chauffeur_checklist(
						array(
							__( 'One consolidated invoice each month, 30 day terms', 'pumpmedya-sites' ),
							__( 'Journeys tagged to cost centres, matters or projects', 'pumpmedya-sites' ),
							__( 'Named account manager and a 24 hour duty phone', 'pumpmedya-sites' ),
							__( 'Carbon figures per journey for the electric fleet', 'pumpmedya-sites' ),
						)
					),
					pumppress_sites_buttons( array( pumppress_sites_chauffeur_button( __( 'Open an account', 'pumpmedya-sites' ), pumppress_sites_chauffeur_url( 'contact' ) ) ), '50' ),
				)
			),
			'50%',
			'center'
		),
		false,
		true,
		'',
		false
	),

	// Journeys.
	pumppress_sites_chauffeur_section(
		pumppress_sites_join(
			array(
				pumppress_sites_chauffeur_intro( __( 'What we are booked for', 'pumpmedya-sites' ), __( 'Six kinds of journey.', 'pumpmedya-sites' ) ),
				pumppress_sites_chauffeur_journey_cards( 3 ),
				pumppress_sites_buttons( array( pumppress_sites_chauffeur_button( __( 'All six, with what is included', 'pumpmedya-sites' ), pumppress_sites_chauffeur_url( 'journeys' ), 'line' ) ), '50' ),
			)
		)
	),

	// Reviews and figures.
	pumppress_sites_chauffeur_section(
		pumppress_sites_join(
			array(
				pumppress_sites_chauffeur_intro( __( 'Clients', 'pumpmedya-sites' ), $pumppress_sites_chauffeur_rating ),
				pumppress_sites_chauffeur_reviews(),
				pumppress_sites_chauffeur_stat_grid( pumppress_sites_chauffeur_stats() ),
			)
		),
		true
	),

	pumppress_sites_chauffeur_band(
		__( 'Tell us the flight number. We will do the rest.', 'pumpmedya-sites' ),
		array( __( 'Request a fixed price', 'pumpmedya-sites' ), pumppress_sites_chauffeur_url( 'contact' ) )
	),
);

echo pumppress_sites_join( $pumppress_sites_chauffeur_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts in includes/sections.php.
