<?php
/**
 * Testimonial: Carousel, "Spotlight" layout (testimonial_carousel, layout_style = spotlight).
 *
 * 2026 home page testimonials (Figma 7974:42870): eyebrow + heading on the
 * left and the intro + outline button on the right of a navy gradient band,
 * then the cards over the band's pale #F0F9FF foot. The card in focus is
 * 614 x 454 with a 215px photo half over its top edge; its neighbours sit
 * either side at 73% scale, blurred. The arrows (or a swipe) slide the next
 * card into focus. Phones show the focused card only.
 * Behaviour: src/js/components/home-final.js; styles: _home-final.scss.
 *
 * @package threeddx
 */

$badge        = get_sub_field( 'badge' );
$heading      = get_sub_field( 'heading' );
$description  = get_sub_field( 'description' );
$button       = get_sub_field( 'button' );
$testimonials = is_array( get_sub_field( 'testimonials' ) ) ? array_values( get_sub_field( 'testimonials' ) ) : array();
if ( 'posts' === get_sub_field( 'source' ) ) { // Testimonials list in WP admin.
	$testimonials = threeddx_testimonial_rows( (int) get_sub_field( 'count' ) );
}
$icons        = get_template_directory_uri() . '/assets/home-final/icons/';
?>
<section id="testimonials" class="hf-section hf-testi<?php echo is_page( 'company' ) ? ' hf-testi--company' : ''; ?>" data-hf-spotlight style="scroll-margin-top: 120px; --hf-quote-line: url('<?php echo esc_url( $icons . 'quote-line.svg' ); ?>');" aria-roledescription="carousel" aria-label="<?php echo esc_attr( wp_strip_all_tags( $heading ? $heading : __( 'Testimonials', 'threeddx' ) ) ); ?>">
	<div class="hf-split-head hf-testi__head">
		<div class="hf-testi__heading" data-hf-reveal>
			<?php if ( $badge ) : ?>
				<p class="hf-testi__eyebrow"><?php echo esc_html( $badge ); ?></p>
			<?php endif; ?>
			<?php if ( $heading ) : ?>
				<h2 class="hf-testi__title"><?php echo wp_kses( $heading, array( 'br' => array() ) ); ?></h2>
			<?php endif; ?>
		</div>
		<div class="hf-testi__intro" data-hf-reveal>
			<?php echo threeddx_paragraphs( $description ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php threeddx_pill( $button['link'] ?? null, 'outline' ); ?>
		</div>
	</div>

	<div class="hf-testi__stage">
		<div class="hf-testi__track" data-hf-track>
			<?php foreach ( $testimonials as $i => $row ) : ?>
				<article class="hf-testi__card" data-hf-item aria-roledescription="slide">
					<?php if ( ! empty( $row['author_photo']['url'] ) ) : ?>
						<img class="hf-testi__photo no-hover-zoom" src="<?php echo esc_url( $row['author_photo']['url'] ); ?>" alt="<?php echo esc_attr( $row['author_name'] ?? '' ); ?>" loading="lazy">
					<?php endif; ?>
					<div class="hf-testi__who">
						<?php if ( ! empty( $row['author_name'] ) ) : ?>
							<p class="hf-testi__name"><?php echo esc_html( $row['author_name'] ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $row['author_role'] ) ) : ?>
							<p class="hf-testi__role"><?php echo esc_html( $row['author_role'] ); ?></p>
						<?php endif; ?>
					</div>
					<blockquote class="hf-testi__quote">
						<p><?php echo esc_html( trim( ( $row['quote_highlight'] ?? '' ) . ' ' . ( $row['quote_rest'] ?? '' ) ) ); ?></p>
					</blockquote>
				</article>
			<?php endforeach; ?>
		</div>

		<?php if ( count( $testimonials ) > 1 ) : ?>
			<div class="hf-arrows hf-testi__arrows">
				<button type="button" class="hf-arrow" data-hf-prev aria-label="<?php esc_attr_e( 'Previous testimonial', 'threeddx' ); ?>">
					<img class="no-hover-zoom" src="<?php echo esc_url( $icons . 'arrow-prev-dark.svg' ); ?>" width="63" height="49" alt="">
				</button>
				<button type="button" class="hf-arrow" data-hf-next aria-label="<?php esc_attr_e( 'Next testimonial', 'threeddx' ); ?>">
					<img class="no-hover-zoom" src="<?php echo esc_url( $icons . 'arrow-next-dark.svg' ); ?>" width="63" height="49" alt="">
				</button>
			</div>
		<?php endif; ?>
	</div>
</section>
