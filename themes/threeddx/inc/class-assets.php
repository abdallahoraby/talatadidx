<?php
/**
 * Enqueues the built Tailwind/SCSS + JS bundle produced by `wp-scripts build`.
 *
 * @package threeddx
 */

class Threeddx_Assets {

	public function __construct() {
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue' ) );
		add_action( 'wp_head', array( $this, 'motion_flag' ), 1 );
	}

	/**
	 * Flags <html> as motion-capable before first paint, so elements that will
	 * reveal on scroll start hidden instead of flashing visible first. If the
	 * bundle hasn't confirmed it is running within 4 seconds, the flag is
	 * dropped and everything simply shows.
	 */
	public function motion_flag() {
		?>
		<script>document.documentElement.classList.add('motion-js');setTimeout(function(){if(!window.__threeddxMotion){document.documentElement.classList.remove('motion-js');}},4000);</script>
		<?php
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
