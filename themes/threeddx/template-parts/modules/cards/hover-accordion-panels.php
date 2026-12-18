<?php
/**
 * Cards: Hover Accordion, "Panels" layout (cards_hover-accordion, layout_style = panels).
 *
 * 2026 home page Resources (Figma 7974:42919, Blue theme) and Human Element
 * (7974:43006, Orange theme): eyebrow + heading beside a description, then
 * a row of image cards. One card is open: wide, in colour, with its title at
 * 40px and its description (plus a button in the Blue theme) on a strip at
 * the bottom. The others are narrow, greyscale and navy, with a 32px title
 * over a dark shade. Hovering, focusing or tapping a card opens it (the
 * width eases over 800ms). Phones stack the cards; the open one is tall.
 * Behaviour: src/js/components/home-final.js; styles: _home-final.scss.
 *
 * @package threeddx
 */

$badge       = get_sub_field( 'badge' );
$title       = get_sub_field( 'title' );
$description = get_sub_field( 'description' );
$items       = is_array( get_sub_field( 'items' ) ) ? array_values( get_sub_field( 'items' ) ) : array();
$theme       = 'orange' === get_sub_field( 'theme' ) ? 'orange' : 'blue';
$resource_links = array();
if ( is_front_page() && 'blue' === $theme && '3ddx-resources' === sanitize_title( $badge ) ) {
	$resource_links = array(
		'blogs-articles' => '/webinars-articles/#articles',
		'webinars'       => '/webinars-articles/#webinars',
		'videos'         => '/education-hub/',
		'case-studies'   => '/magnetix-guided-surgery/#case-studies',
	);
}
?>
<section class="hf-section hf-panels hf-panels--<?php echo esc_attr( $theme ); ?>" data-hf-panels style="--hf-shade: url('<?php echo esc_url( get_template_directory_uri() . ( 'orange' === $theme ? '/assets/home-final/icons/card-shade-he.svg' : '/assets/home-final/icons/card-shade.svg' ) ); ?>');">
	<div class="hf-split-head hf-panels__head">
		<div class="hf-panels__heading" data-hf-reveal>
			<?php if ( $badge ) : ?>
				<p class="hf-panels__eyebrow"><?php echo esc_html( $badge ); ?></p>
			<?php endif; ?>
			<?php if ( $title ) : ?>
				<h2 class="hf-panels__title"><?php echo wp_kses( nl2br( $title, false ), array( 'br' => array() ) ); ?></h2>
			<?php endif; ?>
		</div>
		<?php if ( $description ) : ?>
			<div class="hf-panels__intro" data-hf-reveal><?php echo threeddx_paragraphs( $description ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
		<?php endif; ?>
	</div>

	<div class="hf-panels__row">
		<?php foreach ( $items as $i => $item ) : ?>
			<?php
			$label = ! empty( $item['full_title'] ) ? $item['full_title'] : ( $item['short_title'] ?? '' );
			$link  = $item['link'] ?? null;
			$destination = $resource_links[ sanitize_title( $label ) ] ?? '';
			if ( $destination ) {
				$link = array(
					'title' => $link['title'] ?? __( 'Learn More', 'threeddx' ),
					'url'   => home_url( $destination ),
				);
			}
			?>
			<article class="hf-panels__card<?php echo 0 === $i ? ' is-active' : ''; ?>" data-hf-item tabindex="0" aria-expanded="<?php echo 0 === $i ? 'true' : 'false'; ?>">
				<?php if ( ! empty( $item['image']['url'] ) ) : ?>
					<img class="hf-panels__image no-hover-zoom" src="<?php echo esc_url( $item['image']['url'] ); ?>" alt="<?php echo esc_attr( $item['image']['alt'] ?? '' ); ?>" loading="lazy">
				<?php endif; ?>
				<div class="hf-panels__shade" aria-hidden="true"></div>
				<h3 class="hf-panels__card-title"><?php echo esc_html( $label ); ?></h3>
				<?php if ( ! empty( $item['description'] ) || ( 'blue' === $theme && ! empty( $link['url'] ) ) ) : ?>
					<div class="hf-panels__strip">
						<?php if ( ! empty( $item['description'] ) ) : ?>
							<p class="hf-panels__desc"><?php echo esc_html( $item['description'] ); ?></p>
						<?php endif; ?>
						<?php
						if ( 'blue' === $theme ) {
							threeddx_pill( $link, 'blue', 'hf-panels__button' );
						}
						?>
					</div>
				<?php endif; ?>
			</article>
		<?php endforeach; ?>
	</div>
</section>
