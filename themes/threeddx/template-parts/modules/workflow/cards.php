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
// Let the pathway heading wrap naturally on narrow screens.
if ( is_page( 'temporary-restorations-immediate-transitional' ) && $heading ) {
	$heading = preg_replace( '/<br\s*\/?>/i', ' ', $heading );
}
$subheading       = get_sub_field( 'subheading_workflow' );
$description      = get_sub_field( 'description_workflow' );
$background_image = get_sub_field( 'background_image_workflow' );
$cards            = get_sub_field( 'cards_workflow' );
$corner_class     = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );
$glow_backdrop    = (bool) get_sub_field( 'glow_backdrop' );
$centred_buttons  = (bool) get_sub_field( 'centred_buttons' );
// Batch 2 (Crowns & Bridges "Two Ways to Work With 3DDX", Figma 7518:40460): 80px panel padding, the lead runs the full 1120px at 20px #E6E6E6, list headings are medium (bold on Crowns & Bridges, "Bold List Headings") and the description sits 24px under the card titles.
$batch2           = 'batch2' === get_sub_field( 'design' );
$bold_labels      = $batch2 && (bool) get_sub_field( 'bold_labels' );

// "Centred Card Buttons": the button sits centred in its card and fills with the card's accent colour on hover.
$button_hovers = array(
	'primary'   => 'hover:border-primary-500 hover:bg-primary-500',
	'secondary' => 'hover:border-secondary-500 hover:bg-secondary-500',
	'success'   => 'hover:border-success-400 hover:bg-success-400',
	'purple'    => 'hover:border-purple-400 hover:bg-purple-400',
);

$bg_url = ( ! $glow_backdrop && ! empty( $background_image['url'] ) ) ? $background_image['url'] : null;

// Figma glow (Final Restorations 4877:11873): 934x1030 #0A91B0 ellipses with a 365px blur.
$glow = 'pointer-events-none absolute h-[1030px] w-[934px] -translate-x-1/2 rounded-[50%] bg-[#0A91B0] [filter:blur(365px)]';

$themes = array(
	'primary'   => array( 'title' => 'text-primary-500', 'label' => 'text-primary-400', 'ring' => 'border-primary-500  icon-c-primary', 'outline' => '#00B4D8', 'outline_mid' => '#0077B6' ),
	'secondary' => array( 'title' => 'text-secondary-500', 'label' => 'text-secondary-500', 'ring' => 'border-secondary-500 icon-c-secondary', 'outline' => '#FF9F45', 'outline_mid' => '#E8590C' ),
	'success'   => array( 'title' => 'text-success-400', 'label' => 'text-success-400', 'ring' => 'border-success-400 icon-c-success', 'outline' => '#51E186', 'outline_mid' => '#16A34A' ),
	'purple'    => array( 'title' => 'text-purple-400', 'label' => 'text-purple-400', 'ring' => 'border-purple-400 icon-c-purple', 'outline' => '#C084FC', 'outline_mid' => '#7C3AED' ),
);
?>

<?php // Motion spec section 03: plays once at 15% visibility. ?>
<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 xl:px-20 font-sans"<?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="relative overflow-hidden rounded-[32px] text-center <?php echo $glow_backdrop ? ( $batch2 ? 'isolate bg-black p-6 md:p-10 xl:p-20' : 'isolate bg-black p-6 md:p-10 xl:p-16' ) : 'px-6 py-16 md:p-16'; ?> <?php echo esc_attr( $corner_class ); ?>">
		<?php if ( $glow_backdrop ) : ?>
			<?php // Glow Backdrop: the dotted wave fills the top 419px (image 103.13% wide), with glows above, below-left and below-right, so the panel reads dark teal and brightens towards its edges at any height. ?>
			<div class="pointer-events-none absolute inset-0 -z-10" aria-hidden="true">
				<div class="absolute inset-x-0 top-0 h-[419px] overflow-hidden">
					<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/guides-dot-wave.png' ) ); ?>" alt="" class="absolute left-0 top-0 h-[100.05%] w-[103.13%] max-w-none object-cover opacity-60" loading="lazy">
				</div>
				<div class="<?php echo esc_attr( $glow ); ?> left-[calc(50%-454px)] top-[618px]"></div>
				<div class="<?php echo esc_attr( $glow ); ?> left-[calc(50%+794px)] top-[614px]"></div>
				<div class="<?php echo esc_attr( $glow ); ?> left-1/2 top-[-604px]"></div>
			</div>
		<?php endif; ?>
		<?php if ( $bg_url ) : ?>
			<?php // Own layer so only the background fades in and settles (.98 -> 1), not the content on top of it. ?>
			<div class="absolute inset-0 bg-cover" aria-hidden="true"<?php echo threeddx_motion( array( 'scale' => 0.98, 'duration' => 1000, 'extra_style' => "background-image: url('" . esc_url( $bg_url ) . "')" ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>></div>
		<?php endif; ?>
		<div class="absolute inset-0 bg-gradient-to-br"></div>

		<div class="relative z-10">

			<?php if ( $badge || $heading || $subheading || $description ) : ?>
				<div class="mx-auto mb-10 <?php echo ( $batch2 || is_page( 'temporary-restorations-immediate-transitional' ) ) ? '' : 'max-w-[759px]'; ?> text-center"<?php echo threeddx_motion( array( 'y' => 24, 'delay' => 100, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

					<?php if ( $badge ) : ?>
						<span class="inline-flex items-center rounded-[40px] border border-white/[0.12] bg-white/[0.08] px-[13px] py-[9px] text-base font-medium leading-[1.4] tracking-[-0.16px] text-white backdrop-blur-md">
							<?php echo esc_html( $badge ); ?>
						</span>
					<?php endif; ?>

					<?php if ( $heading ) : ?>
						<h2 class="<?php echo ( $batch2 && ! $badge ) ? '' : 'mt-4'; ?> text-3xl font-bold !leading-[1.2] tracking-[-0.03em] text-white md:text-[48px]">
							<?php echo wp_kses( $heading, array( 'br' => array() ) ); ?>
						</h2>
					<?php endif; ?>

					<?php if ( $subheading ) : ?>
						<p class="mt-4 text-xl font-bold text-white md:text-2xl sub-h">
							<?php echo esc_html( $subheading ); ?>
						</p>
					<?php endif; ?>

					<?php if ( $description ) : ?>
						<div class="<?php echo $batch2 ? 'mt-5 text-lg font-medium leading-[1.4] text-[#E6E6E6] md:text-xl' : 'mt-4 text-white/80'; ?>">
							<?php echo wp_kses_post( $description ); ?>
						</div>
					<?php endif; ?>

				</div>
			<?php endif; ?>

			<?php if ( ! empty( $cards ) && is_array( $cards ) ) : ?>

				<?php // With the Glow Backdrop (no images or buttons) the subgrid tracks sit flush, so the card is 576px tall as in Figma. ?>
				<div class="grid gap-8 text-left min-[1024px]:grid-cols-2<?php echo $glow_backdrop ? ' min-[1024px]:gap-y-0' : ''; ?>">

					<?php foreach ( $cards as $card_index => $card ) : ?>
						<?php
							$card_theme_key = $card['theme'] ?? 'primary';
							$theme          = $themes[ $card_theme_key ] ?? $themes['primary'];
							// Left pathway enters from the left at 220ms, right from the right at 320ms.
							$card_side  = ( 0 === $card_index % 2 ) ? -28 : 28;
							$card_delay = 220 + ( $card_index * 100 );
							$list_index = 0;
							// Cards with an image (Temporary Restorations, MagnetiX 8630:9387) use the Figma check rows, so two-line points sit flush; image-less Glow Backdrop ones (Final Restorations) keep theirs.
							$figma_rows = ! empty( $card['image']['url'] ) || $batch2;
						?>
						<?php // From 1024px the cards sit side by side and each is a 4-row subgrid (header / image / list / button) so both cards' rows share the same tracks and line up. ?>
						<article class="pw-card flex flex-col p-6 md:p-10 min-[1024px]:row-span-4 min-[1024px]:grid min-[1024px]:grid-rows-subgrid min-[1024px]:gap-y-0"<?php echo threeddx_motion( array( 'x' => $card_side, 'delay' => $card_delay, 'duration' => 650 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo threeddx_card_outline( $theme['outline'], $theme['outline_mid'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

						<div>
							<?php if ( ! empty( $card['product_name'] ) ) : ?>
								<?php // Batch 1 Figma: H3/Bold 32 / 1.1, then the H4/Bold 24 / 1.2 workflow title. ?>
								<h3 class="text-2xl font-bold !leading-[1.1] md:text-[32px] [&_br]:hidden min-[1024px]:[&_br]:inline <?php echo esc_attr( $theme['title'] ); ?>">
									<?php echo wp_kses_post( $card['product_name'] ); // Allows <br> (see Glow Backdrop). ?>
								</h3>
							<?php endif; ?>

							<?php if ( ! empty( $card['workflow_title'] ) ) : ?>
								<p class="mt-3 text-xl font-bold !leading-[1.2] text-white md:text-[24px]">
									<?php echo nl2br( esc_html( trim( $card['workflow_title'] ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</p>
							<?php endif; ?>

							<?php if ( ! empty( $card['description'] ) ) : ?>
								<div class="<?php echo $batch2 ? 'mt-6' : 'mt-4'; ?> text-base font-medium leading-[1.4] tracking-[-0.16px] text-white">
									<?php
										// Rows line up through the subgrid, so trailing blank paragraphs editors added as spacers only push the image down.
										echo wp_kses_post( preg_replace( '#(\s*<p>(\s|&nbsp;|\x{00A0})*</p>)+\s*$#u', '', $card['description'] ) );
										?>
								</div>
							<?php endif; ?>
							</div>
							<div class="<?php echo ! empty( $card['image']['url'] ) ? 'mt-6 overflow-hidden rounded-3xl' : ''; ?>">
								<?php if ( ! empty( $card['image']['url'] ) ) : ?>
									<img
										src="<?php echo esc_url( $card['image']['url'] ); ?>"
										alt="<?php echo esc_attr( ! empty( $card['image']['alt'] ) ? $card['image']['alt'] : ( $card['product_name'] ?? '' ) ); ?>"
										class="aspect-[13/9] w-full object-cover xl:aspect-auto xl:h-[228px]"
										loading="lazy"
										<?php echo threeddx_motion( array( 'scale' => 1.04, 'fade' => false, 'delay' => 400, 'duration' => 750 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									>
								<?php endif; ?>
							</div>

							<div class="flex-1">
								<?php if ( ! empty( $card['sections'] ) && is_array( $card['sections'] ) ) : ?>

									<div class="mt-6 space-y-6">

										<?php foreach ( $card['sections'] as $section ) : ?>

											<div>
												<?php if ( ! empty( $section['heading'] ) ) : ?>
													<h4 class="mb-2 text-base <?php echo $bold_labels ? 'font-bold' : 'font-medium'; ?> leading-[1.4] tracking-[-0.16px] <?php echo esc_attr( $theme['label'] ); ?>">
														<?php echo esc_html( $section['heading'] ); ?>
													</h4>
												<?php endif; ?>

												<?php if ( ! empty( $section['points'] ) && is_array( $section['points'] ) ) : ?>

													<ul class="space-y-2">

														<?php foreach ( $section['points'] as $point ) : ?>

															<li class="flex items-start gap-3"<?php echo threeddx_motion( array( 'y' => 12, 'delay' => 500 + ( $list_index++ * 80 ), 'duration' => 400 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

																<?php // Figma check rows -- the chip sits in a 28px box and the text is 28px tall on one line (44.8 on two, top-aligned). ?>
																	<span class="<?php echo $figma_rows ? 'flex h-7 flex-none items-center' : 'mt-1 flex-none'; ?>">
																	<span class="flex h-5 w-5 flex-none items-center justify-center rounded-[10px] <?php echo esc_attr( $theme['ring'] ); ?>">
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
																</span>

																<span class="<?php echo $figma_rows ? 'flex min-h-7 items-center' : 'py-[3px]'; ?> text-base font-medium leading-[1.4] tracking-[-0.16px] text-white">
																	<?php echo wp_kses( $point['text'] ?? '', array( 'br' => array() ) ); // Allows a forced <br>, as in Figma. ?>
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

							<?php // Figma 8630:9530: at 1440 the 462px button sits at the card's left text edge, not centred. ?>
							<div<?php echo $centred_buttons ? ' class="flex justify-center xl:justify-start"' : ''; ?>>
								<?php if ( ! empty( $card['button']['url'] ) ) : ?>

									<a
										href="<?php echo esc_url( $card['button']['url'] ); ?>"
										target="<?php echo esc_attr( $card['button']['target'] ?? '_self' ); ?>"
										class="mt-8 inline-flex w-full items-center justify-center gap-2.5 rounded-full border border-white xl:w-[462px] px-4 <?php echo $glow_backdrop ? 'py-[11px]' : 'py-3'; ?> text-base font-medium leading-[1.4] tracking-[-0.16px] text-white shadow-[0_8px_32px_rgba(4,135,179,0.2)] transition-colors duration-300 <?php echo esc_attr( $centred_buttons ? ( $button_hovers[ $card_theme_key ] ?? $button_hovers['primary'] ) : 'hover:bg-white/10' ); ?> min-[1024px]:mt-6"
										<?php echo threeddx_motion( array( 'scale' => 0.96, 'delay' => 750, 'duration' => 450 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									>
										<?php echo esc_html( $card['button']['title'] ?? 'Learn More' ); ?>
										<svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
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
.icon-c-primary{
		background-color: #00A1D52E;
	} .icon-c-secondary{
		background-color: #F2701D2E;
	} .icon-c-success{
		background-color: #7ED3211A;
	} .icon-c-purple{
		background-color: #9013FE1A;
	}
	.sub-h{
		line-height: 1.4 !important;
	}
	</style>
