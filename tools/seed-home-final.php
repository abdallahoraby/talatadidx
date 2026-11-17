<?php
/**
 * Seeds the "Home (Final)" page (Figma 7974:42661) from the theme assets. Run with:
 *   docker cp tools/seed-home-final.php threeddx_app:/tmp/ && docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/seed-home-final.php
 * Idempotent: media are reused by source path, the page by slug.
 */

require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

define( 'HF_ASSETS', get_template_directory() . '/assets/' );

function hf_media( $rel, $alt = '' ) {

	$existing = get_posts( array(
		'post_type'   => 'attachment',
		'post_status' => 'any',
		'meta_key'    => '_hf_source',
		'meta_value'  => $rel,
		'fields'      => 'ids',
		'numberposts' => 1,
	) );
	if ( $existing ) {
		return (int) $existing[0];
	}
	$src = HF_ASSETS . $rel;
	if ( ! file_exists( $src ) ) {
		WP_CLI::warning( "missing $src" );
		return 0;
	}
	$tmp = wp_tempnam( basename( $src ) );
	copy( $src, $tmp );
	$id = media_handle_sideload( array( 'name' => basename( $src ), 'tmp_name' => $tmp ), 0 );
	if ( is_wp_error( $id ) ) {
		WP_CLI::warning( $rel . ': ' . $id->get_error_message() );
		return 0;
	}
	update_post_meta( $id, '_hf_source', $rel );
	if ( $alt ) {
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	}
	WP_CLI::log( "imported $rel => $id" );
	return (int) $id;
}

function hf_link( $title, $url = '#' ) {
	return array( 'title' => $title, 'url' => $url, 'target' => '' );
}

function hf_button( $title, $url = '#' ) {
	return array( 'link' => hf_link( $title, $url ), 'style' => 'primary', 'icon' => 'none' );
}

$f = 'home-final/';

// ------------------------------------------------------------------ media
$hero_video  = hf_media( 'home-v2/video/3ddx-website-header-2026.mp4' );
$hero_poster = hf_media( $f . 'images/hero-poster.jpg', 'Dentist in mask and safety glasses' );
$about_poster = hf_media( $f . 'images/implant-bars-poster.jpg', 'MagnetiX stackable guides and restoration over a jaw model' );
$about_video  = hf_media( $f . 'video/magnetix-about.mp4' );
$products    = hf_media( $f . 'images/products-services.png', '3DDX products and services line-up' );

$wwd = array(
	array( 'Restorative Solutions', 'From Single tooth supported crowns to full arch photogrammetry implant restorative solutions, we craft restorations that look, last and function for optimal clinical results.', 'Explore Restorations', hf_media( $f . 'images/wwd-restorative.png', 'Full arch restoration' ) ),
	array( 'MagnetiX™', 'Stackable guides and restorations. Developed and enhanced to streamline complex cases into single surgery solutions from bone reduction to immediate full arch restoration.', 'Explore MagnetiX', hf_media( $f . 'images/wwd-magnetix.png', 'MagnetiX surgical guide' ) ),
	array( 'Digital Design Solution', "Need full production control? We're here to support your practice with all digital designs for your in-office 3D printer.", 'Explore Digital Design Solutions', hf_media( $f . 'images/wwd-digital-design.png', 'Digital full arch design' ) ),
	array( '3DDX AI™', 'AI-powered integrated treatment planning workflow to check case eligibility, review the plan and have full control in approximately 15 minutes, making it your ultimate patient presentation tool.', 'Explore 3DDX AI', hf_media( 'home-v2/images/3ddx-ai.png', '3DDX AI dental planning model' ) ),
	array( 'All-On-X Kit', 'Our grammetry kit offers wide compatibility for precise implant data capture using your existing intra-oral scanner. Experience surgical and restorative flexibility all at once.', 'Explore All-On-X', hf_media( 'home-v2/images/all-on-x-kit.png', 'All-On-X surgical kit' ) ),
	array( 'iSmile Aligners', 'Clear orthodontic aligners providing expert planning, efficient digital and clinical workflow, and premium esthetics for all eligible cases, from active movement to retainer phases.', 'Explore iSmile', hf_media( 'home-v2/images/ismile-aligner.png', 'Clear aligner held in hand' ) ),
);

$edu = array(
	'edu-pikos' => 'Pikos Institute', 'edu-implant-seminars' => 'Implant Seminars', 'edu-burke' => 'Burke Implant Academy', 'edu-misch' => 'Misch Implant Institute', 'edu-red-rock' => 'Red Rock Institute',
	'edu-rasner' => 'Rasner Institute', 'edu-chicago' => 'Chicago Implant Institute', 'edu-stanley' => 'Stanley Institute', 'edu-implant-education' => 'Implant Education Company',
);
$ind = array(
	'ind-biohorizons' => 'BioHorizons', 'ind-carestream' => 'Carestream Dental', 'ind-dental-wings' => 'Dental Wings', 'ind-dentsply' => 'Dentsply Sirona', 'ind-kerr' => 'Kerr', 'ind-nobel' => 'Nobel Biocare',
	'ind-planmeca' => 'Planmeca', 'ind-straumann' => 'Straumann', 'ind-sprintray' => 'SprintRay', 'ind-vatech' => 'Vatech America', 'ind-zimmer' => 'Zimmer Biomet', 'ind-bmi' => 'Biomedical Modeling Inc.',
);
$logo_rows = function ( $set ) use ( $f ) {
	$rows = array();
	foreach ( $set as $file => $name ) {
		$rows[] = array( 'logo' => hf_media( $f . "logos/$file.png", $name ), 'name' => $name, 'url' => '' );
	}
	return $rows;
};

// ------------------------------------------------------------------- rows
$rows = array(
	array(
		'acf_fc_layout'           => 'hero_banner',
		'layout_style'            => 'home',
		'glossy_header'           => 1,
		'is_h1'                   => 1,
		'background_type'         => 'video',
		'background_video'        => $hero_video,
		'background_video_poster' => $hero_poster,
		'heading_line_1'          => 'Revolutionising digital dentistry since 2005',
		'heading_line_2'          => '',
		'description'             => "What started as a CBCT 3D conversion solution company at the beginning of 2005 has evolved into a full digital dental partner, adapting to all available resources offered throughout the years.\n\nOur main focus is providing superior clinical outcomes via state of the art technology.",
		'button'                  => hf_button( 'Get Started', '#what-we-do' ),
		'secondary_button'        => hf_button( 'Learn More', '#ways-to-work' ),
		'corner_rounding'         => 'none',
	),
	array(
		'acf_fc_layout' => 'about_showcase',
		'word_1'        => 'About',
		'word_2'        => '3DDX',
		'video'         => $about_video,
		'scroll_frames' => 'magnetix',
		'poster'        => $about_poster,
		'text'          => '<p><strong>3DDX</strong> With more than 20+ years of experience and more than 500000 services fulfilled,3DDX has been a market leader in digital dentistry and restorative solutions.</p><p>Our in-house teams of dentists, prosthodontists, and technicians have been committed to high-quality, customer-focused support, helping dental professionals worldwide achieve efficiency, accuracy, and better patient outcomes.</p><p>We always strive to innovate and adapt to advanced technologies in order to provide our clients with the most accurate and reliable digital dental solutions.</p>',
		// Figma 7974:42661 (2026-11-17): no Visuals chain block and no button under the About copy.
		'button'        => array( 'link' => array( 'title' => '', 'url' => '', 'target' => '' ), 'style' => 'primary', 'icon' => 'none' ),
		'stats'         => array(
			array( 'number' => 20, 'suffix' => '+', 'label' => "years in\nDigital Dentistry" ),
			array( 'number' => 500, 'suffix' => 'k+', 'label' => 'Services fulfilled' ),
		),
		'bottom_image'  => $products,
	),
	array(
		'acf_fc_layout' => 'cards_carousel',
		'layout_style'  => 'expanding',
		'eyebrow'       => 'What we do',
		'heading'       => "One workflow.\nMany Ways Forward",
		'description'   => 'Explore our integrated digital dentistry solutions, combining advanced technology, clinical expertise, and streamlined workflows to support your practice from treatment planning to final restoration',
		'cards'         => array_map(
			fn( $c ) => array(
				'card_type'        => 'image_title_button',
				'background_color' => 'primary-500',
				'image'            => $c[3],
				'title'            => $c[0],
				'description'      => $c[1],
				'button'           => hf_button( $c[2] ),
			),
			$wwd
		),
		'partners_heading' => '',
		'partner_logos'    => array(),
		'corner_rounding'  => 'none',
	),
	array(
		// Figma 9923:11044 "Band - Before & After (Our solutions, your success)".
		'acf_fc_layout' => 'compare_before-after',
		'heading'       => "Our solutions,\nyour success.",
		'description'   => 'Discover how our solutions brought surgical and restorative success to our users',
		'cases'         => array(
			array( 'before' => hf_media( $f . 'images/solutions-full-arch-before.jpg', 'Full-arch case before treatment' ), 'after' => hf_media( $f . 'images/solutions-full-arch-after.jpg', 'Full-arch restoration after treatment' ), 'caption' => 'Full-Arch Restoration' ),
			array( 'before' => hf_media( $f . 'images/solutions-guided-before.jpg', 'Surgical guide on a model before treatment' ), 'after' => hf_media( $f . 'images/solutions-guided-after.jpg', 'Implant-supported restoration after guided surgery' ), 'caption' => 'Guided Implant Surgery' ),
		),
	),
	array(
		'acf_fc_layout'   => 'workflow_numbered-steps',
		'heading'         => 'Ways to Work with Us',
		'steps'           => array(
			array( 'title' => 'Submit Your Patient Records', 'description' => 'Submit your patient records and create your orders through our HIPAA-compliant 3DDX Connect portal.' ),
			array( 'title' => 'Data Validation & Digital Design', 'description' => 'After validation of the received records, our expert dedicated team develops the necessary designs according to your prescription and clinical requirements.' ),
			array( 'title' => 'Doctor Review', 'description' => 'Before fabrication and in order to ensure the design is fine-tuned to your specific needs, 3DDX can provide a digital design review session with our in-house doctors so you can assess the proposed plan and request modifications if needed.' ),
			array( 'title' => 'Choose Delivery', 'description' => 'Take a production-ready digital design, or let 3DDX produce, quality-check and ship the appliance.' ),
		),
		'options_heading' => 'Choose Your Delivery Path',
		'options'         => array(
			array( 'title' => 'Digital Design', 'description' => 'Receive a production-ready STL file and manufacture the product through your preferred in-office workflow.' ),
			array( 'title' => 'Complete production', 'description' => 'Let 3DDX manufacture the product, perform quality control, and deliver the finished appliance to your practice.' ),
		),
	),
	array(
		'acf_fc_layout'    => 'banner_event-promo',
		'background_image' => 571,
		'middle_image'     => 572,
		'summit_type'      => 0,
		'wide'             => 1,
		'heading_line_1'   => 'Health & Wellness',
		'heading_line_2'   => 'Innovation Summit 2026',
		'date_line'        => '22-23 of October',
		'badge_text'       => 'Special Guest Speaker',
		'speaker_name'     => 'Sarah Chen',
		'corner_rounding'  => 'all',
	),
	array(
		'acf_fc_layout'       => 'logos_grid',
		'heading'             => 'Educational Partner',
		'style'               => 'rows',
		'row_sizes'           => '5,4',
		'background_image'    => hf_media( $f . 'images/world-map.svg' ),
		'background_position' => 'bottom',
		'logos'               => $logo_rows( $edu ),
	),
	array(
		'acf_fc_layout'   => 'testimonial_carousel',
		'layout_style'    => 'spotlight',
		'badge'           => 'Testimonials',
		'heading'         => "Trusted By\nDental Professionals",
		'description'     => 'Because our main focus is your convenience and providing outstanding quality, with dedicated customer support agents and in-house doctors available from 8am to 8pm EST, this is what our clients have to say about us.',
		'button'          => hf_button( 'All Testimonials' ),
		'testimonials'    => array(
			array( 'rating' => 5, 'quote_highlight' => '3D Diagnostix provides impeccable time-saving guidance with implant surgeries and their team is very skilled. No question is too small. No request is too large.', 'quote_rest' => '', 'author_photo' => hf_media( $f . 'images/testimonial-rasner.png', 'Steve Rasner' ), 'author_name' => 'Steve Rasner DMD, MAGS, DICOI', 'author_role' => 'Director Rasner Institute — Vineland, New Jersey' ),
			array( 'rating' => 5, 'quote_highlight' => '3D Diagnostix provides high quality service and manages to do it with an excellent turn around time. They are extremely responsive, generous and knowledgeable. They truly treat their customer right and do everything they can to help you grow and be successful.', 'quote_rest' => '', 'author_photo' => hf_media( $f . 'images/testimonial-van-galder.png', 'Daniel Van Galder' ), 'author_name' => 'Dr. Daniel Van Galder, DMD', 'author_role' => 'Marietta, Georgia' ),
			array( 'rating' => 5, 'quote_highlight' => 'Buying the guided surgery kit from 3D Diagnostix was an easy and affordable way to start using guided implants without being restricted to one implant system. It even comes with a fixation drill and pins.', 'quote_rest' => '', 'author_photo' => hf_media( $f . 'images/testimonial-buechele.png', 'Michelle Buechele' ), 'author_name' => 'Michelle Buechele, DMD', 'author_role' => 'Tavares, Florida' ),
		),
		'gallery_images'  => array(),
		'corner_rounding' => 'none',
	),
	array(
		'acf_fc_layout'       => 'logos_grid',
		'heading'             => 'Industry Partners',
		'style'               => 'grid',
		'row_sizes'           => '',
		'background_image'    => hf_media( $f . 'images/world-map.svg' ),
		'background_position' => 'top',
		'logos'               => $logo_rows( $ind ),
	),
	array(
		'acf_fc_layout' => 'banner_image',
		'image'         => hf_media( $f . 'images/ai-banner.png', '3DDX AI: 3D Diagnostix, first to bring AI-powered implant planning and human-in-the-loop expertise into one workflow. Start your AI plan.' ),
		'mobile_image'  => '',
		'link'          => hf_link( 'Start your AI plan' ),
	),
	array(
		'acf_fc_layout' => 'cards_hover-accordion',
		'layout_style'  => 'panels',
		'theme'         => 'blue',
		'badge'         => '3DDX Resources',
		'title'         => "Keep the\nConversation Going",
		'description'   => 'Read clinical articles, revisit webinars, watch workflow guidance and study the stages of successful surgery.',
		'items'         => array(
			array( 'image' => hf_media( $f . 'images/res-blogs.png', 'Full arch implant surgery' ), 'short_title' => 'Blogs & Articles', 'full_title' => 'Blogs & Articles', 'description' => 'Discover recent insights and innovations from CBCT clarity importance to clinical perspectives on full arch restorations', 'link' => hf_link( 'Learn More' ) ),
			array( 'image' => hf_media( $f . 'images/res-webinars.png', 'Webinar on a laptop' ), 'short_title' => 'Webinars', 'full_title' => 'Webinars', 'description' => 'Workflow guidance and product specifications', 'link' => hf_link( 'Learn More' ) ),
			array( 'image' => hf_media( $f . 'images/res-videos.png', 'Surgical guide held by a clinician' ), 'short_title' => 'Videos', 'full_title' => 'Videos', 'description' => 'Principles and live cases from educational partners and in-house dentists', 'link' => hf_link( 'Learn More' ) ),
			array( 'image' => hf_media( $f . 'images/res-case-studies.png', 'Smiling patient after treatment' ), 'short_title' => 'Case Studies', 'full_title' => 'Case Studies', 'description' => 'Step by step: what makes a surgery successful', 'link' => hf_link( 'Learn More' ) ),
		),
	),
	array(
		'acf_fc_layout' => 'cards_hover-accordion',
		'layout_style'  => 'panels',
		'theme'         => 'orange',
		'badge'         => '3DDX Services',
		'title'         => 'Human Element of 3DDX',
		'description'   => "Because we understand even though technology can make our practices easier, human element is irreplaceable. Thats why every step in our workflow includes a dedicated in-house expert, whether it is one of your account managers or our in house specialized dental experts, we’re here to support you along the journey.\nThis makes 3ddx not just a trusted dental lab, but a part of your team and an extension to your practice.",
		'items'         => array(
			array( 'image' => hf_media( $f . 'images/he-onboarding.png', 'Support agent at a computer' ), 'short_title' => 'Onboarding & Setup', 'full_title' => 'Onboarding & Setup', 'description' => 'For a seamless integration and adoption into our ecosystem, our dedicated teams are always available to support you from data upload to workflow setup.', 'link' => '' ),
			array( 'image' => hf_media( $f . 'images/he-induction.png', 'Dental planning software on screens' ), 'short_title' => 'Induction', 'full_title' => 'Induction', 'description' => 'Leverage the 3DDX expertise to adopt new restorative solutions into your practice.', 'link' => '' ),
			array( 'image' => hf_media( $f . 'images/he-design-review.png', 'Digital tooth design' ), 'short_title' => 'Design Review', 'full_title' => 'Design Review', 'description' => 'Seize the full capability of our in-house dentists to ensure the best prognosis for your cases.', 'link' => '' ),
			array( 'image' => hf_media( $f . 'images/he-chairside.png', 'Clinician adjusting a denture chairside' ), 'short_title' => 'Chairside Assistance', 'full_title' => 'Chairside Assistance', 'description' => 'Use the technology without the capital investment, from immediate pickup denture conversions.', 'link' => '' ),
		),
	),
	array(
		'acf_fc_layout' => 'cards_cta-container',
		'layout_style'  => 'panel',
		'title'         => 'Business Partner for all-round dental technology',
		'description'   => "Ready to take your practice to the next level? Use 3ddx as your one-round partner for digital dental technology adoption, training, and support. 3DDX’s digital capital equipment portfolio includes Intra-oral and Face scanners, 3D-Printing solutions, Photogrammetry scanners, Grammetry kits and more…\n\nWe don't just provide the technology, we help you make it a part of your daily workflow with ease and efficiency.",
		'text_color'    => 'dark',
		'button'        => hf_button( 'Connect with us' ),
	),
	array(
		'acf_fc_layout' => 'faq_accordion',
		'layout_style'  => 'split',
		'eyebrow'       => 'Frequently asked',
		'heading'       => 'Good Questions Deserve Clear Answers',
		'description'   => 'A few practical details before your next case. Our team can help with anything more specific.',
		'button'        => hf_button( 'View all FAQs' ),
		'faqs'          => array(
			array( 'question' => 'How do I print a shipping label?', 'answer' => 'You may print a shipping label by logging into your account on our website and choosing “shipping label” from the menu on the left. Then select your preferred shipping method (overnight or standard shipping) and your state. Click “Print shipping label” to generate a printable PDF version.', 'open_by_default' => 1 ),
			array( 'question' => 'What type of radiograph is acceptable ?', 'answer' => 'We accept both digital scans (intraoral scans) and traditional stone model/PVS impressions, which will be poured into study models. We recommend capturing all tissue anatomy in edentulous spaces. Impressions or scans should record the entire arch of interest, plus a bite registration and the opposing arch.', 'open_by_default' => 0 ),
			array( 'question' => 'Is it possible to get my case sooner than the normal turnaround time ?', 'answer' => 'Yes, you can rush your cases. Simply check “Yes” next to the “Rush if possible” option when placing your order. An additional fee will apply.', 'open_by_default' => 0 ),
			array( 'question' => 'What kind of impressions are acceptable to send ?', 'answer' => 'We accept both digital scans (intraoral scans) and traditional stone model/PVS impressions, which will be poured into study models. Capture all tissue anatomy in edentulous spaces and the entire arch of interest. We prefer both a bite registration and an impression or scan of the opposing arch.', 'open_by_default' => 0 ),
		),
		'quick_links'   => array(),
		'corner_rounding' => 'none',
	),
);

// ------------------------------------------------------------------- page
$page = get_page_by_path( 'home-final' );
$page_id = $page ? $page->ID : wp_insert_post( array(
	'post_type'   => 'page',
	'post_title'  => 'Home (Final)',
	'post_name'   => 'home-final',
	'post_status' => 'publish',
) );

// Clear any earlier seed so removed rows don't linger.
global $wpdb;
$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->postmeta} WHERE post_id = %d AND (meta_key LIKE %s OR meta_key LIKE %s)", $page_id, 'page_builder%', '\_page_builder%' ) );

update_field( 'field_page_builder', $rows, $page_id );
WP_CLI::success( "Home (Final) = $page_id " . get_permalink( $page_id ) );
