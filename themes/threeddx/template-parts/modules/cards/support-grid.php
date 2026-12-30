<?php
/**
 * Cards: Support Grid layout (cards_support-grid).
 *
 * "More Than Scanning Equipment. Continuous Support for Your Workflow."
 * (Scanning Solutions, Figma 9123:50228): a heading beside an intro, then a
 * two-column grid of icon cards, each with a title, text and an optional link
 * that sits at the foot of the card.
 *
 * At 1440: #F9FAFB band, 80px sides; two 618px header columns 44px apart
 * (48/1.2 -3% heading, 20/1.4 light #525252 intro in a 188px box), 32px to the
 * grid. Cards: 628px, 24px apart, at least 225px tall, white, 1px #E9EAEA, 24px
 * corners, 32px padding; a 56px chip (#00A1D5 at 14%, 16px corners, 28px icon)
 * 24px from the copy (24/1.2 title, 12px to 16/1.4 -1% light #525252 text); the
 * cyan link and arrow sit on a growing spacer, so links in a row line up.
 *
 * "Stacked" cards (Guided Surgery Kits "Designed Around the Demands of Guided
 * Surgery", Figma 9123:50373): a #F0F9FF band, a medium #4D4D4D intro, 48px to
 * the grid; a 808px 2x2 grid of 392px cards (28px padding, 20px corners, 1px
 * #E5E7EB, a 0 4px 16px 3% shadow) with a 46px chip (12px corners, 26px icon)
 * over the title and text, 16px apart; a 440px photo (24px corners) fills the
 * height 32px to the right.
 *
 * "Options" (AOX Kit "From Digital Capture to Restoration", Figma 9123:50628):
 * the tint band and medium intro of "Stacked", then a 688x480 photo (24px
 * corners) 32px left of a 560px column of cards, 24px apart, sharing its
 * height: white, 1px #E5E7EB, 20px corners, 32px padding, a 0 4px 16px 3%
 * shadow; the 46px chip sits 20px left of the 24/1.2 title and 8px-lower text,
 * the whole row centred in the card.
 *
 * "Photo" (3D Printing "More Than Printing Equipment. A Partner in Your
 * Workflow.", Figma 9746:14612): the light intro of the default style, then
 * four 302px cards, 24px apart, all as tall as the tallest: a 300x220 photo
 * over 32px-padded copy (24/1.2 title, 12px to the light text, an optional
 * cyan link on a growing spacer), 1px #E9EAEA, 24px corners.
 *
 * @package threeddx
 */

$heading = get_sub_field( 'heading' );
$intro   = get_sub_field( 'intro' );
$cards   = get_sub_field( 'cards' );
$image   = get_sub_field( 'image' );
$options = 'options' === get_sub_field( 'card_style' );
$photo   = 'photo' === get_sub_field( 'card_style' );
$stacked = $options || 'stacked' === get_sub_field( 'card_style' );
$band    = threeddx_band();
$card_h  = (int) get_sub_field( 'card_height' );

$paras     = array_values( array_filter( array_map( 'trim', preg_split( '/\R\s*\R/', trim( (string) $intro ) ) ) ) );
$cards     = is_array( $cards ) ? $cards : array();
$has_image = $stacked && ! empty( $image['url'] );
// "Stacked": Figma's photo is a 440x603 portrait (9123:50399) that fills the
// cards' height from 1024 up; stacked under the cards it keeps that shape,
// 440px wide and centred, so a portrait file is never cut or blown up.
$img_box   = $options ? 'min-h-[320px] bg-neutral-100' : 'mx-auto aspect-[440/603] w-full max-w-[440px] bg-white min-[1024px]:aspect-auto min-[1024px]:max-w-none';
$img_html  = $has_image ? '<div class="' . $img_box . ' overflow-hidden rounded-3xl"' . threeddx_motion( array( 'scale' => 0.96, 'duration' => 850 ) ) . '><img src="' . esc_url( $image['url'] ) . '" alt="' . esc_attr( threeddx_image_alt( $image, '' ) ) . '" class="h-full w-full object-cover" loading="lazy"></div>' : '';
$arrow     = '<svg class="h-6 w-6 flex-none" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 12H20M14 18L20 12L14 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
?>

<section class="<?php echo esc_attr( $band['class'] ); ?> <?php echo $stacked ? 'bg-[#F0F9FF]' : 'bg-neutral-50'; ?> font-sans [font-optical-sizing:none]"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mx-auto flex max-w-7xl flex-col <?php echo $stacked ? 'gap-8 md:gap-12' : 'gap-8'; ?> px-4 sm:px-6 md:px-10 xl:px-20">

		<?php if ( $heading || $paras ) : ?>
			<div class="grid gap-4 lg:gap-11 <?php echo $photo ? 'min-[1024px]:grid-cols-2' : 'lg:grid-cols-2'; ?>"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php if ( $heading ) : ?>
					<?php // Stacked (Guided Surgery Kits, Figma 9580:18016): Figma's 618px box wraps the heading onto three lines ("Designed Around the / Demands of Guided / Surgery"); Chrome sets the text a touch narrower and fits it on two, so cap it at 600px. ?>
					<h2 class="text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[40px] xl:text-[48px]<?php echo $stacked && ! $options ? ' xl:max-w-[600px]' : ''; ?>"><?php echo wp_kses_post( $heading ); ?></h2>
				<?php endif; ?>
				<?php if ( $paras ) : ?>
					<?php // 1px over the column: Chrome sets Figma's 618px lines a fraction wider, so they would wrap one word early. ?>
					<div class="flex flex-col gap-7 text-lg leading-[1.4] md:text-xl xl:-mr-px <?php echo $stacked ? 'font-medium text-[#4D4D4D]' . ( $options ? ' xl:min-h-[186px]' : '' ) : 'font-light text-[#525252] ' . ( $photo ? 'xl:min-h-[246px]' : 'xl:min-h-[188px]' ); ?>">
						<?php foreach ( $paras as $p ) : ?>
							<p><?php echo esc_html( $p ); ?></p>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $cards && $photo ) : ?>
			<div class="grid gap-6 md:grid-cols-2 min-[1024px]:grid-cols-4"<?php echo threeddx_reveal_group( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php foreach ( $cards as $card ) : ?>
					<?php // Figma fixes the cards at 444px; the longer copy runs to the bottom edge. ?>
					<article class="group flex flex-col overflow-hidden rounded-3xl border border-[#E9EAEA] bg-white xl:h-[var(--card-h,444px)]"<?php echo $card_h ? ' style="--card-h:' . (int) $card_h . 'px"' : ''; ?>>
						<?php if ( ! empty( $card['photo']['url'] ) ) : ?>
							<div class="aspect-[300/220] flex-none overflow-hidden bg-neutral-100">
								<img src="<?php echo esc_url( $card['photo']['url'] ); ?>" alt="<?php echo esc_attr( threeddx_image_alt( $card['photo'], $card['title'] ?? '' ) ); ?>" class="h-full w-full object-cover transition-transform duration-500 ease-out group-hover:scale-105" loading="lazy">
							</div>
						<?php endif; ?>
						<div class="flex flex-1 flex-col gap-3 p-6 md:p-8">
							<?php if ( ! empty( $card['title'] ) ) : ?>
								<h3 class="text-xl font-bold !leading-[1.2] text-primary-950 md:text-2xl"><?php echo esc_html( $card['title'] ); ?></h3>
							<?php endif; ?>
							<?php if ( ! empty( $card['text'] ) ) : ?>
								<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-[#525252]"><?php echo esc_html( $card['text'] ); ?></p>
							<?php endif; ?>
							<?php if ( ! empty( $card['link']['url'] ) ) : ?>
								<span class="min-h-px flex-1" aria-hidden="true"></span>
								<a
									href="<?php echo esc_url( $card['link']['url'] ); ?>"
									target="<?php echo esc_attr( ! empty( $card['link']['target'] ) ? $card['link']['target'] : '_self' ); ?>"
									<?php echo '_blank' === ( $card['link']['target'] ?? '' ) ? 'rel="noopener noreferrer"' : ''; ?>
									class="inline-flex items-center gap-2 text-base font-bold leading-[1.4] tracking-[-0.16px] text-primary-500 transition-colors hover:text-primary-600 <?php echo $card_h ? 'w-full justify-between [&>span]:max-w-[204px]' : 'self-start'; ?>"
								>
									<?php echo $card_h ? '<span>' . esc_html( $card['link']['title'] ) . '</span>' : esc_html( $card['link']['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</a>
							<?php endif; ?>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		<?php elseif ( $cards && $options ) : ?>
			<div class="grid gap-8 lg:grid-cols-[688fr_560fr]">
				<?php echo $img_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<div class="flex flex-col gap-6"<?php echo threeddx_reveal_group( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<?php foreach ( $cards as $card ) : ?>
						<article class="flex flex-1 items-center rounded-[20px] border border-[#E5E7EB] bg-white p-6 shadow-[0_4px_16px_rgba(0,0,0,0.03)] md:p-8">
							<div class="flex gap-5">
								<?php if ( ! empty( $card['icon']['url'] ) ) : ?>
									<span class="flex h-[46px] w-[46px] flex-none items-center justify-center rounded-xl bg-primary-500/[0.14]">
										<img src="<?php echo esc_url( $card['icon']['url'] ); ?>" alt="" class="h-[26px] w-[26px]" loading="lazy">
									</span>
								<?php endif; ?>
								<div class="flex flex-col gap-2">
									<?php if ( ! empty( $card['title'] ) ) : ?>
										<h3 class="text-xl font-bold !leading-[1.2] text-primary-950 md:text-2xl"><?php echo esc_html( $card['title'] ); ?></h3>
									<?php endif; ?>
									<?php if ( ! empty( $card['text'] ) ) : ?>
										<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-[#525252]"><?php echo esc_html( $card['text'] ); ?></p>
									<?php endif; ?>
								</div>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		<?php elseif ( $cards ) : ?>
			<div class="<?php echo $has_image ? 'grid gap-8 min-[1024px]:grid-cols-[808fr_440fr]' : ''; ?>">
				<div class="grid gap-6 md:grid-cols-2"<?php echo threeddx_reveal_group( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<?php foreach ( $cards as $card ) : ?>
						<?php if ( $stacked ) : ?>
							<article class="flex flex-col gap-4 rounded-[20px] border border-[#E5E7EB] bg-white p-7 shadow-[0_4px_16px_rgba(0,0,0,0.03)]">
								<?php if ( ! empty( $card['icon']['url'] ) ) : ?>
									<span class="flex h-[46px] w-[46px] items-center justify-center rounded-xl bg-primary-500/[0.14]">
										<img src="<?php echo esc_url( $card['icon']['url'] ); ?>" alt="" class="h-[26px] w-[26px]" loading="lazy">
									</span>
								<?php endif; ?>
								<?php if ( ! empty( $card['title'] ) ) : ?>
									<h3 class="text-xl font-bold !leading-[1.2] text-primary-950 md:text-2xl"><?php echo esc_html( $card['title'] ); ?></h3>
								<?php endif; ?>
								<?php if ( ! empty( $card['text'] ) ) : ?>
									<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-[#525252]"><?php echo esc_html( $card['text'] ); ?></p>
								<?php endif; ?>
							</article>
							<?php continue; ?>
						<?php endif; ?>
						<?php // Figma cards are 225px tall whatever their copy, so the link sits on the same line across a row. ?>
						<article class="flex gap-6 rounded-3xl border border-[#E9EAEA] bg-white p-6 md:min-h-[225px] md:p-8">
							<?php if ( ! empty( $card['icon']['url'] ) ) : ?>
								<span class="flex h-14 w-14 flex-none items-center justify-center rounded-2xl bg-primary-500/[0.14]">
									<img src="<?php echo esc_url( $card['icon']['url'] ); ?>" alt="" class="h-7 w-7" loading="lazy">
								</span>
							<?php endif; ?>
							<div class="flex flex-1 flex-col gap-3">
								<?php if ( ! empty( $card['title'] ) ) : ?>
									<h3 class="text-xl font-bold !leading-[1.2] text-primary-950 md:text-2xl"><?php echo esc_html( $card['title'] ); ?></h3>
								<?php endif; ?>
								<?php if ( ! empty( $card['text'] ) ) : ?>
									<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-[#525252]"><?php echo esc_html( $card['text'] ); ?></p>
								<?php endif; ?>
								<?php if ( ! empty( $card['link']['url'] ) ) : ?>
									<span class="min-h-1 flex-1" aria-hidden="true"></span>
									<a
										href="<?php echo esc_url( $card['link']['url'] ); ?>"
										target="<?php echo esc_attr( ! empty( $card['link']['target'] ) ? $card['link']['target'] : '_self' ); ?>"
										<?php echo '_blank' === ( $card['link']['target'] ?? '' ) ? 'rel="noopener noreferrer"' : ''; ?>
										class="inline-flex items-center gap-2 self-start text-base font-bold leading-[1.4] tracking-[-0.16px] text-primary-500 transition-colors hover:text-primary-600"
									>
										<?php echo esc_html( $card['link']['title'] ); ?>
										<?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</a>
								<?php endif; ?>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
				<?php echo $img_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		<?php endif; ?>

	</div>
</section>
