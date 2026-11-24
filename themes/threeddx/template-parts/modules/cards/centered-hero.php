<?php
/**
 * Cards: Centered Hero layout (cards_centered-hero).
 *
 * Contact Us hero (Figma 9933:11220): a 480px band (Legal pages 10350:14444:
 * 360px, the "Height" field) under the header with the
 * photo and its navy gradient baked into one backdrop, and centred, 20px
 * apart: a glass pill label (white at 20%, 1px white at 40%, 20x8 padding,
 * 16/1.4 medium white), a 48/1.2 bold white heading and a 760px 20/1.4
 * medium text in white at 70%.
 *
 * The header row keeps its #262626 bar above the backdrop, as in Figma: the
 * page pulls its first section up behind the transparent header row, so this
 * section pads itself back down by exactly that row.
 *
 * @package threeddx
 */

$label   = get_sub_field( 'label' );
$heading = get_sub_field( 'heading' );
$text    = get_sub_field( 'text' );
$image   = get_sub_field( 'background_image' );
$height  = (int) get_sub_field( 'height' );
$css     = ( $height ? '--hero-h:' . $height . 'px;' : '' ) . ( ! empty( $image['url'] ) ? 'background-image:url("' . esc_url( $image['url'] ) . '")' : '' );
$bg      = $css ? ' style="' . esc_attr( $css ) . '"' : '';
?>

<section class="bg-[#262626] pt-[var(--header-row)] font-sans [font-optical-sizing:none]"<?php echo threeddx_motion_section( 'load' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="relative flex <?php echo $height && $height < 400 ? 'min-h-[300px]' : 'min-h-[400px]'; ?> items-center justify-center overflow-hidden bg-primary-950 bg-cover bg-center px-4 py-20 md:px-10 xl:h-[var(--hero-h,480px)] xl:px-20"<?php echo $bg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<div class="relative flex flex-col items-center gap-5 text-center">
			<?php if ( $label ) : ?>
				<span class="rounded-full border border-white/40 bg-white/20 px-5 py-2 text-base font-medium leading-[1.4] tracking-[-0.16px] text-white backdrop-blur-[6px]"<?php echo threeddx_motion( array( 'y' => 16, 'delay' => 200, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $label ); ?></span>
			<?php endif; ?>
			<?php if ( $heading ) : ?>
				<h1 class="text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-white md:text-[40px] xl:text-[48px]"<?php echo threeddx_motion( array( 'clip' => true, 'y' => 32, 'delay' => 320, 'duration' => 650 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $heading ); ?></h1>
			<?php endif; ?>
			<?php if ( $text ) : ?>
				<p class="max-w-[760px] text-[18px] font-medium !leading-[1.4] text-white/70 md:text-xl"<?php echo threeddx_motion( array( 'y' => 24, 'delay' => 460, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $text ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>
