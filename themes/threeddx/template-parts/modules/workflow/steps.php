<?php
/**
 * Workflow: Steps with Video layout (workflow_steps).
 *
 * @package threeddx
 */

$badge          = get_sub_field( 'badge' );
$heading_line_1 = get_sub_field( 'heading_line_1' );
$heading_line_2 = get_sub_field( 'heading_line_2' );
$description    = get_sub_field( 'description' );
$video          = get_sub_field( 'video' );
$video_poster   = get_sub_field( 'video_poster' );
$steps          = get_sub_field( 'steps' );
$corner_class   = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );
$active_step    = (int) get_sub_field( 'active_step' );
$photo_radius   = '24' === (string) get_sub_field( 'image_radius' ) ? 'rounded-3xl' : 'rounded-[32px]';
// Batch 2 (Crowns & Bridges materials, Figma 7518:40515): the photo is 496px tall.
$batch2         = 'batch2' === get_sub_field( 'design' );
$cards_bottom   = 'bottom' === get_sub_field( 'cards_align' );
$medium_heading = (bool) get_sub_field( 'medium_heading' );
// Figma "Workflow Accordion List" with vertical scroll (MagnetiX, Photogrammetry, Crowns, Veneers):
// the section is as tall as the lead column and the cards scroll in their own box.
$cards_scroll   = (bool) get_sub_field( 'cards_scroll' );
?>

<?php // No overflow-hidden here: the section has no background image or bleeding content to clip, and it would break position:sticky below (any ancestor with non-visible overflow becomes the sticky containing block). ?>
<section class="bg-white px-6 md:px-16 xl:px-20 max-w-7xl mx-auto  <?php echo esc_attr( $corner_class ); ?><?php echo $cards_scroll ? ' wf-steps--scroll' : ''; ?>">
	<div class="mx-auto grid grid-cols-1 gap-16 lg:grid-cols-[minmax(0,615fr)_minmax(0,633fr)] lg:items-start lg:gap-8">

		<?php // Pinned in view while the cards column scrolls past it at normal page speed, instead of both columns scrolling together (or the cards trapping scroll in their own inner box). ?>
		<div class="wf-steps__lead space-y-4 lg:sticky lg:top-24 lg:self-start">

			<?php if ( $badge ) : ?>
				<span class="inline-flex items-center rounded-[40px] border border-primary-500/30 px-3 py-2 text-base font-medium leading-[1.4] tracking-[-0.16px] text-primary-500">
					<?php echo esc_html( $badge ); ?>
				</span>
			<?php endif; ?>

			<?php if ( $heading_line_1 || $heading_line_2 ) : ?>
				<h2 class="text-3xl !leading-[1.2] text-primary-950 md:text-4xl xl:text-[48px] <?php echo $medium_heading ? 'font-medium xl:!leading-none' : 'font-bold tracking-[-0.03em]'; ?>">
					<?php foreach ( array( $heading_line_1, $heading_line_2 ) as $line ) : ?>
						<?php
						if ( ! $line ) {
							continue;
						}
						?>
						<span class="block">
							<?php if ( false !== strpos( $line, '<' ) ) : ?>
								<?php // Line carries its own colour markup (e.g. <span class="text-primary-500">): used as written. ?>
								<?php echo wp_kses_post( trim( $line ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<?php else : ?>
								<?php // Plain text: the first word is the cyan accent (MagnetiX "Four Steps / One Connected System"). ?>
								<?php $words = explode( ' ', trim( $line ), 2 ); ?>
								<span class="text-primary-500"><?php echo esc_html( $words[0] ); ?></span>
								<?php if ( isset( $words[1] ) ) : ?>
									<?php echo ' ' . esc_html( $words[1] ); ?>
								<?php endif; ?>
							<?php endif; ?>
						</span>
					<?php endforeach; ?>
				</h2>
			<?php endif; ?>

			<?php if ( $description ) : ?>
				<p class="text-[18px] font-light leading-[1.4] text-[#4D4D4D] md:text-xl"><?php echo nl2br( wp_kses_post( $description ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
			<?php endif; ?>

			<?php if ( ! empty( $video['url'] ) ) : ?>
				<div class="pt-6 lg:pt-6">
				<?php // Batch 1 Figma: the MagnetiX video box is 496px tall (8630:9456); the Photogrammetry photo below is 486px (8630:9178). ?>
				<video
					class="w-full <?php echo esc_attr( $photo_radius ); ?> object-cover xl:h-[496px]"
					autoplay
					muted
					loop
					playsinline
					<?php echo threeddx_video_label( trim( $heading_line_1 . " " . $heading_line_2 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php echo ! empty( $video_poster['url'] ) ? 'poster="' . esc_url( $video_poster['url'] ) . '"' : ''; ?>
				>
					<source src="<?php echo esc_url( $video['url'] ); ?>" type="video/mp4">
				</video>
				</div>
			<?php elseif ( ! empty( $video_poster['url'] ) ) : ?>
				<?php // 40px under the lead (Veneers 7518:41287). Crowns' Figma lead box carries a trailing blank line, not reproduced. ?>
				<div class="pt-6 lg:pt-6">
					<img
						src="<?php echo esc_url( $video_poster['url'] ); ?>"
						alt="<?php echo esc_attr( $video_poster['alt'] ?? '' ); ?>"
						class="w-full <?php echo esc_attr( $photo_radius ); ?> object-cover <?php echo $batch2 ? 'xl:h-[496px]' : 'xl:h-[486px]'; ?>"
						loading="lazy"
					>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( ! empty( $steps ) ) : ?>
			<?php // Grows to its own natural height and scrolls with the page, same as the video/copy column beside it. ?>
			<?php if ( $cards_scroll ) : ?><div class="wf-steps__col"><?php endif; ?>
			<div class="wf-steps__list<?php echo is_page( 'magnetix-guided-surgery' ) ? ' wf-steps__list--interactive' : ''; ?> space-y-4 lg:space-y-6<?php echo $cards_bottom ? ' lg:self-end' : ''; ?>"<?php echo $cards_scroll ? ' tabindex="0" role="region" aria-label="' . esc_attr( trim( wp_strip_all_tags( $heading_line_1 . ' ' . $heading_line_2 ) ) ) . '"' : ''; ?><?php echo threeddx_reveal_group( 'step', '', true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php foreach ( $steps as $index => $step ) : ?>
					<?php
					$title = ! empty( $step['title'] ) ? $step['title'] : '';
					$text  = ! empty( $step['description'] ) ? $step['description'] : '';
					// "Active Step" shows one card in its hover look at rest (group-[.is-active] mirrors every group-hover).
					$is_active = $active_step === $index + 1;
					// Batch 2 (Crowns 7518:40523, Removables): the active card is white with a 2px #00A1D5 outline, the others at 60% opacity.
					$outline_active = $batch2 && $active_step > 0;
					?>
					<div class="group relative overflow-hidden rounded-3xl border border-[#F3F4F6] bg-white p-6 xl:p-[23px] shadow-[3px_2px_13.3px_rgba(0,0,0,0.04)] transition-colors duration-300 hover:border-[#0095C7] hover:shadow-[3px_2px_13.3px_rgba(0,0,0,0.1)] [&.is-active]:border-[#0095C7] [&.is-active]:shadow-[3px_2px_13.3px_rgba(0,0,0,0.1)]<?php echo $outline_active ? ( $is_active ? ' outline outline-2 -outline-offset-1 outline-[#00A1D5] border-transparent' : ' opacity-60 hover:opacity-100' ) : ( $is_active ? ' is-active' : '' ); ?>" data-card-outline="off">
						<?php // Gradient sits in its own layer so it can fade in; CSS can't transition a gradient background directly. ?>
						<div class="pointer-events-none absolute inset-0 bg-brand-gradient opacity-0 transition-opacity duration-300 group-hover:opacity-100 group-[.is-active]:opacity-100" aria-hidden="true"></div>
						<div class="relative flex flex-col items-start gap-4">
							<?php // Batch 1 icon box 57.5px; Batch 2 (Figma 7518:40523) 56px, the card's content 24px in from its outer edge. ?>
							<div class="inline-flex h-14 w-14 <?php echo $batch2 ? '' : 'xl:h-[57.5px] xl:w-[57.5px]'; ?> items-center justify-center rounded-2xl border border-[#F3F4F6] bg-white text-primary-500 transition-colors duration-300 group-hover:border-white group-hover:bg-white group-[.is-active]:border-white group-[.is-active]:bg-white">
								<?php if ( ! empty( $step['icon']['url'] ) ) : ?>
									<img src="<?php echo esc_url( $step['icon']['url'] ); ?>" alt="" width="24" height="24" class="h-6 w-6" loading="lazy">
								<?php else : ?>
									<span class="font-grotesk text-xl font-bold leading-7"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>
								<?php endif; ?>
							</div>
							<?php if ( $title ) : ?>
								<h3 class="text-xl font-bold !leading-[1.2] text-primary-950 transition-colors duration-300 group-hover:text-white group-[.is-active]:text-white md:text-2xl"><?php echo esc_html( $title ); ?></h3>
							<?php endif; ?>
							<?php if ( $text ) : ?>
								<p class="text-[18px] font-light leading-[1.4] text-[#4D4D4D] transition-colors duration-300 group-hover:font-medium group-hover:text-white group-[.is-active]:font-medium group-[.is-active]:text-white md:text-xl <?php echo $batch2 ? '[&_strong]:font-bold' : '[&_strong]:font-medium xl:[&_strong]:text-[18px]'; ?>"><?php echo nl2br( wp_kses_post( $text ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
							<?php endif; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
			<?php if ( $cards_scroll ) : ?></div><?php endif; ?>
		<?php endif; ?>

	</div>
</section>
<?php if ( $cards_scroll ) : ?>
<style>
	/* Figma: header column 615 wide, then the 665px "Workflow Accordion List" (12/16/24/16 padding,
	   24px gap, vertical scroll) 16px after it; the section is as tall as the header column. */
	@media (min-width: 1024px) {
		.wf-steps--scroll .wf-steps__lead {
			position: static;
			padding-top: 12px;
		}
		.wf-steps--scroll .wf-steps__col {
			position: relative;
			align-self: stretch;
		}
		.wf-steps--scroll .wf-steps__list {
			position: absolute;
			inset: 0 -16px;
			overflow-y: auto;
			padding: 12px 16px 24px;
			scrollbar-width: thin;
			scrollbar-color: rgba(3, 43, 60, 0.2) transparent;
		}
		.wf-steps--scroll .wf-steps__list > * + * {
			margin-top: 24px;
		}
		.wf-steps--scroll .wf-steps__list:focus-visible {
			outline: 2px solid #00a1d5;
			outline-offset: -2px;
			border-radius: 24px;
		}
	}
</style>
<?php endif; ?>
