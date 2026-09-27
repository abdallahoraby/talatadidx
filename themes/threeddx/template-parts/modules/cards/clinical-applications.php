<?php
/**
 * Cards: Clinical Applications layout (cards_clinical-applications).
 *
 * "Built for Modern Full-Arch Treatment" — a light-blue card (with an
 * optional background pattern image) holding a badge/heading/description
 * and an applications checklist on the left, and a large image plus two
 * smaller images on the right.
 *
 * Sizes follow the Figma frame (measured at 1440px): 80px card padding, 64px
 * between the two columns, 20px between images. The images are never cropped
 * or stretched: each keeps its own proportions, and the two smaller ones share
 * a row at the same height, each taking the width its shape needs.
 *
 * @package threeddx
 */

$background_image = get_sub_field( 'background_image' );
$badge             = get_sub_field( 'badge' );
$heading           = get_sub_field( 'heading' );
$description       = get_sub_field( 'description' );
$list_heading      = get_sub_field( 'list_heading' );
$items             = get_sub_field( 'items' );
$image_main        = get_sub_field( 'image_main' );
$image_secondary_1 = get_sub_field( 'image_secondary_1' );
$image_secondary_2 = get_sub_field( 'image_secondary_2' );
$corner_class      = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );

$bg_url = ! empty( $background_image['url'] ) ? $background_image['url'] : null;

/**
 * Width / height of an ACF image array, so a row of images can be sized by
 * shape. Falls back to 4:3 if the size isn't known.
 *
 * @param array $image ACF image array.
 * @return float
 */
$image_ratio = static function ( $image ) {
	return ( ! empty( $image['width'] ) && ! empty( $image['height'] ) ) ? round( $image['width'] / $image['height'], 4 ) : 1.3333;
};

// Width/height attributes reserve the right space before the image loads.
$image_size_attrs = static function ( $image ) {
	return ( ! empty( $image['width'] ) && ! empty( $image['height'] ) )
		? ' width="' . (int) $image['width'] . '" height="' . (int) $image['height'] . '"'
		: '';
};

$secondary_images = array_filter( array( $image_secondary_1, $image_secondary_2 ), static function ( $image ) {
	return ! empty( $image['url'] );
} );
?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 lg:px-20 font-sans">
	<div
		class="overflow-hidden border border-primary-200 bg-primary-50 bg-cover p-6 md:p-20 <?php echo esc_attr( $corner_class ?: threeddx_corner_class( 'all' ) ); ?>"
		<?php if ( $bg_url ) : ?>
			style="background-image: url('<?php echo esc_url( $bg_url ); ?>');"
		<?php endif; ?>
	>
		<?php // Figma: text column 720, images column 640, 64 between (9fr / 8fr). ?>
		<div class="grid gap-10 lg:grid-cols-[minmax(0,9fr)_minmax(0,8fr)] lg:items-start lg:gap-16">

			<!-- Text + Applications Checklist -->
			<div class="text-left">

				<?php if ( $badge ) : ?>
					<span class="inline-flex items-center rounded-full border border-primary-200 bg-white px-6 py-2.5 text-h5 font-medium text-primary-500">
						<?php echo esc_html( $badge ); ?>
					</span>
				<?php endif; ?>

				<?php if ( $heading ) : ?>
					<h2 class="mb-4 mt-5 text-3xl font-bold leading-tight text-primary-950 md:text-5xl lg:text-[48px] lg:leading-[1.3]">
						<?php echo $heading; ?>
					</h2>
				<?php endif; ?>

				<?php if ( $description ) : ?>
					<p class="mb-12 text-xl light-text md:text-xl font-medium">
						<?php echo esc_html( $description ); ?>
					</p>
				<?php endif; ?>

				<?php if ( $list_heading ) : ?>
					<p class="mb-8 text-lg font-bold text-neutral-700 md:text-lg">
						<?php echo esc_html( $list_heading ); ?>
					</p>
				<?php endif; ?>

				<?php if ( ! empty( $items ) && is_array( $items ) ) : ?>
					<ul class="space-y-3"<?php echo threeddx_reveal_group( 'point' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
						<?php foreach ( $items as $item ) : ?>
							<li class="flex gap-4">
								<span class="mt-0.5 flex h-6 w-6 flex-none items-center justify-center rounded-full bg-primary-100">
									<svg class="h-3.5 w-3.5 text-primary-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
										<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
									</svg>
								</span>
								<span class="text-base leading-[1.35] text-neutral-900 font-medium md:text-base">
									<?php echo esc_html( $item['text'] ?? '' ); ?>
								</span>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>

			</div>

			<!-- Image Grid: every image shows whole, at its own proportions -->
			<div class="space-y-5">
				<?php if ( ! empty( $image_main['url'] ) ) : ?>
					<div class="overflow-hidden rounded-3xl bg-neutral-100">
						<img
							src="<?php echo esc_url( $image_main['url'] ); ?>"
							alt="<?php echo esc_attr( $image_main['alt'] ?? '' ); ?>"
							<?php echo $image_size_attrs( $image_main ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							class="no-hover-zoom block h-auto w-full"
							loading="lazy"
						>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $secondary_images ) ) : ?>
					<?php // Equal-height row: each item grows in proportion to its width/height, so neither image is cropped or stretched. ?>
					<div class="flex items-start gap-5">
						<?php foreach ( $secondary_images as $image ) : ?>
							<div class="min-w-0 overflow-hidden rounded-3xl border border-primary-200 bg-neutral-100" style="flex: <?php echo esc_attr( $image_ratio( $image ) ); ?> 1 0%">
								<img
									src="<?php echo esc_url( $image['url'] ); ?>"
									alt="<?php echo esc_attr( $image['alt'] ?? '' ); ?>"
									<?php echo $image_size_attrs( $image ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									class="no-hover-zoom block h-auto w-full"
									loading="lazy"
								>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

		</div>
	</div>
</section>

<style>
	.light-text{
		color:#4D4D4D !important;
	}
	</style>
