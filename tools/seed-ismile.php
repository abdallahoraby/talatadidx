<?php
/**
 * Seeds the "iSmile Clear Aligners" page (Batch 3, Figma 9123:46765). Run with:
 *   docker cp tools/seed-lib.php threeddx_app:/tmp/ && docker cp tools/seed-ismile.php threeddx_app:/tmp/
 *   docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/seed-ismile.php
 * Idempotent: media are reused by source path, the page by slug.
 *
 * Figma only gives the answer to the first FAQ. The next three answers are
 * drafted from this page's own copy; the last two wait on Aia's text.
 */

require_once __DIR__ . '/seed-lib.php';

$f       = 'batch3/ismile/';
$connect = 'https://3ddiagnostix.com/newconnect-ui/auth/sign-in';

$check_items = fn( $items ) => array_map( fn( $t ) => array( 'text' => $t ), $items );
$band        = fn( $top, $bottom ) => array( 'band_top' => $top, 'band_bottom' => $bottom );
$icon        = fn( $name ) => seed_media( 'batch3/ismile/icons/' . $name . '.svg' );

$rows = array(
	array(
		'acf_fc_layout'    => 'workflow_solution-hero',
		'design'           => 'batch3',
		'copy_width'       => 843,
		'min_height'       => 608,
		'breadcrumbs'      => array(
			array( 'label' => 'Home', 'url' => home_url( '/' ) ),
			array( 'label' => 'Solutions', 'url' => '' ),
			array( 'label' => 'iSmile Clear Aligners', 'url' => '' ),
		),
		'heading_line_1'   => 'Clear Path <span class="text-primary-600">to a Better Smile</span>',
		'heading_line_2'   => '',
		'paragraphs'       => array(
			array( 'text' => 'Orthodontist-planned clear aligners designed to make tooth movement simple, discreet, and digitally driven.' ),
			array( 'text' => 'iSmile combines digital treatment planning, orthodontist review, and precision-manufactured aligners to provide clinicians with a seamless workflow from data acquisition to treatment delivery.' ),
		),
		'lead_large'       => 0,
		'lead_box'         => 0,
		'full_bleed'       => 1,
		'photo_crop'       => 'cover',
		'glossy_header'    => 0,
		'button'           => array( 'link' => seed_link( 'Try iSmile Aligners now', $connect ), 'style' => 'primary', 'icon' => 'none' ),
		'secondary_button' => array( 'link' => seed_link( 'Schedule a DEMO', '#' ), 'style' => 'outline', 'icon' => 'none' ),
		'background_image' => seed_media( $f . 'hero.jpg', 'Stone dental model with a clear aligner' ),
		'corner_rounding'  => 'bottom',
	),
	array(
		'acf_fc_layout' => 'cards_split-lead',
		'badge'         => 'Clear Aligners, Designed by Orthodontists',
		'heading'       => 'A Simple Digital Workflow<br>for Clear Aligner<br>Treatment',
		'lead'          => "Every iSmile case begins with your patient's records and clinical objectives.",
		'body'          => "Submit an intraoral scan, STL file, or impressions of the upper and lower arches with a bite registration, and an iSmile orthodontist develops the proposed treatment plan. Once the plan is ready, you can review the case online, discuss, and approve the proposed tooth movements before production.\n\niSmile is compatible with almost all scanners in the market and also works with scans from virtually any intraoral scanner that can export STL files, giving practices flexibility without requiring a specific scanning system.",
		'image'         => seed_media( $f . 'intro.jpg', 'Clear aligner beside a stone dental model' ),
	) + $band( 96, 96 ),
	array(
		'acf_fc_layout' => 'workflow_route-steps',
		'design'        => 'batch3',
		'background'    => 'mist',
		'row_height'    => 403,
		'header_width'  => 900,
		'route_gap'     => 'loose',
		'badge'         => '',
		'heading'       => 'How the 3DDX iSmile<br>Workflow Works',
		'description'   => 'From the initial records to delivery, iSmile keeps treatment planning and aligner fabrication within one digital workflow.',
		'steps'         => array(
			array(
				'phase'       => 'Data Acquisition',
				'title'       => 'Submit Your Case',
				'description' => "Send an intraoral scan or STL file together with the patient's bite registration and relevant clinical information. You can submit scans directly from your existing intraoral scanner to the 3DDX Connect Portal, or send us physical impressions or diagnostic models.",
			),
			array(
				'phase'       => 'Digital Treatment Planning',
				'title'       => 'Orthodontist Treatment Planning',
				'description' => 'Your case is evaluated and planned by an iSmile orthodontist. The treatment plan maps the proposed tooth movements and stages the case from the initial position toward the final result.',
			),
			array(
				'phase'       => 'Online Review',
				'title'       => 'Review & Approve',
				'description' => 'Review the proposed treatment plan before production. You can discuss the plan with the iSmile team via an online review session, request changes when needed, and approve the final treatment sequence before the aligners are manufactured.',
			),
			array(
				'phase'       => 'Production',
				'title'       => 'Choose Your Delivery',
				'description' => 'Once the treatment plan is approved, choose the production pathway that fits your practice:',
				'list_items'  => $check_items( array( 'Digital Design :Receive production-ready aligner files for in-house manufacturing.', 'Complete Production : Let 3DDX fabricate, quality-control, and deliver the finished aligners based on the approved treatment sequence.' ) ),
			),
			array(
				'phase'       => '',
				'title'       => 'Delivery & Treatment',
				'description' => 'Receive the completed aligners and deliver them according to your clinical treatment protocol.',
				'finale'      => 1,
			),
		),
		'button'        => '',
	) + $band( 24, 96 ),
	array(
		'acf_fc_layout'    => 'cards_case-tiers',
		'layout_style'     => 'plans',
		'background_image' => seed_media( $f . 'plans.jpg' ),
		'badge'            => 'iSmile Plans to Suit All Needs',
		'heading'          => 'Choose the Treatment Option That Fits Your Case',
		'description'      => 'Whether you need a digital treatment plan, a limited number of aligners, or a comprehensive treatment option with refinements, iSmile offers flexible plans to match different clinical needs.',
		'tiers'            => array(
			array(
				'title'     => 'Design',
				'label'     => 'A digital planning option for clinicians who want the treatment plan and production-ready <br>STL files.',
				'points'    => $check_items( array( 'Designed by orthodontists', 'Planning fee included', 'Design and STL delivered the same day' ) ),
				'note_lead' => 'Ideal for:',
				'note'      => 'Practices that own a 3D Printer or clinicians who want to manage fabrication in-office.',
			),
			array(
				'title'      => 'Esthetic',
				'title_note' => '- Up to 10 aligners',
				'label'      => 'A limited treatment option for <br>selected cases requiring minor tooth movement.',
				'points'     => $check_items( array( 'Up to 10 aligners', 'Templates & retainers included', 'Planning fee included', 'No free refinement', 'Additional aligners: $25 each' ) ),
				'note_lead'  => 'Ideal for:',
				'note'       => 'Minor alignment, spacing, and esthetic cases.',
			),
			array(
				'title'      => 'SMART',
				'title_note' => '- Up to 30 aligners',
				'label'      => 'A comprehensive option for cases requiring more extensive tooth movement.',
				'points'     => $check_items( array( 'Up to 30 aligners', 'Templates & retainers included', 'Planning fee included', 'First Refinement planning for free.', 'Additional aligners: $25 each' ) ),
				'note_lead'  => 'Ideal for:',
				'note'       => 'Mild to moderate cases requiring a longer treatment sequence.',
			),
			array(
				'title'      => 'UNLIMITED',
				'title_note' => '- No Cap',
				'label'      => 'A comprehensive treatment option <br>for cases requiring extended <br>treatment and refinement.',
				'points'     => $check_items( array( 'Unlimited number of aligners', '2 free refinements over 5 years', 'Valid for 1 patient for 5 years' ) ),
				'note_lead'  => 'Ideal for:',
				'note'       => 'Cases requiring multiple stages of treatment or additional refinement over time.',
			),
		),
	) + $band( 24, 44 ),
	array(
		'acf_fc_layout' => 'cards_icon-list-split',
		'list_style'    => 'cards',
		'badge'         => '',
		'heading'       => 'More Than Straightening Teeth',
		'description'   => 'Clear aligner treatment can also become part of comprehensive restorative or implant planning cases.',
		'image'         => seed_media( $f . 'smile.jpg', 'Smiling patient holding a clear aligner' ),
		'items'         => array(
			array( 'icon' => $icon( 'layers' ), 'title' => 'Pre-Restorative Alignment', 'text' => 'Position teeth before veneers, crowns, or other restorative procedures to establish a more favorable starting position for a highly esthetic definitive treatment.' ),
			array( 'icon' => $icon( 'spacing' ), 'title' => 'Implant Space Optimization', 'text' => 'Create or refine the space and tooth position needed before implant placement.' ),
			array( 'icon' => $icon( 'face-smile' ), 'title' => 'Esthetic Alignment', 'text' => 'Address mild to moderate spacing, crowding, and alignment concerns while providing patients with a discreet, removable orthodontic appliance.' ),
			array( 'icon' => $icon( 'align-centre' ), 'title' => 'Standalone Orthodontic Treatment', 'text' => 'Use iSmile as a clear aligner solution for appropriate mild to moderate orthodontic cases to fix alignment and restore proper occlusal function.' ),
		),
	) + $band( 96, 96 ),
	array(
		'acf_fc_layout'        => 'cards_solutions-grid-section-with-icon',
		'badge'                => '',
		'title'                => 'Why Work With 3DDX iSmile?',
		'subtitle'             => 'Designed by Orthodontists. Built for Your Workflow.',
		'highlight_first'      => 1,
		'two_line_titles'      => 0,
		'hug_text'             => 1,
		'first_row_min_height' => 294,
		'cards'                => array(
			array( 'icon' => $icon( 'user-check' ), 'title' => 'Orthodontist-Planned Cases', 'link' => '', 'description' => 'Every treatment plan is developed by an iSmile orthodontist, providing professional orthodontic oversight throughout the planning process.' ),
			array( 'icon' => $icon( 'eye' ), 'title' => 'Review Before Production', 'link' => '', 'description' => 'Review, discuss, and approve the proposed treatment plan before your aligners are manufactured.' ),
			array( 'icon' => $icon( 'scan' ), 'title' => 'Scanner-Friendly Workflow', 'link' => '', 'description' => 'Use STL files from your existing intraoral scanner or provide physical impressions for digitization, giving you flexibility in how you capture patient records.' ),
			array( 'icon' => $icon( 'sliders' ), 'title' => 'Flexible Treatment Options', 'link' => '', 'description' => 'Choose from Design, Esthetic, SMART, and UNLIMITED plans based on the scope of treatment and level of treatment required.' ),
			array( 'icon' => $icon( 'diamond' ), 'title' => 'Premium Aligner Material', 'link' => '', 'description' => "Manufactured with a tri-layer material that's gentler on insertion, holds movement force longer, and stays clear and stain-resistant throughout treatment." ),
			array( 'icon' => $icon( 'users' ), 'title' => 'Support From the iSmile & 3DDX Teams', 'link' => '', 'description' => 'Access support throughout the case, from treatment planning and review through aligner production and delivery.' ),
		),
	) + $band( 96, 96 ),
	// V2 (Figma 10315:14441, client update 19 Nov): the FAQ is the shared Option B design (photo at the bottom left) and
	// a Schedule a Demo band with a Calendly-style picker follows it.
	array(
		'acf_fc_layout' => 'promo_faq',
		'head_width'    => 471,
		'image'         => seed_media( 'batch5/ismile/faq-visual.jpg' ),
		'eyebrow'       => 'Frequently asked',
		'heading'       => 'Common Questions From Practices Considering iSmile',
		'questions'     => array(
			array( 'question' => "What happens if I don't understand the treatment plan?", 'answer' => 'No problem! You can request a free online treatment plan review session with one of our orthodontists. During the session, our orthodontist will walk you through the case from start to finish, explain the treatment plan, and answer any questions you may have.' ),
			array( 'question' => 'Do I need a specific scanner to submit a case?', 'answer' => 'No. iSmile works with scans from virtually any intraoral scanner that can export STL files. You can also send physical impressions or diagnostic models.' ),
			array( 'question' => 'Who actually plans my case — is it automated?', 'answer' => 'Your case is evaluated and planned by an iSmile orthodontist, and you review and approve the treatment plan before production.' ),
			array( 'question' => "What's the difference between Digital Design and Complete Production?", 'answer' => 'With Digital Design, you receive production-ready aligner files for in-house manufacturing. With Complete Production, 3DDX fabricates, quality-controls, and delivers the finished aligners based on the approved treatment sequence.' ),
			array( 'question' => 'Who owns iSmile?', 'answer' => 'Answer to be confirmed.' ),
			array( 'question' => 'If a refinement is needed, do I need to remove attachments before taking new scans or impressions?', 'answer' => 'Answer to be confirmed.' ),
		),
		'offer_groups'  => array(),
	) + $band( 60, 60 ),
	array(
		'acf_fc_layout'  => 'cards_demo-booking',
		'heading'        => 'Schedule a Demo.',
		'subheading'     => 'Receive a Complimentary First Treatment Plan',
		'text'           => "See how iSmile Aligners' clinical workflow, in-house orthodontic support, and doctor portal can help grow your aligner cases — with faster turnaround times and fewer refinements.",
		'session_title'  => "In this 30-minute session, we'll cover:",
		'session_items'  => "How iSmile's in-house ortho team supports your treatment planning
Our clinical-grade workflow and fine-tuning process
A walkthrough of the doctor portal
Your complimentary first treatment plan, prepared for a real case from your practice",
		'note'           => "If you have a case you'd like reviewed, bring it along and we'll show you exactly how it works. If not, that's perfectly fine—we'll still walk you through a live demo.",
		'calendar_title' => 'Select a Date & Time',
		'duration'       => '30 min',
		'time_zone'      => 'Eastern Time (US & Canada)',
		'time_slots'     => "9:00am
10:30am
12:00pm
2:30pm
4:00pm",
		'calendly_url'   => '',
	) + $band( 112, 112 ),
	array(
		'acf_fc_layout'    => 'cards_cta-container',
		'layout_style'     => 'default',
		'badge_text'       => '',
		'title'            => '<span class="text-primary-500">Ready to Start an iSmile Case?</span>',
		'wide'             => 1,
		'medium'           => 0,
		'figma_padding'    => 0,
		'min_height'       => 493,
		'subheading'       => '',
		'description'      => "Give your patients a clear, discreet approach to orthodontic treatment while keeping the planning process simple for your practice.\n\nWhether you are treating a standalone alignment case or preparing a patient for restorative or implant treatment, iSmile provides an orthodontist-planned digital workflow from treatment planning through aligner fabrication.",
		'text_color'       => 'light',
		'button'           => array( 'link' => seed_link( 'Start an iSmile Case', $connect ), 'style' => 'primary', 'icon' => 'none' ),
		'secondary_button' => array( 'link' => '', 'style' => 'outline', 'icon' => 'none' ),
		'tertiary_button'  => array( 'link' => '', 'style' => 'outline', 'icon' => 'none' ),
		'bg_image'         => seed_media( 'batch3/guided-surgery/cta-bg.jpg' ),
		'corner_rounding'  => 'none',
	) + $band( 96, 96 ),
);

seed_page(
	'ismile-clear-aligners',
	'iSmile Clear Aligners',
	$rows,
	'iSmile Clear Aligners: Orthodontist-Planned Aligners | 3DDX',
	'Orthodontist-planned clear aligners with online plan review, four treatment plans, and a choice of production-ready files or finished aligners from 3DDX.'
);
