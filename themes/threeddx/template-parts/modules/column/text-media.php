<?php
/**
 * Column: Text + Media layout (column_text-media).
 *
 * @package threeddx
 */

$heading_line_1 = get_sub_field( 'heading_line_1' );
$heading_line_2 = get_sub_field( 'heading_line_2' );
$description    = get_sub_field( 'description' );
$buttons        = get_sub_field( 'buttons' );
$media_type     = get_sub_field( 'media_type' );
$image          = get_sub_field( 'image' );
$video          = get_sub_field( 'video' );
$video_poster   = get_sub_field( 'video_poster' );
$corner_class   = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );
?>
<section class="relative overflow-hidden bg-gradient-to-b from-neutral-950 to-neutral-900 px-6 py-16 md:px-16 xl:px-20 <?php echo esc_attr( $corner_class ); ?>">

	<div class="pointer-events-none absolute right-0 top-1/2 h-72 w-72 -translate-y-1/2 rounded-full bg-primary-500/30 blur-3xl"></div>

	<div class="relative z-10 grid items-center gap-lg md:grid-cols-2">
		<div>
			<?php if ( $heading_line_1 || $heading_line_2 ) : ?>
				<h2 class="font-display uppercase leading-tight text-display-24 text-white md:text-display-30">
					<?php if ( $heading_line_1 ) : ?>
						<?php echo esc_html( $heading_line_1 ); ?><br>
					<?php endif; ?>
					<?php if ( $heading_line_2 ) : ?>
						<?php echo esc_html( $heading_line_2 ); ?>
					<?php endif; ?>
				</h2>
			<?php endif; ?>

			<?php if ( $description ) : ?>
				<p class="mt-4 text-paragraph text-neutral-300"><?php echo esc_html( $description ); ?></p>
			<?php endif; ?>

			<?php if ( ! empty( $buttons ) ) : ?>
				<div class="mt-6 flex flex-wrap gap-3">
					<?php foreach ( $buttons as $button ) : ?>
						<?php threeddx_button( $button ); ?>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<div class="relative">
			<?php if ( 'video' === $media_type && $video ) : ?>
				<video
					class="w-full rounded-[32px]"
					autoplay
					muted
					loop
					playsinline
					<?php echo $video_poster ? 'poster="' . esc_url( $video_poster['url'] ) . '"' : ''; ?>
				>
					<source src="<?php echo esc_url( $video ); ?>" type="video/mp4">
				</video>
			<?php elseif ( $image ) : ?>
				<img
					src="<?php echo esc_url( $image['url'] ); ?>"
					alt="<?php echo esc_attr( $image['alt'] ); ?>"
					class="w-full rounded-2xl"
					loading="lazy"
				>
			<?php endif; ?>
		</div>
	</div>

</section>
