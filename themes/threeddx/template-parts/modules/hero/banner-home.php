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
		<?php // The entrance plays on load from CSS alone (_home-motion.scss), so the copy is not data-hf-reveal. ?>
		<div class="hf-hero__copy">
			<?php if ( $heading_line_1 || $heading_line_2 ) : ?>
				<?php
				// One masked span per word, so the words can rise in turn. Screen
				// readers get the plain title; the split copy is aria-hidden.
				$hero_title = trim( $heading_line_1 . ' ' . $heading_line_2 );
				$hero_words = preg_split( '/\s+/', $hero_title );
				?>
				<<?php echo esc_html( $heading_tag ); ?> class="hf-hero__title">
					<span class="sr-only"><?php echo esc_html( $hero_title ); ?></span>
					<span aria-hidden="true">
						<?php foreach ( $hero_words as $i => $word ) : ?>
							<span class="hf-word" style="--i: <?php echo (int) $i; ?>"><span><?php echo esc_html( $word ); ?></span></span>
						<?php endforeach; ?>
					</span>
				</<?php echo esc_html( $heading_tag ); ?>>
			<?php endif; ?>
			<?php echo threeddx_paragraphs( $intro, 'hf-hero__lead' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>

		<?php if ( ! empty( $button['link']['url'] ) || ! empty( $secondary_button['link']['url'] ) ) : ?>
			<div class="hf-hero__actions">
				<?php threeddx_pill( $button['link'] ?? null, 'orange' ); ?>
				<?php threeddx_pill( $secondary_button['link'] ?? null, 'outline' ); ?>
			</div>
		<?php endif; ?>
	</div>
</section>
