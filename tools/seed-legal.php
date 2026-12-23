<?php
/**
 * Seeds the Legal pages (Figma section 10350:14441 "08 · Legal"): Privacy Policy (10350:14442) at
 * /privacy-policy/, Terms and Conditions (10350:14754) at /terms-and-conditions/ and License
 * (10350:15001) at /license/. Run with:
 *   docker cp tools/seed-lib.php threeddx_app:/tmp/ ; docker cp tools/seed-legal.php threeddx_app:/tmp/
 *   docker cp tools/old-site-legal.json threeddx_app:/tmp/
 *   docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/seed-legal.php
 * Idempotent. Privacy and terms sections use the reference legal content.
 */

require_once __DIR__ . '/seed-lib.php';

$band = fn( $top, $bottom ) => array( 'band_top' => $top, 'band_bottom' => $bottom );
$p1   = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.';
$p2   = 'Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.';
$list = "- Lorem ipsum dolor sit amet, consectetur adipiscing elit.\n- Sed do eiusmod tempor incididunt ut labore et dolore.\n- Ut enim ad minim veniam, quis nostrud exercitation.";
$two  = "$p1\n$p2";
$lst  = "$p1\n$list\n$p2";
$hero = seed_media( 'batch5/legal/hero.jpg', 'Dental clinic' );
$legal_reference   = json_decode( file_get_contents( __DIR__ . '/old-site-legal.json' ), true );
$privacy_reference = array_column( $legal_reference['privacy'], 'text', 'heading' );
$terms_sections    = array_map(
	fn( $section ) => array(
		'heading'   => $section['heading'],
		'toc_label' => '',
		'text'      => $section['text'],
	),
	$legal_reference['terms']
);

$legal_hero = fn( $title ) => array(
	'acf_fc_layout'    => 'cards_centered-hero',
	'label'            => 'Legal',
	'heading'          => $title,
	'text'             => 'Last updated: November 2026',
	'background_image' => $hero,
	'height'           => 360,
);

// Sections from [heading, has list?]; the sidebar design numbers its headings.
$sections = function ( $items, $numbered_headings ) use ( $two, $lst ) {
	$out = array();
	foreach ( $items as $i => $item ) {
		$title = $item[0];
		$out[] = array(
			'heading'   => $numbered_headings ? ( $i + 1 ) . '. ' . $title : $title,
			'toc_label' => '',
			'text'      => $item[2] ?? ( $item[1] ? $lst : $two ),
		);
	}
	return $out;
};

$pages = array(
	'privacy-policy'       => array(
		'Privacy Policy',
		array(
			$legal_hero( 'Privacy Policy' ),
			array(
				'acf_fc_layout' => 'cards_legal-body',
				'design'        => 'sidebar',
				'toc_title'     => 'On this page',
				'sections'      => $sections( array(
					array( 'Introduction', 0 ),
					array( 'Information We Collect', 1, preg_replace( '/^[a-k]\\)\\s*/m', '- ', $privacy_reference['Types of personal data we process'] ) ),
					array( 'How We Use Information', 0 ),
					array( 'Sharing & Disclosure', 1 ),
					array( 'Data Security', 0, $privacy_reference['Security measures used to protect the personal data'] ),
					array( 'Your Rights', 1, $privacy_reference['Data Subject Rights'] ),
					array( 'Contact Us', 0 ),
				), true ),
			) + $band( 96, 96 ),
		),
		'Privacy Policy | 3DDX',
		'How 3D Diagnostix (3DDX) collects, uses and protects your information.',
	),
	'terms-and-conditions' => array(
		'Terms and Conditions',
		array(
			$legal_hero( 'Terms and Conditions' ),
			array(
				'acf_fc_layout' => 'cards_legal-body',
				'design'        => 'numbered',
				'toc_title'     => 'On this page',
				'sections'      => $terms_sections,
			) + $band( 96, 96 ),
		),
		'Terms and Conditions | 3DDX',
		'The terms that apply when you use 3D Diagnostix (3DDX) services and this website.',
	),
	'license'              => array(
		'License',
		array(
			$legal_hero( 'License' ),
			array(
				'acf_fc_layout' => 'cards_reason-grid',
				'design'        => 'outline',
				'heading'       => '',
				'cards'         => array(
					array( 'icon' => 'b2b-check-verified', 'title' => 'Permitted', 'text' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore.' ),
					array( 'icon' => 'legal-alert', 'title' => 'Restricted', 'text' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore.' ),
					array( 'icon' => 'legal-settings', 'title' => 'Termination', 'text' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore.' ),
				),
			) + $band( 80, 0 ),
			array(
				'acf_fc_layout' => 'cards_legal-body',
				'design'        => 'divided',
				'toc_title'     => 'On this page',
				'sections'      => $sections( array( array( 'Overview', 0 ), array( 'Grant of License', 1 ), array( 'Permitted Use', 0 ), array( 'Restrictions', 1 ), array( 'Third-Party Software', 0 ), array( 'Termination', 1 ), array( 'Contact Us', 0 ) ), true ),
			) + $band( 56, 96 ),
		),
		'License | 3DDX',
		'The license terms for 3D Diagnostix (3DDX) software and content.',
	),
);

foreach ( $pages as $slug => $p ) {
	seed_page( $slug, $p[0], $p[1], $p[2], $p[3] );
	$page = get_page_by_path( $slug );
	if ( $page && 'publish' !== $page->post_status ) {
		wp_update_post( array( 'ID' => $page->ID, 'post_status' => 'publish' ) );
	}
}
