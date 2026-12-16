<?php
/**
 * Cards: Case Tiers layout (cards_case-tiers).
 *
 * "Designed to Match Case Complexity" (Guided Surgery, Figma 8202:35351): a
 * full-width dark band (#032B3C) with a faded photo in its top-right corner,
 * a badge / heading / lead block over it, then three tier columns (Simple,
 * Moderate, Complex), each a cyan title, a bold label, a checklist and a note
 * under a white rule.
 *
 * At 1440: 96px band padding (Band Padding fields); the intro block is 600px
 * wide, centred in a 400px-tall area; the columns are 363px with 96px between
 * them, 20px between their parts. The photo is the Figma render of its masked
 * layer, 820x720 flush with the band's top-right corner. Below 768 the photo
 * is dropped and the columns stack.
 *
 * @package threeddx
 */

// "Plan columns" (iSmile, Figma 9123:46882); see case-tiers-plans.php.
if ( 'plans' === get_sub_field( 'layout_style' ) ) {
	include __DIR__ . '/case-tiers-plans.php';
	return;
}

$image       = get_sub_field( 'background_image' );
$badge       = get_sub_field( 'badge' );
$heading     = get_sub_field( 'heading' );
$description = get_sub_field( 'description' );
$tiers       = get_sub_field( 'tiers' );
$band        = threeddx_band();

$check = '<svg class="h-3 w-3" viewBox="0 0 12 12" fill="none" aria-hidden="true"><path d="M10 3 4.5 8.5 2 6" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>';
?>

<section class="<?php echo esc_attr( $band['class'] ); ?> relative overflow-hidden bg-primary-950 font-sans [font-optical-sizing:none]"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

	<?php // Figma 2026-12 (9123:46105): a 1032px square at x 571, 249px above the band, 90% opacity, with a #116F94 colour wash, a light cyan screen and a radial fade mask; the band crops it. ?>
	<?php if ( ! empty( $image['url'] ) ) : ?>
		<div class="pointer-events-none absolute left-[39.65%] top-[-17.29vw] isolate hidden aspect-square w-[71.67vw] opacity-90 [mask-image:radial-gradient(50%_50%_at_50%_50%,#000_0%,rgba(0,0,0,0.95)_55%,transparent_100%)] lg:block" aria-hidden="true">
			<img src="<?php echo esc_url( $image['url'] ); ?>" alt="" class="absolute inset-0 h-full w-full object-cover" loading="lazy">
			<span class="absolute inset-0 bg-[#116f948c] mix-blend-color"></span>
			<span class="absolute inset-0 bg-[#00a1d51f] mix-blend-screen"></span>
		</div>
	<?php endif; ?>

	<div class="relative mx-auto max-w-7xl px-4 sm:px-6 md:px-10 xl:px-20">

		<?php if ( $badge || $heading || $description ) : ?>
			<div class="flex flex-col gap-4 lg:min-h-[320px] lg:max-w-[50%] lg:justify-center xl:min-h-[400px] xl:max-w-[600px]"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php if ( $badge ) : ?>
					<span class="inline-flex self-start rounded-[40px] border border-white px-[11px] py-[7px] md:whitespace-nowrap text-base font-medium leading-[1.4] tracking-[-0.16px] text-primary-200">
						<?php echo esc_html( $badge ); ?>
					</span>
				<?php endif; ?>
				<?php if ( $heading ) : ?>
					<h2 class="text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-white md:text-[40px] xl:text-[48px]">
						<?php echo wp_kses_post( $heading ); ?>
					</h2>
				<?php endif; ?>
				<?php if ( $description ) : ?>
					<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-white">
						<?php echo esc_html( $description ); ?>
					</p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $tiers ) && is_array( $tiers ) ) : ?>
			<div class="mt-12 grid gap-12 md:mt-5 md:grid-cols-3 md:gap-10 xl:gap-24"<?php echo threeddx_reveal_group( 'card', '', false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php foreach ( $tiers as $tier ) : ?>
					<?php $points = array_filter( (array) ( $tier['points'] ?? array() ), fn( $p ) => ! empty( $p['text'] ) ); ?>
					<?php // Each tier carries an anchor from its title (e.g. #simple-cases) so the mega menu can open it. ?>
					<div class="flex flex-col gap-5"<?php echo ! empty( $tier['title'] ) ? ' id="' . esc_attr( sanitize_title( $tier['title'] ) ) . '" style="scroll-margin-top:140px"' : ''; ?>>
						<?php if ( ! empty( $tier['title'] ) ) : ?>
							<h3 class="text-[28px] font-bold leading-[1.1] text-primary-400 xl:text-[32px]"><?php echo esc_html( $tier['title'] ); ?></h3>
						<?php endif; ?>
						<?php if ( ! empty( $tier['label'] ) ) : ?>
							<p class="text-base font-bold leading-[1.4] tracking-[-0.16px] text-white"><?php echo esc_html( $tier['label'] ); ?></p>
						<?php endif; ?>
						<?php if ( $points ) : ?>
							<ul class="flex flex-col gap-3">
								<?php foreach ( $points as $point ) : ?>
									<li class="flex gap-3">
										<span class="flex h-7 flex-none items-center">
											<span class="flex h-5 w-5 items-center justify-center rounded-[10px] bg-primary-500/[0.18] text-primary-500"><?php echo $check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
										</span>
										<span class="py-[3px] text-base font-medium leading-[1.4] tracking-[-0.16px] text-white"><?php echo esc_html( $point['text'] ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
						<?php if ( ! empty( $tier['note'] ) ) : ?>
							<?php // Figma: an empty 1px spacer, then the note under a 1px white rule with 20px above the text. ?>
							<p class="mt-[21px] border-t border-white pt-5 text-base font-light leading-[1.4] tracking-[-0.16px] text-white"><?php echo esc_html( $tier['note'] ); ?></p>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

	</div>
</section>
