<?php
/**
 * "Cards" flexible-content layout group.
 *
 * @package threeddx
 */

return array(
	array(
		'key'        => 'layout_cards_carousel',
		'name'       => 'cards_carousel',
		'label'      => 'Cards: Carousel',
		'category'   => 'Cards',
		'display'    => 'block',
		'sub_fields' => array(
			array(
				'key'           => 'field_cards_carousel_heading',
				'label'         => 'Heading',
				'name'          => 'heading',
				'type'          => 'text',
				'default_value' => 'Why to work with 3DDX',
			),
			array(
				'key'           => 'field_cards_carousel_description',
				'label'         => 'Description',
				'name'          => 'description',
				'type'          => 'textarea',
				'rows'          => 2,
				'default_value' => 'Empowering dental professionals with precision-driven digital diagnostics.',
			),
			array(
				'key'          => 'field_cards_carousel_cards',
				'label'        => 'Cards',
				'name'         => 'cards',
				'type'         => 'repeater',
				'layout'       => 'block',
				'button_label' => 'Add Card',
				'min'          => 1,
				'sub_fields'   => array(
					array(
						'key'           => 'field_card_type',
						'label'         => 'Card Type',
						'name'          => 'card_type',
						'type'          => 'select',
						'instructions'  => 'Controls which fields below actually render. Every field is still free to combine — e.g. a "Title + Image" card with the title left blank renders as an image-only card.',
						'choices'       => array(
							'background_only'     => 'Background only (color, no image)',
							'image_title_button'   => 'Background image + title + button',
							'image_title'          => 'Background image + title',
							'stat'                 => 'Statistic (number + mini bar chart)',
						),
						'default_value' => 'image_title',
					),
					array(
						'key'           => 'field_card_bg_color',
						'label'         => 'Background Color',
						'name'          => 'background_color',
						'type'          => 'select',
						'choices'       => array(
							'neutral-900'  => 'Neutral 900 (near black)',
							'neutral-800'  => 'Neutral 800 (dark gray)',
							'primary-500'  => 'Primary blue',
							'secondary-500' => 'Secondary orange',
							'white'        => 'White',
						),
						'default_value' => 'neutral-800',
					),
					array(
						'key'               => 'field_card_image',
						'label'             => 'Image',
						'name'              => 'image',
						'type'              => 'image',
						'return_format'     => 'array',
						'preview_size'      => 'medium',
						'conditional_logic' => array(
							array(
								array(
									'field'    => 'field_card_type',
									'operator' => '==',
									'value'    => 'image_title_button',
								),
							),
							array(
								array(
									'field'    => 'field_card_type',
									'operator' => '==',
									'value'    => 'image_title',
								),
							),
						),
					),
					array(
						'key'          => 'field_card_avatars',
						'label'        => 'Avatar Stack (optional)',
						'name'         => 'avatars',
						'type'         => 'repeater',
						'layout'       => 'table',
						'button_label' => 'Add Avatar',
						'instructions' => 'Small overlapping profile photos, e.g. for a "3.5k+ join the service" social-proof row.',
						'sub_fields'   => array(
							array(
								'key'           => 'field_card_avatar_image',
								'label'         => 'Image',
								'name'          => 'image',
								'type'          => 'image',
								'return_format' => 'array',
								'preview_size'  => 'thumbnail',
							),
						),
					),
					array(
						'key'   => 'field_card_eyebrow_text',
						'label' => 'Eyebrow Text (optional)',
						'name'  => 'eyebrow_text',
						'type'  => 'text',
						'instructions' => 'e.g. "3.5k+ join the service", shown next to the avatar stack.',
					),
					array(
						'key'   => 'field_card_badge_text',
						'label' => 'Badge Text (optional)',
						'name'  => 'badge_text',
						'type'  => 'text',
						'instructions' => 'e.g. "7 Reasons" — renders as a small pill with an award icon.',
					),
					array(
						'key'   => 'field_card_title',
						'label' => 'Title',
						'name'  => 'title',
						'type'  => 'text',
					),
					array(
						'key'   => 'field_card_description',
						'label' => 'Description',
						'name'  => 'description',
						'type'  => 'textarea',
						'rows'  => 2,
					),
					array(
						'key'               => 'field_card_stat_number',
						'label'             => 'Stat Number',
						'name'              => 'stat_number',
						'type'              => 'text',
						'instructions'      => 'e.g. "3K"',
						'conditional_logic' => array(
							array(
								array(
									'field'    => 'field_card_type',
									'operator' => '==',
									'value'    => 'stat',
								),
							),
						),
					),
					array(
						'key'               => 'field_card_stat_label',
						'label'             => 'Stat Label',
						'name'              => 'stat_label',
						'type'              => 'text',
						'instructions'      => 'e.g. "Uploaded Cases monthly"',
						'conditional_logic' => array(
							array(
								array(
									'field'    => 'field_card_type',
									'operator' => '==',
									'value'    => 'stat',
								),
							),
						),
					),
					array(
						'key'               => 'field_card_stat_bars',
						'label'             => 'Mini Bar Chart',
						'name'              => 'stat_bars',
						'type'              => 'repeater',
						'layout'            => 'table',
						'button_label'      => 'Add Bar',
						'instructions'      => 'Purely decorative -- not tied to real data. Each row is one bar.',
						'sub_fields'        => array(
							array(
								'key'           => 'field_card_stat_bar_value',
								'label'         => 'Height (%)',
								'name'          => 'value',
								'type'          => 'number',
								'min'           => 5,
								'max'           => 100,
								'default_value' => 50,
							),
							array(
								'key'           => 'field_card_stat_bar_color',
								'label'         => 'Color',
								'name'          => 'color',
								'type'          => 'select',
								'choices'       => array(
									'primary'   => 'Primary blue',
									'secondary' => 'Secondary orange',
								),
								'default_value' => 'primary',
							),
						),
						'conditional_logic' => array(
							array(
								array(
									'field'    => 'field_card_type',
									'operator' => '==',
									'value'    => 'stat',
								),
							),
						),
					),
					array(
						'key'               => 'field_card_button',
						'label'             => 'Button',
						'name'              => 'button',
						'type'              => 'clone',
						'clone'             => array( 'group_component_button' ),
						'display'           => 'group',
						'layout'            => 'block',
						'conditional_logic' => array(
							array(
								array(
									'field'    => 'field_card_type',
									'operator' => '==',
									'value'    => 'image_title_button',
								),
							),
						),
					),
				),
				'default_value' => array(
					array(
						'card_type'       => 'image_title',
						'background_color' => 'neutral-800',
						'title'           => 'Complete Oral Care',
					),
					array(
						'card_type'       => 'background_only',
						'background_color' => 'primary-500',
						'eyebrow_text'    => '3.5k+ join the service',
						'badge_text'      => '7 Reasons',
						'description'     => 'Maintain your preventive care streak and earn exclusive whitening and cosmetic rewards.',
					),
					array(
						'card_type'       => 'image_title',
						'background_color' => 'neutral-800',
						'title'           => '',
					),
					array(
						'card_type'       => 'stat',
						'background_color' => 'neutral-900',
						'stat_number'     => '3K',
						'stat_label'      => 'Uploaded Cases monthly',
						'stat_bars'       => array(
							array( 'value' => 65, 'color' => 'primary' ),
							array( 'value' => 35, 'color' => 'secondary' ),
							array( 'value' => 80, 'color' => 'primary' ),
							array( 'value' => 45, 'color' => 'secondary' ),
							array( 'value' => 95, 'color' => 'primary' ),
							array( 'value' => 50, 'color' => 'secondary' ),
						),
					),
				),
			),
			array(
				'key'           => 'field_cards_carousel_partners_heading',
				'label'         => 'Partners Heading',
				'name'          => 'partners_heading',
				'type'          => 'text',
				'default_value' => 'Our educational partners',
			),
			array(
				'key'          => 'field_cards_carousel_partners',
				'label'        => 'Partner Logos',
				'name'         => 'partner_logos',
				'type'         => 'repeater',
				'layout'       => 'table',
				'button_label' => 'Add Logo',
				'sub_fields'   => array(
					array(
						'key'           => 'field_partner_logo_image',
						'label'         => 'Logo',
						'name'          => 'logo',
						'type'          => 'image',
						'return_format' => 'array',
						'preview_size'  => 'medium',
					),
					array(
						'key'   => 'field_partner_logo_url',
						'label' => 'URL (optional)',
						'name'  => 'url',
						'type'  => 'url',
					),
				),
			),
			array(
				'key'     => 'field_cards_carousel_corner_rounding',
				'label'   => 'Corner Rounding',
				'name'    => 'corner_rounding',
				'type'    => 'clone',
				'clone'   => array( 'field_component_corner_rounding' ),
				'display' => 'seamless',
			),
		),
	),
array(
	'key'        => 'layout_cards_card',
	'name'       => 'cards_card',
	'label'      => 'Cards: Card with Image',
	'category'   => 'Cards',
	'display'    => 'block',
	'sub_fields' => array(
		array(
			'key'   => 'field_cards_card_badge',
			'label' => 'Badge',
			'name'  => 'badge',
			'type'  => 'text',
		),
		array(
			'key'   => 'field_cards_card_heading',
			'label' => 'Heading',
			'name'  => 'heading',
			'type'  => 'text',
		),
				array(
			'key'   => 'field_cards_card_subheading',
			'label' => 'Subheading',
			'name'  => 'subheading',
			'type'  => 'text',
		),
		array(
			'key'   => 'field_cards_card_description',
			'label' => 'Description',
			'name'  => 'description',
			'type'  => 'textarea',
			'rows'  => 3,
		),
		array(
			'key'           => 'field_cards_card_image',
			'label'         => 'Image',
			'name'          => 'image',
			'type'          => 'image',
			'return_format' => 'array',
			'preview_size'  => 'medium',
		),
		array(
			'key'     => 'field_cards_card_button',
			'label'   => 'Button',
			'name'    => 'button',
			'type'    => 'clone',
			'clone'   => array( 'group_component_button' ),
			'display' => 'group',
			'layout'  => 'block',
		),
		array(
			'key'     => 'field_cards_card_corner_rounding',
			'label'   => 'Corner Rounding',
			'name'    => 'corner_rounding',
			'type'    => 'clone',
			'clone'   => array( 'field_component_corner_rounding' ),
			'display' => 'seamless',
		),
	),
),
);
