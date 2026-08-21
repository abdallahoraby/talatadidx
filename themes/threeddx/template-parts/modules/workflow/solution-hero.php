<?php
/**
 * Workflow: Solution Hero layout (workflow_solution-hero).
 *
 * Left-aligned dark hero for individual solution/product pages (e.g. the
 * "MagnetiX™ Guided Surgery" page) — breadcrumb trail, two-line heading,
 * a stack of description paragraphs, and a primary + secondary CTA pair.
 *
 * @package threeddx
 */

$breadcrumbs      = get_sub_field( 'breadcrumbs' );
$heading_line_1   = get_sub_field( 'heading_line_1' );
$heading_line_2   = get_sub_field( 'heading_line_2' );
$paragraphs       = get_sub_field( 'paragraphs' );
$button           = get_sub_field( 'button' );
$secondary_button = get_sub_field( 'secondary_button' );
$bg_image         = get_sub_field( 'background_image' );
$corner_class     = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );

$arrows = array(
	'arrow-right' => '<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>',
	'arrow-left'  => '<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6-6 6 6 6"/></svg>',
);

$button_class = function ( $style ) {
	$base = 'inline-flex items-center justify-center gap-2 rounded-xl px-6 py-3.5 text-sm font-semibold transition-colors duration-300';
	switch ( $style ) {
		case 'outline':
			return $base . ' border border-white/70 text-white hover:bg-white/10';
		case 'secondary':
			return $base . ' bg-primary-500 text-white hover:bg-primary-600';
		case 'primary':
		default:
			return $base . ' bg-secondary-500 text-white shadow-md hover:bg-secondary-600 hover:shadow-lg';
	}
};
?>

<section class="relative overflow-hidden text-left <?php echo esc_attr( $corner_class ); ?>">

	<div class="absolute inset-0">
		<?php if ( $bg_image ) : ?>
			<img
				src="<?php echo esc_url( $bg_image['url'] ); ?>"
				alt="<?php echo esc_attr( $bg_image['alt'] ); ?>"
				class="h-full w-full object-cover"
				fetchpriority="high"
				loading="eager"
			>
		<?php else : ?>
			<div class="h-full w-full bg-[#071c26]"></div>
		<?php endif; ?>
		<div class="absolute inset-0 bg-gradient-to-br from-[#071c26]/95 via-[#0a4458]/85 to-[#03141c]/95"></div>
	</div>

	<div class="relative z-10 mx-auto max-w-7xl px-4 py-16 sm:px-6 md:px-10 md:py-20 lg:px-16">

		<?php if ( ! empty( $breadcrumbs ) ) : ?>
			<nav class="mb-6 flex flex-wrap items-center gap-2 text-sm text-white/60" aria-label="Breadcrumb">
				<?php foreach ( $breadcrumbs as $index => $crumb ) :
					$is_last = $index === count( $breadcrumbs ) - 1;
				?>
					<?php if ( ! empty( $crumb['url'] ) && ! $is_last ) : ?>
						<a href="<?php echo esc_url( $crumb['url'] ); ?>" class="transition-colors hover:text-white">
							<?php echo esc_html( $crumb['label'] ); ?>
						</a>
					<?php else : ?>
						<span class="<?php echo $is_last ? 'text-white' : ''; ?>">
							<?php echo esc_html( $crumb['label'] ); ?>
						</span>
					<?php endif; ?>

					<?php if ( ! $is_last ) : ?>
						<span aria-hidden="true">/</span>
					<?php endif; ?>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>

		<?php if ( $heading_line_1 || $heading_line_2 ) : ?>
			<h1 class="max-w-3xl text-3xl font-bold leading-tight text-white md:text-4xl lg:text-5xl">
				<?php if ( $heading_line_1 ) : ?>
					<span class="block text-primary-300"><?php echo esc_html( $heading_line_1 ); ?></span>
				<?php endif; ?>
				<?php if ( $heading_line_2 ) : ?>
					<span class="block"><?php echo esc_html( $heading_line_2 ); ?></span>
				<?php endif; ?>
			</h1>
		<?php endif; ?>

		<?php if ( ! empty( $paragraphs ) ) : ?>
			<div class="mt-6 max-w-2xl space-y-4">
				<?php foreach ( $paragraphs as $paragraph ) : ?>
					<?php if ( ! empty( $paragraph['text'] ) ) : ?>
						<p class="leading-relaxed text-white/80">
							<?php echo esc_html( $paragraph['text'] ); ?>
						</p>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $button['link']['url'] ) || ! empty( $secondary_button['link']['url'] ) ) : ?>
			<div class="mt-8 flex flex-wrap items-center gap-4">

				<?php if ( ! empty( $button['link']['url'] ) ) : ?>
					<?php
					$style  = ! empty( $button['style'] ) ? $button['style'] : 'primary';
					$icon   = ! empty( $button['icon'] ) ? $button['icon'] : 'none';
					$target = ! empty( $button['link']['target'] ) ? $button['link']['target'] : '_self';
					?>
					<a
						href="<?php echo esc_url( $button['link']['url'] ); ?>"
						target="<?php echo esc_attr( $target ); ?>"
						<?php echo '_blank' === $target ? 'rel="noopener noreferrer"' : ''; ?>
						class="<?php echo esc_attr( $button_class( $style ) ); ?>"
					>
						<?php echo esc_html( $button['link']['title'] ?: 'Learn More' ); ?>
						<?php if ( isset( $arrows[ $icon ] ) ) : ?>
							<?php echo $arrows[ $icon ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php endif; ?>
					</a>
				<?php endif; ?>

				<?php if ( ! empty( $secondary_button['link']['url'] ) ) : ?>
					<?php
					$style  = ! empty( $secondary_button['style'] ) ? $secondary_button['style'] : 'outline';
					$icon   = ! empty( $secondary_button['icon'] ) ? $secondary_button['icon'] : 'none';
					$target = ! empty( $secondary_button['link']['target'] ) ? $secondary_button['link']['target'] : '_self';
					?>
					<a
						href="<?php echo esc_url( $secondary_button['link']['url'] ); ?>"
						target="<?php echo esc_attr( $target ); ?>"
						<?php echo '_blank' === $target ? 'rel="noopener noreferrer"' : ''; ?>
						class="<?php echo esc_attr( $button_class( $style ) ); ?>"
					>
						<?php echo esc_html( $secondary_button['link']['title'] ?: 'Learn More' ); ?>
						<?php if ( isset( $arrows[ $icon ] ) ) : ?>
							<?php echo $arrows[ $icon ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php endif; ?>
					</a>
				<?php endif; ?>

			</div>
		<?php endif; ?>

	</div>

</section>
