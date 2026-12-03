<?php
/**
 * Seeds the two article page designs (Batch 4 Learning Center): Figma 9848:69363 "Article Page V2" (with steps) at
 * /all-on-x-guide/ and 9848:69683 "Article Page V3" (long-form) at /all-on-x-guide-long-form/. Run with:
 *   docker cp tools/seed-lib.php threeddx_app:/tmp/ && docker cp tools/seed-articles.php threeddx_app:/tmp/
 *   docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/seed-articles.php
 * Idempotent: media are reused by source path, the pages by slug.
 *
 * Both Figma frames carry the same article ("All-on-X: A Complete Guide to Full Arch Guided Surgery") in two layouts.
 * The hero photo is the Webinars & Articles one. "Start a Case", "View all articles" and the related cards' links
 * are placeholders until those pages exist (the related cards link the article grid on /webinars-articles/).
 */

require_once __DIR__ . '/seed-lib.php';

$a    = 'batch4/article/';
$wa   = 'batch4/webinars-articles/';
$band = fn( $top, $bottom ) => array( 'band_top' => $top, 'band_bottom' => $bottom );

$hero = array(
	'acf_fc_layout'    => 'workflow_solution-hero',
	'design'           => 'batch3',
	'breadcrumbs'      => array(
		array( 'label' => 'Home', 'url' => home_url( '/' ) ),
		array( 'label' => 'Learning Center', 'url' => '' ),
		array( 'label' => 'Articles', 'url' => home_url( '/webinars-articles/' ) ),
		array( 'label' => 'All-on-X Guide', 'url' => '' ),
	),
	'heading_line_1'   => 'All-on-X: A Complete Guide to',
	'heading_line_2'   => 'Full Arch Guided Surgery',
	'paragraphs'       => array(),
	'lead_large'       => 0,
	'lead_box'         => 0,
	'full_bleed'       => 1,
	'photo_crop'       => 'cover',
	'glossy_header'    => 0,
	'button'           => array( 'link' => '', 'style' => 'primary', 'icon' => 'none' ),
	'secondary_button' => array( 'link' => '', 'style' => 'outline', 'icon' => 'none' ),
	'background_image' => seed_media( $wa . 'hero.jpg', 'Dentist watching a recorded webinar on a laptop' ),
	'corner_rounding'  => 'bottom',
	'padding_top'      => 219,
	'min_height'       => 478,
);

$body = fn( $design, $blocks ) => array(
	'acf_fc_layout' => 'cards_article-body',
	'design'        => $design,
	'toc_title'     => 'On this page',
	'share_title'   => 'Share this article',
	'sidebar_cta'   => array(
		'title'  => 'Planning an All‑on‑X case?',
		'text'   => 'Send your records and our team will help plan the guide around the final restoration.',
		'button' => seed_link( 'Start a Case', '#' ),
	),
	'category'      => 'Guided Surgery',
	'author'        => '3DDX Clinical Team',
	'read_time'     => '8 min read',
	'lead'          => 'A practical guide to planning, guide design, and predictable full-arch implant treatment.',
	'image'         => seed_media( $a . 'hero.jpg', 'Clear surgical guide held in a gloved hand' ),
	'glance'        => array(
		'label' => 'At a glance',
		'text'  => 'A restorative-led, digitally planned workflow helps the clinical team align anatomy, prosthetics, and guide design before surgery.',
	),
	'blocks'        => $blocks,
	'tags'          => 'All-on-X, Guided Surgery, Full-Arch, Surgical Guides',
) + $band( 80, 96 );

$section = fn( $heading, $text, $bullets = '' ) => array( 'type' => 'section', 'heading' => $heading, 'text' => $text, 'bullets' => $bullets, 'steps' => array(), 'image' => '', 'caption' => '', 'toc' => '' );
$quote   = array( 'type' => 'quote', 'heading' => '', 'text' => 'Clinical takeaway: Start with the restorative outcome, align the team on a verified digital plan, and check guide fit before surgery.', 'bullets' => '', 'steps' => array(), 'image' => '', 'caption' => '', 'toc' => 'Clinical takeaway' );
$closing = 'Share the final plan and guide design with the full team. Clear checkpoints before surgery help everyone understand the sequence, responsibilities, and expected restorative outcome.';

$related = array(
	'acf_fc_layout' => 'cards_article-grid',
	'heading'       => 'Continue exploring',
	'intro'         => 'More guides on digital implantology and full-arch restoration.',
	'tint_band'     => 1,
	'all_link'      => seed_link( 'View all articles', home_url( '/webinars-articles/' ) ),
	'articles'      => array(
		array( 'image' => seed_media( $wa . 'article-2.jpg', 'What Is a Stackable Surgical Guide and When Do You Need One?' ), 'badge' => '', 'title' => 'What Is a Stackable Surgical Guide and When Do You Need One?', 'link' => seed_link( 'Explore more', '#' ) ),
		array( 'image' => seed_media( $wa . 'article-4.jpg', 'Full Arch Zirconia vs. Acrylic Hybrids: What Dentists Need to Know' ), 'badge' => '', 'title' => 'Full Arch Zirconia vs. Acrylic Hybrids: What Dentists Need to Know', 'link' => seed_link( 'Explore more', '#' ) ),
		array( 'image' => seed_media( $wa . 'article-7.jpg', 'All-on-X vs All-on-4: Key Differences in Full-Arch Implantology' ), 'badge' => '', 'title' => 'All-on-X vs All-on-4: Key Differences in Full-Arch Implantology', 'link' => seed_link( 'Explore more', '#' ) ),
	),
) + $band( 96, 96 );

$cta = array(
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
	'bg_image'         => seed_media( $wa . 'cta-bg.jpg' ),
	'corner_rounding'  => 'none',
) + $band( 0, 96 );

$v2 = array(
	array(
		'type'    => 'steps',
		'heading' => '',
		'text'    => '',
		'bullets' => '',
		'steps'   => array(
			array( 'title' => 'Start with complete records', 'text' => 'Bring together CBCT data, an intraoral scan, photographs, and a clear prosthetic plan. Consistent records let the team evaluate bone, soft tissue, and restorative space in one coordinated view.' ),
			array( 'title' => 'Plan around the restoration', 'text' => 'Set the intended tooth position first, then evaluate implant distribution, angulation, and restorative clearance. Review the proposed plan with the restorative and surgical teams before finalizing the guide.' ),
			array( 'title' => 'Design and verify the guide', 'text' => 'Choose stable support and sleeves that suit the planned trajectory. Confirm seating, fixation, access, and irrigation, then verify the design against the scans before manufacturing.' ),
		),
		'image'   => '',
		'caption' => '',
		'toc'     => '',
	),
	$section( 'A coordinated digital workflow', $closing ),
	$quote,
);

$v3 = array(
	$section( 'Why planning comes first', "Full-arch cases involve many decisions that affect each other: implant position, prosthetic space, soft tissue, and the final tooth setup. When these decisions are made separately, small differences can add up and change the final result.\n\nA digital plan brings all of this information into one view. The clinical team can review the case together, agree on the restorative goal, and design the surgical guide around it before the day of surgery." ),
	$section( 'What the team should review', 'Before the plan is approved, it helps to check a short list of items with everyone involved in the case:', "Quality and alignment of CBCT data and intraoral scans\nAvailable bone and soft tissue at each implant site\nRestorative space and the planned tooth position\nGuide support, fixation, and surgical access" ),
	array( 'type' => 'image', 'heading' => '', 'text' => '', 'bullets' => '', 'steps' => array(), 'image' => seed_media( $a . 'inline.jpg', 'Clinicians reviewing a case at the dental chair' ), 'caption' => 'Reviewing the digital plan with the restorative and surgical teams.', 'toc' => '' ),
	$section( 'Designing a guide you can trust', "The guide should follow the approved plan, not replace it. Stable support, correct sleeve selection, and clear access for irrigation all help the guide perform as expected during surgery.\n\nOnce the design is complete, verify it against the original scans. Checking fit and seating at this stage is faster and safer than solving problems in the operating room." ),
	$section( 'Bringing it together', $closing ),
	$quote,
);

$seo_t = 'All-on-X: A Complete Guide to Full Arch Guided Surgery | 3DDX';
$seo_d = 'A practical guide to planning, guide design and predictable full-arch implant treatment: complete records, restorative-led planning and verified surgical guides.';

seed_page( 'all-on-x-guide', 'All-on-X: A Complete Guide to Full Arch Guided Surgery', array( $hero, $body( 'steps', $v2 ), $related, $cta ), $seo_t, $seo_d );
seed_page( 'all-on-x-guide-long-form', 'All-on-X: A Complete Guide to Full Arch Guided Surgery (Long-form)', array( $hero, $body( 'long', $v3 ), $related, $cta ), $seo_t, $seo_d );
