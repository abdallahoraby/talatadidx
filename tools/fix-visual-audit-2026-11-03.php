<?php
/**
 * Content changes from the 2026-11-03 desktop visual audit (the template
 * changes are in the theme). Idempotent:
 *   docker cp tools/fix-visual-audit-2026-11-03.php threeddx_app:/tmp/
 *   docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/fix-visual-audit-2026-11-03.php
 */

/** Index of the first $layout row on a page, or -1. */
function fva_row( $post_id, $layout ) {
	foreach ( (array) get_post_meta( $post_id, 'page_builder', true ) as $i => $name ) {
		if ( $name === $layout ) {
			return (int) $i;
		}
	}
	return -1;
}

/** Sets one page-builder sub field, with ACF's field-key reference. */
function fva_set( $post_id, $name, $value, $field_key ) {
	update_post_meta( $post_id, $name, $value );
	update_post_meta( $post_id, '_' . $name, $field_key );
	WP_CLI::log( "$post_id $name" );
}

// Chairside Assistance: its event banner is the Summit type (Figma 8630:8772).
$i = fva_row( 540, 'banner_event-promo' );
fva_set( 540, "page_builder_{$i}_summit_type", 1, 'field_banner_event_summit_type' );

// Batch 2 route steps: step 3 (Doctor Review / Design Validation) has muted copy.
foreach ( array( 953, 969, 985, 1002, 1019 ) as $id ) {
	$i = fva_row( $id, 'workflow_route-steps' );
	fva_set( $id, "page_builder_{$i}_steps_2_muted", 1, 'field_route_steps_step_muted' );
}

// Crowns & Bridges keeps bold "Ideal For" headings (Figma 7518:40460).
$i = fva_row( 953, 'workflow_cards' );
fva_set( 953, "page_builder_{$i}_bold_labels", 1, 'field_workflow_cards_bold_labels' );

// Veneers "Veneer Materials": medium 48/48 heading.
$i = fva_row( 1002, 'workflow_steps' );
fva_set( 1002, "page_builder_{$i}_medium_heading", 1, 'field_workflow_steps_medium_heading' );

// Final Restorations CTA: Figma breaks after "the".
$i   = fva_row( 477, 'cards_cta-container' );
$key = "page_builder_{$i}_title";
$old = (string) get_post_meta( 477, $key, true );
$new = preg_replace( '/Ready to Move Into the\s*<span/', "Ready to Move Into the\n<span", $old );
if ( $new !== $old ) {
	update_post_meta( 477, $key, $new );
	WP_CLI::log( "477 $key" );
}

// Restorative Solutions hub: Figma breaks the implant row before "ensure".
foreach ( get_post_meta( 936 ) as $key => $values ) {
	if ( false !== strpos( (string) $values[0], 'fabricated to ensure' ) ) {
		update_post_meta( 936, $key, str_replace( 'fabricated to ensure', "fabricated to\nensure", $values[0] ) );
		WP_CLI::log( "936 $key" );
	}
}

// Pixel match (2026-11-04): Figma breaks the Photogrammetry intro heading before "Matters" (8630:9142).
$key = 'page_builder_' . fva_row( 337, 'cards_feature-highlights' ) . '_heading';
$old = (string) get_post_meta( 337, $key, true );
if ( false === strpos( $old, '<br' ) ) {
	update_post_meta( 337, $key, str_replace( '</span> Matters', '</span><br>Matters', $old ) );
	WP_CLI::log( "337 $key" );
}

// MagnetiX pathways: a stray " X" after "Grammetry workflows" (Figma 8630:9507 has none).
if ( 'Grammetry workflows X' === get_post_meta( 202, 'page_builder_4_cards_workflow_1_sections_0_points_1_text', true ) ) {
	update_post_meta( 202, 'page_builder_4_cards_workflow_1_sections_0_points_1_text', 'Grammetry workflows' );
	WP_CLI::log( '202 Grammetry workflows' );
}

// Video pills now show the real YouTube length; the hand-typed "3 MIN" on Temporary
// Restorations was wrong (the video is 4:11), so clear it and let the length show.
foreach ( get_post_meta( 431 ) as $key => $values ) {
	if ( preg_match( '/^page_builder_\d+_duration$/', $key ) && '3 MIN' === $values[0] ) {
		update_post_meta( 431, $key, '' );
		WP_CLI::log( "431 $key cleared" );
	}
}

// MagnetiX journey title: Figma colours only "Planning" cyan; "Final Restoration" is navy.
$key = 'page_builder_' . fva_row( 202, 'workflow_process_workflow_section' ) . '_title';
$old = (string) get_post_meta( 202, $key, true );
$new = str_replace( 'to <span class="text-primary-500">Final Restoration</span>', 'to Final Restoration', $old );
if ( $new !== $old ) {
	update_post_meta( 202, $key, $new );
	WP_CLI::log( "202 $key" );
}

// Temporary Restorations intro: keep the video (Aia, 2026-11-04) and use Figma's still
// (8630:8454) as its poster, shown until the video plays.
require_once __DIR__ . '/seed-lib.php';
$i   = fva_row( 431, 'cards_checklist-feature' );
$img = seed_media( 'batch1/temporary-restorations/intro-poster.jpg', 'Patient dentition before full-arch treatment' );
if ( (int) get_post_meta( 431, "page_builder_{$i}_image", true ) !== $img ) {
	fva_set( 431, "page_builder_{$i}_image", $img, 'field_checklist_feature_image' );
}

// MagnetiX journey steps: Figma's own 48px icons (8630:9712), whose glyphs fill the box.
$i     = fva_row( 202, 'workflow_process_workflow_section' );
$icons = array( 'journey-1-clipboard.svg', 'journey-2-settings.svg', 'journey-3-layers.svg', 'journey-4-target.svg', 'journey-5-check-verified.svg' );
foreach ( $icons as $n => $file ) {
	$id = seed_media( 'batch1/magnetix/' . $file );
	if ( $id && (int) get_post_meta( 202, "page_builder_{$i}_steps_{$n}_icon", true ) !== $id ) {
		update_post_meta( 202, "page_builder_{$i}_steps_{$n}_icon", $id );
		WP_CLI::log( "202 step $n icon => $id" );
	}
}

// Batch 2 route steps: each card at least its Figma height (the frames 'Step 01'..'Step 05').
$figma_steps = array(
	953  => array( 393.6, 371, 292.4, 331.6, 289.9 ),
	969  => array( 473.6, 293, 491.6, 353.6, 262.4 ),
	985  => array( 441.6, 357, 292.4, 311.6, 262.4 ),
	1002 => array( 435.6, 457, 292.4, 333.6, 262.4 ),
	1019 => array( 435.6, 419, 292.4, 311.6, 262.4 ),
);
foreach ( $figma_steps as $pid => $heights ) {
	$i = fva_row( $pid, 'workflow_route-steps' );
	foreach ( $heights as $n => $h ) {
		$h = (int) round( $h );
		if ( (int) get_post_meta( $pid, "page_builder_{$i}_steps_{$n}_min_height", true ) !== $h ) {
			fva_set( $pid, "page_builder_{$i}_steps_{$n}_min_height", $h, 'field_route_steps_step_min_height' );
		}
	}
}

// Temporary Restorations CTA: Figma (8630:8653) has only "Plan My Immediate Load Case";
// the third "Request Chairside Assistance" button is not in the screen.
$i   = fva_row( 431, 'cards_cta-container' );
$key = "page_builder_{$i}_tertiary_button_link";
if ( get_post_meta( 431, $key, true ) ) {
	update_post_meta( 431, $key, '' );
	WP_CLI::log( "431 $key cleared" );
}

// Final Restorations (text checker vs Figma 8630:8804):
// - heading "Digital Zirconia™": the ™ is the Inter Medium glyph at heading size, not a Bebas "TM" superscript;
// - "why passive fit matters for implant bridge" is light white in the verification panel, not bold #E6E6E6.
$fr = array(
	'page_builder_' . fva_row( 477, 'cards_workflow-options' ) . '_heading' => array( '<sup>TM</sup>', '<span class="font-medium">™</span>' ),
	'page_builder_' . fva_row( 477, 'cards_service-hub' ) . '_description'  => array( '<span class="font-bold">why passive fit', '<span class="font-light text-white">why passive fit' ),
);
foreach ( $fr as $key => $pair ) {
	$old = (string) get_post_meta( 477, $key, true );
	$new = str_replace( $pair[0], $pair[1], $old );
	if ( $new !== $old ) {
		update_post_meta( 477, $key, $new );
		WP_CLI::log( "477 $key" );
	}
}

// AI Planning (Figma 9123:47155) and Digital Design (9123:47471) heroes: the rendered Figma screens show
// no workflow tags (the tag row sits hidden under the buttons), so the hero is 636 / 670 tall.
// The tag rows stay in the database; set the count back to 5 to bring them back.
foreach ( array( 1095, 1115 ) as $pid ) {
	$i = fva_row( $pid, 'workflow_solution-hero' );
	if ( $i >= 0 && (int) get_post_meta( $pid, "page_builder_{$i}_tags", true ) ) {
		update_post_meta( $pid, "page_builder_{$i}_tags", 0 );
		WP_CLI::log( "$pid hero tags hidden" );
	}
}

// Solutions mega menu: "other solutions" starts with a capital like the other items (Aia, 2026-11-05).
foreach ( get_posts( array( 'post_type' => 'nav_menu_item', 'numberposts' => -1, 'post_status' => 'any', 'title' => 'other solutions' ) ) as $item ) {
	wp_update_post( array( 'ID' => $item->ID, 'post_title' => 'Other solutions' ) );
	WP_CLI::log( "menu item {$item->ID} renamed" );
}
