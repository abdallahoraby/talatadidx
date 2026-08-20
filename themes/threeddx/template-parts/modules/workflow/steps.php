<?php
/**
 * Workflow: Steps with Image layout (workflow_steps).
 *
 * @package threeddx
 */

$badge          = get_sub_field( 'badge' );
$heading_line_1 = get_sub_field( 'heading_line_1' );
$heading_line_2 = get_sub_field( 'heading_line_2' );
$description    = get_sub_field( 'description' );
$image          = get_sub_field( 'image' );
$steps          = get_sub_field( 'steps' );
$corner_class   = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );
?>

<section class="overflow-hidden bg-white px-6 py-16 md:px-16 <?php echo esc_attr( $corner_class ); ?>">
	<div class="mx-auto grid max-w-7xl grid-cols-1 gap-10 lg:grid-cols-[minmax(0,1.05fr)_minmax(0,0.95fr)] lg:items-start">

		<div class="space-y-6">

			<?php if ( $badge ) : ?>
				<span class="inline-flex items-center rounded-full border border-primary-200 bg-primary-50 px-4 py-1.5 text-xs font-medium text-primary-600">
					<?php echo esc_html( $badge ); ?>
				</span>
			<?php endif; ?>

			<?php if ( $heading_line_1 || $heading_line_2 ) : ?>
				<h2 class="text-3xl font-bold leading-tight text-neutral-900 md:text-4xl lg:text-5xl">
					<?php if ( $heading_line_1 ) : ?>
						<?php $words = explode( ' ', trim( $heading_line_1 ), 2 ); ?>
						<span class="block">
							<span class="text-primary-500"><?php echo esc_html( $words[0] ); ?></span>
							<?php if ( isset( $words[1] ) ) : ?>
								<?php echo ' ' . esc_html( $words[1] ); ?>
							<?php endif; ?>
						</span>
					<?php endif; ?>
					<?php if ( $heading_line_2 ) : ?>
						<?php $words = explode( ' ', trim( $heading_line_2 ), 2 ); ?>
						<span class="block">
							<span class="text-primary-500"><?php echo esc_html( $words[0] ); ?></span>
							<?php if ( isset( $words[1] ) ) : ?>
								<?php echo ' ' . esc_html( $words[1] ); ?>
							<?php endif; ?>
						</span>
					<?php endif; ?>
				</h2>
			<?php endif; ?>

			<?php if ( $description ) : ?>
				<p class="text-neutral-600"><?php echo esc_html( $description ); ?></p>
			<?php endif; ?>

			<?php if ( $image ) : ?>
				<img
					src="<?php echo esc_url( $image['url'] ); ?>"
					alt="<?php echo esc_attr( ! empty( $image['alt'] ) ? $image['alt'] : $heading_line_1 ); ?>"
					class="w-full rounded-2xl object-cover"
					loading="lazy"
				>
			<?php endif; ?>
		</div>

		<?php if ( ! empty( $steps ) ) : ?>
			<div class="space-y-3 rounded">
				<?php foreach ( $steps as $index => $step ) : ?>
					<?php
					$title = ! empty( $step['title'] ) ? $step['title'] : '';
					$text  = ! empty( $step['description'] ) ? $step['description'] : '';
					?>
					<div class="rounded-[32px] border border-neutral-200 bg-white p-6 shadow-sm">
						<div class="mb-3 inline-flex h-12 w-12 items-center justify-center rounded-full text-primary-500">
							<span class="font-bold"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>
						</div>
						<?php if ( $title ) : ?>
							<h3 class="text-h5 font-bold text-primary-950"><?php echo esc_html( $title ); ?></h3>
						<?php endif; ?>
						<?php if ( $text ) : ?>
							<p class="mt-2 text-neutral-500"><?php echo esc_html( $text ); ?></p>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

	</div>
</section>
