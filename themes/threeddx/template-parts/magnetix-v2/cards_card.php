<?php
/**
 * MagnetiX Redesign: intro (cards_card).
 *
 * Oversized two-tone heading on the left; on the right the video sits in a
 * frame that grows from inset to full size as it scrolls into view.
 *
 * @package threeddx
 */

$badge        = get_sub_field( 'badge' );
$heading      = get_sub_field( 'heading' );
$subheading   = get_sub_field( 'subheading' );
$description  = get_sub_field( 'description' );
$video        = get_sub_field( 'video' );
$video_poster = get_sub_field( 'video_poster' );
$button       = get_sub_field( 'button' );
?>

<section class="mx-section mx-intro">
	<div class="mx-shell mx-intro__grid">
		<div class="mx-intro__copy">
			<?php threeddx_mx_eyebrow( $badge ? $badge : __( 'The system', 'threeddx' ) ); ?>

			<?php if ( $heading || $subheading ) : ?>
				<h2 class="mx-h2 mx-h2--xl">
					<?php if ( $heading ) : ?>
						<span class="mx-block" data-mx-split><?php echo wp_kses_post( $heading ); ?></span>
					<?php endif; ?>
					<?php if ( $subheading ) : ?>
						<span class="mx-block mx-gradient-text" data-mx-split data-mx-split-delay="150"><?php echo wp_kses_post( $subheading ); ?></span>
					<?php endif; ?>
				</h2>
			<?php endif; ?>

			<?php if ( $description ) : ?>
				<div class="mx-prose mx-intro__text" data-mx-reveal>
					<?php echo wp_kses_post( wpautop( $description ) ); ?>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $button['link']['url'] ) ) : ?>
				<div class="mx-actions" data-mx-reveal><?php threeddx_mx_button( $button ); ?></div>
			<?php endif; ?>
		</div>

		<?php if ( ! empty( $video['url'] ) ) : ?>
			<div class="mx-intro__media" data-mx-grow>
				<div class="mx-frame">
					<video
						class="mx-frame__video"
						src="<?php echo esc_url( $video['url'] ); ?>"
						<?php if ( ! empty( $video_poster['url'] ) ) : ?>
							poster="<?php echo esc_url( $video_poster['url'] ); ?>"
						<?php endif; ?>
						muted loop playsinline preload="metadata"
						data-mx-autoplay
					></video>
					<span class="mx-frame__badge mx-glass">
						<span class="mx-live-dot" aria-hidden="true"></span>
						<?php esc_html_e( 'Stackable, magnetic, guided', 'threeddx' ); ?>
					</span>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>
