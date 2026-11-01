<?php
/**
 * Seeds the "3DDX AI Planning" page (Batch 3, Figma 9123:47154). Run with:
 *   docker cp tools/seed-lib.php threeddx_app:/tmp/ && docker cp tools/seed-ai-planning.php threeddx_app:/tmp/
 *   docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/seed-ai-planning.php
 * Idempotent: media are reused by source path, the page by slug.
 */

require_once __DIR__ . '/seed-lib.php';

$f       = 'batch3/ai-planning/';
$connect = 'https://3ddiagnostix.com/newconnect-ui/auth/sign-in';

$check_items = fn( $items ) => array_map( fn( $t ) => array( 'text' => $t ), $items );
$band        = fn( $top, $bottom ) => array( 'band_top' => $top, 'band_bottom' => $bottom );
$icon        = fn( $name ) => seed_media( 'batch3/ai-planning/icons/' . $name . '.svg' );

$rows = array(
	array(
		'acf_fc_layout'    => 'workflow_solution-hero',
		'design'           => 'batch3',
		'breadcrumbs'      => array(
			array( 'label' => 'Home', 'url' => home_url( '/' ) ),
			array( 'label' => 'Solutions', 'url' => '' ),
			array( 'label' => '3DDX AI™ Planning', 'url' => '' ),
		),
		'heading_line_1'   => 'AI-Powered Planning. Human-',
		'heading_line_2'   => 'in-<span class="text-primary-500">the-loop Clinical Expertise.</span>',
		'paragraphs'       => array(
			array( 'text' => 'Explore the first AI-powered implant planning solution with a dentist in the loop, designed to move your case from patient records to surgical guide production faster while maintaining clinician-controlled decisions.' ),
			array( 'text' => 'Built directly into 3DDX Connect, 3DDX AI™ generates a proposed implant plan within minutes. Review the plan, adjust it on the fly, or access expert clinical validation from the 3DDX in-house dentists, then choose how you want your surgical guide and temporary restoration produced.' ),
		),
		'tags'             => $check_items( array( 'AI-generated plan', 'Dentist validation', 'Doctor approval', 'Surgical guide', 'Restoration' ) ),
		'lead_large'       => 0,
		'lead_box'         => 0,
		'full_bleed'       => 1,
		'photo_crop'       => 'cover',
		'glossy_header'    => 0,
		'button'           => array( 'link' => seed_link( 'Start AI Planning', $connect ), 'style' => 'primary', 'icon' => 'none' ),
		'secondary_button' => array( 'link' => seed_link( 'Access 3DDX Portal', $connect ), 'style' => 'outline', 'icon' => 'none' ),
		'background_image' => seed_media( $f . 'hero.jpg', 'Digital implant planning on a monitor' ),
		'corner_rounding'  => 'bottom',
	),
	array(
		'acf_fc_layout'   => 'cards_checklist-feature',
		'design'          => 'batch3',
		'media_align'     => 'stretch',
		'copy_bottom'     => 52,
		'heading'         => 'Less Time Planning. Move Forward To Surgery Faster.',
		'subheading'      => '',
		'intro'           => "Traditional planning workflows require time to build the initial plan before clinical decisions can be reviewed. 3DDX AI™ accelerates that groundwork by generating a proposed implant plan within a few minutes of case upload.\n\nThe speed doesn't stop at planning. Once your plan is approved, you can receive a production-ready surgical guide digital design within 2 hours or have a physical guide produced and delivered by 3DDX in as little as 2 business days.",
		'items'           => array(),
		'closing_text'    => '',
		'image'           => seed_media( $f . 'less-time.jpg', 'Clinician planning a case on a computer' ),
		'video'           => '',
		'corner_rounding' => 'none',
	) + $band( 96, 44 ),
	array(
		'acf_fc_layout' => 'workflow_route-steps',
		'design'        => 'batch3',
		'card_style'    => 'compact',
		'background'    => 'mist',
		'row_height'    => 451,
		'header_width'  => 900,
		'route_gap'     => 'loose',
		'badge'         => '',
		'heading'       => 'How the 3DDX AI™ Planning Workflow Works',
		'description'   => 'From patient records to surgical guide production, every stage is connected within one workflow.',
		'steps'         => array(
			array(
				'phase'       => 'Case Upload',
				'title'       => 'Submit Your Case',
				'description' => "Create a case through 3DDX Connect and upload the required patient records and clinical information.

Provide the CBCT, intraoral scans, implant system, and relevant restorative requirements for the case.",
			),
			array(
				'phase'       => 'AI Planning',
				'title'       => 'Generate Your AI Plan',
				'description' => 'Select AI Planning to generate a proposed implant plan within minutes. The generated proposal includes:',
				'list_items'  => $check_items( array( '3D anatomical rendering', 'Nerve segmentation', 'Virtual crowns', 'Implant positions proposal' ) ),
			),
			array(
				'phase'       => 'Plan Review',
				'title'       => 'Review & Refine',
				'description' => "Review the proposed plan on your own schedule and make the clinical decisions required for your case.

You can refine the plan, present it to your patient, request assistance from the 3DDX Treatment Planning team, or schedule an online planning session with a 3DDX dentist.",
			),
			array(
				'phase'       => 'Validation & Approval',
				'title'       => 'Dentist Validation & Doctor Approval',
				'description' => "Every AI Planning case is validated by a 3DDX dentist before the requesting doctor approves the plan.

This combines AI efficiency with professional clinical oversight while keeping final clinical decisions with the treating doctor.",
				'min_height'  => 345,
			),
			array(
				'phase'        => 'Guide Production',
				'title'        => 'Choose Your Guide Delivery',
				'description'  => 'Once the plan is approved, your case receives priority in production.',
				'option_tone'  => 'grey',
				'option_cards' => array(
					array( 'title' => 'Digital Guide Design', 'text' => 'Receive the production-ready STL file within two hours for in-office 3D printing.' ),
					array( 'title' => 'Physical Surgical Guide', 'text' => 'Have 3DDX manufacture and quality-control your guide, with production in as little as two business days.' ),
				),
			),
			array(
				'phase'       => '',
				'title'       => 'Continue to Restoration',
				'description' => 'You can also request pre-fabricated temporary restorations to be delivered as a digital design or a finished product manufactured by 3DDX.',
				'finale'      => 1,
				'finale_tags' => $check_items( array( 'Case Upload', 'AI Planning', 'Dentist Validation', 'Doctor Approval', 'Guide Production', 'Restoration' ) ),
			),
		),
		'button'        => '',
	) + $band( 96, 96 ),
	array(
		'acf_fc_layout' => 'cards_bento-tiles',
		'badge'         => 'Your Plan. Your Decision.',
		'heading'       => 'Expert Support When You Need It.',
		'description'   => 'AI provides the starting point. You remain in control of how the plan is reviewed and finalized. Depending on your clinical review you can:',
		'tiles'         => array(
			array( 'style' => 'photo', 'image' => seed_media( $f . 'tile-approve.jpg', 'Implant bridge above a surgical guide on a stone model' ), 'title' => 'Approve & Proceed', 'text' => 'If the proposed plan meets your clinical requirements, approve it and move directly into digital guide design or physical guide fabrication.' ),
			array( 'style' => 'card', 'image' => seed_media( $f . 'tile-modify.jpg', 'Transparent jaw model showing roots and nerves' ), 'title' => 'Modify The Plan', 'text' => 'Make appropriate adjustments to the proposed plan directly within the 3DDX Connect portal before approval.' ),
			array( 'style' => 'card', 'image' => seed_media( $f . 'tile-optimize.jpg', 'Implant bridge on a model with a surgical guide' ), 'title' => 'Request Plan Optimization', 'text' => 'Work with the 3DDX Treatment Planning team to request modifications and address planning considerations.' ),
			array( 'style' => 'split', 'image' => seed_media( $f . 'tile-session.jpg', 'Two dental professionals reviewing a case' ), 'title' => 'Book a Live Fine-Tune Session', 'text' => 'Collaborate directly with a 3DDX dentist to review implant positioning, angulation, depth, restorative alignment, and relevant anatomical considerations.', 'button' => seed_link( 'Book a Fine-Tuning Session', '#' ) ),
		),
	) + $band( 60, 60 ),
	array(
		'acf_fc_layout'    => 'cards_delivery-pathways',
		'background_image' => seed_media( $f . 'delivery-bg.jpg' ),
		'badge'            => 'Surgical Guides Delivery Pathways',
		'heading'          => 'Choose Your Guide Delivery Path',
		'subheading'       => 'Once you approve the plan, 3DDX prioritizes production to help you move toward surgery sooner. Depending on your preference you may choose one of the following:',
		'cards'            => array(
			array(
				'theme'    => 'primary',
				'title'    => 'Digital Guide Design',
				'subtitle' => 'We design. You manufacture.',
				'text'     => 'Receive a production-ready surgical guide STL within two hours after plan approval, ready for your in-office 3D printing workflow.',
				'label'    => 'Ideal For',
				'points'   => $check_items( array( 'Practices with in-office 3D printing', 'Same-day surgical & restorative workflows', 'Clinicians who prefer in-house production' ) ),
			),
			array(
				'theme'    => 'secondary',
				'title'    => 'Physical Surgical Guide',
				'subtitle' => 'You prescribe. We manufacture and deliver.',
				'text'     => 'Have 3DDX fabricate and quality-control your surgical guide, with delivery available in as little as two business days after plan approval.',
				'label'    => 'Ideal For',
				'points'   => $check_items( array( 'Turnkey workflows', 'Practices without in-house printing', 'Clinicians seeking production support' ) ),
			),
		),
	) + $band( 96, 0 ),
	array(
		'acf_fc_layout'         => 'cards_checklist-feature',
		'design'                => 'batch3',
		'media_align'           => 'stretch',
		'badge'                 => 'Immediate Restoration Solutions',
		'heading'               => 'One Connected Workflow From Implant Plan to Restoration.',
		'subheading'            => '',
		'intro'                 => "3DDX AI™ is integrated into a broader restorative-driven digital workflow. After approving your implant plan, you can continue with additional products for the same case rather than coordinating separate providers for each stage.\n\nDepending on your case requirements, available restorative services include:",
		'items'                 => $check_items( array( 'Custom healing abutments', 'Pickup crowns and bridges', 'Screw-retained crowns', 'Custom abutments', 'Cement-retained crowns', 'Essix Retainer or Flipper' ) ),
		'closing_text'          => '',
		'copy_button'           => seed_link( 'Explore Implant Restorations', home_url( '/implant-supported-restorations/' ) ),
		'copy_button_secondary' => seed_link( 'Explore Guided Surgery Solutions', home_url( '/guided-surgery-solutions/' ) ),
		'image'                 => seed_media( $f . 'restoration.jpg', 'Clinician reviewing a restoration design on screen' ),
		'video'                 => '',
		'corner_rounding'       => 'none',
	) + $band( 96, 0 ),
	array(
		'acf_fc_layout'        => 'cards_solutions-grid-section-with-icon',
		'badge'                => '',
		'title'                => 'Why Work With 3DDX AI™ Planning?',
		'highlight_first'      => 1,
		'two_line_titles'      => 0,
		'hug_text'             => 1,
		'first_row_min_height' => 294,
		'cards'                => array(
			array( 'icon' => $icon( 'clock-stopwatch' ), 'title' => 'AI Planning in Minutes', 'link' => '', 'description' => 'Accelerate the groundwork of implant planning with an AI-generated proposal that includes 3D visualization, nerve segmentation, virtual crowns, and proposed implant positions.' ),
			array( 'icon' => $icon( 'user-check-01' ), 'title' => 'A Dentist in the Loop', 'link' => '', 'description' => 'Every AI Planning case is validated by a 3DDX dentist, adding professional clinical oversight before the requesting doctor approves the plan.' ),
			array( 'icon' => $icon( 'users-03' ), 'title' => 'Final Decisions Stay With You', 'link' => '', 'description' => 'Review the proposal on your schedule, refine the plan, involve your patient, and decide when it is ready to proceed.' ),
			array( 'icon' => $icon( 'monitor-01' ), 'title' => 'Faster Surgical Guide Turnaround', 'link' => '', 'description' => 'Receive the digital guide design within two hours or a physical surgical guide in as little as two business days after plan approval.' ),
			array( 'icon' => $icon( 'transform' ), 'title' => 'Expert Support When Needed', 'link' => '', 'description' => 'Combine AI-generated planning with treatment planning team assistance or a live session with a 3DDX dentist.' ),
			array( 'icon' => $icon( 'trend-up-01' ), 'title' => 'Planning, Surgery & Restoration With One Partner', 'link' => '', 'description' => 'Move from AI-assisted planning into surgical guide production and compatible restorative services through the connected 3DDX workflow.' ),
		),
	) + $band( 96, 0 ),
	array(
		'acf_fc_layout'    => 'cards_cta-container',
		'layout_style'     => 'default',
		'badge_text'       => '',
		'title'            => '<span class="text-primary-500">Ready to Move Your Next Case Forward?</span>',
		'wide'             => 1,
		'medium'           => 0,
		'figma_padding'    => 0,
		'min_height'       => 437,
		'subheading'       => '',
		'description'      => "Start with an AI-generated implant plan in minutes. Benefit from dentist validation, retain control over the final clinical decisions, and move directly into prioritized surgical guide production.\n\n3DDX AI™ prepares. A 3DDX dentist validates. You decide before fabrication.",
		'text_color'       => 'light',
		'button'           => array( 'link' => seed_link( 'Start AI Planning', $connect ), 'style' => 'primary', 'icon' => 'none' ),
		'secondary_button' => array( 'link' => seed_link( 'Upload Scans for Guided Surgery', $connect ), 'style' => 'outline', 'icon' => 'none' ),
		'tertiary_button'  => array( 'link' => '', 'style' => 'outline', 'icon' => 'none' ),
		'bg_image'         => seed_media( 'batch3/guided-surgery/cta-bg.jpg' ),
		'corner_rounding'  => 'none',
	) + $band( 96, 96 ),
);

seed_page(
	'3ddx-ai-planning',
	'3DDX AI Planning',
	$rows,
	'3DDX AI™ Planning: AI Implant Plans With a Dentist in the Loop | 3DDX',
	'Generate an AI implant plan in minutes, validated by a 3DDX dentist and approved by you, then get a guide design in two hours or a physical guide in two business days.'
);
