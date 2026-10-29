<?php
/**
 * Seeds the "CBCT Scan Analysis" page (Batch 3, Figma 8202:36015). Run with:
 *   docker cp tools/seed-lib.php threeddx_app:/tmp/ && docker cp tools/seed-cbct.php threeddx_app:/tmp/
 *   docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/seed-cbct.php
 * Idempotent: media are reused by source path, the page by slug.
 */

require_once __DIR__ . '/seed-lib.php';

$f       = 'batch3/cbct/';
$connect = 'https://3ddiagnostix.com/newconnect-ui/auth/sign-in';

$band = fn( $top, $bottom ) => array( 'band_top' => $top, 'band_bottom' => $bottom );
$icon = fn( $name ) => seed_media( 'batch3/cbct/icons/' . $name . '.svg' );

$rows = array(
	array(
		'acf_fc_layout'    => 'workflow_solution-hero',
		'design'           => 'batch3',
		'breadcrumbs'      => array(
			array( 'label' => 'Home', 'url' => home_url( '/' ) ),
			array( 'label' => 'Solutions', 'url' => '' ),
			array( 'label' => 'CBCT Scan Analysis', 'url' => '' ),
		),
		'heading_line_1'   => 'Expert Radiology Insights,',
		'heading_line_2'   => '<span class="text-primary-600">One Clear Report.</span>',
		'paragraphs'       => array(
			array( 'text' => 'Comprehensive CBCT radiology reports interpreted by board-certified oral and maxillofacial radiologists in the USA, providing clear radiologic insight to support diagnosis and treatment planning.' ),
			array( 'text' => 'Submit your CBCT, select the areas you want evaluated, and receive a structured radiology report for one flat fee regardless of which evaluations are selected.' ),
		),
		'lead_large'       => 0,
		'lead_box'         => 0,
		'full_bleed'       => 1,
		'photo_crop'       => 'cover',
		'glossy_header'    => 0,
		'button'           => array( 'link' => seed_link( 'Request a Radiology Report', $connect ), 'style' => 'primary', 'icon' => 'none' ),
		'secondary_button' => array( 'link' => '', 'style' => 'outline', 'icon' => 'none' ),
		'background_image' => seed_media( $f . 'hero.jpg', 'Transparent jaw model showing roots and nerves' ),
		'corner_rounding'  => 'bottom',
	),
	array(
		'acf_fc_layout' => 'cards_icon-list-split',
		'badge'         => 'What Your Radiology Report Can Cover',
		'heading'       => 'Comprehensive Evaluation. One Flat Fee.',
		'description'   => 'Select the evaluations relevant to your case. There is no additional charge based on the number of evaluations selected.',
		'image'         => seed_media( $f . 'report.jpg', 'Transparent jaw model with nerves and roots highlighted' ),
		'items'         => array(
			array( 'icon' => $icon( 'target' ), 'title' => 'Implant Planned', 'text' => 'Radiologic evaluation related to planned implant sites and the surrounding anatomy.' ),
			array( 'icon' => $icon( 'search' ), 'title' => 'Evaluate Existing Implant', 'text' => 'Assessment of existing implants and relevant surrounding structures.' ),
			array( 'icon' => $icon( 'wind-03' ), 'title' => 'Sinus Evaluation', 'text' => 'Evaluation of the maxillary sinuses and relevant findings that may influence treatment planning.' ),
			array( 'icon' => $icon( 'git-commit' ), 'title' => 'TMJ Evaluation', 'text' => 'Radiographic assessment of the temporomandibular joints for any disorders.' ),
			array( 'icon' => $icon( 'shield-tick' ), 'title' => 'Rule Out Pathology', 'text' => 'Review for pathologic radiographic findings that may require further investigation and clinical evaluation.' ),
			array( 'icon' => $icon( 'wind-01' ), 'title' => 'Airway Evaluation', 'text' => 'Assessment of airway anatomy to screen for conditions such as obstructive sleep apnea.' ),
			array( 'icon' => $icon( 'file-check' ), 'title' => 'Basic Report', 'text' => 'A structured radiology report documenting the relevant findings from the submitted CBCT.' ),
		),
	) + $band( 96, 96 ),
	array(
		'acf_fc_layout' => 'workflow_route-steps',
		'design'        => 'batch3',
		'background'    => 'mist',
		'row_height'    => 299,
		'header_width'  => 900,
		'route_gap'     => 'loose',
		'badge'         => '',
		'heading'       => 'How the 3DDX CBCT Analysis<br>Workflow Works',
		'description'   => 'From CBCT submission to expert interpretation, the process is straightforward.',
		'steps'         => array(
			array(
				'phase'       => 'CBCT Upload',
				'title'       => 'Submit Your CBCT',
				'description' => 'Upload the patient\'s CBCT through the 3DDX Portal and provide the relevant clinical information and reason for referral.',
			),
			array(
				'phase'       => 'Evaluation Selection',
				'title'       => 'Select Your Evaluations',
				'description' => 'Choose the areas you want the radiologist to evaluate based on the needs of the case. No à la carte pricing. One flat fee regardless of the selections made.',
			),
			array(
				'phase'       => 'Expert Interpretation',
				'title'       => 'Expert Radiologic Interpretation',
				'description' => 'The CBCT is reviewed by a board-certified oral and maxillofacial radiologist in the USA, with the requested areas evaluated as part of the report.',
			),
			array(
				'phase'       => 'Radiology Report',
				'title'       => 'Receive Your Report',
				'description' => 'Receive a structured radiology report documenting the radiologist\'s findings for your case.',
			),
		),
		'button'        => '',
	) + $band( 0, 0 ),
	array(
		'acf_fc_layout'        => 'cards_solutions-grid-section-with-icon',
		'badge'                => '',
		'title'                => 'Why Work With 3DDX CBCT Analysis?',
		'highlight_first'      => 1,
		'two_line_titles'      => 0,
		'hug_text'             => 1,
		'first_row_min_height' => 294,
		'cards'                => array(
			array( 'icon' => $icon( 'award' ), 'title' => 'Board-Certified U.S. Oral Radiologists', 'link' => '', 'description' => 'Every report is interpreted by a board-certified oral and maxillofacial radiologist in the USA.' ),
			array( 'icon' => $icon( 'tag' ), 'title' => 'One Flat Fee', 'link' => '', 'description' => 'Request the evaluations relevant to your case without paying additional fees based on the number of areas selected.' ),
			array( 'icon' => $icon( 'check-done' ), 'title' => 'Comprehensive Evaluation Options', 'link' => '', 'description' => 'A single report can address implant planning, existing implants, sinuses, TMJ, airway, pathology, and basic radiologic findings.' ),
			array( 'icon' => $icon( 'file-check' ), 'title' => 'Structured Clinical Reporting', 'link' => '', 'description' => 'Receive organized radiologic findings that can be readily reviewed and incorporated into your clinical workflow.' ),
			array( 'icon' => $icon( 'clipboard-check' ), 'title' => 'Supports Treatment Planning', 'link' => '', 'description' => 'Use expert CBCT interpretation as an additional diagnostic layer for implant, surgical, restorative, and complex anatomical cases.' ),
			array( 'icon' => $icon( 'link' ), 'title' => 'Connected to the 3DDX Workflow', 'link' => '', 'description' => 'Move from radiologic evaluation into the next stage of your digital workflow, including implant planning, guided surgery, and digital design.' ),
		),
	) + $band( 96, 96 ),
	array(
		'acf_fc_layout'    => 'cards_cta-container',
		'layout_style'     => 'default',
		'badge_text'       => '',
		'title'            => '<span class="text-primary-500">Request Your CBCT Radiology Report</span>',
		'wide'             => 1,
		'medium'           => 0,
		'figma_padding'    => 0,
		'min_height'       => 409,
		'subheading'       => '',
		'description'      => "Get expert interpretation of your CBCT from a board-certified oral and maxillofacial radiologist in the USA.\n\nChoose the evaluations relevant to your case and receive a comprehensive radiology report for one flat fee.",
		'text_color'       => 'light',
		'button'           => array( 'link' => seed_link( 'Request CBCT Analysis', $connect ), 'style' => 'primary', 'icon' => 'none' ),
		'secondary_button' => array( 'link' => seed_link( 'Upload CBCT Data', $connect ), 'style' => 'outline', 'icon' => 'none' ),
		'tertiary_button'  => array( 'link' => '', 'style' => 'outline', 'icon' => 'none' ),
		'bg_image'         => seed_media( 'batch3/guided-surgery/cta-bg.jpg' ),
		'corner_rounding'  => 'none',
	) + $band( 0, 96 ),
);

seed_page(
	'cbct-scan-analysis',
	'CBCT Scan Analysis',
	$rows,
	'CBCT Scan Analysis: Radiology Reports by U.S. Oral Radiologists | 3DDX',
	'CBCT radiology reports from board-certified oral and maxillofacial radiologists: implant sites, sinuses, TMJ, airway and pathology, all for one flat fee.'
);
