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

// "Panel" (2026 home page Business Partner box, Figma 7974:43035); see cta-container-panel.php.
if ( 'panel' === get_sub_field( 'layout_style' ) ) {
	include __DIR__ . '/cta-container-panel.php';
	return;
}

$badge_text       = get_sub_field( 'badge_text' );
$title            = get_sub_field( 'title' );
$subheading       = get_sub_field( 'subheading' );
$description      = get_sub_field( 'description' );
$text_color       = get_sub_field( 'text_color' );
$is_wide          = (bool) get_sub_field( 'wide' );
$is_medium        = ! $is_wide && (bool) get_sub_field( 'medium' );
$figma_padding    = (bool) get_sub_field( 'figma_padding' );
$copy_width       = (int) get_sub_field( 'copy_width' );
$button           = get_sub_field( 'button' );
$secondary_button = get_sub_field( 'secondary_button' );
$tertiary_button  = get_sub_field( 'tertiary_button' );
$bg_image         = get_sub_field( 'bg_image' );
$corner_class     = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );
// Batch 3 (Guided Surgery, Figma 8202:36005): the panel is a fixed 551px at 1440, 20px under the heading. Figma 2026-12: the 419px copy block sits centred in it (66px above and below), so at 1440 the padding drops to 66px and the panel stays 551px instead of growing to 580.
$min_height       = (int) get_sub_field( 'min_height' );
// Batch 4 (Guided Surgery Kits, Figma 9123:50414): related-solution tags under the buttons.
$tags             = array_values( array_filter( (array) get_sub_field( 'tags' ), fn( $t ) => ! empty( $t['text'] ) ) );
$band             = threeddx_band();

$heading_width = 0;
if ( is_page( 'removable-restorations' ) && 0 === strpos( wp_strip_all_tags( (string) $title ), 'Support Every Stage of Treatment' ) ) {
	// Removable Restorations closing CTA, Figma 7518:41476.
	$badge_text = 'Ready when you are';
	$title = 'Support Every Stage of Treatment<br><span class="text-primary-500">With 3DDX Removable Restorations</span>';
	$heading_width = 759;
	$copy_width = 870;
}

$bg_url      = ! empty( $bg_image['url'] ) ? $bg_image['url'] : null;
if ( is_page( 'contact-us' ) ) {
	// The Contact page ends with a single CTA and a 64px gap above it.
	$band = array( 'class' => 'band', 'style' => '--band-pt:64px;--band-pb:96px;' );
	$bg_url = get_theme_file_uri( 'assets/figma-2026-12/cta/contact-us.png' );
} elseif ( ! empty( $args['article_closing_cta'] ) ) {
	$bg_url = get_theme_file_uri( 'assets/figma-2026-12/cta/articles.png' );
}
$has_bg = ! empty( $bg_url );
$native_photo = $has_bg && is_page( array( 'night-guards-splints', 'implant-supported-restorations' ) );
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
	// Batch 1 Figma (8630:8418): CTA buttons are full pills, 20px side padding.
	$base = 'inline-flex h-[46px] items-center justify-center gap-2.5 rounded-full px-5 text-base font-medium leading-[1.4] tracking-[-0.16px] transition-colors duration-300';

	switch ( $style ) {
		case 'secondary':
			return $base . ' bg-primary-500 text-white hover:bg-primary-600';
		case 'outline':
			return $is_light
				? $base . ' border border-white text-white shadow-[0_8px_32px_rgba(4,135,179,0.2)] hover:bg-white/10'
				: $base . ' border border-neutral-900 text-neutral-900 hover:bg-neutral-900 hover:text-white';
		case 'text':
			return $is_light
				? 'text-sm font-semibold text-white underline underline-offset-4'
				: 'text-sm font-semibold text-primary-600 underline underline-offset-4';
		case 'primary':
		default:
			return $base . ' px-5 bg-secondary-500 text-white hover:bg-secondary-600';
	}
};

$arrows = array(
	'arrow-right' => '<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>',
	'arrow-left'  => '<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6-6 6 6 6"/></svg>',
);
?>

<section class="<?php echo esc_attr( $band['class'] ); ?> max-w-7xl mx-auto px-4 sm:px-6 md:px-10 xl:px-20 font-sans"<?php echo $band['style'] || $min_height ? ' style="' . esc_attr( $band['style'] . ( $min_height ? '--cta-min-h:' . $min_height . 'px' : '' ) ) . '"' : ''; ?>>
	<div
		class="relative overflow-hidden <?php echo $native_photo ? 'cta-native-photo' : 'bg-cover bg-center'; ?> px-6 py-16 text-center [font-optical-sizing:none] <?php echo $min_height ? 'flex flex-col justify-center xl:min-h-[var(--cta-min-h)]' : ''; ?> <?php echo $figma_padding ? 'md:px-20 md:py-[74px]' : 'md:p-20'; ?><?php echo $min_height >= 551 && ! $figma_padding ? ' xl:py-[66px]' : ''; ?> <?php echo $has_bg ? '' : 'bg-primary-50 border border-primary-100'; ?> <?php echo esc_attr( $corner_class ?: 'rounded-[32px]' ); ?>"
		<?php if ( $has_bg && ! $native_photo ) : ?>
			style="background-image: url('<?php echo esc_url( $bg_url ); ?>');"
		<?php endif; ?>
	>
		<?php if ( $native_photo ) : ?>
			<img class="cta-native-photo__image no-hover-zoom" src="<?php echo esc_url( $bg_url ); ?>" alt="" loading="lazy">
		<?php elseif ( $has_bg ) : ?>
			<div class="absolute inset-0 "></div>
		<?php endif; ?>

		<div class="relative z-10 mx-auto flex flex-col items-center <?php echo $is_wide ? 'max-w-[1054px]' : ( $is_medium ? 'max-w-[962px]' : ( $has_buttons ? 'max-w-[759px]' : 'max-w-[956px]' ) ); ?>">

			<?php if ( $badge_text ) : ?>
				<span class="mb-4 inline-flex items-center rounded-[40px] border px-[13px] py-[9px] text-base font-medium leading-[1.4] tracking-[-0.16px] <?php echo $is_light ? 'border-white/[0.12] bg-white/[0.08] text-white backdrop-blur-md' : 'border-primary-500/30 bg-white text-primary-500'; ?>">
					<?php echo esc_html( $badge_text ); ?>
				</span>
			<?php endif; ?>

			<?php if ( $title ) : ?>
				<h2 class="text-3xl font-bold !leading-[1.2] tracking-[-0.03em] [text-wrap:balance] md:text-[40px] xl:text-[48px] xl:[text-wrap:wrap] <?php echo $is_light ? 'text-white' : 'text-primary-950'; ?>"<?php echo $heading_width ? ' style="max-width:' . esc_attr( $heading_width ) . 'px"' : ''; ?>>
					<?php echo nl2br( $title );?>
				</h2>
			<?php endif; ?>

			<?php if ( $subheading ) : ?>
				<p class="mt-5 text-xl font-bold !leading-[1.2] md:text-2xl <?php echo $is_light ? 'text-[#E6E6E6]' : 'text-neutral-900'; ?>">
					<?php echo esc_html( $subheading ); ?>
				</p>
			<?php endif; ?>

			<?php if ( $description ) : ?>
				<?php // Figma: 20px under the heading; at 1440 the heading wraps where Figma does (no balancing). ?>
				<p class="mt-5 text-[18px] font-medium leading-[1.4] md:text-xl <?php echo $has_buttons ? 'mb-10' : ''; ?> <?php echo $is_light ? 'text-[#E6E6E6]' : 'text-[#4D4D4D]'; ?>"<?php echo $copy_width ? ' style="max-width:' . esc_attr( $copy_width ) . 'px"' : ''; ?>>
					<?php echo nl2br( esc_html( $description ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</p>
			<?php endif; ?>

			<?php if ( $has_buttons ) : ?>
				<div class="flex flex-wrap items-center justify-center gap-4 md:gap-6">

					<?php if ( ! empty( $button['link']['url'] ) ) : ?>
						<?php
						$style = ! empty( $button['style'] ) ? $button['style'] : 'primary';
						$icon  = ! empty( $button['icon'] ) ? $button['icon'] : 'none';
						$target = threeddx_is_external_url( $button['link']['url'] ?? '' ) ? '_blank' : ( ! empty( $button['link']['target'] ) ? $button['link']['target'] : '_self' );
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
						$target = threeddx_is_external_url( $secondary_button['link']['url'] ?? '' ) ? '_blank' : ( ! empty( $secondary_button['link']['target'] ) ? $secondary_button['link']['target'] : '_self' );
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
						$target = threeddx_is_external_url( $tertiary_button['link']['url'] ?? '' ) ? '_blank' : ( ! empty( $tertiary_button['link']['target'] ) ? $tertiary_button['link']['target'] : '_self' );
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

			<?php if ( $tags ) : ?>
				<?php // 40px under the buttons: 38px pills, 12px apart, 1px white at 20%, 14/1.4 medium. ?>
				<ul class="mt-10 flex flex-wrap justify-center gap-3">
					<?php foreach ( $tags as $tag ) : ?>
						<li class="rounded-full border px-4 py-2 text-sm font-medium leading-[1.4] <?php echo $is_light ? 'border-white/20 text-white' : 'border-primary-950/20 text-primary-950'; ?>"><?php echo esc_html( $tag['text'] ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

		</div>
	</div>
</section>
