<?php
/**
 * Mega menu per Figma "9.2 · Navigation — Header & Menus" (node 10437:13681),
 * Aia 2026-12-16: each category shows its own Featured Product image, and the
 * labels and links follow the Figma dropdowns.
 *   - Solutions (893:9496): Guided Surgery, All-on-X Solutions, Restorations,
 *     Equipment, Other Solutions (two link columns each), Shop (opens the shop).
 *   - Learning Center (10414:15954): Education Hub, Webinars & Articles,
 *     Workflow Hub, Articles; each panel has a short text and "Go to … →".
 * Images: theme assets/figma-2026-12/mega-menu/ (the Figma image fills).
 * Company keeps its own items (no Figma dropdown for it).
 * Run with:
 *   docker cp tools/seed-lib.php threeddx_app:/tmp/ && docker cp tools/mega-menu-figma-2026-12-16.php threeddx_app:/tmp/
 *   docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/mega-menu-figma-2026-12-16.php
 * Idempotent: the children of the categories below are rebuilt on each run.
 */

require_once __DIR__ . '/seed-lib.php';

$menu_id = get_nav_menu_locations()['primary'] ?? 0;
if ( ! $menu_id ) {
	WP_CLI::error( 'No primary menu.' );
}
$items = wp_get_nav_menu_items( $menu_id );
$by_id = array();
foreach ( $items as $it ) {
	$by_id[ $it->ID ] = $it;
}
$children_of = static function ( $parent ) use ( $items ) {
	return array_values( array_filter( $items, fn( $it ) => (int) $it->menu_item_parent === (int) $parent ) );
};
$top = static function ( $title ) use ( $items ) {
	foreach ( $items as $it ) {
		if ( ! $it->menu_item_parent && 0 === strcasecmp( html_entity_decode( $it->title ), $title ) ) {
			return $it;
		}
	}
	WP_CLI::error( "No top menu item $title" );
};
$page_id = static function ( $slug ) {
	$p = get_page_by_path( $slug );
	if ( ! $p ) {
		WP_CLI::warning( "missing page $slug" );
	}
	return $p ? $p->ID : 0;
};
// A menu item for a page (so the current page lights up its tab), or a custom link.
$save_item = static function ( $item_id, $parent, $title, $target, $position, $new_tab = false ) use ( $menu_id, $page_id ) {
	$args = array(
		'menu-item-title'     => $title,
		'menu-item-parent-id' => $parent,
		'menu-item-position'  => $position,
		'menu-item-status'    => 'publish',
		'menu-item-target'    => $new_tab ? '_blank' : '',
	);
	if ( preg_match( '#^https?://#', $target ) ) {
		$args['menu-item-type'] = 'custom';
		$args['menu-item-url']  = $target;
	} else {
		$args['menu-item-type']      = 'post_type';
		$args['menu-item-object']    = 'page';
		$args['menu-item-object-id'] = $page_id( $target );
	}
	return wp_update_nav_menu_item( $menu_id, $item_id, $args );
};
$featured_text = 'Jump right in — get an overview of the basics and get started.';

$menus = array(
	'Solutions'       => array(
		array( 'Guided Surgery', 'guided-surgery-solutions', 'guided-surgery.png', '', array( array( 'Guided Surgery Solutions', 'guided-surgery-solutions' ), array( '3DDX AI Planning', '3ddx-ai-planning' ), array( 'CBCT Scan Analysis', 'cbct-scan-analysis' ), array( '3DDX Guided Surgery Kits', 'guided-surgery-kits' ) ) ),
		array( 'All-on-X Solutions', 'all-on-x', 'all-on-x.png', '', array( array( 'MagnetiX™ GFMR', 'magnetix-guided-surgery' ), array( 'Temporary Restorations', 'temporary-restorations-immediate-transitional' ), array( 'Chairside Assistance', 'chairside-assistance' ), array( 'Photogrammetry', 'photogrammetry' ), array( 'Final Restorations', 'final-restorations' ) ) ),
		array( 'Restorations', 'restorative-solutions', 'restorations.png', '', array( array( 'Crowns & Bridges', 'crowns-bridges' ), array( 'Implant-Supported Restorations', 'implant-supported-restorations' ), array( 'Night Guards & Splints', 'night-guards-splints' ), array( 'Veneers', 'veneers' ), array( 'Removable Restorations', 'removable-restorations' ) ) ),
		array( 'Equipment', 'equipment-solutions', 'equipment.png', '', array( array( 'Scanning Solutions', 'scanning-solutions' ), array( '3DDX Guided Surgery Kits', 'guided-surgery-kits' ), array( '3DDX AOX Kit', 'aox-kit' ), array( '3D Printing Solutions', '3d-printing-solutions' ) ) ),
		array( 'Other Solutions', 'digital-solutions', 'other-solutions.png', '', array( array( 'Digital Design Services', 'digital-design-services' ), array( 'iSmile Clear Aligners', 'ismile-clear-aligners' ), array( 'Mobile Lab Support', 'mobile-lab-support' ), array( 'B2B Solutions', 'b2b-solutions' ) ) ),
		array( 'Shop', 'https://shop.3ddx.com/', '', '', null ),
	),
	'Learning Center' => array(
		array( 'Education Hub', 'education-hub', 'education-hub.png', "Clinical insights from 3DDX in-house experts.\n\nExplore short educational videos and real case studies that break down guided surgery, full-arch planning, and digital workflows, so you tackle every case with confidence.", array() ),
		array( 'Webinars & Articles', 'webinars-articles', 'webinars-articles.jpg', "Recorded sessions and practical reads from 3DDX experts and partner clinicians.\n\nWatch webinars on guided surgery, full-arch planning, and digital dentistry, and read guides you can bring straight to your next case.", array() ),
		array( 'Workflow Hub', 'workflow-hub', 'workflow-hub.png', "Step-by-step guide by 3DDX in-house experts.\n\nDiscover how digital workflows improve precision, efficiency, and patient satisfaction in modern implant dentistry.", array() ),
		array( 'Articles', 'all-on-x-guide', 'articles.jpg', 'A practical guide to planning, guide design, and predictable full-arch implant treatment.', array() ),
	),
);

foreach ( $menus as $tab_title => $categories ) {
	$tab      = $top( $tab_title );
	$existing = $children_of( $tab->ID );
	$kept     = array();
	foreach ( $categories as $pos => $cat ) {
		list( $title, $target, $image, $desc, $links ) = $cat;
		// Reuse the category item in the same place, so its ID (and fields) carry over.
		$old    = $existing[ $pos ] ?? null;
		$cat_id = $save_item( $old ? $old->ID : 0, $tab->ID, $title, $target, $pos + 1, null === $links );
		$kept[] = $cat_id;
		// Its links: drop the old ones, add the Figma ones in Figma order (left column, then right).
		foreach ( $children_of( $cat_id ) as $old_child ) {
			foreach ( $children_of( $old_child->ID ) as $grand ) {
				wp_delete_post( $grand->ID, true );
			}
			wp_delete_post( $old_child->ID, true );
		}
		foreach ( (array) $links as $li => $link ) {
			$save_item( 0, $cat_id, $link[0], $link[1], $li + 1 );
		}
		update_field( 'field_menu_description', $desc, $cat_id );
		if ( $image ) {
			$img = seed_media( 'figma-2026-12/mega-menu/' . $image, $title );
			update_field( 'field_menu_featured_image', $img, $cat_id );
			update_field( 'field_menu_featured_link', array( 'title' => $featured_text, 'url' => '#', 'target' => '' ), $cat_id );
		} else {
			update_field( 'field_menu_featured_image', '', $cat_id );
			update_field( 'field_menu_featured_link', '', $cat_id );
		}
		WP_CLI::log( "$tab_title › $title (" . count( (array) $links ) . ' links)' );
	}
	// Categories Figma no longer has (e.g. Learning Center's old partner links).
	foreach ( $existing as $old ) {
		if ( ! in_array( $old->ID, $kept, true ) ) {
			foreach ( $children_of( $old->ID ) as $child ) {
				wp_delete_post( $child->ID, true );
			}
			wp_delete_post( $old->ID, true );
			WP_CLI::log( "$tab_title: removed {$old->title}" );
		}
	}
	// Re-read for the next tab.
	$items = wp_get_nav_menu_items( $menu_id, array( 'update_post_term_cache' => false ) );
}
wp_cache_flush();

// Every menu label in Title Case (Aia, 2026-12-16): small words stay lower
// case unless first (to, of, and, &, on, in, for, the, a, an, or, with, x).
$small = array( 'to', 'of', 'and', 'on', 'in', 'for', 'the', 'a', 'an', 'or', 'with', 'by', 'at' );
foreach ( wp_get_nav_menu_items( $menu_id, array( 'update_post_term_cache' => false ) ) as $item ) {
	$words = explode( ' ', html_entity_decode( $item->title ) );
	foreach ( $words as $i => $w ) {
		if ( '' === $w || preg_match( '/^[a-z]+[A-Z]/', $w ) || ( $i > 0 && in_array( strtolower( $w ), $small, true ) ) ) { // iSmile stays as the brand writes it.
			continue;
		}
		$words[ $i ] = mb_strtoupper( mb_substr( $w, 0, 1 ) ) . mb_substr( $w, 1 );
	}
	$title = implode( ' ', $words );
	if ( $title !== html_entity_decode( $item->title ) ) {
		wp_update_post( array( 'ID' => $item->ID, 'post_title' => $title ) );
		WP_CLI::log( "Title Case: {$item->title} -> $title" );
	}
}
wp_cache_flush();
