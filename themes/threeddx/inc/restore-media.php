<?php
/**
 * Restore missing images from the theme (Tools → 3DDX content updates).
 *
 * Most images in the Media Library were imported from the theme's assets/
 * folder; each one records its source in the _hf_source meta. When the
 * database lists such an image but its file is missing from uploads/ (the
 * page then shows a broken picture, e.g. the Education Hub "CEO Videos"
 * thumbnails on the team server, 2026-12-18), this copies the theme file back
 * to the same place and rebuilds its sizes. Attachment ids and every page
 * that uses them stay as they are. Works in batches, so it may need a few
 * clicks; images that are fine are skipped.
 *
 * @package threeddx
 */

/**
 * Restore up to $limit missing files.
 *
 * @param int $limit Files per run.
 * @return array Log lines.
 */
function threeddx_restore_missing_media( $limit = 40 ) {
	global $wpdb;
	if ( function_exists( 'set_time_limit' ) ) {
		set_time_limit( 300 ); // phpcs:ignore Squiz.PHP.DiscouragedFunctions
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$rows     = $wpdb->get_results( "SELECT post_id, meta_value FROM {$wpdb->postmeta} WHERE meta_key = '_hf_source'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	$log      = array();
	$fixed    = 0;
	$missing  = 0;
	$no_asset = array();
	foreach ( $rows as $r ) {
		$file = get_attached_file( (int) $r->post_id );
		if ( ! $file || file_exists( $file ) ) {
			continue;
		}
		$src = get_template_directory() . '/assets/' . ltrim( $r->meta_value, '/' );
		if ( ! file_exists( $src ) ) {
			$no_asset[] = basename( $file );
			continue;
		}
		++$missing;
		if ( $fixed >= $limit ) {
			continue;
		}
		wp_mkdir_p( dirname( $file ) );
		if ( ! copy( $src, $file ) ) {
			$log[] = 'Could not write ' . str_replace( ABSPATH, '', $file );
			continue;
		}
		$meta = wp_generate_attachment_metadata( (int) $r->post_id, $file );
		if ( $meta ) {
			wp_update_attachment_metadata( (int) $r->post_id, $meta );
		}
		++$fixed;
		$log[] = 'Restored ' . str_replace( ABSPATH, '', $file );
	}
	$left = $missing - $fixed;
	if ( $no_asset ) {
		$log[] = sprintf( '%d missing file(s) have no copy in the theme and need uploading by hand: %s', count( $no_asset ), implode( ', ', array_slice( $no_asset, 0, 20 ) ) );
	}
	$log[] = $left > 0
		? sprintf( 'Restored %d. %d more to go: click Run again.', $fixed, $left )
		: sprintf( 'Done: restored %d. No other theme image is missing.', $fixed );
	update_option( 'threeddx_restore_missing_media_done', time(), false );
	return $log;
}
