<?php
/**
 * MagnetiX Redesign: hero (workflow_solution-hero).
 *
 * Full-height dark stage: the background image drifts slowly behind a
 * cyan/orange aurora, the two heading lines rise in word by word, the first
 * paragraph is the lead and the rest sit in a glass card beside the buttons.
 * Under the fold: a counter band and a ticker of the page's key benefits.
 *
 * @package threeddx
 */

$bg_image         = get_sub_field( 'background_image' );
$breadcrumbs      = get_sub_field( 'breadcrumbs' );
$heading_line_1   = get_sub_field( 'heading_line_1' );
$heading_line_2   = get_sub_field( 'heading_line_2' );
$paragraphs       = get_sub_field( 'paragraphs' );
$button           = get_sub_field( 'button' );
$secondary_button = get_sub_field( 'secondary_button' );

$paragraphs = is_array( $paragraphs ) ? array_values( array_filter( wp_list_pluck( $paragraphs, 'text' ) ) ) : array();
$lead       = array_shift( $paragraphs );
$stats      = threeddx_mx_stats();
$marquee    = threeddx_mx_marquee_items();
?>

<section class="mx-hero" data-mx-hero>
	<div class="mx-hero__media" aria-hidden="true">
		<?php if ( ! empty( $bg_image['url'] ) ) : ?>
			<img src="<?php echo esc_url( $bg_image['url'] ); ?>" alt="" class="mx-hero__img" data-mx-parallax="0.25" fetchpriority="high">
		<?php endif; ?>
		<span class="mx-hero__shade"></span>
		<span class="mx-aurora mx-aurora--a"></span>
		<span class="mx-aurora mx-aurora--b"></span>
		<span class="mx-hero__grid"></span>
	</div>

	<div class="mx-shell mx-hero__inner">
		<?php if ( ! empty( $breadcrumbs ) ) : ?>
			<nav class="mx-crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'threeddx' ); ?>" data-mx-reveal>
				<?php
				foreach ( $breadcrumbs as $i => $crumb ) :
					$is_last = count( $breadcrumbs ) - 1 === $i;
					?>
					<?php if ( ! empty( $crumb['url'] ) && ! $is_last ) : ?>
						<a href="<?php echo esc_url( $crumb['url'] ); ?>"><?php echo esc_html( $crumb['label'] ); ?></a>
					<?php else : ?>
						<span<?php echo $is_last ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $crumb['label'] ); ?></span>
					<?php endif; ?>
					<?php if ( ! $is_last ) : ?>
						<span class="mx-crumbs__sep" aria-hidden="true">/</span>
					<?php endif; ?>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>

		<?php if ( $heading_line_1 || $heading_line_2 ) : ?>
			<h1 class="mx-hero__title">
				<?php if ( $heading_line_1 ) : ?>
					<span class="mx-hero__line mx-hero__line--accent" data-mx-split><?php echo wp_kses_post( $heading_line_1 ); ?></span>
				<?php endif; ?>
				<?php if ( $heading_line_2 ) : ?>
					<span class="mx-hero__line" data-mx-split data-mx-split-delay="220"><?php echo wp_kses_post( $heading_line_2 ); ?></span>
				<?php endif; ?>
			</h1>
		<?php endif; ?>

		<div class="mx-hero__bottom">
			<div class="mx-hero__lead-wrap">
				<?php if ( $lead ) : ?>
					<p class="mx-hero__lead" data-mx-reveal style="--mx-delay:450ms"><?php echo wp_kses_post( $lead ); ?></p>
				<?php endif; ?>

				<div class="mx-actions" data-mx-reveal style="--mx-delay:600ms">
					<?php threeddx_mx_button( $button, 'solid' ); ?>
					<?php threeddx_mx_button( $secondary_button, 'glass' ); ?>
				</div>
			</div>

			<?php if ( $paragraphs ) : ?>
				<div class="mx-glass mx-hero__card" data-mx-reveal style="--mx-delay:750ms">
					<span class="mx-hero__card-tag"><?php esc_html_e( 'Why it works', 'threeddx' ); ?></span>
					<?php foreach ( $paragraphs as $paragraph ) : ?>
						<p><?php echo wp_kses_post( $paragraph ); ?></p>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<a class="mx-scroll-cue" href="#mx-after-hero" data-mx-reveal style="--mx-delay:900ms">
			<span class="mx-scroll-cue__mouse" aria-hidden="true"><span></span></span>
			<span><?php esc_html_e( 'Scroll to explore', 'threeddx' ); ?></span>
		</a>
	</div>

	<?php if ( $marquee ) : ?>
		<div class="mx-ticker" aria-hidden="true">
			<div class="mx-ticker__track">
				<?php for ( $copy = 0; $copy < 2; $copy++ ) : ?>
					<div class="mx-ticker__group">
						<?php foreach ( $marquee as $item ) : ?>
							<span class="mx-ticker__item"><?php echo esc_html( $item ); ?></span>
							<span class="mx-ticker__star">✦</span>
						<?php endforeach; ?>
					</div>
				<?php endfor; ?>
			</div>
		</div>
	<?php endif; ?>
</section>

<span id="mx-after-hero" class="mx-anchor"></span>

<?php if ( $stats ) : ?>
	<section class="mx-shell mx-stats" aria-label="<?php esc_attr_e( 'MagnetiX at a glance', 'threeddx' ); ?>">
		<div class="mx-stats__grid" style="--mx-stat-cols:<?php echo (int) count( $stats ); ?>">
			<?php foreach ( $stats as $i => $stat ) : ?>
				<div class="mx-stat" data-mx-reveal style="--mx-delay:<?php echo (int) $i * 90; ?>ms">
					<span class="mx-stat__value" data-mx-count="<?php echo (int) $stat['value']; ?>"><?php echo (int) $stat['value']; ?></span>
					<span class="mx-stat__label"><?php echo esc_html( $stat['label'] ); ?></span>
				</div>
			<?php endforeach; ?>
		</div>
	</section>
<?php endif; ?>
