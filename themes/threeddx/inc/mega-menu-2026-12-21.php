<?php
/**
 * Apply the Figma 9.2 navigation content to the native Primary menu.
 *
 * @package threeddx
 */

function threeddx_mega_menu_2026_12_21() {
	if ( ! function_exists( 'update_field' ) ) {
		return new WP_Error( 'menu_acf', 'Advanced Custom Fields must be active.' );
	}
	$menu_id = get_nav_menu_locations()['primary'] ?? 0;
	$items   = $menu_id ? wp_get_nav_menu_items( $menu_id ) : array();
	if ( ! $items ) {
		return new WP_Error( 'menu_missing', 'The Primary menu is missing.' );
	}

	$learning_card = array( 'learning-featured.png', 'Introducing the 3DDX ALL-ON-X Kit', 'Khaled Al Saeed · CEO, 3DDX' );
	$menus = array(
		'Solutions' => array(
			array( 'Guided Surgery', 'guided-surgery-solutions', array( 'guided-surgery-featured.png', '3DDX AI™ Planning', 'AI-Powered Planning. Human-in-the-loop Clinical Expertise.' ), '', array(
				'Guided Surgery Solutions' => 'guided-surgery-solutions',
				'3DDX AI Planning' => '3ddx-ai-planning',
				'CBCT Scan Analysis' => 'cbct-scan-analysis',
			), 'Guided surgery solutions' ),
			array( 'All-on-X Solutions', 'all-on-x', array( 'all-on-x.png', 'MagnetiX™ GFMR', 'Stackable Full-Arch Surgery System' ), '', array(
				'MagnetiX™ GFMR' => 'magnetix-guided-surgery',
				'Temporary Restorations' => 'temporary-restorations-immediate-transitional',
				'Chairside Assistance' => 'chairside-assistance',
				'Photogrammetry' => 'photogrammetry',
				'Final Restorations' => 'final-restorations',
			), 'All on X solutions' ),
			array( 'Restorations', 'restorative-solutions', array( 'restorations-featured.png', 'Implant-Supported Restorations', 'Precision Prosthetics for Single & Multi-Unit Implant Cases' ), '', array(
				'Crowns & Bridges' => 'crowns-bridges',
				'Implant-Supported Restorations' => 'implant-supported-restorations',
				'Night Guards & Splints' => 'night-guards-splints',
				'Veneers' => 'veneers',
				'Removable Restorations' => 'removable-restorations',
			), '' ),
			array( 'Equipment', 'equipment-solutions', array( 'equipment-featured.png', '3DDX AOX Kit', 'Verified Full-Arch Implant Capture. Connected Workflow' ), '', array(
				'Scanning Solutions' => 'scanning-solutions',
				'3DDX Guided Surgery Kits' => 'guided-surgery-kits',
				'3DDX AOX Kit' => 'aox-kit',
				'3D Printing Solutions' => '3d-printing-solutions',
			), 'Capital Equipment' ),
			array( 'Other Solutions', 'digital-solutions', array( 'other-solutions-featured.png', 'iSmile Clear Aligners', 'Clear Path to a Better Smile' ), '', array(
				'Digital Design Services' => 'digital-design-services',
				'iSmile Clear Aligners' => 'ismile-clear-aligners',
				'Mobile Lab Support' => 'mobile-lab-support',
				'B2B Solutions' => 'b2b-solutions',
			), '' ),
			array( 'Shop', 'https://shop.3ddx.com/', array(), '', array(), '' ),
		),
		'Learning Center' => array(
			array( 'Education Hub', 'education-hub', $learning_card, "Clinical insights from 3DDX in-house experts.\n\nExplore short educational videos and real case studies that break down guided surgery, full-arch planning, and digital workflows, so you tackle every case with confidence.", array(), 'Educational content' ),
			array( 'Webinars & Articles', 'webinars-articles', $learning_card, "Recorded sessions and practical reads from 3DDX experts and partner clinicians.\n\nWatch webinars on guided surgery, full-arch planning, and digital dentistry, and read guides you can bring straight to your next case.", array(), '' ),
			array( 'Workflow Hub', 'workflow-hub', $learning_card, "Step-by-step guide by 3DDX in-house experts.\n\nDiscover how digital workflows improve precision, efficiency, and patient satisfaction in modern implant dentistry.", array(), '' ),
			array( 'Articles', 'all-on-x-guide', $learning_card, 'A practical guide to planning, guide design, and predictable full-arch implant treatment.', array(), '' ),
		),
	);

	$children = array();
	foreach ( $items as $item ) {
		$children[ (int) $item->menu_item_parent ][] = $item;
	}
	$find = static function ( $parent, $title, $alias = '' ) use ( $children ) {
		foreach ( $children[ $parent ] ?? array() as $item ) {
			$label = html_entity_decode( $item->title, ENT_QUOTES, 'UTF-8' );
			if ( 0 === strcasecmp( $label, $title ) || ( $alias && 0 === strcasecmp( $label, $alias ) ) ) {
				return $item->ID;
			}
		}
		return 0;
	};

	// Resolve all pages and import all images before modifying the menu.
	$pages = array();
	$media = array();
	$log   = array();
	foreach ( $menus as $tab => $categories ) {
		if ( ! $find( 0, $tab ) ) {
			return new WP_Error( 'menu_tab', "Missing Primary menu tab: $tab." );
		}
		foreach ( $categories as list( $title, $target, $card, $description, $links ) ) {
			foreach ( array_merge( array( $target ), array_values( $links ) ) as $slug ) {
				if ( filter_var( $slug, FILTER_VALIDATE_URL ) || isset( $pages[ $slug ] ) ) {
					continue;
				}
				$page = get_page_by_path( $slug );
				if ( ! $page ) {
					return new WP_Error( 'menu_page', "Missing menu page: $slug." );
				}
				$pages[ $slug ] = $page->ID;
			}
			if ( $card && ! isset( $media[ $card[0] ] ) ) {
				$media[ $card[0] ] = threeddx_av5_import_media( 'figma-2026-12/mega-menu/' . $card[0], $card[1], $log );
				if ( ! $media[ $card[0] ] ) {
					return new WP_Error( 'menu_image', "Could not import menu image: {$card[0]}." );
				}
			}
		}
	}

	$save = static function ( $id, $parent, $title, $target, $position ) use ( $menu_id, $pages ) {
		$args = array(
			'menu-item-title'     => $title,
			'menu-item-parent-id' => $parent,
			'menu-item-position'  => $position,
			'menu-item-status'    => 'publish',
		);
		if ( isset( $pages[ $target ] ) ) {
			$args['menu-item-type']      = 'post_type';
			$args['menu-item-object']    = 'page';
			$args['menu-item-object-id'] = $pages[ $target ];
		} else {
			$args['menu-item-type']   = 'custom';
			$args['menu-item-url']    = $target;
			$args['menu-item-target'] = '_blank';
		}
		return wp_update_nav_menu_item( $menu_id, $id, $args );
	};

	// Reuse matching menu items so their IDs and other metadata survive.
	$remove = array();
	foreach ( $menus as $tab => $categories ) {
		$tab_id = $find( 0, $tab );
		$kept   = array();
		foreach ( $categories as $position => list( $title, $target, $card, $description, $links, $alias ) ) {
			$category_id = $save( $find( $tab_id, $title, $alias ), $tab_id, $title, $target, $position + 1 );
			if ( is_wp_error( $category_id ) ) {
				return $category_id;
			}
			$kept[] = $category_id;
			$link_ids = array();
			$link_position = 0;
			foreach ( $links as $label => $slug ) {
				$link_id = $save( $find( $category_id, $label ), $category_id, $label, $slug, ++$link_position );
				if ( is_wp_error( $link_id ) ) {
					return $link_id;
				}
				$link_ids[] = $link_id;
			}
			foreach ( $children[ $category_id ] ?? array() as $old ) {
				if ( ! in_array( $old->ID, $link_ids, true ) ) {
					$remove[] = $old->ID;
				}
			}
			update_field( 'field_menu_description', $description, $category_id );
			update_field( 'field_menu_featured_image', $card ? $media[ $card[0] ] : '', $category_id );
			update_field( 'field_menu_featured_link', $card ? array( 'title' => $card[1], 'url' => '#', 'target' => '' ) : '', $category_id );
			update_field( 'field_menu_featured_caption', $card[2] ?? '', $category_id );
			$log[] = "$tab › $title";
		}
		foreach ( $children[ $tab_id ] ?? array() as $old ) {
			if ( ! in_array( $old->ID, $kept, true ) ) {
				$remove[] = $old->ID;
			}
		}
	}
	// Remove only superseded items under the two Figma dropdowns.
	$delete = static function ( $id ) use ( &$delete, $children ) {
		foreach ( $children[ $id ] ?? array() as $child ) {
			$delete( $child->ID );
		}
		wp_delete_post( $id, true );
	};
	foreach ( $remove as $id ) {
		$delete( $id );
	}
	update_option( 'threeddx_mega_menu_2026_12_21_done', time(), false );
	return $log;
}
