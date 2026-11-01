<?php
/**
 * Cards: Bento Tiles layout (cards_bento-tiles).
 *
 * "Expert Support When You Need It." (3DDX AI Planning, Figma 9123:47336): a
 * badge / heading / lead over four numbered tiles in two rows, wide + narrow
 * then narrow + wide. Tiles come in three styles: a photo with the copy over a
 * dark fade, a white card with its photo on top, and a dark panel with its
 * photo on the right and an optional button.
 *
 * At 1440: a #F9FAFB band with 60px padding; a 736px and a 520px tile, 24px
 * apart, in 463px rows 32px apart; 24px corners; 48px number chips. Below 768
 * the tiles stack; at 768 they stay in two equal columns.
 *
 * @package threeddx
 */

$badge       = get_sub_field( 'badge' );
$heading     = get_sub_field( 'heading' );
$description = get_sub_field( 'description' );
$tiles       = array_values( (array) get_sub_field( 'tiles' ) );
$band        = threeddx_band();
?>

<section class="<?php echo esc_attr( $band['class'] ); ?> bg-neutral-50 font-sans [font-optical-sizing:none]"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 sm:px-6 md:px-10 xl:px-20">

		<?php if ( $badge || $heading || $description ) : ?>
			<div class="flex flex-col items-start gap-4"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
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
					<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-neutral-600"><?php echo esc_html( $description ); ?></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $tiles ) : ?>
			<?php // Three tracks (520, 192, 520 with 24px gaps) give 736 + 520, then 520 + 736. ?>
			<div class="grid gap-6 lg:grid-cols-2 xl:grid-cols-[520fr_192fr_520fr] xl:gap-y-8"<?php echo threeddx_reveal_group( 'card', '', false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php foreach ( $tiles as $index => $tile ) : ?>
					<?php
					$style  = $tile['style'] ?? 'card';
					$number = $index + 1;
					$img    = $tile['image'] ?? null;
					$button = $tile['button'] ?? null;
					$wide   = in_array( $index, array( 0, 3 ), true ) ? ' xl:col-span-2' : '';
					?>

					<?php if ( 'photo' === $style ) : ?>
						<article class="relative flex min-h-[420px] flex-col justify-end gap-4 overflow-hidden rounded-3xl bg-primary-950 p-6 md:p-10 xl:min-h-[460px] xl:self-start<?php echo esc_attr( $wide ); ?>">
							<?php if ( ! empty( $img['url'] ) ) : ?>
								<img src="<?php echo esc_url( $img['url'] ); ?>" alt="<?php echo esc_attr( threeddx_image_alt( $img, $tile['title'] ?? '' ) ); ?>" class="absolute inset-0 h-full w-full object-cover" loading="lazy">
							<?php endif; ?>
							<?php // Figma: #032B3C at 50%, clear for the top 30%. ?>
							<span class="absolute inset-0 bg-[linear-gradient(180deg,rgba(3,43,60,0)_30%,rgba(3,43,60,0.5)_100%)]" aria-hidden="true"></span>
							<span class="relative flex h-12 w-12 items-center justify-center rounded-full bg-white text-xl font-bold leading-[1.4] text-primary-950"><?php echo esc_html( $number ); ?></span>
							<?php if ( ! empty( $tile['title'] ) ) : ?>
								<h3 class="relative text-[28px] font-bold leading-[1.1] text-white xl:text-[32px]"><?php echo esc_html( $tile['title'] ); ?></h3>
							<?php endif; ?>
							<?php if ( ! empty( $tile['text'] ) ) : ?>
								<p class="relative text-base font-light leading-[1.4] tracking-[-0.16px] text-white"><?php echo esc_html( $tile['text'] ); ?></p>
							<?php endif; ?>
						</article>

					<?php elseif ( 'split' === $style ) : ?>
						<article class="flex flex-col overflow-hidden rounded-3xl bg-primary-950 xl:flex-row<?php echo esc_attr( $wide ); ?>">
							<div class="flex min-w-0 flex-1 flex-col justify-center gap-4 p-6 md:p-10">
								<span class="flex h-12 w-12 items-center justify-center rounded-full bg-white text-xl font-bold leading-[1.4] text-primary-950"><?php echo esc_html( $number ); ?></span>
								<?php if ( ! empty( $tile['title'] ) ) : ?>
									<h3 class="text-[28px] font-bold leading-[1.1] text-white xl:text-[32px]"><?php echo esc_html( $tile['title'] ); ?></h3>
								<?php endif; ?>
								<?php if ( ! empty( $tile['text'] ) ) : ?>
									<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-white"><?php echo esc_html( $tile['text'] ); ?></p>
								<?php endif; ?>
								<?php if ( ! empty( $button['url'] ) ) : ?>
									<a
										href="<?php echo esc_url( $button['url'] ); ?>"
										target="<?php echo esc_attr( ! empty( $button['target'] ) ? $button['target'] : '_self' ); ?>"
										<?php echo '_blank' === ( $button['target'] ?? '' ) ? 'rel="noopener noreferrer"' : ''; ?>
										class="inline-flex min-h-[46px] items-center justify-center gap-2.5 self-start rounded-full bg-primary-400 px-5 py-3 text-left text-base font-medium leading-[1.4] tracking-[-0.16px] text-white transition-colors duration-300 hover:bg-primary-500"
									>
										<?php echo esc_html( ! empty( $button['title'] ) ? $button['title'] : __( 'Learn More', 'threeddx' ) ); ?>
										<svg class="h-[18px] w-[18px] flex-none" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12m-4.5 4.5L15 9l-4.5-4.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
									</a>
								<?php endif; ?>
							</div>
							<?php if ( ! empty( $img['url'] ) ) : ?>
								<div class="aspect-[16/10] flex-none xl:aspect-auto xl:w-[280px]">
									<img src="<?php echo esc_url( $img['url'] ); ?>" alt="<?php echo esc_attr( threeddx_image_alt( $img, $tile['title'] ?? '' ) ); ?>" class="h-full w-full object-cover" loading="lazy">
								</div>
							<?php endif; ?>
						</article>

					<?php else : ?>
						<article class="flex flex-col overflow-hidden rounded-3xl border border-neutral-200 bg-white<?php echo esc_attr( $wide ); ?>">
							<?php if ( ! empty( $img['url'] ) ) : ?>
								<div class="aspect-[518/252] flex-none">
									<img src="<?php echo esc_url( $img['url'] ); ?>" alt="<?php echo esc_attr( threeddx_image_alt( $img, $tile['title'] ?? '' ) ); ?>" class="h-full w-full object-cover" loading="lazy">
								</div>
							<?php endif; ?>
							<div class="flex flex-col gap-3 p-6 md:p-8">
								<span class="flex h-12 w-12 items-center justify-center rounded-full bg-primary-50 text-xl font-bold leading-[1.4] text-primary-700"><?php echo esc_html( $number ); ?></span>
								<?php if ( ! empty( $tile['title'] ) ) : ?>
									<h3 class="text-xl font-bold !leading-[1.2] text-primary-950 md:text-2xl"><?php echo esc_html( $tile['title'] ); ?></h3>
								<?php endif; ?>
								<?php if ( ! empty( $tile['text'] ) ) : ?>
									<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-neutral-600"><?php echo esc_html( $tile['text'] ); ?></p>
								<?php endif; ?>
							</div>
						</article>
					<?php endif; ?>

				<?php endforeach; ?>
			</div>
		<?php endif; ?>

	</div>
</section>
