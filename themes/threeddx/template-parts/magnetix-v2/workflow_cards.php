<?php
/**
 * MagnetiX Redesign: restoration pathways (workflow_cards).
 *
 * Two tall dark cards side by side. Each carries its accent (cyan for the
 * primary theme, orange for the secondary), a product image, and its point
 * lists as stacked groups. A soft light follows the pointer over each card.
 *
 * @package threeddx
 */

$badge       = get_sub_field( 'badge_workflow' );
$heading     = get_sub_field( 'heading_workflow' );
$subheading  = get_sub_field( 'subheading_workflow' );
$description = get_sub_field( 'description_workflow' );
$cards       = get_sub_field( 'cards_workflow' );
?>

<section class="mx-section mx-dark mx-paths">
	<span class="mx-aurora mx-aurora--c" aria-hidden="true"></span>
	<div class="mx-shell">
		<header class="mx-head mx-head--split">
			<div>
				<?php threeddx_mx_eyebrow( $badge, 'dark' ); ?>
				<?php if ( $heading ) : ?>
					<h2 class="mx-h2" data-mx-split><?php echo wp_kses_post( $heading ); ?></h2>
				<?php endif; ?>
			</div>
			<?php if ( $subheading || $description ) : ?>
				<div class="mx-lead" data-mx-reveal>
					<?php if ( $subheading ) : ?>
						<p><strong><?php echo esc_html( $subheading ); ?></strong></p>
					<?php endif; ?>
					<?php echo wp_kses_post( wpautop( $description ) ); ?>
				</div>
			<?php endif; ?>
		</header>

		<?php if ( ! empty( $cards ) && is_array( $cards ) ) : ?>
			<div class="mx-paths__grid">
				<?php
				foreach ( $cards as $i => $card ) :
					$tone        = ( isset( $card['theme'] ) && 'secondary' === $card['theme'] ) ? 'orange' : 'cyan';
					$description = isset( $card['description'] ) ? trim( preg_replace( '/(\s|&nbsp;)+$/u', '', wp_strip_all_tags( $card['description'] ) ) ) : '';
					?>
					<article class="mx-path mx-path--<?php echo esc_attr( $tone ); ?> mx-spot" data-mx-spot data-mx-reveal style="--mx-delay:<?php echo (int) $i * 120; ?>ms">
						<div class="mx-path__head">
							<span class="mx-path__index"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
							<?php if ( ! empty( $card['product_name'] ) ) : ?>
								<p class="mx-path__product"><?php echo esc_html( $card['product_name'] ); ?></p>
							<?php endif; ?>
							<?php if ( ! empty( $card['workflow_title'] ) ) : ?>
								<h3 class="mx-path__title"><?php echo esc_html( trim( $card['workflow_title'] ) ); ?></h3>
							<?php endif; ?>
							<?php if ( $description ) : ?>
								<p class="mx-path__desc"><?php echo esc_html( $description ); ?></p>
							<?php endif; ?>
						</div>

						<?php if ( ! empty( $card['image']['url'] ) ) : ?>
							<div class="mx-path__media">
								<?php threeddx_mx_img( $card['image'], 'mx-path__img' ); ?>
							</div>
						<?php endif; ?>

						<?php if ( ! empty( $card['sections'] ) && is_array( $card['sections'] ) ) : ?>
							<div class="mx-path__sections">
								<?php foreach ( $card['sections'] as $section ) : ?>
									<div class="mx-path__section">
										<?php if ( ! empty( $section['heading'] ) ) : ?>
											<h4><?php echo esc_html( $section['heading'] ); ?></h4>
										<?php endif; ?>
										<?php if ( ! empty( $section['points'] ) && is_array( $section['points'] ) ) : ?>
											<ul>
												<?php foreach ( $section['points'] as $point ) : ?>
													<?php if ( ! empty( $point['text'] ) ) : ?>
														<li><?php echo threeddx_mx_check(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $point['text'] ); ?></span></li>
													<?php endif; ?>
												<?php endforeach; ?>
											</ul>
										<?php endif; ?>
									</div>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>

						<?php if ( ! empty( $card['button']['url'] ) ) : ?>
							<div class="mx-path__foot"><?php threeddx_mx_button( $card['button'], 'glass' ); ?></div>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
