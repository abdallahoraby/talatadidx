<?php
/**
 * Before-and-after slider with fixed image layers.
 *
 * @package threeddx
 */

$before = $args['before'];
$after  = $args['after'];
?>
<div class="bac__slider <?php echo esc_attr( $args['class'] ?? '' ); ?>" data-compare-slider>
  <div class="bac__layer bac__layer--after">
    <img src="<?php echo esc_url( $after['url'] ); ?>"
      alt="<?php echo esc_attr( threeddx_image_alt( $after, $args['after_alt'] ) ); ?>"
      width="<?php echo esc_attr( $after['width'] ?? '' ); ?>"
      height="<?php echo esc_attr( $after['height'] ?? '' ); ?>" class="bac__img bac__img--after no-hover-zoom"
      draggable="false" loading="lazy">
  </div>
  <div class="bac__layer bac__layer--before">
    <img src="<?php echo esc_url( $before['url'] ); ?>"
      alt="<?php echo esc_attr( threeddx_image_alt( $before, $args['before_alt'] ) ); ?>"
      width="<?php echo esc_attr( $before['width'] ?? '' ); ?>"
      height="<?php echo esc_attr( $before['height'] ?? '' ); ?>" class="bac__img bac__img--before no-hover-zoom"
      draggable="false" loading="lazy">
  </div>
  <span class="bac__label bac__label--before" aria-hidden="true"><?php echo esc_html( $args['before_label'] ?? __( 'Before', 'threeddx' ) ); ?></span>
  <span class="bac__label bac__label--after" aria-hidden="true"><?php echo esc_html( $args['after_label'] ?? __( 'After', 'threeddx' ) ); ?></span>
  <div class="bac__handle" data-compare-handle role="slider" tabindex="0"
    aria-label="<?php echo esc_attr( $args['aria_label'] ); ?>"
    aria-valuemin="0" aria-valuemax="100" aria-valuenow="50">
    <span class="bac__knob">
      <img
        src="<?php echo esc_url( get_template_directory_uri() . '/assets/figma-2026-12/before-after/arrows.svg' ); ?>"
        width="18" height="12" alt="" class="bac__arrows no-hover-zoom" draggable="false">
    </span>
  </div>
</div>
