<?php
/**
 * Cards: Product Showcase layout (cards_product-showcase).
 *
 * "Find the Right Intraoral Scanner for Your Practice" (Scanning Solutions,
 * Figma 9123:50141): a brand logo on a fading rule, a heading beside an intro,
 * a coloured sub-heading, one featured product card (photo beside its copy and
 * a button) and a row of product cards (photo, title, tagline, text, link).
 *
 * At 1440: 64px band, 80px sides. Logo row 52px tall, 28px to the rule; 16px
 * to the 618px heading (48/1.2, -3%) and intro (20/1.4 #4D4D4D), 44px apart;
 * 16px to the 32/1.1 cyan sub-heading; 32px between the header, the featured
 * card and the card row. Cards: white, 1px #E5E7EB, 20px corners, a 0 4px 16px
 * 3% shadow. Featured: 40px padding, a 560x400 photo (24px corners) 48px from
 * its copy (40/1.1 title, 20/1.4 cyan tagline, 20/1.4 light #3B3B3B text, the
 * orange 46px button). Product cards: three 405px columns 32px apart, 24px
 * padding (32 at the foot), a 260px photo, 24/1.2 title, 16/1.4 cyan tagline,
 * 16/1.4 light #525252 text and a cyan link with an arrow at the foot.
 *
 * @package threeddx
 */

$logo       = get_sub_field( 'logo' );
$heading    = get_sub_field( 'heading' );
$intro      = get_sub_field( 'intro' );
$subheading = get_sub_field( 'subheading' );
$featured   = get_sub_field( 'featured' );
$products   = get_sub_field( 'products' );
$band       = threeddx_band();

$paras = fn( $text ) => array_values( array_filter( array_map( 'trim', preg_split( '/\R\s*\R/', trim( (string) $text ) ) ) ) );
$arrow = '<svg class="h-6 w-6 flex-none" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 12H20M14 18L20 12L14 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
$card  = 'rounded-[20px] border border-[#E5E7EB] bg-white shadow-[0_4px_16px_rgba(0,0,0,0.03)]';
$link_attrs = function ( $link ) {
	return 'href="' . esc_url( $link['url'] ) . '" target="' . esc_attr( ! empty( $link['target'] ) ? $link['target'] : '_self' ) . '"' . ( '_blank' === ( $link['target'] ?? '' ) ? ' rel="noopener noreferrer"' : '' );
};
$products = is_array( $products ) ? $products : array();
?>

<section class="<?php echo esc_attr( $band['class'] ); ?> bg-white font-sans [font-optical-sizing:none]"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 sm:px-6 md:px-10 xl:px-20">

		<div class="flex flex-col gap-4"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php if ( ! empty( $logo['url'] ) ) : ?>
				<div class="flex items-center gap-7">
					<img src="<?php echo esc_url( $logo['url'] ); ?>" alt="<?php echo esc_attr( threeddx_image_alt( $logo, '' ) ); ?>" class="h-[52px] w-auto flex-none" loading="lazy">
					<span class="h-px flex-1 bg-[linear-gradient(90deg,rgba(1,115,255,0.55)_0%,#D0D5DD_35%,rgba(208,213,221,0)_100%)]" aria-hidden="true"></span>
				</div>
			<?php endif; ?>
			<?php if ( $heading || $intro ) : ?>
				<div class="grid gap-4 lg:grid-cols-2 lg:gap-11">
					<?php if ( $heading ) : ?>
						<h2 class="text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[40px] xl:text-[48px]"><?php echo wp_kses_post( $heading ); ?></h2>
					<?php endif; ?>
					<?php if ( $intro ) : ?>
						<?php // 1px over the column: Chrome sets Figma's 618px lines a fraction wider, so they would wrap one word early. ?>
						<div class="flex flex-col gap-7 text-lg font-medium leading-[1.4] text-[#4D4D4D] md:text-xl xl:-mr-px">
							<?php foreach ( $paras( $intro ) as $p ) : ?>
								<p><?php echo esc_html( $p ); ?></p>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
			<?php if ( $subheading ) : ?>
				<p class="text-2xl font-bold leading-[1.1] text-primary-500 md:text-[32px]"><?php echo esc_html( $subheading ); ?></p>
			<?php endif; ?>
		</div>

		<?php if ( ! empty( $featured['title'] ) ) : ?>
			<article class="<?php echo esc_attr( $card ); ?> flex flex-col gap-8 p-6 md:flex-row md:items-center md:gap-12 md:p-10"<?php echo threeddx_motion( array( 'y' => 24, 'delay' => 100, 'duration' => 650 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php if ( ! empty( $featured['image']['url'] ) ) : ?>
					<div class="aspect-[560/400] overflow-hidden rounded-3xl bg-neutral-100 md:w-1/2 md:flex-none xl:w-[560px]">
						<img src="<?php echo esc_url( $featured['image']['url'] ); ?>" alt="<?php echo esc_attr( threeddx_image_alt( $featured['image'], $featured['title'] ) ); ?>" class="h-full w-full object-cover" loading="lazy">
					</div>
				<?php endif; ?>
				<div class="flex flex-1 flex-col items-start gap-6">
					<div class="flex flex-col gap-2">
						<h3 class="text-[28px] font-bold leading-[1.1] text-primary-950 md:text-[40px]"><?php echo esc_html( $featured['title'] ); ?></h3>
						<?php if ( ! empty( $featured['tagline'] ) ) : ?>
							<p class="text-lg font-bold leading-[1.4] text-primary-500 md:text-xl"><?php echo esc_html( $featured['tagline'] ); ?></p>
						<?php endif; ?>
					</div>
					<?php if ( ! empty( $featured['text'] ) ) : ?>
						<p class="text-lg font-light leading-[1.4] text-[#3B3B3B] md:text-xl"><?php echo esc_html( $featured['text'] ); ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $featured['button']['url'] ) ) : ?>
						<a <?php echo $link_attrs( $featured['button'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> class="inline-flex h-[46px] items-center rounded-full bg-secondary-500 px-5 text-base font-medium leading-[1.4] tracking-[-0.16px] text-white transition-colors duration-300 hover:bg-secondary-600 hover:shadow-lg"><?php echo esc_html( $featured['button']['title'] ); ?></a>
					<?php endif; ?>
				</div>
			</article>
		<?php endif; ?>

		<?php if ( $products ) : ?>
			<div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3 lg:gap-8"<?php echo threeddx_reveal_group( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php foreach ( $products as $product ) : ?>
					<article class="<?php echo esc_attr( $card ); ?> group flex flex-col gap-6 px-6 pb-8 pt-6">
						<?php if ( ! empty( $product['image']['url'] ) ) : ?>
							<div class="aspect-[355/260] overflow-hidden rounded-3xl bg-neutral-100">
								<img src="<?php echo esc_url( $product['image']['url'] ); ?>" alt="<?php echo esc_attr( threeddx_image_alt( $product['image'], $product['title'] ?? '' ) ); ?>" class="h-full w-full object-cover transition-transform duration-500 ease-out group-hover:scale-105" loading="lazy">
							</div>
						<?php endif; ?>
						<div class="flex flex-col gap-2">
							<?php if ( ! empty( $product['title'] ) ) : ?>
								<h3 class="text-2xl font-bold leading-[1.2] text-primary-950"><?php echo esc_html( $product['title'] ); ?></h3>
							<?php endif; ?>
							<?php if ( ! empty( $product['tagline'] ) ) : ?>
								<p class="text-base font-bold leading-[1.4] tracking-[-0.16px] text-primary-500"><?php echo esc_html( $product['tagline'] ); ?></p>
							<?php endif; ?>
						</div>
						<?php if ( ! empty( $product['text'] ) ) : ?>
							<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-[#525252]"><?php echo esc_html( $product['text'] ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $product['link']['url'] ) ) : ?>
							<?php // Figma: a 1px spacer that grows, so the links line up at the foot of equal-height cards. ?>
							<span class="min-h-px flex-1" aria-hidden="true"></span>
							<a <?php echo $link_attrs( $product['link'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> class="inline-flex items-center gap-2 self-start text-base font-bold leading-[1.4] tracking-[-0.16px] text-primary-500 transition-colors hover:text-primary-600">
								<?php echo esc_html( $product['link']['title'] ); ?>
								<?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

	</div>
</section>
