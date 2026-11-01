<?php
/**
 * Points the mega menu's Solutions links at the Batch 3 pages. Run with:
 *   docker cp tools/link-batch3-menu.php threeddx_app:/tmp/
 *   docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/link-batch3-menu.php
 * Idempotent: items are matched by title under Solutions and turned into page
 * links in place. AI Planning and Digital Design Services had no item, so they
 * are added under "other solutions" unless they already exist.
 */

$locations = get_nav_menu_locations();
$menu_id   = $locations['primary'] ?? 0;
if ( ! $menu_id ) {
	WP_CLI::error( 'No menu is assigned to the primary location.' );
}

// Menu title => page slug.
$targets = array(
	'Guided surgery solutions' => 'guided-surgery-solutions',
	'Clear aligners (I-SMILE)' => 'ismile-clear-aligners',
	'CT Scans Analysis'        => 'cbct-scan-analysis',
	'Mobile Lab'               => 'mobile-lab-support',
);
$new     = array(
	'3DDX AI Planning'        => '3ddx-ai-planning',
	'Digital Design Services' => 'digital-design-services',
);

$items  = wp_get_nav_menu_items( $menu_id );
$titles = wp_list_pluck( $items, 'title' );
$other  = 0;
foreach ( $items as $item ) {
	if ( 'other solutions' === $item->title ) {
		$other = (int) $item->ID;
	}
	if ( ! isset( $targets[ $item->title ] ) ) {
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

foreach ( $new as $title => $slug ) {
	$page = get_page_by_path( $slug );
	if ( ! $page || ! $other || in_array( $title, $titles, true ) ) {
		continue;
	}
	wp_update_nav_menu_item(
		$menu_id,
		0,
		array(
			'menu-item-title'     => $title,
			'menu-item-object-id' => $page->ID,
			'menu-item-object'    => 'page',
			'menu-item-type'      => 'post_type',
			'menu-item-parent-id' => $other,
			'menu-item-status'    => 'publish',
		)
	);
	WP_CLI::log( "Added {$title} => " . get_permalink( $page ) );
}
