<?php
/**
 * "Column" flexible-content layout group — modules that split content into columns.
 *
 * @package threeddx
 */

return array(
	array(
		'key'        => 'layout_column_text_media',
		'name'       => 'column_text-media',
		'label'      => 'Column: Text + Media',
		'category'   => 'Column',
		'display'    => 'block',
		'sub_fields' => array(
			array(
				'key'           => 'field_column_tm_heading_1',
				'label'         => 'Heading Line 1',
				'name'          => 'heading_line_1',
				'type'          => 'text',
				'default_value' => 'Everything you need for a',
			),
			array(
				'key'           => 'field_column_tm_heading_2',
				'label'         => 'Heading Line 2',
				'name'          => 'heading_line_2',
				'type'          => 'text',
				'default_value' => 'seamless workflow',
			),
			array(
				'key'           => 'field_column_tm_description',
				'label'         => 'Description',
				'name'          => 'description',
				'type'          => 'textarea',
				'rows'          => 2,
				'default_value' => 'From digital diagnostics to surgical guides, access solutions that streamline every step of your dental process.',
			),
			array(
				'key'          => 'field_column_tm_buttons',
				'label'        => 'Buttons',
				'name'         => 'buttons',
				'type'         => 'repeater',
				'layout'       => 'table',
				'button_label' => 'Add Button',
				'sub_fields'   => array(
					array(
						'key'     => 'field_column_tm_button_clone',
						'label'   => 'Button',
						'name'    => '',
						'type'    => 'clone',
						'clone'   => array( 'group_component_button' ),
						'display' => 'seamless',
						'layout'  => 'table',
					),
				),
				'default_value' => array(
					array(
						'link'  => array(
							'title'  => 'Shop Now',
							'url'    => '#',
							'target' => '',
						),
						'style' => 'secondary',
						'icon'  => 'none',
					),
					array(
						'link'  => array(
							'title'  => 'Contact us',
							'url'    => '#',
							'target' => '',
						),
						'style' => 'outline',
						'icon'  => 'none',
					),
				),
			),
			array(
				'key'           => 'field_column_tm_media_type',
				'label'         => 'Media Type',
				'name'          => 'media_type',
				'type'          => 'select',
				'choices'       => array(
					'image' => 'Image',
					'video' => 'Video',
				),
				'default_value' => 'image',
			),
			array(
				'key'               => 'field_column_tm_image',
				'label'             => 'Image',
				'name'              => 'image',
				'type'              => 'image',
				'return_format'     => 'array',
				'preview_size'      => 'medium',
				'conditional_logic' => array(
					array(
						array(
							'field'    => 'field_column_tm_media_type',
							'operator' => '==',
							'value'    => 'image',
						),
					),
				),
			),
			array(
				'key'               => 'field_column_tm_video',
				'label'             => 'Video (MP4)',
				'name'              => 'video',
				'type'              => 'file',
				'return_format'     => 'url',
				'mime_types'        => 'mp4',
				'instructions'      => 'Self-hosted MP4, autoplays muted/looped. Keep it short and compressed.',
				'conditional_logic' => array(
					array(
						array(
							'field'    => 'field_column_tm_media_type',
							'operator' => '==',
							'value'    => 'video',
						),
					),
				),
			),
			array(
				'key'               => 'field_column_tm_video_poster',
				'label'             => 'Video Poster Image',
				'name'              => 'video_poster',
				'type'              => 'image',
				'return_format'     => 'array',
				'preview_size'      => 'medium',
				'conditional_logic' => array(
					array(
						array(
							'field'    => 'field_column_tm_media_type',
							'operator' => '==',
							'value'    => 'video',
						),
					),
				),
			),
			array(
				'key'           => 'field_column_tm_corner_rounding',
				'label'         => 'Corner Rounding',
				'name'          => 'corner_rounding',
				'type'          => 'clone',
				'clone'         => array( 'field_component_corner_rounding' ),
				'display'       => 'seamless',
				'default_value' => 'all',
			),
		),
	),
	array(
		'key'        => 'layout_column_section-intro',
		'name'       => 'column_section-intro',
		'label'      => 'Column: Section Intro',
		'category'   => 'Column',
		'display'    => 'block',
		'sub_fields' => array(
			array(
				'key'           => 'field_section_intro_heading',
				'label'         => 'Heading',
				'name'          => 'heading',
				'type'          => 'textarea',
				'rows'          => 2,
				'new_lines'     => '',
				'instructions'  => 'Wrap the cyan words in <span class="text-primary-500">…</span>.',
				'default_value' => 'Restorative Excellence, <span class="text-primary-500">Connected Workflow</span>',
			),
			array(
				'key'          => 'field_section_intro_description',
				'label'        => 'Description',
				'name'         => 'description',
				'type'         => 'textarea',
				'rows'         => 4,
				'new_lines'    => '',
			),
			array(
				'key'           => 'field_section_intro_background',
				'label'         => 'Background',
				'name'          => 'background',
				'type'          => 'button_group',
				'choices'       => array(
					'light' => 'Light grey (#F9FAFB)',
					'white' => 'White',
				),
				'default_value' => 'light',
				'instructions'  => 'Keep neighbouring sections on the same background so they read as one panel.',
			),
		),
	),
);
