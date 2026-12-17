<?php
/**
 * Promo: Raffle (promo_raffle). Promotions "Black Friday Raffle" (Figma
 * 10422:15077): a white card (1px #E9EAEA, 32px corners, 32px padding) with
 * a 460x420 photo (24px corners) 48px from the content: an orange tag beside
 * the dates (16/1.4 medium #525252), a 24/1.2 bold navy title, a light line,
 * the entries table (16px corners, 1px #E9EAEA; a cyan-at-8% bold header row,
 * then light navy rows with bold cyan entries, 20x12 padded) and the button,
 * 16px apart.
 *
 * Table rows: "Purchase | Entries" per line; the first line is the header.
 *
 * @package threeddx
 */

$image  = get_sub_field( 'image' );
$rows   = threeddx_promo_pairs( get_sub_field( 'table' ) );
$button = get_sub_field( 'button' );
$head   = $rows ? array_shift( $rows ) : null;

threeddx_promo_section_open();
?>
	<div class="mx-auto max-w-7xl px-4 md:px-10 xl:px-20">
		<div class="flex flex-col gap-8 overflow-hidden rounded-[32px] border border-[#E9EAEA] bg-white p-5 md:p-8 min-[1024px]:flex-row min-[1024px]:items-start xl:gap-12"<?php echo threeddx_motion( array( 'y' => 32, 'duration' => 650 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php if ( ! empty( $image['url'] ) ) : ?>
				<img src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( threeddx_image_alt( $image, get_sub_field( 'title' ) ) ); ?>" class="aspect-[460/420] w-full rounded-3xl <?php echo ( ! empty( $image['height'] ) && $image['height'] > $image['width'] ) ? 'bg-[#0A0909] object-contain' : 'object-cover'; ?> min-[1024px]:w-[40%] min-[1024px]:flex-none xl:h-[420px] xl:w-[460px]" loading="lazy">
			<?php endif; ?>
			<div class="flex min-w-0 flex-1 flex-col items-start gap-4">
				<div class="flex flex-wrap items-center gap-3">
					<?php threeddx_promo_tag( get_sub_field( 'tag' ), 'orange' ); ?>
					<?php if ( get_sub_field( 'dates' ) ) : ?>
						<span class="text-base font-medium leading-[1.4] tracking-[-0.16px] text-[#525252]"><?php echo esc_html( get_sub_field( 'dates' ) ); ?></span>
					<?php endif; ?>
				</div>
				<h2 class="text-2xl font-bold !leading-[1.2] text-primary-950"><?php echo esc_html( get_sub_field( 'title' ) ); ?></h2>
				<?php if ( get_sub_field( 'text' ) ) : ?>
					<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-[#525252]"><?php echo esc_html( get_sub_field( 'text' ) ); ?></p>
				<?php endif; ?>
				<?php if ( $rows ) : ?>
					<table class="w-full overflow-hidden rounded-2xl text-base leading-[1.4] tracking-[-0.16px] text-primary-950 [border-collapse:separate] [border-spacing:0] [box-shadow:0_0_0_1px_#E9EAEA_inset]">
						<?php if ( $head ) : ?>
							<thead>
								<tr class="bg-[rgba(0,161,213,0.08)] font-bold">
									<th scope="col" class="px-5 py-3 text-left font-bold"><?php echo esc_html( $head[0] ); ?></th>
									<th scope="col" class="px-5 py-3 text-right font-bold"><?php echo esc_html( $head[1] ); ?></th>
								</tr>
							</thead>
						<?php endif; ?>
						<tbody>
							<?php foreach ( $rows as $row ) : ?>
								<tr>
									<td class="border-t border-[#E9EAEA] px-5 py-3 font-light"><?php echo esc_html( $row[0] ); ?></td>
									<td class="border-t border-[#E9EAEA] px-5 py-3 text-right font-bold text-primary-500"><?php echo esc_html( $row[1] ); ?></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				<?php endif; ?>
				<?php threeddx_promo_button( $button ); ?>
			</div>
		</div>
	</div>
</section>
