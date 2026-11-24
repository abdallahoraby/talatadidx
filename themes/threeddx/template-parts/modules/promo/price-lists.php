<?php
/**
 * Promo: Price Lists (promo_price-lists). Promotions "For dental labs"
 * (Figma 10425:15106): the header 40px over three cards (24px apart, 24px
 * corners, 32px padding, 14px between parts, 583px tall at 1440), then an
 * orange button 40px down. A card: an optional photo (180px, 16px corners),
 * a tag, a 24/1.2 bold title, a light line, the price rows (15/1.4: a light
 * label beside a bold price, 10px padded, 1px rules) and, at the foot, a
 * bold highlight line and a text link.
 *
 *  - "navy" card: #032B3C with white text; its rows sit on a white-at-6%
 *    panel (16px corners, 20x4 padding) pushed to the foot, white-at-15%
 *    rules, an orange highlight and a #66D1ED link;
 *  - "white" card: 1px #E9EAEA, navy rows with #E9EAEA rules right under the
 *    title (or, with a photo, at the foot), a cyan highlight.
 *
 * Rows: "label | price" per line.
 *
 * @package threeddx
 */

$cards = array_values( array_filter( (array) get_sub_field( 'cards' ), fn( $c ) => ! empty( $c['title'] ) ) );

threeddx_promo_section_open( 'tint' === get_sub_field( 'background' ) ? 'bg-[rgba(0,161,213,0.04)]' : 'bg-white' );
?>
	<div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 md:gap-10 md:px-10 xl:px-20">
		<?php
		threeddx_promo_head(
			array(
				'eyebrow' => get_sub_field( 'eyebrow' ),
				'heading' => get_sub_field( 'heading' ),
				'intro'   => get_sub_field( 'intro' ),
				'link'    => get_sub_field( 'link' ),
			)
		);
		?>
		<div class="grid gap-6 min-[1024px]:grid-cols-3"<?php echo threeddx_reveal_group( 'card', '', false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php foreach ( $cards as $card ) : ?>
				<?php
				$navy  = 'navy' === ( $card['style'] ?? 'white' );
				$image = $card['image'] ?? null;
				$rows  = threeddx_promo_pairs( $card['rows'] ?? '' );
				$foot  = $navy || ! empty( $image['url'] );
				?>
				<div class="flex flex-col items-start gap-3.5 rounded-3xl p-6 md:p-8 xl:h-[583px] <?php echo $navy ? 'bg-primary-950 text-white' : 'border border-[#E9EAEA] bg-white text-primary-950'; ?>">
					<?php if ( ! empty( $image['url'] ) ) : ?>
						<img src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( threeddx_image_alt( $image, $card['title'] ) ); ?>" class="h-[180px] w-full rounded-2xl object-cover" loading="lazy">
					<?php endif; ?>
					<?php threeddx_promo_tag( $card['tag'] ?? '', $navy ? 'dark' : 'cyan' ); ?>
					<h3 class="text-2xl font-bold !leading-[1.2] <?php echo $navy ? 'text-white' : 'text-primary-950'; ?>"><?php echo esc_html( $card['title'] ); ?></h3>
					<?php if ( ! empty( $card['text'] ) ) : ?>
						<p class="text-base font-light leading-[1.4] tracking-[-0.16px] <?php echo $navy ? 'text-white/85' : 'text-[#525252]'; ?>"><?php echo esc_html( $card['text'] ); ?></p>
					<?php endif; ?>
					<?php if ( $foot ) : ?>
						<span class="flex-1" aria-hidden="true"></span>
					<?php endif; ?>
					<?php if ( $rows ) : ?>
						<dl class="flex w-full flex-col text-[15px] leading-[1.4] tracking-[-0.15px] <?php echo $navy ? 'rounded-2xl bg-white/[0.06] px-5 py-1' : ''; ?>">
							<?php foreach ( $rows as $ri => $row ) : ?>
								<div class="flex items-center gap-4 py-2.5<?php echo $ri ? ( $navy ? ' border-t border-white/15' : ' border-t border-[#E9EAEA]' ) : ''; ?>">
									<dt class="min-w-0 flex-1 font-light<?php echo $navy ? ' text-white/85' : ''; ?>"><?php echo esc_html( $row[0] ); ?></dt>
									<dd class="whitespace-nowrap font-bold"><?php echo esc_html( $row[1] ); ?></dd>
								</div>
							<?php endforeach; ?>
						</dl>
					<?php endif; ?>
					<?php if ( ! empty( $card['highlight'] ) ) : ?>
						<p class="text-base font-bold leading-[1.4] tracking-[-0.16px] <?php echo $navy ? 'text-[#F2701C]' : 'text-primary-500'; ?>"><?php echo esc_html( $card['highlight'] ); ?></p>
					<?php endif; ?>
					<?php threeddx_promo_link( $card['link'] ?? null, $navy ); ?>
				</div>
			<?php endforeach; ?>
		</div>
		<?php if ( ! empty( get_sub_field( 'button' )['url'] ) ) : ?>
			<div><?php threeddx_promo_button( get_sub_field( 'button' ) ); ?></div>
		<?php endif; ?>
	</div>
</section>
