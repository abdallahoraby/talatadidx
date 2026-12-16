<?php
/**
 * Cards: Carousel, "Expanding cards" layout (cards_carousel, layout_style = expanding).
 *
 * 2026 home page "What we do" (Figma 7974:42702): eyebrow + two-line heading
 * on a navy gradient with the Description as an intro on the right, then a
 * row of 598px cards running off the right edge, prev/next arrows centred
 * below. The active card is 652px wide, #00A1D5, with its image at the bottom and a frosted panel holding the description
 * and an "Explore ..." link; the others are 448px, #032B3C, showing the
 * number, title (on one line; 32px when long) and the photo greyed and
 * feathered into the navy. The arrows (or a click on a card)
 * make the next card active: it widens over 800ms ease-in-out and the row
 * slides to keep it in view. Phones get a swipeable row of open cards.
 * Behaviour: src/js/components/home-final.js; styles: _home-final.scss.
 *
 * @package threeddx
 */

$eyebrow = get_sub_field( 'eyebrow' );
$heading = get_sub_field( 'heading' );
$intro   = get_sub_field( 'description' );
$cards   = is_array( get_sub_field( 'cards' ) ) ? array_values( get_sub_field( 'cards' ) ) : array();
$total   = count( $cards );
$uid     = 'hf-wwd-' . get_row_index();
?>
<section class="hf-section hf-wwd" data-hf-expanding aria-roledescription="carousel" aria-labelledby="<?php echo esc_attr( $uid ); ?>-title">
	<div class="hf-wwd__head">
		<div class="hf-wwd__heading" data-hf-reveal>
			<?php if ( $eyebrow ) : ?>
				<p class="hf-wwd__eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
			<?php endif; ?>
			<?php if ( $heading ) : ?>
				<h2 id="<?php echo esc_attr( $uid ); ?>-title" class="hf-wwd__title"><?php echo wp_kses( nl2br( $heading, false ), array( 'br' => array() ) ); ?></h2>
			<?php endif; ?>
		</div>

		<?php if ( $intro ) : ?>
			<p class="hf-wwd__intro" data-hf-reveal><?php echo esc_html( $intro ); ?></p>
		<?php endif; ?>
	</div>

	<div class="hf-wwd__viewport">
		<div class="hf-wwd__track" data-hf-track>
			<?php foreach ( $cards as $i => $card ) : ?>
				<?php
				$link      = $card['button']['link'] ?? null;
				$image     = $card['image'] ?? null;
				$is_active = 0 === $i;
				?>
				<article class="hf-wwd__card<?php echo $is_active ? ' is-active' : ''; ?>" data-hf-item aria-roledescription="slide" aria-label="<?php echo esc_attr( sprintf( '%d / %d', $i + 1, $total ) ); ?>">
					<?php if ( ! empty( $image['url'] ) ) : ?>
						<img class="hf-wwd__image no-hover-zoom" src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( threeddx_image_alt( $image, $card['title'] ?? '' ) ); ?>" loading="lazy">
					<?php endif; ?>
					<div class="hf-wwd__shade" aria-hidden="true"></div>

					<div class="hf-wwd__top">
						<span class="hf-wwd__count"><?php echo esc_html( ( $i + 1 ) . '/' . $total ); ?></span>
						<?php if ( ! empty( $card['title'] ) ) : ?>
							<h3 class="hf-wwd__card-title<?php echo mb_strlen( $card['title'] ) > 18 ? ' hf-wwd__card-title--long' : ''; ?>">
								<button type="button" class="hf-wwd__select" data-hf-select<?php echo $is_active ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $card['title'] ); ?></button>
							</h3>
						<?php endif; ?>
					</div>

					<?php if ( ! empty( $card['description'] ) || ! empty( $link['url'] ) ) : ?>
						<div class="hf-wwd__panel">
							<?php if ( ! empty( $card['description'] ) ) : ?>
								<p class="hf-wwd__desc"><?php echo esc_html( $card['description'] ); ?></p>
							<?php endif; ?>
							<?php if ( ! empty( $link['url'] ) ) : ?>
								<a class="hf-wwd__link" href="<?php echo esc_url( $link['url'] ); ?>" target="<?php echo esc_attr( $link['target'] ?: '_self' ); ?>">
									<?php echo esc_html( $link['title'] ?: __( 'Explore', 'threeddx' ) ); ?>
									<img class="no-hover-zoom" src="<?php echo esc_url( get_template_directory_uri() . '/assets/home-final/icons/link-arrow.svg' ); ?>" width="8" height="8" alt="">
								</a>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>
	</div>

	<?php if ( $total > 1 ) : ?>
		<div class="hf-arrows hf-wwd__arrows">
			<button type="button" class="hf-arrow hf-arrow--light" data-hf-prev aria-label="<?php esc_attr_e( 'Previous solution', 'threeddx' ); ?>">
				<img class="no-hover-zoom" src="<?php echo esc_url( get_template_directory_uri() . '/assets/home-final/icons/arrow-prev-light.svg' ); ?>" width="63" height="49" alt="">
			</button>
			<button type="button" class="hf-arrow hf-arrow--light" data-hf-next aria-label="<?php esc_attr_e( 'Next solution', 'threeddx' ); ?>">
				<img class="no-hover-zoom" src="<?php echo esc_url( get_template_directory_uri() . '/assets/home-final/icons/arrow-next-light.svg' ); ?>" width="63" height="49" alt="">
			</button>
		</div>
	<?php endif; ?>
</section>
