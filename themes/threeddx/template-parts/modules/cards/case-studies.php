<?php
/**
 * Cards: Case Studies layout (cards_case-studies).
 *
 * "Real Cases. Real Outcomes." — a badge + heading + description intro,
 * a row of small checklist highlight cards, and a grid of downloadable
 * case-study cards (icon, title, description, author, download button).
 * Spacing and type follow the Figma "Case Studies Section" frame.
 *
 * @package threeddx
 */

$background_image = get_sub_field( 'background_image' );
$badge            = get_sub_field( 'badge' );
$heading          = get_sub_field( 'heading' );
$description      = get_sub_field( 'description' );
$highlights_label = get_sub_field( 'highlights_label' );
$highlights       = get_sub_field( 'highlights' );
$pdf_label        = get_sub_field( 'pdf_label' );
$case_studies     = get_sub_field( 'case_studies' );
$corner_class     = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );

$bg_url = ! empty( $background_image['url'] ) ? $background_image['url'] : null;
?>

<section<?php if ( is_page( 'magnetix-guided-surgery' ) ) : ?> id="case-studies"<?php endif; ?> class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 xl:px-20 font-sans">
	<div
		class="flex flex-col gap-10 rounded-[32px] border border-primary-200 bg-primary-50 bg-cover bg-top bg-no-repeat p-6 md:p-16 <?php echo esc_attr( $corner_class ); ?>"
		<?php if ( $bg_url ) : ?>
			style="background-image: url('<?php echo esc_url( $bg_url ); ?>');"
		<?php endif; ?>
	>

		<div class="flex flex-col gap-8">
			<?php if ( $badge || $heading || $description ) : ?>
				<div class="flex max-w-[759px] flex-col items-start gap-4">
					<?php if ( $badge ) : ?>
						<span class="inline-flex items-center rounded-[40px] border border-primary-500/30 px-3 py-2 text-base font-medium leading-[1.4] tracking-[-0.16px] text-primary-500">
							<?php echo esc_html( $badge ); ?>
						</span>
					<?php endif; ?>

					<?php if ( $heading ) : ?>
						<h2 class="text-3xl font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[48px]">
							<?php echo wp_kses_post( $heading ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</h2>
					<?php endif; ?>

					<?php if ( $description ) : ?>
						<div class="text-[18px] font-medium leading-[1.4] text-[#4D4D4D] md:text-xl [&_b]:font-bold [&_b]:text-[#333333] [&_strong]:font-bold [&_strong]:text-[#333333]">
							<?php echo wp_kses_post( $description ); ?>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<?php if ( $highlights_label || ( ! empty( $highlights ) && is_array( $highlights ) ) ) : ?>
				<div class="flex flex-col gap-4">
					<?php if ( $highlights_label ) : ?>
						<p class="text-xl font-medium leading-[1.4] text-primary-950">
							<?php echo esc_html( $highlights_label ); ?>
						</p>
					<?php endif; ?>

					<?php if ( ! empty( $highlights ) && is_array( $highlights ) ) : ?>
						<div class="grid gap-6 sm:grid-cols-2 md:grid-cols-3 min-[1024px]:grid-cols-5"<?php echo threeddx_reveal_group( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
							<?php foreach ( $highlights as $highlight ) : ?>
								<div class="flex flex-col items-start gap-3 rounded-2xl bg-white p-5">
									<span class="flex h-7 items-center">
										<span class="flex h-5 w-5 items-center justify-center rounded-[10px] bg-primary-500/[0.18]">
											<svg class="h-3 w-3 text-primary-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
												<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
											</svg>
										</span>
									</span>
									<p class="text-base font-medium leading-[1.4] tracking-[-0.16px] text-[#333333]">
										<?php echo esc_html( $highlight['text'] ?? '' ); ?>
									</p>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( ! empty( $highlights ) && is_array( $highlights ) && ( $pdf_label || ! empty( $case_studies ) ) ) : ?>
			<hr class="border-primary-200">
		<?php endif; ?>

		<?php if ( $pdf_label || ( ! empty( $case_studies ) && is_array( $case_studies ) ) ) : ?>
			<div class="flex flex-col gap-4">
				<?php if ( $pdf_label ) : ?>
					<p class="text-xl font-medium leading-[1.4] text-primary-950">
						<?php echo esc_html( $pdf_label ); ?>
					</p>
				<?php endif; ?>

				<?php if ( ! empty( $case_studies ) && is_array( $case_studies ) ) : ?>
					<?php // Two case studies sit side by side at half width each from 1024 up; three or more keep three columns (Aia, 17 Dec 2026: MagnetiX shows two). ?>
					<div class="grid gap-6 md:grid-cols-2 <?php echo count( $case_studies ) === 2 ? '' : 'min-[1024px]:grid-cols-3'; ?> lg:gap-[30px]"<?php echo threeddx_reveal_group( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

						<?php foreach ( $case_studies as $case_study ) : ?>
							<article class="flex flex-col gap-6 rounded-3xl border border-neutral-100 bg-white p-6 text-left"<?php echo threeddx_card_outline( '#F2701D', '#CE5B17' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

								<div class="flex flex-1 flex-col items-start gap-6">
									<?php if ( ! empty( $case_study['icon']['url'] ) ) : ?>
										<span class="flex flex-shrink-0 items-center justify-center rounded-2xl border border-[#F3F4F6] bg-white p-[15px]">
											<?php if ( 0 === strpos( wp_basename( $case_study['icon']['url'] ), 'icon-attach-orange' ) ) : ?>
												<?php // The uploaded icon-attach-orange.png is an 81x85 white-backed PNG whose glyph fills only ~38x46 of it, so at 24px it shrank to ~12x14. Draw Figma's file icon (8630:9679) inline instead: a ~20x24 glyph in the 24px frame. ?>
												<svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="#F2701D" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
													<path d="M14 2.27V6.4c0 .56 0 .84.109 1.054a1 1 0 0 0 .437.437C14.76 8 15.04 8 15.6 8h4.13M16 13H8m8 4H8m2-8H8m6-7H8.8c-1.68 0-2.52 0-3.162.327a3 3 0 0 0-1.311 1.311C4 4.28 4 5.12 4 6.8v10.4c0 1.68 0 2.52.327 3.162a3 3 0 0 0 1.311 1.311C6.28 22 7.12 22 8.8 22h6.4c1.68 0 2.52 0 3.162-.327a3 3 0 0 0 1.311-1.311C20 19.72 20 18.88 20 17.2V8l-6-6Z"/>
												</svg>
											<?php else : ?>
												<img
													src="<?php echo esc_url( $case_study['icon']['url'] ); ?>"
													alt="<?php echo esc_attr( $case_study['icon']['alt'] ?? '' ); ?>"
													<?php // Figma 8630:9677: a 24px icon in a 15px-padded box, on every page. ?>
													width="24"
													height="24"
													class="h-6 w-6 object-contain"
													loading="lazy"
												>
											<?php endif; ?>
										</span>
									<?php endif; ?>

									<?php if ( ! empty( $case_study['title'] ) ) : ?>
										<h3 class="text-2xl font-bold !leading-[1.2] text-primary-950">
											<?php echo esc_html( $case_study['title'] ); ?>
										</h3>
									<?php endif; ?>

									<?php if ( ! empty( $case_study['description'] ) ) : ?>
										<p class="flex-1 text-base font-medium leading-[1.4] tracking-[-0.16px] text-[#333333]">
											<?php echo esc_html( $case_study['description'] ); ?>
										</p>
									<?php endif; ?>

									<?php if ( ! empty( $case_study['author_name'] ) ) : ?>
										<div class="flex items-start gap-[7px] px-1">
											<?php if ( ! empty( $case_study['author_avatar']['url'] ) ) : ?>
												<img
													src="<?php echo esc_url( $case_study['author_avatar']['url'] ); ?>"
													alt="<?php echo esc_attr( $case_study['author_avatar']['alt'] ?? '' ); ?>"
													class="h-8 w-8 flex-shrink-0 rounded-full object-cover"
													loading="lazy"
												>
											<?php else : ?>
												<span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-secondary-100">
													<svg class="h-4 w-4 text-secondary-600" viewBox="0 0 16 16" fill="none" stroke="currentColor" aria-hidden="true">
														<path stroke-linecap="round" stroke-linejoin="round" d="M2 13.3333C3.55719 11.6817 5.67134 10.6667 8 10.6667C10.3287 10.6667 12.4428 11.6817 14 13.3333M11 5C11 6.65685 9.65685 8 8 8C6.34315 8 5 6.65685 5 5C5 3.34315 6.34315 2 8 2C9.65685 2 11 3.34315 11 5Z"/>
													</svg>
												</span>
											<?php endif; ?>

											<div class="leading-[1.4]">
												<p class="text-[14px] font-medium leading-[1.4] text-[#3B3B3B]">
													<?php echo esc_html( $case_study['author_name'] ); ?>
												</p>
												<?php if ( ! empty( $case_study['author_title'] ) ) : ?>
													<p class="text-[12px] font-light leading-[1.4] text-neutral-500">
														<?php echo esc_html( $case_study['author_title'] ); ?>
													</p>
												<?php endif; ?>
											</div>
										</div>
									<?php endif; ?>
								</div>

								<?php if ( ! empty( $case_study['button']['url'] ) ) : ?>
									<a
										href="<?php echo esc_url( $case_study['button']['url'] ); ?>"
										target="<?php echo esc_attr( $case_study['button']['target'] ?: '_self' ); ?>"
										<?php
										// A PDF button saves the file under its own name (also from the standalone export, where the link is a data: URI).
										$cs_path = (string) wp_parse_url( $case_study['button']['url'], PHP_URL_PATH );
										echo preg_match( '/\.pdf$/i', $cs_path ) ? ' download="' . esc_attr( wp_basename( $cs_path ) ) . '"' : '';
										?>
										class="flex h-[46px] items-center justify-center gap-2.5 rounded-full bg-secondary-500 px-5 text-base font-medium leading-[1.4] tracking-[-0.16px] text-white transition-colors duration-300 hover:bg-secondary-600"
									>
										<?php echo esc_html( $case_study['button']['title'] ?: 'Download' ); ?>
										<svg class="h-[18px] w-[18px]" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
											<path stroke-linecap="round" stroke-linejoin="round" d="M15.75 15.75H2.25M4.5 8.25L9 12.75L13.5 8.25M9 12.75V2.25"/>
										</svg>
									</a>
								<?php endif; ?>

							</article>
						<?php endforeach; ?>

					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>

	</div>
</section>
