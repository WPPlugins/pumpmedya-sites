<?php
/**
 * Title: Lantern book
 * Description: Booking page of a country inn: an enquiry card with call and email buttons, the address, directions, travel without a car, parking and a map placeholder.
 * Categories: pumpmedya-sites
 * Keywords: inn, hotel, booking, contact, directions
 * Viewport Width: 1440
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_lantern_enquiry = pumppress_sites_lantern_card(
	pumppress_sites_join(
		array(
			pumppress_sites_lantern_heading( esc_html__( 'Get in touch', 'pumpmedya-sites' ), 3 ),
			pumppress_sites_paragraph( esc_html__( 'We reply within one working day with availability and a link to confirm.', 'pumpmedya-sites' ), 'muted', '' ),
			pumppress_sites_buttons(
				array(
					pumppress_sites_lantern_button( pumppress_sites_lantern_phone(), pumppress_sites_lantern_phone_href(), 'large' ),
					pumppress_sites_lantern_button( pumppress_sites_lantern_email(), 'mailto:' . pumppress_sites_lantern_email(), 'ghost' ),
				),
				'30'
			),
			'<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"16px"},"margin":{"top":"var:preset|spacing|30"},"blockGap":"4px"}},"layout":{"type":"default"}} -->' . "\n"
				. '<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--30);padding-top:16px">'
				. pumppress_sites_lantern_p(
					esc_html__( 'Bringing a dog', 'pumpmedya-sites' ),
					array(
						'color'  => 'contrast',
						'px'     => '15px',
						'weight' => '500',
					)
				) . "\n\n"
				. pumppress_sites_lantern_p(
					esc_html__( 'We will offer Nab Scar or Rydal Water, both with their own doors to the garden.', 'pumpmedya-sites' ),
					array(
						'color' => 'subtle',
						'px'    => '13px',
					)
				)
				. "</div>\n<!-- /wp:group -->",
		)
	),
	'28px',
	'14px'
);

$pumppress_sites_lantern_steps = array(
	__( 'Leave the A591 at the Grasmere south turning, signed Rydal Water.', 'pumpmedya-sites' ),
	__( 'Cross the stone bridge over the beck and turn left into Rydal Beck Lane.', 'pumpmedya-sites' ),
	__( 'The inn is 400 metres along on the right, past the old chapel. The lantern is on.', 'pumpmedya-sites' ),
);
$pumppress_sites_lantern_step_items = array();
foreach ( $pumppress_sites_lantern_steps as $pumppress_sites_lantern_step ) {
	$pumppress_sites_lantern_step_items[] = "<!-- wp:list-item -->\n<li>" . pumppress_sites_text( $pumppress_sites_lantern_step ) . "</li>\n<!-- /wp:list-item -->";
}

$pumppress_sites_lantern_find = array(
	array(
		__( 'The house', 'pumpmedya-sites' ),
		pumppress_sites_join(
			array(
				pumppress_sites_paragraph( esc_html__( 'Rydal Beck Lane, Grasmere, Ambleside LA22 9SN', 'pumpmedya-sites' ), 'muted', 'small' ),
				pumppress_sites_paragraph( '<a href="' . esc_url( pumppress_sites_lantern_phone_href() ) . '">' . pumppress_sites_text( pumppress_sites_lantern_phone() ) . '</a> · <a href="mailto:' . esc_attr( pumppress_sites_lantern_email() ) . '">' . pumppress_sites_text( pumppress_sites_lantern_email() ) . '</a>', 'muted', 'small' ),
			)
		),
	),
	array(
		__( 'How to find us', 'pumpmedya-sites' ),
		'<!-- wp:list {"ordered":true,"textColor":"muted","fontSize":"small"} -->' . "\n"
			. '<ol class="wp-block-list has-muted-color has-text-color has-small-font-size">' . implode( "\n\n", $pumppress_sites_lantern_step_items ) . "</ol>\n<!-- /wp:list -->",
	),
	array(
		__( 'Without a car', 'pumpmedya-sites' ),
		pumppress_sites_paragraph( esc_html__( 'Train to Windermere, then the 555 bus towards Keswick. Get off at Rydal Beck Lane, a four-minute walk. We will collect from Ambleside for late arrivals if you tell us the time.', 'pumpmedya-sites' ), 'muted', 'small' ),
	),
	array(
		__( 'Parking and dogs', 'pumpmedya-sites' ),
		pumppress_sites_paragraph( esc_html__( 'Twelve spaces in the courtyard, free for guests. Electric charging on two bays. Dogs stay in Nab Scar or Rydal Water and are welcome in the bar and garden.', 'pumpmedya-sites' ), 'muted', 'small' ),
	),
);

$pumppress_sites_lantern_find_blocks = array();
foreach ( $pumppress_sites_lantern_find as $pumppress_sites_lantern_item ) {
	$pumppress_sites_lantern_find_blocks[] = '<!-- wp:group {"className":"lantern-find","style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"16px"},"blockGap":"6px"}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group lantern-find" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;padding-top:16px">'
		. pumppress_sites_lantern_label( $pumppress_sites_lantern_item[0], 'accent', '0.18em' ) . "\n\n" . $pumppress_sites_lantern_item[1]
		. "</div>\n<!-- /wp:group -->";
}

$pumppress_sites_lantern_find_blocks[] = '<!-- wp:group {"style":{"dimensions":{"minHeight":"260px"},"border":{"width":"1px","style":"dashed","color":"var:preset|color|line","radius":"10px"}},"backgroundColor":"surface","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->' . "\n"
	. '<div class="wp-block-group has-border-color has-surface-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:dashed;border-width:1px;border-radius:10px;min-height:260px">'
	. pumppress_sites_lantern_p(
		pumppress_sites_text( __( 'Map embed goes here', 'pumpmedya-sites' ) ),
		array(
			'color'     => 'subtle',
			'size'      => 'x-small',
			'spacing'   => '0.16em',
			'transform' => 'uppercase',
		)
	)
	. "</div>\n<!-- /wp:group -->";

$pumppress_sites_lantern_blocks = array(
	pumppress_sites_lantern_page_header(
		'rydal-water.svg',
		__( 'The valley at dusk', 'pumpmedya-sites' ),
		__( 'Book', 'pumpmedya-sites' ),
		__( 'Tell us your dates. We reply within one working day.', 'pumpmedya-sites' ),
		/* translators: %s: phone number. */
		sprintf( __( 'Nine rooms go quickly at weekends and in October. For the same week, ring us: %s.', 'pumpmedya-sites' ), pumppress_sites_lantern_phone() )
	),

	pumppress_sites_lantern_section(
		pumppress_sites_columns(
			$pumppress_sites_lantern_enquiry,
			'<!-- wp:group {"style":{"spacing":{"blockGap":"22px"}},"layout":{"type":"default"}} -->' . "\n"
				. '<div class="wp-block-group">' . implode( "\n\n", $pumppress_sites_lantern_find_blocks ) . "</div>\n<!-- /wp:group -->",
			'54%'
		),
		false,
		false,
		false
	),
);

echo pumppress_sites_join( $pumppress_sites_lantern_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup built from escaped parts in includes/sections.php.
