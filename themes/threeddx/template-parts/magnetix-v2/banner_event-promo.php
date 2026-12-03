<?php
/**
 * MagnetiX Redesign: event promo (banner_event-promo).
 *
 * A dark "ticket": event name in big type on the left, the date as a glass
 * chip, and the speaker photo on the right with their name card.
 *
 * @package threeddx
 */

$bg_image       = get_sub_field( 'background_image' );
$middle_image   = get_sub_field( 'middle_image' );
$heading_line_1 = get_sub_field( 'heading_line_1' );
$heading_line_2 = get_sub_field( 'heading_line_2' );
$date_line      = get_sub_field( 'date_line' );
$badge_text     = get_sub_field( 'badge_text' );
$speaker_name   = get_sub_field( 'speaker_name' );

if ( ! $heading_line_1 && ! $heading_line_2 && empty( $middle_image['url'] ) ) {
	return;
}
?>

<section class="mx-section mx-section--tight">
	<div class="mx-shell">
		<div class="mx-ticket mx-spot" data-mx-reveal data-mx-spot>
			<?php if ( ! empty( $bg_image['url'] ) ) : ?>
				<span class="mx-ticket__bg" style="background-image:url('<?php echo esc_url( $bg_image['url'] ); ?>')" aria-hidden="true"></span>
			<?php endif; ?>

			<div class="mx-ticket__copy">
				<span class="mx-eyebrow mx-eyebrow--dark"><span class="mx-eyebrow__dot" aria-hidden="true"></span><?php esc_html_e( 'Upcoming event', 'threeddx' ); ?></span>
				<h2 class="mx-ticket__title">
					<?php if ( $heading_line_1 ) : ?>
						<span class="mx-block"><?php echo esc_html( $heading_line_1 ); ?></span>
					<?php endif; ?>
					<?php if ( $heading_line_2 ) : ?>
						<span class="mx-block mx-gradient-text"><?php echo esc_html( $heading_line_2 ); ?></span>
					<?php endif; ?>
				</h2>
				<?php if ( $date_line ) : ?>
					<p class="mx-ticket__date mx-glass">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path stroke-linecap="round" d="M16 3v4M8 3v4M3 10h18"/></svg>
						<?php echo esc_html( $date_line ); ?>
					</p>
				<?php endif; ?>
			</div>

			<span class="mx-ticket__perf" aria-hidden="true"></span>

			<?php if ( ! empty( $middle_image['url'] ) ) : ?>
				<figure class="mx-ticket__speaker">
					<?php threeddx_mx_img( $middle_image, 'mx-ticket__photo' ); ?>
					<?php if ( $badge_text || $speaker_name ) : ?>
						<figcaption class="mx-glass mx-ticket__name">
							<?php if ( $badge_text ) : ?>
								<span><?php echo esc_html( $badge_text ); ?></span>
							<?php endif; ?>
							<?php if ( $speaker_name ) : ?>
								<strong><?php echo esc_html( $speaker_name ); ?></strong>
							<?php endif; ?>
						</figcaption>
					<?php endif; ?>
				</figure>
			<?php endif; ?>
		</div>
	</div>
</section>
