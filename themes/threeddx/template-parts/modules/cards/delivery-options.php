<?php
/**
 * Cards: Delivery Options layout (cards_delivery-options).
 *
 * "Choose Digital or Physical Production" — a badge + heading intro,
 * two side-by-side themed comparison cards (icon, description, checklist),
 * followed by a full-width photo.
 *
 * @package threeddx
 */

$badge        = get_sub_field( 'badge' );
$heading      = get_sub_field( 'heading' );
$cards        = get_sub_field( 'cards' );
$bottom_image = get_sub_field( 'bottom_image' );
$corner_class = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );

$themes = array(
	'primary'   => array(
		'icon_bg' => 'bg-primary-100',
		'accent'  => 'text-primary-500',
		'check'   => 'bg-primary-500  icon-c-primary',
	),
	'secondary' => array(
		'icon_bg' => 'bg-secondary-100',
		'accent'  => 'text-secondary-500',
		'check'   => 'bg-secondary-500 icon-c-secondary',
	),
);
?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 lg:px-20 font-sans">

	<?php if ( $badge || $heading ) : ?>
		<div class="mx-auto mb-12 max-w-4xl text-center">

			<?php if ( $badge ) : ?>
				<span class="inline-flex items-center rounded-full border border-primary-200 px-4 py-1.5 text-sm font-medium text-primary-500">
					<?php echo esc_html( $badge ); ?>
				</span>
			<?php endif; ?>

			<?php if ( $heading ) : ?>
				<h2 class="mt-4 text-5xl leading-tight text-neutral-700">
					<?php echo $heading; ?>
				</h2>
			<?php endif; ?>

		</div>
	<?php endif; ?>

	<?php if ( ! empty( $cards ) && is_array( $cards ) ) : ?>

		<div class="grid gap-10 text-left md:grid-cols-2"<?php echo threeddx_reveal_group( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

			<?php foreach ( $cards as $index => $card ) :
				$theme_key = $card['theme'] ?? 'primary';
				$theme     = $themes[ $theme_key ] ?? $themes['primary'];
			?>

				<article class="rounded-[2rem] border-neutral-200 bg-white p-8 shadow-[0_0_12px_0_rgba(0,0,0,0.12)]"<?php echo 0 === $index ? threeddx_card_outline( '#F2701D', '#CE5B17' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

					<div class="flex items-center gap-4">
						<?php if ( ! empty( $card['icon']['url'] ) ) : ?>
							<span class="flex h-12 w-12 max-w flex-shrink-0 items-center justify-center rounded-2xl <?php echo esc_attr( $theme['icon_bg'] ); ?>">
								<img
									src="<?php echo esc_url( $card['icon']['url'] ); ?>"
									alt="<?php echo esc_attr( $card['icon']['alt'] ?? '' ); ?>"
									class="rounded-2xl object-contain"
									loading="lazy"
								>
							</span>
						<?php endif; ?>

						<?php if ( ! empty( $card['title'] ) ) : ?>
							<span class="text-xl text-neutral-900">
								<?php echo esc_html( $card['title'] ); ?>
							</span>
						<?php endif; ?>
					</div>

					<?php if ( ! empty( $card['description'] ) ) : ?>
						<p class="mt-4 text-neutral-600 max-w">
							<?php echo esc_html( $card['description'] ); ?>
						</p>
					<?php endif; ?>

					<?php if ( ! empty( $card['list_heading'] ) ) : ?>
						<p class="mt-6 font-semibold <?php echo esc_attr( $theme['accent'] ); ?>">
							<?php echo esc_html( $card['list_heading'] ); ?>
						</p>
					<?php endif; ?>

					<?php if ( ! empty( $card['points'] ) && is_array( $card['points'] ) ) : ?>
						<ul class="mt-3 space-y-3"<?php echo threeddx_reveal_group( 'point' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
							<?php foreach ( $card['points'] as $point ) : ?>
								<li class="flex items-center gap-3">

																									<span class="mt-0.5 flex h-5 w-5 flex-none items-center justify-center rounded-full <?php echo esc_attr( $theme['check'] ); ?>">
																	<svg
																		class="h-3 w-3 <?php echo esc_attr( $theme['accent'] ); ?>"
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
									<span class="text-neutral-800 font-w">
										<?php echo esc_html( $point['text'] ?? '' ); ?>
									</span>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>

				</article>

			<?php endforeach; ?>

		</div>

	<?php endif; ?>

	<?php if ( ! empty( $bottom_image['url'] ) ) : ?>
		<div class="mt-10 overflow-hidden bg-neutral-100 <?php echo esc_attr( $corner_class ?: 'rounded-[2rem]' ); ?>">
			<img
				src="<?php echo esc_url( $bottom_image['url'] ); ?>"
				alt="<?php echo esc_attr( ! empty( $bottom_image['alt'] ) ? $bottom_image['alt'] : wp_strip_all_tags( (string) $heading ) ); ?>"
				class="h-[320px] w-full object-cover md:h-[420px]"
				loading="lazy"
			>
		</div>
	<?php endif; ?>

</section>

<style>

.max-w{
	    max-width: 30rem;
		    padding: 0.3rem;
}.icon-c-primary{
		background-color: #00A1D52E;
	} .icon-c-secondary{
		background-color: #F2701D2E;
	} .font-w{
		    font-weight: 500;
	}

</style>
