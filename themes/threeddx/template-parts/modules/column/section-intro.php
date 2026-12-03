<?php
/**
 * Column: Section Intro layout (column_section-intro).
 *
 * Heading left, description right (Restorations hub, Figma 8074:63350:
 * "Restorative Excellence, Connected Workflow"). Usually followed by
 * Cards: Alternating Rows. Figma puts 60px of the #F9FAFB panel above it.
 *
 * @package threeddx
 */

$background = get_sub_field( 'background' );
?>
<section class="section-panel <?php echo 'white' === $background ? 'bg-white' : 'bg-neutral-50'; ?> pt-10 font-sans xl:pt-[60px]">
	<?php
	get_template_part(
		'template-parts/components/section-intro',
		null,
		array(
			'heading'     => get_sub_field( 'heading' ),
			'description' => get_sub_field( 'description' ),
		)
	);
	?>
</section>
