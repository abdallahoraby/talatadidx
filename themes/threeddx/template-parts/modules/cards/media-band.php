<?php
/**
 * Cards: Media Band layout (cards_media-band).
 *
 * "Designed to Work With Your Intraoral Scanner" (AOX Kit, Figma 9123:50466):
 * a navy band (#032B3C into #3D7E96 towards the top left) with a photo on the
 * left and a heading over a lead on the right, centred against the photo.
 *
 * At 1440: 96px band, 80px sides; a 600x420 photo (24px corners) 80px from
 * the 600px copy: a 48/1 medium white heading, 20px to a 20/1.4 medium #E6E6E6
 * lead (a blank line starts a new paragraph).
 *
 * @package threeddx
 */

$image   = get_sub_field( 'image' );
$heading = get_sub_field( 'heading' );
$text    = get_sub_field( 'text' );
$band    = threeddx_band();

$paras = array_values( array_filter( array_map( 'trim', preg_split( '/\R\s*\R/', trim( (string) $text ) ) ) ) );
?>

<?php // Figma gradient handles: #032B3C past the bottom right, #3D7E96 well beyond the top left. ?>
<section class="<?php echo esc_attr( $band['class'] ); ?> bg-[linear-gradient(289deg,#032B3C_-14%,#3D7E96_156%)] font-sans [font-optical-sizing:none]"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mx-auto grid max-w-7xl items-center gap-10 px-4 sm:px-6 md:px-10 lg:grid-cols-2 xl:gap-20 xl:px-20">
		<?php if ( ! empty( $image['url'] ) ) : ?>
			<div class="aspect-[600/420] overflow-hidden rounded-3xl bg-primary-900"<?php echo threeddx_motion( array( 'scale' => 0.96, 'duration' => 850 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<img src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( threeddx_image_alt( $image, wp_strip_all_tags( (string) $heading ) ) ); ?>" class="h-full w-full object-cover" loading="lazy">
			</div>
		<?php endif; ?>
		<div class="flex flex-col gap-5"<?php echo threeddx_motion( array( 'x' => 32, 'duration' => 700 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php if ( $heading ) : ?>
				<h2 class="text-[32px] font-medium !leading-none text-white md:text-[40px] xl:text-[48px]"><?php echo wp_kses_post( $heading ); ?></h2>
			<?php endif; ?>
			<?php if ( $paras ) : ?>
				<div class="flex flex-col gap-7 text-lg font-medium leading-[1.4] text-[#E6E6E6] md:text-xl">
					<?php foreach ( $paras as $p ) : ?>
						<p><?php echo esc_html( $p ); ?></p>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
