<?php
/**
 * Cards: Teaser Strip layout (cards_teaser-strip).
 *
 * "Need a Full-Arch Workflow?" (Guided Surgery, Figma 8202:35383): a light
 * blue strip pointing to a related page: an icon tile, a bold title over a
 * line of text, and an orange button at the far end.
 *
 * At 1440: a 1280x140 strip, 24px corners, 32/24px padding, 80px between the
 * copy and the button; the 46px icon tile (#00A1D5 at 10%, 12px corners) sits
 * 16px from the copy. The button drops under the copy below 768.
 *
 * @package threeddx
 */

$icon   = get_sub_field( 'icon' );
$title  = get_sub_field( 'title' );
$text   = get_sub_field( 'text' );
$button = get_sub_field( 'button' );
$band   = threeddx_band();
?>

<section class="<?php echo esc_attr( $band['class'] ); ?> mx-auto max-w-7xl px-4 font-sans [font-optical-sizing:none] sm:px-6 md:px-10 xl:px-20"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="flex flex-col gap-6 rounded-3xl bg-primary-50 p-6 lg:min-h-[140px] lg:flex-row lg:items-center lg:justify-between lg:gap-20 lg:px-6 lg:py-8"<?php echo threeddx_motion( array( 'y' => 16, 'duration' => 500 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<div class="flex gap-4">
			<?php if ( ! empty( $icon['url'] ) ) : ?>
				<span class="flex h-[46px] w-[46px] flex-none items-center justify-center rounded-xl bg-primary-500/10">
					<img src="<?php echo esc_url( $icon['url'] ); ?>" alt="" class="h-6 w-6" loading="lazy">
				</span>
			<?php endif; ?>
			<div class="flex flex-col gap-[6px]">
				<?php if ( $title ) : ?>
					<h2 class="text-xl font-bold !leading-[1.2] text-[#141A26] md:text-2xl"><?php echo esc_html( $title ); ?></h2>
				<?php endif; ?>
				<?php if ( $text ) : ?>
					<p class="text-base font-medium leading-[1.2] text-[#4D5766]"><?php echo esc_html( $text ); ?></p>
				<?php endif; ?>
			</div>
		</div>
		<?php if ( ! empty( $button['url'] ) ) : ?>
			<a
				href="<?php echo esc_url( $button['url'] ); ?>"
				target="<?php echo esc_attr( ! empty( $button['target'] ) ? $button['target'] : '_self' ); ?>"
				<?php echo '_blank' === ( $button['target'] ?? '' ) ? 'rel="noopener noreferrer"' : ''; ?>
				class="inline-flex h-[46px] flex-none items-center justify-center self-start rounded-full bg-secondary-500 px-5 text-base font-medium leading-[1.4] tracking-[-0.16px] text-white transition-colors duration-300 hover:bg-secondary-600 hover:shadow-lg lg:self-center"
			>
				<?php echo esc_html( ! empty( $button['title'] ) ? $button['title'] : __( 'Learn More', 'threeddx' ) ); ?>
			</a>
		<?php endif; ?>
	</div>
</section>
