<?php
/**
 * Cards: Partnership Models layout (cards_partnership-models).
 *
 * B2B Solutions "Our B2B Partnership Models" (Figma 10082:13791, tabs
 * 10806:14195): a centred 48/1.2 bold navy heading 48px over a row of model
 * tabs (16px apart, 24px corners and padding: a 56px icon box 18px from
 * "MODEL 0n" in 12px bold, the title at 24/1.2 bold and a light 14px line;
 * the open tab is the navy-to-teal gradient with white text, the others
 * white with a 1.5px #E9EAEA line), 32px over the open model's card. With
 * one model there are no tabs.
 *
 * Each model card: white, 1px #BCE7FE, 32px corners, 48px padding, 40px
 * between its parts:
 *  - the overview (a 40/1.1 bold navy title, a 16/1.4 bold cyan line, light
 *    16/1.4 #525252 paragraphs, 16px apart, and an 8px-cornered orange
 *    "Submit a Case" button with an arrow, 8px further down) beside a 560px
 *    photo with 20px corners, 48px apart; the photo sits left or right;
 *  - "Key Value": a 20/1.4 bold navy label 16px over a row of #F0F9FF cards
 *    (16px corners, 20x24 padding, 16px apart) each with a check chip
 *    (20px, cyan at 18%) and 16/1.4 medium navy text;
 *  - a #F0F9FF scope panel (20px corners, 24px padding) with a label and a
 *    row of checked items in #525252;
 *  - "Ideal For": the same cards as Key Value with #525252 text.
 *
 * Figma sets these 16px lines on 22px (not 22.4) and the button 158px wide.
 * Card rows take Figma's fixed heights at 1440 when set (key_height /
 * ideal_height); otherwise the tallest card sets the row.
 *
 * @package threeddx
 */

$heading = get_sub_field( 'heading' );
$models  = array_values( array_filter( (array) get_sub_field( 'models' ), fn( $m ) => ! empty( $m['title'] ) ) );
$band    = threeddx_band();
$uid     = 'pm-' . wp_unique_id();
$tabs    = count( $models ) > 1;
$glyphs  = array();
foreach ( array( 1, 2, 3 ) as $n ) {
	$glyphs[] = (string) file_get_contents( get_template_directory() . '/assets/figma-2026-12/b2b/model-' . $n . '.svg' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
}

$check = '<span class="flex h-7 flex-none items-center" aria-hidden="true"><span class="flex h-5 w-5 items-center justify-center rounded-[10px] bg-[rgba(0,161,213,0.18)]"><svg class="h-3 w-3" viewBox="0 0 12 12" fill="none"><path d="M10 3L4.5 8.5L2 6" stroke="#00A1D5" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg></span></span>';
$arrow = '<svg class="h-[18px] w-[18px] flex-none" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 12H20M20 12L14 6M20 12L14 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';

$lines = fn( $text ) => array_values( array_filter( array_map( 'trim', explode( "\n", (string) $text ) ) ) );

// A row of #F0F9FF check cards (Key Value / Ideal For).
$card_row = function ( $label, $text, $height, $tone ) use ( $check, $lines ) {
	$items = $lines( $text );
	if ( ! $items ) {
		return;
	}
	$count = count( $items );
	$cols  = $count >= 5 ? 'min-[1024px]:grid-cols-5' : 'min-[1024px]:grid-cols-4';
	?>
	<div class="flex flex-col gap-4">
		<?php if ( $label ) : ?>
			<h4 class="text-xl font-bold leading-[1.4] text-primary-950"><?php echo esc_html( $label ); ?></h4>
		<?php endif; ?>
		<ul class="grid gap-4 md:grid-cols-2 <?php echo esc_attr( $cols ); ?>">
			<?php foreach ( $items as $item ) : ?>
				<li class="flex items-start gap-3 rounded-2xl bg-[#F0F9FF] px-5 py-6<?php echo $height ? ' xl:h-[var(--row-h)]' : ''; ?>"<?php echo $height ? ' style="--row-h:' . (int) $height . 'px"' : ''; ?>>
					<?php echo $check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span class="min-w-0 flex-1 text-base font-medium leading-[1.4] tracking-[-0.16px] <?php echo 'navy' === $tone ? 'text-primary-950' : 'text-[#525252]'; ?>"><?php echo esc_html( $item ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
	<?php
};
?>

<section class="<?php echo esc_attr( $band['class'] ); ?> bg-white font-sans [font-optical-sizing:none]"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.1 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 md:px-10 xl:px-20<?php echo $tabs ? '' : ' md:gap-12'; ?>">
		<?php if ( $heading ) : ?>
			<h2 class="text-center text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[40px] xl:text-[48px]"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $heading ); ?></h2>
		<?php endif; ?>

		<?php if ( $tabs ) : ?>
			<div class="grid gap-4 md:mt-4 min-[1024px]:grid-cols-3" role="tablist" data-pm-tabs<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php foreach ( $models as $i => $model ) : ?>
					<button type="button" role="tab" id="<?php echo esc_attr( $uid . '-tab-' . $i ); ?>" aria-controls="<?php echo esc_attr( $uid . '-panel-' . $i ); ?>" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>" tabindex="<?php echo 0 === $i ? '0' : '-1'; ?>" class="pm-tab group flex items-start gap-[18px] rounded-3xl border-[1.5px] border-[#E9EAEA] bg-white p-6 text-left transition-colors aria-selected:border-transparent aria-selected:bg-[linear-gradient(-61.8deg,#032B3C_-12.316%,#3D7E96_155.51%)] aria-selected:shadow-[0_16px_36px_rgba(5,41,61,0.25)] hover:border-primary-200">
						<span class="flex h-14 w-14 flex-none items-center justify-center rounded-2xl bg-[rgba(0,161,213,0.1)] text-primary-500 group-aria-selected:bg-white/[0.14] group-aria-selected:text-white" aria-hidden="true"><?php echo $glyphs[ $i % 3 ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span class="flex min-w-0 flex-1 flex-col gap-1">
							<span class="text-xs font-bold leading-[1.4] text-primary-500 group-aria-selected:text-[#66D1ED]"><?php echo esc_html( sprintf( 'MODEL %02d', $i + 1 ) ); ?></span>
							<span class="text-2xl font-bold !leading-[1.2] text-primary-950 group-aria-selected:text-white"><?php echo esc_html( preg_replace( '/^\d+\.\s*/', '', $model['title'] ) ); ?></span>
							<?php if ( ! empty( $model['subtitle'] ) ) : ?>
								<span class="text-sm font-light leading-[1.4] text-[#525252] group-aria-selected:text-white"><?php echo esc_html( $model['subtitle'] ); ?></span>
							<?php endif; ?>
						</span>
					</button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php foreach ( $models as $i => $model ) : ?>
			<?php
			$image      = $model['image'] ?? null;
			$image_left = 'left' === ( $model['image_side'] ?? 'right' );
			$button     = $model['button'] ?? null;
			?>
			<article<?php if ( $tabs ) : ?> role="tabpanel" id="<?php echo esc_attr( $uid . '-panel-' . $i ); ?>" aria-labelledby="<?php echo esc_attr( $uid . '-tab-' . $i ); ?>"<?php echo $i ? ' hidden' : ''; ?><?php endif; ?> class="flex flex-col gap-10 overflow-hidden rounded-[32px] [&[hidden]]:!hidden border border-[#BCE7FE] bg-white p-5 md:p-8 xl:p-12"<?php echo threeddx_motion( array( 'y' => 32, 'duration' => 650 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<div class="flex flex-col gap-8 min-[1024px]:flex-row min-[1024px]:items-stretch xl:gap-12">
					<div class="flex min-w-0 flex-1 flex-col gap-4<?php echo $image_left ? ' min-[1024px]:order-2' : ''; ?>">
						<h3 class="text-[32px] font-bold !leading-[1.1] text-primary-950 md:text-[40px]"><?php echo esc_html( $model['title'] ); ?></h3>
						<?php if ( ! empty( $model['subtitle'] ) ) : ?>
							<p class="text-base font-bold leading-[1.4] tracking-[-0.16px] text-primary-500 xl:leading-[22px]"><?php echo esc_html( $model['subtitle'] ); ?></p>
						<?php endif; ?>
						<?php foreach ( $lines( $model['text'] ?? '' ) as $para ) : ?>
							<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-[#525252] xl:leading-[22px]"><?php echo esc_html( $para ); ?></p>
						<?php endforeach; ?>
						<?php if ( ! empty( $button['url'] ) ) : ?>
							<div class="pt-2">
								<a href="<?php echo esc_url( $button['url'] ); ?>" class="inline-flex h-[46px] items-center justify-center gap-2.5 rounded-full bg-secondary-500 px-5 xl:w-[158px] xl:px-0 text-base font-medium leading-[1.4] tracking-[-0.16px] text-white transition-colors hover:bg-secondary-600"<?php echo ! empty( $button['target'] ) ? ' target="' . esc_attr( $button['target'] ) . '" rel="noopener noreferrer"' : ''; ?>><?php echo esc_html( $button['title'] ); ?><?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
							</div>
						<?php endif; ?>
					</div>
					<?php if ( ! empty( $image['url'] ) ) : ?>
						<?php $img_h = (int) ( $model['image_height'] ?? 0 ); // Figma: each model's photo has its own height (294 / 256 / 338). ?>
						<div class="relative aspect-[560/400] overflow-hidden rounded-[20px] min-[1024px]:aspect-auto min-[1024px]:w-[45%] min-[1024px]:flex-none xl:w-[560px]<?php echo $img_h ? ' min-[1024px]:h-[var(--img-h)] min-[1024px]:self-center' : ''; ?><?php echo $image_left ? ' min-[1024px]:order-1' : ''; ?>"<?php echo $img_h ? ' style="--img-h:' . $img_h . 'px"' : ''; ?>>
							<img src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( threeddx_image_alt( $image, $model['title'] ) ); ?>" class="absolute inset-0 h-full w-full object-cover" loading="lazy">
						</div>
					<?php endif; ?>
				</div>

				<?php $card_row( $model['key_label'] ?? '', $model['key_values'] ?? '', (int) ( $model['key_height'] ?? 0 ), 'navy' ); ?>

				<?php $scope = $lines( $model['scope'] ?? '' ); ?>
				<?php if ( $scope ) : ?>
					<div class="flex flex-col gap-4 rounded-[20px] bg-[#F0F9FF] p-6">
						<?php if ( ! empty( $model['scope_label'] ) ) : ?>
							<h4 class="text-xl font-bold leading-[1.4] text-primary-950"><?php echo esc_html( $model['scope_label'] ); ?></h4>
						<?php endif; ?>
						<ul class="grid gap-4 md:grid-cols-2 min-[1024px]:grid-cols-4">
							<?php foreach ( $scope as $item ) : ?>
								<li class="flex items-start gap-3">
									<?php echo $check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<span class="min-w-0 flex-1 text-base font-medium leading-[1.4] tracking-[-0.16px] text-[#525252] xl:leading-[22px]"><?php echo esc_html( $item ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>

				<?php $card_row( $model['ideal_label'] ?? '', $model['ideal_for'] ?? '', (int) ( $model['ideal_height'] ?? 0 ), 'grey' ); ?>
			</article>
		<?php endforeach; ?>
	</div>
</section>
