<?php
/**
 * Cards: Video with Title layout (cards_video-title).
 *
 * An optional badge + title, an optional labeled checklist of points, above
 * a self-hosted, autoplaying video. When points are set, the "Video Layout"
 * field chooses whether the video sits beside the points (stretched to
 * match that column's height) or full width underneath them; with no
 * points, the video is always full width.
 *
 * @package threeddx
 */

$badge        = get_sub_field( 'badge' );
$title        = get_sub_field( 'title' );
$points_label = get_sub_field( 'points_label' );
$points       = get_sub_field( 'points' );
$video        = get_sub_field( 'video' );
$video_poster = get_sub_field( 'video_poster' );
$video_layout = get_sub_field( 'video_layout' );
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
		<h2 class="mb-8 text-3xl font-bold leading-tight text-neutral-900 md:text-5xl">
			<?php echo nl2br( wp_kses_post( $title ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</h2>
	<?php endif; ?>

	<?php if ( $points_label ) : ?>
		<p class="mb-4 font-semibold text-primary-500">
			<?php echo esc_html( $points_label ); ?>
		</p>
	<?php endif; ?>

	<?php if ( $has_points ) : ?>
		<ul class="space-y-3">
			<?php foreach ( $points as $point ) : ?>
				<li class="flex items-center gap-3">
					<span class="flex h-6 w-6 flex-none items-center justify-center rounded-full bg-primary-100">
						<svg class="h-3.5 w-3.5 text-primary-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
							<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
						</svg>
					</span>
					<span class="text-neutral-700">
						<?php echo esc_html( $point['text'] ?? '' ); ?>
					</span>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
<?php
$text_block = ob_get_clean();

$video_block = '';
if ( ! empty( $video['url'] ) ) {
	ob_start();
	?>
		<div class="h-full min-h-[280px] overflow-hidden bg-neutral-100 <?php echo esc_attr( $corner_class ?: 'rounded-[2rem]' ); ?> <?php echo $video_beside ? '' : 'aspect-video'; ?>">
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

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 lg:px-16 py-10 font-sans">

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
