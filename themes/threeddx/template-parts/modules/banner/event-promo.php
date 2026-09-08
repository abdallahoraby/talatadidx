<?php
/**
 * Banner: Event Promo layout (banner_event-promo).
 *
 * A full-bleed event banner in three columns: header/subheader/date on the
 * left (vertically centered), a speaker photo in the middle, and a badge +
 * name on the right, hugging the right edge. The subheader renders as
 * hollow/outline text in a lighter weight than the header/date.
 *
 * Note: this theme's Tailwind config only defines `md` (768px) and `lg`
 * (1440px) breakpoints -- there is no `sm`. Never pair `hidden` with an
 * `sm:` variant here; it will never un-hide.
 *
 * @package threeddx
 */

$bg_image       = get_sub_field( 'background_image' );
$middle_image   = get_sub_field( 'middle_image' );
$heading_line_1 = get_sub_field( 'heading_line_1' );
$heading_line_2 = get_sub_field( 'heading_line_2' );
$date_line      = get_sub_field( 'date_line' );
$badge_text     = get_sub_field( 'badge_text' );
$speaker_name   = get_sub_field( 'speaker_name' );
$corner_class   = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );

$bg_url = ! empty( $bg_image['url'] ) ? $bg_image['url'] : null;
?>

<section class="max-w-7xl mx-auto px-4 md:px-10 lg:px-16 py-16 font-sans">
	<div
		class="relative flex max-h-[200px] items-stretch overflow-hidden bg-neutral-900 bg-cover bg-center px-6 py-6 md:px-12 <?php echo esc_attr( $corner_class ?: 'rounded-[2rem]' ); ?>"
		<?php if ( $bg_url ) : ?>
			style="background-image: url('<?php echo esc_url( $bg_url ); ?>');"
		<?php endif; ?>
	>
		<div class="relative z-10 flex w-full items-stretch gap-4 md:gap-8">

			<div class="flex flex-col justify-center text-center space-y-0.5">
				<?php if ( $heading_line_1 ) : ?>
					<h2 class="text-xl font-extrabold uppercase leading-tight text-white md:text-3xl lg:text-4xl">
						<?php echo esc_html( $heading_line_1 ); ?>
					</h2>
				<?php endif; ?>

				<?php if ( $heading_line_2 ) : ?>
					<h2 class="text-neutral-200 text-xl font-light-w uppercase leading-tight md:text-3xl lg:text-4xl">
						<?php echo esc_html( $heading_line_2 ); ?>
					</h2>
				<?php endif; ?>

				<?php if ( $date_line ) : ?>
					<p class="pt-1 text-lg font-extrabold uppercase leading-tight text-white md:text-xl lg:text-2xl">
						<?php echo esc_html( $date_line ); ?>
					</p>
				<?php endif; ?>
			</div>

			<?php if ( ! empty( $middle_image['url'] ) ) : ?>
				<div class="hidden w-[180px] flex-shrink-0 self-stretch md:block md:w-[240px] lg:w-[300px]">
					<img
						src="<?php echo esc_url( $middle_image['url'] ); ?>"
						alt="<?php echo esc_attr( $middle_image['alt'] ?? '' ); ?>"
						class="w-full object-cover object-top img-st"
						loading="lazy"
					>
				</div>
			<?php endif; ?>

			<?php if ( $badge_text || $speaker_name ) : ?>
				<div class="hidden flex-col justify-center gap-3 text-right md:flex">
					<?php if ( $badge_text ) : ?>
						<span class="inline-flex items-end badge-w items-center rounded-full bg-secondary-500 px-4 py-1.5 text-sm font-medium text-white">
							<?php echo esc_html( $badge_text ); ?>
						</span>
					<?php endif; ?>

					<?php if ( $speaker_name ) : ?>
						<p class="text-xl font-extrabold uppercase leading-tight text-white md:text-3xl lg:text-4xl">
							<?php echo esc_html( $speaker_name ); ?>
						</p>
					<?php endif; ?>
				</div>
			<?php endif; ?>

		</div>
	</div>
</section>

<style>
	.event-promo-outline {
		color: transparent;
		-webkit-text-stroke: 1px #ffffff;
		text-stroke: 1px #ffffff;
	}
	.img-st{
		    margin-top: -3.1rem;
			width: 70%;
	}
	.font-light-w{
		font-weight: 300;
	}
	.badge-w{
		width: 80%;
	}
</style>
