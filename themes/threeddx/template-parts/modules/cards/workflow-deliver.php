<?php
/**
 * Cards: Workflow Deliver layout (cards_workflow-deliver).
 *
 * "Mobile Lab for Same-Day Full-Arch Restorations" (Mobile Lab Support, Figma
 * 9123:47058): a heading and text beside a photo, two workflows split by a
 * rule, then a pale blue "What We Deliver" panel holding numbered steps in
 * two columns. A step can add a checklist or a row of pill tags with arrows.
 *
 * At 1440: a 592px copy column and a 640x394 photo (24px corners), 48px
 * apart; 32px between the row, the workflows and the panel. The panel is
 * #DDF3FE, 24px corners, 40px padding, 32px under its heading, with columns of
 * 552px and 600px, 48px apart and 24px between steps. Stacked below 768.
 *
 * @package threeddx
 */

$heading         = get_sub_field( 'heading' );
$text            = get_sub_field( 'text' );
$image           = get_sub_field( 'image' );
$workflows       = get_sub_field( 'workflows' );
$deliver_heading = get_sub_field( 'deliver_heading' );
$steps           = array_values( (array) get_sub_field( 'steps' ) );
$band            = threeddx_band();

$columns = array_chunk( $steps, max( 1, (int) ceil( count( $steps ) / 2 ) ) );

$check = '<svg class="h-3 w-3" viewBox="0 0 12 12" fill="none" aria-hidden="true"><path d="M10 3 4.5 8.5 2 6" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>';
?>

<section class="<?php echo esc_attr( $band['class'] ); ?> mx-auto flex max-w-7xl flex-col gap-8 px-4 font-sans [font-optical-sizing:none] sm:px-6 md:px-10 xl:px-20"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

	<div class="grid gap-8 lg:grid-cols-[minmax(0,592fr)_minmax(0,640fr)] xl:gap-12">
		<div class="flex flex-col gap-6"<?php echo threeddx_motion( array( 'x' => -32, 'duration' => 700 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php if ( $heading ) : ?>
				<h2 class="text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[40px] xl:text-[48px]">
					<?php echo wp_kses_post( $heading ); ?>
				</h2>
			<?php endif; ?>
			<?php if ( $text ) : ?>
				<div class="flex flex-col gap-7 text-[18px] font-light leading-[1.4] text-[#3B3B3B] md:text-xl">
					<?php echo threeddx_paragraphs( $text ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
			<?php endif; ?>
		</div>
		<?php if ( ! empty( $image['url'] ) ) : ?>
			<div class="aspect-[640/394] overflow-hidden lg:aspect-auto xl:aspect-[640/394] xl:self-start rounded-3xl bg-neutral-100"<?php echo threeddx_motion( array( 'scale' => 0.96, 'delay' => 80, 'duration' => 850 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<img
					src="<?php echo esc_url( $image['url'] ); ?>"
					alt="<?php echo esc_attr( threeddx_image_alt( $image, $heading ) ); ?>"
					class="h-full w-full object-cover"
					loading="lazy"
				>
			</div>
		<?php endif; ?>
	</div>

	<?php if ( ! empty( $workflows ) && is_array( $workflows ) ) : ?>
		<div class="grid gap-8 pt-2 lg:grid-cols-2 lg:gap-20 lg:pt-8">
			<?php foreach ( $workflows as $index => $workflow ) : ?>
				<?php // The 2px rule sits in the middle of the 80px gap, as in Figma (40px either side). ?>
				<div class="relative flex flex-col gap-3">
					<?php if ( $index ) : ?>
						<span class="absolute -left-[41px] inset-y-0 hidden w-0.5 bg-neutral-200 lg:block" aria-hidden="true"></span>
					<?php endif; ?>
					<?php if ( ! empty( $workflow['title'] ) ) : ?>
						<h3 class="text-xl font-bold !leading-[1.2] text-primary-950 md:text-2xl"><?php echo esc_html( $workflow['title'] ); ?></h3>
					<?php endif; ?>
					<?php if ( ! empty( $workflow['text'] ) ) : ?>
						<p class="text-sm font-light leading-[1.4] text-[#525252]"><?php echo esc_html( $workflow['text'] ); ?></p>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<?php if ( $deliver_heading || $steps ) : ?>
		<div class="flex flex-col gap-8 rounded-3xl bg-primary-100 p-6 md:p-10">
			<?php if ( $deliver_heading ) : ?>
				<h2 class="text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[40px] xl:text-[48px]">
					<?php echo wp_kses_post( $deliver_heading ); ?>
				</h2>
			<?php endif; ?>
			<?php if ( $steps ) : ?>
				<div class="grid gap-6 lg:grid-cols-[minmax(0,552fr)_minmax(0,600fr)] lg:gap-12">
					<?php foreach ( $columns as $column ) : ?>
						<div class="flex flex-col gap-6">
							<?php foreach ( $column as $step ) : ?>
								<?php
								$points = array_filter( (array) ( $step['points'] ?? array() ), fn( $p ) => ! empty( $p['text'] ) );
								$tags   = array_values( array_filter( (array) ( $step['tags'] ?? array() ), fn( $t ) => ! empty( $t['text'] ) ) );
								?>
								<div class="flex flex-col gap-3">
									<?php if ( ! empty( $step['title'] ) ) : ?>
										<h3 class="text-xl font-bold !leading-[1.2] text-primary-950 md:text-2xl"><?php echo esc_html( $step['title'] ); ?></h3>
									<?php endif; ?>
									<?php if ( ! empty( $step['text'] ) ) : ?>
										<p class="text-sm font-light leading-[1.4] text-[#525252]"><?php echo esc_html( $step['text'] ); ?></p>
									<?php endif; ?>
									<?php if ( $points ) : ?>
										<ul class="flex flex-col gap-3">
											<?php foreach ( $points as $point ) : ?>
												<li class="flex items-center gap-3 first:min-h-[28px]">
													<span class="flex h-5 w-5 flex-none items-center justify-center rounded-[10px] bg-primary-500/[0.18] text-primary-500"><?php echo $check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
													<span class="text-base font-medium leading-[1.4] tracking-[-0.16px] text-[#525252]"><?php echo esc_html( $point['text'] ); ?></span>
												</li>
											<?php endforeach; ?>
										</ul>
									<?php endif; ?>
									<?php if ( $tags ) : ?>
										<ul class="flex flex-wrap gap-x-1 gap-y-2">
											<?php foreach ( $tags as $tag_index => $tag ) : ?>
												<li class="flex items-center gap-1 text-sm font-medium leading-[1.4]">
													<?php // Figma "Glassy" chips (9123:47093): a lighter frosted fill over the #DDF3FE panel, 4px blur. ?>
													<span class="rounded-[40px] border border-primary-300 bg-white/50 px-[10px] py-1 text-primary-800 backdrop-blur-sm"><?php echo esc_html( $tag['text'] ); ?></span>
													<?php if ( $tag_index < count( $tags ) - 1 ) : ?>
														<span class="text-[#525252]" aria-hidden="true">→</span>
													<?php endif; ?>
												</li>
											<?php endforeach; ?>
										</ul>
									<?php endif; ?>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	<?php endif; ?>

</section>
