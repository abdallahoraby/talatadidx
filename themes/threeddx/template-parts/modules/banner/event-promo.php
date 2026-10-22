<?php
/**
 * Banner: Event Promo layout (banner_event-promo).
 *
 * Event banner: a two-line heading and date on the left, the speaker photo
 * in the middle, and a badge + name on the right. Geometry, type and colours
 * follow the Figma "Event Banner" frame (1280 x 198, 12px radius); all
 * styling lives in src/scss/components/_event-promo.scss, which scales the
 * Figma layout with the banner's own width and reflows it on tablet/phone.
 *
 * The "Corner Rounding" field is intentionally not applied: the design fixes
 * this banner at 12px, which none of the field's options provide.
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
$summit_type    = (bool) get_sub_field( 'summit_type' );
$is_wide        = (bool) get_sub_field( 'wide' );

$bg_url    = ! empty( $bg_image['url'] ) ? $bg_image['url'] : null;
$photo_alt = ! empty( $middle_image['alt'] ) ? $middle_image['alt'] : (string) $speaker_name;
?>

<?php // Wide (2026 home page, Figma 7974:42792): 60px side margins at 1440 and 16px corners (_home-final.scss). ?>
<section class="<?php echo $is_wide ? 'hf-section hf-event' : 'max-w-7xl mx-auto px-4 md:px-10 xl:px-20'; ?> font-sans">
	<div
		class="ep<?php echo $summit_type ? ' ep--summit' : ''; ?>"
		<?php if ( $bg_url ) : ?>
			style="--ep-bg-image: url('<?php echo esc_url( $bg_url ); ?>');"
		<?php endif; ?>
	>
		<div class="ep__inner">

			<div class="ep__copy">
				<?php if ( $heading_line_1 || $heading_line_2 ) : ?>
					<h2 class="ep__title">
						<?php if ( $heading_line_1 ) : ?>
							<span class="ep__line ep__line--1"><?php echo esc_html( $heading_line_1 ); ?></span>
						<?php endif; ?>
						<?php if ( $heading_line_2 ) : ?>
							<span class="ep__line ep__line--2"><?php echo esc_html( $heading_line_2 ); ?></span>
						<?php endif; ?>
					</h2>
				<?php endif; ?>

				<?php if ( $date_line ) : ?>
					<p class="ep__date"><?php echo esc_html( $date_line ); ?></p>
				<?php endif; ?>
			</div>

			<?php if ( ! empty( $middle_image['url'] ) ) : ?>
				<div class="ep__photo">
					<img
						src="<?php echo esc_url( $middle_image['url'] ); ?>"
						alt="<?php echo esc_attr( $photo_alt ); ?>"
						width="<?php echo esc_attr( $middle_image['width'] ?? 832 ); ?>"
						height="<?php echo esc_attr( $middle_image['height'] ?? 1248 ); ?>"
						class="no-hover-zoom"
						loading="lazy"
					>
				</div>
			<?php endif; ?>

			<?php if ( $badge_text || $speaker_name ) : ?>
				<div class="ep__speaker">
					<?php if ( $badge_text ) : ?>
						<span class="ep__badge"><?php echo esc_html( $badge_text ); ?></span>
					<?php endif; ?>
					<?php if ( $speaker_name ) : ?>
						<p class="ep__name speaker-card__desc"><?php echo esc_html( $speaker_name ); ?></p>
					<?php endif; ?>
				</div>
			<?php endif; ?>

		</div>
	</div>
</section>

<style>
.speaker-card__desc {
	color: #E6E6E6 ;
					}
	</style>
