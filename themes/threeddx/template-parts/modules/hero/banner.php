<?php
/**
 * Hero: Banner layout (hero_banner).
 *
 * @package threeddx
 */

$is_h1           = get_sub_field( 'is_h1' );
$bg_type         = get_sub_field( 'background_type' );
$bg_image        = get_sub_field( 'background_image' );
$bg_video        = get_sub_field( 'background_video' );
$bg_video_poster = get_sub_field( 'background_video_poster' );
$heading_line_1  = get_sub_field( 'heading_line_1' );
$heading_line_2  = get_sub_field( 'heading_line_2' );
$description     = get_sub_field( 'description' );
$button          = get_sub_field( 'button' );
$corner_class    = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );

$heading_tag = $is_h1 ? 'h1' : 'h2';

// "Home" (2026 home page, Figma 7974:42662): full-height video hero; see banner-home.php.
if ( 'home' === get_sub_field( 'layout_style' ) ) {
	include __DIR__ . '/banner-home.php';
	return;
}
?>
<section class="relative flex min-h-[600px] items-end overflow-hidden md:min-h-[720px] <?php echo esc_attr( $corner_class ); ?>">

	<div class="absolute inset-0">
		<?php if ( 'video' === $bg_type && $bg_video ) : ?>
			<video
				class="h-full w-full object-cover"
				autoplay
				muted
				loop
				playsinline
				<?php echo $bg_video_poster ? 'poster="' . esc_url( $bg_video_poster['url'] ) . '"' : ''; ?>
			>
				<source src="<?php echo esc_url( $bg_video ); ?>" type="video/mp4">
			</video>
		<?php elseif ( $bg_image ) : ?>
			<img
				src="<?php echo esc_url( $bg_image['url'] ); ?>"
				alt="<?php echo esc_attr( $bg_image['alt'] ); ?>"
				class="h-full w-full object-cover"
				fetchpriority="high"
				loading="eager"
			>
		<?php else : ?>
			<div class="h-full w-full bg-neutral-950"></div>
		<?php endif; ?>

		<div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent"></div>
	</div>

	<div class="relative z-10 max-w-2xl px-6 py-12 md:px-16 md:py-16">
		<?php if ( $heading_line_1 || $heading_line_2 ) : ?>
			<<?php echo esc_html( $heading_tag ); ?> class="font-display uppercase text-display-30 text-white md:text-display-40 xl:text-display-64">
				<?php if ( $heading_line_1 ) : ?>
					<?php echo esc_html( $heading_line_1 ); ?><br>
				<?php endif; ?>
				<?php if ( $heading_line_2 ) : ?>
					<span class="text-primary-300"><?php echo esc_html( $heading_line_2 ); ?></span>
				<?php endif; ?>
			</<?php echo esc_html( $heading_tag ); ?>>
		<?php endif; ?>

		<?php if ( $description ) : ?>
			<p class="mt-4 text-paragraph text-white/80"><?php echo esc_html( $description ); ?></p>
		<?php endif; ?>

		<?php if ( $button ) : ?>
			<div class="mt-6">
				<?php threeddx_button( $button ); ?>
			</div>
		<?php endif; ?>
	</div>

</section>
