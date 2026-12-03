<?php
/**
 * Cards: Image Feature Grid layout (cards_image-feature-grid).
 *
 * "Designed Around Clinical Requirements" — a badge + heading + description
 * intro, then a grid of image + title + description cards.
 *
 * Figma (Final Restorations 2846:24584, at 1440px): standard pill, 16px to a
 * 48/1.2 heading, 16px to a medium 20px #4D4D4D lead, 40px to a row of three
 * 406px cards spread across 1280px; each a 406x331 cover image (24px radius,
 * 30px bottom-right), 16px to a medium 20px cyan-950 title over a light 20px
 * #737373 description.
 *
 * @package threeddx
 */

$badge        = get_sub_field( 'badge' );
$heading      = get_sub_field( 'heading' );
$description  = get_sub_field( 'description' );
$items        = get_sub_field( 'items' );
$corner_class = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );
// Batch 2 (Crowns & Bridges "Designed Around the Case", Figma 7518:40526): the lead runs the full width, titles are bold with 16px to a light #525252 description that keeps its line breaks (<strong> reads medium).
$batch2       = 'batch2' === get_sub_field( 'design' );
$subheading   = get_sub_field( 'subheading' );
// Boxed cards (Implant-Supported "Restorative Materials", Figma 7518:40771): a 1px #E9EAEA frame with 16px corners and padding around each card, #3B3B3B copy.
$boxed        = 'boxed' === get_sub_field( 'card_style' );
?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 xl:px-20 font-sans [font-optical-sizing:none]">

	<?php if ( $badge || $heading || $description || $subheading ) : ?>
		<div class="mb-10 flex flex-col items-start gap-4">
			<?php if ( $badge ) : ?>
				<span class="inline-flex items-center rounded-[40px] border border-primary-500/30 px-3 py-2 text-base font-medium leading-[1.4] tracking-[-0.16px] text-primary-500">
					<?php echo esc_html( $badge ); ?>
				</span>
			<?php endif; ?>

			<?php if ( $heading ) : ?>
				<h2 class="text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[40px] xl:text-[48px]">
					<?php echo $heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</h2>
			<?php endif; ?>

			<?php if ( $description ) : ?>
				<p class="<?php echo $batch2 ? '' : 'max-w-[860px]'; ?> text-[18px] font-medium leading-[1.4] text-[#4D4D4D] md:text-xl">
					<?php echo esc_html( $description ); ?>
				</p>
			<?php endif; ?>

			<?php if ( $subheading ) : ?>
				<?php // Figma leaves two blank 28px lines between the description and this line. ?>
				<p class="mt-6 text-xl font-bold leading-[1.2] text-[#4D4D4D] md:mt-10 md:text-2xl md:!leading-[1.2]">
					<?php echo esc_html( $subheading ); ?>
				</p>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<?php if ( ! empty( $items ) && is_array( $items ) ) : ?>
		<?php
		// Batch 2: a blank line splits a description into paragraphs, and from 768 each card is a
		// subgrid row set (image / title / paragraph 1 / paragraph 2 ...), so the same paragraph
		// starts on the same line in every card, as Figma lines up "Ideal for:" (7518:40795).
		$split = function ( $text ) {
			return array_values( array_filter( array_map( 'trim', preg_split( '/\R\s*\R/',trim( (string) $text ) ) ) ) );
		};
		$para_rows = 1;
		foreach ( $items as $it ) {
			$para_rows = max( $para_rows, count( $split( $it['description'] ?? '' ) ) );
		}
		?>
		<div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3 lg:gap-[29.52px]<?php echo $batch2 ? ' lg:gap-y-0' : ''; ?>"<?php echo threeddx_reveal_group( 'card', '', 'face', 320 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php foreach ( $items as $item ) :
				$scale = is_numeric( $item['image_scale'] ?? null ) ? (float) $item['image_scale'] : 1;
			?>
				<div class="group text-left<?php echo $boxed ? ' rounded-2xl border border-neutral-200 p-4' : ''; ?><?php echo $batch2 ? ' lg:grid lg:grid-rows-subgrid' : ''; ?>"<?php echo $batch2 ? ' style="grid-row: span ' . ( 2 + $para_rows ) . '"' : ''; ?>>

					<?php if ( ! empty( $item['image']['url'] ) ) : ?>
						<div class="mb-4 <?php echo $boxed ? 'aspect-[374/331]' : 'aspect-[406/331]'; ?> overflow-hidden bg-neutral-100 <?php echo esc_attr( $corner_class ?: 'rounded-3xl rounded-br-[30px]' ); ?>" data-outline-face>
							<img
								src="<?php echo esc_url( $item['image']['url'] ); ?>"
								alt="<?php echo esc_attr( threeddx_image_alt( $item['image'], $item['title'] ?? '' ) ); ?>"
								class="h-full w-full object-cover transition-transform duration-500 ease-out card-img-zoom no-hover-zoom"
								style="--img-scale: <?php echo esc_attr( $scale ); ?>;"
								loading="lazy"
							>
						</div>
					<?php endif; ?>

					<?php if ( ! empty( $item['title'] ) ) : ?>
						<h3 class="text-xl <?php echo $batch2 ? 'mb-4 font-bold' : 'font-medium'; ?> leading-[1.4] text-primary-950">
							<?php echo esc_html( $item['title'] ); ?>
						</h3>
					<?php endif; ?>

					<?php if ( ! empty( $item['description'] ) ) : ?>
						<?php if ( $batch2 ) : ?>
							<?php $paras = $split( $item['description'] ); ?>
							<?php foreach ( $paras as $pi => $para ) : ?>
								<p class="text-lg font-light leading-[1.4] <?php echo $boxed ? 'text-[#3B3B3B]' : 'text-[#525252]'; ?> md:text-xl [&_strong]:font-medium<?php echo $pi < count( $paras ) - 1 ? ' mb-7' : ''; ?>"<?php echo $pi === count( $paras ) - 1 && count( $paras ) < $para_rows ? ' style="grid-row: span ' . ( $para_rows - $pi ) . '"' : ''; ?>>
									<?php echo nl2br( wp_kses( $para, array( 'strong' => array() ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</p>
							<?php endforeach; ?>
						<?php else : ?>
							<p class="text-xl font-light leading-[1.4] text-neutral-500">
								<?php echo esc_html( trim( $item['description'] ) ); ?>
							</p>
						<?php endif; ?>
					<?php endif; ?>

				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

</section>

<style>
	.card-img-zoom{
		transform: scale(var(--img-scale, 1));
	}
	.group:hover .card-img-zoom{
		transform: scale(calc(var(--img-scale, 1) + 0.1));
	}
	</style>
