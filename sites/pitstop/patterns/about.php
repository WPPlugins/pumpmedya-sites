<?php
/**
 * Title: Fenwick Autos about
 * Description: About page of an MOT centre and garage: the story, the numbers, the team, the four promises, questions and answers, and a booking band.
 * Categories: pumpmedya-sites
 * Keywords: garage, about, team, faq, promises
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_pitstop_blocks = array(
	pumppress_sites_pitstop_page_header(
		__( 'About us', 'pumpmedya-sites' ),
		__( 'Two ramps in 2006. Five bays now.', 'pumpmedya-sites' ),
		__( 'Paul Fenwick left a main dealer in 2006 because he was tired of selling work nobody needed. The rule he opened with is still the rule: ring the customer, show the part, quote the job.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_pitstop_image( 'workshop.svg', __( 'Inside the Fenwick Autos workshop', 'pumpmedya-sites' ), '4/3', '4px' ),
			pumppress_sites_join(
				array(
					pumppress_sites_heading( __( 'Independent, and staying that way.', 'pumpmedya-sites' ) ),
					pumppress_sites_lead( __( 'Six of us, all employed, all on the same site. We are a DVSA approved MOT centre VTS 41892, so your test is done here rather than driven across town. The viewing window into the MOT bay is there for a reason: you are welcome to watch your own test.', 'pumpmedya-sites' ) ),
					pumppress_sites_pitstop_stats(
						array(
							array( '5', __( 'bays, one of them a dedicated MOT lane', 'pumpmedya-sites' ) ),
							array( '72%', __( 'of work from returning customers', 'pumpmedya-sites' ) ),
							array( __( '2 yr', 'pumpmedya-sites' ), __( 'guarantee on parts and labour', 'pumpmedya-sites' ) ),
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
				pumppress_sites_eyebrow( __( 'The people', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'Who is under your car.', 'pumpmedya-sites' ) ),
				pumppress_sites_pitstop_team(),
			)
		),
		'',
		true
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'What you can hold us to', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'The four things we promise.', 'pumpmedya-sites' ) ),
				pumppress_sites_pitstop_steps(),
				pumppress_sites_pitstop_group(
					pumppress_sites_pitstop_tags(
						array(
							pumppress_sites_pitstop_vts_line(),
							__( 'Good Garage Scheme member', 'pumpmedya-sites' ),
							__( 'IMI qualified technicians', 'pumpmedya-sites' ),
							__( 'Class 4 and Class 7 testing', 'pumpmedya-sites' ),
						)
					),
					array( 'mt' => '36px' )
				),
			)
		),
		'surface'
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_eyebrow( __( 'Questions we get daily', 'pumpmedya-sites' ) ),
				pumppress_sites_heading( __( 'Straight answers.', 'pumpmedya-sites' ) ),
				pumppress_sites_pitstop_faqs(),
			)
		)
	),

	pumppress_sites_pitstop_band( __( 'Bring it in and see for yourself.', 'pumpmedya-sites' ), pumppress_sites_pitstop_address(), __( 'Book a slot', 'pumpmedya-sites' ), pumppress_sites_pitstop_url( 'contact' ) ),
);

return pumppress_sites_join( $pumppress_sites_pitstop_blocks );
