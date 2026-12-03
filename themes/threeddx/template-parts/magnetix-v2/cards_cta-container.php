<?php
/**
 * MagnetiX Redesign: CTA container (cards_cta-container).
 *
 * Two looks from the same fields:
 * - With buttons: the closing call to action, a dark panel with a moving
 *   aurora, oversized heading and the buttons.
 * - Without buttons (e.g. drill-deviation detection): a full-width image
 *   banner with a parallax backdrop and the subheading as a feature callout.
 *
 * @package threeddx
 */

$badge_text       = get_sub_field( 'badge_text' );
$title            = get_sub_field( 'title' );
$subheading       = get_sub_field( 'subheading' );
$description      = get_sub_field( 'description' );
$bg_image         = get_sub_field( 'bg_image' );
$button           = get_sub_field( 'button' );
$secondary_button = get_sub_field( 'secondary_button' );
$tertiary_button  = get_sub_field( 'tertiary_button' );

$has_buttons = ! empty( $button['link']['url'] ) || ! empty( $secondary_button['link']['url'] ) || ! empty( $tertiary_button['link']['url'] );
?>

<?php if ( $has_buttons ) : ?>
	<section class="mx-section mx-section--tight">
		<div class="mx-shell">
			<div class="mx-final" data-mx-reveal>
				<?php if ( ! empty( $bg_image['url'] ) ) : ?>
					<span class="mx-final__bg" style="background-image:url('<?php echo esc_url( $bg_image['url'] ); ?>')" aria-hidden="true"></span>
				<?php endif; ?>
				<span class="mx-aurora mx-aurora--a" aria-hidden="true"></span>
				<span class="mx-aurora mx-aurora--b" aria-hidden="true"></span>
				<span class="mx-final__rings" aria-hidden="true"><span></span><span></span><span></span></span>

				<div class="mx-final__inner">
					<?php threeddx_mx_eyebrow( $badge_text, 'dark' ); ?>
					<?php if ( $title ) : ?>
						<h2 class="mx-h2 mx-h2--xl" data-mx-split><?php echo wp_kses_post( $title ); ?></h2>
					<?php endif; ?>
					<?php if ( $subheading ) : ?>
						<p class="mx-final__sub"><?php echo esc_html( $subheading ); ?></p>
					<?php endif; ?>
					<?php if ( $description ) : ?>
						<div class="mx-lead" data-mx-reveal><?php echo wp_kses_post( wpautop( $description ) ); ?></div>
					<?php endif; ?>
					<div class="mx-actions mx-actions--center" data-mx-reveal style="--mx-delay:200ms">
						<?php threeddx_mx_button( $button, 'solid' ); ?>
						<?php threeddx_mx_button( $secondary_button, 'glass' ); ?>
						<?php threeddx_mx_button( $tertiary_button, 'glass' ); ?>
					</div>
				</div>
			</div>
		</div>
	</section>
<?php else : ?>
	<section class="mx-feature">
		<?php if ( ! empty( $bg_image['url'] ) ) : ?>
			<div class="mx-feature__bg" aria-hidden="true">
				<img src="<?php echo esc_url( $bg_image['url'] ); ?>" alt="" loading="lazy" data-mx-parallax="0.15">
			</div>
		<?php endif; ?>
		<div class="mx-shell mx-feature__inner">
			<?php if ( $badge_text ) : ?>
				<?php threeddx_mx_eyebrow( $badge_text, 'dark' ); ?>
			<?php endif; ?>
			<?php if ( $title ) : ?>
				<h2 class="mx-h2 mx-feature__title" data-mx-split><?php echo wp_kses_post( $title ); ?></h2>
			<?php endif; ?>
			<?php if ( $subheading || $description ) : ?>
				<div class="mx-glass mx-feature__card" data-mx-reveal style="--mx-delay:200ms">
					<?php if ( $subheading ) : ?>
						<p class="mx-feature__sub">
							<span class="mx-pulse" aria-hidden="true"></span>
							<?php echo esc_html( $subheading ); ?>
						</p>
					<?php endif; ?>
					<?php if ( $description ) : ?>
						<div class="mx-feature__text"><?php echo wp_kses_post( wpautop( $description ) ); ?></div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
<?php endif; ?>
