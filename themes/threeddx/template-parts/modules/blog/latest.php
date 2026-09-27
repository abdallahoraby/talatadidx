<?php
/**
 * Blog: Latest Posts layout (blog_latest).
 *
 * Pulls real published posts via WP_Query rather than manual ACF entry —
 * dates/authors/categories shown here should stay in sync with the actual
 * blog content, not be duplicated into flexible-content fields.
 *
 * @package threeddx
 */

$badge        = get_sub_field( 'badge' );
$heading      = get_sub_field( 'heading' );
$posts_count  = get_sub_field( 'posts_count' ) ? (int) get_sub_field( 'posts_count' ) : 3;
$category_id  = get_sub_field( 'category' );
$button       = get_sub_field( 'button' );
$corner_class = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );

$query_args = array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => $posts_count,
	'ignore_sticky_posts' => true,
);
if ( $category_id ) {
	$query_args['cat'] = $category_id;
}

$blog_query = new WP_Query( $query_args );
?>
<section class="overflow-hidden px-6 md:px-16 lg:px-20 <?php echo esc_attr( $corner_class ); ?>" data-post-carousel>

	<div class="mb-8 flex items-start justify-between gap-4">
		<div>
			<?php if ( $badge ) : ?>
				<span class="inline-block rounded-full border border-neutral-300 px-3 py-1 text-caption text-neutral-700"><?php echo esc_html( $badge ); ?></span>
			<?php endif; ?>
			<?php if ( $heading ) : ?>
				<h2 class="mt-3 font-display uppercase text-display-24 text-primary-950 md:text-display-30"><?php echo esc_html( $heading ); ?></h2>
			<?php endif; ?>
		</div>

		<?php if ( $blog_query->have_posts() ) : ?>
			<div class="mt-2 hidden shrink-0 items-center gap-1.5 md:flex" data-post-carousel-dots>
				<?php foreach ( $blog_query->posts as $i => $post_obj ) : ?>
					<button
						type="button"
						class="h-2 rounded-full transition-all <?php echo 0 === $i ? 'w-6 bg-primary-500' : 'w-2 bg-primary-100'; ?>"
						data-post-carousel-dot
						data-index="<?php echo esc_attr( $i ); ?>"
						aria-label="<?php echo esc_attr( sprintf( 'Go to post %d', $i + 1 ) ); ?>"
					></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>

	<?php if ( $blog_query->have_posts() ) : ?>
		<div class="flex snap-x snap-mandatory gap-lg overflow-x-auto pb-2" data-post-carousel-track>
			<?php
			$index = 0;
			while ( $blog_query->have_posts() ) :
				$blog_query->the_post();

				$thumbnail_id  = get_post_thumbnail_id();
				$thumbnail_url = $thumbnail_id ? wp_get_attachment_image_url( $thumbnail_id, 'large' ) : '';
				$thumbnail_alt = $thumbnail_id ? get_post_meta( $thumbnail_id, '_wp_attachment_image_alt', true ) : '';
				if ( ! $thumbnail_alt ) {
					$thumbnail_alt = get_the_title();
				}
				$categories    = get_the_category();
				$category_name = ! empty( $categories ) ? $categories[0]->name : '';
				?>
				<article class="w-72 flex-shrink-0 snap-start md:w-80" data-post-carousel-item data-index="<?php echo esc_attr( $index ); ?>">
					<div class="relative overflow-hidden rounded-2xl">
						<?php if ( $thumbnail_url ) : ?>
							<img
								src="<?php echo esc_url( $thumbnail_url ); ?>"
								alt="<?php echo esc_attr( $thumbnail_alt ); ?>"
								class="h-64 w-full object-cover"
								loading="lazy"
							>
						<?php else : ?>
							<div class="h-64 w-full bg-neutral-200"></div>
						<?php endif; ?>

						<?php if ( $category_name ) : ?>
							<span class="absolute left-3 top-3 rounded-full bg-neutral-900/80 px-3 py-1 text-custom uppercase text-white"><?php echo esc_html( $category_name ); ?></span>
						<?php endif; ?>

						<a
							href="<?php the_permalink(); ?>"
							class="absolute bottom-1 right-1 flex h-10 w-10 items-center justify-center rounded-full bg-primary-500 text-white"
							aria-label="<?php the_title_attribute(); ?>"
						>
							<span class="h-3.5 w-3.5"><?php echo threeddx_icon( 'arrow-diagonal' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						</a>
					</div>

					<div class="mt-4 flex items-center gap-4 text-caption uppercase text-neutral-500">
						<span class="flex items-center gap-1.5">
							<span class="h-4 w-4"><?php echo threeddx_icon( 'calendar' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<?php echo esc_html( get_the_date() ); ?>
						</span>
						<span class="flex items-center gap-1.5">
							<span class="h-4 w-4"><?php echo threeddx_icon( 'person' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<?php echo esc_html( get_the_author() ); ?>
						</span>
					</div>

					<h3 class="mt-2 text-h5 font-bold text-primary-950">
						<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
					</h3>
				</article>
				<?php
				$index++;
			endwhile;
			wp_reset_postdata();
			?>
		</div>
	<?php endif; ?>

	<?php if ( $button ) : ?>
		<div class="mt-10 flex justify-center">
			<?php threeddx_button( $button ); ?>
		</div>
	<?php endif; ?>

</section>
