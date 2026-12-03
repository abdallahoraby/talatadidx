<?php
/**
 * Seeds the "Night Guards & Splints" page (Batch 2, Figma 7518:40963). Run with:
 *   docker cp tools/seed-lib.php threeddx_app:/tmp/ && docker cp tools/seed-night-guards.php threeddx_app:/tmp/
 *   docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/seed-night-guards.php
 * Idempotent: media are reused by source path, the page by slug.
 */

require_once __DIR__ . '/seed-lib.php';

$f       = 'batch2/night-guards/';
$connect = 'https://3ddiagnostix.com/newconnect-ui/auth/sign-in';

$check_items = fn( $items ) => array_map( fn( $t ) => array( 'text' => $t ), $items );

$rows = array(
	array(
		'acf_fc_layout'    => 'workflow_solution-hero',
		'design'           => 'batch2',
		'padding_top'      => 153,
		'copy_width'       => 759,
		'breadcrumbs'      => array(
			array( 'label' => 'Home', 'url' => home_url( '/' ) ),
			array( 'label' => 'Solutions', 'url' => '' ),
			array( 'label' => 'Restorations', 'url' => home_url( '/restorative-solutions/' ) ),
			array( 'label' => 'Night Guards & Splints', 'url' => '' ),
		),
		'heading_line_1'   => 'Stabilize Your <span class="text-primary-500">Occlusion.</span>',
		'heading_line_2'   => 'Protect Your <span class="text-primary-500">Restorations.</span>',
		'paragraphs'       => array(
			array( 'text' => "Digitally designed night guards and bite splints tailored to your patient's occlusion, restorative needs, and clinical objectives." ),
			array( 'text' => 'Whether you are managing bruxism, establishing a stable occlusal relationship before restorative treatment, or protecting a new restoration, 3DDX provides digitally designed appliances with flexible delivery options to fit your practice.' ),
		),
		'lead_large'       => 0,
		'lead_box'         => 0,
		'full_bleed'       => 1,
		'photo_crop'       => 'cover',
		'glossy_header'    => 0,
		'button'           => array( 'link' => seed_link( 'Start an Occlusal Appliance Case', $connect ), 'style' => 'primary', 'icon' => 'none' ),
		'secondary_button' => array( 'link' => '', 'style' => 'outline', 'icon' => 'none' ),
		'background_image' => seed_media( $f . 'hero.jpg', 'Clear occlusal appliances' ),
		'corner_rounding'  => 'bottom',
	),
	array(
		'acf_fc_layout' => 'cards_centred-options',
		'card_style'    => 'photo',
		'badge'         => 'Occlusal Appliances Solutions',
		'heading'       => 'Occlusal Appliances Designed<br>for the <span class="text-primary-500">Clinical Objective</span>',
		'intro'         => 'Night guards and bite splints can play an important role before, during, and after restorative treatment.',
		'cards'         => array(
			array(
				'image'        => seed_media( $f . 'night-guard.jpg', 'Clear night guard' ),
				'title'        => 'Night Guards',
				'text'         => "Night guards are designed to help manage the effects of clenching and grinding by providing a protective occlusal surface between the patient's teeth. They are also an important maintenance tool after delivering full-arch restorative treatment.",
				'points_label' => 'Common applications:',
				'points'       => $check_items( array( 'Bruxism and parafunctional habit management', 'Protection of new restorations', 'Protection of implant-supported full-arch prosthetics', 'Long-term post-restorative maintenance' ) ),
			),
			array(
				'image'        => seed_media( $f . 'bite-splint.jpg', 'Clear bite splint' ),
				'title'        => 'Bite Splints',
				'text'         => "Bite splints can be used when a clinician needs to stabilize or adjust the patient's occlusion before moving forward with more complex restorative treatment. For comprehensive cases, the appliance can become a part of the diagnostic and restorative workflow rather than just a protective device.",
				'points_label' => 'Common applications:',
				'points'       => $check_items( array( 'Bite evaluation', 'Occlusal stabilization', 'Deprogramming protocols', 'Complex restorative treatment planning' ) ),
			),
		),
		'closing'       => '',
	),
	array(
		'acf_fc_layout'    => 'banner_event-promo',
		'background_image' => 571,
		'middle_image'     => 572,
		'summit_type'      => 0,
		'wide'             => 0,
		'heading_line_1'   => 'Health & Wellness',
		'heading_line_2'   => 'Innovation Summit 2026',
		'date_line'        => '22-23 of October',
		'badge_text'       => 'Special Guest Speaker',
		'speaker_name'     => 'Sarah Chen',
		'corner_rounding'  => 'all',
	),
	array(
		'acf_fc_layout' => 'workflow_route-steps',
		'route_gap'     => 'tight',
		'badge'         => 'WORKFLOW PATHWAY',
		'heading'       => 'How the 3DDX Occlusal Appliances<br>Workflow Works',
		'description'   => '',
		'steps'         => array(
			array(
				'phase'        => 'Patient Records',
				'title'        => 'Submit Your Patient Records',
				'description'  => "Send the patient's digital records through the 3DDX Connect portal. We can also work with conventional impressions/models.",
				'list_heading' => 'Depending on the case, the records include:',
				'list_items'   => $check_items( array( 'Intraoral scans, conventional impressions, or diagnostic models', 'Bite records', 'Clinical photographs', 'Existing restorative information', 'Your clinical prescription, including material selection' ) ),
				'list_columns' => 'one',
				'options'      => array(),
			),
			array(
				'phase'        => 'Digital Design',
				'title'        => 'Digital Design',
				'description'  => 'Our in-house prosthodontic team designs the night guard or bite splint according to your prescription and the intended clinical purpose.',
				'list_heading' => 'The design accounts for:',
				'list_items'   => $check_items( array( 'Occlusal contact scheme', 'Appliance coverage', 'Material thickness' ) ),
				'list_columns' => 'one',
				'options'      => array(),
			),
			array(
				'phase'        => 'Doctor Review',
				'title'        => 'Doctor Review',
				'description'  => "All designs are sent via HTML viewers for validation.\n\nThis gives you the opportunity to review the design and request modifications before the appliance is fabricated.",
				'list_heading' => '',
				'list_items'   => array(),
				'list_columns' => 'one',
				'options'      => array(),
			),
			array(
				'phase'        => 'Guide Design',
				'title'        => 'Choose Your Delivery Path',
				'description'  => '',
				'list_heading' => '',
				'list_items'   => array(),
				'list_columns' => 'one',
				'options'      => array(
					array( 'title' => 'Digital Design', 'text' => 'Receive a production-ready STL file and manufacture the appliance through your own in-office 3D printing workflow.' ),
					array( 'title' => 'Complete Production', 'text' => 'Let 3DDX manufacture the appliance, perform quality control, and deliver the finished appliance to your practice.' ),
				),
			),
			array(
				'phase'        => 'Production',
				'title'        => 'Fabrication & Delivery',
				'description'  => 'For fully manufactured appliances, 3DDX completes the manufacturing process according to the selected material and requirements before delivery to your practice.',
				'list_heading' => '',
				'list_items'   => array(),
				'list_columns' => 'one',
				'options'      => array(),
			),
		),
		'button'        => '',
	),
	array(
		'acf_fc_layout'             => 'workflow_cards',
		'design'                    => 'batch2',
		'badge_workflow'            => '',
		'heading_workflow'          => 'Two Ways to Work With 3DDX',
		'subheading_workflow'       => '',
		'description_workflow'      => '<p>Choose the level of support that fits your practice—from digital appliance designs to complete laboratory production.</p>',
		'background_image_workflow' => '',
		'glow_backdrop'             => 1,
		'centred_buttons'           => 1,
		'cards_workflow'            => array(
			array(
				'product_name'   => 'Digital Design Services',
				'workflow_title' => 'We design. You manufacture',
				'theme'          => 'primary',
				'image'          => '',
				'description'    => '<p>Receive a production-ready digital appliance file and manufacture it using your preferred in-office 3D printing workflow.</p>',
				'button'         => seed_link( 'Request Digital Design Services', '#' ),
				'sections'       => array(
					array( 'heading' => 'Ideal For', 'points' => $check_items( array( 'Practices with in-office 3D printing', 'Dental laboratories needing digital design support', 'Clinicians who want control of manufacturing' ) ) ),
					array( 'heading' => 'Turnaround Time', 'points' => $check_items( array( 'Same-day digital design services available', '1 business day for standard cases' ) ) ),
					array( 'heading' => 'What You Receive', 'points' => $check_items( array( 'Production-ready STL file', 'Digital appliance design ready for printing' ) ) ),
				),
			),
			array(
				'product_name'   => 'Complete 3DDX Production',
				'workflow_title' => 'You prescribe. We handle the rest.',
				'theme'          => 'secondary',
				'image'          => '',
				'description'    => '<p>3DDX handles appliance design, manufacturing, and quality control so your team receives a finished appliance ready for clinical delivery</p>',
				'button'         => seed_link( 'Start an Occlusal Appliance Case', $connect ),
				'sections'       => array(
					array( 'heading' => 'Ideal For', 'points' => $check_items( array( 'Clinicians seeking a complete restorative solution', 'Practices without in-office 3D printing', 'Cases requiring fabrication and laboratory finishing' ) ) ),
					array( 'heading' => 'Turnaround Time', 'points' => $check_items( array( '3-4 business days depending on type', 'Turnaround includes fabrication, finishing & delivery' ) ) ),
					array( 'heading' => 'What You Receive', 'points' => $check_items( array( 'Fully fabricated appliance', 'Quality-controlled and ready for clinical delivery' ) ) ),
				),
			),
		),
		'corner_rounding'           => 'all',
	),
	array(
		'acf_fc_layout'   => 'cards_solutions-grid-section-with-icon',
		'badge'           => 'Key Benefits',
		'title'           => 'Why Work With 3DDX?',
		'highlight_first' => 1,
		'two_line_titles' => 1,
		'cards'           => array(
			array( 'icon' => seed_media( $f . 'icons/shield.svg' ), 'title' => 'Designed Around the Clinical Objective', 'link' => '', 'description' => 'Every appliance starts with the purpose of treatment—whether protection, occlusal stabilization, or support for restorative planning' ),
			array( 'icon' => seed_media( $f . 'icons/clock-check.svg' ), 'title' => 'Digital Design With Clinical Oversight', 'link' => '', 'description' => 'Your prescription and patient records are translated into a digital appliance design with attention to the intended occlusal relationship' ),
			array( 'icon' => seed_media( $f . 'icons/ruler.svg' ), 'title' => 'Review Before Production', 'link' => '', 'description' => 'Review the appliance digitally and request changes before manufacturing when additional validation is needed.' ),
			array( 'icon' => seed_media( $f . 'icons/search.svg' ), 'title' => 'Flexible Production Options', 'link' => '', 'description' => 'Choose production-ready digital files for in-office printing or have 3DDX manufacture the finished appliance.' ),
			array( 'icon' => seed_media( $f . 'icons/settings.svg' ), 'title' => 'Fits Into the Restorative Workflow', 'link' => '', 'description' => 'Night guards and splints can be incorporated before, during, or after restorative treatment rather than treated as a separate laboratory service.' ),
			array( 'icon' => seed_media( $f . 'icons/check-circle.svg' ), 'title' => 'One Digital Partner for Restorative Care', 'link' => '', 'description' => 'Work with the same digital team across crowns and bridges, implant restorations, full-arch workflows, and occlusal appliances.' ),
		),
	),
	array(
		'acf_fc_layout'    => 'cards_cta-container',
		'layout_style'     => 'default',
		'badge_text'       => 'Ready when you are',
		'title'            => 'Ready to Protect and Stabilize<br><span class="text-primary-500">Your Restorative Work?</span>',
		'wide'             => 0,
		'medium'           => 1,
		'copy_width'       => 796,
		'figma_padding'    => 0,
		'subheading'       => '',
		'description'      => "From bruxism management and post-restorative protection to occlusal stabilization and complex treatment planning, 3DDX provides digitally designed night guards and bite splints with flexible production options\n\nSubmit your next case and choose the workflow that works best for your practice.",
		'text_color'       => 'light',
		'button'           => array( 'link' => seed_link( 'Start an Occlusal Appliance Case', $connect ), 'style' => 'primary', 'icon' => 'none' ),
		'secondary_button' => array( 'link' => seed_link( 'Request Digital Design Services', '#' ), 'style' => 'outline', 'icon' => 'none' ),
		'tertiary_button'  => array( 'link' => '', 'style' => 'outline', 'icon' => 'none' ),
		'bg_image'         => seed_media( $f . 'cta-bg.jpg' ),
		'corner_rounding'  => 'none',
	),
);

seed_page(
	'night-guards-splints',
	'Night Guards & Splints',
	$rows,
	'Night Guards & Bite Splints: Digitally Designed Occlusal Appliances | 3DDX',
	'Digitally designed night guards and bite splints for bruxism, occlusal stabilization and restorative protection, as print-ready files or finished appliances.'
);
