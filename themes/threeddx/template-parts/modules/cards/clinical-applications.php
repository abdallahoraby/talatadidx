<?php
/**
 * Cards: Clinical Applications layout (cards_clinical-applications).
 *
 * "Built for Modern Full-Arch Treatment" — a light-blue card (with an
 * optional background pattern image) holding a badge/heading/description
 * and an applications checklist on the left, and a large image plus two
 * smaller images on the right.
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
?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 lg:px-16 py-16 font-sans">
	<div
		class="overflow-hidden rounded-[2.5rem] bg-primary-50 bg-cover bg-center p-6 md:p-16 <?php echo esc_attr( $corner_class ); ?>"
		<?php if ( $bg_url ) : ?>
			style="background-image: url('<?php echo esc_url( $bg_url ); ?>');"
		<?php endif; ?>
	>
		<div class="grid gap-10 lg:grid-cols-2 lg:items-start lg:gap-16">

			<!-- Text + Applications Checklist -->
			<div class="text-left">

				<?php if ( $badge ) : ?>
					<span class="inline-flex items-center rounded-full border border-primary-200 bg-white px-4 py-1.5 text-sm font-medium text-primary-500">
						<?php echo esc_html( $badge ); ?>
					</span>
				<?php endif; ?>

				<?php if ( $heading ) : ?>
					<h2 class="mt-4 mb-4 text-3xl font-bold leading-tight text-neutral-900 md:text-4xl lg:text-5xl">
						<?php echo $heading; ?>
					</h2>
				<?php endif; ?>

				<?php if ( $description ) : ?>
					<p class="mb-6 text-neutral-600">
						<?php echo esc_html( $description ); ?>
					</p>
				<?php endif; ?>

				<?php if ( $list_heading ) : ?>
					<p class="mb-4 text-xl font-bold text-neutral-900">
						<?php echo esc_html( $list_heading ); ?>
					</p>
				<?php endif; ?>

				<?php if ( ! empty( $items ) && is_array( $items ) ) : ?>
					<ul class="space-y-4">
						<?php foreach ( $items as $item ) : ?>
							<li class="flex gap-3">
								<span class="mt-0.5 flex h-5 w-5 flex-none items-center justify-center rounded-full border border-primary-500">
									<svg class="h-3 w-3 text-primary-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
										<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
									</svg>
								</span>
								<span class="">
									<?php echo esc_html( $item['text'] ?? '' ); ?>
								</span>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>

			</div>

			<!-- Image Grid -->
			<div>
				<?php if ( ! empty( $image_main['url'] ) ) : ?>
					<div class="mb-4 overflow-hidden rounded-3xl bg-neutral-100">
						<img
							src="<?php echo esc_url( $image_main['url'] ); ?>"
							alt="<?php echo esc_attr( $image_main['alt'] ?? '' ); ?>"
							class="h-[260px] w-full object-cover md:h-[220px]"
							loading="lazy"
						>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $image_secondary_1['url'] ) || ! empty( $image_secondary_2['url'] ) ) : ?>
					<div class="grid grid-cols-2 gap-4">
						<?php if ( ! empty( $image_secondary_1['url'] ) ) : ?>
							<div class="overflow-hidden rounded-3xl bg-neutral-100 border border-primary-200">
								<img
									src="<?php echo esc_url( $image_secondary_1['url'] ); ?>"
									alt="<?php echo esc_attr( $image_secondary_1['alt'] ?? '' ); ?>"
									class="h-[180px] w-full object-cover md:h-[220px]"
									loading="lazy"
								>
							</div>
						<?php endif; ?>

						<?php if ( ! empty( $image_secondary_2['url'] ) ) : ?>
							<div class="overflow-hidden rounded-3xl bg-neutral-100 border border-primary-200">
								<img
									src="<?php echo esc_url( $image_secondary_2['url'] ); ?>"
									alt="<?php echo esc_attr( $image_secondary_2['alt'] ?? '' ); ?>"
									class="h-[180px] w-full object-cover md:h-[220px]"
									loading="lazy"
								>
							</div>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>

		</div>
	</div>
</section>
