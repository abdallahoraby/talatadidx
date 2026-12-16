<?php
/**
 * Testimonial: Carousel layout (testimonial_carousel).
 *
 * Reuses the same prev/next carousel markup/JS as Cards: Carousel
 * (src/js/components/carousel.js) -- each testimonial is a full-width
 * slide, so scrolling "one card width" scrolls exactly one slide.
 *
 * @package threeddx
 */

// "Spotlight" (2026 home page testimonials, Figma 7974:42870); see carousel-spotlight.php.
if ( 'spotlight' === get_sub_field( 'layout_style' ) ) {
	include __DIR__ . '/carousel-spotlight.php';
	return;
}

$badge          = get_sub_field( 'badge' );
$testimonials   = get_sub_field( 'testimonials' );
if ( 'posts' === get_sub_field( 'source' ) ) { // Testimonials list in WP admin.
	$testimonials = threeddx_testimonial_rows( (int) get_sub_field( 'count' ) );
}
$gallery_images = get_sub_field( 'gallery_images' );

$has_testimonial_content = false;
foreach ( (array) $testimonials as $row ) {
	if ( ! empty( $row['quote_highlight'] ) || ! empty( $row['author_name'] ) ) {
		$has_testimonial_content = true;
		break;
	}
}
if ( ! $has_testimonial_content ) {
	$testimonials = array(
		array(
			'rating'          => 5,
			'quote_highlight' => 'We deliver personalized dental treatments modern technology and gentle care',
			'quote_rest'      => 'ensuring healthy confident smiles for every patient.',
			'author_photo'    => null,
			'author_name'     => 'Savannah Nguyen',
			'author_role'     => 'Medical Assistant',
		),
	);
}

$corner_class = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );
?>
<section class="grid gap-lg overflow-hidden px-6 md:grid-cols-2 md:items-center md:px-16 xl:px-20 <?php echo esc_attr( $corner_class ); ?>">

	<div>
		<?php if ( $badge ) : ?>
			<span class="inline-block rounded-full border border-neutral-300 px-3 py-1 text-caption text-neutral-700"><?php echo esc_html( $badge ); ?></span>
		<?php endif; ?>

		<div class="mt-6 flex snap-x snap-mandatory overflow-x-auto" data-carousel-track>
			<?php foreach ( $testimonials as $testimonial ) : ?>
				<?php
				$rating          = ! empty( $testimonial['rating'] ) ? (int) $testimonial['rating'] : 5;
				$quote_highlight = ! empty( $testimonial['quote_highlight'] ) ? $testimonial['quote_highlight'] : '';
				$quote_rest      = ! empty( $testimonial['quote_rest'] ) ? $testimonial['quote_rest'] : '';
				$author_photo    = ! empty( $testimonial['author_photo'] ) ? $testimonial['author_photo'] : null;
				$author_name     = ! empty( $testimonial['author_name'] ) ? $testimonial['author_name'] : '';
				$author_role     = ! empty( $testimonial['author_role'] ) ? $testimonial['author_role'] : '';
				?>
				<div class="w-full flex-shrink-0 snap-start">
					<div class="flex gap-1">
						<?php for ( $star = 1; $star <= 5; $star++ ) : ?>
							<span class="h-4 w-4 <?php echo $star <= $rating ? 'text-warning-400' : 'text-neutral-200'; ?>">
								<?php echo threeddx_icon( 'star' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</span>
						<?php endfor; ?>
					</div>

					<?php if ( $quote_highlight || $quote_rest ) : ?>
						<blockquote class="mt-4">
							<span class="mb-1 block h-6 w-6 text-neutral-200"><?php echo threeddx_icon( 'quote' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<p class="text-h5 leading-snug">
								<?php if ( $quote_highlight ) : ?>
									<span class="font-bold text-secondary-950"><?php echo esc_html( $quote_highlight ); ?></span>
								<?php endif; ?>
								<?php if ( $quote_rest ) : ?>
									<span class="text-neutral-400"> <?php echo esc_html( $quote_rest ); ?></span>
								<?php endif; ?>
							</p>
						</blockquote>
					<?php endif; ?>

					<div class="mt-6 flex items-center gap-3">
						<?php if ( $author_photo ) : ?>
							<img
								src="<?php echo esc_url( $author_photo['url'] ); ?>"
								alt="<?php echo esc_attr( $author_photo['alt'] ); ?>"
								class="h-12 w-12 rounded-full border-2 border-secondary-100 object-cover"
								loading="lazy"
							>
						<?php else : ?>
							<div class="h-12 w-12 rounded-full border-2 border-secondary-100 bg-neutral-200"></div>
						<?php endif; ?>
						<div>
							<?php if ( $author_name ) : ?>
								<p class="font-bold text-neutral-900"><?php echo esc_html( $author_name ); ?></p>
							<?php endif; ?>
							<?php if ( $author_role ) : ?>
								<p class="text-caption uppercase text-neutral-500"><?php echo esc_html( $author_role ); ?></p>
							<?php endif; ?>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>

		<?php if ( count( $testimonials ) > 1 ) : ?>
			<div class="mt-8 flex gap-3" data-carousel-controls>
				<button
					type="button"
					class="flex h-11 w-11 items-center justify-center rounded-full border border-neutral-300 text-neutral-700"
					data-carousel-prev
					aria-label="<?php esc_attr_e( 'Previous', 'threeddx' ); ?>"
				>
					<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6-6 6 6 6"/></svg>
				</button>
				<button
					type="button"
					class="flex h-11 w-11 items-center justify-center rounded-full bg-primary-500 text-white"
					data-carousel-next
					aria-label="<?php esc_attr_e( 'Next', 'threeddx' ); ?>"
				>
					<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
				</button>
			</div>
		<?php endif; ?>
	</div>

	<?php
	$gallery_images = array_values( array_filter( (array) $gallery_images, function ( $item ) {
		return ! empty( $item['image'] );
	} ) );
	$gallery_row_1  = array_slice( $gallery_images, 0, 2 );
	$gallery_row_2  = array_slice( $gallery_images, 2 );
	?>
	<?php if ( ! empty( $gallery_row_1 ) || ! empty( $gallery_row_2 ) ) : ?>
		<div>
			<?php if ( ! empty( $gallery_row_1 ) ) : ?>
				<div class="flex gap-4">
					<?php foreach ( $gallery_row_1 as $i => $item ) : ?>
						<div class="flex flex-1 <?php echo 0 === $i ? 'justify-end' : 'justify-start'; ?>">
							<img
								src="<?php echo esc_url( $item['image']['url'] ); ?>"
								alt="<?php echo esc_attr( $item['image']['alt'] ); ?>"
								class="h-64 w-auto rounded-2xl"
								loading="lazy"
							>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $gallery_row_2 ) ) : ?>
				<div class="mt-4 flex gap-4">
					<?php foreach ( $gallery_row_2 as $item ) : ?>
						<div class="flex flex-1 justify-center">
							<img
								src="<?php echo esc_url( $item['image']['url'] ); ?>"
								alt="<?php echo esc_attr( $item['image']['alt'] ); ?>"
								class="h-40 w-auto rounded-2xl"
								loading="lazy"
							>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	<?php endif; ?>

</section>
