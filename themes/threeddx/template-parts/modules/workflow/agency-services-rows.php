<?php
/**
 * Workflow: Agency Services, "Alternating Rows" layout.
 *
 * All-on-X hub (Figma 7671:14182): heading and description side by side, then
 * one row per card -- photo on one half, icon + title + description + button
 * on the other, swapping sides every row -- then the CTA as a full-width photo
 * banner. Included from agency-services.php, which has already read the
 * fields into its variables; not a layout of its own.
 *
 * Phones stack each row photo-first. From 768 the rows sit side by side;
 * exact Figma sizes (60px intro margins, 80px row margins, 32/24 type) at 1440.
 *
 * @package threeddx
 */

$row_button_label = get_sub_field( 'row_button_label' );
$row_button_label = $row_button_label ? $row_button_label : __( 'Explore more', 'threeddx' );
?>

<?php // Figma (Batch 1, 8630:9995): the whole block sits on a #F9FAFB panel straight under the hero, 60px of it above the intro and 80px below the CTA; the footer follows with no gap (see _agency-services.scss). ?>
<section class="agency-services agency-services--rows bg-[#F9FAFB] pb-10 pt-10 font-sans md:pb-20 xl:pt-[60px]">

	<?php if ( $heading || $description ) : ?>
		<?php // Figma: 60px side margins (vs 80 for the rows), heading 574 wide, description 669 wide, pushed apart. ?>
		<div class="mx-auto flex max-w-[1440px] flex-col gap-4 px-4 md:flex-row md:items-start md:justify-between md:gap-10 md:px-8 xl:px-[60px]"<?php echo threeddx_reveal_group( 'step' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php if ( $heading ) : ?>
				<h2 class="agency-rows__heading shrink-0 text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:w-[42%] md:text-[40px] xl:w-[574px] xl:text-[48px] xl:tracking-[-1.44px]">
					<?php echo wp_kses_post( $heading ); ?>
				</h2>
			<?php endif; ?>
			<?php if ( $description ) : ?>
				<p class="text-lg font-medium leading-[1.4] text-[#4D4D4D] md:max-w-[669px] md:text-xl md:leading-[1.4]">
					<?php echo esc_html( trim( $description ) ); ?>
				</p>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<?php if ( ! empty( $cards ) ) : ?>
		<?php // Figma: 78px under the intro, rows 1280 wide (80px margins) with 10px between them. ?>
		<div class="mx-auto mt-10 flex max-w-[1440px] flex-col gap-10 px-4 md:gap-[10px] md:px-8 xl:mt-[78px] xl:px-20">
			<?php foreach ( array_values( $cards ) as $index => $card ) : ?>
				<?php
				$link      = ! empty( $card['link']['url'] ) ? $card['link'] : null;
				$image_url = ! empty( $card['image']['url'] ) ? $card['image']['url'] : '';
				$icon      = ! empty( $card['icon']['url'] ) ? $card['icon'] : null;
				// Rows 1, 3, 5 have the photo on the left; 2 and 4 on the right.
				$photo_right = 1 === $index % 2;
				?>
				<article class="agency-row grid items-center gap-6 md:grid-cols-2 md:gap-0"<?php echo threeddx_reveal_group( 'step' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

					<div class="agency-row__media relative aspect-[640/443] overflow-hidden rounded-2xl bg-neutral-200<?php echo $photo_right ? ' md:order-2' : ''; ?>">
						<?php if ( $image_url ) : ?>
							<img
								src="<?php echo esc_url( $image_url ); ?>"
								alt="<?php echo esc_attr( ! empty( $card['image']['alt'] ) ? $card['image']['alt'] : '' ); ?>"
								class="absolute inset-0 h-full w-full object-cover"
								loading="lazy"
							>
						<?php endif; ?>
					</div>

					<div class="flex flex-col items-start gap-6 md:p-6 lg:p-8 xl:p-10<?php echo $photo_right ? ' md:order-1' : ''; ?>">
						<div class="flex w-full flex-col items-start gap-4">
							<?php if ( $icon ) : ?>
								<img
									src="<?php echo esc_url( $icon['url'] ); ?>"
									alt=""
									width="110"
									height="110"
									class="h-20 w-20 shrink-0 xl:h-[110px] xl:w-[110px]"
									loading="lazy"
								>
							<?php endif; ?>
							<?php if ( ! empty( $card['title'] ) ) : ?>
								<h3 class="text-2xl font-bold leading-[1.1] text-primary-950 md:text-[28px] xl:text-[32px]">
									<?php echo esc_html( $card['title'] ); ?>
								</h3>
							<?php endif; ?>
							<?php if ( ! empty( $card['description'] ) ) : ?>
								<p class="text-lg font-medium leading-[1.4] text-[#56666E] md:text-xl xl:text-[24px] xl:leading-[1.4]">
									<?php echo esc_html( trim( $card['description'] ) ); ?>
								</p>
							<?php endif; ?>
						</div>

						<?php if ( $link ) : ?>
							<a
								href="<?php echo esc_url( $link['url'] ); ?>"
								target="<?php echo esc_attr( ! empty( $link['target'] ) ? $link['target'] : '_self' ); ?>"
								<?php echo '_blank' === ( $link['target'] ?? '' ) ? 'rel="noopener noreferrer"' : ''; ?>
								class="inline-flex h-[46px] items-center justify-center rounded-full bg-secondary-500 px-5 text-base font-medium leading-[1.4] tracking-[-0.16px] text-white transition-colors duration-300 hover:bg-secondary-600 hover:shadow-lg"
								<?php if ( ! empty( $card['title'] ) ) : ?>
									aria-label="<?php echo esc_attr( $row_button_label . ': ' . $card['title'] ); ?>"
								<?php endif; ?>
							>
								<?php echo esc_html( $row_button_label ); ?>
							</a>
						<?php endif; ?>
					</div>

				</article>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<?php if ( $cta_heading || $cta_bg_url ) : ?>
		<?php // Figma: 68px under the rows block (78 under the last row, the block has 10px padding), 1280 × 413 banner with 32px corners, copy 759 wide. Figma's content is 16px taller than 413 minus its 49px paddings, so it stays centred at a fixed 413. ?>
		<div class="mx-auto mt-10 max-w-[1440px] px-4 md:px-8 xl:mt-[78px] xl:px-20">
			<div
				class="relative flex flex-col items-center justify-center gap-10 overflow-hidden rounded-[32px] bg-primary-950 bg-cover bg-center px-6 py-12 text-center md:px-20 md:py-[49px] xl:h-[413px] xl:py-0"
				<?php if ( $cta_bg_url ) : ?>
					style="background-image: url('<?php echo esc_url( $cta_bg_url ); ?>');"
				<?php endif; ?>
			>
				<div class="flex w-full max-w-[759px] flex-col items-center gap-4">
					<?php if ( $cta_badge ) : ?>
						<span class="inline-flex items-center rounded-[40px] border border-white/[0.12] bg-white/[0.08] px-[13px] py-[9px] text-base font-medium leading-[1.4] tracking-[-0.16px] text-white">
							<?php echo esc_html( $cta_badge ); ?>
						</span>
					<?php endif; ?>

					<div class="flex flex-col gap-5">
						<?php if ( $cta_heading ) : ?>
							<h3 class="text-[32px] font-bold leading-[1.2] tracking-[-0.03em] text-white md:text-[40px] xl:text-[48px] xl:tracking-[-1.44px]">
								<?php echo wp_kses_post( $cta_heading ); ?>
							</h3>
						<?php endif; ?>

						<?php if ( $cta_description ) : ?>
							<p class="text-lg font-medium leading-[1.4] text-[#E6E6E6] md:text-xl md:leading-[1.4]">
								<?php echo esc_html( $cta_description ); ?>
							</p>
						<?php endif; ?>
					</div>
				</div>

				<?php if ( ! empty( $cta_button['url'] ) ) : ?>
					<a
						href="<?php echo esc_url( $cta_button['url'] ); ?>"
						target="<?php echo esc_attr( ! empty( $cta_button['target'] ) ? $cta_button['target'] : '_self' ); ?>"
						<?php echo '_blank' === ( $cta_button['target'] ?? '' ) ? 'rel="noopener noreferrer"' : ''; ?>
						class="inline-flex h-[46px] items-center justify-center rounded-full bg-secondary-500 px-5 text-base font-medium leading-[1.4] tracking-[-0.16px] text-white transition-colors duration-300 hover:bg-secondary-600 hover:shadow-lg"
					>
						<?php echo esc_html( ! empty( $cta_button['title'] ) ? $cta_button['title'] : 'Learn More' ); ?>
					</a>
				<?php endif; ?>
			</div>
		</div>
	<?php endif; ?>

</section>
