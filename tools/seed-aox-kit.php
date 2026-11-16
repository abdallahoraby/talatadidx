<?php
/**
 * Seeds the "3DDX AOX Kit" page (Batch 4, Figma 9123:50435). Run with:
 *   docker cp tools/seed-lib.php threeddx_app:/tmp/ && docker cp tools/seed-aox-kit.php threeddx_app:/tmp/
 *   docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/seed-aox-kit.php
 * Idempotent: media are reused by source path, the page by slug.
 */

require_once __DIR__ . '/seed-lib.php';

$f           = 'batch4/aox-kit/';
$icons       = 'batch4/icons/';
$band        = fn( $top, $bottom ) => array( 'band_top' => $top, 'band_bottom' => $bottom );
$check_items = fn( $items ) => array_map( fn( $t ) => array( 'text' => $t ), $items );

$tabs = array(
	array( 'Horizontal Implant Scanbodies', '', 'Designed for full-arch applications, the horizontal scanbodies attach to multi-unit abutments to capture implant positions and orientations across the arch. Their distinct geometry provides reference information across the arch, helping reduce reliance on scan stitching for implant-position acquisition.', 'tab-scanbodies.jpg' ),
	array( 'Scan Caps', '', 'After capturing implant positions, replace the horizontal scanbodies with the scan caps to capture gingival and soft-tissue information. These scans provide the tissue data needed to design the fitting surface of the restoration.', 'tab-scan-caps.jpg' ),
	array( 'Fiducial Markers', '', 'Fiducial Markers establish scan-registration references for immediate full-arch provisionalization workflows. By providing reference points across preoperative and postoperative scans, they support the registration process needed to relate the captured datasets with the waxup design.', 'tab-fiducial-markers.jpg' ),
	array( 'Spacers', '', 'Spacers link horizontal scanbodies when they are positioned far apart, particularly in cases involving wide edentulous spans such as All-on-4 scenarios. They help connect the scanning components within the intended setup to eliminate stitching errors.', 'tab-spacers.jpg' ),
	array( 'Built-in Screws, Screwdriver & Additional Screws', '', 'The scanbodies and scan caps includes built-in screws intended to be compatible with almost all major implant systems multi-unit abutments, along with additional screws compatible with Straumann and Implant Vision systems. A dedicated screwdriver is included and made compatible with all the kit screws.', 'tab-screws.jpg' ),
	array( 'AOX Edit Software', '', 'AOX Edit helps verify the captured scan data by checking that the required information is complete and appropriately matched before proceeding with the restorative workflow. This verification step helps identify missing or mismatched scan information before sending the digital scans for restorative design.', 'tab-aox-edit.jpg' ),
);

$rows = array(
	array(
		'acf_fc_layout'    => 'workflow_solution-hero',
		'design'           => 'batch3',
		'breadcrumbs'      => array(
			array( 'label' => 'Home', 'url' => home_url( '/' ) ),
			array( 'label' => 'Products', 'url' => home_url( '/equipment-solutions/' ) ),
			array( 'label' => '3DDX AOX Kit', 'url' => '' ),
		),
		'heading_line_1'   => 'Verified Full-Arch Implant',
		'heading_line_2'   => 'Capture. <span class="text-primary-500">Connected Workflow</span>',
		'paragraphs'       => array(
			array( 'text' => 'The 3DDX AOX Kit combines horizontal implant scanbodies technology, Fiducial Markers, and AOX Edit Software to support accurate digital data acquisition for full-arch and All-on-X implant restorations.' ),
			array( 'text' => 'Designed around the demands of full-arch implant rehabilitation, the system brings implant-position capture, registration system, and data verification into a coordinated workflow, helping clinicians move from surgical placement to provisionalization and final restoration conversion with great accuracy and flexibility.' ),
		),
		'lead_large'       => 0,
		'lead_box'         => 0,
		'full_bleed'       => 1,
		'photo_crop'       => 'cover',
		'glossy_header'    => 0,
		'button'           => array( 'link' => seed_link( 'Shop the AOX Kit', '#' ), 'style' => 'primary', 'icon' => 'none' ),
		'secondary_button' => array( 'link' => seed_link( 'Request Product Information', '#' ), 'style' => 'outline', 'icon' => 'none' ),
		'background_image' => seed_media( $f . 'hero.jpg', 'The complete AOX Kit: horizontal scanbodies, Fiducial Markers, scan caps, spacers and software' ),
		'corner_rounding'  => 'bottom',
	),
	array(
		'acf_fc_layout' => 'cards_component-explorer',
		'heading'       => '3DDX AOX Kit Components & Digital Capture System',
		'intro'         => 'The 3DDX AOX Kit combines dedicated scanning components, registration references, and verification software to support the data-acquisition demands of full-arch implant restorations. Together, these components help capture implant positions, gingival information, and the reference data needed to move toward restorative design and fabrication.',
		'tabs'          => array_map(
			fn( $t ) => array( 'label' => $t[0], 'title' => $t[1], 'text' => $t[2], 'image' => seed_media( $f . $t[3], $t[0] ) ),
			$tabs
		),
	) + $band( 64, 0 ),
	array(
		'acf_fc_layout' => 'cards_media-band',
		'image'         => seed_media( $f . 'scanner.jpg', 'The AOX Kit used alongside an intraoral scanner' ),
		'heading'       => 'Designed to Work With Your Intraoral Scanner',
		'text'          => "The 3DDX AOX Kit is designed to be compatible with any intraoral scanner in the market.\n\nUpgrade the accuracy of your full-arch implant restorative workflow without adding another scanning platform to your practice.",
	) + $band( 96, 96 ),
	array(
		'acf_fc_layout'    => 'workflow_route-steps',
		'design'           => 'batch3',
		'card_style'       => 'compact',
		'background'       => 'mist',
		'row_height'       => 451,
		'route_gap'        => 'loose',
		'header_split'     => 1,
		'heading'          => "3DDX AOX Kit <br>Workflow",
		'description'      => 'The exact sequence depends on whether you are capturing records for immediate provisionalization or completing a final-conversion case. Both workflows use digital capture and verification, but the registration strategy differs.',
		'subtitle'         => 'Workflow 1: Immediate Full-Arch Provisionalization',
		'steps'            => array(
			array(
				'phase'       => 'Preoperative Records',
				'title'       => 'Prepare the Case Before Surgery',
				'description' => "Submit the upper, lower, and bite records to 3DDX at least two business days before freehand surgeries or at least two business weeks before guided surgery.\n\nThis allows us to agree on the restoration design and workflow ahead of the surgical appointment.",
			),
			array(
				'phase'       => "Fiducial Markers &\nPreoperative Scans",
				'title'       => 'Place the Fiducial Markers and Capture Preoperative Scans',
				'description' => 'On the day of surgery, place the Fiducial Markers and acquire the required preoperative scans (arch of interest, opposing, and bite). Keep the Fiducial Markers stable throughout the surgical procedure so they can provide an accurate reference for scan registration.',
			),
			array(
				'phase'       => 'Horizontal Scanbody Scan',
				'title'       => 'Capture Implant Positions',
				'description' => 'After implant placement and multi-unit abutment placement, attach the horizontal scanbodies and scan the arch to capture the implant positions.',
			),
			array(
				'phase'       => 'Scan Cap Scan',
				'title'       => 'Capture Gingival Information',
				'description' => 'Replace the horizontal scanbodies with the scan caps to capture the gingival and soft-tissue information required for the restoration.',
			),
			array(
				'phase'        => '',
				'title'        => 'Verify the Data in AOX Edit Software',
				'description'  => 'Use AOX Edit to verify the captured scans and check that the required information is present before proceeding with the restorative design.',
				'finale'       => 1,
				'finale_label' => 'Workflow Summary:',
				'finale_tags'  => $check_items( array( 'Preoperative Records', 'Fiducial Markers & Preoperative Scans', 'Surgery', 'Horizontal Scanbody Scan', 'Scan Cap Scan', 'AOX Edit Verification' ) ),
			),
		),
		'button'           => seed_link( 'Explore All-on-X Solutions', home_url( '/all-on-x/' ) ),
		'secondary_button' => seed_link( 'Explore Photogrammetry GFMP/FMP', home_url( '/photogrammetry/' ) ),
	) + $band( 64, 64 ),
	array(
		'acf_fc_layout' => 'cards_split-lead',
		'variant'       => 'aside',
		'badge'         => 'Workflow 2',
		'heading'       => 'Final-Conversion Cases',
		'lead'          => '',
		'body'          => "For final-conversion workflows, the existing provisional restoration can serve as the reference for scan registration. Fiducial Markers are therefore not required for this workflow when the provisional provides the necessary registration reference.\n\nThe workflow focuses on capturing the relevant implant positions, gingival information, bite, and opposing arch, then verifying the resulting data in AOX Edit before proceeding with the definitive restoration.",
		'button'        => seed_link( 'Explore Final Restorations', home_url( '/final-restorations/' ) ),
		'image'         => seed_media( $f . 'final-conversion.jpg', 'A final-conversion full-arch restoration' ),
	) + $band( 96, 96 ),
	array(
		'acf_fc_layout' => 'cards_support-grid',
		'card_style'    => 'options',
		'image'         => seed_media( $f . 'verified-capture.jpg', 'Verified digital scan data on an implant model' ),
		'heading'       => 'From Digital Capture to Restoration',
		'intro'         => "Once the required records have been captured and verified, the next step is moving the case into restorative production.\n\nThe 3DDX AOX Kit supports a connected workflow in which verified digital records can be used for subsequent restorative steps, depending on your preferred production setup.",
		'cards'         => array(
			array( 'icon' => seed_media( $icons . 'printer.svg' ), 'title' => 'In-office production', 'text' => 'Receive manufacturing-ready files for in-office 3D printing or milling.', 'link' => '' ),
			array( 'icon' => seed_media( $icons . 'cube.svg' ), 'title' => '3DDX full production', 'text' => 'Receive professionally fabricated prosthesis, produced and quality-controlled by 3DDX experts.', 'link' => '' ),
		),
	) + $band( 96, 96 ),
	array(
		'acf_fc_layout'         => 'cards_solutions-grid-section-with-icon',
		'badge'                 => '',
		'title'                 => 'Why Work With the 3DDX AOX Kit?',
		'highlight_first'       => 1,
		'two_line_titles'       => 0,
		'hug_text'              => 1,
		'first_row_min_height'  => 294,
		'other_rows_min_height' => 312,
		'cards'                 => array(
			array( 'icon' => seed_media( $icons . 'cube.svg' ), 'title' => 'Designed for All-on-X Workflows', 'link' => '', 'description' => 'Built around the data-acquisition demands of full-arch implant rehabilitation rather than single-implant scanning alone.' ),
			array( 'icon' => seed_media( $icons . 'target-thin.svg' ), 'title' => 'Horizontal Implant Scanbody Design', 'link' => '', 'description' => 'Capture implant positions and orientations across the arch using a scanbody system designed for full-arch applications.' ),
			array( 'icon' => seed_media( $icons . 'search-refraction.svg' ), 'title' => 'Registration for Immediate Workflows', 'link' => '', 'description' => 'Use Fiducial Markers to establish reference points for registering preoperative and postoperative scans during applicable immediate full-arch cases.' ),
			array( 'icon' => seed_media( $icons . 'file-check.svg' ), 'title' => 'Integrated Scan Verification', 'link' => '', 'description' => 'AOX Edit helps check that the required scan information is present before the case moves into the restorative workflow.' ),
			array( 'icon' => seed_media( $icons . 'puzzle-thin.svg' ), 'title' => 'Flexible Scanner Integration', 'link' => '', 'description' => 'Incorporate the kit into compatible intraoral scanning workflows without being restricted to one scanner brand.' ),
			array( 'icon' => seed_media( $icons . 'route.svg' ), 'title' => 'A Connected Path to Restoration', 'link' => '', 'description' => 'Move from digital capture and verification into provisional and definitive restorative workflows, with the option to work with 3DDX for additional restorative support.' ),
		),
	) + $band( 96, 56 ),
	array(
		'acf_fc_layout'    => 'cards_cta-container',
		'layout_style'     => 'default',
		'badge_text'       => '',
		'title'            => 'Capture With Confidence.<br><span class="text-primary-500">Move Forward With Clarity.</span>',
		'wide'             => 1,
		'medium'           => 0,
		'figma_padding'    => 0,
		'min_height'       => 551,
		'subheading'       => '',
		'description'      => "The 3DDX AOX Kit connects horizontal implant scanbodies, scan-registration references, and data verification to support the digital workflow behind full-arch implant restorations.\n\nWhether you're managing immediate provisionalization or a final-conversion case, the goal is the same: capture the information your restorative workflow needs and verify it before moving forward.",
		'text_color'       => 'light',
		'button'           => array( 'link' => seed_link( 'Shop the AOX Kit', '#' ), 'style' => 'primary', 'icon' => 'none' ),
		'secondary_button' => array( 'link' => '', 'style' => 'outline', 'icon' => 'none' ),
		'tertiary_button'  => array( 'link' => '', 'style' => 'outline', 'icon' => 'none' ),
		'bg_image'         => seed_media( $f . 'cta-bg.jpg' ),
		'corner_rounding'  => 'none',
	) + $band( 0, 96 ),
);

seed_page(
	'aox-kit',
	'3DDX AOX Kit',
	$rows,
	'3DDX AOX Kit: Horizontal Scanbodies, Fiducial Markers & AOX Edit | 3DDX',
	'Full-arch implant capture with horizontal implant scanbodies, scan caps, spacers, Fiducial Markers and AOX Edit verification, compatible with any intraoral scanner.'
);
