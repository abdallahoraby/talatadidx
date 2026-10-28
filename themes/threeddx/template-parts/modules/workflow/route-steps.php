<?php
/**
 * Workflow: Route Steps layout (workflow_route-steps).
 *
 * "How the 3DDX Crown & Bridge Workflow Works" (Crowns & Bridges, Figma
 * 7518:40452): a centred header, then one row per step. A wavy cyan route runs
 * down the middle with a dot at each step; the step card sits on one side and
 * a big faded number with a short phase name on the other, swapping sides
 * every row (card left on rows 1, 3, 5). A button closes the section.
 *
 * Every row draws its own piece of the route: the curve between two dots is
 * a symmetric S, so cut at the row boundary each row holds the same shape
 * (top half in, dot, bottom half out) and rows can grow with their card.
 * At 1440 every row is Figma's fixed 400px, so the dots sit 400px apart and a
 * taller card spills over its row (Implant-Supported, Figma 7518:40703); the
 * route starts 24px (or, on Implant-Supported, 64px) under the header.
 *
 * Phones and tablets stack the cards with the phase name above each one.
 * From 1024 the route sits in a 160px centre column; exact Figma sizes (520px columns,
 * 400px rows, 28px cards) at 1440.
 *
 * @package threeddx
 */

$badge       = get_sub_field( 'badge' );
$heading     = get_sub_field( 'heading' );
$description = get_sub_field( 'description' );
// Veneers (Figma 7518:41153) sets the lead in light #4D4D4D, wrapped at about 500px.
$light_lead  = 'light' === get_sub_field( 'description_style' );
$steps       = get_sub_field( 'steps' );
$button      = get_sub_field( 'button' );
$loose_gap   = 'loose' === get_sub_field( 'route_gap' );
$solid_bg    = 'solid' === get_sub_field( 'background' );

$steps = is_array( $steps ) ? array_values( $steps ) : array();

$check = '<svg class="h-3 w-3" viewBox="0 0 12 12" fill="none" aria-hidden="true"><path d="M10 3 4.5 8.5 2 6" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>';

// One row's piece of the route in Figma's coordinates (route centre x = 640, dot at y = 200 of a 400px row).
$route_in  = 'M640 0C610 70 580 140 640 200';
$route_out = 'M640 200C700 260 670 330 640 400';
?>

<section class="route-steps <?php echo $solid_bg ? 'route-steps--solid bg-primary-50' : 'bg-gradient-to-b from-primary-50 to-white'; ?> px-4 py-16 font-sans md:px-10 xl:px-20"<?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mx-auto max-w-[1280px]">

		<?php if ( $badge || $heading || $description ) : ?>
			<?php // Figma: label, 16px, heading, 16px, 20px lead; the route starts 24px below. ?>
			<div class="flex flex-col items-center gap-4 text-center"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php if ( $badge ) : ?>
					<span class="inline-flex items-center rounded-[40px] border border-primary-500/30 px-3 py-2 text-base font-medium leading-[1.4] tracking-[-0.16px] text-primary-500">
						<?php echo esc_html( $badge ); ?>
					</span>
				<?php endif; ?>
				<?php if ( $heading ) : ?>
					<h2 class="max-w-[960px] text-[32px] xl:max-w-none font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[40px] xl:text-[48px] xl:tracking-[-1.44px]">
						<?php echo wp_kses_post( $heading ); ?>
					</h2>
				<?php endif; ?>
				<?php if ( $description ) : ?>
					<p class="text-lg leading-[1.4] md:text-xl md:leading-[1.4] <?php echo $light_lead ? 'max-w-[500px] font-light text-[#4D4D4D]' : 'font-medium text-neutral-900'; ?>">
						<?php echo esc_html( $description ); ?>
					</p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $steps ) : ?>
			<ol class="mt-10 flex flex-col gap-6 min-[1024px]:mt-6 min-[1024px]:gap-0 <?php echo $loose_gap ? 'xl:mt-16' : ''; ?>"<?php echo threeddx_reveal_group( 'step' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php foreach ( $steps as $index => $step ) : ?>
					<?php
					$card_left  = 0 === $index % 2;
					$is_first   = 0 === $index;
					$is_last    = count( $steps ) - 1 === $index;
					$list_items = ! empty( $step['list_items'] ) && is_array( $step['list_items'] ) ? $step['list_items'] : array();
					$options    = ! empty( $step['options'] ) && is_array( $step['options'] ) ? $step['options'] : array();
					$two_cols   = 'two' === ( $step['list_columns'] ?? 'one' );
					$number     = $index + 1;
					?>
					<li class="route-step grid min-[1024px]:min-h-[400px] xl:h-[400px] xl:grid-rows-[400px] min-[1024px]:grid-cols-[minmax(0,1fr)_160px_minmax(0,1fr)] min-[1024px]:items-center xl:grid-cols-[520px_240px_520px]">

						<?php // Route piece and dot, centre column (hidden on phones). ?>
						<div class="relative hidden self-stretch min-[1024px]:col-start-2 min-[1024px]:row-start-1 min-[1024px]:block" aria-hidden="true">
							<svg class="absolute inset-0 h-full w-full" viewBox="560 0 160 400" preserveAspectRatio="none" fill="none">
								<?php foreach ( array_filter( array( $is_first ? '' : $route_in, $is_last ? '' : $route_out ) ) as $piece ) : ?>
									<path d="<?php echo esc_attr( $piece ); ?>" stroke="#00A1D5" stroke-opacity="0.18" stroke-width="14" stroke-linecap="round" vector-effect="non-scaling-stroke"/>
									<path d="<?php echo esc_attr( $piece ); ?>" stroke="#00A1D5" stroke-width="3" stroke-linecap="round" vector-effect="non-scaling-stroke"/>
								<?php endforeach; ?>
							</svg>
							<span class="absolute left-1/2 top-1/2 flex h-11 w-11 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full bg-primary-500/[0.18]">
								<span class="h-[22px] w-[22px] rounded-full border-4 border-white bg-primary-500"></span>
							</span>
						</div>

						<?php // Phase: the 150px number at 16% and the phase name, on the side facing the card, hugging the route. ?>
						<div class="mb-3 flex items-baseline gap-3 min-[1024px]:row-start-1 min-[1024px]:mb-0 min-[1024px]:block <?php echo $card_left ? 'min-[1024px]:col-start-3' : 'min-[1024px]:col-start-1 min-[1024px]:text-right'; ?>">
							<span class="text-[48px] font-bold leading-none text-primary-500/[0.16] min-[1024px]:relative min-[1024px]:-top-3 min-[1024px]:block min-[1024px]:h-[150px] min-[1024px]:text-[120px] min-[1024px]:leading-[150px] xl:text-[150px]" aria-hidden="true"><?php echo esc_html( $number ); ?></span>
							<?php if ( ! empty( $step['phase'] ) ) : ?>
								<span class="text-xl font-bold leading-[1.2] text-primary-950 min-[1024px]:mt-1 min-[1024px]:block min-[1024px]:text-2xl"><?php echo esc_html( $step['phase'] ); ?></span>
							<?php endif; ?>
						</div>

						<?php // Card: 28px corners, 32px padding, 14px between its parts. ?>
						<article class="flex flex-col gap-[14px] rounded-[28px] border border-[#DCEAF0] bg-white p-6 shadow-[0_24px_24px_rgba(3,43,60,0.28)] min-[1024px]:row-start-1 md:p-8 <?php echo $card_left ? 'min-[1024px]:col-start-1' : 'min-[1024px]:col-start-3'; ?>">
							<p class="text-[13px] font-bold leading-normal tracking-[2.08px] text-primary-500">
								<?php /* translators: %d: step number. */ echo esc_html( sprintf( __( 'STEP %d', 'threeddx' ), $number ) ); ?>
							</p>
							<?php if ( ! empty( $step['title'] ) ) : ?>
								<h3 class="text-2xl font-bold leading-[1.2] tracking-[-0.56px] text-primary-950 md:text-[28px] md:leading-[33.6px]">
									<?php echo esc_html( $step['title'] ); ?>
								</h3>
							<?php endif; ?>
							<?php if ( ! empty( $step['description'] ) ) : ?>
								<div class="flex flex-col gap-[24.8px] text-base leading-[24.8px] text-[#4D4D4D]">
									<?php foreach ( preg_split( '/\R\s*\R/', trim( $step['description'] ) ) as $paragraph ) : ?>
										<p><?php echo esc_html( $paragraph ); ?></p>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>

							<?php if ( ! empty( $step['list_heading'] ) || $list_items ) : ?>
								<?php // Figma: 24px under a single-column list's heading, 12px under a two-column one. ?>
								<div class="flex flex-col <?php echo $two_cols ? 'gap-3' : 'gap-6'; ?>">
									<?php if ( ! empty( $step['list_heading'] ) ) : ?>
										<p class="text-base font-bold leading-[1.4] tracking-[-0.16px] text-primary-500"><?php echo esc_html( $step['list_heading'] ); ?></p>
									<?php endif; ?>
									<?php if ( $list_items ) : ?>
										<?php // Two columns fill top to bottom, as in Figma (3 + 3), 6px apart. ?>
										<ul class="<?php echo $two_cols ? '-mb-[6px] gap-x-[6px] min-[480px]:columns-2 min-[1024px]:columns-1 xl:columns-2' : 'grid gap-[6px]'; ?>">
											<?php foreach ( $list_items as $item ) : ?>
												<li class="flex gap-3<?php echo $two_cols ? ' mb-[6px] break-inside-avoid' : ''; ?>">
													<span class="flex h-7 flex-none items-center">
														<span class="flex h-5 w-5 items-center justify-center rounded-[10px] bg-primary-100 text-primary-500"><?php echo $check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
													</span>
													<?php // <strong> picks out a lead-in (Veneers "Shape, Proportions & Symmetry — …"). ?>
													<span class="py-[3px] text-base font-medium leading-[1.4] tracking-[-0.16px] text-[#333333] [&_strong]:font-semibold [&_strong]:text-neutral-900"><?php echo wp_kses( $item['text'] ?? '', array( 'strong' => array() ) ); ?></span>
												</li>
											<?php endforeach; ?>
										</ul>
									<?php endif; ?>
								</div>
							<?php endif; ?>

							<?php if ( $options ) : ?>
								<?php // Labelled options (step 4's production paths): cyan title, 12px, grey text; 32px apart. ?>
								<div class="flex flex-col gap-8">
									<?php foreach ( $options as $option ) : ?>
										<div class="flex flex-col gap-3">
											<?php if ( ! empty( $option['title'] ) ) : ?>
												<p class="text-base font-bold leading-[1.4] tracking-[-0.16px] text-primary-500"><?php echo esc_html( $option['title'] ); ?></p>
											<?php endif; ?>
											<?php if ( ! empty( $option['text'] ) ) : ?>
												<p class="text-base font-medium leading-[1.4] tracking-[-0.16px] text-[#666666]"><?php echo esc_html( $option['text'] ); ?></p>
											<?php endif; ?>
										</div>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
						</article>

					</li>
				<?php endforeach; ?>
			</ol>
		<?php endif; ?>

		<?php if ( ! empty( $button['url'] ) ) : ?>
			<div class="mt-10 flex justify-center min-[1024px]:mt-0">
				<a
					href="<?php echo esc_url( $button['url'] ); ?>"
					target="<?php echo esc_attr( ! empty( $button['target'] ) ? $button['target'] : '_self' ); ?>"
					<?php echo '_blank' === ( $button['target'] ?? '' ) ? 'rel="noopener noreferrer"' : ''; ?>
					class="inline-flex h-[46px] items-center justify-center gap-2.5 rounded-full bg-secondary-500 px-5 text-base font-medium leading-[1.4] tracking-[-0.16px] text-white transition-colors duration-300 hover:bg-secondary-600 hover:shadow-lg"
				>
					<?php echo esc_html( ! empty( $button['title'] ) ? $button['title'] : __( 'Learn More', 'threeddx' ) ); ?>
					<svg class="h-[18px] w-[18px]" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12m-4.5 4.5L15 9l-4.5-4.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
				</a>
			</div>
		<?php endif; ?>

	</div>
</section>
