<?php
/**
 * Cards: Feature Band layout (cards_feature-band).
 *
 * "Bring Facial Scanning Into Digital Dentistry." (Scanning Solutions,
 * Figma 9123:50185): a full-width #032B3C band with a photo fading in on the
 * right, a glass badge, heading, body paragraphs and a button on the left, and
 * a row of capability columns under a small label.
 *
 * At 1440: 96px band, 80px sides, 40px between the copy block and the
 * capabilities. The photo is 1000x780 at x 620, 60px above the band's top,
 * shown through a radial fade (its baked PNG). Copy: 873px wide, 16px gaps;
 * badge 1px #00A1D5 at 30%, 16/1.4 #BCE7FE; heading 48/1.2 -3% white (743px);
 * body 16/1.4 -1% light white; button orange 46px. Capabilities: 20/1.4 bold
 * label, 24px to three columns (411 / 459 / 411) split by 1px white rules,
 * 48px inside each rule; a 32/1.1 bold title, 20px to a 1px white top rule
 * with 20px above a 16/1.4 light note.
 *
 * "Choice" design (Guided Surgery Kits, Figma 9123:50331): no badge or button
 * above; the copy block has 44px above and below it and sits 20px over two
 * columns (616 / 664, 48px inside the gap, no rule) that each carry a 32/1.1
 * title (cyan when marked), a 16/1.4 bold tagline, a 1px spacer, the note on a
 * #188DBA rule and an orange button, all 20px apart.
 *
 * @package threeddx
 */

$badge        = get_sub_field( 'badge' );
$heading      = get_sub_field( 'heading' );
$text         = get_sub_field( 'text' );
$button       = get_sub_field( 'button' );
$image        = get_sub_field( 'image' );
$caps_label   = get_sub_field( 'capabilities_label' );
$capabilities = get_sub_field( 'capabilities' );
$band         = threeddx_band();
$choice       = 'choice' === get_sub_field( 'design' );

$paras        = array_values( array_filter( array_map( 'trim', preg_split( '/\R\s*\R/', trim( (string) $text ) ) ) ) );
$capabilities = is_array( $capabilities ) ? array_values( $capabilities ) : array();
?>

<section class="<?php echo esc_attr( $band['class'] ); ?> relative isolate overflow-hidden bg-primary-950 font-sans text-white [font-optical-sizing:none]"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php // Figma 2026-12: the picture is the band's visible crop, exported as is (Scanning 764x713 at x 651, y 10, lightened; Kits 689x389 at x 736, y 6). ?>
	<?php if ( ! empty( $image['url'] ) ) : ?>
		<img src="<?php echo esc_url( $image['url'] ); ?>" alt="" class="pointer-events-none absolute -z-10 max-w-none opacity-40 md:opacity-100 right-[-30%] top-0 w-[120%] md:right-auto <?php echo $choice ? 'md:hidden' : 'md:left-[45.21%] md:top-[10px] md:w-[53.06%] md:aspect-[764/713] mix-blend-lighten'; ?> object-cover" loading="lazy" aria-hidden="true">
	<?php endif; ?>

	<?php // Figma 2026-12: copy 600px wide; the kit columns start 113px under the subtitle (Kits 9123:50280). ?>
	<div class="mx-auto flex max-w-7xl flex-col <?php echo $choice ? 'gap-5 md:gap-[68px]' : 'gap-10'; ?> px-4 sm:px-6 md:px-10 xl:px-20">
		<?php if ( $choice ) : ?>
		<?php
		// Kits picture (Figma 9123:50332): 688x387 at x 736, 6px under the band's
		// top, ending 12px over the kit titles. It hangs off the copy block, not
		// the band: from 6px under the band's top (its padding is capped under
		// 1440) to 12px over the titles (the 68px gap less 56). Its width stops at
		// 688px, so on wide screens it never grows down into the titles; where the
		// space is shorter than the picture it trims top and bottom instead.
		?>
		<div class="relative">
			<?php if ( ! empty( $image['url'] ) ) : ?>
				<div class="pointer-events-none absolute -z-10 hidden md:block left-[calc(50%+16px)] w-[min(47.85vw,688px)] -bottom-14 top-[calc(6px-min(var(--band-pt,0px),64px))] min-[1440px]:top-[calc(6px-var(--band-pt,0px))]" aria-hidden="true">
					<img src="<?php echo esc_url( $image['url'] ); ?>" alt="" class="absolute bottom-0 left-0 aspect-[689/389] max-h-full w-full object-cover" loading="lazy">
				</div>
			<?php endif; ?>
		<?php endif; ?>
		<div class="flex max-w-[600px] flex-col items-start gap-4<?php echo $choice ? ' md:py-11' : ''; ?>"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php if ( $badge ) : ?>
				<span class="inline-flex items-center rounded-[40px] border border-primary-500/30 px-3 py-[7px] text-base font-medium leading-[1.4] tracking-[-0.16px] text-[#BCE7FE] backdrop-blur-[2px]"><?php echo esc_html( $badge ); ?></span>
			<?php endif; ?>
			<?php if ( $heading ) : ?>
				<h2 class="max-w-[600px] text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-white md:text-[40px] xl:text-[48px]"><?php echo wp_kses_post( $heading ); ?></h2>
			<?php endif; ?>
			<?php if ( $paras ) : ?>
				<div class="flex flex-col gap-[22px] text-base font-light leading-[1.4] tracking-[-0.16px] text-white">
					<?php foreach ( $paras as $p ) : ?>
						<p><?php echo esc_html( $p ); ?></p>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<?php if ( ! empty( $button['url'] ) ) : ?>
				<a
					href="<?php echo esc_url( $button['url'] ); ?>"
					target="<?php echo esc_attr( ! empty( $button['target'] ) ? $button['target'] : '_self' ); ?>"
					<?php echo '_blank' === ( $button['target'] ?? '' ) ? 'rel="noopener noreferrer"' : ''; ?>
					class="inline-flex h-[46px] items-center rounded-full bg-secondary-500 px-5 text-base font-medium leading-[1.4] tracking-[-0.16px] text-white transition-colors duration-300 hover:bg-secondary-600 hover:shadow-lg"
				><?php echo esc_html( $button['title'] ); ?></a>
			<?php endif; ?>
		</div>
		<?php if ( $choice ) : ?>
		</div>
		<?php endif; ?>

		<?php if ( $capabilities ) : ?>
			<div class="flex flex-col gap-6">
				<?php if ( $caps_label ) : ?>
					<p class="text-xl font-bold leading-[1.4]"><?php echo esc_html( $caps_label ); ?></p>
				<?php endif; ?>
				<div class="grid gap-8 min-[1024px]:gap-0 <?php echo $choice ? 'md:grid-cols-[616fr_664fr] md:gap-0' : 'min-[1024px]:grid-cols-[411fr_459fr_411fr]'; ?>"<?php echo threeddx_reveal_group( 'item', '', $choice ? false : null ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the two-choice kits have no hover ring (Aia, 2026-11-17). ?>>
					<?php foreach ( $capabilities as $i => $cap ) : ?>
						<?php
						// Figma columns: 411 / 459 / 411 — rules between them, 48px inside each rule.
						// Below 1024 the three-column version stacks (no rules); the two-column choice keeps its columns from 768.
						$pad = 0 === $i ? ( $choice ? 'md:pr-12' : 'min-[1024px]:pr-12' ) : ( $choice ? 'md:px-12' : ( count( $capabilities ) - 1 === $i ? 'min-[1024px]:pl-12' : 'min-[1024px]:px-12' ) );
							// Figma colours the first title #F0F9FF, the others white, and marked ("accent") ones cyan.
							$title_color = ! empty( $cap['accent'] ) ? 'text-primary-500' : ( 0 === $i ? 'text-[#F0F9FF]' : 'text-white' );
						?>
						<div class="flex flex-col items-start gap-5 <?php echo esc_attr( $pad ); ?>">
							<h3 class="text-2xl font-bold leading-[1.1] md:text-[32px] <?php echo esc_attr( $title_color ); ?>"><?php echo nl2br( esc_html( trim( $cap['title'] ?? '' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h3>
							<?php if ( ! empty( $cap['tagline'] ) ) : ?>
								<p class="text-base font-bold leading-[1.4] tracking-[-0.16px]"><?php echo esc_html( $cap['tagline'] ); ?></p>
								<span class="h-px" aria-hidden="true"></span>
							<?php endif; ?>
							<?php if ( ! empty( $cap['text'] ) ) : ?>
								<p class="self-stretch border-t pt-5 text-base font-light leading-[1.4] tracking-[-0.16px] <?php echo $choice ? 'border-[#188DBA]' : 'border-white'; ?>"><?php echo esc_html( $cap['text'] ); ?></p>
							<?php endif; ?>
							<?php if ( ! empty( $cap['button']['url'] ) ) : ?>
								<a
									href="<?php echo esc_url( $cap['button']['url'] ); ?>"
									target="<?php echo esc_attr( ! empty( $cap['button']['target'] ) ? $cap['button']['target'] : '_self' ); ?>"
									<?php echo '_blank' === ( $cap['button']['target'] ?? '' ) ? 'rel="noopener noreferrer"' : ''; ?>
									class="inline-flex h-[46px] items-center rounded-full bg-secondary-500 px-5 text-base font-medium leading-[1.4] tracking-[-0.16px] text-white transition-colors duration-300 hover:bg-secondary-600 hover:shadow-lg"
								><?php echo esc_html( $cap['button']['title'] ); ?></a>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>
