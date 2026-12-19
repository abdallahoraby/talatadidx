<?php
/**
 * Promo: Claim an Offer (promo_claim). Promotions "Tell us what you're
 * interested in." (Figma 10425:15260): a navy-to-teal band (-74.3deg) with
 * the info column (a #66D1ED caps eyebrow, a 48/1.2 bold white heading, a
 * light 18/1.4 white-at-80% line and contact tiles: white at 6%, 1px white at
 * 12%, 16px corners, 20x16 padded, a 44px cyan-at-18% icon tile beside a
 * light 13px white-at-60% label over a bold 18px value; 24px / 12px apart)
 * 80px from a 720px white form card (28px corners, 44px padding, a deep
 * shadow, 20px between rows): two rows of two 52px fields, the offer select,
 * a 112px message box (all cyan at 4%, 1px #E9EAEA, 12px corners; 15/1.4
 * medium navy labels 8px over them), a consent checkbox (20px, 1.5px cyan,
 * 6px corners) beside a light 14px line, and a full-width 52px orange
 * button; then, 56px down, a centred light 13px white-at-60% note.
 *
 * Sends through the theme's contact handler (inc/class-contact-form.php,
 * admin-post "threeddx_contact"), with the chosen offer in the message.
 *
 * Contacts: "icon | label | value | link" per line (icon: phone, mail, web).
 *
 * @package threeddx
 */

$icons    = get_template_directory_uri() . '/assets/batch5/icons/';
$contacts = array_map( fn( $l ) => array_map( 'trim', explode( '|', $l ) ), threeddx_promo_lines( get_sub_field( 'contacts' ) ) );
$offers   = threeddx_promo_lines( get_sub_field( 'offers' ) );
$uid      = wp_unique_id( 'claim-' );
$sent     = isset( $_GET['contact'] ) ? sanitize_key( wp_unslash( $_GET['contact'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$icon_map = array( 'phone' => 'claim-phone.svg', 'mail' => 'claim-mail.svg', 'web' => 'claim-web.svg' );

$label = 'text-[15px] font-medium leading-[1.4] tracking-[-0.15px] text-primary-950';
$field = 'w-full rounded-xl border border-[#E9EAEA] bg-[rgba(0,161,213,0.04)] px-4 text-base font-light leading-[1.4] tracking-[-0.16px] text-primary-950 focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20';

threeddx_promo_section_open( 'bg-[linear-gradient(-74.32deg,#032B3C_12.316%,#3D7E96_155.51%)] scroll-mt-24', '', '' );
?>
	<div id="claim-an-offer" class="mx-auto flex max-w-7xl scroll-mt-24 flex-col gap-10 px-4 md:px-10 xl:gap-14 xl:px-20">
		<div class="flex flex-col gap-10 min-[1024px]:flex-row min-[1024px]:items-center xl:gap-20">
			<div class="flex min-w-0 flex-1 flex-col gap-6 text-white"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php if ( get_sub_field( 'eyebrow' ) ) : ?>
					<p class="text-[13px] font-bold uppercase leading-[1.4] tracking-[1.04px] text-[#66D1ED]"><?php echo esc_html( get_sub_field( 'eyebrow' ) ); ?></p>
				<?php endif; ?>
				<h2 class="text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-white md:text-[40px] xl:text-[48px]"><?php echo esc_html( get_sub_field( 'heading' ) ); ?></h2>
				<?php if ( get_sub_field( 'text' ) ) : ?>
					<p class="text-base font-light !leading-[1.4] tracking-[-0.18px] text-white/80 md:text-[18px]"><?php echo esc_html( get_sub_field( 'text' ) ); ?></p>
				<?php endif; ?>
				<?php if ( $contacts ) : ?>
					<ul class="flex flex-col gap-3">
						<?php foreach ( $contacts as $c ) : ?>
							<?php $tag = ! empty( $c[3] ) ? 'a' : 'div'; ?>
							<li>
								<<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo 'a' === $tag ? ' href="' . esc_url( $c[3] ) . '"' . threeddx_link_target( $c[3] ) : ''; ?> class="flex items-center gap-4 rounded-2xl border border-white/[0.12] bg-white/[0.06] px-5 py-4 transition-colors<?php echo 'a' === $tag ? ' hover:bg-white/[0.12]' : ''; ?>">
									<span class="flex h-11 w-11 flex-none items-center justify-center rounded-xl bg-[rgba(0,161,213,0.18)]">
										<img src="<?php echo esc_url( $icons . ( $icon_map[ $c[0] ] ?? 'claim-web.svg' ) ); ?>" alt="" class="h-[22px] w-[22px]" aria-hidden="true">
									</span>
									<span class="flex min-w-0 flex-1 flex-col gap-0.5 leading-[1.4]">
										<span class="text-[13px] font-light tracking-[-0.13px] text-white/60"><?php echo esc_html( $c[1] ?? '' ); ?></span>
										<span class="text-[18px] font-bold tracking-[-0.18px]"><?php echo esc_html( $c[2] ?? '' ); ?></span>
									</span>
								</<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>

			<form class="flex w-full flex-col gap-5 rounded-[28px] bg-white p-6 shadow-[0_24px_60px_rgba(0,13,26,0.25)] md:p-11 min-[1024px]:w-[56%] min-[1024px]:flex-none xl:w-[720px]" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post"<?php echo threeddx_motion( array( 'y' => 32, 'delay' => 100, 'duration' => 650 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<input type="hidden" name="action" value="threeddx_contact">
				<input type="hidden" name="return" value="<?php echo esc_url( get_permalink() . '#claim-an-offer' ); ?>">
				<input type="hidden" name="contact_type" value="offer">
				<?php wp_nonce_field( 'threeddx_contact_offer', 'threeddx_contact_nonce' ); ?>
				<div class="hidden" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
				<?php if ( 'sent' === $sent ) : ?>
					<p class="rounded-xl bg-[#E8F7EE] px-4 py-3 text-sm text-[#1F7A43]" role="status"><?php esc_html_e( 'Thanks, your request was sent. A 3DDX team member will contact you within one business day.', 'threeddx' ); ?></p>
				<?php elseif ( 'error' === $sent ) : ?>
					<p class="rounded-xl bg-[#FDECEC] px-4 py-3 text-sm text-[#B42318]" role="alert"><?php esc_html_e( 'Sorry, your request could not be sent. Please call us or try again.', 'threeddx' ); ?></p>
				<?php endif; ?>
				<div class="grid gap-5 md:grid-cols-2 md:gap-4">
					<label class="flex flex-col gap-2"><span class="<?php echo esc_attr( $label ); ?>"><?php esc_html_e( 'Full name', 'threeddx' ); ?></span><input type="text" name="name" required autocomplete="name" class="<?php echo esc_attr( $field ); ?> h-[52px]"></label>
					<label class="flex flex-col gap-2"><span class="<?php echo esc_attr( $label ); ?>"><?php esc_html_e( 'Practice or lab name', 'threeddx' ); ?></span><input type="text" name="practice" autocomplete="organization" class="<?php echo esc_attr( $field ); ?> h-[52px]"></label>
				</div>
				<div class="grid gap-5 md:grid-cols-2 md:gap-4">
					<label class="flex flex-col gap-2"><span class="<?php echo esc_attr( $label ); ?>"><?php esc_html_e( 'Email', 'threeddx' ); ?></span><input type="email" name="email" required autocomplete="email" class="<?php echo esc_attr( $field ); ?> h-[52px]"></label>
					<label class="flex flex-col gap-2"><span class="<?php echo esc_attr( $label ); ?>"><?php esc_html_e( 'Phone', 'threeddx' ); ?></span><input type="tel" name="phone" autocomplete="tel" class="<?php echo esc_attr( $field ); ?> h-[52px]"></label>
				</div>
				<?php if ( $offers ) : ?>
					<label class="flex flex-col gap-2">
						<span class="<?php echo esc_attr( $label ); ?>"><?php esc_html_e( 'Offer', 'threeddx' ); ?></span>
						<span class="relative">
							<select name="offer" class="<?php echo esc_attr( $field ); ?> h-[52px] appearance-none pr-10">
								<?php foreach ( $offers as $offer ) : ?>
									<option value="<?php echo esc_attr( $offer ); ?>"><?php echo esc_html( $offer ); ?></option>
								<?php endforeach; ?>
							</select>
							<img src="<?php echo esc_url( $icons . 'chevron-cyan.svg' ); ?>" alt="" class="pointer-events-none absolute right-4 top-1/2 h-4 w-4 -translate-y-1/2" aria-hidden="true">
						</span>
					</label>
				<?php endif; ?>
				<label class="flex flex-col gap-2"><span class="<?php echo esc_attr( $label ); ?>"><?php esc_html_e( 'Message (optional)', 'threeddx' ); ?></span><textarea name="message" class="<?php echo esc_attr( $field ); ?> h-28 resize-y py-3.5"></textarea></label>
				<label class="flex items-start gap-3">
					<input type="checkbox" name="consent" value="1" required class="mt-px h-5 w-5 flex-none rounded-md border-[1.5px] border-primary-500 text-primary-500 focus:ring-primary-500/30">
					<span class="text-sm font-light leading-[1.4] tracking-[-0.14px] text-[#525252]"><?php echo esc_html( get_sub_field( 'consent' ) ); ?></span>
				</label>
				<button type="submit" class="inline-flex h-[52px] w-full items-center justify-center gap-2.5 rounded-full bg-secondary-500 px-5 text-base font-medium leading-[1.4] tracking-[-0.16px] text-white transition-colors hover:bg-secondary-600"><?php echo esc_html( get_sub_field( 'button_label' ) ?: __( 'Send request', 'threeddx' ) ); ?><?php echo threeddx_promo_arrow(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
			</form>
		</div>
		<?php if ( get_sub_field( 'note' ) ) : ?>
			<p class="text-center text-[13px] font-light leading-[1.4] tracking-[-0.13px] text-white/60"><?php echo esc_html( get_sub_field( 'note' ) ); ?></p>
		<?php endif; ?>
	</div>
</section>
