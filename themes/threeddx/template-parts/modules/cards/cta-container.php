<?php
/**
 * Cards: CTA Container layout (cards_cta-container).
 *
 * Dynamic banner that covers three variants driven purely by content:
 *  - Dark image banner, no buttons (e.g. an informational "surgical guides" callout)
 *  - Dark image banner with a primary + secondary button pair
 *  - Light, no-image banner (falls back to the section's own light-blue background)
 *
 * @package threeddx
 */

$badge_text       = get_sub_field( 'badge_text' );
$title            = get_sub_field( 'title' );
$subheading       = get_sub_field( 'subheading' );
$description      = get_sub_field( 'description' );
$text_color       = get_sub_field( 'text_color' );
$button           = get_sub_field( 'button' );
$secondary_button = get_sub_field( 'secondary_button' );
$tertiary_button  = get_sub_field( 'tertiary_button' );
$bg_image         = get_sub_field( 'bg_image' );
$corner_class     = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );

$bg_url      = ! empty( $bg_image['url'] ) ? $bg_image['url'] : null;
$has_bg      = ! empty( $bg_url );
$has_buttons = ! empty( $button['link']['url'] ) || ! empty( $secondary_button['link']['url'] ) || ! empty( $tertiary_button['link']['url'] );

// Text color is an explicit editorial choice, not inferred from whether a
// background image is set — an image-less banner can still want light text
// (e.g. over the section's own dark fallback), and vice versa. Rows saved
// before this field existed have no value here, so they fall back to the
// old has-background-image behavior to keep their current appearance.
$is_light = empty( $text_color ) ? $has_bg : ( 'light' === $text_color );

// Per-style button classes, aware of the light/dark text choice. A closure
// (not a named function) so this file stays safe to include more than once
// per page.
$cta_button_class = function ( $style ) use ( $is_light ) {
	$base = 'inline-flex items-center justify-center gap-2 rounded-xl px-6 py-3.5 text-sm transition-colors duration-300';

	switch ( $style ) {
		case 'secondary':
			return $base . ' bg-primary-500 text-white hover:bg-primary-600';
		case 'outline':
			return $is_light
				? $base . ' border border-white/70 text-white hover:bg-white/10'
				: $base . ' border border-neutral-900 text-neutral-900 hover:bg-neutral-900 hover:text-white';
		case 'text':
			return $is_light
				? 'text-sm font-semibold text-white underline underline-offset-4'
				: 'text-sm font-semibold text-primary-600 underline underline-offset-4';
		case 'primary':
		default:
			return $base . ' bg-secondary-500 text-white hover:bg-secondary-600';
	}
};

$arrows = array(
	'arrow-right' => '<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>',
	'arrow-left'  => '<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6-6 6 6 6"/></svg>',
);
?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 lg:px-16 update-padding font-sans">
	<div
		class="relative overflow-hidden rounded-[2.5rem] bg-cover bg-center px-6 py-24 text-center md:px-16 border-primary-100 border-2 <?php echo $has_bg ? '' : 'bg-primary-50 border border-primary-100'; ?> <?php echo esc_attr( $corner_class ); ?>"
		<?php if ( $has_bg ) : ?>
			style="background-image: url('<?php echo esc_url( $bg_url ); ?>');"
		<?php endif; ?>
	>
		<?php if ( $has_bg ) : ?>
			<div class="absolute inset-0 "></div>
		<?php endif; ?>

		<div class="relative z-10 mx-auto flex flex-col items-center">

			<?php if ( $badge_text ) : ?>
				<span class="mb-6 inline-flex items-center rounded-full border px-4 py-1.5 font-medium <?php echo $is_light ? 'border-white/20 bg-white/10 text-white/90 backdrop-blur-md' : 'border-primary-200 bg-white text-primary-600'; ?>">
					<?php echo esc_html( $badge_text ); ?>
				</span>
			<?php endif; ?>

			<?php if ( $title ) : ?>
				<h2 class="mb-4 text-3xl font-bold leading-tight tracking-tight md:text-5xl <?php echo $is_light ? 'text-white' : 'text-dark'; ?>">
					<?php echo nl2br( $title );?>
				</h2>
			<?php endif; ?>

			<?php if ( $subheading ) : ?>
				<p class="mb-4 text-xl font-bold md:text-2xl <?php echo $is_light ? 'text-neutral-300' : 'text-neutral-900'; ?>">
					<?php echo esc_html( $subheading ); ?>
				</p>
			<?php endif; ?>

			<?php if ( $description ) : ?>
				<p class="text-lg leading-relaxed md:text-xl <?php echo $has_buttons ? 'mb-8' : ''; ?> <?php echo $is_light ? 'text-white/90 max-w-4xl' : 'text-disc max-w-4xl'; ?>">
					<?php echo nl2br( esc_html( $description ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</p>
			<?php endif; ?>

			<?php if ( $has_buttons ) : ?>
				<div class="flex flex-wrap items-center justify-center gap-4">

					<?php if ( ! empty( $button['link']['url'] ) ) : ?>
						<?php
						$style = ! empty( $button['style'] ) ? $button['style'] : 'primary';
						$icon  = ! empty( $button['icon'] ) ? $button['icon'] : 'none';
						$target = ! empty( $button['link']['target'] ) ? $button['link']['target'] : '_self';
						?>
						<a
							href="<?php echo esc_url( $button['link']['url'] ); ?>"
							target="<?php echo esc_attr( $target ); ?>"
							<?php echo '_blank' === $target ? 'rel="noopener noreferrer"' : ''; ?>
							class="<?php echo esc_attr( $cta_button_class( $style ) ); ?>"
						>
							<?php echo esc_html( $button['link']['title'] ?: 'Learn More' ); ?>
							<?php if ( isset( $arrows[ $icon ] ) ) : ?>
								<?php echo $arrows[ $icon ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<?php endif; ?>
						</a>
					<?php endif; ?>

					<?php if ( ! empty( $secondary_button['link']['url'] ) ) : ?>
						<?php
						$style = ! empty( $secondary_button['style'] ) ? $secondary_button['style'] : 'outline';
						$icon  = ! empty( $secondary_button['icon'] ) ? $secondary_button['icon'] : 'none';
						$target = ! empty( $secondary_button['link']['target'] ) ? $secondary_button['link']['target'] : '_self';
						?>
						<a
							href="<?php echo esc_url( $secondary_button['link']['url'] ); ?>"
							target="<?php echo esc_attr( $target ); ?>"
							<?php echo '_blank' === $target ? 'rel="noopener noreferrer"' : ''; ?>
							class="<?php echo esc_attr( $cta_button_class( $style ) ); ?>"
						>
							<?php echo esc_html( $secondary_button['link']['title'] ?: 'Learn More' ); ?>
							<?php if ( isset( $arrows[ $icon ] ) ) : ?>
								<?php echo $arrows[ $icon ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<?php endif; ?>
						</a>
					<?php endif; ?>

					<?php if ( ! empty( $tertiary_button['link']['url'] ) ) : ?>
						<?php
						$style = ! empty( $tertiary_button['style'] ) ? $tertiary_button['style'] : 'outline';
						$icon  = ! empty( $tertiary_button['icon'] ) ? $tertiary_button['icon'] : 'none';
						$target = ! empty( $tertiary_button['link']['target'] ) ? $tertiary_button['link']['target'] : '_self';
						?>
						<a
							href="<?php echo esc_url( $tertiary_button['link']['url'] ); ?>"
							target="<?php echo esc_attr( $target ); ?>"
							<?php echo '_blank' === $target ? 'rel="noopener noreferrer"' : ''; ?>
							class="<?php echo esc_attr( $cta_button_class( $style ) ); ?>"
						>
							<?php echo esc_html( $tertiary_button['link']['title'] ?: 'Learn More' ); ?>
							<?php if ( isset( $arrows[ $icon ] ) ) : ?>
								<?php echo $arrows[ $icon ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<?php endif; ?>
						</a>
					<?php endif; ?>

				</div>
			<?php endif; ?>

		</div>
	</div>
</section>

<style>
	.text-dark{
		color:#032B3C !important;
	}
	.text-disc{
		color:#4D4D4D;
	}
	.update-padding{
		padding-top: 5rem;
		padding-bottom: 3rem;
	}
	</style>
