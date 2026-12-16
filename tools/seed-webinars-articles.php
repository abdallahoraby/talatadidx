<?php
/**
 * Seeds the "Webinars & Articles" page (Batch 4 Learning Center, Figma 9123:51871). Run with:
 *   docker cp tools/seed-lib.php threeddx_app:/tmp/ && docker cp tools/seed-webinars-articles.php threeddx_app:/tmp/
 *   docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/seed-webinars-articles.php
 * Idempotent: media are reused by source path, the page by slug.
 *
 * Figma gives no video links for the webinars and no article pages yet, so the cards show as pictures and the
 * article links and the YouTube button point at "#" until those exist. Webinar topics are a first guess from each title.
 */

require_once __DIR__ . '/seed-lib.php';

$f    = 'batch4/webinars-articles/';
$band = fn( $top, $bottom ) => array( 'band_top' => $top, 'band_bottom' => $bottom );

$webinar = fn( $n, $presenter, $title, $text, $topics ) => array(
	'image'     => seed_media( $f . "webinar-$n.jpg", $title ),
	'presenter' => $presenter,
	'title'     => $title,
	'text'      => $text,
	'topics'    => array_values( array_filter( array_map( 'trim', explode( ',', $topics ) ) ) ),
	'link'      => '',
);
$article = fn( $n, $title, $badge = '' ) => array(
	'image' => seed_media( $f . "article-$n.jpg", $title ),
	'badge' => $badge,
	'title' => $title,
	'link'  => seed_link( 'Explore more', '#' ),
);

$rows = array(
	array(
		'acf_fc_layout'    => 'workflow_solution-hero',
		'design'           => 'batch3',
		'breadcrumbs'      => array(
			array( 'label' => 'Home', 'url' => home_url( '/' ) ),
			array( 'label' => 'Learning Center', 'url' => '' ),
			array( 'label' => 'Webinars & Articles', 'url' => '' ),
		),
		'heading_line_1'   => 'Webinars & Articles',
		'heading_line_2'   => '',
		'paragraphs'       => array(),
		'lead_large'       => 0,
		'lead_box'         => 0,
		'full_bleed'       => 1,
		'photo_crop'       => 'cover',
		'glossy_header'    => 0,
		'button'           => array( 'link' => '', 'style' => 'primary', 'icon' => 'none' ),
		'secondary_button' => array( 'link' => '', 'style' => 'outline', 'icon' => 'none' ),
		'background_image' => seed_media( $f . 'hero.jpg', 'Dentist watching a recorded webinar on a laptop' ),
		'corner_rounding'  => 'bottom',
		'padding_top'      => 219,
		'min_height'       => 478,
	),
	array(
		'acf_fc_layout' => 'cards_featured-videos',
		'heading'       => 'Featured',
		'videos'        => array(
			array(
				'image'      => seed_media( $f . 'featured-1.jpg', 'Dr. Michael A. Pikos' ),
				'cover_text' => '',
				'eyebrow'    => '',
				'title'      => 'Fully Guided Digital Surgical & Restorative Full-Arch Reconstruction',
				'text'       => 'This recorded webinar features Dr. Michael A. Pikos presenting the fundamentals of guided full-arch reconstruction, including digital planning principles, guided surgical workflows, and restorative coordination to support predictable and efficient full-arch implant outcomes',
				'link'       => '',
			),
			array(
				'image'      => seed_media( $f . 'featured-2.jpg', 'Dr. Jonathan Misch' ),
				'cover_text' => '', // The current picture (attachment 1522) has the title baked in, like card 1.
				'eyebrow'    => '3DDX & Misch – Recorded Session · Dr. Jonathan Misch, DDS, MS',
				'title'      => 'Beyond the PROS Concepts: Achieving Optimal Tissue Stability with Socket Shielding and Surgical Guides',
				'text'       => 'Combining implant design principles with advanced surgical techniques for long-term esthetic success.',
				'link'       => '',
			),
		),
	) + $band( 96, 96 ),
	array(
		'acf_fc_layout' => 'cards_webinar-library',
		'heading'       => 'Previous Webinars',
		'intro'         => 'Catch up on our previously recorded sessions and subscribe to our YouTube channel',
		'per_page'      => 6,
		'topics'        => array(
			array( 'name' => 'Full-Arch & All-on-X' ),
			array( 'name' => 'Guided Surgery' ),
			array( 'name' => 'CBCT Treatment Planning' ),
			array( 'name' => 'Digital Dentistry' ),
		),
		'webinars'      => array(
			$webinar( 1, 'Dr. Michael Pikos', 'Fully Guided Digital Surgical & Restorative Full-Arch Reconstruction', 'Fully Guided full-arch reconstruction, including digital planning principles, guided surgical workflows, and restorative coordination to support predictable and efficient full-arch implant outcomes', 'Full-Arch & All-on-X, Guided Surgery' ),
			$webinar( 2, 'Dr. Jonathan Misch, DDS, MS', 'Beyond the PROS Concepts: Achieving Optimal Tissue Stability with Socket Shielding and Surgical Guides', 'Combining implant design principles with advanced surgical techniques for long-term esthetic success', 'Guided Surgery' ),
			$webinar( 3, 'Dr. Ahmed Safwat, BDS', 'Understanding the MagnetiX™ Design Technology', 'Join Dr. Hisham Barakat & Dr. Ahmed Safwat in this recorded session introducing the MagnetiX™ design technology and benefits, the clinical procedure steps with/without GFMR and getting familiar with the different case scenarios and accordingly the case requirements, treatment plan, and guide components.', 'Full-Arch & All-on-X, Digital Dentistry' ),
			$webinar( 4, 'Dr. Ahmed Safwat, BDS', 'Full-Arch Computer Guided Implant Planning', 'Join Dr. Ahmed Safwat in this Intermediate-level session as he explains the process of treatment planning for edentulous cases using computer-guided implant planning software.', 'Full-Arch & All-on-X, CBCT Treatment Planning' ),
			$webinar( 5, 'Dr. Hisham Barakat, DDS, MAGD, DABOI, FAAID & Dr. Shadi Hassan, BDS', 'Introduction to Surgical Guides and Implant Case Planning', 'In this beginner level webinar, Dr Barakat introduces us to the basics of computer-guided surgery and surgical guide design and explains the principles of successful implant planning.', 'Guided Surgery, CBCT Treatment Planning' ),
			$webinar( 6, 'Dr. Shadi Hassan, BDS', 'Computer Guided Implant Treatment Planning', 'Get a complete tour of the digital planning tools in 3DDX implant planning software and step-by-step walk through of how to plan a first case.', 'CBCT Treatment Planning, Digital Dentistry' ),
		),
	) + $band( 56, 96 ),
	array(
		'acf_fc_layout' => 'cards_article-grid',
		'heading'       => 'Articles',
		'intro'         => 'Insights & Innovations in Digital Implantology & Full-Arch Restoration',
		'articles'      => array(
			$article( 1, 'How Photogrammetry Is Transforming Full-Arch Implant Workflows with 3DDX', 'Featured' ),
			$article( 2, 'What Is a Stackable Surgical Guide and When Do You Need One?' ),
			$article( 3, 'All-on-X: A Complete Guide to Full Arch Guided Surgery' ),
			$article( 4, 'Full Arch Zirconia vs. Acrylic Hybrids: What Dentists Need to Know' ),
			$article( 5, 'Top 5 Freehand Implant Mistakes and How to Avoid Them with Guided Surgery' ),
			$article( 6, 'Surgical Guides: The Key to Predictable Implant Success' ),
			$article( 7, 'All-on-X vs All-on-4: Key Differences in Full-Arch Implantology' ),
			$article( 8, 'Why Full Arch Zirconia Restorations Are the Gold Standard in Dentistry' ),
			$article( 9, 'How Radiology Reports Enhance Diagnostic Accuracy' ),
		),
	) + $band( 96, 96 ),
	array(
		'acf_fc_layout'    => 'cards_cta-container',
		'layout_style'     => 'default',
		'badge_text'       => '',
		'title'            => "Looking for more webinars and \neducational video content?",
		'wide'             => 1,
		'medium'           => 0,
		'figma_padding'    => 0,
		'min_height'       => 0,
		'subheading'       => '',
		'description'      => 'Check out our YouTube channel and subscribe to stay updated whenever we upload new ones.',
		'text_color'       => 'light',
		'button'           => array( 'link' => seed_link( 'Check It Out', '#' ), 'style' => 'primary', 'icon' => 'none' ),
		'secondary_button' => array( 'link' => '', 'style' => 'outline', 'icon' => 'none' ),
		'tertiary_button'  => array( 'link' => '', 'style' => 'outline', 'icon' => 'none' ),
		'bg_image'         => seed_media( $f . 'cta-bg.jpg' ),
		'corner_rounding'  => 'none',
	) + $band( 0, 96 ),
);

seed_page(
	'webinars-articles',
	'Webinars & Articles',
	$rows,
	'Webinars & Articles: Recorded Sessions and Insights | 3DDX',
	'Recorded 3DDX webinars on guided surgery, full-arch planning and digital dentistry, plus articles on digital implantology and full-arch restoration.'
);
