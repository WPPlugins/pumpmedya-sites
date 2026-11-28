<?php
/**
 * Title: Beacon footer
 * Inserter: no
 *
 * Written to the footer template part on import. The "PumpPress by Pumpmedya"
 * credit link is added only when the site owner opts in on the import
 * screen (or with --credit in WP-CLI).
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/includes/sections.php';

$pumppress_sites_beacon_heading = static function ( $text ) {
	return pumppress_sites_beacon_p(
		pumppress_sites_text( $text ),
		array(
			'color' => 'base',
			'font'  => 'display',
			'style' => array(
				'typography' => array(
					'fontSize'   => '15px',
					'fontWeight' => '700',
				),
			),
		)
	);
};

$pumppress_sites_beacon_links = static function ( array $links ) {
	$out = array();
	foreach ( $links as $link ) {
		$out[] = pumppress_sites_beacon_p( '<a href="' . esc_url( $link[1] ) . '">' . esc_html( $link[0] ) . '</a>', array() );
	}
	return pumppress_sites_beacon_group( $out, array( 'style' => array( 'spacing' => array( 'blockGap' => '7px' ) ), 'layout' => array( 'type' => 'flex', 'orientation' => 'vertical' ) ) );
};

$pumppress_sites_beacon_services = array();
foreach ( pumppress_sites_beacon_services() as $pumppress_sites_beacon_service ) {
	$pumppress_sites_beacon_services[] = array( $pumppress_sites_beacon_service['title'], pumppress_sites_beacon_url( 'services' ) . '#' . $pumppress_sites_beacon_service['slug'] );
}

$pumppress_sites_beacon_column = static function ( $width, $inner ) {
	return '<!-- wp:column {"width":"' . $width . '"} -->' . "\n" . '<div class="wp-block-column" style="flex-basis:' . $width . '">' . $inner . "</div>\n<!-- /wp:column -->";
};

$pumppress_sites_beacon_brand = pumppress_sites_join(
	array(
		$pumppress_sites_beacon_heading( __( 'Beacon IT Services', 'pumpmedya-sites' ) ),
		pumppress_sites_beacon_p( pumppress_sites_text( __( 'Managed IT and cyber security for businesses across Reading, Newbury and the Thames Valley. Named engineers, published response times, and a monthly report you can hand to your board.', 'pumpmedya-sites' ) ), array() ),
		pumppress_sites_beacon_mono( pumppress_sites_text( __( 'Suite 3, Thames Tower, Station Road, Reading RG1 1LX', 'pumpmedya-sites' ) ), '#6f7883', '12px' ),
	)
);

$pumppress_sites_beacon_touch = $pumppress_sites_beacon_links(
	array(
		array( sprintf( /* translators: %s: helpdesk phone number. */ __( 'Helpdesk %s', 'pumpmedya-sites' ), pumppress_sites_beacon_helpdesk() ), pumppress_sites_beacon_helpdesk_href() ),
		array( sprintf( /* translators: %s: office phone number. */ __( 'Office %s', 'pumpmedya-sites' ), pumppress_sites_beacon_phone() ), pumppress_sites_beacon_phone_href() ),
		array( pumppress_sites_beacon_email(), 'mailto:' . pumppress_sites_beacon_email() ),
	)
);
$pumppress_sites_beacon_touch = substr( $pumppress_sites_beacon_touch, 0, strrpos( $pumppress_sites_beacon_touch, '</div>' ) )
	. "\n\n" . pumppress_sites_beacon_p( pumppress_sites_text( __( 'Helpdesk 07:00 to 19:00 weekdays. On-call engineer 24/7 for P1 incidents.', 'pumpmedya-sites' ) ), array() )
	. substr( $pumppress_sites_beacon_touch, strrpos( $pumppress_sites_beacon_touch, '</div>' ) );

$pumppress_sites_beacon_columns = '<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"32px","left":"32px"}}}} -->' . "\n"
	. '<div class="wp-block-columns alignwide">'
	. $pumppress_sites_beacon_column( '44%', $pumppress_sites_beacon_brand ) . "\n\n"
	. $pumppress_sites_beacon_column( '28%', $pumppress_sites_beacon_heading( __( 'Services', 'pumpmedya-sites' ) ) . "\n\n" . $pumppress_sites_beacon_links( $pumppress_sites_beacon_services ) ) . "\n\n"
	. $pumppress_sites_beacon_column( '28%', $pumppress_sites_beacon_heading( __( 'Get in touch', 'pumpmedya-sites' ) ) . "\n\n" . $pumppress_sites_beacon_touch )
	. "</div>\n<!-- /wp:columns -->";

$pumppress_sites_beacon_acc = array();
foreach ( pumppress_sites_beacon_accreditations() as $pumppress_sites_beacon_label ) {
	$pumppress_sites_beacon_acc[] = pumppress_sites_beacon_group(
		pumppress_sites_beacon_mono(
			pumppress_sites_text( $pumppress_sites_beacon_label ),
			'#7e8896',
			'11px',
			array(
				'spacing'   => '0.08em',
				'transform' => 'uppercase',
			)
		),
		array(
			'style' => array(
				'border'  => array(
					'color'  => '#262b33',
					'style'  => 'solid',
					'width'  => '1px',
					'radius' => '4px',
				),
				'spacing' => array(
					'padding' => array(
						'top'    => '7px',
						'bottom' => '7px',
						'left'   => '11px',
						'right'  => '11px',
					),
				),
			),
		)
	);
}

$pumppress_sites_beacon_acc_row = pumppress_sites_beacon_flex(
	$pumppress_sites_beacon_acc,
	array(
		'align' => 'wide',
		'style' => array(
			'border'  => array(
				'top' => array(
					'color' => '#20242b',
					'style' => 'solid',
					'width' => '1px',
				),
			),
			'spacing' => array(
				'blockGap' => '8px',
				'margin'   => array( 'top' => 'var:preset|spacing|50' ),
				'padding'  => array( 'top' => '22px' ),
			),
		),
	),
	'wrap'
);

$pumppress_sites_beacon_legal = pumppress_sites_beacon_p(
	esc_html(
		sprintf(
			/* translators: %s: year. */
			__( 'Fictional demo business for a PumpPress starter site. © %s Beacon IT Services. Company number 00000000.', 'pumpmedya-sites' ),
			gmdate( 'Y' )
		)
	),
	array(
		'color' => 'on-night-soft',
		'style' => array( 'typography' => array( 'fontSize' => '12px' ) ),
	)
);

$pumppress_sites_beacon_credit = '';
if ( pumppress_sites_credit_enabled() ) {
	$pumppress_sites_beacon_credit = "\n\n" . pumppress_sites_beacon_p(
		pumppress_sites_credit_link(),
		array(
			'color' => 'on-night-soft',
			'style' => array( 'typography' => array( 'fontSize' => '12px' ) ),
		)
	);
}

$pumppress_sites_beacon_legal_row = pumppress_sites_beacon_flex(
	$pumppress_sites_beacon_legal . $pumppress_sites_beacon_credit,
	array(
		'align' => 'wide',
		'style' => array( 'spacing' => array( 'margin' => array( 'top' => '16px' ) ) ),
	),
	'wrap',
	'space-between'
);

$pumppress_sites_beacon_footer = pumppress_sites_beacon_group(
	$pumppress_sites_beacon_columns . "\n\n" . $pumppress_sites_beacon_acc_row . "\n\n" . $pumppress_sites_beacon_legal_row,
	array(
		'align'  => 'full',
		'bg'     => 'night-deep',
		'color'  => 'night-muted',
		'size'   => 'small',
		'style'  => array(
			'border'  => array(
				'top' => array(
					'color' => '#20242b',
					'style' => 'solid',
					'width' => '1px',
				),
			),
			'spacing' => array(
				'margin'  => array( 'top' => '0' ),
				'padding' => array(
					'top'    => '46px',
					'bottom' => '44px',
				),
			),
		),
		'layout' => array( 'type' => 'constrained' ),
	)
);

// Phone call bar, shown by style.css on small screens only.
$pumppress_sites_beacon_callbar = pumppress_sites_beacon_group(
	array(
		pumppress_sites_beacon_p(
			'<a href="' . esc_url( pumppress_sites_beacon_helpdesk_href() ) . '">' . esc_html__( 'Call the helpdesk', 'pumpmedya-sites' ) . '</a>',
			array(
				'class' => 'beacon-callbar-first',
				'bg'    => 'accent',
				'color' => 'on-accent',
				'font'  => 'body',
				'style' => array( 'typography' => array( 'fontWeight' => '600', 'textAlign' => 'center' ) ),
			)
		),
		pumppress_sites_beacon_p(
			'<a href="' . esc_url( pumppress_sites_beacon_url( 'contact' ) ) . '">' . esc_html__( 'Raise a ticket', 'pumpmedya-sites' ) . '</a>',
			array(
				'bg'    => 'night',
				'color' => 'base',
				'font'  => 'body',
				'style' => array( 'typography' => array( 'fontWeight' => '600', 'textAlign' => 'center' ) ),
			)
		),
	),
	array(
		'class'  => 'beacon-callbar',
		'style'  => array(
			'spacing' => array(
				'blockGap' => '0',
				'margin'   => array( 'top' => '0' ),
			),
		),
		'layout' => array(
			'type'               => 'grid',
			'columnCount'        => 2,
			'minimumColumnWidth' => null,
		),
	)
);

return $pumppress_sites_beacon_footer . "\n\n" . $pumppress_sites_beacon_callbar;
