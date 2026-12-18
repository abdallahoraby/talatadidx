<?php
/**
 * Articles to Figma V5: WP-CLI wrapper. The update itself lives in the theme
 * (inc/article-v5-migrate.php) and also runs from wp-admin: Tools → Article V5 update.
 *
 *   docker cp tools/article-v5-2026-12-18.php threeddx_app:/tmp/
 *   docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/article-v5-2026-12-18.php
 */
$result = threeddx_article_v5_migrate();
if ( is_wp_error( $result ) ) {
	WP_CLI::error( $result->get_error_message() );
}
foreach ( $result as $line ) {
	WP_CLI::log( $line );
}
WP_CLI::success( 'Done.' );
