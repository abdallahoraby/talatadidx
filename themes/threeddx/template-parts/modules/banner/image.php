<?php
/**
 * Banner: Image layout (banner_image).
 *
 * A finished artwork banner (e.g. the 2026 home page 3DDX AI banner, Figma
 * 7974:43004, 1320 x 205 at 1440 with 16px corners), optionally linked, with
 * an optional taller crop for phones.
 *
 * @package threeddx
 */

$image        = get_sub_field( 'image' );
$mobile_image = get_sub_field( 'mobile_image' );
$link         = get_sub_field( 'link' );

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
