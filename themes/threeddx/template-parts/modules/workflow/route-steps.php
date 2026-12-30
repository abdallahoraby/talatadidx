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
 * Batch 3 (Guided Surgery, Figma 8202:35392): a left-aligned header (640px,
 * 20/30 lead), rows of a per-page height (451px on Guided Surgery) with the
 * card and phase centred in them, lighter card copy, optional 2-column
 * option tiles inside a card, and a last "finale" step drawn as a wide cyan
 * card the route runs into.
 *
 * On scroll (src/js/components/route-draw.js) the steps come in two at a
 * time and the route draws itself down the page, light at the top and darker
 * as it fills, lighting each dot as it passes; scrolling back up undoes it.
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
// Batch 4 (AOX Kit, Figma 9123:50471): heading on the left, lead and a cyan subtitle on the right, and two plain buttons under the route.
$header_split = (bool) get_sub_field( 'header_split' );
$subtitle     = get_sub_field( 'subtitle' );
$button_2     = get_sub_field( 'secondary_button' );
$loose_gap   = 'loose' === get_sub_field( 'route_gap' );
$solid_bg    = 'solid' === get_sub_field( 'background' );
$mist_bg     = 'mist' === get_sub_field( 'background' );
$b3          = 'batch3' === get_sub_field( 'design' );
$row_h       = $b3 ? max( 200, (int) get_sub_field( 'row_height' ) ?: 400 ) : 400;
$band        = threeddx_band();
// AI Planning (Figma 9123:47192): 24px card corners, medium list text, smaller tile text.
$compact     = $b3 && 'compact' === get_sub_field( 'card_style' );
$rounded     = $compact || ( $b3 && 'rounded' === get_sub_field( 'card_style' ) );
// Digital Design (Figma 9123:47598): a roomier finale, 56px in from the sides, its route curving in.
$wide_finale = $rounded && ! $compact;
$header_w    = $b3 ? ( (int) get_sub_field( 'header_width' ) ?: 640 ) : 0;
// Match the AI Planning checklist feature's shared content container.
$align_ai    = is_page( '3ddx-ai-planning' );
// Veneers (Figma 8039:17647): checklist items 8px apart with no extra padding around their text.
$veneers     = is_page( 'veneers' );
$gutters     = $align_ai ? 'px-4 sm:px-6 md:px-10 xl:px-20' : 'px-4 md:px-10 xl:px-20';

$steps = is_array( $steps ) ? array_values( $steps ) : array();

$check = '<svg class="h-3 w-3" viewBox="0 0 12 12" fill="none" aria-hidden="true"><path d="M10 3 4.5 8.5 2 6" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>';

// One row's piece of the route in Figma's coordinates (route centre x = 640, dot at y = 200 of a 400px row).
$route_in  = 'M640 0C610 70 580 140 640 200';
$route_out = 'M640 200C700 260 670 330 640 400';
?>

<?php
if ( $solid_bg ) {
	$bg_class = 'route-steps--solid bg-primary-50';
} elseif ( $mist_bg ) {
	// Batch 3: white, #EAF4F8 halfway, white again (Figma "Option 2 Route").
	$bg_class = 'overflow-hidden bg-[linear-gradient(180deg,#fff_0%,#EAF4F8_50%,#fff_100%)]';
} else {
	$bg_class = 'bg-gradient-to-b from-primary-50 to-white';
}
?>
<section class="route-steps <?php echo esc_attr( $bg_class . ' ' . $band['class'] . ( $b3 ? ' [font-optical-sizing:none]' : '' ) . ( $align_ai ? '' : ' ' . $gutters ) ); ?> py-16 font-sans" style="<?php echo esc_attr( $band['style'] . '--row-h:' . $row_h . 'px' ); ?>"<?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mx-auto <?php echo esc_attr( $align_ai ? 'max-w-7xl ' . $gutters : 'max-w-[1280px]' ); ?>">

		<?php if ( $header_split && ( $heading || $description ) ) : ?>
			<?php // 618px columns 44px apart, a 227px box in Figma, 32px above the route (195 + the 64px gap here); the lead is 20/30 #3B3B3B and the subtitle 24/1.2 bold cyan, 28px under it. ?>
			<div class="grid gap-4 text-left lg:grid-cols-2 lg:gap-11 xl:min-h-[195px]"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php if ( $heading ) : ?>
					<h2 class="text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[40px] xl:text-[48px] xl:tracking-[-1.44px]"><?php echo wp_kses_post( $heading ); ?></h2>
				<?php endif; ?>
				<div class="flex flex-col gap-7">
					<?php if ( $description ) : ?>
						<p class="text-lg leading-[1.4] text-[#3B3B3B] md:text-xl md:leading-[30px]"><?php echo esc_html( $description ); ?></p>
					<?php endif; ?>
					<?php if ( $subtitle ) : ?>
						<p class="text-xl font-bold !leading-[1.2] text-primary-500 md:text-2xl"><?php echo esc_html( $subtitle ); ?></p>
					<?php endif; ?>
				</div>
			</div>
		<?php elseif ( $badge || $heading || $description ) : ?>
			<?php // Figma: label, 16px, heading, 16px, 20px lead; the route starts 24px below. ?>
			<?php // Batch 3: left-aligned, 640px, 22px between the heading and the lead. ?>
			<div class="flex flex-col <?php echo $b3 ? 'items-start gap-[22px] text-left' : 'items-center gap-4 text-center'; ?>"<?php echo $header_w ? ' style="max-width:' . (int) $header_w . 'px"' : ''; ?><?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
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
					<p class="text-lg leading-[1.4] md:text-xl <?php echo $b3 ? 'md:leading-[30px] ' . ( $compact ? 'text-[#3B3B3B]' : 'text-[#4D4D4D]' ) : ( $light_lead ? 'md:leading-[1.4] max-w-[500px] font-light text-[#4D4D4D]' : 'md:leading-[1.4] font-medium text-neutral-900' ); ?>">
						<?php echo esc_html( $description ); ?>
					</p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $steps ) : ?>
			<ol class="mt-10 flex flex-col gap-6 min-[1024px]:gap-0 <?php echo $b3 ? 'min-[1024px]:mt-0' : 'min-[1024px]:mt-6'; ?> <?php echo $loose_gap ? 'xl:mt-16' : ''; ?>" data-route-draw>
				<?php foreach ( $steps as $index => $step ) : ?>
					<?php
					$card_left  = 0 === $index % 2;
					$is_first   = 0 === $index;
					$is_last    = count( $steps ) - 1 === $index;
					$list_items = ! empty( $step['list_items'] ) && is_array( $step['list_items'] ) ? $step['list_items'] : array();
					$options    = ! empty( $step['options'] ) && is_array( $step['options'] ) ? $step['options'] : array();
					$two_cols   = 'two' === ( $step['list_columns'] ?? 'one' );
					$number     = $index + 1;
					$tiles      = $b3 && ! empty( $step['option_cards'] ) && is_array( $step['option_cards'] ) ? $step['option_cards'] : array();
					$grey_tiles = 'grey' === ( $step['option_tone'] ?? 'blue' );
					$is_finale  = $b3 && $is_last && ! empty( $step['finale'] );
					$tags       = array_values( array_filter( (array) ( $step['finale_tags'] ?? array() ), fn( $t ) => ! empty( $t['text'] ) ) );
					// AOX Kit finale (Figma 9123:50471): a 'Workflow Summary:' line over the pills and a 32/1.1 title, 20px gaps.
					$tags_label = $is_finale ? trim( (string) ( $step['finale_label'] ?? '' ) ) : '';
					$card_min   = (int) ( $step['min_height'] ?? 0 );
					$title_min  = (int) ( $step['title_min_height'] ?? 0 );
					$muted      = ! $b3 && ! empty( $step['muted'] );
					// The row before a finale still draws the route out of its dot, down into the finale card.
					$route_last = $is_last && ! $is_finale;
					?>
					<?php if ( $is_finale ) : ?>
						<?php // Finale (Figma "Step 06 finale"): a 960px cyan card, 40px under the row top, with the route running into its top edge. ?>
						<?php // AOX Kit (with a tags label): the card sits 110px under the last row and 57px above the route's end. ?>
						<li class="route-step route-step--finale relative <?php echo $tags_label ? 'min-[1024px]:pb-[57px] min-[1024px]:pt-[110px]' : ( 'min-[1024px]:pt-10 ' . ( $compact ? 'min-[1024px]:pb-8' : 'min-[1024px]:pb-[72px]' ) ); ?>">
							<svg class="absolute left-[calc(50%-40px)] top-0 hidden w-12 min-[1024px]:block <?php echo $tags_label ? 'h-[110px]' : 'h-10'; ?>" viewBox="0 0 48 40" preserveAspectRatio="none" fill="none" aria-hidden="true">
								<path d="<?php echo $wide_finale ? 'M40 0C34 16 26 26 15 40' : 'M40 0 10 40'; ?>" stroke="#00A1D5" stroke-opacity="0.18" stroke-width="14" stroke-linecap="round"/>
								<path d="<?php echo $wide_finale ? 'M40 0C34 16 26 26 15 40' : 'M40 0 10 40'; ?>" stroke="#00A1D5" stroke-width="3" stroke-linecap="round" class="route-line"/>
							</svg>
							<article class="route-card relative mx-auto flex max-w-[960px] flex-col gap-4 rounded-[36px] [font-optical-sizing:none] bg-[linear-gradient(to_bottom_right,#00A1D5,#0A6F94)] p-6 text-white shadow-[0_30px_70px_rgba(0,161,213,0.5)] md:flex-row md:items-center md:gap-10 md:p-8<?php echo $wide_finale ? ' md:px-14' : ''; ?>">
								<span class="flex-none text-[96px] font-bold leading-none text-white/90 md:w-24 md:text-center md:text-[130px] md:leading-[130px]" aria-hidden="true"><?php echo esc_html( $number ); ?></span>
								<div class="flex min-w-0 flex-1 flex-col <?php echo $tags_label ? 'gap-5' : 'gap-3'; ?>">
									<p class="text-[13px] font-bold leading-[15px] tracking-[2.08px] text-[#BFF0FF]">
										<?php /* translators: %d: step number. */ echo esc_html( sprintf( __( 'STEP %d', 'threeddx' ), $number ) ); ?>
									</p>
									<?php if ( ! empty( $step['title'] ) ) : ?>
										<h3 class="text-[28px] font-bold leading-[1.2] text-white <?php echo $tags_label ? 'md:text-[32px] md:leading-[1.1]' : 'tracking-[-0.7px] md:text-[34px] md:leading-[41px]'; ?>"><?php echo esc_html( $step['title'] ); ?></h3>
									<?php endif; ?>
									<?php if ( ! empty( $step['description'] ) ) : ?>
										<p class="text-base text-[#E6F8FF] <?php echo $compact ? 'font-medium leading-[1.4] tracking-[-0.16px]' : 'max-w-[523px] leading-[1.5] md:text-[18px] md:leading-7'; ?>"><?php echo esc_html( $step['description'] ); ?></p>
									<?php endif; ?>
									<?php if ( $tags ) : ?>
										<?php if ( $tags_label ) : ?>
											<p class="text-sm font-medium leading-[1.4] text-[#BFF0FF]"><?php echo esc_html( $tags_label ); ?></p>
										<?php endif; ?>
										<?php // Glass pills, 8px apart, joined by arrows. ?>
										<ul class="flex flex-wrap items-center gap-2">
											<?php foreach ( $tags as $tag_index => $tag ) : ?>
												<li class="rounded-[40px] border border-white/[0.24] bg-white/[0.14] px-3 py-1 text-sm font-medium leading-[1.4] text-[#E6F8FF]"><?php echo esc_html( $tag['text'] ); ?></li>
												<?php if ( $tag_index < count( $tags ) - 1 ) : ?>
													<li class="text-sm font-medium leading-[1.4] text-[#E6F8FF]" aria-hidden="true">→</li>
												<?php endif; ?>
											<?php endforeach; ?>
										</ul>
									<?php endif; ?>
								</div>
							</article>
						</li>
						<?php continue; ?>
					<?php endif; ?>
					<li class="route-step <?php echo $card_left ? 'route-step--card-left' : 'route-step--card-right'; ?> grid min-[1024px]:min-h-[var(--row-h)] xl:h-[var(--row-h)] xl:grid-rows-[var(--row-h)] min-[1024px]:grid-cols-[minmax(0,1fr)_160px_minmax(0,1fr)] min-[1024px]:items-center xl:grid-cols-[520px_240px_520px]<?php echo $align_ai ? ' justify-between' : ''; ?>">

						<?php // Route piece and dot, centre column (hidden on phones). ?>
						<div class="relative hidden self-stretch min-[1024px]:col-start-2 min-[1024px]:row-start-1 min-[1024px]:block" aria-hidden="true">
							<svg class="absolute inset-y-0 left-1/2 h-full -translate-x-1/2 <?php echo $b3 ? 'w-40' : 'w-full'; ?>" viewBox="560 0 160 400" preserveAspectRatio="none" fill="none">
								<?php foreach ( array_filter( array( $is_first ? '' : $route_in, $route_last ? '' : $route_out ) ) as $piece ) : ?>
									<path d="<?php echo esc_attr( $piece ); ?>" stroke="#00A1D5" stroke-opacity="0.18" stroke-width="14" stroke-linecap="round" vector-effect="non-scaling-stroke"/>
									<path class="route-line" d="<?php echo esc_attr( $piece ); ?>" stroke="#00A1D5" stroke-width="3" stroke-linecap="round" vector-effect="non-scaling-stroke"/>
								<?php endforeach; ?>
							</svg>
							<span class="route-dot absolute left-1/2 top-1/2 flex h-11 w-11 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full bg-primary-500/[0.18]">
								<span class="h-[22px] w-[22px] rounded-full border-4 border-white bg-primary-500"></span>
							</span>
						</div>

						<?php // Phase: the 150px number at 16% and the phase name, on the side facing the card, hugging the route. ?>
						<div class="route-phase mb-3 flex items-baseline gap-3 min-[1024px]:row-start-1 min-[1024px]:mb-0 min-[1024px]:block <?php echo $card_left ? 'min-[1024px]:col-start-3' : 'min-[1024px]:col-start-1 min-[1024px]:text-right'; ?>">
							<span class="text-[48px] font-bold leading-none text-primary-500/[0.16] min-[1024px]:relative min-[1024px]:-top-3 min-[1024px]:block min-[1024px]:h-[150px] min-[1024px]:text-[120px] min-[1024px]:leading-[150px] xl:text-[150px]" aria-hidden="true"><?php echo esc_html( $number ); ?></span>
							<?php if ( ! empty( $step['phase'] ) ) : ?>
								<span class="text-xl leading-[1.2] text-primary-950 min-[1024px]:mt-1 min-[1024px]:block <?php echo $b3 ? 'font-semibold tracking-[-0.2px] min-[1024px]:text-[22px] min-[1024px]:leading-[27px]' : 'font-bold min-[1024px]:text-2xl min-[1024px]:!leading-[1.2]'; ?>"><?php echo esc_html( $step['phase'] ); ?></span>
							<?php endif; ?>
						</div>

						<?php // Card: 28px corners, 32px padding, 14px between its parts. ?>
						<article class="route-card flex flex-col gap-[14px] border bg-white p-6 min-[1024px]:row-start-1 md:p-8 <?php echo $rounded ? 'rounded-3xl' : 'rounded-[28px]'; ?><?php echo $card_min ? ' xl:min-h-[var(--card-min-h)]' : ''; ?> <?php echo $b3 ? 'border-[#E9EAEA] shadow-[0_24px_48px_rgba(3,43,60,0.28)]' : 'border-[#DCEAF0] shadow-[0_24px_24px_rgba(3,43,60,0.28)]'; ?> <?php echo $card_left ? 'min-[1024px]:col-start-1' : 'min-[1024px]:col-start-3'; ?>"<?php echo $card_min ? ' style="--card-min-h: ' . $card_min . 'px"' : ''; ?>>
							<p class="text-[13px] font-bold tracking-[2.08px] text-primary-500 <?php echo $b3 ? 'leading-normal' : 'leading-[normal]'; ?>">
								<?php /* translators: %d: step number. */ echo esc_html( sprintf( __( 'STEP %d', 'threeddx' ), $number ) ); ?>
							</p>
							<?php if ( ! empty( $step['title'] ) ) : ?>
								<h3 class="text-2xl font-bold leading-[1.2] <?php echo $b3 ? 'text-black' : 'text-primary-950'; ?>"<?php echo $title_min ? ' style="min-height:' . $title_min . 'px"' : ''; ?>>
									<?php echo esc_html( $step['title'] ); ?>
								</h3>
							<?php endif; ?>
							<?php if ( ! empty( $step['description'] ) ) : ?>
								<?php // Batch 1/2 (Figma 8039:15943): Inter 300 16 / 22.4, -0.16px, #4D4D4D (#666 on the review step), a blank line between paragraphs. ?>
									<div class="flex flex-col text-base font-light leading-[1.4] tracking-[-0.16px] <?php echo $b3 ? 'gap-[22px] text-[#3B3B3B]' : 'gap-[22.4px] ' . ( $muted ? 'text-[#666666]' : 'text-[#4D4D4D]' ); ?>">
									<?php foreach ( preg_split( '/\R\s*\R/', trim( $step['description'] ) ) as $paragraph ) : ?>
										<p><?php echo $b3 ? nl2br( esc_html( $paragraph ) ) : esc_html( $paragraph ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>

							<?php if ( ! empty( $step['list_heading'] ) || $list_items ) : ?>
								<?php // Figma: 24px under a single-column list's heading, 12px under a two-column one. ?>
								<div class="flex flex-col <?php echo $two_cols ? 'gap-3' : 'gap-6'; ?>">
									<?php if ( ! empty( $step['list_heading'] ) ) : ?>
										<p class="text-base leading-[1.4] tracking-[-0.16px] text-primary-500 <?php echo $muted ? 'font-medium' : 'font-bold'; ?>"><?php echo esc_html( $step['list_heading'] ); ?></p>
									<?php endif; ?>
									<?php if ( $list_items ) : ?>
										<?php // Two columns fill top to bottom, as in Figma (3 + 3), 6px apart. ?>
										<ul class="<?php echo $two_cols ? '-mb-[6px] gap-x-[6px] min-[480px]:columns-2 min-[1024px]:columns-1 xl:columns-2' : ( $b3 && ! $compact ? '-mt-0.5 grid gap-2' : ( $compact || $veneers ? 'grid gap-2' : 'grid gap-[6px]' ) ); ?>">
											<?php foreach ( $list_items as $item ) : ?>
												<?php // Batch 1/2 (Figma 'List'): 6px from the 20px check to its text. ?>
												<li class="flex <?php echo $b3 ? 'gap-3' : 'gap-1.5'; ?><?php echo $two_cols ? ' mb-[6px] break-inside-avoid' : ''; ?>">
													<span class="flex flex-none items-center <?php echo $b3 && ! $rounded ? 'h-[22px]' : 'h-7'; ?>">
														<span class="flex h-5 w-5 items-center justify-center rounded-[10px] bg-primary-100 text-primary-500"><?php echo $check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
													</span>
													<?php // <strong> picks out a lead-in (Veneers "Shape, Proportions & Symmetry — …"). ?>
													<span class="text-base leading-[1.4] tracking-[-0.16px] <?php echo $b3 ? '[&_strong]:font-semibold [&_strong]:text-neutral-900' : '[&_strong]:font-bold'; ?> <?php echo $compact ? 'py-[3px] font-medium text-[#3B3B3B]' : ( $b3 ? 'font-light text-[#3B3B3B]' . ( $rounded ? ' py-[3px]' : '' ) : ( $veneers ? '' : 'route-list-copy ' ) . 'font-medium text-[#333333]' ); ?>"><?php echo wp_kses( $item['text'] ?? '', array( 'strong' => array() ) ); ?></span>
												</li>
											<?php endforeach; ?>
										</ul>
									<?php endif; ?>
								</div>
							<?php endif; ?>

							<?php if ( $tiles ) : ?>
								<?php // Batch 3 option tiles: two columns, 10px apart; 16px corners, 14/16px padding, bold 15px title over 13/19 text. ?>
								<ul class="grid gap-[10px] min-[480px]:grid-cols-2">
									<?php foreach ( $tiles as $tile ) : ?>
										<li class="flex flex-col gap-[5px] rounded-2xl border px-4 py-[14px] <?php echo $grey_tiles ? 'border-[#DCEAF0] bg-[#F4F9FB]' : 'border-primary-100 bg-primary-50'; ?>">
											<?php if ( ! empty( $tile['title'] ) ) : ?>
												<p class="text-[15px] font-bold leading-normal text-black"><?php echo esc_html( $tile['title'] ); ?></p>
											<?php endif; ?>
											<?php if ( ! empty( $tile['text'] ) ) : ?>
												<p class="text-[#3B3B3B] <?php echo $compact ? 'text-xs font-medium leading-[1.4]' : 'text-[13px] leading-[19px]'; ?>"><?php echo esc_html( $tile['text'] ); ?></p>
											<?php endif; ?>
										</li>
									<?php endforeach; ?>
								</ul>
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

		<?php if ( ! empty( $button['url'] ) && ! empty( $button_2['url'] ) ) : ?>
			<?php // 32px under the route: the orange button and a cyan outline one, 16px apart, no arrows. ?>
			<div class="mt-8 flex flex-wrap justify-center gap-4">
				<?php foreach ( array( $button, $button_2 ) as $bi => $b ) : ?>
					<a
						href="<?php echo esc_url( $b['url'] ); ?>"
						target="<?php echo esc_attr( ! empty( $b['target'] ) ? $b['target'] : '_self' ); ?>"
						<?php echo '_blank' === ( $b['target'] ?? '' ) ? 'rel="noopener noreferrer"' : ''; ?>
						class="inline-flex h-[46px] items-center justify-center rounded-full text-base font-medium leading-[1.4] tracking-[-0.16px] transition-colors duration-300 <?php echo 0 === $bi ? 'bg-secondary-500 px-5 text-white hover:bg-secondary-600 hover:shadow-lg' : 'border border-primary-500 px-4 text-primary-500 shadow-[0_8px_32px_rgba(4,135,179,0.2)] hover:bg-primary-500 hover:text-white'; ?>"
					><?php echo esc_html( $b['title'] ); ?></a>
				<?php endforeach; ?>
			</div>
		<?php elseif ( ! empty( $button['url'] ) ) : ?>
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
