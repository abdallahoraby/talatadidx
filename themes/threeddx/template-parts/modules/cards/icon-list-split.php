<?php
/**
 * Cards: Icon List Split layout (cards_icon-list-split).
 *
 * "Comprehensive Evaluation. One Flat Fee." (CBCT Scan Analysis, Figma
 * 8202:36025): a badge / heading / lead with a square photo under it on the
 * left, and on the right a list of items, each an icon tile beside a title
 * and a line of text, divided by hairlines.
 *
 * At 1440: a 560px left column (40px between the header and the 560px photo,
 * 24px corners) and a 656px list, 64px apart. List rows have 24px above and
 * below, a 54px icon tile (#F0F9FF, #F3F4F6 border, 16px corners) 24px from
 * the copy, and a #E9EAEA rule under every row but the last. Stacked below
 * 768, photo under the header.
 *
 * "Cards" (iSmile "More Than Straightening Teeth", Figma 9123:46936): a grey
 * #F9FAFB band, a 540x410 photo, and a 676px stack of white cards, 8px apart,
 * each 32/24px padded with 16px corners, a white icon tile and a bold 24px
 * title 8px above its text.
 *
 * @package threeddx
 */

$badge       = get_sub_field( 'badge' );
$heading     = get_sub_field( 'heading' );
$description = get_sub_field( 'description' );
$image       = get_sub_field( 'image' );
$items       = get_sub_field( 'items' );
$band        = threeddx_band();
$cards       = 'cards' === get_sub_field( 'list_style' );
?>

<section class="<?php echo esc_attr( $band['class'] . ( $cards ? ' bg-neutral-50' : '' ) ); ?> font-sans [font-optical-sizing:none]"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 md:px-10 lg:gap-10 xl:gap-16 xl:px-20 <?php echo $cards ? 'lg:grid-cols-[minmax(0,540fr)_minmax(0,676fr)]' : 'lg:grid-cols-[minmax(0,560fr)_minmax(0,656fr)]'; ?>">

		<div class="flex flex-col gap-10">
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
						<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-[#525252]"><?php echo esc_html( $description ); ?></p>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $image['url'] ) ) : ?>
				<div class="<?php echo $cards ? 'aspect-[540/410] grow' : 'aspect-square'; ?> overflow-hidden rounded-3xl bg-neutral-100"<?php echo threeddx_motion( array( 'scale' => 0.96, 'duration' => 850 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<img
						src="<?php echo esc_url( $image['url'] ); ?>"
						alt="<?php echo esc_attr( threeddx_image_alt( $image, $heading ) ); ?>"
						class="h-full w-full object-cover"
						loading="lazy"
					>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( ! empty( $items ) && is_array( $items ) ) : ?>
			<ul class="flex flex-col <?php echo $cards ? 'gap-2' : ''; ?>"<?php echo threeddx_reveal_group( 'point' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php foreach ( $items as $item ) : ?>
					<li class="flex gap-4 md:gap-6 <?php echo $cards ? 'grow rounded-2xl bg-white p-6 md:py-8' : 'border-b border-neutral-200 py-6 last:border-b-0'; ?>">
						<?php if ( ! empty( $item['icon']['url'] ) ) : ?>
							<span class="flex h-[54px] w-[54px] flex-none items-center justify-center rounded-2xl border border-[#F3F4F6] <?php echo $cards ? 'bg-white' : 'bg-primary-50'; ?>">
								<img src="<?php echo esc_url( $item['icon']['url'] ); ?>" alt="" class="h-6 w-6" loading="lazy">
							</span>
						<?php endif; ?>
						<div class="flex flex-col <?php echo $cards ? 'gap-2' : 'gap-1'; ?>">
							<?php if ( ! empty( $item['title'] ) ) : ?>
								<h3 class="text-xl font-bold text-primary-950 <?php echo $cards ? '!leading-[1.2] md:text-2xl' : 'leading-[1.4]'; ?>"><?php echo esc_html( $item['title'] ); ?></h3>
							<?php endif; ?>
							<?php if ( ! empty( $item['text'] ) ) : ?>
								<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-[#525252]"><?php echo esc_html( $item['text'] ); ?></p>
							<?php endif; ?>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

	</div>
</section>
