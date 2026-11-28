<?php
/**
 * Lowther Vane: content and site specific sections used by the Lowther Vane patterns.
 *
 * Generic pieces (sections, headings, buttons, grids, columns, images) come
 * from the shared library in includes/blocks.php; this file holds only the
 * Lowther Vane content and its colour choices. Everything returns block
 * markup in the form the block editor saves, so a page opened and saved in
 * the editor without changes keeps the same content. Text is translatable and
 * escaped here; the patterns print the result.
 *
 * Lowther Vane is a fictional business. Every person, project, award and
 * price is invented for the demo.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

if ( function_exists( 'pumppress_sites_studio_projects' ) ) {
	return;
}

/**
 * Phone number shown on the site.
 *
 * @return string
 */
function pumppress_sites_studio_phone() {
	return '0117 923 0418';
}

/**
 * Phone link.
 *
 * @return string
 */
function pumppress_sites_studio_phone_href() {
	return 'tel:+441179230418';
}

/**
 * Email address shown on the site.
 *
 * @return string
 */
function pumppress_sites_studio_email() {
	return 'studio@lowthervane.example';
}

/**
 * URL of an imported Lowther Vane page.
 *
 * @param string $page Page slug from site.json.
 * @return string
 */
function pumppress_sites_studio_url( $page ) {
	return pumppress_sites_page_url( 'studio', $page );
}

/**
 * Years in practice (founded 2011).
 *
 * @return string
 */
function pumppress_sites_studio_years() {
	return (string) ( (int) gmdate( 'Y' ) - 2011 );
}

/**
 * Image block for a Lowther Vane image.
 *
 * @param string $file   File in images/.
 * @param string $alt    Alt text.
 * @param string $ratio  Aspect ratio.
 * @param string $radius Border radius or ''.
 * @return string
 */
function pumppress_sites_studio_image( $file, $alt, $ratio = '4/3', $radius = '' ) {
	return pumppress_sites_image( 'studio', $file, $alt, $ratio, $radius );
}

/**
 * Full width image block.
 *
 * @param string $file  File in images/.
 * @param string $alt   Alt text.
 * @param string $ratio Aspect ratio.
 * @return string
 */
function pumppress_sites_studio_image_full( $file, $alt, $ratio ) {
	$attrs = '{"aspectRatio":"' . $ratio . '","scale":"cover","sizeSlug":"full","linkDestination":"none","align":"full"}';
	return "<!-- wp:image {$attrs} -->\n<figure class=\"wp-block-image alignfull size-full\"><img src=\"" . esc_url( pumppress_sites_asset_url( 'studio', 'images/' . $file ) ) . '" alt="' . pumppress_sites_alt( $alt ) . "\" style=\"aspect-ratio:{$ratio};object-fit:cover\"/></figure>\n<!-- /wp:image -->";
}

/**
 * Small uppercase label above a heading, in the quiet grey of this site.
 *
 * @param string $text  Text.
 * @param string $color Palette slug.
 * @return string
 */
function pumppress_sites_studio_eyebrow( $text, $color = 'subtle' ) {
	return '<!-- wp:paragraph {"style":{"typography":{"fontSize":"11px","textTransform":"uppercase","letterSpacing":"0.2em","fontWeight":"500"}},"textColor":"' . $color . '"} -->' . "\n"
		. '<p class="has-' . $color . '-color has-text-color" style="font-size:11px;font-weight:500;letter-spacing:0.2em;text-transform:uppercase">' . pumppress_sites_text( $text ) . "</p>\n<!-- /wp:paragraph -->";
}

/**
 * Eyebrow, heading and lead.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   Heading.
 * @param string $lead    Lead or ''.
 * @return string
 */
function pumppress_sites_studio_intro( $eyebrow, $title, $lead = '' ) {
	return pumppress_sites_join(
		array(
			pumppress_sites_studio_eyebrow( $eyebrow ),
			pumppress_sites_heading( $title ),
			$lead ? pumppress_sites_lead( $lead ) : '',
		)
	);
}

/**
 * Underlined text link ("All projects", "Services and fees").
 *
 * @param string $text Label.
 * @param string $url  Link.
 * @return string
 */
function pumppress_sites_studio_arrow( $text, $url ) {
	return '<!-- wp:paragraph {"className":"studio-arrow","textColor":"muted","fontSize":"small"} -->' . "\n"
		. '<p class="studio-arrow has-muted-color has-text-color has-small-font-size"><a href="' . esc_url( $url ) . '">' . pumppress_sites_text( $text ) . "</a></p>\n<!-- /wp:paragraph -->";
}

/**
 * Button styles on top of the shared button.
 *
 * @param string $text  Label.
 * @param string $url   Link.
 * @param string $style ink, line (outline) or paper (paper button on the night band).
 * @return string
 */
function pumppress_sites_studio_button( $text, $url, $style = 'ink' ) {
	$styles = array(
		'ink'   => array(),
		'line'  => array( 'outline' => true ),
		'paper' => array(
			'background' => 'base',
			'color'      => 'contrast',
			'border'     => '#fbfaf7',
		),
	);

	return pumppress_sites_button( $text, $url, isset( $styles[ $style ] ) ? $styles[ $style ] : array() );
}

/**
 * Text only page header for inner pages: eyebrow, H1 and lead on the paper
 * ground with a hairline under it.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   H1.
 * @param string $lead    Lead.
 * @return string
 */
function pumppress_sites_studio_page_header( $eyebrow, $title, $lead ) {
	$inner = pumppress_sites_join(
		array(
			pumppress_sites_studio_eyebrow( $eyebrow ),
			pumppress_sites_heading( $title, 1 ),
			pumppress_sites_lead( $lead ),
		)
	);

	return '<!-- wp:group {"align":"full","className":"studio-page","style":{"border":{"bottom":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull studio-page" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-style:solid;border-bottom-width:1px;margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--60)">'
		. "<!-- wp:group {\"align\":\"wide\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group alignwide\">" . $inner . "</div>\n<!-- /wp:group -->"
		. "</div>\n<!-- /wp:group -->";
}

/**
 * Night coloured closing band with one paper button.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   Heading.
 * @param string $text    Paragraph.
 * @param string $label   Button label.
 * @param string $url     Button link.
 * @return string
 */
function pumppress_sites_studio_band( $eyebrow, $title, $text, $label, $url ) {
	$left = '<!-- wp:group {"className":"studio-band-text","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group studio-band-text">'
		. pumppress_sites_join(
			array(
				pumppress_sites_studio_eyebrow( $eyebrow ),
				pumppress_sites_heading( $title ),
				'<!-- wp:paragraph {"style":{"typography":{"fontSize":"17px"}},"textColor":"on-dark-soft"} -->' . "\n"
					. '<p class="has-on-dark-soft-color has-text-color" style="font-size:17px">' . pumppress_sites_text( $text ) . "</p>\n<!-- /wp:paragraph -->",
			)
		)
		. "</div>\n<!-- /wp:group -->";

	$inner = '<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->' . "\n"
		. '<div class="wp-block-group alignwide">' . $left . "\n\n"
		. pumppress_sites_buttons( array( pumppress_sites_studio_button( $label, $url, 'paper' ) ), '0' )
		. "</div>\n<!-- /wp:group -->";

	return '<!-- wp:group {"align":"full","className":"studio-band","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"backgroundColor":"dark","textColor":"on-dark","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull studio-band has-on-dark-color has-dark-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">' . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * The eight completed projects.
 *
 * @return array<int, array<string, string>>
 */
function pumppress_sites_studio_projects() {
	return array(
		array(
			'file'     => 'kingsdown-house.svg',
			'year'     => '2026',
			'name'     => __( 'Kingsdown House', 'pumpmedya-sites' ),
			'type'     => __( 'Residential', 'pumpmedya-sites' ),
			'location' => __( 'Kingsdown, Bristol', 'pumpmedya-sites' ),
			'blurb'    => __( 'A Georgian terrace opened up to the garden with a single oak and lime-render extension.', 'pumpmedya-sites' ),
		),
		array(
			'file'     => 'welsh-back-studios.svg',
			'year'     => '2025',
			'name'     => __( 'Welsh Back Studios', 'pumpmedya-sites' ),
			'type'     => __( 'Workplace', 'pumpmedya-sites' ),
			'location' => __( 'Harbourside, Bristol', 'pumpmedya-sites' ),
			'blurb'    => __( 'Four floors of a bonded warehouse turned into workspace for a design and engineering tenant.', 'pumpmedya-sites' ),
		),
		array(
			'file'     => 'the-mercer.svg',
			'year'     => '2025',
			'name'     => __( 'The Mercer', 'pumpmedya-sites' ),
			'type'     => __( 'Hospitality', 'pumpmedya-sites' ),
			'location' => __( 'Clifton Village', 'pumpmedya-sites' ),
			'blurb'    => __( 'A 38-cover restaurant in a former draper, with a lime-plaster dining room and a walnut bar.', 'pumpmedya-sites' ),
		),
		array(
			'file'     => 'harptree-barn.svg',
			'year'     => '2024',
			'name'     => __( 'Harptree Barn', 'pumpmedya-sites' ),
			'type'     => __( 'Residential', 'pumpmedya-sites' ),
			'location' => __( 'Mendip Hills, Somerset', 'pumpmedya-sites' ),
			'blurb'    => __( 'A stone threshing barn converted with a new timber roof and an unheated glazed link.', 'pumpmedya-sites' ),
		),
		array(
			'file'     => 'spike-print-hall.svg',
			'year'     => '2024',
			'name'     => __( 'Spike Print Hall', 'pumpmedya-sites' ),
			'type'     => __( 'Cultural', 'pumpmedya-sites' ),
			'location' => __( 'Spike Island, Bristol', 'pumpmedya-sites' ),
			'blurb'    => __( 'Gallery and print workshop fit-out with movable partitions and a north-lit teaching room.', 'pumpmedya-sites' ),
		),
		array(
			'file'     => 'redland-flat.svg',
			'year'     => '2023',
			'name'     => __( 'Redland Flat', 'pumpmedya-sites' ),
			'type'     => __( 'Residential', 'pumpmedya-sites' ),
			'location' => __( 'Redland, Bristol', 'pumpmedya-sites' ),
			'blurb'    => __( 'A top-floor flat reworked around one long walnut wall of storage, kitchen and study.', 'pumpmedya-sites' ),
		),
		array(
			'file'     => 'bath-street-rooms.svg',
			'year'     => '2023',
			'name'     => __( 'Bath Street Rooms', 'pumpmedya-sites' ),
			'type'     => __( 'Hospitality', 'pumpmedya-sites' ),
			'location' => __( 'Bath', 'pumpmedya-sites' ),
			'blurb'    => __( 'Twelve guest rooms in a listed townhouse, each with a bespoke joinery headboard wall.', 'pumpmedya-sites' ),
		),
		array(
			'file'     => 'temple-quay-floor.svg',
			'year'     => '2022',
			'name'     => __( 'Temple Quay, Level 5', 'pumpmedya-sites' ),
			'type'     => __( 'Workplace', 'pumpmedya-sites' ),
			'location' => __( 'Temple Quay, Bristol', 'pumpmedya-sites' ),
			'blurb'    => __( 'A law firm floor planned around daylight, with quiet rooms lining the north facade.', 'pumpmedya-sites' ),
		),
	);
}

/**
 * The project index: the first project as a large image with its caption,
 * beside a table of every project.
 *
 * @return string
 */
function pumppress_sites_studio_index() {
	$projects = pumppress_sites_studio_projects();
	$first    = $projects[0];

	$caption = '<!-- wp:group {"style":{"border":{"bottom":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"14px","bottom":"14px"},"blockGap":"4px"}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-style:solid;border-bottom-width:1px;padding-top:14px;padding-bottom:14px">'
		. '<!-- wp:paragraph {"style":{"typography":{"fontSize":"20px","fontWeight":"500","lineHeight":"1.2"}},"fontFamily":"display"} -->' . "\n"
		. '<p class="has-display-font-family" style="font-size:20px;font-weight:500;line-height:1.2">' . pumppress_sites_text( $first['name'] ) . "</p>\n<!-- /wp:paragraph -->\n\n"
		. pumppress_sites_paragraph( pumppress_sites_text( $first['blurb'] ), 'muted', 'x-small' )
		. "</div>\n<!-- /wp:group -->";

	$body = '';
	foreach ( $projects as $project ) {
		$body .= '<tr><td>' . pumppress_sites_text( $project['year'] ) . '</td><td>' . pumppress_sites_text( $project['name'] ) . '</td><td>' . pumppress_sites_text( $project['type'] ) . '</td><td>' . pumppress_sites_text( $project['location'] ) . '</td></tr>';
	}

	$table = '<!-- wp:table {"hasFixedLayout":false,"className":"studio-index"} -->' . "\n"
		. '<figure class="wp-block-table studio-index"><table><thead><tr><th>' . pumppress_sites_text( __( 'Year', 'pumpmedya-sites' ) ) . '</th><th>' . pumppress_sites_text( __( 'Project', 'pumpmedya-sites' ) ) . '</th><th>' . pumppress_sites_text( __( 'Type', 'pumpmedya-sites' ) ) . '</th><th>' . pumppress_sites_text( __( 'Location', 'pumpmedya-sites' ) ) . '</th></tr></thead>'
		. '<tbody>' . $body . '</tbody></table></figure>' . "\n<!-- /wp:table -->";

	return pumppress_sites_columns(
		pumppress_sites_join(
			array(
				pumppress_sites_studio_image( $first['file'], $first['name'], '4/5' ),
				$caption,
			)
		),
		$table,
		'50%'
	);
}

/**
 * Project cards for the Projects page: image, name, type, location and year,
 * and a short description.
 *
 * @return string
 */
function pumppress_sites_studio_project_cards() {
	$out = array();
	foreach ( pumppress_sites_studio_projects() as $project ) {
		/* translators: 1: project type, 2: location, 3: year. */
		$meta = sprintf( __( '%1$s, %2$s, %3$s', 'pumpmedya-sites' ), $project['type'], $project['location'], $project['year'] );

		$out[] = '<!-- wp:group {"className":"studio-card","style":{"spacing":{"blockGap":"4px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group studio-card">'
			. pumppress_sites_join(
				array(
					pumppress_sites_studio_image( $project['file'], $project['name'], '4/3' ),
					'<!-- wp:paragraph {"style":{"typography":{"fontSize":"24px","fontWeight":"500","lineHeight":"1.15"},"spacing":{"margin":{"top":"14px"}}},"fontFamily":"display"} -->' . "\n"
						. '<p class="has-display-font-family" style="margin-top:14px;font-size:24px;font-weight:500;line-height:1.15">' . pumppress_sites_text( $project['name'] ) . "</p>\n<!-- /wp:paragraph -->",
					'<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px","letterSpacing":"0.06em"}},"textColor":"subtle"} -->' . "\n"
						. '<p class="has-subtle-color has-text-color" style="font-size:12px;letter-spacing:0.06em">' . pumppress_sites_text( $meta ) . "</p>\n<!-- /wp:paragraph -->",
					pumppress_sites_paragraph( pumppress_sites_text( $project['blurb'] ), 'muted', 'small' ),
				)
			)
			. "</div>\n<!-- /wp:group -->";
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 2, '20rem', '50', '48px' );
}

/**
 * Hairline rows: each row is a columns block under a hairline. The first
 * row sits under a darker rule.
 *
 * @param array<int, array<int, string>> $rows   Per row, the column blocks (already built).
 * @param string[]                       $widths Column widths.
 * @return string
 */
function pumppress_sites_studio_rows( array $rows, array $widths ) {
	$out = array();
	foreach ( $rows as $row ) {
		$columns = array();
		foreach ( $row as $index => $cell ) {
			$columns[] = '<!-- wp:column {"width":"' . $widths[ $index ] . '"} -->' . "\n"
				. '<div class="wp-block-column" style="flex-basis:' . $widths[ $index ] . '">' . $cell . "</div>\n<!-- /wp:column -->";
		}

		$out[] = '<!-- wp:group {"style":{"border":{"bottom":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"28px","bottom":"28px"}}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-style:solid;border-bottom-width:1px;padding-top:28px;padding-bottom:28px">'
			. "<!-- wp:columns -->\n<div class=\"wp-block-columns\">" . implode( "\n\n", $columns ) . "</div>\n<!-- /wp:columns -->"
			. "</div>\n<!-- /wp:group -->";
	}

	return '<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|contrast","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":"0"}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--contrast);border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--50)">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * Small grey number or label used in the first column of a row.
 *
 * @param string $text Text.
 * @return string
 */
function pumppress_sites_studio_row_label( $text ) {
	return '<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px","letterSpacing":"0.12em"}},"textColor":"subtle"} -->' . "\n"
		. '<p class="has-subtle-color has-text-color" style="font-size:12px;letter-spacing:0.12em">' . pumppress_sites_text( $text ) . "</p>\n<!-- /wp:paragraph -->";
}

/**
 * Row text: the title as a small heading.
 *
 * @param string $title Title.
 * @return string
 */
function pumppress_sites_studio_row_title( $title ) {
	return pumppress_sites_heading( $title, 3 );
}

/**
 * The four services as numbered hairline rows.
 *
 * @return string
 */
function pumppress_sites_studio_services_list() {
	$services = array(
		array( __( 'Architecture', 'pumpmedya-sites' ), __( 'New buildings, extensions and conversions. Planning, listed building consent, building regulations and construction drawings.', 'pumpmedya-sites' ) ),
		array( __( 'Interior design', 'pumpmedya-sites' ), __( 'Layouts, finishes, lighting, bespoke joinery and furniture. We draw every piece of joinery ourselves.', 'pumpmedya-sites' ) ),
		array( __( 'Feasibility and appraisal', 'pumpmedya-sites' ), __( 'A short study before you buy or commit: what the site or building can take, what it will cost, what planning is likely to say.', 'pumpmedya-sites' ) ),
		array( __( 'Contract administration', 'pumpmedya-sites' ), __( 'We run the build on your behalf: tendering, site inspections, valuations and certificates.', 'pumpmedya-sites' ) ),
	);

	$rows = array();
	foreach ( $services as $index => $service ) {
		$rows[] = array(
			pumppress_sites_studio_row_label( '0' . ( $index + 1 ) ),
			pumppress_sites_studio_row_title( $service[0] ),
			pumppress_sites_paragraph( pumppress_sites_text( $service[1] ), 'muted', 'small' ),
		);
	}

	return pumppress_sites_studio_rows( $rows, array( '8%', '30%', '62%' ) );
}

/**
 * The stages of a project as hairline rows with the fee on the right.
 *
 * @return string
 */
function pumppress_sites_studio_stages_list() {
	$percentage = __( 'Percentage of construction cost', 'pumpmedya-sites' );
	$stages     = array(
		array( '0 to 1', __( 'Brief and feasibility', 'pumpmedya-sites' ), __( 'We meet, walk the site, and write a brief with you. A feasibility study tests options and a budget range.', 'pumpmedya-sites' ), __( 'Fixed fee, from £1,800', 'pumpmedya-sites' ) ),
		array( '2', __( 'Concept design', 'pumpmedya-sites' ), __( 'Plans, sections and a model. Usually two or three options, narrowed to one.', 'pumpmedya-sites' ), $percentage ),
		array( '3', __( 'Developed design and planning', 'pumpmedya-sites' ), __( 'The design fixed enough to submit for planning or listed building consent.', 'pumpmedya-sites' ), $percentage ),
		array( '4', __( 'Technical design', 'pumpmedya-sites' ), __( 'Construction drawings, specifications, building regulations and a tender package.', 'pumpmedya-sites' ), $percentage ),
		array( '5', __( 'Construction', 'pumpmedya-sites' ), __( 'We administer the contract, inspect the work and certify payments to the builder.', 'pumpmedya-sites' ), __( 'Percentage or monthly fee', 'pumpmedya-sites' ) ),
		array( '6 to 7', __( 'Handover and in use', 'pumpmedya-sites' ), __( 'Snagging, the end of the defects period, and a visit a year on to see how the building is living.', 'pumpmedya-sites' ), __( 'Included', 'pumpmedya-sites' ) ),
	);

	$rows = array();
	foreach ( $stages as $stage ) {
		/* translators: %s: stage number or range, for example "0 to 1". */
		$label  = sprintf( __( 'Stage %s', 'pumpmedya-sites' ), $stage[0] );
		$rows[] = array(
			pumppress_sites_studio_row_label( $label ),
			pumppress_sites_studio_row_title( $stage[1] ),
			pumppress_sites_paragraph( pumppress_sites_text( $stage[2] ), 'muted', 'small' ),
			'<!-- wp:paragraph {"style":{"typography":{"fontSize":"13px","letterSpacing":"0.02em","textAlign":"right"}},"textColor":"muted"} -->' . "\n"
				. '<p class="has-text-align-right has-muted-color has-text-color" style="font-size:13px;letter-spacing:0.02em">' . pumppress_sites_text( $stage[3] ) . "</p>\n<!-- /wp:paragraph -->",
		);
	}

	return pumppress_sites_studio_rows( $rows, array( '11%', '24%', '40%', '25%' ) );
}

/**
 * Fees by construction cost, as a table.
 *
 * @return string
 */
function pumppress_sites_studio_fees_table() {
	$fees = array(
		array( __( 'Under £150,000', 'pumpmedya-sites' ), __( '12 to 14%', 'pumpmedya-sites' ), __( 'Small extensions, flat refits, single-room interiors', 'pumpmedya-sites' ) ),
		array( __( '£150,000 to £500,000', 'pumpmedya-sites' ), __( '9 to 12%', 'pumpmedya-sites' ), __( 'Whole-house work, barn conversions, small restaurants', 'pumpmedya-sites' ) ),
		array( __( '£500,000 to £2m', 'pumpmedya-sites' ), __( '7 to 9%', 'pumpmedya-sites' ), __( 'New houses, workplace floors, hotels', 'pumpmedya-sites' ) ),
		array( __( 'Over £2m', 'pumpmedya-sites' ), __( 'By agreement', 'pumpmedya-sites' ), __( 'Typically 5 to 7%', 'pumpmedya-sites' ) ),
	);

	$body = '';
	foreach ( $fees as $fee ) {
		$body .= '<tr><td>' . pumppress_sites_text( $fee[0] ) . '</td><td>' . pumppress_sites_text( $fee[1] ) . '</td><td>' . pumppress_sites_text( $fee[2] ) . '</td></tr>';
	}

	return '<!-- wp:table {"hasFixedLayout":false,"className":"studio-fees"} -->' . "\n"
		. '<figure class="wp-block-table studio-fees"><table><thead><tr><th>' . pumppress_sites_text( __( 'Construction cost', 'pumpmedya-sites' ) ) . '</th><th>' . pumppress_sites_text( __( 'Full service fee', 'pumpmedya-sites' ) ) . '</th><th>' . pumppress_sites_text( __( 'Typical projects', 'pumpmedya-sites' ) ) . '</th></tr></thead>'
		. '<tbody>' . $body . '</tbody></table></figure>' . "\n<!-- /wp:table -->";
}

/**
 * Three small notes under the fee table, under a hairline.
 *
 * @return string
 */
function pumppress_sites_studio_fee_notes() {
	$notes = array(
		array( __( 'What is included', 'pumpmedya-sites' ), __( 'All stages from concept to handover, site visits every two weeks during construction, and the drawings your builder needs. Interiors and joinery are drawn by us, not subcontracted.', 'pumpmedya-sites' ) ),
		array( __( 'What is extra', 'pumpmedya-sites' ), __( 'Planning and building control application fees, the structural engineer, surveys, and any specialist consultants. We tell you who is needed and roughly what they cost before you appoint anyone.', 'pumpmedya-sites' ) ),
		array( __( 'How you pay', 'pumpmedya-sites' ), __( 'Monthly, in arrears, against a stage plan you have seen. Feasibility is invoiced on delivery. No deposit.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $notes as $note ) {
		$out[] = '<!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group">'
			. '<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"22px"}}} -->' . "\n" . '<h3 class="wp-block-heading" style="font-size:22px">' . pumppress_sites_text( $note[0] ) . "</h3>\n<!-- /wp:heading -->\n\n"
			. pumppress_sites_paragraph( pumppress_sites_text( $note[1] ), 'muted', 'small' )
			. "</div>\n<!-- /wp:group -->";
	}

	return '<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"var:preset|spacing|50"},"padding":{"top":"32px"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--50);padding-top:32px">'
		. pumppress_sites_grid( implode( "\n\n", $out ), 3, '15rem', '', 'var:preset|spacing|60' )
		. "</div>\n<!-- /wp:group -->";
}

/**
 * The people of the studio.
 *
 * @return string
 */
function pumppress_sites_studio_people() {
	$people = array(
		array( __( 'Eleanor Lowther', 'pumpmedya-sites' ), __( 'Founding director, architect', 'pumpmedya-sites' ), __( 'Trained at the Bartlett, ten years at a London practice before returning to Bristol to open the studio in 2011.', 'pumpmedya-sites' ) ),
		array( __( 'Tom Vane', 'pumpmedya-sites' ), __( 'Director, interiors', 'pumpmedya-sites' ), __( 'Interior architect. Leads hospitality and workplace work and the joinery detailing across the studio.', 'pumpmedya-sites' ) ),
		array( __( 'Priya Raman', 'pumpmedya-sites' ), __( 'Associate, architect', 'pumpmedya-sites' ), __( 'Runs residential projects from planning through to completion. Passivhaus certified designer.', 'pumpmedya-sites' ) ),
		array( __( 'Daniel Okafor', 'pumpmedya-sites' ), __( 'Architectural assistant', 'pumpmedya-sites' ), __( 'Part 2. Models, drawings and the material library.', 'pumpmedya-sites' ) ),
		array( __( 'Hannah Clarke', 'pumpmedya-sites' ), __( 'Studio manager', 'pumpmedya-sites' ), __( 'Fees, programmes and the first person you will speak to.', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $people as $person ) {
		$out[] = '<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"16px"},"blockGap":"0"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;padding-top:16px">'
			. pumppress_sites_join(
				array(
					'<!-- wp:paragraph {"style":{"typography":{"fontSize":"24px","fontWeight":"500","lineHeight":"1.15"}},"fontFamily":"display"} -->' . "\n"
						. '<p class="has-display-font-family" style="font-size:24px;font-weight:500;line-height:1.15">' . pumppress_sites_text( $person[0] ) . "</p>\n<!-- /wp:paragraph -->",
					'<!-- wp:paragraph {"style":{"typography":{"fontSize":"11px","textTransform":"uppercase","letterSpacing":"0.14em"},"spacing":{"margin":{"top":"6px","bottom":"10px"}}},"textColor":"subtle"} -->' . "\n"
						. '<p class="has-subtle-color has-text-color" style="margin-top:6px;margin-bottom:10px;font-size:11px;letter-spacing:0.14em;text-transform:uppercase">' . pumppress_sites_text( $person[1] ) . "</p>\n<!-- /wp:paragraph -->",
					pumppress_sites_paragraph( pumppress_sites_text( $person[2] ), 'muted', 'small' ),
				)
			)
			. "</div>\n<!-- /wp:group -->";
	}

	return '<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|contrast","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"var:preset|spacing|50"},"padding":{"top":"32px"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--contrast);border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--50);padding-top:32px">'
		. pumppress_sites_grid( implode( "\n\n", $out ), 5, '12rem', '', 'var:preset|spacing|50' )
		. "</div>\n<!-- /wp:group -->";
}

/**
 * Awards and shortlists, as a table without a header row.
 *
 * @return string
 */
function pumppress_sites_studio_awards_table() {
	$awards = array(
		array( '2026', __( 'RIBA South West', 'pumpmedya-sites' ), __( 'Regional award, Kingsdown House', 'pumpmedya-sites' ) ),
		array( '2025', __( 'Bristol Civic Society', 'pumpmedya-sites' ), __( 'Design award, Welsh Back Studios', 'pumpmedya-sites' ) ),
		array( '2024', __( 'AJ Retrofit Awards', 'pumpmedya-sites' ), __( 'Shortlisted, Harptree Barn', 'pumpmedya-sites' ) ),
		array( '2023', __( 'Restaurant and Bar Design Awards', 'pumpmedya-sites' ), __( 'Shortlisted, The Mercer', 'pumpmedya-sites' ) ),
		array( '2022', __( 'Wood Awards', 'pumpmedya-sites' ), __( 'Commended, Redland Flat', 'pumpmedya-sites' ) ),
	);

	$body = '';
	foreach ( $awards as $award ) {
		$body .= '<tr><td>' . pumppress_sites_text( $award[0] ) . '</td><td>' . pumppress_sites_text( $award[1] ) . '</td><td>' . pumppress_sites_text( $award[2] ) . '</td></tr>';
	}

	return '<!-- wp:table {"hasFixedLayout":false,"className":"studio-awards"} -->' . "\n"
		. '<figure class="wp-block-table studio-awards"><table><tbody>' . $body . '</tbody></table></figure>' . "\n<!-- /wp:table -->";
}

/**
 * Three year facts under the studio statement.
 *
 * @return string
 */
function pumppress_sites_studio_facts() {
	$out = array();
	foreach (
		array(
			array( pumppress_sites_studio_years(), __( 'Years in practice', 'pumpmedya-sites' ) ),
			array( '84', __( 'Completed projects', 'pumpmedya-sites' ) ),
			array( '5', __( 'Awards and shortlists', 'pumpmedya-sites' ) ),
		) as $fact
	) {
		$out[] = '<!-- wp:group {"style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontSize":"40px","fontWeight":"400","lineHeight":"1"}},"fontFamily":"display"} -->' . "\n"
			. '<p class="has-display-font-family" style="font-size:40px;font-weight:400;line-height:1">' . pumppress_sites_text( $fact[0] ) . "</p>\n<!-- /wp:paragraph -->\n\n"
			. '<!-- wp:paragraph {"style":{"typography":{"letterSpacing":"0.04em"}},"textColor":"subtle","fontSize":"x-small"} -->' . "\n"
			. '<p class="has-subtle-color has-text-color has-x-small-font-size" style="letter-spacing:0.04em">' . pumppress_sites_text( $fact[1] ) . "</p>\n<!-- /wp:paragraph -->"
			. "</div>\n<!-- /wp:group -->";
	}

	return '<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"var:preset|spacing|60"},"padding":{"top":"24px"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--60);padding-top:24px">'
		. pumppress_sites_grid( implode( "\n\n", $out ), 3, '8rem', '', '24px' )
		. "</div>\n<!-- /wp:group -->";
}

/**
 * Two columns with unequal widths, the left column carrying the heading.
 *
 * @param string $left       Left column blocks.
 * @param string $right      Right column blocks.
 * @param string $left_width Left column width.
 * @return string
 */
function pumppress_sites_studio_statement( $left, $right, $left_width = '40%' ) {
	return pumppress_sites_columns( $left, $right, $left_width );
}

/**
 * Hero: heading left and lead right on the paper ground.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   Heading HTML, already escaped.
 * @param string $lead    Lead.
 * @return string
 */
function pumppress_sites_studio_hero( $eyebrow, $title, $lead ) {
	$left = pumppress_sites_join(
		array(
			pumppress_sites_studio_eyebrow( $eyebrow ),
			"<!-- wp:heading {\"level\":1} -->\n<h1 class=\"wp-block-heading\">" . $title . "</h1>\n<!-- /wp:heading -->",
		)
	);

	$columns = '<!-- wp:columns {"verticalAlignment":"bottom","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->' . "\n"
		. '<div class="wp-block-columns alignwide are-vertically-aligned-bottom"><!-- wp:column {"verticalAlignment":"bottom","width":"55%"} -->' . "\n"
		. '<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:55%">' . $left . "</div>\n<!-- /wp:column -->\n\n"
		. '<!-- wp:column {"verticalAlignment":"bottom","width":"45%"} -->' . "\n"
		. '<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:45%">' . pumppress_sites_lead( $lead ) . "</div>\n<!-- /wp:column --></div>\n<!-- /wp:columns -->";

	return '<!-- wp:group {"align":"full","className":"studio-hero","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull studio-hero" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--50)">' . $columns . "</div>\n<!-- /wp:group -->";
}

/**
 * Caption row under the hero image: two small lines with a hairline.
 *
 * @param string $left  Left line, HTML already escaped.
 * @param string $right Right line.
 * @return string
 */
function pumppress_sites_studio_hero_caption( $left, $right ) {
	$line = '<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px","letterSpacing":"0.06em"}},"textColor":"subtle"} -->' . "\n"
		. '<p class="has-subtle-color has-text-color" style="font-size:12px;letter-spacing:0.06em">%s</p>' . "\n<!-- /wp:paragraph -->";

	$inner = '<!-- wp:group {"align":"wide","className":"studio-cap","style":{"border":{"bottom":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"14px","bottom":"14px"},"blockGap":"20px"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->' . "\n"
		. '<div class="wp-block-group alignwide studio-cap" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-style:solid;border-bottom-width:1px;padding-top:14px;padding-bottom:14px">'
		. sprintf( $line, $left ) . ( '' !== $right ? "\n\n" . sprintf( $line, $right ) : '' )
		. "</div>\n<!-- /wp:group -->";

	return '<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0">' . $inner . "</div>\n<!-- /wp:group -->";
}
