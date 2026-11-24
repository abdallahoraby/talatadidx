<?php
/**
 * Seeds the "Digital Solutions" hub (Figma 10347:14277) from the theme assets. Run with:
 *   docker cp tools/seed-digital-solutions.php threeddx_app:/tmp/ && docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/seed-digital-solutions.php
 * Idempotent: media are reused by source path, the page by slug.
 */

require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

define( 'DS_ASSETS', get_template_directory() . '/assets/' );

function ds_media( $rel, $alt = '' ) {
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
	$src = DS_ASSETS . $rel;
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

function ds_link( $title, $url = '#' ) {
	return array( 'title' => $title, 'url' => $url, 'target' => '' );
}

$f = 'batch5/digital-hub/';
$lorem = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.';

// Same layout as the Restorative and Equipment hubs. Figma still holds placeholder copy in the hero,
// intro and CTA; it is copied as is. Each row links to its Batch 3 page (the slug is the last column).
$rows_data = array(
	array( 'Guided Surgery Solutions', 'A flexible guided surgery workflow for single and multi-implant cases, combining AI-assisted planning, dentist-led validation, and expert clinical support.', 'row-guided.jpg', 'Printed dental model with a surgical guide', 'guided-surgery-solutions' ),
	array( '3DDX AI Planning', 'Explore the first AI-powered implant planning solution with a dentist in the loop, designed to move your case from patient records to surgical guide production faster while maintaining clinician-controlled decisions.', 'row-ai.jpg', 'Dentist reviewing an implant plan on screen', '3ddx-ai-planning' ),
	array( 'CBCT Scan Analysis', 'Comprehensive CBCT radiology reports interpreted by board-certified oral and maxillofacial radiologists in the USA, providing clear radiologic insight to support diagnosis and treatment planning.', 'row-cbct.jpg', 'Transparent jaw model showing the nerve paths', 'cbct-scan-analysis' ),
	array( 'iSmile Clear Aligners', 'Orthodontist-planned clear aligners designed to make tooth movement simple, discreet, and digitally driven.', 'row-ismile.jpg', 'Clear aligner beside a dental model', 'ismile-clear-aligners' ),
	array( 'Mobile Lab Support', 'On-site scanning, digital workflow support, and in-office production delivered directly to your practice by the 3DDX Mobile Lab team.', 'row-mobile.jpg', '3D printed dental models on a build plate', 'mobile-lab-support' ),
	array( 'Digital Design Services', 'Expert-led dental design services for dental practices and laboratories with in-office manufacturing capabilities.', 'row-design.jpg', 'Rows of printed dental models', 'digital-design-services' ),
);

$rows = array(
	array(
		'acf_fc_layout'    => 'workflow_hero-banner',
		'is_h1'            => 1,
		'heading'          => 'Digital',
		'heading_accent'   => 'Solutions',
		'subheading'       => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
		'description'      => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.',
		'background_image' => ds_media( 'batch2/restorative-solutions/hero.jpg', 'Dental models, a clear aligner and an implant crown' ),
		'full_bleed'       => 1,
		'backdrop'         => 'glow',
		'button'           => array( 'link' => '', 'style' => 'primary', 'icon' => 'none' ),
		'corner_rounding'  => 'bottom',
	),
	array(
		'acf_fc_layout' => 'column_section-intro',
		'heading'       => 'Lorem Ipsum Dolor, Sit Amet Consectetur',
		'description'   => $lorem,
		'background'    => 'light',
	),
	array(
		'acf_fc_layout' => 'cards_alternating-rows',
		'rows'          => array_map(
			fn( $r ) => array(
				'title'       => $r[0],
				'description' => $r[1],
				'image'       => ds_media( $f . $r[2], $r[3] ),
				'icon'        => '',
				'link'        => ds_link( 'Explore more', home_url( '/' . $r[4] . '/' ) ),
			),
			$rows_data
		),
		'button_label'  => 'Explore more',
		'background'    => 'light',
	),
	array(
		'acf_fc_layout'    => 'banner_cta-photo',
		'badge'            => '',
		'heading'          => 'Lorem Ipsum Dolor<br>Sit Amet Consectetur',
		'description'      => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.',
		'button'           => array( 'title' => 'Start a Case', 'url' => 'https://3ddiagnostix.com/newconnect-ui/auth/sign-in', 'target' => '_blank' ),
		'background_image' => ds_media( $f . 'cta.jpg' ),
		'background'       => 'light',
	),
);

// ------------------------------------------------------------------- page
$page    = get_page_by_path( 'digital-solutions' );
$page_id = $page ? $page->ID : wp_insert_post( array(
	'post_type'   => 'page',
	'post_title'  => 'Digital Solutions',
	'post_name'   => 'digital-solutions',
	'post_status' => 'publish',
) );

// Clear any earlier seed so removed rows don't linger.
global $wpdb;
$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->postmeta} WHERE post_id = %d AND (meta_key LIKE %s OR meta_key LIKE %s)", $page_id, 'page_builder%', '\_page_builder%' ) );

update_field( 'field_page_builder', $rows, $page_id );

update_post_meta( $page_id, '_yoast_wpseo_title', 'Digital Solutions: Guided Surgery, AI Planning, CBCT, iSmile & Design | 3DDX' );
update_post_meta( $page_id, '_yoast_wpseo_metadesc', 'Digital dental solutions from 3DDX: guided surgery, AI implant planning, CBCT scan analysis, iSmile clear aligners, mobile lab support and digital design services.' );

WP_CLI::success( "Digital Solutions = $page_id " . get_permalink( $page_id ) );
