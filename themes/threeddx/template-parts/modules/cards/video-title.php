<?php
/**
 * Cards: Video with Title layout (cards_video-title).
 *
 * An optional badge + title, an optional labeled checklist of points, above
 * a self-hosted, autoplaying video -- or, when "Media Type" is "Video link",
 * a poster with a play button that plays a YouTube / Vimeo / video-file link in
 * place (see src/js/components/video-showcase.js) -- or, when it is "Image with
 * link", a still image that opens its link in a new tab. When points are
 * set, the "Video Layout" field chooses whether the media sits beside the
 * points (stretched to match that column's height) or full width underneath
 * them; with no points, the media is always full width.
 *
 * @package threeddx
 */

$badge        = get_sub_field( 'badge' );
$title        = get_sub_field( 'title' );
$subtitle     = get_sub_field( 'subtitle' );
$points_label = get_sub_field( 'points_label' );
$points       = get_sub_field( 'points' );
$video        = get_sub_field( 'video' );
$video_link   = get_sub_field( 'video_link' );
$video_poster = get_sub_field( 'video_poster' );
$video_layout = get_sub_field( 'video_layout' );
$media_type   = get_sub_field( 'media_type' );
$image        = get_sub_field( 'image' );
$image_link   = get_sub_field( 'image_link' );
$corner_class = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );
$figma        = (bool) get_sub_field( 'figma_style' );
$duration     = get_sub_field( 'duration' );
// The pill shows the linked YouTube video's real length; a typed one is used only when YouTube can't be read.
$poster_cover = (bool) get_sub_field( 'poster_cover' );
$has_points  = ! empty( $points ) && is_array( $points );
$video_beside = $has_points && 'full_width' !== $video_layout;

$text_block = '';
ob_start();
?>
	<?php if ( $figma ) : ?>
		<?php // Figma Style (Final Restorations 2846:24496 / 4877:12502): standard pill, 16px to a 48/1.2 heading, 40px to a check list (rows 8px apart, a 20px cyan 18% chip in a 28px row box, 12px to #1A1A1A text). Above a full-width video (Temporary Restorations 2846:24068) the list sits 24px below the heading, under an optional cyan label 8px above it. ?>
		<div class="flex flex-col <?php echo $video_beside ? 'gap-10' : 'gap-6'; ?>">
			<?php if ( $badge || $title || $subtitle ) : ?>
				<div class="flex flex-col items-start gap-4">
					<?php if ( $badge ) : ?>
						<span class="inline-flex items-center rounded-[40px] border border-primary-500/30 px-3 py-2 text-base font-medium leading-[1.4] tracking-[-0.16px] text-primary-500">
							<?php echo esc_html( $badge ); ?>
						</span>
					<?php endif; ?>
					<?php if ( $title ) : ?>
						<h2 class="text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[40px] xl:text-[48px]">
							<?php echo nl2br( wp_kses_post( trim( $title ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</h2>
					<?php endif; ?>
					<?php if ( $subtitle ) : ?>
						<?php // Implant-Supported (Figma 7518:40838): a medium 20px #4D4D4D line 16px under the heading. ?>
						<p class="text-lg font-medium leading-[1.4] text-[#4D4D4D] md:text-xl"><?php echo esc_html( $subtitle ); ?></p>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<?php if ( $has_points ) : ?>
				<div class="flex flex-col gap-2">
				<?php if ( $points_label ) : ?>
					<p class="text-base font-medium leading-[1.4] tracking-[-0.16px] text-primary-500"><?php echo esc_html( $points_label ); ?></p>
				<?php endif; ?>
				<ul class="flex flex-col gap-2"<?php echo threeddx_reveal_group( 'point' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<?php foreach ( $points as $point ) : ?>
						<li class="flex gap-3">
							<span class="flex h-7 flex-none items-center">
								<span class="flex h-5 w-5 items-center justify-center rounded-[10px] bg-primary-500/[0.18] text-primary-500">
									<svg class="h-3 w-3" viewBox="0 0 12 12" fill="none" aria-hidden="true"><path d="M10 3 4.5 8.5 2 6" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
								</span>
							</span>
							<span class="flex min-h-7 items-center text-base font-medium leading-[1.4] tracking-[-0.16px] text-[#1A1A1A]">
								<?php echo esc_html( $point['text'] ?? '' ); ?>
							</span>
						</li>
					<?php endforeach; ?>
				</ul>
				</div>
			<?php endif; ?>
		</div>
	<?php else : ?>
	<?php if ( $badge ) : ?>
		<span class="mb-4 inline-flex items-center rounded-full border border-primary-200 px-4 py-1.5 text-sm font-medium text-primary-500">
			<?php echo esc_html( $badge ); ?>
		</span>
	<?php endif; ?>

	<?php if ( $title ) : ?>
		<h2 class="mb-8 text-3xl font-bold leading-tight text-neutral-700 md:text-5xl">
			<?php echo nl2br( wp_kses_post( $title ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</h2>
	<?php endif; ?>

	<?php if ( $points_label ) : ?>
		<p class="mb-4 font-semibold text-primary-500">
			<?php echo esc_html( $points_label ); ?>
		</p>
	<?php endif; ?>

	<?php if ( $has_points ) : ?>
		<ul class="space-y-3"<?php echo threeddx_reveal_group( 'point' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php foreach ( $points as $point ) : ?>
				<li class="flex items-center gap-3">
					<span class="flex h-6 w-6 flex-none items-center justify-center rounded-full bg-primary-100">
						<svg class="h-3.5 w-3.5 text-primary-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
							<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
						</svg>
					</span>
					<span class="text-neutral-700 font-medium">
						<?php echo esc_html( $point['text'] ?? '' ); ?>
					</span>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
	<?php endif; ?>
<?php
$text_block = ob_get_clean();

$video_block = '';

// Rows saved before "Media Type" existed have no value and stay video.
if ( 'image' === $media_type ) {
	if ( ! empty( $image['url'] ) ) {
		$has_link    = ! empty( $image_link['url'] );
		$image_alt   = ! empty( $image['alt'] ) ? $image['alt'] : ( ! empty( $image_link['title'] ) ? $image_link['title'] : wp_strip_all_tags( (string) $title ) );
		$link_label  = ! empty( $image_link['title'] ) ? $image_link['title'] : $image_alt;
		$frame_class = 'overflow-hidden bg-neutral-100 ' . ( $corner_class ?: 'rounded-[2rem]' ) . ( $video_beside ? ' h-full min-h-[280px]' : '' );
		// Full width: the image keeps its own shape (nothing cropped). Beside the points it fills the column height.
		$image_class = $video_beside ? 'h-full w-full object-cover' : 'block h-auto w-full';

		ob_start();
		?>
			<?php if ( $has_link ) : ?>
				<a
					href="<?php echo esc_url( $image_link['url'] ); ?>"
					target="_blank"
					rel="noopener noreferrer"
					aria-label="<?php echo esc_attr( sprintf( /* translators: %s: link label */ __( '%s (opens in a new tab)', 'threeddx' ), $link_label ) ); ?>"
					class="group relative block <?php echo esc_attr( $frame_class ); ?>"
				>
			<?php else : ?>
				<div class="<?php echo esc_attr( $frame_class ); ?>">
			<?php endif; ?>
				<img
					src="<?php echo esc_url( $image['url'] ); ?>"
					alt="<?php echo esc_attr( $image_alt ); ?>"
					width="<?php echo esc_attr( $image['width'] ?? '' ); ?>"
					height="<?php echo esc_attr( $image['height'] ?? '' ); ?>"
					class="<?php echo esc_attr( $image_class ); ?>"
					loading="lazy"
				>
				<?php if ( $has_link ) : ?>
					<span class="pointer-events-none absolute bottom-4 right-4 flex h-11 w-11 items-center justify-center rounded-full bg-white/90 text-primary-500 shadow-lg transition-transform duration-300 group-hover:scale-105" aria-hidden="true">
						<span class="h-4 w-4"><?php echo threeddx_icon( 'arrow-diagonal' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					</span>
				<?php endif; ?>
			<?php echo $has_link ? '</a>' : '</div>'; ?>
		<?php
		$video_block = ob_get_clean();
	}
} elseif ( 'embed' === $media_type ) {
	if ( ! empty( $video_link ) ) {
		$embed_title = wp_strip_all_tags( (string) $title );
		$stage_class = 'group relative mx-auto h-full min-h-[280px] overflow-hidden bg-neutral-900 ' . ( $corner_class ?: 'rounded-[2rem]' ) . ( $video_beside ? '' : ' aspect-video' );
		if ( $figma ) {
			// Figma 4877:12502: a 1280x602 card, 32px radius; the poster is 112.06% tall from the top (cropped at the bottom) under the shared thumbnail overlay.
			$stage_class = 'group relative isolate w-full overflow-hidden rounded-[32px] bg-neutral-900 aspect-[1280/602] min-h-[220px]';
		}

		// The temporary restoration order tutorial has no duration badge.
		if ( is_page( 'implant-supported-restorations' ) && false !== strpos( $video_link, 'g5YlqmP0ogA' ) ) {
			$duration = '';
		} elseif ( $figma ) {
			$duration = threeddx_youtube_duration( $video_link ) ?: $duration;
		}

		ob_start();
		?>
			<div data-video-stage data-video-inline data-video-title="<?php echo esc_attr( $embed_title ); ?>" class="<?php echo esc_attr( $stage_class ); ?>">
				<?php if ( ! empty( $video_poster['url'] ) ) : ?>
					<img
						src="<?php echo esc_url( $video_poster['url'] ); ?>"
						alt="<?php echo esc_attr( $video_poster['alt'] ?? '' ); ?>"
						class="<?php echo ( $figma && ! $poster_cover ) ? 'absolute left-0 top-0 h-[112.06%] w-full max-w-none object-cover' : 'absolute inset-0 h-full w-full object-cover'; ?>"
						loading="lazy"
					>
				<?php endif; ?>
				<span class="video-thumbnail-overlay" aria-hidden="true"></span>
				<?php if ( $figma ) : ?>
					<?php if ( $duration ) : ?>
						<span class="pointer-events-none absolute left-5 top-[21px] z-10 inline-flex h-[24.4px] items-center rounded-[32px] bg-white/50 px-[15px] py-px font-['Sora',Inter,sans-serif] text-xs font-normal uppercase leading-[23px] tracking-[0.6px] text-[#031B4E]"><?php echo esc_html( $duration ); ?></span>
					<?php endif; ?>
				<?php endif; ?>
				<?php // Plays in place with JavaScript; without it (or for a link that can't be embedded) this opens the link in a new tab. ?>
				<a
					data-video-play
					href="<?php echo esc_url( $video_link ); ?>"
					target="_blank"
					rel="noopener noreferrer"
					aria-label="<?php echo esc_attr( sprintf( /* translators: %s: video title */ __( 'Play video: %s', 'threeddx' ), $embed_title ? $embed_title : __( 'video', 'threeddx' ) ) ); ?>"
					class="absolute inset-0 flex items-center justify-center"
				>
					<?php if ( $figma ) : ?>
						<span class="flex h-[68.37px] w-[70px] items-center justify-center rounded-[20px] bg-[#BCE7FE] transition-transform duration-300 group-hover:scale-105">
							<svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 4.99c0-.97 0-1.46.2-1.72a1 1 0 0 1 .74-.4c.34-.02.74.25 1.55.79l10.51 7.01c.67.45 1 .67 1.12.95a1 1 0 0 1 0 .76c-.12.28-.45.5-1.12.95L7.49 20.34c-.81.54-1.21.81-1.55.79a1 1 0 0 1-.74-.4C5 20.47 5 19.98 5 19.01V4.99Z" stroke="#188DBA" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
						</span>
					<?php else : ?>
					<span class="flex h-16 w-16 items-center justify-center rounded-full bg-white/90 shadow-lg transition-transform duration-300 group-hover:scale-105">
						<svg class="ml-1 h-6 w-6 text-primary-500" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
					</span>
					<?php endif; ?>
				</a>
			</div>
		<?php
		$video_block = ob_get_clean();
	}
} elseif ( ! empty( $video['url'] ) ) {
	ob_start();
	?>
		<?php // Figma Style beside the points: a 633x528 box with a 32px radius. ?>
		<div class="<?php echo ( $figma && $video_beside ) ? 'aspect-[633/528] w-full overflow-hidden rounded-[32px] bg-neutral-100 xl:aspect-auto xl:h-[528px]' : 'mx-auto h-full max-h-[602px] min-h-[280px] overflow-hidden bg-neutral-100 ' . esc_attr( $corner_class ?: 'rounded-[2rem]' ) . ' ' . ( $video_beside ? '' : 'aspect-video' ); ?>">
			<video
				class="h-full w-full object-cover"
				autoplay
				muted
				loop
				playsinline
				<?php echo threeddx_video_label( $title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php echo ! empty( $video_poster['url'] ) ? 'poster="' . esc_url( $video_poster['url'] ) . '"' : ''; ?>
			>
				<source src="<?php echo esc_url( $video['url'] ); ?>" type="video/mp4">
			</video>
		</div>
	<?php
	$video_block = ob_get_clean();
}
?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 xl:px-20 font-sans<?php echo $figma ? ' [font-optical-sizing:none]' : ''; ?>">

	<?php if ( $video_beside ) : ?>
		<?php // Figma Style: a 577px text column and the 633px media pushed to the row's ends, bottom-aligned (stacked, text first, on phones). ?>
		<div class="<?php echo $figma ? 'grid gap-10 lg:grid-cols-[minmax(0,577fr)_minmax(0,633fr)] lg:items-end lg:gap-[70px]' : 'grid gap-10 lg:grid-cols-2 lg:items-stretch lg:gap-16'; ?>">
			<div><?php echo $text_block; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<?php echo $video_block; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	<?php else : ?>
		<?php echo $text_block; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php if ( $video_block ) : ?>
			<div class="mt-10"><?php echo $video_block; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
		<?php endif; ?>
	<?php endif; ?>

</section>
