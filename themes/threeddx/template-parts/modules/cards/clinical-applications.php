<?php
/**
 * Cards: Clinical Applications layout (cards_clinical-applications).
 *
 * "Built for Modern Full-Arch Treatment" — a light-blue card (with an
 * optional background pattern image) holding a badge/heading/description
 * and an applications checklist on the left, and a large image plus two
 * smaller images on the right.
 *
 * Figma (2846:24858, at 1440px): 64px card padding, 32px radius, 1px #BCE7FE
 * border; text column fills the row beside a 513px image column, 40px apart.
 * Images are cropped to fixed frames: 513x254 on top, then 191x218 and
 * 305x218 side by side, 16px apart, each with a 16px radius and no border.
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
$button            = get_sub_field( 'button' );
// Batch 2 (Crowns & Bridges "Review the Design", Figma 7518:40592): the copy keeps its blank lines between paragraphs, the checklist sits 24px under it, and the image column (with an optional button under it) is bottom-aligned.
$batch2            = 'batch2' === get_sub_field( 'design' );

$bg_url = ! empty( $background_image['url'] ) ? $background_image['url'] : null;

$secondary_images = array_values(
	array_filter( array( $image_secondary_1, $image_secondary_2 ), static function ( $image ) {
		return ! empty( $image['url'] );
	} )
);

// Figma splits the bottom row 191 : 305.
$secondary_flex = array( '191 1 0%', '305 1 0%' );
?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 xl:px-20 font-sans [font-optical-sizing:none]">
	<div
		class="overflow-hidden rounded-[32px] border border-[#BCE7FE] bg-primary-50 bg-cover bg-top p-6 md:p-16 xl:p-[63px]"
		<?php if ( $bg_url ) : ?>
			style="background-image: url('<?php echo esc_url( $bg_url ); ?>');"
		<?php endif; ?>
	>
		<div class="grid gap-10 lg:grid-cols-[minmax(0,599fr)_minmax(0,513fr)] <?php echo $batch2 ? 'lg:items-end' : 'lg:items-start'; ?>">

			<!-- Text + Applications Checklist -->
			<div class="flex flex-col <?php echo $batch2 ? 'gap-6' : 'gap-10'; ?> text-left">

				<?php if ( $badge || $heading || $description ) : ?>
					<div class="flex flex-col items-start gap-4">
						<?php if ( $badge ) : ?>
							<span class="inline-flex items-center rounded-[40px] border border-primary-500/30 px-3 py-2 text-base font-medium leading-[1.4] tracking-[-0.16px] text-primary-500">
								<?php echo esc_html( $badge ); ?>
							</span>
						<?php endif; ?>

						<?php if ( $heading ) : ?>
							<h2 class="text-3xl font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[48px]">
								<?php echo $heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</h2>
						<?php endif; ?>

						<?php if ( $description ) : ?>
							<?php if ( $batch2 ) : ?>
								<div class="flex flex-col gap-[25.2px] text-[18px] font-medium leading-[1.4] text-[#4D4D4D] md:gap-7 md:text-xl">
									<?php foreach ( preg_split( '/\R\s*\R/', trim( $description ) ) as $paragraph ) : ?>
										<p><?php echo esc_html( $paragraph ); ?></p>
									<?php endforeach; ?>
								</div>
							<?php else : ?>
								<p class="text-[18px] font-medium leading-[1.4] text-[#4D4D4D] md:text-xl">
									<?php echo esc_html( $description ); ?>
								</p>
							<?php endif; ?>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( $list_heading || ! empty( $items ) ) : ?>
					<div class="flex flex-col gap-6">
						<?php if ( $list_heading ) : ?>
							<p class="text-xl font-bold leading-[1.2] text-[#3B3B3B] md:text-[24px]">
								<?php echo esc_html( $list_heading ); ?>
							</p>
						<?php endif; ?>

						<?php if ( ! empty( $items ) && is_array( $items ) ) : ?>
							<ul class="flex flex-col gap-2"<?php echo threeddx_reveal_group( 'point' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
								<?php foreach ( $items as $item ) : ?>
									<li class="flex min-h-[28px] gap-3">
										<?php // 20px chip centred on the first 28px line. ?>
										<span class="mt-1 flex h-5 w-5 flex-none items-center justify-center rounded-[10px] bg-primary-500/[0.18]">
											<svg class="h-3 w-3 text-primary-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true">
												<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
											</svg>
										</span>
										<span class="pt-[3px] text-base font-medium leading-[1.4] tracking-[-0.16px] text-[#1A1A1A]">
											<?php echo esc_html( $item['text'] ?? '' ); ?>
										</span>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</div>
				<?php endif; ?>

			</div>

			<!-- Image Grid -->
			<div class="flex flex-col gap-4">
				<?php if ( ! empty( $image_main['url'] ) ) : ?>
					<div class="aspect-[513/254] overflow-hidden rounded-2xl">
						<img
							src="<?php echo esc_url( $image_main['url'] ); ?>"
							alt="<?php echo esc_attr( threeddx_image_alt( $image_main, $heading ) ); ?>"
							class="no-hover-zoom block h-full w-full object-cover"
							loading="lazy"
						>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $secondary_images ) ) : ?>
					<div class="flex gap-4">
						<?php foreach ( $secondary_images as $i => $image ) : ?>
							<?php
							// Tiles exported from Figma with their 3px 2px 15px shadow (Elite-system-2.png, Temp-1.png)
							// are the 218px-tall tile plus 30px of transparent bleed: 12px left, 18px right,
							// 13px top, 17px bottom. Blow such a file up past the frame so the bleed is clipped
							// and the tile fills it edge to edge, as in Figma (8630:9168).
							$img_w    = (int) ( $image['width'] ?? 0 );
							$img_h    = (int) ( $image['height'] ?? 0 );
							$has_bleed = 248 === $img_h && $img_w > 30;
							$bleed_css = '';
							if ( $has_bleed ) {
								$tile_w    = $img_w - 30;
								$bleed_css = sprintf(
									'position:absolute;max-width:none;left:%1$.3f%%;top:%2$.3f%%;width:%3$.3f%%;height:%4$.3f%%;',
									-12 / $tile_w * 100,
									-13 / 218 * 100,
									$img_w / $tile_w * 100,
									248 / 218 * 100
								);
							}
							?>
							<div class="relative h-[160px] min-w-0 overflow-hidden rounded-2xl shadow-[3px_2px_15px_rgba(0,0,0,0.06)] md:h-[218px]" style="flex: <?php echo esc_attr( count( $secondary_images ) > 1 ? $secondary_flex[ $i ] : '1 1 0%' ); ?>">
								<img
									src="<?php echo esc_url( $image['url'] ); ?>"
									alt="<?php echo esc_attr( threeddx_image_alt( $image, $heading ) ); ?>"
									class="no-hover-zoom block h-full w-full object-cover"
									<?php echo $bleed_css ? 'style="' . esc_attr( $bleed_css ) . '"' : ''; ?>
									loading="lazy"
								>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $button['url'] ) ) : ?>
					<a
						href="<?php echo esc_url( $button['url'] ); ?>"
						target="<?php echo esc_attr( ! empty( $button['target'] ) ? $button['target'] : '_self' ); ?>"
						<?php echo '_blank' === ( $button['target'] ?? '' ) ? 'rel="noopener noreferrer"' : ''; ?>
						class="inline-flex min-h-[46px] w-full items-center justify-center gap-2.5 rounded-full bg-secondary-500 px-5 py-3 text-center text-base font-medium leading-[1.4] tracking-[-0.16px] text-white transition-colors duration-300 hover:bg-secondary-600 hover:shadow-lg"
					>
						<?php echo esc_html( ! empty( $button['title'] ) ? $button['title'] : __( 'Learn More', 'threeddx' ) ); ?>
						<svg class="h-[18px] w-[18px] flex-none" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12m-4.5 4.5L15 9l-4.5-4.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
					</a>
				<?php endif; ?>
			</div>

		</div>
	</div>
</section>
