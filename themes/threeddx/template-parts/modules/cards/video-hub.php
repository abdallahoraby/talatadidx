<?php
/**
 * Cards: Video Hub layout (cards_video-hub).
 *
 * "Learn More about the 3DDX Full Restorative Journey" — a heading, one
 * large player, and a grid of smaller video cards, each with a duration badge,
 * an optional "Featured" badge, and a play-button overlay.
 *
 * Each card carries its own video link (YouTube, Vimeo or a direct video
 * file). The large player starts on the first card's video and switches to
 * whichever card is clicked; src/js/components/video-hub.js builds the player.
 * Without JavaScript, or for a link it can't embed, a card just opens its link
 * in a new tab. The "Featured Video" poster/link is only used when no card has
 * a link to play.
 *
 * @package threeddx
 */

$heading         = get_sub_field( 'heading' );
$featured_poster = get_sub_field( 'featured_poster' );
$featured_link   = get_sub_field( 'featured_link' );
$corner_class    = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );
$videos          = get_sub_field( 'videos' );
$hub_id          = wp_unique_id( 'video-hub-' );

// The large player's poster until a video loads: the featured image, else the
// first card's thumbnail.
$stage_poster = ! empty( $featured_poster['url'] ) ? $featured_poster : null;

if ( ! $stage_poster && ! empty( $videos[0]['thumbnail']['url'] ) ) {
	$stage_poster = $videos[0]['thumbnail'];
}

$play_button = '<span class="flex h-16 w-16 items-center justify-center rounded-full bg-white/90 shadow-lg transition-transform duration-300 group-hover:scale-105">
	<svg class="ml-1 h-6 w-6 text-primary-500" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
</span>';
?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 lg:px-20 font-sans" data-video-hub>

	<?php if ( $heading ) : ?>
		<h2 class="mb-8 text-3xl font-bold leading-tight text-neutral-700 md:text-5xl">
			<?php echo $heading; ?>
		</h2>
	<?php endif; ?>

	<?php if ( $stage_poster ) : ?>
		<div
			id="<?php echo esc_attr( $hub_id ); ?>-stage"
			data-video-stage
			class="group relative mx-auto mb-10 flex aspect-video items-center justify-center overflow-hidden bg-neutral-100 <?php echo esc_attr( $corner_class ?: 'rounded-[2rem]' ); ?>"
		>
			<!-- <img
				src="<?php echo esc_url( $stage_poster['url'] ); ?>"
				alt="<?php echo esc_attr( $stage_poster['alt'] ?? '' ); ?>"
				class="absolute inset-0 h-full w-full"
				loading="lazy"
				data-video-poster
			> -->
			<a
				data-video-play
				<?php if ( $featured_link ) : ?>
					href="<?php echo esc_url( $featured_link ); ?>"
					target="_blank"
					rel="noopener noreferrer"
				<?php else : ?>
					href="#"
					tabindex="-1"
					aria-disabled="true"
				<?php endif; ?>
				aria-label="<?php echo esc_attr( sprintf( /* translators: %s: video heading */ __( 'Play video: %s', 'threeddx' ), wp_strip_all_tags( (string) $heading ) ) ); ?>"
				class="absolute inset-0 flex items-center justify-center"
			>
				<?php echo $play_button; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		</div>
		<p class="sr-only" role="status" data-video-status></p>
	<?php endif; ?>

	<?php if ( ! empty( $videos ) && is_array( $videos ) ) : ?>
		<div class="grid gap-8 md:grid-cols-3"<?php echo threeddx_reveal_group( 'card', '', 'face' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

			<?php foreach ( $videos as $video ) : ?>
				<article class="text-left">

					<a
						data-video-item
						data-outline-face
						data-video-title="<?php echo esc_attr( ! empty( $video['title'] ) ? $video['title'] : '' ); ?>"
						<?php if ( ! empty( $video['thumbnail']['url'] ) ) : ?>
							data-video-poster="<?php echo esc_url( $video['thumbnail']['url'] ); ?>"
						<?php endif; ?>
						aria-label="<?php echo esc_attr( sprintf( /* translators: %s: video title */ __( 'Play video: %s', 'threeddx' ), ! empty( $video['title'] ) ? $video['title'] : __( 'video', 'threeddx' ) ) ); ?>"
						<?php if ( ! empty( $video['link'] ) ) : ?>
							href="<?php echo esc_url( $video['link'] ); ?>"
							target="_blank"
							rel="noopener noreferrer"
						<?php else : ?>
							href="#"
							tabindex="-1"
							aria-disabled="true"
						<?php endif; ?>
						class="group relative flex aspect-video items-center justify-center overflow-hidden rounded-3xl bg-neutral-900"
					>
						<?php if ( ! empty( $video['thumbnail']['url'] ) ) : ?>
							<img
								src="<?php echo esc_url( $video['thumbnail']['url'] ); ?>"
								alt="<?php echo esc_attr( $video['thumbnail']['alt'] ?? '' ); ?>"
								class="absolute inset-0 h-full w-full object-cover rounded-2xl"
								loading="lazy"
							>
						<?php endif; ?>

						<?php if ( ! empty( $video['duration_label'] ) ) : ?>
							<span class="absolute left-3 top-3 rounded-full bg-neutral-200 px-3 py-1 text-xs ">
								<?php echo esc_html( $video['duration_label'] ); ?>
							</span>
						<?php endif; ?>

						<?php if ( ! empty( $video['is_featured'] ) ) : ?>
							<span class="absolute right-3 top-3 rounded-full bg-secondary-500 px-3 py-1 text-xs font-semibold text-white">
								Featured
							</span>
						<?php endif; ?>

						<span class="vh-play flex h-12 w-12 items-center justify-center rounded-full bg-white/90 shadow-lg transition-transform duration-300 group-hover:scale-105">
							<svg class="ml-0.5 h-4 w-4 text-primary-500" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
						</span>

						<?php // Shown instead of the play button while this card is the one in the large player. ?>
						<span class="vh-now absolute bottom-3 left-3 items-center gap-2 rounded-full bg-primary-500 px-3 py-1 text-xs font-semibold text-white">
							<svg class="h-3 w-3" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
							<?php esc_html_e( 'Now playing', 'threeddx' ); ?>
						</span>
					</a>

					<?php if ( ! empty( $video['title'] ) ) : ?>
						<p class="mt-4 text-xl text-neutral-900 font-medium">
							<?php echo esc_html( $video['title'] ); ?>
						</p>
					<?php endif; ?>

				</article>
			<?php endforeach; ?>

		</div>
	<?php endif; ?>

</section>
