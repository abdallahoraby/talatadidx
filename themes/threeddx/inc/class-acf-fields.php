<?php
/**
 * Local ACF field group registrations, version-controlled in PHP.
 * Header/General groups will be added once those designs are provided.
 *
 * @package threeddx
 */

class Threeddx_ACF_Fields {

	public function __construct() {
		add_action( 'acf/init', array( $this, 'register_component_fields' ) );
		add_action( 'acf/init', array( $this, 'register_footer_fields' ) );
		add_action( 'acf/init', array( $this, 'register_header_fields' ) );
		add_action( 'acf/init', array( $this, 'register_menu_item_fields' ) );
		add_action( 'acf/init', array( $this, 'register_page_builder_field' ) );
	}

	/**
	 * Mega-menu extras attached to items in the Primary nav menu. The menu
	 * structure itself (parent/child items, ordering) is native WordPress
	 * (Appearance > Menus) -- these fields only add what a plain menu item
	 * can't hold: a category description and a "Featured Product" card.
	 * Meaningful on items with children (mega-menu categories); harmless
	 * (just unused) if added to a leaf link or top-level item.
	 */
	public function register_menu_item_fields() {
		if ( ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}

		acf_add_local_field_group(
			array(
				'key'      => 'group_menu_item_mega',
				'title'    => 'Mega Menu: Category Extras',
				'fields'   => array(
					array(
						'key'          => 'field_menu_description',
						'label'        => 'Description',
						'name'         => 'description',
						'type'         => 'textarea',
						'rows'         => 2,
						'instructions' => 'Optional short line shown under the category heading (mega-menu categories only).',
					),
					array(
						'key'           => 'field_menu_featured_image',
						'label'         => 'Featured Product: Image',
						'name'          => 'featured_image',
						'type'          => 'image',
						'return_format' => 'array',
						'preview_size'  => 'medium',
						'instructions'  => 'Choose the featured image for this second-level menu item.',
					),
					array(
						'key'           => 'field_menu_featured_link',
						'label'         => 'Featured Product: Link',
						'name'          => 'featured_link',
						'type'          => 'link',
						'default_value' => array(
							'title'  => 'Jump right in — get an overview of the basics and get started on building straight away.',
							'url'    => '#',
							'target' => '',
						),
					),
					array(
						'key'   => 'field_menu_featured_caption',
						'label' => 'Featured Product: Caption',
						'name'  => 'featured_caption',
						'type'  => 'text',
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'nav_menu_item',
							'operator' => '==',
							'value'    => 'location/primary',
						),
					),
				),
			)
		);
	}

	/**
	 * Registers shared component field groups (Button, and more as they're
	 * built) that get pulled into module layouts via ACF Clone fields.
	 * These never display standalone — their `location` targets a post type
	 * that doesn't exist, so ACF registers the fields without showing a
	 * metabox anywhere.
	 */
	public function register_component_fields() {
		if ( ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}

		acf_add_local_field_group(
			array(
				'key'      => 'group_component_button',
				'title'    => 'Component: Button',
				'fields'   => array(
					array(
						'key'           => 'field_component_button_link',
						'label'         => 'Link',
						'name'          => 'link',
						'type'          => 'link',
						'default_value' => array(
							'title'  => 'Button label',
							'url'    => '#',
							'target' => '',
						),
					),
					array(
						'key'           => 'field_component_button_style',
						'label'         => 'Style',
						'name'          => 'style',
						'type'          => 'select',
						'choices'       => array(
							'primary'   => 'Primary (filled)',
							'secondary' => 'Secondary (filled)',
							'outline'   => 'Outline',
							'text'      => 'Text link',
						),
						'default_value' => 'primary',
					),
					array(
						'key'           => 'field_component_button_icon',
						'label'         => 'Icon',
						'name'          => 'icon',
						'type'          => 'select',
						'choices'       => array(
							'none'        => 'None',
							'arrow-right' => 'Arrow right',
							'arrow-left'  => 'Arrow left',
						),
						'default_value' => 'arrow-right',
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'post_type',
							'operator' => '==',
							'value'    => '__component',
						),
					),
				),
			)
		);

		acf_add_local_field_group(
			array(
				'key'      => 'group_component_section_settings',
				'title'    => 'Component: Section Settings',
				'fields'   => array(
					array(
						'key'           => 'field_component_corner_rounding',
						'label'         => 'Corner Rounding',
						'name'          => 'corner_rounding',
						'type'          => 'select',
						'instructions'  => 'Controls this section\'s rounded corners.',
						'choices'       => array(
							'none'   => 'None (square corners)',
							'all'    => 'All corners',
							'top'    => 'Top corners only',
							'bottom' => 'Bottom corners only',
						),
						'default_value' => 'none',
					),
					array(
						'key'           => 'field_component_design',
						'label'         => 'Design',
						'name'          => 'design',
						'type'          => 'button_group',
						'instructions'  => 'Batch 2 applies the 2026 "Final Version" Figma sizes and colours where they differ from the Batch 1 pages; Batch 3 the "New Design" pages (Guided Surgery, CBCT...). Only modules that list a Batch 3 look use it; set Batch 2 on the others.',
						'choices'       => array(
							'batch1' => 'Batch 1',
							'batch2' => 'Batch 2',
							'batch3' => 'Batch 3',
						),
						'default_value' => 'batch1',
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'post_type',
							'operator' => '==',
							'value'    => '__component',
						),
					),
				),
			)
		);
	}

	/**
	 * Registers the `page_builder` Flexible Content field on Pages.
	 *
	 * Layouts are not defined here directly — each module group contributes
	 * its own layouts via a file in inc/acf-layouts/{group}.php, which must
	 * return an array of ACF layout definitions. This keeps adding a new
	 * module group a matter of adding one file, not touching this class.
	 */
	public function register_page_builder_field() {
		if ( ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}

		$layouts   = array();
		$group_dir = get_template_directory() . '/inc/acf-layouts';

		foreach ( glob( $group_dir . '/*.php' ) as $group_file ) {
			$group_layouts = require $group_file;

			if ( is_array( $group_layouts ) ) {
				$layouts = array_merge( $layouts, $group_layouts );
			}
		}

		acf_add_local_field_group(
			array(
				'key'      => 'group_page_builder',
				'title'    => 'Page Builder',
				'fields'   => array(
					array(
						'key'          => 'field_page_builder',
						'label'        => 'Sections',
						'name'         => 'page_builder',
						'type'         => 'flexible_content',
						'button_label' => 'Add Section',
						'layouts'      => $layouts,
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'post_type',
							'operator' => '==',
							'value'    => 'page',
						),
					),
				),
			)
		);
	}

	public function register_footer_fields() {
		if ( ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}

		acf_add_local_field_group(
			array(
				'key'      => 'group_footer_settings',
				'title'    => 'Footer Settings',
				'fields'   => array(
					array(
						'key'          => 'field_footer_heading_line_1',
						'label'        => 'Heading Line 1',
						'name'         => 'heading_line_1',
						'type'         => 'text',
						'instructions' => 'First line of the large footer heading, e.g. "Your smile matters".',
						'default_value' => 'Your smile matters',
					),
					array(
						'key'          => 'field_footer_heading_line_2',
						'label'        => 'Heading Line 2',
						'name'         => 'heading_line_2',
						'type'         => 'text',
						'instructions' => 'Second line of the large footer heading, e.g. "Connect with us today".',
						'default_value' => 'Connect with us today',
					),
					array(
						'key'          => 'field_footer_description',
						'label'        => 'Description',
						'name'         => 'description',
						'type'         => 'textarea',
						'rows'         => 2,
						'instructions' => 'Short line next to the newsletter form, e.g. "Join hundreds of patients achieving healthier, brighter care and expert dental care."',
						'default_value' => 'Join hundreds of patients achieving healthier, brighter care and expert dental care.',
					),
					array(
						'key'          => 'field_footer_gf_form_id',
						'label'        => 'Newsletter Form (Gravity Forms ID)',
						'name'         => 'gravity_forms_form_id',
						'type'         => 'number',
						'instructions' => 'Enter the numeric ID of the Gravity Forms newsletter-subscribe form. Find it under Forms in the WP admin.',
					),
					array(
						'key'          => 'field_footer_contact_text',
						'label'        => 'Contact Line',
						'name'         => 'contact_text',
						'type'         => 'text',
						'instructions' => 'e.g. "We\'d love to help you with ease"',
						'default_value' => "We'd love to help you with ease",
					),
					array(
						'key'   => 'field_footer_contact_email',
						'label' => 'Contact Email',
						'name'  => 'contact_email',
						'type'  => 'email',
						'default_value' => 'info@3ddx.com',
					),
					array(
						'key'          => 'field_footer_social_links',
						'label'        => 'Social Links',
						'name'         => 'social_links',
						'type'         => 'repeater',
						'layout'       => 'table',
						'button_label' => 'Add Social Link',
						'default_value' => array(
							array( 'platform' => 'linkedin', 'url' => '#' ),
							array( 'platform' => 'facebook', 'url' => '#' ),
							array( 'platform' => 'x', 'url' => '#' ),
							array( 'platform' => 'youtube', 'url' => '#' ),
							array( 'platform' => 'instagram', 'url' => '#' ),
							array( 'platform' => 'tiktok', 'url' => '#' ),
						),
						'sub_fields'   => array(
							array(
								'key'     => 'field_footer_social_platform',
								'label'   => 'Platform',
								'name'    => 'platform',
								'type'    => 'select',
								'choices' => array(
									'linkedin'  => 'LinkedIn',
									'facebook'  => 'Facebook',
									'x'         => 'X (Twitter)',
									'youtube'   => 'YouTube',
									'instagram' => 'Instagram',
									'tiktok'    => 'TikTok',
								),
							),
							array(
								'key'   => 'field_footer_social_url',
								'label' => 'URL',
								'name'  => 'url',
								'type'  => 'url',
							),
						),
					),
					array(
						'key'          => 'field_footer_columns',
						'label'        => 'Link Columns',
						'name'         => 'footer_columns',
						'type'         => 'repeater',
						'layout'       => 'block',
						'button_label' => 'Add Column',
						'min'          => 1,
						'default_value' => array(
							array(
								'column_title' => 'Company',
								'links'        => array(
									array( 'label' => 'Home', 'url' => '#' ),
									array( 'label' => 'Services', 'url' => '#' ),
									array( 'label' => 'About Us', 'url' => '#' ),
								),
							),
							array(
								'column_title' => 'Resources',
								'links'        => array(
									array( 'label' => 'Contact Us', 'url' => '#' ),
									array( 'label' => 'Blog', 'url' => '#' ),
									array( 'label' => 'Faq', 'url' => '#' ),
								),
							),
							array(
								'column_title' => 'Legal',
								'links'        => array(
									array( 'label' => 'Privacy Policy', 'url' => '#' ),
									array( 'label' => 'Terms and Conditions', 'url' => '#' ),
									array( 'label' => 'License', 'url' => '#' ),
								),
							),
						),
						'sub_fields'   => array(
							array(
								'key'   => 'field_footer_column_title',
								'label' => 'Column Title',
								'name'  => 'column_title',
								'type'  => 'text',
							),
							array(
								'key'          => 'field_footer_column_links',
								'label'        => 'Links',
								'name'         => 'links',
								'type'         => 'repeater',
								'layout'       => 'table',
								'button_label' => 'Add Link',
								'sub_fields'   => array(
									array(
										'key'   => 'field_footer_link_label',
										'label' => 'Label',
										'name'  => 'label',
										'type'  => 'text',
									),
									array(
										'key'   => 'field_footer_link_url',
										'label' => 'URL',
										'name'  => 'url',
										'type'  => 'url',
									),
								),
							),
						),
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'options_page',
							'operator' => '==',
							'value'    => 'threeddx-settings-footer',
						),
					),
				),
			)
		);
	}

	public function register_header_fields() {
		if ( ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}

		acf_add_local_field_group(
			array(
				'key'      => 'group_header_settings',
				'title'    => 'Header Settings',
				'fields'   => array(
					array(
						'key'           => 'field_header_logo',
						'label'         => 'Logo',
						'name'          => 'logo',
						'type'          => 'image',
						'return_format' => 'array',
						'preview_size'  => 'medium',
					),
					array(
						'key'          => 'field_header_utility_socials',
						'label'        => 'Utility Bar: Social Links',
						'name'         => 'utility_socials',
						'type'         => 'repeater',
						'layout'       => 'table',
						'button_label' => 'Add Social Link',
						'sub_fields'   => array(
							array(
								'key'     => 'field_header_utility_social_platform',
								'label'   => 'Platform',
								'name'    => 'platform',
								'type'    => 'select',
								'choices' => array(
									'linkedin'  => 'LinkedIn',
									'facebook'  => 'Facebook',
									'x'         => 'X (Twitter)',
									'youtube'   => 'YouTube',
									'instagram' => 'Instagram',
									'tiktok'    => 'TikTok',
								),
							),
							array(
								'key'   => 'field_header_utility_social_url',
								'label' => 'URL',
								'name'  => 'url',
								'type'  => 'url',
							),
						),
						'default_value' => array(
							array( 'platform' => 'linkedin', 'url' => '#' ),
							array( 'platform' => 'x', 'url' => '#' ),
							array( 'platform' => 'youtube', 'url' => '#' ),
							array( 'platform' => 'instagram', 'url' => '#' ),
						),
					),
					array(
						'key'          => 'field_header_utility_links',
						'label'        => 'Utility Bar: Links',
						'name'         => 'utility_links',
						'type'         => 'repeater',
						'layout'       => 'block',
						'button_label' => 'Add Link',
						'sub_fields'   => array(
							array(
								'key'     => 'field_header_utility_link_icon',
								'label'   => 'Icon',
								'name'    => 'icon',
								'type'    => 'select',
								'choices' => array(
									'none'     => 'None',
									'mail'     => 'Mail',
									'document' => 'Document',
									'route'    => 'Route',
									'phone'    => 'Phone',
								),
								'default_value' => 'none',
							),
							array(
								'key'   => 'field_header_utility_link_label',
								'label' => 'Label',
								'name'  => 'label',
								'type'  => 'text',
							),
							array(
								'key'   => 'field_header_utility_link_url',
								'label' => 'URL',
								'name'  => 'url',
								'type'  => 'text',
								'instructions' => 'Plain URL, or mailto:/tel: for email/phone links.',
							),
						),
						'default_value' => array(
							array( 'icon' => 'mail', 'label' => 'Remote access', 'url' => '#' ),
							array( 'icon' => 'route', 'label' => 'Join fine-tune', 'url' => '#' ),
							array( 'icon' => 'mail', 'label' => 'info@3ddx.com', 'url' => 'mailto:info@3ddx.com' ),
							array( 'icon' => 'phone', 'label' => '617-820-5279', 'url' => 'tel:6178205279' ),
						),
					),
					array(
						'key'     => 'field_header_account_button',
						'label'   => 'Account Button',
						'name'    => 'account_button',
						'type'    => 'clone',
						'clone'   => array( 'group_component_button' ),
						'display' => 'group',
						'layout'  => 'block',
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'options_page',
							'operator' => '==',
							'value'    => 'threeddx-settings-header',
						),
					),
				),
			)
		);
	}
}

new Threeddx_ACF_Fields();

/**
 * The two Band Padding fields read by threeddx_band(), for a layout's
 * sub_fields. Leave Top empty for the usual 80px gap between sections.
 *
 * @param string $prefix Unique key prefix, e.g. 'route_steps'.
 * @return array[] ACF field definitions.
 */
function threeddx_band_fields( $prefix ) {
	return array(
		array(
			'key'          => 'field_' . $prefix . '_band_top',
			'label'        => 'Band Padding Top (px)',
			'name'         => 'band_top',
			'type'         => 'number',
			'min'          => 0,
			'wrapper'      => array( 'width' => '50' ),
			'instructions' => 'Batch 3: the section sits flush with its neighbours and pads itself by this much at 1440 (64px max on tablets, 48px on phones). Empty: the usual 80px gap.',
		),
		array(
			'key'     => 'field_' . $prefix . '_band_bottom',
			'label'   => 'Band Padding Bottom (px)',
			'name'    => 'band_bottom',
			'type'    => 'number',
			'min'     => 0,
			'wrapper' => array( 'width' => '50' ),
		),
	);
}
