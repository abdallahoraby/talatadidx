<?php
/**
 * Cards: Services Accordion layout (cards_services-accordion).
 *
 * "One Design Partner. Multiple Applications." (Digital Design Services, Figma
 * 9123:47507 and its variants 9123:47728): a badge and heading over a stack
 * of cards, one open at a time. A closed card shows an icon tile, a title,
 * a line of text and a pale chevron; the open card turns light blue, drops its
 * icon, and shows a photo beside a two-column checklist and an optional note.
 *
 * Built on native <details name="…"> elements, so it works without scripts
 * and browsers keep one open in the group. Styles: _services-accordion.scss.
 *
 * At 1440: a 1280px stack, 16px between cards, 24px corners; 24/32px header
 * padding; the 400px photo (24px corners) sits 40px from the list, which has
 * a hairline above it and two columns of 12px-apart rows. Stacked below 768.
 *
 * @package threeddx
 */

$badge   = get_sub_field( 'badge' );
$heading = get_sub_field( 'heading' );
$items   = array_values( (array) get_sub_field( 'items' ) );
$band    = threeddx_band();
$group   = 'services-accordion-' . get_row_index();

$check = '<svg class="h-3 w-3" viewBox="0 0 12 12" fill="none" aria-hidden="true"><path d="M10 3 4.5 8.5 2 6" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>';
?>

<?php // id="design-services": the Digital Design Services CTA ("Explore Design Services") links here; the scroll margin keeps the heading clear of the sticky header. ?>
<section id="design-services" class="<?php echo esc_attr( $band['class'] ); ?> scroll-mt-32 mx-auto max-w-7xl px-4 font-sans [font-optical-sizing:none] sm:px-6 md:px-10 xl:px-20"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

	<?php if ( $badge || $heading ) : ?>
		<div class="mb-10 flex flex-col items-start gap-4 xl:mb-12"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php if ( $badge ) : ?>
				<span class="inline-flex items-center rounded-[40px] border border-primary-500/30 px-[11px] py-[7px] text-base font-medium leading-[1.4] tracking-[-0.16px] text-primary-500">
					<?php echo esc_html( $badge ); ?>
				</span>
			<?php endif; ?>
			<?php if ( $heading ) : ?>
				<h2 class="text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[40px] xl:text-[48px]">
					<?php echo wp_kses_post( $heading ); ?>
				</h2>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<div class="flex flex-col gap-4">
		<?php foreach ( $items as $index => $item ) : ?>
			<?php
			$points = array_values( array_filter( (array) ( $item['points'] ?? array() ), fn( $p ) => ! empty( $p['text'] ) ) );
			$image  = $item['image'] ?? null;
			?>
			<details class="svc-acc" name="<?php echo esc_attr( $group ); ?>"<?php echo 0 === $index ? ' open' : ''; ?>>
				<summary class="svc-acc__head">
					<?php if ( ! empty( $item['icon']['url'] ) ) : ?>
						<span class="svc-acc__icon">
							<img src="<?php echo esc_url( $item['icon']['url'] ); ?>" alt="" class="h-6 w-6" loading="lazy">
						</span>
					<?php endif; ?>
					<span class="svc-acc__text flex min-w-0 flex-1 flex-col gap-2">
						<span class="text-xl font-bold !leading-[1.2] text-black md:text-2xl"><?php echo esc_html( $item['title'] ?? '' ); ?></span>
						<?php if ( ! empty( $item['text'] ) ) : ?>
							<span class="text-base font-medium leading-[1.4] tracking-[-0.16px] text-[#3B3B3B]"><?php echo esc_html( $item['text'] ); ?></span>
						<?php endif; ?>
					</span>
					<span class="svc-acc__toggle" aria-hidden="true">
						<svg class="h-5 w-5" viewBox="0 0 20 20" fill="none"><path d="m5 7.5 5 5 5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
					</span>
				</summary>
				<div class="flex flex-col gap-6 px-6 pb-6 md:flex-row md:gap-10 md:px-8 md:pb-8">
					<?php if ( ! empty( $image['url'] ) ) : ?>
						<?php // Figma 2026-12: a 400x370 frame the photo fills (as Figma shows it). ?>
						<div class="aspect-[400/371] flex-none self-start overflow-hidden rounded-[20px] bg-neutral-100 md:w-[36%] xl:w-[400px]">
							<img src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( threeddx_image_alt( $image, $item['title'] ?? '' ) ); ?>" class="block h-full w-full object-cover" loading="lazy">
						</div>
					<?php endif; ?>
					<div class="flex min-w-0 flex-1 flex-col gap-5 border-t border-neutral-200 pt-5">
						<?php if ( ! empty( $item['list_heading'] ) ) : ?>
							<p class="text-base font-bold leading-[1.4] tracking-[-0.16px] text-black"><?php echo esc_html( $item['list_heading'] ); ?></p>
						<?php endif; ?>
						<?php if ( $points ) : ?>
							<ul class="gap-x-6 [column-fill:balance] md:columns-2">
								<?php foreach ( $points as $point ) : ?>
									<li class="mb-3 flex break-inside-avoid gap-3">
										<span class="flex h-7 flex-none items-center">
											<span class="flex h-5 w-5 items-center justify-center rounded-[10px] bg-primary-500/[0.18] text-primary-500"><?php echo $check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
										</span>
										<span class="py-[3px] text-base font-medium leading-[1.4] tracking-[-0.16px] text-[#3B3B3B]"><?php echo esc_html( $point['text'] ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
						<?php if ( ! empty( $item['note'] ) ) : ?>
							<p class="svc-acc__note text-sm font-light leading-[1.4] text-[#3B3B3B]"><?php echo esc_html( $item['note'] ); ?></p>
						<?php endif; ?>
					</div>
				</div>
			</details>
		<?php endforeach; ?>
	</div>

</section>
