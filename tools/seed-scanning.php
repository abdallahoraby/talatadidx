<?php
/**
 * Seeds the "Scanning Solutions" page (Batch 4, Figma 9123:50130). Run with:
 *   docker cp tools/seed-lib.php threeddx_app:/tmp/ && docker cp tools/seed-scanning.php threeddx_app:/tmp/
 *   docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/seed-scanning.php
 * Idempotent: media are reused by source path, the page by slug.
 *
 * Built like the Batch 3 pages: a stack of full-width bands, each with its Figma padding.
 */

require_once __DIR__ . '/seed-lib.php';

$f     = 'batch4/scanning/';
$icons = 'batch4/icons/';
$band  = fn( $top, $bottom ) => array( 'band_top' => $top, 'band_bottom' => $bottom );

$product = fn( $image, $alt, $title, $tagline, $text, $link ) => array(
	'image'   => seed_media( $f . $image, $alt ),
	'title'   => $title,
	'tagline' => $tagline,
	'text'    => $text,
	'link'    => seed_link( $link, '#' ),
);

$rows = array(
	array(
		'acf_fc_layout'    => 'workflow_solution-hero',
		'design'           => 'batch3',
		'breadcrumbs'      => array(
			array( 'label' => 'Home', 'url' => home_url( '/' ) ),
			array( 'label' => 'Products', 'url' => home_url( '/equipment-solutions/' ) ),
			array( 'label' => 'Scanning Solutions', 'url' => '' ),
		),
		'heading_line_1'   => 'Capture More. Connect Your',
		'heading_line_2'   => '<span class="text-primary-500">Digital Workflow.</span>',
		'paragraphs'       => array(
			array( 'text' => 'Explore digital scanning solutions, from facial scanning and smile analysis to intraoral data acquisition and specialized full-arch implant workflows.' ),
			array( 'text' => "Whether you're expanding your digital capabilities or upgrading your existing equipment, find the scanning technology that fits your practice." ),
		),
		'lead_large'       => 0,
		'lead_box'         => 0,
		'full_bleed'       => 1,
		'photo_crop'       => 'cover',
		'glossy_header'    => 0,
		'button'           => array( 'link' => seed_link( 'Shop Scanning Solutions', '#' ), 'style' => 'primary', 'icon' => 'none' ),
		'secondary_button' => array( 'link' => '', 'style' => 'outline', 'icon' => 'none' ),
		'background_image' => seed_media( $f . 'hero.jpg', 'Intraoral scanner beside a dental model' ),
		'corner_rounding'  => 'bottom',
	),
	array(
		'acf_fc_layout' => 'cards_product-showcase',
		'logo'          => seed_media( $f . 'logo-shining3d.png', 'Shining 3D Dental' ),
		'heading'       => 'Find the Right Intraoral Scanner for Your Practice.',
		'intro'         => "From everyday digital impressions to specialized full-arch implant workflows, the Shining 3D intraoral scanner lineup offers options for different clinical applications and practice needs.\n\nExplore the range below to compare scanning solutions, identify the right fit for your workflow, and access product details.",
		'subheading'    => 'Shining 3D Intraoral Scanners',
		'featured'      => array(
			'image'   => seed_media( $f . 'featured-aoralscan-elite.png', 'Aoralscan Elite with a full-arch implant model' ),
			'title'   => 'Aoralscan Elite (Wired & Wireless)',
			'tagline' => 'Intraoral Photogrammetry for Full-Arch Implant Workflows',
			'text'    => 'Aoralscan Elite stands apart from conventional intraoral scanning options with its 2-in-1 intraoral photogrammetry (IPG) technology. Designed for full-arch implant workflows, it supports the digital capture of implant positions with the extremely high accuracy required for passive fitting full-arch implant restorations.',
			'button'  => seed_link( 'Shop Aoralscan Elite', '#' ),
		),
		'products'      => array(
			$product( 'aoralscan-elf.png', 'Aoralscan Elf intraoral scanner', 'Aoralscan Elf', 'Compact Digital Scanning', 'A compact entry-level intraoral scanner for practices looking to incorporate digital impressions into their daily clinical workflows.', 'Shop Aoralscan Elf' ),
			$product( 'aoralscan-3.png', 'Aoralscan 3 scanning a dental model', 'Aoralscan 3', 'Digital Impressions for Everyday Dentistry', 'A practical option for incorporating digital impressions into restorative and general dentistry workflows.', 'Shop Aoralscan 3' ),
			$product( 'aoralscan-3-wireless.png', 'Aoralscan 3 Wireless', 'Aoralscan 3 Wireless', 'Wireless Scanning Flexibility', 'A wireless intraoral scanning option for practices looking for greater portability during digital data acquisition.', 'Shop Aoralscan 3 Wireless' ),
		),
	) + $band( 64, 64 ),
	array(
		'acf_fc_layout'      => 'cards_feature-band',
		'badge'              => 'Shining 3D MetiSmile',
		'heading'            => 'Bring Facial Scanning Into Digital Dentistry.',
		'text'               => "Extend your digital workflow beyond dentition with the Shining 3D MetiSmile facial scanner. Capture 3D facial data to support facially driven treatment planning, smile design, and patient communication.\n\nWhen combined with intraoral scans and other compatible digital records, facial scanning can help connect the patient's facial appearance with the planned restorative outcome.",
		'button'             => seed_link( 'Shop MetiSmile', '#' ),
		'image'              => seed_media( $f . 'metismile-bg.png' ),
		'capabilities_label' => 'Key Capabilities',
		'capabilities'       => array(
			array( 'title' => "3D Facial\nCapture",'text' => 'Capture detailed facial data for digital treatment planning.' ),
			array( 'title' => 'Smile Design Integration', 'text' => 'Combine facial scans with compatible digital records to support facially driven prosthetic planning.' ),
			array( 'title' => 'Patient Communication', 'text' => 'Help patients visualize proposed treatment outcomes and communicate smile-design concepts.' ),
		),
	) + $band( 96, 96 ),
	array(
		'acf_fc_layout' => 'cards_support-grid',
		'heading'       => 'More Than Scanning Equipment. Continuous Support for Your Workflow.',
		'intro'         => 'Getting the right scanner is only the beginning. 3DDX helps you integrate digital scanning into your practice with equipment guidance, workflow training, chairside assistance for full-arch implant cases, and digital design services.',
		'cards'         => array(
			array( 'icon' => seed_media( $icons . 'settings.svg' ), 'title' => 'Equipment Setup & Training', 'text' => 'Get guidance to help you set up your scanning equipment, understand its operation, and integrate it into your clinical workflow.', 'link' => '' ),
			array( 'icon' => seed_media( $icons . 'users-check.svg' ), 'title' => 'Chairside Assistance', 'text' => 'Our chairside assistance service can help with Aoralscan Elite IPG data acquisition for immediate provisionalization and final-conversion workflows.', 'link' => seed_link( 'Explore Chairside Assistance', home_url( '/chairside-assistance/' ) ) ),
			array( 'icon' => seed_media( $icons . 'pen-tool.svg' ), 'title' => 'Digital Design Services', 'text' => 'Turn your digital records into production-ready files with design support for a range of dental applications.', 'link' => seed_link( 'Explore Digital Design Services', home_url( '/digital-design-services/' ) ) ),
			array( 'icon' => seed_media( $icons . 'headphones.svg' ), 'title' => 'Ongoing Technical Support', 'text' => 'Access technical assistance when questions or challenges arise as you use your scanning equipment.', 'link' => '' ),
		),
	) + $band( 60, 60 ),
	array(
		'acf_fc_layout'    => 'cards_cta-container',
		'layout_style'     => 'default',
		'badge_text'       => '',
		'title'            => 'Find Your Scanning Solution<br><span class="text-primary-500">With 3DDX</span>',
		'wide'             => 1,
		'medium'           => 0,
		'figma_padding'    => 0,
		'min_height'       => 551,
		'subheading'       => '',
		'description'      => "From facial scanning to intraoral data acquisition and specialized full-arch implant capture, explore equipment designed to support your digital dentistry workflow.\n\nBrowse the available products, compare the options, and choose the technology that aligns with your clinical needs.",
		'text_color'       => 'light',
		'button'           => array( 'link' => seed_link( 'Shop Scanning Products', '#' ), 'style' => 'primary', 'icon' => 'none' ),
		'secondary_button' => array( 'link' => seed_link( 'Consult Before Purchase', '#' ), 'style' => 'outline', 'icon' => 'none' ),
		'tertiary_button'  => array( 'link' => '', 'style' => 'outline', 'icon' => 'none' ),
		'bg_image'         => seed_media( $f . 'cta-bg.jpg' ),
		'corner_rounding'  => 'none',
	) + $band( 0, 96 ),
);

seed_page(
	'scanning-solutions',
	'Scanning Solutions',
	$rows,
	'Scanning Solutions: Intraoral & Facial Scanners | 3DDX',
	'Shining 3D intraoral scanners, from the Aoralscan Elite with intraoral photogrammetry to the Aoralscan Elf and Aoralscan 3, plus the MetiSmile facial scanner, with setup, training and chairside support from 3DDX.'
);
