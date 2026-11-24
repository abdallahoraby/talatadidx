<?php
/**
 * Promo: Offers (promo_offers). The Promotions offer bands (Figma 10422:14972):
 * a header (13px caps eyebrow, 48/1.2 bold heading, light line, text link)
 * 40px over one of:
 *
 *  - "cards": a grid of offer cards (white, 1px #E9EAEA) in three looks:
 *      offer   (First Case 10422:15129) 32px padding, 24px corners, 16px
 *              apart: tag, 24/1.2 bold title, light line, a 36px bold price
 *              beside a light 70% note, and an orange button;
 *      package (Full-arch 10423:15077) the same with a 20/1.4 medium title
 *              and a 32px price pushed to the card's foot;
 *      value   (More ways to save 10424:15266) 24px padding, 20px corners,
 *              12px apart, 20px between cards: tag, 20/1.4 medium title, light
 *              14px line, then at the foot a light 13px note and a 24px bold
 *              cyan value;
 *  - "wide": one card (40px padding, 24px corners) with the tag, 24/1.2 bold
 *    title, light line and link, 12px apart, 48px from a right-aligned 36px
 *    price + note over an orange button (Pterygoid 10423:15108, Digital
 *    Zirconia 10423:15188, Single-unit 10423:15228);
 *  - "feature": a 32px-cornered card (40px padding) with the copy (tag, title,
 *    line, a 40/1.2 bold cyan offer over a light line, a button beside a text
 *    link, a second link) 48px from a 560x360 photo, then a navy quote card
 *    (24px corners, 40x32 padding): a 20/1.4 medium white quote over a light
 *    white-at-70% credit (Implant Planning 10422:15159).
 *
 * An optional orange button follows the content, 40px down.
 *
 * @package threeddx
 */

$variant = get_sub_field( 'variant' ) ?: 'cards';
$style   = get_sub_field( 'card_style' ) ?: 'offer';
$cols    = max( 1, min( 4, (int) get_sub_field( 'columns' ) ?: 2 ) );
$cards   = array_values( array_filter( (array) get_sub_field( 'cards' ), fn( $c ) => ! empty( $c['title'] ) ) );
$heights = array_map( 'intval', array_filter( array_map( 'trim', explode( ',', (string) get_sub_field( 'row_heights' ) ) ) ) );
$tint    = 'tint' === get_sub_field( 'background' );
$after   = get_sub_field( 'after_button' );

$grid_cols = array(
	1 => '',
	2 => 'md:grid-cols-2',
	3 => 'md:grid-cols-2 min-[1024px]:grid-cols-3',
	4 => 'md:grid-cols-2 min-[1024px]:grid-cols-4',
);

// The price line: a bold price beside a light, 70% grey note.
$price = function ( $amount, $note, $size ) {
	if ( ! $amount ) {
		return;
	}
	$sizes = array(
		'36' => 'text-[32px] tracking-[-0.96px] md:text-[36px] md:tracking-[-1.08px]',
		'32' => 'text-[28px] tracking-[-0.84px] md:text-[32px] md:tracking-[-0.96px]',
	);
	?>
	<p class="flex flex-wrap items-baseline <?php echo '36' === $size ? 'gap-3' : 'gap-2.5'; ?>">
		<span class="font-bold !leading-[1.2] text-primary-950 <?php echo esc_attr( $sizes[ $size ] ); ?>"><?php echo esc_html( $amount ); ?></span>
		<?php if ( $note ) : ?>
			<span class="text-base font-light leading-[1.4] tracking-[-0.16px] text-[rgba(82,82,82,0.7)]"><?php echo esc_html( $note ); ?></span>
		<?php endif; ?>
	</p>
	<?php
};

threeddx_promo_section_open( $tint ? 'bg-[rgba(0,161,213,0.04)]' : 'bg-white' );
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

		<?php if ( 'cards' === $variant && $cards ) : ?>
			<?php $value = 'value' === $style; ?>
			<div class="grid <?php echo $value ? 'gap-5 min-[1024px]:gap-x-5 min-[1024px]:gap-y-10' : 'gap-6'; ?> <?php echo esc_attr( $grid_cols[ $cols ] ); ?>"<?php echo threeddx_reveal_group( 'card', '', false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php foreach ( $cards as $i => $card ) : ?>
					<?php
					$row_h = $heights[ intdiv( $i, $cols ) ] ?? ( $heights ? end( $heights ) : 0 );
					$pad   = $value ? 'gap-3 rounded-[20px] p-6' : 'gap-4 rounded-3xl p-6 md:p-8';
					?>
					<div class="flex flex-col items-start border border-[#E9EAEA] bg-white <?php echo esc_attr( $pad ); ?><?php echo $row_h ? ' xl:h-[var(--card-h)]' : ''; ?>"<?php echo $row_h ? ' style="--card-h:' . (int) $row_h . 'px"' : ''; ?>>
						<?php threeddx_promo_tag( $card['tag'] ?? '', $card['tag_tone'] ?? 'cyan' ); ?>
						<?php if ( 'offer' === $style ) : ?>
							<h3 class="text-2xl font-bold !leading-[1.2] text-primary-950"><?php echo esc_html( $card['title'] ); ?></h3>
						<?php else : ?>
							<h3 class="text-xl font-medium leading-[1.4] text-primary-950"><?php echo esc_html( $card['title'] ); ?></h3>
						<?php endif; ?>
						<?php if ( ! empty( $card['text'] ) ) : ?>
							<p class="font-light leading-[1.4] text-[#525252] <?php echo $value ? 'text-sm tracking-[-0.14px]' : 'text-base tracking-[-0.16px]'; ?>"><?php echo esc_html( $card['text'] ); ?></p>
						<?php endif; ?>
						<?php if ( 'offer' !== $style ) : ?>
							<span class="flex-1" aria-hidden="true"></span>
						<?php endif; ?>
						<?php if ( $value ) : ?>
							<?php if ( ! empty( $card['price_note'] ) ) : ?>
								<p class="text-[13px] font-light leading-[1.4] tracking-[-0.13px] text-[rgba(82,82,82,0.8)]"><?php echo esc_html( $card['price_note'] ); ?></p>
							<?php endif; ?>
							<p class="text-2xl font-bold !leading-[1.2] text-primary-500"><?php echo esc_html( $card['price'] ?? '' ); ?></p>
						<?php else : ?>
							<?php $price( $card['price'] ?? '', $card['price_note'] ?? '', 'offer' === $style ? '36' : '32' ); ?>
							<?php threeddx_promo_button( $card['button'] ?? null ); ?>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>

		<?php elseif ( 'wide' === $variant && $cards ) : ?>
			<?php foreach ( $cards as $card ) : ?>
				<div class="flex flex-col gap-8 rounded-3xl border border-[#E9EAEA] bg-white p-6 md:p-10 min-[1024px]:flex-row min-[1024px]:items-center xl:gap-12"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<div class="flex min-w-0 flex-1 flex-col items-start gap-3">
						<?php threeddx_promo_tag( $card['tag'] ?? '', $card['tag_tone'] ?? 'cyan' ); ?>
						<h3 class="text-2xl font-bold !leading-[1.2] text-primary-950"><?php echo esc_html( $card['title'] ); ?></h3>
						<?php if ( ! empty( $card['text'] ) ) : ?>
							<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-[#525252]"><?php echo esc_html( $card['text'] ); ?></p>
						<?php endif; ?>
						<?php threeddx_promo_link( $card['link'] ?? null ); ?>
					</div>
					<div class="flex flex-col items-start gap-4 min-[1024px]:flex-none min-[1024px]:items-end">
						<?php $price( $card['price'] ?? '', $card['price_note'] ?? '', '36' ); ?>
						<?php threeddx_promo_button( $card['button'] ?? null ); ?>
					</div>
				</div>
			<?php endforeach; ?>

		<?php elseif ( 'feature' === $variant && $cards ) : ?>
			<?php
			$card  = $cards[0];
			$image = $card['image'] ?? null;
			?>
			<div class="flex flex-col gap-8 overflow-hidden rounded-[32px] border border-[#E9EAEA] bg-white p-6 md:p-10 min-[1024px]:flex-row min-[1024px]:items-center xl:gap-12"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<div class="flex min-w-0 flex-1 flex-col items-start gap-4">
					<?php threeddx_promo_tag( $card['tag'] ?? '', 'cyan12' ); ?>
					<h3 class="text-2xl font-bold !leading-[1.2] text-primary-950"><?php echo esc_html( $card['title'] ); ?></h3>
					<?php if ( ! empty( $card['text'] ) ) : ?>
						<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-[#525252]"><?php echo esc_html( $card['text'] ); ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $card['price'] ) ) : ?>
						<div class="flex flex-col gap-1">
							<p class="text-[32px] font-bold !leading-[1.2] tracking-[-0.96px] text-primary-500 md:text-[40px] md:tracking-[-1.2px]"><?php echo esc_html( $card['price'] ); ?></p>
							<?php if ( ! empty( $card['price_note'] ) ) : ?>
								<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-[#525252]"><?php echo esc_html( $card['price_note'] ); ?></p>
							<?php endif; ?>
						</div>
					<?php endif; ?>
					<div class="flex flex-wrap items-center gap-6">
						<?php threeddx_promo_button( $card['button'] ?? null ); ?>
						<?php threeddx_promo_link( $card['link'] ?? null ); ?>
					</div>
					<?php threeddx_promo_link( $card['link_2'] ?? null ); ?>
				</div>
				<?php if ( ! empty( $image['url'] ) ) : ?>
					<img src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( threeddx_image_alt( $image, $card['title'] ) ); ?>" class="aspect-[560/360] w-full rounded-3xl object-cover min-[1024px]:w-[45%] min-[1024px]:flex-none xl:h-[360px] xl:w-[560px]" loading="lazy">
				<?php endif; ?>
			</div>
			<?php if ( get_sub_field( 'quote' ) ) : ?>
				<figure class="flex flex-col gap-3 rounded-3xl bg-primary-950 px-6 py-6 md:px-10 md:py-8"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<blockquote class="text-[18px] font-medium !leading-[1.4] text-white md:text-xl"><?php echo esc_html( get_sub_field( 'quote' ) ); ?></blockquote>
					<?php if ( get_sub_field( 'quote_credit' ) ) : ?>
						<figcaption class="text-base font-light leading-[1.4] tracking-[-0.16px] text-white/70"><?php echo esc_html( get_sub_field( 'quote_credit' ) ); ?></figcaption>
					<?php endif; ?>
				</figure>
			<?php endif; ?>
		<?php endif; ?>

		<?php if ( ! empty( $after['url'] ) ) : ?>
			<div><?php threeddx_promo_button( $after ); ?></div>
		<?php endif; ?>
	</div>
</section>
