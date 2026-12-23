<?php
/**
 * Cards: Featured Videos layout (cards_featured-videos).
 *
 * Webinars & Articles "Featured" band (Figma 9123:51880): a white top that
 * turns navy (#032B3C) 70% of the way down the thumbnails, a 40/1.1 heading in
 * an 84px row, then two 624x351 thumbnails 32px apart, each with a 72px
 * white play disc (36px cyan play triangle, 3px stroke) in a 101px white 30%
 * frosted ring (Figma 11116:16458), 23px from the top, and under it,
 * 24px down, an optional 14px #8BD7FD line, a 32/1.1 bold white title and a
 * 20/1.4 light white text, 12px apart. A thumbnail can carry its own 32/1.1
 * navy cover text (top left, 275px wide).
 *
 * Each video plays in place (src/js/components/video-gallery.js); without a
 * playable link the card opens its link, and without a link it is a picture.
 *
 * @package threeddx
 */

$heading = get_sub_field( 'heading' );
$videos  = array_values( (array) get_sub_field( 'videos' ) );
$band    = threeddx_band();
$webinars_page = is_page( 'webinars-articles' );
$image_hover = $webinars_page ? ' no-hover-zoom' : ' transition-transform duration-700 ease-out group-hover:scale-105';
$play_hover  = $webinars_page ? '' : ' transition-transform duration-300 group-hover:scale-110';

$play_icon = '<svg class="h-9 w-9" viewBox="0 0 36 36" fill="none" aria-hidden="true"><path d="M11.231 30.513 27.005 19.997c1.001-.668 1.502-1.002 1.676-1.423a1.5 1.5 0 0 0 0-1.149c-.174-.42-.675-.754-1.676-1.422L11.231 5.488c-1.212-.808-1.818-1.212-2.32-1.182a1.5 1.5 0 0 0-1.107.592C7.5 5.3 7.5 6.028 7.5 7.484v21.032c0 1.456 0 2.185.304 2.586a1.5 1.5 0 0 0 1.107.592c.502.03 1.108-.374 2.32-1.181Z" stroke="#00A1D5" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>';
?>

<section class="<?php echo esc_attr( $band['class'] ); ?> relative overflow-hidden bg-white font-sans [font-optical-sizing:none]"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="relative mx-auto flex max-w-7xl flex-col gap-8 px-4 md:gap-12 md:px-10 xl:px-20">

		<?php if ( $heading ) : ?>
			<div class="flex items-center xl:min-h-[84px]"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<h2 class="text-[32px] font-bold !leading-[1.1] text-primary-950 md:text-[40px]"><?php echo esc_html( $heading ); ?></h2>
			</div>
		<?php endif; ?>

		<?php if ( $videos ) : ?>
			<div class="relative [container-type:inline-size]">
				<?php // The navy half: from 70.37% of the thumbnail height down (247 of 351px), full bleed. ?>
				<span class="pointer-events-none absolute -bottom-[200px] -left-[50vw] -right-[50vw] top-[calc(100cqw*0.39583)] bg-primary-950 lg:top-[calc((100cqw-32px)*0.19792)]" aria-hidden="true"></span>
				<div class="relative grid gap-12 lg:grid-cols-2 lg:gap-8" style="--r-s: 1"<?php echo threeddx_reveal_group( 'card', '', false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- no hover ring (Aia, 2026-11-17). ?>>
					<?php foreach ( $videos as $i => $video ) : ?>
						<?php
						$url   = $video['link']['url'] ?? '';
						$title = $video['title'] ?? '';
						$image = $video['image'] ?? array();
						$embed = ! ( $webinars_page && false !== strpos( $url, 'x_CmUlV7mOY' ) );
						$tag   = $url ? 'a href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer"' . ( $embed ? ' data-vg-video' : '' ) . ' aria-label="' . esc_attr( sprintf( /* translators: %s: video title. */ __( 'Play video: %s', 'threeddx' ), $title ) ) . '"' : 'div';
						?>
						<article class="flex flex-col gap-6">
							<<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> class="group relative block aspect-[624/351] overflow-hidden rounded-3xl bg-primary-950 [&:has(img)]:bg-transparent">
								<?php if ( ! empty( $video['image']['url'] ) ) : ?>
									<img src="<?php echo esc_url( $video['image']['url'] ); ?>" alt="<?php echo esc_attr( threeddx_image_alt( $video['image'], $title ) ); ?>" class="absolute inset-0 h-full w-full object-cover<?php echo esc_attr( $image_hover ); ?>" loading="lazy">
								<?php endif; ?>
								<span class="video-thumbnail-overlay<?php echo ! empty( $video['cover_text'] ) ? ' video-thumbnail-overlay--scrim' : ''; ?>" aria-hidden="true"></span>
								<?php if ( ! empty( $video['cover_text'] ) ) : ?>
									<span class="pointer-events-none absolute left-[5.13%] top-[22.2%] w-[44%] text-[clamp(16px,2.6cqw,32px)] font-bold leading-[1.1] text-primary-950 lg:text-[clamp(16px,2.5cqw,32px)]"><?php echo esc_html( $video['cover_text'] ); ?></span>
								<?php endif; ?>
								<span class="vg-play pointer-events-none absolute top-[6.54%] flex h-12 w-12 items-center justify-center md:h-[72px] md:w-[72px] <?php echo 0 === $i % 2 ? 'right-[6.73%]' : 'right-[2.4%]'; ?>" aria-hidden="true">
									<span class="absolute -inset-[20%] rounded-full bg-white/30 backdrop-blur-[4px]"></span><span class="vg-pulse absolute inset-0 rounded-full bg-white"></span>
									<span class="relative flex h-full w-full items-center justify-center rounded-full bg-white [&_svg]:h-6 [&_svg]:w-6 md:[&_svg]:h-9 md:[&_svg]:w-9<?php echo esc_attr( $play_hover ); ?>"><?php echo $play_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								</span>
							</<?php echo $url ? 'a' : 'div'; ?>>
							<div class="flex flex-col gap-3 text-white">
								<?php if ( ! empty( $video['eyebrow'] ) ) : ?>
									<p class="text-sm font-medium leading-[1.4] text-[#8BD7FD]"><?php echo esc_html( $video['eyebrow'] ); ?></p>
								<?php endif; ?>
								<?php if ( $title ) : ?>
									<h3 class="text-2xl font-bold !leading-[1.1] text-white md:text-[32px]"><?php echo esc_html( $title ); ?></h3>
								<?php endif; ?>
								<?php if ( ! empty( $video['text'] ) ) : ?>
									<p class="text-lg font-light leading-[1.4] md:text-xl"><?php echo esc_html( $video['text'] ); ?></p>
								<?php endif; ?>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>

	</div>
</section>
