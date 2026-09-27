<?php
/**
 * Workflow: Clinical Validation layout (workflow_clinical-validation).
 *
 * Light-cyan panel (Figma "Fine-Tuning Content"): heading, intro copy and a
 * vertical icon timeline on the left; image, quote card and CTA in a 560px
 * column on the right.
 *
 * @package threeddx
 */

$title        = get_sub_field( 'title' );
$description  = get_sub_field( 'description' );
$list_intro   = get_sub_field( 'list_intro' );
$items        = get_sub_field( 'items' );
$image        = get_sub_field( 'image' );
$quote        = get_sub_field( 'quote' );
$button       = get_sub_field( 'button' );
$corner_class = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );
?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 lg:px-20 font-sans">
	<div class="overflow-hidden rounded-[32px] border border-primary-300 bg-primary-50 p-6 md:p-16 <?php echo esc_attr( $corner_class ); ?>">
		<div class="flex flex-col gap-10 lg:flex-row lg:items-start lg:justify-between lg:gap-8">

			<!-- Text + Review Timeline -->
			<div class="min-w-0 flex-1 text-left">
				<div class="space-y-4 lg:max-w-[449px]">
					<?php if ( ! empty( $title ) ) : ?>
						<h2 class="text-3xl font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[48px]">
							<?php echo wp_kses_post( $title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</h2>
					<?php endif; ?>

					<?php if ( ! empty( $description ) || ! empty( $list_intro ) ) : ?>
						<div class="space-y-7 text-[18px] font-medium leading-[1.4] text-[#4D4D4D] md:text-xl">
							<?php if ( ! empty( $description ) ) : ?>
								<p><?php echo esc_html( $description ); ?></p>
							<?php endif; ?>
							<?php if ( ! empty( $list_intro ) ) : ?>
								<p><?php echo esc_html( $list_intro ); ?></p>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>

				<?php if ( ! empty( $items ) ) : ?>
					<ul class="mt-10 p-2.5 lg:max-w-[525px]"<?php echo threeddx_reveal_group( 'step' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
						<?php foreach ( $items as $index => $item ) :
							$is_last = $index === count( $items ) - 1;
						?>
							<li class="flex items-start gap-[22px]">
								<span class="flex flex-none flex-col items-center self-stretch">
									<span class="flex h-11 w-11 items-center justify-center overflow-hidden rounded-full">
										<?php if ( ! empty( $item['icon'] ) ) : ?>
											<img
												src="<?php echo esc_url( $item['icon']['url'] ); ?>"
												alt="<?php echo esc_attr( $item['icon']['alt'] ); ?>"
												class="h-11 w-11 object-contain"
												loading="lazy"
											/>
										<?php endif; ?>
									</span>
									<?php if ( ! $is_last ) : ?>
										<?php // 47px connector track with 6px inset top and bottom, orange fading to 15%. ?>
										<span class="flex min-h-[47px] flex-1 py-1.5" aria-hidden="true">
											<span class="w-0.5 bg-gradient-to-b from-secondary-500 to-secondary-500/15"></span>
										</span>
									<?php endif; ?>
								</span>

								<p class="min-w-0 flex-1 pt-1.5 text-[18px] font-medium leading-[1.4] text-[#4D4D4D] md:text-xl <?php echo $is_last ? '' : 'pb-8'; ?>">
									<?php echo esc_html( $item['text'] ); ?>
								</p>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>

			<!-- Image + Quote + CTA -->
			<div class="flex flex-col gap-6 lg:w-[560px] lg:flex-none">
				<?php if ( ! empty( $image ) ) : ?>
					<div class="relative overflow-hidden rounded-2xl">
						<img
							src="<?php echo esc_url( $image['url'] ); ?>"
							alt="<?php echo esc_attr( $image['alt'] ?: wp_strip_all_tags( (string) $title ) ); ?>"
							class="aspect-[546/518] w-full object-cover"
							loading="lazy"
						/>
						<?php // Figma fades the photo's lower edge into the panel colour. ?>
						<div class="pointer-events-none absolute inset-x-0 bottom-0 h-[141px] bg-gradient-to-b from-[rgba(237,238,241,0.32)] via-[#EEF3F8] via-50% to-primary-50 mix-blend-multiply" aria-hidden="true"></div>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $quote ) ) : ?>
					<div class="relative flex items-start gap-2 rounded-[20px] border border-white/[0.08] bg-white/30 p-[25px] shadow-[0_4px_24px_rgba(3,43,60,0.06)] backdrop-blur-[4px]">
						<span class="h-[23px] w-[27px] flex-none select-none font-display text-[80px] leading-[48px] text-secondary-500" aria-hidden="true">&ldquo;</span>
						<p class="flex-1 text-center text-[18px] font-medium leading-[1.4] text-neutral-900 md:text-xl">
							<?php
							$comma_pos = strpos( $quote, ',' );
							if ( false !== $comma_pos ) {
								echo esc_html( substr( $quote, 0, $comma_pos + 1 ) ) . '<br>' . esc_html( trim( substr( $quote, $comma_pos + 1 ) ) );
							} else {
								echo esc_html( $quote );
							}
							?>
						</p>
						<span class="h-[23px] w-[27px] flex-none select-none font-display text-[80px] leading-[48px] text-secondary-500" aria-hidden="true">&rdquo;</span>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $button['url'] ) ) : ?>
					<a
						href="<?php echo esc_url( $button['url'] ); ?>"
						target="<?php echo esc_attr( $button['target'] ?: '_self' ); ?>"
						class="flex h-[46px] items-center justify-center gap-2.5 rounded-lg bg-secondary-500 px-5 text-base font-medium leading-[1.4] tracking-[-0.16px] text-white transition-colors duration-300 hover:bg-secondary-600 hover:shadow-lg"
					>
						<?php echo esc_html( $button['title'] ?: 'Book a Fine-Tuning Session' ); ?>
						<svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
							<path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
						</svg>
					</a>
				<?php endif; ?>
			</div>

		</div>
	</div>
</section>
