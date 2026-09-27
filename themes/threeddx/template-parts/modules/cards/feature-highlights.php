<?php
/**
 * Cards: Feature Highlights layout (cards_feature-highlights).
 *
 * "Why Photogrammetry Matters" — a heading, a stack of icon+title+description
 * feature cards on the left, and a large image on the right that stretches
 * to match the full height of the heading + cards column.
 *
 * @package threeddx
 */

$heading      = get_sub_field( 'heading' );
$image        = get_sub_field( 'image' );
$video        = get_sub_field( 'video' );
$corner_class = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );
$items        = get_sub_field( 'items' );
?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 lg:px-20 font-sans">

	<div class="grid gap-8 lg:grid-cols-2 lg:items-stretch">

		<div class="text-left">

			<?php if ( $heading ) : ?>
				<h2 class="mb-10 max-w-2xl text-3xl font-bold leading-tight text-neutral-700 md:text-5xl">
					<?php echo $heading; ?>
				</h2>
			<?php endif; ?>

			<?php if ( ! empty( $items ) && is_array( $items ) ) : ?>
				<div class="space-y-6"<?php echo threeddx_reveal_group( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<?php foreach ( $items as $item ) : ?>
						<div class="rounded-2xl border border-primary-200 bg-white p-6 mr-4">

							<div class="flex items-start gap-4">
								<?php if ( ! empty( $item['icon']['url'] ) ) : ?>
									<span class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-xl bg-primary-100">
										<img
											src="<?php echo esc_url( $item['icon']['url'] ); ?>"
											alt="<?php echo esc_attr( $item['icon']['alt'] ?? '' ); ?>"
											class="h-10 w-10 object-contain"
											loading="lazy"
										>
									</span>
								<?php endif; ?>

								<div class="min-w-0">
									<?php if ( ! empty( $item['title'] ) ) : ?>
										<p class="mb-2 text-xl font-medium">
											<?php echo wp_kses_post( $item['title'] ); ?>
										</p>
									<?php endif; ?>

									<?php if ( ! empty( $item['description'] ) ) : ?>
										<p class="text-base font-light">
											<?php echo wp_kses_post( $item['description'] ); ?>
										</p>
									<?php endif; ?>
								</div>
							</div>

						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

		</div>

		<?php if ( ! empty( $video['url'] ) ) : ?>
			<div class="h-full min-h-[320px] overflow-hidden bg-neutral-100 lg:min-h-[600px] <?php echo esc_attr( $corner_class ?: 'rounded-[2rem]' ); ?>">
				<video
					class="h-full w-full object-cover"
					autoplay
					muted
					loop
					playsinline
					<?php echo ! empty( $image['url'] ) ? 'poster="' . esc_url( $image['url'] ) . '"' : ''; ?>
				>
					<source src="<?php echo esc_url( $video['url'] ); ?>" type="video/mp4">
				</video>
			</div>
		<?php elseif ( ! empty( $image['url'] ) ) : ?>
			<div class="h-full min-h-[320px] overflow-hidden bg-neutral-100 lg:min-h-[600px] <?php echo esc_attr( $corner_class ?: 'rounded-[2rem]' ); ?>">
				<img
					src="<?php echo esc_url( $image['url'] ); ?>"
					alt="<?php echo esc_attr( $image['alt'] ?? '' ); ?>"
					class="h-full w-full object-cover"
					loading="lazy"
				>
			</div>
		<?php endif; ?>

	</div>

</section>

<style>
	.mr-4{
		margin-right: 4rem;
	}
	.font-light{
		font-weight: 300;
		color:#666666 !important;
	}
	</style>
