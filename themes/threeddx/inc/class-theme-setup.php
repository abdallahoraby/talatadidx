<?php
/**
 * Theme supports and navigation menus.
 *
 * @package threeddx
 */

class Threeddx_Theme_Setup {

	public function __construct() {
		add_action( 'after_setup_theme', array( $this, 'setup' ) );
	}

	public function setup() {
		load_theme_textdomain( 'threeddx', get_template_directory() . '/languages' );

		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support(
			'html5',
			array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
		);

		register_nav_menus(
			array(
				'primary' => esc_html__( 'Primary', 'threeddx' ),
			)
		);
	}
}

new Threeddx_Theme_Setup();
