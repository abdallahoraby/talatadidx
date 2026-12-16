<?php
/**
 * Cards: Split Lead layout (cards_split-lead).
 *
 * "A Simple Digital Workflow for Clear Aligner Treatment" (iSmile, Figma
 * 9123:46776): a badge, heading, coloured lead and body paragraphs beside a
 * photo that's centred against the copy.
 *
 * At 1440: two 600px columns, 80px apart; 16px between the badge and
 * heading, 32px around the #116F94 lead, 16px between the light body
 * paragraphs; a 600x520 photo with 24px corners. Stacked below 768.
 *
 * "Tint" (Mobile Lab "Mobile Support Where You Need It.", Figma 9123:47130):
 * a #F0F9FF band with 597px copy at the foot of a 632x527 photo (32px
 * corners), 24px under the badge and a light 24px lead 16px under the heading.
 *
 * "Aside" (AOX Kit "Final-Conversion Cases", Figma 9123:50612): white, 597px
 * copy and a 632x478 photo (32px corners) 80px apart, both from the top; the
 * badge, heading and light #4D4D4D body sit 16px apart, then a cyan outline
 * button 24px under them.
 *
 * @package threeddx
 */

$badge   = get_sub_field( 'badge' );
$heading = get_sub_field( 'heading' );
$lead    = get_sub_field( 'lead' );
$body    = get_sub_field( 'body' );
$image   = get_sub_field( 'image' );
$tint    = 'tint' === get_sub_field( 'variant' );
$aside   = 'aside' === get_sub_field( 'variant' );
$button  = get_sub_field( 'button' );
$band    = threeddx_band();
?>

<section class="<?php echo esc_attr( $band['class'] . ( $tint ? ' bg-primary-50' : '' ) ); ?> font-sans [font-optical-sizing:none]"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 md:px-10 xl:px-20 <?php echo $tint ? 'lg:grid-cols-[minmax(0,597fr)_minmax(0,632fr)] lg:items-end lg:gap-[51px]' : ( $aside ? 'lg:grid-cols-[minmax(0,597fr)_minmax(0,632fr)] lg:items-start lg:gap-20' : 'lg:grid-cols-2 lg:items-center xl:gap-20' ); ?>">

		<div class="flex flex-col <?php echo $tint ? 'gap-4 xl:pb-[52px]' : ( $aside ? 'items-start gap-4' : 'gap-8' ); ?>"<?php echo threeddx_motion( array( 'x' => -32, 'duration' => 700 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php if ( $badge || $heading ) : ?>
				<div class="flex flex-col items-start <?php echo $tint ? 'gap-6' : 'gap-4'; ?>">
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
				</div>
			<?php endif; ?>
			<?php if ( $lead ) : ?>
				<div class="flex flex-col <?php echo $tint ? 'gap-[34px] text-xl font-light !leading-[1.4] text-neutral-800 md:text-2xl' : 'text-[18px] font-medium leading-[1.4] text-primary-700 md:text-xl'; ?>">
					<?php echo threeddx_paragraphs( $lead ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
			<?php endif; ?>
			<?php if ( $body ) : ?>
				<div class="flex flex-col <?php echo $aside ? 'gap-7' : 'gap-4'; ?> text-[18px] font-light leading-[1.4] text-[#4D4D4D] md:text-xl">
					<?php echo threeddx_paragraphs( $body ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
			<?php endif; ?>
			<?php if ( ! empty( $button['url'] ) ) : ?>
				<a
					href="<?php echo esc_url( $button['url'] ); ?>"
					target="<?php echo esc_attr( ! empty( $button['target'] ) ? $button['target'] : '_self' ); ?>"
					<?php echo '_blank' === ( $button['target'] ?? '' ) ? 'rel="noopener noreferrer"' : ''; ?>
					class="mt-2 inline-flex h-[46px] items-center rounded-full border border-primary-500 px-4 text-base font-medium leading-[1.4] tracking-[-0.16px] text-primary-500 shadow-[0_8px_32px_rgba(4,135,179,0.2)] transition-colors duration-300 hover:bg-primary-500 hover:text-white"
				><?php echo esc_html( $button['title'] ); ?></a>
			<?php endif; ?>
		</div>

		<?php if ( ! empty( $image['url'] ) ) : ?>
			<div class="overflow-hidden bg-neutral-100 <?php echo $tint ? 'aspect-[632/527] rounded-[32px]' : ( $aside ? 'aspect-[632/478] rounded-[32px]' : 'aspect-[600/616] rounded-3xl' ); ?>"<?php echo threeddx_motion( array( 'scale' => 0.96, 'delay' => 80, 'duration' => 850 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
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
