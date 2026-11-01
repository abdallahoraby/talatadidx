<?php
/**
 * Seeds the "Mobile Lab Support" page (Batch 3, Figma 9123:47048). Run with:
 *   docker cp tools/seed-lib.php threeddx_app:/tmp/ && docker cp tools/seed-mobile-lab.php threeddx_app:/tmp/
 *   docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/seed-mobile-lab.php
 * Idempotent: media are reused by source path, the page by slug.
 */

require_once __DIR__ . '/seed-lib.php';

$f       = 'batch3/mobile-lab/';
$connect = 'https://3ddiagnostix.com/newconnect-ui/auth/sign-in';

$check_items = fn( $items ) => array_map( fn( $t ) => array( 'text' => $t ), $items );
$band        = fn( $top, $bottom ) => array( 'band_top' => $top, 'band_bottom' => $bottom );
$icon        = fn( $name ) => seed_media( 'batch3/mobile-lab/icons/' . $name . '.svg' );

$rows = array(
	array(
		'acf_fc_layout'    => 'workflow_solution-hero',
		'design'           => 'batch3',
		'breadcrumbs'      => array(
			array( 'label' => 'Home', 'url' => home_url( '/' ) ),
			array( 'label' => 'Solutions', 'url' => '' ),
			array( 'label' => 'Mobile Lab Support', 'url' => '' ),
		),
		'heading_line_1'   => 'Advanced Digital Workflows,',
		'heading_line_2'   => '<span class="text-primary-600">Delivered Chairside.</span>',
		'paragraphs'       => array(
			array( 'text' => 'On-site scanning, digital workflow support, and in-office production delivered directly to your practice by the 3DDX Mobile Lab team.' ),
			array( 'text' => 'Designed for same-day full-arch implant rehabilitation cases, our mobile lab brings the equipment and technical expertise needed to capture, validate, and advance your digital workflow without delays caused by outsourced fabrication and shipping.' ),
			array( 'text' => 'Service Area: Available for practices located within approximately a 5-hour driving distance from our Boston, MA laboratory.' ),
		),
		'lead_large'       => 0,
		'lead_box'         => 0,
		'full_bleed'       => 1,
		'photo_crop'       => 'cover',
		'glossy_header'    => 0,
		'button'           => array( 'link' => seed_link( 'Request Mobile Lab Support', '#' ), 'style' => 'primary', 'icon' => 'none' ),
		'secondary_button' => array( 'link' => '', 'style' => 'outline', 'icon' => 'none' ),
		'background_image' => seed_media( $f . 'hero.jpg', 'Digital dental equipment set up in a practice' ),
		'corner_rounding'  => 'bottom',
	),
	array(
		'acf_fc_layout'   => 'cards_workflow-deliver',
		'heading'         => 'Mobile Lab for Same-Day Full-Arch Restorations',
		'text'            => "The 3DDX Mobile Lab brings advanced digital capture, validation, and on-site provisional fabrication directly to your practice, helping you deliver same-day provisional restorations for full-arch implant rehabilitation.\n\nWhether you use our guided MagnetiX™ GFMP workflow or proceed with Freehand FMP, 3DDX supports the digital steps needed to move from implant placement to provisional delivery.",
		'image'           => seed_media( $f . 'mobile-lab.jpg', 'The 3DDX Mobile Lab working in a practice' ),
		'workflows'       => array(
			array( 'title' => 'Guided Surgery | MagnetiX™ GFMP (Guided Full Mouth Photogrammetry)', 'text' => 'Support your guided full-arch workflow, using MagnetiX™ stackable guides, followed by on-site implant position capture, digital data validation, and provisional restoration fabrication.' ),
			array( 'title' => 'Freehand Surgery | FMP (Full Mouth Photogrammetry)', 'text' => 'Proceed with freehand implant placement while accessing the same on-site digital capture, validation, and provisional restoration fabrication workflow.' ),
		),
		'deliver_heading' => 'What We <span class="text-primary-500">Deliver</span>',
		'steps'           => array(
			array(
				'title'  => '1. On-Site Digital Capture',
				'text'   => 'Capture implant positions and restorative records using the appropriate technology for the case, including:',
				'points' => $check_items( array( '3DDX AOX Kit', 'Shining 3D Elite Intraoral Photogrammetry (IPG)', 'Optisplint' ) ),
			),
			array(
				'title' => '2. Data Validation',
				'text'  => 'Verify the captured implant positions and restorative records before proceeding to restoration design.',
			),
			array(
				'title' => '3. Provisional Design & Printing',
				'text'  => 'Use the validated digital records to support the design and on-site 3D printing of a screw-retained temporary full-arch restoration.',
			),
			array(
				'title' => '4. Same-Day Provisional Delivery',
				'text'  => 'Our team handles the post-processing of the printed provisional chairside, and hands you a finished and polished restoration ready for delivery.',
				'tags'  => $check_items( array( 'Surgery', 'Digital Capture', 'Data Validation', 'Restoration Design', 'On-Site 3D Printing', 'Same-Day Provisional Delivery' ) ),
			),
		),
	) + $band( 96, 96 ),
	array(
		'acf_fc_layout'        => 'cards_solutions-grid-section-with-icon',
		'badge'                => '',
		'title'                => 'Why Work With 3DDX Mobile Lab Support?',
		'highlight_first'      => 1,
		'two_line_titles'      => 0,
		'hug_text'             => 1,
		'first_row_min_height' => 294,
		'cards'                => array(
			array( 'icon' => $icon( 'clock-fast-forward' ), 'title' => 'Same-day Delivery', 'link' => '', 'description' => 'Coordinate data capture, design, and provisional workflows when treatment requires efficient progression from surgery to restoration.' ),
			array( 'icon' => $icon( 'cpu-chip-01' ), 'title' => 'Advanced Digital Capabilities On-Site', 'link' => '', 'description' => 'Bring precise data capture, digital workflow support, and production capabilities directly into your practice.' ),
			array( 'icon' => $icon( 'lightning-01' ), 'title' => 'Less Workflow Disruption', 'link' => '', 'description' => 'Keep critical stages of the case moving without sending the patient or digital workflow to multiple locations.' ),
			array( 'icon' => $icon( 'activity' ), 'title' => 'Real-Time Data Validation', 'link' => '', 'description' => 'Capture and verify critical digital records on site, while the patient and clinical team are still available.' ),
			array( 'icon' => $icon( 'tool-02' ), 'title' => 'Experienced Technical Support', 'link' => '', 'description' => 'Leverage the potential of the 3DDX team during complex digital workflows rather than managing advanced equipment and data capture alone.' ),
			array( 'icon' => $icon( 'coins-stacked-01' ), 'title' => 'Advanced Infrastructure Without Capital Investment', 'link' => '', 'description' => 'Access specialized digital equipment and workflow capabilities without purchasing and maintaining every system required for complex cases.' ),
		),
	) + $band( 96, 96 ),
	array(
		'acf_fc_layout' => 'cards_split-lead',
		'variant'       => 'tint',
		'badge'         => 'Built Around Your Practice. Within Our Service Area.',
		'heading'       => 'Mobile Support Where You Need It.',
		'lead'          => "The 3DDX Mobile Lab is available for practices located within approximately a 5-hour driving distance from our Boston, MA laboratory.

Before scheduling, our team will coordinate the case requirements, clinical workflow, equipment, and on-site support needed for your visit.",
		'body'          => '',
		'image'         => seed_media( $f . 'service-area.jpg', 'The 3DDX team supporting a case on site' ),
	) + $band( 96, 96 ),
	array(
		'acf_fc_layout'    => 'cards_cta-container',
		'layout_style'     => 'default',
		'badge_text'       => '',
		'title'            => '<span class="text-primary-500">Ready to Bring the 3DDX Workflow to Your Practice?</span>',
		'wide'             => 1,
		'medium'           => 0,
		'figma_padding'    => 0,
		'min_height'       => 551,
		'subheading'       => '',
		'description'      => "Whether you're planning a full-arch case, coordinating immediate provisionalization, or need advanced digital data capture on site, the 3DDX Mobile Lab brings the technology and technical support directly to your practice.\n\nPlan the workflow with our team, coordinate the visit, and let 3DDX support the critical digital stages on site.",
		'text_color'       => 'light',
		'button'           => array( 'link' => seed_link( 'Request Mobile Lab Support', '#' ), 'style' => 'primary', 'icon' => 'none' ),
		'secondary_button' => array( 'link' => seed_link( 'Schedule a Mobile Lab Visit', '#' ), 'style' => 'outline', 'icon' => 'none' ),
		'tertiary_button'  => array( 'link' => '', 'style' => 'outline', 'icon' => 'none' ),
		'bg_image'         => seed_media( 'batch3/guided-surgery/cta-bg.jpg' ),
		'corner_rounding'  => 'none',
	) + $band( 96, 96 ),
);

seed_page(
	'mobile-lab-support',
	'Mobile Lab Support',
	$rows,
	'Mobile Lab Support: Same-Day Full-Arch Workflows On Site | 3DDX',
	'The 3DDX Mobile Lab brings digital capture, data validation and on-site provisional printing to your practice for same-day full-arch restorations.'
);
