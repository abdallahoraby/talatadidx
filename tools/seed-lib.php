<?php
/**
 * Shared helpers for the page seed scripts (tools/seed-*.php). Copy this file
 * next to the seed script in the container, e.g.:
 *   docker cp tools/seed-lib.php threeddx_app:/tmp/ && docker cp tools/seed-crowns-bridges.php threeddx_app:/tmp/
 *   docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/seed-crowns-bridges.php
 */

require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

/**
 * Imports a theme asset (path relative to the theme's assets/ folder) into the
 * media library once, and returns its attachment ID on every later run.
 */
function seed_media( $rel, $alt = '' ) {
	$existing = get_posts( array(
		'post_type'   => 'attachment',
		'post_status' => 'any',
		'meta_key'    => '_hf_source',
		'meta_value'  => $rel,
		'fields'      => 'ids',
		'numberposts' => 1,
	) );
	if ( $existing ) {
		return (int) $existing[0];
	}
	$src = get_template_directory() . '/assets/' . $rel;
	if ( ! file_exists( $src ) ) {
		WP_CLI::warning( "missing $src" );
		return 0;
	}
	$tmp = wp_tempnam( basename( $src ) );
	copy( $src, $tmp );
	$id = media_handle_sideload( array( 'name' => basename( $src ), 'tmp_name' => $tmp ), 0 );
	if ( is_wp_error( $id ) ) {
		WP_CLI::warning( $rel . ': ' . $id->get_error_message() );
		return 0;
	}
	update_post_meta( $id, '_hf_source', $rel );
	if ( $alt ) {
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	}
	WP_CLI::log( "imported $rel => $id" );
	return (int) $id;
}

function seed_link( $title, $url = '#', $target = '' ) {
	return array( 'title' => $title, 'url' => $url, 'target' => $target );
}

/**
 * Creates the page by slug if needed, replaces its page builder rows and,
 * optionally, its Yoast title and description.
 */
function seed_page( $slug, $title, $rows, $seo_title = '', $seo_description = '' ) {
	global $wpdb;

	$page    = get_page_by_path( $slug );
	$page_id = $page ? $page->ID : wp_insert_post( array(
		'post_type'   => 'page',
		'post_title'  => $title,
		'post_name'   => $slug,
		'post_status' => 'publish',
	) );

	// Clear any earlier seed so removed rows don't linger.
	$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->postmeta} WHERE post_id = %d AND (meta_key LIKE %s OR meta_key LIKE %s)", $page_id, 'page_builder%', '\_page_builder%' ) );

	update_field( 'field_page_builder', $rows, $page_id );

	if ( $seo_title ) {
		update_post_meta( $page_id, '_yoast_wpseo_title', $seo_title );
	}
	if ( $seo_description ) {
		update_post_meta( $page_id, '_yoast_wpseo_metadesc', $seo_description );
	}

	WP_CLI::success( "$title = $page_id " . get_permalink( $page_id ) );
	return $page_id;
}
