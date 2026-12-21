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

		$thumbnail_styles = '/assets/video-thumbnail.css';
		wp_enqueue_style(
			'threeddx-video-thumbnail',
			get_template_directory_uri() . $thumbnail_styles,
			array( 'threeddx-style' ),
			(string) filemtime( get_template_directory() . $thumbnail_styles )
		);

		if ( is_page( array( 'implant-supported-restorations', 'magnetix-guided-surgery', 'temporary-restorations-immediate-transitional', 'final-restorations', 'photogrammetry' ) ) ) {
			wp_add_inline_style(
				'threeddx-style',
				'.site-main [data-video-play].absolute > span { width: clamp(64px, 8vw, 96px); height: auto; aspect-ratio: 1; border-radius: 50%; background: white; }
				.site-main [data-video-play].absolute > span > svg { width: 36%; height: 36%; }'
			);
		}

		$layout_styles = '/assets/page-layout.css';
		wp_enqueue_style(
			'threeddx-page-layout',
			get_template_directory_uri() . $layout_styles,
			array( 'threeddx-style' ),
			(string) filemtime( get_template_directory() . $layout_styles )
		);

		$compare_styles = '/assets/compare-slider.css';
		wp_enqueue_style(
			'threeddx-compare-slider',
			get_template_directory_uri() . $compare_styles,
			array( 'threeddx-style' ),
			(string) filemtime( get_template_directory() . $compare_styles )
		);

		if ( is_page( 'aox-kit' ) ) {
			wp_add_inline_style(
				'threeddx-style',
				'.site-main :is(h1, h2, h3) :is(.text-primary-400, .text-primary-500), .site-main [data-explorer-tab][aria-selected=true] { font-weight: 700; }'
			);
		}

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
