<?php
/**
 * Seeds the "FAQ" page (Figma 10452:13728, section 9931:11066 "Contact Us & FAQ") at /faq/. Run with:
 *   docker cp tools/seed-lib.php tools/faq-content.json tools/seed-faq.php threeddx_app:/tmp/  (one file per docker cp)
 *   docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/seed-faq.php
 * Idempotent. Questions and answers come from tools/faq-content.json (copied from the Figma topic variants);
 * five iSmile answers are still "[Answer pending from client]" in Figma.
 */

require_once __DIR__ . '/seed-lib.php';

$f    = 'batch4/faq/';
$band = fn( $top, $bottom ) => array( 'band_top' => $top, 'band_bottom' => $bottom );
$json = json_decode( file_get_contents( __DIR__ . '/faq-content.json' ), true );

$topics = array();
foreach ( $json as $name => $qs ) {
	$topics[] = array(
		'name'      => $name,
		'questions' => array_map( fn( $q ) => array( 'question' => $q[0], 'answer' => $q[1] ), $qs ),
	);
}

$rows = array(
	array(
		'acf_fc_layout'    => 'workflow_solution-hero',
		'design'           => 'batch3',
		'breadcrumbs'      => array(
			array( 'label' => 'Home', 'url' => home_url( '/' ) ),
			array( 'label' => 'FAQ', 'url' => '' ),
		),
		'breadcrumb_sep'   => 'chevron',
		'heading_line_1'   => 'Frequently asked questions',
		'heading_line_2'   => '',
		'paragraphs'       => array(
			array( 'text' => 'Answers about ordering, turnaround, scans, radiology reports, surgical guides, full-arch cases, zirconia and iSmile.' ),
		),
		'lead_large'       => 0,
		'lead_box'         => 0,
		'full_bleed'       => 1,
		'photo_crop'       => 'cover',
		'glossy_header'    => 0,
		'button'           => array( 'link' => seed_link( 'Get in touch with us', '#get-in-touch' ), 'style' => 'primary', 'icon' => 'none' ),
		'secondary_button' => array( 'link' => '', 'style' => 'outline', 'icon' => 'none' ),
		'background_image' => seed_media( $f . 'hero.jpg', 'Dental clinic treatment room' ),
		'corner_rounding'  => 'bottom',
		'min_height'       => 556,
	),
	array(
		'acf_fc_layout' => 'cards_faq-hub',
		'eyebrow'       => 'FAQ',
		'heading'       => 'Browse questions by topic',
		'topics'        => $topics,
	) + $band( 112, 112 ),
	array(
		'acf_fc_layout' => 'cards_contact-band',
		'eyebrow'       => 'Still have questions?',
		'heading'       => 'Get in touch with us',
		'text'          => 'We are available 8:00 AM – 8:00PM Eastern Standard Time (EST) from Monday to Friday (except federal holidays).',
		'channels'      => array(
			array( 'label' => 'Call our toll free number: 1-866-834-7925', 'link' => 'tel:18668347925' ),
			array( 'label' => 'info@3ddx.com or cs@3ddx.com', 'link' => 'mailto:info@3ddx.com' ),
			array( 'label' => 'Whatsapp Support: 1-866-834-7925', 'link' => 'https://wa.me/18668347925' ),
			array( 'label' => 'Website live chat', 'link' => '' ),
		),
		'button'        => seed_link( 'Contact Us', home_url( '/contact-us/' ) ),
	) + $band( 96, 96 ),
);

seed_page(
	'faq',
	'FAQ',
	$rows,
	'FAQ: Ordering, Turnaround, Scans, Surgical Guides & More | 3DDX',
	'Answers about ordering and turnaround, scans and records, radiology reports, surgical guides, full-arch cases, zirconia pricing and iSmile clear aligners.'
);
