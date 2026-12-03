<?php
/**
 * Seeds the "Digital Design Services" page (Batch 3, Figma 9123:47470). Run with:
 *   docker cp tools/seed-lib.php threeddx_app:/tmp/ && docker cp tools/seed-digital-design.php threeddx_app:/tmp/
 *   docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/seed-digital-design.php
 * Idempotent: media are reused by source path, the page by slug.
 */

require_once __DIR__ . '/seed-lib.php';

$f       = 'batch3/digital-design/';
$connect = 'https://3ddiagnostix.com/newconnect-ui/auth/sign-in';

$check_items = fn( $items ) => array_map( fn( $t ) => array( 'text' => $t ), $items );
$band        = fn( $top, $bottom ) => array( 'band_top' => $top, 'band_bottom' => $bottom );
$icon        = fn( $name ) => seed_media( 'batch3/digital-design/icons/' . $name . '.svg' );

$rows = array(
	array(
		'acf_fc_layout'    => 'workflow_solution-hero',
		'design'           => 'batch3',
		'breadcrumbs'      => array(
			array( 'label' => 'Home', 'url' => home_url( '/' ) ),
			array( 'label' => 'Solutions', 'url' => '' ),
			array( 'label' => 'Digital Design Services', 'url' => '' ),
		),
		'heading_line_1'   => 'Your Digital Design Partner.',
		'heading_line_2'   => '<span class="text-primary-500">From Data Acquisition to <br>Production-Ready Files.</span>',
		'paragraphs'       => array(
			array( 'text' => 'Expert-led dental design services for dental practices and laboratories with in-office manufacturing capabilities.' ),
			array( 'text' => 'From crowns and dentures to implant planning, surgical guides, orthodontic appliances, and anatomical models, 3DDX transforms your patient records and clinical requirements into production-ready digital designs.' ),
		),
		'tags'             => $check_items( array( 'Digital case submission', '3DDX design', 'Doctor review', 'Production-ready files', 'In-house manufacturing' ) ),
		'lead_large'       => 0,
		'lead_box'         => 0,
		'full_bleed'       => 1,
		'photo_crop'       => 'cover',
		'glossy_header'    => 0,
		'button'           => array( 'link' => seed_link( 'Start a Digital Design Case', $connect ), 'style' => 'primary', 'icon' => 'none' ),
		'secondary_button' => array( 'link' => '', 'style' => 'outline', 'icon' => 'none' ),
		'background_image' => seed_media( $f . 'hero.jpg', 'Printed dental models on a build plate' ),
		'corner_rounding'  => 'bottom',
	),
	array(
		'acf_fc_layout'   => 'cards_checklist-feature',
		'design'          => 'batch3',
		'media_align'     => 'stretch',
		'copy_bottom'     => 50,
		'copy_width'      => 600,
		'badge'           => 'Digital Design Support for Your Entire Workflow',
		'heading'         => 'We Do The Design, You Manufacture',
		'subheading'      => '',
		'intro'           => "If you already have the equipment and workflow to manufacture dental products in-office, 3DDX can provide the digital design expertise to support your production.\n\nOur team works from your patient records, clinical prescription, and design requirements to create production-ready digital files for restorative, implant, orthodontic, and anatomical applications.\n\nWhether you need a single crown, a complete denture, a surgical guide, or a complex full-arch design, you can use 3DDX as an extension of your digital design team while keeping manufacturing in your own hands.",
		'items'           => array(),
		'closing_text'    => '',
		'image'           => seed_media( $f . 'intro.jpg', 'Clinician designing a restoration on a computer' ),
		'video'           => '',
		'corner_rounding' => 'none',
	) + $band( 68, 68 ),
	array(
		'acf_fc_layout' => 'cards_services-accordion',
		'badge'         => 'Explore 3DDX Digital Design Services',
		'heading'       => 'One Design Partner. Multiple Applications.',
		'items'         => array(
			array(
				'icon'         => $icon( 'layers' ),
				'title'        => 'Crowns, Bridges & Removables',
				'text'         => 'Digital designs for tooth-supported restorations and removable prosthetics, prepared for your preferred in-office or laboratory manufacturing workflow.',
				'image'        => seed_media( $f . 'acc-crowns.jpg', 'Crowns and a bridge on dark dies' ),
				'list_heading' => 'Available Designs:',
				'points'       => $check_items( array( 'Custom healing abutments', 'Custom implant abutments', 'Implant crowns and bridges', 'Crowns and bridges on natural teeth', 'Digital smile designs', 'Diagnostic wax-ups', 'Custom trays', 'Complete dentures', 'Partial dentures' ) ),
			),
			array(
				'icon'         => $icon( 'target' ),
				'title'        => 'Implant Planning, Guides & Full-arch Restorations',
				'text'         => 'A complete range of digital design services supporting implant treatment—from treatment planning and surgical guides to temporary and definitive full-arch restorations.',
				'image'        => seed_media( $f . 'acc-implant.jpg', 'Implant-supported full-arch design' ),
				'list_heading' => 'Available Designs:',
				'points'       => $check_items( array( 'Quadrant treatment plans by a dentist (1-3 sites)', 'Full-arch treatment plans by a dentist (4+ sites)', 'Implant plan replication / review by a dentist', 'Surgical guides (Teeth, Bone, or Soft-tissue supported)', 'MagnetiX™ surgical and bone reduction guides', 'Full-arch Design (PMMA only - MagnetiX adapted)', 'MagnetiX™ GFMR full-arch guided restoration', 'Temporary full-arch PMMA designs', 'Final full-arch restoration (from photogrammetry / scanbodies)', 'Implant analog models', 'Gingivectomy guides (including diagnostic wax-up)' ) ),
			),
			array(
				'icon'         => $icon( 'cube' ),
				'title'        => 'Anatomical Models',
				'text'         => 'Digital anatomical model designs created from patient records for clinical planning, treatment preparation, education, and case communication.',
				'image'        => seed_media( $f . 'acc-models.jpg', 'Anatomical dental model' ),
				'list_heading' => 'Available Designs:',
				'points'       => $check_items( array( 'Quadrant biomodels — multi-mask', 'Full-arch biomodels — multi-mask', 'Quadrant biomodels — single mask', 'Full-arch biomodels — single mask' ) ),
				'note'         => 'Multi-mask models can incorporate available anatomical structures including teeth, bone, existing implants, nerve canals, and sinuses. Single-mask models are designed as one 3D rendering of the CBCT scans without structure segmentation.',
			),
			array(
				'icon'         => $icon( 'face-smile' ),
				'title'        => 'Orthodontic Treatments & Appliances',
				'text'         => 'Digital design services for orthodontic treatment and removable appliances that can be manufactured through your existing workflow.',
				'image'        => seed_media( $f . 'acc-ortho.jpg', 'Clear aligner on a dental model' ),
				'list_heading' => 'Available Designs:',
				'points'       => $check_items( array( 'Clear aligner treatment planning', 'Sequential aligner models', 'Night guards', 'Occlusal guards', 'Retainers', 'Bleaching tray models' ) ),
			),
			array(
				'icon'         => $icon( 'file-check' ),
				'title'        => 'Production-Ready Digital Files',
				'text'         => 'Once your design is complete, 3DDX can prepare the files for direct integration into your manufacturing workflow.',
				'image'        => seed_media( $f . 'acc-files.jpg', 'Printed models on a build plate' ),
				'list_heading' => 'Available Services:',
				'points'       => $check_items( array( '3D-printing-ready sliced files', 'Milling-ready nested files' ) ),
			),
		),
	) + $band( 0, 68 ),
	array(
		'acf_fc_layout' => 'workflow_route-steps',
		'design'        => 'batch3',
		'card_style'    => 'rounded',
		'background'    => 'fade',
		'row_height'    => 507,
		'header_width'  => 900,
		'route_gap'     => 'loose',
		'badge'         => '',
		'heading'       => 'How the 3DDX Digital Design Workflow Works',
		'description'   => 'From your patient records to a production-ready file, 3DDX works as an extension of your existing digital workflow.',
		'steps'         => array(
			array(
				'phase'       => 'Patient Records',
				'title'       => 'Submit Your Case',
				'title_min_height' => 34,
				'description' => "Upload the patient's digital records through the 3DDX Portal and provide your clinical prescription and design requirements.\nDepending on the case, the records include:",
				'list_items'  => $check_items( array( 'Intraoral scans and bite records', 'CBCT scans', 'Clinical Photographs', 'Existing prosthetic information', 'Clinical instructions' ) ),
			),
			array(
				'phase'       => 'Digital Design',
				'title'       => 'Our Team Creates the Design',
				'title_min_height' => 37,
				'min_height'  => 296,
				'description' => 'Our digital design team develops the requested product according to your clinical requirements and intended manufacturing workflow. For applicable cases, our clinical team can also review the design to help ensure that the proposed restoration, appliance, treatment plan, or surgical guide aligns with the intended treatment.',
			),
			array(
				'phase'       => 'Review',
				'title'       => 'Review & Refine',
				'title_min_height' => 34,
				'description' => 'Review the completed design before manufacturing. If changes are needed, communicate your modifications to the 3DDX team and finalize the design before production.',
			),
			array(
				'phase'       => 'Final Files',
				'title'       => 'Receive Your Production-Ready Files',
				'title_min_height' => 69,
				'description' => "Once approved, receive the digital files required for your manufacturing workflow. We don't just deliver the design STL, we offer sliced printer-ready files and nested milling-ready files for maximum convenience.",
			),
			array(
				'phase'       => '',
				'title'       => 'Manufacture In-office',
				'description' => 'Take the finalized design directly into your own 3D printing or milling workflow.',
				'finale'      => 1,
				'finale_tags' => $check_items( array( 'Patient Records', 'Digital Design', 'Review', 'Final Files', 'In-House Manufacturing' ) ),
			),
		),
		'button'        => '',
	) + $band( 96, 96 ),
	array(
		'acf_fc_layout'    => 'cards_delivery-pathways',
		'background_image' => seed_media( $f . 'delivery-bg.jpg' ),
		'badge'            => 'Designed Around Your Manufacturing Workflow',
		'heading'          => 'Keep Production In-House. Extend Your Design Capacity.',
		'subheading'       => '3DDX Digital Design Services are designed for practices and laboratories that have their own manufacturing capabilities but want additional digital design support.',
		'cards'            => array(
			array(
				'theme'    => 'primary',
				'title'    => 'For Clinicians With In-Office Manufacturing',
				'subtitle' => 'Use your existing printers and milling equipment while outsourcing the digital design work to 3DDX for expert-led designs.',
				'text'     => '',
				'label'    => 'Ideal For',
				'points'   => $check_items( array( 'Practices with in-office 3D printing or milling', 'Same-day or chairside digital workflows', 'Clinicians who want control over production' ) ),
			),
			array(
				'theme'    => 'secondary',
				'title'    => 'For Dental Laboratories',
				'subtitle' => "Extend your laboratory's design capacity without adding every design requirement to your internal workload.",
				'text'     => '',
				'label'    => 'Ideal For',
				'points'   => $check_items( array( 'Labs managing variable case volumes', 'Teams needing additional CAD support', 'Laboratories looking to scale their digital workflow' ) ),
			),
		),
	) + $band( 0, 0 ),
	array(
		'acf_fc_layout' => 'cards_numbered-cards',
		'badge'         => 'Design Support That Scales With Your Workflow',
		'heading'       => 'From Individual Products to <span class="text-primary-500">Complete Digital Cases</span>',
		'cards'         => array(
			array(
				'title' => 'Individual Design Services',
				'text'  => 'Submit a specific product such as a crown, denture, surgical guide, night guard, or other supported digital design options.',
			),
			array(
				'title'  => 'Coordinated Case Design',
				'text'   => 'Combine multiple design services when the treatment requires several digitally connected products.',
				'label'  => 'For example:',
				'points' => $check_items( array( 'A removable restoration case may progress from custom tray → bite-blocks → digital wax-up → partial or complete denture design.', 'An implant case may connect treatment planning → surgical guide → restorative design.' ) ),
			),
			array(
				'title' => 'Complex Implant & Full-Arch Workflows',
				'text'  => 'For more complex demanding cases, 3DDX provides digital support across implant treatment, surgical guides, and full-arch restorative designs covered in All-On-X solutions.',
				'link'  => seed_link( 'Explore All-On-X Solutions', home_url( '/all-on-x/' ) ),
			),
		),
	) + $band( 60, 0 ),
	array(
		'acf_fc_layout'        => 'cards_solutions-grid-section-with-icon',
		'badge'                => '',
		'title'                => 'Why Work With 3DDX Digital Design Services?',
		'highlight_first'      => 1,
		'two_line_titles'      => 0,
		'hug_text'             => 1,
		'first_row_min_height' => 294,
		'cards'                => array(
			array( 'icon' => $icon( 'pen-tool' ), 'title' => 'Broad Digital Design Expertise', 'link' => '', 'description' => 'Access design support across crowns, bridges, removables, implant planning, surgical guides, restorations, orthodontic appliances, and anatomical models through one partner.' ),
			array( 'icon' => $icon( 'printer' ), 'title' => 'Built for In-House Manufacturing', 'link' => '', 'description' => 'Receive production-ready designs that can move directly into your existing 3D printing, milling, or laboratory workflow.' ),
			array( 'icon' => $icon( 'check-verified' ), 'title' => 'Clinical & Restorative Understanding', 'link' => '', 'description' => 'Our team combines digital design expertise with clinical and restorative knowledge to develop designs around the requirements of the case.' ),
			array( 'icon' => $icon( 'sliders' ), 'title' => 'Flexible Design Support', 'link' => '', 'description' => 'Use 3DDX for an individual product, multiple designs within one case, or a more comprehensive digital workflow.' ),
			array( 'icon' => $icon( 'trend-up' ), 'title' => 'Scalable Design Capacity', 'link' => '', 'description' => "Extend your team's digital capabilities without having to manage every design requirement internally." ),
			array( 'icon' => $icon( 'link' ), 'title' => 'One Partner Across Your Digital Workflow', 'link' => '', 'description' => 'Access a broad range of dental digital design services through one connected workflow, from restorative and removable designs to implant, orthodontic, and anatomical applications.' ),
		),
	) + $band( 96, 0 ),
	array(
		'acf_fc_layout'    => 'cards_cta-container',
		'layout_style'     => 'default',
		'badge_text'       => '',
		'title'            => '<span class="text-primary-500">Your Manufacturing Workflow Starts With the<br>Right Design</span>',
		'wide'             => 1,
		'medium'           => 0,
		'figma_padding'    => 0,
		'min_height'       => 495,
		'subheading'       => '',
		'description'      => "Whether you're a clinician manufacturing in-office or a laboratory managing your own production, 3DDX provides the digital design expertise to help turn patient records into production-ready files.\n\nKeep your manufacturing workflow. Extend your design capabilities.",
		'text_color'       => 'light',
		'button'           => array( 'link' => seed_link( 'Start a Digital Design Case', $connect ), 'style' => 'primary', 'icon' => 'none' ),
		'secondary_button' => array( 'link' => seed_link( 'Explore Design Services', '#' ), 'style' => 'outline', 'icon' => 'none' ),
		'tertiary_button'  => array( 'link' => '', 'style' => 'outline', 'icon' => 'none' ),
		'bg_image'         => seed_media( 'batch3/guided-surgery/cta-bg.jpg' ),
		'corner_rounding'  => 'none',
	) + $band( 96, 96 ),
);

seed_page(
	'digital-design-services',
	'Digital Design Services',
	$rows,
	'Digital Design Services: We Design, You Manufacture | 3DDX',
	'Expert-led dental digital design for practices and labs with in-house manufacturing: restorations, surgical guides, orthodontic appliances, models and production-ready files.'
);
