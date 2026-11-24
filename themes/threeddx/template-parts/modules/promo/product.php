<?php
/**
 * Promo: Product (promo_product). Promotions "3DDX AOX Kit" (Figma
 * 10423:15156): a 560x440 photo (24px corners) 56px from the copy, centred
 * on each other: a cyan caps eyebrow, a 48/1.2 bold navy heading, a light
 * line, cyan-at-8% chips (14/1.4 medium navy, 14x8 padded, 12px apart), the
 * prices 48px apart (a 13px bold #666B73 caps label over a 32/1.2 bold price
 * and a light 70% note) and an orange button beside a text link, 24px apart;
 * 16px between the parts.
 *
 * Prices: "label | price | note" per line.
 *
 * @package threeddx
 */

$image  = get_sub_field( 'image' );
$chips  = threeddx_promo_lines( get_sub_field( 'chips' ) );
$prices = array_map( fn( $l ) => array_map( 'trim', explode( '|', $l ) ), threeddx_promo_lines( get_sub_field( 'prices' ) ) );

threeddx_promo_section_open();
?>
	<div class="mx-auto max-w-7xl px-4 md:px-10 xl:px-20">
		<div class="flex flex-col gap-8 min-[1024px]:flex-row min-[1024px]:items-center xl:gap-14">
			<?php if ( ! empty( $image['url'] ) ) : ?>
				<img src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( threeddx_image_alt( $image, get_sub_field( 'heading' ) ) ); ?>" class="aspect-[560/440] w-full rounded-3xl object-cover min-[1024px]:w-[45%] min-[1024px]:flex-none xl:h-[440px] xl:w-[560px]" loading="lazy"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php endif; ?>
			<div class="flex min-w-0 flex-1 flex-col items-start gap-4"<?php echo threeddx_motion( array( 'y' => 24, 'delay' => 100, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php if ( get_sub_field( 'eyebrow' ) ) : ?>
					<p class="text-[13px] font-bold uppercase leading-[1.4] tracking-[1.04px] text-primary-500"><?php echo esc_html( get_sub_field( 'eyebrow' ) ); ?></p>
				<?php endif; ?>
				<h2 class="text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[40px] xl:text-[48px]"><?php echo esc_html( get_sub_field( 'heading' ) ); ?></h2>
				<?php if ( get_sub_field( 'text' ) ) : ?>
					<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-[#525252]"><?php echo esc_html( get_sub_field( 'text' ) ); ?></p>
				<?php endif; ?>
				<?php if ( $chips ) : ?>
					<ul class="flex flex-wrap gap-3">
						<?php foreach ( $chips as $chip ) : ?>
							<li class="rounded-full bg-[rgba(0,161,213,0.08)] px-3.5 py-2 text-sm font-medium leading-[1.4] tracking-[-0.14px] text-primary-950">✓ <?php echo esc_html( $chip ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<?php if ( $prices ) : ?>
					<div class="flex flex-wrap gap-x-12 gap-y-4">
						<?php foreach ( $prices as $p ) : ?>
							<div class="flex flex-col gap-1">
								<p class="text-[13px] font-bold uppercase leading-[1.4] tracking-[1.04px] text-[#666B73]"><?php echo esc_html( $p[0] ); ?></p>
								<p class="flex items-baseline gap-2.5">
									<span class="text-[28px] font-bold !leading-[1.2] tracking-[-0.84px] text-primary-950 md:text-[32px] md:tracking-[-0.96px]"><?php echo esc_html( $p[1] ?? '' ); ?></span>
									<?php if ( ! empty( $p[2] ) ) : ?>
										<span class="text-base font-light leading-[1.4] tracking-[-0.16px] text-[rgba(82,82,82,0.7)]"><?php echo esc_html( $p[2] ); ?></span>
									<?php endif; ?>
								</p>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
				<div class="flex flex-wrap items-center gap-6">
					<?php threeddx_promo_button( get_sub_field( 'button' ) ); ?>
					<?php threeddx_promo_link( get_sub_field( 'link' ) ); ?>
				</div>
			</div>
		</div>
	</div>
</section>
