<?php
/**
 * Title: Greenway services
 * Description: Services page of a garden design and build company: six services with starting prices, a rough cost card, a planting list and questions.
 * Categories: pumpmedya-sites
 * Keywords: landscaping, services, prices, planting, faq
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

/* translators: %s: phone number. */
$pumppress_sites_trowel_call = sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_trowel_phone() );

$pumppress_sites_trowel_blocks = array(
	pumppress_sites_trowel_page_header(
		__( 'Services', 'pumpmedya-sites' ),
		__( 'From a drawing on Monday to turf on a Friday.', 'pumpmedya-sites' ),
		__( 'Six things we do, with typical starting prices and how long the work takes on site. Every job is quoted properly after a visit; nothing below is a guess we will change later.', 'pumpmedya-sites' )
	),

	pumppress_sites_section( pumppress_sites_trowel_service_rows() ),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_intro(
				__( 'Rough cost', 'pumpmedya-sites' ),
				__( 'Work out the shape of the number first.', 'pumpmedya-sites' ),
				__( 'Most people want to know whether they are looking at eight thousand or eighty before they give anyone their phone number. Use this, then book a visit if it is close to what you had in mind.', 'pumpmedya-sites' )
			),
			pumppress_sites_trowel_estimator(),
			'48%',
			'center'
		),
		'paper',
		false,
		'',
		false
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_intro(
					__( 'Planting', 'pumpmedya-sites' ),
					__( 'Plants we return to on Surrey clay.', 'pumpmedya-sites' ),
					__( 'Every planting plan is written for the aspect, the soil and how much time you actually want to spend out there. This is a sample of the list we draw from, with the detail that matters when you are standing in the garden centre.', 'pumpmedya-sites' )
				),
				'<!-- wp:group {"style":{"spacing":{"margin":{"top":"34px"}}},"layout":{"type":"default"}} -->' . "\n"
					. '<div class="wp-block-group" style="margin-top:34px">' . pumppress_sites_trowel_plant_table() . "</div>\n<!-- /wp:group -->",
				pumppress_sites_trowel_p( pumppress_sites_text( __( 'Heights are what we expect on our ground in Guildford and Surrey, not the label on the pot.', 'pumpmedya-sites' ) ), array( 'color' => 'subtle', 'fs' => '14px' ) ),
			)
		)
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Questions', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'The five we get asked every week.', 'pumpmedya-sites' ) ),
				pumppress_sites_trowel_faq_list(),
			)
		),
		'paper'
	),

	pumppress_sites_trowel_band(
		__( 'Not sure which of these you need?', 'pumpmedya-sites' ),
		__( 'Send a photo and a rough measurement. We will tell you what the garden actually needs first.', 'pumpmedya-sites' ),
		$pumppress_sites_trowel_call,
		pumppress_sites_trowel_phone_href()
	),
);

return pumppress_sites_join( $pumppress_sites_trowel_blocks );
