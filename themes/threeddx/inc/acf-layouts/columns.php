<?php
/**
 * "Columns" flexible-content layout group.
 *
 * @package threeddx
 */

return array(
	array(
		'key'        => 'layout_columns_numbered_video',
		'name'       => 'columns_numbered-video',
		'label'      => 'Columns: Numbered Cards + Video',
		'category'   => 'Columns',
		'display'    => 'block',
		'sub_fields' => array_merge(
			array(
				array(
					'key'     => 'field_columns_nv_badge',
					'label'   => 'Badge',
					'name'    => 'badge',
					'type'    => 'text',
					'wrapper' => array( 'width' => '33' ),
				),
				array(
					'key'          => 'field_columns_nv_heading',
					'label'        => 'Heading',
					'name'         => 'heading',
					'type'         => 'text',
					'instructions' => 'Wrap the accent part in [ ] to draw it in blue, e.g. "Expert Support [When You Need It.]".',
					'wrapper'      => array( 'width' => '67' ),
				),
				array(
					'key'   => 'field_columns_nv_description',
					'label' => 'Description',
					'name'  => 'description',
					'type'  => 'textarea',
					'rows'  => 2,
				),
				array(
					'key'          => 'field_columns_nv_columns',
					'label'        => 'Columns',
					'name'         => 'columns',
					'type'         => 'repeater',
					'layout'       => 'table',
					'button_label' => 'Add Column',
					'instructions' => 'Numbered 1, 2, 3 ... in order. Four sit in one row on desktop.',
					'sub_fields'   => array(
						array(
							'key'   => 'field_columns_nv_col_title',
							'label' => 'Title',
							'name'  => 'title',
							'type'  => 'text',
						),
						array(
							'key'   => 'field_columns_nv_col_text',
							'label' => 'Text',
							'name'  => 'text',
							'type'  => 'textarea',
							'rows'  => 3,
						),
					),
				),
				array(
					'key'          => 'field_columns_nv_video',
					'label'        => 'Video Link',
					'name'         => 'video',
					'type'         => 'url',
					'instructions' => 'YouTube, Vimeo or a video file. Plays in place over the poster.',
					'wrapper'      => array( 'width' => '50' ),
				),
				array(
					'key'           => 'field_columns_nv_poster',
					'label'         => 'Video Poster',
					'name'          => 'poster',
					'type'          => 'image',
					'return_format' => 'array',
					'wrapper'       => array( 'width' => '50' ),
				),
				array(
					'key'   => 'field_columns_nv_button',
					'label' => 'Button',
					'name'  => 'button',
					'type'  => 'link',
				),
			),
			threeddx_band_fields( 'columns_nv' )
		),
	),
);
