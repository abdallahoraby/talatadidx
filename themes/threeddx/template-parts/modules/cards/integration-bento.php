<?php
/**
 * Cards: Integration Bento layout (cards_integration-bento).
 *
 * Company "Integration Partners" (Figma 9123:53087): the heading and a
 * 20/1.4 light text in two equal columns (116px tall at 1440), then 48px down
 * a 4-column grid, 24px apart, of:
 *  - Intro tiles (two columns wide; "tall" ones two rows high): navy or
 *    orange, 32px corners, 40px padding, copy at the foot (a white 46px icon
 *    chip, a 32/1.1 bold white title, a 20/1.4 light white text, 16px apart)
 *    and four slowly pulsing rings in the top right corner.
 *  - Partner cards: white, 1px #BCE7FE, 24px corners, 24px padding, a soft
 *    shadow, 208px tall (288px beside a short intro tile): the logo in a
 *    190x72 box, centred, over the name (16/1.4 bold navy), the address
 *    (14/1.4 light #525252) and, with a link, a 36px #F0F9FF arrow disc.
 *
 * @package threeddx
 */

$heading = get_sub_field( 'heading' );
$intro   = get_sub_field( 'intro' );
$items   = array_values( (array) get_sub_field( 'items' ) );
$band    = threeddx_band();

$icons = array(
	'cube' => '<path d="M20.5 7.278 12 12m0 0L3.5 7.278M12 12v9.5m9-5.441V7.941c0-.342 0-.514-.05-.666a1 1 0 0 0-.215-.364c-.109-.119-.258-.202-.558-.368l-7.4-4.111c-.284-.158-.425-.237-.576-.267a1 1 0 0 0-.402 0c-.15.03-.292.11-.576.267l-7.4 4.11c-.3.167-.45.25-.558.369a1 1 0 0 0-.215.364C3 7.427 3 7.599 3 7.941v8.118c0 .342 0 .514.05.666a1 1 0 0 0 .215.364c.109.119.258.202.558.368l7.4 4.111c.284.158.425.237.576.267.133.028.27.028.402 0 .15-.03.292-.11.576-.267l7.4-4.11c.3-.167.45-.25.558-.369a1 1 0 0 0 .215-.364c.05-.152.05-.324.05-.666Z" stroke="#00A1D5" />',
	'link' => '<path d="m12.708 18.364-1.415 1.414a5 5 0 1 1-7.07-7.07l1.413-1.415m12.728 1.414 1.414-1.414a5 5 0 0 0-7.071-7.071l-1.414 1.414M8.5 15.5l7-7" stroke="#F2701D" />',
);
$rings = array(
	'navy'   => array( 'stroke' => '#8BD7FD', 'sizes' => array( 180, 340, 500, 660 ), 'bg' => 'bg-primary-950' ),
	'orange' => array( 'stroke' => '#451803', 'sizes' => array( 99, 187, 275, 363 ), 'bg' => 'bg-secondary-500' ),
);
$arrow = '<svg class="h-4 w-4 -rotate-45 transition-transform duration-300 group-hover:rotate-0" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2.667 8h10.666m-4 4 4-4-4-4" stroke="#00A1D5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
?>

<section<?php echo $heading ? ' id="' . esc_attr( sanitize_title( $heading ) ) . '"' : ''; ?> class="<?php echo esc_attr( $band['class'] ); ?> scroll-mt-24 bg-white font-sans [font-optical-sizing:none]"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 md:gap-12 md:px-10 xl:px-20">

		<?php if ( $heading || $intro ) : ?>
			<div class="flex flex-col gap-4 md:flex-row md:gap-10 xl:min-h-[116px] xl:gap-0"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php if ( $heading ) : ?>
					<h2 class="flex-1 text-[32px] font-bold !leading-[1.1] text-primary-950 md:text-[40px]"><?php echo esc_html( $heading ); ?></h2>
				<?php endif; ?>
				<?php if ( $intro ) : ?>
					<p class="flex-1 text-lg font-light leading-[1.4] text-[#3B3B3B] md:text-xl"><?php echo esc_html( $intro ); ?></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $items ) : ?>
			<div class="grid gap-6 md:grid-cols-2 min-[1024px]:grid-cols-4"<?php echo threeddx_reveal_group( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php foreach ( $items as $item ) : ?>
					<?php if ( 'intro' === ( $item['type'] ?? '' ) ) : ?>
						<?php $tone = $rings[ $item['tone'] ?? 'navy' ] ?? $rings['navy']; ?>
						<div class="relative flex flex-col justify-end gap-4 overflow-hidden rounded-[32px] p-8 md:col-span-2 md:p-10 <?php echo esc_attr( $tone['bg'] ); ?> <?php echo ! empty( $item['tall'] ) ? 'min-h-[360px] min-[1024px]:row-span-2' : 'min-h-[260px] xl:min-h-[288px]'; ?>">
							<span class="pointer-events-none absolute right-5 top-5 h-px w-px" aria-hidden="true">
								<?php foreach ( $tone['sizes'] as $r => $size ) : ?>
									<span class="ib-ring absolute rounded-full border-[1.5px] opacity-25" style="width:<?php echo esc_attr( $size ); ?>px;height:<?php echo esc_attr( $size ); ?>px;left:<?php echo esc_attr( -$size / 2 ); ?>px;top:<?php echo esc_attr( -$size / 2 ); ?>px;border-color:<?php echo esc_attr( $tone['stroke'] ); ?>;animation-delay:<?php echo esc_attr( $r * 0.6 ); ?>s"></span>
								<?php endforeach; ?>
							</span>
							<span class="relative flex h-[46px] w-[46px] items-center justify-center rounded-xl bg-white"><svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?php echo $icons[ $item['icon'] ?? 'cube' ] ?? $icons['cube']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg></span>
							<h3 class="relative text-[28px] font-bold !leading-[1.1] text-white md:text-[32px]"><?php echo esc_html( $item['name'] ?? '' ); ?></h3>
							<?php if ( ! empty( $item['text'] ) ) : ?>
								<p class="relative text-lg font-light leading-[1.4] text-white md:text-xl"><?php echo esc_html( $item['text'] ); ?></p>
							<?php endif; ?>
						</div>
					<?php else : ?>
						<?php
						$link = $item['link']['url'] ?? '';
						$tag  = $link ? 'a href="' . esc_url( $link ) . '"' . ( ! empty( $item['link']['target'] ) ? ' target="' . esc_attr( $item['link']['target'] ) . '" rel="noopener noreferrer"' : '' ) : 'div';
						$fit  = $item['fit'] ?? 'cover';
						?>
						<<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> class="group flex min-h-[208px] flex-col gap-4 rounded-3xl border border-[#BCE7FE] bg-white p-6 [filter:drop-shadow(0_12px_16px_rgba(3,43,61,0.06))]">
							<span class="flex min-h-0 flex-1 items-center justify-center overflow-hidden">
								<?php if ( ! empty( $item['logo']['url'] ) ) : ?>
									<img src="<?php echo esc_url( $item['logo']['url'] ); ?>" alt="<?php echo esc_attr( $item['name'] ?? '' ); ?>" class="mix-blend-multiply transition-transform duration-300 group-hover:scale-105 <?php echo 'wide' === $fit ? 'aspect-[170/64] w-full object-cover' : ( 'contain' === $fit ? 'h-[72px] w-[190px] object-contain' : 'h-[72px] w-[190px] object-cover' ); ?>" loading="lazy">
								<?php endif; ?>
							</span>
							<span class="flex items-center gap-3">
								<span class="flex min-w-0 flex-1 flex-col gap-1 leading-[1.4]">
									<span class="text-base font-bold leading-[1.4] tracking-[-0.16px] text-primary-950"><?php echo esc_html( $item['name'] ?? '' ); ?></span>
									<?php if ( ! empty( $item['text'] ) ) : ?>
										<span class="text-sm font-light leading-[1.4] text-[#525252]"><?php echo esc_html( $item['text'] ); ?></span>
									<?php endif; ?>
								</span>
								<?php if ( $link ) : ?>
									<span class="flex h-9 w-9 flex-none items-center justify-center rounded-full bg-[#F0F9FF] transition-colors duration-300 group-hover:bg-[#BCE7FE]"><?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								<?php endif; ?>
							</span>
						</<?php echo $link ? 'a' : 'div'; ?>>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

	</div>
</section>
