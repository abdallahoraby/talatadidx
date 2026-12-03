<?php
/**
 * Cards: Component Explorer layout (cards_component-explorer).
 *
 * "3DDX AOX Kit Components & Digital Capture System" (AOX Kit, Figma
 * 9123:50459 / component set 9123:50881): a heading beside an intro, then a
 * light-blue frame holding a list of tabs and a photo panel; each tab shows its
 * own photo with a glass card (step dashes, title, text) in the lower left.
 * Script: src/js/components/component-explorer.js.
 *
 * At 1440: white band (64px top, none below), two soft #00A1D5 glows; header
 * columns 600px, 80px apart (48/1.2 -3% heading, 20/1.4 light #3B3B3B intro),
 * 40px to the frame: #F0F9FF, 1px #BCE7FE at 60%, 32px corners, 16px padding,
 * a 420px tab column (6px gaps, tabs share the height) 16px from the 810x566
 * panel (24px corners). Active tab: white, 1px #BCE7FE, 16px corners, a 0 8px
 * 24px #032B3C 7% shadow, a 4x28 cyan bar on its left edge, 17/1.3 bold navy
 * text and a chevron; others #525252. Card: 540px wide, 32px from the panel's
 * left and bottom, 28px padding, white at 20% over a 20px blur, 1px white at
 * 40%, 20px corners, 0 16px 40px #001A26 18%; 4px dashes (24px cyan for this
 * tab, 12px #DDF3FE for the rest, 6px apart), 14px to a 26/1.25 bold title and
 * 16/1.6 light text, both navy.
 *
 * @package threeddx
 */

$heading = get_sub_field( 'heading' );
$intro   = get_sub_field( 'intro' );
$tabs    = get_sub_field( 'tabs' );
$band    = threeddx_band();

$tabs  = is_array( $tabs ) ? array_values( array_filter( $tabs, fn( $t ) => ! empty( $t['label'] ) ) ) : array();
$uid   = 'cx-' . wp_unique_id();
$count = count( $tabs );
?>

<section class="<?php echo esc_attr( $band['class'] ); ?> relative isolate overflow-hidden bg-white font-sans [font-optical-sizing:none]"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php // Figma glows: 640px at 10% off the top left, 760px at 12% low on the right (layer blur 220). ?>
	<span class="pointer-events-none absolute -z-10 hidden h-[640px] w-[640px] rounded-full bg-primary-500/10 blur-[110px] md:block" style="left:-202px;top:-138px" aria-hidden="true"></span>
	<span class="pointer-events-none absolute -z-10 hidden h-[760px] w-[760px] rounded-full bg-primary-500/[0.12] blur-[110px] md:block" style="left:calc(50% + 278px);top:407px" aria-hidden="true"></span>

	<div class="mx-auto flex max-w-7xl flex-col gap-10 px-4 sm:px-6 md:px-10 xl:px-20">
		<?php if ( $heading || $intro ) : ?>
			<?php // Figma fixes both header boxes at 216px tall. ?>
			<div class="grid gap-4 lg:grid-cols-2 lg:gap-20 xl:min-h-[216px]"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php if ( $heading ) : ?>
					<h2 class="text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[40px] xl:text-[48px]"><?php echo wp_kses_post( $heading ); ?></h2>
				<?php endif; ?>
				<?php if ( $intro ) : ?>
					<p class="text-lg font-light leading-[1.4] text-[#3B3B3B] md:text-xl xl:-mr-px"><?php echo esc_html( $intro ); ?></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $tabs ) : ?>
			<div class="flex flex-col gap-4 rounded-[32px] border border-[#BCE7FE]/60 bg-[#F0F9FF] p-4 min-[1024px]:flex-row" data-explorer<?php echo threeddx_motion( array( 'y' => 24, 'delay' => 100, 'duration' => 650 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<div class="flex flex-col gap-1.5 min-[1024px]:w-[420px] min-[1024px]:flex-none" role="tablist" aria-orientation="vertical">
					<?php foreach ( $tabs as $i => $tab ) : ?>
						<button
							type="button"
							id="<?php echo esc_attr( "{$uid}-tab-{$i}" ); ?>"
							class="cx-tab group relative flex min-h-[64px] flex-1 items-center gap-4 rounded-2xl border border-transparent px-5 py-3 text-left text-[17px] font-bold leading-[1.3] text-[#525252] transition-colors data-[active=true]:border-[#BCE7FE] data-[active=true]:bg-white data-[active=true]:text-primary-950 data-[active=true]:shadow-[0_8px_24px_rgba(3,43,60,0.07)] hover:text-primary-950"
							role="tab"
							aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>"
							aria-controls="<?php echo esc_attr( "{$uid}-panel-{$i}" ); ?>"
							tabindex="<?php echo 0 === $i ? '0' : '-1'; ?>"
							data-explorer-tab
							data-active="<?php echo 0 === $i ? 'true' : 'false'; ?>"
						>
							<span class="absolute left-0 top-1/2 h-7 w-1 -translate-y-1/2 rounded-sm bg-primary-500 opacity-0 transition-opacity group-data-[active=true]:opacity-100" aria-hidden="true"></span>
							<span class="flex-1"><?php echo esc_html( $tab['label'] ); ?></span>
							<svg class="h-5 w-5 flex-none text-primary-500 opacity-0 transition-opacity group-data-[active=true]:opacity-100" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m7.5 15 5-5-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
						</button>
					<?php endforeach; ?>
				</div>

				<div class="relative min-h-[420px] flex-1 overflow-hidden rounded-3xl bg-neutral-100 lg:min-h-[566px]">
					<?php foreach ( $tabs as $i => $tab ) : ?>
						<div
							id="<?php echo esc_attr( "{$uid}-panel-{$i}" ); ?>"
							class="cx-panel absolute inset-0 flex items-end p-4 opacity-0 transition-opacity duration-500 data-[active=true]:opacity-100 md:p-8"
							role="tabpanel"
							aria-labelledby="<?php echo esc_attr( "{$uid}-tab-{$i}" ); ?>"
							aria-hidden="<?php echo 0 === $i ? 'false' : 'true'; ?>"
							data-explorer-panel
							data-active="<?php echo 0 === $i ? 'true' : 'false'; ?>"
						>
							<?php if ( ! empty( $tab['image']['url'] ) ) : ?>
								<img src="<?php echo esc_url( $tab['image']['url'] ); ?>" alt="<?php echo esc_attr( threeddx_image_alt( $tab['image'], $tab['label'] ) ); ?>" class="absolute inset-0 h-full w-full object-cover" loading="<?php echo 0 === $i ? 'eager' : 'lazy'; ?>">
							<?php endif; ?>
							<div class="relative flex w-full max-w-[540px] flex-col gap-3.5 rounded-[20px] border border-white/40 bg-white/20 p-5 shadow-[0_16px_40px_rgba(0,26,38,0.18)] backdrop-blur-[20px] md:p-7">
								<span class="flex gap-1.5" aria-hidden="true">
									<?php for ( $d = 0; $d < $count; $d++ ) : ?>
										<span class="h-1 rounded-sm <?php echo $d === $i ? 'w-6 bg-primary-500' : 'w-3 bg-[#DDF3FE]'; ?>"></span>
									<?php endfor; ?>
								</span>
								<h3 class="text-xl font-bold leading-[1.25] text-primary-950 md:text-[26px]"><?php echo esc_html( ! empty( $tab['title'] ) ? $tab['title'] : $tab['label'] ); ?></h3>
								<?php if ( ! empty( $tab['text'] ) ) : ?>
									<p class="text-base font-light leading-[1.6] text-primary-950"><?php echo esc_html( $tab['text'] ); ?></p>
								<?php endif; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>
