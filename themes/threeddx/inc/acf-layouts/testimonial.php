<?php
/**
 * "Testimonial" flexible-content layout group.
 *
 * @package threeddx
 */

return array(
	array(
		'key'        => 'layout_testimonial_carousel',
		'name'       => 'testimonial_carousel',
		'label'      => 'Testimonial: Carousel',
		'category'   => 'Testimonial',
		'display'    => 'block',
		'sub_fields' => array(
			array(
				'key'           => 'field_testimonial_badge',
				'label'         => 'Badge',
				'name'          => 'badge',
				'type'          => 'text',
				'default_value' => 'Testimonial',
			),
			array(
				'key'          => 'field_testimonial_items',
				'label'        => 'Testimonials',
				'name'         => 'testimonials',
				'type'         => 'repeater',
				'layout'       => 'block',
				'button_label' => 'Add Testimonial',
				'min'          => 1,
				'sub_fields'   => array(
					array(
						'key'           => 'field_testimonial_rating',
						'label'         => 'Rating (1-5)',
						'name'          => 'rating',
						'type'          => 'number',
						'min'           => 1,
						'max'           => 5,
						'default_value' => 5,
					),
					array(
						'key'   => 'field_testimonial_quote_highlight',
						'label' => 'Quote (highlighted part)',
						'name'  => 'quote_highlight',
						'type'  => 'textarea',
						'rows'  => 2,
					),
					array(
						'key'   => 'field_testimonial_quote_rest',
						'label' => 'Quote (muted continuation)',
						'name'  => 'quote_rest',
						'type'  => 'textarea',
						'rows'  => 2,
					),
					array(
						'key'           => 'field_testimonial_author_photo',
						'label'         => 'Author Photo',
						'name'          => 'author_photo',
						'type'          => 'image',
						'return_format' => 'array',
						'preview_size'  => 'thumbnail',
					),
					array(
						'key'   => 'field_testimonial_author_name',
						'label' => 'Author Name',
						'name'  => 'author_name',
						'type'  => 'text',
					),
					array(
						'key'   => 'field_testimonial_author_role',
						'label' => 'Author Role',
						'name'  => 'author_role',
						'type'  => 'text',
					),
				),
				'default_value' => array(
					array(
						'rating'          => 5,
						'quote_highlight' => 'We deliver personalized dental treatments modern technology and gentle care',
						'quote_rest'      => 'ensuring healthy confident smiles for every patient.',
						'author_name'     => 'Savannah Nguyen',
						'author_role'     => 'Medical Assistant',
					),
				),
			),
			array(
				'key'          => 'field_testimonial_gallery',
				'label'        => 'Gallery Images',
				'name'         => 'gallery_images',
				'type'         => 'repeater',
				'layout'       => 'table',
				'button_label' => 'Add Image',
				'instructions' => 'First 2 images render in row 1 (right-aligned / left-aligned, natural size); the rest render in row 2. Images are not cropped -- each keeps its own width/height.',
				'sub_fields'   => array(
					array(
						'key'           => 'field_testimonial_gallery_image',
						'label'         => 'Image',
						'name'          => 'image',
						'type'          => 'image',
						'return_format' => 'array',
						'preview_size'  => 'medium',
					),
				),
			),
			array(
				'key'     => 'field_testimonial_corner_rounding',
				'label'   => 'Corner Rounding',
				'name'    => 'corner_rounding',
				'type'    => 'clone',
				'clone'   => array( 'field_component_corner_rounding' ),
				'display' => 'seamless',
			),
		),
	),
);
