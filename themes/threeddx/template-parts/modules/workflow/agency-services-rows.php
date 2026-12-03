<?php
/**
 * Workflow: Agency Services, "Alternating Rows" layout.
 *
 * All-on-X hub (Figma 7671:14182): heading and description side by side, then
 * one row per card -- photo on one half, icon + title + description + button
 * on the other, swapping sides every row -- then the CTA as a full-width photo
 * banner. Included from agency-services.php, which has already read the
 * fields into its variables; not a layout of its own.
 *
 * The three parts are the shared components in template-parts/components/,
 * which the Batch 2 pages also use as standalone layouts (Column: Section
 * Intro, Cards: Alternating Rows, Banner: Photo CTA).
 *
 * @package threeddx
 */

$row_button_label = get_sub_field( 'row_button_label' );
?>

<?php // Figma (Batch 1, 8630:9995): the whole block sits on a #F9FAFB panel straight under the hero, 60px of it above the intro and 80px below the CTA; the footer follows with no gap (see _agency-services.scss). ?>
<section class="agency-services agency-services--rows bg-[#F9FAFB] pb-10 pt-10 font-sans md:pb-20 xl:pt-[60px]">

	<?php
	get_template_part(
		'template-parts/components/section-intro',
		null,
		array(
			'heading'     => $heading,
			'description' => $description,
		)
	);
	?>

	<?php if ( ! empty( $cards ) ) : ?>
		<?php // Figma: 78px under the intro. ?>
		<div class="mt-10 xl:mt-[78px]">
			<?php
			get_template_part(
				'template-parts/components/alternating-rows',
				null,
				array(
					'rows'         => $cards,
					'button_label' => $row_button_label,
				)
			);
			?>
		</div>
	<?php endif; ?>

	<?php if ( $cta_heading || $cta_bg_url ) : ?>
		<?php // Figma: 68px under the rows block (78 under the last row, the block has 10px padding). ?>
		<div class="mt-10 xl:mt-[78px]">
			<?php
			get_template_part(
				'template-parts/components/cta-banner',
				null,
				array(
					'badge'       => $cta_badge,
					'heading'     => $cta_heading,
					'description' => $cta_description,
					'button'      => $cta_button,
					'image_url'   => $cta_bg_url,
					'height'      => 'fixed',
				)
			);
			?>
		</div>
	<?php endif; ?>

</section>
