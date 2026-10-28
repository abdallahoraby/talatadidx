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

	<?php // Full-bleed backdrop (All-on-X hub, Figma Batch 1 8630:9990): the whole header (utility bar + nav) floats over the photo, which covers the 600px hero under a rgba(5,33,43,.1) veil. Below the 107px header the copy sits at the bottom of an 80px-padded box, and Figma's copy ends with a blank 28px line, so its last text line sits 108px above the hero's bottom at 1440. ?>
	<section class="relative flex flex-col overflow-hidden text-center min-h-[520px] md:min-h-[560px] xl:min-h-[600px] <?php echo esc_attr( $corner_class ); ?>">

		<div class="absolute inset-0 bg-[#071c26]" aria-hidden="true">
			<?php if ( $bg_image ) : ?>
				<img
					src="<?php echo esc_url( $bg_image['url'] ); ?>"
					alt=""
					class="absolute inset-0 h-full w-full object-cover"
					fetchpriority="high"
					loading="eager"
				>
			<?php endif; ?>
			<?php if ( $glow ) : ?>
				<?php // Figma 8086:63652 / 8086:63655: a 317px fade to black along the bottom, then an 867 × 910 #0A91B0 ellipse blurred by 365px whose top sits 424px down (107px header + 317), 338px from the left at 1440. ?>
				<div class="absolute inset-x-0 bottom-0 h-[317px] bg-gradient-to-b from-transparent to-black to-[89.423%]"></div>
				<div class="pointer-events-none absolute left-[calc(50%-382px)] top-[424px] h-[910px] w-[867px] rounded-full bg-[#0A91B0] blur-[365px]"></div>
			<?php else : ?>
				<div class="absolute inset-0 bg-[rgba(5,33,43,0.1)]"></div>
			<?php endif; ?>
		</div>

		<?php // Glow: Figma centres a 165px copy box in the space under the header, so the heading's top sits 271px down and longer copy runs on below it. ?>
		<div class="relative z-10 flex flex-1 items-center justify-center px-4 pb-12 pt-[148px] md:px-10 md:pb-20 xl:p-20 <?php echo $glow ? 'xl:items-start xl:pt-[271px]' : 'xl:items-end xl:pb-[108px] xl:pt-[187px]'; ?>">
			<?php // Figma's copy box is 879 wide on All-on-X, 868 on the Batch 2 heroes. ?>
			<div class="mx-auto w-full <?php echo $glow ? 'max-w-[868px]' : 'max-w-[879px]'; ?>">

				<?php if ( $heading || $heading_accent ) : ?>
					<<?php echo esc_html( $heading_tag ); ?> class="text-[40px] font-bold leading-[1.1] tracking-[-2px] text-white md:text-[52px] md:!leading-[56px] xl:text-[64px]">
						<?php if ( $heading ) : ?>
							<span class="text-primary-500"><?php echo esc_html( $heading ); ?></span>
						<?php endif; ?>
						<?php if ( $heading_accent ) : ?>
							<?php echo esc_html( $heading_accent ); ?>
						<?php endif; ?>
					</<?php echo esc_html( $heading_tag ); ?>>
				<?php endif; ?>

				<?php if ( $subheading || $description ) : ?>
					<div class="mt-5 font-medium leading-[1.4] text-white md:min-h-[130px]">
						<?php if ( $subheading ) : ?>
							<p class="text-xl leading-[1.4]<?php echo $glow ? '' : ' md:text-[24px]'; ?>"><?php echo esc_html( $subheading ); ?></p>
						<?php endif; ?>
						<?php if ( $description ) : ?>
							<?php // Figma leaves a blank 24px line between the two. ?>
							<?php // Phones: 18px, under the 20px subheading (text-lg is 24px in this theme). ?>
							<p class="<?php echo $subheading ? ( $glow ? 'mt-6 md:mt-7' : 'mt-6 md:mt-[33.6px]' ) : ''; ?> text-[18px] leading-[1.4] md:text-xl md:leading-[1.4]"><?php echo esc_html( $description ); ?></p>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $button['link']['url'] ) ) : ?>
					<div class="mt-8 flex justify-center">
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
