<?php
/**
 * WP-CLI: update only the canonical All-on-X page to the full V5 article.
 * Run with wp eval-file tools/fix-all-on-x-guide.php after deploying the theme.
 */

$result = threeddx_article_v5_migrate( true );
if ( is_wp_error( $result ) ) {
	WP_CLI::error( $result->get_error_message() );
}
foreach ( $result as $line ) {
	WP_CLI::log( $line );
}

foreach ( array( 'all-on-x-guide', 'article-template', 'webinars-articles' ) as $slug ) {
	$page = get_page_by_path( $slug );
	if ( ! $page ) {
		continue;
	}
	$log = array();
	threeddx_webinars_article_cover( $page->ID, $log );
	foreach ( $log as $line ) {
		WP_CLI::log( $line );
	}
	$row = array_search( 'cards_article-grid', array_values( (array) get_post_meta( $page->ID, 'page_builder', true ) ), true );
	if ( false === $row ) {
		continue;
	}
	$base = "page_builder_{$row}_articles";
	$count = (int) get_post_meta( $page->ID, $base, true );
	for ( $i = 0; $i < $count; $i++ ) {
		$key = "{$base}_{$i}_link";
		$link = get_post_meta( $page->ID, $key, true );
		if ( ! empty( $link['url'] ) ) {
			$link['url'] = threeddx_all_on_x_url( $link['url'] );
			update_post_meta( $page->ID, $key, $link );
		}
	}
}

WP_CLI::success( 'All-on-X guide updated.' );
