<?php
/**
 * Seeds the "Education Hub" page (Batch 4 Learning Center, Figma 9123:51141). Run with:
 *   docker cp tools/seed-lib.php threeddx_app:/tmp/ && docker cp tools/seed-education-hub.php threeddx_app:/tmp/
 *   docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/seed-education-hub.php
 * Idempotent: media are reused by source path, the page by slug.
 *
 * The CEO videos are placeholders in Figma (no links yet), so they show as pictures until links are added.
 */

require_once __DIR__ . '/seed-lib.php';

$f     = 'batch4/education-hub/';
$band  = fn( $top, $bottom ) => array( 'band_top' => $top, 'band_bottom' => $bottom );
$video = fn( $file, $alt, $title, $id = '', $meta = '' ) => array(
	'image' => seed_media( $f . $file, $alt ),
	'title' => $title,
	'meta'  => $meta,
	'link'  => $id ? seed_link( $title, 'https://youtu.be/' . $id ) : '',
);

$rows = array(
	array(
		'acf_fc_layout'    => 'workflow_solution-hero',
		'design'           => 'batch3',
		'breadcrumbs'      => array(
			array( 'label' => 'Home', 'url' => home_url( '/' ) ),
			array( 'label' => 'Learning Center', 'url' => '' ),
			array( 'label' => 'Education Hub', 'url' => '' ),
		),
		'heading_line_1'   => 'Education Hub',
		'heading_line_2'   => '',
		'paragraphs'       => array(
			array( 'text' => 'Clinical insights from 3DDX in-house experts.' ),
			array( 'text' => 'Explore short educational videos and real case studies that break down guided surgery, full-arch planning, and digital workflows, so you tackle every case with confidence.' ),
		),
		'lead_large'       => 0,
		'lead_box'         => 0,
		'full_bleed'       => 1,
		'photo_crop'       => 'cover',
		'glossy_header'    => 0,
		'button'           => array( 'link' => '', 'style' => 'primary', 'icon' => 'none' ),
		'secondary_button' => array( 'link' => '', 'style' => 'outline', 'icon' => 'none' ),
		'background_image' => seed_media( $f . 'hero.jpg', 'Dentist reviewing a digital treatment plan' ),
		'corner_rounding'  => 'bottom',
		'min_height'       => 556,
	),
	array(
		'acf_fc_layout' => 'cards_video-gallery',
		'layout'        => 'bento',
		'heading'       => 'Educational Videos',
		'intro'         => '',
		'videos'        => array(
			$video( 'edu-1.jpg', 'Full-arch zirconia restoration on implants', 'The Complete Restorative Journey for Full-Arch Implants | From AOX Surgery to Final Zirconia', 'zr6TX9EcINg' ),
			$video( 'edu-2.jpg', 'Digital treatment planning on screen', 'From A Scan to A Plan | 3DDX Step-by-Step Treatment Planning Guide', 'ptrREBunB18' ),
			$video( 'edu-3.jpg', 'OPTISPLINT records for an All-on-X case', 'Utilizing OPTISPLINT® for All-on-X Restoration Records (GFMP – FMP) | 3DDX Digital Workflow', 'lgNsYmKIYXE' ),
			$video( 'edu-4.jpg', 'Aoralscan Elite intraoral scanner', 'Shining 3D’s Aoralscan Elite & 3DDX’s Digital Workflow For Immediate All-on-X Temporization', 'fR-ICZ-JwJw' ),
			$video( 'edu-5.jpg', 'Single implant surgical guide', 'Single Implant Planning Masterclass | Surgical Guide & Screw-Retained Restoration Workflow', 'teFwA2WYmiM' ),
		),
	) + $band( 96, 96 ),
	array(
		'acf_fc_layout' => 'cards_video-gallery',
		'layout'        => 'cinematic',
		'heading'       => 'Case Study Videos',
		'intro'         => '',
		'videos'        => array(
			$video( 'case-1.jpg', 'MAGNETiX full-arch reconstruction', 'MAGNETiX™ GFMR Fully Guided Digital Surgical & Restorative Full-Arch Reconstruction', 'wcBaLkRhegU' ),
			$video( 'case-2.jpg', 'Stackable guides and photogrammetry for full-arch implants', 'CAD, GUIDES, & PHOTOGRAMMETRY | Digital-Driven Stackable Workflow for Full-Arch Implant Success', 'BuSQ2FZU7Sk' ),
		),
	) + $band( 96, 96 ),
	array(
		'acf_fc_layout' => 'cards_video-gallery',
		'layout'        => 'reels',
		'heading'       => 'CEO Videos',
		'intro'         => 'Gain more insight on recent advances in digital dentistry, how to benefit from 3DDX’s workflow and the most common pitfalls in digital dentistry with <strong>Khaled Al Saeed</strong> our CEO.',
		'videos'        => array(
			$video( 'ceo-1.jpg', 'Khaled Al Saeed, CEO of 3DDX', 'Recent advances in digital dentistry', '', 'Khaled Al Saeed · CEO, 3DDX' ),
			$video( 'ceo-2.jpg', 'Full-arch guide and dentures', 'How to benefit from 3DDX’s workflow', '', 'Khaled Al Saeed · CEO' ),
			$video( 'ceo-3.jpg', 'Digital dentistry case', 'Common pitfalls in digital dentistry', '', 'Khaled Al Saeed · CEO' ),
			$video( 'ceo-4.jpg', 'Khaled Al Saeed, CEO of 3DDX', '[Video title]', '', 'Khaled Al Saeed · CEO' ),
		),
	) + $band( 96, 96 ),
);

seed_page(
	'education-hub',
	'Education Hub',
	$rows,
	'Education Hub: Clinical Videos & Case Studies | 3DDX',
	'Short educational videos and real case studies from 3DDX in-house experts on guided surgery, full-arch planning and digital dental workflows.'
);
