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
 *   between paragraphs), then 40px down a 1280x602 video with a white 70px play
 *   button (on a frosted 98px ring) in the middle.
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

/*
 * Figma play buttons (8630:9323 featured video, 8630:9340 thumbnail): a white circle with the
 * cyan "play" icon over a "Play Pulse" ring (white 30%, 4px background blur).
 * Featured: 70px circle, 98px ring, 24px icon. Thumbnail: 51px circle, 72px ring, 17.5px icon.
 */
$play_path = '<path d="M7.48752 20.3417L18.0031 13.3313C18.6708 12.8862 19.0046 12.6636 19.1209 12.3831C19.2227 12.1378 19.2227 11.8622 19.1209 11.6169C19.0046 11.3364 18.6708 11.1138 18.0031 10.6687L7.48752 3.65835C6.67946 3.11964 6.27544 2.85029 5.9404 2.8703C5.64852 2.88772 5.37889 3.03202 5.20249 3.26521C5 3.53288 5 4.01846 5 4.98963V19.0104C5 19.9815 5 20.4671 5.20249 20.7348C5.37889 20.968 5.64852 21.1123 5.9404 21.1297C6.27544 21.1497 6.67946 20.8804 7.48752 20.3417Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>';

$play_button    = '<span class="relative flex h-[98px] w-[98px] items-center justify-center transition-transform duration-300 group-hover:scale-105">
	<span class="absolute inset-0 rounded-full bg-white/30 backdrop-blur-[4px]" aria-hidden="true"></span>
	<span class="relative flex h-[70px] w-[70px] items-center justify-center rounded-full bg-white"><svg class="h-6 w-6 text-primary-500" width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">' . $play_path . '</svg></span>
</span>';
$play_button_sm = '<span class="relative flex h-[72px] w-[72px] items-center justify-center transition-transform duration-300 group-hover:scale-105">
	<span class="absolute inset-0 rounded-full bg-white/30 backdrop-blur-[4px]" aria-hidden="true"></span>
	<span class="relative flex h-[51px] w-[51px] items-center justify-center rounded-full bg-white"><svg class="h-[17.5px] w-[17.5px] text-primary-500" width="17.5" height="17.5" viewBox="0 0 24 24" fill="none" aria-hidden="true">' . $play_path . '</svg></span>
</span>';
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
