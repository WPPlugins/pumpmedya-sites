<?php
/**
 * Title: Ashworth Roofing about
 * Description: About page of a roofing contractor: the family and the crew, the 20 year guarantee, what you can hold the firm to and the registrations.
 * Categories: pumpmedya-sites
 * Keywords: roofing, about, guarantee, team
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

/* translators: %s: number of years. */
$pumppress_sites_ridge_title = sprintf( __( 'Two generations, one yard, %s winters.', 'pumpmedya-sites' ), pumppress_sites_ridge_years() );

$pumppress_sites_ridge_how = pumppress_sites_join(
	array(
		pumppress_sites_eyebrow( __( 'How we work', 'pumpmedya-sites' ) ),
		pumppress_sites_heading( __( 'Employed roofers, not whoever answered the phone.', 'pumpmedya-sites' ) ),
		pumppress_sites_lead( __( 'Everyone on your roof is on our payroll, CSCS carded and insured through us. That is why the same faces come back on day four, and why we can put a 20-year guarantee behind the work rather than a phone number that stops answering.', 'pumpmedya-sites' ) ),
		pumppress_sites_ridge_stats(
			array(
				array( '10', __( 'roofers and scaffolders, all employed', 'pumpmedya-sites' ) ),
				array( '72%', __( 'of work from repeat customers and their neighbours', 'pumpmedya-sites' ) ),
				array( '£5m', __( 'public liability, certificate sent with every quote', 'pumpmedya-sites' ) ),
			)
		),
	)
);

$pumppress_sites_ridge_guarantee = pumppress_sites_join(
	array(
		pumppress_sites_eyebrow( __( 'The guarantee', 'pumpmedya-sites' ) ),
		pumppress_sites_heading( __( 'Twenty years, in your name.', 'pumpmedya-sites' ) ),
		pumppress_sites_lead( __( 'Every re-roof and flat roof is registered on the day we strike the scaffold. It covers our workmanship, it transfers once if you sell the house, and it sits on top of whatever the manufacturer gives you on the materials. Repairs carry two years on the same terms.', 'pumpmedya-sites' ) ),
		pumppress_sites_buttons( array( pumppress_sites_ridge_button( __( 'Ask us about your roof', 'pumpmedya-sites' ), pumppress_sites_ridge_url( 'contact' ) ) ), '40' ),
	)
);

$pumppress_sites_ridge_blocks = array(
	pumppress_sites_ridge_page_header(
		__( 'About us', 'pumpmedya-sites' ),
		$pumppress_sites_ridge_title,
		__( 'Ken Ashworth started slating terraces in Walkley in 1988. His daughter Claire runs the yard now, with eight roofers, two scaffolders and a drone that saves everyone a ladder.', 'pumpmedya-sites' )
	),

	// How we work.
	pumppress_sites_section(
		pumppress_sites_columns(
			'<!-- wp:group {"className":"ridge-frame","layout":{"type":"default"}} -->' . "\n" . '<div class="wp-block-group ridge-frame">' . pumppress_sites_ridge_image( 'team.svg', __( 'The Ashworth Roofing crew on a scaffold', 'pumpmedya-sites' ), '4/3' ) . "</div>\n<!-- /wp:group -->",
			$pumppress_sites_ridge_how,
			'48%',
			'center'
		),
		'',
		false,
		'',
		false
	),

	// The guarantee.
	pumppress_sites_section(
		pumppress_sites_columns(
			$pumppress_sites_ridge_guarantee,
			pumppress_sites_join(
				array(
					'<!-- wp:group {"style":{"spacing":{"margin":{"bottom":"24px"}}},"layout":{"type":"default"}} -->' . "\n" . '<div class="wp-block-group" style="margin-bottom:24px">' . pumppress_sites_ridge_badge() . "</div>\n<!-- /wp:group -->",
					'<!-- wp:group {"className":"ridge-frame","layout":{"type":"default"}} -->' . "\n" . '<div class="wp-block-group ridge-frame">' . pumppress_sites_ridge_image( 'yard.svg', __( 'The yard at Parkwood, Sheffield', 'pumpmedya-sites' ), '4/3' ) . "</div>\n<!-- /wp:group -->",
				)
			),
			'50%',
			'center'
		),
		'surface',
		false,
		'',
		false
	),

	// Our promise.
	pumppress_sites_ridge_dark_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Our promise', 'pumpmedya-sites' ), 'blush' ),
				pumppress_sites_heading( __( 'What you can hold us to.', 'pumpmedya-sites' ) ),
				pumppress_sites_ridge_steps(),
			)
		)
	),

	pumppress_sites_ridge_band( __( 'Talk to Claire at the yard.', 'pumpmedya-sites' ), pumppress_sites_ridge_hours() ),
);

return pumppress_sites_join( $pumppress_sites_ridge_blocks );
