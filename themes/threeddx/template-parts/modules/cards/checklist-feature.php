<?php
/**
 * Cards: Checklist Feature layout (cards_checklist-feature).
 *
 * "Why Temporary Restorations Matter" — a heading + subheading, an intro
 * line, a checkmark list, and a closing paragraph on the left, paired with
 * a large image on the right.
 *
 * @package threeddx
 */

$heading      = get_sub_field( 'heading' );
$subheading   = get_sub_field( 'subheading' );
$intro        = get_sub_field( 'intro' );
$intro_weight = is_page( 'digital-design-services' ) ? 'font-medium' : 'font-light';
// Blank rows are dropped, so a section without a checklist (Implant-Supported intro) shows no stray tick.
$items        = array_filter( (array) get_sub_field( 'items' ), fn( $item ) => ! empty( $item['text'] ) );
$closing_text = get_sub_field( 'closing_text' );
$image        = get_sub_field( 'image' );
$video        = get_sub_field( 'video' );
$corner_class = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );
// Batch 2 (Crowns & Bridges, Figma 7518:40441): 597px copy beside a 632x527 photo, both top-aligned; the intro sits 16px under the heading, the list is #333 and the closing line is light #4D4D4D like the intro.
// Batch 3 (Guided Surgery, Figma 8202:35339) keeps the Batch 2 sizes.
$batch2       = in_array( get_sub_field( 'design' ), array( 'batch2', 'batch3' ), true );
$badge        = get_sub_field( 'badge' );
$button       = get_sub_field( 'button' );
// Implant-Supported "Review the Design" (Figma 7518:40846): the image and its button sit at the bottom of the row.
$media_bottom = $batch2 && 'bottom' === get_sub_field( 'media_align' );
// Guided Surgery intro (Figma 8202:35350): the 632x568 photo is exactly as tall as the copy beside it.
$media_fill   = $batch2 && 'stretch' === get_sub_field( 'media_align' );
$band         = threeddx_band();
// AI Planning (Figma 9123:47183, 9123:47440): an empty 52px under the copy, and a pill pair closing it.
$copy_bottom  = (int) get_sub_field( 'copy_bottom' );
$copy_buttons = array_filter( array( get_sub_field( 'copy_button' ), get_sub_field( 'copy_button_secondary' ) ), fn( $b ) => ! empty( $b['url'] ) );
$copy_width   = (int) get_sub_field( 'copy_width' );

$slow_entrance = is_page( 'veneers' ) && false !== strpos( wp_strip_all_tags( (string) $heading ), 'Around the Smile' );
$heading_motion = $slow_entrance
	? array( 'y' => 20, 'duration' => 1400 )
	: array( 'accent' => true, 'delay' => 120, 'duration' => 500 );
$image_motion = array( 'scale' => 0.96, 'delay' => 80, 'duration' => $slow_entrance ? 1600 : 850 );

// Figma (Temporary Restorations 2846:24068): a 633x528 media box with a 32px radius.
$media_class = ( $media_fill ? 'aspect-[632/568] lg:aspect-auto lg:h-full lg:min-h-[400px]' : ( $batch2 ? 'aspect-[632/527] xl:h-[527px]' : 'aspect-[633/528] xl:h-[528px]' ) ) . ' w-full overflow-hidden bg-neutral-100 xl:aspect-auto ' . ( $corner_class ?: 'rounded-[32px]' );
?>

<?php // Motion spec section 02: text enters from the left, media from the right, plays once at 15% visibility. ?>
<section class="<?php echo esc_attr( $band['class'] ); ?> max-w-7xl mx-auto px-4 sm:px-6 md:px-10 xl:px-20 font-sans [font-optical-sizing:none]"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

	<?php // Figma: a 586px text column and the 633px media pushed to the row's ends, bottom-aligned (stacked, text first, on phones). ?>
	<div class="grid gap-10 <?php echo $batch2 ? 'lg:grid-cols-[minmax(0,597fr)_minmax(0,632fr)] lg:gap-[51px] ' . ( $media_bottom ? 'lg:items-end' : ( $media_fill ? 'lg:items-stretch' : 'lg:items-start' ) ) . '' : 'lg:grid-cols-[minmax(0,586fr)_minmax(0,633fr)] lg:items-end lg:gap-[61px]'; ?>">

		<div class="text-left"<?php echo $copy_width || $copy_bottom ? ' style="' . ( $copy_width ? 'max-width: ' . $copy_width . 'px;' : '' ) . ( $copy_bottom ? '--copy-pb: ' . $copy_bottom . 'px' : '' ) . '"' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo threeddx_motion( array( 'x' => -32, 'duration' => 700 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

			<?php if ( $badge ) : ?>
				<span class="mb-4 inline-flex items-center rounded-[40px] border border-primary-500/30 px-3 py-2 text-base font-medium leading-[1.4] tracking-[-0.16px] text-primary-500">
					<?php echo esc_html( $badge ); ?>
				</span>
			<?php endif; ?>

			<?php if ( $heading ) : ?>
				<h2 class="text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[40px] xl:text-[48px]"<?php echo threeddx_motion( $heading_motion ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<?php echo wp_kses_post( $heading ); ?>
				</h2>
			<?php endif; ?>

			<?php if ( $subheading ) : ?>
				<p class="mt-4 text-[18px] font-medium leading-[1.4] text-[#4D4D4D] md:text-xl"<?php echo threeddx_motion( array( 'y' => 16, 'delay' => 160, 'duration' => 450 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<?php echo esc_html( $subheading ); ?>
				</p>
			<?php endif; ?>

			<?php // Body: 24px below the lead, 24px between the intro, the list and the closing line, all #666. ?>
			<div class="<?php echo $batch2 ? 'mt-4 text-[#4D4D4D] [&_strong]:font-medium [&_strong]:text-[#333333]' : 'mt-6 text-[#666666]'; ?> flex flex-col gap-6 xl:pb-[var(--copy-pb,0px)]">

				<?php if ( $intro ) : ?>
					<p class="text-[18px] <?php echo esc_attr( $intro_weight ); ?> leading-[1.4] md:text-xl"<?php echo threeddx_motion( array( 'y' => 20, 'delay' => 180, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
						<?php echo nl2br( wp_kses( $intro, array( 'strong' => array() ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</p>
				<?php endif; ?>

				<?php if ( ! empty( $items ) && is_array( $items ) ) : ?>
					<?php // Figma check rows: 8px apart, a 20px cyan 18% chip with a 12px check in a 28px box, 12px to the text; multi-line rows stay top-aligned. ?>
					<ul class="flex flex-col gap-2<?php echo $batch2 ? ' text-[#333333]' : ''; ?>">
						<?php foreach ( $items as $item_index => $item ) : ?>
							<?php $item_delay = 260 + ( $item_index * 80 ); ?>
							<li class="flex gap-3"<?php echo threeddx_motion( array( 'x' => 16, 'delay' => $item_delay, 'duration' => 400 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
								<span class="flex h-7 flex-none items-center">
									<span class="flex h-5 w-5 items-center justify-center rounded-[10px] bg-primary-500/[0.18] text-primary-500">
										<svg class="h-3 w-3" viewBox="0 0 12 12" fill="none" aria-hidden="true"><path d="M10 3 4.5 8.5 2 6" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
									</span>
								</span>
								<span class="py-[3px] text-base font-medium leading-[1.4] tracking-[-0.16px]">
									<?php echo esc_html( $item['text'] ?? '' ); ?>
								</span>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>

				<?php if ( $copy_buttons ) : ?>
					<div class="flex flex-wrap gap-4">
						<?php foreach ( array_values( $copy_buttons ) as $button_index => $copy_button ) : ?>
							<a
								href="<?php echo esc_url( $copy_button['url'] ); ?>"
								target="<?php echo esc_attr( ! empty( $copy_button['target'] ) ? $copy_button['target'] : '_self' ); ?>"
								<?php echo '_blank' === ( $copy_button['target'] ?? '' ) ? 'rel="noopener noreferrer"' : ''; ?>
								class="inline-flex h-[46px] items-center justify-center rounded-full text-base font-medium leading-[1.4] tracking-[-0.16px] transition-colors duration-300 <?php echo $button_index ? 'border border-primary-500 px-4 text-primary-500 hover:bg-primary-500 hover:text-white' : 'bg-secondary-500 px-5 text-white hover:bg-secondary-600'; ?>"
							>
								<?php echo esc_html( $copy_button['title'] ); ?>
							</a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<?php if ( $closing_text ) : ?>
					<?php // Figma (Batch 1 8630:8452) ends the copy with a blank 28px line, so the copy column (537) is taller than the 528 photo and starts flush with the section top. ?>
					<p class="text-[18px] leading-[1.4] md:text-xl <?php echo $batch2 ? 'font-light' : 'font-medium lg:mb-7'; ?>"<?php echo threeddx_motion( array( 'y' => 20, 'delay' => 520, 'duration' => 550 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
						<?php echo nl2br( wp_kses( $closing_text, array( 'strong' => array() ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</p>
				<?php endif; ?>

			</div>

		</div>

		<?php if ( ! empty( $video['url'] ) ) : ?>
			<div class="<?php echo esc_attr( $media_class ); ?>"<?php echo threeddx_motion( array( 'scale' => 0.96, 'delay' => 80, 'duration' => 850 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<video
					class="h-full w-full object-cover"
					autoplay
					muted
					loop
					playsinline
					<?php echo threeddx_video_label( $heading ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php echo ! empty( $image['url'] ) ? 'poster="' . esc_url( $image['url'] ) . '"' : ''; ?>
				>
					<source src="<?php echo esc_url( $video['url'] ); ?>" type="video/mp4">
				</video>
			</div>
		<?php elseif ( ! empty( $image['url'] ) ) : ?>
			<?php // With a button, the image and button stack 24px apart in the media column. ?>
			<?php if ( ! empty( $button['url'] ) ) : ?><div class="flex flex-col gap-6"><?php endif; ?>
			<div class="<?php echo esc_attr( $media_class ); ?>"<?php echo threeddx_motion( $image_motion ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<img
					src="<?php echo esc_url( $image['url'] ); ?>"
					alt="<?php echo esc_attr( threeddx_image_alt( $image, $heading ) ); ?>"
					class="h-full w-full <?php echo is_page( 'digital-design-services' ) ? 'object-contain' : 'object-cover'; ?>"
					loading="lazy"
				>
			</div>
			<?php if ( ! empty( $button['url'] ) ) : ?>
				<a
					href="<?php echo esc_url( $button['url'] ); ?>"
					target="<?php echo esc_attr( ! empty( $button['target'] ) ? $button['target'] : '_self' ); ?>"
					<?php echo '_blank' === ( $button['target'] ?? '' ) ? 'rel="noopener noreferrer"' : ''; ?>
					class="inline-flex min-h-[46px] w-full items-center justify-center gap-2.5 rounded-full bg-secondary-500 px-5 py-3 text-center text-base font-medium leading-[1.4] tracking-[-0.16px] text-white transition-colors duration-300 hover:bg-secondary-600 hover:shadow-lg"
				>
					<?php echo esc_html( ! empty( $button['title'] ) ? $button['title'] : __( 'Learn More', 'threeddx' ) ); ?>
					<svg class="h-[18px] w-[18px] flex-none" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12m-4.5 4.5L15 9l-4.5-4.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
				</a>
			</div>
			<?php endif; ?>
		<?php endif; ?>

	</div>

</section>
