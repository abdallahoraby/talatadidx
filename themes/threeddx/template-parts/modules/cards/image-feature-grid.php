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

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 lg:px-20 font-sans">

	<?php if ( $badge ) : ?>
		<span class="inline-flex items-center rounded-full border border-primary-200 px-4 py-1.5 text-sm font-medium text-primary-500">
			<?php echo esc_html( $badge ); ?>
		</span>
	<?php endif; ?>

	<?php if ( $heading ) : ?>
		<h2 class="mb-4 mt-4 text-3xl font-bold leading-tight text-neutral-700 md:text-5xl">
			<?php echo $heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</h2>
	<?php endif; ?>

	<?php if ( $description ) : ?>
		<p class="mb-10 max-w-3xl text-xl text-neutral-600 font-medium">
			<?php echo esc_html( $description ); ?>
		</p>
	<?php endif; ?>

	<?php if ( ! empty( $items ) && is_array( $items ) ) : ?>
		<div class="grid gap-8 md:grid-cols-3"<?php echo threeddx_reveal_group( 'card', '', 'face', 320 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php foreach ( $items as $item ) :
				$scale = is_numeric( $item['image_scale'] ?? null ) ? (float) $item['image_scale'] : 1;
			?>
				<div class="group text-left">

					<?php if ( ! empty( $item['image']['url'] ) ) : ?>
						<div class="mb-4 aspect-[4/3] overflow-hidden bg-neutral-100 <?php echo esc_attr( $corner_class ?: 'rounded-[2rem]' ); ?>" data-outline-face>
							<img
								src="<?php echo esc_url( $item['image']['url'] ); ?>"
								alt="<?php echo esc_attr( $item['image']['alt'] ?? '' ); ?>"
								class="h-full w-full object-cover transition-transform duration-500 ease-out card-img-zoom no-hover-zoom"
								style="--img-scale: <?php echo esc_attr( $scale ); ?>;"
								loading="lazy"
							>
						</div>
					<?php endif; ?>

					<?php if ( ! empty( $item['title'] ) ) : ?>
						<h3 class="mb-2 text-xl font-medium text-neutral-900">
							<?php echo esc_html( $item['title'] ); ?>
						</h3>
					<?php endif; ?>

					<?php if ( ! empty( $item['description'] ) ) : ?>
						<p class="text-neutral-600 text-xl desc-light">
							<?php echo esc_html( $item['description'] ); ?>
						</p>
					<?php endif; ?>

				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

</section>

<style>
	.desc-light{
		font-weight: 300;
	}
	.card-img-zoom{
		transform: scale(var(--img-scale, 1));
	}
	.group:hover .card-img-zoom{
		transform: scale(calc(var(--img-scale, 1) + 0.1));
	}
	</style>
