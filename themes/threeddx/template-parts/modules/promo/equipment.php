<?php
/**
 * Promo: Equipment (promo_equipment). Promotions "Equipment & Bundles"
 * (Figma 10424:15091): the header 40px over
 *
 *  - a "Lease to own" panel (-76.7deg navy-to-teal, 32px corners, 48px
 *    padding, 32px between parts): a white head (#66D1ED eyebrow, 48/1.2
 *    heading, 20/1.4 medium line, light white-at-85% line, 12px apart); a row
 *    of stat tiles (20px apart, 20px corners, 28px padding, white at 8%, the
 *    last #F2701C): 36/1.2 bold white over a light white-at-85% label; then,
 *    40px apart, "How it works" (numbered steps: a 36px white-at-20% cyan
 *    circle, a bold white title over a light white-at-80% line, 20px apart)
 *    beside a summary (a white-at-6% table, 16px corners, 20x4 padded, rows
 *    12px padded with white-at-15% rules, the last row bold; a light note, a
 *    bold label and white-at-10% spec chips); a light 14px white-at-70%
 *    footnote and a white button;
 *  - product cards (white, 1px #E9EAEA, 32px corners, 40px padding): a 460px
 *    photo (24px corners) 48px from the copy: an orange tag, a 24/1.2 bold
 *    title, a light line, then model tiles (cyan at 6%, 16px corners, 20px
 *    padding: 16/1.4 medium #525252 over a 32/1.2 bold price), extra tiles
 *    (orange and navy: 24/1.2 bold white over a light line) or "Included" /
 *    "Optional add-on" chip rows, and the actions (an optional 36px price,
 *    an orange button and a text link, 24px apart); 16px between parts.
 *
 * @package threeddx
 */

$stats    = threeddx_promo_pairs( get_sub_field( 'lease_stats' ) );
$steps    = threeddx_promo_pairs( get_sub_field( 'lease_steps' ) );
$table    = threeddx_promo_pairs( get_sub_field( 'lease_table' ) );
$specs    = threeddx_promo_lines( get_sub_field( 'lease_specs' ) );
$products = array_values( array_filter( (array) get_sub_field( 'products' ), fn( $p ) => ! empty( $p['title'] ) ) );

$tile_label = 'text-base font-light leading-[1.4] tracking-[-0.16px]';

threeddx_promo_section_open();
?>
	<div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 md:gap-10 md:px-10 xl:px-20">
		<?php
		threeddx_promo_head(
			array(
				'eyebrow' => get_sub_field( 'eyebrow' ),
				'heading' => get_sub_field( 'heading' ),
			)
		);
		?>

		<?php if ( get_sub_field( 'lease_heading' ) ) : ?>
			<div id="lease-to-own" class="scroll-mt-28 flex flex-col items-start gap-8 overflow-hidden rounded-[32px] bg-[linear-gradient(-76.67deg,#032B3C_12.316%,#3D7E96_155.51%)] p-6 text-white md:p-12"<?php echo threeddx_motion( array( 'y' => 32, 'duration' => 650 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<div class="flex flex-col gap-3">
					<?php if ( get_sub_field( 'lease_eyebrow' ) ) : ?>
						<p class="text-[13px] font-bold uppercase leading-[1.4] tracking-[1.04px] text-[#66D1ED]"><?php echo esc_html( get_sub_field( 'lease_eyebrow' ) ); ?></p>
					<?php endif; ?>
					<h3 class="text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-white md:text-[40px] xl:text-[48px]"><?php echo esc_html( get_sub_field( 'lease_heading' ) ); ?></h3>
					<?php if ( get_sub_field( 'lease_subheading' ) ) : ?>
						<p class="text-[18px] font-medium !leading-[1.4] md:text-xl"><?php echo esc_html( get_sub_field( 'lease_subheading' ) ); ?></p>
					<?php endif; ?>
					<?php if ( get_sub_field( 'lease_text' ) ) : ?>
						<p class="<?php echo esc_attr( $tile_label ); ?> text-white/85"><?php echo esc_html( get_sub_field( 'lease_text' ) ); ?></p>
					<?php endif; ?>
				</div>

				<?php if ( $stats ) : ?>
					<div class="grid w-full gap-5 md:grid-cols-3">
						<?php foreach ( $stats as $si => $stat ) : ?>
							<div class="flex flex-col gap-1.5 rounded-[20px] p-7 <?php echo count( $stats ) - 1 === $si ? 'bg-[#F2701C]' : 'bg-white/[0.08]'; ?>">
								<p class="text-[32px] font-bold !leading-[1.2] tracking-[-0.96px] md:text-[36px] md:tracking-[-1.08px]"><?php echo esc_html( $stat[0] ); ?></p>
								<p class="<?php echo esc_attr( $tile_label ); ?> text-white/85"><?php echo esc_html( $stat[1] ); ?></p>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<div class="grid w-full gap-10 min-[1024px]:grid-cols-2">
					<?php if ( $steps ) : ?>
						<div class="flex flex-col gap-5">
							<h4 class="text-xl font-medium leading-[1.4] text-white"><?php echo esc_html( get_sub_field( 'lease_steps_label' ) ); ?></h4>
							<ol class="flex flex-col gap-5">
								<?php foreach ( $steps as $ni => $step ) : ?>
									<li class="flex items-start gap-4">
										<span class="flex h-9 w-9 flex-none items-center justify-center rounded-full bg-[rgba(102,209,237,0.2)] text-base font-bold leading-[1.4] tracking-[-0.16px]"><?php echo (int) $ni + 1; ?></span>
										<span class="flex min-w-0 flex-1 flex-col gap-1 text-base leading-[1.4] tracking-[-0.16px]">
											<span class="font-bold"><?php echo esc_html( $step[0] ); ?></span>
											<span class="font-light text-white/80"><?php echo esc_html( $step[1] ); ?></span>
										</span>
									</li>
								<?php endforeach; ?>
							</ol>
						</div>
					<?php endif; ?>
					<div class="flex flex-col gap-4">
						<?php if ( get_sub_field( 'lease_table_label' ) ) : ?>
							<h4 class="text-xl font-medium leading-[1.4] text-white"><?php echo esc_html( get_sub_field( 'lease_table_label' ) ); ?></h4>
						<?php endif; ?>
						<?php if ( $table ) : ?>
							<dl class="flex flex-col rounded-2xl bg-white/[0.06] px-5 py-1 text-base leading-[1.4] tracking-[-0.16px]">
								<?php foreach ( $table as $ti => $row ) : ?>
									<?php $last = count( $table ) - 1 === $ti; ?>
									<div class="flex items-center gap-4 py-3<?php echo $ti ? ' border-t border-white/15' : ''; ?>">
										<dt class="min-w-0 flex-1 <?php echo $last ? 'font-bold' : 'font-light text-white/85'; ?>"><?php echo esc_html( $row[0] ); ?></dt>
										<dd class="whitespace-nowrap font-bold"><?php echo esc_html( $row[1] ); ?></dd>
									</div>
								<?php endforeach; ?>
							</dl>
						<?php endif; ?>
						<?php if ( get_sub_field( 'lease_table_note' ) ) : ?>
							<p class="<?php echo esc_attr( $tile_label ); ?> text-white/85"><?php echo esc_html( get_sub_field( 'lease_table_note' ) ); ?></p>
						<?php endif; ?>
						<?php if ( get_sub_field( 'lease_specs_label' ) ) : ?>
							<p class="text-base font-bold leading-[1.4] tracking-[-0.16px]"><?php echo esc_html( get_sub_field( 'lease_specs_label' ) ); ?></p>
						<?php endif; ?>
						<?php if ( $specs ) : ?>
							<ul class="flex flex-wrap gap-2.5">
								<?php foreach ( $specs as $spec ) : ?>
									<li class="rounded-full bg-white/10 px-3.5 py-2 text-sm font-medium leading-[1.4] tracking-[-0.14px]">✓ <?php echo esc_html( $spec ); ?></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</div>
				</div>

				<?php if ( get_sub_field( 'lease_footnote' ) ) : ?>
					<p class="text-sm font-light leading-[1.4] tracking-[-0.14px] text-white/70"><?php echo esc_html( get_sub_field( 'lease_footnote' ) ); ?></p>
				<?php endif; ?>
				<?php threeddx_promo_button( get_sub_field( 'lease_button' ), 'white' ); ?>
			</div>
		<?php endif; ?>

		<?php if ( $products ) : ?>
			<?php $asset = get_template_directory_uri() . '/assets/figma-2026-12/promo/'; ?>
			<div class="grid gap-6 min-[1024px]:grid-cols-2"<?php echo threeddx_reveal_group( 'card', '', false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php foreach ( $products as $pi => $p ) : ?>
					<?php
					$image  = $p['image'] ?? null;
					$img_h  = (int) ( $p['image_height'] ?? 0 ) ?: 340;
					$models = threeddx_promo_pairs( $p['models'] ?? '' );
					$extras = threeddx_promo_pairs( $p['extras'] ?? '' );
					$incl   = threeddx_promo_lines( $p['included'] ?? '' );
					$label  = rtrim( (string) ( $p['included_label'] ?? '' ), ': ' );
					$addon  = ltrim( (string) ( $p['addon'] ?? '' ), '+ ' );
					?>
					<article class="flex flex-col overflow-hidden rounded-[28px] border border-[#E9EAEA] bg-white shadow-[0_16px_40px_rgba(5,41,61,0.06)] xl:h-[905px]">
						<div class="relative h-[260px] w-full flex-none p-5 md:h-[var(--img-h)]" style="--img-h:<?php echo (int) $img_h; ?>px">
							<?php if ( ! empty( $image['url'] ) ) : ?>
								<img src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( threeddx_image_alt( $image, $p['title'] ) ); ?>" class="absolute inset-0 h-full w-full <?php echo $pi ? 'object-contain' : 'object-cover'; ?>" loading="lazy">
							<?php endif; ?>
							<?php if ( ! empty( $p['tag'] ) ) : ?>
								<span class="relative inline-flex rounded-full bg-white px-3 py-[7px] text-xs font-bold uppercase leading-[1.4] text-secondary-500"><?php echo esc_html( $p['tag'] ); ?></span>
							<?php endif; ?>
						</div>
						<div class="flex flex-1 flex-col items-start gap-[18px] p-6 md:p-8">
							<h3 class="text-2xl font-bold !leading-[1.2] text-primary-950"><?php echo esc_html( $p['title'] ); ?></h3>
							<?php if ( ! empty( $p['text'] ) ) : ?>
								<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-[#525252]"><?php echo esc_html( $p['text'] ); ?></p>
							<?php endif; ?>
							<?php if ( $models ) : ?>
								<div class="grid w-full gap-3 min-[560px]:grid-cols-2">
									<?php foreach ( $models as $m ) : ?>
										<p class="flex flex-col gap-1 rounded-2xl bg-[rgba(0,161,213,0.06)] px-[18px] py-4">
											<span class="text-sm font-light leading-[1.4] text-[#525252]"><?php echo esc_html( $m[0] ); ?></span>
											<span class="text-2xl font-bold !leading-[1.2] text-primary-950"><?php echo esc_html( $m[1] ); ?></span>
										</p>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
							<?php if ( $extras ) : ?>
								<div class="flex w-full flex-col gap-2.5">
									<?php if ( $label ) : ?>
										<p class="text-sm font-bold leading-[1.4] text-primary-950"><?php echo esc_html( $label ); ?></p>
									<?php endif; ?>
									<?php foreach ( $extras as $x ) : ?>
										<p class="flex items-center gap-2.5 text-base font-bold leading-[1.4] tracking-[-0.16px] text-primary-950"><img src="<?php echo esc_url( $asset . 'check-orange-18.svg' ); ?>" width="18" height="18" alt="" class="flex-none"><?php echo esc_html( trim( $x[0] . ' ' . $x[1] ) ); ?></p>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
							<?php if ( $incl ) : ?>
								<div class="flex w-full flex-col gap-2.5">
									<?php if ( $label ) : ?>
										<p class="text-sm font-bold leading-[1.4] text-primary-950"><?php echo esc_html( $label ); ?></p>
									<?php endif; ?>
									<div class="grid gap-2.5 min-[560px]:grid-cols-2">
										<?php foreach ( $incl as $chip ) : ?>
											<p class="flex items-center gap-2.5 rounded-[14px] bg-[rgba(0,161,213,0.06)] px-4 py-3.5 text-base font-bold leading-[1.4] tracking-[-0.16px] text-primary-950"><img src="<?php echo esc_url( $asset . 'check-cyan-18b.svg' ); ?>" width="18" height="18" alt="" class="flex-none"><?php echo esc_html( $chip ); ?></p>
										<?php endforeach; ?>
									</div>
								</div>
							<?php endif; ?>
							<?php if ( $addon ) : ?>
								<div class="flex w-full items-center gap-3.5 rounded-2xl border border-[rgba(242,112,28,0.3)] bg-[rgba(242,112,28,0.07)] px-[18px] py-4">
									<span class="flex h-8 w-8 flex-none items-center justify-center rounded-full bg-secondary-500 text-xl font-bold leading-none text-white" aria-hidden="true">+</span>
									<span class="flex min-w-0 flex-col gap-0.5 leading-[1.4]">
										<span class="text-base font-bold tracking-[-0.16px] text-primary-950"><?php echo esc_html( trim( rtrim( (string) ( $p['addon_label'] ?? '' ), ': ' ) . ': ' . $addon, ': ' ) ); ?></span>
										<?php if ( ! empty( $p['addon_text'] ) ) : ?>
											<span class="text-sm font-light text-[#525252]"><?php echo esc_html( $p['addon_text'] ); ?></span>
										<?php endif; ?>
									</span>
								</div>
							<?php endif; ?>
							<span class="flex-1" aria-hidden="true"></span>
							<div class="flex w-full flex-wrap items-center gap-6 border-t border-[#E9EAEA] pt-6">
								<?php if ( ! empty( $p['price'] ) ) : ?>
									<span class="text-[32px] font-bold !leading-[1.2] tracking-[-0.96px] text-primary-950"><?php echo esc_html( $p['price'] ); ?></span>
								<?php endif; ?>
								<?php threeddx_promo_button( $p['button'] ?? null ); ?>
							</div>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
