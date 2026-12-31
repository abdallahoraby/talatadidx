<?php
/**
 * Cards: Brand Catalog, 2026 designs (included by brand-catalog.php for the
 * "sprint" and "shine" designs; 3D Printing Solutions, Figma 9123:50674).
 *
 * Shared: a brand row (the logo over a 1px gradient rule fading from the brand
 * colour through #D0D5DD to clear, 32px apart), a header (a 48/1.2 bold navy
 * title beside a light 20/1.4 #3B3B3B intro, 80px apart), a full-width
 * 1440x720 autoplay video (muted, looping) with glass controls 40px from its
 * foot (a 48px pause button, a 4px progress bar, a 48px mute button; see
 * src/js/components/brand-video.js), and product cards (white, 1px #E5E7EB,
 * 24px corners, a soft 0 4px 8px black 3% shadow, 16px padding, 24 at the foot,
 * a 316px photo, a 20/1.4 bold navy name) with a white round arrow when a row
 * holds more than fits.
 *
 *  - "sprint" (Band 1, 9123:50685): a #F0F9FF band, 64px over and under, 40px
 *    apart: brand row and header (a 1px #F2F2F2 rule 60px under it), the video,
 *    then the groups: a 40px semibold navy title 20px over a 768px 16/1.4
 *    medium #525252 text, three cards 24px apart and a cyan outline pill at the
 *    right; the first group's header can carry an orange pill.
 *  - "shine" (Band 2, 9123:50766): a #F0F9FF band ("Band 2 - Tint"), 64px under, 40px apart: the
 *    video first, then brand row and header, then the groups (a 488px copy
 *    column: 32/1.1 bold navy title, 441px 16/1.4 medium #737373 text and a
 *    cyan outline pill, 24px from two cards 20px apart), then an orange
 *    "Shop All" button.
 *
 * @package threeddx
 */

$sprint  = 'sprint' === $design;
$logo    = get_sub_field( 'logo' );
$video   = get_sub_field( 'video_url' );
$poster  = get_sub_field( 'video_poster' );
$accent  = $sprint ? 'rgba(204,0,51,0.55)' : 'rgba(1,115,255,0.55)';
$icons   = get_template_directory_uri() . '/assets/batch5/icons/';
$outline = 'inline-flex h-[46px] flex-none items-center justify-center rounded-full border border-primary-500 px-4 text-base font-medium leading-[1.4] tracking-[-0.16px] text-primary-500 shadow-[0_8px_32px_rgba(4,135,179,0.2)] transition-colors hover:bg-primary-500 hover:text-white';
$orange  = 'inline-flex h-[46px] flex-none items-center justify-center rounded-full bg-secondary-500 px-5 text-base font-medium leading-[1.4] tracking-[-0.16px] text-white transition-colors hover:bg-secondary-600';
$arrow   = '<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 12H20M20 12L14 6M20 12L14 18" stroke="#00A1D5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';

$brand_head = function () use ( $logo, $accent, $heading, $paras, $sprint ) {
	?>
	<div class="flex flex-col gap-8"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<?php if ( ! empty( $logo['url'] ) ) : ?>
			<div class="flex flex-col gap-8">
				<img src="<?php echo esc_url( $logo['url'] ); ?>" alt="<?php echo esc_attr( $logo['alt'] ?: $logo['title'] ); ?>" class="<?php echo $sprint ? 'h-11 w-[224px]' : 'h-[52px] w-[198px]'; ?> object-contain object-left" loading="lazy">
				<span class="h-px w-full" style="background:linear-gradient(90deg,<?php echo esc_attr( $accent ); ?>,#D0D5DD 35%,rgba(208,213,221,0))" aria-hidden="true"></span>
			</div>
		<?php endif; ?>
		<div class="flex flex-col <?php echo $sprint ? 'gap-[60px]' : ''; ?>">
			<div class="grid gap-4 min-[1024px]:gap-20 <?php echo $sprint ? 'min-[1024px]:grid-cols-2' : 'min-[1024px]:grid-cols-[565px_1fr]'; ?>">
				<?php if ( $heading ) : ?>
					<h2 class="text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[40px] xl:text-[48px]"><?php echo wp_kses_post( $heading ); ?></h2>
				<?php endif; ?>
				<?php if ( $paras ) : ?>
					<div class="flex flex-col gap-7 text-[18px] font-light !leading-[1.4] text-[#3B3B3B] md:text-xl">
						<?php foreach ( $paras as $p ) : ?>
							<p><?php echo esc_html( $p ); ?></p>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
			<?php if ( $sprint ) : ?>
				<span class="mb-3 h-px w-full bg-[#F2F2F2]" aria-hidden="true"></span>
			<?php endif; ?>
		</div>
	</div>
	<?php
};

$use_cover_image = is_page( '3d-printing-solutions' );
$media_block = function () use ( $video, $poster, $icons, $heading, $sprint, $use_cover_image ) {
	if ( $use_cover_image ) {
		if ( ! empty( $poster['ID'] ) ) {
			$brand = $sprint ? 'SprintRay' : 'Shining 3D';
			echo wp_get_attachment_image(
				$poster['ID'],
				'full',
				false,
				array(
					'class' => 'block h-auto w-full no-hover-zoom',
					'alt'   => threeddx_image_alt( $poster, $brand ),
				)
			);
		}
		return;
	}

	if ( ! $video ) {
		return;
	}
	?>
	<div class="relative h-[320px] w-full overflow-hidden bg-black md:h-[480px] xl:h-[720px]" data-brand-video>
		<video class="h-full w-full object-cover" autoplay muted loop playsinline<?php echo ! empty( $poster['url'] ) ? ' poster="' . esc_url( $poster['url'] ) . '"' : ''; ?> <?php echo threeddx_video_label( wp_strip_all_tags( (string) $heading ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<source src="<?php echo esc_url( $video ); ?>" type="video/mp4">
		</video>
		<div class="absolute inset-x-4 bottom-4 flex h-12 items-center gap-4 md:inset-x-12 md:bottom-10">
			<button type="button" class="flex h-12 w-12 flex-none items-center justify-center rounded-full border border-white/40 bg-white/20 backdrop-blur-[8px] transition-colors hover:bg-white/30" data-bv-play aria-label="<?php esc_attr_e( 'Pause video', 'threeddx' ); ?>">
				<img src="<?php echo esc_url( $icons . 'bv-pause.svg' ); ?>" alt="" class="h-[22px] w-[22px]" data-bv-icon-pause>
				<img src="<?php echo esc_url( $icons . 'bv-play.svg' ); ?>" alt="" class="hidden h-[22px] w-[22px]" data-bv-icon-play>
			</button>
			<span class="relative h-1 min-w-0 flex-1 overflow-hidden rounded-full bg-white/30" aria-hidden="true"><span class="absolute inset-y-0 left-0 w-0 rounded-full bg-white" data-bv-progress></span></span>
			<button type="button" class="flex h-12 w-12 flex-none items-center justify-center rounded-full border border-white/40 bg-white/20 backdrop-blur-[8px] transition-colors hover:bg-white/30" data-bv-mute aria-label="<?php esc_attr_e( 'Turn sound on', 'threeddx' ); ?>">
				<img src="<?php echo esc_url( $icons . 'bv-muted.svg' ); ?>" alt="" class="h-[22px] w-[22px]" data-bv-icon-muted>
				<img src="<?php echo esc_url( $icons . 'bv-sound.svg' ); ?>" alt="" class="hidden h-[22px] w-[22px]" data-bv-icon-sound>
			</button>
		</div>
	</div>
	<?php
};

// $two: two cards to a row (Shining) rather than three; $mode: the arrows
// (none, prev, next or both), which sit on the first and last photos (Figma
// puts SprintRay's 39px in from the photo edge and 158px down the card,
// Shining's 24px in and 13px under the photo's middle); $name_gap: 16 or 20.
$track = function ( $products, $two, $radius, $mode, $name_gap = 16 ) use ( $arrow, $sprint, $use_cover_image, $link_target ) {
	// 3D Printing: every product photo, SprintRay's included, sits on white.
	$image_background = $use_cover_image ? 'bg-white' : 'bg-neutral-100';
	$cards = '';
	// Figma (2026-12): a row of more than 3 shows 355px cards (321px photos in 16px padding + 1px border); photos are 16px round unless the group is set to round images (24px, the SprintRay resins row) running past the edge, with a prev/next pair over its top right.
	$many = count( $products ) > 3;
	foreach ( $products as $product ) {
		$img   = ! empty( $product['image']['url'] ) ? '<div class="relative h-[260px] overflow-hidden md:h-[316px] ' . $radius . ' ' . $image_background . '"><img src="' . esc_url( $product['image']['url'] ) . '" alt="' . esc_attr( threeddx_image_alt( $product['image'], $product['name'] ?? '' ) ) . '" class="h-full w-full object-contain" loading="lazy"></div>' : '';
		$name  = ! empty( $product['name'] ) ? '<p class="text-xl font-bold leading-[1.4] text-primary-950">' . esc_html( $product['name'] ) . '</p>' : '';
		$tag   = ! empty( $product['link']['url'] ) ? 'a href="' . esc_url( $product['link']['url'] ) . '"' . $link_target( $product['link'] ) : 'article';
		$close = ! empty( $product['link']['url'] ) ? 'a' : 'article';
		$cards .= '<' . $tag . ' class="group flex w-[280px] flex-none snap-start flex-col ' . ( 20 === $name_gap ? 'gap-5' : 'gap-4' ) . ' ' . ( $many ? 'md:w-[355px]' : ( $two ? 'md:w-[calc((100%-20px)/2)]' : 'md:w-[calc((100%-48px)/3)]' ) ) . ' rounded-3xl border border-[#E5E7EB] bg-white px-4 pb-6 pt-4 [filter:drop-shadow(0_4px_8px_rgba(0,0,0,0.03))]">' . $img . $name . '</' . $close . '>';
	}
	$btn  = 'absolute z-10 flex h-11 w-11 items-center justify-center rounded-full bg-white shadow-[3px_2px_15px_rgba(0,0,0,0.06)] ' . 'top-[124px] ' . ( $two ? 'md:top-[166px]' : 'md:top-[158px]' );
	$btns = '';
	if ( $many ) {
		$pair = 'flex h-11 w-11 items-center justify-center rounded-full disabled:opacity-40 disabled:cursor-not-allowed bg-white shadow-[3px_2px_15px_rgba(0,0,0,0.06)] transition-colors hover:bg-[#F0F9FF]';
		$btns = '<div data-catalog-controls class="mb-4 flex justify-end gap-3 md:absolute md:-top-16 md:right-0 md:z-10 md:mb-0"><button type="button" class="' . $pair . ' [&_svg]:rotate-180" data-catalog-arrow="prev" aria-label="' . esc_attr__( 'Previous products', 'threeddx' ) . '">' . $arrow . '</button><button type="button" class="' . $pair . '" data-catalog-arrow="next" aria-label="' . esc_attr__( 'More products', 'threeddx' ) . '">' . $arrow . '</button></div>';
		$mode = 'none';
	}
	if ( in_array( $mode, array( 'prev', 'both' ), true ) ) {
		$btns .= '<button type="button" class="' . $btn . ' ' . 'left-3 ' . ( $two ? 'md:left-[41px]' : 'md:left-[46px]' ) . ' [&_svg]:rotate-180" data-catalog-arrow="prev" aria-label="' . esc_attr__( 'Previous products', 'threeddx' ) . '">' . $arrow . '</button>';
	}
	if ( in_array( $mode, array( 'next', 'both' ), true ) ) {
		$btns .= '<button type="button" class="' . $btn . ' ' . 'right-3 ' . ( $two ? 'md:right-[41px]' : 'md:right-[57px]' ) . '" data-catalog-arrow="next" aria-label="' . esc_attr__( 'More products', 'threeddx' ) . '">' . $arrow . '</button>';
	}
	return '<div class="relative" data-catalog>' . $btns . '<div class="no-scrollbar flex snap-x overflow-x-auto ' . ( $two ? 'gap-5' : 'gap-6' ) . '" data-catalog-track>' . $cards . '</div></div>';
};
?>

<section class="<?php echo esc_attr( $band['class'] ); ?> bg-[#F0F9FF] font-sans [font-optical-sizing:none]"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.05 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="flex flex-col gap-10">
		<?php if ( ! $sprint ) : ?>
			<?php $media_block(); ?>
		<?php endif; ?>
		<div class="mx-auto w-full max-w-7xl px-4 md:px-10 xl:px-20"><?php $brand_head(); ?></div>
		<?php if ( $sprint ) : ?>
			<?php $media_block(); ?>
		<?php endif; ?>

		<div class="mx-auto flex w-full max-w-7xl flex-col <?php echo $sprint ? 'gap-10' : 'gap-6'; ?> px-4 md:px-10 xl:px-20">
			<?php foreach ( $groups as $gi => $group ) : ?>
				<?php
				$products = ! empty( $group['products'] ) && is_array( $group['products'] ) ? $group['products'] : array();
				$paras_g  = array_filter( array_map( 'trim', preg_split( '/\R\s*\R/', trim( (string) ( $group['text'] ?? '' ) ) ) ) );
				?>
				<?php if ( true ) : // Figma 2026-12: Shining 3D groups now share the SprintRay layout. ?>
					<div class="flex flex-col <?php echo ! empty( $group['round_images'] ) ? 'gap-9' : 'gap-6'; ?> pb-8 <?php echo ( 0 === $gi && $sprint ) ? 'pt-11' : ''; ?>"<?php echo threeddx_motion( array( 'y' => 40, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
						<div class="flex flex-col gap-5 md:flex-row md:items-center md:justify-between">
							<div class="flex flex-col gap-5">
								<h3 class="text-[32px] font-semibold leading-none text-primary-950 md:-my-[5.5px] md:text-[40px] md:leading-[40px]"><?php echo esc_html( $group['title'] ?? '' ); ?></h3>
								<?php if ( $paras_g ) : ?>
									<div class="flex max-w-[768px] flex-col gap-[22px] text-base font-medium leading-[1.4] tracking-[-0.16px] text-[#525252]">
										<?php foreach ( $paras_g as $p ) : ?>
											<p><?php echo esc_html( $p ); ?></p>
										<?php endforeach; ?>
									</div>
								<?php endif; ?>
							</div>
							<?php echo $link( $group['header_button'] ?? null, $orange ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>
						<?php echo $track( $products, false, ! empty( $group['round_images'] ) ? 'rounded-3xl' : 'rounded-2xl', $group['arrow'] ?? 'none' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php if ( ! empty( $group['button']['url'] ) ) : ?>
							<div class="flex justify-end"><?php echo $link( $group['button'], $outline ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
						<?php endif; ?>
					</div>
				<?php else : ?>
					<div class="flex flex-col gap-6 rounded-3xl bg-white py-2 min-[1024px]:flex-row min-[1024px]:p-8"<?php echo threeddx_motion( array( 'y' => 40, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
						<div class="flex flex-col items-start gap-5 min-[1024px]:w-[400px] min-[1024px]:flex-none xl:w-[488px]">
							<h3 class="text-[28px] font-bold !leading-[1.1] text-primary-950 md:text-[32px]"><?php echo esc_html( $group['title'] ?? '' ); ?></h3>
							<?php if ( $paras_g ) : ?>
								<div class="flex max-w-[441px] flex-col gap-[22px] text-base font-medium leading-[1.4] tracking-[-0.16px] text-[#737373]">
									<?php foreach ( $paras_g as $p ) : ?>
										<p><?php echo esc_html( $p ); ?></p>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
							<?php echo $link( $group['button'] ?? null, $outline ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>
						<div class="min-w-0 flex-1"><?php echo $track( $products, true, 'rounded-3xl', $group['arrow'] ?? 'none', 0 === $gi ? 20 : 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					</div>
				<?php endif; ?>
			<?php endforeach; ?>

			<?php if ( ! empty( $end_button['url'] ) ) : ?>
				<div class="flex justify-center"><?php echo $link( $end_button, $orange ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<?php endif; ?>
		</div>
	</div>
</section>
