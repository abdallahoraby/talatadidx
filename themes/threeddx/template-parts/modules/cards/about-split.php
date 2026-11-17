<?php
/**
 * Cards: About Split layout (cards_about-split).
 *
 * Company "About 3DDX" (Figma 9123:52734): a cyan outline pill, a 48/1.2 bold
 * navy heading 16px under it and a 16/1.4 medium #3B3B3B text 24px down,
 * beside a 600x520 photo (24px corners), 80px apart.
 *
 * @package threeddx
 */

$badge   = get_sub_field( 'badge' );
$heading = get_sub_field( 'heading' );
$text    = get_sub_field( 'text' );
$image   = get_sub_field( 'image' );
$band    = threeddx_band();
$paras   = $text ? array_filter( array_map( 'trim', preg_split( "/\n\s*\n/", $text ) ) ) : array();
?>

<section class="<?php echo esc_attr( $band['class'] ); ?> bg-white font-sans [font-optical-sizing:none]"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mx-auto flex max-w-7xl flex-col gap-10 px-4 md:px-10 lg:flex-row lg:items-start lg:gap-12 xl:gap-20 xl:px-20">
		<div class="flex flex-1 flex-col gap-6"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<div class="flex flex-col items-start gap-4">
				<?php if ( $badge ) : ?>
					<span class="inline-flex items-center justify-center rounded-[40px] border border-[rgba(0,161,213,0.3)] px-[11px] py-[7px] text-base font-medium leading-[1.4] tracking-[-0.16px] text-primary-500"><?php echo esc_html( $badge ); ?></span>
				<?php endif; ?>
				<?php if ( $heading ) : ?>
					<h2 class="text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[40px] xl:text-[48px]"><?php echo esc_html( $heading ); ?></h2>
				<?php endif; ?>
			</div>
			<?php foreach ( $paras as $p ) : ?>
				<p class="text-base font-medium leading-[1.4] tracking-[-0.16px] text-[#3B3B3B]"><?php echo esc_html( $p ); ?></p>
			<?php endforeach; ?>
		</div>
		<?php if ( ! empty( $image['url'] ) ) : ?>
			<img src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( threeddx_image_alt( $image, $heading ) ); ?>" class="aspect-[600/520] w-full rounded-3xl object-cover lg:w-[47%] lg:flex-none xl:w-[600px]" loading="lazy"<?php echo threeddx_motion( array( 'y' => 24, 'delay' => 120, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<?php endif; ?>
	</div>
</section>
