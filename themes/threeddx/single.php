<?php
/**
 * Single post: an article.
 *
 * Every article post is drawn by the sections of the "Article Template" page
 * (Pages in WP admin, kept private), so all articles share the All-on-X Guide
 * design: hero with the post title, the article body (post content, contents
 * list, share buttons, sidebar box), "Continue exploring" with the latest
 * posts, and the closing banner. Change that page once to change every
 * article. A post with its own Page Builder sections uses those instead.
 *
 * @package threeddx
 */

get_header();
?>

	<main id="primary" class="site-main">

		<?php
		while ( have_posts() ) :
			the_post();

			$template_id = threeddx_article_template_id();

			if ( have_rows( 'page_builder', get_the_ID() ) ) {
				threeddx_render_flexible_content( get_the_ID() );
			} elseif ( $template_id ) {
				threeddx_render_flexible_content( $template_id );
			} else {
				get_template_part( 'template-parts/content', get_post_type() );
			}

		endwhile;
		?>

	</main><!-- #main -->

<?php
get_footer();
