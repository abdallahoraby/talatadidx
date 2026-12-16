<?php
/**
 * Workflow: Solution Hero layout (workflow_solution-hero).
 *
 * Left-aligned dark hero for individual solution/product pages (e.g. the
 * "MagnetiX™ Guided Surgery" page) — breadcrumb trail, two-line heading,
 * a stack of description paragraphs, and a primary + secondary CTA pair.
 *
 * A heading line can carry <br class="hidden xl:block"> to break where Figma does at 1440 only
 * (Company, Figma 9123:52720).
 *
 * @package threeddx
 */

$breadcrumbs      = get_sub_field( 'breadcrumbs' );
$heading_line_1   = get_sub_field( 'heading_line_1' );
$heading_line_2   = get_sub_field( 'heading_line_2' );
$paragraphs       = get_sub_field( 'paragraphs' );
$lead_large       = get_sub_field( 'lead_large' );
$lead_box         = (bool) get_sub_field( 'lead_box' );
$full_bleed       = (bool) get_sub_field( 'full_bleed' );
$button           = get_sub_field( 'button' );
$secondary_button = get_sub_field( 'secondary_button' );
$bg_image         = get_sub_field( 'background_image' );
$corner_class     = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );
// Batch 2 (Crowns & Bridges, Figma 7518:40437): the copy column is 759px wide with a 130px minimum height.
// Batch 3 (Guided Surgery, CBCT...) keeps the Batch 2 sizes and, like Figma, draws Inter without optical sizing, so the lines wrap where Figma's do.
$batch3           = 'batch3' === get_sub_field( 'design' );
$batch2           = $batch3 || 'batch2' === get_sub_field( 'design' );
$copy_width       = (int) get_sub_field( 'copy_width' );
$padding_top      = (int) get_sub_field( 'padding_top' );
$copy_min_h       = (int) get_sub_field( 'copy_min_height' );
$copy_style       = ( $copy_width || $copy_min_h ) ? ' style="' . ( $copy_width ? 'max-width: ' . $copy_width . 'px;' : '' ) . ( $copy_min_h ? '--copy-min-h: ' . $copy_min_h . 'px;' : '' ) . '"' : '';
$min_height       = (int) get_sub_field( 'min_height' );
$tags             = array_values( array_filter( (array) get_sub_field( 'tags' ), fn( $t ) => ! empty( $t['text'] ) ) );

// "{title}" in a heading line or breadcrumb label is the title of the page or
// post being shown (the Article Template page uses it for every article post).
// An article post with both heading lines empty shows its title.
$page_title     = get_the_title( get_queried_object_id() );
$heading_line_1 = str_replace( '{title}', esc_html( $page_title ), (string) $heading_line_1 );
$heading_line_2 = str_replace( '{title}', esc_html( $page_title ), (string) $heading_line_2 );
if ( ! $heading_line_1 && ! $heading_line_2 && is_singular( 'post' ) ) {
	$heading_line_1 = esc_html( $page_title );
}
if ( is_array( $breadcrumbs ) ) {
	foreach ( $breadcrumbs as &$crumb_item ) {
		$crumb_item['label'] = str_replace( '{title}', $page_title, (string) ( $crumb_item['label'] ?? '' ) );
	}
	unset( $crumb_item );
}
$section_style    = ( $padding_top ? '--hero-pt: ' . $padding_top . 'px;' : '' ) . ( $min_height ? '--hero-min-h: ' . $min_height . 'px;' : '' );

// Figma rounds the full-bleed hero's bottom corners at 32px at every width.
if ( $full_bleed && 'bottom' === get_sub_field( 'corner_rounding' ) ) {
	$corner_class = 'rounded-b-[32px]';
}

$arrows = array(
	'arrow-right' => '<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>',
	'arrow-left'  => '<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6-6 6 6 6"/></svg>',
);

// Full-bleed heroes use Figma's 18px arrow-narrow-right (Final Restorations 4257:47724).
if ( $full_bleed ) {
	$arrows['arrow-right'] = '<svg class="h-[18px] w-[18px]" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12m-4.5 4.5L15 9l-4.5-4.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>';
}

$button_class = function ( $style ) {
	// Batch 1 Figma (8630:8418): every hero button is a full pill.
	$base = 'inline-flex items-center justify-center gap-2.5 h-[46px] rounded-full px-4 text-base font-medium leading-[1.4] tracking-[-0.16px] transition-colors duration-300';
	switch ( $style ) {
		case 'outline':
			return $base . ' border border-white text-white shadow-[0_8px_32px_rgba(4,135,179,0.2)] hover:bg-white/10';
		case 'secondary':
			return $base . ' bg-primary-500 text-white hover:bg-primary-600';
		case 'primary':
		default:
			return $base . ' px-5 bg-secondary-500 text-white hover:bg-secondary-600 hover:shadow-lg';
	}
};
?>

<?php // Hero entrance: plays on page load (see the motion spec, section 01). ?>
<section class="relative overflow-hidden text-left <?php echo $batch2 ? 'xl:min-h-[var(--hero-min-h,600px)]' : ''; ?><?php echo $batch3 ? ' [font-optical-sizing:none]' : ''; ?> <?php echo esc_attr( $corner_class ); ?>"<?php echo $section_style ? ' style="' . esc_attr( $section_style ) . '"' : ''; ?><?php echo threeddx_motion_section( 'load' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

	<div class="absolute inset-0">
		<?php if ( $bg_image ) : ?>
			<?php
			// Full-bleed backdrop (Figma 4215:42219): the image spans the full width, top-aligned, at 106.62% of the hero's height (the rounded frame clips the rest), and the load zoom settles back to 100% instead of staying at 108%.
			// Batch 1 crops each page's photo its own way; "Photo Crop" picks it.
			$photo_crops  = array(
				'top'     => 'absolute inset-x-0 top-0 h-[106.62%] w-full object-cover object-top',
				'cover'   => 'absolute inset-0 h-full w-full object-cover',
				'centred' => 'absolute inset-x-0 top-[-1.37%] h-[102.74%] w-full object-cover',
			);
			$photo_crop   = get_sub_field( 'photo_crop' );
			$image_class  = $full_bleed ? ( $photo_crops[ $photo_crop ] ?? $photo_crops['top'] ) : 'h-full w-full object-cover';
			$image_motion = $full_bleed
				? array( 'fade' => false, 'scale' => 1.08, 'end_scale' => 1, 'duration' => 1200, 'keep' => true, 'ease' => 'ease-out' )
				: array( 'fade' => false, 'end_scale' => 1.08, 'duration' => 1200, 'keep' => true, 'ease' => 'ease-out' );
			?>
			<img
				src="<?php echo esc_url( $bg_image['url'] ); ?>"
				alt="<?php echo esc_attr( $bg_image['alt'] ); ?>"
				class="<?php echo esc_attr( $image_class ); ?>"
				fetchpriority="high"
				loading="eager"
				<?php echo threeddx_motion( $image_motion ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			>
		<?php endif; ?>

		<?php if ( $full_bleed ) : ?>
			<?php // Figma glow: an 867x910 #0A91B0 ellipse with a 730.7 layer blur, its corner 337px in and 409px down on the 1440x663 frame -- kept in proportion at other widths (blur 365px = 25.35vw at 1440). Above the image, behind the copy. ?>
			<div class="pointer-events-none absolute left-[23.4%] top-[61.7%] aspect-[867/910] w-[60.2%] rounded-[50%] bg-[#0A91B0] [filter:blur(min(365px,25.35vw))]" aria-hidden="true"></div>
		<?php endif; ?>
	</div>

	<?php // The first section is pulled up behind the transparent floating header (_header-overlay.scss: 5rem, plus the 36px utility bar when that floats too), at every screen width -- so top padding is a flat value that clears it. With the full-bleed backdrop the breadcrumb starts 171px down at 1440, as in Figma. ?>
	<?php // Tall paragraph block (Chairside Assistance, Batch 1 Figma 8630:8671): the breadcrumb starts 171px down (107px header + 64px) and the copy block is a fixed 268px, so the paragraphs keep a 99.4px box and the hero is 581px tall at 1440. ?>
	<?php // Every solution hero now sits under the floating glass utility bar too, as on the home page. Batch 1 Figma puts every breadcrumb 171px down (107px header + 64px), MagnetiX (8630:9391) included. ?>
	<?php // With a set top padding (the later Batch 2 pages) the copy keeps 58px clear of the bottom, as in Figma, so a taller block still fits the 600px frame. ?>
	<div class="relative z-10 mx-auto max-w-7xl px-4 pb-16 sm:px-6 md:px-10 xl:px-20 pt-[148px] xl:pt-[var(--hero-pt,171px)]<?php echo $padding_top ? ' xl:pb-[58px]' : ''; ?>">

		<?php if ( ! empty( $breadcrumbs ) ) : ?>

			<nav class="mb-4 flex flex-wrap items-center gap-1 text-sm font-light leading-[1.4] text-white" aria-label="Breadcrumb"<?php echo threeddx_motion( array( 'y' => 16, 'delay' => 250, 'duration' => 450 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php foreach ( $breadcrumbs as $index => $crumb ) :
					$is_last = $index === count( $breadcrumbs ) - 1;
				?>
					<?php if ( ! empty( $crumb['url'] ) && ! $is_last ) : ?>
						<?php // 24px tall on phones so the links are easy to tap; the row height is unchanged from 768 up. ?>
						<a href="<?php echo esc_url( $crumb['url'] ); ?>" class="inline-flex min-h-[24px] items-center transition-colors hover:text-white md:min-h-0">
							<?php echo esc_html( $crumb['label'] ); ?>
						</a>
					<?php else : ?>
						<span class="<?php echo $is_last && ! $batch3 ? 'font-medium' : ''; ?>"<?php echo $is_last ? ' aria-current="page"' : ''; ?>>
							<?php echo esc_html( $crumb['label'] ); ?>
						</span>
					<?php endif; ?>

					<?php if ( ! $is_last ) : ?>
						<span aria-hidden="true"><?php echo 'chevron' === get_sub_field( 'breadcrumb_sep' ) ? '›' : '/'; ?></span>
					<?php endif; ?>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>

		<?php if ( $heading_line_1 || $heading_line_2 ) : ?>
			<h1 class="<?php echo $batch2 ? '' : 'max-w-[775px]'; ?> text-3xl font-bold leading-tight text-white md:text-4xl xl:text-[52px] xl:leading-[56px] xl:tracking-[-2px]">
				<?php if ( $heading_line_1 ) : ?>
					<span class="block"<?php echo threeddx_motion( array( 'clip' => true, 'y' => 32, 'delay' => 350, 'duration' => 650 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo wp_kses_post( $heading_line_1 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<?php endif; ?>
				<?php if ( $heading_line_2 ) : ?>
					<span class="block"<?php echo threeddx_motion( array( 'clip' => true, 'y' => 32, 'delay' => 440, 'duration' => 650 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo wp_kses_post( $heading_line_2 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<?php endif; ?>
			</h1>
		<?php endif; ?>

		<?php if ( ! empty( $paragraphs ) ) : ?>
			<?php // 760, not Figma's 759: Chrome sets a few Figma lines (Scanning 9123:50130) 0.8px wider, and they would wrap one word early. ?>
			<div class="mt-5 <?php echo $batch2 ? 'max-w-[760px] xl:min-h-[130px]' : 'max-w-[775px]'; ?> space-y-[22.4px]<?php echo $lead_box ? ' xl:min-h-[99.4px]' : ''; ?><?php echo $copy_min_h ? ' xl:min-h-[var(--copy-min-h)]' : ''; ?>"<?php echo $copy_style; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo threeddx_motion( array( 'y' => 24, 'delay' => 480, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php foreach ( $paragraphs as $index => $paragraph ) : ?>
					<?php if ( ! empty( $paragraph['text'] ) ) : ?>
						<p class="<?php echo ( $lead_large && 0 === $index ) ? 'text-[18px] md:text-xl' : 'text-base tracking-[-0.16px]'; ?> font-medium leading-[1.4] text-white">
							<?php echo esc_html( $paragraph['text'] ); ?>
						</p>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $button['link']['url'] ) || ! empty( $secondary_button['link']['url'] ) ) : ?>
			<?php if ( $tags ) : ?>
				<?php // AI Planning (Figma 9123:47163): 24px under the copy; glass pills joined by arrows. ?>
				<ul class="mt-6 flex flex-wrap items-center gap-x-1 gap-y-2"<?php echo threeddx_motion( array( 'y' => 24, 'delay' => 520, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<?php foreach ( $tags as $tag_index => $tag ) : ?>
						<li class="flex items-center gap-1 text-sm font-medium leading-[1.4] text-white">
							<span class="rounded-[40px] border border-white/25 bg-white/[0.14] px-[14px] py-1.5 backdrop-blur-md"><?php echo esc_html( $tag['text'] ); ?></span>
							<?php if ( $tag_index < count( $tags ) - 1 ) : ?>
								<span aria-hidden="true">→</span>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<div class="mt-8 flex flex-wrap items-center gap-4 md:gap-6">

				<?php if ( ! empty( $button['link']['url'] ) ) : ?>
					<?php
					$style  = ! empty( $button['style'] ) ? $button['style'] : 'primary';
					$icon   = ! empty( $button['icon'] ) ? $button['icon'] : 'none';
					$target = ! empty( $button['link']['target'] ) ? $button['link']['target'] : '_self';
					?>
					<a
						href="<?php echo esc_url( $button['link']['url'] ); ?>"
						target="<?php echo esc_attr( $target ); ?>"
						<?php echo '_blank' === $target ? 'rel="noopener noreferrer"' : ''; ?>
						class="<?php echo esc_attr( $button_class( $style ) ); ?>"
						<?php echo threeddx_motion( array( 'scale' => 0.96, 'delay' => 650, 'duration' => 450 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					>
						<?php echo esc_html( $button['link']['title'] ?: 'Learn More' ); ?>
						<?php if ( isset( $arrows[ $icon ] ) ) : ?>
							<?php echo $arrows[ $icon ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php endif; ?>
					</a>
				<?php endif; ?>

				<?php if ( ! empty( $secondary_button['link']['url'] ) ) : ?>
					<?php
					$style  = ! empty( $secondary_button['style'] ) ? $secondary_button['style'] : 'outline';
					$icon   = ! empty( $secondary_button['icon'] ) ? $secondary_button['icon'] : 'none';
					$target = ! empty( $secondary_button['link']['target'] ) ? $secondary_button['link']['target'] : '_self';
					?>
					<a
						href="<?php echo esc_url( $secondary_button['link']['url'] ); ?>"
						target="<?php echo esc_attr( $target ); ?>"
						<?php echo '_blank' === $target ? 'rel="noopener noreferrer"' : ''; ?>
						class="<?php echo esc_attr( $button_class( $style ) ); ?>"
						<?php echo threeddx_motion( array( 'scale' => 0.96, 'delay' => 750, 'duration' => 450 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					>
						<?php echo esc_html( $secondary_button['link']['title'] ?: 'Learn More' ); ?>
						<?php if ( isset( $arrows[ $icon ] ) ) : ?>
							<?php echo $arrows[ $icon ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php endif; ?>
					</a>
				<?php endif; ?>

			</div>
		<?php endif; ?>

	</div>

</section>
