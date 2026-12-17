<?php
/**
 * Promo: Prepaid Packages (promo_prepaid). Promotions "Existing customers"
 * (Figma 10424:15221): a light blue gradient band (154.7deg, #DBF2FC 14.3% to
 * #EDF7FF 85.7%, 112px top and bottom), the header 40px over plan cards
 * (24px apart; white, 1px #E9EAEA, 24px corners, 36px padding, 554px tall at
 * 1440, 20px between parts): a 12px bold cyan tag over a 32/1.1 bold title
 * beside an orange-at-12% badge (14px bold orange); a light 14px line; the
 * breakdown rows (1px #E9EAEA top rules, 12px padding: light 14px label,
 * bold 16px value; the last row a bold 16px label and a 24/1.2 bold orange
 * total); a light 12px note; and the orange button at the foot.
 *
 * Breakdown: "value | label" per line, the last one the total.
 *
 * @package threeddx
 */

$cards = array_values( array_filter( (array) get_sub_field( 'cards' ), fn( $c ) => ! empty( $c['title'] ) ) );
$icon  = function ( $name ) {
	$file = get_template_directory() . '/assets/batch5/icons/' . sanitize_file_name( $name ) . '.svg';
	if ( ! $name || ! file_exists( $file ) ) {
		return '';
	}
	$svg = file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	return preg_replace( array( '/ preserveAspectRatio="none"/', '/ overflow="visible"/', '/ style="[^"]*"/', '/<svg /' ), array( '', '', '', '<svg aria-hidden="true" class="h-6 w-6" ' ), $svg );
};

threeddx_promo_section_open( 'bg-[linear-gradient(154.69deg,#DBF2FC_14.286%,#EDF7FF_85.714%)]' );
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
		<div class="grid gap-6 min-[1024px]:grid-cols-2"<?php echo threeddx_reveal_group( 'card', '', false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php foreach ( $cards as $card ) : ?>
				<?php
				$stats = threeddx_promo_pairs( $card['stats'] ?? '' );
				$total = $stats ? array_pop( $stats ) : null;
				?>
				<div class="flex flex-col gap-5 rounded-3xl border border-[#E9EAEA] bg-white p-6 md:p-9 xl:h-[554px]">
					<div class="flex items-center gap-3">
						<div class="flex min-w-0 flex-1 flex-col gap-1">
							<?php if ( ! empty( $card['tag'] ) ) : ?>
								<p class="text-xs font-bold uppercase leading-[1.4] text-primary-500"><?php echo esc_html( $card['tag'] ); ?></p>
							<?php endif; ?>
							<h3 class="text-[28px] font-bold !leading-[1.1] text-primary-950 md:text-[32px]"><?php echo esc_html( $card['title'] ); ?></h3>
						</div>
						<?php if ( ! empty( $card['badge'] ) ) : ?>
							<span class="flex-none whitespace-nowrap rounded-full bg-[rgba(242,112,28,0.12)] px-3 py-1.5 text-sm font-bold leading-[1.4] text-secondary-500"><?php echo esc_html( $card['badge'] ); ?></span>
						<?php endif; ?>
					</div>
					<?php if ( ! empty( $card['text'] ) ) : ?>
						<p class="text-sm font-light leading-[1.4] text-[#525252]"><?php echo esc_html( $card['text'] ); ?></p>
					<?php endif; ?>
					<?php if ( $total ) : ?>
						<dl class="flex flex-col">
							<?php foreach ( $stats as $row ) : ?>
								<div class="flex items-center gap-3 border-t border-[#E9EAEA] py-3 leading-[1.4]">
									<dt class="min-w-0 flex-1 text-sm font-light text-[#525252]"><?php echo esc_html( $row[1] ); ?></dt>
									<dd class="whitespace-nowrap text-base font-bold tracking-[-0.16px] text-primary-950"><?php echo esc_html( $row[0] ); ?></dd>
								</div>
							<?php endforeach; ?>
							<div class="flex items-center gap-3 border-t border-[#E9EAEA] py-3 font-bold">
								<dt class="min-w-0 flex-1 text-base leading-[1.4] tracking-[-0.16px] text-primary-950"><?php echo esc_html( $total[1] ); ?></dt>
								<dd class="whitespace-nowrap text-2xl !leading-[1.2] text-secondary-500"><?php echo esc_html( $total[0] ); ?></dd>
							</div>
						</dl>
					<?php endif; ?>
					<?php if ( ! empty( $card['note'] ) ) : ?>
						<p class="text-xs font-light leading-[1.4] text-[#525252]"><?php echo esc_html( $card['note'] ); ?></p>
					<?php endif; ?>
					<span class="flex-1" aria-hidden="true"></span>
					<div class="flex flex-wrap items-center gap-6">
						<?php threeddx_promo_button( $card['button'] ?? null ); ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
