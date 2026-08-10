<?php
/**
 * Cards: Card with Image layout (cards_card).
 *
 * @package threeddx
 */

$badge        = get_sub_field( 'badge' );
$heading      = get_sub_field( 'heading' );
$subheading   = get_sub_field( 'subheading' );
$description  = get_sub_field( 'description' );
$image        = get_sub_field( 'image' );
$button       = get_sub_field( 'button' );
$corner_class = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );
?>

<section class="overflow-hidden px-6 py-16 md:px-16 <?php echo esc_attr( $corner_class ); ?>">
	<div class="mx-auto max-w-6xl">
		<div class="flex gap-6 lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)] lg:items-center">
			<div class="space-y-6">
				<?php if ( $badge ) : ?>
					<span class="inline-block rounded-full border border-neutral-300 px-3 py-1 text-caption text-neutral-700"><?php echo esc_html( $badge ); ?></span>
				<?php endif; ?>

				<div class="space-y-4">
					<?php if ( $heading ) : ?>
						<h2 class="font-display uppercase text-h1  md:text-lg"><?php echo esc_html( $heading ); ?></h2>
					<?php endif; ?>

                    	<?php if ( $subheading ) : ?>
						<h3 class="font-display uppercase text-primary-500 text-h1  md:text-lg"><?php echo esc_html( $subheading ); ?></h3>
					<?php endif; ?>
                    
					<?php if ( $description ) : ?>
						<p class="max-w-2xl text-paragraph text-neutral-700"><?php echo esc_html( $description ); ?></p>
					<?php endif; ?>
				</div>

				<?php if ( $button ) : ?>
					<div class="mt-6"><?php threeddx_button( $button ); ?></div>
				<?php endif; ?>
			</div>

			<?php if ( $image ) : ?>
				<?php $image_alt = ! empty( $image['alt'] ) ? $image['alt'] : $heading; ?>
				<div class="overflow-hidden rounded-[32px] bg-neutral-100">
                
					<img
						src="<?php echo esc_url( $image['url'] ); ?>"
						alt="<?php echo esc_attr( $image_alt ); ?>"
						class="min-h-[600px] max-w-3xl object-cover"
						loading="lazy"
					>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
