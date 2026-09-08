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

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 lg:px-16 py-16 font-sans">

	<div class="grid gap-10 lg:grid-cols-2 lg:items-start lg:gap-16">

		<div class="text-left max-w-xl">

			<?php if ( $heading ) : ?>
				<h2 class="mb-4 text-3xl font-bold leading-tight text-neutral-900 md:text-4xl lg:text-5xl">
					<?php echo $heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</h2>
			<?php endif; ?>

			<?php if ( $subheading ) : ?>
				<p class="mb-4 text-xl font-semibold text-neutral-700">
					<?php echo esc_html( $subheading ); ?>
				</p>
			<?php endif; ?>

			<?php if ( $intro ) : ?>
				<p class="mb-6 text-xl text-neutral-600">
					<?php echo nl2br( esc_html( $intro ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</p>
			<?php endif; ?>

			<?php if ( ! empty( $items ) && is_array( $items ) ) : ?>
				<ul class="mb-6 space-y-3">
					<?php foreach ( $items as $item ) : ?>
						<li class="flex items-center gap-3">
							<span class="flex h-6 w-6 flex-none items-center justify-center rounded-full bg-primary-100">
								<svg class="h-3.5 w-3.5 text-primary-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
									<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
								</svg>
							</span>
							<span class="text-neutral-700">
								<?php echo esc_html( $item['text'] ?? '' ); ?>
							</span>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<?php if ( $closing_text ) : ?>
				<p class="text-neutral-600 text-xl ">
					<?php echo nl2br( esc_html( $closing_text ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</p>
			<?php endif; ?>

		</div>

		<?php if ( ! empty( $video['url'] ) ) : ?>
			<div class="h-full min-h-[320px] overflow-hidden bg-neutral-100 lg:min-h-[480px] <?php echo esc_attr( $corner_class ?: 'rounded-[2rem]' ); ?>">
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
			<div class="h-full min-h-[320px] overflow-hidden bg-neutral-100 lg:min-h-[480px] <?php echo esc_attr( $corner_class ?: 'rounded-[2rem]' ); ?>">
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
