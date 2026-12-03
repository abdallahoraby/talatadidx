<?php
/**
 * Seeds the "3DDX Guided Surgery Kits" page (Batch 4, Figma 9123:50280). Run with:
 *   docker cp tools/seed-lib.php threeddx_app:/tmp/ && docker cp tools/seed-guided-surgery-kits.php threeddx_app:/tmp/
 *   docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/seed-guided-surgery-kits.php
 * Idempotent: media are reused by source path, the page by slug.
 */

require_once __DIR__ . '/seed-lib.php';

$f     = 'batch4/guided-surgery-kits/';
$icons = 'batch4/icons/';
$band  = fn( $top, $bottom ) => array( 'band_top' => $top, 'band_bottom' => $bottom );
$pairs = fn( $list ) => array_map( fn( $p ) => array( 'title' => $p[0], 'text' => $p[1] ), $list );

$rows = array(
	array(
		'acf_fc_layout'    => 'workflow_solution-hero',
		'design'           => 'batch3',
		'breadcrumbs'      => array(
			array( 'label' => 'Home', 'url' => home_url( '/' ) ),
			array( 'label' => 'Products', 'url' => home_url( '/equipment-solutions/' ) ),
			array( 'label' => '3DDX Guided Surgery Kits', 'url' => '' ),
		),
		'heading_line_1'   => 'Engineered for Access,',
		'heading_line_2'   => '<span class="text-primary-500">Efficiency &amp; Compatibility.</span>',
		'paragraphs'       => array(
			array( 'text' => 'The 3DDX Side-Opening and Tapered Side-Opening Kits are keyed guided surgery systems designed to support guided osteotomy preparation. Both kits feature color-coded drills for organization and guided fixation pins for optimum guide stability where needed. Our side-opening sleeves provide better accessibility in posterior sites.' ),
		),
		'lead_large'       => 0,
		'lead_box'         => 0,
		'full_bleed'       => 1,
		'photo_crop'       => 'cover',
		'glossy_header'    => 0,
		'button'           => array( 'link' => seed_link( 'Shop 3DDX Kits', '#' ), 'style' => 'primary', 'icon' => 'none' ),
		'secondary_button' => array( 'link' => '', 'style' => 'outline', 'icon' => 'none' ),
		'background_image' => seed_media( $f . 'hero.jpg', 'Both 3DDX guided surgery kits with their drills, sleeves and fixation components' ),
		'corner_rounding'  => 'bottom',
	),
	array(
		'acf_fc_layout' => 'cards_kit-features',
		'image'         => seed_media( $f . 'kit-components.png', 'Shared kit components: drills, keys and sleeves' ),
		'notes_title'   => 'Important Clinical Notes',
		'notes'         => $pairs( array(
			array( 'Final Shaping Drill', "Use the final shaping drill supplied in your implant provider's surgical kit, depending on bone density and implant taper design." ),
			array( 'Implant Placement Control', '3DDX kit-compatible guides do not provide implant placement control.' ),
			array( '4.2 mm Drill Compatibility', 'The 4.2 mm drill fits directly into the regular sleeve but is not compatible with the side-opening sleeve.' ),
		) ),
		'badge'         => 'Kit Components & Clinical Considerations',
		'heading'       => 'One System. Shared Features.',
		'intro'         => 'Both kits include the following components and features:',
		'items'         => $pairs( array(
			array( '30 Drills', 'A range of drill diameters from a 2.0 mm pilot drill to a 4.2 mm shaping drill, with lengths ranging from 15 mm to extra-long 28 mm drills to accommodate all surgical scenarios.' ),
			array( 'Two Double-Sided Keys', 'Included for use with the first four drill diameters.' ),
			array( 'Side-Opening Sleeve System', 'Designed to help improve access in posterior sites where vertical space is limited.' ),
			array( 'Fixation Components', 'Four fixation pins and two guided fixation drills are included to support guide stability where prescribed.' ),
			array( 'Tissue Punch', 'For surgical site access in flapless procedures, allowing for more conservative treatment.' ),
		) ),
	) + $band( 64, 64 ),
	array(
		'acf_fc_layout' => 'cards_feature-band',
		'design'        => 'choice',
		'heading'       => 'Choose Your Guided Surgery Kit',
		'text'          => 'Select the configuration that best fits your preferred drilling approach.',
		'image'         => seed_media( $f . 'choice-bg.png' ),
		'capabilities'  => array(
			array(
				'title'   => '3DDX Straight guided Kit',
				'tagline' => 'Straight Drills. Keyed Guidance. Improved Access.',
				'text'    => 'The straight drills kit is more suitable for parallel-walled implants or tissue-level implants, and in delayed implant placement cases.',
				'button'  => seed_link( 'Shop the Straight guided Kit', '#' ),
				'accent'  => 0,
			),
			array(
				'title'   => '3DDX Tapered guided Kit',
				'tagline' => 'Tapered Drills. More Confidence for Immediacy.',
				'text'    => 'Designed for clinicians who prefer tapered instrumentation to achieve higher initial stability in immediate implantation cases.',
				'button'  => seed_link( 'Shop the Tapered guided Kit', '#' ),
				'accent'  => 1,
			),
		),
	) + $band( 96, 96 ),
	array(
		'acf_fc_layout' => 'cards_support-grid',
		'card_style'    => 'stacked',
		'image'         => seed_media( $f . 'sleeves-closeup.png', 'Close-up of regular and side-opening sleeves with an implant' ),
		'heading'       => 'Designed Around the Demands of Guided Surgery',
		'intro'         => "Guided implant surgery requires instrumentation that supports a clear drilling sequence while accommodating the access challenges encountered chairside.\n\n3DDX Guided Surgery Kits combine keyed instrumentation and side-opening sleeve design to support guided drilling workflows, compatible with all implant systems.",
		'cards'         => array(
			array( 'icon' => seed_media( $icons . 'target.svg' ), 'title' => 'More Room Where Access Is Limited', 'text' => 'Side-opening sleeves provide additional maneuvering room when working in posterior regions or cases with limited vertical space.', 'link' => '' ),
			array( 'icon' => seed_media( $icons . 'layers-three.svg' ), 'title' => 'Organized Instrumentation', 'text' => 'Color-coded and clearly labeled components help clinicians identify the appropriate drills by length and diameter throughout the drilling sequence. Our drills range from 2.0 mm pilot drill to 4.2 mm shaping drill and from 15 mm drills to extra-long 28 mm drills.', 'link' => '' ),
			array( 'icon' => seed_media( $icons . 'puzzle-piece.svg' ), 'title' => 'Same Kit, Multiple Compatibility Options', 'text' => 'Surgical guides can be designed for the full guided drilling workflow, via our regular and side-opening sleeves, or for the initial pilot drilling only using our Pilot Long-Stop Drills.', 'link' => '' ),
			array( 'icon' => seed_media( $icons . 'check-verified.svg' ), 'title' => 'Depth Guided, No Guesswork', 'text' => 'All our drills, including fixation drills, have a physical stopper to guide the osteotomy depth accurately as planned, no need to visualize laser-etched markers.', 'link' => '' ),
		),
	) + $band( 96, 96 ),
	array(
		'acf_fc_layout'        => 'cards_solutions-grid-section-with-icon',
		'badge'                => '',
		'title'                => 'Why Work With 3DDX Guided<br>Surgery Kits?',
		'highlight_first'      => 1,
		'two_line_titles'      => 0,
		'hug_text'             => 1,
		'first_row_min_height' => 294,
		'other_rows_min_height' => 272,
		'cards'                => array(
			array( 'icon' => seed_media( $icons . 'target.svg' ), 'title' => 'Improved Posterior Access', 'link' => '', 'description' => 'Side-opening sleeves help accommodate restricted vertical access in posterior sites.' ),
			array( 'icon' => seed_media( $icons . 'check-verified.svg' ), 'title' => 'Keyed Guided Surgery System', 'link' => '', 'description' => 'Both kit configurations use a keyed system designed for maximum accuracy and efficiency.' ),
			array( 'icon' => seed_media( $icons . 'sliders.svg' ), 'title' => 'Versatile Drill Geometry', 'link' => '', 'description' => 'Choose the instrumentation configuration that fits your preferred drilling protocol, whether straight or tapered.' ),
			array( 'icon' => seed_media( $icons . 'puzzle-piece.svg' ), 'title' => 'Integrated Guide Fixation Components', 'link' => '', 'description' => 'Each kit includes four fixation pins and two guided fixation drills for optimum guide stabilization where needed.' ),
			array( 'icon' => seed_media( $icons . 'layers-three.svg' ), 'title' => 'Flexible Guide Configuration', 'link' => '', 'description' => 'Order a pilot drill guide or a fully guided sequence guide depending on the case requirements and your personal preference.' ),
			array( 'icon' => seed_media( $icons . 'link.svg' ), 'title' => 'Connected Digital Workflow', 'link' => '', 'description' => 'Coordinate your surgical guide requirements with 3DDX implant planning and guided surgery solutions.' ),
		),
	) + $band( 96, 56 ),
	array(
		'acf_fc_layout'    => 'cards_cta-container',
		'layout_style'     => 'default',
		'badge_text'       => '',
		'title'            => 'Complete Your Guided Surgery<br><span class="text-primary-500">Workflow With 3DDX</span>',
		'wide'             => 1,
		'medium'           => 0,
		'figma_padding'    => 0,
		'min_height'       => 551,
		'subheading'       => '',
		'description'      => 'From implant planning and guide design to guided surgery instrumentation, 3DDX helps connect the digital and clinical stages of implant treatment.',
		'text_color'       => 'light',
		'button'           => array( 'link' => seed_link( 'Shop 3DDX Kits', '#' ), 'style' => 'primary', 'icon' => 'none' ),
		'secondary_button' => array( 'link' => seed_link( 'Explore Guided Surgery Solutions', home_url( '/guided-surgery-solutions/' ) ), 'style' => 'outline', 'icon' => 'none' ),
		'tertiary_button'  => array( 'link' => '', 'style' => 'outline', 'icon' => 'none' ),
		'tags'             => array( array( 'text' => '3DDX Kits' ), array( 'text' => '3DDX Sleeves' ), array( 'text' => 'Implant Planning' ), array( 'text' => 'Surgical Guides' ) ),
		'bg_image'         => seed_media( $f . 'cta-bg.jpg' ),
		'corner_rounding'  => 'none',
	) + $band( 0, 96 ),
);

seed_page(
	'guided-surgery-kits',
	'3DDX Guided Surgery Kits',
	$rows,
	'3DDX Guided Surgery Kits: Straight & Tapered Side-Opening Kits | 3DDX',
	'Keyed guided surgery kits with color-coded drills, side-opening sleeves and guided fixation pins, in straight and tapered configurations, compatible with all implant systems.'
);
