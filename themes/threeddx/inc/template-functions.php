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
	// The new home page (template-home-v2.php) opens with the same kind of full-bleed hero (Figma 6824:15715).
	// Every solution hero gets the same glass header as the home page, with or without the full-bleed backdrop (MagnetiX, Chairside Assistance).
	if ( threeddx_has_full_bleed_hero() || threeddx_has_motion_hero() || is_page_template( 'template-home-v2.php' ) ) {
		$classes[] = 'has-full-bleed-hero';
	}

	// Solution hero's "Dark Glossy Header" option (e.g. Chairside Assistance): a darker, glossy header over the hero (_header-overlay.scss).
	if ( threeddx_has_motion_hero() && (bool) get_post_meta( get_queried_object_id(), 'page_builder_0_glossy_header', true ) ) {
		$classes[] = 'has-glossy-header';
	}

	// Hero Banner's "Home" layout (2026 home page, Figma 7974:42662): the video runs up under the
	// header, which takes the dark glossy glass when the hero's "Dark Glossy Header" is on.
	if ( is_singular() ) {
		$page_id = get_queried_object_id();
		$layouts = get_post_meta( $page_id, 'page_builder', true );

		if ( is_array( $layouts ) && ! empty( $layouts[0] ) && 'hero_banner' === $layouts[0]
			&& 'home' === get_post_meta( $page_id, 'page_builder_0_layout_style', true ) ) {
			$classes[] = 'has-full-bleed-hero';
			$classes[] = 'has-home-hero';

			if ( (bool) get_post_meta( $page_id, 'page_builder_0_glossy_header', true ) ) {
				$classes[] = 'has-glossy-header';
			}
		}
	}

	return array_unique( $classes );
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
