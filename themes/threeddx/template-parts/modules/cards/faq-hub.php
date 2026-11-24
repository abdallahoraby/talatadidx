<?php
/**
 * Cards: FAQ Hub layout (cards_faq-hub).
 *
 * FAQ page "Browse questions by topic" (Figma 10452:13914, component
 * 10451:13679): a band of cyan at 3%, 112px over and under; a 13/1.4 bold
 * cyan caps eyebrow (1.04px tracking) 12px over a 48/1.2 bold navy heading,
 * then 48px down a 300px column of topic pills (24x12 padded, 16/1.4 bold, 10px
 * apart; the current one navy with white text, the rest #F0F9FF with a 1px
 * #BCE7FE line) 64px from that topic's questions.
 *
 * Questions: 24px padded rows with a 1px #DDF3FE rule under them, a 24/1.4
 * medium navy question and a plus; the open one becomes a white card (12px
 * corners, 0 4px 60.6px black 10%) with a 24/1.2 bold question, a minus and,
 * 25px down, the 20/1.4 light navy answer. One question is open at a time;
 * the first of each topic opens with it (src/js/components/faq-hub.js).
 * Without JavaScript every topic and answer shows.
 *
 * @package threeddx
 */

$eyebrow = get_sub_field( 'eyebrow' );
$heading = get_sub_field( 'heading' );
$topics  = array_values( array_filter( (array) get_sub_field( 'topics' ), fn( $t ) => ! empty( $t['name'] ) ) );
$band    = threeddx_band();
$uid     = wp_unique_id( 'faq-' );

$plus  = '<svg class="faq-icon-plus h-[50px] w-[23px]" viewBox="0 0 23 50" fill="none" aria-hidden="true"><path d="M10.5 24.04V15.44H12.5V24.04H21.18V25.96H12.5V34.56H10.5V25.96H1.82V24.04H10.5Z" fill="#032B3C"/></svg>';
$minus = '<svg class="faq-icon-minus h-[50px] w-[23px]" viewBox="0 0 23 50" fill="none" aria-hidden="true"><path d="M0 24h23" stroke="#032B3C" stroke-width="2"/></svg>';
?>

<section class="<?php echo esc_attr( $band['class'] ); ?> bg-[rgba(0,161,213,0.03)] font-sans [font-optical-sizing:none]"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> data-faq-hub>
	<div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 md:gap-12 md:px-10 xl:px-20">

		<?php if ( $eyebrow || $heading ) : ?>
			<div class="flex flex-col gap-3"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php if ( $eyebrow ) : ?>
					<p class="text-[13px] font-bold uppercase leading-[1.4] tracking-[1.04px] text-primary-500"><?php echo esc_html( $eyebrow ); ?></p>
				<?php endif; ?>
				<?php if ( $heading ) : ?>
					<h2 class="text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[40px] xl:text-[48px]"><?php echo esc_html( $heading ); ?></h2>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $topics ) : ?>
			<div class="flex flex-col gap-8 min-[1024px]:flex-row min-[1024px]:items-start min-[1024px]:gap-16">
				<div class="-mx-4 flex gap-2.5 overflow-x-auto px-4 [scrollbar-width:none] min-[1024px]:mx-0 min-[1024px]:w-[300px] min-[1024px]:flex-none min-[1024px]:flex-col min-[1024px]:overflow-visible min-[1024px]:px-0 [&::-webkit-scrollbar]:hidden" role="tablist" aria-label="<?php esc_attr_e( 'FAQ topics', 'threeddx' ); ?>">
					<?php foreach ( $topics as $ti => $topic ) : ?>
						<button type="button" role="tab" id="<?php echo esc_attr( "{$uid}-tab-{$ti}" ); ?>" aria-controls="<?php echo esc_attr( "{$uid}-panel-{$ti}" ); ?>" aria-selected="<?php echo 0 === $ti ? 'true' : 'false'; ?>"<?php echo 0 === $ti ? '' : ' tabindex="-1"'; ?> class="flex-none rounded-full px-6 py-3 text-left text-base font-bold leading-[1.4] tracking-[-0.16px] transition-colors duration-300 aria-[selected=true]:bg-primary-950 aria-[selected=true]:text-white aria-[selected=false]:border aria-[selected=false]:border-[#BCE7FE] aria-[selected=false]:bg-[#F0F9FF] aria-[selected=false]:text-primary-950 aria-[selected=false]:hover:bg-white min-[1024px]:w-full" data-faq-tab><?php echo esc_html( $topic['name'] ); ?></button>
					<?php endforeach; ?>
				</div>

				<div class="min-w-0 flex-1">
					<?php foreach ( $topics as $ti => $topic ) : ?>
						<div role="tabpanel" id="<?php echo esc_attr( "{$uid}-panel-{$ti}" ); ?>" aria-labelledby="<?php echo esc_attr( "{$uid}-tab-{$ti}" ); ?>" class="flex flex-col [&[hidden]]:hidden" data-faq-panel>
							<?php foreach ( array_values( (array) ( $topic['questions'] ?? array() ) ) as $qi => $q ) : ?>
								<?php
								$open = 0 === $qi;
								$qid  = "{$uid}-q-{$ti}-{$qi}";
								?>
								<div class="faq-item group/faq rounded-xl border-b border-[#DDF3FE] transition-[background-color,box-shadow] duration-300 data-[open=true]:border-white data-[open=true]:bg-white data-[open=true]:shadow-[0_4px_60.6px_rgba(0,0,0,0.1)]" data-faq-item data-open="<?php echo $open ? 'true' : 'false'; ?>">
									<h3>
										<button type="button" class="flex w-full items-start gap-[25px] px-6 pb-[23px] pt-6 text-left" aria-expanded="<?php echo $open ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $qid ); ?>" data-faq-toggle>
											<span class="flex-1 text-xl font-medium leading-[1.4] text-primary-950 group-data-[open=true]/faq:font-bold group-data-[open=true]/faq:leading-[1.2] md:text-2xl md:!leading-[1.4] group-data-[open=true]/faq:md:!leading-[1.2]"><?php echo esc_html( $q['question'] ?? '' ); ?></span>
											<span class="flex-none [&_.faq-icon-minus]:hidden group-data-[open=true]/faq:[&_.faq-icon-minus]:block group-data-[open=true]/faq:[&_.faq-icon-plus]:hidden"><?php echo $plus . $minus; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
										</button>
									</h3>
									<div id="<?php echo esc_attr( $qid ); ?>" role="region" class="faq-answer grid grid-rows-[0fr] transition-[grid-template-rows] duration-300 ease-out group-data-[open=true]/faq:grid-rows-[1fr]">
										<div class="overflow-hidden">
											<div class="px-6 pb-[33px] pt-[2px] text-lg font-light leading-[1.4] text-primary-950 md:text-xl [&_p+p]:mt-0">
												<?php foreach ( array_filter( array_map( 'trim', explode( "\n", (string) ( $q['answer'] ?? '' ) ) ) ) as $line ) : ?>
													<p><?php echo esc_html( $line ); ?></p>
												<?php endforeach; ?>
											</div>
										</div>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>

	</div>
</section>
