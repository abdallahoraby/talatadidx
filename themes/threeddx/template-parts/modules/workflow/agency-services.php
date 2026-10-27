<?php
/**
 * Workflow: Agency Services layout (workflow_agency-services).
 *
 * "Connected Workflow for Predictable Results." (All-on-X hub, Figma
 * 6912:14449) — three equal columns: the first 2 service cards stacked in
 * column 1, the rest in column 2, and a heading + description with a photo
 * CTA card underneath in column 3. All three columns share one height; the
 * last card in column 1 and the CTA card stretch to fill it.
 *
 * Each card shows its own solid colour (black or white) at rest; hovering or
 * focusing it swaps that for its image (luminosity-blended over the dark card
 * colour), with an arrow circle appearing top-right that follows the card's
 * own link. The first card (when it has an image) shows that hover look at
 * rest, until another card is hovered. See
 * src/scss/components/_agency-services.scss.
 *
 * @package threeddx
 */

$heading              = get_sub_field( 'heading' );
$description          = get_sub_field( 'description' );
$cards                = is_array( get_sub_field( 'cards' ) ) ? get_sub_field( 'cards' ) : array();
$cta_badge            = get_sub_field( 'cta_badge' );
$cta_heading          = get_sub_field( 'cta_heading' );
$cta_description      = get_sub_field( 'cta_description' );
$cta_button           = get_sub_field( 'cta_button' );
$cta_background_image = get_sub_field( 'cta_background_image' );
$corner_class         = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );

$cta_bg_url = ! empty( $cta_background_image['url'] ) ? $cta_background_image['url'] : null;

// "Alternating Rows" (All-on-X hub, Figma 7671:14182) renders the same fields
// as photo/text rows with a full-width CTA banner; see agency-services-rows.php.
if ( 'rows' === get_sub_field( 'layout_style' ) ) {
	include __DIR__ . '/agency-services-rows.php';
	return;
}

// Column 1: the first two cards, stacked. Column 2: whatever's left, also
// stacked -- so a 6th card would still land somewhere sensible instead of
// starting a fourth column.
$columns = array(
	array_slice( $cards, 0, 2, true ),
	array_slice( $cards, 2, null, true ),
);

// Figma's 24px arrow, turned to point up-right.
$action_icon = '<svg class="h-6 w-6 -rotate-[135deg]" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 5v14m-7-7 7 7 7-7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';

$render_card = function ( $card, $index, $extra_class = '' ) use ( $corner_class, $action_icon ) {
	$theme = ! empty( $card['theme'] ) && 'white' === $card['theme'] ? 'white' : 'black';
	$size  = ! empty( $card['size'] ) ? $card['size'] : 'regular';
	$link  = ! empty( $card['link']['url'] ) ? $card['link'] : null;
	$tags  = ! empty( $card['tags'] ) && is_array( $card['tags'] ) ? $card['tags'] : array();
	if ( 0 === $index && ! empty( $card['image']['url'] ) ) {
		$extra_class .= ' agency-card--active';
	}
	?>
	<article class="agency-card agency-card--<?php echo esc_attr( $theme ); ?> agency-card--<?php echo esc_attr( $size ); ?> agency-card--pos-<?php echo esc_attr( $index + 1 ); ?> <?php echo esc_attr( $extra_class ); ?> <?php echo esc_attr( $corner_class ?: 'rounded-[32px]' ); ?>">

		<?php if ( ! empty( $card['image']['url'] ) ) : ?>
			<img
				src="<?php echo esc_url( $card['image']['url'] ); ?>"
				alt="<?php echo esc_attr( threeddx_image_alt( $card['image'], $card['title'] ?? '' ) ); ?>"
				class="agency-card__image no-hover-zoom"
				loading="lazy"
			>
		<?php endif; ?>

		<div class="agency-card__content">
			<div class="agency-card__head">
				<span class="agency-card__index"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>

				<div class="agency-card__body">
					<?php if ( ! empty( $card['title'] ) ) : ?>
						<h3 class="agency-card__title"><?php echo esc_html( $card['title'] ); ?></h3>
					<?php endif; ?>
					<?php if ( ! empty( $card['description'] ) ) : ?>
						<p class="agency-card__desc"><?php echo esc_html( trim( $card['description'] ) ); ?></p>
					<?php endif; ?>
				</div>
			</div>

			<?php if ( ! empty( $tags ) ) : ?>
				<ul class="agency-card__tags">
					<?php foreach ( $tags as $tag ) : ?>
						<?php if ( empty( $tag['text'] ) ) : continue; endif; ?>
						<li class="agency-card__tag"><?php echo esc_html( $tag['text'] ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>

		<?php if ( $link ) : ?>
			<a
				href="<?php echo esc_url( $link['url'] ); ?>"
				target="<?php echo esc_attr( ! empty( $link['target'] ) ? $link['target'] : '_self' ); ?>"
				<?php echo '_blank' === ( $link['target'] ?? '' ) ? 'rel="noopener noreferrer"' : ''; ?>
				class="agency-card__action"
				aria-label="<?php echo esc_attr( ! empty( $link['title'] ) ? $link['title'] : sprintf( /* translators: %s: card title */ __( 'Open: %s', 'threeddx' ), $card['title'] ?? '' ) ); ?>"
			>
				<?php echo $action_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		<?php endif; ?>

	</article>
	<?php
};
?>

<?php // Figma: 120px above and below the grid (80px of it is the standard gap between sections and before the footer) and 64px side margins at 1440. Two columns from 768 with the heading + CTA spanning both; three from 1024. ?>
<section class="agency-services mx-auto max-w-[1440px] px-4 py-10 font-sans md:px-10 xl:px-16">

	<div class="grid gap-8 md:grid-cols-2 md:gap-10 min-[1024px]:grid-cols-3">

		<?php foreach ( $columns as $col_number => $column ) : ?>
			<?php if ( empty( $column ) ) : continue; endif; ?>
			<?php // Column 1 holds 2 cards against column 2's 3, so its last card (.agency-card--fill) stretches to the column's full height, bringing it level with columns 2 and 3. ?>
			<div class="agency-services__col flex flex-col gap-8"<?php echo threeddx_reveal_group( 'card', '', false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php
				$last = array_key_last( $column );
				foreach ( $column as $index => $card ) :
					$extra_class = ( 0 === $col_number && $index === $last ) ? 'agency-card--fill' : '';
					$render_card( $card, $index, $extra_class );
				endforeach;
				?>
			</div>
		<?php endforeach; ?>

		<div class="flex flex-col gap-8 md:col-span-2 min-[1024px]:col-span-1">

			<?php if ( $heading || $description ) : ?>
				<div class="flex flex-col gap-6"<?php echo threeddx_reveal_group( 'step' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<?php if ( $heading ) : ?>
						<h2 class="text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-[#0F1115] md:text-[48px] md:tracking-[-1.44px]">
							<?php echo wp_kses_post( $heading ); ?>
						</h2>
					<?php endif; ?>
					<?php if ( $description ) : ?>
						<p class="text-lg font-medium leading-[1.4] text-[#62666D] md:text-xl md:leading-[1.4]">
							<?php echo esc_html( $description ); ?>
						</p>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<?php if ( $cta_heading || $cta_bg_url ) : ?>
				<div
					class="relative flex flex-1 flex-col items-center justify-center gap-10 overflow-hidden rounded-[32px] bg-primary-950 bg-cover bg-center px-6 py-10 text-center md:p-10"
					<?php if ( $cta_bg_url ) : ?>
						style="background-image: url('<?php echo esc_url( $cta_bg_url ); ?>');"
					<?php endif; ?>
				>
					<div class="flex flex-col items-center">
						<?php if ( $cta_badge ) : ?>
							<span class="mb-4 inline-flex items-center rounded-[40px] border border-white/[0.12] bg-white/[0.08] px-[13px] py-[9px] text-base font-medium leading-[1.4] text-white">
								<?php echo esc_html( $cta_badge ); ?>
							</span>
						<?php endif; ?>

						<?php // Figma's code says 32px bold, but the render shows about 48px regular on 3 lines; this follows the render. ?>
						<?php if ( $cta_heading ) : ?>
							<h3 class="text-[32px] font-normal leading-[1.2] text-white md:text-[48px]">
								<?php echo wp_kses_post( $cta_heading ); ?>
							</h3>
						<?php endif; ?>

						<?php if ( $cta_description ) : ?>
							<p class="mt-3 text-lg font-medium leading-[1.4] text-[#E6E6E6] md:text-xl md:leading-[1.4]">
								<?php echo esc_html( $cta_description ); ?>
							</p>
						<?php endif; ?>
					</div>

					<?php if ( ! empty( $cta_button['url'] ) ) : ?>
						<a
							href="<?php echo esc_url( $cta_button['url'] ); ?>"
							target="<?php echo esc_attr( ! empty( $cta_button['target'] ) ? $cta_button['target'] : '_self' ); ?>"
							<?php echo '_blank' === ( $cta_button['target'] ?? '' ) ? 'rel="noopener noreferrer"' : ''; ?>
							class="inline-flex h-[46px] items-center justify-center rounded-lg bg-secondary-500 px-5 text-base font-medium leading-[1.4] text-white transition-colors duration-300 hover:bg-secondary-600 hover:shadow-lg"
						>
							<?php echo esc_html( ! empty( $cta_button['title'] ) ? $cta_button['title'] : 'Learn More' ); ?>
						</a>
					<?php endif; ?>
				</div>
			<?php endif; ?>

		</div>

	</div>

</section>
