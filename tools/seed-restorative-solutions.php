<?php
/**
 * Seeds the "Restorative Solutions" page (Batch 2, Figma 8074:63343) from the theme assets. Run with:
 *   docker cp tools/seed-restorative-solutions.php threeddx_app:/tmp/ && docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/seed-restorative-solutions.php
 * Idempotent: media are reused by source path, the page by slug.
 */

require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

define( 'RS_ASSETS', get_template_directory() . '/assets/' );

function rs_media( $rel, $alt = '' ) {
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
	$src = RS_ASSETS . $rel;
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

function rs_link( $title, $url = '#' ) {
	return array( 'title' => $title, 'url' => $url, 'target' => '' );
}

$f = 'batch2/restorative-solutions/';

// Each row links to its Batch 2 detail page (the slug is the last column).
$rows_data = array(
	array( 'Crowns & Bridges', 'For single and multi-unit teeth supported restorations that are engineered for precise fit, natural esthetics, and long-term durability.', 'row-crowns-bridges.jpg', 'Zirconia crown and bridge beside a printed model', 'crowns-bridges' ),
	array( 'Implant-Supported Restorations', "For fully customizable implant supported restorations and components, fabricated to
ensure predictable prognosis, passive fit and optimal function.", 'row-implant-supported.jpg', 'Implant-supported crowns on a model with abutments', 'implant-supported-restorations' ),
	array( 'Night Guards & Bite Splints', 'Precision-driven occlusal appliances that protect existing restorations, manage bruxism, stabilize occlusion, and support restorative treatment planning.', 'row-night-guards.jpg', 'Clear night guard', 'night-guards-splints' ),
	array( 'Veneers', 'Minimally invasive esthetic restorations digitally designed to enhance smile harmony while preserving natural tooth structure.', 'row-veneers.jpg', 'Full set of veneers on a stone model', 'veneers' ),
	array( 'Removable Restorations', 'Accurately designed complete dentures, removable partial dentures, Essix retainers, and diagnostic appliances supporting transitional restorative workflows.', 'row-removable.jpg', 'Complete dentures and a clear retainer', 'removable-restorations' ),
);

$rows = array(
	array(
		'acf_fc_layout'    => 'workflow_hero-banner',
		'is_h1'            => 1,
		'heading'          => 'Restorative',
		'heading_accent'   => 'Solutions',
		'subheading'       => 'Expertly Designed. Accurately Crafted. Swiftly Delivered.',
		'description'      => 'With precision , time and cost efficiency and esthetic excellence in mind, 3DDX’s restorative solutions are designed to support every stage of your restorative workflow, with a wide range of digitally driven restorative solutions , from single-unit restorations to full-mouth rehabilitation solutions.',
		'background_image' => rs_media( $f . 'hero.jpg', 'Dental models, a clear aligner and an implant crown' ),
		'full_bleed'       => 1,
		'backdrop'         => 'glow',
		'button'           => array( 'link' => '', 'style' => 'primary', 'icon' => 'none' ),
		'corner_rounding'  => 'bottom',
	),
	array(
		'acf_fc_layout' => 'column_section-intro',
		'heading'       => 'Restorative Excellence, <span class="text-primary-500">Connected Workflow</span>',
		'description'   => 'At 3DDX, our restorative solutions are built around a connected digital workflow that combines advanced CAD design, high-quality fabrication, and flexible delivery options. Clinicians can choose digital design services, fully fabricated restorations, or a combination of both—allowing every practice to integrate seamlessly into its preferred workflow.',
		'background'    => 'light',
	),
	array(
		'acf_fc_layout' => 'cards_alternating-rows',
		'rows'          => array_map(
			fn( $r ) => array(
				'title'       => $r[0],
				'description' => $r[1],
				'image'       => rs_media( $f . $r[2], $r[3] ),
				'icon'        => '',
				'link'        => rs_link( 'Explore more', home_url( '/' . $r[4] . '/' ) ),
			),
			$rows_data
		),
		'button_label'  => 'Explore more',
		'background'    => 'light',
	),
	array(
		'acf_fc_layout'    => 'banner_cta-photo',
		'badge'            => '',
		'heading'          => 'Build Your Restorative<br><span class="text-primary-500">Workflow with Confidence</span>',
		'description'      => 'From everyday restorative cases to complex rehabilitations, 3DDX delivers digitally designed solutions that combine clinical precision, esthetic excellence, and flexible manufacturing to support predictable patient outcomes.',
		'button'           => array( 'title' => 'Start a Restoration Case', 'url' => 'https://3ddiagnostix.com/newconnect-ui/auth/sign-in', 'target' => '_blank' ),
		'background_image' => rs_media( $f . 'cta-bg.jpg' ),
		'background'       => 'light',
	),
);

// ------------------------------------------------------------------- page
$page    = get_page_by_path( 'restorative-solutions' );
$page_id = $page ? $page->ID : wp_insert_post( array(
	'post_type'   => 'page',
	'post_title'  => 'Restorative Solutions',
	'post_name'   => 'restorative-solutions',
	'post_status' => 'publish',
) );

// Clear any earlier seed so removed rows don't linger.
global $wpdb;
$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->postmeta} WHERE post_id = %d AND (meta_key LIKE %s OR meta_key LIKE %s)", $page_id, 'page_builder%', '\_page_builder%' ) );

update_field( 'field_page_builder', $rows, $page_id );

update_post_meta( $page_id, '_yoast_wpseo_title', 'Restorative Solutions: Crowns, Implants, Veneers & Dentures | 3DDX' );
update_post_meta( $page_id, '_yoast_wpseo_metadesc', 'Digitally designed restorations for dentists: crowns and bridges, implant-supported restorations, night guards, veneers and removable dentures, as designs or fabricated.' );

WP_CLI::success( "Restorative Solutions = $page_id " . get_permalink( $page_id ) );
