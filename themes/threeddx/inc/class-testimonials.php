<?php
/**
 * Testimonials as their own list in WP admin (Testimonials), shared by every
 * testimonial section that is set to "Testimonials list": the Home carousel
 * shows the first few, the Company › Testimonials page shows them all.
 *
 * Each testimonial: the name is the title, then the quote, the role / place
 * line and the photo (featured image). Drag order: "Order" in the box on the
 * right (lower first), then newest first.
 *
 * @package threeddx
 */

add_action(
	'init',
	function () {
		register_post_type(
			'testimonial',
			array(
				'labels'        => array(
					'name'          => __( 'Testimonials', 'threeddx' ),
					'singular_name' => __( 'Testimonial', 'threeddx' ),
					'add_new_item'  => __( 'Add Testimonial', 'threeddx' ),
					'edit_item'     => __( 'Edit Testimonial', 'threeddx' ),
					'featured_image' => __( 'Photo', 'threeddx' ),
					'set_featured_image' => __( 'Set photo', 'threeddx' ),
				),
				'public'        => false,
				'show_ui'       => true,
				'show_in_rest'  => false,
				'menu_icon'     => 'dashicons-format-quote',
				'menu_position' => 25,
				'supports'      => array( 'title', 'thumbnail', 'page-attributes' ),
			)
		);
	}
);

add_filter(
	'enter_title_here',
	fn( $text, $post ) => 'testimonial' === $post->post_type ? __( 'Name, e.g. Dr. Daniel Van Galder, DMD', 'threeddx' ) : $text,
	10,
	2
);

add_action(
	'acf/init',
	function () {
		acf_add_local_field_group(
			array(
				'key'      => 'group_testimonial_post',
				'title'    => 'Testimonial',
				'fields'   => array(
					array(
						'key'   => 'field_testimonial_post_quote',
						'label' => 'Quote',
						'name'  => 'quote',
						'type'  => 'textarea',
						'rows'  => 5,
					),
					array(
						'key'          => 'field_testimonial_post_role',
						'label'        => 'Role / Place',
						'name'         => 'role',
						'type'         => 'text',
						'instructions' => 'The line under the name, e.g. Marietta, Georgia.',
					),
					array(
						'key'           => 'field_testimonial_post_rating',
						'label'         => 'Rating (1-5)',
						'name'          => 'rating',
						'type'          => 'number',
						'min'           => 1,
						'max'           => 5,
						'default_value' => 5,
					),
				),
				'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'testimonial' ) ) ),
				'position' => 'acf_after_title',
			)
		);
	}
);

if ( ! function_exists( 'threeddx_testimonial_rows' ) ) :
	/**
	 * Published testimonials, shaped like the Testimonial: Carousel repeater rows.
	 *
	 * @param int $count How many; 0 or less for all.
	 * @return array
	 */
	function threeddx_testimonial_rows( $count = 0 ) {
		$rows  = array();
		$posts = get_posts(
			array(
				'post_type'   => 'testimonial',
				'post_status' => 'publish',
				'numberposts' => $count > 0 ? (int) $count : -1,
				'orderby'     => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
			)
		);
		foreach ( $posts as $p ) {
			$thumb  = get_post_thumbnail_id( $p );
			$rows[] = array(
				'rating'          => (int) get_field( 'rating', $p->ID ) ?: 5,
				'quote_highlight' => (string) get_field( 'quote', $p->ID ),
				'quote_rest'      => '',
				'author_photo'    => $thumb ? array( 'ID' => $thumb, 'url' => wp_get_attachment_image_url( $thumb, 'medium_large' ), 'alt' => get_the_title( $p ) ) : array(),
				'author_name'     => get_the_title( $p ),
				'author_role'     => (string) get_field( 'role', $p->ID ),
			);
		}
		return $rows;
	}
endif;

// The old site's /company/testimonials/ page now lives as a section of the Company page.
add_action(
	'template_redirect',
	function () {
		if ( is_404() && 'company/testimonials' === trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
			wp_safe_redirect( home_url( '/company/#testimonials' ), 301 );
			exit;
		}
	}
);
