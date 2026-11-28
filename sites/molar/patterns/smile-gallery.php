<?php
/**
 * Title: Brightside Dental smile gallery
 * Description: Gallery page of a private dental practice: a before and after case, what every case involved and six pictures of the practice.
 * Categories: pumpmedya-sites
 * Keywords: dentist, gallery, smiles, results, before and after
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_molar_blocks = array(
	pumppress_sites_molar_page_header(
		__( 'Smile gallery', 'pumpmedya-sites' ),
		__( 'Real cases, with the time and the price attached.', 'pumpmedya-sites' ),
		__( 'Photographed in our own surgery on the same camera and the same lighting, before and after, with the patient\'s written consent. Nothing is retouched, and results vary between people.', 'pumpmedya-sites' )
	),

	pumppress_sites_section( pumppress_sites_molar_smile_case( 0 ) ),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_molar_intro(
					__( 'Every case shown', 'pumpmedya-sites' ),
					__( 'What each one involved.', 'pumpmedya-sites' )
				),
				pumppress_sites_molar_case_rows(),
			)
		),
		'surface-soft'
	),

	pumppress_sites_section(
		pumppress_sites_join(
			array(
				pumppress_sites_molar_intro(
					__( 'The practice', 'pumpmedya-sites' ),
					__( 'Six surgeries, one decontamination room, no queue in the corridor.', 'pumpmedya-sites' ),
					__( 'Ground floor is fully accessible. The first floor has the orthodontic and scanning rooms, reached by stairs or a lift.', 'pumpmedya-sites' )
				),
				pumppress_sites_molar_gallery_grid(),
			)
		)
	),

	pumppress_sites_molar_band_book(
		__( 'Want to know what your case would involve?', 'pumpmedya-sites' ),
		__( 'Consultations for Invisalign and implants are free. Everything else starts with the £45 examination.', 'pumpmedya-sites' ),
		__( 'Book a consultation', 'pumpmedya-sites' )
	),
);

return pumppress_sites_join( $pumppress_sites_molar_blocks );
