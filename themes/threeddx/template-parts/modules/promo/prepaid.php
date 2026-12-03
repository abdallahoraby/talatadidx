<?php
/**
 * Promo: Prepaid Packages (promo_prepaid). Promotions "Existing customers"
 * (Figma 10424:15221): the header 40px over package cards (24px apart;
 * white, 1px #E9EAEA, 28px corners, 36px padding, a soft navy shadow, 544px
 * tall at 1440, 24px between parts): a 52px cyan-at-12% icon tile beside a
 * cyan tag over a 24/1.2 bold title and an orange-at-12% badge (15/1.4 bold
 * orange); a light line; at the foot a navy-to-teal value strip (20px
 * corners, 24px padding: 24/1.2 bold white stats over light 13px white-at-75%
 * labels, cyan arrows between them, the total on an orange tile, 14px
 * corners, 18x14 padded, 28px); a cyan check note; a 1px #E9EAEA rule; and
 * an orange button beside a text link.
 *
 * Value strip: "value | label" per line, the last one the total.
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

threeddx_promo_section_open( 'tint' === get_sub_field( 'background' ) ? 'bg-[rgba(0,161,213,0.04)]' : 'bg-white' );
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
		<div class="grid gap-6 xl:grid-cols-2"<?php echo threeddx_reveal_group( 'card', '', false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php foreach ( $cards as $card ) : ?>
				<?php
				$stats = threeddx_promo_pairs( $card['stats'] ?? '' );
				$total = $stats ? array_pop( $stats ) : null;
				?>
				<div class="flex flex-col gap-6 rounded-[28px] border border-[#E9EAEA] bg-white p-6 shadow-[0_12px_32px_rgba(5,41,61,0.06)] md:p-9 xl:h-[544px]">
					<div class="flex items-center gap-4">
						<span class="flex h-[52px] w-[52px] flex-none items-center justify-center rounded-[14px] bg-[rgba(0,161,213,0.12)]"><?php echo $icon( $card['icon'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<div class="flex min-w-0 flex-1 flex-col items-start gap-1.5">
							<?php if ( ! empty( $card['tag'] ) ) : ?>
								<span class="rounded-full bg-[rgba(0,161,213,0.12)] px-2.5 py-[5px] text-[11px] font-bold uppercase leading-[1.4] tracking-[0.66px] text-primary-500"><?php echo esc_html( $card['tag'] ); ?></span>
							<?php endif; ?>
							<h3 class="text-2xl font-bold !leading-[1.2] text-primary-950"><?php echo esc_html( $card['title'] ); ?></h3>
						</div>
						<?php if ( ! empty( $card['badge'] ) ) : ?>
							<span class="flex-none whitespace-nowrap rounded-full bg-[rgba(242,112,28,0.12)] px-3.5 py-2 text-[15px] font-bold leading-[1.4] tracking-[-0.15px] text-[#F2701C]"><?php echo esc_html( $card['badge'] ); ?></span>
						<?php endif; ?>
					</div>
					<?php if ( ! empty( $card['text'] ) ) : ?>
						<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-[#525252]"><?php echo esc_html( $card['text'] ); ?></p>
					<?php endif; ?>
					<span class="flex-1" aria-hidden="true"></span>
					<?php if ( $total ) : ?>
						<div class="flex flex-wrap items-center gap-y-3 rounded-[20px] bg-[linear-gradient(-52.21deg,#032B3C_12.316%,#3D7E96_155.51%)] p-5 text-white md:flex-nowrap md:p-6">
							<?php foreach ( $stats as $s ) : ?>
								<p class="flex flex-none flex-col gap-1.5 whitespace-nowrap">
									<span class="text-xl font-bold !leading-[1.2] md:text-2xl"><?php echo esc_html( $s[0] ); ?></span>
									<span class="text-[13px] font-light leading-[1.4] tracking-[-0.13px] text-white/75"><?php echo esc_html( $s[1] ); ?></span>
								</p>
								<span class="flex min-w-[28px] flex-1 justify-center text-xl font-bold !leading-[1.2] text-[#66D1ED]" aria-hidden="true">→</span>
							<?php endforeach; ?>
							<p class="flex flex-none flex-col gap-1.5 whitespace-nowrap rounded-[14px] bg-secondary-500 px-[18px] py-3.5">
								<span class="text-2xl font-bold !leading-[1.2] md:text-[28px]"><?php echo esc_html( $total[0] ); ?></span>
								<span class="text-[13px] font-light leading-[1.4] tracking-[-0.13px]"><?php echo esc_html( $total[1] ); ?></span>
							</p>
						</div>
					<?php endif; ?>
					<?php if ( ! empty( $card['note'] ) ) : ?>
						<p class="flex items-center gap-2 text-sm leading-[1.4] tracking-[-0.14px]">
							<span class="font-bold text-primary-500" aria-hidden="true">✓</span>
							<span class="min-w-0 flex-1 font-light text-[#525252]"><?php echo esc_html( $card['note'] ); ?></span>
						</p>
					<?php endif; ?>
					<hr class="h-px border-0 bg-[#E9EAEA]">
					<div class="flex flex-wrap items-center gap-6">
						<?php threeddx_promo_button( $card['button'] ?? null ); ?>
						<?php threeddx_promo_link( $card['link'] ?? null ); ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
