<?php
/**
 * Cards: Article Body, design "V4 (integrated images)" — Figma 11105:15161.
 *
 * Included by article-body.php. One 1280px column (80px over, 96px under at
 * 1440), parts 44px apart: the intro (category pill, author, read time, a
 * 22/1.5 light navy lead and 18/1.6 paragraphs, 20px apart), the 960x343
 * photo, the post text laid out by threeddx_article_v4() (inc/article-v4.php)
 * and the CTA banner (1280x370, 32px corners, navy gradient, 14px cyan
 * eyebrow, 36/1.2 bold heading with its closing phrase cyan, the orange
 * button, the product on a ring at the right).
 *
 * Expects from article-body.php: $category, $author, $read, $lead, $cta, $band, $pill.
 *
 * @package threeddx
 */

$v4_html  = is_singular( 'post' ) ? apply_filters( 'the_content', get_post_field( 'post_content', get_queried_object_id() ) ) : ''; // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
$parts    = threeddx_article_v4( $v4_html, ! $lead );
// The post's own closing call to action, else Figma's line without the All-on-X case.
$cta_head = $parts['cta'] ? $parts['cta'] : __( 'Submit your next case to 3DDX and experience the precision of guided full-arch rehabilitation.', 'threeddx' );
$cta_btn  = $cta['button'] ?? array();
$asset    = get_template_directory_uri() . '/assets/figma-2026-12/article/';
?>

<section class="<?php echo esc_attr( $band['class'] ); ?> bg-white font-sans [font-optical-sizing:none]"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?> data-article-body>
	<div class="mx-auto max-w-7xl px-4 md:px-10 xl:px-20">
		<article class="av4">

			<div class="av4-intro">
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
					<p class="av4-p av4-lead"><?php echo esc_html( $lead ); ?></p>
				<?php endif; ?>
				<?php echo $parts['intro']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from filtered post content. ?>
			</div>

			<?php echo $parts['photo']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php echo $parts['sections']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

			<?php if ( $cta_head ) : ?>
				<div class="av4-cta">
					<div class="av4-cta__content">
						<p class="av4-cta__eyebrow"><?php esc_html_e( 'Ready when you are', 'threeddx' ); ?></p>
						<p class="av4-cta__title"><?php echo threeddx_av4_cta_heading( $cta_head ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?></p>
						<?php if ( ! empty( $cta_btn['url'] ) ) : ?>
							<a href="<?php echo esc_url( $cta_btn['url'] ); ?>" class="av4-cta__button"<?php echo ! empty( $cta_btn['target'] ) ? ' target="' . esc_attr( $cta_btn['target'] ) . '" rel="noopener"' : ''; ?>><?php echo esc_html( $cta_btn['title'] ); ?></a>
						<?php endif; ?>
					</div>
					<div class="av4-cta__visual" aria-hidden="true">
						<img class="av4-cta__ring" src="<?php echo esc_url( $asset . 'cta-ring.svg' ); ?>" alt="" width="300" height="300">
						<img class="av4-cta__product" src="<?php echo esc_url( $asset . 'cta-product.png' ); ?>" alt="" width="420" height="304" loading="lazy">
					</div>
				</div>
			<?php endif; ?>

		</article>
	</div>
</section>
