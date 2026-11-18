<?php
/**
 * Points the mega menu items that were still "#" at the pages and sections built so far, and adds
 * "Webinars & Articles" under Learning Center. Run with:
 *   docker cp tools/link-menu-pages.php threeddx_app:/tmp/
 *   docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/link-menu-pages.php
 * Idempotent. Items with no page yet (Simple/Complex Cases, Photogrammetry Kits, Digital storage services, Shop,
 * Promotions and its offers, Business to Business) stay "#".
 *
 * Partner items link the Company page sections by their heading anchors (#educational-partners,
 * #industry-partners, #integration-partners).
 */

$menu = wp_get_nav_menu_object( 'Primary' );
if ( ! $menu ) {
	WP_CLI::error( 'No "Primary" menu.' );
}
$items = wp_get_nav_menu_items( $menu->term_id );

$page_link = function ( $item, $slug, $anchor = '' ) {
	$page = get_page_by_path( $slug );
	if ( ! $page ) {
		return;
	}
	if ( $anchor ) {
		// A section of the page: a custom link (WordPress page links can't carry a #fragment).
		update_post_meta( $item->ID, '_menu_item_type', 'custom' );
		update_post_meta( $item->ID, '_menu_item_object', 'custom' );
		update_post_meta( $item->ID, '_menu_item_object_id', $item->ID );
		update_post_meta( $item->ID, '_menu_item_url', wp_make_link_relative( get_permalink( $page ) ) . '#' . $anchor );
	} else {
		update_post_meta( $item->ID, '_menu_item_type', 'post_type' );
		update_post_meta( $item->ID, '_menu_item_object', 'page' );
		update_post_meta( $item->ID, '_menu_item_object_id', $page->ID );
		update_post_meta( $item->ID, '_menu_item_url', '' );
	}
	WP_CLI::log( "{$item->ID} {$item->title} -> /{$slug}/" . ( $anchor ? "#{$anchor}" : '' ) );
};

$parents = array();
foreach ( $items as $item ) {
	$parents[ $item->ID ] = $item->title;
}

$learning = null;
$has_webinars = false;
foreach ( $items as $item ) {
	$parent = $parents[ $item->menu_item_parent ] ?? '';
	switch ( $item->title ) {
		case 'Partners':
			$page_link( $item, 'company', 'educational-partners' );
			break;
		case 'Educational Partners':
			$page_link( $item, 'company', 'educational-partners' );
			break;
		case 'Industry Partners':
			$page_link( $item, 'company', 'industry-partners' );
			break;
		case 'Direct Integrations':
			$page_link( $item, 'company', 'integration-partners' );
			break;
		case 'Educational content':
			$page_link( $item, 'education-hub' );
			$learning = $item;
			break;
		case 'Workflow Hub':
			$page_link( $item, 'workflow-hub' );
			break;
		case 'Webinars & Articles':
			$has_webinars = true;
			break;
	}
}

// "Webinars & Articles" sits in the Learning Center column, after Workflow Hub.
if ( $learning && ! $has_webinars && ( $page = get_page_by_path( 'webinars-articles' ) ) ) {
	$workflow = array_values( array_filter( $items, fn( $i ) => 'Workflow Hub' === $i->title ) );
	$id       = wp_update_nav_menu_item(
		$menu->term_id,
		0,
		array(
			'menu-item-title'     => 'Webinars & Articles',
			'menu-item-object'    => 'page',
			'menu-item-object-id' => $page->ID,
			'menu-item-type'      => 'post_type',
			'menu-item-status'    => 'publish',
			'menu-item-parent-id' => $learning->ID,
			'menu-item-position'  => $workflow ? $workflow[0]->menu_order + 1 : 0,
		)
	);
	WP_CLI::log( "Added Webinars & Articles ({$id}) under {$learning->title}" );
	// Keep the items after it in order.
	foreach ( $items as $item ) {
		if ( $workflow && $item->ID !== $workflow[0]->ID && $item->menu_order > $workflow[0]->menu_order ) {
			wp_update_post( array( 'ID' => $item->ID, 'menu_order' => $item->menu_order + 1 ) );
		}
	}
}
