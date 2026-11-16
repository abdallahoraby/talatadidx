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
 * (48/1.2 -3% heading, 20/1.4 light #525252 intro), 32px to the grid. Cards:
 * 628px, 24px apart, white, 1px #E9EAEA, 24px corners, 32px padding; a 56px
 * chip (#00A1D5 at 14%, 16px corners, 28px icon) 24px from the copy (24/1.2
 * title, 12px to 16/1.4 -1% light #525252 text); the cyan link and arrow sit
 * on a growing spacer, so links in a row line up.
 *
 * @package threeddx
 */

$heading = get_sub_field( 'heading' );
$intro   = get_sub_field( 'intro' );
$cards   = get_sub_field( 'cards' );
$band    = threeddx_band();

$paras = array_values( array_filter( array_map( 'trim', preg_split( '/\R\s*\R/', trim( (string) $intro ) ) ) ) );
$cards = is_array( $cards ) ? $cards : array();
$arrow = '<svg class="h-6 w-6 flex-none" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 12H20M14 18L20 12L14 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
?>

<section class="<?php echo esc_attr( $band['class'] ); ?> bg-neutral-50 font-sans [font-optical-sizing:none]"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 sm:px-6 md:px-10 xl:px-20">

		<?php if ( $heading || $paras ) : ?>
			<div class="grid gap-4 lg:grid-cols-2 lg:gap-11"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php if ( $heading ) : ?>
					<h2 class="text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[40px] xl:text-[48px]"><?php echo wp_kses_post( $heading ); ?></h2>
				<?php endif; ?>
				<?php if ( $paras ) : ?>
					<div class="flex flex-col gap-7 text-lg font-light leading-[1.4] text-[#525252] md:text-xl xl:-mr-px xl:min-h-[188px]">
						<?php foreach ( $paras as $p ) : ?>
							<p><?php echo esc_html( $p ); ?></p>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $cards ) : ?>
			<div class="grid gap-6 md:grid-cols-2"<?php echo threeddx_reveal_group( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php foreach ( $cards as $card ) : ?>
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
		<?php endif; ?>

	</div>
</section>
