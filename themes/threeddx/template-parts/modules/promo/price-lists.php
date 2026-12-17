<?php
/**
 * Promo: Price Lists (promo_price-lists). Promotions "For dental labs"
 * (Figma 10425:15106, 56px top and bottom): two columns 64px apart.
 *
 *  - left, 420px: the eyebrow, 48/1.2 heading and light line, 22px apart,
 *    then the orange button over an outlined button (the section link);
 *  - right: numbered service panels, 16px apart (24px corners, 32x28
 *    padding, 20px between parts): a 52px number tile (16px corners) beside
 *    a 12px bold tag over a 24/1.2 bold title and an outlined link button;
 *    a light 14px line; the price boxes (white, 1px #E9EAEA, 14px corners,
 *    16x14 padding: a 20px bold price over a light 12px label; three or four
 *    to a row); and a pill with a tag icon and the highlight in 14px bold.
 *
 *    "navy" (featured) panel: orange at 4% with a 1.5px orange-at-45% line,
 *    an orange number tile, tag and highlight pill; "white" panels: cyan at
 *    4% with a 1px #E9EAEA line, a navy number tile, cyan tag and pill. A
 *    white panel without a highlight shows its labels in orange (kit tiers).
 *
 * Rows: "label | price" per line.
 *
 * @package threeddx
 */

$cards = array_values( array_filter( (array) get_sub_field( 'cards' ), fn( $c ) => ! empty( $c['title'] ) ) );

$asset = get_template_directory_uri() . '/assets/figma-2026-12/promo/';

threeddx_promo_section_open( 'bg-white' );
?>
	<div class="mx-auto flex max-w-7xl flex-col gap-10 px-4 md:px-10 min-[1024px]:flex-row min-[1024px]:items-start xl:gap-16 xl:px-20">
		<div class="flex flex-col items-start gap-[22px] min-[1024px]:w-[34%] min-[1024px]:flex-none xl:w-[420px]"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php if ( get_sub_field( 'eyebrow' ) ) : ?>
				<p class="text-sm font-bold uppercase leading-[1.4] text-primary-500"><?php echo esc_html( get_sub_field( 'eyebrow' ) ); ?></p>
			<?php endif; ?>
			<h2 class="text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[40px] xl:text-[48px]"><?php echo esc_html( get_sub_field( 'heading' ) ); ?></h2>
			<?php if ( get_sub_field( 'intro' ) ) : ?>
				<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-[#525252]"><?php echo esc_html( get_sub_field( 'intro' ) ); ?></p>
			<?php endif; ?>
			<div class="flex flex-col items-start gap-2.5 pt-1.5">
				<?php threeddx_promo_button( get_sub_field( 'button' ) ); ?>
				<?php threeddx_promo_button( get_sub_field( 'link' ), 'outline' ); ?>
			</div>
		</div>
		<div class="flex min-w-0 flex-1 flex-col gap-4"<?php echo threeddx_reveal_group( 'card', '', false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php foreach ( $cards as $ci => $card ) : ?>
				<?php
				$hot   = 'navy' === ( $card['style'] ?? 'white' );
				$rows  = threeddx_promo_pairs( $card['rows'] ?? '' );
				$tiers = ! $hot && empty( $card['highlight'] );
				$cols  = count( $rows ) > 4 ? 'min-[560px]:grid-cols-2 md:grid-cols-4' : 'min-[560px]:grid-cols-3';
				?>
				<div class="flex flex-col gap-5 rounded-3xl px-5 py-6 md:px-8 md:py-7 <?php echo $hot ? 'border-[1.5px] border-[rgba(242,112,28,0.45)] bg-[rgba(242,112,28,0.04)]' : 'border border-[#E9EAEA] bg-[rgba(0,161,213,0.04)]'; ?>">
					<div class="flex flex-wrap items-center gap-[18px]">
						<span class="flex h-[52px] w-[52px] flex-none items-center justify-center rounded-2xl text-xl font-bold leading-[1.4] text-white <?php echo $hot ? 'bg-secondary-500' : 'bg-primary-950'; ?>"><?php echo esc_html( sprintf( '%02d', $ci + 1 ) ); ?></span>
						<div class="flex min-w-0 flex-1 flex-col gap-1">
							<?php if ( ! empty( $card['tag'] ) ) : ?>
								<p class="text-xs font-bold uppercase leading-[1.4] <?php echo $hot ? 'text-secondary-500' : 'text-primary-500'; ?>"><?php echo esc_html( $card['tag'] ); ?></p>
							<?php endif; ?>
							<h3 class="text-2xl font-bold !leading-[1.2] text-primary-950"><?php echo esc_html( $card['title'] ); ?></h3>
						</div>
						<?php threeddx_promo_button( $card['link'] ?? null, 'outline' ); ?>
					</div>
					<?php if ( ! empty( $card['text'] ) ) : ?>
						<p class="text-sm font-light leading-[1.4] text-[#525252]"><?php echo esc_html( $card['text'] ); ?></p>
					<?php endif; ?>
					<?php if ( $rows ) : ?>
						<ul class="grid gap-3 <?php echo esc_attr( $cols ); ?>">
							<?php foreach ( $rows as $row ) : ?>
								<li class="flex flex-col gap-1.5 rounded-[14px] border border-[#E9EAEA] bg-white px-4 py-3.5 leading-[1.4]">
									<span class="text-xl font-bold text-primary-950"><?php echo esc_html( $row[1] ); ?></span>
									<span class="text-xs font-light <?php echo $tiers ? 'text-secondary-500' : 'text-[#525252]'; ?>"><?php echo esc_html( $row[0] ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
					<?php if ( ! empty( $card['highlight'] ) ) : ?>
						<p class="inline-flex items-center gap-2.5 self-start rounded-full px-3.5 py-2 text-sm font-bold leading-[1.4] <?php echo $hot ? 'bg-[rgba(242,112,28,0.12)] text-secondary-500' : 'bg-[rgba(0,161,213,0.1)] text-primary-500'; ?>"><img src="<?php echo esc_url( $asset . ( $hot ? 'tag-orange.svg' : 'tag-cyan.svg' ) ); ?>" width="16" height="16" alt="" class="flex-none"><?php echo esc_html( $card['highlight'] ); ?></p>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
