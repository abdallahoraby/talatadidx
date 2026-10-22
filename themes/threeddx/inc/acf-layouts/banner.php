<?php
/**
 * "Banner" flexible-content layout group.
 *
 * @package threeddx
 */

return array(
	array(
		'key'        => 'layout_banner_event-promo',
		'name'       => 'banner_event-promo',
		'label'      => 'Banner: Event Promo',
		'category'   => 'Banner',
		'display'    => 'block',
		'sub_fields' => array(
			array(
				'key'           => 'field_banner_event_bg_image',
				'label'         => 'Background Image',
				'name'          => 'background_image',
				'type'          => 'image',
				'return_format' => 'array',
				'preview_size'  => 'medium',
				'instructions'  => 'Full-bleed background, e.g. a gradient or pattern graphic.',
			),
			array(
				'key'           => 'field_banner_event_middle_image',
				'label'         => 'Middle Image',
				'name'          => 'middle_image',
				'type'          => 'image',
				'return_format' => 'array',
				'preview_size'  => 'medium',
				'instructions'  => 'Foreground photo (e.g. a speaker portrait), shown bleeding off the bottom edge on the right side.',
			),
			array(
				'key'           => 'field_banner_event_summit_type',
				'label'         => 'Summit Type',
				'name'          => 'summit_type',
				'type'          => 'true_false',
				'ui'            => 1,
				'default_value' => 0,
				'instructions'  => 'Final Restorations Figma type on desktop: line 1 at 48/1.2, line 2 light 40px without letter-spacing, and the date in Bebas Neue 40px.',
			),
			array(
				'key'           => 'field_banner_event_wide',
				'label'         => 'Wide',
				'name'          => 'wide',
				'type'          => 'true_false',
				'ui'            => 1,
				'default_value' => 0,
				'instructions'  => 'Home page banner (Figma 7974:42792): 60px side margins at 1440 instead of 80, and 16px corners.',
			),
			array(
				'key'           => 'field_banner_event_heading_1',
				'label'         => 'Heading Line 1',
				'name'          => 'heading_line_1',
				'type'          => 'text',
				'default_value' => 'Health & Wellness',
			),
			array(
				'key'           => 'field_banner_event_heading_2',
				'label'         => 'Heading Line 2',
				'name'          => 'heading_line_2',
				'type'          => 'text',
				'default_value' => 'Innovation Summit 2026',
			),
			array(
				'key'           => 'field_banner_event_date_line',
				'label'         => 'Date Line',
				'name'          => 'date_line',
				'type'          => 'text',
				'default_value' => '22-23 of October',
			),
			array(
				'key'           => 'field_banner_event_badge',
				'label'         => 'Badge Text',
				'name'          => 'badge_text',
				'type'          => 'text',
				'default_value' => 'Special Guest Speaker',
			),
			array(
				'key'           => 'field_banner_event_speaker_name',
				'label'         => 'Speaker Name',
				'name'          => 'speaker_name',
				'type'          => 'text',
				'default_value' => 'Sarah Chen',
			),
			array(
				'key'     => 'field_banner_event_corner_rounding',
				'label'   => 'Corner Rounding',
				'name'    => 'corner_rounding',
				'type'    => 'clone',
				'clone'   => array( 'field_component_corner_rounding' ),
				'display' => 'seamless',
			),
		),
	),
	array(
		'key'        => 'layout_banner_image',
		'name'       => 'banner_image',
		'label'      => 'Banner: Image',
		'category'   => 'Banner',
		'display'    => 'block',
		'sub_fields' => array(
			array(
				'key'           => 'field_banner_image_image',
				'label'         => 'Image',
				'name'          => 'image',
				'type'          => 'image',
				'return_format' => 'array',
				'preview_size'  => 'medium',
				'instructions'  => 'Finished banner artwork (e.g. the 3DDX AI banner, 1372 x 213). Shown at its own proportions with 16px corners. Set the alt text on the image.',
			),
			array(
				'key'           => 'field_banner_image_mobile_image',
				'label'         => 'Phone Image (optional)',
				'name'          => 'mobile_image',
				'type'          => 'image',
				'return_format' => 'array',
				'preview_size'  => 'medium',
				'instructions'  => 'A taller crop for screens under 768px.',
			),
			array(
				'key'   => 'field_banner_image_link',
				'label' => 'Link',
				'name'  => 'link',
				'type'  => 'link',
			),
		),
	),
);
