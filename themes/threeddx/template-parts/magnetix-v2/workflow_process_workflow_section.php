<?php
/**
 * MagnetiX Redesign: process timeline + before/after (workflow_process_workflow_section).
 *
 * Intro, then the steps on a horizontal track whose line draws itself as it
 * comes into view, then a before/after slider (drag, click or arrow keys).
 *
 * @package threeddx
 */

$intro_badge      = get_sub_field( 'intro_badge' );
$intro_heading    = get_sub_field( 'intro_heading' );
$intro_subheading = get_sub_field( 'intro_subheading' );
$title            = get_sub_field( 'title' );
$steps            = get_sub_field( 'steps' );
$button           = get_sub_field( 'button' );
$image_before     = get_sub_field( 'image_before' );
$image_after      = get_sub_field( 'image_after' );
?>

<section class="mx-section mx-process">
	<div class="mx-shell">
		<header class="mx-head mx-head--center">
			<?php threeddx_mx_eyebrow( $intro_badge ); ?>
			<?php if ( $intro_heading ) : ?>
				<h2 class="mx-h2" data-mx-split><?php echo wp_kses_post( $intro_heading ); ?></h2>
			<?php endif; ?>
			<?php if ( $intro_subheading ) : ?>
				<p class="mx-lead" data-mx-reveal><?php echo wp_kses_post( $intro_subheading ); ?></p>
			<?php endif; ?>
		</header>

		<div class="mx-process__panel" data-mx-reveal>
			<?php if ( $title ) : ?>
				<h3 class="mx-process__title"><?php echo wp_kses_post( $title ); ?></h3>
			<?php endif; ?>

			<?php if ( ! empty( $steps ) && is_array( $steps ) ) : ?>
				<ol class="mx-track" data-mx-track style="--mx-count:<?php echo (int) count( $steps ); ?>">
					<?php foreach ( $steps as $i => $step ) : ?>
						<li class="mx-track__step" style="--i:<?php echo (int) $i; ?>">
							<span class="mx-track__dot">
								<?php if ( ! empty( $step['icon']['url'] ) ) : ?>
									<?php threeddx_mx_img( $step['icon'], '' ); ?>
								<?php else : ?>
									<?php echo esc_html( $i + 1 ); ?>
								<?php endif; ?>
							</span>
							<span class="mx-track__num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
							<span class="mx-track__label"><?php echo esc_html( preg_replace( '/\s+/', ' ', isset( $step['title'] ) ? $step['title'] : '' ) ); ?></span>
						</li>
					<?php endforeach; ?>
				</ol>
			<?php endif; ?>

			<?php if ( ! empty( $image_before['url'] ) && ! empty( $image_after['url'] ) ) : ?>
				<div class="mx-compare" data-mx-compare style="--pos:50%">
					<?php threeddx_mx_img( $image_after, 'mx-compare__img' ); ?>
					<div class="mx-compare__before">
						<?php threeddx_mx_img( $image_before, 'mx-compare__img' ); ?>
					</div>
					<span class="mx-compare__tag mx-compare__tag--l mx-glass"><?php esc_html_e( 'Before', 'threeddx' ); ?></span>
					<span class="mx-compare__tag mx-compare__tag--r mx-glass"><?php esc_html_e( 'After', 'threeddx' ); ?></span>
					<span class="mx-compare__handle" aria-hidden="true">
						<span class="mx-compare__knob">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m9 6-6 6 6 6m6-12 6 6-6 6"/></svg>
						</span>
					</span>
					<input class="mx-compare__range" type="range" min="0" max="100" value="50" aria-label="<?php esc_attr_e( 'Before and after comparison', 'threeddx' ); ?>">
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $button['url'] ) ) : ?>
				<div class="mx-actions mx-actions--center"><?php threeddx_mx_button( $button, 'solid' ); ?></div>
			<?php endif; ?>
		</div>
	</div>
</section>
