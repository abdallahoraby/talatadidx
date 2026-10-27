<?php
/**
 * Cards: Service Panel layout (cards_service-panel).
 *
 * "Photogrammetry Services" — a light-blue panel pairing a heading,
 * subheading, multi-paragraph description, and an optional button on the
 * left with an image filling the right side edge-to-edge.
 *
 * Figma (2846:24372, at 1440px): a cyan-50 card with a 1px cyan-200 border and
 * 32px radius; a 506px text column inside 64px padding, the photo filling the
 * right 671px from edge to edge, and the button (564x46) over the photo, 64px
 * from the card's right and bottom edges, level with the last line of text.
 *
 * @package threeddx
 */

$heading      = get_sub_field( 'heading' );
$subheading   = get_sub_field( 'subheading' );
$description  = get_sub_field( 'description' );
$button       = get_sub_field( 'button' );
$image        = get_sub_field( 'image' );
$image_zoom   = (bool) get_sub_field( 'image_zoom' );
$corner_class = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );

$arrows = array(
	'arrow-right' => '<svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>',
	'arrow-left'  => '<svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6-6 6 6 6"/></svg>',
);

$button_class = function ( $style ) {
	$base = 'inline-flex min-h-[46px] items-center justify-center gap-2.5 rounded-full px-5 py-2.5 text-base font-medium leading-[1.4] tracking-[-0.16px] transition-colors duration-300';
	switch ( $style ) {
		case 'secondary':
			return $base . ' bg-primary-500 text-white hover:bg-primary-600';
		case 'outline':
			return $base . ' border border-neutral-900 text-neutral-900 hover:bg-neutral-900 hover:text-white';
		case 'text':
			return 'text-sm font-semibold text-primary-600 underline underline-offset-4';
		case 'primary':
		default:
			return $base . ' bg-secondary-500 text-white hover:bg-secondary-600 hover:shadow-lg';
	}
};
?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 xl:px-20 font-sans [font-optical-sizing:none]">
	<?php // Figma: a 607px text side (64px padding + 506px text) and the 671px photo; the card takes the text's height. ?>
	<div class="grid overflow-hidden border border-primary-200 bg-primary-50 lg:grid-cols-[minmax(0,607fr)_minmax(0,673fr)] <?php echo esc_attr( $corner_class ?: 'rounded-[32px]' ); ?>">

		<div class="p-6 md:p-12 xl:py-16 xl:pl-16 xl:pr-[37px]">

			<?php if ( $heading ) : ?>
				<h2 class="mb-4 text-3xl font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[48px]" data-title-reveal="soft">
					<?php echo wp_kses_post( $heading ); ?>
				</h2>
			<?php endif; ?>

			<?php if ( $subheading ) : ?>
				<p class="mb-8 text-[18px] font-medium leading-[1.4] text-[#4D4D4D] md:text-xl">
					<?php echo esc_html( $subheading ); ?>
				</p>
			<?php endif; ?>

			<?php if ( $description ) :
				$paragraphs = preg_split( '/\r\n\s*\r\n|\n\s*\n/', trim( $description ) );
			?>
				<div class="space-y-7 text-[18px] font-light leading-[1.4] text-[#4D4D4D] md:text-xl">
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
			<?php // "Image Hover: Zoom In Place": the photo zooms in on hover inside this frame, which clips it (_service-panel.scss). ?>
			<div class="relative aspect-[671/765] bg-neutral-100 lg:aspect-auto<?php echo $image_zoom ? ' sp-image-zoom' : ''; ?>">
				<img
					src="<?php echo esc_url( $image['url'] ); ?>"
					alt="<?php echo esc_attr( threeddx_image_alt( $image, $heading ) ); ?>"
					class="absolute inset-0 h-full w-full object-cover<?php echo $image_zoom ? ' no-hover-zoom' : ''; ?>"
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
						class="absolute inset-x-6 bottom-6 md:inset-x-12 md:bottom-12 xl:left-auto xl:right-16 xl:bottom-16 xl:w-[564px] <?php echo esc_attr( $button_class( $style ) ); ?>"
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

