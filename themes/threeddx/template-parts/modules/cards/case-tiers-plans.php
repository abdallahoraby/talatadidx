<?php
/**
 * Cards: Case Tiers, "Plan columns" layout (cards_case-tiers, layout_style = plans).
 *
 * "Choose the Treatment Option That Fits Your Case" (iSmile, Figma 9123:46882):
 * the same dark band as Case Tiers, with four plan columns split by thin
 * rules. Each column has a title with a lighter suffix, a line of text, a
 * checklist, and an "Ideal for" note pinned to the column's foot.
 *
 * At 1440: 24/44px band padding; the 600px intro is centred in a 411px area,
 * 32px above the columns. Columns are 277px of copy with 24px padding each
 * side of a 1px #084A65 rule, 20px between their parts, and the notes line
 * up along the bottom under a white rule. Two columns from 768 and one on
 * phones. The photo is the Figma render of its masked layer, 840x752 flush
 * with the band's top-right corner, hidden on phones.
 *
 * @package threeddx
 */

$image       = get_sub_field( 'background_image' );
$badge       = get_sub_field( 'badge' );
$heading     = get_sub_field( 'heading' );
$description = get_sub_field( 'description' );
$tiers       = get_sub_field( 'tiers' );
$band        = threeddx_band();

$check = '<svg class="h-3 w-3" viewBox="0 0 12 12" fill="none" aria-hidden="true"><path d="M10 3 4.5 8.5 2 6" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>';
?>

<section class="<?php echo esc_attr( $band['class'] ); ?> relative overflow-hidden bg-primary-950 font-sans [font-optical-sizing:none]"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

	<?php if ( ! empty( $image['url'] ) ) : ?>
		<img
			src="<?php echo esc_url( $image['url'] ); ?>"
			alt=""
			class="pointer-events-none absolute left-[42.92%] top-0 hidden aspect-[819/576] w-[56.875%] max-w-none object-cover mix-blend-lighten lg:block"
			loading="lazy"
			aria-hidden="true"
		>
	<?php endif; ?>

	<div class="relative mx-auto max-w-7xl px-4 sm:px-6 md:px-10 xl:px-20">

		<?php if ( $badge || $heading || $description ) : ?>
			<div class="flex flex-col justify-center gap-6 lg:min-h-[320px] lg:max-w-[50%] xl:min-h-[411px] xl:max-w-[600px]"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php if ( $badge ) : ?>
					<span class="inline-flex self-start rounded-[40px] border border-white px-[11px] py-[7px] text-base font-medium leading-[1.4] tracking-[-0.16px] text-white">
						<?php echo esc_html( $badge ); ?>
					</span>
				<?php endif; ?>
				<?php if ( $heading ) : ?>
					<h2 class="text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-white md:text-[40px] xl:text-[48px]">
						<?php echo wp_kses_post( $heading ); ?>
					</h2>
				<?php endif; ?>
				<?php if ( $description ) : ?>
					<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-white"><?php echo esc_html( $description ); ?></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $tiers ) && is_array( $tiers ) ) : ?>
			<div class="mt-10 grid gap-y-10 md:grid-cols-2 xl:mt-8 xl:grid-cols-[301fr_326fr_326fr_326fr]"<?php echo threeddx_reveal_group( 'card', '', false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php foreach ( $tiers as $index => $tier ) : ?>
					<?php $points = array_filter( (array) ( $tier['points'] ?? array() ), fn( $p ) => ! empty( $p['text'] ) ); ?>
					<div class="flex flex-col gap-5 md:pr-6 xl:min-h-[459px] <?php echo $index ? 'xl:border-l xl:border-primary-900 xl:pl-6' : ''; ?> <?php echo 1 === $index % 2 ? 'md:border-l md:border-primary-900 md:pl-6' : ''; ?>">
						<?php if ( ! empty( $tier['title'] ) ) : ?>
							<h3 class="text-xl font-bold leading-[1.4] text-white">
								<?php echo esc_html( $tier['title'] ); ?>
								<?php if ( ! empty( $tier['title_note'] ) ) : ?>
									<span class="text-base font-medium leading-[1.4] tracking-[-0.16px] text-primary-200"><?php echo esc_html( $tier['title_note'] ); ?></span>
								<?php endif; ?>
							</h3>
						<?php endif; ?>
						<?php if ( ! empty( $tier['label'] ) ) : ?>
							<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-white [&_br]:hidden xl:[&_br]:inline"><?php echo wp_kses( $tier['label'], array( 'br' => array() ) ); ?></p>
						<?php endif; ?>
						<?php if ( $points ) : ?>
							<ul class="flex flex-col gap-3">
								<?php foreach ( $points as $point ) : ?>
									<li class="flex items-center gap-3">
										<span class="flex h-5 w-5 flex-none items-center justify-center rounded-[10px] bg-primary-500/[0.18] text-primary-500"><?php echo $check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
										<span class="py-[3px] text-base font-medium leading-[1.4] tracking-[-0.16px] text-white"><?php echo esc_html( $point['text'] ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
						<?php if ( ! empty( $tier['note'] ) ) : ?>
							<?php // Figma: the "Ideal for" notes share one line, whatever the column's length; 20px is the least space above. ?>
							<p class="mt-auto min-h-[77px] border-t border-white pt-4 text-sm font-light leading-[1.4] text-white">
								<?php if ( ! empty( $tier['note_lead'] ) ) : ?>
									<strong class="font-bold"><?php echo esc_html( $tier['note_lead'] ); ?></strong>
								<?php endif; ?>
								<?php echo esc_html( $tier['note'] ); ?>
							</p>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

	</div>
</section>
