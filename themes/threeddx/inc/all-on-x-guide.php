<?php
/** Canonical URL for the All-on-X article. @package threeddx */

defined( 'ABSPATH' ) || exit;

function threeddx_all_on_x_duplicate( $slug ) {
	return in_array( $slug, array( 'all-on-x-a-complete-guide-to-full-arch-guided-surgery', 'all-on-x-guide-long-form' ), true );
}

function threeddx_all_on_x_url( $url ) {
	$path = wp_parse_url( $url, PHP_URL_PATH );
	return $path && threeddx_all_on_x_duplicate( basename( untrailingslashit( $path ) ) ) ? home_url( '/all-on-x-guide/' ) : $url;
}

add_action( 'template_redirect', function () {
	if ( ! is_singular() || is_preview() || ! threeddx_all_on_x_duplicate( get_queried_object()->post_name ) ) {
		return;
	}
	$guide = get_page_by_path( 'all-on-x-guide' );
	if ( $guide && 'publish' === $guide->post_status ) {
		wp_safe_redirect( get_permalink( $guide ), 301 );
		exit;
	}
}, 1 );

add_filter( 'post_link', 'threeddx_all_on_x_url' );
add_filter( 'page_link', 'threeddx_all_on_x_url' );

add_filter( 'wpseo_exclude_from_sitemap_by_post_ids', function ( $ids ) {
	foreach ( array( 'post' => 'all-on-x-a-complete-guide-to-full-arch-guided-surgery', 'page' => 'all-on-x-guide-long-form' ) as $type => $slug ) {
		$duplicate = get_page_by_path( $slug, OBJECT, $type );
		if ( $duplicate ) {
			$ids[] = $duplicate->ID;
		}
	}
	return $ids;
} );
