<?php
/**
 * Seeds the "Equipment Solutions" hub (Batch 4, Figma 9276:10399) from the theme assets. Run with:
 *   docker cp tools/seed-equipment-hub.php threeddx_app:/tmp/ && docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/seed-equipment-hub.php
 * Idempotent: media are reused by source path, the page by slug.
 *
 * Same layout as the Restorative Solutions hub: hero, intro, four alternating rows, then
 * straight into the footer (Figma has no CTA panel here). Figma still holds placeholder
 * copy on this page; it is copied as is so the page matches the screen.
 */

require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

define( 'EH_ASSETS', get_template_directory() . '/assets/' );

function eh_media( $rel, $alt = '' ) {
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
	$src = EH_ASSETS . $rel;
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

$f     = 'batch4/equipment-hub/';
$lorem = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.';
$long  = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.';

// Each row links to its Batch 4 detail page (the slug is the last column).
$rows_data = array(
	array( 'Scanning Solutions', 'row-scanning.png', 'Implant model between two dental models', 'scanning-solutions' ),
	array( '3DDX Guided Surgery Kits', 'row-guided-kits.png', 'Dental mirror and probe', 'guided-surgery-kits' ),
	array( '3DDX AOX Kit', 'row-aox-kit.png', 'Dental mirror held in front of a patient', 'aox-kit' ),
	array( '3D Printing Solutions', 'row-3d-printing.png', 'Technician loading a dental 3D printer', '3d-printing-solutions' ),
);

$rows = array(
	array(
		'acf_fc_layout'    => 'workflow_hero-banner',
		'is_h1'            => 1,
		'heading'          => 'Equipment',
		'heading_accent'   => 'Solutions',
		'subheading'       => 'Lorem Ipsum Dolor. Sit Amet Consectetur.',
		'description'      => $long,
		// Same backdrop photo as the Restorative Solutions hub (identical in Figma).
		'background_image' => eh_media( 'batch2/restorative-solutions/hero.jpg', 'Dental models, a clear aligner and an implant crown' ),
		'full_bleed'       => 1,
		'backdrop'         => 'glow',
		'button'           => array( 'link' => '', 'style' => 'primary', 'icon' => 'none' ),
		'corner_rounding'  => 'bottom',
	),
	array(
		'acf_fc_layout' => 'column_section-intro',
		'heading'       => 'Lorem Ipsum Dolor, <span class="text-primary-500">Sit Amet Consectetur</span>',
		'description'   => $long,
		'background'    => 'light',
	),
	array(
		'acf_fc_layout' => 'cards_alternating-rows',
		'rows'          => array_map(
			fn( $r ) => array(
				'title'       => $r[0],
				'description' => $lorem,
				'image'       => eh_media( $f . $r[1], $r[2] ),
				'icon'        => '',
				'link'        => array( 'title' => 'Explore more', 'url' => home_url( '/' . $r[3] . '/' ), 'target' => '' ),
			),
			$rows_data
		),
		'button_label'  => 'Explore more',
		'background'    => 'light',
	),
);

// ------------------------------------------------------------------- page
$page    = get_page_by_path( 'equipment-solutions' );
$page_id = $page ? $page->ID : wp_insert_post( array(
	'post_type'   => 'page',
	'post_title'  => 'Equipment Solutions',
	'post_name'   => 'equipment-solutions',
	'post_status' => 'publish',
) );

// Clear any earlier seed so removed rows don't linger.
global $wpdb;
$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->postmeta} WHERE post_id = %d AND (meta_key LIKE %s OR meta_key LIKE %s)", $page_id, 'page_builder%', '\_page_builder%' ) );

update_field( 'field_page_builder', $rows, $page_id );

update_post_meta( $page_id, '_yoast_wpseo_title', 'Equipment Solutions: Scanning, Guided Surgery Kits, AOX Kit & 3D Printing | 3DDX' );
update_post_meta( $page_id, '_yoast_wpseo_metadesc', 'Dental equipment from 3DDX: intraoral scanning, guided surgery kits, the AOX kit and in-office 3D printing solutions.' );

WP_CLI::success( "Equipment Solutions = $page_id " . get_permalink( $page_id ) );
