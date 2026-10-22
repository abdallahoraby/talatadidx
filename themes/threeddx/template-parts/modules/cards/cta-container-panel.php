<?php
/**
 * Cards: CTA Container, "Panel" layout (cards_cta-container, layout_style = panel).
 *
 * 2026 home page "Business Partner for all-round dental technology" (Figma
 * 7974:43035): a #FEE7DC panel with 24px corners and 40px padding on the
 * Human Element section's #FFF4EF, title (24px bold) and description (20px)
 * on the left, the orange pill button on the right. Stacks on phones.
 *
 * @package threeddx
 */

$title       = get_sub_field( 'title' );
$description = get_sub_field( 'description' );
$button      = get_sub_field( 'button' );
?>
<section class="hf-section hf-cta-panel">
	<div class="hf-cta-panel__box" data-hf-reveal>
		<div class="hf-cta-panel__copy">
			<?php if ( $title ) : ?>
				<h2 class="hf-cta-panel__title"><?php echo wp_kses_post( $title ); ?></h2>
			<?php endif; ?>
			<?php echo threeddx_paragraphs( $description, 'hf-cta-panel__text' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
		<?php threeddx_pill( $button['link'] ?? null, 'orange' ); ?>
	</div>
</section>
