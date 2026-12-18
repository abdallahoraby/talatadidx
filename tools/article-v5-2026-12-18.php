<?php
/**
 * Articles to Figma V5 "Magazine bands" (11106:15191), Aia 2026-12-18.
 *
 * 1. Imports the V5 photos (theme assets/figma-2026-12/article-v5/) into the
 *    Media Library once: the new article header photo and the 8 article photos.
 * 2. All-on-X Guide page (/all-on-x-guide/): its text becomes the Figma V5
 *    article (assets/figma-2026-12/article-v5/all-on-x-guide.html, with the
 *    imported photos), its Article Body design V5, its header the new photo,
 *    and "Continue exploring" + the closing banner are copied from the Article
 *    Template page (the same rows every post shows).
 * 3. Article Template page (draws all 10 posts): Article Body design V5 and
 *    the new header photo.
 * 4. The All-on-X post gets the same clean V5 text (same words as before,
 *    with Figma's photos).
 *
 * The values it replaces are kept in the option threeddx_article_v5_backup,
 * so it can be undone. Safe to run twice.
 *
 * Run on the server (or locally):
 *   docker cp tools/seed-lib.php threeddx_app:/tmp/
 *   docker cp tools/article-v5-2026-12-18.php threeddx_app:/tmp/
 *   docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/article-v5-2026-12-18.php
 */

require_once __DIR__ . '/seed-lib.php';

$dir    = 'figma-2026-12/article-v5/';
$photos = array(
	'intro-panoramic.jpg'     => 'Panoramic X-ray of an edentulous arch before treatment',
	'guided-surgery-plan.jpg' => 'Guided implant plan on a CBCT cross-section',
	'workflow-waxup.jpg'      => 'Digital wax-up and implant plan for a full-arch case',
	'case-patient.jpg'        => 'Patient’s teeth before treatment',
	'case-step-1.jpg'         => 'Pin positioning and bone reduction guides fixed with pins',
	'case-step-2.jpg'         => 'Arch after extractions and bone reduction',
	'case-step-3.jpg'         => 'Implant placement through the implant surgical guide',
	'case-step-4.jpg'         => 'Multi-unit abutments seated on the six implants',
);
$ids = array();
foreach ( $photos as $file => $alt ) {
	$ids[ $file ] = seed_media( $dir . $file, $alt );
}
$hero = seed_media( $dir . 'hero.jpg', '' );

$html = file_get_contents( get_template_directory() . '/assets/' . $dir . 'all-on-x-guide.html' );
$html = preg_replace_callback(
	'/\{img:([^|}]+)\|([^}]*)\}/',
	function ( $m ) use ( $ids ) {
		$id  = $ids[ $m[1] ] ?? 0;
		$src = $id ? wp_get_attachment_image_url( $id, 'full' ) : '';
		return '<img src="' . esc_url( $src ) . '" alt="' . esc_attr( $m[2] ) . '" class="wp-image-' . (int) $id . '">';
	},
	$html
);

$backup = get_option( 'threeddx_article_v5_backup', array() );

/**
 * Keep the old value once, then write the new one.
 */
$set_meta = function ( $post_id, $key, $value ) use ( &$backup ) {
	if ( ! isset( $backup[ $post_id ]['meta'][ $key ] ) ) {
		$backup[ $post_id ]['meta'][ $key ] = get_post_meta( $post_id, $key, true );
	}
	update_post_meta( $post_id, $key, $value );
};
$set_content = function ( $post_id, $content ) use ( &$backup ) {
	if ( ! isset( $backup[ $post_id ]['content'] ) ) {
		$backup[ $post_id ]['content'] = get_post_field( 'post_content', $post_id );
	}
	wp_update_post( array( 'ID' => $post_id, 'post_content' => $content ) );
};

$guide    = get_page_by_path( 'all-on-x-guide' );
$template = get_page_by_path( 'article-template' );
$post     = get_page_by_path( 'all-on-x-a-complete-guide-to-full-arch-guided-surgery', OBJECT, 'post' );

// The Article Body must be row 1 on both pages (hero, body, grid, banner).
foreach ( array( $guide, $template ) as $p ) {
	if ( ! $p ) {
		WP_CLI::error( 'Page missing (all-on-x-guide or article-template).' );
	}
	$rows = (array) get_post_meta( $p->ID, 'page_builder', true );
	if ( array( 'workflow_solution-hero', 'cards_article-body', 'cards_article-grid', 'cards_cta-container' ) !== array_values( $rows ) ) {
		WP_CLI::error( "Unexpected rows on page {$p->ID}: " . implode( ', ', $rows ) );
	}
}

// 2. All-on-X Guide page.
$set_content( $guide->ID, $html );
$set_meta( $guide->ID, 'page_builder_1_design', 'v5' );
// The old demo lead ('A practical guide to ...') is not in Figma: the article's first paragraph is the lead.
$set_meta( $guide->ID, 'page_builder_1_lead', '' );
if ( $hero ) {
	$set_meta( $guide->ID, 'page_builder_0_background_image', $hero );
}
// Rows 2 and 3 as on the Article Template (every key, the ACF field-key references too).
global $wpdb;
$keys = $wpdb->get_col( $wpdb->prepare( "SELECT meta_key FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key REGEXP '^_?page_builder_[23]_'", $template->ID ) );
$old  = $wpdb->get_col( $wpdb->prepare( "SELECT meta_key FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key REGEXP '^_?page_builder_[23]_'", $guide->ID ) );
foreach ( array_diff( $old, $keys ) as $k ) {
	if ( ! isset( $backup[ $guide->ID ]['meta'][ $k ] ) ) {
		$backup[ $guide->ID ]['meta'][ $k ] = get_post_meta( $guide->ID, $k, true );
	}
	delete_post_meta( $guide->ID, $k );
}
foreach ( $keys as $k ) {
	$set_meta( $guide->ID, $k, get_post_meta( $template->ID, $k, true ) );
}
WP_CLI::log( "All-on-X Guide page {$guide->ID}: V5 text, design, header photo, rows 2-3 from the Article Template." );

// 3. Article Template.
$set_meta( $template->ID, 'page_builder_1_design', 'v5' );
if ( $hero ) {
	$set_meta( $template->ID, 'page_builder_0_background_image', $hero );
}
WP_CLI::log( "Article Template {$template->ID}: design V5 and the new header photo (all posts)." );

// 4. All-on-X post.
if ( $post ) {
	$set_content( $post->ID, $html );
	WP_CLI::log( "All-on-X post {$post->ID}: V5 text." );
}

update_option( 'threeddx_article_v5_backup', $backup, false );
WP_CLI::success( 'Done. Previous values are in the option threeddx_article_v5_backup.' );
