<?php
/**
 * Cards: Split Lead layout (cards_split-lead).
 *
 * "A Simple Digital Workflow for Clear Aligner Treatment" (iSmile, Figma
 * 9123:46776): a badge, heading, coloured lead and body paragraphs beside a
 * photo that's centred against the copy.
 *
 * At 1440: two 600px columns, 80px apart; 16px between the badge and
 * heading, 32px around the #116F94 lead, 16px between the light body
 * paragraphs; a 600x520 photo with 24px corners. Stacked below 768.
 *
 * "Tint" (Mobile Lab "Mobile Support Where You Need It.", Figma 9123:47130):
 * a #F0F9FF band with 597px copy at the foot of a 632x527 photo (32px
 * corners), 24px under the badge and a light 24px lead 16px under the heading.
 *
 * "Aside" (AOX Kit "Final-Conversion Cases", Figma 9123:50612): white, 597px
 * copy and a 632x478 photo (32px corners) 80px apart, both from the top; the
 * badge, heading and light #4D4D4D body sit 16px apart, then a cyan outline
 * button 24px under them.
 *
 * Uploaded videos play directly in the media area with native controls.
 * "Video link" (any variant): the photo becomes the poster, under the shared
 * thumbnail overlay and a #BCE7FE play button (as Video with Title, Figma
 * 4877:12502). It plays in place via src/js/components/video-showcase.js,
 * which handles every [data-video-inline] stage (YouTube, Vimeo or a file).
 *
 * @package threeddx
 */

$badge   = get_sub_field( 'badge' );
$heading = get_sub_field( 'heading' );
$lead    = get_sub_field( 'lead' );
$body    = get_sub_field( 'body' );
$image   = get_sub_field( 'image' );
// A video link takes precedence over an uploaded file.
$video = trim( (string) get_sub_field( 'video_url' ) );
$video_file = '';
if ( ! $video ) {
	$file = get_sub_field( 'video_file' );
	$video_file = trim( (string) ( is_array( $file ) ? ( $file['url'] ?? '' ) : $file ) );
}
$tint    = 'tint' === get_sub_field( 'variant' );
$aside   = 'aside' === get_sub_field( 'variant' );
$button  = get_sub_field( 'button' );
$band    = threeddx_band();
?>

<section class="<?php echo esc_attr( $band['class'] . ( $tint ? ' bg-primary-50' : '' ) ); ?> font-sans [font-optical-sizing:none]"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 md:px-10 xl:px-20 <?php echo $tint ? 'lg:grid-cols-[minmax(0,597fr)_minmax(0,632fr)] lg:items-end lg:gap-[51px]' : ( $aside ? 'lg:grid-cols-[minmax(0,597fr)_minmax(0,632fr)] lg:items-start lg:gap-20' : 'lg:grid-cols-2 lg:items-center xl:gap-20' ); ?>">

		<div class="flex flex-col <?php echo $tint ? 'gap-4 xl:pb-[52px]' : ( $aside ? 'items-start gap-4' : 'gap-8' ); ?>"<?php echo threeddx_motion( array( 'x' => -32, 'duration' => 700 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php if ( $badge || $heading ) : ?>
				<div class="flex flex-col items-start <?php echo $tint ? 'gap-6' : 'gap-4'; ?>">
					<?php if ( $badge ) : ?>
						<span class="inline-flex items-center rounded-[40px] border border-primary-500/30 px-[11px] py-[7px] text-base font-medium leading-[1.4] tracking-[-0.16px] text-primary-500">
							<?php echo esc_html( $badge ); ?>
						</span>
					<?php endif; ?>
					<?php if ( $heading ) : ?>
						<h2 class="text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[40px] xl:text-[48px]">
							<?php echo wp_kses_post( $heading ); ?>
						</h2>
					<?php endif; ?>
				</div>
			<?php endif; ?>
			<?php if ( $lead ) : ?>
				<div class="flex flex-col <?php echo $tint ? 'gap-[34px] text-xl font-light !leading-[1.4] text-neutral-800 md:text-2xl' : 'text-[18px] font-medium leading-[1.4] text-primary-700 md:text-xl'; ?>">
					<?php echo threeddx_paragraphs( $lead ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
			<?php endif; ?>
			<?php if ( $body ) : ?>
				<div class="flex flex-col <?php echo $aside ? 'gap-7' : 'gap-4'; ?> text-[18px] font-light leading-[1.4] text-[#4D4D4D] md:text-xl">
					<?php echo threeddx_paragraphs( $body ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
			<?php endif; ?>
			<?php if ( ! empty( $button['url'] ) ) : ?>
				<a
					href="<?php echo esc_url( $button['url'] ); ?>"
					target="<?php echo esc_attr( ! empty( $button['target'] ) ? $button['target'] : '_self' ); ?>"
					<?php echo '_blank' === ( $button['target'] ?? '' ) ? 'rel="noopener noreferrer"' : ''; ?>
					class="mt-2 inline-flex h-[46px] items-center rounded-full border border-primary-500 px-4 text-base font-medium leading-[1.4] tracking-[-0.16px] text-primary-500 shadow-[0_8px_32px_rgba(4,135,179,0.2)] transition-colors duration-300 hover:bg-primary-500 hover:text-white"
				><?php echo esc_html( $button['title'] ); ?></a>
			<?php endif; ?>
		</div>

		<?php if ( ! empty( $image['url'] ) || $video || $video_file ) : ?>
			<?php
			$media_shape = $tint ? 'aspect-[632/527] rounded-[32px]' : ( $aside ? 'aspect-[632/478] rounded-[32px]' : 'aspect-[600/616] rounded-3xl' );
			$video_title = wp_strip_all_tags( str_replace( array( '<br>', '<br/>', '<br />' ), ' ', (string) $heading ) );
			?>
			<div
				class="group relative isolate overflow-hidden <?php echo ( $video || $video_file ) ? 'bg-neutral-900' : 'bg-neutral-100'; ?> <?php echo esc_attr( $media_shape ); ?>"
				<?php if ( $video ) : ?>
					data-video-stage data-video-inline data-video-title="<?php echo esc_attr( $video_title ); ?>"
				<?php endif; ?>
				<?php echo threeddx_motion( array( 'scale' => 0.96, 'delay' => 80, 'duration' => 850 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			>
				<?php if ( $video_file ) : ?>
					<video
						src="<?php echo esc_url( $video_file ); ?>"
						class="h-full w-full object-contain"
						aria-label="<?php echo esc_attr( $video_title ); ?>"
						controls
						playsinline
						preload="metadata"
					></video>
				<?php elseif ( ! empty( $image['url'] ) ) : ?>
					<img
						src="<?php echo esc_url( $image['url'] ); ?>"
						alt="<?php echo esc_attr( threeddx_image_alt( $image, $heading ) ); ?>"
						class="<?php echo $video ? 'absolute inset-0' : ''; ?> h-full w-full object-cover"
						loading="lazy"
					>
				<?php endif; ?>
				<?php if ( $video ) : ?>
					<span class="video-thumbnail-overlay" aria-hidden="true"></span>
					<?php // Plays in place (src/js/components/video-showcase.js); without JavaScript, or for a link that can't be embedded, it opens in a new tab. ?>
					<a
						data-video-play
						href="<?php echo esc_url( $video ); ?>"
						target="_blank"
						rel="noopener noreferrer"
						aria-label="<?php echo esc_attr( sprintf( /* translators: %s: video title */ __( 'Play video: %s', 'threeddx' ), $video_title ? $video_title : __( 'video', 'threeddx' ) ) ); ?>"
						class="absolute inset-0 z-10 flex items-center justify-center"
					>
						<span class="flex h-[68.37px] w-[70px] items-center justify-center rounded-[20px] bg-[#BCE7FE] transition-transform duration-300 group-hover:scale-105">
							<svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 4.99c0-.97 0-1.46.2-1.72a1 1 0 0 1 .74-.4c.34-.02.74.25 1.55.79l10.51 7.01c.67.45 1 .67 1.12.95a1 1 0 0 1 0 .76c-.12.28-.45.5-1.12.95L7.49 20.34c-.81.54-1.21.81-1.55.79a1 1 0 0 1-.74-.4C5 20.47 5 19.98 5 19.01V4.99Z" stroke="#188DBA" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
						</span>
					</a>
				<?php endif; ?>
			</div>
		<?php endif; ?>

	</div>
</section>
