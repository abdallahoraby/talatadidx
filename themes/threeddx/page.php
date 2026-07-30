<?php
/**
 * Template Name: Page Builder
 *
 * Flexible-content page builder template.
 * Every page renders through this single template; the layout comes entirely
 * from the `page_builder` ACF Flexible Content field (see class-flexible-content.php).
 *
 * Also the automatic default for the `page` post type (it's literally
 * page.php in the template hierarchy) — the Template Name header just makes
 * it visible/selectable in wp-admin too. Selecting it explicitly or leaving
 * "Default template" both load this exact file.
 *
 * @package threeddx
 */

get_header();
?>

<main id="primary" class="site-main">
	<?php
	while ( have_posts() ) :
		the_post();

		threeddx_render_flexible_content();

	endwhile;
	?>
</main>

<?php
get_footer();
