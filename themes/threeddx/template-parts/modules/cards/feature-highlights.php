<?php
/**
 * Cards: Feature Highlights layout (cards_feature-highlights).
 *
 * "Why Photogrammetry Matters" — a heading, a stack of icon+title+description
 * feature cards on the left, and a video (or image) on the right.
 *
 * At desktop the text and the media each take exactly half the row, 32px
 * apart (a design decision that overrides Figma's 588/633 split).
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

// "Centred" variant (Chairside Assistance, Figma 2846:24362): the text column is centred against a 557px-tall image; 24px between cards and each icon centred on its card.
$media_class = $centered
	? 'aspect-[565/557] overflow-hidden rounded-[32px] bg-neutral-100 xl:aspect-auto xl:h-[557px]'
	: 'aspect-[633/528] overflow-hidden rounded-[32px] bg-neutral-100 xl:aspect-auto xl:h-[528px]';
// Both variants split the row 50/50 at desktop.
$grid_class  = $centered ? 'lg:grid-cols-2 lg:items-center' : 'lg:grid-cols-2 lg:items-end';
?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 xl:px-20 font-sans [font-optical-sizing:none]">

	<div class="grid gap-16 lg:gap-16 <?php echo esc_attr( $grid_class ); ?>">

		<div class="flex flex-col gap-10 text-left">

			<?php if ( $heading ) : ?>
				<h2 class="text-3xl font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[48px]">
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
									<p class="text-xl !leading-[1.4] text-[#1A1A1A] <?php echo $has_description ? 'font-bold' : 'font-medium'; ?>">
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
