<?php
/**
 * Cards: Article Body layout (cards_article-body).
 *
 * Article page body (Figma 9848:69372 "V2" with steps, 9848:69692 "V3"
 * long-form). At 1440: 80px over, 96px under; a 304px sticky sidebar beside
 * an 800px column, 96px apart.
 *
 * Sidebar, 40px apart: "On this page" (14/1.4 bold #737373 caps, 0.84px
 * tracking) over the contents list (42px rows, 16px in, a 1px #DBE5EB rule;
 * the current one cyan, medium, on a 3px cyan rule), "Share this article"
 * with three 44px round buttons (copy link, LinkedIn, X), and a navy box
 * (20px corners, 32px padding: 24/1.2 bold white title, 16/1.4 light white at
 * 80%, an orange button, 16px apart).
 *
 * Column, 48px apart: the intro (a cyan category pill, a 14px author line and
 * read time, then a 24/1.4 light navy lead, 24px down), an 800x450 photo,
 * "At a glance" (#F0F9FF box with a tooth icon tile), then the blocks:
 *  - Section: 32/1.1 bold navy heading over 16/1.4 light #3B3B3B paragraphs
 *    and optional check bullets (16/1.4 medium, 20px cyan-tint chips, 12px
 *    apart); 16px apart in the "steps" design, 20px in "long-form".
 *  - Steps: 121px rows, a 46px cyan gradient number chip 24px from a 20/1.4
 *    medium #1A1A1A title over 16/1.4 medium #999 text, a dashed line down.
 *  - Image: 420px tall, 20px corners, a 14px #737373 caption 12px under it.
 *  - Quote: navy box with an inner glass panel, Bebas Neue orange quote marks
 *    around 20/1.4 medium white text.
 * and the tags row (1px #DBE5EB rule, 32px over 14px "Tags:" and cyan pills).
 *
 * The contents list is built from "At a glance", each step ("01 · Title"),
 * each section heading and each quote's contents label; it follows the
 * reading position (src/js/components/article-body.js).
 *
 * @package threeddx
 */

$design   = get_sub_field( 'design' ) ?: 'steps';
$toc_lbl  = get_sub_field( 'toc_title' ) ?: __( 'On this page', 'threeddx' );
$share    = get_sub_field( 'share_title' );
$cta      = get_sub_field( 'sidebar_cta' );
$category = get_sub_field( 'category' );
$author   = get_sub_field( 'author' );
$read     = get_sub_field( 'read_time' );
$lead     = get_sub_field( 'lead' );
$image    = get_sub_field( 'image' );
$glance   = get_sub_field( 'glance' );
$blocks   = array_values( (array) get_sub_field( 'blocks' ) );
$tags     = array_filter( array_map( 'trim', explode( ',', (string) get_sub_field( 'tags' ) ) ) );
$band     = threeddx_band();

$gap = 'long' === $design ? 'gap-5' : 'gap-4';
$uid = wp_unique_id( 'article-' );
$sec = fn( $s ) => $uid . '-' . sanitize_title( $s );

// On an article post (Posts in WP admin, shown through the Article Template
// page), empty fields fall back to the post: the lead to its excerpt, the
// photo to its featured image, the category to its first category and the
// read time to its length. A "Post content" block prints the editor text,
// and its headings (h2, or h3 when there are none) join the contents list.
$content_html = '';
if ( is_singular( 'post' ) ) {
	$post_id = get_queried_object_id();
	if ( ! $lead && has_excerpt( $post_id ) ) {
		$lead = get_the_excerpt( $post_id );
	}
	if ( empty( $image['url'] ) && has_post_thumbnail( $post_id ) ) {
		$thumb = get_post_thumbnail_id( $post_id );
		$image = array( 'ID' => $thumb, 'url' => wp_get_attachment_image_url( $thumb, 'large' ) );
	}
	if ( ! $category ) {
		$cats     = array_filter( get_the_category( $post_id ), fn( $c ) => 'uncategorized' !== $c->slug );
		$category = $cats ? reset( $cats )->name : '';
	}
	if ( ! $read ) {
		$words = str_word_count( wp_strip_all_tags( get_post_field( 'post_content', $post_id ) ) );
		/* translators: %d: minutes. */
		$read = sprintf( __( '%d min read', 'threeddx' ), max( 1, (int) ceil( $words / 200 ) ) );
	}
}
foreach ( $blocks as $b ) {
	if ( 'content' === $b['type'] && '' === $content_html ) {
		$content_html = apply_filters( 'the_content', get_post_field( 'post_content', get_queried_object_id() ) ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
		$level        = preg_match( '/<h2[\s>]/i', $content_html ) ? 'h2' : 'h3';
		$content_toc  = array();
		$content_html = preg_replace_callback(
			'#<' . $level . '([^>]*)>(.*?)</' . $level . '>#is',
			function ( $m ) use ( $level, $sec, &$content_toc ) {
				$text = trim( html_entity_decode( wp_strip_all_tags( $m[2] ), ENT_QUOTES, 'UTF-8' ) );
				if ( '' === $text ) {
					return $m[0];
				}
				$id            = $sec( $text );
				$content_toc[] = array( $id, $text );
				$attrs         = preg_replace( '/\s(id|data-ab-section)="[^"]*"/i', '', $m[1] );
				return '<' . $level . $attrs . ' id="' . esc_attr( $id ) . '" data-ab-section>' . $m[2] . '</' . $level . '>';
			},
			$content_html
		);
	}
}

// Contents list.
$toc = array();
if ( ! empty( $glance['text'] ) ) {
	$toc[] = array( $sec( $glance['label'] ?? 'at-a-glance' ), $glance['label'] ?: __( 'At a glance', 'threeddx' ) );
}
foreach ( $blocks as $b ) {
	if ( 'steps' === $b['type'] ) {
		foreach ( (array) ( $b['steps'] ?? array() ) as $i => $s ) {
			$toc[] = array( $sec( 'step-' . ( $i + 1 ) . '-' . $s['title'] ), sprintf( '%02d · %s', $i + 1, $s['title'] ) );
		}
	} elseif ( 'section' === $b['type'] && ! empty( $b['heading'] ) ) {
		$toc[] = array( $sec( $b['heading'] ), $b['heading'] );
	} elseif ( 'quote' === $b['type'] && ! empty( $b['toc'] ) ) {
		$toc[] = array( $sec( $b['toc'] ), $b['toc'] );
	} elseif ( 'content' === $b['type'] && ! empty( $content_toc ) ) {
		$toc = array_merge( $toc, $content_toc );
	}
}

$url   = get_permalink();
$title = get_the_title();
$icon  = array(
	'copy'     => '<path d="M8.333 10.833a4.167 4.167 0 0 0 6.284.45l2.5-2.5a4.167 4.167 0 0 0-5.892-5.891L9.792 4.317" /><path d="M11.667 9.167a4.167 4.167 0 0 0-6.284-.45l-2.5 2.5a4.167 4.167 0 0 0 5.892 5.891l1.425-1.425" />',
	'linkedin' => '<path d="M13.333 6.667a5 5 0 0 1 5 5V17.5H15v-5.833a1.667 1.667 0 0 0-3.333 0V17.5H8.333v-5.833a5 5 0 0 1 5-5Z" /><path d="M1.667 7.5H5v10H1.667v-10Z" stroke-linecap="butt" stroke-linejoin="miter" /><path d="M5 3.333a1.667 1.667 0 1 1-3.333 0 1.667 1.667 0 0 1 3.333 0Z" stroke-linecap="butt" />',
	'x'        => '<path d="M3.333 3.333 10 10m0 0 6.667 6.667M10 10l6.667-6.667M10 10l-6.667 6.667" />',
);
$share_links = array(
	array( 'copy', __( 'Copy link', 'threeddx' ), $url, true ),
	array( 'linkedin', __( 'Share on LinkedIn', 'threeddx' ), 'https://www.linkedin.com/sharing/share-offsite/?url=' . rawurlencode( $url ), false ),
	array( 'x', __( 'Share on X', 'threeddx' ), 'https://x.com/intent/post?url=' . rawurlencode( $url ) . '&text=' . rawurlencode( $title ), false ),
);
$check = '<svg class="h-3 w-3" viewBox="0 0 12 12" fill="none" aria-hidden="true"><path d="M10 3 4.5 8.5 2 6" stroke="#00A1D5" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>';
$pill  = 'inline-flex items-center justify-center rounded-[40px] border border-[rgba(0,161,213,0.3)] px-[11px] py-[7px] text-base font-medium leading-[1.4] tracking-[-0.16px] text-primary-500';
$quote = '<span class="font-display text-[80px] leading-[48px] text-secondary-500">&ldquo;</span>';

// V5 (Figma 11106:15191): full-width magazine bands built from the editor text.
if ( 'v5' === $design ) {
	include locate_template( 'template-parts/modules/cards/article-body-v5.php' );
	return;
}

// V4 (Figma 11105:15161): one column, the post text laid out with integrated photos and a CTA banner.
if ( 'v4' === $design ) {
	include locate_template( 'template-parts/modules/cards/article-body-v4.php' );
	return;
}
?>

<section class="<?php echo esc_attr( $band['class'] ); ?> bg-white font-sans [font-optical-sizing:none]"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?> data-article-body>
	<div class="mx-auto flex max-w-7xl flex-col-reverse gap-12 px-4 md:px-10 lg:flex-row lg:items-start lg:gap-12 xl:gap-24 xl:px-20">

		<aside class="flex flex-col gap-10 lg:sticky lg:top-[120px] lg:w-[260px] lg:flex-none xl:w-[304px]">
			<?php if ( $toc ) : ?>
				<nav class="hidden flex-col gap-4 lg:flex" aria-label="<?php echo esc_attr( $toc_lbl ); ?>">
					<p class="text-sm font-bold uppercase leading-[1.4] tracking-[0.84px] text-[#737373]"><?php echo esc_html( $toc_lbl ); ?></p>
					<ul class="relative flex flex-col" data-ab-toc-list>
						<li class="ab-toc-marker pointer-events-none absolute left-0 top-0 w-[3px] bg-primary-500" aria-hidden="true" data-ab-marker></li>
						<?php foreach ( $toc as $i => $item ) : ?>
							<li>
								<a href="#<?php echo esc_attr( $item[0] ); ?>" class="ab-toc-link block border-l border-[#DBE5EB] py-[9.8px] pl-4 pr-2 text-base font-light leading-[1.4] tracking-[-0.16px] text-[#737373] hover:text-primary-950 aria-[current=true]:pl-[18px] aria-[current=true]:font-medium aria-[current=true]:text-primary-500" data-ab-toc<?php echo 0 === $i ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $item[1] ); ?></a>
							</li>
						<?php endforeach; ?>
					</ul>
				</nav>
			<?php endif; ?>

			<?php if ( $share ) : ?>
				<div class="flex flex-col gap-4">
					<p class="text-sm font-bold uppercase leading-[1.4] tracking-[0.84px] text-[#737373]"><?php echo esc_html( $share ); ?></p>
					<div class="flex gap-3">
						<?php foreach ( $share_links as $s ) : ?>
							<a href="<?php echo esc_url( $s[2] ); ?>" class="flex h-11 w-11 items-center justify-center rounded-full border border-[#DBE5EB] text-primary-950 transition-colors hover:border-primary-500 hover:text-primary-500" aria-label="<?php echo esc_attr( $s[1] ); ?>"<?php echo $s[3] ? ' data-ab-copy' : ' target="_blank" rel="noopener noreferrer"'; ?>>
								<svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.667" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?php echo $icon[ $s[0] ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg>
							</a>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $cta['title'] ) ) : ?>
				<div class="flex flex-col items-start gap-4 rounded-[20px] bg-primary-950 p-8">
					<p class="text-2xl font-bold leading-[1.2] text-white"><?php echo esc_html( $cta['title'] ); ?></p>
					<?php if ( ! empty( $cta['text'] ) ) : ?>
						<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-white opacity-80"><?php echo esc_html( $cta['text'] ); ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $cta['button']['url'] ) ) : ?>
						<a href="<?php echo esc_url( $cta['button']['url'] ); ?>"<?php echo threeddx_link_target( $cta['button']['url'], $cta['button']['target'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> class="inline-flex h-[46px] items-center justify-center rounded-full bg-secondary-500 px-5 text-base font-medium leading-[1.4] tracking-[-0.16px] text-white transition-colors hover:bg-secondary-600"<?php echo ! empty( $cta['button']['target'] ) ? ' target="' . esc_attr( $cta['button']['target'] ) . '"' : ''; ?>><?php echo esc_html( $cta['button']['title'] ); ?></a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</aside>

		<article class="flex min-w-0 flex-1 flex-col gap-12 xl:max-w-[800px]">

			<div class="flex flex-col gap-6">
				<div class="flex flex-wrap items-center gap-x-4 gap-y-2">
					<?php if ( $category ) : ?>
						<span class="<?php echo esc_attr( $pill ); ?>"><?php echo esc_html( $category ); ?></span>
					<?php endif; ?>
					<?php if ( $author ) : ?>
						<span class="text-sm font-medium leading-[1.4] text-primary-950"><?php echo esc_html( $author ); ?></span>
					<?php endif; ?>
					<?php if ( $author && $read ) : ?>
						<span class="text-sm font-light leading-[1.4] text-[#737373]" aria-hidden="true">&bull;</span>
					<?php endif; ?>
					<?php if ( $read ) : ?>
						<span class="text-sm font-light leading-[1.4] text-[#737373]"><?php echo esc_html( $read ); ?></span>
					<?php endif; ?>
				</div>
				<?php if ( $lead ) : ?>
					<p class="text-xl font-light !leading-[1.4] text-primary-950 md:text-2xl"><?php echo esc_html( $lead ); ?></p>
				<?php endif; ?>
			</div>

			<?php if ( ! empty( $image['url'] ) ) : ?>
				<img src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( threeddx_image_alt( $image, $title ) ); ?>" class="aspect-[800/450] w-full rounded-[20px] object-cover">
			<?php endif; ?>

			<?php if ( ! empty( $glance['text'] ) ) : ?>
				<div id="<?php echo esc_attr( $sec( $glance['label'] ?? 'at-a-glance' ) ); ?>" class="flex scroll-mt-32 items-center gap-4 rounded-[17.72px] border-[1.266px] border-[#BCE7FE] bg-[#F0F9FF] px-[17.47px] py-[14.94px]" data-ab-section>
					<span class="flex h-[54px] w-[54px] flex-none items-center justify-center rounded-[13.92px] border-[1.266px] border-[#BCE7FE] bg-white/[0.06]">
						<svg class="h-8 w-8" viewBox="0 0 32 32" fill="none" aria-hidden="true"><path d="M12 8c.667.667 2.004.549 4-1.099m0 0a12.67 12.67 0 0 1-.919-.834C12.007 3.021 7.82 3.617 5.859 6.067 4.504 7.76 1.037 11.973 9.523 26.987c.352.621 1.052 1.013 1.805 1.013 1.203 0 2.143-.96 2.181-2.08.084-2.376.544-5.116 2.491-5.116 1.947 0 2.408 2.74 2.491 5.116.038 1.12.978 2.08 2.181 2.08.753 0 1.453-.392 1.805-1.013 8.447-14.944 5.051-19.187 3.684-20.896l-.02-.024c-1.961-2.45-6.148-3.046-9.222-.001-.318.314-.624.592-.919.835Z" stroke="#00A1D5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
					</span>
					<div class="flex flex-1 flex-col gap-[2.53px]">
						<p class="text-xs font-medium leading-[1.4] text-[#4D4D4D]"><?php echo esc_html( $glance['label'] ?: __( 'At a glance', 'threeddx' ) ); ?></p>
						<p class="text-lg font-medium leading-[1.4] text-primary-950 md:text-xl"><?php echo esc_html( $glance['text'] ); ?></p>
					</div>
				</div>
			<?php endif; ?>

			<?php foreach ( $blocks as $b ) : ?>
				<?php if ( 'steps' === $b['type'] && ! empty( $b['steps'] ) ) : ?>
					<ol class="flex flex-col">
						<?php $n = count( $b['steps'] ); ?>
						<?php foreach ( array_values( $b['steps'] ) as $i => $s ) : ?>
							<li id="<?php echo esc_attr( $sec( 'step-' . ( $i + 1 ) . '-' . $s['title'] ) ); ?>" class="relative flex scroll-mt-32 gap-6 pb-5 [filter:drop-shadow(3px_3px_7.4px_rgba(0,0,0,0.11))] md:min-h-[121px]" data-ab-section>
								<span class="flex h-[46px] w-[46px] flex-none items-center justify-center rounded-xl bg-[linear-gradient(90deg,#00B4D8_0%,#0077B6_100%)] text-base font-medium leading-[1.4] text-white"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
								<?php if ( $i < $n - 1 ) : ?>
									<svg class="absolute left-[22.5px] top-[47.5px] h-[calc(100%-46px)] w-px" viewBox="0 0 1 75" preserveAspectRatio="none" fill="none" aria-hidden="true"><path opacity=".54" d="M.5 75v-2.083M.5 0v2.083M.5 68.75v-4.167m0-4.166v-4.167m0-4.167v-4.166m0-4.167v-4.167m0-4.166V31.25m0-4.167v-4.166m0-4.167v-4.167m0-4.166V6.25" stroke="#0095C7"/></svg>
								<?php endif; ?>
								<div class="flex flex-1 flex-col gap-[3.375px]">
									<h3 class="text-xl font-medium leading-[1.4] text-[#1A1A1A]"><?php echo esc_html( $s['title'] ); ?></h3>
									<p class="text-base font-medium leading-[1.4] tracking-[-0.16px] text-[#999]"><?php echo esc_html( $s['text'] ); ?></p>
								</div>
							</li>
						<?php endforeach; ?>
					</ol>

				<?php elseif ( 'section' === $b['type'] ) : ?>
					<?php $paras = array_filter( array_map( 'trim', preg_split( "/\n\s*\n/", (string) ( $b['text'] ?? '' ) ) ) ); ?>
					<div<?php echo ! empty( $b['heading'] ) ? ' id="' . esc_attr( $sec( $b['heading'] ) ) . '" data-ab-section' : ''; ?> class="flex scroll-mt-32 flex-col <?php echo esc_attr( $gap ); ?>">
						<?php if ( ! empty( $b['heading'] ) ) : ?>
							<h2 class="text-[28px] font-bold !leading-[1.1] text-primary-950 md:text-[32px]"><?php echo esc_html( $b['heading'] ); ?></h2>
						<?php endif; ?>
						<?php foreach ( $paras as $p ) : ?>
							<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-[#3B3B3B]"><?php echo esc_html( $p ); ?></p>
						<?php endforeach; ?>
						<?php $bullets = array_filter( array_map( 'trim', explode( "\n", (string) ( $b['bullets'] ?? '' ) ) ) ); ?>
						<?php if ( $bullets ) : ?>
							<ul class="flex flex-col gap-3">
								<?php foreach ( $bullets as $item ) : ?>
									<li class="flex items-center gap-3">
										<span class="flex h-7 flex-none items-center"><span class="flex h-5 w-5 items-center justify-center rounded-[10px] bg-[rgba(0,161,213,0.18)]"><?php echo $check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span></span>
										<span class="text-base font-medium leading-[1.4] tracking-[-0.16px] text-[#3B3B3B]"><?php echo esc_html( $item ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</div>

				<?php elseif ( 'image' === $b['type'] && ! empty( $b['image']['url'] ) ) : ?>
					<figure class="flex flex-col gap-3">
						<img src="<?php echo esc_url( $b['image']['url'] ); ?>" alt="<?php echo esc_attr( threeddx_image_alt( $b['image'], $b['caption'] ?? '' ) ); ?>" class="aspect-[800/420] w-full rounded-[20px] object-cover" loading="lazy">
						<?php if ( ! empty( $b['caption'] ) ) : ?>
							<figcaption class="text-sm font-light leading-[1.4] text-[#737373]"><?php echo esc_html( $b['caption'] ); ?></figcaption>
						<?php endif; ?>
					</figure>

				<?php elseif ( 'content' === $b['type'] && $content_html ) : ?>
					<div class="article-content"><?php echo $content_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- post content, already filtered. ?></div>

				<?php elseif ( 'quote' === $b['type'] && ! empty( $b['text'] ) ) : ?>
					<blockquote<?php echo ! empty( $b['toc'] ) ? ' id="' . esc_attr( $sec( $b['toc'] ) ) . '" data-ab-section' : ''; ?> class="scroll-mt-32 rounded-[20px] bg-primary-950 py-2">
						<div class="flex gap-2 rounded-[20px] border border-white/[0.08] bg-white/[0.03] p-6">
							<span class="relative h-[23px] w-[27px] flex-none overflow-visible" aria-hidden="true"><span class="absolute left-0 top-[3px]"><?php echo $quote; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span></span>
							<p class="flex-1 text-lg font-medium leading-[1.4] text-white md:text-xl"><?php echo esc_html( $b['text'] ); ?></p>
							<span class="relative w-[27px] flex-none self-stretch" aria-hidden="true"><span class="absolute left-0 top-1/2 [transform:translateY(-50%)_scaleX(-1)]"><?php echo $quote; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span></span>
						</div>
					</blockquote>
				<?php endif; ?>
			<?php endforeach; ?>

			<?php if ( $tags ) : ?>
				<div class="flex flex-wrap items-center gap-3 border-t border-[#DBE5EB] pt-8">
					<span class="text-sm font-medium leading-[1.4] text-[#737373]"><?php esc_html_e( 'Tags:', 'threeddx' ); ?></span>
					<?php foreach ( $tags as $tag ) : ?>
						<span class="<?php echo esc_attr( $pill ); ?>"><?php echo esc_html( $tag ); ?></span>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

		</article>
	</div>
</section>
