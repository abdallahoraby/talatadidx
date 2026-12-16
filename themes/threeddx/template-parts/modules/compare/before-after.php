<?php
/**
 * Compare: Before & After Cards (compare_before-after).
 *
 * Figma "Band - Before & After (Our solutions, your success)" 9923:11044 on
 * Home (Final): white band, 96/80 padding, 44px gap. A two-column header
 * (580px title, 120px gap, 580px description), then two 628 x 420 before/after
 * sliders with 24px corners, 24px apart, each with a bold caption 16px below.
 *
 * Figma draws the two photos side by side: "Before" (in greyscale) fills the
 * left half and "After" fills the right half, each cropped to its own half
 * (object-fit: cover), so the whole subject shows on both sides. Dragging the
 * handle (or arrow keys) moves the split: the left half grows to the handle and
 * the right half takes the rest, so the split always sits under the handle and
 * neither photo is ever stretched; src/js/components/compare-slider.js drives every
 * [data-compare-slider] on the page, so no extra script is needed.
 *
 * Styles live in this file so the module carries no build dependency.
 *
 * @package threeddx
 */

$heading     = (string) get_sub_field( 'heading' );
$description = (string) get_sub_field( 'description' );
$cases       = get_sub_field( 'cases' );

$lines = array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $heading ) ) ) );

if ( ! $lines && ! $cases ) {
	return;
}
?>
<section class="hf-section bac">
	<div class="bac__head">
		<?php if ( $lines ) : ?>
			<h2 class="bac__title">
				<?php foreach ( $lines as $i => $line ) : ?>
					<span class="bac__line<?php echo $i > 0 ? ' bac__line--accent' : ''; ?>"><?php echo esc_html( $line ); ?></span>
				<?php endforeach; ?>
			</h2>
		<?php endif; ?>
		<?php if ( $description ) : ?>
			<p class="bac__desc"><?php echo esc_html( $description ); ?></p>
		<?php endif; ?>
	</div>

	<?php if ( $cases ) : ?>
		<div class="bac__cards">
			<?php
			foreach ( $cases as $case ) :
				$before  = $case['before'] ?? null;
				$after   = $case['after'] ?? null;
				$caption = (string) ( $case['caption'] ?? '' );
				if ( empty( $before['url'] ) || empty( $after['url'] ) ) {
					continue;
				}
				?>
				<figure class="bac__card">
					<div class="bac__slider" data-compare-slider>
						<div class="bac__layer bac__layer--after">
							<img src="<?php echo esc_url( $after['url'] ); ?>" alt="<?php echo esc_attr( threeddx_image_alt( $after, $caption . ': after' ) ); ?>" width="<?php echo esc_attr( $after['width'] ?? '' ); ?>" height="<?php echo esc_attr( $after['height'] ?? '' ); ?>" class="bac__img bac__img--after no-hover-zoom" draggable="false" loading="lazy">
						</div>
						<div class="bac__layer bac__layer--before">
							<img src="<?php echo esc_url( $before['url'] ); ?>" alt="<?php echo esc_attr( threeddx_image_alt( $before, $caption . ': before' ) ); ?>" width="<?php echo esc_attr( $before['width'] ?? '' ); ?>" height="<?php echo esc_attr( $before['height'] ?? '' ); ?>" class="bac__img bac__img--before no-hover-zoom" draggable="false" loading="lazy">
						</div>
						<span class="bac__label bac__label--before" aria-hidden="true">Before</span>
						<span class="bac__label bac__label--after" aria-hidden="true">After</span>
						<div class="bac__handle" data-compare-handle role="slider" tabindex="0" aria-label="<?php echo esc_attr( $caption ? $caption . ': before/after position' : 'Before/after position' ); ?>" aria-valuemin="0" aria-valuemax="100" aria-valuenow="50">
							<span class="bac__knob">
								<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/figma-2026-12/before-after/arrows.svg' ); ?>" width="18" height="12" alt="" class="bac__arrows no-hover-zoom" draggable="false">
							</span>
						</div>
					</div>
					<?php if ( $caption ) : ?>
						<figcaption class="bac__caption"><?php echo esc_html( $caption ); ?></figcaption>
					<?php endif; ?>
				</figure>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</section>

<style>
	.bac {
		display: flex;
		flex-direction: column;
		gap: 32px;
		padding: 56px 16px;
		background: #fff;
		color: #032b3c;
		font-family: 'Inter', sans-serif;
	}
	.bac__head {
		display: flex;
		flex-direction: column;
		gap: 16px;
	}
	.bac__title {
		margin: 0;
		font-size: 32px;
		font-weight: 700;
		line-height: 1.2;
		letter-spacing: -0.03em;
		color: #282828;
	}
	.bac__line {
		display: block;
	}
	.bac__line--accent {
		color: #00a1d5;
	}
	.bac__desc {
		margin: 0;
		font-size: 16px;
		font-weight: 500;
		line-height: 1.4;
		color: #282828;
	}
	.bac__cards {
		display: grid;
		gap: 32px;
	}
	.bac__card {
		display: flex;
		flex-direction: column;
		gap: 16px;
		margin: 0;
	}
	.bac__slider {
		--split: 50%;
		position: relative;
		overflow: hidden;
		height: 280px;
		border-radius: 24px;
		background: #e8eef1;
		touch-action: pan-y;
		cursor: ew-resize;
		isolation: isolate;
	}
	.bac__slider.is-dragging {
		user-select: none;
	}
	/* Figma 9923:11044: two halves side by side, each photo cropped to its own
	   half. The halves follow the handle, so the split is always under it. */
	.bac__layer {
		position: absolute;
		inset-block: 0;
		overflow: hidden;
	}
	.bac__layer--before {
		left: 0;
		width: var(--split);
	}
	.bac__layer--after {
		right: 0;
		width: calc(100% - var(--split));
	}
	.bac__img--before {
		filter: grayscale(1);
	}
	.bac__img {
		position: absolute;
		inset: 0;
		width: 100%;
		height: 100%;
		max-width: none;
		object-fit: cover;
		object-position: center;
		pointer-events: none;
		user-select: none;
	}
	.bac__handle {
		position: absolute;
		inset-block: 0;
		left: var(--split);
		z-index: 2;
		width: 3px;
		background: #fff;
		transform: translateX(-50%);
		cursor: ew-resize;
	}
	.bac__handle:focus-visible {
		outline: none;
	}
	.bac__handle:focus-visible .bac__knob {
		outline: 2px solid #00a1d5;
		outline-offset: 2px;
	}
	.bac__knob {
		position: absolute;
		top: 50%;
		left: 50%;
		display: flex;
		align-items: center;
		justify-content: center;
		width: 44px;
		height: 44px;
		border-radius: 22px;
		background: #fff;
		box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
		transform: translate(-50%, -50%);
	}
	.bac__arrows {
		display: block;
		width: 18px;
		height: 12px;
		pointer-events: none;
	}
	.bac__label {
		position: absolute;
		top: 16px;
		z-index: 1;
		padding: 6px 14px;
		border: 1px solid rgba(255, 255, 255, 0.4);
		border-radius: 100px;
		background: rgba(255, 255, 255, 0.2);
		-webkit-backdrop-filter: blur(6px);
		backdrop-filter: blur(6px);
		color: #fff;
		font-size: 16px;
		font-weight: 500;
		line-height: 22.4px;
		letter-spacing: -0.16px;
		pointer-events: none;
	}
	.bac__label--before {
		left: 16px;
	}
	.bac__label--after {
		right: 16px;
	}
	.bac__caption {
		font-size: 16px;
		font-weight: 700;
		line-height: 22.4px;
		letter-spacing: -0.16px;
		color: #032b3c;
	}
	@media (min-width: 768px) {
		.bac {
			gap: clamp(32px, calc(32px + 12 * (100vw - 768px) / 672), 44px);
			padding: clamp(64px, calc(64px + 32 * (100vw - 768px) / 672), 96px) clamp(32px, calc(32px + 48 * (100vw - 768px) / 672), 80px);
		}
		.bac__head {
			flex-direction: row;
			align-items: flex-start;
			justify-content: space-between;
			gap: clamp(32px, calc(32px + 88 * (100vw - 768px) / 672), 120px);
		}
		.bac__title,
		.bac__desc {
			flex: 0 1 580px;
		}
		.bac__title {
			font-size: clamp(36px, calc(36px + 12 * (100vw - 768px) / 672), 48px);
			line-height: 1.2;
		}
		.bac__desc {
			font-size: clamp(17px, calc(17px + 3 * (100vw - 768px) / 672), 20px);
		}
		.bac__cards {
			grid-template-columns: 1fr 1fr;
			gap: 24px;
		}
		.bac__slider {
			height: clamp(300px, calc(300px + 120 * (100vw - 768px) / 672), 420px);
		}
	}
	@media (min-width: 1440px) {
		.bac {
			padding-inline: calc(80px + (100vw - 1440px) / 2);
		}
	}
</style>
