<?php
/**
 * Promo: Dark Options (promo_dark-options). Promotions "Chairside Assistance"
 * (Figma 10423:15127): a navy-to-teal band (-68deg, #032B3C at -12.3% to
 * #3D7E96 at 155.5%), 56px top and bottom, in two columns 72px apart:
 *
 *  - left (520px, as tall as the cards): #66D1ED eyebrow, 48/1.2 white
 *    heading, light white-at-80% line, then at the foot an orange button
 *    beside a white outlined one, 24px apart;
 *  - right, 20px apart:
 *    "glass" card: white at 7% with a 1px white-at-16% line, 32px padding,
 *      24px corners: a 44px cyan-tinted icon beside a 24/1.2 bold title, a
 *      light white-at-75% line, then the prices ("price | label" lines) in
 *      boxes (white at 6%, 1px white-at-12%, 16px corners, 24x20 padding): a
 *      pin and light 14px label over a 40/1.1 bold price;
 *    "orange" card (now the cyan "Prepaid bundle" card): a #00A1D6 to #055C99
 *      gradient with two rings, the star tag, 24/1.2 bold title, a check line
 *      (the first row's text) and a clock line (the text), beside a glass box
 *      holding the first row's price at 40/1.1 bold.
 *
 * @package threeddx
 */

$options = array_values( array_filter( (array) get_sub_field( 'options' ), fn( $o ) => ! empty( $o['title'] ) ) );

$asset = get_template_directory_uri() . '/assets/figma-2026-12/promo/';

threeddx_promo_section_open( 'bg-[linear-gradient(-68deg,#032B3C_-12.316%,#3D7E96_155.51%)]' );
?>
	<div class="mx-auto flex max-w-7xl flex-col gap-10 px-4 md:px-10 min-[1024px]:flex-row min-[1024px]:items-stretch xl:gap-[72px] xl:px-20">
		<div class="flex flex-col items-start gap-6 min-[1024px]:w-[40%] min-[1024px]:flex-none xl:w-[520px]"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php if ( get_sub_field( 'eyebrow' ) ) : ?>
				<p class="text-sm font-bold uppercase leading-[1.4] text-[#66D1ED]"><?php echo esc_html( get_sub_field( 'eyebrow' ) ); ?></p>
			<?php endif; ?>
			<h2 class="text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-white md:text-[40px] xl:text-[48px]"><?php echo esc_html( get_sub_field( 'heading' ) ); ?></h2>
			<?php if ( get_sub_field( 'intro' ) ) : ?>
				<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-white/80 min-[1024px]:flex-1"><?php echo esc_html( get_sub_field( 'intro' ) ); ?></p>
			<?php endif; ?>
			<div class="flex flex-wrap items-center gap-x-4 gap-y-3 pt-4">
				<?php threeddx_promo_button( get_sub_field( 'button' ) ); ?>
				<?php threeddx_promo_button( get_sub_field( 'link' ), 'outline-white' ); ?>
			</div>
		</div>
		<?php if ( $options ) : ?>
			<div class="flex min-w-0 flex-1 flex-col gap-5"<?php echo threeddx_reveal_group( 'card', '', false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php foreach ( $options as $o ) : ?>
					<?php
					$orange = 'orange' === ( $o['style'] ?? 'glass' );
					$rows   = threeddx_promo_pairs( $o['rows'] ?? '' );
					?>
					<?php if ( $orange ) : ?>
						<div class="relative flex flex-col gap-7 overflow-hidden rounded-3xl bg-gradient-to-r from-[#00A1D6] to-[#055C99] p-6 text-white shadow-[0_16px_40px_-8px_rgba(0,128,204,0.35)] md:flex-row md:items-center md:p-8">
							<img src="<?php echo esc_url( $asset . 'ring-1.svg' ); ?>" width="280" height="280" alt="" class="pointer-events-none absolute right-[-152px] top-[-120px]" aria-hidden="true">
							<img src="<?php echo esc_url( $asset . 'ring-2.svg' ); ?>" width="220" height="220" alt="" class="pointer-events-none absolute right-[-152px] top-[30px]" aria-hidden="true">
							<div class="relative flex min-w-0 flex-1 flex-col items-start gap-3">
								<?php if ( ! empty( $o['tag'] ) ) : ?>
									<span class="inline-flex items-center gap-1.5 rounded-full bg-white/[0.18] px-3 py-1.5 text-xs font-bold uppercase leading-[1.4]"><img src="<?php echo esc_url( $asset . 'star.svg' ); ?>" width="12" height="12" alt=""><?php echo esc_html( $o['tag'] ); ?></span>
								<?php endif; ?>
								<h3 class="text-2xl font-bold !leading-[1.2] text-white"><?php echo esc_html( $o['title'] ); ?></h3>
								<?php if ( ! empty( $rows[0][0] ) ) : ?>
									<p class="flex items-center gap-2.5 text-sm font-light leading-[1.4]"><img src="<?php echo esc_url( $asset . 'check-white.svg' ); ?>" width="18" height="18" alt="" class="flex-none"><?php echo esc_html( $rows[0][0] ); ?></p>
								<?php endif; ?>
								<?php if ( ! empty( $o['text'] ) ) : ?>
									<p class="flex items-center gap-2.5 text-sm font-light leading-[1.4] text-white/90"><img src="<?php echo esc_url( $asset . 'clock.svg' ); ?>" width="18" height="18" alt="" class="flex-none"><?php echo esc_html( $o['text'] ); ?></p>
								<?php endif; ?>
							</div>
							<?php if ( ! empty( $rows[0][1] ) ) : ?>
								<p class="relative self-start whitespace-nowrap rounded-[20px] border border-white/30 bg-white/[0.14] px-[26px] py-5 text-center text-[32px] font-bold !leading-[1.1] md:self-auto xl:text-[40px]"><?php echo esc_html( $rows[0][1] ); ?></p>
							<?php endif; ?>
						</div>
					<?php else : ?>
						<div class="flex flex-col gap-6 rounded-3xl border border-white/[0.16] bg-white/[0.07] p-6 text-white md:p-8">
							<div class="flex items-center gap-4">
								<span class="flex h-11 w-11 flex-none items-center justify-center rounded-xl bg-[rgba(0,161,213,0.2)]"><img src="<?php echo esc_url( $asset . 'csa-glyph.svg' ); ?>" width="22" height="22" alt=""></span>
								<h3 class="text-2xl font-bold !leading-[1.2] text-white"><?php echo esc_html( $o['title'] ); ?></h3>
							</div>
							<?php if ( ! empty( $o['text'] ) ) : ?>
								<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-white/75"><?php echo esc_html( $o['text'] ); ?></p>
							<?php endif; ?>
							<?php if ( $rows ) : ?>
								<div class="grid gap-4 md:grid-cols-2">
									<?php foreach ( $rows as $row ) : ?>
										<p class="flex flex-col gap-1.5 rounded-2xl border border-white/[0.12] bg-white/[0.06] px-6 py-5">
											<span class="flex items-center gap-2 text-sm font-light leading-[1.4] text-white/75"><img src="<?php echo esc_url( $asset . 'pin.svg' ); ?>" width="16" height="16" alt=""><?php echo esc_html( $row[1] ); ?></span>
											<span class="text-[32px] font-bold !leading-[1.1] xl:text-[40px]"><?php echo esc_html( $row[0] ); ?></span>
										</p>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
