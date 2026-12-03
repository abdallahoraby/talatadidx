<?php
/**
 * Seeds the "Guided Surgery Solutions" page (Batch 3, Figma 8202:35328). Run with:
 *   docker cp tools/seed-lib.php threeddx_app:/tmp/ && docker cp tools/seed-guided-surgery.php threeddx_app:/tmp/
 *   docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/seed-guided-surgery.php
 * Idempotent: media are reused by source path, the page by slug.
 *
 * Batch 3 pages are stacks of full-width bands, so every row sets its Figma
 * band padding (band_top / band_bottom) instead of the usual 80px gap.
 */

require_once __DIR__ . '/seed-lib.php';

$f       = 'batch3/guided-surgery/';
$connect = 'https://3ddiagnostix.com/newconnect-ui/auth/sign-in';

$check_items = fn( $items ) => array_map( fn( $t ) => array( 'text' => $t ), $items );
$band        = fn( $top, $bottom ) => array( 'band_top' => $top, 'band_bottom' => $bottom );

$rows = array(
	array(
		'acf_fc_layout'    => 'workflow_solution-hero',
		'design'           => 'batch3',
		'breadcrumbs'      => array(
			array( 'label' => 'Home', 'url' => home_url( '/' ) ),
			array( 'label' => 'Solutions', 'url' => '' ),
			array( 'label' => 'Guided Surgery Solutions', 'url' => '' ),
		),
		'heading_line_1'   => 'Precision Implant Placement,',
		'heading_line_2'   => '<span class="text-primary-600">On Your Terms.</span>',
		'paragraphs'       => array(
			array( 'text' => 'A flexible guided surgery workflow for single and multi-implant cases, combining AI-assisted planning, dentist-led validation, and expert clinical support.' ),
			array( 'text' => 'Plan independently, collaborate with 3DDX, or let our in-house dentists manage the planning process. Depending on your preferences, you choose the workflow that best fits your practice, the level of 3DDX support, and how your surgical guide is produced.' ),
		),
		'lead_large'       => 0,
		'lead_box'         => 0,
		'full_bleed'       => 1,
		'photo_crop'       => 'cover',
		'glossy_header'    => 0,
		'button'           => array( 'link' => seed_link( 'Start a Guided Surgery Case', $connect ), 'style' => 'primary', 'icon' => 'none' ),
		'secondary_button' => array( 'link' => seed_link( 'Generate AI Plan', home_url( '/3ddx-ai-planning/' ) ), 'style' => 'outline', 'icon' => 'none' ),
		'background_image' => seed_media( $f . 'hero.jpg', 'Implant bridge above a surgical guide on a stone model' ),
		'corner_rounding'  => 'bottom',
	),
	array(
		'acf_fc_layout'   => 'cards_checklist-feature',
		'design'          => 'batch3',
		'media_align'     => 'stretch',
		'heading'         => 'Guided Surgery Built Around Your Workflow',
		'subheading'      => '',
		'intro'           => "3DDX gives clinicians the flexibility to enter the workflow at the level that fits their practice.\nWhether you are planning a single implant or coordinating a multi-implant case, the workflow starts with your clinical objectives and restorative requirements, then moves through implant planning, validation, and guide design.\nYou can:",
		'items'           => $check_items( array( 'Plan your own case and have it reviewed by 3DDX', 'Submit a preliminary plan for optimization by 3DDX', 'Have 3DDX manage the complete planning process', 'Generate an AI-assisted plan through the 3DDX Connect portal' ) ),
		'closing_text'    => 'Every pathway allows you to review the plan and modify it before proceeding to guide production.',
		'image'           => seed_media( $f . 'intro.jpg', 'Stone model with a surgical guide for implants #7, #9 and #11' ),
		'video'           => '',
		'corner_rounding' => 'none',
	) + $band( 96, 96 ),
	array(
		'acf_fc_layout'    => 'cards_case-tiers',
		'background_image' => seed_media( $f . 'complexity.jpg' ),
		'badge'            => 'Guided Solutions from Simple to Complex Cases',
		'heading'          => 'Designed to Match Case Complexity',
		'description'      => '3DDX Guided Surgery supports a wide range of implant cases, from straightforward single-implant placement to moderate and even complex multi-implant rehabilitation cases.',
		'tiers'            => array(
			array(
				'title'  => 'Simple Cases',
				'label'  => 'Typically include:',
				'points' => $check_items( array( 'Single implants', 'Short-span implant restorations', 'Straightforward anatomical conditions' ) ),
				'note'   => 'Tooth-supported guides are commonly used when adequate dentition is available to provide guide stability.',
			),
			array(
				'title'  => 'Moderate Cases',
				'label'  => 'Typically include:',
				'points' => $check_items( array( 'Multiple implants', 'More complex anatomical conditions', 'Increased restorative demands' ) ),
				'note'   => 'Depending on the clinical situation, tissue-supported or bone-supported guides may be considered to provide appropriate support and surgical control.',
			),
			array(
				'title'  => 'Complex Cases',
				'label'  => 'Typically include:',
				'points' => $check_items( array( 'Pterygoid Implants', 'Zygomatic Implants', 'Challenging anatomical conditions' ) ),
				'note'   => 'Depending on the clinical situation, teeth/bone supported or bone-supported guides may be considered to provide appropriate support for these challenging complex implant rehabilitation cases.',
			),
		),
	) + $band( 96, 96 ),
	array(
		'acf_fc_layout' => 'cards_teaser-strip',
		'icon'          => seed_media( $f . 'icons/settings.svg' ),
		'title'         => 'Need a Full-Arch Workflow?',
		'text'          => 'Full-arch and stackable guided surgery cases follow a dedicated workflow designed specifically for All-on-X treatment.',
		'button'        => seed_link( 'Explore All-on-X Solutions', home_url( '/all-on-x/' ) ),
	) + $band( 56, 64 ),
	array(
		'acf_fc_layout' => 'workflow_route-steps',
		'design'        => 'batch3',
		'background'    => 'mist',
		'row_height'    => 451,
		'badge'         => '',
		'heading'       => 'How the 3DDX Guided Surgery Workflow Works',
		'description'   => 'From patient records to a finished surgical guide, 3DDX gives you flexibility at every stage of the planning process.',
		'steps'         => array(
			array(
				'phase'       => 'Patient Records',
				'title'       => 'Submit Your Case',
				'description' => "Upload the patient's CBCT, intraoral scans, and relevant clinical information through the 3DDX Portal. We can also work with conventional impressions/ diagnostic models. Include your implant system, restorative requirements, and any specific clinical objectives that should guide the planning process.",
			),
			array(
				'phase'        => 'Planning',
				'title'        => 'Choose Your Planning Path',
				'description'  => 'Select the level of planning support that fits your workflow:',
				'option_tone'  => 'blue',
				'option_cards' => array(
					array( 'title' => 'Independent Planning', 'text' => 'Submit your own implant plan for 3DDX review.' ),
					array( 'title' => '3DDX Optimization', 'text' => 'Submit a preliminary plan for clinical refinement.' ),
					array( 'title' => 'Turnkey Planning', 'text' => 'Let our dentists manage the planning process.' ),
					array( 'title' => 'AI-Assisted Planning', 'text' => 'Generate an initial plan through the 3DDX Portal.' ),
				),
			),
			array(
				'phase'       => 'Validation',
				'title'       => 'Review & Validate',
				'description' => 'Before guide production, review the proposed implant positions and make any necessary adjustments. You can use email-based review or work directly with a 3DDX dentist during a live fine-tuning session to evaluate implant position, angulation, depth, restorative alignment, and relevant anatomical considerations.',
			),
			array(
				'phase'       => 'Guide Design',
				'title'       => 'Finalize the Guide Design',
				'description' => 'Once the implant plan is approved, 3DDX designs the surgical guide around the finalized plan and the appropriate support type for the case. Depending on the workflow, the guide can be designed for tooth-, tissue-, or bone-supported applications.',
			),
			array(
				'phase'        => 'Production',
				'title'        => 'Choose Your Delivery',
				'description'  => 'Select the production option that fits your practice:',
				'option_tone'  => 'grey',
				'option_cards' => array(
					array( 'title' => 'Digital Guide Design', 'text' => 'Receive a production-ready STL for in-house 3D printing.' ),
					array( 'title' => 'Physical Surgical Guide', 'text' => 'Have 3DDX manufacture, quality-control, and deliver the finished surgical guide.' ),
				),
			),
			array(
				'phase'       => '',
				'title'       => 'Guided Clinical Execution',
				'description' => 'Use the finalized surgical guide to execute the planned implant placement according to your clinical protocol.',
				'finale'      => 1,
			),
		),
		'button'        => '',
	) + $band( 0, 56 ),
	array(
		'acf_fc_layout' => 'cards_plan-levels',
		'badge'         => 'Four Ways to Plan With 3DDX',
		'heading'       => 'Choose the Level of Support You Need',
		'plans'         => array(
			array(
				'title'  => 'Independent Planning + Expert Review',
				'lead'   => 'You plan. We review.',
				'text'   => 'Create your implant plan using your preferred planning software and submit it to 3DDX for clinical review before guide design.',
				'groups' => array(
					array( 'label' => 'Ideal For', 'points' => $check_items( array( 'Experienced guided surgery users', 'Clinicians with established digital workflows', 'Practices that prefer to control their own planning' ) ) ),
					array( 'label' => 'Supported platforms include', 'points' => $check_items( array( 'coDiagnostiX', 'RealGUIDE', 'BlueSkyPlan', 'Other compatible software' ) ) ),
				),
			),
			array(
				'title'    => 'Preliminary Planning + 3DDX Optimization',
				'lead'     => 'You start. We refine.',
				'text'     => 'Create an initial plan and submit it to 3DDX. Our clinical team reviews and refines the plan while considering implant position, restorative alignment, and surgical requirements.',
				'featured' => 1,
				'groups'   => array(
					array( 'label' => 'Ideal For', 'points' => $check_items( array( 'Clinicians who want additional planning support', 'Multi-implant cases', 'Moderate-complexity cases' ) ) ),
				),
			),
			array(
				'title'  => 'Full Turnkey Planning',
				'lead'   => 'You scan. We plan.',
				'text'   => "Submit the patient's records and clinical objectives, and our dentists manage the planning and validation process through guide preparation.",
				'groups' => array(
					array( 'label' => 'Ideal For', 'points' => $check_items( array( 'Busy clinicians', 'New guided surgery users', 'Practices seeking a complete planning service' ) ) ),
				),
			),
			array(
				'title'  => '3DDX AI Planning',
				'lead'   => 'Let AI create the starting point.',
				'text'   => 'Generate a proposed implant plan directly through the 3DDX Portal after uploading the required patient records.',
				'groups' => array(
					array( 'label' => 'Once generated, you can', 'points' => $check_items( array( 'Review and approve the proposed plan', 'Request modifications from a 3DDX dentist', 'Schedule a live fine-tuning session' ) ) ),
					array( 'label' => 'Ideal For', 'points' => $check_items( array( 'High-volume practices', 'Faster initial planning', 'Clinicians looking to combine AI efficiency with clinical oversight' ) ) ),
				),
			),
		),
	) + $band( 96, 96 ),
	array(
		'acf_fc_layout' => 'cards_review-options',
		'badge'         => 'Review & Fine-Tune Before Production',
		'heading'       => 'Validate the Plan Before You Commit',
		'description'   => "Your plan does not have to go directly from planning software to guide production.\n3DDX provides multiple ways to review and refine the case before the guide is finalized.",
		'image'         => seed_media( $f . 'validate.jpg', 'Transparent jaw model showing teeth roots and nerves' ),
		'options'       => array(
			array(
				'style' => 'tint',
				'icon'  => seed_media( $f . 'icons/mail.svg' ),
				'title' => 'Email-Based Review',
				'text'  => 'Submit your plan for review and receive recommendations and feedback electronically.',
			),
			array(
				'style'        => 'outline',
				'icon'         => seed_media( $f . 'icons/video-recorder.svg' ),
				'title'        => 'Live Fine-Tuning Session',
				'text'         => 'Work directly with a 3DDX dentist to review and refine your plan in real time.',
				'list_heading' => 'During a session, you can:',
				'points'       => $check_items( array( 'Review implant position, angulation, and depth', 'Confirm restorative alignment', 'Discuss anatomical considerations', 'Evaluate clinical decisions such as grafting', 'Finalize the plan before guide production' ) ),
				'button'       => seed_link( 'Book a Fine-Tuning Session', '#' ),
			),
		),
	) + $band( 48, 48 ),
	array(
		'acf_fc_layout'    => 'cards_delivery-pathways',
		'background_image' => seed_media( $f . 'delivery-bg.jpg' ),
		'badge'            => 'Surgical Guides Delivery Pathways',
		'heading'          => 'Choose How You Want Your Guide Produced',
		'subheading'       => 'Once the implant plan is finalized, choose the production option that fits your practice.',
		'cards'            => array(
			array(
				'theme'    => 'primary',
				'title'    => 'Digital Guide Design',
				'subtitle' => 'We design. You manufacture',
				'text'     => 'Receive a manufacturing-ready STL file and produce the surgical guide using your own 3D printing workflow.',
				'label'    => 'Ideal For',
				'points'   => $check_items( array( 'Practices with in-office 3D printing', 'Same-day surgical workflows', 'Clinicians who prefer in-house production' ) ),
			),
			array(
				'theme'    => 'secondary',
				'title'    => 'Physical Surgical Guide',
				'subtitle' => 'You prescribe. We handle the rest.',
				'text'     => '3DDX manufactures, quality-controls, and delivers the finished surgical guide ready for clinical use.',
				'label'    => 'Ideal For',
				'points'   => $check_items( array( 'Turnkey workflows', 'Practices without in-house printing', 'Clinicians seeking production support' ) ),
			),
		),
	) + $band( 44, 16 ),
	array(
		'acf_fc_layout'        => 'cards_solutions-grid-section-with-icon',
		'badge'                => '',
		'title'                => 'Why Work With 3DDX Surgical Guides?',
		'highlight_first'      => 1,
		'two_line_titles'      => 0,
		'hug_text'             => 1,
		'first_row_min_height' => 294,
		'cards'                => array(
			array( 'icon' => seed_media( $f . 'icons/magic-wand.svg' ), 'title' => 'AI With Expert Oversight', 'link' => '', 'description' => 'Accelerate the planning process with AI while maintaining access to clinical review and human refinement before guide production.' ),
			array( 'icon' => seed_media( $f . 'icons/route.svg' ), 'title' => 'Flexible Planning Pathways', 'link' => '', 'description' => 'Plan independently, use AI-assisted planning, collaborate with our team, or let 3DDX manage the complete planning process.' ),
			array( 'icon' => seed_media( $f . 'icons/check-verified.svg' ), 'title' => 'Dentist-Led Clinical Validation', 'link' => '', 'description' => 'Review implant position in relation to anatomy, restorative objectives, angulation, and depth with support from our clinical team.' ),
			array( 'icon' => seed_media( $f . 'icons/puzzle.svg' ), 'title' => 'Software & Workflow Flexibility', 'link' => '', 'description' => 'Work with supported planning platforms and integrate 3DDX into your existing digital workflow without being locked into a single planning system.' ),
			array( 'icon' => seed_media( $f . 'icons/printer.svg' ), 'title' => 'Digital or Physical Guide Production', 'link' => '', 'description' => 'Receive a production-ready STL for in-house printing or have 3DDX manufacture and quality-control the finished surgical guide.' ),
			array( 'icon' => seed_media( $f . 'icons/users.svg' ), 'title' => 'Support That Scales With Your Practice', 'link' => '', 'description' => 'Choose the level of involvement you need—from independent plan review to turnkey planning and live fine-tuning with a 3DDX dentist.' ),
		),
	) + $band( 96, 96 ),
	array(
		'acf_fc_layout'    => 'cards_cta-container',
		'layout_style'     => 'default',
		'badge_text'       => '',
		'title'            => '<span class="text-primary-500">Ready to Start Your Guided Surgery Case?</span>',
		'wide'             => 1,
		'medium'           => 0,
		'figma_padding'    => 0,
		'min_height'       => 551,
		'subheading'       => '',
		'description'      => "Choose the planning workflow that fits your practice and receive the level of support you need, from independent plan review to AI-assisted or fully managed planning.\n\nWhether you're placing a single implant or managing a moderate-complexity multi-implant case, 3DDX helps connect implant planning, clinical validation, and surgical guide production in one workflow.",
		'text_color'       => 'light',
		'button'           => array( 'link' => seed_link( 'Generate AI Plan', home_url( '/3ddx-ai-planning/' ) ), 'style' => 'primary', 'icon' => 'none' ),
		'secondary_button' => array( 'link' => seed_link( 'Book a Fine-Tuning Session', '#' ), 'style' => 'outline', 'icon' => 'none' ),
		'tertiary_button'  => array( 'link' => '', 'style' => 'outline', 'icon' => 'none' ),
		'bg_image'         => seed_media( $f . 'cta-bg.jpg' ),
		'corner_rounding'  => 'none',
	) + $band( 0, 96 ),
);

seed_page(
	'guided-surgery-solutions',
	'Guided Surgery Solutions',
	$rows,
	'Guided Surgery Solutions: AI Planning, Expert Review & Surgical Guides | 3DDX',
	'Flexible guided implant surgery: plan yourself or with 3DDX dentists, use AI-assisted planning, validate the plan live, and get a digital STL or a finished surgical guide.'
);
