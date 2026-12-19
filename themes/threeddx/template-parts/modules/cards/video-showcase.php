<?php
/**
 * Cards: Video Showcase layout (cards_video-showcase).
 *
 * "Proven in Clinical Practice" — a heading + rich-text intro above a large
 * featured video, followed by a light "Watch Photogrammetry in Action" card
 * pairing a smaller video thumbnail with a heading and description.
 *
 * Figma, at 1440px:
 * - 3186:8842: heading and intro (1088px wide, 16px apart, a blank line
 *   between paragraphs), then 40px down a 1280x602 video with a 70x68 play
 *   button in the middle.
 * - 3188:28906, 80px below (the standard gap between sections, since Figma
 *   draws it as a section of its own): a 443px card, 40px padding, 32px
 *   radius; a 337x363 thumbnail (4px white frame, blue tint, play chip) and,
 *   32px beside it, a 390px column with badge, heading and description.
 *
 * @package threeddx
 */

$heading         = get_sub_field( 'heading' );
$description     = get_sub_field( 'description' );
$featured_poster = get_sub_field( 'featured_poster' );
$featured_link   = get_sub_field( 'featured_link' );

$action_bg_image    = get_sub_field( 'action_background_image' );
$action_badge       = get_sub_field( 'action_badge' );
$action_poster      = get_sub_field( 'action_poster' );
$action_link        = get_sub_field( 'action_link' );
$action_heading     = get_sub_field( 'action_heading' );
$action_description = get_sub_field( 'action_description' );

$action_bg_url = ! empty( $action_bg_image['url'] ) ? $action_bg_image['url'] : null;

$play_icon = '<svg class="ml-0.5 h-6 w-6 text-primary-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" aria-hidden="true"><path d="M7 4.5v15l12-7.5z"/></svg>';

// Figma play buttons: #DDF3FE tiles, 70x68 (radius 20) on the featured video, 51x50 (radius 14.6) on the thumbnail.
$play_button    = '<span class="flex h-[68px] w-[70px] items-center justify-center rounded-[20px] bg-primary-100 shadow-[3px_2px_7.5px_rgba(0,0,0,0.06)] transition-transform duration-300 group-hover:scale-105">' . $play_icon . '</span>';
$play_button_sm = '<span class="relative flex h-[50px] w-[51px] items-center justify-center rounded-[14.6px] bg-primary-100 shadow-[3px_2px_7.5px_rgba(0,0,0,0.06)] transition-transform duration-300 group-hover:scale-105">' . $play_icon . '</span>';
?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 xl:px-20 font-sans [font-optical-sizing:none]" data-video-showcase>

	<div class="flex flex-col gap-10">

		<?php if ( $heading || $description ) : ?>
			<div class="flex max-w-[1088px] flex-col gap-4">
				<?php if ( $heading ) : ?>
					<h2 class="text-3xl font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[48px]">
						<?php echo $heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</h2>
				<?php endif; ?>

				<?php if ( $description ) : ?>
					<div class="flex flex-col gap-7 text-[18px] font-medium leading-[1.4] text-[#4D4D4D] md:text-xl [&_strong]:font-bold [&_strong]:text-[#333333]">
						<?php echo wp_kses_post( $description ); ?>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $featured_poster['url'] ) ) : ?>
			<div
				data-video-stage
				data-video-title="<?php echo esc_attr( wp_strip_all_tags( (string) $heading ) ); ?>"
				class="group relative flex aspect-video items-center justify-center overflow-hidden rounded-[32px] bg-neutral-900 lg:aspect-[1280/602]"
			>
				<img
					src="<?php echo esc_url( $featured_poster['url'] ); ?>"
					alt="<?php echo esc_attr( $featured_poster['alt'] ?? '' ); ?>"
					class="absolute inset-0 h-full w-full object-cover"
					loading="lazy"
				>
				<span class="video-thumbnail-overlay" aria-hidden="true"></span>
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
		<?php endif; ?>

	</div>

	<?php if ( $action_heading || ! empty( $action_poster['url'] ) ) : ?>
		<div
			class="mt-20 flex flex-col gap-8 overflow-hidden rounded-[32px] bg-primary-50 bg-cover bg-center p-6 md:flex-row md:items-start md:p-10"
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
					class="group relative flex aspect-[337/363] w-full flex-none items-center justify-center overflow-hidden rounded-[25.4px] border-[4.2px] border-white md:w-[45%] xl:w-[337px]"
				>
					<img
						src="<?php echo esc_url( $action_poster['url'] ); ?>"
						alt="<?php echo esc_attr( $action_poster['alt'] ?? '' ); ?>"
						class="absolute inset-0 h-full w-full object-cover"
						loading="lazy"
					>
					<span class="video-thumbnail-overlay" aria-hidden="true"></span>
					<?php echo $play_button_sm; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			<?php endif; ?>

			<div class="flex min-w-0 flex-col items-start gap-4 md:flex-1 xl:w-[390px] xl:flex-none">
				<?php if ( $action_badge ) : ?>
					<span class="inline-flex items-center rounded-[40px] border border-primary-500/30 px-3 py-2 text-base font-medium leading-[1.4] tracking-[-0.16px] text-primary-500">
						<?php echo esc_html( $action_badge ); ?>
					</span>
				<?php endif; ?>

				<?php if ( $action_heading ) : ?>
					<h2 class="text-3xl font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-4xl xl:text-[48px] title-min-w">
						<?php echo $action_heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</h2>
				<?php endif; ?>

				<?php if ( $action_description ) : ?>
					<p class="text-[18px] font-medium leading-[1.4] text-[#4D4D4D] md:text-xl">
						<?php echo esc_html( $action_description ); ?>
					</p>
				<?php endif; ?>
			</div>

		</div>
	<?php endif; ?>

</section>

<style>
	.title-min-w{
		min-width: 35rem;
	}
	</style>
