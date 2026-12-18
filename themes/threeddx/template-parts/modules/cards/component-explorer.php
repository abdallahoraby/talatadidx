<?php
/**
 * Cards: Component Explorer layout (cards_component-explorer).
 *
 * The AOX Kit component explorer (Figma 9123:50465) pairs a vertical tab list
 * with a feathered product image and a full-width translucent detail area.
 * Script: src/js/components/component-explorer.js.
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
			<div class="cx-explorer flex flex-col gap-4 rounded-[32px] border border-[#BCE7FE]/60 bg-[#F0F9FF] p-4" data-explorer<?php echo threeddx_motion( array( 'y' => 24, 'delay' => 100, 'duration' => 650 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<div class="cx-tabs flex flex-col gap-1.5" role="tablist" aria-orientation="vertical">
					<?php foreach ( $tabs as $i => $tab ) : ?>
						<button
							type="button"
							id="<?php echo esc_attr( "{$uid}-tab-{$i}" ); ?>"
							class="cx-tab group relative flex flex-1 items-center gap-4 rounded-2xl border border-transparent px-5 py-3 text-left text-[17px] font-bold leading-[1.3] text-[#525252] transition-colors data-[active=true]:border-[#BCE7FE] data-[active=true]:bg-white data-[active=true]:text-primary-950 data-[active=true]:shadow-[0_8px_24px_rgba(3,43,60,0.07)] hover:text-primary-950"
							role="tab"
							aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>"
							aria-controls="<?php echo esc_attr( "{$uid}-panel-{$i}" ); ?>"
							tabindex="<?php echo 0 === $i ? '0' : '-1'; ?>"
							data-explorer-tab
							data-active="<?php echo 0 === $i ? 'true' : 'false'; ?>"
						>
							<span class="cx-indicator absolute left-0 top-1/2 h-7 w-1 -translate-y-1/2 rounded-sm bg-primary-500 opacity-0 transition-opacity group-data-[active=true]:opacity-100" aria-hidden="true"></span>
							<span class="flex-1"><?php echo esc_html( $tab['label'] ); ?></span>
							<svg class="cx-chevron h-5 w-5 flex-none text-primary-500" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m7.5 15 5-5-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
						</button>
					<?php endforeach; ?>
				</div>

				<div class="cx-panels grid min-w-0 flex-1 overflow-hidden rounded-3xl bg-white">
					<?php foreach ( $tabs as $i => $tab ) : ?>
						<div
							id="<?php echo esc_attr( "{$uid}-panel-{$i}" ); ?>"
							class="cx-panel relative flex min-w-0 flex-col opacity-0 transition-opacity duration-500 data-[active=true]:opacity-100"
							role="tabpanel"
							aria-labelledby="<?php echo esc_attr( "{$uid}-tab-{$i}" ); ?>"
							aria-hidden="<?php echo 0 === $i ? 'false' : 'true'; ?>"
							data-explorer-panel
							data-active="<?php echo 0 === $i ? 'true' : 'false'; ?>"
						>
							<?php if ( ! empty( $tab['image']['url'] ) ) : ?>
								<div class="cx-media" aria-hidden="true"></div>
								<img src="<?php echo esc_url( $tab['image']['url'] ); ?>" alt="<?php echo esc_attr( threeddx_image_alt( $tab['image'], $tab['label'] ) ); ?>" class="cx-image absolute w-full object-cover" loading="<?php echo 0 === $i ? 'eager' : 'lazy'; ?>">
							<?php endif; ?>
							<div class="cx-detail relative flex w-full flex-col">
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

<?php if ( $tabs ) : ?>
<style>
	.cx-explorer .cx-tab {
		min-height: 48px;
		overflow: hidden;
	}

	.cx-explorer .cx-indicator { left: -1px; }
	.cx-explorer .cx-chevron { display: none; }
	.cx-explorer .cx-tab[data-active="true"] .cx-chevron { display: block; }

	.cx-explorer .cx-panel {
		grid-area: 1 / 1;
		pointer-events: none;
	}

	.cx-explorer .cx-panel[data-active="true"] {
		z-index: 1;
		pointer-events: auto;
	}

	.cx-explorer .cx-media { aspect-ratio: 100 / 43; }

	.cx-explorer .cx-image {
		inset: 0 0 auto;
		aspect-ratio: 810 / 440;
		mask-image: linear-gradient(#000 80%, transparent);
	}

	.cx-explorer .cx-detail {
		margin-top: auto;
		gap: 10px;
		padding: 24px 20px 28px;
		overflow-wrap: anywhere;
		background-color: rgba(255, 255, 255, .55);
		backdrop-filter: blur(10.5px);
	}

	@media (min-width: 768px) {
		.cx-explorer { flex-direction: row; }

		.cx-explorer .cx-tabs {
			flex: 0 0 34%;
			max-width: 420px;
		}

		.cx-explorer .cx-detail { padding-inline: 40px; }
	}

	@media (min-width: 1440px) {
		.cx-explorer .cx-panels { min-height: 566px; }
	}

	@media (prefers-reduced-motion: reduce) {
		.cx-explorer .cx-panel { transition: none; }
	}
</style>
<?php endif; ?>
