<?php
/**
 * Cards: Feature Highlights layout (cards_feature-highlights).
 *
 * "Why Photogrammetry Matters" — a heading, a stack of icon+title+description
 * feature cards on the left, and a video (or image) on the right.
 *
 * From 768 the text and the media split the row 50/50; at 1440 they take
 * Figma's widths: 588px text, 59px gap, 633px media (Photogrammetry
 * 8630:9141), or for "Centred" 683px text top-aligned, 32px gap, 565px media
 * (Chairside 8630:8678).
 *
 * Figma (2846:24819, at 1440px): media 528px tall, aligned to the row's
 * bottom edge; 40px from heading to
 * cards, 16px between cards; each card 20px padding, 16px radius, 1px cyan
 * @ 30% border, a 46px icon tile beside a bold 20px title and a light 16px
 * description (4px apart).
 *
 * @package threeddx
 */

$heading      = get_sub_field( 'heading' );
$image        = get_sub_field( 'image' );
$video        = get_sub_field( 'video' );
$items        = get_sub_field( 'items' );
$centered     = (bool) get_sub_field( 'centered' );

// "Cards in a row" (B2B "Built Around Your Business", Figma 10082:13949): a
// centred 48/1.2 bold navy heading 48px over the same cards side by side,
// 24px apart, 138px tall at 1440, each icon a 26px glyph on the 46px chip.
if ( get_sub_field( 'row' ) ) :
	$band = threeddx_band();
	?>
	<section class="<?php echo esc_attr( $band['class'] ); ?> bg-white font-sans [font-optical-sizing:none]"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 md:gap-12 md:px-10 xl:px-20">
			<?php if ( $heading ) : ?>
				<h2 class="text-center text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[40px] xl:text-[48px]"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo wp_kses_post( $heading ); ?></h2>
			<?php endif; ?>
			<?php if ( ! empty( $items ) && is_array( $items ) ) : ?>
				<div class="grid gap-6 min-[1024px]:grid-cols-3"<?php echo threeddx_reveal_group( 'card', '', false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<?php foreach ( $items as $item ) : ?>
						<div class="flex items-start gap-4 rounded-2xl border border-primary-500/30 bg-white p-5 xl:h-[138px]">
							<?php if ( ! empty( $item['icon']['url'] ) ) : ?>
								<span class="flex h-[46px] w-[46px] flex-none items-center justify-center rounded-xl bg-primary-500/[0.14]">
									<img src="<?php echo esc_url( $item['icon']['url'] ); ?>" alt="" class="h-[26px] w-[26px]" loading="lazy">
								</span>
							<?php endif; ?>
							<div class="flex min-w-0 flex-1 flex-col gap-1">
								<?php if ( ! empty( $item['title'] ) ) : ?>
									<h3 class="text-xl font-bold !leading-[1.4] text-[#1A1A1A]"><?php echo wp_kses_post( $item['title'] ); ?></h3>
								<?php endif; ?>
								<?php if ( ! empty( $item['description'] ) ) : ?>
									<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-[#666666]"><?php echo wp_kses_post( $item['description'] ); ?></p>
								<?php endif; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php
	return;
endif;

// "Centred" variant (Chairside Assistance, Figma 2846:24362): the text column is centred against a 557px-tall image; 24px between cards and each icon centred on its card.
$media_class = $centered
	? 'aspect-[565/557] overflow-hidden rounded-[32px] bg-neutral-100 xl:aspect-auto xl:h-[557px]'
	: 'aspect-[633/528] overflow-hidden rounded-[32px] bg-neutral-100 xl:aspect-auto xl:h-[528px]';
$grid_class  = $centered
	? 'lg:grid-cols-2 lg:items-center xl:grid-cols-[683px_565px] xl:items-start xl:gap-8'
	: 'lg:grid-cols-2 lg:items-end xl:grid-cols-[588px_633px] xl:gap-[59px]';
?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 xl:px-20 font-sans [font-optical-sizing:none]">

	<div class="grid gap-16 lg:gap-16 <?php echo esc_attr( $grid_class ); ?>">

		<div class="flex flex-col gap-10 text-left">

			<?php if ( $heading ) : ?>
				<?php // Figma's heading box is 759px, wider than the 588px column (the media starts lower). ?>
				<h2 class="text-3xl font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[48px] <?php echo $centered ? '' : 'xl:w-[759px] xl:max-w-none'; ?>">
					<?php echo $heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</h2>
			<?php endif; ?>

			<?php if ( ! empty( $items ) && is_array( $items ) ) : ?>
				<div class="flex flex-col <?php echo $centered ? 'gap-6' : 'gap-4'; ?>"<?php echo threeddx_reveal_group( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<?php foreach ( $items as $item ) : ?>
						<?php
						// Cards with a description get Figma's bold title; title-only cards (e.g. Chairside Assistance) keep a medium title so their <strong> phrases still stand out.
						$has_description = ! empty( $item['description'] );
						?>
						<div class="flex <?php echo $centered ? 'items-center' : 'items-start'; ?> gap-4 rounded-2xl border border-primary-500/30 bg-white p-5">
							<?php if ( ! empty( $item['icon']['url'] ) ) : ?>
								<?php // The icon files carry their own light-cyan tile, so they fill the 46px chip. ?>
								<span class="flex h-[46px] w-[46px] flex-none items-center justify-center overflow-hidden rounded-xl bg-primary-500/[0.14]">
									<img
										src="<?php echo esc_url( $item['icon']['url'] ); ?>"
										alt="<?php echo esc_attr( $item['icon']['alt'] ?? '' ); ?>"
										class="h-full w-full object-cover"
										loading="lazy"
									>
								</span>
							<?php endif; ?>

							<div class="flex min-w-0 flex-col gap-1">
								<?php if ( ! empty( $item['title'] ) ) : ?>
									<?php // Chairside (Figma I8630:8682): the product names inside a title are 18px regular, not bold. ?>
									<p class="text-xl !leading-[1.4] text-[#1A1A1A] <?php echo $has_description ? 'font-bold' : 'font-medium xl:[&_strong]:text-[18px] xl:[&_strong]:font-normal'; ?>">
										<?php echo wp_kses_post( $item['title'] ); ?>
									</p>
								<?php endif; ?>

								<?php if ( $has_description ) : ?>
									<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-[#666666]">
										<?php echo wp_kses_post( $item['description'] ); ?>
									</p>
								<?php endif; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

		</div>

		<?php if ( ! empty( $video['url'] ) ) : ?>
			<div class="<?php echo esc_attr( $media_class ); ?>">
				<video
					class="h-full w-full object-cover"
					autoplay
					muted
					loop
					playsinline
					<?php echo threeddx_video_label( $heading ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php echo ! empty( $image['url'] ) ? 'poster="' . esc_url( $image['url'] ) . '"' : ''; ?>
				>
					<source src="<?php echo esc_url( $video['url'] ); ?>" type="video/mp4">
				</video>
			</div>
		<?php elseif ( ! empty( $image['url'] ) ) : ?>
			<div class="<?php echo esc_attr( $media_class ); ?>">
				<img
					src="<?php echo esc_url( $image['url'] ); ?>"
					alt="<?php echo esc_attr( threeddx_image_alt( $image, $heading ) ); ?>"
					class="h-full w-full object-cover"
					loading="lazy"
				>
			</div>
		<?php endif; ?>

	</div>

</section>
