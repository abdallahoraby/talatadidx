<?php
/**
 * Promo: FAQ (promo_faq). Promotions "Questions about our dental lab
 * services and pricing" (Figma 10441:13738): a #F0F9FF band, 60px padded,
 * with a soft photo at the bottom left (shown at its own size: 660x1287 on
 * Promotions, 780x700 on iSmile; 55% with fades to the band
 * colour, baked into one image) behind a 440px column holding the header
 * (369px wide: a 13px caps cyan eyebrow 12px over a 48/1.2 bold navy
 * heading), 120px from the questions, 16px apart (the shared FAQ question,
 * template-parts/components/faq-item.php). The first question starts open.
 * An optional outlined "View all FAQs" button sits 24px under the heading.
 * A wide photo (iSmile) is a background from the top instead, behind the
 * heading, so a long list of questions leaves no empty gap (see $place).
 *
 * Questions: one per row of the repeater (answer: one paragraph per line).
 *
 * @package threeddx
 */

$image = get_sub_field( 'image' );
$items = array_values( array_filter( (array) get_sub_field( 'questions' ), fn( $q ) => ! empty( $q['question'] ) ) );
$uid   = wp_unique_id( 'promo-faq-' );
$head  = (int) get_sub_field( 'head_width' ); // iSmile (10315:14665): a 471px header column, heading full width.

// Photo placement. "background": the photo is the band's background from the top left, at its own size, set 33px
// down as in Figma 10315:14665 (a 780x700 photo at the foot of a 733px band), so it stays behind the heading however
// many questions make the band taller. "bottom": pinned to the bottom left (Promotions). Auto: wide photos are
// backgrounds, tall ones sit at the bottom.
$place = (string) get_sub_field( 'image_place' );
if ( ! in_array( $place, array( 'background', 'bottom' ), true ) ) {
	$place = ( (int) ( $image['height'] ?? 0 ) > (int) ( $image['width'] ?? 0 ) ) ? 'bottom' : 'background';
}

threeddx_promo_section_open( 'relative overflow-hidden bg-[#F0F9FF]' );
?>
	<?php if ( ! empty( $image['url'] ) && 'background' === $place ) : ?>
		<div class="pointer-events-none absolute inset-0 hidden min-[1024px]:block" style="<?php echo esc_attr( 'background:url("' . esc_url( $image['url'] ) . '") left 33px / auto no-repeat;' ); ?>" aria-hidden="true"></div>
	<?php elseif ( ! empty( $image['url'] ) ) : ?>
		<img width="<?php echo (int) ( $image['width'] ?? 660 ); ?>" height="<?php echo (int) ( $image['height'] ?? 1287 ); ?>" src="<?php echo esc_url( $image['url'] ); ?>" alt="" class="pointer-events-none absolute bottom-0 left-0 hidden max-w-none min-[1024px]:block" loading="lazy" aria-hidden="true">
	<?php endif; ?>
	<div class="relative mx-auto max-w-7xl px-4 md:px-10 xl:px-[60px]" data-faq-hub>
		<div class="flex flex-col gap-8 min-[1024px]:flex-row min-[1024px]:items-start min-[1024px]:gap-16 xl:gap-[120px]">
			<div class="flex flex-col gap-3 min-[1024px]:w-[36%] min-[1024px]:flex-none <?php echo $head ? 'xl:w-[var(--faq-head)]' : 'xl:w-[440px] xl:pr-[71px]'; ?>"<?php echo $head ? ' style="--faq-head:' . $head . 'px"' : ''; ?><?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php if ( get_sub_field( 'eyebrow' ) ) : ?>
					<p class="text-[13px] font-bold uppercase leading-[1.4] tracking-[1.04px] text-primary-500"><?php echo esc_html( get_sub_field( 'eyebrow' ) ); ?></p>
				<?php endif; ?>
				<h2 class="text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[40px] xl:text-[48px]"><?php echo esc_html( get_sub_field( 'heading' ) ); ?></h2>
				<?php if ( ! empty( get_sub_field( 'link' )['url'] ) ) : ?>
					<div class="pt-3"><?php threeddx_promo_button( get_sub_field( 'link' ), 'outline' ); ?></div>
				<?php endif; ?>
			</div>
			<div class="flex min-w-0 flex-1 flex-col gap-4">
				<?php foreach ( $items as $qi => $q ) : ?>
					<?php
					get_template_part(
						'template-parts/components/faq-item',
						null,
						array(
							'question' => $q['question'],
							'answer'   => $q['answer'] ?? '',
							'open'     => 0 === $qi,
							'id'       => "{$uid}-q-{$qi}",
						)
					);
					?>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
