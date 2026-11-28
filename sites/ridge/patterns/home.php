<?php
/**
 * Title: Ashworth Roofing home
 * Description: Front page of a roofing contractor: hero with the guarantee badge, the photo to price card, a covering picker, services, how it works, recent work and reviews.
 * Categories: pumpmedya-sites
 * Keywords: roofing, roofer, scaffolding, guttering, storm repairs
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

/* translators: %s: phone number. */
$pumppress_sites_ridge_call = sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_ridge_phone() );

/* translators: 1: rating, 2: number of reviews. */
$pumppress_sites_ridge_rating = sprintf( __( '%1$s out of 5 from %2$s reviews.', 'pumpmedya-sites' ), '4.9', '186' );

$pumppress_sites_ridge_proof = array();
foreach (
	array(
		array( '4.9', __( '186 Google reviews', 'pumpmedya-sites' ) ),
		array( pumppress_sites_ridge_years(), __( 'years on Sheffield roofs', 'pumpmedya-sites' ) ),
		array( __( '24 hr', 'pumpmedya-sites' ), __( 'storm call-out', 'pumpmedya-sites' ) ),
	) as $pumppress_sites_ridge_fact
) {
	$pumppress_sites_ridge_proof[] = '<!-- wp:group {"style":{"spacing":{"blockGap":"2px"}},"layout":{"type":"flex","orientation":"vertical"}} -->' . "\n"
		. '<div class="wp-block-group">'
		. pumppress_sites_ridge_p(
			pumppress_sites_text( $pumppress_sites_ridge_fact[0] ),
			array(
				'color'     => 'base',
				'font'      => 'display',
				'px'        => '26px',
				'weight'    => '700',
				'spacing'   => '0.02em',
				'line'      => '1.2',
				'transform' => 'uppercase',
			)
		) . "\n\n"
		. pumppress_sites_ridge_label( $pumppress_sites_ridge_fact[1], 'on-slate-soft', '12px', '0.1em' )
		. "</div>\n<!-- /wp:group -->";
}

$pumppress_sites_ridge_hero_text = pumppress_sites_join(
	array(
		pumppress_sites_eyebrow( __( 'Sheffield and South Yorkshire · roofing since 1988', 'pumpmedya-sites' ), 'blush' ),
		"<!-- wp:heading {\"level\":1,\"style\":{\"typography\":{\"fontSize\":\"clamp(2.875rem, 6.4vw, 5.75rem)\"}}} -->\n<h1 class=\"wp-block-heading\" style=\"font-size:clamp(2.875rem, 6.4vw, 5.75rem)\">" . esc_html__( 'Send a photo.', 'pumpmedya-sites' ) . '<br><mark style="background-color:transparent" class="has-inline-color has-blush-color">' . esc_html__( 'Get a price today.', 'pumpmedya-sites' ) . "</mark></h1>\n<!-- /wp:heading -->",
		pumppress_sites_lead( __( 'Slate, tile, flat and lead, with our own scaffold crew. Most repairs are priced off a photograph the same working day, and nothing goes on the roof until the number is in writing.', 'pumpmedya-sites' ), 'on-slate' ),
		pumppress_sites_buttons(
			array(
				pumppress_sites_ridge_button( $pumppress_sites_ridge_call, pumppress_sites_ridge_phone_href() ),
				pumppress_sites_ridge_button( __( 'WhatsApp a photo', 'pumpmedya-sites' ), pumppress_sites_ridge_whatsapp(), 'ghost' ),
			),
			'40'
		),
		'<!-- wp:group {"style":{"border":{"top":{"color":"#ffffff33","style":"solid","width":"2px"}},"spacing":{"margin":{"top":"var:preset|spacing|50"},"padding":{"top":"20px"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->' . "\n"
			. '<div class="wp-block-group" style="border-top-color:#ffffff33;border-top-style:solid;border-top-width:2px;margin-top:var(--wp--preset--spacing--50);padding-top:20px">' . implode( "\n\n", $pumppress_sites_ridge_proof ) . "</div>\n<!-- /wp:group -->",
	)
);

$pumppress_sites_ridge_shelf_rows = array();
foreach (
	array(
		array( __( 'Same day', 'pumpmedya-sites' ), __( 'Repairs, slipped slates, split flashings and blocked gutters priced from your photo before the yard shuts.', 'pumpmedya-sites' ) ),
		array( __( '2 days', 'pumpmedya-sites' ), __( 'Re-roofs and flat roofs: we come out, fly the drone, and the written quote follows within two working days.', 'pumpmedya-sites' ) ),
		array( __( '24 hours', 'pumpmedya-sites' ), __( 'Storm damage: sheeted and made safe first, priced afterwards, whatever the weather is doing.', 'pumpmedya-sites' ) ),
	) as $pumppress_sites_ridge_row
) {
	$pumppress_sites_ridge_shelf_rows[] = '<!-- wp:group {"className":"ridge-shelf-row","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group ridge-shelf-row">'
		. pumppress_sites_ridge_label( $pumppress_sites_ridge_row[0], 'accent', '13px', '0.1em' ) . "\n\n"
		. pumppress_sites_paragraph( pumppress_sites_text( $pumppress_sites_ridge_row[1] ), 'muted', '' )
		. "</div>\n<!-- /wp:group -->";
}

$pumppress_sites_ridge_shelf = pumppress_sites_join(
	array(
		pumppress_sites_intro(
			__( 'How the price happens', 'pumpmedya-sites' ),
			__( 'No survey fee. No sales visit.', 'pumpmedya-sites' ),
			__( 'A photograph from the pavement tells us more than most people expect. If it does not, we say so and book a proper look rather than guessing at a number.', 'pumpmedya-sites' )
		),
		'<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|contrast","style":"solid","width":"3px"}},"spacing":{"margin":{"top":"24px"},"padding":{"top":"20px"},"blockGap":"14px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--contrast);border-top-style:solid;border-top-width:3px;margin-top:24px;padding-top:20px">' . implode( "\n\n", $pumppress_sites_ridge_shelf_rows ) . "</div>\n<!-- /wp:group -->",
	)
);

$pumppress_sites_ridge_hero_media = pumppress_sites_ridge_cover(
	'hero.svg',
	__( 'A slate roof being re-covered from a scaffold', 'pumpmedya-sites' ),
	pumppress_sites_ridge_badge(),
	array(
		'class'    => 'ridge-hero-media',
		'position' => 'bottom left',
	)
);

$pumppress_sites_ridge_blocks = array(
	// Hero: slate ground, text left, the roof and the guarantee disc right.
	'<!-- wp:group {"className":"ridge-hero","align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"slate","textColor":"base","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group ridge-hero alignfull has-base-color has-slate-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">'
		. pumppress_sites_columns( $pumppress_sites_ridge_hero_text, $pumppress_sites_ridge_hero_media, '53%' )
		. "</div>\n<!-- /wp:group -->",

	pumppress_sites_ridge_felt(),

	// How the price happens, with the photo to price card.
	pumppress_sites_section(
		pumppress_sites_columns( $pumppress_sites_ridge_shelf, pumppress_sites_ridge_quote_card(), '47%' ),
		'',
		false,
		'',
		false
	),

	// Pick your covering.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro(
					__( 'Pick your covering', 'pumpmedya-sites' ),
					__( 'Four roofs, four different jobs.', 'pumpmedya-sites' ),
					__( 'What a roof costs and how long it lasts depends on what is on it. Here is what we charge for each, and what we do differently from the firm that quoted you off the back of a van.', 'pumpmedya-sites' )
				),
				pumppress_sites_ridge_roof_picker(),
			)
		),
		'surface'
	),

	// What we do.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro(
					__( 'What we do', 'pumpmedya-sites' ),
					__( 'Roofs, gutters, chimneys, scaffold.', 'pumpmedya-sites' ),
					__( 'One crew and one price for the lot. Starting figures below; every job is quoted in writing after we have seen it.', 'pumpmedya-sites' )
				),
				pumppress_sites_ridge_service_board(),
			)
		)
	),

	// How it works.
	pumppress_sites_ridge_dark_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'How it works', 'pumpmedya-sites' ), 'blush' ),
				pumppress_sites_heading( __( 'Four steps, and you can hold us to all of them.', 'pumpmedya-sites' ) ),
				pumppress_sites_ridge_steps(),
			)
		)
	),

	// Recent work.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro(
					__( 'Recent work', 'pumpmedya-sites' ),
					__( 'Shot from the drone, not the brochure.', 'pumpmedya-sites' ),
					__( 'Every job is photographed before we start and again the morning the scaffold comes down.', 'pumpmedya-sites' )
				),
				pumppress_sites_ridge_project_cards( 6 ),
				pumppress_sites_buttons( array( pumppress_sites_ridge_button( __( 'See the full set', 'pumpmedya-sites' ), pumppress_sites_ridge_url( 'our-work' ), 'line' ) ), '50' ),
			)
		)
	),

	// Reviews.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Reviews', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( $pumppress_sites_ridge_rating ),
				pumppress_sites_ridge_reviews(),
			)
		),
		'surface'
	),

	pumppress_sites_ridge_band( __( 'Photograph it now, know the price by teatime.', 'pumpmedya-sites' ), pumppress_sites_ridge_hours() ),
);

return pumppress_sites_join( $pumppress_sites_ridge_blocks );
