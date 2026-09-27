<?php
/**
 * Cards: Checklist Feature layout (cards_checklist-feature).
 *
 * "Why Temporary Restorations Matter" — a heading + subheading, an intro
 * line, a checkmark list, and a closing paragraph on the left, paired with
 * a large image on the right.
 *
 * @package threeddx
 */

$heading      = get_sub_field( 'heading' );
$subheading   = get_sub_field( 'subheading' );
$intro        = get_sub_field( 'intro' );
$items        = get_sub_field( 'items' );
$closing_text = get_sub_field( 'closing_text' );
$image        = get_sub_field( 'image' );
$video        = get_sub_field( 'video' );
$corner_class = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );
?>

<?php // Motion spec section 02: text enters from the left, media from the right, plays once at 15% visibility. ?>
<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 xl:px-20 font-sans"<?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

	<div class="grid gap-10 lg:grid-cols-2 lg:items-start lg:gap-16">

		<div class="text-left max-w-xl"<?php echo threeddx_motion( array( 'x' => -32, 'duration' => 700 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

			<?php if ( $heading ) : ?>
				<h2 class="mb-4 text-3xl font-bold leading-tight text-neutral-700 md:text-4xl xl:text-5xl"<?php echo threeddx_motion( array( 'accent' => true, 'delay' => 120, 'duration' => 500 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<?php echo $heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</h2>
			<?php endif; ?>

			<?php if ( $subheading ) : ?>
				<p class="mb-4 text-xl font-medium text-neutral-700"<?php echo threeddx_motion( array( 'y' => 16, 'delay' => 160, 'duration' => 450 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<?php echo esc_html( $subheading ); ?>
				</p>
			<?php endif; ?>

			<?php if ( $intro ) : ?>
				<p class="mb-6 text-xl grey-l light-text"<?php echo threeddx_motion( array( 'y' => 20, 'delay' => 180, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<?php echo nl2br( esc_html( $intro ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</p>
			<?php endif; ?>

			<?php if ( ! empty( $items ) && is_array( $items ) ) : ?>
				<ul class="mb-6 space-y-3">
					<?php foreach ( $items as $item_index => $item ) : ?>
						<?php $item_delay = 260 + ( $item_index * 80 ); ?>
						<li class="flex items-center gap-3"<?php echo threeddx_motion( array( 'x' => 16, 'delay' => $item_delay, 'duration' => 400 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
							<span class="flex h-6 w-6 flex-none items-center justify-center rounded-full bg-primary-100"<?php echo threeddx_motion( array( 'scale' => 0.8, 'fade' => false, 'delay' => $item_delay, 'duration' => 400 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
								<svg class="h-3.5 w-3.5 text-primary-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
									<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
								</svg>
							</span>
							<span class="grey-l font-medium">
								<?php echo esc_html( $item['text'] ?? '' ); ?>
							</span>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<?php if ( $closing_text ) : ?>
				<p class="grey-l text-xl font-medium"<?php echo threeddx_motion( array( 'y' => 20, 'delay' => 520, 'duration' => 550 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<?php echo nl2br( esc_html( $closing_text ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</p>
			<?php endif; ?>

		</div>

		<?php if ( ! empty( $video['url'] ) ) : ?>
			<div class="h-full min-h-[320px] overflow-hidden bg-neutral-100 lg:min-h-[480px] <?php echo esc_attr( $corner_class ?: 'rounded-[2rem]' ); ?>"<?php echo threeddx_motion( array( 'scale' => 0.96, 'delay' => 80, 'duration' => 850 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<video
					class="h-full w-full object-cover"
					autoplay
					muted
					loop
					playsinline
					<?php echo ! empty( $image['url'] ) ? 'poster="' . esc_url( $image['url'] ) . '"' : ''; ?>
				>
					<source src="<?php echo esc_url( $video['url'] ); ?>" type="video/mp4">
				</video>
			</div>
		<?php elseif ( ! empty( $image['url'] ) ) : ?>
			<div class="h-full min-h-[320px] overflow-hidden bg-neutral-100 lg:min-h-[480px] <?php echo esc_attr( $corner_class ?: 'rounded-[2rem]' ); ?>"<?php echo threeddx_motion( array( 'scale' => 0.96, 'delay' => 80, 'duration' => 850 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<img
						src="<?php echo esc_url( $image['url'] ); ?>"
					alt="<?php echo esc_attr( $image['alt'] ?? '' ); ?>"
					class="h-full w-full object-cover"
					loading="lazy"
				>
			</div>
		<?php endif; ?>

	</div>

</section>

<style>
	.light-text{
		font-weight: 300 !important;
		/* color:#4D4D4D !important; */
	}
	.grey-l{
				color:#666666 !important;

	}
	</style>
