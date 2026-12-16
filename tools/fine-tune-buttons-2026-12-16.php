<?php
/**
 * "Book a Fine-Tuning Session" buttons (Aia, 2026-12-16): every one opens the
 * Fine-Tune Calendly (the top bar's "Join fine-tune" link) in a new tab, not
 * Contact Us. Idempotent. Run: wp eval-file tools/fine-tune-buttons-2026-12-16.php
 */
global $wpdb;
$calendly = 'https://calendly.com/3ddx-ft';
foreach ( (array) get_field( 'utility_links', 'option' ) as $l ) {
	if ( false !== stripos( $l['label'] ?? '', 'fine-tune' ) && ! empty( $l['url'] ) && '#' !== $l['url'] ) {
		$calendly = $l['url'];
	}
}
$rows = $wpdb->get_results( "SELECT meta_id, post_id, meta_key, meta_value FROM {$wpdb->postmeta} WHERE meta_value LIKE 'a:%' AND meta_value LIKE '%Book a Fine-Tun%'" );
$n    = 0;
foreach ( $rows as $r ) {
	$v = maybe_unserialize( $r->meta_value );
	if ( ! is_array( $v ) || false === stripos( $v['title'] ?? '', 'fine-tun' ) ) {
		continue;
	}
	if ( $v['url'] === $calendly && '_blank' === $v['target'] ) {
		continue;
	}
	$v['url']    = $calendly;
	$v['target'] = '_blank';
	$wpdb->update( $wpdb->postmeta, array( 'meta_value' => maybe_serialize( $v ) ), array( 'meta_id' => $r->meta_id ) );
	clean_post_cache( (int) $r->post_id );
	$n++;
}
wp_cache_flush();
WP_CLI::log( "$n Book a Fine-Tuning Session button(s) -> $calendly" );
