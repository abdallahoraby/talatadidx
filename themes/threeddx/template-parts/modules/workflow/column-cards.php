<?php
/**
 * Workflow: Column Cards layout (workflow_column-cards).
 *
 * "How Chairside Assistance Fits Into Your Workflow" — a dark panel with a
 * centered badge + heading, and a row of equal-width cards (title, subtitle,
 * image, description) beneath it.
 *
 * @package threeddx
 */

$badge             = get_sub_field( 'badge' );
$heading           = get_sub_field( 'heading' );
$background_image  = get_sub_field( 'background_image' );
$cards             = get_sub_field( 'cards' );
$corner_class      = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );

$bg_url = ! empty( $background_image['url'] ) ? $background_image['url'] : null;
?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 lg:px-20 font-sans">
	<div
		class="relative overflow-hidden rounded-[2.5rem] bg-cover px-6 py-16 text-center md:px-16 md:py-20 <?php echo esc_attr( $corner_class ); ?>"
		<?php if ( $bg_url ) : ?>
			style="background-image: url('<?php echo esc_url( $bg_url ); ?>');"
		<?php endif; ?>
	>
		<div class="relative z-10">

			<?php if ( $badge ) : ?>
				<span class="mb-4 inline-flex items-center rounded-full border border-white/20 bg-white/10 px-4 py-2 text-white/90 backdrop-blur-md">
					<?php echo esc_html( $badge ); ?>
				</span>
			<?php endif; ?>

			<?php if ( $heading ) : ?>
				<h2 class="mx-auto mb-12 max-w-3xl text-3xl font-bold leading-tight text-white md:text-5xl">
					<?php echo nl2br( wp_kses_post( $heading ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</h2>
			<?php endif; ?>

			<?php if ( ! empty( $cards ) && is_array( $cards ) ) : ?>
				<div class="grid gap-8 text-left md:grid-cols-3"<?php echo threeddx_reveal_group( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<?php foreach ( $cards as $card ) : ?>
						<div class="flex flex-col rounded-[2rem] border border-white/30 bg-white/5 p-8">

							<?php if ( ! empty( $card['title'] ) ) : ?>
								<h3 class="text-2xl-140 font-bold text-primary-500">
									<?php echo esc_html( $card['title'] ); ?>
								</h3>
							<?php endif; ?>

							<p class="mb-4 font-medium text-primary-500">
								<?php echo ! empty( $card['subtitle'] ) ? esc_html( $card['subtitle'] ) : '&nbsp;'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</p>

							<?php if ( ! empty( $card['image']['url'] ) ) : ?>
								<div class="mb-6 aspect-[4/3] overflow-hidden rounded-2xl bg-neutral-100">
									<img
										src="<?php echo esc_url( $card['image']['url'] ); ?>"
										alt="<?php echo esc_attr( $card['image']['alt'] ?? '' ); ?>"
										class="h-full w-full object-cover"
										loading="lazy"
									>
								</div>
							<?php endif; ?>

							<?php if ( ! empty( $card['description'] ) ) :
								$paragraphs = preg_split( '/\r\n\s*\r\n|\n\s*\n/', trim( $card['description'] ) );
							?>
								<div class="space-y-3 text-white desc-w">
									<?php foreach ( $paragraphs as $paragraph ) :
										$paragraph = trim( $paragraph );
										if ( '' === $paragraph ) {
											continue;
										}
									?>
										<p><?php echo esc_html( $paragraph ); ?></p>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>

						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

		</div>
	</div>
</section>
<style>
	.desc-w{
		    width: 90%;
	}
	</style>
