<?php
/**
 * Workflow: Hub layout (workflow_hub).
 *
 * The floating card's video starts as a poster + play button; clicking it
 * reveals the actual player (self-hosted <video> or an oEmbed iframe) via
 * src/js/components/inline-video.js. No lightbox/modal library -- the
 * lightest option that still supports both self-hosted and YouTube/Vimeo.
 *
 * @package threeddx
 */

$badge           = get_sub_field( 'badge' );
$heading_line_1  = get_sub_field( 'heading_line_1' );
$heading_line_2  = get_sub_field( 'heading_line_2' );
$description     = get_sub_field( 'description' );
$main_image      = get_sub_field( 'main_image' );
$video_type      = get_sub_field( 'video_type' );
$video_file      = get_sub_field( 'video_file' );
$video_oembed    = get_sub_field( 'video_oembed' );
$video_poster    = get_sub_field( 'video_poster' );
$card_icon       = get_sub_field( 'card_icon' );
$card_title      = get_sub_field( 'card_title' );
$card_description = get_sub_field( 'card_description' );
$card_button     = get_sub_field( 'card_button' );
$steps           = get_sub_field( 'steps' );
$corner_class    = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );

$has_video = ( 'file' === $video_type && $video_file ) || ( 'oembed' === $video_type && $video_oembed );
?>
<section class="overflow-hidden bg-gradient-to-br from-white to-secondary-50/40 px-6 py-16 md:px-16 xl:px-20 <?php echo esc_attr( $corner_class ); ?>">

	<div class="max-w-2xl">
		<?php if ( $badge ) : ?>
			<span class="inline-block rounded-full border border-neutral-300 px-3 py-1 text-caption text-neutral-700"><?php echo esc_html( $badge ); ?></span>
		<?php endif; ?>
		<?php if ( $heading_line_1 || $heading_line_2 ) : ?>
			<h2 class="mt-4 font-display uppercase leading-tight text-display-24 text-primary-950 md:text-display-30">
				<?php if ( $heading_line_1 ) : ?><?php echo esc_html( $heading_line_1 ); ?><br><?php endif; ?>
				<?php if ( $heading_line_2 ) : ?><?php echo esc_html( $heading_line_2 ); ?><?php endif; ?>
			</h2>
		<?php endif; ?>
		<?php if ( $description ) : ?>
			<p class="mt-4 text-paragraph text-neutral-500"><?php echo esc_html( $description ); ?></p>
		<?php endif; ?>
	</div>

	<div class="mt-12 grid gap-lg md:grid-cols-[24rem_1fr]">

		<div class="relative pb-16 md:pb-20">
			<?php if ( $main_image ) : ?>
				<img
					src="<?php echo esc_url( $main_image['url'] ); ?>"
					alt="<?php echo esc_attr( $main_image['alt'] ); ?>"
					class="aspect-[4/5] w-full rounded-2xl object-cover"
					loading="lazy"
				>
			<?php endif; ?>

			<?php if ( $has_video || $card_title || $card_description || $card_button ) : ?>
				<div class="absolute bottom-0 right-0 w-72 rounded-2xl bg-white p-4 shadow-xl md:-right-6">

					<?php if ( $has_video ) : ?>
						<div class="relative mb-4 h-36 overflow-hidden rounded-xl bg-neutral-200" data-video-wrapper>
							<button type="button" class="absolute inset-0 block h-full w-full" data-video-trigger aria-label="<?php esc_attr_e( 'Play video', 'threeddx' ); ?>">
								<?php if ( $video_poster ) : ?>
									<img
										src="<?php echo esc_url( $video_poster['url'] ); ?>"
										alt="<?php echo esc_attr( $video_poster['alt'] ); ?>"
										class="h-full w-full object-cover grayscale"
										loading="lazy"
									>
								<?php endif; ?>
								<span class="video-thumbnail-overlay" aria-hidden="true"></span>
								<span class="absolute inset-0 flex items-center justify-center">
									<span class="flex h-12 w-12 items-center justify-center rounded-full bg-white/90 text-primary-500">
										<svg class="ml-0.5 h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
									</span>
								</span>
							</button>
							<div class="hidden h-full w-full" data-video-player>
								<?php if ( 'file' === $video_type && $video_file ) : ?>
									<video class="h-full w-full object-cover" controls>
										<source src="<?php echo esc_url( $video_file ); ?>" type="video/mp4">
									</video>
								<?php elseif ( 'oembed' === $video_type && $video_oembed ) : ?>
									<div class="h-full w-full [&_iframe]:h-full [&_iframe]:w-full">
										<?php echo wp_oembed_get( $video_oembed ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</div>
								<?php endif; ?>
							</div>
						</div>
					<?php endif; ?>

					<?php if ( $card_icon || $card_title || $card_description ) : ?>
						<div class="flex items-start gap-3">
							<?php if ( $card_icon ) : ?>
								<span class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-lg bg-secondary-500 p-2">
									<img src="<?php echo esc_url( $card_icon['url'] ); ?>" alt="<?php echo esc_attr( $card_icon['alt'] ); ?>" class="h-full w-full object-contain" loading="lazy">
								</span>
							<?php endif; ?>
							<div>
								<?php if ( $card_title ) : ?>
									<p class="font-bold text-neutral-900"><?php echo esc_html( $card_title ); ?></p>
								<?php endif; ?>
								<?php if ( $card_description ) : ?>
									<p class="mt-1 text-caption text-neutral-500"><?php echo esc_html( $card_description ); ?></p>
								<?php endif; ?>
							</div>
						</div>
					<?php endif; ?>

					<?php if ( $card_button ) : ?>
						<div class="mt-4">
							<?php threeddx_button( $card_button ); ?>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( ! empty( $steps ) ) : ?>
			<div class="flex h-full flex-col justify-between divide-y divide-neutral-100"<?php echo threeddx_reveal_group( 'step' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php foreach ( $steps as $step ) : ?>
					<?php
					$title       = ! empty( $step['title'] ) ? $step['title'] : '';
					$step_desc   = ! empty( $step['description'] ) ? $step['description'] : '';
					$highlighted = ! empty( $step['highlighted'] );
					?>
					<div class="flex flex-1 flex-col justify-center border-l-4 py-6 pl-6 <?php echo $highlighted ? 'border-primary-500' : 'border-neutral-200'; ?>">
						<?php if ( $title ) : ?>
							<p class="font-display uppercase text-h4 text-primary-950"><?php echo esc_html( $title ); ?></p>
						<?php endif; ?>
						<?php if ( $step_desc ) : ?>
							<p class="mt-2 text-neutral-500"><?php echo esc_html( $step_desc ); ?></p>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

	</div>

</section>
