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
				'key'           => 'field_testimonial_layout_style',
				'label'         => 'Layout',
				'name'          => 'layout_style',
				'type'          => 'select',
				'instructions'  => 'Spotlight is the 2026 home page layout (Figma 7974:42870): heading and intro on a dark band, one card in focus with its photo over the top edge and the neighbours blurred either side. It uses the Badge as the small label above the heading, and the highlighted quote as the quote.',
				'choices'       => array(
					'default'   => 'Carousel with gallery',
					'spotlight' => 'Spotlight',
				),
				'default_value' => 'default',
			),
			array(
				'key'               => 'field_testimonial_heading',
				'label'             => 'Heading',
				'name'              => 'heading',
				'type'              => 'textarea',
				'rows'              => 2,
				'new_lines'         => 'br',
				'conditional_logic' => array(
					array(
						array(
							'field'    => 'field_testimonial_layout_style',
							'operator' => '==',
							'value'    => 'spotlight',
						),
					),
				),
			),
			array(
				'key'               => 'field_testimonial_description',
				'label'             => 'Description',
				'name'              => 'description',
				'type'              => 'textarea',
				'rows'              => 3,
				'conditional_logic' => array(
					array(
						array(
							'field'    => 'field_testimonial_layout_style',
							'operator' => '==',
							'value'    => 'spotlight',
						),
					),
				),
			),
			array(
				'key'               => 'field_testimonial_button',
				'label'             => 'Button',
				'name'              => 'button',
				'type'              => 'clone',
				'clone'             => array( 'group_component_button' ),
				'display'           => 'group',
				'layout'            => 'block',
				'conditional_logic' => array(
					array(
						array(
							'field'    => 'field_testimonial_layout_style',
							'operator' => '==',
							'value'    => 'spotlight',
						),
					),
				),
			),
			array(
				'key'           => 'field_testimonial_badge',
				'label'         => 'Badge',
				'name'          => 'badge',
				'type'          => 'text',
				'default_value' => 'Testimonial',
			),
			array(
				'key'           => 'field_testimonial_source',
				'label'         => 'Testimonials From',
				'name'          => 'source',
				'type'          => 'select',
				'choices'       => array(
					'manual' => 'The list below',
					'posts'  => 'Testimonials list (Testimonials in WP admin)',
				),
				'default_value' => 'manual',
			),
			array(
				'key'               => 'field_testimonial_count',
				'label'             => 'How Many',
				'name'              => 'count',
				'type'              => 'number',
				'min'               => 0,
				'default_value'     => 4,
				'instructions'      => 'The first ones in the list (0 = all).',
				'conditional_logic' => array( array( array( 'field' => 'field_testimonial_source', 'operator' => '==', 'value' => 'posts' ) ) ),
			),
			array(
				'key'          => 'field_testimonial_items',
				'conditional_logic' => array( array( array( 'field' => 'field_testimonial_source', 'operator' => '!=', 'value' => 'posts' ) ) ),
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
	array(
		'key'        => 'layout_testimonial_grid',
		'name'       => 'testimonial_grid',
		'label'      => 'Testimonial: Grid (all testimonials)',
		'category'   => 'Testimonial',
		'display'    => 'block',
		'sub_fields' => array_merge(
			array(
				array(
					'key'   => 'field_testimonial_grid_badge',
					'label' => 'Small Label',
					'name'  => 'badge',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_testimonial_grid_heading',
					'label' => 'Heading',
					'name'  => 'heading',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_testimonial_grid_intro',
					'label' => 'Intro',
					'name'  => 'intro',
					'type'  => 'textarea',
					'rows'  => 3,
				),
				array(
					'key'           => 'field_testimonial_grid_style',
					'label'         => 'Layout',
					'name'          => 'style',
					'type'          => 'select',
					'choices'       => array(
						'grid'   => 'Grid (3 columns)',
						'scroll' => 'Scrolling row (arrows, swipe; anchor #testimonials)',
					),
					'default_value' => 'grid',
				),
				array(
					'key'           => 'field_testimonial_grid_count',
					'label'         => 'How Many',
					'name'          => 'count',
					'type'          => 'number',
					'min'           => 0,
					'default_value' => 0,
					'instructions'  => 'From the Testimonials list in WP admin, in its order (0 = all).',
				),
			),
			threeddx_band_fields( 'testimonial_grid' )
		),
	),
);
