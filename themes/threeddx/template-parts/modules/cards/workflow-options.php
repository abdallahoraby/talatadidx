<?php
/**
 * Cards: Workflow Options layout (cards_workflow-options).
 *
 * "Digital Zirconia Workflow" — a badge + heading + description intro, then
 * a stack of themed option panels, each pairing an icon/title/description
 * on the left with one or two white detail cards (heading + checklist) on
 * the right.
 *
 * Figma (Final Restorations 2846:24642, at 1440px): standard pill, 16px to a
 * 48/1.2 heading (a <sup> is set in Bebas Neue 25.8px), 16px to a medium
 * 20px #4D4D4D lead, then 32px to the panels, 32px apart. Each panel: 40px
 * padding, 24px radius, a 459px text column (white 56px icon tile with a 1px
 * #F3F4F6 border and 16px radius, a bold 24px cyan-950 title, medium 16px
 * #4D4D4D text, 16px apart), 80px to the detail cards, which share the rest
 * of the row 24px apart, equal height, centred against the text: white,
 * 1px tinted border, 12px radius, 24px padding, a bold 16px heading over a
 * check list (8px apart) and an optional bold 14px note 24px below.
 *
 * @package threeddx
 */

$badge       = get_sub_field( 'badge' );
$heading     = get_sub_field( 'heading' );
$description = get_sub_field( 'description' );
$options     = get_sub_field( 'options' );

$themes = array(
	'primary'   => array(
		'panel' => 'bg-primary-50 border-[#BCE7FE]',
		'box'   => 'border-primary-100',
		'chip'  => 'bg-primary-500/[0.18] text-primary-500',
	),
	'secondary' => array(
		'panel' => 'bg-secondary-50 border-secondary-200',
		'box'   => 'border-secondary-100',
		'chip'  => 'bg-secondary-500/[0.18] text-secondary-500',
	),
);
?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 xl:px-20 font-sans [font-optical-sizing:none]">

	<?php if ( $badge || $heading || $description ) : ?>
		<div class="mb-8 flex flex-col items-start gap-4">
			<?php if ( $badge ) : ?>
				<span class="inline-flex items-center rounded-[40px] border border-primary-500/30 px-3 py-2 text-base font-medium leading-[1.4] tracking-[-0.16px] text-primary-500">
					<?php echo esc_html( $badge ); ?>
				</span>
			<?php endif; ?>

			<?php if ( $heading ) : ?>
				<h2 class="text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[40px] xl:text-[48px] [&_sup]:font-display [&_sup]:text-[0.5375em] [&_sup]:font-normal [&_sup]:leading-none [&_sup]:tracking-normal">
					<?php echo $heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</h2>
			<?php endif; ?>

			<?php if ( $description ) : ?>
				<p class="text-[18px] font-medium leading-[1.4] text-[#4D4D4D] md:text-xl">
					<?php echo esc_html( $description ); ?>
				</p>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<?php if ( ! empty( $options ) && is_array( $options ) ) : ?>
		<div class="flex flex-col gap-8"<?php echo threeddx_reveal_group( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php foreach ( $options as $index => $option ) :
				$theme = isset( $themes[ $option['theme'] ?? '' ] ) ? $themes[ $option['theme'] ] : $themes['primary'];
			?>
				<div
					class="rounded-3xl border p-6 md:p-10 <?php echo esc_attr( $theme['panel'] ); ?>"
					<?php if ( 1 === $index ) : ?>
						<?php // Second card: orange spinning outline instead of the default cyan/blue. ?>
						<?php echo threeddx_card_outline( '#F2701D', '#CE5B17' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php endif; ?>
				>
					<?php // Figma (Batch 1 8630:9007): copy and boxes top-aligned. ?>
					<div class="flex flex-col gap-8 min-[1100px]:flex-row min-[1100px]:items-start min-[1100px]:gap-10 xl:gap-20">

						<div class="flex flex-col gap-4 text-left min-[1100px]:w-[38.25%] min-[1100px]:flex-none">
							<?php if ( ! empty( $option['icon']['url'] ) ) : ?>
								<span class="flex h-14 w-14 items-center justify-center rounded-2xl border border-[#F3F4F6] bg-white">
									<img
										src="<?php echo esc_url( $option['icon']['url'] ); ?>"
										alt="<?php echo esc_attr( $option['icon']['alt'] ?? '' ); ?>"
										class="h-6 w-6 object-contain"
										loading="lazy"
									>
								</span>
							<?php endif; ?>

							<?php if ( ! empty( $option['title'] ) ) : ?>
								<h3 class="text-2xl font-bold leading-[1.2] text-primary-950">
									<?php echo esc_html( $option['title'] ); ?>
								</h3>
							<?php endif; ?>

							<?php if ( ! empty( $option['description'] ) ) :
								$paragraphs = preg_split( '/\r\n\s*\r\n|\n\s*\n/', trim( $option['description'] ) );
							?>
								<div class="space-y-[22.4px] text-base font-medium leading-[1.4] tracking-[-0.16px] text-[#4D4D4D]">
									<?php foreach ( $paragraphs as $paragraph ) :
										$paragraph = trim( $paragraph );
										if ( '' === $paragraph ) {
											continue;
										}
									?>
										<p><?php echo esc_html( $paragraph ); ?></p>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
						</div>

						<?php if ( ! empty( $option['panels'] ) && is_array( $option['panels'] ) ) : ?>
							<div class="flex min-w-0 flex-1 flex-col gap-6 md:flex-row">
								<?php foreach ( $option['panels'] as $panel ) : ?>
									<div class="flex flex-1 flex-col gap-6 rounded-xl border bg-white p-6 text-left <?php echo esc_attr( $theme['box'] ); ?>">

										<div class="flex flex-col gap-2">
											<?php if ( ! empty( $panel['heading'] ) ) : ?>
												<p class="text-base font-bold leading-[1.4] tracking-[-0.16px] text-[#1A1A1A]">
													<?php echo esc_html( $panel['heading'] ); ?>
												</p>
											<?php endif; ?>

											<?php if ( ! empty( $panel['points'] ) && is_array( $panel['points'] ) ) : ?>
												<ul class="flex flex-col gap-2"<?php echo threeddx_reveal_group( 'point' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
													<?php foreach ( $panel['points'] as $point ) : ?>
														<li class="flex gap-3">
															<span class="flex h-7 flex-none items-center">
																<span class="flex h-5 w-5 items-center justify-center rounded-[10px] <?php echo esc_attr( $theme['chip'] ); ?>">
																	<svg class="h-3 w-3" viewBox="0 0 12 12" fill="none" aria-hidden="true"><path d="M10 3 4.5 8.5 2 6" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
																</span>
															</span>
															<span class="flex min-h-7 items-center text-base font-medium leading-[1.4] tracking-[-0.16px] text-[#333333]">
																<?php echo esc_html( $point['text'] ?? '' ); ?>
															</span>
														</li>
													<?php endforeach; ?>
												</ul>
											<?php endif; ?>
										</div>

										<?php if ( ! empty( $panel['note'] ) ) : ?>
											<p class="text-sm font-bold leading-[1.4] text-[#1A1A1A]">
												<?php echo esc_html( $panel['note'] ); ?>
											</p>
										<?php endif; ?>

									</div>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>

					</div>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

</section>
