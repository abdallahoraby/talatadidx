<?php
/**
 * Applies the current Figma 9.2 mega menu content.
 *
 * The same update is available in Tools > 3DDX content updates.
 * Run with the threeddx theme active:
 *   docker cp tools/mega-menu-figma-2026-12-16.php threeddx_app:/tmp/
 *   docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/mega-menu-figma-2026-12-16.php
 */

$result = threeddx_mega_menu_2026_12_21();
if ( is_wp_error( $result ) ) {
	WP_CLI::error( $result->get_error_message() );
}
foreach ( $result as $line ) {
	WP_CLI::log( $line );
}
WP_CLI::success( 'Figma mega menu updated.' );
