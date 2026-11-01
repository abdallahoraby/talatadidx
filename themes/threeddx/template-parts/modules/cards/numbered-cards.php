<?php
/**
 * Cards: Numbered Cards layout (cards_numbered-cards).
 *
 * "From Individual Products to Complete Digital Cases" (Digital Design
 * Services, Figma 9123:47657): a small badge and heading over three equal
 * cards, each a number chip, a title and text, with an optional labelled
 * checklist or a link at the card's foot.
 *
 * At 1440: 60px above, 24px under the badge and 32px under the heading; three
 * cards 24px apart, 24px padded with 16px corners. Stacked below 768.
 *
 * @package threeddx
 */

$badge   = get_sub_field( 'badge' );
$heading = get_sub_field( 'heading' );
$cards   = get_sub_field( 'cards' );
$band    = threeddx_band();

$check = '<svg class="h-[10px] w-[10px]" viewBox="0 0 10 10" fill="none" aria-hidden="true"><path d="M8.33 2.5 3.75 7.08 1.67 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
?>

<section class="<?php echo esc_attr( $band['class'] ); ?> mx-auto max-w-7xl px-4 font-sans [font-optical-sizing:none] sm:px-6 md:px-10 xl:px-20"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

	<?php if ( $badge || $heading ) : ?>
		<div class="mb-8 flex flex-col items-start gap-6"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php if ( $badge ) : ?>
				<span class="inline-flex items-center rounded-[40px] border border-primary-500/30 bg-primary-50 px-[15px] py-[7px] text-[13px] font-semibold leading-4 text-[#0A76A4]">
					<?php echo esc_html( $badge ); ?>
				</span>
			<?php endif; ?>
			<?php if ( $heading ) : ?>
				<h2 class="text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[40px] xl:text-[48px]">
					<?php echo wp_kses_post( $heading ); ?>
				</h2>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<?php if ( ! empty( $cards ) && is_array( $cards ) ) : ?>
		<div class="grid gap-6 md:grid-cols-3"<?php echo threeddx_reveal_group( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php foreach ( $cards as $index => $card ) : ?>
				<?php
				$points = array_filter( (array) ( $card['points'] ?? array() ), fn( $p ) => ! empty( $p['text'] ) );
				$link   = $card['link'] ?? null;
				?>
				<article class="flex flex-col rounded-2xl border border-neutral-200 bg-white p-[23px] xl:min-h-[443px] xl:pb-[19px]">
					<span class="flex h-12 w-12 items-center justify-center rounded-full bg-primary-50 text-2xl font-bold leading-none text-[#0F2A3D]"><?php echo esc_html( $index + 1 ); ?></span>
					<?php if ( ! empty( $card['title'] ) ) : ?>
						<h3 class="mt-6 text-xl font-bold !leading-[1.2] text-black md:text-[22px]"><?php echo esc_html( $card['title'] ); ?></h3>
					<?php endif; ?>
					<?php if ( ! empty( $card['text'] ) ) : ?>
						<p class="<?php echo $points ? 'mt-3' : 'mt-6'; ?> text-base font-light leading-[22px] tracking-[-0.16px] text-[#282828]"><?php echo esc_html( $card['text'] ); ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $card['label'] ) ) : ?>
						<p class="mt-[22px] text-base font-semibold leading-[1.4] tracking-[-0.16px] text-[#282828]"><?php echo esc_html( $card['label'] ); ?></p>
					<?php endif; ?>
					<?php if ( $points ) : ?>
						<ul class="mt-4 flex flex-col gap-2">
							<?php foreach ( $points as $point ) : ?>
								<li class="flex gap-2">
									<span class="mt-[1px] flex h-5 w-5 flex-none items-center justify-center rounded-[10px] bg-[#DCFCE7] text-[#16A34A]"><?php echo $check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
									<span class="text-base font-light leading-[22px] tracking-[-0.16px] text-[#525252]"><?php echo esc_html( $point['text'] ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
					<?php if ( ! empty( $link['url'] ) ) : ?>
						<a
							href="<?php echo esc_url( $link['url'] ); ?>"
							target="<?php echo esc_attr( ! empty( $link['target'] ) ? $link['target'] : '_self' ); ?>"
							<?php echo '_blank' === ( $link['target'] ?? '' ) ? 'rel="noopener noreferrer"' : ''; ?>
							class="mt-auto pt-6 text-base font-bold leading-[1.4] tracking-[-0.16px] text-primary-600 transition-colors hover:text-primary-700"
						>
							<?php echo esc_html( $link['title'] ); ?> →
						</a>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

</section>
