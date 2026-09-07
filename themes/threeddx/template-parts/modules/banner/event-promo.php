<?php
/**
 * Banner: Event Promo layout (banner_event-promo).
 *
 * A full-bleed event banner: a background graphic, a two-line headline plus
 * date on the left, and a foreground "speaker" photo on the right with a
 * badge + name overlay.
 *
 * Note: this theme's Tailwind config only defines `md` (768px) and `lg`
 * (1440px) breakpoints -- there is no `sm`. Never pair `hidden` with an
 * `sm:` variant here; it will never un-hide.
 *
 * @package threeddx
 */

$bg_image      = get_sub_field( 'background_image' );
$middle_image  = get_sub_field( 'middle_image' );
$heading_line_1 = get_sub_field( 'heading_line_1' );
$heading_line_2 = get_sub_field( 'heading_line_2' );
$date_line     = get_sub_field( 'date_line' );
$badge_text    = get_sub_field( 'badge_text' );
$speaker_name  = get_sub_field( 'speaker_name' );
$corner_class  = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );

$bg_url = ! empty( $bg_image['url'] ) ? $bg_image['url'] : null;
?>

<section class="max-w-7xl mx-auto px-4 md:px-10 lg:px-16 py-16 font-sans">
	<div
		class="relative flex min-h-[280px] items-center overflow-hidden bg-neutral-900 bg-cover bg-center px-6 py-12 md:min-h-[400px] md:px-16 <?php echo esc_attr( $corner_class ?: 'rounded-[2rem]' ); ?>"
		<?php if ( $bg_url ) : ?>
			style="background-image: url('<?php echo esc_url( $bg_url ); ?>');"
		<?php endif; ?>
	>

		<div class="relative z-10 max-w-xl space-y-2">
			<?php if ( $heading_line_1 ) : ?>
				<h2 class="text-3xl font-extrabold uppercase leading-tight text-white md:text-5xl lg:text-6xl">
					<?php echo esc_html( $heading_line_1 ); ?>
				</h2>
			<?php endif; ?>

			<?php if ( $heading_line_2 ) : ?>
				<h2 class="text-3xl font-extrabold uppercase leading-tight text-white md:text-5xl lg:text-6xl">
					<?php echo esc_html( $heading_line_2 ); ?>
				</h2>
			<?php endif; ?>

			<?php if ( $date_line ) : ?>
				<p class="pt-2 text-2xl font-extrabold uppercase leading-tight text-white md:text-4xl">
					<?php echo esc_html( $date_line ); ?>
				</p>
			<?php endif; ?>
		</div>

		<?php if ( ! empty( $middle_image['url'] ) ) : ?>
			<div class="pointer-events-none absolute bottom-0 right-0 hidden h-full items-end md:right-6 md:flex">
				<img
					src="<?php echo esc_url( $middle_image['url'] ); ?>"
					alt="<?php echo esc_attr( $middle_image['alt'] ?? '' ); ?>"
					class="h-full max-h-[110%] w-auto object-contain object-bottom"
					loading="lazy"
				>
			</div>
		<?php endif; ?>

		<?php if ( $badge_text || $speaker_name ) : ?>
			<div class="relative z-10 ml-auto hidden flex-col items-start gap-3 self-start pt-4 md:flex md:pr-32 lg:pr-56">
				<?php if ( $badge_text ) : ?>
					<span class="inline-flex items-center rounded-full bg-secondary-500 px-4 py-1.5 text-sm font-medium text-white">
						<?php echo esc_html( $badge_text ); ?>
					</span>
				<?php endif; ?>

				<?php if ( $speaker_name ) : ?>
					<p class="text-2xl font-extrabold uppercase leading-tight text-white md:text-4xl">
						<?php echo esc_html( $speaker_name ); ?>
					</p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

	</div>
</section>
