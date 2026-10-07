<?php
/**
 * MagnetiX Redesign: guide delivery options (cards_delivery-options).
 *
 * Two option cards face each other across an "or" medallion; the bottom
 * image rises in under them with a gentle parallax.
 *
 * @package threeddx
 */

$badge        = get_sub_field( 'badge' );
$heading      = get_sub_field( 'heading' );
$cards        = get_sub_field( 'cards' );
$bottom_image = get_sub_field( 'bottom_image' );
?>

<section class="mx-section mx-delivery">
	<div class="mx-shell">
		<header class="mx-head mx-head--center">
			<?php threeddx_mx_eyebrow( $badge ); ?>
			<?php if ( $heading ) : ?>
				<h2 class="mx-h2" data-mx-split><?php echo wp_kses_post( $heading ); ?></h2>
			<?php endif; ?>
		</header>

		<?php if ( ! empty( $cards ) && is_array( $cards ) ) : ?>
			<div class="mx-delivery__grid<?php echo 2 === count( $cards ) ? ' mx-delivery__grid--vs' : ''; ?>">
				<?php
				foreach ( $cards as $i => $card ) :
					$tone = ( isset( $card['theme'] ) && 'secondary' === $card['theme'] ) ? 'orange' : 'cyan';
					?>
					<article class="mx-option mx-option--<?php echo esc_attr( $tone ); ?> mx-spot" data-mx-spot data-mx-reveal style="--mx-delay:<?php echo (int) $i * 120; ?>ms">
						<div class="mx-option__top">
							<?php if ( ! empty( $card['icon']['url'] ) ) : ?>
								<span class="mx-option__icon"><?php threeddx_mx_img( $card['icon'], '' ); ?></span>
							<?php endif; ?>
							<?php if ( ! empty( $card['title'] ) ) : ?>
								<h3 class="mx-option__title"><?php echo esc_html( $card['title'] ); ?></h3>
							<?php endif; ?>
						</div>
						<?php if ( ! empty( $card['description'] ) ) : ?>
							<p class="mx-option__desc"><?php echo esc_html( $card['description'] ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $card['points'] ) && is_array( $card['points'] ) ) : ?>
							<?php if ( ! empty( $card['list_heading'] ) ) : ?>
								<p class="mx-option__label"><?php echo esc_html( $card['list_heading'] ); ?></p>
							<?php endif; ?>
							<ul class="mx-option__points">
								<?php foreach ( $card['points'] as $point ) : ?>
									<?php if ( ! empty( $point['text'] ) ) : ?>
										<li><?php echo threeddx_mx_check(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $point['text'] ); ?></span></li>
									<?php endif; ?>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</article>
					<?php if ( 0 === $i && 2 === count( $cards ) ) : ?>
						<span class="mx-delivery__or" aria-hidden="true"><?php esc_html_e( 'or', 'threeddx' ); ?></span>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $bottom_image['url'] ) ) : ?>
			<div class="mx-delivery__media" data-mx-reveal>
				<?php threeddx_mx_img( $bottom_image, 'mx-delivery__img' ); ?>
			</div>
		<?php endif; ?>
	</div>
</section>
