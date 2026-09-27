<?php
/**
 * Functions which enhance the theme by hooking into WordPress
 *
 * @package threeddx
 */

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function threeddx_body_classes( $classes ) {
	// Adds a class of hfeed to non-singular pages.
	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}

	// Hero with the Figma full-bleed backdrop: the header's utility bar sits over the image (_header-overlay.scss).
	if ( threeddx_has_full_bleed_hero() ) {
		$classes[] = 'has-full-bleed-hero';
	}

	return $classes;
}
add_filter( 'body_class', 'threeddx_body_classes' );

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function threeddx_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'threeddx_pingback_header' );
