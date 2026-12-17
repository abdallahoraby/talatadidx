<?php
/**
 * Cards: Centered Hero layout (cards_centered-hero).
 *
 * Contact Us and the Legal pages. Figma of 24 Nov 2026 (Contact 9931:11067,
 * Privacy Policy V2 11148:15738, Terms V2 11148:15457, License 10350:15001)
 * draws them as the shared page hero (_page-hero.scss): the black header band,
 * a 600px photo with 32px bottom corners and, left-aligned at x80 and centred
 * in the photo, a "Home › {Label}" breadcrumb (14/1.4 light), 16px under it a
 * 52/56 bold heading and, 20px under that, the 16/1.4 medium text in a 130px
 * box. The old "Height" field no longer applies.
 *
 * Without a photo (Legal pages, Figma of 17 Dec 2026: License 11294:14724) the
 * header is compact: 370px in all, a navy-to-teal gradient under the darken
 * tone, the copy 64px from the top and bottom and the text box not reserved.
 *
 * @package threeddx
 */

$label   = get_sub_field( 'label' );
$heading = get_sub_field( 'heading' );
$text    = get_sub_field( 'text' );
$image   = get_sub_field( 'background_image' );
?>

<section class="page-hero<?php echo empty( $image['url'] ) ? ' page-hero--compact' : ''; ?> text-left font-sans [font-optical-sizing:none]"<?php echo threeddx_motion_section( 'load' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

	<div class="page-hero__media" aria-hidden="true">
		<?php if ( ! empty( $image['url'] ) ) : ?>
			<img
				src="<?php echo esc_url( $image['url'] ); ?>"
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
			<nav class="mb-4 xl:mb-[17px] flex flex-wrap items-center gap-1 text-sm font-light leading-[1.4] text-white" aria-label="Breadcrumb"<?php echo threeddx_motion( array( 'y' => 16, 'delay' => 250, 'duration' => 450 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-flex min-h-[24px] items-center md:min-h-0"><?php esc_html_e( 'Home', 'threeddx' ); ?></a>
				<span aria-hidden="true">›</span>
				<span aria-current="page"><?php echo esc_html( $label ? $label : get_the_title() ); ?></span>
			</nav>
			<?php if ( $heading ) : ?>
				<h1 class="text-[36px] font-bold leading-[1.1] tracking-[-2px] text-white md:text-[52px] md:!leading-[56px]"<?php echo threeddx_motion( array( 'clip' => true, 'y' => 32, 'delay' => 350, 'duration' => 650 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $heading ); ?></h1>
			<?php endif; ?>
			<?php if ( $text ) : ?>
				<p class="mt-5 text-base font-medium leading-[1.4] tracking-[-0.16px] text-white<?php echo empty( $image['url'] ) ? '' : ' xl:min-h-[130px]'; ?>"<?php echo threeddx_motion( array( 'y' => 24, 'delay' => 480, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $text ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>
