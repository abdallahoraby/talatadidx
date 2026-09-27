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
$has_points   = ! empty( $points ) && is_array( $points );
$video_beside = $has_points && 'full_width' !== $video_layout;

$text_block = '';
ob_start();
?>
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

		ob_start();
		?>
			<div data-video-stage data-video-inline data-video-title="<?php echo esc_attr( $embed_title ); ?>" class="<?php echo esc_attr( $stage_class ); ?>">
				<?php if ( ! empty( $video_poster['url'] ) ) : ?>
					<img
						src="<?php echo esc_url( $video_poster['url'] ); ?>"
						alt="<?php echo esc_attr( $video_poster['alt'] ?? '' ); ?>"
						class="absolute inset-0 h-full w-full object-cover"
						loading="lazy"
					>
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
					<span class="flex h-16 w-16 items-center justify-center rounded-full bg-white/90 shadow-lg transition-transform duration-300 group-hover:scale-105">
						<svg class="ml-1 h-6 w-6 text-primary-500" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
					</span>
				</a>
			</div>
		<?php
		$video_block = ob_get_clean();
	}
} elseif ( ! empty( $video['url'] ) ) {
	ob_start();
	?>
		<div class="mx-auto h-full max-h-[602px] min-h-[280px] overflow-hidden bg-neutral-100 <?php echo esc_attr( $corner_class ?: 'rounded-[2rem]' ); ?> <?php echo $video_beside ? '' : 'aspect-video'; ?>">
			<video
				class="h-full w-full object-cover"
				autoplay
				muted
				loop
				playsinline
				<?php echo ! empty( $video_poster['url'] ) ? 'poster="' . esc_url( $video_poster['url'] ) . '"' : ''; ?>
			>
				<source src="<?php echo esc_url( $video['url'] ); ?>" type="video/mp4">
			</video>
		</div>
	<?php
	$video_block = ob_get_clean();
}
?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 lg:px-20 font-sans">

	<?php if ( $video_beside ) : ?>
		<div class="grid gap-10 lg:grid-cols-2 lg:items-stretch lg:gap-16">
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
