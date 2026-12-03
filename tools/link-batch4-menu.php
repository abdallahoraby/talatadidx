<?php
/**
 * Points the Solutions > Capital Equipment menu items at the Batch 4 Equipment pages. Run with:
 *   docker cp tools/link-batch4-menu.php threeddx_app:/tmp/ && docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/link-batch4-menu.php
 * Idempotent. "Photogrammetry Kits" has no Batch 4 page yet and stays as it is.
 */

$targets = array(
	'Capital Equipment'   => 'equipment-solutions',
	'Guided Kits'         => 'guided-surgery-kits',
	'Intra oral scanners' => 'scanning-solutions',
	'3D Printers'         => '3d-printing-solutions',
);

foreach ( get_posts( array( 'post_type' => 'nav_menu_item', 'numberposts' => -1, 'post_status' => 'any' ) ) as $item ) {
	$slug = $targets[ $item->post_title ] ?? null;
	$page = $slug ? get_page_by_path( $slug ) : null;
	if ( ! $page ) {
		continue;
	}
	update_post_meta( $item->ID, '_menu_item_type', 'post_type' );
	update_post_meta( $item->ID, '_menu_item_object', 'page' );
	update_post_meta( $item->ID, '_menu_item_object_id', $page->ID );
	update_post_meta( $item->ID, '_menu_item_url', '' );
	WP_CLI::log( "{$item->post_title} -> /{$slug}/" );
}
