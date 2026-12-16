<?php
/**
 * LinkedIn link from Aia (2026-12-16) on every LinkedIn icon: footer socials and header top bar.
 * Run: docker cp tools/linkedin-2026-12-16.php threeddx_app:/tmp/ && docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/linkedin-2026-12-16.php
 */
$url = 'https://www.linkedin.com/company/3d-diagnostix/';
foreach ( array( 'social_links', 'utility_socials' ) as $opt ) {
	$rows = get_field( $opt, 'option' );
	if ( ! is_array( $rows ) ) {
		WP_CLI::warning( "$opt: not a list" );
		continue;
	}
	$n = 0;
	foreach ( $rows as &$r ) {
		$net = strtolower( (string) ( $r['network'] ?? $r['platform'] ?? $r['icon'] ?? '' ) );
		if ( false !== strpos( $net, 'linkedin' ) ) {
			if ( isset( $r['url'] ) && ! is_array( $r['url'] ) ) {
				$r['url'] = $url;
			} elseif ( isset( $r['link'] ) ) {
				$r['link'] = is_array( $r['link'] ) ? array_merge( $r['link'], array( 'url' => $url ) ) : $url;
			} else {
				$r['url'] = $url;
			}
			++$n;
		}
	}
	unset( $r );
	update_field( $opt, $rows, 'option' );
	WP_CLI::log( "$opt: $n LinkedIn link(s) set" );
}
