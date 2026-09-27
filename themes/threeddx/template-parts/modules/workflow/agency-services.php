<?php
/**
 * Workflow: Agency Services layout (workflow_agency-services).
 *
 * "Connected Workflow for Predictable Results." — a two-column stack of
 * service cards on the left (the first 2 cards in column 1, the rest in
 * column 2), and a heading + description with a dark CTA panel underneath on
 * the right.
 *
 * Each card shows its own solid colour (black or white) at rest; hovering or
 * focusing it swaps that for its image in greyscale, with a small "open"
 * button appearing top-right that follows the card's own link. See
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

// Column 1: the first two cards, stacked. Column 2: whatever's left, also
// stacked -- so a 6th card would still land somewhere sensible instead of
// starting a third column.
$columns = array(
	array_slice( $cards, 0, 2, true ),
	array_slice( $cards, 2, null, true ),
);

$action_icon = '<svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M7 7h10v10" /></svg>';

$render_card = function ( $card, $index, $extra_class = '' ) use ( $corner_class, $action_icon ) {
	$theme = ! empty( $card['theme'] ) && 'white' === $card['theme'] ? 'white' : 'black';
	$size  = ! empty( $card['size'] ) ? $card['size'] : 'regular';
	$link  = ! empty( $card['link']['url'] ) ? $card['link'] : null;
	$tags  = ! empty( $card['tags'] ) && is_array( $card['tags'] ) ? $card['tags'] : array();
	?>
	<article class="agency-card agency-card--<?php echo esc_attr( $theme ); ?> agency-card--<?php echo esc_attr( $size ); ?> <?php echo esc_attr( $extra_class ); ?> <?php echo esc_attr( $corner_class ?: 'rounded-[2rem]' ); ?>">

		<?php if ( ! empty( $card['image']['url'] ) ) : ?>
			<img
				src="<?php echo esc_url( $card['image']['url'] ); ?>"
				alt=""
				class="agency-card__image"
				loading="lazy"
			>
		<?php endif; ?>

		<div class="agency-card__scrim" aria-hidden="true"></div>

		<div class="agency-card__content">
			<span class="agency-card__index"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>

			<div class="agency-card__body">
				<?php if ( ! empty( $card['title'] ) ) : ?>
					<h3 class="agency-card__title text-lg font-bold"><?php echo esc_html( $card['title'] ); ?></h3>
				<?php endif; ?>
				<?php if ( ! empty( $card['description'] ) ) : ?>
					<p class="agency-card__desc"><?php echo esc_html( $card['description'] ); ?></p>
				<?php endif; ?>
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

<section class="mx-auto max-w-7xl px-4 pt-10 sm:px-6 md:px-10 xl:px-20 font-sans">

	<div class="grid gap-12 min-[1024px]:grid-cols-3">

		<?php foreach ( $columns as $col_number => $column ) : ?>
			<?php if ( empty( $column ) ) : continue; endif; ?>
			<?php // Column 1 only has 2 cards against column 2's 3, so its 2nd card (.agency-card--lead) runs deliberately taller -- bringing this column down to the same bottom edge as column 2, and the whole left block level with the heading + CTA column on the right. ?>
			<div class="flex flex-col gap-12"<?php echo threeddx_reveal_group( 'card', '', false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php foreach ( $column as $index => $card ) :
					$extra_class = '';
					if ( 0 === $col_number && 1 === $index ) {
						$extra_class = 'agency-card--lead';
					} elseif ( 0 === $col_number && 0 === $index ) {
						$extra_class = 'agency-card--first';
					}
					?>
					<?php $render_card( $card, $index, $extra_class ); ?>
				<?php endforeach; ?>
			</div>
		<?php endforeach; ?>

		<div class="flex flex-col gap-12">

			<?php if ( $heading || $description ) : ?>
				<div<?php echo threeddx_reveal_group( 'step' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<?php if ( $heading ) : ?>
						<h2 class="text-3xl font-bold leading-tight text-primary-950 md:text-5xl">
							<?php echo wp_kses_post( $heading ); ?>
						</h2>
					<?php endif; ?>
					<?php if ( $description ) : ?>
						<p class="mt-4 text-neutral-600 text-xl font-medium pt-2">
							<?php echo esc_html( $description ); ?>
						</p>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<?php if ( $cta_heading || $cta_bg_url ) : ?>
				<div
					class="relative flex flex-1 flex-col items-center justify-center overflow-hidden rounded-[2rem] bg-cover bg-center p-10 text-center"
					<?php if ( $cta_bg_url ) : ?>
						style="background-image: url('<?php echo esc_url( $cta_bg_url ); ?>');"
					<?php endif; ?>
				>
					<!-- <div class="absolute inset-0 bg-gradient-to-t from-primary-950 via-primary-950/80 to-primary-950/40" aria-hidden="true"></div> -->

					<div class="relative z-10">
						<?php if ( $cta_badge ) : ?>
							<span class="mb-6 inline-flex items-center rounded-full border border-white/20 bg-white/10 px-4 py-2 text-white/90 backdrop-blur-md">
								<?php echo esc_html( $cta_badge ); ?>
							</span>
						<?php endif; ?>

						<?php if ( $cta_heading ) : ?>
							<h3 class="text-2xl leading-tight font-medium text-white md:text-5xl">
								<?php echo wp_kses_post( $cta_heading ); ?>
							</h3>
						<?php endif; ?>

						<?php if ( $cta_description ) : ?>
							<p class="mt-4 descr-text-color text-xl font-medium">
								<?php echo esc_html( $cta_description ); ?>
							</p>
						<?php endif; ?>

						<?php if ( ! empty( $cta_button['url'] ) ) : ?>
							<a
								href="<?php echo esc_url( $cta_button['url'] ); ?>"
								target="<?php echo esc_attr( ! empty( $cta_button['target'] ) ? $cta_button['target'] : '_self' ); ?>"
								<?php echo '_blank' === ( $cta_button['target'] ?? '' ) ? 'rel="noopener noreferrer"' : ''; ?>
								class="mt-8 inline-flex items-center justify-center gap-2 rounded-xl bg-secondary-500 px-6 py-3.5 text-sm font-semibold text-white shadow-md transition-colors duration-300  
								hover:shadow-lg"
							>
								<?php echo esc_html( ! empty( $cta_button['title'] ) ? $cta_button['title'] : 'Learn More' ); ?>
							</a>
						<?php endif; ?>
					</div>
				</div>
			<?php endif; ?>

		</div>

	</div>

</section>
<style>
	.descr-text-color{
		color:#E6E6E6
	}
</style>