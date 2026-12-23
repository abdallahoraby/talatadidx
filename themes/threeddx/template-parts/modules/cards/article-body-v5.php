<?php
/**
 * Cards: Article Body, design "V5 (Magazine bands)" — Figma 11106:15191.
 *
 * Included by article-body.php. Full-width bands built from the editor text
 * of the page or post by threeddx_article_v5() (inc/article-v5.php). The
 * intro band (64px over, 80px under at 1440) holds the meta row (category
 * pill, author, read time), the lead and the first photo (560x309, 24px
 * corners, 72px from the text). The band spacing field is not used: every
 * band carries its own Figma padding.
 *
 * Expects from article-body.php: $category, $author, $read, $lead, $cta, $pill.
 *
 * @package threeddx
 */

$v5_html = apply_filters( 'the_content', get_post_field( 'post_content', get_queried_object_id() ) ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
$v5_btn  = ( is_array( $cta ) && ! empty( $cta['button']['url'] ) ) ? $cta['button'] : array(
	'url'    => 'https://3ddiagnostix.com/newconnect-ui/',
	'title'  => __( 'Start a Case', 'threeddx' ),
	'target' => '',
);
$parts   = threeddx_article_v5( $v5_html, $v5_btn, (bool) $lead );
?>

<div class="av5 font-sans [font-optical-sizing:none]" data-article-body>
	<section class="av5-band av5-band--intro">
		<div class="av5-split av5-split--center">
			<div class="av5-col">
				<div class="av5-meta">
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
					<p class="av5-lead"><?php echo esc_html( $lead ); ?></p>
				<?php endif; ?>
				<?php echo $parts['intro']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from filtered content. ?>
			</div>
			<?php if ( $parts['photo'] ) : ?>
				<div class="av5-intro-img"><?php echo $parts['photo']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<?php endif; ?>
		</div>
		<?php echo $parts['row']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from filtered content. ?>
	</section>
	<?php echo $parts['bands']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from filtered content. ?>
</div>
