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

	// Hero markers. Since 19 Dec 2026 the header is solid black and the hero always starts below it
	// (_header-overlay.scss), so these classes no longer move the hero; they are kept as page markers.
	// The new home page (template-home-v2.php) opens with the same kind of full-bleed hero (Figma 6824:15715).
	// Every solution hero gets the same glass header as the home page, with or without the full-bleed backdrop (MagnetiX, Chairside Assistance).
	if ( threeddx_has_full_bleed_hero() || threeddx_has_motion_hero() || is_page_template( 'template-home-v2.php' ) ) {
		$classes[] = 'has-full-bleed-hero';
	}

	// Figma page hero of 24 Nov 2026 (_page-hero.scss): the hub hero banner and the centred hero (Legal, Contact)
	// also pull up behind the whole header, which sits on the hero's black band. The solution hero's
	// "Dark Glossy Header" option no longer applies: Figma's header is the same black bar on every page.
	if ( is_singular() ) {
		$first_layouts = get_post_meta( get_queried_object_id(), 'page_builder', true );
		if ( is_array( $first_layouts ) && ! empty( $first_layouts[0] ) && in_array( $first_layouts[0], array( 'workflow_hero-banner', 'cards_centered-hero' ), true ) ) {
			$classes[] = 'has-full-bleed-hero';
		}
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

/**
 * Open NewConnect sign-in links in a new tab across front-end templates.
 */
function threeddx_open_sign_in_links_in_new_tab( $html ) {
	$sign_in_url = 'https://3ddiagnostix.com/newconnect-ui/auth/sign-in';
	$tags        = new WP_HTML_Tag_Processor( $html );

	while ( $tags->next_tag( 'A' ) ) {
		if ( $sign_in_url !== $tags->get_attribute( 'href' ) ) {
			continue;
		}

		$tags->set_attribute( 'target', '_blank' );
		$rel = trim( (string) $tags->get_attribute( 'rel' ) );
		if ( ! preg_match( '/(?:^|\s)noopener(?:\s|$)/i', $rel ) ) {
			$tags->set_attribute( 'rel', trim( $rel . ' noopener' ) );
		}
	}

	return $tags->get_updated_html();
}

add_filter( 'template_include', function ( $template ) {
	if ( $template && class_exists( 'WP_HTML_Tag_Processor' ) ) {
		ob_start( 'threeddx_open_sign_in_links_in_new_tab' );
	}

	return $template;
}, PHP_INT_MAX );

/**
 * Length of a YouTube video as the Figma "3 Min" pill text ("4 MIN", or
 * "50 SEC" under a minute), read from the video's watch page and cached for
 * a week. Empty for non-YouTube links or when YouTube can't be reached.
 *
 * @param string $url YouTube watch, youtu.be or embed link.
 * @return string
 */
function threeddx_youtube_duration( $url ) {
	if ( ! preg_match( '~(?:youtu\.be/|v=|embed/)([A-Za-z0-9_-]{11})~', (string) $url, $m ) ) {
		return '';
	}
	$key     = 'threeddx_yt_len_' . $m[1];
	$seconds = get_transient( $key );
	if ( false === $seconds ) {
		$seconds  = 0;
		$response = wp_remote_get( 'https://www.youtube.com/watch?v=' . $m[1] . '&hl=en', array( 'timeout' => 8, 'user-agent' => 'Mozilla/5.0' ) );
		if ( ! is_wp_error( $response ) && preg_match( '/"lengthSeconds":"(\d+)"/', wp_remote_retrieve_body( $response ), $len ) ) {
			$seconds = (int) $len[1];
		}
		// A failed lookup is retried after an hour rather than a week.
		set_transient( $key, $seconds, $seconds ? WEEK_IN_SECONDS : HOUR_IN_SECONDS );
	}
	$seconds = (int) $seconds;
	if ( ! $seconds ) {
		return '';
	}
	return $seconds < 60 ? $seconds . ' SEC' : max( 1, (int) round( $seconds / 60 ) ) . ' MIN';
}
