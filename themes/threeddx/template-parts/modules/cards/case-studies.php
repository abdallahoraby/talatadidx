<?php
/**
 * Cards: Case Studies layout (cards_case-studies).
 *
 * "Real Cases. Real Outcomes." — a badge + heading + description intro,
 * a row of small checklist highlight cards, and a grid of downloadable
 * case-study cards (icon, title, description, author, download button).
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

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 lg:px-20 font-sans">
	<div
		class="rounded-[2.5rem] bg-primary-50 bg-cover bg-center border border-primary-300 p-6 md:p-16 <?php echo esc_attr( $corner_class ); ?>"
		<?php if ( $bg_url ) : ?>
			style="background-image: url('<?php echo esc_url( $bg_url ); ?>');"
		<?php endif; ?>
	>

		<?php if ( $badge ) : ?>
			<span class="inline-flex items-center rounded-full border border-primary-200 px-4 py-1.5 font-medium text-primary-500">
				<?php echo esc_html( $badge ); ?>
			</span>
		<?php endif; ?>

		<?php if ( $heading ) : ?>
			<h2 class="mt-4 text-3xl font-bold leading-tight text-neutral-700 md:text-5xl">
				<?php echo $heading; ?>
			</h2>
		<?php endif; ?>

		<?php if ( $description ) : ?>
			<div class="mt-4 max-w-3xl text-neutral-800 text-xl descr-text font-medium">
				<?php echo wp_kses_post( $description ); ?>
			</div>
		<?php endif; ?>

		<?php if ( $highlights_label ) : ?>
			<p class="mb-4 mt-10 text-neutral-900 text-xl cyan-text">
				<?php echo esc_html( $highlights_label ); ?>
			</p>
		<?php endif; ?>

		<?php if ( ! empty( $highlights ) && is_array( $highlights ) ) : ?>
			<div class="grid gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5"<?php echo threeddx_reveal_group( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php foreach ( $highlights as $highlight ) : ?>
					<div class="rounded-2xl border border-primary-100 bg-white p-5">
						<span class="mb-3 flex h-6 w-6 items-center justify-center rounded-full bg-primary-100">
							<svg class="h-3.5 w-3.5 text-primary-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
								<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
							</svg>
						</span>
						<p class="text-1rem font-medium text-neutral-900">
							<?php echo esc_html( $highlight['text'] ?? '' ); ?>
						</p>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $highlights ) && is_array( $highlights ) ) : ?>
			<hr class="my-10 border-primary-200">
		<?php endif; ?>

		<?php if ( $pdf_label ) : ?>
			<p class="mb-4 text-neutral-900 text-xl cyan-text">
				<?php echo esc_html( $pdf_label ); ?>
			</p>
		<?php endif; ?>

		<?php if ( ! empty( $case_studies ) && is_array( $case_studies ) ) : ?>
			<div class="grid gap-8 md:grid-cols-3"<?php echo threeddx_reveal_group( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

				<?php foreach ( $case_studies as $case_study ) : ?>
					<article class="flex flex-col rounded-[1.75rem] border border-primary-100 bg-white p-8 text-left"<?php echo threeddx_card_outline( '#F2701D', '#CE5B17' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

						<?php if ( ! empty( $case_study['icon']['url'] ) ) : ?>
							<span class="mb-4 flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-2xl border-2 border-neutral-100 icon-padding">
								<img
									src="<?php echo esc_url( $case_study['icon']['url'] ); ?>"
									alt="<?php echo esc_attr( $case_study['icon']['alt'] ?? '' ); ?>"
									class="object-contain"
									loading="lazy"
								>
							</span>
						<?php endif; ?>

						<?php if ( ! empty( $case_study['title'] ) ) : ?>
							<h3 class="mb-3 text-lg font-bold text-neutral-900">
								<?php echo esc_html( $case_study['title'] ); ?>
							</h3>
						<?php endif; ?>

						<?php if ( ! empty( $case_study['description'] ) ) : ?>
							<p class="mb-6 flex-1 text-1rem text-neutral-800 font-medium">
								<?php echo esc_html( $case_study['description'] ); ?>
							</p>
						<?php endif; ?>

						<?php if ( ! empty( $case_study['author_name'] ) ) : ?>
							<div class="mb-6 flex items-center gap-3">
								<?php if ( ! empty( $case_study['author_avatar']['url'] ) ) : ?>
									<img
										src="<?php echo esc_url( $case_study['author_avatar']['url'] ); ?>"
										alt="<?php echo esc_attr( $case_study['author_avatar']['alt'] ?? '' ); ?>"
										class="h-8 w-8 flex-shrink-0 rounded-full object-cover"
										loading="lazy"
									>
								<?php else : ?>
									<span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-secondary-100">
										<svg class="h-4 w-4 text-secondary-500" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
											<path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10Zm0 2c-4.42 0-8 2.24-8 5v1a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-1c0-2.76-3.58-5-8-5Z"/>
										</svg>
									</span>
								<?php endif; ?>

								<div>
									<p class="text-sm font-semibold text-neutral-900">
										<?php echo esc_html( $case_study['author_name'] ); ?>
									</p>
									<?php if ( ! empty( $case_study['author_title'] ) ) : ?>
										<p class="text-xs text-neutral-500 light-auth-name">
											<?php echo esc_html( $case_study['author_title'] ); ?>
										</p>
									<?php endif; ?>
								</div>
							</div>
						<?php endif; ?>

						<?php if ( ! empty( $case_study['button']['url'] ) ) : ?>
							<a
								href="<?php echo esc_url( $case_study['button']['url'] ); ?>"
								target="<?php echo esc_attr( $case_study['button']['target'] ?: '_self' ); ?>"
								class="mt-auto flex items-center justify-center gap-2 rounded-xl bg-secondary-500 px-6 py-3.5 text-sm text-white transition-colors duration-300 hover:bg-secondary-600"
							>
								<?php echo esc_html( $case_study['button']['title'] ?: 'Download' ); ?>
								<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
									<path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0 4-4m-4 4-4-4M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/>
								</svg>
							</a>
						<?php endif; ?>

					</article>
				<?php endforeach; ?>

			</div>
		<?php endif; ?>

	</div>
</section>
<style>
	.descr-text{
		color:#4D4D4D
	}
	.cyan-text{
		color:#032B3C;
		font-weight: 500;
	} .icon-padding{
		padding: 0.3rem;
	}
	.light-auth-name{
		font-weight: 300;
	}
	</style>