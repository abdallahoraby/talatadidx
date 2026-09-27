<?php
/**
 * Cards: Hover Accordion layout (cards_hover-accordion).
 *
 * A badge + title + description intro, then a row of image cards. Each
 * collapsed card shows just its index and a short title; hovering (or
 * focusing, for keyboard users) a card expands it and swaps in its full
 * title + description. The first card is expanded by default.
 *
 * Figma (Temporary Restorations 2846:24068, "Work With the Workflow"): a
 * 398px row, 32px gaps; the open card takes the remaining width (653px at
 * 1440) with a 24px radius, the others are 281px (21.95%) with a 32px radius.
 * Stacked on phones.
 *
 * @package threeddx
 */

$badge       = get_sub_field( 'badge' );
$title       = get_sub_field( 'title' );
$description = get_sub_field( 'description' );
$items       = get_sub_field( 'items' );
?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 xl:px-20 font-sans [font-optical-sizing:none]">

	<?php if ( $badge || $title || $description ) : ?>
		<?php // Standard light section title: pill, 16px to a 48/1.2 heading, 16px to a medium 20 #4D4D4D lead; 40px to the cards. ?>
		<div class="mb-10 flex flex-col items-start gap-4">
			<?php if ( $badge ) : ?>
				<span class="inline-flex items-center rounded-[40px] border border-primary-500/30 px-3 py-2 text-base font-medium leading-[1.4] tracking-[-0.16px] text-primary-500">
					<?php echo esc_html( $badge ); ?>
				</span>
			<?php endif; ?>

			<?php if ( $title ) : ?>
				<h2 class="text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[40px] xl:text-[48px]">
					<?php echo wp_kses_post( $title ); ?>
				</h2>
			<?php endif; ?>

			<?php if ( $description ) : ?>
				<p class="text-[18px] font-medium leading-[1.4] text-[#4D4D4D] md:text-xl">
					<?php echo esc_html( $description ); ?>
				</p>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<?php if ( ! empty( $items ) && is_array( $items ) ) : ?>
		<div class="flex flex-col gap-6 lg:h-[398px] lg:flex-row lg:gap-8" data-hover-accordion<?php echo threeddx_reveal_group( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php foreach ( $items as $index => $item ) :
				$is_active = 0 === $index;
				$number    = sprintf( '%02d', $index + 1 );

				// "GFMR (Guided Full Mouth Restoration)": the code in bold, the bracketed name in medium.
				$full_title = trim( (string) ( $item['full_title'] ?? '' ) );
				$title_code = $full_title;
				$title_name = '';
				if ( false !== strpos( $full_title, '(' ) ) {
					$title_code = trim( substr( $full_title, 0, strpos( $full_title, '(' ) ) );
					$title_name = trim( substr( $full_title, strpos( $full_title, '(' ) ) );
				}
			?>
				<div
					class="group relative h-[320px] flex-none overflow-hidden rounded-[32px] bg-neutral-900 transition-[flex-grow,flex-basis,border-radius] duration-500 data-[active=true]:rounded-3xl lg:h-full lg:basis-[21.95%] lg:data-[active=true]:flex-1 lg:data-[active=true]:basis-0"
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

					<!-- Expanded: black fade from 21% down, number chip + full title + description 40px from the bottom-left -->
					<div
						class="absolute inset-0 transition-opacity duration-300 <?php echo $is_active ? 'opacity-100' : 'pointer-events-none opacity-0'; ?>"
						data-hover-expanded
					>
						<div class="absolute inset-0 bg-[linear-gradient(180deg,rgba(0,0,0,0)_21.16%,#000_96.63%)]"></div>

						<div class="absolute inset-x-0 bottom-0 flex flex-col items-start gap-4 p-6 md:p-10">
							<span class="flex h-[87px] w-[87px] flex-none items-center justify-center rounded-full bg-white/30 text-[36px] font-bold leading-[28px] text-secondary-500">
								<?php echo esc_html( $number ); ?>
							</span>
							<div class="flex max-w-[512px] flex-col gap-2">
								<?php if ( $full_title ) : ?>
									<h3 class="text-xl leading-[1.4] text-[#EEEFF1] md:text-2xl">
										<span class="font-bold"><?php echo esc_html( $title_code ); ?></span>
										<?php if ( $title_name ) : ?>
											<span class="font-medium"><?php echo esc_html( $title_name ); ?></span>
										<?php endif; ?>
									</h3>
								<?php endif; ?>
								<?php if ( ! empty( $item['description'] ) ) : ?>
									<p class="max-w-[441px] text-[18px] font-light leading-[1.4] text-white md:text-xl">
										<?php echo esc_html( trim( $item['description'] ) ); ?>
									</p>
								<?php endif; ?>
							</div>
						</div>
					</div>

					<!-- Collapsed: black 50% veil, number + short title centred, 20px apart -->
					<div
						class="absolute inset-0 flex flex-col items-center justify-center gap-5 bg-black/50 text-center transition-opacity duration-300 <?php echo $is_active ? 'pointer-events-none opacity-0' : 'opacity-100'; ?>"
						data-hover-collapsed
					>
						<span class="text-[36px] font-bold leading-[28px] text-secondary-500">
							<?php echo esc_html( $number ); ?>
						</span>
						<span class="text-xl font-bold leading-[1.4] text-white">
							<?php echo esc_html( $item['short_title'] ?? '' ); ?>
						</span>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

</section>
