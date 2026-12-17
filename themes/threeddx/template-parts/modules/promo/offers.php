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
 *  - "split": no card; the copy (14px bold cyan eyebrow, 48/1.2 heading, tag,
 *    24/1.2 title, light line, then a bold check list, numbered step chips or
 *    two option cards with a row of small checks, then a rule and a 48px price
 *    beside a cyan unit pill, then the orange button and an outlined button),
 *    20px apart, 56px from a 500x540 photo (28px corners) with a white badge
 *    in a top corner, or a 540x520 contained photo on the left with a white
 *    price card in its lower left (Pterygoid 10423:15108, Digital Zirconia
 *    10423:15188, Single-unit 10423:15228);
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
		if ( 'split' !== $variant ) :
		threeddx_promo_head(
			array(
				'eyebrow' => get_sub_field( 'eyebrow' ),
				'heading' => get_sub_field( 'heading' ),
				'intro'   => get_sub_field( 'intro' ),
				'link'    => get_sub_field( 'link' ),
			)
		);
		endif;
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

		<?php elseif ( 'split' === $variant && $cards ) : ?>
			<?php
			$card     = $cards[0];
			$image    = $card['image'] ?? null;
			$left     = 'left' === get_sub_field( 'split_side' );
			$checks   = threeddx_promo_lines( get_sub_field( 'split_checks' ) );
			$steps    = threeddx_promo_lines( get_sub_field( 'split_steps' ) );
			$options  = threeddx_promo_pairs( get_sub_field( 'split_options' ) );
			$meta     = threeddx_promo_lines( get_sub_field( 'split_meta' ) );
			$badge    = get_sub_field( 'split_badge' );
			$on_photo = (bool) get_sub_field( 'split_price_card' );
			$asset    = get_template_directory_uri() . '/assets/figma-2026-12/promo/';
			$icons    = array( 'layers.svg', 'cube.svg' );
			$eyebrow  = get_sub_field( 'eyebrow' );
			$heading  = get_sub_field( 'heading' );
			?>
			<div class="flex flex-col gap-10 min-[1024px]:flex-row min-[1024px]:items-center xl:gap-14">
				<div class="flex min-w-0 flex-1 flex-col items-start gap-5 <?php echo $left ? 'min-[1024px]:order-2' : ''; ?>"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<?php if ( $eyebrow ) : ?>
						<p class="text-sm font-bold uppercase leading-[1.4] text-primary-500"><?php echo esc_html( $eyebrow ); ?></p>
					<?php endif; ?>
					<?php if ( $heading ) : ?>
						<h2 class="text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[40px] xl:text-[48px]"><?php echo esc_html( $heading ); ?></h2>
					<?php endif; ?>
					<?php if ( ! empty( $card['tag'] ) ) : ?>
						<span class="inline-flex rounded-full bg-[rgba(0,161,213,0.12)] px-3 py-1.5 text-xs font-bold uppercase leading-[1.4] text-primary-500"><?php echo esc_html( $card['tag'] ); ?></span>
					<?php endif; ?>
					<h3 class="text-2xl font-bold !leading-[1.2] text-primary-950"><?php echo esc_html( $card['title'] ); ?></h3>
					<?php if ( ! empty( $card['text'] ) ) : ?>
						<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-[#525252]"><?php echo esc_html( $card['text'] ); ?></p>
					<?php endif; ?>
					<?php if ( $checks ) : ?>
						<ul class="flex w-full flex-col gap-2.5">
							<?php foreach ( $checks as $line ) : ?>
								<li class="flex items-center gap-3 text-base font-bold leading-[1.4] tracking-[-0.16px] text-primary-950"><img src="<?php echo esc_url( $asset . 'check-22.svg' ); ?>" width="22" height="22" alt="" class="flex-none"><?php echo esc_html( $line ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
					<?php if ( $steps ) : ?>
						<ol class="flex w-full flex-wrap items-center gap-2">
							<?php foreach ( $steps as $n => $line ) : ?>
								<?php if ( $n ) : ?>
									<li aria-hidden="true" class="flex"><img src="<?php echo esc_url( $asset . 'step-arrow.svg' ); ?>" width="16" height="16" alt=""></li>
								<?php endif; ?>
								<li class="flex items-center gap-2 rounded-full border border-[#E9EAEA] bg-white px-3.5 py-2 text-sm font-bold leading-[1.4] text-primary-950"><span class="flex h-[22px] w-[22px] flex-none items-center justify-center rounded-full bg-primary-500 text-xs text-white"><?php echo (int) $n + 1; ?></span><?php echo esc_html( $line ); ?></li>
							<?php endforeach; ?>
						</ol>
					<?php endif; ?>
					<?php if ( $options ) : ?>
						<div class="grid w-full gap-3 min-[560px]:grid-cols-2">
							<?php foreach ( $options as $n => $opt ) : ?>
								<div class="flex items-center gap-3 rounded-2xl border border-[#E9EAEA] bg-white px-[18px] py-4">
									<span class="flex h-10 w-10 flex-none items-center justify-center rounded-xl bg-[rgba(0,161,213,0.12)]"><img src="<?php echo esc_url( $asset . $icons[ $n % 2 ] ); ?>" width="22" height="22" alt=""></span>
									<span class="flex min-w-0 flex-col gap-0.5 leading-[1.4]"><span class="text-base font-bold tracking-[-0.16px] text-primary-950"><?php echo esc_html( $opt[0] ); ?></span><span class="text-sm font-light text-[#525252]"><?php echo esc_html( $opt[1] ); ?></span></span>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
					<?php if ( $meta ) : ?>
						<ul class="flex flex-wrap items-center gap-5">
							<?php foreach ( $meta as $line ) : ?>
								<li class="flex items-center gap-2 text-sm font-bold leading-[1.4] text-primary-950"><img src="<?php echo esc_url( $asset . 'check-18.svg' ); ?>" width="18" height="18" alt="" class="flex-none"><?php echo esc_html( $line ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
					<div class="flex w-full flex-col items-start gap-5 <?php echo $on_photo || empty( $card['price'] ) ? 'pt-2' : 'border-t border-[#E9EAEA] pt-6'; ?>">
						<?php if ( ! $on_photo && ! empty( $card['price'] ) ) : ?>
							<p class="flex items-center gap-3">
								<span class="text-[40px] font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 xl:text-[48px]"><?php echo esc_html( $card['price'] ); ?></span>
								<?php if ( ! empty( $card['price_note'] ) ) : ?>
									<span class="rounded-full bg-[rgba(0,161,213,0.1)] px-3 py-1.5 text-sm font-bold leading-[1.4] text-primary-500"><?php echo esc_html( $card['price_note'] ); ?></span>
								<?php endif; ?>
							</p>
						<?php endif; ?>
						<div class="flex flex-wrap items-center gap-3">
							<?php threeddx_promo_button( $card['button'] ?? null ); ?>
							<?php threeddx_promo_button( $card['link'] ?? null, 'outline' ); ?>
						</div>
					</div>
				</div>
				<?php if ( ! empty( $image['url'] ) ) : ?>
					<?php if ( $left ) : ?>
						<div class="relative aspect-[540/520] w-full overflow-hidden rounded-[28px] min-[1024px]:w-[42%] min-[1024px]:flex-none xl:w-[540px]"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
							<?php // Figma pads the contained photo with its own top and bottom rows stretched ("Background extension"). ?>
							<span class="absolute inset-x-0 top-0 h-1/2 bg-no-repeat [background-position:top] [background-size:100%_6667%]" style="background-image:url('<?php echo esc_url( $image['url'] ); ?>')" aria-hidden="true"></span>
							<span class="absolute inset-x-0 bottom-0 h-1/2 bg-no-repeat [background-position:bottom] [background-size:100%_6667%]" style="background-image:url('<?php echo esc_url( $image['url'] ); ?>')" aria-hidden="true"></span>
							<img src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( threeddx_image_alt( $image, $card['title'] ) ); ?>" class="relative h-full w-full object-contain" loading="lazy">
							<?php if ( $on_photo && ! empty( $card['price'] ) ) : ?>
								<p class="absolute bottom-6 left-6 flex flex-col gap-0.5 rounded-[20px] bg-white px-5 py-4 shadow-[0_16px_32px_rgba(5,41,61,0.16)]">
									<span class="text-[40px] font-bold !leading-[1.1] text-primary-950"><?php echo esc_html( $card['price'] ); ?></span>
									<?php if ( ! empty( $card['price_note'] ) ) : ?>
										<span class="text-sm font-light leading-[1.4] text-[#525252]"><?php echo esc_html( $card['price_note'] ); ?></span>
									<?php endif; ?>
								</p>
							<?php endif; ?>
						</div>
					<?php else : ?>
						<div class="relative w-full min-[1024px]:w-[39%] min-[1024px]:flex-none xl:w-[560px] xl:pl-[60px]"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
							<div class="relative">
								<img src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( threeddx_image_alt( $image, $card['title'] ) ); ?>" class="aspect-[500/540] w-full rounded-[28px] object-cover shadow-[3px_2px_15px_rgba(0,0,0,0.06)]" loading="lazy">
								<?php if ( $badge ) : ?>
									<p class="absolute top-6 flex items-center gap-2.5 whitespace-nowrap rounded-full bg-white px-4 py-3 text-base font-bold leading-[1.4] tracking-[-0.16px] text-primary-950 shadow-[0_12px_28px_rgba(5,41,61,0.14)] <?php echo 'tl' === get_sub_field( 'split_badge_pos' ) ? 'left-6' : 'right-6'; ?>"><img src="<?php echo esc_url( $asset . ( 'shield' === get_sub_field( 'split_badge_icon' ) ? 'shield.svg' : 'target.svg' ) ); ?>" width="22" height="22" alt=""><?php echo esc_html( $badge ); ?></p>
								<?php endif; ?>
							</div>
						</div>
					<?php endif; ?>
				<?php endif; ?>
			</div>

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
