<?php
/**
 * Fixes from the 2026-12-16 verification pass of Aia's requests (idempotent).
 *
 * 1. Buttons that still pointed at the old site's Fine-Tune page (www.3ddx.com/finetune/,
 *    which is only the calendly.com/3ddx-ft booking widget and will not exist once this
 *    site replaces 3ddx.com) open the Fine-Tune Calendly in a new tab, like the
 *    "Book a Fine-Tuning Session" buttons. Only that link sub-field is written, never
 *    the whole page_builder (re-saving it empties ACF video fields).
 * 2. Links inside the 10 imported articles that kept old-site paths (/services/..., /finetune/,
 *    the 3DDX Connect /auth/sign-in that answers 404) point at the matching new page.
 *
 * Run:
 *   docker cp tools/fix-verify-2026-12-16.php threeddx_app:/tmp/
 *   docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/fix-verify-2026-12-16.php
 */
global $wpdb;

if ( ! function_exists( 'threeddx_old_article_link_map' ) ) {
	// Same list as in tools/import-old-articles-2026-12-16.php.
	function threeddx_old_article_link_map() {
		return array(
			home_url( '/services/surgical-guides/' )                              => home_url( '/guided-surgery-solutions/' ),
			home_url( '/services/restorations/' )                                 => home_url( '/final-restorations/' ),
			home_url( '/services/dental-radiology-reports/' )                     => home_url( '/cbct-scan-analysis/' ),
			home_url( '/services/all-on-x-solutions-full-arch-guided-surgery/' ) => home_url( '/all-on-x/' ),
			home_url( '/finetune/' )                                              => 'https://calendly.com/3ddx-ft',
			'https://3ddiagnostix.com/newconnect-ui/auth/sign-in'                 => 'https://3ddiagnostix.com/newconnect-ui/',
		);
	}
}

// 1. Old Fine-Tune page links in page sections.
$calendly = 'https://calendly.com/3ddx-ft';
$rows     = $wpdb->get_results(
	"SELECT m.meta_id, m.post_id, m.meta_value FROM {$wpdb->postmeta} m
	 JOIN {$wpdb->posts} p ON p.ID = m.post_id
	 WHERE p.post_type IN ('page','post') AND m.meta_value LIKE 'a:%' AND m.meta_value LIKE '%3ddx.com/finetune%'"
);
$n = 0;
foreach ( $rows as $r ) {
	$v = maybe_unserialize( $r->meta_value );
	if ( ! is_array( $v ) || ! isset( $v['url'] ) || false === strpos( $v['url'], '3ddx.com/finetune' ) ) {
		continue;
	}
	$v['url']    = $calendly;
	$v['target'] = '_blank';
	$wpdb->update( $wpdb->postmeta, array( 'meta_value' => maybe_serialize( $v ) ), array( 'meta_id' => $r->meta_id ) );
	clean_post_cache( (int) $r->post_id );
	$n++;
}
WP_CLI::log( "$n old Fine-Tune page button(s) -> $calendly" );

// 2. Old-site paths inside article content.
$map = threeddx_old_article_link_map();
$m   = 0;
foreach ( get_posts( array( 'post_type' => 'post', 'post_status' => 'any', 'numberposts' => -1 ) ) as $post ) {
	$new = strtr( $post->post_content, $map );
	if ( $new !== $post->post_content ) {
		$wpdb->update( $wpdb->posts, array( 'post_content' => $new ), array( 'ID' => $post->ID ) );
		clean_post_cache( $post->ID );
		$m++;
	}
}
WP_CLI::log( "$m article(s) with old-site links updated" );
wp_cache_flush();
