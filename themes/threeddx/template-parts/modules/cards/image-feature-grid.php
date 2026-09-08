<?php
/**
 * Cards: Image Feature Grid layout (cards_image-feature-grid).
 *
 * "Designed Around Clinical Requirements" — a badge + heading + description
 * intro, then a grid of image + title + description cards.
 *
 * @package threeddx
 */

$badge        = get_sub_field( 'badge' );
$heading      = get_sub_field( 'heading' );
$description  = get_sub_field( 'description' );
$items        = get_sub_field( 'items' );
$corner_class = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );
?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 lg:px-16 py-16 font-sans">

	<?php if ( $badge ) : ?>
		<span class="inline-flex items-center rounded-full border border-primary-200 px-4 py-1.5 text-sm font-medium text-primary-500">
			<?php echo esc_html( $badge ); ?>
		</span>
	<?php endif; ?>

	<?php if ( $heading ) : ?>
		<h2 class="mb-4 mt-4 text-3xl font-bold leading-tight text-neutral-900 md:text-5xl">
			<?php echo $heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</h2>
	<?php endif; ?>

	<?php if ( $description ) : ?>
		<p class="mb-10 max-w-3xl text-xl text-neutral-600">
			<?php echo esc_html( $description ); ?>
		</p>
	<?php endif; ?>

	<?php if ( ! empty( $items ) && is_array( $items ) ) : ?>
		<div class="grid gap-8 md:grid-cols-3">
			<?php foreach ( $items as $item ) : ?>
				<div class="text-left">

					<?php if ( ! empty( $item['image']['url'] ) ) : ?>
						<div class="mb-4 aspect-[4/3] overflow-hidden bg-neutral-100 <?php echo esc_attr( $corner_class ?: 'rounded-[2rem]' ); ?>">
							<img
								src="<?php echo esc_url( $item['image']['url'] ); ?>"
								alt="<?php echo esc_attr( $item['image']['alt'] ?? '' ); ?>"
								class="h-full w-full object-cover"
								loading="lazy"
							>
						</div>
					<?php endif; ?>

					<?php if ( ! empty( $item['title'] ) ) : ?>
						<h3 class="mb-2 text-lg font-bold text-neutral-900">
							<?php echo esc_html( $item['title'] ); ?>
						</h3>
					<?php endif; ?>

					<?php if ( ! empty( $item['description'] ) ) : ?>
						<p class="text-neutral-600">
							<?php echo esc_html( $item['description'] ); ?>
						</p>
					<?php endif; ?>

				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

</section>
