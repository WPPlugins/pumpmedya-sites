<?php
/**
 * Title: Northline Accounting footer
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

$pumppress_sites_ratio_plan_links = array();
foreach ( pumppress_sites_ratio_plans() as $pumppress_sites_ratio_plan ) {
	$pumppress_sites_ratio_plan_links[] = pumppress_sites_ratio_footer_link(
		/* translators: 1: plan name, 2: monthly price. */
		sprintf( __( '%1$s, £%2$s per month', 'pumpmedya-sites' ), $pumppress_sites_ratio_plan['name'], $pumppress_sites_ratio_plan['monthly'] ),
		pumppress_sites_ratio_url( 'home' ) . '#plans'
	);
}
$pumppress_sites_ratio_plan_links[] = pumppress_sites_ratio_footer_link( __( 'Everything we do', 'pumpmedya-sites' ), pumppress_sites_ratio_url( 'services' ) );

$pumppress_sites_ratio_company_links = array(
	pumppress_sites_ratio_footer_link( __( 'About and the team', 'pumpmedya-sites' ), pumppress_sites_ratio_url( 'about' ) ),
	pumppress_sites_ratio_footer_link( __( 'Client stories', 'pumpmedya-sites' ), pumppress_sites_ratio_url( 'client-stories' ) ),
	pumppress_sites_ratio_footer_link( __( 'Contact', 'pumpmedya-sites' ), pumppress_sites_ratio_url( 'contact' ) ),
	pumppress_sites_ratio_footer_link( __( 'Deadline tracker', 'pumpmedya-sites' ), pumppress_sites_ratio_url( 'home' ) . '#deadlines' ),
);

$pumppress_sites_ratio_contact_links = array(
	pumppress_sites_ratio_footer_link( pumppress_sites_ratio_phone(), pumppress_sites_ratio_phone_href() ),
	pumppress_sites_ratio_footer_link( pumppress_sites_ratio_email(), 'mailto:' . pumppress_sites_ratio_email() ),
	"<!-- wp:paragraph -->\n<p>" . esc_html__( 'Mon to Fri 09:00 to 17:30. Messages answered inside one working day.', 'pumpmedya-sites' ) . "</p>\n<!-- /wp:paragraph -->",
);

$pumppress_sites_ratio_regs = array();
foreach ( pumppress_sites_ratio_registrations() as $pumppress_sites_ratio_reg ) {
	$pumppress_sites_ratio_regs[] = '<!-- wp:paragraph {"style":{"border":{"color":"var:preset|color|rule-dark","width":"1px","style":"solid","radius":"999px"},"spacing":{"padding":{"top":"7px","bottom":"7px","left":"14px","right":"14px"}},"typography":{"fontSize":"12px"}}} -->' . "\n"
		. '<p class="has-border-color" style="border-color:var(--wp--preset--color--rule-dark);border-style:solid;border-width:1px;border-radius:999px;padding-top:7px;padding-right:14px;padding-bottom:7px;padding-left:14px;font-size:12px">' . pumppress_sites_text( $pumppress_sites_ratio_reg ) . "</p>\n<!-- /wp:paragraph -->";
}

$pumppress_sites_ratio_columns = pumppress_sites_ratio_columns(
	array(
		pumppress_sites_ratio_p( pumppress_sites_text( __( 'Northline Accounting', 'pumpmedya-sites' ) ), array( 'color' => 'base', 'display' => true, 'px' => '20px', 'weight' => '700', 'ls' => '-0.03em' ) ) . "\n\n"
			. "<!-- wp:paragraph -->\n<p>" . esc_html__( 'Accountants for founders. Fixed monthly fees, a named accountant and every filing made before the deadline. Based in Manchester, working with founders across the UK.', 'pumpmedya-sites' ) . "</p>\n<!-- /wp:paragraph -->\n\n"
			. pumppress_sites_ratio_p( pumppress_sites_text( __( 'Floor 3, Ducie House, 37 Ducie Street, Manchester M1 2JW', 'pumpmedya-sites' ) ), array( 'color' => 'on-dark-soft', 'class' => 'ratio-footer-address' ) ),
		pumppress_sites_ratio_footer_list( __( 'Plans', 'pumpmedya-sites' ), $pumppress_sites_ratio_plan_links ),
		pumppress_sites_ratio_footer_list( __( 'Company', 'pumpmedya-sites' ), $pumppress_sites_ratio_company_links ),
		pumppress_sites_ratio_footer_list( __( 'Get in touch', 'pumpmedya-sites' ), $pumppress_sites_ratio_contact_links ),
	),
	array( '36%', '21.3%', '21.3%', '21.4%' ),
	'32px'
);

$pumppress_sites_ratio_legal_text = pumppress_sites_ratio_p(
	pumppress_sites_text(
		sprintf(
			/* translators: %s: year. */
			__( 'Fictional demo business for a PumpPress starter site. © %s Northline Accounting. Company number 00000000.', 'pumpmedya-sites' ),
			gmdate( 'Y' )
		)
	),
	array(
		'color' => 'on-dark-soft',
		'px'    => '12px',
	)
);
if ( pumppress_sites_credit_enabled() ) {
	$pumppress_sites_ratio_legal_text .= "\n\n" . pumppress_sites_ratio_p(
		pumppress_sites_credit_link(),
		array(
			'color' => 'on-dark-soft',
			'px'    => '12px',
		)
	);
}

$pumppress_sites_ratio_legal = pumppress_sites_ratio_group(
	$pumppress_sites_ratio_legal_text,
	array(
		'align'  => 'wide',
		'border' => array( 'top' => array( '1px', 'solid', 'rule-dark' ) ),
		'margin' => '28px',
		'pad'    => array( 'top' => '18px' ),
		'layout' => '{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}',
	)
);

$pumppress_sites_ratio_chips = pumppress_sites_ratio_group(
	implode( "\n\n", $pumppress_sites_ratio_regs ),
	array(
		'align'  => 'wide',
		'margin' => '36px',
		'gap'    => '8px',
		'layout' => '{"type":"flex","flexWrap":"wrap"}',
	)
);

return pumppress_sites_ratio_group(
	$pumppress_sites_ratio_columns . "\n\n" . $pumppress_sites_ratio_chips . "\n\n" . $pumppress_sites_ratio_legal,
	array(
		'align'  => 'full',
		'class'  => 'ratio-footer',
		'bg'     => 'contrast',
		'color'  => 'on-dark-soft',
		'margin' => '0',
		'pad'    => array(
			'top'    => 'clamp(44px, 6vw, 72px)',
			'bottom' => '40px',
		),
		'layout' => '{"type":"constrained"}',
	)
);
