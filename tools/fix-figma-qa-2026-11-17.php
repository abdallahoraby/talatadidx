<?php
/**
 * Content changes from the Figma QA pass of 2026-11-17
 * (qa-review/qa-pass-figma-match-2026-11-17.md). Run with:
 *   docker cp tools/fix-figma-qa-2026-11-17.php threeddx_app:/tmp/ && docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/fix-figma-qa-2026-11-17.php
 * Idempotent. Home (Final) itself is reseeded by tools/seed-home-final.php.
 */

/** Sets one sub field on every page_builder row of the given layout. */
function fq_set_on_layout( $page_id, $layout, $name, $field_key, $value ) {
	$layouts = get_post_meta( $page_id, 'page_builder', true );
	$hits    = 0;
	foreach ( (array) $layouts as $i => $l ) {
		if ( $l === $layout ) {
			update_post_meta( $page_id, "page_builder_{$i}_{$name}", $value );
			update_post_meta( $page_id, "_page_builder_{$i}_{$name}", $field_key );
			$hits++;
		}
	}
	WP_CLI::log( sprintf( '%s #%d: %s.%s = %s on %d row(s)', get_post_field( 'post_name', $page_id ), $page_id, $layout, $name, wp_json_encode( $value ), $hits ) );
}

/** Replaces a text in every page_builder meta value of a page (exact substring). */
function fq_replace_text( $page_id, $old, $new ) {
	global $wpdb;
	$rows = $wpdb->get_results( $wpdb->prepare( "SELECT meta_id, meta_key, meta_value FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key LIKE %s AND meta_value LIKE %s", $page_id, 'page_builder%', '%' . $wpdb->esc_like( $old ) . '%' ) );
	foreach ( $rows as $r ) {
		update_metadata_by_mid( 'post', $r->meta_id, str_replace( $old, $new, $r->meta_value ) );
		WP_CLI::log( "#$page_id {$r->meta_key}: replaced \"" . mb_substr( $old, 0, 40 ) . '"' );
	}
	if ( ! $rows ) {
		WP_CLI::log( "#$page_id: \"" . mb_substr( $old, 0, 40 ) . '" not found (already applied?)' );
	}
}

function fq_page( $slug ) {
	$p = get_page_by_path( $slug );
	if ( ! $p ) {
		WP_CLI::warning( "no page $slug" );
	}
	return $p ? $p->ID : 0;
}

// H-2 / H-3 / H-4: the workflow cards scroll inside a box as tall as the heading + photo
// column (Figma "Workflow Accordion List", vertical scroll). Veneers' list is a scroll box
// too, but its cards fit, so it keeps the bottom-aligned stack.
foreach ( array( 'magnetix-guided-surgery', 'photogrammetry', 'crowns-bridges' ) as $slug ) {
	$id = fq_page( $slug );
	if ( $id ) {
		fq_set_on_layout( $id, 'workflow_steps', 'cards_scroll', 'field_workflow_steps_cards_scroll', 1 );
	}
}
$veneers = fq_page( 'veneers' );
if ( $veneers ) {
	fq_set_on_layout( $veneers, 'workflow_steps', 'cards_scroll', 'field_workflow_steps_cards_scroll', 0 );
}

// Crowns & Bridges materials (Figma 7518:40430): the lead text box is three lines tall
// (84px, a trailing empty line), which sets the photo 28px lower than a two-line lead.
$crowns = fq_page( 'crowns-bridges' );
if ( $crowns ) {
	fq_set_on_layout( $crowns, 'workflow_steps', 'description', 'field_workflow_steps_description', "3DDX offers multiple restorative materials to support different functional, esthetic, and clinical requirements.\n&nbsp;" );
}

// M-4 Mobile Lab hero (Figma 9123:47048): the service area line is one line, "Available Nationwide".
$ml = fq_page( 'mobile-lab-support' );
if ( $ml ) {
	fq_replace_text( $ml,'Service Area: Available for practices located within approximately a 5-hour driving distance from our Boston, MA laboratory.', 'Service Area: Available Nationwide' );
}

WP_CLI::success( 'Figma QA 2026-11-17 content changes applied.' );
