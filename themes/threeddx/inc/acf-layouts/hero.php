<?php
/**
 * "Hero" flexible-content layout group.
 *
 * @package threeddx
 */

return array(
	array(
		'key'          => 'layout_hero_banner',
		'name'         => 'hero_banner',
		'label'        => 'Hero: Banner',
		'category'     => 'Hero',
		'display'      => 'block',
		'sub_fields'   => array(
			array(
				'key'           => 'field_hero_banner_layout_style',
				'label'         => 'Layout',
				'name'          => 'layout_style',
				'type'          => 'select',
				'instructions'  => 'Banner is the original hero. Home is the 2026 home page hero (Figma 7974:42662): full-height background video under the header, the copy and two buttons on a blue-to-white fade at the bottom.',
				'choices'       => array(
					'default' => 'Banner',
					'home'    => 'Home (full-height video)',
				),
				'default_value' => 'default',
			),
			array(
				'key'               => 'field_hero_banner_glossy_header',
				'label'             => 'Dark Glossy Header',
				'name'              => 'glossy_header',
				'type'              => 'true_false',
				'ui'                => 1,
				'default_value'     => 1,
				'instructions'      => 'The header over this hero gets the dark glossy glass instead of floating transparent.',
				'conditional_logic' => array(
					array(
						array(
							'field'    => 'field_hero_banner_layout_style',
							'operator' => '==',
							'value'    => 'home',
						),
					),
				),
			),
			array(
				'key'           => 'field_hero_banner_is_h1',
				'label'         => 'Use as page H1',
				'name'          => 'is_h1',
				'type'          => 'true_false',
				'instructions'  => 'Enable when this hero is the first section on the page — the heading renders as an <h1> for SEO (only one per page). Leave off for heroes reused further down a page, which render as <h2>.',
				'default_value' => 1,
				'ui'            => 1,
			),
			array(
				'key'           => 'field_hero_banner_bg_type',
				'label'         => 'Background Type',
				'name'          => 'background_type',
				'type'          => 'select',
				'choices'       => array(
					'image' => 'Image',
					'video' => 'Video',
				),
				'default_value' => 'image',
			),
			array(
				'key'               => 'field_hero_banner_bg_image',
				'label'             => 'Background Image',
				'name'              => 'background_image',
				'type'              => 'image',
				'return_format'     => 'array',
				'preview_size'      => 'medium',
				'conditional_logic' => array(
					array(
						array(
							'field'    => 'field_hero_banner_bg_type',
							'operator' => '==',
							'value'    => 'image',
						),
					),
				),
			),
			array(
				'key'               => 'field_hero_banner_bg_video',
				'label'             => 'Background Video (MP4)',
				'name'              => 'background_video',
				'type'              => 'file',
				'return_format'     => 'url',
				'mime_types'        => 'mp4',
				'instructions'      => 'Upload a compressed, self-hosted MP4. Keep it short and lightweight — it autoplays muted/looped, so file size directly affects page-load performance.',
				'conditional_logic' => array(
					array(
						array(
							'field'    => 'field_hero_banner_bg_type',
							'operator' => '==',
							'value'    => 'video',
						),
					),
				),
			),
			array(
				'key'               => 'field_hero_banner_bg_video_poster',
				'label'             => 'Video Poster Image',
				'name'              => 'background_video_poster',
				'type'              => 'image',
				'return_format'     => 'array',
				'preview_size'      => 'medium',
				'instructions'      => 'Shown while the video loads, and as the background for search engines / users with data-saver mode.',
				'conditional_logic' => array(
					array(
						array(
							'field'    => 'field_hero_banner_bg_type',
							'operator' => '==',
							'value'    => 'video',
						),
					),
				),
			),
			array(
				'key'           => 'field_hero_banner_heading_1',
				'label'         => 'Heading Line 1',
				'name'          => 'heading_line_1',
				'type'          => 'text',
				'default_value' => 'Smarter diagnostics.',
			),
			array(
				'key'           => 'field_hero_banner_heading_2',
				'label'         => 'Heading Line 2 (accent color)',
				'name'          => 'heading_line_2',
				'type'          => 'text',
				'default_value' => 'Better clinical decisions.',
			),
			array(
				'key'           => 'field_hero_banner_description',
				'label'         => 'Description',
				'name'          => 'description',
				'type'          => 'textarea',
				'rows'          => 2,
				'default_value' => 'Empowering dental professionals with precision-driven digital diagnostics, enabling faster treatment planning,',
			),
			array(
				'key'     => 'field_hero_banner_button',
				'label'   => 'Button',
				'name'    => 'button',
				'type'    => 'clone',
				'clone'   => array( 'group_component_button' ),
				'display' => 'group',
				'layout'  => 'block',
			),
			array(
				'key'               => 'field_hero_banner_secondary_button',
				'label'             => 'Secondary Button',
				'name'              => 'secondary_button',
				'type'              => 'clone',
				'clone'             => array( 'group_component_button' ),
				'display'           => 'group',
				'layout'            => 'block',
				'prefix_name'       => 1,
				'instructions'      => 'Outline button next to the main one. Leave the link empty to hide it.',
				'conditional_logic' => array(
					array(
						array(
							'field'    => 'field_hero_banner_layout_style',
							'operator' => '==',
							'value'    => 'home',
						),
					),
				),
			),
			array(
				'key'     => 'field_hero_banner_corner_rounding',
				'label'   => 'Corner Rounding',
				'name'    => 'corner_rounding',
				'type'    => 'clone',
				'clone'   => array( 'field_component_corner_rounding' ),
				'display' => 'seamless',
			),
		),
	),
);
