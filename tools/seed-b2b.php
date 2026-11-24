<?php
/**
 * Seeds the "B2B Solutions" page (Figma 10082:13780, Batch 5 section 9955:11370) at /b2b-solutions/. Run with:
 *   docker cp tools/seed-lib.php threeddx_app:/tmp/ ; docker cp tools/seed-b2b.php threeddx_app:/tmp/
 *   docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/seed-b2b.php
 * Idempotent.
 */

require_once __DIR__ . '/seed-lib.php';

$f    = 'batch5/b2b/';
$i    = 'batch5/icons/';
$band = fn( $top, $bottom ) => array( 'band_top' => $top, 'band_bottom' => $bottom );
$cta  = seed_link( 'Start Your B2B Partnership', '#' );
$case = seed_link( 'Submit a Case', '#' );

$rows = array(
	array(
		'acf_fc_layout'    => 'workflow_solution-hero',
		'design'           => 'batch3',
		'breadcrumbs'      => array(
			array( 'label' => 'Home', 'url' => home_url( '/' ) ),
			array( 'label' => 'Solutions', 'url' => '' ),
			array( 'label' => 'B2B Solutions', 'url' => '' ),
		),
		'heading_line_1'   => 'Flexible Digital Partnerships—',
		'heading_line_2'   => '<span class="text-primary-500">Built Around Your Workflow</span>',
		'paragraphs'       => array(
			array( 'text' => 'Design. Production. Or Both.' ),
			array( 'text' => 'Whether you need support with digital design, reliable manufacturing, or a complete outsourced workflow, 3DDX offers flexible B2B solutions built around your operational needs. Partner with our team to expand your capabilities, increase production capacity, and manage more cases without investing in additional equipment or staffing.' ),
			array( 'text' => 'Choose the level of support that works for your business while maintaining control over your existing systems and processes.' ),
		),
		'lead_large'       => 0,
		'lead_box'         => 0,
		'full_bleed'       => 1,
		'photo_crop'       => 'cover',
		'glossy_header'    => 0,
		'button'           => array( 'link' => $cta, 'style' => 'primary', 'icon' => 'none' ),
		'secondary_button' => array( 'link' => '', 'style' => 'outline', 'icon' => 'none' ),
		'background_image' => seed_media( $f . 'hero.jpg', '3D printed dental models on a build plate' ),
		'corner_rounding'  => 'bottom',
		'min_height'       => 739,
	),
	array(
		'acf_fc_layout' => 'cards_partnership-models',
		'heading'       => 'Our B2B Partnership Models',
		'models'        => array(
			array(
				'title'        => '1. Design & Production',
				'subtitle'     => 'Complete digital solutions, from design to finished product.',
				'text'         => 'Outsource both your digital design and manufacturing requirements to 3DDX. From initial case files to the final fabricated product, our team manages the workflow to deliver ready-to-use solutions tailored to your specifications.',
				'button'       => $case,
				'image'        => seed_media( $f . 'model-1.jpg', '3D printed dental models on a printer build plate' ),
				'image_side'   => 'right',
				'key_label'    => 'Key Value',
				'key_values'   => "One integrated partner for design and production\nReduced internal workload and operational complexity\nNo need to invest in additional design or manufacturing infrastructure\nFlexible capacity to accommodate growing case volumes",
				'key_height'   => 136,
				'scope_label'  => 'Our services include',
				'scope'        => "Surgical guide design and fabrication\nImplant-supported restoration design and production\nFull-arch prosthetic solutions (FP1, hybrids, etc.)\nCustom prosthetics and digital restorations",
				'ideal_label'  => 'Ideal For',
				'ideal_for'    => "Dental clinics looking to outsource complete digital workflows\nLaboratories seeking an external design and manufacturing partner\nGrowing practices that need additional production capacity\nOrganizations looking to expand their service offerings without increasing internal resources",
				'ideal_height' => 136,
			),
			array(
				'title'        => '2. Design Only',
				'subtitle'     => 'Expert digital design, ready for your in-house production.',
				'text'         => 'Keep manufacturing in-house while leveraging the expertise of the 3DDX digital design team. Submit your case records and requirements, and receive production-ready digital files that can be printed or milled using your existing equipment.',
				'button'       => $case,
				'image'        => seed_media( $f . 'model-2.jpg', 'Digital jaw design with nerve paths' ),
				'image_side'   => 'left',
				'key_label'    => 'Key Value',
				'key_values'   => "Access to experienced digital design support\nReduced internal workload and staffing requirements\nProduction-ready files compatible with your in-house workflow\nGreater flexibility when managing complex cases",
				'key_height'   => 114,
				'scope_label'  => 'Our design scope includes',
				'scope'        => "Surgical guides\nImplant-supported restorations\nFull-arch prosthetics (FP1, hybrids, etc.)\nCustom prosthetics and digital restorations",
				'ideal_label'  => 'Ideal For',
				'ideal_for'    => "Dental laboratories with in-house milling or 3D printing capabilities\nClinics with existing production equipment but limited design expertise\nLaboratories looking to increase design capacity without hiring additional technicians\nPractices that want to retain control over manufacturing while outsourcing specialized design work",
				'ideal_height' => 158,
			),
			array(
				'title'        => '3. Production Only',
				'subtitle'     => 'Your designs. Our manufacturing capabilities.',
				'text'         => "For clinics and laboratories that already manage their own planning and design processes but require reliable manufacturing support, Production Only provides access to 3DDX production capabilities without the investment in additional equipment or infrastructure.\nSimply submit your finalized STL files or approved design files, and our team will handle the manufacturing process according to the submitted specifications.",
				'button'       => $case,
				'image'        => seed_media( $f . 'model-3.jpg', 'Dental 3D printer with printed models' ),
				'image_side'   => 'right',
				'key_label'    => 'Key Value',
				'key_values'   => "Access to professional manufacturing capabilities\nNo investment in additional production equipment\nScalable production capacity for changing case volumes\nConsistent manufacturing processes and quality control\nFull control over your design and planning decisions",
				'key_height'   => 136,
				'scope_label'  => 'Our production scope includes',
				'scope'        => "Surgical guides\nImplant-supported restorations\nFull-arch prosthetics\nCustom dental prosthetics",
				'ideal_label'  => 'Ideal For',
				'ideal_for'    => "Dental laboratories with established digital design teams\nClinics and laboratories with finalized STL files ready for fabrication\nHigh-volume laboratories requiring additional manufacturing capacity\nBusinesses looking to outsource production while maintaining their existing design workflow",
				'ideal_height' => 136,
			),
		),
	) + $band( 96, 96 ),
	array(
		'acf_fc_layout' => 'cards_reason-grid',
		'design'        => 'dark',
		'heading'       => 'Why Partner with 3DDX?',
		'cards'         => array(
			array( 'icon' => 'b2b-puzzle-piece', 'title' => 'Flexible Integration', 'text' => 'Choose the services you need without restructuring your existing workflow.' ),
			array( 'icon' => 'b2b-trend-up', 'title' => 'Scalable Capacity', 'text' => 'Manage increasing case volumes without expanding your internal infrastructure.' ),
			array( 'icon' => 'b2b-award', 'title' => 'Specialized Expertise', 'text' => 'Access experienced digital design and production teams when additional support is needed.' ),
			array( 'icon' => 'b2b-zap', 'title' => 'Operational Efficiency', 'text' => 'Reduce internal workload and focus your resources on the areas that matter most to your business.' ),
			array( 'icon' => 'b2b-check-verified', 'title' => 'Consistent Quality', 'text' => 'Benefit from established digital workflows and production quality-control processes.' ),
		),
	) + $band( 96, 96 ),
	array(
		'acf_fc_layout' => 'cards_feature-highlights',
		'heading'       => 'Built Around Your Business',
		'image'         => '',
		'video'         => '',
		'centered'      => 0,
		'row'           => 1,
		'items'         => array(
			array( 'icon' => seed_media( $i . 'check-circle.svg' ), 'title' => 'Clinically', 'description' => 'Access specialized digital design and manufacturing capabilities to support a wider range of dental cases.' ),
			array( 'icon' => seed_media( $i . 'check-circle.svg' ), 'title' => 'Operationally', 'description' => 'Reduce workload, minimize infrastructure requirements, and improve the way cases move through your business.' ),
			array( 'icon' => seed_media( $i . 'check-circle.svg' ), 'title' => 'Strategically', 'description' => 'Expand your capabilities and scale your operations through a flexible partnership that grows with your needs.' ),
		),
	) + $band( 96, 96 ),
	array(
		'acf_fc_layout'    => 'cards_cta-container',
		'layout_style'     => 'default',
		'badge_text'       => '',
		'title'            => "Let's Build a Better Workflow \nTogether",
		'wide'             => 1,
		'medium'           => 0,
		'figma_padding'    => 0,
		'min_height'       => 551,
		'subheading'       => '',
		'description'      => 'Whether you need complete design and production support or assistance with just one stage of the process, 3DDX is ready to work around your requirements.',
		'text_color'       => 'light',
		'button'           => array( 'link' => $cta, 'style' => 'primary', 'icon' => 'none' ),
		'secondary_button' => array( 'link' => '', 'style' => 'outline', 'icon' => 'none' ),
		'tertiary_button'  => array( 'link' => '', 'style' => 'outline', 'icon' => 'none' ),
		'bg_image'         => seed_media( $f . 'cta-bg.jpg' ),
		'corner_rounding'  => 'none',
	) + $band( 0, 96 ),
);

seed_page(
	'b2b-solutions',
	'B2B Solutions',
	$rows,
	'B2B Solutions: Design, Production or Both | 3DDX',
	'Flexible B2B partnerships for dental clinics and labs: outsource digital design, manufacturing, or the complete workflow to 3DDX.'
);
