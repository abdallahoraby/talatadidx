<?php
/**
 * Workflow: Column Cards layout (workflow_column-cards).
 *
 * "How Chairside Assistance Fits Into Your Workflow" — a dark panel with a
 * centered badge + heading, and a row of equal-width cards (title, subtitle,
 * image, description) beneath it.
 *
 * Figma (3157:28564, at 1440px): a black 1280px card, 32px radius, 64px
 * padding, 40px from heading to cards. The dotted wave (the Background Image,
 * or the theme's own) fills the top 419px at 60% opacity, and three blurred
 * #0A91B0 ellipses (934x1030, 365px blur) sit below-left, below-right and
 * above, so the card reads dark teal, brighter towards the bottom. Cards are
 * 32px apart and share one height: white 4% glass, 1px white 8% border, 32px
 * radius, 41px inset, 24px between title block, image (270:190, 16px radius)
 * and text (paragraphs follow on without a gap, as in Figma).
 *
 * @package threeddx
 */

$badge            = get_sub_field( 'badge' );
$heading          = get_sub_field( 'heading' );
$background_image = get_sub_field( 'background_image' );
$cards            = get_sub_field( 'cards' );
$corner_class     = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );

$wave_url = ! empty( $background_image['url'] ) ? $background_image['url'] : get_theme_file_uri( 'assets/images/guides-dot-wave.png' );
$glow     = 'pointer-events-none absolute h-[1030px] w-[934px] -translate-x-1/2 rounded-[50%] bg-[#0A91B0] [filter:blur(365px)]';
?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 xl:px-20 font-sans [font-optical-sizing:none]">
	<div class="relative isolate overflow-hidden bg-black px-6 py-12 text-center md:p-10 xl:p-16 <?php echo esc_attr( $corner_class ?: 'rounded-[32px]' ); ?>">

		<div class="pointer-events-none absolute inset-0 -z-10" aria-hidden="true">
			<img src="<?php echo esc_url( $wave_url ); ?>" alt="" class="absolute inset-x-0 top-0 h-[419px] w-full object-cover opacity-60" loading="lazy">
			<div class="<?php echo esc_attr( $glow ); ?> left-[calc(50%-454px)] top-[618px]"></div>
			<div class="<?php echo esc_attr( $glow ); ?> left-[calc(50%+794px)] top-[614px]"></div>
			<div class="<?php echo esc_attr( $glow ); ?> left-1/2 top-[-604px]"></div>
		</div>

		<?php if ( $badge ) : ?>
			<span class="mb-4 inline-flex items-center rounded-[40px] border border-white/[0.12] bg-white/[0.08] px-[13px] py-[9px] text-base font-medium leading-[1.4] tracking-[-0.16px] text-white backdrop-blur-md">
				<?php echo esc_html( $badge ); ?>
			</span>
		<?php endif; ?>

		<?php if ( $heading ) : ?>
			<h2 class="mx-auto mb-10 max-w-[936px] text-3xl font-bold !leading-[1.2] tracking-[-0.03em] text-white md:text-[48px]">
				<?php echo nl2br( wp_kses_post( trim( $heading ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</h2>
		<?php endif; ?>

		<?php if ( ! empty( $cards ) && is_array( $cards ) ) : ?>
			<div class="mx-auto grid max-w-[560px] gap-8 text-left min-[1024px]:max-w-none min-[1024px]:grid-cols-3"<?php echo threeddx_reveal_group( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php foreach ( $cards as $card ) : ?>
					<div class="flex flex-col gap-6 rounded-[32px] border border-white/[0.08] bg-white/[0.04] p-6 md:p-10">

						<?php if ( ! empty( $card['title'] ) || ! empty( $card['subtitle'] ) ) : ?>
							<?php // Batch 1 Figma (8630:8695): the 32px title and its 16px subtitle share one text box 45-51px tall, so on desktop the title sits on a 26.6px line (photo 24px below at Figma y); a card without a subtitle keeps the same 49px box so the photos line up. ?>
							<div<?php echo empty( $card['subtitle'] ) ? ' class="md:min-h-[49px]"' : ''; ?>>
								<?php if ( ! empty( $card['title'] ) ) : ?>
									<h3 class="text-2xl font-bold leading-[1.1] text-primary-500 md:text-[32px] md:leading-[26.6px] xl:whitespace-nowrap">
										<?php echo esc_html( trim( $card['title'] ) ); ?>
									</h3>
								<?php endif; ?>

								<?php if ( ! empty( $card['subtitle'] ) ) : ?>
									<p class="text-base font-medium leading-[1.4] tracking-[-0.16px] text-primary-500">
										<?php echo esc_html( $card['subtitle'] ); ?>
									</p>
								<?php endif; ?>
							</div>
						<?php endif; ?>

						<?php if ( ! empty( $card['image']['url'] ) ) : ?>
							<div class="aspect-[270/190] overflow-hidden rounded-2xl bg-neutral-100">
								<img
									src="<?php echo esc_url( $card['image']['url'] ); ?>"
									alt="<?php echo esc_attr( threeddx_image_alt( $card['image'], $card['title'] ?? '' ) ); ?>"
									class="h-full w-full object-cover"
									loading="lazy"
								>
							</div>
						<?php endif; ?>

						<?php if ( ! empty( $card['description'] ) ) :
							$paragraphs = preg_split( '/\r\n\s*\r\n|\n\s*\n/', trim( $card['description'] ) );
						?>
							<div class="text-base font-medium leading-[1.4] tracking-[-0.16px] text-white">
								<?php foreach ( $paragraphs as $paragraph ) :
									$paragraph = trim( $paragraph );
									if ( '' === $paragraph ) {
										continue;
									}
								?>
									<p><?php echo esc_html( $paragraph ); ?></p>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>

					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

	</div>
</section>
