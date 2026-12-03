<?php
/**
 * Cards: Centred Options layout (cards_centred-options).
 *
 * "Components and restoration alignment" (Implant-Supported, Figma
 * 7518:40859): a centred badge, heading and intro, then numbered option
 * cards side by side and a centred closing line, each 24px apart.
 *
 * The cards share the Key Benefits card look: 1px #E6E6E6 frame, 24px
 * corners, 25px padding, a 46px number chip, a bold 20px title and a 16px
 * #999 description. Phones stack the cards.
 *
 * "Photo" cards (Night Guards "Occlusal Appliances Designed for the Clinical
 * Objective", Figma 7518:40974): a soft-shadowed white card, 24px corners and
 * 25px padding, holding a 574x328 photo, the number chip beside a bold 24px
 * title, #666 copy and a cyan-labelled checklist, 16px apart.
 *
 * @package threeddx
 */

$badge   = get_sub_field( 'badge' );
$heading = get_sub_field( 'heading' );
$intro   = get_sub_field( 'intro' );
$cards   = get_sub_field( 'cards' );
$closing = get_sub_field( 'closing' );
$photo   = 'photo' === get_sub_field( 'card_style' );

$check = '<svg class="h-3 w-3" viewBox="0 0 12 12" fill="none" aria-hidden="true"><path d="M10 3 4.5 8.5 2 6" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>';

$cards = is_array( $cards ) ? array_values( $cards ) : array();
$cols  = min( max( count( $cards ), 1 ), 3 );
?>

<section class="mx-auto max-w-7xl px-4 font-sans md:px-10 xl:px-20"<?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="flex flex-col items-center gap-6 text-center">

		<?php if ( $badge || $heading || $intro ) : ?>
			<div class="flex max-w-[1002px] flex-col items-center gap-4"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php if ( $badge ) : ?>
					<span class="inline-flex items-center rounded-[40px] border border-primary-500/30 px-3 py-2 text-base font-medium leading-[1.4] tracking-[-0.16px] text-primary-500">
						<?php echo esc_html( $badge ); ?>
					</span>
				<?php endif; ?>
				<?php if ( $heading ) : ?>
					<h2 class="text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[40px] xl:text-[48px] xl:tracking-[-1.44px]">
						<?php echo wp_kses_post( $heading ); ?>
					</h2>
				<?php endif; ?>
				<?php if ( $intro ) : ?>
					<?php // Light 20px #4D4D4D; new lines are kept and <strong> lines read bold. ?>
					<p class="text-lg font-light leading-[1.4] text-[#4D4D4D] md:text-xl [&_strong]:font-bold">
						<?php echo nl2br( wp_kses( trim( $intro ), array( 'strong' => array() ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $cards ) : ?>
			<div class="grid w-full gap-6 text-left md:gap-8 <?php echo 3 === $cols ? 'md:grid-cols-3' : ( 2 === $cols ? 'md:grid-cols-2' : '' ); ?>"<?php echo threeddx_reveal_group( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php foreach ( $cards as $index => $card ) : ?>
					<?php if ( $photo ) : ?>
						<?php $points = ! empty( $card['points'] ) && is_array( $card['points'] ) ? $card['points'] : array(); ?>
						<?php // Figma children sit 25px in from the outer edge, 1px border included. ?>
						<article class="flex flex-col gap-4 rounded-3xl border border-[#F3F4F6] bg-white p-6 shadow-[3px_2px_15px_rgba(0,0,0,0.06)]">
							<?php if ( ! empty( $card['image']['url'] ) ) : ?>
								<div class="aspect-[574/328] overflow-hidden rounded-2xl bg-neutral-100">
									<img src="<?php echo esc_url( $card['image']['url'] ); ?>" alt="<?php echo esc_attr( threeddx_image_alt( $card['image'], $card['title'] ?? '' ) ); ?>" class="h-full w-full object-cover" loading="lazy">
								</div>
							<?php endif; ?>
							<div class="flex items-center gap-4">
								<span class="flex h-[46px] w-[46px] flex-none items-center justify-center rounded-xl bg-primary-500/[0.14] font-grotesk text-xl font-bold leading-7 <?php echo 0 === $index ? 'text-primary-600' : 'text-primary-500'; ?>">
									<?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?>
								</span>
								<?php if ( ! empty( $card['title'] ) ) : ?>
									<h3 class="text-xl font-bold leading-[1.2] text-neutral-900 md:text-2xl md:!leading-[1.2]"><?php echo esc_html( $card['title'] ); ?></h3>
								<?php endif; ?>
							</div>
							<?php if ( ! empty( $card['text'] ) ) : ?>
								<p class="text-base font-medium leading-[1.4] tracking-[-0.16px] text-[#666666]"><?php echo esc_html( $card['text'] ); ?></p>
							<?php endif; ?>
							<?php if ( ! empty( $card['points_label'] ) || $points ) : ?>
								<div class="flex flex-col gap-3">
									<?php if ( ! empty( $card['points_label'] ) ) : ?>
										<p class="text-base font-medium leading-[1.4] tracking-[-0.16px] text-primary-500"><?php echo esc_html( $card['points_label'] ); ?></p>
									<?php endif; ?>
									<?php if ( $points ) : ?>
										<ul class="flex flex-col gap-3">
											<?php foreach ( $points as $point ) : ?>
												<li class="flex gap-3">
													<span class="flex h-7 flex-none items-center">
														<span class="flex h-5 w-5 items-center justify-center rounded-[10px] bg-primary-500/[0.18] text-primary-500"><?php echo $check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
													</span>
													<span class="py-[3px] text-base font-medium leading-[1.4] tracking-[-0.16px] text-[#333333]"><?php echo esc_html( $point['text'] ?? '' ); ?></span>
												</li>
											<?php endforeach; ?>
										</ul>
									<?php endif; ?>
								</div>
							<?php endif; ?>
						</article>
						<?php continue; ?>
					<?php endif; ?>
					<article class="flex flex-col gap-4 rounded-3xl border border-[#E6E6E6] bg-white p-[25px]">
						<span class="flex h-[46px] w-[46px] items-center justify-center rounded-xl bg-primary-500/[0.14] font-grotesk text-xl font-bold leading-7 text-primary-500">
							<?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?>
						</span>
						<?php if ( ! empty( $card['title'] ) ) : ?>
							<h3 class="text-xl font-bold leading-[1.4] text-neutral-900"><?php echo esc_html( $card['title'] ); ?></h3>
						<?php endif; ?>
						<?php if ( ! empty( $card['text'] ) ) : ?>
							<p class="min-h-[66px] text-base font-medium leading-[1.4] tracking-[-0.16px] text-neutral-400"><?php echo esc_html( $card['text'] ); ?></p>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( $closing ) : ?>
			<p class="text-lg font-light leading-[1.4] text-[#4D4D4D] md:text-xl">
				<?php echo esc_html( $closing ); ?>
			</p>
		<?php endif; ?>

	</div>
</section>
