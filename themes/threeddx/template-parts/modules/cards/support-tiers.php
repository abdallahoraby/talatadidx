<?php
/**
 * Cards: Support Tiers layout (cards_support-tiers).
 *
 * "Choose the Level of Support That Fits Your Workflow" — a dark banner
 * holding a badge/heading/subheading intro and 3 icon-led glass cards: two
 * stacked on the left, one tall card on the right, each made of one or more
 * labeled, color-coded checklist sections.
 *
 * Figma (4306:18188, at 1440px): 80px panel padding, 40px radius; a 759px
 * centred intro, 48px above a 1120px grid of two 544px columns, 32px apart.
 * Cards use the shared glass style (.pw-card, _pathway-card.scss): white 4%
 * fill, 1px white 8% border, 32px radius, 4px backdrop blur. Left cards have
 * 24/32px padding and 24px between their header and checklist; the tall
 * right card has 32px padding and 40px between its header and each group.
 *
 * @package threeddx
 */

$background_image = get_sub_field( 'background_image' );
$badge             = get_sub_field( 'badge' );
$heading           = get_sub_field( 'heading' );
$subheading        = get_sub_field( 'subheading' );
$cards             = get_sub_field( 'cards' );

$bg_url = ! empty( $background_image['url'] ) ? $background_image['url'] : null;

// Group title, label and check-chip colours per section theme.
$section_themes = array(
	'primary'   => array( 'text' => 'text-primary-400', 'chip' => 'bg-primary-500/[0.14] text-primary-500' ),
	'secondary' => array( 'text' => 'text-secondary-500', 'chip' => 'bg-secondary-500/[0.18] text-secondary-500' ),
);

$grid_position_classes = array(
	0 => 'lg:col-start-1 lg:row-start-1 md:px-8 md:py-6',
	1 => 'lg:col-start-1 lg:row-start-2 md:px-8 md:py-6',
	2 => 'lg:col-start-2 lg:row-start-1 lg:row-span-2 md:p-8',
);
?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 xl:px-20 font-sans [font-optical-sizing:none]">
	<div
		class="relative overflow-hidden rounded-[32px] bg-black bg-cover bg-top px-6 py-16 text-center md:rounded-[40px] md:p-16 xl:p-20"
		<?php if ( $bg_url ) : ?>
			style="background-image: url('<?php echo esc_url( $bg_url ); ?>');"
		<?php endif; ?>
	>
		<div class="relative z-10 mx-auto flex max-w-[1120px] flex-col gap-12">

			<?php if ( $badge || $heading || $subheading ) : ?>
				<div class="mx-auto flex max-w-[759px] flex-col items-center gap-4 text-center">

					<?php if ( $badge ) : ?>
						<span class="inline-flex items-center rounded-[40px] border border-white/[0.12] bg-white/[0.08] px-[13px] py-[9px] text-base font-medium leading-[1.4] tracking-[-0.16px] text-white backdrop-blur-md">
							<?php echo esc_html( $badge ); ?>
						</span>
					<?php endif; ?>

					<?php if ( $heading ) : ?>
						<h2 class="text-3xl font-bold !leading-[1.2] tracking-[-0.03em] text-white md:text-[48px]">
							<?php echo $heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</h2>
					<?php endif; ?>

					<?php if ( $subheading ) : ?>
						<p class="text-[18px] font-medium leading-[1.4] text-[#E6E6E6] md:text-xl">
							<?php echo esc_html( $subheading ); ?>
						</p>
					<?php endif; ?>

				</div>
			<?php endif; ?>

			<?php if ( ! empty( $cards ) && is_array( $cards ) ) : ?>

				<div class="grid gap-8 text-left lg:grid-cols-2"<?php echo threeddx_reveal_group( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

					<?php foreach ( $cards as $index => $card ) :
						$grid_class = $grid_position_classes[ $index ] ?? 'md:p-8';
						$is_tall    = 2 === $index;
					?>
						<article class="pw-card flex flex-col p-6 <?php echo esc_attr( $grid_class ); ?> <?php echo $is_tall ? 'gap-10' : 'gap-6'; ?>">

							<?php if ( ! empty( $card['title'] ) || ! empty( $card['description'] ) || ! empty( $card['icon']['url'] ) ) : ?>
								<div class="relative flex flex-col gap-4">
									<div class="flex items-center gap-3">
										<?php if ( ! empty( $card['icon']['url'] ) ) : ?>
											<?php // Figma "Glassy" chip (4306:18188): #8BD7FD at 30% with a 0.4px white 30% rim, plus the glass effect (blur 4) approximated as on the Temporary Restorations "01" chip: a blurred, saturated backdrop, a top-left highlight, a bright top-left inner rim fading to the bottom-right, and a faint cyan/pink dispersion edge. ?>
											<span class="relative isolate flex h-11 w-11 flex-none items-center justify-center rounded-full bg-[#8BD7FD]/30 bg-[radial-gradient(120%_120%_at_25%_20%,rgba(255,255,255,0.45)_0%,rgba(255,255,255,0.1)_45%,rgba(255,255,255,0)_70%)] shadow-[inset_0_0_0_0.4px_rgba(255,255,255,0.3),inset_1px_1px_0.5px_rgba(255,255,255,0.7),inset_-1px_-1px_0.5px_rgba(255,255,255,0.2),inset_0_0_6px_rgba(255,255,255,0.15),0_2px_8px_rgba(0,0,0,0.18)] [backdrop-filter:blur(4px)_saturate(1.4)]">
												<span class="pointer-events-none absolute inset-0 -z-10 rounded-full bg-[conic-gradient(from_200deg,rgba(53,195,252,0.35),rgba(255,120,200,0.3),rgba(255,255,255,0)_45%,rgba(53,195,252,0.3)_75%,rgba(53,195,252,0.35))] [mask-image:radial-gradient(closest-side,transparent_calc(100%-1.5px),#000_calc(100%-0.5px))]" aria-hidden="true"></span>
												<img
													src="<?php echo esc_url( $card['icon']['url'] ); ?>"
													alt="<?php echo esc_attr( $card['icon']['alt'] ?? '' ); ?>"
													class="h-6 w-6 object-contain"
													loading="lazy"
												>
											</span>
										<?php endif; ?>

										<?php if ( ! empty( $card['title'] ) ) : ?>
											<h3 class="text-xl font-bold leading-[1.4] text-neutral-50 md:text-2xl">
												<?php echo esc_html( $card['title'] ); ?>
											</h3>
										<?php endif; ?>
									</div>

									<?php if ( ! empty( $card['description'] ) ) : ?>
										<p class="text-[18px] font-medium leading-[1.4] text-[#E6E6E6] md:text-xl">
											<?php echo esc_html( $card['description'] ); ?>
										</p>
									<?php endif; ?>
								</div>
							<?php endif; ?>

							<?php if ( ! empty( $card['sections'] ) && is_array( $card['sections'] ) ) : ?>
								<?php foreach ( $card['sections'] as $section ) :
									$section_theme_key = $section['theme'] ?? 'primary';
									$section_theme      = $section_themes[ $section_theme_key ] ?? $section_themes['primary'];
								?>
									<div class="relative flex flex-col gap-4">
										<?php if ( ! empty( $section['title'] ) ) : ?>
											<p class="text-xl font-medium leading-[1.4] md:text-2xl <?php echo esc_attr( $section_theme['text'] ); ?>">
												<?php echo esc_html( $section['title'] ); ?>
											</p>
										<?php endif; ?>

										<?php if ( ! empty( $section['label'] ) ) : ?>
											<p class="text-base font-medium leading-[1.4] tracking-[-0.16px] <?php echo esc_attr( $section_theme['text'] ); ?>">
												<?php echo esc_html( $section['label'] ); ?>
											</p>
										<?php endif; ?>

										<?php if ( ! empty( $section['points'] ) && is_array( $section['points'] ) ) : ?>
											<ul class="flex flex-col gap-2"<?php echo threeddx_reveal_group( 'point' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
												<?php foreach ( $section['points'] as $point ) : ?>
													<li class="flex min-h-[28px] gap-3">
														<span class="mt-1 flex h-5 w-5 flex-none items-center justify-center rounded-[10px] <?php echo esc_attr( $section_theme['chip'] ); ?>">
															<svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true">
																<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
															</svg>
														</span>
														<span class="pt-[3px] text-base font-medium leading-[1.4] tracking-[-0.16px] text-white">
															<?php echo esc_html( $point['text'] ?? '' ); ?>
														</span>
													</li>
												<?php endforeach; ?>
											</ul>
										<?php endif; ?>
									</div>
								<?php endforeach; ?>
							<?php endif; ?>

						</article>
					<?php endforeach; ?>

				</div>

			<?php endif; ?>

		</div>
	</div>
</section>
