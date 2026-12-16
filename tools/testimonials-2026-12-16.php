<?php
/**
 * Testimonials (Aia, 2026-12-16): the 10 testimonials of www.3ddx.com/company/testimonials/
 * become the Testimonials list in WP admin, in the old page's order. Home shows the first 4
 * (as the old home did); the Company page shows them all in a scrolling row after
 * "Why 3DDX?", and Home's "All Testimonials" button opens it (/company/#testimonials).
 *
 * Run (idempotent; testimonials matched by name):
 *   docker cp tools/testimonials-2026-12-16.php threeddx_app:/tmp/
 *   docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/testimonials-2026-12-16.php
 */

require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

// Name, role / place, quote, photo (a local file name already in the Media Library, or an old-site URL).
$up    = 'https://www.3ddx.com/wp-content/uploads/';
$items = array(
	array( 'Dr. Daniel Van Galder, DMD', 'Marietta, Georgia', '3D Diagnostix provides high quality service and manages to do it with an excellent turn around time. They are extremely responsive, generous and knowledgeable. They truly treat their customer right and do everything they can to help you grow and be successful.', 'testimonial-van-galder' ),
	array( 'Michelle Buechele, DMD', 'Tavares, Florida', 'Buying the guided surgery kit from 3D Diagnostix was an easy and affordable way to start using guided implants without being restricted to one implant system. It even comes with a fixation drill and pins.', 'testimonial-buechele' ),
	array( 'Paresh Patel, DDS', 'Lenoir, NC', '3DDX has made my job easier. I love the planning software and I am thinking about getting a digital printer for my new office. Everyone I have had the pleasure of talking to at 3DDX has not only been helpful, but very prompt when I have a question.', $up . '2024/05/60ef549c99d5495ab80220a0_drpatel.png' ),
	array( 'Steve Rasner DMD, MAGS, DICOI', 'Director Rasner Institute — Vineland, New Jersey', '3D Diagnostix provides impeccable time-saving guidance with implant surgeries and their team is very skilled. No question is too small. No request is too large.', 'testimonial-rasner' ),
	array( 'Dr. Bernard Friedland, B.Ch.D., MSc., J.D.', 'Head, Division of Oral & Maxillofacial Radiology, Harvard School of Dental Medicine — Boston, MA', '3D Diagnostix Inc. has saved us time and effort and has enabled us to provide superior diagnostic services to our clients. The number of referrals to our center has steadily increased over the months, due in part to our use of 3DDX.', $up . '2024/04/Dr.-Bernard-Friedland.jpg' ),
	array( 'Randolph R. Resnik, BS, DMD, MDS', 'Director, Misch Resnik Implant Institute', 'Having dependable and high quality 3D support services is critical in conducting our courses. 3D Diagnostix provides us with the most thorough and accurate reconstructions that are unparalleled in the industry. Their state-of-the-art diagnostic capabilities and services make it user friendly and simple for doctors. They’re the ones to go with.', $up . '2024/04/Randolph-R.-Resnik.jpg' ),
	array( 'Scott D. Ganz, DMD', 'Prosthodontics, Maxillofacial Prosthetics & Implant Dentistry — Fort Lee, NJ', '3D Diagnostix has taken the initiative in filling a quickly increasing and vital need providing clinicians with a means to navigate through the confusing world of CT and CBCT data through their simple yet elegant online interface and their diverse offerings.', $up . '2024/04/Scott-D.-Ganz.jpg' ),
	array( 'Robert W. Emery, DDS, Diplomate ABOMS', 'Washington, DC', '3D Diagnostix has taken the initiative in filling a quickly increasing and vital need providing clinicians with a means to navigate through the confusing world of CT and CBCT data through their simple yet elegant online interface and their diverse offerings.', $up . '2024/04/Robert-W.-Emery.jpg' ),
	array( 'Dr. Hector L. Briceno', 'Winter Garden, FL', 'I will never trust any other company. You guys are the best.', $up . '2024/04/Dr.-Hector-L.-Briceno.jpg' ),
	array( 'Catherine Rodriguez', 'Chief Operations Officer, Institute of Volumetric Imaging LLC — Orlando, FL', 'It is a pleasure to work with a company that is customer service driven and that continues to strive for the latest technology. The method used to transfer the reports via the web is the best feature this program has had for us. Quick turnaround time is key, and with your system that has happened every time.', $up . '2024/04/Catherine-Rodriguez.jpg' ),
);

$photo = function ( $src, $post_id, $alt ) {
	if ( 0 !== strpos( $src, 'http' ) ) {
		$found = get_posts( array( 'post_type' => 'attachment', 'name' => $src, 'post_status' => 'inherit', 'fields' => 'ids', 'numberposts' => 1 ) );
		return $found ? (int) $found[0] : 0;
	}
	$found = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'any', 'meta_key' => '_threeddx_source', 'meta_value' => $src, 'fields' => 'ids', 'numberposts' => 1 ) );
	if ( $found ) {
		return (int) $found[0];
	}
	$id = media_sideload_image( $src, $post_id, $alt, 'id' );
	if ( is_wp_error( $id ) ) {
		WP_CLI::warning( "$src: " . $id->get_error_message() );
		return 0;
	}
	update_post_meta( $id, '_threeddx_source', $src );
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	return (int) $id;
};

foreach ( $items as $i => list( $name, $role, $quote, $src ) ) {
	$existing = get_posts( array( 'post_type' => 'testimonial', 'post_status' => 'any', 'title' => $name, 'numberposts' => 1 ) );
	$post_id  = $existing ? $existing[0]->ID : wp_insert_post( array( 'post_type' => 'testimonial', 'post_status' => 'publish', 'post_title' => $name ) );
	wp_update_post( array( 'ID' => $post_id, 'menu_order' => $i + 1, 'post_status' => 'publish' ) );
	update_field( 'quote', $quote, $post_id );
	update_field( 'role', $role, $post_id );
	update_field( 'rating', 5, $post_id );
	$thumb = $photo( $src, $post_id, $name );
	if ( $thumb ) {
		set_post_thumbnail( $post_id, $thumb );
	}
	WP_CLI::log( "Testimonial $post_id: $name" . ( $thumb ? '' : ' (no photo)' ) );
}

// All testimonials on the Company page itself, right after "Why 3DDX?", in a row that
// scrolls sideways (Aia: no separate page). The Testimonials page made earlier the same
// day (/company/testimonials/) goes to the trash.
$company = get_page_by_path( 'company' );
$old     = get_page_by_path( 'company/testimonials' );
if ( $old && 'trash' !== $old->post_status ) {
	wp_trash_post( $old->ID );
	WP_CLI::log( "Testimonials page {$old->ID} moved to the trash" );
}
$rows = get_field( 'page_builder', $company->ID );
// Later the same day (Aia): the section uses the Home testimonials design, the
// "Spotlight" carousel, with every testimonial (count 0) and no "All Testimonials" button.
$rows = array_values( array_filter( $rows, fn( $r ) => ! in_array( $r['acf_fc_layout'], array( 'testimonial_grid', 'testimonial_carousel' ), true ) ) );
$new  = array();
foreach ( $rows as $r ) {
	$new[] = $r;
	if ( 'cards_reason-grid' === $r['acf_fc_layout'] ) {
		$new[] = array(
			'acf_fc_layout'   => 'testimonial_carousel',
			'layout_style'    => 'spotlight',
			'badge'           => 'Testimonials',
			'heading'         => "Trusted By\nDental Professionals",
			'description'     => 'Because our main focus is your convenience and providing outstanding quality, with dedicated customer support agents and in-house doctors available from 8am to 8pm EST, this is what our clients have to say about us.',
			'button'          => array( 'link' => '', 'style' => 'primary', 'icon' => 'none' ),
			'source'          => 'posts',
			'count'           => 0,
			'testimonials'    => array(),
			'gallery_images'  => false,
			'corner_rounding' => 'none',
		);
	}
}
update_field( 'page_builder', $new, $company->ID );
// Spacing (Aia): less space above "Why 3DDX?", and room between its cards and the
// pale testimonials band.
foreach ( get_field( 'page_builder', $company->ID, false ) ?: array() as $i => $layout ) {
	if ( 'cards_reason-grid' === ( is_array( $layout ) ? $layout['acf_fc_layout'] : $layout ) ) {
		update_post_meta( $company->ID, "page_builder_{$i}_band_top", '48' );
		update_post_meta( $company->ID, "page_builder_{$i}_band_bottom", '96' );
	}
}
$anchor = wp_make_link_relative( get_permalink( $company ) ) . '#testimonials';
WP_CLI::log( "Company: testimonials row after Why 3DDX? ($anchor)" );

// Home: the first 4 from the list, and "All Testimonials" opens the Company section.
$home    = (int) get_option( 'page_on_front' );
// Write only the testimonial row's own meta: saving the whole formatted Page Builder back
// empties file fields such as the hero video (they come back as URLs, not attachment ids).
foreach ( get_field( 'page_builder', $home, false ) ?: array() as $i => $layout ) {
	if ( 'testimonial_carousel' === ( is_array( $layout ) ? $layout['acf_fc_layout'] : $layout ) ) {
		update_post_meta( $home, "page_builder_{$i}_source", 'posts' );
		update_post_meta( $home, "page_builder_{$i}_count", 4 );
		$link = get_post_meta( $home, "page_builder_{$i}_button_link", true );
		if ( is_array( $link ) ) {
			$link['url'] = $anchor;
			update_post_meta( $home, "page_builder_{$i}_button_link", $link );
		}
	}
}
WP_CLI::log( "Home: 4 testimonials from the list, All Testimonials -> $anchor" );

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
