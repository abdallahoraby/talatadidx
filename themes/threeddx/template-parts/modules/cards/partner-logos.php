<?php
/**
 * Cards: Partner Logos layout (cards_partner-logos).
 *
 * Company partner rows. Every partner is a 260px card: white, 1px #BCE7FE,
 * 20px corners, 20px padding, an 84px #F0F9FF logo tile (12px corners, the
 * logo fitted into 140x52, multiplied onto the tile), then 12px apart a 16/1.4
 * bold navy name. Partner URLs are used as link destinations.
 *
 * "Scroll" (Educational Partners, Figma 9123:52816): a 380px intro (40/1.1
 * heading, 24px over a 20/1.4 light #3B3B3B text) beside a row of 214px cards,
 * 16px apart, that scrolls sideways, 64px apart.
 *
 * "Marquee" (Industry Partners, Figma 9123:52883): #F0F9FF band, the heading
 * and a 20/1.4 light text in two equal columns, then 48px down two rows of
 * 192px cards (16px apart) gliding in opposite directions, faded at both edges
 * (160px). Partners alternate between the rows; each row repeats its set three
 * times so it loops without a seam.
 *
 * @package threeddx
 */

$design   = get_sub_field( 'design' ) ?: 'scroll';
$heading  = get_sub_field( 'heading' );
$intro    = get_sub_field( 'intro' );
$partners = array_values( array_filter( (array) get_sub_field( 'partners' ), fn( $p ) => ! empty( $p['name'] ) ) );
$band     = threeddx_band();
$marquee  = 'marquee' === $design;
$educational = is_page( 'company' ) && ! $marquee && 'Educational Partners' === $heading;
if ( $educational ) {
	$band['class'] = 'band';
	$band['style'] .= '--band-pb:48px;';
}

$card = function ( $p, $hidden = false ) use ( $marquee ) {
	$url  = $p['url'] ?? '';
	$href = $url ? ( preg_match( '#^https?://#', $url ) ? $url : 'https://' . $url ) : '';
	$tag  = $href ? 'a href="' . esc_url( $href ) . '" target="_blank" rel="noopener noreferrer"' : 'div';
	$out  = '<' . $tag . ' class="group flex w-[260px] flex-none flex-col gap-3 rounded-[20px] border border-[#BCE7FE] bg-white p-5 transition-shadow duration-300 hover:shadow-[0_12px_32px_rgba(3,43,61,0.08)] ' . ( $marquee ? 'h-[192px]' : 'min-h-[214px]' ) . '"' . ( $hidden ? ' aria-hidden="true" tabindex="-1"' : '' ) . '>';
	$out .= '<span class="flex h-[84px] w-full flex-none items-center justify-center overflow-hidden rounded-xl bg-[#F0F9FF]">';
	if ( ! empty( $p['logo']['url'] ) ) {
		$out .= '<img src="' . esc_url( $p['logo']['url'] ) . '" alt="" class="h-[52px] w-[140px] object-contain mix-blend-multiply transition-transform duration-300 group-hover:scale-105" loading="lazy">';
	}
	$out .= '</span><span class="text-base font-bold leading-[1.4] tracking-[-0.16px] text-primary-950">' . esc_html( $p['name'] ) . '</span>';
	return $out . '</' . ( $href ? 'a' : 'div' ) . '>';
};
?>

<?php if ( $marquee ) : ?>
	<?php
	$rows = array( array(), array() );
	foreach ( $partners as $i => $p ) {
		$rows[ $i % 2 ][] = $p;
	}
	?>
	<section<?php echo $heading ? ' id="' . esc_attr( sanitize_title( $heading ) ) . '"' : ''; ?> class="<?php echo esc_attr( $band['class'] ); ?> scroll-mt-24 overflow-hidden bg-[#F0F9FF] font-sans [font-optical-sizing:none]"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 md:flex-row md:gap-10 md:px-10 xl:min-h-[116px] xl:gap-11 xl:px-20"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php if ( $heading ) : ?>
				<h2 class="flex-1 text-[32px] font-bold !leading-[1.1] text-primary-950 md:text-[40px]"><?php echo esc_html( $heading ); ?></h2>
			<?php endif; ?>
			<?php if ( $intro ) : ?>
				<p class="flex-1 text-lg font-light leading-[1.4] text-[#3B3B3B] md:text-xl"><?php echo esc_html( $intro ); ?></p>
			<?php endif; ?>
		</div>
		<div class="relative mt-8 flex flex-col gap-4 md:mt-12">
			<?php foreach ( $rows as $r => $row ) : ?>
				<?php if ( $row ) : ?>
					<div class="pl-logo-row flex w-max gap-4 <?php echo 1 === $r ? 'pl-logo-row--reverse' : ''; ?>" style="--pl-count:<?php echo esc_attr( count( $row ) ); ?>">
						<?php for ( $copy = 0; $copy < 3; $copy++ ) : ?>
							<?php foreach ( $row as $p ) : ?>
								<?php echo $card( $p, 0 !== $copy ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<?php endforeach; ?>
						<?php endfor; ?>
					</div>
				<?php endif; ?>
			<?php endforeach; ?>
			<span class="pointer-events-none absolute inset-y-0 left-0 w-16 bg-gradient-to-r from-[#F0F9FF] to-[rgba(240,249,255,0)] md:w-40" aria-hidden="true"></span>
			<span class="pointer-events-none absolute inset-y-0 right-0 w-16 bg-gradient-to-l from-[#F0F9FF] to-[rgba(240,249,255,0)] md:w-40" aria-hidden="true"></span>
		</div>
	</section>

<?php else : ?>
	<section<?php echo $heading ? ' id="' . esc_attr( sanitize_title( $heading ) ) . '"' : ''; ?> class="<?php echo esc_attr( $band['class'] ); ?> scroll-mt-24 bg-white font-sans [font-optical-sizing:none]"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 md:px-10 min-[1024px]:flex-row min-[1024px]:items-start min-[1024px]:gap-16 xl:px-20">
			<div class="flex flex-col gap-6 min-[1024px]:w-[380px] min-[1024px]:flex-none"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php if ( $heading ) : ?>
					<h2 class="text-[32px] font-bold !leading-[1.1] text-primary-950 md:text-[40px] min-[1024px]:max-w-[372px]"><?php echo esc_html( $heading ); ?></h2>
				<?php endif; ?>
				<?php if ( $intro ) : ?>
					<p class="text-lg font-light leading-[1.4] text-[#3B3B3B] md:text-xl"><?php echo esc_html( $intro ); ?></p>
				<?php endif; ?>
				<?php if ( count( $partners ) > 1 ) : ?>
					<div class="flex gap-3" data-carousel-controls>
						<button type="button" class="flex h-10 w-10 items-center justify-center rounded-full border border-[#BCE7FE] text-primary-950" data-carousel-prev aria-label="<?php esc_attr_e( 'Previous partners', 'threeddx' ); ?>">←</button>
						<button type="button" class="flex h-10 w-10 items-center justify-center rounded-full border border-[#BCE7FE] text-primary-950" data-carousel-next aria-label="<?php esc_attr_e( 'Next partners', 'threeddx' ); ?>">→</button>
					</div>
				<?php endif; ?>
			</div>
			<div class="-mx-4 flex min-w-0 flex-1 gap-4 overflow-x-auto px-4 md:mx-0 md:px-0" data-carousel-track tabindex="0" role="region" aria-label="<?php echo esc_attr( $heading ); ?>">
				<?php foreach ( $partners as $p ) : ?>
					<?php echo $card( $p ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>
