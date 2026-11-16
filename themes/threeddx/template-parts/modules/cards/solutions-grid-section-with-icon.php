<?php
/**
 * Cards: Solutions Grid Section With Icon (cards_solutions-grid-section-with-icon).
 *
 * Badge + two-line heading over a three-column grid of icon cards. Spacing
 * and type follow the Figma "Key Benefits Section" frame; the hover gradient
 * lives in src/scss/components/_icon-cards.scss.
 *
 * @package threeddx
 */

$badge = get_sub_field( 'badge' );
$title = get_sub_field( 'title' );
$subtitle = get_sub_field( 'subtitle' );
$cards = get_sub_field( 'cards' );

$highlight_first = (bool) get_sub_field( 'highlight_first' );
$two_line_titles = (bool) get_sub_field( 'two_line_titles' );
$first_row_min   = (int) get_sub_field( 'first_row_min_height' );
// Guided Surgery Kits (Figma 9123:50400): the second row is 272px.
$other_rows_min  = (int) get_sub_field( 'other_rows_min_height' );
// Guided Surgery (Figma 8202:35990): each card's text sits right under its own title, not lined up across the row.
$hug_text        = (bool) get_sub_field( 'hug_text' );
$band            = threeddx_band();
?>

<?php // Batch 3 bands follow Figma's Inter, drawn without optical sizing. ?>
<section class="<?php echo esc_attr( $band['class'] ? $band['class'] . ' [font-optical-sizing:none]' : '' ); ?> max-w-7xl mx-auto px-4 sm:px-6 md:px-10 xl:px-20 font-sans"<?php echo $band['style'] || $first_row_min || $other_rows_min ? ' style="' . esc_attr( $band['style'] . ( $first_row_min ? '--sg-row1-h:' . $first_row_min . 'px;' : '' ) . ( $other_rows_min ? '--sg-row2-h:' . $other_rows_min . 'px;' : '' ) ) . '"' : ''; ?>>
	<?php if ( ! empty( $badge ) || ! empty( $title ) ) : ?>
		<div class="mb-10 flex flex-col items-start gap-4 <?php echo $band['class'] ? 'max-w-[960px] xl:max-w-[1040px]' : 'max-w-[759px]'; ?>">
			<?php if ( ! empty( $badge ) ) : ?>
				<span class="inline-flex items-center rounded-[40px] border border-primary-500/30 px-3 py-2 text-base font-medium leading-[1.4] tracking-[-0.16px] text-primary-500">
					<?php echo esc_html( $badge ); ?>
				</span>
			<?php endif; ?>

			<?php if ( ! empty( $title ) ) : ?>
				<h2 class="text-3xl font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[48px]">
					<?php echo wp_kses_post( $title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</h2>
			<?php endif; ?>

			<?php if ( ! empty( $subtitle ) ) : ?>
				<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-[#4D4D4D]"><?php echo esc_html( $subtitle ); ?></p>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<?php if ( ! empty( $cards ) ) : ?>
		<?php // The gradient appears on the hovered card only; no card is highlighted by default unless "Highlight First Card" is on (see components/_icon-cards.scss). ?>
		<div class="sg-grid<?php echo $hug_text ? ' sg-grid--hug' : ''; ?> grid grid-cols-1 gap-6 md:grid-cols-3 md:gap-8"<?php echo threeddx_reveal_group( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php foreach ( $cards as $card_index => $card ) : ?>
				<div class="sg-card<?php echo ( $highlight_first && 0 === $card_index ) ? ' sg-card--active' : ''; ?><?php echo ( $first_row_min && $card_index < 3 ) ? ' md:min-h-[var(--sg-row1-h)]' : ''; ?><?php echo ( $other_rows_min && $card_index >= 3 ) ? ' md:min-h-[var(--sg-row2-h)]' : ''; ?> relative flex flex-col items-start gap-4 overflow-hidden rounded-3xl border border-[#E6E6E6] bg-white p-[25px]<?php echo $hug_text ? ' pr-[22px]' . ( $card_index < 3 || ! $other_rows_min ? ' xl:max-h-[var(--sg-row1-h)]' : '' ) : ''; ?>" data-card-outline="off">
					<span class="sg-card__bg" aria-hidden="true"></span>

					<?php if ( ! empty( $card['icon'] ) && 'image/svg+xml' === ( $card['icon']['mime_type'] ?? '' ) ) : ?>
						<?php // A bare line icon (Figma SVG, e.g. Final Restorations): 26px, on a 46px cyan 14% chip. ?>
						<span class="sg-card__chip flex h-[46px] w-[46px] flex-none items-center justify-center rounded-xl">
							<img
								src="<?php echo esc_url( $card['icon']['url'] ); ?>"
								alt="<?php echo esc_attr( $card['icon']['alt'] ); ?>"
								class="h-[26px] w-[26px]"
								loading="lazy"
							/>
						</span>
					<?php elseif ( ! empty( $card['icon'] ) ) : ?>
						<span class="flex h-[46px] w-[46px] flex-none items-center justify-center overflow-hidden rounded-xl">
							<img
								src="<?php echo esc_url( $card['icon']['url'] ); ?>"
								alt="<?php echo esc_attr( $card['icon']['alt'] ); ?>"
								class="h-[46px] w-[46px] object-contain"
								loading="lazy"
							/>
						</span>
					<?php endif; ?>

					<?php if ( ! empty( $card['title'] ) ) : ?>
						<h3 class="sg-card__title text-xl font-bold !leading-[1.4]<?php echo $two_line_titles ? ' md:min-h-[2.8em]' : ''; ?>">
							<?php echo esc_html( $card['title'] ); ?>
						</h3>
					<?php endif; ?>

					<?php if ( ! empty( $card['description'] ) ) : ?>
						<p class="sg-card__text min-h-[66px] text-base font-medium leading-[1.4] tracking-[-0.16px]">
							<?php echo esc_html( $card['description'] ); ?>
						</p>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</section>
