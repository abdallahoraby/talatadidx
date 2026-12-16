<?php
/**
 * Banner: Image layout (banner_image).
 *
 * Two forms:
 * - With a Heading: the 2026 home page 3DDX AI banner (Figma 10926:14131), a
 *   black 205px box with 16px corners: the image as a 330 x 205 visual on the
 *   left, 40px gap, heading (Inter Bold 40) and text (Inter Light 16, cyan
 *   spans allowed), and the link as an orange pill button 48px from the right.
 *   Phones stack it.
 * - Without: a finished artwork, optionally linked, with an optional taller
 *   crop for phones.
 *
 * @package threeddx
 */

$image        = get_sub_field( 'image' );
$mobile_image = get_sub_field( 'mobile_image' );
$link         = get_sub_field( 'link' );
$heading      = get_sub_field( 'heading' );
$text         = get_sub_field( 'text' );

if ( $heading ) :
	?>
<section class="hf-section hf-image-banner">
	<div class="hf-image-banner__box" data-hf-reveal>
		<?php if ( ! empty( $image['url'] ) ) : ?>
			<img class="hf-image-banner__visual no-hover-zoom" src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( $image['alt'] ?? '' ); ?>" width="330" height="205" loading="lazy">
		<?php endif; ?>
		<div class="hf-image-banner__text">
			<h2 class="hf-image-banner__heading"><?php echo esc_html( $heading ); ?></h2>
			<?php if ( $text ) : ?>
				<p class="hf-image-banner__desc"><?php echo wp_kses( $text, array( 'span' => array( 'class' => true ), 'br' => array() ) ); ?></p>
			<?php endif; ?>
		</div>
		<?php if ( ! empty( $link['url'] ) ) : ?>
			<a class="hf-image-banner__button" href="<?php echo esc_url( $link['url'] ); ?>" target="<?php echo esc_attr( $link['target'] ?: '_self' ); ?>">
				<?php echo esc_html( $link['title'] ?: __( 'Learn more', 'threeddx' ) ); ?>
				<img class="no-hover-zoom" src="<?php echo esc_url( get_template_directory_uri() . '/assets/figma-2026-12/home/arrow-narrow-right.svg' ); ?>" width="18" height="18" alt="">
			</a>
		<?php endif; ?>
	</div>
</section>
	<?php
	return;
endif;

if ( empty( $image['url'] ) ) {
	return;
}

$tag   = ! empty( $link['url'] ) ? 'a' : 'div';
$attrs = 'a' === $tag
	? sprintf( ' href="%s" target="%s"', esc_url( $link['url'] ), esc_attr( $link['target'] ?: '_self' ) ) . ( ! empty( $link['title'] ) ? ' aria-label="' . esc_attr( $link['title'] ) . '"' : '' )
	: '';
?>
<section class="hf-section hf-image-banner">
	<<?php echo $tag . $attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> class="hf-image-banner__link" data-hf-reveal>
		<picture>
			<?php if ( ! empty( $mobile_image['url'] ) ) : ?>
				<source media="(max-width: 767px)" srcset="<?php echo esc_url( $mobile_image['url'] ); ?>">
			<?php endif; ?>
			<img class="no-hover-zoom" src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( $image['alt'] ?? '' ); ?>" width="<?php echo esc_attr( $image['width'] ?? 1372 ); ?>" height="<?php echo esc_attr( $image['height'] ?? 213 ); ?>" loading="lazy">
		</picture>
	</<?php echo esc_html( $tag ); ?>>
</section>
