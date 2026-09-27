<?php
/**
 * Cards: Advanced Two-Sided layout (advanced_two_column).
 *
 * @package threeddx
 */

$badge            = get_sub_field( 'badge_adv_card' );
$heading          = get_sub_field( 'heading_adv_card' );
$description      = get_sub_field( 'description_adv_card' );
$timeline         = get_sub_field( 'timeline_adv_card' );
$image            = get_sub_field( 'image_adv_card' );
$right_description = get_sub_field( 'right_description_adv_card' );
$button           = get_sub_field( 'button_adv_card' );
$corner_class     = threeddx_corner_class( get_sub_field( 'corner_rounding_adv_card' ) );
?>

<section class="overflow-hidden px-6 md:px-16 xl:px-20 <?php echo esc_attr( $corner_class ); ?>">
	<div class="mx-auto max-w-7xl">
		<div class="grid gap-10 lg:grid-cols-[1.05fr_0.95fr] lg:items-start">
			<div class="space-y-6">
				<?php if ( $badge ) : ?>
					<span class="inline-block rounded-full border border-neutral-300 px-3 py-1 text-caption text-neutral-700"><?php echo esc_html( $badge ); ?></span>
				<?php endif; ?>

				<?php if ( $heading ) : ?>
					<h2 class="font-display uppercase text-h1 md:text-lg"><?php echo esc_html( $heading ); ?></h2>
				<?php endif; ?>

				<?php if ( $description ) : ?>
					<div class="max-w-2xl text-paragraph text-neutral-700">
						<?php echo wp_kses_post( wpautop( $description ) ); ?>
					</div>
				<?php endif; ?>

				<?php if ( $timeline ) : ?>
					<div class="space-y-4 border-l border-neutral-200 pl-5"<?php echo threeddx_reveal_group( 'step' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
						<?php foreach ( $timeline as $item ) : ?>
							<div class="relative">
								<span class="absolute -left-[1.35rem] top-2 h-3 w-3 rounded-full bg-primary-500"></span>
								<div class="space-y-1">
									<?php if ( ! empty( $item['title_adv_card_timeline'] ) ) : ?>
										<h3 class="font-display text-lg uppercase text-neutral-900">
											<?php echo esc_html( $item['title_adv_card_timeline'] ); ?>
										</h3>
									<?php endif; ?>
									<?php if ( ! empty( $item['description_adv_card_timeline'] ) ) : ?>
										<p class="text-sm leading-7 text-neutral-600">
											<?php echo esc_html( $item['description_adv_card_timeline'] ); ?>
										</p>
									<?php endif; ?>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<?php if ( $button ) : ?>
					<div class="mt-6"><?php threeddx_button( $button ); ?></div>
				<?php endif; ?>
			</div>

			<div class="space-y-6">
				<?php if ( $image ) : ?>
					<?php $image_alt = ! empty( $image['alt'] ) ? $image['alt'] : $heading; ?>
					<div class="overflow-hidden rounded-[32px] bg-neutral-100">
						<img
							src="<?php echo esc_url( $image['url'] ); ?>"
							alt="<?php echo esc_attr( $image_alt ); ?>"
							class="h-full min-h-[420px] w-full object-cover"
							loading="lazy"
						>
					</div>
				<?php endif; ?>

				<?php if ( $right_description ) : ?>
					<div class="text-paragraph text-neutral-700">
						<?php echo wp_kses_post( wpautop( $right_description ) ); ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
