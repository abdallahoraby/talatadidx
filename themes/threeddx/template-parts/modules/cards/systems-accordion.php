<?php
/**
 * Cards: Systems Accordion layout (cards_systems-accordion).
 *
 * "Compatible Systems & Workflow Integration" — a click-to-expand list of
 * systems on the left (one open at a time); the expanded card switches to a
 * blue gradient and reveals its checklist, while the image on the right
 * swaps to match whichever item is currently open.
 *
 * @package threeddx
 */

$badge   = get_sub_field( 'badge' );
$heading = get_sub_field( 'heading' );
$items   = get_sub_field( 'items' );
?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 lg:px-16 py-16 font-sans">

	<?php if ( $badge ) : ?>
		<span class="inline-flex items-center rounded-full border border-primary-200 px-4 py-1.5 text-sm font-medium text-primary-500">
			<?php echo esc_html( $badge ); ?>
		</span>
	<?php endif; ?>

	<?php if ( $heading ) : ?>
		<h2 class="mb-10 mt-4 text-3xl font-bold leading-tight text-neutral-900 md:text-5xl">
			<?php echo $heading; ?>
		</h2>
	<?php endif; ?>

	<?php if ( ! empty( $items ) && is_array( $items ) ) : ?>
		<div class="grid gap-8 text-left lg:grid-cols-2 lg:items-start" data-systems-accordion>

			<div class="space-y-4">
				<?php foreach ( $items as $index => $item ) :
					$is_open   = ! empty( $item['open_by_default'] );
					$has_image = ! empty( $item['image']['url'] );
				?>
					<div
						class="overflow-hidden rounded-[28px] transition-colors duration-300 <?php echo $is_open ? 'bg-gradient-to-br from-primary-600 to-primary-400' : 'border border-neutral-200 bg-white'; ?>"
						data-systems-item
						data-open="<?php echo $is_open ? 'true' : 'false'; ?>"
						<?php if ( $has_image ) : ?>data-image-index="<?php echo esc_attr( $index ); ?>"<?php endif; ?>
					>
						<button type="button" class="flex w-full gap-3 p-5" data-systems-trigger>
							<span
								class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-xl bg-white text-sm font-bold text-primary-500"
								data-systems-badge
							>
								<?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?>
							</span>
							<span
								class="flex-1 text-lg font-bold <?php echo $is_open ? 'text-white' : 'text-neutral-900'; ?>"
								data-systems-title
							>
								<?php echo esc_html( $item['title'] ?? '' ); ?>
							</span>
							<svg
								class="h-5 w-5 flex-shrink-0 transition-transform duration-300 <?php echo $is_open ? 'rotate-180 text-white' : 'text-neutral-400'; ?>"
								data-systems-chevron
								viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"
							>
								<path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
							</svg>
						</button>

						<div
							class="grid transition-all duration-300 ease-in-out"
							style="grid-template-rows: <?php echo $is_open ? '1fr' : '0fr'; ?>"
							data-systems-panel
						>
							<div class="overflow-hidden">
								<?php if ( ! empty( $item['points'] ) && is_array( $item['points'] ) ) : ?>
									<ul class="space-y-3 px-5 pb-6 pl-[4.25rem]">
										<?php foreach ( $item['points'] as $point ) : ?>
											<li class="flex items-center gap-3">
												<span class="flex h-5 w-5 flex-none items-center justify-center rounded-full border border-white">
													<svg class="h-3 w-3 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
														<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
													</svg>
												</span>
												<span class="text-white/90">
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

			<div class="relative aspect-[4/3] overflow-hidden rounded-[2rem] bg-neutral-100 lg:aspect-auto lg:h-full lg:min-h-[420px]">
				<?php foreach ( $items as $index => $item ) :
					if ( empty( $item['image']['url'] ) ) {
						continue;
					}
					$is_open = ! empty( $item['open_by_default'] );
				?>
					<img
						src="<?php echo esc_url( $item['image']['url'] ); ?>"
						alt="<?php echo esc_attr( $item['image']['alt'] ?? '' ); ?>"
						class="absolute inset-0 h-full w-full object-cover transition-opacity duration-300 <?php echo $is_open ? 'opacity-100' : 'opacity-0'; ?>"
						data-systems-image
						data-image-index="<?php echo esc_attr( $index ); ?>"
						loading="lazy"
					>
				<?php endforeach; ?>
			</div>

		</div>
	<?php endif; ?>

</section>
