<?php
/**
 * Cards: Video Cards layout (cards_video-cards).
 *
 * Workflow Hub "3DDX Connect" band (Figma 9123:52261): navy (#032B3C) band, a
 * 40/1.1 bold white heading beside 20/1.4 light white copy (paragraphs 16px
 * apart, two equal columns 64px apart), then 48px down a row of four white
 * video cards 24px apart (308px tall at 1440, 24px corners, 16px padding, 28px
 * at the foot): a 180px thumbnail (16px corners, darker at the foot) with a
 * 56px cyan play disc in the middle, 24px over a 24/1.2 bold navy title with
 * 16px sides. A white outline button sits 48px under the row, on the right.
 *
 * Videos play in place (src/js/components/video-gallery.js).
 *
 * @package threeddx
 */

$heading = get_sub_field( 'heading' );
$copy    = get_sub_field( 'copy' );
$videos  = array_values( (array) get_sub_field( 'videos' ) );
$button  = get_sub_field( 'button' );
$band    = threeddx_band();
$show_button = ! empty( $button['url'] ) && ! ( is_page( 'workflow-hub' ) && 'Check More' === trim( $button['title'] ?? '' ) );

$paras = $copy ? array_filter( array_map( 'trim', preg_split( "/\n\s*\n/", $copy ) ) ) : array();
$play  = '<svg class="h-7 w-7" viewBox="0 0 28 28" fill="none" aria-hidden="true"><path d="M25.667 14c0 6.443-5.224 11.667-11.667 11.667S2.333 20.443 2.333 14 7.557 2.333 14 2.333 25.667 7.557 25.667 14Zm-13.146 4.326 5.508-3.541c.406-.261.61-.392.68-.558a.583.583 0 0 0 0-.454c-.07-.166-.274-.297-.68-.558l-5.508-3.541c-.468-.301-.702-.452-.896-.438a.583.583 0 0 0-.426.232c-.116.155-.116.434-.116.99v7.082c0 .557 0 .835.116.99.102.136.257.221.426.233.194.014.428-.137.896-.438Z" stroke="white" stroke-width="2.333" stroke-linecap="round" stroke-linejoin="round"/></svg>';
$arrow = '<svg class="h-[18px] w-[18px] transition-transform duration-300 group-hover:translate-x-0.5" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12m0 0-4.5-4.5M15 9l-4.5 4.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>';
?>

<section class="<?php echo esc_attr( $band['class'] ); ?> bg-primary-950 font-sans [font-optical-sizing:none]"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 md:gap-12 md:px-10 xl:px-20">

		<?php if ( $heading || $paras ) : ?>
			<div class="flex flex-col gap-4 text-white md:flex-row md:gap-16"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php if ( $heading ) : ?>
					<h2 class="flex-1 text-[32px] font-bold !leading-[1.1] text-white md:text-[40px]"><?php echo esc_html( $heading ); ?></h2>
				<?php endif; ?>
				<?php if ( $paras ) : ?>
					<div class="flex flex-1 flex-col gap-4 text-lg font-light leading-[1.4] md:text-xl">
						<?php foreach ( $paras as $p ) : ?>
							<p><?php echo esc_html( $p ); ?></p>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $videos ) : ?>
			<div class="grid gap-6 md:grid-cols-2 min-[1024px]:grid-cols-4"<?php echo threeddx_reveal_group( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php foreach ( $videos as $video ) : ?>
					<?php
					$url   = $video['link']['url'] ?? '';
					$title = $video['title'] ?? '';
					$image = $video['image'] ?? array();
					$tag   = $url ? 'a href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer" data-vg-video aria-label="' . esc_attr( sprintf( /* translators: %s: video title. */ __( 'Play video: %s', 'threeddx' ), $title ) ) . '"' : 'div';
					?>
					<article class="flex flex-col gap-6 rounded-3xl border border-white bg-white px-4 pb-7 pt-4 xl:h-[308px]">
						<<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> class="group relative block aspect-[268/180] flex-none overflow-hidden rounded-2xl <?php echo empty( $image['url'] ) ? 'bg-[#053347]' : 'bg-white'; ?>">
							<?php if ( ! empty( $image['url'] ) ) : ?>
								<img src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( threeddx_image_alt( $image, $title ) ); ?>" class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-105" loading="lazy">
							<?php endif; ?>
							<span class="video-thumbnail-overlay" aria-hidden="true"></span>
							<?php if ( is_page( 'workflow-hub' ) ) : ?>
								<?php get_template_part( 'template-parts/components/workflow-play' ); ?>
							<?php else : ?>
								<span class="vg-play pointer-events-none absolute left-1/2 top-1/2 flex h-14 w-14 -translate-x-1/2 -translate-y-1/2 items-center justify-center" aria-hidden="true">
									<span class="vg-pulse absolute inset-0 rounded-full bg-primary-500"></span>
									<span class="relative flex h-full w-full items-center justify-center rounded-full bg-primary-500 transition-transform duration-300 group-hover:scale-110"><?php echo $play; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								</span>
							<?php endif; ?>
						</<?php echo $url ? 'a' : 'div'; ?>>
						<h3 class="px-4 text-xl font-bold !leading-[1.2] text-primary-950 md:text-2xl"><?php echo esc_html( $title ); ?></h3>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( $show_button ) : ?>
			<div class="flex justify-end">
				<a href="<?php echo esc_url( $button['url'] ); ?>" class="group inline-flex items-center justify-center gap-2.5 rounded-full border border-white px-4 py-[11px] text-base font-medium leading-[1.4] tracking-[-0.16px] text-white shadow-[0_8px_32px_rgba(4,135,179,0.2)] transition-colors hover:bg-white/10"<?php echo ! empty( $button['target'] ) ? ' target="' . esc_attr( $button['target'] ) . '"' : ''; ?>><?php echo esc_html( $button['title'] ); ?><?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			</div>
		<?php endif; ?>

	</div>
</section>
