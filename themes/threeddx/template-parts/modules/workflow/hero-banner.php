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
$full_bleed     = (bool) get_sub_field( 'full_bleed' );
// Batch 2 heroes (Restorative Solutions, Figma 8086:63651): bottom fade + cyan glow, copy higher, 20px subheading.
$glow           = $full_bleed && 'glow' === get_sub_field( 'backdrop' );
$corner_class   = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );

// Figma rounds the full-bleed hero's bottom corners at 32px at every width.
if ( $full_bleed && 'bottom' === get_sub_field( 'corner_rounding' ) ) {
	$corner_class = 'rounded-b-[32px]';
}

$heading_tag = $is_h1 ? 'h1' : 'h2';
?>

<?php if ( $full_bleed ) : ?>

	<?php // Hub hero (All-on-X 8630:9990, Restorative Solutions 8074:63343, Digital Solutions 10347:14277; Figma of 24 Nov 2026, _page-hero.scss): the copy is left-aligned at x80, 760px wide, centred in the 600px photo: a 52/56 bold heading (blue word, then white), 20px under it the subheading (24px on All-on-X, 20px on the Batch 2 hubs), a blank line of the same size, then the 20/1.4 description. ?>
	<section class="page-hero text-left"<?php echo threeddx_motion_section( 'load' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

		<div class="page-hero__media" aria-hidden="true">
			<?php if ( $bg_image ) : ?>
				<img
					src="<?php echo esc_url( $bg_image['url'] ); ?>"
					alt=""
					fetchpriority="high"
					loading="eager"
					<?php echo threeddx_motion( array( 'fade' => false, 'scale' => 1.06, 'end_scale' => 1, 'duration' => 1200, 'keep' => true, 'ease' => 'ease-out' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				>
			<?php endif; ?>
			<div class="page-hero__glow"></div>
		</div>

		<div class="page-hero__body">
			<div class="max-w-[760px]">

				<?php if ( $heading || $heading_accent ) : ?>
					<<?php echo esc_html( $heading_tag ); ?> class="text-[36px] font-bold leading-[1.1] tracking-[-2px] text-white md:text-[52px] md:!leading-[56px]"<?php echo threeddx_motion( array( 'clip' => true, 'y' => 32, 'delay' => 350, 'duration' => 650 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
						<?php if ( $heading ) : ?>
							<span class="text-primary-500"><?php echo esc_html( $heading ); ?></span>
						<?php endif; ?>
						<?php if ( $heading_accent ) : ?>
							<?php echo esc_html( $heading_accent ); ?>
						<?php endif; ?>
					</<?php echo esc_html( $heading_tag ); ?>>
				<?php endif; ?>

				<?php if ( $subheading || $description ) : ?>
					<div class="mt-5 font-medium leading-[1.4] text-white"<?php echo threeddx_motion( array( 'y' => 24, 'delay' => 480, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
						<?php if ( $subheading ) : ?>
							<p class="text-xl leading-[1.4]<?php echo $glow ? '' : ' md:text-[24px]'; ?>"><?php echo esc_html( $subheading ); ?></p>
						<?php endif; ?>
						<?php if ( $description ) : ?>
							<p class="<?php echo $subheading ? ( $glow ? 'mt-7' : 'mt-7 md:mt-[33.6px]' ) : ''; ?> text-[18px] leading-[1.4] md:text-xl md:leading-[1.4]"><?php echo esc_html( $description ); ?></p>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $button['link']['url'] ) ) : ?>
					<div class="mt-8 flex">
						<?php threeddx_button( $button ); ?>
					</div>
				<?php endif; ?>

			</div>
		</div>

	</section>

<?php else : ?>

<section class="relative flex items-center overflow-hidden text-center <?php echo esc_attr( $corner_class ); ?>">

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

	<div class="relative z-10 mx-auto max-w-4xl px-6 py-20 hero-mt-5">

		<?php if ( $heading || $heading_accent ) : ?>
			<<?php echo esc_html( $heading_tag ); ?> class="text-4xl font-bold leading-tight text-white md:text-5xl xl:text-6xl">
				<?php if ( $heading ) : ?>
					<span class="text-primary-500"><?php echo esc_html( $heading ); ?></span>
				<?php endif; ?>
				<?php if ( $heading_accent ) : ?>
					<?php echo esc_html( $heading_accent ); ?>
				<?php endif; ?>
			</<?php echo esc_html( $heading_tag ); ?>>
		<?php endif; ?>

		<?php if ( $subheading ) : ?>
			<p class="mt-4 text-lg font-normal text-white md:text-lg mb-8">
				<?php echo esc_html( $subheading ); ?>
			</p>
		<?php endif; ?>

		<?php if ( $description ) : ?>
			<p class="mx-auto font-medium mt-4 max-w-4xl text-xl leading-relaxed text-white">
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

<style>
	.hero-mt-5{
margin-top: 6rem;
	}
</style>

<?php endif; ?>
