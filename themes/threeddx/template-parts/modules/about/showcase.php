<?php
/**
 * About: Showcase layout (about_showcase).
 *
 * 2026 home page "About 3DDX" (Figma 7974:42681): a white panel with 100px
 * top corners over the hero's pale blue, the giant words "About" and "3DDX"
 * either side of a floating product video (Figma "Implant Bars + Model",
 * 735 x 1021 at left 399 / top -241, clipped at the panel's top edge), then
 * the text + button beside two counting stats, and a full-width product
 * line-up faded in from white.
 *
 * Compact layout (Figma 7974:42681, updated Dec 2026): with no video, poster
 * or scroll frames and no second word, there is no model stage. The single
 * word becomes a 112px gradient heading above the text, the panel is 630 tall
 * and the line-up is a 1440 x 703 crop. Styles: src/scss/components/_home-final.scss;
 * the count-up is in src/js/components/home-final.js.
 *
 * @package threeddx
 */

$word_1       = get_sub_field( 'word_1' );
$word_2       = get_sub_field( 'word_2' );
$video        = get_sub_field( 'video' );
$poster       = get_sub_field( 'poster' );
$text         = get_sub_field( 'text' );
$button       = get_sub_field( 'button' );
$stats        = is_array( get_sub_field( 'stats' ) ) ? get_sub_field( 'stats' ) : array();
$bottom_image = get_sub_field( 'bottom_image' );
$is_home_about = is_front_page();

if ( $is_home_about ) {
	$stats = array(
		array(
			'number' => 20,
			'suffix' => '+',
			'label'  => esc_html__( 'years in', 'threeddx' ) . '<br>' . esc_html__( 'Digital Dentistry', 'threeddx' ),
		),
		array(
			'number' => 600,
			'suffix' => 'k+',
			'label'  => esc_html__( 'Services fulfilled', 'threeddx' ),
		),
	);
}

$poster_url = ! empty( $poster['url'] ) ? $poster['url'] : '';

// Scroll animation: a numbered WebP sequence bundled with the theme
// (assets/home-final/frames/<name>/f000.webp ...), drawn on a canvas by
// home-final.js as the section scrolls. It replaces the looping video.
$frames_name  = sanitize_key( (string) get_sub_field( 'scroll_frames' ) );
$frames_count = ! $is_home_about && $frames_name ? count( (array) glob( get_template_directory() . "/assets/home-final/frames/$frames_name/f*.webp" ) ) : 0;
$frames_base  = get_template_directory_uri() . "/assets/home-final/frames/$frames_name/";
$frames_label = 'magnetix' === $frames_name
	? __( 'MagnetiX™ stackable guide system: prosthesis and guide layers stacking onto implants in the jaw', 'threeddx' )
	: trim( wp_strip_all_tags( "$word_1 $word_2" ) );
$compact = $is_home_about || ( ! $video && ! $poster_url && ! $frames_count && '' === trim( (string) $word_2 ) );
?>
<section class="hf-section hf-about<?php echo $compact ? ' hf-about--compact' : ''; ?><?php echo $is_home_about ? ' hf-about--home' : ''; ?>">
	<div class="hf-about__panel">
		<?php if ( ! $compact ) : ?>
		<div class="hf-about__stage">
			<?php if ( $video || $poster_url || $frames_count ) : ?>
				<?php // The scroll-frame canvas carries the product picture, so it is labelled; a poster/video on its own is decorative. ?>
				<div class="hf-about__media<?php echo $frames_count ? ' hf-about__media--frames' : ''; ?>"<?php echo $frames_count ? '' : ' aria-hidden="true"'; ?>>
					<?php if ( $poster_url ) : ?>
						<img class="no-hover-zoom" src="<?php echo esc_url( $poster_url ); ?>" alt="" loading="lazy">
					<?php endif; ?>
					<?php if ( $frames_count ) : ?>
						<canvas role="img" aria-label="<?php echo esc_attr( $frames_label ); ?>" data-hf-frames="<?php echo esc_url( $frames_base ); ?>" data-count="<?php echo esc_attr( $frames_count ); ?>" width="1102" height="1531"></canvas>
					<?php elseif ( $video ) : ?>
						<video data-hf-video autoplay muted loop playsinline preload="metadata" tabindex="-1">
							<source src="<?php echo esc_url( $video ); ?>" type="<?php echo esc_attr( str_ends_with( strtolower( $video ), '.webm' ) ? 'video/webm' : 'video/mp4' ); ?>">
						</video>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<?php if ( $word_1 || $word_2 ) : ?>
				<h2 class="hf-about__words">
					<span class="hf-about__word hf-about__word--1" data-hf-reveal><?php echo esc_html( $word_1 ); ?></span>
					<span class="hf-about__word hf-about__word--2" data-hf-reveal><?php echo esc_html( $word_2 ); ?></span>
				</h2>
			<?php endif; ?>
		</div>
		<?php endif; ?>

		<div class="hf-about__body">
			<div class="hf-about__copy" data-hf-reveal>
				<?php if ( $is_home_about ) : ?>
					<h2 class="hf-about__heading"><?php esc_html_e( '3DDX', 'threeddx' ); ?></h2>
					<div class="hf-about__text">
						<p><?php echo wp_kses( __( 'With more than <strong>20+</strong> years of experience and more than <b>600000</b> services fulfilled, 3DDX has been a market leader in digital dentistry and restorative solutions.', 'threeddx' ), array( 'strong' => array(), 'b' => array() ) ); ?></p>
						<p><?php esc_html_e( 'Our in-house teams of dentists, prosthodontists, and technicians have been committed to high-quality, customer-focused support, helping dental professionals worldwide achieve efficiency, accuracy, and better patient outcomes.', 'threeddx' ); ?></p>
						<p><?php esc_html_e( 'We always strive to innovate and adapt to advanced technologies in order to provide our clients with the most accurate and reliable digital dental solutions.', 'threeddx' ); ?></p>
					</div>
				<?php else : ?>
					<?php if ( $compact && $word_1 ) : ?>
						<h2 class="hf-about__heading"><?php echo esc_html( $word_1 ); ?></h2>
					<?php endif; ?>
					<?php if ( $text ) : ?>
						<div class="hf-about__text"><?php echo wp_kses_post( $text ); ?></div>
					<?php endif; ?>
					<?php threeddx_pill( $button['link'] ?? null, 'orange' ); ?>
				<?php endif; ?>
			</div>

			<?php if ( $stats ) : ?>
				<dl class="hf-about__stats">
					<?php foreach ( $stats as $stat ) : ?>
						<?php $number = isset( $stat['number'] ) && '' !== $stat['number'] ? (float) $stat['number'] : null; ?>
						<div class="hf-about__stat" data-hf-reveal>
							<dt class="hf-about__stat-value">
								<?php if ( null !== $number ) : ?>
									<span data-hf-count="<?php echo esc_attr( $number ); ?>"><?php echo esc_html( $number + 0 ); ?></span><?php echo esc_html( $stat['suffix'] ?? '' ); ?>
								<?php endif; ?>
							</dt>
							<dd class="hf-about__stat-label"><?php echo wp_kses( $stat['label'] ?? '', array( 'br' => array() ) ); ?></dd>
						</div>
					<?php endforeach; ?>
				</dl>
			<?php endif; ?>
		</div>
	</div>

	<?php if ( ! empty( $bottom_image['url'] ) ) : ?>
		<div class="hf-about__lineup">
			<img
				class="no-hover-zoom"
				src="<?php echo esc_url( $bottom_image['url'] ); ?>"
				alt="<?php echo esc_attr( $bottom_image['alt'] ?? '' ); ?>"
				width="<?php echo esc_attr( $bottom_image['width'] ?? 1440 ); ?>"
				height="<?php echo esc_attr( $bottom_image['height'] ?? 703 ); ?>"
				loading="lazy"
			>
		</div>
	<?php endif; ?>
</section>
