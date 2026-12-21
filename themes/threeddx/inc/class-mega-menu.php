<?php
/**
 * Builds a nested tree from a native WP nav menu location, with ACF
 * mega-menu fields (description, featured image/link) attached per item.
 *
 * The menu structure itself (which items exist, parent/child, ordering)
 * is managed natively in Appearance > Menus -- this just reads it into a
 * shape the mega-menu template can render directly, since a standard
 * Walker_Nav_Menu's per-item recursion doesn't fit the sidebar+switchable
 * panel layout a mega menu needs.
 *
 * @package threeddx
 */

class Threeddx_Mega_Menu {

	/**
	 * @param string $location Registered nav menu location (e.g. 'primary').
	 * @return array Top-level items, each with a 'children' array (one level deep).
	 */
	public static function get_tree( $location ) {
		$locations = get_nav_menu_locations();

		if ( empty( $locations[ $location ] ) ) {
			return array();
		}

		$menu_items = wp_get_nav_menu_items( $locations[ $location ] );

		if ( ! $menu_items ) {
			return array();
		}

		$items_by_id = array();

		foreach ( $menu_items as $menu_item ) {
			$items_by_id[ $menu_item->ID ] = array(
				'ID'             => $menu_item->ID,
				'title'          => $menu_item->title,
				// A page that is archived (draft, private, trash) keeps its place in the menu as a plain label: no link to a page visitors can't open.
				'url'            => ( 'post_type' === $menu_item->type && 'publish' !== get_post_status( (int) $menu_item->object_id ) ) ? '#' : $menu_item->url,
				'object_id'      => (int) $menu_item->object_id,
				'target'         => $menu_item->target,
				'parent'         => (int) $menu_item->menu_item_parent,
				'description'    => get_field( 'description', $menu_item->ID ),
				'featured_image' => get_field( 'featured_image', $menu_item->ID ),
				'featured_link'  => get_field( 'featured_link', $menu_item->ID ),
				'featured_caption' => get_field( 'featured_caption', $menu_item->ID ),
				'children'       => array(),
			);
		}

		$tree = array();

		foreach ( $items_by_id as $id => &$item ) {
			if ( $item['parent'] && isset( $items_by_id[ $item['parent'] ] ) ) {
				$items_by_id[ $item['parent'] ]['children'][] = &$item;
			} else {
				$tree[] = &$item;
			}
		}
		unset( $item );

		if ( 'primary' === $location ) {
			foreach ( $tree as &$tab ) {
				if ( 'Learning Center' !== html_entity_decode( $tab['title'] ) ) {
					continue;
				}
				foreach ( $tab['children'] as &$category ) {
					if ( 'Webinars & Articles' === html_entity_decode( $category['title'] ) && empty( $category['description'] ) ) {
						$category['description'] = "Recorded sessions and practical reads from 3DDX experts and partner clinicians.\n\nWatch webinars on guided surgery, full-arch planning, and digital dentistry, and read guides you can bring straight to your next case.";
					}
				}
				unset( $category );
			}
			unset( $tab );
			self::link_company_offers( $tree );
		}

		return $tree;
	}

	private static function link_company_offers( &$tree ) {
		$fragments = array(
			'lease to own'    => 'lease-to-own',
			'bundle packages' => 'bundle-packages',
			'monthly offers'  => 'offers',
		);

		foreach ( $tree as &$tab ) {
			if ( 0 !== strcasecmp( $tab['title'], 'Company' ) ) {
				continue;
			}
			foreach ( $tab['children'] as &$category ) {
				if ( 0 !== strcasecmp( $category['title'], 'Promotions' ) ) {
					continue;
				}
				foreach ( $category['children'] as &$offer ) {
					$label = strtolower( trim( $offer['title'] ) );
					if ( isset( $fragments[ $label ] ) ) {
						$offer['url'] = home_url( '/promotions/#' . $fragments[ $label ] );
					}
				}
				unset( $offer );
			}
			unset( $category );
		}
		unset( $tab );
	}
}
