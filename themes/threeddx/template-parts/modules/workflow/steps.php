<?php
/**
 * Workflow: Steps with Video layout (workflow_steps).
 *
 * @package threeddx
 */

$badge          = get_sub_field( 'badge' );
$heading_line_1 = get_sub_field( 'heading_line_1' );
$heading_line_2 = get_sub_field( 'heading_line_2' );
$description    = get_sub_field( 'description' );
$video          = get_sub_field( 'video' );
$video_poster   = get_sub_field( 'video_poster' );
$steps          = get_sub_field( 'steps' );
$corner_class   = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );
?>

<?php // No overflow-hidden here: the section has no background image or bleeding content to clip, and it would break position:sticky below (any ancestor with non-visible overflow becomes the sticky containing block). ?>
<section class="bg-white px-6 md:px-16 lg:px-20 max-w-7xl mx-auto  <?php echo esc_attr( $corner_class ); ?>">
	<div class="mx-auto grid grid-cols-1 gap-10 lg:grid-cols-[minmax(0,1.05fr)_minmax(0,0.95fr)] lg:items-start">

		<?php // Pinned in view while the cards column scrolls past it at normal page speed, instead of both columns scrolling together (or the cards trapping scroll in their own inner box). ?>
		<div class="space-y-6 lg:sticky lg:top-24 lg:self-start">

			<?php if ( $badge ) : ?>
				<span class="inline-flex items-center rounded-full border border-primary-200 px-4 py-1.5 font-medium text-primary-500">
					<?php echo esc_html( $badge ); ?>
				</span>
			<?php endif; ?>

			<?php if ( $heading_line_1 || $heading_line_2 ) : ?>
				<h2 class="text-3xl font-bold leading-tight text-neutral-700 md:text-4xl lg:text-5xl">
					<?php if ( $heading_line_1 ) : ?>
						<?php $words = explode( ' ', trim( $heading_line_1 ), 2 ); ?>
						<span class="block">
							<span class="text-primary-500"><?php echo esc_html( $words[0] ); ?></span>
							<?php if ( isset( $words[1] ) ) : ?>
								<?php echo ' ' . esc_html( $words[1] ); ?>
							<?php endif; ?>
						</span>
					<?php endif; ?>
					<?php if ( $heading_line_2 ) : ?>
						<?php $words = explode( ' ', trim( $heading_line_2 ), 2 ); ?>
						<span class="block">
							<span class="text-primary-500"><?php echo esc_html( $words[0] ); ?></span>
							<?php if ( isset( $words[1] ) ) : ?>
								<?php echo ' ' . esc_html( $words[1] ); ?>
							<?php endif; ?>
						</span>
					<?php endif; ?>
				</h2>
			<?php endif; ?>

			<?php if ( $description ) : ?>
				<p class="text-neutral-600"><?php echo nl2br( wp_kses_post( $description ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
			<?php endif; ?>

			<?php if ( ! empty( $video['url'] ) ) : ?>
				<div class="py-6 lg:pb-0 lg:pt-2">
				<video
					class="w-full rounded-[32px] object-cover"
					autoplay
					muted
					loop
					playsinline
					<?php echo ! empty( $video_poster['url'] ) ? 'poster="' . esc_url( $video_poster['url'] ) . '"' : ''; ?>
				>
					<source src="<?php echo esc_url( $video['url'] ); ?>" type="video/mp4">
				</video>
				</div>
			<?php elseif ( ! empty( $video_poster['url'] ) ) : ?>
				<div class="py-6 lg:pb-0 lg:pt-2">
					<img
						src="<?php echo esc_url( $video_poster['url'] ); ?>"
						alt="<?php echo esc_attr( $video_poster['alt'] ?? '' ); ?>"
						class="w-full rounded-2xl object-cover"
						loading="lazy"
					>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( ! empty( $steps ) ) : ?>
			<?php // Grows to its own natural height and scrolls with the page, same as the video/copy column beside it. ?>
			<div class="space-y-3 rounded lg:space-y-4"<?php echo threeddx_reveal_group( 'step', '', true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php foreach ( $steps as $index => $step ) : ?>
					<?php
					$title = ! empty( $step['title'] ) ? $step['title'] : '';
					$text  = ! empty( $step['description'] ) ? $step['description'] : '';
					?>
					<div class="group relative overflow-hidden rounded-[32px] border border-neutral-200 bg-white p-6 shadow-sm transition-colors duration-300 hover:border-[#0095C7] lg:p-5">
						<?php // Gradient sits in its own layer so it can fade in; CSS can't transition a gradient background directly. ?>
						<div class="pointer-events-none absolute inset-0 bg-brand-gradient opacity-0 transition-opacity duration-300 group-hover:opacity-100" aria-hidden="true"></div>
						<div class="relative">
							<div class="mb-3 inline-flex lg:mb-2 h-12 w-12 items-center justify-center rounded-2xl border-2 border-neutral-100 text-primary-500 transition-colors duration-300 group-hover:border-white group-hover:bg-white">
								<span class="font-bold text-xl"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>
							</div>
							<?php if ( $title ) : ?>
								<h3 class=" text-lg font-bold text-primary-950 transition-colors duration-300 group-hover:text-white py-3.5"><?php echo esc_html( $title ); ?></h3>
							<?php endif; ?>
							<?php if ( $text ) : ?>
								<p class="mt-2 text-xl pragraph-st text-neutral-600 py-6 transition-colors lg:py-0 duration-300 group-hover:text-white/90"><?php echo nl2br( wp_kses_post( $text ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
							<?php endif; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

	</div>
</section>

<style>
	.pragraph-st{
		    color: #4A5565;
    font-weight: 300;
	}
	</style>
