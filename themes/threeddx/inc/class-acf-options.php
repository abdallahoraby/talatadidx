<?php
/**
 * Registers the Theme Settings options page (Header / Footer / General tabs).
 * Requires ACF Pro.
 *
 * @package threeddx
 */

class Threeddx_ACF_Options {

	public function __construct() {
		add_action( 'acf/init', array( $this, 'register_options_pages' ) );
	}

	public function register_options_pages() {
		if ( ! function_exists( 'acf_add_options_page' ) ) {
			return;
		}

		acf_add_options_page(
			array(
				'page_title' => 'Theme Settings',
				'menu_title' => 'Theme Settings',
				'menu_slug'  => 'threeddx-settings',
				'capability' => 'edit_theme_options',
				'icon_url'   => 'dashicons-admin-customizer',
				'redirect'   => false,
			)
		);

		acf_add_options_sub_page(
			array(
				'page_title'  => 'Header Settings',
				'menu_title'  => 'Header',
				'menu_slug'   => 'threeddx-settings-header',
				'parent_slug' => 'threeddx-settings',
			)
		);

		acf_add_options_sub_page(
			array(
				'page_title'  => 'Footer Settings',
				'menu_title'  => 'Footer',
				'menu_slug'   => 'threeddx-settings-footer',
				'parent_slug' => 'threeddx-settings',
			)
		);

		acf_add_options_sub_page(
			array(
				'page_title'  => 'General Settings',
				'menu_title'  => 'General',
				'menu_slug'   => 'threeddx-settings-general',
				'parent_slug' => 'threeddx-settings',
			)
		);
	}
}

new Threeddx_ACF_Options();
