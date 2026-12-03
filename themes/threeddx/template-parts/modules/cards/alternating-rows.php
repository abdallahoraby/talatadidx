<?php
/**
 * Cards: Alternating Rows layout (cards_alternating-rows).
 *
 * Photo / text rows that swap sides every row (Restorations hub, Figma
 * 8074:63355: Crowns & Bridges, Implant-Supported, Night Guards, Veneers,
 * Removable). Figma: the rows block starts 68px under the intro and has 10px
 * padding of its own, so the first row sits 78px down and 10px stays below
 * the last one.
 *
 * @package threeddx
 */

$background = get_sub_field( 'background' );
?>
<section class="section-panel alt-rows <?php echo 'white' === $background ? 'bg-white' : 'bg-neutral-50'; ?> pt-10 font-sans xl:pb-[10px] xl:pt-[78px]">
	<?php
	get_template_part(
		'template-parts/components/alternating-rows',
		null,
		array(
			'rows'         => get_sub_field( 'rows' ),
			'button_label' => get_sub_field( 'button_label' ),
		)
	);
	?>
</section>
