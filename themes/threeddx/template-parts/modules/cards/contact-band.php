<?php
/**
 * Cards: Contact Band layout (cards_contact-band).
 *
 * FAQ page "Get in touch with us", Figma 10791:13974 ("Get in touch card · V2",
 * 2026-12): a 1280px card (32px corners, navy-to-teal gradient, two faint
 * rings and a glow, 72px padding) on the page background, 96px over and under.
 * Left, a 376px column 24px apart: a 13/1.4 bold #66D1ED caps eyebrow, a
 * 44/1.2 bold white heading, a 16/1.4 light line, an hours pill (a green dot,
 * "Monday to Friday · 8:00 AM – 8:00PM EST") and an orange button with an
 * arrow. Right, 64px over, a 2x2 grid of 340x188 glass tiles 16px apart
 * (24px corners and padding): a 48px coloured icon square (14px corners), a
 * 36px round arrow at the right, then a 13/1.4 light label over a 20/1.4 bold
 * value. A channel label "Label: value" splits there; " or " in the value
 * breaks the line. The icon follows the link: tel blue phone, mailto blue
 * mail, wa.me green WhatsApp, anything else an orange chat bubble.
 *
 * The section's id is "get-in-touch", so a "#get-in-touch" link on the page
 * scrolls to it.
 *
 * @package threeddx
 */

$eyebrow  = get_sub_field( 'eyebrow' );
$heading  = get_sub_field( 'heading' );
$text     = get_sub_field( 'text' );
$channels = array_values( array_filter( (array) get_sub_field( 'channels' ), fn( $c ) => ! empty( $c['label'] ) ) );
$button   = get_sub_field( 'button' );
$band     = threeddx_band();

$glyphs = array(
	'phone' => array( '#00A1D5', '<path d="M8.2 3.7H5.6a1.8 1.8 0 0 0-1.8 2c.4 6.6 5.7 11.9 12.3 12.3a1.8 1.8 0 0 0 2-1.8v-2.6l-3.2-1.3-1.6 1.6a10 10 0 0 1-4.3-4.3l1.6-1.6L9.5 4.8"/>' ),
	'mail'  => array( '#00A1D5', '<rect x="3" y="5" width="16" height="12" rx="2"/><path d="m3.5 6.5 7.5 5.5 7.5-5.5"/>' ),
	'chat'  => array( '#21C46B', '<path d="M11 3.7a7.3 7.3 0 0 0-6.4 10.9L3.7 18.3l3.8-.9A7.3 7.3 0 1 0 11 3.7Z"/><circle cx="11" cy="11" r="2.2" fill="currentColor" stroke="none"/>' ),
	'web'   => array( '#F2701C', '<path d="M4.5 5.5a1.5 1.5 0 0 1 1.5-1.5h10a1.5 1.5 0 0 1 1.5 1.5v8a1.5 1.5 0 0 1-1.5 1.5H9l-4.5 3.5v-13Z"/><path d="M8 9.5h6"/>' ),
);
$kind = function ( $link ) {
	if ( 0 === strpos( $link, 'tel:' ) ) {
		return 'phone';
	}
	if ( 0 === strpos( $link, 'mailto:' ) ) {
		return 'mail';
	}
	return false !== strpos( $link, 'wa.me' ) || false !== strpos( $link, 'whatsapp' ) ? 'chat' : 'web';
};
?>

<section id="get-in-touch" class="<?php echo esc_attr( $band['class'] ); ?> scroll-mt-24 bg-[rgba(0,161,213,0.03)] font-sans [font-optical-sizing:none]"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mx-auto max-w-7xl px-4 md:px-10 xl:px-20">
		<div class="relative isolate flex flex-col gap-10 overflow-hidden rounded-[32px] bg-[linear-gradient(-60.74deg,#032B3C_12.316%,#3D7E96_155.51%)] p-6 md:p-12 min-[1100px]:flex-row min-[1100px]:items-center min-[1100px]:gap-16 xl:p-[72px]"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<span class="pointer-events-none absolute -left-[200px] -top-[260px] -z-10 h-[600px] w-[600px] rounded-full bg-[radial-gradient(circle,rgba(102,209,237,0.18),rgba(102,209,237,0)_70%)]" aria-hidden="true"></span>
			<span class="pointer-events-none absolute -left-[120px] -top-[160px] -z-10 h-[420px] w-[420px] rounded-full border-2 border-white/[0.07]" aria-hidden="true"></span>
			<span class="pointer-events-none absolute left-[980px] top-[180px] -z-10 h-[520px] w-[520px] rounded-full border-2 border-white/[0.06]" aria-hidden="true"></span>

			<div class="flex flex-col items-start gap-6 min-[1100px]:w-[376px] min-[1100px]:flex-none">
				<?php if ( $eyebrow ) : ?>
					<p class="text-[13px] font-bold uppercase leading-[1.4] tracking-[1.04px] text-[#66D1ED]"><?php echo esc_html( $eyebrow ); ?></p>
				<?php endif; ?>
				<?php if ( $heading ) : ?>
					<h2 class="max-w-[320px] text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-white md:text-[44px]"><?php echo esc_html( $heading ); ?></h2>
				<?php endif; ?>
				<?php if ( $text ) : ?>
					<p class="!text-base font-light !leading-[1.4] tracking-[-0.16px] text-white"><?php echo esc_html( $text ); ?></p>
				<?php endif; ?>
				<p class="inline-flex items-center gap-3 rounded-full border border-white/[0.16] bg-white/[0.08] py-3 pl-4 pr-5 text-[13px] leading-[1.4] tracking-[-0.13px] text-white">
					<span class="h-2.5 w-2.5 flex-none rounded-full bg-[#21C46B] shadow-[0_0_0_4px_rgba(33,196,107,0.3)]" aria-hidden="true"></span>
					<span class="flex items-center gap-2"><b class="font-bold"><?php esc_html_e( 'Monday to Friday', 'threeddx' ); ?></b><span class="text-white/50" aria-hidden="true">·</span><span class="text-xs font-light text-white/75"><?php esc_html_e( '8:00 AM – 8:00PM EST', 'threeddx' ); ?></span></span>
				</p>
				<?php if ( ! empty( $button['url'] ) ) : ?>
					<a href="<?php echo esc_url( $button['url'] ); ?>" class="inline-flex h-[46px] items-center justify-center gap-2.5 rounded-full bg-secondary-500 px-5 text-base font-medium leading-[1.4] tracking-[-0.16px] text-white transition-colors hover:bg-secondary-600"<?php echo ! empty( $button['target'] ) ? ' target="' . esc_attr( $button['target'] ) . '"' : ''; ?>><?php echo esc_html( $button['title'] ); ?><svg class="h-[18px] w-[18px]" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12m0 0-4.5-4.5M15 9l-4.5 4.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
				<?php endif; ?>
			</div>

			<?php if ( $channels ) : ?>
				<ul class="grid min-w-0 flex-1 gap-4 md:grid-cols-2">
					<?php foreach ( $channels as $ci => $c ) : ?>
						<?php
						$parts = array_map( 'trim', explode( ':', $c['label'], 2 ) );
						$label = isset( $parts[1] ) ? $parts[0] : '';
						$value = isset( $parts[1] ) ? $parts[1] : $parts[0];
						$g     = $glyphs[ $kind( (string) ( $c['link'] ?? '' ) ) ];
						$tag   = ! empty( $c['link'] ) ? 'a href="' . esc_url( $c['link'] ) . '"' . ( 0 === strpos( $c['link'], 'http' ) ? ' target="_blank" rel="noopener noreferrer"' : '' ) : 'div';
						$close = ! empty( $c['link'] ) ? 'a' : 'div';
						?>
						<li>
							<<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> class="group flex h-full min-h-[188px] flex-col justify-between gap-6 rounded-3xl border p-6 backdrop-blur-[2px] transition-colors <?php echo 0 === $ci ? 'border-white/[0.24] bg-white/[0.12]' : 'border-white/[0.14] bg-white/[0.06] hover:border-white/[0.24] hover:bg-white/[0.12]'; ?>">
								<span class="flex items-start justify-between">
									<span class="flex h-12 w-12 items-center justify-center rounded-[14px] text-white" style="background:<?php echo esc_attr( $g[0] ); ?>"><svg class="h-[22px] w-[22px]" viewBox="0 0 22 22" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?php echo $g[1]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg></span>
									<span class="mt-1.5 flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-white transition-transform group-hover:-translate-y-0.5 group-hover:translate-x-0.5" aria-hidden="true"><svg class="h-4 w-4" viewBox="0 0 16 16" fill="none"><path d="M5 11 11 5m0 0H6m5 0v5" stroke="currentColor" stroke-width="1.47" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
								</span>
								<span class="flex flex-col gap-1.5 text-white">
									<?php if ( $label ) : ?>
										<span class="text-[13px] font-light leading-[1.4] tracking-[-0.13px]"><?php echo esc_html( $label ); ?></span>
									<?php endif; ?>
									<span class="text-xl font-bold leading-[1.4] tracking-[-0.2px]"><?php echo implode( '<br>', array_map( 'esc_html', preg_split( '/\s+or\s+/', $value ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								</span>
							</<?php echo $close; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	</div>
</section>
