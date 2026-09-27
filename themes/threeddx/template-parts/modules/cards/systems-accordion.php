<?php
/**
 * Cards: Systems Accordion layout (cards_systems-accordion).
 *
 * "Compatible Systems & Workflow Integration" — a click-to-expand list of
 * systems on the left (one open at a time); the expanded card switches to a
 * blue gradient and reveals its checklist, while the image on the right
 * swaps to match whichever item is currently open.
 *
 * The card, header and checklist styling lives in
 * src/scss/components/_systems-accordion.scss and follows each item's
 * data-open attribute.
 *
 * @package threeddx
 */

$badge              = get_sub_field( 'badge' );
$heading            = get_sub_field( 'heading' );
$items              = get_sub_field( 'items' );
$bottom_title       = get_sub_field( 'bottom_title' );
$bottom_description = get_sub_field( 'bottom_description' );
$bottom_background  = get_sub_field( 'bottom_background' );

$bottom_bg_url = ! empty( $bottom_background['url'] ) ? $bottom_background['url'] : null;
?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 lg:px-20 font-sans">

	<?php if ( $badge ) : ?>
		<span class="inline-flex items-center rounded-full border border-primary-200 px-4 py-1.5 text-sm font-medium text-primary-500">
			<?php echo esc_html( $badge ); ?>
		</span>
	<?php endif; ?>

	<?php if ( $heading ) : ?>
		<h2 class="mb-10 mt-4 text-3xl font-bold leading-tight text-neutral-700 md:text-5xl">
			<?php echo $heading; ?>
		</h2>
	<?php endif; ?>

	<?php if ( ! empty( $items ) && is_array( $items ) ) : ?>
		<div class="grid gap-8 text-left lg:grid-cols-2 lg:items-start" data-systems-accordion>

			<div class="space-y-6">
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
							<svg
								class="sa-chevron"
								data-systems-chevron
								viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"
							>
								<path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
							</svg>
						</button>

						<div
							id="<?php echo esc_attr( $panel_id ); ?>"
							class="grid transition-all duration-300 ease-in-out"
							style="grid-template-rows: <?php echo $is_open ? '1fr' : '0fr'; ?>"
							data-systems-panel
						>
							<div class="overflow-hidden">
								<?php if ( ! empty( $item['points'] ) && is_array( $item['points'] ) ) : ?>
									<ul class="sa-points"<?php echo threeddx_reveal_group( 'point' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
										<?php foreach ( $item['points'] as $point ) : ?>
											<li class="sa-point">
												<span class="sa-point__icon">
													<svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true">
														<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
													</svg>
												</span>
												<span class="font-medium">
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

			<?php // A fixed, photo-shaped box (not stretched to the accordion column's height) -- with object-contain, stretching it to an unrelated height just turned into empty letterboxing above/below the image instead. ?>
			<div class="relative aspect-[4/3] overflow-hidden rounded-[2rem] bg-neutral-100">
				<?php foreach ( $items as $index => $item ) :
					if ( empty( $item['image']['url'] ) ) {
						continue;
					}
					$is_open = ! empty( $item['open_by_default'] );
				?>
					<img
						src="<?php echo esc_url( $item['image']['url'] ); ?>"
						alt="<?php echo esc_attr( $item['image']['alt'] ?? '' ); ?>"
						class="absolute inset-0 h-full w-full object-contain transition-opacity duration-300 <?php echo $is_open ? 'opacity-100' : 'opacity-0'; ?>"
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
			class="sa-bottom-panel relative mt-8 overflow-hidden rounded-[2rem] bg-primary-50 p-8 text-left md:p-14 lg:mt-12"
			<?php if ( $bottom_bg_url ) : ?>
				style="--sa-bottom-bg-image: url('<?php echo esc_url( $bottom_bg_url ); ?>');"
			<?php endif; ?>
		>
			<div class="relative z-10 max-w-3xl">
				<?php if ( $bottom_title ) : ?>
					<h3 class="text-lg font-bold leading-tight card-text md:text-lg">
						<?php echo esc_html( $bottom_title ); ?>
					</h3>
				<?php endif; ?>
				<?php if ( $bottom_description ) : ?>
					<p class="mt-4 text-lg card-text md:text-xl font-medium">
						<?php echo nl2br( esc_html( $bottom_description ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</p>
				<?php endif; ?>
			</div>
		</div>
	<?php endif; ?>

</section>

<style>
	.card-text{
		color:#333333 !important;
	}
	</style>
