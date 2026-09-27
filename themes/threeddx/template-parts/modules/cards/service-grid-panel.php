<?php
/**
 * Cards: Service Grid Panel layout (cards_service-grid-panel).
 *
 * "Mobile Lab Support" — a light-blue panel (with an optional background
 * pattern image) holding a heading + description, and a grid of icon +
 * title service cards.
 *
 * @package threeddx
 */

$background_image = get_sub_field( 'background_image' );
$heading           = get_sub_field( 'heading' );
$description       = get_sub_field( 'description' );
$items             = get_sub_field( 'items' );
$corner_class      = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );

$bg_url = ! empty( $background_image['url'] ) ? $background_image['url'] : null;
?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 lg:px-20 font-sans">
	<div
		class="overflow-hidden border border-primary-200 rounded-[2.5rem] bg-primary-50 bg-cover p-6 md:p-16 <?php echo esc_attr( $corner_class ); ?>"
		<?php if ( $bg_url ) : ?>
			style="background-image: url('<?php echo esc_url( $bg_url ); ?>');"
		<?php endif; ?>
	>

		<?php if ( $heading ) : ?>
			<h2 class="mb-4 text-3xl font-bold leading-tight text-neutral-700 md:text-5xl">
				<?php echo $heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</h2>
		<?php endif; ?>

		<?php if ( $description ) : ?>
			<p class="mb-8 text-xl text-neutral-600 font-medium">
				<?php echo esc_html( $description ); ?>
			</p>
		<?php endif; ?>

		<?php if ( ! empty( $items ) && is_array( $items ) ) : ?>
			<div class="grid gap-6 sm:grid-cols-2 md:grid-cols-4"<?php echo threeddx_reveal_group( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php foreach ( $items as $item ) : ?>
					<div class="rounded-2xl border border-neutral-300 bg-white p-6 ">

						<?php if ( ! empty( $item['icon']['url'] ) ) : ?>
							<span class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-primary-100">
								<img
									src="<?php echo esc_url( $item['icon']['url'] ); ?>"
									alt="<?php echo esc_attr( $item['icon']['alt'] ?? '' ); ?>"
									class="h-8 w-8 object-contain"
									loading="lazy"
								>
							</span>
						<?php endif; ?>

						<?php if ( ! empty( $item['title'] ) ) : ?>
							<p class="text-xl font-medium text-neutral-900">
								<?php echo esc_html( $item['title'] ); ?>
							</p>
						<?php endif; ?>

					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

	</div>
</section>
