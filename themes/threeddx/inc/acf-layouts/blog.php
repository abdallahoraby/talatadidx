<?php
/**
 * "Blog" flexible-content layout group.
 *
 * @package threeddx
 */

return array(
	array(
		'key'        => 'layout_blog_latest',
		'name'       => 'blog_latest',
		'label'      => 'Blog: Latest Posts',
		'category'   => 'Blog',
		'display'    => 'block',
		'sub_fields' => array(
			array(
				'key'           => 'field_blog_badge',
				'label'         => 'Badge',
				'name'          => 'badge',
				'type'          => 'text',
				'default_value' => 'Blog',
			),
			array(
				'key'           => 'field_blog_heading',
				'label'         => 'Heading',
				'name'          => 'heading',
				'type'          => 'text',
				'default_value' => 'Latest News & Articles',
			),
			array(
				'key'           => 'field_blog_posts_count',
				'label'         => 'Number of Posts',
				'name'          => 'posts_count',
				'type'          => 'number',
				'min'           => 1,
				'max'           => 12,
				'default_value' => 3,
			),
			array(
				'key'           => 'field_blog_category',
				'label'         => 'Filter by Category (optional)',
				'name'          => 'category',
				'type'          => 'taxonomy',
				'taxonomy'      => 'category',
				'field_type'    => 'select',
				'allow_null'    => 1,
				'multiple'      => 0,
				'return_format' => 'id',
				'instructions'  => 'Leave blank to show latest posts from every category.',
			),
			array(
				'key'           => 'field_blog_button',
				'label'         => 'Button',
				'name'          => 'button',
				'type'          => 'clone',
				'clone'         => array( 'group_component_button' ),
				'display'       => 'group',
				'layout'        => 'block',
				'instructions'  => 'Point this at your blog/posts page.',
			),
			array(
				'key'     => 'field_blog_corner_rounding',
				'label'   => 'Corner Rounding',
				'name'    => 'corner_rounding',
				'type'    => 'clone',
				'clone'   => array( 'field_component_corner_rounding' ),
				'display' => 'seamless',
			),
		),
	),
);
