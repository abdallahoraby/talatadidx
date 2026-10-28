<?php
/**
 * Points the mega menu's Solutions > Restorations links at the Batch 2 pages. Run with:
 *   docker cp tools/link-batch2-menu.php threeddx_app:/tmp/
 *   docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/link-batch2-menu.php
 * Idempotent: items are matched by title under "Restorations" and turned into
 * page links in place, so their order and parent stay as they are.
 */

$locations = get_nav_menu_locations();
$menu_id   = $locations['primary'] ?? 0;
if ( ! $menu_id ) {
	WP_CLI::error( 'No menu is assigned to the primary location.' );
}

// Menu title => page slug. Complete and partial dentures live on the Removable Restorations page.
$targets = array(
	'Restorations'            => 'restorative-solutions',
	'Crown and bridge'        => 'crowns-bridges',
	'Implant restorations'    => 'implant-supported-restorations',
	'Night Guard and splints' => 'night-guards-splints',
	'Veneers'                 => 'veneers',
	'Complete Dentures'       => 'removable-restorations',
	'Partial Dentures'        => 'removable-restorations',
	'Removables'              => 'removable-restorations',
);

$items  = wp_get_nav_menu_items( $menu_id );
$parent = 0;
foreach ( $items as $item ) {
	if ( 'Restorations' === $item->title && 0 !== (int) $item->menu_item_parent ) {
		$parent = (int) $item->ID;
	}
}
if ( ! $parent ) {
	WP_CLI::error( 'No "Restorations" item under Solutions.' );
}

foreach ( $items as $item ) {
	$is_hub   = (int) $item->ID === $parent;
	$is_child = (int) $item->menu_item_parent === $parent;
	if ( ( ! $is_hub && ! $is_child ) || ! isset( $targets[ $item->title ] ) ) {
		continue;
	}
	$page = get_page_by_path( $targets[ $item->title ] );
	if ( ! $page ) {
		WP_CLI::warning( "No page for {$item->title}" );
		continue;
	}
	wp_update_nav_menu_item(
		$menu_id,
		$item->ID,
		array(
			'menu-item-title'     => $item->title,
			'menu-item-object-id' => $page->ID,
			'menu-item-object'    => 'page',
			'menu-item-type'      => 'post_type',
			'menu-item-parent-id' => $item->menu_item_parent,
			'menu-item-position'  => $item->menu_order,
			'menu-item-status'    => 'publish',
		)
	);
	WP_CLI::log( "{$item->title} => " . get_permalink( $page ) );
}
