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

$play_button = '<span class="flex h-[68px] w-[70px] items-center justify-center rounded-[20px] bg-primary-100 shadow-[3px_2px_15px_rgba(0,0,0,0.06)] transition-transform duration-300 group-hover:scale-105">
	<svg class="h-6 w-6 text-primary-800" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 4.98963C5 4.01846 5 3.53288 5.20249 3.26521C5.37889 3.03202 5.64852 2.88772 5.9404 2.8703C6.27544 2.85029 6.67946 3.11964 7.48752 3.65835L18.0031 10.6687C18.6708 11.1138 19.0046 11.3364 19.1209 11.6169C19.2227 11.8622 19.2227 12.1378 19.1209 12.3831C19.0046 12.6636 18.6708 12.8862 18.0031 13.3313L7.48752 20.3417C6.67946 20.8804 6.27544 21.1497 5.9404 21.1297C5.64852 21.1123 5.37889 20.968 5.20249 20.7348C5 20.4671 5 19.9815 5 19.0104V4.98963Z"/></svg>
</span>';
?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 xl:px-20 font-sans" data-video-hub>

	<?php if ( $heading ) : ?>
		<h2 class="mb-10 text-3xl font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[48px]">
			<?php echo $heading; ?>
		</h2>
	<?php endif; ?>

	<?php if ( $stage_poster ) : ?>
		<div
			id="<?php echo esc_attr( $hub_id ); ?>-stage"
			data-video-stage
			class="group relative mx-auto mb-10 flex aspect-video items-center justify-center overflow-hidden bg-neutral-100 lg:mb-16 xl:aspect-auto xl:h-[602px] <?php echo esc_attr( $corner_class ?: 'rounded-[32px]' ); ?>"
		>
			<?php // Nothing plays until the visitor clicks play: the stage shows this thumbnail (swapped to the current card's by video-hub.js) until then. ?>
			<img
				src="<?php echo esc_url( $stage_poster['url'] ); ?>"
				alt="<?php echo esc_attr( $stage_poster['alt'] ?? '' ); ?>"
				class="absolute inset-0 h-full w-full object-cover"
				loading="lazy"
				data-video-poster
			>
			<div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-transparent to-black/40 mix-blend-multiply" aria-hidden="true"></div>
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
		<div class="grid gap-8 md:grid-cols-3 lg:gap-[30px]"<?php echo threeddx_reveal_group( 'card', '', 'face' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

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
						<?php // Batch 1 Figma (8630:9782): 406x343 cards, so upload thumbnails at that shape (812x686) to show them whole; object-cover crops any other shape instead of stretching it. ?>
						class="group relative flex aspect-[406/343] items-center justify-center overflow-hidden rounded-[32px] bg-neutral-900"
					>
						<?php if ( ! empty( $video['thumbnail']['url'] ) ) : ?>
							<img
								src="<?php echo esc_url( $video['thumbnail']['url'] ); ?>"
								alt="<?php echo esc_attr( $video['thumbnail']['alt'] ?? '' ); ?>"
								class="absolute inset-0 h-full w-full object-cover"
								loading="lazy"
							>
						<?php endif; ?>
						<span class="absolute inset-0 bg-black/25" aria-hidden="true"></span>

						<?php // The video's real YouTube length; the typed label only when YouTube can't be read. Figma pill: Sora 12 / 23, +0.6px. ?>
						<?php $duration_label = threeddx_youtube_duration( $video['link'] ?? '' ) ?: ( $video['duration_label'] ?? '' ); ?>
						<?php if ( $duration_label ) : ?>
							<span class="absolute left-3 top-3 rounded-[15px] bg-white/50 px-[15px] py-px font-['Sora',Inter,sans-serif] text-[12px] uppercase leading-[23px] tracking-[0.6px] text-[#031B4E] min-[1024px]:left-[23px] min-[1024px]:top-[21px]">
								<?php echo esc_html( $duration_label ); ?>
							</span>
						<?php endif; ?>

						<?php if ( ! empty( $video['is_featured'] ) ) : ?>
							<span class="absolute right-3 top-3 flex h-7 items-center rounded-[15px] bg-secondary-500/60 px-3 text-[14px] font-medium leading-[1.4] text-neutral-50 min-[1024px]:right-[23px] min-[1024px]:top-[21px] min-[1024px]:px-5">
								Featured
							</span>
						<?php endif; ?>

						<span class="vh-play relative flex h-[70px] w-[70px] items-center justify-center rounded-[20px] bg-primary-200 transition-transform duration-300 group-hover:scale-105">
							<svg class="h-6 w-6 text-primary-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 4.98963C5 4.01846 5 3.53288 5.20249 3.26521C5.37889 3.03202 5.64852 2.88772 5.9404 2.8703C6.27544 2.85029 6.67946 3.11964 7.48752 3.65835L18.0031 10.6687C18.6708 11.1138 19.0046 11.3364 19.1209 11.6169C19.2227 11.8622 19.2227 12.1378 19.1209 12.3831C19.0046 12.6636 18.6708 12.8862 18.0031 13.3313L7.48752 20.3417C6.67946 20.8804 6.27544 21.1497 5.9404 21.1297C5.64852 21.1123 5.37889 20.968 5.20249 20.7348C5 20.4671 5 19.9815 5 19.0104V4.98963Z"/></svg>
						</span>

						<?php // Shown instead of the play button while this card is the one in the large player. ?>
						<span class="vh-now absolute bottom-3 left-3 items-center gap-2 rounded-full bg-primary-500 px-3 py-1 text-xs font-semibold text-white">
							<svg class="h-3 w-3" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
							<?php esc_html_e( 'Now playing', 'threeddx' ); ?>
						</span>
					</a>

					<?php if ( ! empty( $video['title'] ) ) : ?>
						<p class="mt-4 text-[18px] font-medium leading-[1.4] text-[#031B4E] md:text-xl">
							<?php echo esc_html( $video['title'] ); ?>
						</p>
					<?php endif; ?>

				</article>
			<?php endforeach; ?>

		</div>
	<?php endif; ?>

</section>
