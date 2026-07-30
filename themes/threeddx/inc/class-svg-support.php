<?php
/**
 * Enables SVG uploads (disabled by WordPress core by default) with
 * server-side sanitization -- raw SVGs can carry <script>/event-handler
 * XSS payloads, so every upload is stripped of dangerous content before
 * being saved, and only Administrators can upload them at all.
 *
 * @package threeddx
 */

class Threeddx_SVG_Support {

	public function __construct() {
		add_filter( 'upload_mimes', array( $this, 'allow_svg_mime' ) );
		add_filter( 'wp_check_filetype_and_ext', array( $this, 'fix_svg_filetype' ), 10, 4 );
		add_filter( 'wp_handle_upload_prefilter', array( $this, 'sanitize_svg_upload' ) );
		add_action( 'admin_head', array( $this, 'media_grid_preview_css' ) );
	}

	public function allow_svg_mime( $mimes ) {
		if ( ! current_user_can( 'manage_options' ) ) {
			return $mimes;
		}

		$mimes['svg'] = 'image/svg+xml';

		return $mimes;
	}

	/**
	 * WordPress' real_mime check often misidentifies SVGs (they're plain
	 * XML text), which silently blocks the upload even once the mime is
	 * allowed above. Trust the extension for this one, narrowly-scoped case.
	 */
	public function fix_svg_filetype( $data, $file, $filename, $mimes ) {
		if ( $data['ext'] && $data['type'] ) {
			return $data;
		}

		$filetype = wp_check_filetype( $filename, $mimes );

		if ( 'svg' === $filetype['ext'] ) {
			$data['ext']  = 'svg';
			$data['type'] = 'image/svg+xml';
		}

		return $data;
	}

	public function sanitize_svg_upload( $file ) {
		if ( 'image/svg+xml' !== $file['type'] ) {
			return $file;
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			$file['error'] = __( 'Only Administrators can upload SVG files.', 'threeddx' );
			return $file;
		}

		$svg_content = file_get_contents( $file['tmp_name'] );

		if ( false === $svg_content || '' === trim( $svg_content ) ) {
			$file['error'] = __( 'Could not read the SVG file.', 'threeddx' );
			return $file;
		}

		$sanitized = self::sanitize_svg( $svg_content );

		if ( false === $sanitized ) {
			$file['error'] = __( 'This SVG file could not be safely processed and was not uploaded.', 'threeddx' );
			return $file;
		}

		file_put_contents( $file['tmp_name'], $sanitized );

		return $file;
	}

	/**
	 * Strips dangerous content from SVG markup. Returns false if the file
	 * isn't parseable as a valid SVG.
	 *
	 * @param string $svg_content Raw SVG file contents.
	 * @return string|false Sanitized SVG markup, or false on failure.
	 */
	public static function sanitize_svg( $svg_content ) {
		// Hard-reject external entity declarations (XXE hardening) before parsing.
		if ( false !== stripos( $svg_content, '<!entity' ) ) {
			return false;
		}

		$previous_setting = libxml_use_internal_errors( true );
		$dom              = new DOMDocument();
		$loaded           = $dom->loadXML( $svg_content, LIBXML_NONET );
		libxml_clear_errors();
		libxml_use_internal_errors( $previous_setting );

		if ( ! $loaded || ! $dom->documentElement || 'svg' !== strtolower( $dom->documentElement->localName ) ) {
			return false;
		}

		$xpath = new DOMXPath( $dom );

		foreach ( array( 'script', 'foreignObject', 'iframe', 'embed', 'object' ) as $tag ) {
			foreach ( $xpath->query( "//*[local-name()='{$tag}']" ) as $node ) {
				$node->parentNode->removeChild( $node );
			}
		}

		foreach ( $xpath->query( '//*' ) as $element ) {
			if ( ! $element instanceof DOMElement || ! $element->attributes ) {
				continue;
			}

			$attributes_to_remove = array();

			foreach ( iterator_to_array( $element->attributes ) as $attribute ) {
				$name  = strtolower( $attribute->nodeName );
				$value = trim( $attribute->nodeValue );

				if ( 0 === strpos( $name, 'on' ) ) {
					$attributes_to_remove[] = $attribute->nodeName;
					continue;
				}

				if ( in_array( $name, array( 'href', 'xlink:href', 'src' ), true )
					&& preg_match( '/^\s*(javascript|data)\s*:/i', $value ) ) {
					$attributes_to_remove[] = $attribute->nodeName;
				}
			}

			foreach ( $attributes_to_remove as $attr_name ) {
				$element->removeAttribute( $attr_name );
			}
		}

		return $dom->saveXML();
	}

	/**
	 * WordPress can't determine real pixel dimensions for SVGs, which
	 * otherwise leaves media-grid thumbnails blank/oddly sized.
	 */
	public function media_grid_preview_css() {
		echo '<style>.attachment-266x266 img[src$=".svg"], .media-icon img[src$=".svg"] { width: 100% !important; height: auto !important; }</style>';
	}
}

new Threeddx_SVG_Support();
