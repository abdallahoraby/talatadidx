<?php
/**
 * Cards: Systems Accordion layout (cards_systems-accordion).
 *
 * "Compatible Systems & Workflow Integration" — a click-to-expand list of
 * systems on the left (one open at a time); the expanded card switches to a
 * blue gradient and reveals its checklist, while the image on the right
 * swaps to match whichever item is currently open.
 *
 * Figma (4306:18388, at 1440px): badge + heading, 40px, then the accordion
 * row (593px list beside an image filling the rest, 32px apart, 458px tall)
 * and, 44px below, the "Clinical Flexibility" panel. The card, header and
 * checklist styling lives in src/scss/components/_systems-accordion.scss and
 * follows each item's data-open attribute.
 *
 * The section carries id="compatible-systems" so other buttons on the page
 * (e.g. the hero's "Learn more about photogrammetry kits") can link to it.
 *
 * @package threeddx
 */

$badge              = get_sub_field( 'badge' );
$heading            = get_sub_field( 'heading' );
$items              = get_sub_field( 'items' );
$bottom_title       = get_sub_field( 'bottom_title' );
$bottom_description = get_sub_field( 'bottom_description' );
$bottom_background  = get_sub_field( 'bottom_background' );
$bottom_bg_wave     = (bool) get_sub_field( 'bottom_bg_wave' );
$description        = get_sub_field( 'description' );
// Batch 2 (Implant-Supported "Solutions for Single & Multi-Unit Implant Cases", Figma 7518:40767): a lead under the heading, 16px card corners, items open onto a paragraph, and a 654x494 photo at the top of the row instead of one stretched to the list's height.
$batch2             = 'batch2' === get_sub_field( 'design' );
$photo_h            = (int) get_sub_field( 'image_height' );
// Veneers "Designed for Individual Teeth or Complete Smile Transformations" (Figma 7518:41512): a centred header and 16px item copy right under the title.
$centred            = 'centre' === get_sub_field( 'header_align' );
$small_text         = 'small' === get_sub_field( 'open_text_size' );

$bottom_bg_url = ! empty( $bottom_background['url'] ) ? $bottom_background['url'] : null;
?>

<section<?php echo $batch2 ? '' : ' id="compatible-systems"'; ?> class="<?php echo $batch2 ? 'sa--b2 ' : ''; ?><?php echo $small_text ? 'sa--small ' : ''; ?>max-w-7xl mx-auto flex scroll-mt-28 flex-col gap-10 px-4 sm:px-6 md:px-10 xl:px-20 font-sans [font-optical-sizing:none]">

	<?php if ( $badge || $heading || $description ) : ?>
		<div class="flex flex-col gap-4 <?php echo $centred ? 'items-center text-center' : 'items-start'; ?>">
			<?php if ( $badge ) : ?>
				<span class="inline-flex items-center rounded-[40px] border border-primary-500/30 px-3 py-2 text-base font-medium leading-[1.4] tracking-[-0.16px] text-primary-500">
					<?php echo esc_html( $badge ); ?>
				</span>
			<?php endif; ?>

			<?php if ( $heading ) : ?>
				<h2 class="text-3xl font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[48px]">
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

	<div class="flex flex-col gap-10 lg:gap-11">

		<?php if ( ! empty( $items ) && is_array( $items ) ) : ?>
			<?php // Figma (Batch 1 8630:9235): 593px list, 40px gap, the photo takes the rest (646 at 1440). ?>
			<div class="grid gap-16 text-left <?php echo $batch2 ? 'lg:grid-cols-[minmax(0,593fr)_minmax(0,654fr)] lg:items-start lg:gap-8' : 'lg:grid-cols-[minmax(0,593fr)_minmax(0,646fr)] lg:gap-10'; ?>" data-systems-accordion>

				<div class="flex flex-col gap-6">
					<?php foreach ( $items as $index => $item ) :
						$is_open   = ! empty( $item['open_by_default'] );
						$has_image = ! empty( $item['image']['url'] );
						$panel_id  = wp_unique_id( 'systems-panel-' );
					?>
						<div
							data-systems-item
							data-open="<?php echo $is_open ? 'true' : 'false'; ?>"
							<?php if ( $has_image ) : ?>data-image-index="<?php echo esc_attr( $index ); ?>"<?php endif; ?>
						>
							<button
								type="button"
								class="sa-trigger"
								aria-expanded="<?php echo $is_open ? 'true' : 'false'; ?>"
								aria-controls="<?php echo esc_attr( $panel_id ); ?>"
								data-systems-trigger
							>
								<span class="sa-badge" data-systems-badge>
									<?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?>
								</span>
								<span class="sa-title" data-systems-title>
									<?php echo esc_html( $item['title'] ?? '' ); ?>
								</span>
								<?php // Figma arrow: 24x12, pointing down when closed (flipped when open). ?>
								<svg
									class="sa-chevron"
									data-systems-chevron
									viewBox="0 0 24 12" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"
								>
									<path stroke-linecap="round" stroke-linejoin="round" d="m5 3 7 6 7-6"/>
								</svg>
							</button>

							<div
								id="<?php echo esc_attr( $panel_id ); ?>"
								class="grid transition-all duration-300 ease-in-out"
								style="grid-template-rows: <?php echo $is_open ? '1fr' : '0fr'; ?>"
								data-systems-panel
							>
								<div class="min-h-0 overflow-hidden">
									<?php if ( ! empty( $item['text'] ) ) : ?>
										<p class="sa-text"><?php echo nl2br( esc_html( trim( $item['text'] ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
									<?php endif; ?>
									<?php if ( ! empty( $item['points_label'] ) ) : ?>
										<p class="sa-points-label"><?php echo esc_html( $item['points_label'] ); ?></p>
									<?php endif; ?>
									<?php if ( ! empty( $item['points'] ) && is_array( $item['points'] ) ) : ?>
										<ul class="sa-points"<?php echo threeddx_reveal_group( 'point' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
											<?php foreach ( $item['points'] as $point ) : ?>
												<li class="sa-point">
													<span class="sa-point__icon">
														<svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true">
															<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
														</svg>
													</span>
													<span class="sa-point__text">
														<?php echo esc_html( $point['text'] ?? '' ); ?>
													</span>
												</li>
											<?php endforeach; ?>
										</ul>
									<?php endif; ?>
								</div>
							</div>
						</div>
					<?php endforeach; ?>
				</div>

				<?php // Fixed frame: Figma crops each photo to it (655:458 on its own, the accordion's full height beside it). ?>
				<div class="relative overflow-hidden rounded-3xl bg-neutral-100 <?php echo $batch2 ? 'aspect-[654/494] lg:sticky lg:top-28' . ( $photo_h ? ' lg:aspect-auto lg:h-[var(--photo-h)]' : '' ) : 'aspect-[655/458] lg:aspect-auto lg:h-full'; ?>"<?php echo $batch2 && $photo_h ? ' style="--photo-h:' . $photo_h . 'px"' : ''; ?>>
					<?php foreach ( $items as $index => $item ) :
						if ( empty( $item['image']['url'] ) ) {
							continue;
						}
						$is_open = ! empty( $item['open_by_default'] );
					?>
						<img
							src="<?php echo esc_url( $item['image']['url'] ); ?>"
							alt="<?php echo esc_attr( threeddx_image_alt( $item['image'], $item['title'] ?? '' ) ); ?>"
							class="absolute inset-0 h-full w-full object-cover transition-opacity duration-300 <?php echo $is_open ? 'opacity-100' : 'opacity-0'; ?>"
							data-systems-image
							data-image-index="<?php echo esc_attr( $index ); ?>"
							loading="lazy"
						>
					<?php endforeach; ?>
				</div>

			</div>
		<?php endif; ?>

		<?php if ( $bottom_title || $bottom_description ) : ?>
			<div
				class="sa-bottom-panel<?php echo $bottom_bg_wave ? ' sa-bottom-panel--wave' : ''; ?> relative overflow-hidden rounded-[32px] border border-[#BCE7FE] bg-primary-50 p-6 text-left md:px-[54px] md:py-10"
				<?php if ( $bottom_bg_url ) : ?>
					style="--sa-bottom-bg-image: url('<?php echo esc_url( $bottom_bg_url ); ?>');"
				<?php endif; ?>
			>
				<div class="relative z-10 flex max-w-7xl flex-col gap-4">
					<?php if ( $bottom_title ) : ?>
						<h3 class="text-xl font-bold leading-[1.2] text-[#333333] md:text-[24px]">
							<?php echo esc_html( $bottom_title ); ?>
						</h3>
					<?php endif; ?>
					<?php if ( $bottom_description ) : ?>
						<p class="text-[18px] font-medium leading-[1.4] text-[#333333] md:text-xl">
							<?php echo nl2br( esc_html( trim( $bottom_description ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</p>
					<?php endif; ?>
				</div>
			</div>
		<?php endif; ?>

	</div>

</section>
