<?php
/**
 * Cards: Article Grid layout (cards_article-grid).
 *
 * Webinars & Articles "Articles" band (Figma 9123:51927): a 40/1.1 heading
 * beside a 20/1.4 light #3B3B3B intro (two equal columns, 40px apart, 88px
 * tall at 1440), then, 64px down, a 3-column grid of 400px article cards,
 * 40px across and 56px down: a 260px photo (20px corners, an optional glass
 * "Featured" tag 20px in), a 24/1.2 bold navy title 20px under it that grows
 * so every "Explore more" link (16/1.4 bold cyan, 24px arrow) lines up 20px
 * under the tallest title.
 *
 * @package threeddx
 */

$heading  = get_sub_field( 'heading' );
$intro    = get_sub_field( 'intro' );
$articles = array_values( (array) get_sub_field( 'articles' ) );
// "Latest posts": the newest published posts become the cards (featured image,
// title, "Explore more" to the post), skipping the post being read.
if ( 'latest' === get_sub_field( 'source' ) ) {
	$articles = array();
	$latest   = get_posts(
		array(
			'post_type'        => 'post',
			'post_status'      => 'publish',
			'numberposts'      => max( 1, (int) get_sub_field( 'count' ) ?: 3 ),
			'exclude'          => is_singular( 'post' ) ? array( get_queried_object_id() ) : array(),
			'suppress_filters' => false,
		)
	);
	foreach ( $latest as $p ) {
		$thumb      = get_post_thumbnail_id( $p );
		$articles[] = array(
			'image' => $thumb ? array( 'url' => wp_get_attachment_image_url( $thumb, 'large' ), 'alt' => get_post_meta( $thumb, '_wp_attachment_image_alt', true ) ) : array(),
			'badge' => '',
			'title' => get_the_title( $p ),
			'link'  => array( 'url' => get_permalink( $p ), 'title' => '', 'target' => '' ),
		);
	}
}
// Hand-picked cards on an article page (the Article Template's "Continue
// exploring", Figma 11105:15161): a card for the article being read gives way
// to the newest other article, so the row always shows three different ones.
foreach ( $articles as &$article ) {
	if ( ! empty( $article['link']['url'] ) ) {
		$article['link']['url'] = threeddx_all_on_x_url( $article['link']['url'] );
	}
}
unset( $article );
if ( 'latest' !== get_sub_field( 'source' ) && ( is_singular( 'post' ) || is_page( 'all-on-x-guide' ) ) && $articles ) {
	$current  = untrailingslashit( get_permalink( get_queried_object_id() ) );
	$shown    = array();
	$articles = array_values(
		array_filter(
			$articles,
			function ( $card ) use ( $current, &$shown ) {
				$url = untrailingslashit( (string) ( $card['link']['url'] ?? '' ) );
				if ( $url === $current ) {
					return false;
				}
				$shown[] = $url;
				return true;
			}
		)
	);
	$wanted = max( 1, (int) get_sub_field( 'count' ) ?: 3 );
	if ( count( $articles ) < $wanted ) {
		foreach ( get_posts( array( 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 12, 'exclude' => array( get_queried_object_id() ), 'suppress_filters' => false ) ) as $p ) {
			if ( count( $articles ) >= $wanted ) {
				break;
			}
			if ( untrailingslashit( get_permalink( $p ) ) === $current || in_array( untrailingslashit( get_permalink( $p ) ), $shown, true ) ) {
				continue;
			}
			$thumb      = get_post_thumbnail_id( $p );
			$articles[] = array(
				'image' => $thumb ? array( 'url' => wp_get_attachment_image_url( $thumb, 'large' ), 'alt' => get_post_meta( $thumb, '_wp_attachment_image_alt', true ) ) : array(),
				'badge' => '',
				'title' => get_the_title( $p ),
				'link'  => array( 'url' => get_permalink( $p ), 'title' => '', 'target' => '' ),
			);
		}
	}
}
$band     = threeddx_band();
// Article page "Continue exploring" (Figma 9848:69433): #F0F9FF band, a 48/1.2
// heading over a 20/1.4 medium #4D4D4D line, a "View all" link at the right
// foot, 48px over the cards.
$all_link = get_sub_field( 'all_link' );
$tint     = (bool) get_sub_field( 'tint_band' );

$arrow = '<svg class="h-6 w-6 transition-transform duration-300 group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 12h16m0 0-6-6m6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
?>

<section<?php if ( is_page( 'webinars-articles' ) ) : ?> id="articles"<?php endif; ?> class="<?php echo esc_attr( $band['class'] ); ?> <?php echo $tint ? 'bg-[#F0F9FF]' : 'bg-white'; ?> font-sans [font-optical-sizing:none]"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 md:px-10 xl:px-20 <?php echo ! empty( $all_link['url'] ) ? 'md:gap-12' : 'md:gap-16'; ?>">

		<?php if ( ! empty( $all_link['url'] ) ) : ?>
			<div class="flex flex-col gap-4 md:flex-row md:items-end md:gap-10"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<div class="flex flex-1 flex-col gap-4">
					<?php if ( $heading ) : ?>
						<h2 class="text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[40px] xl:text-[48px]"><?php echo esc_html( $heading ); ?></h2>
					<?php endif; ?>
					<?php if ( $intro ) : ?>
						<p class="text-lg font-medium leading-[1.4] text-[#4D4D4D] md:text-xl"><?php echo esc_html( $intro ); ?></p>
					<?php endif; ?>
				</div>
				<a href="<?php echo esc_url( $all_link['url'] ); ?>" class="group inline-flex flex-none items-center gap-2 self-start text-base font-bold leading-[1.4] tracking-[-0.16px] text-primary-500 transition-colors hover:text-primary-600 md:mb-px md:self-auto"<?php echo ! empty( $all_link['target'] ) ? ' target="' . esc_attr( $all_link['target'] ) . '"' : ''; ?>><?php echo esc_html( $all_link['title'] ); ?><?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			</div>
		<?php elseif ( $heading || $intro ) : ?>
			<div class="flex flex-col gap-4 md:flex-row md:items-center md:gap-10 xl:min-h-[88px]"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php if ( $heading ) : ?>
					<h2 class="flex-1 text-[32px] font-bold !leading-[1.1] text-primary-950 md:text-[40px]"><?php echo esc_html( $heading ); ?></h2>
				<?php endif; ?>
				<?php if ( $intro ) : ?>
					<p class="flex-1 text-lg font-light leading-[1.4] text-[#3B3B3B] md:text-xl"><?php echo esc_html( $intro ); ?></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $articles ) : ?>
			<div class="grid gap-x-10 gap-y-12 md:grid-cols-2 md:gap-y-14 lg:grid-cols-3"<?php echo threeddx_reveal_group( 'card', '', false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- no hover ring (Aia, 2026-11-17). ?>>
				<?php foreach ( $articles as $a ) : ?>
					<?php
					$url   = $a['link']['url'] ?? '';
					$label = ( $a['link']['title'] ?? '' ) ?: __( 'Explore more', 'threeddx' );
					$title = $a['title'] ?? '';
					$fit_image = 'full-arch-zirconia-vs-acrylic-hybrids-what-dentists-need-to-know' === basename( (string) wp_parse_url( $url, PHP_URL_PATH ) );
					if ( $fit_image ) {
						$a['image'] = array(
							'url' => get_theme_file_uri( 'assets/figma-2026-12/photos/article-card-zirconia-vs-acrylic-corrected.png' ),
							'alt' => __( 'Zirconia versus acrylic hybrid: Strength, Esthetics, Maintenance', 'threeddx' ),
						);
					}
					?>
					<article class="group relative flex flex-col gap-5 xl:min-h-[411px]">
						<div class="relative aspect-[400/260] overflow-hidden rounded-[20px] <?php echo $fit_image ? 'bg-white' : 'bg-neutral-100'; ?>">
							<?php if ( ! empty( $a['image']['url'] ) ) : ?>
								<img src="<?php echo esc_url( $a['image']['url'] ); ?>" alt="<?php echo esc_attr( threeddx_image_alt( $a['image'], $title ) ); ?>" class="absolute inset-0 h-full w-full <?php echo $fit_image ? 'object-contain' : 'object-cover transition-transform duration-700 ease-out group-hover:scale-105'; ?>" loading="lazy">
							<?php endif; ?>
							<?php if ( ! empty( $a['badge'] ) ) : ?>
								<span class="absolute left-5 top-5 flex min-w-[99px] items-center justify-center rounded-[56px] bg-white/20 p-2.5 text-sm font-bold leading-[1.4] text-white backdrop-blur-[2px]"><?php echo esc_html( $a['badge'] ); ?></span>
							<?php endif; ?>
						</div>
						<h3 class="flex-1 text-xl font-bold !leading-[1.2] text-primary-950 md:text-2xl"><?php echo esc_html( $title ); ?></h3>
						<?php if ( $url ) : ?>
							<a href="<?php echo esc_url( $url ); ?>" class="inline-flex items-center gap-2 self-start text-base font-bold leading-[1.4] tracking-[-0.16px] text-primary-500 transition-colors after:absolute after:inset-0 hover:text-primary-600"<?php echo ! empty( $a['link']['target'] ) ? ' target="' . esc_attr( $a['link']['target'] ) . '"' : ''; ?>>
								<?php echo esc_html( $label ); ?><span class="sr-only">: <?php echo esc_html( $title ); ?></span>
								<?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

	</div>
</section>
