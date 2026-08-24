<?php
/**
 * Cards: Video Hub layout (cards_video-hub).
 *
 * "Learn More about the 3DDX Full Restorative Journey" — a heading, one
 * large featured video, and a grid of smaller video cards, each with a
 * duration badge, an optional "Featured" badge, and a play-button overlay.
 *
 * @package threeddx
 */

$heading         = get_sub_field( 'heading' );
$featured_poster = get_sub_field( 'featured_poster' );
$featured_link   = get_sub_field( 'featured_link' );
$corner_class    = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );
$videos          = get_sub_field( 'videos' );

$play_button = '<span class="flex h-16 w-16 items-center justify-center rounded-full bg-white/90 shadow-lg transition-transform duration-300 group-hover:scale-105">
	<svg class="ml-1 h-6 w-6 text-primary-500" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
</span>';
?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 lg:px-16 py-16 font-sans">

	<?php if ( $heading ) : ?>
		<h2 class="mb-8 text-3xl font-bold leading-tight text-neutral-900 md:text-5xl text-center">
			<?php echo $heading; ?>
		</h2>
	<?php endif; ?>

	<?php if ( ! empty( $featured_poster['url'] ) ) : ?>
		<a
			<?php if ( $featured_link ) : ?>
				href="<?php echo esc_url( $featured_link ); ?>"
				target="_blank"
				rel="noopener noreferrer"
			<?php else : ?>
				href="#"
				tabindex="-1"
				aria-disabled="true"
			<?php endif; ?>
			class="group relative mb-10 flex aspect-video items-center justify-center overflow-hidden bg-neutral-100 <?php echo esc_attr( $corner_class ?: 'rounded-[2rem]' ); ?>"
		>
			<img
				src="<?php echo esc_url( $featured_poster['url'] ); ?>"
				alt="<?php echo esc_attr( $featured_poster['alt'] ?? '' ); ?>"
				class="absolute inset-0 h-full w-full object-cover"
				loading="lazy"
			>
			<?php echo $play_button; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</a>
	<?php endif; ?>

	<?php if ( ! empty( $videos ) && is_array( $videos ) ) : ?>
		<div class="grid gap-6 md:grid-cols-3">

			<?php foreach ( $videos as $video ) : ?>
				<article class="text-left">

					<a
						<?php if ( ! empty( $video['link'] ) ) : ?>
							href="<?php echo esc_url( $video['link'] ); ?>"
							target="_blank"
							rel="noopener noreferrer"
						<?php else : ?>
							href="#"
							tabindex="-1"
							aria-disabled="true"
						<?php endif; ?>
						class="group relative flex aspect-video items-center justify-center overflow-hidden rounded-2xl bg-neutral-900"
					>
						<?php if ( ! empty( $video['thumbnail']['url'] ) ) : ?>
							<img
								src="<?php echo esc_url( $video['thumbnail']['url'] ); ?>"
								alt="<?php echo esc_attr( $video['thumbnail']['alt'] ?? '' ); ?>"
								class="absolute inset-0 h-full w-full object-cover"
								loading="lazy"
							>
						<?php endif; ?>

						<?php if ( ! empty( $video['duration_label'] ) ) : ?>
							<span class="absolute left-3 top-3 rounded-full bg-black/60 px-3 py-1 text-xs font-semibold text-white">
								<?php echo esc_html( $video['duration_label'] ); ?>
							</span>
						<?php endif; ?>

						<?php if ( ! empty( $video['is_featured'] ) ) : ?>
							<span class="absolute right-3 top-3 rounded-full bg-secondary-500 px-3 py-1 text-xs font-semibold text-white">
								Featured
							</span>
						<?php endif; ?>

						<span class="flex h-12 w-12 items-center justify-center rounded-full bg-white/90 shadow-lg transition-transform duration-300 group-hover:scale-105">
							<svg class="ml-0.5 h-4 w-4 text-primary-500" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
						</span>
					</a>

					<?php if ( ! empty( $video['title'] ) ) : ?>
						<p class="mt-4 font-semibold text-neutral-900">
							<?php echo esc_html( $video['title'] ); ?>
						</p>
					<?php endif; ?>

				</article>
			<?php endforeach; ?>

		</div>
	<?php endif; ?>

</section>
