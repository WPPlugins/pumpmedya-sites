<?php
/**
 * Title: Radley Heating home
 * Description: Front page of an emergency plumber and heating engineer: hero with the arrival board, fault picker, price list, services, how a call-out runs, recent call-outs and reviews.
 * Categories: pumpmedya-sites
 * Keywords: plumber, heating, boiler, emergency, prices
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

/* translators: %s: Gas Safe registration number. */
$pumppress_sites_spanner_badge = sprintf( __( '24 hr Gas Safe %s', 'pumpmedya-sites' ), pumppress_sites_spanner_gas_safe() );

/* translators: %s: phone number. */
$pumppress_sites_spanner_call = sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_spanner_phone() );

/* translators: 1: rating, 2: number of reviews. */
$pumppress_sites_spanner_rating = sprintf( __( '%1$s out of 5 across %2$s reviews.', 'pumpmedya-sites' ), '4.9', '486' );

$pumppress_sites_spanner_proof = array();
foreach (
	array(
		array( '4.9', __( 'from 486 Google reviews', 'pumpmedya-sites' ) ),
		array( '£89', __( 'fixed daytime call-out, first hour included', 'pumpmedya-sites' ) ),
		/* translators: %s: number of years. */
		array( sprintf( __( '%s yrs', 'pumpmedya-sites' ), pumppress_sites_spanner_years() ), __( 'on South London boilers', 'pumpmedya-sites' ) ),
	) as $pumppress_sites_spanner_fact
) {
	$pumppress_sites_spanner_proof[] = '<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","orientation":"vertical"}} -->' . "\n"
		. '<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontSize":"30px","lineHeight":"1"}},"textColor":"accent","fontFamily":"display"} -->' . "\n"
		. '<p class="has-accent-color has-text-color has-display-font-family" style="font-size:30px;line-height:1">' . pumppress_sites_text( $pumppress_sites_spanner_fact[0] ) . "</p>\n<!-- /wp:paragraph -->\n\n"
		. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"13px","lineHeight":"1.45"}},"textColor":"on-navy-soft"} -->' . "\n"
		. '<p class="has-on-navy-soft-color has-text-color" style="font-size:13px;line-height:1.45">' . pumppress_sites_text( $pumppress_sites_spanner_fact[1] ) . "</p>\n<!-- /wp:paragraph --></div>\n<!-- /wp:group -->";
}

$pumppress_sites_spanner_badge_block = '<!-- wp:group {"style":{"border":{"color":"#ffcc0073","width":"1px","style":"solid","radius":"100px"},"spacing":{"padding":{"top":"8px","bottom":"8px","left":"14px","right":"14px"}}},"textColor":"accent","layout":{"type":"default"}} -->' . "\n"
	. '<div class="wp-block-group has-border-color has-accent-color has-text-color" style="border-color:#ffcc0073;border-style:solid;border-width:1px;border-radius:100px;padding-top:8px;padding-right:14px;padding-bottom:8px;padding-left:14px">'
	. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"13px","fontWeight":"700","letterSpacing":"0.06em","textTransform":"uppercase","lineHeight":"1.3"}}} -->' . "\n"
	. '<p style="font-size:13px;font-weight:700;letter-spacing:0.06em;line-height:1.3;text-transform:uppercase">' . pumppress_sites_text( $pumppress_sites_spanner_badge ) . "</p>\n<!-- /wp:paragraph -->"
	. "</div>\n<!-- /wp:group -->";

$pumppress_sites_spanner_hero_text = pumppress_sites_join(
	array(
		'<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap"}} -->' . "\n" . '<div class="wp-block-group">' . $pumppress_sites_spanner_badge_block . "</div>\n<!-- /wp:group -->",
		"<!-- wp:heading {\"level\":1,\"style\":{\"typography\":{\"fontSize\":\"clamp(2.5rem, 5.6vw, 4.75rem)\"}}} -->\n<h1 class=\"wp-block-heading\" style=\"font-size:clamp(2.5rem, 5.6vw, 4.75rem)\">" . esc_html__( 'No heat, no hot water or water on the floor?', 'pumpmedya-sites' ) . ' <mark style="background-color:transparent" class="has-inline-color has-accent-color">' . esc_html__( 'We are 90 minutes away.', 'pumpmedya-sites' ) . "</mark></h1>\n<!-- /wp:heading -->",
		pumppress_sites_lead( __( 'Radley engineers cover Croydon and South London around the clock. You get a fixed call-out price on the phone, an arrival window you can plan around, and the part fitted from the van where we can.', 'pumpmedya-sites' ), 'on-navy' ),
		pumppress_sites_buttons(
			array(
				pumppress_sites_spanner_button( $pumppress_sites_spanner_call, pumppress_sites_spanner_phone_href() ),
				pumppress_sites_spanner_button( __( 'Book a non-urgent visit', 'pumpmedya-sites' ), pumppress_sites_spanner_url( 'contact' ), 'ghost' ),
			),
			'40'
		),
		'<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->' . "\n"
			. '<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--50)">' . implode( "\n\n", $pumppress_sites_spanner_proof ) . "</div>\n<!-- /wp:group -->",
	)
);

$pumppress_sites_spanner_strip_tag = '<!-- wp:group {"style":{"spacing":{"padding":{"top":"12px","bottom":"12px","left":"20px","right":"20px"}}},"backgroundColor":"accent","textColor":"navy","layout":{"type":"default"}} -->' . "\n"
	. '<div class="wp-block-group has-navy-color has-accent-background-color has-text-color has-background" style="padding-top:12px;padding-right:20px;padding-bottom:12px;padding-left:20px">'
	. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"14px","fontWeight":"700","letterSpacing":"0.06em","textTransform":"uppercase","lineHeight":"1.3"}}} -->' . "\n"
	. '<p style="font-size:14px;font-weight:700;letter-spacing:0.06em;line-height:1.3;text-transform:uppercase">' . pumppress_sites_text( __( 'Every engineer employed, carded and DBS checked', 'pumpmedya-sites' ) ) . "</p>\n<!-- /wp:paragraph -->"
	. "</div>\n<!-- /wp:group -->";

$pumppress_sites_spanner_blocks = array(
	// Hero: navy ground, text left, the arrival board right.
	'<!-- wp:group {"className":"spanner-hero","align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"navy","textColor":"base","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group spanner-hero alignfull has-base-color has-navy-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">'
		. pumppress_sites_columns( $pumppress_sites_spanner_hero_text, pumppress_sites_spanner_dispatch(), '58%' )
		. "</div>\n<!-- /wp:group -->",

	// Photo strip with the tag.
	pumppress_sites_spanner_cover(
		'hero.svg',
		__( 'A Radley engineer working on a heating system', 'pumpmedya-sites' ),
		$pumppress_sites_spanner_strip_tag,
		array(
			'class'      => 'spanner-strip',
			'min_height' => 300,
			'overlay'    => 'navy-deep',
			'dim'        => 20,
			'position'   => 'bottom left',
			'align'      => 'full',
		)
	),

	// Covered postcodes.
	pumppress_sites_spanner_codes_strip(),

	// Fault picker.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_spanner_intro(
					__( 'Tell us the symptom', 'pumpmedya-sites' ),
					__( 'Most of what we get called to is one of six things.', 'pumpmedya-sites' ),
					__( 'Pick the one that matches and you will see the usual cause, how long it takes and what it costs. Tell the same thing to the engineer on the phone and we can bring the part with us.', 'pumpmedya-sites' )
				),
				pumppress_sites_spanner_faults(),
			)
		)
	),

	// Prices.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_spanner_intro(
					__( 'Prices', 'pumpmedya-sites' ),
					__( 'Our price list, in full, before you ring.', 'pumpmedya-sites' ),
					__( 'No booking fee, no fuel surcharge, no minimum spend. Evening rate runs from 18:00 to 07:00 and all day Sunday, and you are told which rate applies before an engineer sets off.', 'pumpmedya-sites' )
				),
				'<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->' . "\n"
					. '<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--50)">' . pumppress_sites_spanner_price_table( __( 'An engineer at your door within 90 minutes, or the call-out is free. That applies to emergencies inside the postcodes listed above, and it is the call-out charge we waive, not the parts.', 'pumpmedya-sites' ) ) . "</div>\n<!-- /wp:group -->",
			)
		),
		'surface'
	),

	// What we do.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_spanner_intro(
					__( 'What we do', 'pumpmedya-sites' ),
					__( 'Emergencies at 3am, and the boring jobs at 3pm.', 'pumpmedya-sites' ),
					__( 'The same engineers do both, which is why the diary never runs out of emergency slots.', 'pumpmedya-sites' )
				),
				pumppress_sites_spanner_service_cards(),
				'<!-- wp:group {"style":{"spacing":{"margin":{"top":"44px"}}},"layout":{"type":"default"}} -->' . "\n"
					. '<div class="wp-block-group" style="margin-top:44px">' . pumppress_sites_eyebrow( __( 'Boilers we carry parts for', 'pumpmedya-sites' ), 'accent-deep' ) . "\n\n" . pumppress_sites_spanner_brands() . "</div>\n<!-- /wp:group -->",
			)
		),
		'',
		false
	),

	// How a call-out runs.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'How a call-out runs', 'pumpmedya-sites' ), 'accent-deep' ),
				pumppress_sites_heading( __( 'Four steps, and you know the price at step three.', 'pumpmedya-sites' ) ),
				pumppress_sites_spanner_steps(),
			)
		),
		'surface'
	),

	// Recent call-outs.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'This week', 'pumpmedya-sites' ), 'accent-deep' ),
				pumppress_sites_heading( __( 'Recent call-outs.', 'pumpmedya-sites' ) ),
				pumppress_sites_spanner_job_cards( 4 ),
				pumppress_sites_buttons( array( pumppress_sites_spanner_button( __( 'See the full call-out log', 'pumpmedya-sites' ), pumppress_sites_spanner_url( 'call-outs' ), 'line' ) ), '50' ),
			)
		)
	),

	// Reviews.
	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Reviews', 'pumpmedya-sites' ), 'accent-deep' ),
				pumppress_sites_heading( $pumppress_sites_spanner_rating ),
				pumppress_sites_spanner_reviews(),
				pumppress_sites_spanner_trust(),
			)
		),
		'',
		true
	),

	pumppress_sites_spanner_band(
		__( 'One number, every hour of the year.', 'pumpmedya-sites' ),
		__( 'Engineers on call 24 hours, every day of the year. Office and booked work Mon to Fri 7:00 to 19:00, Sat 8:00 to 14:00.', 'pumpmedya-sites' )
	),
);

return pumppress_sites_join( $pumppress_sites_spanner_blocks );
