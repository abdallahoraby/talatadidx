<?php
/**
 * Hero: Banner, "Home" layout (hero_banner, layout_style = home).
 *
 * 2026 home page hero (Figma 7974:42662, 1440 x 933): a muted, looping
 * background video runs underneath the header and content. A teal fade carries the heading,
 * lead paragraph and two pill buttons. Included from banner.php, which has
 * already read the shared fields. Styles: src/scss/components/_home-final.scss.
 *
 * @package threeddx
 */

$secondary_button = get_sub_field( 'secondary_button' );
// Older homepage content includes a second paragraph from the previous design.
$intro = preg_split( '/\n\s*\n/', trim( str_replace( "\r", '', (string) $description ) ), 2 )[0];
// The Home hero always has its header video: if the field is ever emptied (a script that
// re-saves the whole Page Builder drops file fields), fall back to the theme's copy.
if ( empty( $bg_video ) && 'image' !== $bg_type ) {
	$bg_video = get_template_directory_uri() . '/assets/home-v2/video/3ddx-website-header-2026.mp4';
}
$poster_url       = ! empty( $bg_video_poster['url'] ) ? $bg_video_poster['url'] : ( ! empty( $bg_image['url'] ) ? $bg_image['url'] : '' );
?>
<section class="hf-section hf-hero">
	<div class="hf-hero__media" aria-hidden="true">
		<?php if ( $bg_video ) : ?>
			<video class="hf-hero__video" autoplay muted loop playsinline preload="metadata" tabindex="-1"<?php echo $poster_url ? ' poster="' . esc_url( $poster_url ) . '"' : ''; ?>>
				<source src="<?php echo esc_url( $bg_video ); ?>" type="video/mp4">
			</video>
		<?php elseif ( $poster_url ) : ?>
			<img class="hf-hero__video no-hover-zoom" src="<?php echo esc_url( $poster_url ); ?>" alt="" fetchpriority="high">
		<?php endif; ?>
		<div class="hf-hero__fade"></div>
	</div>

	<div class="hf-hero__content">
		<div class="hf-hero__copy" data-hf-reveal>
			<?php if ( $heading_line_1 || $heading_line_2 ) : ?>
				<<?php echo esc_html( $heading_tag ); ?> class="hf-hero__title">
					<?php echo esc_html( trim( $heading_line_1 . ' ' . $heading_line_2 ) ); ?>
				</<?php echo esc_html( $heading_tag ); ?>>
			<?php endif; ?>
			<?php echo threeddx_paragraphs( $intro, 'hf-hero__lead' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>

		<?php if ( ! empty( $button['link']['url'] ) || ! empty( $secondary_button['link']['url'] ) ) : ?>
			<div class="hf-hero__actions" data-hf-reveal>
				<?php threeddx_pill( $button['link'] ?? null, 'orange' ); ?>
				<?php threeddx_pill( $secondary_button['link'] ?? null, 'outline' ); ?>
			</div>
		<?php endif; ?>
	</div>
</section>
