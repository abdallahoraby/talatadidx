<?php
/**
 * "FAQ" flexible-content layout group.
 *
 * @package threeddx
 */

return array(
	array(
		'key'        => 'layout_faq_accordion',
		'name'       => 'faq_accordion',
		'label'      => 'FAQ: Accordion',
		'category'   => 'FAQ',
		'display'    => 'block',
		'sub_fields' => array(
			array(
				'key'           => 'field_faq_layout_style',
				'label'         => 'Layout',
				'name'          => 'layout_style',
				'type'          => 'select',
				'instructions'  => 'Split is the 2026 home page layout (Figma 7974:43041): eyebrow, heading, description and button on the left, the questions on the right. Quick links and the support avatar are not shown in it.',
				'choices'       => array(
					'default' => 'Stacked',
					'split'   => 'Split',
				),
				'default_value' => 'default',
			),
			array(
				'key'               => 'field_faq_description',
				'label'             => 'Description',
				'name'              => 'description',
				'type'              => 'textarea',
				'rows'              => 2,
				'conditional_logic' => array(
					array(
						array(
							'field'    => 'field_faq_layout_style',
							'operator' => '==',
							'value'    => 'split',
						),
					),
				),
			),
			array(
				'key'               => 'field_faq_button',
				'label'             => 'Button',
				'name'              => 'button',
				'type'              => 'clone',
				'clone'             => array( 'group_component_button' ),
				'display'           => 'group',
				'layout'            => 'block',
				'conditional_logic' => array(
					array(
						array(
							'field'    => 'field_faq_layout_style',
							'operator' => '==',
							'value'    => 'split',
						),
					),
				),
			),
			array(
				'key'           => 'field_faq_eyebrow',
				'label'         => 'Eyebrow',
				'name'          => 'eyebrow',
				'type'          => 'text',
				'default_value' => 'Frequently Asked Questions',
			),
			array(
				'key'           => 'field_faq_heading',
				'label'         => 'Heading',
				'name'          => 'heading',
				'type'          => 'text',
				'default_value' => 'Frequently Asked Questions',
			),
			array(
				'key'          => 'field_faq_items',
				'label'        => 'Questions',
				'name'         => 'faqs',
				'type'         => 'repeater',
				'layout'       => 'block',
				'button_label' => 'Add Question',
				'min'          => 1,
				'sub_fields'   => array(
					array(
						'key'   => 'field_faq_question',
						'label' => 'Question',
						'name'  => 'question',
						'type'  => 'text',
					),
					array(
						'key'  => 'field_faq_answer',
						'label' => 'Answer',
						'name'  => 'answer',
						'type'  => 'textarea',
						'rows'  => 3,
					),
					array(
						'key'           => 'field_faq_open_default',
						'label'         => 'Open by default',
						'name'          => 'open_by_default',
						'type'          => 'true_false',
						'ui'            => 1,
						'instructions'  => 'Only one question should have this on — the accordion opens one at a time.',
						'default_value' => 0,
					),
				),
				'default_value' => array(
					array(
						'question'        => 'Is it possible to get my case sooner than the normal turnaround time?',
						'answer'          => "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.",
						'open_by_default' => 1,
					),
					array(
						'question'        => 'What kind of impressions are acceptable to send?',
						'answer'          => '',
						'open_by_default' => 0,
					),
					array(
						'question'        => 'How do I print a shipping label?',
						'answer'          => '',
						'open_by_default' => 0,
					),
				),
			),
			array(
				'key'          => 'field_faq_quick_links',
				'label'        => 'Quick Links',
				'name'         => 'quick_links',
				'type'         => 'repeater',
				'layout'       => 'table',
				'button_label' => 'Add Link',
				'instructions' => 'Small text-link row at the bottom of this section only ("Our Mission • Awards • ..."). Unrelated to the site\'s global footer (Theme Settings > Footer).',
				'sub_fields'   => array(
					array(
						'key'   => 'field_faq_quick_link_label',
						'label' => 'Label',
						'name'  => 'label',
						'type'  => 'text',
					),
					array(
						'key'   => 'field_faq_quick_link_url',
						'label' => 'URL',
						'name'  => 'url',
						'type'  => 'url',
					),
				),
				'default_value' => array(
					array( 'label' => 'Our Mission', 'url' => '#' ),
					array( 'label' => 'Awards', 'url' => '#' ),
					array( 'label' => 'Experience', 'url' => '#' ),
					array( 'label' => 'Success Story', 'url' => '#' ),
				),
			),
			array(
				'key'           => 'field_faq_support_avatar',
				'label'         => 'Support Avatar (optional)',
				'name'          => 'support_avatar',
				'type'          => 'image',
				'return_format' => 'array',
				'preview_size'  => 'thumbnail',
				'instructions'  => 'Small floating avatar bubble at the bottom of the section.',
			),
			array(
				'key'           => 'field_faq_visual',
				'label'         => 'Visual',
				'name'          => 'visual',
				'type'          => 'image',
				'return_format' => 'array',
				'instructions'  => 'Split layout only: makes the section a pale blue band with this photo in its bottom-left corner, 780x700 at 1440, already faded into #F0F9FF (iSmile). Hidden on phones.',
			),
			array(
				'key'           => 'field_faq_corner_rounding',
				'label'         => 'Corner Rounding',
				'name'          => 'corner_rounding',
				'type'          => 'clone',
				'clone'         => array( 'field_component_corner_rounding' ),
				'display'       => 'seamless',
				'default_value' => 'all',
			),
		),
	),
);
