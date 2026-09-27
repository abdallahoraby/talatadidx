<?php
/**
 * Cards: Support Tiers layout (cards_support-tiers).
 *
 * "Choose the Level of Support That Fits Your Workflow" — a dark gradient
 * banner (same shell as workflow_cards) holding a badge/heading/subheading
 * intro and 3 icon-led cards: two stacked on the left, one tall card on the
 * right, each made of one or more labeled, color-coded checklist sections.
 *
 * @package threeddx
 */

$background_image = get_sub_field( 'background_image' );
$badge             = get_sub_field( 'badge' );
$heading           = get_sub_field( 'heading' );
$subheading        = get_sub_field( 'subheading' );
$cards             = get_sub_field( 'cards' );
$corner_class      = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );

$bg_url = ! empty( $background_image['url'] ) ? $background_image['url'] : null;

$section_themes = array(
	'primary'   => array( 'text' => 'text-primary-400', 'check' => 'bg-primary-500' ),
	'secondary' => array( 'text' => 'text-secondary-500', 'check' => 'bg-secondary-500' ),
);

$grid_position_classes = array(
	0 => 'lg:col-start-1 lg:row-start-1',
	1 => 'lg:col-start-1 lg:row-start-2',
	2 => 'lg:col-start-2 lg:row-start-1 lg:row-span-2',
);
?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 lg:px-20 font-sans">
	<div
		class="relative overflow-hidden rounded-[2.5rem] bg-cover px-6 py-16 text-center shadow-lg md:px-16 md:py-20 <?php echo esc_attr( $corner_class ); ?>"
		<?php if ( $bg_url ) : ?>
			style="background-image: url('<?php echo esc_url( $bg_url ); ?>');"
		<?php endif; ?>
	>
		<div class="relative z-10">

			<?php if ( $badge || $heading || $subheading ) : ?>
				<div class="mx-auto mb-12 max-w-3xl text-center">

					<?php if ( $badge ) : ?>
						<span class="inline-flex items-center rounded-full border border-white/20 bg-white/10 px-4 py-2 text-white/90 backdrop-blur-md">
							<?php echo esc_html( $badge ); ?>
						</span>
					<?php endif; ?>

					<?php if ( $heading ) : ?>
						<h2 class="mt-4 text-3xl font-bold leading-tight text-white md:text-5xl">
							<?php echo $heading; ?>
						</h2>
					<?php endif; ?>

					<?php if ( $subheading ) : ?>
						<p class="mt-4 text-white/80 text-xl">
							<?php echo esc_html( $subheading ); ?>
						</p>
					<?php endif; ?>

				</div>
			<?php endif; ?>

			<?php if ( ! empty( $cards ) && is_array( $cards ) ) : ?>

				<div class="grid gap-6 text-left lg:grid-cols-2 lg:grid-rows-2"<?php echo threeddx_reveal_group( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

					<?php foreach ( $cards as $index => $card ) :
						$grid_class = $grid_position_classes[ $index ] ?? '';
					?>
						<article class="flex flex-col rounded-[32px] border border-white/10 bg-white/5 p-8 <?php echo esc_attr( $grid_class ); ?>">

							<div class="mb-4 flex items-center gap-3">
								<?php if ( ! empty( $card['icon']['url'] ) ) : ?>
									<span class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-full bg-white/10">
										<img
											src="<?php echo esc_url( $card['icon']['url'] ); ?>"
											alt="<?php echo esc_attr( $card['icon']['alt'] ?? '' ); ?>"
											class="h-5 w-5 object-contain"
											loading="lazy"
										>
									</span>
								<?php endif; ?>

								<?php if ( ! empty( $card['title'] ) ) : ?>
									<h3 class="text-lg font-bold text-white">
										<?php echo esc_html( $card['title'] ); ?>
									</h3>
								<?php endif; ?>
							</div>

							<?php if ( ! empty( $card['description'] ) ) : ?>
								<p class="mb-4 text-white/70 text-xl">
									<?php echo esc_html( $card['description'] ); ?>
								</p>
							<?php endif; ?>

							<?php if ( ! empty( $card['sections'] ) && is_array( $card['sections'] ) ) : ?>
								<div class="space-y-5">
									<?php foreach ( $card['sections'] as $section ) :
										$section_theme_key = $section['theme'] ?? 'primary';
										$section_theme      = $section_themes[ $section_theme_key ] ?? $section_themes['primary'];
									?>
										<div>
											<?php if ( ! empty( $section['title'] ) ) : ?>
												<p class="mb-1 font-bold text-xl <?php echo esc_attr( $section_theme['text'] ); ?>">
													<?php echo esc_html( $section['title'] ); ?>
												</p>
											<?php endif; ?>

											<?php if ( ! empty( $section['label'] ) ) : ?>
												<p class="mb-2 text-sm <?php echo esc_attr( $section_theme['text'] ); ?>">
													<?php echo esc_html( $section['label'] ); ?>
												</p>
											<?php endif; ?>

											<?php if ( ! empty( $section['points'] ) && is_array( $section['points'] ) ) : ?>
												<ul class="space-y-2"<?php echo threeddx_reveal_group( 'point' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
													<?php foreach ( $section['points'] as $point ) : ?>
														<li class="flex items-center gap-2">
															<span class="flex h-4 w-4 flex-none items-center justify-center rounded-full <?php echo esc_attr( $section_theme['check'] ); ?>">
																<svg class="h-2.5 w-2.5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
																	<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
																</svg>
															</span>
															<span class="text-sm text-white/80">
																<?php echo esc_html( $point['text'] ?? '' ); ?>
															</span>
														</li>
													<?php endforeach; ?>
												</ul>
											<?php endif; ?>
										</div>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>

						</article>
					<?php endforeach; ?>

				</div>

			<?php endif; ?>

		</div>
	</div>
</section>
