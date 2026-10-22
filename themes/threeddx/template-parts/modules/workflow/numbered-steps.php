<?php
/**
 * Workflow: Numbered Steps layout (workflow_numbered-steps).
 *
 * 2026 home page "Ways to Work with Us" (Figma 7974:42753): heading, then
 * four 290px steps in one row, every other one dropped 88px, each with a
 * 185px number in a cyan-to-clear gradient over a cyan title and grey text,
 * thin fading dividers between them; then a light blue panel with the two
 * delivery options either side of a divider. Phones stack the steps.
 * Styles: src/scss/components/_home-final.scss.
 *
 * @package threeddx
 */

$heading         = get_sub_field( 'heading' );
$steps           = is_array( get_sub_field( 'steps' ) ) ? array_values( get_sub_field( 'steps' ) ) : array();
$options_heading = get_sub_field( 'options_heading' );
$options         = is_array( get_sub_field( 'options' ) ) ? array_values( get_sub_field( 'options' ) ) : array();
?>
<?php $icons = get_template_directory_uri() . '/assets/home-final/icons/'; ?>
<section class="hf-section hf-steps" style="--hf-step-divider: url('<?php echo esc_url( $icons . 'step-divider-a.svg' ); ?>'); --hf-option-divider: url('<?php echo esc_url( $icons . 'delivery-divider.svg' ); ?>');">
	<?php if ( $heading ) : ?>
		<h2 class="hf-steps__title" data-hf-reveal><?php echo esc_html( $heading ); ?></h2>
	<?php endif; ?>

	<?php if ( $steps ) : ?>
		<ol class="hf-steps__list">
			<?php foreach ( $steps as $i => $step ) : ?>
				<li class="hf-steps__step" data-hf-reveal>
					<span class="hf-steps__num" aria-hidden="true"><?php echo esc_html( $i + 1 ); ?></span>
					<h3 class="hf-steps__step-title"><?php echo esc_html( $step['title'] ?? '' ); ?></h3>
					<?php if ( ! empty( $step['description'] ) ) : ?>
						<p class="hf-steps__step-desc"><?php echo esc_html( $step['description'] ); ?></p>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ol>
	<?php endif; ?>

	<?php if ( $options_heading || $options ) : ?>
		<div class="hf-steps__options" data-hf-reveal>
			<?php if ( $options_heading ) : ?>
				<h3 class="hf-steps__options-title"><?php echo esc_html( $options_heading ); ?></h3>
			<?php endif; ?>
			<div class="hf-steps__options-row">
				<?php foreach ( $options as $option ) : ?>
					<div class="hf-steps__option">
						<h4 class="hf-steps__option-title"><?php echo esc_html( $option['title'] ?? '' ); ?></h4>
						<?php if ( ! empty( $option['description'] ) ) : ?>
							<p class="hf-steps__option-desc"><?php echo esc_html( $option['description'] ); ?></p>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>
</section>
