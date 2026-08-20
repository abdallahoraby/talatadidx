<?php
/**
 * Workflow: Hero Banner layout (workflow_hero-banner).
 *
 * A centered, dark full-bleed hero for workflow landing pages (e.g. the
 * "All-on-X Solutions" page) — heading + accent word, subheading,
 * description, and an optional CTA.
 *
 * @package threeddx
 */

$is_h1          = get_sub_field( 'is_h1' );
$heading        = get_sub_field( 'heading' );
$heading_accent = get_sub_field( 'heading_accent' );
$subheading     = get_sub_field( 'subheading' );
$description    = get_sub_field( 'description' );
$bg_image       = get_sub_field( 'background_image' );
$button         = get_sub_field( 'button' );
$corner_class   = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );

$heading_tag = $is_h1 ? 'h1' : 'h2';
?>

<section class="relative flex min-h-[560px] items-center overflow-hidden text-center md:min-h-[640px] <?php echo esc_attr( $corner_class ); ?>">

	<div class="absolute inset-0">
		<?php if ( $bg_image ) : ?>
			<img
				src="<?php echo esc_url( $bg_image['url'] ); ?>"
				alt="<?php echo esc_attr( $bg_image['alt'] ); ?>"
				class="h-full w-full object-cover"
				fetchpriority="high"
				loading="eager"
			>
		<?php else : ?>
			<div class="h-full w-full bg-[#071c26]"></div>
		<?php endif; ?>

		<div class="absolute inset-0 bg-gradient-to-br"></div>
	</div>

	<div class="relative z-10 mx-auto max-w-4xl px-6 py-16 md:px-16">

		<?php if ( $heading || $heading_accent ) : ?>
			<<?php echo esc_html( $heading_tag ); ?> class="text-4xl font-bold leading-tight text-white md:text-5xl lg:text-6xl">
				<?php if ( $heading ) : ?>
					<?php echo esc_html( $heading ); ?>
				<?php endif; ?>
				<?php if ( $heading_accent ) : ?>
					<span class="text-primary-300"><?php echo esc_html( $heading_accent ); ?></span>
				<?php endif; ?>
			</<?php echo esc_html( $heading_tag ); ?>>
		<?php endif; ?>

		<?php if ( $subheading ) : ?>
			<p class="mt-4 text-lg font-semibold text-white md:text-xl">
				<?php echo esc_html( $subheading ); ?>
			</p>
		<?php endif; ?>

		<?php if ( $description ) : ?>
			<p class="mx-auto mt-4 max-w-3xl leading-relaxed text-white/80">
				<?php echo esc_html( $description ); ?>
			</p>
		<?php endif; ?>

		<?php if ( $button ) : ?>
			<div class="mt-8 flex justify-center">
				<?php threeddx_button( $button ); ?>
			</div>
		<?php endif; ?>

	</div>

</section>
