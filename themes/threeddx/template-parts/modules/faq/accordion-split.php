<?php
/**
 * FAQ: Accordion, "Split" layout (faq_accordion, layout_style = split).
 *
 * 2026 home page FAQ (Figma 7974:43041): a 440px column with the eyebrow,
 * heading, description and a cyan pill, 120px from the questions. The open
 * question is a white card with a soft shadow, 12px corners and a minus;
 * closed ones are rows with a pale blue rule and a plus. One opens at a
 * time (the one marked "Open by default", else the first), the answer's
 * height eases open. Behaviour: src/js/components/home-final.js.
 *
 * With a Visual (iSmile, Figma 9123:46983) the section is a pale blue band
 * that sits flush with its neighbours, a faded 780x700 photo fills its
 * bottom-left corner under a wider 471px intro.
 *
 * @package threeddx
 */

$eyebrow     = get_sub_field( 'eyebrow' );
$heading     = get_sub_field( 'heading' );
$description = get_sub_field( 'description' );
$button      = get_sub_field( 'button' );
$faqs        = is_array( get_sub_field( 'faqs' ) ) ? array_values( array_filter( get_sub_field( 'faqs' ), fn( $f ) => ! empty( $f['question'] ) ) ) : array();
$uid         = 'hf-faq-' . get_row_index();
$icons       = get_template_directory_uri() . '/assets/home-final/icons/';
$visual      = get_sub_field( 'visual' );

$open = 0;
foreach ( $faqs as $i => $faq ) {
	if ( ! empty( $faq['open_by_default'] ) ) {
		$open = $i;
		break;
	}
}
?>
<section class="hf-section hf-faq<?php echo ! empty( $visual['url'] ) ? ' hf-faq--visual section-panel' : ''; ?>">
	<?php if ( ! empty( $visual['url'] ) ) : ?>
		<img class="hf-faq__visual no-hover-zoom" src="<?php echo esc_url( $visual['url'] ); ?>" alt="" loading="lazy" aria-hidden="true">
	<?php endif; ?>
	<div class="hf-faq__intro">
		<div class="hf-faq__intro-text" data-hf-reveal>
			<?php if ( $eyebrow ) : ?>
				<p class="hf-faq__eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
			<?php endif; ?>
			<?php if ( $heading ) : ?>
				<h2 class="hf-faq__title"><?php echo esc_html( $heading ); ?></h2>
			<?php endif; ?>
			<?php if ( $description ) : ?>
				<p class="hf-faq__desc"><?php echo esc_html( $description ); ?></p>
			<?php endif; ?>
		</div>
		<?php threeddx_pill( $button['link'] ?? null, 'cyan' ); ?>
	</div>

	<div class="hf-faq__list" data-hf-faq>
		<?php foreach ( $faqs as $i => $faq ) : ?>
			<?php $is_open = $i === $open; ?>
			<div class="hf-faq__item<?php echo $is_open ? ' is-open' : ''; ?>">
				<h3 class="hf-faq__q">
					<button type="button" id="<?php echo esc_attr( "{$uid}-q{$i}" ); ?>" aria-expanded="<?php echo $is_open ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( "{$uid}-a{$i}" ); ?>">
						<span><?php echo esc_html( $faq['question'] ); ?></span>
						<img class="hf-faq__icon hf-faq__icon--minus no-hover-zoom" src="<?php echo esc_url( $icons . 'faq-minus.svg' ); ?>" width="23" height="50" alt="">
						<img class="hf-faq__icon hf-faq__icon--plus no-hover-zoom" src="<?php echo esc_url( $icons . 'faq-plus.svg' ); ?>" width="23" height="50" alt="">
					</button>
				</h3>
				<div class="hf-faq__a" id="<?php echo esc_attr( "{$uid}-a{$i}" ); ?>" role="region" aria-labelledby="<?php echo esc_attr( "{$uid}-q{$i}" ); ?>">
					<div class="hf-faq__a-inner">
						<?php echo threeddx_paragraphs( $faq['answer'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</section>
