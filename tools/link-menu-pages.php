<?php
/**
 * Points the mega menu items that were still "#" at the pages and sections built so far, and adds
 * "Webinars & Articles" under Learning Center. Run with:
 *   docker cp tools/link-menu-pages.php threeddx_app:/tmp/
 *   docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/link-menu-pages.php
 * Idempotent. Simple/Complex Cases open their tiers on Guided Surgery Solutions (#simple-cases, #complex-cases, ids
 * from the Case Tiers titles) and Photogrammetry Kits opens the Photogrammetry page (Aia, 2026-12-16). Items with no
 * page yet (Digital storage services, Shop) stay "#". Other solutions opens the Digital Solutions hub. Promotions, its offers and the top-level Promotions tab open /promotions/.
 *
 * Partner items link the Company page sections by their heading anchors (#educational-partners,
 * #industry-partners, #integration-partners).
 */

$menu = wp_get_nav_menu_object( 'Primary' );
if ( ! $menu ) {
	WP_CLI::error( 'No "Primary" menu.' );
}
$items = wp_get_nav_menu_items( $menu->term_id );

$page_link = function ( $item, $slug, $anchor = '' ) {
	$page = get_page_by_path( $slug );
	if ( ! $page ) {
		return;
	}
	if ( $anchor ) {
		// A section of the page: a custom link (WordPress page links can't carry a #fragment).
		update_post_meta( $item->ID, '_menu_item_type', 'custom' );
		update_post_meta( $item->ID, '_menu_item_object', 'custom' );
		update_post_meta( $item->ID, '_menu_item_object_id', $item->ID );
		update_post_meta( $item->ID, '_menu_item_url', wp_make_link_relative( get_permalink( $page ) ) . '#' . $anchor );
	} else {
		update_post_meta( $item->ID, '_menu_item_type', 'post_type' );
		update_post_meta( $item->ID, '_menu_item_object', 'page' );
		update_post_meta( $item->ID, '_menu_item_object_id', $page->ID );
		update_post_meta( $item->ID, '_menu_item_url', '' );
	}
	WP_CLI::log( "{$item->ID} {$item->title} -> /{$slug}/" . ( $anchor ? "#{$anchor}" : '' ) );
};

$parents = array();
foreach ( $items as $item ) {
	$parents[ $item->ID ] = $item->title;
}

$learning = null;
$has_webinars = false;
foreach ( $items as $item ) {
	$parent = $parents[ $item->menu_item_parent ] ?? '';
	// Titles come back HTML-encoded ("Webinars &#038; Articles"); decode so the checks below match.
	switch ( html_entity_decode( $item->title, ENT_QUOTES, 'UTF-8' ) ) {
		case 'Partners':
			$page_link( $item, 'company', 'educational-partners' );
			break;
		case 'Educational Partners':
			$page_link( $item, 'company', 'educational-partners' );
			break;
		case 'Simple Cases':
			$page_link( $item, 'guided-surgery-solutions', 'simple-cases' );
			break;
		case 'Complex Cases':
			$page_link( $item, 'guided-surgery-solutions', 'complex-cases' );
			break;
		case 'Photogrammetry Kits':
			$page_link( $item, 'photogrammetry' );
			break;
		case 'Other solutions':
			$page_link( $item, 'digital-solutions' );
			break;
		case 'Promotions':
		case 'Lease to own':
		case 'Bundle Packages':
		case 'Monthly offers':
			$page_link( $item, 'promotions' );
			break;
		case 'Industry Partners':
			$page_link( $item, 'company', 'industry-partners' );
			break;
		case 'Direct Integrations':
			$page_link( $item, 'company', 'integration-partners' );
			break;
		case 'Educational content':
			$page_link( $item, 'education-hub' );
			$learning = $item;
			break;
		case 'Workflow Hub':
			$page_link( $item, 'workflow-hub' );
			break;
		case 'Webinars & Articles':
			$has_webinars = true;
			break;
	}
}

// "Webinars & Articles" sits in the Learning Center column, after Workflow Hub.
if ( $learning && ! $has_webinars && ( $page = get_page_by_path( 'webinars-articles' ) ) ) {
	$workflow = array_values( array_filter( $items, fn( $i ) => 'Workflow Hub' === $i->title ) );
	$id       = wp_update_nav_menu_item(
		$menu->term_id,
		0,
		array(
			'menu-item-title'     => 'Webinars & Articles',
			'menu-item-object'    => 'page',
			'menu-item-object-id' => $page->ID,
			'menu-item-type'      => 'post_type',
			'menu-item-status'    => 'publish',
			'menu-item-parent-id' => $learning->ID,
			'menu-item-position'  => $workflow ? $workflow[0]->menu_order + 1 : 0,
		)
	);
	WP_CLI::log( "Added Webinars & Articles ({$id}) under {$learning->title}" );
	// Keep the items after it in order.
	foreach ( $items as $item ) {
		if ( $workflow && $item->ID !== $workflow[0]->ID && $item->menu_order > $workflow[0]->menu_order ) {
			wp_update_post( array( 'ID' => $item->ID, 'menu_order' => $item->menu_order + 1 ) );
		}
	}
}

// Footer links with a page (Figma footer 2284:2679). Services has none yet.
$cols = get_field( 'footer_columns', 'option' );
if ( $cols ) {
	$map = array( 'About Us' => 'company', 'Contact Us' => 'contact-us', 'Blog' => 'webinars-articles', 'Faq' => 'faq', 'Privacy Policy' => 'privacy-policy', 'Terms and Conditions' => 'terms-and-conditions', 'License' => 'license' );
	foreach ( $cols as &$col ) {
		foreach ( $col['links'] as &$link ) {
			if ( isset( $map[ $link['label'] ] ) && ( $page = get_page_by_path( $map[ $link['label'] ] ) ) ) {
				$link['url'] = get_permalink( $page );
			}
		}
	}
	unset( $col, $link );
	update_field( 'footer_columns', $cols, 'option' );
	WP_CLI::log( 'Footer links updated' );
}
