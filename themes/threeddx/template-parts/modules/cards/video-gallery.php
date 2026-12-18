<?php
/**
 * Cards: Video Gallery layout (cards_video-gallery).
 *
 * The Education Hub's video sections (Figma 9123:51141). Each video is a
 * thumbnail with a play button (a white disc over a soft pulse) that plays in
 * place on click (src/js/components/video-gallery.js); without a playable link
 * the card opens its link, and without a link it is just a picture.
 *
 * "Bento" (Educational Videos, 9123:51153): white to #F0F9FF band; a 628x552
 * feature (72px play, number + 24/1.2 bold title at its foot, 40px sides) beside
 * a 2x2 grid of 302x264 cards (44px play 22px in from the top right, number +
 * 16/1.4 medium title, 24px sides), 24px apart. Tiles darken towards the foot
 * (#031A26 from 25% down, 90% at the bottom).
 *
 * "Cinematic" (Case Study Videos, 9123:51385): white band; two 624x351
 * thumbnails 32px apart, no shade, an orange play icon, and a 24/1.2 bold navy
 * title 28px under each.
 *
 * "Reels" (CEO Videos, 9913:11040): #F0F9FF band, a light 16px intro under the
 * heading; a 792x470 feature (24/1.2 title over a 14px line) beside a 464px
 * column of list cards, 16px apart: white, 1px #F2F2F2, 24px corners, 12px
 * padding, a 168x120 thumbnail (16px corners, 31px play) 20px from a 16/1.4
 * bold navy title over a 14px #737373 line.
 *
 * At 1440: 96px bands, 80px sides, a 48/1.2 heading 48px over the videos.
 *
 * @package threeddx
 */

$layout  = get_sub_field( 'layout' ) ?: 'bento';
$heading = get_sub_field( 'heading' );
$intro   = get_sub_field( 'intro' );
$videos  = get_sub_field( 'videos' );
$band    = threeddx_band();

$videos = is_array( $videos ) ? array_values( $videos ) : array();
$bg     = array(
	'bento'     => 'bg-[linear-gradient(180deg,#FFFFFF,#F0F9FF)]',
	'cinematic' => 'bg-white',
	'reels'     => 'bg-[#F0F9FF]',
);

/**
 * One video tile: thumbnail, optional shade, play button, optional caption.
 *
 * @param array  $video   Row: image, title, meta, link.
 * @param string $classes Extra classes for the tile.
 * @param array  $o       play (px), icon colour class, shade (bool), caption html, play position classes.
 */
$tile = function ( $video, $classes, $o ) {
	$url   = $video['link']['url'] ?? '';
	$title = $video['title'] ?? '';
	$size  = $o['play'];
	$icon  = '<svg style="width:' . round( $size / 2 ) . 'px;height:' . round( $size / 2 ) . 'px" viewBox="0 0 36 36" fill="none" aria-hidden="true"><path d="M7.5 7.485c0-1.457 0-2.185.304-2.587a1.5 1.5 0 0 1 1.107-.592c.502-.03 1.108.374 2.32 1.182l15.774 10.516c1.001.667 1.502 1.001 1.677 1.422a1.5 1.5 0 0 1 0 1.149c-.175.42-.676.755-1.677 1.422L11.23 30.513c-1.212.808-1.818 1.212-2.32 1.182a1.5 1.5 0 0 1-1.107-.592c-.304-.402-.304-1.13-.304-2.587V7.485Z" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>';
	$play  = '<span class="vg-play pointer-events-none absolute ' . $o['at'] . ' flex items-center justify-center" style="width:' . $size . 'px;height:' . $size . 'px" aria-hidden="true"><span class="vg-pulse absolute inset-0 rounded-full bg-white"></span><span class="relative flex h-full w-full items-center justify-center rounded-full bg-white ' . $o['icon'] . ' transition-transform duration-300 group-hover:scale-110">' . $icon . '</span></span>';
	$img   = ! empty( $video['image']['url'] ) ? '<img src="' . esc_url( $video['image']['url'] ) . '" alt="' . esc_attr( threeddx_image_alt( $video['image'], $title ) ) . '" class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-105" loading="lazy">' : '';
	$shade = ! empty( $o['shade'] ) ? '<span class="pointer-events-none absolute inset-0 bg-[linear-gradient(180deg,rgba(3,26,38,0)_25%,rgba(3,26,38,0.9)_100%)]" aria-hidden="true"></span>' : '';
	$tag   = $url ? 'a href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer" data-vg-video' : 'div';
	$end   = $url ? 'a' : 'div';
	$label = $url ? ' aria-label="' . esc_attr( sprintf( /* translators: %s: video title. */ __( 'Play video: %s', 'threeddx' ), $title ) ) . '"' : '';
	return '<' . $tag . $label . ( $o['attr'] ?? '' ) . ' class="group relative block overflow-hidden bg-primary-950 ' . $classes . '">' . $img . $shade . $play . ( $o['caption'] ?? '' ) . '</' . $end . '>';
};
?>

<section class="<?php echo esc_attr( $band['class'] ); ?> <?php echo esc_attr( $bg[ $layout ] ?? 'bg-white' ); ?> font-sans [font-optical-sizing:none]"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 md:gap-12 md:px-10 xl:px-20">

		<?php if ( $heading || $intro ) : ?>
			<div class="flex flex-col gap-4"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php if ( $heading ) : ?>
					<h2 class="text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[40px] xl:text-[48px]"><?php echo wp_kses_post( $heading ); ?></h2>
				<?php endif; ?>
				<?php if ( $intro ) : ?>
					<p class="max-w-[760px] text-base font-light leading-[1.4] tracking-[-0.16px] text-[#525252] [&_strong]:font-bold [&_strong]:text-primary-950"><?php echo wp_kses( $intro, array( 'strong' => array() ) ); ?></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( 'bento' === $layout && $videos ) : ?>
			<?php $feature = array_shift( $videos ); ?>
			<div class="grid gap-6 lg:grid-cols-2"<?php echo threeddx_reveal_group( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php
				echo $tile( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					$feature,
					'aspect-[628/552] rounded-3xl',
					array(
						'play'    => 72,
						'icon'    => 'text-primary-500',
						'shade'   => true,
						'at'      => 'left-1/2 top-[43%] -translate-x-1/2 -translate-y-1/2',
						'caption' => '<span class="absolute inset-x-0 bottom-0 flex flex-col gap-2 px-6 pb-6 md:px-10"><span class="text-sm font-medium leading-[1.4] text-[#8BD7FD]">1</span><span class="text-xl font-bold !leading-[1.2] text-white md:text-2xl">' . esc_html( $feature['title'] ?? '' ) . '</span></span>',
					)
				);
				?>
				<div class="grid gap-6 md:grid-cols-2">
					<?php foreach ( $videos as $i => $video ) : ?>
						<?php
						echo $tile( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							$video,
							'aspect-[302/264] rounded-3xl',
							array(
								'play'    => 44,
								'icon'    => 'text-primary-500',
								'shade'   => true,
								'at'      => 'right-[22px] top-[22px]',
								'caption' => '<span class="absolute inset-x-0 bottom-0 flex flex-col gap-2 px-6 pb-6"><span class="text-sm font-medium leading-[1.4] text-[#8BD7FD]">' . ( $i + 2 ) . '</span><span class="text-base font-medium leading-[1.4] tracking-[-0.16px] text-white">' . esc_html( $video['title'] ?? '' ) . '</span></span>',
							)
						);
						?>
					<?php endforeach; ?>
				</div>
			</div>

		<?php elseif ( 'cinematic' === $layout && $videos ) : ?>
			<div class="grid gap-8 md:grid-cols-2"<?php echo threeddx_reveal_group( 'card', '', false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- outline off: no hover border on these video cards. ?>>
				<?php foreach ( $videos as $video ) : ?>
					<div class="flex flex-col gap-7">
						<?php echo $tile( $video, 'aspect-[624/351] rounded-3xl', array( 'play' => 72, 'icon' => 'text-secondary-500', 'shade' => false, 'at' => 'left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<h3 class="text-xl font-bold !leading-[1.2] text-primary-950 md:text-2xl"><?php echo esc_html( $video['title'] ?? '' ); ?></h3>
					</div>
				<?php endforeach; ?>
			</div>

		<?php elseif ( 'reels' === $layout && $videos ) : ?>
			<?php $feature = array_shift( $videos ); ?>
			<div class="grid gap-6 lg:grid-cols-[792fr_464fr]"<?php echo threeddx_reveal_group( 'card', '', false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the hover outline goes on each video, not on the side list as a whole (Aia, 2026-12-18). ?>>
				<?php
				echo $tile( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					$feature,
					'aspect-[4/3] rounded-3xl md:aspect-[792/470] lg:aspect-auto lg:min-h-[470px]',
					array(
						'play'    => 72,
						'icon'    => 'text-primary-500',
						'shade'   => true,
						'attr'    => threeddx_card_outline(),
						'at'      => 'left-1/2 top-[41.5%] -translate-x-1/2 -translate-y-1/2',
						'caption' => '<span class="absolute inset-x-0 bottom-0 flex flex-col gap-2 px-6 pb-6 md:px-10"><span class="text-xl font-bold !leading-[1.2] text-white md:text-2xl">' . esc_html( $feature['title'] ?? '' ) . '</span>' . ( ! empty( $feature['meta'] ) ? '<span class="text-sm font-medium leading-[1.4] text-white/85">' . esc_html( $feature['meta'] ) . '</span>' : '' ) . '</span>',
					)
				);
				?>
				<div class="flex flex-col gap-4">
					<?php foreach ( $videos as $video ) : ?>
						<div class="flex flex-1 items-center gap-5 rounded-3xl border border-[#F2F2F2] bg-white p-3"<?php echo threeddx_card_outline(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
							<?php echo $tile( $video, 'h-[86px] w-[120px] flex-none rounded-2xl md:h-[120px] md:w-[168px]', array( 'play' => 31, 'icon' => 'text-primary-500', 'shade' => true, 'at' => 'left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<div class="flex flex-col gap-1.5">
								<h3 class="text-base font-bold leading-[1.4] tracking-[-0.16px] text-primary-950"><?php echo esc_html( $video['title'] ?? '' ); ?></h3>
								<?php if ( ! empty( $video['meta'] ) ) : ?>
									<p class="text-sm font-medium leading-[1.4] text-[#737373]"><?php echo esc_html( $video['meta'] ); ?></p>
								<?php endif; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>

	</div>
</section>
