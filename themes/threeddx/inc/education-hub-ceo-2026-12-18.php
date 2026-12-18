<?php
/**
 * Education Hub "CEO Videos": each video's own YouTube thumbnail as its cover
 * (Aia 2026-12-18), saved in the theme (assets/figma-2026-12/photos/
 * education-hub-ceo-video-N.jpg, 1280x720) so it shows on networks that block
 * YouTube. Run from wp-admin: Tools → 3DDX content updates. Safe to run twice.
 *
 * @package threeddx
 */

/**
 * Set the CEO video covers.
 *
 * @return array|WP_Error Log lines, or an error (nothing changed).
 */
function threeddx_education_hub_ceo_2026_12_18() {
	$page = get_page_by_path( 'education-hub' );
	if ( ! $page ) {
		return new WP_Error( 'ceo', 'Page education-hub not found. Nothing was changed.' );
	}
	$row = false;
	foreach ( array_values( (array) get_post_meta( $page->ID, 'page_builder', true ) ) as $i => $layout ) {
		if ( 'cards_video-gallery' === $layout && false !== stripos( (string) get_post_meta( $page->ID, "page_builder_{$i}_heading", true ), 'CEO' ) ) {
			$row = $i;
		}
	}
	if ( false === $row ) {
		return new WP_Error( 'ceo', 'No "CEO Videos" row on the Education Hub page. Nothing was changed.' );
	}
	$covers = array(
		'1abYZUvbj8w' => 'education-hub-ceo-video-1.jpg',
		'umWAbtWAOw4' => 'education-hub-ceo-video-2.jpg',
		'poRiPk9VoSM' => 'education-hub-ceo-video-3.jpg',
	);
	$base  = "page_builder_{$row}_videos";
	$count = (int) get_post_meta( $page->ID, $base, true );
	$log   = array();
	// The 4th card had no video: Aia's link (2026-12-18).
	if ( $count >= 4 && ! get_post_meta( $page->ID, "{$base}_3_link", true ) ) {
		update_post_meta( $page->ID, "{$base}_3_link", 'https://youtube.com/shorts/poRiPk9VoSM' );
		$log[] = 'Video 4: link set to https://youtube.com/shorts/poRiPk9VoSM';
	}
	for ( $i = 0; $i < $count; $i++ ) {
		$link = get_post_meta( $page->ID, "{$base}_{$i}_link", true );
		$url  = is_array( $link ) ? ( $link['url'] ?? '' ) : (string) $link;
		if ( ! preg_match( '~(?:youtu\.be/|[?&]v=|/shorts/)([\w-]{11})~', $url, $m ) || ! isset( $covers[ $m[1] ] ) ) {
			$log[] = sprintf( 'Video %d: no YouTube link with a saved thumbnail, cover left as it is.', $i + 1 );
			continue;
		}
		$title = (string) get_post_meta( $page->ID, "{$base}_{$i}_title", true );
		$id    = threeddx_av5_import_media( 'figma-2026-12/photos/' . $covers[ $m[1] ], $title, $log );
		if ( $id ) {
			update_post_meta( $page->ID, "{$base}_{$i}_image", $id );
			$log[] = sprintf( 'Video %d: YouTube thumbnail set as cover (media %d).', $i + 1, $id );
		}
	}
	update_option( 'threeddx_education_hub_ceo_2026_12_18_done', time(), false );
	$log[] = 'Done.';
	return $log;
}
