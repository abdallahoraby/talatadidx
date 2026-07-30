<?php
/**
 * "Workflow" flexible-content layout group.
 *
 * @package threeddx
 */

return array(
	array(
		'key'        => 'layout_workflow_hub',
		'name'       => 'workflow_hub',
		'label'      => 'Workflow: Hub',
		'category'   => 'Workflow',
		'display'    => 'block',
		'sub_fields' => array(
			array(
				'key'           => 'field_workflow_badge',
				'label'         => 'Badge',
				'name'          => 'badge',
				'type'          => 'text',
				'default_value' => 'Workflow Hub',
			),
			array(
				'key'           => 'field_workflow_heading_1',
				'label'         => 'Heading Line 1',
				'name'          => 'heading_line_1',
				'type'          => 'text',
				'default_value' => 'Master the 3DDX digital workflow',
			),
			array(
				'key'           => 'field_workflow_heading_2',
				'label'         => 'Heading Line 2',
				'name'          => 'heading_line_2',
				'type'          => 'text',
				'default_value' => 'for precise All-on-X cases',
			),
			array(
				'key'           => 'field_workflow_description',
				'label'         => 'Description',
				'name'          => 'description',
				'type'          => 'textarea',
				'rows'          => 2,
				'default_value' => 'Discover how digital workflows improve precision, efficiency, and patient satisfaction in modern implant dentistry.',
			),
			array(
				'key'           => 'field_workflow_main_image',
				'label'         => 'Main Image',
				'name'          => 'main_image',
				'type'          => 'image',
				'return_format' => 'array',
				'preview_size'  => 'medium',
			),
			array(
				'key'           => 'field_workflow_video_type',
				'label'         => 'Floating Card: Video Type',
				'name'          => 'video_type',
				'type'          => 'select',
				'choices'       => array(
					'file'   => 'Self-hosted (MP4)',
					'oembed' => 'YouTube / Vimeo URL',
				),
				'default_value' => 'file',
			),
			array(
				'key'               => 'field_workflow_video_file',
				'label'             => 'Video File (MP4)',
				'name'              => 'video_file',
				'type'              => 'file',
				'return_format'     => 'url',
				'mime_types'        => 'mp4',
				'conditional_logic' => array(
					array(
						array(
							'field'    => 'field_workflow_video_type',
							'operator' => '==',
							'value'    => 'file',
						),
					),
				),
			),
			array(
				'key'               => 'field_workflow_video_oembed',
				'label'             => 'Video URL',
				'name'              => 'video_oembed',
				'type'              => 'oembed',
				'conditional_logic' => array(
					array(
						array(
							'field'    => 'field_workflow_video_type',
							'operator' => '==',
							'value'    => 'oembed',
						),
					),
				),
			),
			array(
				'key'           => 'field_workflow_video_poster',
				'label'         => 'Video Thumbnail',
				'name'          => 'video_poster',
				'type'          => 'image',
				'return_format' => 'array',
				'preview_size'  => 'medium',
				'instructions'  => 'Shown with a play button before the video is clicked to play.',
			),
			array(
				'key'           => 'field_workflow_card_icon',
				'label'         => 'Floating Card: Icon',
				'name'          => 'card_icon',
				'type'          => 'image',
				'return_format' => 'array',
				'preview_size'  => 'thumbnail',
			),
			array(
				'key'           => 'field_workflow_card_title',
				'label'         => 'Floating Card: Title',
				'name'          => 'card_title',
				'type'          => 'text',
				'default_value' => 'How to get started?',
			),
			array(
				'key'           => 'field_workflow_card_description',
				'label'         => 'Floating Card: Description',
				'name'          => 'card_description',
				'type'          => 'textarea',
				'rows'          => 2,
				'default_value' => 'Jump right in — get an overview of the basics and get started on building straight away.',
			),
			array(
				'key'     => 'field_workflow_card_button',
				'label'   => 'Floating Card: Button',
				'name'    => 'card_button',
				'type'    => 'clone',
				'clone'   => array( 'group_component_button' ),
				'display' => 'group',
				'layout'  => 'block',
			),
			array(
				'key'          => 'field_workflow_steps',
				'label'        => 'Steps',
				'name'         => 'steps',
				'type'         => 'repeater',
				'layout'       => 'block',
				'button_label' => 'Add Step',
				'min'          => 1,
				'sub_fields'   => array(
					array(
						'key'   => 'field_workflow_step_title',
						'label' => 'Title',
						'name'  => 'title',
						'type'  => 'text',
					),
					array(
						'key'  => 'field_workflow_step_description',
						'label' => 'Description',
						'name'  => 'description',
						'type'  => 'textarea',
						'rows'  => 2,
					),
					array(
						'key'           => 'field_workflow_step_highlighted',
						'label'         => 'Highlighted (colored border)',
						'name'          => 'highlighted',
						'type'          => 'true_false',
						'ui'            => 1,
						'default_value' => 0,
					),
				),
				'default_value' => array(
					array(
						'title'       => 'Scan & Plan',
						'description' => 'Capture accurate CBCT and intraoral scans to prepare your implant case',
						'highlighted' => 1,
					),
					array(
						'title'       => 'Surgical Guides',
						'description' => 'Custom 3D-printed guides for precise, safe surgery',
						'highlighted' => 0,
					),
					array(
						'title'       => 'Prosthetics Delivery',
						'description' => 'Efficient delivery of prosthetics for predictable outcomes',
						'highlighted' => 0,
					),
				),
			),
			array(
				'key'     => 'field_workflow_corner_rounding',
				'label'   => 'Corner Rounding',
				'name'    => 'corner_rounding',
				'type'    => 'clone',
				'clone'   => array( 'field_component_corner_rounding' ),
				'display' => 'seamless',
			),
		),
	),
);
