<?php
/**
 * Promo: Dark Options (promo_dark-options). Promotions "Chairside Assistance"
 * (Figma 10423:15127): a navy-to-teal band (-69.5deg, #032B3C at 12.3% to
 * #3D7E96 at 155.5%) with a white header (#66D1ED eyebrow, light white-at-85%
 * line), 40px over a row of option cards (24px apart, 24px corners, 32px
 * padding, 16px between parts, 261px tall at 1440), then a white button beside
 * a #66D1ED text link, 24px apart.
 *
 *  - "glass" card: white at 8% with a 1px white-at-18% line; a 20/1.4 medium
 *    white title, a light white-at-80% line, then at the foot the prices
 *    ("price | label" lines), 40px apart: 36/1.2 bold white over a light
 *    white-at-70% label;
 *  - "orange" card: #F2701C; a white-at-20% tag, the title, rows of a light
 *    line beside a 20/1.4 medium price ("text | price"), and a light
 *    white-at-85% note.
 *
 * @package threeddx
 */

$options = array_values( array_filter( (array) get_sub_field( 'options' ), fn( $o ) => ! empty( $o['title'] ) ) );

threeddx_promo_section_open( 'bg-[linear-gradient(-69.52deg,#032B3C_12.316%,#3D7E96_155.51%)]' );
?>
	<div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 md:gap-10 md:px-10 xl:px-20">
		<?php
		threeddx_promo_head(
			array(
				'eyebrow' => get_sub_field( 'eyebrow' ),
				'heading' => get_sub_field( 'heading' ),
				'intro'   => get_sub_field( 'intro' ),
				'dark'    => true,
			)
		);
		?>
		<?php if ( $options ) : ?>
			<div class="grid gap-6 min-[1024px]:grid-cols-2"<?php echo threeddx_reveal_group( 'card', '', false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php foreach ( $options as $o ) : ?>
					<?php $orange = 'orange' === ( $o['style'] ?? 'glass' ); ?>
					<div class="flex flex-col items-start gap-4 rounded-3xl p-6 text-white md:p-8 xl:h-[261px] <?php echo $orange ? 'bg-[#F2701C]' : 'border border-white/[0.18] bg-white/[0.08]'; ?>">
						<?php threeddx_promo_tag( $o['tag'] ?? '', 'white' ); ?>
						<h3 class="text-xl font-medium leading-[1.4] text-white"><?php echo esc_html( $o['title'] ); ?></h3>
						<?php if ( $orange ) : ?>
							<?php foreach ( threeddx_promo_pairs( $o['rows'] ?? '' ) as $row ) : ?>
								<p class="flex w-full flex-wrap items-center gap-x-6 gap-y-1">
									<span class="min-w-0 flex-1 text-base font-light leading-[1.4] tracking-[-0.16px]"><?php echo esc_html( $row[0] ); ?></span>
									<span class="whitespace-nowrap text-xl font-medium leading-[1.4]"><?php echo esc_html( $row[1] ); ?></span>
								</p>
							<?php endforeach; ?>
							<?php if ( ! empty( $o['text'] ) ) : ?>
								<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-white/85"><?php echo esc_html( $o['text'] ); ?></p>
							<?php endif; ?>
						<?php else : ?>
							<?php if ( ! empty( $o['text'] ) ) : ?>
								<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-white/80"><?php echo esc_html( $o['text'] ); ?></p>
							<?php endif; ?>
							<span class="flex-1" aria-hidden="true"></span>
							<div class="flex flex-wrap gap-x-10 gap-y-4">
								<?php foreach ( threeddx_promo_pairs( $o['rows'] ?? '' ) as $row ) : ?>
									<p class="flex flex-col gap-1">
										<span class="text-[32px] font-bold !leading-[1.2] tracking-[-0.96px] md:text-[36px] md:tracking-[-1.08px]"><?php echo esc_html( $row[0] ); ?></span>
										<span class="text-base font-light leading-[1.4] tracking-[-0.16px] text-white/70"><?php echo esc_html( $row[1] ); ?></span>
									</p>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<div class="flex flex-wrap items-center gap-6">
			<?php threeddx_promo_button( get_sub_field( 'button' ), 'white' ); ?>
			<?php threeddx_promo_link( get_sub_field( 'link' ), true ); ?>
		</div>
	</div>
</section>
