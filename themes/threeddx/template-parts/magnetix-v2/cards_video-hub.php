<?php
/**
 * MagnetiX Redesign: video hub (cards_video-hub).
 *
 * A cinema layout: the large player on the left, the playlist on the right.
 * Nothing loads until play is pressed; a playlist item swaps the player to
 * its video (YouTube/Vimeo embed, or a direct video file). Without
 * JavaScript, or for links it can't embed, items open their link in a new tab.
 *
 * @package threeddx
 */

$heading         = get_sub_field( 'heading' );
$featured_poster = get_sub_field( 'featured_poster' );
$featured_link   = get_sub_field( 'featured_link' );
$videos          = get_sub_field( 'videos' );
$videos          = is_array( $videos ) ? $videos : array();

$first_link = $featured_link;
foreach ( $videos as $video ) {
	if ( ! empty( $video['link'] ) ) {
		$first_link = $video['link'];
		break;
	}
}

$poster = ! empty( $featured_poster['url'] ) ? $featured_poster : ( ! empty( $videos[0]['thumbnail']['url'] ) ? $videos[0]['thumbnail'] : null );
?>

<section class="mx-section mx-dark mx-cinema" data-mx-cinema>
	<div class="mx-shell">
		<header class="mx-head">
			<?php threeddx_mx_eyebrow( __( 'Watch & learn', 'threeddx' ), 'dark' ); ?>
			<?php if ( $heading ) : ?>
				<h2 class="mx-h2" data-mx-split><?php echo wp_kses_post( $heading ); ?></h2>
			<?php endif; ?>
		</header>

		<div class="mx-cinema__grid">
			<div class="mx-cinema__stage" data-mx-stage data-mx-reveal>
				<?php if ( $poster ) : ?>
					<?php threeddx_mx_img( $poster, 'mx-cinema__poster' ); ?>
				<?php endif; ?>
				<span class="video-thumbnail-overlay video-thumbnail-overlay--scrim" aria-hidden="true"></span>
				<a
					class="mx-cinema__play"
					href="<?php echo esc_url( $first_link ? $first_link : '#' ); ?>"
					target="_blank"
					rel="noopener noreferrer"
					data-mx-play
					data-mx-src="<?php echo esc_url( $first_link ); ?>"
					aria-label="<?php esc_attr_e( 'Play video', 'threeddx' ); ?>"
				>
					<span class="mx-cinema__play-btn">
						<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
					</span>
				</a>
				<p class="mx-cinema__now mx-glass" data-mx-now><?php echo esc_html( ! empty( $videos[0]['title'] ) ? $videos[0]['title'] : '' ); ?></p>
			</div>

			<?php if ( $videos ) : ?>
				<ol class="mx-cinema__list">
					<?php foreach ( $videos as $i => $video ) : ?>
						<li data-mx-reveal style="--mx-delay:<?php echo (int) $i * 90; ?>ms">
							<a
								class="mx-clip<?php echo 0 === $i ? ' is-active' : ''; ?>"
								href="<?php echo esc_url( ! empty( $video['link'] ) ? $video['link'] : '#' ); ?>"
								target="_blank"
								rel="noopener noreferrer"
								data-mx-clip
								data-mx-src="<?php echo esc_url( ! empty( $video['link'] ) ? $video['link'] : '' ); ?>"
								data-mx-title="<?php echo esc_attr( ! empty( $video['title'] ) ? $video['title'] : '' ); ?>"
								<?php if ( ! empty( $video['thumbnail']['url'] ) ) : ?>
									data-mx-poster="<?php echo esc_url( $video['thumbnail']['url'] ); ?>"
								<?php endif; ?>
							>
								<span class="mx-clip__thumb">
									<?php if ( ! empty( $video['thumbnail']['url'] ) ) : ?>
										<?php threeddx_mx_img( $video['thumbnail'], '' ); ?>
									<?php endif; ?>
									<span class="video-thumbnail-overlay" aria-hidden="true"></span>
									<span class="mx-clip__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg></span>
								</span>
								<span class="mx-clip__meta">
									<?php if ( ! empty( $video['duration_label'] ) ) : ?>
										<span class="mx-clip__time"><?php echo esc_html( $video['duration_label'] ); ?></span>
									<?php endif; ?>
									<span class="mx-clip__title"><?php echo esc_html( isset( $video['title'] ) ? trim( $video['title'] ) : '' ); ?></span>
								</span>
							</a>
						</li>
					<?php endforeach; ?>
				</ol>
			<?php endif; ?>
		</div>
	</div>
</section>
