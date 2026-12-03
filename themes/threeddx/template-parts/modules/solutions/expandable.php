<?php
/**
 * Solutions: Expandable Cards layout (solutions_expandable).
 *
 * First card is expanded by default (data-active="true"); hovering any
 * card expands it and collapses the rest (src/js/components/
 * expandable-cards.js only toggles the data-active attribute -- every
 * visual change is driven by Tailwind data-attribute variants here, not
 * JS-toggled classes).
 *
 * Reuses two existing carousel components rather than writing new ones:
 * the prev/next arrows (data-carousel-*, src/js/components/carousel.js,
 * same as Cards: Carousel) and the dot pagination (data-post-carousel-*,
 * src/js/components/post-carousel.js, same as Blog: Latest Posts -- that
 * component is generic despite the "post" name).
 *
 * @package threeddx
 */

$heading      = get_sub_field( 'heading' );
$description  = get_sub_field( 'description' );
$cards        = get_sub_field( 'cards' );
$button       = get_sub_field( 'button' );
$corner_class = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );

if ( ! empty( $button['link']['title'] ) && 'Button label' === $button['link']['title'] ) {
	$button['link']['title'] = 'More Solutions';
	$button['style']         = 'secondary';
	$button['icon']          = 'none';
}

$has_card_content = false;
foreach ( (array) $cards as $row ) {
	if ( ! empty( $row['title'] ) ) {
		$has_card_content = true;
		break;
	}
}
if ( ! $has_card_content ) {
	$cards = array(
		array(
			'title'       => 'Implant Planning',
			'description' => 'Advanced digital workflows ensuring precise and reliable implant placement outcomes',
		),
		array(
			'title'       => 'Surgical Guides',
			'description' => '',
		),
		array(
			'title'       => 'Radiology Reports',
			'description' => '',
		),
	);
}
?>
<section class="bg-dot-grid relative overflow-hidden bg-primary-950 px-6 py-16 md:px-16 xl:px-20 <?php echo esc_attr( $corner_class ); ?>" data-post-carousel>

	<div class="flex items-start justify-between gap-6">
		<div class="max-w-2xl">
			<?php if ( $heading ) : ?>
				<h2 class="font-display uppercase text-display-24 text-white md:text-display-30"><?php echo esc_html( $heading ); ?></h2>
			<?php endif; ?>
			<?php if ( $description ) : ?>
				<p class="mt-3 text-paragraph text-neutral-300"><?php echo esc_html( $description ); ?></p>
			<?php endif; ?>
		</div>

		<div class="hidden shrink-0 gap-3 md:flex" data-carousel-controls>
			<button
				type="button"
				class="flex h-11 w-11 items-center justify-center rounded-full border border-white/30 text-white"
				data-carousel-prev
				aria-label="<?php esc_attr_e( 'Previous', 'threeddx' ); ?>"
			>
				<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6-6 6 6 6"/></svg>
			</button>
			<button
				type="button"
				class="flex h-11 w-11 items-center justify-center rounded-full bg-primary-500 text-white"
				data-carousel-next
				aria-label="<?php esc_attr_e( 'Next', 'threeddx' ); ?>"
			>
				<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
			</button>
		</div>
	</div>

	<div class="mt-10 flex gap-4 overflow-x-auto" data-carousel-track data-post-carousel-track data-expandable-group<?php echo threeddx_reveal_group( 'card', 'x' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<?php foreach ( $cards as $i => $card ) : ?>
			<?php
			$image       = ! empty( $card['image'] ) ? $card['image'] : null;
			$icon        = ! empty( $card['icon'] ) ? $card['icon'] : null;
			$title       = ! empty( $card['title'] ) ? $card['title'] : '';
			$card_desc   = ! empty( $card['description'] ) ? $card['description'] : '';
			$link_url    = ! empty( $card['link']['url'] ) ? $card['link']['url'] : '';
			$is_active   = ( 0 === $i );
			?>
			<div
				class="group/card relative h-[420px] min-w-[240px] flex-1 flex-shrink-0 snap-start overflow-hidden rounded-2xl transition-[flex-grow] duration-500 ease-in-out data-[active=true]:flex-[3]"
				data-expandable-card
				data-post-carousel-item
				data-index="<?php echo esc_attr( $i ); ?>"
				data-active="<?php echo $is_active ? 'true' : 'false'; ?>"
			>
				<?php if ( $image ) : ?>
					<img
						src="<?php echo esc_url( $image['url'] ); ?>"
						alt="<?php echo esc_attr( $image['alt'] ); ?>"
						class="absolute inset-0 h-full w-full object-cover grayscale transition-all duration-500 group-data-[active=true]/card:grayscale-0"
						loading="lazy"
					>
				<?php else : ?>
					<div class="absolute inset-0 bg-neutral-800"></div>
				<?php endif; ?>

				<div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>

				<div class="absolute inset-0 flex flex-col items-center justify-center gap-3 px-4 text-center opacity-100 transition-opacity duration-300 group-data-[active=true]/card:pointer-events-none group-data-[active=true]/card:opacity-0">
					<?php if ( $icon ) : ?>
						<img src="<?php echo esc_url( $icon['url'] ); ?>" alt="" class="h-14 w-14 object-contain" loading="lazy">
					<?php endif; ?>
					<?php if ( $title ) : ?>
						<p class="font-bold text-white"><?php echo esc_html( $title ); ?></p>
					<?php endif; ?>
				</div>

				<div class="absolute inset-0 flex flex-col justify-end p-6 opacity-0 transition-opacity duration-300 group-data-[active=true]/card:opacity-100">
					<?php if ( $icon ) : ?>
						<span class="mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-white/90">
							<img src="<?php echo esc_url( $icon['url'] ); ?>" alt="" class="h-6 w-6 object-contain" loading="lazy">
						</span>
					<?php endif; ?>
					<?php if ( $title ) : ?>
						<p class="text-lg font-bold text-white"><?php echo esc_html( $title ); ?></p>
					<?php endif; ?>
					<?php if ( $card_desc ) : ?>
						<p class="mt-1 text-caption text-neutral-200"><?php echo esc_html( $card_desc ); ?></p>
					<?php endif; ?>
				</div>

				<?php if ( $link_url ) : ?>
					<a
						href="<?php echo esc_url( $link_url ); ?>"
						class="absolute bottom-4 right-4 flex h-9 w-9 items-center justify-center rounded-full bg-white text-primary-500 opacity-0 transition-opacity duration-300 group-data-[active=true]/card:opacity-100"
						aria-label="<?php echo esc_attr( $title ); ?>"
					>
						<span class="h-3.5 w-3.5"><?php echo threeddx_icon( 'arrow-diagonal' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					</a>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</div>

	<div class="mt-8 flex items-center justify-between">
		<div class="flex items-center gap-1.5" data-post-carousel-dots>
			<?php foreach ( $cards as $i => $card ) : ?>
				<button
					type="button"
					class="h-2 rounded-full transition-all <?php echo 0 === $i ? 'w-6 bg-primary-500' : 'w-2 bg-primary-100'; ?>"
					data-post-carousel-dot
					data-index="<?php echo esc_attr( $i ); ?>"
					aria-label="<?php echo esc_attr( sprintf( 'Go to card %d', $i + 1 ) ); ?>"
				></button>
			<?php endforeach; ?>
		</div>

		<?php if ( $button ) : ?>
			<?php threeddx_button( $button ); ?>
		<?php endif; ?>
	</div>

</section>
