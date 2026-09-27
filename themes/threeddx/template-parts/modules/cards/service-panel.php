<?php
/**
 * Cards: Service Panel layout (cards_service-panel).
 *
 * "Photogrammetry Services" — a light-blue panel pairing a heading,
 * subheading, multi-paragraph description, and an optional button on the
 * left with an image filling the right side edge-to-edge.
 *
 * @package threeddx
 */

$heading      = get_sub_field( 'heading' );
$subheading   = get_sub_field( 'subheading' );
$description  = get_sub_field( 'description' );
$button       = get_sub_field( 'button' );
$image        = get_sub_field( 'image' );
$corner_class = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );

$arrows = array(
	'arrow-right' => '<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>',
	'arrow-left'  => '<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6-6 6 6 6"/></svg>',
);

$button_class = function ( $style ) {
	$base = 'inline-flex items-center justify-center gap-2 rounded-xl px-6 py-3 text-sm transition-colors duration-300';
	switch ( $style ) {
		case 'secondary':
			return $base . ' bg-primary-500 text-white hover:bg-primary-600';
		case 'outline':
			return $base . ' border border-neutral-900 text-neutral-900 hover:bg-neutral-900 hover:text-white';
		case 'text':
			return 'text-sm font-semibold text-primary-600 underline underline-offset-4';
		case 'primary':
		default:
			return $base . ' bg-secondary-500 text-white shadow-md hover:bg-secondary-600 hover:shadow-lg';
	}
};
?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 lg:px-20 font-sans">
	<?php // Figma: text column 607px, image column 672px (47.4 / 52.6), so the image sits at ~its natural shape with no side crop. ?>
	<div class="grid overflow-hidden rounded-[2.5rem] border border-primary-300 bg-primary-50 lg:grid-cols-[47.4fr_52.6fr] lg:items-stretch <?php echo esc_attr( $corner_class ); ?>">

		<div class="p-8 md:p-12 lg:py-16 lg:pl-16 lg:pr-10">

			<?php if ( $heading ) : ?>
				<h2 class="mb-4 text-3xl font-bold leading-tight md:text-5xl md:leading-[1.2]" data-title-reveal="soft">
					<?php echo wp_kses_post( $heading ); ?>
				</h2>
			<?php endif; ?>

			<?php if ( $subheading ) : ?>
				<p class="mb-8 text-xl text-neutral-700 text-xl font-medium">
					<?php echo esc_html( $subheading ); ?>
				</p>
			<?php endif; ?>

			<?php if ( $description ) :
				$paragraphs = preg_split( '/\r\n\s*\r\n|\n\s*\n/', trim( $description ) );
			?>
				<div class="space-y-7 text-neutral-600 text-xl">
					<?php foreach ( $paragraphs as $paragraph ) :
						$paragraph = trim( $paragraph );
						if ( '' === $paragraph ) {
							continue;
						}
					?>
						<p><?php echo nl2br( esc_html( $paragraph ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

		</div>

		<?php if ( ! empty( $image['url'] ) ) : ?>
			<div class="relative min-h-[320px] bg-neutral-100 lg:min-h-0 lg:aspect-[672/766]">
				<img
					src="<?php echo esc_url( $image['url'] ); ?>"
					alt="<?php echo esc_attr( $image['alt'] ?? '' ); ?>"
					class="h-full w-full object-cover"
					loading="lazy"
				>

				<?php if ( ! empty( $button['link']['url'] ) ) : ?>
					<?php
					$style  = ! empty( $button['style'] ) ? $button['style'] : 'primary';
					$icon   = ! empty( $button['icon'] ) ? $button['icon'] : 'arrow-right';
					$target = ! empty( $button['link']['target'] ) ? $button['link']['target'] : '_self';
					?>
					<a
						href="<?php echo esc_url( $button['link']['url'] ); ?>"
						target="<?php echo esc_attr( $target ); ?>"
						<?php echo '_blank' === $target ? 'rel="noopener noreferrer"' : ''; ?>
						class="absolute inset-x-8 bottom-8 lg:inset-x-[8%] lg:bottom-[75px] <?php echo esc_attr( $button_class( $style ) ); ?>"
					>
						<?php echo esc_html( $button['link']['title'] ?: 'Learn More' ); ?>
						<?php if ( isset( $arrows[ $icon ] ) ) : ?>
							<?php echo $arrows[ $icon ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php endif; ?>
					</a>
				<?php endif; ?>
			</div>
		<?php endif; ?>

	</div>
</section>

