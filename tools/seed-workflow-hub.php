<?php
/**
 * Seeds the "Workflow Hub" page (Batch 4 Learning Center, Figma 9123:52110, V2). Run with:
 *   docker cp tools/seed-lib.php threeddx_app:/tmp/ && docker cp tools/seed-workflow-hub.php threeddx_app:/tmp/
 *   docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/seed-workflow-hub.php
 * Idempotent: media are reused by source path, the page by slug.
 *
 * Only the two All-on-X videos have links in Figma; the 3DDX Connect and workflow tutorial videos show as
 * pictures until links are added. The PDF, "Get started now" and "Check More" buttons point at "#".
 * The tutorial covers are the Webinars & Articles covers (same Figma images and tints).
 */

require_once __DIR__ . '/seed-lib.php';

$f    = 'batch4/workflow-hub/';
$w    = 'batch4/webinars-articles/';
$band = fn( $top, $bottom ) => array( 'band_top' => $top, 'band_bottom' => $bottom );

$tutorial = fn( $file, $label, $title ) => array(
	'image'     => seed_media( $file, $title ),
	'presenter' => $label,
	'title'     => $title,
	'text'      => '',
	'topics'    => array(),
	'link'      => '',
);
$connect = fn( $n, $title ) => array(
	'image' => seed_media( $f . "connect-$n.jpg", $title ),
	'title' => $title,
	'link'  => '',
);

$rows = array(
	array(
		'acf_fc_layout'    => 'workflow_solution-hero',
		'design'           => 'batch3',
		'breadcrumbs'      => array(
			array( 'label' => 'Home', 'url' => home_url( '/' ) ),
			array( 'label' => 'Learning Center', 'url' => '' ),
			array( 'label' => 'Workflow Hub', 'url' => '' ),
		),
		'heading_line_1'   => 'Workflow Hub',
		'heading_line_2'   => '',
		'paragraphs'       => array(
			array( 'text' => 'Step-by-step guide by 3DDX in-house experts.' ),
			array( 'text' => 'Discover how digital workflows improve precision, efficiency, and patient satisfaction in modern implant dentistry.' ),
		),
		'lead_large'       => 0,
		'lead_box'         => 0,
		'full_bleed'       => 1,
		'photo_crop'       => 'cover',
		'glossy_header'    => 0,
		'button'           => array( 'link' => '', 'style' => 'primary', 'icon' => 'none' ),
		'secondary_button' => array( 'link' => '', 'style' => 'outline', 'icon' => 'none' ),
		'background_image' => seed_media( $f . 'hero.jpg', 'Digital dental workflow on screen' ),
		'corner_rounding'  => 'bottom',
		'min_height'       => 478,
	),
	array(
		'acf_fc_layout' => 'cards_workflow-guide',
		'heading'       => 'Master the 3DDX Digital Workflow for <span class="text-primary-500">Precise All-on-X Cases</span>',
		'points'        => array(
			array( 'text' => 'In this comprehensive walkthrough, you’ll learn how the 3DDX digital workflow optimizes All-on-X full-arch implant cases, from accurate data acquisition to the delivery of MagnetiX™ stackable surgical guides and a PMMA immediate prosthesis.' ),
			array( 'text' => 'Our expert-led approach emphasizes prosthetic-driven planning, leveraging CBCT scans, and intraoral scans to ensure optimal implant placement and efficient restoration.' ),
			array( 'text' => 'With the guidance of 3DDX’s in-house dentists and treatment planning team, you’ll gain insights into predictable full-arch rehabilitation, reducing chair time while enhancing long term success.' ),
		),
		'videos'        => array(
			array(
				'image'  => seed_media( $f . 'video-1.jpg', 'All-on-X workflow, step 1: data acquisition' ),
				'title'  => 'All-on-X workflow: data acquisition',
				'link'   => seed_link( 'All-on-X workflow: data acquisition', 'https://www.youtube.com/watch?v=ptrREBunB18' ),
				'button' => seed_link( 'Download PDF', '#' ),
			),
			array(
				'image'  => seed_media( $f . 'video-2.jpg', 'All-on-X workflow: bone leveling guide' ),
				'title'  => 'All-on-X workflow: bone leveling',
				'link'   => seed_link( 'All-on-X workflow: bone leveling', 'https://www.youtube.com/watch?v=kGu9_i4M5do' ),
				'button' => seed_link( 'Download PDF', '#' ),
			),
		),
		'cta_text'      => 'Join thousands of dentists who are already saving time and money by working with 3DDX',
		'cta_button'    => seed_link( 'Get started now', '#' ),
	) + $band( 96, 96 ),
	array(
		'acf_fc_layout' => 'cards_video-cards',
		'heading'       => 'Seamless Service Ordering via 3DDX Connect',
		'copy'          => "Simplify your digital journey with step-by-step video guides. From placing accurate orders to navigating essential workflows, 3DDX Connect Makes it Easy and Efficient\n\nEach video is built to maximize your digital experience – saving time, improving accuracy, and enhancing clinical outcomes.",
		'videos'        => array(
			$connect( 1, 'Fully Guided Case Order' ),
			$connect( 2, 'Add Account / Billing Details' ),
			$connect( 3, 'Radiology Report Order' ),
			$connect( 4, 'Submit an iSmile Case' ),
		),
		'button'        => seed_link( 'Check More', '#' ),
	) + $band( 96, 96 ),
	array(
		'acf_fc_layout' => 'cards_webinar-library',
		'heading'       => 'Workflow Videos',
		'intro'         => '',
		'white_band'    => 1,
		'show_pager'    => 0,
		'per_page'      => 6,
		'feature'       => array(
			'image'    => seed_media( $f . 'feature.jpg', 'Clear aligners and a syringe over a planning screen' ),
			'title'    => '3DDX AI™ Planning',
			'subtitle' => ' | Complete Step-by-Step Guide to Case Submission & Review',
			'link'     => '',
		),
		'topics'        => array(),
		'webinars'      => array(
			$tutorial( $w . 'webinar-1.jpg', 'Step-by-Step Tutorial', 'How to Create a Final Restoration Order on Your 3DDX Connect Account' ),
			$tutorial( $w . 'webinar-2.jpg', 'Step-by-Step Upload Tutorial', 'How to Create a Standalone Order VS Adding to an Existing Order' ),
			$tutorial( $w . 'webinar-3.jpg', 'Step-by-Step Upload Tutorial', 'How to Create a Temporary Restoration Order with 3DDX' ),
			$tutorial( $w . 'webinar-4.jpg', 'Step-by-Step Workflow', 'How to Submit an iSmile Case on 3DDX Connect' ),
			$tutorial( $w . 'webinar-5.jpg', 'Step-by-Step Workflow', 'How to Create a Radiology Report Order with 3DDX' ),
			$tutorial( $w . 'webinar-6.jpg', 'Step-by-Step Workflow', 'How to Create a Fully Guided Case Order on Your 3DDX Connect Account' ),
			$tutorial( $f . 'tutorial-7.jpg', 'Step-by-Step Upload Tutorial', 'How to Add Account/Billing Details on 3DDX Connect' ),
		),
	) + $band( 96, 96 ),
);

seed_page(
	'workflow-hub',
	'Workflow Hub',
	$rows,
	'Workflow Hub: Step-by-Step Digital Workflow Videos | 3DDX',
	'Step-by-step videos from 3DDX in-house experts: the All-on-X digital workflow, ordering through 3DDX Connect and case submission tutorials.'
);
