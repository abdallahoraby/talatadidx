<?php
/**
 * Cards: Contact Band layout (cards_contact-band).
 *
 * FAQ page "Get in touch with us" (Figma 10452:13971): a navy-to-teal band
 * (-60.74deg, #032B3C at 12.3% to #3D7E96 at 155.5%), 96px over and under, and
 * centred, 24px apart: a 13/1.4 bold #66D1ED caps eyebrow (1.04px tracking), a
 * 48/1.2 bold white heading, an 18/1.4 light line in white at 85%, a row of
 * glass channel pills (white at 8%, 1px white at 20%, 20x12 padding, 15/1.4
 * bold white, 12px apart) and an orange button.
 *
 * The section's id is "get-in-touch", so a "#get-in-touch" link on the page
 * scrolls to it.
 *
 * @package threeddx
 */

$eyebrow  = get_sub_field( 'eyebrow' );
$heading  = get_sub_field( 'heading' );
$text     = get_sub_field( 'text' );
$channels = array_values( array_filter( (array) get_sub_field( 'channels' ), fn( $c ) => ! empty( $c['label'] ) ) );
$button   = get_sub_field( 'button' );
$band     = threeddx_band();
?>

<section id="get-in-touch" class="<?php echo esc_attr( $band['class'] ); ?> scroll-mt-24 bg-[linear-gradient(-60.74deg,#032B3C_12.316%,#3D7E96_155.51%)] font-sans [font-optical-sizing:none]"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mx-auto flex max-w-7xl flex-col items-center gap-6 px-4 text-center md:px-10 xl:px-20"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<?php if ( $eyebrow ) : ?>
			<p class="text-[13px] font-bold uppercase leading-[1.4] tracking-[1.04px] text-[#66D1ED]"><?php echo esc_html( $eyebrow ); ?></p>
		<?php endif; ?>
		<?php if ( $heading ) : ?>
			<h2 class="text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-white md:text-[40px] xl:text-[48px]"><?php echo esc_html( $heading ); ?></h2>
		<?php endif; ?>
		<?php if ( $text ) : ?>
			<p class="!text-base font-light !leading-[1.4] tracking-[-0.18px] text-white/85 md:!text-[18px]"><?php echo esc_html( $text ); ?></p>
		<?php endif; ?>
		<?php if ( $channels ) : ?>
			<ul class="flex flex-wrap justify-center gap-3">
				<?php foreach ( $channels as $c ) : ?>
					<li>
						<?php if ( ! empty( $c['link'] ) ) : ?>
							<a href="<?php echo esc_url( $c['link'] ); ?>" class="inline-flex rounded-full border border-white/20 bg-white/[0.08] px-5 py-[11px] text-[15px] font-bold leading-[1.4] tracking-[-0.15px] text-white transition-colors hover:bg-white/[0.16]"><?php echo esc_html( $c['label'] ); ?></a>
						<?php else : ?>
							<span class="inline-flex rounded-full border border-white/20 bg-white/[0.08] px-5 py-[11px] text-[15px] font-bold leading-[1.4] tracking-[-0.15px] text-white"><?php echo esc_html( $c['label'] ); ?></span>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<?php if ( ! empty( $button['url'] ) ) : ?>
			<a href="<?php echo esc_url( $button['url'] ); ?>" class="inline-flex h-[46px] items-center justify-center rounded-full bg-secondary-500 px-5 text-base font-medium leading-[1.4] tracking-[-0.16px] text-white transition-colors hover:bg-secondary-600"<?php echo ! empty( $button['target'] ) ? ' target="' . esc_attr( $button['target'] ) . '"' : ''; ?>><?php echo esc_html( $button['title'] ); ?></a>
		<?php endif; ?>
	</div>
</section>
