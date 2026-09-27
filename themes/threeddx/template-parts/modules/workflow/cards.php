<?php
/**
 * Workflow: Comparison Cards layout (workflow_cards).
 *
 * Dark two-column comparison banner (e.g. "Temporary Restoration Pathways" —
 * prefabricated vs. post-fabricated), each side its own themed card with a
 * colored title, image, and a stack of labeled checklist sections.
 *
 * @package threeddx
 */

$badge            = get_sub_field( 'badge_workflow' );
$heading          = get_sub_field( 'heading_workflow' );
$subheading       = get_sub_field( 'subheading_workflow' );
$description      = get_sub_field( 'description_workflow' );
$background_image = get_sub_field( 'background_image_workflow' );
$cards            = get_sub_field( 'cards_workflow' );
$corner_class     = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );

$bg_url = ! empty( $background_image['url'] ) ? $background_image['url'] : null;

$themes = array(
	'primary'   => array( 'title' => 'text-primary-500', 'ring' => 'border-primary-500  icon-c-primary', 'outline' => '#00B4D8', 'outline_mid' => '#0077B6' ),
	'secondary' => array( 'title' => 'text-secondary-500', 'ring' => 'border-secondary-500 icon-c-secondary', 'outline' => '#FF9F45', 'outline_mid' => '#E8590C' ),
	'success'   => array( 'title' => 'text-success-400', 'ring' => 'border-success-400 icon-c-success', 'outline' => '#51E186', 'outline_mid' => '#16A34A' ),
	'purple'    => array( 'title' => 'text-purple-400', 'ring' => 'border-purple-400 icon-c-purple', 'outline' => '#C084FC', 'outline_mid' => '#7C3AED' ),
);
?>

<?php // Motion spec section 03: plays once at 15% visibility. ?>
<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 lg:px-20 font-sans"<?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="relative overflow-hidden rounded-[2.5rem] px-6 py-16 text-center shadow-lg md:px-16 md:py-20 <?php echo esc_attr( $corner_class ); ?>">
		<?php if ( $bg_url ) : ?>
			<?php // Own layer so only the background fades in and settles (.98 -> 1), not the content on top of it. ?>
			<div class="absolute inset-0 bg-cover" aria-hidden="true"<?php echo threeddx_motion( array( 'scale' => 0.98, 'duration' => 1000, 'extra_style' => "background-image: url('" . esc_url( $bg_url ) . "')" ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>></div>
		<?php endif; ?>
		<div class="absolute inset-0 bg-gradient-to-br"></div>

		<div class="relative z-10">

			<?php if ( $badge || $heading || $subheading || $description ) : ?>
				<div class="mx-auto mb-12 max-w-3xl text-center"<?php echo threeddx_motion( array( 'y' => 24, 'delay' => 100, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

					<?php if ( $badge ) : ?>
						<span class="inline-flex items-center rounded-full border border-white/20 bg-white/10 px-4 py-2 text-white/90 backdrop-blur-md">
							<?php echo esc_html( $badge ); ?>
						</span>
					<?php endif; ?>

					<?php if ( $heading ) : ?>
						<h2 class="mt-4 text-3xl font-bold leading-tight text-white md:text-5xl text-white">
							<?php echo esc_html( $heading ); ?>
						</h2>
					<?php endif; ?>

					<?php if ( $subheading ) : ?>
						<p class="mt-4 text-xl font-bold text-white md:text-2xl">
							<?php echo esc_html( $subheading ); ?>
						</p>
					<?php endif; ?>

					<?php if ( $description ) : ?>
						<div class="mt-4 text-white/80">
							<?php echo wp_kses_post( $description ); ?>
						</div>
					<?php endif; ?>

				</div>
			<?php endif; ?>

			<?php if ( ! empty( $cards ) && is_array( $cards ) ) : ?>

				<div class="grid gap-10 text-left lg:grid-cols-2">

					<?php foreach ( $cards as $card_index => $card ) : ?>
						<?php
							$card_theme_key = $card['theme'] ?? 'primary';
							$theme          = $themes[ $card_theme_key ] ?? $themes['primary'];
							// Left pathway enters from the left at 220ms, right from the right at 320ms.
							$card_side  = ( 0 === $card_index % 2 ) ? -28 : 28;
							$card_delay = 220 + ( $card_index * 100 );
							$list_index = 0;
						?>
						<?php // At lg the card is a 4-row subgrid (header / image / list / button) so both cards' rows share the same tracks and line up. ?>
						<article class="flex flex-col rounded-[32px] border border-white/50 bg-white/5 pad-rem lg:row-span-4 lg:grid lg:grid-rows-subgrid lg:gap-y-0"<?php echo threeddx_motion( array( 'x' => $card_side, 'delay' => $card_delay, 'duration' => 650 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo threeddx_card_outline( $theme['outline'], $theme['outline_mid'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

						<div>
							<?php if ( ! empty( $card['product_name'] ) ) : ?>
								<h3 class="text-2xl-140 max-w-title font-bold <?php echo esc_attr( $theme['title'] ); ?>">
									<?php echo esc_html( $card['product_name'] ); ?>
								</h3>
							<?php endif; ?>

							<?php if ( ! empty( $card['workflow_title'] ) ) : ?>
								<p class="mt-2 text-lg font-semibold text-white">
									<?php echo nl2br( esc_html( $card['workflow_title'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</p>
							<?php endif; ?>

							<?php if ( ! empty( $card['description'] ) ) : ?>
								<div class="mt-4 text-1rem leading-relaxed text-white font-medium">
									<?php echo wp_kses_post( $card['description'] ); ?>
								</div>
							<?php endif; ?>
							</div>
							<div class="<?php echo ! empty( $card['image']['url'] ) ? 'mt-6 overflow-hidden rounded-2xl' : ''; ?>">
								<?php if ( ! empty( $card['image']['url'] ) ) : ?>
									<img
										src="<?php echo esc_url( $card['image']['url'] ); ?>"
										alt="<?php echo esc_attr( ! empty( $card['image']['alt'] ) ? $card['image']['alt'] : ( $card['product_name'] ?? '' ) ); ?>"
										class="aspect-[13/9] w-full object-cover"
										loading="lazy"
										<?php echo threeddx_motion( array( 'scale' => 1.04, 'fade' => false, 'delay' => 400, 'duration' => 750 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									>
								<?php endif; ?>
							</div>

							<div class="flex-1">
								<?php if ( ! empty( $card['sections'] ) && is_array( $card['sections'] ) ) : ?>

									<div class="mt-8 space-y-6">

										<?php foreach ( $card['sections'] as $section ) : ?>

											<div>
												<?php if ( ! empty( $section['heading'] ) ) : ?>
													<h4 class="mb-3 text-base font-medium tracking-wide <?php echo esc_attr( $theme['title'] ); ?>">
														<?php echo esc_html( $section['heading'] ); ?>
													</h4>
												<?php endif; ?>

												<?php if ( ! empty( $section['points'] ) && is_array( $section['points'] ) ) : ?>

													<ul class="space-y-3">

														<?php foreach ( $section['points'] as $point ) : ?>

															<li class="flex gap-3"<?php echo threeddx_motion( array( 'y' => 12, 'delay' => 500 + ( $list_index++ * 80 ), 'duration' => 400 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

																<span class="mt-0.5 flex h-5 w-5 flex-none items-center justify-center rounded-full <?php echo esc_attr( $theme['ring'] ); ?>">
																	<svg
																		class="h-3 w-3 <?php echo esc_attr( $theme['title'] ); ?>"
																		viewBox="0 0 24 24"
																		fill="none"
																		stroke="currentColor"
																		stroke-width="2.5">

																		<path
																			stroke-linecap="round"
																			stroke-linejoin="round"
																			d="M5 13l4 4L19 7"/>

																	</svg>
																</span>

																<span class="text-white text-base font-medium ">
																	<?php echo esc_html( $point['text'] ?? '' ); ?>
																</span>

															</li>

														<?php endforeach; ?>

													</ul>

												<?php endif; ?>

											</div>

										<?php endforeach; ?>

									</div>

								<?php endif; ?>
							</div>

							<div>
								<?php if ( ! empty( $card['button']['url'] ) ) : ?>

									<a
										href="<?php echo esc_url( $card['button']['url'] ); ?>"
										target="<?php echo esc_attr( $card['button']['target'] ?? '_self' ); ?>"
										class="mt-8 inline-flex w-full items-center justify-center gap-2 rounded-xl border border-white/70 px-6 py-2.5 text-white transition-colors duration-300 hover:bg-white/10"
										<?php echo threeddx_motion( array( 'scale' => 0.96, 'delay' => 750, 'duration' => 450 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									>
										<?php echo esc_html( $card['button']['title'] ?? 'Learn More' ); ?>
										<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
											<path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
										</svg>
									</a>

								<?php endif; ?>
							</div>

						</article>

					<?php endforeach; ?>

				</div>

			<?php endif; ?>

		</div>
	</div>
</section>

<style>
	.pad-rem{
	padding: 2rem;
	}.icon-c-primary{
		background-color: #00A1D52E;
	} .icon-c-secondary{
		background-color: #F2701D2E;
	} .icon-c-success{
		background-color: #7ED3211A;
	} .icon-c-purple{
		background-color: #9013FE1A;
	}
	.max-w-title{
		    max-width: 27rem;
	}
	</style>
