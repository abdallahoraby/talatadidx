<?php
/**
 * Cards: Review Options layout (cards_review-options).
 *
 * "Validate the Plan Before You Commit" (Guided Surgery, Figma 8202:35900):
 * a left-aligned badge / heading / lead, then a photo beside a stack of
 * option cards. Each card has an icon tile, a title and a line of text; a
 * card can add a rule, a labelled checklist and a button under that.
 *
 * At 1440: 48px band padding, 64px under the header, two 628px columns 24px
 * apart, the photo as tall as the cards (24px corners). Cards are 32px
 * padded with 24px corners, "tint" on #F0F9FF, "outline" white with a
 * #E9EAEA border; the stack keeps 24px between cards. Stacked below 768.
 *
 * @package threeddx
 */

$badge       = get_sub_field( 'badge' );
$heading     = get_sub_field( 'heading' );
$description = get_sub_field( 'description' );
$image       = get_sub_field( 'image' );
$options     = get_sub_field( 'options' );
$band        = threeddx_band();

$check = '<svg class="h-3 w-3" viewBox="0 0 12 12" fill="none" aria-hidden="true"><path d="M10 3 4.5 8.5 2 6" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>';
?>

<section class="<?php echo esc_attr( $band['class'] ); ?> mx-auto max-w-7xl px-4 font-sans [font-optical-sizing:none] sm:px-6 md:px-10 xl:px-20"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

	<?php if ( $badge || $heading || $description ) : ?>
		<div class="mb-10 flex flex-col items-start gap-4 xl:mb-16"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php if ( $badge ) : ?>
				<span class="inline-flex items-center rounded-[40px] border border-primary-500/30 px-[11px] py-[7px] text-base font-medium leading-[1.4] tracking-[-0.16px] text-primary-500">
					<?php echo esc_html( $badge ); ?>
				</span>
			<?php endif; ?>
			<?php if ( $heading ) : ?>
				<h2 class="text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[40px] xl:text-[48px]">
					<?php echo wp_kses_post( $heading ); ?>
				</h2>
			<?php endif; ?>
			<?php if ( $description ) : ?>
				<div class="max-w-[720px] text-base font-light leading-[1.4] tracking-[-0.16px] text-neutral-600">
					<?php echo threeddx_paragraphs( $description ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<div class="grid gap-6 lg:grid-cols-2">

		<?php if ( ! empty( $image['url'] ) ) : ?>
			<div class="aspect-[628/661] overflow-hidden rounded-3xl bg-neutral-100 lg:aspect-auto lg:h-full"<?php echo threeddx_motion( array( 'scale' => 0.96, 'duration' => 850 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<img
					src="<?php echo esc_url( $image['url'] ); ?>"
					alt="<?php echo esc_attr( threeddx_image_alt( $image, $heading ) ); ?>"
					class="h-full w-full object-cover"
					loading="lazy"
				>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $options ) && is_array( $options ) ) : ?>
			<div class="flex flex-col gap-6"<?php echo threeddx_reveal_group( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php foreach ( $options as $option ) : ?>
					<?php
					$tint   = 'tint' === ( $option['style'] ?? 'outline' );
					$points = array_filter( (array) ( $option['points'] ?? array() ), fn( $p ) => ! empty( $p['text'] ) );
					$button = $option['button'] ?? null;
					?>
					<article class="flex flex-col gap-6 rounded-3xl p-6 md:p-8 <?php echo $tint ? 'bg-primary-50' : 'border border-neutral-200 bg-white md:p-[31px]'; ?>">

						<div class="flex gap-4 md:gap-6">
							<?php if ( ! empty( $option['icon']['url'] ) ) : ?>
								<span class="flex h-[54px] w-[54px] flex-none items-center justify-center rounded-2xl border border-[#F3F4F6] bg-white">
									<img src="<?php echo esc_url( $option['icon']['url'] ); ?>" alt="" class="h-6 w-6" loading="lazy">
								</span>
							<?php endif; ?>
							<div class="flex flex-col gap-2">
								<?php if ( ! empty( $option['title'] ) ) : ?>
									<h3 class="text-xl font-bold !leading-[1.2] text-primary-950 md:text-2xl"><?php echo esc_html( $option['title'] ); ?></h3>
								<?php endif; ?>
								<?php if ( ! empty( $option['text'] ) ) : ?>
									<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-neutral-600"><?php echo esc_html( $option['text'] ); ?></p>
								<?php endif; ?>
							</div>
						</div>

						<?php if ( ! empty( $option['list_heading'] ) || $points ) : ?>
							<div class="flex flex-col gap-4 border-t border-neutral-200 pt-6">
								<?php if ( ! empty( $option['list_heading'] ) ) : ?>
									<p class="text-base font-bold leading-[1.4] tracking-[-0.16px] text-primary-950"><?php echo esc_html( $option['list_heading'] ); ?></p>
								<?php endif; ?>
								<?php if ( $points ) : ?>
									<ul class="flex flex-col gap-3">
										<?php foreach ( $points as $point ) : ?>
											<li class="flex gap-3">
												<span class="flex h-7 flex-none items-center">
													<span class="flex h-5 w-5 items-center justify-center rounded-[10px] bg-primary-500/[0.18] text-primary-500"><?php echo $check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
												</span>
												<span class="py-[3px] text-base font-medium leading-[1.4] tracking-[-0.16px] text-primary-950"><?php echo esc_html( $point['text'] ); ?></span>
											</li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>
							</div>
						<?php endif; ?>

						<?php if ( ! empty( $button['url'] ) ) : ?>
							<a
								href="<?php echo esc_url( $button['url'] ); ?>"
								target="<?php echo esc_attr( ! empty( $button['target'] ) ? $button['target'] : '_self' ); ?>"
								<?php echo '_blank' === ( $button['target'] ?? '' ) ? 'rel="noopener noreferrer"' : ''; ?>
								class="inline-flex min-h-[46px] items-center justify-center gap-2.5 self-start rounded-full bg-primary-500 px-5 py-3 text-left text-base font-medium leading-[1.4] tracking-[-0.16px] text-white transition-colors duration-300 hover:bg-primary-600 hover:shadow-lg"
							>
								<?php echo esc_html( ! empty( $button['title'] ) ? $button['title'] : __( 'Learn More', 'threeddx' ) ); ?>
								<svg class="h-[18px] w-[18px] flex-none" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12m-4.5 4.5L15 9l-4.5-4.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
							</a>
						<?php endif; ?>

					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

	</div>
</section>
