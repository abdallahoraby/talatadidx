<?php
/**
 * ACF Layout Name: workflow_cards
 * Workflow : Cards with Image layout (layout_workflow_cards).
 *
 * @package threeddx
 */
	 echo "HELLOOOOO"; 
$badge            = get_sub_field( 'badge_workflow' );
$heading          = get_sub_field( 'heading_workflow' );
$subheading       = get_sub_field( 'subheading_workflow' );
$description      = get_sub_field( 'description_workflow' );
$background_image = get_sub_field( 'background_image_workflow' );
$cards            = get_sub_field( 'cards_workflow' );

// $background_style = '';
// if ( ! empty( $background_image['url'] ) ) {
// 	$background_style = sprintf(
// 		' style="background-image:url(%s)"',
// 		esc_url( $background_image['url'] )
// 	);
// }

// $themes = array(
// 	'primary'   => array(
// 		'title'  => 'text-primary-400',
// 		'icon'   => 'text-primary-400',
// 		'button' => 'border-primary-400 hover:bg-primary-400',
// 	),
// 	'secondary' => array(
// 		'title'  => 'text-secondary-400',
// 		'icon'   => 'text-secondary-400',
// 		'button' => 'border-secondary-400 hover:bg-secondary-400',
// 	),
// 	'success'   => array(
// 		'title'  => 'text-green-400',
// 		'icon'   => 'text-green-400',
// 		'button' => 'border-green-400 hover:bg-green-400',
// 	),
// 	'purple'    => array(
// 		'title'  => 'text-purple-400',
// 		'icon'   => 'text-purple-400',
// 		'button' => 'border-purple-400 hover:bg-purple-400',
// 	),
// );
?>

<section class="relative overflow-hidden bg-primary-950 py-20">
HELOOOOOO
	<div class="absolute inset-0 bg-primary-950/80">
		NEXT
	</div>

	<div class="relative z-10 mx-auto max-w-7xl px-6">

		<?php if ( $badge || $heading || $subheading || $description ) : ?>
			<div class="mx-auto mb-16 max-w-3xl text-center">

				<?php if ( $badge ) : ?>
					<span class="inline-flex rounded-full border border-white/20 bg-white/10 px-4 py-2 text-caption text-white">
						<?php echo esc_html( $badge ); ?>
					</span>
				<?php endif; ?>

				<?php if ( $heading ) : ?>
					<h2 class="mt-6 font-display text-display-30 uppercase text-white">
						<?php echo esc_html( $heading ); ?>
					</h2>
				<?php endif; ?>

				<?php if ( $subheading ) : ?>
					<p class="mt-4 text-xl text-white/80">
						<?php echo esc_html( $subheading ); ?>
					</p>
				<?php endif; ?>

				<?php if ( $description ) : ?>
					<div class="mx-auto mt-6 max-w-2xl text-white/70">
						<?php echo wp_kses_post( $description ); ?>
					</div>
				<?php endif; ?>

			</div>
		<?php endif; ?>

		<?php if ( ! empty( $cards ) && is_array( $cards ) ) : ?>

			<div class="grid gap-8 lg:grid-cols-2">

				<?php foreach ( $cards as $card ) : ?>
					<?php 
						$card_theme_key = $card['theme'] ?? 'primary';
						$theme          = $themes[ $card_theme_key ] ?? $themes['primary'];
					?>

					<article class="flex h-full flex-col rounded-[32px] bg-[#0F4C63] p-8 shadow-xl">

						<?php if ( ! empty( $card['image']['url'] ) ) : ?>
							<img
								src="<?php echo esc_url( $card['image']['url'] ); ?>"
								alt="<?php echo esc_attr( $card['image']['alt'] ?? '' ); ?>"
								class="mb-8 h-64 w-full rounded-2xl object-cover"
							>
						<?php endif; ?>

						<div class="flex-1">
							<?php if ( ! empty( $card['product_name'] ) ) : ?>
								<h3 class="font-display text-4xl uppercase <?php echo esc_attr( $theme['title'] ); ?>">
									<?php echo esc_html( $card['product_name'] ); ?>
								</h3>
							<?php endif; ?>

							<?php if ( ! empty( $card['workflow_title'] ) ) : ?>
								<p class="mt-2 text-xl font-semibold text-white">
									<?php echo esc_html( $card['workflow_title'] ); ?>
								</p>
							<?php endif; ?>

							<?php if ( ! empty( $card['description'] ) ) : ?>
								<div class="mt-6 text-white/70">
									<?php echo wp_kses_post( $card['description'] ); ?>
								</div>
							<?php endif; ?>

							<?php if ( ! empty( $card['sections'] ) && is_array( $card['sections'] ) ) : ?>

								<div class="mt-8 space-y-8">

									<?php foreach ( $card['sections'] as $section ) : ?>

										<div>
											<?php if ( ! empty( $section['heading'] ) ) : ?>
												<h4 class="mb-4 text-lg font-semibold text-white">
													<?php echo esc_html( $section['heading'] ); ?>
												</h4>
											<?php endif; ?>

											<?php if ( ! empty( $section['points'] ) && is_array( $section['points'] ) ) : ?>

												<ul class="space-y-4">

													<?php foreach ( $section['points'] as $point ) : ?>

														<li class="flex gap-3">

															<svg
																class="mt-1 h-5 w-5 flex-none <?php echo esc_attr( $theme['icon'] ); ?>"
																viewBox="0 0 24 24"
																fill="none"
																stroke="currentColor"
																stroke-width="2">

																<path
																	stroke-linecap="round"
																	stroke-linejoin="round"
																	d="M5 13l4 4L19 7"/>

															</svg>

															<span class="text-white/80">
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

						<?php if ( ! empty( $card['button']['url'] ) ) : ?>

							<a
								href="<?php echo esc_url( $card['button']['url'] ); ?>"
								target="<?php echo esc_attr( $card['button']['target'] ?? '_self' ); ?>"
								class="mt-8 inline-flex items-center justify-center rounded-xl border px-6 py-4 text-white transition <?php echo esc_attr( $theme['button'] ); ?>"
							>
								<?php echo esc_html( $card['button']['title'] ?? 'Learn More' ); ?>
								<span class="ml-2">→</span>
							</a>

						<?php endif; ?>

					</article>

				<?php endforeach; ?>

			</div>

		<?php endif; ?>

	</div>

</section>