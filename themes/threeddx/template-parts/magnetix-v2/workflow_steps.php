<?php
/**
 * MagnetiX Redesign: four-step workflow (workflow_steps).
 *
 * The video stays pinned on the left while the steps scroll past on the
 * right; a rail fills as you scroll and the step in view lights up.
 *
 * @package threeddx
 */

$badge        = get_sub_field( 'badge' );
$line_1       = get_sub_field( 'heading_line_1' );
$line_2       = get_sub_field( 'heading_line_2' );
$description  = get_sub_field( 'description' );
$video        = get_sub_field( 'video' );
$video_poster = get_sub_field( 'video_poster' );
$steps        = get_sub_field( 'steps' );
?>

<section class="mx-section mx-steps">
	<div class="mx-shell">
		<header class="mx-head mx-head--center">
			<?php threeddx_mx_eyebrow( $badge ); ?>
			<h2 class="mx-h2">
				<?php if ( $line_1 ) : ?>
					<span class="mx-block" data-mx-split><?php echo wp_kses_post( $line_1 ); ?></span>
				<?php endif; ?>
				<?php if ( $line_2 ) : ?>
					<span class="mx-block mx-gradient-text" data-mx-split data-mx-split-delay="150"><?php echo wp_kses_post( $line_2 ); ?></span>
				<?php endif; ?>
			</h2>
			<?php if ( $description ) : ?>
				<div class="mx-lead" data-mx-reveal><?php echo wp_kses_post( wpautop( $description ) ); ?></div>
			<?php endif; ?>
		</header>

		<div class="mx-steps__grid">
			<?php if ( ! empty( $video['url'] ) || ! empty( $video_poster['url'] ) ) : ?>
				<div class="mx-steps__media">
					<div class="mx-frame mx-frame--sticky" data-mx-reveal>
						<?php if ( ! empty( $video['url'] ) ) : ?>
							<video
								class="mx-frame__video"
								src="<?php echo esc_url( $video['url'] ); ?>"
								<?php if ( ! empty( $video_poster['url'] ) ) : ?>
									poster="<?php echo esc_url( $video_poster['url'] ); ?>"
								<?php endif; ?>
								muted loop playsinline preload="metadata"
								data-mx-autoplay
							></video>
						<?php else : ?>
							<?php threeddx_mx_img( $video_poster, 'mx-frame__video' ); ?>
						<?php endif; ?>
						<span class="mx-frame__counter mx-glass" aria-hidden="true">
							<span data-mx-step-current>01</span> / <?php echo esc_html( sprintf( '%02d', is_array( $steps ) ? count( $steps ) : 0 ) ); ?>
						</span>
					</div>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $steps ) && is_array( $steps ) ) : ?>
				<div class="mx-steps__list" data-mx-steps>
					<span class="mx-steps__rail" aria-hidden="true"><span class="mx-steps__rail-fill" data-mx-rail></span></span>
					<ol class="mx-steps__ol">
					<?php foreach ( $steps as $i => $step ) : ?>
						<li class="mx-step" data-mx-step="<?php echo esc_attr( sprintf( '%02d', $i + 1 ) ); ?>">
							<span class="mx-step__num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
							<div class="mx-step__body">
								<?php if ( ! empty( $step['title'] ) ) : ?>
									<h3 class="mx-step__title"><?php echo esc_html( $step['title'] ); ?></h3>
								<?php endif; ?>
								<?php if ( ! empty( $step['description'] ) ) : ?>
									<div class="mx-step__text"><?php echo wp_kses_post( wpautop( $step['description'] ) ); ?></div>
								<?php endif; ?>
							</div>
						</li>
					<?php endforeach; ?>
					</ol>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
