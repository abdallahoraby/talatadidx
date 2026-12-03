<?php
/**
 * Component: alternating photo / text rows.
 *
 * One row per item -- photo on one half, optional icon + title + description
 * + button on the other, swapping sides every row (1, 3, 5 photo left; 2, 4
 * photo right). Shared by the "Cards: Alternating Rows" layout (Restorations
 * hub, Figma 8074:63355) and the All-on-X rows layout (Figma 7671:14182).
 *
 * Phones stack each row photo-first. From 768 the rows sit side by side;
 * exact Figma sizes (rows 1280 wide on 80px margins, 10px apart, 640 × 443
 * photos with 16px corners, 32/24 type) at 1440.
 *
 * Args:
 *   rows         (array) Each: title, description, image (ACF array), icon (ACF array), link (ACF link).
 *   button_label (string) Shared label for every row's button.
 *
 * @package threeddx
 */

$rows         = ! empty( $args['rows'] ) && is_array( $args['rows'] ) ? array_values( $args['rows'] ) : array();
$button_label = ! empty( $args['button_label'] ) ? $args['button_label'] : __( 'Explore more', 'threeddx' );

if ( ! $rows ) {
	return;
}
?>
<div class="mx-auto flex max-w-[1440px] flex-col gap-10 px-4 md:gap-[10px] md:px-8 xl:px-20">
	<?php foreach ( $rows as $index => $row ) : ?>
		<?php
		$link        = ! empty( $row['link']['url'] ) ? $row['link'] : null;
		$image       = ! empty( $row['image'] ) && is_array( $row['image'] ) ? $row['image'] : null;
		$icon        = ! empty( $row['icon']['url'] ) ? $row['icon'] : null;
		$title       = $row['title'] ?? '';
		$photo_right = 1 === $index % 2;
		?>
		<article class="agency-row grid items-center gap-6 md:grid-cols-2 md:gap-0"<?php echo threeddx_reveal_group( 'step' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

			<div class="agency-row__media relative aspect-[640/443] overflow-hidden rounded-2xl bg-neutral-200<?php echo $photo_right ? ' md:order-2' : ''; ?>">
				<?php if ( $image ) : ?>
					<?php
					$img_attrs = array(
						'class'   => 'absolute inset-0 h-full w-full object-cover',
						'alt'     => threeddx_image_alt( $image, $title ),
						'loading' => 'lazy',
						'sizes'   => '(min-width: 1440px) 640px, (min-width: 768px) 50vw, 100vw',
					);
					$img_id    = (int) ( $image['ID'] ?? $image['id'] ?? 0 );
					if ( $img_id ) {
						echo wp_get_attachment_image( $img_id, 'large', false, $img_attrs );
					} elseif ( ! empty( $image['url'] ) ) {
						printf(
							'<img src="%1$s" alt="%2$s" class="%3$s" loading="lazy">',
							esc_url( $image['url'] ),
							esc_attr( $img_attrs['alt'] ),
							esc_attr( $img_attrs['class'] )
						);
					}
					?>
				<?php endif; ?>
			</div>

			<div class="flex flex-col items-start gap-6 md:p-6 lg:p-8 xl:p-10<?php echo $photo_right ? ' md:order-1' : ''; ?>">
				<div class="flex w-full flex-col items-start gap-4">
					<?php if ( $icon ) : ?>
						<img
							src="<?php echo esc_url( $icon['url'] ); ?>"
							alt=""
							width="110"
							height="110"
							class="h-20 w-20 shrink-0 xl:h-[110px] xl:w-[110px]"
							loading="lazy"
						>
					<?php endif; ?>
					<?php if ( $title ) : ?>
						<h3 class="text-2xl font-bold leading-[1.1] text-primary-950 md:text-[28px] xl:text-[32px]">
							<?php echo esc_html( $title ); ?>
						</h3>
					<?php endif; ?>
					<?php if ( ! empty( $row['description'] ) ) : ?>
						<?php // A line break in the text is a Figma hand break: kept at 1440 only. ?>
						<p class="text-lg font-medium leading-[1.4] text-[#56666E] md:text-xl xl:text-[24px] xl:leading-[1.4] [&_br]:hidden xl:[&_br]:inline">
							<?php echo nl2br( esc_html( trim( $row['description'] ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</p>
					<?php endif; ?>
				</div>

				<?php if ( $link ) : ?>
					<a
						href="<?php echo esc_url( $link['url'] ); ?>"
						target="<?php echo esc_attr( ! empty( $link['target'] ) ? $link['target'] : '_self' ); ?>"
						<?php echo '_blank' === ( $link['target'] ?? '' ) ? 'rel="noopener noreferrer"' : ''; ?>
						class="inline-flex h-[46px] items-center justify-center rounded-full bg-secondary-500 px-5 text-base font-medium leading-[1.4] tracking-[-0.16px] text-white transition-colors duration-300 hover:bg-secondary-600 hover:shadow-lg"
						<?php if ( $title ) : ?>
							aria-label="<?php echo esc_attr( $button_label . ': ' . $title ); ?>"
						<?php endif; ?>
					>
						<?php echo esc_html( $button_label ); ?>
					</a>
				<?php endif; ?>
			</div>

		</article>
	<?php endforeach; ?>
</div>
