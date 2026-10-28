<?php
/**
 * Seeds the "Removable Restorations" page (Batch 2, Figma 7518:41325). Run with:
 *   docker cp tools/seed-lib.php threeddx_app:/tmp/ && docker cp tools/seed-removables.php threeddx_app:/tmp/
 *   docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/seed-removables.php
 * Idempotent: media are reused by source path, the page by slug.
 */

require_once __DIR__ . '/seed-lib.php';

$f       = 'batch2/removables/';
$v       = 'batch2/veneers/';
$connect = 'https://3ddiagnostix.com/newconnect-ui/auth/sign-in';

$check_items = fn( $items ) => array_map( fn( $t ) => array( 'text' => $t ), $items );

$rows = array(
	array(
		'acf_fc_layout'    => 'workflow_solution-hero',
		'design'           => 'batch2',
		'padding_top'      => 0,
		'copy_width'       => 798,
		'breadcrumbs'      => array(
			array( 'label' => 'Home', 'url' => home_url( '/' ) ),
			array( 'label' => 'Solutions', 'url' => '' ),
			array( 'label' => 'Restorations', 'url' => home_url( '/restorative-solutions/' ) ),
			array( 'label' => 'Removable Restorations', 'url' => '' ),
		),
		'heading_line_1'   => 'Removables Designed for',
		'heading_line_2'   => '<span class="text-primary-500">Every Stage of Treatment</span>',
		'paragraphs'       => array(
			array( 'text' => 'Digitally designed removable prosthetics that help achieve reliable restorative records, and maintain function and esthetics throughout treatment phases' ),
			array( 'text' => 'From complete and partial dentures during implant healing to Essix temporaries, diagnostic bite blocks and scanning appliances, 3DDX provides removable solutions that can support both patient care and restorative treatment planning.' ),
		),
		'lead_large'       => 0,
		'lead_box'         => 0,
		'full_bleed'       => 1,
		'photo_crop'       => 'cover',
		'glossy_header'    => 0,
		'button'           => array( 'link' => seed_link( 'Start a Removable Restoration Case', $connect ), 'style' => 'primary', 'icon' => 'none' ),
		'secondary_button' => array( 'link' => '', 'style' => 'outline', 'icon' => 'none' ),
		'background_image' => seed_media( $f . 'hero.jpg', 'Complete denture on a model' ),
		'corner_rounding'  => 'bottom',
	),
	array(
		'acf_fc_layout'      => 'cards_systems-accordion',
		'design'             => 'batch2',
		'header_align'       => 'left',
		'open_text_size'     => 'small',
		'badge'              => '',
		'heading'            => 'Removable Restoration <span class="text-primary-500">Solutions</span>',
		'description'        => '',
		// Each step has its own photo and copy (Figma "Other taps" 7518:41506, variants 6811:13511 to 6811:13679).
		'items'              => array(
			array( 'title' => 'Complete Dentures', 'open_by_default' => 1, 'image' => seed_media( $f . 'accordion-complete.jpg', 'Complete upper denture' ), 'text' => 'Digitally designed complete dentures for fully edentulous patients requiring a removable prosthesis during record-taking, for immediate temporization or during healing phases.', 'points_label' => 'Common applications:', 'points' => $check_items( array( 'Dual-scan protocol', 'Immediate dentures ready for relining', 'Transitional prosthetics' ) ) ),
			array( 'title' => 'Removable Partial Dentures', 'open_by_default' => 0, 'image' => seed_media( $f . 'accordion-partial.jpg', 'Removable partial denture on a model' ), 'text' => 'Designed to replace one or multiple missing teeth while using the remaining dentition and/or soft tissue for support and retention.', 'points_label' => 'Common applications:', 'points' => $check_items( array( 'Partial edentulism (multiple missing teeth)', 'Single-tooth replacement or flippers', 'Transitional prosthetics', 'Dual-scan protocols' ) ) ),
			array( 'title' => 'Bite Blocks', 'open_by_default' => 0, 'image' => seed_media( $v . 'accordion-mockup.jpg', 'Bite block on a model' ), 'text' => 'Digitally designed appliances that help establish and record the desired vertical dimension and occlusal relationship for complex restorative cases.', 'points_label' => 'Common applications:', 'points' => $check_items( array( 'Vertical dimension records', 'Dual-scan protocols' ) ) ),
			array( 'title' => 'Essix Retainers', 'open_by_default' => 0, 'image' => seed_media( $v . 'accordion-reduction.jpg', 'Essix retainer with a replacement tooth' ), 'text' => 'Esthetic removable appliances designed to temporarily replace a missing tooth while maintaining appearance during healing or while awaiting definitive treatment.', 'points_label' => 'Common applications:', 'points' => $check_items( array( 'Single-tooth replacement', 'Implant healing phase', 'Transitional prosthetics' ) ) ),
		),
		'bottom_title'       => '',
		'bottom_description' => '',
		'bottom_background'  => '',
		'bottom_bg_wave'     => 0,
	),
	array(
		'acf_fc_layout'     => 'workflow_route-steps',
		'route_gap'         => 'loose',
		'background'        => 'solid',
		'badge'             => 'WORKFLOW PATHWAY',
		'heading'           => 'How the 3DDX Removable Restoration<br>Workflow Works',
		'description'       => 'From digital records to the final prosthesis, 3DDX keeps the workflow simple and adaptable.',
		'description_style' => 'dark',
		'steps'             => array(
			array(
				'phase'        => 'Patient Records',
				'title'        => 'Submit Your Patient Records',
				'description'  => 'Send your patient records through the 3DDX Connect portal. We can also work with conventional impressions/models.',
				'list_heading' => 'Depending on the case, the records include:',
				'list_items'   => $check_items( array( 'Intraoral scans, conventional impressions, or diagnostic models', 'Bite records', 'Existing dentures or prostheses', 'Clinical photographs', 'CBCT data when relevant', 'Your clinical prescription' ) ),
				'list_columns' => 'one',
				'options'      => array(),
			),
			array(
				'phase'        => 'Digital Design',
				'title'        => 'Data Validation & Digital Design',
				'description'  => 'After validation of the received records, our expert prosthodontic design team develops the removable restoration design according to your prescription, clinical requirements, and selected material.',
				'list_heading' => 'The design is evaluated for:',
				'list_items'   => $check_items( array( '<strong>Tooth Position & Esthetics</strong> — Tooth arrangement, appearance, and relationship to the existing dentition.', '<strong>Occlusion & Vertical Dimension</strong> — Bite relationship, vertical dimension, and available prosthetic space.', "<strong>Clinical Context</strong> — Existing dentition and the patient's current stage of treatment." ) ),
				'list_columns' => 'one',
				'options'      => array(),
			),
			array(
				'phase'        => 'Doctor Review',
				'title'        => 'Doctor Review',
				'description'  => "All designs are sent via HTML viewers for validation.\n\nFor cases requiring additional evaluation, 3DDX can provide a digital design review session with our in-house prosthodontists so you can assess the proposed outcome and request modifications if needed before production",
				'list_heading' => '',
				'list_items'   => array(),
				'list_columns' => 'one',
				'options'      => array(),
			),
			array(
				'phase'        => 'Guide Design',
				'title'        => 'Choose Your Delivery Path',
				'description'  => '',
				'list_heading' => '',
				'list_items'   => array(),
				'list_columns' => 'one',
				'options'      => array(
					array( 'title' => 'Digital Design', 'text' => 'Receive a production-ready STL file and manufacture the prosthesis through your preferred in-office workflow' ),
					array( 'title' => 'Complete Production', 'text' => 'Let 3DDX manufacture the prosthesis, perform quality control, and deliver the finished appliance to your practice.' ),
				),
			),
			array(
				'phase'        => 'Production',
				'title'        => 'Final Fabrication & Delivery',
				'description'  => 'Once approved, 3DDX manufactures the removable restoration according to the selected material and prescribed requirements, with final quality control completed before delivery.',
				'list_heading' => '',
				'list_items'   => array(),
				'list_columns' => 'one',
				'options'      => array(),
			),
		),
		'button'            => '',
	),
	array(
		'acf_fc_layout'    => 'banner_event-promo',
		'background_image' => 571,
		'middle_image'     => 572,
		'summit_type'      => 1,
		'wide'             => 0,
		'heading_line_1'   => 'Health & Wellness',
		'heading_line_2'   => 'Innovation Summit 2026',
		'date_line'        => '22-23 of October',
		'badge_text'       => 'Special Guest Speaker',
		'speaker_name'     => 'Sarah Chen',
		'corner_rounding'  => 'all',
	),
	array(
		'acf_fc_layout'             => 'workflow_cards',
		'design'                    => 'batch2',
		'badge_workflow'            => '',
		'heading_workflow'          => 'Two Ways to Work With 3DDX',
		'subheading_workflow'       => '',
		'description_workflow'      => '<p>Choose the level of support that fits your practice—from digital appliance designs to complete laboratory production.</p>',
		'background_image_workflow' => '',
		'glow_backdrop'             => 1,
		'centred_buttons'           => 1,
		'cards_workflow'            => array(
			array(
				'product_name'   => 'Digital Design Services',
				'workflow_title' => 'We design. You manufacture',
				'theme'          => 'primary',
				'image'          => '',
				'description'    => '<p>Receive production-ready digital files while maintaining control of fabrication through your own equipment or preferred manufacturing partner.</p>',
				'button'         => seed_link( 'Request Digital Design Services', '#' ),
				'sections'       => array(
					array( 'heading' => 'Ideal For', 'points' => $check_items( array( 'Practices with in-office 3D printing or milling', 'Dental laboratories needing digital design support' ) ) ),
					array( 'heading' => 'Turnaround Time', 'points' => $check_items( array( 'Same-day digital design services available', '1-2 business days for standard cases' ) ) ),
					array( 'heading' => 'What You Receive', 'points' => $check_items( array( 'Digital appliance STL design ready for printing' ) ) ),
				),
			),
			array(
				'product_name'   => 'Complete 3DDX Production',
				'workflow_title' => 'You prescribe. We handle the rest.',
				'theme'          => 'secondary',
				'image'          => '',
				'description'    => '<p>3DDX manages the digital design, fabrication, and quality control of your removable prosthesis before delivery.</p>',
				'button'         => seed_link( 'Start a Removable Restoration Case', $connect ),
				'sections'       => array(
					array( 'heading' => 'Ideal For', 'points' => $check_items( array( 'Clinicians seeking a complete restorative solution', 'Cases requiring expert fabrication and laboratory finishing' ) ) ),
					array( 'heading' => 'Turnaround Time', 'points' => $check_items( array( '6-7 business days depending on type', 'Turnaround includes fabrication, finishing & delivery' ) ) ),
					array( 'heading' => 'What You Receive', 'points' => $check_items( array( 'Fully fabricated and quality-controlled removable prosthetics' ) ) ),
				),
			),
		),
		'corner_rounding'           => 'all',
	),
	array(
		'acf_fc_layout'   => 'workflow_steps',
		'design'          => 'batch2',
		'cards_align'     => 'top',
		'badge'           => 'Removable Prosthetics for Treatment Planning',
		'heading_line_1'  => '<span class="text-primary-950">More Than a Transitional</span>',
		'heading_line_2'  => '<span class="text-primary-500">Prosthesis</span>',
		'description'     => 'Removable appliances can also provide valuable records for restorative and implant treatment planning.',
		'video'           => '',
		'video_poster'    => seed_media( $f . 'treatment-planning.jpg', 'Bite blocks stacked on models' ),
		'steps'           => array(
			array( 'icon' => seed_media( $f . 'icons/cube.svg' ), 'title' => 'Bite Blocks & Vertical Dimension', 'description' => 'Bite blocks can help establish the desired vertical dimension and provide a controlled occlusal record for complex restorative cases.' ),
			array( 'icon' => seed_media( $f . 'icons/scan.svg' ), 'title' => 'Dual-Scan Protocol', 'description' => "A properly fitting denture, partial denture, or bite block can be incorporated into the dual-scan protocol to help capture the relationship between the patient's prosthesis and soft tissue, for the most accurate restorative-driven planning.\n\nDentures are used as a scanning appliance for the dual-scan protocol. After careful relining and placing radiographic markers, A CBCT scan is taken with the denture inside the patient’s mouth in occlusion, and another CBCT scan or a 360 intraoral scan is taken for the denture alone with the same radiographic markers." ),
			array( 'icon' => seed_media( $f . 'icons/medical-cross.svg' ), 'title' => 'Full-Arch Implants Healing', 'description' => 'For implant cases that are not eligible for immediate loading, removable prosthetics can be pre-fabricated and relined chairside to maintain function and esthetics during healing, while also providing a useful tool that supports record-taking for definitive prosthetics.' ),
		),
		'active_step'     => 0,
		'corner_rounding' => 'all',
	),
	array(
		'acf_fc_layout'   => 'cards_solutions-grid-section-with-icon',
		'badge'           => 'Key Benefits',
		'title'           => 'Why Work With <span class="text-primary-500">3DDX?</span>',
		'highlight_first' => 1,
		'two_line_titles' => 1,
		'cards'           => array(
			array( 'icon' => seed_media( $f . 'icons/target.svg' ), 'title' => 'Designed Around the Treatment Stage', 'link' => '', 'description' => 'Each appliance is designed according to its purpose—whether transitional tooth replacement, implant healing, diagnostic planning, or long-term removable care.' ),
			array( 'icon' => seed_media( $f . 'icons/scan-chip.svg' ), 'title' => 'Supports Prosthetically Driven Planning', 'link' => '', 'description' => 'Bite blocks, dentures, and partial dentures can provide important restorative records for vertical dimension and dual-scan workflows.' ),
			array( 'icon' => seed_media( $f . 'icons/grid.svg' ), 'title' => 'Complete Range of Removable Solutions', 'link' => '', 'description' => 'Access complete dentures, removable partials, Essix retainers, bite blocks, and other transitional prosthetic solutions through one digital workflow.' ),
			array( 'icon' => seed_media( $f . 'icons/settings.svg' ), 'title' => 'Flexible Production Options', 'link' => '', 'description' => 'Choose production-ready digital files for in-office manufacturing or have 3DDX fabricate the finished prosthesis.' ),
			array( 'icon' => seed_media( $f . 'icons/eye.svg' ), 'title' => 'Digital Review Before Production', 'link' => '', 'description' => 'Evaluate the proposed design and address clinical considerations before manufacturing begins.' ),
			array( 'icon' => seed_media( $f . 'icons/link-external.svg' ), 'title' => 'Connects Transitional & Definitive Treatment', 'link' => '', 'description' => 'Use removable solutions as part of a larger restorative or implant workflow, ensuring continuity as the patient progresses toward definitive treatment.' ),
		),
	),
	array(
		'acf_fc_layout'    => 'cards_cta-container',
		'layout_style'     => 'default',
		'badge_text'       => '',
		'title'            => 'Support Every Stage of Treatment<br>With 3DDX <span class="text-primary-500">Removable Restorations</span>',
		'wide'             => 1,
		'medium'           => 0,
		'copy_width'       => 884,
		'figma_padding'    => 0,
		'subheading'       => '',
		'description'      => "From immediate and healing dentures to removable partials, Essix retainers, and diagnostic bite blocks, 3DDX provides digitally designed removable prosthetics that support function, esthetics, and restorative planning throughout treatment.\nSubmit your next case and choose the workflow that works best for your practice.",
		'text_color'       => 'light',
		'button'           => array( 'link' => seed_link( 'Start a Removable Restoration Case', $connect ), 'style' => 'primary', 'icon' => 'none' ),
		'secondary_button' => array( 'link' => seed_link( 'Request Digital Design Services', '#' ), 'style' => 'outline', 'icon' => 'none' ),
		'tertiary_button'  => array( 'link' => '', 'style' => 'outline', 'icon' => 'none' ),
		'bg_image'         => seed_media( $f . 'cta-bg.jpg' ),
		'corner_rounding'  => 'none',
	),
);

seed_page(
	'removable-restorations',
	'Removable Restorations',
	$rows,
	'Removable Restorations: Dentures, Partials, Bite Blocks & Essix Retainers | 3DDX',
	'Digitally designed complete and partial dentures, bite blocks and Essix retainers for every stage of treatment, as print-ready files or finished prostheses.'
);
