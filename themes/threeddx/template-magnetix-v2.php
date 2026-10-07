<?php
/**
 * Template Name: MagnetiX Redesign
 *
 * A redesigned presentation of a page built with the `page_builder` Flexible
 * Content field (made for MagnetiX™ Guided Surgery). It reads exactly the same
 * rows as the Page Builder template (page.php), so switching a page between
 * the two templates in wp-admin keeps every piece of content.
 *
 * Each layout renders through template-parts/magnetix-v2/{layout}.php when
 * the redesign has a part for it; any other layout falls back to its regular
 * module, so new rows added in the editor still show.
 *
 * Styles: assets/magnetix-v2/magnetix-v2.css. Behaviour and animations:
 * assets/magnetix-v2/magnetix-v2.js (scroll reveals, word-by-word headings,
 * counters, parallax, spotlight cards, before/after slider, video playlist).
 * Every animation is skipped under prefers-reduced-motion.
 *
 * @package threeddx
 */

get_header();
?>

<main id="primary" class="site-main">
	<div class="mx" data-mx>
		<?php
		while ( have_posts() ) :
			the_post();

			if ( have_rows( 'page_builder' ) ) :
				$mx_index = 0;

				while ( have_rows( 'page_builder' ) ) :
					the_row();

					$mx_layout = get_row_layout();
					$mx_part   = 'template-parts/magnetix-v2/' . $mx_layout;

					if ( locate_template( $mx_part . '.php' ) ) {
						get_template_part( $mx_part, null, array( 'index' => $mx_index ) );
					} else {
						$mx_parts = explode( '_', $mx_layout, 2 );

						if ( 2 === count( $mx_parts ) ) {
							echo '<div class="mx-fallback">';
							get_template_part( "template-parts/modules/{$mx_parts[0]}/{$mx_parts[1]}" );
							echo '</div>';
						}
					}

					++$mx_index;
				endwhile;
			endif;
		endwhile;
		?>
	</div>
</main>

<?php
get_footer();
