<?php
/**
 * Workflow: Image + Text + Steps
 *
 * @package threeddx
 */

$badge = get_sub_field( 'image_text_steps_badge' );
$header = get_sub_field( 'image_text_steps_header' );
$description = get_sub_field( 'image_text_steps_description' );
$steps = get_sub_field( 'image_text_steps_steps' );
$image = get_sub_field( 'image_text_steps_image' );
$image_description = get_sub_field( 'image_text_steps_image_description' );
$corner_rounding = get_sub_field( 'image_text_steps_corner_rounding' );
$rounded_class = $corner_rounding ? 'rounded-' . $corner_rounding : 'rounded-none';
?>

<section class="relative overflow-hidden bg-white/95 px-6 py-16 sm:px-8 xl:px-20 <?php echo esc_attr( $rounded_class ); ?>">
	<div class="mx-auto flex max-w-7xl flex-col gap-10 lg:flex-row lg:items-start lg:gap-16">
		<div class="w-full lg:w-1/2">
			<?php if ( $badge ) : ?>
				<p class="mb-4 inline-flex rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-sm font-semibold uppercase tracking-[0.2em] text-slate-700">
					<?php echo esc_html( $badge ); ?>
				</p>
			<?php endif; ?>

			<?php if ( $header ) : ?>
				<h2 class="mb-4 text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">
					<?php echo esc_html( $header ); ?>
				</h2>
			<?php endif; ?>

			<?php if ( $description ) : ?>
				<div class="mb-8 max-w-xl text-lg leading-8 text-slate-600">
					<?php echo wp_kses_post( wpautop( $description ) ); ?>
				</div>
			<?php endif; ?>

			<?php if ( $steps ) : ?>
				<div class="space-y-4"<?php echo threeddx_reveal_group( 'step', '', true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<?php foreach ( $steps as $index => $step ) : ?>
						<div class="flex gap-4 rounded-2xl border border-slate-200 bg-slate-50 p-4">
							<div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-slate-900 text-sm font-semibold text-white">
								<?php echo esc_html( $index + 1 ); ?>
							</div>
							<div>
								<?php if ( ! empty( $step['image_text_steps_step_title'] ) ) : ?>
									<h3 class="text-lg font-semibold text-slate-900">
										<?php echo esc_html( $step['image_text_steps_step_title'] ); ?>
									</h3>
								<?php endif; ?>
								<?php if ( ! empty( $step['image_text_steps_step_description'] ) ) : ?>
									<p class="mt-1 text-sm leading-7 text-slate-600">
										<?php echo esc_html( $step['description'] ); ?>
									</p>
								<?php endif; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<div class="w-full lg:w-1/2">
			<?php if ( $image ) : ?>
				<div class="overflow-hidden rounded-[2rem] border border-slate-200 bg-slate-100 shadow-lg">
					<img
						src="<?php echo esc_url( $image['url'] ); ?>"
						alt="<?php echo esc_attr( $image['alt'] ); ?>"
						class="h-full w-full object-cover"
						loading="lazy"
					/>
				</div>
			<?php endif; ?>

			<?php if ( $image_description ) : ?>
				<p class="mt-6 text-lg leading-8 text-slate-600">
					<?php echo esc_html( $image_description ); ?>
				</p>
			<?php endif; ?>
		</div>
	</div>
</section>
