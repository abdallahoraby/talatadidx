<?php
/**
 * Cards: Contact Form layout (cards_contact-form).
 *
 * Contact Us form band (Figma 9933:11225, "V2 Visual + Motion"): at 1440 a
 * 740px form card (white, 1px #E9EAEA, 24px corners, 0 8px 24px black 4%,
 * 68x40 padding, 24px apart: a 24/1.2 bold navy title, a 16/1.4 light #525252
 * line, two rows of two fields, a message box and an orange "Send Message"
 * pill) beside a 492px column (48px apart) of a 220px photo and four contact
 * cards (1px #E9EAEA, 20px corners, 32x28 padding, a 48px cyan-tint icon chip
 * 16px from a 16/1.4 bold navy label over a light #525252 line), spread to the
 * form's height.
 *
 * Fields: 16/1.4 bold navy label 8px over a 52px input (1px #E9EAEA, 12px
 * corners, 16px in, light 16px, #737373 placeholder); the message box is
 * 208px. The form posts to admin-post.php (action threeddx_contact, see
 * inc/class-contact-form.php), which emails the site's recipient and returns
 * here with a thank-you note.
 *
 * @package threeddx
 */

$title    = get_sub_field( 'title' );
$intro    = get_sub_field( 'intro' );
$button   = get_sub_field( 'button_label' ) ?: __( 'Send Message', 'threeddx' );
$image    = get_sub_field( 'image' );
$items    = array_values( array_filter( (array) get_sub_field( 'items' ), fn( $i ) => ! empty( $i['label'] ) ) );
$band     = threeddx_band();
$status   = isset( $_GET['contact'] ) ? sanitize_key( wp_unslash( $_GET['contact'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$form_id  = wp_unique_id( 'contact-' );

$icons = array(
	'phone'   => 'M11.227 12.863a15.6 15.6 0 0 1-2.847-4.01c-.06-.124-.09-.187-.112-.266a.9.9 0 0 1 .146-.862c.048-.067.105-.124.22-.238.349-.35.524-.524.638-.7a1.8 1.8 0 0 0 0-2.18c-.114-.176-.289-.35-.638-.7l-.195-.195c-.532-.532-.797-.797-1.083-.941a1.8 1.8 0 0 0-1.805 0c-.285.144-.55.41-1.082.94l-.158.158c-.53.53-.794.794-.997 1.154a3.4 3.4 0 0 0-.384 1.478c.001.413.081.696.242 1.26a17.03 17.03 0 0 0 4.873 8.284 17.03 17.03 0 0 0 8.284 4.873c.564.16.847.24 1.26.242a3.4 3.4 0 0 0 1.478-.385c.36-.202.625-.467 1.155-.997l.157-.157c.532-.532.797-.797.941-1.083a1.8 1.8 0 0 0 0-1.805c-.144-.285-.41-.55-.94-1.082l-.196-.195c-.35-.35-.524-.525-.7-.639a1.8 1.8 0 0 0-2.18 0c-.176.114-.35.29-.7.639-.114.114-.172.172-.238.22a.9.9 0 0 1-.862.146c-.08-.023-.142-.053-.267-.113a15.6 15.6 0 0 1-4.01-2.846Z',
	'mail'    => 'm2 7 8.165 5.715c.661.463.992.695 1.351.784a1.8 1.8 0 0 0 .968 0c.36-.09.69-.32 1.351-.784L22 7M6.8 20h10.4c1.68 0 2.52 0 3.162-.327a3 3 0 0 0 1.311-1.311C22 17.72 22 16.88 22 15.2V8.8c0-1.68 0-2.52-.327-3.162a3 3 0 0 0-1.311-1.311C19.72 4 18.88 4 17.2 4H6.8c-1.68 0-2.52 0-3.162.327a3 3 0 0 0-1.311 1.311C2 6.28 2 7.12 2 8.8v6.4c0 1.68 0 2.52.327 3.162a3 3 0 0 0 1.311 1.311C4.28 20 5.12 20 6.8 20Z',
	'pin'     => 'M15 10a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm5 0c0 4.418-4 8-8 12-4-4-8-7.582-8-12a8 8 0 1 1 16 0Z',
	'printer' => 'M18 7V5.2c0-1.12 0-1.68-.218-2.108a2 2 0 0 0-.874-.874C16.48 2 15.92 2 14.8 2H9.2c-1.12 0-1.68 0-2.108.218a2 2 0 0 0-.874.874C6 3.52 6 4.08 6 5.2V7m0 11c-.93 0-1.395 0-1.776-.102a3 3 0 0 1-2.122-2.122C2 15.395 2 14.93 2 14v-2.2c0-1.68 0-2.52.327-3.162a3 3 0 0 1 1.311-1.311C4.28 7 5.12 7 6.8 7h10.4c1.68 0 2.52 0 3.162.327a3 3 0 0 1 1.311 1.311C22 9.28 22 10.12 22 11.8V14c0 .93 0 1.395-.102 1.776a3 3 0 0 1-2.122 2.122C19.395 18 18.93 18 18 18m-3-7.5h3M9.2 22h5.6c1.12 0 1.68 0 2.108-.218a2 2 0 0 0 .874-.874C18 20.48 18 19.92 18 18.8v-1.6c0-1.12 0-1.68-.218-2.108a2 2 0 0 0-.874-.874C16.48 14 15.92 14 14.8 14H9.2c-1.12 0-1.68 0-2.108.218a2 2 0 0 0-.874.874C6 15.52 6 16.08 6 17.2v1.6c0 1.12 0 1.68.218 2.108a2 2 0 0 0 .874.874C7.52 22 8.08 22 9.2 22Z',
);
$label_c = 'text-base font-bold leading-[1.4] tracking-[-0.16px] text-primary-950';
$input_c = 'w-full rounded-xl border border-[#E9EAEA] bg-white px-4 text-base font-light leading-[1.4] tracking-[-0.16px] text-primary-950 placeholder:text-[#737373] transition-colors focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20';
$fields  = array(
	array( 'name', __( 'Full Name', 'threeddx' ), 'text', 'Dr. John Smith', 'name', true ),
	array( 'email', __( 'Email Address', 'threeddx' ), 'email', 'name@practice.com', 'email', true ),
	array( 'phone', __( 'Phone Number', 'threeddx' ), 'tel', '+1 (555) 000-0000', 'tel', false ),
	array( 'practice', __( 'Practice Name', 'threeddx' ), 'text', 'Your practice or lab', 'organization', false ),
);

// "Dark" (Contact Us, Figma of 17 Dec 2026, Band · Contact form 11277:56365): a
// navy-to-teal gradient card with a 480px column (24px apart: a
// 14px bold #66D1ED eyebrow, the 48/1.2 bold white title, a light white line,
// four glass contact cards 12px apart and "Follow us" with the social icons)
// 80px from a 720px white form card (44px padding, 28px corners, 20px apart:
// two rows of two fields, the message box, a consent line and a full-width
// orange button).
if ( 'dark' === get_sub_field( 'layout' ) ) :
	$is_contact_page = is_page( 'contact-us' );
	if ( $is_contact_page ) {
		$band = array( 'class' => 'band', 'style' => '--band-pt:64px;--band-pb:0px;' );
	}
	$gradient = 'bg-[linear-gradient(160deg,#032B3C_0%,#3D7E96_150%)] min-[1024px]:bg-[linear-gradient(-70.5deg,#032B3C_-12.3%,#3D7E96_155.5%)]';
	$eyebrow = get_sub_field( 'eyebrow' );
	$socials = array();
	if ( have_rows( 'utility_socials', 'option' ) ) {
		while ( have_rows( 'utility_socials', 'option' ) ) {
			the_row();
			if ( get_sub_field( 'url' ) && get_sub_field( 'platform' ) ) {
				$socials[] = array( 'platform' => get_sub_field( 'platform' ), 'url' => get_sub_field( 'url' ) );
			}
		}
	}
	if ( ! $socials ) {
		foreach ( array( 'linkedin', 'x', 'youtube', 'instagram' ) as $p ) {
			$socials[] = array( 'platform' => $p, 'url' => '#' );
		}
	}
	$d_label = 'text-sm font-medium leading-[1.4] text-primary-950';
	$d_input = 'w-full rounded-xl border border-[#DBE3EB] bg-[#F5F7FA] px-4 text-[15px] font-normal text-primary-950 placeholder:text-[#8C99A6] transition-colors focus:border-primary-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary-500/20';
	$d_order = array( $fields[0], $fields[3], $fields[1], $fields[2] );
	?>
	<section class="<?php echo esc_attr( $band['class'] . ( $is_contact_page ? '' : ' ' . $gradient ) ); ?> font-sans [font-optical-sizing:none]"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<div class="mx-auto flex max-w-7xl flex-col gap-10 px-4 md:px-10 min-[1024px]:flex-row min-[1024px]:items-center min-[1024px]:gap-12 xl:gap-20 xl:px-20<?php echo $is_contact_page ? esc_attr( ' overflow-hidden rounded-[32px] py-10 md:py-14 xl:py-20 ' . $gradient ) : ''; ?>">
			<div class="flex flex-col gap-6 min-[1024px]:w-[400px] min-[1024px]:flex-none xl:w-[480px]"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php if ( $eyebrow ) : ?>
					<p class="text-sm font-bold uppercase leading-[1.4] text-[#66D1ED]"><?php echo esc_html( $eyebrow ); ?></p>
				<?php endif; ?>
				<?php if ( $title ) : ?>
					<h2 class="text-[36px] font-bold !leading-[1.2] tracking-[-1.08px] text-white md:text-[48px] md:tracking-[-1.44px]"><?php echo esc_html( $title ); ?></h2>
				<?php endif; ?>
				<?php if ( $intro ) : ?>
					<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-white"><?php echo esc_html( $intro ); ?></p>
				<?php endif; ?>
				<?php if ( $items ) : ?>
					<ul class="flex flex-col gap-3">
						<?php foreach ( $items as $item ) : ?>
							<?php
							$line = trim( strtok( (string) ( $item['value'] ?? '' ), "\n" ) );
							$href = $item['link'] ?? '';
							$tag  = $href ? 'a' : 'div';
							?>
							<li>
								<<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo $href ? ' href="' . esc_url( $href ) . '"' . threeddx_link_target( $href ) : ''; ?> class="flex items-center gap-4 rounded-2xl border border-white/[0.12] bg-white/[0.06] px-5 py-4 text-white transition-colors<?php echo $href ? ' hover:bg-white/[0.1]' : ''; ?>">
									<span class="flex h-11 w-11 flex-none items-center justify-center rounded-xl bg-[rgba(0,161,213,0.18)]">
										<svg class="h-[22px] w-[22px]" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="<?php echo esc_attr( $icons[ $item['icon'] ?? 'phone' ] ?? $icons['phone'] ); ?>" stroke="#66D1ED" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
									</span>
									<span class="flex min-w-0 flex-col gap-0.5 leading-[1.4]">
										<span class="text-xs font-light"><?php echo esc_html( $item['label'] ); ?></span>
										<span class="text-lg font-bold md:text-xl"><?php echo esc_html( $line ); ?></span>
									</span>
								</<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<div class="flex flex-col gap-3">
					<p class="text-sm font-semibold text-white/75"><?php esc_html_e( 'Follow us', 'threeddx' ); ?></p>
					<div class="flex items-center gap-3">
						<?php foreach ( $socials as $social ) : ?>
							<a href="<?php echo esc_url( $social['url'] ); ?>" class="flex h-9 w-9 items-center justify-center rounded-full text-white transition-colors hover:bg-white/10" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( threeddx_social_label( $social['platform'] ) ); ?>">
								<span class="h-3.5 w-3.5"><?php echo threeddx_social_icon( $social['platform'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							</a>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
			<form id="<?php echo esc_attr( $form_id ); ?>" class="flex min-w-0 flex-1 flex-col gap-5 rounded-[28px] bg-white px-5 py-8 shadow-[0_24px_60px_rgba(0,13,26,0.25)] md:p-11 xl:max-w-[720px]" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"<?php echo threeddx_motion( array( 'y' => 24, 'delay' => 120, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<input type="hidden" name="action" value="threeddx_contact">
				<input type="hidden" name="return" value="<?php echo esc_url( get_permalink() ); ?>">
				<input type="hidden" name="contact_type" value="message">
				<?php wp_nonce_field( 'threeddx_contact_message', 'threeddx_contact_nonce' ); ?>
				<div class="hidden" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
				<?php if ( 'sent' === $status ) : ?>
					<p class="rounded-xl bg-[#F0F9FF] px-4 py-3 text-base font-medium leading-[1.4] text-primary-950" role="status"><?php esc_html_e( 'Thank you, your message has been sent. Our team will get back to you within one business day.', 'threeddx' ); ?></p>
				<?php elseif ( 'error' === $status ) : ?>
					<p class="rounded-xl bg-[#FFF1EA] px-4 py-3 text-base font-medium leading-[1.4] text-[#9A3A0B]" role="alert"><?php esc_html_e( 'Sorry, the message could not be sent. Please check the required fields or email us directly.', 'threeddx' ); ?></p>
				<?php endif; ?>
				<?php foreach ( array_chunk( $d_order, 2 ) as $row ) : ?>
					<div class="grid gap-5 md:grid-cols-2 md:gap-4">
						<?php foreach ( $row as $f ) : ?>
							<label class="flex flex-col gap-2" for="<?php echo esc_attr( $form_id . '-' . $f[0] ); ?>">
								<span class="<?php echo esc_attr( $d_label ); ?>"><?php echo esc_html( $f[1] ); ?></span>
								<input id="<?php echo esc_attr( $form_id . '-' . $f[0] ); ?>" class="<?php echo esc_attr( $d_input ); ?> h-[52px]" type="<?php echo esc_attr( $f[2] ); ?>" name="<?php echo esc_attr( $f[0] ); ?>" placeholder="<?php echo esc_attr( $f[3] ); ?>" autocomplete="<?php echo esc_attr( $f[4] ); ?>"<?php echo $f[5] ? ' required' : ''; ?>>
							</label>
						<?php endforeach; ?>
					</div>
				<?php endforeach; ?>
				<label class="flex flex-col gap-2" for="<?php echo esc_attr( $form_id . '-message' ); ?>">
					<span class="<?php echo esc_attr( $d_label ); ?>"><?php esc_html_e( 'Message', 'threeddx' ); ?></span>
					<textarea id="<?php echo esc_attr( $form_id . '-message' ); ?>" class="<?php echo esc_attr( $d_input ); ?> h-28 resize-y pt-3.5" name="message" placeholder="<?php esc_attr_e( 'Tell us about your case or question…', 'threeddx' ); ?>" required></textarea>
				</label>
				<label class="flex cursor-pointer items-start gap-3 text-sm font-light leading-[1.4] text-[#525252]" for="<?php echo esc_attr( $form_id . '-consent' ); ?>">
					<input id="<?php echo esc_attr( $form_id . '-consent' ); ?>" type="checkbox" name="consent" value="1" class="mt-px h-5 w-5 flex-none cursor-pointer appearance-none rounded-md border-[1.5px] border-primary-500 bg-white bg-center bg-no-repeat checked:bg-primary-500 checked:bg-[url('data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20viewBox=%220%200%2016%2016%22%3E%3Cpath%20d=%22M3.5%208.5l3%203%206-7%22%20fill=%22none%22%20stroke=%22white%22%20stroke-width=%222%22%20stroke-linecap=%22round%22%20stroke-linejoin=%22round%22/%3E%3C/svg%3E')] focus:outline-none focus-visible:ring-2 focus-visible:ring-primary-500/30" required>
					<span><?php esc_html_e( 'I agree to be contacted by 3DDX by phone, email or text about my request.', 'threeddx' ); ?> <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>" class="underline-offset-2 hover:text-primary-500 hover:underline"><?php esc_html_e( 'See our privacy policy.', 'threeddx' ); ?></a></span>
				</label>
				<button type="submit" class="group inline-flex h-[52px] w-full items-center justify-center gap-2.5 rounded-full bg-secondary-500 px-5 text-base font-medium leading-[1.4] tracking-[-0.16px] text-white transition-colors hover:bg-secondary-600">
					<?php echo esc_html( $button ); ?>
					<svg class="h-[18px] w-[18px] transition-transform duration-300 group-hover:translate-x-0.5" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12m0 0-4.5-4.5M15 9l-4.5 4.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
				</button>
			</form>
		</div>
	</section>
	<?php
	return;
endif;

// "Stacked" (Contact Us final frame 9931:11393): a #F0F9FF band; the form card
// across the full width (48px padding, 64px apart: a 360px intro with a
// 32/1.1 bold title over a light line, beside the fields, 24px apart), then,
// 48px down, the four contact cards side by side (24px apart, 28px padding,
// 20px corners: the 48px icon chip 20px over a bold label and light lines).
if ( 'stacked' === get_sub_field( 'layout' ) ) :
	?>
	<section class="<?php echo esc_attr( $band['class'] ); ?> bg-[#F0F9FF] font-sans [font-optical-sizing:none]"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 md:gap-12 md:px-10 xl:px-20">
			<form id="<?php echo esc_attr( $form_id ); ?>" class="flex flex-col gap-8 rounded-3xl border border-[#E9EAEA] bg-white px-5 py-10 shadow-[0_8px_24px_rgba(0,0,0,0.04)] md:p-12 min-[1024px]:flex-row min-[1024px]:items-start min-[1024px]:gap-16" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<input type="hidden" name="action" value="threeddx_contact">
				<input type="hidden" name="return" value="<?php echo esc_url( get_permalink() ); ?>">
				<?php wp_nonce_field( 'threeddx_contact', 'threeddx_contact_nonce' ); ?>
				<div class="hidden" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
				<div class="flex flex-col gap-4 min-[1024px]:w-[300px] min-[1024px]:flex-none xl:w-[360px]">
					<?php if ( $title ) : ?>
						<h2 class="text-[28px] font-bold !leading-[1.1] text-primary-950 md:text-[32px]"><?php echo esc_html( $title ); ?></h2>
					<?php endif; ?>
					<?php if ( 'sent' === $status ) : ?>
						<p class="rounded-xl bg-[#F0F9FF] px-4 py-3 text-base font-medium leading-[1.4] tracking-[-0.16px] text-primary-950" role="status"><?php esc_html_e( 'Thank you, your message has been sent. Our team will get back to you within one business day.', 'threeddx' ); ?></p>
					<?php elseif ( 'error' === $status ) : ?>
						<p class="rounded-xl bg-[#FFF1EA] px-4 py-3 text-base font-medium leading-[1.4] tracking-[-0.16px] text-[#9A3A0B]" role="alert"><?php esc_html_e( 'Sorry, the message could not be sent. Please check the required fields or email us directly.', 'threeddx' ); ?></p>
					<?php elseif ( $intro ) : ?>
						<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-[#525252]"><?php echo esc_html( $intro ); ?></p>
					<?php endif; ?>
				</div>
				<div class="flex min-w-0 flex-1 flex-col gap-6">
					<?php foreach ( array_chunk( $fields, 2 ) as $row ) : ?>
						<div class="grid gap-6 md:grid-cols-2 md:gap-4">
							<?php foreach ( $row as $f ) : ?>
								<label class="flex flex-col gap-2" for="<?php echo esc_attr( $form_id . '-' . $f[0] ); ?>">
									<span class="<?php echo esc_attr( $label_c ); ?>"><?php echo esc_html( $f[1] ); ?></span>
									<input id="<?php echo esc_attr( $form_id . '-' . $f[0] ); ?>" class="<?php echo esc_attr( $input_c ); ?> h-[52px]" type="<?php echo esc_attr( $f[2] ); ?>" name="<?php echo esc_attr( $f[0] ); ?>" placeholder="<?php echo esc_attr( $f[3] ); ?>" autocomplete="<?php echo esc_attr( $f[4] ); ?>"<?php echo $f[5] ? ' required' : ''; ?>>
								</label>
							<?php endforeach; ?>
						</div>
					<?php endforeach; ?>
					<label class="flex flex-col gap-2" for="<?php echo esc_attr( $form_id . '-message' ); ?>">
						<span class="<?php echo esc_attr( $label_c ); ?>"><?php esc_html_e( 'Message', 'threeddx' ); ?></span>
						<textarea id="<?php echo esc_attr( $form_id . '-message' ); ?>" class="<?php echo esc_attr( $input_c ); ?> h-[140px] resize-y pt-[14px]" name="message" placeholder="<?php esc_attr_e( 'Tell us about your case or question…', 'threeddx' ); ?>" required></textarea>
					</label>
					<button type="submit" class="group inline-flex h-[46px] min-w-[158px] items-center justify-center gap-2.5 self-start rounded-full bg-secondary-500 px-2.5 text-base font-medium leading-[1.4] tracking-[-0.16px] text-white transition-colors hover:bg-secondary-600">
						<?php echo esc_html( $button ); ?>
						<svg class="h-[18px] w-[18px] transition-transform duration-300 group-hover:translate-x-0.5" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12m0 0-4.5-4.5M15 9l-4.5 4.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
					</button>
				</div>
			</form>
			<div class="grid gap-4 md:grid-cols-2 md:gap-6 min-[1024px]:grid-cols-4"<?php echo threeddx_reveal_group( 'card', '', false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php foreach ( $items as $item ) : ?>
					<?php
					$lines = array_values( array_filter( array_map( 'trim', explode( "\n", (string) ( $item['value'] ?? '' ) ) ) ) );
					$href  = $item['link'] ?? '';
					?>
					<div class="flex flex-col gap-5 rounded-[20px] border border-[#E9EAEA] bg-white p-7">
						<span class="flex h-12 w-12 flex-none items-center justify-center rounded-[14px] bg-[rgba(0,161,213,0.14)]">
							<svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="<?php echo esc_attr( $icons[ $item['icon'] ?? 'phone' ] ?? $icons['phone'] ); ?>" stroke="#00A1D5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
						</span>
						<span class="flex flex-col gap-1.5 text-base leading-[1.4] tracking-[-0.16px]">
							<span class="font-bold text-primary-950"><?php echo esc_html( $item['label'] ); ?></span>
							<?php foreach ( $lines as $li => $line ) : ?>
								<?php if ( $href && 0 === $li ) : ?>
									<a href="<?php echo esc_url( $href ); ?>"<?php echo threeddx_link_target( $href ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> class="self-start font-light text-[#525252] transition-colors hover:text-primary-500"><?php echo esc_html( $line ); ?></a>
								<?php else : ?>
									<span class="font-light text-[#525252]"><?php echo esc_html( $line ); ?></span>
								<?php endif; ?>
							<?php endforeach; ?>
						</span>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
	return;
endif;
?>

<section class="<?php echo esc_attr( $band['class'] ); ?> bg-white font-sans [font-optical-sizing:none]"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 md:px-10 min-[1024px]:flex-row min-[1024px]:items-stretch min-[1024px]:gap-12 xl:px-20">

		<form id="<?php echo esc_attr( $form_id ); ?>" class="flex flex-col gap-6 rounded-3xl border border-[#E9EAEA] bg-white px-5 py-10 shadow-[0_8px_24px_rgba(0,0,0,0.04)] md:p-10 min-[1024px]:w-[57.8125%] min-[1024px]:flex-none" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<input type="hidden" name="action" value="threeddx_contact">
			<input type="hidden" name="return" value="<?php echo esc_url( get_permalink() ); ?>">
			<?php wp_nonce_field( 'threeddx_contact', 'threeddx_contact_nonce' ); ?>
			<div class="hidden" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

			<?php if ( $title ) : ?>
				<h2 class="text-2xl font-bold !leading-[1.2] text-primary-950"><?php echo esc_html( $title ); ?></h2>
			<?php endif; ?>
			<?php if ( 'sent' === $status ) : ?>
				<p class="rounded-xl bg-[#F0F9FF] px-4 py-3 text-base font-medium leading-[1.4] tracking-[-0.16px] text-primary-950" role="status"><?php esc_html_e( 'Thank you, your message has been sent. Our team will get back to you within one business day.', 'threeddx' ); ?></p>
			<?php elseif ( 'error' === $status ) : ?>
				<p class="rounded-xl bg-[#FFF1EA] px-4 py-3 text-base font-medium leading-[1.4] tracking-[-0.16px] text-[#9A3A0B]" role="alert"><?php esc_html_e( 'Sorry, the message could not be sent. Please check the required fields or email us directly.', 'threeddx' ); ?></p>
			<?php elseif ( $intro ) : ?>
				<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-[#525252]"><?php echo esc_html( $intro ); ?></p>
			<?php endif; ?>

			<?php foreach ( array_chunk( $fields, 2 ) as $row ) : ?>
				<div class="grid gap-6 md:grid-cols-2 md:gap-4">
					<?php foreach ( $row as $f ) : ?>
						<label class="flex flex-col gap-2" for="<?php echo esc_attr( $form_id . '-' . $f[0] ); ?>">
							<span class="<?php echo esc_attr( $label_c ); ?>"><?php echo esc_html( $f[1] ); ?></span>
							<input id="<?php echo esc_attr( $form_id . '-' . $f[0] ); ?>" class="<?php echo esc_attr( $input_c ); ?> h-[52px]" type="<?php echo esc_attr( $f[2] ); ?>" name="<?php echo esc_attr( $f[0] ); ?>" placeholder="<?php echo esc_attr( $f[3] ); ?>" autocomplete="<?php echo esc_attr( $f[4] ); ?>"<?php echo $f[5] ? ' required' : ''; ?>>
						</label>
					<?php endforeach; ?>
				</div>
			<?php endforeach; ?>

			<label class="flex flex-col gap-2" for="<?php echo esc_attr( $form_id . '-message' ); ?>">
				<span class="<?php echo esc_attr( $label_c ); ?>"><?php esc_html_e( 'Message', 'threeddx' ); ?></span>
				<textarea id="<?php echo esc_attr( $form_id . '-message' ); ?>" class="<?php echo esc_attr( $input_c ); ?> h-[140px] resize-y pt-[14px]" name="message" placeholder="<?php esc_attr_e( 'Tell us about your case or question…', 'threeddx' ); ?>" required></textarea>
			</label>

			<button type="submit" class="group inline-flex h-[46px] min-w-[158px] items-center justify-center gap-2.5 self-start rounded-full bg-secondary-500 px-2.5 text-base font-medium leading-[1.4] tracking-[-0.16px] text-white transition-colors hover:bg-secondary-600">
				<?php echo esc_html( $button ); ?>
				<svg class="h-[18px] w-[18px] transition-transform duration-300 group-hover:translate-x-0.5" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12m0 0-4.5-4.5M15 9l-4.5 4.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
			</button>
		</form>

		<div class="flex flex-col gap-4 min-[1024px]:flex-1 min-[1024px]:gap-6"<?php echo threeddx_reveal_group( 'card', '', false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php if ( ! empty( $image['url'] ) ) : ?>
				<img src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( threeddx_image_alt( $image, $title ) ); ?>" class="h-[220px] w-full rounded-[20px] object-cover" loading="lazy">
			<?php endif; ?>
			<?php foreach ( $items as $item ) : ?>
				<?php
				// Each line of the value is its own row (Call Us: the number, then "Toll-Free: …"); the link goes on the first.
				$lines = array_values( array_filter( array_map( 'trim', explode( "\n", (string) ( $item['value'] ?? '' ) ) ) ) );
				$href  = $item['link'] ?? '';
				?>
				<div class="flex items-center gap-4 rounded-[20px] border border-[#E9EAEA] bg-white px-7 py-8 min-[1024px]:flex-1">
					<span class="flex h-12 w-12 flex-none items-center justify-center rounded-[14px] bg-[rgba(0,161,213,0.14)]">
						<svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="<?php echo esc_attr( $icons[ $item['icon'] ?? 'phone' ] ?? $icons['phone'] ); ?>" stroke="#00A1D5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
					</span>
					<span class="flex min-w-0 flex-1 flex-col gap-1.5 text-base leading-[1.4] tracking-[-0.16px]">
						<span class="font-bold text-primary-950"><?php echo esc_html( $item['label'] ); ?></span>
						<?php foreach ( $lines as $li => $line ) : ?>
							<?php if ( $href && 0 === $li ) : ?>
								<a href="<?php echo esc_url( $href ); ?>"<?php echo threeddx_link_target( $href ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> class="self-start font-light text-[#525252] transition-colors hover:text-primary-500"><?php echo esc_html( $line ); ?></a>
							<?php else : ?>
								<span class="font-light text-[#525252]"><?php echo esc_html( $line ); ?></span>
							<?php endif; ?>
						<?php endforeach; ?>
					</span>
				</div>
			<?php endforeach; ?>
		</div>

	</div>
</section>
