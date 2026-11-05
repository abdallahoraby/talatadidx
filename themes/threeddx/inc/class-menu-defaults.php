<?php
/**
 * Creates the default "Primary" menu structure (Solutions/Company/Learning
 * Center categories and sub-links from the shared design) if nothing is
 * assigned to the 'primary' location yet.
 *
 * There's no ACF default_value equivalent for native WP menu items, so this
 * is the "dummy content" for the mega menu's structure -- it runs once and
 * is a starting point: edit/rearrange it like any other menu in
 * Appearance > Menus afterwards. Never overwrites an existing assignment.
 *
 * @package threeddx
 */

class Threeddx_Menu_Defaults {

	public function __construct() {
		add_action( 'after_setup_theme', array( $this, 'maybe_create_default_menu' ), 20 );
	}

	public function maybe_create_default_menu() {
		$locations = get_nav_menu_locations();

		if ( ! empty( $locations['primary'] ) && wp_get_nav_menu_object( $locations['primary'] ) ) {
			return;
		}

		$existing = wp_get_nav_menu_object( 'Primary' );
		$menu_id  = $existing ? $existing->term_id : wp_create_nav_menu( 'Primary' );

		if ( is_wp_error( $menu_id ) ) {
			return;
		}

		if ( empty( wp_get_nav_menu_items( $menu_id ) ) ) {
			$this->populate_menu( $menu_id );
		}

		$locations['primary'] = $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}

	private function add_item( $menu_id, $title, $parent = 0, $url = '#' ) {
		$item_id = wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'     => $title,
				'menu-item-url'       => $url,
				'menu-item-parent-id' => $parent,
				'menu-item-status'    => 'publish',
				'menu-item-type'      => 'custom',
			)
		);

		return is_wp_error( $item_id ) ? 0 : $item_id;
	}

	private function populate_menu( $menu_id ) {
		$solutions = $this->add_item( $menu_id, 'Solutions' );

		$guided = $this->add_item( $menu_id, 'Guided surgery solutions', $solutions );
		$this->add_item( $menu_id, 'Simple Cases', $guided );
		$this->add_item( $menu_id, 'Complex Cases', $guided );

		$all_on_x = $this->add_item( $menu_id, 'All on X solutions', $solutions );
		$this->add_item( $menu_id, 'MagnetiX (GFMR)', $all_on_x );
		$this->add_item( $menu_id, 'Photogrammetry', $all_on_x );
		$this->add_item( $menu_id, 'Temp. restoration', $all_on_x );
		$this->add_item( $menu_id, 'Final Restoration (GFMR FMP)', $all_on_x );

		$restorations = $this->add_item( $menu_id, 'Restorations', $solutions );
		$this->add_item( $menu_id, 'Crown and bridge', $restorations );
		$this->add_item( $menu_id, 'Implant restorations', $restorations );
		$this->add_item( $menu_id, 'Night Guard and splints', $restorations );
		$this->add_item( $menu_id, 'Veneers', $restorations );
		$this->add_item( $menu_id, 'Complete Dentures', $restorations );
		$this->add_item( $menu_id, 'Partial Dentures', $restorations );
		$this->add_item( $menu_id, 'Removables', $restorations );

		$capital = $this->add_item( $menu_id, 'Capital Equipment', $solutions );
		$this->add_item( $menu_id, 'Guided Kits', $capital );
		$this->add_item( $menu_id, 'Intra oral scanners', $capital );
		$this->add_item( $menu_id, 'Photogrammetry Kits', $capital );
		$this->add_item( $menu_id, '3D Printers', $capital );

		$other = $this->add_item( $menu_id, 'Other solutions', $solutions );
		$this->add_item( $menu_id, 'Digital storage services', $other );
		$this->add_item( $menu_id, 'Clear aligners (I-SMILE)', $other );
		$this->add_item( $menu_id, 'CT Scans Analysis', $other );
		$this->add_item( $menu_id, 'Mobile Lab', $other );

		$this->add_item( $menu_id, 'Shop', $solutions );

		$company = $this->add_item( $menu_id, 'Company' );
		$this->add_item( $menu_id, 'About 3DDX', $company );

		$partners = $this->add_item( $menu_id, 'Partners', $company );
		$this->add_item( $menu_id, 'Educational Partners', $partners );
		$this->add_item( $menu_id, 'Industry Partners', $partners );
		$this->add_item( $menu_id, 'Direct Integrations', $partners );

		$promotions = $this->add_item( $menu_id, 'Promotions', $company );
		$this->add_item( $menu_id, 'Lease to own', $promotions );
		$this->add_item( $menu_id, 'Bundle Packages', $promotions );
		$this->add_item( $menu_id, 'Monthly offers', $promotions );

		$learning = $this->add_item( $menu_id, 'Learning Center' );
		$educational = $this->add_item( $menu_id, 'Educational content', $learning );
		$this->add_item( $menu_id, 'Workflow Hub', $educational );
		$this->add_item( $menu_id, 'Educational Partners', $educational );
		$this->add_item( $menu_id, 'Promotions', $educational );
		$this->add_item( $menu_id, 'Industry Partners', $educational );
		$this->add_item( $menu_id, 'Direct Integrations', $educational );

		$this->add_item( $menu_id, 'Business to Business' );
		$this->add_item( $menu_id, 'Contact Us' );
	}
}

new Threeddx_Menu_Defaults();
