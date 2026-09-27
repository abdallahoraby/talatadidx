<?php
/**
 * Cards: Delivery Options layout (cards_delivery-options).
 *
 * "Choose Digital or Physical Production" — a badge + heading intro,
 * two side-by-side themed comparison cards (icon, description, checklist),
 * followed by a full-width photo. Spacing and type follow the Figma
 * "Guide Delivery Section" frame.
 *
 * @package threeddx
 */

$badge        = get_sub_field( 'badge' );
$heading      = get_sub_field( 'heading' );
$cards        = get_sub_field( 'cards' );
$bottom_image = get_sub_field( 'bottom_image' );
$corner_class = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );

$themes = array(
	'primary'   => array(
		'icon_bg' => 'bg-primary-500/[0.18]',
		'accent'  => 'text-primary-500',
		'check'   => 'bg-primary-500/[0.18]',
	),
	'secondary' => array(
		'icon_bg' => 'bg-secondary-500/[0.12]',
		'accent'  => 'text-secondary-500',
		'check'   => 'bg-secondary-500/[0.18]',
	),
);
?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 lg:px-20 font-sans">

	<?php if ( $badge || $heading ) : ?>
		<div class="mx-auto mb-10 flex max-w-4xl flex-col items-center gap-4 text-center">

			<?php if ( $badge ) : ?>
				<span class="inline-flex items-center rounded-[40px] border border-primary-500/30 px-3 py-2 text-base font-medium leading-[1.4] tracking-[-0.16px] text-primary-500">
					<?php echo esc_html( $badge ); ?>
				</span>
			<?php endif; ?>

			<?php if ( $heading ) : ?>
				<h2 class="text-3xl font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[48px]">
					<?php echo wp_kses_post( $heading ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</h2>
			<?php endif; ?>

		</div>
	<?php endif; ?>

	<?php if ( ! empty( $cards ) && is_array( $cards ) ) : ?>

		<div class="grid gap-6 text-left md:grid-cols-2 md:gap-8"<?php echo threeddx_reveal_group( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

			<?php foreach ( $cards as $index => $card ) :
				$theme_key = $card['theme'] ?? 'primary';
				$theme     = $themes[ $theme_key ] ?? $themes['primary'];
			?>

				<article class="flex flex-col gap-4 rounded-[32px] border border-[#F3F4F6] bg-white p-6 shadow-[3px_2px_15px_rgba(0,0,0,0.06)] md:p-[33px]"<?php echo 0 === $index ? threeddx_card_outline( '#F2701D', '#CE5B17' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

					<div class="flex items-center gap-4">
						<?php if ( ! empty( $card['icon']['url'] ) ) : ?>
							<span class="flex h-[52px] w-[52px] flex-shrink-0 items-center justify-center rounded-[14px] <?php echo esc_attr( $theme['icon_bg'] ); ?>">
								<img
									src="<?php echo esc_url( $card['icon']['url'] ); ?>"
									alt="<?php echo esc_attr( $card['icon']['alt'] ?? '' ); ?>"
									class="h-[26px] w-[26px] object-contain"
									loading="lazy"
								>
							</span>
						<?php endif; ?>

						<?php if ( ! empty( $card['title'] ) ) : ?>
							<span class="text-[22px] font-normal leading-normal text-neutral-900">
								<?php echo esc_html( $card['title'] ); ?>
							</span>
						<?php endif; ?>
					</div>

					<?php if ( ! empty( $card['description'] ) ) : ?>
						<p class="max-w-[460px] text-[15px] leading-[23.25px] text-[#4D4D4D]">
							<?php echo esc_html( $card['description'] ); ?>
						</p>
					<?php endif; ?>

					<?php if ( ! empty( $card['list_heading'] ) || ! empty( $card['points'] ) ) : ?>
						<div class="flex flex-col gap-2">
							<?php if ( ! empty( $card['list_heading'] ) ) : ?>
								<p class="text-base font-medium leading-[1.4] tracking-[-0.16px] <?php echo esc_attr( $theme['accent'] ); ?>">
									<?php echo esc_html( $card['list_heading'] ); ?>
								</p>
							<?php endif; ?>

							<?php if ( ! empty( $card['points'] ) && is_array( $card['points'] ) ) : ?>
								<ul class="space-y-2"<?php echo threeddx_reveal_group( 'point' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
									<?php foreach ( $card['points'] as $point ) : ?>
										<li class="flex min-h-7 items-center gap-3">
											<span class="flex h-5 w-5 flex-none items-center justify-center rounded-[10px] <?php echo esc_attr( $theme['check'] ); ?>">
												<svg class="h-3 w-3 <?php echo esc_attr( $theme['accent'] ); ?>" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
													<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
												</svg>
											</span>
											<span class="text-base font-medium leading-[1.4] tracking-[-0.16px] text-[#333333]">
												<?php echo esc_html( $point['text'] ?? '' ); ?>
											</span>
										</li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
						</div>
					<?php endif; ?>

				</article>

			<?php endforeach; ?>

		</div>

	<?php endif; ?>

	<?php if ( ! empty( $bottom_image['url'] ) ) : ?>
		<div class="mt-8 overflow-hidden bg-neutral-100 <?php echo esc_attr( $corner_class ?: 'rounded-3xl' ); ?>">
			<img
				src="<?php echo esc_url( $bottom_image['url'] ); ?>"
				alt="<?php echo esc_attr( ! empty( $bottom_image['alt'] ) ? $bottom_image['alt'] : wp_strip_all_tags( (string) $heading ) ); ?>"
				class="h-[240px] w-full object-cover md:h-[311px]"
				loading="lazy"
			>
		</div>
	<?php endif; ?>

</section>
