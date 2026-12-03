<?php
/**
 * Logos: Partner Grid layout (logos_grid).
 *
 * 2026 home page Educational Partner (Figma 7974:42843, "Rows": 80px-tall
 * logos in centred rows of 5 and 4 over a faint world map rising from the
 * bottom) and Industry Partners (7974:42948, "Grid": six equal 327:161
 * cells over a globe). Styles: src/scss/components/_home-final.scss.
 *
 * @package threeddx
 */

$heading  = get_sub_field( 'heading' );
$style    = 'rows' === get_sub_field( 'style' ) ? 'rows' : 'grid';
$bg_image = get_sub_field( 'background_image' );
$bg_pos   = 'bottom' === get_sub_field( 'background_position' ) ? 'bottom' : 'top';
$logos    = is_array( get_sub_field( 'logos' ) ) ? array_values( array_filter( get_sub_field( 'logos' ), fn( $l ) => ! empty( $l['logo']['url'] ) ) ) : array();

// Rows: chunk the logos by the "Logos per Row" sizes (e.g. "5,4"); leftovers repeat the last size.
$rows = array( $logos );
if ( 'rows' === $style ) {
	$sizes = array_values( array_filter( array_map( 'absint', explode( ',', (string) get_sub_field( 'row_sizes' ) ) ) ) );
	$sizes = $sizes ? $sizes : array( 5 );
	$rows  = array();
	$rest  = $logos;
	$n     = 0;
	while ( $rest ) {
		$size   = $sizes[ min( $n++, count( $sizes ) - 1 ) ];
		$rows[] = array_splice( $rest, 0, $size );
	}
}

$render_logo = function ( $item ) {
	$img = sprintf(
		'<img class="no-hover-zoom" src="%s" alt="%s" width="%d" height="%d" loading="lazy">',
		esc_url( $item['logo']['url'] ),
		esc_attr( ! empty( $item['name'] ) ? $item['name'] : ( $item['logo']['alt'] ?? '' ) ),
		(int) ( $item['logo']['width'] ?? 0 ),
		(int) ( $item['logo']['height'] ?? 0 )
	);
	if ( ! empty( $item['url'] ) ) {
		printf( '<a class="hf-logos__item" href="%s" target="_blank" rel="noopener noreferrer">%s</a>', esc_url( $item['url'] ), $img ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	} else {
		printf( '<div class="hf-logos__item">%s</div>', $img ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
};
?>
<section class="hf-section hf-logos hf-logos--<?php echo esc_attr( $style ); ?>">
	<?php if ( ! empty( $bg_image['url'] ) ) : ?>
		<img class="hf-logos__bg hf-logos__bg--<?php echo esc_attr( $bg_pos ); ?> no-hover-zoom" src="<?php echo esc_url( $bg_image['url'] ); ?>" alt="" aria-hidden="true" loading="lazy">
	<?php endif; ?>

	<?php if ( $heading ) : ?>
		<h2 class="hf-logos__title" data-hf-reveal><?php echo esc_html( $heading ); ?></h2>
	<?php endif; ?>

	<div class="hf-logos__body" data-hf-reveal>
		<?php foreach ( $rows as $row ) : ?>
			<div class="hf-logos__row">
				<?php foreach ( $row as $item ) { $render_logo( $item ); } ?>
			</div>
		<?php endforeach; ?>
	</div>
</section>
