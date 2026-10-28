<?php
/**
 * Component: full-width photo CTA banner.
 *
 * A 1280-wide card with 32px corners over a background photo: optional badge,
 * heading (cyan words via <span class="text-primary-500">), description and
 * one orange button, all centred in a 759px column. Shared by the "Banner:
 * Photo CTA" layout (Restorations hub, Figma 8074:63433) and the All-on-X rows
 * layout (Figma 8630:9995).
 *
 * Args:
 *   badge       (string)
 *   heading     (string) Allows <br> and <span>.
 *   description (string)
 *   button      (array)  ACF link.
 *   image_url   (string) Background photo.
 *   height      (string) 'auto' (default): 80px top and bottom padding, the card grows with its copy.
 *                        'fixed': All-on-X's fixed 413px card at 1440, copy centred in it.
 *
 * @package threeddx
 */

$badge       = $args['badge'] ?? '';
$heading     = $args['heading'] ?? '';
$description = $args['description'] ?? '';
$button      = ! empty( $args['button']['url'] ) ? $args['button'] : null;
$image_url   = $args['image_url'] ?? '';
$fixed       = 'fixed' === ( $args['height'] ?? 'auto' );

if ( ! $heading && ! $image_url ) {
	return;
}

// All-on-X: Figma's content is 16px taller than 413 minus its 49px paddings, so it stays centred at a fixed 413.
// Auto (Restorations hub, Figma 8086:63631): 80px top and bottom at 1440. Figma keeps its hidden "Ready when you are" label, so with no badge the copy starts 57px lower (137px), leaving the card 523px tall.
$size_class = $fixed ? 'md:py-[49px] xl:h-[413px] xl:py-0' : ( $badge ? 'md:py-16 xl:py-20' : 'md:py-16 xl:pb-20 xl:pt-[137px]' );
?>
<div class="mx-auto max-w-[1440px] px-4 md:px-8 xl:px-20">
	<div
		class="relative flex flex-col items-center justify-center gap-10 overflow-hidden rounded-[32px] bg-primary-950 bg-cover bg-center px-6 py-12 text-center md:px-20 <?php echo esc_attr( $size_class ); ?>"
		<?php if ( $image_url ) : ?>
			style="background-image: url('<?php echo esc_url( $image_url ); ?>');"
		<?php endif; ?>
	>
		<div class="flex w-full max-w-[759px] flex-col items-center gap-4">
			<?php if ( $badge ) : ?>
				<span class="inline-flex items-center rounded-[40px] border border-white/[0.12] bg-white/[0.08] px-[13px] py-[9px] text-base font-medium leading-[1.4] tracking-[-0.16px] text-white">
					<?php echo esc_html( $badge ); ?>
				</span>
			<?php endif; ?>

			<div class="flex flex-col gap-5">
				<?php if ( $heading ) : ?>
					<h3 class="text-[32px] font-bold leading-[1.2] tracking-[-0.03em] text-white md:text-[40px] xl:text-[48px] xl:tracking-[-1.44px]">
						<?php echo wp_kses_post( $heading ); ?>
					</h3>
				<?php endif; ?>

				<?php if ( $description ) : ?>
					<p class="text-lg font-medium leading-[1.4] text-[#E6E6E6] md:text-xl md:leading-[1.4]">
						<?php echo esc_html( $description ); ?>
					</p>
				<?php endif; ?>
			</div>
		</div>

		<?php if ( $button ) : ?>
			<a
				href="<?php echo esc_url( $button['url'] ); ?>"
				target="<?php echo esc_attr( ! empty( $button['target'] ) ? $button['target'] : '_self' ); ?>"
				<?php echo '_blank' === ( $button['target'] ?? '' ) ? 'rel="noopener noreferrer"' : ''; ?>
				class="inline-flex h-[46px] items-center justify-center rounded-full bg-secondary-500 px-5 text-base font-medium leading-[1.4] tracking-[-0.16px] text-white transition-colors duration-300 hover:bg-secondary-600 hover:shadow-lg"
			>
				<?php echo esc_html( ! empty( $button['title'] ) ? $button['title'] : __( 'Learn More', 'threeddx' ) ); ?>
			</a>
		<?php endif; ?>
	</div>
</div>
