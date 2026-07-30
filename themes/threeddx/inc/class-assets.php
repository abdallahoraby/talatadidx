<?php
/**
 * Enqueues the built Tailwind/SCSS + JS bundle produced by `wp-scripts build`.
 *
 * @package threeddx
 */

class Threeddx_Assets {

	public function __construct() {
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue' ) );
	}

	public function enqueue() {
		$asset_file = get_template_directory() . '/build/index.asset.php';

		if ( ! file_exists( $asset_file ) ) {
			return;
		}

		$asset = require $asset_file;

		wp_enqueue_style(
			'threeddx-style',
			get_template_directory_uri() . '/build/index.css',
			array(),
			$asset['version']
		);

		wp_enqueue_script(
			'threeddx-script',
			get_template_directory_uri() . '/build/index.js',
			$asset['dependencies'],
			$asset['version'],
			true
		);
	}
}

new Threeddx_Assets();
