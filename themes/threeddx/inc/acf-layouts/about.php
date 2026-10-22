<?php
/**
 * "About" flexible-content layout group.
 *
 * @package threeddx
 */

return array(
	array(
		'key'        => 'layout_about_showcase',
		'name'       => 'about_showcase',
		'label'      => 'About: Showcase',
		'category'   => 'About',
		'display'    => 'block',
		'sub_fields' => array(
			array(
				'key'           => 'field_about_showcase_word_1',
				'label'         => 'Large Word 1',
				'name'          => 'word_1',
				'type'          => 'text',
				'default_value' => 'About',
				'instructions'  => 'Giant word on the left, above the media.',
				'wrapper'       => array( 'width' => '50' ),
			),
			array(
				'key'           => 'field_about_showcase_word_2',
				'label'         => 'Large Word 2',
				'name'          => 'word_2',
				'type'          => 'text',
				'default_value' => '3DDX',
				'instructions'  => 'Giant word on the right, beside the media.',
				'wrapper'       => array( 'width' => '50' ),
			),
			array(
				'key'           => 'field_about_showcase_video',
				'label'         => 'Media Video (MP4)',
				'name'          => 'video',
				'type'          => 'file',
				'return_format' => 'url',
				'mime_types'    => 'mp4,webm',
				'instructions'  => 'Floating product video between the two words (Figma "Implant Bars + Model"). Plays muted and looped. Use a white background so it blends into the panel.',
				'wrapper'       => array( 'width' => '50' ),
			),
			array(
				'key'           => 'field_about_showcase_poster',
				'label'         => 'Media Poster Image',
				'name'          => 'poster',
				'type'          => 'image',
				'return_format' => 'array',
				'preview_size'  => 'medium',
				'instructions'  => 'Still shown while the video loads, or on its own when no video is set.',
				'wrapper'       => array( 'width' => '50' ),
			),
			array(
				'key'          => 'field_about_showcase_text',
				'label'        => 'Text',
				'name'         => 'text',
				'type'         => 'wysiwyg',
				'toolbar'      => 'basic',
				'media_upload' => 0,
				'tabs'         => 'all',
			),
			array(
				'key'     => 'field_about_showcase_button',
				'label'   => 'Button',
				'name'    => 'button',
				'type'    => 'clone',
				'clone'   => array( 'group_component_button' ),
				'display' => 'group',
				'layout'  => 'block',
			),
			array(
				'key'          => 'field_about_showcase_stats',
				'label'        => 'Stats',
				'name'         => 'stats',
				'type'         => 'repeater',
				'layout'       => 'table',
				'button_label' => 'Add Stat',
				'instructions' => 'The number counts up from 0 when it scrolls into view.',
				'sub_fields'   => array(
					array(
						'key'   => 'field_about_showcase_stat_number',
						'label' => 'Number',
						'name'  => 'number',
						'type'  => 'number',
					),
					array(
						'key'          => 'field_about_showcase_stat_suffix',
						'label'        => 'Suffix',
						'name'         => 'suffix',
						'type'         => 'text',
						'instructions' => 'e.g. "+" or "k+"',
					),
					array(
						'key'          => 'field_about_showcase_stat_label',
						'label'        => 'Label',
						'name'         => 'label',
						'type'         => 'textarea',
						'rows'         => 2,
						'new_lines'    => 'br',
						'instructions' => 'Each new line is its own line.',
					),
				),
			),
			array(
				'key'           => 'field_about_showcase_bottom_image',
				'label'         => 'Bottom Image',
				'name'          => 'bottom_image',
				'type'          => 'image',
				'return_format' => 'array',
				'preview_size'  => 'medium',
				'instructions'  => 'Full-width product line-up under the text, faded in from white at the top.',
			),
		),
	),
);
