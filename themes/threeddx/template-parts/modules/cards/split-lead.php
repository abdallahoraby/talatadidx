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
 * @package threeddx
 */

$badge   = get_sub_field( 'badge' );
$heading = get_sub_field( 'heading' );
$lead    = get_sub_field( 'lead' );
$body    = get_sub_field( 'body' );
$image   = get_sub_field( 'image' );
$band    = threeddx_band();
?>

<section class="<?php echo esc_attr( $band['class'] ); ?> mx-auto max-w-7xl px-4 font-sans [font-optical-sizing:none] sm:px-6 md:px-10 xl:px-20"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="grid gap-10 lg:grid-cols-2 lg:items-center xl:gap-20">

		<div class="flex flex-col gap-8"<?php echo threeddx_motion( array( 'x' => -32, 'duration' => 700 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php if ( $badge || $heading ) : ?>
				<div class="flex flex-col items-start gap-4">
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
				<p class="text-[18px] font-medium leading-[1.4] text-primary-700 md:text-xl"><?php echo esc_html( $lead ); ?></p>
			<?php endif; ?>
			<?php if ( $body ) : ?>
				<div class="flex flex-col gap-4 text-[18px] font-light leading-[1.4] text-[#4D4D4D] md:text-xl">
					<?php echo threeddx_paragraphs( $body ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( ! empty( $image['url'] ) ) : ?>
			<div class="aspect-[600/520] overflow-hidden rounded-3xl bg-neutral-100"<?php echo threeddx_motion( array( 'scale' => 0.96, 'delay' => 80, 'duration' => 850 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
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
