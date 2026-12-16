<?php
/**
 * Testimonial: Grid layout (testimonial_grid).
 *
 * Every testimonial of the Testimonials list (WP admin › Testimonials), in
 * its order: a cyan small label, a 40/1.1 navy heading and a 20/1.4 #4D4D4D
 * intro, then white cards on the pale #F0F9FF band in 1 / 2 / 3 columns,
 * row by row in the list order. Each card: the orange
 * quote mark, the quote (16/1.5 #3B3B3B), then the 64px round photo beside
 * the name (18/1.3 bold navy) and the role line (14/1.4 #737373).
 *
 * "Scrolling row" (Company page, Aia 2026-12-16): the cards sit in one row that
 * scrolls sideways (swipe, trackpad, or the two arrow buttons by the
 * heading), each card snapping into place; the section answers to #testimonials.
 * Its new sizes are inline styles, so it needs no theme rebuild.
 *
 * @package threeddx
 */

$badge   = get_sub_field( 'badge' );
$heading = get_sub_field( 'heading' );
$intro   = get_sub_field( 'intro' );
$items   = threeddx_testimonial_rows( (int) get_sub_field( 'count' ) );
$band    = threeddx_band();
$scroll  = 'scroll' === get_sub_field( 'style' );
$uid     = wp_unique_id( 'tgrid-' );

if ( ! $items ) {
	return;
}
?>

<?php $section_style = trim( $band['style'] . ( $scroll ? 'scroll-margin-top:120px;' : '' ) ); // One style attribute: a second one is ignored. ?>
<section<?php echo $scroll ? ' id="testimonials"' : ''; ?> class="<?php echo esc_attr( $band['class'] ); ?> bg-[#F0F9FF] font-sans [font-optical-sizing:none]"<?php echo $section_style ? ' style="' . esc_attr( $section_style ) . '"' : ''; ?>>
	<div class="mx-auto flex max-w-7xl flex-col gap-10 px-4 md:gap-14 md:px-10 xl:px-20">

		<?php if ( $badge || $heading || $intro || $scroll ) : ?>
			<div class="flex flex-col gap-6 md:flex-row md:items-end" style="justify-content:space-between">
			<div class="flex max-w-[800px] flex-col gap-4">
				<?php if ( $badge ) : ?>
					<p class="text-sm font-bold uppercase leading-[1.4] tracking-[0.84px] text-primary-500"><?php echo esc_html( $badge ); ?></p>
				<?php endif; ?>
				<?php if ( $heading ) : ?>
					<h2 class="text-[32px] font-bold !leading-[1.1] text-primary-950 md:text-[40px]"><?php echo esc_html( $heading ); ?></h2>
				<?php endif; ?>
				<?php if ( $intro ) : ?>
					<p class="text-lg font-medium leading-[1.4] text-[#4D4D4D] md:text-xl"><?php echo esc_html( $intro ); ?></p>
				<?php endif; ?>
			</div>
			<?php if ( $scroll && count( $items ) > 1 ) : ?>
				<div class="flex flex-none gap-3">
					<?php foreach ( array( -1 => array( __( 'Previous testimonials', 'threeddx' ), 'M19 12H5m6-6-6 6 6 6' ), 1 => array( __( 'Next testimonials', 'threeddx' ), 'M5 12h14m-6-6 6 6-6 6' ) ) as $dir => $btn ) : ?>
						<button type="button" class="flex h-12 w-12 items-center justify-center rounded-full border border-[#DBE5EB] bg-white text-primary-950 transition-colors hover:border-primary-500 hover:text-primary-500" aria-label="<?php echo esc_attr( $btn[0] ); ?>" aria-controls="<?php echo esc_attr( $uid ); ?>" onclick="var r=document.getElementById('<?php echo esc_js( $uid ); ?>');r.scrollBy({left:<?php echo (int) $dir; ?>*(r.firstElementChild.offsetWidth+24),behavior:'smooth'})">
							<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="<?php echo esc_attr( $btn[1] ); ?>"/></svg>
						</button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			</div>
		<?php endif; ?>

		<div id="<?php echo esc_attr( $uid ); ?>" class="<?php echo $scroll ? 'flex snap-x snap-mandatory overflow-x-auto' : 'grid items-start gap-6 md:grid-cols-2 lg:grid-cols-3'; ?>"<?php echo $scroll ? ' style="gap:24px;padding-bottom:16px;scrollbar-width:thin;scrollbar-color:#BCE7FE transparent" tabindex="0" aria-label="' . esc_attr__( 'Testimonials, scroll sideways', 'threeddx' ) . '"' : ''; ?>>
			<?php foreach ( $items as $t ) : ?>
				<figure<?php echo $scroll ? ' style="flex:0 0 min(85%,400px)"' : ''; ?> class="<?php echo $scroll ? 'snap-start ' : ''; ?>flex flex-col gap-6 rounded-[20px] border border-[#DBE5EB] bg-white p-6 shadow-[0_8px_32px_rgba(4,135,179,0.06)] md:p-8">
					<span class="font-display text-[64px] leading-[32px] text-secondary-500" aria-hidden="true">&ldquo;</span>
					<blockquote<?php echo $scroll ? ' style="flex:1"' : ''; ?> class="text-base font-normal leading-[1.5] text-[#3B3B3B]">
						<p><?php echo esc_html( $t['quote_highlight'] ); ?></p>
					</blockquote>
					<figcaption class="flex items-center gap-4 border-t border-[#DBE5EB] pt-6">
						<?php if ( ! empty( $t['author_photo']['url'] ) ) : ?>
							<img src="<?php echo esc_url( $t['author_photo']['url'] ); ?>" alt="<?php echo esc_attr( $t['author_name'] ); ?>" class="no-hover-zoom h-16 w-16 flex-none rounded-full object-cover" loading="lazy">
						<?php endif; ?>
						<span class="flex flex-col gap-1">
							<span class="text-lg font-bold leading-[1.3] text-primary-950"><?php echo esc_html( $t['author_name'] ); ?></span>
							<?php if ( $t['author_role'] ) : ?>
								<span class="text-sm font-normal leading-[1.4] text-[#737373]"><?php echo esc_html( $t['author_role'] ); ?></span>
							<?php endif; ?>
						</span>
					</figcaption>
				</figure>
			<?php endforeach; ?>
		</div>

	</div>
</section>
