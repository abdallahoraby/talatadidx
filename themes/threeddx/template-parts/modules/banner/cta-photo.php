<?php
/**
 * Banner: Photo CTA layout (banner_cta-photo).
 *
 * Full-width photo card with a centred heading, description and one button
 * (Restorations hub, Figma 8074:63433: "Build Your Restorative Workflow with
 * Confidence"). Figma: 68px above the card and 80px below it on the #F9FAFB
 * panel; the footer follows with no gap.
 *
 * @package threeddx
 */

$background = get_sub_field( 'background' );
$image      = get_sub_field( 'background_image' );
?>
<section class="section-panel <?php echo 'white' === $background ? 'bg-white' : 'bg-neutral-50'; ?> pb-10 pt-10 font-sans md:pb-20 xl:pt-[68px]">
	<?php
	get_template_part(
		'template-parts/components/cta-banner',
		null,
		array(
			'badge'       => get_sub_field( 'badge' ),
			'heading'     => get_sub_field( 'heading' ),
			'description' => get_sub_field( 'description' ),
			'button'      => get_sub_field( 'button' ),
			'image_url'   => ! empty( $image['url'] ) ? $image['url'] : '',
		)
	);
	?>
</section>
