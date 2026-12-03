<?php
/**
 * One FAQ question (shared by Cards: FAQ Hub and Promo: FAQ; Figma component
 * 10451:13679): a 24px-padded row with a 1px #DDF3FE rule under it, a 24/1.4
 * medium navy question and a plus; the open one becomes a white card (12px
 * corners, 0 4px 60.6px black 10%) with a 24/1.2 bold question, a minus and,
 * 25px down, the 20/1.4 light navy answer (one paragraph per line). Opening
 * and closing: src/js/components/faq-hub.js, inside a [data-faq-hub] root.
 *
 * $args: question, answer, open (bool), id (unique).
 *
 * @package threeddx
 */

$question = $args['question'] ?? '';
$answer   = $args['answer'] ?? '';
$open     = ! empty( $args['open'] );
$qid      = $args['id'] ?? wp_unique_id( 'faq-q-' );

$plus  = '<svg class="faq-icon-plus h-[50px] w-[23px]" viewBox="0 0 23 50" fill="none" aria-hidden="true"><path d="M10.5 24.04V15.44H12.5V24.04H21.18V25.96H12.5V34.56H10.5V25.96H1.82V24.04H10.5Z" fill="#032B3C"/></svg>';
$minus = '<svg class="faq-icon-minus h-[50px] w-[23px]" viewBox="0 0 23 50" fill="none" aria-hidden="true"><path d="M0 24h23" stroke="#032B3C" stroke-width="2"/></svg>';
?>
<div class="faq-item group/faq rounded-xl border-b border-[#DDF3FE] transition-[background-color,box-shadow] duration-300 data-[open=true]:border-white data-[open=true]:bg-white data-[open=true]:shadow-[0_4px_60.6px_rgba(0,0,0,0.1)]" data-faq-item data-open="<?php echo $open ? 'true' : 'false'; ?>">
	<h3>
		<button type="button" class="flex w-full items-start gap-[25px] px-6 pb-[23px] pt-6 text-left" aria-expanded="<?php echo $open ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $qid ); ?>" data-faq-toggle>
			<span class="flex-1 text-xl font-medium leading-[1.4] text-primary-950 group-data-[open=true]/faq:font-bold group-data-[open=true]/faq:leading-[1.2] md:text-2xl md:!leading-[1.4] group-data-[open=true]/faq:md:!leading-[1.2]"><?php echo esc_html( $question ); ?></span>
			<span class="flex-none [&_.faq-icon-minus]:hidden group-data-[open=true]/faq:[&_.faq-icon-minus]:block group-data-[open=true]/faq:[&_.faq-icon-plus]:hidden"><?php echo $plus . $minus; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		</button>
	</h3>
	<div id="<?php echo esc_attr( $qid ); ?>" role="region" class="faq-answer grid grid-rows-[0fr] transition-[grid-template-rows] duration-300 ease-out group-data-[open=true]/faq:grid-rows-[1fr]">
		<div class="overflow-hidden">
			<div class="px-6 pb-[33px] pt-[2px] text-[18px] font-light !leading-[1.4] text-primary-950 md:text-xl [&_p+p]:mt-0">
				<?php foreach ( array_filter( array_map( 'trim', explode( "\n", (string) $answer ) ) ) as $line ) : ?>
					<p><?php echo esc_html( $line ); ?></p>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</div>
