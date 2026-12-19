<?php
/**
 * Cards: Brand Catalog layout (cards_brand-catalog).
 *
 * A manufacturer's product range (3D Printing Solutions, Figma 9746:14454):
 * a brand badge, a heading beside an intro, then product groups (3D printers,
 * post-processing, resins), each with a title, text, a row of product cards
 * and a "Shop" button. Product rows scroll sideways when they hold more cards
 * than fit; the arrow scrolls them (src/js/components/brand-catalog.js).
 *
 * "Dark" (SprintRay, 9746:14465): a near-black band with a red glow low on
 * the left; red-outlined #1A1B1D cards (24px corners, 16px padding, 24 at the
 * foot, a 377x316 photo, 20/1.4 bold white name) three to a row, 24px apart;
 * groups 40/1 semibold white titles with 16/1.4 medium white-70% text and
 * the white outline "Shop" pill at the right under the row; the first group can
 * carry a red gradient pill beside its copy. A 1px white-10% rule under the
 * header, 44px above the first group, 32px under each group.
 *
 * "Light" (Shining 3D, 9746:14546): a #F7F9FC to #D6ECFE band with a blue glow
 * low on the right; each group is a white panel (32px padding, 24px corners,
 * 1px #0173FF at 18%, a 0 16px 40px blue 8% shadow) with its copy on the left
 * (32/1.1 bold #121620 title, 16/1.4 medium #737373 text, a blue outline pill)
 * and two 341px cards on the right (1px #0173FF at 30%, a 307x316 photo); a
 * solid blue button closes the band.
 *
 * @package threeddx
 */

$dark       = 'light' !== get_sub_field( 'design' );
$badge      = get_sub_field( 'badge' );
$heading    = get_sub_field( 'heading' );
$intro      = get_sub_field( 'intro' );
$groups     = get_sub_field( 'groups' );
$end_button = get_sub_field( 'button' );
$band       = threeddx_band();

$groups = is_array( $groups ) ? array_values( $groups ) : array();
$paras  = array_values( array_filter( array_map( 'trim', preg_split( '/\R\s*\R/', trim( (string) $intro ) ) ) ) );
// Links to another site (e.g. shop.3ddx.com) always open in a new tab, whatever the ACF "open in new tab" box says.
$link_target = function ( $l ) {
	$url  = (string) ( $l['url'] ?? '' );
	$host = wp_parse_url( $url, PHP_URL_HOST );
	if ( '_blank' === ( $l['target'] ?? '' ) || ( $host && strtolower( $host ) !== strtolower( (string) wp_parse_url( home_url(), PHP_URL_HOST ) ) ) ) {
		return ' target="_blank" rel="noopener noreferrer"';
	}
	return ' target="' . esc_attr( ! empty( $l['target'] ) ? $l['target'] : '_self' ) . '"';
};
$link   = function ( $l, $class ) use ( $link_target ) {
	if ( empty( $l['url'] ) ) {
		return '';
	}
	return '<a href="' . esc_url( $l['url'] ) . '"' . $link_target( $l ) . ' class="' . esc_attr( $class ) . '">' . esc_html( $l['title'] ) . '</a>';
};

// The 2026 designs (logo, video, light cards) live in brand-catalog-v2.php.
$design = get_sub_field( 'design' );
if ( in_array( $design, array( 'sprint', 'shine' ), true ) ) {
	include __DIR__ . '/brand-catalog-v2.php';
	return;
}
$pill    = 'inline-flex h-[46px] flex-none items-center justify-center rounded-full text-base font-medium leading-[1.4] tracking-[-0.16px] transition-colors duration-300';
$outline = $pill . ' border px-4 shadow-[0_8px_32px_rgba(4,135,179,0.2)] ' . ( $dark ? 'border-white text-white hover:bg-white/10' : 'border-[#0173FF] text-[#0173FF] hover:bg-[#0173FF] hover:text-white' );
$chevron = '<svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m7.5 15 5-5-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';

$bg = $dark
	? 'bg-[radial-gradient(41.7%_100%_at_20.8%_116%,rgba(204,0,51,0.28),rgba(204,0,51,0)),linear-gradient(143deg,#1E1F21,#0B0B0C)] text-white'
	: 'bg-[radial-gradient(41.7%_111%_at_66.7%_122%,rgba(1,115,255,0.14),rgba(1,115,255,0)),linear-gradient(180deg,#F7F9FC,#D6ECFE)] text-[#121620]';
?>

<section class="<?php echo esc_attr( $band['class'] ); ?> <?php echo esc_attr( $bg ); ?> font-sans [font-optical-sizing:none]"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.1 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mx-auto flex max-w-7xl flex-col <?php echo $dark ? '' : 'gap-6'; ?> px-4 sm:px-6 md:px-10 xl:px-20">

		<div class="flex flex-col gap-3"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php if ( $badge ) : ?>
				<?php if ( $dark ) : ?>
					<span class="inline-flex self-start rounded-[40px] border border-[#CC0033]/60 px-3 py-[7px] text-base font-medium leading-[1.4] tracking-[-0.16px] text-[#FF3360]"><?php echo esc_html( $badge ); ?></span>
				<?php else : ?>
					<?php // A gold gradient hairline: the gradient fills the pill and a cream inner pill covers all but 1px. ?>
					<span class="inline-flex self-start rounded-[40px] bg-[linear-gradient(90deg,#C6A367,#E9D3AD_50%,#C6A367)] p-px"><span class="rounded-[40px] bg-[#F7F9FC] px-[11px] py-[7px] text-base font-medium leading-[1.4] tracking-[-0.16px] text-[#A8834A]"><?php echo esc_html( $badge ); ?></span></span>
				<?php endif; ?>
			<?php endif; ?>
			<div class="flex flex-col <?php echo $dark ? 'gap-[60px]' : ''; ?>">
				<div class="grid gap-4 lg:gap-20 <?php echo $dark ? 'lg:grid-cols-2' : 'lg:grid-cols-[565fr_635fr]'; ?>">
					<?php if ( $heading ) : ?>
						<h2 class="text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] md:text-[40px] xl:text-[48px] <?php echo $dark ? 'text-white' : 'text-[#121620]'; ?>"><?php echo wp_kses_post( $heading ); ?></h2>
					<?php endif; ?>
					<?php if ( $paras ) : ?>
						<div class="flex flex-col gap-7 text-lg font-light leading-[1.4] md:text-xl xl:-mr-px <?php echo $dark ? 'text-white/70' : 'text-[#3B3B3B]'; ?>">
							<?php foreach ( $paras as $p ) : ?>
								<p><?php echo esc_html( $p ); ?></p>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
				<?php if ( $dark ) : ?>
					<span class="mb-3 h-px bg-white/10" aria-hidden="true"></span>
				<?php endif; ?>
			</div>
		</div>

		<?php foreach ( $groups as $gi => $group ) : ?>
			<?php
			$products = ! empty( $group['products'] ) && is_array( $group['products'] ) ? $group['products'] : array();
			$arrow    = $group['arrow'] ?? 'none';
			$radius   = ! empty( $group['round_images'] ) ? 'rounded-3xl' : ( $dark ? 'rounded-2xl' : 'rounded-3xl' );
			$cards    = '';
			foreach ( $products as $pi => $product ) {
				$img   = ! empty( $product['image']['url'] ) ? '<div class="relative overflow-hidden ' . ( $dark ? 'aspect-[377/316]' : 'aspect-[307/316]' ) . ' ' . $radius . ' ' . ( $dark ? 'bg-[#26272A]' : 'bg-neutral-100' ) . '"><img src="' . esc_url( $product['image']['url'] ) . '" alt="' . esc_attr( threeddx_image_alt( $product['image'], $product['name'] ?? '' ) ) . '" class="h-full w-full object-cover transition-transform duration-500 ease-out group-hover:scale-105" loading="lazy"></div>' : '';
				$name  = ! empty( $product['name'] ) ? '<p class="text-xl font-bold leading-[1.4] ' . ( $dark ? 'text-white' : 'text-[#121620]' ) . '">' . esc_html( $product['name'] ) . '</p>' : '';
				$tag   = ! empty( $product['link']['url'] ) ? 'a href="' . esc_url( $product['link']['url'] ) . '"' . $link_target( $product['link'] ) : 'article';
				$close = ! empty( $product['link']['url'] ) ? 'a' : 'article';
				$cards .= '<' . $tag . ' class="group flex flex-none snap-start flex-col ' . ( $dark ? 'gap-4 border-[#CC0033]/45 bg-[#1A1B1D] shadow-[0_12px_32px_rgba(204,0,51,0.12)] w-[300px] md:w-[calc((100%-48px)/3)]' : 'gap-4 border-[#0173FF]/30 bg-white shadow-[0_10px_28px_rgba(1,115,255,0.1)] w-[280px] md:w-[calc((100%-20px)/2)]' ) . ' rounded-3xl border px-4 pb-6 pt-4">' . $img . $name . '</' . $close . '>';
			}
			$arrow_btn = 'none' === $arrow ? '' : '<button type="button" class="absolute top-[152px] z-10 flex h-11 w-11 items-center justify-center rounded-full shadow-[3px_2px_15px_rgba(0,0,0,0.06)] ' . ( 'prev' === $arrow ? 'left-[39px] [&_svg]:rotate-180' : ( $dark ? 'right-[57px]' : 'right-[41px]' ) ) . ' ' . ( $dark ? 'bg-white text-[#CC0033]' : 'bg-[#0173FF] text-white' ) . '" data-catalog-arrow="' . esc_attr( $arrow ) . '" aria-label="' . esc_attr( 'prev' === $arrow ? __( 'Previous products', 'threeddx' ) : __( 'More products', 'threeddx' ) ) . '">' . $chevron . '</button>';
			$track     = '<div class="relative" data-catalog>' . $arrow_btn . '<div class="no-scrollbar flex snap-x overflow-x-auto ' . ( $dark ? 'gap-6' : 'gap-5' ) . '" data-catalog-track>' . $cards . '</div></div>';
			?>

			<?php if ( $dark ) : ?>
				<div class="flex flex-col <?php echo ! empty( $group['round_images'] ) ? 'gap-9' : 'gap-6'; ?> pb-8 <?php echo 0 === $gi ? 'pt-11' : ''; ?>"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<div class="flex flex-col gap-5 md:flex-row md:items-center md:justify-between">
						<div class="flex flex-col gap-5">
							<?php // Figma sets these 40px titles in a 29px text box, which is what spaces them. ?>
							<h3 class="text-[32px] font-semibold leading-none text-white md:-my-[5.5px] md:text-[40px] md:leading-[40px]"><?php echo esc_html( $group['title'] ?? '' ); ?></h3>
							<?php if ( ! empty( $group['text'] ) ) : ?>
								<p class="max-w-[768px] text-base font-medium leading-[1.4] tracking-[-0.16px] text-white/70"><?php echo nl2br( esc_html( trim( $group['text'] ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
							<?php endif; ?>
						</div>
						<?php echo $link( $group['header_button'] ?? null, $pill . ' bg-[linear-gradient(90deg,#CC0033,#78011E)] px-5 text-white hover:shadow-lg hover:brightness-110' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
					<?php echo $track; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php if ( ! empty( $group['button']['url'] ) ) : ?>
						<div class="flex justify-end"><?php echo $link( $group['button'], $outline ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					<?php endif; ?>
				</div>
			<?php else : ?>
				<div class="flex flex-col gap-6 rounded-3xl border border-[#0173FF]/[0.18] bg-white p-6 shadow-[0_16px_40px_rgba(1,115,255,0.08)] min-[1024px]:flex-row lg:p-8"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<div class="flex flex-col items-start gap-5 min-[1024px]:w-[488px] min-[1024px]:flex-none">
						<h3 class="text-2xl font-bold leading-[1.1] text-[#121620] md:text-[32px]"><?php echo esc_html( $group['title'] ?? '' ); ?></h3>
						<?php if ( ! empty( $group['text'] ) ) : ?>
							<div class="flex max-w-[441px] flex-col gap-[22px] text-base font-medium leading-[1.4] tracking-[-0.16px] text-[#737373]">
								<?php foreach ( array_filter( array_map( 'trim', preg_split( '/\R\s*\R/', trim( $group['text'] ) ) ) ) as $p ) : ?>
									<p><?php echo esc_html( $p ); ?></p>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
						<?php echo $link( $group['button'] ?? null, $outline ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
					<div class="min-w-0 flex-1"><?php echo $track; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				</div>
			<?php endif; ?>
		<?php endforeach; ?>

		<?php if ( ! empty( $end_button['url'] ) ) : ?>
			<div class="flex justify-center"><?php echo $link( $end_button, $pill . ' ' . ( $dark ? 'bg-secondary-500 hover:bg-secondary-600' : 'bg-[#0173FF] hover:bg-[#015FD6]' ) . ' px-5 text-white hover:shadow-lg' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
		<?php endif; ?>

	</div>
</section>
