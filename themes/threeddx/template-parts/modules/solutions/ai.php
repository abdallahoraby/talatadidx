
<?php
/**
 * Solutions: AI Experts layout (solutions_ai).
 *
 * Repeaters (checklist, stats) fall back to hardcoded dummy content when
 * empty -- ACF's repeater default_value isn't reliably applied, same
 * reasoning as template-parts/footer/site-footer.php.
 *
 * @package threeddx
 */

$badge             = get_sub_field( 'badge' );
$heading_line_1    = get_sub_field( 'heading_line_1' );
$heading_line_2    = get_sub_field( 'heading_line_2' );
$description       = get_sub_field( 'description' );
$doctor_photo      = get_sub_field( 'doctor_photo' );
$doctor_name       = get_sub_field( 'doctor_name' );
$doctor_role       = get_sub_field( 'doctor_role' );
$rating            = get_sub_field( 'rating' );
$review_label      = get_sub_field( 'review_count_label' );
$checklist         = get_sub_field( 'checklist' );
$trust_text        = get_sub_field( 'trust_text' );
$button            = get_sub_field( 'button' );
$main_image        = get_sub_field( 'main_image' );
$stats             = get_sub_field( 'stats' );
$progress_label    = get_sub_field( 'progress_label' );
$progress_percent  = get_sub_field( 'progress_percent' ) !== '' ? (int) get_sub_field( 'progress_percent' ) : 85;
$corner_class      = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );

if ( ! empty( $button['link']['title'] ) && 'Button label' === $button['link']['title'] ) {
	$button['link']['title'] = 'Meet our expert';
	$button['style']         = 'secondary';
	$button['icon']          = 'none';
}

$has_checklist_content = false;
foreach ( (array) $checklist as $row ) {
	if ( ! empty( $row['text'] ) ) {
		$has_checklist_content = true;
		break;
	}
}
if ( ! $has_checklist_content ) {
	$checklist = array(
		array( 'text' => 'Reviews AI-generated treatment plans' ),
		array( 'text' => 'Ensures clinical accuracy' ),
		array( 'text' => 'Supports complex case decisions' ),
		array( 'text' => 'Supports complex case decisions' ),
	);
}

$has_stats_content = false;
foreach ( (array) $stats as $row ) {
	if ( ! empty( $row['value'] ) ) {
		$has_stats_content = true;
		break;
	}
}
if ( ! $has_stats_content ) {
	$stats = array(
		array( 'label' => 'AI Analysis Speed', 'value' => '2', 'unit' => 'Seconds' ),
		array( 'label' => 'Expert Review Time', 'value' => '24', 'unit' => 'h' ),
		array( 'label' => 'Case Accuracy', 'value' => '98', 'unit' => '%' ),
	);
}

$progress_segments = 30;
$filled_segments   = (int) round( $progress_segments * ( $progress_percent / 100 ) );
?>
<section class="overflow-hidden bg-white px-6 py-16 md:px-16 lg:px-20 <?php echo esc_attr( $corner_class ); ?>">

	<div class="grid gap-lg md:grid-cols-2 md:items-start">

		<div>
			<?php if ( $badge ) : ?>
				<span class="inline-block rounded-full border border-neutral-300 px-3 py-1 text-caption text-neutral-700"><?php echo esc_html( $badge ); ?></span>
			<?php endif; ?>

			<?php if ( $heading_line_1 || $heading_line_2 ) : ?>
				<h2 class="mt-4 font-display uppercase leading-tight text-display-24 text-primary-950 md:text-display-30">
					<?php if ( $heading_line_1 ) : ?><?php echo esc_html( $heading_line_1 ); ?><br><?php endif; ?>
					<?php if ( $heading_line_2 ) : ?><?php echo esc_html( $heading_line_2 ); ?><?php endif; ?>
				</h2>
			<?php endif; ?>

			<?php if ( $description ) : ?>
				<p class="mt-4 text-paragraph text-primary-900/80"><?php echo esc_html( $description ); ?></p>
			<?php endif; ?>

			<div class="mt-8 flex gap-6">
				<?php if ( $doctor_photo ) : ?>
					<img
						src="<?php echo esc_url( $doctor_photo['url'] ); ?>"
						alt="<?php echo esc_attr( $doctor_photo['alt'] ); ?>"
						class="h-48 w-40 flex-shrink-0 rounded-2xl object-cover"
						loading="lazy"
					>
				<?php else : ?>
					<div class="h-48 w-40 flex-shrink-0 rounded-2xl bg-neutral-100"></div>
				<?php endif; ?>

				<div>
					<?php if ( $doctor_name ) : ?>
						<p class="font-bold text-neutral-900"><?php echo esc_html( $doctor_name ); ?></p>
					<?php endif; ?>
					<?php if ( $doctor_role ) : ?>
						<p class="text-caption text-neutral-500"><?php echo esc_html( $doctor_role ); ?></p>
					<?php endif; ?>

					<?php if ( $rating ) : ?>
						<div class="mt-2 flex items-center gap-1.5">
							<span class="h-4 w-4 text-warning-400"><?php echo threeddx_icon( 'star' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<span class="font-bold text-neutral-900"><?php echo esc_html( $rating ); ?></span>
							<?php if ( $review_label ) : ?>
								<span class="text-caption text-neutral-500">(<?php echo esc_html( $review_label ); ?>)</span>
							<?php endif; ?>
						</div>
					<?php endif; ?>

					<?php if ( ! empty( $checklist ) ) : ?>
						<ul class="mt-4 space-y-2"<?php echo threeddx_reveal_group( 'point' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
							<?php foreach ( $checklist as $item ) : ?>
								<?php if ( empty( $item['text'] ) ) : continue; endif; ?>
								<li class="flex items-center gap-2 text-caption text-neutral-700">
									<span class="h-4 w-4 flex-shrink-0 text-primary-500"><?php echo threeddx_icon( 'check-circle' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
									<?php echo esc_html( $item['text'] ); ?>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>

					<?php if ( $trust_text ) : ?>
						<p class="mt-4 text-caption text-neutral-500"><?php echo esc_html( $trust_text ); ?></p>
					<?php endif; ?>

					<?php if ( $button ) : ?>
						<div class="mt-4">
							<?php threeddx_button( $button ); ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>

		<div class="relative pb-16 md:pb-20">
			<?php if ( $main_image ) : ?>
				<img
					src="<?php echo esc_url( $main_image['url'] ); ?>"
					alt="<?php echo esc_attr( $main_image['alt'] ); ?>"
					class="aspect-[4/5] w-full rounded-2xl object-cover"
					loading="lazy"
				>
			<?php else : ?>
				<div class="aspect-[4/5] w-full rounded-2xl bg-neutral-100"></div>
			<?php endif; ?>

			<?php if ( ! empty( $stats ) || $progress_label ) : ?>
				<div class="absolute inset-x-4 bottom-8 rounded-2xl bg-white p-5 shadow-xl md:inset-x-8">

					<?php if ( ! empty( $stats ) ) : ?>
						<div class="grid grid-cols-3 divide-x divide-neutral-200">
							<?php foreach ( $stats as $i => $stat ) : ?>
								<?php if ( empty( $stat['value'] ) ) : continue; endif; ?>
								<div class="<?php echo 0 === $i ? '' : 'pl-4'; ?>">
									<?php if ( ! empty( $stat['label'] ) ) : ?>
										<p class="text-custom text-neutral-500"><?php echo esc_html( $stat['label'] ); ?></p>
									<?php endif; ?>
									<p class="mt-1 flex items-baseline gap-1">
										<span class="text-h4 font-bold text-secondary-950"><?php echo esc_html( $stat['value'] ); ?></span>
										<?php if ( ! empty( $stat['unit'] ) ) : ?>
											<span class="text-caption text-neutral-400"><?php echo esc_html( $stat['unit'] ); ?></span>
										<?php endif; ?>
									</p>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<?php if ( $progress_label ) : ?>
						<div class="mt-4">
							<div class="flex items-center justify-between text-custom text-neutral-500">
								<span><?php echo esc_html( $progress_label ); ?></span>
								<span><?php echo esc_html( $progress_percent ); ?>%</span>
							</div>
							<div class="mt-2 flex items-end gap-0.5">
								<?php for ( $i = 0; $i < $progress_segments; $i++ ) : ?>
									<span class="h-4 w-1 flex-1 rounded-full <?php echo $i < $filled_segments ? 'bg-primary-500' : 'bg-primary-100'; ?>"></span>
								<?php endfor; ?>
							</div>
						</div>
					<?php endif; ?>

				</div>
			<?php endif; ?>
		</div>

	</div>

</section>
