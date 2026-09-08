<?php
/**
 * Cards: Hover Accordion layout (cards_hover-accordion).
 *
 * A badge + title + description intro, then a row of image cards. Each
 * collapsed card shows just its index and a short title; hovering (or
 * focusing, for keyboard users) a card expands it to two columns and swaps
 * in its full title + description. The first card is expanded by default.
 *
 * @package threeddx
 */

$badge       = get_sub_field( 'badge' );
$title       = get_sub_field( 'title' );
$description = get_sub_field( 'description' );
$items       = get_sub_field( 'items' );
?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 lg:px-16 font-sans">

	<?php if ( $badge ) : ?>
		<span class="inline-flex items-center rounded-full border border-primary-200 px-4 py-1.5 text-sm font-medium text-primary-500">
			<?php echo esc_html( $badge ); ?>
		</span>
	<?php endif; ?>

	<?php if ( $title ) : ?>
		<h2 class="mb-4 mt-4 text-3xl font-bold leading-tight text-neutral-900 md:text-5xl">
			<?php echo $title; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</h2>
	<?php endif; ?>

	<?php if ( $description ) : ?>
		<p class="mb-10 max-w-3xl text-xl text-neutral-600">
			<?php echo esc_html( $description ); ?>
		</p>
	<?php endif; ?>

	<?php if ( ! empty( $items ) && is_array( $items ) ) : ?>
		<div class="grid grid-cols-1 gap-4 md:grid-cols-4" data-hover-accordion>
			<?php foreach ( $items as $index => $item ) :
				$is_active = 0 === $index;
			?>
				<div
					class="group relative col-span-1 aspect-[4/5] overflow-hidden rounded-3xl bg-neutral-900 transition-[grid-column] duration-500 md:aspect-auto md:min-h-[420px] <?php echo $is_active ? 'md:col-span-2' : 'md:col-span-1'; ?>"
					data-hover-item
					data-active="<?php echo $is_active ? 'true' : 'false'; ?>"
					tabindex="0"
				>
					<?php if ( ! empty( $item['image']['url'] ) ) : ?>
						<img
							src="<?php echo esc_url( $item['image']['url'] ); ?>"
							alt="<?php echo esc_attr( $item['image']['alt'] ?? '' ); ?>"
							class="absolute inset-0 h-full w-full object-cover"
							loading="lazy"
						>
					<?php endif; ?>

					<!-- Expanded: dark gradient, small top-left badge, full title + description bottom-left -->
					<div
						class="absolute inset-0 transition-opacity duration-300 <?php echo $is_active ? 'opacity-100' : 'pointer-events-none opacity-0'; ?>"
						data-hover-expanded
					>
						<div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>

						<span class="absolute left-5 top-5 flex h-10 w-10 items-center justify-center rounded-full bg-white/20 text-sm font-bold text-secondary-400 backdrop-blur-sm">
							<?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?>
						</span>

						<div class="absolute inset-x-0 bottom-0 p-5 md:p-6">
							<?php if ( ! empty( $item['full_title'] ) ) : ?>
								<h3 class="mb-1 text-lg font-bold text-white md:text-xl">
									<?php echo esc_html( $item['full_title'] ); ?>
								</h3>
							<?php endif; ?>
							<?php if ( ! empty( $item['description'] ) ) : ?>
								<p class="text-sm text-white/80">
									<?php echo esc_html( $item['description'] ); ?>
								</p>
							<?php endif; ?>
						</div>
					</div>

					<!-- Collapsed: light grey scrim, large centered index + short title -->
					<div
						class="absolute inset-0 flex flex-col items-center justify-center gap-1 bg-neutral-300/50 text-center transition-opacity duration-300 <?php echo $is_active ? 'pointer-events-none opacity-0' : 'opacity-100'; ?>"
						data-hover-collapsed
					>
						<span class="text-4xl font-extrabold text-secondary-500 md:text-5xl">
							<?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?>
						</span>
						<span class="text-xl font-bold text-white md:text-2xl">
							<?php echo esc_html( $item['short_title'] ?? '' ); ?>
						</span>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

</section>
