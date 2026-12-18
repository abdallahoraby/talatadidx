<?php
/**
 * Articles QA 2026-12-19: "Planning Implants Digitally: Why It's a Must for
 * Modern Dentistry" was the only one of the 10 imported articles missing from
 * Webinars & Articles, and the only one with no "Learning and Education"
 * label (on the old site it sat in "Uncategorized", which the label skips).
 *
 * Run from wp-admin: Tools → 3DDX content updates. Safe to run twice.
 *
 * @package threeddx
 */

/**
 * Put the post in "Learning and Education" and add its card to the hand-picked
 * Articles grid on Webinars & Articles, in date order (after the Featured
 * photogrammetry card, before the stackable guide one).
 *
 * @return array|WP_Error Log lines, or an error (nothing changed).
 */
function threeddx_articles_2026_12_19() {
	$slug = 'planning-implants-digitally-why-its-a-must-for-modern-dentistry';
	$post = get_page_by_path( $slug, OBJECT, 'post' );
	$page = get_page_by_path( 'webinars-articles' );
	if ( ! $post || ! $page ) {
		return new WP_Error( 'articles', 'The Planning Implants Digitally post or the Webinars & Articles page is missing. Nothing was changed.' );
	}
	$row = array_search( 'cards_article-grid', array_values( (array) get_post_meta( $page->ID, 'page_builder', true ) ), true );
	if ( false === $row ) {
		return new WP_Error( 'articles', 'No Article Grid row on the Webinars & Articles page. Nothing was changed.' );
	}
	$log = array();

	// 1. Category.
	$term = term_exists( 'Learning and Education', 'category' );
	if ( ! $term ) {
		$term = wp_insert_term( 'Learning and Education', 'category' );
		if ( is_wp_error( $term ) ) {
			return $term;
		}
	}
	wp_set_post_categories( $post->ID, array( (int) $term['term_id'] ) );
	$log[] = "Post {$post->ID}: category Learning and Education (Uncategorized removed).";

	// 2. Card on Webinars & Articles (hand-picked list, source "manual").
	$base = "page_builder_{$row}_articles";
	if ( 'latest' === get_post_meta( $page->ID, "page_builder_{$row}_source", true ) ) {
		$log[] = 'The Articles grid shows the latest posts, so the post is listed already: no card added.';
	} else {
		$fields = array( 'image', 'badge', 'title', 'link' );
		$count  = (int) get_post_meta( $page->ID, $base, true );
		$cards  = array();
		for ( $i = 0; $i < $count; $i++ ) {
			$card = array();
			foreach ( $fields as $f ) {
				$card[ $f ] = get_post_meta( $page->ID, "{$base}_{$i}_{$f}", true );
			}
			$cards[] = $card;
		}
		$listed = array_filter( $cards, fn( $c ) => false !== strpos( (string) ( $c['link']['url'] ?? '' ), '/' . $slug ) );
		if ( $listed ) {
			$log[] = 'The Articles grid lists the post already: no card added.';
		} else {
			$new = array(
				'image' => (int) get_post_thumbnail_id( $post ),
				'badge' => '',
				'title' => get_the_title( $post ),
				'link'  => array( 'title' => 'Explore more', 'url' => get_permalink( $post ), 'target' => '' ),
			);
			// Newest first, as the list is: after the first card whose post is newer.
			$at = 0;
			foreach ( $cards as $i => $c ) {
				// By the slug: saved links may carry another host (localhost:8080).
				$other = get_page_by_path( basename( (string) wp_parse_url( (string) ( $c['link']['url'] ?? '' ), PHP_URL_PATH ) ), OBJECT, 'post' );
				if ( $other && get_post_time( 'U', true, $other ) > get_post_time( 'U', true, $post ) ) {
					$at = $i + 1;
				}
			}
			array_splice( $cards, $at, 0, array( $new ) );
			foreach ( $cards as $i => $c ) {
				foreach ( $fields as $f ) {
					update_post_meta( $page->ID, "{$base}_{$i}_{$f}", $c[ $f ] );
					update_post_meta( $page->ID, "_{$base}_{$i}_{$f}", 'field_article_grid_article_' . $f );
				}
			}
			update_post_meta( $page->ID, $base, count( $cards ) );
			update_post_meta( $page->ID, "_{$base}", 'field_article_grid_articles' );
			if ( (int) get_post_meta( $page->ID, "page_builder_{$row}_count", true ) < count( $cards ) ) {
				update_post_meta( $page->ID, "page_builder_{$row}_count", count( $cards ) );
			}
			$log[] = sprintf( 'Webinars & Articles: card added as number %d of %d.', $at + 1, count( $cards ) );
		}
	}

	update_option( 'threeddx_articles_2026_12_19_done', time(), false );
	$log[] = 'Done.';
	return $log;
}
