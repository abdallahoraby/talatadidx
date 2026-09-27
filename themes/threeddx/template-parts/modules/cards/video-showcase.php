<?php
/**
 * Cards: Video Showcase layout (cards_video-showcase).
 *
 * "Proven in Clinical Practice" — a heading + rich-text intro above a large
 * featured video, followed by a light "Watch Photogrammetry in Action" card
 * pairing a smaller video thumbnail with a heading and description.
 *
 * @package threeddx
 */

$heading        = get_sub_field( 'heading' );
$description    = get_sub_field( 'description' );
$featured_poster = get_sub_field( 'featured_poster' );
$featured_link   = get_sub_field( 'featured_link' );
$featured_corner_class = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );

$action_bg_image     = get_sub_field( 'action_background_image' );
$action_badge        = get_sub_field( 'action_badge' );
$action_poster       = get_sub_field( 'action_poster' );
$action_link         = get_sub_field( 'action_link' );
$action_heading      = get_sub_field( 'action_heading' );
$action_description  = get_sub_field( 'action_description' );
$action_corner_class = threeddx_corner_class( get_sub_field( 'action_corner_rounding' ) );

$action_bg_url = ! empty( $action_bg_image['url'] ) ? $action_bg_image['url'] : null;

$play_button = '<span class="flex h-14 w-14 items-center justify-center rounded-full bg-white/90 shadow-lg transition-transform duration-300 group-hover:scale-105 sm:h-16 sm:w-16">
	<svg class="ml-1 h-5 w-5 text-primary-500 sm:h-6 sm:w-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
</span>';

$play_button_sm = '<span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-primary-100/90 shadow-lg transition-transform duration-300 group-hover:scale-105 sm:h-14 sm:w-14">
	<svg class="ml-0.5 h-5 w-5 text-primary-600" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
</span>';
?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 lg:px-20 font-sans" data-video-showcase>

	<?php if ( $heading ) : ?>
		<h2 class="mb-4 max-w-3xl text-3xl font-bold leading-tight text-neutral-700 md:text-5xl">
			<?php echo $heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</h2>
	<?php endif; ?>

	<?php if ( $description ) : ?>
		<div class="mb-10 max-w-4xl space-y-4 text-xl text-neutral-700 md:text-xl font-medium">
			<?php echo wp_kses_post( $description ); ?>
		</div>
	<?php endif; ?>

	<?php if ( ! empty( $featured_poster['url'] ) ) : ?>
		<div
			data-video-stage
			data-video-title="<?php echo esc_attr( wp_strip_all_tags( (string) $heading ) ); ?>"
			class="group relative mx-auto mb-10 flex max-w-7xl aspect-video items-center justify-center overflow-hidden bg-neutral-900 <?php echo esc_attr( $featured_corner_class ?: threeddx_corner_class( 'all' ) ); ?>"
		>
			<img
				src="<?php echo esc_url( $featured_poster['url'] ); ?>"
				alt="<?php echo esc_attr( $featured_poster['alt'] ?? '' ); ?>"
				class="absolute inset-0 h-full w-full object-cover"
				loading="lazy"
			>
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
				class="absolute inset-0"
			>
				<!-- <?php echo $play_button; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> -->
			</a>
		</div>
	<?php endif; ?>

	<?php if ( $action_heading || ! empty( $action_poster['url'] ) ) : ?>
		<?php // items-start (not -center): with the thumbnail and text column both starting at the row's top edge, the badge lines up with the thumbnail's own top instead of sitting wherever vertical centering happens to place it. ?>
		<div
			class="grid items-start gap-8 border border-primary-300 bg-primary-50 bg-cover bg-center p-6 sm:p-8 md:grid-cols-3 md:gap-8 md:p-10 <?php echo esc_attr( $action_corner_class ?: threeddx_corner_class( 'all' ) ); ?>"
			<?php if ( $action_bg_url ) : ?>
				style="background-image: url('<?php echo esc_url( $action_bg_url ); ?>');"
			<?php endif; ?>
		>
			<?php if ( ! empty( $action_poster['url'] ) ) : ?>
				<a
					data-video-modal
					data-video-title="<?php echo esc_attr( wp_strip_all_tags( (string) $action_heading ) ); ?>"
					<?php if ( $action_link ) : ?>
						href="<?php echo esc_url( $action_link ); ?>"
						target="_blank"
						rel="noopener noreferrer"
					<?php else : ?>
						href="#"
						tabindex="-1"
						aria-disabled="true"
					<?php endif; ?>
					aria-label="<?php echo esc_attr( sprintf( /* translators: %s: video heading */ __( 'Play video: %s', 'threeddx' ), wp_strip_all_tags( (string) $action_heading ) ) ); ?>"
					class="group max-w-sm relative flex aspect-square items-center justify-center overflow-hidden rounded-[32px] border-4 border-white shadow-lg"
				>
					<img
						src="<?php echo esc_url( $action_poster['url'] ); ?>"
						alt="<?php echo esc_attr( $action_poster['alt'] ?? '' ); ?>"
						class="h-full w-full object-cover"
						loading="lazy"
					>
					<!-- <?php echo $play_button_sm; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> -->
				</a>
			<?php endif; ?>

			<?php // col-span-2: without it, this column only fills 1 of the grid's 3 tracks, leaving the whole third one empty and forcing the heading to wrap a line further than it needs to. ?>
			<div class="flex flex-col md:col-span-2">
				<?php if ( $action_badge ) : ?>
					<span class="mb-4 inline-flex items-center self-start rounded-full border border-primary-300 px-4 py-1.5 text-primary-500">
						<?php echo esc_html( $action_badge ); ?>
					</span>
				<?php endif; ?>

				<?php if ( $action_heading ) : ?>
					<h3 class="mb-4 text-2xl font-bold leading-tight text-neutral-900 md:text-4xl">
						<?php echo $action_heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</h3>
				<?php endif; ?>

				<?php if ( $action_description ) : ?>
					<p class="text-xl text-neutral-600 max-w-sm">
						<?php echo esc_html( $action_description ); ?>
					</p>
				<?php endif; ?>
			</div>

		</div>
	<?php endif; ?>

</section>
