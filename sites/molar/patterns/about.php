<?php
/**
 * Title: Brightside Dental about
 * Description: About page of a private dental practice: the story, figures, the six clinicians you meet first, the nervous patient promises in full and standards and inspections.
 * Categories: pumpmedya-sites
 * Keywords: dentist, about, team, GDC, CQC
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_molar_stats = array();
foreach (
	array(
		/* translators: %s: number of years. */
		array( sprintf( __( '%s yrs', 'pumpmedya-sites' ), pumppress_sites_molar_years() ), __( 'on Otley Road', 'pumpmedya-sites' ) ),
		array( '6', __( 'surgeries, 11 clinicians', 'pumpmedya-sites' ) ),
		array( '4.9', __( 'from 512 reviews', 'pumpmedya-sites' ) ),
		array( '900+', __( 'implants placed', 'pumpmedya-sites' ) ),
	) as $pumppress_sites_molar_stat
) {
	$pumppress_sites_molar_stats[] = '<!-- wp:group {"style":{"border":{"left":{"color":"var:preset|color|accent","style":"solid","width":"3px"}},"spacing":{"padding":{"left":"16px"},"blockGap":"2px"}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group" style="border-left-color:var(--wp--preset--color--accent);border-left-style:solid;border-left-width:3px;padding-left:16px">'
		. pumppress_sites_molar_p( pumppress_sites_text( $pumppress_sites_molar_stat[0] ), array( 'family' => 'display', 'fs' => '36px', 'weight' => '800', 'ls' => '-0.04em', 'lh' => '1.05' ) ) . "\n\n"
		. pumppress_sites_molar_p( pumppress_sites_text( $pumppress_sites_molar_stat[1] ), array( 'color' => 'muted', 'size' => 'small' ) )
		. "</div>\n<!-- /wp:group -->";
}

$pumppress_sites_molar_standards = array_merge(
	pumppress_sites_molar_badges(),
	array(
		__( 'Radiography audited annually against IRMER', 'pumpmedya-sites' ),
		__( 'Complaints answered in writing within three working days', 'pumpmedya-sites' ),
	)
);

$pumppress_sites_molar_blocks = array(
	pumppress_sites_molar_page_header(
		__( 'About Brightside', 'pumpmedya-sites' ),
		__( 'Opened above a bike shop in 2012. Still on the same street.', 'pumpmedya-sites' ),
		__( 'Dr Amara Boateng started with one surgery, one nurse and a rule that has not changed: the price goes on paper before the patient sits down. There are now six surgeries, eleven clinicians and the same rule.', 'pumpmedya-sites' )
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_molar_image( 'reception.svg', __( 'Reception at the practice', 'pumpmedya-sites' ), '4/3', '28px' ),
			pumppress_sites_join(
				array(
					pumppress_sites_heading( __( 'What we do differently.', 'pumpmedya-sites' ) ),
					pumppress_sites_lead( __( 'Nothing exotic. We publish prices, we book longer appointments than the average practice, and we photograph every case so you can see the work rather than take our word for it.', 'pumpmedya-sites' ) ),
					pumppress_sites_grid( implode( "\n\n", $pumppress_sites_molar_stats ), 4, '8rem', '50', '16px' ),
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
				pumppress_sites_molar_intro(
					__( 'The team', 'pumpmedya-sites' ),
					__( 'Eleven clinicians. These six you will meet first.', 'pumpmedya-sites' ),
					__( 'Every clinician here is registered with the General Dental Council. Numbers are shown so you can check any of us on the register.', 'pumpmedya-sites' )
				),
				pumppress_sites_molar_team_grid( 6 ),
			)
		),
		'',
		true
	),

	pumppress_sites_molar_ink_section(
		pumppress_sites_join(
			array(
				pumppress_sites_molar_intro(
					__( 'Nervous patients', 'pumpmedya-sites' ),
					__( 'The six promises, in full.', 'pumpmedya-sites' ),
					__( 'Tell reception when you book and the note goes on your file. It stays there, so you never have to explain it again.', 'pumpmedya-sites' ),
					'on-ink'
				),
				pumppress_sites_molar_promise_tiles(),
			)
		)
	),

	pumppress_sites_section(
		pumppress_sites_columns(
			pumppress_sites_join(
				array(
					pumppress_sites_heading( __( 'Standards and inspections.', 'pumpmedya-sites' ) ),
					pumppress_sites_lead( __( 'We are inspected by the Care Quality Commission, our clinicians are on the GDC register, and our decontamination room is audited twice a year. The last CQC report is on the wall in reception and posted on request.', 'pumpmedya-sites' ) ),
					'<!-- wp:group {"style":{"spacing":{"margin":{"top":"20px"}}},"layout":{"type":"default"}} -->' . "\n"
						. '<div class="wp-block-group" style="margin-top:20px">' . pumppress_sites_molar_ticks( $pumppress_sites_molar_standards, 'muted', '' ) . "</div>\n<!-- /wp:group -->",
				)
			),
			pumppress_sites_molar_image( 'surgery-one.svg', __( 'A surgery at the practice', 'pumpmedya-sites' ), '4/3', '28px' ),
			'50%',
			'center'
		),
		'',
		false,
		'',
		false
	),

	pumppress_sites_molar_band_book(
		__( 'Come and see the place first.', 'pumpmedya-sites' ),
		__( 'Ask reception for a look round before you book anything. It takes ten minutes and costs nothing.', 'pumpmedya-sites' ),
		__( 'Arrange a visit', 'pumpmedya-sites' )
	),
);

return pumppress_sites_join( $pumppress_sites_molar_blocks );
