<?php
/**
 * Figma vs live fixes of 2026-12-16 (content part), after Aia's answers to the
 * comparison report (qa-review/figma-vs-live-2026-12-16.md):
 *   - heroes follow Figma's new 707px page hero: each page's hero photo is the
 *     Figma "Header image (below nav)" frame exported at 2x with its tone layers
 *     (theme assets/figma-2026-12/hero/), so it shows exactly as in Figma;
 *   - photos are swapped to the Figma ones (assets/figma-2026-12/photos/, see
 *     the $photos list), each exported at the size Figma shows it.
 * Run with:
 *   docker cp tools/seed-lib.php threeddx_app:/tmp/ && docker cp tools/figma-fixes-2026-12-16.php threeddx_app:/tmp/
 *   docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/figma-fixes-2026-12-16.php
 * Idempotent.
 */

require_once __DIR__ . '/seed-lib.php';

// Page slug => hero photo (assets/figma-2026-12/hero/<file>.jpg).
$heroes = array(
	'all-on-x'                                     => 'all-on-x',
	'magnetix-guided-surgery'                      => 'magnetix',
	'photogrammetry'                               => 'photogrammetry',
	'temporary-restorations-immediate-transitional' => 'temporary-restorations',
	'final-restorations'                           => 'final-restorations',
	'chairside-assistance'                         => 'chairside',
	'restorative-solutions'                        => 'restorative-legal',
	'crowns-bridges'                               => 'crowns-bridges',
	'implant-supported-restorations'               => 'implant-supported',
	'night-guards-splints'                         => 'night-guards',
	'veneers'                                      => 'veneers',
	'removable-restorations'                       => 'removables',
	'guided-surgery-solutions'                     => 'guided-surgery',
	'cbct-scan-analysis'                           => 'cbct',
	'ismile-clear-aligners'                        => 'ismile',
	'mobile-lab-support'                           => 'mobile-lab',
	'3ddx-ai-planning'                             => 'ai-planning',
	'digital-design-services'                      => 'digital-design',
	'digital-solutions'                            => 'digital-hub',
	'scanning-solutions'                           => 'scanning',
	'guided-surgery-kits'                          => 'guided-surgery-kits',
	'aox-kit'                                      => 'aox-kit',
	'3d-printing-solutions'                        => '3d-printing',
	'education-hub'                                => 'education-hub',
	'webinars-articles'                            => 'webinars-articles',
	'workflow-hub'                                 => 'workflow-hub',
	'company'                                      => 'company',
	'contact-us'                                   => 'contact',
	'faq'                                          => 'faq',
	'b2b-solutions'                                => 'b2b',
	'promotions'                                   => 'promotions',
	'privacy-policy'                               => 'restorative-legal',
	'terms-and-conditions'                         => 'restorative-legal',
	'license'                                      => 'restorative-legal',
);

foreach ( $heroes as $slug => $file ) {
	$page = get_page_by_path( $slug );
	if ( ! $page ) {
		WP_CLI::warning( "no page $slug" );
		continue;
	}
	$layouts = get_post_meta( $page->ID, 'page_builder', true );
	if ( ! is_array( $layouts ) || ! in_array( $layouts[0] ?? '', array( 'workflow_solution-hero', 'workflow_hero-banner', 'cards_centered-hero' ), true ) ) {
		WP_CLI::warning( "$slug: first row is not a page hero" );
		continue;
	}
	$id = seed_media( 'figma-2026-12/hero/' . $file . '.jpg' );
	if ( $id ) {
		update_post_meta( $page->ID, 'page_builder_0_background_image', $id );
		WP_CLI::log( "$slug hero => $id" );
	}
}

// Closing CTA banners (cards_cta-container), as in Figma: the "Ready when you are" pill above
// the heading, which is two lines, the first white and the second blue (trailing ? or . white).
$b = fn( $white, $blue, $end = '' ) => $white . '<br><span class="text-primary-500">' . $blue . '</span>' . $end;
$ctas = array(
	'magnetix-guided-surgery'                      => $b( 'Ready to Execute', 'Full-Arch Cases with Confidence', '?' ),
	'photogrammetry'                               => $b( 'Ready to move from', 'implant placement to predictable restoration', '?' ),
	'temporary-restorations-immediate-transitional' => $b( 'Ready to Deliver', 'Immediate Function With Confidence', '?' ),
	'final-restorations'                           => $b( 'Ready to Move Into the', 'Final Restorative Phase', '?' ),
	'chairside-assistance'                         => $b( 'Benefit from 3DDX Expertise', 'Into Your Operatory' ),
	'crowns-bridges'                               => $b( 'Ready to Simplify Your', 'Crown &amp; Bridge Workflow', '?' ),
	'implant-supported-restorations'               => $b( 'Ready to Simplify Your Implant', 'Restorative Workflow', '?' ),
	'night-guards-splints'                         => $b( 'Ready to Protect and Stabilize', 'Your Restorative Work', '?' ),
	'veneers'                                      => $b( 'Create Beautiful Smiles With', 'Digitally Designed Veneers' ),
	'removable-restorations'                       => $b( 'Support Every Stage of Treatment', 'With 3DDX Removable Restorations' ),
	'guided-surgery-solutions'                     => $b( 'Ready to Start Your', 'Guided Surgery Case', '?' ),
	'cbct-scan-analysis'                           => $b( 'Request Your', 'CBCT Radiology Report' ),
	'ismile-clear-aligners'                        => $b( 'Ready to Start', 'an iSmile Case', '?' ),
	'mobile-lab-support'                           => $b( 'Ready to Bring the 3DDX Workflow', 'to Your Practice', '?' ),
	'3ddx-ai-planning'                             => $b( 'Ready to Move Your', 'Next Case Forward', '?' ),
	'digital-design-services'                      => $b( 'Your Manufacturing Workflow', 'Starts With the Right Design' ),
	'scanning-solutions'                           => $b( 'Find Your Scanning Solution', 'With 3DDX' ),
	'guided-surgery-kits'                          => $b( 'Complete Your Guided Surgery', 'Workflow With 3DDX' ),
	'aox-kit'                                      => $b( 'Capture With Confidence.', 'Move Forward With Clarity', '.' ),
	'3d-printing-solutions'                        => $b( 'Build Your In-Office Printing', 'Workflow With 3DDX' ),
	'webinars-articles'                            => $b( 'Looking for more webinars and', 'educational video content', '?' ),
	'contact-us'                                   => $b( 'Prefer to Start a', 'Case Right Away', '?' ),
	'b2b-solutions'                                => $b( 'Let\'s Build a Better', 'Workflow Together' ),
);
foreach ( $ctas as $slug => $title ) {
	$page    = get_page_by_path( $slug );
	$layouts = $page ? get_post_meta( $page->ID, 'page_builder', true ) : array();
	$rows    = array_keys( (array) $layouts, 'cards_cta-container', true );
	if ( ! $rows ) {
		WP_CLI::warning( "$slug: no CTA container" );
		continue;
	}
	$i = end( $rows ); // The closing banner is the last CTA container on the page.
	update_post_meta( $page->ID, "page_builder_{$i}_badge_text", 'Ready when you are' );
	update_post_meta( $page->ID, "page_builder_{$i}_title", $title );
	WP_CLI::log( "$slug CTA [$i] updated" );
}

// Temporary Restorations: Figma's closing banner has a second button, "Request Chairside Support".
$temp = get_page_by_path( 'temporary-restorations-immediate-transitional' );
if ( $temp ) {
	$rows = array_keys( (array) get_post_meta( $temp->ID, 'page_builder', true ), 'cards_cta-container', true );
	$i    = end( $rows );
	update_post_meta( $temp->ID, "page_builder_{$i}_secondary_button_link", seed_link( 'Request Chairside Support', wp_make_link_relative( get_permalink( get_page_by_path( 'chairside-assistance' ) ) ) ) );
	update_post_meta( $temp->ID, "page_builder_{$i}_secondary_button_style", 'outline' );
}

// Crowns & Bridges materials and Removables "More Than a Transitional Prosthesis": every card shown
// (no scroll box), the first one active (outlined), as in Figma.
foreach ( array( 'crowns-bridges', 'removable-restorations' ) as $slug ) {
	$page = get_page_by_path( $slug );
	$rows = $page ? array_keys( (array) get_post_meta( $page->ID, 'page_builder', true ), 'workflow_steps', true ) : array();
	foreach ( $rows as $i ) {
		update_post_meta( $page->ID, "page_builder_{$i}_active_step", 1 );
		update_post_meta( $page->ID, "page_builder_{$i}_cards_scroll", 0 );
	}
}

// 3D Printing Solutions: the product names and renders from Figma 9123:50674 in place of the
// "Product Name" placeholders (SprintRay row 1, Shining 3D row 2). Each new product keeps the
// group's first product link.
$catalog = array(
	1 => array(
		array( array( 'Pro Series', 'sprintray-pro-series' ), array( 'NanoPrint', 'sprintray-nanoprint' ), array( 'Midas', 'sprintray-midas' ) ),
		array( array( 'NanoWash', 'sprintray-nanowash' ), array( 'NanoCure', 'sprintray-nanocure' ), array( 'PureCure2', 'sprintray-purecure2' ), array( 'ProWash S', 'sprintray-prowash-s' ) ),
		array( array( 'Surgical Guide', 'sprintray-surgical-guide' ), array( 'Dental Model', 'sprintray-dental-model' ), array( 'Night Guard', 'sprintray-night-guard' ), array( 'Denture Base & Teeth', 'sprintray-denture-base' ), array( 'Hybrid / Full-Arch', 'sprintray-hybrid-full-arch' ) ),
	),
	2 => array(
		array( array( 'AccuFab-L4D', 'shining-accufab-l4d' ), array( 'AccuFab-CEL', 'shining-accufab-cel' ), array( 'AccuFab-F1', 'shining-accufab-f1' ) ),
		array( array( 'FabWash', 'shining-fabwash' ), array( 'FabCure 2', 'shining-fabcure-2' ), array( 'FabCure N2', 'shining-fabcure-n2' ) ),
		array( array( 'All-on-X Provisional CX100', 'shining-cx100' ), array( 'Dental & Implant Model', 'shining-dental-implant-model' ), array( 'Denture Base DT01', 'shining-dt01' ), array( 'Splint', 'shining-splint' ), array( 'Surgical Guide', 'shining-surgical-guide' ) ),
	),
);
$printing = get_page_by_path( '3d-printing-solutions' );
if ( $printing ) {
	foreach ( $catalog as $row => $groups ) {
		foreach ( $groups as $g => $products ) {
			$base = "page_builder_{$row}_groups_{$g}_products";
			$link = get_post_meta( $printing->ID, "{$base}_0_link", true );
			foreach ( $products as $p => $product ) {
				update_post_meta( $printing->ID, "{$base}_{$p}_name", $product[0] );
				update_post_meta( $printing->ID, "_{$base}_{$p}_name", 'field_brand_catalog_product_name' );
				$id = seed_media( 'figma-2026-12/products/' . $product[1] . '.jpg' );
				if ( $id ) {
					update_post_meta( $printing->ID, "{$base}_{$p}_image", $id );
					update_post_meta( $printing->ID, "_{$base}_{$p}_image", 'field_brand_catalog_product_image' );
				}
				if ( $p > 0 && '' === get_post_meta( $printing->ID, "{$base}_{$p}_link", true ) && $link ) {
					update_post_meta( $printing->ID, "{$base}_{$p}_link", $link );
					update_post_meta( $printing->ID, "_{$base}_{$p}_link", 'field_brand_catalog_product_link' );
				}
			}
			update_post_meta( $printing->ID, $base, count( $products ) );
			if ( count( $products ) <= 3 ) {
				update_post_meta( $printing->ID, "page_builder_{$row}_groups_{$g}_arrow", 'none' );
			}
		}
	}
	WP_CLI::log( '3D Printing products set' );
}

// Education Hub CEO videos: the Figma title (9123:51141) on every card, no "[Video title]".
$edu = get_page_by_path( 'education-hub' );
if ( $edu ) {
	$rows = array_keys( (array) get_post_meta( $edu->ID, 'page_builder', true ), 'cards_video-gallery', true );
	foreach ( $rows as $i ) {
		$n = (int) get_post_meta( $edu->ID, "page_builder_{$i}_videos", true );
		for ( $v = 0; $v < $n; $v++ ) {
			if ( false !== strpos( (string) get_post_meta( $edu->ID, "page_builder_{$i}_videos_{$v}_meta", true ), 'Khaled' ) ) {
				update_post_meta( $edu->ID, "page_builder_{$i}_videos_{$v}_title", 'ALL-ON-X: Case Acceptance & Common Failure Reasons' );
			}
		}
	}
}

// FAQ contact card (Figma 10791:13974): channel tiles read 'Label: value'.
$faq = get_page_by_path( 'faq' );
if ( $faq ) {
	$rows = array_keys( (array) get_post_meta( $faq->ID, 'page_builder', true ), 'cards_contact-band', true );
	foreach ( $rows as $i ) {
		update_post_meta( $faq->ID, "page_builder_{$i}_channels_1_label", 'Email at: info@3ddx.com or cs@3ddx.com' );
		update_post_meta( $faq->ID, "page_builder_{$i}_channels_3_label", 'Website: Live chat' );
	}
}

// Closing CTA backgrounds: each Batch 3 page and B2B has its own photo in Figma (they all shared cta-bg-6).
foreach ( array( 'guided-surgery-solutions', 'cbct-scan-analysis', 'ismile-clear-aligners', 'mobile-lab-support', '3ddx-ai-planning', 'digital-design-services', 'b2b-solutions' ) as $slug ) {
	$page = get_page_by_path( $slug );
	if ( ! $page ) {
		continue;
	}
	$id = seed_media( 'figma-2026-12/cta/' . $slug . '.png' );
	foreach ( array_keys( (array) get_post_meta( $page->ID, 'page_builder', true ), 'cards_cta-container', true ) as $i ) {
		if ( $id ) {
			update_post_meta( $page->ID, "page_builder_{$i}_bg_image", $id );
		}
	}
}

// Temporary Restorations: Figma 8630:8424 sets the pathways heading on two lines.
$temp = get_page_by_path( 'temporary-restorations-immediate-transitional' );
if ( $temp ) {
	update_post_meta( $temp->ID, 'page_builder_2_heading_workflow', 'Temporary Restoration<br>Pathways' );
}

// Home hero: the header video had gone missing from the field (only the poster showed); put it back.
$front = (int) get_option( 'page_on_front' );
if ( $front && ! get_post_meta( $front, 'page_builder_0_background_video', true ) ) {
	$vid = seed_media( 'home-v2/video/3ddx-website-header-2026.mp4' );
	if ( $vid ) {
		update_post_meta( $front, 'page_builder_0_background_video', $vid );
	}
}

// Photos: [ page slug, meta key, asset file under figma-2026-12/photos/ ].
$photos = array();
if ( file_exists( __DIR__ . '/figma-photos-2026-12-16.php' ) ) {
	$photos = require __DIR__ . '/figma-photos-2026-12-16.php';
}
foreach ( $photos as $row ) {
	list( $slug, $key, $file ) = $row;
	$page = get_page_by_path( $slug );
	if ( ! $page ) {
		WP_CLI::warning( "no page $slug" );
		continue;
	}
	if ( '' === get_post_meta( $page->ID, $key, true ) && ! metadata_exists( 'post', $page->ID, $key ) ) {
		WP_CLI::warning( "$slug: no $key" );
		continue;
	}
	$id = seed_media( 'figma-2026-12/photos/' . $file );
	if ( $id ) {
		update_post_meta( $page->ID, $key, $id );
		WP_CLI::log( "$slug $key => $id" );
	}
}

wp_cache_flush();
