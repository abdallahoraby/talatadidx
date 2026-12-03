<?php
/**
 * "Logos" flexible-content layout group.
 *
 * @package threeddx
 */

return array(
	array(
		'key'        => 'layout_logos_grid',
		'name'       => 'logos_grid',
		'label'      => 'Logos: Partner Grid',
		'category'   => 'Logos',
		'display'    => 'block',
		'sub_fields' => array(
			array(
				'key'           => 'field_logos_grid_heading',
				'label'         => 'Heading',
				'name'          => 'heading',
				'type'          => 'text',
				'default_value' => 'Industry Partners',
			),
			array(
				'key'           => 'field_logos_grid_style',
				'label'         => 'Arrangement',
				'name'          => 'style',
				'type'          => 'select',
				'instructions'  => 'Rows: logos 80px tall in centred rows (sizes below). Grid: six equal columns (three on phones).',
				'choices'       => array(
					'rows' => 'Rows',
					'grid' => 'Grid',
				),
				'default_value' => 'grid',
				'wrapper'       => array( 'width' => '50' ),
			),
			array(
				'key'               => 'field_logos_grid_row_sizes',
				'label'             => 'Logos per Row',
				'name'              => 'row_sizes',
				'type'              => 'text',
				'default_value'     => '5,4',
				'instructions'      => 'Comma-separated, e.g. "5,4" puts 5 logos in row one and 4 in row two. Any left over go in rows of the last size.',
				'wrapper'           => array( 'width' => '50' ),
				'conditional_logic' => array(
					array(
						array(
							'field'    => 'field_logos_grid_style',
							'operator' => '==',
							'value'    => 'rows',
						),
					),
				),
			),
			array(
				'key'           => 'field_logos_grid_bg_image',
				'label'         => 'Background Graphic',
				'name'          => 'background_image',
				'type'          => 'image',
				'return_format' => 'array',
				'preview_size'  => 'medium',
				'instructions'  => 'Optional faint map or globe behind the logos.',
				'wrapper'       => array( 'width' => '50' ),
			),
			array(
				'key'           => 'field_logos_grid_bg_position',
				'label'         => 'Background Placement',
				'name'          => 'background_position',
				'type'          => 'select',
				'choices'       => array(
					'top'    => 'Top (globe under the heading)',
					'bottom' => 'Bottom (map rising from the bottom edge)',
				),
				'default_value' => 'top',
				'wrapper'       => array( 'width' => '50' ),
			),
			array(
				'key'          => 'field_logos_grid_logos',
				'label'        => 'Logos',
				'name'         => 'logos',
				'type'         => 'repeater',
				'layout'       => 'table',
				'button_label' => 'Add Logo',
				'sub_fields'   => array(
					array(
						'key'           => 'field_logos_grid_logo_image',
						'label'         => 'Logo',
						'name'          => 'logo',
						'type'          => 'image',
						'return_format' => 'array',
						'preview_size'  => 'thumbnail',
					),
					array(
						'key'   => 'field_logos_grid_logo_name',
						'label' => 'Name',
						'name'  => 'name',
						'type'  => 'text',
					),
					array(
						'key'   => 'field_logos_grid_logo_url',
						'label' => 'URL (optional)',
						'name'  => 'url',
						'type'  => 'url',
					),
				),
			),
		),
	),
);
