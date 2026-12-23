<?php
/**
 * Cards: Webinar Library layout (cards_webinar-library).
 *
 * Webinars & Articles "Previous Webinars" band (Figma 9123:51922, component
 * 8979:9654): #F0F9FF band, a 40/1.1 heading beside a 624px 20/1.4 light
 * #3B3B3B intro (40px apart), topic tabs 48px under it, then a 3-column grid
 * of 411px webinar cards (24px across, 40px down, 451px tall at 1440) and a
 * pager, both 40px apart.
 *
 * Tabs: 24x12 padded pills, 16/1.4 bold, 8px apart; the current one navy
 * with white text, the rest #F0F9FF with a 1px #BCE7FE line. Cards: a 231px
 * cover (20px corners) with a 56px white play disc over a pulse and a glass
 * presenter pill 20px in from the bottom left; under it, 16px apart, a 20/1.4
 * bold navy title and a 16/1.4 light #3B3B3B text. Pager: 48px discs, 8px
 * apart, the current page navy.
 *
 * Tabs filter by each webinar's topics, the pager shows "per page" cards at a
 * time (src/js/components/webinar-library.js). Without JavaScript the first page
 * shows. Covers are baked with their Figma tint.
 *
 * @package threeddx
 */

$heading  = get_sub_field( 'heading' );
$intro    = get_sub_field( 'intro' );
$topics   = array_values( array_filter( array_map( fn( $t ) => trim( $t['name'] ?? '' ), (array) get_sub_field( 'topics' ) ) ) );
$webinars = array_values( (array) get_sub_field( 'webinars' ) );
$per_page = max( 1, (int) get_sub_field( 'per_page' ) ?: 6 );
$band     = threeddx_band();
$webinars_page = is_page( 'webinars-articles' );
$image_hover = $webinars_page ? ' no-hover-zoom' : ' transition-transform duration-700 ease-out group-hover:scale-105';
$play_hover  = $webinars_page ? '' : ' transition-transform duration-300 group-hover:scale-110';
// The second and third pages use the Figma poster gradient over the standard overlay.
$poster_tints = array(
	6 => '#032b3d, #00a1d5', 7 => '#014a6b, #032b3d', 8 => '#00668c, #4fc7eb',
	9 => '#032b3d, #ed7321', 10 => '#00a1d5, #014a6b', 11 => '#0a3347, #0085b3',
	12 => '#032b3d, #00a1d5', 13 => '#032b3d, #00a1d5', 14 => '#00668c, #4fc7eb',
	15 => '#032b3d, #ed7321', 16 => '#00a1d5, #014a6b', 17 => '#0a3347, #0085b3',
);
$pages    = max( 1, (int) ceil( count( $webinars ) / $per_page ) );
// Workflow Hub "Workflow Videos" (Figma 9123:52394): white band, a 1280x544
// feature video 48px over the cards, no tabs, no pager, title-only cards.
$white    = (bool) get_sub_field( 'white_band' );
$pager    = null === get_sub_field( 'show_pager' ) ? true : (bool) get_sub_field( 'show_pager' );
$feature  = get_sub_field( 'feature' );
$feature_image = $feature['image'] ?? array();
if ( is_page( 'workflow-hub' ) && ! empty( $feature ) ) {
	$feature_image = array(
		'url' => get_theme_file_uri( 'assets/figma-2026-12/photos/workflow-hub-ai-planning-thumbnail.jpg' ),
		'alt' => __( '3DDX AI™ Planning tutorial cover', 'threeddx' ),
	);
}
$has_text = (bool) array_filter( $webinars, fn( $w ) => ! empty( $w['text'] ) );
if ( ! $pager ) {
	$per_page = max( 1, count( $webinars ) );
}

$slug  = fn( $s ) => sanitize_title( $s );
$play  = '<svg class="h-7 w-7" viewBox="0 0 36 36" fill="none" aria-hidden="true"><path d="M11.231 30.513 27.005 19.997c1.001-.668 1.502-1.002 1.676-1.423a1.5 1.5 0 0 0 0-1.149c-.174-.42-.675-.754-1.676-1.422L11.231 5.488c-1.212-.808-1.818-1.212-2.32-1.182a1.5 1.5 0 0 0-1.107.592C7.5 5.3 7.5 6.028 7.5 7.484v21.032c0 1.456 0 2.185.304 2.586a1.5 1.5 0 0 0 1.107.592c.502.03 1.108-.374 2.32-1.181Z" stroke="#00A1D5" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>'; // Figma "play" (2774:59181): a cyan outlined triangle, in a white disc with a white 30% frosted ring 11px wider on each side.
$arrow = '<svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M3.333 10h13.334m0 0-5-5m5 5-5 5" stroke="currentColor" stroke-width="1.667" stroke-linecap="round" stroke-linejoin="round"/></svg>';
$tab   = 'rounded-full px-6 py-3 text-base font-bold leading-[1.4] tracking-[-0.16px] transition-colors duration-300 aria-[pressed=true]:bg-primary-950 aria-[pressed=true]:text-white aria-[pressed=false]:border aria-[pressed=false]:border-[#BCE7FE] aria-[pressed=false]:bg-[#F0F9FF] aria-[pressed=false]:text-primary-950 aria-[pressed=false]:hover:bg-white';
$disc  = 'flex h-12 w-12 items-center justify-center rounded-full text-base font-bold leading-[1.4] tracking-[-0.16px] transition-colors duration-300 aria-[current=page]:bg-primary-950 aria-[current=page]:text-white [&:not([aria-current=page])]:border [&:not([aria-current=page])]:border-[#BCE7FE] [&:not([aria-current=page])]:bg-white [&:not([aria-current=page])]:text-primary-950 disabled:opacity-40 enabled:hover:bg-[#F0F9FF] aria-[current=page]:hover:bg-primary-950';
?>

<section<?php if ( is_page( 'webinars-articles' ) ) : ?> id="webinars"<?php endif; ?> class="<?php echo esc_attr( $band['class'] ); ?> <?php echo $white ? 'bg-white' : 'bg-[#F0F9FF]'; ?> font-sans [font-optical-sizing:none]"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> data-webinar-library data-per-page="<?php echo esc_attr( $per_page ); ?>">
	<div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 md:gap-12 md:px-10 xl:px-20">

		<?php if ( $heading || $intro ) : ?>
			<div class="flex flex-col gap-4 md:flex-row md:gap-10"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php if ( $heading ) : ?>
					<h2 class="flex-1 text-[32px] font-bold !leading-[1.1] text-primary-950 md:text-[40px]"><?php echo esc_html( $heading ); ?></h2>
				<?php endif; ?>
				<?php if ( $intro ) : ?>
					<p class="text-lg font-light leading-[1.4] text-[#3B3B3B] md:w-[48.75%] md:flex-none md:text-xl"><?php echo esc_html( $intro ); ?></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $feature_image['url'] ) ) : ?>
			<?php
			$f_url = $feature['link']['url'] ?? '';
			$f_tag = $f_url ? 'a href="' . esc_url( $f_url ) . '" target="_blank" rel="noopener noreferrer" data-vg-video aria-label="' . esc_attr( sprintf( /* translators: %s: video title. */ __( 'Play video: %s', 'threeddx' ), ( $feature['title'] ?? '' ) . ( $feature['subtitle'] ?? '' ) ) ) . '"' : 'div';
			?>
			<<?php echo $f_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> class="group relative block aspect-[4/3] overflow-hidden rounded-[28px] bg-[#032B3D] md:aspect-[1280/544]"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<img src="<?php echo esc_url( $feature_image['url'] ); ?>" alt="<?php echo esc_attr( threeddx_image_alt( $feature_image, $feature['title'] ?? '' ) ); ?>" class="absolute inset-0 h-full w-full object-cover<?php echo esc_attr( $image_hover ); ?>" loading="lazy">
				<span class="video-thumbnail-overlay video-thumbnail-overlay--scrim" aria-hidden="true"></span>
				<?php if ( is_page( 'workflow-hub' ) ) : ?>
					<?php get_template_part( 'template-parts/components/workflow-play' ); ?>
				<?php else : ?>
					<span class="vg-play pointer-events-none absolute left-1/2 top-[42%] flex h-20 w-20 -translate-x-1/2 -translate-y-1/2 items-center justify-center md:top-1/2 md:h-[120px] md:w-[120px]" aria-hidden="true">
						<span class="absolute -inset-[19.6%] rounded-full bg-white/30 backdrop-blur-[8px]"></span><span class="vg-pulse absolute inset-0 rounded-full bg-white"></span>
						<span class="relative flex h-full w-full items-center justify-center rounded-full bg-white [&_svg]:h-10 [&_svg]:w-10 md:[&_svg]:h-[60px] md:[&_svg]:w-[60px]<?php echo esc_attr( $play_hover ); ?>"><?php echo $play; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					</span>
				<?php endif; ?>
				<span class="absolute bottom-5 left-5 right-5 text-[0px] leading-none text-white md:bottom-7 md:left-7 md:right-auto md:w-[572px]">
					<span class="text-2xl font-bold leading-[1.1] md:text-[32px]"><?php echo esc_html( $feature['title'] ?? '' ); ?></span><span class="text-base font-light leading-[1.4] text-white/70 md:text-xl"><?php echo esc_html( $feature['subtitle'] ?? '' ); ?></span>
				</span>
			</<?php echo $f_url ? 'a' : 'div'; ?>>
		<?php endif; ?>

		<div class="flex flex-col gap-10">
			<?php if ( $topics ) : ?>
				<div class="-mx-4 flex gap-2 overflow-x-auto px-4 [scrollbar-width:none] md:mx-0 md:flex-wrap md:items-start md:px-0" role="group" aria-label="<?php esc_attr_e( 'Filter webinars by topic', 'threeddx' ); ?>">
					<button type="button" class="<?php echo esc_attr( $tab ); ?> shrink-0" aria-pressed="true" data-wl-topic=""><?php esc_html_e( 'All', 'threeddx' ); ?></button>
					<?php foreach ( $topics as $topic ) : ?>
						<button type="button" class="<?php echo esc_attr( $tab ); ?> shrink-0" aria-pressed="false" data-wl-topic="<?php echo esc_attr( $slug( $topic ) ); ?>"><?php echo esc_html( $topic ); ?></button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<div class="grid gap-x-6 gap-y-10 md:grid-cols-2 lg:grid-cols-3" data-wl-grid<?php echo threeddx_reveal_group( 'card', '', false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- no hover ring on the webinar cards (Aia, 2026-11-17). ?>>
				<?php foreach ( $webinars as $i => $w ) : ?>
					<?php
					$url    = is_array( $w['link'] ?? null ) ? ( $w['link']['url'] ?? '' ) : (string) ( $w['link'] ?? '' );
					$title  = $w['title'] ?? '';
					// No cover picked: the video's own YouTube thumbnail (its 4:3 black bars fall outside the 16:9 crop).
					if ( empty( $w['image']['url'] ) && preg_match( '~(?:youtu\.be/|[?&]v=|/embed/)([\w-]{11})~', $url, $yt ) ) {
						$w['image'] = array(
							'url' => 'https://i.ytimg.com/vi/' . $yt[1] . '/hqdefault.jpg',
							'alt' => '',
							'yt'  => true,
						);
					}
					$tags   = implode( ' ', array_map( $slug, array_filter( array_map( 'trim', ( is_array( $w['topics'] ?? null ) ? $w['topics'] : explode( ',', (string) ( $w['topics'] ?? '' ) ) ) ) ) ) );
					$cover  = $url ? 'a href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer" data-vg-video aria-label="' . esc_attr( sprintf( /* translators: %s: webinar title. */ __( 'Play video: %s', 'threeddx' ), $title ) ) . '"' : 'div';
					?>
					<article class="flex flex-col gap-4 [&[hidden]]:hidden<?php echo $has_text ? ' xl:h-[451px]' : ''; ?>" data-wl-item data-topics="<?php echo esc_attr( $tags ); ?>"<?php echo $i >= $per_page ? ' hidden' : ''; ?>>
						<<?php echo $cover; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> class="group relative block aspect-[411/231] flex-none overflow-hidden rounded-[20px] bg-[#032B3D]">
							<?php if ( ! empty( $w['image']['url'] ) ) : ?>
								<img src="<?php echo esc_url( $w['image']['url'] ); ?>" alt="<?php echo esc_attr( threeddx_image_alt( $w['image'], $title ) ); ?>" class="absolute inset-0 h-full w-full object-cover<?php echo esc_attr( $image_hover ); ?>" loading="lazy"<?php echo empty( $w['image']['yt'] ) ? '' : ' onerror="this.remove()"'; // A blocked YouTube thumbnail leaves the plain navy cover. ?>>
							<?php endif; ?>
							<span class="video-thumbnail-overlay" aria-hidden="true"></span>
							<?php if ( $webinars_page && isset( $poster_tints[ $i ] ) ) : ?>
								<span class="pointer-events-none absolute inset-0" style="opacity:.5;background:linear-gradient(135deg,<?php echo esc_attr( $poster_tints[ $i ] ); ?>)" aria-hidden="true"></span>
							<?php endif; ?>
							<?php if ( is_page( 'workflow-hub' ) ) : ?>
								<?php get_template_part( 'template-parts/components/workflow-play' ); ?>
							<?php else : ?>
								<span class="vg-play pointer-events-none absolute left-1/2 top-[31.8%] flex h-14 w-14 -translate-x-1/2 items-center justify-center" aria-hidden="true">
									<span class="absolute -inset-[19.6%] rounded-full bg-white/30 backdrop-blur-[8px]"></span><span class="vg-pulse absolute inset-0 rounded-full bg-white"></span>
									<span class="relative flex h-full w-full items-center justify-center rounded-full bg-white<?php echo esc_attr( $play_hover ); ?>"><?php echo $play; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								</span>
							<?php endif; ?>
							<?php if ( ! empty( $w['presenter'] ) ) : ?>
								<span class="pointer-events-none absolute bottom-5 left-5 max-w-[calc(100%-40px)] rounded-full border border-white/30 bg-white/20 px-3 py-2 text-sm font-medium leading-[1.4] text-white backdrop-blur-[8px] [filter:drop-shadow(0_4px_8px_rgba(0,0,0,0.12))]"><?php echo esc_html( $w['presenter'] ); ?></span>
							<?php endif; ?>
						</<?php echo $url ? 'a' : 'div'; ?>>
						<?php if ( $title ) : ?>
							<h3 class="text-xl font-bold leading-[1.4] text-primary-950"><?php echo esc_html( $title ); ?></h3>
						<?php endif; ?>
						<?php if ( ! empty( $w['text'] ) ) : ?>
							<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-[#3B3B3B]"><?php echo esc_html( $w['text'] ); ?></p>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>

			<?php if ( $pager ) : ?>
			<nav class="flex justify-center gap-2" aria-label="<?php esc_attr_e( 'Webinar pages', 'threeddx' ); ?>" data-wl-pager>
				<button type="button" class="<?php echo esc_attr( $disc ); ?>" data-wl-prev disabled aria-label="<?php esc_attr_e( 'Previous page', 'threeddx' ); ?>"><span class="rotate-180"><?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span></button>
				<span class="flex gap-2" data-wl-pages>
					<?php for ( $p = 1; $p <= $pages; $p++ ) : ?>
						<button type="button" class="<?php echo esc_attr( $disc ); ?>" data-wl-page="<?php echo esc_attr( $p ); ?>"<?php echo 1 === $p ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $p ); ?></button>
					<?php endfor; ?>
				</span>
				<button type="button" class="<?php echo esc_attr( $disc ); ?>" data-wl-next<?php echo $pages < 2 ? ' disabled' : ''; ?> aria-label="<?php esc_attr_e( 'Next page', 'threeddx' ); ?>"><?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
			</nav>
			<?php endif; ?>
		</div>

	</div>
</section>
