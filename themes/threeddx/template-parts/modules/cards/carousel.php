<?php
/**
 * Cards: Carousel layout (cards_carousel).
 *
 * Each card is one of three types (see inc/acf-layouts/cards.php):
 * background_only, image_title_button, image_title. Every field beyond
 * card_type/background_color is optional and combinable regardless of
 * type -- e.g. an image_title card with no title renders as image-only.
 *
 * @package threeddx
 */

// "Expanding cards" (2026 home page "What we do", Figma 7974:42702); see carousel-expanding.php.
if ( 'expanding' === get_sub_field( 'layout_style' ) ) {
	include __DIR__ . '/carousel-expanding.php';
	return;
}

$heading          = get_sub_field( 'heading' );
$description      = get_sub_field( 'description' );
$cards            = get_sub_field( 'cards' );
$partners_heading = get_sub_field( 'partners_heading' );
$partner_logos    = get_sub_field( 'partner_logos' );
$corner_class     = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );

$bg_classes = array(
	'neutral-900'   => 'bg-neutral-900',
	'neutral-800'   => 'bg-neutral-800',
	'primary-500'   => 'bg-primary-500',
	'secondary-500' => 'bg-secondary-500',
	'white'         => 'bg-white',
);
?>
<section class="overflow-hidden bg-gradient-to-b from-neutral-950 via-neutral-950 to-primary-950 px-6 py-16 md:px-16 xl:px-20 <?php echo esc_attr( $corner_class ); ?>">

	<div class="mb-10 flex flex-col items-start justify-between gap-4 md:flex-row md:items-end">
		<div>
			<?php if ( $heading ) : ?>
				<h2 class="font-display uppercase text-display-24 text-white md:text-display-30"><?php echo esc_html( $heading ); ?></h2>
			<?php endif; ?>
			<?php if ( $description ) : ?>
				<p class="mt-2 text-paragraph text-neutral-300"><?php echo esc_html( $description ); ?></p>
			<?php endif; ?>
		</div>

		<?php if ( ! empty( $cards ) ) : ?>
			<div class="flex shrink-0 gap-3" data-carousel-controls>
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
					class="flex h-11 w-11 items-center justify-center rounded-full bg-white text-neutral-950"
					data-carousel-next
					aria-label="<?php esc_attr_e( 'Next', 'threeddx' ); ?>"
				>
					<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
				</button>
			</div>
		<?php endif; ?>
	</div>

	<?php if ( ! empty( $cards ) ) : ?>
		<div class="flex snap-x snap-mandatory gap-lg overflow-x-auto pb-2" data-carousel-track<?php echo threeddx_reveal_group( 'card', 'x' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php foreach ( $cards as $card ) : ?>
				<?php
				$type       = ! empty( $card['card_type'] ) ? $card['card_type'] : 'image_title';
				$bg_key     = ! empty( $card['background_color'] ) ? $card['background_color'] : 'neutral-800';
				$bg_class   = isset( $bg_classes[ $bg_key ] ) ? $bg_classes[ $bg_key ] : $bg_classes['neutral-800'];
				$text_class = 'white' === $bg_key ? 'text-neutral-900' : 'text-white';
				$image      = ! empty( $card['image'] ) ? $card['image'] : null;
				$avatars    = ! empty( $card['avatars'] ) ? $card['avatars'] : array();
				$eyebrow    = ! empty( $card['eyebrow_text'] ) ? $card['eyebrow_text'] : '';
				$badge      = ! empty( $card['badge_text'] ) ? $card['badge_text'] : '';
				$title      = ! empty( $card['title'] ) ? $card['title'] : '';
				$card_desc  = ! empty( $card['description'] ) ? $card['description'] : '';
				$button     = ! empty( $card['button'] ) ? $card['button'] : null;
				$stat_number = ! empty( $card['stat_number'] ) ? $card['stat_number'] : '';
				$stat_label  = ! empty( $card['stat_label'] ) ? $card['stat_label'] : '';
				$stat_bars   = ! empty( $card['stat_bars'] ) ? $card['stat_bars'] : array();
				?>
				<div class="flex h-80 w-72 flex-shrink-0 snap-start flex-col overflow-hidden rounded-2xl <?php echo esc_attr( $bg_class . ' ' . $text_class ); ?> md:w-80">

					<?php if ( 'background_only' === $type ) : ?>

						<div class="flex h-full flex-col justify-between p-6">
							<div>
								<?php if ( ! empty( $avatars ) || $eyebrow ) : ?>
									<div class="flex items-center gap-2">
										<?php if ( ! empty( $avatars ) ) : ?>
											<div class="flex items-center">
												<?php
												foreach ( $avatars as $i => $avatar_row ) :
													$avatar_img = ! empty( $avatar_row['image'] ) ? $avatar_row['image'] : null;
													if ( ! $avatar_img ) {
														continue;
													}
													?>
													<img
														src="<?php echo esc_url( $avatar_img['url'] ); ?>"
														alt="<?php echo esc_attr( $avatar_img['alt'] ); ?>"
														class="h-7 w-7 rounded-full border-2 border-white/50 object-cover <?php echo $i > 0 ? '-ml-2' : ''; ?>"
														loading="lazy"
													>
												<?php endforeach; ?>
											</div>
										<?php endif; ?>
										<?php if ( $eyebrow ) : ?>
											<span class="text-caption"><?php echo esc_html( $eyebrow ); ?></span>
										<?php endif; ?>
									</div>
								<?php endif; ?>
							</div>
							<div>
								<?php if ( $badge ) : ?>
									<span class="mb-3 inline-flex items-center gap-1.5 rounded-full bg-white px-3 py-1.5 text-caption font-medium text-neutral-900">
										<svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8 21h8m-4-4v4M7 4h10v4a5 5 0 0 1-10 0V4Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M17 6h2a2 2 0 0 1-2 4M7 6H5a2 2 0 0 0 2 4"/></svg>
										<?php echo esc_html( $badge ); ?>
									</span>
								<?php endif; ?>
								<?php if ( $title ) : ?>
									<p class="mb-1 font-bold"><?php echo esc_html( $title ); ?></p>
								<?php endif; ?>
								<?php if ( $card_desc ) : ?>
									<p class="text-caption <?php echo 'white' === $bg_key ? 'text-neutral-600' : 'text-white/80'; ?>"><?php echo esc_html( $card_desc ); ?></p>
								<?php endif; ?>
							</div>
						</div>

					<?php elseif ( 'stat' === $type ) : ?>

						<div class="flex h-full flex-col justify-between p-6">
							<div>
								<?php if ( $stat_number ) : ?>
									<p class="text-h1"><?php echo esc_html( $stat_number ); ?></p>
								<?php endif; ?>
								<?php if ( $stat_label ) : ?>
									<p class="mt-1 text-caption <?php echo 'white' === $bg_key ? 'text-neutral-600' : 'text-neutral-400'; ?>"><?php echo esc_html( $stat_label ); ?></p>
								<?php endif; ?>
							</div>
							<?php if ( ! empty( $stat_bars ) ) : ?>
								<div class="flex h-24 items-end gap-1.5">
									<?php
									foreach ( $stat_bars as $bar ) :
										$bar_value = isset( $bar['value'] ) && '' !== $bar['value'] ? (int) $bar['value'] : 50;
										$bar_color = ! empty( $bar['color'] ) && 'secondary' === $bar['color'] ? 'bg-secondary-500' : 'bg-primary-500';
										?>
										<div class="w-4 flex-1 rounded-t <?php echo esc_attr( $bar_color ); ?>" style="height: <?php echo esc_attr( max( 5, min( 100, $bar_value ) ) ); ?>%"></div>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
						</div>

					<?php else : // image_title or image_title_button. ?>

						<div class="flex flex-1 flex-col p-6">
							<?php if ( $title ) : ?>
								<p class="text-h5"><?php echo esc_html( $title ); ?></p>
							<?php endif; ?>
							<?php if ( $card_desc ) : ?>
								<p class="mt-1 text-caption <?php echo 'white' === $bg_key ? 'text-neutral-600' : 'text-white/80'; ?>"><?php echo esc_html( $card_desc ); ?></p>
							<?php endif; ?>
							<?php if ( 'image_title_button' === $type && $button ) : ?>
								<div class="mt-3"><?php threeddx_button( $button ); ?></div>
							<?php endif; ?>
						</div>
						<?php if ( $image ) : ?>
							<img
								src="<?php echo esc_url( $image['url'] ); ?>"
								alt="<?php echo esc_attr( $image['alt'] ); ?>"
								class="h-40 w-full flex-shrink-0 object-cover"
								loading="lazy"
							>
						<?php endif; ?>

					<?php endif; ?>

				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<?php if ( ! empty( $partner_logos ) ) : ?>
		<div class="mt-16 overflow-hidden">
			<?php if ( $partners_heading ) : ?>
				<p class="mb-8 text-center text-paragraph uppercase tracking-widest text-neutral-300"><?php echo esc_html( $partners_heading ); ?></p>
			<?php endif; ?>

			<div class="flex w-max animate-marquee gap-16" data-marquee>
				<?php
				// Rendered twice back-to-back for a seamless CSS-only loop.
				for ( $pass = 0; $pass < 2; $pass++ ) :
					foreach ( $partner_logos as $partner ) :
						$logo = ! empty( $partner['logo'] ) ? $partner['logo'] : null;
						if ( ! $logo ) {
							continue;
						}
						?>
						<img
							src="<?php echo esc_url( $logo['url'] ); ?>"
							alt="<?php echo esc_attr( $logo['alt'] ); ?>"
							class="h-8 w-auto flex-shrink-0 object-contain opacity-70 grayscale invert"
							loading="lazy"
						>
						<?php
					endforeach;
				endfor;
				?>
			</div>
		</div>
	<?php endif; ?>

</section>
