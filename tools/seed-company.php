<?php
/**
 * Seeds the "Company" page (Batch 4, Figma 9123:52720) at /company/ and points the "About 3DDX" menu item at it.
 * Run with:
 *   docker cp tools/seed-lib.php threeddx_app:/tmp/ && docker cp tools/seed-company.php threeddx_app:/tmp/
 *   docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/seed-company.php
 * Idempotent: media are reused by source path, the page by slug.
 *
 * Partner cards link to the web address Figma shows. The J. Morita, Planmeca, PreXion and Vatech CBCT cards point at
 * www.3ddx.com/... pages as in Figma; those pages are not on this site yet.
 */

require_once __DIR__ . '/seed-lib.php';

$f    = 'batch4/company/';
$l    = $f . 'logos/';
$band = fn( $top, $bottom ) => array( 'band_top' => $top, 'band_bottom' => $bottom );

$partner = fn( $file, $name, $url ) => array( 'logo' => seed_media( $l . $file . '.png', $name . ' logo' ), 'name' => $name, 'url' => $url );
$card    = fn( $file, $name, $text, $url = '', $fit = 'cover' ) => array(
	'type' => 'card',
	'name' => $name,
	'text' => $text,
	'logo' => seed_media( $l . $file . '.png', $name . ' logo' ),
	'fit'  => $fit,
	'link' => $url ? seed_link( $name, $url, '_blank' ) : '',
	'tone' => 'navy',
	'icon' => 'cube',
	'tall' => 0,
);
$intro = fn( $name, $text, $tone, $icon, $tall ) => array( 'type' => 'intro', 'name' => $name, 'text' => $text, 'logo' => '', 'fit' => 'cover', 'link' => '', 'tone' => $tone, 'icon' => $icon, 'tall' => $tall );

$rows = array(
	array(
		'acf_fc_layout'    => 'workflow_solution-hero',
		'design'           => 'batch3',
		'breadcrumbs'      => array(
			array( 'label' => 'Home', 'url' => home_url( '/' ) ),
			array( 'label' => 'Company', 'url' => '' ),
		),
		'heading_line_1'   => 'Market leader in digital guided<br class="hidden xl:block"> surgery. supporting dental<br class="hidden xl:block"> professionals since 2005.',
		'heading_line_2'   => '',
		'paragraphs'       => array(),
		'lead_large'       => 0,
		'lead_box'         => 0,
		'full_bleed'       => 1,
		'photo_crop'       => 'cover',
		'glossy_header'    => 0,
		'button'           => array( 'link' => '', 'style' => 'primary', 'icon' => 'none' ),
		'secondary_button' => array( 'link' => '', 'style' => 'outline', 'icon' => 'none' ),
		'background_image' => seed_media( $f . 'hero.jpg', 'World map' ),
		'corner_rounding'  => 'bottom',
		'padding_top'      => 229,
		'min_height'       => 556,
	),
	array(
		'acf_fc_layout' => 'cards_about-split',
		'badge'         => 'Company',
		'heading'       => 'About 3DDX',
		'text'          => '3D Diagnostix (3DDX) is a full-service, restorative-driven digital dental laboratory that combines clinical expertise, advanced design and precision manufacturing to deliver predictable patient outcomes. From single-tooth restorations to complex full-arch rehabilitations, 3DDX brings prosthetically driven implant planning, guided surgery and restorations together in one connected digital workflow. Using advanced CAD/CAM technology across scanning, design and manufacturing, 3DDX supports the complete restorative pathway, from immediate and provisional restorations to final prosthetics, helping clinicians deliver efficient, high-quality care.',
		'image'         => seed_media( $f . 'about.jpg', 'Full-arch restoration beside a stackable surgical guide' ),
	) + $band( 96, 0 ),
	array(
		'acf_fc_layout' => 'cards_reason-grid',
		'heading'       => 'Why 3DDX?',
		'cards'         => array(
			array( 'icon' => 'award', 'title' => 'Turnkey digital dentistry provider with 20 years of experience' ),
			array( 'icon' => 'users', 'title' => 'Internally trained professional team of dentists and technicians' ),
			array( 'icon' => 'file-check', 'title' => 'Over 300,000 dental cases processed' ),
			array( 'icon' => 'graduation-hat', 'title' => 'Guided Surgery partner of choice for reputable implant courses' ),
			array( 'icon' => 'lightbulb', 'title' => 'Steadily expanding portfolio as a result of constant R&D efforts' ),
			array( 'icon' => 'headphones', 'title' => 'Customer-oriented approach for troubleshooting and support' ),
		),
	) + $band( 96, 0 ),
	array(
		'acf_fc_layout' => 'cards_partner-logos',
		'design'        => 'scroll',
		'heading'       => 'Educational Partners',
		'intro'         => 'We are currently the preferred Guided Surgery and Digital Dentistry partner at the following educational institutions:',
		'partners'      => array(
			$partner( 'pikos', 'Pikos Institute', 'www.pikosinstitute.com' ),
			$partner( 'implant-seminars', 'Implant Seminars', 'www.implantseminars.com' ),
			$partner( 'misch', 'Misch (Misch Resnik Implant Institute)', 'misch.com' ),
			$partner( 'red-rock', 'Red Rock Institute', 'redrockinstitute.com' ),
			$partner( 'stanley', 'Stanley Institute', 'stanleyinstitute.com' ),
			$partner( 'rasner', 'Rasner Institute', 'www.rasnerinstitute.com' ),
			$partner( 'burke', 'Burke Implant Academy', 'www.burkeimplantacademy.com' ),
			$partner( 'chicago', 'Chicago Implant Institute', 'chicagoimplantinstitute.com' ),
			$partner( 'implant-edco', 'Implant Education Company', 'www.implantedco.com' ),
		),
	) + $band( 96, 96 ),
	array(
		'acf_fc_layout' => 'cards_partner-logos',
		'design'        => 'marquee',
		'heading'       => 'Industry Partners',
		'intro'         => 'As digital dentistry experts, we have collaborated and worked with the listed industry partners and peers on various projects.',
		// Alternating: odd entries make the top row, even entries the bottom row.
		'partners'      => array(
			$partner( 'biohorizons', 'BioHorizons', 'www.biohorizons.com' ),
			$partner( 'nobel', 'Nobel Biocare', 'www.nobelbiocare.com' ),
			$partner( 'biomodel', 'BioModel (BMI)', 'www.biomodel.com' ),
			$partner( 'planmeca', 'Planmeca', 'www.planmeca.com' ),
			$partner( 'carestream', 'Carestream / CS Dental', 'www.carestreamdental.com' ),
			$partner( 'straumann', 'Straumann', 'www.straumann.com' ),
			$partner( 'dental-wings', 'Dental Wings', 'dentalwings.com' ),
			$partner( 'vatech', 'Vatech America', 'www.vatechamerica.com' ),
			$partner( 'dentsply-sirona', 'Dentsply Sirona', 'www.dentsplysirona.com' ),
			$partner( 'zimmer-biomet', 'Zimmer Biomet', 'www.zimmerbiomet.com' ),
			$partner( 'kerr', 'Kerr Dental', 'www.kerrdental.com' ),
			$partner( 'sprintray', 'SprintRay', 'sprintray.com' ),
		),
	) + $band( 96, 96 ),
	array(
		'acf_fc_layout' => 'cards_integration-bento',
		'heading'       => 'Integration Partners',
		'intro'         => '3DDX is always building relationships with other industry pioneers to enhance the digital workflow for dental professionals everywhere.',
		'items'         => array(
			$intro( 'CBCT Integrations', '3DDX Guided Surgery services are directly integrated with these cone beam brands. This allows you to upload your scans directly to us and request services in just few clicks:', 'navy', 'cube', 1 ),
			$card( 'morita', 'J. Morita', 'www.3ddx.com/j-morita', 'https://www.3ddx.com/j-morita' ),
			$card( 'planmeca-int', 'Planmeca', 'www.3ddx.com/planmeca', 'https://www.3ddx.com/planmeca' ),
			$card( 'prexion', 'PreXion', 'www.3ddx.com/prexion', 'https://www.3ddx.com/prexion' ),
			$card( 'vatech-america', 'Vatech America', 'www.3ddx.com/vatech', 'https://www.3ddx.com/vatech' ),
			$card( '3shape', '3Shape', 'www.3shape.com', 'https://www.3shape.com' ),
			$card( '3m', '3M', 'digital dental impressions' ),
			$intro( 'IOS Integrations', '3DDX is registered and integrated with the following intraoral scanners. This allows you to upload your scans directly to us in just few clicks.', 'orange', 'link', 0 ),
			$card( 'carestream', 'Carestream / CS Dental', 'www.carestreamdental.com/en-us', 'https://www.carestreamdental.com/en-us' ),
			$card( 'dental-wings', 'Dental Wings', 'dentalwings.com', 'https://dentalwings.com', 'wide' ),
			$card( 'itero', 'iTero', 'itero.com', 'https://itero.com' ),
			$card( 'medit', 'Medit', 'www.medit.com', 'https://www.medit.com' ),
			$card( 'cerec', 'CEREC', '' ),
			$card( 'planmeca-int', 'Planmeca', 'www.planmeca.com', 'https://www.planmeca.com' ),
			$card( 'ezscan', 'Vatech EzScan', 'vatechezscan.com', 'https://vatechezscan.com' ),
			$card( 'shining3d', 'Shining 3D', 'www.shining3d.com', 'https://www.shining3d.com', 'contain' ),
		),
	) + $band( 96, 96 ),
);

$page_id = seed_page(
	'company',
	'Company',
	$rows,
	'About 3DDX: Digital Guided Surgery Since 2005 | 3DDX',
	'3D Diagnostix (3DDX) is a full-service, restorative-driven digital dental laboratory: guided surgery, implant planning and restorations, with educational, industry and integration partners.'
);

// Point the "About 3DDX" menu item at the new page.
foreach ( get_posts( array( 'post_type' => 'nav_menu_item', 'numberposts' => -1, 'post_status' => 'any' ) ) as $item ) {
	if ( 'About 3DDX' === $item->post_title && ( $page = get_page_by_path( 'company' ) ) ) {
		update_post_meta( $item->ID, '_menu_item_type', 'post_type' );
		update_post_meta( $item->ID, '_menu_item_object', 'page' );
		update_post_meta( $item->ID, '_menu_item_object_id', $page->ID );
		update_post_meta( $item->ID, '_menu_item_url', '' );
		WP_CLI::log( 'About 3DDX -> /company/' );
	}
}
