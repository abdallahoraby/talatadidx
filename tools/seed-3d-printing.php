<?php
/**
 * Seeds the "3D Printing Solutions" page (Batch 4; redesigned 2026-11-25 to Figma 9123:50674: SprintRay and Shining 3D bands with logo, autoplay video and light cards). Run with:
 *   docker cp tools/seed-lib.php threeddx_app:/tmp/ && docker cp tools/seed-3d-printing.php threeddx_app:/tmp/
 *   docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/seed-3d-printing.php
 * Idempotent: media are reused by source path, the page by slug.
 *
 * Figma still shows "Product Name" on most product cards; those are kept as placeholders.
 */

require_once __DIR__ . '/seed-lib.php';

$f    = 'batch4/3d-printing/';
$band = fn( $top, $bottom ) => array( 'band_top' => $top, 'band_bottom' => $bottom );
$prod = fn( $file, $name, $alt ) => array( 'image' => seed_media( $f . $file, $alt ), 'name' => $name, 'link' => '' );

$rows = array(
	array(
		'acf_fc_layout'    => 'workflow_solution-hero',
		'design'           => 'batch3',
		'breadcrumbs'      => array(
			array( 'label' => 'Home', 'url' => home_url( '/' ) ),
			array( 'label' => 'Products', 'url' => home_url( '/equipment-solutions/' ) ),
			array( 'label' => '3D Printing Solutions', 'url' => '' ),
		),
		'heading_line_1'   => 'Bring Digital Dentistry',
		'heading_line_2'   => '<span class="text-primary-500">Into Production.</span>',
		'paragraphs'       => array(
			array( 'text' => 'Explore dental 3D printing solutions, from printers and post-processing equipment to a wide range of compatible printing materials, find the tools you need to build an in-office digital manufacturing workflow around your clinical applications.' ),
		),
		'lead_large'       => 0,
		'lead_box'         => 0,
		'full_bleed'       => 1,
		'photo_crop'       => 'cover',
		'glossy_header'    => 0,
		'button'           => array( 'link' => seed_link( 'Shop 3D Printing Solutions', '#' ), 'style' => 'primary', 'icon' => 'none' ),
		'secondary_button' => array( 'link' => '', 'style' => 'outline', 'icon' => 'none' ),
		'background_image' => seed_media( $f . 'hero.jpg', 'Dental 3D printers, post-processing units and resins' ),
		'corner_rounding'  => 'bottom',
	),
	array(
		'acf_fc_layout' => 'cards_brand-catalog',
		'design'        => 'sprint',
		'badge'         => '',
		'logo'          => seed_media( $f . 'sprintray-logo.png', 'SprintRay' ),
		'video_url'     => 'https://sprintray.com/wp-content/uploads/2026/08/Restore-10-sec-cutdown-no-audio.mp4',
		'video_poster'  => seed_media( $f . 'sprintray-video-poster.png', 'SprintRay Midas Restore' ),
		'heading'       => 'A Complete Ecosystem for In-Office Dental 3D Printing.',
		'intro'         => "SprintRay brings together dental 3D printers, post-processing equipment, and application-specific resins to support digital manufacturing in your practice.\n\nExplore solutions for applications ranging from surgical guides and dental models to splints, dentures, and restorative production using compatible printers and material combinations.",
		'groups'        => array(
			array(
				'title'         => '3D Printers',
				'text'          => "Explore SprintRay's dental 3D printing lineup, spanning the versatile Pro Series for precision and multi-case production to the latest NanoPrint printers designed for compact, one-patient-at-a-time workflows. The range supports applications from surgical guides and dental models to a variety of restorative applications.\n\nAt the forefront of chairside restorative innovation, SprintRay Midas uses Digital Press Stereolithography (DPS) technology to enable on-demand fabrication of definitive restorations, including crowns, veneers, inlays, onlays, and bridges.",
				'header_button' => seed_link( 'Shop All 3D Printers', '#' ),
				'button'        => seed_link( 'Shop SprintRay Printers', '#' ),
				'arrow'         => 'none',
				'round_images'  => 0,
				'products'      => array(
					$prod( 'sr-pro-series.jpg', 'Pro Series', 'SprintRay Pro Series 3D printer' ),
					$prod( 'sr-nanoprint.jpg', 'NanoPrint', 'SprintRay NanoPrint 3D printer' ),
					$prod( 'sr-midas.jpg', 'Midas', 'SprintRay Midas 3D printer' ),
				),
			),
			array(
				'title'         => 'Post-Processing',
				'text'          => 'Explore SprintRay washing and curing units designed to complete the post-print workflow. Choose compatible equipment to support the processing requirements of your selected printer and resin.',
				'header_button' => '',
				'button'        => seed_link( 'Shop SprintRay Wash & Cure Units', '#' ),
				'arrow'         => 'none',
				'round_images'  => 0,
				'products'      => array(
					$prod( 'sr-wash-1.jpg', 'Product Name', 'SprintRay wash and cure unit' ),
					$prod( 'sr-wash-2.jpg', 'Product Name', 'SprintRay wash and cure unit' ),
					$prod( 'sr-wash-3.jpg', 'Product Name', 'SprintRay wash and cure unit' ),
				),
			),
			array(
				'title'         => 'Resins',
				'text'          => "Browse SprintRay's range of dental resins, including materials for surgical guides, dental models, splints, dentures, and all restorative applications. Available indications, shades, and material properties vary by resin.",
				'header_button' => '',
				'button'        => seed_link( 'Shop SprintRay Resins', '#' ),
				'arrow'         => 'both',
				'round_images'  => 1,
				'products'      => array(
					$prod( 'sr-resin-1.jpg', 'Product Name', 'SprintRay resin bottle' ),
					$prod( 'sr-resin-2.jpg', 'Product Name', 'SprintRay resin bottle' ),
					$prod( 'sr-resin-3.jpg', 'Product Name', 'SprintRay resin bottle' ),
				),
			),
		),
		'button'        => '',
	) + $band( 64, 64 ),
	array(
		'acf_fc_layout' => 'cards_brand-catalog',
		'design'        => 'shine',
		'badge'         => '',
		'logo'          => seed_media( $f . 'shining-logo.png', 'Shining 3D Dental' ),
		'video_url'     => 'https://www.shining3ddental.com/hubfs/website-S3D-dental/videos/3.%203D%20Print/L4D%20K/new%20L4k%20banner.mp4',
		'video_poster'  => seed_media( $f . 'shining-video-poster.png', 'Shining 3D AccuFab-L4D' ),
		'heading'       => 'Practical Printing Solutions for Digital Dentistry.',
		'intro'         => "Explore Shining 3D's dental 3D printing ecosystem, bringing together printing equipment, post-processing units, and compatible materials to support a range of digital dentistry applications.\n\nWhether you're introducing 3D printing into your practice or expanding your production capabilities, explore the available solutions through 3DDX.",
		'groups'        => array(
			array(
				'title'    => '3D Printers',
				'text'     => "Explore Shining 3D's dental 3D printing portfolio, from the AccuFab-L4D and AccuFab-CEL to the high-performance AccuFab-F1 and the compact AccuFab-Aris.\n\nThe lineup also includes the innovative Ceramix-Nano, a capsule-based printer using Adaptive Pneumatic Stereolithography (APS) technology with integrated curing for chairside production of definitive crowns, veneers, inlays, onlays, and bridges. Together, these solutions support a range of digital dentistry workflows, from dental models and surgical guides to specialized restorative production.",
				'button'   => seed_link( 'Shop Shining 3D Printers', '#' ),
				'arrow'    => 'next',
				'products' => array(
					$prod( 's3-accufab-l4d.jpg', 'AccuFab-L4D', 'Shining 3D AccuFab-L4D printer' ),
					$prod( 's3-accufab-cel.jpg', 'AccuFab-CEL', 'Shining 3D AccuFab-CEL printer' ),
				),
			),
			array(
				'title'    => 'Post-Processing',
				'text'     => "Complete your printing workflow with compatible washing and curing equipment.\n\nExplore solutions designed to support the post-processing requirements of Shining 3D printed parts and materials.",
				'button'   => seed_link( 'Shop Shining 3D Post-Processing', '#' ),
				'arrow'    => 'prev',
				'products' => array(
					$prod( 's3-post-1.jpg', 'Product Name', 'Shining 3D post-processing unit' ),
					$prod( 's3-post-2.jpg', 'Product Name', 'Shining 3D post-processing unit' ),
				),
			),
			array(
				'title'    => 'Resins',
				'text'     => "Explore ShiningDent resins and other available printing materials for supported dental applications.\n\nSelect materials according to the intended indication and compatibility with your printer and post-processing workflow.",
				'button'   => seed_link( 'Shop Shining 3D Resins', '#' ),
				'arrow'    => 'next',
				'products' => array(
					$prod( 's3-resin-1.jpg', 'Product Name', 'Shining 3D resin' ),
					$prod( 's3-resin-2.jpg', 'Product Name', 'Shining 3D resin' ),
				),
			),
		),
		'button'        => seed_link( 'Shop All Shining 3D Products', '#' ),
	) + $band( 0, 64 ),
	array(
		'acf_fc_layout' => 'cards_support-grid',
		'card_style'    => 'photo',
		'card_height'   => 516,
		'heading'       => 'More Than Printing Equipment. A Partner in Your Workflow.',
		'intro'         => 'Choosing the right technology is just the beginning. At 3DDX, we help you get started with equipment setup, practical training, and ongoing technical support after your purchase, so you can integrate 3D printing into your practice with greater confidence.',
		'cards'         => array(
			array( 'photo' => seed_media( $f . 'svc-setup.jpg', 'Technician setting up a dental 3D printer' ), 'title' => 'Equipment Setup', 'text' => 'Get help preparing your printing system and integrating the equipment into your workflow.', 'link' => '' ),
			array( 'photo' => seed_media( $f . 'svc-training.jpg', 'Training session on a dental 3D printer' ), 'title' => 'Training & Onboarding', 'text' => 'Build confidence with guidance on operating your equipment and establishing your printing workflow.', 'link' => '' ),
			array( 'photo' => seed_media( $f . 'svc-design.jpg', 'Digital design of a dental restoration' ), 'title' => 'Digital Design Services', 'text' => 'Our digital design services help turn your clinical records into production-ready digital files for supported dental applications.', 'link' => seed_link( 'Explore Digital Design Services', home_url( '/digital-design-services/' ) ) ),
			array( 'photo' => seed_media( $f . 'svc-support.jpg', 'Technical support agent with a headset' ), 'title' => 'After-Sales Technical Support', 'text' => 'Access technical assistance when questions or challenges arise as you use your system.', 'link' => seed_link( 'Contact Technical Support', '#' ) ),
		),
	) + $band( 60, 60 ),
	array(
		'acf_fc_layout'    => 'cards_cta-container',
		'layout_style'     => 'default',
		'badge_text'       => '',
		'title'            => 'Build Your In-Office Printing<br><span class="text-primary-500">Workflow With 3DDX</span>',
		'wide'             => 1,
		'medium'           => 0,
		'figma_padding'    => 0,
		'min_height'       => 551,
		'subheading'       => '',
		'description'      => 'From selecting your first printer to expanding your material and post-processing options, explore the 3D Printing Solutions that best fit your practice.',
		'text_color'       => 'light',
		'button'           => array( 'link' => seed_link( 'Shop 3D Printing Solutions', '#' ), 'style' => 'primary', 'icon' => 'none' ),
		'secondary_button' => array( 'link' => seed_link( 'Contact Us', '#' ), 'style' => 'outline', 'icon' => 'none' ),
		'tertiary_button'  => array( 'link' => '', 'style' => 'outline', 'icon' => 'none' ),
		'bg_image'         => seed_media( $f . 'cta-bg.jpg' ),
		'corner_rounding'  => 'none',
	) + $band( 36, 36 ),
);

seed_page(
	'3d-printing-solutions',
	'3D Printing Solutions',
	$rows,
	'3D Printing Solutions: SprintRay & Shining 3D Printers, Post-Processing & Resins | 3DDX',
	'In-office dental 3D printing from SprintRay and Shining 3D: printers, wash and cure units and resins, with setup, training and technical support from 3DDX.'
);
