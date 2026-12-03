<?php
/**
 * MagnetiX Redesign: key benefits (cards_solutions-grid-section-with-icon).
 *
 * A bento grid of benefit cards in mixed sizes (the 1st and 4th span two
 * columns); each card lifts and catches a pointer-following light on hover.
 *
 * @package threeddx
 */

$badge = get_sub_field( 'badge' );
$title = get_sub_field( 'title' );
$cards = get_sub_field( 'cards' );
?>

<section class="mx-section mx-benefits">
	<div class="mx-shell">
		<header class="mx-head mx-head--split">
			<div>
				<?php threeddx_mx_eyebrow( $badge ); ?>
				<?php if ( $title ) : ?>
					<h2 class="mx-h2" data-mx-split><?php echo wp_kses_post( $title ); ?></h2>
				<?php endif; ?>
			</div>
		</header>

		<?php if ( ! empty( $cards ) && is_array( $cards ) ) : ?>
			<div class="mx-benefits__grid">
				<?php foreach ( $cards as $i => $card ) : ?>
					<?php
					$tag  = ! empty( $card['link']['url'] ) ? 'a' : 'article';
					$href = 'a' === $tag ? ' href="' . esc_url( $card['link']['url'] ) . '"' : '';
					?>
					<<?php echo $tag . $href; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> class="mx-benefit mx-spot" data-mx-spot data-mx-reveal style="--mx-delay:<?php echo (int) ( $i % 3 ) * 100; ?>ms">
						<span class="mx-benefit__num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
						<?php if ( ! empty( $card['icon']['url'] ) ) : ?>
							<span class="mx-benefit__icon"><?php threeddx_mx_img( $card['icon'], '' ); ?></span>
						<?php endif; ?>
						<?php if ( ! empty( $card['title'] ) ) : ?>
							<h3 class="mx-benefit__title"><?php echo esc_html( $card['title'] ); ?></h3>
						<?php endif; ?>
						<?php if ( ! empty( $card['description'] ) ) : ?>
							<p class="mx-benefit__text"><?php echo esc_html( trim( $card['description'] ) ); ?></p>
						<?php endif; ?>
					</<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
