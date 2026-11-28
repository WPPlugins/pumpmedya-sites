<?php
/**
 * Brightside Dental: content and site specific sections used by the patterns.
 *
 * Generic pieces (sections, buttons, grids, columns, images) come from the
 * shared library in includes/blocks.php; this file holds only the Brightside
 * Dental content and its colour choices. Everything returns block markup in
 * the form the block editor saves, so a page opened and saved in the editor
 * without changes keeps the same content. Text is translatable and escaped
 * here; the patterns print the result.
 *
 * Brightside Dental is a fictional business. Every clinician, GDC number,
 * price and statistic is invented for the demo.
 *
 * @package PumpPress_Sites
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

if ( function_exists( 'pumppress_sites_molar_treatments' ) ) {
	return;
}

/**
 * Phone number shown on the site.
 *
 * @return string
 */
function pumppress_sites_molar_phone() {
	return '0113 460 2280';
}

/**
 * Phone link.
 *
 * @return string
 */
function pumppress_sites_molar_phone_href() {
	return 'tel:+441134602280';
}

/**
 * Emergency phone number.
 *
 * @return string
 */
function pumppress_sites_molar_emergency() {
	return '0113 460 2299';
}

/**
 * Emergency phone link.
 *
 * @return string
 */
function pumppress_sites_molar_emergency_href() {
	return 'tel:+441134602299';
}

/**
 * Email address shown on the site.
 *
 * @return string
 */
function pumppress_sites_molar_email() {
	return 'hello@brightsidedental.example';
}

/**
 * Street address.
 *
 * @return string
 */
function pumppress_sites_molar_address() {
	return __( '18 Otley Road, Headingley, Leeds LS6 2AA', 'pumpmedya-sites' );
}

/**
 * URL of an imported Brightside Dental page.
 *
 * @param string $page Page slug from site.json.
 * @return string
 */
function pumppress_sites_molar_url( $page ) {
	return pumppress_sites_page_url( 'molar', $page );
}

/**
 * Years since the practice opened (2012).
 *
 * @return string
 */
function pumppress_sites_molar_years() {
	return (string) ( (int) gmdate( 'Y' ) - 2012 );
}

/**
 * Accreditation badges.
 *
 * @return string[]
 */
function pumppress_sites_molar_badges() {
	return array(
		__( 'GDC registered clinicians', 'pumpmedya-sites' ),
		__( 'CQC rated Outstanding', 'pumpmedya-sites' ),
		__( 'Invisalign Diamond provider', 'pumpmedya-sites' ),
		__( 'BDA Good Practice', 'pumpmedya-sites' ),
	);
}

/**
 * Opening hours.
 *
 * @return array<int, array{0: string, 1: string}>
 */
function pumppress_sites_molar_hours() {
	return array(
		array( __( 'Monday to Thursday', 'pumpmedya-sites' ), __( '8:00 to 19:00', 'pumpmedya-sites' ) ),
		array( __( 'Friday', 'pumpmedya-sites' ), __( '8:00 to 17:00', 'pumpmedya-sites' ) ),
		array( __( 'Saturday', 'pumpmedya-sites' ), __( '9:00 to 14:00', 'pumpmedya-sites' ) ),
		array( __( 'Sunday', 'pumpmedya-sites' ), __( 'Closed, emergency line open', 'pumpmedya-sites' ) ),
	);
}

/**
 * Treatments.
 *
 * @return array<int, array<string, mixed>>
 */
function pumppress_sites_molar_treatments() {
	$checkups = __( 'Check-ups', 'pumpmedya-sites' );
	$cosmetic = __( 'Cosmetic', 'pumpmedya-sites' );
	$straight = __( 'Straightening', 'pumpmedya-sites' );
	$implants = __( 'Implants and repairs', 'pumpmedya-sites' );

	return array(
		array(
			'slug'  => 'new-patient',
			'group' => $checkups,
			'title' => __( 'New patient examination', 'pumpmedya-sites' ),
			'blurb' => __( 'Forty minutes with a dentist, digital X-rays, gum measurements, an oral cancer screening and a written plan with prices before anything is booked.', 'pumpmedya-sites' ),
			'price' => 45,
			'note'  => __( 'first visit, normally £90', 'pumpmedya-sites' ),
			'time'  => __( '40 min', 'pumpmedya-sites' ),
			'img'   => 'treat-exam.svg',
		),
		array(
			'slug'  => 'hygiene',
			'group' => $checkups,
			'title' => __( 'Hygiene and Airflow polish', 'pumpmedya-sites' ),
			'blurb' => __( 'Scale, polish and stain removal with an Airflow handpiece. Most patients come every six months; smokers and implant patients every four.', 'pumpmedya-sites' ),
			'price' => 68,
			'note'  => '',
			'time'  => __( '30 min', 'pumpmedya-sites' ),
			'img'   => 'treat-hygiene.svg',
		),
		array(
			'slug'  => 'children',
			'group' => $checkups,
			'title' => __( 'Children under 12', 'pumpmedya-sites' ),
			'blurb' => __( 'Free with a parent on a membership plan. Fluoride varnish, fissure sealants and a first visit that is about counting teeth, not drilling them.', 'pumpmedya-sites' ),
			'price' => 0,
			'note'  => __( 'free on a family plan', 'pumpmedya-sites' ),
			'time'  => __( '20 min', 'pumpmedya-sites' ),
			'img'   => 'treat-children.svg',
		),
		array(
			'slug'  => 'whitening',
			'group' => $cosmetic,
			'title' => __( 'Enlighten whitening', 'pumpmedya-sites' ),
			'blurb' => __( 'Custom trays, fourteen nights at home and a final in-clinic appointment. Shade B1 in almost every case, with sensitivity managed as you go.', 'pumpmedya-sites' ),
			'price' => 395,
			'note'  => '',
			'time'  => __( '3 visits', 'pumpmedya-sites' ),
			'img'   => 'treat-whitening.svg',
		),
		array(
			'slug'  => 'bonding',
			'group' => $cosmetic,
			'title' => __( 'Composite bonding', 'pumpmedya-sites' ),
			'blurb' => __( 'Chips, gaps and worn edges rebuilt in tooth-coloured composite in a single appointment. No drilling of healthy enamel.', 'pumpmedya-sites' ),
			'price' => 250,
			'note'  => __( 'per tooth', 'pumpmedya-sites' ),
			'time'  => __( '1 visit', 'pumpmedya-sites' ),
			'img'   => 'treat-bonding.svg',
		),
		array(
			'slug'  => 'veneers',
			'group' => $cosmetic,
			'title' => __( 'Porcelain veneers', 'pumpmedya-sites' ),
			'blurb' => __( 'Designed on a 3D scan, tried in wax so you approve the shape before we prepare a single tooth. Made by a Leeds ceramist.', 'pumpmedya-sites' ),
			'price' => 895,
			'note'  => __( 'per tooth', 'pumpmedya-sites' ),
			'time'  => __( '3 visits', 'pumpmedya-sites' ),
			'img'   => 'treat-veneers.svg',
		),
		array(
			'slug'  => 'invisalign',
			'group' => $straight,
			'title' => __( 'Invisalign clear aligners', 'pumpmedya-sites' ),
			'blurb' => __( 'Free scan and a preview of the finished result on screen before you commit. Diamond provider, retainers and one year of refinements included.', 'pumpmedya-sites' ),
			'price' => 2450,
			'note'  => '',
			'time'  => __( '5 to 14 months', 'pumpmedya-sites' ),
			'img'   => 'treat-aligners.svg',
		),
		array(
			'slug'  => 'fixed-braces',
			'group' => $straight,
			'title' => __( 'Fixed ceramic braces', 'pumpmedya-sites' ),
			'blurb' => __( 'For rotations and bite corrections that aligners cannot reach. Tooth-coloured brackets, adjustments every six weeks.', 'pumpmedya-sites' ),
			'price' => 3100,
			'note'  => '',
			'time'  => __( '12 to 20 months', 'pumpmedya-sites' ),
			'img'   => 'treat-braces.svg',
		),
		array(
			'slug'  => 'implants',
			'group' => $implants,
			'title' => __( 'Dental implants', 'pumpmedya-sites' ),
			'blurb' => __( 'Placed and restored here by our own implant surgeon, guided by a CBCT scan. Ten-year guarantee on the fixture when you keep your hygiene visits.', 'pumpmedya-sites' ),
			'price' => 2150,
			'note'  => __( 'per implant, crown included', 'pumpmedya-sites' ),
			'time'  => __( '4 to 6 months', 'pumpmedya-sites' ),
			'img'   => 'treat-implant.svg',
		),
		array(
			'slug'  => 'crowns',
			'group' => $implants,
			'title' => __( 'Crowns, inlays and bridges', 'pumpmedya-sites' ),
			'blurb' => __( 'Scanned, not moulded, so there is no impression tray. Temporary fitted the same day, final work in about two weeks.', 'pumpmedya-sites' ),
			'price' => 695,
			'note'  => '',
			'time'  => __( '2 visits', 'pumpmedya-sites' ),
			'img'   => 'treat-crown.svg',
		),
		array(
			'slug'  => 'root-canal',
			'group' => $implants,
			'title' => __( 'Root canal treatment', 'pumpmedya-sites' ),
			'blurb' => __( 'Under a microscope, usually in one longer appointment. Saving a tooth beats replacing it, and we will tell you honestly when it cannot be saved.', 'pumpmedya-sites' ),
			'price' => 420,
			'note'  => '',
			'time'  => __( '90 min', 'pumpmedya-sites' ),
			'img'   => 'treat-rootcanal.svg',
		),
		array(
			'slug'  => 'emergency',
			'group' => __( 'Emergency', 'pumpmedya-sites' ),
			'title' => __( 'Emergency appointment', 'pumpmedya-sites' ),
			'blurb' => __( 'Slots held every morning and afternoon for pain, swelling, breaks and lost crowns. Call before 10:00 and you are seen the same day.', 'pumpmedya-sites' ),
			'price' => 95,
			'note'  => __( 'includes X-ray and pain relief', 'pumpmedya-sites' ),
			'time'  => __( 'same day', 'pumpmedya-sites' ),
			'img'   => 'treat-emergency.svg',
		),
	);
}

/**
 * Nervous patient promises.
 *
 * @return array<int, array{0: string, 1: string}>
 */
function pumppress_sites_molar_promises() {
	return array(
		array( __( 'Tell us before you sit down', 'pumpmedya-sites' ), __( 'The note is on your file. Nobody asks you to explain it twice, and nobody uses the word relax.', 'pumpmedya-sites' ) ),
		array( __( 'Stop signal that works', 'pumpmedya-sites' ), __( 'Raise a hand and everything stops, including the drill. We wait as long as you need.', 'pumpmedya-sites' ) ),
		array( __( 'Longer first appointments', 'pumpmedya-sites' ), __( 'Forty minutes, so the first visit can be talking and looking rather than treatment.', 'pumpmedya-sites' ) ),
		array( __( 'Numbing before the numbing', 'pumpmedya-sites' ), __( 'Topical gel first, then the slowest injection in Leeds. Most people tell us they missed it.', 'pumpmedya-sites' ) ),
		array( __( 'Sedation when you want it', 'pumpmedya-sites' ), __( 'Inhalation sedation for £180, or intravenous sedation with our own sedationist for £395.', 'pumpmedya-sites' ) ),
		array( __( 'Prices on paper, always', 'pumpmedya-sites' ), __( 'A written plan with every price before treatment starts. No decisions made in the chair.', 'pumpmedya-sites' ) ),
	);
}

/**
 * The team.
 *
 * @return array<int, array{0: string, 1: string, 2: string, 3: string, 4: string}> Name, role, GDC line, bio, image file.
 */
function pumppress_sites_molar_team() {
	return array(
		array( __( 'Dr Amara Boateng', 'pumpmedya-sites' ), __( 'Principal dentist and implant surgeon', 'pumpmedya-sites' ), __( 'GDC 118472', 'pumpmedya-sites' ), __( 'BDS Leeds, MSc Implant Dentistry Manchester. Placed just over 900 implants. Opened Brightside in 2012 above a bike shop on Otley Road.', 'pumpmedya-sites' ), 'team-amara.svg' ),
		array( __( 'Dr Ravi Chandran', 'pumpmedya-sites' ), __( 'Orthodontist', 'pumpmedya-sites' ), __( 'GDC 204188', 'pumpmedya-sites' ), __( 'BDS Sheffield, MSc Orthodontics. Invisalign Diamond provider, around 1,200 aligner cases and 300 fixed brace cases.', 'pumpmedya-sites' ), 'team-ravi.svg' ),
		array( __( 'Dr Lucy Fairhurst', 'pumpmedya-sites' ), __( 'Dentist, cosmetic and restorative', 'pumpmedya-sites' ), __( 'GDC 261903', 'pumpmedya-sites' ), __( 'BDS Newcastle. Bonding, veneers and whitening. Trains our nurses on photography so every case is recorded properly.', 'pumpmedya-sites' ), 'team-lucy.svg' ),
		array( __( 'Kirsty Nolan', 'pumpmedya-sites' ), __( 'Dental hygienist and therapist', 'pumpmedya-sites' ), __( 'GDC 7412', 'pumpmedya-sites' ), __( 'Dip DH, Dip DT. The clinician nervous patients ask for by name. Runs our gum health programme.', 'pumpmedya-sites' ), 'team-kirsty.svg' ),
		array( __( 'Dr Sam Okoro', 'pumpmedya-sites' ), __( 'Dentist, endodontics', 'pumpmedya-sites' ), __( 'GDC 239055', 'pumpmedya-sites' ), __( 'BDS Birmingham. Microscope root canals, four days a week. Takes the cases other practices refer out.', 'pumpmedya-sites' ), 'team-sam.svg' ),
		array( __( 'Helen Ashcroft', 'pumpmedya-sites' ), __( 'Practice manager', 'pumpmedya-sites' ), __( 'Registered manager', 'pumpmedya-sites' ), __( 'Runs the diary, the plans and the CQC file. Twelve years in dentistry, nine of them here.', 'pumpmedya-sites' ), 'team-helen.svg' ),
	);
}

/**
 * Smile cases.
 *
 * @return array<int, array<string, string>>
 */
function pumppress_sites_molar_smiles() {
	return array(
		array(
			'title'     => __( 'Crowding, upper front teeth', 'pumpmedya-sites' ),
			'treatment' => __( 'Invisalign and whitening', 'pumpmedya-sites' ),
			'duration'  => __( '9 months', 'pumpmedya-sites' ),
			'cost'      => __( '£2,890', 'pumpmedya-sites' ),
			'note'      => __( 'Twenty-two aligners, then two weeks of whitening and a fixed retainer behind the upper six.', 'pumpmedya-sites' ),
			'before'    => 'smile-aligners-before.svg',
			'after'     => 'smile-aligners-after.svg',
		),
		array(
			'title'     => __( 'Worn and chipped edges', 'pumpmedya-sites' ),
			'treatment' => __( 'Composite bonding, six teeth', 'pumpmedya-sites' ),
			'duration'  => __( 'One appointment', 'pumpmedya-sites' ),
			'cost'      => __( '£1,500', 'pumpmedya-sites' ),
			'note'      => __( 'Edges rebuilt in composite in a single three-hour visit. No healthy enamel removed.', 'pumpmedya-sites' ),
			'before'    => '',
			'after'     => 'smile-bonding-after.svg',
		),
		array(
			'title'     => __( 'Missing tooth, upper left', 'pumpmedya-sites' ),
			'treatment' => __( 'Single implant and crown', 'pumpmedya-sites' ),
			'duration'  => __( '5 months', 'pumpmedya-sites' ),
			'cost'      => __( '£2,150', 'pumpmedya-sites' ),
			'note'      => __( 'CBCT planned, placed under local anaesthetic, crown fitted after four months of healing.', 'pumpmedya-sites' ),
			'before'    => '',
			'after'     => 'smile-implant-after.svg',
		),
		array(
			'title'     => __( 'Discoloured and uneven front teeth', 'pumpmedya-sites' ),
			'treatment' => __( 'Six porcelain veneers', 'pumpmedya-sites' ),
			'duration'  => __( '6 weeks', 'pumpmedya-sites' ),
			'cost'      => __( '£5,370', 'pumpmedya-sites' ),
			'note'      => __( 'Designed on a scan, tried in wax, approved by the patient before any preparation.', 'pumpmedya-sites' ),
			'before'    => '',
			'after'     => 'smile-veneers-after.svg',
		),
	);
}

/**
 * Pictures of the practice.
 *
 * @return array<int, array{0: string, 1: string}> Title, image file.
 */
function pumppress_sites_molar_gallery() {
	return array(
		array( __( 'Reception, Otley Road', 'pumpmedya-sites' ), 'reception.svg' ),
		array( __( 'Surgery one', 'pumpmedya-sites' ), 'surgery-one.svg' ),
		array( __( 'Scanning room', 'pumpmedya-sites' ), 'scanning-room.svg' ),
		array( __( 'Hygiene surgery', 'pumpmedya-sites' ), 'hygiene-surgery.svg' ),
		array( __( 'Implant theatre', 'pumpmedya-sites' ), 'implant-theatre.svg' ),
		array( __( 'Waiting area, first floor', 'pumpmedya-sites' ), 'waiting-area.svg' ),
	);
}

/**
 * Patient reviews.
 *
 * @return array<int, array{0: string, 1: string, 2: string}> Name, place, text.
 */
function pumppress_sites_molar_reviews() {
	return array(
		array( __( 'Jodie H.', 'pumpmedya-sites' ), __( 'Kirkstall', 'pumpmedya-sites' ), __( 'I had not been to a dentist since 2009. They booked me a double appointment, nobody told me off, and I have been back four times since.', 'pumpmedya-sites' ) ),
		array( __( 'Ade F.', 'pumpmedya-sites' ), __( 'Chapel Allerton', 'pumpmedya-sites' ), __( 'The Invisalign preview sold it. I could see the finish before I paid a penny, and it landed almost exactly there in nine months.', 'pumpmedya-sites' ) ),
		array( __( 'Marta W.', 'pumpmedya-sites' ), __( 'Horsforth', 'pumpmedya-sites' ), __( 'Broke a molar on a Saturday morning. Seen at 11:20, temporary crown the same day, full price written down before they started.', 'pumpmedya-sites' ) ),
		array( __( 'Callum B.', 'pumpmedya-sites' ), __( 'Headingley', 'pumpmedya-sites' ), __( 'The hygienist explained my gum scores with the numbers on screen. First time in twenty years anyone has bothered.', 'pumpmedya-sites' ) ),
	);
}

/**
 * Membership plans.
 *
 * @return array<int, array{0: string, 1: string, 2: string, 3: string[]}>
 */
function pumppress_sites_molar_plans() {
	$month = __( 'a month', 'pumpmedya-sites' );

	return array(
		array( __( 'Care', 'pumpmedya-sites' ), __( '£16.90', 'pumpmedya-sites' ), $month, array( __( '2 examinations a year', 'pumpmedya-sites' ), __( '2 hygiene visits a year', 'pumpmedya-sites' ), __( '10% off all treatment', 'pumpmedya-sites' ), __( 'Emergency appointment fee waived', 'pumpmedya-sites' ) ) ),
		array( __( 'Care Plus', 'pumpmedya-sites' ), __( '£27.50', 'pumpmedya-sites' ), $month, array( __( '3 hygiene visits a year', 'pumpmedya-sites' ), __( 'Digital X-rays included', 'pumpmedya-sites' ), __( '20% off all treatment', 'pumpmedya-sites' ), __( 'Worldwide dental injury cover', 'pumpmedya-sites' ) ) ),
		array( __( 'Family', 'pumpmedya-sites' ), __( '£46.00', 'pumpmedya-sites' ), $month, array( __( 'Two adults on Care', 'pumpmedya-sites' ), __( 'Children under 12 free', 'pumpmedya-sites' ), __( 'Free fluoride and sealants', 'pumpmedya-sites' ), __( '15% off all treatment', 'pumpmedya-sites' ) ) ),
	);
}

/**
 * The four steps of a first visit.
 *
 * @return array<int, array{0: string, 1: string}>
 */
function pumppress_sites_molar_steps() {
	return array(
		array( __( 'Book the £45 examination', 'pumpmedya-sites' ), __( 'Online in about a minute, or by phone if you would rather talk to Helen. Evening and Saturday slots exist.', 'pumpmedya-sites' ) ),
		array( __( 'Forty minutes, no treatment', 'pumpmedya-sites' ), __( 'X-rays, gum measurements, photographs and an oral cancer screening. Nothing is drilled on a first visit.', 'pumpmedya-sites' ) ),
		array( __( 'A written plan with prices', 'pumpmedya-sites' ), __( 'Options in order of cost, what happens if you do nothing, and the monthly figure if you want to spread it.', 'pumpmedya-sites' ) ),
		array( __( 'You decide, at home', 'pumpmedya-sites' ), __( 'The plan is emailed the same day. We do not chase, and the quoted price stands for six months.', 'pumpmedya-sites' ) ),
	);
}

/**
 * Frequently asked questions.
 *
 * @return array<int, array{0: string, 1: string}>
 */
function pumppress_sites_molar_faqs() {
	return array(
		array( __( 'Are you taking new NHS patients?', 'pumpmedya-sites' ), __( 'No. Brightside is a private practice, which is why the examination price and every treatment price is published here. Children of members are seen free under 12.', 'pumpmedya-sites' ) ),
		array( __( 'What does the £45 examination include?', 'pumpmedya-sites' ), __( 'Forty minutes with a dentist, digital X-rays if you need them, gum measurements, photographs, an oral cancer screening and a written plan with prices. It is £90 after the first visit.', 'pumpmedya-sites' ) ),
		array( __( 'Can I spread the cost?', 'pumpmedya-sites' ), __( 'Treatments over £500 can go on 0% finance over 12 months, or 24 months at 9.9% APR representative. Subject to status, and you can settle early with no fee.', 'pumpmedya-sites' ) ),
		array( __( 'I am genuinely frightened of dentists.', 'pumpmedya-sites' ), __( 'Say so when you book and it goes on your file. You get a longer appointment, a stop signal that we honour, and sedation if you want it. Read the six promises on the About page.', 'pumpmedya-sites' ) ),
		array( __( 'How quickly can I be seen in pain?', 'pumpmedya-sites' ), __( 'Call the emergency line before 10:00 on a weekday and you are seen that day. Saturday morning slots are held back for emergencies too.', 'pumpmedya-sites' ) ),
		array( __( 'Do you take referrals from other practices?', 'pumpmedya-sites' ), __( 'Yes, for implants, microscope endodontics and complex orthodontics. Send the referral to the practice email with radiographs attached.', 'pumpmedya-sites' ) ),
	);
}

/**
 * Emphasised words inside a heading: mint, upright.
 *
 * @param string $text Words.
 * @return string HTML.
 */
function pumppress_sites_molar_em( $text ) {
	return '<mark style="background-color:transparent" class="has-inline-color has-accent-color">' . pumppress_sites_text( $text ) . '</mark>';
}

/**
 * Heading text with emphasised words.
 *
 * @param string $template Text with %s where the emphasised words go.
 * @param string $emphasis Emphasised words.
 * @return string HTML for a heading.
 */
function pumppress_sites_molar_title( $template, $emphasis ) {
	return str_replace( '%s', pumppress_sites_molar_em( $emphasis ), pumppress_sites_text( $template ) );
}

/**
 * Heading with HTML content.
 *
 * @param string $html  Heading HTML, already escaped.
 * @param int    $level Level.
 * @param array  $a     Options: size (preset slug), color (palette slug), fs (font size), weight, lh, align.
 * @return string
 */
function pumppress_sites_molar_heading( $html, $level = 2, array $a = array() ) {
	$a = wp_parse_args(
		$a,
		array(
			'size'   => '',
			'color'  => '',
			'fs'     => '',
			'weight' => '',
			'lh'     => '',
			'align'  => '',
		)
	);

	$level = (int) $level;
	$typo  = array();
	$style = array();
	if ( $a['fs'] ) {
		$typo[]  = '"fontSize":"' . $a['fs'] . '"';
		$style[] = 'font-size:' . $a['fs'];
	}
	if ( $a['weight'] ) {
		$typo[]  = '"fontWeight":"' . $a['weight'] . '"';
		$style[] = 'font-weight:' . $a['weight'];
	}
	if ( $a['lh'] ) {
		$typo[]  = '"lineHeight":"' . $a['lh'] . '"';
		$style[] = 'line-height:' . $a['lh'];
	}

	if ( $a['align'] ) {
		$typo[] = '"textAlign":"' . $a['align'] . '"';
	}

	$attrs = array();
	$class = array( 'wp-block-heading' );
	if ( $a['align'] ) {
		$class[] = 'has-text-align-' . $a['align'];
	}
	if ( 2 !== $level ) {
		$attrs[] = '"level":' . $level;
	}
	if ( $typo ) {
		$attrs[] = '"style":{"typography":{' . implode( ',', $typo ) . '}}';
	}
	if ( $a['color'] ) {
		$attrs[] = '"textColor":"' . $a['color'] . '"';
		$class[] = 'has-' . $a['color'] . '-color has-text-color';
	}
	if ( $a['size'] ) {
		$attrs[] = '"fontSize":"' . $a['size'] . '"';
		$class[] = 'has-' . $a['size'] . '-font-size';
	}

	$attrs = $attrs ? ' {' . implode( ',', $attrs ) . '}' : '';
	$css   = $style ? ' style="' . implode( ';', $style ) . '"' : '';
	return "<!-- wp:heading{$attrs} -->\n<h{$level} class=\"" . implode( ' ', $class ) . "\"{$css}>" . $html . "</h{$level}>\n<!-- /wp:heading -->";
}

/**
 * Paragraph with palette colour, font and custom typography.
 *
 * @param string $html Paragraph HTML, already escaped.
 * @param array  $a    Options: color, size (preset slug), family (preset slug), fs (font size), weight, ls, lh, tt, align, class.
 * @return string
 */
function pumppress_sites_molar_p( $html, array $a = array() ) {
	$a = wp_parse_args(
		$a,
		array(
			'color'  => '',
			'size'   => '',
			'family' => '',
			'fs'     => '',
			'weight' => '',
			'ls'     => '',
			'lh'     => '',
			'tt'     => '',
			'align'  => '',
			'class'  => '',
		)
	);

	$typo  = array();
	$style = array();
	if ( $a['fs'] ) {
		$typo[]  = '"fontSize":"' . $a['fs'] . '"';
		$style[] = 'font-size:' . $a['fs'];
	}
	if ( $a['weight'] ) {
		$typo[]  = '"fontWeight":"' . $a['weight'] . '"';
		$style[] = 'font-weight:' . $a['weight'];
	}
	if ( $a['ls'] ) {
		$typo[]  = '"letterSpacing":"' . $a['ls'] . '"';
		$style[] = 'letter-spacing:' . $a['ls'];
	}
	if ( $a['lh'] ) {
		$typo[]  = '"lineHeight":"' . $a['lh'] . '"';
		$style[] = 'line-height:' . $a['lh'];
	}
	if ( $a['tt'] ) {
		$typo[]  = '"textTransform":"' . $a['tt'] . '"';
		$style[] = 'text-transform:' . $a['tt'];
	}
	if ( $a['align'] ) {
		$typo[] = '"textAlign":"' . $a['align'] . '"';
	}

	$attrs = array();
	$class = array();
	if ( $a['class'] ) {
		$attrs[] = '"className":"' . $a['class'] . '"';
		$class[] = $a['class'];
	}
	if ( $a['align'] ) {
		$class[] = 'has-text-align-' . $a['align'];
	}
	if ( $typo ) {
		$attrs[] = '"style":{"typography":{' . implode( ',', $typo ) . '}}';
	}
	if ( $a['color'] ) {
		$attrs[] = '"textColor":"' . $a['color'] . '"';
		$class[] = 'has-' . $a['color'] . '-color has-text-color';
	}
	if ( $a['size'] ) {
		$attrs[] = '"fontSize":"' . $a['size'] . '"';
	}
	if ( $a['family'] ) {
		$attrs[] = '"fontFamily":"' . $a['family'] . '"';
		$class[] = 'has-' . $a['family'] . '-font-family';
	}
	if ( $a['size'] ) {
		$class[] = 'has-' . $a['size'] . '-font-size';
	}

	$attrs = $attrs ? ' {' . implode( ',', $attrs ) . '}' : '';
	$class = $class ? ' class="' . implode( ' ', $class ) . '"' : '';
	$style = $style ? ' style="' . implode( ';', $style ) . '"' : '';
	return "<!-- wp:paragraph{$attrs} -->\n<p{$class}{$style}>" . $html . "</p>\n<!-- /wp:paragraph -->";
}

/**
 * Small uppercase label above a heading.
 *
 * @param string $text  Text.
 * @param string $color Palette slug.
 * @return string
 */
function pumppress_sites_molar_eyebrow( $text, $color = 'accent' ) {
	return pumppress_sites_molar_p(
		pumppress_sites_text( $text ),
		array(
			'color'  => $color,
			'fs'     => '12px',
			'weight' => '700',
			'ls'     => '0.16em',
			'tt'     => 'uppercase',
		)
	);
}

/**
 * Eyebrow, heading and lead in a narrow column.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   Heading text.
 * @param string $lead    Lead or ''.
 * @param string $color   Lead colour slug.
 * @return string
 */
function pumppress_sites_molar_intro( $eyebrow, $title, $lead = '', $color = 'muted' ) {
	return '<!-- wp:group {"className":"molar-head","style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group molar-head">'
		. pumppress_sites_join(
			array(
				pumppress_sites_molar_eyebrow( $eyebrow ),
				pumppress_sites_heading( $title ),
				$lead ? pumppress_sites_lead( $lead, $color ) : '',
			)
		)
		. "</div>\n<!-- /wp:group -->";
}

/**
 * Button on top of the shared look.
 *
 * @param string $text  Label.
 * @param string $url   Link.
 * @param string $style mint (default), ink, line (outline) or ghost (white outline on a dark or mint band).
 * @param string $size  '' (default), lg or sm.
 * @return string
 */
function pumppress_sites_molar_button( $text, $url, $style = 'mint', $size = '' ) {
	$attrs = array();
	$links = array( 'wp-block-button__link' );
	$css   = array();
	$outer = 'wp-block-button';

	if ( 'ink' === $style ) {
		$attrs[] = '"backgroundColor":"contrast"';
		$attrs[] = '"textColor":"base"';
		$links[] = 'has-base-color has-contrast-background-color has-text-color has-background';
	} elseif ( 'line' === $style ) {
		$attrs[] = '"className":"is-style-outline"';
		$outer  .= ' is-style-outline';
	} elseif ( 'ghost' === $style ) {
		$attrs[] = '"textColor":"base"';
		$attrs[] = '"className":"is-style-outline molar-ghost"';
		$links[] = 'has-base-color has-text-color';
		$outer  .= ' is-style-outline molar-ghost';
	}

	$sizes = array(
		'lg' => array( '17px', '32px', '17px' ),
		'sm' => array( '9px', '18px', '14px' ),
	);
	$style_attr = array();
	if ( isset( $sizes[ $size ] ) ) {
		list( $pad_y, $pad_x, $font ) = $sizes[ $size ];
		$style_attr[]                 = '"spacing":{"padding":{"top":"' . $pad_y . '","bottom":"' . $pad_y . '","left":"' . $pad_x . '","right":"' . $pad_x . '"}}';
		$style_attr[]                 = '"typography":{"fontSize":"' . $font . '"}';
		$links[]                      = 'has-custom-font-size';
		$css[]                        = 'padding-top:' . $pad_y . ';padding-right:' . $pad_x . ';padding-bottom:' . $pad_y . ';padding-left:' . $pad_x . ';font-size:' . $font;
	}
	if ( $style_attr ) {
		$attrs[] = '"style":{' . implode( ',', $style_attr ) . '}';
	}
	$links[] = 'wp-element-button';

	$attrs = $attrs ? ' {' . implode( ',', $attrs ) . '}' : '';
	$css   = $css ? ' style="' . implode( ';', $css ) . '"' : '';

	return "<!-- wp:button{$attrs} -->\n<div class=\"{$outer}\"><a class=\"" . implode( ' ', $links ) . '" href="' . esc_url( $url ) . '"' . $css . '>' . pumppress_sites_text( $text ) . "</a></div>\n<!-- /wp:button -->";
}

/**
 * Buttons row.
 *
 * @param string[] $buttons Button markup.
 * @param string   $margin  Top margin spacing preset slug.
 * @param string   $justify Flex justification or ''.
 * @return string
 */
function pumppress_sites_molar_buttons( array $buttons, $margin = '40', $justify = '' ) {
	$layout = $justify ? '"layout":{"type":"flex","justifyContent":"' . $justify . '"},' : '';
	$style  = $margin ? 'margin-top:var(--wp--preset--spacing--' . $margin . ')' : '';
	$attr   = $margin ? '"style":{"spacing":{"margin":{"top":"var:preset|spacing|' . $margin . '"}}}' : '';
	$attrs  = rtrim( $attr . ( $attr && $layout ? ',' : '' ) . rtrim( $layout, ',' ), ',' );

	return '<!-- wp:buttons' . ( $attrs ? ' {' . $attrs . '}' : '' ) . " -->\n"
		. '<div class="wp-block-buttons"' . ( $style ? ' style="' . $style . '"' : '' ) . '>' . implode( "\n\n", $buttons ) . "</div>\n<!-- /wp:buttons -->";
}

/**
 * Image block for a Brightside Dental image.
 *
 * @param string $file   File in images/.
 * @param string $alt    Alt text.
 * @param string $ratio  Aspect ratio.
 * @param string $radius Border radius or ''.
 * @return string
 */
function pumppress_sites_molar_image( $file, $alt, $ratio = '4/3', $radius = '' ) {
	return pumppress_sites_image( 'molar', $file, $alt, $ratio, $radius );
}

/**
 * Picture with a caption on the picture.
 *
 * @param string $file    File in images/.
 * @param string $alt     Alt text.
 * @param string $caption Caption.
 * @param string $ratio   Aspect ratio.
 * @param string $radius  Border radius.
 * @return string
 */
function pumppress_sites_molar_shot( $file, $alt, $caption, $ratio = '4/3', $radius = '18px' ) {
	return "<!-- wp:image {\"aspectRatio\":\"{$ratio}\",\"scale\":\"cover\",\"sizeSlug\":\"full\",\"linkDestination\":\"none\",\"className\":\"molar-shot\",\"style\":{\"border\":{\"radius\":\"{$radius}\"}}} -->\n"
		. '<figure class="wp-block-image size-full has-custom-border molar-shot"><img src="' . esc_url( pumppress_sites_asset_url( 'molar', 'images/' . $file ) ) . '" alt="' . pumppress_sites_alt( $alt ) . "\" style=\"border-radius:{$radius};aspect-ratio:{$ratio};object-fit:cover\"/><figcaption class=\"wp-element-caption\">" . pumppress_sites_text( $caption ) . "</figcaption></figure>\n<!-- /wp:image -->";
}

/**
 * Round portrait image of a clinician.
 *
 * @param string $file File in images/.
 * @param string $alt  Alt text.
 * @return string
 */
function pumppress_sites_molar_avatar( $file, $alt ) {
	return "<!-- wp:image {\"width\":\"86px\",\"height\":\"86px\",\"scale\":\"cover\",\"sizeSlug\":\"full\",\"linkDestination\":\"none\",\"className\":\"molar-avatar\",\"style\":{\"border\":{\"radius\":\"999px\"}}} -->\n"
		. '<figure class="wp-block-image size-full is-resized has-custom-border molar-avatar"><img src="' . esc_url( pumppress_sites_asset_url( 'molar', 'images/' . $file ) ) . '" alt="' . pumppress_sites_alt( $alt ) . '" style="border-radius:999px;object-fit:cover;width:86px;height:86px"/></figure>' . "\n<!-- /wp:image -->";
}

/**
 * Inner page header: mint wash with a line underneath.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   H1 text.
 * @param string $lead    Lead.
 * @return string
 */
function pumppress_sites_molar_page_header( $eyebrow, $title, $lead ) {
	$inner = pumppress_sites_join(
		array(
			pumppress_sites_molar_eyebrow( $eyebrow ),
			pumppress_sites_heading( $title, 1 ),
			pumppress_sites_lead( $lead ),
		)
	);

	$pad = 'clamp(2.75rem, 1.5rem + 3vw, 5.25rem)';

	return '<!-- wp:group {"align":"full","className":"molar-page","style":{"border":{"bottom":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"' . $pad . '","bottom":"' . $pad . '"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull molar-page has-surface-background-color has-background" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-style:solid;border-bottom-width:1px;margin-top:0;margin-bottom:0;padding-top:' . $pad . ';padding-bottom:' . $pad . '">'
		. "<!-- wp:group {\"align\":\"wide\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group alignwide\">" . $inner . "</div>\n<!-- /wp:group -->"
		. "</div>\n<!-- /wp:group -->";
}

/**
 * Mint closing band.
 *
 * @param string $title   Heading.
 * @param string $text    Line under the heading.
 * @param string $buttons Buttons markup.
 * @return string
 */
function pumppress_sites_molar_band( $title, $text, $buttons ) {
	$left = "<!-- wp:group {\"className\":\"molar-band-copy\",\"style\":{\"spacing\":{\"blockGap\":\"8px\"}},\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group molar-band-copy\">"
		. pumppress_sites_join(
			array(
				pumppress_sites_heading( $title ),
				pumppress_sites_paragraph( pumppress_sites_text( $text ), 'on-mint', '' ),
			)
		)
		. "</div>\n<!-- /wp:group -->";

	$inner = '<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->' . "\n"
		. '<div class="wp-block-group alignwide">' . $left . "\n\n" . $buttons . "</div>\n<!-- /wp:group -->";

	return '<!-- wp:group {"align":"full","className":"molar-band","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"accent","textColor":"base","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull molar-band has-base-color has-accent-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">' . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Closing band with one booking button.
 *
 * @param string $title  Heading.
 * @param string $text   Line under the heading.
 * @param string $button Button label.
 * @return string
 */
function pumppress_sites_molar_band_book( $title, $text, $button ) {
	return pumppress_sites_molar_band(
		$title,
		$text,
		pumppress_sites_molar_buttons( array( pumppress_sites_molar_button( $button, pumppress_sites_molar_url( 'contact' ), 'ink', 'lg' ) ), '' )
	);
}

/**
 * Dark section (ink) used for the nervous patient promises.
 *
 * @param string $inner Inner blocks.
 * @return string
 */
function pumppress_sites_molar_ink_section( $inner ) {
	$inner = "<!-- wp:group {\"align\":\"wide\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group alignwide\">" . $inner . "</div>\n<!-- /wp:group -->";

	return '<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"backgroundColor":"contrast","textColor":"base","layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull has-base-color has-contrast-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">' . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Group that stacks blocks with a small gap.
 *
 * @param string $inner Inner blocks.
 * @param string $gap   Gap value.
 * @return string
 */
function pumppress_sites_molar_stack( $inner, $gap = '6px' ) {
	return '<!-- wp:group {"style":{"spacing":{"blockGap":"' . $gap . '"}},"layout":{"type":"default"}} -->' . "
"
		. '<div class="wp-block-group">' . $inner . "</div>
<!-- /wp:group -->";
}

/**
 * Columns with explicit widths, vertically centred.
 *
 * @param array<int, array{0: string, 1: string}> $columns Width (or '') and inner blocks per column.
 * @param string                                  $gap     Gap spacing preset slug.
 * @return string
 */
function pumppress_sites_molar_row_columns( array $columns, $gap = '50' ) {
	$out = array();
	foreach ( $columns as $column ) {
		$width = $column[0] ? ',"width":"' . $column[0] . '"' : '';
		$style = $column[0] ? ' style="flex-basis:' . $column[0] . '"' : '';
		$out[] = '<!-- wp:column {"verticalAlignment":"center"' . $width . '} -->' . "\n"
			. '<div class="wp-block-column is-vertically-aligned-center"' . $style . '>' . $column[1] . "</div>\n<!-- /wp:column -->";
	}

	return '<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|' . $gap . '","left":"var:preset|spacing|' . $gap . '"}}}} -->' . "\n"
		. '<div class="wp-block-columns are-vertically-aligned-center">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:columns -->";
}

/**
 * Card: bordered group with padding.
 *
 * @param string $inner      Inner blocks.
 * @param array  $a          Options: bg (palette slug), border (palette slug or hex), radius, pad, gap, width (border px), anchor, class, shadow, custom_bg (hex).
 * @return string
 */
function pumppress_sites_molar_card( $inner, array $a = array() ) {
	$a = wp_parse_args(
		$a,
		array(
			'bg'        => '',
			'custom_bg' => '',
			'border'    => 'line',
			'radius'    => '18px',
			'pad'       => '24px',
			'pad_x'     => '',
			'gap'       => '8px',
			'width'     => '1px',
			'anchor'    => '',
			'class'     => '',
			'shadow'    => '',
		)
	);

	$pad_x      = $a['pad_x'] ? $a['pad_x'] : $a['pad'];
	$border_var = 0 === strpos( $a['border'], '#' ) ? $a['border'] : 'var:preset|color|' . $a['border'];
	$border_css = 0 === strpos( $a['border'], '#' ) ? $a['border'] : 'var(--wp--preset--color--' . $a['border'] . ')';

	$attrs = array();
	if ( $a['class'] ) {
		$attrs[] = '"className":"' . $a['class'] . '"';
	}
	$style  = '"border":{"radius":"' . $a['radius'] . '","width":"' . $a['width'] . '","color":"' . $border_var . '","style":"solid"}';
	$style .= ',"spacing":{"padding":{"top":"' . $a['pad'] . '","bottom":"' . $a['pad'] . '","left":"' . $pad_x . '","right":"' . $pad_x . '"},"blockGap":"' . $a['gap'] . '"}';
	if ( $a['custom_bg'] ) {
		$style .= ',"color":{"background":"' . $a['custom_bg'] . '"}';
	}
	if ( $a['shadow'] ) {
		$style .= ',"shadow":"' . $a['shadow'] . '"';
	}
	$attrs[] = '"style":{' . $style . '}';
	if ( $a['bg'] ) {
		$attrs[] = '"backgroundColor":"' . $a['bg'] . '"';
	}
	$attrs[] = '"layout":{"type":"default"}';
	if ( $a['anchor'] ) {
		$attrs[] = '"anchor":"' . $a['anchor'] . '"';
	}

	$class = array( 'wp-block-group' );
	if ( $a['class'] ) {
		$class[] = $a['class'];
	}
	$class[] = 'has-border-color';
	if ( $a['bg'] ) {
		$class[] = 'has-' . $a['bg'] . '-background-color';
	}
	if ( $a['bg'] || $a['custom_bg'] ) {
		$class[] = 'has-background';
	}

	$css  = 'border-color:' . $border_css . ';border-style:solid;border-width:' . $a['width'] . ';border-radius:' . $a['radius'] . ';';
	if ( $a['custom_bg'] ) {
		$css .= 'background-color:' . $a['custom_bg'] . ';';
	}
	$css .= 'padding-top:' . $a['pad'] . ';padding-right:' . $pad_x . ';padding-bottom:' . $a['pad'] . ';padding-left:' . $pad_x;
	if ( $a['shadow'] ) {
		$css .= ';box-shadow:' . $a['shadow'];
	}

	return '<!-- wp:group {' . implode( ',', $attrs ) . "} -->\n"
		. '<div' . ( $a['anchor'] ? ' id="' . esc_attr( $a['anchor'] ) . '"' : '' ) . ' class="' . implode( ' ', $class ) . '" style="' . $css . '">' . $inner . "</div>\n<!-- /wp:group -->";
}

/**
 * Round number badge.
 *
 * @param string $text Number.
 * @return string
 */
function pumppress_sites_molar_number( $text ) {
	return '<!-- wp:group {"className":"molar-n","style":{"border":{"radius":"999px"}},"backgroundColor":"accent","textColor":"base","layout":{"type":"flex","justifyContent":"center","verticalAlignment":"center"}} -->' . "\n"
		. '<div class="wp-block-group molar-n has-base-color has-accent-background-color has-text-color has-background" style="border-radius:999px">'
		. pumppress_sites_molar_p( pumppress_sites_text( $text ), array( 'fs' => '15px', 'weight' => '800', 'lh' => '1' ) )
		. "</div>\n<!-- /wp:group -->";
}

/**
 * Numbered tile.
 *
 * @param string $title Heading, or '' for a tile without number.
 * @param string $body  Text.
 * @param string $n     Number or ''.
 * @param bool   $dark  On the dark section.
 * @return string
 */
function pumppress_sites_molar_tile( $title, $body, $n = '', $dark = false ) {
	$parts = array();
	if ( '' !== $n ) {
		$parts[] = pumppress_sites_molar_number( $n );
	}
	$parts[] = pumppress_sites_molar_heading( pumppress_sites_text( $title ), 3, array( 'size' => 'large', 'lh' => '1.25' ) );
	$parts[] = $dark
		? pumppress_sites_paragraph( pumppress_sites_text( $body ), 'on-ink', 'small' )
		: pumppress_sites_paragraph( pumppress_sites_text( $body ), 'muted', 'small' );

	return $dark
		? pumppress_sites_molar_card(
			pumppress_sites_join( $parts ),
			array(
				'custom_bg' => '#ffffff0d',
				'border'    => '#ffffff24',
				'class'     => 'molar-tile',
			)
		)
		: pumppress_sites_molar_card(
			pumppress_sites_join( $parts ),
			array(
				'bg'    => 'surface-soft',
				'class' => 'molar-tile',
			)
		);
}

/**
 * Promise tiles.
 *
 * @return string
 */
function pumppress_sites_molar_promise_tiles() {
	$out = array();
	foreach ( pumppress_sites_molar_promises() as $index => $promise ) {
		$out[] = pumppress_sites_molar_tile( $promise[0], $promise[1], (string) ( $index + 1 ), true );
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '15rem', '50', '16px' );
}

/**
 * Opening hours tiles.
 *
 * @return string
 */
function pumppress_sites_molar_hours_tiles() {
	$out = array();
	foreach ( pumppress_sites_molar_hours() as $row ) {
		$out[] = pumppress_sites_molar_tile( $row[0], $row[1] );
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 4, '12rem', '50', '16px' );
}

/**
 * Steps of a first visit.
 *
 * @return string
 */
function pumppress_sites_molar_steps_grid() {
	$out = array();
	foreach ( pumppress_sites_molar_steps() as $index => $step ) {
		/* translators: %d: step number. */
		$label = sprintf( __( 'STEP %d', 'pumpmedya-sites' ), $index + 1 );
		$out[] = '<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|accent","style":"solid","width":"3px"}},"spacing":{"padding":{"top":"18px"},"blockGap":"6px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--accent);border-top-style:solid;border-top-width:3px;padding-top:18px">'
			. pumppress_sites_join(
				array(
					pumppress_sites_molar_p( pumppress_sites_text( $label ), array( 'color' => 'accent', 'family' => 'display', 'fs' => '15px', 'weight' => '800', 'ls' => '0.1em' ) ),
					pumppress_sites_molar_heading( pumppress_sites_text( $step[0] ), 3, array( 'size' => 'large', 'lh' => '1.25' ) ),
					pumppress_sites_paragraph( pumppress_sites_text( $step[1] ), 'muted', 'small' ),
				)
			)
			. "</div>\n<!-- /wp:group -->";
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 4, '8rem', '50', '20px' );
}

/**
 * The new patient offer card.
 *
 * @return string
 */
function pumppress_sites_molar_offer_card() {
	$tag = '<!-- wp:group {"style":{"border":{"radius":"999px"},"spacing":{"padding":{"top":"6px","bottom":"6px","left":"14px","right":"14px"}}},"backgroundColor":"accent","textColor":"base","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group has-base-color has-accent-background-color has-text-color has-background" style="border-radius:999px;padding-top:6px;padding-right:14px;padding-bottom:6px;padding-left:14px">'
		. pumppress_sites_molar_p( pumppress_sites_text( __( 'New patients', 'pumpmedya-sites' ) ), array( 'fs' => '12px', 'weight' => '700', 'ls' => '0.1em', 'tt' => 'uppercase', 'lh' => '1.5' ) )
		. "</div>\n<!-- /wp:group -->";

	$price = pumppress_sites_molar_p(
		pumppress_sites_text( __( '£45', 'pumpmedya-sites' ) ) . ' <s>' . pumppress_sites_text( __( '£90', 'pumpmedya-sites' ) ) . '</s>',
		array(
			'family' => 'display',
			'fs'     => '56px',
			'weight' => '800',
			'ls'     => '-0.04em',
			'lh'     => '1',
			'class'  => 'molar-offer-price',
		)
	);

	return '<!-- wp:group {"className":"molar-offer","style":{"border":{"radius":"28px"},"spacing":{"padding":{"top":"30px","bottom":"30px","left":"30px","right":"30px"},"blockGap":"10px"}},"backgroundColor":"contrast","textColor":"base","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group molar-offer has-base-color has-contrast-background-color has-text-color has-background" style="border-radius:28px;padding-top:30px;padding-right:30px;padding-bottom:30px;padding-left:30px">'
		. pumppress_sites_join(
			array(
				$tag,
				$price,
				pumppress_sites_molar_heading( pumppress_sites_text( __( 'New patient examination', 'pumpmedya-sites' ) ), 3, array( 'size' => 'large', 'lh' => '1.25' ) ),
				pumppress_sites_paragraph( pumppress_sites_text( __( '40 minutes, digital X-rays, oral cancer screening and a written plan.', 'pumpmedya-sites' ) ), 'on-ink', 'small' ),
				pumppress_sites_molar_buttons( array( pumppress_sites_molar_button( __( 'Claim this appointment', 'pumpmedya-sites' ), pumppress_sites_molar_url( 'contact' ) ) ), '20' ),
			)
		)
		. "</div>\n<!-- /wp:group -->";
}

/**
 * Hero pills: rating, inspection and emergency slots.
 *
 * @return string
 */
function pumppress_sites_molar_hero_badges() {
	$items = array(
		'<strong><mark style="background-color:transparent" class="has-inline-color has-accent-color">4.9</mark></strong> ' . pumppress_sites_text( __( 'from 512 Google reviews', 'pumpmedya-sites' ) ),
		pumppress_sites_text( __( 'CQC rated Outstanding', 'pumpmedya-sites' ) ),
		pumppress_sites_text( __( 'Same-day emergency slots', 'pumpmedya-sites' ) ),
	);

	$out = array();
	foreach ( $items as $item ) {
		$out[] = pumppress_sites_molar_card(
			pumppress_sites_molar_p( $item, array( 'color' => 'muted', 'fs' => '13px', 'weight' => '600', 'lh' => '1.5' ) ),
			array(
				'bg'     => 'base',
				'radius' => '999px',
				'pad'    => '7px',
				'pad_x'  => '15px',
			)
		);
	}

	return '<!-- wp:group {"style":{"spacing":{"blockGap":"8px","margin":{"bottom":"22px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"center"}} -->' . "\n"
		. '<div class="wp-block-group" style="margin-bottom:22px">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * The booking bar under the hero headline, as a card with the default choices.
 *
 * @return string
 */
function pumppress_sites_molar_book_bar() {
	$field = static function ( $label, $value ) {
		return '<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group">'
			. pumppress_sites_molar_p( pumppress_sites_text( $label ), array( 'color' => 'subtle', 'fs' => '12px', 'weight' => '700', 'ls' => '0.1em', 'tt' => 'uppercase' ) ) . "\n\n"
			. pumppress_sites_molar_card(
				pumppress_sites_molar_p( pumppress_sites_text( $value ), array( 'fs' => '16px' ) ),
				array(
					'bg'     => 'surface-soft',
					'radius' => '999px',
					'pad'    => '13px',
				)
			)
			. "</div>\n<!-- /wp:group -->";
	};

	$columns = '<!-- wp:columns {"verticalAlignment":"bottom","style":{"spacing":{"blockGap":{"top":"12px","left":"12px"}}}} -->' . "\n"
		. '<div class="wp-block-columns are-vertically-aligned-bottom">'
		. '<!-- wp:column {"verticalAlignment":"bottom","width":"38%"} -->' . "\n" . '<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:38%">' . $field( __( 'What do you need?', 'pumpmedya-sites' ), __( 'New patient examination, £45', 'pumpmedya-sites' ) ) . "</div>\n<!-- /wp:column -->\n\n"
		. '<!-- wp:column {"verticalAlignment":"bottom","width":"28%"} -->' . "\n" . '<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:28%">' . $field( __( 'When suits you?', 'pumpmedya-sites' ), __( 'This week', 'pumpmedya-sites' ) ) . "</div>\n<!-- /wp:column -->\n\n"
		. '<!-- wp:column {"verticalAlignment":"bottom","width":"34%"} -->' . "\n" . '<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:34%">' . pumppress_sites_molar_buttons( array( pumppress_sites_molar_button( __( 'Check availability', 'pumpmedya-sites' ), pumppress_sites_molar_url( 'contact' ), 'mint', 'lg' ) ), '' ) . "</div>\n<!-- /wp:column -->"
		. "</div>\n<!-- /wp:columns -->";

	// A plain top rule instead of a full border: rebuilt by hand so the markup stays what the editor saves.
	$note = '<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"12px"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;padding-top:12px">'
		. pumppress_sites_molar_p( pumppress_sites_text( __( 'Next new patient examination slots this week: Tue 9:20, Wed 17:40, Sat 10:00.', 'pumpmedya-sites' ) ), array( 'color' => 'muted', 'fs' => '14px' ) )
		. "</div>\n<!-- /wp:group -->";

	$card = pumppress_sites_molar_card(
		$columns . "\n\n" . $note,
		array(
			'bg'     => 'base',
			'radius' => '28px',
			'pad'    => '18px',
			'gap'    => '14px',
			'class'  => 'molar-bookbar',
			'shadow' => '0 22px 60px #1014181a',
		)
	);

	return '<!-- wp:group {"style":{"spacing":{"margin":{"top":"32px"}}},"layout":{"type":"constrained","contentSize":"860px"}} -->' . "\n"
		. '<div class="wp-block-group" style="margin-top:32px">' . $card . "</div>\n<!-- /wp:group -->";
}

/**
 * Hero picture strip.
 *
 * @return string
 */
function pumppress_sites_molar_hero_strip() {
	$images = pumppress_sites_join(
		array(
			pumppress_sites_molar_image( 'reception.svg', __( 'Reception at the practice', 'pumpmedya-sites' ), '4/3', '28px' ),
			pumppress_sites_molar_image( 'hero-clinician.svg', __( 'A dentist in the surgery', 'pumpmedya-sites' ), '10/11', '28px' ),
			pumppress_sites_molar_image( 'hero-smile.svg', __( 'A bright smile', 'pumpmedya-sites' ), '4/3', '28px' ),
		)
	);

	return '<!-- wp:group {"className":"molar-strip","style":{"spacing":{"margin":{"top":"46px"}}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"10rem"}} -->' . "\n"
		. '<div class="wp-block-group molar-strip" style="margin-top:46px">' . $images . "</div>\n<!-- /wp:group -->";
}

/**
 * Home hero: centred headline, booking bar and picture strip on a mint wash.
 *
 * @return string
 */
function pumppress_sites_molar_hero() {
	$inner = pumppress_sites_join(
		array(
			pumppress_sites_molar_hero_badges(),
			pumppress_sites_molar_heading(
				/* translators: %s: the emphasised word of the heading. */
				pumppress_sites_molar_title( __( 'A dentist that tells you the price %s you sit down.', 'pumpmedya-sites' ), __( 'before', 'pumpmedya-sites' ) ),
				1,
				array(
					'size'  => 'xxx-large',
					'align' => 'center',
				)
			),
			pumppress_sites_molar_p( pumppress_sites_text( __( 'Brightside is a private practice on Otley Road. Every treatment has a published price, every plan is written down before anything starts, and the first examination costs £45.', 'pumpmedya-sites' ) ), array( 'color' => 'muted', 'size' => 'lead', 'align' => 'center' ) ),
			pumppress_sites_molar_book_bar(),
			pumppress_sites_molar_hero_strip(),
		)
	);

	$gradient = 'linear-gradient(180deg,#e6f6f3 0%,#f4fbfa 62%,#ffffff 100%)';

	return '<!-- wp:group {"align":"full","className":"molar-hero","style":{"color":{"gradient":"' . $gradient . '"},"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"clamp(3rem, 1.5rem + 3.5vw, 5.75rem)","bottom":"8px"}}},"layout":{"type":"constrained"}} -->' . "\n"
		. '<div class="wp-block-group alignfull molar-hero has-background" style="background:' . $gradient . ';margin-top:0;margin-bottom:0;padding-top:clamp(3rem, 1.5rem + 3.5vw, 5.75rem);padding-bottom:8px">'
		. "<!-- wp:group {\"align\":\"wide\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group alignwide\">" . $inner . "</div>\n<!-- /wp:group -->"
		. "</div>\n<!-- /wp:group -->";
}

/**
 * Monthly figure of a treatment over 12 months at 0% (the default of the finance switch).
 *
 * @param int $price Price in pounds.
 * @return string
 */
function pumppress_sites_molar_monthly( $price ) {
	/* translators: %s: monthly amount, for example £204.17. */
	return sprintf( __( '%s a month', 'pumpmedya-sites' ), '£' . number_format( $price / 12, 2, '.', '' ) );
}

/**
 * Terms line above the treatment list.
 *
 * @return string
 */
function pumppress_sites_molar_terms_note() {
	return pumppress_sites_molar_p(
		pumppress_sites_text( __( '0% APR, treatments over £500. Subject to status. Settle early at any point with no fee.', 'pumpmedya-sites' ) ),
		array(
			'color' => 'subtle',
			'fs'    => '13px',
		)
	);
}

/**
 * Treatment rows: picture, text, price and a booking button.
 *
 * @return string
 */
function pumppress_sites_molar_treatment_rows() {
	$out = array();
	foreach ( pumppress_sites_molar_treatments() as $t ) {
		$price = 0 === $t['price'] ? __( 'Free', 'pumpmedya-sites' ) : sprintf( /* translators: %s: price, for example £2,450. */ __( 'from %s', 'pumpmedya-sites' ), '£' . number_format( $t['price'] ) );

		$copy = pumppress_sites_join(
			array(
				pumppress_sites_molar_p( pumppress_sites_text( $t['group'] . ' · ' . $t['time'] ), array( 'color' => 'accent', 'fs' => '12px', 'weight' => '700', 'ls' => '0.1em', 'tt' => 'uppercase' ) ),
				pumppress_sites_molar_heading( pumppress_sites_text( $t['title'] ), 3, array( 'size' => 'large', 'lh' => '1.25' ) ),
				pumppress_sites_paragraph( pumppress_sites_text( $t['blurb'] ), 'muted', 'small' ),
			)
		);

		$meta = array(
			pumppress_sites_molar_p( pumppress_sites_text( $price ), array( 'family' => 'display', 'fs' => '24px', 'weight' => '800', 'ls' => '-0.03em', 'lh' => '1.2', 'align' => 'right' ) ),
		);
		if ( $t['note'] ) {
			$meta[] = pumppress_sites_molar_p( pumppress_sites_text( $t['note'] ), array( 'color' => 'subtle', 'fs' => '13px', 'align' => 'right' ) );
		}
		if ( $t['price'] >= 500 ) {
			$meta[] = pumppress_sites_molar_p( pumppress_sites_text( pumppress_sites_molar_monthly( $t['price'] ) ), array( 'color' => 'accent', 'fs' => '14px', 'weight' => '700', 'align' => 'right' ) );
		} else {
			$meta[] = pumppress_sites_molar_p( pumppress_sites_text( __( 'Finance from £500', 'pumpmedya-sites' ) ), array( 'color' => 'subtle', 'fs' => '14px', 'weight' => '500', 'align' => 'right' ) );
		}
		$meta[] = pumppress_sites_molar_buttons( array( pumppress_sites_molar_button( __( 'Book', 'pumpmedya-sites' ), pumppress_sites_molar_url( 'contact' ), 'line', 'sm' ) ), '30', 'right' );

		$right = '<!-- wp:group {"style":{"spacing":{"blockGap":"4px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group">' . pumppress_sites_join( $meta ) . "</div>\n<!-- /wp:group -->";

		$out[] = pumppress_sites_molar_card(
			pumppress_sites_molar_row_columns(
				array(
					array( '160px', pumppress_sites_molar_image( $t['img'], $t['title'], '4/3', '12px' ) ),
					array( '', pumppress_sites_molar_stack( $copy ) ),
					array( '210px', $right ),
				),
				'50'
			),
			array(
				'bg'     => 'base',
				'pad'    => '16px',
				'class'  => 'molar-row',
				'anchor' => $t['slug'],
			)
		);
	}

	return '<!-- wp:group {"style":{"spacing":{"blockGap":"12px","margin":{"top":"20px"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group" style="margin-top:20px">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * The treatment list with its terms line.
 *
 * @return string
 */
function pumppress_sites_molar_finder() {
	return '<!-- wp:group {"style":{"spacing":{"margin":{"top":"32px"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group" style="margin-top:32px">' . pumppress_sites_molar_terms_note() . "\n\n" . pumppress_sites_molar_treatment_rows() . "</div>\n<!-- /wp:group -->";
}

/**
 * One smile case: before and after pictures, the story and the figures.
 *
 * @param int $index Case index.
 * @return string
 */
function pumppress_sites_molar_smile_case( $index = 0 ) {
	$smiles = pumppress_sites_molar_smiles();
	$case   = $smiles[ $index ];

	$pictures = pumppress_sites_grid(
		pumppress_sites_join(
			array(
				pumppress_sites_molar_shot( $case['before'], sprintf( /* translators: %s: case title. */ __( 'Before: %s', 'pumpmedya-sites' ), $case['title'] ), __( 'Before', 'pumpmedya-sites' ), '3/2', '18px' ),
				pumppress_sites_molar_shot( $case['after'], sprintf( /* translators: %s: case title. */ __( 'After: %s', 'pumpmedya-sites' ), $case['title'] ), __( 'After', 'pumpmedya-sites' ), '3/2', '18px' ),
			)
		),
		2,
		'12rem',
		'',
		'12px'
	);

	$facts = array();
	foreach (
		array(
			array( __( 'Treatment', 'pumpmedya-sites' ), $case['treatment'] ),
			array( __( 'Time in treatment', 'pumpmedya-sites' ), $case['duration'] ),
			array( __( 'Paid', 'pumpmedya-sites' ), $case['cost'] ),
		) as $fact
	) {
		$facts[] = '<!-- wp:group {"style":{"border":{"bottom":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"padding":{"bottom":"10px"},"blockGap":"16px"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->' . "\n"
			. '<div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-style:solid;border-bottom-width:1px;padding-bottom:10px">'
			. pumppress_sites_molar_p( pumppress_sites_text( $fact[0] ), array( 'color' => 'subtle', 'size' => 'small' ) ) . "\n\n"
			. pumppress_sites_molar_p( pumppress_sites_text( $fact[1] ), array( 'size' => 'small', 'weight' => '700', 'align' => 'right' ) )
			. "</div>\n<!-- /wp:group -->";
	}

	$copy = pumppress_sites_join(
		array(
			pumppress_sites_molar_heading( pumppress_sites_text( $case['title'] ), 3, array( 'size' => 'large', 'lh' => '1.25' ) ),
			pumppress_sites_paragraph( pumppress_sites_text( $case['note'] ), 'muted', '' ),
			'<!-- wp:group {"style":{"spacing":{"blockGap":"10px","margin":{"top":"18px"}}},"layout":{"type":"default"}} -->' . "\n"
				. '<div class="wp-block-group" style="margin-top:18px">' . implode( "\n\n", $facts ) . "</div>\n<!-- /wp:group -->",
		)
	);

	return '<!-- wp:group {"style":{"spacing":{"margin":{"top":"36px"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group" style="margin-top:36px">'
		. pumppress_sites_columns( $pictures, $copy, '56%', 'center' )
		. "</div>\n<!-- /wp:group -->";
}

/**
 * Rows of every smile case: picture, story and the amount paid.
 *
 * @return string
 */
function pumppress_sites_molar_case_rows() {
	$out = array();
	foreach ( pumppress_sites_molar_smiles() as $case ) {
		$copy = pumppress_sites_join(
			array(
				pumppress_sites_molar_p( pumppress_sites_text( $case['treatment'] . ' · ' . $case['duration'] ), array( 'color' => 'accent', 'fs' => '12px', 'weight' => '700', 'ls' => '0.1em', 'tt' => 'uppercase' ) ),
				pumppress_sites_molar_heading( pumppress_sites_text( $case['title'] ), 3, array( 'size' => 'large', 'lh' => '1.25' ) ),
				pumppress_sites_paragraph( pumppress_sites_text( $case['note'] ), 'muted', 'small' ),
			)
		);

		$right = '<!-- wp:group {"style":{"spacing":{"blockGap":"4px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group">'
			. pumppress_sites_join(
				array(
					pumppress_sites_molar_p( pumppress_sites_text( $case['cost'] ), array( 'family' => 'display', 'fs' => '24px', 'weight' => '800', 'ls' => '-0.03em', 'lh' => '1.2', 'align' => 'right' ) ),
					pumppress_sites_molar_p( pumppress_sites_text( __( 'paid in total', 'pumpmedya-sites' ) ), array( 'color' => 'subtle', 'fs' => '13px', 'align' => 'right' ) ),
					pumppress_sites_molar_buttons( array( pumppress_sites_molar_button( __( 'Ask about this', 'pumpmedya-sites' ), pumppress_sites_molar_url( 'contact' ), 'line', 'sm' ) ), '30', 'right' ),
				)
			)
			. "</div>\n<!-- /wp:group -->";

		$out[] = pumppress_sites_molar_card(
			pumppress_sites_molar_row_columns(
				array(
					array( '160px', pumppress_sites_molar_image( $case['after'], $case['title'], '4/3', '12px' ) ),
					array( '', pumppress_sites_molar_stack( $copy ) ),
					array( '210px', $right ),
				),
				'50'
			),
			array(
				'bg'    => 'base',
				'pad'   => '16px',
				'class' => 'molar-row',
			)
		);
	}

	return '<!-- wp:group {"style":{"spacing":{"blockGap":"12px","margin":{"top":"20px"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group" style="margin-top:20px">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * One clinician card.
 *
 * @param array $person Team entry.
 * @return string
 */
function pumppress_sites_molar_person( array $person ) {
	$text = '<!-- wp:group {"style":{"spacing":{"blockGap":"2px"}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group">'
		. pumppress_sites_join(
			array(
				pumppress_sites_molar_heading( pumppress_sites_text( $person[0] ), 3, array( 'size' => 'large', 'lh' => '1.25' ) ),
				pumppress_sites_molar_p( pumppress_sites_text( $person[1] ), array( 'color' => 'accent', 'size' => 'small', 'weight' => '600' ) ),
				pumppress_sites_molar_p( pumppress_sites_text( $person[2] ), array( 'color' => 'subtle', 'fs' => '12px', 'ls' => '0.08em', 'tt' => 'uppercase' ) ),
				pumppress_sites_molar_p( pumppress_sites_text( $person[3] ), array( 'color' => 'muted', 'fs' => '14px' ) ),
			)
		)
		. "</div>\n<!-- /wp:group -->";

	return pumppress_sites_molar_card(
		'<!-- wp:group {"style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->' . "\n"
			. '<div class="wp-block-group">' . pumppress_sites_molar_avatar( $person[4], $person[0] ) . "\n\n" . $text . "</div>\n<!-- /wp:group -->",
		array(
			'bg'    => 'base',
			'pad'   => '18px',
			'class' => 'molar-person',
		)
	);
}

/**
 * Clinician cards.
 *
 * @param int $count Number of clinicians from the top.
 * @return string
 */
function pumppress_sites_molar_team_grid( $count = 6 ) {
	$out = array();
	foreach ( array_slice( pumppress_sites_molar_team(), 0, $count ) as $person ) {
		$out[] = pumppress_sites_molar_person( $person );
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '17rem', '50', '16px' );
}

/**
 * Review cards.
 *
 * @return string
 */
function pumppress_sites_molar_review_cards() {
	$out = array();
	foreach ( pumppress_sites_molar_reviews() as $review ) {
		$out[] = pumppress_sites_molar_card(
			pumppress_sites_join(
				array(
					pumppress_sites_molar_p( pumppress_sites_text( '★★★★★' ), array( 'color' => 'accent', 'fs' => '16px', 'ls' => '3px' ) ),
					pumppress_sites_molar_p( pumppress_sites_text( $review[2] ), array( 'size' => 'medium' ) ),
					pumppress_sites_molar_p( pumppress_sites_text( $review[0] . ', ' . $review[1] ), array( 'color' => 'subtle', 'fs' => '13px' ) ),
				)
			),
			array(
				'bg'     => 'surface-soft',
				'border' => 'surface-soft',
				'pad'    => '26px',
				'gap'    => '12px',
				'width'  => '0px',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 2, '20rem', '50', '16px' );
}

/**
 * Membership plans.
 *
 * @return string
 */
function pumppress_sites_molar_plan_cards() {
	$out = array();
	foreach ( pumppress_sites_molar_plans() as $index => $plan ) {
		$featured = 1 === $index;
		$price    = '<!-- wp:group {"style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"bottom"}} -->' . "\n"
			. '<div class="wp-block-group">'
			. pumppress_sites_molar_p( pumppress_sites_text( $plan[1] ), array( 'family' => 'display', 'fs' => '38px', 'weight' => '800', 'ls' => '-0.04em', 'lh' => '1.1' ) ) . "\n\n"
			. pumppress_sites_molar_p( pumppress_sites_text( $plan[2] ), array( 'color' => 'subtle', 'size' => 'small', 'weight' => '500' ) )
			. "</div>\n<!-- /wp:group -->";

		/* translators: %s: plan name. */
		$join = sprintf( __( 'Join %s', 'pumpmedya-sites' ), $plan[0] );

		$out[] = pumppress_sites_molar_card(
			pumppress_sites_join(
				array(
					pumppress_sites_molar_heading( pumppress_sites_text( $plan[0] ), 3, array( 'size' => 'large', 'lh' => '1.25' ) ),
					$price,
					pumppress_sites_molar_ticks( $plan[3] ),
					pumppress_sites_molar_buttons( array( pumppress_sites_molar_button( $join, pumppress_sites_molar_url( 'contact' ), $featured ? 'mint' : 'line' ) ), '30' ),
				)
			),
			array(
				'bg'     => 'base',
				'border' => $featured ? 'accent' : 'line',
				'radius' => '28px',
				'pad'    => '26px',
				'gap'    => '10px',
				'shadow' => $featured ? '0 18px 40px #0e9f8a1f' : '',
				'class'  => 'molar-plan',
			)
		);
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '16rem', '50', '16px' );
}

/**
 * List with a tick in front of every item.
 *
 * @param string[] $items Items.
 * @param string   $color Palette slug for the text or ''.
 * @param string   $size  Font size slug or ''.
 * @return string
 */
function pumppress_sites_molar_ticks( array $items, $color = 'muted', $size = 'small' ) {
	$attrs = array( '"className":"molar-ticks"' );
	$class = array( 'wp-block-list', 'molar-ticks' );
	if ( $color ) {
		$attrs[] = '"textColor":"' . $color . '"';
		$class[] = 'has-' . $color . '-color has-text-color';
	}
	if ( $size ) {
		$attrs[] = '"fontSize":"' . $size . '"';
		$class[] = 'has-' . $size . '-font-size';
	}

	$li = array();
	foreach ( $items as $item ) {
		$li[] = "<!-- wp:list-item -->\n<li>" . pumppress_sites_text( $item ) . "</li>\n<!-- /wp:list-item -->";
	}

	return '<!-- wp:list {' . implode( ',', $attrs ) . "} -->\n<ul class=\"" . implode( ' ', $class ) . '">' . implode( "\n\n", $li ) . "</ul>\n<!-- /wp:list -->";
}

/**
 * Gallery of the practice: pictures with the caption on the picture.
 *
 * @return string
 */
function pumppress_sites_molar_gallery_grid() {
	$out = array();
	foreach ( pumppress_sites_molar_gallery() as $shot ) {
		$out[] = pumppress_sites_molar_shot( $shot[1], $shot[0], $shot[0], '4/3', '18px' );
	}

	return pumppress_sites_grid( implode( "\n\n", $out ), 3, '16rem', '50', '14px' );
}

/**
 * Questions as details blocks.
 *
 * @return string
 */
function pumppress_sites_molar_faq_list() {
	$out = array();
	foreach ( pumppress_sites_molar_faqs() as $faq ) {
		$out[] = "<!-- wp:details {\"className\":\"molar-faq\"} -->\n<details class=\"wp-block-details molar-faq\"><summary>" . pumppress_sites_text( $faq[0] ) . '</summary>'
			. pumppress_sites_paragraph( pumppress_sites_text( $faq[1] ), 'muted', '' )
			. "</details>\n<!-- /wp:details -->";
	}

	return '<!-- wp:group {"className":"molar-faqs","style":{"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"1px"}},"spacing":{"blockGap":"0","margin":{"top":"28px"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group molar-faqs" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;margin-top:28px">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * Contact details with a mint rule on the left.
 *
 * @return string
 */
function pumppress_sites_molar_contact_list() {
	$items = array(
		array( __( 'Appointments', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_molar_phone_href() ) . '">' . pumppress_sites_text( pumppress_sites_molar_phone() ) . '</a>' ),
		array( __( 'Emergencies, before 10:00', 'pumpmedya-sites' ), '<a href="' . esc_url( pumppress_sites_molar_emergency_href() ) . '">' . pumppress_sites_text( pumppress_sites_molar_emergency() ) . '</a>' ),
		array( __( 'Email', 'pumpmedya-sites' ), '<a href="mailto:' . esc_attr( pumppress_sites_molar_email() ) . '">' . pumppress_sites_text( pumppress_sites_molar_email() ) . '</a>' ),
		array( __( 'Address', 'pumpmedya-sites' ), pumppress_sites_text( pumppress_sites_molar_address() ) ),
		array( __( 'Parking', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Two patient bays behind the clinic, plus free on-street parking on Cardigan Road after 10:00.', 'pumpmedya-sites' ) ) ),
		array( __( 'Access', 'pumpmedya-sites' ), pumppress_sites_text( __( 'Ground floor is step-free with an accessible toilet. A lift reaches the first floor surgeries.', 'pumpmedya-sites' ) ) ),
	);

	$out = array();
	foreach ( $items as $item ) {
		$out[] = '<!-- wp:group {"className":"molar-detail","style":{"border":{"left":{"color":"var:preset|color|accent","style":"solid","width":"3px"}},"spacing":{"padding":{"left":"16px"},"blockGap":"2px"}},"layout":{"type":"default"}} -->' . "\n"
			. '<div class="wp-block-group molar-detail" style="border-left-color:var(--wp--preset--color--accent);border-left-style:solid;border-left-width:3px;padding-left:16px">'
			. pumppress_sites_molar_p( pumppress_sites_text( $item[0] ), array( 'color' => 'subtle', 'fs' => '12px', 'weight' => '700', 'ls' => '0.1em', 'tt' => 'uppercase' ) ) . "\n\n"
			. pumppress_sites_paragraph( $item[1], '', '' )
			. "</div>\n<!-- /wp:group -->";
	}

	return '<!-- wp:group {"style":{"spacing":{"blockGap":"16px","margin":{"top":"26px"}}},"layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group" style="margin-top:26px">' . implode( "\n\n", $out ) . "</div>\n<!-- /wp:group -->";
}

/**
 * Map placeholder.
 *
 * @return string
 */
function pumppress_sites_molar_map() {
	/* translators: %s: street address. */
	$text = sprintf( __( 'Map of %s', 'pumpmedya-sites' ), pumppress_sites_molar_address() );

	return '<!-- wp:group {"style":{"spacing":{"margin":{"top":"22px"}},"dimensions":{"minHeight":"260px"},"border":{"width":"1px","style":"dashed","color":"var:preset|color|line","radius":"28px"}},"backgroundColor":"surface","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->' . "\n"
		. '<div class="wp-block-group has-border-color has-surface-background-color has-background" style="border-color:var(--wp--preset--color--line);border-style:dashed;border-width:1px;border-radius:28px;min-height:260px;margin-top:22px">'
		. pumppress_sites_molar_p( pumppress_sites_text( $text ), array( 'color' => 'subtle', 'fs' => '14px', 'ls' => '0.06em', 'tt' => 'uppercase', 'align' => 'center' ) )
		. "</div>\n<!-- /wp:group -->";
}

/**
 * Appointment request card: what to book, then call or email.
 *
 * @return string
 */
function pumppress_sites_molar_request_card() {
	/* translators: %s: phone number. */
	$call = sprintf( __( 'Call %s', 'pumpmedya-sites' ), pumppress_sites_molar_phone() );

	return pumppress_sites_molar_card(
		pumppress_sites_join(
			array(
				pumppress_sites_molar_heading( pumppress_sites_text( __( 'What would you like to book?', 'pumpmedya-sites' ) ), 3, array( 'size' => 'large', 'lh' => '1.25' ) ),
				pumppress_sites_molar_ticks(
					array(
						__( 'New patient examination, £45', 'pumpmedya-sites' ),
						__( 'Hygiene appointment', 'pumpmedya-sites' ),
						__( 'Invisalign consultation, free', 'pumpmedya-sites' ),
						__( 'Implant consultation, free', 'pumpmedya-sites' ),
						__( 'Whitening or bonding', 'pumpmedya-sites' ),
						__( 'Emergency: pain, swelling or a break', 'pumpmedya-sites' ),
						__( 'Referral from another practice', 'pumpmedya-sites' ),
					),
					'muted',
					'small'
				),
				pumppress_sites_molar_p( pumppress_sites_text( __( 'Days and times that suit you', 'pumpmedya-sites' ) ), array( 'color' => 'contrast', 'fs' => '13px', 'weight' => '700', 'ls' => '0.08em', 'tt' => 'uppercase' ) ),
				pumppress_sites_molar_p( pumppress_sites_text( __( 'e.g. after 17:00, or Saturday morning', 'pumpmedya-sites' ) ), array( 'color' => 'muted', 'size' => 'small' ) ),
				pumppress_sites_molar_p( pumppress_sites_text( __( 'I am nervous about the dentist, please put a note on my file', 'pumpmedya-sites' ) ), array( 'color' => 'muted', 'size' => 'small' ) ),
				pumppress_sites_molar_buttons(
					array(
						pumppress_sites_molar_button( __( 'Request an appointment', 'pumpmedya-sites' ), 'mailto:' . pumppress_sites_molar_email(), 'mint', 'lg' ),
						pumppress_sites_molar_button( $call, pumppress_sites_molar_phone_href(), 'line', 'lg' ),
					),
					'30'
				),
				pumppress_sites_molar_p(
					pumppress_sites_text( sprintf( /* translators: %s: emergency phone number. */ __( 'Reception replies within one working day. In pain today? Call %s before 10:00.', 'pumpmedya-sites' ), pumppress_sites_molar_emergency() ) ),
					array( 'color' => 'muted', 'fs' => '14px' )
				),
			)
		),
		array(
			'bg'     => 'surface-soft',
			'radius' => '28px',
			'pad'    => '26px',
			'gap'    => '14px',
		)
	);
}
