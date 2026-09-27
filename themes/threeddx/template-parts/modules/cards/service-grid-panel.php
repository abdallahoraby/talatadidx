<?php
/**
 * Cards: Service Grid Panel layout (cards_service-grid-panel).
 *
 * "Mobile Lab Support" — a light-blue panel (with the dotted wave along its
 * top) holding a heading + description, and a grid of icon + title service
 * cards.
 *
 * Figma (Temporary Restorations 2846:24068): the panel belongs to the
 * "Work With the Workflow" block above it, so it sits 40px below that module
 * instead of the usual 80px section gap. 32px radius, #BCE7FE border, 40/54
 * padding from the outer edge (Figma strokes sit inside, so 39/53 here);
 * four 269x168 cards, 32px apart.
 *
 * @package threeddx
 */

$heading           = get_sub_field( 'heading' );
$description       = get_sub_field( 'description' );
$items             = get_sub_field( 'items' );
$corner_class      = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );
?>

<section class="max-w-7xl mx-auto !mt-10 px-4 sm:px-6 md:px-10 xl:px-20 font-sans [font-optical-sizing:none]">
	<div class="relative isolate overflow-hidden border border-[#BCE7FE] bg-primary-50 px-6 py-[39px] md:px-10 xl:px-[53px] <?php echo esc_attr( $corner_class ?: 'rounded-[32px]' ); ?>">

		<?php // Figma: the dotted wave (1272x318, image 126.83% tall) along the top, blended plus-lighter so only its light dots show. ?>
		<div class="pointer-events-none absolute inset-x-1 top-0 -z-10 h-[318px] overflow-hidden mix-blend-plus-lighter" aria-hidden="true">
			<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/guides-dot-wave.png' ) ); ?>" alt="" class="absolute left-0 top-0 h-[126.83%] w-full max-w-none object-cover" loading="lazy">
		</div>

		<?php if ( $heading || $description ) : ?>
			<div class="mb-10 flex flex-col items-start gap-4">
				<?php if ( $heading ) : ?>
					<h2 class="text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[40px] xl:text-[48px]">
						<?php echo wp_kses_post( $heading ); ?>
					</h2>
				<?php endif; ?>

				<?php if ( $description ) : ?>
					<p class="text-[18px] font-medium leading-[1.4] text-[#4D4D4D] md:text-xl">
						<?php echo esc_html( $description ); ?>
					</p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $items ) && is_array( $items ) ) : ?>
			<div class="grid gap-6 sm:grid-cols-2 lg:gap-8 min-[1024px]:grid-cols-4"<?php echo threeddx_reveal_group( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php foreach ( $items as $item ) : ?>
					<div class="flex flex-col items-start gap-4 rounded-3xl border border-[#E6E6E6] bg-white p-6">

						<?php if ( ! empty( $item['icon']['url'] ) ) : ?>
							<span class="flex h-[46px] w-[46px] flex-none items-center justify-center rounded-xl bg-primary-500/[0.14]">
								<img
									src="<?php echo esc_url( $item['icon']['url'] ); ?>"
									alt="<?php echo esc_attr( $item['icon']['alt'] ?? '' ); ?>"
									class="h-6 w-6 object-contain"
									loading="lazy"
								>
							</span>
						<?php endif; ?>

						<?php if ( ! empty( $item['title'] ) ) : ?>
							<p class="text-xl font-medium leading-[1.4] text-[#1A1A1A]">
								<?php echo wp_kses( $item['title'], array( 'br' => array() ) ); ?>
							</p>
						<?php endif; ?>

					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

	</div>
</section>
