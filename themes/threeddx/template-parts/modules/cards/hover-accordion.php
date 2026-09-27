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

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 xl:px-20 font-sans">

	<?php if ( $badge ) : ?>
		<span class="inline-flex items-center rounded-full border border-primary-200 px-4 py-1.5 text-sm font-medium text-primary-500">
			<?php echo esc_html( $badge ); ?>
		</span>
	<?php endif; ?>

	<?php if ( $title ) : ?>
		<h2 class="mb-4 mt-4 text-3xl font-bold leading-tight text-neutral-700 md:text-5xl">
			<?php echo $title; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</h2>
	<?php endif; ?>

	<?php if ( $description ) : ?>
		<p class="mb-10 max-w-3xl text-xl text-neutral-600">
			<?php echo esc_html( $description ); ?>
		</p>
	<?php endif; ?>

	<?php if ( ! empty( $items ) && is_array( $items ) ) : ?>
		<div class="grid grid-cols-1 gap-6 md:grid-cols-4" data-hover-accordion<?php echo threeddx_reveal_group( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php foreach ( $items as $index => $item ) :
				$is_active = 0 === $index;
			?>
				<div
					class="group relative col-span-1 aspect-[4/5] overflow-hidden rounded-3xl bg-neutral-900 shadow-sm transition-[grid-column,box-shadow] duration-500 hover:shadow-xl focus:shadow-xl md:aspect-auto md:min-h-[420px] <?php echo $is_active ? 'md:col-span-2 shadow-lg' : 'md:col-span-1'; ?>"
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
						<div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/30 to-transparent"></div>

						<div class="absolute inset-x-0 bottom-0 p-5 md:p-6">
							<span class="mb-4 flex h-20 w-20 items-center justify-center rounded-full circle-background font-bold text-secondary-400 ">
								<?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?>
							</span>
							<?php if ( ! empty( $item['full_title'] ) ) : ?>
								<h3 class="mb-1 text-xl font-bold text-white md:text-2xl">
									<?php echo esc_html( $item['full_title'] ); ?>
								</h3>
							<?php endif; ?>
							<?php if ( ! empty( $item['description'] ) ) : ?>
								<p class="text-xl text-light text-white/80">
									<?php echo esc_html( $item['description'] ); ?>
								</p>
							<?php endif; ?>
						</div>
					</div>

					<!-- Collapsed: large centered index + short title, no wash over the photo -->
					<div
						class="absolute inset-0 flex flex-col items-center justify-center gap-1 text-center transition-opacity duration-300 <?php echo $is_active ? 'pointer-events-none opacity-0' : 'opacity-100'; ?>"
						data-hover-collapsed
					>
						<div class="pointer-events-none absolute inset-x-0 bottom-0 h-full bg-gradient-to-t from-black/70 to-transparent"></div>
						<span class="relative text-4xl font-extrabold text-secondary-500 md:text-5xl">
							<?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?>
						</span>
						<span class="relative text-xl font-bold text-white md:text-2xl">
							<?php echo esc_html( $item['short_title'] ?? '' ); ?>
						</span>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

</section>

<style>
	.text-light{
		font-weight: 300 !important;
	}
	.circle-background{
		background-color: rgba(255, 255, 255, 0.25);
		border: 1px solid rgba(255, 255, 255, 0.53);
		        font-size: 2.2rem;
	}
	</style>
