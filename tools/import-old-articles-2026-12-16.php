<?php
/**
 * Articles as dynamic posts (Aia, 2026-12-16).
 *
 * 1. Creates the private "Article Template" page (slug article-template) whose
 *    sections draw every post (single.php): the All-on-X Guide hero with the
 *    post title, the article body showing the post content, "Continue
 *    exploring" with the 3 latest posts, and the closing banner, copied from
 *    the All-on-X Guide page (V3 long-form design).
 * 2. Imports the 10 articles of the old site's blog (tools/old-site-articles.json,
 *    from www.3ddx.com/wp-json/wp/v2/posts; the betting spam post is left out)
 *    as posts with their old slugs and dates, so the old URLs keep working.
 *    Their photos are downloaded into the Media Library.
 * 3. Webinars & Articles and the two All-on-X Guide pages: the article grids
 *    show the latest posts instead of their fixed "#" cards.
 *
 * Run (idempotent: posts are matched by slug and updated):
 *   docker cp tools/import-old-articles-2026-12-16.php threeddx_app:/tmp/
 *   docker cp tools/old-site-articles.json threeddx_app:/tmp/
 *   docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/import-old-articles-2026-12-16.php
 */

if ( ! function_exists( 'threeddx_old_article_link_map' ) ) {
	// Old-site links inside the articles -> where that page lives now (same list in tools/fix-verify-2026-12-16.php).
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

require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

$json = file_exists( '/tmp/old-site-articles.json' ) ? '/tmp/old-site-articles.json' : __DIR__ . '/old-site-articles.json';
$old  = json_decode( file_get_contents( $json ), true );

// Downloads an old-site image once (matched by its source URL); returns the attachment ID.
$sideload = function ( $url, $post_id, $alt = '' ) {
	$url   = preg_replace( '/-\d+x\d+(\.[a-z]+)$/i', '$1', $url ); // Full size, not the 300px thumbnail.
	$found = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'any', 'meta_key' => '_threeddx_source', 'meta_value' => $url, 'fields' => 'ids', 'numberposts' => 1 ) );
	if ( $found ) {
		return (int) $found[0];
	}
	$id = media_sideload_image( $url, $post_id, $alt, 'id' );
	if ( is_wp_error( $id ) ) {
		WP_CLI::warning( "$url: " . $id->get_error_message() );
		return 0;
	}
	update_post_meta( $id, '_threeddx_source', $url );
	if ( $alt ) {
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	}
	return (int) $id;
};

// Old content -> clean HTML: no repeated H1 title, no inline styles or empty
// spans, no bold inside headings, local full-size images without srcset.
$clean = function ( $html, $post_id ) use ( $sideload ) {
	$html = preg_replace( '#<h1[^>]*>.*?</h1>#is', '', $html, 1 );
	$html = preg_replace( '#</?(span|div)[^>]*>#i', '', $html );
	$html = preg_replace( '#\s(style|class|data-[a-z-]+|aria-[a-z-]+|decoding|loading|srcset|sizes|width|height)="[^"]*"#i', '', $html );
	$html = preg_replace_callback(
		'#<(h[2-6])>(.*?)</\1>#is',
		fn( $m ) => '<' . $m[1] . '>' . trim( preg_replace( '#</?(b|strong)>#i', '', $m[2] ) ) . '</' . $m[1] . '>',
		$html
	);
	$html = preg_replace_callback(
		'#<img([^>]*)src="([^"]+)"([^>]*)>#i',
		function ( $m ) use ( $sideload, $post_id ) {
			preg_match( '#alt="([^"]*)"#i', $m[1] . $m[3], $a );
			$id = $sideload( html_entity_decode( $m[2] ), $post_id, html_entity_decode( $a[1] ?? '' ) );
			if ( ! $id ) {
				return '';
			}
			return '<img src="' . esc_url( wp_get_attachment_image_url( $id, 'large' ) ) . '" alt="' . esc_attr( $a[1] ?? '' ) . '" class="wp-image-' . $id . '">';
		},
		$html
	);
	$html = preg_replace( '#<br\s*/?>\s*(?=</(li|p)>)#i', '', $html );
	$html = preg_replace( '#<p>\s*(&nbsp;)?\s*</p>#i', '', $html );
	// Links to the old site's own pages point to the same path here.
	$html = str_replace( array( 'https://www.3ddx.com/', 'https://3ddx.com/' ), home_url( '/' ), $html );
	// Old-site pages that have a different address (or none) on the new site.
	$html = strtr( $html, threeddx_old_article_link_map() );
	return trim( preg_replace( "/\n{3,}/", "\n\n", $html ) );
};

// 1. Article Template page.
$guide = get_page_by_path( 'all-on-x-guide-long-form' ) ?: get_page_by_path( 'all-on-x-guide' );
$rows  = get_field( 'page_builder', $guide->ID, false ) ? get_field( 'page_builder', $guide->ID ) : array();
$tpl   = array();
foreach ( $rows as $row ) {
	switch ( $row['acf_fc_layout'] ) {
		case 'workflow_solution-hero':
			$row['heading_line_1'] = '{title}';
			$row['heading_line_2'] = '';
			foreach ( $row['breadcrumbs'] as &$c ) {
				if ( '' === (string) $c['url'] && ! in_array( $c['label'], array( 'Learning Center' ), true ) ) {
					$c['label'] = '{title}';
				}
			}
			unset( $c );
			break;
		case 'cards_article-body':
			$row['category']  = '';
			$row['read_time'] = '';
			$row['lead']      = '';
			$row['image']     = '';
			$row['glance']    = array( 'label' => '', 'text' => '' );
			$row['tags']      = '';
			$row['blocks']    = array( array( 'type' => 'content' ) );
			break;
		case 'cards_article-grid':
			$row['source']   = 'latest';
			$row['count']    = 3;
			$row['articles'] = array();
			break;
	}
	$tpl[] = $row;
}
$tpl_id = threeddx_article_template_id();
if ( ! $tpl_id ) {
	$tpl_id = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'private', 'post_title' => 'Article Template', 'post_name' => 'article-template', 'post_content' => '' ) );
}
// Image fields need IDs when saved.
foreach ( $tpl as &$row ) {
	foreach ( array( 'background_image', 'bg_image' ) as $k ) {
		if ( ! empty( $row[ $k ]['ID'] ) ) {
			$row[ $k ] = $row[ $k ]['ID'];
		}
	}
}
unset( $row );
update_field( 'page_builder', $tpl, $tpl_id );
WP_CLI::log( "Article Template page: $tpl_id" );

// 2. Posts.
$cat_ids = array();
foreach ( $old as $a ) {
	$existing = get_page_by_path( $a['slug'], OBJECT, 'post' );
	$post_id  = $existing ? $existing->ID : wp_insert_post( array( 'post_type' => 'post', 'post_status' => 'draft', 'post_title' => html_entity_decode( $a['title'] ), 'post_name' => $a['slug'] ) );

	$cats = array();
	foreach ( $a['categories'] as $name ) {
		// "Planning Implants Digitally" was the old site's only Uncategorized article: it joins the others (QA 2026-12-19).
		if ( 'Uncategorized' === $name ) {
			$name = 'Learning and Education';
		}
		$term   = term_exists( $name, 'category' ) ?: wp_insert_term( $name, 'category' );
		$cats[] = (int) ( is_array( $term ) ? $term['term_id'] : $term );
	}

	wp_update_post(
		array(
			'ID'            => $post_id,
			'post_title'    => html_entity_decode( $a['title'], ENT_QUOTES, 'UTF-8' ),
			'post_name'     => $a['slug'],
			'post_status'   => 'publish',
			'post_date'     => str_replace( 'T', ' ', $a['date'] ),
			'post_date_gmt' => get_gmt_from_date( str_replace( 'T', ' ', $a['date'] ) ),
			'edit_date'     => true,
			'post_content'  => $clean( $a['content'], $post_id ),
			'post_category' => $cats ?: array( (int) get_option( 'default_category' ) ),
			'comment_status' => 'closed',
			'ping_status'   => 'closed',
		)
	);
	if ( $a['featured'] ) {
		$thumb = $sideload( $a['featured'], $post_id, $a['featured_alt'] ?: html_entity_decode( $a['title'], ENT_QUOTES, 'UTF-8' ) );
		if ( $thumb ) {
			set_post_thumbnail( $post_id, $thumb );
		}
	}
	WP_CLI::log( "Post $post_id: {$a['slug']}" );
}

// 3. Article grids on Webinars & Articles and the All-on-X Guide pages follow the posts.
foreach ( array( 'webinars-articles' => 9, 'all-on-x-guide' => 3, 'all-on-x-guide-long-form' => 3 ) as $slug => $count ) {
	$page = get_page_by_path( $slug );
	if ( ! $page ) {
		continue;
	}
	$rows = get_field( 'page_builder', $page->ID );
	foreach ( $rows as &$row ) {
		foreach ( array( 'background_image', 'bg_image', 'image' ) as $k ) {
			if ( ! empty( $row[ $k ]['ID'] ) ) {
				$row[ $k ] = $row[ $k ]['ID'];
			}
		}
		if ( 'cards_article-grid' === $row['acf_fc_layout'] ) {
			$row['source'] = 'latest';
			$row['count']  = $count;
		}
	}
	unset( $row );
	update_field( 'page_builder', $rows, $page->ID );
	WP_CLI::log( "$slug: article grid shows the latest $count posts" );
}

// WordPress's sample "Hello world!" post would top the latest-posts grids: back to draft.
$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
if ( $hello && 'publish' === $hello->post_status ) {
	wp_update_post( array( 'ID' => $hello->ID, 'post_status' => 'draft' ) );
	WP_CLI::log( 'Hello world post set to draft' );
}
