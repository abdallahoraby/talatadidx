<?php
/**
 * Cards: Delivery Pathways layout (cards_delivery-pathways).
 *
 * "Choose How You Want Your Guide Produced" (Guided Surgery, Figma
 * 8202:35931): a dark rounded panel with a centred badge / heading / lead and
 * two glass cards side by side. Each card has a coloured title (cyan or
 * orange), a white subtitle and text, then a coloured "Ideal For" label over
 * a checklist whose ticks take the card's colour.
 *
 * At 1440: a 1280px panel with 32px corners and 60/80px padding, 40px under
 * the header, two 544px cards 32px apart (the shared .pw-card glass, 40px
 * padding). The panel background is the Figma render of its dot-wave image
 * and blurred #0A91B0 glows. Stacked below 768.
 *
 * @package threeddx
 */

$bg         = get_sub_field( 'background_image' );
$badge      = get_sub_field( 'badge' );
$heading    = get_sub_field( 'heading' );
$subheading = get_sub_field( 'subheading' );
$cards      = get_sub_field( 'cards' );
$band       = threeddx_band();

$themes = array(
	'primary'   => array( 'title' => 'text-primary-500', 'label' => 'text-primary-400', 'chip' => 'bg-primary-500/[0.18] text-primary-500' ),
	'secondary' => array( 'title' => 'text-secondary-500', 'label' => 'text-secondary-500', 'chip' => 'bg-secondary-500/[0.18] text-secondary-500' ),
);

$check = '<svg class="h-3 w-3" viewBox="0 0 12 12" fill="none" aria-hidden="true"><path d="M10 3 4.5 8.5 2 6" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>';
?>

<section class="<?php echo esc_attr( $band['class'] ); ?> mx-auto max-w-7xl px-4 font-sans [font-optical-sizing:none] sm:px-6 md:px-10 xl:px-20"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div
		class="relative overflow-hidden rounded-[32px] bg-black bg-cover bg-top px-6 py-12 md:px-10 md:py-[60px] xl:px-20"
		<?php if ( ! empty( $bg['url'] ) ) : ?>
			style="background-image: url('<?php echo esc_url( $bg['url'] ); ?>');"
		<?php endif; ?>
	>

		<?php if ( $badge || $heading || $subheading ) : ?>
			<div class="mx-auto mb-10 flex max-w-[1120px] flex-col items-center gap-4 text-center"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php if ( $badge ) : ?>
					<span class="inline-flex items-center rounded-[40px] border border-white/[0.12] bg-white/[0.08] px-[13px] py-[9px] text-base font-medium leading-[1.4] tracking-[-0.16px] text-[#7ED9F0] backdrop-blur-md">
						<?php echo esc_html( $badge ); ?>
					</span>
				<?php endif; ?>
				<?php if ( $heading || $subheading ) : ?>
					<div class="flex flex-col gap-5">
						<?php if ( $heading ) : ?>
							<h2 class="text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-white md:text-[40px] xl:text-[48px]">
								<?php echo wp_kses_post( $heading ); ?>
							</h2>
						<?php endif; ?>
						<?php if ( $subheading ) : ?>
							<p class="text-[18px] font-medium leading-[1.4] text-[#E6E6E6] md:text-xl"><?php echo esc_html( $subheading ); ?></p>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $cards ) && is_array( $cards ) ) : ?>
			<div class="mx-auto grid max-w-[1120px] gap-6 text-left lg:grid-cols-2 lg:gap-8"<?php echo threeddx_reveal_group( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php foreach ( $cards as $card ) : ?>
					<?php
					$theme  = $themes[ $card['theme'] ?? 'primary' ] ?? $themes['primary'];
					$points = array_filter( (array) ( $card['points'] ?? array() ), fn( $p ) => ! empty( $p['text'] ) );
					?>
					<article class="pw-card flex flex-col gap-6 p-6 md:p-10">
						<div class="flex flex-col gap-3">
							<?php if ( ! empty( $card['title'] ) ) : ?>
								<h3 class="text-[26px] font-bold leading-[1.4] min-[1024px]:text-[32px] <?php echo esc_attr( $theme['title'] ); ?>"><?php echo esc_html( $card['title'] ); ?></h3>
							<?php endif; ?>
							<?php if ( ! empty( $card['subtitle'] ) ) : ?>
								<p class="text-xl font-bold !leading-[1.4] text-white md:text-2xl"><?php echo esc_html( $card['subtitle'] ); ?></p>
							<?php endif; ?>
							<?php if ( ! empty( $card['text'] ) ) : ?>
								<p class="text-base leading-6 text-white/85"><?php echo esc_html( $card['text'] ); ?></p>
							<?php endif; ?>
						</div>
						<?php if ( ! empty( $card['label'] ) || $points ) : ?>
							<div class="flex flex-col gap-2">
								<?php if ( ! empty( $card['label'] ) ) : ?>
									<p class="text-base font-bold leading-[1.4] tracking-[-0.16px] <?php echo esc_attr( $theme['label'] ); ?>"><?php echo esc_html( $card['label'] ); ?></p>
								<?php endif; ?>
								<?php if ( $points ) : ?>
									<ul class="flex flex-col gap-2">
										<?php foreach ( $points as $point ) : ?>
											<li class="flex gap-3">
												<span class="flex h-7 flex-none items-center">
													<span class="flex h-5 w-5 items-center justify-center rounded-[10px] <?php echo esc_attr( $theme['chip'] ); ?>"><?php echo $check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
												</span>
												<span class="py-[3px] text-base font-medium leading-[1.4] tracking-[-0.16px] text-white"><?php echo esc_html( $point['text'] ); ?></span>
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

	</div>
</section>
