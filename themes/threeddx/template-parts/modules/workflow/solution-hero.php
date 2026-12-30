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

if ( is_page( 'faq' ) && ! empty( $button['link'] ) ) {
	$button['link']['url']    = '#get-in-touch';
	$button['link']['target'] = '_self';
}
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
$is_article    = threeddx_is_article_view();
$heading_line_1 = str_replace( '{title}', esc_html( $page_title ), (string) $heading_line_1 );
$heading_line_2 = str_replace( '{title}', esc_html( $page_title ), (string) $heading_line_2 );
if ( is_page( 'company' ) ) {
	$heading_line_1 = preg_replace(
		'/\b(supporting dental(?:\s*<br\b[^>]*>\s*|\s+)professionals since 2005\.)/i',
		'<span class="text-primary-500">$1</span>',
		$heading_line_1
	);
}
if ( ! $heading_line_1 && ! $heading_line_2 && is_singular( 'post' ) ) {
	$heading_line_1 = esc_html( $page_title );
}
if ( $is_article && ( is_single( 'all-on-x-a-complete-guide-to-full-arch-guided-surgery' ) || is_page( 'all-on-x-guide' ) ) ) {
	$accent = '<span class="text-primary-500">$1</span>';
	$heading_line_1 = preg_replace( '/(Guided Surgery)(?![^<]*>)/i', $accent, $heading_line_1 );
	$heading_line_2 = preg_replace( '/(Guided Surgery)(?![^<]*>)/i', $accent, $heading_line_2 );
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
<?php // Figma page hero of 24 Nov 2026 (_page-hero.scss): black header band, a 600px photo with 32px bottom corners, the copy left-aligned at x80 and centred in the photo. ?>
<section class="page-hero text-left<?php echo $batch3 ? ' [font-optical-sizing:none]' : ''; ?><?php echo $is_article ? ' page-hero--article' : ''; ?>"<?php echo threeddx_motion_section( 'load' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

	<div class="page-hero__media" aria-hidden="true">
		<?php if ( $bg_image ) : ?>
			<img
				src="<?php echo esc_url( $bg_image['url'] ); ?>"
				alt=""
				fetchpriority="high"
				loading="eager"
				<?php echo threeddx_motion( array( 'fade' => false, 'scale' => 1.06, 'end_scale' => 1, 'duration' => 1200, 'keep' => true, 'ease' => 'ease-out' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			>
		<?php endif; ?>
		<div class="page-hero__glow"></div>
	</div>

	<div class="page-hero__body">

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
			<h1 class="max-w-[760px] text-3xl font-bold leading-tight text-white md:text-4xl xl:text-[52px] xl:leading-[56px] xl:tracking-[-2px]">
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
			<?php
			// Figma reserves room under the copy before the buttons: 3D Printing and Guided Surgery Kits
			// (9123:50287 "p.lead") 130px; Chairside 99px (8630:8671: the 268px text block minus
			// breadcrumb, heading and gaps), then the 32px gap.
			$lead_min_h = '';
			if ( is_page( array( '3d-printing-solutions', 'guided-surgery-kits' ) ) ) {
				$lead_min_h = ' min-[1024px]:min-h-[130px]';
			} elseif ( is_page( 'chairside-assistance' ) ) {
				$lead_min_h = ' min-[1024px]:min-h-[99px]';
			}
			?>
			<div class="mt-5 max-w-[760px] space-y-[22.4px]<?php echo esc_attr( $lead_min_h ); ?>"<?php echo $copy_style; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo threeddx_motion( array( 'y' => 24, 'delay' => 480, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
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
