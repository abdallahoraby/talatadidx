<?php
/**
 * Columns: Numbered Cards + Video (columns_numbered-video).
 *
 * Figma "Review & Refine · Columns + Video" 9517:10533 (3DDX AI Planning):
 * a #F9FAFB band, 96/80 padding, 48px between blocks. Header: outlined badge,
 * 48px heading (accent part in blue), light 16px lead. Four white 302px
 * columns 24px apart (1px #BCE7FE border, 24px corners, 32px padding, 16px
 * gap): a 46px tinted number badge, a bold 20px title and light 16px text.
 * Then a 1280 x 720 video (28px corners, #032B3C 25% veil, 112px white play
 * button) and a centred pill button.
 *
 * The video plays in place: src/js/components/video-showcase.js handles every
 * [data-video-inline] stage. Styles live in this file (no build dependency).
 *
 * @package threeddx
 */

$badge       = (string) get_sub_field( 'badge' );
$heading     = (string) get_sub_field( 'heading' );
$description = (string) get_sub_field( 'description' );
$columns     = get_sub_field( 'columns' );
$video       = (string) get_sub_field( 'video' );
$poster      = get_sub_field( 'poster' );
$button      = get_sub_field( 'button' );
$band        = threeddx_band();

// "Plain [accent]" -> accent span.
$heading_html = preg_replace( '/\[(.+?)\]/', '<span class="nv__accent">$1</span>', esc_html( $heading ) );
$video_title  = trim( preg_replace( '/[\[\]]/', '', $heading ) );
?>
<section class="nv <?php echo esc_attr( $band['class'] ); ?>"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?>>
	<div class="nv__inner">
		<div class="nv__head">
			<?php if ( $badge ) : ?>
				<span class="nv__badge"><?php echo esc_html( $badge ); ?></span>
			<?php endif; ?>
			<?php if ( $heading ) : ?>
				<h2 class="nv__title"><?php echo $heading_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?></h2>
			<?php endif; ?>
			<?php if ( $description ) : ?>
				<p class="nv__lead"><?php echo esc_html( $description ); ?></p>
			<?php endif; ?>
		</div>

		<?php if ( $columns ) : ?>
			<ol class="nv__cols">
				<?php foreach ( $columns as $i => $col ) : ?>
					<li class="nv__col">
						<span class="nv__num" aria-hidden="true"><?php echo esc_html( $i + 1 ); ?></span>
						<?php if ( ! empty( $col['title'] ) ) : ?>
							<h3 class="nv__col-title"><?php echo esc_html( $col['title'] ); ?></h3>
						<?php endif; ?>
						<?php if ( ! empty( $col['text'] ) ) : ?>
							<p class="nv__col-text"><?php echo esc_html( $col['text'] ); ?></p>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ol>
		<?php endif; ?>

		<?php if ( $video || ! empty( $poster['url'] ) ) : ?>
			<div class="nv__video" data-video-stage data-video-inline data-video-title="<?php echo esc_attr( $video_title ); ?>">
				<?php if ( ! empty( $poster['url'] ) ) : ?>
					<img class="nv__poster no-hover-zoom" src="<?php echo esc_url( $poster['url'] ); ?>" alt="<?php echo esc_attr( $poster['alt'] ?? '' ); ?>" width="<?php echo esc_attr( $poster['width'] ?? 1280 ); ?>" height="<?php echo esc_attr( $poster['height'] ?? 720 ); ?>" loading="lazy">
				<?php endif; ?>
				<span class="nv__veil" aria-hidden="true"></span>
				<?php if ( $video ) : ?>
					<a class="nv__play" data-video-play href="<?php echo esc_url( $video ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: video title */ __( 'Play video: %s', 'threeddx' ), $video_title ) ); ?>">
						<span class="nv__pulse" aria-hidden="true"></span>
						<span class="nv__play-btn" aria-hidden="true">
							<svg width="56" height="56" viewBox="0 0 24 24" fill="none"><path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10Z" stroke="#00A1D5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.5 8.965c0-.477 0-.716.1-.849a.5.5 0 0 1 .364-.199c.166-.012.367.117.769.375l4.72 3.035c.349.224.523.336.583.478a.5.5 0 0 1 0 .39c-.06.142-.234.254-.583.478l-4.72 3.035c-.402.258-.603.387-.769.375a.5.5 0 0 1-.364-.2c-.1-.132-.1-.37-.1-.848V8.965Z" stroke="#00A1D5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
						</span>
					</a>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $button['url'] ) ) : ?>
			<div class="nv__cta">
				<a class="nv__btn" href="<?php echo esc_url( $button['url'] ); ?>"<?php echo ! empty( $button['target'] ) ? ' target="' . esc_attr( $button['target'] ) . '" rel="noopener noreferrer"' : ''; ?>>
					<?php echo esc_html( $button['title'] ?: __( 'Learn More', 'threeddx' ) ); ?>
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 12h16m0 0-6-6m6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
				</a>
			</div>
		<?php endif; ?>
	</div>
</section>

<style>
	.nv {
		background: #f9fafb;
		font-family: 'Inter', sans-serif;
	}
	.nv:not(.band) {
		padding-block: 64px;
	}
	.nv__inner {
		display: flex;
		flex-direction: column;
		gap: 32px;
		max-width: 1280px;
		margin-inline: auto;
		padding-inline: 16px;
	}
	.nv__head {
		display: flex;
		flex-direction: column;
		align-items: flex-start;
		gap: 16px;
	}
	.nv__badge {
		display: inline-flex;
		align-items: center;
		padding: 8px 12px;
		border: 1px solid rgba(0, 161, 213, 0.3);
		border-radius: 40px;
		color: #00a1d5;
		font-size: 16px;
		font-weight: 500;
		line-height: 1.4;
		letter-spacing: -0.16px;
	}
	.nv__title {
		margin: 0;
		color: #032b3c;
		font-size: 32px;
		font-weight: 700;
		line-height: 1.2;
		letter-spacing: -0.03em;
	}
	.nv__accent {
		color: #00a1d5;
	}
	.nv__lead {
		margin: 0;
		color: #525252;
		font-size: 16px;
		font-weight: 300;
		line-height: 1.4;
		letter-spacing: -0.16px;
	}
	.nv__cols {
		display: grid;
		gap: 24px;
		margin: 0;
		padding: 0;
		list-style: none;
	}
	.nv__col {
		display: flex;
		flex-direction: column;
		gap: 16px;
		padding: 32px;
		border: 1px solid #bce7fe;
		border-radius: 24px;
		background: #fff;
	}
	.nv__num {
		display: flex;
		align-items: center;
		justify-content: center;
		width: 46px;
		height: 46px;
		border-radius: 12px;
		background: rgba(0, 161, 213, 0.14);
		color: #00a1d5;
		font-size: 20px;
		font-weight: 700;
		line-height: 1.4;
	}
	.nv__col-title {
		margin: 0;
		color: #032b3c;
		font-size: 20px;
		font-weight: 700;
		line-height: 1.4;
	}
	.nv__col-text {
		margin: 0;
		color: #3b3b3b;
		font-size: 16px;
		font-weight: 300;
		line-height: 1.4;
		letter-spacing: -0.16px;
	}
	.nv__video {
		position: relative;
		isolation: isolate;
		overflow: hidden;
		aspect-ratio: 1280 / 720;
		border-radius: 20px;
		background: #032b3c;
	}
	.nv__poster {
		position: absolute;
		inset: 0;
		width: 100%;
		height: 100%;
		object-fit: cover;
	}
	.nv__veil {
		position: absolute;
		inset: 0;
		background: rgba(3, 43, 60, 0.25);
		pointer-events: none;
	}
	.nv__play {
		position: absolute;
		inset: 0;
		z-index: 1;
		display: flex;
		align-items: center;
		justify-content: center;
	}
	.nv__play-btn,
	.nv__pulse {
		position: absolute;
		top: 50%;
		left: 50%;
		width: 72px;
		height: 72px;
		border-radius: 999px;
		transform: translate(-50%, -50%);
	}
	.nv__play-btn {
		display: flex;
		align-items: center;
		justify-content: center;
		background: #fff;
		transition: transform 0.3s ease;
	}
	.nv__play-btn svg {
		width: 36px;
		height: 36px;
	}
	.nv__play:hover .nv__play-btn,
	.nv__play:focus-visible .nv__play-btn {
		transform: translate(-50%, -50%) scale(1.05);
	}
	.nv__play:focus-visible {
		outline: 3px solid #fff;
		outline-offset: -6px;
		border-radius: 20px;
	}
	.nv__pulse {
		background: rgba(255, 255, 255, 0.4);
		animation: nv-pulse 2s ease-out infinite;
	}
	@keyframes nv-pulse {
		0% { transform: translate(-50%, -50%) scale(1); opacity: 1; }
		100% { transform: translate(-50%, -50%) scale(1.6); opacity: 0; }
	}
	@media (prefers-reduced-motion: reduce) {
		.nv__pulse {
			animation: none;
		}
	}
	.nv__cta {
		display: flex;
		justify-content: center;
	}
	.nv__btn {
		display: inline-flex;
		align-items: center;
		gap: 10px;
		height: 46px;
		padding: 0 20px;
		border-radius: 999px;
		background: #35c3fc;
		color: #fff;
		font-size: 16px;
		font-weight: 500;
		line-height: 1.4;
		letter-spacing: -0.16px;
		text-decoration: none;
		transition: background-color 0.2s ease;
	}
	.nv__btn:hover,
	.nv__btn:focus-visible {
		background: #00a1d5;
		color: #fff;
	}
	@media (min-width: 640px) {
		.nv__cols {
			grid-template-columns: repeat(2, minmax(0, 1fr));
		}
	}
	@media (min-width: 768px) {
		.nv__inner {
			gap: 40px;
			padding-inline: 40px;
		}
		.nv__title {
			font-size: 40px;
		}
		.nv__video {
			border-radius: 28px;
		}
		.nv__play-btn,
		.nv__pulse {
			width: 112px;
			height: 112px;
		}
		.nv__play-btn svg {
			width: 56px;
			height: 56px;
		}
	}
	@media (min-width: 1024px) {
		.nv__cols {
			grid-template-columns: repeat(4, minmax(0, 1fr));
		}
	}
	@media (min-width: 1280px) {
		.nv__inner {
			gap: 48px;
			padding-inline: 80px;
			max-width: 1440px;
		}
		.nv__title {
			font-size: 48px;
		}
	}
</style>
