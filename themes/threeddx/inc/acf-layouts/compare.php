<?php
/**
 * "Compare" flexible-content layout group: before/after comparisons.
 *
 * @package threeddx
 */

return array(
	array(
		'key'        => 'layout_compare_before_after',
		'name'       => 'compare_before-after',
		'label'      => 'Compare: Before & After Cards',
		'category'   => 'Compare',
		'display'    => 'block',
		'sub_fields' => array(
			array(
				'key'          => 'field_compare_ba_heading',
				'label'        => 'Heading',
				'name'         => 'heading',
				'type'         => 'textarea',
				'rows'         => 2,
				'new_lines'    => '',
				'instructions' => 'One line per row. The second line is drawn in the accent blue (Figma 9923:11044: "Our solutions, / your success.").',
				'wrapper'      => array( 'width' => '50' ),
			),
			array(
				'key'     => 'field_compare_ba_description',
				'label'   => 'Description',
				'name'    => 'description',
				'type'    => 'textarea',
				'rows'    => 3,
				'wrapper' => array( 'width' => '50' ),
			),
			array(
				'key'          => 'field_compare_ba_cases',
				'label'        => 'Cases',
				'name'         => 'cases',
				'type'         => 'repeater',
				'layout'       => 'block',
				'button_label' => 'Add Case',
				'instructions' => 'Two cases sit side by side on desktop. Each shows a draggable before/after slider and a caption.',
				'sub_fields'   => array(
					array(
						'key'           => 'field_compare_ba_case_before',
						'label'         => 'Before Image',
						'name'          => 'before',
						'type'          => 'image',
						'return_format' => 'array',
						'wrapper'       => array( 'width' => '33' ),
					),
					array(
						'key'           => 'field_compare_ba_case_after',
						'label'         => 'After Image',
						'name'          => 'after',
						'type'          => 'image',
						'return_format' => 'array',
						'wrapper'       => array( 'width' => '33' ),
					),
					array(
						'key'     => 'field_compare_ba_case_caption',
						'label'   => 'Caption',
						'name'    => 'caption',
						'type'    => 'text',
						'wrapper' => array( 'width' => '34' ),
					),
				),
			),
		),
	),
);
