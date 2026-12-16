<?php
/**
 * Aia's to-do list of 2026-12-16 (content part; the header, footer form and demo booking are theme code).
 * Run with:
 *   docker cp tools/todo-2026-12-16.php threeddx_app:/tmp/
 *   docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/todo-2026-12-16.php
 * Idempotent.
 *
 * - Footer: "Services" becomes "Promotions" (/promotions/).
 * - Implant-Supported Restorations: the tutorial video is 3DDX's own YouTube upload
 *   "How to Create a Temporary Restoration Order with 3DDX | Step-by-Step Upload Tutorial".
 * - Company: Chicago Implant Institute loses its link (chicagoimplantinstitute.com now redirects to a recipe
 *   site and no official site could be found); Vatech EzScan points to Vatech's EzScan page (vatech.uk.com;
 *   vatechezscan.com doesn't exist and Vatech America has no EzScan page).
 * - Buttons that went to "#" open the matching page: Home "Explore ..." tabs, Promotions "Learn more ...",
 *   Digital Design Services "Explore Design Services" (Contact Us, the Figma prototype target for CTAs).
 */

// Sets every link array {title,url} whose url is "#" or empty and whose title is in $map.
$relink = function ( &$data, $map, &$n ) use ( &$relink ) {
	if ( ! is_array( $data ) ) {
		return;
	}
	if ( isset( $data['title'] ) && array_key_exists( 'url', $data ) && is_string( $data['title'] ) && in_array( $data['url'], array( '#', '' ), true ) ) {
		$t = trim( wp_strip_all_tags( html_entity_decode( $data['title'], ENT_QUOTES, 'UTF-8' ) ) );
		if ( isset( $map[ $t ] ) ) {
			$data['url'] = $map[ $t ];
			++$n;
		}
	}
	foreach ( $data as &$v ) {
		$relink( $v, $map, $n );
	}
};
$page_url = fn( $slug ) => wp_make_link_relative( get_permalink( get_page_by_path( $slug ) ) );

$links = array(
	'home'                    => array(
		'Explore MagnetiX'                 => $page_url( 'magnetix-guided-surgery' ),
		'Explore Digital Design Solutions' => $page_url( 'digital-design-services' ),
		'Explore 3DDX AI'                  => $page_url( '3ddx-ai-planning' ),
		'Explore All-On-X'                 => $page_url( 'all-on-x' ),
		'Explore iSmile'                   => $page_url( 'ismile-clear-aligners' ),
		'Explore Restorations'             => $page_url( 'restorative-solutions' ),
	),
	'promotions'              => array(
		'Learn more about surgical guides'       => $page_url( 'guided-surgery-solutions' ),
		'Watch the 3-minute tutorial'            => $page_url( '3ddx-ai-planning' ),
		'Learn more about full-arch restorations' => $page_url( 'final-restorations' ),
		'Learn more about pterygoid cases'       => $page_url( 'all-on-x' ),
		'Learn more about digital zirconia'      => $page_url( 'final-restorations' ),
		'Learn more about crowns'                => $page_url( 'crowns-bridges' ),
	),
	'digital-design-services' => array(
		'Explore Design Services' => $page_url( 'contact-us' ),
	),
);
foreach ( $links as $slug => $map ) {
	$page = 'home' === $slug ? get_post( (int) get_option( 'page_on_front' ) ) : get_page_by_path( $slug );
	$rows = get_field( 'page_builder', $page->ID );
	// Titles may carry an arrow ("Learn more about crowns →"): match without it.
	$map2 = array();
	foreach ( $map as $t => $u ) {
		$map2[ $t ]          = $u;
		$map2[ $t . ' →' ]   = $u;
	}
	$n = 0;
	$relink( $rows, $map2, $n );
	update_field( 'page_builder', $rows, $page->ID );
	WP_CLI::log( "{$page->post_name}: $n buttons linked" );
}

// Implant tutorial video.
$page = get_page_by_path( 'implant-supported-restorations' );
$rows = get_field( 'page_builder', $page->ID );
foreach ( $rows as &$row ) {
	if ( 'cards_video-title' === $row['acf_fc_layout'] && false !== stripos( $row['title'], 'Temporary Restoration' ) ) {
		$row['video_link'] = 'https://www.youtube.com/watch?v=g5YlqmP0ogA';
	}
}
unset( $row );
update_field( 'page_builder', $rows, $page->ID );
WP_CLI::log( 'Implant tutorial video set' );

// Company partner links.
$page = get_page_by_path( 'company' );
$rows = get_field( 'page_builder', $page->ID );
foreach ( $rows as &$row ) {
	if ( 'cards_partner-logos' === $row['acf_fc_layout'] ) {
		foreach ( $row['partners'] as &$p ) {
			if ( 'Chicago Implant Institute' === $p['name'] ) {
				$p['url'] = '';
			}
		}
		unset( $p );
	}
	if ( 'cards_integration-bento' === $row['acf_fc_layout'] ) {
		foreach ( $row['items'] as &$it ) {
			if ( 'Vatech EzScan' === ( $it['name'] ?? '' ) ) {
				$it['text'] = 'vatech.uk.com/ezscan-air';
				$it['link'] = array( 'title' => 'Vatech EzScan', 'url' => 'https://vatech.uk.com/ezscan-air/', 'target' => '_blank' );
			}
		}
		unset( $it );
	}
}
unset( $row );
update_field( 'page_builder', $rows, $page->ID );
WP_CLI::log( 'Company partner links fixed' );

// Footer: Services -> Promotions.
$cols = get_field( 'footer_columns', 'option' );
foreach ( $cols as &$col ) {
	foreach ( $col['links'] as &$link ) {
		if ( in_array( $link['label'], array( 'Services', 'Promotions' ), true ) ) {
			$link['label'] = 'Promotions';
			$link['url']   = get_permalink( get_page_by_path( 'promotions' ) );
		}
	}
}
unset( $col, $link );
update_field( 'footer_columns', $cols, 'option' );
WP_CLI::log( 'Footer: Services -> Promotions' );

// Saving the formatted Page Builder rows back adds a <br /> to every line break of the
// "br" textareas (Home: "Trusted By / Dental Professionals", "years in / Digital
// Dentistry"). Put them back to plain line breaks.
global $wpdb;
$br_rows = $wpdb->get_results( "SELECT meta_id, meta_value FROM {$wpdb->postmeta} WHERE meta_key REGEXP '^page_builder_[0-9]+_(heading|stats_[0-9]+_label)$' AND meta_value LIKE '%<br />%'" );
foreach ( $br_rows as $br_row ) {
	$wpdb->update( $wpdb->postmeta, array( 'meta_value' => preg_replace( '#(\s*<br\s*/?>\s*)+#i', "\n", $br_row->meta_value ) ), array( 'meta_id' => $br_row->meta_id ) );
}
wp_cache_flush();
WP_CLI::log( count( $br_rows ) . ' doubled line break field(s) repaired' );
