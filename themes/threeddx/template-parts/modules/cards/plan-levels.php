<?php
/**
 * Cards: Plan Levels layout (cards_plan-levels).
 *
 * "Choose the Level of Support You Need" (Guided Surgery, Figma 8202:35742):
 * a centred badge and heading over four plan cards on a light blue band.
 * Each card has a numbered chip, a title and a description that opens with a
 * bold lead ("You plan. We review."), then a dashed rule and one or more
 * labelled checklists, dashed rules between them. One card can be featured
 * with a cyan gradient outline.
 *
 * At 1440: 96px band padding, 48px under the heading, four 305px cards 20px
 * apart, 20px corners. The card tops share one height (subgrid) so every
 * card's first dashed rule lines up, as in Figma (296px). Two columns from
 * 768, one on phones.
 *
 * @package threeddx
 */

$badge   = get_sub_field( 'badge' );
$heading = get_sub_field( 'heading' );
$plans   = get_sub_field( 'plans' );
$band    = threeddx_band();

$check = '<svg class="h-[10px] w-[10px]" viewBox="0 0 10 10" fill="none" aria-hidden="true"><path d="M8.33 2.5 3.75 7.08 1.67 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
?>

<section class="<?php echo esc_attr( $band['class'] ); ?> bg-primary-50 font-sans [font-optical-sizing:none]"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mx-auto max-w-7xl px-4 sm:px-6 md:px-10 xl:px-20">

		<?php if ( $badge || $heading ) : ?>
			<div class="mb-10 flex flex-col items-center gap-4 text-center xl:mb-12"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php if ( $badge ) : ?>
					<span class="inline-flex items-center rounded-[40px] border border-primary-500/30 px-[11px] py-[7px] text-base font-medium leading-[1.4] tracking-[-0.16px] text-primary-500">
						<?php echo esc_html( $badge ); ?>
					</span>
				<?php endif; ?>
				<?php if ( $heading ) : ?>
					<h2 class="text-[32px] font-bold leading-[1.2] text-primary-950 md:text-[40px] md:!leading-[48px]">
						<?php echo wp_kses_post( $heading ); ?>
					</h2>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $plans ) && is_array( $plans ) ) : ?>
			<div class="grid gap-5 md:grid-cols-2 md:grid-rows-[auto_1fr_auto_1fr] xl:grid-cols-4 xl:grid-rows-[auto_1fr]"<?php echo threeddx_reveal_group( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php $interactive = is_page( 'guided-surgery-solutions' ); ?>
				<?php foreach ( $plans as $index => $plan ) : ?>
					<?php
					$featured = ! $interactive && ! empty( $plan['featured'] );
					$groups   = array_values( array_filter( (array) ( $plan['groups'] ?? array() ), fn( $g ) => ! empty( $g['label'] ) || ! empty( $g['points'] ) ) );
					$rule     = $featured ? 'border-primary-500/25' : 'border-[#E5E7EB]';
					?>
					<?php // Featured (Figma plan-card-02): a 2px #00A1D5 -> #8BD7FD gradient outline, drawn as a padded gradient behind a white card. ?>
					<article <?php if ( $interactive ) : ?>tabindex="0" <?php endif; ?>class="plan-card <?php echo $interactive ? 'transition-colors hover:border-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary-500' : ''; ?> row-span-2 grid grid-rows-subgrid gap-0 overflow-hidden rounded-[20px] <?php echo $featured ? 'border-2 border-transparent [background:linear-gradient(#fff,#fff)_padding-box,linear-gradient(135deg,#00A1D5,#8BD7FD)_border-box] shadow-[0_8px_24px_rgba(0,161,213,0.13)]' : 'border border-[#E5E7EB] bg-white shadow-[0_4px_16px_rgba(0,0,0,0.03)]'; ?>">

						<div class="flex flex-col gap-4 px-7 pb-6 pt-7">
							<div class="flex flex-col gap-[14px]">
								<span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#E8F7FC] text-sm font-medium leading-[1.4] text-primary-500"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>
								<?php if ( ! empty( $plan['title'] ) ) : ?>
									<h3 class="text-xl font-bold leading-[1.4] text-primary-950 md:min-h-[52px]"><?php echo esc_html( $plan['title'] ); ?></h3>
								<?php endif; ?>
							</div>
							<?php if ( ! empty( $plan['lead'] ) || ! empty( $plan['text'] ) ) : ?>
								<p class="text-sm leading-[21px] text-[#6B7280]">
									<?php if ( ! empty( $plan['lead'] ) ) : ?>
										<strong class="font-bold text-[#082633]"><?php echo esc_html( $plan['lead'] ); ?></strong>
									<?php endif; ?>
									<?php echo esc_html( $plan['text'] ?? '' ); ?>
								</p>
							<?php endif; ?>
						</div>

						<div class="border-t border-dashed <?php echo esc_attr( $rule ); ?> px-7 pb-7 pt-5">
							<?php foreach ( $groups as $group_index => $group ) : ?>
								<?php $points = array_filter( (array) ( $group['points'] ?? array() ), fn( $p ) => ! empty( $p['text'] ) ); ?>
								<?php // Groups after the first sit under their own dashed rule, 14px below the last point and 14px above the label. ?>
								<div class="flex flex-col gap-[14px] <?php echo $group_index ? 'mt-[14px] border-t border-dashed pt-[14px] ' . esc_attr( $rule ) : ''; ?>">
									<?php if ( ! empty( $group['label'] ) ) : ?>
										<p class="text-[11px] font-bold uppercase leading-[13px] text-[#9CA3AF]"><?php echo esc_html( $group['label'] ); ?></p>
									<?php endif; ?>
									<?php if ( $points ) : ?>
										<ul class="flex flex-col gap-[10px]">
											<?php foreach ( $points as $point ) : ?>
												<li class="flex gap-[10px]">
													<span class="flex h-5 w-5 flex-none items-center justify-center rounded-[10px] bg-[#DCFCE7] text-[#16A34A]"><?php echo $check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
													<span class="text-sm leading-5 text-[#374151]"><?php echo esc_html( $point['text'] ); ?></span>
												</li>
											<?php endforeach; ?>
										</ul>
									<?php endif; ?>
								</div>
							<?php endforeach; ?>
						</div>

					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

	</div>
</section>
